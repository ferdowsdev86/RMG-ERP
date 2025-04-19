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
        $data['buyers'] = DB::table("mr_buyer")->pluck('b_shortname','b_id')->toArray();
        return view('general_setting.fabric-usage-dashboard',compact('data'));
    }

    public function dashboardData(Request $request)
    {
        if($request->type == 'store_summary')
        {
            $data = $this->storeSummaryData($request);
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
        ->orderByDesc('si.issue_date')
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
        ->orderByDesc('ri.issue_date')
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



        $dirGateIn = collect($query)->where('direct_status', '1')->pluck('gi_id')->unique()->all();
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
                // ->groupBy(DB::raw('COALESCE(cpsd.id, cpd.id)'))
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
                // ->groupBy(DB::raw('COALESCE(pid.id, pi.id)'))
                ->get()
                ->toArray();
                // dd($consignmentOrderInfo->where('order_id',17565));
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
            // dd($query->where('gate_in_code','250316090143206'));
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
                    "gate_in_code" => $q->gate_in_code,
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
            })->sortByDesc('receive_date')->values();
        }
        $data['receive_data'] = $received_data;
        $data['total_receive_qty'] = round(collect($data['receive_data'])->sum('receive_qty'));

        return $data;


    }


    public function cuttingSummary($request)
    {
        $from_date = date('Y-m-01',strtotime($request->cut_summary_month));
        $to_date   = date('Y-m-t',strtotime($request->cut_summary_month));
        $unit_id = $request->unit_id;
        $stl_id = $request->stl_id ?? null;
        $order_id = $request->order_id ?? null;

        $monthly_cutting_targets = DB::table('line_loading_plan as llp')
            ->selectRaw("llt.plan_target as cutting_plan_qty,llp.order_no,llp.style_no,llp.po_no,llp.color_name,o.order_id,llp.order_no,o.bulk_consumption")
            ->join('line_loading_target as llt', 'llt.line_loading_id', 'llp.id')
            ->join('mr_order_entry as o', 'llp.order_no', 'o.order_code')
            ->where('llp.unit_id', $unit_id)
            ->whereBetween('llt.plan_date', [$from_date,$to_date])
            ->get();
        $garment_types = garment_type_by_id();
        $order_colors = DB::table("mbm_production.cut_plan_po_size as cpps")
        ->join('mbm_production.cut_plan_master as cpm','cpps.cpm_id','cpm.id')
        ->join('mr_purchase_order as po','cpps.po_id','po.po_id')
        ->join('mr_material_color as c','po.clr_id','c.clr_id')
        ->join('mr_order_entry as o','po.mr_order_entry_order_id','o.order_id')
        ->join('mr_style as s','o.mr_style_stl_id','s.stl_id')
        ->leftJoin('mr_season as ms','s.mr_season_se_id','ms.se_id')
        ->leftJoin('mbm_production.cut_complete as cc',function($join){
            $join->on('o.order_id','=','cc.order_id')->on('c.clr_id','=','cc.clr_id');
        })
        ->join(DB::raw("(SELECT bcm1.* FROM mbm_production.bundle_cut_master bcm1
            WHERE bcm1.id = (SELECT MIN(bcm2.id)
                         FROM mbm_production.bundle_cut_master bcm2
                         WHERE bcm2.cpm_id = bcm1.cpm_id)) as bcm"),
            'cpps.cpm_id', '=', 'bcm.cpm_id')
        ->selectRaw("o.order_id,o.order_code,o.order_qty,cpm.unit_id,s.stl_id,CONCAT_WS(' ',s.stl_no,ms.se_name) as stl_no,s.gmt_id,cpps.cpm_id,DATE_FORMAT(cc.created_at,'%Y-%m-%d') as close_date,
            cpm.clr_qty,cpm.total_plan_cut_qty,c.clr_id,CASE WHEN c.clr_addt_name IS NOT NULL THEN CONCAT(c.clr_name,' (',c.clr_addt_name,')') ELSE c.clr_name END as clr_name,
            CONCAT_WS('_',o.order_id,c.clr_id) as order_color,
            CONCAT_WS('_',o.order_id,c.clr_id,cpm.id) as gkey,
            bcm.id as first_bundle_id,
            bcm.created_at as start_date,o.mr_buyer_b_id as buyer_id
        ")
        ->when($unit_id,function($q) use ($unit_id){
            $q->where('cpm.unit_id',$unit_id);
        })
        ->when($stl_id,function($q) use ($stl_id){
            $q->where('o.mr_style_stl_id',$stl_id);
        })
        ->when($order_id,function($q) use ($order_id){
            $q->where('o.order_id',$order_id);
        })
        // ->when($from_date && $to_date,function($q) use ($from_date,$to_date){
        //     $q->whereBetween('cc.created_at',[$from_date.' 00:00:01',$to_date.' 23:59:59']);
        // })
        ->when($from_date && $to_date, function ($q) use ($from_date, $to_date) {
            $q->whereBetween('bcm.created_at', [$from_date . ' 00:00:01', $to_date . ' 23:59:59']);
        })
        // ->when(count($poIds) > 0,function($q) use ($poIds){
        //     $q->whereIn('cpps.po_id',$poIds);
        // })
        ->groupBy('o.order_id','c.clr_id','cpm.id')
        ->orderBy('bcm.created_at','ASC')
        ->get();

        $order_ids = $order_colors->pluck('order_id')->unique()->all();
        $clr_ids = $order_colors->pluck('clr_id')->unique()->all();
        $cpm_ids = $order_colors->pluck('cpm_id')->unique()->all();

        $po_data = DB::table("mbm_production.cut_plan_po_size as cpps")
        ->join('mr_purchase_order as po','cpps.po_id','po.po_id')
        ->join('mr_material_color as c','po.clr_id','c.clr_id')
        ->join('mr_country as cn','po.po_delivery_country','cn.cnt_id')
        ->selectRaw("po.po_id,po.po_no,po.po_qty,po.po_ex_fty,po.clr_id,cn.cnt_name,CONCAT_WS('_',cpps.cpm_id,po.mr_order_entry_order_id,c.clr_id) as gkey")
        ->whereIn('cpps.cpm_id',$cpm_ids)
        ->groupBy('cpps.po_id')
        ->get();

        $group_po_data = $po_data->groupBy('gkey')->all();

        $order_color_issue = DB::table("mbm_store_inventory.st_issue as si")
        ->join("mbm_store_inventory.st_issue_details as sid",'si.id','sid.issue_id')
        ->whereIn('si.ref_order_id',$order_ids)
        ->whereIn('sid.clr_id',$clr_ids)
        ->selectRaw("si.ref_order_id as order_id,sid.clr_id,AVG(sid.approved_consumption) as consumption,SUM(sid.qty) as issue_qty,SUM(sid.req_qty) as req_qty,CONCAT_WS('_',si.ref_order_id,sid.clr_id) as order_clr")
        ->groupBy('si.ref_order_id','sid.clr_id')
        ->get()
        ->keyBy('order_clr');

        $cutting_laysheets = DB::table('mbm_production.laysheet as l')
        ->join('mbm_production.bundle_cut_master as bc', 'l.cpms_id', 'bc.st_marker_id')
        ->join('mbm_production.bundle_cut_size as bcs','bc.id','bcs.bcm_id')
        ->join('mr_purchase_order as po','bcs.po_id','po.po_id')
        ->selectRaw("l.id AS laysheet_id,po.mr_order_entry_order_id as order_id,po.clr_id,CONCAT_WS('_',po.mr_order_entry_order_id,po.clr_id) as order_color")
        ->whereIn('l.cpm_id', $cpm_ids)
        ->groupBy('l.id','po.mr_order_entry_order_id','po.clr_id')
        ->get()->groupBy('order_color')->map(function($q){
            return $q->pluck('laysheet_id')->unique()->all();
        })->all();

        $laysheet_rolls = DB::table('mbm_production.laysheet_rolls as lr')
        ->join('mbm_production.laysheet as l', 'lr.ls_id', '=', 'l.id')
        ->selectRaw("
            l.id AS laysheet_id,l.cpm_id,l.marker_efficiency,
            IFNULL(SUM(lr.replaced_qty),0) AS replaced_qty,
            IFNULL(SUM(lr.defect_panel),0) AS defect_panel,
            SUM(CASE WHEN COALESCE(lr.stock_remaining_qty,lr.remaining_qty) >= 10 THEN COALESCE(lr.stock_remaining_qty,lr.remaining_qty) ELSE 0 END) AS usable_end_bit,
            SUM(CASE WHEN lr.extra_roll_remaining_qty >= 10 THEN lr.extra_roll_remaining_qty ELSE 0 END) AS extra_usable_end_bit,
            IFNULL(SUM(lr.lay),0) as total_lay,l.total_fabric_cutting_qty,l.total_fabric_qty,
            IFNULL(SUM(lr.used_qty),0) as total_fabric_used_qty,
           GREATEST(0, l.total_fabric_short_qty) as short_qty
        ")
        ->whereIn('l.cpm_id', $cpm_ids)
        ->groupBy('l.id')
        ->get();

        $laysheet_roll_end_bits = DB::table('mbm_production.laysheet_rolls as lr')
        ->join('mbm_store_inventory.st_inventory as si','lr.roll_no','si.roll')
        ->join('mbm_production.laysheet as l', 'lr.ls_id', '=', 'l.id')
        ->selectRaw("l.id AS laysheet_id,lr.roll_no,GREATEST(0,si.laysheet_remaining_qty) as remaining_qty")
        ->whereIn('l.cpm_id', $cpm_ids)
        ->groupBy('lr.roll_no')
        ->having('remaining_qty', '>', 0)
        ->get();

        $laysheet_extra_unused_end_bits = DB::table('mbm_production.laysheet_rolls as lr')
        ->join('mbm_store_inventory.st_inventory as si','lr.extra_roll_no','si.roll')
        ->join('mbm_production.laysheet as l', 'lr.ls_id', '=', 'l.id')
        ->selectRaw("l.id AS laysheet_id,lr.roll_no,GREATEST(0,si.laysheet_remaining_qty) as remaining_qty")
        ->whereIn('l.cpm_id', $cpm_ids)
        ->groupBy('lr.roll_no')
        ->having('remaining_qty', '>', 0)
        ->get();
        $generated_at   = date('d F, Y h:i: A');
        $generated_by   = auth()->user()->name;

        $order_colors = collect($order_colors)->map(function($q) use ($order_color_issue,$cutting_laysheets,
        $laysheet_rolls,$laysheet_roll_end_bits,$laysheet_extra_unused_end_bits,$group_po_data,$garment_types){
            $laysheetIds = $cutting_laysheets[$q->order_color] ?? [];
            $rolls = count($laysheetIds) > 0 ? $laysheet_rolls->whereIn('laysheet_id',$laysheetIds) : collect([]);
            $enbBitrolls = count($laysheetIds) > 0 ? $laysheet_roll_end_bits->whereIn('laysheet_id',$laysheetIds) : collect([]);
            $enbBitExtrarolls = count($laysheetIds) > 0 ? $laysheet_extra_unused_end_bits->whereIn('laysheet_id',$laysheetIds) : collect([]);
            $q->clr_qty_with_pct = $q->total_plan_cut_qty > 0 && $q->clr_qty > 0 ?   number_format(($q->total_plan_cut_qty/$q->clr_qty)*100,2,'.','') : 0;

            $q->consumption = $order_color_issue[$q->order_color]->consumption ?? 0;
            $q->required_qty = round($q->consumption * $q->clr_qty);
            $q->issue_qty = $order_color_issue[$q->order_color]->issue_qty ?? 0;
            $q->total_cutting_qty = $rolls->sum('total_fabric_cutting_qty');
            $q->total_panel = $q->total_cutting_qty * 4;
            $q->defect_panel = $rolls->sum('defect_panel');
            $q->defect_pct = $q->total_cutting_qty > 0 ? number_format(($q->defect_panel/$q->total_cutting_qty)*100,3,'.','') : 0;

            $q->fabric_used_qty = $rolls->sum('total_fabric_used_qty');
            $q->replaced_qty = $rolls->sum('replaced_qty');

            $q->marker_efficiency = (float) $rolls->groupBy('laysheet_id')->map(function($m){
                return (float) number_format($m->first()->marker_efficiency,2,'.','') ?? null;
            })->filter()->avg();

            // $q->end_bit = $rolls->sum('usable_end_bit') + $rolls->sum('extra_usable_end_bit');
            $q->cut_qty_with_pct = $q->total_plan_cut_qty > 0 && $q->total_cutting_qty > 0 ? (float) number_format(($q->total_cutting_qty/$q->clr_qty)*100,2,'.','') : 0;
            $q->unused_end_bits = ($enbBitrolls->where('remaining_qty','<',$q->consumption)->sum('remaining_qty') ?? 0) + ($enbBitExtrarolls->where('remaining_qty','<',$q->consumption)->sum('remaining_qty') ?? 0);
            $q->end_bit = ($enbBitrolls->where('remaining_qty','>=',$q->consumption)->sum('remaining_qty') ?? 0) + ($enbBitExtrarolls->where('remaining_qty','>=',$q->consumption)->sum('remaining_qty') ?? 0);
            $q->total_fabric_used_qty = $q->fabric_used_qty + $q->replaced_qty + $q->unused_end_bits;
            $q->achieve_consumption = $q->total_cutting_qty > 0 ? number_format($q->total_fabric_used_qty/$q->total_cutting_qty,2,'.','') : 0;
            $q->total_fabric_length = $q->total_fabric_used_qty +  $q->end_bit;
            $q->access_short = $q->total_fabric_length - $q->issue_qty;
            $q->wastage_pct = $q->total_fabric_used_qty > 0 ? (float) number_format((($q->replaced_qty + $q->unused_end_bits + ($q->fabric_used_qty*0.01))/$q->total_fabric_used_qty)*100,2,'.','') : 0;
            $q->po_list = $group_po_data[$q->cpm_id.'_'.$q->order_id.'_'.$q->clr_id] ?? [];
            $q->total_po = count($q->po_list);
            $q->garment_type = $garment_types[$q->gmt_id]->gmt_name ?? null;
            return $q;
        });

        $summary = (Object)[];
        $closed_orders = collect($order_colors)->whereNotNull('close_date')->whereBetween('close_date',[$from_date,$to_date]);
        $pending_orders = collect($order_colors)->whereNull('close_date');

        $summary->total_style = $order_colors->pluck('stl_id')->unique()->filter()->count();
        $summary->total_order = $order_colors->pluck('order_id')->unique()->filter()->count();
        $summary->closed_order = $closed_orders->count();
        $data['closed_order_data'] = $closed_orders->values();
        $data['pending_order_data'] = $pending_orders->values();
        $summary->total_po = count($po_data);
        $summary->closed_po = $closed_orders->sum('total_po');
        $summary->po_close_pending = $summary->total_po -  $summary->closed_po;
        // $summary->total_plan_cut_qty = $order_colors->sum('total_plan_cut_qty');
        $summary->total_plan_cut_qty = $monthly_cutting_targets->sum('cutting_plan_qty');
        $summary->total_cutting_qty = $closed_orders->sum('total_cutting_qty');
        $summary->total_issue_qty = $order_colors->sum('issue_qty');
        $summary->total_used_qty = $closed_orders->sum('total_fabric_used_qty');
        $summary->total_end_bit_qty = $closed_orders->sum('end_bit');
        $summary->avg_cut_pct = number_format($closed_orders->avg('cut_qty_with_pct'),2,'.','');
        $summary->avg_bulk_consumption = number_format($closed_orders->avg('consumption'),2,'.','');
        $summary->avg_achieve_consumption = number_format($closed_orders->avg('achieve_consumption'),2,'.','');

        $summary->fabric_used_qty = $closed_orders->sum('fabric_used_qty');
        $summary->replaced_qty = $closed_orders->sum('replaced_qty');
        $summary->unused_end_bits = $closed_orders->sum('unused_end_bits');
        $summary->total_fabric_used_qty = $closed_orders->sum('total_fabric_used_qty');
        $summary->wastage_fabric = number_format($summary->fabric_used_qty*0.01,2,'.','');
        $summary->totoal_wastage_fabric = number_format($summary->replaced_qty + $summary->unused_end_bits + $summary->wastage_fabric,2,'.','');
        $summary->wastage_pct = $summary->total_fabric_used_qty > 0 ? (float) number_format(($summary->totoal_wastage_fabric/$summary->total_fabric_used_qty)*100,2,'.','') : 0;

        // dd($summary);
        $data['summary'] = $summary;
        $data['low_cut_percent'] = $closed_orders->where('cut_qty_with_pct','>',0)->filter(function ($q) {
            return $q->clr_qty_with_pct > $q->cut_qty_with_pct;
        })->sortBy(fn($q) => (float) $q->cut_qty_with_pct)->values();

        $data['high_wastage'] = $closed_orders->sortByDesc('wastage_pct')->values();
        $data['high_marker_efficiency'] = $closed_orders->where('marker_efficiency','>',0)->sortByDesc('marker_efficiency')->take(5)->map(function($q){
            return [
                'gkey' => $q->gkey,
                'order_code' => $q->order_code,
                'clr_name' => $q->clr_name,
                'stl_no' => $q->stl_no,
                'garment_type' => $q->garment_type,
                'marker_efficiency' => (float) number_format($q->marker_efficiency,2,'.',''),
            ];
        })->values();
        $data['low_marker_efficiency'] = $closed_orders->where('marker_efficiency','>',0)->whereNotIn('gkey',collect($data['high_marker_efficiency'])->pluck('gkey')->all())->sortBy('marker_efficiency')->take(5)->map(function($q){
            return [
                'gkey' => $q->gkey,
                'order_code' => $q->order_code,
                'clr_name' => $q->clr_name,
                'stl_no' => $q->stl_no,
                'garment_type' => $q->garment_type,
                'marker_efficiency' => (float) number_format($q->marker_efficiency,2,'.',''),
            ];
        })->values();

        $data['increase_in_consumption'] = $closed_orders->where('achieve_consumption','>',0)->filter(function ($q) {
            return $q->consumption < $q->achieve_consumption;
        })->sortByDesc(fn($q) => (float) $q->achieve_consumption)->values();
        $data['decrease_in_consumption'] = $closed_orders->where('achieve_consumption','>',0)->filter(function ($q) {
            return $q->consumption > $q->achieve_consumption;
        })->sortBy(fn($q) => (float) $q->achieve_consumption)->values();
        $data['cut_complete'] = $closed_orders->values();
        $data['cutting_laysheets'] = $cutting_laysheets;
        return $data;
    }
}
