<?php
namespace App\Http\Controllers\ProductionTracking;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\ProductionTracking\CutPlanSize;
use App\Models\ProductionTracking\CutPlanMarker;
use App\Models\ProductionTracking\CutPlanMaster;
use App\Models\ProductionTracking\CutPlanPoSize;
use App\Exports\DailyProduction\CutPlanReportExcel;
use App\Models\ProductionTracking\CutPlanMarkerSize;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;
use App\Models\ProductionTracking\CutPlanMarkerStatement;
use Excel;
class CutPlanController extends Controller
{
    public function __construct()
    {
        ini_set('zlib.output_compression', 1);
    }

    public function index(){
        $data['buyers'] = DB::table('mr_buyer')->select('b_id','b_name')->get();
        $data['percentages'] = collect(DB::table('mbm_production.cut_plan_percentage')->get())->groupBy('percentage')->all();
        return view('production.cut-plan.index',compact('data'));
    }

    public function dataTable(Request $request)
    {
        $query = DB::table('mbm_production.cut_plan_master as cpm')
        ->leftJoin('mr_style as ms','cpm.stl_id','ms.stl_id')
        ->leftJoin('mr_season as mse','ms.mr_season_se_id','mse.se_id')
        ->leftJoin('mr_order_entry as moe','cpm.order_id','moe.order_id')
        ->leftJoin('hr_unit as u','moe.unit_id','u.hr_unit_id')
        ->leftJoin('mr_buyer as mb','moe.mr_buyer_b_id','mb.b_id')
        ->leftJoin('mr_material_color as mmc','cpm.clr_id','mmc.clr_id')
        ->selectRaw("cpm.*,ms.stl_no,
        moe.order_code,moe.order_qty,mmc.clr_name,mb.b_name,mse.se_name,u.hr_unit_name")
        ->when($request->filled('search'), function ($q) use ($request) {
            $q->where(function ($o) use ($request) {
                $o->where('ms.stl_no', 'like', "%{$request->search}%")
                ->orWhere('moe.order_code', 'like', "%{$request->search}%")
                ->orWhere('mmc.clr_name', 'like', "%{$request->search}%")
                ->orWhere('mb.b_name', 'like', "%{$request->search}%")
                ->orWhere('mse.se_name', 'like', "%{$request->search}%");
            });
        })
        ->when($request->filled('orderBy') && $request->filled('orderDir'), function ($q) use ($request) {
            $q->orderBy($request->get('orderBy'), $request->get('orderDir'));
        })
        ->when(!$request->filled('orderBy') && !$request->filled('orderDir'), function ($q) use ($request) {
            $q->orderByDesc('cpm.id');
        });

        if ($request->per_page == 'All' && $query->count() > 0) {
            $per_page = $query->count();
        } else if ($request->per_page == 'All' && $query->count() == 0) {
            $per_page = 1;
        } else {
            $per_page = $request->per_page;
        }
        $query = $query->paginate($per_page);

        return new QueryBuilderBaseDataTableCollection($query);
    }

    public function store(Request $request)
    {
        $data['status'] ='error';
        DB::beginTransaction();
        try {
            // dd($request->all());
            $dateTime = date('Y-m-d H:i:s');
            if(!empty($request->id)){
                $master_collection =  collect($request->all())
                ->except(['id','code','inseams','po_sizes','sizes','markers','order_qty','se_name',
                'sup_name','created_by','updated_by','created_at','updated_at','stl_no','order_code',
                'order_qty','clr_name','b_name','hr_unit_name'])->merge([
                'updated_by' => auth()->user()->id])->all();
                $master_data = CutPlanMaster::findOrFail($request->id);
                $master_data->update($master_collection);

                //Update Cut Plan Size Data
                if(count($request->sizes) > 0)
                {
                    foreach ($request->sizes as $key => $value) {
                        CutPlanSize::find($value['id'])->update(collect($value)->only([ "size_order_qty",
                        "size_exc_cut_qty","size_plan_cut_qty","size_balance_qty","size_actual_cut_qty",
                        "size_cut_prctg"])->all());
                    }
                }
                //Update Cut Plan PO Size Data
                if(count($request->po_sizes) > 0)
                {
                    foreach ($request->po_sizes as $po) {
                        foreach ($po['sizes'] as $size) {
                            CutPlanPoSize::find($size['id'])->update(['size_extra_qty' => $size['size_extra_qty']]);
                        }
                    }
                }
                //Update Or Insert Cut Plan Marker and Marker Size Data
                if(count($request->markers) > 0)
                {
                    foreach ($request->markers as $marker) {
                        if(isset($marker['id']) && !empty($marker['id']))
                        {
                            CutPlanMarker::find($marker['id'])->update(collect($marker)->except(["id","cpm_id","marker_no", "sizes"])->all());
                            foreach ($marker['sizes'] as $value) {
                                CutPlanMarkerSize::find($value['id'])->update(['cut_qty'=>$value['cut_qty']]);
                            }
                        }else{
                            $masterId = $master_data->id;
                            $marker_data = CutPlanMarker::create(collect($marker)->except('sizes')->merge(['cpm_id' => $masterId])->all());
                            $marker_id = $marker_data->id;
                            $sizes = collect($marker['sizes'])->map(function($item) use ($masterId,$dateTime,$marker_id) {
                                return array_merge($item, ['cpm_id' => $masterId,'cp_marker_id'=>$marker_id,'created_at'=>$dateTime]);
                            })->values()->all();
                            CutPlanMarkerSize::insert($sizes);
                        }
                    }
                }
            }else{
                //Generate Unique Tracking Code
                $code = date('Ymd');
                $code_data = CutPlanMaster::where('code','LIKE',"%{$code}%")->orderByDesc('id')->first();
                if($code_data)
                {
                    $code_no = explode($code,$code_data->code);
                    $code = $code.($code_no[1]+1);
                }else{
                    $code = $code.'1';
                }
                //Insert Cut Plan Master Data
                $master_data = CutPlanMaster::create(
                    collect($request->all())
                    ->except(['id','inseams','po_sizes','sizes','markers','order_qty','se_name','sup_name'])->merge([
                    'code' => $code,
                    'created_by' => auth()->user()->id
                ])->all());
                $masterId = $master_data->id;

                //Insert Cut Plan Size Data
                if(count($request->sizes) > 0)
                {
                    $sizes = collect($request->sizes)->map(function($item) use ($masterId,$dateTime) {
                        return array_merge($item, ['cpm_id' => $masterId,'created_at'=>$dateTime]);
                    })->values()->all();
                    CutPlanSize::insert($sizes);
                }
                //Insert Cut Plan PO Size Data
                if(count($request->po_sizes) > 0)
                {
                    foreach ($request->po_sizes as $po) {
                        $po_id = $po['po_id'];
                        $sizes = collect($po['sizes'])->map(function($item) use ($masterId,$dateTime,$po_id) {
                            return array_merge($item, ['cpm_id' => $masterId,'po_id'=>$po_id,'created_at'=>$dateTime]);
                        })->values()->all();
                        CutPlanPoSize::insert($sizes);
                    }
                }
                //Insert Cut Plan Marker and Marker Size Data
                if(count($request->markers) > 0)
                {
                    foreach ($request->markers as $marker) {
                        $marker_data = CutPlanMarker::create(collect($marker)->except('sizes')->merge(['cpm_id' => $masterId])->all());
                        $marker_id = $marker_data->id;
                        $sizes = collect($marker['sizes'])->map(function($item) use ($masterId,$dateTime,$marker_id) {
                            return array_merge($item, ['cpm_id' => $masterId,'cp_marker_id'=>$marker_id,'created_at'=>$dateTime]);
                        })->values()->all();
                        CutPlanMarkerSize::insert($sizes);
                    }
                }
            }
            if($master_data)
            {
                $data['status']  = 'success';
                $data['message'] = 'Data saved successfully';
            }else{
                $data['message'] = 'Failed to save data!';
            }
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    public function show(int $id,Request $request)
    {
        $master_data = DB::table('mbm_production.cut_plan_master as cpm')
        ->leftJoin('mr_style as ms','cpm.stl_id','ms.stl_id')
        ->leftJoin('mr_season as mse','ms.mr_season_se_id','mse.se_id')
        ->leftJoin('mr_order_entry as moe','cpm.order_id','moe.order_id')
        ->leftJoin('hr_unit as u','moe.unit_id','u.hr_unit_id')
        ->leftJoin('mr_buyer as mb','moe.mr_buyer_b_id','mb.b_id')
        ->leftJoin('mr_material_color as mmc','cpm.clr_id','mmc.clr_id')
        ->selectRaw("cpm.*,ms.stl_no,
        moe.order_code,moe.order_qty,mmc.clr_name,mb.b_name,mse.se_name,u.hr_unit_name")
        ->where('id',$id)
        ->first();
        $sizes = collect(DB::table('mbm_production.cut_plan_size')->where('cpm_id',$id)->select(
            "id","cpm_id", "inseam","size_index","size_no","size_order_qty","size_exc_cut_qty",
            "size_plan_cut_qty","size_balance_qty","size_actual_cut_qty","size_cut_prctg"
        )->orderBy('id','asc')->get())->values()->all();

        $inseam = collect($sizes)->whereNotNull('inseam')->groupBy('inseam')->map(function($q,$inseam){
            $sizes = collect($q)->pluck('size_no')->unique()->all();
            return (Object)[
                'group_no' => $inseam,
                'sizes' => $sizes,
                'colspan'  => count($sizes)
            ];
        })->sortBy('group_no');
        $po_sizes = DB::table('mbm_production.cut_plan_po_size as cps')
        ->join('mr_purchase_order as po','cps.po_id','po.po_id')
        ->join('mr_country as c','po.po_delivery_country','c.cnt_id')
        ->select('cps.*',DB::raw("(CASE WHEN po.po_type = 'regular' THEN po.po_no ELSE CONCAT(po.po_no,' ','(PPK)') END) as po_no"),
        'po.po_qty as total_qty',DB::raw("DATE_SUB(po.po_ex_fty, INTERVAL 7 DAY) as delivery_dt"),'c.cnt_name as country')
        ->where('cps.cpm_id',$id)
        ->orderBy('cps.id','asc')
        ->get();

        $po = collect($po_sizes)->groupBy('po_id')->map(function($q) use ($po_sizes){
                    $po_data = collect($q)->first();
                    $po = (Object)[];
                    $po->po_id = $po_data->po_id;
                    $po->po_no = $po_data->po_no;
                    $po->total_qty = $po_data->total_qty;
                    $po->delivery_dt = $po_data->delivery_dt;
                    $po->country = $po_data->country;
                    $po->total_extra_qty = collect($q)->sum('size_extra_qty');
                    $po->sizes = collect($q)->map(function($s){
                        return (Object)[
                            'id' => $s->id,
                            'size_index'=>$s->size_index,
                            'size_id'=>$s->size_id,
                            'size_no'=>$s->size_no,
                            'size_qty'=> $s->size_qty,
                            'size_extra_qty'=> $s->size_extra_qty,
                            'inseam'=> $s->inseam,
                        ];
                    })->values()->all();
                    return $po;
                })->values()->all();

        $markers = collect(CutPlanMarker::with('sizes')->where('cpm_id',$id)->orderBy('id','asc')->get())->map(function($q){
            return (Object)[
                "id" => $q->id,
                "cpm_id" => $q->cpm_id,
                "marker_no" => $q->marker_no,
                "cut_no" => $q->cut_no,
                "total_cut_qty" => $q->total_cut_qty,
                "total_plies" => $q->total_plies,
                "total_item_qty" => $q->total_item_qty,
                "marker_cw" => $q-> marker_cw,
                "yds" => $q->yds,
                "inches" => $q->inches,
                "net_yds" => $q->net_yds,
                "net_yds_extra" => $q->net_yds_extra,
                "m_eff" => $q->m_eff,
                "pattern" => $q->pattern,
                "sg" => $q->sg,
                "cut_date" => $q->cut_date,
                "shade" => $q->shade,
                "remarks" => $q->remarks,
                "sizes" => collect($q->sizes)->map(function($s){
                    return (Object)[
                        "id" => $s->id,
                        "cpm_id" => $s->cpm_id,
                        "cp_marker_id" => $s->cp_marker_id,
                        "size_id" => $s->size_id,
                        "size_no" => $s->size_no,
                        "cut_qty" => $s->cut_qty,
                    ];
                })->all()
            ];
        });

        $data['master'] = $master_data;
        $data['inseams'] = $inseam;
        $data['sizes'] = $sizes;
        $data['po_sizes'] = $po;
        $data['markers'] = $markers;
        if($request->has('excel') && $request->excel == 'download')
        {
            if($master_data->b_id == 49)
            {
                $bom_costing = DB::table('mr_order_bom_costing_booking as bom')
                ->join('mr_supplier as s','bom.mr_supplier_sup_id','s.sup_id')
                ->select('s.sup_name')
                ->where([['mr_material_category_mcat_id',1],['order_id',$master_data->order_id]])
                ->orderBy('id','asc')
                ->first();
            }else{
                $bom_costing = DB::table('mr_order_bom_costing_booking as bom')
                ->join('mr_supplier as s','bom.mr_supplier_sup_id','s.sup_id')
                ->select('s.sup_name')
                ->where([['mr_material_category_mcat_id',1],['mr_cat_item_id',23],['order_id',$master_data->order_id]])
                ->first();
            }
            $data['master']->sup_name = $bom_costing ? $bom_costing->sup_name : '';
            $file_name = str_replace('','_',$master_data->order_code).'_'.str_replace('','_',$master_data->clr_name).'_Cut_Plan.xlsx';
            return Excel::download(new CutPlanReportExcel($data),$file_name);
        }
        return response()->json($data);
    }

    public function style_list(int $b_id)
    {
        $styles = DB::table('mr_style as s')
        ->leftJoin('mr_season as se','s.mr_season_se_id','se.se_id')
        ->selectRaw("s.stl_id,s.stl_no, se.se_name,COALESCE(s.stl_garment_description,s.stl_description) as stl_description")
        ->where('s.mr_buyer_b_id',$b_id)
        ->get();
        return response()->json($styles);
    }

    public function order_list(Request $request)
    {
        $orders = DB::table('mr_order_entry')
            ->where('mr_buyer_b_id',$request->b_id)
            ->where('order_code','LIKE',"%{$request->search_text}%")
            ->select('order_id', 'order_code','order_qty','mr_style_stl_id as stl_id')
            ->orderBy('order_id', 'asc')
            ->get();
        return response()->json($orders);
    }

    public function po_color_list(int $order_id)
    {
        $po_color = DB::table('mr_purchase_order as po')
            ->join('mr_material_color as mmc','po.clr_id','mmc.clr_id')
            ->where('po.mr_order_entry_order_id',$order_id)
            ->select('mmc.clr_id','mmc.clr_name', DB::raw("IFNULL(SUM(po.po_qty),0)  as clr_qty"))
            ->orderBy('mmc.clr_name', 'asc')
            ->groupBy('po.clr_id')
            ->get();
        return response()->json($po_color);
    }

    public function po_size_list(int $order_id,int $clr_id)
    {
        $size_sorting = ['XXXS' => '0','XXS' => '1','XS' => '2','S' => '3','M' => '4','L' => '5','XL' => '6',
        'XXL' => '7','XXXL' => '8','CH' => '3','M' => '4','G' => '5','EG' => '6','ECH' => '7'];
        $po = DB::table('mr_purchase_order as po')
            ->join('mr_country as c','po.po_delivery_country','c.cnt_id')
            ->where([['po.mr_order_entry_order_id',$order_id],['po.clr_id',$clr_id]])
            ->select('po.po_id',
            DB::raw("(CASE WHEN po.po_type = 'regular' THEN po.po_no ELSE CONCAT(po.po_no,' ','(PPK)') END) as po_no"),
            'po.po_qty',DB::raw("DATE_SUB(po.po_ex_fty, INTERVAL 7 DAY) as delivery_dt"),'c.cnt_name','po.po_type')
            ->orderByRaw("DATE_SUB(po.po_ex_fty, INTERVAL 7 DAY) ASC")
            ->get();
        $pr_cutting_size =  DB::table('mbm_production.pr_cutting_size as pcs')
        ->join('mr_country as c','pcs.country_id','c.cnt_id')
        ->selectRaw("c.cnt_name,pcs.ref_size,pcs.digit_size,pcs.text_size")
        ->whereIn('c.cnt_name',collect($po)->pluck('cnt_name')->unique()->all())
        ->get();

        $po_size_list = DB::table('mr_po_size_qty as psq')
        ->join('mr_product_size as ps','psq.mr_product_size_id','ps.id')
        ->whereIn('psq.po_id',collect($po)->pluck('po_id')->all())
        ->selectRaw("psq.po_id,SUM(psq.qty) as qty,ps.id as size_id,REPLACE(ps.mr_product_pallete_name,'/P','') as size_no,null as inseam")
        ->groupBy('psq.po_id','ps.mr_product_pallete_name')
        ->get();

        $size_alphabet_count = collect($po_size_list)->whereIn('size_no',array_keys($size_sorting))->count();
        $size_numeric_count = collect($po_size_list)->whereNotIn('size_sorting',array_keys($size_sorting))->count();
        $po_id_wise = collect($po)->keyBy('po_id');
        $pr_cutting_size = !$pr_cutting_size->isEmpty() ? collect($pr_cutting_size)->groupBy(['cnt_name','ref_size']) : [];

        if($size_alphabet_count >= $size_numeric_count)
        {
            $po_size_list = collect($po_size_list)->map(function($q) use ($po_id_wise,$pr_cutting_size,$size_sorting){
                $country = $po_id_wise[$q->po_id]->cnt_name;
                $q->actual_size = $q->size_no;
                $q->size_no = isset($pr_cutting_size[$country][$q->size_no][0]) ? $pr_cutting_size[$country][$q->size_no][0]->text_size : $q->size_no;
                $q->sorting_no = isset($size_sorting[$q->size_no]) ? $size_sorting[$q->size_no] : 9;
                return $q;
            })->sortBy('sorting_no');
        }else{
            $po_size_list = collect($po_size_list)->map(function($q) use ($po_id_wise,$pr_cutting_size,$size_sorting){
                $country = $po_id_wise[$q->po_id]->cnt_name;
                $q->actual_size = $q->size_no;
                $q->size_no = isset($pr_cutting_size[$country][$q->size_no][0]) ? $pr_cutting_size[$country][$q->size_no][0]->digit_size : $q->size_no;
                $size = preg_split("/(\/| \?|=|X|x|-)/", $q->size_no)[0];
                if(preg_match('/^\d+\s\d+$/', $q->size_no))
                {
                    $check_size = explode(" ",$q->size_no);
                    $size = $check_size[0];
                }else{
                    $check_size = preg_split("/(\/| \?|=|X|x|-)/", $q->size_no);
                }
                $check_size_integer = end($check_size);
                if (count($check_size) > 1 && is_numeric($check_size_integer)) {
                    $q->size_no = $size;
                    $q->inseam =  $check_size_integer;
                }
                return $q;
            })->sortBy('size_no');
        }


        // $po_size_qty = collect(DB::table('mr_po_size_qty as psq')
        // ->join('mr_product_size as ps','psq.mr_product_size_id','ps.id')
        // ->whereIn('psq.po_id',collect($po)->pluck('po_id')->all())
        // ->select('psq.po_id',DB::raw("SUM(psq.qty) as qty"),'ps.id as size_id','ps.mr_product_pallete_name as size_no',DB::raw("null as inseam"),
        // DB::raw("(CASE WHEN ps.mr_product_pallete_name = 'XS' THEN '0'
        //     WHEN ps.mr_product_pallete_name = 'S' THEN '1'
        //     WHEN ps.mr_product_pallete_name = 'M' THEN '2'
        //     WHEN ps.mr_product_pallete_name = 'L' THEN '3'
        //     WHEN ps.mr_product_pallete_name = 'XL' THEN '4'
        //     WHEN ps.mr_product_pallete_name = 'XXL' THEN '5'
        //     WHEN ps.mr_product_pallete_name = 'XXXL' THEN '6'
        //     WHEN ps.mr_product_pallete_name = 'CH' THEN '1'
        //     WHEN ps.mr_product_pallete_name = 'M' THEN '2'
        //     WHEN ps.mr_product_pallete_name = 'G' THEN '3'
        //     WHEN ps.mr_product_pallete_name = 'EG' THEN '4'
        //     WHEN ps.mr_product_pallete_name = 'ECH' THEN '5'
        //     ELSE '7' END) AS size_sorting
        //     "))
        // ->groupBy('psq.po_id','ps.mr_product_pallete_name')
        // ->get())->map(function($q){
        //     $q->actual_size = $q->size_no;
        //     $size = preg_split("/(\/| \?|=|X|x|-)/", $q->size_no)[0];
        //     if(preg_match('/^\d+\s\d+$/', $q->size_no))
        //     {
        //         $check_size = explode(" ",$q->size_no);
        //         $size = $check_size[0];
        //     }else{
        //         $check_size = preg_split("/(\/| \?|=|X|x|-)/", $q->size_no);
        //     }
        //     $check_size_integer = end($check_size);
        //     if (count($check_size) > 1 && is_numeric($check_size_integer)) {
        //         $q->size_no = $size;
        //         $q->inseam =  $check_size_integer;
        //     }
        //     return $q;
        // });
        // dd($po_size_qty);
        // $size_sorting = collect($po_size_qty)->where('size_sorting',7)->count();
        // if($size_sorting > 0)
        // {
        //     $po_size_qty = $po_size_qty->sortBy('size_no');
        // }else{
        //     $po_size_qty = $po_size_qty->sortBy('size_sorting');
        // }


        $inseam = collect($po_size_list)->whereNotNull('inseam')->groupBy('inseam')->map(function($q,$inseam){
            $sizes = collect($q)->pluck('size_no')->unique()->all();
            return (Object)[
                'group_no' => $inseam,
                'sizes' => $sizes,
                'colspan'  => count($sizes)
            ];
        })->sortBy('group_no');

        $po_size = [];

        if(count($inseam) > 0)
        {
            $allSizes = $inseam->flatMap(function ($group) {
                static $sizeIdCounter = 0;
                $groupNo = $group->group_no;
                $sizes = $group->sizes;
                // Add group number to each size
                return collect($sizes)->map(function ($size,$size_index) use ($groupNo,&$sizeIdCounter) {
                    $sizeIdCounter++;
                    return (Object)[
                        'inseam' => $groupNo,
                        'size_index' => $sizeIdCounter,
                        'size_no'=> $size,
                        'size_order_qty'=>'',
                        'size_exc_cut_qty'=>'',
                        'size_plan_cut_qty'=>'',
                        'size_balance_qty'=>'',
                        'size_actual_cut_qty'=>'',
                        'size_cut_prctg'=>''
                    ];
                });
            })->values()->all();

            foreach ($po as $key => $value) {
                $po_size[$value->po_id] = (Object)[
                    'po_id'=> $value->po_id,
                    'po_no'=> $value->po_no,
                    'delivery_dt'=> date('d-M-y',strtotime($value->delivery_dt)),
                    'country'=> $value->cnt_name,
                    'total_qty'=> (int) $value->po_qty,
                    'total_extra_qty'=> (int) $value->po_qty,
                    'sizes' => collect($allSizes)->map(function($q) use ($po_size_list,$value){
                        $po_size = collect($po_size_list)->where('po_id',$value->po_id)->where('size_no',$q->size_no)->where('inseam',$q->inseam);
                        return (Object)[
                            'size_index'=>$q->size_index,
                            'size_id'=>$po_size->count() > 0 ? $po_size->first()->size_id : '',
                            'size_no'=>$q->size_no,
                            'size_qty'=> $po_size->count() > 0 ? $po_size->first()->qty : 0,
                            'size_extra_qty'=> $po_size->count() > 0 ? $po_size->first()->qty : 0,
                            'inseam'=> $q->inseam,
                            'actual_size'=> $po_size->count() > 0 ? $po_size->first()->actual_size : 0,
                        ];
                    })->values()->all()
                ];
            }
        }else{
            static $sizeIdCounter = 0;
            $allSizes = collect($po_size_list)->pluck('size_no')->unique()->map(function($size) use(&$sizeIdCounter){
                $sizeIdCounter++;
                return (Object)[
                    'inseam' => '',
                    'size_index' => $sizeIdCounter,
                    'size_no'=>$size,
                    'size_order_qty'=>'',
                    'size_exc_cut_qty'=>'',
                    'size_plan_cut_qty'=>'',
                    'size_balance_qty'=>'',
                    'size_actual_cut_qty'=>'',
                    'size_cut_prctg'=>''
                ];
            })->values()->all();

            foreach ($po as $key => $value) {
                $po_size[$value->po_id] = (Object)[
                    'po_id'=> $value->po_id,
                    'po_no'=> $value->po_no,
                    'delivery_dt'=> date('d-M-y',strtotime($value->delivery_dt)),
                    'country'=> $value->cnt_name,
                    'total_qty'=> (int) $value->po_qty,
                    'total_extra_qty'=> (int) $value->po_qty,
                    'sizes' => collect($allSizes)->map(function($q) use ($po_size_list,$value){
                        $po_size = collect($po_size_list)->where('po_id',$value->po_id)->where('size_no',$q->size_no);
                        return (Object)[
                            'size_index'=>$q->size_index,
                            'size_id'=>  $po_size->count() > 0 ? $po_size->first()->size_id : '',
                            'size_no'=>  $q->size_no,
                            'size_qty'=> $po_size->count() > 0 ? $po_size->first()->qty : 0,
                            'size_extra_qty'=> $po_size->count() > 0 ? $po_size->first()->qty : 0,
                            'inseam'=> $q->inseam,
                            'actual_size'=> $po_size->count() > 0 ? $po_size->first()->actual_size : '',
                        ];
                    })->values()->all()
                ];

            }
        }


        // Flatten the sizes arrays and group by size_id, then sum the size_qty
        // $summedSizes = collect($po_size)
        // ->flatMap(function ($purchaseOrder) {
        //     return $purchaseOrder->sizes;
        // })
        // ->groupBy('size_id')
        // ->map(function ($sizes) {
        //     return $sizes->sum('size_qty');
        // });

        // dd($allSizes,$inseam,$po_size);

        $data['inseams'] = $inseam;
        $data['sizes'] = collect($allSizes)->values();
        $data['po_sizes'] = collect($po_size)->values()->all();

        return response()->json($data);
    }

    public function fabric_supplier(int $b_id,int $order_id)
    {
        if($b_id == 49)
        {
            $bom_costing = DB::table('mr_order_bom_costing_booking as bom')
            ->join('mr_supplier as s','bom.mr_supplier_sup_id','s.sup_id')
            ->select('s.sup_name')
            ->where([['mr_material_category_mcat_id',1],['order_id',$order_id]])
            ->orderBy('id','asc')
            ->first();
        }else{
            $bom_costing = DB::table('mr_order_bom_costing_booking as bom')
            ->join('mr_supplier as s','bom.mr_supplier_sup_id','s.sup_id')
            ->select('s.sup_name')
            ->where([['mr_material_category_mcat_id',1],['mr_cat_item_id',23],['order_id',$order_id]])
            ->first();
        }
        $sup_name = $bom_costing ? $bom_costing->sup_name : '';
        return response()->json($sup_name);
    }

    public function shades(Request $request)
    {
        $po_ids = DB::table('mr_purchase_order')->where([['mr_order_entry_order_id',$request->order_id],['clr_id',$request->clr_id]])->pluck('po_id')->toArray();
        $po_shades = DB::table('mbm_production.pr_shade_shrinkage')
        ->selectRaw("shade,SUM(total_yds) as total_yds,SUM(total_roll) as total_roll")
        ->whereIn('po_id',$po_ids)
        ->where('clr_id',$request->clr_id)
        ->groupBy('shade')
        ->get();
        return response()->json($po_shades);
    }
    public function shrinkages(Request $request)
    {
        $po_ids = DB::table('mr_purchase_order')->where([['mr_order_entry_order_id',$request->order_id],['clr_id',$request->clr_id]])->pluck('po_id')->toArray();
        $po_shrinkage = DB::table('mbm_production.pr_shade_shrinkage')
        ->selectRaw("shrinkage,SUM(total_yds) as total_yds,SUM(total_roll) as total_roll")
        ->whereIn('po_id',$po_ids)
        ->where('clr_id',$request->clr_id)
        ->groupBy('shrinkage')
        ->get();
        return response()->json($po_shrinkage);
    }

    public function marker_statement(int $id)
    {
        $marker_statements = DB::table('mbm_production.cut_plan_marker_statement as ms')
        ->join('mbm_production.cut_plan_marker as m','ms.cp_marker_id','m.id')
        ->selectRaw("ms.*,m.total_plies")
        ->where('ms.cpm_id',$id)
        ->orderBy('ms.id')
        ->get()->groupBy('cp_marker_id');
        $data = collect([]);
        if(count($marker_statements) > 0){
            $data = [
                'cpm_id' => $id,
                'cuts'  => collect($marker_statements)->map(function($q){
                    return [
                        'cp_marker_id'=> (int) $q[0]->cp_marker_id,
                        'total_plies' => (int) $q[0]->total_plies,
                        'used_plies'  => collect($q)->sum('st_total_plies'),
                        'lock_status' => collect($q)->where('lock_status',1)->count() > 0 ? 1 : 0,
                        'markers'=> collect($q)->map(function($m){
                            return [
                                'id'=>$m->id,
                                'st_marker_no' => $m->st_marker_no,
                                'st_total_plies' => (int) $m->st_total_plies,
                                'lock_status' => (int) $m->lock_status,
                                'shrinkage' => $m->shrinkage,
                                'shades' => json_decode($m->shades)
                            ];
                        })->values()->all()
                    ];
                })->values()->all()
            ];
        }else{
            $data = [
                'cpm_id' => $id,
                'cuts'  => []
            ];
        }

        return response()->json($data);
    }

    public function marker_statement_store(Request $request)
    {
        $data['status'] = 'error';
        DB::beginTransaction();
        try {
            $new_ids = [];
            $counter = 0;
            // dd($request->all());
            foreach ($request->cuts as $cut) {
                foreach ($cut['markers'] as $marker) {
                    if($marker['lock_status'] != 1)
                    {
                        $markerData = [
                            'cpm_id' => $request->cpm_id,
                            'cp_marker_id' => $cut['cp_marker_id'],
                            'st_marker_no' => $marker['st_marker_no'],
                            'shrinkage' => $marker['shrinkage'],
                            'shades' => json_encode($marker['shades']),
                            'st_total_plies' => $marker['st_total_plies'],
                            'st_date' => date('Y-m-d'),
                        ];

                        if(isset($marker['id']))
                        {
                            $result = CutPlanMarkerStatement::findOrFail($marker['id'])->update(collect($markerData)->merge(['updated_by' => auth()->user()->id])->all());
                            if($result){
                                $counter++;
                            }
                            $new_ids[] = $marker['id'];
                        }else{
                            $result = CutPlanMarkerStatement::create(collect($markerData)->merge(['created_by' => auth()->user()->id])->all());
                            if($result){
                                $new_ids[] = $result->id;
                                $counter++;
                            }
                        }
                    }
                }
            }

            if(count($new_ids) > 0)
            {
                CutPlanMarkerStatement::whereNotIn('id',$new_ids)->where('lock_status','<>',1)->delete();
            }
            if($counter > 0)
            {
                $data['status'] = 'success';
                $data['message'] = 'Saved successfully';
            }else{
                $data['message'] = 'Failed to save';
            }
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    public function markerStatement(int $id,Request $request)
    {
        $master_data = DB::table('mbm_production.cut_plan_master as cpm')
            ->leftJoin('mr_style as ms','cpm.stl_id','ms.stl_id')
            ->leftJoin('mr_season as mse','ms.mr_season_se_id','mse.se_id')
            ->leftJoin('mr_order_entry as moe','cpm.order_id','moe.order_id')
            ->leftJoin('hr_unit as u','moe.unit_id','u.hr_unit_id')
            ->leftJoin('mr_buyer as mb','moe.mr_buyer_b_id','mb.b_id')
            ->leftJoin('mr_material_color as mmc','cpm.clr_id','mmc.clr_id')
            ->selectRaw("cpm.*,ms.stl_no,
            moe.order_code,moe.order_qty,mmc.clr_name,mb.b_name,mse.se_name,u.hr_unit_name")
            ->where('id',$id)
            ->first();
        $makerStatement = DB::table('mbm_production.cut_plan_marker_statement')
            // ->exclude(['created_by', 'updated_by', 'created_at', 'updated_at'])
            ->where('cpm_id', $id)
            ->get();
        $makerCut = collect($makerStatement)->groupBy('cp_marker_id', true);
        // dd($makerCut);
        // dd($master_data);
        $sizes = collect(DB::table('mbm_production.cut_plan_size')->where('cpm_id',$id)->select(
            "id","cpm_id", "inseam","size_index","size_no","size_order_qty","size_exc_cut_qty",
            "size_plan_cut_qty","size_balance_qty","size_actual_cut_qty","size_cut_prctg"
        )->orderBy('id','asc')->get())->values()->all();

        $inseam = collect($sizes)->whereNotNull('inseam')->groupBy('inseam')->map(function($q,$inseam){
            $sizes = collect($q)->pluck('size_no')->unique()->all();
            return (Object)[
                'group_no' => $inseam,
                'sizes' => $sizes,
                'colspan'  => count($sizes)
            ];
        })->sortBy('group_no');
        $po_sizes = DB::table('mbm_production.cut_plan_po_size')->where('cpm_id',$id)->orderBy('id','asc')->get();
        $po = collect(DB::table('mr_purchase_order as po')
            ->join('mr_country as c','po.po_delivery_country','c.cnt_id')
            ->whereIn('po.po_id',collect($po_sizes)->pluck('po_id')->unique()->all())
            ->select('po.po_id', DB::raw("(CASE WHEN po.po_type = 'regular' THEN po.po_no ELSE CONCAT(po.po_no,' ','(PPK)') END) as po_no"),
            'po.po_qty as total_qty',DB::raw("DATE_SUB(po.po_ex_fty, INTERVAL 7 DAY) as delivery_dt"),'c.cnt_name as country')
            // ->orderByRaw("DATE_SUB(po.po_ex_fty, INTERVAL 7 DAY) ASC")
            ->get())->map(function($q) use ($po_sizes){
                $po_size = collect($po_sizes)->groupBy('po_id')->all();
                $q->total_extra_qty = collect($po_size)->sum('size_extra_qty');
                $q->sizes = collect($po_size[$q->po_id])->map(function($s,$size_id){
                    return (Object)[
                        'id' => $s->id,
                        'size_index'=>$s->size_index,
                        'size_id'=>$s->size_id,
                        'size_no'=>$s->size_no,
                        'size_qty'=> $s->size_qty,
                        'size_extra_qty'=> $s->size_extra_qty,
                        'inseam'=> $s->inseam,
                    ];
                })->values()->all();
                return $q;
            })->values()->all();

        $markers = collect(CutPlanMarker::with('sizes')->where('cpm_id',$id)->orderBy('id','asc')->get())->map(function($q){
            return (Object)[
                "id" => $q->id,
                "cpm_id" => $q->cpm_id,
                "marker_no" => $q->marker_no,
                "cut_no" => $q->cut_no,
                "total_cut_qty" => $q->total_cut_qty,
                "total_plies" => $q->total_plies,
                "total_item_qty" => $q->total_item_qty,
                "marker_cw" => $q-> marker_cw,
                "yds" => $q->yds,
                "inches" => $q->inches,
                "net_yds" => $q->net_yds,
                "net_yds_extra" => $q->net_yds_extra,
                "m_eff" => $q->m_eff,
                "pattern" => $q->pattern,
                "sg" => $q->sg,
                "cut_date" => $q->cut_date,
                "shade" => $q->shade,
                "remarks" => $q->remarks,
                "sizes" => collect($q->sizes)->map(function($s){
                    return (Object)[
                        "id" => $s->id,
                        "cpm_id" => $s->cpm_id,
                        "cp_marker_id" => $s->cp_marker_id,
                        "size_id" => $s->size_id,
                        "size_no" => $s->size_no,
                        "cut_qty" => $s->cut_qty,
                    ];
                })->all()
            ];
        });

        $data['master'] = $master_data;
        $data['inseams'] = $inseam;
        $data['sizes'] = $sizes;
        $data['po_sizes'] = $po;
        $data['markers'] = $markers;
        if($request->has('excel') && $request->excel == 'download')
        {
            if($master_data->b_id == 49)
            {
                $bom_costing = DB::table('mr_order_bom_costing_booking as bom')
                ->join('mr_supplier as s','bom.mr_supplier_sup_id','s.sup_id')
                ->select('s.sup_name')
                ->where([['mr_material_category_mcat_id',1],['order_id',$master_data->order_id]])
                ->orderBy('id','asc')
                ->first();
            }else{
                $bom_costing = DB::table('mr_order_bom_costing_booking as bom')
                ->join('mr_supplier as s','bom.mr_supplier_sup_id','s.sup_id')
                ->select('s.sup_name')
                ->where([['mr_material_category_mcat_id',1],['mr_cat_item_id',23],['order_id',$master_data->order_id]])
                ->first();
            }
            $data['master']->sup_name = $bom_costing ? $bom_costing->sup_name : '';
            $file_name = str_replace('','_',$master_data->order_code).'_'.str_replace('','_',$master_data->clr_name).'_Cut_Plan.xlsx';
            return Excel::download(new CutPlanReportExcel($data),$file_name);

        }
    }
}
