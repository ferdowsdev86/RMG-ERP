<?php

namespace App\Http\Controllers\Myaccounting\FixedAssets;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\FixedAssets\FixedAssetBatch;
use App\Models\FixedAssets\FixedAssetBatchItem;
use App\Models\FixedAssets\FixedAssetBatchItemDepreciation;
use App\Models\FixedAssets\FixedAssetBatchUser;
use App\User;
use App\Models\PmsModels\Category;
use App\Models\PmsModels\Product;

use App, DB;
use Illuminate\Support\Facades\Auth;

class ProcessDepreciationController extends Controller
{
    public function index()
    {
        $title = 'Process Depreciations';
        $categories = Category::has('products.requisitionDeliveryItem.batches.items')
        // ->where(function($query){
        //     return $query->where('is_fixed_asset', 1)->orWhere('is_cwip', 1);
        // })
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
            ];
            return view('accounting.backend.pages.fixedAssets.processDepreciation.index', $data);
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
            return view('accounting.backend.pages.fixedAssets.processDepreciation.batches', $data);
        }elseif(request()->get('action') == 'items'){
            $from = date('Y-m-01', strtotime(request()->get('year').'-'.request()->get('month')));
            $to = date('Y-m-t', strtotime(request()->get('year').'-'.request()->get('month')));
            $data = [
                'from' => $from,
                'to' => $to,
                'items' => FixedAssetBatchItem::with([
                    'batch.items',
                    'batch.requisitionDeliveryItem.product.attributes.attributeOption.attribute',
                    'batch.requisitionDeliveryItem.relRequisitionDelivery.relRequisition.purchaseOrders.purchaseOrder.relQuotation.exchangeRate.currency',
                    'depreciations',


                    'batch.requisitionDeliveryItem.relRequisitionDelivery.relRequisition.purchaseOrders.purchaseOrder.relPurchaseOrderItems',
                    'batch.requisitionDeliveryItem.relRequisitionDelivery.relRequisition.purchaseOrders.purchaseOrder.relQuotation.relQuotationItems',
                    'batch.requisitionDeliveryItem.assetCostingEntries',
                ])
                ->when(request()->get('product_id') > 0, function($query){
                    return $query->whereHas('batch.requisitionDeliveryItem', function($query){
                        return $query->where('product_id', request()->get('product_id'));
                    });
                })
                ->when(request()->get('fixed_asset_batch_id') > 0, function($query){
                    return $query->where('fixed_asset_batch_id', request()->get('fixed_asset_batch_id'));
                })
                ->when(request()->get('asset_code') > 0, function($query){
                    return $query->where('asset_code', 'LIKE', '%'.request()->get('asset_code').'%');
                })
                ->whereDoesntHave('depreciations', function($query) use($from, $to){
                    return $query->where('from', $from)
                    ->where('to', $to);
                })
                ->whereHas('batch', function($query) use($from, $to){
                    return $query->where('depreciation_start_date', '<=', $to);
                })
                ->where('is_disposed', 0)
                ->get(),
            ];
            return view('accounting.backend.pages.fixedAssets.processDepreciation.items', $data);
        }
    }

    public function store(Request $request)
    {
        $request->validate([
            'from' => 'required',
            'to' => 'required',
            'items' => 'required',
            'items.*' => 'required',
            'amount' => 'required',
            'amount.*' => 'required',
        ]);

        DB::beginTransaction();
        try{
            $journalEntries = [];
            $count = 0;
            if(isset($request->items[0])){
                foreach($request->items as $key => $item_id){
                    $item = FixedAssetBatchItem::find($item_id);
                    FixedAssetBatchItemDepreciation::create([
                        'fixed_asset_batch_item_id' => $item_id,
                        'date' => date('Y-m-d'),
                        'from' => $request->from,
                        'to' => $request->to,
                        'amount' => $request->amount[$item_id],
                        'remarks' => $request->remarks[$item_id],
                    ]);

                    $journalEntries[$item->batch->requisitionDeliveryItem->relRequisitionDelivery->relRequisition->purchaseOrders[0]->purchaseOrder->relQuotation->exchange_rate_id][] = [
                        'cost_centre_id' => 2,
                        'chart_of_account_id' => (isset($item->batch->requisitionDeliveryItem->product->depreciation_cost_account_id) && $item->batch->requisitionDeliveryItem->product->depreciation_cost_account_id > 0 ? $item->batch->requisitionDeliveryItem->product->depreciation_cost_account_id : accountDefaultSettings()['depreciation_cost_account']),
                        'debit' => $request->amount[$item_id],
                        'credit' => 0,
                        'narration' => 'Fixed Asset Depreciation Cost Debit',
                    ];

                    $journalEntries[$item->batch->requisitionDeliveryItem->relRequisitionDelivery->relRequisition->purchaseOrders[0]->purchaseOrder->relQuotation->exchange_rate_id][] = [
                        'cost_centre_id' => 2,
                        'chart_of_account_id' => (isset($item->relGoodsReceivedItems->product->inventory_adjustments_account_id) && $item->relGoodsReceivedItems->product->inventory_adjustments_account_id > 0 ? $item->relGoodsReceivedItems->product->inventory_adjustments_account_id : accountDefaultSettings()['fixed_asset_adjustment_account']),
                        'debit' => 0,
                        'credit' => $request->amount[$item_id],
                        'narration' => 'Fixed Asset Adjustment Credit ',
                    ];

                    $count++;
                }
            }

            if($count > 0){
                foreach($journalEntries as $exchange_rate_id => $entries){
                    saveLedgerEntries(5, date('Y-m-d H:i:s'), 1, '', 'Monthly Depreciation of Fixed Asset', $entries, $exchange_rate_id);
                }

                DB::commit();
                return $this->backWithSuccess($count." assets have been depriciated.");
            }
            return $this->backWithError("Something went wrong!");
        }catch(\Throwable $th){
            DB::rollback();
            return $this->backWithError($th->getMessage());
        }
    }

    public function show($id)
    {

    }

    public function edit($id)
    {
        
    }

    public function update(Request $request, $id)
    {
        
    }

    public function destroy($id)
    {
        
    }
}
