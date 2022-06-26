<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Models\Store\CompanyLoan;
use App\Models\Store\ReceiveDetails;
use App\Models\Store\Stocks;
use App\Models\Store\StoreReceive;
use Illuminate\Http\Request;
use App\Packages\QueryExtra\QueryExtra;
use Validator, DB;

class LoanReceiveController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $recieve_data = StoreReceive::with(['unit', 'supplier'])->where('type', 1)->orderBy('id', 'desc')->get();
        $type = 'Loan';
        return view('store.store_recieve.list',compact('recieve_data', 'type'));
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
        return view('store.store_receive.loan_create', compact('data'));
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
            'supplier_id' => 'required',
            'invoice_date' => 'required',
            'challan_no' => 'required',
            'grn_no' => 'required',
            'invoice_no' => 'required',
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
            $compnayLoan = CompanyLoan::where('company_id', $input['supplier_id'])->get()->keyBy('item_id');

            // create receive master
            // $input['receive_no'] = $input['supplier_id'].$input['type'].date('ymdhis');
            $input['created_by'] = auth()->user()->id;
            $receiveId = StoreReceive::create($input)->id;
            // receive details

            // process item
            $receiveItem = [];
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
                    $stockData['total_qty'] = $singleItem['stock_qty'] + $singleItem['qty'];
                    if(isset($getStock[$itemId])){
                        $stockData['loan_qty'] = $getStock[$itemId]->loan_qty - $singleItem['qty'];
                        $stockUpdate[] = [
                            'data' => $stockData,
                            'keyval' => $getStock[$itemId]->id
                        ];
                    }else{
                        $stockData['loan_qty'] = 0 - $singleItem['qty'];
                        $stockInsert[] = $stockData;
                    }

                    // receive details
                    $receiveData = $itemData;
                    $receiveData['qty'] = $singleItem['qty'];
                    $receiveData['remaining_qty'] = $singleItem['qty'];
                    $receiveData['stock_qty'] = $singleItem['stock_qty'];
                    $receiveData['invoice_id'] = $receiveId;
                    $receiveItem[] = $receiveData;

                    // company loan
                    $loanData['company_id'] = $input['supplier_id'];
                    $loanData['item_id'] = $singleItem['item_id'];
                    
                    if(isset($compnayLoan[$itemId])){
                        $loanData['loan_qty'] = $compnayLoan[$itemId]->loan_qty - $singleItem['qty'];
                        $loanUpdate[] = [
                            'data' => $loanData,
                            'keyval' => $compnayLoan[$itemId]->id
                        ];
                    }else{
                        $loanData['loan_qty'] = 0 - $singleItem['qty'];
                        $loanInsert[] = $loanData;
                    }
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

            DB::commit();
            $result['type'] = 'success';
            
            $result['url'] = url("store/loan-receive/$receiveId");
            $result['message'][] = 'Successfully receive Create';
            return $result;
        } catch (\Exception $e) {
            DB::rollback();
            dd($e->getMessage());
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
}
