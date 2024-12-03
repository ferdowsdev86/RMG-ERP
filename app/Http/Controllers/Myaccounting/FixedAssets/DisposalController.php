<?php

namespace App\Http\Controllers\Myaccounting\FixedAssets;

use App, DB, Auth;
use Carbon\Carbon;
use App\Http\Controllers\Controller;
use App\Models\PmsModels\Accounts\ChartOfAccount;
use Illuminate\Http\Request;
use App\User;
use App\Models\PmsModels\Category;
use App\Models\PmsModels\Product;
use App\Models\PmsModels\DisposalItem;
use \App\Models\PmsModels\Accounts\CostCentre;
use App\Services\Finance\FinanceService;
use App\Models\PmsModels\Accounts\FiscalYear;
use App\Models\PmsModels\Accounts\Entry;
use App\Models\PmsModels\Accounts\EntryItem;
use App\Models\FixedAssets\FixedAssetBatchItem;
use App\Models\FixedAssets\FixedAssetBatch;
use App\Models\FixedAssets\FixedAssetBatchItemDepreciation;
use GuzzleHttp\Handler\Proxy;

class DisposalController extends Controller{

    protected $financeService;

    public function __construct(FinanceService $financeService)
    {
        $this->financeService = $financeService;
        ini_set('zlib.output_compression', 1);
    }

