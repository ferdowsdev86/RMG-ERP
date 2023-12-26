<?php
namespace App\Services\BillTracking;

use DB;
use App\Models\Inventory\MrSupplier;
use App\Models\Transport\TrSupplier;
use App\Models\PmsModels\Accounts\Entry;
use App\Services\Finance\FinanceService;
use App\Models\BillTracking\Setup\BillType;
use App\Models\Commercial\InsuranceCompany;
use App\Models\Commercial\Setup\ExportForwarder;
use App\Models\Commercial\Setup\ShippingCompany;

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
        ->leftJoin('currencies as c','b.lc_currency','c.id')
        ->selectRaw("bci.id,b.lc_number,bci.mc_prefix_code,DATE_FORMAT(bci.marine_cover_date,'%d-%b-%y') as mc_date,
        bc.amend_value,bci.insurance_charge,bci.receipt_no,c.currency_symbol as currency")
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
            if(in_array($billReceive->bill_receive_type,[1,12,13]))
            {
                $supplier = $this->supplier_info($billReceive);
                if($supplier['payable_account_id'] && $billReceive->coa_id)
                {
                    $comm_invoice = !$billReceive->invoice->isEmpty() ? implode(', ',collect($billReceive->com_invoice)->pluck('commercial_invoice')->all()) : '';
                    $invoice = !$billReceive->invoice->isEmpty() ? implode(', ',collect($billReceive->invoice)->pluck('invoice')->all()) : '';
                    $trucks = !$billReceive->truck_no->isEmpty() ? implode(', ',collect($billReceive->truck_no)->pluck('truck_no')->all()) : '';

                    $json_details = [];
                    $json_details[] =  ['key'=> 'Bill No.','value'=> $billReceive->code];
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
                        'chart_of_account_id' => $supplier['payable_account_id'],
                        'debit' => $billReceive->amount,
                        'credit' => 0,
                        'narration' => $supplier['supplier_name']." ".$billReceive->bill->bill_type." bill settlement :: ",
                        'type' => 'bill_settlement',
                        'source' => $billReceive->id
                    ]);

                    array_push($item_data, [
                        'cost_centre_id' => $cost_center ? $cost_center->id : null,
                        'chart_of_account_id' =>  $billReceive->coa_id,
                        'debit' => 0,
                        'credit' => $billReceive->amount,
                        'narration' => $billReceive->bill->bill_type." bill settlement Settlement :: ".$billReceive->acc_head->name." [INV NO:: ".$invoice."]",
                        'type' => 'bill_settlement',
                        'source' => $billReceive->id,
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
                            'notes' => $billReceive->bill->bill_type." Bill Settlement :: [INV NO:: ".$invoice."]",
                            'bank_account_id' => 0,
                            'supplier_payment_id' => 0,
                            'exchange_rate_id' =>  $exchangeRateId,
                            'supplier_type'=> $supplier['supplier_type']
                        ];
                        $supplier_ledger_data =  $this->financeService->saveSupplierLedger($supplier_ledger,$supplier['supplier_type']);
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
                // $btb_insurances = DB::table('mbmcomm.btb_child_insurance as bci')
                // ->join('mbmcomm.btb_master as b','bci.btb_master_id','b.id')
                // ->join('mbmcomm.setup_insurance_company_name as ic','b.insurance_company_id','ic.id')
                // ->selectRaw("bci.id,bci.mc_prefix_code,bci.insurance_charge,bci.marine_cover_date,
                // bci.btb_master_id,b.lc_number,b.insurance_company_id,ic.company_name")
                // ->where('bci.bill_rcv_id',$billReceive->id)
                // ->get();
                // $total_mc = collect($btb_insurances)->count();
                // $counter = 0;
                // if(!$btb_insurances->isEmpty())
                // {
                //     foreach ($btb_insurances as $item) {
                //         $json_data = (object)[
                //             'source_point' => 'INSURANCE CHARGE SETTLEMENT',
                //             'show_json_data' => 1,
                //             'details' => [
                //                 ['key'=> 'ILC NO.','value'=> $item->lc_number],
                //                 ['key'=> 'INSURANCE COMPANY','value'=> $item->company_name],
                //                 ['key'=> 'MC NO','value'=> $item->mc_prefix_code],
                //                 ['key'=> 'MC DATE','value'=> date('d-M-y',strtotime($item->marine_cover_date))],
                //                 ['key'=> 'AMOUNT','value'=> $item->insurance_charge],
                //                 ['key'=> 'DATE','value'=> date('d-M-y',strtotime($billReceive->bill_of_date))],
                //                 ['key'=> 'PROVISION CHARGE SETTLEMENT','value'=> 'YES'],
                //             ],
                //             'subject_id' => $item->btb_master_id,
                //             'subject_type' => 'ics',
                //         ];

                //         $item_data = [];


                //         array_push($item_data, [
                //             'cost_centre_id' => $cost_center ? $cost_center->id : null,
                //             'chart_of_account_id' => $default_coa['pro_lc_char_acc_id'],
                //             'debit' => $item->insurance_charge,
                //             'credit' => 0,
                //             'narration' => "Provision Insurance Charge Settlement :: [ILC NO:: $item->lc_number ]",
                //             'type' => 'ics',
                //             'source' => $item->id
                //         ]);

                //         array_push($item_data, [
                //             'cost_centre_id' => $cost_center ? $cost_center->id : null,
                //             'chart_of_account_id' => $billReceive->coa_id,
                //             'debit' => 0,
                //             'credit' => $item->insurance_charge,
                //             'narration' => "Provision Insurance Charge Settlement :: ".$item->company_name,
                //             'type' => 'ics',
                //             'source' =>$item->id,
                //         ]);

                //         $journal = $this->financeService->saveLedgerEntries(5, date('Y-m-d H:i:s',strtotime($billReceive->bill_of_date)), 1, '', 'PCP', $item_data,  $exchangeRateId , 0, 0, 0, ($cost_center ? $cost_center->company_id : 0), $json_data);//LS = Loan Settlement
                //         if($journal['success'] == true)
                //         {
                //             $counter++;
                //         }
                //         if($total_mc == $counter)
                //         {
                //             $data['status'] = true;
                //         }else{
                //             DB::rollback();
                //         }
                //     }
                // }else{
                //     $data['message'] = 'No Insurance Data Found!';
                // }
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
            }

            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            $data['message'] = $th->getMessage();
        }
        return $data;
    }

    public function expense_create_journal($billReceive)
    {
        $data['status'] = false;
        DB::beginTransaction();
        try {
            $default_coa = accountDefaultSettings();
            $cost_center = $this->financeService->cost_center_by_unit_dept($billReceive->unit_id,$billReceive->department_id);
            $rate = getExchangeRates(1, date('Y-m-d H:i:s'), date('Y-m-d H:i:s'));
            $exchangeRateId = isset($rate['rate']->id) ? $rate['rate']->id : false;

            if($default_coa['expense_acc_id'] && $default_coa['grir_account'])
            {
                $supplier = $this->supplier_info($billReceive);
                $comm_invoice = !$billReceive->invoice->isEmpty() ? implode(', ',collect($billReceive->com_invoice)->pluck('commercial_invoice')->all()) : '';
                $invoice = !$billReceive->invoice->isEmpty() ? implode(', ',collect($billReceive->invoice)->pluck('invoice')->all()) : '';
                $trucks = !$billReceive->truck_no->isEmpty() ? implode(', ',collect($billReceive->truck_no)->pluck('truck_no')->all()) : '';

                $json_details = [];
                $json_details[] =  ['key'=> 'Bill No.','value'=> $billReceive->code];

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
                    'chart_of_account_id' => $default_coa['expense_acc_id'],
                    'debit' => $billReceive->amount,
                    'credit' => 0,
                    'narration' => $billReceive->bill->bill_type." provision :: [Bill No. $billReceive->code]",
                    'type' => 'Bill Provision',
                    'source' => $billReceive->id
                ]);

                array_push($item_data, [
                    'cost_centre_id' => $cost_center ? $cost_center->id : null,
                    'chart_of_account_id' =>  $default_coa['grir_account'],
                    'debit' => 0,
                    'credit' => $billReceive->amount,
                    'narration' => "GRIR :: [Bill No. $billReceive->code]",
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
            if(in_array($billReceive->bill_receive_type,[12,13]))
            {
                $debit_acc_id = $default_coa['pro_lc_cha_acc_id'];
                $credit_acc_id = $supplier['payable_account_id'];
            }else{
                if($billReceive->bill->grir_status == 1)
                {
                    $debit_acc_id = $default_coa['grir_account'];
                    $credit_acc_id = $supplier['payable_account_id'];
                }else{
                    $debit_acc_id = $default_coa['pro_lc_cha_acc_id'];
                    $credit_acc_id = $supplier['payable_account_id'];
                }
            }

            if($debit_acc_id && $credit_acc_id)
            {
                $comm_invoice = !$billReceive->invoice->isEmpty() ? implode(', ',collect($billReceive->com_invoice)->pluck('commercial_invoice')->all()) : '';
                $invoice = !$billReceive->invoice->isEmpty() ? implode(', ',collect($billReceive->invoice)->pluck('invoice')->all()) : '';
                $trucks = !$billReceive->truck_no->isEmpty() ? implode(', ',collect($billReceive->truck_no)->pluck('truck_no')->all()) : '';

                $json_details = [];
                $json_details[] =  ['key'=> 'Bill No.','value'=> $billReceive->code];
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
                $json_details[] =  ['key'=> 'AMOUNT','value'=> $billReceive->amount];
                // $json_details[] =  ['key'=> 'DATE','value'=> date('d-M-y',strtotime($billReceive->bill_of_date))];
                $json_details[] =  ['key'=> 'DATE','value'=> date('d-M-y')];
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

                $journal = $this->financeService->saveLedgerEntries(5, date('Y-m-d H:i:s'), 1, '', 'Bill Payable', $item_data,  $exchangeRateId , 0, 0, 0, ($cost_center ? $cost_center->company_id : 0), $json_data);
                if($billReceive->supplier_id)
                {
                    $supplier_ledger = (object)[
                        'supplier_id' => $billReceive->supplier_id,
                        'date' => date('Y-m-d'),
                        'debit' => 0,
                        'credit' => $billReceive->amount,
                        'payment_type' => 'bank-transfer',
                        'payment_details' => $billReceive->bill->bill_type.' Bill Payable',
                        'notes' => $billReceive->bill->bill_type." Bill Payable :: [INV NO:: ".$invoice."]",
                        'bank_account_id' => 0,
                        'supplier_payment_id' => 0,
                        'exchange_rate_id' =>  $exchangeRateId,
                        'supplier_type'=> $supplier['supplier_type']
                    ];
                    $supplier_ledger_data =  $this->financeService->saveSupplierLedger($supplier_ledger,$supplier['supplier_type']);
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
        $supplier_type = 'Supplier';
        $supplier_name = '';
        $billType = BillType::find($billReceive->bill_receive_type);
        $stype = '';//supplier type for finance supplier ledger

        if($billReceive->supplier_id)
        {
            if($billType->supplier_type == 1)
            {
                $supplier = MrSupplier::findOrFail($billReceive->supplier_id);
                $supplier_name = $supplier->sup_name." ($supplier->sup_code)";
                $payable_account_id = $supplier->payable_account_id;
                $stype = 1;
            }elseif ($billType->supplier_type == 2) {
                $transport_supplier = TrSupplier::findOrFail($billReceive->supplier_id);
                $supplier_name = $transport_supplier->name." ($transport_supplier->code)";
                $payable_account_id = $transport_supplier->payable_account_id;
                $stype = 3;
            }elseif ($billType->supplier_type == 3) {
                $forwarder = ShippingCompany::findOrFail($billReceive->supplier_id);
                $supplier_name = $forwarder->ship_company_name;
                $supplier_type = 'Forwarder';
                $payable_account_id = $billType->coa_id;
                $stype = 4;
            }elseif ($billType->supplier_type == 4) {
                $forwarder = ExportForwarder::findOrFail($billReceive->supplier_id);
                $supplier_name = $forwarder->name;
                $supplier_type = 'Forwarder';
                $payable_account_id = $billType->coa_id;
                $stype = 5;
            }elseif ($billType->supplier_type == 5) {
                $insurance_company = InsuranceCompany::findOrFail($billReceive->supplier_id);
                $supplier_name = $insurance_company->company_name;
                $supplier_type = 'Insurance Company';
                $payable_account_id = $billReceive->bill_receive_type == 13 ? $insurance_company->import_coa_id : $insurance_company->export_coa_id;
                $stype = 6;
            }
        }else{
            $supplier_name = $billReceive->supplier_name;
            $payable_account_id = $billType->coa_id;
        }
        return [
            'supplier_category'=>$supplier_type,
            'supplier_name'=>$supplier_name,
            'payable_account_id'=>$payable_account_id,
            'supplier_type'=>$stype,
        ];
    }
}
