<?php

namespace App\Http\Controllers\StoreInventory;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Support\Collection;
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
        $data["buyerList"] = DB::table("mr_buyer")
            ->select("b_id", "b_shortname")
            ->get();
        
        $data["unitList"] = DB::table("hr_unit")
            ->select("hr_unit_id", "hr_unit_short_name")
            ->whereIn('hr_unit_id', auth()->user()->unit_permissions())
            ->whereIn('hr_unit_id', [1,2,3,8])
            ->get();
        $unitIds = array_column($data["unitList"]->toArray(), 'hr_unit_id');
        
        $data['unit_id'] = '';
        $data['buyer_id'] = '';
        if(in_array(1, $unitIds)){
            $data['unit_id'] = '1';
            $data['buyer_id'] = '68';
        }elseif(in_array(2, $unitIds)){
            $data['unit_id'] = '2';
        }elseif(in_array(3, $unitIds)){
            $data['unit_id'] = '3';
        }elseif(in_array(8, $unitIds)){
            $data['unit_id'] = '8';
        }
        $data['current_date'] = date('Y-m-d');
        return view('store_inventory.requisition.relaxation_list', compact("data"));
    }

    public function list(Request $request)
    {
        $buyer = buyer_by_id();
        $query = DB::table('mbm_store_inventory.requisition_relaxation as r')
            ->select('r.*')
            ->whereIn('r.unit_id', auth()->user()->unit_permissions());
        
        $itemCat = item_category_by_id();
        $user = DB::table('users')->pluck('name', 'id');
        $perPage = $request->input('per_page', 20);
        $results = $perPage === 'All' ? $query->get() : $query->paginate($perPage);
        $results->getCollection()->transform(function ($q) use($buyer, $itemCat, $user){
            $q->buyer_name = $buyer[$q->buyer_id]->b_shortname??'';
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
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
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
}
