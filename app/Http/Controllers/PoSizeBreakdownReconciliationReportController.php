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
        // ->where('po.po_no',"LIKE","%{$request->search_text}%")
        ->selectRaw("po.po_id,po.po_no,o.prod_unit,o.mr_buyer_b_id,CASE
            WHEN c.clr_addt_name IS NOT NULL
            THEN CONCAT(c.clr_name, ' (', c.clr_addt_name, ')')
            ELSE c.clr_name
            END AS clr_name,o.order_code,s.stl_no,mc.cnt_name,b.b_name,po.po_ex_fty")
        ->where('po.po_id',$po_id)
        ->first();

        $size_sorting = ['XXXS' => '0','XXS' => '1','XS' => '2','S' => '3','M' => '4','L' => '5','XL' => '6',
        'XXL' => '7','2XL' => '7','XXXL' => '8','3XL' => '8','CH' => '3','M' => '4','G' => '5','EG' => '6','ECH' => '7'];

        $pr_cutting_size =  DB::table('mbm_production.pr_cutting_size as pcs')
        ->join('mr_country as c','pcs.country_id','c.cnt_id')
        ->selectRaw("c.cnt_name,pcs.ref_size,pcs.digit_size,pcs.text_size")
        ->where('c.cnt_name',$po_data->cnt_name)
        ->get();

        $po_size_list = DB::table('mr_po_size_qty as psq')
        ->join('mr_product_size as ps','psq.mr_product_size_id','ps.id')
        ->where('psq.po_id',$po_id)
        ->where('psq.qty', '>', 0)
        ->selectRaw("psq.po_id,SUM(psq.qty) as qty,ps.id as size_id,REPLACE(ps.mr_product_pallete_name,'/P','') as size_no,null as inseam")
        ->groupBy('psq.po_id','ps.mr_product_pallete_name')
        ->get();

        $size_alphabet_count = collect($po_size_list)->whereIn('size_no',array_keys($size_sorting))->count();
        $size_numeric_count = collect($po_size_list)->whereNotIn('size_no',array_keys($size_sorting))->count();
        // $po_id_wise = collect($po)->keyBy('po_id');
        $pr_cutting_size = !$pr_cutting_size->isEmpty() ? collect($pr_cutting_size)->groupBy(['cnt_name','ref_size']) : [];

        if(!isset($request->size_category_flag) || $request->size_category_flag === null || $request->size_category_flag === true){
            $sizeCategory = DB::table('mbm_production.size_category')->pluck('category_name', 'size_name');
        }else{
            $sizeCategory = [];
        }

        if($size_alphabet_count >= $size_numeric_count)
        {
            $po_size_list = collect($po_size_list)->map(function($q) use ($po_data,$pr_cutting_size,$size_sorting, $sizeCategory){
                $country = $po_data->cnt_name;

                $q->size_category = $sizeCategory[$q->size_no]??'REG';
                $q->actual_size = $q->size_no;
                if(isset($pr_cutting_size[$country][$q->size_no]))
                {
                    $cnt_size = collect($pr_cutting_size[$country][$q->size_no])->whereNotNull('text_size')->values();
                    $q->size_no = isset($cnt_size[0]) ?$cnt_size[0]->text_size : $q->size_no;
                }else{
                    $q->size_no = $q->size_no;
                }

                $q->sorting_no = isset($size_sorting[$q->size_no]) ? $size_sorting[$q->size_no] : 9;
                return $q;
            })->sortBy('sorting_no');
        }else{
            $po_size_list = collect($po_size_list)->map(function($q) use ($po_data,$pr_cutting_size,$size_sorting, $sizeCategory){

                $country = $po_data->cnt_name;
                $q->size_category = $sizeCategory[$q->size_no]??'REG';
                $q->actual_size = $q->size_no;
                if(isset($pr_cutting_size[$country][$q->size_no]))
                {
                    $cnt_size = collect($pr_cutting_size[$country][$q->size_no])->whereNotNull('digit_size')->values();
                    $q->size_no = isset($cnt_size[0]) ?$cnt_size[0]->digit_size : $q->size_no;
                }else{
                    $q->size_no = $q->size_no;
                }

                if($po_data->mr_buyer_b_id == 51 && strpos($q->size_no, '/') !== false)
                {
                    $size = $q->size_no;
                    $q->ins_group = null;
                    return $q;
                }else{
                    $size = preg_split("/(\/| \?|=|X|x|-)/", $q->size_no)[0];
                }

                if(preg_match('/^\d+\s\d+$/', $q->size_no))
                {
                    $check_size = explode(" ",$q->size_no);
                    $size = $check_size[0];
                }else{
                    $check_size = preg_split("/(\/| \?|=|X|x|-)/", $q->size_no);
                }
                $check_size_integer = end($check_size);
                if (count($check_size) > 1 && is_numeric($check_size_integer)) {
                    $actual_size = preg_split("/(\/| \?|=|X|x|-)/", $q->actual_size, -1, PREG_SPLIT_DELIM_CAPTURE);
                    $q->size_no = $size;
                    $q->inseam =  $check_size_integer;
                    $q->ins_group = $q->size_category.'-'.$check_size_integer;
                    $actual_size[0] = $q->size_no;
                    $actual_size[count($actual_size) - 1] = $q->inseam;
                    $q->actual_size = implode('',$actual_size);
                }
                return $q;
            })->sortBy('size_no');
        }

        $actualSizes = collect($po_size_list)->pluck('actual_size')->unique()->filter()->values()->all();
        $bundle_cut_size = DB::table('mbm_production.bundle_cut_size')
        ->where('po_id',$po_id)
        ->whereIn('size_no',$actualSizes)
        ->selectRaw("SUM(bundle_qty) as cut_qty,size_no")
        ->groupBy('size_no')
        ->get();

        $bundle_cut_size_shade = collect(DB::table('mbm_production.bundle_cut_size as bcs')
        ->join('mbm_production.bundle_cut_size_shade as bcss','bcss.bc_size_id','bcs.id')
        ->whereRaw("JSON_SEARCH(po_info, 'one', ?, NULL, '$[*].po_id') IS NOT NULL", [$po_id])
        ->whereIn('bcs.size_no',$actualSizes)
        ->selectRaw("bcs.size_no,bcss.po_info")
        ->get())
        ->map(function($q) use ($po_id){
            $po_info = collect(json_decode($q->po_info,true))->keyBy('po_id')[$po_id];
            return (Object)[
                'size_no' => $q->size_no,
                'cut_qty' => $po_info['qty']
            ];
        })->groupBy('size_no')->map(function($q,$size_no){
            return (Object)[
                'size_no' => $size_no,
                'cut_qty' => $q->sum('cut_qty')
            ];
        })->values();

        if(count($bundle_cut_size_shade) > 0)
        {
            $bundle_cut_size = collect($bundle_cut_size)->merge($bundle_cut_size_shade)->groupBy('size_no')->map(function($q,$size_no){
                return (Object)[
                    'size_no' => $size_no,
                    'cut_qty' => $q->sum('cut_qty')
                ];
            })->values();
        }

        $production_data = DB::table('daily_productions')
        ->where('po_id',$po_id)
        ->where('prod_unit_id',$po_data->prod_unit)
        ->selectRaw("SUM(prod_qty) as qty,mr_operation_type_id")
        ->where('status','Out')
        ->groupBy('mr_operation_type_id')
        ->pluck('qty','mr_operation_type_id')
        ->toArray();

        $shipped_data = DB::table('mbm_production.pr_challan_child')
        ->where('po_id',$po_id)
        ->sum('shift_qty');

        // dd($bundle_cut_size);
        // $po_sizes = DB::table('mbm_production.cut_plan_po_size as cps')
        // ->leftJoin('mbm_production.bundle_cut_size as bcs',function($join){
        //     $join->on('cps.po_id','bcs.po_id')->on('cps.actual_size','bcs.size_no');
        // })
        // ->join('mbm_production.cut_plan_master as cpm','cps.cpm_id','cpm.id')
        // ->where([['cps.po_id',$po_id],['cps.size_id','>',0]])
        // ->selectRaw("cps.cpm_id,cps.inseam,cps.size_id,cps.size_no,cps.size_index,cpm.unit_id,
        //     cps.size_no,cps.size_qty,cps.size_extra_qty,cps.ins_group,cps.size_category,SUM(bcs.bundle_qty) as cut_qty")
        // ->groupBy('cps.size_id')
        // ->orderBy('cps.id')
        // ->get();

        // $unit = count($po_sizes) > 0 ? ($units[$po_sizes->first()->unit_id] ?? null) : null;
        $unit = $po_data ? ($units[$po_data->prod_unit] ?? null) : null;
        $inseams = collect($po_size_list)->pluck('inseam')->unique()->filter()->values()->all();
        $sizes = collect($po_size_list)->sortBy('size_no')->pluck('size_no')->unique()->filter()->values()->all();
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
                    $sizeData = collect($po_size_list)->where('inseam',$inseam)->where('size_no',$size) ?? collect([]);
                    $actual_size = $sizeData->count() > 0 ?  $sizeData->pluck('actual_size')->unique()->filter()->all() : [];
                    $cuttingData = count($bundle_cut_size) > 0 ? $bundle_cut_size->whereIn('size_no',$actual_size) : collect([]);
                    if(!isset($po_size_data[$size]['inseams'][$inseam]))
                    {
                        $po_size_data[$size]['inseams'][$inseam] = [
                            'size_qty' => $sizeData->sum('qty'),
                            'cut_qty' => $cuttingData->sum('cut_qty'),
                        ];
                    }else{
                        $po_size_data[$size]['inseams'][$inseam]['size_qty'] += $sizeData->sum('qty');
                        $po_size_data[$size]['inseams'][$inseam]['cut_qty'] += $cuttingData->sum('cut_qty');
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
            $poSize = collect($po_size_list)->where('size_no',$size) ?? collect([]);
            $po_actual_size = $poSize->count() > 0 ?  $poSize->pluck('actual_size')->unique()->filter()->all() : [];
            $po_size_data[$size]['total_size_qty'] = collect($po_size_list)->where('size_no',$size)->sum('qty');
            $po_size_data[$size]['total_cut_qty'] = count($bundle_cut_size) > 0 ?  $bundle_cut_size->whereIn('size_no',$po_actual_size)->sum('cut_qty') : 0;
        }

        return response()->json(compact('po_data','inseams','sizes','po_size_data','inseam_data','unit','production_data','shipped_data'));
   }

   public function poList(Request $request)
   {
        $po_list = DB::table('mr_purchase_order as po')
        ->join('mr_material_color as c','po.clr_id','c.clr_id')
        ->join('mr_order_entry as o','po.mr_order_entry_order_id','o.order_id')
        ->join('mr_style as s','o.mr_style_stl_id','s.stl_id')
        ->join('mr_country as mc','po.po_delivery_country','mc.cnt_id')
        ->where('po.po_qty','>',0)
        ->where(function($q) use ($request){
            $q->where('po.po_no',"LIKE","%{$request->search_text}%")
             ->orWhere('o.order_code',"LIKE","%{$request->search_text}%")
             ->orWhere('s.stl_no',"LIKE","%{$request->search_text}%");
        })
        ->selectRaw("po.po_id,po.po_no,CASE
    WHEN c.clr_addt_name IS NOT NULL
    THEN CONCAT(c.clr_name, ' (', c.clr_addt_name, ')')
    ELSE c.clr_name
END AS clr_name,o.order_code,s.stl_no,mc.cnt_name,
        CONCAT(po.po_no,' | Color: ',(CASE
    WHEN c.clr_addt_name IS NOT NULL
    THEN CONCAT(c.clr_name, ' (', c.clr_addt_name, ')')
    ELSE c.clr_name
END),' | Country: ',mc.cnt_name,' | Order: ',o.order_code,' | Style: ',s.stl_no) as label")
        ->get();

        return response()->json($po_list);
   }
}
