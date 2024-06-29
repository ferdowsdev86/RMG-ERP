<?php
namespace App\Services\Finance;

use App\User;
use DateTime;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Models\PmsModels\Accounts\Fdr;
use App\Models\PmsModels\Accounts\LTL;
use App\Models\PmsModels\Accounts\Entry;
use App\Services\Finance\FinanceService;
use App\Models\PmsModels\Accounts\LTLDraw;
use App\Exceptions\UserDisplayableException;
use App\Models\PmsModels\Accounts\BankAccount;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Models\PmsModels\Accounts\LTLInstallment;
use App\Models\PmsModels\Accounts\LoanInterestProvision;

class LTLService
{
    private $financeService;

    public function __construct(FinanceService $financeService)
    {
        $this->financeService = $financeService;
    }

    public function index()
    {
        $banks = DB::table('pms.bank_accounts as b')
                    ->leftJoin('hr_unit as u','b.unit_id','u.hr_unit_id')
                    ->selectRaw("b.id, b.unit_id, CONCAT(CONCAT(b.bank_name,' (',b.number),')') as bank")
                    ->get();
        
        $currencies = pms_currencies()->map(function ($currency) {
            return [
                'value' => $currency->id,
                'label' => $currency->code,
                'symbol' => $currency->symbol
            ];
        })->toArray();

        return [
            'banks' => collect($banks)->keyBy('id'),
            'units' => collect(unit_by_id())->where('hr_unit_id', '<>', 5)->all(),
            'currencies' => $currencies,
        ];
    }

    public function dataTable($request)
    {
        $query = LTL::query();
        
        if ($request->per_page == 'All' && $query->count() > 0) {
            $per_page = $query->count();
        } else if ($request->per_page == 'All' && $query->count() == 0) {
            $per_page = 1;
        } else {
            $per_page = $request->per_page;
        }

        return $query->paginate($per_page);
    }

