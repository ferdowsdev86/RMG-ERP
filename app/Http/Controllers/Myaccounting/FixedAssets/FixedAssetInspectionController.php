<?php

namespace App\Http\Controllers\Myaccounting\FixedAssets;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\FixedAssets\FixedAssetBatch;
use App\Models\FixedAssets\FixedAssetBatchItem;
use App\Models\FixedAssets\FixedAssetBatchItemUser;
use App\Models\FixedAssets\FixedAssetItemPhysicalStatus;
use App\User;
use App\Models\PmsModels\Category;
use App\Models\PmsModels\Product;

use App, DB, DataTables;
use Illuminate\Support\Facades\Auth;

class FixedAssetInspectionController extends Controller
{
    public function headerColumns($value=''){
        $rows =  array(
            ['SL', 'SL'],
            ['product', 'product','text-center'],
            ['requisition', 'requisition','text-center'],
            ['delivery', 'delivery','text-center'],
            ['batch_id', 'batch_id','text-center'],
            ['asset_code', 'asset_code', 'text-center'],
            ['current_location', 'current_location', 'text-center'], 
            ['current_user', 'current_user', 'text-center'], 
            ['options', 'options', 'text-center'],
        );
        return $rows;
    }

    public function index()
    {
        try {
            $items = FixedAssetBatchItem::with([
                'batch.requisitionDeliveryItem.product.attributes.attributeOption.attribute',
                'batch.requisitionDeliveryItem.relRequisitionDelivery.relRequisition.purchaseOrders.purchaseOrder.relQuotation.exchangeRate.currency',
                'users.user', 'currentUser.user'
            ])
            ->where('is_disposed', 0)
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
                ->addColumn('current_location', function($item){
                    return view('accounting.backend.pages.fixedAssets.physicalInspections.location', [
                        'item' => $item
                    ])->render();
                })
                ->filterColumn('current_location', function ($query, $keyword) {
                    return $query->whereHas('currentUser.fixedAssetLocation', function ($query) use($keyword) {
                        $query->where('name', 'LIKE', '%'.$keyword.'%');
                    });
                })
                ->addColumn('current_user', function($item){
                    return view('accounting.backend.pages.fixedAssets.physicalInspections.user', [
                        'item' => $item
                    ])->render();
                })
                ->filterColumn('current_user', function ($query, $keyword) {
                    return $query->whereHas('currentUser.user', function ($query) use($keyword) {
                        $query->where('name', 'LIKE', '%'.$keyword.'%')
                              ->orWhere('phone', 'LIKE', '%'.$keyword.'%');
                    });
                })
                ->addColumn('options', function($item){
                    return view('accounting.backend.pages.fixedAssets.physicalInspections.options', [
                        'item' => $item
                    ])->render();
                })
                ->rawColumns(['current_location', 'current_user', 'options'])
                ->make(true);
            }

            $data = [
                'title' => 'Fixed Asset inspections',
                'headerColumns' => $this->headerColumns(),
            ];
            return view('accounting.backend.pages.fixedAssets.physicalInspections.index', $data);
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
                ->whereHas('requisitionDeliveryItem', function($query){
                    return $query->where('product_id', request()->get('product_id'));
                })
                ->get(),
            ];
            return view('accounting.backend.pages.fixedAssets.physicalInspections.batches', $data);
        }elseif(request()->get('action') == 'distribution-history'){
            $data = [
                'users' => FixedAssetBatchItemUser::with(['fixedAssetLocation','user'])->where('fixed_asset_batch_item_id', request()->get('fixed_asset_batch_item_id'))->get()
            ];
            return view('accounting.backend.pages.fixedAssets.physicalInspections.history', $data);
        }elseif(request()->get('action') == 'inspection-history'){
            $data = [
                'physicalStatuses' => FixedAssetItemPhysicalStatus::with([
                    'batchItem.batch',
                    'user',
                    'inspector'
                ])
                ->where('fixed_asset_batch_item_id', request()->get('fixed_asset_batch_item_id'))->get()
            ];
            return view('accounting.backend.pages.fixedAssets.physicalInspections.inspection-history', $data);
        }
    }

    public function store(Request $request)
    {
        $request->validate([
            "fixed_asset_batch_item_id" => 'required',
            "user_id" => 'required',
            "date" => 'required',
            "time" => 'required',
            "ratings" => 'required',
        ]);

        if($request->hasFile('file')){
            $request->validate([
                "file" => 'required|image|max:10000',
            ]);
        }

        DB::beginTransaction();
        try{
            $inspection = FixedAssetItemPhysicalStatus::create([
                'fixed_asset_batch_item_id' => $request->fixed_asset_batch_item_id,
                'fixed_asset_location_id' => $request->fixed_asset_location_id,
                'user_id' => $request->user_id,
                'inspector_id' => auth()->user()->id,
                'date' => $request->date,
                'time' => $request->time,
                'remarks' => $request->remarks,
                'ratings' => $request->ratings,
            ]);

            if($inspection){
                if($request->hasFile('file')){
                    $inspection->image = $this->fileUpload($request->file('file'),'upload/fixed-assets/inspections');
                    $inspection->save();
                }
            }

            DB::commit();
            return response()->json([
                'success' => true,
                'message' => "Fixed Items has been inspected Successfully."
            ]);
        }catch (\Throwable $th){
            DB::rollback();
            return response()->json([
                'success' => false,
                'message' => $th->getMessage()
            ]);
        }
    }

    public function show($id)
    {
        $data = [
            'item' => FixedAssetBatchItem::with([
                'batch.requisitionDeliveryItem.product.attributes.attributeOption.attribute',
                'currentUser.user',
                'batch.requisitionDeliveryItem.relRequisitionDelivery.relRequisition'
            ])->findOrFail($id),
        ];
        return view('accounting.backend.pages.fixedAssets.physicalInspections.inspect', $data);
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
