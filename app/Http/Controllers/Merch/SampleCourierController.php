<?php
namespace App\Http\Controllers\Merch;
use App\User;

use Auth;
use Illuminate\Support\Facades\File;
use App\Models\Merch\Style;
use Illuminate\Http\Request;
use App\Models\Merch\BomCosting;
use App\Models\Merch\OrderEntry;
use App\Models\Merch\TnaLibrary;
use App\Models\Merch\MrTnaAction;
use App\Models\Merch\Reservation;
use App\Models\GlobalSetting\Bank;
use Illuminate\Support\Facades\DB;
use App\Models\Merch\OperationCost;
use App\Http\Controllers\Controller;
use App\Models\GlobalSetting\Branch;
use App\Models\Merch\SampleShipment;
use App\Models\Merch\StyleSizeGroup;
use App\Models\Merch\BomOtherCosting;
use App\Models\Merch\MrPurchaseOrder;
use App\Models\Merch\MrSampleCourier;
use App\Models\Inventory\MrOrderEntry;
use App\Models\Merch\MrCommonApproval;
use App\Models\Commercial\ExportMaster;
use App\Models\BillTracking\BillReceive;
use App\Models\PmsModels\Accounts\Entry;
use App\Services\Finance\FinanceService;
use App\Models\Merch\OrderOperationNCost;
use App\Models\Merch\OrderBomOtherCosting;
use App\Models\BillTracking\BillReceiveFile;
use App\Models\Commercial\ExportChildPOInfo;

use App\Models\Merch\OrderBomCostingBooking;
use App\Models\PmsModels\Accounts\EntryItem;
use App\Models\Merch\MrSampleCourierChildBill;
use App\Models\PmsModels\Accounts\BankAccount;
use App\Models\BillTracking\BillReceiveHistory;
use App\Models\Commercial\Setup\ShippingCompany;
use App\Models\PmsModels\Accounts\ChequeBookPage;
use App\Models\PmsModels\Accounts\ChequeRegister;
use App\Services\BillTracking\BillTrackingService;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;
use App\Models\Merch\MrSampleCourierCarts;
use App\Notifications\BillReceive\BillSubmissionNotification;

class SampleCourierController extends Controller{

    public $financeService;
    protected $billTrackingService;

    public function __construct(BillTrackingService $billTrackingService, FinanceService $financeService){
        $this->financeService = $financeService;
        $this->billTrackingService = $billTrackingService;
    }

    protected const STATUS = [
        0 => 'Initial',
        1 => 'Sent to HOD',
        2 => 'HOD Rejected',
        3 => 'Sent to Merchant',
        4 => 'Merchant Rejected',
        5 => 'Sent to Audit',
        6 => 'Audit Rejected',
        7 => 'Sent to Finance',
        8 => 'Finance Rejected',
        9 => 'Finance Approved',
        10 => 'Sent Bill Reveiwer',
        11 => 'Bill Reviewer Accept',
        12 => 'Bill Reviewer Reject',
        13 => 'Audit Review',
        14 => 'Finance Reviewer',
        15 => 'Finance Rejected',
        16 => 'Complete',
        51 => 'Sent to CEO',
        52 => 'Sent to DMD',
        53 => 'Sent to Management'
    ];

    public function order_create(Request $request){
        // return $request->all();
        $input = $request->all();

        $data["type"] = "error";
        $data["stl_size_group"] = "";
        $input["created_by"] = auth()->user()->id;
        if (!isset($input["hr_unit_id"])) {
            $input["hr_unit_id"] = $input["unit_id"];
        } else {
            $input["unit_id"] = $input["hr_unit_id"];
        }

        if (!isset($input["b_id"])) {
            $input["b_id"] = $input["mr_buyer_b_id"];
        }

        // $input["mr_buyer_b_id"] = $input["b_id"];
        // check order month to pcd
        $checkPcd = date('Y-m-25', strtotime('-1 month', strtotime($input['order_year_month'].'-01')));
        /*if($checkPcd > $input['pcd']){
            $data['error_type'] = 'pcd';
            $data['message'] = 'Your PCD date must be at least or above '.$checkPcd.', based on the order month';
            return response()->json($data);
        }*/
        // check season / gender
        // if(!isset($request->mr_season_se_id) || (int)$request->mr_season_se_id  == 0){
        //     $data['message'] = 'This style season not found';
        //     return response()->json($data);
        // }
        DB::beginTransaction();
        try {
            $ordYearMonth = explode("-", $input["order_year_month"]);
            $input["order_month"] = $ordYearMonth[1];
            $input["order_year"] = $ordYearMonth[0];
            if($input["res_year_month"] == null || $input["res_year_month"] == ''){
                $input["res_year_month"] = $input['order_year_month'];
            }
            $resYearMonth = explode("-", $input["res_year_month"]);
            $input["res_month"] = $resYearMonth[1];
            $input["res_year"] = $resYearMonth[0];
            if(!is_numeric((int)$input["res_month"])){
                $input["res_month"] = $input["order_month"];
                $input["res_year"] = $input["order_year"];
            }

            $order = OrderEntry::getResIdWiseOrder($input["res_id"]);
            $orderQty = $order->sum ?? 0;
            // if ($input['order_type'] != '2') {
            //     $input["res_quantity"] = $input["res_quantity"] + $orderQty;
            //     // check reservation exists
            //     if(isset($request->new_prd_type_id) && $request->new_prd_type_id != ''){
            //         $input['prd_type_id'] = $request->new_prd_type_id;
            //     }
            //     $getRes = Reservation::checkReservationIdWise($input);
            //     // dd($getRes, $input);
            //     if ($getRes != null) {
            //         $input["res_id"] = $getRes->id;
            //         $up = Reservation::findOrFail($input["res_id"]);
            //         $up->update($input);
            //     } else {
            //         // create reservation
            //         $input["res_id"] = Reservation::create($input)->id;
            //     }
            // }

            // check & create order base on mr_style_stl_id
            if (
                $input["mr_style_stl_id"] == null ||
                $input["mr_style_stl_id"] == ""
            ) {
                DB::rollback();
                $data["message"] = "Style Not Found!";
                return response()->json($data);
            } else {
                // if ($input['order_type'] != '2') {
                //     $styleSizeGroup = StyleSizeGroup::getSizeGroupIdStyleWise(
                //         $input["mr_style_stl_id"]
                //     );
                //     if (!$styleSizeGroup) {
                //         DB::rollback();
                //         $data["stl_size_group"] = "not found";
                //         $data["message"] = "Size Group Not Found!";
                //         return response()->json($data);
                //     }
                // }
            }

            // check order qty > reservation qty
            // if ($input['order_type'] != '2') {
            //     if ($input["mr_buyer_b_id"] != '140' && $input["order_qty"] > $input["res_quantity"]) {
            //         DB::rollback();
            //         $data["message"] = "Order quantity can't be larger then Reservation Quantity!";
            //         return response()->json($data);
            //     }
            // }

            $input["bom_status"] = 0;
            $input["costing_status"] = 0;
            // order entry
            $input["order_code"] = make_order_number($input, $input["order_year"]);

            // if($input["mr_buyer_b_id"] == '68'){
            //     $checkOrder = OrderEntry::getCheckOrderExistsLevis($input);
            // }else{
            //     $checkOrder = OrderEntry::getCheckOrderExists($input);
            // }

            // dd($checkOrder);
            // if ($checkOrder == true) {
            //     DB::rollback();
            //     $data["message"] = "Order Already Exists";
            //     return response()->json($data);
            // }

            $style = Style::find($input["mr_style_stl_id"]);
            $input["mr_team_id"] = $style->mr_team_id ?? null;
            // if ($input['order_type'] == '2') {
            //     $input['costing_status'] = 1;
            //     $input['bom_status'] = 1;
            // }

            $order = OrderEntry::create($input);
            $orderId = $order->order_id;

            $tna_libraries = TnaLibrary::whereBetween("id", [2, 11])->get();
            $order_tna_actions = [];
            if (!$tna_libraries->isEmpty() && $orderId) {
                foreach ($tna_libraries as $value) {
                    $order_tna_actions[] = [
                        "tna_action_id" => $orderId,
                        "tna_action_type" => 2,
                        "mr_tna_library_id" => $value->id,
                        "created_by" => auth()->user()->id,
                        "created_at" => date("Y-m-d H:i:s"),
                    ];
                }
                if (count($order_tna_actions) > 0) {
                    MrTnaAction::insert($order_tna_actions);
                }
            }

            // style BOM & Costing
            $stlBomCosting = BomCosting::getStyleWiseItem(
                $input["mr_style_stl_id"],
                "all"
            );
            $order_qty = $input['order_qty'];
            // Order BOM create
            $orderBOMCosting = collect($stlBomCosting)->map(function ($q) use (
                $orderId, $order_qty, $input
            ) {
                $bomNCosting = collect($q)->toArray();
                $bomNCosting["stl_bom_id"] = $bomNCosting["id"];
                $extraPer = ($q->consumption * $bomNCosting['extra_percent'])??0;
                if($extraPer > 0){
                    $extraQty = ($extraPer/100)??0;
                    $extra_qty = number_format((float)$extraQty, 4, '.', '');
                }else{
                    $extra_qty = 0;
                }
                $unit_consumption = number_format((float)$extra_qty + $bomNCosting['consumption'], 4, '.', '');
                $bomNCosting['precost_req_qty'] = number_format((float)$unit_consumption * $order_qty, 4, '.', '');
                $bomNCosting['garments_qty'] = $order_qty;
                $bomNCosting["order_id"] = $orderId;
                $bomNCosting["created_by"] = auth()->user()->id;
                unset($bomNCosting["id"]);
                return $bomNCosting;
            });
            OrderBomCostingBooking::insert($orderBOMCosting->toArray());
            // style Special operation
            $getStlSP = OperationCost::getStyleIdWiseSpOperationInfo(
                $input["mr_style_stl_id"],
                2
            )->toArray();

            // order Special operation create
            $orderSP = collect($getStlSP)->map(function ($q) use (
                $input,
                $orderId
            ) {
                $sp = collect($q)->toArray();
                $sp["mr_order_entry_order_id"] = $orderId;
                unset($sp["style_op_id"]);
                return $sp;
            });
            OrderOperationNCost::insert($orderSP->toArray());
            // style other costing
            $styleOtherCosting = BomOtherCosting::getStyleIdWiseStyleOtherCosting(
                $input["mr_style_stl_id"]
            );
            // order other costing create
            $ordOtherCosting = collect($styleOtherCosting)->toArray();
            $ordOtherCosting["mr_order_entry_order_id"] = $orderId;
            unset($ordOtherCosting["id"]);
            OrderBomOtherCosting::insert($ordOtherCosting);
            // check/update/style product type
            if(isset($request->new_prd_type_id) && isset($request->new_gmt_id)){
                // update style
                Style::where("stl_id", $request->mr_style_stl_id)->update([
                    "stl_type" => "Bulk",
                    "prd_type_id" => $request->new_prd_type_id,
                    "gmt_id" => $request->new_gmt_id,
                ]);
                // update reservation
                $resUp = Reservation::findOrFail($input["res_id"]);
                $resUp->update(['prd_type_id'=>$request->new_prd_type_id]);
                // update oracle style
                // if(config('app.env') != 'local'){
                //     $this->styleService->styleOrcStore($request->mr_style_stl_id);
                // }
            }else{
                Style::where("stl_id", $request->mr_style_stl_id)->update([
                    "stl_type" => "Bulk",
                ]);
            }

            // order oracle store
            // if(config('app.env') != 'local' && (float)$request->stl_sewing_smv > 0){
            //     $this->orderOrcStore($request->mr_style_stl_id, $orderId);
            // }
            // if (isset($input['order_type']) && $input['order_type'] == '2') {
            //     $mr_order_size_qty =[];
            //     if(isset($input['size_qty'])){
            //         foreach ($input['size_qty'] as $sKey => $sValue) {
            //             if (!isset($sValue) || $sValue == '0') {
            //                 continue;
            //             }
            //             $mr_order_size_qty[]=[
            //                 'order_id' => $orderId,
            //                 'mr_product_size_id' => $sKey,
            //                 'quantity' => $sValue,
            //             ];
            //         }
            //     }

            //     if(!empty($mr_order_size_qty)){
            //         DB::table('mr_order_size_qty')->insert($mr_order_size_qty);
            //     }
            //     if(!empty($input['sales_contract'])){
            //         $sales_contact_amend = DB::table('cm_sales_contract_amend')->where('cm_sales_contract_id',$input['sales_contract'])->orderByDesc('amend_no')->first();

            //         if($sales_contact_amend)
            //         {
            //             // $contract_qty = $sales_contact_amend->contract_qty + $input['order_qty'];
            //             // DB::table('cm_sales_contract_amend')->where('id',$sales_contact_amend->id)->update(['contract_qty'=>$contract_qty]);
            //             DB::table('cm_sales_contract_order')->insert([
            //                 'cm_sales_contract_id'=>$input['sales_contract'],
            //                 'mr_order_entry_order_id' => $orderId,
            //                 'order_qty' => $input['order_qty'],
            //                 'stl_no' => $style->stl_no,
            //                 'order_no' => $order->order_code,
            //                 'order_fob' => 0,
            //                 'additional_cost' =>0,
            //                 'contract_fob' => 0,
            //                 'contract_value' => 0,
            //                 'cm_sales_contract_amend_id' => $sales_contact_amend->id,
            //                 'destination' => '',
            //                 'stl_id' => $input['mr_style_stl_id'],
            //                 'fabric_article_id' => '',
            //                 'fabric_art_name' => '',
            //                 'fabric_supplier_id' => '',
            //                 'fabric_supplier' => '',
            //                 'order_exfactory_date' => '',
            //                 'po_info' => '',
            //                 'stl_garment_description' => '',
            //                 'order_type'=> 2,
            //             ]);

            //             // dd($sales_contact_amend,DB::table('cm_sales_contract_amend')->where('id',$sales_contact_amend->id)->first());
            //         }

            //     }
            // }
            // $this->logFileWrite("Order Data Saved", $orderId);

            DB::commit();
            $data['message'] = "Order Entry Successfully.";
            $data['type'] = 'success';
            // if ($input['order_type'] == '2') {
            //     $data['url'] = url("/merch/order-tracking/create?order_id=$orderId&type=sample");
            // }else{
                // $data['url'] = url("/merch/orders?view=$orderId");
                $data['url'] = url("merch/sample/create");
           // }
            return response()->json($data);
        } catch (\Exception $e) {
            DB::rollback();
            $bug = $e->getMessage();
            $data["type"] = "error";
            $data["message"] = $bug;
            return response()->json($data);
        }
    }

