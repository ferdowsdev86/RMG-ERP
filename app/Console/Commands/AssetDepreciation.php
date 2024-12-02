<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use App\Models\PmsModels\Accounts\Entry;
use App\Models\PmsModels\Accounts\EntryItem;
use App\Models\PmsModels\Accounts\CostCentre;
use App\Models\PmsModels\Accounts\FiscalYear;
use App\Models\FixedAssets\FixedAssetBatchItem;
use App\Models\FixedAssets\FixedAssetBatchItemDepreciation;

class AssetDepreciation extends Command
{

    protected $signature = 'schedule:asset-depreciation';

    protected $description = 'Command description';

    public function __construct()
    {
        parent::__construct();
    }


    public function handle()
    {
        DB::beginTransaction();
        try {
            $batchItems = FixedAssetBatchItem::with(['batch.product','depreciations'])->where('depreciation_status','<>',1)->get()->groupBy('fixed_asset_batch_id');
            $depreciateItems = [];
            $closeItems = [];
            $rate = getExchangeRates(1, date('Y-m-d H:i:s'), date('Y-m-d H:i:s'));
            $exchangeRateId = isset($rate['rate']->id) ? $rate['rate']->id : false;
            $costCenterCompanies = CostCentre::pluck('company_id','id')->toArray();
            $date = date('Y-m-d');
            foreach ($batchItems as $key => $batch) {

                $from_date = date('Y-m',strtotime($batch[0]->batch->depreciation_start_date)) == date('Y-m',strtotime($date)) ? $batch[0]->batch->depreciation_start_date : date('Y-m-01',strtotime($date));
                $to_date = date('Y-m-t',strtotime($date));
                $days = Carbon::parse(date('Y-m-d',strtotime($to_date.' +1 day')))->diffInDays(Carbon::parse($from_date));
                foreach ($batch as $item) {
                    $prev_depreciation = intval(count($item->depreciations)/12);

                    $depreciation_status = 0;
                    $totalPrevDepreciateAmount = collect($item->depreciations)->sum('amount');
                    if($prev_depreciation < 1)
                    {
                        $per_day_depreciate_amount = ($item->asset_value * ($item->batch->depreciation_rate/100))/365;
                        $depreciate_amount = number_format($per_day_depreciate_amount * $days,2,'.','');
                        $total_depreciate_amount = number_format($depreciate_amount+$totalPrevDepreciateAmount,2,'.','');
                        if($total_depreciate_amount > $item->asset_value)
                        {
                            $depreciate_amount = number_format($item->asset_value - $totalPrevDepreciateAmount,2,'.','');
                            $depreciation_status = 1;
                        }elseif ($total_depreciate_amount == $item->asset_value) {
                            $depreciation_status = 1;
                        }
                    }else{
                        $totalMonth = $prev_depreciation * 12;
                        $itemPrevDepreciateAmount = collect($item->depreciations)->take($totalMonth)->sum('amount');
                        $currentValue = $item->asset_value - $itemPrevDepreciateAmount;
                        $per_day_depreciate_amount = ($currentValue * ($item->batch->depreciation_rate/100))/365;
                        $depreciate_amount = number_format($per_day_depreciate_amount * $days,2,'.','');
                        $total_depreciate_amount = number_format($depreciate_amount+$totalPrevDepreciateAmount,2,'.','');
                        if($total_depreciate_amount > $item->asset_value)
                        {
                            $depreciate_amount = number_format($item->asset_value - $totalPrevDepreciateAmount,2,'.','');
                            $depreciation_status = 1;
                        }elseif ($total_depreciate_amount == $item->asset_value) {
                            $depreciation_status = 1;
                        }
                    }
                    if($depreciation_status == 1)
                    {
                        $closeItems[] = $item->id;
                    }

                    if($depreciate_amount > 0)
                    {
                        if(isset($depreciateItems[$key]['batch']))
                        {
                            $depreciateItems[$key]['batch']['journal'][0]['debit'] += $depreciate_amount;
                            $depreciateItems[$key]['batch']['journal'][1]['credit'] += $depreciate_amount;
                            $depreciateItems[$key]['batch']['amount'] += $depreciate_amount;
                        }else{
                            $depreciateItems[$key]['batch'] = [
                                'id' => $item->fixed_asset_batch_id,
                                'batch_no' => $item->batch->batch,
                                'date' => $date,
                                'product' => $item->batch->product->name,
                                'date' => $date,
                                'from' => $from_date,
                                'to' => $to_date,
                                'days' => $days,
                                'amount' => $depreciate_amount,
                                'per_day_rate' => number_format($per_day_depreciate_amount,4,'.',''),
                            ];

                            $depreciateItems[$key]['batch']['journal'][0] =  [
                                'cost_centre_id' => $item->batch->cost_centre_id,
                                'chart_of_account_id' =>$item->batch->expense_account_id,
                                'debit' => $depreciate_amount,
                                'credit' => 0,
                                'narration' => 'Asset Depreciation :: Depreciation Expense Debit',
                                'type' => 'depreciation-book',
                                'source' => $item->fixed_asset_batch_id,
                                'date' => $date,
                                'exchange_rate_id' => $exchangeRateId
                            ];
                            $depreciateItems[$key]['batch']['journal'][1] =  [
                                'cost_centre_id' => $item->batch->cost_centre_id,
                                'chart_of_account_id' =>$item->batch->accumulated_account_id,
                                'debit' => 0,
                                'credit' => $depreciate_amount,
                                'narration' => 'Asset Depreciation :: Accumulated Depreciation Credit',
                                'type' => 'depreciation-book',
                                'source' => $item->fixed_asset_batch_id,
                                'date' => $date,
                                'exchange_rate_id' => $exchangeRateId
                            ];
                        }
                        $depreciateItems[$key]['asset_codes'][] = $item->asset_code;
                        $depreciateItems[$key]['items'][] = [
                            'fixed_asset_batch_id' => $item->fixed_asset_batch_id,
                            'fixed_asset_batch_item_id' => $item->id,
                            'date' => $date,
                            'from' => $from_date,
                            'to' => $to_date,
                            'days' => $days,
                            'amount' => $depreciate_amount,
                            'per_day_rate' => $per_day_depreciate_amount,
                        ];
                    }
                }
            }

            foreach ($depreciateItems as $key => $value) {

                FixedAssetBatchItemDepreciation::insert($value['items']);
                $json_details = [
                    ['key' => 'BATCH NO','value' =>$value['batch']['batch_no']],
                    ['key' => 'PRODUCT','value' =>$value['batch']['product']],
                    ['key' => 'AMOUNT','value' => $value['batch']['amount']],
                    ['key' => 'PER DAY DEPRECIATION','value' =>$value['batch']['per_day_rate']],
                    ['key' => 'DATE','value' =>$value['batch']['date']],
                    ['key' => 'FROM','value' =>$value['batch']['from']],
                    ['key' => 'TO','value' =>$value['batch']['to']],
                    ['key' => 'DAYS','value' =>$value['batch']['days']],
                    ['key' => 'BATCH ITEMS','value' => implode(', ',$value['asset_codes'])],
                ];
                $json_data = (object)[
                    'source_point' => 'ASSET DEPRECIATION',
                    'show_json_data' => 1,
                    'details' => $json_details,
                    'subject_id' => $value['batch']['id'],
                    'subject_type' => 'depreciation-book',
                ];
                $number = '';
                $notes = 'Asset Depreciation';
                $is_advance = 0;
                $advance_category_id = 0;
                $is_manual = 0;
                $company_id = $costCenterCompanies[$value['batch']['journal'][0]['cost_centre_id']];
                $fiscalYear = FiscalYear::whereDoesntHave('fromFiscalYearClosing', function($query) use($company_id){
                    return $query->where('company_id', $company_id);
                })
                ->first();
                $code = entryUniqueCode(strlen('JNL')+12, 'JNL'.'-'.date('ymd', strtotime($date)).'-', 'pms.entries', 'code');

                $entry = Entry::create([
                    'code' => $code,
                    'fiscal_year_id' => $fiscalYear->id,
                    'entry_type_id' => 5,//Journal
                    'tag_id' => 1,
                    'number' => (empty($number) ? $code : $number),
                    'date' => $date,
                    'time' => date('H:i:s'),
                    'exchange_rate_id' => $exchangeRateId,
                    'debit' => $value['batch']['journal'][0]['debit'],
                    'credit' => $value['batch']['journal'][1]['credit'],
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
                    foreach($value['batch']['journal'] as $key => $item){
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
                }

                if(!$entry)
                {
                    DB::rollBack();
                    $data['message'] = 'Failed to create journal';
                    DB::table('error')->insert([
                        'msg' => 'No asset deparication booked '.date('Y-m-d H:i:s'),
                        'history' => json_encode([])
                    ]);
                    return response()->json($data);
                }
            }

            if(count($closeItems) > 0)
            {
                FixedAssetBatchItem::whereIn('id',$closeItems)->update(['depreciation_status'=>1]);
            }
            DB::commit();
        } catch (\Exception $th) {
            DB::rollBack();
            $this->error('Export Payment Data Transfer To Oracle Error Occurred: ' . $th->getMessage());
        }
    }
}
