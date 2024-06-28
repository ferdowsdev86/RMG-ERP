<?php
namespace App\Services\Finance;

use App\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use App\Models\PmsModels\Accounts\Fdr;
use App\Models\PmsModels\Accounts\Entry;
use App\Services\Finance\FinanceService;
use App\Models\PmsModels\Accounts\BankAccount;
use App\Models\PmsModels\Accounts\LoanInterestProvision;

class FDRService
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
            ->selectRaw("b.id,b.unit_id,CONCAT(CONCAT(b.bank_name,' (',b.number),')') as bank,b.fdr_status")
            ->get();

        return [
            'debit_banks' => collect($banks)->where('fdr_status',1)->all(),
            'credit_banks' => collect($banks)->where('fdr_status','<>',1)->all(),
            'banks' => collect($banks)->keyBy('id'),
            'units' => collect(unit_by_id())->where('hr_unit_id','<>',5)->all(),
            'renewal_fdr' => DB::table('pms.fdr')->selectRaw("id, code, unit_id, db_id, cb_id, lb_id, lien_purpose,
            opening_date, maturity_date, tenor_days, amount, interest_rate, interest_amount,
            bank_interest_amount, owner_type, encash_type, fund_source, interest_info, ait_rate,ait_amount,null as renew_interest_rate,excise_duty,eb_id")
            ->where([['maturity_date','<=',date('Y-m-d')],['encash_type',1]])
            ->get()
        ];
    }

    public function renewal_fdr()
    {
        return DB::table('pms.fdr')->selectRaw("id, code, unit_id, db_id, cb_id, lb_id, lien_purpose,
        opening_date, maturity_date, tenor_days, amount, interest_rate, interest_amount,
        final_interest_amount, owner_type, encash_type, fund_source, interest_info")
        ->where([['maturity_date','<=',date('Y-m-d')],['encash_type',1]])
        ->get();
    }

    public function dataTable($request)
    {
        $query = DB::table('pms.fdr as f')
        ->leftJoin('pms.fdr as rf','f.renewal_ref_id','rf.id')
        ->selectRaw("f.id, f.code,f.bank_ref_no, CAST(f.unit_id AS UNSIGNED) as unit_id, f.db_id, f.cb_id, f.lb_id, f.lien_purpose, f.opening_date,
        f.maturity_date, f.tenor_days, f.amount, f.interest_rate, f.interest_amount,
        f.final_interest_amount, CAST(f.owner_type AS UNSIGNED) as owner_type, f.encash_type, f.fund_source, (CASE
        WHEN (f.maturity_date < CONVERT_TZ(CURDATE(), '+00:00', '+06:00') AND f.encash_type = '1') THEN 1 ELSE 0 END) as renew_alert,f.renewal_ref_id,rf.code as reference_fdr")
        ->when(isset($request->code) && !empty($request->code),function($q) use ($request){
            $q->where('f.code','LIKE',"%{$request->code}%");
        })
        ->when(isset($request->bank_ref_no) && !empty($request->bank_ref_no),function($q) use ($request){
            $q->where('f.bank_ref_no','LIKE',"%{$request->bank_ref_no}%");
        })
        ->when(isset($request->unit_id) && !empty($request->unit_id),function($q) use ($request){
            $q->whereIn('f.unit_id',$request->unit_id);
        })
        ->when(isset($request->db_id) && !empty($request->db_id),function($q) use ($request){
            $q->where('f.db_id',$request->db_id);
        })
        ->when(isset($request->cb_id) && !empty($request->cb_id),function($q) use ($request){
            $q->where('f.cb_id',$request->cb_id);
        })
        ->when(isset($request->owner_type) && !empty($request->owner_type),function($q) use ($request){
            $q->where('f.owner_type',$request->owner_type);
        })
        ->when(isset($request->encash_type) && !empty($request->encash_type),function($q) use ($request){
            $q->where('f.encash_type',$request->encash_type);
        })
        ->when(isset($request->from_opening_date) && !empty($request->from_opening_date) && isset($request->to_opening_date) && !empty($request->to_opening_date),function($q) use ($request){
            $q->whereBetween('f.opening_date',[$request->from_opening_date,$request->to_opening_date]);
        })
        ->when(isset($request->from_maturity_date) && !empty($request->from_maturity_date) && isset($request->to_maturity_date) && !empty($request->to_maturity_date),function($q) use ($request){
            $q->whereBetween('f.maturity_date',[$request->from_maturity_date,$request->to_maturity_date]);
        })
        ->when($request->filled('orderBy') && $request->filled('orderDir'), function ($q) use ($request) {
            $q->orderBy('f.'.$request->get('orderBy'), $request->get('orderDir'));
        })
        ->when(!$request->filled('orderBy') && !$request->filled('orderDir'), function ($q) use ($request) {
            $q->orderByDesc('f.id');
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

    private function code_generate($request)
    {
        $replacements = [
            'MBM-2' => 'MBM2',
            'CEW-1' => 'CEW1',
            'FCL-1' => 'FCL1',
            'FCL-2' => 'FCL2',
            'CEW-2' => 'CEW2'
        ];

        $code = 'FDR-'.str_replace(array_keys($replacements), array_values($replacements), unit_by_id()[$request->unit_id]['hr_unit_short_name']).'-'.date('ym').rand(111,999);
        if(Fdr::where('code',$code)->exists())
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
            if(empty($request->id))
            {
                $code = $this->code_generate($request);
                $fdr = Fdr::create(collect($request->validated())->merge(['code'=>$code,'created_by'=>auth()->user()->id])->all());
                if($fdr->owner_type == 1)
                {
                    $journal = $this->fdr_create_journal($fdr);
                    if($journal['status'] == 'error')
                    {
                        DB::rollBack();
                        $data['message'] = $journal['message'];
                        return $data;
                    }
                }

            }else{
                $fdr = Fdr::findOrFail($request->id);
                $fdr->update(collect($request->validated())->merge(['updated_by'=>auth()->user()->id])->all());
            }
            if($fdr)
            {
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

    protected function fdr_create_journal($fdr)
    {
        $data['status'] = 'error';
        DB::beginTransaction();
        try {
            $bank_accounts = BankAccount::with('chartOfAccount')->whereIn('id',[$fdr->db_id,$fdr->cb_id])->get()->keyBy('id');
            $debit_bank = $bank_accounts[$fdr->db_id];
            $credit_bank = $bank_accounts[$fdr->cb_id];
            $fdr_bank = $this->fdr_account($debit_bank->bank_id,$debit_bank->unit_id);
            $rate = getExchangeRates(1, date('Y-m-d H:i:s'), date('Y-m-d H:i:s'));
            $exchangeRateId = isset($rate['rate']->id) ? $rate['rate']->id : false;
            // $exchangeRate = isset($rate['rates'][$exchangeRateId]['rate']) ? $rate['rates'][$exchangeRateId]['rate'] : 1;
            $cost_center = $this->financeService->cost_center_by_unit_dept($fdr->unit_id,auth()->user()->employee['as_department_id']);
            if($fdr_bank->fdr_acc_id && $credit_bank->chart_of_account_id)
            {
                $json_data = (object)[
                    'source_point' => 'FDR',
                    'show_json_data' => 1,
                    'details' => [
                        ['key'=> 'ERP CODE','value'=> $fdr->code],
                        ['key'=> 'AMOUNT','value'=> $fdr->amount],
                        ['key'=> 'INTEREST RATE','value'=> $fdr->interest_rate.'%'],
                        ['key'=> 'TENOR DAYS','value'=> $fdr->tenor_days],
                        ['key'=> 'OPENING DATE','value'=> date('d-M-Y',strtotime($fdr->opening_date))],
                        ['key'=> 'MATURITY DATE','value'=> date('d-M-Y',strtotime($fdr->maturity_date))],
                        ['key'=> 'CURRENCY','value'=> 'BDT'],
                    ],
                    'subject_id' => $fdr->id,
                    'subject_type' => 'fdr'
                ];

                $item_data = [];
                array_push($item_data, [
                    'cost_centre_id' => $cost_center ? $cost_center->id : null,
                    'chart_of_account_id' => $fdr_bank->fdr_acc_id,
                    'debit' => $fdr->amount,
                    'credit' => 0,
                    'narration' => "",
                    'type' => 'fdr',
                    'source' => $fdr->id,
                ]);
                array_push($item_data, [
                    'cost_centre_id' => $cost_center ? $cost_center->id : null,
                    'chart_of_account_id' => $credit_bank->chart_of_account_id,
                    'debit' => 0,
                    'credit' => $fdr->amount,
                    'narration' => "",
                    'type' => 'fdr',
                    'source' => $fdr->id
                ]);
                $journal = $this->financeService->saveLedgerEntries(5, date('Y-m-d H:i:s',strtotime($fdr->opening_date)), 1, '', 'FDR', $item_data, $exchangeRateId, 0, 0, 0, ($cost_center ? $cost_center->company_id : 0), $json_data);
                if($journal['success'] == true)
                {
                    $loan_interest_provisions = $this->fdr_interest_provision($fdr,$fdr_bank);
                    if(count($loan_interest_provisions) > 0)
                    {
                        LoanInterestProvision::insert($loan_interest_provisions);
                    }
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

    protected function fdr_interest_provision($fdr,$fdr_bank)
    {
        $loan_interest_provisions = [];
        $start_date = date('Y-m-d',strtotime($fdr->opening_date.' +1 day'));
        $end_date   = $fdr->maturity_date;
        while ($start_date <= $end_date) {
            $month_end_date = date('Y-m-t',strtotime($start_date));
            if(date('Y-m-t',strtotime($end_date)) == $month_end_date)
            {
                $month_end_date = $end_date;
            }
            $days = Carbon::parse(date('Y-m-d',strtotime($month_end_date.' +1 day')))->diffInDays(Carbon::parse($start_date));
            $loan_interest_provisions[] = [
                'subject_id' =>  $fdr->id,
                'subject_type' => 'App\Models\PmsModels\Accounts\Fdr',
                'interest_date' => $month_end_date,
                'days' => $days,
                'interest_rate' => $fdr->interest_rate,
                'interest_amount' => number_format($fdr->per_day_interest * $days,2,'.',''),
                'debit_acc' => $fdr_bank->fdr_int_rcvbl_acc_id,
                'credit_acc' => $fdr_bank->fdr_int_income_acc_id,
                'created_at' => date('Y-m-d H:i:s'),
                'form_date' => $start_date,
                'to_date' => $month_end_date,
                'source' => 4
            ];
            $start_date = date('Y-m-d',strtotime($month_end_date.' +1 day'));
        }
        return $loan_interest_provisions;
    }

    protected function fdr_account($bank_id,$unit_id)
    {
        return DB::table('bank_coa')
            ->where('bank_id',$bank_id)
            ->where('unit_id',$unit_id)
            ->first();
    }

    public function fdr_renew($request)
    {
        $data['status'] = 'error';
        DB::beginTransaction();
        try {
            $amount = number_format($request->amount + ($request->bank_interest_amount - (($request->ait_amount ?? 0) + ($request->excise_duty ?? 0))),2,'.','');
            $interest_rate = $request->renew_interest_rate ?? $request->interest_rate;
            $per_day_interest = ($amount * ($interest_rate/100))/360;
            $interest_amount = number_format($request->tenor_days * $per_day_interest,2,'.','');
            $old_fdr = Fdr::find($request->id);
            $old_fdr->update([
                "ait_rate" => $request->ait_rate,
                "ait_amount" => $request->ait_amount ?? 0,
                "excise_duty" => $request->excise_duty ?? 0,
                'bank_interest_amount' => $request->bank_interest_amount,
                'final_interest_amount' => number_format($request->bank_interest_amount - (($request->ait_amount ?? 0) + ($request->excise_duty ?? 0)),2,'.',''),
                "encash_type" => 3,//Renew
                "updated_by"  => auth()->user()->id
            ]);

            $new_fdr = Fdr::create(collect($request->all())->only([
                "unit_id","db_id","cb_id","lb_id","lien_purpose","tenor_days","owner_type","fund_source"
            ])->merge([
                'code' => $this->code_generate($request),
                "renewal_ref_id" => $request->id,
                'amount' => $amount,
                'interest_rate' => $interest_rate,
                'interest_amount' => $interest_amount,
                'per_day_interest' => $per_day_interest,
                'opening_date' => $request->maturity_date,
                'maturity_date' => date('Y-m-d',strtotime($request->maturity_date." +$request->tenor_days day")),
                'created_by' => auth()->user()->id
            ])->all());
            if($new_fdr->owner_type == 1)
            {
                $journal = $this->renewal_journal($new_fdr,$old_fdr);
                if($journal['status'] == 'error')
                {
                    DB::rollBack();
                    $data['message'] = $journal['message'];
                    return $data;
                }
            }
            if($new_fdr)
            {
                $data['status'] = 'success';
                $data['message'] = 'FDR renewed successfully';
                $data['code'] = $new_fdr->code;
            }else{
                $data['message'] = 'Failed to renew';
            }
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            $data['message'] = $th->getMessage();
        }
        return $data;
    }

    protected function renewal_journal($new_fdr,$old_fdr)
    {
        $data['status'] = 'error';
        DB::beginTransaction();
        try {
            $creator = User::with('employee')->find($new_fdr->created_by);
            $cost_center = $this->financeService->cost_center_by_unit_dept($new_fdr->unit_id,$creator->employee['as_department_id']);
            $rate = getExchangeRates(1, date('Y-m-d H:i:s'), date('Y-m-d H:i:s'));
            $exchangeRateId = isset($rate['rate']->id) ? $rate['rate']->id : false;
            //Delete Remaining Interest Provision of current month
            $interest_provision = LoanInterestProvision::with('subject')->where([['subject_id',$old_fdr->id],['source',4],['status','<>',1]])->delete();

            // if($interest_provision)
            // {
            //     $this->settled_interest_provision($interest_provision,$cost_center,$exchangeRateId);
            // }

            $debit_bank = BankAccount::with('chartOfAccount')->find($new_fdr->db_id);
            $fdr_bank = $this->fdr_account($debit_bank->bank_id,$debit_bank->unit_id);

            if($fdr_bank->fdr_acc_id && $fdr_bank->fdr_int_rcvbl_acc_id)
            {
                $total_provision_interest_income = Entry::where([['subject_id',$old_fdr->id],['subject_type','provision_interest']])->sum('credit');
                $total_provision_interest_income = $total_provision_interest_income > 0 ? number_format($total_provision_interest_income,2,'.','') : 0;
                $interest_difference = number_format($total_provision_interest_income - $old_fdr->bank_interest_amount,2,'.','');
                $json_data = (object)[
                    'source_point' => 'FDR RENEWED',
                    'show_json_data' => 1,
                    'details' => [
                        ['key'=> 'PREVIOUS ERP CODE','value'=> $old_fdr->code],
                        ['key'=> 'PREVIOUS AMOUNT','value'=> $old_fdr->amount],
                        ['key'=> 'PREVIOUS INTEREST RATE','value'=> $old_fdr->interest_rate.'%'],
                        ['key'=> 'INTEREST AMOUNT','value'=> $old_fdr->final_interest_amount],
                        ['key'=> 'EXCISE DUTY','value'=> $old_fdr->excise_duty ?? 0],
                        ['key'=> 'AIT RATE','value'=> $old_fdr->ait_rate.'%'],
                        ['key'=> 'AIT AMOUNT','value'=> $old_fdr->ait_amount ?? 0],
                        ['key'=> 'PREVIOUS OPENING DATE','value'=> date('d-M-Y',strtotime($old_fdr->opening_date))],
                        ['key'=> 'PREVIOUS MATURITY DATE','value'=> date('d-M-Y',strtotime($old_fdr->maturity_date))],
                        ['key'=> 'NEW ERP CODE','value'=> $new_fdr->code],
                        ['key'=> 'NEW AMOUNT','value'=> $new_fdr->amount],
                        ['key'=> 'NEW INTEREST RATE','value'=> $new_fdr->interest_rate.'%'],
                        ['key'=> 'TENOR DAYS','value'=> $new_fdr->tenor_days],
                        ['key'=> 'OPENING DATE','value'=> date('d-M-Y',strtotime($new_fdr->opening_date))],
                        ['key'=> 'MATURITY DATE','value'=> date('d-M-Y',strtotime($new_fdr->maturity_date))],
                        ['key'=> 'CURRENCY','value'=> 'BDT'],
                    ],
                    'subject_id' => $new_fdr->id,
                    'subject_type' => 'fdr'
                ];
                $total_amount = 0;
                $item_data = [];
                array_push($item_data, [
                    'cost_centre_id' => $cost_center ? $cost_center->id : null,
                    'chart_of_account_id' => $fdr_bank->fdr_acc_id,
                    'debit' => $old_fdr->final_interest_amount,
                    'credit' => 0,
                    'narration' => "",
                    'type' => 'fdr_renewed',
                    'source' => $new_fdr->id,
                ]);
                $total_amount += $old_fdr->final_interest_amount;
                if($old_fdr->excise_duty > 0 && $fdr_bank->bank_charge_acc)
                {
                    array_push($item_data, [
                        'cost_centre_id' => $cost_center ? $cost_center->id : null,
                        'chart_of_account_id' => $fdr_bank->bank_charge_acc,
                        'debit' => $old_fdr->excise_duty,
                        'credit' => 0,
                        'narration' => "",
                        'type' => 'fdr_renewed',
                        'source' => $new_fdr->id,
                    ]);
                    $total_amount += $old_fdr->excise_duty;
                }
                if($old_fdr->ait_amount > 0 && $fdr_bank->fdr_ait_acc_id)
                {
                    array_push($item_data, [
                        'cost_centre_id' => $cost_center ? $cost_center->id : null,
                        'chart_of_account_id' => $fdr_bank->fdr_ait_acc_id,
                        'debit' => $old_fdr->ait_amount,
                        'credit' => 0,
                        'narration' => "Ait rate @ $old_fdr->ait_rate%",
                        'type' => 'fdr_renewed',
                        'source' => $new_fdr->id,
                    ]);
                    $total_amount += $old_fdr->ait_amount;
                }
                if($interest_difference > 0 && $fdr_bank->fdr_int_income_acc_id)
                {
                    array_push($item_data, [
                        'cost_centre_id' => $cost_center ? $cost_center->id : null,
                        'chart_of_account_id' => $fdr_bank->fdr_int_income_acc_id,
                        'debit' => $interest_difference,
                        'credit' => 0,
                        'narration' => "",
                        'type' => 'fdr_renewed',
                        'source' => $new_fdr->id,
                    ]);
                    $total_amount += $interest_difference;
                }elseif ($interest_difference < 0 && $fdr_bank->fdr_int_income_acc_id) {
                    array_push($item_data, [
                        'cost_centre_id' => $cost_center ? $cost_center->id : null,
                        'chart_of_account_id' => $fdr_bank->fdr_int_income_acc_id,
                        'debit' => 0,
                        'credit' => abs($interest_difference),
                        'narration' => "",
                        'type' => 'fdr_renewed',
                        'source' => $new_fdr->id,
                    ]);
                }
                array_push($item_data, [
                    'cost_centre_id' => $cost_center ? $cost_center->id : null,
                    'chart_of_account_id' => $fdr_bank->fdr_int_rcvbl_acc_id,
                    'debit' => 0,
                    'credit' => $total_provision_interest_income,
                    'narration' => "",
                    'type' => 'fdr_renewed',
                    'source' => $new_fdr->id,
                ]);
                // dd($item_data,collect($item_data)->sum('debit'),collect($item_data)->sum('credit'));
                if(collect($item_data)->sum('debit') == collect($item_data)->sum('credit'))
                {
                    $journal = $this->financeService->saveLedgerEntries(5, date('Y-m-d H:i:s',strtotime($new_fdr->opening_date)), 1, '', 'FDR RENEWED', $item_data, $exchangeRateId, 0, 0, 0, ($cost_center ? $cost_center->company_id : 0), $json_data);
                    if($journal['success'] == true)
                    {
                        $loan_interest_provisions = $this->fdr_interest_provision($new_fdr,$fdr_bank);
                        if(count($loan_interest_provisions) > 0)
                        {
                            LoanInterestProvision::insert($loan_interest_provisions);
                        }
                        $data['status'] = 'success';
                    }else{
                        $data['message'] = 'Failed!';
                    }
                }else{
                    $data['message'] = 'Total debit and credit blalance mismatch';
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

    public function fdr_encash($request)
    {
        $data['status'] = 'error';
        DB::beginTransaction();
        try {

            $fdr = Fdr::find($request->id);

            $fdr->update([
                "ait_rate" => $request->ait_rate,
                "ait_amount" => $request->ait_amount ?? 0,
                "excise_duty" => $request->excise_duty ?? 0,
                'bank_interest_amount' => $request->bank_interest_amount,
                'final_interest_amount' => $request->bank_interest_amount > 0 ? number_format($request->bank_interest_amount - (($request->ait_amount ?? 0) + ($request->excise_duty ?? 0)),2,'.','') : 0,
                'eb_id' => $request->eb_id,
                "encash_type" => 2,//Renew
                "updated_by"  => auth()->user()->id
            ]);

            if($fdr->owner_type == 1)
            {
                $journal = $this->encash_journal($fdr);
                if($journal['status'] == 'error')
                {
                    DB::rollBack();
                    $data['message'] = $journal['message'];
                    return $data;
                }
            }
            if($fdr)
            {
                $data['status'] = 'success';
                $data['message'] = 'FDR encashed successfully';
            }else{
                $data['message'] = 'Failed to encash';
            }
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            $data['message'] = $th->getMessage();
        }
        return $data;
    }

    protected function encash_journal($fdr)
    {
        $data['status'] = 'error';
        DB::beginTransaction();
        try {
            $creator = User::with('employee')->find($fdr->created_by);
            $cost_center = $this->financeService->cost_center_by_unit_dept($fdr->unit_id,$creator->employee['as_department_id']);
            $rate = getExchangeRates(1, date('Y-m-d H:i:s'), date('Y-m-d H:i:s'));
            $exchangeRateId = isset($rate['rate']->id) ? $rate['rate']->id : false;
            //Delete Remaining Interest Provision of current month
            $interest_provision = LoanInterestProvision::with('subject')->where([['subject_id',$fdr->id],['source',4],['status','<>',1]])->delete();

            // if($interest_provision)
            // {
            //     $this->settled_interest_provision($interest_provision,$cost_center,$exchangeRateId);
            // }

            $bank_accounts = BankAccount::with('chartOfAccount')->whereIn('id',[$fdr->db_id,$fdr->eb_id])->get()->keyBy('id');
            $debit_bank = $bank_accounts[$fdr->db_id];
            $credit_bank = $bank_accounts[$fdr->eb_id];
            $fdr_bank = $this->fdr_account($debit_bank->bank_id,$debit_bank->unit_id);

            if($fdr_bank->fdr_acc_id && $fdr_bank->fdr_int_rcvbl_acc_id)
            {
                $total_provision_interest_income = Entry::where([['subject_id',$fdr->id],['subject_type','provision_interest']])->sum('credit');
                $total_provision_interest_income = $total_provision_interest_income > 0 ? number_format($total_provision_interest_income,2,'.','') : 0;

                $interest_difference = number_format($total_provision_interest_income - $fdr->bank_interest_amount,2,'.','');
                // dd($total_provision_interest_income,$interest_difference);
                $json_data = (object)[
                    'source_point' => 'FDR ENCASHED',
                    'show_json_data' => 1,
                    'details' => [
                        ['key'=> 'ERP CODE','value'=> $fdr->code],
                        ['key'=> 'AMOUNT','value'=> $fdr->amount],
                        ['key'=> 'INTEREST RATE','value'=> $fdr->interest_rate.'%'],
                        ['key'=> 'INTEREST AMOUNT','value'=> $fdr->final_interest_amount],
                        ['key'=> 'EXCISE DUTY','value'=> $fdr->excise_duty ?? 0],
                        ['key'=> 'AIT RATE','value'=> $fdr->ait_rate.'%'],
                        ['key'=> 'AIT AMOUNT','value'=> $fdr->ait_amount ?? 0],
                        ['key'=> 'OPENING DATE','value'=> date('d-M-Y',strtotime($fdr->opening_date))],
                        ['key'=> 'MATURITY DATE','value'=> date('d-M-Y',strtotime($fdr->maturity_date))],
                        ['key'=> 'CURRENCY','value'=> 'BDT'],
                    ],
                    'subject_id' => $fdr->id,
                    'subject_type' => 'fdr_encashed'
                ];
                $total_amount = 0;
                $amount = $fdr->final_interest_amount > 0 ? number_format($fdr->amount + $fdr->final_interest_amount,2,'.','') : number_format($fdr->amount - $fdr->excise_duty,2,'.','');
                $item_data = [];
                array_push($item_data, [
                    'cost_centre_id' => $cost_center ? $cost_center->id : null,
                    'chart_of_account_id' => $credit_bank->chart_of_account_id,
                    'debit' => $amount,
                    'credit' => 0,
                    'narration' => "",
                    'type' => 'fdr_encashed',
                    'source' => $fdr->id,
                ]);
                // $total_amount += $amount;
                if($fdr->excise_duty > 0 && $fdr_bank->bank_charge_acc)
                {
                    array_push($item_data, [
                        'cost_centre_id' => $cost_center ? $cost_center->id : null,
                        'chart_of_account_id' => $fdr_bank->bank_charge_acc,
                        'debit' => $fdr->excise_duty,
                        'credit' => 0,
                        'narration' => "",
                        'type' => 'fdr_encashed',
                        'source' => $fdr->id,
                    ]);
                    // $total_amount += $fdr->excise_duty;
                }
                if($fdr->ait_amount > 0 && $fdr_bank->fdr_ait_acc_id)
                {
                    array_push($item_data, [
                        'cost_centre_id' => $cost_center ? $cost_center->id : null,
                        'chart_of_account_id' => $fdr_bank->fdr_ait_acc_id,
                        'debit' => $fdr->ait_amount,
                        'credit' => 0,
                        'narration' => "Ait rate @ $fdr->ait_rate%",
                        'type' => 'fdr_encashed',
                        'source' => $fdr->id,
                    ]);
                    // $total_amount += $fdr->ait_amount;
                }
                if($interest_difference > 0 && $fdr_bank->fdr_int_income_acc_id)
                {
                    array_push($item_data, [
                        'cost_centre_id' => $cost_center ? $cost_center->id : null,
                        'chart_of_account_id' => $fdr_bank->fdr_int_income_acc_id,
                        'debit' => $interest_difference,
                        'credit' => 0,
                        'narration' => "",
                        'type' => 'fdr_encashed',
                        'source' => $fdr->id,
                    ]);
                    // $total_amount += $interest_difference;
                }elseif ($interest_difference < 0 && $fdr_bank->fdr_int_income_acc_id) {
                    array_push($item_data, [
                        'cost_centre_id' => $cost_center ? $cost_center->id : null,
                        'chart_of_account_id' => $fdr_bank->fdr_int_income_acc_id,
                        'debit' => 0,
                        'credit' => abs($interest_difference),
                        'narration' => "",
                        'type' => 'fdr_encashed',
                        'source' => $fdr->id,
                    ]);
                }
                array_push($item_data, [
                    'cost_centre_id' => $cost_center ? $cost_center->id : null,
                    'chart_of_account_id' => $fdr_bank->fdr_acc_id,
                    'debit' => 0,
                    'credit' => $fdr->amount,
                    'narration' => "",
                    'type' => 'fdr_encashed',
                    'source' => $fdr->id,
                ]);
                array_push($item_data, [
                    'cost_centre_id' => $cost_center ? $cost_center->id : null,
                    'chart_of_account_id' => $fdr_bank->fdr_int_rcvbl_acc_id,
                    'debit' => 0,
                    'credit' => $total_provision_interest_income,
                    'narration' => "",
                    'type' => 'fdr_encashed',
                    'source' => $fdr->id,
                ]);
                // dd($item_data,collect($item_data)->sum('debit'),collect($item_data)->sum('credit'));
                if(collect($item_data)->sum('debit') == collect($item_data)->sum('credit'))
                {
                    $journal = $this->financeService->saveLedgerEntries(5, date('Y-m-d H:i:s',strtotime($fdr->maturity_date)), 1, '', 'FDR ENCASHED', $item_data, $exchangeRateId, 0, 0, 0, ($cost_center ? $cost_center->company_id : 0), $json_data);
                    if($journal['success'] == true)
                    {
                        $data['status'] = 'success';
                    }else{
                        $data['message'] = 'Failed!';
                    }
                }else{
                    $data['message'] = 'Total debit and credit blalance mismatch';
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

    protected function settled_interest_provision($value,$cost_center,$exchangeRateId)
    {
        $data['status'] = 'error';
        DB::beginTransaction();
        try {
            $subject = $value->subject;
            $json_data = (object)[
                'source_point' => 'FDR PROVISION INTEREST',
                'show_json_data' => 1,
                'details' => [
                    ['key'=> 'ERP CODE','value'=> $subject->code],
                    ['key'=> 'FDR AMOUNT','value'=> $subject->amount],
                    ['key'=> 'INTEREST AMOUNT','value'=> $value->interest_amount],
                    ['key'=> 'INTEREST RATE','value'=> $subject->interest_rate.'%'],
                    ['key'=> 'DAYS','value'=> $value->days],
                    ['key'=> 'FROM DATE','value'=> date('d-M-Y',strtotime($value->form_date))],
                    ['key'=> 'TO DATE','value'=> date('d-M-Y',strtotime($value->to_date))],
                    ['key'=> 'CURRENCY','value'=> 'BDT'],
                ],
                'subject_id' => $subject->id,
                'subject_type' => 'provision_interest'
            ];

            $item_data = [];
            array_push($item_data, [
                'cost_centre_id' => $cost_center ? $cost_center->id : null,
                'chart_of_account_id' => $value->debit_acc,
                'debit' => $value->interest_amount,
                'credit' => 0,
                'narration' => "",
                'type' => 'provision_interest',
                'source' => $value->id,
            ]);
            array_push($item_data, [
                'cost_centre_id' => $cost_center ? $cost_center->id : null,
                'chart_of_account_id' => $value->credit_acc,
                'debit' => 0,
                'credit' => $value->interest_amount,
                'narration' => "",
                'type' => 'provision_interest',
                'source' => $value->id
            ]);
            $journal = $this->financeService->saveLedgerEntries(5, date('Y-m-d H:i:s'), 1, '', 'PROVISION INTEREST', $item_data, $exchangeRateId, 0, 0, 0, ($cost_center ? $cost_center->company_id : 0), $json_data);
            if($journal['success'] == true)
            {
                LoanInterestProvision::find($value->id)->update(['status'=>1]);
            }
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            $data['message'] = $th->getMessage();
        }
        return $data;
    }
}
