<?php
namespace App\Services\BillTracking;

use Exception;
use Carbon\Carbon;
use App\User;
use App\Models\Employee;
use App\Models\PmsModels\IOUPO;
use Illuminate\Support\Facades\DB;
use App\Models\PmsModels\Suppliers;
use App\Models\Transport\TrVehicle;
use App\Models\Inventory\MrSupplier;
use App\Models\Transport\TrSupplier;
use App\Models\Commercial\ImportMaster;
use App\Models\PmsModels\IOUAdjustment;
use App\Models\BillTracking\BillReceive;
use App\Models\BillTracking\BillReceiveEntry;
use App\Models\PmsModels\Accounts\Entry;
use App\Models\PmsModels\EmployeeLedger;
use App\Services\Finance\FinanceService;
use App\Models\Commercial\Setup\CnfAgent;
use App\Models\Merch\SubContractSupplier;
use App\Models\PmsModels\SupplierLedgers;
use App\Models\BillTracking\Setup\BillType;
use App\Models\Commercial\InsuranceCompany;
use App\Models\PmsModels\Accounts\EntryItem;
use App\Models\Commercial\Setup\ExportForwarder;
use App\Models\Commercial\Setup\ShippingCompany;
use App\Models\Merch\MrCommonApproval;
use App\Models\PmsModels\Accounts\BillAdjustment;
use App\Models\PmsModels\Accounts\ChartOfAccount;
use App\Models\PmsModels\Accounts\ChequeBookPage;
use App\Models\PmsModels\Accounts\ChequeRegister;
use App\Models\PmsModels\Accounts\CostCentre;
use App\Models\PmsModels\FCLCustomer;
use App\Models\PmsModels\Utilities;
use App\Models\PmsModels\OfficeFactoryRentSupplier;
use App\Models\PmsModels\LicenseRenewalSupplier;
use App\Models\Commercial\CFExportBillMaster;
use App\Models\OS\Unit;
class BillTrackingService
{
    protected $financeService;
    protected const PAYMENT_TYPE = [
        1 => 'cash',
        2 => 'bank-transfer',
        3 => 'others-gl',
        4 => 'cash-and-cheque',
        5 => 'tt-rtgs',
        6 => 'tt-rtgs-cash'
    ];

    //1=Merchandise Supplier,2=PMS Supplier,3=Transport Supplier,4=Shipping Company,5=Export Forwarder,6=Insurance Company,7=Transport Vehicle,8=CnfAgent,9=Buyer,10=Sub Contract,11=FCL Supplier,12=Utilities,13=Office & Factory Rent Suppliers,14=Receivable Local Supplier,15=License Renewal Suppliers
    protected const SUPPLIER_TYPE = [
        0 => 'App\User',
        1 => 'App\Models\Merch\Supplier',
        2 => 'App\Models\PmsModels\Suppliers',
        3 => 'App\Models\Transport\TrSupplier',
        4 => 'App\Models\Commercial\Setup\ShippingCompany',
        5 => 'App\Models\Commercial\Setup\ExportForwarder',
        6 => 'App\Models\Commercial\Setup\InsuranceCompanyName',
        7 => 'App\Models\Transport\TrVehicle',
        8 => 'App\Models\Commercial\Setup\CnfAgent',
        9 => 'App\Models\Commercial\MrBuyer',
        10 => 'App\Models\Merch\SubContractSupplier',
        11 => 'App\Models\PmsModels\FCLCustomer',
        12 => 'App\Models\PmsModels\Utilities',
        13 => 'App\Models\PmsModels\OfficeFactoryRentSupplier',
        15 => 'App\Models\PmsModels\LicenseRenewalSupplier',
    ];
    public function __construct(FinanceService $financeService)
    {
        $this->financeService = $financeService;
        ini_set('zlib.output_compression', 1);
    }

    public function getCashLedger($unit_id){
        $qry = ChartOfAccount::whereIn('account_group_id', [221, 222])->where('unit_id', $unit_id);
        if($qry->exists()){
            return $qry->first()->id;
        }

        return 0;
    }