    public function store($request)
    {
        $data['status'] = 'error';
        DB::beginTransaction();
        try {
            if (!$request->has('payment_table')) {
                throw new UserDisplayableException("Payment table not found!");
            }

            $lastDrawableDate = Carbon::parse($request->start_date)->addDays($request->grace_period * 360);

            $ltl = LTL::create([
                'unit_id' => $request->unit_id,
                'bank_id' => (int)$request->bank_id,
                'loan_type' => $request->loan_type,
                'payment_frequency' => $request->payment_frequency,
                'currency_id' => (int)$request->currency_id,
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
                'sattlement_date' => null,
                'loan_period' => $request->loan_periods,
                'grace_period' => $request->grace_period,
                'principal' => $request->principal,
                'sanctioned_amount' => $request->principal,
                'interest_rate_fixed' => (float)$request->interest_rate_fixed,
                'interest_rate_sofr' => (float)$request->interest_rate_sofr,
                'interest_rate' => (float)$request->interest_rate,
                'interest_amount' => $request->interest_amount,
                'adjustment' => $request->adjustment,
                'total_quarter' => $request->total_number_of_quarter,
                'grace_period_quarter' => $request->only_interest_payable_quarter,
                'last_drawable_date' => $lastDrawableDate,
                'reference_no' => $request->reference_no,
            ]);

            foreach ($request->payment_table as $payment) {
                $installment = $ltl->installments()->create([
                    'installment_no' => $payment['serial'],
                    'installment_date' => $payment['date'],
                    'interest_rate' => (float)$request->interest_rate,
                    'interest' => $payment['interest_amount'],
                    'principal' => $payment['principal'],
                    'outstanding' => $payment['outstanding_amount'],
                    'status' => LTLInstallment::STATUS_PROVISIONED,
                    'is_edited' => false,
                    'created_at' => Carbon::now(),
                    'created_by' => auth()->user()->id,
                ]);

                $ltl->installmentBackup()->create([
                    'ltl_installment_id' => $installment->id,
                    'installment_no' => $payment['serial'],
                    'installment_date' => $payment['date'],
                    'interest_rate' => (float)$request->interest_rate,
                    'interest' => $payment['interest_amount'],
                    'principal' => $payment['principal'],
                    'outstanding' => $payment['outstanding_amount']
                ]);
            }

            if ($ltl->loan_type == LTL::LOAN_TYPE_NON_DEG) {
                $draw = $ltl->draws()->create([
                    'draw_date' => $ltl->start_date,
                    'draw_amount' => $ltl->principal,
                ]);

                $journalEntry = $this->createDrawJournal($ltl, $draw);

                if ($journalEntry['success'] == false) {
                    throw new UserDisplayableException('Journal can not be recorded.');
                }
    
                // if ($journalEntry['success'] == true) {
                $draw->journal_master_id = $journalEntry['entry']->id;
    
                $draw->save();
            }

            $this->_placeMonthlyProvisionables2($ltl);

            $data['status'] = 'success';
            $data['message'] = 'Data has been saved';

            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();

            $data['message'] = $th->getMessage();
        }
        return $data;
    }
    private function _placeMonthlyProvisionables(LTL $ltl)
    {
        $quarterlyInstallments = DB::table("pms.ltl_installments")->where('ltl_id', $ltl->id)->get();

        $insterestProvisions = [];
        $principalProvisions = [];
        
        $startDate = $ltl->start_date;
        $startDate = date('Y-m-d', strtotime($ltl->start_date.' +1 day'));
        $ltlId = $ltl->id;
        
        $provisionNo = 1;
        $quarterlyInstallments->map(function($installment) use ($ltl, &$insterestProvisions, &$principalProvisions, &$startDate, &$provisionNo, $ltlId) {
            $_startDate = $startDate;
            
            $dates = [];
            $totalDaysInQuarter = 0;
            do {
                $monthEnd = Carbon::parse($_startDate)->endOfMonth()->gte(Carbon::parse($installment->installment_date)) 
                                ? Carbon::parse($installment->installment_date) 
                                : Carbon::parse($_startDate)->endOfMonth();

                $date1 = new DateTime(date('Y-m-d',strtotime($_startDate)));
                $date2 = new DateTime(date('Y-m-d',strtotime($monthEnd.' +1 day')));
                $days  = $date2->diff($date1)->format('%a');
                $totalDaysInQuarter += $days;

                $perDayInterest = (float)$installment->interest / 90;
                $perDayPrincipal = (float)$installment->principal / 90;

                $insterestProvisions[] = [
                    'ltl_id' => $ltlId,
                    'provision_no' => $provisionNo,
                    'ltl_installment_id' => $installment->id,
                    'porvision_date' => $monthEnd->format('Y-m-d'),
                    'number_of_days' => $days,
                    'interest_rate' => $ltl->interest_rate,
                    'amount' => $days * $perDayInterest,
                    'journal_master_id' => NULL
                ];

                $principalProvisions[] = [
                    'ltl_id' => $ltlId,
                    'provision_no' => $provisionNo,
                    'ltl_installment_id' => $installment->id,
                    'porvision_date' => $monthEnd->format('Y-m-d'),
                    'number_of_days' => $days,
                    'amount' => $days * $perDayPrincipal,
                    'journal_master_id' => NULL
                ];

                $dates[] = $monthEnd->format('Y-m-d');
                $_startDate = $monthEnd->addDay()->format('Y-m-d');
                $provisionNo++;
            } while (Carbon::parse($_startDate)->lte(Carbon::parse($installment->installment_date)));
            
            $startDate = Carbon::parse($installment->installment_date)->addDay()->format('Y-m-d');
        });

        DB::table('pms.ltl_interest_provisions')->insert($insterestProvisions);
        DB::table('pms.ltl_principal_provisions')->insert($principalProvisions);
    }

