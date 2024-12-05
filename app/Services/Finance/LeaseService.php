<?php
namespace App\Services\Finance;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use App\Models\PmsModels\Accounts\Lease;
use App\Models\PmsModels\Accounts\BankAccount;
use App\Models\PmsModels\Accounts\ChartOfAccount;
use App\Models\PmsModels\Accounts\ChequeBookPage;
use App\Models\PmsModels\Accounts\ChequeRegister;
use App\Models\PmsModels\Accounts\LeaseInstallment;
use App\Models\PmsModels\Accounts\LoanInterestProvision;

class LeaseService
{
    private $financeService;

    public function __construct(FinanceService $financeService)
    {
        $this->financeService = $financeService;
    }

    public function index()
    {
        return [
            'units' => collect(unit_by_id())->where('hr_unit_id','<>',5)->all(),
            'banks' => DB::table('pms.bank_accounts as b')
            ->leftJoin('hr_unit as u','b.unit_id','u.hr_unit_id')
            ->selectRaw("b.id,b.unit_id,CONCAT(CONCAT(b.bank_name,' (',b.number),')') as bank")
            ->get()->keyBy('id'),
            'assets' => ChartOfAccount::where('account_group_id',137)->select('id','name','code')->get()->keyBy('id')//Cost- property, plant and equipment
        ];
    }

    public function dataTable($request)
    {
        $query = Lease::with('installments')
        ->when(isset($request->code) && !empty($request->code),function($q) use ($request){
            $q->where('reference_code','LIKE',"%{$request->code}%");
        })
        ->when(isset($request->unit_id) && !empty($request->unit_id),function($q) use ($request){
            $q->whereIn('unit_id',$request->unit_id);
        })
        ->when(isset($request->da_id) && !empty($request->da_id),function($q) use ($request){
            $q->where('da_id',$request->da_id);
        })
        ->when(isset($request->cb_id) && !empty($request->cb_id),function($q) use ($request){
            $q->where('cb_id',$request->cb_id);
        })
        ->when(isset($request->status) && !empty($request->status),function($q) use ($request){
            $q->where('status',$request->status);
        })
        ->when(isset($request->from_opening_date) && !empty($request->from_opening_date) && isset($request->to_opening_date) && !empty($request->to_opening_date),function($q) use ($request){
            $q->whereBetween('opening_date',[$request->from_opening_date,$request->to_opening_date]);
        })
        ->when(isset($request->from_maturity_date) && !empty($request->from_maturity_date) && isset($request->to_maturity_date) && !empty($request->to_maturity_date),function($q) use ($request){
            $q->whereBetween('maturity_date',[$request->from_maturity_date,$request->to_maturity_date]);
        })
        ->when($request->filled('orderBy') && $request->filled('orderDir'), function ($q) use ($request) {
            $q->orderBy($request->get('orderBy'), $request->get('orderDir'));
        })
        ->when(!$request->filled('orderBy') && !$request->filled('orderDir'), function ($q) use ($request) {
            $q->orderByDesc('id');
        });

        if ($request->per_page == 'All' && $query->count() > 0) {
            $per_page = $query->count();
        } else if ($request->per_page == 'All' && $query->count() == 0) {
            $per_page = 1;
        } else {
            $per_page = $request->per_page;
        }

        return $query->paginate($per_page);
    }

    public function payment_list()
    {
        return DB::table('pms.lease_installments as li')
        ->join('pms.lease as l','li.lease_id','l.id')
        ->join('pms.bank_accounts as bank','l.cb_id','bank.id')
        ->join('pms.chart_of_accounts as asset','l.da_id','asset.id')
        ->join('hr_unit as u','l.unit_id','u.hr_unit_id')
        ->select('li.*','l.code', 'l.reference_code', 'l.unit_id', 'l.da_id', 'l.cb_id','l.amount','asset.name as asset_coa',
        'bank.bank_name as bank_name','bank.number as bank_acc_no','u.hr_unit_name','u.hr_unit_short_name')
        ->where([['li.status','<>',1],['li.end_date','<=',date('Y-m-d')]])
        ->get();
    }

