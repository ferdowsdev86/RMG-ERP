<?php

namespace App\Packages\Loan;

use App\Services\Finance\FinanceService;

class CreateInstallmentQuarterJournal
{
    private $_financeService;

    public function __construct(FinanceService $financeService)
    {
        $this->_financeService = $financeService;
    }
    public function __invoke(array $data, \Closure $next)
    {
        $loan = $data['loan'];
        $installments = $data['loan']->stlInterests;
        dd($installments);

        foreach($installments as $installment) {
            $rate = getExchangeRates($loan->bank_account_id, date('Y-m-d H:i:s'), date('Y-m-d H:i:s'));
        $exchangeRateId = isset($rate['rate']->id) ? $rate['rate']->id : false;

        $json_data = (object)[
            'source_point' => 'SHORT TERM LOAN INTEREST INSTALLMENT',
            'show_json_data' => 1,
            'details' => [
                ['key'=> 'CODE','value'=> $loan->code],
                ['key'=> 'PRINCIPAL AMOUNT','value'=> $loan->principal],
                ['key'=> 'INTEREST RATE','value'=> $loan->interest_rate],
                ['key'=> 'QUARTER END DATE','value'=> $installment->quarter_end_date],
                ['key'=> 'QUARTER NO.','value'=> $installment->quarter_no],
                ['key'=> 'DAYS IN THIS QUARTER','value'=> $installment->num_of_days],
                ['key'=> 'DAILY INTEREST RATE','value'=> $installment->daily_interest_rate],
                ['key'=> 'INTEREST AMOUNT','value'=> $installment->interest_amount],
            ],
            'subject_id' => $installment->id,
            'subject_type' => 'short term loan interest'
        ];

        $item_data = [];
        array_push($item_data, [
            'cost_centre_id' => '',
            'chart_of_account_id' => '',
            'debit' => 0,
            'credit' => $installment->interest,
            'narration' => "INTEREST INSTALLMENT :: $installment->quarter_no",
            'type' => 'loan inerest',
            'source' => $installment->id,
        ]);

        $this->_financeService->saveLedgerEntries(5, date('Y-m-d H:i:s'), 1, '', 'LOAN', $item_data,$exchangeRateId, 0, 0, 0, '', $json_data);
        }

        return $next($data);
    }
}