<?php

namespace App\Console\Commands;

use App\User;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Models\PmsModels\Accounts\Entry;
use App\Services\Finance\FinanceService;
use App\Models\PmsModels\Accounts\EntryItem;
use App\Models\PmsModels\Accounts\EntryType;
use App\Models\PmsModels\Accounts\FiscalYear;
use App\Models\PmsModels\Accounts\LoanInterest;
use App\Models\PmsModels\Accounts\LoanInterestProvision;
use \App\Models\PmsModels\Accounts\CostCentre;

class LoanProvisionJournal extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'loan:monthly-provision-journal';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create Loan Provision Journal';
    private $_financeService;

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct(FinanceService $financeService)
    {
        parent::__construct();

        $this->_financeService = $financeService;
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
            // $monthEnd = Carbon::now()->endOfMonth()->format('Y-m-d');
            $monthEnd = date('Y-m-d');
            // dd($monthEnd);
            $provisions = LoanInterestProvision::with('subject')->whereBetween('interest_date', [$monthEnd.' 00:00:00', $monthEnd.' 23:59:59'])->where('status', LoanInterestProvision::STATUS_DRAFT)->get();
            // $provisions = LoanInterestProvision::with('subject')->whereBetween('interest_date', ['2023-12-01 00:00:00', '2024-04-31 23:59:59'])->where('status', LoanInterestProvision::STATUS_DRAFT)->get();
            // dd($provisions->toArray());
            $rate = getExchangeRates(1, date('Y-m-d H:i:s'), date('Y-m-d H:i:s')); //1=BDT
            $exchangeRateId = isset($rate['rate']->id) ? $rate['rate']->id : false;
            foreach ($provisions as $key => $value) {
                $subject = $value->subject;
                $creator = User::with('employee')->find($subject->created_by);
                
                if($value->source == 4)//4=FDR
                {
                    $cost_center = $this->_financeService->cost_center_by_unit_dept($subject->unit_id,$creator->employee['as_department_id']);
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
    
                } else if($value->source == 3) { //3=Lease
                    $cost_center = $this->_financeService->cost_center_by_unit_dept($subject->unit_id,$creator->employee['as_department_id']);
                    $json_data = (object)[
                        'source_point' => 'LEASE PROVISION INTEREST',
                        'show_json_data' => 1,
                        'details' => [
                            ['key'=> 'ERP CODE','value'=> $subject->code],
                            ['key'=> 'REFERENCE CODE','value'=> $subject->reference_code],
                            ['key'=> 'LEASE AMOUNT','value'=> $subject->amount],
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
                
                } else if ($value->source == 1) { // 1 = STL
                    // dd($value->subject->bankAccount->unit_id);
                    // dd($subject->unit_id,$creator->employee['as_department_id']);
                    $cost_center = $this->_financeService->cost_center_by_unit_dept($value->subject->bankAccount->unit_id, $creator->employee['as_department_id']);

                    $json_data = (object)[
                        'source_point' => 'STL MONTHLY PROVISION INTEREST',
                        'show_json_data' => 1,
                        'details' => [
                            ['key'=> 'LOAN CODE','value'=> $subject->code],
                            ['key'=> 'LOAN NAME','value'=> $subject->name],
                            // ['key'=> 'BANK','value'=> $bank->bank_name],
                            ['key'=> 'PRINCIPAL AMOUNT','value'=> $subject->principal],
                            ['key'=> 'INTEREST RATE', 'value'=> $subject->interest_rate],
                            ['key'=> 'PER DAY INTEREST', 'value'=> $value->interest_rate],
                            // ['key'=> 'TOTAL INSTALLMENT','value'=> $loan->number_of_installments],
                            ['key'=> 'DRAW DATE','value'=> $subject->draw_date],
                            ['key'=> 'MATURITY DATE','value'=> $subject->maturity_date],
                            ['key'=> 'SETTLEMENT DATE','value'=> $subject->satelment_date],
                            ['key'=> 'CURRENCY','value'=> optional($subject->currency)->code],
                            ['key'=> 'CYCLE', 'value'=> 'Monthly'],
                            // ['key'=> 'INSTALLMENT NO','value'=> $provision->installment_no],
                            ['key'=> 'INSTALLMENT AT','value'=> $value->interest_date],
                            ['key'=> 'NUMBER OF DAYS','value'=> $value->days],
                            ['key'=> 'INTEREST AMOUNT','value'=> $value->interest_amount],
                        ],
                        'subject_id' => $subject->id,
                        'subject_type' => 'provision_interest'
                    ];
                }
                
                    // Log::info(print_r($json_data, true));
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
                /////
                $entry_type_id = 5;
                $datetime = date('Y-m-d H:i:s');
                $tag_id = 1;
                $number = '';
                $notes = 'PROVISION INTEREST';
                $items = $item_data;
                $is_advance = 0;
                $advance_category_id = 0;
                $is_manual = 0;
                $company_id = $cost_center ? $cost_center->company_id : 0;
                $entryType = EntryType::findOrFail($entry_type_id);
                $fiscalYear = FiscalYear::whereDoesntHave('fromFiscalYearClosing', function($query) use($company_id){
                    return $query->where('company_id', $company_id);
                })
                ->first();
                $code = entryUniqueCode(strlen($entryType->prefix)+12, $entryType->prefix.'-'.date('ymd', strtotime($datetime)).'-', 'pms.entries', 'code');

                $entry = Entry::create([
                    'code' => $code,
                    'fiscal_year_id' => $fiscalYear->id,
                    'entry_type_id' => $entryType->id,
                    'tag_id' => $tag_id,
                    'number' => (empty($number) ? $code : $number),
                    'date' => date('Y-m-d', strtotime($datetime)),
                    'time' => date('H:i:s', strtotime($datetime)),
                    'exchange_rate_id' => $exchangeRateId,
                    'debit' => collect($items)->sum('debit'),
                    'credit' => collect($items)->sum('credit'),
                    'is_advance' => $is_advance,
                    'advance_category_id' => $advance_category_id,
                    'notes' => (empty($notes) ? $code : $notes),
                    'is_manual' => $is_manual,
                    'subject_id' => $json_data->subject_id,
                    'subject_type' => $json_data->subject_type,
                    'source_point' => $json_data->source_point,
                    'show_json_data' => $json_data->show_json_data,
                    'json_details' => $json_data->details
                ]);

                // reviewStatus($entry, true);
                $unit_id = NULL;
                foreach($items as $key => $item){
                    if(isset($item['cost_centre_id'])){
                        $unit_id = CostCentre::find($item['cost_centre_id'])->hr_unit_id;
                    }
                    if($item['debit'] > 0 || $item['credit'] > 0){
                        EntryItem::create([
                            'entry_id' => $entry->id,
                            'cost_centre_id' => isset($item['cost_centre_id']) ? $item['cost_centre_id'] : 0,
                            'chart_of_account_id' => $item['chart_of_account_id'],
                            'amount' => ($item['debit'] > 0 ? $item['debit'] : $item['credit']),
                            'debit_credit' => ($item['debit'] > 0 ? 'D' : 'C'),
                            'narration' => isset($item['narration']) ? $item['narration'] : '',
                            'type' => isset($item['type']) ? $item['type'] : '',
                            'source' => isset($item['source']) ? $item['source'] : '',
                            'unit_id' => $unit_id
                        ]);
                    }
                }

                Entry::where('id', $entry->id)->update([
                    'unit_id' => $unit_id
                ]);
               
                LoanInterestProvision::find($value->id)->update(['status' => LoanInterestProvision::STATUS_PROVISIONED]);

                if ($value->source == 1) {
                    $loanInterestProvision = LoanInterestProvision::find($value->id);
                    $provision = LoanInterest::where('num_of_days', $loanInterestProvision->days)
                                            ->where('interest_amount', $loanInterestProvision->interest_amount)
                                            ->where('loan_id', $value->subject_id)
                                            ->where('cycle', 'Monthly')->first();
                    $provision->status = LoanInterest::STATUS_PROVISIONED;
                    $provision->save();
                }
            }

            // DB::rollBack();
            DB::commit();
            Log::info("Monthly provision has been made with the process of $this->signature for the followings");
            Log::info(print_r($provisions->toArray(), true));
            // return 0;
        } catch (\Exception $ex) {
            DB::rollBack();

            Log::warning("Unable to process $this->signature due to ". $ex->getMessage());
        }
        
        return 0;
    }
}