    public function new_order(Request $request){
        if (isset($request->stl_id) && $request->stl_id != "") {
            //$orders = MrOrderEntry::with(['purchaseOrder'])->where('mr_style_stl_id', $request->stl_id)->get();
            $style = Style::getStyleIdWiseStyleInfo($request->stl_id, ["stl_id","stl_no","prd_type_id","mr_season_se_id","stl_year","mr_brand_br_id","mr_buyer_b_id","unit_id","stl_product_name","stl_smv", "gmt_id"]);

            $season = season_by_id();
            $productType = product_type_by_id();
            $garmentsType = garment_type_by_id();
            $brand = brand_by_id();
            //$unitList = unit_by_id();
            $unitList = collect(unit_by_id())
                ->whereNotIn('hr_unit_id', [4,5,9])
                ->pluck("hr_unit_name", "hr_unit_id")
                ->toArray();
            $prodUnitList = DB::table('hr_unit')
                ->whereIn('hr_unit_id', [1,2,3,8,17,16,18,19])
                ->pluck("hr_unit_name", "hr_unit_id")
                ->toArray();

            $buyerList = buyer_by_id();

            $sales_contracts = DB::table('cm_sales_contract')->select('id','lc_contract_no')->where('mr_buyer_b_id',$style->mr_buyer_b_id)->get();
            $contractId = collect($sales_contracts)->last()->id??'';


            $styleSizeGroup = DB::table('mr_stl_size_group as a')
                ->leftJoin('mr_product_size as b', 'a.mr_product_size_group_id', 'b.mr_product_size_group_id')
                ->where('a.mr_style_stl_id', $request->stl_id)
                ->select('b.*')->get();
            $styleSizeGroupFound = 'found';
            if($styleSizeGroup->count()==0){
                $styleSizeGroupFound = 'not_found';
            }
            $upPrdType = collect($productType)->where('status', 1)->pluck('prd_type_name', 'prd_type_id');
            // $upGmType = collect($garmentsType)->where('status', 1);
            $input['b_id'] = $style->mr_buyer_b_id;
            $input['mr_season_se_id'] = $style->mr_season_se_id;
            $order_code = make_order_number($input, date('Y'));
            return view("merch.sample-courier.order-create", compact("style","season","productType","brand","unitList","buyerList","styleSizeGroup","styleSizeGroupFound","sales_contracts",'contractId', "garmentsType", "upPrdType", "prodUnitList", "order_code"));
        }
        return view("merch.sample-courier.order-create");
    }

