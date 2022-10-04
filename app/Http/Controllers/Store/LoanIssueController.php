<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Models\Store\CompanyLoan;
use App\Models\Store\IssueDetails;
use App\Models\Store\ReceiveDetails;
use App\Models\Store\Stocks;
use App\Models\Store\StoreIssue;
use App\Packages\QueryExtra\QueryExtra;
use App\User;
use Illuminate\Http\Request;
use Validator, DB;

class LoanIssueController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        // $issue_data = StoreIssue::with(['unit', 'department'])->where('type', 1)->orderBy('id', 'desc')->get();
        $issue_data = [];
        $type = 'Loan';
        $typeStatus = 1;
        return view('store.store_issue.list',compact('issue_data', 'type', 'typeStatus'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $data['company'] = collect(store_company_by_id())->values();
        $data['idate'] = date("Y-m-d");
        $data['selected_unit'] = auth()->user()->employee != ''?(int)auth()->user()->employee->as_unit_id:'';
        $data['unit'] = collect(unit_authorization_by_id())->values();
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
            'issue_date' => 'required',
        ]);

        if($validator->fails()){
            foreach ($validator->errors()->all() as $message){
                $result['message'][] = $message;
            }
            return $result;
        }
        $input = $request->all();
        $input['modal_type'] = "App\Models\Store\Setup\Company";
        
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

            // get company stock data
            $compnayLoan = CompanyLoan::where('company_id', $input['unit_id'])->get()->keyBy('item_id');

            // create issue master
            $input['issue_no'] = $input['unit_id'].$input['type'].date('ymdhis');
            $input['created_by'] = auth()->user()->id;
            $issueId = StoreIssue::create($input)->id;
            // receive details

            // process item
            $issueItem = [];
            $stockInsert = [];
            $loanInsert = [];
            $stockUpdate = [];
            $loanUpdate = [];
            $itemWiseQty = [];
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
                        $stockData['loan_qty'] = $getStock[$itemId]->loan_qty + $singleItem['qty'];
                        $stockUpdate[] = [
                            'data' => $stockData,
                            'keyval' => $getStock[$itemId]->id
                        ];
                    }else{
                        $stockData['loan_qty'] = $singleItem['qty'];
                        $stockInsert[] = $stockData;
                    }

                    // issue details
                    $issueData = $itemData;
                    $issueData['qty'] = $singleItem['qty'];
                    $issueData['request_qty'] = $singleItem['qty'];
                    $issueData['stock_qty'] = $singleItem['stock_qty'];
                    $issueData['issue_id'] = $issueId;
                    $issueData['qty_seg'] = json_encode($singleItem['qty_seg']);
                    $issueData['total_price'] = $singleItem['value'];
                    $issueItem[] = $issueData;
                    // receive details
                    $itemWiseQty[] = [
                        'item_id' => $singleItem['item_id'],
                        'qty' => $singleItem['qty']
                    ];

                    // company loan
                    $loanData['company_id'] = $input['unit_id'];
                    $loanData['item_id'] = $singleItem['item_id'];
                    
                    if(isset($compnayLoan[$itemId])){
                        $loanData['loan_qty'] = $compnayLoan[$itemId]->loan_qty + $singleItem['qty'];
                        $loanUpdate[] = [
                            'data' => $loanData,
                            'keyval' => $compnayLoan[$itemId]->id
                        ];
                    }else{
                        $loanData['loan_qty'] = $singleItem['qty'];
                        $loanInsert[] = $loanData;
                    }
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

            // create loan
            if(count($loanInsert) > 0){
                $loanInChunk = collect($loanInsert)->chunk(10);
                foreach ($loanInChunk as $key => $n) {
                    CompanyLoan::insertOrIgnore(collect($n)->toArray());
                }
            }
            // update loan
            if(count($loanUpdate) > 0){
                $this->loanItemUpdate($loanUpdate);
            }

            // receive qty update
            $this->receiveItemQtyUpdate($itemWiseQty);

            DB::commit();
            $result['type'] = 'success';
            
            $result['url'] = url("store/loan-issue/$issueId");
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
            $uom = uom_by_id();
            $unit = unit_by_id();
            $company = store_company_by_id();
            $item = store_item_by_id();
            $department = department_by_id();
            $designation = designation_by_id();
            $machine = store_machine_by_id();
            $issue = StoreIssue::findOrFail($id);

            $issue->issued_by = $issue->user->name??'';
            $departmentId = $issue->user->employee->as_department_id??'';
            $issue->department_name = $departmentId != ''?($department[$departmentId]['hr_department_name']??''):'';
            $designationId = $issue->user->employee->as_designation_id??'';
            $issue->designation_name = $designationId != ''?($designation[$designationId]['hr_designation_name']??''):'';
            
            $uInfo = $company[$issue->unit_id];
            if($uInfo != '' && $uInfo->ref_id != ''){
                $getUn = collect(unit_by_id())->where('hr_unit_id', $uInfo->ref_id)->first();
                $uData['unit_name'] = $getUn['hr_unit_name'];
                $uData['unit_address'] = $getUn['hr_unit_address'];
                $uData['phone'] = $getUn['hr_unit_telephone'];
                $uData['unit_logo'] = $getUn['hr_unit_logo'];
            }else{
                $uData['unit_name'] = $uInfo->name??'';
                $uData['unit_address'] = $uInfo->address??'';
                $uData['phone'] = $uInfo->phone??'';
                $uData['unit_logo'] = $uInfo->logo??'';
            }
            $issue->unit = $uData;
            
            $details = collect($issue->details)->map(function($q) use ($uom,$item,$machine){
                $q->uom_name = $uom[$q->uom_id]->measurement_name??'';
                $q->item_name = $item[$q->item_id]->item_name??'';
                
                return $q;
            });
            
            return view('store.store_issue.loan-show',compact('issue'));
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
            return response($data);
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

    public function loanItemUpdate($stockUpdate)
    {
        $chunkUpd = collect($stockUpdate)->chunk(10);
        foreach ($chunkUpd as $key => $n) {
            (new QueryExtra)
            ->table('mbm_store.company_loan')
            ->whereKey('id')
            ->bulkup(collect($n)->toArray());
        }
    }

    public function receiveItemQtyUpdate($itemWiseQty)
    {
        $itemIds = array_column($itemWiseQty, 'item_id');

        $itemQtyPrice = ReceiveDetails::getItemWiseQtyPrice($itemIds);

        $details = collect($itemWiseQty)->map(function($q) use ($itemQtyPrice){
            
            $receiveItems = $itemQtyPrice[$q['item_id']]??[];
            $qty = $q['qty'];
            $price = 0;
            foreach ($receiveItems as $value) {
                if($qty > 0){
                    if($value->remaining_qty >= $qty){
                        $reQty = $value->remaining_qty - $qty;
                        $qty = 0;
                    }else if($value->remaining_qty > 0){
                        $qty -= $value->remaining_qty;
                        $reQty = 0;
                    }
                    
                    ReceiveDetails::where('id', $value->id)
                        ->update(['remaining_qty' => $reQty]);
                }
            }
        });
    }
}
