<?php

namespace App\Http\Controllers\Myaccounting\FixedAssets;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\FixedAssets\FixedAssetBatch;
use App\Models\FixedAssets\FixedAssetBatchItem;
use App\Models\FixedAssets\FixedAssetBatchUser;
use App\User;
use App\Models\PmsModels\Category;
use App\Models\PmsModels\Product;

use App,DB;
use Illuminate\Support\Facades\Auth;

class FixedAssetDepreciationsController extends Controller
{
    public function index()
    {
        $title = 'Fixed Asset Depreciations';
        try {
            $data = [
                'title' => $title,
                'categories' => Category::where('is_fixed_asset', 1)
                ->has('products.requisitionDeliveryItem.batches.items')
                ->get(),
            ];
            return view('accounting.backend.pages.fixedAssets.fixedAssetDepreciations.index', $data);
        }catch (\Throwable $th){
            return $this->backWithError($th->getMessage());
        }
    }

    public function create()
    {
        if(request()->get('action') == 'batches'){
            $data = [
                'batches' => FixedAssetBatch::has('items')
                ->whereHas('requisitionDeliveryItem', function($query){
                    return $query->where('product_id', request()->get('product_id'));
                })
                ->get(),
            ];
            return view('accounting.backend.pages.fixedAssets.fixedAssetDepreciations.batches', $data);
        }elseif(request()->get('action') == 'items'){
            $data = [
                'items' => FixedAssetBatchItem::where('fixed_asset_batch_id', request()->get('fixed_asset_batch_id'))->get(),
            ];
            return view('accounting.backend.pages.fixedAssets.fixedAssetDepreciations.items', $data);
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
