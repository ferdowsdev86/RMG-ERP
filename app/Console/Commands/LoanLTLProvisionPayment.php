<?php
namespace App\Console\Commands;

use App\User;
use Exception;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Models\PmsModels\Accounts\Entry;
use App\Services\Finance\FinanceService;
use App\Exceptions\UserDisplayableException;
use App\Models\PmsModels\Accounts\EntryItem;
use App\Models\PmsModels\Accounts\EntryType;
use App\Models\PmsModels\Accounts\FiscalYear;
use App\Models\PmsModels\Accounts\BankAccount;
use App\Models\PmsModels\Accounts\LTLInstallment;
use App\Models\PmsModels\Accounts\LTLMonthlyInterest;
use \App\Models\PmsModels\Accounts\CostCentre;

class LoanLTLProvisionPayment extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'loan:ltl-provision-payment';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create LTL Loan interest and principal payment journal';

    public $financeService;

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
        DB::beginTransaction();
        $now = Carbon::now()->format('Y-m-d');
        //$now = '2024-05-12';
        
        try {
            $installments = LTLInstallment::with(['ltl', 'ltl.installments'])
                                            // ->where('ltl_id', 51)
                                            ->where('installment_date', $now);
                                            //->where('installment_date', '<=', $now);
                                            // dd($installments->get()->toArray());
            // dd($installments->exists());
            if ($installments->exists()) {
                $installments->get()->map(function($installment, $key) use ($installments, $now)  {
                    // dd();
                    // dd($installment->interest);
                    if ($installment->interest > 0 && is_null($installment->interest_journal_master_id)) {
                        // if installment is 1
                        // $startDate = $installment->installment_no == 1 ? $installment->ltl->start_date : $installments->toArray()[$key]->installment_date;
                        if ($installment->installment_no == 1) {
                            $startDate = $installment->ltl->start_date;
                        } else {
                            $lastInstallment = collect($installment->toArray()['ltl']['installments'])->where('installment_no', $installment->installment_no - 1);
                            // dd($lastInstallment->first()['installment_date']);
                            $startDate = $lastInstallment->first()['installment_date'];
                        // dd($startDate);
                        }

                        $endDate = $installment->installment_date;

                        // dd($startDate, $endDate);

                        $provisiondAmount = LTLMonthlyInterest::whereBetween('porvision_date', [$startDate, $endDate])->where('ltl_id', $installment->ltl_id)->where('journal_master_id', '<>', NULL)->get()->sum('amount');

                        // dd($provisiondAmount, $installment->interest);

                        // if installment is greater than 1

                        $journalEntry = $this->_processQuarterlyInterestPayment($installment, $installment->interest, $provisiondAmount, $now);
                        $installment->interest_journal_master_id = $journalEntry['entry']->id;                        
                        $installment->save();

                        LTLMonthlyInterest::where('ltl_id', $installment->ltl_id)->where('porvision_date', $endDate)->update([
                            "journal_master_id" => $journalEntry['entry']->id
                        ]);

                        Log::info("Interest Payment of Code: " . $installment->ltl->code . " installment " . $installment->installment_no . " has been paid with journal id: " . $journalEntry['entry']->id);
                    }

                    if ($installment->principal > 0 && is_null($installment->principal_journal_master_id)) {
                        // dd('dsafasd');
                        $journalEntry = $this->_processQuarterlyPrincipalPayment($installment, $installment->principal, $now);
                        
                        $installment->principal_journal_master_id = $journalEntry['entry']->id;

                        $installment->save();

                        Log::info("Principal Payment of Code: " . $installment->ltl->code . " installment " . $installment->installment_no . " has been paid with journal id: " . $journalEntry['entry']->id);
                    }
                });
            }
            // dd('hh');
            DB::commit();
        } catch (Exception $exception) {
            DB::rollback();

            Log::info($this->signature . "is roll backed due to " . $exception->getMessage());

            return false;
        }

        return true;
    }

    private function _processQuarterlyInterestPayment(LTLInstallment $installemnt, $paymentAmount, $provisionAmount, $now)
    {
        $bank = BankAccount::with('chartOfAccount')->findOrFail($installemnt->ltl->bank_id);
        $bank_loan_account =  DB::table('bank_coa as b')
                                ->leftJoin('pms.chart_of_accounts as coa','b.ltl_acc_id','coa.id')
                                ->where([['b.bank_id',$bank->bank_id],['b.unit_id',$bank->unit_id]])
                                ->select('b.*','coa.name','coa.code')
                                ->first();

        if (is_null($bank_loan_account)) {
            throw new UserDisplayableException("Bank COA not set up yet.");
        }
        
        foreach (['ltl_acc_id', 'ltl_interest_acc_id', 'ltl_interest_payable_acc_id'] as $o => $key) {
            if (is_null(collect($bank_loan_account)->toArray()[$key]) || collect($bank_loan_account)->toArray()[$key] == '') {
                throw new UserDisplayableException("Long term loan ledger account is not set up yet.");
            }
        }

        $rate = getExchangeRates($installemnt->ltl->currency_id, date('Y-m-d H:i:s'), date('Y-m-d H:i:s'));
        $exchangeRateId = isset($rate['rate']->id) ? $rate['rate']->id : false;
        $exchangeRate = isset($rate['rates'][$exchangeRateId]['rate']) ? $rate['rates'][$exchangeRateId]['rate'] : 1;

        $principal = number_format((int)$installemnt->ltl->principal * $exchangeRate,2,'.','');

        if (!auth()->user()) {
            $departmentId = User::find($installemnt->ltl->created_by)->employee['as_department_id'];
        } else {
            $departmentId = auth()->user()->employee['as_department_id'];
        }

        $cost_center = $this->financeService->cost_center_by_unit_dept($bank->unit_id, $departmentId);

        $json_data = (object)[
            'source_point' => 'LONG TERM LOAN',
            'show_json_data' => 1,
            'details' => [
                ['key'=> 'LOAN CODE','value'=> $installemnt->ltl->code],
                ['key'=> 'BANK','value'=> $bank->bank_name],
                ['key'=> 'PRINCIPAL AMOUNT','value'=> $principal],
                ['key'=> 'INTEREST RATE','value'=> $installemnt->interest_rate],
                ['key'=> 'INSTALLMENT TYPE','value'=> strtoupper($installemnt->ltl->payment_frequency)],
                ['key'=> 'INSTALLMENT NO','value'=> $installemnt->installment_no],
                ['key'=> 'INSTALLMENT DATE','value'=> $installemnt->installment_date],
                ['key'=> 'PAYMENT TYPE','value'=> 'INTEREST PAYMENT'],
                ['key'=> 'PAYMENT AMOUNT','value'=> $installemnt->interest],
                ['key'=> 'TOTAL QUARTER','value'=> $installemnt->ltl->total_quarter],
                ['key'=> 'ONLY INTEREST QUARTER','value'=> $installemnt->ltl->grace_period_quarter],
                ['key'=> 'INITIAL TOTAL INTEREST AMOUNT','value'=> $installemnt->ltl->interest_amount],
                ['key'=> 'GRACE PERIOD','value'=> $installemnt->ltl->grace_period],
                ['key'=> 'LOAN PERIOD','value'=> $installemnt->ltl->loan_period],
                ['key'=> 'DRAW DATE','value'=> $installemnt->ltl->start_date],
                ['key'=> 'MATURITY DATE','value'=> $installemnt->ltl->end_date],
                ['key'=> 'CURRENCY','value'=> $installemnt->ltl->currency],
                ['key'=> 'LOAN TYPE','value'=> $installemnt->ltl->loan_type],
            ],
            'subject_id' => $installemnt->id,
            'subject_type' => 'ltl installment'
        ];
        $loanCode = $installemnt->ltl->code;

        $item_data = [];

        // dd('payment: '.$paymentAmount, 'provision: '.$provisionAmount);
        if ($paymentAmount > $provisionAmount) {
            $adjustAmount = abs($paymentAmount - $provisionAmount);
            array_push($item_data, [
                'cost_centre_id' => $cost_center ? $cost_center->id : null,
                'chart_of_account_id' => $bank_loan_account->ltl_interest_acc_id,
                'debit' => $adjustAmount,
                'credit' => 0,
                'narration' => "LTL :: $loanCode @ ".$bank_loan_account->name." [".$bank_loan_account->code."]",
                'type' => 'ltl installment',
                'source' => $installemnt->id
            ]);

            array_push($item_data, [
                'cost_centre_id' => $cost_center ? $cost_center->id : null,
                'chart_of_account_id' => $bank_loan_account->ltl_interest_payable_acc_id,
                'debit' => $paymentAmount - $adjustAmount,
                'credit' => 0,
                'narration' => "LTL :: Code-$loanCode  @ ".$bank->chartOfAccount->name." [".$bank->chartOfAccount->code."]",
                'type' => 'ltl installment',
                'source' => $installemnt->id,
            ]);
        }

        if ($paymentAmount < $provisionAmount) {
            $adjustAmount = abs($paymentAmount - $provisionAmount);
            array_push($item_data, [
                'cost_centre_id' => $cost_center ? $cost_center->id : null,
                'chart_of_account_id' => $bank_loan_account->ltl_interest_acc_id,
                'debit' => 0,
                'credit' => $adjustAmount,
                'narration' => "LTL :: $loanCode @ ".$bank_loan_account->name." [".$bank_loan_account->code."]",
                'type' => 'ltl installment',
                'source' => $installemnt->id
            ]);

            array_push($item_data, [
                'cost_centre_id' => $cost_center ? $cost_center->id : null,
                'chart_of_account_id' => $bank_loan_account->ltl_interest_payable_acc_id,
                'debit' => $provisionAmount,
                'credit' => 0,
                'narration' => "LTL :: Code-$loanCode  @ ".$bank->chartOfAccount->name." [".$bank->chartOfAccount->code."]",
                'type' => 'ltl installment',
                'source' => $installemnt->id,
            ]);
        }

        if ($paymentAmount == $provisionAmount) {
            array_push($item_data, [
                'cost_centre_id' => $cost_center ? $cost_center->id : null,
                'chart_of_account_id' => $bank_loan_account->ltl_interest_payable_acc_id,
                'debit' => $provisionAmount,
                'credit' => 0,
                'narration' => "LTL :: Code-$loanCode  @ ".$bank->chartOfAccount->name." [".$bank->chartOfAccount->code."]",
                'type' => 'ltl installment',
                'source' => $installemnt->id,
            ]);
        }

        array_push($item_data, [
            'cost_centre_id' => $cost_center ? $cost_center->id : null,
            'chart_of_account_id' => $bank->chart_of_account_id,
            'debit' => 0,
            'credit' => $paymentAmount,
            'narration' => "LTL :: $loanCode @ ".$bank_loan_account->name." [".$bank_loan_account->code."]",
            'type' => 'ltl installment',
            'source' => $installemnt->id
        ]);

        // dd($item_data);
        $x = $this->_saveLedgerEntries(5, 
                                        date('Y-m-d H:i:s',strtotime($now)), 
                                        1, 
                                        '', 
                                        "LTL Interest Payment", 
                                        $item_data,
                                        $exchangeRateId, 
                                        0, 
                                        0, 
                                        0, 
                                        getCostCentreCompany($cost_center->id),
                                        $json_data);

        Log::debug(print_r($x, true));

        return $x;
    }

    private function _processQuarterlyPrincipalPayment(LTLInstallment $installemnt, $paymentAmount, $now)
    {
        $bank = BankAccount::with('chartOfAccount')->findOrFail($installemnt->ltl->bank_id);
        
        $bank_loan_account =  DB::table('bank_coa as b')
                                ->leftJoin('pms.chart_of_accounts as coa','b.ltl_acc_id','coa.id')
                                ->where([['b.bank_id',$bank->bank_id],['b.unit_id',$bank->unit_id]])
                                ->select('b.*','coa.name','coa.code')
                                ->first();

        if (is_null($bank_loan_account)) {
            throw new UserDisplayableException("Bank COA not set up yet.");
        }
        
        foreach (['ltl_acc_id', 'ltl_interest_acc_id', 'ltl_interest_payable_acc_id'] as $o => $key) {
            if (is_null(collect($bank_loan_account)->toArray()[$key]) || collect($bank_loan_account)->toArray()[$key] == '') {
                throw new UserDisplayableException("Long term loan ledger account is not set up yet.");
            }
        }

        $rate = getExchangeRates($installemnt->ltl->currency_id, date('Y-m-d H:i:s'), date('Y-m-d H:i:s'));
        $exchangeRateId = isset($rate['rate']->id) ? $rate['rate']->id : false;
        $exchangeRate = isset($rate['rates'][$exchangeRateId]['rate']) ? $rate['rates'][$exchangeRateId]['rate'] : 1;

        $principal = number_format((int)$installemnt->ltl->principal * $exchangeRate,2,'.','');
        
        if (!auth()->user()) {
            $departmentId = User::find($installemnt->ltl->created_by)->employee['as_department_id'];
        } else {
            $departmentId = auth()->user()->employee['as_department_id'];
        }

        $cost_center = $this->financeService->cost_center_by_unit_dept($bank->unit_id, $departmentId);

        $json_data = (object)[
            'source_point' => 'LONG TERM LOAN',
            'show_json_data' => 1,
            'details' => [
                ['key'=> 'LOAN CODE','value'=> $installemnt->ltl->code],
                ['key'=> 'BANK','value'=> $bank->bank_name],
                ['key'=> 'PRINCIPAL AMOUNT','value'=> $principal],
                ['key'=> 'INTEREST RATE','value'=> $installemnt->interest_rate],
                ['key'=> 'INSTALLMENT TYPE','value'=> 'Quarterly'],
                ['key'=> 'INSTALLMENT NO','value'=> $installemnt->installment_no],
                ['key'=> 'INSTALLMENT DATE','value'=> $installemnt->installment_date],
                ['key'=> 'PAYMENT TYPE','value'=> 'PRINCIPAL PAYMENT'],
                ['key'=> 'PAYMENT AMOUNT','value'=> $installemnt->principal],
                ['key'=> 'OUTSTANDING AMOUNT','value'=> $installemnt->outstanding],
                ['key'=> 'TOTAL QUARTER','value'=> $installemnt->ltl->total_quarter],
                ['key'=> 'ONLY INTEREST QUARTER','value'=> $installemnt->ltl->grace_period_quarter],
                ['key'=> 'INITIAL TOTAL INTEREST AMOUNT','value'=> $installemnt->ltl->interest_amount],
                ['key'=> 'GRACE PERIOD','value'=> $installemnt->ltl->grace_period],
                ['key'=> 'LOAN PERIOD','value'=> $installemnt->ltl->loan_period],
                ['key'=> 'DRAW DATE','value'=> $installemnt->ltl->start_date],
                ['key'=> 'MATURITY DATE','value'=> $installemnt->ltl->end_date],
                ['key'=> 'CURRENCY','value'=> $installemnt->ltl->currency],
                ['key'=> 'LOAN TYPE','value'=> $installemnt->ltl->loan_type],
            ],
            'subject_id' => $installemnt->id,
            'subject_type' => 'ltl installment'
        ];

        $loanCode = $installemnt->ltl->code;

        $item_data = [];
        array_push($item_data, [
            'cost_centre_id' => $cost_center ? $cost_center->id : null,
            'chart_of_account_id' => $bank_loan_account->ltl_acc_id,
            'debit' => $paymentAmount,
            'credit' => 0,
            'narration' => "LTL :: Code-$loanCode  @ ".$bank->chartOfAccount->name." [".$bank->chartOfAccount->code."]",
            'type' => 'ltl installment',
            'source' => $installemnt->id,
        ]);
        
        array_push($item_data, [
            'cost_centre_id' => $cost_center ? $cost_center->id : null,
            'chart_of_account_id' => $bank->chart_of_account_id,
            'debit' => 0,
            'credit' => $paymentAmount,
            'narration' => "LTL :: $loanCode @ ".$bank_loan_account->name." [".$bank_loan_account->code."]",
            'type' => 'ltl installment',
            'source' => $installemnt->id
        ]);

        $x = $this->_saveLedgerEntries(5, 
                                        date('Y-m-d H:i:s',strtotime($now)), 
                                        1, 
                                        '', 
                                        "LTL Principal Payment", 
                                        $item_data,
                                        $exchangeRateId, 
                                        0, 
                                        0, 
                                        0, 
                                        getCostCentreCompany($cost_center->id), 
                                        $json_data);

        Log::debug(print_r($x, true));

        return $x;
    }

    private function _saveLedgerEntries($entry_type_id, $datetime, $tag_id, $number, $notes, $items, $exchange_rate_id = 3, $is_advance = 0, $advance_category_id = 0, $is_manual = 0, $company_id = 0,$json_data = [], $meta = []){
        if($company_id == 0){
            $company_id = auth()->user()->costCentre ? auth()->user()->costCentre->company_id : 0;
        }
        
        if(isset($items[0]) && collect($items)->sum('debit')+collect($items)->sum('credit') > 0){
            DB::beginTransaction();
            try{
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
                    'is_reversed' => isset($json_data->is_reversed) ? $json_data->is_reversed : 0,
                    'subject_id' => $json_data->subject_id,
                    'subject_type' => $json_data->subject_type,
                    'source_point' => $json_data->source_point,
                    'show_json_data' => $json_data->show_json_data,
                    'json_details' => $json_data->details,
                    'meta' => $meta,
                ]);


                // reviewStatus($entry, true);

                // dd('arman dobba');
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

                if($entry->is_reviewed == 'pending'){
                    $reviewer = User::role('Accounts-Reviewer')->first();
                    if(isset($reviewer->id)){
                        $message = '<span class="notification-links" data-title="Waiting for Review">A New '.$entryType->name.' Entry with code #'.$entry->code.' has been submitted and waiting for review</span>';
                        CreateOrUpdateNotification('', $reviewer->id, $message, 'unread', 'accounting-review');
                    }
                }

                DB::commit();
                return [
                    'success' => true,
                    'message' => "Entry Has been saved successfully.",
                    'entry' => $entry
                ];
            }catch (\Throwable $th){
                DB::rollback();
                return [
                    'success' => false,
                    'message' => $th->getMessage()
                ];
            }
        }

        return [
            'success' => false,
            'message' => "No Items Available!"
        ];
    }
}
