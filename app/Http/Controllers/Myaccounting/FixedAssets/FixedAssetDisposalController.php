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

use App,DB;
use Illuminate\Support\Facades\Auth;

class FixedAssetDisposalController extends Controller
{
    public function index()
    {
        $title = 'Fixed Asset Disposal';
        $categories = Category::has('products.requisitionDeliveryItem.batches.items')
        ->get();
        try {
            $data = [
                'title' => $title,
                'categories' => $categories,
                'products' => Product::with([
                    'attributes.attributeOption.attribute'
                ])
                ->whereIn('category_id', $categories->pluck('id')->toArray())
                ->has('requisitionDeliveryItem.batches.items')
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
                'batches' => FixedAssetBatch::with([
                    'requisitionDeliveryItem.relRequisitionDelivery.relRequisition'
                ])
                ->whereHas('items', function($query){
                    return $query->where('is_disposed', 0);
                })
                ->when(request()->get('product_id') > 0, function($query){
                    return $query->whereHas('requisitionDeliveryItem', function($query){
                        return $query->where('product_id', request()->get('product_id'));
                    });
                })
                ->get(),
            ];
            return view('accounting.backend.pages.fixedAssets.fixedAssetDisposal.batches', $data);
        }elseif(request()->get('action') == 'items'){

            $items = FixedAssetBatchItem::with([
                'batch.requisitionDeliveryItem.product.attributes.attributeOption.attribute',
                'batch.requisitionDeliveryItem.relRequisitionDelivery.relRequisition',
                'batch.requisitionDeliveryItem.relRequisitionDelivery.relRequisition.purchaseOrders.purchaseOrder.relQuotation.exchangeRate.currency',
                'depreciations',
                'currentUser.user',
                'batch.requisitionDeliveryItem.relRequisitionDelivery.relRequisition.purchaseOrders.purchaseOrder.relPurchaseOrderItems',
                'batch.requisitionDeliveryItem.relRequisitionDelivery.relRequisition.purchaseOrders.purchaseOrder.relQuotation.relQuotationItems',
                'batch.requisitionDeliveryItem.assetCostingEntries',
            ])
            ->when(request()->get('fixed_asset_batch_id') > 0, function($query){
                return $query->where('fixed_asset_batch_id', request()->get('fixed_asset_batch_id'));
            })
            ->when(!empty(request()->get('asset_code')), function($query){
                return $query->where('asset_code', request()->get('asset_code'));
            })
            ->whereHas('batch.requisitionDeliveryItem.relRequisitionDelivery.relRequisition.purchaseOrders.purchaseOrder.relQuotation.exchangeRate', function($query){
                return $query->where('currency_id', request()->get('currency_id'));
            })
            ->where('is_disposed', 0)
            ->get();

            $data = [
                'currency_id' => request()->get('currency_id'),
                'items' => $items,
            ];

            return view('accounting.backend.pages.fixedAssets.fixedAssetDisposal.items', $data);
        }
    }

