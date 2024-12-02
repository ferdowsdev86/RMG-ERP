<?php

namespace App\Console\Commands;

use App\User;
use DateTime;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use App\Models\PmsModels\Accounts\Entry;
use App\Services\Finance\FinanceService;
use App\Models\PmsModels\Accounts\EntryItem;
use App\Models\PmsModels\Accounts\EntryType;
use App\Models\PmsModels\Accounts\FiscalYear;
use App\Models\PmsModels\Accounts\CostCentre;

class UpasInterest extends Command
{
    protected $financeService;
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'upas:interest';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'UPAS Interest Charging';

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
        $loans = DB::table('mbmcomm.cm_bank_acceptance_imp as acc')
            ->select('acc.*','s.sup_id',
            's.sup_name','s.sup_code','s.payable_account_id','btb.file_id','btb.bank_id','b.bank_name',
            'btb.lc_number','btb.lc_type_id','btb.company_id','l.lc_type_name',
            DB::raw("(REPLACE(FORMAT(IFNULL(acc.value,0), 2), ',', '')) AS value"))
            ->join('mbmcomm.btb_master as btb','acc.btb_master_id','=','btb.id')
            ->join('bank as b','btb.bank_id','=','b.id')
            ->leftJoin('mbmcomm.setup_lc_type as l','btb.lc_type_id','=','l.id')
            ->join('mr_supplier as s','btb.mr_supplier_id','=','s.sup_id')
            ->whereNull('acc.dad_date')
            ->whereIn('btb.lc_type_id',[2,3,6])//2=UPAS,3=MIXED UPAS,6=DAYS
            ->where([['acc.loan_journal_status',1],['acc.supplier_due_date','<',date('Y-m-d')]])
            ->get();

        $bank_interest = DB::table('bank_interest')->whereIn('bank_id',collect($loans)->pluck('bank_id')->unique()->all())->where([['int_month',date('M')],['int_year',date('Y')]])->get();
        $bank_interest = collect($bank_interest)->groupBy('bank_id')->map(function($q){
            $b = collect($q)->first();
            return ($b->so_for ?? 0) + ($b->fixed_amount ?? 0);
        });

