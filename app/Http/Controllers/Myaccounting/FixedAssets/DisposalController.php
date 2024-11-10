<?php

namespace App\Http\Controllers\Myaccounting\FixedAssets;

use App, DB, Auth;
use App\Http\Controllers\Controller;
use App\Models\PmsModels\Accounts\ChartOfAccount;
use Illuminate\Http\Request;
use App\User;
use App\Models\PmsModels\Category;
use App\Models\PmsModels\Product;
use App\Models\PmsModels\DisposalItem;
use \App\Models\PmsModels\Accounts\CostCentre;
use App\Services\Finance\FinanceService;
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