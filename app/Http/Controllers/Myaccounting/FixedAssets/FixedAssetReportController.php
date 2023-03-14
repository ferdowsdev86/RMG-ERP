<?php

namespace App\Http\Controllers\Myaccounting\FixedAssets;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\FixedAssets\FixedAssetBatch;
use App\Models\FixedAssets\FixedAssetBatchItem;
use App\Models\FixedAssets\FixedAssetBatchItemUser;
use App\Models\FixedAssets\FixedAssetItemMovement;
use App\Models\FixedAssets\FixedAssetItemPhysicalStatus;
use App\User;
use App\Models\PmsModels\Category;
use App\Models\PmsModels\Product;
use App\Models\PmsModels\Accounts\Company;
use App\Models\PmsModels\Accounts\CostCentre;
use App\Models\Hr\Unit;
use App\Models\Hr\Department;
use App,DB, DataTables;
use Illuminate\Support\Facades\Auth;

class FixedAssetReportController extends Controller
{
    /**
     * Set global data table headers.
     *
     * @return headerColumns
     */
     public function asssetRegisterHeaderColumns($value='')
     {
        $rows =  array(
            ['SL', 'SL'],
            ['asset_name', 'asset_name','text-left'],
            ['sub_category', 'sub_category','text-left'],
            ['category', 'category', 'text-left'],
            ['date_of_purchase', 'date_of_purchase', 'text-center'],
            ['quantity', 'quantity', 'text-center'],
            ['depreciation_rate', 'depreciation_rate', 'text-center'],
            ['depreciation_for_the_year', 'depreciation_for_the_year', 'text-right'],
            ['accumulated_depreciation', 'accumulated_depreciation', 'text-right'],
            ['written_down_value', 'written_down_value', 'text-right'],
            ['identification_mark', 'identification_mark', 'text-center'],
            ['location', 'location', 'text-center'],
            ['status', 'status', 'text-center'],
        );
        return $rows;
    }