    public function courier_bill_settlement(Request $e){

        $error = false;
        $msg = "";
        //DB::beginTransaction();
        try {

            $rate = getExchangeRates(1, date('Y-m-d'), date('H:i:s'));
            $exchangeRateId = isset($rate['rate']->id) ? $rate['rate']->id : false;

            $accountDefaultSettings = accountDefaultSettings();
            $courier = ShippingCompany::find($e->courier_id);
            $cost_center = '';
            for($i = 0; $i < count($e->payment_id); $i++) {
                $qry = MrSampleCourier::find($e->payment_id[$i]);
                $qry->payment_status = 1;
                $qry->status = 9;
                $qry->save();

                $cost_center = $qry->cost_center_id;
                MrCommonApproval::where('subject_id', $e->payment_id[$i])->where('approval_name', 'sample_courier')->where('status', 0)->update([
                    'status' => 1,
                    'causer_id' =>  auth()->user()->id,
                    'updated_by' => auth()->user()->id
                ]);
            }

            if($e->payment_type == 'Cash'){
                $credit_account = $accountDefaultSettings['cash_in_hand_account'];
            }elseif($e->payment_type == 'Cheque'){
                $bankAccount = BankAccount::find($e->bank_account_id);
                $credit_account = $bankAccount->chart_of_account_id ? $bankAccount->chart_of_account_id : $accountDefaultSettings['bank_account'];
            }elseif ($e->payment_type == 'Cash & Cheque') {
                $cash_account = $accountDefaultSettings['cash_in_hand_account'];
                $bankAccount = BankAccount::find($e->bank_account_id);
                $bank_account = $bankAccount->chart_of_account_id ? $bankAccount->chart_of_account_id : $accountDefaultSettings['bank_account'];
            }

            $json_data = (object)[
                'source_point' => 'COURIER ('.$courier->short_name.') BILL PAYMENT',
                'show_json_data' => 1,
                'details' => [
                    ['key'=> 'COURIER','value'=> $courier->short_name],
                    ['key'=> 'BILL TYPE','value'=> 'Courier Bill'],
                    ['key'=> 'BILL NO.','value'=> implode(', ', collect($courier->id)->pluck('invoice_number')->unique()->filter()->all())],
                    ['key'=> 'AMOUNT','value'=> 'BDT '.$e->total_amount],
                    ['key'=> 'DATE','value'=> date('d-M-Y h:i:s A')],
                ],
                'subject_id' => $e->courier_id,
                'subject_type' => 'courier-bill-payment'
            ];

            if($e->payment_type == 'Cash & Cheque'){
                if($e->cash_amount > 0 && $e->cheque_amount > 0){
                    $items[] = [
                        'cost_centre_id' => $cost_center,
                        'chart_of_account_id' => $courier->payable_account_id,
                        'debit' => $e->total_amount,
                        'credit' => 0,
                        'narration' => 'Courier Bill Payment :: Courier - '. $courier->short_name,
                        'type' => 'courier-bill-payment',
                        'source' => $courier->payable_account_id
                    ];

                    $items[] = [
                        'cost_centre_id' => $cost_center,
                        'chart_of_account_id' => $cash_account,
                        'debit' => 0,
                        'credit' => $e->cash_amount,
                        'narration' => 'Courier Bill Payment :: Cash Credit',
                        'type' => 'courier-bill-payment',
                        'source' => $courier->payable_account_id
                    ];
                    $items[] = [
                        'cost_centre_id' => $cost_center,
                        'chart_of_account_id' => $bank_account,
                        'debit' => 0,
                        'credit' => $e->cheque_amount,
                        'narration' => 'Courier Bill Payment :: Bank Credit',
                        'type' => 'courier-bill-payment',
                        'source' => $courier->payable_account_id
                    ];
                }else{
                    DB::rollback();

                    $error = true;
                    $msg = 'Cash and cheque amount must be greater than 0';

                    // return response()->json([
                    //     'success' => false,
                    //     'message' => 'Cash and cheque amount must be greater than 0'
                    // ]);
                }
            }else{
                $items[] = [
                    'cost_centre_id' => $cost_center,
                    'chart_of_account_id' => $courier->payable_account_id, //5020214 - Courier Charge (Export),
                    'debit' => $e->total_amount,
                    'credit' => 0,
                    'narration' => 'Courier Bill Payment :: Courier - '. $courier->short_name,
                    'type' => 'courier-bill-payment',
                    'source' => $courier->payable_account_id
                ];

                $items[] = [
                    'cost_centre_id' => $cost_center,
                    'chart_of_account_id' => $credit_account,
                    'debit' => 0,
                    'credit' => $e->total_amount,
                    'narration' => 'Courier Bill Payment ::  '.($e->payment_type == 'Cheque' ? 'Bank' : 'Cash').' Credit',
                    'type' => 'courier-bill-payment',
                    'source' => $courier->payable_account_id
                ];
            }

            $json_data->details[] = ['key'=> 'PAID AMOUNT','value'=> ($e->total_amount)];
            $json_data->details[] = ['key'=> 'DATE','value'=> date('d-M-Y',strtotime($e->date))];

            // return response()->json([
            //     'error' => $error,
            //     'msg' => $items
            // ]);

            if(collect($items)->sum('debit') == collect($items)->sum('credit')){

                $journal = saveLedgerEntries(4, date('Y-m-d',strtotime($e->date)), 1, '', 'Courier ('.$courier->short_name.') Bill Payment', $items,  $exchangeRateId, 0, 0, 0, '',$json_data);
                // dd($journal['entry']->id);
                if($journal['success'] == true){
                    $data['entry'][] = $journal['entry']->id;

                    if(in_array($e->payment_type,['Cheque','Cash & Cheque'])){
                        // $cheque_book_page = DB::table('pms.cheque_book_pages as cbp')
                        // ->join('pms.cheque_books as cb','cbp.cheque_book_id','cb.id')
                        // ->where('cb.bank_account_id',$e->bank_account_id)
                        // ->whereNull('cbp.entry_id')
                        // ->where('cb.status',1)
                        // ->select('cbp.id')
                        // ->orderBy('cbp.id','asc')
                        // ->first();
                        $cheque_book_page = DB::table('pms.cheque_book_pages as cbp')
                            ->join('pms.cheque_books as cb','cbp.cheque_book_id','cb.id')
                            ->leftJoin('pms.cheque_registers as cr','cbp.id','cr.cheque_book_page_id')
                            ->where('cb.bank_account_id',$e->bank_account_id)
                            ->where('cbp.is_damaged','<>',1)
                            ->whereNull('cr.id')
                            ->select('cbp.*')
                            ->orderBy('cbp.id','asc')
                            ->first();
                        if($cheque_book_page){
                            $cheque_register = ChequeRegister::create([
                                'bank_account_id' => $e->bank_account_id,
                                'entry_id' =>  $journal['entry']->id,
                                'supplier_ledger_id' => null,
                                'cheque_number' => null,
                                'cheque_date' => $e->date ? date('Y-m-d',strtotime($e->date)) : date('Y-m-d'),
                                'source' => 'payment',
                                'type' => $e->cheque_type == 'Cash' ? 'cash' : 'cheque',
                                'debit_credit' => 'C',
                                'amount' => $e->payment_type == 'Cheque' ? $e->total_amount : $e->cheque_amount,
                                'narration' => $e->notes,
                                'cheque_book_page_id' => $cheque_book_page->id,
                                'subject_type' => 'App\Models\Commercial\Setup\ShippingCompany',
                                'subject_id' => $e->courier_id,
                            ]);

                            if($cheque_register){
                                $cbp = ChequeBookPage::find($cheque_book_page->id);
                                $cbp->entry_id = $journal['entry']->id;
                                $cbp->save();

                                @EntryItem::where('chart_of_account_id', $bankAccount->chart_of_account_id)->whereEntryId($journal['entry']->id)->update([
                                    'narration' => 'Courier Bill Payment :: Bank Credit - Cheque Number: '.$cbp->page_number
                                ]);
                            } else {
                                DB::rollBack();
                                $error = true;
                                $msg = 'Failed to register cheque book';
                                //return $data;
                            }
                        }else{
                            DB::rollBack();
                            $error = true;
                            $msg = 'No cheque book page available for this bank. Please add a new cheque book.';
                            //return $data;
                        }
                    }
                }
            }

        } catch (\Throwable $th) {
            DB::rollback();
            $msg = $th->getMessage();
        }

        return response()->json([
            'error' => $error,
            'msg' => $msg,
            'back' => url()->previous()
        ]);
    }

    public function courier_payments($id = null){
        $data['couriers'] = $this->get_couriers();
        $data['qry'] = [];
        $data['id'] = $id;
        if($id){

            $data['cheque_types'] = ['A/C Payee','Cash'];
            $data['payments_types'] = ['Cash','Cheque','Cash & Cheque'];
            $data['bank_accounts'] = collect(BankAccount::with([
                'currency','unit','chequeBooks.pages'
            ])
            ->whereHas('chequeBooks.pages')
            ->orderBy('id','desc')
            ->get())->map(function($q){
                $cheque_book_pages = collect($q->chequeBooks)->map(function($c){
                    return collect($c->pages)->whereNull('entry_id')->count();
                })->sum();
                return (Object)[
                    'id' => $q->id,
                    'name' => $q->bank_name.' ('.$q->number.') ['.$q->unit->hr_unit_short_name.'] [Cheque Book Pages: '.$cheque_book_pages.']'
                ];
            })->values();

            $qry = DB::table('mr_sample_courier as msc')
            ->leftJoin('hr_unit as unit', 'unit.hr_unit_id', 'msc.shipper_id')
            ->leftJoin('mr_buyer as buyer', 'buyer.b_id', 'msc.receiver_id')
            ->leftJoin('mr_order_entry as moe', 'moe.order_id', 'msc.order_details')
            ->leftJoin('mr_style as mst', 'mst.stl_id', 'moe.mr_style_stl_id')
            ->leftJoin('buyer_addresses as ba', 'ba.id', 'msc.destination_id')
            ->leftJoin('mr_country as mc', 'mc.cnt_id', 'ba.country_id')
            ->leftJoin('mbmcomm.setup_shipping_company_name as scsn', 'scsn.id', 'msc.courier_company_id')
            ->select(
                'msc.*',
                'unit.hr_unit_short_name as unit',
                'buyer.b_shortname as buyer',
                'moe.order_code',
                'mst.stl_no',
                'ba.address',
                'mc.cnt_name as country',
                'scsn.short_name as courier'
            )
            ->whereIn('msc.status', [8, 9])
            ->whereIn('msc.payment_status', [0, 1])
            //->whereIn('mca.notified_id', [Auth::id()])
            ->when(auth()->user()->canany(['Courier Document Finance Settlement']),function($q){
                $q->whereIn('msc.shipper_id',auth()->user()->unit_permissions());
            })
            ->where('msc.courier_company_id', $id);
            $data['qry'] = $qry->get();
        }
        return view('merch.sample-courier.payment-list', $data);
    }

    //sample courier approval list
    public function courier_document_approval_list(){
        $spid = $data['spid'] = isset($_GET['spid']) ? $_GET['spid'] : '';
        $rcid = $data['rcid'] = isset($_GET['rcid']) ? $_GET['rcid'] : '';
        $ccid = $data['ccid'] = isset($_GET['ccid']) ? $_GET['ccid'] : '';
        $wbno = $data['wbno'] = isset($_GET['wbno']) ? $_GET['wbno'] : '';

        $data['couriers'] = $this->get_couriers();
        $data['units']  = unit_by_id()->values();
        $data['buyers'] = buyer_by_id();
        $data['reset'] = '';

        $qry = DB::table('mr_sample_courier as msc')
        ->join('mr_common_approval as mca', 'msc.id', 'mca.subject_id')
        ->join('hr_unit as unit', 'unit.hr_unit_id', 'msc.shipper_id')
        ->join('mr_buyer as buyer', 'buyer.b_id', 'msc.receiver_id')
        ->join('mr_country as mc', 'mc.cnt_id', 'msc.destination_id')
        ->join('mbmcomm.setup_shipping_company_name as scsn', 'scsn.id', 'msc.courier_company_id')
        ->join('users as u', 'u.id', 'msc.created_by')
        ->leftJoin('buyer_addresses as ba', 'ba.id', 'msc.destination_id')
        ->select(
            'msc.*',
            'mca.id as mca_id',
            'unit.hr_unit_name as shipper',
            'buyer.b_name as buyer',
            'ba.address',
            'mc.cnt_name as country',
            'mca.comment',
            'mca.status as mca_status',
            'mca.notified_id',
            'scsn.short_name as courier',
            'u.name as created_by',
            'u.associate_id'
        )
        ->where('mca.status', 0)
        ->where('mca.permission', 'Courier Document HOD')
        ->whereRaw('FIND_IN_SET('. auth()->user()->id .', notified_id)');

        if($spid){
            $data['reset'] = 1;
            $qry = $qry->where('msc.shipper_id', $spid);
        }

        if($rcid){
            $data['reset'] = 1;
            $qry = $qry->where('msc.receiver_id', $rcid);
        }

        if($ccid){
            $data['reset'] = 1;
            $qry = $qry->where('msc.courier_company_id', $ccid);
        }

        if($wbno){
            $data['reset'] = 1;
            $qry = $qry->where('msc.way_bill_number', $wbno);
        }

        $data['qry'] = $qry->latest()->get();
        return view('merch.sample-courier.approval-list', $data);
    }

