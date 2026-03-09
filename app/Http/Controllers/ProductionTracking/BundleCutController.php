<?php
namespace App\Http\Controllers\ProductionTracking;

use App\Exceptions\UserDisplayableException;
use App\Http\Controllers\Controller;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;
use App\Models\ProductionTracking\BundleCutMaster;
use App\Models\ProductionTracking\BundleCutShade;
use App\Models\ProductionTracking\BundleCutSize;
use App\Models\ProductionTracking\BundleCutSizeShade;
use App\Models\ProductionTracking\BundleCutSlip;
use App\Models\ProductionTracking\BundlePart;
use App\Models\ProductionTracking\Sewing\DailyLineTarget;
use App\Models\ProductionTracking\Sewing\DailyProduction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class BundleCutController extends Controller
{
    public function __construct()
    {
        ini_set('zlib.output_compression', 1);
        ini_set('max_execution_time', 800);
    }

    public function index(){
        return view('production.bundle-cut.index');
    }

    public function dataTable(Request $request)
    {
        $query = DB::table('mbm_production.bundle_cut_master as bcm')
        ->leftJoin('mr_style as ms','bcm.stl_id','ms.stl_id')
        ->leftJoin('mr_season as se','ms.mr_season_se_id','se.se_id')
        // ->leftJoin('mr_purchase_order as mpo','bcm.po_id','mpo.po_id')
        // ->leftJoin('mr_country as c','mpo.po_delivery_country','c.cnt_id')
        // ->leftJoin('mr_material_color as cl','mpo.clr_id','cl.clr_id')
        ->leftJoin('mr_order_entry as moe','bcm.order_id','moe.order_id')
        ->select('bcm.*','ms.stl_no','moe.order_code','se.se_name')
        ->when($request->filled('search'), function ($q) use ($request) {
            $q->where(function ($o) use ($request) {
                $o->where('bcm.code', 'like', "%{$request->search}%")
                ->orWhere('bcm.cut_no', 'like', "%{$request->search}%")
                ->orWhere('bcm.stl_remarks', 'like', "%{$request->search}%")
                ->orWhere('bcm.po_remarks', 'like', "%{$request->search}%")
                ->orWhere('bcm.body', 'like', "%{$request->search}%")
                ->orWhere('ms.stl_no', 'like', "%{$request->search}%")
                ->orWhere('bcm.order_data', 'like', "%{$request->search}%")
                ->orWhere('moe.order_code', 'like', "%{$request->search}%");
            });
        })
        ->when($request->filled('orderBy') && $request->filled('orderDir'), function ($q) use ($request) {
            $q->orderBy($request->get('orderBy'), $request->get('orderDir'));
        })
        ->when(!$request->filled('orderBy') && !$request->filled('orderDir'), function ($q) use ($request) {
            $q->orderByDesc('bcm.id');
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
            // dd($request->po_id);
            $code = date('Ymd');
            $code_data = BundleCutMaster::where('code','LIKE',"%{$code}%")->orderByDesc('id')->first();
            if($code_data)
            {
                $code_no = explode($code,$code_data->code);
                $code = $code.($code_no[1]+1);
            }else{
                $code = $code.'1';
            }
            $order_id = DB::table('mr_purchase_order')->where('po_id',$request->po_id)->value('mr_order_entry_order_id');
            $master_data = BundleCutMaster::create(collect($request->all())->except(['id','parts','po_size','shades'])->merge([
                'code' => $code,
                'order_id' => $order_id,
                'parts' => json_encode($request->parts),
                'created_by' => auth()->user()->id
            ])->all());

            $shades = collect($request->shades)->whereNotNull('qty')->whereNotNull('shade');
            $bundle_qty = $shades->sum('qty');
            $total_bundle = $shades->count();
            $prodQty = 0;
            $shade_data = [];

            if(count($shades) > 0)
            {
                foreach ($shades  as $key => $value) {
                    $shade = BundleCutShade::create([
                        'bcm_id' => $master_data->id,
                        'qty' => $value['qty'],
                        'shade' => $value['shade'],
                        'delivery_dt' => $value['delivery_dt'],
                    ]);
                    $shade_data[] = collect($shade)->all();
                }
            }

            $bundle_sizes = collect($request->po_size)->whereNotNull('no_of_size');
            $shadeQty = array_column($shades->toArray(), 'qty');
            $size_data = [];
            if(count($bundle_sizes) > 0)
            {
                foreach ($bundle_sizes as $key => $value) {
                    foreach ($shadeQty as $key => $qty) {
                        $prodQty += ($qty*$value['no_of_size']);
                    }
                    $size = BundleCutSize::create([
                        'bcm_id' => $master_data->id,
                        'size_id' => $value['id'],
                        'size_no' => $value['size'],
                        'no_of_size' => $value['no_of_size'],
                        'bundle_qty' => $bundle_qty,
                        'total_bundle' => $total_bundle,
                        'inseam' => $value['inseam'],
                        'size_index' => $value['size_index'],
                        'created_by' => auth()->user()->id
                    ]);
                    $size_data[] = collect($size)->all();
                }
            }

            $start_no = $master_data->start_no;
            $bundle_start_no = $master_data->bundle_start_no;
            $size_shade_data = [];
            foreach ($size_data as $key => $size) {
                for ($i=1; $i <= (int) $size['no_of_size']; $i++) {
                    foreach ($shade_data as $shade) {
                        $size_shade_data[] = [
                            'bcm_id' => $master_data->id,
                            'bc_size_id' => $size['id'],
                            'bc_shade_id' => $shade['id'],
                            'bundle_no' => (int) $bundle_start_no,
                            'start_ply' => (int) $start_no,
                            'end_ply' => (int) ($start_no+ ($shade['qty'] -1)),
                            'size_group' => $i,
                            'created_at' => date('Y-m-d H:i:s'),
                        ];
                        $bundle_start_no++;
                        $start_no = (int) $start_no+$shade['qty'];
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
                    foreach ($request->parts as $part) {
                        $slip_data[] = [
                            "bcm_id" => $master_data->id,
                            "part" => $part['name'],
                            "bcss_id" => $value->id,
                        ];
                    }
                }
            }

            $numberOfZeros = 7;
            $counter = 0;
            foreach (collect($slip_data)->chunk(100) as $data) {
                foreach ($data as $value) {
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

            if($master_data && $counter > 0)
            {
                // auto create cutting production
                $purchase = DB::table('mr_purchase_order as p')
                    ->select('p.po_id','p.po_qty', 'p.clr_id', 'p.mr_order_entry_order_id as order_id','s.stl_no', 's.stl_id', 'p.po_no', 'o.unit_id as hr_unit_id')
                    ->leftJoin('mr_order_entry as o', 'p.mr_order_entry_order_id', 'o.order_id')
                    ->leftJoin('mr_style as s', 'o.mr_style_stl_id', 's.stl_id')
                    ->where('p.po_id', $request->po_id)->first();
                if($purchase == null){
                    DB::rollback();
                    $data['message'] = "PO not found!";
                    return response()->json($data);
                }
                // dd($purchase);

                $cutOprId = 1;
                if($purchase->hr_unit_id == 1){
                    $lineId = 620;
                    $floorId = 112;
                }elseif($purchase->hr_unit_id == 2){
                    $lineId = 290;
                    $floorId = 85;
                }else{
                    $lineId = 241;
                    $floorId = 67;
                }
                $prod_date = date('Y-m-d');
                $ptCut = DailyLineTarget::firstOrCreate(
                    [
                        'hr_unit_id' => $purchase->hr_unit_id,
                        'hr_floor_id' => $floorId,
                        'hr_line_id' => $lineId,
                        'production_date' => $prod_date,
                        'opr_id' => $cutOprId,
                    ],
                    [
                        'hour' => 0,
                        'number_worker' => 0,
                        'target_qty' => 0,
                        'plan_target' => 0,
                        'allocated_qty' => 0,
                    ]
                );
                $cutProd = DailyProduction::firstOrCreate(
                    [
                        'pt_daily_line_target_id' => $ptCut->id,
                        'hr_unit_id' => $ptCut->hr_unit_id,
                        'mr_operation_type_id' => $cutOprId,
                        'po_id' => $purchase->po_id,
                        'status' => 'Out',
                        'prod_date' => $prod_date,
                    ],
                    [
                        'order_id' => $purchase->order_id,
                        'stl_id' => $purchase->stl_id??'',
                        'clr_id' => $purchase->clr_id,
                        'clr_qty' => $purchase->po_qty,
                        'prod_unit_id' => $purchase->hr_unit_id,
                    ]
                );
                $cutProd->prod_qty += (int)$prodQty;
                $cutProd->save();
                //
                DB::commit();
                $data['status'] = 'success';
                $data['message'] = 'Saved Successfully';
            }else{
                DB::rollback();
                $data['message'] = 'Failed to Save';
            }
        } catch (\Throwable $th) {
            DB::rollback();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    public function getSlips(int $id)
    {
        $data['status'] = 'error';

        $slip_records =  DB::table('mbm_production.bundle_cut_slips as sp')
        ->join('mbm_production.bundle_cut_master as bcm','sp.bcm_id','bcm.id')
        ->join('mr_style as ms','bcm.stl_id','ms.stl_id')
        ->join('mr_buyer as br','ms.mr_buyer_b_id','br.b_id')
        ->join('mr_product_type as mpt','ms.prd_type_id','mpt.prd_type_id')
        ->join('mbm_production.bundle_cut_size_shade AS csz','sp.bcss_id','csz.id')
        ->join('mbm_production.bundle_cut_shade AS s', 's.id', 'csz.bc_shade_id')
        ->join('mbm_production.bundle_cut_size AS sz', 'sz.id', 'csz.bc_size_id')
        ->leftJoin('mbm_production.cut_plan_marker_statement as cpms', 'bcm.st_marker_id', 'cpms.id')
        ->leftJoin('mr_purchase_order as mpo','csz.po_id','mpo.po_id')
        ->leftJoin('mr_material_color AS cl', 'mpo.clr_id', 'cl.clr_id')
        ->leftJoin('mr_country as c','mpo.po_delivery_country','c.cnt_id')
        ->select('sp.barcode','s.shade','s.shade_remarks','sz.size_no as size','csz.size_group','csz.bundle_no', 'cpms.st_ls', 'csz.start_ply', 'csz.po_info', 'csz.bundle_category as po_bundle_category',
        DB::raw("CONCAT(sz.size_no,'_',csz.size_group) as group_code"),'sp.bcss_id','br.b_shortname as buyer',
        'csz.end_ply', 's.qty',DB::raw("DATE_FORMAT(s.delivery_dt,'%d-%b-%y') as delivery_dt"),'bcm.cut_no', 'bcm.stl_remarks','bcm.bundle_category',
        'bcm.po_remarks','bcm.body',"sp.part","mpt.prd_type_name as product","cl.clr_addt_name", 
        'mpo.po_no as purchase_po_no',
        DB::raw('CASE WHEN mpo.ref_po_no IS NOT NULL THEN SUBSTRING(mpo.ref_po_no, LENGTH(mpo.ref_po_no) - 2) ELSE SUBSTRING(mpo.po_no, LENGTH(mpo.po_no) - 2) END AS po_no'), DB::raw("SUBSTRING(mpo.ref_po_no, LENGTH(mpo.ref_po_no) - 4) as ref_po_no"),DB::raw("SUBSTRING(c.cnt_name, 1, 3) as cnt_name"), 'c.cnt_name as country', 'c.cnt_id')
        ->where('sp.bcm_id',$id)
        // ->orderBy('sp.bcss_id','asc')
        ->orderBy('sp.id','asc')
        ->get()->unique('barcode');
        // dd($slip_records);
        // DB::raw("SUBSTRING(mpo.po_no, LENGTH(mpo.po_no) - 2) as po_no")
        $countries = collect($slip_records)->pluck('country', 'cnt_id');
        $countries = collect($countries)->map(function($q, $k){
            $c = (object)[];
            $c->cnt_name = $q;
            $c->cnt_id = $k;
            return $c;
        })->values()->toArray();
        // dd($slip_records);
        // dd(collect($slip_records)->groupBy('group_code')->map(function($q){
        //     return collect($q)->groupBy('bcss_id')->values()->chunk(4);
        // }));
        // $slip_data = collect($slip_records)->groupBy('bcss_id')->values()->chunk(4);
        $slip_data = collect($slip_records)->groupBy('group_code')->map(function($q){
            return collect($q)->groupBy('bcss_id')->values()->chunk(4);
        })->values();
        $totalRecode = $slip_records->groupby('group_code')->count();
        $divGroup = [null];
        if($totalRecode > 26){
            $tdivGroup = (int)ceil($totalRecode/26);
            for ($i=1; $i < $tdivGroup; $i++) {
                $divGroup[] = str_repeat('A', $i);
            }
        }
        $groupList = [];
        foreach ($divGroup as $key => $value) {
            for( $x = 65; $x <= 90; $x++) {
                $groupList[] = $value.chr($x);
            }
        }
        $secondArray = [];
        $g = 0;
        /*$groupList = [];
        for( $x = 65; $x <= 90; $x++) {
            $groupList[] = chr($x);
        }*/
        foreach ($slip_data as $i => $group) {
            foreach ($group as $j => $size) {
                $mergedArray = array_merge(...$size->toArray());

                $organizedArray = [];
                foreach ($mergedArray as $item) {
                    $part = $item->part;
                    $item->group_name = $groupList[$g] ?? null;
                    $organizedArray[$part][] = $item;
                }
                $secondArray[$i][$j] = collect($organizedArray)->values();
            }
            $g++;
        }

        $response = [
            'countries' => $countries,
            'value' => $secondArray
        ];
        return response()->json($response);

    }

    public function getSlipsCountry(Request $request)
    {

        $slip_records =  DB::table('mbm_production.bundle_cut_slips as sp')
        ->join('mbm_production.bundle_cut_master as bcm','sp.bcm_id','bcm.id')
        ->join('mr_style as ms','bcm.stl_id','ms.stl_id')
        ->join('mr_product_type as mpt','ms.prd_type_id','mpt.prd_type_id')
        ->join('mbm_production.bundle_cut_size_shade AS csz','sp.bcss_id','csz.id')
        ->join('mbm_production.bundle_cut_shade AS s', 's.id', 'csz.bc_shade_id')
        ->join('mbm_production.bundle_cut_size AS sz', 'sz.id', 'csz.bc_size_id')
        ->leftJoin('mr_purchase_order as mpo','csz.po_id','mpo.po_id')
        // ->join('mr_material_color AS cl', 'bcm.po_remarks', 'cl.clr_name')
        ->leftJoin('mr_material_color AS cl', 'mpo.clr_id', 'cl.clr_id')
        ->leftJoin('mr_country as c','mpo.po_delivery_country','c.cnt_id')
        ->select('sp.barcode','s.shade','s.shade_remarks','sz.size_no as size','csz.size_group','csz.bundle_no', 'csz.start_ply',
        DB::raw("CONCAT(sz.size_no,'_',csz.size_group) as group_code"),'sp.bcss_id',
        'csz.end_ply', 's.qty',DB::raw("DATE_FORMAT(s.delivery_dt,'%d-%b-%y') as delivery_dt"),'bcm.cut_no', 'bcm.stl_remarks',
        'bcm.po_remarks','bcm.body',"sp.part","mpt.prd_type_name as product","cl.clr_addt_name",
        DB::raw("SUBSTRING(mpo.po_no, LENGTH(mpo.po_no) - 2) as po_no"), DB::raw("SUBSTRING(mpo.ref_po_no, LENGTH(mpo.ref_po_no) - 2) as ref_po_no"),DB::raw("SUBSTRING(c.cnt_name, 1, 3) as cnt_name"), 'c.cnt_name as country', 'c.cnt_id')
        ->where('sp.bcm_id',$request->bundle_id)
        ->whereIn('mpo.po_delivery_country',$request->cnt_ids)
        // ->orderBy('sp.bcss_id','asc')
        ->orderBy('sp.id','asc')
        ->get()->unique('barcode');
        // dd($slip_records);
        $slip_data = collect($slip_records)->groupBy('group_code')->map(function($q){
            return collect($q)->groupBy('bcss_id')->values()->chunk(4);
        })->values();
        $secondArray = [];
        foreach ($slip_data as $i => $group) {
            foreach ($group as $j => $size) {
                $mergedArray = array_merge(...$size->toArray());

                $organizedArray = [];
                foreach ($mergedArray as $item) {
                    $part = $item->part;
                    $organizedArray[$part][] = $item;
                }
                $secondArray[$i][$j] = collect($organizedArray)->values();
            }
        }

        return response()->json($secondArray);

    }

    public function updateNumberOfItem(Request $request, int $id)
    {
        if (!$request->has('num_of_item')) throw new UserDisplayableException('number of item required');

        try {
            DB::table('mbm_production.bundle_cut_master as m')->where('m.id', $id)->update(['num_of_item' => $request->num_of_item]);

            return response()->json(['type' => 'success', 'message' => 'Number of item update successful!']);
        } catch (\Exception $e) {
            return response()->json(['type' => 'error', 'message' => $e->getMessage()], 400);
        }

    }

    public function getRecords(int $id)
    {
        $records = DB::table('mbm_production.bundle_cut_size_shade AS csz')
            ->select('csz.id as ssid', 'm.id', 'm.code', 'm.cut_no', 'cpms.st_ls', 'm.stl_id', 'ms.stl_no',
            'csz.po_id', 'm.body', 'm.start_no','m.bundle_category','csz.po_info',
             'm.bundle_start_no', 'm.stl_remarks', 'm.po_remarks', 'csz.bundle_no',
              'csz.size_group', 'csz.start_ply', 'csz.end_ply', 's.qty', 's.shade', 's.shade_remarks',
               'sz.size_no as size', 'm.num_of_item','mpo.po_no', 'mpo.ref_po_no', 'csgd.line_id', 'mpo.po_delivery_country', 'l.status as laysheet_status')
            ->join('mbm_production.bundle_cut_master AS m', 'm.id', 'csz.bcm_id')
            ->join('mbm_production.bundle_cut_shade AS s', 's.id', 'csz.bc_shade_id')
            ->join('mbm_production.bundle_cut_size AS sz', 'sz.id', 'csz.bc_size_id')
            ->join('mr_style AS ms', 'ms.stl_id', 'm.stl_id')
            ->leftJoin('mr_purchase_order as mpo','csz.po_id','mpo.po_id')
            ->leftJoin('mbm_production.cut_plan_marker_statement as cpms', 'm.st_marker_id', 'cpms.id')
            ->leftJoin('mbm_production.cut_statement_generate_details as csgd', 'cpms.id', 'csgd.cpms_id')
            ->leftJoin('mbm_production.laysheet as l', 'cpms.id', 'l.cpms_id')
            // ->leftJoin('mbm_production.bundle_production as bp', 'csz.id', 'bp.bcss_id')
            ->where('m.id', $id)
            ->get();
        $getBunleProd = [];
        $bundleIds = collect($records)->pluck('ssid')->unique()->values();
        if(!empty($bundleIds)){
            $getBunleProd = DB::table('mbm_production.bundle_production as bp')
                ->select('bp.bcss_id', 'bp.prod_info', 'bp.created_at', 'bp.created_by', 'bp.line_id', 'u.name')
                ->leftJoin('users as u', 'bp.created_by', 'u.id')
                ->whereIn('bcss_id', $bundleIds)
                ->get()
                ->keyBy('bcss_id');
        }
        // dd($records);
        $getCountry = country_by_id();
        $getLine = line_by_id();
        $records = collect($records)->map(function($q)use($getLine, $getCountry, $getBunleProd){
            // $q->line_name = $getLine[$q->line_id]['hr_line_name']??'';
            if($q->bundle_category == 1 && isset($q->po_info) && count(json_decode($q->po_info)) > 0){
                $q->bundle_category = 2;
            }
            if($q->bundle_category == 2){
                $q->po_info = json_decode($q->po_info);
            }
            $q->country_name = $getCountry[$q->po_delivery_country]->cnt_name??'';
            $q->shade = trim(str_replace(['SHADE', 'SHADES'], '', strtoupper($q->shade)));
            $q->po_remarks = trim(str_replace(['DENIM '], '', strtoupper($q->po_remarks)));
            preg_match('/(?<=\()(.+)(?=\))/is', $q->body, $match);
            if(!isset($match[0]) || $match[0] == ''){
                $match[0] = $q->body;
            }
            $q->group_key = $q->size.'-'.$q->size_group;
            $q->shrinkage = $match[0]??'';
            $q->checked = false;
            if(!empty($getBunleProd[$q->ssid])) {
                $q->prod_info = $getBunleProd[$q->ssid]->prod_info;
                $q->created_at = date('Y-m-d', strtotime($getBunleProd[$q->ssid]->created_at));
                $q->created_by = $getBunleProd[$q->ssid]->name;
                $q->line_name = $getLine[$getBunleProd[$q->ssid]->line_id]['hr_line_name']??'';
            } else{
                $q->prod_info = null;
                $q->created_at = null;
                $q->created_by = null;
            }
            return $q;
        });
        // dd($records);
        $data['id'] = $records->first()->id;
        $data['ssid'] = $records->first()->ssid;
        $data['laysheet_status'] = $records->first()->laysheet_status;
        $data['num_of_item'] = $records->first()->num_of_item;
        $data['code'] = $records->first()->code;
        $data['cut_no'] = $records->first()->cut_no;
        $data['st_ls'] = $records->first()->st_ls??'-';
        $data['stl_id'] = $records->first()->stl_id;
        $data['po_id'] = $records->first()->po_id;
        // $data['clr_name'] = $records->first()->clr_name;
        $data['stl_remark'] = $records->first()->stl_remarks;
        $data['po_remarks'] = $records->first()->po_remarks;
        $sg = $records->first()->body;
        preg_match('/(?<=\()(.+)(?=\))/is', $sg, $match);
        $data['sg'] = $match[0]??'';
        $data['total_qty'] = $records->sum('qty');
        $bundle = BundleCutMaster::find($id);
        if(empty( $bundle->num_of_item))
        {
            $bundle->update(['num_of_item'=>$data['total_qty']]);
        }
        $totalRecode = $records->groupby('group_key')->count();
        $divGroup = [null];
        if($totalRecode > 26){
            $tdivGroup = (int)ceil($totalRecode/26);
            for ($i=1; $i < $tdivGroup; $i++) {
                $divGroup[] = str_repeat('A', $i);
            }
        }
        $groupList = [];
        foreach ($divGroup as $key => $value) {
            for( $x = 65; $x <= 90; $x++) {
                $groupList[] = $value.chr($x);
            }
        }

        $data['group_list'] = $groupList;

        $data['total_layers'] = $bundle->num_of_item;
        $recordsData = $records->groupby(['size', 'size_group']);
        $gKey = 0;
        foreach ($recordsData as $record) {
            foreach($record as $grp) {
                foreach($grp as $row) {
                    $row->group = $groupList[$gKey]??'';
                }
                $gKey++;
            }
        }

        $data['records'] = $recordsData;
        // dd($data['records']);
        if (request()->has('action') && request()->action == 'print') {
            return view('production.bundle-cut.print', compact('data'));
        }
        return response()->json($data);
    }

    public function multiRecords(Request $request)
    {
        $markerSl = array_flip($request->marker);
        // dd($markerSl, $request->all());
        try {
            $records = DB::table('mbm_production.bundle_cut_size_shade AS csz')
                ->select('csz.id as ssid', 'm.id', 'm.code', 'm.cut_no', 'm.stl_id', 'ms.stl_no',
                'csz.po_id', 'm.body', 'm.start_no',
                 'm.bundle_start_no', 'm.stl_remarks', 'm.po_remarks', 'csz.bundle_no',
                  'csz.size_group', 'csz.start_ply', 'csz.end_ply', 's.qty', 's.shade', 's.shade_remarks',
                   'sz.size_no as size', 'm.num_of_item','mpo.po_no', 'mpo.ref_po_no', 'csgd.line_id')
                ->join('mbm_production.bundle_cut_master AS m', 'm.id', 'csz.bcm_id')
                ->join('mbm_production.bundle_cut_shade AS s', 's.id', 'csz.bc_shade_id')
                ->join('mbm_production.bundle_cut_size AS sz', 'sz.id', 'csz.bc_size_id')
                ->join('mr_purchase_order as mpo','csz.po_id','mpo.po_id')
                ->join('mr_style AS ms', 'ms.stl_id', 'm.stl_id')
                ->leftJoin('mbm_production.cut_plan_marker_statement as cpms', 'm.st_marker_id', 'cpms.id')
                ->leftJoin('mbm_production.cut_statement_generate_details as csgd', 'cpms.id', 'csgd.cpms_id')
                ->whereIn('m.id', $request->marker)
                ->get();

            $getLine = line_by_id();
            $data = collect($records)->groupBy('id', true)
            ->map(function($rec, $key)use($getLine, $markerSl){
                $gr = [];
                $record = $rec->map(function($q)use($getLine){
                    $q->line_name = $getLine[$q->line_id]['hr_line_name']??'';
                    $q->shade = trim(str_replace(['SHADE', 'SHADES'], '', strtoupper($q->shade)));
                    preg_match('/(?<=\()(.+)(?=\))/is', $q->body, $match);
                    if(!isset($match[0]) || $match[0] == ''){
                        $match[0] = $q->body;
                    }
                    $q->shrinkage = $match[0]??'';
                    return $q;
                });
                $gr['serial'] = $markerSl[$key]??1;
                $gr['cut_no'] = $record->first()->cut_no;
                $gr['id'] = $record->first()->id;
                $gr['sg'] = $record->first()->body;
                $gr['po_remarks'] = $record->first()->po_remarks;
                $gr['stl_remark'] = $record->first()->stl_remarks;
                $gr['total_qty'] = $record->sum('qty');
                $gr['records'] = $record->groupby(['size', 'size_group']);
                return $gr;
            })->sortBy('serial')->values();
            // odd even convert
            $odd = [];
            $even = [];
            $view_mode = $request->view_mode;
            if(count($data) == 1){
                $view_mode = '1';
            }
            if($view_mode == '1'){
                $data_records[] = $data;
            }else{
                for ($i=0; $i < count($data); $i++) {
                    if($i % 2 == 0){
                        $even[] = $data[$i];
                    }else{
                        $odd[] = $data[$i];
                    }
                }
                $data_records[0] = $even??[];
                $data_records[1] = $odd??[];
            }

            return view('production.bundle-cut.multi_recode', compact('data_records', 'view_mode'));
        } catch (\Exception $e) {
            return 'error';
        }
    }

    public function style_list(Request $request)
    {
        $search_text = $request->search_text;
        $stl_id = $request->stl_id;
        $styles = DB::table('mr_style as s')
        ->leftJoin('mr_season as se','s.mr_season_se_id','se.se_id')
        ->selectRaw("s.stl_id,CONCAT(s.stl_no,' ',se.se_name) as stl_no")
        ->when($search_text,function($q) use ($search_text){
            $q->where('s.stl_no','LIKE',"%{$search_text}%");
        })
        ->when($stl_id,function($q) use ($stl_id){
            $q->where('s.stl_id',$stl_id);
        })
        ->get();
        return response()->json($styles);
    }

    public function order_list(Request $request)
    {
        $orders = DB::table('mr_order_entry')
            ->where('order_code','LIKE',"%{$request->search_text}%")
            ->select('order_id', 'order_code','mr_style_stl_id as stl_id')
            ->orderBy('order_id', 'asc')
            ->get();
        return response()->json($orders);
    }

    public function po_list(Request $request)
    {
        $po = DB::table('mr_purchase_order')
            ->where('mr_order_entry_order_id',$request->order_id)
            ->select('po_id', 'po_no','po_ex_fty as delivery_date')
            ->orderBy('po_id', 'asc')
            ->get();
        return response()->json($po);
    }

    public function po_size_list(Request $request)
    {
        $po_size = DB::table('mr_po_size_qty as ps')
            ->join('mr_product_size as o', 'ps.mr_product_size_id', '=', 'o.id')
            ->where('ps.po_id',$request->po_id)
            ->select('o.id', 'o.mr_product_pallete_name as size',DB::raw("null as no_of_size"),DB::raw("null as inseam"),
            DB::raw("(CASE WHEN o.mr_product_pallete_name = 'XS' THEN '0'
            WHEN o.mr_product_pallete_name = 'S' THEN '1'
            WHEN o.mr_product_pallete_name = 'M' THEN '2'
            WHEN o.mr_product_pallete_name = 'L' THEN '3'
            WHEN o.mr_product_pallete_name = 'XL' THEN '4'
            WHEN o.mr_product_pallete_name = 'XXL' THEN '5'
            WHEN o.mr_product_pallete_name = 'XXXL' THEN '6'
            ELSE '7' END) AS size_sorting
            "))
            ->where('ps.qty', '>', 0)
            ->orderBy('ps.id', 'asc')
            ->get();
        $size_sorting = collect($po_size)->where('size_sorting',7)->count();
        if($size_sorting > 0)
        {
            $sizes = collect($po_size)->map(function($q){
                $q->actual_size = $q->size;
                $size = preg_split("/(\/| \?|=|X|x|-)/", $q->size)[0];
                if(preg_match('/^\d+\s\d+$/', $q->size))
                {
                    $check_size = explode(" ",$q->size);
                    $size = $check_size[0];
                }else{
                    $check_size = preg_split("/(\/| \?|=|X|x|-)/", $q->size);
                }
                $check_size_integer = end($check_size);
                if (count($check_size) > 1 && is_numeric($check_size_integer)) {
                    $q->size = $size;
                    $q->inseam =  $check_size_integer;
                }
                return $q;
            })->sortBy('size');
        }else{
            $sizes = collect($po_size)->map(function($q){
                $q->actual_size = $q->size;
                $size = preg_split("/(\/| \?|=|X|x|-)/", $q->size)[0];
                if(preg_match('/^\d+\s\d+$/', $q->size))
                {
                    $check_size = explode(" ",$q->size);
                    $size = $check_size[0];
                }else{
                    $check_size = preg_split("/(\/| \?|=|X|x|-)/", $q->size);
                }
                $check_size_integer = end($check_size);
                if (count($check_size) > 1 && is_numeric($check_size_integer)) {
                    $q->size = $size;
                    $q->inseam =  $check_size_integer;
                }
                return $q;
            })->sortBy('size_sorting');
        }

        $inseam = collect($sizes)->whereNotNull('inseam')->groupBy('inseam')->map(function($q,$inseam){
            $sizes = collect($q)->pluck('actual_size','id')->unique()->all();
            return (Object)[
                'group_no' => $inseam,
                'sizes' => $sizes,
                'colspan'  => count($sizes)
            ];
        })->sortBy('group_no');

        if(count($inseam) > 0)
        {
            $allSizes = $inseam->flatMap(function ($group) {
                static $sizeIdCounter = 0;
                $groupNo = $group->group_no;
                $sizes = $group->sizes;
                // Add group number to each size
                return collect($sizes)->map(function ($size,$size_id) use ($groupNo,&$sizeIdCounter) {
                    $sizeIdCounter++;
                    return (Object)[
                        'inseam' => $groupNo,
                        'size_index' => $sizeIdCounter,
                        'id'=> $size_id,
                        'size'=> $size,
                        'no_of_size'=>'',
                    ];
                });
            })->values()->all();
        }else{
            static $sizeIdCounter = 0;
            $allSizes = $sizes->values()->all();
        }
        return response()->json($allSizes);
    }

    public function style_parts_list(Request $request)
    {
        $parts = DB::table('mbm_production.bundle_parts')
            ->where([['stl_id',$request->stl_id],['status',1]])
            ->select('id', 'name')
            ->orderBy('id', 'asc')
            ->get();
        return response()->json($parts);
    }

    public function prodAttributes()
    {
        $priorityUnits = [1, 2, 3];
        $allowedUnits = array_intersect(auth()->user()->unit_permissions(), $priorityUnits);

        $data["unitList"] = DB::table("hr_unit")
            ->select("hr_unit_id", "hr_unit_short_name")
            ->whereIn('hr_unit_id', $allowedUnits)
            ->get();

        $unitIds = $data["unitList"]->pluck('hr_unit_id')->all();

        $data['unit_id'] = (string)collect($priorityUnits)->first(fn($id) => in_array($id, $unitIds)) ?? '';
        $floorData = DB::table('hr_floor')
            ->select(
                'hr_floor.hr_floor_name',
                'hr_floor.hr_floor_id',
                'hr_floor.hr_floor_unit_id',
                'hr_line.hr_line_name',
                'hr_line.hr_line_id'
            )
            ->join('hr_line', 'hr_line.hr_line_floor_id', 'hr_floor.hr_floor_id')
            ->whereIn('hr_floor.hr_floor_unit_id', $priorityUnits)
            ->where('hr_line.opr_id', 2)
            ->get();

        $floorCollection = collect($floorData);

        $data['floorList'] = $floorCollection
            ->unique('hr_floor_id')
            ->groupBy('hr_floor_unit_id')
            ->toArray();

        $data['lineList'] = $floorCollection
            ->unique('hr_line_id')
            ->groupBy('hr_floor_id')->map(function($q){
                return $q->keyBy('hr_line_id');
            })
            ->toArray();

        return response()->json($data);
    }

    public function bundleProd(Request $request)
    {
        // dd($request->all());
        $data['type'] = 'error';
        DB::beginTransaction();
        try {
            // get pt id
            $ptId = DB::table('pt_sewing_daily_line_targets')
                ->where('hr_unit_id', $request->unit_id)
                ->where('hr_line_id', $request->line_id)
                ->where('production_date', $request->prod_date)
                ->where('opr_id', $request->opr_id)
                ->value('id');

            if (!$ptId) {
                $data['message'] = 'Today Line target missing, please setup this line target';
                return response()->json($data);
            }

            // Fetch Bundles
            $getBundle = DB::table('mbm_production.bundle_cut_size_shade as csz')
                ->select('csz.id', 'csz.bundle_category', 'csz.po_info', 'csz.po_id', 'csz.bc_size_id', 's.qty', 'm.cpm_id', 'm.id as bcm_id', 'cpms.cp_marker_id', 'cpms.id as cpms_id', 'bcs.size_no', DB::raw("NULLIF(NULLIF(m.os_order_id, 0), '') as os_order_id"))
                ->join('mbm_production.bundle_cut_master AS m', 'm.id', 'csz.bcm_id')
                ->join('mbm_production.bundle_cut_shade AS s', 's.id', 'csz.bc_shade_id')
                ->leftJoin('mbm_production.bundle_cut_size AS bcs', 'csz.bc_size_id', 'bcs.id')
                ->leftJoin('mbm_production.cut_plan_marker_statement as cpms', 'm.st_marker_id', 'cpms.id')
                ->whereIn('csz.id', $request->bundle_ids)
                ->get();

            $osOrdersByPo = [];
            $getBundle->keyBy('po_id')->map(function ($item, $key) use (&$osOrdersByPo) {
                // dd($item->os_order_id);
                return $osOrdersByPo[$key] = $item->os_order_id;
            });
            // dd($osOrdersByPo);
            $poData = [];

            foreach ($getBundle as $bundle) {
                if ($bundle->bundle_category == 1) {
                    $poData[] = [
                        'bundle_id' => $bundle->id,
                        'bc_size_id' => $bundle->bc_size_id,
                        // 'cpm_id' => $bundle->cpm_id,
                        // 'size_id' => $bundle->size_id,
                        'size_no' => $bundle->size_no,
                        'po_id' => $bundle->po_id,
                        'qty' => $bundle->qty
                    ];
                } else {
                    $decoded = json_decode($bundle->po_info);
                    foreach ($decoded as $po) {
                        $poData[] = [
                            'bundle_id' => $bundle->id,
                            'bc_size_id' => $bundle->bc_size_id,
                            // 'cpm_id' => $bundle->cpm_id,
                            // 'size_id' => $bundle->size_id,
                            'size_no' => $bundle->size_no,
                            'po_id' => $po->po_id,
                            'qty' => $po->qty
                        ];
                    }
                }
            }

            if (empty($poData)) return response()->json(['type' => 'error', 'message' => 'No PO data found.']);
            // dd($poData);
            $poIds = array_unique(array_column($poData, 'po_id'));
            $createdBy = auth()->user()->id;
            // Fetch PO Master Data
            $getPoData = DB::table('mr_purchase_order as po')
                ->select(
                    'o.order_id', 'po.po_id', 'po.po_no as e_po_no', 'c.clr_name as e_clr_name',
                    'o.order_code as e_order_code', 's.stl_no as e_stl_no', 'o.unit_id as hr_unit_id',
                    's.stl_id', 'po.clr_id', 'po.po_qty', "oo.os_order_code", "oo.style as os_stl_no", "ooc.clr_qty as os_po_qty"
                )
                ->leftJoin('mr_order_entry as o', 'po.mr_order_entry_order_id', 'o.order_id')
                ->leftJoin('mr_style as s', 'o.mr_style_stl_id', 's.stl_id')
                ->leftJoin('mr_material_color as c', 'po.clr_id', 'c.clr_id')
                ->leftJoin("mbm_os.os_orders as oo", "oo.mr_order_id", "o.order_id")
                ->leftJoin("mbm_os.os_order_color as ooc", function ($j) {
                    $j->on('oo.id', '=', 'ooc.os_order_id')
                        ->whereColumn('po.po_id', 'ooc.po_id');
                })
                ->whereIn('po.po_id', $poIds)
                ->get()
                ->keyBy('po_id');

            // Prepare and Group PO Info
            $poInfo = collect($poData)->map(function ($p) use ($getPoData) {
                $master = $getPoData[$p['po_id']] ?? null;
                return $master ? array_merge($p, (array) $master) : null;
            })->filter()->groupBy('po_id')->map(function ($group) {
                $first = $group->first();
                $first['qty'] = $group->sum('qty');
                return $first;
            })->values();

            // Pre-fetch Existing Production Quantities
            $existingProd = DB::table('daily_productions')
                ->select('po_id', 'prod_qty')
                ->where('pt_daily_line_target_id', $ptId)
                ->where('prod_unit_id', $request->unit_id)
                ->where('prod_date', $request->prod_date)
                ->where('mr_operation_type_id', $request->opr_id)
                ->where('status', $request->status)
                ->get()
                ->keyBy('po_id');

            // Batch Insert or Update Production and History
            $prodHistory = [];
            $prodBundle = [];
            foreach ($poInfo as $prod) {
                $existingQty = $existingProd[$prod['po_id']]->prod_qty ?? 0;
                $totalQty = $prod['qty'] + $existingQty;

                $eStlNo = $prod['e_stl_no'];
                $eOrderCode = $prod['e_order_code'];
                $ePoQty = $prod['po_qty'];

                if (isset($osOrdersByPo[$prod['po_id']]) && !is_null($osOrdersByPo[$prod['po_id']])) {
                    $eStlNo = $prod['os_stl_no'];
                    $eOrderCode = $prod['os_order_code'];
                    $ePoQty = $prod['os_po_qty'];
                }

                $dailyProduction = DailyProduction::updateOrCreate(
                    [
                        'pt_daily_line_target_id' => $ptId,
                        'hr_unit_id' => $prod['hr_unit_id'],
                        'mr_operation_type_id' => $request->opr_id,
                        'po_id' => $prod['po_id'],
                        'status' => $request->status,
                        'prod_date' => $request->prod_date,
                    ],
                    [
                        'order_id' => $prod['order_id'],
                        'stl_id' => $prod['stl_id'] ?? '',
                        'clr_id' => $prod['clr_id'],
                        'clr_qty' => $ePoQty,
                        'prod_unit_id' => $request->unit_id,
                        'e_stl_no' => $eStlNo,
                        'e_order_code' => $eOrderCode,
                        'e_po_no' => $prod['e_po_no'], // fixed key access
                        'e_clr_name' => $prod['e_clr_name'],
                        'prod_qty' => $totalQty,
                        'hr_line_id' => $request->line_id,
                        'os_order_id' => isset($osOrdersByPo[$prod['po_id']]) ? $osOrdersByPo[$prod['po_id']] : null,
                    ]
                );

                $prodHistory[] = [
                    'production_date' => $dailyProduction->prod_date,
                    'daily_production_id' => $dailyProduction->id,
                    'hr_line_id' => $request->unit_id,
                    'action' => 'increment',
                    'po_id' => $prod['po_id'],
                    'group_key' => $prod['bundle_id'],
                    'opr_id' => $request->opr_id,
                    'status' => $request->status
                ];
            }
            $prodPoData = collect($prodHistory)->pluck('daily_production_id', 'po_id');
            // statement 
            $bundleFirst = collect($getBundle)->first();
            $stMaser = [
                'cpm_id' => $bundleFirst->cpm_id,
                'cp_marker_id' => $bundleFirst->cp_marker_id,
                'bcm_id' => $bundleFirst->bcm_id,
                'cpms_id' => $bundleFirst->cpms_id,
                'line_id' => $request->line_id,
                'unit_id' => $request->unit_id,
                'statement_date' => $request->prod_date,
                'total_qty' => collect($poData)->sum('qty'),
                'created_by' => $createdBy,
                'production_type' => request()->production_type,
            ];
            // $bsId = 1;
            $bsId = DB::table('mbm_production.bundle_statement')->insertGetId($stMaser);
            $statementDetails = [];
            foreach ($poData as $key => $bundle) {
                $statementDetails[] = [
                    'bcss_id' => $bundle['bundle_id'],
                    'prod_id' => $prodPoData[$bundle['po_id']]??null,
                    'bs_id' => $bsId,
                    'bc_size_id' => $bundle['bc_size_id'],
                    'po_id' => $bundle['po_id'],
                    'po_qty' => $bundle['qty'],
                    // 'size_id' => $bundle['size_id'],
                    'size_no' => $bundle['size_no'],
                    'po_size_id' => $bundle['po_id'].'_'.$bundle['size_no']
                ];
                $prodBundle[] = [
                    'bcss_id' => $bundle['bundle_id'],
                    'prod_info' => $prodPoData[$bundle['po_id']]??null,
                    'line_id' => $request->line_id,
                    'created_by' => $createdBy
                ];
            }

            // dd($statementDetails);
            // create prod history
            if(count($prodHistory) > 0) {
                DB::table('production_output_actions')->insertOrIgnore($prodHistory);
            }

            if(count($prodBundle) > 0) {
                $prodBundleInsert = collect($prodBundle)->groupBy('bcss_id')->map(function($q){
                    $prod = $q->first();
                    $prod['prod_info'] = implode(',',array_unique(array_column($q->toArray(), 'prod_info')));
                    return $prod;

                })->values()->all();
                // dd($prodBundleInsert);
                DB::table('mbm_production.bundle_production')->insert($prodBundleInsert);
            }
            // statement details
            if(count($statementDetails) > 0) {
                $statementDetailsInsert = collect($statementDetails)->groupBy('po_size_id')->map(function($q){
                    $prod = $q->first();
                    $prod['po_qty'] = $q->sum('po_qty');
                    unset($prod['po_size_id']);
                    return $prod;

                })->values()->all();
                // dd($prodBundleInsert);
                DB::table('mbm_production.bundle_statement_details')->insert($statementDetailsInsert);
            }
            DB::commit();
            $data['type'] = 'success';
            $data['message'] = 'Successfully production sewing input';
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }

    public function getLinesByUnit($unitId)
    {
        $lines = DB::table('hr_line')
            ->select('hr_line_id as id', 'hr_line_name as name')
            ->where('hr_line_unit_id', $unitId)
            ->get();

        return response()->json($lines);
    }

    public function statement()
    {
        $data['unit_select_list'] = DB::table('hr_unit')->select('hr_unit_name', 'hr_unit_short_name', 'hr_unit_id')->get();
        $data['unit_list'] = collect($data['unit_select_list'])->whereIn('hr_unit_id', [1,2,3])->pluck('hr_unit_short_name', 'hr_unit_id');

        return view('production.bundle-cut.statement', compact('data'));
    }

    public function statementData(Request $request)
    {
        $query = DB::table('mbm_production.bundle_statement as bs')
            ->select(
                'bs.id', 'bs.unit_id', 'bs.statement_date', 'bs.total_qty', 'bs.line_id', 'bs.created_by',
                'cpm.order_data', 'cpm.clr_data', 'cpm.clr_qty', 'cpm.b_id', 'cpm.stl_id', 'cpm.excess_cut_prctg', 'cpm.stl_description',
                'bcm.cut_no', 'cpms.st_marker_no', 'bs.cpm_id',
                'bcm.cut_no as cut_marker',
                // DB::raw("CONCAT(bcm.cut_no, IFNULL(cpms.st_marker_no, '')) as cut_marker")
            )
            ->leftJoin('mbm_production.cut_plan_master as cpm', 'bs.cpm_id', '=', 'cpm.id')
            ->leftJoin('mbm_production.cut_plan_marker_statement as cpms', 'bs.cpms_id', '=', 'cpms.id')
            ->leftJoin('mbm_production.bundle_cut_master as bcm', 'bs.bcm_id', '=', 'bcm.id')
            ->whereIn('bs.unit_id', auth()->user()->unit_permissions())
            ->orderBy('bs.id', 'DESC')
            ->when($request->filled('search'), function ($q) use ($request) {
                $q->where('cpm.order_data', 'like', "%{$request->search}%")
                ->orWhere('bs.statement_date', 'like', "%{$request->search}%")
                ->orWhere('bs.total_qty', 'like', "%{$request->search}%");
            })
            ->when($request->filled('filter'), function ($q) use ($request) {
                $filter = json_decode($request->filter, true);
                if ($filter) {
                    foreach ($filter as $name => $value) {
                        $value = trim($value);
                        if (!empty($value)) {
                            switch ($name) {
                                case 'unit_id':
                                    $q->where('bs.unit_id', $value);
                                    break;
                                case 'order_no':
                                    $q->where('cpm.order_data', 'like', "%{$value}%");
                                    break;    
                                case 'statement_date':
                                    $q->where('bs.statement_date', 'like', "%{$value}%");
                                    break;
                                case 'total_qty':
                                    $q->where('bs.total_qty', $value);
                                    break;
                                default:
                                    $q->where($name, 'like', "%{$value}%");
                                    break;
                            }
                        }
                    }
                }
            });
        // dd($query->get());
        if ($request->export == 'excel') {
            return $this->exportToExcel($query, 'ord_clr');
        }
        
        $perPage = $request->input('per_page', 20);
        $results = $perPage === 'All' ? $query->get() : $query->paginate($perPage);

        $lineIds = collect($results->items())->pluck('line_id')->unique()->toArray();
        $stlIds = collect($results->items())->pluck('stl_id')->unique()->values()->toArray();
        $getStl = [];
        if(!empty($stlIds)) {
            $getStl = DB::table('mr_style')
                ->select('stl_no', 'stl_id')
                ->whereIn('stl_id', $stlIds)
                ->pluck('stl_no', 'stl_id');
        }
        $unitIds = collect($results->items())->pluck('unit_id')->unique()->toArray();
        $userIds = collect($results->items())->pluck('created_by')->unique()->toArray();
        $byrIds = collect($results->items())->pluck('b_id')->unique()->toArray();
        // $units = collect(unit_by_id())->whereIn('hr_unit_id', $unitIds)->pluck('hr_unit_short_name', 'hr_unit_id');
        $units = collect(unit_by_id())->whereIn('hr_unit_id', $unitIds)->keyBy('hr_unit_id');
        $buyers = collect(buyer_by_id())->whereIn('b_id', $byrIds)->pluck('b_shortname', 'b_id');
        $lines = DB::table('hr_line')->whereIn('hr_line_id', $lineIds)->pluck('hr_line_name', 'hr_line_id');
        $users = DB::table('users')->whereIn('id', $userIds)->pluck('name', 'id');
        $results->getCollection()->transform(function ($q) use ($units, $lines, $users, $buyers, $getStl) {
            $q->code = 'ST-'.$q->id;
            $q->line_name = 'Line-'.($lines[$q->line_id]??null);
            $q->unit_name = $units[$q->unit_id]?($units[$q->unit_id]['hr_unit_short_name']??null):null;
                $q->unit_logo = $units[$q->unit_id]?($units[$q->unit_id]['hr_unit_logo']??null):null;
            $q->buyer_name = $buyers[$q->b_id]??null;
            $q->created_by = $users[$q->created_by]??null;
            $q->order_no = null;
            $q->stl_no = $getStl[$q->stl_id]??null;
            $q->clr_name = null;
            if($q->order_data != null) {
                $ordData = json_decode($q->order_data);
                $ordColumn = array_column($ordData, 'order_code');
                $q->order_no = implode(',', $ordColumn);
                $sltColumn = array_filter(array_column($ordData, 'stl_no'));
                if(count($sltColumn) > 0) {
                    $q->stl_no = implode(',', $sltColumn);
                }
                $q->garment_qty = collect($ordData)->sum('order_qty')??0;
            }
            if($q->clr_data != null) {
                $clrData = json_decode($q->clr_data);
                $clrCode = [];
                foreach ($clrData as $key => $clr) {
                    $clrInfo = $clr->clr_name.'-'.$clr->clr_addt_name;
                    $clrCode[] = $clrInfo;
                }
                $q->clr_name = implode(',', $clrCode);
            }
            unset($q->order_data, $q->clr_data);
            return $q;
        });

        return new QueryBuilderBaseDataTableCollection($results);
    }

    public function orderColorWiseStList(Request $request)
    {
        $unitId   = $request->unit_id;
        $orderIds = (array) $request->order_id;
        $clrIds   = (array) $request->color_id;
        $lineId   = $request->line_id; 

        $query = DB::table('mbm_production.bundle_statement as bs')
            ->select(
                'bs.id', 'bs.unit_id', 'bs.statement_date', 'bs.total_qty', 
                'bs.line_id', 'l.hr_line_name', 'bs.created_by', 'u.name',
                'cpm.order_data', 'cpm.clr_data', 'cpm.clr_qty', 
                'cpm.b_id', 'b.b_shortname', 'stl.stl_id', 'cpm.excess_cut_prctg', 
                'stl.stl_description', 'stl.stl_no',
                'bcm.cut_no', 'cpms.st_marker_no', 'bs.cpm_id', 
                'unit.hr_unit_short_name', 'unit.hr_unit_logo', 'moe.order_qty', 'cpms.st_sg', 'ms.se_name',
                DB::raw('bcm.cut_no as cut_marke')
            )
            ->leftJoin('mbm_production.cut_plan_master as cpm', 'bs.cpm_id', '=', 'cpm.id')
            ->leftJoin('mbm_production.cut_plan_marker_statement as cpms', 'bs.cpms_id', '=', 'cpms.id')
            ->leftJoin('mbm_production.bundle_cut_master as bcm', 'bs.bcm_id', '=', 'bcm.id')
            ->leftJoin('hr_line as l', 'bs.line_id', 'l.hr_line_id')
            ->leftJoin('users as u', 'bs.created_by', 'u.id')
            ->leftJoin('mr_style as stl', 'cpm.stl_id', 'stl.stl_id')
            ->leftJoin('mr_buyer as b', 'cpm.b_id', 'b.b_id')
            ->leftJoin('hr_unit as unit', 'bs.unit_id', 'unit.hr_unit_id')
            ->leftJoin('mr_order_entry as moe', DB::raw("JSON_UNQUOTE(JSON_EXTRACT(cpm.order_data, '$[0].order_id'))"), '=', 'moe.order_id')
            ->leftJoin('mr_season as ms', 'moe.mr_season_se_id', '=', 'ms.se_id')
            ->where('bs.unit_id', $unitId);

        // filter by order_id
        if (!empty($orderIds)) {
            $query->where(function ($q) use ($orderIds) {
                foreach ($orderIds as $orderId) {
                    $q->orWhereRaw("JSON_SEARCH(cpm.order_data, 'one', ?, NULL, '$[*].order_id') IS NOT NULL", [$orderId]);
                }
            });
        }

        // filter by clr_id
        if (!empty($clrIds)) {
            $query->where(function ($q) use ($clrIds) {
                foreach ($clrIds as $clrId) {
                    $q->orWhereRaw("JSON_SEARCH(cpm.clr_data, 'one', ?, NULL, '$[*].clr_id') IS NOT NULL", [$clrId]);
                }
            });
        }

        if (!empty($lineId) && $lineId !== "null") {
            $query->where('bs.line_id', $lineId);
        }

        $results = $query->orderBy('bs.id', 'desc')->get();

        // dd($results);

        return $results;
    }


    public function bunStList($bundle_id)
    {
        $data['type'] = 'error';
        try {
            $results = DB::table('mbm_production.bundle_statement as bs')
                ->select(
                    'bs.id', 'bs.unit_id', 'bs.statement_date', 'bs.total_qty', 'bs.line_id', 'bs.created_by',
                    'cpm.order_data', 'cpm.clr_data', 'cpm.clr_qty', 'cpm.b_id', 'cpm.stl_id', 'cpm.excess_cut_prctg', 'cpm.gsl_style', 'cpm.stl_description',
                    'bcm.cut_no', 'cpms.st_marker_no', 'bs.cpm_id',
                    DB::raw("CONCAT(bcm.cut_no, IFNULL(cpms.st_marker_no, '')) as cut_marker")
                )
                ->leftJoin('mbm_production.cut_plan_master as cpm', 'bs.cpm_id', '=', 'cpm.id')
                ->leftJoin('mbm_production.cut_plan_marker_statement as cpms', 'bs.cpms_id', '=', 'cpms.id')
                ->leftJoin('mbm_production.bundle_cut_master as bcm', 'bs.bcm_id', '=', 'bcm.id')
                ->whereIn('bs.unit_id', auth()->user()->unit_permissions())
                ->where('bcm.id', $bundle_id)
                ->get();
            if(empty($results)) {
                $data['message'] = 'No records found!';
                return response()->json($data);
            }
            $lineIds = collect($results)->pluck('line_id')->unique()->toArray();
            $stlIds = collect($results)->pluck('stl_id')->unique()->values()->toArray();
            $getStl = [];
            if(!empty($stlIds)) {
                $getStl = DB::table('mr_style')
                    ->select('stl_no', 'stl_id')
                    ->whereIn('stl_id', $stlIds)
                    ->pluck('stl_no', 'stl_id');
            }

            $unitIds = collect($results)->pluck('unit_id')->unique()->toArray();
            $userIds = collect($results)->pluck('created_by')->unique()->toArray();
            $byrIds = collect($results)->pluck('b_id')->unique()->toArray();
            // $units = collect(unit_by_id())->whereIn('hr_unit_id', $unitIds)->pluck('hr_unit_short_name', 'hr_unit_id');
            $units = collect(unit_by_id())->whereIn('hr_unit_id', $unitIds)->keyBy('hr_unit_id');
            $buyers = collect(buyer_by_id())->whereIn('b_id', $byrIds)->pluck('b_shortname', 'b_id');
            $lines = DB::table('hr_line')->whereIn('hr_line_id', $lineIds)->pluck('hr_line_name', 'hr_line_id');
            $users = DB::table('users')->whereIn('id', $userIds)->pluck('name', 'id');
            $results->map(function ($q) use ($units, $lines, $users, $buyers, $getStl) {
                $q->code = 'ST-'.$q->id;
                $q->line_name = 'Line-'.($lines[$q->line_id]??null);
                $q->unit_name = $units[$q->unit_id]?($units[$q->unit_id]['hr_unit_short_name']??null):null;
                $q->unit_logo = $units[$q->unit_id]?($units[$q->unit_id]['hr_unit_logo']??null):null;
                $q->buyer_name = $buyers[$q->b_id]??null;
                $q->created_by = $users[$q->created_by]??null;
                $q->order_no = null;
                $q->stl_no = $getStl[$q->stl_id]??null;
                $q->clr_name = null;
                if($q->order_data != null) {
                    $ordData = json_decode($q->order_data);
                    $ordColumn = array_column($ordData, 'order_code');
                    $q->order_no = implode(',', $ordColumn);
                    $sltColumn = array_filter(array_column($ordData, 'stl_no'));
                    if(count($sltColumn) > 0) {
                        $q->stl_no = implode(',', $sltColumn);
                    }
                    $q->garment_qty = collect($ordData)->sum('order_qty')??0;
                }
                if($q->clr_data != null) {
                    $clrData = json_decode($q->clr_data);
                    $clrCode = [];
                    foreach ($clrData as $key => $clr) {
                        $clrInfo = $clr->clr_name.'-'.$clr->clr_addt_name;
                        $clrCode[] = $clrInfo;
                    }
                    $q->clr_name = implode(',', $clrCode);
                }
                unset($q->order_data, $q->clr_data);
                return $q;
            });
            $data['type'] = 'success';
            $data['data'] = $results;
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }

    public function stView(Request $request)
    {
        $data['type'] = 'error';
        try {
            $stData = DB::table('mbm_production.bundle_statement_details as bsd')
                ->select(
                    'bcs.size_no',
                    'bsd.bc_size_id',
                    'bcs.size_id',
                    'bsd.po_qty', 'po.ref_po_no','po.po_no as actual_po_no', 'po.po_id',
                    DB::raw("CASE WHEN po.po_type = 'regular' THEN po.po_no ELSE CONCAT(po.po_no,' (PPK)') END AS po_no"),
                    DB::raw("CASE 
                                WHEN po.ref_po_no != '' 
                                    THEN CASE 
                                        WHEN po.po_type = 'ppk' THEN CONCAT(po.ref_po_no, ' (PPK)') 
                                        ELSE po.ref_po_no 
                                    END 
                                ELSE po.po_no 
                             END AS ref_po_no"),
                    DB::raw("DATE_SUB(po.po_ex_fty, INTERVAL 7 DAY) AS delivery_dt"),
                    'c.cnt_name AS country'
                )
                ->leftJoin('mbm_production.bundle_cut_size as bcs', 'bsd.bc_size_id', '=', 'bcs.id')
                ->leftJoin('mr_purchase_order as po', 'bsd.po_id', '=', 'po.po_id')
                ->leftJoin('mr_country as c', 'po.po_delivery_country', '=', 'c.cnt_id')
                ->where('bsd.bs_id', $request->statement_id)
                ->get();

            // $data['sizes'] = $stData->pluck('size_no')->unique()->sort()->values();
            $data['sizes'] = collect($stData)->groupBy('size_no', true)
                ->map(function($q, $sk){
                    return [
                        'size_no' => $sk,
                        'size_qty' => collect($q)->sum('po_qty'),
                    ];
                });

            $data['po_data'] = $stData->groupBy('po_id')->map(function ($group) {
                $first = $group->first();
                $po = (object) [
                    'split_po_no' => ($first->ref_po_no != $first->po_no)?$first->actual_po_no:null,
                    'po_no' => $first->ref_po_no ?: $first->po_no,
                    'delivery_dt' => $first->delivery_dt,
                    'country' => $first->country,
                    'size' => $group->groupBy('size_no')->map(fn($items) => $items->sum('po_qty')),
                    'total_qty' => $group->sum('po_qty')
                ];
                return $po;
            })->values();

            $data['type'] = 'success';
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
        }

        // dd($data);
        return response()->json($data);
    }

    public function multipleStView(Request $request)
    {
        // dd($request->all());
        $data['type'] = 'error';
        try {
            $selected = $request->input('selected'); 
            $allData = [];

            foreach ($selected as $sel) {
                $statementId = $sel['statement_id'];
                $cpmId = $sel['cpm_id'];
                $hr_unit_id = $sel['hr_unit_id'];
                $unit_name = $sel['unit_name'];
                $buyer_id = $sel['buyer_id'];
                $buyer_name = $sel['buyer_name'];
                $order_data = $sel['order_data'];
                $clr_data = $sel['clr_data'];
                $cut_no = $sel['cut_no'];
                $statement_date = $sel['statement_date'];
                $hr_line_name = $sel['hr_line_name'];
                $line_id = $sel['line_id'];
                $total_qty = $sel['total_qty'];
                $created_by = $sel['created_by'];
                $name = $sel['name'];
                $excess_cut_prctg = $sel['excess_cut_prctg'];
                $clr_qty = $sel['clr_qty'];
                $stl_id = $sel['stl_id'];
                $style_name = $sel['style_name'];
                $stl_description = $sel['stl_description'];
                $order_qty = $sel['order_qty'];
                $hr_unit_logo = $sel['hr_unit_logo'];
                $st_sg = $sel['st_sg'];
                $se_name = $sel['se_name'];

                $stData = DB::table('mbm_production.bundle_statement_details as bsd')
                    ->select(
                        'bcs.size_no',
                        'bsd.po_qty', 
                        'po.ref_po_no',
                        'po.po_no as actual_po_no',
                        'po.po_id',
                        DB::raw("CASE WHEN po.po_type = 'regular' THEN po.po_no ELSE CONCAT(po.po_no,' (PPK)') END AS po_no"),
                        DB::raw("CASE 
                                    WHEN po.ref_po_no != '' 
                                        THEN CASE 
                                            WHEN po.po_type = 'ppk' THEN CONCAT(po.ref_po_no, ' (PPK)') 
                                            ELSE po.ref_po_no 
                                        END 
                                    ELSE po.po_no 
                                END AS ref_po_no"),
                        DB::raw("DATE_SUB(po.po_ex_fty, INTERVAL 7 DAY) AS delivery_dt"),
                        'c.cnt_name AS country'
                    )
                    ->leftJoin('mbm_production.bundle_cut_size as bcs', 'bsd.bc_size_id', '=', 'bcs.id')
                    ->leftJoin('mr_purchase_order as po', 'bsd.po_id', '=', 'po.po_id')
                    ->leftJoin('mr_country as c', 'po.po_delivery_country', '=', 'c.cnt_id')
                    ->where('bsd.bs_id', $statementId)
                    ->get();

                $sizes = collect($stData)->groupBy('size_no', true)
                    ->map(function($q, $sk){
                        return [
                            'size_no' => $sk,
                            'size_qty' => collect($q)->sum('po_qty'),
                        ];
                    });

                $po_data = $stData->groupBy('po_id')->map(function ($group) {
                    $first = $group->first();
                    return (object) [
                        'split_po_no' => ($first->ref_po_no != $first->po_no) ? $first->actual_po_no : null,
                        'po_no'       => $first->ref_po_no ?: $first->po_no,
                        'delivery_dt' => $first->delivery_dt,
                        'country'     => $first->country,
                        'size'        => $group->groupBy('size_no')->map(fn($items) => $items->sum('po_qty')),
                        'total_qty'   => $group->sum('po_qty')
                    ];
                })->values();

                $allData[] = [
                    'statement_id' => $statementId,
                    'cpm_id'       => $cpmId,
                    'hr_unit_id'   => $hr_unit_id,
                    'unit_name'    => $unit_name,
                    'buyer_id'     => $buyer_id,
                    'buyer_name'   => $buyer_name,
                    'order_data'   => $order_data,
                    'clr_data'     => $clr_data,
                    'cut_no'       => $cut_no,
                    'statement_date' => $statement_date,
                    'hr_line_name' => $hr_line_name,
                    'line_id'      => $line_id,
                    'total_qty'    => $total_qty,
                    'created_by'   => $created_by,
                    'name'         => $name,
                    'excess_cut_prctg' => $excess_cut_prctg,
                    'clr_qty'      => $clr_qty,
                    'stl_id'       => $stl_id,
                    'style_name'   => $style_name,
                    'stl_description' => $stl_description,
                    'order_qty'    => $order_qty,
                    'hr_unit_logo' => $hr_unit_logo,
                    'st_sg'        => $st_sg,
                    'sizes'        => $sizes,
                    'po_data'      => $po_data,
                    'se_name'      => $se_name                
                ];
            }

            $data['type'] = 'success';
            $data['statements'] = $allData;
            // dd($data);

        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
        }

        return response()->json($data);
    }

    public function statementPdfDownload($id)
    {
        try {
            $bundle = DB::table('mbm_production.bundle_statement as bs')
                ->select(
                    'bs.id', 'bs.unit_id', 'bs.statement_date', 'bs.total_qty', 'bs.line_id', 'u.name as created_by',
                    'cpm.order_data', 'cpm.clr_data', 'cpm.clr_qty', 'cpm.b_id', 'cpm.stl_id', 'cpm.excess_cut_prctg', 
                    'cpm.gsl_style', 'cpm.stl_description', 'bcm.cut_no', 'cpms.st_marker_no', 'bs.cpm_id', 's.stl_no', 'cpms.st_sg',
                    DB::raw("CONCAT('Line-',l.hr_line_name) as line_name"),
                    DB::raw("CONCAT(bcm.cut_no, IFNULL(cpms.st_marker_no, '')) as cut_marker")
                )
                ->leftJoin('mbm_production.cut_plan_master as cpm', 'bs.cpm_id', '=', 'cpm.id')
                ->leftJoin('mbm_production.cut_plan_marker_statement as cpms', 'bs.cpms_id', '=', 'cpms.id')
                ->leftJoin('mbm_production.bundle_cut_master as bcm', 'bs.bcm_id', '=', 'bcm.id')
                ->leftJoin('mr_style as s', 'cpm.stl_id', 's.stl_id')
                ->leftJoin('hr_line as l', 'bs.line_id', 'l.hr_line_id')
                ->leftJoin('users as u', 'bs.created_by', 'u.id')
                ->where('bs.id', $id)
                ->first();

            if (!$bundle) {
                abort(404, 'Bundle not found');
            }
            $units = collect(unit_by_id())
                ->where('hr_unit_id', $bundle->unit_id)
                ->first();
            $buyers = collect(buyer_by_id())->where('b_id', $bundle->b_id)->pluck('b_shortname', 'b_id');
            $bundle->code = 'ST-'.$bundle->id;
            $bundle->unit_name = $units['hr_unit_short_name']??null;
            // $bundle->unit_logo = $units['hr_unit_logo']??null;
            // dd(file_exists(public_path($units['hr_unit_logo'])));
            if (!empty($units['hr_unit_logo'])) {
                $logoPath = public_path($units['hr_unit_logo']);

                if (file_exists($logoPath)) {
                    $logoMime = mime_content_type($logoPath);
                    $logoData = base64_encode(file_get_contents($logoPath));
                    $bundle->unit_logo = "data:$logoMime;base64,$logoData";
                } else {
                    $bundle->unit_logo = null;
                }
            } else {
                $bundle->unit_logo = null;
            }

            $bundle->buyer_name = $buyers[$bundle->b_id]??null;
            $bundle->order_no = null;
            $bundle->clr_name = null;
            if($bundle->order_data != null) {
                $ordData = json_decode($bundle->order_data);
                $ordColumn = array_column($ordData, 'order_code');
                $bundle->order_no = implode(',', $ordColumn);
                $sltColumn = array_filter(array_column($ordData, 'stl_no'));
                if(count($sltColumn) > 0) {
                    $bundle->stl_no = implode(',', $sltColumn);
                }
                $bundle->garment_qty = collect($ordData)->sum('order_qty')??0;
            }
            if($bundle->clr_data != null) {
                $clrData = json_decode($bundle->clr_data);
                $clrCode = [];
                foreach ($clrData as $key => $clr) {
                    $clrInfo = $clr->clr_name.'-'.$clr->clr_addt_name;
                    $clrCode[] = $clrInfo;
                }
                $bundle->clr_name = implode(',', $clrCode);
            }
            unset($bundle->order_data, $bundle->clr_data);

            $stData = DB::table('mbm_production.bundle_statement_details as bsd')
                ->select(
                    'bcs.size_no',
                    'bsd.po_qty','po.ref_po_no','po.po_no as actual_po_no', 'po.po_id',
                    DB::raw("CASE WHEN po.po_type = 'regular' THEN po.po_no ELSE CONCAT(po.po_no,' (PPK)') END AS po_no"),
                    DB::raw("CASE 
                                WHEN po.ref_po_no != '' 
                                    THEN CASE 
                                        WHEN po.po_type = 'ppk' THEN CONCAT(po.ref_po_no, ' (PPK)') 
                                        ELSE po.ref_po_no 
                                    END 
                                ELSE po.po_no 
                             END AS ref_po_no"),
                    DB::raw("DATE_SUB(po.po_ex_fty, INTERVAL 7 DAY) AS delivery_dt"),
                    'c.cnt_name AS country'
                )
                ->leftJoin('mbm_production.bundle_cut_size as bcs', 'bsd.bc_size_id', '=', 'bcs.id')
                ->leftJoin('mr_purchase_order as po', 'bsd.po_id', '=', 'po.po_id')
                ->leftJoin('mr_country as c', 'po.po_delivery_country', '=', 'c.cnt_id')
                ->where('bsd.bs_id', $id)
                ->get();
            

            $sizes = collect($stData)->groupBy('size_no', true)
                ->map(function($q, $sk){
                    return [
                        'size_no' => $sk,
                        'size_qty' => collect($q)->sum('po_qty'),
                    ];
                });

            $po_data = $stData->groupBy('po_id')->map(function ($group) {
                $first = $group->first();
                $po = (object) [
                    'split_po_no' => ($first->ref_po_no != $first->po_no)?$first->actual_po_no:null,
                    'po_no' => $first->ref_po_no ?: $first->po_no,
                    'delivery_dt' => $first->delivery_dt,
                    'country' => $first->country,
                    'size' => $group->groupBy('size_no')->map(fn($items) => $items->sum('po_qty')),
                    'total_qty' => $group->sum('po_qty')
                ];
                return $po;
            })->values();
            
            $pdf = Pdf::loadView('production_tracking.report.bundle-cut-statement-pdf', compact('stData', 'sizes', 'po_data', 'bundle'))
                ->setPaper('A4', 'landscape');

            return $pdf->download('cutting-statement-'.$bundle->code.'.pdf');
        } catch (\Exception $e) {
            return response()->json([
                'type' => 'error',
                'message' => $e->getMessage()
            ]);
        }
    }

    public function show(Request $request)
    {
        try {
        $idsParam = $request->query('ids');
        if (empty($idsParam)) {
            abort(400, 'No statement IDs provided');
        }

        $ids = explode(',', $idsParam);

        // Validate that all IDs are numeric
        foreach ($ids as $id) {
            if (!is_numeric($id)) {
                abort(400, 'Invalid statement ID detected');
            }
        }

        $bundles = DB::table('mbm_production.bundle_statement as bs')
            ->select(
                'bs.id', 'bs.unit_id', 'bs.statement_date', 'bs.total_qty', 'bs.line_id', 'u.name as created_by',
                'cpm.order_data', 'cpm.clr_data', 'cpm.clr_qty', 'cpm.b_id', 'cpm.stl_id', 'cpm.excess_cut_prctg', 
                'cpm.gsl_style', 'cpm.stl_description', 'bcm.cut_no', 'cpms.st_marker_no', 'bs.cpm_id', 's.stl_no', 'cpms.st_sg', 'ms.se_name',
                DB::raw("CONCAT('Line-',l.hr_line_name) as line_name"),
                DB::raw("CONCAT(bcm.cut_no, IFNULL(cpms.st_marker_no, '')) as cut_marker")
            )
            ->leftJoin('mbm_production.cut_plan_master as cpm', 'bs.cpm_id', '=', 'cpm.id')
            ->leftJoin('mbm_production.cut_plan_marker_statement as cpms', 'bs.cpms_id', '=', 'cpms.id')
            ->leftJoin('mbm_production.bundle_cut_master as bcm', 'bs.bcm_id', '=', 'bcm.id')
            ->leftJoin('mr_style as s', 'cpm.stl_id', 's.stl_id')
            ->leftJoin('hr_line as l', 'bs.line_id', 'l.hr_line_id')
            ->leftJoin('users as u', 'bs.created_by', 'u.id')
            ->leftJoin('mr_order_entry as moe', DB::raw("JSON_UNQUOTE(JSON_EXTRACT(cpm.order_data, '$[0].order_id'))"), '=', 'moe.order_id')
            ->leftJoin('mr_season as ms', 'moe.mr_season_se_id', '=', 'ms.se_id')
            ->whereIn('bs.id', $ids)
            ->get();
        
        // dd($bundles);

        if ($bundles->isEmpty()) {
            abort(404, 'No statements found');
        }

        $finalBundles = [];
        foreach ($bundles as $bundle) {
            $units = collect(unit_by_id())->firstWhere('hr_unit_id', $bundle->unit_id);
            $buyers = collect(buyer_by_id())->pluck('b_shortname', 'b_id');

            $bundle->code = 'ST-' . $bundle->id;
            $bundle->unit_name = $units['hr_unit_short_name'] ?? null;

            if (!empty($units['hr_unit_logo'])) {
                $logoPath = public_path($units['hr_unit_logo']);
                if (file_exists($logoPath)) {
                    $logoMime = mime_content_type($logoPath);
                    $logoData = base64_encode(file_get_contents($logoPath));
                    $bundle->unit_logo = "data:$logoMime;base64,$logoData";
                } else {
                    $bundle->unit_logo = null;
                }
            } else {
                $bundle->unit_logo = null;
            }

            $bundle->buyer_name = $buyers[$bundle->b_id] ?? null;
            $bundle->order_no = null;
            $bundle->clr_name = null;
            $bundle->garment_qty = 0;

            if (!empty($bundle->order_data)) {
                $ordData = json_decode($bundle->order_data, true);
                if (json_last_error() === JSON_ERROR_NONE) {
                    $ordColumn = array_column($ordData, 'order_code');
                    $bundle->order_no = implode(',', $ordColumn);

                    $sltColumn = array_filter(array_column($ordData, 'stl_no'));
                    if (count($sltColumn) > 0) {
                        $bundle->stl_no = implode(',', $sltColumn);
                    }

                    $bundle->garment_qty = array_sum(array_column($ordData, 'order_qty'));
                }
            }

            if (!empty($bundle->clr_data)) {
                $clrData = json_decode($bundle->clr_data, true);
                if (json_last_error() === JSON_ERROR_NONE) {
                    $clrCode = [];
                    foreach ($clrData as $clr) {
                        $clrCode[] = $clr['clr_name'] . '-' . $clr['clr_addt_name'];
                    }
                    $bundle->clr_name = implode(',', $clrCode);
                }
            }

            unset($bundle->order_data, $bundle->clr_data);

            $stData = DB::table('mbm_production.bundle_statement_details as bsd')
                ->select(
                    'bcs.size_no',
                    'bsd.po_qty', 'po.ref_po_no', 'po.po_no as actual_po_no', 'po.po_id',
                    DB::raw("CASE WHEN po.po_type = 'regular' THEN po.po_no ELSE CONCAT(po.po_no,' (PPK)') END AS po_no"),
                    DB::raw("CASE 
                                WHEN po.ref_po_no != '' 
                                    THEN CASE 
                                        WHEN po.po_type = 'ppk' THEN CONCAT(po.ref_po_no, ' (PPK)') 
                                        ELSE po.ref_po_no 
                                    END 
                                ELSE po.po_no 
                            END AS ref_po_no"),
                    DB::raw("DATE_SUB(po.po_ex_fty, INTERVAL 7 DAY) AS delivery_dt"),
                    'c.cnt_name AS country'
                )
                ->leftJoin('mbm_production.bundle_cut_size as bcs', 'bsd.bc_size_id', '=', 'bcs.id')
                ->leftJoin('mr_purchase_order as po', 'bsd.po_id', '=', 'po.po_id')
                ->leftJoin('mr_country as c', 'po.po_delivery_country', '=', 'c.cnt_id')
                ->where('bsd.bs_id', $bundle->id)
                ->get();

            $sizes = $stData->groupBy('size_no')->map(function ($group, $size_no) {
                return [
                    'size_no' => $size_no,
                    'size_qty' => $group->sum('po_qty'),
                ];
            });

            $po_data = $stData->groupBy('po_id')->map(function ($group) {
                $first = $group->first();
                return (object) [
                    'split_po_no' => ($first->ref_po_no != $first->po_no) ? $first->actual_po_no : null,
                    'po_no' => $first->ref_po_no ?: $first->po_no,
                    'delivery_dt' => $first->delivery_dt,
                    'country' => $first->country,
                    'size' => $group->groupBy('size_no')->map(fn($items) => $items->sum('po_qty')),
                    'total_qty' => $group->sum('po_qty')
                ];
            })->values();

            $finalBundles[] = [
                'bundle' => $bundle,
                'sizes' => $sizes,
                'po_data' => $po_data,
            ];
        }

        $pdf = Pdf::loadView('production_tracking.report.bundle-cut-multi-statement-pdf', compact('finalBundles'))
            ->setPaper('A4', 'portrait');

        return $pdf->download('cutting-multiple-statements.pdf');
    } catch (\Exception $e) {
        return response()->json([
            'type' => 'error',
            'message' => $e->getMessage(),
        ]);
    }
    }

    public function getPoSizeRecords($id)
    {
        $data['type'] = 'error';
        try {
            $getPoInfo = DB::table('mbm_production.bundle_po_history')
                ->select('po_info')
                ->where('bundle_id', $id)
                ->pluck('po_info')
                ->first() ?? null;

            $sizeNos = [];
            if ($getPoInfo != null) {
                $getPoInfo = json_decode($getPoInfo);
                $getHeading = collect($getPoInfo)->first();
                $sizesHeading = $getHeading->sizes ?? [];

                // Get size_no
                $sizeNos = collect($sizesHeading)->pluck('actual_size', 'size_index')->all();
            }

            // bundle info
            $getBundle = DB::table('mbm_production.bundle_cut_size_shade as csz')
                ->select('csz.id', 'csz.bundle_category', 'csz.po_info', 'csz.po_id', 'csz.bc_size_id', 's.qty', 'm.cpm_id', 'm.id as bcm_id', 'cpms.cp_marker_id', 'cpms.id as cpms_id', 'bcs.size_no', 
                    DB::raw("NULLIF(NULLIF(m.os_order_id, 0), '') as os_order_id"),
                    // DB::raw("CASE WHEN po.po_type = 'regular' THEN po.po_no ELSE CONCAT(po.po_no,' (PPK)') END AS po_no"),
                    // DB::raw("CASE 
                    //             WHEN po.ref_po_no != '' 
                    //                 THEN CASE 
                    //                     WHEN po.po_type = 'ppk' THEN CONCAT(po.ref_po_no, ' (PPK)') 
                    //                     ELSE po.ref_po_no 
                    //                 END 
                    //             ELSE po.po_no 
                    //          END AS ref_po_no"),
                    // DB::raw("DATE_SUB(po.po_ex_fty, INTERVAL 7 DAY) AS delivery_dt"),
                    // 'c.cnt_name AS country'
                )
                ->join('mbm_production.bundle_cut_master AS m', 'm.id', 'csz.bcm_id')
                ->join('mbm_production.bundle_cut_shade AS s', 's.id', 'csz.bc_shade_id')
                ->leftJoin('mbm_production.bundle_cut_size AS bcs', 'csz.bc_size_id', 'bcs.id')
                ->leftJoin('mbm_production.cut_plan_marker_statement as cpms', 'm.st_marker_id', 'cpms.id')
                // ->leftJoin('mr_purchase_order as po', 'csz.po_id', '=', 'po.po_id')
                // ->leftJoin('mr_country as c', 'po.po_delivery_country', '=', 'c.cnt_id')
                ->where('m.id', $id)
                ->get();
            $poData = [];

            foreach ($getBundle as $bundle) {
                if ($bundle->bundle_category == 1) {
                    $poData[] = [
                        'size_no' => $bundle->size_no,
                        'po_id' => $bundle->po_id,
                        'po_qty' => $bundle->qty
                    ];
                } else {
                    $decoded = json_decode($bundle->po_info);
                    foreach ($decoded as $po) {
                        $poData[] = [
                            // 'ref_po_no' => $bundle->ref_po_no,
                            // 'delivery_dt' => $bundle->delivery_dt,
                            // 'po_no' => $bundle->po_no,
                            // 'country' => $bundle->country,
                            'size_no' => $bundle->size_no,
                            'po_id' => $po->po_id,
                            'po_qty' => $po->qty
                        ];
                    }
                }
            }
            $getPoIds = collect($poData)->pluck('po_id')->unique()->values();
            $getPoRecords = DB::table('mr_purchase_order as po')
                ->select(
                    'po.po_id', 'po.po_no as actual_po_no',
                    DB::raw("CASE WHEN po.po_type = 'regular' THEN po.po_no ELSE CONCAT(po.po_no,' (PPK)') END AS po_no"),
                    DB::raw("CASE 
                                WHEN po.ref_po_no != '' 
                                    THEN CASE 
                                        WHEN po.po_type = 'ppk' THEN CONCAT(po.ref_po_no, ' (PPK)') 
                                        ELSE po.ref_po_no 
                                    END 
                                ELSE po.po_no 
                             END AS ref_po_no"),
                    DB::raw("DATE_SUB(po.po_ex_fty, INTERVAL 7 DAY) AS delivery_dt"),
                    'c.cnt_name AS country'
                )
                ->leftJoin('mr_country as c', 'po.po_delivery_country', '=', 'c.cnt_id')
                ->whereIn('po.po_id', $getPoIds)
                ->get()
                ->keyBy('po_id');

            $bundle_sizes = collect($poData)->groupBy('size_no', true)
                ->map(function($q, $sk){
                    return [
                        'size_no' => $sk,
                        'size_qty' => collect($q)->sum('po_qty'),
                    ];
                });

            $bundleInfo = collect($poData)->groupBy('po_id')->map(function ($group) use($getPoRecords) {
                $first = $group->first();
                $poRecord = $getPoRecords[$first['po_id']]??'';
                // dd($poRecord);
                $po = (object) [
                    'split_po_no' => ($poRecord->ref_po_no != $poRecord->po_no)?$poRecord->actual_po_no:null,
                    'po_no' => $poRecord->ref_po_no ?: $poRecord->po_no,
                    'delivery_dt' => $poRecord->delivery_dt,
                    'country' => $poRecord->country,
                    'size' => $group->groupBy('size_no')->map(fn($items) => $items->sum('po_qty')),
                    'total_qty' => $group->sum('po_qty')
                ];
                return $po;
            })->values();
            $getPoInfo = collect($getPoInfo)->map(function($q) {
                $q->sizes = collect($q->sizes)->keyBy('size_index');
                return $q;
            });
            
            $data['data'] = [
                'po_data' => $getPoInfo,
                'po_sizes' => $sizeNos,
                'bundle_info' => $bundleInfo,
                'bundle_sizes' => $bundle_sizes,
                'total_bundle_qty' => collect($bundleInfo)->sum('total_qty')??0
            ];
            $data['type'] = 'success';
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }
}
