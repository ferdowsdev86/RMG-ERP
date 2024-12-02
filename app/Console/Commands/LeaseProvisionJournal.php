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
use App\Models\PmsModels\Accounts\BankAccount;
use App\Models\PmsModels\Accounts\LeaseInstallment;
use \App\Models\PmsModels\Accounts\CostCentre;

class LeaseProvisionJournal extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'lease:monthly-provision-journal';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create Lease Provision Journal';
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
            // $monthStart = date('Y-m-01');
            // $monthEnd = date('Y-m-t');
            $monthStart = date('2024-05-01');
            $monthEnd = date('2024-05-31');

            $provisions = LeaseInstallment::with('lease')->whereBetween('start_date', [$monthStart, $monthEnd])->where('prov_jrnl_status','<>',1)->get();

            $rate = getExchangeRates(1, date('Y-m-d H:i:s'), date('Y-m-d H:i:s')); //1=BDT
            $exchangeRateId = isset($rate['rate']->id) ? $rate['rate']->id : false;
            $logs = [];
            if(!$provisions->isEmpty())
            {
                foreach ($provisions as $key => $value) {
                    $lease = $value->lease;
                    $creator = User::with('employee')->find($lease->created_by);
                    $month_end_date = date('Y-m-t',strtotime($value->start_date));
                    $days = Carbon::parse(date('Y-m-d',strtotime($month_end_date.' +1 day')))->diffInDays(Carbon::parse($value->start_date));
                    $cost_center = $this->_financeService->cost_center_by_unit_dept($lease->unit_id,$creator->employee['as_department_id']);
                    $provision_interest = $value->interest_amount - $value->remaining_interest_amount;
                    $leaseBank = BankAccount::with('chartOfAccount')->find($lease->cb_id);
                    $lease_bank = DB::table('bank_coa')
                    ->where('bank_id',$leaseBank->bank_id)
                    ->where('unit_id',$leaseBank->unit_id)
                    ->first();
                    if($lease_bank->int_lease_finance_acc_id && $lease_bank->int_lease_pbl_acc_id)
                    {
                        $json_data = (object)[
                            'source_point' => 'LEASE PROVISION INTEREST',
                            'show_json_data' => 1,
                            'details' => [
                                ['key'=> 'ERP CODE','value'=> $lease->code],
                                ['key'=> 'REFERENCE CODE','value'=> $lease->reference_code],
                                ['key'=> 'INSTALLMENT NO.','value'=> $value->serial],
                                ['key'=> 'LEASE AMOUNT','value'=> $lease->amount],
                                ['key'=> 'INSTALLMENT AMOUNT','value'=> $value->installment_amount],
                                ['key'=> 'PRINCIPLE AMOUNT','value'=> $value->principle_amount],
                                ['key'=> 'INTEREST AMOUNT','value'=> $value->interest_amount],
                                ['key'=> 'PROVISION INTEREST AMOUNT','value'=> $provision_interest],
                                ['key'=> 'INTEREST RATE','value'=> $value->interest_rate.'%'],
                                ['key'=> 'DAYS','value'=> $days],
                                ['key'=> 'FROM DATE','value'=> date('d-M-Y',strtotime($value->start_date))],
                                ['key'=> 'TO DATE','value'=> date('d-M-Y',strtotime($month_end_date))],
                                ['key'=> 'CURRENCY','value'=> 'BDT'],
                            ],
                            'subject_id' => $lease->id,
                            'subject_type' => 'provision_interest'
                        ];

                        $item_data = [];
                        array_push($item_data, [
                            'cost_centre_id' => $cost_center ? $cost_center->id : null,
                            'chart_of_account_id' => $lease_bank->int_lease_finance_acc_id,
                            'debit' => $provision_interest,
                            'credit' => 0,
                            'narration' => "Lease Provision Interest :: Ref No. $lease->reference_no [Int BDT $provision_interest for $days days @ $value->interest_rate%]",
                            'type' => 'lease_provision_interest',
                            'source' => $value->id,
                        ]);
                        array_push($item_data, [
                            'cost_centre_id' => $cost_center ? $cost_center->id : null,
                            'chart_of_account_id' => $lease_bank->int_lease_pbl_acc_id,
                            'debit' => 0,
                            'credit' => $provision_interest,
                            'narration' => "Lease Provision Interest :: Ref No. $lease->reference_no [Int BDT $provision_interest for $days days @ $value->interest_rate%]",
                            'type' => 'lease_provision_interest',
                            'source' => $value->id
                        ]);
                        $entry_type_id = 5;
                        $datetime = date('Y-m-d H:i:s');
                        $tag_id = 1;
                        $number = '';
                        $notes = 'LEASE PROVISION INTEREST';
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

                        if($entry)
                        {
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

                            $leaseUpdate = LeaseInstallment::find($value->id)->update(['prov_jrnl_status' => 1]);
                            if($leaseUpdate)
                            {
                                $logs[] = [
                                    'key'=> 'ERP CODE','value'=> $lease->code,
                                    'key'=> 'INSTALLMENT AMOUNT','value'=> $value->installment_amount,
                                    'key'=> 'PRINCIPLE AMOUNT','value'=> $value->principle_amount,
                                    'key'=> 'PROVISION INTEREST AMOUNT','value'=> $provision_interest,
                                    'key'=> 'INTEREST RATE','value'=> $value->interest_rate.'%',
                                    'key'=> 'DAYS','value'=> $days,
                                ];
                            }
                        }
                    }
                }
                if(count($logs) > 0)
                {
                    $message = "Total lease provision insterest ".count($logs)." Time ".date('Y-m-d H:i:s');
                    $history = json_encode($logs);
                    DB::table('error')->insert([
                        'msg' => $message,
                        'history' => $history
                    ]);
                }else{
                    DB::table('error')->insert([
                        'msg' => 'No lease provision insterest data inserted Time '.date('Y-m-d H:i:s'),
                        'history' => json_encode([])
                    ]);
                }
            }
            DB::commit();
        } catch (\Exception $th) {
            DB::rollBack();
            $this->error('Import Payment Data Transfer To Oracle Error Occurred: ' . $th->getMessage());
        }
        return 0;
    }
}
