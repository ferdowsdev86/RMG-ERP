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

use App, DB, DataTables;
use Illuminate\Support\Facades\Auth;

class DepreciationBookController extends Controller
{
    public function headerColumns($value=''){
        $rows =  array(
            ['SL', 'SL'],
            ['product', 'product','text-center'],
            ['requisition', 'requisition','text-center'],
            ['delivery', 'delivery','text-center'],
            ['batch_id', 'batch_id','text-center'],
            ['asset_code', 'asset_code', 'text-center'],
            ['depreciation_rate', 'depreciation_rate', 'text-right'], 
            ['currency', 'currency', 'text-center'], 
            ['amount', 'amount', 'text-right'], 
        );
        return $rows;
    }

    public function index()
    {
        $from = (request()->has('year') && request()->get('year') > 0 ? date('Y-m-01', strtotime(request()->get('year').'-'.request()->get('month'))) : '');
        $to = (request()->has('year') && request()->get('year') > 0 ? date('Y-m-t', strtotime(request()->get('year').'-'. request()->get('month'))) : '');
        try {

            $items = FixedAssetBatchItem::with([
                'batch.requisitionDeliveryItem.product.attributes.attributeOption.attribute',
                'batch.requisitionDeliveryItem.relRequisitionDelivery.relRequisition.purchaseOrders.purchaseOrder.relQuotation.exchangeRate.currency',
                'depreciations'
            ])
            ->when(strtotime($from) > 0 && strtotime($to) > 0, function($query) use($from, $to){
                return $query->whereHas('depreciations', function($query) use($from, $to){
                    return $query->where('from', $from)->where('to', $to);
                });
            })
            ->when(!datatableOrdering(), function($query){
                return $query->orderby('id', 'desc');
            });

            if (request()->ajax()) {
                return DataTables::of($items)
                ->addIndexColumn()
                ->addColumn('product', function($item){
                    return isset($item->batch->requisitionDeliveryItem->product->name)?$item->batch->requisitionDeliveryItem->product->name .' '.getProductAttributesFaster($item->batch->requisitionDeliveryItem->product):'';
                })
                ->filterColumn('product', function ($query, $keyword) {
                    return $query->whereHas('batchItemUser.batchItem.batch.requisitionDeliveryItem.product', function ($query) use($keyword) {
                        $query->where('name', 'LIKE', '%'.$keyword.'%');
                    });
                })
                ->addColumn('requisition', function($item){
                    return isset($item->batch->requisitionDeliveryItem->relRequisitionDelivery->relRequisition->reference_no)?$item->batch->requisitionDeliveryItem->relRequisitionDelivery->relRequisition->reference_no:'';
                })
                ->filterColumn('requisition', function ($query, $keyword) {
                    return $query->whereHas('batchItemUser.batchItem.batch.requisitionDeliveryItem.relRequisitionDelivery.relRequisition', function ($query) use($keyword) {
                        $query->where('reference_no', 'LIKE', '%'.$keyword.'%');
                    });
                })
                ->addColumn('delivery', function($item){
                    return isset($item->batch->requisitionDeliveryItem->relRequisitionDelivery->reference_no)?$item->batch->requisitionDeliveryItem->relRequisitionDelivery->reference_no:'';
                })
                ->filterColumn('delivery', function ($query, $keyword) {
                    return $query->whereHas('batchItemUser.batchItem.batch.requisitionDeliveryItem.relRequisitionDelivery', function ($query) use($keyword) {
                        $query->where('reference_no', 'LIKE', '%'.$keyword.'%');
                    });
                })
                ->addColumn('batch_id', function($item){
                    return isset($item->batch->batch)?$item->batch->batch:'';
                })
                ->filterColumn('batch_id', function ($query, $keyword) {
                    return $query->whereHas('batchItemUser.batchItem.batch', function ($query) use($keyword) {
                        $query->where('batch', 'LIKE', '%'.$keyword.'%');
                    });
                })
                ->addColumn('asset_code', function($item){
                    return isset($item->asset_code)?$item->asset_code:'';
                })
                ->filterColumn('asset_code', function ($query, $keyword) {
                    return $query->whereHas('batchItemUser.batchItem', function ($query) use($keyword) {
                        $query->where('asset_code', 'LIKE', '%'.$keyword.'%');
                    });
                })
                ->addColumn('depreciation_rate', function($item){
                    return $item->batch->depreciation_rate.'%';
                })
                ->filterColumn('depreciation_rate', function ($query, $keyword) {
                    return $query->whereHas('batch', function ($query) use($keyword) {
                        $query->where('depreciation_rate', 'LIKE', '%'.$keyword.'%');
                    });
                })
                ->addColumn('currency', function($item){
                    return $item->batch->requisitionDeliveryItem->relRequisitionDelivery->relRequisition->purchaseOrders[0]->purchaseOrder->relQuotation->exchangeRate->currency->code;
                })
                ->filterColumn('currency', function ($query, $keyword) {
                    return $query->whereHas('batch.requisitionDeliveryItem.relRequisitionDelivery.relRequisition.purchaseOrders.purchaseOrder.relQuotation.exchangeRate.currency', function ($query) use($keyword) {
                        $query->where('code', 'LIKE', '%'.$keyword.'%');
                    });
                })
                ->addColumn('amount', function($item) use($from, $to){
                    return systemMoneyFormat($item->depreciations->when(strtotime($from) > 0 && strtotime($to) > 0, function($query) use($from, $to){
                        return $query->where('from', $from)->where('to', $to);
                    })->sum('amount'));
                })
                ->rawColumns([])
                ->make(true);
            }

            return view('accounting.backend.pages.fixedAssets.depreciationBook.index', [
                'title' => 'Depreciation book',
                'from' => $from,
                'to' => $to,
                'headerColumns' => $this->headerColumns(),
                'years' => array_map(function($item){
                    return date('Y', strtotime($item));
                }, FixedAssetBatchItemDepreciation::groupBy(DB::raw('substr(`from`, 1, 4)'))->pluck('from')->toArray()),
            ]);
        }catch (\Throwable $th){
            return $this->backWithError($th->getMessage());
        }
    }

