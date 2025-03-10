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
        ->join('mr_product_type as mpt','ms.prd_type_id','mpt.prd_type_id')
        ->join('mbm_production.bundle_cut_size_shade AS csz','sp.bcss_id','csz.id')
        ->join('mbm_production.bundle_cut_shade AS s', 's.id', 'csz.bc_shade_id')
        ->join('mbm_production.bundle_cut_size AS sz', 'sz.id', 'csz.bc_size_id')
        ->leftJoin('mr_purchase_order as mpo','csz.po_id','mpo.po_id')
        ->leftJoin('mr_material_color AS cl', 'mpo.clr_id', 'cl.clr_id')
        ->leftJoin('mr_country as c','mpo.po_delivery_country','c.cnt_id')
        ->select('sp.barcode','s.shade','s.shade_remarks','sz.size_no as size','csz.size_group','csz.bundle_no', 'csz.start_ply',
        DB::raw("CONCAT(sz.size_no,'_',csz.size_group) as group_code"),'sp.bcss_id',
        'csz.end_ply', 's.qty',DB::raw("DATE_FORMAT(s.delivery_dt,'%d-%b-%y') as delivery_dt"),'bcm.cut_no', 'bcm.stl_remarks','bcm.bundle_category',
        'bcm.po_remarks','bcm.body',"sp.part","mpt.prd_type_name as product","cl.clr_addt_name", DB::raw('CASE WHEN mpo.ref_po_no IS NOT NULL THEN SUBSTRING(mpo.ref_po_no, LENGTH(mpo.ref_po_no) - 2) ELSE SUBSTRING(mpo.po_no, LENGTH(mpo.po_no) - 2) END AS po_no'), DB::raw("SUBSTRING(mpo.ref_po_no, LENGTH(mpo.ref_po_no) - 4) as ref_po_no"),DB::raw("SUBSTRING(c.cnt_name, 1, 3) as cnt_name"), 'c.cnt_name as country', 'c.cnt_id')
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
            ->select('csz.id as ssid', 'm.id', 'm.code', 'm.cut_no', 'm.stl_id', 'ms.stl_no',
            'csz.po_id', 'm.body', 'm.start_no','m.bundle_category','csz.po_info',
             'm.bundle_start_no', 'm.stl_remarks', 'm.po_remarks', 'csz.bundle_no',
              'csz.size_group', 'csz.start_ply', 'csz.end_ply', 's.qty', 's.shade', 's.shade_remarks',
               'sz.size_no as size', 'm.num_of_item','mpo.po_no', 'mpo.ref_po_no', 'csgd.line_id', 'mpo.po_delivery_country')
            ->join('mbm_production.bundle_cut_master AS m', 'm.id', 'csz.bcm_id')
            ->join('mbm_production.bundle_cut_shade AS s', 's.id', 'csz.bc_shade_id')
            ->join('mbm_production.bundle_cut_size AS sz', 'sz.id', 'csz.bc_size_id')
            ->join('mr_style AS ms', 'ms.stl_id', 'm.stl_id')
            ->leftJoin('mr_purchase_order as mpo','csz.po_id','mpo.po_id')
            ->leftJoin('mbm_production.cut_plan_marker_statement as cpms', 'm.st_marker_id', 'cpms.id')
            ->leftJoin('mbm_production.cut_statement_generate_details as csgd', 'cpms.id', 'csgd.cpms_id')
            ->where('m.id', $id)
            ->get();
        // dd($records);
        $getCountry = country_by_id();
        $getLine = line_by_id();
        $records = collect($records)->map(function($q)use($getLine, $getCountry){
            $q->line_name = $getLine[$q->line_id]['hr_line_name']??'';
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
            return $q;
        });

        $data['id'] = $records->first()->id;
        $data['ssid'] = $records->first()->ssid;
        $data['num_of_item'] = $records->first()->num_of_item;
        $data['code'] = $records->first()->code;
        $data['cut_no'] = $records->first()->cut_no;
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
        $data['records'] = $records->groupby(['size', 'size_group']);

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
}