    public function courier_document_bill(){
        $data['title'] = 'Courier Document Bill List';
        $data['reset'] = '';
        $spid = $data['spid'] = isset($_GET['spid']) ? $_GET['spid'] : '';
        $rcid = $data['rcid'] = isset($_GET['rcid']) ? $_GET['rcid'] : '';
        $ccid = $data['ccid'] = isset($_GET['ccid']) ? $_GET['ccid'] : '';
        $wbno = $data['wbno'] = isset($_GET['wbno']) ? $_GET['wbno'] : '';

        $data['couriers'] = $this->get_couriers();
        $data['units']  = unit_by_id()->values();
        $data['buyers'] = buyer_by_id();

        $qry = BillReceive::where('bill_receive_type', 115)->latest()->get();
        $arr = [];
        foreach($qry as $ftc){
            $buyers = $ftc->json_data ? json_decode($ftc->json_data) : [];
            $buyer_name = "";
            if(count($buyers) > 0){
                foreach($buyers as $k => $buyer){
                    if($k == 0){
                        $buyer_name = @$buyer->value;
                    }
                }    
            }

            $arr[] = (object) [
                'id' => $ftc->id,
                'unit' => $ftc->unit->hr_unit_short_name,
                'amount' => $ftc->amount,
                'invoice_no' => $ftc->invoice_no,
                'date' => $ftc->bill_of_date,
                'status' => self::STATUS[$ftc->status],
                'generated_by' => $ftc->submitted_by->name.' <br>('.$ftc->submitted_by->associate_id.')',
                'supplier' => $ftc->supplier ? $ftc->supplier->ship_company_name : '', //.' ('.$ftc->supplier->short_name.')' : '',
                'files' => $ftc->bill_receive_file,
                'buyer' => $buyer_name
            ];
        }

        $data['qry'] = $arr;
        //return $arr;
        return view('merch.sample-courier.document-bill-list', $data);

        $spid = $data['spid'] = isset($_GET['spid']) ? $_GET['spid'] : '';
        $rcid = $data['rcid'] = isset($_GET['rcid']) ? $_GET['rcid'] : '';
        $ccid = $data['ccid'] = isset($_GET['ccid']) ? $_GET['ccid'] : '';
        $wbno = $data['wbno'] = isset($_GET['wbno']) ? $_GET['wbno'] : '';
        $data['reset'] = '';

        $data['title'] = 'Courier Document Bill List';
        $qry = DB::table('mr_sample_courier as msc')
        ->leftJoin('hr_unit as unit', 'unit.hr_unit_id', 'msc.shipper_id')
        ->leftJoin('mr_buyer as buyer', 'buyer.b_id', 'msc.receiver_id')
        ->leftJoin('mr_order_entry as moe', 'moe.order_id', 'msc.order_details')
        ->leftJoin('mr_style as mst', 'mst.stl_id', 'moe.mr_style_stl_id')
        ->leftJoin('buyer_addresses as ba', 'ba.id', 'msc.destination_id')
        ->leftJoin('mr_country as mc', 'mc.cnt_id', 'msc.destination_id')
        ->leftJoin('mbmcomm.setup_shipping_company_name as scsn', 'scsn.id', 'msc.courier_company_id')
        ->select(
            'msc.*',
            'unit.hr_unit_short_name as shipper',
            'buyer.b_shortname as buyer',
            'moe.order_code',
            'mst.stl_no',
            'ba.address',
            'mc.cnt_name as country',
            'scsn.short_name as courier'
        );

        if($spid){
            $data['reset'] = 1;
            $qry = $qry->where('msc.shipper_id', $spid);
        }

        if($rcid){
            $data['reset'] = 1;
            $qry = $qry->where('msc.receiver_id', $rcid);
        }

        if($ccid){
            $data['reset'] = 1;
            $qry = $qry->where('msc.courier_company_id', $ccid);
        }

        if($wbno){
            $data['reset'] = 1;
            $qry = $qry->where('msc.way_bill_number', $wbno);
        }

        $qry = $qry->when(auth()->user()->canany(['Courier Document Finance Bill Submission']),function($q){
            $q->whereIn('msc.shipper_id', auth()->user()->unit_permissions());
        });
        $data['qry'] = $qry->latest()->get();
        return view('merch.sample-courier.document-bill-list', $data);
    }

    public function getSampleCourierWaybills($id){
        $qry = BillReceive::with([
            'sample_courier_bills',
            'sample_courier_bills.sample_courier',
            'sample_courier_bills.sample_courier.shipper',
            'sample_courier_bills.sample_courier.receiver',
            'sample_courier_bills.sample_courier.destination'
        ])->find($id);
        $invoice_no = $qry->invoice_no;
        $files = '';
        foreach($qry->bill_receive_file as $file){
            $files .= "<a href='". url($file->file_path) ."'>".$file->file_name."</a>, ";
        }
        $arr['info'] = [
            'inv_no' => $qry->invoice_no,
            'inv_val' => $qry->amount,
            'inv_unit' => $qry->unit->hr_unit_name,
            'bill_date' => $qry->bill_of_date,
            'inv_supplier' => $qry->supplier ? $qry->supplier->ship_company_name : '',
            'inv_created_at' => date('M d, Y h:i A', strtotime($qry->created_at)),
            'files' => $files,
            'submitted_by' => $qry->submitted_by->name.'<br>('.$qry->submitted_by->associate_id.')',
            'remarks' => $qry->remarks
        ];
        $arr['data'] = [];
        if(count($qry->sample_courier_bills) > 0){
            foreach($qry->sample_courier_bills as $ftc){
                $arr['data'][] = [
                    'wbn' => $ftc->sample_courier->way_bill_number,
                    'shipper' => $ftc->sample_courier->shipper->hr_unit_short_name,
                    'receiver' => $ftc->sample_courier->receiver->b_name,
                    'destination' => $ftc->sample_courier->destination->cnt_name,
                    'weight' => $ftc->weight,
                    'rate' => number_format($ftc->rate,2),
                    'total' => number_format($ftc->total_amount,2)
                ];
            }
        } else {
            $qry2 = MrSampleCourier::with(['shipper', 'receiver', 'destination'])->select(
                'id', 'shipper_id', 'receiver_id', 'destination_id', 'way_bill_number', 'courier_company_id', 'created_by', 'order_json_data',
                'weight', 'rate'
            )->whereInvoiceNumber($invoice_no)->get();
            //dd($qry2);
            foreach($qry2 as $ftc){
                $arr['data'][] = [
                    'wbn' => $ftc->way_bill_number,
                    'shipper' => $ftc->shipper->hr_unit_short_name,
                    'receiver' => $ftc->receiver->b_name,
                    'destination' => $ftc->destination->cnt_name,
                    'weight' => $ftc->weight,
                    'rate' => number_format($ftc->rate,2),
                    'total' => number_format($ftc->weight*$ftc->rate,2)
                ];
            }
        }
        //return $arr['data'];
        $arr['total_wt'] = collect($arr['data'])->sum('weight');
        $arr['total_amount'] = number_format(collect($arr['data'])->sum('total'), 2);
        return $arr;
    }

