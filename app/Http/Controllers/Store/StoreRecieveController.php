<?php

namespace App\Http\Controllers\Store;

use App\Models\Store\StoreReceive;
use App\Http\Controllers\Controller;
use App\Models\Store\Setup\Rack;
use App\Models\Store\Stocks;
use Illuminate\Http\Request;
use Validator, DB;
use Carbon\Carbon;

class StoreRecieveController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $unit = collect(unit_by_id())->values();
        $supplier = collect(store_supplier_by_id())->values();
        $recieve_data = StoreReceive::with(['unit', 'supplier'])->orderBy('id', 'desc')->get();
        return view('store.store_recieve.list',compact('recieve_data','unit','supplier'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $data['idate'] = date("Y-m-d");
        $data['selected_unit'] = (int)auth()->user()->employee->as_unit_id??'';
        $data['unit'] = collect(unit_authorization_by_id())->values();
        $data['uom'] = collect(uom_by_id())->values();
        $data['rack'] = collect(store_rack_by_id())->values();
        return view('store.store_recieve.create', compact('data'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $result['type'] = 'error';
        $validator = Validator::make($request->all(), [
            'challan_no' => 'required',
            'date' => 'required',
            'grn_no' => 'required',
            'invoice_no' => 'required'
        ]);

        if($validator->fails()){
            foreach ($validator->errors()->all() as $message){
                $result['message'][] = $message;
            }
            return $result;
        }
        $input = $request->all();
        // check item
        $totalItem = count($input['item_id']);
        if(count($input['item_id']) == 0){
            $result['message'][] = 'No Item Choose!';
            return $result;
        }

        DB::beginTransaction();
        try {
            // process receive item
            for ($i=0; $i < $totalItem; $i++) { 
                
            }

            // process receive master


            // select/update/create stock


            return $input;
            DB::commit();
            $result['value'] = '';
            return $result;
        } catch (\Exception $e) {
            DB::rollback();
            $result['message'][] = $e->getMessage();
            return $result;
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Store\StoreReceive  $StoreReceive
     * @return \Illuminate\Http\Response
     */
    public function show(StoreReceive $StoreReceive)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Store\StoreReceive  $StoreReceive
     * @return \Illuminate\Http\Response
     */
    public function edit(StoreReceive $StoreReceive)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Store\StoreReceive  $StoreReceive
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, StoreReceive $StoreReceive)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Store\StoreReceive  $StoreReceive
     * @return \Illuminate\Http\Response
     */
    public function destroy(StoreReceive $StoreReceive,$id)
    {   

        //stock will be also deleted
        $data['type'] = 'error';
        try {
            $store_receive = StoreReceive::findOrFail($id);
            $store_receive->delete();
            $data['type'] = 'success';
            $data['message']= 'Successfully Deleted';
            return response($data);
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
            return response($data);
        }
    }

    public function getSupplier(Request $request)
    {
        $input = $request->all();
        $data['type'] = 'error';
        try {
            $getSupplier = collect(store_supplier_by_id())->take(5);
            if($input['name'] != ''){
                $search = $input['name'];
                $getSupplier = collect(store_supplier_by_id())
                    ->filter(function($item) use ($search) {
                        return stripos($item['sup_name'],$search) !== false;
                    })->take(5);
            }

            $data['value'] = $getSupplier;
            $data['type'] = 'success';
            return $data;
        } catch (\Exception $e) {
            $data['value'] = $e->getMessage();
            return $data;
        }
    }

    public function getItem(Request $request)
    {
        $input = $request->all();
        $data['type'] = 'error';
        try {
            $getItem = collect(store_item_by_id())->take(5);
            if($input['name'] != ''){
                $search = $input['name'];
                $getItem = collect(store_item_by_id())
                    ->filter(function($item) use ($search) {
                        return stripos($item->item_name,$search) !== false;
                    })->take(5);
            }
            
            if(count($getItem) > 0){
                $itemIds = array_keys($getItem->toArray());
                $getStock = Stocks::getItemIdWiseStocksList($itemIds);
                $getItem = collect($getItem)->map(function($q) use ($getStock){
                    $p = (object)[];
                    $p->item_name = $q->item_name;
                    $p->rack_id = $getStock[$q->id]['rack_id']??'';
                    $p->uom_id = $getStock[$q->id]['uom_id']??'';
                    $p->stock_qty = $getStock[$q->id]['qty']??0;
                    $p->price = $getStock[$q->id]['price']??0;
                    return $p;
                });
            }
            
            $data['value'] = $getItem;
            $data['type'] = 'success';
            return $data;
        } catch (\Exception $e) {
            $data['value'] = $e->getMessage();
            return $data;
        }
    }
}
