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

use App\Models\PmsModels\Grn\GoodsReceivedItemStockIn;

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
                'purchaseOrders' => PurchaseOrder::where('is_closed', 0)
                ->where(function($query){
                    return $query->whereHas('relPurchaseOrderItems.relProduct.category', function($query){
                        return $query->where('is_cwip', 1);
                    })
                    ->orWhereHas('purchaseOrderRequisitions.requisition.projectTask');
                })
                ->has('relGoodsReceivedItemStockIn.batches')
                ->get(),
            ];
            return view('accounting.backend.pages.fixedAssets.assetHistoryReports.index', $data);
        }catch (\Throwable $th){
            return $this->backWithError($th->getMessage());
        }
    }

    public function create()
    {
        if(request()->get('action') == 'stocks'){
            $data = [
                'stocks' => GoodsReceivedItemStockIn::where('purchase_order_id', request()->get('purchase_order_id'))
                ->where(function($query){
                    return $query->whereHas('relGoodsReceivedItems.relProduct.category', function($query){
                        return $query->where('is_cwip', 1);
                    });
                })
                ->has('batches')
                ->get(),
            ];
            return view('accounting.backend.pages.fixedAssets.assetHistoryReports.stocks', $data);
        }elseif(request()->get('action') == 'items'){

            $items = FixedAssetBatchItem::with([
                'batch.items',
                'batch.goodsReceivedItemsStockIn.relGoodsReceivedItems.relProduct.attributes.attributeOption.attribute',
                'batch.goodsReceivedItemsStockIn.relGoodsReceivedItems.relProduct.productUnit',
                'batch.goodsReceivedItemsStockIn.relGoodsReceivedItems.relProduct.category.category',

                'batch.goodsReceivedItemsStockIn.relPurchaseOrder.relPurchaseOrderItems',
                'batch.goodsReceivedItemsStockIn.relPurchaseOrder.relQuotation.relQuotationItems',
                'batch.goodsReceivedItemsStockIn.assetCostingEntries',

                'depreciations',
                'currentUser.user',
            ])
            ->whereHas('batch', function($query){
                return $query->where('goods_received_items_stock_in_id', request()->get('goods_received_items_stock_in_id'));
            })
            ->whereHas('batch.goodsReceivedItemsStockIn', function($query){
                return $query->where('purchase_order_id', request()->get('purchase_order_id'));
            })->get();

            $itemArray = $items->pluck('id')->toArray();
            $productArray = array_values(array_unique($items->pluck('batch.goodsReceivedItemsStockIn.relGoodsReceivedItems.product_id')->toArray()));
            $products = Product::whereIn('id', $productArray)
            ->whereHas('category', function($query){
                return $query->where('is_fixed_asset', 1)->orWhere('is_cwip', 1);
            })
            // ->where('parent_id', 0)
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