    public function courier_document_bill_submit(Request $e){
        //dd($e->all());
        $error = true;
        $msg = 'Error: ';
        $back = url()->previous();

        $wb_json_data = [];
        $cost_center_id = $nextProcess = "";
        $users = [];
        for($pb = 0; $pb < count($e->way_bill_id); $pb++){
            $approval = MrCommonApproval::with('process_details')->where('subject_id', $e->way_bill_id[$pb])->where('permission', 'Courier Document Finance Bill Submission')->where('status', 0)->where('stage_status', 2);

            $approval = MrCommonApproval::with('process_details')->findOrFail($approval->first()->id);
            $approval->update([
                //'status' => 1,
                'causer_id' =>  auth()->user()->id,
                'updated_by' => auth()->user()->id
            ]);

            $getProcess = MrSampleCourier::getCourierDocumentProcess();
            $approvalProcess = collect($getProcess->active_process)->keyBy('permission');
            $approvalProcessKeys = array_keys($approvalProcess->toArray());

            //if($approval->status == 1){
                $notification_data = [];

                $nextPermission = $approvalProcessKeys[array_search($approval['process_details']['permission'],$approvalProcessKeys)+1];
                $nextProcess = $approvalProcess[$nextPermission];
                //$qry->status = 4;

                $pbdt = MrSampleCourier::find($e->way_bill_id[$pb]);
                $pbdt->status           = 4;
                $pbdt->invoice_number   = $e->invoice_number;
                $pbdt->invoice_date     = $e->invoice_date;
                $pbdt->weight           = $pbdt->weight + $e->weight[$pb];
                $pbdt->rate             = $e->rate[$pb];
                $pbdt->total_price      = $pbdt->total_price + $e->total_price[$pb];
                $pbdt->currency_id      = $e->currency_id;
                $pbdt->save();
                $cost_center_id = $pbdt->cost_center_id;

                $wb_json_data[] = [
                    ['key' => 'Buyer', 'value' => $e->buyer[$pb]],
                    ['key' => 'Destination', 'value' => $e->country[$pb]],
                    ['key' => 'Way Bill Number', 'value' => $pbdt->way_bill_number],
                    ['key' => 'Order Code', 'value' => $pbdt->order_details],
                    ['key' => 'Weight', 'value' => $pbdt->weight],
                    ['key' => 'Rate', 'value' => $pbdt->rate],
                    ['key' => 'Total Price', 'value' => $pbdt->total_price]
                ];
            //}
        }

        //process bill receive module
        //$courier = ShippingCompany::find($e->doc_sub_courier_id);
        $billReceive = [
            'code'              => 'BL'.date('ymdHis'),
            'invoice_no'        => $e->invoice_number,
            'bill_receive_type' => 115,
            'department_id'     => auth()->user()->employee->as_department_id,
            'amount'            => $e->invoice_amount,
            'status'            => 5,
            'remarks'           => $e->comment,
            'currency'          => $e->currency_id ? $e->currency_id : 2,
            'cost_center'       => $cost_center_id,
            'unit_id'           => $e->doc_sub_unit_id,
            'supplier_id'       => $e->doc_sub_courier_id,
            //'supplier_name'     => $courier->short_name,
            'supplier_type'     => 'App\Models\Commercial\Setup\ShippingCompany',
            'bill_of_date'      => $e->doc_sub_invoice_date ? $e->doc_sub_invoice_date : date('Y-m-d'),
            'created_by'        => auth()->user()->id,
            'author_id'         => auth()->user()->id,
            'subject_type'      => 'App\Models\Merch\MrSampleCourier',
            'json_data'         => json_encode($wb_json_data)
        ];

        $result = BillReceive::create($billReceive);

        for($cb = 0; $cb < count($e->way_bill_id); $cb++){
            if(isset($e->way_bill_id[$cb])){
                DB::table('mr_sample_courier_child_bills')->insert([
                    'mr_sample_courier_id' => $e->way_bill_id[$cb],
                    'weight' => $e->weight[$cb],
                    'rate' => $e->rate[$cb],
                    'total_amount' => $e->total_price[$cb],
                    'created_by' => auth()->user()->id,
                    'bill_receive_id' => $result->id,
                    'created_at' => now()
                ]);    
            }

            // $pbdt = new MrSampleCourierChildBill;
            // $pbdt->mr_sample_courier_id = $e->way_bill_id[$cb];
            // $pbdt->weight           = $e->weight[$pb];
            // $pbdt->rate             = $e->rate[$pb];
            // $pbdt->total_amount     = $e->total_price[$pb];
            // $pbdt->created_by       = auth()->user()->id;
            // $pbdt->bill_receive_id  = $result->id;
            // $pbdt->save();
        }

        BillReceiveHistory::create([
            'bill_recieve_id' => $result->id,
            'status' => 0,
            'receive_status' => 0,
            'comment' => 'New Bill Created',
            'date' => date('Y-m-d'),
            'created_by' => auth()->user()->id
        ]);

        //below line has been hide as it will make payable in the time of audit stage
        //$this->billTrackingService->payable_create_journal($result);
        // if($journal['status'] == false)
        // {
        //     $data['type'] = 'error';
        //     $data['message'] = $journal['message'];
        //     DB::rollback();
        //     return response()->json($data);
        // }

        $path = 'assets/files/BillTracking/BillReceive/' . date('ymdHis') . '/';
        if (!is_dir($path)) {
            mkdir($path, 0755, true);
        }
        if($e->file('invoice_file')){
            $ext = $e->invoice_file->getClientOriginalExtension();
            $filename = uniqid() .'.'. $ext;

            $e->invoice_file->move(public_path($path), $filename);
            $dir = $path . $filename;
            $bill_receive_file[] = [
                'bill_receive_id' => $result->id,
                'file_path' => $dir,
                'file_name' => preg_replace('/[^a-zA-Z0-9.]/','-', $e->invoice_file->getClientOriginalName()),
                'extension' => $ext
            ];

            DB::table('mbm_bt.bill_receive_file')->insert($bill_receive_file);
            if(DB::table('mbm_bt.bill_receive_file')->where('bill_receive_id',$result->id)->count() > 0){
                BillReceive::findOrFail($result->id)->update(['file_path' => 1]);
            }
        }

        $comment = 'Bill Submitted and Sent For Audit';
        if($nextProcess != null){
            $approve_data_exist = !MrCommonApproval::where('approval_name', 'bill_approval')
            ->where('permission', $nextProcess['permission'])
            ->where('status', 0)
            ->where('subject_id', $result->id)
            ->exists();

            if($approve_data_exist){
                $users =  User::permission($nextProcess['permission'])->get();
                $approval = array(
                    'process_id' => $nextProcess['id'],
                    'approval_name' => 'bill_approval',
                    'description' => $comment,
                    'subject_type' => 'App\Models\BillTracking\BillReceive',
                    'subject_id' => $result->id,
                    'causer_type' => 'App\User',
                    'status' => 0,
                    'position' => 1, //$nextPermission,
                    'stage_status' => $nextProcess['serial'],
                    'permission' => $nextProcess['permission'],
                    'created_by' => auth()->user()->id,
                    'created_at' => date('Y-m-d H:i:s')
                );

                $notified_users = [];
                foreach ($users as $user) {
                    array_push($notified_users,$user->id);
                }
                $approval['notified_id'] = implode(",",$notified_users);
                MrCommonApproval::insertOrIgnore($approval);
            }
        }

        $error = false;
        $msg = 'Success';

        return response()->json([
            'error' => $error,
            'msg' => $msg,
            'back' => $back
        ]);

        // return response()->json([
        //     'error' => true,
        //     'msg' => 'Error: '. json_encode($e->all())
        // ]);

        //DB::beginTransaction();

        try{
            //starting operation of document bill
            $approval = MrCommonApproval::with('process_details')->findOrFail($e->id);
            // $x = 1;
            // if(auth()->user()->canany(['Courier Document Finance Bill Submission']) || $approval->permission == 'Courier Document Finance Bill Submission'){
            //     $x = 0;
            // }

            // return response()->json([
            //     'error' => true,
            //     'msg' => 'Error: '. $x.' > '.$approval->subject_id.' > '.$approval->permission
            // ]);

            if($approval->status == 0){
                //$qry = MrSampleCourier::find($approval->subject_id);
                $approval->update([
                    'status' => 1,
                    'causer_id' =>  auth()->user()->id,
                    'updated_by' => auth()->user()->id
                ]);

                $next_id = "";
                $getProcess = MrSampleCourier::getCourierDocumentProcess();
                $approvalProcess = collect($getProcess->active_process)->keyBy('permission');
                $approvalProcessKeys = array_keys($approvalProcess->toArray());
                if($approval->status == 1){
                    $finalFlag = 0;
                    if(!auth()->user()->canany(['Courier Document Finance Settlement'])){
                        if(!isset($approvalProcessKeys[array_search($approval['process_details']['permission'],$approvalProcessKeys)+1])){
                            $finalFlag = 1;
                        }
                    }

                    if($finalFlag == 0){
                        $approve_data_exist = false;
                        $notification_data = [];
                        $comment = "";
                        if(auth()->user()->canany(['Courier Document HOD']) && $approval->permission == 'Courier Document HOD'){
                            $nextPermission = $approvalProcessKeys[array_search($approval['process_details']['permission'],$approvalProcessKeys)+1];
                            $nextProcess = $approvalProcess[$nextPermission];
                            //$qry->status = 3;
                            $notification_data['url'] = url('accounting/courier-bill');
                            $notification_data['title'] = "Courier Document Bill Sent For Audit. Invoice No: ".$e->invoice_number;
                            $comment = 'Bill Submitted and Sent For Audit';
                        } else if(auth()->user()->canany(['Courier Document Finance Bill Submission']) && $approval->permission == 'Courier Document Finance Bill Submission'){
                            $nextPermission = $approvalProcessKeys[array_search($approval['process_details']['permission'],$approvalProcessKeys)+1];
                            $nextProcess = $approvalProcess[$nextPermission];
                            //$qry->status = 4;
                            $notification_data['url'] = url('accounting/courier-bill');
                            $notification_data['title'] = "Courier Document Bill Sent For Audit. Invoice No: ".$e->invoice_number;
                            $comment = 'Bill Submitted and Sent For Audit';

                            //process
                            $wb_json_data = [];
                            $cost_center_id = "";
                            for($pb = 0; $pb < count($e->way_bill_id); $pb++){
                                $pbdt = MrSampleCourier::find($e->way_bill_id[$pb]);
                                $pbdt->status           = 4;
                                $pbdt->invoice_number   = $e->invoice_number;
                                $pbdt->invoice_date     = $e->invoice_date;
                                $pbdt->weight           = $e->weight[$pb];
                                $pbdt->rate             = $e->rate[$pb];
                                $pbdt->total_price      = $e->total_price[$pb];
                                $pbdt->save();
                                $cost_center_id = $pbdt->cost_center_id;
                                $next_id = $pbdt->id;

                                $wb_json_data[] = [
                                    'sample_courier_id'   => $pbdt->id,
                                    'way_bill_no'   => $pbdt->way_bill_number,
                                    'order_codes'   => $pbdt->order_details,
                                    'weight'        => $pbdt->weight,
                                    'rate'          => $pbdt->rate,
                                    'total_price'   => $pbdt->total_price
                                ];
                            }

                            //process bill receive module

                            $courier = ShippingCompany::find($e->doc_sub_courier_id);

                            $billReceive = [
                                'code'              => 'BL'.date('ymdHis'),
                                'invoice_no'        => $e->invoice_number,
                                'bill_receive_type' => 115,
                                'department_id'     => auth()->user()->employee->as_department_id,
                                'amount'            => $e->invoice_amount,
                                'remarks'           => $e->comment,
                                'cost_center'       => $cost_center_id,
                                'unit_id'           => $e->doc_sub_unit_id,
                                'supplier_id'       => $e->doc_sub_courier_id,
                                'supplier_name'     => $courier->short_name,
                                'supplier_type'     => 3,
                                'bill_of_date'      => $e->doc_sub_invoice_date ? $e->doc_sub_invoice_date : date('Y-m-d'),
                                'created_by'        => auth()->user()->id,
                                'author_id'         => auth()->user()->id,
                                'subject_type'      => 'App\Models\Commercial\Setup\ShippingCompany',
                                'json_data'         => json_encode($wb_json_data)
                            ];

                            $result = BillReceive::create($billReceive);

                            BillReceiveHistory::create([
                                'bill_recieve_id' => $result->id,
                                'status' => 0,
                                'receive_status' => 0,
                                'comment' => 'New Bill Created',
                                'date' => date('Y-m-d'),
                                'created_by' => auth()->user()->id
                            ]);

                            $path = 'assets/files/BillTracking/BillReceive/' . date('ymdHis') . '/';
                            if (!is_dir($path)) {
                                mkdir($path, 0755, true);
                            }
                            if($e->file('invoice_file')){
                                $ext = $e->invoice_file->getClientOriginalExtension();
                                $filename = uniqid() .'.'. $ext;

                                $e->invoice_file->move(public_path($path), $filename);
                                $dir = $path . $filename;
                                $bill_receive_file[] = [
                                    'bill_receive_id' => $result->id,
                                    'file_path' => $dir,
                                    'file_name' => preg_replace('/[^a-zA-Z0-9.]/','-', $e->invoice_file->getClientOriginalName()),
                                    'extension' => $ext
                                ];

                                DB::table('mbm_bt.bill_receive_file')->insert($bill_receive_file);

                                if(DB::table('mbm_bt.bill_receive_file')->where('bill_receive_id',$result->id)->count() > 0){
                                    BillReceive::findOrFail($result->id)->update(['file_path' => 1]);
                                }
                            }

                            $error = false;
                            $msg = 'Success';

                        } else if(auth()->user()->canany(['Courier Document Audit']) && $approval->permission == 'Courier Document Audit'){
                            $nextPermission = end($approvalProcessKeys);
                            $nextProcess = $approvalProcess[$nextPermission];
                            //$qry->status = 6;
                            $notification_data['url'] = url('accounting/courier-bill');
                            $notification_data['title'] = "New Courier Document Bill Sent For Settlement. Invoice No: ".$e->invoice_number;
                            $comment = 'Audit Approved And Sent For Settlement';
                        } else if (auth()->user()->canany(['Courier Document Finance Settlement']) && $approval->permission == 'Courier Document Finance Settlement'){
                            //$qry->status = 7;
                            //$qry->remarks = 'Fiance Settlement Done';
                            $nextProcess = null;
                        }

                        //$qry->save();

                        //process bill receive

                        // if($nextProcess != null){
                        //     $approve_data_exist = !MrCommonApproval::where('approval_name',$approval->approval_name)
                        //     ->where('permission', $nextProcess['permission'])
                        //     ->where('status', 0)
                        //     ->where('subject_id', $next_id)
                        //     ->exists();
                        // }

                        // if($nextProcess != null && $approve_data_exist){
                        //     $users =  User::permission($nextProcess['permission'])->get();

                        //     $approval = array(
                        //         'process_id' => $nextProcess['id'],
                        //         'approval_name' => $approval->approval_name,
                        //         'description' => $comment,
                        //         'subject_type' => $approval->subject_type,
                        //         'subject_id' => $approval->subject_id,
                        //         'causer_type' => 'App\User',
                        //         'status' => 0,
                        //         'position' => 1, //$nextPermission,
                        //         'stage_status' => $nextProcess['serial'],
                        //         'permission' => $nextProcess['permission'],
                        //         'created_by' => auth()->user()->id,
                        //         'created_at' => date('Y-m-d H:i:s')
                        //     );
                        //     $notified_users = [];
                        //     foreach ($users as $user) {
                        //         array_push($notified_users,$user->id);
                        //     }
                        //     $approval['notified_id'] = implode(",",$notified_users);

                        //     // return response()->json([
                        //     //     'error' => false,
                        //     //     'msg' => $approval,
                        //     // ]);

                        //     MrCommonApproval::insertOrIgnore($approval);
                        // }
                    }
                }
            }
            //DB::commit();
        } catch (\Throwable $th) {
            //DB::rollback();
            $msg = $th->getMessage();
        }

        return response()->json([
            'error' => $error,
            'msg' => $msg,
            'back' => $back
        ]);

        return response()->json([
            'error' => true,
            'msg' => 'Error: '. dd($qry)
        ]);
    }

