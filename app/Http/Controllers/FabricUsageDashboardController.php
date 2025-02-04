<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class FabricUsageDashboardController extends Controller
{
    public function index()
    {
        $data['units'] = collect(unit_by_id())->whereIn('hr_unit_id',[1,2,3])->pluck('hr_unit_short_name','hr_unit_id')->all();
        $data['default_unit'] = auth()->user()->employee->as_unit_id ?? 1;
        $data['current_month'] = date('Y-m');
        $data['from_date'] = date('Y-m-01');
        $data['to_date'] = date('Y-m-t');
        $data['buyers'] = DB::table("mr_buyer")->pluck('b_name','b_id')->toArray();
        return view('general_setting.fabric-usage-dashboard',compact('data'));
    }

    public function dashboardData(Request $request)
    {
        if($request->type == 'store_summary')
        {
            $data = $this->storeSummaryData($request);
        }elseif ($request->type == 'cut_start') {
            $data = $this->cutStartSummaryData($request);
        }elseif ($request->type == 'cut_complete') {
            $data = $this->cutCompleteSummaryData($request);
        }elseif ($request->type == 'cutting_summary') {
            $data = $this->cuttingSummary($request);
        }
        return response()->json($data);
    }

    public function storeSummaryData($request)
    {
        $from_date = date('Y-m-01',strtotime($request->summary_month));
        $to_date = date('Y-m-t',strtotime($request->summary_month));
        $data = [];
        $data['issue_data'] = DB::table('mbm_store_inventory.st_issue as si')
        ->join('mbm_store_inventory.st_issue_details as sid','si.id','sid.issue_id')
        ->join('mr_order_entry as o','si.ref_order_id','o.order_id')
        ->join('mr_style as s','o.mr_style_stl_id','s.stl_id')
        ->leftJoin('mr_material_color as c','sid.clr_id','c.clr_id')
        ->whereBetween('si.issue_date',[$from_date,$to_date])
        ->where('si.unit_id',$request->unit_id)
        ->selectRaw("o.order_id,o.order_code,o.order_qty,s.stl_no,o.mr_buyer_b_id as b_id,c.clr_id,si.issue_date as date,si.unit_id,o.order_delivery_date,
        CASE WHEN c.clr_addt_name IS NOT NULL THEN CONCAT(c.clr_name, ' (', c.clr_addt_name, ')') ELSE c.clr_name END as clr_name,sid.qty,sid.approved_consumption")
        ->get();
        $data['total_issue_qty'] = round(collect($data['issue_data'])->sum('qty'));


        $data['return_data'] = DB::table('mbm_store_inventory.st_return_details as rid')
        ->join('mbm_store_inventory.st_return as ri', 'rid.issue_id', 'ri.id')
        ->join('mr_order_entry as o', 'rid.order_id', 'o.order_id')
        ->join('mr_style as s', 'o.mr_style_stl_id', 's.stl_id')
        ->leftJoin('mr_material_color as c', 'rid.clr_id', 'c.clr_id')
        ->selectRaw("
            o.order_id,
            o.order_code,
            o.order_qty,
            s.stl_no,
            o.mr_buyer_b_id as b_id,
            IFNULL(rid.stock_qty, 0) + IFNULL(rid.inventory_qty, 0) as qty,
            o.order_delivery_date,
            CASE WHEN c.clr_addt_name IS NOT NULL THEN CONCAT(c.clr_name, ' (', c.clr_addt_name, ')') ELSE c.clr_name END as clr_name,
            ri.issue_date as date,
            ri.unit_id
        ")
        ->whereBetween('ri.issue_date', [$from_date, $to_date])
        ->where('ri.unit_id', $request->unit_id)
        // ->groupBy('o.order_id', 'rid.clr_id')
        // ->havingRaw('SUM(IFNULL(rid.stock_qty, 0) + IFNULL(rid.inventory_qty, 0)) > 0') // Ensure no 0 or NULL sum
        ->get();
        $data['total_return_qty'] = round(collect($data['return_data'])->sum('qty'));

        ///
        $query = DB::table('mbm_store_inventory.fabric_color_rolls as fcr')
            ->select(
                'gi.receive_date',
                'gi.mr_supplier_id',
                'gi.mr_buyer_b_id',
                'gi.pkg_uom_id',
                'gi.challan_no',
                'gi.package',
                'fcr.gi_order_id',
                'fcr.gi_clr_id',
                'gi.id as gi_id',
                'gi.direct_status',
                'gi.gate_in_code',
                'gi.import_master_id',
                'fcr.unit_id',
                DB::raw('SUM(fcr.inv_yds) as receive_qty'),
                DB::raw('count(fcr.roll_no) as roll'),
                'fcr.art_id',
            )
            ->leftJoin('mbm_store_inventory.gate_in as gi', 'fcr.gi_id', '=', 'gi.id')
            ->when($from_date && $to_date, function ($q) use ($from_date, $to_date) {
                $q->whereBetween('gi.receive_date', [$from_date, $to_date]);
            })
            ->when(isset($request->unit_id) && !empty($request->unit_id), function ($q) use ($request) {
                $q->where('fcr.unit_id', $request->unit_id);
            })
            ->whereNotNull('fcr.gi_order_id')
            ->groupBy('fcr.gi_order_id', 'fcr.gi_clr_id')
            ->get();



        $dirGateIn = collect($query)->where('direct_status', '1')->pluck('gi_id')->flatten()->unique()->all();
        $importMasterIds = collect($query)->where('direct_status', '0')->pluck('import_master_id')->unique()->all();

        $orderInfo = [];
        if (!empty($dirGateIn)) {
            $dirGateInOrderInfo = DB::table('mbm_store_inventory.direct_gate_in_child as dgic')
                ->leftJoin('cm_pi_details as cpd', 'dgic.pi_id', 'cpd.pi_id')
                ->leftJoin('cm_pi_size_details as cpsd', 'cpd.id', '=', 'cpsd.cm_pi_details_id')
                ->leftJoin('mbmcomm.btb_child_pi as bcp', 'cpd.pi_id', 'bcp.cm_pi_master_id')
                ->leftJoin('mbmcomm.btb_master as bm', 'bcp.btb_master_id', 'bm.id')
                ->whereIn('dgic.gate_in_id', $dirGateIn)
                ->select('cpd.id as cm_pi_details_id', 'cpd.order_id', 'cpd.garments_qty as qty',
                    DB::raw('COALESCE(cpsd.clr_id, cpd.clr_id) as clr_id'),
                    'cpd.consumption', 'cpd.mr_cat_item_id as item_id', 'cpd.pi_id', DB::raw('COALESCE(cpsd.pi_qty, cpd.pi_qty) as pi_qty'), DB::raw("CONCAT_WS('-',cpd.order_id, COALESCE(cpsd.clr_id, cpd.clr_id)) as group_key"), 'bm.lc_number', 'bm.file_id')
                ->groupBy(DB::raw('COALESCE(cpsd.id, cpd.id)'))
                ->get()
                ->toArray();
            $orderInfo = array_merge($orderInfo, $dirGateInOrderInfo);
        }

        // Fetch order information for consignment gate-ins
        if (!empty($importMasterIds)) {
            $consignmentOrderInfo = DB::table('mbmcomm.import_child as ic')
                ->leftJoin('mbmcomm.import_child_pi as pi', 'ic.id', 'pi.import_child_id')
                ->leftJoin('mbmcomm.import_child_item_details as pid', 'ic.id', 'pid.import_child_id')
                ->leftJoin('mbmcomm.btb_child_pi as bcp', 'pi.cm_pi_master_id', 'bcp.cm_pi_master_id')
                ->leftJoin('mbmcomm.btb_master as bm', 'bcp.btb_master_id', 'bm.id')
                ->whereIn('ic.import_id', $importMasterIds)
                ->select('pi.cm_pi_details_id', 'pi.order_id', 'pi.garment_qty as qty', DB::raw('COALESCE(pid.clr_id, pi.clr_id) as clr_id'), 'pi.consumption', 'pi.mr_cat_item_id as item_id', 'pi.cm_pi_master_id as pi_id', DB::raw('COALESCE(pid.pi_qty, pi.pi_qty) as pi_qty'), DB::raw("CONCAT_WS('-',pi.order_id, COALESCE(pid.clr_id, pi.clr_id)) as group_key"), 'bm.lc_number', 'bm.file_id')
                ->groupBy(DB::raw('COALESCE(pid.id, pi.id)'))
                ->get()
                ->toArray();
            $orderInfo = array_merge($orderInfo, $consignmentOrderInfo);
        }
        $details = collect($orderInfo)->groupBy('group_key');

        $ordIds = collect($orderInfo)->pluck('order_id')->unique()->values();

        $orders = DB::table('mr_order_entry as o')
            ->leftJoin('mr_style as s', 'o.mr_style_stl_id', 's.stl_id')
            ->whereIn('o.order_id', $ordIds)
            ->select('o.order_code', 'o.order_id', 'o.pcd', 'o.mr_style_stl_id as stl_id', 's.stl_no', 'o.order_qty', 'o.order_delivery_date', 's.mr_season_se_id as se_id')
            ->get()
            ->keyBy('order_id');

        $received_data = collect([]);
        if (!$query->isEmpty()) {
            $supplier = supplier_by_id();
            $colors = material_color_by_id();
            $buyers = DB::table('mr_buyer')->pluck('b_shortname', 'b_id');
            $uoms = uom_by_id();
            $seasons = DB::table('mr_season')->pluck('se_name', 'se_id');
            $items = item_by_id();
            $unit = DB::table('hr_unit')->pluck('hr_unit_short_name', 'hr_unit_id');
            $pis = pi_by_id();
            $file = DB::table('cm_file')->pluck('file_no', 'id');
            $articles = article_by_id();
            $received_data = $query->map(function ($q) use ($supplier, $buyers, $uoms, $orders, $colors, $seasons, $details, $items, $pis, $articles, $file, $unit) {
                $pi_details = $details[$q->gi_order_id.'-'.$q->gi_clr_id] ?? [];
                $order_details = $orders[$q->gi_order_id] ?? [];
                return (array) [
                    "unit_name" => $unit[$q->unit_id]??null,
                    "receive_date" => $q->receive_date,
                    "supplier" => $supplier[$q->mr_supplier_id]->sup_name ?? '',
                    "buyer" => $buyers[$q->mr_buyer_b_id] ?? null,
                    "challan_no" => $q->challan_no,
                    "stl_no" =>  $order_details->stl_no ?? null,
                    "pi_no" => isset($pi_details[0]) && intval($pi_details[0]->pi_id) > 0 && isset($pis[$pi_details[0]->pi_id]) ? $pis[$pi_details[0]->pi_id]['pi_no'] : 'n/a',
                    "lc_number" => isset($pi_details[0])?$pi_details[0]->lc_number:null,
                    "se_id" => isset($order_details->se_id) && $order_details->se_id != null?($seasons[$order_details->se_id]??null):null,
                    "order_code" =>  $order_details->order_code ?? null,
                    "order_qty" =>  $order_details->order_qty ?? $q->receive_qty,
                    "pcd" =>  $order_details->pcd ?? null,
                    "order_delivery_date" =>  $order_details->order_delivery_date ?? null,
                    "consumption" => isset($pi_details[0]) && $pi_details[0]->consumption?$pi_details[0]->consumption:null,
                    "pi_qty" => isset($pi_details[0]) && $pi_details[0]->pi_qty?$pi_details[0]->pi_qty:$q->receive_qty,
                    "file_no" => (isset($pi_details[0]) && isset($pi_details[0]->file_id) && $file[$pi_details[0]->file_id])?$file[$pi_details[0]->file_id]:null,
                    "item_name" => isset($pi_details[0]) && $pi_details[0]->item_id?$items[$pi_details[0]->item_id]->item_name:'',
                    'description' => null,
                    "color" => $colors[$q->gi_clr_id]->clr_name ?? '',
                    "art_name" => $articles[$q->art_id]->art_name ?? '',
                    "roll" => $q->roll,
                    "package" => $q->package,
                    "uom" => $uoms[$q->pkg_uom_id]->measurement_short_name??'',
                    "receive_qty" => $q->receive_qty,
                ];
            });
        }
        $data['receive_data'] = $received_data;
        $data['total_receive_qty'] = round(collect($data['receive_data'])->sum('receive_qty'));

        return $data;


    }

    public function cutStartSummaryData($request)
    {
        $from_date = date('Y-m-01',strtotime($request->cut_start_month));
        $to_date = date('Y-m-t',strtotime($request->cut_start_month));

        $requisition_data = DB::table('mbm_store_inventory.st_requisition as si')
        ->join('mbm_store_inventory.st_issue as sis', 'si.id', 'sis.requisition_id')
        ->join('mbm_store_inventory.st_issue_details as sid','sis.id','sid.issue_id')
        // ->join('mbm_store_inventory.st_requisition_details as sid', 'si.id', 'sid.requisition_id')

        ->join('mr_order_entry as o', 'si.order_id', 'o.order_id')
        ->join('mr_style as s', 'o.mr_style_stl_id', 's.stl_id')
        ->leftJoin('mr_material_color as c', 'sid.clr_id', 'c.clr_id')
        ->leftJoin('order_color_consumption as occ', function($join) {
            $join->on('occ.order_id', '=', 'o.order_id')
                 ->on('occ.clr_id', '=', 'c.clr_id');
        })
        ->whereBetween('sis.issue_date', [$from_date, $to_date])
        ->whereNotNull('sid.approved_consumption')
        ->where('sis.unit_id', $request->unit_id)
        // ->where('sid.qty', '>', 0)
        ->selectRaw("
            si.id,
            o.order_id,
            o.order_code,
            o.order_qty,
            s.stl_no,
            o.mr_buyer_b_id as b_id,
            c.clr_id,
            sis.issue_date as date,
            si.unit_id,
            o.order_delivery_date,
            CASE WHEN c.clr_addt_name IS NOT NULL THEN CONCAT(c.clr_name, ' (', c.clr_addt_name, ')') ELSE c.clr_name END as clr_name,
            sid.qty,
            sid.approved_consumption as req_consumption,
            IFNULL(occ.bulk_consumption, 0) as bulk_consumption,
            CONCAT_WS('_', o.order_id, c.clr_id) as order_color,
            CONCAT_WS('_', o.order_id, c.clr_id, sis.issue_date) as order_color_date,
            (SELECT SUM(po_qty)
             FROM mr_purchase_order as dp
             WHERE dp.mr_order_entry_order_id = o.order_id
             AND dp.clr_id = c.clr_id) as clr_qty
        ")
        ->orderBy('date', 'asc') // Changed from 'requisition_date' to 'date'
        ->get();

        $requisitionIds = collect($requisition_data)->pluck('id')->unique()->values()->all();

        $issues = DB::table('mbm_store_inventory.st_issue as si')
        ->join('mbm_store_inventory.st_issue_details as sid','si.id','sid.issue_id')
        ->join('mbm_store_inventory.st_requisition as sr','si.requisition_id','sr.id')
        ->join('mr_order_entry as o','si.ref_order_id','o.order_id')
        ->join('mr_style as s','o.mr_style_stl_id','s.stl_id')
        ->leftJoin('mr_material_color as c','sid.clr_id','c.clr_id')
        ->whereNotNull('sid.approved_consumption')
        ->whereIn('si.requisition_id',$requisitionIds)
        ->whereBetween('si.issue_date',[$from_date,$to_date])
        ->where('si.unit_id',$request->unit_id)
        ->selectRaw("si.issue_date,si.ref_order_id as order_id,sid.clr_id,sid.qty,sid.approved_consumption,CONCAT_WS('_',si.ref_order_id,sid.clr_id,si.issue_date) as gkey")
        ->get()->groupBy('gkey')->map(function($q,$key){
            return (Object)[
                'approved_consumption' => $q->max('approved_consumption'),
                'issue_qty' => round($q->sum('qty')),
                'order_color_date' => $key,
            ];
        });

        // dd(array_diff(collect($issues)->pluck('order_color_date')->all(),collect($requisition_data)->pluck('order_color_date')->all()));

        $data['requisition_data'] =  collect($requisition_data)->groupBy('order_color_date')->map(function($q) use ($issues){
            $reqData = $q->first();
            return (Object)[
                "id"=> $reqData->id,
                "order_id"=> $reqData->order_id,
                "order_code"=> $reqData->order_code,
                "order_qty"=> $reqData->order_qty,
                "stl_no"=> $reqData->stl_no,
                "b_id"=> $reqData->b_id,
                "clr_id"=> $reqData->clr_id,
                "date"=> $reqData->date,
                "unit_id"=> $reqData->unit_id,
                "order_delivery_date"=> $reqData->order_delivery_date,
                "clr_name"=> $reqData->clr_name,
                "qty"=> round($q->sum('qty')),
                "req_consumption"=> $reqData->req_consumption,
                "bulk_consumption"=> $reqData->bulk_consumption,
                "order_color"=> $reqData->order_color,
                "order_color_date"=> $reqData->order_color_date,
                "clr_qty"=> $reqData->clr_qty,
                "issue_consumption"=> isset($issues[$reqData->order_color_date]) ? $issues[$reqData->order_color_date]->approved_consumption : 0,
                "issue_qty"=> isset($issues[$reqData->order_color_date]) ? round($issues[$reqData->order_color_date]->issue_qty) : 0,
                "required_qty"=> round(($reqData->bulk_consumption ?? 0) * ($reqData->clr_qty ?? 0)),
            ];
        })->values();

        $data['total_order'] = collect($data['requisition_data'])->pluck('order_id')->unique()->count();
        $data['total_order_qty'] = round(collect($data['requisition_data'])->groupBy('order_color')->map(function($q){
            return $q->first()->clr_qty;
        })->sum());
        $data['total_required_qty'] = round(collect($data['requisition_data'])
        ->groupBy('order_color')->map(function($q){
            return $q->first()->required_qty;
        })->sum());
        $data['total_requisition_qty'] = round(collect($data['requisition_data'])->sum('qty'));
        $data['total_issue_qty'] = round(collect($data['requisition_data'])->sum('issue_qty'));

        return $data;

    }

    public function cutCompleteSummaryData($request)
    {
        $from_date = date('Y-m-01',strtotime($request->cut_complete_month)).' 00:00:01';
        $to_date = date('Y-m-t',strtotime($request->cut_complete_month)).' 23:59:59';
        $data['cut_complete'] = DB::table('mbm_production.cut_complete as cc')
        ->join('mr_order_entry as o', 'cc.order_id', 'o.order_id')
        ->join('mr_style as s', 'o.mr_style_stl_id', 's.stl_id')
        ->join('mr_material_color as c', 'cc.clr_id', 'c.clr_id')
        ->leftJoin(DB::raw("
            (SELECT dp.mr_order_entry_order_id, dp.clr_id, SUM(dp.po_qty) as clr_qty
            FROM mr_purchase_order as dp
            GROUP BY dp.mr_order_entry_order_id, dp.clr_id
            ) as po
        "), function ($join) {
            $join->on('po.mr_order_entry_order_id', '=', 'o.order_id')
                ->on('po.clr_id', '=', 'c.clr_id');
        })
        ->leftJoin(DB::raw("
            (SELECT si.ref_order_id, sid.clr_id, MAX(sid.approved_consumption) as consumption, SUM(sid.qty) as issue_qty
            FROM mbm_store_inventory.st_issue as si
            INNER JOIN mbm_store_inventory.st_issue_details as sid ON si.id = sid.issue_id
            WHERE sid.qty > 0
            GROUP BY si.ref_order_id, sid.clr_id
            ) as issue_data
        "), function ($join) {
            $join->on('issue_data.ref_order_id', '=', 'o.order_id')
                ->on('issue_data.clr_id', '=', 'c.clr_id');
        })
        ->leftJoin(DB::raw("
            (SELECT si.order_id, si.clr_id, si.achieve_consumption, si.fabric_req_qty
            FROM mbm_production.cut_plan_order_color_achieve_consumption as si) as achieve_data
        "), function ($join) {
            $join->on('achieve_data.order_id', '=', 'o.order_id')
                ->on('achieve_data.clr_id', '=', 'c.clr_id');
        })
        ->whereBetween('cc.created_at', [$from_date, $to_date])
        ->where('o.unit_id', $request->unit_id)
        ->selectRaw("
            o.order_id, o.order_code, o.order_qty, s.stl_no, o.mr_buyer_b_id as b_id,
            c.clr_id, DATE_FORMAT(cc.created_at, '%Y-%m-%d') as complete_date,CONCAT_WS('_',o.order_id,c.clr_id) as order_color,
            o.unit_id, o.order_delivery_date,
            CASE WHEN c.clr_addt_name IS NOT NULL THEN CONCAT(c.clr_name, ' (', c.clr_addt_name, ')') ELSE c.clr_name END as clr_name,
            IFNULL(po.clr_qty, 0) as clr_qty,
            IFNULL(issue_data.consumption, 0) as consumption,
            IFNULL(issue_data.issue_qty, 0) as issue_qty,
            IFNULL(achieve_data.achieve_consumption, 0) as achieve_consumption,
            IFNULL(achieve_data.fabric_req_qty, 0) as fabric_req_qty
        ")
        ->get()
        ->map(function ($q) {
            // $q->used_qty = number_format(($q->consumption ?? 0) * ($q->clr_qty ?? 0),2,'.','');
            $q->short_qty = round($q->issue_qty - $q->fabric_req_qty) ?? 0;
            return $q;
        })->values();


        $data['total_order'] = collect($data['cut_complete'])->pluck('order_id')->unique()->count();
        $data['total_order_qty'] = round(collect($data['cut_complete'])->groupBy('order_color')->map(function($q){
            return $q->first()->clr_qty;
        })->sum());

        $data['total_issue_qty'] = round(collect($data['cut_complete'])->sum('issue_qty'));
        $data['total_used_qty'] = round(collect($data['cut_complete'])->sum('fabric_req_qty'));
        $data['total_short_qty'] = round(collect($data['cut_complete'])->sum('short_qty'));
        return $data;

    }

    public function cuttingSummary($request)
    {
        $from_date = date('Y-m-01',strtotime($request->cut_summary_month));
        $to_date   = date('Y-m-t',strtotime($request->cut_summary_month));

        $unit_id = $request->unit_id;

        $monthly_cutting_targets = DB::table('line_loading_plan as llp')
            ->selectRaw("llt.plan_target as cutting_plan_qty,llp.order_no,llp.style_no,llp.po_no,llp.color_name,o.order_id,llp.order_no,o.bulk_consumption")
            ->join('line_loading_target as llt', 'llt.line_loading_id', 'llp.id')
            ->join('mr_order_entry as o', 'llp.order_no', 'o.order_code')
            ->where('llp.unit_id', $unit_id)
            ->whereBetween('llt.plan_date', [$from_date,$to_date])
            ->get();

        $orderIds = collect($monthly_cutting_targets)->pluck('order_id')->unique()->all();

        $monthly_cutting_achieve = DB::table("daily_productions as p")
        ->join('mr_order_entry as o','p.order_id','o.order_id')
        ->selectRaw("p.order_id,o.bulk_consumption,SUM(p.prod_qty) as prod_qty")
        ->where([['p.prod_unit_id', $unit_id],['p.mr_operation_type_id',1]])
        ->whereBetween('p.prod_date', [$from_date,$to_date])
        ->groupBy('p.order_id')
        ->get();

        $planAndCuttingAchieveOrderIds = array_merge($orderIds,collect($monthly_cutting_achieve)->pluck('order_id')->all());

        $ord_bom_cost_bk = collect(DB::table('mr_order_bom_costing_booking as bom')
            ->join('mr_order_entry as o','bom.order_id','o.order_id')
            ->select('bom.mr_cat_item_id', 'bom.id as bom_cost_bk_id', 'bom.consumption','bom.order_id','bom.garments_qty','o.bulk_consumption',DB::raw("(bom.garments_qty * IFNULL(o.bulk_consumption,0)) as bulk_required_qty"),
            'bom.extra_percent', DB::raw('FORMAT(((bom.consumption * IFNULL(bom.extra_percent,0))/100) + bom.consumption, 4) as unit_consumption'),'bom.size')
            ->whereIn('bom.order_id', $planAndCuttingAchieveOrderIds)
            ->where('bom.mr_material_category_mcat_id', 1)
            ->get()
            ->groupBy('order_id'))->map(function($q){
                return $q->sortByDesc('unit_consumption')->first();
            });


        $monthly_fabric_required_qty = collect(DB::table('cm_pi_details')
        ->select('pi_id', 'mr_order_bom_costing_booking_id as bom_cost_bk_id', 'consumption as pi_consumption','order_id', 'garments_qty','pi_qty','size')
        ->whereIn('order_id', $planAndCuttingAchieveOrderIds)
        ->whereIn('mr_order_bom_costing_booking_id',collect($ord_bom_cost_bk)->pluck('bom_cost_bk_id')->all())
        ->get()
        ->groupBy('order_id'))->map(function($q){
            // $data = $q->first();
            $gmt_qty = $q->sum('garments_qty') ?? 0;
            $pi_qty = $q->sum('pi_qty') ?? 0;
            return $gmt_qty > 0 && $pi_qty > 0 ? ($pi_qty/$gmt_qty) : 0;
            // return (Object)[
            //     'order_id' => $data->order_id,
            //     'bom_cost_bk_id' => $data->bom_cost_bk_id,
            //     'pi_consumption' => $gmt_qty > 0 && $pi_qty > 0 ? ($pi_qty/$gmt_qty) : 0,
            //     'garment_qty' => $gmt_qty,
            //     'width' => $data->size,
            //     'pi_qty' => $pi_qty,
            //     'required_qty' => ($gmt_qty > 0 && $pi_qty > 0 ? ($pi_qty/$gmt_qty) : 0) * $gmt_qty,
            // ];
        })->all();


        $monthly_cutting_targets = collect($monthly_cutting_targets)->map(function($q) use ($monthly_fabric_required_qty){
            $q->bulk_consumption = $q->bulk_consumption ? $q->bulk_consumption : (isset($monthly_fabric_required_qty[$q->order_id]) ? $monthly_fabric_required_qty[$q->order_id] : 0);
            $q->required_fabric_qty = ($q->bulk_consumption??0) * $q->cutting_plan_qty;
            return $q;
        });

        $target_orders_consumptions = $monthly_cutting_targets->pluck('bulk_consumption','order_id')->all();

        $data['total_cutting_plan']       = round(collect($monthly_cutting_targets)->sum('cutting_plan_qty'));
        $data['total_cutting_achieve']    = round(collect($monthly_cutting_achieve)->whereIn('order_id',$orderIds)->sum('prod_qty'));
        $data['cutting_achieve']          = round(collect($monthly_cutting_achieve)->sum('prod_qty'));
        $data['total_cutting_incomplete'] = $data['total_cutting_plan'] - $data['total_cutting_achieve'];
        $data['booking_required_qty']     = round(collect($monthly_cutting_targets)->sum('required_fabric_qty'));
        $data['bulk_required_qty']        = round(collect($monthly_cutting_achieve)->whereIn('order_id',$orderIds)->map(function($q) use ($target_orders_consumptions){
            return $q->prod_qty * (isset($target_orders_consumptions[$q->order_id]) ? $target_orders_consumptions[$q->order_id] : 0);
        })->sum());
        $data['cutting_issue'] = round(collect($monthly_cutting_achieve)->map(function($q) use ($monthly_fabric_required_qty){
            return $q->prod_qty * ($q->bulk_consumption ? $q->bulk_consumption : (isset($monthly_fabric_required_qty[$q->order_id]) ? $monthly_fabric_required_qty[$q->order_id] : 0));
        })->sum());
        $data['cutting_wastage_pct']      = DB::table('mbm_production.cut_plan_order_color_achieve_consumption')->whereIn('order_id', $orderIds)->avg('cut_waste_pct');
        $data['access_short_cutting_pct'] = $data['total_cutting_plan'] > 0 && $data['total_cutting_achieve'] > 0 ? round(($data['total_cutting_achieve']/$data['total_cutting_plan']) * 100) : 0;

        $issue_data = DB::table('mbm_store_inventory.st_issue as si')
        ->join('mbm_store_inventory.st_issue_details as sid','si.id','sid.issue_id')
        ->join('mr_order_entry as o','si.ref_order_id','o.order_id')
        ->whereBetween('si.issue_date',[$from_date,$to_date])
        ->where('si.unit_id',$request->unit_id)
        ->selectRaw("o.order_id,sid.qty+sid.stock as qty,sid.req_qty")
        ->get();

        $data['total_issue_qty'] = round(collect($issue_data)->whereIn('order_id',$orderIds)->sum('qty'));
        $data['total_issue_req_qty'] = round(collect($issue_data)->whereIn('order_id',$orderIds)->sum('req_qty'));

        $cutCompleteData = $data['cut_complete'] = DB::table('mbm_production.cut_complete as cc')
        ->join('mr_order_entry as o', 'cc.order_id', 'o.order_id')
        ->join('mr_style as s', 'o.mr_style_stl_id', 's.stl_id')
        ->join('mr_material_color as c', 'cc.clr_id', 'c.clr_id')
        ->leftJoin(DB::raw("
            (SELECT dp.mr_order_entry_order_id, dp.clr_id, SUM(dp.po_qty) as clr_qty
            FROM mr_purchase_order as dp
            GROUP BY dp.mr_order_entry_order_id, dp.clr_id
            ) as po
        "), function ($join) {
            $join->on('po.mr_order_entry_order_id', '=', 'o.order_id')
                ->on('po.clr_id', '=', 'c.clr_id');
        })
        ->leftJoin(DB::raw("
            (SELECT si.ref_order_id, sid.clr_id, MAX(sid.approved_consumption) as consumption, SUM(sid.qty) as issue_qty
            FROM mbm_store_inventory.st_issue as si
            INNER JOIN mbm_store_inventory.st_issue_details as sid ON si.id = sid.issue_id
            WHERE sid.qty > 0
            GROUP BY si.ref_order_id, sid.clr_id
            ) as issue_data
        "), function ($join) {
            $join->on('issue_data.ref_order_id', '=', 'o.order_id')
                ->on('issue_data.clr_id', '=', 'c.clr_id');
        })
        ->leftJoin(DB::raw("
            (SELECT si.order_id, si.clr_id, si.achieve_consumption, si.fabric_req_qty
            FROM mbm_production.cut_plan_order_color_achieve_consumption as si) as achieve_data
        "), function ($join) {
            $join->on('achieve_data.order_id', '=', 'o.order_id')
                ->on('achieve_data.clr_id', '=', 'c.clr_id');
        })
        // ->whereBetween('cc.created_at', [$from_date, $to_date])
        ->where('o.unit_id', $request->unit_id)
        ->whereIn('o.order_id',collect($issue_data)->whereIn('order_id',$orderIds)->pluck('order_id')->unique()->all())
        ->selectRaw("
            o.order_id, o.order_code, o.order_qty, s.stl_no, o.mr_buyer_b_id as b_id,
            c.clr_id, DATE_FORMAT(cc.created_at, '%Y-%m-%d') as complete_date,CONCAT_WS('_',o.order_id,c.clr_id) as order_color,
            o.unit_id, o.order_delivery_date,
            CASE WHEN c.clr_addt_name IS NOT NULL THEN CONCAT(c.clr_name, ' (', c.clr_addt_name, ')') ELSE c.clr_name END as clr_name,
            IFNULL(po.clr_qty, 0) as clr_qty,
            IFNULL(issue_data.consumption, 0) as consumption,
            IFNULL(issue_data.issue_qty, 0) as issue_qty,
            IFNULL(achieve_data.achieve_consumption, 0) as achieve_consumption,
            IFNULL(achieve_data.fabric_req_qty, 0) as fabric_req_qty
        ")
        ->get();
        // dd(implode(',',collect($issue_data)->whereIn('order_id',$orderIds)->pluck('order_id')->unique()->all()));
        $data['total_used_qty'] = round(collect($cutCompleteData)->sum('fabric_req_qty'));
        // $data['cutting_fabric_consumed'] = round(collect($cutCompleteData)->sum('fabric_req_qty'));
        return $data;
    }
}
