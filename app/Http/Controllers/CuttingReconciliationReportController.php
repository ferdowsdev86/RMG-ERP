<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Merch\MrPurchaseOrder;
use App\Models\ProductionTracking\CutComplete;
use App\Models\ProductionTracking\CutPlanMaster;
use App\Models\ProductionTracking\LaysheetRoll;
use App\Models\StoreInventory\StInventory;
use App\Packages\PoClosing\PoOperationClose;

use function GuzzleHttp\json_decode;

class CuttingReconciliationReportController extends Controller
{
    public function __construct()
    {
        ini_set('zlib.output_compression', 1);
        ini_set('max_execution_time', 1500);
    }

    public function index(Request $request)
    {
        if(auth()->user()->hasRole('Super Admin') || auth()->user()->hasRole('Top Management'))
        {
            $units = DB::table('hr_unit')->whereIn('hr_unit_id',[1,2,3])->select('hr_unit_id','hr_unit_name','hr_unit_short_name')->orderBy('hr_unit_id','asc')->get()->toArray();
            array_unshift($units, (object) ["hr_unit_id" => -1, "hr_unit_name" => "All", "hr_unit_short_name" => "All"]);
            $default_unit_id = -1;
        }else{
            $units = collect(DB::table('hr_unit')->whereIn('hr_unit_id',auth()->user()->unit_permissions())->select('hr_unit_id','hr_unit_name','hr_unit_short_name')->orderBy('hr_unit_id','asc')->get())->whereIn('hr_unit_id',[1,2,3])->toArray();
            $default_unit_id = count($units) > 0 ? collect($units)->first()->hr_unit_id : null;
        }
        $buyers = DB::table("mr_buyer")->pluck('b_shortname','b_id')->toArray();
        $cutting_permission = auth()->user()->canany(['Cut Complete Status']);
        $input = $request->all();
        // dd($input);
        return view('general_setting.cutting-reconciliation-report', compact('units','default_unit_id','buyers','cutting_permission', 'input'));
    }


