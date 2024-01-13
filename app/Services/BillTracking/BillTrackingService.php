<?php
namespace App\Services\BillTracking;

use DB;
use App\Models\PmsModels\IOUPO;
use App\Models\Inventory\MrSupplier;
use App\Models\Transport\TrSupplier;
use App\Models\PmsModels\IOUAdjustment;
use App\Models\PmsModels\Accounts\Entry;
use App\Models\PmsModels\EmployeeLedger;
use App\Services\Finance\FinanceService;
use App\Models\BillTracking\Setup\BillType;
use App\Models\Commercial\InsuranceCompany;
use App\Models\Commercial\Setup\ExportForwarder;
use App\Models\Commercial\Setup\ShippingCompany;
use App\Models\PmsModels\Suppliers;
use App\Models\Transport\TrVehicle;

class BillTrackingService
{
    protected $financeService;
    protected const PAYMENT_TYPE = [1 => 'cash',2=>'bank-transfer',3=>'others-gl'];
    public function __construct(FinanceService $financeService)
    {
        $this->financeService = $financeService;
        ini_set('zlib.output_compression', 1);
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
        ->where([['b.insurance_company_id',$insurance_company_id]]);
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

    public function journal($billReceive)
    {
        $data['status'] = false;
        DB::beginTransaction();
        try {
            $default_coa = accountDefaultSettings();
            $cost_center = $this->financeService->cost_center_by_unit_dept($billReceive->unit_id,$billReceive->department_id);
            $rate = getExchangeRates(1, date('Y-m-d H:i:s'), date('Y-m-d H:i:s'));
            $exchangeRateId = isset($rate['rate']->id) ? $rate['rate']->id : false;
            $iouData = '';
            $total_aj_amount = 0;
            if($billReceive->iou_id)
            {
                $iou_data = IOUAdjustment::with('debit_coa','employee')->findOrFail($billReceive->iou_id);
                $iou_po = IOUPO::where('iou_id',$billReceive->iou_id)->get();
                $aj_log = [];
                $aj_log[] = collect(json_decode($iou_data->aj_log))->filter()->values();

                if(!$iou_po->isEmpty())
                {
                    $bill_amount = $billReceive->amount;
                    foreach  ($iou_po as $key => $value) {
                        if($bill_amount > 0)
                        {
                            $po = IOUPO::find($value->id);
                            if($po)
                            {
                                $aj_old_amount = $po->aj_amount;
                                $aj_amount = $po->amount == $bill_amount ? $po->amount : ($po->amount > $bill_amount ? $bill_amount : $po->amount);
                                $bill_amount -= $aj_amount;
                                $total_aj_amount += $aj_amount ?? 0;
                                $po->aj_amount += $aj_amount ?? 0;
                                $po->aj_status = $po->aj_amount == $po->amount ? 2 : 1;
                                $po->save();
                                array_push($aj_log,(Object)["id"=>$po->id,"po_id"=>$po->po_id,"aj_old_amount"=>$aj_old_amount,"aj_amount"=>$po->aj_amount]);
                            }
                        }
                    }
                }

                $iou_data->total_rcvd_amount += $total_aj_amount;
                $iou_data->aj_status = $iou_data->total_rcvd_amount == $iou_data->total_amount ? 2 : 1;//1=Partial,2=Full
                $iou_data->aj_log = json_encode($aj_log);
                $iou_data->save();
                $iouData = $iou_data;
            }
// dd($billReceive->amount,$total_aj_amount,$billReceive->employee_return_amount);
            if($billReceive->bill_receive_type == 1)
            {
                $supplier = $this->supplier_info($billReceive);
                $debit_acc_id = $supplier['credit_account_id'];
                $credit_acc_id = $iouData ? $iouData->dr_coa_id : $billReceive->coa_id;

                if($debit_acc_id && $credit_acc_id)
                {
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
                    if($iouData)
                    {
                        $json_details[] =   ['key'=> 'IOU NO.','value'=> $iouData->iou_code];
                        $json_details[] =  ['key'=> 'EMPLOYEE','value'=> $iouData->employee->name.' ['.$iouData->employee->associate_id.']'];
                    }
                    $json_details[] =  ['key'=> 'AMOUNT','value'=> $billReceive->amount];
                    $json_details[] =  ['key'=> 'DATE','value'=> date('d-M-y')];
                    $json_data = (object)[
                        'source_point' => strtoupper($billReceive->bill->bill_type).' BILL',
                        'show_json_data' => 1,
                        'details' => $json_details,
                        'subject_id' => $billReceive->id,
                        'subject_type' => 'bill_settlement',
                    ];

                    $item_data = [];

                    array_push($item_data, [
                        'cost_centre_id' => $cost_center ? $cost_center->id : null,
                        'chart_of_account_id' => $debit_acc_id,
                        'debit' => $billReceive->amount,
                        'credit' => 0,
                        'narration' => $supplier['supplier_name']." ".$billReceive->bill->bill_type." bill settlement :: [Bill NO:: ".$billReceive->invoice_no."]",
                        'type' => 'bill_settlement',
                        'source' => $billReceive->id
                    ]);

                    array_push($item_data, [
                        'cost_centre_id' => $cost_center ? $cost_center->id : null,
                        'chart_of_account_id' =>  $credit_acc_id,
                        'debit' => 0,
                        'credit' => $billReceive->amount,
                        'narration' => $iouData ? "IOU $iouData->iou_code Adjustment for ".$billReceive->bill->bill_type." bill Settlement ::  [Bill NO:: ".$billReceive->invoice_no."] Employee  ". $iouData->employee->name.' ['.$iouData->employee->associate_id.']'  : $billReceive->bill->bill_type." bill Settlement :: ".$billReceive->acc_head->name." [Bill NO:: ".$billReceive->invoice_no."]",
                        'type' => 'bill_settlement',
                        'source' => $billReceive->id,
                    ]);

                    $journal = $this->financeService->saveLedgerEntries(5, date('Y-m-d H:i:s'), 1, '', 'Bill Settlement', $item_data,  $exchangeRateId , 0, 0, 0, ($cost_center ? $cost_center->company_id : 0), $json_data);//LS = Loan Settlement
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
                                        'debit' => $value->amount,
                                        'credit' => 0,
                                        'payment_type' => self::PAYMENT_TYPE[$billReceive->payment_method],
                                        'payment_details' => $billReceive->bill->bill_type.' Bill Settlement',
                                        'notes' => $value->description,
                                        'bank_account_id' => 0,
                                        'supplier_payment_id' => 0,
                                        'exchange_rate_id' =>  $exchangeRateId,
                                        'supplier_type'=> $supplier['supplier_type']
                                    ];
                                    $supplier_ledger_data =  $this->financeService->saveSupplierLedger($supplier_ledger,$supplier['supplier_type']);
                                }
                            }
                        }else{
                            $supplier_ledger = (object)[
                                'supplier_id' => $billReceive->supplier_id,
                                'date' => date('Y-m-d'),
                                'debit' => $billReceive->amount,
                                'credit' => 0,
                                'payment_type' => self::PAYMENT_TYPE[$billReceive->payment_method],
                                'payment_details' => $billReceive->bill->bill_type.' Bill Settlement',
                                'notes' => $billReceive->bill->bill_type." Bill Settlement :: [Bill NO:: ".$billReceive->invoice_no."]",
                                'bank_account_id' => 0,
                                'supplier_payment_id' => 0,
                                'exchange_rate_id' =>  $exchangeRateId,
                                'supplier_type'=> $supplier['supplier_type']
                            ];
                            $supplier_ledger_data =  $this->financeService->saveSupplierLedger($supplier_ledger,$supplier['supplier_type']);
                        }

                    }

