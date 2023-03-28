<?php

namespace App\Http\Controllers\Myaccounting\FixedAssets;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\PmsModels\Purchase\PurchaseOrder;
use App\Models\PmsModels\Purchase\PurchaseOrderItem;
use App\Models\PmsModels\Product;
use App\Models\FixedAssets\AssetCostingEntry;
use App\Models\FixedAssets\FixedAssetBatch;
use App\Models\FixedAssets\FixedAssetBatchItem;
use App\Models\FixedAssets\FixedAssetBatchItemUser;
use App\Models\PmsModels\RequisitionDelivery;
use App\Models\PmsModels\RequisitionDeliveryItem;
use App\Models\PmsModels\QuotationsItems;

use App, DB;
use Illuminate\Support\Facades\Auth;

class CWIPtoAssetController extends Controller
{
    public function index()
    {
        $title = 'CWIP to Asset';
        try {
            $data = [
                'title' => $title,
                'purchaseOrders' => PurchaseOrder::where('is_closed', 0)
                ->where(function($query){
                    return $query->whereHas('relPurchaseOrderItems.relProduct.category', function($query){
                        return $query->where('is_cwip', 1);
                    })
                    ->orWhereHas('purchaseOrderRequisitions.requisition.projectTask');
                })
                ->doesntHave('purchaseOrderRequisitions.requisition.relRequisitionDelivery.relDeliveryItems.batches')
                ->get(),
            ];
            return view('accounting.backend.pages.fixedAssets.CWIPtoAsset.index', $data);
        }catch (\Throwable $th){
            return $this->backWithError($th->getMessage());
        }
    }

    public function create()
    {
        if(request()->get('action') == 'deliveries'){
            $data = [
                'deliveries' => RequisitionDelivery::whereHas('relRequisition.purchaseOrders', function($query){
                    return $query->where('purchase_order_id', request()->get('purchase_order_id'));
                })
                ->where(function($query){
                    return $query->whereHas('relDeliveryItems.product.category', function($query){
                        return $query->where('is_cwip', 1);
                    })
                    ->orWhereHas('relRequisition.projectTask');
                })
                ->doesntHave('relDeliveryItems.batches')
                ->get(),
            ];
            return view('accounting.backend.pages.fixedAssets.CWIPtoAsset.deliveries', $data);
        }elseif(request()->get('action') == 'items'){
            $purchaseOrder = PurchaseOrder::with([
                'relPurchaseOrderItems',
                'relQuotation.exchangeRate.currency',
            ])
            ->find(request()->get('purchase_order_id'));
            $data = [
                'purchase_order_id' => request()->get('purchase_order_id'),
                'purchaseOrder' => $purchaseOrder,
                'requisition_delivery_id' => request()->get('requisition_delivery_id'),
                'users' => \App\User::all(),

                'items' => RequisitionDeliveryItem::with([
                    'relRequisitionDelivery',
                    'product.productUnit',
                    'product.attributes.attributeOption.attribute',

                    'relRequisitionDelivery.relRequisition',
                    'relRequisitionDelivery.relRequisition.purchaseOrders.purchaseOrder.relQuotation.exchangeRate',
                    'relRequisitionDelivery.relRequisition.purchaseOrders.purchaseOrder.relPurchaseOrderItems',
                    'relRequisitionDelivery.relRequisition.purchaseOrders.purchaseOrder.relQuotation.relQuotationItems',
                    'assetCostingEntries',
                ])
                ->where(function($query){
                    return $query->whereHas('product.category', function($query){
                        return $query->where('is_cwip', 1);
                    })
                    ->orWhereHas('relRequisitionDelivery.relRequisition.projectTask');
                })
                ->doesntHave('batches')
                ->where('requisition_delivery_id', request()->get('requisition_delivery_id'))
                ->whereIn('product_id', isset($purchaseOrder->id) ? $purchaseOrder->relPurchaseOrderItems->pluck('product_id')->toArray() : [])
                ->get(),
            ];
            return view('accounting.backend.pages.fixedAssets.CWIPtoAsset.items', $data);
        }elseif(request()->get('action') == 'cost-details'){
            $data = [
                'costs' => AssetCostingEntry::with([
                    'creator'
                ])
                ->where('po_id', request()->get('purchase_order_id'))
                ->where('product_id', request()->get('product_id'))
                ->get(),
            ];
            return view('accounting.backend.pages.fixedAssets.CWIPtoAsset.cost-details', $data);
        }
    }