    private function code_generate($request)
    {
        $replacements = [
            'MBM-2' => 'MBM2',
            'CEW-1' => 'CEW1',
            'FCL-1' => 'FCL1',
            'FCL-2' => 'FCL2',
            'CEW-2' => 'CEW2'
        ];

        $code = 'LEASE-'.str_replace(array_keys($replacements), array_values($replacements), unit_by_id()[$request->unit_id]['hr_unit_short_name']).'-'.date('ym').rand(111,999);
        if(Lease::where('code',$code)->exists())
        {
            return $this->code_generate($request);
        }else{
            return $code;
        }
    }

    public function store($request)
    {
        $data['status'] = 'error';
        DB::beginTransaction();
        try {
            $code = $this->code_generate($request);
            $interest_info = [];
            $interest_info[] = [
                'interest_rate' => $request->interest_rate,
                'date' => $request->opening_date
            ];
            $lease = Lease::create(collect($request->validated())->merge(['code'=>$code,'interest_info'=>$interest_info,'created_by'=>auth()->user()->id])->all());

            $journal = $this->lease_journal($lease);
            if($journal['status'] == 'error')
            {
                DB::rollBack();
                $data['message'] = $journal['message'];
                return $data;
            }
            if($lease)
            {
                $lease_installment = $this->lease_installment($lease,$request->paymentData);
                if($lease_installment['status'] == 'error')
                {
                    DB::rollBack();
                    $data['message'] = $lease_installment['message'];
                    return $data;
                }
                $data['status'] = 'success';
                $data['message'] = 'Data has been saved';
            }else{
                $data['message'] = 'Failed to save data';
            }

            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            $data['message'] = $th->getMessage();
        }
        return $data;
    }

    public function update($request)
    {
        $data['status'] = 'error';
        DB::beginTransaction();
        try {

            $lease = Lease::find($request->id);
            $lease->update(collect($request->all())->only(['total_installment_amount', 'interest_amount',
             'interest_rate','interest_info','remarks'])->merge( ['updated_by'=>auth()->user()->id])->all());
            if($lease)
            {
                $installments = collect($request->installments)->where('status','<>',1)->all();

                if(count($installments) > 0)
                {
                    $lease_installment = $this->lease_installment_update($lease,$installments);
                    if($lease_installment['status'] == 'error')
                    {
                        DB::rollBack();
                        $data['message'] = $lease_installment['message'];
                        return $data;
                    }
                }

                $data['status'] = 'success';
                $data['message'] = 'Data has been updated';
            }else{
                $data['message'] = 'Failed to update data';
            }

            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            $data['message'] = $th->getMessage();
        }
        return $data;
    }

    protected function lease_account($bank_id,$unit_id)
    {
        return DB::table('bank_coa')
            ->where('bank_id',$bank_id)
            ->where('unit_id',$unit_id)
            ->first();
    }

