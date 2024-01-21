<?php
namespace App\Services\Finance;

use Image;
use Carbon\Carbon;
use App\Models\PmsModels\Accounts\Loan;
use App\Services\Finance\FinanceService;
use App\Models\PmsModels\Accounts\BankAccount;
use App\Models\PmsModels\Accounts\LoanInterest;
use App\Models\PmsModels\Accounts\LoanPaymentSchedule;
use DB;

class LoanService
{
    private $financeService;

    public function __construct(FinanceService $financeService)
    {
        $this->financeService = $financeService;
    }
    public function storeLease($data)
    {
        try {
            $loan = Loan::create(collect($data)->except(['_token','payment_schedule','attachments'])->merge(['created_by' => auth()->user()->id])->all());
            $loan_payment_schedule = [];
            $loan_interest = collect([]);
            $i = 1;
            $start_date = $data->draw_date;
            foreach ($data->payment_schedule as $key => $value) {
                $loan_payment_schedule[] = [
                    'loan_id' => $loan->id,
                    'installment_no' => $key,
                    'intial_principal'=> $value['intial_principal'],
                    'interest_amount'=> $value['installment_interest_amount'],
                    'principle_amount'=> $value['installment_principle'],
                    'payment_date'=> $value['payment_date'],
                    'num_of_days'=> $value['total_days'],
                    'payable_amount'=> $value['per_installment_amount'],
                    'end_principle_amount'=> $value['end_principle'],
                    'per_day_int'=> $value['per_day_interest'],
                    'created_by' => auth()->user()->id,
                    'created_at' => date('Y-m-d H:i:s')
                ];

                $installment_loan_interest = collect([]);
                while ($start_date <= $value['payment_date']) {
                    $month_end_date = date('Y-m-t',strtotime($start_date));
                    if(date('Y-m-t',strtotime($value['payment_date'])) == $month_end_date)
                    {
                        $month_end_date = $value['payment_date'];
                    }
                    $days = Carbon::parse(date('Y-m-d',strtotime($month_end_date.' +1 day')))->diffInDays(Carbon::parse($start_date));
                    $installment_loan_interest[] = [
                        'loan_id' => $loan->id,
                        'cycle'  => 'monthly',
                        // 'start_date' => $start_date,
                        'installment_at' => $month_end_date,
                        'installment_no' => $i,
                        'num_of_days'  => $days,
                        'per_day_interest' => $value['per_day_interest'],
                        'interest_amount' => number_format($days * $value['per_day_interest'],2,'.',''),
                    ];
                    $i++;
                    $start_date = date('Y-m-d',strtotime($month_end_date.' +1 day'));
                }
                $loan_interest = collect($loan_interest)->merge($installment_loan_interest);
            }
            LoanPaymentSchedule::insert($loan_payment_schedule);
            LoanInterest::insert($loan_interest->all());

            $attachments = [];
            if($data->hasfile('attachments')){
                foreach($data->file('attachments') as $file){
                    array_push($attachments, $this->fileUpload($file, 'upload/loans'));
                }
            }

            $loan->attachments = json_encode($attachments);
            $loan->save();

            $journal = $this->loan_journal($loan);

            if($loan && $journal)
            {
                return true;
            }else{
                return false;
            }
        } catch (\Throwable $th) {
            return $th->getMessage();
        }
    }

