<?php
namespace App\Http\Controllers\Merch;
use DB, Auth, File;

use App\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Merch\MrSampleCourier;
use App\Models\Merch\MrCommonApproval;
use App\Services\Finance\FinanceService;
use App\Models\PmsModels\Accounts\BankAccount;
use App\Models\PmsModels\Accounts\ChequeBookPage;
use App\Models\PmsModels\Accounts\ChequeRegister;
use App\Models\Commercial\Setup\ShippingCompany;
use App\Notifications\BillReceive\BillSubmissionNotification;

use App\Models\Inventory\MrOrderEntry;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;
use App\Models\Merch\MrPurchaseOrder;
use App\Models\Merch\SampleShipment;
use App\Models\PmsModels\Accounts\Entry;
use App\Models\PmsModels\Accounts\EntryItem;

class SampleCourierController extends Controller{

    public $financeService;

    public function __construct(FinanceService $financeService){
        $this->financeService = $financeService;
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
                        $cheque_book_page = DB::table('pms.cheque_book_pages as cbp')
                        ->join('pms.cheque_books as cb','cbp.cheque_book_id','cb.id')
                        ->where('cb.bank_account_id',$e->bank_account_id)
                        ->whereNull('cbp.entry_id')
                        ->where('cb.status',1)
                        ->select('cbp.id')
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
                                'subject_type' => 'App\Models\Merch\MrSampleCourier',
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
        $data['couriers'] = ShippingCompany::select('id', 'short_name as courier_service_name')->get(); //DB::table('mbmcomm.setup_courier_service_name')->get();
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
    public function sacr_approval_list(){
        $user = auth()->user();
        $data['title'] = 'Courier Document Approval List';
        $qry = DB::table('mr_common_approval as mca')
        ->leftJoin('mr_sample_courier as msc', 'msc.id', 'mca.subject_id')
        ->leftJoin('hr_unit as unit', 'unit.hr_unit_id', 'msc.shipper_id')
        ->leftJoin('mr_buyer as buyer', 'buyer.b_id', 'msc.receiver_id')
        ->leftJoin('mr_order_entry as moe', 'moe.order_id', 'msc.order_details')
        ->leftJoin('mr_style as mst', 'mst.stl_id', 'moe.mr_style_stl_id')
        ->leftJoin('buyer_addresses as ba', 'ba.id', 'msc.destination_id')
        ->leftJoin('mr_country as mc', 'mc.cnt_id', 'msc.destination_id')
        ->leftJoin('mbmcomm.setup_shipping_company_name as scsn', 'scsn.id', 'msc.courier_company_id')
        ->select(
            'msc.*',
            'mca.id as mca_id',
            'unit.hr_unit_short_name as shipper',
            'buyer.b_shortname as buyer',
            'moe.order_code',
            'mst.stl_no',
            'ba.address',
            'mc.cnt_name as country',
            'mca.comment',
            'mca.status as mca_status',
            'mca.notified_id',
            'scsn.short_name as courier'
        );
        
        $qry = $qry->when(auth()->user()->canany(['Courier Document Finance Bill Submission']),function($q){
            $q->whereIn('msc.shipper_id',auth()->user()->unit_permissions());
        });
        $data['qry'] = $qry->get();
        // dd($data['qry']);
        //return $data['qry'];
        return view('merch.sample-courier.approval-list', $data);
    }

    public function courier_document_bill_submit(Request $e){
        DB::beginTransaction();
        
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
                $qry = MrSampleCourier::find($approval->subject_id);
                $approval->update([
                    'status' => 1,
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
                        $comment = "";
                        if(auth()->user()->canany(['Courier Document HOD']) && $approval->permission == 'Courier Document HOD'){
                            $nextPermission = $approvalProcessKeys[array_search($approval['process_details']['permission'],$approvalProcessKeys)+1];
                            $nextProcess = $approvalProcess[$nextPermission];
                            $qry->status = 3;
                            $notification_data['url'] = url('accounting/courier-bill');
                            $notification_data['title'] = "Courier Document Bill Sent For Audit. Invoice No: ".$qry->invoice_no;
                            $comment = 'Bill Submitted and Sent For Audit';

                            // return response()->json([
                            //     'error' => true,
                            //     'msg' => '3. '. $qry->status.' '.$approval->permission
                            // ]);

                        } else if(auth()->user()->canany(['Courier Document Finance Bill Submission']) && $approval->permission == 'Courier Document Finance Bill Submission'){
                            $nextPermission = $approvalProcessKeys[array_search($approval['process_details']['permission'],$approvalProcessKeys)+1];
                            $nextProcess = $approvalProcess[$nextPermission];
                            $qry->status = 4;
                            $notification_data['url'] = url('accounting/courier-bill');
                            $notification_data['title'] = "Courier Document Bill Sent For Audit. Invoice No: ".$qry->invoice_no;
                            $comment = 'Bill Submitted and Sent For Audit';

                            // return response()->json([
                            //     'error' => true,
                            //     'msg' => '4. '. $qry->status.' '.$approval->permission
                            // ]);
                        } else if(auth()->user()->canany(['Courier Document Audit']) && $approval->permission == 'Courier Document Audit'){
                            $nextPermission = end($approvalProcessKeys);
                            $nextProcess = $approvalProcess[$nextPermission];
                            $qry->status = 6;
                            $notification_data['url'] = url('accounting/courier-bill');
                            $notification_data['title'] = "New Courier Document Bill Sent For Settlement. Invoice No: ".$qry->invoice_no;
                            $comment = 'Audit Approved And Sent For Settlement';
                        } else if (auth()->user()->canany(['Courier Document Finance Settlement']) && $approval->permission == 'Courier Document Finance Settlement'){
                            $qry->status = 7;
                            $qry->remarks = 'Fiance Settlement Done';
                            $nextProcess = null;
                        }

                        $qry->invoice_number = $e->invoice_number;
                        $qry->invoice_date = $e->invoice_date;
                        $qry->invoice_value = $e->invoice_value;
                        $path = "uploads";
                        if($e->file('invoice_file')){
                            $ext = $e->invoice_file->getClientOriginalExtension();
                            $invoice_file = uniqid() .'.'. $ext;

                            if($qry->invoice_file){
                                $exists = File::exists($qry->invoice_file);
                                if($exists){
                                    @unlink($qry->invoice_file);
                                }
                            }

                            $qry->invoice_file = $path.'/'.$invoice_file;
                            $e->invoice_file->move($path, $invoice_file);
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
                            $users =  User::permission($nextProcess['permission'])->get();
                            
                            $approval = array(
                                'process_id' => $nextProcess['id'],
                                'approval_name' => $approval->approval_name,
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
                            }
                            $approval['notified_id'] = implode(",",$notified_users);

                            // return response()->json([
                            //     'error' => false,
                            //     'msg' => $approval,
                            // ]);

                            MrCommonApproval::insertOrIgnore($approval);
                        }
                    }
                }
            }
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            $data['msg'] = $th->getMessage();
        } 
        
