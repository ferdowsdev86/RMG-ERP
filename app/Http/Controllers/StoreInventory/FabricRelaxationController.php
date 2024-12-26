<?php

namespace App\Http\Controllers\StoreInventory;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Support\Collection;
use App\Packages\QueryExtra\QueryExtra;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;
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
        $buyer = buyer_by_id();
        $units = unit_by_id();
        $query = DB::table('mbm_store_inventory.requisition_relaxation as r')
            ->select('r.*')
            ->whereIn('r.unit_id', auth()->user()->unit_permissions())
            ->when($request->filled('range'), function ($q) use ($request) {
                $range = json_decode($request->range, true);
                if ($range && isset($range['from']) && isset($range['to']) && !empty($range['from']) && !empty($range['to'])) {
                    $q->whereBetween('r.requisition_date', [$range['from'], $range['to']]);
                }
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
                                    $q->where('r.requisition_no', $value);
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
        // dd($request->all());
        $data['type'] = 'error';
        $input = $request->fields;
        DB::beginTransaction();
        try {
            $requestRolls = collect($request->rolls)->whereIn('roll_no', $request->selected_roll_ids)->where('is_bin', 'No')->where('relaxation_status', '!=', 2);
            
            $getRolls = collect($requestRolls)->pluck('roll_no')->unique()->values();
            if(count($getRolls) == 0){
                $data['message'] = 'No roll select!';
                return response()->json($data);
            }
            $giIds = collect($requestRolls)->pluck('gate_in_id')->unique()->values();
            $b_id = collect($request->challans)->pluck('b_id')->first();
            $challans = collect($request->challans)->whereIn('gi_id', $giIds)->map(function($q){
                return (object)[
                    'gi_id' => $q['gi_id'],
                    'challan_no' => $q['challan_no'],
                    'inv_no' => $q['inv_no'],
                    'package' => $q['package'],
                    'mr_supplier_id' => $q['mr_supplier_id'],
                ];
            })->all();
            
            // requisition create
            $requisition = [
                'requisition_no' => 'Rx'.date('ymdhis').rand(0,1),
                'requisition_date' => $input['requisition_date'],
                'unit_id' => $input['unit_id'],
                'buyer_id' => $b_id,
                'requisition_qty' => $request->total_yds??0,
                'challans' => json_encode($challans),
                'status' => 0,
                'created_by' => auth()->user()->id,
            ];
            // dd($requisition);
            $id = DB::table('mbm_store_inventory.requisition_relaxation')->insertGetId($requisition);
            $requisitionRolls = [];
            $updateFab = [];
            foreach ($requestRolls as $key => $roll) {
                $requisitionRolls[] = [
                    'req_relax_id' => $id,
                    'roll_no' => $roll['roll_no'],
                    'qty' => $roll['act_yds'],
                    'status' => 1
                ];
                // update fabric
                $updateFab[] = [
                    'data' => ['relaxation_status' => 1],
                    'keyval' => $roll['fab_id'],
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

            // create relaxation roll
            if(count($requisitionRolls) > 0){
                $chunk = collect($requisitionRolls)->chunk(50);
                foreach ($chunk as $key => $n) {
                    DB::table('mbm_store_inventory.relaxation_roll')->insertOrIgnore(collect($n)->toArray());
                }
            }
            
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
                ->select('ir.id', 'ir.issue_no', 'ir.issue_date', 'ir.created_by as issue_created', 'ir.requisition_id', 'ir.issue_qty', 'ir.created_at', 'ir.remarks', 'r.requisition_no', 'r.requisition_date', 'r.buyer_id', 'r.created_by as requisition_created', 'r.requisition_qty', 'r.unit_id', 'r.item_type', 'r.challans')
                ->where('ir.id', $id)
                ->first();
        }else{
            $relaxation = DB::table('mbm_store_inventory.requisition_relaxation')
                ->select('id', 'requisition_no', 'requisition_date', 'remarks', 'requisition_qty', 'challans', 'created_at', 'issue_qty', 'buyer_id', 'unit_id', 'item_type')
                ->where('id', $id)
                ->first();
        }
        $relaxation->category = $request->category??'issue';
        $relaxation->challans = json_decode($relaxation->challans);
        
        $rollQuery = DB::table('mbm_store_inventory.relaxation_roll as rr')
            ->select('rr.id', 'rr.roll_no', 'rr.status', 'rr.qty', 'fcr.sup_roll_no', 'fcr.inv_width',
                'fcr.order_id', 'fcr.gi_order_id',
                'fcr.gi_clr_id', 'fcr.aw_clr_id',
                // DB::raw('COALESCE(fcr.gi_order_id, fcr.order_id) as order_id'),
                DB::raw('COALESCE(fcr.gi_clr_id, fcr.aw_clr_id) as clr_id')
            )
            ->join('mbm_store_inventory.fabric_color_rolls as fcr', 'rr.roll_no', 'fcr.roll_no');
        if($request->category == 'issue'){
            $rollQuery->where('rr.issue_relax_id', $id);
        }else{
            $rollQuery->where('rr.req_relax_id', $id);
        }
        $rollData = $rollQuery->get();
        // dd($rollData);
        $getOrdIds = collect($rollData)->pluck('order_id')->unique();
        $getOrdIds = collect(array_merge($getOrdIds->toArray(), collect($rollData)->pluck('gi_order_id')->unique()->toArray()));
        if(count($getOrdIds) > 0){
            $getOrder = DB::table('mr_order_entry')
                ->whereIn('order_id', $getOrdIds)
                ->pluck('order_code', 'order_id');
        }else{
            $getOrder = [];
        }
        $getColor = material_color_by_id();
        $rollData = collect($rollData)->map(function($q)use($getOrder, $getColor){
            $q->order_code = $getOrder[$q->order_id]??null;
            $q->gi_order_code = $getOrder[$q->gi_order_id]??null;
            $clrName = $getColor[$q->clr_id]->clr_name??null;
            $clrAddtName = '-'.$getColor[$q->clr_id]->clr_addt_name??null;
            $q->clr_name = $clrName.$clrAddtName;

            $giClrName = $getColor[$q->gi_clr_id]->clr_name??null;
            $giClrAddtName = '-'.$getColor[$q->gi_clr_id]->clr_addt_name??null;
            $q->gi_clr_name = $giClrName.$giClrAddtName;

            $awClrName = $getColor[$q->aw_clr_id]->clr_name??null;
            $awClrAddtName = '-'.$getColor[$q->aw_clr_id]->clr_addt_name??null;
            $q->aw_clr_name = $awClrName.$awClrAddtName;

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

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $data['type'] = 'error';
        try {
            $relaxation = DB::table('mbm_store_inventory.requisition_relaxation')
                ->select('id', 'requisition_no', 'requisition_date', 'requisition_qty', 'challans', 'created_at', 'issue_qty')
                ->where('id', $id)
                ->first();
            $relaxation->challans = json_decode($relaxation->challans);
            $rollData = DB::table('mbm_store_inventory.relaxation_roll as rr')
                ->select('rr.id', 'rr.roll_no', 'rr.status', 'rr.qty', 'fcr.sup_roll_no', 'fcr.inv_width', 'fcr.act_width', 'inv.id as inv_id', 'fcr.id as fab_id',
                    DB::raw('COALESCE(fcr.gi_order_id, fcr.order_id) as order_id'),
                    DB::raw('COALESCE(fcr.gi_clr_id, fcr.aw_clr_id) as clr_id')
                )
                ->leftJoin('mbm_store_inventory.fabric_color_rolls as fcr', 'rr.roll_no', 'fcr.roll_no')
                ->leftJoin('mbm_store_inventory.st_inventory as inv', 'fcr.roll_no', 'inv.roll')
                ->where('rr.req_relax_id', $id)
                ->get();
                
            $getOrdIds = collect($rollData)->pluck('order_id')->unique();
            if(count($getOrdIds) > 0){
                $getOrder = DB::table('mr_order_entry')
                    ->whereIn('order_id', $getOrdIds)
                    ->pluck('order_code', 'order_id');
            }else{
                $getOrder = [];
            }
            $getColor = material_color_by_id();
            $rollData = collect($rollData)->map(function($q)use($getOrder, $getColor){
                $q->order_code = $getOrder[$q->order_id]??null;
                $clrName = $getColor[$q->clr_id]->clr_name??null;
                $clrAddtName = '-'.$getColor[$q->clr_id]->clr_addt_name??null;
                $q->clr_name = $clrName.$clrAddtName;
                return $q;
            });
            $relaxation->rolls = $rollData;
            $data['type'] = 'success';
            $data['values'] = $relaxation;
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
        // dd($request->all());
        $data['type'] = 'error';
        $input = $request->fields;
        DB::beginTransaction();
        try {
            $requestRolls = collect($request->rolls)->whereIn('roll_no', $request->selected_roll_ids)->whereNull('inv_id')->where('status', '!=', 2);
            
            $getRolls = collect($requestRolls)->pluck('roll_no')->unique()->values();
            if(count($getRolls) == 0){
                $data['message'] = 'No roll select!';
                return response()->json($data);
            }
            
            
            // issue create
            $issue = [
                'requisition_id' => $input['requisition_id'],
                'issue_no' => 'Ix'.date('ymdhis').rand(0,1),
                'issue_date' => $input['requisition_date'],
                'issue_qty' => $request->total_yds??0,
                'created_by' => auth()->user()->id,
            ];
            // dd($requisition);
            $id = DB::table('mbm_store_inventory.issue_relaxation')->insertGetId($issue);
            $updateFab = [];
            $updateRelax = [];
            foreach ($requestRolls as $key => $roll) {
                $updateRelax[] = [
                    'data' => [
                        'issue_relax_id' => $id,
                        'status' => 2
                    ],
                    'keyval' => $roll['id']
                ];
                // update fabric
                $updateFab[] = [
                    'data' => ['relaxation_status' => 2],
                    'keyval' => $roll['fab_id'],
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

            // update relaxation roll
            $chunkedRelax = array_chunk($updateRelax, 50);
            foreach ($chunkedRelax as $key => $update) {
                if(count($update) > 0){
                    (new QueryExtra)
                    ->table('mbm_store_inventory.relaxation_roll')
                    ->whereKey('id')
                    ->bulkup($update);
                }
            }

            // update requisition
            $issueQty = collect(DB::table('mbm_store_inventory.issue_relaxation')
                ->select('issue_qty')
                ->where('requisition_id', $input['requisition_id'])
                ->get())
                ->sum('issue_qty')??0;
            if((float)$issueQty >= (float)$input['requisition_qty']){
                $status = 2;
            }else{
                $status = 1;
            }
            DB::table('mbm_store_inventory.requisition_relaxation')
                ->where('id', $input['requisition_id'])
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