    protected function lease_journal($lease)
    {
        $data['status'] = 'error';
        DB::beginTransaction();
        try {
            $credit_bank = BankAccount::with('chartOfAccount')->find($lease->cb_id);
            $lease_bank = $this->lease_account($credit_bank->bank_id,$credit_bank->unit_id);
            $rate = getExchangeRates(1, date('Y-m-d H:i:s'), date('Y-m-d H:i:s'));
            $exchangeRateId = isset($rate['rate']->id) ? $rate['rate']->id : false;
            // $exchangeRate = isset($rate['rates'][$exchangeRateId]['rate']) ? $rate['rates'][$exchangeRateId]['rate'] : 1;
            $cost_center = $this->financeService->cost_center_by_unit_dept($lease->unit_id,auth()->user()->employee['as_department_id']);
            if($lease->da_id && $lease_bank->lease_acc_id)
            {
                $json_data = (object)[
                    'source_point' => 'LEASE',
                    'show_json_data' => 1,
                    'details' => [
                        ['key'=> 'ERP CODE','value'=> $lease->code],
                        ['key'=> 'REFERENCE CODE','value'=> $lease->reference_code],
                        ['key'=> 'AMOUNT','value'=> $lease->amount],
                        ['key'=> 'INTEREST RATE','value'=> $lease->interest_rate.'%'],
                        ['key'=> 'TOTAL YEARS','value'=> $lease->total_years],
                        ['key'=> 'TOTAL INSTALLMENT','value'=> $lease->total_installment],
                        ['key'=> 'DRAW DATE','value'=> date('d-M-Y',strtotime($lease->opening_date))],
                        ['key'=> 'MATURITY DATE','value'=> date('d-M-Y',strtotime($lease->maturity_date))],
                        ['key'=> 'CURRENCY','value'=> 'BDT'],
                    ],
                    'subject_id' => $lease->id,
                    'subject_type' => 'lease'
                ];

                $item_data = [];
                array_push($item_data, [
                    'cost_centre_id' => $cost_center ? $cost_center->id : null,
                    'chart_of_account_id' => $lease->da_id,
                    'debit' => $lease->amount,
                    'credit' => 0,
                    'narration' => "",
                    'type' => 'lease',
                    'source' => $lease->id,
                ]);
                array_push($item_data, [
                    'cost_centre_id' => $cost_center ? $cost_center->id : null,
                    'chart_of_account_id' => $lease_bank->lease_acc_id,
                    'debit' => 0,
                    'credit' => $lease->amount,
                    'narration' => "",
                    'type' => 'lease',
                    'source' => $lease->id
                ]);
                $journal = $this->financeService->saveLedgerEntries(5, date('Y-m-d H:i:s',strtotime($lease->opening_date)), 1, '', 'LEASE', $item_data, $exchangeRateId, 0, 0, 0, ($cost_center ? $cost_center->company_id : 0), $json_data);
                if($journal['success'] == true)
                {
                    $data['status'] = 'success';
                }else{
                    $data['message'] = 'Failed!';
                }
            }else{
                $data['message'] = 'Chart of account data found!';
            }
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            $data['message'] = $th->getMessage();
        }
        return $data;
    }

    protected function lease_installment($lease,$paymentData)
    {
        $data['status'] = 'error';
        DB::beginTransaction();
        try {
            $credit_bank = BankAccount::with('chartOfAccount')->find($lease->cb_id);
            $lease_bank = $this->lease_account($credit_bank->bank_id,$credit_bank->unit_id);
            $payment_data = [];
            $interest_provisions = [];
            if($lease_bank->int_exp_acc_id && $lease_bank->int_lease_finance_acc_id)
            {

                $created_at = date('Y-m-d H:i:s');
                foreach ($paymentData as $key => $payment) {
                    $payment['serial'] = $key+1;
                    $payment['lease_id'] = $lease->id;
                    $payment['created_at'] = $created_at;

                    $start_date = $payment['start_date'];
                    $month_end_date = date('Y-m-t',strtotime($payment['start_date']));
                    if($month_end_date !== $payment['end_date'])
                    {
                        $days = Carbon::parse(date('Y-m-d',strtotime($month_end_date.' +1 day')))->diffInDays(Carbon::parse($start_date));

                        $provision_interest_amount = number_format($payment['per_day_interest'] * $days,2,'.','');
                        $payment['remaining_interest_amount'] = $payment['interest_amount'] - $provision_interest_amount;
                        // dd($start_date,$month_end_date,$days, $provision_interest_amount,$payment['remaining_interest_amount']);
                        $interest_provisions[] = [
                            'subject_id' =>  $lease->id,
                            'subject_type' => 'App\Models\PmsModels\Accounts\Lease',
                            'interest_date' => $month_end_date,
                            'days' => $days,
                            'interest_rate' => $payment['per_day_interest'],
                            'interest_amount' => $provision_interest_amount,
                            'debit_acc' => $lease_bank->int_exp_acc_id,
                            'credit_acc' => $lease_bank->int_lease_finance_acc_id,
                            'created_at' => $created_at,
                            'form_date' => $start_date,
                            'to_date' => $month_end_date,
                            'source' => 3
                        ];
                    }else{
                        $payment['remaining_interest_amount'] = $payment['interest_amount'];
                    }
                    $payment_data[] = $payment;
                }
            }else{
                if(!$lease_bank->int_exp_acc_id)
                {
                    $data['message'] = 'Interest expense chart of account data not found';
                }elseif (!$lease_bank->int_lease_finance_acc_id) {
                    $data['message'] = 'Interest on lease liability chart of account data not found';
                }else{
                    $data['message'] = 'Interest expense and interest on lease liability chart of account data not found';
                }
            }

            if(count($payment_data) > 0)
            {
                $result = LeaseInstallment::insert($payment_data);
                if(count($interest_provisions) > 0)
                {
                    LoanInterestProvision::insert($interest_provisions);
                }
                if($result)
                {
                    $data['status'] = 'success';
                }else{
                    $data['message'] = 'Failed to save lease installment data';
                }
            }else{
                $data['message'] = 'No lease installment data found';
            }

            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            $data['message'] = $th->getMessage();
        }
        return $data;
    }

