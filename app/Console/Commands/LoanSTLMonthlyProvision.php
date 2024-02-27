<?php
namespace App\Console\Commands;

use Exception;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Models\PmsModels\Accounts\Loan;
use App\Models\PmsModels\Accounts\BankAccount;
use App\Models\PmsModels\Accounts\LoanInterest;
use App\Models\PmsModels\Accounts\LoanInterestProvision;

class LoanSTLMonthlyProvision extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'loan:stl-monthly-provision';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create STL Loan Monthly Provision and Provision Journal';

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
        try {
            $now = Carbon::now()->endOfMonth();

            $monthEnd = $now->format('Y-m-d');

            $loans = Loan::where('is_sattle', false)->get();
            // print_r($loans);

            $loans->map(function ($loan) use ($monthEnd) {
                $loanInterest = LoanInterest::where('loan_id', $loan->id)->where('installment_at', $monthEnd)->where('cycle', 'monthly');
                
                if (!$loanInterest->exists()) {
                    $monthly = $loan->interests->where('cycle', 'monthly')->last();

                    $endOfInstallmentDate = $monthEnd;
                    $isMaturityIsLessThanEndOfThisMonth = Carbon::parse($loan->maturity_date)->lte($monthEnd);
                    if ($isMaturityIsLessThanEndOfThisMonth) {
                        $endOfInstallmentDate = Carbon::parse($loan->maturity_date);
                    }
                    $data = [];

                    $data['installment_at'] = $endOfInstallmentDate;
                    $data['num_of_days'] = is_null($monthly) ? Carbon::parse($endOfInstallmentDate)->diffInDays(Carbon::parse($loan->draw_date)) : Carbon::parse($endOfInstallmentDate)->diffInDays(Carbon::parse($monthly->installment_at));
                    $data['interest_amount'] = number_format($data['num_of_days'] * $loan->daily_interest_rate, 2, '.', '');
                    $data['remarks'] = '';
                    $data['status'] = LoanInterest::STATUS_DRAFT;
                    $data['installment_no'] = is_null($monthly) ? 1 : intval($monthly->installment_no) + 1;

                    $provision = $loan->interests()->create($data);

                    $bank = BankAccount::with('chartOfAccount')->findOrFail($loan->bank_account_id);

                    $bank_loan_account=  DB::table('bank_coa as b')
                                            ->leftJoin('pms.chart_of_accounts as coa','b.stl_acc_id','coa.id')
                                            ->where('b.bank_id',$bank->bank_id)
                                            ->where('b.unit_id',$bank->unit_id)
                                            ->select('b.*','coa.name','coa.code')
                                            ->first();

                    $rate = getExchangeRates($loan->currency_id, date('Y-m-d H:i:s'), date('Y-m-d H:i:s'));
                    $exchangeRateId = isset($rate['rate']->id) ? $rate['rate']->id : false;
                    $exchangeRate = isset($rate['rates'][$exchangeRateId]['rate']) ? $rate['rates'][$exchangeRateId]['rate'] : 1;

                    // store data into loan_interest_provisions
                    $loan->loanInterest()->create([
                        'interest_date' => $endOfInstallmentDate,
                        'days' => is_null($monthly) ? Carbon::parse($endOfInstallmentDate)->diffInDays(Carbon::parse($loan->draw_date)) : Carbon::parse($endOfInstallmentDate)->diffInDays(Carbon::parse($monthly->installment_at)),
                        'interest_rate' => $loan->daily_interest_rate,
                        'interest_amount' => number_format($data['num_of_days'] * $loan->daily_interest_rate, 2, '.', ''),
                        'debit_acc' => $bank_loan_account->stl_interest_acc_id,
                        'credit_acc' => $bank_loan_account->stl_interest_payable_acc_id,
                        'form_date' => is_null($monthly) ? $loan->draw_date : Carbon::parse($endOfInstallmentDate)->startOfMonth(),
                        'to_date' => $endOfInstallmentDate,
                        'status' => 0,
                        'source' => Loan::STL_SOURCE
                    ]);
                }
            });

            // DB::rollBack();
            DB::commit();

            return 0;
        } catch (Exception $ex) {
            DB::rollBack();

            Log::warning("Unable to process $this->signature due to ". $ex->getMessage());
        }
        
    }
}
