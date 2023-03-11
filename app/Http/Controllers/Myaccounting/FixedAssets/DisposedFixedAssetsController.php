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

use \App\Models\PmsModels\Accounts\CurrencyType;
use \App\Models\PmsModels\Accounts\Currency;

use App, DB, DataTables;
use Illuminate\Support\Facades\Auth;

class DisposedFixedAssetsController extends Controller
{
    public function headerColumns($value=''){
        return array(
            ['SL', 'SL'],
            ['asset', 'asset'],
            ['currency', 'currency', 'text-center'],
            ['purchase_price', 'purchase_price', 'text-right'],
            ['depreciated', 'depreciated', 'text-right'],
            ['book_value', 'book_value', 'text-right'],
            ['disposal_type', 'disposal_type', 'text-center'],
            ['disposal_date', 'disposal_date', 'text-center'],
            ['disposal_amount', 'disposal_amount', 'text-right'],
            ['gain_or_loss', 'gain_or_loss', 'text-right'],
            ['remarks', 'remarks'],
        );
    }

    public function index()
    {
        try {
            $items = FixedAssetBatchItem::with([
                'batch.requisitionDeliveryItem.product.attributes.attributeOption.attribute',
                'batch.requisitionDeliveryItem.relRequisitionDelivery.relRequisition',
                'users.user','batch.requisitionDeliveryItem.relRequisitionDelivery.relRequisition.purchaseOrders.purchaseOrder.relQuotation.exchangeRate',

                'batch.requisitionDeliveryItem.relRequisitionDelivery.relRequisition.purchaseOrders.purchaseOrder.relPurchaseOrderItems',
                'batch.requisitionDeliveryItem.relRequisitionDelivery.relRequisition.purchaseOrders.purchaseOrder.relQuotation.relQuotationItems',
                'batch.requisitionDeliveryItem.assetCostingEntries',
            ])
            ->where('is_disposed', 1)
            ->when(!datatableOrdering(), function($query){
                return $query->orderby('updated_at', 'desc');
            });

            if (request()->ajax()) {
                return DataTables::of($items)
                ->addIndexColumn()
                ->addColumn('asset', function($item){
                    return '<ul class="mb-0 pl-3">
                        <li><strong>Product: </strong>'.(isset($item->batch->requisitionDeliveryItem->product->name)?$item->batch->requisitionDeliveryItem->product->name:'').' '.getProductAttributesFaster($item->batch->requisitionDeliveryItem->product).'</li>
                        <li><strong>Batch: </strong>'.(isset($item->batch->batch)?$item->batch->batch:'').'</li>
                        <li><strong>Asset Code: </strong>'.$item->asset_code.'</li>
                    </ul>';
                })
                ->addColumn('currency', function($item){
                    return $item->batch->requisitionDeliveryItem->relRequisitionDelivery->relRequisition->purchaseOrders[0]->purchaseOrder->relQuotation->exchangeRate->currency->code;
                })
                ->filterColumn('currency', function ($query, $keyword) {
                    return $query->whereHas('batch.requisitionDeliveryItem.relRequisitionDelivery.relRequisition.purchaseOrders.purchaseOrder.relQuotation.exchangeRate.currency', function ($query) use($keyword) {
                        $query->where('code', 'LIKE', '%'.$keyword.'%');
                    });
                })
                ->addColumn('purchase_price', function($item){
                    return systemMoneyFormat(assetValue($item));
                })
                ->addColumn('depreciated', function($item){
                    return systemMoneyFormat($item->depreciations->sum('amount'));
                })
                ->addColumn('book_value', function($item){
                    return systemMoneyFormat(assetValue($item)-$item->depreciations->sum('amount'));
                })
                ->editColumn('disposal_type', function($item){
                    return ucwords($item->disposal_type);
                })
                ->addColumn('disposal_date', function($item){
                    return $item->disposed_at;
                })
                ->editColumn('disposal_amount', function($item){
                    return systemMoneyFormat($item->disposal_amount);
                })
                ->addColumn('gain_or_loss', function($item){
                    $assetValue = assetValue($item);

                    $depreciated = $item->depreciations->sum('amount');
                    $gain_loss = $assetValue-($depreciated+$item->disposal_amount);
                    return '<span class="'.($item->gain_loss == 'gain' ? 'text-success' : 'text-danger').'">'.(($gain_loss) < 0 ? ($gain_loss)*(-1) : ($gain_loss)).'</span>';
                })
                ->addColumn('remarks', function($item){
                    return $item->disposal_remarks;
                })
                ->rawColumns(['asset', 'gain_or_loss'])
                ->make(true);
            }

            return view('accounting.backend.pages.fixedAssets.disposedFixedAssets.index', [
                'title' => 'Disposed Fixed Assets',
                'headerColumns' => $this->headerColumns()
            ]);
        }catch (\Throwable $th){
            return $this->backWithError($th->getMessage());
        }
    }

    public function create()
    {

    }

    public function store(Request $request)
    {
        
    }

    public function show($id)
    {
        $data = [
            'users' => FixedAssetBatchItemUser::where('fixed_asset_batch_item_id', $id)->get()
        ];
        return view('accounting.backend.pages.fixedAssets.disposedFixedAssets.history', $data);
    }

}
