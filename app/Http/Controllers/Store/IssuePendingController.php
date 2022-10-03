<?php

namespace App\Http\Controllers\Store;

use App\User;
use Validator, DB;
use App\Models\Store\Stocks;
use Illuminate\Http\Request;
use App\Models\Store\StoreIssue;
use App\Models\Store\Requisition;
use App\Models\Store\IssueDetails;
use App\Http\Controllers\Controller;
use App\Models\Store\ReceiveDetails;
use App\Packages\QueryExtra\QueryExtra;
use App\Notifications\Store\RequisitionAlertNotification;

class IssuePendingController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        // $getRequisition = Requisition::with(['unit', 'department', 'approve'])->where('status', 1)->where('delivery_status', '!=', 1)->orderBy('id', 'desc')->get();
        $getRequisition = [];
        return view('store.store_issue.pending-list',compact('getRequisition'));
    }
    public function list(Request $request)
    {
        $itemsPerPage = 10;
        $query = Requisition::with(['unit', 'department', 'approve'])->where('status', 1)->where('delivery_status', '!=', 1);
        
        if($request->has('sortBy')){
            $sortEx = explode('.', $request->get('sortBy'));
            if(count($sortEx) > 1){
                $sortBy = $sortEx[1];
            }else{
                $sortBy = $sortEx[0];
            }
            if($request->get('sortDesc') === 'true'){
                $query->orderBy($sortBy, 'desc');
            }else{
                $query->orderBy($sortBy, 'asc');
            }
        }else{
            $query->orderBy('id', 'desc');
        }
        if($request->has('itemsPerPage')){
            $itemsPerPage = $request->get('itemsPerPage');
            if($itemsPerPage == -1){
                $itemsPerPage = $query->count();
            }
        }
        return $query->paginate($itemsPerPage);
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
        $result['type'] = 'error';
        $validator = Validator::make($request->all(), [
            'requisition_id' => 'required',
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

            // create issue master
            $input['issue_no'] = $input['unit_id'].$input['department_id'].date('ymdhis');
            $input['created_by'] = auth()->user()->id;
            $issueId = StoreIssue::create($input)->id;
            // receive details

            // process item
            $issueItem = [];
            $stockInsert = [];
            $stockUpdate = [];
            $qtyIds = [];
            $flag = 1;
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
                    $stockData['total_qty'] = $singleItem['stock_qty'] - $singleItem['qty'];
                    if(isset($getStock[$itemId])){
                        $stockUpdate[] = [
                            'data' => $stockData,
                            'keyval' => $getStock[$itemId]->id
                        ];
                    }else{
                        $stockInsert[] = $stockData;
                    }

                    // if($singleItem['request_qty'] != $singleItem['qty']){
                    //     $flag = 2;
                    // }

                    // issue details
                    $issueData = $itemData;
                    $issueData['qty'] = $singleItem['qty'];
                    $issueData['request_qty'] = $singleItem['request_qty'];
                    $issueData['stock_qty'] = $singleItem['stock_qty'];
                    $issueData['issue_id'] = $issueId;
                    $issueData['qty_seg'] = json_encode($singleItem['qty_seg']);
                    $issueData['total_price'] = $singleItem['value'];
                    $issueItem[] = $issueData;
                    // receive details
                    if(count($qtyIds) > 0){
                        array_merge($qtyIds, $singleItem['qty_seg']);
                    }else{
                        $qtyIds = $singleItem['qty_seg'];
                    }
                }
            }

            // requisition update
            if(isset($input['requisition_id'])){
                Requisition::where('id', $input['requisition_id'])->update(['delivery_status' => $flag]);
            }

            // create issue item
            if(count($issueItem) > 0){
                $issueChunk = collect($issueItem)->chunk(10);
                foreach ($issueChunk as $key => $n) {
                    IssueDetails::insertOrIgnore(collect($n)->toArray());
                }
            }

            // create stock
            if(count($stockInsert) > 0){
                $stockInChunk = collect($stockInsert)->chunk(10);
                foreach ($stockInChunk as $key => $n) {
                    Stocks::insertOrIgnore(collect($n)->toArray());
                }
            }
            // update stock
            if(count($stockUpdate) > 0){
                $this->stockItemUpdate($stockUpdate);
            }

            // receive qty update
            $this->receiveItemQtyUpdate($qtyIds);

            DB::commit();
            $result['type'] = 'success';
            $reqId = $input['requisition_id'];
            $result['url'] = url("store/issue/$reqId?send=issue");
            $result['message'][] = 'Successfully Issue Create';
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
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        try {
            $data['idate'] = date("Y-m-d");
            $data['selected_unit'] = auth()->user()->employee != ''?(int)auth()->user()->employee->as_unit_id:'';
            $requisition = $this->getRequisitionInfo($id);
            // $message = file_get_contents('https://translate.google.com/translate_tts?ie=UTF-&&client=gtx&q=No%20Item%20found&tl=en-US');
            // $voicetext = "<audio controls='controls' autoplay><source src='data:audio/mpeg;base64,".base64_encode($message)."'></audio>";
            $data['requisition'] = $requisition;
            $data['item_history'] = $requisition->details??[];
            return view('store.store_issue.pending', compact('data'));
        } catch (\Exception $e) {
            return $e->getMessage();
            toastr()->error($e->getMessage());
            return back();
        }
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

    public function getRequisitionInfo($id)
    {
        $unit = unit_by_id();
        $department = department_by_id();
        $uom = uom_by_id();
        $item = store_item_by_id();
        $rack = store_rack_by_id();
        $requisition = Requisition::with(['details'])->findOrFail($id);

        $requisition->unit_name = $unit[$requisition->unit_id]['hr_unit_short_name']??'';
        $requisition->department_name = $department[$requisition->department_id]['hr_department_name']??'';
        $itemIds = array_column($requisition->details->toArray(), 'item_id');
        // receive details
        $itemQtyPrice = ReceiveDetails::getItemWiseQtyPrice($itemIds);

        // get stock item wise
        $getStock = Stocks::getItemIdWiseStocksList($itemIds);
        $details = collect($requisition->details)->map(function($q) use ($uom,$item,$rack, $getStock, $itemQtyPrice){
            $qtyPrice = $itemQtyPrice[$q->item_id]??[];
            $rackId = isset($getStock[$q->item_id]['rack_id'])?(int)$getStock[$q->item_id]['rack_id']:'';

            $q->uom_name = $uom[$q->uom_id]->measurement_name??'';
            $q->item_name = $item[$q->item_id]->item_name??'';
            $q->rack_id = $rackId;
            $q->rack_name = $rack[$rackId]['rack_name']??'';
            $q->stock_qty = $getStock[$q->item_id]['total_qty']??0;
            $q->price = $getStock[$q->item_id]['price']??0;
            $q->request_qty = $q->qty;
            $qty = $q->qty;
            $price = 0;
            $qty_seg = [];
            foreach ($qtyPrice as $value) {
                if($qty > 0){
                    $qtyData = [];
                    $q->price = $value->price;
                    if($value->remaining_qty >= $qty){
                        $qtyData['qty'] = $qty;
                        $price += ($qty * $value->price);
                        $qty = 0;
                    }else if($value->remaining_qty > 0){
                        $qty -= $value->remaining_qty;
                        $price += ($value->remaining_qty * $value->price);
                        $qtyData['qty'] = $value->remaining_qty;
                    }
                    $qtyData['id'] = $value->id;
                    $qtyData['price'] = $value->price;
                    $qty_seg[] = $qtyData;
                }
            }
            $q->qty_price = $qtyPrice;
            $q->qty_seg = $qty_seg;
            $q->value = $price;
            return $q;
        });

        return $requisition;
    }

    public function receiveItemQtyUpdate($qtySeg)
    {
        $ids = array_column($qtySeg, 'id');
        $receiveItem = ReceiveDetails::getIdWiseRemainingQtyPrice($ids, 'id');

        foreach ($qtySeg as $key => $item) {
            $receive = $receiveItem[$item['id']]??'';
            $remainingQty = floatval($receive->remaining_qty) - floatval($item['qty']);
            ReceiveDetails::where('id', $item['id'])->update(['remaining_qty'=> $remainingQty]);
        }

    }

    public function deliveryStatusUpdate(Request $request)
    {
       
        // dd($request->all());
        try {
            $requisition = Requisition::findOrFail($request->requisition_id);
            if($requisition->status == 1){
                if($requisition->delivery_status != $request->delivery_status)
                {
                    if($requisition->delivery_status == 0 && $request->delivery_status == 2)
                    {
                        $requisition->update(['delivery_status' => 2]);
                        $mail_notification_data['subject'] = 'Requisition On Process - '.$requisition->requisition_no;
                        $mail_notification_data['notifiable_type'] = 'requisition_approval';
                        $mail_notification_data['requisition_no'] = $requisition->requisition_no;
                        $mail_notification_data['btn_link'] = url('store/requisition');
                        $mail_notification_data['email_body'] = 'This is to inform you that your Requisition <b>"'.$requisition->requisition_no.'"</b> is on process.';
                        $user = User::find($requisition->created_by);
                        if($user)
                        {
                            $user->notify((new RequisitionAlertNotification($mail_notification_data))->delay(now()->addSeconds(2)));
                        }
                    }
                    
                }
                $data['message']= 'Updated';
            
            }else{
                $data['message']= 'Requisition not Approved';
            }
            
            return response($data);
        } catch (\Exception $e) {
            $data['type'] = 'error';
            $data['message'] = $e->getMessage();
            return response($data);
        }
    }
}