    private function loan_journal($loan)
    {
        try {
            $bank = BankAccount::with('chartOfAccount')->findOrFail($loan->bank_account_id);

            // $bank_loan_account = DB::table('bank_coa as bcoa')
            //                     ->select('b.*','coa.name','coa.code')
            //                     ->join('pms.bank_accounts as ba','ba.id','bcoa.bank_id')
            //                     ->join('pms.chart_of_accounts as coa', 'coa.id', 'ba.chart_of_account_id')
            //                     ->where('bcoa.bank_id', $bank->bank_id)
            //                     ->where('bcoa.unit_id', $bank->unit_id)
            //                     ->first();
           

            $bank_loan_account=  DB::table('bank_coa as b')
            ->leftJoin('pms.chart_of_accounts as coa','b.ltl_acc_id','coa.id')
            ->where('b.bank_id',$bank->bank_id)
            ->where('b.unit_id',$bank->unit_id)
            ->select('b.*','coa.name','coa.code')
            ->first();
            // dd($bank,$bank_loan_account);
            $rate = getExchangeRates($loan->currency_id, date('Y-m-d H:i:s'), date('Y-m-d H:i:s'));
            $exchangeRateId = isset($rate['rate']->id) ? $rate['rate']->id : false;
            $exchangeRate = isset($rate['rates'][$exchangeRateId]['rate']) ? $rate['rates'][$exchangeRateId]['rate'] : 1;

            $principal = number_format($loan->principal * $exchangeRate,2,'.','');
            $interest_rate = number_format($loan->interest_rate * $exchangeRate,2,'.','');
            $installment_amount = number_format($loan->installment_amount * $exchangeRate,2,'.','');

            $cost_center = $this->financeService->cost_center_by_unit_dept($bank->unit_id,auth()->user()->employee['as_department_id']);

            $json_data = (object)[
                'source_point' => 'LEASE',
                'show_json_data' => 1,
                'details' => [
                    ['key'=> 'LOAN CODE','value'=> $loan->code],
                    ['key'=> 'LOAN NAME','value'=> $loan->name],
                    ['key'=> 'BANK','value'=> $bank->bank_name],
                    ['key'=> 'PRINCIPAL AMOUNT','value'=> $principal],
                    ['key'=> 'INTEREST RATE','value'=> $interest_rate],
                    ['key'=> 'INSTALLMENT AMOUNT','value'=> $installment_amount],
                    ['key'=> 'TOTAL INSTALLMENT','value'=> $loan->number_of_installments],
                    ['key'=> 'DRAW DATE','value'=> $loan->draw_date],
                    ['key'=> 'MATURITY DATE','value'=> $loan->maturity_date],
                    ['key'=> 'SETTLEMENT AMOUNT','value'=> $loan->satelment_date],
                    ['key'=> 'CURRENCY','value'=> optional($loan->currency)->code],
                ],
                'subject_id' => $loan->id,
                'subject_type' => 'lease'
            ];

            $item_data = [];
            array_push($item_data, [
                'cost_centre_id' => $cost_center ? $cost_center->id : null,
                'chart_of_account_id' => $bank->chart_of_account_id,
                'debit' => $principal,
                'credit' => 0,
                'narration' => "LEASE :: Code-$loan->code  @ ".$bank->chartOfAccount->name." [".$bank->chartOfAccount->code."]",
                'type' => 'lease',
                'source' => $loan->id,
            ]);
            array_push($item_data, [
                'cost_centre_id' => $cost_center ? $cost_center->id : null,
                'chart_of_account_id' => $bank_loan_account->ltl_acc_id,
                'debit' => 0,
                'credit' => $principal,
                'narration' => "LEASE :: $loan->code @ ".$bank_loan_account->name." [".$bank_loan_account->code."]",
                'type' => 'lease',
                'source' => $loan->id
            ]);
            // dd($item_data);

            $ladger = $this->financeService->saveLedgerEntries(5, date('Y-m-d H:i:s',strtotime($loan->draw_date)), 1, '', 'LEASE', $item_data, $exchangeRateId, 0, 0, 0, ($cost_center ? $cost_center->company_id : 0), $json_data);

            return $ladger['success'] == true ? true : false;
        } catch (\Throwable $th) {
           return $th->getMessage();
        }
    }

    private function fileUpload($filedata, $folderName, $resize = false, $width = 192, $height = null){
        $type = $filedata->getClientOriginalExtension();
        $filename = rand(1, 1000) . date('dmyhis') . "." . $type;
        $filepath = $folderName. date('/Y/m/d/');
        if (!file_exists(public_path($filepath))) {
            mkdir(public_path($filepath), 0777, true);
        }

        if($resize){
            $image = Image::make($filedata->path());
            $image->resize($width, $height, function ($constraint) {
                $constraint->aspectRatio();
            })->save(public_path($filepath).'/'.$filename);
        }else{
            $filedata->move(public_path($filepath),$filename);
        }

        return ($filepath . $filename);
    }
}
