<?php

namespace App\Http\Controllers\Commercial\Bank;

use App\User;
use Illuminate\Http\Request;
use App\Models\Commercial\CmDad;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\Commercial\ExportMaster;
use App\Models\PmsModels\Accounts\Entry;
use App\Services\Finance\FinanceService;
use App\Models\Commercial\CmBankAdviceChild;
use App\Models\PmsModels\Accounts\EntryItem;
use App\Models\Commercial\CmBankAdviceMaster;
class BankAdviceController extends Controller
{
    protected $financeService;
    public function __construct(FinanceService $financeService)
    {
        $this->financeService = $financeService;
        ini_set('zlib.output_compression', 1);
        ini_set('max_execution_time', 10000);
    }

    public function index()
    {
        // DB::beginTransaction();
        //     try {
        //         $offset = 0; // Set your offset here
        //         $limit = 50; // Set your limit here

        //         $invoices = DB::select("SELECT a.id as child_id,a.cm_bank_advice_master_id as master_id,u.hr_unit_id as unit_id,u.hr_unit_short_name as unit,e.buyer_id,b.b_name as buyer,
        //         COALESCE(lean_bnk.id,leanb.id) as bank_id,COALESCE(lean_bnk.bank_name,leanb.bank_name) as bank,COALESCE(lean_bnk.short_code,leanb.short_code) as short_code,f.file_no,e.id as invoice_id,e.bl_no,e.bl_date,e.total_invoice_value,e.id,
        //         e.invoice_no,e.invoice_date,a.invoice_value,a.rim_value,a.fc_amount,a.cd_amount,a.fcy_amount,a.fcc_charge,a.tax_at_source,
        //         a.rmg_fund,a.dad_amount,e.type,e.bank_bill_no as bill_no,m.tax_rate,m.rmg_percentage,
        //         a.discount_amount,a.interest_rate,a.interest_amount,a.rdt,a.rate
        //         FROM mbmcomm.cm_bank_advice_child as a
        //         INNER JOIN mbmcomm.cm_bank_advice_master as m ON a.cm_bank_advice_master_id  = m.id
        //         INNER JOIN mbmcomm.export_master as e ON a.export_master_id  = e.id
        //         INNER JOIN cuttingedgedb.cm_file as f ON e.file_id  = f.id
        //         INNER JOIN cuttingedgedb.mr_buyer as b ON a.buyer_id  = b.b_id
        //         LEFT JOIN cm_sales_contract as s ON e.cm_sales_contract_id = s.id
        //         LEFT JOIN bank as lean_bnk ON s.lc_open_bank_id = lean_bnk.id
        //         LEFT JOIN mbmcomm.elc as elc ON e.elc_id = elc.id
        //         LEFT JOIN bank as leanb ON elc.lean_bank_id = leanb.id
        //         INNER JOIN cuttingedgedb.hr_unit as u ON f.hr_unit  = u.hr_unit_id
        //         WHERE a.id IN (10926,10927) ORDER BY a.rdt ASC LIMIT :limit OFFSET :offset", ['limit' => $limit, 'offset' => $offset]);

        //         $default_coa = accountDefaultSettings();
        //         foreach ($invoices as $value) {
        //             $advice = CmBankAdviceChild::findOrFail($value->child_id);
        //             if($advice->journal_status != 1)
        //             {
        //                 $bank_accounts =  $this->financeService->bank_accounts($value->bank_id);

        //                 //1	= CD, 2=ERQ, 3=DAD,4=FCY,5=FDR,6=FCC,7=CD-NONDEG,8=NONE
        //                 $bank_coa = !$bank_accounts->isEmpty() ? collect($bank_accounts)->where('unit_id',$value->unit_id)->sortBy('bat_id')->groupBy('bat_id')->map(function($q){
        //                     return collect($q)->first();
        //                 }) : [];


        //                 $bank_accounts =  $this->financeService->bank_coa($value->bank_id,$value->unit_id);

        //                 $discount_loan_coa_id = $bank_accounts ? $bank_accounts->discount_acc_id : null;//Discount Loan
        //                 $discount_int_coa_id = $bank_accounts ? $bank_accounts->discount_int_acc_id : null;//Discount Loan

        //                 // account journal
        //                 $journalInfo = [];
        //                 $buyer = buyer_by_id();
        //                 // $epp_value = number_format(($value['invoice_value'] - $value['rim_value']) * $value['rate'],2,'.','');
        //                 $fc_value = number_format($value->fc_amount * $value->rate,2,'.','') ?? 0;//ERQ

        //                 $fcy_value = number_format($value->fcy_amount * $value->rate,2,'.','') ?? 0;//FCY
        //                 $tax_value = number_format($value->tax_at_source,2,'.','') ?? 0;//AIT ON Export
        //                 $rmg_value = number_format($value->rmg_fund,2,'.','') ?? 0;//Central Fund
        //                 $dad_value =  number_format($value->dad_amount * $value->rate,2,'.','') ?? 0;
        //                 $fcc_value =  number_format($value->fcc_charge * $value->rate,2,'.','') ?? 0;

        //                 $cd_value = number_format(($value->cd_amount * $value->rate),2,'.','') ?? 0;//CD
        //                 $discount_value = number_format(($value->discount_amount * $value->rate),2,'.','') ?? 0;
        //                 $journalInfo['debit_account_id'] = coa_info('10208020102')->id??'';
        //                 $journalInfo['credit_account_id'] = $default_coa['trade_rcv_exp_acc_id'];//Trade Receivable Export
        //                 $journalInfo['ait_on_export'] = $default_coa['ait_exp_acc_id'];//AIT On Export
        //                 $journalInfo['central_fund'] = $bank_accounts ? $bank_accounts->cf_acc_id : null;;//Central Fund
        //                 $journalInfo['fcc_charge'] = $bank_accounts ? $bank_accounts->fcc_acc_id : null;;//FCC CHARGE
        //                 $journalInfo['epp'] = $bank_accounts ? $bank_accounts->epp_acc_id : null;;//FCC CHARGE

        //                 $journalInfo['name'] = 'Bank Advice';
        //                 $journalInfo['des'] = 'TRE to Bank';
        //                 $bankName = $value->bank;

        //                 $costCenter = $this->financeService->cost_center_by_unit_dept($value->unit_id, 56); // 56 = commercial department

        //                 $costCenterId = $costCenter->id;
        //                 $journalInfo['item_details'] = [
        //                     [
        //                         'key' => 'Buyer',
        //                         'value' => $value->buyer
        //                     ],[
        //                         'key' => 'Bill No',
        //                         'value' => $value->bill_no
        //                     ],[
        //                         'key' => 'Bank Name',
        //                         'value' => $bankName
        //                     ],[
        //                         'key' => 'Invoice No',
        //                         'value' => $value->invoice_no
        //                     ],[
        //                         'key' => 'File No',
        //                         'value' => $value->file_no
        //                     ],[
        //                         'key' => 'RDT',
        //                         'value' => date('d-M-y',strtotime($value->rdt))
        //                     ],[
        //                         'key' => 'RATE',
        //                         'value' => $value->rate
        //                     ]
        //                 ];

        //                 // $this->issueJournal($journalInfo);
        //                 $systemExchangeRates = $this->financeService->current_exchange_rate('USD',$value->rdt);
        //                 $exchangeRateId = $systemExchangeRates->id;
        //                 $exchangeRate = $systemExchangeRates->selling_rate;
        //                 // $total_amount = number_format($journalInfo['price'] * $exchangeRate, 2, '.', '');

        //                 $item_data = [];

        //                 $total_amount = 0;

        //                 if($fcc_value > 0)
        //                 {
        //                     if($journalInfo['fcc_charge'])
        //                     {
        //                         array_push($item_data, [
        //                             'cost_centre_id' => $costCenterId,
        //                             'chart_of_account_id' => $journalInfo['fcc_charge'],
        //                             'debit' => $fcc_value,
        //                             'credit' => 0,
        //                             'narration' => 'Transfer to FCC charge account from RIM value $'.$value->total_invoice_value.'@'.$value->rate.',Fno: '.$value->file_no.', Invno# '.$value->invoice_no.', Bank: '.$value->short_code,
        //                             'type' => 'mbmcomm.cm_bank_advice_child',
        //                             'source' => $value->child_id,
        //                         ]);
        //                         $total_amount += $fcc_value;
        //                         $journalInfo['item_details'][] = ['key'=> 'FCC CHARGE AMOUNT','value'=> $fcc_value];
        //                     }else{
        //                         dd('FCC charge account not found');
        //                     }
        //                 }

        //                 if($cd_value > 0)
        //                 {
        //                     if(isset($bank_coa[1]))
        //                     {
        //                         array_push($item_data, [
        //                             'cost_centre_id' => $costCenterId,
        //                             'chart_of_account_id' => $bank_coa[1]->chart_of_account_id,
        //                             'debit' => $cd_value,
        //                             'credit' => 0,
        //                             'narration' => 'Transfer to CD account from RIM value $'.$value->total_invoice_value.'@'.$value->rate.',Fno: '.$value->file_no.', Invno# '.$value->invoice_no.', Bank: '.$value->short_code,
        //                             'type' => 'mbmcomm.cm_bank_advice_child',
        //                             'source' => $value->child_id,
        //                         ]);
        //                         $total_amount += $cd_value;
        //                         $journalInfo['item_details'][] = ['key'=> 'CD AMOUNT','value'=> $cd_value];
        //                     }else{
        //                         dd('CD account not found');
        //                     }

        //                 }
        //                 if($fcy_value > 0)
        //                 {
        //                     if(isset($bank_coa[4]))
        //                     {
        //                         array_push($item_data, [
        //                             'cost_centre_id' => $costCenterId,
        //                             'chart_of_account_id' => $bank_coa[4]->chart_of_account_id,
        //                             'debit' => $fcy_value,
        //                             'credit' => 0,
        //                             'narration' => 'Transfer to FCY account from RIM value $'.$value->total_invoice_value.'@'.$value->rate.',Fno: '.$value->file_no.', Invno# '.$value->invoice_no.', Bank: '.$value->short_code,
        //                             'type' => 'mbmcomm.cm_bank_advice_child',
        //                             'source' => $value->child_id,
        //                         ]);
        //                         $total_amount += $fcy_value;
        //                         $journalInfo['item_details'][] = ['key'=> 'FCY AMOUNT','value'=> $fcy_value];
        //                     }else{
        //                         dd('FCY account not found',$value);
        //                     }

        //                 }
        //                 if($fc_value > 0)
        //                 {
        //                     if(isset($bank_coa[2]))
        //                     {
        //                         array_push($item_data, [
        //                             'cost_centre_id' => $costCenterId,
        //                             'chart_of_account_id' => $bank_coa[2]->chart_of_account_id,
        //                             'debit' => $fc_value,
        //                             'credit' => 0,
        //                             'narration' => 'Transfer to ERQ account from RIM value $'.$value->total_invoice_value.'@'.$value->rate.',Fno: '.$value->file_no.', Invno# '.$value->invoice_no.', Bank: '.$value->short_code,
        //                             'type' => 'mbmcomm.cm_bank_advice_child',
        //                             'source' => $value->child_id,
        //                         ]);
        //                         $total_amount += $fc_value;
        //                         $journalInfo['item_details'][] = ['key'=> 'FC AMOUNT','value'=> $fc_value];
        //                     }else{
        //                         dd('ERQ account not found');
        //                     }

        //                 }
        //                 $invoice_discount_amount = 0;
        //                 if($value->type == 2)
        //                 {
        //                     $invoice_discount = EntryItem::with('entry.exchangeRate')->where([['source',$value->invoice_id],['chart_of_account_id',$discount_loan_coa_id]])->orderByDesc('id')->first();
        //                     if($invoice_discount)
        //                     {
        //                         $invoice_discount_amount = $invoice_discount->amount;
        //                         $drate = collect(json_decode($invoice_discount->entry->exchangeRate->rates))->all()[2];
        //                         $discount_exchange_rate = isset($drate->selling_rate) ? $drate->selling_rate : $drate->rate;//2=USD
        //                         if($discount_loan_coa_id)
        //                         {
        //                             $interest_amount = number_format($value->interest_amount * $value->rate,2,'.','');
        //                             if( $discount_int_coa_id)
        //                             {
                                        
        //                                 if($invoice_discount->amount > 0)
        //                                 {
        //                                     array_push($item_data, [
        //                                         'cost_centre_id' => $costCenterId,
        //                                         'chart_of_account_id' => $discount_loan_coa_id,
        //                                         'debit' => $invoice_discount->amount,
        //                                         'credit' => 0,
        //                                         'narration' => 'Discount loan settlement under ref no. '.$value->bill_no.' Invno# '.$value->invoice_no.'; Invoice value: $'.$value->total_invoice_value.', Amount of $'.$value->discount_amount.'*'.$discount_exchange_rate,
        //                                         'type' => 'mbmcomm.cm_bank_advice_child',
        //                                         'source' => $value->child_id,
        //                                     ]);
        //                                     $total_amount += $discount_value;
        //                                     $journalInfo['item_details'][] = ['key'=> 'DISCOUNT LOAN AMOUNT','value'=> 'BDT '.$invoice_discount->amount];
        //                                 }
        //                             }else{
        //                                 dd('Discount Loan account not found');
        //                             }

        //                             if($interest_amount > 0)
        //                             {
        //                                 if($discount_int_coa_id)
        //                                 {
        //                                     array_push($item_data, [
        //                                         'cost_centre_id' => $costCenterId,
        //                                         'chart_of_account_id' => $discount_int_coa_id,
        //                                         'debit' => $interest_amount,
        //                                         'credit' => 0,
        //                                         'narration' => 'Interest on Discount loan settlement under ref no. '.$value->bill_no.' Invno# '.$value->invoice_no.'; Invoice value: $'.$value->total_invoice_value.', Amount of $'.$value->interest_amount.'*'.$value->rate,
        //                                         'type' => 'mbmcomm.cm_bank_advice_child',
        //                                         'source' => $value->child_id,
        //                                     ]);
        //                                     $total_amount += $interest_amount;
        //                                     $journalInfo['item_details'][] = ['key'=> 'DISCOUNT LOAN INTEREST AMOUNT','value'=> 'BDT '.$value->interest_amount];
        //                                 }else{
        //                                     dd('Discount Loan Interest account not found');
        //                                 }

        //                             }

        //                         }

        //                     }
        //                 }
        //                 if($dad_value > 0)
        //                 {
        //                     if(isset($bank_coa[3]))
        //                     {
        //                         array_push($item_data, [
        //                             'cost_centre_id' => $costCenterId,
        //                             'chart_of_account_id' => $bank_coa[3]->chart_of_account_id,
        //                             'debit' => $dad_value,
        //                             'credit' => 0,
        //                             'narration' => 'Transfer to DAD account from RIM value $'.$value->total_invoice_value.'@'.$value->rate.',Fno: '.$value->file_no.', Invno# '.$value->invoice_no.', Bank: '.$value->short_code,
        //                             'type' => 'mbmcomm.cm_bank_advice_child',
        //                             'source' => $value->child_id,
        //                         ]);
        //                         $total_amount += $dad_value;
        //                         $journalInfo['item_details'][] = ['key'=> 'DAD AMOUNT','value'=> $dad_value];
        //                     }else{
        //                         dd('DAD account not found');
        //                     }

        //                 }

        //                 $journalInfo['item_details'][] = ['key'=> 'TOTAL','value'=> number_format($total_amount,2,'.','')];
        //                 $json_details = $journalInfo['item_details'];

        //                 $invoice_receivable = Entry::with('exchangeRate')->where(['source_point'=>'TRE to RE','subject_id'=>$value->invoice_id])->where([['unit_id','<>',21],['debit','>',0]])->orderByDesc('id')->first();
        //                 if($invoice_receivable)
        //                 {
        //                     $invoice_receivable_amount = $invoice_receivable ? $invoice_receivable['debit'] : 0;
        //                     $rrate = collect(json_decode($invoice_receivable->exchangeRate->rates))->all()[2];
        //                     $receivable_exchange_rate = isset($rrate->selling_rate) ? $rrate->selling_rate : $rrate->rate;//2=USD
        //                     array_push($item_data, [
        //                         'cost_centre_id' => $costCenterId,
        //                         'chart_of_account_id' => $journalInfo['credit_account_id'],
        //                         'debit' => 0,
        //                         'credit' => $invoice_receivable_amount,
        //                         'narration' => 'Payment received from '.$value->buyer.' invoice value $'.$value->total_invoice_value.'@'.$receivable_exchange_rate.',Fno: '.$value->file_no.', Invno# '.$value->invoice_no.', Bank: '.$value->short_code,
        //                         'type' => 'mbmcomm.cm_bank_advice_child',
        //                         'source' => $value->child_id
        //                     ]);
        //                 }else{
        //                     dd($value,'Receivable missing');
        //                 }


        //                 $gain = $loss = 0;

        //                 if($discount_value > 0)
        //                 {
        //                     $discount_gain_loss = $discount_value -$invoice_discount_amount;
        //                     $total_amount = $discount_gain_loss > 0 ? ($total_amount - $discount_gain_loss) : ($total_amount + abs($discount_gain_loss));
        //                 }

        //                 if($total_amount > $invoice_receivable_amount)
        //                 {
        //                     $gain = number_format($total_amount - $invoice_receivable_amount,2,'.','');
        //                 }elseif($total_amount < $invoice_receivable_amount){
        //                     $loss = number_format($invoice_receivable_amount - $total_amount ,2,'.','');
        //                 }


        //                 if($default_coa['currency_gain_loss_account'] && ($gain > 0 || $loss > 0))
        //                 {
        //                     array_push($item_data, [
        //                         'cost_centre_id' => $costCenterId,
        //                         'chart_of_account_id' => $default_coa['currency_gain_loss_account'],
        //                         'debit' => $loss > 0 ? $loss : 0,
        //                         'credit' => $gain > 0 ? $gain : 0,
        //                         'narration' =>  'Exchange '. ($gain > 0 ? 'gain' : 'loss').' for invoice value: $'.$value->total_invoice_value.', Fno: '.$value->file_no.', Invno# '.$value->invoice_no.', Bank: '.$value->short_code,
        //                         'type' => 'mbmcomm.cm_bank_advice_child',
        //                         'source' => $value->child_id
        //                     ]);
        //                 }

        //                 // dd($exchangeRateId,$exchangeRate,collect(json_decode($invoice_receivable->exchangeRate['rates']))->all()[2]);

        //                 $json_data = (object)[
        //                     'source_point' => $journalInfo['des'],
        //                     'show_json_data' => 1,
        //                     'details' => $json_details,
        //                     'subject_id' => $value->child_id,
        //                     'subject_type' => 'mbmcomm.cm_bank_advice_master',
        //                     'unit_id' => $value->unit_id
        //                 ];
        //                 $debitSum = number_format(collect($item_data)->sum('debit'), 2, '.', '');
        //                 $creditSum = number_format(collect($item_data)->sum('credit'), 2, '.', '');

        //                 if ($debitSum != $creditSum) {
        //                     $data['type'] = 'error';
        //                     $data['message'] = 'Journal debit and credit balance mismatch';
        //                     return $data;
        //                 }
        //                 //  dd($debitSum,$creditSum,$item_data);
        //                 $result = $this->financeService->saveLedgerEntries(5, date('Y-m-d H:i:s',strtotime($value->rdt)), 1, '', $journalInfo['name'], $item_data, $exchangeRateId, 0, 0, 0, ($costCenter ? $costCenter->company_id : 0), $json_data);
        //                 if($result['success'] == true)
        //                 {
        //                     $advice->journal_status = 1;
        //                     $advice->update();
        //                     if($rmg_value > 0 || $tax_value > 0){
        //                         $item_data = [];
        //                         $total_amount = 0;
        //                         $journalInfo['item_details'] = [
        //                             [
        //                                 'key' => 'Buyer',
        //                                 'value' => $value->buyer
        //                             ],[
        //                                 'key' => 'Bill No',
        //                                 'value' => $value->bill_no
        //                             ],[
        //                                 'key' => 'Bank Name',
        //                                 'value' => $bankName
        //                             ],[
        //                                 'key' => 'Invoice No',
        //                                 'value' => $value->invoice_no
        //                             ],[
        //                                 'key' => 'File No',
        //                                 'value' => $value->file_no
        //                             ],[
        //                                 'key' => 'RDT',
        //                                 'value' => date('d-M-y',strtotime($value->rdt))
        //                             ],[
        //                                 'key' => 'RATE',
        //                                 'value' => $value->rate
        //                             ]
        //                         ];
        //                         if($rmg_value > 0 && $journalInfo['central_fund'])
        //                         {
        //                             array_push($item_data, [
        //                                 'cost_centre_id' => $costCenterId,
        //                                 'chart_of_account_id' => $journalInfo['central_fund'],
        //                                 'debit' => $rmg_value,
        //                                 'credit' => 0,
        //                                 'narration' => $value->rmg_percentage.'% invoice value $'.$value->total_invoice_value.'@'.$value->rate.',Fno: '.$value->file_no.', Invno# '.$value->invoice_no.', Bank: '.$value->short_code,
        //                                 'type' => 'mbmcomm.cm_bank_advice_child',
        //                                 'source' => $value->child_id,
        //                             ]);
        //                             $total_amount += $rmg_value;
        //                             $journalInfo['item_details'][] = ['key'=> 'CENTRAL FUND','value'=> $rmg_value];
        //                         }
        //                         if($tax_value > 0 && $journalInfo['ait_on_export'])
        //                         {
        //                             array_push($item_data, [
        //                                 'cost_centre_id' => $costCenterId,
        //                                 'chart_of_account_id' => $journalInfo['ait_on_export'],
        //                                 'debit' => $tax_value,
        //                                 'credit' => 0,
        //                                 'narration' => $value->tax_rate.'% invoice value $'.$value->total_invoice_value.'@'.$value->rate.',Fno: '.$value->file_no.', Invno# '.$value->invoice_no.', Bank: '.$value->short_code,
        //                                 'type' => 'mbmcomm.cm_bank_advice_child',
        //                                 'source' => $value->child_id,
        //                             ]);
        //                             $total_amount += $tax_value;
        //                             $journalInfo['item_details'][] = ['key'=> 'TAX AT SOURCE','value'=> $tax_value];
        //                         }
        //                         if(isset($bank_coa[1]))
        //                         {
        //                             array_push($item_data, [
        //                                 'cost_centre_id' => $costCenterId,
        //                                 'chart_of_account_id' => $bank_coa[1]->chart_of_account_id,
        //                                 'debit' => 0,
        //                                 'credit' => $total_amount,
        //                                 'narration' => 'Settlement from CD account invoice value $'.$value->total_invoice_value.'@'.$value->rate.',Fno: '.$value->file_no.', Invno# '.$value->invoice_no.', Bank: '.$value->short_code,
        //                                 'type' => 'mbmcomm.cm_bank_advice_child',
        //                                 'source' => $value->child_id,
        //                             ]);

        //                             $journalInfo['item_details'][] = ['key'=> 'CD AMOUNT','value'=> $total_amount];
        //                         }

        //                         $json_data = (object)[
        //                             'source_point' => 'Bank Advice RMG & Tax',
        //                             'show_json_data' => 1,
        //                             'details' => $json_details,
        //                             'subject_id' => $value->child_id,
        //                             'subject_type' => 'mbmcomm.cm_bank_advice_master',
        //                             'unit_id' => $value->unit_id
        //                         ];
        //                         $debitSum = number_format(collect($item_data)->sum('debit'), 2, '.', '');
        //                         $creditSum = number_format(collect($item_data)->sum('credit'), 2, '.', '');

        //                         if ($debitSum != $creditSum) {
        //                             $data['type'] = 'error';
        //                             $data['message'] = 'RMG & Tax Journal debit and credit balance mismatch';
        //                             return $data;
        //                         }

        //                         $tax_journal = $this->financeService->saveLedgerEntries(5, date('Y-m-d H:i:s',strtotime($value->rdt)), 1, '', 'Bank Advice RMG & Tax', $item_data, $exchangeRateId, 0, 0, 0, ($costCenter ? $costCenter->company_id : 0), $json_data);
        //                         if($tax_journal['success'] == false)
        //                         {
        //                             dd($tax_journal,$value);
        //                         }
        //                     }

        //                     $buyer_ledger = (object)[
        //                         'supplier_id' => $value->buyer_id,
        //                         'date' => $value->rdt,
        //                         'debit' => 0,
        //                         'credit' => number_format($invoice_receivable_amount,2,'.',''),
        //                         'payment_type' => 'bank-transfer',
        //                         'payment_details' => 'Trade Receivable',
        //                         'notes' => "Invoice No. $value->invoice_no trade receivable credit",
        //                         'bank_account_id' => 0,
        //                         'supplier_payment_id' => 0,
        //                         'exchange_rate_id' =>  $exchangeRateId,
        //                         'supplier_type'=> 9, //buyer
        //                         'entry_id' => $result['entry']->id
        //                     ];
        //                     $buyerLedgerData = $this->financeService->saveSupplierLedger($buyer_ledger,9);//8=Buyer In Supplier Ledger Table Supplier Type
        //                     if(!$buyerLedgerData)
        //                     {
        //                         dd($buyerLedgerData,$value);
        //                     }

        //                 }else{
        //                     DB::rollBack();
        //                     dd($result,$value);
        //                 }
        //             }
        //         }
        //         DB::commit();
        //     } catch (\Exception $e) {
        //         DB::rollBack();
        //         dd($e->getMessage());
        //     }
        //     dd('ok');
//         DB::beginTransaction();
//         try {
//             $offset = 0; // Set your offset here
//             $limit = 300; // Set your limit here
//             $invoices = DB::select("SELECT e.id,e.invoice_no,e.invoice_date,e.total_actual_invoice_value,f.file_no,e.file_id,e.buyer_id,b.b_name,'21' as hr_unit_id,
//             'ARAL' as unit,COALESCE(lean_bnk.short_code,leanb.short_code) as bank,e.elc_no,e.elc_date,e.exp_no,e.exp_date,e.item,
//                 e.bl_no,e.bl_date,e.vessel_sail  FROM mbmcomm.export_master as e
//                 INNER JOIN cuttingedgedb.cm_file as f ON e.file_id = f.id
//                 INNER JOIN cuttingedgedb.mr_buyer as b ON e.buyer_id = b.b_id
//                 LEFT JOIN cm_sales_contract as s ON e.cm_sales_contract_id = s.id
//                 LEFT JOIN bank as lean_bnk ON s.ref_lien_bank_id = lean_bnk.id
//                 LEFT JOIN mbmcomm.elc as elc ON e.elc_id = elc.id
//                 LEFT JOIN bank as leanb ON elc.lean_bank_id = leanb.id
//                 WHERE e.id IN (10561) ORDER BY e.vessel_sail ASC LIMIT :limit OFFSET :offset
//                                         ", ['limit' => $limit, 'offset' => $offset]);
//             // dd($invoices);
//             $default_coa = accountDefaultSettings();
//             foreach ($invoices as $invoice) {
//                 $costCenter = $this->financeService->cost_center_by_unit_dept($invoice->hr_unit_id, 56);
//                 $costCenterId = $costCenter->id;
//                 $companyId = $costCenter->company_id??0;
//                 $exchange_rate = $this->financeService->current_exchange_rate('USD',$invoice->vessel_sail);
//                 $total_amount = number_format($invoice->total_actual_invoice_value * $exchange_rate->selling_rate,2,'.','');
//                 $json_details = [
//                     [
//                         'key' => 'Bank',
//                         'value' =>  $invoice->bank
//                     ],
//                     [
//                         'key' => 'File No.',
//                         'value' => $invoice->file_no
//                     ],
//                     [
//                         'key' => 'Buyer',
//                         'value' => $invoice->b_name
//                     ],[
//                         'key' => 'Invoice No',
//                         'value' => $invoice->invoice_no
//                     ],[
//                         'key' => 'Invoice Date',
//                         'value' => date('d-M-y',strtotime($invoice->invoice_date))
//                     ],[
//                         'key' => 'Invoice Value',
//                         'value' => 'USD'. $invoice->total_actual_invoice_value
//                     ],[
//                         'key' => 'ELC No',
//                         'value' => $invoice->elc_no??''
//                     ],[
//                         'key' => 'ELC Date',
//                         'value' => date('d-M-y',strtotime($invoice->elc_date))??''
//                     ],[
//                         'key' => 'Export No',
//                         'value' => $invoice->exp_no??''
//                     ],[
//                         'key' => 'Export Date',
//                         'value' => date('d-M-y',strtotime($invoice->exp_date))??''
//                     ],[
//                         'key' => 'Item',
//                         'value' => $invoice->item??''
//                     ],[
//                         'key' => 'BL No',
//                         'value' => $invoice->bl_no
//                     ],[
//                         'key' => 'Ship On Board (Vessel Sail) Date',
//                         'value' => date('d-M-y',strtotime($invoice->vessel_sail))??''
//                     ],
//                     ['key'=> 'EXCHANGE RATE','value'=> 'BDT '.$exchange_rate->selling_rate],
//                 ];

//                 $json_data = (object)[
//                     'source_point' => 'TRE to RE',
//                     'show_json_data' => 1,
//                     'details' => $json_details,
//                     'subject_id' => $invoice->id,
//                     'subject_type' => 'export_receivable',
//                     'unit_id' => $invoice->hr_unit_id
//                 ];

//                 $item_data = [];
//                 array_push($item_data, [
//                     'cost_centre_id' => $costCenterId,
//                     'chart_of_account_id' => $default_coa['tre_acc_id'],
//                     'debit' => $total_amount,
//                     'credit' => 0,
//                     'narration' => "Goods sold to ".$invoice->b_name.", $".$invoice->total_actual_invoice_value."@$exchange_rate->selling_rate Fno: $invoice->file_no, Invno# $invoice->invoice_no, Bank: $invoice->bank",
//                     'type' => 'export_receivable',
//                     'source' => $invoice->id,
//                     'supplier_id' => $invoice->buyer_id,
//                     'supplier_type' => 9
//                 ]);

//                 array_push($item_data, [
//                     'cost_centre_id' => $costCenterId,
//                     'chart_of_account_id' => $default_coa['re_acc_id'],
//                     'debit' => 0,
//                     'credit' => $total_amount,
//                     'narration' =>"Goods sold to ".$invoice->b_name.", $".$invoice->total_actual_invoice_value."@$exchange_rate->selling_rate Fno: $invoice->file_no, Invno# $invoice->invoice_no, Bank: $invoice->bank",
//                     'type' => 'export_receivable',
//                     'source' => $invoice->id,
//                     'supplier_id' => $invoice->buyer_id,
//                     'supplier_type' => 9
//                 ]);

//                 $journal = $this->financeService->saveLedgerEntries(5, ($invoice->vessel_sail ? date('Y-m-d H:i:s',strtotime($invoice->vessel_sail)) : date('Y-m-d H:i:s')), 1, '', 'TRE to RE', $item_data, $exchange_rate->id, 0, 0, 0, $companyId, $json_data);
//                 if($journal['success'] == true)
//                 {
//                     $buyer_ledger = (object)[
//                         'supplier_id' => $invoice->buyer_id,
//                         'date' => $invoice->vessel_sail,
//                         'debit' => $total_amount,
//                         'credit' => 0,
//                         'payment_type' => 'bank-transfer',
//                         'payment_details' => 'Trade Receivable',
//                         'notes' => "Invoice no - ".$invoice->invoice_no,
//                         'bank_account_id' => 0,
//                         'supplier_payment_id' => 0,
//                         'exchange_rate_id' => $exchange_rate->id,
//                         'supplier_type'=> 9,
//                         'entry_id' => $journal['entry']->id
//                     ];
//                     $buyer_ledger_data =  $this->financeService->saveSupplierLedger($buyer_ledger,9);
//                     if(!$buyer_ledger_data)
//                     {
//                         DB::rollBack();
//                         dd($buyer_ledger_data);
//                     }
//                 }else{
//                     DB::rollBack();
//                     dd($journal,$invoice);
//                 }

//             }
//             DB::commit();
//         } catch (\Throwable $th) {
//             DB::rollBack();
//             dd($th->getMessage());
//         }

// dd('ok');
        $data['current_date'] = date('Y-m-d');
        $data['bank_advice'] = DB::table('mbmcomm.cm_bank_advice_master as bam')
        ->leftJoin('mbmcomm.cm_export_payment_planning_master as pm','bam.payment_planning_master_id','=','pm.id')
        ->leftJoin('cm_file as f','pm.file_id','=','f.id')
        ->leftJoin('bank as b','pm.bank_id','=','b.id')
        ->select('bam.*','f.file_no','b.bank_name')
        ->orderByDesc('bam.id')
        ->get();
        $data['permissions'] = ['bank_advice_edit' => false];
        if(auth()->user()->hasRole('Super Admin') || auth()->user()->canany(['Bank Advice Edit']))
        {
            $data['permissions']['bank_advice_edit'] = true;
        }
        return view('commercial.bank.bank-advice', compact('data'));
    }