    public function itemDisposalJournal(Request $e){
        //cash/bank Dr
        //accumulated depreciation account Dr
        //in-case of loss p/l account Dr (40202)
        // $info = DB::table('pms.disposal_items as di')
        // ->join('pms.products as p', 'p.id', 'di.product_id')
        // //->join('pms.chart_of_accounts as coa', 'coa.id', 'p.cwip_asset_account_id')
        // ->select(
        //     'di.*',
        //     'p.cwip_asset_account_id'
        // )
        // ->where('di.id', $e->disposal_id)
        // ->first();
        //profit loss account - 40202

        $info = FixedAssetBatchItem::find($e->disposal_item_id);
        $batchItems = FixedAssetBatchItem::with(['batch.product','depreciations'])->where('depreciation_status','<>',1)->where('fixed_asset_batch_id', $info->fixed_asset_batch_id)->get()->groupBy('fixed_asset_batch_id');
        $depreciateItems = [];
        $closeItems = [];
        $rate = getExchangeRates(1, date('Y-m-d H:i:s'), date('Y-m-d H:i:s'));
        $exchangeRateId = isset($rate['rate']->id) ? $rate['rate']->id : false;
        $costCenterCompanies = CostCentre::pluck('company_id','id')->toArray();
        $date = date('Y-m-d');
        foreach ($batchItems as $key => $batch) {

            $from_date = date('Y-m',strtotime($batch[0]->batch->depreciation_start_date)) == date('Y-m',strtotime($date)) ? $batch[0]->batch->depreciation_start_date : date('Y-m-01',strtotime($date));
            $to_date = date('Y-m-d',strtotime($date));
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

        //depreciation integration end till today
        
        $info = FixedAssetBatchItem::find($e->disposal_item_id);
        $asset_account_id = FixedAssetBatch::find($info->fixed_asset_batch_id)->asset_account_id;

        $depreciation = FixedAssetBatchItemDepreciation::where('fixed_asset_batch_item_id', $e->disposal_item_id)->sum('amount');
        $profit_loss = $info->asset_value - $depreciation - $e->disposal_amount;

        $info->is_disposed = 1;
        $info->disposal_type = $e->disposed_type;
        $info->disposed_at = date('Y-m-d');
        $info->disposed_by = Auth::id();
        $info->disposal_amount = $e->disposal_amount;

        $ledgerEntries = [];
        $asset_value = $info->disposal_amount + $depreciation;
        $gain_loss = 'equal';

        //sales value either cash or bank
        array_push($ledgerEntries, [
            'cost_centre_id' => 1,
            'chart_of_account_id' => 647, //cash or bank ledger id
            'debit' => $info->disposal_amount,
            'credit' => 0,
            'narration' => 'Item dispose through Cash',
            'type' => 'item-disposal',
            'source' => $info->id
        ]);

        //acc depreciation
        array_push($ledgerEntries, [
            'cost_centre_id' => 1,
            'chart_of_account_id' => 199, //acc depreciation account
            'debit' => $depreciation,
            'credit' => 0,
            'narration' => 'Depreciation of disposed item',
            'type' => 'item-disposal',
            'source' => $info->id
        ]);

        //loss
        if($profit_loss > 0){
            $gain_loss = 'loss';
            $asset_value += $profit_loss;
            array_push($ledgerEntries, [
                'cost_centre_id' => 1,
                'chart_of_account_id' => 918, //gain/loss ledger code - 40202
                'debit' => $profit_loss,
                'credit' => 0,
                'narration' => 'Loss on Item Disposal',
                'type' => 'item-disposal',
                'source' => $info->id
            ]);
        }

        //gain
        if($profit_loss < 0){
            $gain_loss = 'gain';
            $asset_value += $profit_loss;
            array_push($ledgerEntries, [
                'cost_centre_id' => 1,
                'chart_of_account_id' => 918, //gain/loss ledger code - 40202
                'debit' => 0,
                'credit' => -$profit_loss,
                'narration' => 'Profit on Item Disposal',
                'type' => 'item-disposal',
                'source' => $info->id
            ]);
        }

        //asset ledger
        array_push($ledgerEntries, [
            'cost_centre_id' => 1,
            'chart_of_account_id' => $asset_account_id,
            'debit' => 0,
            'credit' => $asset_value,
            'narration' => 'Item Disposal',
            'type' => 'item-disposal',
            'source' => $info->id
        ]);

        $info->gain_loss = $gain_loss;
        $info->save();

        //dd($ledgerEntries);
        $json_data = (object)[
            'source_point' => 'Item Disposal',
            'show_json_data' => 1,
            'details' => [],
            'subject_id' => $info->id,
            'subject_type' => 'item-disposal'
        ];

        $entry = $this->financeService->saveLedgerEntries(5, date('Y-m-d H:i:s'), 1, '', 'Item Disposal', $ledgerEntries, 182, 0, 0, 0, 1, $json_data);
        if($entry['success'] == true){
            return response()->json([
                'error' => false, 
                'msg' => $entry['message'],
                'journal_code' => $entry['entry']->code,
                'journal_id' => $entry['entry']->id
            ]);
        }

        return response()->json([
            'error' => true, 
            'msg' => 'Unable to create Journal'
        ]);
    }
    
    public function itemDisposals(){
        $data['items'] = Product::with(['category'])->where(function($q){
            $q->whereNull('is_disposed')->orWhere('is_disposed', 0);
        })
        //->where('is_final_asset', 1)
        ->whereIn('cwip_asset_account_id', [261,262,263,264,265,266,267,268,269,270,819])
        ->where('unit_price', '>', 0)
        ->whereNotNull('cwip_asset_account_id')
        ->orderBy('name', 'asc')
        ->limit(5)
        ->get();
        $data['title'] = 'Disposable Items';
        return view('accounting.backend.pages.fixedAssets.fixedAssetDisposal.itemDisposals', $data);
    }

    public function disposedItems(){
        $data['items'] = DB::table('pms.disposal_items as di')
        ->join('pms.products as p', 'p.id', 'di.product_id')
        ->join('pms.categories as c', 'c.id', 'p.category_id')
        ->select(
            'p.*',
            'c.name as category',
            'di.id as disposal_id',
            'di.depreciation as depreciation',
            'di.current_value as cv',
            'di.sales_value as sv'
        )
        ->paginate(100);
        $data['title'] = 'Disposed Items';
        return view('accounting.backend.pages.fixedAssets.fixedAssetDisposal.disposedItems', $data);
    }

    public function itemDisposalStore(Request $e){
        $item_ids = $e->product_id;
        for($i = 0; $i < count($item_ids); $i++){
            if($item_ids[$i]){
                //$item_info = Product::with(['cwip_coa'])->find($item_ids[$i]);
                //$depreciation = $e->current_price[$i] * $item_info;
                $qry = new DisposalItem;
                $qry->product_id = $item_ids[$i];
                $qry->current_value = $e->current_price[$i];
                $qry->sales_value = $e->sales_price[$i];
                $qry->depreciation = rand(0, 10); //$item_info;
                $qry->disposed_by = Auth::id();
                $qry->save();   
                
                FixedAssetBatchItem::where('id', $item_ids[$i])->update([
                    'is_disposed' => 1
                ]);
            }
        }

        return response()->json([
            'error' => false, 
            'msg' => 'Success', 
            'back' => url('accounting/disposed-items')
        ]);
    }
}