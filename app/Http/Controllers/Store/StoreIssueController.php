<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Models\Store\IssueDetails;
use App\Models\Store\Stocks;
use App\Models\Store\StoreIssue;
use App\Models\Store\Requisition;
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
        // $issue_data = StoreIssue::with(['unit', 'department'])->where('type', 0)->orderBy('id', 'desc')->get();
        $issue_data = [];
        $type = '';
        $typeStatus = 0;
        return view('store.store_issue.list',compact('issue_data', 'type', 'typeStatus'));
    }

    public function list(Request $request)
    {
        $itemsPerPage = 10;
        $query = StoreIssue::with(['unit', 'department']);
        if($request->has('status')){
            $query->where('type', $request->get('status'));
        }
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
            $department = department_by_id();
            $machine = store_machine_by_id();
            $requisition = Requisition::findOrFail($id);
            $user = DB::table('users')
            ->leftJoin('mbm_store.issue as issue', 'users.id', '=', 'issue.created_by')
            ->leftJoin('hr_as_basic_info', 'users.associate_id', '=', 'hr_as_basic_info.associate_id')
            ->leftJoin('hr_designation', 'hr_as_basic_info.as_designation_id', '=', 'hr_designation.hr_designation_id')
            ->leftJoin('hr_department', 'hr_as_basic_info.as_department_id', '=', 'hr_department.hr_department_id')
            ->select('users.id as id','users.name as name', 'hr_designation.hr_designation_name as designation_name','hr_department.hr_department_name as department_name','issue.requisition_id as issue_requisition_id')
            ->get();
            $user =collect($user);
            $requisition->issued_by=$user->where('issue_requisition_id', $id)->first();
            $requisition->created_by=$user->where('id', $requisition->created_by)->first();
            $requisition->approve_by=$user->where('id', $requisition->approve_by)->first();
            $requisition->unit_name = $unit[$requisition->unit_id]['hr_unit_name']??'';
            $requisition->unit_logo = $unit[$requisition->unit_id]['hr_unit_logo']??'';
            $requisition->unit_address = $unit[$requisition->unit_id]['hr_unit_address']??'';
            $requisition->unit_telephone = $unit[$requisition->unit_id]['hr_unit_telephone']??'';
            $requisition->department_name = $department[$requisition->department_id]['hr_department_name']??'';
            $details = collect($requisition->details)->map(function($q) use ($uom,$item,$machine){
                $q->uom_name = $uom[$q->uom_id]->measurement_name??'';
                $q->item_name = $item[$q->item_id]->item_name??'';
                $q->machine_name = $machine[$q->machine_id]['machine_name']??'';
                $q->machine_no = $machine[$q->machine_id]['machine_no']??'';
                return $q;
            });

            return view('store.requisition.show',compact('requisition'));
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
