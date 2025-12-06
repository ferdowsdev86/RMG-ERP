<?php

namespace App\Http\Controllers\Myaccounting\FixedAssets;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\FixedAssets\FixedAssetBatch;
use App\Models\FixedAssets\FixedAssetBatchItem;
use App\Models\FixedAssets\FixedAssetBatchItemUser;
use App\User;
use App\Models\Employee;
use App\Models\PmsModels\Category;
use App\Models\PmsModels\Product;

use App,DB;
use Illuminate\Support\Facades\Auth;

class FixedAssetBarcodeController extends Controller
{
    public function index()
    {
        $title = 'Fixed Asset Barcodes';
        $categories = Category::has('products.goodsReceivedItems.relGoodsReceivedItemStockIn.batches.items')
        ->get();
        $items = FixedAssetBatch::with(['product'])->groupBy('product_id')->get();
        try {
            $data = [
                'title' => $title,
                'categories' => $categories,
                'products' => Product::with([
                    'attributes.attributeOption.attribute'
                ])
                ->whereIn('category_id', $categories->pluck('id')->toArray())
                ->has('fixedAssetBatchItems')
                ->get(),
                'items' => $items,
                'batches' => FixedAssetBatch::all()
            ];
            return view('accounting.backend.pages.fixedAssets.printBarcode.index', $data);
        }catch (\Throwable $th){
            return $this->backWithError($th->getMessage());
        }
    }

    public function getBatches($item_id){
        return FixedAssetBatch::where('product_id', $item_id)->get();
    }

    public function create()
    {
        $data = [
            'batches' => FixedAssetBatch::with([
                'goodsReceivedItemsStockIn.relGoodsReceivedItems.relGoodsReceivedNote.relPurchaseOrder.purchaseOrderRequisitions'
            ])
            ->whereHas('items', function($query){
                return $query->where('is_disposed', 0);
            })
            ->whereHas('items', function($query){
                return $query->where('final_asset_id', request()->get('product_id'));
            })
            ->get(),
        ];
        return view('accounting.backend.pages.fixedAssets.printBarcode.batches', $data);
    }

    public function store(Request $request)
    {
    
    }

    public function show($batch_id)
    {
        try {
            $items = FixedAssetBatch::with([
                //'requisitionDeliveryItem.relRequisitionDelivery.relRequisition.purchaseOrders',
                'product',
                'items',
                'unit'
            ])
            ->whereHas('items', function($query) use ($batch_id){
                return $query->where('fixed_asset_batch_id', $batch_id);
            })
            ->when($batch_id > 0, function($query) use($batch_id){
                return $query->where('id', $batch_id);
            })
            ->get();
            $arr = [];
            foreach($items as $item){
                foreach($item->items as $kItem){
                    $assign_to = "";
                    if($item->subject_type == 'App\Models\Employee'){
                        $info = Employee::find($item->subject_id);
                        $assign_to = $info ? $info->as_name.' ['.$info->associate_id.']' : NULL;
                    }
                    $arr[] = (object) [
                        'asset_code' => $kItem->asset_code,
                        'sku' => $item->product->sku,
                        'name' => $item->product->name,
                        'vendor' => $item->vendor,
                        'model' => $item->model_no,
                        'brand' => $item->brand,
                        'purchase_date' => date('d-m-Y', strtotime($item->purchase_date)),
                        'serial_number' => $item->serial_number,
                        'unit' => $item->unit->hr_unit_short_name,
                        'assign_to' => $assign_to,
                        'assign_date' => date('d-m-Y', strtotime($item->assign_date)),
                        'version' => $item->version,
                        'invoice_number' => $item->invoice_number,
                    ];    
                }                
            }
            // dd($arr);
            // return $arr;
            $data['title'] = 'Print Barcodes for Batches #'.$items->pluck('batch')->implode(', ');
            $data = [
                'title' => $data['title'],
                'items' => $arr,
                'batch_id' => $batch_id
            ];
            // return $data;
            if(request()->has('print')){
                return view('accounting.backend.pages.fixedAssets.printBarcode.bcodeprint', $data);
            }
            return view('accounting.backend.pages.fixedAssets.printBarcode.bcode', $data);
            return viewMPDF('accounting.backend.pages.fixedAssets.printBarcode.barcodes', $data, $title, $title);
        }catch (\Throwable $th){
            return $this->backWithError($th->getMessage());
        }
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
