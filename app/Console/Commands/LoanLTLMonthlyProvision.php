<?php
namespace App\Console\Commands;

use Exception;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Models\PmsModels\Accounts\Loan;
use App\Services\Finance\FinanceService;
use App\Exceptions\UserDisplayableException;
use App\Models\PmsModels\Accounts\BankAccount;
use App\Models\PmsModels\Accounts\LoanInterest;
use App\Models\PmsModels\Accounts\LTLMonthlyInterest;
use App\Models\PmsModels\Accounts\LTLMonthlyPrincipal;
use App\Models\PmsModels\Accounts\LoanInterestProvision;

class LoanLTLMonthlyProvision extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'loan:ltl-monthly-provision';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create LTL Loan Monthly Provision and Provision Journal';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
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
        
        try {
            $financeService = new FinanceService;
            $today = Carbon::now()->format('Y-m-d');
            $today = '2025-12-31';
            $intetestInstallments = LTLMonthlyInterest::where('porvision_date', $today)
                                                        ->where('amount', '>', 0)
                                                        ->where('journal_master_id', NULL)
                                                        ->with('loan')->get();
            
            // dump($intetestInstallments);

            $intetestInstallments->map(function($intetestInstallment) use ($financeService) {
                // dump($intetestInstallment->toArray());
                $bank = BankAccount::with('chartOfAccount')->findOrFail($intetestInstallment->loan->bank_id);
                $bank_loan_account =  DB::table('bank_coa as b')
                                        ->leftJoin('pms.chart_of_accounts as coa','b.stl_acc_id','coa.id')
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

                $rate = getExchangeRates($intetestInstallment->loan->currency_id, date('Y-m-d H:i:s'), date('Y-m-d H:i:s'));
                $exchangeRateId = isset($rate['rate']->id) ? $rate['rate']->id : false;
                $exchangeRate = isset($rate['rates'][$exchangeRateId]['rate']) ? $rate['rates'][$exchangeRateId]['rate'] : 1;

                $principal = number_format((int)$intetestInstallment->loan->principal * $exchangeRate,2,'.','');

                $cost_center = $financeService->cost_center_by_unit_dept($bank->unit_id, auth()->user()->employee['as_department_id']);

                $json_data = (object)[
                    'source_point' => 'LONG TERM LOAN',
                    'show_json_data' => 1,
                    'details' => [
                        ['key'=> 'LOAN CODE','value'=> $intetestInstallment->loan->code],
                        ['key'=> 'BANK','value'=> $bank->bank_name],
                        ['key'=> 'PRINCIPAL AMOUNT','value'=> $principal],
                        ['key'=> 'INTEREST RATE','value'=> $intetestInstallment->loan->interest_rate],
                        ['key'=> 'PROVISION TYPE','value'=> 'MONTHLY'],
                        ['key'=> 'PROVISION NO','value'=> $intetestInstallment->provision_no],
                        ['key'=> 'PROVISION DATE','value'=> $intetestInstallment->porvision_date],
                        ['key'=> 'NUMBER OF DAYS','value'=> $intetestInstallment->number_of_days],
                        ['key'=> 'PROVISION TYPE','value'=> 'INTEREST PROVISION'],
                        ['key'=> 'PROVISION AMOUNT','value'=> $intetestInstallment->amount],
                        ['key'=> 'TOTAL QUARTER','value'=> $intetestInstallment->loan->total_quarter],
                        ['key'=> 'ONLY INTEREST QUARTER','value'=> $intetestInstallment->loan->grace_period_quarter],
                        ['key'=> 'INITIAL TOTAL INTEREST AMOUNT','value'=> $intetestInstallment->loan->interest_amount],
                        ['key'=> 'GRACE PERIOD','value'=> $intetestInstallment->loan->grace_period],
                        ['key'=> 'LOAN PERIOD','value'=> $intetestInstallment->loan->loan_period],
                        ['key'=> 'DRAW DATE','value'=> $intetestInstallment->loan->start_date],
                        ['key'=> 'MATURITY DATE','value'=> $intetestInstallment->loan->end_date],
                        ['key'=> 'CURRENCY','value'=> $intetestInstallment->loan->currency],
                    ],
                    'subject_id' => $intetestInstallment->id,
                    'subject_type' => 'ltl monthly interest provision'
                ];

                $loanCode = $intetestInstallment->loan->code;

                $item_data = [];
                array_push($item_data, [
                    'cost_centre_id' => $cost_center ? $cost_center->id : null,
                    'chart_of_account_id' => $bank_loan_account->ltl_interest_acc_id,
                    'debit' => $intetestInstallment->amount,
                    'credit' => 0,
                    'narration' => "LTL :: Code-$loanCode  @ ".$bank->chartOfAccount->name." [".$bank->chartOfAccount->code."]",
                    'type' => 'ltl installment',
                    'source' => $intetestInstallment->id,
                ]);
                
                array_push($item_data, [
                    'cost_centre_id' => $cost_center ? $cost_center->id : null,
                    'chart_of_account_id' => $bank_loan_account->ltl_interest_payable_acc_id,
                    'debit' => 0,
                    'credit' => $intetestInstallment->amount,
                    'narration' => "LTL :: $loanCode @ ".$bank_loan_account->name." [".$bank_loan_account->code."]",
                    'type' => 'ltl installemtn',
                    'source' => $intetestInstallment->id
                ]);

                $x = $financeService->saveLedgerEntries(5, 
                                                            date('Y-m-d H:i:s',strtotime($intetestInstallment->loan->start_date)), 
                                                            1, 
                                                            '', 
                                                            "LTL :: Code-$loanCode Monthly Interest Provision | Provision No. $intetestInstallment->provision_no", 
                                                            $item_data,
                                                            $exchangeRateId, 
                                                            0, 
                                                            0, 
                                                            0, 
                                                            $cost_center ? $cost_center->id : null, 
                                                            $json_data);

                $intetestInstallment->journal_master_id = $x['entry']->id;

                $intetestInstallment->save();

                Log::debug(print_r($x, true));

                return $x;
            });
            // dump($intetestInstallment);

            $principalInstallments = LTLMonthlyPrincipal::where('porvision_date', $today)
                                                        ->where('amount', '>', 0)
                                                        ->where('journal_master_id', NULL)
                                                        ->with('loan')->get();

            // dd($principalInstallments);

            $principalInstallments->map(function($principalInstallment) use ($financeService) {
                // dump($intetestInstallment->toArray());
                $bank = BankAccount::with('chartOfAccount')->findOrFail($principalInstallment->loan->bank_id);
                $bank_loan_account =  DB::table('bank_coa as b')
                                        ->leftJoin('pms.chart_of_accounts as coa','b.stl_acc_id','coa.id')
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

                $rate = getExchangeRates($principalInstallment->loan->currency_id, date('Y-m-d H:i:s'), date('Y-m-d H:i:s'));
                $exchangeRateId = isset($rate['rate']->id) ? $rate['rate']->id : false;
                $exchangeRate = isset($rate['rates'][$exchangeRateId]['rate']) ? $rate['rates'][$exchangeRateId]['rate'] : 1;

                $principal = number_format((int)$principalInstallment->loan->principal * $exchangeRate,2,'.','');

                $cost_center = $financeService->cost_center_by_unit_dept($bank->unit_id, auth()->user()->employee['as_department_id']);

                $json_data = (object)[
                    'source_point' => 'LONG TERM LOAN',
                    'show_json_data' => 1,
                    'details' => [
                        ['key'=> 'LOAN CODE','value'=> $principalInstallment->loan->code],
                        ['key'=> 'BANK','value'=> $bank->bank_name],
                        ['key'=> 'PRINCIPAL AMOUNT','value'=> $principal],
                        ['key'=> 'INTEREST RATE','value'=> $principalInstallment->loan->interest_rate],
                        ['key'=> 'PROVISION TYPE','value'=> 'MONTHLY'],
                        ['key'=> 'PROVISION NO','value'=> $principalInstallment->provision_no],
                        ['key'=> 'PROVISION DATE','value'=> $principalInstallment->porvision_date],
                        ['key'=> 'NUMBER OF DAYS','value'=> $principalInstallment->number_of_days],
                        ['key'=> 'PROVISION TYPE','value'=> 'PRINCIPAL PROVISION'],
                        ['key'=> 'PROVISION AMOUNT','value'=> $principalInstallment->amount],
                        ['key'=> 'TOTAL QUARTER','value'=> $principalInstallment->loan->total_quarter],
                        ['key'=> 'ONLY INTEREST QUARTER','value'=> $principalInstallment->loan->grace_period_quarter],
                        ['key'=> 'INITIAL TOTAL INTEREST AMOUNT','value'=> $principalInstallment->loan->interest_amount],
                        ['key'=> 'GRACE PERIOD','value'=> $principalInstallment->loan->grace_period],
                        ['key'=> 'LOAN PERIOD','value'=> $principalInstallment->loan->loan_period],
                        ['key'=> 'DRAW DATE','value'=> $principalInstallment->loan->start_date],
                        ['key'=> 'MATURITY DATE','value'=> $principalInstallment->loan->end_date],
                        ['key'=> 'CURRENCY','value'=> $principalInstallment->loan->currency],
                    ],
                    'subject_id' => $principalInstallment->id,
                    'subject_type' => 'ltl monthly interest provision'
                ];

                $loanCode = $principalInstallment->loan->code;

                $item_data = [];
                array_push($item_data, [
                    'cost_centre_id' => $cost_center ? $cost_center->id : null,
                    'chart_of_account_id' => $bank_loan_account->ltl_acc_id,
                    'debit' => $principalInstallment->amount,
                    'credit' => 0,
                    'narration' => "LTL :: Code-$loanCode  @ ".$bank->chartOfAccount->name." [".$bank->chartOfAccount->code."]",
                    'type' => 'ltl installment',
                    'source' => $principalInstallment->id,
                ]);
                
                array_push($item_data, [
                    'cost_centre_id' => $cost_center ? $cost_center->id : null,
                    'chart_of_account_id' => $bank_loan_account->ltl_acc_id,
                    'debit' => 0,
                    'credit' => $principalInstallment->amount,
                    'narration' => "LTL :: $loanCode @ ".$bank_loan_account->name." [".$bank_loan_account->code."]",
                    'type' => 'ltl installemtn',
                    'source' => $principalInstallment->id
                ]);

                $x = $financeService->saveLedgerEntries(5, 
                                                            date('Y-m-d H:i:s',strtotime($principalInstallment->loan->start_date)), 
                                                            1, 
                                                            '', 
                                                            "LTL :: Code-$loanCode Monthly Principal Provision | Provision No. $principalInstallment->provision_no", 
                                                            $item_data,
                                                            $exchangeRateId, 
                                                            0, 
                                                            0, 
                                                            0, 
                                                            $cost_center ? $cost_center->id : null, 
                                                            $json_data);

                $principalInstallment->journal_master_id = $x['entry']->id;

                $principalInstallment->save();

                Log::debug(print_r($x, true));

                return $x;
            });

            DB::commit();

            return response()->json(['message' => 'Provision created please check the log'], 200);
        } catch (Exception $exception) {
            DB::rollback();

            return response()->json(['message' => $exception->getMessage()], 400);
        }

            
        
    }
}
