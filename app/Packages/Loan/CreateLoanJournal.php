<?php

namespace App\Packages\Loan;

use App\Services\Finance\FinanceService;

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

        dd($loan);

        $rate = getExchangeRates($loan->bank_account_id, date('Y-m-d H:i:s'), date('Y-m-d H:i:s'));
        $exchangeRateId = isset($rate['rate']->id) ? $rate['rate']->id : false;

        $json_data = (object)[
            'source_point' => 'SHORT TERM LOAN',
            'show_json_data' => 1,
            'details' => [
                ['key'=> 'CODE','value'=> $loan->code],
                ['key'=> 'PRINCIPAL AMOUNT','value'=> $loan->principal],
                ['key'=> 'INTEREST RATE','value'=> $loan->interest_rate],
            ],
            'subject_id' => $loan->id,
            'subject_type' => 'short term loan'
        ];

        $item_data = [];
        array_push($item_data, [
            'cost_centre_id' => '',
            'chart_of_account_id' => '',
            'debit' => $loan->principal,
            'credit' => 0,
            'narration' => "LOAN :: $loan->code",
            'type' => 'loan',
            'source' => $loan->id,
        ]);
        array_push($item_data, [
            'cost_centre_id' => '',
            'chart_of_account_id' => '',
            'debit' => 0,
            'credit' => $loan->principal,
            'narration' => "LOAN :: $loan->code",
            'type' => 'loan',
            'source' => $loan->id
        ]);

        $this->_financeService->saveLedgerEntries(5, date('Y-m-d H:i:s'), 1, '', 'LOAN', $item_data,$exchangeRateId, 0, 0, 0, '', $json_data);

        return $next($data);
    }
}