    /**
     * Fixed assets report based on category.
     * subcategory, product, users and date
     * @return \Illuminate\Http\Response
     */
    public function assetRegister()
    {
        $title = 'Fixed Asset Register';
        try {
            $items = FixedAssetBatchItem::with([
                'batch.requisitionDeliveryItem.product.attributes.attributeOption.attribute',
                'batch.requisitionDeliveryItem.product.productUnit',
                'batch.requisitionDeliveryItem.product.category.category',
                'batch.requisitionDeliveryItem.relRequisitionDelivery.relRequisition',
                'batch.items',
                'currentUser.fixedAssetLocation',
                'depreciations',

                'batch.requisitionDeliveryItem.relRequisitionDelivery.relRequisition.purchaseOrders.purchaseOrder.relPurchaseOrderItems',
                'batch.requisitionDeliveryItem.relRequisitionDelivery.relRequisition.purchaseOrders.purchaseOrder.relQuotation.relQuotationItems',
                'batch.requisitionDeliveryItem.assetCostingEntries',
            ])
            ->when(!datatableOrdering(), function($query){
                return $query->orderby('id', 'desc');
            });

            if (request()->ajax()) {
                return Datatables::of($items)
                ->addIndexColumn()
                ->addColumn('asset_name', function($item){
                    return isset($item->batch->requisitionDeliveryItem->product->name)?$item->batch->requisitionDeliveryItem->product->name .' '. getProductAttributesFaster($item->batch->requisitionDeliveryItem->product):'';
                })
                ->filterColumn('asset_name', function ($query, $keyword) {
                    return $query->whereHas('batch.requisitionDeliveryItem.product', function ($query) use($keyword) {
                        $query->where('name', 'LIKE', '%'.$keyword.'%');
                    });
                })
                ->addColumn('sub_category', function($item){
                    return isset($item->batch->requisitionDeliveryItem->product->category->name) ? $item->batch->requisitionDeliveryItem->product->category->name : '';
                })
                ->filterColumn('sub_category', function ($query, $keyword) {
                    return $query->whereHas('batch.requisitionDeliveryItem.product.category', function ($query) use($keyword) {
                        $query->where('name', 'LIKE', '%'.$keyword.'%');
                    });
                })
                ->addColumn('category', function($item){
                    return isset($item->batch->requisitionDeliveryItem->product->category->category->name) ? $item->batch->requisitionDeliveryItem->product->category->category->name : '';
                })
                ->filterColumn('category', function ($query, $keyword) {
                    return $query->whereHas('batch.requisitionDeliveryItem.product.category.category', function ($query) use($keyword) {
                        $query->where('name', 'LIKE', '%'.$keyword.'%');
                    });
                })
                ->addColumn('location', function($item){
                    return $item->currentUser ? $item->currentUser->fixedAssetLocation->name : 'Not Distributed';
                })
                ->filterColumn('location', function ($query, $keyword) {
                    return $query->whereHas('currentUser.fixedAssetLocation', function ($query) use($keyword) {
                        $query->where('name', 'LIKE', '%'.$keyword.'%');
                    });
                })
                ->addColumn('date_of_purchase', function($item){
                    return date('Y-m-d', strtotime($item->batch->requisitionDeliveryItem->relRequisitionDelivery->created_at));
                })
                ->filterColumn('date_of_purchase', function ($query, $keyword) {
                    return $query->whereHas('batch.requisitionDeliveryItem.relRequisitionDelivery', function ($query) use($keyword) {
                        $query->where('created_at', 'LIKE', '%'.$keyword.'%');
                    });
                })
                ->addColumn('quantity', function($item){
                    return '1 '.(isset($item->batch->requisitionDeliveryItem->product->productUnit->unit_name) ? $item->batch->requisitionDeliveryItem->product->productUnit->unit_name : '');
                })
                ->addColumn('depreciation_rate', function($item){
                    return $item->batch->depreciation_rate.'%';
                })
                ->filterColumn('depreciation_rate', function ($query, $keyword) {
                    return $query->whereHas('batch', function ($query) use($keyword) {
                        $query->where('depreciation_rate', 'LIKE', '%'.$keyword.'%');
                    });
                })
                ->addColumn('depreciation_for_the_year', function($item){
                    return systemMoneyFormat($item->depreciations->where(DB::raw('substr(`date`, 1, 10)'), date('Y'))->sum('amount'));
                })
                ->addColumn('accumulated_depreciation', function($item){
                    return systemMoneyFormat($item->depreciations->sum('amount'));
                })
                ->addColumn('written_down_value', function($item){
                    return systemMoneyFormat(assetValue($item));
                })
                ->addColumn('identification_mark', function($item){
                    return $item->asset_code;
                })
                ->filterColumn('identification_mark', function ($query, $keyword) {
                    return $query->where('asset_code', 'LIKE', '%'.$keyword.'%');
                })
                ->addColumn('status', function($item){
                    return $item->is_disposed == 0 ? 'Active' : ucwords($item->disposal_type);
                })
                ->rawColumns([])
                ->make(true);
            }

            $data = [
                'title' => $title,
                'headerColumns' => $this->asssetRegisterHeaderColumns()
            ];
            return view('accounting.backend.pages.fixedAssets.fixedAssetReports.assetRegister', $data);
        }catch (\Throwable $th){
            return $this->backWithError($th->getMessage());
        }
    }

    /**
     * Set global data table headers.
     *
     * @return headerColumns
     */
     public function headerColumns($value='')
     {
        $rows =  array(
            ['SL', 'SL'],
            ['product', 'product','text-center'],
            ['requisition', 'requisition','text-left'],
            ['delivery', 'delivery', 'text-left'],
            ['batch_id', 'batch_id', 'text-left'],
            ['asset_code', 'asset_code', 'text-left'],
            ['location', 'location', 'text-left'],
            ['user', 'user', 'text-left'],
            ['using_from', 'using_from', 'text-left'],
            ['remarks', 'remarks', 'text-left'],
            ['actions', 'actions', 'text-center'],
        );
        return $rows;
    }