    public function get_courier_sample_document_list(Request $e){
        $qry = DB::table('mr_sample_courier as msc')
        ->leftJoin('hr_unit as unit', 'unit.hr_unit_id', 'msc.shipper_id')
        ->leftJoin('mr_buyer as buyer', 'buyer.b_id', 'msc.receiver_id')
        ->leftJoin('mr_order_entry as moe', 'moe.order_id', 'msc.order_details')
        ->leftJoin('mr_style as mst', 'mst.stl_id', 'moe.mr_style_stl_id')
        ->leftJoin('buyer_addresses as ba', 'ba.id', 'msc.destination_id')
        ->leftJoin('mr_country as mc', 'mc.cnt_id', 'msc.destination_id')
        ->leftJoin('mbmcomm.setup_shipping_company_name as scsn', 'scsn.id', 'msc.courier_company_id')
        ->select(
            'msc.*',
            'unit.hr_unit_short_name as shipper',
            'buyer.b_shortname as buyer',
            'moe.order_code',
            'mst.stl_no',
            'ba.address',
            'mc.cnt_name as country',
            'scsn.short_name as courier'
        );

        if(isset($e->spid)){
            $qry = $qry->where('msc.shipper_id', $e->spid);
        }

        if(isset($e->rcid)){
            $qry = $qry->where('msc.receiver_id', $e->rcid);
        }

        if(isset($e->ccid)){
            $qry = $qry->where('msc.courier_company_id', $e->ccid);
        }

        if(isset($e->wbno)){
            $qry = $qry->where('msc.way_bill_number', $e->wbno);
        }

        if ($e->per_page == 'All' && $qry->count() > 0) {
            $per_page = $qry->count();
        } else if ($e->per_page == 'All' && $qry->count() == 0) {
            $per_page = 1;
        } else {
            $per_page = $e->per_page;
        }

        $qry = $qry->paginate($per_page);
        return new QueryBuilderBaseDataTableCollection($qry);
    }

    public function get_courier_countries($id){
        $qry = DB::table('mbmcomm.courier_charges as cc')
            ->leftJoin('mr_country as mc', 'mc.cnt_id', 'cc.country_id')
            ->select(
                'mc.cnt_id',
                'mc.cnt_name'
            )
            ->where('cc.courier_id', $id)
            ->groupBy('cc.country_id')
            ->get();
        return $qry;
    }

    public function index(){
        $spid = $data['spid'] = isset($_GET['spid']) ? $_GET['spid'] : '';
        $rcid = $data['rcid'] = isset($_GET['rcid']) ? $_GET['rcid'] : '';
        $ccid = $data['ccid'] = isset($_GET['ccid']) ? $_GET['ccid'] : '';
        $wbno = $data['wbno'] = isset($_GET['wbno']) ? $_GET['wbno'] : '';
        $data['reset'] = '';

        $data['couriers'] = $this->get_couriers();
        $data['units']  = unit_by_id()->values();
        $data['buyers'] = buyer_by_id();
        $data['title'] = 'Courier Document List';
        $qry = DB::table('mr_sample_courier as msc')
        ->join('hr_unit as unit', 'unit.hr_unit_id', 'msc.shipper_id')
        ->join('mr_buyer as buyer', 'buyer.b_id', 'msc.receiver_id')
        ->join('mr_country as mc', 'mc.cnt_id', 'msc.destination_id')
        ->join('mbmcomm.setup_shipping_company_name as scsn', 'scsn.id', 'msc.courier_company_id')
        ->join('users as u', 'u.id', 'msc.created_by')
        ->leftJoin('buyer_addresses as ba', 'ba.id', 'msc.destination_id')
        ->select(
            'msc.*',
            'unit.hr_unit_name as shipper',
            'buyer.b_name as buyer',
            'ba.address',
            'mc.cnt_name as country',
            'scsn.short_name as courier',
            'u.name as created_by',
            'u.associate_id'
        );

        if($spid){
            $data['reset'] = 1;
            $qry = $qry->where('msc.shipper_id', $spid);
        }

        if($rcid){
            $data['reset'] = 1;
            $qry = $qry->where('msc.receiver_id', $rcid);
        }

        if($ccid){
            $data['reset'] = 1;
            $qry = $qry->where('msc.courier_company_id', $ccid);
        }

        if($wbno){
            $data['reset'] = 1;
            $qry = $qry->where('msc.way_bill_number', $wbno);
        }

        $data['qry'] = $qry->latest()->get();

        $sampleCourierIds = $data['qry']->pluck('id')->toArray();
        $data['carts'] = DB::table("mr_sample_courier_carts as c")
                            ->select("c.id", "c.mr_sample_courier_id", "c.invoice_no", "u.name", "u.associate_id")
                            ->leftJoin("users as u", "u.id", "c.created_by")
                            ->whereIn("c.mr_sample_courier_id", $sampleCourierIds)
                            ->get()
                            ->groupBy('mr_sample_courier_id');

        // dd($data['carts']);
        $data['units']  = unit_by_id()->values();
        $data['buyers'] = buyer_by_id()->values();
        $data['couriers'] = $this->get_couriers();
        return view('merch.sample-courier.index', $data);
    }

    public function get_couriers(){
        return DB::table('mbmcomm.setup_shipping_company_name as sscn')
        ->join('mbmcomm.courier_charges as cc', 'cc.courier_id', 'sscn.id')
        ->select(
            'sscn.id',
            'sscn.short_name as courier_code'
        )
        ->groupBy('cc.courier_id')
        ->get();
    }

    public function create(){
        $data['banks'] = Bank::with('branch')->where('status', 1)->orderByDesc('id')->get();
        $data['branches'] = Branch::where('status', 1)->get();
        //return $data;
        $data['couriers'] = $this->get_couriers();
        $data['countries'] = DB::table('mr_country')->get();
        $data['units']  = unit_by_id()->values();
        $data['buyers'] = buyer_by_id();        
        $data['info'] = '';
        $data['title'] = 'Courier Document Create';
        return view('merch.sample-courier.create', $data);
    }

    public function get_buyer_orders($id, $existings_orders = null){
        //dd($id);
        if($existings_orders){
            $arr = MrOrderEntry::with(['purchaseOrder', 'style'])
            ->where('mr_buyer_b_id', $id)
            ->where('order_status', 'Active')
            ->where('sample_courier_document', 0)
            ->whereHas('purchaseOrder', function($q){
                $q->where('sample_courier_document', 0)->where('export_status', 3);
            })
            ->where('order_type', '<>', 6)
            ->get();

            $orders = [];
            foreach($arr as $order){
                $po = [];
                if(count($order->purchaseOrder) > 0){
                    foreach($order->purchaseOrder as $po_ftc){
                        $po[] = [
                            'po_id' => $po_ftc->po_id,
                            'po_no' => $po_ftc->po_no,
                            'po_qty' => $po_ftc->po_qty
                        ];
                    }    
                }

                if(count($po) > 0){
                    $orders[] = [
                        'order_id' => $order->order_id,
                        'order_code' => $order->order_code,
                        'stl_no' => $order->style->stl_no,
                        'pos' => $po
                    ];    
                }            
            }
        } else {
            $orders = DB::table('mr_order_entry as moe')
            ->leftJoin('mr_purchase_order as po', 'po.mr_order_entry_order_id', 'moe.order_id')
            ->leftJoin('mr_style as mst', 'mst.stl_id', 'moe.mr_style_stl_id')
            ->select(
                'moe.order_id',
                'moe.order_code',
                'mst.stl_no',
                'moe.order_qty',
                'po.po_id',
                'po.po_no',
                'po.po_qty'
            )
            ->where('moe.mr_buyer_b_id', $id)
            ->where('moe.order_status', 'Active')
            ->whereIn('moe.order_type', [2, 6])
            ->where('moe.sample_courier_document', 0)
            ->where(function($q){
                $q->where('po.po_qty', '>', 0)
                ->orWhere('moe.order_qty', '>', 0);
            })
            ->get();
            //dd($orders);
        }
        //return $id;

        $data['orders'] = $orders;
        $data['address'] = DB::table('buyer_addresses as ba')
        ->join('mr_country as mc', 'mc.cnt_id', 'ba.country_id')
        ->select(
            'mc.cnt_name as country',
            'ba.address',
            'ba.id'
        )
        ->where('mr_buyer_id', $id)->get();
        return $data;
    }

