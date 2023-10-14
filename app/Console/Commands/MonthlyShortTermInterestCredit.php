<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use App\Services\Finance\FinanceService;
use App\Models\PmsModels\Accounts\FinShortTermLoanInterest;

class MonthlyShortTermInterestCredit extends Command
{
    public $financeService;

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'loan:short-term-interest-debit';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Short term interest debit transaction';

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
        try {
            $installments = FinShortTermLoanInterest::
							where('installment_at', Carbon::now()->format('Y-m-d'))
							->where('cycle', 'monthly')
							->where('status', FinShortTermLoanInterest::STATUS_DRAFT)
							->get();

            foreach($installments as $installment) {
                $rate = getExchangeRates($installment->loan->currency_id, date('Y-m-d H:i:s'), date('Y-m-d H:i:s'));
                $exchangeRateId = isset($rate['rate']->id) ? $rate['rate']->id : false;

                $json_data = (object)[
                    'source_point' => 'SHORT TERM LOAN INTEREST INSTALLMENT',
                    'show_json_data' => 1,
                    'details' => [
                        ['key'=> 'CODE','value'=> $installment->loan->code],
                        ['key'=> 'PRINCIPAL AMOUNT','value'=> $installment->loan->principal],
                        ['key'=> 'INTEREST RATE','value'=> $installment->loan->interest_rate],
                        ['key'=> 'INSTALLMENT DATE','value'=> $installment->installment_at],
                        ['key'=> 'INSTALLMENT NO.','value'=> $installment->installment_no],
                        ['key'=> 'DAYS IN THIS MONTH','value'=> $installment->num_of_days],
                        ['key'=> 'DAILY INTEREST RATE','value'=> $installment->loan->daily_interest_rate],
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
                    'credit' => $installment->interest_amount,
                    'narration' => "INTEREST INSTALLMENT :: $installment->installment_no of " . $installment->loan->name,
                    'type' => 'loan inerest',
                    'source' => $installment->id,
                ]);

                $this->financeService->saveLedgerEntries(5, date('Y-m-d H:i:s'), 1, '', 'LOAN', $item_data,$exchangeRateId, 0, 0, 0, '', $json_data);

                $installment->status = FinShortTermLoanInterest::STATUS_CREDITED_ON_JOURNAL;
                $installment->save();

                DB::commit();

                return true;
            }
        } catch (\Exception $exception) {
            DB::rollBack();
            
            return response()->json(['message' => $exception->getMessage()], 500);
        }
        
        return 0;
    }
}
