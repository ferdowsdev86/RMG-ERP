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
            ['disposal_date', 'disposal_date', 'text-center'],
            //['currency', 'currency', 'text-center'],
            ['cost', 'cost', 'text-right'],
            ['depreciated', 'depreciated', 'text-right'],
            ['book_value', 'book_value', 'text-right'],
            //['disposal_type', 'disposal_type', 'text-center'],            
            ['disposal_amount', 'disposal_amount', 'text-right'],
            ['gain', 'gain', 'text-right'],
            ['loss', 'loss', 'text-right'],
            //['remarks', 'remarks'],
        );
    }

    public function index()
    {
        try {
            $items = FixedAssetBatchItem::with([
                'batch.items',
                'depreciations',

                'finalAsset.attributes.attributeOption.attribute',
                'batch.goodsReceivedItemsStockIn.relPurchaseOrder.relPurchaseOrderItems',
                'batch.goodsReceivedItemsStockIn.relPurchaseOrder.relQuotation.relQuotationItems',
                'batch.goodsReceivedItemsStockIn.assetCostingEntries',
            ])
            ->where('is_disposed', 1)
            ->groupBy('asset_code')
            ->when(!datatableOrdering(), function($query){
                return $query->orderby('updated_at', 'desc');
            });

            //return $items->get();

            if (request()->ajax()) {
                return DataTables::of($items)
                ->addIndexColumn()
                ->addColumn('asset', function($item){
                    return '<ul class="mb-0 pl-3">
                        <li><strong>Product: </strong>'.(isset($item->finalAsset->name)?$item->finalAsset->name:'').' '.getProductAttributesFaster($item->finalAsset).'</li>
                        <li><strong>Asset Code: </strong>'.$item->asset_code.'</li>
                    </ul>';
                    //<li><strong>Batch: </strong>'.(isset($item->batch->batch)?$item->batch->batch:'').'</li>
                })
                ->addColumn('currency', function($item){
                    return $item->batch->goodsReceivedItemsStockIn->relPurchaseOrder->relQuotation->exchangeRate->currency->code;
                })
                ->filterColumn('currency', function ($query, $keyword) {
                    return $query->whereHas('batch.goodsReceivedItemsStockIn.relPurchaseOrder.relQuotation.exchangeRate.currency', function ($query) use($keyword) {
                        $query->where('code', 'LIKE', '%'.$keyword.'%');
                    });
                })
                ->addColumn('cost', function($item){
                    return systemMoneyFormat(FixedAssetBatchItem::where('asset_code', $item->asset_code)->sum('asset_value'));
                })
                ->addColumn('depreciated', function($item){
                    $depreciated = FixedAssetBatchItemDepreciation::whereHas('batchItem', function($query) use($item){
                        return $query->where('asset_code', $item->asset_code);
                    })
                    ->sum('amount');
                    return systemMoneyFormat($depreciated);
                })
                ->addColumn('book_value', function($item){
                    $cost = FixedAssetBatchItem::where('asset_code', $item->asset_code)->sum('asset_value');
                    $depreciated = FixedAssetBatchItemDepreciation::whereHas('batchItem', function($query) use($item){
                        return $query->where('asset_code', $item->asset_code);
                    })
                    ->sum('amount');
                    return systemMoneyFormat($cost-$depreciated);
                })
                ->editColumn('disposal_type', function($item){
                    return ucwords($item->disposal_type);
                })
                ->addColumn('disposal_date', function($item){
                    return $item->disposed_at;
                })
                ->editColumn('disposal_amount', function($item){
                    return systemMoneyFormat(FixedAssetBatchItem::where('asset_code', $item->asset_code)->sum('disposal_amount'));
                })
                ->addColumn('gain', function($item){
                    $cost = FixedAssetBatchItem::where('asset_code', $item->asset_code)->sum('asset_value');
                    $depreciated = FixedAssetBatchItemDepreciation::whereHas('batchItem', function($query) use($item){
                        return $query->where('asset_code', $item->asset_code);
                    })
                    ->sum('amount');
                    $disposal_amount = FixedAssetBatchItem::where('asset_code', $item->asset_code)->sum('disposal_amount');

                    $total_due = $cost-($depreciated+$disposal_amount);

                    $asset_gain_loss = 'equal';
                    if($total_due > 0){
                        $asset_gain_loss = 'loss';
                    }
                    if($total_due < 0){
                        $asset_gain_loss = 'gain';
                    }

                    return $asset_gain_loss == 'gain' ? systemMoneyFormat(($total_due) < 0 ? ($total_due)*(-1) : ($total_due)) : '';
                })
                ->addColumn('loss', function($item){
                    $cost = FixedAssetBatchItem::where('asset_code', $item->asset_code)->sum('asset_value');
                    $depreciated = FixedAssetBatchItemDepreciation::whereHas('batchItem', function($query) use($item){
                        return $query->where('asset_code', $item->asset_code);
                    })
                    ->sum('amount');
                    $disposal_amount = FixedAssetBatchItem::where('asset_code', $item->asset_code)->sum('disposal_amount');

                    $total_due = $cost-($depreciated+$disposal_amount);

                    $asset_gain_loss = 'equal';
                    if($total_due > 0){
                        $asset_gain_loss = 'loss';
                    }
                    if($total_due < 0){
                        $asset_gain_loss = 'gain';
                    }

                    return $asset_gain_loss == 'loss' ? systemMoneyFormat(($total_due) < 0 ? ($total_due)*(-1) : ($total_due)) : '';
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
