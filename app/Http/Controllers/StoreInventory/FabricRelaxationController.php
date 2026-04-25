<?php

namespace App\Http\Controllers\StoreInventory;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Support\Collection;
use App\Packages\QueryExtra\QueryExtra;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;
use App\Models\ProductionTracking\CutPlanMaster;
use DB;

class FabricRelaxationController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        // return view('store_inventory.requisition.relaxation_list');
        return view('store_inventory.index');
    }

    public function list(Request $request)
    {
        // dd($request->all());
        $buyer = buyer_by_id();
        $units = unit_by_id();
        $query = DB::table('mbm_store_inventory.requisition_relaxation as r')
            ->leftJoin('mr_order_entry as o','r.order_id','o.order_id')
            ->leftJoin('mr_buyer as b','r.buyer_id','b.b_id')
            ->select('r.*','o.order_code')
            ->whereIn('r.unit_id', auth()->user()->unit_permissions())
            ->when($request->filled('range'), function ($q) use ($request) {
                $range = json_decode($request->range, true);
                if ($range && isset($range['from']) && isset($range['to']) && !empty($range['from']) && !empty($range['to'])) {
                    $q->whereBetween('r.requisition_date', [$range['from'], $range['to']]);
                }
            })
            ->when($request->filled('search'), function ($q) use ($request) {
                $q->where(function ($o) use ($request) {
                    $o->where('r.requisition_no', 'like', "%{$request->search}%");
                });
            })
            ->when($request->filled('filter'), function ($q) use ($request) {
                $filter = json_decode($request->filter, true);
                // $getUser = DB::table('users')->pluck('name', 'id');
                if ($filter) {
                    foreach ($filter as $name => $value) {
                        $value = trim($value);
                        if (!empty($value)) {
                            switch ($name) {
                                case 'requisition_no':
                                    $q->where('r.requisition_no','like', "%{$value}%");
                                    break;    
                                case 'order_code':
                                    $q->where('o.order_code','like', "%{$value}%");
                                    break;    
                                case 'buyer_name':
                                    $q->where('b.b_name','like', "%{$value}%")->orWhere('b.b_shortname','like', "%{$value}%");
                                    break;    
                                default:
                                    $q->where($name, 'like', "%{$value}%");
                                    break;
                            }
                        }
                    }
                }
            })
            ->orderBy('r.id', 'desc');
        // dd($query->get());
        $itemCat = item_category_by_id();
        $user = DB::table('users')->pluck('name', 'id');
        $perPage = $request->input('per_page', 20);
        $results = $perPage === 'All' ? $query->get() : $query->paginate($perPage);
        $results->getCollection()->transform(function ($q) use($buyer, $itemCat, $user, $units){
            $q->requisition_by = $user[$q->created_by]??null;
            $q->issue_by = $user[$q->updated_by]??null;
            $q->buyer_name = $buyer[$q->buyer_id]->b_shortname??'';
            $q->unit_name = $units[$q->unit_id]['hr_unit_short_name']??'';
            $q->item_category = $itemCat[$q->item_type]->mcat_name??'';
            return $q;
        });
        return new QueryBuilderBaseDataTableCollection($results);
    }

    public function orderWiseColorList(int $unit_id,int $order_id)
    {
       $order_id_colors = DB::table('mbm_store_inventory.fabric_color_rolls')
            ->where('order_id', $order_id)
            ->where('unit_id', $unit_id)
            ->pluck('aw_clr_id')
            ->toArray();

        $gi_order_id_colors = DB::table('mbm_store_inventory.fabric_color_rolls')
            ->where('unit_id', $unit_id)
            ->where('gi_order_id', $order_id)
            ->whereNull('order_id')
            ->pluck('gi_clr_id')
            ->toArray();

        $clr_ids = array_unique(array_merge($order_id_colors,$gi_order_id_colors));

        $data['colors'] = count($clr_ids) > 0
            ? DB::table('mr_material_color')
                ->whereIn('clr_id', $clr_ids)
                ->selectRaw("
                    clr_id,
                    CASE
                        WHEN clr_addt_name IS NOT NULL AND clr_addt_name != ''
                            THEN CONCAT(clr_name, ' (', clr_addt_name, ')')
                        ELSE clr_name
                    END as clr_name
                ")
                ->get()
            : [];

        $data['consumption'] = DB::table('cm_pi_details as cpd')
        ->leftJoin('cm_pi_master as pi','cpd.pi_id','pi.id')
        ->leftJoin('cm_pi_size_details as sd','cpd.id','sd.cm_pi_details_id')
        ->join('mr_cat_item as i', 'cpd.mr_cat_item_id', '=', 'i.id')
        ->where('cpd.order_id', $order_id)
        ->where('i.ref_item', 'fabric')
        ->selectRaw("ROUND(AVG(COALESCE(sd.pi_unit_consumption, cpd.consumption)),2) as avg_consumption")
        ->value('avg_consumption');

        return response()->json($data);
    }

    public function cutPlanList(Request $request)
    {
        $data['cut_plan'] = CutPlanMaster::where('unit_id',$request->unit_id)->where('id','LIKE',"%{$request->search_text}%")->select('id','order_data','consumption')->get();
        $order_ids = $data['cut_plan']->flatMap(function ($item) {
            return $item->order_data;
        })->pluck('order_id')->toArray();
        $data['consumption'] = DB::table('cm_pi_details as cpd')
        ->leftJoin('cm_pi_master as pi','cpd.pi_id','pi.id')
        ->leftJoin('cm_pi_size_details as sd','cpd.id','sd.cm_pi_details_id')
        ->join('mr_cat_item as i', 'cpd.mr_cat_item_id', '=', 'i.id')
        ->whereIn('cpd.order_id', $order_ids)
        ->where('i.ref_item', 'fabric')
        ->selectRaw("cpd.order_id,ROUND(AVG(COALESCE(sd.pi_unit_consumption, cpd.consumption)),2) as avg_consumption")
        ->groupBy('cpd.order_id')
        ->pluck('avg_consumption','order_id')
        ->toArray();
        $ids = $data['cut_plan']->pluck('id')->toArray();
        $data['order_colors'] = DB::table('mbm_production.cut_plan_po_size as s')
        ->join('mr_order_entry as o','s.order_id','o.order_id')
        ->join('mr_material_color as c','s.clr_id','c.clr_id')
        ->whereIn('s.cpm_id',$ids)
        ->selectRaw("s.cpm_id,s.order_id,s.clr_id,o.order_code,SUM(s.size_qty) as clr_qty,CASE
                        WHEN c.clr_addt_name IS NOT NULL AND c.clr_addt_name != ''
                            THEN CONCAT(c.clr_name, ' (', c.clr_addt_name, ')')
                        ELSE c.clr_name
                    END as clr_name,CONCAT_WS('_',s.order_id,s.cpm_id) as group_key")
        ->groupBy('s.cpm_id','s.order_id','s.clr_id')
        ->get()
        ->groupBy('group_key')
        ->map(function($q){
            $order_info = ($q)->first();
            return (Object)[
                'cpm_id' => $order_info->cpm_id,
                'order_id' => $order_info->order_id,
                'colors' => $q->map(function($c){
                    return (Object)[
                        'clr_id' => $c->clr_id,
                        'clr_name' => $c->clr_name,
                        'clr_qty' => $c->clr_qty,
                    ];

                })
            ];
        })->values();
        return response()->json($data);
    }

    public function relaxationRollList(Request $request)
    {
        $unit_id = $request->unit_id;
        $order_id = $request->order_id;
        $clr_id = $request->clr_id ?? [];

        $order_id_wise_rolls = DB::table('mbm_store_inventory.fabric_color_rolls as fcr')
            ->join('mr_order_entry as o','fcr.order_id','o.order_id')
            ->leftJoin('mr_article as a','fcr.art_id','a.id')
            ->where('fcr.unit_id', $unit_id)
            ->where('fcr.order_id', $order_id)
            ->when(count($clr_id) > 0,fn($q) => $q->whereIn('aw_clr_id',$clr_id))
            ->selectRaw("fcr.id,fcr.roll_no,fcr.sup_roll_no,fcr.inv_yds,fcr.inv_mtr,fcr.inv_width,fcr.act_width,fcr.shrinkage_group,fcr.shade,a.art_name,
            fcr.order_id,o.order_code as order_no,fcr.aw_clr_id,fcr.gi_id,o.mr_buyer_b_id as b_id,
            (CASE
                WHEN aw_clr_addt_name IS NOT NULL AND aw_clr_addt_name != ''
                    THEN CONCAT(aw_clr_name, ' (', aw_clr_addt_name, ')')
                ELSE aw_clr_name
            END) as aw_clr_name,fcr.relaxation_status
            ")
            ->get();

        $gi_order_id_wise_rolls = DB::table('mbm_store_inventory.fabric_color_rolls as fcr')
            ->join('mr_order_entry as o','fcr.gi_order_id','o.order_id')
            ->join('mr_material_color as c','fcr.gi_clr_id','c.clr_id')
            ->leftJoin('mr_article as a','fcr.art_id','a.id')
            ->where('fcr.unit_id', $unit_id)
            ->where('fcr.gi_order_id', $order_id)
            ->whereNull('fcr.order_id')
            ->when(count($clr_id) > 0,fn($q) => $q->whereIn('gi_clr_id',$clr_id))
             ->selectRaw("fcr.id,fcr.roll_no,fcr.sup_roll_no,fcr.inv_yds,fcr.inv_mtr,fcr.inv_width,fcr.act_width,fcr.shrinkage_group,fcr.shade,a.art_name,
            fcr.order_id,o.order_code as order_no,fcr.gi_clr_id as aw_clr_id,fcr.gi_id,o.mr_buyer_b_id as b_id,
            (CASE
                WHEN c.clr_addt_name IS NOT NULL AND c.clr_addt_name != ''
                    THEN CONCAT(c.clr_name, ' (', c.clr_addt_name, ')')
                ELSE c.clr_name
            END) as aw_clr_name,fcr.relaxation_status
            ")
            ->get();

        $rolls = collect($order_id_wise_rolls)
        ->merge(collect($gi_order_id_wise_rolls))
        ->unique('id')
        ->map(function($q){
            $q->order_filter = $q->order_no ?? '(Blank)';
            $q->shade_filter = $q->shade ?? '(Blank)';
            $q->shrinkage_filter = $q->shrinkage_group ?? '(Blank)';
            $q->color_filter = $q->aw_clr_name ?? '(Blank)';
            $q->width_filter = $q->act_width ?? '(Blank)';
            $q->art_name_filter = $q->art_name ?? '(Blank)';
            $q->relaxation = '';
            if ($q->relaxation_status == 1) {
                $q->relaxation = 'Requested for relaxation';
            } elseif ($q->relaxation_status == 2) {
                $q->relaxation = 'Issued for relaxation';
            }
            $q->checked = false;
            return $q;
        })
        ->sortBy('relaxation_status')
        ->values();
        $result['rolls'] = $rolls;
        $result['rollList'] = collect($rolls)->pluck('roll_no')->unique()->values()->toArray();
        $result['articleList'] = collect($rolls)->pluck('art_name_filter')->unique()->values()->toArray();
        $result['shadeList'] = collect($rolls)->sortBy('shade_filter')->pluck('shade_filter')->unique()->values()->toArray() ?? [];
        $result['shrinkageList'] = collect($rolls)->sortBy('shrinkage_filter')->pluck('shrinkage_filter')->unique()->values()->toArray() ?? [];
        $result['orderList'] = collect($rolls)->pluck('order_filter')->unique()->values()->toArray();
        $result['widthList'] = collect($rolls)->sortBy('width_filter')->pluck('width_filter')->unique()->values()->toArray();
        $result['colorList'] = collect($rolls)->sortBy('aw_clr_name')->pluck('aw_clr_name')->unique()->values()->toArray();
        return response()->json($result);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {

        $data['type'] = 'error';
        $input = $request->all();
        DB::beginTransaction();
        try {
            // $requestRolls = collect($request->rolls)->whereIn('roll_no', $request->selected_roll_ids)->whereNotIn('relaxation_status', [1,2]);
            
            // $getRolls = collect($requestRolls)->pluck('roll_no')->unique()->values();
            // if(count($getRolls) == 0){
            //     $data['message'] = 'No roll select!';
            //     return response()->json($data);
            // }
            // $giIds = collect($requestRolls)->pluck('gi_id')->unique()->values();
            // $b_id = collect($requestRolls)->pluck('b_id')->first();
            // $challans = DB::table('mbm_store_inventory.gate_in')->whereIn('id', $giIds)->selectRaw("id as gi_id,challan_no,inv_no,package,mr_supplier_id")->get()->toArray();
            $b_id = DB::table('mr_order_entry')->where('order_id',$request->order_id)->value('mr_buyer_b_id');
            $colors = DB::table('mr_material_color')->whereIn('clr_id',$request->clr_id)->select('clr_id','clr_name','clr_addt_name')->get()->toArray();
           
            $requisition = [
                'requisition_no' => 'Rx'.date('ymdhis').rand(0,1),
                'requisition_date' => $input['requisition_date'],
                'unit_id' => $input['unit_id'],
                'order_id' => $input['order_id'],
                'order_qty' => $input['order_qty'],
                'cutting_qty' => $input['cutting_qty'],
                'consumption' => $input['consumption'],
                'required_qty' => $input['required_qty'],
                'requisition_qty' => $input['required_qty'],
                'cpm_id' => $input['cpm_id'],
                'type' => $input['type'],
                'color_data' => json_encode($colors),
                'buyer_id' => $b_id,
                'status' => 0,
                'created_by' => auth()->user()->id,
            ];
            // dd($requisition);
            $id = DB::table('mbm_store_inventory.requisition_relaxation')->insertGetId($requisition);
            // $requisitionRolls = [];
            // $updateFab = [];
            // foreach ($requestRolls as $key => $roll) {
            //     $requisitionRolls[] = [
            //         'req_relax_id' => $id,
            //         'roll_no' => $roll['roll_no'],
            //         'aw_clr_id' => $roll['aw_clr_id'],
            //         'qty' => $roll['inv_yds'],
            //         'status' => 1
            //     ];
            //     // update fabric
            //     $updateFab[] = [
            //         'data' => ['relaxation_status' => 1],
            //         'keyval' => $roll['id'],
            //     ];
            // }

            // // update inspection fabric
            // $chunkedFab = array_chunk($updateFab, 50);
            // foreach ($chunkedFab as $key => $update) {
            //     if(count($update) > 0){
            //         (new QueryExtra)
            //         ->table('mbm_store_inventory.fabric_color_rolls')
            //         ->whereKey('id')
            //         ->bulkup($update);
            //     }
            // }

            // // create relaxation roll
            // if(count($requisitionRolls) > 0){
            //     $chunk = collect($requisitionRolls)->chunk(50);
            //     foreach ($chunk as $key => $n) {
            //         DB::table('mbm_store_inventory.relaxation_roll')->insertOrIgnore(collect($n)->toArray());
            //     }
            // }
            
            DB::commit();
            $data['type'] = 'success';
            $data['message'] = 'Successfully requisition create!';
            $data["url"] = url("store_inventory/requisition/relaxation/$id?category=requisition");
        } catch (\Exception $e) {
            DB::rollback();
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request, $id)
    {
        if($request->category == 'issue'){
            $relaxation = DB::table('mbm_store_inventory.issue_relaxation as ir')
                ->join('mbm_store_inventory.requisition_relaxation as r', 'ir.requisition_id', 'r.id')
                ->leftJoin('mr_order_entry as o','r.order_id','o.order_id')
                ->leftJoin('hr_floor as f','ir.floor_id','f.hr_floor_id')
                ->leftJoin('hr_as_basic_info as h','ir.employee_id','h.as_id')
                ->select('ir.id', 'ir.issue_no', 'ir.issue_date', 'ir.created_by as issue_created', 'ir.requisition_id', 'ir.issue_qty', 
                'ir.created_at', 'ir.remarks', 'r.requisition_no', 'r.requisition_date', 'r.buyer_id', 'r.created_by as requisition_created',
                 'r.requisition_qty', 'r.unit_id', 'r.item_type', 'r.challans','o.order_code','o.order_id',
                'r.cutting_qty','r.consumption','r.required_qty','r.cpm_id','r.type','r.order_qty','r.color_data','f.hr_floor_name','h.as_name as employee_name')
                ->where('ir.id', $id)
                ->first();
            
            $relaxation->challans = json_decode($relaxation->challans);
            
            
        }else{
            $relaxation = DB::table('mbm_store_inventory.requisition_relaxation as rr')
                ->leftJoin('mr_order_entry as o','rr.order_id','o.order_id')
                ->select('rr.id', 'rr.requisition_no', 'rr.requisition_date', 'rr.remarks', 'rr.requisition_qty', 'rr.challans', 
                'rr.created_at', 'rr.issue_qty', 'rr.buyer_id', 'rr.unit_id', 'rr.item_type','o.order_code','o.order_id',
                'rr.cutting_qty','rr.consumption','rr.required_qty','rr.cpm_id','rr.type','rr.order_qty','rr.color_data')
                ->where('rr.id', $id)
                ->first();
        }
        $relaxation->category = $request->category??'issue';
        $rollQuery = DB::table('mbm_store_inventory.relaxation_roll as rr')
                ->join('mbm_store_inventory.fabric_color_rolls as fcr', 'rr.roll_no', 'fcr.roll_no')
                ->join('mbm_store_inventory.gate_in as gi', 'fcr.gi_id', 'gi.id')
                ->leftJoin('mbm_store_inventory.st_warehouse as w','fcr.warehouse_id','w.id')
                ->leftJoin('mbm_store_inventory.st_bin as bin','fcr.bin_id','bin.id')
                ->leftJoin('mbm_store_inventory.st_warehouse as w2','bin.warehouse_id','w2.id')
                ->select('rr.id', 'rr.roll_no', 'rr.status', 'rr.qty', 'fcr.sup_roll_no', 'fcr.inv_width','gi.challan_no','gi.package',
                    DB::raw('COALESCE(fcr.aw_clr_id,fcr.gi_clr_id) as clr_id'),'bin.name as bin_name',DB::raw("COALESCE(w2.name,w.name) as warehouse_name")
                );
        if($request->category == 'issue'){
            $rollQuery->where('rr.issue_relax_id', $id);
        }else{
            $rollQuery->where('rr.req_relax_id', $id);
        }
        $rollData = $rollQuery->get();

        $getColor = DB::table('mr_material_color')
            ->whereIn('clr_id', $rollQuery->pluck('clr_id')->unique()->filter()->toArray())
            ->selectRaw("
                clr_id,
                CASE
                    WHEN clr_addt_name IS NOT NULL AND clr_addt_name != ''
                        THEN CONCAT(clr_name, ' (', clr_addt_name, ')')
                    ELSE clr_name
                END as clr_name
            ")
            ->get()
            ->pluck('clr_name','clr_id')
            ->toArray();
        $rollData = collect($rollData)->map(function($q)use($getColor){
            $q->clr_name = $getColor[$q->clr_id] ?? null;
            return $q;
        });
        $relaxation->rolls = $rollData;
        $unit = unit_by_id();
        $relaxation->unit_name = $unit[$relaxation->unit_id]['hr_unit_name']??'';
        $relaxation->unit_logo = $unit[$relaxation->unit_id]['hr_unit_logo']??'';
        $relaxation->unit_address = $unit[$relaxation->unit_id]['hr_unit_address']??'';
        $relaxation->unit_telephone = $unit[$relaxation->unit_id]['hr_unit_telephone']??'';
        $relaxation->buyer_name = buyer_by_id()[$relaxation->buyer_id]->b_shortname??'';
        // dd($relaxation);
        return view('store_inventory.requisition.relaxation_show', compact('relaxation'));
    }

    public function edit($id)
    {
        $data['type'] = 'error';
        try {
            $relaxation = DB::table('mbm_store_inventory.requisition_relaxation as rr')
                ->leftJoin('mr_order_entry as o','rr.order_id','o.order_id')
                ->select('rr.id','rr.unit_id', 'rr.requisition_no', 'rr.requisition_date', 'rr.requisition_qty', 'rr.challans',
                 'rr.created_at', 'rr.issue_qty','rr.cutting_qty','rr.consumption','rr.required_qty','o.order_id','o.order_code',
                 'rr.cpm_id','rr.type','rr.order_qty','rr.color_data')
                ->where('rr.id', $id)
                ->first();
            
            $unit_id = $relaxation->unit_id;
            $order_id = $relaxation->order_id;

            $order_id_wise_rolls = DB::table('mbm_store_inventory.fabric_color_rolls as fcr')
            ->join('mbm_store_inventory.gate_in as gi','fcr.gi_id','gi.id')
                ->join('mr_order_entry as o','fcr.order_id','o.order_id')
                ->leftJoin('mr_article as a','fcr.art_id','a.id')
                ->leftJoin('mbm_store_inventory.st_warehouse as w','fcr.warehouse_id','w.id')
                ->leftJoin('mbm_store_inventory.st_bin as bin','fcr.bin_id','bin.id')
                ->leftJoin('mbm_store_inventory.st_warehouse as w2','bin.warehouse_id','w2.id')
                ->where('fcr.unit_id', $unit_id)
                ->where('fcr.order_id', $order_id)
                ->selectRaw("fcr.id,fcr.roll_no,fcr.sup_roll_no,fcr.inv_yds,fcr.inv_mtr,fcr.inv_width,fcr.act_width,fcr.shrinkage_group,fcr.shade,a.art_name,
                fcr.order_id,o.order_code as order_no,fcr.aw_clr_id,fcr.gi_id,o.mr_buyer_b_id as b_id,gi.challan_no,
                (CASE
                    WHEN aw_clr_addt_name IS NOT NULL AND aw_clr_addt_name != ''
                        THEN CONCAT(aw_clr_name, ' (', aw_clr_addt_name, ')')
                    ELSE aw_clr_name
                END) as aw_clr_name,fcr.relaxation_status,bin.name as bin_name,COALESCE(w2.name,w.name) as warehouse_name
                ")
                ->get();

            $gi_order_id_wise_rolls = DB::table('mbm_store_inventory.fabric_color_rolls as fcr')
                ->join('mbm_store_inventory.gate_in as gi','fcr.gi_id','gi.id')
                ->join('mr_order_entry as o','fcr.gi_order_id','o.order_id')
                ->join('mr_material_color as c','fcr.gi_clr_id','c.clr_id')
                ->leftJoin('mr_article as a','fcr.art_id','a.id')
                ->leftJoin('mbm_store_inventory.st_warehouse as w','fcr.warehouse_id','w.id')
                ->leftJoin('mbm_store_inventory.st_bin as bin','fcr.bin_id','bin.id')
                ->leftJoin('mbm_store_inventory.st_warehouse as w2','bin.warehouse_id','w2.id')
                ->where('fcr.unit_id', $unit_id)
                ->where('fcr.gi_order_id', $order_id)
                ->whereNull('fcr.order_id')
                ->selectRaw("fcr.id,fcr.roll_no,fcr.sup_roll_no,fcr.inv_yds,fcr.inv_mtr,fcr.inv_width,fcr.act_width,fcr.shrinkage_group,fcr.shade,a.art_name,
                fcr.order_id,o.order_code as order_no,fcr.gi_clr_id as aw_clr_id,fcr.gi_id,o.mr_buyer_b_id as b_id,gi.challan_no,
                (CASE
                    WHEN c.clr_addt_name IS NOT NULL AND c.clr_addt_name != ''
                        THEN CONCAT(c.clr_name, ' (', c.clr_addt_name, ')')
                    ELSE c.clr_name
                END) as aw_clr_name,fcr.relaxation_status,bin.name as bin_name,COALESCE(w2.name,w.name) as warehouse_name
                ")
                ->get();

            $rolls = collect($order_id_wise_rolls)
            ->merge(collect($gi_order_id_wise_rolls))
            ->unique('id')
            ->map(function($q){
                $q->order_filter = $q->order_no ?? '(Blank)';
                $q->shade_filter = $q->shade ?? '(Blank)';
                $q->shrinkage_filter = $q->shrinkage_group ?? '(Blank)';
                $q->color_filter = $q->aw_clr_name ?? '(Blank)';
                $q->width_filter = $q->act_width ?? '(Blank)';
                $q->art_name_filter = $q->art_name ?? '(Blank)';
                $q->challan_no_filter = $q->challan_no ?? '(Blank)';
                $q->bin_filter = $q->bin_name ?? '(Blank)';
                $q->warehouse_filter = $q->warehouse_name ?? '(Blank)';
                $q->relaxation = '';
                if ($q->relaxation_status == 1) {
                    $q->relaxation = 'Requested for relaxation';
                } elseif ($q->relaxation_status == 2) {
                    $q->relaxation = 'Issued for relaxation';
                }
                $q->checked = false;
                return $q;
            })
            ->sortBy('relaxation_status')
            ->values();
            $data['relaxation'] = $relaxation;
            $data['rolls'] = $rolls;
            $data['rollList'] = collect($rolls)->pluck('roll_no')->unique()->values()->toArray();
            $data['challanList'] = collect($rolls)->pluck('challan_no_filter')->unique()->values()->toArray();
            $data['articleList'] = collect($rolls)->pluck('art_name_filter')->unique()->values()->toArray();
            $data['shadeList'] = collect($rolls)->sortBy('shade_filter')->pluck('shade_filter')->unique()->values()->toArray() ?? [];
            $data['shrinkageList'] = collect($rolls)->sortBy('shrinkage_filter')->pluck('shrinkage_filter')->unique()->values()->toArray() ?? [];
            $data['orderList'] = collect($rolls)->pluck('order_filter')->unique()->values()->toArray();
            $data['widthList'] = collect($rolls)->sortBy('width_filter')->pluck('width_filter')->unique()->values()->toArray();
            $data['colorList'] = collect($rolls)->sortBy('aw_clr_name')->pluck('aw_clr_name')->unique()->values()->toArray();
            $data['binList'] = collect($rolls)->pluck('bin_filter')->unique()->values()->toArray();
            $data['warehouseList'] = collect($rolls)->pluck('warehouse_filter')->unique()->values()->toArray();
            
            $data['type'] = 'success';

        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }

    public function issueIndex()
    {
        $data['current_date'] = date('Y-m-d');
        return view('store_inventory.issue.relaxation_list', compact("data"));
    }

    public function issueList(Request $request)
    {
        $buyer = buyer_by_id();
        $units = unit_by_id();
        $query = DB::table('mbm_store_inventory.issue_relaxation as ir')
            ->join('mbm_store_inventory.requisition_relaxation as r', 'ir.requisition_id', 'r.id')
            ->select('ir.id', 'ir.issue_no', 'ir.issue_date', 'ir.created_by as issue_created', 'ir.requisition_id', 'ir.issue_qty', 'r.requisition_no', 'r.requisition_date', 'r.buyer_id', 'r.created_by as requisition_created', 'r.requisition_qty', 'r.unit_id', 'r.item_type')
            ->whereIn('r.unit_id', auth()->user()->unit_permissions());
        // dd($query->get());
        $itemCat = item_category_by_id();
        $user = DB::table('users')->pluck('name', 'id');
        $perPage = $request->input('per_page', 20);
        $results = $perPage === 'All' ? $query->get() : $query->paginate($perPage);
        $results->getCollection()->transform(function ($q) use($buyer, $itemCat, $user, $units){
            $q->requisition_by = $user[$q->requisition_created]??null;
            $q->issue_by = $user[$q->issue_created]??null;
            $q->buyer_name = $buyer[$q->buyer_id]->b_shortname??'';
            $q->unit_name = $units[$q->unit_id]['hr_unit_short_name']??'';
            $q->item_category = $itemCat[$q->item_type]->mcat_name??'';
            return $q;
        });
        return new QueryBuilderBaseDataTableCollection($results);
    }

    public function issueStore(Request $request)
    {
        $data['type'] = 'error';
        $input = $request->fields;

        DB::beginTransaction();
        try {
            $requestRolls = collect($request->rolls)->whereIn('roll_no', $request->selected_roll_ids)->where('status', '!=', 2);
            $getRolls = collect($requestRolls)->pluck('roll_no')->unique()->values();
            if(count($getRolls) == 0){
                $data['message'] = 'No roll select!';
                return response()->json($data);
            }
            
            
            // issue create
            $issue = [
                'requisition_id' => $input['id'],
                'issue_no' => 'Ix'.date('ymdhis').rand(0,1),
                'issue_date' => $input['issue_date'] ?? date('Y-m-d'),
                'employee_id' => $input['employee_id'] ?? null,
                'floor_id' => $input['floor_id'] ?? null,
                'issue_qty' => $request->total_yds??0,
                'created_by' => auth()->user()->id,
            ];
            // dd($requisition);
            $id = DB::table('mbm_store_inventory.issue_relaxation')->insertGetId($issue);
            $updateFab = [];
            $updateRelax = [];
            foreach ($requestRolls as $key => $roll) {
                $updateRelax[] = [
                        'req_relax_id' => $input['id'],
                        'roll_no' => $roll['roll_no'],
                        'aw_clr_id' => $roll['aw_clr_id'],
                        'qty' => $roll['inv_yds'],
                        'issue_relax_id' => $id,
                        'status' => 2
                ];
                // update fabric
                $updateFab[] = [
                    'data' => ['relaxation_status' => 2],
                    'keyval' => $roll['id'],
                ];
            }
            
            // update inspection fabric
            $chunkedFab = array_chunk($updateFab, 50);
            foreach ($chunkedFab as $key => $update) {
                if(count($update) > 0){
                    (new QueryExtra)
                    ->table('mbm_store_inventory.fabric_color_rolls')
                    ->whereKey('id')
                    ->bulkup($update);
                }
            }


             if(count($updateRelax) > 0){
                $chunk = collect($updateRelax)->chunk(50);
                foreach ($chunk as $key => $n) {
                    DB::table('mbm_store_inventory.relaxation_roll')->insertOrIgnore(collect($n)->toArray());
                }
            }

            // update requisition
            $issueQty = collect(DB::table('mbm_store_inventory.issue_relaxation')
                ->select('issue_qty')
                ->where('requisition_id', $input['id'])
                ->get())
                ->sum('issue_qty')??0;
            if((float)$issueQty >= (float)$input['requisition_qty']){
                $status = 2;
            }else{
                $status = 1;
            }
            DB::table('mbm_store_inventory.requisition_relaxation')
                ->where('id', $input['id'])
                ->update([
                    'status' => $status,
                    'issue_qty' => round($issueQty, 2),
                ]);
            DB::commit();
            $data['type'] = 'success';
            $data['message'] = 'Successfully issue create!';
            $data["url"] = url("store_inventory/requisition/relaxation/$id?category=issue");
        } catch (\Exception $e) {
            DB::rollback();
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }
}