    public function store(Request $request)
    {
        $data['type'] = 'error';
        if(CmBankAdviceChild::whereIn('export_master_id',collect($request->invoice_list)->where('checked',true)->pluck('invoice_id')->all())->count() == 0)
        {
            DB::beginTransaction();
            try {
                $bank_advice_master = CmBankAdviceMaster::create(
                    collect($request->all())->except([
                        'invoice_list','planning_master_id','currency_id','date','dollar_rate','bill_no','id','file_no','bank_name'
                    ])->merge([
                        'tracking_code' => date('ymdi').rand(111,999),
                        'payment_planning_master_id' => $request->planning_master_id,
                        'bank_bill_no' => $request->bill_no,
                        'rate' => $request->dollar_rate,
                        'bill_date' => $request->date,
                        'created_by' => auth()->user()->id,
                    ])->all()
                );
                $dad_data = [];
                if($bank_advice_master)
                {
                    foreach (collect($request->invoice_list)->where('checked',true) as $key => $value) {
                        $advice_child = CmBankAdviceChild::create([
                            'cm_bank_advice_master_id' => $bank_advice_master->id,
                            'payment_planning_child_id' =>$value['planning_child_id'],
                            'file_id' => $value['file_id'],
                            'bank_id' => $value['bank_id'],
                            'buyer_id' => $value['buyer_id'],
                            'export_master_id' => $value['invoice_id'],
                            'invoice_value' => $value['invoice_value'],
                            'rim_value' => $value['rim_value'],
                            'fc_amount'=> $value['fc_amount'],
                            'cd_amount'=> $value['cd_amount'],
                            'fcy_amount'=> $value['fcy_amount'],
                            'tax_at_source'=> $value['tax_at_source'],
                            'rmg_fund'=> $value['rmg_fund'],
                            'fcc_charge'=> $value['fcc_charge'],
                            'dad_amount'=> $value['dad_amount'],
                            'discount_amount'=> $value['discount_amount'],
                            'interest_rate'=> $value['interest_rate'],
                            'interest_amount'=> $value['interest_amount'],
                            'interest_amount'=> $value['interest_amount'],
                            'discount_settlement_amount'=> $value['discount_settlement_amount'],
                            'stl_amount'=> $value['stl_amount'],
                            'rate'=> $value['rate'],
                            'rdt'=> $value['rdt'],
                            'created_by' => auth()->user()->id,
                        ])->id;
                        if($advice_child)
                        {
                            if($value['rim_value'] > 0)
                            {
                                // journal create
                                $journal = $this->createChallanJournal($bank_advice_master->id, $advice_child, $value, $request);
                                if($journal['type'] == 'error'){
                                    DB::rollback();
                                    return $journal;
                                }
                                $dad_data[] = [
                                    'file_id' => $value['file_id'],
                                    'bank_id' => $value['bank_id'],
                                    'buyer_id' => $value['buyer_id'],
                                    'invoice_id' => $value['invoice_id'],
                                    'invoice_type' => $value['invoice_type'],
                                    'particular' => $value['file_no']." RIM-".$request->bill_no." INV# ".$value['invoice_no'],
                                    'transaction_date' => $value['rdt'],
                                    'amount' => $value['rim_value'],
                                    'created_by' => auth()->user()->id,
                                    'created_at' => date('Y-m-d H:i:s')
                                ];
                            }
                            if($value['fc_amount'] > 0)
                            {
                                $dad_data[] = [
                                    'file_id' => $value['file_id'],
                                    'bank_id' => $value['bank_id'],
                                    'buyer_id' => $value['buyer_id'],
                                    'invoice_id' => $value['invoice_id'],
                                    'invoice_type' => $value['invoice_type'],
                                    'particular' => $value['file_no']." FC-".$request->bill_no." (".($request->fc_percentage ?? 0)." %) INV# ".$value['invoice_no'],
                                    'transaction_date' => $value['rdt'],
                                    'amount' => -$value['fc_amount'],
                                    'created_by' => auth()->user()->id,
                                    'created_at' => date('Y-m-d H:i:s')
                                ];
                            }
                            if($value['cd_amount'] > 0)
                            {
                                $dad_data[] = [
                                    'file_id' => $value['file_id'],
                                    'bank_id' => $value['bank_id'],
                                    'buyer_id' => $value['buyer_id'],
                                    'invoice_id' => $value['invoice_id'],
                                    'invoice_type' => $value['invoice_type'],
                                    'particular' => $value['file_no']." CD-".$request->bill_no." (".($request->cd_percentage ?? 0)." %) INV# ".$value['invoice_no'],
                                    'transaction_date' => $value['rdt'],
                                    'amount' => -$value['cd_amount'],
                                    'created_by' => auth()->user()->id,
                                    'created_at' => date('Y-m-d H:i:s')
                                ];
                            }
                            if($value['fcy_amount'] > 0)
                            {
                                $dad_data[] = [
                                    'file_id' => $value['file_id'],
                                    'bank_id' => $value['bank_id'],
                                    'buyer_id' => $value['buyer_id'],
                                    'invoice_id' => $value['invoice_id'],
                                    'invoice_type' => $value['invoice_type'],
                                    'particular' => $value['file_no']." FCY-".$request->bill_no." (".($request->fcy_percentage ?? 0)." %) INV# ".$value['invoice_no'],
                                    'transaction_date' => $value['rdt'],
                                    'amount' => -$value['fcy_amount'],
                                    'created_by' => auth()->user()->id,
                                    'created_at' => date('Y-m-d H:i:s')
                                ];
                            }

                            DB::table('mbmcomm.cm_export_payment_planning_child')->where('id',$value['planning_child_id'])->update(['dad_status'=>1]);
                        }
                        ExportMaster::find($value['invoice_id'])->update(['dad_status'=>1]);
                    }
                    if(count($dad_data) > 0)
                    {
                        CmDad::insert($dad_data);
                    }
                    $data['value'] = DB::table('mbmcomm.cm_bank_advice_master as bam')
                                    ->leftJoin('mbmcomm.cm_export_payment_planning_master as pm','bam.payment_planning_master_id','=','pm.id')
                                    ->leftJoin('cm_file as f','pm.file_id','=','f.id')
                                    ->leftJoin('bank as b','pm.bank_id','=','b.id')
                                    ->select('bam.*','f.file_no','b.bank_name')
                                    ->where('bam.id',$bank_advice_master->id)
                                    ->first();
                    $data['type'] = 'success';
                    $data['message'] = "Data Has Been Saved Successfully";
                }else{
                    $data['message'] = "Failed To Save Data";
                }
                // dd('ok');
                DB::commit();
            } catch (\Throwable $th) {
                DB::rollBack();
                $data['message'] = $th->getMessage();
            }
        }else{
            $data['message'] = 'Double Submission Not Allowed';
        }

        return response()->json($data);
    }