    /**
     * Fixed assets report based on category.
     * subcategory, product, users and date
     * @return \Illuminate\Http\Response
     */
    public function assetReport()
    {

        $title = 'Report - Fixed Asset';
        try {
            $items = FixedAssetBatchItem::with([
                'batch.requisitionDeliveryItem.product.attributes.attributeOption.attribute',
                'batch.requisitionDeliveryItem.relRequisitionDelivery.relRequisition',
                'users',
                'currentUser.fixedAssetLocation',
                'currentUser.user',
            ])
            ->when(!datatableOrdering(), function($query){
                return $query->orderby('id', 'desc');
            });

            if (request()->ajax()) {
                return Datatables::of($items)
                ->addIndexColumn()
                ->addColumn('product', function($item){
                    return isset($item->batch->requisitionDeliveryItem->product->name)?$item->batch->requisitionDeliveryItem->product->name .' '. getProductAttributesFaster($item->batch->requisitionDeliveryItem->product):'';
                })
                ->filterColumn('product', function ($query, $keyword) {
                    return $query->whereHas('batch.requisitionDeliveryItem.product', function ($query) use($keyword) {
                        $query->where('name', 'LIKE', '%'.$keyword.'%');
                    });
                })
                ->addColumn('requisition', function($item){
                    return isset($item->batch->requisitionDeliveryItem->relRequisitionDelivery->relRequisition->reference_no)?$item->batch->requisitionDeliveryItem->relRequisitionDelivery->relRequisition->reference_no:'';
                })
                ->filterColumn('requisition', function ($query, $keyword) {
                    return $query->whereHas('batch.requisitionDeliveryItem.relRequisitionDelivery.relRequisition', function ($query) use($keyword) {
                        $query->where('reference_no', 'LIKE', '%'.$keyword.'%');
                    });
                })
                ->addColumn('delivery', function($item){
                    return isset($item->batch->requisitionDeliveryItem->relRequisitionDelivery->reference_no)?$item->batch->requisitionDeliveryItem->relRequisitionDelivery->reference_no:'';
                })
                ->filterColumn('delivery', function ($query, $keyword) {
                    return $query->whereHas('batch.requisitionDeliveryItem.relRequisitionDelivery', function ($query) use($keyword) {
                        $query->where('reference_no', 'LIKE', '%'.$keyword.'%');
                    });
                })
                ->addColumn('batch_id', function($item){
                    return isset($item->batch->batch)?$item->batch->batch:'';
                })
                ->filterColumn('batch_id', function ($query, $keyword) {
                    return $query->whereHas('batch', function ($query) use($keyword) {
                        $query->where('batch', 'LIKE', '%'.$keyword.'%');
                    });
                })
                ->addColumn('location', function($item){
                    return $item->currentUser ? $item->currentUser->fixedAssetLocation->name : 'Not Distributed';
                })
                ->filterColumn('location', function ($query, $keyword) {
                    return $query->whereHas('currentUser.fixedAssetLocation', function ($query) use($keyword) {
                        $query->where('name', 'LIKE', '%'.$keyword.'%');
                    });
                })
                ->addColumn('user', function($item){
                    return $item->currentUser ? ($item->currentUser->user ? $item->currentUser->user->name : '') : 'Not Distributed';
                })
                ->filterColumn('user', function ($query, $keyword) {
                    return $query->whereHas('currentUser.user', function ($query) use($keyword) {
                        $query->where('name', 'LIKE', '%'.$keyword.'%');
                    });
                })
                ->addColumn('using_from', function($item){
                    return $item->currentUser ? $item->currentUser->from .' - '.(strtotime($item->currentUser->to) > 0 ? $item->currentUser->to : 'Now') : 'Not Distributed' ;
                })
                ->filterColumn('using_from', function ($query, $keyword) {
                    return $query->whereHas('currentUser', function ($query) use($keyword) {
                        $query->where('from', 'LIKE', '%'.$keyword.'%')->orWhere('to', 'LIKE', '%'.$keyword.'%');
                    });
                })
                ->addColumn('remarks', function($item){
                    return $item->currentUser ? $item->currentUser->giving_remarks : '';
                })
                ->filterColumn('remarks', function ($query, $keyword) {
                    return $query->whereHas('users', function ($query) use($keyword) {
                      $query->where('giving_remarks', 'LIKE', '%'.$keyword.'%');
                    });
                })
                ->addColumn('actions', function($item){
                    $actions='';
                    if($item->users->count() > 0){
                        $actions.='<a class="btn btn-xs btn-success" onclick="loadHistory('.$item->id .', '. $item->asset_code .')"><i class="las la-file-alt"></i>&nbsp;History</a>';
                    }

                    return $actions;
                })
                ->rawColumns(['using_from','actions'])
                ->make(true);
            }

            $data = [
                'title' => $title,
                'headerColumns'=>$this->headerColumns()
            ];
            return view('accounting.backend.pages.fixedAssets.fixedAssetReports.fxReport', $data);
        }catch (\Throwable $th){
            return $this->backWithError($th->getMessage());
        }
    }