    public function insurance_list(int $insurance_company_id,int $bill_rcv_id = null)
    {
        $query =  DB::table('mbmcomm.btb_child_insurance as bci')
        ->leftJoin('mbmcomm.btb_master as b','bci.btb_master_id','b.id')
        ->leftJoin('mbmcomm.btb_child as bc','bci.btb_child_id','bc.id')
        ->leftJoin('cm_file as f','b.file_id','f.id')
        ->leftJoin('currencies as c','b.lc_currency','c.id')
        ->selectRaw("bci.id,b.lc_number,bci.mc_prefix_code,bci.marine_cover_date as mc_date,
        bc.amend_value,bci.insurance_charge,bci.receipt_no,c.currency_symbol as currency,f.hr_unit as unit_id")
        ->where([['b.insurance_company_id',$insurance_company_id]])
        ->where('bci.marine_cover_date','>=','2024-01-01');
        if($bill_rcv_id)
        {
            $query->where(function($q) use ($bill_rcv_id){
                $q->where('bci.bill_rcv_id',$bill_rcv_id)->orWhereNull('bci.bill_rcv_id');
            });
        }else{
            $query->whereNull('bci.bill_rcv_id');
        }
        $query = $query->orderBy('bci.id','asc')
        ->orderBy('bci.marine_cover_date','asc')
        ->get();
        return $query;
    }

    public function journal($billReceive, $approval, $cheque_type = null, $get_employee_id = null, $request)
    {
        $journal_date = date('Y-m-d H:i:s');
        if(in_array($request->payment_method, [5, 6]) && $request->payment_date){
            $journal_date = date('Y-m-d H:i:s', strtotime($request->payment_date));
        }
        
        //dd($request->all());
        //dd($get_employee_id['id']);
        $data['status'] = false;
        DB::beginTransaction();
        try {
            $cqn = "";
            if(in_array($request->payment_method, [2,4])){
                $cqn = ', CQ No :: '. ($request->existing_cheque ? $request->existing_cheque : $request->cheque_number);
            }

            $default_coa = accountDefaultSettings();

            if($billReceive->cost_center){
                $cost_center = $billReceive->cost_center;
            } else {
                $cost_center = $this->financeService->cost_center_by_unit_dept($billReceive->unit_id,$billReceive->department_id);
                $cost_center = $cost_center ? $cost_center->id : null;
            }

            $rate = getExchangeRates(1, date('Y-m-d H:i:s'), date('Y-m-d H:i:s'));
            $exchangeRateId = isset($rate['rate']->id) ? $rate['rate']->id : false;
            $exchangeRate = $billReceive->currencyData->pms_currency->code != 'BDT' ? $rate['rates'][$billReceive->currencyData->pms_currency->id]['rate'] : 0;

            $vat_amount = $billReceive->vat_amount > 0 && $exchangeRate > 0 ? number_format($billReceive->vat_amount *  $exchangeRate,2,'.','') : $billReceive->vat_amount;
            $tax_amount = $billReceive->tax_amount > 0 && $exchangeRate > 0 ? number_format($billReceive->tax_amount *  $exchangeRate,2,'.','') : $billReceive->tax_amount;
            $bill_amount =  $exchangeRate > 0 ? number_format(($billReceive->amount - ($vat_amount + $tax_amount)) *  $exchangeRate,2,'.','') : ($billReceive->amount - ($vat_amount + $tax_amount));
            // dd($vat_amount, $tax_amount, $bill_amount);
            if($billReceive->cheque_amount > 0 && $billReceive->payment_method == 2 && $get_employee_id){
                $bill_amount = $billReceive->cheque_amount;
            }

            $bill_rcv_credit_acc_id = $bill_rcv_credit_account = $bill_rcv_credit_acc_id2 = '';
            $employee_name = $billReceive->author->name;
            $employee_id = $billReceive->author->associate_id;
            $vat_acc_id  = $default_coa['vat_payable'];
            $tax_acc_id  = $default_coa['tax_payable'];
            $iouData = [];
            $total_aj_amount = 0;

            $cash_ledger = $this->getCashLedger($billReceive->unit_id);
            if(in_array($request->payment_method, [1,4]) && !$cash_ledger){
                $data['message'] = 'Cash ledger missing. Please contact with Finance Dept. for the support. Ext: 1107';
                return $data;
            }
            
            $bill_rcv_credit_account = $bank_name = $supplier_name = '';
            if($billReceive->supplier_id > 0){
                $sup_info = $this->supplier_info($billReceive);
                $supplier_name = ', Supplier :: '.$sup_info['supplier_name'];
            }            

            if($billReceive->payment_method == 1)
            {
                $bill_rcv_credit_acc_id  = $cash_ledger; //$default_coa['cash_in_hand_account'];
                $bill_rcv_credit_account =  "Cash in hand for bill settlement :: [Bill NO:: ".$billReceive->invoice_no."]";
            }elseif($billReceive->payment_method == 2 || $billReceive->payment_method == 5){
                $pms_bank = DB::table('pms.bank_accounts')->select('bank_name','number','chart_of_account_id')->where('id',$billReceive->bank_id)->first();
                $bill_rcv_credit_acc_id  = $pms_bank->chart_of_account_id;
                $bill_rcv_credit_account =  'Bill Settlement through '.$pms_bank->bank_name.' ('.$pms_bank->number.')'." [Bill NO:: ".$billReceive->invoice_no."]".$cqn;
                $bank_name = ', Bank :: '.$pms_bank->bank_name.' ('.$pms_bank->number.')'.$cqn;
            }elseif($billReceive->payment_method == 4 || $billReceive->payment_method == 6){
                $bill_rcv_credit_acc_id  = $cash_ledger; //$default_coa['cash_in_hand_account'];
                $pms_bank = DB::table('pms.bank_accounts')->select('bank_name','number','chart_of_account_id')->where('id',$billReceive->bank_id)->first();
                $bill_rcv_credit_acc_id2 = $pms_bank->chart_of_account_id;
                $bill_rcv_credit_account = 'Bill Settlement through Bank and Cash :: Bank - '.$pms_bank->bank_name.' ('.$pms_bank->number.')'.", [Bill NO:: ".$billReceive->invoice_no."]".$cqn;
                $bank_name = ', Bank :: '.$pms_bank->bank_name.' ('.$pms_bank->number.')'.$cqn;
            }else{

                $bill_rcv_credit_acc_id  = $default_coa['emp_adv_coa'];
                //dd($bill_rcv_credit_acc_id);
                if($billReceive->iou_adjust == 2 && $billReceive->iou_id)
                {
                    $iou_list = IOUAdjustment::with('debit_coa','employee')
                    ->where('id',$billReceive->iou_id)
                    ->whereNotNull('paid_by')->get();
                 }elseif ($billReceive->iou_adjust == 1) {
                    $iou_list = IOUAdjustment::with('debit_coa','employee')
                    ->where([['created_by',$billReceive->author_id ? $billReceive->author_id : $billReceive->created_by],['aj_status','<>',2]])
                    ->whereNotNull('paid_by')
                    ->orderBy('id','asc')
                    ->get();
                }
                //dd(count($iou_list));

                if(count($iou_list) > 0)
                {

                    $payable_amount = $billReceive->payable_amount > 0 ? $billReceive->payable_amount : 0;
                    $billAmount = $bill_amount + ($billReceive->receivable_amount ? $billReceive->receivable_amount : 0);
                    $iouAmount = collect($iou_list)->map(function($i){
                        return $i->total_amount - ($i->total_rcvd_amount ?? 0);
                    })->sum(); //$tax_amount - $vat_amount;
                    // dd($iouAmount,$payable_amount,$billAmount);
                   // dd('PA/IA: '. ($payable_amount + $iouAmount),  'BA: '.$billAmount);
                    if(($iouAmount + $payable_amount) >= $billAmount)
                    {
                        foreach ($iou_list as $key => $iou) {
                            if($billAmount > 0)
                            {
                                //dd('PA/IA: '. ($payable_amount + $iouAmount),  'BA: '.$billAmount);
                                $iou_data = IOUAdjustment::find($iou->id);
                                $iou_total_aj_amount = 0;
                                $iou_due_amount = $iou_data->total_amount - ($iou_data->total_rcvd_amount ?? 0);
                                $adjusted_amount = $iou_due_amount == $billAmount ? $billAmount : ($iou_due_amount > $billAmount ? $billAmount : $iou_due_amount);
                                $billAmount -= $adjusted_amount;
                                $iou_data->total_rcvd_amount += $adjusted_amount;
                                $iou_total_aj_amount += $adjusted_amount;
                                $total_aj_amount += $adjusted_amount;
                                $iou_data->aj_status = $iou_data->total_rcvd_amount == $iou_data->total_amount ? 2 : 1;//1=Partial,2=Full
                                $iou_data->save();
                                $iouData[] = $iou_data->iou_code;
                                DB::table('mbm_bt.bill_receive_iou')->insert(['bill_recieve_id'=>$billReceive->id,'iou_id'=>$iou_data->id,'amount'=>$iou_total_aj_amount,'created_by'=>auth()->user()->id,'created_at'=>date('Y-m-d H:i:s')]);

                            }
                            $bill_rcv_credit_account = 'IOU No. '.rtrim(implode(', ',$iouData),', ').' Adjustment '.$employee_name.' ['.$employee_id.']'." for bill settlement :: [Invoice No. ".$billReceive->invoice_no."]";
                        }

                    }else{
                        $data['message'] = "IOU amount $iouAmount not enough to adjust bill!";
                        return $data;
                    }
                }else{
                    $data['message'] = 'No IOU Data Found to Adjust!';
                    return $data;
                }
            }

            if ($billReceive->bill_receive_type == 13) {

                $supplier = $this->supplier_info($billReceive);
                $debit_acc_id = $supplier['credit_account_id'];
                $credit_acc_id =  $bill_rcv_credit_acc_id;
                $btb_insurance = DB::table('mbmcomm.btb_child_insurance as bci')
                ->join('mbmcomm.btb_master as b','bci.btb_master_id','b.id')
                ->join('mbmcomm.setup_insurance_company_name as ic','b.insurance_company_id','ic.id')
                ->join('mbmcomm.setup_lc_type as lt','b.lc_type_id','lt.id')
                ->selectRaw("bci.id,bci.mc_prefix_code,bci.insurance_charge,bci.marine_cover_date,
                bci.btb_master_id,b.lc_number,b.insurance_company_id,ic.company_name,b.lc_status,lt.lc_type_name,bci.receipt_no")
                ->where('bci.bill_rcv_id',$billReceive->id)
                ->first();
                // $total_mc = collect($btb_insurances)->count();
                $counter = 0;
                if($btb_insurance)
                {
                    $json_details = [];
                    $json_details[] =  ['key'=> 'ILC NO.','value'=> $btb_insurance->lc_number];
                    $json_details[] =  ['key'=> 'FOREIGN/LOCAL','value'=> strtoupper($btb_insurance->lc_status)];
                    $json_details[] =  ['key'=> 'L/C TYPE','value'=> $btb_insurance->lc_type_name];
                    $json_details[] =  ['key'=> 'INSURANCE COMPANY','value'=> $btb_insurance->company_name];
                    $json_details[] =  ['key'=> 'MC NO','value'=> $btb_insurance->mc_prefix_code];
                    $json_details[] =  ['key'=> 'RECEIPT NO','value'=> $btb_insurance->receipt_no];
                    $json_details[] =  ['key'=> 'MC DATE','value'=> date('d-M-y',strtotime($btb_insurance->marine_cover_date))];
                    $json_data = (object)[
                        'source_point' => strtoupper($billReceive->bill->bill_type).' BILL',
                        'show_json_data' => 1,
                        'details' => $json_details,
                        'subject_id' => $billReceive->id,
                        'subject_type' => 'Bill Settlement',
                        'unit_id' => $billReceive->unit_id,
                        'random_code' => isset($request->random_code) ? $request->random_code : ""
                    ];

                    $item_data = [];
                    array_push($item_data, [
                        'cost_centre_id' => $cost_center ? $cost_center : null,
                        'chart_of_account_id' => $debit_acc_id,
                        'debit' => $billReceive->payment_method == 3 || $billReceive->payment_method == 2 ? $bill_amount : ($billReceive->payable_amount + $billReceive->cheque_amount),
                        'credit' => 0,
                        'narration' => $billReceive->remarks ?? $supplier['supplier_name']." ".$billReceive->bill->bill_type." bill settlement :: [Invoice No. ".$billReceive->invoice_no."]",
                        'type' => 'Bill Settlement',
                        'source' => $billReceive->id
                    ]);

                    if($billReceive->payable_amount > 0){
                        if($bill_rcv_credit_acc_id2){
                            array_push($item_data, [
                                'cost_centre_id' => $cost_center ? $cost_center : null,
                                'chart_of_account_id' =>  $bill_rcv_credit_acc_id2,
                                'debit' => 0,
                                'credit' => $billReceive->cheque_amount,
                                'narration' => $bill_rcv_credit_account,
                                'type' => 'Bill Settlement',
                                'source' => $billReceive->id,
                            ]);
                        }

                        array_push($item_data, [
                            'cost_centre_id' => $cost_center ? $cost_center : null,
                            'chart_of_account_id' => $cash_ledger, //$default_coa['cash_in_hand_account'],
                            'debit' => 0,
                            'credit' => $billReceive->payable_amount,
                            'narration' => "Bill adjustment [Invoice No. ".$billReceive->invoice_no."] :: cash credit",
                            'type' => 'Bill Settlement',
                            'source' => $billReceive->id
                        ]);

                        if($billReceive->payment_method == 3){
                            array_push($item_data, [
                                'cost_centre_id' => $cost_center,
                                'chart_of_account_id' => $bill_rcv_credit_acc_id,
                                'debit' => 0,
                                'credit' => $billReceive->amount - $billReceive->payable_amount,
                                'narration' => $billReceive->remarks ?? $billReceive->bill->bill_type." bill settlement :: [Invoice No. ".$billReceive->invoice_no."]",
                                'type' => 'Bill Settlement',
                                'source' => $billReceive->id,
                            ]);
                        }
                    }elseif($billReceive->receivable_amount > 0){
                        array_push($item_data, [
                            'cost_centre_id' => $cost_center ? $cost_center : null,
                            'chart_of_account_id' => $cash_ledger, //$default_coa['cash_in_hand_account'],
                            'debit' => $billReceive->receivable_amount,
                            'credit' => 0,
                            'narration' => "Bill adjustment [Invoice No. ".$billReceive->invoice_no."] :: cash debit",
                            'type' => 'Bill Settlement',
                            'source' => $billReceive->id
                        ]);
                        array_push($item_data, [
                            'cost_centre_id' => $cost_center ? $cost_center : null,
                            'chart_of_account_id' =>  $credit_acc_id,
                            'debit' => 0,
                            'credit' => $bill_amount + $billReceive->receivable_amount,
                            'narration' => $bill_rcv_credit_account,
                            'type' => 'Bill Settlement',
                            'source' => $billReceive->id,
                        ]);
                    }else{
                        array_push($item_data, [
                            'cost_centre_id' => $cost_center ? $cost_center : null,
                            'chart_of_account_id' =>  $credit_acc_id,
                            'debit' => 0,
                            'credit' => $bill_amount,
                            'narration' => $bill_rcv_credit_account,
                            'type' => 'Bill Settlement',
                            'source' => $billReceive->id,
                        ]);
                    }
                    $debitSum = number_format(collect($item_data)->sum('debit'), 2, '.', '');
                    $creditSum = number_format(collect($item_data)->sum('credit'), 2, '.', '');

                    if ($debitSum != $creditSum) {
                        $data['status'] = false;
                        $data['message'] = 'Journal debit and credit balance mismatch';
                        return $data;
                    }
                    $journal = $this->financeService->saveLedgerEntries(5, $journal_date, 1, '', $bill_rcv_credit_account.$supplier_name, $item_data,  $exchangeRateId , 0, 0, 0, 0, $json_data);//LS = Loan Settlement

                    if($journal['success'] == true)
                    {
                        $data['status'] = true;
                        $data['random_code'] = $journal['random_code'];
                        $data['entry'] = $journal['entry'];
                        if($billReceive->supplier_id)
                        {
                            $supplier_ledger = (object)[
                                'supplier_id' => $billReceive->supplier_id,
                                'date' => date('Y-m-d'),
                                'debit' => $billReceive->amount,
                                'credit' => 0,
                                'payment_type' => self::PAYMENT_TYPE[$billReceive->payment_method],
                                'payment_details' => $billReceive->bill->bill_type.' Bill Settlement',
                                'notes' => $billReceive->bill->bill_type." Bill Settlement :: [Bill NO:: ".$billReceive->invoice_no."]". $cqn,
                                'bank_account_id' => 0,
                                'supplier_payment_id' => 0,
                                'exchange_rate_id' =>  $exchangeRateId,
                                'supplier_type'=> $supplier['supplier_type'],
                                'entry_id' => $journal['entry']->id
                            ];
                            $supplier_ledger_data =  $this->financeService->saveSupplierLedger($supplier_ledger,$supplier['supplier_type']);
                        }
                        $vat_tax_item = [];
                        if($vat_amount > 0 || $tax_amount > 0)
                        {
                            $json_details = [];
                            $json_details[] =  ['key'=> 'INVOICE NO.','value'=> $billReceive->invoice_no];
                            $json_details[] =  ['key'=> 'ILC NO.','value'=> $btb_insurance->lc_number];
                            $json_details[] =  ['key'=> 'FOREIGN/LOCAL','value'=> strtoupper($btb_insurance->lc_status)];
                            $json_details[] =  ['key'=> 'L/C TYPE','value'=> $btb_insurance->lc_type_name];
                            $json_details[] =  ['key'=> 'INSURANCE COMPANY','value'=> $btb_insurance->company_name];
                            $json_details[] =  ['key'=> 'MC NO','value'=> $btb_insurance->mc_prefix_code];
                            $json_details[] =  ['key'=> 'RECEIPT NO','value'=> $btb_insurance->receipt_no];
                            $json_details[] =  ['key'=> 'MC DATE','value'=> date('d-M-y',strtotime($btb_insurance->marine_cover_date))];
                            $json_details[] =  ['key'=> 'BILL AMOUNT','value'=> $billReceive->amount];

                            array_push($vat_tax_item, [
                                'cost_centre_id' => $cost_center ? $cost_center : null,
                                'chart_of_account_id' => $debit_acc_id,
                                'debit' => $vat_amount + $tax_amount,
                                'credit' => 0,
                                'narration' =>  "Bill adjustment [Invoice No. ".$billReceive->invoice_no."] :: Vat & Tax". $cqn,
                                'type' => 'Bill Settlement',
                                'source' => $billReceive->id
                            ]);
                            if($vat_amount > 0)
                            {
                                array_push($vat_tax_item, [
                                    'cost_centre_id' => $cost_center ? $cost_center : null,
                                    'chart_of_account_id' => $vat_acc_id ,
                                    'debit' => 0,
                                    'credit' => $vat_amount,
                                    'narration' => "Bill adjustment [Invoice No. ".$billReceive->invoice_no."] :: vat credit",
                                    'type' =>  'Bill Vat & Tax',
                                    'source' => $billReceive->id,
                                ]);
                                $json_data->details[] = ['key'=> 'VAT AMOUNT','value'=> 'BDT '.number_format($vat_amount,2,'.',',')];
                            }
                            if($tax_amount > 0)
                            {
                                array_push($vat_tax_item, [
                                    'cost_centre_id' => $cost_center ? $cost_center : null,
                                    'chart_of_account_id' => $tax_acc_id ,
                                    'debit' => 0,
                                    'credit' => $tax_amount,
                                    'narration' => "Bill adjustment [Invoice No. ".$billReceive->invoice_no."]:: tax credit",
                                    'type' =>  'Bill Vat & Tax',
                                    'source' => $billReceive->id,
                                ]);
                                $json_data->details[] = ['key'=> 'TAX AMOUNT','value'=> 'BDT '.number_format($tax_amount,2,'.',',')];
                            }
                            if($exchangeRate > 0)
                            {
                                $json_details[] =  ['key'=> 'CURRENCY','value'=> $billReceive->currencyData->pms_currency->code];
                                $json_details[] =  ['key'=> 'EXCHANGE RATE','value'=> $exchangeRate];
                            }
                            $json_details[] =  ['key'=> 'DATE','value'=> date('d-M-y')];
                            $json_data = (object)[
                                'source_point' => strtoupper($billReceive->bill->bill_type).' BILL',
                                'show_json_data' => 1,
                                'details' => $json_details,
                                'subject_id' => $billReceive->id,
                                'subject_type' => 'Bill Vat & Tax',
                                'unit_id' => $billReceive->unit_id
                            ];

                            $debitSum = number_format(collect($vat_tax_item)->sum('debit'), 2, '.', '');
                            $creditSum = number_format(collect($vat_tax_item)->sum('credit'), 2, '.', '');

                            if ($debitSum != $creditSum) {
                                $data['status'] = false;
                                $data['message'] = 'Journal debit and credit balance mismatch, l-757';
                                return $data;
                            }
                            $vat_tax_journal = $this->financeService->saveLedgerEntries(5, $journal_date, 1, '', 'Bill Vat & Tax :: Bill No - '. $billReceive->invoice_no. $bank_name . $supplier_name, $vat_tax_item,  $exchangeRateId , 0, 0, 0, 0, $json_data);//LS = Loan Settlement
                            $data['vat_tax_entry'] = $vat_tax_journal['entry'];

                            if($vat_tax_journal['success'] == true)
                            {
                                $supplier_ledger = (object)[
                                    'supplier_id' => $billReceive->supplier_id,
                                    'date' => date('Y-m-d'),
                                    'debit' => $vat_amount + $tax_amount,
                                    'credit' => 0,
                                    'payment_type' => self::PAYMENT_TYPE[$billReceive->payment_method],
                                    'payment_details' => $billReceive->bill->bill_type.' Bill Vat & Tax',
                                    'notes' => $billReceive->bill->bill_type." Bill  Vat & Tax :: [Bill NO:: ".$billReceive->invoice_no."]". $cqn,
                                    'bank_account_id' => 0,
                                    'supplier_payment_id' => 0,
                                    'exchange_rate_id' =>  $exchangeRateId,
                                    'supplier_type'=> $supplier['supplier_type'],
                                    'entry_id' => $vat_tax_journal['entry']->id
                                ];
                                $supplier_ledger_data =  $this->financeService->saveSupplierLedger($supplier_ledger,$supplier['supplier_type']);
                            }

                        }

                        if($billReceive->bank_id){
                            $json_journal = [];
                            $existing_cheque = $request->existing_cheque;
                            if(!in_array($billReceive->payment_method, [5,6])){
                                $narration = "";
                                if($existing_cheque){
                                    $ex_cr_cq = ChequeRegister::where('cheque_number', $existing_cheque);
                                    if(!$ex_cr_cq->exists()){
                                        DB::rollback();
                                        $data['status'] = false;
                                        $data['message'] = 'Existing Cheque Not Found';
                                        return $data;
                                    }

                                    $ex_cr_data = $ex_cr_cq->first();
                                    if($ex_cr_data->subject_id != $billReceive->supplier_id){
                                        DB::rollback();
                                        $data['status'] = false;
                                        $data['message'] = 'Bill supplier and cheque supplier not same';
                                        return $data;
                                    }

                                    if($ex_cr_data->json_journal){
                                        $json_journal_decodes = json_decode($ex_cr_data->json_journal);
                                        foreach($json_journal_decodes as $json_journal_decode){
                                            $json_journal[] = [
                                                "entry_id" => $json_journal_decode->entry_id,
                                                "code" => $json_journal_decode->code
                                            ];
                                        }
                                    }

                                    $bill_amount += $ex_cr_data->amount;
                                    $tax_amount += $ex_cr_data->tax;
                                    $vat_amount += $ex_cr_data->vat;
                                    $narration .= $ex_cr_data->narration;
                                }

                                $cheque_book_page = DB::table('pms.cheque_book_pages as cbp')
                                ->join('pms.cheque_books as cb','cbp.cheque_book_id','cb.id')
                                ->leftJoin('pms.cheque_registers as cr','cbp.id','cr.cheque_book_page_id')
                                ->where('cb.bank_account_id',$billReceive->bank_id)
                                ->where('cbp.is_damaged','<>',1);

                                if($existing_cheque){
                                    $cheque_book_page = $cheque_book_page->where('cbp.page_number', $existing_cheque);
                                } else {
                                    $cheque_book_page = $cheque_book_page->whereNull('cr.id');
                                }

                                $cheque_book_page = $cheque_book_page->select('cbp.*')
                                ->orderBy('cbp.id','asc')
                                ->first();

                                if($cheque_book_page)
                                {
                                    if($cheque_type === 'Cash'){
                                        $cheque_type = 'cash';
                                    }

                                    $get_supplier_name = ""; //$billReceive->supplier_name;
                                    if($get_employee_id){
                                        $emp_info = Employee::find($get_employee_id['id']);
                                        $get_supplier_name = $emp_info->as_name;
                                        $narration .= $request && $request->comment ? $request->comment : 'Employee Resignation Benefit :: '.$get_supplier_name.' ['.$emp_info->associate_id.']';
                                        $supplier_id = $get_employee_id['id'];
                                        $supplier_type = 'App\Models\Employee';
                                    } else if($billReceive->supplier_id){
                                        $get_supplier_name = $billReceive->supplier_name;
                                        $narration .= $approval->comment;
                                        $supplier_id = $billReceive->supplier_id;
                                        $supplier_type = self::SUPPLIER_TYPE[$supplier['supplier_type']];
                                    }

                                    if($request->beneficiary){
                                        $get_supplier_name = $request->beneficiary;
                                    }

                                    $json_journal[] = [
                                        "entry_id" => $journal['entry']->id,
                                        "code" => $journal['entry']->code
                                    ];

                                    $cr_data = [
                                        'cheque_number' => $cheque_book_page->page_number //$existing_cheque
                                    ];

                                    if($existing_cheque){
                                        $update_data = [
                                            'amount' => $bill_amount,
                                            'narration' => $narration,
                                            'tax' => $tax_amount,
                                            'vat' => $vat_amount,
                                            'json_journal' => json_encode($json_journal)
                                        ];
                                    } else {
                                        $update_data = [
                                            'bank_account_id' => $billReceive->bank_id,
                                            'entry_id' => $journal['entry']->id,
                                            'supplier_ledger_id' => $billReceive->supplier_id ? $supplier_ledger_data['id'] : NULL,
                                            'cheque_number' => $cheque_book_page->page_number,
                                            'cheque_date' => date('Y-m-d'),
                                            'source' => 'bank-payment',
                                            'type' => $cheque_type ? $cheque_type : 'cheque',
                                            'debit_credit' => 'C',
                                            'amount' => $bill_amount,
                                            'narration' => $narration,
                                            'cheque_book_page_id' => $cheque_book_page->id,
                                            'subject_type' => $supplier_type,
                                            'subject_id' => $supplier_id,
                                            'beneficiary' => $cheque_type == 'cash' && $billReceive->supplier_id ? 'CASH' : $get_supplier_name,
                                            'tax' => $tax_amount,
                                            'vat' => $vat_amount,
                                            'json_journal' => json_encode($json_journal)
                                        ];
                                    }

                                    $register = ChequeRegister::updateOrCreate($cr_data, $update_data);
                                    if($register){
                                        ChequeBookPage::find($cheque_book_page->id)->update([
                                            'entry_id' => $journal['entry']->id,
                                            'json_journal' => json_encode($json_journal)
                                        ]);
                                        BillReceive::find($billReceive->id)->update(['cheque_register_id'=>$register->id]);
                                    } else {
                                        DB::rollback();
                                        $data['status'] = false;
                                        $data['message'] = 'Cheque book register failed';
                                        return $data;
                                    }
                                }else{
                                    DB::rollback();
                                    $data['status'] = false;
                                    $data['message'] = 'No cheque book page found';
                                    return $data;
                                }
                            }
                        }
                    }else{
                        DB::rollback();
                        $data['status'] = false;
                        $data['message'] = 'Failed to create payment journal';
                        return $data;
                    }
                }else{
                    $data['message'] = 'No Insurance Data Found!';
                }
            }

            //sample courier document bill section start
            elseif($billReceive->bill_receive_type == 115){
                // dd($billReceive);
                $crr_name = '';
                $payable_acc = 181;
                $suptype = 4;
                // if($billReceive->suptype == 1){
                    $courier = MrSupplier::find($billReceive->supplier_id);
                    $crr_name = $courier->sup_name;
                    $payable_acc = $courier->payable_account_id;
                // } 
                // else if($billReceive->suptype == 5){
                //     $courier = MrSupplier::find($billReceive->supplier_id);
                //     $crr_name = $courier->sup_name;
                //     $payable_acc = $courier->payable_account_id;
                //     $suptype = 5;
                // }

                $json_data = (object)[
                    'source_point' => 'COURIER ('.$crr_name.') BILL PAYMENT',
                    'show_json_data' => 1,
                    'details' => [
                        ['key'=> 'COURIER','value'=> $crr_name],
                        ['key'=> 'BILL TYPE','value'=> 'Courier Sample Document Bill (Export)'],
                        ['key'=> 'BILL NO.','value'=> $billReceive->invoice_no],
                        ['key'=> 'AMOUNT','value'=> 'BDT '.$billReceive->amount],
                        ['key'=> 'DATE','value'=> date('d-M-Y h:i:s A')],
                    ],
                    'subject_id' => $billReceive->id,
                    'subject_type' => 'courier-bill-payment',
                    'unit_id' => $billReceive->unit_id,
                    'random_code' => isset($request->random_code) ? $request->random_code : auth()->user()->id . '-'. date('ymdHis') . '-'. rand(1000, 9999) . '-'. uniqid()
                ];

                $items[] = [
                    'cost_centre_id' => $billReceive->cost_center,
                    'chart_of_account_id' => (int) $payable_acc, //5020214 - Courier Charge (Export),
                    'debit' => $bill_amount,
                    'credit' => 0,
                    'narration' => 'Courier Bill Payment :: Courier - '. $crr_name,
                    'type' => 'courier-bill-payment',
                    'source' => $billReceive->id,
                    'supplier_type' => $suptype,
                    'supplier_id' => $billReceive->supplier_id
                ];

                $items[] = [
                    'cost_centre_id' => $billReceive->cost_center,
                    'chart_of_account_id' => $bill_rcv_credit_acc_id,
                    'debit' => 0,
                    'credit' => $bill_amount,
                    'narration' => 'Courier Bill Payment ::  '.($billReceive->payment_method == 2 ? 'Bank' : 'Cash').' Credit'. $cqn,
                    'type' => 'courier-bill-payment',
                    'source' => $billReceive->id,
                    'supplier_type' => $suptype,
                    'supplier_id' => $billReceive->supplier_id
                ];
                
                $debitSum = number_format(collect($items)->sum('debit'), 2, '.', '');
                $creditSum = number_format(collect($items)->sum('credit'), 2, '.', '');

                if ($debitSum != $creditSum) {
                    $data['status'] = false;
                    $data['message'] = 'Journal debit and credit balance mismatch at '.__FILE__.' and line '.__LINE__;
                    return $data;
                }
                $journal = $this->financeService->saveLedgerEntries(5, $journal_date, 1, '', 'Courier ('.$crr_name.') Bill Payment :: Bill No - '. $billReceive->invoice_no . $bank_name . $supplier_name, $items,  $exchangeRateId , 0, 0, 0, 0, $json_data);
                // dd($journal);
                if($journal['success'] == true){
                    $data['entry'] = $journal['entry'];
                    $data['message'] = $journal['message'];
                    $data['status'] = true;
                    if($billReceive->supplier_id > 0){
                        $entry_item = EntryItem::where('entry_id', $journal['entry']->id)->where('debit_credit', 'D')->where('amount', $bill_amount)->first();
                        $supplier_ledger = (object)[
                            'supplier_id' => $billReceive->supplier_id,
                            'date' => date('Y-m-d'),
                            'debit' => $bill_amount,
                            'credit' => 0,
                            'payment_type' => self::PAYMENT_TYPE[$billReceive->payment_method],
                            'payment_details' => $billReceive->bill->bill_type.' Bill Settlement',
                            'notes' => $billReceive->bill->bill_type." Bill Settlement :: [Bill NO:: ".$billReceive->invoice_no."]". $cqn,
                            'bank_account_id' => 0,
                            'supplier_payment_id' => 0,
                            'exchange_rate_id' =>  $exchangeRateId,
                            'supplier_type'=> $suptype,
                            'entry_id' => $journal['entry']->id,
                            'coa_id' => (int) $payable_acc,
                            'entry_item_id' => $entry_item ? $entry_item->id : NULL
                        ];
                        $this->financeService->saveSupplierLedger($supplier_ledger, $suptype, $payable_acc);
                    }

                    $data['random_code'] = $journal['random_code'];

                    //vat/tax part start if available
                    $debit_acc_id = $payable_acc;
                    //vat and tax
                    $vat_tax_item = [];
                    // dd($vat_amount, $tax_amount);
                    if($vat_amount > 0 || $tax_amount > 0){
                        // dd($vat_amount, $tax_amount);
                        $json_details = [];
                        $json_details[] =  ['key'=> 'INVOICE NO.','value'=> $billReceive->invoice_no];

                        if($billReceive->supplier_id && $crr_name){
                            $json_details[] =  ['key'=> 'Courier','value'=> $crr_name];
                        }

                        $json_details[] =  ['key'=> 'BILL AMOUNT','value'=> $billReceive->amount];
                        $json_data = (object)[
                            'source_point' => strtoupper($billReceive->bill->bill_type).' BILL',
                            'show_json_data' => 1,
                            'details' => $json_details,
                            'subject_id' => $billReceive->id,
                            'subject_type' => 'Bill Vat & Tax',
                            'unit_id' => $billReceive->unit_id
                        ];

                        array_push($vat_tax_item, [
                            'cost_centre_id' => $billReceive->cost_center,
                            'chart_of_account_id' => $debit_acc_id,
                            'debit' => $vat_amount + $tax_amount,
                            'credit' => 0,
                            'narration' =>  "Bill adjustment [Invoice No. ".$billReceive->invoice_no."] :: Vat & Tax". $cqn,
                            'type' => 'Bill Vat & Tax',
                            'source' => $billReceive->id,
                            'supplier_type' => $suptype,
                            'supplier_id' => $billReceive->supplier_id
                        ]);

                        if($vat_amount > 0){
                            array_push($vat_tax_item, [
                                'cost_centre_id' => $billReceive->cost_center,
                                'chart_of_account_id' => $vat_acc_id,
                                'debit' => 0,
                                'credit' => $vat_amount,
                                'narration' => "Bill adjustment [Invoice No. ".$billReceive->invoice_no."] :: vat credit",
                                'type' =>  'Bill Vat & Tax',
                                'source' => $billReceive->id,
                                'supplier_type' => $suptype,
                                'supplier_id' => $billReceive->supplier_id
                            ]);
                            $json_data->details[] = [
                                'key'=> 'VAT AMOUNT','value'=> 'BDT '.number_format($vat_amount,2,'.',',')
                            ];
                        }

                        if($tax_amount > 0){
                            array_push($vat_tax_item, [
                                'cost_centre_id' => $billReceive->cost_center,
                                'chart_of_account_id' => $tax_acc_id,
                                'debit' => 0,
                                'credit' => $tax_amount,
                                'narration' => "Bill adjustment [Invoice No. ".$billReceive->invoice_no."]:: tax credit",
                                'type' =>  'Bill Vat & Tax',
                                'source' => $billReceive->id,
                                'supplier_type' => $suptype,
                                'supplier_id' => $billReceive->supplier_id
                            ]);
                            $json_data->details[] = [
                                'key'=> 'TAX AMOUNT','value'=> 'BDT '.number_format($tax_amount,2,'.',',')
                            ];
                        }

                        if($exchangeRate > 0){
                            $json_details[] =  ['key'=> 'CURRENCY','value'=> $billReceive->currencyData->pms_currency->code];
                            $json_details[] =  ['key'=> 'EXCHANGE RATE','value'=> $exchangeRate];
                        }

                        $json_details[] =  ['key'=> 'DATE','value'=> date('d-M-y')];
                        $json_data = (object)[
                            'source_point' => strtoupper($billReceive->bill->bill_type).' BILL',
                            'show_json_data' => 1,
                            'details' => $json_details,
                            'subject_id' => $billReceive->id,
                            'subject_type' => 'Bill Vat & Tax',
                            'unit_id' => $billReceive->unit_id,
                            'random_code' => isset($data['random_code']) ? $data['random_code'] : auth()->user()->id . '-'. date('ymdHis') . '-'. rand(1000, 9999) . '-'. uniqid()
                        ];
                        $debitSum = number_format(collect($vat_tax_item)->sum('debit'), 2, '.', '');
                        $creditSum = number_format(collect($vat_tax_item)->sum('credit'), 2, '.', '');
                        // dd($debitSum, $creditSum);

                        if ($debitSum != $creditSum) {
                            $data['status'] = false;
                            $data['message'] = 'Journal debit and credit balance mismatch at '.__FILE__.' and line '.__LINE__;
                            return $data;
                        }
                        // dd($data, $json_data, $vat_tax_item);
                        $vat_tax_journal = $this->financeService->saveLedgerEntries(5, $journal_date, 1, '', 'Bill Vat & Tax :: Bill No - '. $billReceive->invoice_no . $bank_name . $supplier_name, $vat_tax_item,  $exchangeRateId , 0, 0, 0, 0, $json_data);
                        // dd($vat_tax_journal);
                        if($vat_tax_journal['success'] == true){
                            $data['vat_tax_entry'] = $vat_tax_journal['entry'];
                            $data['random_code'] = $vat_tax_journal['random_code'];
                            $data['message'] = $vat_tax_journal['message'];
                            $data['status'] = true;

                            $entry_item = EntryItem::where('entry_id', $vat_tax_journal['entry']->id)->where('debit_credit', 'D')->where('amount', $vat_amount + $tax_amount)->first();
                            //hit on supplier ledger
                            $supplier_ledger = (object)[
                                'supplier_id' => $billReceive->supplier_id,
                                'date' => date('Y-m-d'),
                                'debit' => $vat_amount + $tax_amount,
                                'credit' => 0,
                                'payment_type' => self::PAYMENT_TYPE[$billReceive->payment_method],
                                'payment_details' => $billReceive->bill->bill_type.' Bill Vat & Tax',
                                'notes' => $billReceive->bill->bill_type." Bill  Vat & Tax :: [Bill NO:: ".$billReceive->invoice_no."]". $cqn,
                                'bank_account_id' => 0,
                                'supplier_payment_id' => 0,
                                'exchange_rate_id' =>  $exchangeRateId,
                                'supplier_type'=> $suptype,
                                'entry_id' => $vat_tax_journal['entry']->id,
                                'coa_id' => $debit_acc_id,
                                'entry_item_id' => $entry_item ? $entry_item->id : NULL
                            ];

                            $supplier_ledger_data =  $this->financeService->saveSupplierLedger($supplier_ledger, $suptype, $payable_acc);

                            if($tax_amount > 0){
                                $entry_item = EntryItem::where('entry_id', $vat_tax_journal['entry']->id)->where('debit_credit', 'C')->where('amount', $tax_amount)->where('chart_of_account_id', 585)->first();
                                $supplier_ledger = (object)[
                                    'supplier_id' => $billReceive->supplier_id,
                                    'date' => date('Y-m-d'),
                                    'debit' => 0,
                                    'credit' => $tax_amount,
                                    'payment_type' => self::PAYMENT_TYPE[$billReceive->payment_method],
                                    'payment_details' => $billReceive->bill->bill_type.' Bill Vat & Tax',
                                    'notes' => $billReceive->bill->bill_type." Bill  Vat & Tax :: [Bill NO:: ".$billReceive->invoice_no."]". $cqn,
                                    'bank_account_id' => 0,
                                    'supplier_payment_id' => 0,
                                    'exchange_rate_id' =>  $exchangeRateId,
                                    'supplier_type'=> $suptype,
                                    'entry_id' => $vat_tax_journal['entry']->id,
                                    'coa_id' => 585,
                                    'entry_item_id' => $entry_item ? $entry_item->id : NULL
                                ];

                                $supplier_ledger_data =  $this->financeService->saveSupplierLedger($supplier_ledger, $suptype);
                            }
                            
                            if($vat_amount > 0){
                                $entry_item = EntryItem::where('entry_id', $vat_tax_journal['entry']->id)->where('debit_credit', 'C')->where('amount', $tax_amount)->where('chart_of_account_id', 586)->first();
                                $supplier_ledger = (object)[
                                    'supplier_id' => $billReceive->supplier_id,
                                    'date' => date('Y-m-d'),
                                    'debit' => 0,
                                    'credit' => $vat_amount,
                                    'payment_type' => self::PAYMENT_TYPE[$billReceive->payment_method],
                                    'payment_details' => $billReceive->bill->bill_type.' Bill Vat & Tax',
                                    'notes' => $billReceive->bill->bill_type." Bill  Vat & Tax :: [Bill NO:: ".$billReceive->invoice_no."]". $cqn,
                                    'bank_account_id' => 0,
                                    'supplier_payment_id' => 0,
                                    'exchange_rate_id' =>  $exchangeRateId,
                                    'supplier_type'=> $suptype,
                                    'entry_id' => $vat_tax_journal['entry']->id,
                                    'coa_id' => 586,
                                    'entry_item_id' => $entry_item ? $entry_item->id : NULL
                                ];

                                $supplier_ledger_data =  $this->financeService->saveSupplierLedger($supplier_ledger, $suptype);
                            }
                        }
                    }

                    BillReceive::find($billReceive->id)->update([
                        'coa_id' => $bill_rcv_credit_acc_id,
                        'coa_id2' => $bill_rcv_credit_acc_id2
                    ]);
                    
                    DB::commit();
                    return $data;
                } else {
                    DB::rollback();
                    $data['message'] = $journal['message'];
                    return $data;
                }
                //sample courier document bill section end
            }else{
                $supplier = $this->supplier_info($billReceive);

                $vehicle_no = "";
                if($billReceive->vehicle_id){
                    $vehicle_no = TrVehicle::find($billReceive->vehicle_id);
                }

                $debit_acc_id = $supplier['credit_account_id'];
                if($billReceive->bill_receive_type == 173){
                    $debit_acc_id = 933;
                }
                if(optional($billReceive->subject)->type == 'Internal')
                {
                    $debit_acc_id = $default_coa['pro_lc_cha_acc_id'];
                }
                $credit_acc_id = $bill_rcv_credit_acc_id;

                if($debit_acc_id && $credit_acc_id)
                {
                    $comm_invoice = !$billReceive->com_invoice->isEmpty() ? implode(', ',collect($billReceive->com_invoice)->pluck('invoice_no')->all()) : '';

                    $json_details = [];
                    $json_details[] =  ['key'=> 'INVOICE NO.','value'=> $billReceive->invoice_no];
                    if($comm_invoice)
                    {
                        $json_details[] =  ['key'=> 'REFERENCE NO.','value'=> $comm_invoice];
                    }

                    if($billReceive->supplier_id && $supplier['supplier_name'])
                    {
                        $json_details[] =  ['key'=> strtoupper($supplier['supplier_category']),'value'=> $supplier['supplier_name']];
                    }
                    if(count($iouData) > 0)
                    {
                        $json_details[] =   ['key'=> 'IOU NO.','value'=> rtrim(implode(', ',$iouData),', ')];
                        $json_details[] =  ['key'=> 'EMPLOYEE','value'=> $employee_name.' ['.$employee_id.']'];
                    }
                    $json_details[] =  ['key'=> 'BILL AMOUNT','value'=> $billReceive->amount];
                    if($billReceive->payable_amount > 0)
                    {
                        $json_details[] =  ['key'=> 'PAYABLE AMOUNT','value'=> $billReceive->payable_amount];
                    }
                    if($billReceive->receivable_amount > 0)
                    {
                        $json_details[] =  ['key'=> 'RECEIVABLE AMOUNT','value'=> $billReceive->receivable_amount];
                    }
                    if($exchangeRate > 0)
                    {
                        $json_details[] =  ['key'=> 'CURRENCY','value'=> $billReceive->currencyData->pms_currency->code];
                        $json_details[] =  ['key'=> 'EXCHANGE RATE','value'=> $exchangeRate];
                    }
                    $json_details[] =  ['key'=> 'DATE','value'=> date('d-M-y')];
                    $json_data = (object)[
                        'source_point' => strtoupper($billReceive->bill->bill_type).' BILL',
                        'show_json_data' => 1,
                        'details' => $json_details,
                        'subject_id' => $billReceive->id,
                        'subject_type' => 'Bill Settlement',
                        'unit_id' => $billReceive->unit_id,
                        'random_code' => isset($request->random_code) ? $request->random_code : ""
                    ];

                    $item_data = [];
                    array_push($item_data, [
                        'cost_centre_id' => $cost_center ? $cost_center : null,
                        'chart_of_account_id' => $debit_acc_id,
                        'debit' => $billReceive->payment_method == 3 || $billReceive->payment_method == 2 ? $bill_amount : ($billReceive->payable_amount + $billReceive->cheque_amount),
                        'credit' => 0,
                        'narration' => $billReceive->remarks ?? $supplier['supplier_name']." ".$billReceive->bill->bill_type." bill settlement :: [Invoice No. ".$billReceive->invoice_no."]". ($vehicle_no ? ', Vehicle No: '. @$vehicle_no->vehicle_no : ''),
                        'type' => 'Bill Settlement',
                        'source' => $billReceive->id,
                        'supplier_id' => $billReceive->supplier_id,
                        'supplier_type' => $billReceive->suptype
                    ]);

                    if($billReceive->payable_amount > 0){
                        if($bill_rcv_credit_acc_id2){
                            array_push($item_data, [
                                'cost_centre_id' => $cost_center ? $cost_center : null,
                                'chart_of_account_id' =>  $bill_rcv_credit_acc_id2,
                                'debit' => 0,
                                'credit' => $billReceive->cheque_amount,
                                'narration' => $billReceive->remarks ?? $billReceive->bill->bill_type." bill settlement :: [Invoice No. ".$billReceive->invoice_no."]". $cqn,
                                'type' => 'Bill Settlement',
                                'source' => $billReceive->id,
                                'supplier_id' => $billReceive->supplier_id,
                                'supplier_type' => $billReceive->suptype    
                            ]);
                        }

                        array_push($item_data, [
                            'cost_centre_id' => $cost_center ? $cost_center : null,
                            'chart_of_account_id' => $cash_ledger, //$default_coa['cash_in_hand_account'],
                            'debit' => 0,
                            'credit' => $billReceive->payable_amount,
                            'narration' => $billReceive->remarks ?? $billReceive->bill->bill_type." bill settlement :: [Invoice No. ".$billReceive->invoice_no."]",
                            'type' => 'Bill Settlement',
                            'source' => $billReceive->id,
                            'supplier_id' => $billReceive->supplier_id,
                            'supplier_type' => $billReceive->suptype
                        ]);

                        if($billReceive->payment_method == 3){
                            array_push($item_data, [
                                'cost_centre_id' => $cost_center,
                                'chart_of_account_id' => $bill_rcv_credit_acc_id,
                                'debit' => 0,
                                'credit' => $billReceive->amount - $billReceive->payable_amount,
                                'narration' => $billReceive->remarks ?? $billReceive->bill->bill_type." bill settlement :: [Invoice No. ".$billReceive->invoice_no."]",
                                'type' => 'Bill Settlement',
                                'source' => $billReceive->id,
                                'supplier_id' => $billReceive->supplier_id,
                                'supplier_type' => $billReceive->suptype
                            ]);
                        }
                    }elseif($billReceive->receivable_amount > 0){
                        array_push($item_data, [
                            'cost_centre_id' => $cost_center ? $cost_center : null,
                            'chart_of_account_id' => $cash_ledger, //$default_coa['cash_in_hand_account'],
                            'debit' => $billReceive->receivable_amount,
                            'credit' => 0,
                            'narration' => $billReceive->remarks ?? $billReceive->bill->bill_type." bill settlement :: [Invoice No. ".$billReceive->invoice_no."]". ($vehicle_no ? ', Vehicle No: '. @$vehicle_no->vehicle_no : ''),
                            'type' => 'Bill Settlement',
                            'source' => $billReceive->id,
                            'supplier_id' => $billReceive->supplier_id,
                            'supplier_type' => $billReceive->suptype
                        ]);
                        array_push($item_data, [
                            'cost_centre_id' => $cost_center ? $cost_center : null,
                            'chart_of_account_id' =>  $credit_acc_id,
                            'debit' => 0,
                            'credit' => $bill_amount + $billReceive->receivable_amount,
                            'narration' => $billReceive->remarks ?? $billReceive->bill->bill_type." bill settlement :: [Invoice No. ".$billReceive->invoice_no."]". $cqn,
                            'type' => 'Bill Settlement',
                            'source' => $billReceive->id,
                            'supplier_id' => $billReceive->supplier_id,
                            'supplier_type' => $billReceive->suptype
                        ]);
                    }else{
                        array_push($item_data, [
                            'cost_centre_id' => $cost_center ? $cost_center : null,
                            'chart_of_account_id' =>  $credit_acc_id,
                            'debit' => 0,
                            'credit' => $bill_amount,
                            'narration' => $billReceive->remarks ?? $billReceive->bill->bill_type." bill settlement :: [Invoice No. ".$billReceive->invoice_no."]". $cqn,
                            'type' => 'Bill Settlement',
                            'source' => $billReceive->id,
                            'supplier_id' => $billReceive->supplier_id,
                            'supplier_type' => $billReceive->suptype
                        ]);
                    }

                    $debitSum = number_format(collect($item_data)->sum('debit'), 2, '.', '');
                    $creditSum = number_format(collect($item_data)->sum('credit'), 2, '.', '');

                    if ($debitSum != $creditSum) {
                        $data['status'] = false;
                        $data['message'] = 'Journal debit and credit balance mismatch';
                        return $data;
                    }

                    $journal = $this->financeService->saveLedgerEntries(5, $journal_date, 1, '', 'Bill Settlement :: Bill No - '. $billReceive->invoice_no . $bank_name . $supplier_name, $item_data,  $exchangeRateId , 0, 0, 0, 0, $json_data);
                    if($journal['success'] == true){
                        $data['status'] = true;
                        $data['entry'] = $journal['entry'];
                        $data['random_code'] = $journal['random_code'];

                        if($billReceive->supplier_id){
                            $bill_type_text = $billReceive->bill->bill_type.( $billReceive->tr_bill_type != null ? ' ('.$billReceive->tr_bill_type->name.')' : '');
                            $entry_item = EntryItem::whereEntryId($journal['entry']->id)->whereAmount($bill_amount)->whereDebitCredit('D')->first();
                            $supplier_ledger = (object)[
                                'supplier_id' => $billReceive->supplier_id,
                                'date' => date('Y-m-d'),
                                'debit' => $bill_amount,
                                'credit' => 0,
                                'payment_type' => self::PAYMENT_TYPE[$billReceive->payment_method],
                                'payment_details' => $bill_type_text.' Bill Settlement',
                                'notes' => $bill_type_text." Bill Settlement :: [Invoice No. ".$billReceive->invoice_no."]". ($vehicle_no ? ', Vehicle No: '. @$vehicle_no->vehicle_no : '') . $cqn,
                                'bank_account_id' => 0,
                                'supplier_payment_id' => 0,
                                'exchange_rate_id' =>  $exchangeRateId,
                                'supplier_type'=> $supplier['supplier_type'],
                                'entry_id' => $journal['entry']->id,
                                'coa_id' => $entry_item ? $entry_item->chart_of_account_id : '',
                                'entry_item_id' => $entry_item ? $entry_item->id : '',
                            ];

                            $supplier_ledger_data =  $this->financeService->saveSupplierLedger($supplier_ledger,$supplier['supplier_type']);

                            if($billReceive->vehicle_id){
                                $bill_type_text = $billReceive->bill->bill_type.( $billReceive->tr_bill_type != null ? ' ('.$billReceive->tr_bill_type->name.')' : '');
                                $supplier_ledger = (object)[
                                    'supplier_id' => $billReceive->vehicle_id,
                                    'date' => date('Y-m-d'),
                                    'debit' => $bill_amount,
                                    'credit' => 0,
                                    'payment_type' => self::PAYMENT_TYPE[$billReceive->payment_method],
                                    'payment_details' => $bill_type_text.' Bill Settlement',
                                    'notes' => $bill_type_text." Bill Settlement :: [Invoice No. ".$billReceive->invoice_no."]". $cqn,
                                    'bank_account_id' => 0,
                                    'supplier_payment_id' => 0,
                                    'exchange_rate_id' =>  $exchangeRateId,
                                    'supplier_type'=> 7,
                                    'entry_id' => $journal['entry']->id,
                                    'coa_id' => $entry_item ? $entry_item->chart_of_account_id : NULL,
                                    'entry_item_id' => $entry_item ? $entry_item->id : NULL,
                                ];
                                $this->financeService->saveSupplierLedger($supplier_ledger, 7);
                            }
                        }

                        if($billReceive->bank_id){
                            $json_journal = [];
                            $existing_cheque = $request->existing_cheque;
                            if(!in_array($billReceive->payment_method, [5,6])){
                                $narration = "";
                                if($existing_cheque){
                                    $ex_cr_cq = ChequeRegister::where('cheque_number', $existing_cheque);
                                    if(!$ex_cr_cq->exists()){
                                        DB::rollback();
                                        $data['status'] = false;
                                        $data['message'] = 'Existing Cheque Not Found';
                                        return $data;
                                    }

                                    $ex_cr_data = $ex_cr_cq->first();
                                    if($ex_cr_data->subject_id != $billReceive->supplier_id){
                                        DB::rollback();
                                        $data['status'] = false;
                                        $data['message'] = 'Bill supplier and cheque supplier not same';
                                        return $data;
                                    }

                                    if($ex_cr_data->json_journal){
                                        $json_journal_decodes = json_decode($ex_cr_data->json_journal);
                                        foreach($json_journal_decodes as $json_journal_decode){
                                            $json_journal[] = [
                                                "entry_id" => $json_journal_decode->entry_id,
                                                "code" => $json_journal_decode->code
                                            ];
                                        }
                                    }

                                    $bill_amount += $ex_cr_data->amount;
                                    $tax_amount += $ex_cr_data->tax;
                                    $vat_amount += $ex_cr_data->vat;
                                    $narration .= $ex_cr_data->narration;
                                }

                                $cheque_book_page = DB::table('pms.cheque_book_pages as cbp')
                                ->join('pms.cheque_books as cb','cbp.cheque_book_id','cb.id')
                                ->leftJoin('pms.cheque_registers as cr','cbp.id','cr.cheque_book_page_id')
                                ->where('cb.bank_account_id',$billReceive->bank_id)
                                ->where('cbp.is_damaged','<>',1);

                                if($existing_cheque){
                                    $cheque_book_page = $cheque_book_page->where('cbp.page_number', $existing_cheque);
                                } else {
                                    $cheque_book_page = $cheque_book_page->whereNull('cr.id');
                                }

                                $cheque_book_page = $cheque_book_page->select('cbp.*')
                                ->orderBy('cbp.id','asc')
                                ->first();

                                if($cheque_book_page)
                                {
                                    if($cheque_type === 'Cash'){
                                        $cheque_type = 'cash';
                                    }

                                    $get_supplier_name = $supplier_type = "";
                                    if($get_employee_id){
                                        $emp_info = Employee::find($get_employee_id['id']);
                                        $get_supplier_name = $emp_info->as_name;
                                        $narration .= $request && $request->comment ? $request->comment : 'Employee Resignation Benefit :: '.$get_supplier_name.' ['.$emp_info->associate_id.']';
                                        $supplier_id = $get_employee_id['id'];
                                        $supplier_type = 'App\Models\Employee';
                                    } else if($billReceive->supplier_id){
                                        $get_supplier_name = $billReceive->supplier_name;
                                        $narration .= $approval->comment;
                                        $supplier_id = $billReceive->supplier_id;
                                        $supplier_type = self::SUPPLIER_TYPE[$supplier['supplier_type']];
                                    }

                                    if($request->beneficiary){
                                        $get_supplier_name = $request->beneficiary;
                                    }

                                    $json_journal[] = [
                                        "entry_id" => $journal['entry']->id,
                                        "code" => $journal['entry']->code
                                    ];

                                    $cr_data = [
                                        'cheque_number' => $cheque_book_page->page_number //$existing_cheque
                                    ];

                                    if($existing_cheque){
                                        $update_data = [
                                            'amount' => $bill_amount,
                                            'narration' => $narration,
                                            'tax' => $tax_amount,
                                            'vat' => $vat_amount,
                                            'json_journal' => json_encode($json_journal)
                                        ];
                                    } else {
                                        $update_data = [
                                            'bank_account_id' => $billReceive->bank_id,
                                            'entry_id' => $journal['entry']->id,
                                            'supplier_ledger_id' => $billReceive->supplier_id ? $supplier_ledger_data['id'] : NULL,
                                            'cheque_number' => $cheque_book_page->page_number,
                                            'cheque_date' => date('Y-m-d'),
                                            'source' => 'bank-payment',
                                            'type' => $cheque_type ? $cheque_type : 'cheque',
                                            'debit_credit' => 'C',
                                            'amount' => $bill_amount,
                                            'narration' => $narration,
                                            'cheque_book_page_id' => $cheque_book_page->id,
                                            'subject_type' => $supplier_type,
                                            'subject_id' => $supplier_id,
                                            'beneficiary' => $cheque_type == 'cash' && $billReceive->supplier_id ? 'CASH' : $get_supplier_name,
                                            'tax' => $tax_amount,
                                            'vat' => $vat_amount,
                                            'json_journal' => json_encode($json_journal)
                                        ];
                                    }

                                    $register = ChequeRegister::updateOrCreate($cr_data, $update_data);
                                    if($register){
                                        ChequeBookPage::find($cheque_book_page->id)->update([
                                            'entry_id' => $journal['entry']->id,
                                            'json_journal' => json_encode($json_journal)
                                        ]);
                                        BillReceive::find($billReceive->id)->update(['cheque_register_id'=>$register->id]);
                                    } else {
                                        DB::rollback();
                                        $data['status'] = false;
                                        $data['message'] = 'Cheque book register failed';
                                        return $data;
                                    }

                                    //ChequeBookPage::find($cheque_book_page->id)->update(['entry_id'=>$journal['entry']->id]);
                                    // $register = ChequeRegister::create([
                                    //     'bank_account_id' => $billReceive->bank_id,
                                    //     'entry_id' => $journal['entry']->id,
                                    //     'supplier_ledger_id' => $billReceive->supplier_id ? $supplier_ledger_data['id'] : NULL,
                                    //     'cheque_number' => $cheque_book_page->page_number,
                                    //     'cheque_date' => date('Y-m-d'),
                                    //     'source' => 'bank-payment',
                                    //     'type' => $cheque_type ? $cheque_type : 'cheque',
                                    //     'debit_credit' => 'C',
                                    //     'amount' => $bill_amount,
                                    //     'narration' => $narration,
                                    //     'cheque_book_page_id' => $cheque_book_page->id,
                                    //     'subject_type' => $supplier_type,
                                    //     'subject_id' => $supplier_id,
                                    //     'beneficiary' => $cheque_type == 'cash' && $billReceive->supplier_id ? 'CASH' : $get_supplier_name,
                                    //     'tax' => $tax_amount,
                                    //     'vat' => $vat_amount
                                    // ]);
                                }
                            }
                        }

                        $vat_tax_item = [];
                        if($vat_amount > 0 || $tax_amount > 0){
                            $json_details = [];
                            $json_details[] =  ['key'=> 'INVOICE NO.','value'=> $billReceive->invoice_no];
                            if($comm_invoice)
                            {
                                $json_details[] =  ['key'=> 'REFERENCE NO.','value'=> $comm_invoice];
                            }

                            if($billReceive->supplier_id && $supplier['supplier_name'])
                            {
                                $json_details[] =  ['key'=> strtoupper($supplier['supplier_category']),'value'=> $supplier['supplier_name']];
                            }
                            $json_details[] =  ['key'=> 'BILL AMOUNT','value'=> $billReceive->amount];

                            $json_data = (object)[
                                'source_point' => strtoupper($billReceive->bill->bill_type).' BILL',
                                'show_json_data' => 1,
                                'details' => $json_details,
                                'subject_id' => $billReceive->id,
                                'subject_type' => 'Bill Settlement',
                                'unit_id' => $billReceive->unit_id,
                                'random_code' => $data['random_code']
                            ];
                            array_push($vat_tax_item, [
                                'cost_centre_id' => $cost_center ? $cost_center : null,
                                'chart_of_account_id' => $debit_acc_id,
                                'debit' => $vat_amount + $tax_amount,
                                'credit' => 0,
                                'narration' =>  "Bill adjustment [Invoice No. ".$billReceive->invoice_no."] :: Vat & Tax". $cqn,
                                'type' => 'Bill Settlement',
                                'source' => $billReceive->id,
                                'supplier_id' => $billReceive->supplier_id,
                                'supplier_type' => $billReceive->suptype
                            ]);
                            if($vat_amount > 0)
                            {
                                array_push($vat_tax_item, [
                                    'cost_centre_id' => $cost_center ? $cost_center : null,
                                    'chart_of_account_id' => $vat_acc_id ,
                                    'debit' => 0,
                                    'credit' => $vat_amount,
                                    'narration' => "Bill adjustment [Invoice No. ".$billReceive->invoice_no."] :: vat credit",
                                    'type' =>  'Bill Vat & Tax',
                                    'source' => $billReceive->id,
                                    'supplier_id' => $billReceive->supplier_id,
                                    'supplier_type' => $billReceive->suptype
                                ]);
                                $json_data->details[] = ['key'=> 'VAT AMOUNT','value'=> 'BDT '.number_format($vat_amount,2,'.',',')];
                            }
                            if($tax_amount > 0)
                            {
                                array_push($vat_tax_item, [
                                    'cost_centre_id' => $cost_center ? $cost_center : null,
                                    'chart_of_account_id' => $tax_acc_id ,
                                    'debit' => 0,
                                    'credit' => $tax_amount,
                                    'narration' => "Bill adjustment [Invoice No. ".$billReceive->invoice_no."]:: tax credit",
                                    'type' =>  'Bill Vat & Tax',
                                    'source' => $billReceive->id,
                                    'supplier_id' => $billReceive->supplier_id,
                                    'supplier_type' => $billReceive->suptype
                                ]);
                                $json_data->details[] = ['key'=> 'TAX AMOUNT','value'=> 'BDT '.number_format($tax_amount,2,'.',',')];
                            }
                            if($exchangeRate > 0)
                            {
                                $json_details[] =  ['key'=> 'CURRENCY','value'=> $billReceive->currencyData->pms_currency->code];
                                $json_details[] =  ['key'=> 'EXCHANGE RATE','value'=> $exchangeRate];
                            }
                            $json_details[] =  ['key'=> 'DATE','value'=> date('d-M-y')];
                            $json_data = (object)[
                                'source_point' => strtoupper($billReceive->bill->bill_type).' BILL',
                                'show_json_data' => 1,
                                'details' => $json_details,
                                'subject_id' => $billReceive->id,
                                'subject_type' => 'Bill Vat & Tax',
                                'unit_id' => $billReceive->unit_id,
                                'random_code' => $data['random_code']
                            ];

                            $debitSum = number_format(collect($vat_tax_item)->sum('debit'), 2, '.', '');
                            $creditSum = number_format(collect($vat_tax_item)->sum('credit'), 2, '.', '');

                            if ($debitSum != $creditSum) {
                                DB::rollback();
                                $data['status'] = false;
                                $data['message'] = 'Journal debit and credit balance mismatch, l-757';
                                return $data;
                            }
                            $vat_tax_journal = $this->financeService->saveLedgerEntries(5, $journal_date, 1, '', 'Bill Vat & Tax :: Bill No - '. $billReceive->invoice_no . $bank_name . $supplier_name, $vat_tax_item,  $exchangeRateId , 0, 0, 0, 0, $json_data);                            
                            if($vat_tax_journal['success'] == true){
                                $data['vat_tax_entry'] = $vat_tax_journal['entry'];
                                $data['random_code'] = $vat_tax_journal['random_code'];
                                $supplier_ledger = [];
                                $entry_item = EntryItem::whereEntryId($vat_tax_journal['entry']->id)->whereAmount($vat_amount + $tax_amount)->whereDebitCredit('D')->first();
                                $supplier_ledger[] = [
                                    'supplier_id' => $billReceive->supplier_id,
                                    'date' => date('Y-m-d'),
                                    'debit' => $vat_amount + $tax_amount,
                                    'credit' => 0,
                                    'payment_type' => self::PAYMENT_TYPE[$billReceive->payment_method],
                                    'payment_details' => $billReceive->bill->bill_type.' Bill Vat & Tax',
                                    'notes' => $billReceive->bill->bill_type." Bill  Vat & Tax :: [Bill NO:: ".$billReceive->invoice_no."]". $cqn,
                                    'bank_account_id' => 0,
                                    'supplier_payment_id' => 0,
                                    'exchange_rate_id' =>  $exchangeRateId,
                                    'supplier_type'=> $supplier['supplier_type'],
                                    'entry_id' => $vat_tax_journal['entry']->id,
                                    'coa_id' => $entry_item ? $entry_item->chart_of_account_id : NULL,
                                    'entry_item_id' => $entry_item ? $entry_item->id : NULL,
                                    'created_at' => now()
                                ];

                                if($vat_amount > 0){
                                    $entry_item = EntryItem::whereEntryId($vat_tax_journal['entry']->id)->whereAmount($vat_amount)->whereDebitCredit('C')->first();
                                    $supplier_ledger[] = [
                                        'supplier_id' => $billReceive->supplier_id,
                                        'date' => date('Y-m-d'),
                                        'debit' => 0,
                                        'credit' => $vat_amount,
                                        'payment_type' => self::PAYMENT_TYPE[$billReceive->payment_method],
                                        'payment_details' => $billReceive->bill->bill_type.' Bill Vat & Tax',
                                        'notes' => $billReceive->bill->bill_type." Bill  Vat & Tax :: [Bill NO:: ".$billReceive->invoice_no."]". $cqn,
                                        'bank_account_id' => 0,
                                        'supplier_payment_id' => 0,
                                        'exchange_rate_id' =>  $exchangeRateId,
                                        'supplier_type'=> $billReceive->suptype,
                                        'entry_id' => $vat_tax_journal['entry']->id,
                                        'coa_id' => $entry_item ? $entry_item->chart_of_account_id : NULL,
                                        'entry_item_id' => $entry_item ? $entry_item->id : NULL,
                                        'created_at' => now()
                                    ];
                                }

                                if($tax_amount > 0){
                                    $entry_item = EntryItem::whereEntryId($vat_tax_journal['entry']->id)->whereAmount($tax_amount)->whereDebitCredit('C')->first();
                                    $supplier_ledger[] = [
                                        'supplier_id' => $billReceive->supplier_id,
                                        'date' => date('Y-m-d'),
                                        'debit' => 0,
                                        'credit' => $tax_amount,
                                        'payment_type' => self::PAYMENT_TYPE[$billReceive->payment_method],
                                        'payment_details' => $billReceive->bill->bill_type.' Bill Vat & Tax',
                                        'notes' => $billReceive->bill->bill_type." Bill  Vat & Tax :: [Bill NO:: ".$billReceive->invoice_no."]". $cqn,
                                        'bank_account_id' => 0,
                                        'supplier_payment_id' => 0,
                                        'exchange_rate_id' =>  $exchangeRateId,
                                        'supplier_type'=> $billReceive->suptype,
                                        'entry_id' => $vat_tax_journal['entry']->id,
                                        'coa_id' => $entry_item ? $entry_item->chart_of_account_id : NULL,
                                        'entry_item_id' => $entry_item ? $entry_item->id : NULL,
                                        'created_at' => now()
                                    ];
                                }

                                $supplier_ledger_create = SupplierLedgers::insert($supplier_ledger);
                                if(!$supplier_ledger_create){
                                    DB::rollback();
                                    $data['status'] = false;
                                    $data['message'] = 'Unabel to create Supplier Ledger at '. basename(__FILE__) .' and line '.__LINE__;
                                    return $data;
                                }
                            } else {
                                DB::rollback();
                                $data['status'] = false;
                                $data['message'] = 'Unabel to create VAT/TAX journal at '. basename(__FILE__) .' and line '.__LINE__;
                                return $data;
                            }
                        }

                        if(count($iouData) > 0 && $total_aj_amount > 0){
                            EmployeeLedger::create([
                                'employee_id' => $billReceive->author_id ? $billReceive->author_id : $billReceive->created_by,
                                'date' => date('Y-m-d'),
                                'debit' => 0,
                                'credit' => $total_aj_amount,
                                'payment_type' => 'cash',
                                'payment_details' => 'IOU Adjustment',
                                'notes' => "IOU No. ".rtrim(implode(', ',$iouData),', ')." adjustment for ".$billReceive->bill->bill_type." bill settlement ::  [Invoice No. ".$billReceive->invoice_no."]". $cqn,
                                'bank_account_id' => 0,
                                'exchange_rate_id' => $exchangeRateId,
                                'subject_type' => 'App\Models\BillTracking\BillReceive',
                                'subject_id'   => $billReceive->id,
                                'entry_id' => $journal['entry']->id
                            ]);
                        }

                        BillReceive::find($billReceive->id)->update(['coa_id'=>$credit_acc_id]);
                    } else {
                        DB::rollback();
                        $data['message'] = $journal['message'];
                        return $data;
                    }
                }else{
                    DB::rollback();
                    $data['message'] = 'Failed! No Ledger Account Found '. basename(__FILE__) .' and line '.__LINE__;
                    return $data;
                }
            }

            DB::commit();
            return $data;
        } catch (\Throwable $th) {
            DB::rollback();
            $data['message'] = $th->getMessage() ." at line " . $th->getLine() . " in file " . $th->getFile();
        }
        return $data;
    }

    public function grir_journal($billReceive)
    {
        $data['status'] = false;
        DB::beginTransaction();
        try {
            $default_coa = accountDefaultSettings();

            if($billReceive->cost_center){
                $cost_center = $billReceive->cost_center;
            } else {
                $cost_center = $this->financeService->cost_center_by_unit_dept($billReceive->unit_id,$billReceive->department_id);
                $cost_center = $cost_center ? $cost_center->id : null;
            }

            $rate = getExchangeRates(1, date('Y-m-d H:i:s'), date('Y-m-d H:i:s'));
            $exchangeRateId = isset($rate['rate']->id) ? $rate['rate']->id : false;

            $debit_acc_id = $billReceive->bill_receive_type == 1 ? $billReceive->tr_bill_type->coa_id : $billReceive->bill->coa_id;
            $credit_acc_id = $default_coa['grir_account'];

            if($debit_acc_id && $credit_acc_id)
            {
                $supplier = $this->supplier_info($billReceive);
                $comm_invoice = !$billReceive->com_invoice->isEmpty() ? implode(', ',collect($billReceive->com_invoice)->pluck('invoice_no')->all()) : '';
                $invoice = !$billReceive->invoice->isEmpty() ? implode(', ',collect($billReceive->invoice)->pluck('invoice')->all()) : '';
                $trucks = !$billReceive->truck_no->isEmpty() ? implode(', ',collect($billReceive->truck_no)->pluck('truck_no')->all()) : '';

                $json_details = [];
                $json_details[] =  ['key'=> 'Bill No.','value'=> $billReceive->invoice_no];

                if($comm_invoice)
                {
                    $json_details[] =  ['key'=> 'Invoice No.','value'=> $comm_invoice];
                }
                // if($invoice)
                // {
                //     $json_details[] =  ['key'=> 'Invoice No.','value'=> $invoice];
                // }
                if($trucks)
                {
                    $json_details[] =  ['key'=> 'Truck No.','value'=> $trucks];
                }
                if($supplier['supplier_name'])
                {
                    $json_details[] =  ['key'=> $supplier['supplier_category'],'value'=> $supplier['supplier_name']];
                }
                $json_details[] =  ['key'=> 'AMOUNT','value'=> $billReceive->amount];
                $json_details[] =  ['key'=> 'DATE','value'=> date('d-M-y')];
                $json_data = (object)[
                    'source_point' => strtoupper($billReceive->bill->bill_type).' BILL',
                    'show_json_data' => 1,
                    'details' => $json_details,
                    'subject_id' => $billReceive->id,
                    'subject_type' => 'Bill Provision',
                    'unit_id' => $billReceive->unit_id
                ];

                $item_data = [];

                array_push($item_data, [
                    'cost_centre_id' => $cost_center,
                    'chart_of_account_id' => $debit_acc_id,
                    'debit' => $billReceive->amount,
                    'credit' => 0,
                    'narration' => $billReceive->bill->bill_type." bill provision :: [Bill No. $billReceive->invoice_no]",
                    'type' => 'Bill Provision',
                    'source' => $billReceive->id
                ]);

                array_push($item_data, [
                    'cost_centre_id' => $cost_center,
                    'chart_of_account_id' =>  $credit_acc_id,
                    'debit' => 0,
                    'credit' => $billReceive->amount,
                    'narration' => "GRIR :: [Bill No. $billReceive->invoice_no]",
                    'type' => 'Bill Provision',
                    'source' => $billReceive->id,
                ]);

                $journal = $this->financeService->saveLedgerEntries(5, date('Y-m-d H:i:s'), 1, '', 'Bill Provision', $item_data,  $exchangeRateId , 0, 0, 0, 0, $json_data);

                if($journal['success'] == true)
                {
                    $data['status'] = true;
                }else{
                    $data['message'] = 'Failed!';
                }
            }else{
                $data['message'] = 'Failed! No Ledger Account Found [997]';
            }
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            $data['message'] = $th->getMessage();
        }
        return $data;
    }

    public function payable_create_journal($billReceive)
    {
        // dd($billReceive);
        $data['status'] = false;
        DB::beginTransaction();
        try {

            $default_coa = accountDefaultSettings();

            if($billReceive->cost_center){
                $cost_center = $billReceive->cost_center;
            } else {
                $cost_center = $this->financeService->cost_center_by_unit_dept($billReceive->unit_id,$billReceive->department_id);
                $cost_center = $cost_center ? $cost_center->id : null;
            }

            $rate = getExchangeRates(1, date('Y-m-d H:i:s'), date('Y-m-d H:i:s'));
            $exchangeRateId = isset($rate['rate']->id) ? $rate['rate']->id : false;

            $exchangeRate = $billReceive->currencyData->pms_currency->code != 'BDT' ? $rate['rates'][$billReceive->currencyData->pms_currency->id]['rate'] : 0;

            $bill_amount =  $exchangeRate > 0 ? number_format($billReceive->amount *  $exchangeRate,2,'.','') : $billReceive->amount;
            $supplier = $this->supplier_info($billReceive);
            // dd($supplier);
            if($billReceive->currency <> 2){
                BillReceive::where('id', $billReceive->id)->update([
                    'amount' => $bill_amount,
                    'currency' => 2,
                    'usd_amount' => $billReceive->amount,
                    'root_currency' => $billReceive->currency
                ]);
            }

            $debit_acc_id = $credit_acc_id = '';
            if($billReceive->bill->grir_status == 1){
                $debit_acc_id = $default_coa['grir_account'];
                $credit_acc_id = $supplier['credit_account_id'];
            }else{
                $debit_acc_id = $supplier['debit_account_id'];
                $credit_acc_id = $supplier['credit_account_id'];
            }

            //ait provision code start
            $mbm_bt = DB::table('mbm_bt.bill_type')->find($billReceive->bill_receive_type);
            $ait_entry_data = [];
            $ait_entry_data[] = [
                'cost_centre_id' => $cost_center,
                'chart_of_account_id' => $credit_acc_id,
                'debit' => $billReceive->tax_amount + $billReceive->vat_amount,
                'credit' => 0,
                'narration' => 'AIT Provision',
                'type' => 'service-bill-ait-provision',
                'source' => $billReceive->id
            ];
            if($billReceive->vat_amount > 0){
                $ait_entry_data[] = [
                    'cost_centre_id' => $cost_center,
                    'chart_of_account_id' => accountDefaultSettings()['vat_payable'],
                    'debit' => 0,
                    'credit' => $billReceive->vat_amount,
                    'narration' => 'AIT Provision',
                    'type' => 'service-bill-ait-provision',
                    'source' => $billReceive->id
                ];
            }
            if($billReceive->tax_amount > 0){
                $ait_entry_data[] = [
                    'cost_centre_id' => $cost_center,
                    'chart_of_account_id' => accountDefaultSettings()['tax_payable'],
                    'debit' => 0,
                    'credit' => $billReceive->tax_amount,
                    'narration' => 'AIT Provision',
                    'type' => 'service-bill-ait-provision',
                    'source' => $billReceive->id
                ];
            }

            $ait_json_data = (object)[
                'source_point' => 'Service BILL',
                'show_json_data' => 1,
                'compliance' => $billReceive->compliance_status,
                'details' => [
                    ['key'=> 'Invoice NO.','value'=> $billReceive->invoice_no],
                    // ['key'=> 'SUPPLIER','value'=> $billReceive->supplier->name],
                    ['key'=> 'AMOUNT','value'=> 'BDT '.number_format($bill_amount,2,'.',',')],
                    ['key'=> 'VAT AMOUNT','value'=> 'BDT '.number_format($billReceive->vat_amount,2,'.',',')],
                    ['key'=> 'Tax AMOUNT','value'=> 'BDT '.number_format($billReceive->tax_amount,2,'.',',')],
                    ['key'=> 'BILL AMOUNT','value'=> 'BDT '.number_format($bill_amount,2,'.',',')],
                    ['key'=> 'DATE','value'=> date('d-M-y',strtotime($billReceive->bill_of_date))],
                ],
                'subject_id' => $billReceive->id,
                'subject_type' => 'service-bill-ait-provision',
            ];
            //ait provision code end
            if(str_replace('\\', '-', $billReceive->supplier_type) == 'App-Models-Transport-TrVehicle')
            {
                if($billReceive->supplier_id)
                {
                    if($billReceive->bill_receive_type == 1)
                    {
                        if(!$billReceive->invoice->isEmpty())
                        {
                            foreach ($billReceive->invoice as $key => $value) {
                                $supplier_ledger = (object)[
                                    'supplier_id' => $billReceive->supplier_id,
                                    'date' => date('Y-m-d'),
                                    'debit' => 0,
                                    'credit' => $value->amount,
                                    'payment_type' => 'bank-transfer',
                                    'payment_details' => $billReceive->bill->bill_type.' Bill Payable',
                                    'notes' => $value->description,
                                    'bank_account_id' => 0,
                                    'supplier_payment_id' => 0,
                                    'exchange_rate_id' =>  $exchangeRateId,
                                    'supplier_type'=> $supplier['supplier_type'],
                                    'entry_id' => null
                                ];
                                $supplier_ledger_data =  $this->financeService->saveSupplierLedger($supplier_ledger,$supplier['supplier_type']);
                            }
                        }else{
                            $supplier_ledger = (object)[
                                'supplier_id' => $billReceive->supplier_id,
                                'date' => date('Y-m-d'),
                                'debit' => 0,
                                'credit' => $bill_amount,
                                'payment_type' => 'bank-transfer',
                                'payment_details' => $billReceive->bill->bill_type.' Bill Payable',
                                'notes' => $billReceive->bill->bill_type." Bill Payable :: [Invoice No. ".$billReceive->invoice_no."]",
                                'bank_account_id' => 0,
                                'supplier_payment_id' => 0,
                                'exchange_rate_id' =>  $exchangeRateId,
                                'supplier_type'=> $supplier['supplier_type'],
                                'entry_id' => null
                            ];
                            $supplier_ledger_data =  $this->financeService->saveSupplierLedger($supplier_ledger,$supplier['supplier_type']);
                        }
                    }else{
                        $supplier_ledger = (object)[
                            'supplier_id' => $billReceive->supplier_id,
                            'date' => date('Y-m-d'),
                            'debit' => 0,
                            'credit' => $bill_amount,
                            'payment_type' => 'bank-transfer',
                            'payment_details' => $billReceive->bill->bill_type.' Bill Payable',
                            'notes' => $billReceive->bill->bill_type." Bill Payable :: [Bill NO:: ".$billReceive->invoice_no."]",
                            'bank_account_id' => 0,
                            'supplier_payment_id' => 0,
                            'exchange_rate_id' =>  $exchangeRateId,
                            'supplier_type'=> $supplier['supplier_type'],
                            'entry_id' => null
                        ];
                        $supplier_ledger_data =  $this->financeService->saveSupplierLedger($supplier_ledger,$supplier['supplier_type']);
                    }
                }
                $data['status'] = true;
            }else{
                if($debit_acc_id && $credit_acc_id)
                {
                    $comm_invoice = !$billReceive->com_invoice->isEmpty() ? implode(', ',collect($billReceive->com_invoice)->pluck('invoice_no')->all()) : '';
                    $invoice = !$billReceive->invoice->isEmpty() ? implode(', ',collect($billReceive->invoice)->pluck('invoice')->all()) : '';
                    $trucks = !$billReceive->truck_no->isEmpty() ? implode(', ',collect($billReceive->truck_no)->pluck('truck_no')->all()) : '';

                    $json_details = [];
                    $json_details[] =  ['key'=> 'Invoice No.','value'=> $billReceive->invoice_no];
                    if($billReceive->bill_receive_type == 13)
                    {
                        $btb_insurance = DB::table('mbmcomm.btb_child_insurance as bci')
                        ->join('mbmcomm.btb_master as b','bci.btb_master_id','b.id')
                        ->join('mbmcomm.setup_insurance_company_name as ic','b.insurance_company_id','ic.id')
                        ->join('mbmcomm.setup_lc_type as lt','b.lc_type_id','lt.id')
                        ->selectRaw("bci.id,bci.mc_prefix_code,bci.insurance_charge,bci.marine_cover_date,
                        bci.btb_master_id,b.lc_number,b.insurance_company_id,ic.company_name,b.lc_status,lt.lc_type_name,bci.receipt_no")
                        ->where('bci.bill_rcv_id',$billReceive->id)
                        ->first();
                        $json_details[] =  ['key'=> 'ILC NO.','value'=> $btb_insurance->lc_number];
                        $json_details[] =  ['key'=> 'FOREIGN/LOCAL','value'=> strtoupper($btb_insurance->lc_status)];
                        $json_details[] =  ['key'=> 'L/C TYPE','value'=> $btb_insurance->lc_type_name];
                        $json_details[] =  ['key'=> 'INSURANCE COMPANY','value'=> $btb_insurance->company_name];
                        $json_details[] =  ['key'=> 'MC NO','value'=> $btb_insurance->mc_prefix_code];
                        $json_details[] =  ['key'=> 'RECEIPT NO','value'=> $btb_insurance->receipt_no];
                        $json_details[] =  ['key'=> 'MC DATE','value'=> date('d-M-y',strtotime($btb_insurance->marine_cover_date))];
                    }
                    if($comm_invoice)
                    {
                        $json_details[] =  ['key'=> 'Reference No.','value'=> $comm_invoice];
                    }
                    if($billReceive->supplier_id && $supplier['supplier_name'])
                    {
                        $json_details[] =  ['key'=> $supplier['supplier_category'],'value'=> $supplier['supplier_name']];
                    }
                    $json_details[] =  ['key'=> 'AMOUNT','value'=> $bill_amount];
                    if($exchangeRate > 0)
                        {
                            $json_details[] =  ['key'=> 'CURRENCY','value'=> $billReceive->currencyData->pms_currency->code];
                            $json_details[] =  ['key'=> 'EXCHANGE RATE','value'=> $exchangeRate];
                        }
                    // $json_details[] =  ['key'=> 'DATE','value'=> date('d-M-y',strtotime($billReceive->bill_of_date))];
                    $json_details[] =  ['key'=> 'DATE','value'=> date('d-M-y')];
                    $json_data = (object)[
                        'source_point' => strtoupper($billReceive->bill->bill_type).' BILL',
                        'show_json_data' => 1,
                        'details' => $json_details,
                        'subject_id' => $billReceive->id,
                        'subject_type' => 'Bill Payable',
                        'unit_id' => $billReceive->unit_id,
                        'random_code' => auth()->user()->id . '-'. date('ymdHis') . '-'. rand(1000, 9999) . '-'. uniqid()
                    ];

                    $item_data2 = [];
                    if($billReceive->gsl_unit == 1){
                        $debit_acc_id = 146;
                        $credit_acc_id = 152;
                        
                        array_push($item_data2, [
                            'cost_centre_id' => $cost_center,
                            'chart_of_account_id' => 152,
                            'debit' => $bill_amount,
                            'credit' => 0,
                            'narration' => $billReceive->bill->bill_type." bill payable:: [Bill No. $billReceive->invoice_no]",
                            'type' => 'Bill Payable',
                            'source' => $billReceive->id
                        ]);

                        array_push($item_data2, [
                            'cost_centre_id' => $cost_center,
                            'chart_of_account_id' => 181,
                            'debit' => 0,
                            'credit' => $bill_amount,
                            'narration' => $supplier['supplier_name']." ".$billReceive->bill->bill_type." bill payable :: [Bill No. $billReceive->invoice_no]",
                            'type' => 'Bill Payable',
                            'source' => $billReceive->id,
                        ]);
                    }

                    $item_data = [];
                    array_push($item_data, [
                        'cost_centre_id' => $cost_center,
                        'chart_of_account_id' => $debit_acc_id,
                        'debit' => $bill_amount,
                        'credit' => 0,
                        'narration' => $billReceive->bill->bill_type." bill payable:: [Bill No. $billReceive->invoice_no]",
                        'type' => 'Bill Payable',
                        'source' => $billReceive->id
                    ]);

                    array_push($item_data, [
                        'cost_centre_id' => $cost_center,
                        'chart_of_account_id' => $credit_acc_id,
                        'debit' => 0,
                        'credit' => $bill_amount,
                        'narration' => $supplier['supplier_name']." ".$billReceive->bill->bill_type." bill payable :: [Bill No. $billReceive->invoice_no]",
                        'type' => 'Bill Payable',
                        'source' => $billReceive->id,
                    ]);

                    $journal = $this->financeService->saveLedgerEntries(5, date('Y-m-d H:i:s'), 1, '', 'Bill Payable', $item_data,  $exchangeRateId , 0, 0, 0, 0, $json_data);
                    $entry_id = $journal['entry']->id;
                    if($journal['success'] == true && count($item_data2) > 0){
                        $journal2 = $this->financeService->saveLedgerEntries(5, date('Y-m-d H:i:s'), 1, '', 'Bill Payable', $item_data2,  $exchangeRateId , 0, 0, 0, 0, $json_data);
                        $entry_id = $journal2['entry']->id;
                    }
                    if($billReceive->compliance_status == 1){
                        saveComplianceEntries(5, date('Y-m-d H:i:s'), 1, '', 'Bill Approval', $item_data, $exchangeRateId, 0, 0, 0, 0,$json_data);
                    }

                    if(($billReceive->vat_amount + $billReceive->tax_amount) > 0){
                        if(collect($ait_entry_data)->sum('debit') != collect($ait_entry_data)->sum('credit')){
                            DB::rollback();
                            $data['status'] = 'error';
                            $data['message'] = 'Debit and credit amount mismatch on AIT Provision!';
                            return response()->json($data);
                        }

                        saveLedgerEntries(5, date('Y-m-d H:i:s'), 1, '', 'AIT Provision', $ait_entry_data, $exchangeRateId, 0, 0, 0, 0, $ait_json_data);
                        if($billReceive->compliance_status == 1){
                            saveComplianceEntries(5, date('Y-m-d H:i:s'), 1, '', 'AIT Provision', $ait_entry_data, $exchangeRateId, 0, 0, 0, 0, $ait_json_data);
                        }
                    }

                    if($billReceive->supplier_id)
                    {
                        if($billReceive->bill_receive_type == 1 && $billReceive->tr_bill_type->ledger == 1)
                        {
                            if(!$billReceive->invoice->isEmpty())
                            {
                                foreach ($billReceive->invoice as $key => $value) {
                                    $supplier_ledger = (object)[
                                        'supplier_id' => $billReceive->supplier_id,
                                        'date' => date('Y-m-d'),
                                        'debit' => 0,
                                        'credit' => $value->amount,
                                        'payment_type' => 'bank-transfer',
                                        'payment_details' => $billReceive->bill->bill_type.' Bill Payable',
                                        'notes' => $value->description,
                                        'bank_account_id' => 0,
                                        'supplier_payment_id' => 0,
                                        'exchange_rate_id' =>  $exchangeRateId,
                                        'supplier_type'=> $supplier['supplier_type'],
                                        'entry_id' => $journal['entry']->id
                                    ];
                                    $supplier_ledger_data =  $this->financeService->saveSupplierLedger($supplier_ledger,$supplier['supplier_type']);
                                }
                            }else{
                                $supplier_ledger = (object)[
                                    'supplier_id' => $billReceive->supplier_id,
                                    'date' => date('Y-m-d'),
                                    'debit' => 0,
                                    'credit' => $bill_amount,
                                    'payment_type' => 'bank-transfer',
                                    'payment_details' => $billReceive->bill->bill_type.' Bill Payable',
                                    'notes' => $billReceive->bill->bill_type." Bill Payable :: [Invoice No. ".$billReceive->invoice_no."]",
                                    'bank_account_id' => 0,
                                    'supplier_payment_id' => 0,
                                    'exchange_rate_id' =>  $exchangeRateId,
                                    'supplier_type'=> $supplier['supplier_type'],
                                    'entry_id' => $journal['entry']->id
                                ];
                                $supplier_ledger_data =  $this->financeService->saveSupplierLedger($supplier_ledger,$supplier['supplier_type']);
                            }
                        }else{
                            $supplier_ledger = (object)[
                                'supplier_id' => $billReceive->supplier_id,
                                'date' => date('Y-m-d'),
                                'debit' => 0,
                                'credit' => $bill_amount,
                                'payment_type' => 'bank-transfer',
                                'payment_details' => $billReceive->bill->bill_type.' Bill Payable',
                                'notes' => $billReceive->bill->bill_type." Bill Payable :: [Bill NO:: ".$billReceive->invoice_no."]",
                                'bank_account_id' => 0,
                                'supplier_payment_id' => 0,
                                'exchange_rate_id' =>  $exchangeRateId,
                                'supplier_type'=> $supplier['supplier_type'],
                                'entry_id' => $journal['entry']->id
                            ];
                            $supplier_ledger_data =  $this->financeService->saveSupplierLedger($supplier_ledger,$supplier['supplier_type']);
                        }

                    }
                    if($journal['success'] == true)
                    {
                        $data['status'] = true;
                    }else{
                        $data['message'] = 'Failed!';
                    }
                }else{
                    $data['message'] = 'Failed! No Ledger Account Found [Line: 1204]';
                }
            }

            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            $data['message'] = $th->getMessage();
        }
        return $data;
    }

    public function provision_journal($billReceive){
        $data['status'] = false;
        DB::beginTransaction();
        try {
            //dd($billReceive);
            if($billReceive->bill_receive_type == 22){
                $table = 'mbmcomm.cf_import_bill_child as cibc';
            } else if($billReceive->bill_receive_type == 23){
                $table = 'mbmcomm.cf_export_bill_child as cibc';
            }
            $qry = DB::table($table)
            ->join('mbmcomm.import_bill_category_types as ibct', 'ibct.id', 'cibc.imp_bill_type_id')
            ->select(
                'ibct.type_name',
                'ibct.coa_id',
                'cibc.amount',
                'cibc.id as cibcid',
                'ibct.id as ibctid'
            )
            ->where('cibc.bill_master_id', $billReceive->subject_id)
            ->get();
            
            $item_data = [];
            $json_details = [];
            $amount = 0;
            foreach($qry as $ftc){
                if($ftc->coa_id > 0){
                    $amount += $ftc->amount;
                    $json_details[] = [
                        'key' => $ftc->type_name, 'value' => $ftc->amount
                    ];
                    array_push($item_data, [
                        'cost_centre_id' => $billReceive->cost_center,
                        'chart_of_account_id' => (int) $ftc->coa_id,
                        'debit' => round($ftc->amount, 2),
                        'credit' => 0,
                        'narration' => 'Bill Provision :: '.$ftc->type_name." [Bill No. $billReceive->invoice_no]",
                        'type' => 'Bill Provision',
                        'source' => $billReceive->id
                    ]);    
                }
            }

            array_push($item_data, [
                'cost_centre_id' => $billReceive->cost_center,
                'chart_of_account_id' => 246,
                'debit' => 0,
                'credit' => $amount,
                'narration' => 'Bill Provision :: '.$billReceive->bill->bill_type." [Bill No. $billReceive->invoice_no]",
                'type' => 'Bill Provision',
                'source' => $billReceive->id,
            ]);
            // dd($item_data);
            $json_details[] =  ['key'=> 'TOTAL','value'=> $amount];
            $supplier = $this->supplier_info($billReceive);
            $json_details[] =  ['key'=> 'Bill No.','value'=> $billReceive->invoice_no];
            if($supplier['supplier_name']){
                $json_details[] =  ['key'=> $supplier['supplier_category'],'value'=> $supplier['supplier_name']];
            }
            
            $json_details[] =  ['key'=> 'DATE','value'=> date('d-M-y')];
            $json_data = (object)[
                'source_point' => strtoupper($billReceive->bill->bill_type).' BILL',
                'show_json_data' => 1,
                'details' => $json_details,
                'subject_id' => $billReceive->id,
                'subject_type' => 'Bill Provision',
                'unit_id' => $billReceive->unit_id
            ];
            
            $rate = getExchangeRates(1, date('Y-m-d H:i:s'), date('Y-m-d H:i:s'));
            $exchangeRateId = isset($rate['rate']->id) ? $rate['rate']->id : false;
            $journal = $this->financeService->saveLedgerEntries(5, date('Y-m-d H:i:s'), 1, '', 'Bill Provision', $item_data,  $exchangeRateId , 0, 0, 0, 0, $json_data);

            if($journal['success'] == true){
                $data['status'] = true;
            }else{
                $data['message'] = $journal['message'];
            }
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            $data['message'] = $th->getMessage();
        }
        return $data;
    }

    public function cnf_import_expense_journal($billReceive)
    {
        // dd($billReceive->bill);
        //dd($billReceive->subject->type, $billReceive->subject->bill_type);
        $data['status'] = false;
        $data['message'] = 'Failed!';
        try {
            if($billReceive->bill_receive_type == 22){
                $table = 'mbmcomm.cf_import_bill_child as cibc';
            } else if($billReceive->bill_receive_type == 23){
                $table = 'mbmcomm.cf_export_bill_child as cibc';
            }

            if ($billReceive->subject->type == 'Internal' || $billReceive->bill_receive_type == 23) {
                $qry = DB::table($table)
                ->join('mbmcomm.import_bill_category_types as ibct', 'ibct.id', 'cibc.imp_bill_type_id')
                ->select(
                    'ibct.type_name',
                    'ibct.coa_id',
                    'cibc.amount',
                    'cibc.id as cibcid',
                    'ibct.id as ibctid',
                )
                ->where('cibc.bill_master_id', $billReceive->subject_id)
                ->get();
                
                $amount = collect($qry)->sum('amount');
                $item_data = [];
                $json_details = [];
                array_push($item_data, [
                    'cost_centre_id' => $billReceive->cost_center,
                    'chart_of_account_id' => $billReceive->bill->coa_id,
                    'debit' => $amount,
                    'credit' => 0,
                    'narration' => 'Bill Payable :: '.$billReceive->bill->bill_type." [Bill No. $billReceive->invoice_no]",
                    'type' => 'Bill Payable',
                    'source' => $billReceive->id,
                ]);
                
                foreach($qry as $ftc){
                    if($ftc->coa_id > 0){
                        $json_details[] = [
                            'key' => $ftc->type_name, 'value' => $ftc->amount
                        ];
                        array_push($item_data, [
                            'cost_centre_id' => $billReceive->cost_center,
                            'chart_of_account_id' => (int) $ftc->coa_id,
                            'debit' => 0,
                            'credit' => round($ftc->amount, 2),
                            'narration' => 'Bill Payable :: '.$ftc->type_name." [Bill No. $billReceive->invoice_no]",
                            'type' => 'Bill Payable',
                            'source' => $billReceive->id
                        ]);    
                    }
                }
                
                $json_details[] =  ['key'=> 'TOTAL','value'=> $amount];
                $supplier = $this->supplier_info($billReceive);
                $json_details[] =  ['key'=> 'Bill No.','value'=> $billReceive->invoice_no];
                if($supplier['supplier_name']){
                    $json_details[] =  ['key'=> $supplier['supplier_category'],'value'=> $supplier['supplier_name']];
                }
                
                $json_details[] =  ['key'=> 'DATE','value'=> date('d-M-y')];
                $json_data = (object)[
                    'source_point' => strtoupper($billReceive->bill->bill_type).' BILL',
                    'show_json_data' => 1,
                    'details' => $json_details,
                    'subject_id' => $billReceive->id,
                    'subject_type' => 'Bill Payable',
                    'unit_id' => $billReceive->unit_id
                ];
                
                $rate = getExchangeRates(1, date('Y-m-d H:i:s'), date('Y-m-d H:i:s'));
                $exchangeRateId = isset($rate['rate']->id) ? $rate['rate']->id : false;
                $journal = $this->financeService->saveLedgerEntries(5, date('Y-m-d H:i:s'), 1, '', 'Bill Payable', $item_data,  $exchangeRateId , 0, 0, 0, 0, $json_data);

                if($journal['success'] == true){
                    $data['status'] = true;
                }else{
                    $data['message'] = $journal['message'];
                }
                DB::commit();
            }
        } catch (Exception $exception) {
            $data['message'] = $exception->getMessage();
        }

        return $data;
    }


    public function cnfSettlement(BillReceive $billReceive, array $cnfData)
    {
        $data['status']  = false;
        if(in_array((int) $cnfData['payment_method'], [1, 4, 6])) {
            $cash_ledger = $this->getCashLedger($billReceive->unit_id);
            if(!$cash_ledger){
                $data['type']  = 'error';
                $data['message'] = 'Cash ledger not found to settle this bill in cash. Please contact with Finance Department for the support. Ext: 1107';
                return $data;
            }
            // dd($cash_ledger);
            if ($cash_ledger) {
                $stl_check = $this->_billAmountSettlement($billReceive, $cnfData, $cash_ledger);
                // dd($stl_check);
                if(isset($stl_check['success']) && $stl_check['success'] == true){
                    $data['status'] = true;
                    $data['message'] = 'C&F Settlement Successful!';
                    $data['entry'] = $stl_check['entry'];
                    $data['random_code'] = $stl_check['random_code'];
                    return $data;
                }
            }
        } else if ((int)$cnfData['payment_method'] == 3) {
            $default_coa = accountDefaultSettings();
            
            $total_aj_amount = 0;

            if($billReceive->cost_center){
                $cost_center = $billReceive->cost_center;
            } else {
                $cost_center = $this->financeService->cost_center_by_unit_dept($billReceive->unit_id,$billReceive->department_id);
                $cost_center = $cost_center ? $cost_center->id : null;
            }

            $rate = getExchangeRates(1, date('Y-m-d H:i:s'), date('Y-m-d H:i:s'));
            $exchangeRateId = isset($rate['rate']->id) ? $rate['rate']->id : false;
            $exchangeRate = $billReceive->currencyData->pms_currency->code != 'BDT' ? $rate['rates'][$billReceive->currencyData->pms_currency->id]['rate'] : 0;

            $bill_amount =  $exchangeRate > 0 ? number_format($billReceive->amount * $exchangeRate, 2,'.','') : ($billReceive->amount);
            // dd($bill_amount);
            $employee_name = $billReceive->author->name;
            $employee_id = $billReceive->author->associate_id;
            // $bill_rcv_credit_acc_id  = $default_coa['emp_adv_coa'];

            $default_coa = accountDefaultSettings();
            $default_coa['pro_lc_cha_acc_id'];

            $debit = $default_coa['pro_lc_cha_acc_id'];
            // dd($debit);
            $credit = $default_coa['emp_adv_coa'];
            $amount = $cnfData['amount_paid'];
            $name = "C&F BILL AMOUNT";

            $rate = getExchangeRates(1, date('Y-m-d H:i:s'), date('Y-m-d H:i:s'));
            $exchangeRateId = isset($rate['rate']->id) ? $rate['rate']->id : false;
            $exchangeRate = $billReceive->currencyData->pms_currency->code != 'BDT' ? $rate['rates'][$billReceive->currencyData->pms_currency->id]['rate'] : 0;
            // 'exchange_rate' => $exchangeRate,
            // 'exchange_rate_id' => $exchangeRateId,
            // 'cost_center' => $cost_center,
            // 'narration' => "REVERSE PROVISION OF " . $chargeName . " :: [BILL NO. ". $billReceive->invoice_no . "]",
            // $exchangeRate = $details['exchange_rate'];
            // $exchangeRateId = $details['exchange_rate_id'];
            // $narration = $details['narration'];
            // $costCenter = $details['cost_center'];

            $json_details = [];
            $json_details[] = ['key' => 'INVOICE NO.', 'value' => $billReceive->invoice_no];
            $json_details[] = ['key' => 'CHARGE NAME', 'value' => $name];
            $json_details[] = ['key' => 'DATE', 'value' => Carbon::now()->format('Y-m-d')];
            $json_details[] =  ['key'=> 'AMOUNT','value' => $amount];
            if($exchangeRate > 0) {
                $json_details[] =  ['key' => 'CURRENCY', 'value' => $billReceive->currencyData->pms_currency->code];
                $json_details[] =  ['key' => 'EXCHANGE RATE', 'value' => $exchangeRate];
            }
            $comm_invoice = !$billReceive->com_invoice->isEmpty() ? implode(', ',collect($billReceive->com_invoice)->pluck('invoice_no')->all()) : '';
            if($comm_invoice) {
                $json_details[] =  ['key' => 'Reference No.', 'value'=> $comm_invoice];
            }

            $json_data = (object)[
                'source_point' => strtoupper($billReceive->bill->bill_type).' BILL',
                'show_json_data' => 1,
                'details' => $json_details,
                'subject_id' => $billReceive->id,
                'subject_type' => 'Bill Settlement',
                'unit_id' => $billReceive->unit_id
            ];

            $item_data = [];
            // DEBIT PART
            array_push($item_data, [
                'cost_centre_id' => $cost_center,
                'chart_of_account_id' => (int) $debit,
                'debit' => $amount,
                'credit' => 0,
                'narration' => "SETTLEMENT OF BILL AMOUNT :: [BILL NO. ". $billReceive->invoice_no . "]",
                'type' => $name,
                'source' => $billReceive->id
            ]);

            // CREDIT PART
            array_push($item_data, [
                'cost_centre_id' => $cost_center,
                'chart_of_account_id' => (int) $credit,
                'debit' => 0,
                'credit' => $amount,
                'narration' => "SETTLEMENT OF BILL AMOUNT :: [BILL NO. ". $billReceive->invoice_no . "]",
                'type' => $name,
                'source' => $billReceive->id,
            ]);

            //dd($item_data);

            if($billReceive->iou_adjust == 2 && $billReceive->iou_id) {
                $iou_list = IOUAdjustment::with('debit_coa','employee')
                                            ->where('id',$billReceive->iou_id)
                                            ->whereNotNull('paid_by')->get();
            } elseif ($billReceive->iou_adjust == 1) {
                $iou_list = IOUAdjustment::with('debit_coa','employee')
                                            ->where([['created_by',$billReceive->author_id ? $billReceive->author_id : $billReceive->created_by],['aj_status','<>',2]])
                                            ->whereNotNull('paid_by')
                                            ->orderBy('id','asc')
                                            ->get();
            }

            if(!$iou_list->isEmpty()) {
                $payable_amount = $billReceive->payable_amount > 0 ? $billReceive->payable_amount : 0;
                // dd($amount, $billReceive->receivable_amount);
                $billAmount = $amount + ($billReceive->receivable_amount ? $billReceive->receivable_amount : 0);
                $iouAmount = collect($iou_list)->map(function($i){
                    return $i->total_amount - ($i->total_rcvd_amount ?? 0);
                })->sum(); //$tax_amount - $vat_amount;

                if(($iouAmount + $payable_amount) >= $billAmount) {
                    foreach ($iou_list as $key => $iou) {
                        if($billAmount > 0) {
                            $iou_data = IOUAdjustment::find($iou->id);
                            $iou_total_aj_amount = 0;
                            $iou_due_amount = $iou_data->total_amount - ($iou_data->total_rcvd_amount ?? 0);
                            $adjusted_amount = $iou_due_amount == $billAmount ? $billAmount : ($iou_due_amount > $billAmount ? $billAmount : $iou_due_amount);
                            $billAmount -= $adjusted_amount;
                            $iou_data->total_rcvd_amount += $adjusted_amount;
                            $iou_total_aj_amount += $adjusted_amount;
                            $total_aj_amount += $adjusted_amount;
                            $iou_data->aj_status = $iou_data->total_rcvd_amount == $iou_data->total_amount ? 2 : 1;//1=Partial,2=Full
                            $iou_data->update();
                            $iouData[] = $iou_data->iou_code;
                            DB::table('mbm_bt.bill_receive_iou')->insert(['bill_recieve_id'=>$billReceive->id,'iou_id'=>$iou_data->id,'amount'=>$iou_total_aj_amount,'created_by'=>auth()->user()->id,'created_at'=>date('Y-m-d H:i:s')]);
                        }
                        $bill_rcv_credit_account = 'IOU No. '.rtrim(implode(', ',$iouData),', ').' Adjustment '.$employee_name.' ['.$employee_id.']'." for bill settlement :: [Invoice No. ".$billReceive->invoice_no."]";
                    }
                } else {
                    $data['message'] = "IOU amount $iouAmount not enough to adjust bill!";
                    return $data;
                }
            } else {
                $data['message'] = 'No IOU Data Found to Adjust!';
                return $data;
            }
            // dd($total_aj_amount);
            $journal = $this->financeService->saveLedgerEntries(5, date('Y-m-d H:i:s'), 1, '', 'Bill Settlement', $item_data,  $exchangeRateId , 0, 0, 0, 0, $json_data);
            // dd(count($iouData) > 0 && $total_aj_amount > 0);
            if($journal['success'] == true){
                if(count($iouData) > 0 && $total_aj_amount > 0){
                    EmployeeLedger::create([
                        'employee_id' => $billReceive->author_id ? $billReceive->author_id : $billReceive->created_by,
                        'date' => date('Y-m-d'),
                        'debit' => 0,
                        'credit' => $total_aj_amount,
                        'payment_type' => 'cash',
                        'payment_details' => 'IOU Adjustment',
                        'notes' => "IOU No. ".rtrim(implode(', ',$iouData),', ')." adjustment for ".$billReceive->bill->bill_type." bill settlement ::  [Invoice No. ".$billReceive->invoice_no."]",
                        'bank_account_id' => 0,
                        'exchange_rate_id' => $exchangeRateId,
                        'subject_type' => 'App\Models\BillTracking\BillReceive',
                        'subject_id'   => $billReceive->id,
                        'entry_id' => $journal['entry']->id
                    ]);
                }
    
                BillReceive::find($billReceive->id)->update(['coa_id'=>$credit]);

                $data['status'] = true;
                $data['entry'] = $journal['entry'];
                $data['random_code'] = $journal['random_code'];
            }else{
                $data['message'] = $journal['message'];
            }

            return $data;
        }

        //$this->_chargeAmountSettlement($billReceive, $cnfData);

        return ['status' => $data['status'], 'type' => 'error', 'message' => 'Selected Payment Method not allowed!'];
    }

    private function _billAmountSettlement(BillReceive $billReceive, array $cnfData, $credit)
    {
        $default_coa = accountDefaultSettings();
        $default_coa['pro_lc_cha_acc_id'];
        $debit = $default_coa['pro_lc_cha_acc_id'];
        $amount = $cnfData['amount_paid'];
        $name = "C&F BILL AMOUNT";

        if($billReceive->cost_center){
            $cost_center = $billReceive->cost_center;
        } else {
            $cost_center = $this->financeService->cost_center_by_unit_dept($billReceive->unit_id,$billReceive->department_id);
            $cost_center = $cost_center ? $cost_center->id : null;
        }

        $rate = getExchangeRates(1, date('Y-m-d H:i:s'), date('Y-m-d H:i:s'));
        $exchangeRateId = isset($rate['rate']->id) ? $rate['rate']->id : false;
        $exchangeRate = $billReceive->currencyData->pms_currency->code != 'BDT' ? $rate['rates'][$billReceive->currencyData->pms_currency->id]['rate'] : 0;

        $json_details = [];
        $json_details[] = ['key' => 'INVOICE NO.', 'value' => $billReceive->invoice_no];
        $json_details[] = ['key' => 'CHARGE NAME', 'value' => $name];
        $json_details[] = ['key' => 'DATE', 'value' => Carbon::now()->format('Y-m-d')];
        $json_details[] =  ['key'=> 'AMOUNT','value' => $amount];
        if($exchangeRate > 0) {
            $json_details[] =  ['key' => 'CURRENCY', 'value' => $billReceive->currencyData->pms_currency->code];
            $json_details[] =  ['key' => 'EXCHANGE RATE', 'value' => $exchangeRate];
        }
        $comm_invoice = !$billReceive->com_invoice->isEmpty() ? implode(', ',collect($billReceive->com_invoice)->pluck('invoice_no')->all()) : '';
        if($comm_invoice) {
            $json_details[] =  ['key' => 'Reference No.', 'value'=> $comm_invoice];
        }
        if($billReceive->bill_receive_type == 13) {
            $btb_insurance = DB::table('mbmcomm.btb_child_insurance as bci')
                                ->join('mbmcomm.btb_master as b','bci.btb_master_id','b.id')
                                ->join('mbmcomm.setup_insurance_company_name as ic','b.insurance_company_id','ic.id')
                                ->selectRaw("bci.id,bci.mc_prefix_code,bci.insurance_charge,bci.marine_cover_date,
                                bci.btb_master_id,b.lc_number,b.insurance_company_id,ic.company_name")
                                ->where('bci.bill_rcv_id',$billReceive->id)
                                ->first();

            $json_details[] =  ['key' => 'ILC NO.', 'value' => $btb_insurance->lc_number];
            $json_details[] =  ['key' => 'INSURANCE COMPANY', 'value' => $btb_insurance->company_name];
            $json_details[] =  ['key' => 'MC NO', 'value' => $btb_insurance->mc_prefix_code];
            $json_details[] =  ['key' => 'MC DATE', 'value' => date('d-M-y', strtotime($btb_insurance->marine_cover_date))];
        }
        $supplier = $this->supplier_info($billReceive);
        if($billReceive->supplier_id && $supplier['supplier_name']) {
            $json_details[] =  ['key' => $supplier['supplier_category'], 'value' => $supplier['supplier_name']];
        }

        $json_data = (object)[
            'source_point' => strtoupper($billReceive->bill->bill_type).' BILL',
            'show_json_data' => 1,
            'details' => $json_details,
            'subject_id' => $billReceive->id,
            'subject_type' => 'Bill Settlement',
            'unit_id' => $billReceive->unit_id
        ];

        $item_data = [];

        // DEBIT PART
        array_push($item_data, [
            'cost_centre_id' => $cost_center,
            'chart_of_account_id' => $debit,
            'debit' => $amount,
            'credit' => 0,
            'narration' => "SETTLEMENT OF BILL AMOUNT :: [BILL NO. ". $billReceive->invoice_no . "]",
            'type' => $name,
            'source' => $billReceive->id
        ]);

        // CREDIT PART
        array_push($item_data, [
            'cost_centre_id' => $cost_center,
            'chart_of_account_id' => $credit,
            'debit' => 0,
            'credit' => $amount,
            'narration' => "SETTLEMENT OF BILL AMOUNT :: [BILL NO. ". $billReceive->invoice_no . "]",
            'type' => $name,
            'source' => $billReceive->id,
        ]);

        // dump($item_data);

        $journal = $this->financeService->saveLedgerEntries(5, date('Y-m-d H:i:s'), 1, '', 'Bill Payable', $item_data,  $exchangeRateId , 0, 0, 0, 0, $json_data);
        // dd($journal);
        return $journal;
    }

    private function _chargeAmountSettlement(BillReceive $billReceive, array $cnfData)
    {
        $default_coa = accountDefaultSettings();
        $default_coa['pro_lc_cha_acc_id'];

        // get cnf charge bank account chart of account
        $bankInfo = DB::table('pms.bank_accounts')->select('name', 'number', 'bank_name', 'chart_of_account_id')->where('id', $cnfData['cnf_bank_id'])->first();

        // dd($bankInfo);

        $debit = $default_coa['pro_lc_cha_acc_id'];
        $credit = $bankInfo->chart_of_account_id;
        $amount = $cnfData['cnf_amount_paid'];
        $name = "C&F CHARGE AMOUNT";
        // $meta = $details['meta'];

        if($billReceive->cost_center){
            $cost_center = $billReceive->cost_center;
        } else {
            $cost_center = $this->financeService->cost_center_by_unit_dept($billReceive->unit_id,$billReceive->department_id);
            $cost_center = $cost_center ? $cost_center->id : null;
        }

        $rate = getExchangeRates(1, date('Y-m-d H:i:s'), date('Y-m-d H:i:s'));
        $exchangeRateId = isset($rate['rate']->id) ? $rate['rate']->id : false;
        $exchangeRate = $billReceive->currencyData->pms_currency->code != 'BDT' ? $rate['rates'][$billReceive->currencyData->pms_currency->id]['rate'] : 0;

        $json_details = [];
        $json_details[] = ['key' => 'INVOICE NO.', 'value' => $billReceive->invoice_no];
        $json_details[] = ['key' => 'CHARGE NAME', 'value' => $name];
        $json_details[] = ['key' => 'DATE', 'value' => Carbon::now()->format('Y-m-d')];
        $json_details[] =  ['key'=> 'AMOUNT','value' => $amount];
        $json_details[] =  ['key'=> 'CREDIT ACCOUNT NAME','value' => $bankInfo->name];
        $json_details[] =  ['key'=> 'CREDIT ACCOUNT NO','value' => $bankInfo->number];
        $json_details[] =  ['key'=> 'CREDIT ACCOUNT BANK','value' => $bankInfo->bank_name];
        if($exchangeRate > 0) {
            $json_details[] =  ['key' => 'CURRENCY', 'value' => $billReceive->currencyData->pms_currency->code];
            $json_details[] =  ['key' => 'EXCHANGE RATE', 'value' => $exchangeRate];
        }
        $comm_invoice = !$billReceive->com_invoice->isEmpty() ? implode(', ',collect($billReceive->com_invoice)->pluck('invoice_no')->all()) : '';
        if($comm_invoice) {
            $json_details[] =  ['key' => 'Reference No.', 'value'=> $comm_invoice];
        }
        if($billReceive->bill_receive_type == 13) {
            $btb_insurance = DB::table('mbmcomm.btb_child_insurance as bci')
                                ->join('mbmcomm.btb_master as b','bci.btb_master_id','b.id')
                                ->join('mbmcomm.setup_insurance_company_name as ic','b.insurance_company_id','ic.id')
                                ->selectRaw("bci.id,bci.mc_prefix_code,bci.insurance_charge,bci.marine_cover_date,
                                bci.btb_master_id,b.lc_number,b.insurance_company_id,ic.company_name")
                                ->where('bci.bill_rcv_id',$billReceive->id)
                                ->first();

            $json_details[] =  ['key' => 'ILC NO.', 'value' => $btb_insurance->lc_number];
            $json_details[] =  ['key' => 'INSURANCE COMPANY', 'value' => $btb_insurance->company_name];
            $json_details[] =  ['key' => 'MC NO', 'value' => $btb_insurance->mc_prefix_code];
            $json_details[] =  ['key' => 'MC DATE', 'value' => date('d-M-y', strtotime($btb_insurance->marine_cover_date))];
        }
        $supplier = $this->supplier_info($billReceive);
        if($billReceive->supplier_id && $supplier['supplier_name']) {
            $json_details[] =  ['key' => $supplier['supplier_category'], 'value' => $supplier['supplier_name']];
        }

        $json_data = (object)[
            'source_point' => strtoupper($billReceive->bill->bill_type).' BILL',
            'show_json_data' => 1,
            'details' => $json_details,
            'subject_id' => $billReceive->id,
            'subject_type' => 'Bill Payable',
            'unit_id' => $billReceive->unit_id
        ];

        $item_data = [];

        // DEBIT PART
        array_push($item_data, [
            'cost_centre_id' => $cost_center,
            'chart_of_account_id' => $debit,
            'debit' => $amount,
            'credit' => 0,
            'narration' => "SETTLEMENT OF CHAEGE AMOUNT :: [BILL NO. ". $billReceive->invoice_no . "]",
            'type' => $name,
            'source' => $billReceive->id
        ]);

        // CREDIT PART
        array_push($item_data, [
            'cost_centre_id' => $cost_center,
            'chart_of_account_id' => $credit,
            'debit' => 0,
            'credit' => $amount,
            'narration' => "SETTLEMENT OF CHARGE AMOUNT :: [BILL NO. ". $billReceive->invoice_no . "]",
            'type' => $name,
            'source' => $billReceive->id,
        ]);

        // dd($item_data);

        $journal = $this->financeService->saveLedgerEntries(5, date('Y-m-d H:i:s',strtotime($billReceive->bill_of_date)), 1, '', 'Bill Payable', $item_data,  $exchangeRateId , 0, 0, 0, 0, $json_data);
        return $journal;
    }

    private function _processJournal(array $details)
    {
        $debit = $details['debit_acc_id'];
        $credit = $details['credit_acc_id'];
        $amount = $details['amount'];
        $name = $details['name'];
        $meta = $details['meta'];
        $exchangeRate = $details['exchange_rate'];
        $exchangeRateId = $details['exchange_rate_id'];
        $narration = $details['narration'];
        $costCenter = $details['cost_center'];

        $json_details = [];
        $json_details[] = ['key' => 'INVOICE NO.', 'value' => $meta['bill_receive']->invoice_no];
        $json_details[] = ['key' => 'CHARGE NAME', 'value' => $name];
        $json_details[] = ['key' => 'DATE', 'value' => Carbon::now()->format('Y-m-d')];
        $json_details[] =  ['key'=> 'AMOUNT','value' => $amount];
        if($exchangeRate > 0) {
            $json_details[] =  ['key' => 'CURRENCY', 'value' => $meta['bill_receive']->currencyData->pms_currency->code];
            $json_details[] =  ['key' => 'EXCHANGE RATE', 'value' => $exchangeRate];
        }
        $comm_invoice = !$meta['bill_receive']->com_invoice->isEmpty() ? implode(', ',collect($meta['bill_receive']->com_invoice)->pluck('invoice_no')->all()) : '';
        if($comm_invoice) {
            $json_details[] =  ['key' => 'Reference No.', 'value'=> $comm_invoice];
        }
        if($meta['bill_receive']->bill_receive_type == 13) {
            $btb_insurance = DB::table('mbmcomm.btb_child_insurance as bci')
                                ->join('mbmcomm.btb_master as b','bci.btb_master_id','b.id')
                                ->join('mbmcomm.setup_insurance_company_name as ic','b.insurance_company_id','ic.id')
                                ->selectRaw("bci.id,bci.mc_prefix_code,bci.insurance_charge,bci.marine_cover_date,
                                bci.btb_master_id,b.lc_number,b.insurance_company_id,ic.company_name")
                                ->where('bci.bill_rcv_id',$meta['bill_receive']->id)
                                ->first();

            $json_details[] =  ['key' => 'ILC NO.', 'value' => $btb_insurance->lc_number];
            $json_details[] =  ['key' => 'INSURANCE COMPANY', 'value' => $btb_insurance->company_name];
            $json_details[] =  ['key' => 'MC NO', 'value' => $btb_insurance->mc_prefix_code];
            $json_details[] =  ['key' => 'MC DATE', 'value' => date('d-M-y', strtotime($btb_insurance->marine_cover_date))];
        }
        $supplier = $this->supplier_info($meta['bill_receive']);
        if($meta['bill_receive']->supplier_id && $supplier['supplier_name']) {
            $json_details[] =  ['key' => $supplier['supplier_category'], 'value' => $supplier['supplier_name']];
        }

        $json_data = (object)[
            'source_point' => strtoupper($meta['bill_receive']->bill->bill_type).' BILL',
            'show_json_data' => 1,
            'details' => $json_details,
            'subject_id' => $meta['bill_receive']->id,
            'subject_type' => 'Bill Payable',
            'unit_id' => $meta['bill_receive']->unit_id
        ];

        $item_data = [];

        // DEBIT PART
        array_push($item_data, [
            'cost_centre_id' => $costCenter,
            'chart_of_account_id' => $debit,
            'debit' => $amount,
            'credit' => 0,
            'narration' => $narration,
            'type' => $name,
            'source' => $meta['bill_receive']->id
        ]);

        // CREDIT PART
        array_push($item_data, [
            'cost_centre_id' => $costCenter,
            'chart_of_account_id' => $credit,
            'debit' => 0,
            'credit' => $amount,
            'narration' => $narration,
            'type' => $name,
            'source' => $meta['bill_receive']->id,
        ]);

        $journal = $this->financeService->saveLedgerEntries(5, date('Y-m-d H:i:s'), 1, '', 'Bill Payable', $item_data,  $exchangeRateId , 0, 0, 0, 0, $json_data);
        // dump($item_data);
    }

    private function _expanceJournal(array $details)
    {

        $meta = $details['meta'];
        $exchangeRate = $details['exchange_rate'];
        $exchangeRateId = $details['exchange_rate_id'];
        $costCenter = $details['cost_center'];
        $onlyCnfChildByKey = $details['cnf_bills'];

        $json_details = [];
        $json_details[] = ['key' => 'INVOICE NO.', 'value' => $meta['bill_receive']->invoice_no];
        $json_details[] = ['key' => 'DATE', 'value' => Carbon::now()->format('Y-m-d')];
        if($exchangeRate > 0) {
            $json_details[] =  ['key' => 'CURRENCY', 'value' => $meta['bill_receive']->currencyData->pms_currency->code];
            $json_details[] =  ['key' => 'EXCHANGE RATE', 'value' => $exchangeRate];
        }
        $comm_invoice = !$meta['bill_receive']->com_invoice->isEmpty() ? implode(', ',collect($meta['bill_receive']->com_invoice)->pluck('invoice_no')->all()) : '';
        if($comm_invoice) {
            $json_details[] =  ['key' => 'Reference No.', 'value'=> $comm_invoice];
        }
        if($meta['bill_receive']->bill_receive_type == 13) {
            $btb_insurance = DB::table('mbmcomm.btb_child_insurance as bci')
                                ->join('mbmcomm.btb_master as b','bci.btb_master_id','b.id')
                                ->join('mbmcomm.setup_insurance_company_name as ic','b.insurance_company_id','ic.id')
                                ->selectRaw("bci.id,bci.mc_prefix_code,bci.insurance_charge,bci.marine_cover_date,
                                bci.btb_master_id,b.lc_number,b.insurance_company_id,ic.company_name")
                                ->where('bci.bill_rcv_id',$meta['bill_receive']->id)
                                ->first();

            $json_details[] =  ['key' => 'ILC NO.', 'value' => $btb_insurance->lc_number];
            $json_details[] =  ['key' => 'INSURANCE COMPANY', 'value' => $btb_insurance->company_name];
            $json_details[] =  ['key' => 'MC NO', 'value' => $btb_insurance->mc_prefix_code];
            $json_details[] =  ['key' => 'MC DATE', 'value' => date('d-M-y', strtotime($btb_insurance->marine_cover_date))];
        }
        $supplier = $this->supplier_info($meta['bill_receive']);
        if($meta['bill_receive']->supplier_id && $supplier['supplier_name']) {
            $json_details[] =  ['key' => $supplier['supplier_category'], 'value' => $supplier['supplier_name']];
        }

        $json_data = (object)[
            'source_point' => strtoupper($meta['bill_receive']->bill->bill_type).' BILL',
            'show_json_data' => 1,
            'details' => $json_details,
            'subject_id' => $meta['bill_receive']->id,
            'subject_type' => 'Bill Payable',
            'unit_id' => $meta['bill_receive']
        ];

        $item_data = [];

        // DEBIT PART
        $btbType = DB::table('mbmcomm.btb_master')->select('btb_type')->where('id', $meta['bill_receive']->subject->import_master->btb_master_id)->first()->btb_type;
        $default_coa = accountDefaultSettings();
        $expenceDebitAccount = in_array($btbType, [4, 6]) ? $default_coa['cwip_plan_and_machinery_acc_id'] : $default_coa['clearing_expense_acc_id'];
        $expenceDebitNarration = in_array($btbType, [4, 6]) ? 'PLANT & MACHINERY EXPENSE :: [BILL NO. '. $meta['bill_receive']->invoice_no . "]" : 'CLEARING EXPENSE :: [BILL NO. '. $meta['bill_receive']->invoice_no . "]";
        $name = in_array($btbType, [4, 6]) ? 'CWIP-PLANT & MACHINERY' : 'CLEARING EXPENSE';
        array_push($item_data, [
            'cost_centre_id' => $costCenter,
            'chart_of_account_id' => $expenceDebitAccount,
            'debit' => collect($onlyCnfChildByKey)->sum('amount'),
            'credit' => 0,
            'narration' => $expenceDebitNarration,
            'type' => $name,
                'source' => $meta['bill_receive']->id
        ]);

        // CREDIT PART
        foreach($onlyCnfChildByKey as $key => $cfBill) {
            // dump($cfBill);
            array_push($item_data, [
                'cost_centre_id' => $costCenter,
                'chart_of_account_id' => $cfBill->coa_id,
                'debit' => 0,
                'credit' => $cfBill->amount,
                'narration' => "EXPANCE OF " . $cfBill->name . " :: [BILL NO. ". $meta['bill_receive']->invoice_no . "]",
                'type' => $cfBill->name,
                'source' => $meta['bill_receive']->id
            ]);
        }

        $journal = $this->financeService->saveLedgerEntries(5, date('Y-m-d H:i:s'), 1, '', 'Bill Payable', $item_data,  $exchangeRateId , 0, 0, 0, 0, $json_data);

        // dd($item_data);
    }

    protected function supplier_info($billReceive)
    {
        $default_coa = accountDefaultSettings();
        $supplier_type = 'Supplier';
        $supplier_name = $credit_account_id = '';
        $billType = BillType::find($billReceive->bill_receive_type);
        $stype = '';//supplier type for finance supplier ledger
        $debit_account_id = $billType->coa_id;

        if($billReceive->supplier_id)
        {
            if($billType->supplier_type == 1){
                if(str_replace('\\', '-', $billReceive->supplier_type) == 'App-Models-Transport-TrVehicle'){
                    $transport_supplier = TrVehicle::with('supplier')->findOrFail($billReceive->supplier_id);
                    if($transport_supplier->supplier){
                        $supplier_name = $transport_supplier->supplier->sup_name.' ('.$transport_supplier->vehicle_no.')';
                    } else {
                        $supplier_name = $transport_supplier->vehicle_no;
                    }
                    
                    $stype = 7;
                    $supplier_type = 'Transport';
                    $credit_account_id = $billReceive->tr_bill_type->coa_id;
                } else {
                    $supplier = MrSupplier::findOrFail($billReceive->supplier_id);
                    $supplier_name = $supplier->sup_name." ($supplier->sup_code)";
                    $credit_account_id = $supplier->payable_account_id;
                    $stype = 1;
                }
            }
            elseif ($billType->supplier_type == 6) {
                $pms_supplier = MrSupplier::findOrFail($billReceive->supplier_id);
                $supplier_name = $pms_supplier->sup_name;
                $credit_account_id = $pms_supplier->payable_account_id;
                $stype = 2;
            }
            elseif ($billType->supplier_type == 2) {
                if(optional($billReceive->tr_bill_type)->ledger_type == 1)
                {
                    $transport_supplier = TrVehicle::with('supplier')->findOrFail($billReceive->supplier_id);
                    $supplier_name = $transport_supplier->supplier->name.' ('.$transport_supplier->vehicle_no.')';
                    $stype = 7;
                    $supplier_type = 'Transport';
                    $credit_account_id = $billReceive->tr_bill_type->coa_id;
                }
                else{
                    $transport_supplier = MrSupplier::findOrFail($billReceive->supplier_id);
                    $supplier_name = $transport_supplier->sup_name." ($transport_supplier->cup_code)";
                    $stype = 3;
                    $credit_account_id = $transport_supplier->payable_account_id;
                }
            }
            elseif ($billType->supplier_type == 3) {
                $forwarder = MrSupplier::findOrFail($billReceive->supplier_id);
                $supplier_name = $forwarder->sup_name;
                $supplier_type = 'Forwarder';
                $credit_account_id = $forwarder->payable_account_id;
                $stype = 4;
            }
            elseif ($billType->supplier_type == 4) {
                $forwarder = MrSupplier::findOrFail($billReceive->supplier_id);
                $supplier_name = $forwarder->sup_name;
                $supplier_type = 'Forwarder';
                $credit_account_id = $forwarder->payable_account_id;
                $stype = 5;
            }
            elseif ($billType->supplier_type == 5) {
                $insurance_company = MrSupplier::findOrFail($billReceive->supplier_id);
                $supplier_name = $insurance_company->sup_name;
                $supplier_type = 'Insurance Company';
                $debit_account_id = $billType->section_type == 1 ? $insurance_company->import_coa_id : $insurance_company->export_coa_id;
                $credit_account_id = $insurance_company->payable_account_id;
                $stype = 6;
            }
            elseif ($billType->supplier_type == 7) {
                $cnf_agent = MrSupplier::findOrFail($billReceive->supplier_id);
                $supplier_name = $cnf_agent->sup_name;
                $credit_account_id = $cnf_agent->payable_account_id;
                $stype = 8;
            }
            elseif($billType->supplier_type == 10){
                $supplier = MrSupplier::findOrFail($billReceive->supplier_id);
                $supplier_name = $supplier->sup_name;
                $credit_account_id = $supplier->payable_account_id;
                $stype = 10;
            } 
            elseif ($supplier_type == 11) {
                $supplier = MrSupplier::findOrFail($billReceive->supplier_id);
                $supplier_name = $supplier->sup_name;
                $credit_account_id = $billType->coa_id;
                $stype = 11;
            } 
            elseif ($supplier_type == 12) {
                $supplier = MrSupplier::findOrFail($billReceive->supplier_id);
                $supplier_name = $supplier->sup_name;
                $credit_account_id = $billType->coa_id;
                $stype = 12;
            } 
            elseif ($supplier_type == 13) {
                $supplier = MrSupplier::findOrFail($billReceive->supplier_id);
                $supplier_name = $supplier->sup_name;
                $credit_account_id = $billType->coa_id;
                $stype = 13;
            } 
            elseif ($supplier_type == 15) {
                $supplier = MrSupplier::findOrFail($billReceive->supplier_id);
                $supplier_name = $supplier->sup_name;
                $credit_account_id = $billType->coa_id;
                $stype = 15;
            }
        } 
        else if($billReceive->bill_receive_type == 1 && $billReceive->transport_bill_type == 1) {
            $credit_account_id = 183;
        } 
        else {
            $credit_account_id = $billType->coa_id;
        }

        return [
            'supplier_category'=>$supplier_type,
            'supplier_name'=>$supplier_name,
            'debit_account_id' => $debit_account_id,
            'credit_account_id'=> $credit_account_id,
            'supplier_type'=>$stype,
        ];
    }

    public function remove_previous_journal($billReceive)
    {
        $data['status'] = 'error';
        DB::beginTransaction();
        try {
            $entries = Entry::with('items')->where('subject_id',$billReceive->id)->whereIn('subject_type', ['Bill Payable','Bill Provision'])->get();
            if(!$entries->isEmpty())
            {
                EntryItem::whereIn('entry_id',collect($entries)->pluck('id')->unique()->filter()->all())->delete();
                SupplierLedgers::whereIn('entry_id',collect($entries)->pluck('id')->unique()->filter()->all())->delete();
                $deleted = Entry::whereIn('id',collect($entries)->pluck('id')->unique()->filter()->all())->delete();
                if($deleted)
                {
                    $data['status'] = 'success';
                    $data['message'] = 'Removed';
                }
            }else{
                $data['status'] = 'success';
                $data['message'] = 'No journal found';
            }
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            $data['message'] = $th->getMessage();
        }
        return $data;
    }

    public function multipleBillSettlement($request){
        //dd($request->all());
        $data['status'] = 'success';
        DB::beginTransaction();
        try {
            $cqn = $cqn2 = "";
            if(in_array($request->payment_method, [2,4,5,6])){
                $cqn = ', CQ No :: '. ($request->existing_cheque ? $request->existing_cheque : $request->cheque_number);
                $cqn2 = $request->existing_cheque ? $request->existing_cheque : $request->cheque_number;
            }

            $currency_code = $request->bills[0]['currency'];
            // $currency_id = $request->bills[0]['currency_id'];
            $exchangeRate = $this->financeService->current_exchange_rate('USD', date('Y-m-d H:i:s'));
            $exchange_rate_id = $exchangeRate->id;
            $exchange_rate = $currency_code != 'BDT' ? (isset($exchangeRate->buying_rate) ? $exchangeRate->buying_rate : $exchangeRate->rate) : 1;

            //$bill_no = implode(', ',collect($request->bills)->pluck('invoice_no')->unique()->all());
            //$item_data = [];
            //$cost_center_id = $sub_cost_center_id = 0;
            //$cost_center_id = $request->bills[0]['cost_center_id'];
            //$sub_cost_center_id = $request->bills[0]['sub_cost_center_id'];
            //$costCenter = CostCentre::findOrFail($cost_center_id);

            $total_paid_amount = $request->total_paid_amount; //number_format($request->total_paid_amount * $exchange_rate,2,'.','');
            $total_vat_amount = 0; //number_format($request->total_vat_amount * $exchange_rate,2,'.','');
            $total_tax_amount = 0; //number_format($request->total_tax_amount * $exchange_rate,2,'.','');

            $journal_ids = [];
            $journal_entries = [];
            $journal_vat_tax_entries = [];
            $entry_ids = [];
            $last_random_code = "";

            $total_paid_amount = number_format($request->total_paid_amount,2,'.','');
            $total_vat_amount = number_format($request->total_vat_amount,2,'.','');
            $total_tax_amount = number_format($request->total_tax_amount,2,'.','');
            $total_ait = $request->total_vat_amount + $request->total_tax_amount;

            $total_bank_amount = $request->total_bank_amount;
            $total_cash_amount = $request->total_cash_amount;
            //dd($request->all());
            $allBills = collect($request->bills)->pluck('invoice_no')->filter()->toArray();
            $bill_type = collect($request->bills)->pluck('bill_type')->filter()->toArray();
            $invoices = join(', ', $allBills);
            $bill_type = join(', ', $bill_type);
            // dd($allBills);
            $notes = $request->remarks;//.'. Bills: '. join(', ', $allBills);
            // dd($request->bills);
            $bank_name = "";
            if($request->bank_ledger_id){
                $bank_name = ChartOfAccount::find($request->bank_ledger_id)->name;
            }

            $journal_date = date('Y-m-d H:i:s');
            if(in_array($request->payment_method, [5, 6]) && $request->payment_date){
                $journal_date = date('Y-m-d H:i:s', strtotime($request->payment_date));
            }

            $cost_center = $request->bills[0]['cost_center_id'];
            $sub_cost_center = $request->bills[0]['sub_cost_center_id'];
            $unit_id = $request->bills[0]['unit_id'];

            $cash_ledger = "";
            if(in_array($request->payment_method, [1, 4, 6])){
                $cash_ledger = $this->getCashLedger($unit_id);
                if(!$cash_ledger){
                    $data['status']  = 'error';
                    $data['message'] = 'Selected unit has no Cash Ledger. Please contact with Finance Department for support. Ext: 1107';
                    return $data;
                }
            }

            //journal part
            $item_data = [];
            $item_data[] = [
                'cost_centre_id' => $cost_center,
                'sub_cost_center_id' => $sub_cost_center,
                'chart_of_account_id' => $request->debit_coa_id,
                'debit' => $total_paid_amount,
                'credit' => 0,
                'narration' => 'Supplier Payment :: Invoices are '.$invoices,
                'type' => 'payment',
                'source' => NULL
            ];

            if($request->bank_ledger_id){
                $item_data[] = [
                    'cost_centre_id' => $cost_center,
                    'sub_cost_center_id' => $sub_cost_center,
                    'chart_of_account_id' => $request->bank_ledger_id,
                    'debit' => 0,
                    'credit' => $total_paid_amount,
                    'narration' => 'CQ No :: '.$cqn2,
                    'type' => 'payment',
                    'source' => NULL
                ];
            }else{
                $item_data[] = [
                    'cost_centre_id' => $cost_center,
                    'sub_cost_center_id' => $sub_cost_center,
                    'chart_of_account_id' => $cash_ledger ?? $request->bank_ledger_id,
                    'debit' => 0,
                    'credit' => $total_paid_amount,
                    'narration' => $request->bank_ledger_id ?? 'CQ No :: '.$cqn2,
                    'type' => 'payment',
                    'source' => NULL
                ];
            }

            $json_data = (object)[
                'source_point' => 'SUPPLIER PAYMENT',
                'show_json_data' => 1,
                'details' => [
                    ['key'=> 'SUPPLIER','value'=> $request->supplier],
                    ['key'=> 'BILL TYPE','value'=> $bill_type],
                    ['key'=> 'BILL NO.','value'=> $invoices]
                ],
                'subject_id' => NULL,
                'subject_type' => 'service-bill-supplier-payment',
                'unit_id' => $unit_id,
                'random_code' => isset($request->random_code) ? $request->random_code .'-'. rand(100,999) : ""
            ];

            if((float) collect($item_data)->sum('debit') != (float) collect($item_data)->sum('credit')){
                $data['status']     = 'error';
                $data['message']    = 'Debit and credit amount mismatch @'. basename(__FILE__) .' and line '.__LINE__;
                return $data;
            }

            // dd($item_data, $bill_records);

            $journal = $this->financeService->saveLedgerEntries(4, $journal_date, 1, '', 'Multiple Bill Settlement :: COA - '. $bank_name . $cqn . ', Supplier :: '. $request->supplier, $item_data, $exchange_rate_id , 0, 0, 0, 0, $json_data);
            // dd($journal);
            if($journal['success'] == true){
                $bill_records = [];
                foreach ($request->bills as $key => $bill) {
                    $bill_records[] = [
                        'entry_id'          => $journal['entry']->id,
                        'amount'            => $bill['paid_amount'],
                        'bill_receive_id'   => $bill['id'],
                        'vat_amount'        => $bill['vat_amount'],
                        'tax'               => $bill['tax_pct'],
                        'tax_amount'        => $bill['tax_amount'],
                    ];

                    $billData =  BillReceive::findOrFail($bill['id']);
                    if($billData){
                        $billData->total_paid = ($billData->total_paid ?? 0) + $bill['paid_amount'];
                        $billData->vat_amount =  ($billData->vat_amount ?? 0) + $bill['vat_amount'];
                        $billData->tax_pct =  $bill['tax_pct'];
                        $billData->tax_amount =  ($billData->tax_amount ?? 0) + $bill['tax_amount'];
                        $billData->payment_method =  $request->payment_method;
                        $billData->status =  16;
                        $billData->payment_status = $billData->total_paid > 0 ?  ($billData->total_paid == $billData->amount ? 2 : 1) : 0;
                        $billData->bill_settled_by =  auth()->user()->id;
                        $billData->bill_settled_dt =  date('Y-m-d H:i:s');
                        $billData->cheque_amount = ($billData->cheque_amount ?? 0) + $bill['paid_amount'];
                        $billData->update();
                    }
                }

                DB::table('mbm_bt.bill_receive_entries')->insert($bill_records);
                
                $entry_ids[] = $journal['entry']->id;
                $journal_entries[] = $journal['entry'];
                $journal_ids[] = [
                    'entry_id' => $journal['entry']->id,
                    'code' => $journal['entry']->code
                ];

                $last_random_code = $journal['random_code'];
                $supplier_explode = explode('_',$request->supplier_id);
                $supplier_ledger = (object)[
                    'supplier_id' => $supplier_explode[0],
                    'date' => date('Y-m-d'),
                    'debit' => $total_paid_amount,
                    'credit' => 0,
                    'payment_type' => self::PAYMENT_TYPE[$request->payment_method],
                    'payment_details' => 'Bill Settlement',
                    'notes' => " Bill Settlement :: [Bill NO:: ".$invoices."]". $cqn,
                    'bank_account_id' => 0,
                    'supplier_payment_id' => 0,
                    'exchange_rate_id' =>  $exchange_rate_id,
                    'supplier_type'=> $supplier_explode[1],
                    'entry_id' => $journal['entry']->id
                ];
                
                $supplier_ledger_data = $this->financeService->saveSupplierLedger($supplier_ledger, $supplier_explode[1]);
                
                if($total_ait > 0){
                    $default_coa = accountDefaultSettings();
                    $vat_acc_id  = $default_coa['vat_payable'];
                    $tax_acc_id  = $default_coa['tax_payable'];
                    $vat_tax_item = [];
                    $vat_tax_details = (object) [
                        'source_point' => 'BILL VAT & TAX',
                        'show_json_data' => 1,
                        'details' => [
                            ['key'=> 'SUPPLIER','value'=> $request->supplier],
                            ['key'=> 'BILL TYPE','value'=> $bill_type],
                            ['key'=> 'BILL NO.','value'=> $invoices],
                            ['key'=> 'VAT AMOUNT','value'=> 'BDT '.number_format($total_vat_amount,2,'.',',')],
                            ['key'=> 'TAX AMOUNT','value'=> 'BDT '.number_format($total_tax_amount,2,'.',',')]
                        ],
                        'subject_id' => NULL,
                        'subject_type' => 'Bill Vat & Tax',
                        'unit_id' => $unit_id
                    ];

                    array_push($vat_tax_item, [
                        'cost_centre_id' => $cost_center,
                        'sub_cost_center_id' => $sub_cost_center,
                        'chart_of_account_id' => $request->debit_coa_id,
                        'debit' => $total_ait,
                        'credit' => 0,
                        'narration' =>  'Supplier payment vat & tax :: Invoice No. '.$invoices,
                        'type' => 'Bill Vat & Tax',
                        'source' => NULL
                    ]);

                    if($total_vat_amount > 0){
                        array_push($vat_tax_item, [
                            'cost_centre_id' => $cost_center,
                            'sub_cost_center_id' => $sub_cost_center,
                            'chart_of_account_id' => $vat_acc_id ,
                            'debit' => 0,
                            'credit' => $total_vat_amount,
                            'narration' => 'Supplier payment vat :: Invoice No. '.$invoices,
                            'type' =>  'Bill Vat & Tax',
                            'source' => NULL
                        ]);
                    }

                    if($total_tax_amount > 0){
                        array_push($vat_tax_item, [
                            'cost_centre_id' => $cost_center,
                            'sub_cost_center_id' => $sub_cost_center,
                            'chart_of_account_id' => $tax_acc_id,
                            'debit' => 0,
                            'credit' => $total_tax_amount,
                            'narration' => 'Supplier payment tax :: Invoice No. '.$invoices,
                            'type' =>  'Bill Vat & Tax',
                            'source' => NULL
                        ]);
                    }

                    $debitSum = number_format(collect($vat_tax_item)->sum('debit'), 2, '.', '');
                    $creditSum = number_format(collect($vat_tax_item)->sum('credit'), 2, '.', '');

                    if ($debitSum != $creditSum) {
                        $data['status'] = 'error';
                        $data['message'] = 'AIT debit and credit amount mismatch @'. basename(__FILE__) .' and line '.__LINE__;
                        return $data;
                    }

                    $jnarration = 'Bill Vat & Tax :: Bill No - '. $invoices . ', Bank :: '. $bank_name . $cqn . ', Supplier :: '. $request->supplier;
                    $vat_tax_journal = $this->financeService->saveLedgerEntries(5, $journal_date, 1, '', $jnarration, $vat_tax_item,  $exchange_rate_id , 0, 0, 0, 0, $vat_tax_details);

                    if($vat_tax_journal['success'] == true){
                        $journal_vat_tax_entries[] = $vat_tax_journal['entry'];
                        $entry_ids[] = $vat_tax_journal['entry']->id;

                        $journal_ids[] = [
                            'entry_id' => $vat_tax_journal['entry']->id,
                            'code' => $vat_tax_journal['entry']->code
                        ];

                        $supplier_explode = explode('_',$request->supplier_id);
                        if($total_vat_amount > 0){
                            $supplier_ledger = (object)[
                                'supplier_id' => $supplier_explode[0],
                                'date' => date('Y-m-d'),
                                'debit' => $total_vat_amount,
                                'credit' => 0,
                                'payment_type' => self::PAYMENT_TYPE[$request->payment_method],
                                'payment_details' => 'Vat & Tax',
                                'notes' => " Bill Settlement :: [Bill NO:: ".$invoices."]". $cqn,
                                'bank_account_id' => 0,
                                'supplier_payment_id' => 0,
                                'exchange_rate_id' =>  $exchange_rate_id,
                                'supplier_type'=> $supplier_explode[1],
                                'entry_id' => $vat_tax_journal['entry']->id,
                                'coa_id' => $vat_acc_id
                            ];
                            $this->financeService->saveSupplierLedger($supplier_ledger, $supplier_explode[1]);
                        }

                        if($total_tax_amount > 0){
                            $supplier_ledger = (object)[
                                'supplier_id' => $supplier_explode[0],
                                'date' => date('Y-m-d'),
                                'debit' => $total_tax_amount,
                                'credit' => 0,
                                'payment_type' => self::PAYMENT_TYPE[$request->payment_method],
                                'payment_details' => 'Vat & Tax',
                                'notes' => " Bill Settlement :: [Bill NO:: ".$invoices."]". $cqn,
                                'bank_account_id' => 0,
                                'supplier_payment_id' => 0,
                                'exchange_rate_id' =>  $exchange_rate_id,
                                'supplier_type'=> $supplier_explode[1],
                                'entry_id' => $vat_tax_journal['entry']->id,
                                'coa_id' => $tax_acc_id
                            ];
                            $this->financeService->saveSupplierLedger($supplier_ledger, $supplier_explode[1]);
                        }

                    }else{
                        DB::rollBack();
                        $data['status'] = 'error';
                        $data['message'] = 'Failed to create vat & tax journal @'. basename(__FILE__) .' and line '.__LINE__;
                        return $data;
                    }
                }

                $data['entry'] = [];
                $data['vat_tax_entry'] = [];
                $data['journal_ids'] = $journal_ids;
                $data['entry_ids'] = $entry_ids;
                $data['random_code'] = $last_random_code;

                if(isset($journal_vat_tax_entries[0])){
                    $data['vat_tax_entry'] = $journal_vat_tax_entries;
                }

                $data['entry'] = $journal_entries;
                if($request->bank_id && $request->cheque_type){
                    $bill_amount30 = $request->total_bank_amount > 0 ? number_format($request->total_bank_amount * $exchange_rate,2,'.','') : $total_paid_amount;
                    $tax_amount30 = $total_tax_amount;
                    $vat_amount30 = $total_vat_amount;
                    $existing_cheque = $request->existing_cheque;

                    $supplier_explode = explode('_',$request->supplier_id);
                    //dd($supplier_explode[0]);
                    if(in_array($request->payment_method, [2,4])){
                        if($existing_cheque){
                            $ex_cr_cq = ChequeRegister::where('cheque_number', $existing_cheque);
                            if(!$ex_cr_cq->exists()){
                                DB::rollback();
                                $data['status'] = 'error';
                                $data['message'] = 'Existing Cheque Not Found @'. basename(__FILE__) .' and line '.__LINE__;
                                return $data;
                            }

                            $ex_cr_data = $ex_cr_cq->first();
                            if($ex_cr_data->subject_id != $supplier_explode[0]){
                                DB::rollback();
                                $data['status'] = 'error';
                                $data['message'] = 'Bill supplier and cheque supplier not same @'. basename(__FILE__) .' and line '.__LINE__;
                                return $data;
                            }

                            if($ex_cr_data->json_journal){
                                $json_journal_decodes = json_decode($ex_cr_data->json_journal);
                                foreach($json_journal_decodes as $json_journal_decode){
                                    $journal_ids[] = [
                                        "entry_id" => $json_journal_decode->entry_id,
                                        "code" => $json_journal_decode->code
                                    ];
                                }
                            }

                            $bill_amount30 += $ex_cr_data->amount;
                            $tax_amount30 += $ex_cr_data->tax;
                            $vat_amount30 += $ex_cr_data->vat;
                            $notes .= $ex_cr_data->narration;
                        }

                        $cheque_book_page = DB::table('pms.cheque_book_pages as cbp')
                        ->join('pms.cheque_books as cb','cbp.cheque_book_id','cb.id')
                        ->leftJoin('pms.cheque_registers as cr','cbp.id','cr.cheque_book_page_id')
                        ->where('cb.bank_account_id', $request->bank_id)
                        ->where('cbp.is_damaged','<>',1);

                        if($existing_cheque){
                            $cheque_book_page = $cheque_book_page->where('cbp.page_number', $existing_cheque);
                        } else {
                            $cheque_book_page = $cheque_book_page->whereNull('cr.id');
                        }

                        $cheque_book_page = $cheque_book_page->select('cbp.*')
                        ->orderBy('cbp.id','asc')
                        ->first();

                        if($cheque_book_page)
                        {
                            $cheque_type = $request->cheque_type;
                            $beneficiary = $request->supplier;
                            if($request->beneficiary){
                                $beneficiary = $request->beneficiary;
                            }

                            $cr_data = [
                                'cheque_number' => $cheque_book_page->page_number
                            ];

                            if($existing_cheque){
                                $update_data = [
                                    'amount' => $bill_amount30,
                                    'narration' => $notes,
                                    'tax' => $tax_amount30,
                                    'vat' => $vat_amount30,
                                    'json_journal' => json_encode($journal_ids)
                                ];
                            } else {
                                $update_data = [
                                    'bank_account_id' => $request->bank_id,
                                    'entry_id' => $journal['entry']->id,
                                    'supplier_ledger_id' => $request->supplier_id ? $supplier_ledger_data['id'] : NULL,
                                    'cheque_number' => $cheque_book_page->page_number,
                                    'cheque_date' => date('Y-m-d'),
                                    'source' => 'bank-payment',
                                    'type' => $cheque_type ? $cheque_type : 'cheque',
                                    'debit_credit' => 'C',
                                    'amount' => $bill_amount30,
                                    'narration' => $notes,
                                    'cheque_book_page_id' => $cheque_book_page->id,
                                    'subject_type' => self::SUPPLIER_TYPE[$supplier_explode[1]],
                                    'subject_id' => $supplier_explode[0],
                                    'beneficiary' => $cheque_type == 'cash' ? 'CASH' : $beneficiary,
                                    'tax' => $tax_amount30,
                                    'vat' => $vat_amount30,
                                    'json_journal' => json_encode($journal_ids)
                                ];
                            }

                            $register = ChequeRegister::updateOrCreate($cr_data, $update_data);
                            if($register){
                                ChequeBookPage::find($cheque_book_page->id)->update([
                                    'entry_id' => isset($journal_ids[0]) ? $journal_ids[0]['entry_id'] : NULL,
                                    'json_journal' => json_encode($journal_ids)
                                ]);
                            }else{
                                DB::rollback();
                                $data['status'] = 'error';
                                $data['message'] = 'Cheque book register failed @'. basename(__FILE__) .' and line '.__LINE__;
                                return $data;
                            }
                        }
                        // else{
                        //     DB::rollback();
                        //     $data['status'] = 'error';
                        //     $data['message'] = 'No cheque book page available @'. basename(__FILE__) .' and line '.__LINE__;
                        //     return $data;
                        // }
                    }
                }

                $approval_updated = MrCommonApproval::whereIn('id',$request->approvalIds)->update([
                    'status' => 1,
                    'comment' => $request->remarks,
                    'causer_id' =>  auth()->user()->id,
                    'updated_by' => auth()->user()->id
                ]);

                if($approval_updated){
                    BillAdjustment::create([
                        'code' => date('ymdHis').rand(11,99),
                        'total_bill_amount' => $request->total_bill_amount,
                        'sub_total_amount' => $request->total_paid_amount,
                        'total_vat_amount' => $request->total_vat_amount,
                        'total_tax_amount' => $request->total_tax_amount,
                        'type' => 2,
                        'remarks' => $request->remarks,
                        'bills' => json_encode($request->bills),
                        'created_by' => auth()->user()->id,
                        'bill_screen' => 2
                    ]);
                }else{
                    DB::rollBack();
                    $data['status'] = 'error';
                    $data['message'] = 'Failed to update status @'. basename(__FILE__) .' and line '.__LINE__;
                    return $data;
                }

                DB::commit();
                $data['status']     = 'success';
                $data['message']    = 'All bill settled successfully';
                return $data;
            } else {
                DB::rollBack();
                $data['status'] = 'error';
                $data['message'] = 'Unable to create Journal @'. basename(__FILE__) .' and line '.__LINE__;
                return $data;
            }
            
            // return 3;

            // dd($journal_date);
            // foreach ($request->bills as $key => $bill) {
            //     $item_data = [];

            //     $currency_code = $bill['currency'];
            //     $currency_id = $bill['currency_id'];
            //     $exchangeRate = $this->financeService->current_exchange_rate($currency_code, date('Y-m-d H:i:s'));
            //     $exchange_rate_id = $exchangeRate->id;
            //     $exchange_rate = $currency_code != 'BDT' ? (isset($exchangeRate->buying_rate) ? $exchangeRate->buying_rate : $exchangeRate->rate) : 1;

            //     $cost_center = $bill['cost_center_id'];
            //     $sub_cost_center = $bill['sub_cost_center_id'];
            //     $bill_type = $bill['bill_type'];
            //     $unit_id = $bill['unit_id'];
            //     $invoice_no = $bill['invoice_no'];
            //     $invoice_amount = number_format($bill['paid_amount'] * $exchange_rate,2,'.','');

            //     $item_data[] = [
            //         'cost_centre_id' => $cost_center,
            //         'sub_cost_center_id' => $sub_cost_center,
            //         'chart_of_account_id' => $request->debit_coa_id,
            //         'debit' => $invoice_amount,
            //         'credit' => 0,
            //         'narration' => 'Supplier Payment :: Invoice No. '.$invoice_no ,
            //         'type' => 'payment',
            //         'source' => $bill['id']
            //     ];

            //     $cash_ledger = "";
            //     if(in_array($request->payment_method, [1, 4, 6])){
            //         $cash_ledger = $this->getCashLedger($bill['unit_id']);
            //         if(!$cash_ledger){
            //             $data['status']  = false;
            //             $data['type']  = 'error';
            //             $data['message'] = 'Cash ledger not found to settle invoice '.$invoice_no.' in cash. Please contact with Finance Department for the support. Ext: 1107';
            //             return $data;
            //         }
            //     }

            //     if($request->bank_ledger_id){
            //         $item_data[] = [
            //             'cost_centre_id' => $cost_center,
            //             'sub_cost_center_id' => $sub_cost_center,
            //             'chart_of_account_id' => $request->bank_ledger_id,
            //             'debit' => 0,
            //             'credit' => $invoice_amount,
            //             'narration' => 'Supplier Payment :: Invoice No. '.$invoice_no.$cqn,
            //             'type' => 'payment',
            //             'source' => $bill['id']
            //         ];
            //     }else{
            //         $item_data[] = [
            //             'cost_centre_id' => $cost_center,
            //             'sub_cost_center_id' => $sub_cost_center,
            //             'chart_of_account_id' => $cash_ledger ?? $request->bank_ledger_id,
            //             'debit' => 0,
            //             'credit' => $invoice_amount,
            //             'narration' => 'Supplier Payment :: Invoice No. '.$invoice_no.$cqn,
            //             'type' => 'payment',
            //             'source' => $bill['id']
            //         ];
            //     }

            //     $json_data = (object)[
            //         'source_point' => 'SUPPLIER PAYMENT',
            //         'show_json_data' => 1,
            //         'details' => [
            //             ['key'=> 'SUPPLIER','value'=> $request->supplier],
            //             ['key'=> 'BILL TYPE','value'=> $bill_type],
            //             ['key'=> 'BILL NO.','value'=> $invoice_no]
            //         ],
            //         'subject_id' => $bill['id'],
            //         'subject_type' => 'service-bill-supplier-payment',
            //         'unit_id' => $unit_id,
            //         'random_code' => isset($request->random_code) ? $request->random_code.'-'.$bill['id'] : ""
            //     ];

            //     if($exchange_rate > 1){
            //         $json_data->details[] =  ['key'=> 'AMOUNT','value'=> $currency_code.' '.$invoice_amount];
            //         $json_data->details[] =  ['key'=> 'EXCHANGE RATE','value'=> $exchange_rate];
            //     }

            //     $journal = $this->financeService->saveLedgerEntries(4, $journal_date, 1, '', 'Bill Settlement :: Bill No - '.$invoice_no. ', Bank :: '. $bank_name . $cqn . ', Supplier :: '. $request->supplier, $item_data,  $exchange_rate_id , 0, 0, 0, 0, $json_data);
            //     // dd($journal);

            //     if($journal['success'] == true){
            //         $entry_ids[] = $journal['entry']->id;
            //         $journal_entries[] = $journal['entry'];
            //         $journal_ids[] = [
            //             'entry_id' => $journal['entry']->id,
            //             'code' => $journal['entry']->code
            //         ];

            //         $last_random_code = $journal['random_code'];

            //         $supplier_explode = explode('_',$request->supplier_id);
            //         // dd($request->supplier_id);
            //         $supplier_ledger = (object)[
            //             'supplier_id' => $supplier_explode[0],
            //             'date' => date('Y-m-d'),
            //             'debit' => $invoice_amount,
            //             'credit' => 0,
            //             'payment_type' => self::PAYMENT_TYPE[$request->payment_method],
            //             'payment_details' => 'Bill Settlement',
            //             'notes' => " Bill Settlement :: [Bill NO:: ".$invoice_no."]". $cqn,
            //             'bank_account_id' => 0,
            //             'supplier_payment_id' => 0,
            //             'exchange_rate_id' =>  $exchange_rate_id,
            //             'supplier_type'=> $supplier_explode[1],
            //             'entry_id' => $journal['entry']->id
            //         ];
            //         $supplier_ledger_data =  $this->financeService->saveSupplierLedger($supplier_ledger,$supplier_explode[1]);
            //     }else{
            //         DB::rollBack();
            //         $data['status'] = 'error';
            //         $data['message'] = 'Unable to create Journal. L2640';
            //         return $data;
            //     }

            //     //vat tax journal
            //     $vat_amount = number_format($bill['vat_amount'] * $exchange_rate,2,'.','');
            //     $total_vat_amount += $vat_amount;

            //     $tax_amount = number_format($bill['tax_amount'] * $exchange_rate,2,'.','');
            //     $total_tax_amount += $tax_amount;

            //     $vat_tax_amount = $vat_amount + $tax_amount;
            //     if($vat_tax_amount > 0)
            //     {
            //         $default_coa = accountDefaultSettings();
            //         $vat_acc_id  = $default_coa['vat_payable'];
            //         $tax_acc_id  = $default_coa['tax_payable'];
            //         $vat_tax_item = [];
            //         $vat_tax_details = (object) [
            //             'source_point' => 'BILL VAT & TAX',
            //             'show_json_data' => 1,
            //             'details' => [
            //                 ['key'=> 'SUPPLIER','value'=> $request->supplier],
            //                 ['key'=> 'BILL TYPE','value'=> $bill_type],
            //                 ['key'=> 'BILL NO.','value'=> $invoice_no],
            //                 ['key'=> 'VAT AMOUNT','value'=> 'BDT '.number_format($vat_amount,2,'.',',')],
            //                 ['key'=> 'TAX AMOUNT','value'=> 'BDT '.number_format($tax_amount,2,'.',',')]
            //             ],
            //             'subject_id' => $bill['id'],
            //             'subject_type' => 'Bill Vat & Tax',
            //             'unit_id' => $unit_id
            //         ];
            //         if($exchange_rate > 1){
            //             $vat_tax_details['details'][] =  ['key'=> 'VAT AMOUNT','value'=> $currency_code.' '.$vat_amount];
            //             $vat_tax_details['details'][] =  ['key'=> 'TAX AMOUNT','value'=> $currency_code.' '.$tax_amount];
            //             $vat_tax_details['details'][] =  ['key'=> 'EXCHANGE RATE','value'=> $exchange_rate];
            //         }
            //         array_push($vat_tax_item, [
            //             'cost_centre_id' => $cost_center,
            //             'sub_cost_center_id' => $sub_cost_center,
            //             'chart_of_account_id' => $request->debit_coa_id,
            //             'debit' => $vat_tax_amount,
            //             'credit' => 0,
            //             'narration' =>  'Supplier payment vat & tax :: Invoice No. '.$invoice_no. $cqn,
            //             'type' => 'Bill Vat & Tax',
            //             'source' => $bill['id']
            //         ]);

            //         if($vat_amount > 0){
            //             array_push($vat_tax_item, [
            //                 'cost_centre_id' => $cost_center,
            //                 'sub_cost_center_id' => $sub_cost_center,
            //                 'chart_of_account_id' => $vat_acc_id ,
            //                 'debit' => 0,
            //                 'credit' => $vat_amount,
            //                 'narration' => 'Supplier payment vat :: Invoice No. '.$invoice_no,
            //                 'type' =>  'Bill Vat & Tax',
            //                 'source' => $bill['id'],
            //             ]);
            //         }

            //         if($tax_amount > 0){
            //             array_push($vat_tax_item, [
            //                 'cost_centre_id' => $cost_center,
            //                 'sub_cost_center_id' => $sub_cost_center,
            //                 'chart_of_account_id' => $tax_acc_id,
            //                 'debit' => 0,
            //                 'credit' => $tax_amount,
            //                 'narration' => 'Supplier payment tax :: Invoice No. '.$invoice_no,
            //                 'type' =>  'Bill Vat & Tax',
            //                 'source' => $bill['id'],
            //             ]);
            //         }

            //         $debitSum = number_format(collect($vat_tax_item)->sum('debit'), 2, '.', '');
            //         $creditSum = number_format(collect($vat_tax_item)->sum('credit'), 2, '.', '');

            //         if ($debitSum != $creditSum) {
            //             $data['status'] = 'error';
            //             $data['message'] = 'Vat & Tax Journal debit and credit balance mismatch';
            //             return $data;
            //         }

            //         $vat_tax_journal = $this->financeService->saveLedgerEntries(5, date('Y-m-d H:i:s'), 1, '', 'Bill Vat & Tax :: Bill No - '. $invoice_no . ', Bank :: '. $bank_name . $cqn . ', Supplier :: '. $request->supplier, $vat_tax_item,  $exchange_rate_id , 0, 0, 0, 0, $vat_tax_details);
            //         if($vat_tax_journal['success'] == true){
            //             $journal_vat_tax_entries[] = $vat_tax_journal['entry'];
            //             $entry_ids[] = $vat_tax_journal['entry']->id;

            //             $journal_ids[] = [
            //                 'entry_id' => $vat_tax_journal['entry']->id,
            //                 'code' => $vat_tax_journal['entry']->code
            //             ];

            //             $supplier_explode = explode('_',$request->supplier_id);
            //             $supplier_ledger = (object)[
            //                 'supplier_id' => $supplier_explode[0],
            //                 'date' => date('Y-m-d'),
            //                 'debit' => $vat_tax_amount,
            //                 'credit' => 0,
            //                 'payment_type' => self::PAYMENT_TYPE[$request->payment_method],
            //                 'payment_details' => 'Vat & Tax',
            //                 'notes' => " Bill Settlement :: [Bill NO:: ".$invoice_no."]". $cqn,
            //                 'bank_account_id' => 0,
            //                 'supplier_payment_id' => 0,
            //                 'exchange_rate_id' =>  $exchange_rate_id,
            //                 'supplier_type'=> $supplier_explode[1],
            //                 'entry_id' => $vat_tax_journal['entry']->id
            //             ];
            //             $supplier_ledger_data =  $this->financeService->saveSupplierLedger($supplier_ledger,$supplier_explode[1]);

            //         }else{
            //             DB::rollBack();
            //             $data['status'] = 'error';
            //             $data['message'] = 'Failed to create vat & tax journal';
            //             return $data;
            //         }
            //     }

            //     $billData =  BillReceive::findOrFail($bill['id']);
            //     if($billData)
            //     {
            //         $billData->total_paid = ($billData->total_paid ?? 0) + $bill['paid_amount'];
            //         $billData->vat_amount =  $bill['vat_amount'];
            //         $billData->tax_pct =  $bill['tax_pct'];
            //         $billData->tax_amount =  $bill['tax_amount'];
            //         $billData->payment_method =  $request->payment_method;
            //         $billData->status =  16;
            //         $billData->payment_status = $billData->total_paid > 0 ?  ($billData->total_paid == $billData->amount ? 2 : 1) : 0;
            //         $billData->bill_settled_by =  auth()->user()->id;
            //         $billData->bill_settled_dt =  date('Y-m-d H:i:s');
            //         $billData->cheque_amount = $bill['paid_amount'];
            //         $billData->update();
            //     }
            // }

            // $data['entry'] = [];
            // $data['vat_tax_entry'] = [];
            // $data['journal_ids'] = $journal_ids;
            // $data['entry_ids'] = $entry_ids;
            // $data['random_code'] = $last_random_code;

            // if(isset($journal_vat_tax_entries[0])){
            //     $data['vat_tax_entry'] = $journal_vat_tax_entries;
            // }

            // if(count($journal_entries) > 0){
            //     $data['entry'] = $journal_entries;
            //     if($request->bank_id && $request->cheque_type){
            //         $bill_amount30 = $request->total_bank_amount > 0 ? number_format($request->total_bank_amount * $exchange_rate,2,'.','') : $total_paid_amount;
            //         $tax_amount30 = $total_tax_amount;
            //         $vat_amount30 = $total_vat_amount;
            //         $existing_cheque = $request->existing_cheque;

            //         $supplier_explode = explode('_',$request->supplier_id);
            //         //dd($supplier_explode[0]);
            //         if(in_array($request->payment_method, [2,4])){
            //             if($existing_cheque){
            //                 $ex_cr_cq = ChequeRegister::where('cheque_number', $existing_cheque);
            //                 if(!$ex_cr_cq->exists()){
            //                     DB::rollback();
            //                     $data['status'] = 'error';
            //                     $data['message'] = 'Existing Cheque Not Found @'. basename(__FILE__) .' and line '.__LINE__;
            //                     return $data;
            //                 }

            //                 $ex_cr_data = $ex_cr_cq->first();
            //                 if($ex_cr_data->subject_id != $supplier_explode[0]){
            //                     DB::rollback();
            //                     $data['status'] = 'error';
            //                     $data['message'] = 'Bill supplier and cheque supplier not same @'. basename(__FILE__) .' and line '.__LINE__;
            //                     return $data;
            //                 }

            //                 if($ex_cr_data->json_journal){
            //                     $json_journal_decodes = json_decode($ex_cr_data->json_journal);
            //                     foreach($json_journal_decodes as $json_journal_decode){
            //                         $journal_ids[] = [
            //                             "entry_id" => $json_journal_decode->entry_id,
            //                             "code" => $json_journal_decode->code
            //                         ];
            //                     }
            //                 }

            //                 $bill_amount30 += $ex_cr_data->amount;
            //                 $tax_amount30 += $ex_cr_data->tax;
            //                 $vat_amount30 += $ex_cr_data->vat;
            //                 $notes .= $ex_cr_data->narration;
            //             }

            //             $cheque_book_page = DB::table('pms.cheque_book_pages as cbp')
            //             ->join('pms.cheque_books as cb','cbp.cheque_book_id','cb.id')
            //             ->leftJoin('pms.cheque_registers as cr','cbp.id','cr.cheque_book_page_id')
            //             ->where('cb.bank_account_id', $request->bank_id)
            //             ->where('cbp.is_damaged','<>',1);

            //             if($existing_cheque){
            //                 $cheque_book_page = $cheque_book_page->where('cbp.page_number', $existing_cheque);
            //             } else {
            //                 $cheque_book_page = $cheque_book_page->whereNull('cr.id');
            //             }

            //             $cheque_book_page = $cheque_book_page->select('cbp.*')
            //             ->orderBy('cbp.id','asc')
            //             ->first();

            //             if($cheque_book_page)
            //             {
            //                 $cheque_type = $request->cheque_type;
            //                 $beneficiary = $request->supplier;
            //                 if($request->beneficiary){
            //                     $beneficiary = $request->beneficiary;
            //                 }

            //                 $cr_data = [
            //                     'cheque_number' => $cheque_book_page->page_number
            //                 ];

            //                 if($existing_cheque){
            //                     $update_data = [
            //                         'amount' => $bill_amount30,
            //                         'narration' => $notes,
            //                         'tax' => $tax_amount30,
            //                         'vat' => $vat_amount30,
            //                         'json_journal' => json_encode($journal_ids)
            //                     ];
            //                 } else {
            //                     $update_data = [
            //                         'bank_account_id' => $request->bank_id,
            //                         'entry_id' => $journal['entry']->id,
            //                         'supplier_ledger_id' => $request->supplier_id ? $supplier_ledger_data['id'] : NULL,
            //                         'cheque_number' => $cheque_book_page->page_number,
            //                         'cheque_date' => date('Y-m-d'),
            //                         'source' => 'bank-payment',
            //                         'type' => $cheque_type ? $cheque_type : 'cheque',
            //                         'debit_credit' => 'C',
            //                         'amount' => $bill_amount30,
            //                         'narration' => $notes,
            //                         'cheque_book_page_id' => $cheque_book_page->id,
            //                         'subject_type' => self::SUPPLIER_TYPE[$supplier_explode[1]],
            //                         'subject_id' => $supplier_explode[0],
            //                         'beneficiary' => $cheque_type == 'cash' ? 'CASH' : $beneficiary,
            //                         'tax' => $tax_amount30,
            //                         'vat' => $vat_amount30,
            //                         'json_journal' => json_encode($journal_ids)
            //                     ];
            //                 }

            //                 $register = ChequeRegister::updateOrCreate($cr_data, $update_data);
            //                 if($register){
            //                     ChequeBookPage::find($cheque_book_page->id)->update([
            //                         'entry_id' => isset($journal_ids[0]) ? $journal_ids[0]['entry_id'] : NULL,
            //                         'json_journal' => json_encode($journal_ids)
            //                     ]);
            //                 }else{
            //                     DB::rollback();
            //                     $data['status'] = 'error';
            //                     $data['message'] = 'Cheque book register failed @'. basename(__FILE__) .' and line '.__LINE__;
            //                     return $data;
            //                 }
            //             }else{
            //                 DB::rollback();
            //                 $data['status'] = 'error';
            //                 $data['message'] = 'No cheque book page available @'. basename(__FILE__) .' and line '.__LINE__;
            //                 return $data;
            //             }
            //         }
            //     }

            //     $approval_updated = MrCommonApproval::whereIn('id',$request->approvalIds)->update([
            //         'status' => 1,
            //         'comment' => $request->remarks,
            //         'causer_id' =>  auth()->user()->id,
            //         'updated_by' => auth()->user()->id
            //     ]);

            //     if($approval_updated){
            //         BillAdjustment::create([
            //             'code' => date('ymdHis').rand(11,99),
            //             'total_bill_amount' => $request->total_bill_amount,
            //             'sub_total_amount' => $request->total_paid_amount,
            //             'total_vat_amount' => $request->total_vat_amount,
            //             'total_tax_amount' => $request->total_tax_amount,
            //             'type' => 2,
            //             'remarks' => $request->remarks,
            //             'bills' => json_encode($request->bills),
            //             'created_by' => auth()->user()->id,
            //             'bill_screen' => 2
            //         ]);
            //         $data['message'] = 'All bill settled successfully';
            //     }else{
            //         DB::rollBack();
            //         $data['status'] = 'error';
            //         $data['message'] = 'Failed to update status @'. basename(__FILE__) .' and line '.__LINE__;
            //         return $data;
            //     }
            // } else {
            //     DB::rollBack();
            //     $data['status'] = 'error';
            //     $data['message'] = 'Failed to create payment journal @'. basename(__FILE__) .' and line '.__LINE__;
            //     return $data;
            // }
            // DB::commit();
        } catch (\Exception $th) {
            DB::rollBack();
            $data['status'] = 'error';
            $data['message'] = $th->getMessage();
        }

        return $data;


        // dd($data);

        // $json_data = (object)[
        //     'source_point' => 'SUPPLIER PAYMENT',
        //     'show_json_data' => 1,
        //     'details' => [
        //         ['key'=> 'SUPPLIER','value'=> $request->supplier_name],
        //         ['key'=> 'BILL TYPE','value'=> implode(', ',collect($request->bills)->pluck('bill_type')->unique()->all())],
        //         ['key'=> 'BILL NO.','value'=> $bill_no],
        //     ],
        //     'subject_id' => null,
        //     'subject_type' => 'service-bill-supplier-payment',
        //     'unit_id' => $request->unit_id
        // ];
        // if($exchange_rate > 1){
        //     $json_data->details[] =  ['key'=> 'AMOUNT','value'=> $currency_code.' '.$request->total_paid_amount];
        //     $json_data->details[] =  ['key'=> 'EXCHANGE RATE','value'=> $exchange_rate];
        // }

        // if((float) collect($item_data)->sum('debit') == (float) collect($item_data)->sum('credit'))
        // {
        //     $journal = $this->financeService->saveLedgerEntries(5, date('Y-m-d H:i:s'), 1, '', 'Bill Settlement', $item_data,  $exchange_rate_id , 0, 0, 0, 0, $json_data);//LS = Loan Settlement
        //     if($journal['success'] == true)
        //     {
        //         $data['entry'] = $journal['entry'];
        //         $supplier_explode = explode('_',$request->supplier_id);
        //         $supplier_ledger = (object)[
        //             'supplier_id' => $supplier_explode[0],
        //             'date' => date('Y-m-d'),
        //             'debit' => $total_paid_amount,
        //             'credit' => 0,
        //             'payment_type' => self::PAYMENT_TYPE[$request->payment_method],
        //             'payment_details' => 'Bill Settlement',
        //             'notes' => " Bill Settlement :: [Bill NO:: ".$bill_no."]",
        //             'bank_account_id' => 0,
        //             'supplier_payment_id' => 0,
        //             'exchange_rate_id' =>  $exchange_rate_id,
        //             'supplier_type'=> $supplier_explode[1],
        //             'entry_id' => $journal['entry']->id
        //         ];
        //         $supplier_ledger_data =  $this->financeService->saveSupplierLedger($supplier_ledger,$supplier_explode[1]);
        //         if($request->bank_id && $request->cheque_type){
        //             if(in_array($request->payment_method, [2,4])){
        //                 $cheque_book_page = DB::table('pms.cheque_book_pages as cbp')
        //                 ->join('pms.cheque_books as cb','cbp.cheque_book_id','cb.id')
        //                 ->leftJoin('pms.cheque_registers as cr','cbp.id','cr.cheque_book_page_id')
        //                 ->where('cb.bank_account_id',$request->bank_id)
        //                 ->where('cbp.is_damaged','<>',1)
        //                 ->whereNull('cr.id')
        //                 ->select('cbp.*')
        //                 ->orderBy('cbp.id','asc')
        //                 ->first();

        //                 if($cheque_book_page)
        //                 {
        //                     $cheque_type = $request->cheque_type;
        //                     $register = ChequeRegister::create([
        //                         'bank_account_id' => $request->bank_id,
        //                         'entry_id' => $journal['entry']->id,
        //                         'supplier_ledger_id' => $supplier_ledger_data['id'],
        //                         'cheque_date' => date('Y-m-d'),
        //                         'source' => 'bank-payment',
        //                         'type' => $cheque_type ? $cheque_type : 'cheque',
        //                         'debit_credit' => 'C',
        //                         'amount' => $request->total_bank_amount > 0 ? number_format($request->total_bank_amount * $exchange_rate,2,'.','') : $total_paid_amount,
        //                         'narration' => $request->remarks,
        //                         'cheque_book_page_id' => $cheque_book_page->id,
        //                         'subject_type' => $supplier_types[$supplier_explode[1]],
        //                         'subject_id' => $request->supplier_id,
        //                         'beneficiary' => $cheque_type == 'cash' ? 'CASH' : $request->supplier_name,
        //                         'tax' => $tax_amount,
        //                         'vat' => $vat_amount
        //                     ]);
        //                     if($register)
        //                     {
        //                         ChequeBookPage::find($cheque_book_page->id)->update(['entry_id'=>$journal['entry']->id]);
        //                     }else{
        //                         $data['status'] = 'error';
        //                         $data['message'] = 'Cheque book register failed';
        //                         return $data;
        //                     }

        //                 }else{
        //                     $data['status'] = 'error';
        //                     $data['message'] = 'No cheque book page available';
        //                     return $data;
        //                 }
        //             }
        //         }

        //         $vat_tax_amount = $vat_amount + $tax_amount;
        //         if($vat_tax_amount > 0)
        //         {
        //             $default_coa = accountDefaultSettings();
        //             $vat_acc_id  = $default_coa['vat_payable'];
        //             $tax_acc_id  = $default_coa['tax_payable'];
        //             $vat_tax_item = [];
        //             $vat_tax_details = [
        //                 'source_point' => 'BILL VAT & TAX',
        //                 'show_json_data' => 1,
        //                 'details' => [
        //                     ['key'=> 'SUPPLIER','value'=> $request->supplier_name],
        //                     ['key'=> 'BILL TYPE','value'=> implode(', ',collect($request->bills)->pluck('bill_type')->unique()->all())],
        //                     ['key'=> 'BILL NO.','value'=> $bill_no],
        //                     ['key'=> 'VAT AMOUNT','value'=> 'BDT '.number_format($vat_amount,2,'.',',')],
        //                     ['key'=> 'TAX AMOUNT','value'=> 'BDT '.number_format($tax_amount,2,'.',',')]
        //                 ],
        //                 'subject_id' => null,
        //                 'subject_type' => 'Bill Vat & Tax',
        //                 'unit_id' => $request->unit_id
        //             ];
        //             if($exchange_rate > 1){
        //                 $vat_tax_details['details'][] =  ['key'=> 'VAT AMOUNT','value'=> $currency_code.' '.$request->total_vat_amount];
        //                 $vat_tax_details['details'][] =  ['key'=> 'TAX AMOUNT','value'=> $currency_code.' '.$request->total_tax_amount];
        //                 $vat_tax_details['details'][] =  ['key'=> 'EXCHANGE RATE','value'=> $exchange_rate];
        //             }
        //             array_push($vat_tax_item, [
        //                 'cost_centre_id' => $cost_center_id,
        //                 'sub_cost_center_id' => $sub_cost_center_id,
        //                 'chart_of_account_id' => $request->debit_coa_id,
        //                 'debit' => $vat_tax_amount,
        //                 'credit' => 0,
        //                 'narration' =>  'Supplier payment vat & tax :: Invoice No. '.$bill_no,
        //                 'type' => 'Bill Vat & Tax',
        //                 'source' => null
        //             ]);

        //             if($vat_amount > 0){
        //                 array_push($vat_tax_item, [
        //                     'cost_centre_id' => $cost_center_id,
        //                     'sub_cost_center_id' => $sub_cost_center_id,
        //                     'chart_of_account_id' => $vat_acc_id ,
        //                     'debit' => 0,
        //                     'credit' => $vat_amount,
        //                     'narration' => 'Supplier payment vat :: Invoice No. '.$bill_no,
        //                     'type' =>  'Bill Vat & Tax',
        //                     'source' => null,
        //                 ]);

        //             }

        //             if($tax_amount > 0){
        //                 array_push($vat_tax_item, [
        //                     'cost_centre_id' => $cost_center_id,
        //                     'sub_cost_center_id' => $sub_cost_center_id,
        //                     'chart_of_account_id' => $tax_acc_id ,
        //                     'debit' => 0,
        //                     'credit' => $tax_amount,
        //                     'narration' => 'Supplier payment tax :: Invoice No. '.$bill_no,
        //                     'type' =>  'Bill Vat & Tax',
        //                     'source' => null,
        //                 ]);
        //             }

        //             $debitSum = number_format(collect($vat_tax_item)->sum('debit'), 2, '.', '');
        //             $creditSum = number_format(collect($vat_tax_item)->sum('credit'), 2, '.', '');

        //             if ($debitSum != $creditSum) {
        //                 $data['status'] = 'error';
        //                 $data['message'] = 'Vat & Tax Journal debit and credit balance mismatch';
        //                 return $data;
        //             }
        //             $vat_tax_journal = $this->financeService->saveLedgerEntries(5, date('Y-m-d H:i:s'), 1, '', 'Bill Vat & Tax', $vat_tax_item,  $exchange_rate_id , 0, 0, 0, 0, $json_data);//LS = Loan Settlement
        //             if($vat_tax_journal['success'] == true)
        //             {
        //                 $data['vat_tax_entry'] = $vat_tax_journal['entry'];
        //             }else{
        //                 DB::rollBack();
        //                 $data['status'] = 'error';
        //                 $data['message'] = 'Failed to create vat & tax journal';
        //                 return $data;
        //             }

        //         }

        //         foreach ($request->bills as $key => $bill) {
        //             $billData =  BillReceive::findOrFail($bill['id']);
        //             if($billData)
        //             {
        //                 $billData->total_paid =  ($billData->total_paid ?? 0) + $request->total_paid_amount;
        //                 $billData->vat_amount =  $bill['vat_amount'];
        //                 $billData->tax_pct =  $bill['tax_pct'];
        //                 $billData->tax_amount =  $bill['tax_amount'];
        //                 $billData->payment_method =  $request->payment_method;
        //                 $billData->status =  16;
        //                 $billData->payment_status = $billData->total_paid > 0 ?  ($billData->total_paid == $billData->amount ? 2 : 1) : 0;
        //                 $billData->bill_settled_by =  auth()->user()->id;
        //                 $billData->bill_settled_dt =  date('Y-m-d H:i:s');
        //                 $billData->cheque_amount =  $request->total_bank_amount;
        //                 $billData->update();
        //             }
        //         }

        //         $approval_updated = MrCommonApproval::whereIn('id',$request->approvalIds)->update([
        //             'status' => 1,
        //             'comment' => $request->remarks,
        //             'causer_id' =>  auth()->user()->id,
        //             'updated_by' => auth()->user()->id
        //         ]);

        //         if($approval_updated)
        //         {
        //             BillAdjustment::create([
        //                 'code' => date('ymdHis').rand(11,99),
        //                 'total_bill_amount' => $request->total_bill_amount,
        //                 'sub_total_amount' => $request->total_paid_amount,
        //                 'total_vat_amount' => $request->total_vat_amount,
        //                 'total_tax_amount' => $request->total_tax_amount,
        //                 'type' => 2,
        //                 'remarks' => $request->remarks,
        //                 'bills' => json_encode($request->bills),
        //                 'created_by' => auth()->user()->id,
        //                 'bill_screen' => 2
        //             ]);
        //             $data['message'] = 'All bill settled successfully';
        //         }else{
        //             DB::rollBack();
        //             $data['status'] = 'error';
        //             $data['message'] = 'Failed to update status';
        //             return $data;
        //         }
        //     }else{
        //         DB::rollBack();
        //         $data['status'] = 'error';
        //         $data['message'] = 'Failed to create payment journal';
        //         return $data;
        //     }
        // }
    }
}
