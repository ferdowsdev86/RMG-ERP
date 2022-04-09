<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Models\Store\ReceiveDetails;
use App\Models\Store\Setup\Rack;
use App\Models\Store\Stocks;
use App\Models\Store\StoreReceive;
use App\Packages\QueryExtra\QueryExtra;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Validator, DB;

class StoreRecieveController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $recieve_data = StoreReceive::with(['unit', 'supplier'])->orderBy('id', 'desc')->get();
        return view('store.store_recieve.list',compact('recieve_data'));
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
            'invoice_date' => 'required',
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
        $totalItem = count($input['item_details']);
        if($input['item_details'][0]['item_id'] == ''){
            $result['message'][] = 'No Item Choose!';
            return $result;
        }

        DB::beginTransaction();
        try {
            // get stock data
            $getStock = Stocks::get()->keyBy('item_id');

            // create receive master
            $receiveId = StoreReceive::create($input)->id;

            // process item
            $receiveItem = [];
            $stockInsert = [];
            $stockUpdate = [];
            for ($i=0; $i < $totalItem; $i++) {
                $singleItem = $input['item_details'][$i];
                if($singleItem['item_id'] != ''){
                    $itemId = $singleItem['item_id'];
                    $itemData = [
                        'item_id' => $singleItem['item_id'],
                        'uom_id' => $singleItem['uom_id'],
                        'rack_id' => $singleItem['rack_id'],
                        'price' => $singleItem['price']
                    ];

                    // stock
                    $stockData = $itemData;
                    $stockData['total_qty'] = $singleItem['qty'] + $singleItem['stock_qty'];
                    if(isset($getStock[$itemId])){
                        $stockUpdate[] = [
                            'data' => $stockData,
                            'keyval' => $getStock[$itemId]->id
                        ];
                    }else{
                        $stockInsert[] = $stockData;
                    }

                    // receive details
                    $receiveData = $itemData;
                    $receiveData['qty'] = $singleItem['qty'];
                    $receiveData['stock_qty'] = $singleItem['stock_qty'];
                    $receiveData['invoice_id'] = $receiveId;
                    $receiveItem[] = $receiveData;
                }
            }

            // create receive item
            if(count($receiveItem) > 0){
                $this->receiveItemInsert($receiveItem);
            }

            // create stock
            if(count($stockInsert) > 0){
                $this->stockItemInsert($stockInsert);
            }

            // update stock
            if(count($stockUpdate) > 0){
                $this->stockItemUpdate($stockUpdate);
            }

            DB::commit();
            $result['type'] = 'success';
            $result['url'] = url("store/receive/$receiveId");
            $result['message'][] = 'Successfully Receive Create';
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
    public function show($id)
    {
        try {
            $uom = uom_by_id();
            $unit = unit_authorization_by_id();
            $supplier = store_supplier_by_id();
            $item = store_item_by_id();
            $rack = store_rack_by_id();
            $receive = StoreReceive::findOrFail($id);
            $receive->unit_name = $unit[$receive->unit_id]['hr_unit_name']??'';
            $receive->supplier_name = $supplier[$receive->supplier_id]['sup_name']??'';
            $details = collect($receive->details)->map(function($q) use ($uom,$item,$rack){
                $q->uom_name = $uom[$q->uom_id]->measurement_name??'';
                $q->item_name = $item[$q->item_id]->item_name??'';
                $q->item_code = $item[$q->item_id]->item_code??'';
                $q->rack_name = $rack[$q->rack_id]['rack_name']??'';
                return $q;
            });

            return view('store.store_recieve.show',compact('receive'));
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
            return response($data);
        }
        
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Store\StoreReceive  $StoreReceive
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
     * @param  \App\Models\Store\StoreReceive  $StoreReceive
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Store\StoreReceive  $StoreReceive
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {   
        //stock will be also deleted
        $data['type'] = 'error';
        DB::beginTransaction();
        try {
            // details 
            $receive = StoreReceive::findOrFail($id);
            $getStock = Stocks::get()->keyBy('item_id');
            $stockUpdate = [];
            $detailsId = [];
            foreach ($receive->details as $key => $details) {
                if(isset($getStock[$details->item_id])){
                    $stockQty = $getStock[$details->item_id]->total_qty;
                    $qty = 0; 
                    if($stockQty >= $details->qty){
                        $qty = $stockQty - $details->qty;
                    }
                    $stockData['total_qty'] = $qty;
                    $stockUpdate[] = [
                        'data' => $stockData,
                        'keyval' => $getStock[$details->item_id]->id
                    ];
                    // details
                    $detailsId[] = $details->id;
                }
            }

            // stock update
            if(count($stockUpdate) > 0){
                $this->stockItemUpdate($stockUpdate);
            }

            // details delete
            if(count($detailsId) > 0){
                ReceiveDetails::whereIn('id', $detailsId)->delete();
            }

            // receive delete
            $receive->delete();
            DB::commit();
            $data['type'] = 'success';
            $data['message']= 'Successfully Deleted';
            return response($data);
        } catch (\Exception $e) {
            DB::rollback();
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
                    $rackId = isset($getStock[$q->id]['rack_id'])?(int)$getStock[$q->id]['rack_id']:'';
                    $p = (object)[];
                    $p->item_id = $q->id;
                    $p->item_name = $q->item_name;
                    $p->rack_id = $rackId;
                    $p->uom_id = $getStock[$q->id]['uom_id']??'';
                    $p->stock_qty = $getStock[$q->id]['total_qty']??0;
                    $p->price = $getStock[$q->id]['price']??0;
                    $p->qty = 0;
                    $p->value = 0;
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

    public function stockItemUpdate($stockUpdate)
    {
        $chunkUpd = collect($stockUpdate)->chunk(10);
        foreach ($chunkUpd as $key => $n) {      
            (new QueryExtra)
            ->table('mbm_store.stocks')
            ->whereKey('id')
            ->bulkup(collect($n)->toArray());
        }
    }

    public function stockItemInsert($stockInsert)
    {
        $stockInChunk = collect($stockInsert)->chunk(10);
        foreach ($stockInChunk as $key => $n) {        
            Stocks::insertOrIgnore(collect($n)->toArray());
        }
    }

    public function receiveItemInsert($receiveItem)
    {
        $receiveChunk = collect($receiveItem)->chunk(10);
        foreach ($receiveChunk as $key => $n) {        
            ReceiveDetails::insertOrIgnore(collect($n)->toArray());
        }
    }
}