    /**
     * Get subcategory based on category.
     *
     * @return \Illuminate\Http\Response
     */

    public function getSubCategories($id)
    {
        $response = '';
        $subCategory=Category::when($id > 0, function($query) use($id){
            return $query->where('parent_id',$id);
        })
        // ->where(function($query){
        //     return $query->where('is_fixed_asset', 1)->orWhere('is_cwip', 1);
        // })
        ->has('products.requisitionDeliveryItem.batches.items')
        ->get();

        $response .= "<option value='0'>-All Category-</option>";
        if (isset($subCategory) && count((array)$subCategory)>0) {
            foreach ($subCategory as $data) {
                $response.= '<option value="'.$data->id.'" '.(request()->get('selected') == $data->id ? 'selected' : '').'>'.$data->name.'('.$data->code.')'.'</option>';
            }
        }
        return $response;
    }

    /**
     * Get product based on category.
     *
     * @return \Illuminate\Http\Response
     */

    public function getProducts($id)
    {
        $response = '';
        $products = Product::with([
            'attributes.attributeOption.attribute'
        ])
        ->when($id>0, function($query) use($id){
            return $query->where('category_id',$id);
        })->has('requisitionDeliveryItem.batches.items')->get();

        $response .= "<option value='0'>-All Product-</option>";
        if ($products->count() > 0) {
            foreach ($products as $product) {
                $response.= '<option value="'.$product->id.'" '.(request()->get('selected') == $product->id ? 'selected' : '').'>'.$product->name.' '.getProductAttributesFaster($product).'</option>';
            }
        }
        return $response;
    }

    /**
     * Get batches based on product id.
     *
     * @return \Illuminate\Http\Response
     */

    public function getBatches($id)
    {
        $data = [
            'batches' => FixedAssetBatch::has('items')
            ->whereHas('requisitionDeliveryItem', function($query) use($id){
                return $query->where('product_id', $id);
            })->get(),
            'selected' => request()->has('selected')?request()->get('selected'):'',
        ];
        return view('accounting.backend.pages.fixedAssets.fixedAssetReports.batches', $data);
    }

    /**
     * Cost center wise report.
     *
     * @return \Illuminate\Http\Response
    */

    public function CCRheaderColumns()
    {
        $rows =  array(
            ['SL', 'SL'],
            ['product', 'product','text-center'],
            ['requisition', 'requisition','text-left'],
            ['delivery', 'delivery', 'text-left'],
            ['batch_id', 'batch_id', 'text-left'],
            ['asset_code', 'asset_code', 'text-left'],
            ['cost_centre', 'cost_centre', 'text-left'],
            ['location', 'location', 'text-left'],
            ['user', 'user', 'text-left'],
            ['using_from', 'using_from', 'text-left'],
            ['remarks', 'remarks', 'text-left'],
            ['actions', 'actions', 'text-center'],
        );
        return $rows;
    }