    public function edit(int $id)
    {
        $data['type'] = 'error';
        try {
            $bank_advice_master = CmBankAdviceMaster::findOrFail($id);
            $bank_advice_child = CmBankAdviceChild::with('export_master','cm_file','bank')->where('cm_bank_advice_master_id',$id)->get();
            if($bank_advice_master && !$bank_advice_child->isEmpty())
            {
                $bill = (object)[];
                $bill->bank_advice_master_id = $bank_advice_master->id;
                $bill->bill_no              = $bank_advice_master->bank_bill_no;
                $bill->fc_percentage        = $bank_advice_master->fc_percentage;
                $bill->cd_percentage        = $bank_advice_master->cd_percentage;
                $bill->fcy_percentage        = $bank_advice_master->fcy_percentage;
                $bill->tax_rate             = $bank_advice_master->tax_rate;
                $bill->rmg_percentage       = $bank_advice_master->rmg_percentage;
                $bill->bl_date              = $bank_advice_master->bill_date;
                $bill->planning_master_id   = $bank_advice_master->payment_planning_master_id;
                $bill->dollar_rate          = $bank_advice_master->rate;
                $bill->total_invoice_value  = $bank_advice_master->total_invoice_value;
                $bill->total_rim_value      = $bank_advice_master->total_rim_value;
                $bill->total_fc_amount      = $bank_advice_master->total_fc_amount;
                $bill->total_cd_amount      = $bank_advice_master->total_cd_amount;
                $bill->total_fcy_amount     = $bank_advice_master->total_fcy_amount;
                $bill->total_tax_at_source  = $bank_advice_master->total_tax_at_source;
                $bill->total_rmg_fund       = $bank_advice_master->total_rmg_fund;
                $bill->total_fcc_charge     = $bank_advice_master->total_fcc_charge;
                $bill->total_dad_amount     = $bank_advice_master->total_dad_amount;
                $bill->total_interest_amount     = $bank_advice_master->total_interest_amount;
                $bill->invoice_list  = collect($bank_advice_child)->map(function($i) use ($bill){
                    $invoice = (object)[];
                    $invoice->bank_advice_child_id = $i->id;
                    $invoice->planning_child_id = $i->payment_planning_child_id;
                    $invoice->invoice_id = $i->export_master_id;
                    $invoice->invoice_type = 2;
                    $invoice->file_id = $i->file_id;
                    $invoice->file_no = $i->cm_file->file_no;
                    $invoice->bank_id = $i->bank_id;
                    $invoice->buyer_id = $i->buyer_id;
                    $invoice->bank_name = $i->bank->bank_name;
                    $invoice->invoice_no = $i->export_master->invoice_no;
                    $invoice->invoice_value = number_format($i->invoice_value,2,'.','');
                    $invoice->rim_value = $i->rim_value;
                    $invoice->fc_amount = number_format($i->fc_amount,2,'.','');
                    $invoice->cd_amount = number_format($i->cd_amount,2,'.','');
                    $invoice->fcy_amount = number_format($i->fcy_amount,2,'.','');
                    $invoice->tax_at_source = number_format($i->tax_at_source,2,'.','');
                    $invoice->rmg_fund = number_format($i->rmg_fund,2,'.','');
                    $invoice->fcc_charge = number_format($i->fcc_charge,2,'.','');
                    $invoice->dad_amount = $i->dad_amount;
                    $invoice->interest_amount = $i->interest_amount;
                    $invoice->rate = $i->rate;
                    $invoice->rdt = $i->rdt;
                    $invoice->checked = true;
                    return $invoice;
                })->values();
                $bill->bank_name = collect($bill->invoice_list)->first()->bank_name;
                $bill->file_no = collect($bill->invoice_list)->first()->file_no;
                $data['bill'] = $bill;
                $data['type'] = 'success';
            }
        } catch (\Throwable $th) {
            $data['message'] = $th->getMessage();
        }

        return response()->json($data);
    }