    public function courier_document_view(Request $request, $id)
    {
        // dd($request->all());
        $info = MrSampleCourier::with([
            'mr_prc_orders' => function ($q) use ($request) {
                if ($request->has('carts_id')) {
                    $carts = MrSampleCourierCarts::find($request->carts_id);

                    if ($carts) {
                        $poIds = collect(json_decode($carts->order_json_data, true))
                            ->pluck('po_id')
                            ->filter()
                            ->unique();

                        if ($poIds->isNotEmpty()) {
                            $q->whereIn('po_id', $poIds);
                        }
                    }
                }
            },
            'mr_prc_orders.mr_order',
            'mr_prc_orders.mr_order.style',
            'mr_prc_orders.po_color',
            'mr_prc_orders.meta',
            'shipper',
            'receiver',
            'destination',
            'submitted_by',
            'buyer_bank',
            'payment_receive_bank',
            'buyer_branch',
            'payment_receive_branch',
            'courier'
        ])->find($id);

        if (!$info) {
            return response()->json(['error' => 'Courier not found'], 404);
        }

        // If carts_id is present → filter data
        if ($request->has('carts_id')) {
            
        }

        return response()->json($info);

        $info = DB::table('mr_sample_courier as msc')
        ->with(['mr_prc_orders'])
        //->leftJoin('hr_unit as unit', 'unit.hr_unit_id', 'msc.shipper_id')
        //->leftJoin('mr_buyer as buyer', 'buyer.b_id', 'msc.receiver_id')
        //->leftJoin('buyer_addresses as ba', 'ba.mr_buyer_id', 'msc.receiver_id')
        //->leftJoin('mr_country as mc', 'mc.cnt_id', 'msc.destination_id')
        // ->leftJoin('bank as b', 'b.id', 'msc.buyer_bank_id')
        // ->leftJoin('bank as b2', 'b2.id', 'msc.payment_receive_bank_id')
        // ->leftJoin('bank_branch as br', 'br.id', 'msc.buyer_bank_branch_id')
        // ->leftJoin('bank_branch as br2', 'br2.id', 'msc.payment_receive_bank_branch_id')
        //->leftJoin('mbmcomm.setup_shipping_company_name as scsn', 'scsn.id', 'msc.courier_company_id')
        ->select(
            'msc.*',
            'unit.hr_unit_name as shipper',
            'buyer.b_name as buyer',
            'ba.address',
            'mc.cnt_name as country',
            'scsn.short_name as courier',
            'b.bank_name as buyer_bank',
            'br.branch_name as buyer_branch',
            'b2.bank_name as payment_receive_bank',
            'br2.branch_name as payment_receive_branch'
        )
        ->where('msc.id', $id)
        ->first();
        return response()->json($info);
    }

    public function show($id){
        $data['banks'] = Bank::with('branch')->where('status', 1)->orderByDesc('id')->get();
        $data['branches'] = Branch::where('status', 1)->get();
        $data['units']  = unit_by_id()->values();
        $data['buyers'] = buyer_by_id();
        $data['info'] = MrSampleCourier::find($id);
        $data['carts'] = $data['info']->carts->map(function($item) {
            $orderData = collect(json_decode($item->order_json_data));
            return [
                'id' => $item->id,
                'styles' => implode(', ', $orderData->pluck('stl_no')->toArray()),
                'orders' => implode(', ', $orderData->pluck('order_code')->toArray()),
                'po_nos' => implode(', ', null_clean_array($orderData->pluck('po_no')->toArray())),
                'invoice_no' => $item->invoice_no,
                'order_qty' => array_sum($orderData->pluck('order_qty')->toArray()),
            ];
        })->toArray();
        // dd($data['info']->order_json_data);
        $data['cartsable_count'] = 0;
        collect(json_decode($data['info']->order_json_data, true))->map(function ($item) use (&$data) {
            if (isset($item['checked'])) {
                $data['cartsable_count']++;
            }
        });
        // dd($data['cartsable_count']);

        $data['title'] = 'Courier Document Modify';
        $data['couriers'] = $this->get_couriers();
        return view('merch.sample-courier.create', $data);
    }

    public function sacr_approval(Request $e){
        //Courier Document HOD
        //Courier Document Finance Bill Submission
        //Courier Document Audit
        //Courier Document Finance Settlement

        $e->validate([
            "status" => "required"
        ]);

        $back_url = '';
        DB::beginTransaction();

        try{
            //starting operation of document bill
            $approval = MrCommonApproval::with('process_details')->findOrFail($e->id);
            $approval_name = $approval->approval_name;
            if($approval->status == 0){
                $qry = MrSampleCourier::find($approval->subject_id);
                $coa_id = ShippingCompany::find($qry->courier_company_id);
                $approval->update([
                    'status' => 1,
                    'comment' => $e->comment,
                    'causer_id' =>  auth()->user()->id,
                    'updated_by' => auth()->user()->id
                ]);

                $getProcess = MrSampleCourier::getCourierDocumentProcess();
                $approvalProcess = collect($getProcess->active_process)->keyBy('permission');
                $approvalProcessKeys = array_keys($approvalProcess->toArray());
                if($approval->status == 1){
                    $finalFlag = 0;
                    if(!auth()->user()->canany(['Courier Document Finance Settlement'])){
                        if(!isset($approvalProcessKeys[array_search($approval['process_details']['permission'],$approvalProcessKeys)+1])){
                            $finalFlag = 1;
                        }
                    }

                    if($finalFlag == 0){
                        $approve_data_exist = false;
                        $notification_data = [];
                        $comment = $notification_url = $notification_title = "";
                        //dd(auth()->user()->canany(['Courier Document HOD']));
                        if(auth()->user()->canany(['Courier Document HOD']) || $approval->permission == 'Courier Document HOD'){
                            $nextPermission = $approvalProcessKeys[array_search($approval['process_details']['permission'],$approvalProcessKeys)+1];
                            $nextProcess = $approvalProcess[$nextPermission];
                            $qry->status = 3;
                            $notification_url = url('accounting/courier-bill');
                            $notification_title = "Courier Document Bill Submission";
                            $comment = '';
                            $users =  User::permission($nextProcess['permission'])->get();
                            $approval_name = 'courier_document_bill';
                            $back_url = 'accounting/courier-document-approval';
                        } else if(auth()->user()->canany(['Courier Document Finance Bill Submission']) && $approval->permission == 'Courier Document Finance Bill Submission'){
                            $nextPermission = $approvalProcessKeys[array_search($approval['process_details']['permission'],$approvalProcessKeys)+1];
                            $nextProcess = $approvalProcess[$nextPermission];
                            $qry->status = 4;
                            $notification_url = url('accounting/courier-bill');
                            $notification_title = "Courier Document Bill Audit";
                            $comment = 'Bill Submitted and Sent For Audit';
                            $users =  User::permission($nextProcess['permission'])->get();
                            $back_url = 'accounting/courier-bill';
                        } else if(auth()->user()->canany(['Courier Document Audit']) && $approval->permission == 'Courier Document Audit'){
                            $nextPermission = $approvalProcessKeys[array_search($approval['process_details']['permission'],$approvalProcessKeys)+1];
                            $nextProcess = $approvalProcess[$nextPermission];
                            $qry->status = 6;
                            $notification_url = url('accounting/courier-bill');
                            $notification_title = "Courier Document Bill Approval";
                            $comment = 'Audit Approved And Sent For Finance Approval';
                            $users =  User::permission($nextProcess['permission'])->get();

                            //payable journal
                            // $json_data = (object)[
                            //     'source_point' => 'Courier Bill',
                            //     'show_json_data' => 1,
                            //     'details' => [
                            //         ['key'=> 'Amount','value'=> $qry->total_price],
                            //         ['key'=> 'Weight','value'=> $qry->weight],
                            //         ['key'=> 'Date','value'=> $qry->invoice_date]
                            //     ],
                            //     'subject_id' => $approval->subject_id,
                            //     'subject_type' => 'courier-document-bill-payable'
                            // ];

                            // $item_data = [];
                            // array_push($item_data, [
                            //     'cost_centre_id' => $qry->cost_center_id,
                            //     'chart_of_account_id' => 482, //5020214 - Courier Charge (Export)
                            //     'debit' => $qry->total_price,
                            //     'credit' => 0,
                            //     'narration' => "Courier Bill Payable :: Courier - ". $coa_id->short_name,
                            //     'type' => 'courier-bill-payable',
                            //     'source' => $coa_id->payable_account_id,
                            // ]);
                            // array_push($item_data, [
                            //     'cost_centre_id' => $qry->cost_center_id,
                            //     'chart_of_account_id' => $coa_id->payable_account_id,
                            //     'debit' => 0,
                            //     'credit' => $qry->total_price,
                            //     'narration' => "Courier Bill :: Courier - ". $coa_id->short_name,
                            //     'type' => 'courier-bill-payable',
                            //     'source' => $coa_id->payable_account_id,
                            // ]);

                            // $this->financeService->saveLedgerEntries(5, date('Y-m-d H:i:s'), 1, '', 'COURIER BILL', $item_data, 135, 0, 0, 0, '', $json_data);

                        } else if(auth()->user()->canany(['Courier Document Finance Approve']) && $approval->permission == 'Courier Document Finance Approve'){
                            $nextPermission = end($approvalProcessKeys);
                            $nextProcess = $approvalProcess[$nextPermission];
                            $qry->status = 8;
                            $notification_url = url('accounting/courier-bill');
                            $notification_title = "Courier Document Bill Settlement";
                            $users =  User::permission($nextProcess['permission'])->get();
                         } else if (auth()->user()->canany(['Courier Document Finance Settlement']) && $approval->permission == 'Courier Document Finance Settlement'){
                            $qry->status = 9;
                            $qry->remarks = 'Fiance Settlement Done';
                            $nextProcess = null;
                        }

                        $qry->save();

                        if($nextProcess != null){
                            $approve_data_exist = !MrCommonApproval::where('approval_name',$approval->approval_name)
                            ->where('permission', $nextProcess['permission'])
                            ->where('status', 0)
                            ->where('subject_id', $qry->id)
                            ->exists();
                        }

                        if($nextProcess != null && $approve_data_exist){
                            $approval = array(
                                'process_id' => $nextProcess['id'],
                                'approval_name' => $approval_name,
                                'description' => $comment,
                                'subject_type' => $approval->subject_type,
                                'subject_id' => $approval->subject_id,
                                'causer_type' => 'App\User',
                                'status' => 0,
                                'position' => 1, //$nextPermission,
                                'stage_status' => $nextProcess['serial'],
                                'permission' => $nextProcess['permission'],
                                'created_by' => auth()->user()->id,
                                'created_at' => date('Y-m-d H:i:s')
                            );
                            $notified_users = [];
                            foreach ($users as $user) {
                                array_push($notified_users,$user->id);

                                $notification_data = [];
                                $notification_data['url'] = $notification_url;
                                $notification_data['title'] = $notification_title;
                                $user->notify(new BillSubmissionNotification($notification_data));
                            }
                            $approval['notified_id'] = implode(",",$notified_users);
                            MrCommonApproval::insertOrIgnore($approval);
                        }
                    }
                }
            }
            DB::commit();

            return response()->json([
                'error' => false,
                'msg' => 'Date successfully saved and sent to Finance',
                'back' => url()->previous()
            ]);

        } catch (\Throwable $th) {
            DB::rollback();

            return response()->json([
                'error' => true,
                'msg' => $th->getMessage()
            ]);
        }
    }