    public function costCenterWiseReport()
    {
        $title = 'Report - Cost Centre Wise';
        try {
            $items = FixedAssetBatchItem::with([
                'batch.requisitionDeliveryItem.product.attributes.attributeOption.attribute',
                'batch.requisitionDeliveryItem.relRequisitionDelivery.relRequisition',
                'users',
                'currentUser.user.costCentre'
            ])
            ->when(!datatableOrdering(), function($query){
                return $query->orderby('id', 'desc');
            });

            if (request()->ajax()) {
                return Datatables::of($items)
                ->addIndexColumn()
                ->addColumn('product', function($item){
                    return isset($item->batch->requisitionDeliveryItem->product->name)?$item->batch->requisitionDeliveryItem->product->name .' '. getProductAttributesFaster($item->batch->requisitionDeliveryItem->product):'';
                })
                ->filterColumn('product', function ($query, $keyword) {
                    return $query->whereHas('batch.requisitionDeliveryItem.product', function ($query) use($keyword) {
                        $query->where('name', 'LIKE', '%'.$keyword.'%');
                    });
                })
                ->addColumn('requisition', function($item){
                    return isset($item->batch->requisitionDeliveryItem->relRequisitionDelivery->relRequisition->reference_no)?$item->batch->requisitionDeliveryItem->relRequisitionDelivery->relRequisition->reference_no:'';
                })
                ->filterColumn('requisition', function ($query, $keyword) {
                    return $query->whereHas('batch.requisitionDeliveryItem.relRequisitionDelivery.relRequisition', function ($query) use($keyword) {
                        $query->where('reference_no', 'LIKE', '%'.$keyword.'%');
                    });
                })
                ->addColumn('delivery', function($item){
                    return isset($item->batch->requisitionDeliveryItem->relRequisitionDelivery->reference_no)?$item->batch->requisitionDeliveryItem->relRequisitionDelivery->reference_no:'';
                })
                ->filterColumn('delivery', function ($query, $keyword) {
                    return $query->whereHas('batch.requisitionDeliveryItem.relRequisitionDelivery', function ($query) use($keyword) {
                        $query->where('reference_no', 'LIKE', '%'.$keyword.'%');
                    });
                })
                ->addColumn('batch_id', function($item){
                    return isset($item->batch->batch)?$item->batch->batch:'';
                })
                ->filterColumn('batch_id', function ($query, $keyword) {
                    return $query->whereHas('batch', function ($query) use($keyword) {
                        $query->where('batch', 'LIKE', '%'.$keyword.'%');
                    });
                })
                ->addColumn('cost_centre', function($item){
                    return $item->currentUser && $item->currentUser->user && $item->currentUser->user->costCentre ? $item->currentUser->user->costCentre->name : 'Not Distributed';
                })
                ->filterColumn('cost_centre', function ($query, $keyword) {
                    return $query->whereHas('currentUser.user.costCentre', function ($query) use($keyword) {
                        $query->where('name', 'LIKE', '%'.$keyword.'%');
                    });
                })
                ->addColumn('location', function($item){
                    return $item->currentUser ? $item->currentUser->fixedAssetLocation->name : 'Not Distributed';
                })
                ->filterColumn('location', function ($query, $keyword) {
                    return $query->whereHas('currentUser.fixedAssetLocation', function ($query) use($keyword) {
                        $query->where('name', 'LIKE', '%'.$keyword.'%');
                    });
                })
                ->addColumn('user', function($item){
                    return $item->currentUser ? ($item->currentUser->user ? $item->currentUser->user->name : '') : 'Not Distributed';
                })
                ->filterColumn('user', function ($query, $keyword) {
                    return $query->whereHas('currentUser.user', function ($query) use($keyword) {
                        $query->where('name', 'LIKE', '%'.$keyword.'%');
                    });
                })
                ->addColumn('using_from', function($item){
                    return $item->currentUser ? $item->currentUser->from .' - '.(strtotime($item->currentUser->to) > 0 ? $item->currentUser->to : 'Now') : 'Not Distributed' ;
                })
                ->filterColumn('using_from', function ($query, $keyword) {
                    return $query->whereHas('currentUser', function ($query) use($keyword) {
                        $query->where('from', 'LIKE', '%'.$keyword.'%')->orWhere('to', 'LIKE', '%'.$keyword.'%');
                    });
                })
                ->addColumn('remarks', function($item){
                    return $item->currentUser ? $item->currentUser->giving_remarks : '';
                })
                ->filterColumn('remarks', function ($query, $keyword) {
                    return $query->whereHas('users', function ($query) use($keyword) {
                      $query->where('giving_remarks', 'LIKE', '%'.$keyword.'%');
                    });
                })
                ->addColumn('actions', function($item){
                    $actions='';
                    if($item->users->count() > 0){
                        $actions.='<a class="btn btn-xs btn-success" onclick="loadHistory('.$item->id .', '. $item->asset_code .')"><i class="las la-file-alt"></i>&nbsp;History</a>';
                    }

                    return $actions;
                })
                ->rawColumns(['using_from','actions'])
                ->make(true);
            }

            $data = [
                'title' => $title,
                'headerColumns'=>$this->CCRheaderColumns()
            ];
            return view('accounting.backend.pages.fixedAssets.fixedAssetReports.costCenterReport', $data);
        }catch (\Throwable $th){
            return $this->backWithError($th->getMessage());
        }
    }