    public function update(int $id,Request $request)
    {
        $data['type'] = 'error';

        DB::beginTransaction();
        try {

            $bank_advice_master = CmBankAdviceMaster::findOrFail($id);

            $bank_advice_master->update([
                "rate" => $request->dollar_rate,
                "fc_percentage" => $request->fc_percentage,
                "cd_percentage" => $request->cd_percentage,
                "fcy_percentage" => $request->fcy_percentage,
                "rmg_percentage" => $request->rmg_percentage,
                "tax_rate" => $request->tax_rate,
                "bill_date" => $request->date,
                "total_invoice_value" => $request->total_invoice_value,
                "total_rim_value" => $request->total_rim_value,
                "total_fc_amount" => $request->total_fc_amount,
                "total_cd_amount" => $request->total_cd_amount,
                "total_fcy_amount" => $request->total_fcy_amount,
                "total_tax_at_source" => $request->total_tax_at_source,
                "total_rmg_fund" => $request->total_rmg_fund,
                "total_fcc_charge" => $request->total_fcc_charge,
                "total_dad_amount" => $request->total_dad_amount,
                'updated_by' => auth()->user()->id
            ]);
            if($bank_advice_master->updated_by)
            {

                foreach($request->invoice_list as $value)
                {
                    $bank_advice_child = CmBankAdviceChild::findOrFail($value['bank_advice_child_id'])->update([
                        'invoice_value' => $value['invoice_value'],
                        'rim_value' => $value['rim_value'],
                        'fc_amount'=> $value['fc_amount'],
                        'cd_amount'=> $value['cd_amount'],
                        'fcy_amount'=> $value['fcy_amount'],
                        'tax_at_source'=> $value['tax_at_source'],
                        'rmg_fund'=> $value['rmg_fund'],
                        'fcc_charge'=> $value['fcc_charge'],
                        'dad_amount'=> $value['dad_amount'],
                        'rate'=> $value['rate'],
                        'rdt'=> $value['rdt'],
                        'updated_by' => auth()->user()->id
                    ]);
                    if($bank_advice_child)
                    {
                        //RIM
                        $dad_rm_data = CmDad::where(['file_id'=>$value['file_id'],'bank_id'=>$value['bank_id'],'invoice_id' => $value['invoice_id'],
                        'invoice_type' => $value['invoice_type']])->where('particular','like',"RIM-%")->first();

                        if($dad_rm_data)
                        {
                            if($value['rim_value'] > 0)
                            {
                                $dad_rm_data->update([
                                    'particular' => $value['file_no']." RIM-".$request->bill_no." INV# ".$value['invoice_no'],
                                    'transaction_date' => $value['rdt'],
                                    'amount' => $value['rim_value'],
                                    'updated_by' => auth()->user()->id,
                                    'updated_at' => date('Y-m-d H:i:s')
                                ]);
                            }else{
                                $dad_rm_data->delete();
                            }
                        }else{
                            if($value['rim_value'] > 0)
                            {
                                CmDad::create([
                                    'file_id' => $value['file_id'],
                                    'bank_id' => $value['bank_id'],
                                    'buyer_id' => $value['buyer_id'],
                                    'invoice_id' => $value['invoice_id'],
                                    'invoice_type' => $value['invoice_type'],
                                    'particular' => $value['file_no']." RIM-".$request->bill_no." INV# ".$value['invoice_no'],
                                    'transaction_date' => $value['rdt'],
                                    'amount' => $value['rim_value'],
                                    'created_by' => auth()->user()->id,
                                    'created_at' => date('Y-m-d H:i:s')
                                ]);
                            }
                        }
                        //FC
                        $dad_fc_data = CmDad::where(['file_id'=>$value['file_id'],'bank_id'=>$value['bank_id'],'invoice_id' => $value['invoice_id'],
                        'invoice_type' => $value['invoice_type']])->where('particular','LIKE',"FC-%")->first();
                        if($dad_fc_data)
                        {
                            if($value['fc_amount'] > 0)
                            {
                                $dad_fc_data->update([
                                    'particular' => $value['file_no']." FC-".$request->bill_no." (".$request->fc_percentage." %) INV# ".$value['invoice_no'],
                                    'transaction_date' => $value['rdt'],
                                    'amount' => -$value['fc_amount'],
                                    'updated_by' => auth()->user()->id,
                                    'updated_at' => date('Y-m-d H:i:s')
                                ]);
                            }else{
                                $dad_fc_data->delete();
                            }
                        }else{
                            if($value['fc_amount'] > 0)
                            {
                                CmDad::create([
                                    'file_id' => $value['file_id'],
                                    'bank_id' => $value['bank_id'],
                                    'buyer_id' => $value['buyer_id'],
                                    'invoice_id' => $value['invoice_id'],
                                    'invoice_type' => $value['invoice_type'],
                                    'particular' => $value['file_no']." FC-".$request->bill_no." (".$request->fc_percentage." %) INV# ".$value['invoice_no'],
                                    'transaction_date' => $value['rdt'],
                                    'amount' => -$value['fc_amount'],
                                    'created_by' => auth()->user()->id,
                                    'created_at' => date('Y-m-d H:i:s')
                                ]);
                            }
                        }
                        //CD
                        $dad_cd_data = CmDad::where(['file_id'=>$value['file_id'],'bank_id'=>$value['bank_id'],'invoice_id' => $value['invoice_id'],
                        'invoice_type' => $value['invoice_type']])->where('particular','LIKE',"CD-%")->first();
                        if($dad_cd_data)
                        {
                            if($value['cd_amount'] > 0)
                            {
                                $dad_cd_data->update([
                                    'particular' => $value['file_no']." CD-".$request->bill_no." (".$request->cd_percentage." %) INV# ".$value['invoice_no'],
                                    'transaction_date' => $value['rdt'],
                                    'amount' => -$value['cd_amount'],
                                    'updated_by' => auth()->user()->id,
                                    'updated_at' => date('Y-m-d H:i:s')
                                ]);
                            }else{
                                $dad_cd_data->delete();
                            }
                        }else{
                            if($value['cd_amount'] > 0)
                            {
                                CmDad::create([
                                    'file_id' => $value['file_id'],
                                    'bank_id' => $value['bank_id'],
                                    'buyer_id' => $value['buyer_id'],
                                    'invoice_id' => $value['invoice_id'],
                                    'invoice_type' => $value['invoice_type'],
                                    'particular' => $value['file_no']." CD-".$request->bill_no." (".$request->cd_percentage." %) INV# ".$value['invoice_no'],
                                    'transaction_date' => $value['rdt'],
                                    'amount' => -$value['cd_amount'],
                                    'created_by' => auth()->user()->id,
                                    'created_at' => date('Y-m-d H:i:s')
                                ]);
                            }
                        }
                        //FCY
                        $dad_fcy_data = CmDad::where(['file_id'=>$value['file_id'],'bank_id'=>$value['bank_id'],'invoice_id' => $value['invoice_id'],
                        'invoice_type' => $value['invoice_type']])->where('particular','LIKE',"FCY-%")->first();
                        if($dad_fcy_data)
                        {
                            if($value['fcy_amount'] > 0)
                            {
                                $dad_fcy_data->update([
                                    'particular' => $value['file_no']." FCY-".$request->bill_no." (".$request->fcy_percentage." %) INV# ".$value['invoice_no'],
                                    'transaction_date' => $value['rdt'],
                                    'amount' => -$value['fcy_amount'],
                                    'updated_by' => auth()->user()->id,
                                    'updated_at' => date('Y-m-d H:i:s')
                                ]);
                            }else{
                                $dad_fcy_data->delete();
                            }
                        }else{
                            if($value['fcy_amount'] > 0)
                            {
                                CmDad::create([
                                    'file_id' => $value['file_id'],
                                    'bank_id' => $value['bank_id'],
                                    'buyer_id' => $value['buyer_id'],
                                    'invoice_id' => $value['invoice_id'],
                                    'invoice_type' => $value['invoice_type'],
                                    'particular' => $value['file_no']." FCY-".$request->bill_no." (".$request->fcy_percentage." %) INV# ".$value['invoice_no'],
                                    'transaction_date' => $value['rdt'],
                                    'amount' => -$value['fcy_amount'],
                                    'created_by' => auth()->user()->id,
                                    'created_at' => date('Y-m-d H:i:s')
                                ]);
                            }
                        }

                    }
                }
                $data['value'] = $bank_advice_master;
                $data['type'] = 'success';
                $data['message'] = "Data Has Been Updated Successfully";
            }else{
                $data['message'] = "Failed To Update Data";
            }

            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    public function show(int $id)
    {
        $data['type'] = 'error';
        try {
            $bank_advice_master = CmBankAdviceMaster::findOrFail($id);
            $bank_advice_child = CmBankAdviceChild::with('export_master','cm_file','bank')->where('cm_bank_advice_master_id',$id)->get();
            if($bank_advice_master && !$bank_advice_child->isEmpty())
            {
                $bill = (object)[];
                $bill->bank_advice_master_id = $bank_advice_master->id;
                $bill->bill_no              = $bank_advice_master->bank_bill_no;
                $bill->fc_percentage        = $bank_advice_master->fc_percentage;
                $bill->cd_percentage        = $bank_advice_master->cd_percentage;
                $bill->fcy_percentage        = $bank_advice_master->fcy_percentage;
                $bill->tax_rate             = $bank_advice_master->tax_rate;
                $bill->rmg_percentage       = $bank_advice_master->rmg_percentage;
                $bill->bl_date              = $bank_advice_master->bill_date;
                $bill->planning_master_id   = $bank_advice_master->payment_planning_master_id;
                $bill->dollar_rate          = $bank_advice_master->rate;
                $bill->total_invoice_value  = $bank_advice_master->total_invoice_value;
                $bill->total_rim_value      = $bank_advice_master->total_rim_value;
                $bill->total_fc_amount      = $bank_advice_master->total_fc_amount;
                $bill->total_cd_amount      = $bank_advice_master->total_cd_amount;
                $bill->total_fcy_amount      = $bank_advice_master->total_fcy_amount;
                $bill->total_tax_at_source  = $bank_advice_master->total_tax_at_source;
                $bill->total_rmg_fund       = $bank_advice_master->total_rmg_fund;
                $bill->total_fcc_charge     = $bank_advice_master->total_fcc_charge;
                $bill->total_dad_amount     = $bank_advice_master->total_dad_amount;
                $bill->total_discount_amount     = $bank_advice_master->total_discount_amount;
                $bill->total_interest_amount     = $bank_advice_master->total_interest_amount;
                $bill->invoice_list  = collect($bank_advice_child)->map(function($i) use ($bill){
                    $invoice = (object)[];
                    $invoice->bank_advice_child_id = $i->id;
                    $invoice->planning_child_id = $i->payment_planning_child_id;
                    $invoice->invoice_id = $i->export_master_id;
                    $invoice->invoice_type = 2;
                    $invoice->file_id = $i->file_id;
                    $invoice->file_no = $i->cm_file->file_no;
                    $invoice->bank = $i->bank->bank_name;
                    $invoice->bank_id = $i->bank_id;
                    $invoice->invoice_no = $i->export_master->invoice_no;
                    $invoice->invoice_value = number_format($i->invoice_value,2,'.','');
                    $invoice->rim_value = $i->rim_value;
                    $invoice->fc_amount = number_format($i->fc_amount,2,'.','');
                    $invoice->cd_amount = number_format($i->cd_amount,2,'.','');
                    $invoice->fcy_amount = number_format($i->fcy_amount,2,'.','');
                    $invoice->tax_at_source = number_format($i->tax_at_source,2,'.','');
                    $invoice->rmg_fund = number_format($i->rmg_fund,2,'.','');
                    $invoice->fcc_charge = number_format($i->fcc_charge,2,'.','');
                    $invoice->dad_amount = $i->dad_amount;
                    $invoice->discount_amount = $i->discount_amount;
                    $invoice->interest_amount = $i->interest_amount;
                    $invoice->interest_rate = $i->interest_rate;
                    $invoice->rate = $i->rate;
                    $invoice->rdt = $i->rdt;
                    $invoice->checked = true;
                    return $invoice;
                })->values();
                $bill->file_no = collect($bill->invoice_list)->first()->file_no;
                $bill->bank_name = collect($bill->invoice_list)->first()->bank;
                $data['bill'] = $bill;
                $data['type'] = 'success';
            }
        } catch (\Throwable $th) {
            $data['message'] = $th->getMessage();
        }

        return response()->json($data);
    }

    public function search_bank_advice_no(string $search_text)
    {
        $files = DB::table('mbmcomm.export_master')
        ->select('id','bank_bill_no')
        ->where('bank_bill_no',"LIKE","%{$search_text}%")
        ->orderBy('id','asc')
        ->groupBy('bank_bill_no')
        ->distinct()
        ->get();
        return response()->json($files);
    }

    public function bank_advice_invoice_list($bl_no)
    {
        $data['status'] = 'error';
        $invoices = DB::table('mbmcomm.cm_export_payment_planning_child as pc')
        ->leftjoin('mbmcomm.cm_export_payment_planning_master as pm','pc.cm_export_payment_planning_master_id','=','pm.id')
        ->leftjoin('mbmcomm.export_master as em','pc.export_master_id','=','em.id')
        ->leftjoin('cm_sales_contract as s', 'em.cm_sales_contract_id', '=', 's.id')
        ->leftJoin('mbmcomm.elc as elc', 'em.elc_id', '=', 'elc.id')
        ->leftJoin('cm_file as f','em.file_id','=','f.id')
        ->leftJoin('bank as lean_bnk', 's.lc_open_bank_id', '=', 'lean_bnk.id')
        ->leftJoin('bank as leanb', 'elc.lean_bank_id', '=', 'leanb.id')
        ->select('em.dad_lock_status','pc.id','pc.export_master_id as invoice_id','f.file_no','em.invoice_no','em.total_invoice_value','pc.realize_amount',
        'pc.fcc_amount', 'pm.fc_percantage',
         'pm.cd_percantage', 'pm.tax_at_source', 'pm.rmg_fund','em.bank_sub_date','pc.created_at','pm.currency_id','pm.id as planning_master_id',
         'em.file_id',DB::raw("COALESCE(lean_bnk.bank_name,leanb.bank_name) as bank_name"),
         'em.file_id',DB::raw("COALESCE(lean_bnk.short_code,leanb.short_code) as short_code"),
         DB::raw("COALESCE(s.lc_open_bank_id,elc.lean_bank_id) as bank_id"),'em.buyer_id')
        ->where([['em.bank_bill_no',$bl_no],['pc.dad_status',2]])
        ->whereNotNull('em.type')
        ->orderBy('em.bank_sub_date','asc')
        ->get();

        if(collect($invoices)->where('dad_lock_status',1)->count() > 0)
        {
            $data['bill'] = [];
            $data['message'] = implode(', ',collect($invoices)->where('dad_lock_status',1)->pluck('invoice_no')->all())." this invoices dad entry locked! Contact with your supervisor to unlock.";
            return response()->json($data);
        }

        $invoice_ids = collect($invoices)->pluck('invoice_id')->all();

        $discounts = DB::table('mbmcomm.cm_export_discounting_child as c')
        ->join('mbmcomm.cm_export_discounting_master as m','c.cm_export_discounting_master_id','m.id')
        ->selectRaw("c.export_master_id,c.discount_value,m.interest_rate")
        ->get()
        ->keyBy('export_master_id');

        $data = [];
        if(!$invoices->isEmpty())
        {
            $bill = (object)[];
            $bill->fc_percentage = collect($invoices)->first()->fc_percantage;
            $bill->cd_percentage = collect($invoices)->first()->cd_percantage;
            $bill->tax_rate = collect($invoices)->first()->tax_at_source;
            $bill->rmg_percentage      = collect($invoices)->first()->rmg_fund;
            $bill->bl_date       = date('Y-m-d');
            $bill->currency_id       = collect($invoices)->first()->currency_id;
            $bill->planning_master_id       = collect($invoices)->first()->planning_master_id;
            $bill->file_no       = collect($invoices)->first()->file_no;
            $bill->bank_name       = collect($invoices)->first()->bank_name;
            $bill->dollar_rate       = '';
            $bill->invoice_list  = collect($invoices)->map(function($i) use ($bill,$discounts){
                $invoice = (object)[];
                $invoice->planning_child_id = $i->id;
                $invoice->invoice_id = $i->invoice_id;
                $invoice->invoice_type = 2;
                $invoice->file_id = $i->file_id;
                $invoice->file_no = $i->file_no;
                $invoice->bank_id = $i->bank_id;
                $invoice->buyer_id = $i->buyer_id;
                $invoice->bank_name = $i->bank_name;
                $invoice->invoice_no = $i->invoice_no;
                $invoice->invoice_value = number_format($i->total_invoice_value,2,'.','');
                $invoice->rim_value = $i->realize_amount ? number_format($i->realize_amount,2,'.','') : $invoice->invoice_value;
                $invoice->fc_amount = number_format($invoice->rim_value * ($bill->fc_percentage/100),2,'.','');
                $invoice->cd_amount = number_format($invoice->rim_value * ($bill->cd_percentage/100),2,'.','');
                $invoice->fcy_amount = 0;
                $invoice->tax_at_source = number_format($invoice->invoice_value * ($bill->tax_rate/100),2,'.','');
                $invoice->rmg_fund = number_format($invoice->invoice_value * ($bill->rmg_percentage/100),2,'.','');
                $invoice->fcc_charge =  number_format($invoice->invoice_value - $invoice->rim_value,2,'.','');
                $invoice->dad_amount = number_format(($invoice->rim_value - ( $invoice->fc_amount +  $invoice->cd_amount + $invoice->fcy_amount)),2,'.','');
                $invoice->discount_amount = isset($discounts[$i->invoice_id]) ? $discounts[$i->invoice_id]->discount_value : 0;
                $invoice->interest_rate = isset($discounts[$i->invoice_id]) ? $discounts[$i->invoice_id]->interest_rate : 0;
                $invoice->interest_amount = 0;
                $invoice->discount_settlement_amount = 0;
                $invoice->stl_amount = 0;
                $invoice->bank_charge_amount = 0;
                $invoice->rate = '';
                $invoice->rdt = date('Y-m-d');
                $invoice->checked = false;
                return $invoice;
            })->values();
            $data['bill'] = $bill;
            $data['status'] = 'success';
        }else{
            $data['status'] = 'error';
        }
        return response()->json($data);
    }

    public function createChallanJournal($mId, $dId, $value, $request)
    {
        $data['type'] = 'success';
        DB::beginTransaction();
        try {
            $default_coa = accountDefaultSettings();

            $fileName = $value['file_no'];
            $unit_id = $this->financeService->file_info($value['file_id'])->hr_unit;
            $bank_accounts =  $this->financeService->bank_accounts($value['bank_id']);

            //1	= CD, 2=ERQ, 3=DAD,4=FCY,5=FDR,6=FCC,7=CD-NONDEG,8=NONE
            $bank_coa = !$bank_accounts->isEmpty() ? collect($bank_accounts)->where('unit_id',$unit_id)->sortBy('bat_id')->groupBy('bat_id')->map(function($q){
                return collect($q)->first();
            }) : [];


            $bank_accounts =  $this->financeService->bank_coa($value['bank_id'],$unit_id);
            $costCenter = $this->financeService->cost_center_by_unit_dept($unit_id, 56); // 56 = commercial department
            $bank_code = DB::table('bank')->where('id',$value['bank_id'])->value('short_code');
            $systemExchangeRates = $this->financeService->current_exchange_rate('USD');
            $exchangeRateId = $systemExchangeRates->id;
            $exchangeRate = $systemExchangeRates->tt_clean_rate;
            $bankName = $request->bank_name;
            if($costCenter == null){
                $data['type'] = 'error';
                $data['message'] = 'This Unit '.$unit_id.' and Department commercial cost center not found, Please contract Finance/IT team';
                return $data;
            }
            $costCenterId = $costCenter->id;
            
            $discount_loan_coa_id = $bank_accounts ? $bank_accounts->discount_acc_id : null;//Discount Loan
            $discount_int_coa_id = $bank_accounts ? $bank_accounts->discount_int_acc_id : null;//Discount Loan
            $stl_coa_id = $bank_accounts ? $bank_accounts->cash_security_acc_id : null;//Discount Loan
            $bce_coa_id = $default_coa['bce_acc_id'];//Discount Loan
            $discount_item = [];
            $discount_total_debit = $discount_total_credit = 0;
            $discount_gain = $discount_loss = 0;
            $discountJournalInfo['item_details'] = [
                [
                    'key' => 'Buyer',
                    'value' => $buyer[$value['buyer_id']]??''
                ],[
                    'key' => 'Bill No',
                    'value' => $request->bill_no
                ],[
                    'key' => 'Bank Name',
                    'value' => $bankName
                ],[
                    'key' => 'Invoice No',
                    'value' => $value['invoice_no']
                ],[
                    'key' => 'File No',
                    'value' => $fileName
                ],[
                    'key' => 'RATE',
                    'value' => $value['rate']
                ]
            ];
            
            
            $discount_settlement_amount = $value['discount_settlement_amount'];
            $interest_amount = number_format(($value['interest_amount']??0) * $value['rate'],2,'.','');
            $discount_settlement_amount = number_format($discount_settlement_amount * $value['rate'],2,'.','');

            
        
            // account journal
            $journalInfo = [];
            $buyer = DB::table('mr_buyer')->pluck('b_name','b_id')->toArray();
            $epp_value = number_format(($value['invoice_value'] - $value['rim_value']) * $value['rate'],2,'.','');
            $fc_value = number_format($value['fc_amount'] * $value['rate'],2,'.','') ?? 0;//ERQ

            $fcy_value = number_format($value['fcy_amount'] * $value['rate'],2,'.','') ?? 0;//FCY
            $tax_value = number_format($value['tax_at_source'],2,'.','') ?? 0;//AIT ON Export
            $rmg_value = number_format($value['rmg_fund'],2,'.','') ?? 0;//Central Fund
            $dad_value =  number_format($value['dad_amount'] * $value['rate'],2,'.','') ?? 0;
            $fcc_value =  number_format($value['fcc_charge'] * $value['rate'],2,'.','') ?? 0;
            $stl_value =  number_format($value['stl_amount'] * $value['rate'],2,'.','') ?? 0;
            $bank_charge_value =  number_format($value['bank_charge_amount'] * $value['rate'],2,'.','') ?? 0;


            $cd_value = number_format(($value['cd_amount'] * $value['rate']),2,'.','') ?? 0;//CD
            // $discount_value = number_format(($value['discount_amount'] * $value['rate']),2,'.','') ?? 0;
            $journalInfo['debit_account_id'] = coa_info('10208020102')->id??'';
            $journalInfo['credit_account_id'] = $default_coa['trade_rcv_exp_acc_id'];//Trade Receivable Export
            $journalInfo['ait_on_export'] = $default_coa['ait_exp_acc_id'];//AIT On Export
            $journalInfo['central_fund'] = $bank_accounts ? $bank_accounts->cf_acc_id : null;//Central Fund
            $journalInfo['fcc_charge'] = $bank_accounts ? $bank_accounts->fcc_acc_id : null;//FCC CHARGE
            $journalInfo['epp'] = $bank_accounts ? $bank_accounts->epp_acc_id : null;//FCC CHARGE

            $journalInfo['details_id'] = $dId;
            $journalInfo['name'] = 'Bank Advice';
            $journalInfo['des'] = 'TRE to Bank';
            

            
            $journalInfo['item_details'] = [
                [
                    'key' => 'Buyer',
                    'value' => $buyer[$value['buyer_id']]??''
                ],[
                    'key' => 'Bill No',
                    'value' => $request->bill_no
                ],[
                    'key' => 'Bank Name',
                    'value' => $bankName
                ],[
                    'key' => 'Invoice No',
                    'value' => $value['invoice_no']
                ],[
                    'key' => 'File No',
                    'value' => $fileName
                ],[
                    'key' => 'RDT',
                    'value' => date('d-M-y',strtotime($value['rdt']))
                ],[
                    'key' => 'RATE',
                    'value' => $value['rate']
                ]
            ];

            // $this->issueJournal($journalInfo);
            
            // $total_amount = number_format($journalInfo['price'] * $exchangeRate, 2, '.', '');

            $item_data = [];

            $total_amount = 0;

            $bank_amount = $discount_settlement_amount+$interest_amount+$bank_charge_value;
      
            if($bank_amount > 0)
            {
                if(isset($bank_coa[3]) && !empty($bank_coa[3]))
                {
                    array_push($item_data, [
                        'cost_centre_id' => $costCenterId,
                        'chart_of_account_id' => $bank_coa[3]->chart_of_account_id,
                        'debit' => $bank_amount,
                        'credit' => 0,
                        'narration' => 'Bank debit under ref no. '.$request->bill_no.' Invno# '.$value['invoice_no'].', value $'.(($value['discount_settlement_amount']??0)+($value['interest_amount']??0)+($value['bank_charge_amount']??0)).'*'.$value['rate'].' Bank: '.$bank_code,
                        'type' => 'mbmcomm.cm_bank_advice_child',
                        'source' => $dId,
                    ]);
                    $total_amount += $bank_amount;
                    $journalInfo['item_details'][] = ['key'=> 'DISCOUNT SETTLEMENT AMOUNT','value'=>'USD '. ($value['discount_settlement_amount'] ?? 0)];
                    $journalInfo['item_details'][] = ['key'=> 'INTEREST AMOUNT','value'=>'USD '. ($value['interest_amount']??0)];
                }else{
                    $data['type'] = 'error';
                    $data['message'] = 'Bank Account Missing';
                    return $data;
                }
            }

            if($fcc_value > 0)
            {
                if(!empty($journalInfo['fcc_charge']))
                {
                    array_push($item_data, [
                        'cost_centre_id' => $costCenterId,
                        'chart_of_account_id' => $journalInfo['fcc_charge'],
                        'debit' => $fcc_value,
                        'credit' => 0,
                        'narration' => 'Transfer to FCC charge account from RIM value $'.$value['invoice_value'].'@'.$value['rate'].',Fno: '.$fileName.', Invno# '.$value['invoice_no'].', Bank: '.$bank_code,
                        'type' => 'mbmcomm.cm_bank_advice_child',
                        'source' => $journalInfo['details_id'],
                    ]);
                    $total_amount += $fcc_value;
                    $journalInfo['item_details'][] = ['key'=> 'FCC CHARGE AMOUNT','value'=>'USD '. $value['fcc_charge']];
                }else{
                    $data['type'] = 'error';
                    $data['message'] = 'FCC Charge Account Missing';
                    return $data;
                }

            }

            if($cd_value > 0)
            {
                if(isset($bank_coa[1]) && !empty($bank_coa[1]))
                {
                    array_push($item_data, [
                        'cost_centre_id' => $costCenterId,
                        'chart_of_account_id' => $bank_coa[1]->chart_of_account_id,
                        'debit' => $cd_value,
                        'credit' => 0,
                        'narration' => 'Transfer to CD account from RIM value $'.$value['invoice_value'].'@'.$value['rate'].',Fno: '.$fileName.', Invno# '.$value['invoice_no'].', Bank: '.$bank_code,
                        'type' => 'mbmcomm.cm_bank_advice_child',
                        'source' => $journalInfo['details_id'],
                    ]);
                    $total_amount += $cd_value;
                    $journalInfo['item_details'][] = ['key'=> 'CD AMOUNT','value'=>'USD '. $value['cd_amount']];
                }else{
                    $data['type'] = 'error';
                    $data['message'] = 'CD Account Missing';
                    return $data;
                }

            }
            if($fcy_value > 0)
            {
                if(isset($bank_coa[4]) && !empty($bank_coa[4]))
                {
                    array_push($item_data, [
                        'cost_centre_id' => $costCenterId,
                        'chart_of_account_id' => $bank_coa[4]->chart_of_account_id,
                        'debit' => $fcy_value,
                        'credit' => 0,
                        'narration' => 'Transfer to FCY account from RIM value $'.$value['invoice_value'].'@'.$value['rate'].',Fno: '.$fileName.', Invno# '.$value['invoice_no'].', Bank: '.$bank_code,
                        'type' => 'mbmcomm.cm_bank_advice_child',
                        'source' => $journalInfo['details_id'],
                    ]);
                    $total_amount += $fcy_value;
                    $journalInfo['item_details'][] = ['key'=> 'FCY AMOUNT','value'=>'USD '. $value['fcy_amount']];
                }else{
                    $data['type'] = 'error';
                    $data['message'] = 'FCY Account Missing';
                    return $data;
                }

            }
            if($fc_value > 0)
            {
                if(isset($bank_coa[2]) && !empty($bank_coa[2]))
                {
                    array_push($item_data, [
                        'cost_centre_id' => $costCenterId,
                        'chart_of_account_id' => $bank_coa[2]->chart_of_account_id,
                        'debit' => $fc_value,
                        'credit' => 0,
                        'narration' => 'Transfer to ERQ account from RIM value $'.$value['invoice_value'].'@'.$value['rate'].',Fno: '.$fileName.', Invno# '.$value['invoice_no'].', Bank: '.$bank_code,
                        'type' => 'mbmcomm.cm_bank_advice_child',
                        'source' => $journalInfo['details_id'],
                    ]);
                    $total_amount += $fc_value;
                    $journalInfo['item_details'][] = ['key'=> 'FC AMOUNT','value'=>'USD '. $value['fc_amount']];
                }else{
                    $data['type'] = 'error';
                    $data['message'] = 'ERQ Account Missing';
                    return $data;
                }
            }

            if($dad_value > 0)
            {
                if(isset($bank_coa[3]) && !empty($bank_coa[3]))
                {
                    array_push($item_data, [
                        'cost_centre_id' => $costCenterId,
                        'chart_of_account_id' => $bank_coa[3]->chart_of_account_id,
                        'debit' => $dad_value,
                        'credit' => 0,
                        'narration' => 'Transfer to DAD account from RIM value $'.$value['invoice_value'].'@'.$value['rate'].',Fno: '.$fileName.', Invno# '.$value['invoice_no'].', Bank: '.$bank_code,
                        'type' => 'mbmcomm.cm_bank_advice_child',
                        'source' => $journalInfo['details_id'],
                    ]);
                    $total_amount += $dad_value;
                    $journalInfo['item_details'][] = ['key'=> 'DAD AMOUNT','value'=>'USD '. $value['dad_amount']];
                }else{
                    $data['type'] = 'error';
                    $data['message'] = 'DAD Account Missing';
                    return $data;
                }
            }
            if($stl_value > 0)
            {
                if(!empty($stl_coa_id))
                {
                    array_push($item_data, [
                        'cost_centre_id' => $costCenterId,
                        'chart_of_account_id' => $stl_coa_id,
                        'debit' => $stl_value,
                        'credit' => 0,
                        'narration' => 'Transfer to stl account from RIM value $'.$value['invoice_value'].'@'.$value['rate'].',Fno: '.$fileName.', Invno# '.$value['invoice_no'].', Bank: '.$bank_code,
                        'type' => 'mbmcomm.cm_bank_advice_child',
                        'source' => $journalInfo['details_id'],
                    ]);
                    $total_amount += $stl_value;
                    $journalInfo['item_details'][] = ['key'=> 'STL AMOUNT','value'=>'USD '. $value['stl_amount']];
                }else{
                    $data['type'] = 'error';
                    $data['message'] = 'STL Account Missing';
                    return $data;
                }
            }

            $journalInfo['item_details'][] = ['key'=> 'TOTAL','value'=> number_format($total_amount,2,'.','')];
            $json_details = $journalInfo['item_details'];

            $invoice_receivable = Entry::with('exchangeRate')->where([['source_point','TRE to RE'],['subject_id',$value['invoice_id']],['unit_id','<>',21]])->where('debit','>',0)->orderByDesc('id')->first();

            if($invoice_receivable)
            {
                $exhange_rate = collect(json_decode($invoice_receivable->exchangeRate->rates))->all()[2]->tt_clean_rate ?? collect(json_decode($invoice_receivable->exchangeRate->rates))->all()[2]->selling_rate;
                $invoice_receivable_amount = $invoice_receivable ? $invoice_receivable['debit'] : 0;
                array_push($item_data, [
                    'cost_centre_id' => $costCenterId,
                    'chart_of_account_id' => $journalInfo['credit_account_id'],
                    'debit' => 0,
                    'credit' => $invoice_receivable_amount,
                    'narration' => 'Payment received from '.$buyer[$value['buyer_id']].' invoice value $'.$value['invoice_value'].'@'.$exhange_rate.',Fno: '.$fileName.', Invno# '.$value['invoice_no'].', Bank: '.$bank_code,
                    'type' => 'mbmcomm.cm_bank_advice_child',
                    'source' => $journalInfo['details_id']
                ]);
            }else{
                $data['type'] = 'error';
                $data['message'] = 'Buyer Receivable Journal Missing';
                return $data;
            }

            $gain = $loss = 0;

            if($total_amount > $invoice_receivable_amount)
            {
                $gain = number_format($total_amount - $invoice_receivable_amount,2,'.','');
            }elseif($total_amount < $invoice_receivable_amount){
                $loss = number_format($invoice_receivable_amount - $total_amount ,2,'.','');
            }


            if($default_coa['currency_gain_loss_account'] && ($gain > 0 || $loss > 0))
            {
                array_push($item_data, [
                    'cost_centre_id' => $costCenterId,
                    'chart_of_account_id' => $default_coa['currency_gain_loss_account'],
                    'debit' => $loss > 0 ? $loss : 0,
                    'credit' => $gain > 0 ? $gain : 0,
                    'narration' => 'Exchange '. ($gain > 0 ? 'gain' : 'loss').' for invoice value: $'.$value['invoice_value'].', Fno: '.$fileName.', Invno# '.$value['invoice_no'].', Bank: '.$bank_code,
                    'type' => 'mbmcomm.cm_bank_advice_child',
                    'source' => $journalInfo['details_id']
                ]);
            }

            // dd($exchangeRateId,$exchangeRate,collect(json_decode($invoice_receivable->exchangeRate['rates']))->all()[2]);

            $json_data = (object)[
                'source_point' => $journalInfo['des'],
                'show_json_data' => 1,
                'details' => $json_details,
                'subject_id' => $journalInfo['details_id'],
                'subject_type' => 'mbmcomm.cm_bank_advice_master',
                'unit_id'=>$unit_id
            ];

            $debitSum = number_format(collect($item_data)->sum('debit'), 2, '.', '');
            $creditSum = number_format(collect($item_data)->sum('credit'), 2, '.', '');

            // dd($debitSum,$creditSum,$item_data);

            if ($debitSum != $creditSum) {
                $data['type'] = 'error';
                $data['message'] = 'Journal debit and credit balance mismatch';
                return $data;
            }

            $result = $this->financeService->saveLedgerEntries(5, date('Y-m-d H:i:s',strtotime($value['rdt'])), 1, '', $journalInfo['name'], $item_data, $exchangeRateId, 0, 0, 0, ($costCenter ? $costCenter->company_id : 0), $json_data);
            if($result['success'] == true)
            {
                $dollar_rate_diff = 0;
                if((float)($value['discount_settlement_amount'] ?? 0) > 0)
                {
                    $invoice_discount = EntryItem::with('entry.exchangeRate')->where([['source',$value['invoice_id']],['type','export_dicount_loan'],['chart_of_account_id',$discount_loan_coa_id]])->orderByDesc('id')->first();
                    if($invoice_discount)
                    {
                        $invoice_discount_amount = $invoice_discount->amount;
                        $discount_exchange_rate = collect(json_decode($invoice_discount->entry->exchangeRate->rates))->all()[2]->tt_clean_rate ?? collect(json_decode($invoice_discount->entry->exchangeRate->rates))->all()[2]->selling_rate;//2=USD
                        $discount_amount = number_format($value['discount_settlement_amount'] * $discount_exchange_rate,2,'.','');
                        array_push($discount_item, [
                            'cost_centre_id' => $costCenterId,
                            'chart_of_account_id' => $discount_loan_coa_id,
                            'debit' => $discount_amount,
                            'credit' => 0,
                            'narration' => 'Discount loan settlement under ref no. '.$request->bill_no.' Invno# '.$value['invoice_no'].'; Invoice value: $'.$value['invoice_value'].', Amount of $'.$value['discount_amount'].'*'.$discount_exchange_rate,
                            'type' => 'mbmcomm.cm_bank_advice_child',
                            'source' => $dId,
                        ]);
                        $discount_total_debit += $discount_amount;
                        $discountJournalInfo['item_details'][] = ['key'=> 'DISCOUNT LOAN INTEREST AMOUNT','value'=> 'USD '.$value['discount_settlement_amount']];
                        $dollar_rate_diff = $discount_exchange_rate - $value['rate'];
                    
                        // if($dollar_rate_diff > 0)
                        // {
                        //     $discount_gain = number_format($dollar_rate_diff * $value['discount_settlement_amount'],2,'.','');
                        //     $discount_total_credit += $discount_gain;
                        // }else{
                        //     $discount_loss = number_format(abs($dollar_rate_diff) * $value['discount_settlement_amount'],2,'.','');
                        //     $discount_total_debit += $discount_loss;
                        // }
                    }
                }
                if((float)($value['interest_amount'] ?? 0) > 0)
                {
                    if($discount_int_coa_id)
                    {
                        array_push($discount_item, [
                            'cost_centre_id' => $costCenterId,
                            'chart_of_account_id' => $discount_int_coa_id,
                            'debit' => $interest_amount,
                            'credit' => 0,
                            'narration' => 'Interest on Discount loan settlement under ref no. '.$request->bill_no.' Invno# '.$value['invoice_no'].'; Invoice value: $'.$value['invoice_value'].', Amount of $'.$value['interest_amount'].'*'.$value['rate'],
                            'type' => 'mbmcomm.cm_bank_advice_child',
                            'source' => $dId,
                        ]);
                        $discount_total_debit += $interest_amount;
                        $discountJournalInfo['item_details'][] = ['key'=> 'DISCOUNT LOAN INTEREST AMOUNT','value'=> 'USD '.$value['interest_amount']];
                    }else{
                        $data['type'] = 'error';
                        $data['message'] = 'Interest Account Missing';
                        return $data;
                    }
                }
                $bank_amount  = 0;
                if($discount_settlement_amount > 0 || $value['interest_amount'] > 0)
                {
                    if(isset($bank_coa[3]) && !empty($bank_coa[3]))
                    {
                        $bank_amount = $discount_settlement_amount + $interest_amount;
                        array_push($discount_item, [
                            'cost_centre_id' => $costCenterId,
                            'chart_of_account_id' => $bank_coa[3]->chart_of_account_id,
                            'debit' => 0,
                            'credit' => $bank_amount,
                            'narration' => ($discount_settlement_amount > 0 ? 'Discount loan settlement' : 'Discount loan interest paid ' ).'under ref no. '.$request->bill_no.' Invno# '.$value['invoice_no'].', value $'.(($value['discount_settlement_amount']??0)+($value['interest_amount']??0)).'*'.$value['rate'].' Bank: '.$bank_code,
                            'type' => 'mbmcomm.cm_bank_advice_child',
                            'source' => $dId,
                        ]);
                        $discount_total_credit += $bank_amount;
                    }else{
                        $data['type'] = 'error';
                        $data['message'] = 'Bank Account Missing';
                        return $data;
                    }
                }
                
                if($dollar_rate_diff > 0)
                {
                    $discount_gain = number_format($discount_total_debit - $bank_amount,2,'.','');
                    $discount_total_credit += $discount_gain;
                }else{
                    $discount_loss = number_format($bank_amount - $discount_total_debit,2,'.','');
                    $discount_total_debit += $discount_loss;
                }
                
                if($default_coa['currency_gain_loss_account'] && ($discount_gain > 0 || $discount_loss > 0))
                {
                    array_push($discount_item, [
                        'cost_centre_id' => $costCenterId,
                        'chart_of_account_id' => $default_coa['currency_gain_loss_account'],
                        'debit' => $discount_loss > 0 ? $discount_loss : 0,
                        'credit' => $discount_gain > 0 ? $discount_gain : 0,
                        'narration' => 'Exchange '. ($discount_gain > 0 ? 'gain' : 'loss').' for invoice value: $'.$value['invoice_value'].', Fno: '.$fileName.', Invno# '.$value['invoice_no'].', Bank: '.$bank_code,
                        'type' => 'mbmcomm.cm_bank_advice_child',
                        'source' => $dId
                    ]);
                }
                $discount_json_data = (object)[
                    'source_point' => 'Discount Loan Settlement',
                    'show_json_data' => 1,
                    'details' => $discountJournalInfo['item_details'],
                    'subject_id' => $dId,
                    'subject_type' => 'mbmcomm.cm_bank_advice_child',
                    'unit_id'=>$unit_id
                ];
               
                if (number_format($discount_total_debit,2,'.','') != number_format($discount_total_credit,2,'.','')) {
                    //  dd($discount_total_debit,$discount_total_credit,$discount_item);
                    $data['type'] = 'error';
                    $data['message'] = 'Discount journal debit and credit balance mismatch';
                    return $data;
                }
            
                if($discount_settlement_amount > 0 || $value['interest_amount'] > 0)
                {
                    $discount_journal = $this->financeService->saveLedgerEntries(5, date('Y-m-d H:i:s',strtotime($value['rdt'])), 1, '','Discount Loan Settlement', $discount_item, $exchangeRateId, 0, 0, 0, ($costCenter ? $costCenter->company_id : 0), $discount_json_data);
                    if($discount_journal['success'] == false)
                    {
                        $data['type'] = 'error';
                        $data['message'] = 'Discount journal creation failed';
                        return $data;
                    }
                }
                if($rmg_value > 0 || $tax_value > 0 || $bank_charge_value){
                    $item_data = [];
                    $total_amount = 0;
                    $total_debit_amount = $total_credit_amount = 0;
                    $journalInfo['item_details'] = [
                        [
                            'key' => 'Buyer',
                            'value' => $buyer[$value['buyer_id']]??''
                        ],[
                            'key' => 'Bill No',
                            'value' => $request->bill_no
                        ],[
                            'key' => 'Bank Name',
                            'value' => $bankName
                        ],[
                            'key' => 'Invoice No',
                            'value' => $value['invoice_no']
                        ],[
                            'key' => 'File No',
                            'value' => $fileName
                        ],[
                            'key' => 'RDT',
                            'value' => date('d-M-y',strtotime($value['rdt']))
                        ],[
                            'key' => 'RATE',
                            'value' => $value['rate']
                        ]
                    ];
                    if($bank_charge_value > 0 && $bce_coa_id)
                    {
                        array_push($item_data, [
                            'cost_centre_id' => $costCenterId,
                            'chart_of_account_id' => $bce_coa_id,
                            'debit' => $bank_charge_value,
                            'credit' => 0,
                            'narration' => 'Bank charge export value $'.$value['bank_charge_amount'].'@'.$value['rate'].',Fno: '.$fileName.', Invno# '.$value['invoice_no'].', Bank: '.$bank_code,
                            'type' => 'mbmcomm.cm_bank_advice_child',
                            'source' => $journalInfo['details_id'],
                        ]);
                        array_push($item_data, [
                            'cost_centre_id' => $costCenterId,
                            'chart_of_account_id' => $bank_coa[3]->chart_of_account_id,
                            'debit' => 0,
                            'credit' => $bank_charge_value,
                            'narration' => 'Bank credit for bank charge export value $'.$value['bank_charge_amount'].'@'.$value['rate'].',Fno: '.$fileName.', Invno# '.$value['invoice_no'].', Bank: '.$bank_code,
                            'type' => 'mbmcomm.cm_bank_advice_child',
                            'source' => $journalInfo['details_id'],
                        ]);
                        $total_debit_amount += $bank_charge_value;
                        $total_credit_amount += $bank_charge_value;
                        $journalInfo['item_details'][] = ['key'=> 'BANK CHARGE EXPORT','value'=>'USD '.$value['bank_charge_amount']];
                    }
                    if($rmg_value > 0 && $journalInfo['central_fund'])
                    {
                        array_push($item_data, [
                            'cost_centre_id' => $costCenterId,
                            'chart_of_account_id' => $journalInfo['central_fund'],
                            'debit' => $rmg_value,
                            'credit' => 0,
                            'narration' => $request->rmg_percentage.'% invoice value $'.$value['invoice_value'].'@'.$value['rate'].',Fno: '.$fileName.', Invno# '.$value['invoice_no'].', Bank: '.$bank_code,
                            'type' => 'mbmcomm.cm_bank_advice_child',
                            'source' => $journalInfo['details_id'],
                        ]);
                        $total_amount += $rmg_value;
                        $total_debit_amount += $rmg_value;
                        $journalInfo['item_details'][] = ['key'=> 'CENTRAL FUND','value'=>'BDT '. $rmg_value];
                    }
                    if($tax_value > 0 && $journalInfo['ait_on_export'])
                    {
                        array_push($item_data, [
                            'cost_centre_id' => $costCenterId,
                            'chart_of_account_id' => $journalInfo['ait_on_export'],
                            'debit' => $tax_value,
                            'credit' => 0,
                            'narration' => $request->tax_rate.'% invoice value $'.$value['invoice_value'].'@'.$value['rate'].',Fno: '.$fileName.', Invno# '.$value['invoice_no'].', Bank: '.$bank_code,
                            'type' => 'mbmcomm.cm_bank_advice_child',
                            'source' => $journalInfo['details_id'],
                        ]);
                        $total_amount += $tax_value;
                        $total_debit_amount += $tax_value;
                        $journalInfo['item_details'][] = ['key'=> 'TAX AT SOURCE','value'=>'BDT '. $tax_value];
                    }
                    if(isset($bank_coa[1]))
                    {
                        array_push($item_data, [
                            'cost_centre_id' => $costCenterId,
                            'chart_of_account_id' => $bank_coa[1]->chart_of_account_id,
                            'debit' => 0,
                            'credit' => $total_amount,
                            'narration' => 'Settlement from CD account invoice value $'.$value['invoice_value'].'@'.$value['rate'].',Fno: '.$fileName.', Invno# '.$value['invoice_no'].', Bank: '.$bank_code,
                            'type' => 'mbmcomm.cm_bank_advice_child',
                            'source' => $journalInfo['details_id'],
                        ]);
                        $total_credit_amount += $total_amount;
                        $journalInfo['item_details'][] = ['key'=> 'CD AMOUNT','value'=>'BDT '. $total_amount];
                    }

                    $json_data = (object)[
                        'source_point' => 'Bank Advice RMG & Tax',
                        'show_json_data' => 1,
                        'details' => $json_details,
                        'subject_id' => $journalInfo['details_id'],
                        'subject_type' => 'mbmcomm.cm_bank_advice_master',
                        'unit_id'=>$unit_id
                    ];
                    $debitSum = number_format($total_debit_amount, 2, '.', '');
                    $creditSum = number_format($total_credit_amount, 2, '.', '');
                    // dd($debitSum,$creditSum,$item_data);
                    if ($debitSum != $creditSum) {
                        $data['type'] = 'error';
                        $data['message'] = 'RMG & Tax Journal debit and credit balance mismatch';
                        return $data;
                    }

                    $tax_journal = $this->financeService->saveLedgerEntries(5, date('Y-m-d H:i:s',strtotime($value['rdt'])), 1, '', 'Bank Advice RMG & Tax', $item_data, $exchangeRateId, 0, 0, 0, ($costCenter ? $costCenter->company_id : 0), $json_data);
                }

                $buyer_ledger = (object)[
                    'supplier_id' => $value['buyer_id'],
                    'date' => $value['rdt'],
                    'debit' => 0,
                    'credit' => number_format($invoice_receivable_amount,2,'.',''),
                    'payment_type' => 'bank-transfer',
                    'payment_details' => 'Trade Receivable',
                    'notes' => $value['invoice_no']." trade receivable credit",
                    'bank_account_id' => 0,
                    'supplier_payment_id' => 0,
                    'exchange_rate_id' =>  $exchangeRateId,
                    'supplier_type'=> 9, //buyer
                    'entry_id' => $result['entry']->id
                ];
                $this->financeService->saveSupplierLedger($buyer_ledger,9);//8=Buyer In Supplier Ledger Table Supplier Type
                $data['message'] = 'Successfully journal created';

                DB::commit();
            }else{
                DB::rollBack();
                $data['message'] = $result['message'];
            }
        } catch (\Exception $e) {
            DB::rollBack();
            $data['type'] = 'error';
            $data['message'] = $e->getMessage();
        }
        return $data;
    }
}
