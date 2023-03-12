<?php

namespace App\Http\Controllers\Myaccounting\FixedAssets;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\FixedAssets\FixedAssetBatch;
use App\Models\FixedAssets\FixedAssetBatchItem;
use App\Models\FixedAssets\FixedAssetBatchItemUser;
use App\User;
use App\Models\PmsModels\Category;
use App\Models\PmsModels\Product;

use App,DB;
use Illuminate\Support\Facades\Auth;

class FixedAssetBarcodeController extends Controller
{
    public function index()
    {
        $title = 'Fixed Asset Barcodes';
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
            return view('accounting.backend.pages.fixedAssets.printBarcode.index', $data);
        }catch (\Throwable $th){
            return $this->backWithError($th->getMessage());
        }
    }

    public function create()
    {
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
        return view('accounting.backend.pages.fixedAssets.printBarcode.batches', $data);
    }

    public function store(Request $request)
    {
    
    }

    public function show($id)
    {
        try {
            $batch = FixedAssetBatch::with([
                'requisitionDeliveryItem.relRequisitionDelivery.relRequisition.purchaseOrders',
                'items'
            ])->findOrFail($id);
            $title = 'Print Barcodes for Batch #'.$batch->batch;
            $data = [
                'title' => $title,
                'batch' => $batch,
            ];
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
