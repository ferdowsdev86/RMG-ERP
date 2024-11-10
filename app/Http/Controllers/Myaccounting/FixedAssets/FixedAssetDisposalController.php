<?php

namespace App\Http\Controllers\Myaccounting\FixedAssets;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\FixedAssets\FixedAssetBatch;
use App\Models\FixedAssets\FixedAssetBatchItem;
use App\Models\FixedAssets\FixedAssetBatchItemDepreciation;
use App\Models\FixedAssets\FixedAssetBatchItemUser;
use App\User;
use App\Models\PmsModels\Category;
use App\Models\PmsModels\Product;
use \App\Models\PmsModels\Accounts\BankAccount;
use \App\Models\PmsModels\Accounts\CurrencyType;
use \App\Models\PmsModels\Accounts\Currency;
use \App\Models\PmsModels\Accounts\CostCentre;

use App,DB;
use Illuminate\Support\Facades\Auth;

class FixedAssetDisposalController extends Controller
{
    public function index()
    {
        $title = 'Fixed Asset Disposal';
        $categories = Category::whereHas('products.fixedAssetBatchItems', function($query){
            return $query->where('is_disposed', 0);
        })
        ->get();
        try {
            $data = [
                'title' => $title,
                'categories' => $categories,
                'products' => Product::with([
                    'attributes.attributeOption.attribute'
                ])
                ->whereIn('category_id', $categories->pluck('id')->toArray())
                ->whereHas('fixedAssetBatchItems', function($query){
                    return $query->where('is_disposed', 0);
                })
                ->get(),
                'currencyTypes' => CurrencyType::with(['currencies'])->get(),
            ];
            return view('accounting.backend.pages.fixedAssets.fixedAssetDisposal.index', $data);
        }catch (\Throwable $th){
            return $this->backWithError($th->getMessage());
        }
    }

    public function create()
    {
        if(request()->get('action') == 'batches'){
            $data = [
                'batches' => FixedAssetBatch::whereHas('items', function($query){
                    return $query->where('is_disposed', 0);
                })
                ->when(request()->get('product_id') > 0, function($query){
                    return $query->whereHas('goodsReceivedItemsStockIn.relGoodsReceivedItems', function($query){
                        return $query->where('product_id', request()->get('product_id'));
                    });
                })
                ->get(),
            ];
            return view('accounting.backend.pages.fixedAssets.fixedAssetDisposal.batches', $data);
        }elseif(request()->get('action') == 'items'){
            
            // $finalAssets = FixedAssetBatchItem::with([
            //     'finalAsset',
            //     'batch',
            //     'depreciations',
            //     'physicalStatuses'
            // ])
            // ->when(request()->get('product_id') > 0, function($query){
            //     return $query->where('final_asset_id', request()->get('product_id'));
            // })
            // ->when(request()->get('asset_code') > 0, function($query){
            //     return $query->where('asset_code', 'LIKE', '%'.request()->get('asset_code').'%');
            // })
            // ->where('is_disposed', 0)
            // ->groupBy('asset_code')
            // ->get();            

            $items = FixedAssetBatchItem::with([
                'batch',
                'depreciations',
            ])
            // ->when(request()->get('product_id') > 0, function($query){
            //     return $query->where('final_asset_id', request()->get('product_id'));
            // })
            // ->when(request()->get('asset_code') > 0, function($query){
            //     return $query->where('asset_code', 'LIKE', '%'.request()->get('asset_code').'%');
            // })
            ->where('is_disposed', 0)
            ->get();

            $data = [
                'product_id' => request()->get('product_id'),
                'currency_id' => request()->get('currency_id'),
                'asset_code' => request()->get('asset_code'),
                //'finalAssets' => $finalAssets,
                'items' => $items,
            ];

            return view('accounting.backend.pages.fixedAssets.fixedAssetDisposal.demo', $data);
            return view('accounting.backend.pages.fixedAssets.fixedAssetDisposal.items', $data);
        }
    }