    public function create()
    {
        if(request()->get('action') == 'batches'){
            $data = [
                'batches' => FixedAssetBatch::has('items')
                ->when(request()->get('product_id') > 0, function($query){
                    return $query->whereHas('requisitionDeliveryItem', function($query){
                        return $query->where('product_id', request()->get('product_id'));
                    });
                })
                ->get(),
            ];
            return view('accounting.backend.pages.fixedAssets.depreciationBook.batches', $data);
        }elseif(request()->get('action') == 'items'){
            $from = 0;
            $to = 0;
            if(request()->get('year') > 0 && request()->get('month') > 0){
                $from = date('Y-m-01', strtotime(request()->get('year').'-'.request()->get('month')));
                $to = date('Y-m-t', strtotime(request()->get('year').'-'.request()->get('month')));
            }

            $items = FixedAssetBatchItem::with(['batch','batch.requisitionDeliveryItem','batch.requisitionDeliveryItem.product','batch.requisitionDeliveryItem.relRequisitionDelivery.relRequisition.purchaseOrders.purchaseOrder.relQuotation.exchangeRate.currency'])
            ->when(strtotime($from) > 0 && strtotime($to) > 0, function($query) use($from, $to){
                return $query->whereHas('depreciations', function($query) use($from, $to){
                    return $query->where('from', $from)->where('to', $to);
                });
            })
            ->when(request()->get('product_id') > 0, function($query){
                return $query->whereHas('batch.requisitionDeliveryItem', function($query){
                    return $query->where('product_id', request()->get('product_id'));
                });
            })
            ->when(request()->get('fixed_asset_batch_id') > 0, function($query){
                return $query->where('fixed_asset_batch_id', request()->get('fixed_asset_batch_id'));
            })
            ->when(!empty(request()->get('asset_code')), function($query){
                return $query->where('asset_code', 'LIKE', '%'.request()->get('asset_code').'%');
            })
            ->get();

            foreach ($items as $key=>$item){
              $item['depreciated'] = \App\Models\FixedAssets\FixedAssetBatchItemDepreciation::where('fixed_asset_batch_item_id', $item->id)
                    ->when(strtotime($from) > 0 && strtotime($to) > 0, function($query) use($from, $to){
                        return $query->where('from', $from)->where('to', $to);
                    })
                    ->sum('amount');
            }
            
            $data = [
                'from' => $from,
                'to' => $to,
                'items' => $items,
            ];
            return view('accounting.backend.pages.fixedAssets.depreciationBook.items', $data);
        }
    }

    public function store(Request $request)
    {
        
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