        if(!$loans->isEmpty())
        {
            DB::beginTransaction();
            try {
                $exchange_rate = $this->financeService->current_exchange_rate('USD');
                foreach ($loans as $loan) {
                    $import_master = implode(', ',DB::table('mbmcomm.import_master')->where('cm_bank_acpt_id',$loan->id)->pluck('transp_doc_no1')->toArray());
                    $file_info = $this->financeService->file_info($loan->file_id);
                    $cost_center = $this->financeService->cost_center_by_unit_dept($file_info->hr_unit,56);//56=Commercial Department
                    $bank_coa =  $this->financeService->bank_coa($loan->bank_id,$file_info->hr_unit);
                    $upas_interest_account_id = $bank_coa ? $bank_coa->upas_int_acc_id : null;//UPAS ACCOUNT
                    $upas_interest_payable_account_id = $bank_coa ? $bank_coa->upas_int_payable_acc_id : null;;//UPAS INTEREST ACCOUNT
                    //$bank_upas_coa_account = coa_info(302040101);//HSBC UPAS
                    //$upas_interest_coa_account = coa_info(503060101);//HSBC UPAS A/C-XXXXX
                    if($upas_interest_account_id && $upas_interest_payable_account_id)
                    {
                        $startDate = date('Y-m-d', strtotime($loan->supplier_due_date. ' + 1 day'));
                        if(date('Y-m',strtotime($startDate)) != date('Y-m'))
                        {
                            $startDate = date('Y-m-d');
                        }
                        $endDate = date("Y-m-t", strtotime($startDate));
                        // $endDate = date('Y-m-d',strtotime($endDate.'+ 1 day'));
                        $date1 = new DateTime($startDate);
                        $date2 = new DateTime($endDate);
                        $days  = $date2->diff($date1)->format('%a');
                        $interestRate = isset($bank_interest[$loan->bank_id]) ? $bank_interest[$loan->bank_id] : 0;
                        $per_day_interest = number_format((($loan->value * $interestRate)/360)/100,4,'.','');

                        $interest_amount_dollar = number_format($per_day_interest * $days,2,'.','');


                        $total_amount = number_format($interest_amount_dollar * $exchange_rate->buying_rate,2,'.','');
                        if($total_amount > 0)
                        {
                            $perDayInterestAmount = number_format($per_day_interest * $exchange_rate->buying_rate,4,'.','');
                            $json_data = (object)[
                                'source_point' => 'INTEREST CHARGING',
                                'show_json_data' => 1,
                                'details' => [
                                    ['key'=> 'ILC NO.','value'=> $loan->lc_number],
                                    ['key'=> 'TYPE','value'=> $loan->lc_type_name],
                                    ['key'=> 'B/L NO.','value'=> $import_master],
                                    ['key'=> 'AMOUNT','value'=> number_format($loan->value * $exchange_rate->buying_rate,2,'.','')],
                                    ['key'=> 'PER DAY INTEREST','value'=> $perDayInterestAmount],
                                    ['key'=> 'INTEREST AMOUNT','value'=> round($total_amount)],
                                    ['key'=> 'EXCHANGE RATE','value'=> $exchange_rate->buying_rate],
                                    ['key'=> 'START DATE','value'=> date('d-M-Y',strtotime($startDate))],
                                    ['key'=> 'END DATE','value'=> date('d-M-Y',strtotime($endDate))],
                                    ['key'=> 'TOTAL DAYS','value'=> $days],
                                ],
                                'subject_id' => $loan->id,
                                'subject_type' => 'interest_charging',
                            ];

                            $item_data = [];
                            if($upas_interest_account_id && $upas_interest_payable_account_id)
                            {
                                array_push($item_data, [
                                    'cost_centre_id' => $cost_center ? $cost_center->id : null,
                                    'chart_of_account_id' => $upas_interest_account_id,
                                    'debit' => $total_amount,
                                    'credit' => 0,
                                    'narration' => "UPAS Interest :: ILC No. $loan->lc_number ($loan->lc_type_name) and B/L NO.:: $import_master  [Interest BDT $total_amount for $days days @ $interestRate%]",
                                    'type' => 'interest_charging',
                                    'source' => $loan->id
                                ]);
                                array_push($item_data, [
                                    'cost_centre_id' => $cost_center ? $cost_center->id : null,
                                    'chart_of_account_id' => $upas_interest_payable_account_id,
                                    'debit' => 0,
                                    'credit' => $total_amount,
                                    'narration' => "UPAS Interest Payable :: ILC No. $loan->lc_number ($loan->lc_type_name) and B/L NO.:: $import_master  [Interest BDT $total_amount for $days days @ $interestRate%]",
                                    'type' => 'interest_charging',
                                    'source' => $loan->id,
                                ]);

                                $entry_type_id = 5;
                                $datetime = date('Y-m-d H:i:s');
                                $tag_id = 1;
                                $number = '';
                                $notes = 'UPASS INTEREST';
                                $items = $item_data;
                                $exchange_rate_id = $exchange_rate->id;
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
                                    'exchange_rate_id' => $exchange_rate_id,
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
                                    
                                }else{
                                    $message = "BL No $import_master failed to create provision interest journal Time ".date('Y-m-d H:i:s');
                                    $history = json_encode([]);
                                    DB::table('error')->insert([
                                        'msg' => $message,
                                        'history' => $history
                                    ]);
                                }
                                // reviewStatus($entry, true);
                            }else{
                                $message = "BL No $import_master failed to create provision interest journal Time ".date('Y-m-d H:i:s');
                                $history = json_encode([]);
                                DB::table('error')->insert([
                                    'msg' => $message,
                                    'history' => $history
                                ]);
                            }

                        }
                    }
                }
                DB::commit();
            } catch (\Throwable $th) {
                DB::rollBack();
            }
        }
    }
}