    public function courier_document_to_hod(Request $e, $id = null){
        $id = $id ? $id : $e->id;
        $qry = MrSampleCourier::find($id);
        $approval_name = 'courier_document_approval';
        $description = 'Courier Document Created';

        $getProcess = MrSampleCourier::getCourierDocumentProcess();
        if($getProcess != null && count($getProcess->active_process) > 0){
            $firstStage = $getProcess->active_process[0];
            $users = User::where('associate_id',auth()->user()->employee->reporting_to)->get();

            $flag = 1;
            if($users->isEmpty()){
                $flag = 0;
            }

            if($flag == 0){
                $data['error'] = true;
                $data['msg'] = 'Date successfully saved';
                return response()->json($data);
            }

            $approval = [
                'process_id'    => $firstStage->id,
                'approval_name' => $approval_name,
                'description'   => $description,
                'subject_type'  => 'App\Models\Merch\MrSampleCourier',
                'subject_id'    => $qry->id,
                'causer_type'   => 'App\User',
                'position'      => 1,
                'stage_status'  => $firstStage->serial,
                'permission'    => $firstStage->permission,
                'created_by'    => auth()->user()->id,
                'created_at'    => date('Y-m-d H:i:s')
            ];

            $notified_users = [];
            if(!$users->isEmpty()){
                foreach ($users as $user) {
                    array_push($notified_users,$user->id);
                }
            }
            $approval['notified_id'] = implode(",", $notified_users);
            MrCommonApproval::insertOrIgnore($approval);
        }

        $qry->status = 1;
        $qry->save();

        return response()->json([
            'error' => false,
            'msg' => 'Sample Invoice successfully sent to HOD',
            'back' => url('merch/sample')
        ]);
    }

    public function store(Request $e){
        //dd(array_sum($e->order_qty));
        if ($e->has("id") && $e->has("checked")) {
            $courier = MrSampleCourier::find($e->id);

            $data = [];
            foreach($e->checked as $checked) {
                $checked = json_decode($checked, true);

                unset($checked->checked);

                $data[] = $checked;

            }

            $courier->carts()->create([
                'order_json_data' => json_encode($data),
            ]);

            return response()->json([
                'data' => MrSampleCourier::find($e->id),
                'error' => false,
                'msg' => 'Carts data saved!'
            ], 201);
        }
        $e->validate([
            "way_bill_number" => "required|unique:mr_sample_courier,way_bill_number". ($e->id ? ",$e->id" : '')
        ]);

        $count = MrSampleCourier::where('invoice_number', 'like', '%'. date('ymd') .'%')->count() + 1;
        $year = date('y');
        if($year == '00'){
            $year = (date('Y') / 1000) .'K';
        }

        if($count < 10){
            $code = '000'.$count;
        } elseif($count < 100){
            $code = '00'.$count;
        } elseif($count < 1000){
            $code = '0'.$count;
        }

        $code = $year.date('md').$code;

        $inv_no = $e->invoice_number ?? $code;
        $cost_center = @$this->financeService->cost_center_by_unit_dept($e->shipper_id, auth()->user()->employee['as_department_id'])->id;
        $qry = $e->id ? MrSampleCourier::find($e->id) : new MrSampleCourier;
        $qry->cost_center_id = $cost_center;
        $qry->shipper_id = $e->shipper_id;
        $qry->receiver_id = $e->receiver_id;
        $qry->way_bill_number = $e->way_bill_number;
        $qry->destination_id = $e->destination_id;
        $qry->buyer_address_id = $e->buyer_address;        
        $qry->status = $e->id ? $qry->status : 0;
        $qry->courier_company_id = $e->courier_company_id;
        $qry->created_by = auth()->user()->id;
        $qry->currency_id = '';
        $qry->buyer_bank_id = $e->buyer_bank_id;
        $qry->buyer_bank_branch_id = $e->buyer_bank_branch_id;
        $qry->payment_receive_bank_id = $e->payment_receive_bank_id;
        $qry->payment_receive_bank_branch_id = $e->payment_receive_bank_branch_id;
        $qry->courier_date = $e->courier_date;
        $qry->payment_receive_from_buyer = $e->payment_receive_from_buyer == 'on' ? 1 : null;
        $qry->payment_receive_channel_from_buyer = $e->payment_receive_channel_from_buyer;
        $qry->notify_parties            = $e->notify_parties;
        $qry->consignee_address         = $e->consignee_address;
        $qry->fob_basis_sending_account = $e->fob_basis_sending_account;
        $qry->port_of_loading           = $e->port_of_loading;
        $qry->ship_mode                 = $e->ship_mode;
        $qry->remarks                   = $e->remarks;
        $qry->gross_weight              = $e->gross_weight;
        $qry->net_weight                = $e->net_weight;
        $qry->total_carton              = $e->total_carton;        
        $qry->invoice_title              = ucwords($e->invoice_title);        
        $qry->invoice_number = $e->id ? $qry->invoice_number : $inv_no;
        
        $order_codes = [];
        $codes = "";
        if(isset($e->order_id) && count($e->order_id) > 0){
            for($i = 0; $i < count($e->order_code); $i++){
                if($e->order_id[$i]){
                    $order_codes[] = [
                        "order_id" => $e->order_id[$i],
                        "order_code" => $e->order_code[$i],
                        "stl_no" => $e->stl_no[$i],
                        "order_qty" => $e->order_qty[$i],
                        "po_id" => isset($e->po_id[$i]) ? $e->po_id[$i] : NULL,
                        "po_no" => isset($e->po_no[$i]) ? $e->po_no[$i] : NULL,
                    ];

                    $codes .= $e->order_code[$i].', ';
                }
            }
            $qry->order_json_data = json_encode($order_codes);
            $qry->order_details = rtrim($codes, ", ");
        }

        $path = 'sample-courier-invoice-files';
        if ($e->hasFile('attachment')) {
            if($img = $e->file('attachment')){
                if (!File::exists(public_path($path))) {
                    File::makeDirectory(public_path($path), 0755, true);
                }

                $ext = $img->getClientOriginalExtension();
                $filename = $path .'/'. uniqid() .'.'. $ext;
                $img->move(public_path($path), basename($filename));
                $pp_copy = $filename;
                $qry->attachment = $pp_copy;
            }
        }
        // dd($qry);
        
        if($qry->save()){
            if(isset($e->order_id) && count($e->order_id) > 0){
                MrOrderEntry::whereIn('order_id', $e->order_id)->update([
                    'sample_courier_document' => 1
                ]);
            }
            
            if(isset($e->po_id) && count($e->po_id)){
                MrPurchaseOrder::whereIn('po_id', $e->po_id)->update([
                    'sample_courier_document' => 1,
                    'mr_sample_courier_id' => $qry->id
                ]);
            }
            
            if($qry->payment_receive_from_buyer && $e->payment_receive_bank_id){
                $export_master = [
                    'buyer_id'              => $e->receiver_id,
                    'invoice_no'            => $inv_no,
                    'invoice_date'          => date('Y-m-d'),
                    'country_id'            => $e->destination_id,
                    'buyer_address_id'      => $e->buyer_address_id,
                    'shipping_company_id'   => $e->courier_company_id,
                    'courier_date'          => $e->courier_date,
                    'mr_sample_courier'     => 1,
                    'created_by'            => auth()->user()->id,
                    'created_at'            => now()
                ];

                $export = ExportMaster::create($export_master);
                if ($export) {
                    $mpo = MrPurchaseOrder::where('sample_courier_document', 1)->where('mr_sample_courier_id', $qry->id)->get();
                    $total_invoice_value = $total_invoice_qty = 0;
                    foreach($mpo as $mpo_ftc){
                        $total_invoice_value += $mpo_ftc->po_qty * $mpo_ftc->selling_fob;
                        $total_invoice_qty += $mpo_ftc->po_qty;
                        $export_child_po_info = [
                            'export_master_id' => $export->id,
                            'mr_purchase_order_id' => $mpo_ftc->po_id,
                            'mr_order_entry_order_id' => $mpo_ftc->mr_order_entry_order_id,
                            'po_qty' => $mpo_ftc->po_qty,
                            'inv_qty' => $mpo_ftc->po_qty,
                            'unit_price' => $mpo_ftc->selling_fob,
                            'value' => $mpo_ftc->po_qty * $mpo_ftc->selling_fob,
                            'gross_weight' => $mpo_ftc->gross_weight,
                            'net_weight' => $mpo_ftc->net_weight,
                            'net_net_weight' => $mpo_ftc->net_net_weight
                        ];
                        ExportChildPOInfo::create($export_child_po_info);    
                    }

                    ExportMaster::where('id', $export->id)->update([
                        'total_invoice_value' => $total_invoice_value,
                        'total_invoice_qty' => $total_invoice_qty
                    ]);
                }
            }

            return response()->json([
                'error' => false,
                'msg' => 'Sample Invoice successfully saved',
                'back' => url('merch/sample')
            ]);
        }

        return response()->json([
            'error' => true,
            'msg' => 'Unable to save data'
        ]);
    }
}
