<?php

namespace App\Packages\Loan;

use App\Exceptions\UserDisplayableException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Services\Finance\FinanceService;
use App\Models\PmsModels\Accounts\BankAccount;

class CreateLoanJournal
{
    private $_financeService;

    public function __construct(FinanceService $financeService)
    {
        $this->_financeService = $financeService;
    }

    public function __invoke(array $data, \Closure $next)
    {
        $loan = $data['loan'];
        $bank = BankAccount::with('chartOfAccount')->findOrFail($loan->bank_account_id);
        // dd($bank);
        $bank_loan_account=  DB::table('bank_coa as b')
                                ->leftJoin('pms.chart_of_accounts as coa','b.stl_acc_id','coa.id')
                                ->where([['b.bank_id',$bank->bank_id],['b.unit_id',$bank->unit_id]])
                                ->select('b.*','coa.name','coa.code')
                                ->first();

        if (is_null($bank_loan_account)) {
            throw new UserDisplayableException("Bank COA not set up yet.");
        }
        // dd($bank_loan_account);

        // $bank_loan_account=  DB::table('bank_coa as b')
        // ->leftJoin('pms.chart_of_accounts as coa','b.loan_acc_id','coa.id')
        // ->where('b.bank_id',$bank->bank_id)
        // ->where('b.unit_id',$bank->unit_id)
        // ->select('b.*','coa.name','coa.code')
        // ->first();

        $rate = getExchangeRates($loan->currency_id, date('Y-m-d H:i:s'), date('Y-m-d H:i:s'));
        $exchangeRateId = isset($rate['rate']->id) ? $rate['rate']->id : false;
        $exchangeRate = isset($rate['rates'][$exchangeRateId]['rate']) ? $rate['rates'][$exchangeRateId]['rate'] : 1;

        $principal = number_format($loan->principal * $exchangeRate,2,'.','');
        $interest_rate = number_format($loan->interest_rate * $exchangeRate,2,'.','');
        // $installment_amount = number_format($loan->installment_amount * $exchangeRate,2,'.','');/

        $cost_center = $this->_financeService->cost_center_by_unit_dept($bank->unit_id, auth()->user()->employee['as_department_id']);


        $json_data = (object)[
            'source_point' => 'SHORT TERM LOAN',
            'show_json_data' => 1,
            'details' => [
                ['key'=> 'LOAN CODE','value'=> $loan->code],
                ['key'=> 'LOAN NAME','value'=> $loan->name],
                ['key'=> 'BANK','value'=> $bank->bank_name],
                ['key'=> 'PRINCIPAL AMOUNT','value'=> $principal],
                ['key'=> 'INTEREST RATE','value'=> $interest_rate],
                ['key'=> 'TOTAL INSTALLMENT','value'=> $loan->number_of_installments],
                ['key'=> 'DRAW DATE','value'=> $loan->draw_date],
                ['key'=> 'MATURITY DATE','value'=> $loan->maturity_date],
                ['key'=> 'SETTLEMENT DATE','value'=> $loan->satelment_date],
                ['key'=> 'CURRENCY','value'=> optional($loan->currency)->code],
            ],
            'subject_id' => $loan->id,
            'subject_type' => 'stl'
        ];

        $item_data = [];
        array_push($item_data, [
            'cost_centre_id' => $cost_center ? $cost_center->id : null,
            'chart_of_account_id' => $bank->chart_of_account_id,
            'debit' => $principal,
            'credit' => 0,
            'narration' => "STL :: Code-$loan->code  @ ".$bank->chartOfAccount->name." [".$bank->chartOfAccount->code."]",
            'type' => 'stl',
            'source' => $loan->id,
        ]);
        
        array_push($item_data, [
            'cost_centre_id' => $cost_center ? $cost_center->id : null,
            'chart_of_account_id' => $bank_loan_account->stl_acc_id,
            'debit' => 0,
            'credit' => $principal,
            'narration' => "STL :: $loan->code @ ".$bank_loan_account->name." [".$bank_loan_account->code."]",
            'type' => 'stl',
            'source' => $loan->id
        ]);

        $x = $this->_financeService->saveLedgerEntries(5, 
                                                    date('Y-m-d H:i:s',strtotime($loan->draw_date)), 
                                                    1, 
                                                    '', 
                                                    "STL :: Code-$loan->code  @ ".$bank->chartOfAccount->name." [".$bank->chartOfAccount->code."]", 
                                                    $item_data,
                                                    $exchangeRateId, 
                                                    0, 
                                                    0, 
                                                    0, 
                                                    $cost_center ? $cost_center->id : null, 
                                                    $json_data);
        Log::debug(print_r($x, true));
        return $next($data);
    }
    
}