    public function store(Request $request)
    {
        DB::beginTransaction();
        try{
            $journalEntries = [];
            $items = FixedAssetBatchItem::with([
                'batch.requisitionDeliveryItem.relRequisitionDelivery',
                'batch.items',
                'depreciations',

                'batch.requisitionDeliveryItem.relRequisitionDelivery.relRequisition.purchaseOrders.purchaseOrder.relPurchaseOrderItems',
                'batch.requisitionDeliveryItem.relRequisitionDelivery.relRequisition.purchaseOrders.purchaseOrder.relQuotation.relQuotationItems',
                'batch.requisitionDeliveryItem.assetCostingEntries',
            ])
            ->whereIn('id', $request->items)
            ->where('is_disposed', 0)
            ->get();
            if(isset($items[0])){
                foreach($items as $key => $item){
                    $gain_loss = 'equal';

                    $assetValue = assetValue($item);
                    
                    $depriciatedAmount = $item->depreciations->sum('amount');

                    $due = systemDoubleValue($assetValue-($depriciatedAmount+$request->disposal_amount[$item->id]), 2);

                    if($due > 0){
                        $gain_loss = 'loss';
                    }

                    if($due < 0){
                        $gain_loss = 'gain';
                    }

                    $item->is_disposed = 1;
                    $item->disposal_type = $request->disposal_type[$item->id];
                    $item->disposal_amount = systemDoubleValue($request->disposal_amount[$item->id], 2);
                    $item->gain_loss = $gain_loss;
                    $item->disposal_remarks = $request->remarks[$item->id];
                    $item->disposed_at = $request->disposed_at[$item->id];
                    $item->disposed_by = auth()->user()->id;
                    $item->save();

                    $journalEntries[$item->batch->requisitionDeliveryItem->relRequisitionDelivery->relRequisition->purchaseOrders[0]->purchaseOrder->relQuotation->exchange_rate_id][] = [
                        'cost_centre_id' => 2,
                        'chart_of_account_id' => (isset($item->relGoodsReceivedItems->product->inventory_adjustments_account_id) && $item->relGoodsReceivedItems->product->inventory_adjustments_account_id > 0 ? $item->relGoodsReceivedItems->product->inventory_adjustments_account_id : accountDefaultSettings()['fixed_asset_adjustment_account']),
                        'debit' => systemDoubleValue($depriciatedAmount, 2),
                        'credit' => 0,
                        'narration' => 'Fixed Asset Disposal Adjustment Debit ',
                    ];

                    $journalEntries[$item->batch->requisitionDeliveryItem->relRequisitionDelivery->relRequisition->purchaseOrders[0]->purchaseOrder->relQuotation->exchange_rate_id][] = [
                        'cost_centre_id' => 2,
                        'chart_of_account_id' => (isset($item->batch->requisitionDeliveryItem->product->inventory_account_id) && $item->batch->requisitionDeliveryItem->product->inventory_account_id > 0 ? $item->batch->requisitionDeliveryItem->product->inventory_account_id : accountDefaultSettings()['fixed_asset_account']),
                        'debit' => 0,
                        'credit' => systemDoubleValue($assetValue, 2),
                        'narration' => 'Fixed Asset Disposal Credit',
                    ];

                    if($request->disposal_amount[$item->id] > 0){
                        $debit = $request->chart_of_account_id;
                        if($request->payment_type == 'cash'){
                            $debit = accountDefaultSettings()['cash_in_hand_account'];
                        }elseif($request->payment_type == 'cheque'){
                            $bankAccount = BankAccount::find($request->bank_account_id);
                            if(isset($bankAccount->chart_of_account_id) && $bankAccount->chart_of_account_id > 0){
                                $debit = $bankAccount->chart_of_account_id;
                            }else{
                                $debit = accountDefaultSettings()['bank_account'];
                            }
                        }

                        $journalEntries[$item->batch->requisitionDeliveryItem->relRequisitionDelivery->relRequisition->purchaseOrders[0]->purchaseOrder->relQuotation->exchange_rate_id][] = [
                            'cost_centre_id' => 2,
                            'chart_of_account_id' => $debit,
                            'debit' => systemDoubleValue($request->disposal_amount[$item->id], 2),
                            'credit' => 0,
                            'narration' => 'Fixed Asset Disposal :: '.ucwords(str_replace('-', ' ', $request->payment_type)).' Debit',
                        ];
                    }

                    if($due != 0){
                        $journalEntries[$item->batch->requisitionDeliveryItem->relRequisitionDelivery->relRequisition->purchaseOrders[0]->purchaseOrder->relQuotation->exchange_rate_id][] = [
                            'cost_centre_id' => 2,
                            'chart_of_account_id' => (isset($item->batch->requisitionDeliveryItem->product->depreciation_disposal_account_id) && $item->batch->requisitionDeliveryItem->product->depreciation_disposal_account_id > 0 ? $item->batch->requisitionDeliveryItem->product->depreciation_disposal_account_id : accountDefaultSettings()['depreciation_disposal_account']),
                            'debit' => systemDoubleValue(($due > 0 ? $due : 0), 2),
                            'credit' => systemDoubleValue(($due < 0 ? $due*(-1) : 0), 2),
                            'narration' => 'Fixed Asset Disposal '.ucwords($gain_loss).' '.($due > 0 ? 'Debit' : 'Credit'),
                        ];
                    }
                }

                if(is_array($journalEntries) && count($journalEntries) > 0){
                    foreach($journalEntries as $exchange_rate_id => $entries){
                        saveLedgerEntries(5, date('Y-m-d H:i:s'), 1, '', 'Fixed Asset Disposal', $entries, $exchange_rate_id);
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