    public function dashboardData(Request $request)
    {
        // dd($request->all());
        $min_usable_end_bit_limit = 10;
        $unit_id = $request->unit_id ?? null;
        $stl_id = $request->stl_id ?? null;
        $buyer_id = $request->buyer_id ?? null;
        $order_id = $request->order_id ?? null;
        $from_shipment_date = $request->from_shipment_date ?? null;
        $to_shipment_date = $request->to_shipment_date ?? null;
        $cut_from_start_date = $request->cut_from_start_date ?? null;
        $cut_to_start_date = $request->cut_to_start_date ?? null;
        $cut_from_end_date = $request->cut_from_end_date ?? null;
        $cut_to_end_date = $request->cut_to_end_date ?? null;
        // DB::enableQueryLog();

        $cut_complete_orders_colors = $cut_from_end_date && $cut_to_end_date ? DB::table('mbm_production.cut_complete as cc')
             ->leftJoin('mr_order_entry as o','cc.order_id','o.order_id')
            ->whereBetween('cc.created_at',[$cut_from_end_date.' 00:00:01',$cut_to_end_date.' 23:59:59'])
            ->when($order_id,function($q) use ($order_id){
                $q->where('o.order_id',$order_id);
            })
            ->selectRaw('CONCAT(cc.order_id, "_", cc.clr_id) as order_color')
            ->pluck('order_color')
            ->toArray(): [];


        $shipped_po_data =  DB::table('mr_purchase_order as po')
        ->leftJoin('mr_order_entry as o','po.mr_order_entry_order_id','o.order_id')
        ->leftJoin('mbmcomm.export_child_po_info as ec','ec.mr_purchase_order_id','po.po_id')
        ->leftJoin('mbmcomm.export_master as em','ec.export_master_id','em.id')
        ->when($from_shipment_date && $to_shipment_date,function($q) use ($from_shipment_date,$to_shipment_date){
            $q->whereBetween('po.po_ex_fty',[$from_shipment_date,$to_shipment_date]);
        })
        // ->when($unit_id != -1,function($q) use ($unit_id){
        //     $q->where('o.unit_id',$unit_id);
        // })
        ->when($order_id,function($q) use ($order_id){
            $q->where('o.order_id',$order_id);
        })
        ->when(count($cut_complete_orders_colors) > 0, function($q) use ($cut_complete_orders_colors) {
            $placeholders = implode(',', array_fill(0, count($cut_complete_orders_colors), '?'));
            $q->whereRaw(
                "CONCAT(po.mr_order_entry_order_id, '_', po.clr_id) IN ($placeholders)",
                $cut_complete_orders_colors
            );
        })
        ->when($buyer_id,function($q) use ($buyer_id){
            $q->where('o.mr_buyer_b_id',$buyer_id);
        })
        ->when($stl_id,function($q) use ($stl_id){
            $q->where('o.mr_style_stl_id',$stl_id);
        })
        ->selectRaw("po.po_id,po.mr_order_entry_order_id as order_id,po.po_ex_fty,
        SUM(CASE WHEN ec.hub_export_master_id IS NULL THEN ec.inv_qty ELSE 0 END) as shipped_qty,
        po.clr_id,CONCAT_WS('_',po.mr_order_entry_order_id,po.clr_id) as order_color")
        ->groupBy('po.po_id')
        ->orderByDesc('po.po_ex_fty')
        ->get();

        $poIds = count($shipped_po_data) > 0 ? $shipped_po_data->pluck('po_id')->toArray() : [];

        $shipped_po_data = count($shipped_po_data) > 0 ?  $shipped_po_data->groupBy('order_color')
        ->map(function($q){
            return (object)[
                'shipped_qty' => $q->sum('shipped_qty'),
                'last_shipment_date' => $q->first()->po_ex_fty
            ];
        }) : [];

        list($order_ids, $clr_ids,$cpm_ids) = [[], [], []];

        if($poIds > 0)
        {
   
            $cut_plan_data = DB::table("mbm_production.cut_plan_po_size as cpps")
            ->join('mbm_production.cut_plan_master as cpm','cpps.cpm_id','cpm.id')
            ->join('mr_purchase_order as po','cpps.po_id','po.po_id')
            ->leftJoin('mr_order_entry as o','po.mr_order_entry_order_id','o.order_id')
            ->leftJoin('mr_material_color as c','po.clr_id','c.clr_id')
            ->join('mr_style as s','o.mr_style_stl_id','s.stl_id')
            ->leftJoin('mr_season as ms','s.mr_season_se_id','ms.se_id')
            ->whereExists(function ($q) {
                $q->select(DB::raw(1))
                ->from('mbm_production.bundle_cut_master as bcm')
                ->whereColumn('bcm.cpm_id', 'cpps.cpm_id');
            })
             ->when($unit_id != -1,function($q) use ($unit_id){
                $q->where('cpm.unit_id',$unit_id);
            })
            ->when($buyer_id,function($q) use ($buyer_id){
                $q->where('o.mr_buyer_b_id',$buyer_id);
            })
            ->when($stl_id,function($q) use ($stl_id){
                $q->where('o.mr_style_stl_id',$stl_id);
            })
            ->whereIn('cpps.po_id',$poIds)
            ->selectRaw("cpps.cpm_id,po.mr_order_entry_order_id as order_id,
            cpm.clr_data,po.clr_id,o.order_code,o.order_qty,o.order_delivery_date,cpm.unit_id,CONCAT_WS(' ',s.stl_no,ms.se_name) as stl_no,o.mr_buyer_b_id as buyer_id,
            CASE WHEN c.clr_addt_name IS NOT NULL THEN CONCAT(c.clr_name,' (',c.clr_addt_name,')') ELSE c.clr_name END as clr_name")
            ->get()
            ->map(function($q){
                $clr_data = collect(json_decode($q->clr_data,true) ?? []);
                $clr_exist = $clr_data->whereIn('clr_id',$q->clr_id);
                $q->clr_id =  $clr_exist->count() > 0 ? $q->clr_id : $clr_data->first()['clr_id'];
                $q->clr_name = $clr_exist->count() > 0 ? $q->clr_name : $clr_data->map(function($c){
                    return $c['clr_name'].($c['clr_addt_name'] ? ' ('.$c['clr_addt_name'].')' : '');
                })->implode(', ');
                $q->order_color = $q->order_id.'_'.$q->clr_id;
                return $q;
            });

            // dd($cut_plan_data);

            $order_ids = $cut_plan_data->pluck('order_id')->unique()->filter()->values()->toArray();
            $clr_ids = $cut_plan_data->pluck('clr_id')->unique()->filter()->values()->toArray();
            $cpm_ids = $cut_plan_data->pluck('cpm_id')->unique()->filter()->values()->toArray();

            // $cut_plan_po_data = DB::table("mbm_production.cut_plan_po_size as cpps")
            // ->join('mbm_production.cut_plan_master as cpm','cpps.cpm_id','cpm.id')
            // ->join('mr_purchase_order as po','cpps.po_id','po.po_id')
            // ->whereIn('cpps.cpm_id',$cpm_ids)
            // ->selectRaw("cpps.cpm_id,po.mr_order_entry_order_id as order_id,SUM(cpps.size_qty) as clr_qty,SUM(cpps.size_extra_qty) as total_plan_cut_qty,cpm.replaced_qty as part_replaced_qty")
            // ->groupBy('cpps.cpm_id','po.mr_order_entry_order_id')
            // ->get();

            $cut_plan_po_clr_data = DB::table("mbm_production.cut_plan_po_size as cpps")
            ->join('mbm_production.cut_plan_master as cpm','cpps.cpm_id','cpm.id')
            ->join('mr_purchase_order as po','cpps.po_id','po.po_id')
            ->whereIn('cpps.cpm_id',$cpm_ids)
            ->where('cpps.size_qty','>',0)
            ->selectRaw("cpps.cpm_id,po.mr_order_entry_order_id as order_id,cpps.size_qty as clr_qty,CONCAT_WS('_',po.mr_order_entry_order_id,cpps.po_id,cpps.size_id) as po_size_id")
            ->orderByDesc('cpps.cpm_id')
            ->get()
            ->groupBy('po_size_id')->map(function($q){
                $data = $q->first();
                return (object)[
                    'cpm_id' => $q->pluck('cpm_id')->toArray(),
                    'order_id' => $data->order_id,
                    'clr_qty' => $data->clr_qty
                ];
            })->values();
            // dd( $cut_plan_po_clr_data);

            $cut_plan_po_plan_data = DB::table("mbm_production.cut_plan_po_size as cpps")
            ->join('mbm_production.cut_plan_master as cpm','cpps.cpm_id','cpm.id')
            ->join('mr_purchase_order as po','cpps.po_id','po.po_id')
            ->whereIn('cpps.cpm_id',$cpm_ids)
            ->selectRaw("cpps.cpm_id,po.mr_order_entry_order_id as order_id,SUM(cpps.size_extra_qty) as total_plan_cut_qty,cpm.replaced_qty as part_replaced_qty")
            ->groupBy('cpps.cpm_id','po.mr_order_entry_order_id')
            ->get();



            $bundle_cut_master_data = DB::table('mbm_production.bundle_cut_master')
            ->whereIn('cpm_id',$cpm_ids)
            ->selectRaw('cpm_id,DATE_FORMAT(MIN(created_at), "%Y-%m-%d") as start_date')
            ->groupBy('cpm_id')
            ->get();

            $cut_complete_data = DB::table('mbm_production.cut_complete')->whereIn('order_id',$order_ids)->selectRaw('order_id,clr_id,DATE_FORMAT(MIN(created_at), "%Y-%m-%d") as close_date,CONCAT_WS("_",order_id,clr_id) as order_color')->groupBy('order_id','clr_id')->get();
            
            $order_colors = $cut_plan_data->groupBy('order_color')
            ->map(function($q) use ($cut_plan_po_clr_data,$cut_plan_po_plan_data,$bundle_cut_master_data,$cut_complete_data){
                $data = $q->first();
                $cpm_id = $q->pluck('cpm_id')->unique()->filter()->values()->toArray();
                return (object)[
                    'order_color' => $data->order_color,
                    'order_id' => $data->order_id,
                    'order_code' => $data->order_code,
                    'clr_id' => $data->clr_id,
                    'stl_no' => $data->stl_no,
                    'clr_name' => $data->clr_name,
                    'buyer_id' => $data->buyer_id,
                    'order_qty' => $data->order_qty,
                    'order_delivery_date' => $data->order_delivery_date,
                    'unit_id' => $data->unit_id,
                    'cpm_id' => $cpm_id,
                    'clr_qty' => $cut_plan_po_clr_data
                            ->filter(function ($item) use ($cpm_id, $data) {
                                return $item->order_id == $data->order_id
                                    && count(array_intersect($item->cpm_id, $cpm_id)) > 0;
                            })
                            ->sum('clr_qty'),
                    'total_plan_cut_qty' => $cut_plan_po_plan_data->whereIn('cpm_id', $cpm_id)->where('order_id', $data->order_id)->sum('total_plan_cut_qty'),
                    'part_replaced_qty' => $cut_plan_po_plan_data->whereIn('cpm_id', $cpm_id)->where('order_id', $data->order_id)->sum('part_replaced_qty'),
                    'start_date' => $bundle_cut_master_data->whereIn('cpm_id', $cpm_id)->where('start_date', '!=', null)->min('start_date'),
                    'close_date' => $cut_complete_data->where('order_color', $data->order_color)->where('close_date', '!=', null)->min('close_date') ?? null
                ];
            });

           
        }

        $orderPoIds = DB::table('mr_purchase_order')->whereIn('mr_order_entry_order_id',$order_ids)->pluck('po_id')->toArray();

        $order_cut_plan_data = DB::table("mbm_production.cut_plan_po_size as cpps")
            ->join('mbm_production.cut_plan_master as cpm','cpps.cpm_id','cpm.id')
            ->join('mr_purchase_order as po','cpps.po_id','po.po_id')
            ->leftJoin('mr_order_entry as o','po.mr_order_entry_order_id','o.order_id')
            ->leftJoin('mr_material_color as c','po.clr_id','c.clr_id')
            ->join('mr_style as s','o.mr_style_stl_id','s.stl_id')
            ->leftJoin('mr_season as ms','s.mr_season_se_id','ms.se_id')
            ->whereExists(function ($q) {
                $q->select(DB::raw(1))
                ->from('mbm_production.bundle_cut_master as bcm')
                ->whereColumn('bcm.cpm_id', 'cpps.cpm_id');
            })
             ->when($unit_id != -1,function($q) use ($unit_id){
                $q->where('cpm.unit_id',$unit_id);
            })
            ->when($buyer_id,function($q) use ($buyer_id){
                $q->where('o.mr_buyer_b_id',$buyer_id);
            })
            ->when($stl_id,function($q) use ($stl_id){
                $q->where('o.mr_style_stl_id',$stl_id);
            })
            ->whereIn('cpps.po_id',$orderPoIds)
            ->selectRaw("cpps.cpm_id,po.mr_order_entry_order_id as order_id,
            cpm.clr_data,po.clr_id,o.order_code,o.order_qty,o.order_delivery_date,cpm.unit_id,CONCAT_WS(' ',s.stl_no,ms.se_name) as stl_no,o.mr_buyer_b_id as buyer_id,
            CASE WHEN c.clr_addt_name IS NOT NULL THEN CONCAT(c.clr_name,' (',c.clr_addt_name,')') ELSE c.clr_name END as clr_name")
            ->get()
            ->map(function($q){
                $clr_data = collect(json_decode($q->clr_data,true) ?? []);
                $clr_exist = $clr_data->whereIn('clr_id',$q->clr_id);
                $q->clr_id =  $clr_exist->count() > 0 ? $q->clr_id : $clr_data->first()['clr_id'];
                $q->clr_name = $clr_exist->count() > 0 ? $q->clr_name : $clr_data->map(function($c){
                    return $c['clr_name'].($c['clr_addt_name'] ? ' ('.$c['clr_addt_name'].')' : '');
                })->implode(', ');
                $q->order_color = $q->order_id.'_'.$q->clr_id;
                return $q;
            });
        $order_clr_ids = $order_cut_plan_data->pluck('clr_id')->unique()->filter()->values()->toArray();
        $order_cpm_ids = $order_cut_plan_data->pluck('cpm_id')->unique()->filter()->values()->toArray();

        $order_cut_plan_po_clr_data = DB::table("mbm_production.cut_plan_po_size as cpps")
            ->join('mbm_production.cut_plan_master as cpm','cpps.cpm_id','cpm.id')
            ->join('mr_purchase_order as po','cpps.po_id','po.po_id')
            ->whereIn('cpps.cpm_id',$order_cpm_ids)
            ->where('cpps.size_qty','>',0)
            ->selectRaw("cpps.cpm_id,po.mr_order_entry_order_id as order_id,cpps.size_qty as clr_qty,CONCAT_WS('_',po.mr_order_entry_order_id,cpps.po_id,cpps.size_id) as po_size_id,cpm.order_data")
            ->orderByDesc('cpps.cpm_id')
            ->get()
            ->groupBy('po_size_id')->map(function($q){
                $data = $q->first();
                return (object)[
                    'cpm_id' => $q->pluck('cpm_id')->toArray(),
                    'order_id' => $data->order_id,
                    'clr_qty' => $data->clr_qty
                ];
            })->values();

            // dd($order_cut_plan_data,$order_cut_plan_po_clr_data);
            
        $order_cut_plan_po_plan_data = DB::table("mbm_production.cut_plan_po_size as cpps")
            ->join('mbm_production.cut_plan_master as cpm','cpps.cpm_id','cpm.id')
            ->join('mr_purchase_order as po','cpps.po_id','po.po_id')
            ->whereIn('cpps.cpm_id',$order_cpm_ids)
            ->selectRaw("cpps.cpm_id,po.mr_order_entry_order_id as order_id,SUM(cpps.size_extra_qty) as total_plan_cut_qty,cpm.replaced_qty as part_replaced_qty")
            ->groupBy('cpps.cpm_id','po.mr_order_entry_order_id')
            ->get();


        $orders_data = $order_cut_plan_data->groupBy('order_color')
            ->map(function($q) use ($order_cut_plan_po_clr_data,$order_cut_plan_po_plan_data){
                $data = $q->first();
                $cpm_id = $q->pluck('cpm_id')->unique()->filter()->values()->toArray();
                return (object)[
                    'order_color' => $data->order_color,
                    'order_id' => $data->order_id,
                    'order_code' => $data->order_code,
                    'clr_id' => $data->clr_id,
                    'stl_no' => $data->stl_no,
                    'clr_name' => $data->clr_name,
                    'buyer_id' => $data->buyer_id,
                    'order_qty' => $data->order_qty,
                    'order_delivery_date' => $data->order_delivery_date,
                    'unit_id' => $data->unit_id,
                    'cpm_id' => $cpm_id,
                    'clr_qty' =>$order_cut_plan_po_clr_data
                            ->filter(function ($item) use ($cpm_id, $data) {
                                return $item->order_id == $data->order_id
                                    && count(array_intersect($item->cpm_id, $cpm_id)) > 0;
                            })
                            ->sum('clr_qty'),
                    'total_plan_cut_qty' => $order_cut_plan_po_plan_data->whereIn('cpm_id', $cpm_id)->where('order_id', $data->order_id)->sum('total_plan_cut_qty'),
                    'part_replaced_qty' => $order_cut_plan_po_plan_data->whereIn('cpm_id', $cpm_id)->where('order_id', $data->order_id)->sum('part_replaced_qty'),
                ];
            });
        
        if(count($poIds) === 0)
        {
            $shipped_po_data = DB::table('mr_purchase_order as po')
            ->leftJoin('mr_order_entry as o','po.mr_order_entry_order_id','o.order_id')
            ->leftJoin('mbmcomm.export_child_po_info as ec','ec.mr_purchase_order_id','po.po_id')
            ->leftJoin('mbmcomm.export_master as em','ec.export_master_id','em.id')
            ->whereIn('po.mr_order_entry_order_id',$order_ids)
            // ->when($unit_id != -1,function($q) use ($unit_id){
            //     $q->where('o.unit_id',$unit_id);
            // })
            ->selectRaw("po.po_id,po.mr_order_entry_order_id as order_id,po.po_ex_fty,
            SUM(CASE WHEN ec.hub_export_master_id IS NULL THEN ec.inv_qty ELSE 0 END) as shipped_qty,
            po.clr_id,CONCAT_WS('_',po.mr_order_entry_order_id,po.clr_id) as order_color")
            ->groupBy('po.po_id')
            ->orderByDesc('po.po_ex_fty')
            ->get()
            ->groupBy('order_color')
            ->map(function($q){
                return (object)[
                    'shipped_qty' => $q->sum('shipped_qty'),
                    'last_shipment_date' => $q->first()->po_ex_fty
                ];
            });
        }

        $costing_data = DB::table('mr_order_bom_costing_booking as c')
        ->join('mr_cat_item as i', 'c.mr_cat_item_id', '=', 'i.id')
        ->whereIn('c.order_id', $order_ids)
        ->where('i.ref_item', 'fabric')
        ->selectRaw("
            ROUND(((c.consumption * IFNULL(c.extra_percent,1)) / 100) + c.consumption, 4) as consumption,
            c.order_id,c.clr_id,CONCAT_WS('_',c.order_id,c.clr_id) as grp_key,
            c.id as bom_id
        ")
        ->get();

        // for issue history
        $getIssuedRaw = DB::table('mbm_store_inventory.st_inventory as si')
            ->selectRaw("
                si.item_id,
                si.order_id,
                o.order_code,
                fcr.gi_order_id,
                CONCAT_WS('-', COALESCE(fcr.gi_order_id, si.order_id), si.item_id) as gi_order_item,
                CONCAT_WS('-', si.order_id, si.item_id) as order_item,
                SUM(si.issued_qty) as total_issue_qty,
                AVG(CASE WHEN si.unit_price > 0 THEN si.unit_price END) as total_issue_price
            ")
            ->leftJoin('mbm_store_inventory.fabric_color_rolls as fcr', 'si.roll', '=', 'fcr.roll_no')
            ->leftJoin('mr_order_entry as o', function($join) {
                $join->on('o.order_id', '=', DB::raw('COALESCE(fcr.gi_order_id, si.order_id)'));
            })
            ->leftJoin('mr_cat_item as i', 'si.item_id', '=', 'i.id')
            ->where('i.ref_item', 'fabric')
            ->whereIn('si.order_id', $order_ids)
            ->groupByRaw('fcr.gi_order_id, si.order_id, si.item_id, o.order_code')
            ->get();

        $getIssued = $getIssuedRaw->groupBy('order_id', true)->map(function ($items) {
            $first = $items->first();

            return [
                'order_item' => $first->order_item,
                'order_id' => $first->order_id,
                'total_issue_qty' => $items->sum('total_issue_qty') ?? 0,
                'total_issue_price' => round($items->avg('total_issue_price') ?? 0, 2),
                'history' => $items->map(function ($item) {
                    return [
                        'order_no' => $item->gi_order_id ? $item->order_code : 'N/A',
                        'total_issue_qty' => $item->total_issue_qty,
                        'total_issue_price' => round($item->total_issue_price, 2),
                    ];
                })->values(),
            ];
        });
        
        $bomIds = $costing_data->pluck('bom_id')->toArray();
        $pi_data = DB::table('cm_pi_details as cpd')
        ->leftJoin('cm_pi_master as pi','cpd.pi_id','pi.id')
        ->leftJoin('cm_pi_size_details as sd','cpd.id','sd.cm_pi_details_id')
        ->whereIn('cpd.mr_order_bom_costing_booking_id', $bomIds)
        ->selectRaw("pi.ref_pi_id,pi.cancel_status,pi.id,
            COALESCE(sd.pi_unit_consumption,cpd.consumption) as consumption,cpd.order_id,COALESCE(sd.clr_id,cpd.clr_id) as clr_id,
            CONCAT_WS('_',cpd.order_id,COALESCE(sd.clr_id,cpd.clr_id)) as grp_key,cpd.mr_order_bom_costing_booking_id as bom_id,COALESCE(sd.pi_qty,cpd.pi_qty) as qty
        ")
        ->get();
        
        $color_ids = $pi_data->pluck('clr_id')->unique()->filter()->toArray();
        
        $revisePi = $pi_data->pluck('ref_pi_id')->unique()->filter()->toArray();
        $cancelPi = $pi_data->where('cancel_status',1)->pluck('id')->unique()->filter()->toArray();

        $removePi = array_merge($revisePi,$cancelPi);

        $colors = DB::table('mr_material_color')->whereIn('clr_id',$color_ids)->selectRaw("clr_id,CASE WHEN clr_addt_name IS NOT NULL THEN CONCAT(clr_name,' (',clr_addt_name,')') ELSE clr_name END as clr_name")->get()->pluck('clr_name','clr_id')->toArray();

        $pi_data = $pi_data->map(function($q) use ($colors){
            $q->clr_name = $colors[$q->clr_id] ?? null;
            return $q;
        });

        $pi_data = $pi_data->whereNotIn('id',$removePi)->groupBy('order_id')
        ->map(function($q){
            $info = $q->first();
            return (Object)[
                'order_id' => $info->order_id,
                'consumption' => $q->avg('consumption'),
                'qty' => $q->sum('qty'),
                'colors' => $q->groupBy('clr_id')->map(function($c){
                    return (Object)[
                        'clr_name' => $c->first()->clr_name,
                        'consumption' => $c->avg('consumption'),
                        'qty' => $c->sum('qty')
                    ];
                })
            ];
        });

        $store_order_and_aw_clr_wise_received_data = DB::table('mbm_store_inventory.fabric_color_rolls as fcr')
            ->join('mbm_store_inventory.gate_in as g','fcr.gi_id','g.id')
            ->whereIn('fcr.order_id', $order_ids)
            ->whereIn('fcr.aw_clr_id', $clr_ids)
            ->where('fcr.unit_id','<>',16)
            ->where('g.packing_status',2)
            ->whereIn('fcr.roll_type',[1,2,3])
            ->selectRaw("fcr.order_id, fcr.aw_clr_id,
                SUM(COALESCE(fcr.act_yds,fcr.inv_yds)) as rcv_qty, 
                CASE WHEN fcr.aw_clr_addt_name IS NOT NULL 
                    THEN CONCAT(fcr.aw_clr_name,' (',fcr.aw_clr_addt_name,')') 
                    ELSE aw_clr_name 
                END as clr_name,
                CONCAT_WS('_',fcr.order_id,fcr.aw_clr_id) as order_color,fcr.gi_order_id as ref_order_id")
            ->groupBy('fcr.order_id', 'fcr.aw_clr_id', 'fcr.aw_clr_name', 'fcr.aw_clr_addt_name','fcr.gi_order_id');

        $store_gi_order_and_gi_clr_wise_received_data = DB::table('mbm_store_inventory.fabric_color_rolls as fcr')
            ->join('mbm_store_inventory.gate_in as g','fcr.gi_id','g.id')
            ->join('mr_material_color as c', 'fcr.gi_clr_id', '=', 'c.clr_id')
            ->whereIn('fcr.gi_order_id', $order_ids)
            ->whereIn('fcr.gi_clr_id', $clr_ids)
            ->whereNull('fcr.order_id')
            ->whereNull('fcr.aw_clr_id')
             ->where('fcr.unit_id','<>',16)
             ->where('g.packing_status',2)
            ->whereIn('fcr.roll_type',[1,2,3])
            ->selectRaw("fcr.gi_order_id as order_id, fcr.gi_clr_id as aw_clr_id,
                SUM(COALESCE(fcr.act_yds, fcr.inv_yds)) as rcv_qty,
                CASE WHEN c.clr_addt_name IS NOT NULL 
                    THEN CONCAT(c.clr_name,' (',c.clr_addt_name,')') 
                    ELSE c.clr_name 
                END as clr_name,
                CONCAT_WS('_',fcr.gi_order_id,fcr.gi_clr_id) as order_color,fcr.gi_order_id as ref_order_id")
            ->groupBy('fcr.gi_order_id', 'fcr.gi_clr_id', 'c.clr_name', 'c.clr_addt_name');

        $order_allocated_history = DB::table('mbm_store_inventory.fabric_color_rolls as fcr')
            ->join('mbm_store_inventory.gate_in as g','fcr.gi_id','g.id')
            ->join('mr_material_color as c', 'fcr.gi_clr_id', '=', 'c.clr_id')
            ->leftJoin('mr_order_entry as o1','fcr.gi_order_id','o1.order_id')
            ->leftJoin('mr_order_entry as o2','fcr.order_id','o2.order_id')
            ->whereIn('fcr.gi_order_id', $order_ids)
             ->where('fcr.unit_id','<>',16)
             ->where('g.packing_status',2)
            ->whereIn('fcr.roll_type',[1,2,3])
            ->selectRaw("fcr.gi_order_id from_order_id, fcr.gi_clr_id from_clr_id, fcr.aw_clr_id as to_clr_id,
            CASE WHEN fcr.order_id IS NOT NULL THEN fcr.order_id ELSE fcr.gi_order_id END as to_order_id,
                COALESCE(fcr.act_yds, fcr.inv_yds) as qty,
                CASE WHEN c.clr_addt_name IS NOT NULL 
                    THEN CONCAT(c.clr_name,' (',c.clr_addt_name,')') 
                    ELSE c.clr_name 
                END as from_clr_name,
                 CASE WHEN fcr.aw_clr_addt_name IS NOT NULL 
                    THEN CONCAT(fcr.aw_clr_name,' (',fcr.aw_clr_addt_name,')') 
                    ELSE aw_clr_name 
                END as to_clr_name,o1.order_code as from_order_code, CASE WHEN o2.order_code IS NOT NULL THEN o2.order_code ELSE o1.order_code END as to_order_code
                ")
            ->get()
            ->map(function($q){
                $q->to_clr_name = $q->to_clr_name ? $q->to_clr_name : $q->from_clr_name;
                $q->to_clr_id = $q->to_clr_id ? $q->to_clr_id : $q->from_clr_id;
                $q->group_key = implode('_',[$q->from_order_id,$q->to_order_id,$q->from_clr_id, $q->to_clr_id]);

                return $q->from_order_id != $q->to_order_id ? $q : null;
            })
            ->filter()
            ->groupBy('from_order_id')
            ->map(function($q){
            
                return $q->groupBy('group_key')->map(function($g){
                    $data = $g->first();
                     return (Object)[
                        'from_order_id' => $data->from_order_id,
                        'to_order_id' => $data->to_order_id,
                        'from_order_code' => $data->from_order_code,
                        'to_order_code' => $data->to_order_code,
                        'from_clr_name' => $data->from_clr_name,
                        'to_clr_name' => $data->to_clr_name,
                        'qty' => round($g->sum('qty'),2)
                    ];
                })->values();
               
            });

        $combined_received_data = $store_order_and_aw_clr_wise_received_data
            ->unionAll($store_gi_order_and_gi_clr_wise_received_data);
        

        $store_received_data = DB::table(DB::raw("({$combined_received_data->toSql()}) as combined"))
            ->mergeBindings($combined_received_data)
            ->selectRaw("order_id, aw_clr_id, order_color, clr_name, SUM(rcv_qty) as rcv_qty,ref_order_id,CONCAT_WS('_',order_id,aw_clr_id,IFNULL(ref_order_id,0)) as order_clr_ref_order")
            ->groupBy('order_color', 'order_id', 'aw_clr_id', 'clr_name','ref_order_id')
            ->get();

        $ref_order_ids = $store_received_data->pluck('ref_order_id')->unique()->toArray(); 
        $ref_order_codes = count( $ref_order_ids ) > 0 ? DB::table('mr_order_entry')->whereIn('order_id',$ref_order_ids)->pluck('order_code','order_id')->toArray() : [];            

        $store_received_data =    $store_received_data->groupBy('order_id')->map(function($q,$order_id) use ($ref_order_codes,$order_allocated_history){
            $same_orders = $q->filter(function($r){
                return $r->order_id == $r->ref_order_id;
            });
            $not_same_orders = $q->filter(function($r){
                return $r->order_id != $r->ref_order_id;
            });

            $order_colors = $same_orders->isNotEmpty()
                ? $same_orders
                : $not_same_orders;
            $order_colors = $order_colors
                ->groupBy('order_id')
                ->map(function($o) use ($ref_order_codes, $order_allocated_history, $not_same_orders,$same_orders) {

                    $order_data = $o->first();

                    return (object)[
                        'type' => $o === $not_same_orders ? 'ref_only' : 'same',

                        'order_id' => $order_data->order_id,
                        'ref_order_id' => $order_data->ref_order_id,
                        'ref_order_code' => $ref_order_codes[$order_data->ref_order_id] ?? null,

                        'colors' => $o->groupBy('aw_clr_id')->map(function($c){
                            $clr = $c->first();
                            return (object)[
                                'clr_id' => $clr->aw_clr_id,
                                'clr_name' => $clr->clr_name,
                                'qty' => $c->sum('rcv_qty'),
                            ];
                        })->values(),

                        'total_same_order_qty' => $same_orders->where('order_id', $order_data->order_id)->sum('rcv_qty'),

                        'total_ref_order_qty' => $not_same_orders->where('order_id', $order_data->order_id)->sum('rcv_qty'),

                        'received_orders' => $not_same_orders
                            ->where('order_id', $order_data->order_id)
                            ->groupBy('ref_order_id')
                            ->map(function($o) use ($ref_order_codes){
                                $order_data = $o->first();
                                return (object)[
                                    'type' => 'ref',
                                    'order_id' => $order_data->order_id,
                                    'ref_order_id' => $order_data->ref_order_id,
                                    'ref_order_code' => $ref_order_codes[$order_data->ref_order_id] ?? null,
                                    'colors' => $o->groupBy('aw_clr_id')->map(function($c){
                                        $clr = $c->first();
                                        return (object)[
                                            'clr_id' => $clr->aw_clr_id,
                                            'clr_name' => $clr->clr_name,
                                            'qty' => $c->sum('rcv_qty'),
                                            'allocated_orders' => []
                                        ];
                                    })->values()
                                ];
                            })->values(),

                        'allocated_orders' => $order_allocated_history[$order_data->order_id] ?? []
                    ];
                })
                ->values();
            // $order_colors = $same_orders
            // ->groupBy('order_id')
            // ->map(function($o) use ($ref_order_codes,$order_allocated_history,$not_same_orders){
            //     $order_data = $o->first();
            //     $i = 0;
            //     return (object)[
            //         'type' => 'same',
            //         'order_id' => $order_data->order_id,
            //         'ref_order_id' => $order_data->ref_order_id,
            //         'ref_order_code' => $ref_order_codes[$order_data->ref_order_id] ?? null,
            //         'colors' => $o->groupBy('aw_clr_id')->map(function($c){
            //             $clr = $c->first();
            //             return (object)[
            //                 'clr_id' => $clr->aw_clr_id,
            //                 'clr_name' => $clr->clr_name,
            //                 'qty' => $c->sum('rcv_qty'),
                            
            //             ];
            //         })->values(),
            //         'total_same_order_qty' => $o->sum('rcv_qty'),
            //         'total_ref_order_qty' => $not_same_orders->sum('rcv_qty'),
            //         'received_orders' => $not_same_orders
            //             ->groupBy('ref_order_id')
            //             ->map(function($o) use ($ref_order_codes){
            //                 $order_data = $o->first();
            //                 return (object)[
            //                     'type' => 'ref',
            //                     'order_id' => $order_data->order_id,
            //                     'ref_order_id' => $order_data->ref_order_id,
            //                     'ref_order_code' => $ref_order_codes[$order_data->ref_order_id] ?? null,
            //                     'colors' => $o->groupBy('aw_clr_id')->map(function($c){
            //                         $clr = $c->first();
            //                         return (object)[
            //                             'clr_id' => $clr->aw_clr_id,
            //                             'clr_name' => $clr->clr_name,
            //                             'qty' => $c->sum('rcv_qty'),
            //                             'allocated_orders' => []
            //                         ];
            //                     })->values()
            //                 ];
            //             }),
            //         'allocated_orders' => $i == 1 ? ($order_allocated_history[$order_data->order_id] ?? []) : []
            //     ];
            // })
            // ->values();

            return (object)[
                'order_id' => $order_id,
                'qty' => round($q->sum('rcv_qty'),2),
                'colors' => $q->groupBy('aw_clr_id')->map(function($c){
                    $clr = $c->first();
                    return (object)[
                        'clr_id' => $clr->aw_clr_id,
                        'clr_name' => $clr->clr_name,
                        'qty' => $c->sum('rcv_qty')
                    ];
                }),
                'order_colors' => $order_colors->first()
            ];
        });

        $order_color_issue = DB::table("mbm_store_inventory.st_issue as si")
        ->join("mbm_store_inventory.st_issue_details as sid",'si.id','sid.issue_id')
        ->whereIn('si.ref_order_id',$order_ids)
        ->whereIn('sid.clr_id',$clr_ids)
        ->where('sid.approved_consumption','>',0)
        ->selectRaw("si.ref_order_id as order_id,sid.clr_id,
            AVG(sid.approved_consumption) as avg_consumption,
            SUM(sid.qty * sid.approved_consumption) / NULLIF(SUM(sid.qty),0) as consumption,
            SUM(sid.qty) as issue_qty,
            SUM(sid.req_qty) as req_qty,CONCAT_WS('_',si.ref_order_id,sid.clr_id) as order_clr")
        ->groupBy('si.ref_order_id','sid.clr_id')
        ->get()
        ->keyBy('order_clr');
        // dd($order_color_issue);
        $issued_qty = DB::table('mbm_store_inventory.st_inventory')
        ->whereIn('order_id',$order_ids)
        ->whereIn('clr_id',$clr_ids)
        ->whereNotNull('roll')
        //  ->where('roll_stage',99)
        ->where('issued_qty','>',0)
        ->selectRaw("order_id,clr_id,SUM(issued_qty) as issued_qty,CONCAT_WS('_',order_id,clr_id) as order_clr,COUNT(id) as total_roll")
        ->groupBy('order_id','clr_id')
        ->get()
        ->keyBy('order_clr');

        

        $costing_data = $costing_data->groupBy('order_id')->map(function($q){
            return $q->avg('consumption');
        });

        //Start :: PO Wise Laysheet & Rolls Information
        $laysheet_rolls = DB::table('mbm_production.laysheet_rolls as lr')
        ->leftJoin('mbm_production.laysheet as l', 'lr.ls_id', '=', 'l.id')
        ->leftJoin('mbm_store_inventory.st_inventory as si', 'lr.roll_no', '=', 'si.roll')
        ->selectRaw("
            l.id AS laysheet_id,l.cpm_id,lr.roll_no,lr.id,
            lr.replaced_qty AS replaced_qty,
            l.defect_panel AS defect_panel,
            lr.lay as total_lay,l.total_fabric_cutting_qty,l.total_fabric_qty,l.total_cut_qty,
            lr.used_qty as total_fabric_used_qty,CASE WHEN lr.remaining_qty < 0 THEN 0 ELSE lr.remaining_qty END as remaining_qty,
            lr.order_id,si.clr_id,CONCAT_WS('_',lr.order_id,si.clr_id) AS order_color
        ")
        ->whereIn('l.cpm_id', $cpm_ids)
        ->orderBy('lr.id','asc')
        ->get()
        ->groupBy('order_color')->map(function($q){
            $total_actual_roll_qty = 0;
            $cpm_data = (Object)[];
            $cpm_data->total_lay = $q->sum('total_lay');
            $cpm_data->total_fabric_cutting_qty = $q->groupBy('laysheet_id')->map(function($l){
                return $l->first()->total_cut_qty * $l->sum('total_lay');
            })->sum();
            $cpm_data->replaced_qty = $q->sum('replaced_qty');
            $cpm_data->defect_panel = $q->groupBy('laysheet_id')->map(function($l){
                return $l->first()->defect_panel ?? 0;
            })->sum();
            $cpm_data->total_fabric_used_qty = $q->sum('total_fabric_used_qty');
            // $q->groupBy('roll_no')->map(function($q) use (&$total_actual_roll_qty){
            //     $firstData = $q->first();
            //     $total_actual_roll_qty += $firstData->total_fabric_used_qty + $firstData->remaining_qty;
            // })->sortBy('roll_no')->all();
            $cpm_data->total_actual_roll_qty = $total_actual_roll_qty;
            $cpm_data->roll_list = $q->pluck('roll_no')->unique()->all();
            $cpm_data->laysheet_id = $q->pluck('laysheet_id')->unique()->all();
            // dd($cpm_data);
            return $cpm_data;
        });


        $laysheet_roll_end_bits = DB::table('mbm_production.laysheet_rolls as lr')
        ->join('mbm_store_inventory.st_inventory as si','lr.roll_no','si.roll')
        ->join('mbm_production.laysheet as l', 'lr.ls_id', '=', 'l.id')
        ->selectRaw("l.id AS laysheet_id,lr.roll_no,GREATEST(0,si.laysheet_remaining_qty) as remaining_qty,si.order_id,si.clr_id,CONCAT_WS('_',si.order_id,si.clr_id) AS order_color")
        ->whereIn('l.cpm_id', $cpm_ids)
        ->groupBy('lr.roll_no')
        ->having('remaining_qty', '>', 0)
        ->get()->groupBy('order_color');

        $laysheet_extra_unused_end_bits = DB::table('mbm_production.laysheet_rolls as lr')
        ->join('mbm_store_inventory.st_inventory as si','lr.extra_roll_no','si.roll')
        ->join('mbm_production.laysheet as l', 'lr.ls_id', '=', 'l.id')
        ->selectRaw("l.id AS laysheet_id,lr.roll_no,GREATEST(0,si.laysheet_remaining_qty) as remaining_qty,si.order_id,si.clr_id,CONCAT_WS('_',si.order_id,si.clr_id) AS order_color")
        ->whereIn('l.cpm_id', $cpm_ids)
        ->groupBy('lr.roll_no')
        ->having('remaining_qty', '>', 0)
        ->get()->groupBy('order_color');

        $unused_rolls = DB::table('mbm_store_inventory.st_inventory')
         ->whereIn('order_id', $order_ids)
         ->whereIn('clr_id', $clr_ids)
         ->selectRaw("roll as roll_no,order_id,clr_id,CONCAT_WS('_',order_id,clr_id) as order_color,issued_qty as remaining_qty")
         ->where('roll_stage',99)
         ->whereNull('laysheet_remaining_qty')
         ->where('issued_qty','>',0)
         ->whereNotNull('roll')
         ->get()
         ->groupBy('order_color');
        //End :: PO Wise Laysheet & Rolls Information

        //Start :: Order Wise Laysheet & Rolls Information
        // dd($order_cpm_ids);
        $order_laysheet_rolls = DB::table('mbm_production.laysheet_rolls as lr')
        ->leftJoin('mbm_production.laysheet as l', 'lr.ls_id', '=', 'l.id')
        ->leftJoin('mbm_store_inventory.st_inventory as si', 'lr.roll_no', '=', 'si.roll')
        ->selectRaw("
            l.id AS laysheet_id,l.cpm_id,lr.roll_no,lr.id,
            lr.replaced_qty AS replaced_qty,
            l.defect_panel AS defect_panel,
            lr.lay as total_lay,l.total_fabric_cutting_qty,l.total_fabric_qty,l.total_cut_qty,
            lr.used_qty as total_fabric_used_qty,CASE WHEN lr.remaining_qty < 0 THEN 0 ELSE lr.remaining_qty END as remaining_qty,
            lr.order_id,si.clr_id,CONCAT_WS('_',lr.order_id,COALESCE(lr.clr_id,si.clr_id)) AS order_color
        ")
        ->whereIn('l.cpm_id', $order_cpm_ids)
        ->orderBy('lr.id','asc')
        ->get()
        ->groupBy('order_color')->map(function($q){
            $total_actual_roll_qty = 0;
            $cpm_data = (Object)[];
            $cpm_data->total_lay = $q->sum('total_lay');
            $cpm_data->total_fabric_cutting_qty = $q->groupBy('laysheet_id')->map(function($l){
                return $l->first()->total_cut_qty * $l->sum('total_lay');
            })->sum();
            $cpm_data->replaced_qty = $q->sum('replaced_qty');
            $cpm_data->defect_panel = $q->groupBy('laysheet_id')->map(function($l){
                return $l->first()->defect_panel ?? 0;
            })->sum();
            $cpm_data->total_fabric_used_qty = $q->sum('total_fabric_used_qty');
            $cpm_data->rolls = $q->sortBy('id')->groupBy('roll_no')->map(function($q) use (&$total_actual_roll_qty){
                $lastData = $q->last();
                $total_actual_roll_qty += $q->sum('total_fabric_used_qty') + $lastData->remaining_qty;
                return $lastData->remaining_qty;
            })->toArray();
            $cpm_data->total_actual_roll_qty = $total_actual_roll_qty;
            // $cpm_data->roll_list = $q->pluck('roll_no')->unique()->all();
            $cpm_data->laysheet_id = $q->pluck('laysheet_id')->unique()->all();
            return $cpm_data;
        });

        // dd($order_colors,$order_laysheet_rolls);
        // $order_laysheet_roll_end_bits = DB::table('mbm_production.laysheet_rolls as lr')
        // ->join('mbm_store_inventory.st_inventory as si','lr.roll_no','si.roll')
        // ->join('mbm_production.laysheet as l', 'lr.ls_id', '=', 'l.id')
        // ->selectRaw("l.id AS laysheet_id,lr.roll_no,GREATEST(0,si.laysheet_remaining_qty) as remaining_qty,si.order_id,si.clr_id,CONCAT_WS('_',si.order_id,si.clr_id) AS order_color")
        // ->whereIn('l.cpm_id', $order_cpm_ids)
        // ->groupBy('lr.roll_no')
        // ->having('remaining_qty', '>', 0)
        // ->get()->groupBy('order_color');

        // $order_laysheet_extra_unused_end_bits = DB::table('mbm_production.laysheet_rolls as lr')
        // ->join('mbm_store_inventory.st_inventory as si','lr.extra_roll_no','si.roll')
        // ->join('mbm_production.laysheet as l', 'lr.ls_id', '=', 'l.id')
        // ->selectRaw("l.id AS laysheet_id,lr.roll_no,GREATEST(0,si.laysheet_remaining_qty) as remaining_qty,si.order_id,si.clr_id,CONCAT_WS('_',si.order_id,si.clr_id) AS order_color")
        // ->whereIn('l.cpm_id', $order_cpm_ids)
        // ->groupBy('lr.roll_no')
        // ->having('remaining_qty', '>', 0)
        // ->get()->groupBy('order_color');

        $order_unused_rolls = DB::table('mbm_store_inventory.st_inventory')
         ->whereIn('order_id', $order_ids)
         ->whereIn('clr_id', $order_clr_ids)
         ->selectRaw("roll as roll_no,order_id,clr_id,CONCAT_WS('_',order_id,clr_id) as order_color,issued_qty as remaining_qty")
        //  ->where('roll_stage',99)
        //  ->whereNull('laysheet_remaining_qty')
         ->where('issued_qty','>',0)
         ->whereNotNull('roll')
         ->get()
         ->groupBy('order_color');
        //End :: Order Wise Laysheet & Rolls Information

// dd($issued_qty,collect($order_unused_rolls['19241_1331'])->sum('remaining_qty'));
        
        $generated_at   = date('d F, Y h:i: A');
        $generated_by   = auth()->user()->name;

        if($cut_from_end_date && $cut_to_end_date)
        {
            $order_colors = $order_colors->whereNotNull('close_date')->whereBetween('close_date', [$cut_from_end_date, $cut_to_end_date]);
        }
        $order_colors = collect($order_colors)->map(function($q) use ($order_color_issue,
            $laysheet_rolls,$laysheet_roll_end_bits,$laysheet_extra_unused_end_bits,$unused_rolls,
            $order_laysheet_rolls,$order_unused_rolls,
            $costing_data,$pi_data,$store_received_data,$issued_qty,$shipped_po_data,$order_allocated_history,$orders_data){


            $q->last_shipment_date = $shipped_po_data[$q->order_color]->last_shipment_date ?? null;
            $q->shipped_qty = $shipped_po_data[$q->order_color]->shipped_qty ?? null;
            $q->alert_bg = '';
            if(empty($q->close_date))
            {
                $q->alert_bg = $q->last_shipment_date <= date('Y-m-d') ? 'bg-danger text-white' : '';
            }

            //Start :: For PO Wise Laysheet & Rolls Information
            $rolls = isset($laysheet_rolls[$q->order_color]) ? $laysheet_rolls[$q->order_color] : [];
            $roll_no_list = $rolls->roll_list ?? [];
            $unused_rolls =  collect(isset($unused_rolls[$q->order_color]) ? $unused_rolls[$q->order_color] : []);
            if(count($roll_no_list) > 0)
            {
                $unused_rolls = $unused_rolls->whereNotIn('roll_no',$roll_no_list);
            }
            $unusedRollNo = $unused_rolls->pluck('roll_no')->all();
            $q->unused_rolls_qty = number_format($unused_rolls->sum('remaining_qty'),2,'.','');
            $q->laysheet_id = array_values($laysheet_rolls[$q->order_color]->laysheet_id ?? []);
            
            $enbBitrolls = collect($laysheet_roll_end_bits[$q->order_color] ?? []) ;
            $enbBitExtrarolls = collect($laysheet_extra_unused_end_bits[$q->order_color] ?? []);

            $q->clr_qty_with_pct = $q->total_plan_cut_qty > 0 && $q->clr_qty > 0 ?   number_format(($q->total_plan_cut_qty/$q->clr_qty)*100,2,'.','') : 0;

            $q->consumption = round($order_color_issue[$q->order_color]->consumption ?? 0,2);
            $q->required_qty = round($q->consumption * $q->clr_qty);
            $q->total_cutting_qty = $rolls->total_fabric_cutting_qty ?? 0;
            $q->issue_qty = $issued_qty[$q->order_color]->issued_qty ?? 0;
            $q->total_panel = $q->total_cutting_qty * 4;
            $q->defect_panel = $rolls->defect_panel ?? 0;
            $q->defect_pct = $q->total_panel > 0 ? number_format(($q->defect_panel/$q->total_panel)*100,3,'.','') : 0;
            $q->fabric_used_qty = $rolls->total_fabric_used_qty ?? 0;
            $q->fabric_actual_qty = $rolls->total_actual_roll_qty ?? 0;
            $q->replaced_qty = $q->part_replaced_qty > 0 ? $q->part_replaced_qty : ($rolls->replaced_qty ?? 0);
            $q->cut_qty_with_pct = $q->total_plan_cut_qty > 0 && $q->total_cutting_qty > 0 ?   number_format(($q->total_cutting_qty/$q->clr_qty)*100,2,'.','') : 0;
            $q->unused_end_bits = ($enbBitrolls->where('remaining_qty','<',$q->consumption)->sum('remaining_qty') ?? 0) + ($enbBitExtrarolls->where('remaining_qty','<',$q->consumption)->sum('remaining_qty') ?? 0);
            $q->end_bit = ($enbBitrolls->where('remaining_qty','>=',$q->consumption)->sum('remaining_qty') ?? 0) + ($enbBitExtrarolls->where('remaining_qty','>=',$q->consumption)->sum('remaining_qty') ?? 0);
            $q->total_used_qty = $q->fabric_used_qty + $q->replaced_qty;
            $q->total_fabric_used_qty = $q->fabric_used_qty + $q->replaced_qty + $q->unused_end_bits;
            $q->total_fabric_qty = $q->total_fabric_used_qty + $q->end_bit; 
            $q->total_fabric_length = $q->fabric_actual_qty + $q->unused_rolls_qty;
            $q->acual_vs_used_diff = $q->total_fabric_length - ($q->total_fabric_used_qty +  $q->end_bit);
            $q->achieve_consumption = $q->total_cutting_qty > 0 ? number_format($q->total_fabric_used_qty/$q->total_cutting_qty,2,'.','') : 0;
            $access_short = ((($q->total_plan_cut_qty ?? 0 )-($q->total_cutting_qty ?? 0))*$q->achieve_consumption) > 0 ? number_format(((($q->total_plan_cut_qty ?? 0 )-($q->total_cutting_qty ?? 0))*$q->achieve_consumption) - $q->end_bit,2,'.','') : -round($q->end_bit,2);
            $q->access_short = $access_short < 0 ? abs($access_short) : -$access_short;
            // $q->total_fabric_length - $q->total_fabric_qty;
            //End :: For PO Wise Laysheet & Rolls Information

             //Start :: For Order Wise Laysheet & Rolls Information
            $order_cutting_data = $orders_data[$q->order_color] ?? [];
            $q->order_clr_qty = $order_cutting_data->clr_qty ?? 0;
            $q->order_required_qty = round($q->consumption * $q->order_clr_qty);
            $q->order_total_plan_cut_qty = $order_cutting_data->total_plan_cut_qty ?? 0;
            $q->order_part_replaced_qty = $order_cutting_data->part_replaced_qty ?? 0;
            $order_rolls = isset($order_laysheet_rolls[$q->order_color]) ? $order_laysheet_rolls[$q->order_color] : collect([]);

            $order_roll_no_list = isset($order_rolls->rolls) ? array_keys($order_rolls->rolls) : [];
            if(!isset($order_rolls->rolls))
                {
                    return null;
                }
            $ord_unused_rolls =  collect(isset($order_unused_rolls[$q->order_color]) ? $order_unused_rolls[$q->order_color] : []);
            if(count($order_roll_no_list) > 0)
            {
                $ord_unused_rolls = $ord_unused_rolls->whereNotIn('roll_no',$order_roll_no_list);
            }
            $orderUnusedRollNo = $ord_unused_rolls->pluck('roll_no')->all();
            $q->order_unused_rolls_qty = number_format($ord_unused_rolls->sum('remaining_qty'),2,'.','');
            $q->order_laysheet_id = array_values($order_laysheet_rolls[$q->order_color]->laysheet_id ?? []);
            
            // $order_enbBitrolls = collect($order_laysheet_roll_end_bits[$q->order_color] ?? []) ;
            // $order_enbBitExtrarolls = collect($order_laysheet_extra_unused_end_bits[$q->order_color] ?? []);

            $q->order_clr_qty_with_pct = $q->order_total_plan_cut_qty > 0 && $q->order_clr_qty > 0 ?   number_format(($q->order_total_plan_cut_qty/$q->order_clr_qty)*100,2,'.','') : 0;

            // $q->consumption = round($order_color_issue[$q->order_color]->consumption ?? 0,2);
            // $q->required_qty = round($q->consumption * $q->clr_qty);
            $q->order_total_cutting_qty = $order_rolls ? $order_rolls->total_fabric_cutting_qty : 0;
            // $q->issue_qty = $issued_qty[$q->order_color]->issued_qty ?? 0;
            $q->order_total_panel = $q->order_total_cutting_qty * 4;
            $q->order_defect_panel = $order_rolls->defect_panel ?? 0;
            $q->order_defect_pct = $q->order_total_panel > 0 ? number_format(($q->order_defect_panel/$q->order_total_panel)*100,3,'.','') : 0;
            $q->order_fabric_used_qty = $order_rolls->total_fabric_used_qty ?? 0;
            $q->order_fabric_actual_qty = $order_rolls->total_actual_roll_qty ?? 0;
            $q->order_replaced_qty = $q->order_part_replaced_qty > 0 ? $q->order_part_replaced_qty : ($order_rolls->replaced_qty ?? 0);
            $q->order_cut_qty_with_pct = $q->order_total_plan_cut_qty > 0 && $q->order_total_cutting_qty > 0 ?   number_format(($q->order_total_cutting_qty/$q->order_clr_qty)*100,2,'.','') : 0;
            
            // $q->order_unused_end_bits = ($order_enbBitrolls->where('remaining_qty','<',$q->consumption)->sum('remaining_qty') ?? 0) + ($order_enbBitExtrarolls->where('remaining_qty','<',$q->consumption)->sum('remaining_qty') ?? 0);
            // $q->order_end_bit = ($order_enbBitrolls->where('remaining_qty','>=',$q->consumption)->sum('remaining_qty') ?? 0) + ($order_enbBitExtrarolls->where('remaining_qty','>=',$q->consumption)->sum('remaining_qty') ?? 0);
           // Rolls LESS than consumption (unused end bits)
            $q->order_unused_end_bits = array_sum(array_values(array_filter(
                $order_rolls->rolls ?? [], 
                fn($value) => (float) $value < (float) $q->consumption
            )));

            // Rolls GREATER THAN OR EQUAL to consumption (usable rolls)
            $q->order_end_bit = array_sum(array_values(array_filter(
                $order_rolls->rolls ?? [], 
                fn($value) => (float) $value >= (float) $q->consumption
            )));
            $q->order_total_used_qty = $q->order_fabric_used_qty + $q->order_replaced_qty;
            $q->order_total_fabric_used_qty = $q->order_fabric_used_qty + $q->order_replaced_qty + $q->order_unused_end_bits;
            $q->order_total_fabric_qty = $q->order_total_fabric_used_qty + $q->order_end_bit; 

            $q->order_total_fabric_length = $q->order_fabric_actual_qty + $q->order_unused_rolls_qty;
            $q->order_acual_vs_used_diff = (float) round($q->order_total_fabric_length - ($q->order_total_fabric_used_qty +  $q->order_end_bit),2);
            $q->order_achieve_consumption = $q->order_total_cutting_qty > 0 ? number_format($q->order_total_fabric_used_qty/$q->order_total_cutting_qty,2,'.','') : 0;
            $order_access_short = ((($q->order_total_plan_cut_qty ?? 0 )-($q->order_total_cutting_qty ?? 0))*$q->order_achieve_consumption) > 0 ? number_format(((($q->order_total_plan_cut_qty ?? 0 )-($q->order_total_cutting_qty ?? 0))*$q->order_achieve_consumption) - $q->order_end_bit,2,'.','') : -round($q->order_end_bit,2);
            $q->order_access_short = $order_access_short < 0 ? abs($order_access_short) : -$order_access_short;
            // $q->total_fabric_length - $q->total_fabric_qty;
            //End :: For Order Wise Laysheet & Rolls Information

            $q->update_close_date = null;
            $q->update_replaced_qty = $q->replaced_qty;

            $q->costing_consumption = $costing_data[$q->order_id] ?? 0;
            $q->clr_pi_consumption = $pi_data[$q->order_id]->colors[$q->clr_id]->consumption ??  0;
            $q->clr_pi_qty = $pi_data[$q->order_id]->colors[$q->clr_id]->qty ??  0;
            $q->order_pi_consumption = $pi_data[$q->order_id]->consumption ??  0;
            $q->order_pi_qty = $pi_data[$q->order_id]->qty ??  0;
            $q->order_pi_data = $pi_data[$q->order_id]->colors ?? [];

            $q->clr_rcv_qty = $store_received_data[$q->order_id]->colors[$q->clr_id]->qty ??  0;
            $q->order_rcv_qty = $store_received_data[$q->order_id]->qty ??  0;
            $q->order_rcv_data = $store_received_data[$q->order_id]->order_colors ?? [];
            $q->order_allocated_data = $order_allocated_history[$q->order_id] ?? [];
        //    dd($q);
            return $q;
        })
        ->filter()
        ->where('issue_qty','>',0)
        ->sortBy('order_id')
        ->values();
        // dd($order_colors );
        // order wise 
        $orders = collect($order_colors)->groupBy('order_id')
            ->map(function($q)use($getIssued){
                $order = $q->first();
                return [
                    'issue_history' => $getIssued[$order->order_id]??[],
                    'order_code' => $order->order_code,
                    'buyer_id' => $order->buyer_id,
                    'unit_id' => $order->unit_id,
                    'stl_no' => $order->stl_no,
                    'order_qty' => $order->order_qty,
                    'order_delivery_date' => $order->order_delivery_date,
                    'costing_consumption' => $q->avg('costing_consumption'),
                    'pi_consumption' => $order->order_pi_consumption,
                    'achieve_consumption' => $q->avg('achieve_consumption'),
                    'consumption' => $q->avg('consumption'),
                    'pi_qty' => $order->order_pi_qty,
                    'issue_qty' =>  $q->sum('issue_qty'),
                    'required_qty' =>  $q->sum('required_qty'),
                    'total_cutting_qty' =>  $q->sum('total_cutting_qty'),
                    'total_fabric_qty' =>  $q->sum('total_fabric_qty'),
                    'collapsed' => false,
                    'clr_data' => $q
                ];
            });
        // dd($orders);
        return response()->json(compact('order_colors', 'orders',
        'unit_id','cut_from_start_date','cut_to_start_date','cut_from_end_date',
        'cut_to_end_date','generated_at','generated_by'));
    }

   public function laysheetDetails(Request $request)
   {
        // dd($request->all());
        $clr = DB::table('mr_material_color')->where('clr_id',$request->clr_id)->first();
        // $cpm_data = CutPlanMaster::findOrFail($request->cpm_id);
        $cpm_rolls =  [];
        if(count($cpm_rolls) > 0)
        {
            $cpm_rolls = collect($cpm_rolls)->keyBy('roll_no');
        }

        $inventory_rolls = DB::table('mbm_store_inventory.st_inventory as si')
        ->join('mr_material_color as c', 'si.clr_id', '=', 'c.clr_id')
        ->join('mr_order_entry as o', 'si.order_id', '=', 'o.order_id')
        ->join('mbm_store_inventory.fabric_color_rolls as f', 'si.roll', '=', 'f.roll_no')
         ->where('si.order_id', $request->order_id)
         ->where('si.clr_id', $request->clr_id)
         ->selectRaw("si.roll as roll_no,si.order_id,si.clr_id,CONCAT_WS('_',si.order_id,si.clr_id) as order_color,si.issued_qty as remaining_qty,
         f.sup_roll_no,
        f.shade,
        f.shrinkage_group,
        si.qty,
         null as lay,
         null as used_qty,
        null as short_qty,
        null as remarks,
         o.order_code,si.laysheet_remaining_qty,si.qty as stock_qty
         ")
         ->whereNotNull('si.roll')
        //  ->where('si.roll_stage',99)
        //  ->whereNull('si.laysheet_remaining_qty')
         ->where('si.issued_qty','>',0)
         ->get()
         ->keyBy('roll_no');


        // $inventory_rolls = collect(DB::table('mbm_store_inventory.st_issue as s')
        // ->join('mbm_store_inventory.st_issue_roll as sr', function ($join) {
        //     $join->on('s.id', '=', 'sr.issue_id')
        //         ->whereRaw('sr.issue_id = (SELECT MAX(issue_id) FROM mbm_store_inventory.st_issue_roll WHERE roll_no = sr.roll_no)');
        // })
        // ->join('mbm_store_inventory.st_inventory as si', 'sr.roll_no', '=', 'si.roll')
        // ->join('mbm_store_inventory.fabric_color_rolls as f', 'si.roll', '=', 'f.roll_no')
        // ->join('mr_material_color as c', 'si.clr_id', '=', 'c.clr_id')
        // ->join('mr_order_entry as o', 'si.order_id', '=', 'o.order_id')
        // ->selectRaw("
        //     si.roll as roll_no,f.sup_roll_no,
        //     f.shade,
        //     f.shrinkage_group,
        //     si.qty,
        //     null as lay,
        //     null as used_qty,
        //     null as remaining_qty,
        //     null as short_qty,
        //     null as remarks,
        //     o.order_code,
        //     o.order_id,
        //     si.laysheet_remaining_qty,si.qty as stock_qty
        // ")
        // ->where('s.ref_order_id', $request->order_id)
        // ->where(function ($q) use ($clr) {
        //     $q->where('c.clr_name', 'LIKE', "%{$clr->clr_name}%")
        //     ->orWhere('c.clr_name', 'LIKE', "%{$clr->clr_addt_name}%")
        //     ->orWhere('c.clr_addt_name', 'LIKE', "%{$clr->clr_name}%")
        //     ->orWhere('c.clr_addt_name', 'LIKE', "%{$clr->clr_addt_name}%");
        // })
        // ->get())->unique('roll_no')->values();

        $laysheet_rolls = DB::table('mbm_production.laysheet_rolls as lr')
        ->join('mbm_production.laysheet as l', 'lr.ls_id', '=', 'l.id')
        ->join('mbm_store_inventory.st_inventory as si','lr.roll_no','si.roll')
        ->leftJoin('mbm_store_inventory.st_inventory as sie','lr.extra_roll_no','sie.roll')
        ->join('mbm_production.cut_plan_marker_statement as cpms','l.cpms_id','cpms.id')
        ->join('mbm_production.cut_plan_marker as cpmr','cpms.cp_marker_id','cpmr.id')
        ->selectRaw("
            CONCAT_WS('-','LS',l.id) as ls_code,lr.ls_id,cpmr.marker_no,CONCAT_WS('',cpmr.cut_no,cpms.st_marker_no) as cut_no,
            l.total_fabric_cutting_qty,lr.roll_no,lr.qty,lr.lay,lr.used_qty,CASE WHEN lr.remaining_qty < 0 THEN 0 ELSE lr.remaining_qty END as remaining_qty,lr.short_qty,
            lr.part,lr.extra_roll_no,COALESCE(lr.stock_qty,lr.extra_roll_qty) as part_stock_qty,
            lr.stock_remaining_qty,lr.extra_roll_remaining_qty,
            GREATEST(0,si.laysheet_remaining_qty) as roll_final_end_bit,
            GREATEST(0,sie.laysheet_remaining_qty) as extra_roll_final_end_bit,
            lr.replaced_qty,lr.defect_panel,lr.shade,lr.shrinkage_group,lr.ls_id,lr.id,l.marker_length,l.lay_length,l.marker_width
        ")
        ->whereIn('l.id', $request->laysheet_id)
        ->where('lr.order_id',$request->order_id)
        ->whereRaw('COALESCE(lr.clr_id,si.clr_id) = ?',$request->clr_id)
        ->orderBy('lr.id')
        ->orderBy('l.id')
        ->get();

        $roll_no_list = $laysheet_rolls->pluck('roll_no')->unique()->all();
        // dd(implode(',',$roll_no_list));
        $total_issued_qty = $total_used_qty = $total_end_bit = 0;
        $total_fabric_qty = 0;
        $each_roll_last_end_bit = [];
        $each_roll_issue_qty = [];
        foreach($laysheet_rolls->sortBy('id')->groupBy('roll_no') as $q){
            $firstData = $q->first();

            $each_roll_issue_qty[$firstData->ls_id][$firstData->roll_no] =  $inventory_rolls[$firstData->roll_no]->remaining_qty ?? 0;
            $total_issued_qty += $inventory_rolls[$firstData->roll_no]->remaining_qty ?? 0;
            $lastData = $q->last();
            $total_used_qty += $q->sum('used_qty');
            $total_end_bit += $lastData->remaining_qty;
            $each_roll_last_end_bit[$lastData->ls_id][$lastData->roll_no] = $lastData->remaining_qty;
        }
        // dd($total_used_qty,$total_end_bit,$each_roll_last_end_bit);
        $laysheet = $laysheet_rolls->groupBy('ls_id')->map(function($q,$ls_id) use ($each_roll_last_end_bit,$each_roll_issue_qty){
            $laysheet = $q->first();
            return [
                'ls_code' => $laysheet->ls_code,
                'marker_no' => $laysheet->marker_no,
                'cut_no' => $laysheet->cut_no,
                'total_fabric_cutting_qty' => $laysheet->total_fabric_cutting_qty,
                'marker_length' => $laysheet->marker_length,
                'lay_length' => $laysheet->lay_length,
                'marker_width' => $laysheet->marker_width,
                'rolls' => $q->map(function($r) use ($ls_id,$each_roll_last_end_bit,$each_roll_issue_qty){
                    $shortQty = $r->qty - ($r->used_qty + $r->remaining_qty);
                    $r->short_qty = $shortQty > 0 ? $shortQty : $shortQty;
                    $r->final_end_bit = $each_roll_last_end_bit[$ls_id][$r->roll_no] ?? 0;
                    $r->issue_qty = $each_roll_issue_qty[$ls_id][$r->roll_no] ?? 0;
                    return $r;
                })->values()->all(),
            ];
        })->values()->all();

        $unused_rolls = $inventory_rolls->whereNotIn('roll_no',$roll_no_list)->map(function($q) use ($cpm_rolls){
            $q->replaced_qty = isset($cpm_rolls[$q->roll_no]) ? $cpm_rolls[$q->roll_no]->replaced_qty : 0;
            $remaining_qty = isset($cpm_rolls[$q->roll_no]) ? $cpm_rolls[$q->roll_no]->remaining_qty : 0;
            if($remaining_qty > 0)
            {
                $q->remaining_qty = $remaining_qty;
            }
            return $q;
        })->values();

        $total_actual_fabric_qty = round($total_used_qty + $total_end_bit + $unused_rolls->sum('remaining_qty'),2);
        return response()->json(compact('laysheet','unused_rolls','total_used_qty','total_end_bit','total_actual_fabric_qty','total_issued_qty'));
   }

   public function cut_complete(Request $request)
   {

        $data['status'] = 'error';
        DB::beginTransaction();
        try {
            $result = CutComplete::updateOrCreate(['order_id' => $request->order_id,'clr_id' => $request->clr_id],[
                'created_by' => auth()->user()->id,
                'created_at' => date('Y-m-d H:i:s',strtotime($request->close_date))
            ]);
            $data['created_at'] = null;
            if ($result) {
                $poIds = MrPurchaseOrder::where(['mr_order_entry_order_id' => $request->order_id,'clr_id' => $request->clr_id])->pluck('po_id')->toArray();

                MrPurchaseOrder::whereIn('po_id',$poIds)->update(['cutting_close_status' => 1,'cutting_status' => 2]);
                foreach ($poIds as $po_id) {
                    PoOperationClose::updateOrCreate(['po_id'=>$po_id],[
                        'po_id' => $po_id,
                        'is_cutting_close' => 1,
                        'cutting_close_at' => date('Y-m-d H:i:s'),
                    ]);
                }

                $data['status'] = 'success';
                $data['message'] = 'Order color cutting closed successfully';
                $data['created_at'] = $result->created_at;
            }else{
                $data['message'] = "Failed to close";
            }
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
   }

   public function orderColorRolls(Request $request)
   {
        $cpm_data = CutPlanMaster::findOrFail($request->cpm_id);
        $cpm_rolls = $cpm_data->part_replaced_rolls ? json_decode($cpm_data->part_replaced_rolls) : [];
        if(count($cpm_rolls) == 0)
        {
            $laysheet_rolls = DB::table('mbm_production.laysheet_rolls as lr')
                ->join('mbm_production.laysheet as l', 'lr.ls_id', '=', 'l.id')
                ->join('mbm_store_inventory.st_inventory as si','lr.roll_no','si.roll')
                ->leftJoin('mbm_store_inventory.st_inventory as sie','lr.extra_roll_no','sie.roll')
                ->join('mbm_production.cut_plan_marker_statement as cpms','l.cpms_id','cpms.id')
                ->join('mbm_production.cut_plan_marker as cpmr','cpms.cp_marker_id','cpmr.id')
                ->selectRaw("
                    CONCAT_WS('-','LS',l.id) as ls_code,lr.ls_id,cpmr.marker_no,CONCAT_WS('',cpmr.cut_no,cpms.st_marker_no) as cut_no,
                    l.total_fabric_cutting_qty,lr.roll_no,lr.qty,lr.lay,lr.used_qty,CASE WHEN lr.remaining_qty < 0 THEN 0 ELSE lr.remaining_qty END as remaining_qty,lr.short_qty,
                    lr.part,lr.extra_roll_no,COALESCE(lr.stock_qty,lr.extra_roll_qty) as part_stock_qty,
                    lr.stock_remaining_qty,lr.extra_roll_remaining_qty,
                    GREATEST(0,si.laysheet_remaining_qty) as roll_final_end_bit,
                    GREATEST(0,sie.laysheet_remaining_qty) as extra_roll_final_end_bit,
                    lr.replaced_qty,lr.defect_panel,lr.shade,lr.shrinkage_group,lr.ls_id,lr.id,l.marker_length,l.lay_length,l.marker_width
                ")
                ->where('l.cpm_id', $request->cpm_id)
                ->orderBy('lr.id')
                ->orderBy('l.id')
                ->get();
            $roll_no_list = $laysheet_rolls->pluck('roll_no')->unique()->all();
            $cpm_rolls = collect(DB::table('mbm_store_inventory.st_issue as s')
            ->join('mbm_store_inventory.st_issue_roll as sr', function ($join) {
                $join->on('s.id', '=', 'sr.issue_id')
                    ->whereRaw('sr.issue_id = (SELECT MAX(issue_id) FROM mbm_store_inventory.st_issue_roll WHERE roll_no = sr.roll_no)');
            })
            ->join('mbm_store_inventory.st_inventory as si', 'sr.roll_no', '=', 'si.roll')
            ->join('mbm_store_inventory.fabric_color_rolls as f', 'si.roll', '=', 'f.roll_no')
            ->join('mr_material_color as c', 'si.clr_id', '=', 'c.clr_id')
            ->join('mr_order_entry as o', 'si.order_id', '=', 'o.order_id')
            ->selectRaw("
                si.roll as roll_no,f.sup_roll_no,f.inv_yds as inv_qty,
                f.shade,
                f.shrinkage_group,
                COALESCE(si.laysheet_remaining_qty, si.qty) as qty,
                null as replaced_qty,
                null as remaining_qty,
                o.order_code,
                o.order_id,si.qty as stock_qty
            ")
            ->where('s.ref_order_id', $request->order_id)
            ->where(function ($q) use ($request) {
                $q->where('c.clr_name', 'LIKE', "%{$request->clr_name}%")
                ->orWhere('c.clr_name', 'LIKE', "%{$request->clr_addt_name}%")
                ->orWhere('c.clr_addt_name', 'LIKE', "%{$request->clr_name}%")
                ->orWhere('c.clr_addt_name', 'LIKE', "%{$request->clr_addt_name}%");
            })
            ->get())->map(function($q) use ($roll_no_list){
                $q->unused_flag = in_array($q->roll_no,$roll_no_list) ? false : true;
                return $q;
            })->unique('roll_no')->values();
        }
        return response()->json($cpm_rolls);
   }

   public function updatePartReplacedQty(Request $request)
   {
        $data['status'] = 'error';
        DB::beginTransaction();
        try {
            $cutPlan = CutPlanMaster::findOrFail($request->cpm_id);
            $cutPlan->replaced_qty = collect($request->replaced_rolls)->sum('replaced_qty');
            $cutPlan->replaced_history = json_encode([
                'name' => auth()->user()->name,
                'date' => date('d-M-y h:i:s A')
            ]);
            $cutPlan->part_replaced_rolls = json_encode($request->replaced_rolls);
            if($cutPlan->save())
            {
                $endBitRolls = collect($request->replaced_rolls)->where('remaining_qty','>=',0);
                if($endBitRolls->count() > 0)
                {
                    foreach ($endBitRolls as $key => $value) {
                        $roll = StInventory::where('roll',$value['roll_no'])->first();
                        // if($roll->laysheet_remaining_qty != $value['remaining_qty'])
                        // {
                            $updated = $roll->update(['laysheet_remaining_qty' => $value['remaining_qty']]);
                            if(!$updated)
                            {
                                $data['message'] = "Failed to update end bit data of roll no ".$value['roll_no'];
                                return response()->json($data);
                            }
                        // }

                    }
                }
                $data['status'] = 'success';
                $data['message'] = 'updated successfully';
            }else{
                $data['message'] = 'Failed';
            }
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            $data['message'] = $th->getMessage();
        }

        return response()->json($data);
   }

   public function updateLaysheetData(Request $request)
   {
        $data['status'] = 'error';
        DB::beginTransaction();
        try {
            $rollCounter = 0;
            $rollUpdateCounter = 0;
            foreach ($request->laysheet_data as $lkey => $laysheet) {
                foreach ($laysheet['rolls'] as $rkey => $roll) {
                    $rollCounter++;
                    $laysheetUpdate = LaysheetRoll::findOrFail($roll['id'])->update(collect($roll)->only(['qty','lay','used_qty','short_qty'])->merge(['remaining_qty' => $roll['remaining_qty'] > 0 ? $roll['remaining_qty'] : 0])->all());
                    if($laysheetUpdate)
                    {
                        $st_roll = StInventory::where('roll',$roll['roll_no'])->first();
                        $updated = $st_roll->update(['laysheet_remaining_qty' => $roll['remaining_qty'] > 0 ? $roll['remaining_qty'] : 0,'laysheet_status' => 1]);
                        if(!$updated)
                        {
                            $data['message'] = "Failed to update end bit data of roll no ".$roll['roll_no'];
                            return response()->json($data);
                        }else{
                            $rollUpdateCounter++;
                        }
                    }
                }
            }

            if($rollCounter == $rollUpdateCounter)
            {
                DB::commit();
                $data['status'] = 'success';
                $data['message'] = 'updated successfully';
            }else{
                $data['message'] = 'Failed to update';
            }

        } catch (\Throwable $th) {
            DB::rollBack();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
   }

    public function reqHistory(Request $request)
    {
       // dd($request->all());
        try {
            $issueHistory = DB::table("mbm_store_inventory.st_issue as si")
                ->leftJoin('mbm_store_inventory.st_requisition as r', 'si.requisition_id', 'r.id')
                ->leftJoin('users as u', 'r.approve_by', 'u.id')
                ->join("mbm_store_inventory.st_issue_details as sid",'si.id','sid.issue_id')
                ->where('si.unit_id',$request->unit_id)
                ->where('si.ref_order_id',$request->order_id)
                ->where('sid.clr_id',$request->clr_id)
                ->where('sid.approved_consumption','>',0)
                ->selectRaw("
                        r.requisition_no, r.requisition_date, r.created_by, r.approve_by, si.ref_order_id as order_id,sid.clr_id,
                        u.name as approval_name,
                        AVG(sid.approved_consumption) as avg_consumption,
                        SUM(sid.qty * sid.approved_consumption) / NULLIF(SUM(sid.qty),0) as consumption,
                        SUM(sid.qty) as issue_qty,
                        SUM(sid.req_qty) as req_qty,CONCAT_WS('_',si.ref_order_id,sid.clr_id) as order_clr,
                        CASE 
                            WHEN r.requisition_type = 1 THEN 'Initial' 
                            WHEN r.requisition_type = 2 THEN 'Bulk'
                            WHEN r.requisition_type = 3 THEN 'Size Set'
                            WHEN r.requisition_type = 4 THEN 'FTL'
                            WHEN r.requisition_type = 5 THEN 'Sample'
                        END as requisition_type
                    ")
                ->groupBy('si.requisition_id')
                ->get();

            /*$getRequisition = DB::table('mbm_store_inventory.st_requisition as r')
                ->select(
                    'r.id', 'r.requisition_no', 'r.requisition_date', 'r.created_by', 'r.approve_by', 'r.status', 'r.delivery_status', 'r.requisition_type', 'r.issue_qty', 'r.requisition_qty',

                    DB::raw("AVG(rd.approved_consumption) as approved_consumption"),
                )
                ->leftJoin('mbm_store_inventory.st_requisition_details as rd', 'r.id', 'rd.requisition_id')
                ->where('r.unit_id', $request->unit_id)
                ->where('r.order_id', $request->order_id)
                ->where('rd.clr_id', $request->clr_id)
                ->where('approved_consumption', '>', 0)
                ->groupBy('r.id')
                ->get();*/
            return [
                'type' => 'success',
                'data' => $issueHistory
            ];
        } catch (\Exception $e) {
            return [
                'type' => 'error',
                'data' => $e->getMessage()
            ]; 
        }
    }
}