                    if($iouData)
                    {
                        EmployeeLedger::create([
                            'employee_id' => $iouData->employee_id,
                            'date' => date('Y-m-d'),
                            'debit' => 0,
                            'credit' => $billReceive->amount,
                            'payment_type' => 'cash',
                            'payment_details' => 'IOU Adjustment',
                            'notes' => "IOU $iouData->iou_code Adjustment for ".$billReceive->bill->bill_type." bill Settlement ::  [Bill NO:: ".$billReceive->invoice_no."]",
                            'bank_account_id' => 0,
                            'exchange_rate_id' => $exchangeRateId,
                            'subject_type' => 'App\Models\PmsModels\IOU',
                            'subject_id'   => $iouData->id
                        ]);
                    }

                    if($journal['success'] == true)
                    {
                        $data['status'] = true;
                    }else{
                        $data['message'] = 'Failed!';
                    }
                }else{
                    $data['message'] = 'Failed! No Ledger Account Found';
                }

            }elseif ($billReceive->bill_receive_type == 13) {

                $supplier = $this->supplier_info($billReceive);
                $debit_acc_id = $supplier['credit_account_id'];
                $credit_acc_id = $iouData ? $iouData->dr_coa_id : $billReceive->coa_id;
                $btb_insurance = DB::table('mbmcomm.btb_child_insurance as bci')
                ->join('mbmcomm.btb_master as b','bci.btb_master_id','b.id')
                ->join('mbmcomm.setup_insurance_company_name as ic','b.insurance_company_id','ic.id')
                ->selectRaw("bci.id,bci.mc_prefix_code,bci.insurance_charge,bci.marine_cover_date,
                bci.btb_master_id,b.lc_number,b.insurance_company_id,ic.company_name")
                ->where('bci.bill_rcv_id',$billReceive->id)
                ->first();
                // $total_mc = collect($btb_insurances)->count();
                $counter = 0;
                if($btb_insurance)
                {
                    $json_details = [];
                    $json_details[] =  ['key'=> 'Bill No.','value'=> $billReceive->invoice_no];
                    $json_details[] =  ['key'=> 'ILC NO.','value'=> $btb_insurance->lc_number];
                    $json_details[] =  ['key'=> 'INSURANCE COMPANY','value'=> $btb_insurance->company_name];
                    $json_details[] =  ['key'=> 'MC NO','value'=> $btb_insurance->mc_prefix_code];
                    $json_details[] =  ['key'=> 'MC DATE','value'=> date('d-M-y',strtotime($btb_insurance->marine_cover_date))];
                    if($iouData)
                    {
                        $json_details[] =   ['key'=> 'IOU NO.','value'=> $iouData->iou_code];
                        $json_details[] =  ['key'=> 'EMPLOYEE','value'=> $iouData->employee->name.' ['.$iouData->employee->associate_id.']'];
                    }
                    $json_details[] =  ['key'=> 'AMOUNT','value'=> $billReceive->amount];
                    $json_details[] =  ['key'=> 'DATE','value'=> date('d-M-y')];
                    $json_data = (object)[
                        'source_point' => strtoupper($billReceive->bill->bill_type).' BILL',
                        'show_json_data' => 1,
                        'details' => $json_details,
                        'subject_id' => $billReceive->id,
                        'subject_type' => 'bill_settlement',
                    ];

                    $item_data = [];


                    array_push($item_data, [
                        'cost_centre_id' => $cost_center ? $cost_center->id : null,
                        'chart_of_account_id' => $debit_acc_id,
                        'debit' => $billReceive->amount,
                        'credit' => 0,
                        'narration' => $supplier['supplier_name']." ".$billReceive->bill->bill_type." bill settlement :: [Bill NO:: ".$billReceive->invoice_no."]",
                        'type' => 'bill_settlement',
                        'source' => $billReceive->id
                    ]);

                    array_push($item_data, [
                        'cost_centre_id' => $cost_center ? $cost_center->id : null,
                        'chart_of_account_id' => $iouData ? $iouData->dr_coa_id : $billReceive->coa_id,
                        'debit' => 0,
                        'credit' => $billReceive->amount,
                        'narration' => $iouData ? "IOU $iouData->iou_code Adjustment for ".$billReceive->bill->bill_type." bill Settlement ::  [Bill NO:: ".$billReceive->invoice_no."] Employee  ". $iouData->employee->name.' ['.$iouData->employee->associate_id.']' :
                            $billReceive->bill->bill_type." bill Settlement :: ".$billReceive->acc_head->name." [Bill NO:: ".$billReceive->invoice_no."]",
                        'type' => 'bill_settlement',
                        'source' =>$billReceive->id,
                    ]);

                    $journal = $this->financeService->saveLedgerEntries(5, date('Y-m-d H:i:s'), 1, '', 'Bill Settlement', $item_data,  $exchangeRateId , 0, 0, 0, ($cost_center ? $cost_center->company_id : 0), $json_data);//LS = Loan Settlement
                    if($billReceive->supplier_id)
                    {
                        $supplier_ledger = (object)[
                            'supplier_id' => $billReceive->supplier_id,
                            'date' => date('Y-m-d'),
                            'debit' => $billReceive->amount,
                            'credit' => 0,
                            'payment_type' => self::PAYMENT_TYPE[$billReceive->payment_method],
                            'payment_details' => $billReceive->bill->bill_type.' Bill Settlement',
                            'notes' => $billReceive->bill->bill_type." Bill Settlement :: [Bill NO:: ".$billReceive->invoice_no."]",
                            'bank_account_id' => 0,
                            'supplier_payment_id' => 0,
                            'exchange_rate_id' =>  $exchangeRateId,
                            'supplier_type'=> $supplier['supplier_type']
                        ];
                        $supplier_ledger_data =  $this->financeService->saveSupplierLedger($supplier_ledger,$supplier['supplier_type']);
                    }

                    if($iouData)
                    {
                        EmployeeLedger::create([
                            'employee_id' => $iouData->employee_id,
                            'date' => date('Y-m-d'),
                            'debit' => 0,
                            'credit' => $billReceive->amount,
                            'payment_type' => 'cash',
                            'payment_details' => 'IOU Adjustment',
                            'notes' => "IOU $iouData->iou_code Adjustment for ".$billReceive->bill->bill_type." bill Settlement ::  [Bill NO:: ".$billReceive->invoice_no."]",
                            'bank_account_id' => 0,
                            'exchange_rate_id' => $exchangeRateId,
                            'subject_type' => 'App\Models\PmsModels\IOU',
                            'subject_id'   => $iouData->id
                        ]);
                    }
                    if($journal['success'] == true)
                    {
                        $data['status'] = true;
                    }else{
                        DB::rollback();
                    }
                }else{
                    $data['message'] = 'No Insurance Data Found!';
                }
            }elseif ($billReceive->bill_receive_type == 22) {

                $import_bill_master = $billReceive->subject;
                $import_bill_child  = DB::table('mbmcomm.cf_import_bill_child')
                ->selectRaw("id,bill_master_id,imp_bill_type_id,amount")
                ->where('bill_master_id',$billReceive->subject_id)
                ->get();

                $bill_types = collect(DB::table('mbmcomm.import_bill_category_types as ibct')
                ->join('pms.chart_of_accounts as coa','ibct.coa_id','coa.id')
                ->join('pms.chart_of_accounts as pcoa','ibct.payable_coa_id','pcoa.id')
                ->select('ibct.id','ibct.type_name as name','ibct.coa_id','ibct.payable_coa_id',DB::raw("null as amount"),DB::raw("CONCAT(CONCAT(pcoa.name,' [',pcoa.code),']') as payable_name"))
                ->where('ibct.provision_status',1)
                ->get())->map(function($q) use ($import_bill_master,$import_bill_child){
                    if($q->id == 63)
                    {
                        $q->amount = $import_bill_master->total_micellaneous_cost;
                    }else{
                        $import_bill = collect($import_bill_child)->where('imp_bill_type_id',$q->id);
                        $q->amount = $import_bill->count() > 0 ? $import_bill->first()->amount : 0;
                    }
                    if($q->amount > 0)
                    {
                        return $q;
                    }
                    return null;
                })->filter()->values();

                $import_provision_journal = collect(DB::table('pms.entry_items as ei')
                ->join('pms.entries as e','ei.entry_id','e.id')
                ->select('ei.chart_of_account_id','amount','debit_credit')
                ->where('e.subject_id',$import_bill_master->import_master->id)
                ->whereIn('ei.chart_of_account_id',collect($bill_types)->pluck('coa_id')->all())
                ->get())->groupBy('chart_of_account_id')->map(function($q){
                    return collect($q)->where('debit_credit','D')->sum('amount') - collect($q)->where('debit_credit','C')->sum('amount');
                })->all();

                foreach ($bill_types as $type) {
                    if($type->amount > 0 && (isset($type->coa_id) && !empty($type->payable_coa_id)))
                    {
                        $provision_cost = isset($import_provision_journal[$type->coa_id]) ? $import_provision_journal[$type->coa_id] : 0;
                        $misc_cost_diff = $provision_cost - $type->amount;
                        $total_amount = number_format($type->amount,2,'.','');
                        $json_data = (object)[
                            'source_point' => "C&F Import Charge (".$type->name.") Settlement",
                            'show_json_data' => 1,
                            'details' => [
                                ['key'=> 'SOURCE','value'=> $type->name],
                                ['key'=> 'LC NO.','value'=> $import_bill_master->import_master->btb_master->lc_number],
                                ['key'=> 'B/L NO.','value'=> $import_bill_master->import_master->transp_doc_no1],
                                ['key'=> 'AMOUNT','value'=> $total_amount],
                            ],
                            'subject_id' => $billReceive->id,
                            'subject_type' => 'pcs_'.str_replace(' ','_',str_replace('&','n',strtolower($type->name))),
                        ];

                        $item_data = [];
                        array_push($item_data, [
                            'cost_centre_id' => $cost_center ? $cost_center->id : null,
                            'chart_of_account_id' => $default_coa['pro_lc_cha_acc_id'],
                            'debit' => $provision_cost,
                            'credit' => 0,
                            'narration' => "Provision Charge Settlement :: [B/L NO.: ".$import_bill_master->import_master->transp_doc_no1."] ".$type->name,
                            'type' => 'pcs',
                            'source' => $import_bill_master->import_master->id,
                        ]);
                        array_push($item_data, [
                            'cost_centre_id' => $cost_center ? $cost_center->id : null,
                            'chart_of_account_id' => $type->payable_coa_id,
                            'debit' => 0,
                            'credit' => $total_amount,
                            'narration' => "Provision Charge Settlement :: [B/L NO.: ".$import_bill_master->import_master->transp_doc_no1."] ".$type->payable_name,
                            'type' => 'pcs',
                            'source' => $import_bill_master->import_master->id
                        ]);
                        if($misc_cost_diff < 0)
                        {
                            array_push($item_data, [
                                'cost_centre_id' => 2,
                                'chart_of_account_id' => $default_coa['expense_acc_id'],
                                'debit' => number_format(str_replace('-','',$misc_cost_diff),2,'.',''),
                                'credit' => 0,
                                'narration' => "COGS Manual Charge :: [B/L NO.: ".$import_bill_master->import_master->transp_doc_no1."] ".$type->name,
                                'type' => 'pcs',
                                'source' => $import_bill_master->import_master->id,
                            ]);
                        }elseif ($misc_cost_diff > 0) {
                            array_push($item_data, [
                                'cost_centre_id' => 2,
                                'chart_of_account_id' => $default_coa['expense_acc_id'],
                                'debit' => 0,
                                'credit' => number_format($misc_cost_diff,2,'.',''),
                                'narration' => "COGS Manual Charge :: [B/L NO.: ".$import_bill_master->import_master->transp_doc_no1."] ".$type->name,
                                'type' => 'pcs',
                                'source' => $import_bill_master->import_master->id,
                            ]);
                        }

                        $this->financeService->saveLedgerEntries(5, date('Y-m-d H:i:s',strtotime($billReceive->bill_of_date)), 1, '', 'PCS', $item_data, $exchangeRateId, 0, 0, 0, ($cost_center ? $cost_center->company_id : 0), $json_data);

                        // EmployeeLedger::create([
                        //     'employee_id' => $user->id,
                        //     'date' => date('Y-m-d'),
                        //     'debit' => 0,
                        //     'credit' => $total_amount,
                        //     'payment_type' => 'cash',
                        //     'payment_details' => 'Provision Charge Payable',
                        //     'notes' => "Provision Charge Payable :: [B/L NO.:$input->bill_no] ".$provision_types[$type->type_id][1]." @ $user->name ($user->associate_id)",
                        //     'bank_account_id' => 0,
                        //     'exchange_rate_id' => $exchange_rate->id,
                        //     'subject_type' => 'App\Models\Commercial\ImportMaster',
                        //     'subject_id'   => $input->import_master_id
                        // ]);
                    }
                }
            }else{
                $supplier = $this->supplier_info($billReceive);
                $debit_acc_id = $supplier['credit_account_id'];
                $credit_acc_id = $iouData ? $iouData->dr_coa_id : $billReceive->coa_id;

                if($debit_acc_id && $credit_acc_id)
                {
                    $comm_invoice = !$billReceive->com_invoice->isEmpty() ? implode(', ',collect($billReceive->com_invoice)->pluck('invoice_no')->all()) : '';
                    $invoice = !$billReceive->invoice->isEmpty() ? implode(', ',collect($billReceive->invoice)->pluck('invoice')->all()) : '';
                    $trucks = !$billReceive->truck_no->isEmpty() ? implode(', ',collect($billReceive->truck_no)->pluck('truck_no')->all()) : '';

                    $json_details = [];
                    $json_details[] =  ['key'=> 'Bill No.','value'=> $billReceive->invoice_no];
                    if($comm_invoice)
                    {
                        $json_details[] =  ['key'=> 'Invoice No.','value'=> $comm_invoice];
                    }
                    if($invoice)
                    {
                        $json_details[] =  ['key'=> 'Invoice No.','value'=> $invoice];
                    }
                    if($trucks)
                    {
                        $json_details[] =  ['key'=> 'Truck No.','value'=> $trucks];
                    }
                    if($supplier['supplier_name'])
                    {
                        $json_details[] =  ['key'=> $supplier['supplier_category'],'value'=> $supplier['supplier_name']];
                    }
                    if($iouData)
                    {
                        $json_details[] =   ['key'=> 'IOU NO.','value'=> $iouData->iou_code];
                        $json_details[] =  ['key'=> 'EMPLOYEE','value'=> $iouData->employee->name.' ['.$iouData->employee->associate_id.']'];
                    }
                    $json_details[] =  ['key'=> 'AMOUNT','value'=> $billReceive->amount];
                    $json_details[] =  ['key'=> 'DATE','value'=> date('d-M-y')];
                    $json_data = (object)[
                        'source_point' => strtoupper($billReceive->bill->bill_type).' BILL',
                        'show_json_data' => 1,
                        'details' => $json_details,
                        'subject_id' => $billReceive->id,
                        'subject_type' => 'bill_settlement',
                    ];

                    $item_data = [];

                    array_push($item_data, [
                        'cost_centre_id' => $cost_center ? $cost_center->id : null,
                        'chart_of_account_id' => $debit_acc_id,
                        'debit' => $billReceive->amount,
                        'credit' => 0,
                        'narration' => $supplier['supplier_name']." ".$billReceive->bill->bill_type." bill settlement :: [Bill NO:: ".$billReceive->invoice_no."]",
                        'type' => 'bill_settlement',
                        'source' => $billReceive->id
                    ]);


                    if($billReceive->employee_return_amount > 0)
                    {
                        array_push($item_data, [
                            'cost_centre_id' => $cost_center ? $cost_center->id : null,
                            'chart_of_account_id' => $credit_acc_id,
                            'debit' => 0,
                            'credit' => $total_aj_amount,
                            'narration' => "IOU $iouData->iou_code Adjustment for ".$billReceive->bill->bill_type." bill Settlement ::  [Bill NO:: ".$billReceive->invoice_no."] Employee  ". $iouData->employee->name.' ['.$iouData->employee->associate_id.']',
                            'type' => 'bill_cash_return',
                            'source' => $billReceive->id
                        ]);

                        array_push($item_data, [
                            'cost_centre_id' => $cost_center ? $cost_center->id : null,
                            'chart_of_account_id' =>  $billReceive->coa_id,
                            'debit' => 0,
                            'credit' => $billReceive->employee_return_amount,
                            'narration' => $billReceive->acc_head->name." payment to Employee  ". $iouData->employee->name." [".$iouData->employee->associate_id."] :: [Bill NO:: ".$billReceive->invoice_no."]",
                            'type' => 'bill_cash_return',
                            'source' => $billReceive->id,
                        ]);
                    }else{
                        array_push($item_data, [
                            'cost_centre_id' => $cost_center ? $cost_center->id : null,
                            'chart_of_account_id' =>  $credit_acc_id,
                            'debit' => 0,
                            'credit' => $billReceive->amount,
                            'narration' => $iouData ? "IOU $iouData->iou_code Adjustment for ".$billReceive->bill->bill_type." bill Settlement ::  [Bill NO:: ".$billReceive->invoice_no."] Employee  ". $iouData->employee->name.' ['.$iouData->employee->associate_id.']'  : $billReceive->bill->bill_type." bill Settlement :: ".$billReceive->acc_head->name." [Bill NO:: ".$billReceive->invoice_no."]",
                            'type' => 'bill_settlement',
                            'source' => $billReceive->id,
                        ]);
                    }

                    $journal = $this->financeService->saveLedgerEntries(5, date('Y-m-d H:i:s'), 1, '', 'Bill Settlement', $item_data,  $exchangeRateId , 0, 0, 0, ($cost_center ? $cost_center->company_id : 0), $json_data);//LS = Loan Settlement
                    if($billReceive->supplier_id)
                    {
                        $supplier_ledger = (object)[
                            'supplier_id' => $billReceive->supplier_id,
                            'date' => date('Y-m-d'),
                            'debit' => $billReceive->amount,
                            'credit' => 0,
                            'payment_type' => self::PAYMENT_TYPE[$billReceive->payment_method],
                            'payment_details' => $billReceive->bill->bill_type.' Bill Settlement',
                            'notes' => $billReceive->bill->bill_type." Bill Settlement :: [Bill NO:: ".$billReceive->invoice_no."]",
                            'bank_account_id' => 0,
                            'supplier_payment_id' => 0,
                            'exchange_rate_id' =>  $exchangeRateId,
                            'supplier_type'=> $supplier['supplier_type']
                        ];
                        $supplier_ledger_data =  $this->financeService->saveSupplierLedger($supplier_ledger,$supplier['supplier_type']);
                    }
                    if($iouData)
                    {
                        EmployeeLedger::create([
                            'employee_id' => $iouData->employee_id,
                            'date' => date('Y-m-d'),
                            'debit' => 0,
                            'credit' => $total_aj_amount,
                            'payment_type' => 'cash',
                            'payment_details' => 'IOU Adjustment',
                            'notes' => "IOU $iouData->iou_code Adjustment for ".$billReceive->bill->bill_type." bill Settlement ::  [Bill NO:: ".$billReceive->invoice_no."]",
                            'bank_account_id' => 0,
                            'exchange_rate_id' => $exchangeRateId,
                            'subject_type' => 'App\Models\PmsModels\IOU',
                            'subject_id'   => $iouData->id
                        ]);
                    }
                    if($billReceive->employee_return_amount > 0)
                    {
                        EmployeeLedger::create([
                            'employee_id' => $iouData->employee_id,
                            'date' => date('Y-m-d'),
                            'debit' => $billReceive->employee_return_amount,
                            'credit' => 0,
                            'payment_type' => 'cash',
                            'payment_details' => 'Bill Payment',
                            'notes' => $billReceive->acc_head->name." payment :: [Bill NO:: ".$billReceive->invoice_no."]",
                            'bank_account_id' => 0,
                            'exchange_rate_id' => $exchangeRateId,
                            'subject_type' => 'App\Models\BillTracking\BillReceive',
                            'subject_id'   => $billReceive->id
                        ]);
                    }

                    if($journal['success'] == true)
                    {
                        $data['status'] = true;
                    }else{
                        $data['message'] = 'Failed!';
                    }
                }else{
                    $data['message'] = 'Failed! No Ledger Account Found';
                }
            }

            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            $data['message'] = $th->getMessage();
        }
        return $data;
    }

    public function grir_journal($billReceive)
    {
        $data['status'] = false;
        DB::beginTransaction();
        try {
            $default_coa = accountDefaultSettings();
            $cost_center = $this->financeService->cost_center_by_unit_dept($billReceive->unit_id,$billReceive->department_id);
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
                $json_details[] =  ['key'=> 'DATE','value'=> date('d-M-y',strtotime($billReceive->bill_of_date))];
                $json_data = (object)[
                    'source_point' => strtoupper($billReceive->bill->bill_type).' BILL',
                    'show_json_data' => 1,
                    'details' => $json_details,
                    'subject_id' => $billReceive->id,
                    'subject_type' => 'Bill Provision',
                ];

                $item_data = [];

                array_push($item_data, [
                    'cost_centre_id' => $cost_center ? $cost_center->id : null,
                    'chart_of_account_id' => $debit_acc_id,
                    'debit' => $billReceive->amount,
                    'credit' => 0,
                    'narration' => $billReceive->bill->bill_type." bill provision :: [Bill No. $billReceive->invoice_no]",
                    'type' => 'Bill Provision',
                    'source' => $billReceive->id
                ]);

                array_push($item_data, [
                    'cost_centre_id' => $cost_center ? $cost_center->id : null,
                    'chart_of_account_id' =>  $credit_acc_id,
                    'debit' => 0,
                    'credit' => $billReceive->amount,
                    'narration' => "GRIR :: [Bill No. $billReceive->invoice_no]",
                    'type' => 'Bill Provision',
                    'source' => $billReceive->id,
                ]);

                $journal = $this->financeService->saveLedgerEntries(5, date('Y-m-d H:i:s',strtotime($billReceive->bill_of_date)), 1, '', 'Bill Provision', $item_data,  $exchangeRateId , 0, 0, 0, ($cost_center ? $cost_center->company_id : 0), $json_data);

                if($journal['success'] == true)
                {
                    $data['status'] = true;
                }else{
                    $data['message'] = 'Failed!';
                }
            }else{
                $data['message'] = 'Failed! No Ledger Account Found';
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
        $data['status'] = false;
        DB::beginTransaction();
        try {
            $default_coa = accountDefaultSettings();
            $cost_center = $this->financeService->cost_center_by_unit_dept($billReceive->unit_id,$billReceive->department_id);
            $rate = getExchangeRates(1, date('Y-m-d H:i:s'), date('Y-m-d H:i:s'));
            $exchangeRateId = isset($rate['rate']->id) ? $rate['rate']->id : false;
            $supplier = $this->supplier_info($billReceive);
            $debit_acc_id = $credit_acc_id = '';
            if(in_array($billReceive->bill_receive_type,[13]))
            {
                $debit_acc_id = $default_coa['pro_lc_cha_acc_id'];
                $credit_acc_id = $supplier['credit_account_id'];
            }else{
                if($billReceive->bill->grir_status == 1)
                {
                    $debit_acc_id = $default_coa['grir_account'];
                    $credit_acc_id = $supplier['credit_account_id'];
                }else{
                    $debit_acc_id = $supplier['debit_account_id'];
                    $credit_acc_id = $supplier['credit_account_id'];
                }
            }

            if($debit_acc_id && $credit_acc_id)
            {
                $comm_invoice = !$billReceive->com_invoice->isEmpty() ? implode(', ',collect($billReceive->com_invoice)->pluck('invoice_no')->all()) : '';
                $invoice = !$billReceive->invoice->isEmpty() ? implode(', ',collect($billReceive->invoice)->pluck('invoice')->all()) : '';
                $trucks = !$billReceive->truck_no->isEmpty() ? implode(', ',collect($billReceive->truck_no)->pluck('truck_no')->all()) : '';

                $json_details = [];
                $json_details[] =  ['key'=> 'Bill No.','value'=> $billReceive->invoice_no];
                if($billReceive->bill_receive_type == 13)
                {
                    $btb_insurance = DB::table('mbmcomm.btb_child_insurance as bci')
                    ->join('mbmcomm.btb_master as b','bci.btb_master_id','b.id')
                    ->join('mbmcomm.setup_insurance_company_name as ic','b.insurance_company_id','ic.id')
                    ->selectRaw("bci.id,bci.mc_prefix_code,bci.insurance_charge,bci.marine_cover_date,
                    bci.btb_master_id,b.lc_number,b.insurance_company_id,ic.company_name")
                    ->where('bci.bill_rcv_id',$billReceive->id)
                    ->first();
                    $json_details[] =  ['key'=> 'ILC NO.','value'=> $btb_insurance->lc_number];
                    $json_details[] =  ['key'=> 'INSURANCE COMPANY','value'=> $btb_insurance->company_name];
                    $json_details[] =  ['key'=> 'MC NO','value'=> $btb_insurance->mc_prefix_code];
                    $json_details[] =  ['key'=> 'MC DATE','value'=> date('d-M-y',strtotime($btb_insurance->marine_cover_date))];
                }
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
                // $json_details[] =  ['key'=> 'DATE','value'=> date('d-M-y',strtotime($billReceive->bill_of_date))];
                $json_details[] =  ['key'=> 'DATE','value'=> date('d-M-y',strtotime($billReceive->bill_of_date))];
                $json_data = (object)[
                    'source_point' => strtoupper($billReceive->bill->bill_type).' BILL',
                    'show_json_data' => 1,
                    'details' => $json_details,
                    'subject_id' => $billReceive->id,
                    'subject_type' => 'Bill Payable',
                ];

                $item_data = [];

                array_push($item_data, [
                    'cost_centre_id' => $cost_center ? $cost_center->id : null,
                    'chart_of_account_id' => $debit_acc_id,
                    'debit' => $billReceive->amount,
                    'credit' => 0,
                    'narration' => $billReceive->bill->bill_type." bill payable:: [Bill No. $billReceive->code]",
                    'type' => 'Bill Payable',
                    'source' => $billReceive->id
                ]);

                array_push($item_data, [
                    'cost_centre_id' => $cost_center ? $cost_center->id : null,
                    'chart_of_account_id' => $credit_acc_id ,
                    'debit' => 0,
                    'credit' => $billReceive->amount,
                    'narration' => $supplier['supplier_name']." ".$billReceive->bill->bill_type." bill payable :: [Bill No. $billReceive->code]",
                    'type' => 'Bill Payable',
                    'source' => $billReceive->id,
                ]);

                $journal = $this->financeService->saveLedgerEntries(5, date('Y-m-d H:i:s',strtotime($billReceive->bill_of_date)), 1, '', 'Bill Payable', $item_data,  $exchangeRateId , 0, 0, 0, ($cost_center ? $cost_center->company_id : 0), $json_data);
                if($billReceive->supplier_id)
                {
                    if($billReceive->bill_receive_type == 1 && $billReceive->tr_bill_type->ledger == 1)
                    {
                        if(!$billReceive->invoice->isEmpty())
                        {
                            foreach ($billReceive->invoice as $key => $value) {
                                $supplier_ledger = (object)[
                                    'supplier_id' => $billReceive->supplier_id,
                                    'date' => date('Y-m-d',strtotime($billReceive->bill_of_date)),
                                    'debit' => 0,
                                    'credit' => $value->amount,
                                    'payment_type' => 'bank-transfer',
                                    'payment_details' => $billReceive->bill->bill_type.' Bill Payable',
                                    'notes' => $value->description,
                                    'bank_account_id' => 0,
                                    'supplier_payment_id' => 0,
                                    'exchange_rate_id' =>  $exchangeRateId,
                                    'supplier_type'=> $supplier['supplier_type']
                                ];
                                $supplier_ledger_data =  $this->financeService->saveSupplierLedger($supplier_ledger,$supplier['supplier_type']);
                            }
                        }
                    }else{
                        $supplier_ledger = (object)[
                            'supplier_id' => $billReceive->supplier_id,
                            'date' => date('Y-m-d',strtotime($billReceive->bill_of_date)),
                            'debit' => 0,
                            'credit' => $billReceive->amount,
                            'payment_type' => 'bank-transfer',
                            'payment_details' => $billReceive->bill->bill_type.' Bill Payable',
                            'notes' => $billReceive->bill->bill_type." Bill Payable :: [Bill NO:: ".$billReceive->invoice_no."]",
                            'bank_account_id' => 0,
                            'supplier_payment_id' => 0,
                            'exchange_rate_id' =>  $exchangeRateId,
                            'supplier_type'=> $supplier['supplier_type']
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
                $data['message'] = 'Failed! No Ledger Account Found';
            }
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            $data['message'] = $th->getMessage();
        }
        return $data;
    }

    protected function supplier_info($billReceive)
    {
        $default_coa = accountDefaultSettings();
        $supplier_type = 'Supplier';
        $supplier_name = '';
        $billType = BillType::find($billReceive->bill_receive_type);
        $stype = '';//supplier type for finance supplier ledger
        $debit_account_id = $billType->coa_id;
        if($billReceive->supplier_id)
        {

            if($billType->supplier_type == 1)
            {
                $supplier = MrSupplier::findOrFail($billReceive->supplier_id);
                $supplier_name = $supplier->sup_name." ($supplier->sup_code)";
                $credit_account_id = $supplier->payable_account_id;
                $stype = 1;
            }elseif ($billType->supplier_type == 2) {
                if($billReceive->tr_bill_type->ledger_type == 1)
                {
                    $transport_supplier = TrVehicle::with('supplier')->findOrFail($billReceive->supplier_id);
                    $supplier_name = $transport_supplier->supplier->name.' ('.$transport_supplier->vehicle_no.')';
                    $stype = 7;
                    $supplier_type = 'Transport';
                }else{
                    $transport_supplier = TrSupplier::findOrFail($billReceive->supplier_id);
                    $supplier_name = $transport_supplier->name." ($transport_supplier->code)";
                    $stype = 3;
                }


                $credit_account_id = $transport_supplier->payable_account_id;

            }elseif ($billType->supplier_type == 3) {
                $forwarder = ShippingCompany::findOrFail($billReceive->supplier_id);
                $supplier_name = $forwarder->ship_company_name;
                $supplier_type = 'Forwarder';
                $credit_account_id = $forwarder->payable_account_id;
                $stype = 4;
            }elseif ($billType->supplier_type == 4) {
                $forwarder = ExportForwarder::findOrFail($billReceive->supplier_id);
                $supplier_name = $forwarder->name;
                $supplier_type = 'Forwarder';
                $credit_account_id = $forwarder->payable_account_id;
                $stype = 5;
            }elseif ($billType->supplier_type == 5) {
                $insurance_company = InsuranceCompany::findOrFail($billReceive->supplier_id);
                $supplier_name = $insurance_company->company_name;
                $supplier_type = 'Insurance Company';
                $debit_account_id = $billType->section_type == 1 ? $insurance_company->import_coa_id : $insurance_company->export_coa_id;
                $credit_account_id = $insurance_company->payable_account_id;
                $stype = 6;
            }elseif ($billType->supplier_type == 6) {
                $pms_supplier = Suppliers::findOrFail($billReceive->supplier_id);
                $supplier_name = $pms_supplier->name;
                $credit_account_id = $pms_supplier->payable_account_id;
                $stype = 2;
            }
        }else{
            $supplier_name = $billReceive->supplier_name;
            $credit_account_id = $default_coa['tpl_acc_id'];
        }
        return [
            'supplier_category'=>$supplier_type,
            'supplier_name'=>$supplier_name,
            'debit_account_id'=>$debit_account_id,
            'credit_account_id'=>$credit_account_id,
            'supplier_type'=>$stype,
        ];
    }
}