    /**
     * Set global data table headers.
     *
     * @return headerColumns
     */
     public function PHeaderColumns($value='')
     {
        $rows =  array(
            ['SL', 'SL'],
            ['product', 'product','text-left'],
            ['requisition', 'requisition','text-left'],
            ['delivery', 'delivery', 'text-left'],
            ['batch_id', 'batch_id', 'text-center'],
            ['asset_code', 'asset_code', 'text-center'],
            ['location', 'location', 'text-left'],
            ['user', 'user', 'text-left'],
            ['inspector', 'inspector', 'text-left'],
            ['date', 'date', 'text-left'],
            ['time', 'time', 'text-center'],
            ['remarks', 'remarks', 'text-center'],
            ['ratings', 'ratings', 'text-center'],
            ['image', 'image', 'text-center'],
        );
        return $rows;
    }

    /**
     * Fixed asset physical status report.
     *
     * @return \Illuminate\Http\Response
    */

    public function physicalStatusReport()
    {
        $title = 'Fixed Asset Physical Status Report';
        try {
            $inspections = FixedAssetItemPhysicalStatus::with([
                'batchItem.batch.requisitionDeliveryItem.product.attributes.attributeOption.attribute',
                'batchItem.batch.requisitionDeliveryItem.relRequisitionDelivery.relRequisition',
                'user',
                'inspector'
            ])
            ->when(!datatableOrdering(), function($query){
                return $query->orderby('id', 'desc');
            });

            if (request()->ajax()) {
                return Datatables::of($inspections)
                ->addIndexColumn()
                ->addColumn('product', function($inspection){
                    return isset($inspection->batchItem->batch->requisitionDeliveryItem->product->name)?$inspection->batchItem->batch->requisitionDeliveryItem->product->name .' '. getProductAttributesFaster($inspection->batchItem->batch->requisitionDeliveryItem->product):'';
                })
                ->filterColumn('product', function ($query, $keyword) {
                    return $query->whereHas('batchItem.batch.requisitionDeliveryItem.product', function ($query) use($keyword) {
                        $query->where('name', 'LIKE', '%'.$keyword.'%');
                    });
                })
                ->addColumn('requisition', function($inspection){
                    return isset($inspection->batchItem->batch->requisitionDeliveryItem->relRequisitionDelivery->relRequisition->reference_no)?$inspection->batchItem->batch->requisitionDeliveryItem->relRequisitionDelivery->relRequisition->reference_no:'';
                })
                ->filterColumn('requisition', function ($query, $keyword) {
                    return $query->whereHas('batchItem.batch.requisitionDeliveryItem.relRequisitionDelivery.relRequisition', function ($query) use($keyword) {
                        $query->where('reference_no', 'LIKE', '%'.$keyword.'%');
                    });
                })
                ->addColumn('delivery', function($inspection){
                    return isset($inspection->batchItem->batch->requisitionDeliveryItem->relRequisitionDelivery->reference_no)?$inspection->batchItem->batch->requisitionDeliveryItem->relRequisitionDelivery->reference_no:'';
                })
                ->filterColumn('delivery', function ($query, $keyword) {
                    return $query->whereHas('batchItem.batch.requisitionDeliveryItem.relRequisitionDelivery', function ($query) use($keyword) {
                        $query->where('reference_no', 'LIKE', '%'.$keyword.'%');
                    });
                })
                ->addColumn('batch_id', function($inspection){
                    return isset($inspection->batchItem->batch->batch)?$inspection->batchItem->batch->batch:'';
                })
                ->filterColumn('batch_id', function ($query, $keyword) {
                    return $query->whereHas('batchItem.batch', function ($query) use($keyword) {
                        $query->where('batch', 'LIKE', '%'.$keyword.'%');
                    });
                })
                ->addColumn('asset_code', function($inspection){
                    return isset($inspection->batchItem->asset_code)?$inspection->batchItem->asset_code:'';
                })
                ->filterColumn('asset_code', function ($query, $keyword) {
                    return $query->whereHas('batchItem', function ($query) use($keyword) {
                        $query->where('asset_code', 'LIKE', '%'.$keyword.'%');
                    });
                })
                ->addColumn('location', function($inspection){
                    return $inspection->fixedAssetLocation ? $inspection->fixedAssetLocation->name : 'Not Distributed';
                })
                ->filterColumn('location', function ($query, $keyword) {
                    return $query->whereHas('fixedAssetLocation', function ($query) use($keyword) {
                        $query->where('name', 'LIKE', '%'.$keyword.'%');
                    });
                })
                ->addColumn('user', function($inspection){
                    return $inspection->user ? $inspection->user->name : 'Not Distributed';
                })
                ->filterColumn('user', function ($query, $keyword) {
                    return $query->whereHas('user', function ($query) use($keyword) {
                        $query->where('name', 'LIKE', '%'.$keyword.'%');
                    });
                })

                ->addColumn('user', function($inspection){
                    return $inspection->user ? $inspection->user->name : '';
                })
                ->filterColumn('user', function ($query, $keyword) {
                    return $query->whereHas('user', function ($query) use($keyword) {
                        $query->where('name', 'LIKE', '%'.$keyword.'%');
                    });
                })
                ->addColumn('inspector', function($inspection){
                    return $inspection->inspector ? $inspection->inspector->name : '';
                })
                ->filterColumn('inspector', function ($query, $keyword) {
                    return $query->whereHas('inspector', function ($query) use($keyword) {
                        $query->where('name', 'LIKE', '%'.$keyword.'%');
                    });
                })
                ->editColumn('time', function($inspection){
                    return date('g:i a', strtotime($inspection->time));
                })
                ->editColumn('image', function($inspection){
                    return !empty($inspection->image) && file_exists($inspection->image) ? '<a class="btn btn-xs btn-primary" href="'.url($inspection->image).'" target="_blank"><i class="la la-image"></i></a>' : '';
                })
                ->rawColumns(['image'])
                ->make(true);
            }

            $data = [
                'title' => $title,
                'headerColumns' => $this->PHeaderColumns(),
            ];
            return view('accounting.backend.pages.fixedAssets.fixedAssetReports.physicalStatusReport', $data);
        }catch (\Throwable $th){
            return $this->backWithError($th->getMessage());
        }
    }

