<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class PoSizeBreakdownReconciliationReportController extends Controller
{
    public function __construct()
    {
        ini_set('zlib.output_compression', 1);
        ini_set('max_execution_time', 1500);
    }

    public function index()
    {
        return view('general_setting.po-size-breakdown-reconciliation-report');
    }

   public function dashboardData(Request $request)
   {
        $po_id = $request->po_id ?? null;
        $units = DB::table('hr_unit')->pluck('hr_unit_name','hr_unit_id')->toArray();

        $po_data = DB::table('mr_purchase_order as po')
        ->join('mr_material_color as c','po.clr_id','c.clr_id')
        ->join('mr_order_entry as o','po.mr_order_entry_order_id','o.order_id')
        ->join('mr_style as s','o.mr_style_stl_id','s.stl_id')
        ->join('mr_country as mc','po.po_delivery_country','mc.cnt_id')
        ->join('mr_buyer as b','o.mr_buyer_b_id','b.b_id')
        ->where('po.po_no',"LIKE","%{$request->search_text}%")
        ->selectRaw("po.po_id,po.po_no,CONCAT(c.clr_name,' (',c.clr_addt_name,')') as clr_name,o.order_code,s.stl_no,mc.cnt_name,b.b_name,po.po_ex_fty")
        ->where('po.po_id',$po_id)
        ->first();

        $po_sizes = DB::table('mbm_production.cut_plan_po_size as cps')
        ->leftJoin('mbm_production.bundle_cut_size as bcs',function($join){
            $join->on('cps.po_id','bcs.po_id')->on('cps.actual_size','bcs.size_no');
        })
        ->join('mbm_production.cut_plan_master as cpm','cps.cpm_id','cpm.id')
        ->where([['cps.po_id',$po_id],['cps.size_id','>',0]])
        ->selectRaw("cps.cpm_id,cps.inseam,cps.size_id,cps.size_no,cps.size_index,cpm.unit_id,
            cps.size_no,cps.size_qty,cps.size_extra_qty,cps.ins_group,cps.size_category,SUM(bcs.bundle_qty) as cut_qty")
        ->groupBy('cps.size_id')
        ->orderBy('cps.id')
        ->get();

        $unit = count($po_sizes) > 0 ? ($units[$po_sizes->first()->unit_id] ?? null) : null;
        $inseams = collect($po_sizes)->pluck('inseam')->unique()->filter()->values()->all();
        $sizes = collect($po_sizes)->sortBy('size_no')->pluck('size_no')->unique()->filter()->values()->all();
        $po_size_data = [];
        $inseam_data = [];
        foreach ($sizes as $key => $size) {
            if(!isset($po_size_data[$size]))
            {
                $po_size_data[$size] = [
                    'size_no' => $size,
                    'total_size_qty'   => 0,
                    'total_cut_qty'   => 0
                ];
                if(count($inseams) > 0)
                {
                    $po_size_data[$size]['inseams'] = [];
                }
            }

            if(count($inseams) > 0)
            {
                foreach ($inseams as $inseam) {
                    $inseamData = $po_sizes->where('inseam',$inseam)->where('size_no',$size) ?? collect([]);
                    if(!isset($po_size_data[$size]['inseams'][$inseam]))
                    {
                        $po_size_data[$size]['inseams'][$inseam] = [
                            'size_qty' => $inseamData->sum('size_qty'),
                            'cut_qty' => $inseamData->sum('cut_qty'),
                        ];
                    }else{
                        $po_size_data[$size]['inseams'][$inseam]['size_qty'] += $inseamData->sum('size_qty');
                        $po_size_data[$size]['inseams'][$inseam]['cut_qty'] += $inseamData->sum('cut_qty');
                    }
                    if(!isset($inseam_data[$inseam]))
                    {
                        $inseam_data[$inseam] = [
                            'size_qty' => $po_size_data[$size]['inseams'][$inseam]['size_qty'],
                            'cut_qty' => $po_size_data[$size]['inseams'][$inseam]['cut_qty']
                        ];
                    }else{
                        $inseam_data[$inseam]['size_qty'] += $po_size_data[$size]['inseams'][$inseam]['size_qty'];
                        $inseam_data[$inseam]['cut_qty'] += $po_size_data[$size]['inseams'][$inseam]['cut_qty'];
                    }
                }

            }
            $po_size_data[$size]['total_size_qty'] = $po_sizes->where('size_no',$size)->sum('size_qty');
            $po_size_data[$size]['total_cut_qty'] = $po_sizes->where('size_no',$size)->sum('cut_qty');
        }

        return response()->json(compact('po_data','inseams','sizes','po_size_data','inseam_data','unit'));
   }

   public function poList(Request $request)
   {
        $po_list = DB::table('mr_purchase_order as po')
        ->join('mr_material_color as c','po.clr_id','c.clr_id')
        ->join('mr_order_entry as o','po.mr_order_entry_order_id','o.order_id')
        ->join('mr_style as s','o.mr_style_stl_id','s.stl_id')
        ->join('mr_country as mc','po.po_delivery_country','mc.cnt_id')

        ->where(function($q) use ($request){
            $q->where('po.po_no',"LIKE","%{$request->search_text}%")
             ->orWhere('o.order_code',"LIKE","%{$request->search_text}%")
             ->orWhere('s.stl_no',"LIKE","%{$request->search_text}%");
        })
        ->selectRaw("po.po_id,po.po_no,CONCAT(c.clr_name,' (',c.clr_addt_name,')') as clr_name,o.order_code,s.stl_no,mc.cnt_name,
        CONCAT(po.po_no,' | Color: ',CONCAT(c.clr_name,' (',c.clr_addt_name,')'),' | Country: ',mc.cnt_name,' | Order: ',o.order_code,' | Style: ',s.stl_no) as label")
        ->get();

        return response()->json($po_list);
   }
}