    private function _placeMonthlyProvisionables2(LTL $ltl)
    {
        $quarterlyInstallments = DB::table("pms.ltl_installments")->where('ltl_id', $ltl->id)->get();

        $insterestProvisions = [];
        $principalProvisions = [];
        
        $startDate = $ltl->start_date;
        $startDate = date('Y-m-d', strtotime($ltl->start_date.' +1 day'));
        $ltlId = $ltl->id;
        
        $provisionNo = 1;
        $quarterlyInstallments->map(function($installment) use ($ltl, &$insterestProvisions, &$principalProvisions, &$startDate, &$provisionNo, $ltlId) {
            $_startDate = $startDate;
            
            $dates = [];
            $totalDaysInQuarter = 0;
            do {
                $monthEnd = Carbon::parse($_startDate)->endOfMonth();
                // $monthEnd = Carbon::parse($_startDate)->endOfMonth()->gte(Carbon::parse($installment->installment_date)) 
                //                 ? Carbon::parse($installment->installment_date) 
                //                 : Carbon::parse($_startDate)->endOfMonth();

                $date1 = new DateTime(date('Y-m-d',strtotime($_startDate)));
                $date2 = new DateTime(date('Y-m-d',strtotime($monthEnd.' +1 day')));
                $days  = $date2->diff($date1)->format('%a');
                $totalDaysInQuarter += $days;

                $perDayInterest = (float)$installment->interest / 90;
                $perDayPrincipal = (float)$installment->principal / 90;

                // if (isset($insterestProvisions[$monthEnd->format('Y-m-d')])) {
                //     continue;
                // }

                if (!isset($insterestProvisions[$monthEnd->format('Y-m-d')])) {
                    $insterestProvisions[$monthEnd->format('Y-m-d')] = [
                        'ltl_id' => $ltlId,
                        'provision_no' => $provisionNo,
                        'ltl_installment_id' => $installment->id,
                        'porvision_date' => $monthEnd->format('Y-m-d'),
                        'number_of_days' => $days,
                        'interest_rate' => $ltl->interest_rate,
                        'amount' => $days * $perDayInterest,
                        'journal_master_id' => NULL
                    ];
                }

                

                // if (isset($principalProvisions[$monthEnd->format('Y-m-d')])) {
                //     continue;
                // }

                if (!isset($principalProvisions[$monthEnd->format('Y-m-d')])) {
                    $principalProvisions[$monthEnd->format('Y-m-d')] = [
                        'ltl_id' => $ltlId,
                        'provision_no' => $provisionNo,
                        'ltl_installment_id' => $installment->id,
                        'porvision_date' => $monthEnd->format('Y-m-d'),
                        'number_of_days' => $days,
                        'amount' => $days * $perDayPrincipal,
                        'journal_master_id' => NULL
                    ];
                }
                

                $dates[] = $monthEnd->format('Y-m-d');
                $_startDate = $monthEnd->addDay()->format('Y-m-d');
                $provisionNo++;
            } while (Carbon::parse($_startDate)->lte(Carbon::parse($installment->installment_date)));
            
            $startDate = Carbon::parse($installment->installment_date)->addDay()->format('Y-m-d');
        });
        // dd($insterestProvisions);

        DB::table('pms.ltl_interest_provisions')->insert($insterestProvisions);
        DB::table('pms.ltl_principal_provisions')->insert($principalProvisions);
    }

