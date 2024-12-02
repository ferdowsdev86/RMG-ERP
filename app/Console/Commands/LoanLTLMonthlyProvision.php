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
use App\Models\PmsModels\Accounts\LTLMonthlyInterest;
use App\Models\PmsModels\Accounts\LTLMonthlyPrincipal;
use \App\Models\PmsModels\Accounts\CostCentre;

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
        
        try {
            $today = Carbon::now()->format('Y-m-d');
            //$today = '2024-04-30';
            // check month end date is not the quater end date
            
            $intetestInstallments = LTLMonthlyInterest::where('porvision_date', $today)
                ->where('amount', '>', 0)
                ->where('journal_master_id', NULL)
                // ->where('ltl_id', 51)
                ->with(['loan', 'loan.installments'])->get();

            
            Log::info("interest provitionables row: " . $intetestInstallments->count());
//dd( $intetestInstallments);
            $serial = 1;

            $intetestInstallments->map(function($intetestInstallment) use (&$serial, $today) {  
                // dd(collect($intetestInstallment->loan->installments)->where('installment_date', $today)->count() == 0);
                if (collect($intetestInstallment->loan->installments)->where('installment_date', $today)->count() == 0) {
                    // dump($intetestInstallment->toArray());
                    $bank = BankAccount::with('chartOfAccount')->findOrFail($intetestInstallment->loan->bank_id);
                    $bank_loan_account =  DB::table('bank_coa as b')
                        ->leftJoin('pms.chart_of_accounts as coa','b.ltl_interest_acc_id','coa.id')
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

                    if (!auth()->user()) {
                        $departmentId = User::find($intetestInstallment->loan->created_by)->employee['as_department_id'];
                    } else {
                        $departmentId = auth()->user()->employee['as_department_id'];
                    }
            
                    $cost_center = $this->financeService->cost_center_by_unit_dept($bank->unit_id, $departmentId);

                    $json_data = (object)[
                        'source_point' => 'LONG TERM LOAN',
                        'show_json_data' => 1,
                        'details' => [
                            ['key'=> 'LOAN CODE','value'=> $intetestInstallment->loan->code],
                            ['key'=> 'BANK','value'=> $bank->bank_name],
                            ['key'=> 'PRINCIPAL AMOUNT','value'=> $principal],
                            ['key'=> 'INTEREST RATE','value'=> $intetestInstallment->interest_rate],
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
                            ['key'=> 'LOAN TYPE','value'=> $intetestInstallment->loan->loan_type],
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
                    $x = $this->_saveLedgerEntries(5, 
                                                    date('Y-m-d H:i:s',strtotime($today)), 
                                                    1, 
                                                    '', 
                                                    "LTL Monthly Interest Provision", 
                                                    $item_data,
                                                    $exchangeRateId, 
                                                    0, 
                                                    0, 
                                                    0, 
                                                    getCostCentreCompany($cost_center->id), 
                                                    $json_data);
                    Log::info("SL: " . $serial . ' | ' . $x['entry']->id . ' Loan Code: ' . $intetestInstallment->loan->code . ' | interest');
                    $serial++;

                    $intetestInstallment->journal_master_id = $x['entry']->id;

                    $intetestInstallment->save();

                    Log::debug(print_r($x, true));

                    return $x;
                }
                
            });
            // dump($intetestInstallment);

            // $principalInstallments = LTLMonthlyPrincipal::where('porvision_date', '<=', $today)
            //                                             ->where('amount', '>', 0)
            //                                             ->where('journal_master_id', NULL)
            //                                             ->with('loan')->get();

            // // dd($principalInstallments);
            // Log::info("principal provitionables row: " . $principalInstallments->count());

            // $serial = 1;
            // $principalInstallments->map(function($principalInstallment) use (&$serial) {
            //     // dump($intetestInstallment->toArray());
            //     $bank = BankAccount::with('chartOfAccount')->findOrFail($principalInstallment->loan->bank_id);
            //     $bank_loan_account =  DB::table('bank_coa as b')
            //                             ->leftJoin('pms.chart_of_accounts as coa','b.ltl_acc_id','coa.id')
            //                             ->where([['b.bank_id',$bank->bank_id],['b.unit_id',$bank->unit_id]])
            //                             ->select('b.*','coa.name','coa.code')
            //                             ->first();

            //     if (is_null($bank_loan_account)) {
            //         throw new UserDisplayableException("Bank COA not set up yet.");
            //     }
                
            //     foreach (['ltl_acc_id', 'ltl_interest_acc_id', 'ltl_interest_payable_acc_id'] as $o => $key) {
            //         if (is_null(collect($bank_loan_account)->toArray()[$key]) || collect($bank_loan_account)->toArray()[$key] == '') {
            //             throw new UserDisplayableException("Long term loan ledger account is not set up yet.");
            //         }
            //     }

            //     $rate = getExchangeRates($principalInstallment->loan->currency_id, date('Y-m-d H:i:s'), date('Y-m-d H:i:s'));
            //     $exchangeRateId = isset($rate['rate']->id) ? $rate['rate']->id : false;
            //     $exchangeRate = isset($rate['rates'][$exchangeRateId]['rate']) ? $rate['rates'][$exchangeRateId]['rate'] : 1;

            //     $principal = number_format((int)$principalInstallment->loan->principal * $exchangeRate,2,'.','');

            //     if (!auth()->user()) {
            //         $departmentId = User::find($principalInstallment->loan->created_by)->employee['as_department_id'];
            //     } else {
            //         $departmentId = auth()->user()->employee['as_department_id'];
            //     }
        
            //     $cost_center = $this->financeService->cost_center_by_unit_dept($bank->unit_id, $departmentId);

            //     $json_data = (object)[
            //         'source_point' => 'LONG TERM LOAN',
            //         'show_json_data' => 1,
            //         'details' => [
            //             ['key'=> 'LOAN CODE','value'=> $principalInstallment->loan->code],
            //             ['key'=> 'BANK','value'=> $bank->bank_name],
            //             ['key'=> 'PRINCIPAL AMOUNT','value'=> $principal],
            //             ['key'=> 'INTEREST RATE','value'=> $principalInstallment->loan->interest_rate],
            //             ['key'=> 'PROVISION TYPE','value'=> 'MONTHLY'],
            //             ['key'=> 'PROVISION NO','value'=> $principalInstallment->provision_no],
            //             ['key'=> 'PROVISION DATE','value'=> $principalInstallment->porvision_date],
            //             ['key'=> 'NUMBER OF DAYS','value'=> $principalInstallment->number_of_days],
            //             ['key'=> 'PROVISION TYPE','value'=> 'PRINCIPAL PROVISION'],
            //             ['key'=> 'PROVISION AMOUNT','value'=> $principalInstallment->amount],
            //             ['key'=> 'TOTAL QUARTER','value'=> $principalInstallment->loan->total_quarter],
            //             ['key'=> 'ONLY INTEREST QUARTER','value'=> $principalInstallment->loan->grace_period_quarter],
            //             ['key'=> 'INITIAL TOTAL INTEREST AMOUNT','value'=> $principalInstallment->loan->interest_amount],
            //             ['key'=> 'GRACE PERIOD','value'=> $principalInstallment->loan->grace_period],
            //             ['key'=> 'LOAN PERIOD','value'=> $principalInstallment->loan->loan_period],
            //             ['key'=> 'DRAW DATE','value'=> $principalInstallment->loan->start_date],
            //             ['key'=> 'MATURITY DATE','value'=> $principalInstallment->loan->end_date],
            //             ['key'=> 'CURRENCY','value'=> $principalInstallment->loan->currency],
            //             ['key'=> 'LOAN TYPE','value'=> $principalInstallment->loan->loan_type],
            //         ],
            //         'subject_id' => $principalInstallment->id,
            //         'subject_type' => 'ltl monthly interest provision'
            //     ];

            //     $loanCode = $principalInstallment->loan->code;

            //     $item_data = [];
            //     array_push($item_data, [
            //         'cost_centre_id' => $cost_center ? $cost_center->id : null,
            //         'chart_of_account_id' => $bank_loan_account->ltl_acc_id,
            //         'debit' => $principalInstallment->amount,
            //         'credit' => 0,
            //         'narration' => "LTL :: Code-$loanCode  @ ".$bank->chartOfAccount->name." [".$bank->chartOfAccount->code."]",
            //         'type' => 'ltl installment',
            //         'source' => $principalInstallment->id,
            //     ]);
                
            //     array_push($item_data, [
            //         'cost_centre_id' => $cost_center ? $cost_center->id : null,
            //         'chart_of_account_id' => $bank_loan_account->ltl_acc_id,
            //         'debit' => 0,
            //         'credit' => $principalInstallment->amount,
            //         'narration' => "LTL :: $loanCode @ ".$bank_loan_account->name." [".$bank_loan_account->code."]",
            //         'type' => 'ltl installemtn',
            //         'source' => $principalInstallment->id
            //     ]);

            //     $x = $this->_saveLedgerEntries(5, 
            //                                     date('Y-m-d H:i:s',strtotime($principalInstallment->loan->start_date)), 
            //                                     1, 
            //                                     '', 
            //                                     "LTL Monthly Principal Provision", 
            //                                     $item_data,
            //                                     $exchangeRateId, 
            //                                     0, 
            //                                     0, 
            //                                     0, 
            //                                     getCostCentreCompany($cost_center->id), 
            //                                     $json_data);

            //     $principalInstallment->journal_master_id = $x['entry']->id;


            //     Log::info("SL: " . $serial . ' | ' . $x['entry']->id . ' Loan Code: ' . $principalInstallment->loan->code . ' | principal');
            //     $serial++;

            //     $principalInstallment->save();

            //     Log::debug(print_r($x, true));

            //     return $x;
            // });

            DB::commit();

            return true;
        } catch (Exception $exception) {
            DB::rollback();

            Log::info($this->signature . " is rolled back due to " . $exception->getMessage());
            
            return false;
        }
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
