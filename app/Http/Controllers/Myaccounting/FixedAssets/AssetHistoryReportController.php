<?php

namespace App\Http\Controllers\Myaccounting\FixedAssets;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\PmsModels\Purchase\PurchaseOrder;
use App\Models\PmsModels\RequisitionDelivery;
use App\Models\FixedAssets\FixedAssetBatch;
use App\Models\FixedAssets\FixedAssetBatchItem;
use App\Models\FixedAssets\FixedAssetBatchItemDepreciation;
use App\Models\FixedAssets\FixedAssetBatchItemUser;
use App\User;
use App\Models\PmsModels\Category;
use App\Models\PmsModels\Product;

use App,DB;
use Illuminate\Support\Facades\Auth;

class AssetHistoryReportController extends Controller
{
    public function index()
    {
        $title = 'Asset History Report';
        try {
            $data = [
                'title' => $title,
                'purchaseOrders' => PurchaseOrder::whereHas('purchaseOrderRequisitions.requisition.relRequisitionDelivery.relDeliveryItems.product.category', function($query){
                    return $query->where('is_fixed_asset', 1)->orWhere('is_cwip', 1);
                })
                ->get(),
            ];
            return view('accounting.backend.pages.fixedAssets.assetHistoryReports.index', $data);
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
                ->get(),
            ];
            return view('accounting.backend.pages.fixedAssets.assetHistoryReports.deliveries', $data);
        }elseif(request()->get('action') == 'items'){

            $items = FixedAssetBatchItem::with([
                'batch.items',
                'batch.requisitionDeliveryItem.product.attributes.attributeOption.attribute',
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
            ->whereHas('batch.requisitionDeliveryItem.relRequisitionDelivery.relRequisition.purchaseOrders', function($query){
                return $query->where('purchase_order_id', request()->get('purchase_order_id'));
            })->get();

            $itemArray = $items->pluck('id')->toArray();
            $productArray = array_values(array_unique($items->pluck('batch.requisitionDeliveryItem.product_id')->toArray()));
            $products = Product::whereIn('id', $productArray)
            ->whereHas('category', function($query){
                return $query->where('is_fixed_asset', 1)->orWhere('is_cwip', 1);
            })
            ->where('parent_id', 0)
            ->get();

            $data = [
                'items' => $items,
                'itemArray' => $itemArray,
                'productArray' => $productArray,
                'products' => $products,
            ];
            return view('accounting.backend.pages.fixedAssets.assetHistoryReports.items', $data);
        }
    }

    public function store(Request $request)
    {

    }

    public function show($id)
    {
        $data = [
            'users' => FixedAssetBatchItemUser::where('fixed_asset_batch_item_id', $id)->get()
        ];
        return view('accounting.backend.pages.fixedAssets.assetHistoryReports.history', $data);
    }

}