    public function createLoanJournal(LTL $ltl)
    {
        // $loan = $data['loan'];
        $bank = BankAccount::with('chartOfAccount')->findOrFail($ltl->bank_id);
        // dd($bank);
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
        
        // dd($bank_loan_account);

        // $bank_loan_account=  DB::table('bank_coa as b')
        // ->leftJoin('pms.chart_of_accounts as coa','b.loan_acc_id','coa.id')
        // ->where('b.bank_id',$bank->bank_id)
        // ->where('b.unit_id',$bank->unit_id)
        // ->select('b.*','coa.name','coa.code')
        // ->first();

        $rate = getExchangeRates($ltl->currency_id, date('Y-m-d H:i:s'), date('Y-m-d H:i:s'));
        $exchangeRateId = isset($rate['rate']->id) ? $rate['rate']->id : false;
        $exchangeRate = isset($rate['rates'][$exchangeRateId]['rate']) ? $rate['rates'][$exchangeRateId]['rate'] : 1;

        $principal = number_format((int)$ltl->principal * $exchangeRate,2,'.','');
        // $interest_rate = number_format($ltl->interest_rate * $exchangeRate,2,'.','');
        // $installment_amount = number_format($loan->installment_amount * $exchangeRate,2,'.','');/

        $cost_center = $this->financeService->cost_center_by_unit_dept($bank->unit_id, auth()->user()->employee['as_department_id']);

        $json_data = (object)[
            'source_point' => 'LONG TERM LOAN',
            'show_json_data' => 1,
            'details' => [
                ['key'=> 'LOAN CODE','value'=> $ltl->code],
                ['key'=> 'BANK','value'=> $bank->bank_name],
                ['key'=> 'PRINCIPAL AMOUNT','value'=> $principal],
                ['key'=> 'INTEREST RATE','value'=> $ltl->interest_rate],
                ['key'=> 'TOTAL QUARTER','value'=> $ltl->total_quarter],
                ['key'=> 'ONLY INTEREST QUARTER','value'=> $ltl->grace_period_quarter],
                ['key'=> 'INITIAL TOTAL INTEREST AMOUNT','value'=> $ltl->interest_amount],
                ['key'=> 'GRACE PERIOD','value'=> $ltl->grace_period],
                ['key'=> 'LOAN PERIOD','value'=> $ltl->loan_period],
                ['key'=> 'DRAW DATE','value'=> $ltl->start_date],
                ['key'=> 'MATURITY DATE','value'=> $ltl->end_date],
                ['key'=> 'CURRENCY','value'=> $ltl->currency],
            ],
            'subject_id' => $ltl->id,
            'subject_type' => 'ltl'
        ];

        // dd($json_data);

        $item_data = [];
        array_push($item_data, [
            'cost_centre_id' => $cost_center ? $cost_center->id : null,
            'chart_of_account_id' => $bank->chart_of_account_id,
            'debit' => $principal,
            'credit' => 0,
            'narration' => "LTL :: Code-$ltl->code  @ ".$bank->chartOfAccount->name." [".$bank->chartOfAccount->code."]",
            'type' => 'ltl',
            'source' => $ltl->id,
        ]);
        
        array_push($item_data, [
            'cost_centre_id' => $cost_center ? $cost_center->id : null,
            'chart_of_account_id' => $bank_loan_account->ltl_acc_id,
            'debit' => 0,
            'credit' => $principal,
            'narration' => "LTL :: $ltl->code @ ".$bank_loan_account->name." [".$bank_loan_account->code."]",
            'type' => 'ltl',
            'source' => $ltl->id
        ]);

        $x = $this->financeService->saveLedgerEntries(5, 
                                                    date('Y-m-d H:i:s',strtotime($ltl->start_date)), 
                                                    1, 
                                                    '', 
                                                    "LTL :: Code-$ltl->code  @ ".$bank->chartOfAccount->name." [".$bank->chartOfAccount->code."]", 
                                                    $item_data,
                                                    $exchangeRateId, 
                                                    0, 
                                                    0, 
                                                    0, 
                                                    $cost_center ? $cost_center->id : null, 
                                                    $json_data);

        Log::debug(print_r($x, true));

        return $x;
    }

