<?php

namespace App\Console\Commands;

use App\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\PmsModels\Accounts\Entry;
use App\Services\Finance\FinanceService;
use App\Models\PmsModels\Accounts\EntryItem;
use App\Models\PmsModels\Accounts\EntryType;
use App\Models\PmsModels\Accounts\CostCentre;
use App\Models\PmsModels\Accounts\FiscalYear;

class SupplierLoan extends Command
{

    protected $financeService;
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'supplier:loan';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Supplier Upas Loan Journal Entry';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct(FinanceService $financeService)
    {
        parent::__construct();
        $this->financeService = $financeService;
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $supplier_loans = DB::table('mbmcomm.cm_bank_acceptance_imp as acc')
        ->select('acc.*','s.sup_id',
        's.sup_name','s.sup_code','s.payable_account_id','btb.file_id','btb.lc_number','btb.lc_type_id','btb.company_id',
        'btb.bank_id','l.lc_type_name',
        DB::raw("(REPLACE(FORMAT(IFNULL(acc.value,0), 2), ',', '')) AS value"))
        ->join('mbmcomm.btb_master as btb','acc.btb_master_id','=','btb.id')
        ->leftJoin('mbmcomm.setup_lc_type as l','btb.lc_type_id','=','l.id')
        ->join('mr_supplier as s','btb.mr_supplier_id','=','s.sup_id')
        ->where('acc.supplier_due_date','<=',date('Y-m-d'))
        ->whereIn('btb.lc_type_id',[3,6])
        ->where('acc.loan_journal_status','<>',1)
        ->whereNotNull('acc.dad_date')
        ->get();

        DB::beginTransaction();
        try {
            if(!$supplier_loans->isEmpty())
            {
                $exchange_rate = $this->financeService->current_exchange_rate('USD');
                foreach ($supplier_loans as $loan) {
                    $flag = true;
                    if($loan->lc_type_id == 6 && ($loan->days == $loan->mix_period))
                    {
                        $flag = false;
                    }
                    if($flag)
                    {
                        $import_master = implode(', ',DB::table('mbmcomm.import_master')->where('cm_bank_acpt_id',$loan->id)->pluck('transp_doc_no1')->toArray());
                        $file_info = $this->financeService->file_info($loan->file_id);
                        $cost_center = $this->financeService->cost_center_by_unit_dept($file_info->hr_unit,56);//56=Commercial Department
                        $bank_accounts =  $this->financeService->bank_coa($loan->bank_id,$file_info->hr_unit);
                        $bank_coa_account = $bank_accounts ? $bank_accounts->upas_acc_id : null;//HSBC UPAS
                        if($bank_coa_account && $loan->payable_account_id)
                        {
                            DB::table('mbmcomm.cm_bank_acceptance_imp')->where('id',$loan->id)->update(['loan_journal_status'=>1]);
                            $total_amount = number_format($loan->value * $exchange_rate->buying_rate,2,'.','');
                            $json_data = (object)[
                                'source_point' => 'SUPPLIER PAYMENT & LOAN CREATION',
                                'show_json_data' => 1,
                                'details' => [
                                    ['key'=> 'ILC NO.','value'=> $loan->lc_number],
                                    ['key'=> 'TYPE','value'=> $loan->lc_type_name],
                                    ['key'=> 'B/L NO.','value'=> $import_master],
                                    ['key'=> 'SUPPLIER','value'=> $loan->sup_name.' ['.$loan->sup_code.']'],
                                    ['key'=> 'AMOUNT','value'=> $total_amount],
                                    ['key'=> 'SUPPLIER DUE DATE','value'=> date('d-M-Y',strtotime($loan->supplier_due_date))],
                                    ['key'=> 'SUPPLIER PAYMENT & LOAN CREATION','value'=> 'YES'],
                                ],
                                'subject_id' => $loan->id,
                                'subject_type' => 'supplier_payment_loan_creation',
                            ];

                            $item_data = [];
                            if($loan->payable_account_id && $bank_coa_account)
                            {
                                array_push($item_data, [
                                    'cost_centre_id' => $cost_center ? $cost_center->id : null,
                                    'chart_of_account_id' => $loan->payable_account_id,
                                    'debit' => $total_amount,
                                    'credit' => 0,
                                    'narration' => 'ILC NO.::'.$loan->lc_number.' '.$loan->lc_type_name.'  Supplier::'.$loan->sup_name.' ['.$loan->sup_code.']',
                                    'type' => 'supplier_payment_loan_creation',
                                    'source' => $loan->id
                                ]);
                                array_push($item_data, [
                                    'cost_centre_id' => $cost_center ? $cost_center->id : null,
                                    'chart_of_account_id' => $bank_coa_account,
                                    'debit' => 0,
                                    'credit' => $total_amount,
                                    'narration' => 'ILC NO.::'.$loan->lc_number.' '.$loan->lc_type_name.' B/L NO :: '. $import_master,
                                    'type' => 'supplier_payment_loan_creation',
                                    'source' => $loan->id,
                                ]);

                                $entry_type_id = 5;
                                $datetime = date('Y-m-d H:i:s');
                                $tag_id = 1;
                                $number = '';
                                $notes = 'SPLC';
                                $items = $item_data;
                                $exchange_rate_id = $exchange_rate->id;
                                $is_advance = 0;
                                $advance_category_id = 0;
                                $is_manual = 0;
                                $company_id = $cost_center ? $cost_center->company_id : 0;
                                $entryType = EntryType::findOrFail($entry_type_id);
                                $fiscalYear = FiscalYear::whereDoesntHave('fromFiscalYearClosing', function($query) use($company_id){
                                    return $query->where('company_id', $company_id);
                                })
                                ->first();
                                $code = entryUniqueCode(strlen($entryType->prefix)+12, $entryType->prefix.'-'.date('ymd', strtotime($datetime)).'-', 'pms.entries', 'code');

                                $entry = Entry::create([
                                    'code' => $code,
                                    'fiscal_year_id' => $fiscalYear->id,
                                    'entry_type_id' => $entryType->id,
                                    'tag_id' => $tag_id,
                                    'number' => (empty($number) ? $code : $number),
                                    'date' => date('Y-m-d', strtotime($datetime)),
                                    'time' => date('H:i:s', strtotime($datetime)),
                                    'exchange_rate_id' => $exchange_rate_id,
                                    'debit' => collect($items)->sum('debit'),
                                    'credit' => collect($items)->sum('credit'),
                                    'is_advance' => $is_advance,
                                    'advance_category_id' => $advance_category_id,
                                    'notes' => (empty($notes) ? $code : $notes),
                                    'is_manual' => $is_manual,
                                    'subject_id' => $json_data->subject_id,
                                    'subject_type' => $json_data->subject_type,
                                    'source_point' => $json_data->source_point,
                                    'show_json_data' => $json_data->show_json_data,
                                    'json_details' => $json_data->details
                                ]);

                                // reviewStatus($entry, true);
                                $unit_id = NULL;
                                foreach($items as $key => $item){
                                    if(isset($item['cost_centre_id'])){
                                        $unit_id = CostCentre::find($item['cost_centre_id'])->hr_unit_id;
                                    }
                                    if($item['debit'] > 0 || $item['credit'] > 0){
                                        EntryItem::create([
                                            'entry_id' => $entry->id,
                                            'cost_centre_id' => isset($item['cost_centre_id']) ? $item['cost_centre_id'] : 0,
                                            'chart_of_account_id' => $item['chart_of_account_id'],
                                            'amount' => ($item['debit'] > 0 ? $item['debit'] : $item['credit']),
                                            'debit_credit' => ($item['debit'] > 0 ? 'D' : 'C'),
                                            'narration' => isset($item['narration']) ? $item['narration'] : '',
                                            'type' => isset($item['type']) ? $item['type'] : '',
                                            'source' => isset($item['source']) ? $item['source'] : '',
                                            'unit_id' => $unit_id
                                        ]);
                                    }
                                }

                                Entry::where('id', $entry->id)->update([
                                    'unit_id' => $unit_id
                                ]);

                                if($entry)
                                {
                                    $supplier_ledger = (object)[
                                        'supplier_id' => $loan->sup_id,
                                        'date' => date('Y-m-d'),
                                        'debit' => $total_amount,
                                        'credit' => 0,
                                        'payment_type' => 'bank-transfer',
                                        'payment_details' => 'Supplier Payment & Loan Creation',
                                        'notes' =>  'Supplier Payment & Loan Creation ILC NO.::'.$loan->lc_number.' B/L NO :: '. $import_master,
                                        'bank_account_id' => $bank_coa_account,
                                        'supplier_payment_id' => 0,
                                        'exchange_rate_id' =>  $exchange_rate->id,
                                        'supplier_type'=>1,
                                    ];
                                    $this->financeService->saveSupplierLedger($supplier_ledger,1);
                                }else{
                                    $message = "BL No $import_master failed to create loan journal Time ".date('Y-m-d H:i:s');
                                    $history = json_encode([]);
                                    DB::table('error')->insert([
                                        'msg' => $message,
                                        'history' => $history
                                    ]);
                                }
                            }else{
                                $message = "BL No $import_master failed to create loan journal Time ".date('Y-m-d H:i:s');
                                    $history = json_encode([]);
                                    DB::table('error')->insert([
                                        'msg' => $message,
                                        'history' => $history
                                    ]);
                            }
                        }
                    }
                }
            }

        DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
        }
    }
}
