<?php
namespace App\Services\Finance;

use App\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use App\Models\PmsModels\Accounts\Fdr;
use App\Models\PmsModels\Accounts\LTL;
use App\Models\PmsModels\Accounts\Entry;
use App\Services\Finance\FinanceService;
use App\Exceptions\UserDisplayableException;
use App\Models\PmsModels\Accounts\BankAccount;
use App\Models\PmsModels\Accounts\LTLInstallment;
use App\Models\PmsModels\Accounts\LoanInterestProvision;
use Illuminate\Http\Resources\Json\JsonResource;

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

            $ltl = LTL::create([
                'unit_id' => $request->unit_id,
                'bank_id' => (int)$request->bank_id,
                'currency_id' => (int)$request->currency_id,
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
                'sattlement_date' => null,
                'loan_period' => $request->loan_periods,
                'grace_period' => $request->grace_period,
                'principal' => $request->principal,
                'interest_rate' => $request->interest_rate,
                'interest_amount' => $request->interest_amount,
                'adjustment' => $request->adjustment,
                'total_quarter' => $request->total_number_of_quarter,
                'grace_period_quarter' => $request->only_interest_payable_quarter,
            ]);

            foreach ($request->payment_table as $payment) {
                $installment = $ltl->installments()->create([
                    'installment_no' => $payment['serial'],
                    'installment_date' => $payment['date'],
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
                    'interest' => $payment['interest_amount'],
                    'principal' => $payment['principal'],
                    'outstanding' => $payment['outstanding_amount']
                ]);
            }

            $data['status'] = 'success';
            $data['message'] = 'Data has been saved';

            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();

            $data['message'] = $th->getMessage();
        }
        return $data;
    }
}