    protected function lease_installment_update($lease,$installments)
    {
        $data['status'] = 'error';
        DB::beginTransaction();
        try {
            $credit_bank = BankAccount::with('chartOfAccount')->find($lease->cb_id);
            $lease_bank = $this->lease_account($credit_bank->bank_id,$credit_bank->unit_id);
            $interest_provisions = [];
            foreach ($installments as $key => $payment) {

                $start_date = $payment['start_date'];
                $month_end_date = date('Y-m-t',strtotime($payment['start_date']));
                $counter = 0;
                if($month_end_date !== $payment['end_date'])
                {
                    $days = Carbon::parse(date('Y-m-d',strtotime($month_end_date.' +1 day')))->diffInDays(Carbon::parse($start_date));

                    $provision_interest_amount = number_format($payment['per_day_interest'] * $days,2,'.','');
                    $payment['remaining_interest_amount'] = $payment['interest_amount'] - $provision_interest_amount;
                    // dd($start_date,$month_end_date,$days, $provision_interest_amount,$payment['remaining_interest_amount']);
                    $interest_provisions[] = [
                        'subject_id' =>  $payment['lease_id'],
                        'subject_type' => 'App\Models\PmsModels\Accounts\Lease',
                        'interest_date' => $month_end_date,
                        'days' => $days,
                        'interest_rate' => $payment['per_day_interest'],
                        'interest_amount' => $provision_interest_amount,
                        'debit_acc' => $lease_bank->int_exp_acc_id,
                        'credit_acc' => $lease_bank->int_lease_finance_acc_id,
                        'created_at' => date('Y-m-d H:i:s'),
                        'form_date' => $start_date,
                        'to_date' => $month_end_date,
                        'source' => 3
                    ];
                }else{
                    $payment['remaining_interest_amount'] = $payment['interest_amount'];
                }
                $update = LeaseInstallment::find($payment['id'])->update(collect($payment)->only([
                    "opening_amount", "installment_amount","principle_amount","interest_amount",
                    "remaining_interest_amount","closing_amount","interest_rate","per_day_interest"
                ])->merge( ['updated_at'=>date('Y-m-d H:i:s')])->all());
                if($update)
                {
                    $counter++;
                }
            }
            if(count($interest_provisions) > 0)
            {
                LoanInterestProvision::insert($interest_provisions);
            }
            if($counter > 0)
            {
                $data['status'] = 'success';
            }else{
                $data['message'] = 'Failed to update lease installment data';
            }
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            $data['message'] = $th->getMessage();
        }
        return $data;
    }

