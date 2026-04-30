<?php
namespace App\Http\Controllers\ProductionTracking;

use App\Exports\DailyProduction\CutPlanReportExcel;
use App\Http\Controllers\Controller;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;
use App\Models\Merch\OrderColorConsumption;
use App\Models\Merch\PurchaseOrder;
use App\Models\ProductionTracking\BundleCutMaster;
use App\Models\ProductionTracking\BundleCutShade;
use App\Models\ProductionTracking\BundleCutSize;
use App\Models\ProductionTracking\BundleCutSizeShade;
use App\Models\ProductionTracking\BundleCutSlip;
use App\Models\ProductionTracking\CutPlanMarker;
use App\Models\ProductionTracking\CutPlanMarkerSize;
use App\Models\ProductionTracking\CutPlanMarkerStatement;
use App\Models\ProductionTracking\CutPlanMarkerStatementSize;
use App\Models\ProductionTracking\CutPlanMaster;
use App\Models\ProductionTracking\CutPlanOrderColorAchieveConumption;
use App\Models\ProductionTracking\CutPlanPoSize;
use App\Models\ProductionTracking\CutPlanSize;
use App\Models\ProductionTracking\Laysheet;
use App\Models\ProductionTracking\LaysheetRoll;
use App\Models\StoreInventory\StStocks;
use App\Packages\QueryExtra\QueryExtra;
use App\Services\ProductionTracking\CutPlanService;
use Excel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CutPlanController extends Controller
{
    public $cutPlanService;
    public function __construct(CutPlanService $cutPlanService)
    {
        ini_set('zlib.output_compression', 1);
        ini_set('max_execution_time', 2000);
        $this->cutPlanService = $cutPlanService;
    }

    public function index(){
        $data['achive_consumption'] = auth()->user()->canany(['Achieve Consumption']);
        $data['buyers'] = DB::table('mr_buyer')->selectRaw("b_id,CONCAT(b_name,' (',b_shortname,')') as b_name")->get();
        $data['tables'] = DB::table('mbm_production.cut_plan_tables')->select('id','type','width','unit_id')->get()->groupBy('unit_id');
        $data['percentages'] = collect(DB::table('mbm_production.cut_plan_percentage')->get())->groupBy('percentage')->all();
        $data['units'] = DB::table('hr_unit')->select('hr_unit_id','hr_unit_name','hr_unit_short_name')->whereIn('hr_unit_id', auth()->user()->unit_permissions())->get();
        $data['user_unit_id'] = auth()->user()->employee->as_unit_id;
        $data['current_date'] = date('Y-m-d');
        $data['cutting_po_lock_status'] = auth()->user()->canany(['Cutting PO Lock/UnLock']);
        return view('production.cut-plan.index',compact('data'));
    }

    public function dataTable(Request $request)
    {
        $query = DB::table('mbm_production.cut_plan_master as cpm')
        ->leftJoin('mr_style as ms','cpm.stl_id','ms.stl_id')
        ->leftJoin('mr_season as mse','ms.mr_season_se_id','mse.se_id')
        ->leftJoin('mr_order_entry as moe','cpm.order_id','moe.order_id')
        ->leftJoin('hr_unit as u','cpm.unit_id','u.hr_unit_id')
        ->leftJoin('mr_buyer as mb','cpm.b_id','mb.b_id')
        ->leftJoin('mr_material_color as mmc','cpm.clr_id','mmc.clr_id')
        ->selectRaw("cpm.*,ms.stl_no,moe.order_code,moe.order_qty,mmc.clr_name,DATE_FORMAT(cpm.created_at,'%d-%b-%Y') as created_at,
        mb.b_shortname as b_name,mse.se_name,u.hr_unit_name, CONCAT(mmc.clr_name, ' | ', mmc.clr_addt_name) as clr_code_name")
        ->whereIn('cpm.unit_id', auth()->user()->unit_permissions())
        ->when($request->filled('search'), function ($q) use ($request) {
            $q->where(function ($o) use ($request) {
                $o->where('ms.stl_no', 'like', "%{$request->search}%")
                ->orWhere('cpm.id', 'like', "%".str_replace(['cp-', 'CP-'], '', $request->search)."%")
                ->orWhere('cpm.code', 'like', "%{$request->search}%")
                ->orWhere('moe.order_code', 'like', "%{$request->search}%")
                ->orWhere('mmc.clr_name', 'like', "%{$request->search}%")
                ->orWhere('mb.b_name', 'like', "%{$request->search}%")
                ->orWhere('mse.se_name', 'like', "%{$request->search}%")
                ->orWhere('cpm.order_data', 'like', "%{$request->search}%")
                ->orWhere('cpm.clr_data', 'like', "%{$request->search}%");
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
                // delete remove marker
                if(isset($request->remove_marker) && count($request->remove_marker) > 0){
                    // delete marker size
                    CutPlanMarkerStatementSize::whereIn('cp_marker_id', $request->remove_marker)->delete();
                    // delete marker
                    CutPlanMarker::whereIn('id', $request->remove_marker)->delete();
                }
                unset($request->remove_marker);
                $order_ids = collect($request->po_sizes)->pluck('order_id')->unique()->filter()->toArray();
                $clr_ids = collect($request->po_sizes)->pluck('clr_id')->unique()->filter()->toArray();

                $orders = DB::table('mr_order_entry')->whereIn('order_id',$order_ids)->select('order_id','order_code','order_qty','mr_style_stl_id as stl_id')->get()->toArray();
                $colors = DB::table('mr_material_color')->whereIn('clr_id',$clr_ids)->select('clr_id','clr_name','clr_addt_name')->get()->toArray();
                if(count($orders) == 0)
                {
                    $orders = DB::table('mr_order_entry')->whereIn('order_id',$request->order_id)->select('order_id','order_code','order_qty','mr_style_stl_id as stl_id')->get()->toArray();
                }
                if(count($colors) == 0)
                {
                    $colors = DB::table('mr_material_color')->whereIn('clr_id',$request->clr_id)->select('clr_id','clr_name','clr_addt_name')->get()->toArray();
                }
                // $orders = DB::table('mr_order_entry')->whereIn('order_id',$request->order_id)->select('order_id','order_code','order_qty','mr_style_stl_id as stl_id')->get()->toArray();
                // $colors = DB::table('mr_material_color')->whereIn('clr_id',$request->clr_id)->select('clr_id','clr_name','clr_addt_name')->get()->toArray();

                $master_collection =  collect($request->all())
                ->except(['id','order_id','clr_id','code','inseams', 'po_lists', 'sizes_group_index','po_sizes','order_data','sizes','markers','order_qty','se_name','sup_name','created_by','updated_by','created_at','updated_at','stl_no','order_code','order_qty','clr_name', 'clr_code_name','b_name','hr_unit_name','unit_id','remaining_plies','order_data','clr_data', 'max_bundle_size','size_category','size_colspan', 'remove_marker'])
                ->merge([
                    'order_data' => $request->b_id == 186 ? json_decode($request->order_data) : $orders,
                    'clr_data' => $colors,
                    'updated_by' => auth()->user()->id]
                )->all();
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
                    $serial = 1;
                    foreach ($request->po_sizes as $po) {
                        foreach ($po['sizes'] as $size) {
                            CutPlanPoSize::find($size['id'])->update(['size_extra_qty' => $size['size_extra_qty'], 'serial'=> $serial]);
                        }
                        $serial++;
                    }
                }
                //Update Or Insert Cut Plan Marker and Marker Size Data
                if(count($request->markers) > 0)
                {
                    foreach ($request->markers as $marker) {

                        if(isset($marker['id']) && !empty($marker['id']))
                        {

                            foreach ($marker['sizes'] as $value) {
                                CutPlanMarkerSize::find($value['id'])->update(['cut_qty'=>$value['cut_qty']]);
                            }
                            if(count($marker['statements']))
                            {
                                foreach ($marker['statements'] as $value) {
                                    unset($value['sizes']);
                                    CutPlanMarkerStatement::find($value['id'])->update(collect($value)->except([
                                        "id","cpm_id","cp_marker_id",
                                        "st_marker_no","st_total_plies","shades"
                                    ])->all());
                                }
                                $totalUesd = collect($marker['statements'])->sum('st_total_plies')??0;
                                $marker['used_plies'] = $totalUesd;
                            }
                            CutPlanMarker::find($marker['id'])->update(collect($marker)->except(["id","cpm_id","marker_no", "sizes","remaining_plies","statements", 'old_plies'])->all());

                        }else{
                            $masterId = $master_data->id;
                            $marker_data = CutPlanMarker::create(collect($marker)->except(["sizes","remaining_plies","statements"])->merge(['cpm_id' => $masterId])->all());
                            $marker_id = $marker_data->id;
                            $sizes = collect($marker['sizes'])->map(function($item) use ($masterId,$dateTime,$marker_id) {
                                return array_merge($item, ['cpm_id' => $masterId,'cp_marker_id'=>$marker_id,'created_at'=>$dateTime]);
                            })->values()->all();
                            CutPlanMarkerSize::insert($sizes);
                        }
                    }
                }

            }else{
                unset($request->remove_marker);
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
                $order_ids = collect($request->po_sizes)->pluck('order_id')->unique()->filter()->toArray();
                $clr_ids = collect($request->po_sizes)->pluck('clr_id')->unique()->filter()->toArray();

                $orders = DB::table('mr_order_entry')->whereIn('order_id',$order_ids)->select('order_id','order_code','order_qty','mr_style_stl_id as stl_id')->get()->toArray();
                $colors = DB::table('mr_material_color')->whereIn('clr_id',$clr_ids)->select('clr_id','clr_name','clr_addt_name')->get()->toArray();
                // $orders = DB::table('mr_order_entry')->whereIn('order_id',$request->order_id)->select('order_id','order_code','order_qty','mr_style_stl_id as stl_id')->get()->toArray();
                // $colors = DB::table('mr_material_color')->whereIn('clr_id',$request->clr_id)->select('clr_id','clr_name','clr_addt_name')->get()->toArray();

                $master_data = CutPlanMaster::create(
                    collect($request->all())
                    ->except(['id','order_id','clr_id','inseams', 'po_lists', 'sizes_group_index','po_sizes','sizes','order_data','markers','order_qty','se_name','sup_name','size_category','size_colspan', 'remove_marker'])->merge([
                    'code' => $code,
                    'order_data' => $request->b_id == 186 ? json_decode($request->order_data) : $orders,
                    'clr_data' => $colors,
                    'unit_id' => $request->unit_id,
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
                    $serial = 1;
                    foreach ($request->po_sizes as $po) {
                        $po_id = $po['po_id'];
                        $order_id = $po['order_id'];
                        $clr_id = $po['clr_id'];
                        $sizes = collect($po['sizes'])->map(function($item) use ($masterId,$dateTime,$po_id,$order_id,$clr_id, $serial) {
                            if(isset($item['size_po_key'])){
                                unset($item['size_po_key']);
                            }
                            return array_merge($item, ['cpm_id' => $masterId,'po_id'=>$po_id,'order_id'=>$order_id,'clr_id'=>$clr_id,'created_at'=>$dateTime, 'serial'=>$serial]);
                        })->values()->all();
                        CutPlanPoSize::insert($sizes);
                        $serial++;
                    }
                }

                //Insert Cut Plan Marker and Marker Size Data
                if(count($request->markers) > 0)
                {
                    foreach ($request->markers as $marker) {
                        $marker['used_plies'] = 0;
                        $marker_data = CutPlanMarker::create(collect($marker)->except(['sizes','statements'])->merge(['cpm_id' => $masterId])->all());
                        $marker_id = $marker_data->id;
                        $sizes = collect($marker['sizes'])->map(function($item) use ($masterId,$dateTime,$marker_id) {
                            return array_merge($item, ['cpm_id' => $masterId,'cp_marker_id'=>$marker_id,'created_at'=>$dateTime]);
                        })->values()->all();
                        CutPlanMarkerSize::insert($sizes);
                    }
                }
            }
            // po lock update
            $poListIds = collect($request->po_sizes)->pluck('po_id')->unique()->values();
            if(count($poListIds) > 0) {
                PurchaseOrder::whereIn('po_id', $poListIds)->update(['cutting_status' => 1]); // po lock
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
        ->leftJoin('hr_unit as u','cpm.unit_id','u.hr_unit_id')
        ->leftJoin('mr_buyer as mb','moe.mr_buyer_b_id','mb.b_id')
        ->leftJoin('mr_material_color as mmc','cpm.clr_id','mmc.clr_id')
        ->selectRaw("cpm.*,ms.stl_no,
        moe.order_code,moe.order_qty,mmc.clr_name,mb.b_name,mse.se_name,u.hr_unit_name,moe.unit_id, CONCAT(mmc.clr_name, ' | ', mmc.clr_addt_name) as clr_code_name")
        ->where('id',$id)
        ->first();
        $orderData = collect($master_data->order_data)->isNotEmpty() ? collect(json_decode($master_data->order_data)) : collect([]);
        $orderData = $orderData->keyBy('order_id');

        $sizes = collect(DB::table('mbm_production.cut_plan_size')->where('cpm_id',$id)->select(
            "id","cpm_id", "inseam","size_index","size_no","size_order_qty","size_exc_cut_qty",
            "size_plan_cut_qty","size_balance_qty","size_actual_cut_qty","size_cut_prctg", 'ins_group', 'size_category'
        )->orderBy('id','asc')->get())->values()->all();
        $cut_sizes = collect($sizes)->map(function($q){
            $p = (object)[];
            $p->id = $q->id;
            $p->size_index = $q->size_index;
            $p->size_no = $q->size_no.' '.$q->inseam;
            return $p;
        });

        /*
        $inseam = collect($sizes)->whereNotNull('inseam')->groupBy('inseam')->map(function($q,$inseam){
            $sizes = collect($q)->pluck('size_no')->unique()->all();
            return (Object)[
                'group_no' => $inseam,
                'sizes' => $sizes,
                'colspan'  => count($sizes)
            ];
        })->sortBy('group_no');*/
        $sizeCategory = array_values(array_unique(array_column($sizes, 'size_category')));
        $inseam = collect($sizes)->whereNotNull('ins_group')->groupBy('ins_group')->map(function($q,$inseam){
            $sizes = collect($q)->pluck('size_no')->unique()->all();
            $group_no = preg_replace("/[^0-9]/", '', $inseam);
            return (Object)[
                'ins_group' => $inseam,
                'group_no' => $group_no,
                'size_category' => str_replace([$group_no, '-'], '', $inseam),
                'sizes' => $sizes,
                'colspan'  => count($sizes)
            ];
        })->sortBy('ins_group');

        // check bundle generate
        $markerStatementIds = DB::table('mbm_production.cut_plan_marker_statement as ms')
            ->where('ms.cpm_id', $id)
            ->pluck('ms.id');

        $poIds = [];

        if ($markerStatementIds->isNotEmpty()) {
            $getBundle = DB::table('mbm_production.bundle_cut_master as bcm')
                ->leftJoin('mbm_production.bundle_cut_size_shade as bcss', 'bcm.id', '=', 'bcss.bcm_id')
                ->whereIn('bcm.st_marker_id', $markerStatementIds)
                ->select('bcss.bundle_category', 'bcss.po_id', 'bcss.po_info')
                ->get();

            // Use a single iteration for gathering poIds
            $poIds = $getBundle->reduce(function ($poIds, $value) {
                if ($value->bundle_category == 1) {
                    $poIds[] = $value->po_id;
                } else {
                    $poInfos = json_decode($value->po_info, true); // Decode directly to associative array
                    $getPoIds = collect($poInfos)->pluck('po_id')->unique()->toArray();
                    $poIds = array_merge($poIds, $getPoIds);
                }
                return $poIds;
            }, []);

            if (!empty($poIds)) {
                $poIds = array_values(array_unique($poIds));
            }
        }

        $po_sizes = DB::table('mbm_production.cut_plan_po_size as cps')
        ->join('mr_purchase_order as po','cps.po_id','po.po_id')
        ->join('mr_country as c','po.po_delivery_country','c.cnt_id')
        ->select('cps.*', DB::raw("(CASE WHEN po.po_type = 'regular' THEN po.po_no ELSE CONCAT(po.po_no,' ','(PPK)') END) as po_no"), DB::raw('CASE WHEN po.ref_po_no != "" THEN CASE WHEN po.po_type = "ppk" THEN CONCAT(po.ref_po_no, " (PPK)") ELSE po.ref_po_no END ELSE po.ref_po_no END AS ref_po_no'),'po.ref_po_qty',
         DB::raw("COALESCE(cps.order_id,po.mr_order_entry_order_id) as order_id"),
         DB::raw("COALESCE(cps.clr_id,po.clr_id) as clr_id"),
        'po.po_qty as total_qty',DB::raw("DATE_SUB(po.po_ex_fty, INTERVAL 7 DAY) as delivery_dt"),'c.cnt_name as country', 'po.cutting_status')
        ->where('cps.cpm_id',$id)
        ->orderBy('cps.serial','asc')
        ->orderBy('cps.id','asc')
        ->get();
        // dd($po_sizes);
        $excelCategory = 0;
        if($request->has('excel') && $request->excel == 'download' && isset($request->category) && $request->category == 'size'){
            $excelCategory = 1;
            $sizes = collect($sizes)->groupBy('size_no', true)->map(function($sn){
                $s = (object)[];
                $s = $sn->first();
                $s->size_order_qty = collect($sn)->sum('size_order_qty')??0;
                $s->size_exc_cut_qty = collect($sn)->sum('size_exc_cut_qty')??0;
                $s->size_plan_cut_qty = collect($sn)->sum('size_plan_cut_qty')??0;
                return $s;
            });
        }

        $po = collect($po_sizes)->groupBy('po_id')->map(function($q) use ($po_sizes, $excelCategory, $poIds, $orderData){
            $po_data = collect($q)->first();
            $po = (Object)[];
            $po->po_id = $po_data->po_id;
            $po->order_id = $po_data->order_id;
            $po->clr_id = $po_data->clr_id;
            $po->order_code = isset($orderData[$po_data->order_id])?$orderData[$po_data->order_id]->order_code:null;
            $po->serial = $po_data->serial;
            $po->fixed = count($poIds) > 0 && in_array($po->po_id, $poIds)?true:false;
            $po->po_no = $po_data->po_no;
            $po->ref_po_no = $po_data->ref_po_no;
            $po->ref_po_qty = $po_data->ref_po_qty;
            $po->total_qty = $po_data->total_qty;
            $po->delivery_dt = $po_data->delivery_dt;
            $po->country = $po_data->country;
            $po->cutting_status = $po_data->cutting_status;
            $po->total_extra_qty = collect($q)->sum('size_extra_qty');
            if($excelCategory == 1){
                $po->sizes = collect($q)->groupBy('size_no', true)->map(function($sn)use($po_data){
                    $s = (object)[];
                    $s = $sn->first();
                    return (Object)[
                        'id' => $s->id,
                        'size_index'=>$s->size_index,
                        'size_po_key'=>$s->size_index.'-'.$po_data->po_id,
                        'size_id'=>$s->size_id,
                        'size_no'=>$s->size_no,
                        'size_qty'=> collect($sn)->sum('size_qty')??0,
                        'size_extra_qty'=> collect($sn)->sum('size_extra_qty')??0,
                        'actual_size'=> $s->actual_size,
                        'inseam'=> $s->inseam,
                    ];
                })->values()->all();
            }else{
                $po->sizes = collect($q)->map(function($s)use($po_data){
                    return (Object)[
                        'id' => $s->id,
                        'size_index'=>$s->size_index,
                        'size_po_key'=>$s->size_index.'-'.$po_data->po_id,
                        'size_id'=>$s->size_id,
                        'size_no'=>$s->size_no,
                        'size_qty'=> $s->size_qty,
                        'size_extra_qty'=> $s->size_extra_qty,
                        'actual_size'=> $s->actual_size,
                        'inseam'=> $s->inseam,
                    ];
                })->values()->all();
            }

            return $po;
        })->values()->all();

        $markers = collect(CutPlanMarker::with(['sizes','statements'])->where('cpm_id',$id)->orderBy('id','asc')->get())->map(function($q){
            $marker = (Object)[];
            $marker->old_plies = $q->total_plies - (!$q->statements->isEmpty() ? collect($q->statements)->sum('st_total_plies') : 0);
            $marker->cut_index = 1;
            if($marker->old_plies > 0){
                $lastStatement = collect($q->statements)->sortByDesc("id")->first();
                if($lastStatement != null && isset($lastStatement['st_marker_no'])){
                    $marker->cut_index = $this->getIndexNo($lastStatement['st_marker_no']);
                }
            }

            $marker->remaining_plies = $q->total_plies - (!$q->statements->isEmpty() ? collect($q->statements)->sum('st_total_plies') : 0);
            $marker->id =  $q->id;
            $marker->cpm_id =  $q->cpm_id;
            $marker->marker_no =  $q->marker_no;
            $marker->cut_no =  $q->cut_no;
            $marker->total_cut_qty =  $q->total_cut_qty;
            $marker->max_cut_qty =  $q->max_cut_qty;
            $marker->total_plies =  $q->total_plies;
            $marker->size_category =  $q->size_category;
            $marker->total_item_qty =  $q->total_item_qty;
            $marker->marker_cw =  $q->marker_cw;
            $marker->yds =  $q->yds;
            $marker->inches =  $q->inches;
            $marker->net_yds = $q->yds > 0 && $q->inches > 0 ? round(($q->yds + ($q->inches/36)) * $marker->remaining_plies) : 0;
            $marker->net_yds_extra =  $marker->net_yds > 0 ? ($marker->net_yds + round($marker->net_yds * 0.02))  : 0;
            $marker->m_eff =  $q->m_eff;
            $marker->pattern =  $q->pattern;
            $marker->sg =  $q->sg;
            $marker->cut_date =  $q->cut_date;
            $marker->shade =  $q->shade;
            $marker->remarks =  $q->remarks;
            $marker->consumption = $q->consumption ? $q->consumption : ($marker->total_item_qty > 0 && $marker->net_yds > 0 ? number_format($marker->total_item_qty/$marker->net_yds,4,'.','') : 0);
            $marker->sizes =  collect($q->sizes)->map(function($s){
                return (Object)[
                    "id" => $s->id,
                    "cpm_id" => $s->cpm_id,
                    "size_index" => $s->size_index,
                    "cp_marker_id" => $s->cp_marker_id,
                    "size_id" => $s->size_id,
                    "size_no" => $s->size_no,
                    "cut_qty" => $s->cut_qty,
                ];
            })->all();
            $marker->statements = collect($q->statements)->map(function($s) use ($marker){
                $st = (Object)[];
                $st->id = $s->id;
                $st->st_ls = $s->st_ls;
                $st->cpm_id = $s->cpm_id;
                $st->cp_marker_id = $s->cp_marker_id;
                $st->st_marker_no = $marker->cut_no.$s->st_marker_no;
                $st->lock_status = $s->lock_status;
                $st->st_total_plies = $s->st_total_plies;
                $st->st_total_item_qty = $s->st_total_item_qty ? $s->st_total_item_qty : ($marker->total_cut_qty * $s->st_total_plies);
                $st->st_marker_cw = $s->st_marker_cw ?? $marker->marker_cw;
                $st->st_yds = $s->st_yds ?? $marker->yds;
                $st->st_inches = $s->st_inches ?? $marker->inches;
                $st->st_net_yds = $s->st_net_yds ? $s->st_net_yds : ($st->st_yds > 0 && $st->st_inches > 0 ? round(($st->st_yds + ($st->st_inches/36)) * $st->st_total_plies) : 0);
                $st->st_net_yds_extra = $s->st_net_yds_extra ? $s->st_net_yds_extra : ($st->st_net_yds > 0 ? ($st->st_net_yds + round($st->st_net_yds * 0.02))  : 0);
                $st->st_m_eff = $s->st_m_eff ?? $marker->m_eff;
                $st->st_pattern = $s->st_pattern ?? $marker->pattern;
                $st->st_sg = $s->st_sg ?? $marker->sg;
                $st->st_cut_date = $s->st_cut_date ?? $marker->cut_date;
                $st->st_shade = $s->st_shade ?? $marker->shade;
                $st->st_remarks = $s->st_remarks ?? $marker->remarks;
                $st->shades = $s->shades;
                $st->consumption = $s->consumption ? $s->consumption : ($st->st_total_item_qty > 0 && $st->st_net_yds > 0 ? number_format($st->st_total_item_qty/$st->st_net_yds,4,'.','') : 0);
                $st->sizes = $s->sizes ?? [];
                $st->cp_table_id = $s->cp_table_id;
                $st->cp_table_width = $s->cp_table_width;
                $st->st_total_cut_qty = $s->st_total_cut_qty;
                $st->st_max_cut_qty = $s->st_max_cut_qty;
                $st->cad_status = $s->cad_status;
                $st->parimeter = $s->parimeter;
                return $st;
            })->all();
            return $marker;
        });
        /*$statementDetails = array_column($markers->toArray(), 'statements');
        $statementDetails = array_filter($statementDetails);

        $statementDetails = $statementDetails
            ? array_flip(array_column(array_merge(...$statementDetails), 'id'))
            : [];*/
        $statementDetails = [];

        $sizeColspan = [];
        if(count($sizeCategory) > 1){
            $sizeColspan = collect($inseam)->groupBy('size_category', true)->map(function($q){
                return $q->sum('colspan')??1;
            });
        }

        $sizeGroupIndex = collect(array_column($po, 'sizes'))->flatten(1)->filter()->groupBy('size_index', true)->map(function($q){
            $s = (object)[];
            $s->sizes = collect($q)->where('size_qty', '>', 0)->sortBy('size_qty')->keyBy('size_qty');
            $s->t_qty = collect($s->sizes)->sum('size_qty');
            return $s;
        });

        // marker wise max statement
        $markerStatus = collect($markers)->groupBy('id', true)->map(function($q){
            $maxCutPlan = $q->sortByDesc('id')->first();
            if(count($maxCutPlan->statements) > 0){
                $maxStatement = collect($maxCutPlan->statements)->sortByDesc('id')->first();
                if(count($maxStatement->shades) == 0){
                    $lockFlag = 0;
                }elseif(count($maxStatement->shades) == 1 && isset($maxStatement->shades[0]->shade_qty) &&  $maxStatement->shades[0]->shade_qty == 0){
                    $lockFlag = 0;
                }else{
                    $lockFlag = 1;
                }
                if($maxStatement->lock_status > 0){
                    $lockFlag = 1;
                }
                return [
                    $maxStatement->id => $lockFlag
                ];
            }
        })->filter();
        $master_data->multi_ord = count($orderData)??1;
        $data['master'] = $master_data;
        $data['excelCategory'] = $excelCategory;
        $data['inseams'] = $inseam;
        $data['sizes'] = $sizes;
        $data['cut_sizes'] = $cut_sizes;
        $data['po_sizes'] = $po;
        $data['sizes_group_index'] = $sizeGroupIndex;
        $data['markers'] = $markers;
        $data['markerStatus'] = $markerStatus;
        $data['size_category'] = $sizeCategory;
        $data['size_colspan'] = $sizeColspan;
        $data['statements_sl'] = $statementDetails;
        $data['row_move_permission'] = auth()->user()->canany(['Cut Plan Row Movement']);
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

    public function getIndexNo($value='')
    {
        $data = ['', 'A', 'B', 'C', 'D', 'E', 'F', 'G', 'H', 'I', 'J', 'K', 'L', 'M', 'N', 'O', 'P', 'Q', 'R', 'S', 'T', 'U', 'V', 'W', 'X', 'Y', 'Z'];
        // Search for the value in the array
        $index = array_search($value, $data);

        // Check if the value is found in the array, if not, return 1
        return $index !== false ? $index + 1 : 1;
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
        $unit_id = $request->unit_id ?? null;

        if(isset($request->b_id) && !empty($request->b_id)) {
            if($request->b_id == 186) {
                 $query = DB::table('mr_order_entry as o')
                    ->join('mbm_os.os_orders as os',function($join) {
                        $join->on('o.order_id', '=', 'os.mr_order_id')
                            ->where('os.type','LIKE',"C%");
                    })
                    ->join('mr_style as s','o.mr_style_stl_id','s.stl_id')
                    ->where('os.os_order_code','LIKE',"%{$request->search_text}%")
                    ->selectRaw("os.id as os_order_id,o.order_id, os.os_order_code as order_code,
                    os.order_qty as order_qty, o.mr_style_stl_id as stl_id, os.os_unit_id as unit_id, COALESCE(os.style,s.stl_no) as stl_no,COALESCE(s.stl_garment_description,
                    s.stl_description) as stl_description,os.season")
                    ->orderBy('o.order_id', 'asc');

                $orders = $query->get();
            } else {
                $query = DB::table('mr_order_entry as o')
                    ->join('mr_style as s','o.mr_style_stl_id','s.stl_id')
                    ->where('o.order_code','LIKE',"%{$request->search_text}%")
                    ->where('o.mr_buyer_b_id',$request->b_id)
                    ->when($request->has('unit_id') && !empty($request->unit_id), function ($q) use ($unit_id) {
                        $q->where('o.prod_unit', $unit_id);
                    })
                    ->select(DB::raw("null as os_order_id"),'o.order_id', 'o.order_code','order_qty','o.mr_style_stl_id as stl_id','o.unit_id', 's.stl_no',DB::raw("COALESCE(s.stl_garment_description,s.stl_description) as stl_description"))
                    ->orderBy('o.order_id', 'asc');
                $orders = $query->get();
            }
        } else {
            $query = DB::table('mr_order_entry as o')
                ->join('mr_style as s','o.mr_style_stl_id','s.stl_id')
                ->where('o.order_code','LIKE',"%{$request->search_text}%")
                ->when($request->has('unit_id') && !empty($request->unit_id), function ($q) use ($unit_id) {
                    $q->where('o.prod_unit', $unit_id);
                })
                ->select(DB::raw("null as os_order_id"),'o.order_id', 'o.order_code','order_qty','o.mr_style_stl_id as stl_id','o.unit_id', 's.stl_no',DB::raw("COALESCE(s.stl_garment_description,s.stl_description) as stl_description"))
                ->orderBy('o.order_id', 'asc');
            $orders = $query->get();
        }

        return response()->json($orders);
    }
    public function indStyleList(Request $request)
    {
        $buyer_id = isset($request->buyer_id) ? $request->buyer_id : null;
        $styles = DB::table('mr_style as s')
            ->leftJoin('mr_season as ms','s.mr_season_se_id','ms.se_id')
            ->where('s.stl_no','LIKE',"%{$request->search_text}%")
            ->when(!empty($buyer_id),function($q) use ($buyer_id){
                $q->where('s.mr_buyer_b_id',$buyer_id);
            })
            ->selectRaw("s.stl_id, CONCAT_WS(' ',s.stl_no,ms.se_name) as stl_no,s.mr_buyer_b_id as buyer_id")
            ->orderBy('s.stl_id', 'asc')
            ->get();
        return response()->json($styles);
    }
    public function style_order_list(Request $request)
    {
        $unit_id = $request->unit_id ?? null;
        $orders = DB::table('mr_order_entry as o')
            ->join('mr_style as s','o.mr_style_stl_id','s.stl_id')
            ->where('o.mr_style_stl_id',$request->stl_id)
            ->where('o.prod_unit',$unit_id)
            ->select('o.order_id', 'o.order_code','order_qty','o.mr_style_stl_id as stl_id','o.unit_id', 's.stl_no')
            ->orderBy('o.order_id', 'asc')
            ->get();
        return response()->json($orders);
    }

    public function po_color_list(Request $request)
    {
        $order_data = json_decode($request->order_data,true);
        $os_order_id = collect($order_data)->pluck('os_order_id')->filter()->unique()->all();
        $order_id = $request->order_id;
        if(count($os_order_id) > 0){
            $po_color = DB::table('mbm_os.os_order_color as osc')
               ->join('mr_material_color as mmc','osc.clr_id','mmc.clr_id')
                ->whereIn('osc.os_order_id',$os_order_id)
                ->select('mmc.clr_id',DB::raw("CONCAT_WS(' | ',mmc.clr_name,mmc.clr_addt_name) as clr_name"), DB::raw("IFNULL(SUM(osc.clr_qty),0)  as clr_qty"))
                ->orderBy('mmc.clr_name', 'asc')
                ->groupBy('osc.clr_id')
                ->get();
        }else{
            $po_color = DB::table('mr_purchase_order as po')
                ->join('mr_material_color as mmc','po.clr_id','mmc.clr_id')
                ->whereIn('po.mr_order_entry_order_id',$order_id)
                ->select('mmc.clr_id',DB::raw("CONCAT_WS(' | ',mmc.clr_name,mmc.clr_addt_name) as clr_name"), DB::raw("IFNULL(SUM(po.po_qty),0)  as clr_qty"))
                ->orderBy('mmc.clr_name', 'asc')
                ->groupBy('po.clr_id')
                ->get();
        }
        return response()->json($po_color);
    }

    public function po_size_list(Request $request)
    {
        $order_id = $request->order_id;
        $clr_id   = $request->clr_id;
        $buyer_id   = $request->buyer_id;
        $order_data = json_decode($request->order_data,true);
        $os_order_id = collect($order_data)->pluck('os_order_id')->filter()->unique()->all();

        $po_id = isset($request->po_id) ? $request->po_id : [];

        $size_sorting = ['XXXS' => '0','XXS' => '1','XS' => '2','S' => '3','M' => '4','L' => '5','XL' => '6',
        'XXL' => '7','2XL' => '7','XXXL' => '8','3XL' => '8','CH' => '3','M' => '4','G' => '5','EG' => '6','ECH' => '7'];
        if(count($os_order_id) > 0)
        {

            $po = DB::table('mbm_os.os_order_color as osc')
                ->join('mr_purchase_order as po','osc.po_id','po.po_id')
                ->join('mr_country as c','po.po_delivery_country','c.cnt_id')
                ->whereIn('osc.os_order_id',$os_order_id)
                ->whereIn('osc.clr_id',$clr_id)
                ->where('po.po_qty', ">", 0)
                ->when(count($po_id) > 0, function($query) use ($po_id){
                    return $query->whereIn('osc.po_id',$po_id);
                })
                ->select('po.po_id', 'po.cutting_status','po.mr_order_entry_order_id as order_id','po.clr_id',
                DB::raw("(CASE WHEN po.po_type = 'regular' THEN osc.po_no ELSE CONCAT(osc.po_no,' ','(PPK)') END) as po_no"),
                DB::raw('CASE WHEN po.ref_po_no != "" THEN CASE WHEN po.po_type = "ppk" THEN CONCAT(po.ref_po_no, " (PPK)")
                ELSE po.ref_po_no END ELSE po.ref_po_no END AS ref_po_no'),'po.ref_po_qty',
                'osc.clr_qty as po_qty',DB::raw("DATE_SUB(po.po_ex_fty, INTERVAL 7 DAY) as delivery_dt"),'c.cnt_name','po.po_type',
                DB::raw('CONCAT_WS("-", osc.po_no, c.cnt_name) as po_cnt')
                )
                ->orderByRaw("DATE_SUB(po.po_ex_fty, INTERVAL 7 DAY) ASC")
                ->get();
        }else{
            $po = DB::table('mr_purchase_order as po')
                    ->join('mr_country as c','po.po_delivery_country','c.cnt_id')
                    ->whereIn('po.mr_order_entry_order_id',$order_id)
                    ->whereIn('po.clr_id',$clr_id)
                    ->where('po.po_qty', ">", 0)
                    ->whereNotIn('po.po_status', [3])
                    ->when(count($po_id) > 0, function($query) use ($po_id){
                        return $query->whereIn('po.po_id',$po_id);
                    })
                    ->select('po.po_id', 'po.cutting_status','po.mr_order_entry_order_id as order_id','po.clr_id',
                    DB::raw("(CASE WHEN po.po_type = 'regular' THEN po.po_no ELSE CONCAT(po.po_no,' ','(PPK)') END) as po_no"),
                    DB::raw('CASE WHEN po.ref_po_no != "" THEN CASE WHEN po.po_type = "ppk" THEN CONCAT(po.ref_po_no, " (PPK)") ELSE po.ref_po_no END ELSE po.ref_po_no END AS ref_po_no'),'po.ref_po_qty',
                    'po.po_qty',DB::raw("DATE_SUB(po.po_ex_fty, INTERVAL 7 DAY) as delivery_dt"),'c.cnt_name','po.po_type',
                    DB::raw('CONCAT_WS("-", po_no, cnt_name) as po_cnt')
                    )
                    ->orderByRaw("DATE_SUB(po.po_ex_fty, INTERVAL 7 DAY) ASC")
                    ->get();
        }

        $ordWiseGender = DB::table('mr_order_entry as o')
            ->select('gender', 'order_id')
            ->leftJoin('mr_style as s', 'o.mr_style_stl_id', 's.stl_id')
            ->whereIn('o.order_id', $order_id)
            ->pluck('gender', 'order_id');

        $poCntList = collect($po)->sortBy('delivery_dt')->pluck('po_cnt','po_id')->all()??[];

        $pr_cutting_size =  DB::table('mbm_production.pr_cutting_size as pcs')
        ->join('mr_country as c','pcs.country_id','c.cnt_id')
        ->selectRaw("c.cnt_name,pcs.ref_size,pcs.digit_size,pcs.text_size, pcs.gender")
        ->whereIn('c.cnt_name',collect($po)->pluck('cnt_name')->unique()->all())
        ->get();

        $po_size_list = DB::table('mr_po_size_qty as psq')
        ->join('mr_product_size as ps','psq.mr_product_size_id','ps.id')
        ->whereIn('psq.po_id',collect($po)->pluck('po_id')->all())
        ->where('psq.qty', '>', 0)
        ->selectRaw("psq.po_id,SUM(psq.qty) as qty,ps.id as size_id,REPLACE(ps.mr_product_pallete_name,'/P','') as size_no,null as inseam")
        ->groupBy('psq.po_id','ps.mr_product_pallete_name')
        ->get();

        $size_alphabet_count = collect($po_size_list)->whereIn('size_no',array_keys($size_sorting))->count();
        $size_numeric_count = collect($po_size_list)->whereNotIn('size_no',array_keys($size_sorting))->count();
        $po_id_wise = collect($po)->keyBy('po_id');
        $pr_cutting_size = !$pr_cutting_size->isEmpty() ? collect($pr_cutting_size)->groupBy(['cnt_name','ref_size']) : [];

        if(!isset($request->size_category_flag) || $request->size_category_flag === null || $request->size_category_flag === true){
            $sizeCategory = DB::table('mbm_production.size_category')->pluck('category_name', 'size_name');
        }else{
            $sizeCategory = [];
        }

        if($size_alphabet_count >= $size_numeric_count)
        {
            $po_size_list = collect($po_size_list)->map(function($q) use ($po_id_wise,$pr_cutting_size,$size_sorting, $sizeCategory, $ordWiseGender){
                $country = $po_id_wise[$q->po_id]->cnt_name;

                $orderId = $po_id_wise[$q->po_id]->order_id;
                $gender = isset($ordWiseGender[$orderId])?$this->getGender($ordWiseGender[$orderId]):null;
                $q->size_category = $sizeCategory[$q->size_no]??'REG';
                
                if(isset($pr_cutting_size[$country][$q->size_no]))
                {
                    $cnt_size = collect($pr_cutting_size[$country][$q->size_no])->whereNotNull('text_size')->values();
                    // check gender
                    if(collect($cnt_size)->whereNotNull('gender')->count() > 0){
                        $genderSize = collect($cnt_size)->where('gender', $gender)->values();
                        if(count($genderSize) > 0){
                            $cnt_size = $genderSize;
                        }else{
                            $cnt_size = collect($cnt_size)->whereNull('gender')->values();
                        }
                    }
                    $q->size_no = isset($cnt_size[0]) ?$cnt_size[0]->text_size : $q->size_no;
                }else{
                    $q->size_no = $q->size_no;
                }
                $q->actual_size = $q->size_no;
                $q->sorting_no = isset($size_sorting[$q->size_no]) ? $size_sorting[$q->size_no] : 9;
                return $q;
            })->sortBy('sorting_no');
        }else{
            $po_size_list = collect($po_size_list)->map(function($q) use ($po_id_wise,$pr_cutting_size,$size_sorting, $sizeCategory,$buyer_id, $ordWiseGender){
                $old = $q->size_no;
                $country = $po_id_wise[$q->po_id]->cnt_name;

                $orderId = $po_id_wise[$q->po_id]->order_id;
                $gender = isset($ordWiseGender[$orderId])?$this->getGender($ordWiseGender[$orderId]):null;
                $q->size_category = $sizeCategory[$q->size_no]??'REG';
                
                if(isset($pr_cutting_size[$country][$q->size_no]))
                {
                    $cnt_size = collect($pr_cutting_size[$country][$q->size_no])->whereNotNull('digit_size')->values();
                    // check gender
                    if(collect($cnt_size)->whereNotNull('gender')->count() > 0){
                        $genderSize = collect($cnt_size)->where('gender', $gender)->values();
                        if(count($genderSize) > 0){
                            $cnt_size = $genderSize;
                        }else{
                            $cnt_size = collect($cnt_size)->whereNull('gender')->values();
                        }
                    }
                    $q->size_no = isset($cnt_size[0]) ?$cnt_size[0]->digit_size : $q->size_no;
                }else{
                    $q->size_no = $q->size_no;
                }
                $q->actual_size = $q->size_no;
                // $q->size_no = isset($pr_cutting_size[$country][$q->size_no][0]) ? $pr_cutting_size[$country][$q->size_no][0]->digit_size : $q->size_no;
                if(in_array($buyer_id,[51,54]) && strpos($q->size_no, '/') !== false)
                {
                    $size = $q->size_no;
                    $q->ins_group = null;
                    return $q;
                }else{
                    $size = preg_split("/(\/| \?|=|X|x|-)/", $q->size_no)[0];
                }

                // dd(preg_split("/(\/| \?|=|X|x|-)/", $q->size_no, -1, PREG_SPLIT_DELIM_CAPTURE));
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

        $inseamPluck = collect($po_size_list)->pluck('inseam');
        $totalInseamCount = count($inseamPluck)??0;
        $inseamCount = collect($inseamPluck)->filter()->count()??0;
        $nonInseamCount = ($totalInseamCount - $inseamCount)??0;
        // dd($inseamPluck, $inseamCount, $nonInseamCount);
        // $nonInseamCount = collect($po_size_list)->pluck('')
        $sizeCategory = array_values(array_unique(array_column($po_size_list->toArray(), 'size_category')));
        if($inseamCount > $nonInseamCount){
            $inseam = collect($po_size_list)->whereNotNull('ins_group')->groupBy('ins_group')->map(function($q,$inseam){
                $sizes = collect($q)->pluck('size_no')->unique()->all();
                $group_no = preg_replace("/[^0-9]/", '', $inseam);
                return (Object)[
                    'ins_group' => $inseam,
                    'group_no' => $group_no,
                    'size_category' => str_replace([$group_no, '-'], '', $inseam),
                    'sizes' => $sizes,
                    'colspan'  => count($sizes)
                ];
            })->sortBy('ins_group');
        }else{
            $inseam = [];
        }

        $po_size = [];

        if(count($inseam) > 0 && $inseamCount > $nonInseamCount)
        {

            $allSizes = $inseam->flatMap(function ($group) {
                static $sizeIdCounter = 0;
                $groupNo = $group->group_no;
                $sizes = $group->sizes;
                $ins_group = $group->ins_group;
                $size_category = $group->size_category;
                // Add group number to each size
                return collect($sizes)->map(function ($size,$size_index) use ($groupNo, $ins_group, $size_category,&$sizeIdCounter) {
                    $sizeIdCounter++;
                    return (Object)[
                        'inseam' => $groupNo,
                        'ins_group' => $ins_group,
                        'size_index' => $sizeIdCounter,
                        'size_no'=> $size,
                        'size_category'=> $size_category,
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
                    'order_id' => $value->order_id,
                    'clr_id' => $value->clr_id,
                    'cutting_status'=> $value->cutting_status,
                    'po_no'=> $value->po_no,
                    'ref_po_no'=> $value->ref_po_no,
                    'ref_po_qty'=> $value->ref_po_qty,
                    'delivery_dt'=> date('d-M-y',strtotime($value->delivery_dt)),
                    'country'=> $value->cnt_name,
                    'po_cnt'=> $value->po_cnt,
                    'fixed' => false,
                    'total_qty'=> (int) $value->po_qty,
                    'total_extra_qty'=> (int) $value->po_qty,
                    'sizes' => collect($allSizes)->map(function($q) use ($po_size_list,$value){
                        $po_size = collect($po_size_list)->where('po_id',$value->po_id)->where('size_no',$q->size_no)->where('inseam',$q->inseam);
                        return (Object)[
                            'size_index'=>$q->size_index,
                            'size_po_key'=>$q->size_index.'-'.$value->po_id,
                            'size_id'=>$po_size->count() > 0 ? $po_size->first()->size_id : '',
                            'size_no'=>$q->size_no,
                            'size_qty'=> $po_size->count() > 0 ? $po_size->first()->qty : 0,
                            'size_extra_qty'=> $po_size->count() > 0 ? $po_size->first()->qty : 0,
                            'inseam'=> $q->inseam,
                            'ins_group'=> $q->ins_group,
                            'size_category'=> $q->size_category,
                            'actual_size'=> $po_size->count() > 0 ? $po_size->first()->actual_size : 0,
                        ];
                    })->values()->all()
                ];
            }
        }else{
            static $sizeIdCounter = 0;
            $allSizes = collect($po_size_list)->pluck('size_no')->unique(null, true)->map(function($size) use(&$sizeIdCounter){
                $sizeIdCounter++;
                return (Object)[
                    'inseam' => '',
                    'ins_group' => '',
                    'size_category' => 'REG',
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
            // dd($po);
            foreach ($po as $key => $value) {
                $po_size[$value->po_id] = (Object)[
                    'po_id'=> $value->po_id,
                    'order_id'=> $value->order_id,
                    'clr_id'=> $value->clr_id,
                    'po_no'=> $value->po_no,
                    'cutting_status'=> $value->cutting_status,
                    'delivery_dt'=> date('d-M-y',strtotime($value->delivery_dt)),
                    'country'=> $value->cnt_name,
                    'po_cnt'=> $value->po_cnt,
                    'total_qty'=> (int) $value->po_qty,
                    'total_extra_qty'=> (int) $value->po_qty,
                    'sizes' => collect($allSizes)->map(function($q) use ($po_size_list,$value){
                        // $po_size = collect($po_size_list)->where('po_id',$value->po_id)->where('size_no',$q->size_no);
                        $po_size = collect($po_size_list)->where('po_id',$value->po_id)->keyBy('size_no');
                        $po_size_data = $po_size[$q->size_no]??'';

                        return (Object)[
                            'size_index'=>$q->size_index,
                            'size_po_key'=>$q->size_index.'-'.$value->po_id,
                            'size_id'=> $po_size_data->size_id??'', // $po_size->count() > 0 ? $po_size->first()->size_id : '',
                            'size_no'=> $q->size_no,
                            'size_qty'=> $po_size_data->qty??0, // $po_size->count() > 0 ? $po_size->first()->qty : 0,
                            'size_extra_qty'=> $po_size_data->qty??0, // $po_size->count() > 0 ? $po_size->first()->qty : 0,
                            'inseam'=> $q->inseam,
                            'ins_group'=> $q->ins_group,
                            'size_category'=> $q->size_category,
                            'actual_size'=> $po_size_data->actual_size??'', // $po_size->count() > 0 ? $po_size->first()->actual_size : '',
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
        $sizeGroupIndex = collect(array_column($po_size, 'sizes'))->flatten(1)->filter()->groupBy('size_index', true)->map(function($q){
            $s = (object)[];
            $s->sizes = collect($q)->where('size_qty', '>', 0)->sortBy('size_qty')->keyBy('size_qty');
            $s->t_qty = collect($s->sizes)->sum('size_qty');
            return $s;
        });

        $sizeColspan = [];
        if(count($sizeCategory) > 1){
            $sizeColspan = collect($inseam)->groupBy('size_category', true)->map(function($q){
                return $q->sum('colspan')??1;
            });
        }
        $data['inseams'] = $inseam;
        $data['sizes'] = collect($allSizes)->values();
        $data['po_sizes'] = collect($po_size)->values()->all();
        $data['sizes_group_index'] = $sizeGroupIndex;
        $data['size_category'] = $sizeCategory;
        $data['size_colspan'] = $sizeColspan;
        $data['po_lists'] = $poCntList;
        // dd($po_size);
        return response()->json($data);
    }

    public function getGender($value)
    {
        if(in_array($value, ["Male", "Men's", "Boy"])){
            $gender = "Men's";
        }elseif(in_array($value, ["Female", "Ladies", "Girls"])){
            $gender = "Women's";
        }elseif(in_array($value, ["Boys/Girls", "Men's & Ladies", "Baby Boys/Girls"])){
            $gender = "Men's & Women's";
        }else{
            $gender = $value;
        }
        return $gender;
    }

    public function fabric_supplier(Request $request)
    {
        $b_id = $request->b_id;
        $order_id = $request->order_id;
        if($b_id == 49)
        {
            $bom_costing = DB::table('mr_order_bom_costing_booking as bom')
            ->join('mr_supplier as s','bom.mr_supplier_sup_id','s.sup_id')
            ->select('id')
            ->where('mr_material_category_mcat_id',1)
            ->whereIn('order_id',$order_id)
            ->orderBy('id','asc')
            ->get();
        }else{
            $bom_costing = DB::table('mr_order_bom_costing_booking as bom')
            ->join('mr_supplier as s','bom.mr_supplier_sup_id','s.sup_id')
            ->select('id')
            ->where('mr_material_category_mcat_id',1)
            ->whereIn('order_id',$order_id)
            ->whereIn('mr_cat_item_id',[23,227])
            ->get();
        }

        $pi = DB::table('cm_pi_details as cpd')
            ->join('cm_pi_master as cpm','cpd.pi_id','cpm.id')
            ->join('mr_supplier as sup','cpm.mr_supplier_sup_id','sup.sup_id')
            ->whereIn('cpd.order_id',$order_id)
            ->whereIn('cpd.mr_order_bom_costing_booking_id',collect($bom_costing)->pluck('id')->all())
            ->select('sup.sup_name','cpd.consumption')
            ->get();

        $data = [
            'sup_name' => count($pi) > 0 ? implode(', ',collect($pi)->pluck('sup_name')->unique()->all()) : '',
            'consumption' => count($pi) > 0 ? collect($pi)->avg('consumption') : ''
        ];
        return response()->json($data);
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
            ->join('mbm_production.cut_plan_marker as m', 'ms.cp_marker_id', '=', 'm.id')
            ->join('mbm_production.cut_plan_master as cpm', 'ms.cpm_id', '=', 'cpm.id')
            ->leftJoin('mbm_production.laysheet as l', 'ms.id', '=', 'l.cpms_id')
            ->selectRaw("ms.id, ms.cp_marker_id, ms.st_marker_no, ms.st_total_plies, ms.st_ls, ms.lock_status, ms.st_pattern, ms.shrinkage, ms.shades, ms.laysheet_status, m.total_plies, m.bg_lock_status, cpm.max_bundle_size, m.cut_no, l.status as lay_status")
            ->where('ms.cpm_id', $id)
            ->orderBy('ms.id')
            ->get();

        $getBundle = collect();
        $maxBundleId = '';

        if ($marker_statements->isNotEmpty()) {
            $getIds = $marker_statements->pluck('id');

            $getBundle = DB::table('mbm_production.bundle_cut_master as bcm')
                ->select(
                    'bcm.id',
                    'bcm.code',
                    'bcm.st_marker_id',
                    DB::raw('GROUP_CONCAT(DISTINCT bcs.size_no ORDER BY bcs.id) as sizes')
                )
                ->leftJoin('mbm_production.bundle_cut_size as bcs', 'bcm.id', '=', 'bcs.bcm_id')
                ->whereIn('bcm.st_marker_id', $getIds)
                ->groupBy('bcm.st_marker_id', 'bcm.id', 'bcm.code')
                ->get()
                ->keyBy('st_marker_id');

            $maxBundleId = $getBundle->max('id');
        }

        // Group by marker ID (cp_marker_id)
        $groupedMarkers = $marker_statements->groupBy('cp_marker_id');

        $data = [];

        if ($groupedMarkers->isNotEmpty()) {
            $firstGroup = $groupedMarkers->first();
            $maxBundleSize = $firstGroup->first()->max_bundle_size;

            $cuts = $groupedMarkers->map(function ($markers, $cp_marker_id) use ($getBundle) {
                $first = $markers->first();
                $cutNoDigit = preg_replace("/[^0-9]/", '', $first->cut_no) ?? null;

                $usedPlies = $markers->sum('st_total_plies');
                $lockStatus = $markers->contains('lock_status', 1) ? 1 : 0;
                $maxMarkerId = $markers->max('id');

                $markerData = $markers->map(function ($m) use ($getBundle, $cutNoDigit) {
                    $bundle = $getBundle[$m->id] ?? null;

                    return [
                        'id' => $m->id,
                        'st_marker_no' => $m->st_marker_no,
                        'lay_status' => $m->lay_status,
                        'laysheet_status' => $m->laysheet_status,
                        'st_total_plies' => (int) $m->st_total_plies,
                        'st_ls' => $m->st_ls??'-',
                        'lock_status' => (int) $m->lock_status,
                        'st_pattern' => $m->st_pattern,
                        'shrinkage' => $m->shrinkage,
                        'cut_no' => $m->cut_no,
                        'cp_marker_id' => $m->cp_marker_id,
                        'bundle_id' => $bundle->id ?? '',
                        'code' => $bundle->code ?? '',
                        'sizes' => $bundle->sizes ?? '',
                        'shades' => json_decode($m->shades) ?: [[
                            "shade_no" => '',
                            "shade_qty" => '',
                            "shade_remarks" => '',
                            "initial_status" => 0,
                            "initial_sizes" => []
                        ]]
                    ];
                });

                return [
                    'cp_marker_id' => (int) $cp_marker_id,
                    'total_plies' => (int) $first->total_plies,
                    'used_plies' => $usedPlies,
                    'lock_status' => $lockStatus,
                    'max_marker_id' => $maxMarkerId,
                    'bg_lock_status' => (int) $first->bg_lock_status,
                    'cut_no' => $first->cut_no,
                    'total_cut' => $markers->count(),
                    'markers' => $markerData->values()->all()
                ];
            });

            $data = [
                'cpm_id' => $id,
                'max_bundle_id' => $maxBundleId,
                'max_bundle_size' => $maxBundleSize,
                'cuts' => $cuts->values()->all()
            ];
        } else {
            $data = [
                'cpm_id' => $id,
                'cuts' => []
            ];
        }

        return response()->json($data);
        /*
        $marker_statements = DB::table('mbm_production.cut_plan_marker_statement as ms')
        ->join('mbm_production.cut_plan_marker as m','ms.cp_marker_id','m.id')
        ->join('mbm_production.cut_plan_master as cpm','ms.cpm_id','cpm.id')
        ->leftJoin('mbm_production.laysheet as l', 'ms.id', 'l.cpms_id')
        ->selectRaw("ms.*,m.total_plies,m.bg_lock_status,cpm.max_bundle_size, m.cut_no, l.status as lay_status")
        ->where('ms.cpm_id',$id)
        ->orderBy('ms.id')
        ->get();
        
        $getBundle = [];
        $maxBundleId = '';
        if(count($marker_statements) > 0){
            $getIds = array_column($marker_statements->toArray(), 'id');
            $getBundle = DB::table('mbm_production.bundle_cut_master as bcm')
                ->select('bcm.id', 'bcm.code', 'bcm.st_marker_id',
                    DB::raw('GROUP_CONCAT(DISTINCT bcs.size_no ORDER BY bcs.id) as sizes')
                )
                ->leftJoin('mbm_production.bundle_cut_size as bcs', 'bcm.id', 'bcs.bcm_id')
                ->whereIn('bcm.st_marker_id', $getIds)
                ->groupBy('bcm.st_marker_id')
                ->get()->keyBy('st_marker_id');
            $maxBundleId = collect($getBundle)->max('id');
        }
        
        $marker_statements = $marker_statements->groupBy('cp_marker_id');
        $data = collect([]);
        if(count($marker_statements) > 0){
            $data = [
                'cpm_id' => $id,
                'max_bundle_id' => $maxBundleId,
                'max_bundle_size' => collect($marker_statements)->first()[0]->max_bundle_size,
                'cuts'  => collect($marker_statements)->map(function($q)use($getBundle){
                    $cutNoDigit = preg_replace("/[^0-9]/", '', $q[0]->cut_no)??null;
                    return [
                        'cp_marker_id'=> (int) $q[0]->cp_marker_id,
                        'total_plies' => (int) $q[0]->total_plies,
                        'used_plies'  => collect($q)->sum('st_total_plies'),
                        'lock_status' => collect($q)->where('lock_status',1)->count() > 0 ? 1 : 0,
                        'max_marker_id' => collect($q)->max('id'),
                        'bg_lock_status' => (int) $q[0]->bg_lock_status,
                        'cut_no' => $q[0]->cut_no,
                        'total_cut' => count($q),
                        'markers'=> collect($q)->map(function($m)use($getBundle, $cutNoDigit){
                            return [
                                'id'=>$m->id,
                                'st_marker_no' => $m->st_marker_no,
                                'lay_status' => $m->lay_status,
                                'laysheet_status' => $m->laysheet_status,
                                'st_total_plies' => (int) $m->st_total_plies,
                                'lock_status' => (int) $m->lock_status,
                                'st_pattern' => $m->st_pattern,
                                'shrinkage' => $m->shrinkage,
                                'cut_no' => $m->cut_no,
                                'cp_marker_id' => $m->cp_marker_id,
                                'bundle_id' => isset($getBundle[$m->id])?$getBundle[$m->id]->id??'':'',
                                'code' => isset($getBundle[$m->id])?$getBundle[$m->id]->code??'':'',
                                'shades' => json_decode($m->shades) ?? [["shade_no" => '',
                                "shade_qty" => '',
                                "shade_remarks" => '',
                                "initial_status" => 0,
                                "initial_sizes" => []]]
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
        }*/
        return response()->json($data);
    }

    public function markerStatementDelete(Request $request)
    {
        $data['type'] = 'error';
        DB::beginTransaction();
        try {
            $updateInv = [];
            // get lay sheet
            $laySheet = Laysheet::where('cpms_id', $request->id)->first();
            if($laySheet != null){
                $getRoll = LaysheetRoll::where('ls_id', $laySheet->id)->pluck('roll_no')->unique();
                // get inventory
                if(count($getRoll) > 0){
                    $getRollLay = DB::table('mbm_production.laysheet_rolls')
                        ->select('roll_no', DB::raw('SUM(used_qty) as used_yds'))
                        ->where('ls_id', '!=', $laySheet->id)
                        ->whereIn('roll_no', $getRoll)
                        ->groupBy('roll_no')
                        ->pluck('used_yds', 'roll_no');

                    $getInv = DB::table('mbm_store_inventory.st_inventory')
                        ->select('id', 'roll', 'qty', 'remaining_qty')
                        ->whereIn('roll', $getRoll)
                        ->get();
                    foreach ($getInv as $key => $value) {
                        $rollQty = $value->qty - $value->remaining_qty;
                        $laySheetRemain = $rollQty - ($getRollLay[$value->roll]??0);
                        if($laySheetRemain < 0) {
                            $laySheetRemain = 0;
                        }
                        if($rollQty == $laySheetRemain) {
                            $laySheetRemain = NULL;
                        }
                        $updateInv[] = [
                            'data' => [
                                'laysheet_status' => $laySheetRemain === NULL?0:1,
                                'laysheet_remaining_qty' => $laySheetRemain,
                            ],
                            'keyval' => $value->id
                        ];
                    }
                    if(count($updateInv) > 0) {
                        (new QueryExtra)
                        ->table('mbm_store_inventory.st_inventory')
                        ->whereKey('id')
                        ->bulkup($updateInv);
                    }
                    // DB::table('mbm_store_inventory.st_inventory')->whereIn('roll', $getRoll)->update(['laysheet_status'=>0, 'laysheet_remaining_qty'=>null]);
                    // delete lay sheet roll
                    LaysheetRoll::where('ls_id', $laySheet->id)->delete();
                }
                // lay sheet delete
                Laysheet::where('cpms_id', $request->id)->delete();
            }
            // statement size delete
            CutPlanMarkerStatementSize::where('cp_marker_st_id', $request->id)->delete();
            // get statement
            $getStatement = CutPlanMarkerStatement::findOrFail($request->id);
            $getStatement->delete();
            
            DB::commit();
            $data['type'] = 'success';
            $data['message'] = 'Successfully deleted';
        } catch (\Exception $e) {
            DB::rollBack();
            $data['message'] = $e->getMessage();
        }

        return response()->json($data);
    }

    public function marker_statement_store(Request $request)
    {
        // dd($request->all());
        $data['status'] = 'error';
        DB::beginTransaction();
        try {
            $new_ids = [];
            $counter = 0;

            CutPlanMaster::findOrFail($request->cpm_id)->update(['max_bundle_size'=>$request->max_bundle_size]);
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
                            // 'st_total_plies' => $marker['st_total_plies'],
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
                CutPlanMarkerStatement::where('cpm_id', $request->cpm_id)->whereNotIn('id',$new_ids)->where('lock_status','<>',1)->delete();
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

    public function marker_cutting_store(Request $request)
    {
        // dd($request->all());
        $data['status'] = 'error';
        DB::beginTransaction();
        try {
            $statements = collect($request->statements)->where('lock_status','<>',1)->all();

            // $statements = collect($request->statements)->whereNull('id');
            $counter = 0;
            foreach ($statements as $value) {
                if(isset($value['id']) && !empty($value['id']))
                {
                    $markerCutting = CutPlanMarkerStatement::find($value['id']);
                    $markerCutting->update(collect($value)->except(['id','sizes','st_marker_no','shades'])->merge(['st_date' => date('Y-m-d')])->all());
                    if($markerCutting)
                    {
                        $counter++;
                        $sizes = [];
                        foreach ($value['sizes'] as  $size) {
                            if(isset($size['id']) && !empty($size['id']))
                            {
                                CutPlanMarkerStatementSize::find($size['id'])->update(collect($size)->except(['id','size_id'])->merge(['cp_marker_st_id'=>$markerCutting->id])->all());
                            }else{
                                CutPlanMarkerStatementSize::create(collect($size)->except(['id','size_id'])->merge(['cp_marker_st_id'=>$markerCutting->id])->all());
                            }
                        }
                    }
                }else{
                    $check = CutPlanMarkerStatement::where('cp_marker_id', $value['cp_marker_id'])->where('st_marker_no', $value['st_marker_no'])->exists();
                    if($check){
                        DB::rollBack();
                        $data['message'] = 'Cut no already exists, please reload the page and try again';
                        return $data;
                    }
                    // set serial no
                    $last = CutPlanMarkerStatement::where('cpm_id', $request->cpm_id)
                        ->orderByDesc('st_ls')
                        ->first();

                    $serial = $last ? $last->st_ls + 1 : 1;
                    $markerCutting = CutPlanMarkerStatement::create(collect($value)->except(['id','sizes','shades'])->merge(['st_date' => date('Y-m-d'), 'st_ls' => $serial])->all());
                    if($markerCutting)
                    {
                        $counter++;
                        $sizes = [];
                        foreach ($value['sizes'] as  $size) {
                            $sizes[] = collect($size)->except(['id','size_id'])->merge(['cp_marker_st_id'=>$markerCutting->id])->all();
                        }
                        CutPlanMarkerStatementSize::insert($sizes);
                    }
                }

            }

            $cpMarkerId = collect($request->statements)->pluck('cp_marker_id')->first();
            $usedPlies = CutPlanMarkerStatement::where('cp_marker_id', $cpMarkerId)->sum('st_total_plies')??0;
            $cpMarker = CutPlanMarker::findOrFail($cpMarkerId);
            $updateMarker = [];
            if($usedPlies > $cpMarker['total_plies']){
                $updateMarker['total_plies'] = $usedPlies;
                $updateMarker['total_item_qty'] = $usedPlies * $cpMarker['total_cut_qty'];
            }
            $updateMarker['used_plies'] = $usedPlies;
            $cpMarker->update($updateMarker);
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

    public function markerCuttingDelete(Request $request)
    {
        // dd($request->all());
        $data['type'] = 'error';
        DB::beginTransaction();
        try {
            // get cut_plan_marker_statement
            $stMarker = CutPlanMarkerStatement::findOrFail($request->id);
            if($stMarker->lock_status != 0){
                DB::rollBack();
                $data['message'] = 'This marker already Lock!';
            }else{
                // delete cut_plan_marker_statement_size by statement id
                CutPlanMarkerStatementSize::where('cp_marker_st_id', $stMarker->id);
                // delete cut_plan_marker_statement
                $stMarker->delete();
                // update cut plan marker
                $cpMarkerId = $stMarker->cp_marker_id;
                $usedPlies = CutPlanMarkerStatement::where('cp_marker_id', $cpMarkerId)->sum('st_total_plies')??0;
                CutPlanMarker::where('id', $cpMarkerId)->update(['used_plies'=> $usedPlies]);
                // st lay serial reining
                $this->resequenceSerial($stMarker->cpm_id);
                DB::commit();
                $data['message'] = 'Saved successfully';
            }

            $data['type'] = 'success';
        } catch (\Throwable $th) {
            DB::rollBack();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    public function resequenceSerial($cpm_id)
    {
        $records = CutPlanMarkerStatement::where('cpm_id', $cpm_id)
                    ->orderBy('id')
                    ->get();

        $serial = 1;
        foreach ($records as $record) {
            $record->st_ls = $serial++;
            $record->save();
        }
    }

    public function markerStatement(int $id,Request $request)
    {
        $master_data = DB::table('mbm_production.cut_plan_master as cpm')
            ->leftJoin('mr_style as ms','cpm.stl_id','ms.stl_id')
            ->leftJoin('mr_season as mse','ms.mr_season_se_id','mse.se_id')
            ->leftJoin('mr_order_entry as moe','cpm.order_id','moe.order_id')
            ->leftJoin('hr_unit as u','cpm.unit_id','u.hr_unit_id')
            ->leftJoin('mr_buyer as mb','moe.mr_buyer_b_id','mb.b_id')
            ->leftJoin('mr_material_color as mmc','cpm.clr_id','mmc.clr_id')
            ->selectRaw("cpm.*,ms.stl_no,
            moe.order_code,moe.order_qty,mmc.clr_name,mb.b_name,mse.se_name,u.hr_unit_name, CONCAT(mmc.clr_name, ' | ', mmc.clr_addt_name) as clr_code_name")
            ->where('id',$id)
            ->first();
        $getLine = collect(line_by_id())->where('hr_line_unit_id', $master_data->unit_id)->where('opr_id', 2)->values();

        $makerStatement = DB::table('mbm_production.cut_plan_marker_statement as m')
            ->select('m.id', 'c.cut_no', 'm.cpm_id', 'm.cp_marker_id', 'm.st_marker_no', 'm.shades', 'm.st_total_plies', 'm.lock_status', 'm.statement_status', 'm.shrinkage')
            ->leftJoin('mbm_production.cut_plan_marker as c', 'm.cp_marker_id', 'c.id')
            ->where('m.cpm_id', $id)
            ->orderBy('id', 'asc')
            ->get();
        $markerIds = array_unique(array_column($makerStatement->toArray(), 'cp_marker_id'));


        $sizes = collect(DB::table('mbm_production.cut_plan_size')->where('cpm_id',$id)->select(
            "id","cpm_id", "inseam","size_index","size_no","size_order_qty","size_exc_cut_qty",
            "size_plan_cut_qty","size_balance_qty","size_actual_cut_qty","size_cut_prctg", 'ins_group', 'size_category', DB::raw('0 as cut_marker_qty')
        )->orderBy('id','asc')->get())->values()->all();
        // dd($sizes);
        /*$inseam = collect($sizes)->whereNotNull('inseam')->groupBy('inseam')->map(function($q,$inseam){
            $sizes = collect($q)->pluck('size_no')->unique()->all();
            return (Object)[
                'group_no' => $inseam,
                'sizes' => $sizes,
                'colspan'  => count($sizes)
            ];
        })->sortBy('group_no');*/
        $sizeCategory = array_values(array_unique(array_column($sizes, 'size_category')));
        $inseam = collect($sizes)->whereNotNull('ins_group')->groupBy('ins_group')->map(function($q,$inseam){
            $sizes = collect($q)->pluck('size_no')->unique()->all();
            $group_no = preg_replace("/[^0-9]/", '', $inseam);
            return (Object)[
                'ins_group' => $inseam,
                'group_no' => $group_no,
                'size_category' => str_replace([$group_no, '-'], '', $inseam),
                'sizes' => $sizes,
                'colspan'  => count($sizes)
            ];
        })->sortBy('ins_group');
        $po_sizes = DB::table('mbm_production.cut_plan_po_size as cps')
            ->join('mr_purchase_order as po','cps.po_id','po.po_id')
            ->join('mr_country as c','po.po_delivery_country','c.cnt_id')
            ->select('cps.*',DB::raw("(CASE WHEN po.po_type = 'regular' THEN po.po_no ELSE CONCAT(po.po_no,' ','(PPK)') END) as po_no"), DB::raw('CASE WHEN po.ref_po_no != "" THEN CASE WHEN po.po_type = "ppk" THEN CONCAT(po.ref_po_no, " (PPK)") ELSE po.ref_po_no END ELSE po.ref_po_no END AS ref_po_no'),'po.ref_po_qty',
            'po.po_qty as total_qty',DB::raw("DATE_SUB(po.po_ex_fty, INTERVAL 7 DAY) as delivery_dt"),'c.cnt_name as country')
            ->where('cps.cpm_id',$id)
            ->orderBy('cps.serial','asc')
            ->orderBy('cps.id','asc')
            ->get();

        $po = collect($po_sizes)->groupBy('po_id')->map(function($q) use ($po_sizes){
            $po_data = collect($q)->first();
            $p = (Object)[];
            $p->id = $po_data->id;
            $p->po_id = $po_data->po_id;
            $p->serial = $po_data->serial;
            $p->po_no = $po_data->po_no;
            $p->ref_po_no = $po_data->ref_po_no;
            $p->ref_po_qty = $po_data->ref_po_qty;
            $p->total_qty = $po_data->total_qty;
            $p->delivery_dt = $po_data->delivery_dt;
            $p->country = $po_data->country;
            $p->total_extra_qty = collect($q)->sum('size_extra_qty');
            $p->sizes = collect($q)->map(function($s){
                return (Object)[
                    'id' => $s->id,
                    'size_index'=>$s->size_index,
                    'size_id'=>$s->size_id,
                    'size_no'=>$s->size_no,
                    'size_qty'=> $s->size_qty,
                    'size_extra_qty'=> $s->size_extra_qty,
                    'inseam'=> $s->inseam,
                    'actual_size'=> $s->actual_size,
                ];
            })->values()->keyBy('size_index')->all();
            return $p;
        })->values()->sortBy('serial')->all();

        // $markerSize = DB::table('mbm_production.cut_plan_marker_size')
        //     ->where('cpm_id', $id)
        //     ->whereIn('cp_marker_id', $markerIds)
        //     ->get();
        $markerSize = DB::table('mbm_production.cut_plan_marker_statement_size')
            ->where('cpm_id', $id)
            ->whereIn('cp_marker_id', $markerIds)
            ->get();
        // dd($markerSize);
        $markerSize = collect($markerSize)->groupBy('cp_marker_st_id', true)
            ->map(function($q){
                // return $q->keyBy('size_index');
                return $q->pluck('cut_qty', 'size_index');
            });
        if(count($markerSize) == 0){
            $markerSize = DB::table('mbm_production.cut_plan_marker_size')
            ->where('cpm_id', $id)
            ->whereIn('cp_marker_id', $markerIds)
            ->get();
            $markerSize = collect($markerSize)->groupBy('cp_marker_id', true)
                ->map(function($q){
                    // return $q->keyBy('size_index');
                    return $q->pluck('cut_qty', 'size_index');
                });
        }
        // $markerCut = collect($makerStatement)->groupBy('cp_marker_id', true);
        // dd($markerSize, $sizes, $markerCut);
        // $poData = clone $po;
        $poData = collect($po_sizes)->groupBy('po_id')->map(function($q) use ($po_sizes){
            $po_data = collect($q)->first();
            $p = (Object)[];
            $p->id = $po_data->id;
            $p->serial = $po_data->serial;
            $p->po_id = $po_data->po_id;
            $p->po_no = $po_data->po_no;
            $p->ref_po_no = $po_data->ref_po_no??null;
            $p->delivery_dt = $po_data->delivery_dt != null && $po_data->delivery_dt != ''?date('Y-m-d', strtotime($po_data->delivery_dt)):'';
            $p->country = $po_data->country;
            $p->sizes = collect($q)->map(function($s){
                return (Object)[
                    'id' => $s->id,
                    'size_index'=>$s->size_index,
                    'size_no'=>$s->size_no,
                    'size_extra_qty'=> $s->size_extra_qty,
                    'inseam'=> $s->inseam,
                    'actual_size'=> $s->actual_size,
                ];
            })->values()->keyBy('size_index')->all();
            return $p;
        })->values()->sortBy('serial')->all();
        $maxSize = (int)$master_data->max_bundle_size > 0?$master_data->max_bundle_size:30;
        $sizes = collect($sizes)->keyBy('size_index');
        // dd($sizes);
        // dd($makerStatement);
        $markerRecode = collect($makerStatement)
            ->map(function($q)use($poData, $markerSize, $maxSize, $sizes){
                // dd($sizes);
                $q->cut_marker = $q->cut_no.$q->st_marker_no;
                $q->shades = array_values(json_decode($q->shades, true) ?? []);
                $cutShades =  $q->shades;
                $keyWiseAddit = [];
                $countryAddit = [];
                // addition data
                foreach ($q->shades as $checkAdd) {
                    if((isset($checkAdd['initial_sizes']) && count($checkAdd['initial_sizes']) > 0) || (isset($checkAdd['countries']) && count($checkAdd['countries']) > 0)){
                        if(isset($checkAdd['initial_sizes']) && count($checkAdd['initial_sizes']) > 0){
                            foreach ($checkAdd['initial_sizes'] as $initSize) {
                                $keyWiseAddit[$initSize][$checkAdd['shade_no']][] = [
                                    'country' => $checkAdd['countries']??null,
                                    'qty' => $checkAdd['shade_qty'],
                                    'shade_remarks' => $checkAdd['shade_remarks']

                                ];
                            }
                        }elseif(isset($checkAdd['countries']) && count($checkAdd['countries']) > 0){
                            foreach ($checkAdd['countries'] as $initCnt) {
                                $countryAddit[$initCnt][$checkAdd['shade_no']] = $checkAdd['shade_qty'];
                            }
                        }
                    }
                }

                $cutMark = $markerSize[$q->id]??$markerSize[$q->cp_marker_id];
                $cutMarkSet = [];
                foreach ($cutMark as $key => $cut) {
                    $cvalue = 0;
                    /*if((int)$cut > 0){
                        $cvalue = ($cut * $q->st_total_plies);
                        $cutMarkSet[$key] = ['qty'=>$cvalue, 'ratio'=>$cut, 'shades'=> $cutShades];
                    }else{
                        $cutMarkSet[$key] = ['qty'=>$cvalue, 'ratio'=>$cut];
                    }*/
                    $tCut = (int)$cut;
                    if($tCut > 0){
                        $cvalue = ($tCut * $q->st_total_plies);
                        if($tCut > 1){
                            $cutShades = array_merge(...array_fill(0, $tCut, array_merge($q->shades)));
                        }else{
                            $cutShades = $q->shades;
                        }
                        $cutMarkSet[$key] = ['qty'=>$cvalue, 'ratio'=>$tCut, 'shades'=> $cutShades];
                        foreach ($cutMarkSet[$key]['shades'] as $kse => $mainShade) {
                            if(!empty($mainShade['initial_status']) || !empty($mainShade['countries'])){
                                continue;
                            }
                            // check initial set size
                            if(isset($keyWiseAddit[$key]) && isset($keyWiseAddit[$key][$mainShade['shade_no']])){
                                $checkInitialData = $keyWiseAddit[$key][$mainShade['shade_no']];
                                foreach ($checkInitialData as $cntKey => $cntData) {
                                    if(empty($cntData['country'])){
                                        $cutMarkSet[$key]['shades'][$kse]['shade_qty'] = $cutMarkSet[$key]['shades'][$kse]['shade_qty'] - (int)($cntData['qty']??0);
                                    }
                                }

                            }
                        }
                    }else{
                        $cutMarkSet[$key] = ['qty'=>$cvalue, 'ratio'=>$cut];
                    }
                }

                foreach ($poData as $pd) {
                    $poz = [];
                    $poz = clone $pd;
                    unset($poz->sizes);
                    $po_sizes = [];
                    // dd($cutMark);
                    foreach ($cutMark as $key => $value) {
                        $stQty = 0;
                        $shades = [];
                        $bundles = [];
                        if((int)$value > 0){
                            if(isset($pd->sizes[$key]->size_extra_qty) && $pd->sizes[$key]->size_extra_qty > 0){
                                // dd($pd->sizes[$key]->size_extra_qty);
                                $st_total_plies = $cutMarkSet[$key]['qty']??0;
                                $sizeQty = $pd->sizes[$key]->size_extra_qty;
                                if($sizeQty >= $st_total_plies){
                                    $stQty = $st_total_plies;
                                    $st_total_plies = 0;
                                    $cutMarkSet[$key]['qty'] = 0;
                                }elseif($sizeQty < $st_total_plies){
                                    $stQty = $sizeQty;
                                    $st_total_plies = $st_total_plies - $sizeQty;
                                    $cutMarkSet[$key]['qty'] = $st_total_plies;
                                }else{
                                    $stQty = $st_total_plies - $sizeQty;
                                    $st_total_plies = $stQty;
                                    $cutMarkSet[$key]['qty'] = $st_total_plies;
                                }

                                $countries = collect(array_column($cutMarkSet[$key]['shades'], 'countries'))->flatten(1)->filter()->values()->toArray();
                                $checkStQty = $stQty;
                                if(isset($cutMarkSet[$key]['shades'])){
                                    foreach ($cutMarkSet[$key]['shades'] as $kse => $mainShade) {
                                        if(!empty($mainShade['initial_status']) || !empty($mainShade['countries'])){
                                            continue;
                                        }
                                        // check initial set size
                                        if(isset($keyWiseAddit[$key]) && isset($keyWiseAddit[$key][$mainShade['shade_no']])){
                                            $checkInitialData = $keyWiseAddit[$key][$mainShade['shade_no']];
                                            foreach ($checkInitialData as $cnKey => $cntInfo) {
                                                if(!empty($cntInfo['country'])){
                                                    // check exists country
                                                    if(in_array($pd->country, $cntInfo['country'])){
                                                        $cutMarkSet[$key]['shades'][$kse]['shade_qty'] = $cutMarkSet[$key]['shades'][$kse]['shade_qty'] - ($cntInfo['qty']??0);
                                                    }
                                                }
                                            }
                                        }
                                        // check only special country
                                        if(isset($countryAddit[$pd->country]) && isset($countryAddit[$pd->country][$mainShade['shade_no']])){
                                            $cutMarkSet[$key]['shades'][$kse]['shade_qty'] = $cutMarkSet[$key]['shades'][$kse]['shade_qty'] - ($countryAddit[$pd->country][$mainShade['shade_no']]??0);
                                        }
                                    }

                                    foreach ($cutMarkSet[$key]['shades'] as $skey => $sh) {

                                        if($sh['shade_qty'] == 0 || $checkStQty == 0){
                                            continue;
                                        }
                                        if(isset($sh['initial_status']) && $sh['initial_status'] && !in_array($key, $sh['initial_sizes'])){
                                            continue;
                                        }
                                        if (!empty($sh['initial_status']) && in_array($key, $sh['initial_sizes']) && !empty($sh['countries']) && !in_array($pd->country, $sh['countries'])) {
                                            continue;
                                        }

                                        if (!empty($sh['countries']) && !in_array($pd->country, $sh['countries'])) {
                                            continue;
                                        }

                                        if($sh['shade_qty'] >= $checkStQty){
                                            $shaData = [
                                                'shade_no' => $sh['shade_no'],
                                                'shade_qty' => $checkStQty
                                            ];

                                            $cutMarkSet[$key]['shades'][$skey]['shade_qty'] = $sh['shade_qty']-$checkStQty;
                                            $checkStQty = 0;
                                        }else{
                                            $shaData = [
                                                'shade_no' => $sh['shade_no'],
                                                'shade_qty' => $sh['shade_qty']
                                            ];
                                            $checkStQty = $checkStQty - $sh['shade_qty'];
                                            $cutMarkSet[$key]['shades'][$skey]['shade_qty'] = 0;

                                        }

                                        $divSize = $shaData['shade_qty'] > 0 && $maxSize > 0 && ($shaData['shade_qty'] > $maxSize)?(int)ceil($shaData['shade_qty']/$maxSize):1;
                                        // dd($divSize);
                                        if($divSize > 1){
                                            $bundleTQty = $shaData['shade_qty'];
                                            for ($i=0; $i < $divSize; $i++) {
                                                if($bundleTQty >= $maxSize){
                                                    $bundleQty = $maxSize;
                                                    $bundleTQty -= $maxSize;
                                                }else{
                                                    $bundleQty = $bundleTQty;
                                                    $bundleTQty = 0;
                                                }
                                                $bundles[] = [
                                                    'shade_no' => $sh['shade_no'],
                                                    'shade_qty' => $bundleQty
                                                ];
                                            }
                                        }else{
                                            $bundles[] = [
                                                'shade_no' => $shaData['shade_no'],
                                                'shade_qty' => $shaData['shade_qty']
                                            ];
                                        }
                                        $shades[] = $shaData;
                                    }
                                }
                                $pd->sizes[$key]->size_extra_qty -= $stQty;
                            }
                        }

                        $shade_wise_qty = '';
                        foreach ($shades as $sk => $value) {
                            // $shade_wise_qty .= 'Shade - '.$value['shade_no'].'; qty - '.$value['shade_qty'].',';
                            if($sk == 0){
                                $shade_wise_qty .= $value['shade_no'].' - '.$value['shade_qty'];
                            }else{
                                $shade_wise_qty .= ','.$value['shade_no'].' - '.$value['shade_qty'];
                            }
                        }
                        $sizes[$key]->cut_marker_qty += $stQty??0;
                        $pozsize = [
                            'size_index' => $key,
                            'qty' => $stQty,
                            'size_no' => $pd->sizes[$key]->size_no??'',
                            'inseam' => $pd->sizes[$key]->inseam??'',
                            'actual_size' => $pd->sizes[$key]->actual_size??'',
                            'shades' => $shades,
                            'bundles' => $bundles,
                            'ratio' => $cutMarkSet[$key]['ratio']??null,
                            'shade_wise_qty' => $shade_wise_qty
                        ];
                        $po_sizes[] = $pozsize;
                    }
                    // dd($po_sizes);
                    if(collect($po_sizes)->sum('qty') > 0){
                        $poz->sizes = $po_sizes;
                        $poz->po_qty = collect($po_sizes)->sum('qty');
                        $q->po[] = $poz;
                    }
                }
                $q->total_po = isset($q->po)?count($q->po):1;
                // $q->total_po = 1;
                return $q;
            });
        // dd($markerRecode, $sizes);
        $sizeColspan = [];
        if(count($sizeCategory) > 1){
            $sizeColspan = collect($inseam)->groupBy('size_category', true)->map(function($q){
                return $q->sum('colspan')??1;
            });
        }
        $data['total_cut_qty'] = collect($sizes)->sum('cut_marker_qty')??0;
        // dd($data['total_cut_qty']);
        $data['master'] = $master_data;
        $data['inseams'] = $inseam;
        $data['sizes'] = $sizes;
        $data['po_sizes'] = $po;
        $data['markers'] = $markerRecode;
        $data['line_list'] = $getLine;
        $data['size_category'] = $sizeCategory;
        $data['size_colspan'] = $sizeColspan;
        /*if($request->has('excel') && $request->excel == 'download')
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
        }*/
        return response()->json($data);
    }

    public function lastBundleInfo(Request $request)
    {
        $data['type'] = 'error';
        try {
            $style = $request->style;
            $bundle_cut = BundleCutMaster::where([ 'stl_id' => $style['stl_id'],
                'order_id' => is_array($style['order_id']) ? rtrim(implode(',',$style['order_id']),',') : $style['order_id'], 'po_remarks'=> $style['clr_name']])->orderByDesc('id')->first();
            if($bundle_cut != null){
                $bc_size_shade = BundleCutSizeShade::where('bcm_id',$bundle_cut->id)->orderByDesc('id')->first();
            }else{
                $bc_size_shade = null;
            }
            $data['bundle_no'] = $bc_size_shade ? $bc_size_shade->bundle_no + 1 : 1;
            $data['start_ply'] = $bc_size_shade ? $bc_size_shade->end_ply + 1 : 1;
            $data['type'] = 'success';
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }

    public function statementGenerate(Request $request)
    {
        $data['status'] = 'error';
        DB::beginTransaction();
        try {

            $cpmId = array_unique(array_column($request->cut, 'cpm_id'))[0];

            $cut_plan = DB::table('mbm_production.cut_plan_master as cpm')
            ->leftJoin('mr_buyer as b', 'cpm.b_id', 'b.b_id')
            ->where('cpm.id', $cpmId)
            ->select('cpm.*','b.b_name')
            ->first();
            $code = 'st'.date('ymdhis');
            $id = DB::table('mbm_production.cut_statement_generate')
                ->insertGetId([
                    'statement_no' => $code,
                    'cpm_id' => $cpmId,
                    'line_id' => $request->line_id??null,
                    'input_date' => $request->input_date??null,
                    'created_by' => auth()->user()->id
                ]);

            $insert = [];
            $update = [];
            $poSizeInsert = [];
            foreach ($request->cut as $key => $value) {

                $insert[] = [
                    'csg_id' => $id,
                    'cpms_id' => $value['id'],
                    'cpm_id' => $cpmId,
                    'line_id' => $request->line_id??null,
                    'created_by' => auth()->user()->id
                ];
                $p = [
                    'statement_status' => 1,
                    'cut_marker_no' => $value['cut_marker']
                ];
                $update[] = [
                    'data' => $p,
                    'keyval' => $value['id']
                ];
                // po breakdown
                foreach ($value['po'] as $key => $po) {
                    // dd($po);
                    $detailsId = DB::table('mbm_production.marker_statement_details')
                        ->insertGetId([
                            'cpms_id' => $value['id'],
                            'po_id' => $po['po_id'],
                            'po_no' => $po['po_no'],
                            'country' => $po['country'],
                            'delivery_dt' => $po['delivery_dt'],
                        ]);
                    foreach ($po['sizes'] as $key => $posize) {
                        $poSizeInsert[] = [
                            'cpms_id' => $value['id'],
                            'msd_id' => $detailsId,
                            'po_id' => $po['po_id'],
                            'size_index' => $posize['size_index'],
                            'actual_size' => $posize['actual_size'],
                            'size_no' => $posize['size_no'],
                            'inseam' => $posize['inseam'],
                            'ratio' => $posize['ratio'],
                            'qty' => $posize['qty'],
                            'shade_info' => json_encode($posize['shades']),
                        ];
                    }
                }
            }

            // dd($poSizeInsert);
            // insert po breakdown
            if(count($poSizeInsert) > 0){
                DB::table('mbm_production.maker_statement_size')->insert($poSizeInsert);
            }
            // insert statement details
            DB::table('mbm_production.cut_statement_generate_details')->insert($insert);
            // update cut plan marker statement
            if(count($update) > 0){
                (new QueryExtra)
                ->table('mbm_production.cut_plan_marker_statement')
                ->whereKey('id')
                ->bulkup($update);
            }
            DB::commit();
            $data['status'] = 'success';
            $data['message'] = 'Successfully Generated statement';
            $data['statement_id'] = $id;
            $data['value'] = collect($cut_plan)->all();

            // [
                $data['value']['id'] = $id;
                $data['value']['statement_no'] = $code;
                // 'b_id' => $request->b_id,
            //     'order_id' => $request->order_id
            // ];
            // dd($data['value']);
        } catch (\Throwable $th) {
            DB::rollBack();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    public function statementList($cpmId)
    {
        $data['type'] = 'error';
        try {
            $getStatement = DB::table('mbm_production.cut_statement_generate as sg')
                ->select('sg.id', 'sg.statement_no', 'sg.cpm_id', 'sg.created_at', 'cpm.b_id',
                'cpm.stl_id', 'cpm.order_id', 'sg.line_id', 'sg.input_date','cpm.order_data','cpm.clr_data','cpm.unit_id','u.hr_unit_name','cpm.clr_id','b.b_name')
                ->leftJoin('mbm_production.cut_plan_master as cpm', 'sg.cpm_id', 'cpm.id')
                ->leftJoin('mr_buyer as b', 'cpm.b_id', 'b.b_id')
                ->leftJoin('hr_unit as u', 'cpm.unit_id', 'u.hr_unit_id')
                ->where('sg.cpm_id', $cpmId)
                ->orderBy('sg.id', 'asc')->get();

            if(count($getStatement) == 0){
                $data['message'] = "No statement found!";
            }else{
                $statementDes = DB::table('mbm_production.cut_statement_generate_details as sgd')
                    ->select('sgd.id', 'sgd.csg_id', 'cpms.cut_marker_no')
                    ->leftJoin('mbm_production.cut_plan_marker_statement as cpms', 'sgd.cpms_id', 'cpms.id')
                    ->where('sgd.cpm_id', $cpmId)
                    ->get()
                    ->groupBy('csg_id', true);
                $getLine = line_by_id();
                $getStatement = collect($getStatement)->map(function($q)use($statementDes, $getLine){
                    $markers = array_column($statementDes[$q->id]->toArray(), 'cut_marker_no');
                    $q->cut_markers = implode(', ', $markers);
                    $q->date_time = date("Y-m-d H:i", strtotime($q->created_at));
                    $q->line_name = $getLine[$q->line_id]['hr_line_name']??'';
                    return $q;
                });
                $data['statements'] = $getStatement;
                $data['value'] = $getStatement[0];
                $data['totalStatement'] = count($getStatement);
                // dd($data['value']);
                $data['type'] = 'success';
            }

        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }

    public function statementShow(int $csg_id,Request $request)
    {
        $data['type'] = 'error';
        try {
            // dd($id, $request->all());
            $master_data = DB::table('mbm_production.cut_statement_generate as csg')
                ->leftJoin('mbm_production.cut_plan_master as cpm','csg.cpm_id','cpm.id')
                ->leftJoin('mr_style as ms','cpm.stl_id','ms.stl_id')
                ->leftJoin('mr_order_entry as moe','cpm.order_id','moe.order_id')
                ->selectRaw("csg.id as csg_id, csg.statement_no, csg.line_id, csg.input_date, cpm.*,ms.stl_no,ms.mr_season_se_id as se_id,moe.order_code,moe.order_qty,cpm.clr_id,moe.mr_buyer_b_id as b_id,moe.unit_id")
                ->where('csg.id',$csg_id)
                ->first();
            if($master_data == null){
                $data['message'] = "No data found!";
                return response()->json($data);
            }
            $master_data->se_name = season_by_id()[$master_data->se_id]->se_name??'';
            $master_data->hr_unit_name = unit_by_id()[$master_data->unit_id]['hr_unit_name']??'';
            $master_data->b_name = buyer_by_id()[$master_data->b_id]->b_name??'';
            $master_data->clr_name = material_color_by_id()[$master_data->clr_id]->clr_name??'';
            $addClrName = material_color_by_id()[$master_data->clr_id]->clr_addt_name??'';
            $master_data->clr_code_name = $master_data->clr_name.' | '.$addClrName;
            $master_data->line_name = collect(line_by_id())[$master_data->line_id]['hr_line_name']??'';
            $id = $master_data->id;
            $cutMarkerIds = DB::table('mbm_production.cut_statement_generate_details')
                ->where('csg_id', $csg_id)
                ->pluck('cpms_id');
            // statement details
            $makerStatement = DB::table('mbm_production.cut_plan_marker_statement as m')
                ->select('m.id', 'm.cut_marker_no as cut_marker', 'm.cpm_id', 'm.cp_marker_id', 'm.st_marker_no', 'm.shades', 'm.st_total_plies', 'm.lock_status', 'm.statement_status', 'm.shrinkage', 'msd.id as msd_id', 'msd.po_id', 'msd.po_no', 'msd.country', 'msd.delivery_dt', 'mss.size_index', 'mss.actual_size', 'mss.size_no', 'mss.inseam', 'mss.ratio', 'mss.qty', 'mss.shade_info')
                ->leftJoin('mbm_production.marker_statement_details as msd', 'm.id', 'msd.cpms_id')
                ->leftJoin('mbm_production.maker_statement_size as mss', 'msd.id', 'mss.msd_id')
                ->whereIn('m.id', $cutMarkerIds)
                ->orderBy('m.cp_marker_id', 'asc')
                ->get();

            /*$makerStatement = DB::table('mbm_production.cut_plan_marker_statement as m')
                ->select('m.id', 'c.cut_no', 'm.cut_marker_no', 'm.cpm_id', 'm.cp_marker_id', 'm.st_marker_no', 'm.shades', 'm.st_total_plies', 'm.lock_status', 'm.statement_status', 'm.shrinkage')
                ->leftJoin('mbm_production.cut_plan_marker as c', 'm.cp_marker_id', 'c.id')
                ->whereIn('m.id', $cutMarkerIds)
                ->orderBy('cp_marker_id', 'asc')
                ->get();*/

            $markerIds = array_unique(array_column($makerStatement->toArray(), 'cp_marker_id'));
            $sizes = collect(DB::table('mbm_production.cut_plan_size')->where('cpm_id',$id)->select(
                "id","cpm_id", "inseam","size_index","size_no","size_order_qty","size_exc_cut_qty",
                "size_plan_cut_qty","size_balance_qty","size_actual_cut_qty","size_cut_prctg", 'ins_group', 'size_category', DB::raw('0 as cut_marker_qty'), DB::raw('1 as size_flag')
            )->orderBy('id','asc')->get())->values()->all();

            /*$inseam = collect($sizes)->whereNotNull('inseam')->groupBy('inseam')->map(function($q,$inseam){
                $sizes = collect($q)->pluck('size_no')->unique()->all();
                return (Object)[
                    'group_no' => $inseam,
                    'sizes' => $sizes,
                    'colspan'  => count($sizes)
                ];
            })->sortBy('group_no');*/
            $sizeCategory = array_values(array_unique(array_column($sizes, 'size_category')));
            $inseam = collect($sizes)->whereNotNull('ins_group')->groupBy('ins_group')->map(function($q,$inseam){
                $sizes = collect($q)->pluck('size_no')->unique()->all();
                $group_no = preg_replace("/[^0-9]/", '', $inseam);
                return (Object)[
                    'ins_group' => $inseam,
                    'group_no' => $group_no,
                    'size_category' => str_replace([$group_no, '-'], '', $inseam),
                    'sizes' => $sizes,
                    'colspan'  => count($sizes)
                ];
            })->sortBy('ins_group');
            $po_sizes = DB::table('mbm_production.cut_plan_po_size as cps')
                ->join('mr_purchase_order as po','cps.po_id','po.po_id')
                ->join('mr_country as c','po.po_delivery_country','c.cnt_id')
                ->select('cps.*',DB::raw("(CASE WHEN po.po_type = 'regular' THEN po.po_no ELSE CONCAT(po.po_no,' ','(PPK)') END) as po_no"), DB::raw('CASE WHEN po.ref_po_no != "" THEN CASE WHEN po.po_type = "ppk" THEN CONCAT(po.ref_po_no, " (PPK)") ELSE po.ref_po_no END ELSE po.ref_po_no END AS ref_po_no'),'po.ref_po_qty',
                'po.po_qty as total_qty',DB::raw("DATE_SUB(po.po_ex_fty, INTERVAL 7 DAY) as delivery_dt"),'c.cnt_name as country')
                ->where('cps.cpm_id',$id)
                ->orderBy('cps.serial','asc')
                ->orderBy('cps.id','asc')
                ->get();

            $po = collect($po_sizes)->groupBy('po_id')->map(function($q) use ($po_sizes){
                $po_data = collect($q)->first();
                $p = (Object)[];
                $p->id = $po_data->id;
                $p->po_id = $po_data->po_id;
                $p->serial = $po_data->serial;
                $p->po_no = $po_data->po_no;
                $p->ref_po_no = $po_data->ref_po_no;
                $p->ref_po_qty = $po_data->ref_po_qty;
                $p->total_qty = $po_data->total_qty;
                $p->delivery_dt = $po_data->delivery_dt != null && $po_data->delivery_dt != ''?date('y-m-d', strtotime($po_data->delivery_dt)):'';
                $p->country = $po_data->country;
                $p->total_extra_qty = collect($q)->sum('size_extra_qty');
                $p->sizes = collect($q)->map(function($s){
                    return (Object)[
                        'id' => $s->id,
                        'size_index'=>$s->size_index,
                        'size_id'=>$s->size_id,
                        'size_no'=>$s->size_no,
                        'size_qty'=> $s->size_qty,
                        'size_extra_qty'=> $s->size_extra_qty,
                        'inseam'=> $s->inseam,
                        'actual_size'=> $s->actual_size,
                    ];
                })->values()->keyBy('size_index')->all();
                return $p;
            })->values()->sortBy('serial')->all();

            $markerSize = DB::table('mbm_production.cut_plan_marker_size')
                ->where('cpm_id', $id)
                ->whereIn('cp_marker_id', $markerIds)
                ->get();
            $markerSize = collect($markerSize)->groupBy('cp_marker_id', true)
                ->map(function($q){
                    // return $q->keyBy('size_index');
                    return $q->pluck('cut_qty', 'size_index');
                });
            $markerCut = collect($makerStatement)->groupBy('cp_marker_id', true);
            // dd($markerSize, $sizes, $markerCut);
            // $poData = clone $po;
            $poData = collect($po_sizes)->groupBy('po_id')->map(function($q) use ($po_sizes){
                $po_data = collect($q)->first();
                $p = (Object)[];
                $p->id = $po_data->id;
                $p->po_id = $po_data->po_id;
                $p->serial = $po_data->serial;
                $p->po_no = $po_data->po_no;
                $p->ref_po_no = $po_data->ref_po_no??null;
                $p->delivery_dt = $po_data->delivery_dt != null && $po_data->delivery_dt != ''?date('y-m-d', strtotime($po_data->delivery_dt)):'';
                $p->country = $po_data->country;
                $p->sizes = collect($q)->map(function($s){
                    return (Object)[
                        'id' => $s->id,
                        'size_index'=>$s->size_index,
                        // 'size_no'=>$s->size_no,
                        'size_extra_qty'=> $s->size_extra_qty,
                        // 'inseam'=> $s->inseam,
                        'actual_size'=> $s->actual_size,
                    ];
                })->values()->keyBy('size_index')->all();
                return $p;
            })->values()->sortBy('serial')->all();

            $maxSize = (int)$master_data->max_bundle_size > 0?$master_data->max_bundle_size:30;

            $sizes = collect($sizes)->keyBy('size_index');
            $markerRecode = collect($makerStatement)->groupBy('id', true)->map(function($q)use($sizes){
                $p = $q->first();
                $p = (object) collect($p)->only(['id', 'cut_marker', 'cpm_id', 'cp_marker_id', 'st_marker_no', 'shades', 'st_total_plies', 'lock_status', 'statement_status', 'shrinkage'])->all();
                $p->shades = $p->shades != '[]'?json_decode($p->shades):[];
                $p->po = collect($q)->groupBy('po_id', true)->map(function($poinfo)use($sizes){
                    $po = $poinfo->first();
                    $po = collect($po)->only(['msd_id', 'po_id', 'po_no', 'country', 'delivery_dt'])->all();
                    $po['delivery_dt'] = $po['delivery_dt'] != '' && $po['delivery_dt'] != null?date('y-m-d', strtotime($po['delivery_dt'])):'';
                    $po['sizes'] = collect($poinfo)->map(function($s)use($sizes){
                        $size = collect($s)->only(['size_index', 'actual_size', 'size_no', 'inseam', 'ratio', 'qty', 'shade_info'])->all();
                        $sizes[$size['size_index']]->cut_marker_qty += $size['qty']??0;

                        $size['size'] = $size['shade_info'] != '[]'?json_decode($size['shade_info']):'';
                        // dd($size['size']);
                        $shade_wise_qty = '';
                        if($size['size'] != ''){
                            foreach ($size['size'] as $sk => $value) {
                                if($sk == 0){
                                    $shade_wise_qty .= $value->shade_no.' - '.$value->shade_qty;
                                }else{
                                    $shade_wise_qty .= ','.$value->shade_no.' - '.$value->shade_qty;
                                }
                            }
                        }

                        $size['shade_wise_qty'] = $shade_wise_qty;
                        return $size;
                    })->keyBy('size_index');
                    $po['po_qty'] = collect($po['sizes'])->sum('qty')??0;
                    return $po;
                })->values();
                $p->total_qty = collect($p->po)->sum('po_qty');
                $p->total_po = count($p->po);
                // dd($p);
                return $p;
            })->values();
            // dd($markerRecode);
            /*$markerRecode = collect($makerStatement)
                ->map(function($q)use($poData, $markerSize, $maxSize, $sizes, $cutMarkerIds){
                    $q->cut_marker = $q->cut_no.$q->st_marker_no;
                    $q->shades = array_values(json_decode($q->shades, true));
                    $cutShades =  $q->shades;
                    $cutMark = $markerSize[$q->cp_marker_id]??[];
                    $cutMarkSet = [];
                    foreach ($cutMark as $key => $cut) {
                        $cvalue = 0;
                        if((int)$cut > 0){
                            $cvalue = ($cut * $q->st_total_plies);
                            $cutMarkSet[$key] = ['qty'=>$cvalue, 'ratio'=>$cut, 'shades'=> $cutShades];
                        }else{
                            $cutMarkSet[$key] = ['qty'=>$cvalue, 'ratio'=>$cut];
                        }
                    }
                    foreach ($poData as $pd) {
                        $poz = [];
                        $poz = clone $pd;
                        unset($poz->sizes);
                        $po_sizes = [];
                        foreach ($cutMark as $key => $value) {
                            $stQty = 0;
                            $shades = [];
                            $bundles = [];
                            if((int)$value > 0){
                                if(isset($pd->sizes[$key]->size_extra_qty) && $pd->sizes[$key]->size_extra_qty > 0){
                                    // dd($pd->sizes[$key]->size_extra_qty);
                                    $st_total_plies = $cutMarkSet[$key]['qty']??0;
                                    $sizeQty = $pd->sizes[$key]->size_extra_qty;
                                    if($sizeQty >= $st_total_plies){
                                        $stQty = $st_total_plies;
                                        $st_total_plies = 0;
                                        $cutMarkSet[$key]['qty'] = 0;
                                    }elseif($sizeQty < $st_total_plies){
                                        $stQty = $sizeQty;
                                        $st_total_plies = $st_total_plies - $sizeQty;
                                        $cutMarkSet[$key]['qty'] = $st_total_plies;
                                    }else{
                                        $stQty = $st_total_plies - $sizeQty;
                                        $st_total_plies = $stQty;
                                        $cutMarkSet[$key]['qty'] = $st_total_plies;
                                    }

                                    $checkStQty = $stQty;
                                    if(isset($cutMarkSet[$key]['shades'])){
                                        foreach ($cutMarkSet[$key]['shades'] as $skey => $sh) {
                                            if($sh['shade_qty'] == 0 || $checkStQty == 0){
                                                continue;
                                            }
                                            if($sh['shade_qty'] >= $checkStQty){
                                                $shaData = [
                                                    'shade_no' => $sh['shade_no'],
                                                    'shade_qty' => $checkStQty
                                                ];
                                                $cutMarkSet[$key]['shades'][$skey]['shade_qty'] = $sh['shade_qty']-$checkStQty;
                                                $checkStQty = 0;
                                                // break;
                                            }else{
                                                $shaData = [
                                                    'shade_no' => $sh['shade_no'],
                                                    'shade_qty' => $sh['shade_qty']
                                                ];
                                                $checkStQty = $checkStQty - $sh['shade_qty'];
                                                $cutMarkSet[$key]['shades'][$skey]['shade_qty'] = 0;
                                            }
                                            $divSize = $shaData['shade_qty'] > 0 && $maxSize > 0 && ($shaData['shade_qty'] > $maxSize)?(int)ceil($shaData['shade_qty']/$maxSize):1;
                                            // dd($divSize);
                                            if($divSize > 1){
                                                $bundleTQty = $shaData['shade_qty'];
                                                for ($i=0; $i < $divSize; $i++) {
                                                    if($bundleTQty >= $maxSize){
                                                        $bundleQty = $maxSize;
                                                        $bundleTQty -= $maxSize;
                                                    }else{
                                                        $bundleQty = $bundleTQty;
                                                        $bundleTQty = 0;
                                                    }
                                                    $bundles[] = [
                                                        'shade_no' => $sh['shade_no'],
                                                        'shade_qty' => $bundleQty
                                                    ];
                                                }
                                            }else{
                                                $bundles[] = [
                                                    'shade_no' => $shaData['shade_no'],
                                                    'shade_qty' => $shaData['shade_qty']
                                                ];
                                            }
                                            $shades[] = $shaData;
                                        }
                                    }
                                    $pd->sizes[$key]->size_extra_qty -= $stQty;
                                }
                            }

                            if(in_array($q->id, $cutMarkerIds->toArray())){
                                $sizes[$key]->cut_marker_qty += $stQty??0;
                            }
                            $shade_wise_qty = '';
                            foreach ($shades as $sk => $value) {
                                // $shade_wise_qty .= 'Shade - '.$value['shade_no'].'; qty - '.$value['shade_qty'].',';
                                if($sk == 0){
                                    $shade_wise_qty .= $value['shade_no'].' - '.$value['shade_qty'];
                                }else{
                                    $shade_wise_qty .= ','.$value['shade_no'].' - '.$value['shade_qty'];
                                }
                            }
                            $pozsize = [
                                'size_index' => $key,
                                'qty' => $stQty,
                                // 'size_no' => $pd->sizes[$key]->size_no??'',
                                // 'inseam' => $pd->sizes[$key]->inseam??'',
                                'actual_size' => $pd->sizes[$key]->actual_size??'',
                                'shades' => $shades,
                                'bundles' => $bundles,
                                'ratio' => $cutMarkSet[$key]['ratio']??null,
                                'shade_wise_qty' => $shade_wise_qty
                            ];
                            $po_sizes[] = $pozsize;
                        }
                        // dd($po_sizes);
                        if(collect($po_sizes)->sum('qty') > 0){
                            $poz->sizes = $po_sizes;
                            $poz->po_qty = collect($po_sizes)->sum('qty');
                            $q->po[] = $poz;
                        }
                    }
                    $q->total_qty = collect($q->po)->sum('po_qty')??0;
                    $q->total_po = count($q->po);
                    // $q->total_po = 1;
                    return $q;
                });
            $markerRecode = collect($markerRecode)->whereIn('id', $cutMarkerIds);*/
            // dd($sizes, $markerRecode);
            $sizeColspan = [];
            if(count($sizeCategory) > 1){
                $sizeColspan = collect($inseam)->groupBy('size_category', true)->map(function($q){
                    return $q->sum('colspan')??1;
                });
            }

            $data['total_cut_qty'] = collect($sizes)->sum('cut_marker_qty')??0;
            $data['total_plies'] = collect($markerRecode)->sum('st_total_plies')??0;
            $data['master'] = $master_data;
            $data['inseams'] = $inseam;
            $data['sizes'] = $sizes;
            $data['po_sizes'] = $po;
            $data['markers'] = $markerRecode;
            $data['size_category'] = $sizeCategory;
            $data['size_colspan'] = $sizeColspan;
            $data['type'] = 'success';

            /*if($request->has('excel') && $request->excel == 'download')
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
            }*/
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }

    private function truncateString($string, $length = 17) {
        if (strlen($string) > $length) {
            return substr($string, 0, $length).'.';
        }
        return $string;
    }

    public function cutBundleOld(Request $request)
    {
        $data['status'] = 'error';
        DB::beginTransaction();
        try {

            $style = $request->style;

            $cutPlanMaster = CutPlanMaster::findOrFail($request->cmp_id);
            $os_order_ids = collect($cutPlanMaster->order_data)->pluck('os_order_id')->unique()->all();

            // $makerStatement = $request->cut['markers'];
            $markersData = $request->cut;
            // $poData = $request->po;
            $poData = collect($request->po)->map(function($q){
                $q['sizes'] = collect($q['sizes'])->map(function($p){
                    return (object) $p;
                })->keyBy('size_index');
                return $q;
            });
            // $cut_no = $request->cut_no;
            // $cp_marker_id= $request->cut['cp_marker_id'];
            // $cutSizes = array_column($request->sizes, 'sizes','cpm_id');
            // dd($cutSizes, $request->sizes);

            /*$markerSize= collect($request->sizes)->map(function($cm){
                // dump($cm);
                $cm_size = (object)[];
                $cm_size->id = $cm['id'];
                $cm_size->sizes = $cm['sizes'];
                return $cm_size;
            })->keyBy('id');*/

            $makerStatement = [];
            foreach ($markersData as $key => $cutMarker) {
                if(count($makerStatement) == 0){
                    $makerStatement = $cutMarker['markers'];
                }else{
                    $makerStatement = array_merge($makerStatement, $cutMarker['markers']);
                }
            }
            $makerStatement = collect($makerStatement)->sortBy('id')->values()->toArray();

            if(!isset($request->max_bundle_size) || $request->max_bundle_size == null || $request->max_bundle_size == ''){
                $data['message'] = "Max bundle size not set, please reload the page and try again!";
                return response()->json($data);
            }

            $maxSize = $request->max_bundle_size;
            $parts = DB::table('mbm_production.bundle_parts')
                ->where([['stl_id',$style['stl_id']],['status',1]])
                ->select('id', 'name')
                ->orderBy('id', 'asc')
                ->get();
            if(!$parts->isEmpty())
            {
                $cpmIds = array_unique(array_column($makerStatement, 'cp_marker_id'));

                $markerSize = DB::table('mbm_production.cut_plan_marker_statement_size')
                    ->whereIn('cp_marker_id', $cpmIds)
                    ->get();
                $markerSize = collect($markerSize)->groupBy('cp_marker_st_id', true)
                    ->map(function($q){
                        // return $q->keyBy('size_index');
                        return $q->pluck('cut_qty', 'size_index');
                    });

                // dd($markerSize);
                $sizeWiseRecode = [];
                // $style = $request->style;
                // dd($style);
                // dd($makerStatement);
                $markerRecode = collect($makerStatement)
                    ->map(function($q)use($poData, $markerSize, $maxSize, $sizeWiseRecode, $style,$cutPlanMaster,$os_order_ids){
                        $q = (object) $q;
                        $q->cut_marker = $q->cut_no.$q->st_marker_no;
                        // $q->shades = array_values(json_decode($q->shades, true));
                        $cutShadeList = $q->shades;
                        $initialSizeShade = [];
                        $checkInital = collect($cutShadeList)->where('initial_status', true)->all();
                        if(count($checkInital) > 0){
                            foreach ($cutShadeList as $key => $ssList) {
                                if(isset($ssList['initial_status'])){
                                    foreach ($ssList['initial_sizes'] as $key => $ssl) {
                                        $initialSizeShade[$ssl] = [
                                           'shade_no' => $ssList['shade_no'],
                                           'shade_qty' => $ssList['shade_qty'],
                                        ];
                                    }

                                }
                            }
                        }
                        $cutMark = $markerSize[$q->id]??'';
                        // dd($initialSizeShade);
                        $cutMarkSet = [];
                        foreach ($cutMark as $key => $cut) {
                            $cvalue = 0;
                            $tCut = (int)$cut;
                            $keyWiseAddit = [];
                            $countryAddit = [];
                            // addition data
                            foreach ($q->shades as $checkAdd) {
                                if((isset($checkAdd['initial_sizes']) && count($checkAdd['initial_sizes']) > 0) || (isset($checkAdd['countries']) && count($checkAdd['countries']) > 0)){
                                    if(isset($checkAdd['initial_sizes']) && count($checkAdd['initial_sizes']) > 0){
                                        foreach ($checkAdd['initial_sizes'] as $initSize) {
                                            $keyWiseAddit[$initSize][$checkAdd['shade_no']] = [
                                                'country' => $checkAdd['countries']??null,
                                                'qty' => $checkAdd['shade_qty']

                                            ];
                                        }
                                    }elseif(isset($checkAdd['countries']) && count($checkAdd['countries']) > 0){
                                        foreach ($checkAdd['countries'] as $initCnt) {
                                            $countryAddit[$initCnt][$checkAdd['shade_no']] = $checkAdd['shade_qty'];
                                        }
                                    }
                                }
                            }
                            if($tCut > 0){
                                $cvalue = ($tCut * $q->st_total_plies);
                                $cutShades = [];
                                if($tCut > 1){
                                    // $cutShades = array_merge(...array_fill(0, $tCut, array_merge($q->shades)));
                                    for ($i=0; $i < $tCut; $i++) {
                                        foreach ($q->shades as $sk => $value) {
                                            $value['ratio'] = $i+1;
                                            if(isset($value['initial_status']) && $value['initial_status'] == true && $value['ratio'] > 1){
                                                continue;
                                            }
                                            if(count($initialSizeShade) > 0 && in_array($key, array_keys($initialSizeShade)) && !isset($value['initial_status']) && $value['ratio'] == 1){
                                                $checkIni = $initialSizeShade[$key]??'';
                                                if($checkIni != '' && $checkIni['shade_no'] == $value['shade_no'] && empty($checkIni['country'])){
                                                    $value['shade_qty'] -= $checkIni['shade_qty'];
                                                }
                                            }
                                            $cutShades[] = $value;
                                        }
                                    }
                                }else{
                                    foreach ($q->shades as $sk => $value) {
                                        $value['ratio'] = 1;
                                        if(count($initialSizeShade) > 0 && in_array($key, array_keys($initialSizeShade)) && !isset($value['initial_status'])){
                                            $checkIni = $initialSizeShade[$key]??'';
                                            if($checkIni != '' && $checkIni['shade_no'] == $value['shade_no'] && empty($checkIni['country'])){
                                                $value['shade_qty'] -= $checkIni['shade_qty'];
                                            }
                                        }
                                        $cutShades[] = $value;
                                    }
                                }
                                $cutMarkSet[$key] = ['qty'=>$cvalue, 'ratio'=>$tCut, 'shades'=> $cutShades];
                                /*foreach ($cutMarkSet[$key]['shades'] as $kse => $mainShade) {
                                    if(!empty($mainShade['initial_status']) || !empty($mainShade['countries'])){
                                        continue;
                                    }
                                    // check initial set size
                                    if(isset($keyWiseAddit[$key]) && isset($keyWiseAddit[$key][$mainShade['shade_no']])){
                                        $checkInitialData = $keyWiseAddit[$key][$mainShade['shade_no']];
                                        if($checkInitialData['country'] == null){
                                            dd($cutMarkSet[$key]['shades'][$kse]['shade_qty'], $checkInitialData['qty']);
                                            $cutMarkSet[$key]['shades'][$kse]['shade_qty'] = $cutMarkSet[$key]['shades'][$kse]['shade_qty'] - (int)($checkInitialData['qty']??0);
                                        }
                                    }
                                }
                                dd($cutMarkSet[$key]);*/
                            }else{
                                $cutMarkSet[$key] = ['qty'=>$cvalue, 'ratio'=>$cut];
                            }
                        }

                        foreach ($poData as $pd) {
                            $pd = (object) $pd;
                            $poz = [];
                            $poz = clone $pd;
                            unset($poz->sizes);
                            $po_sizes = [];
                            foreach ($cutMark as $key => $value) {
                                $stQty = 0;
                                $shades = [];
                                $bundles = [];
                                if((int)$value > 0){
                                    // dd($key, $value, $pd->sizes[$key]);
                                    if(isset($pd->sizes[$key]->size_extra_qty) && $pd->sizes[$key]->size_extra_qty > 0){
                                        // dd($pd->sizes[$key]['size_extra_qty']);
                                        $st_total_plies = $cutMarkSet[$key]['qty']??0;
                                        $sizeQty = $pd->sizes[$key]->size_extra_qty;
                                        if($sizeQty >= $st_total_plies){
                                            $stQty = $st_total_plies;
                                            $st_total_plies = 0;
                                            $cutMarkSet[$key]['qty'] = 0;
                                        }elseif($sizeQty < $st_total_plies){
                                            $stQty = $sizeQty;
                                            $st_total_plies = $st_total_plies - $sizeQty;
                                            $cutMarkSet[$key]['qty'] = $st_total_plies;
                                        }else{
                                            $stQty = $st_total_plies - $sizeQty;
                                            $st_total_plies = $stQty;
                                            $cutMarkSet[$key]['qty'] = $st_total_plies;
                                        }

                                        $checkStQty = $stQty;

                                        if(isset($cutMarkSet[$key]['shades'])){
                                            foreach ($cutMarkSet[$key]['shades'] as $skey => $sh) {
                                                if($sh['shade_qty'] == 0 || $checkStQty == 0){
                                                    continue;
                                                }

                                                if(isset($sh['initial_status']) && $sh['initial_status'] == true && !in_array($key, $sh['initial_sizes'])){
                                                    continue;
                                                }

                                                if (!empty($sh['initial_status']) && in_array($key, $sh['initial_sizes']) && !empty($sh['countries']) && !in_array($pd->country, $sh['countries'])) {
                                                    continue;
                                                }

                                                if (!empty($sh['countries']) && !in_array($pd->country, $sh['countries'])) {
                                                    continue;
                                                }

                                                if($sh['shade_qty'] >= $checkStQty){
                                                    $shaData = [
                                                        'shade_no' => $sh['shade_no'],
                                                        'shade_qty' => $checkStQty,
                                                        'shade_remarks' => $sh['shade_remarks'],
                                                        'ratio' => $sh['ratio'],
                                                        'initial_status' => $sh['initial_status']??false,
                                                    ];
                                                    $cutMarkSet[$key]['shades'][$skey]['shade_qty'] = $sh['shade_qty']-$checkStQty;
                                                    $checkStQty = 0;
                                                }else{
                                                    $shaData = [
                                                        'shade_no' => $sh['shade_no'],
                                                        'shade_qty' => $sh['shade_qty'],
                                                        'shade_remarks' => $sh['shade_remarks'],
                                                        'ratio' => $sh['ratio'],
                                                        'initial_status' => $sh['initial_status']??false,
                                                    ];
                                                    $checkStQty = $checkStQty - $sh['shade_qty'];
                                                    $cutMarkSet[$key]['shades'][$skey]['shade_qty'] = 0;
                                                }
                                                $divSize = $shaData['shade_qty'] > 0 && $maxSize > 0 && ($shaData['shade_qty'] > $maxSize)?(int)ceil($shaData['shade_qty']/$maxSize):1;

                                                if($divSize > 1){
                                                    $bundleTQty = $shaData['shade_qty'];
                                                    for ($i=0; $i < $divSize; $i++) {
                                                        if($bundleTQty >= $maxSize){
                                                            $bundleQty = $maxSize;
                                                            $bundleTQty -= $maxSize;
                                                        }else{
                                                            $bundleQty = $bundleTQty;
                                                            $bundleTQty = 0;
                                                        }
                                                        $bundles[] = [
                                                            'shade_no' => $sh['shade_no'],
                                                            'shade_qty' => $bundleQty,
                                                            'shade_remarks' => $sh['shade_remarks'],
                                                            'ratio' => $sh['ratio'],
                                                            'bundle_qty' => $stQty,
                                                            'actual_size' => $pd->sizes[$key]->actual_size??'',
                                                            'po_no' => $pd->po_no,
                                                            'po_id' => $pd->po_id,
                                                            'delivery_dt'=>$pd->delivery_dt,
                                                            'clr_name'=>$style['clr_name'],
                                                            'initial_status'=>$sh['initial_status']??false,
                                                        ];
                                                    }
                                                }else{
                                                    $bundles[] = [
                                                        'shade_no' => $shaData['shade_no'],
                                                        'shade_qty' => $shaData['shade_qty'],
                                                        'shade_remarks' => $shaData['shade_remarks'],
                                                        'ratio' => $shaData['ratio'],
                                                        'bundle_qty' => $stQty,
                                                        'actual_size' => $pd->sizes[$key]->actual_size??'',
                                                        'po_no' => $pd->po_no,
                                                        'po_id' => $pd->po_id,
                                                        'delivery_dt'=>$pd->delivery_dt,
                                                        'clr_name'=>$style['clr_name'],
                                                        'initial_status'=>$shaData['initial_status']??false,
                                                    ];
                                                }
                                                $shades[] = $shaData;
                                            }
                                        }
                                        // dd($pd->sizes[$key]->size_extra_qty, $stQty);
                                        $pd->sizes[$key]->size_extra_qty -= $stQty;
                                    }
                                }
                                $shade_wise_qty = '';
                                foreach ($shades as $sk => $value) {
                                    // $shade_wise_qty .= 'Shade - '.$value['shade_no'].'; qty - '.$value['shade_qty'].',';
                                    if($sk == 0){
                                        $shade_wise_qty .= $value['shade_no'].' - '.$value['shade_qty'];
                                    }else{
                                        $shade_wise_qty .= ','.$value['shade_no'].' - '.$value['shade_qty'];
                                    }
                                }
                                $pozsize = [
                                    'size_index' => $key,
                                    'qty' => $stQty,
                                    // 'size_no' => $pd->sizes[$key]->size_no??'',
                                    // 'inseam' => $pd->sizes[$key]->inseam??'',
                                    'actual_size' => $pd->sizes[$key]->actual_size??'',
                                    'shades' => $shades,
                                    'bundles' => $bundles,
                                    'ratio' => $cutMarkSet[$key]['ratio']??null,
                                    'shade_wise_qty' => $shade_wise_qty
                                ];
                                $sizeWiseRecode[$key][] = array_merge($pozsize, ['po_id'=>$pd->po_id,'po_no'=>$pd->po_no,'country'=>$pd->country, 'delivery_dt'=>$pd->delivery_dt]);
                                /*if($stQty > 0){
                                    $sizeWiseRecode[$key][] = array_merge($pozsize, ['po_id'=>$pd->po_id,'po_no'=>$pd->po_no,'country'=>$pd->country, 'delivery_dt'=>$pd->delivery_dt]);
                                }*/

                                $po_sizes[] = $pozsize;
                            }
                            // dd($po_sizes);
                            if(collect($po_sizes)->sum('qty') > 0){
                                $poz->sizes = $po_sizes;
                                $poz->po_qty = collect($po_sizes)->sum('qty');
                                // $q->po[] = $poz;
                            }
                        }
                        $q->size_po = $sizeWiseRecode;
                        // $q->total_po = count($q->po);
                        return $q;
                    });
                // dd($markerRecode, $request->cutting_id);
                $markerRecode = collect($markerRecode)->where('id', $request->cutting_id);
                // dd($markerRecode);
                if(isset($request->start_ply) && isset($request->bundle_no) && (int)$request->start_ply > 0 && (int)$request->bundle_no > 0){
                    $bundleNo = (int)$request->bundle_no;
                    $startNo = (int)$request->start_ply;
                }else{
                    if(count($os_order_ids) > 0)
                    {
                        $bundle_cut = BundleCutMaster::where([ 'stl_id' => $style['stl_id'], 'order_id' => is_array($style['order_id']) ? rtrim(implode(',',$style['order_id']),',') : $style['order_id'],'os_order_id' => rtrim(implode(',',$os_order_ids),','), 'po_remarks'=> $style['clr_name']])->orderByDesc('id')->first();
                    }else{
                        $bundle_cut = BundleCutMaster::where([ 'stl_id' => $style['stl_id'], 'order_id' => is_array($style['order_id']) ? rtrim(implode(',',$style['order_id']),',') : $style['order_id'], 'po_remarks'=> $style['clr_name']])->orderByDesc('id')->first();
                    }

                    if($bundle_cut != null){
                        $bc_size_shade = BundleCutSizeShade::where('bcm_id',$bundle_cut->id)->orderByDesc('id')->first();
                    }else{
                        $bc_size_shade = null;
                    }

                    $bundleNo = $bc_size_shade ? $bc_size_shade->bundle_no + 1 : 1;
                    $startNo = $bc_size_shade ? $bc_size_shade->end_ply + 1 : 1;
                }

                $stl_remarks = $this->truncateString($cutPlanMaster->gsl_style ? $cutPlanMaster->gsl_style : $style['stl_no']).' (Q#'.$style['order_qty'].') '.$style['se_name'];
                $counter = 0;
                // dd($bundleNo, $startNo, $markerRecode);

                $cutMarkerSizeIds = [];

                foreach ($markerRecode as $key => $marker) {
                    $flag = false;
                    if(count($os_order_ids) > 0)
                    {
                        $os_order_id = rtrim(implode(',',$os_order_ids),',');
                        $flag = BundleCutMaster::where([
                        'cut_no'=> $marker->cut_no.$marker->st_marker_no,
                        'st_marker_id'=> $marker->id,
                        'stl_id' => $style['stl_id'],
                        'order_id' => is_array($style['order_id']) ? rtrim(implode(',',$style['order_id']),',') : $style['order_id'],
                        'os_order_id' => $os_order_id
                        ])->exists();

                        $orders = $cutPlanMaster->order_data;
                    }else{
                        $flag = BundleCutMaster::where([
                        'cut_no'=> $marker->cut_no.$marker->st_marker_no,
                        'st_marker_id'=> $marker->id,
                        'stl_id' => $style['stl_id'],
                        'order_id' => is_array($style['order_id']) ? rtrim(implode(',',$style['order_id']),',') : $style['order_id']])->exists();

                         $orders = DB::table('mr_order_entry')->whereIn('order_id',$style['order_id'])
                        ->select('order_id','order_code','order_qty')
                        ->get()->toArray();
                    }
                    if(!$flag)
                    {
                        $patternInfo = !empty($marker->st_pattern)?',P#'.$marker->st_pattern:null;
                        $body = "(SG#$marker->shrinkage)".$patternInfo;
                        $color = $style['clr_name'];
                        $code = date('Ymd');
                        $code_data = BundleCutMaster::where('code','LIKE',"%{$code}%")->orderByDesc('id')->first();

                        if($code_data)
                        {
                            $code_no = explode($code,$code_data->code);
                            $code = $code.($code_no[1]+1);
                        }else{
                            $code = $code.'1';
                        }

                        $master_data = BundleCutMaster::create([
                            'code' => $code,
                            'cut_no'=> $marker->cut_no.$marker->st_marker_no,
                            'cpm_id'=> $request->cmp_id,
                            'st_marker_id'=> $marker->id,
                            'stl_id' => $style['stl_id'],
                            'order_id' => is_array($style['order_id']) ? rtrim(implode(',',$style['order_id']),',') : $style['order_id'],
                            'os_order_id' => count($os_order_ids) > 0 ? rtrim(implode(',',$os_order_ids),',') : null,
                            // 'po_id' => $po->po_id,
                            'stl_remarks' => $stl_remarks,
                            'po_remarks' => $color,
                            'body' => $body,
                            'start_no' => $startNo,
                            'bundle_start_no' => $bundleNo,
                            'bundle_category' => $request->bundle_category,
                            'parts' => json_encode($parts),
                            'order_data' => json_encode($orders),
                            'created_by' => auth()->user()->id
                        ]);
                        $size_shade_data = [];
                        // dd(collect($marker->size_po[8])->where('qty', '>', 0));
                        // if($request->bundle_category == 2){}
                        // dd($marker->size_po);
                        foreach ($marker->size_po as $size) {
                            $ratio = collect($size)->first()['ratio'];
                            if($ratio == null){
                                continue;
                            }
                            $shades_data = [];
                            $sizeData = collect($size)->where('qty', '>', 0);
                            if($request->bundle_category == 2){
                                $shadesSizeData = [];
                                if(count($sizeData) > 0){
                                    $bundles = array_column($sizeData->toArray(), 'bundles');
                                    if(count($bundles) > 0){
                                        $bundles = array_reduce($bundles, 'array_merge', array());

                                        $groupBundle = collect($bundles)->groupBy('initial_status', true);
                                        $dataMergeGroup = [];
                                        foreach ($groupBundle as $key => $value) {
                                            if($key == 1){
                                                if(count($dataMergeGroup) == 0){
                                                    $dataMergeGroup = $value->toArray();
                                                }else{
                                                    $dataMergeGroup = array_merge($dataMergeGroup, $value->toArray());
                                                }
                                            }else{
                                                $valueGroup = collect($value)->groupBy('ratio', true)->sortBy('ratio');
                                                foreach ($valueGroup as $key1 => $v) {
                                                    $v = collect($v)->sortByDesc('shade_qty');
                                                    if(count($dataMergeGroup) == 0){
                                                        $dataMergeGroup = $v->toArray();
                                                    }else{
                                                        $dataMergeGroup = array_merge($dataMergeGroup, $v->toArray());
                                                    }
                                                }
                                            }
                                        }
                                        $shadeWiseMerge = [];
                                        $lastShade = '';
                                        $s = 0;
                                        foreach ($bundles as $key => $value) {
                                            $checkValue = $value['shade_no'].$value['ratio'].$value['initial_status'].$value['shade_remarks'];
                                            if ($checkValue !== $lastShade) {
                                                $s++;
                                                // $lastShade = $value['shade_no'].$value['shade_remarks'];
                                                $lastShade = $value['shade_no'].$value['ratio'].$value['initial_status'].$value['shade_remarks'];
                                            }
                                            $shadeWiseMerge[$s][] = $value;
                                        }

                                        foreach ($shadeWiseMerge as $skey => $shade_data) {
                                            $shadSizeData = $this->shadeWiseDataFormat($shade_data, $maxSize, $shades_data);
                                            $shadSizeFirst = array_values($shadSizeData)[0];
                                            $bundle_qty = collect($shadSizeData)->sum('shade_qty');
                                            $total_bundle = count($shadSizeData);
                                            if(in_array(strtoupper($shadSizeFirst['actual_size']), ['ECH', 'CH', 'G', 'EG', 'EEG'])){
                                                $actualSize = $this->spanishSizeReplace(strtoupper($shadSizeFirst['actual_size']));
                                            }else{
                                                $actualSize = $shadSizeFirst['actual_size'];
                                            }

                                            $size_data = BundleCutSize::create([
                                                'bcm_id' => $master_data->id,
                                                'size_no' => $actualSize,
                                                'no_of_size' => $shadSizeFirst['ratio'],
                                                'bundle_qty' => $bundle_qty,
                                                'total_bundle' => $total_bundle,
                                                'qty' => $bundle_qty,
                                                'po_id' => null,
                                                'created_by' => auth()->user()->id
                                            ]);
                                            foreach ($shadSizeData as $shade) {
                                                if(count($shade['po_info']) == 1){
                                                    $poId = array_values($shade['po_info'])[0]['po_id']??null;
                                                }else{
                                                    $poId = null;
                                                }
                                                $shade_data = BundleCutShade::create([
                                                    'bcm_id' => $master_data->id,
                                                    'qty' => $shade['shade_qty'],
                                                    'shade' => $shade['shade_no'],
                                                    'shade_remarks' => isset($shade['shade_remarks']) ? $shade['shade_remarks'] : '',
                                                    'bc_size_id' => $size_data->id,
                                                    'po_id' => $poId,
                                                    'delivery_dt' => null,
                                                ]);

                                                $size_shade_data[] = [
                                                    'bcm_id' => $master_data->id,
                                                    'bc_size_id' => $size_data->id,
                                                    'bc_shade_id' => $shade_data->id,
                                                    'po_id' => $poId,
                                                    'bundle_category' => $request->bundle_category,
                                                    'po_info' => json_encode($shade['po_info']),
                                                    'bundle_no' => (int) $bundleNo,
                                                    'start_ply' => (int) $startNo,
                                                    'end_ply' => (int) ($startNo+ ($shade['shade_qty'] -1)),
                                                    'size_group' => $shade['ratio'],
                                                    'created_at' => date('Y-m-d H:i:s'),
                                                ];
                                                $bundleNo++;
                                                $startNo = (int) $startNo+$shade['shade_qty'];
                                            }
                                        }
                                    }
                                }
                            }else{
                                foreach ($size as $key => $item) {
                                    if((int)$item['qty'] == 0){
                                        continue;
                                    }
                                    $bundle_qty = collect($item['bundles'])->sum('shade_qty');
                                    $total_bundle = collect($item['bundles'])->count();
                                    if(in_array(strtoupper($item['actual_size']), ['ECH', 'CH', 'G', 'EG', 'EEG'])){
                                        $itemActualSize = $this->spanishSizeReplace(strtoupper($item['actual_size']));
                                    }else{
                                        $itemActualSize = $item['actual_size'];
                                    }

                                    $size_data = BundleCutSize::create([
                                        'bcm_id' => $master_data->id,
                                        'size_no' => $itemActualSize,
                                        'no_of_size' => $item['ratio'],
                                        'bundle_qty' => $bundle_qty,
                                        'total_bundle' => $total_bundle,
                                        'qty' => $item['qty'],
                                        'po_id' => $item['po_id'],
                                        'created_by' => auth()->user()->id
                                    ]);
                                    foreach ($item['bundles'] as $shade) {
                                        $shade_data = BundleCutShade::create([
                                            'bcm_id' => $master_data->id,
                                            'qty' => $shade['shade_qty'],
                                            'shade' => $shade['shade_no'],
                                            'shade_remarks' => isset($shade['shade_remarks']) ? $shade['shade_remarks'] : '',
                                            'bc_size_id' => $size_data->id,
                                            'po_id' => $item['po_id'],
                                            'delivery_dt' => $item['delivery_dt'],
                                        ]);
                                        // $shades_data[] = collect($shade_data)->only(["id","bcm_id", "qty", "shade","po_id","bc_size_id"])->all();
                                        $size_shade_data[] = [
                                            'bcm_id' => $master_data->id,
                                            'bc_size_id' => $size_data->id,
                                            'bc_shade_id' => $shade_data->id,
                                            'po_id' => $item['po_id'],
                                            'bundle_no' => (int) $bundleNo,
                                            'start_ply' => (int) $startNo,
                                            'end_ply' => (int) ($startNo+ ($shade['shade_qty'] -1)),
                                            'size_group' => $shade['ratio'],
                                            'created_at' => date('Y-m-d H:i:s'),
                                        ];
                                        $bundleNo++;
                                        $startNo = (int) $startNo+$shade['shade_qty'];

                                    }
                                }
                            }
                        }

                        if(count($size_shade_data) > 0){
                            BundleCutSizeShade::insert($size_shade_data);
                        }
                        $records = DB::table('mbm_production.bundle_cut_size_shade AS csz')
                            ->select('csz.id','s.shade','sz.size_no as size','csz.size_group','csz.bundle_no', 'csz.start_ply',
                            'csz.end_ply', 's.qty', DB::raw("CONCAT(sz.size_no,'_',csz.size_group) as sg"))
                            ->join('mbm_production.bundle_cut_shade AS s', 's.id', 'csz.bc_shade_id')
                            ->join('mbm_production.bundle_cut_size AS sz', 'sz.id', 'csz.bc_size_id')
                            ->where('csz.bcm_id', $master_data->id)
                            ->get()->groupBy('sg');
                            $slip_data = [];

                        foreach ($records as $key => $record) {
                            foreach ($record as $value) {
                                foreach ($parts as $part) {
                                    $slip_data[] = [
                                        "bcm_id" => $master_data->id,
                                        "part" => $part->name,
                                        "bcss_id" => $value->id,
                                    ];
                                }
                            }
                        }

                        $numberOfZeros = 7;

                        foreach (collect($slip_data)->chunk(100) as $sdata) {
                            foreach ($sdata as $value) {
                                $slip = BundleCutSlip::create([
                                    'bcm_id' => $value['bcm_id'],
                                    'bcss_id' => $value['bcss_id'],
                                    'part' => $value['part'],
                                    'created_by' => auth()->user()->id
                                ]);
                                if($slip)
                                {
                                    $barcode = (int) date('ym').str_pad($slip->id, ($numberOfZeros - strlen($slip->id))  + strlen($slip->id), '0', STR_PAD_LEFT);
                                    BundleCutSlip::find($slip->id)->update(['barcode'=>$barcode]);
                                    $counter++;
                                }
                            }
                        }
                        CutPlanMarkerStatement::findOrFail($marker->id)->lockForUpdate()->update(['lock_status'=>1]);
                    }
                    $cutMarkerSizeIds[] = $marker->cp_marker_id;
                }

                if($counter > 0)
                {
                    // CutPlanMarker::whereIn('id',$cutMarkerSizeIds)->update(['bg_lock_status' => 1]);
                    DB::commit();
                    $data['status'] = 'success';
                    $data['message'] = 'Bundle record generated Successfully';
                }else{
                    DB::rollback();
                    $data['message'] = 'Failed to generate bundle records!';
                    return response()->json($data);
                }
            }else{
                DB::rollBack();
                $data['message'] = "This style parts library data is not available!";
            }
        } catch (\Throwable $th) {
            DB::rollBack();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    public function getPoSizeNoWiseQty($cpmId)
    {
        $getBundle = DB::table('mbm_production.bundle_cut_size_shade as csz')
            ->select(
                'csz.bundle_category', 'csz.po_info', 'csz.po_id', 's.qty', 'm.cpm_id', 'bcs.size_no'
            )
            ->join('mbm_production.bundle_cut_master AS m', 'm.id', '=', 'csz.bcm_id')
            ->join('mbm_production.bundle_cut_shade AS s', 's.id', '=', 'csz.bc_shade_id')
            ->leftJoin('mbm_production.bundle_cut_size AS bcs', 'csz.bc_size_id', '=', 'bcs.id')
            ->where('m.cpm_id', $cpmId)
            ->get();

        $poData = [];

        foreach ($getBundle as $bundle) {
            $sizeNo = $bundle->size_no ?? 'unknown_size'; // Handle null size_no
            if ($bundle->bundle_category == 1) {
                // Ensure indexes are initialized
                if (!isset($poData[$bundle->po_id][$sizeNo])) {
                    $poData[$bundle->po_id][$sizeNo] = 0;
                }
                $poData[$bundle->po_id][$sizeNo] += $bundle->qty;

            } else {
                $decoded = json_decode($bundle->po_info);
                if (is_array($decoded)) {
                    foreach ($decoded as $po) {
                        if (!isset($poData[$po->po_id][$sizeNo])) {
                            $poData[$po->po_id][$sizeNo] = 0;
                        }
                        $poData[$po->po_id][$sizeNo] += $po->qty;
                    }
                }
            }
        }

        return $poData;
    }

    public function cutBundle(Request $request)
    {
        $data['status'] = 'error';
        DB::beginTransaction();
        try {
            // dd($request->all());
            $style = $request->style;

            $cutPlanMaster = CutPlanMaster::findOrFail($request->cmp_id);
            $os_order_ids = collect($cutPlanMaster->order_data)->pluck('os_order_id')->unique()->all();

            // $makerStatement = $request->cut['markers'];
            $markersData = $request->cut;
            // $poData = $request->po;
            // get already po size qty allocate
            $getBundlePo = $this->getPoSizeNoWiseQty($request->cmp_id);
            // dd($getBundlePo);
            $poData = collect($request->po)->map(function($q)use($getBundlePo){
                $poId = $q['po_id'];
                $q['sizes'] = collect($q['sizes'])->map(function($p)use($getBundlePo, $poId){
                    $actualSize = $p['actual_size'];
                    if($actualSize !== null && !empty($getBundlePo[$poId]) && !empty($getBundlePo[$poId][$actualSize])) {
                        $adjustedQty = $p['size_extra_qty'] - $getBundlePo[$poId][$actualSize];
                        $p['size_extra_qty'] = max(0, $adjustedQty);
                    }
                    return (object) $p;
                })->keyBy('size_index');
                return $q;
            });

            $bundlePoInfo = json_encode($request->po);
            $makerStatement = [];
            foreach ($markersData as $key => $cutMarker) {
                if(count($makerStatement) == 0){
                    $makerStatement = $cutMarker['markers'];
                }else{
                    $makerStatement = array_merge($makerStatement, $cutMarker['markers']);
                }
            }
            $bcmCode = DB::table('mbm_production.bundle_cut_master')
                ->select('code')
                ->where('cpm_id', $request->cmp_id)
                ->pluck('code');
            $markerStatements = collect($makerStatement);
            if(count($bcmCode) > 0) {
                $markerStatements = $markerStatements->whereNotIn('code', $bcmCode);
            }
            $makerStatement = $markerStatements->sortBy('id')->values()->toArray();
            
            if(!isset($request->max_bundle_size) || $request->max_bundle_size == null || $request->max_bundle_size == ''){
                $data['message'] = "Max bundle size not set, please reload the page and try again!";
                return response()->json($data);
            }

            $maxSize = $request->max_bundle_size;
            $parts = DB::table('mbm_production.bundle_parts')
                ->where([['stl_id',$style['stl_id']],['status',1]])
                ->select('id', 'name')
                ->orderBy('id', 'asc')
                ->get();
            if(count($parts) == 0) {
                DB::rollBack();
                $data['message'] = "This style parts library data is not available!";
                return $data;
            }

            $cpmIds = array_unique(array_column($makerStatement, 'cp_marker_id'));

            $markerSize = DB::table('mbm_production.cut_plan_marker_statement_size')
                ->whereIn('cp_marker_id', $cpmIds)
                ->get();
            $markerSize = collect($markerSize)->groupBy('cp_marker_st_id', true)
                ->map(function($q){
                    // return $q->keyBy('size_index');
                    return $q->pluck('cut_qty', 'size_index');
                });
            // $sizeWiseRecode = [];
            // dd($makerStatement);
            $markerRecode = collect($makerStatement)
                ->map(function($q)use($poData, $markerSize, $maxSize, $style,$cutPlanMaster,$os_order_ids){
                    $sizeWiseRecode = [];
                    $q = (object) $q;
                    $q->cut_marker = $q->cut_no.$q->st_marker_no;
                    $cutShadeList = $q->shades;
                    $initialSizeShade = [];
                    $checkInital = collect($cutShadeList)->where('initial_status', true)->all();
                    if(count($checkInital) > 0){
                        foreach ($cutShadeList as $key => $ssList) {
                            if(isset($ssList['initial_status'])){
                                foreach ($ssList['initial_sizes'] as $key => $ssl) {
                                    $initialSizeShade[$ssl] = [
                                       'shade_no' => $ssList['shade_no'],
                                       'shade_qty' => $ssList['shade_qty'],
                                    ];
                                }

                            }
                        }
                    }
                    $cutMark = $markerSize[$q->id]??'';
                    $cutMarkSet = [];

                    foreach ($cutMark as $key => $cut) {
                        $cvalue = 0;
                        $tCut = (int)$cut;
                        $keyWiseAddit = [];
                        $countryAddit = [];
                        // addition data
                        foreach ($q->shades as $checkAdd) {
                            if((isset($checkAdd['initial_sizes']) && count($checkAdd['initial_sizes']) > 0) || (isset($checkAdd['countries']) && count($checkAdd['countries']) > 0)){
                                if(isset($checkAdd['initial_sizes']) && count($checkAdd['initial_sizes']) > 0){
                                    foreach ($checkAdd['initial_sizes'] as $initSize) {
                                        $keyWiseAddit[$initSize][$checkAdd['shade_no']] = [
                                            'country' => $checkAdd['countries']??null,
                                            'qty' => $checkAdd['shade_qty']

                                        ];
                                    }
                                }elseif(isset($checkAdd['countries']) && count($checkAdd['countries']) > 0){
                                    foreach ($checkAdd['countries'] as $initCnt) {
                                        $countryAddit[$initCnt][$checkAdd['shade_no']] = $checkAdd['shade_qty'];
                                    }
                                }
                            }
                        }
                        $cutQty = $q->st_total_plies;
                        if($tCut > 0){
                            $cvalue = ($tCut * $q->st_total_plies);

                            $cutShades = [];

                            foreach ($q->shades as $sk => $value) {
                                $value['ratio'] = 1;
                                if(count($initialSizeShade) > 0 && in_array($key, array_keys($initialSizeShade)) && !isset($value['initial_status'])){
                                    $oldShadQty = $value['shade_qty'];
                                    $checkIni = $initialSizeShade[$key]??'';
                                    if($checkIni != '' && $checkIni['shade_no'] == $value['shade_no'] && empty($checkIni['country'])){
                                        // dd($value, $checkIni);
                                        $value['shade_qty'] -= $checkIni['shade_qty'];
                                        if($value['shade_qty'] < 0) {
                                            $value['shade_qty'] = $oldShadQty;
                                        }
                                    }
                                }
                                $cutShades[] = $value;
                            }
                            $cutMarkSet[$key][] = ['qty'=>$cutQty, 'ratio'=>$tCut, 'shades'=> $cutShades];
                            if($tCut > 1){
                                $remainCut = $tCut - 1;
                                for ($i=0; $i < $remainCut; $i++) {
                                    $cutShades = [];
                                    foreach ($q->shades as $sk => $value) {
                                        $value['ratio'] = $i+2;
                                        if((isset($value['initial_status']) && $value['initial_status'] == true)){
                                            continue;
                                        }

                                        $cutShades[] = $value;
                                    }
                                    $cutMarkSet[$key][] = ['qty'=>$cutQty, 'ratio'=>$remainCut+1, 'shades'=> $cutShades];
                                }
                            }
                        }else{
                            $cutMarkSet[$key][] = ['qty'=>$cutQty, 'ratio'=>$cut];
                        }
                    }
                    // dd($cutMarkSet);
                    foreach ($poData as $pd) {
                        $pd = (object) $pd;
                        $poz = [];
                        $poz = clone $pd;
                        unset($poz->sizes);
                        $po_sizes = [];
                        foreach ($cutMark as $key => $value) {
                            $cutMarkSetData = $cutMarkSet[$key];
                            foreach ($cutMarkSetData as $shadeKey => $cMsData) {
                                $stQty = 0;
                                $shades = [];
                                $bundles = [];
                                if((int)$value > 0){

                                    if(isset($pd->sizes[$key]->size_extra_qty) && $pd->sizes[$key]->size_extra_qty > 0){

                                        $st_total_plies = $cutMarkSet[$key][$shadeKey]['qty']??0;
                                        $sizeQty = $pd->sizes[$key]->size_extra_qty;
                                        if($sizeQty >= $st_total_plies){
                                            $stQty = $st_total_plies;
                                            $st_total_plies = 0;
                                            $cutMarkSet[$key][$shadeKey]['qty'] = 0;
                                        }elseif($sizeQty < $st_total_plies){
                                            $stQty = $sizeQty;
                                            $st_total_plies = $st_total_plies - $sizeQty;
                                            $cutMarkSet[$key][$shadeKey]['qty'] = $st_total_plies;
                                        }else{
                                            $stQty = $st_total_plies - $sizeQty;
                                            $st_total_plies = $stQty;
                                            $cutMarkSet[$key][$shadeKey]['qty'] = $st_total_plies;
                                        }

                                        $checkStQty = $stQty;

                                        if(isset($cutMarkSet[$key][$shadeKey]['shades'])){
                                            foreach ($cutMarkSet[$key][$shadeKey]['shades'] as $skey => $sh) {
                                                if($sh['shade_qty'] == 0 || $checkStQty == 0){
                                                    continue;
                                                }

                                                if(isset($sh['initial_status']) && $sh['initial_status'] == true && !in_array($key, $sh['initial_sizes'])){
                                                    continue;
                                                }

                                                if (!empty($sh['initial_status']) && in_array($key, $sh['initial_sizes']) && !empty($sh['countries']) && !in_array($pd->country, $sh['countries'])) {
                                                    continue;
                                                }

                                                if (!empty($sh['countries']) && !in_array($pd->country, $sh['countries'])) {
                                                    continue;
                                                }

                                                if($sh['shade_qty'] >= $checkStQty){
                                                    $shaData = [
                                                        'shade_no' => $sh['shade_no'],
                                                        'shade_qty' => $checkStQty,
                                                        'shade_remarks' => $sh['shade_remarks'],
                                                        'ratio' => $sh['ratio'],
                                                        'initial_status' => $sh['initial_status']??false,
                                                    ];
                                                    $cutMarkSet[$key][$shadeKey]['shades'][$skey]['shade_qty'] = $sh['shade_qty']-$checkStQty;
                                                    $checkStQty = 0;
                                                }else{
                                                    $shaData = [
                                                        'shade_no' => $sh['shade_no'],
                                                        'shade_qty' => $sh['shade_qty'],
                                                        'shade_remarks' => $sh['shade_remarks'],
                                                        'ratio' => $sh['ratio'],
                                                        'initial_status' => $sh['initial_status']??false,
                                                    ];
                                                    $checkStQty = $checkStQty - $sh['shade_qty'];
                                                    $cutMarkSet[$key][$shadeKey]['shades'][$skey]['shade_qty'] = 0;
                                                }
                                                $divSize = $shaData['shade_qty'] > 0 && $maxSize > 0 && ($shaData['shade_qty'] > $maxSize)?(int)ceil($shaData['shade_qty']/$maxSize):1;

                                                if($divSize > 1){
                                                    $bundleTQty = $shaData['shade_qty'];
                                                    for ($i=0; $i < $divSize; $i++) {
                                                        if($bundleTQty >= $maxSize){
                                                            $bundleQty = $maxSize;
                                                            $bundleTQty -= $maxSize;
                                                        }else{
                                                            $bundleQty = $bundleTQty;
                                                            $bundleTQty = 0;
                                                        }
                                                        $bundles[] = [
                                                            'shade_no' => $sh['shade_no'],
                                                            'shade_qty' => $bundleQty,
                                                            'shade_remarks' => $sh['shade_remarks'],
                                                            'ratio' => $sh['ratio'],
                                                            'bundle_qty' => $stQty,
                                                            'actual_size' => $pd->sizes[$key]->actual_size??'',
                                                            'po_no' => $pd->po_no,
                                                            'po_id' => $pd->po_id,
                                                            'delivery_dt'=>$pd->delivery_dt,
                                                            'clr_name'=>$style['clr_name'],
                                                            'initial_status'=>$sh['initial_status']??false,
                                                        ];
                                                    }
                                                }else{
                                                    $bundles[] = [
                                                        'shade_no' => $shaData['shade_no'],
                                                        'shade_qty' => $shaData['shade_qty'],
                                                        'shade_remarks' => $shaData['shade_remarks'],
                                                        'ratio' => $shaData['ratio'],
                                                        'bundle_qty' => $stQty,
                                                        'actual_size' => $pd->sizes[$key]->actual_size??'',
                                                        'po_no' => $pd->po_no,
                                                        'po_id' => $pd->po_id,
                                                        'delivery_dt'=>$pd->delivery_dt,
                                                        'clr_name'=>$style['clr_name'],
                                                        'initial_status'=>$shaData['initial_status']??false,
                                                    ];
                                                }
                                                $shades[] = $shaData;
                                            }
                                        }

                                        $pd->sizes[$key]->size_extra_qty -= $stQty;
                                    }
                                }
                                $shade_wise_qty = '';
                                foreach ($shades as $sk => $value) {

                                    if($sk == 0){
                                        $shade_wise_qty .= $value['shade_no'].' - '.$value['shade_qty'];
                                    }else{
                                        $shade_wise_qty .= ','.$value['shade_no'].' - '.$value['shade_qty'];
                                    }
                                }
                                $pozsize = [
                                    'size_index' => $key,
                                    'qty' => $stQty,
                                    // 'size_no' => $pd->sizes[$key]->size_no??'',
                                    // 'inseam' => $pd->sizes[$key]->inseam??'',
                                    'actual_size' => $pd->sizes[$key]->actual_size??'',
                                    'shades' => $shades,
                                    'bundles' => $bundles,
                                    'ratio' => $cutMarkSet[$key][$shadeKey]['ratio']??null,
                                    'shade_wise_qty' => $shade_wise_qty
                                ];
                                $sizeWiseRecode[$key][] = array_merge($pozsize, ['po_id'=>$pd->po_id,'po_no'=>$pd->po_no,'country'=>$pd->country, 'delivery_dt'=>$pd->delivery_dt]);
                                $po_sizes[] = $pozsize;
                            }
                        }
                        // dd($po_sizes);
                        if(collect($po_sizes)->sum('qty') > 0){
                            $poz->sizes = $po_sizes;
                            $poz->po_qty = collect($po_sizes)->sum('qty');
                        }
                    }
                    $q->size_po = $sizeWiseRecode;

                    return $q;
                });

            $markerRecode = collect($markerRecode)->where('id', $request->cutting_id);
            // dd($markerRecode);
            if(isset($request->start_ply) && isset($request->bundle_no) && (int)$request->start_ply > 0 && (int)$request->bundle_no > 0){
                $bundleNo = (int)$request->bundle_no;
                $startNo = (int)$request->start_ply;
            }else{
                if(count($os_order_ids) > 0)
                {
                    $bundle_cut = BundleCutMaster::where([ 'stl_id' => $style['stl_id'], 'order_id' => is_array($style['order_id']) ? rtrim(implode(',',$style['order_id']),',') : $style['order_id'],'os_order_id' => rtrim(implode(',',$os_order_ids),','), 'po_remarks'=> $style['clr_name']])->orderByDesc('id')->first();
                }else{
                    $bundle_cut = BundleCutMaster::where([ 'stl_id' => $style['stl_id'], 'order_id' => is_array($style['order_id']) ? rtrim(implode(',',$style['order_id']),',') : $style['order_id'], 'po_remarks'=> $style['clr_name']])->orderByDesc('id')->first();
                }

                if($bundle_cut != null){
                    $bc_size_shade = BundleCutSizeShade::where('bcm_id',$bundle_cut->id)->orderByDesc('id')->first();
                }else{
                    $bc_size_shade = null;
                }

                $bundleNo = $bc_size_shade ? $bc_size_shade->bundle_no + 1 : 1;
                $startNo = $bc_size_shade ? $bc_size_shade->end_ply + 1 : 1;
            }

            $stl_remarks = $this->truncateString($cutPlanMaster->gsl_style ? $cutPlanMaster->gsl_style : $style['stl_no']).' (Q#'.$style['order_qty'].') '.$style['se_name'];
            $counter = 0;
            // dd($bundleNo, $startNo, $markerRecode);

            $cutMarkerSizeIds = [];

            foreach ($markerRecode as $key => $marker) {
                $flag = false;
                if(count($os_order_ids) > 0)
                {
                    $os_order_id = rtrim(implode(',',$os_order_ids),',');
                    $flag = BundleCutMaster::where([
                    'cut_no'=> $marker->cut_no.$marker->st_marker_no,
                    'st_marker_id'=> $marker->id,
                    'stl_id' => $style['stl_id'],
                    'order_id' => is_array($style['order_id']) ? rtrim(implode(',',$style['order_id']),',') : $style['order_id'],
                    'os_order_id' => $os_order_id
                    ])->exists();

                    $orders = $cutPlanMaster->order_data;
                }else{
                    $flag = BundleCutMaster::where([
                    'cut_no'=> $marker->cut_no.$marker->st_marker_no,
                    'st_marker_id'=> $marker->id,
                    'stl_id' => $style['stl_id'],
                    'order_id' => is_array($style['order_id']) ? rtrim(implode(',',$style['order_id']),',') : $style['order_id']])->exists();

                     $orders = DB::table('mr_order_entry')->whereIn('order_id',$style['order_id'])
                    ->select('order_id','order_code','order_qty')
                    ->get()->toArray();
                }
                if(!$flag)
                {
                    $patternInfo = !empty($marker->st_pattern)?',P#'.$marker->st_pattern:null;
                    $body = "(SG#$marker->shrinkage)".$patternInfo;
                    $color = $style['clr_name'];
                    $code = date('Ymd');
                    $code_data = BundleCutMaster::where('code','LIKE',"%{$code}%")->orderByDesc('id')->first();

                    if($code_data)
                    {
                        $code_no = explode($code,$code_data->code);
                        $code = $code.($code_no[1]+1);
                    }else{
                        $code = $code.'1';
                    }

                    $master_data = BundleCutMaster::create([
                        'code' => $code,
                        'cut_no'=> $marker->cut_no.$marker->st_marker_no,
                        'cpm_id'=> $request->cmp_id,
                        'st_marker_id'=> $marker->id,
                        'stl_id' => $style['stl_id'],
                        'order_id' => is_array($style['order_id']) ? rtrim(implode(',',$style['order_id']),',') : $style['order_id'],
                        'os_order_id' => count($os_order_ids) > 0 ? rtrim(implode(',',$os_order_ids),',') : null,
                        // 'po_id' => $po->po_id,
                        'stl_remarks' => $stl_remarks,
                        'po_remarks' => $color,
                        'body' => $body,
                        'start_no' => $startNo,
                        'bundle_start_no' => $bundleNo,
                        'bundle_category' => $request->bundle_category,
                        'parts' => json_encode($parts),
                        'order_data' => json_encode($orders),
                        'created_by' => auth()->user()->id
                    ]);
                    // bundle wise po history
                    DB::table('mbm_production.bundle_po_history')
                        ->insert([
                            'bundle_id' => $master_data->id,
                            'po_info' => $bundlePoInfo
                        ]);
                    $size_shade_data = [];
                    // dd(collect($marker->size_po[8])->where('qty', '>', 0));
                    // if($request->bundle_category == 2){}
                    // dd($marker->size_po);
                    foreach ($marker->size_po as $size) {
                        $ratio = collect($size)->first()['ratio'];
                        if($ratio == null){
                            continue;
                        }
                        $shades_data = [];
                        $sizeData = collect($size)->where('qty', '>', 0);
                        if($request->bundle_category == 2){
                            $shadesSizeData = [];
                            if(count($sizeData) > 0){
                                $bundles = array_column($sizeData->toArray(), 'bundles');
                                if(count($bundles) > 0){
                                    $bundles = array_reduce($bundles, 'array_merge', array());

                                    $groupBundle = collect($bundles)->groupBy('initial_status', true);
                                    $dataMergeGroup = [];
                                    foreach ($groupBundle as $key => $value) {
                                        if($key == 1){
                                            if(count($dataMergeGroup) == 0){
                                                $dataMergeGroup = $value->toArray();
                                            }else{
                                                $dataMergeGroup = array_merge($dataMergeGroup, $value->toArray());
                                            }
                                        }else{
                                            $valueGroup = collect($value)->groupBy('ratio', true)->sortBy('ratio');
                                            foreach ($valueGroup as $key1 => $v) {
                                                $v = collect($v)->sortByDesc('shade_qty');
                                                if(count($dataMergeGroup) == 0){
                                                    $dataMergeGroup = $v->toArray();
                                                }else{
                                                    $dataMergeGroup = array_merge($dataMergeGroup, $v->toArray());
                                                }
                                            }
                                        }
                                    }
                                    $shadeWiseMerge = [];
                                    $lastShade = '';
                                    $s = 0;
                                    foreach ($bundles as $key => $value) {
                                        $checkValue = $value['shade_no'].$value['ratio'].$value['initial_status'].$value['shade_remarks'];
                                        if ($checkValue !== $lastShade) {
                                            $s++;
                                            // $lastShade = $value['shade_no'].$value['shade_remarks'];
                                            $lastShade = $value['shade_no'].$value['ratio'].$value['initial_status'].$value['shade_remarks'];
                                        }
                                        $shadeWiseMerge[$s][] = $value;
                                    }

                                    foreach ($shadeWiseMerge as $skey => $shade_data) {
                                        $shadSizeData = $this->shadeWiseDataFormat($shade_data, $maxSize, $shades_data);
                                        $shadSizeFirst = array_values($shadSizeData)[0];
                                        $bundle_qty = collect($shadSizeData)->sum('shade_qty');
                                        $total_bundle = count($shadSizeData);
                                        if(in_array(strtoupper($shadSizeFirst['actual_size']), ['ECH', 'CH', 'G', 'EG', 'EEG'])){
                                            $actualSize = $this->spanishSizeReplace(strtoupper($shadSizeFirst['actual_size']));
                                        }else{
                                            $actualSize = $shadSizeFirst['actual_size'];
                                        }

                                        $size_data = BundleCutSize::create([
                                            'bcm_id' => $master_data->id,
                                            'size_no' => $actualSize,
                                            'no_of_size' => $shadSizeFirst['ratio'],
                                            'bundle_qty' => $bundle_qty,
                                            'total_bundle' => $total_bundle,
                                            'qty' => $bundle_qty,
                                            'po_id' => null,
                                            'created_by' => auth()->user()->id
                                        ]);
                                        foreach ($shadSizeData as $shade) {
                                            if(count($shade['po_info']) == 1){
                                                $poId = array_values($shade['po_info'])[0]['po_id']??null;
                                            }else{
                                                $poId = null;
                                            }
                                            $shade_data = BundleCutShade::create([
                                                'bcm_id' => $master_data->id,
                                                'qty' => $shade['shade_qty'],
                                                'shade' => $shade['shade_no'],
                                                'shade_remarks' => isset($shade['shade_remarks']) ? $shade['shade_remarks'] : '',
                                                'bc_size_id' => $size_data->id,
                                                'po_id' => $poId,
                                                'delivery_dt' => null,
                                            ]);

                                            $size_shade_data[] = [
                                                'bcm_id' => $master_data->id,
                                                'bc_size_id' => $size_data->id,
                                                'bc_shade_id' => $shade_data->id,
                                                'po_id' => $poId,
                                                'bundle_category' => $request->bundle_category,
                                                'po_info' => json_encode($shade['po_info']),
                                                'bundle_no' => (int) $bundleNo,
                                                'start_ply' => (int) $startNo,
                                                'end_ply' => (int) ($startNo+ ($shade['shade_qty'] -1)),
                                                'size_group' => $shade['ratio'],
                                                'created_at' => date('Y-m-d H:i:s'),
                                            ];
                                            $bundleNo++;
                                            $startNo = (int) $startNo+$shade['shade_qty'];
                                        }
                                    }
                                }
                            }
                        }else{
                            foreach ($size as $key => $item) {
                                if((int)$item['qty'] == 0){
                                    continue;
                                }
                                $bundle_qty = collect($item['bundles'])->sum('shade_qty');
                                $total_bundle = collect($item['bundles'])->count();
                                if(in_array(strtoupper($item['actual_size']), ['ECH', 'CH', 'G', 'EG', 'EEG'])){
                                    $itemActualSize = $this->spanishSizeReplace(strtoupper($item['actual_size']));
                                }else{
                                    $itemActualSize = $item['actual_size'];
                                }

                                $size_data = BundleCutSize::create([
                                    'bcm_id' => $master_data->id,
                                    'size_no' => $itemActualSize,
                                    'no_of_size' => $item['ratio'],
                                    'bundle_qty' => $bundle_qty,
                                    'total_bundle' => $total_bundle,
                                    'qty' => $item['qty'],
                                    'po_id' => $item['po_id'],
                                    'created_by' => auth()->user()->id
                                ]);
                                foreach ($item['bundles'] as $shade) {
                                    $shade_data = BundleCutShade::create([
                                        'bcm_id' => $master_data->id,
                                        'qty' => $shade['shade_qty'],
                                        'shade' => $shade['shade_no'],
                                        'shade_remarks' => isset($shade['shade_remarks']) ? $shade['shade_remarks'] : '',
                                        'bc_size_id' => $size_data->id,
                                        'po_id' => $item['po_id'],
                                        'delivery_dt' => $item['delivery_dt'],
                                    ]);
                                    // $shades_data[] = collect($shade_data)->only(["id","bcm_id", "qty", "shade","po_id","bc_size_id"])->all();
                                    $size_shade_data[] = [
                                        'bcm_id' => $master_data->id,
                                        'bc_size_id' => $size_data->id,
                                        'bc_shade_id' => $shade_data->id,
                                        'po_id' => $item['po_id'],
                                        'bundle_no' => (int) $bundleNo,
                                        'start_ply' => (int) $startNo,
                                        'end_ply' => (int) ($startNo+ ($shade['shade_qty'] -1)),
                                        'size_group' => $shade['ratio'],
                                        'created_at' => date('Y-m-d H:i:s'),
                                    ];
                                    $bundleNo++;
                                    $startNo = (int) $startNo+$shade['shade_qty'];

                                }
                            }
                        }
                    }

                    if(count($size_shade_data) > 0){
                        BundleCutSizeShade::insert($size_shade_data);
                    }
                    $records = DB::table('mbm_production.bundle_cut_size_shade AS csz')
                        ->select('csz.id','s.shade','sz.size_no as size','csz.size_group','csz.bundle_no', 'csz.start_ply',
                        'csz.end_ply', 's.qty', DB::raw("CONCAT(sz.size_no,'_',csz.size_group) as sg"))
                        ->join('mbm_production.bundle_cut_shade AS s', 's.id', 'csz.bc_shade_id')
                        ->join('mbm_production.bundle_cut_size AS sz', 'sz.id', 'csz.bc_size_id')
                        ->where('csz.bcm_id', $master_data->id)
                        ->get()->groupBy('sg');
                        $slip_data = [];

                    foreach ($records as $key => $record) {
                        foreach ($record as $value) {
                            foreach ($parts as $part) {
                                $slip_data[] = [
                                    "bcm_id" => $master_data->id,
                                    "part" => $part->name,
                                    "bcss_id" => $value->id,
                                ];
                            }
                        }
                    }

                    $numberOfZeros = 7;

                    foreach (collect($slip_data)->chunk(100) as $sdata) {
                        foreach ($sdata as $value) {
                            $slip = BundleCutSlip::create([
                                'bcm_id' => $value['bcm_id'],
                                'bcss_id' => $value['bcss_id'],
                                'part' => $value['part'],
                                'created_by' => auth()->user()->id
                            ]);
                            if($slip)
                            {
                                $barcode = (int) date('ym').str_pad($slip->id, ($numberOfZeros - strlen($slip->id))  + strlen($slip->id), '0', STR_PAD_LEFT);
                                BundleCutSlip::find($slip->id)->update(['barcode'=>$barcode]);
                                $counter++;
                            }
                        }
                    }
                    CutPlanMarkerStatement::where('id',$marker->id)->lockForUpdate()->update(['lock_status'=>1]);
                }
                $cutMarkerSizeIds[] = $marker->cp_marker_id;
            }

            if($counter > 0)
            {
                $minDate = DB::table('mbm_production.bundle_cut_master')
                ->where('cpm_id', $cutPlanMaster->id)
                ->min('created_at');
                if ($minDate) {
                    $cutPlanMaster->bundle_start_date = date('Y-m-d', strtotime($minDate));
                    $cutPlanMaster->save();
                }
                // CutPlanMarker::whereIn('id',$cutMarkerSizeIds)->update(['bg_lock_status' => 1]);
                DB::commit();
                $data['status'] = 'success';
                $data['message'] = 'Bundle record generated Successfully';
            }else{
                DB::rollback();
                $data['message'] = 'Failed to generate bundle records!';
                return response()->json($data);
            }
        } catch (\Throwable $th) {
            DB::rollBack();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    public function spanishSizeReplace($size)
    {
        $sizeData = [
            'ECH' => 'XS',
            'CH' => 'S',
            'G' => 'L',
            'EG' => 'XL',
            'EEG' => 'XXL',
        ];
        return $sizeData[$size]??$size;
    }

    public function shadeWiseDataFormat($shade_data, $maxSize, $shades_data)
    {
        $maxSizeQty = $maxSize;
        $poInfo = [];
        $maxKey = max(array_keys($shade_data));
        foreach ($shade_data as $vkey => $value) {
            if($value['shade_qty'] >= $maxSizeQty){
                $msQty = $value['shade_qty'] - $maxSizeQty;
                $poInfo[] = [
                    'po_id' => $value['po_id'],
                    'po_no' => $value['po_no'],
                    'clr_name' => $value['clr_name'],
                    'qty' => $maxSizeQty,
                ];
                $value['shade_qty'] = collect($poInfo)->sum('qty');
                $value['po_info'] = $poInfo;
                $shades_data[] = $value;
                // dd($shades_data);
                $poInfo = [];
                if($msQty > 0){
                    $shade_data[$vkey]['shade_qty'] = $msQty;
                }else{
                    unset($shade_data[$vkey]);
                }
                break;
            }else{
                $poInfo[] = [
                    'po_id' => $value['po_id'],
                    'po_no' => $value['po_no'],
                    'clr_name' => $value['clr_name'],
                    'qty' => $value['shade_qty'],
                ];
                if($maxKey == $vkey){
                    if($value['shade_qty'] == 1){
                        if(count($shades_data) > 0){
                            $lastKey = key(array_slice($shades_data, -1, 1, true));
                            $shades_data[$lastKey]['shade_qty'] = $shades_data[$lastKey]['shade_qty'] + collect($poInfo)->sum('qty');
                            $shades_data[$lastKey]['po_info'] = array_merge($shades_data[$lastKey]['po_info'], $poInfo);
                        }else{
                            $value['shade_qty'] = collect($poInfo)->sum('qty');
                            $value['po_info'] = $poInfo;
                            $shades_data[] = $value;
                        }
                    }else{
                        $value['shade_qty'] = collect($poInfo)->sum('qty');
                        $value['po_info'] = $poInfo;
                        $shades_data[] = $value;
                    }
                }
                $maxSizeQty -= $value['shade_qty'];
                unset($shade_data[$vkey]);
            }
        }

        if(count($shade_data) > 0){
            return $this->shadeWiseDataFormat($shade_data, $maxSize, $shades_data);
        }else{
            return $shades_data;
        }
    }

    public function bundleRemove(Request $request)
    {
        // dd($request->all());
        $data['type'] = 'error';
        DB::beginTransaction();
        try {
            // get bundle
            $id = $request->id;
            $bundle = BundleCutMaster::findOrFail($id);
            $cpm_id = $bundle->cpm_id;
            // get/delete bundle_cut_shade
            DB::table('mbm_production.bundle_cut_shade')->where('bcm_id', $bundle->id)->delete();
            // get/delete bundle_cut_size
            DB::table('mbm_production.bundle_cut_size')->where('bcm_id', $bundle->id)->delete();
            // get/delete bundle_cut_size_shade
            DB::table('mbm_production.bundle_cut_size_shade')->where('bcm_id', $bundle->id)->delete();
            // get/delete bundle_cut_slips
            DB::table('mbm_production.bundle_cut_slips')->where('bcm_id', $bundle->id)->delete();
            // change lock status open cut_plan_marker_statement
            DB::table('mbm_production.cut_plan_marker_statement')->where('id', $bundle->st_marker_id)->lockForUpdate()->update(['lock_status' => 0]);
            // delete bundle po history
            DB::table('mbm_production.bundle_po_history')->where('bundle_id', $bundle->id)->delete();
            // delete bundle
            $bundle->delete();

            $minDate = DB::table('mbm_production.bundle_cut_master')
                ->where('cpm_id', $cpm_id)
                ->min('created_at');

            DB::table('mbm_production.cut_plan_master')
            ->where('id',  $cpm_id)
            ->update([
                'bundle_start_date' => $minDate ? date('Y-m-d', strtotime($minDate)) : null
            ]);
            $data['type'] = 'success';
            $data['message'] = 'Successfully remove this bundle';
            DB::commit();
        } catch (\Exception $e) {
            DB::rollback();
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }

    public function remainingPliesDelete(Request $request)
    {
        $data['type'] = 'error';
        try {
            $cpmId = $request->id;
            $getCPM = CutPlanMarker::findOrFail($cpmId);
            $totalPlies = $getCPM->total_plies - $request->remove_plies;
            $totalItemQty = $getCPM->total_cut_qty * $totalPlies;
            $getCPM->update(['total_plies' => $totalPlies, 'total_item_qty' => $totalItemQty]);
            $data['type'] = 'success';
            $data['message'] = 'Successfully remove plies';
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }

    public function orderColorAchieveConsumption($id)
    {
        $cutPlan = CutPlanMaster::findOrFail($id);
        $order_ids = collect($cutPlan->order_data)->pluck('order_id')->all();
        $clr_ids = collect($cutPlan->clr_data)->pluck('clr_id')->all();

        $orderColorAchieveConsumption = CutPlanOrderColorAchieveConumption::whereIn('order_id',$order_ids)
        ->whereIn('clr_id',$clr_ids)
        ->where('cpm_id',$id)
        ->selectRaw("order_id, clr_id, net_consumption, wastage_consumption, achieve_consumption, fabric_req_qty, cut_waste_pct, head_cut_pct, penal_defect, total_pct,CONCAT_WS('_',order_id,clr_id) as order_clr")
        ->get()->keyBy('order_clr');

        $orderColorReceivedFabric = collect(StStocks::whereIn('order_id',$order_ids)
        ->whereIn('clr_id',$clr_ids)
        ->selectRaw("order_id,clr_id,receive_qty,CONCAT_WS('_',order_id,clr_id) as order_clr")
        ->get())->groupBy('order_clr')->map(function($q){
            return $q->sum('receive_qty');
        })->all();

        $orderColorReceivedBulkConsumption = OrderColorConsumption::whereIn('order_id',$order_ids)
        ->whereIn('clr_id',$clr_ids)
        ->selectRaw("order_id,clr_id,bulk_consumption,CONCAT_WS('_',order_id,clr_id) as order_clr")
        ->groupBy('order_id','clr_id')
        ->get()
        ->keyBy('order_clr');

        $fabricWidth = DB::table('mbm_store_inventory.fabric_color_rolls as fcr')
        ->join('mbm_store_inventory.fabric_colors as fc', 'fcr.fc_id', '=', 'fc.id')
        ->whereIn('fcr.order_id', $order_ids)
        ->whereIn('fc.pm_clr_id', $clr_ids)
        ->selectRaw("fcr.order_id, fc.pm_clr_id, MAX(COALESCE(fcr.act_width, fcr.inv_width)) as width, CONCAT_WS('_', fcr.order_id, fc.pm_clr_id) as order_clr")
        ->groupBy('fcr.order_id', 'fc.pm_clr_id')
        ->get()
        ->keyBy('order_clr');


        $order_colors = collect(DB::table('mr_purchase_order as po')
        ->join('mr_material_color as c','po.clr_id','c.clr_id')
        ->join('mr_order_entry as o','po.mr_order_entry_order_id','o.order_id')
        ->whereIn('po.mr_order_entry_order_id',$order_ids)
        ->whereIn('po.clr_id',$clr_ids)
        ->select('o.order_id','o.order_code','c.clr_id',DB::raw("CONCAT_WS('_',o.order_id,c.clr_id) as order_clr"),
        DB::raw("CASE WHEN c.clr_addt_name IS NOT NULL THEN CONCAT(c.clr_name, ' (', c.clr_addt_name, ')') ELSE c.clr_name END as clr_name"),'o.order_qty','po.po_qty as clr_qty')
        ->orderBy('o.order_id','asc')
        ->get())->groupBy('order_clr')->map(function($q) use ($orderColorAchieveConsumption,$id,$orderColorReceivedFabric,$orderColorReceivedBulkConsumption,$fabricWidth){
            $clr_data = $q->first();
            $order_clr = (Object)[];
            $order_clr->cpm_id = $id;
            $order_clr->order_id = $clr_data->order_id;
            $order_clr->order_code = $clr_data->order_code;
            $order_clr->clr_id = $clr_data->clr_id;
            $order_clr->clr_name = $clr_data->clr_name;
            $order_clr->order_qty = $clr_data->order_qty;
            $order_clr->clr_qty = collect($q)->sum('clr_qty');
            $order_clr->net_consumption = $orderColorAchieveConsumption[$clr_data->order_clr]->net_consumption ?? null;
            $order_clr->wastage_consumption = $orderColorAchieveConsumption[$clr_data->order_clr]->wastage_consumption ?? null;
            $order_clr->achieve_consumption = $orderColorAchieveConsumption[$clr_data->order_clr]->achieve_consumption ?? null;
            $order_clr->fabric_req_qty = $orderColorAchieveConsumption[$clr_data->order_clr]->fabric_req_qty ?? null;
            $order_clr->cut_waste_pct = $orderColorAchieveConsumption[$clr_data->order_clr]->cut_waste_pct ?? null;
            $order_clr->head_cut_pct = $orderColorAchieveConsumption[$clr_data->order_clr]->head_cut_pct ?? null;
            $order_clr->penal_defect = $orderColorAchieveConsumption[$clr_data->order_clr]->penal_defect ?? null;
            $order_clr->total_wastage = $orderColorAchieveConsumption[$clr_data->order_clr]->total_wastage ?? (($order_clr->cut_waste_pct||0) + ($order_clr->head_cut_pct||0) + ($order_clr->penal_defect||0));
            $order_clr->total_pct = $orderColorAchieveConsumption[$clr_data->order_clr]->total_pct ?? null;
            $order_clr->fabric_rcv_qty = $orderColorReceivedFabric[$clr_data->order_clr] ?? 0;
            $order_clr->bulk_consumption = $orderColorReceivedBulkConsumption[$clr_data->order_clr]->bulk_consumption ?? null;
            $order_clr->width = $$fabricWidth[$clr_data->order_clr]->width ?? null;
            return $order_clr;
        })->values();

        return response()->json($order_colors);
    }

    public function orderColorAchieveConsumptionStore(Request $request)
    {
        $data['status'] ='error';
        DB::beginTransaction();
        try {
            if(count($request->colors) > 0)
            {
                $counter = 0;
                $userId = auth()->user()->id;
                foreach ($request->colors as $color) {
                    $result = CutPlanOrderColorAchieveConumption::updateOrCreate([
                        "cpm_id" => $color['cpm_id'],
                        "order_id" => $color['order_id'],
                        "clr_id" => $color['clr_id']
                    ],collect($color)->except(['order_code','clr_name','order_qty','bulk_consumption'])->merge(['created_by' => $userId])->all());
                    if($result)
                    {
                        $counter++;
                    }
                }
                if(count($request->colors) == $counter)
                {
                    DB::commit();
                    $data['status'] = 'success';
                    $data['message'] = 'Data has been saved';
                }else{
                    DB::rollBack();
                    $data['message'] = 'Failed to save data';
                }
            }else{
                DB::rollBack();
                $data['message'] = 'No colors data found';
            }

        } catch (\Throwable $th) {
            DB::rollBack();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    public function poFilter(Request $request)
    {
        $data['type'] = 'error';
        try {
            $filter = $request->search;
            $poList = collect($request->po_data);

            if(isset($filter['po']) && $filter['po'] != null && count($filter['po']) > 0){
                $poList = collect($poList)->whereIn('po_cnt', $filter['po']);
            }
            $data['type'] = 'success';
            $data['values'] = $poList->toArray();
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }

    public function po_list(Request $request)
    {
        $query = DB::table('mr_purchase_order as po')
        ->join('mr_order_entry as o', 'po.mr_order_entry_order_id', '=', 'o.order_id')
        ->leftjoin('mr_country as c', 'po.po_delivery_country', '=', 'c.cnt_id')
        ->leftJoin('mr_material_color as m','po.clr_id','=','m.clr_id')
        ->where('po.po_no','LIKE',"%{$request->search_text}%")
        ->selectRaw("po.po_id,CONCAT(po.po_no,' | Qty: ',po.po_qty,' | Ord: ',o.order_code,' | Cnt: ',c.cnt_name,' | Clr: ',m.clr_name) as po_no")
        ->get();
        return response()->json($query);
    }

    public function poStatusUpdate(Request $request)
    {
        $data['type'] = 'error';
        try {
            $po = PurchaseOrder::findOrFail($request->po_id);
            if($po->cutting_status == 2) {
                $data['message'] = "This PO already cutting completed, you can not update IT. ";
            } else {
                $po->update(['cutting_status' => $request->cutting_status]);
                $data['type'] = 'success';
                $data['value'] = $request->cutting_status;
                $data['message'] = "Successfully updated";
            }
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }
}
