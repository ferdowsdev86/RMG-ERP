<?php

namespace App\Http\Controllers\StoreInventory;

use App\Http\Controllers\Controller;
use App\Models\StoreInventory\StInventory;
use App\Models\StoreInventory\StoreInventoryIssue;
use App\Models\StoreInventory\StoreInventoryRequisition;
use App\Models\StoreInventory\StoreInventoryRequisitionDetails;
use App\Services\Common\CommonService;
use App\Services\Finance\FinanceService;
use App\Support\Collection;
use App\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class StoreIssueController extends Controller
{
    protected $commService;
    protected $financeService;
    public function __construct(CommonService $commService, FinanceService $financeService)
    {
        $this->commService = $commService;
        $this->financeService = $financeService;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }

    public function issue()
    {
        //
        $getRequisition = [];

        return view('store_inventory.issue.list',compact('getRequisition'));
    }

    public function issueList()
    {
        //
        $buyer = buyer_by_id();

        $getRequisition = DB::table('mbm_store_inventory.st_issue as i')
        ->leftJoin('mbm_store_inventory.st_requisition as r','i.requisition_id', 'r.id')
        ->leftJoin('mr_style as s', 'r.style_id', 's.stl_id')
        ->leftJoin('mr_order_entry as o', 'r.order_id', 'o.order_id')
        ->select('r.*','i.issue_no','s.stl_no', 'o.order_code','i.id as i_id')
        ->get();


        $itemCat = item_category_by_id();
        $user = DB::table('users')->pluck('name', 'id');

        $getRequisition = collect($getRequisition)
            ->map(function($q)use($buyer, $itemCat, $user){
                $q->buyer_name = $buyer[$q->buyer_id]->b_shortname??'';
                $q->item_category = $itemCat[$q->item_type]->mcat_name??'';
                $q->approval_name = $user[$q->approve_by]??'';
                return $q;
            });

        $perPage = $request->itemsPerPage??10;

        return (new Collection($getRequisition))->paginate($perPage);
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
        $data['type'] = 'error';
        $getItem = item_by_id();
        DB::beginTransaction();
        try {
            $issueNo = $this->getIssueNo($request->unit_id);
            // $issueNo = date('ymdHs').rand(0,100);
            //
            $issue = [
                'requisition_id' => $request->id,
                'issue_no' => $issueNo,
                'type' => $request->item_type,
                'unit_id' => $request->unit_id,
                'po_no' => $request->po_no,
                'order_no' => $request->order_code,
                'style_no' => $request->stl_no,
                'buyer_id' => $request->buyer_id,
                'po_id' => $request->po_id,
                'issue_date' => date('Y-m-d'),
                'created_by' => auth()->user()->id
            ];
            
            $issueId = DB::table('mbm_store_inventory.st_issue')->insertGetId($issue);
            //
            $details = [];
            foreach ($request->details as $value) {
                $bomFlag = 0;
                if($value['item_name'] == 'Zipper' || $value['item_name'] == 'Hidden Zipper'){
                    // stock get / update
                    $stock = DB::table('mbm_store_inventory.st_stocks')
                        ->where('order_id', $request->order_id)
                        ->where('item_id', $value['item_id'])
                        ->where('clr_id', $value['clr_id'])
                        ->where('size_length', $value['size_length'])
                        ->where('tape_id', $value['tape_id'])
                        ->first();
                    // st inventory update
                    $getStInv = DB::table('mbm_store_inventory.st_inventory')
                        ->where('order_id', $request->order_id)
                        ->where('item_id', $value['item_id'])
                        ->where('clr_id', $value['clr_id'])
                        ->where('size_length', $value['size_length'])
                        ->where('tape_id', $value['tape_id'])
                        ->where('remaining_qty', '>', 0)
                        ->orderBy('id', 'desc')
                        ->get();
                    $reQty = $value['qty'];
                    $qty_inv_seg = [];
                    foreach ($getStInv as $inv) {
                        if($reQty > 0){
                            $remainQty = 0;
                            if((float)$inv->remaining_qty >= (float)$reQty){
                                $remainQty = (float)$inv->remaining_qty - (float)$reQty;
                                $reQty = 0;
                                $qty_inv_seg[] = $inv;
                            }else{
                                $reQty = (float)$reQty - (float)$inv->remaining_qty;
                                $remainQty = 0;
                                $qty_inv_seg[] = $inv;
                            }
                            DB::table('mbm_store_inventory.st_inventory')
                            ->where('id', $inv->id)
                            ->update(['remaining_qty' => $remainQty]);
                            if($reQty == 0){
                                break;
                            }
                        }
                    }

                }else{
                    $qty_inv_seg = $value['qty_inv_seg'];
                    // stock get / update
                    $stock = DB::table('mbm_store_inventory.st_stocks')
                        ->where('order_id', $request->order_id)
                        ->where('item_id', $value['item_id'])
                        ->where('clr_id', $value['clr_id'])
                        ->where('item_type', $request->item_type)
                        ->first();
                    // st inventory update
                    foreach ($value['qty_inv_seg'] as $key => $inv) {
                        $stInv = StInventory::findOrFail($inv['id']);
                        $stInv->update(['remaining_qty' => 0]);
                    }
                    // get gate in details id
                    $gateInDes = array_values(array_column($value['qty_inv_seg'], 'gate_in_details_id'));
                    
                    if(isset($gateInDes[0])){
                        $getBomId = DB::table('mbm_store_inventory.gate_in_details as gi')
                            ->leftJoin('cm_pi_details as pid', 'gi.cm_pi_details_id', 'pid.id')
                            ->where('gi.id', $gateInDes[0])
                            ->pluck('pid.mr_order_bom_costing_booking_id')->first()??null;
                        if($getBomId != null){
                            $bomFlag = 1;
                        }
                    }
                }
                if($bomFlag == 1){
                    $getBom = DB::table('mr_order_bom_costing_booking')->select('id', 'precost_unit_price')->where('id', $getBomId)->first();
                }else{
                    $getBomData = DB::table('mr_order_bom_costing_booking')->select('id', 'precost_unit_price')->where('order_id', $request->order_id)->where('mr_cat_item_id', $value['item_id'])->get();
                    $getBom = $getBomData[0];
                    $getBomIds = array_column($getBomData->toArray(), 'id');
                }
                $issueDetails = [
                    'issue_id' => $issueId,
                    'order_id' => $request->order_id,
                    'item_id' => $value['item_id'],
                    'uom_id' => $value['uom_id'],
                    'qty' => $value['qty'],
                    'req_qty' => $value['req_qty'],
                    'qty_seg' => json_encode($qty_inv_seg),
                    'requisition_details_id' => $value['id']
                ];
                $dId = DB::table('mbm_store_inventory.st_issue_details')->insert($issueDetails);
                $details[] = $issueDetails;
                
                $orderPrice = $getBom->precost_unit_price??0;
                if($orderPrice > 0){
                    // account journal
                    $journalInfo = [];
                    $journalInfo['item_name'] = $value['item_name'];
                    $journalInfo['price'] = ($orderPrice*$value['qty']);
                    $debitAccount = $getItem[$value['item_id']]->debit_account??null;
                    $debitAccountInfo = $debitAccount!=null?$debitAccount:'102010301';
                    $debitAcc = coa_info($debitAccountInfo);
                    $issueOpr = strtolower($debitAcc->name)??'';
                    $journalInfo['debit_account_id'] = $debitAcc->id??'';
                    $journalInfo['credit_account_id'] = $request->item_type == 1?coa_info('102010201')->id??'':coa_info('102010202')->id??'';
                    $journalInfo['master_id'] = $issueId;
                    $journalInfo['details_id'] = $dId;
                    $journalInfo['name'] = 'Issue';
                    $journalInfo['des'] = 'Issue To '.$debitAcc->name??'';
                    $journalInfo['item_details'] = [
                        [
                            'key' => 'Unit',
                            'value' => $request->unit_name
                        ],[
                            'key' => 'Buyer',
                            'value' => $request->buyer_name
                        ],[
                            'key' => 'Style No',
                            'value' => $request->stl_no
                        ],[
                            'key' => 'Order No',
                            'value' => $request->order_code
                        ],[
                            'key' => 'PO No',
                            'value' => $request->po_no??''
                        ],[
                            'key' => 'Item Category',
                            'value' => $request->item_type == 1?'Fabric':'Trims & Accessories'
                        ],[
                            'key' => 'Item Name',
                            'value' => $value['item_name']
                        ],[
                            'key' => 'Issue Qty',
                            'value' => $value['qty'].' '.$value['uom_name']
                        ],[
                            'key' => 'Unit Price',
                            'value' => $orderPrice
                        ]
                    ];
                    $journal = $this->issueJournal($journalInfo);
                    if($journal['type'] == 'error'){
                        DB::rollback();
                        return $journal;
                    }
                    // update bom costing table
                    if($bomFlag == 1){
                        DB::table('mr_order_bom_costing_booking')->where('id', $getBom->id)->update(['issue_flag' => 1, 'issue_opr'=> $issueOpr]);
                    }else{
                        DB::table('mr_order_bom_costing_booking')->whereIn('id', $getBomIds)->update(['issue_flag' => 1, 'issue_opr'=> $issueOpr]);
                    }
                }else{
                    DB::rollback();
                    $data['message'] = $value['item_name'].' - '.' costing price issue, Please contact responsible merchandising person';
                    return $data;
                }

                // stock update
                if($stock != '' && $stock->qty >= $value['qty']){
                    $qty = $stock->qty - $value['qty'];
                    DB::table('mbm_store_inventory.st_stocks')->where('id', $stock->id)->update(['qty' => $qty]);
                }else{
                    DB::rollback();
                    $data['message'] = $value['item_name'].' - '.$value['qty'].' stock qty not found';
                    return $data;
                }
            }
            // st issue details
            if(count($details) > 0){
                $chunk = collect($details)->chunk(10);
                foreach ($chunk as $key => $n) {
                    DB::table('mbm_store_inventory.st_issue_details')->insertOrIgnore(collect($n)->toArray());
                }
            }
            // requisition update
            DB::table('mbm_store_inventory.st_requisition')->where('id', $request->id)->update(['delivery_status'=>1]);

            DB::commit();
            $data['type'] = 'success';
            $data['url'] = url('/store_inventory/store-issue');
            $data['message'] = 'Successfully Issue';
            return $data;
        } catch (\Exception $e) {
            DB::rollback();
            $data['message'] = $e->getMessage();
            return $data;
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
        try {
            $uom = uom_by_id();
            $unit = unit_authorization_by_id();
            $item = store_item_by_id();
            $color = material_color_by_id();
            $department = department_by_id();
            $tapeColor = tape_color_by_id();
            $getShade =thread_shade_by_id();
            $size = size_by_id();

            $issue = StoreInventoryIssue::with('details','requisition')->findOrFail($id);

            //d('start',$issue);

            $po_get= DB::table("mr_purchase_order as mp")->select(
                "mp.*")
            ->where('po_id',$issue->po_id)
            ->first();

            $buyer_get= DB::table("mr_buyer as mb")->select(
                "mb.*")
            ->where('b_id',$issue->buyer_id)
            ->first();

            $user = DB::table("users")
                ->leftJoin(
                    "mbm_store.issue as issue",
                    "users.id",
                    "=",
                    "issue.created_by"
                )
                ->leftJoin(
                    "hr_as_basic_info",
                    "users.associate_id",
                    "=",
                    "hr_as_basic_info.associate_id"
                )
                ->leftJoin(
                    "hr_designation",
                    "hr_as_basic_info.as_designation_id",
                    "=",
                    "hr_designation.hr_designation_id"
                )
                ->leftJoin(
                    "hr_department",
                    "hr_as_basic_info.as_department_id",
                    "=",
                    "hr_department.hr_department_id"
                )
                ->select(
                    "users.id as id",
                    "users.name as name",
                    "hr_designation.hr_designation_name as designation_name",
                    "hr_department.hr_department_name as department_name",
                    "issue.requisition_id as issue_requisition_id"
                )
                ->get();
            $user =collect($user);
            $issue->issued_by=$user->where('issue_requisition_id', $id)->first();
            $issue->created_by=$user->where('id', $issue->created_by)->first();
            $issue->approve_by=$user->where('id', $issue->approve_by)->first();
            $issue->buyer_name = $buyer_get->b_shortname??'';

            $details = collect($issue->details)->map(function ($q) use ($uom,$item,$color,$tapeColor,$getShade) {
                $requisitionDetails= StoreInventoryRequisitionDetails::where('id', $q->requisition_details_id)->first();
                $q->item_name = $item[$requisitionDetails->item_id]->item_name??'';
                $q->color_name = $color[$requisitionDetails->clr_id]->clr_name??'';
                $q->order_qty = $requisitionDetails->garment_qty??'';
                $q->issue_req_qty = $q->req_qty??'';
                $q->total_issue_qty = $q->qty??'';
                $q->available_qty = $requisitionDetails->available_qty??'';
                $q->total_qty = $requisitionDetails->qty??'';
                $q->today_issue = $q->qty??'';
                $q->roll_qty = count(json_decode($q->qty_seg))??'';
                $q->shade_name = $getShade[$requisitionDetails->shade_id]->shade_name??'';
                $q->tape_color = $tapeColor[$requisitionDetails->tape_id]->tape_color??'';
                $q->size_length = $requisitionDetails->size_length??'';
                $q->remarks = $requisitionDetails->remarks??'';
                return $q;
            });

            return view("store_inventory.issue_view", compact("issue"));
        } catch (\Exception $e) {
            $data["message"] = $e->getMessage();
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

    public function issuePending($value='')
    {
        $getRequisition = [];
        return view('store_inventory.issue.pending-list',compact('getRequisition'));
    }

    public function issuePendingList(Request $request)
    {
        $buyer = buyer_by_id();
        $getRequisition = DB::table('mbm_store_inventory.st_requisition as r')
            ->select('r.*', 's.stl_no', 'o.order_code')
            ->where('r.delivery_status', '!=', 1)
            ->leftJoin('mr_style as s', 'r.style_id', 's.stl_id')
            ->leftJoin('mr_order_entry as o', 'r.order_id', 'o.order_id')
            ->get();
        $itemCat = item_category_by_id();
        $user = DB::table('users')->pluck('name', 'id');
        $getRequisition = collect($getRequisition)
            ->map(function($q)use($buyer, $itemCat, $user){
                $q->buyer_name = $buyer[$q->buyer_id]->b_shortname??'';
                $q->item_category = $itemCat[$q->item_type]->mcat_name??'';
                $q->approval_name = $user[$q->approve_by]??'';
                return $q;
            });
        $perPage = $request->itemsPerPage??10;
        // dd($getRequisition);
        return (new Collection($getRequisition))->paginate($perPage);
    }

    public function pendingView($id)
    {
        try {
            $uom = uom_by_id();
            $item = item_by_id();
            $color = material_color_by_id();
            $buyer = buyer_by_id();
            $unit = unit_by_id();
            $tape_color = tape_color_by_id();

            $requisition = DB::table('mbm_store_inventory.st_requisition as r')
                ->select('r.*', 's.stl_no', 'o.order_code')
                ->leftJoin('mr_style as s', 'r.style_id', 's.stl_id')
                ->leftJoin('mr_order_entry as o', 'r.order_id', 'o.order_id')
                ->where([['r.id', $id],['r.delivery_status','<>',1]])
                ->first();
            $requisition->buyer_name = $buyer[$requisition->buyer_id]->b_shortname??'';
            $requisition->unit_name = $unit[$requisition->unit_id]['hr_unit_name']??'';

            $details = DB::table('mbm_store_inventory.st_requisition_details')
                ->where('requisition_id', $requisition->id)
                ->get();

            $requisition->details = collect($details)->map(function($q)use($item, $color,$uom, $tape_color){
                $q->item_name = $item[$q->item_id]->item_name??'';
                $q->color_name = $color[$q->clr_id]->clr_name??'';
                $q->uom_name = $uom[$q->uom_id]->measurement_name??'';
                $q->req_qty = $q->qty;
                // $q->qty = $q->depend_type != 1?$q->qty:0;
                $q->qty = 0;
                $q->qty_inv_seg = (array)[];
                $q->roll_count = 0;
                $q->roll_lock = 0;
                $q->tape_color_name = $q->tape_id != null?$tape_color[$q->tape_id]->tape_color:'';
                return $q;
            });
            return view('store_inventory.issue.pending', compact('requisition'));
        } catch (\Exception $e) {
            toastr()->error($e->getMessage());
            return back();
        }
    }

    public function getRoll(Request $request)
    {
        $input = $request->all();
        $data['type'] = 'error';
        try {
            $inv = StInventory::where('roll', $request->roll)->where('remaining_qty', '>', 0)->first();
            if($inv != null){
                $data['type'] = 'success';
                $data['value'] = $inv;
            }else{
                $data['message'] = 'No Quantity Found!';
            }
            return response()->json($data);
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
            return response()->json($data);
        }
    }

    public function getOrderWithBuyer(Request $request)
    {
        if (!$request->has('buyer_id') && intval($request->buyer_id) == 0) {
            return response()->json(['message' => 'Please provide a buyer.', 'type' => 'error']);
        }

        try {
            $orderLists = DB::table('mr_order_entry')
                ->select('mr_order_entry.order_id', 'mr_order_entry.order_code')
                ->where('mr_buyer_b_id', intval($request->buyer_id));

            if ($request->has('search') && strlen($request->search) > 0) {
                $orderLists = $orderLists->where('mr_order_entry.order_code', 'LIKE', '%'.$request->search.'%');
            }

            $orderLists = $orderLists->limit(intval($request->limit))->get();

            return collect($orderLists)->map(function($order) {
                $order->label = $order->order_code;
                $order->value = $order->order_id;

                return $order;
            });

        } catch (\Exception $e) {
            $data = [];
            $data['type'] = 'error';
            $data['message'] = $e->getMessage();

            return response()->json($data);
        }
    }

    public function getPoWithBuyerNOrder(Request $request)
    {
        if (!$request->has('buyer_id') && intval($request->buyer_id) == 0) {
            return response()->json(['message' => 'Please provide a buyer.', 'type' => 'error']);
        }

        try {
            $poLists = DB::table('mr_order_entry')
                ->select('mr_order_entry.order_id', 'mr_order_entry.order_code', 'mr_purchase_order.po_id', 'mr_purchase_order.po_no', 'mr_material_color.clr_name', 'mr_country.cnt_name')
                ->join('mr_purchase_order', 'mr_purchase_order.mr_order_entry_order_id', 'mr_order_entry.order_id')
                ->join('mr_material_color', 'mr_material_color.clr_id', 'mr_purchase_order.clr_id')
                ->join('mr_country', 'mr_country.cnt_id', 'mr_purchase_order.po_delivery_country');

            if ($request->has('order_id') && intval($request->order_id) > 0) {
                $poLists = $poLists->where('mr_order_entry.order_id', intval($request->order_id));
            }

            $poLists = $poLists->where('mr_buyer_b_id', intval($request->buyer_id));

            if ($request->has('search') && strlen($request->search) > 0) {
                $poLists = $poLists->where('mr_purchase_order.po_no', 'LIKE', '%'.$request->search.'%');
            }

            $poLists = $poLists->limit(intval($request->limit))->get();

            return collect($poLists)->map(function($po) {
                $po->label = $po->po_no . '-' . $po->clr_name . '-' . $po->cnt_name;
                $po->value = $po->po_id;

                return $po;
            });

        } catch (\Exception $e) {
            $data = [];
            $data['type'] = 'error';
            $data['message'] = $e->getMessage();

            return response()->json($data);
        }


    }

    public function issueJournal($journalInfo)
    {
        $data['type'] = 'success';
        try {
            $systemExchangeRates = $this->financeService->current_exchange_rate('USD');
            $exchangeRateId = $systemExchangeRates->id;
            $exchangeRate = $systemExchangeRates->rate;
            $total_amount = number_format($journalInfo['price'] * $exchangeRate, 2, '.', '');
            $json_details = $journalInfo['item_details'];
            $item_data = [];
            $json_data = (object)[
                'source_point' => $journalInfo['des'],
                'show_json_data' => 1,
                'details' => $json_details,
                'subject_id' => $journalInfo['master_id'],
                'subject_type' => 'mbm_store_inventory.st_issue',
            ];
            array_push($item_data, [
                'cost_centre_id' => 2,
                'chart_of_account_id' => $journalInfo['debit_account_id'],
                'debit' => $total_amount,
                'credit' => 0,
                'narration' => '',
                'type' => 'mbm_store_inventory.st_issue_details',
                'source' => $journalInfo['details_id'],
            ]);

            array_push($item_data, [
                'cost_centre_id' => 2,
                'chart_of_account_id' => $journalInfo['credit_account_id'],
                'debit' => 0,
                'credit' => $total_amount,
                'narration' => 'Item :: '.$journalInfo['item_name'],
                'type' => 'mbm_store_inventory.st_issue_details',
                'source' => $journalInfo['details_id']
            ]);
            $result = $this->financeService->saveLedgerEntries(5, date('Y-m-d H:i:s'), 1, '', $journalInfo['name'], $item_data, $exchangeRateId, 0, 0, 0, 0, $json_data);
            $data['message'] = 'Successfully journal created';
        } catch (\Exception $e) {
            $data['type'] = 'error';
            $data['message'] = $e->getMessage();
        }
        return $data;
    }

    public function getIssueNo($unitId)
    {
        $date = date('ymd');
        $getIssueNo = DB::table('mbm_store_inventory.st_issue')
            ->where('unit_id', $unitId)
            ->where('issue_date', date('Y-m-d'))
            ->orderBy('id', 'desc')
            ->pluck('issue_no')
            ->first();
        $no = $date.'-'.$unitId.'0001';
        if($getIssueNo != ''){
            $noExpl = explode('-', $getIssueNo);
            if(isset($noExpl[1])){
                $newNo = (int)$noExpl[1]+1;
                $no = $date.'-'.$newNo;
            }
        }
        return $this->checkIssueNoExists($no);
    }

    public function checkIssueNoExists($isseNo)
    {
        $checkIssueId = DB::table('mbm_store_inventory.st_issue')
            ->where('issue_no', $isseNo)
            ->exists();
        if(!$checkIssueId){
            return $isseNo;
        }else{
            $noExpl = explode('-', $isseNo);
            if(isset($noExpl[1])){
                $newNo = (int)$noExpl[1]+1;
                $isseNo = $noExpl[0].$newNo;
            }else{
                $isseNo = (int)$isseNo + 1;
            }
            return $this->checkIssueNoExists($isseNo);
        }
    }
}