    public function payment_update($request)
    {
        $data['status'] = 'error';
        DB::beginTransaction();
        try {
            $bank_accounts = BankAccount::with('chartOfAccount')->whereIn('id',[$request->cb_id,$request->payee_bank_id])->get()->keyBy('id');
            $debit_bank = $bank_accounts[$request->cb_id];
            $credit_bank = $bank_accounts[$request->payee_bank_id];
            $lease_bank = $this->lease_account($debit_bank->bank_id,$debit_bank->unit_id);
            $rate = getExchangeRates(1, date('Y-m-d H:i:s'), date('Y-m-d H:i:s'));
            $exchangeRateId = isset($rate['rate']->id) ? $rate['rate']->id : false;
            // $exchangeRate = isset($rate['rates'][$exchangeRateId]['rate']) ? $rate['rates'][$exchangeRateId]['rate'] : 1;
            $cost_center = $this->financeService->cost_center_by_unit_dept($request->unit_id,auth()->user()->employee['as_department_id']);
            if($lease_bank->lease_acc_id && $credit_bank->chart_of_account_id)
            {
                $json_data = (object)[
                    'source_point' => 'LEASE PAYMENT',
                    'show_json_data' => 1,
                    'details' => [
                        ['key'=> 'ERP CODE','value'=> $request->code],
                        ['key'=> 'REFERENCE CODE','value'=> $request->reference_code],
                        ['key'=> 'LEASE AMOUNT','value'=> number_format($request->amount,2,'.',',')],
                        ['key'=> 'INSTALLMENT NO.','value'=> $request->serial],
                        ['key'=> 'OPENING AMOUNT','value'=> number_format($request->opening_amount,2,'.',',')],
                        ['key'=> 'INSTALLMENT AMOUNT','value'=> number_format($request->installment_amount,2,'.',',')],
                        ['key'=> 'PRINCIPLE AMOUNT','value'=> number_format($request->principle_amount,2,'.',',')],
                        ['key'=> 'INTEREST AMOUNT','value'=> number_format($request->interest_amount,2,'.',',')],
                        ['key'=> 'CLOSING AMOUNT','value'=>number_format( $request->closing_amount,2,'.',',')],
                        ['key'=> 'INTEREST RATE','value'=> $request->interest_rate.'%'],
                        ['key'=> 'PAYMENT TYPE','value'=> $request->payment_type == 1 ? 'CHEQUE' : 'BANK TRANSFER'],
                        ['key'=> 'PAYMENT DATE','value'=> date('d-M-Y',strtotime($request->end_date))],
                        ['key'=> 'CURRENCY','value'=> 'BDT'],
                    ],
                    'subject_id' => $request->lease_id,
                    'subject_type' => 'lease_payment'
                ];
                $item_data = [];
                $total_amount = 0;
                $provision_interest = $request->interest_amount - $request->remaining_interest_amount;
                if($provision_interest > 0 && $lease_bank->int_lease_pbl_acc_id)
                {
                    array_push($item_data, [
                        'cost_centre_id' => $cost_center ? $cost_center->id : null,
                        'chart_of_account_id' => $lease_bank->int_lease_pbl_acc_id,
                        'debit' => $provision_interest,
                        'credit' => 0,
                        'narration' => "",
                        'type' => 'lease_payment',
                        'source' => $request->id,
                    ]);
                    $total_amount += $provision_interest;
                }
                if($request->remaining_interest_amount > 0 && $lease_bank->int_lease_finance_acc_id)
                {
                    array_push($item_data, [
                        'cost_centre_id' => $cost_center ? $cost_center->id : null,
                        'chart_of_account_id' => $lease_bank->int_lease_finance_acc_id,
                        'debit' => $request->remaining_interest_amount,
                        'credit' => 0,
                        'narration' => "",
                        'type' => 'lease_payment',
                        'source' => $request->id,
                    ]);
                    $total_amount +=$request->remaining_interest_amount;
                }
                array_push($item_data, [
                    'cost_centre_id' => $cost_center ? $cost_center->id : null,
                    'chart_of_account_id' => $lease_bank->lease_acc_id,
                    'debit' => $request->principle_amount,
                    'credit' => 0,
                    'narration' => "",
                    'type' => 'lease_payment',
                    'source' => $request->id,
                ]);
                $total_amount += $request->principle_amount;
                array_push($item_data, [
                    'cost_centre_id' => $cost_center ? $cost_center->id : null,
                    'chart_of_account_id' => $credit_bank->chart_of_account_id,
                    'debit' => 0,
                    'credit' => $total_amount,
                    'narration' => "",
                    'type' => 'lease_payment',
                    'source' => $request->id
                ]);
                // dd($item_data);
                $journal = $this->financeService->saveLedgerEntries(5, date('Y-m-d H:i:s',strtotime($request->end_date)), 1, '', 'LEASE PAYMENT', $item_data, $exchangeRateId, 0, 0, 0, ($cost_center ? $cost_center->company_id : 0), $json_data);
                if($journal['success'] == true)
                {
                   $cheque_register_id = '';
                    if($request->payment_type == 1)
                    {
                        // $cheque_book_page = DB::table('pms.cheque_book_pages as cbp')
                        // ->join('pms.cheque_books as cb','cbp.cheque_book_id','cb.id')
                        // ->where('cb.bank_account_id',$request->payee_bank_id)
                        // ->whereNull('cbp.entry_id')
                        // ->select('cbp.*')
                        // ->orderBy('cbp.id','asc')
                        // ->first();
                        $cheque_book_page = DB::table('pms.cheque_book_pages as cbp')
                        ->join('pms.cheque_books as cb','cbp.cheque_book_id','cb.id')
                        ->leftJoin('pms.cheque_registers as cr','cbp.id','cr.cheque_book_page_id')
                        ->where('cb.bank_account_id',$request->payee_bank_id)
                        ->where('cbp.is_damaged','<>',1)
                        ->whereNull('cr.id')
                        ->select('cbp.*')
                        ->orderBy('cbp.id','asc')
                        ->first();
                        if($cheque_book_page)
                        {
                            $register = ChequeRegister::create([
                                'bank_account_id' => $request->payee_bank_id,
                                'entry_id' => $journal['entry']->id,
                                'supplier_ledger_id' => null,
                                'cheque_date' => $request->end_date,
                                'source' => 'bank-payment',
                                'type' => 'cheque',
                                'debit_credit' => 'C',
                                'amount' => $total_amount,
                                'narration' => "Lease $request->reference_code payment",
                                'cheque_book_page_id' => $cheque_book_page->id,
                                'subject_id'   => $request->cb_id,
                                'subject_type' => 'App\Models\PmsModels\Accounts\BankAccount'
                            ]);
                            $cheque_register_id = $register->id;
                            ChequeBookPage::find($cheque_book_page->id)->update(['entry_id'=>$journal['entry']->id]);
                            $data['cheque_msg'] = 'New cheque registered and page number is '.$cheque_book_page->page_number;
                        }else{
                            DB::rollBack();
                            $data['message'] = 'No cheque book page found';
                            return $data;
                        }
                    }
                    $result = LeaseInstallment::find($request->id)->update([
                        'status'=>1,
                        'payment_type' => $request->payment_type,
                        'payee_bank_id' => $request->payee_bank_id,
                        'updated_at' => date('Y-m-d H:i:s'),
                        'cheque_register_id' => $cheque_register_id
                    ]);
                    if($result)
                    {
                        $installments = LeaseInstallment::where('lease_id',$request->lease_id)->get();
                        $total_paid = collect($installments)->where('status',1)->count();
                        if(collect($installments)->count() == $total_paid)
                        {
                            $lease = Lease::find($request->lease_id);
                            $lease->update(['status'=>2]);
                        }
                        $data['status'] = 'success';
                        $data['message'] = 'Payment successfully done';
                    }else{
                        DB::rollBack();
                        $data['message'] = 'Failed to payment';
                        return $data;
                    }

                }else{
                    $data['message'] = 'Failed!';
                }
            }else{
                $data['message'] = 'Chart of account data found!';
            }
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            $data['message'] = $th->getMessage();
        }
        return $data;
    }
}