    public function store(Request $request)
    {
        $request->validate([
            'purchase_order_id' => 'required',
            'products' => 'required',
            'products.*' => 'required',
        ]);

        DB::beginTransaction();
        try{
            $purchaseOrder = PurchaseOrder::find($request->purchase_order_id);

            $ledgerEntries = [];
            foreach($request->products as $key => $item_id){
                $requisitionDeliveryItem = RequisitionDeliveryItem::findOrFail($item_id);
                $purchaseOrderItem = PurchaseOrderItem::where('product_id', $requisitionDeliveryItem->product_id)
                ->whereHas('relPurchaseOrder.purchaseOrderRequisitions', function($query) use($requisitionDeliveryItem){
                    return $query->where('requisition_id', $requisitionDeliveryItem->relRequisitionDelivery->requisition_id);
                })
                ->first();
                $quotationsItem = QuotationsItems::where('product_id', $requisitionDeliveryItem->product_id)
                ->whereHas('relQuotation.relPurchaseOrder', function($query) use($purchaseOrderItem){
                    return $query->where('id', $purchaseOrderItem->po_id);
                })
                ->first();

                $total = ($purchaseOrderItem->unit_price*$requisitionDeliveryItem->delivery_qty);
                $total_price = ($total+($quotationsItem->vat_percentage > 0 ? $total*($quotationsItem->vat_percentage/100) : 0));
                $costs = AssetCostingEntry::where('requisition_delivery_item_id', $requisitionDeliveryItem->id)->sum('cost');

                $batch = FixedAssetBatch::create([
                    'requisition_delivery_item_id' => $requisitionDeliveryItem->id,
                    'batch' => uniqueCodeWithoutPrefix(8, 'pms.fixed_asset_batches', 'batch'),

                    'depreciation_method_id' => $requisitionDeliveryItem->product->depreciation_method_id,
                    'base_rate' => $requisitionDeliveryItem->product->base_rate,
                    'rate_multiplier' => $requisitionDeliveryItem->product->rate_multiplier,
                    'depreciation_rate' => $requisitionDeliveryItem->product->depreciation_rate,
                    'is_yearly' => $requisitionDeliveryItem->product->is_yearly,
                    'years' => $requisitionDeliveryItem->product->years,
                    'is_onetime' => $requisitionDeliveryItem->product->is_onetime,
                    'depreciation_start_date' => $requisitionDeliveryItem->relRequisitionDelivery->delivery_date,
                ]);
                if($batch){
                    for($i=1;$i<=$requisitionDeliveryItem->delivery_qty;$i++){
                        $batchItem = FixedAssetBatchItem::create([
                            'fixed_asset_batch_id' => $batch->id,
                            'asset_code' => $batch->batch.'-'.$i,
                        ]);

                        FixedAssetBatchItemUser::create([
                            'fixed_asset_batch_item_id' => $batchItem->id,
                            'user_id' => $request->user_id[$item_id],
                            'from' => $request->date[$item_id],
                        ]);
                    }
                }

                $accountDefaultSettings = accountDefaultSettings();

                array_push($ledgerEntries, [
                    'cost_centre_id' => 2,
                    'chart_of_account_id' => (isset($requisitionDeliveryItem->product->cwip_asset_account_id) && $requisitionDeliveryItem->product->cwip_asset_account_id > 0 ? $requisitionDeliveryItem->product->cwip_asset_account_id : $accountDefaultSettings['cwip_asset_account_id']),
                    'debit' => $total_price+$costs,
                    'credit' => 0,
                    'narration' => 'Asset Cost Entry :: Asset Inventory Debit',
                ]);

                array_push($ledgerEntries, [
                    'cost_centre_id' => 2,
                    'chart_of_account_id' => (isset($requisitionDeliveryItem->product->inventory_account_id) && $requisitionDeliveryItem->product->inventory_account_id > 0 ? $requisitionDeliveryItem->product->inventory_account_id : $accountDefaultSettings['inventory_account_id']),
                    'debit' => 0,
                    'credit' => $total_price+$costs,
                    'narration' => 'Asset Cost Entry :: CWIP Credit',
                ]);
            }

            if(isset($ledgerEntries[0])){
                $entry = saveLedgerEntries(5, date('Y-m-d H:i:s'), 1, '', 'CWIP to Asset', $ledgerEntries, $purchaseOrder->relQuotation->exchangeRate->id);
                savePOEntry($entry, $request->purchase_order_id, 'cwip-to-asset');
            }

            DB::commit();
            return $this->backWithSuccess("CWIP to Asset has been saved successfully.");
        }catch(\Throwable $th){
            DB::rollback();
            return $this->backWithError($th->getMessage());
        }
    }

    public function show($info)
    {
        $purchaseOrder = PurchaseOrder::findOrFail(explode('&', $info)[0]);
        $product = Product::with([
            'attributes.attributeOption.attribute'
        ])->findOrFail(explode('&', $info)[1]);
        $costs = AssetCostingEntry::with([
            'creator'
        ])
        ->where([
            'purchase_order_id' => $purchaseOrder->id,
            'product_id' => $product->id,
        ])->get();
        return response()->json([
            'title' => 'Asset Costing Details for PO #'.$purchaseOrder->reference_no.', Item #'.$product->name.' '.getProductAttributesFaster($product),
            'body' => view('accounting.backend.pages.fixedAssets.CWIPtoAsset.cost-details', compact('costs'))->render()
        ]);
    }
}