    public function store(Request $request)
    {
        if(in_array($request->payment_type, ['cheque', 'fund-transfer'])){
            $request->validate([
                'payment_details' => 'required'
            ]);
        }
        
        DB::beginTransaction();
        try{
            $journalEntries = [];

            $finalAssets = FixedAssetBatchItem::where('is_disposed', 0)
            ->whereIn('asset_code', $request->assets)
            ->groupBy('asset_code')
            ->get();
            $date = date('Y-m-d');

            if(isset($finalAssets[0])){
                foreach($finalAssets as $key => $finalAsset){
                    $items = FixedAssetBatchItem::where('is_disposed', 0)
                    ->where('asset_code', $finalAsset->asset_code)
                    ->get();
                    $total_asset_value = 0;
                    $total_depriciated_amount = 0;
                    $total_due = 0;
                    if(isset($items[0])){
                        foreach($items as $key => $item){

                            $assetValue = assetValue($item);
                            $total_asset_value += $assetValue;
                            
                            $depriciatedAmount = $item->depreciations->sum('amount');
                            $total_depriciated_amount += $depriciatedAmount;

                            $disposal_amount = ($request->disposal_amount[$item->asset_code] > 0 && $items->count() > 0 ? ($request->disposal_amount[$item->asset_code]/$items->count()) : 0);

                            $due = systemDoubleValue($assetValue-($depriciatedAmount+$disposal_amount), 2);
                            $total_due += $due;

                            $gain_loss = 'equal';
                            if($due > 0){
                                $gain_loss = 'loss';
                            }
                            if($due < 0){
                                $gain_loss = 'gain';
                            }

                            $item->is_disposed = 1;
                            $item->disposal_type = $request->disposal_type[$item->asset_code];
                            $item->disposal_amount = systemDoubleValue($disposal_amount, 2);
                            $item->gain_loss = $gain_loss;
                            $item->disposal_remarks = $request->remarks[$item->asset_code];
                            $item->disposed_at = $request->disposed_at[$item->asset_code];
                            $item->disposed_by = auth()->user()->id;
                            $item->save();

                            $date = $request->disposed_at[$item->asset_code];
                        }
                    }

                    $asset_gain_loss = 'equal';
                    if($total_due > 0){
                        $asset_gain_loss = 'loss';
                    }
                    if($total_due < 0){
                        $asset_gain_loss = 'gain';
                    }

                    if(isset($finalAsset->batch->goodsReceivedItemsStockIn->relPurchaseOrder->cost_centre_id)){
                        $cost_centre_id = $finalAsset->batch->goodsReceivedItemsStockIn->relPurchaseOrder->cost_centre_id;
                    }else{
                        $cost_centre_id = CostCentre::where('hr_unit_id', $finalAsset->batch->goodsReceivedItemsStockIn->relPurchaseOrder->hr_unit_id)
                        ->whereIn('hr_department_id', $finalAsset->batch->goodsReceivedItemsStockIn->relPurchaseOrder->purchaseOrderRequisitions->pluck('hr_department_id')->toArray())->first()->id;
                    }

                    $accountDefaultSettings = accountDefaultSettings();

                    $journalEntries[$finalAsset->batch->goodsReceivedItemsStockIn->relPurchaseOrder->relQuotation->exchange_rate_id][] = [
                        'cost_centre_id' => $cost_centre_id,
                        'chart_of_account_id' => (isset($finalAsset->finalAsset->inventory_adjustments_account_id) && $finalAsset->finalAsset->inventory_adjustments_account_id > 0 ? $finalAsset->finalAsset->inventory_adjustments_account_id : $accountDefaultSettings['inventory_adjustments_account']),
                        'debit' => systemDoubleValue($total_depriciated_amount, 2),
                        'credit' => 0,
                        'narration' => 'Fixed Asset Accumulated Depreciation Debit ',
                        'type' => 'disposal',
                        'source' => $finalAsset->asset_code
                    ];

                    $asset_ledger = $accountDefaultSettings['cwip_asset_account'];
                    if($finalAsset->finalAsset->category->is_fixed_asset == 1){
                        $asset_ledger = (isset($finalAsset->finalAsset->inventory_account_id) && $finalAsset->finalAsset->inventory_account_id > 0 ? $finalAsset->finalAsset->inventory_account_id : $accountDefaultSettings['fixed_asset_account']);
                    }elseif($finalAsset->finalAsset->category->is_cwip == 1){
                        $asset_ledger = (isset($finalAsset->finalAsset->cwip_asset_account_id) && $finalAsset->finalAsset->cwip_asset_account_id > 0 ? $finalAsset->finalAsset->cwip_asset_account_id : $accountDefaultSettings['cwip_asset_account']);
                    }else{
                        $asset_ledger = (isset($finalAsset->finalAsset->inventory_account_id) && $finalAsset->finalAsset->inventory_account_id > 0 ? $finalAsset->finalAsset->inventory_account_id : $accountDefaultSettings['inventory_account']);
                    }

                    $journalEntries[$finalAsset->batch->goodsReceivedItemsStockIn->relPurchaseOrder->relQuotation->exchange_rate_id][] = [
                        'cost_centre_id' => $cost_centre_id,
                        'chart_of_account_id' => $asset_ledger,
                        'debit' => 0,
                        'credit' => systemDoubleValue($total_asset_value, 2),
                        'narration' => 'Fixed Asset Disposal Credit',
                        'type' => 'disposal',
                        'source' => $finalAsset->asset_code
                    ];

                    if($request->disposal_amount[$finalAsset->asset_code] > 0){
                        $debit = $request->chart_of_account_id;
                        if($request->payment_type == 'cash'){
                            $debit = $accountDefaultSettings['cash_in_hand_account'];
                        }elseif($request->payment_type == 'cheque' || $request->payment_type == 'fund-transfer'){
                            $bankAccount = BankAccount::find($request->bank_account_id);
                            if(isset($bankAccount->chart_of_account_id) && $bankAccount->chart_of_account_id > 0){
                                $debit = $bankAccount->chart_of_account_id;
                            }else{
                                $debit = $accountDefaultSettings['bank_account'];
                            }
                        }

                        $journalEntries[$finalAsset->batch->goodsReceivedItemsStockIn->relPurchaseOrder->relQuotation->exchange_rate_id][] = [
                            'cost_centre_id' => $cost_centre_id,
                            'chart_of_account_id' => $debit,
                            'debit' => systemDoubleValue($request->disposal_amount[$finalAsset->asset_code], 2),
                            'credit' => 0,
                            'narration' => 'Fixed Asset Disposal :: '.ucwords(str_replace('-', ' ', $request->payment_type)).' Debit',
                            'type' => 'disposal',
                            'source' => $finalAsset->asset_code
                        ];
                    }

                    if($total_due != 0){
                        $journalEntries[$finalAsset->batch->goodsReceivedItemsStockIn->relPurchaseOrder->relQuotation->exchange_rate_id][] = [
                            'cost_centre_id' => $cost_centre_id,
                            'chart_of_account_id' => (isset($finalAsset->finalAsset->depreciation_disposal_account_id) && $finalAsset->finalAsset->depreciation_disposal_account_id > 0 ? $finalAsset->finalAsset->depreciation_disposal_account_id : $accountDefaultSettings['depreciation_disposal_account']),
                            'debit' => systemDoubleValue(($total_due > 0 ? $total_due : 0), 2),
                            'credit' => systemDoubleValue(($total_due < 0 ? $total_due*(-1) : 0), 2),
                            'narration' => 'Fixed Asset Disposal '.ucwords($asset_gain_loss).' '.($total_due > 0 ? 'Debit' : 'Credit'),
                            'type' => 'disposal',
                            'source' => $finalAsset->asset_code
                        ];
                    }
                }

                if(is_array($journalEntries) && count($journalEntries) > 0){
                    foreach($journalEntries as $exchange_rate_id => $entries){
                        saveLedgerEntries(5, date('Y-m-d H:i:s', strtotime($date.' '.date('H:i:s'))), 1, '', $request->narration, $entries, $exchange_rate_id, 0, 0, 0, getCostCentreCompany($cost_centre_id));
                    }
                }

                DB::commit();
                return $this->backWithSuccess("Fixed Items has been disposed Successfully.");
            }

            return $this->backWithError("Please choose some Fixed Asset Items for Disposal.");
        }catch (\Throwable $th){
            DB::rollback();
            return $this->backWithError($th->getMessage());
        }
    }

    public function show($id)
    {
        
    }

}
