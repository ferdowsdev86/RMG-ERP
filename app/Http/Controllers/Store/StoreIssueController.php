<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Models\Store\IssueDetails;
use App\Models\Store\Stocks;
use App\Models\Store\StoreIssue;
use App\Packages\QueryExtra\QueryExtra;
use Illuminate\Http\Request;
use Validator, DB;

class StoreIssueController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $issue_data = StoreIssue::with(['unit', 'department'])->orderBy('id', 'desc')->get();
        return view('store.store_issue.list',compact('issue_data'));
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
        $data['department'] = collect(department_by_id())->values();
        $data['uom'] = collect(uom_by_id())->values();
        $data['rack'] = collect(store_rack_by_id())->values();
        return view('store.store_issue.create', compact('data'));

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
            'unit_id' => 'required',
            'department_id' => 'required',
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

            // process item
            $issueItem = [];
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
                    $stockData['total_qty'] = $singleItem['stock_qty'] - $singleItem['qty'];
                    if(isset($getStock[$itemId])){
                        $stockUpdate[] = [
                            'data' => $stockData,
                            'keyval' => $getStock[$itemId]->id
                        ];
                    }else{
                        $stockInsert[] = $stockData;
                    }

                    // issue details
                    $issueData = $itemData;
                    $issueData['qty'] = $singleItem['qty'];
                    $issueData['stock_qty'] = $singleItem['stock_qty'];
                    $issueData['issue_id'] = $issueId;
                    $issueItem[] = $issueData;
                }
                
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

            DB::commit();
            $result['type'] = 'success';
            $result['url'] = url("store/issue/$issueId");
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
     * @param  \App\Models\Store\StoreIssue  $storeIssue
     * @return \Illuminate\Http\Response
     */
    public function show(StoreIssue $storeIssue,$id)
    {
        try {
            $uom = uom_by_id();
            $unit = unit_authorization_by_id();
            $item = store_item_by_id();
            $rack = store_rack_by_id();
            $department = department_by_id();
            $issue = StoreIssue::findOrFail($id);
            
            $issue->unit_name = $unit[$issue->unit_id]['hr_unit_name']??'';
            $issue->department_name = $department[$issue->department_id]['hr_department_name']??'';
            $details = collect($issue->details)->map(function($q) use ($uom,$item,$rack){
                $q->uom_name = $uom[$q->uom_id]->measurement_name??'';
                $q->item_name = $item[$q->item_id]->item_name??'';
                $q->rack_name = $rack[$q->rack_id]['rack_name']??'';
                return $q;
            });
            return view('store.store_issue.show',compact('issue'));
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
            return response($data);
        }
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Store\StoreIssue  $storeIssue
     * @return \Illuminate\Http\Response
     */
    public function edit(StoreIssue $storeIssue)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Store\StoreIssue  $storeIssue
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, StoreIssue $storeIssue)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Store\StoreIssue  $storeIssue
     * @return \Illuminate\Http\Response
     */
    public function destroy(StoreIssue $storeIssue,$id)
    {
        $data['type'] = 'error';
        try {
            $issue = StoreIssue::findOrFail($id);
            $getStock = Stocks::get()->keyBy('item_id');
            $stockUpdate = [];
            $detailsId = [];
            foreach ($issue->details as $key => $details) {
                if(isset($getStock[$details->item_id])){
                    $stockQty = $getStock[$details->item_id]->total_qty;
                    
                    $stockData['total_qty'] = $stockQty + $details->qty;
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
                IssueDetails::whereIn('id', $detailsId)->delete();
            }
            // issue delete
            $issue->delete();
            $data['type'] = 'success';
            $data['message']= 'Successfully Deleted';
            return response($data);
        } catch (\Exception $e) {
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
}