    public function createDrawJournal(LTL $ltl, LTLDraw $draw)
    {
        // $loan = $data['loan'];
        $bank = BankAccount::with('chartOfAccount')->findOrFail($ltl->bank_id);
        // dd($bank);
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
        
        // dd($bank_loan_account);

        // $bank_loan_account=  DB::table('bank_coa as b')
        // ->leftJoin('pms.chart_of_accounts as coa','b.loan_acc_id','coa.id')
        // ->where('b.bank_id',$bank->bank_id)
        // ->where('b.unit_id',$bank->unit_id)
        // ->select('b.*','coa.name','coa.code')
        // ->first();

        $rate = getExchangeRates($ltl->currency_id, date('Y-m-d H:i:s'), date('Y-m-d H:i:s'));
        $exchangeRateId = isset($rate['rate']->id) ? $rate['rate']->id : false;
        $exchangeRate = isset($rate['rates'][$exchangeRateId]['rate']) ? $rate['rates'][$exchangeRateId]['rate'] : 1;

        $sanctionAmount = number_format((int)$ltl->principal * $exchangeRate,2,'.','');
        $drawAmount = number_format((int)$draw->draw_amount * $exchangeRate,2,'.','');
        // $interest_rate = number_format($ltl->interest_rate * $exchangeRate,2,'.','');
        // $installment_amount = number_format($loan->installment_amount * $exchangeRate,2,'.','');/

        $cost_center = $this->financeService->cost_center_by_unit_dept($bank->unit_id, auth()->user()->employee['as_department_id']);

        $json_data = (object)[
            'source_point' => 'LONG TERM LOAN',
            'show_json_data' => 1,
            'details' => [
                ['key'=> 'LOAN CODE','value'=> $ltl->code],
                ['key'=> 'BANK','value'=> $bank->bank_name],
                ['key'=> 'SANCTION AMOUNT','value'=> $sanctionAmount],
                ['key'=> 'DRAW AMOUNT','value'=> $drawAmount],
                ['key'=> 'DRAW DATE','value'=> $draw->draw_date],
                ['key'=> 'INTEREST RATE','value'=> $ltl->interest_rate],
                ['key'=> 'TOTAL QUARTER','value'=> $ltl->total_quarter],
                ['key'=> 'ONLY INTEREST QUARTER','value'=> $ltl->grace_period_quarter],
                ['key'=> 'INITIAL TOTAL INTEREST AMOUNT','value'=> $ltl->interest_amount],
                ['key'=> 'GRACE PERIOD','value'=> $ltl->grace_period],
                ['key'=> 'LOAN PERIOD','value'=> $ltl->loan_period],
                ['key'=> 'DRAW DATE','value'=> $ltl->start_date],
                ['key'=> 'MATURITY DATE','value'=> $ltl->end_date],
                ['key'=> 'CURRENCY','value'=> $ltl->currency],
                ['key'=> 'BANK REFERENCE NO','value'=> $ltl->reference_no],
            ],
            'subject_id' => $draw->id,
            'subject_type' => 'ltl draw'
        ];

        // dd($json_data);

        $item_data = [];
        array_push($item_data, [
            'cost_centre_id' => $cost_center ? $cost_center->id : null,
            'chart_of_account_id' => $bank->chart_of_account_id,
            'debit' => $drawAmount,
            'credit' => 0,
            'narration' => "LTL | DRAW :: Code-$ltl->code  @ ".$bank->chartOfAccount->name." [".$bank->chartOfAccount->code."]",
            'type' => 'ltl',
            'source' => $ltl->id,
        ]);
        
        array_push($item_data, [
            'cost_centre_id' => $cost_center ? $cost_center->id : null,
            'chart_of_account_id' => $bank_loan_account->ltl_acc_id,
            'debit' => 0,
            'credit' => $drawAmount,
            'narration' => "LTL | DRAW :: $ltl->code @ ".$bank_loan_account->name." [".$bank_loan_account->code."]",
            'type' => 'ltl draw',
            'source' => $draw->id
        ]);

        $x = $this->financeService->saveLedgerEntries(5, 
                                                    date('Y-m-d H:i:s',strtotime($ltl->start_date)), 
                                                    1, 
                                                    '', 
                                                    "LTL | DRAW :: Code-$ltl->code  @ ".$bank->chartOfAccount->name." [".$bank->chartOfAccount->code."]", 
                                                    $item_data,
                                                    $exchangeRateId, 
                                                    0, 
                                                    0, 
                                                    0, 
                                                    $cost_center ? $cost_center->id : null, 
                                                    $json_data);

        Log::debug(print_r($x, true));

        return $x;
    }

