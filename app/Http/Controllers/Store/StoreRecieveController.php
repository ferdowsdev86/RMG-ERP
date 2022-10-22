<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Models\Store\ReceiveDetails;
use App\Models\Store\Setup\Rack;
use App\Models\Store\Stocks;
use App\Models\Store\StoreReceive;
use App\Packages\NumberLakh\NumberLakh;
use App\Packages\QueryExtra\QueryExtra;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Validator, DB;
use App\Services\Common\CommonService;

class StoreRecieveController extends Controller
{
    protected $commService;

    public function __construct(CommonService $commService)
    {
        $this->commService = $commService;
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
       // $recieve_data = StoreReceive::with(['unit', 'supplier'])->where('type', 0)->orderBy('id', 'desc')->get();
       $recieve_data =[];
       $type = '';
        return view('store.store_recieve.list',compact('recieve_data', 'type'));
    }

    public function list(Request $request)
   {
      $query =  StoreReceive::with(['unit', 'supplier'])->where('type', 0);
	  return $this->commService->sortPaginate($query, $request);
   }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $data['idate'] = date("Y-m-d");
        $data['selected_unit'] = auth()->user()->employee != ''?(int)auth()->user()->employee->as_unit_id:'';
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
            $input['created_by'] = auth()->user()->id;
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
                    $receiveData['remaining_qty'] = $singleItem['qty'];
                    $receiveData['stock_qty'] = $singleItem['stock_qty'];
                    $receiveData['expire_date'] = $singleItem['expiry_data'];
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
            if($receive->type == 1){
                $company = store_company_by_id();
                $supInfo = $company[$receive->supplier_id];
                $supData = [];
                $supData['sup_type'] = 'Local';
                $supData['email'] = '';
                if($supInfo != '' && $supInfo->ref_id != ''){
                    $getUn = collect(unit_by_id())->where('hr_unit_id', $supInfo->ref_id)->first();
                    $supData['sup_name'] = $getUn['hr_unit_name'];
                    $supData['sup_address'] = $getUn['hr_unit_address'];
                    $supData['phone'] = $getUn['hr_unit_telephone'];
                }else{
                    $supData['sup_name'] = $supInfo->name??'';
                    $supData['sup_address'] = $supInfo->address??'';
                    $supData['phone'] = $supInfo->phone??'';

                }
                $receive->supplier = $supData;
            }else{
                $receive->supplier = $supplier[$receive->supplier_id]??[];
            }

            $receive->unit_name = $unit[$receive->unit_id]['hr_unit_short_name']??'';
            $receive->unit_logo = $unit[$receive->unit_id]['hr_unit_logo']??'';
            $receive->unit_telephone = $unit[$receive->unit_id]['hr_unit_telephone']??'';
            $receive->unit_address = $unit[$receive->unit_id]['hr_unit_address']??'';

            $details = collect($receive->details)->map(function($q) use ($uom,$item,$rack){
                $q->uom_name = $uom[$q->uom_id]->measurement_name??'';
                $q->item_name = $item[$q->item_id]->item_name??'';
                $q->item_code = $item[$q->item_id]->item_code??'';
                $q->rack_name = $rack[$q->rack_id]['rack_name']??'';
                return $q;
            });

            $totalPrice = 0;
            foreach ($receive->details as $item) {
                $totalPrice += $item->qty * $item->price;
            }
            $numToWord = new NumberLakh;
            $receive->total_in_word = 'Taka: ' . $numToWord->numToWord($totalPrice) . ' Only.';
            $receive->received_by = DB::table('users')
            ->leftJoin('hr_as_basic_info', 'users.associate_id', '=', 'hr_as_basic_info.associate_id')
            ->leftJoin('hr_designation', 'hr_as_basic_info.as_designation_id', '=', 'hr_designation.hr_designation_id')
            ->leftJoin('hr_department', 'hr_as_basic_info.as_department_id', '=', 'hr_department.hr_department_id')
            ->select('users.name as name', 'hr_designation.hr_designation_name as designation_name','hr_department.hr_department_name as department_name')
            ->where('users.id', $receive->created_by)
            ->first();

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