        return response()->json([
            'error' => false,
            'msg' => 'Courier Document Bill successfully saved',
            'back' => url()->previous()
        ]);

        return response()->json([
            'error' => true,
            'msg' => 'Error: '. dd($qry)
        ]);
    }

    public function index(){
        // if(!auth()->user()->canany(['Sample Shipment']))
        // {
        //     return $this->backWithError('You don\'t have permission to access this page');
        // }
        $spid = $data['spid'] = isset($_GET['spid']) ? $_GET['spid'] : '';
        $rcid = $data['rcid'] = isset($_GET['rcid']) ? $_GET['rcid'] : '';
        $ccid = $data['ccid'] = isset($_GET['ccid']) ? $_GET['ccid'] : '';
        $wbno = $data['wbno'] = isset($_GET['wbno']) ? $_GET['wbno'] : '';
        $data['reset'] = '';

        $data['couriers'] = ShippingCompany::select('id', 'short_name as courier_service_name')->get(); //DB::table('mbmcomm.setup_courier_service_name')->get();
        $data['units']  = unit_by_id()->values();
        $data['buyers'] = buyer_by_id();
        $data['title'] = 'Courier Document List';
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

        $data['qry'] = $qry->get();
        return view('merch.sample-courier.index', $data);
    }

    public function create(){
        $data['couriers'] = ShippingCompany::select('id', 'short_name as courier_service_name')->get(); //DB::table('mbmcomm.setup_courier_service_name')->get();
        $data['countries'] = DB::table('mr_country')->get();
        $data['units']  = unit_by_id()->values();
        $data['buyers'] = buyer_by_id();
        $data['info'] = '';
        $data['title'] = 'Courier Document Create';
        return view('merch.sample-courier.create', $data);
    }

    public function get_buyer_orders($id){
        $orders = DB::table('mr_order_entry as moe')
        ->join('mr_style as mst', 'mst.stl_id', 'moe.mr_style_stl_id')
        ->select(
            'moe.order_id', 
            'moe.order_code', 
            'mst.stl_no',
            'moe.order_qty'
        )
        ->where('moe.mr_buyer_b_id', $id)
        ->where('moe.order_status', 'Active')
        ->where('moe.order_type', 2)
        ->get();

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
        //MrOrderEntry::whereMrBuyerBId($id)->whereOrderType(2)->whereOrderStatus('Active')->get(['order_id', 'order_code']);
    }

    public function show($id){
        $data['units']  = unit_by_id()->values();
        $data['buyers'] = buyer_by_id();
        $data['info'] = MrSampleCourier::find($id);
        $data['title'] = 'Courier Document Modify';
        $data['couriers'] = ShippingCompany::select('id', 'short_name as courier_service_name')->get();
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

        DB::beginTransaction();
        
        try{
            //starting operation of document bill
            $approval = MrCommonApproval::with('process_details')->findOrFail($e->id);
            if($approval->status == 0){
                $qry = MrSampleCourier::find($approval->subject_id);
                $coa_id = ShippingCompany::find($qry->courier_company_id);

                // return response()->json([
                //     'error' => true,
                //     'msg' => $coa_id->payable_account_id
                // ]);

                //'Total Price: '.$qry->total_price.', weight: '.$qry->weight.', Invoice Date: '.$qry->invoice_date.', subject id: '. $approval->subject_id.', cost center id: '.$qry->cost_center_id.', courier name: '.$coa_id->short_name.', payable id: '.$coa_id->payable_account_id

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
                        if(auth()->user()->canany(['Courier Document HOD']) && $approval->permission == 'Courier Document HOD'){
                            $nextPermission = $approvalProcessKeys[array_search($approval['process_details']['permission'],$approvalProcessKeys)+1];
                            $nextProcess = $approvalProcess[$nextPermission];
                            $qry->status = 3;
                            $notification_url = url('accounting/courier-bill');
                            $notification_title = "Courier Document Bill Submission";
                            $comment = '';
                            $users =  User::permission($nextProcess['permission'])->get();
                        } else if(auth()->user()->canany(['Courier Document Finance Bill Submission']) && $approval->permission == 'Courier Document Finance Bill Submission'){
                            $nextPermission = $approvalProcessKeys[array_search($approval['process_details']['permission'],$approvalProcessKeys)+1];
                            $nextProcess = $approvalProcess[$nextPermission];
                            $qry->status = 4;
                            $notification_url = url('accounting/courier-bill');
                            $notification_title = "Courier Document Bill Audit";
                            $comment = 'Bill Submitted and Sent For Audit';
                            $users =  User::permission($nextProcess['permission'])->get();
                        } else if(auth()->user()->canany(['Courier Document Audit']) && $approval->permission == 'Courier Document Audit'){
                            $nextPermission = $approvalProcessKeys[array_search($approval['process_details']['permission'],$approvalProcessKeys)+1];
                            $nextProcess = $approvalProcess[$nextPermission];
                            $qry->status = 6;
                            $notification_url = url('accounting/courier-bill');
                            $notification_title = "Courier Document Bill Approval";
                            $comment = 'Audit Approved And Sent For Finance Approval';
                            $users =  User::permission($nextProcess['permission'])->get();

                            // return response()->json([
                            //     'error' => true,
                            //     'msg' => 'Total Price: '.$qry->total_price.', weight: '.$qry->weight.', Invoice Date: '.$qry->invoice_date.', subject id: '. $approval->subject_id.', cost center id: '.$qry->cost_center_id.', courier name: '.$coa_id->short_name.', payable id: '.$coa_id->payable_account_id
                            // ]);

                            //payable journal
                            $json_data = (object)[
                                'source_point' => 'Courier Bill',
                                'show_json_data' => 1,
                                'details' => [
                                    ['key'=> 'Amount','value'=> $qry->total_price],
                                    ['key'=> 'Weight','value'=> $qry->weight],
                                    ['key'=> 'Date','value'=> $qry->invoice_date]
                                ],
                                'subject_id' => $approval->subject_id,
                                'subject_type' => 'courier-document-bill-payable'
                            ];

                            $item_data = [];
                            array_push($item_data, [
                                'cost_centre_id' => $qry->cost_center_id,
                                'chart_of_account_id' => 482, //5020214 - Courier Charge (Export)
                                'debit' => $qry->total_price,
                                'credit' => 0,
                                'narration' => "Courier Bill Payable :: Courier - ". $coa_id->short_name,
                                'type' => 'courier-bill-payable',
                                'source' => $coa_id->payable_account_id,
                            ]);
                            array_push($item_data, [
                                'cost_centre_id' => $qry->cost_center_id,
                                'chart_of_account_id' => $coa_id->payable_account_id,
                                'debit' => 0,
                                'credit' => $qry->total_price,
                                'narration' => "Courier Bill :: Courier - ". $coa_id->short_name,
                                'type' => 'courier-bill-payable',
                                'source' => $coa_id->payable_account_id,
                            ]);
            
                            $this->financeService->saveLedgerEntries(5, date('Y-m-d H:i:s'), 1, '', 'COURIER BILL', $item_data, 135, 0, 0, 0, '', $json_data);
            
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
                                'approval_name' => $approval->approval_name,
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

                            // return response()->json([
                            //     'error' => false,
                            //     'msg' => $approval,
                            // ]);

                            MrCommonApproval::insertOrIgnore($approval);
                        }
                    }
                }
            }
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            $data['msg'] = $th->getMessage();
        }

        return response()->json([
            'error' => false,
            'msg' => 'Date successfully saved and sent to Finance',
            'back' => url('accounting/courier-bill')
        ]);

        // return response()->json([
        //     'error' => true,
        //     'msg' => 'Error: unable to update'
        // ]);
    }

    public function courier_document_view($id){
        $info = DB::table('mr_sample_courier as msc')
        ->leftJoin('hr_unit as unit', 'unit.hr_unit_id', 'msc.shipper_id')
        ->leftJoin('mr_buyer as buyer', 'buyer.b_id', 'msc.receiver_id')
        ->leftJoin('mr_order_entry as moe', 'moe.order_id', 'msc.order_details')
        ->leftJoin('mr_style as mst', 'mst.stl_id', 'moe.mr_style_stl_id')
        ->leftJoin('mr_country as mc', 'mc.cnt_id', 'msc.destination_id')
        ->select(
            'msc.*',
            'unit.hr_unit_short_name as shipper',
            'buyer.b_shortname as buyer',
            'moe.order_code',
            'mst.stl_no',
            //'ba.address',
            'mc.cnt_name as country'
        )
        ->where('msc.id', $id)
        ->first();
        return response()->json($info);
    }

    public function courier_document_to_hod(Request $e){
        $qry = MrSampleCourier::find($e->id);
        $approval_name = 'sample_courier';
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
            'msg' => 'Courier Document successfully sent to HOD',
            'back' => url('merch/sample-courier')
        ]); 
    }

    public function store(Request $e){
        $e->validate([
            "way_bill_number" => "unique:mr_sample_courier,way_bill_number". ($e->id ? ",$e->id" : '')
        ]);
        $cost_center = @$this->financeService->cost_center_by_unit_dept($e->shipper_id, auth()->user()->employee['as_department_id'])->id;
        $qry = $e->id ? MrSampleCourier::find($e->id) : new MrSampleCourier;
        $qry->cost_center_id = $cost_center;
        $qry->shipper_id = $e->shipper_id;
        $qry->receiver_id = $e->receiver_id;
        $qry->order_details = $e->order_details;
        $qry->way_bill_number = $e->way_bill_number;
        $qry->destination_id = $e->destination_id;
        $qry->buyer_address_id = $e->buyer_address;
        $qry->order_qty = $e->order_qty;
        $qry->weight = $e->weight;
        $qry->status = $e->id ? $qry->status : 0;
        $qry->rate = $e->rate;
        $qry->total_price = $e->total_price; //$e->weight * $e->rate;
        $qry->courier_company_id = $e->courier_company_id;
        $qry->created_by = Auth::id();
        $qry->currency_id = '';
        if($qry->save()){ 
            return response()->json([
                'error' => false,
                'msg' => 'Courier Document successfully saved',
                'back' => url('merch/sample-courier')
            ]); 
        }

        return response()->json([
            'error' => true,
            'msg' => 'Unable to save data'
        ]);
    }
}