    public function processQuarterlyInterestPayment(LTLInstallment $installemnt, $paymentAmount)
    {
        $bank = BankAccount::with('chartOfAccount')->findOrFail($installemnt->ltl->bank_id);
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
                ['key'=> 'INTEREST RATE','value'=> $installemnt->ltl->interest_rate],
                ['key'=> 'INSTALLMENT TYPE','value'=> 'Quarterly'],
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
            ],
            'subject_id' => $installemnt->id,
            'subject_type' => 'ltl installment'
        ];
        $loanCode = $installemnt->ltl->code;

        $item_data = [];
        array_push($item_data, [
            'cost_centre_id' => $cost_center ? $cost_center->id : null,
            'chart_of_account_id' => $bank_loan_account->ltl_interest_payable_acc_id,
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
            'type' => 'ltl installemtn',
            'source' => $installemnt->id
        ]);

        $x = $this->financeService->saveLedgerEntries(5, 
                                                    date('Y-m-d H:i:s',strtotime($installemnt->ltl->start_date)), 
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

    public function processEarlySettle(LTL $ltl, $data) {
        //dd($data);
        $bank = BankAccount::with('chartOfAccount')->findOrFail($ltl->bank_id);
        $bank_loan_account =  DB::table('bank_coa as b')
            ->leftJoin('pms.chart_of_accounts as coa','b.ltl_acc_id','coa.id')
            ->leftJoin('pms.chart_of_accounts as coa1','b.ltl_interest_acc_id','coa1.id')
            ->leftJoin('pms.chart_of_accounts as coa2','b.ltl_interest_payable_acc_id','coa2.id')
            ->leftJoin('pms.chart_of_accounts as coa3','b.bank_charge_acc','coa3.id')
            ->where([['b.bank_id',$bank->bank_id],['b.unit_id',$bank->unit_id]])
            ->select('b.*','coa.name','coa.code','coa1.name as name1','coa1.code as code1','coa2.name as name2','coa2.code as code2','coa3.name as name3','coa3.code as code3')
            ->first();
        //dd($bank_loan_account);

        if (is_null($bank_loan_account)) {
            throw new UserDisplayableException("Bank COA not set up yet.");
        }
        
        foreach (['ltl_acc_id', 'ltl_interest_acc_id', 'ltl_interest_payable_acc_id'] as $o => $key) {
            if (is_null(collect($bank_loan_account)->toArray()[$key]) || collect($bank_loan_account)->toArray()[$key] == '') {
                throw new UserDisplayableException("Long term loan ledger account is not set up yet.");
            }
        }

        $rate = getExchangeRates($ltl->currency_id, date('Y-m-d H:i:s'), date('Y-m-d H:i:s'));
        
        $exchangeRateId = isset($rate['rate']->id) ? $rate['rate']->id : false;
        $exchangeRate = isset($rate['rates'][$exchangeRateId]['rate']) ? $rate['rates'][$exchangeRateId]['rate'] : 1;

        $principal = number_format((int)$ltl->principal * $exchangeRate,2,'.','');        

        if (!auth()->user()) {
            $departmentId = User::find($ltl->created_by)->employee['as_department_id'];
        } else {
            $departmentId = auth()->user()->employee['as_department_id'];
        }        

        $cost_center = $this->financeService->cost_center_by_unit_dept($bank->unit_id, $departmentId);
        
        $json_data = (object)[
            'source_point' => 'LONG TERM LOAN',
            'show_json_data' => 1,
            'details' => [
                ['key'=> 'LOAN CODE','value'=> $ltl->code],
                ['key'=> 'BANK','value'=> $bank->bank_name],
                ['key'=> 'PRINCIPAL AMOUNT','value'=> $principal],
                ['key'=> 'INTEREST RATE','value'=> $ltl->interest_rate],
                ['key'=> 'INSTALLMENT TYPE','value'=> $ltl->payment_frequency],
                ['key'=> 'Settlement DATE','value'=> $data['settlement_date']],
                ['key'=> 'PAYMENT TYPE','value'=> 'Early Settlement'],
                ['key'=> 'PAYMENT AMOUNT','value'=> $data['payment_amount']],
                ['key'=> 'TOTAL QUARTER','value'=> $ltl->total_quarter],
                ['key'=> 'ONLY INTEREST QUARTER','value'=> $ltl->grace_period_quarter],
                ['key'=> 'INITIAL TOTAL INTEREST AMOUNT','value'=> $ltl->interest_amount],
                ['key'=> 'GRACE PERIOD','value'=> $ltl->grace_period],
                ['key'=> 'LOAN PERIOD','value'=> $ltl->loan_period],
                ['key'=> 'DRAW DATE','value'=> $ltl->start_date],
                ['key'=> 'MATURITY DATE','value'=> $ltl->end_date],
                ['key'=> 'CURRENCY','value'=> $ltl->currency],
                ['key'=> 'LOAN TYPE','value'=> $ltl->loan_type]
            ],
            'subject_id' => $ltl->id,
            'subject_type' => 'ltl early settlement'
        ];
        $loanCode = $ltl->code;

        $item_data = [];

        // dd('payment: '.$paymentAmount, 'provision: '.$provisionAmount);
        array_push($item_data, [
            'cost_centre_id' => $cost_center ? $cost_center->id : null,
            'chart_of_account_id' => $bank_loan_account->bank_charge_acc,
            'debit' => $data['excise_duty'],
            'credit' => 0,
            'narration' => "LTL :: Code-$loanCode (Excise Duty) @ ".$bank_loan_account->name3." [".$bank_loan_account->code3."]",
            'type' => 'ltl installment',
            'source' => $ltl->id,
        ]); 

        array_push($item_data, [
            'cost_centre_id' => $cost_center ? $cost_center->id : null,
            'chart_of_account_id' => $bank_loan_account->ltl_acc_id,
            'debit' => $data['outstanding_payable'],
            'credit' => 0,
            'narration' => "LTL :: Code-$loanCode  @ ".$bank_loan_account->name." [".$bank_loan_account->code."]",
            'type' => 'ltl installment',
            'source' => $ltl->id,
        ]);

        array_push($item_data, [
            'cost_centre_id' => $cost_center ? $cost_center->id : null,
            'chart_of_account_id' => $bank_loan_account->ltl_interest_payable_acc_id,
            'debit' => $data['paid_interest_amount'],
            'credit' => 0,
            'narration' => "LTL :: Code-$loanCode  @ ".$bank_loan_account->name2." [".$bank_loan_account->code2."]",
            'type' => 'ltl installment',
            'source' => $ltl->id,
        ]);
        
        array_push($item_data, [
            'cost_centre_id' => $cost_center ? $cost_center->id : null,
            'chart_of_account_id' => $bank_loan_account->ltl_interest_acc_id,
            'debit' => $data['interest_payable'],
            'credit' => 0,
            'narration' => "LTL :: $loanCode @ ".$bank_loan_account->name1." [".$bank_loan_account->code1."]",
            'type' => 'ltl installemtn',
            'source' => $ltl->id
        ]); 
        
        array_push($item_data, [
            'cost_centre_id' => $cost_center ? $cost_center->id : null,
            'chart_of_account_id' => $bank->chartOfAccount->id,
            'debit' => 0,
            'credit' => $data['payment_amount'],
            'narration' => "LTL :: $loanCode @ ".$bank->chartOfAccount->name." [".$bank->chartOfAccount->code."]",
            'type' => 'ltl installemtn',
            'source' => $ltl->id
        ]); 

        // array_push($item_data, [
        //     'cost_centre_id' => $cost_center ? $cost_center->id : null,
        //     'chart_of_account_id' => $bank_loan_account->ltl_interest_acc_id,
        //     'debit' => $data['outstanding_payable'],
        //     'credit' => 0,
        //     'narration' => "LTL :: $loanCode @ ".$bank_loan_account->name." [".$bank_loan_account->code."]",
        //     'type' => 'ltl early settlement',
        //     'source' => $ltl->id
        // ]);

        // array_push($item_data, [
        //     'cost_centre_id' => $cost_center ? $cost_center->id : null,
        //     'chart_of_account_id' => $bank->chart_of_account_id,
        //     'debit' => 0,
        //     'credit' => $data['excise_duty'],
        //     'narration' => "LTL :: $loanCode @ ".$bank_loan_account->name." [".$bank_loan_account->code."]",
        //     'type' => 'ltl early settlement',
        //     'source' => $ltl->id
        // ]);

        // array_push($item_data, [
        //     'cost_centre_id' => $cost_center ? $cost_center->id : null,
        //     'chart_of_account_id' => $bank_loan_account->ltl_interest_payable_acc_id,
        //     'debit' => 0,
        //     'credit' => $data['interest_payable'],
        //     'narration' => "LTL :: Code-$loanCode  @ ".$bank->chartOfAccount->name." [".$bank->chartOfAccount->code."]",
        //     'type' => 'ltl early settlement',
        //     'source' => $ltl->id,
        // ]);

        // array_push($item_data, [
        //     'cost_centre_id' => $cost_center ? $cost_center->id : null,
        //     'chart_of_account_id' => $bank_loan_account->ltl_interest_payable_acc_id,
        //     'debit' => $provisionAmount,
        //     'credit' => 0,
        //     'narration' => "LTL :: Code-$loanCode  @ ".$bank->chartOfAccount->name." [".$bank->chartOfAccount->code."]",
        //     'type' => 'ltl early settlement',
        //     'source' => $ltl->id,
        // ]);

        // array_push($item_data, [
        //     'cost_centre_id' => $cost_center ? $cost_center->id : null,
        //     'chart_of_account_id' => $bank->chart_of_account_id,
        //     'debit' => 0,
        //     'credit' => $paymentAmount,
        //     'narration' => "LTL :: $loanCode @ ".$bank_loan_account->name." [".$bank_loan_account->code."]",
        //     'type' => 'ltl early settlement',
        //     'source' => $ltl->id
        // ]);

        //dd($item_data);

        $x = $this->financeService->saveLedgerEntries(5, 
            date('Y-m-d H:i:s', strtotime($ltl->start_date)), 
            1, 
            '', 
            "LTL Early Settlement", 
            $item_data,
            $exchangeRateId, 
            0, 
            0, 
            0, 
            getCostCentreCompany($cost_center->id),
            $json_data);

            return $x;
    }

    public function processQuarterlyPrincipalPayment(LTLInstallment $installemnt, $paymentAmount)
    {
        $bank = BankAccount::with('chartOfAccount')->findOrFail($installemnt->ltl->bank_id);
        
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
                ['key'=> 'INTEREST RATE','value'=> $installemnt->ltl->interest_rate],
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
            'type' => 'ltl installemtn',
            'source' => $installemnt->id
        ]);

        $x = $this->financeService->saveLedgerEntries(5, 
                                                    date('Y-m-d H:i:s',strtotime($installemnt->ltl->start_date)), 
                                                    1, 
                                                    '', 
                                                    "LTL Principal Payment", 
                                                    $item_data,
                                                    $exchangeRateId, 
                                                    0, 
                                                    0, 
                                                    0, 
                                                    $cost_center ? $cost_center->id : null, 
                                                    $json_data);

        Log::debug(print_r($x, true));

        return $x;
    }
}