    /**
     * Posted Fixed asset movement status report.
     *
     * @return \Illuminate\Http\Response
    */

    public function PFAMHeaderColumns($value='')
     {
        $rows =  array(
            ['SL', 'SL'],
            ['product', 'product','text-left'],
            ['requisition', 'requisition','text-left'],
            ['delivery', 'delivery', 'text-left'],
            ['batch_id', 'batch_id', 'text-center'],
            ['asset_code', 'asset_code', 'text-center'],
            ['requested_by', 'requested_by', 'text-center'],
            ['location', 'location', 'text-center'],
            ['move_to', 'move_to', 'text-center'],
            ['actions', 'actions', 'text-center'],
        );
        return $rows;
    }

    public function postedFAMovementStatusReport()
    {
        $title = 'Posted Fixed Asset Movement Status Report';

        try {
            $movements = FixedAssetItemMovement::with([
                'batchItemUser.batchItem.batch.requisitionDeliveryItem.product.attributes.attributeOption.attribute',
                'batchItemUser.batchItem.batch.requisitionDeliveryItem.relRequisitionDelivery.relRequisition',
                'batchItemUser.user',
                'user'
            ])
            ->when(!datatableOrdering(), function($query){
                return $query->orderby('id', 'desc');
            });

            if (request()->ajax()) {
                return Datatables::of($movements)
                ->addIndexColumn()
                ->addColumn('product', function($movement){
                    return isset($movement->batchItemUser->batchItem->batch->requisitionDeliveryItem->product->name)?$movement->batchItemUser->batchItem->batch->requisitionDeliveryItem->product->name .' '. getProductAttributesFaster($movement->batchItemUser->batchItem->batch->requisitionDeliveryItem->product):'';
                })
                ->filterColumn('product', function ($query, $keyword) {
                    return $query->whereHas('batchItemUser.batchItem.batch.requisitionDeliveryItem.product', function ($query) use($keyword) {
                        $query->where('name', 'LIKE', '%'.$keyword.'%');
                    });
                })
                ->addColumn('requisition', function($movement){
                    return isset($movement->batchItemUser->batchItem->batch->requisitionDeliveryItem->relRequisitionDelivery->relRequisition->reference_no)?$movement->batchItemUser->batchItem->batch->requisitionDeliveryItem->relRequisitionDelivery->relRequisition->reference_no:'';
                })
                ->filterColumn('requisition', function ($query, $keyword) {
                    return $query->whereHas('batchItemUser.batchItem.batch.requisitionDeliveryItem.relRequisitionDelivery.relRequisition', function ($query) use($keyword) {
                        $query->where('reference_no', 'LIKE', '%'.$keyword.'%');
                    });
                })
                ->addColumn('delivery', function($movement){
                    return isset($movement->batchItemUser->batchItem->batch->requisitionDeliveryItem->relRequisitionDelivery->reference_no)?$movement->batchItemUser->batchItem->batch->requisitionDeliveryItem->relRequisitionDelivery->reference_no:'';
                })
                ->filterColumn('delivery', function ($query, $keyword) {
                    return $query->whereHas('batchItemUser.batchItem.batch.requisitionDeliveryItem.relRequisitionDelivery', function ($query) use($keyword) {
                        $query->where('reference_no', 'LIKE', '%'.$keyword.'%');
                    });
                })
                ->addColumn('batch_id', function($movement){
                    return isset($movement->batchItemUser->batchItem->batch->batch)?$movement->batchItemUser->batchItem->batch->batch:'';
                })
                ->filterColumn('batch_id', function ($query, $keyword) {
                    return $query->whereHas('batchItemUser.batchItem.batch', function ($query) use($keyword) {
                        $query->where('batch', 'LIKE', '%'.$keyword.'%');
                    });
                })
                ->addColumn('asset_code', function($movement){
                    return isset($movement->batchItemUser->batchItem->asset_code)?$movement->batchItemUser->batchItem->asset_code:'';
                })
                ->filterColumn('asset_code', function ($query, $keyword) {
                    return $query->whereHas('batchItemUser.batchItem', function ($query) use($keyword) {
                        $query->where('asset_code', 'LIKE', '%'.$keyword.'%');
                    });
                })
                ->addColumn('requested_by', function($movement){
                    return optional($movement->batchItemUser)->user
                        ? optional(optional($movement->batchItemUser)->user)->name.' ('.optional(optional($movement->batchItemUser)->user)->phone.')'
                        : '';
                    /*return $movement->batchItemUser->user->name.' ('.$movement->batchItemUser->user->phone.')';*/
                })
                ->filterColumn('requested_by', function ($query, $keyword) {
                    return $query->whereHas('batchItemUser.user', function ($query) use($keyword) {
                       $query->where('name', 'LIKE', '%'.$keyword.'%');
                   });
                })
                ->addColumn('location', function($movement){
                    return $movement->fixedAssetLocation->name.' ('.$movement->fixedAssetLocation->phone.')';
                })
                ->filterColumn('location', function ($query, $keyword) {
                    return $query->whereHas('fixedAssetLocation', function ($query) use($keyword) {
                       $query->where('name', 'LIKE', '%'.$keyword.'%');
                   });
                })
                ->addColumn('move_to', function($movement){
                    return $movement->user ? $movement->user->name.' ('.$movement->user->phone.')' : '';
                })
                ->filterColumn('move_to', function ($query, $keyword) {
                    return $query->whereHas('user', function ($query) use($keyword) {
                       $query->where('name', 'LIKE', '%'.$keyword.'%');
                   });
                })
                ->addColumn('actions', function($movement){
                    return '<a class="mb-1 btn btn-xs btn-dark">Movement '. ucwords($movement->status).'</a>';
                })
                ->rawColumns(['requested_by', 'move_to', 'actions'])
                ->make(true);
            }

            $data = [
                'title' => $title,
                'headerColumns'=>$this->PFAMHeaderColumns(),
            ];
            return view('accounting.backend.pages.fixedAssets.fixedAssetReports.postedFAMovementStatusReport', $data);
        }catch (\Throwable $th){
            return $this->backWithError($th->getMessage());
        }

    }

}
