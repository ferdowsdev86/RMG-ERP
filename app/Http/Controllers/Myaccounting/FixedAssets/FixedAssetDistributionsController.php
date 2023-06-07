<?php

namespace App\Http\Controllers\Myaccounting\FixedAssets;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\FixedAssets\FixedAssetLocation;
use App\Models\FixedAssets\FixedAssetBatch;
use App\Models\FixedAssets\FixedAssetBatchItem;
use App\Models\FixedAssets\FixedAssetBatchItemUser;
use App\User;
use App\Models\PmsModels\Category;
use App\Models\PmsModels\Product;

use App,DB;
use Illuminate\Support\Facades\Auth;

class FixedAssetDistributionsController extends Controller
{
    public function index()
    {
        $title = 'Fixed Asset Distributions';
        $categories = Category::has('products.fixedAssetBatchItems')
        ->get();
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
            ];
            return view('accounting.backend.pages.fixedAssets.fixedAssetDistributions.index', $data);
        }catch (\Throwable $th){
            return $this->backWithError($th->getMessage());
        }
    }

    public function create()
    {
        if(request()->get('action') == 'batches'){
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
            return view('accounting.backend.pages.fixedAssets.fixedAssetDistributions.batches', $data);
        }elseif(request()->get('action') == 'items'){

            $items = FixedAssetBatchItem::with([
                'batch.goodsReceivedItemsStockIn.relGoodsReceivedItems.relProduct.attributes.attributeOption.attribute',
                'users', 'currentUser',
                'finalAsset.attributes.attributeOption.attribute'
            ])
            ->when(request()->get('product_id') > 0, function($query){
                return $query->where('final_asset_id', request()->get('product_id'));
            })
            ->when(request()->get('fixed_asset_batch_id') > 0, function($query){
                return $query->where('fixed_asset_batch_id', request()->get('fixed_asset_batch_id'));
            })
            ->when(!empty(request()->get('asset_code')), function($query){
                return $query->where('asset_code', request()->get('asset_code'));
            })
            ->groupBy('asset_code')
            ->where('is_disposed', 0)
            ->get();

            $data = [
                'users' => User::all(),
                'items' => $items,
                'fixedAssetLocations' => FixedAssetLocation::all(),
                'product_id' => request()->get('product_id'),
                'asset_code' => request()->get('asset_code')
            ];
            return view('accounting.backend.pages.fixedAssets.fixedAssetDistributions.items', $data);
        }
    }

    public function store(Request $request)
    {
        DB::beginTransaction();
        try{
            $items = FixedAssetBatchItem::with([
                'batch.goodsReceivedItemsStockIn.relGoodsReceivedItems.relProduct.attributes.attributeOption.attribute',
                'users', 'currentUser',
                'finalAsset.attributes.attributeOption.attribute'
            ])
            ->when($request->product_id > 0, function($query) use($request){
                return $query->where('final_asset_id', $request->product_id);
            })
            ->when(!empty($request->asset_code), function($query) use($request){
                return $query->where('asset_code', $request->asset_code);
            })
            ->where('is_disposed', 0)
            ->get();


            if(isset($items[0])){
                foreach($items as $key => $item){
                    if($request->fixed_asset_location_id[$item->asset_code] > 0){
                        $currentUser = FixedAssetBatchItemUser::where([
                            'fixed_asset_batch_item_id' => $item->id,
                            'is_taken' => 0
                        ])->orderBy('from', 'desc')->first();

                        $new = true;
                        if(isset($currentUser->id)){
                            if($currentUser->fixed_asset_location_id == $request->fixed_asset_location_id[$item->asset_code] && $currentUser->user_id == $request->user_id[$item->asset_code]){
                                $new = false;
                                $currentUser->giving_remarks = $request->remarks[$item->asset_code];
                                $currentUser->save();
                            }
                        }

                        if($new){
                            if(isset($currentUser->id)){
                                $currentUser->to = date('Y-m-d', strtotime(date('Y-m-d', strtotime($request->from[$item->asset_code])).' -1 days'));
                                $currentUser->is_taken = 1;
                                $currentUser->taken_remarks = $request->remarks[$item->asset_code];
                                $currentUser->save();
                            }

                            FixedAssetBatchItemUser::create([
                                'fixed_asset_batch_item_id' => $item->id,
                                'fixed_asset_location_id' => $request->fixed_asset_location_id[$item->asset_code],
                                'user_id' => $request->user_id[$item->asset_code],
                                'from' => $request->from[$item->asset_code],
                                'giving_remarks' => $request->remarks[$item->asset_code],
                            ]);

                            if($request->user_id[$item->asset_code] > 0){
                                $messages = '<span class="notification-links" data-title="Fixed Asset Distribution">A New Fixed Asset with Asset code #'.$item->asset_code.' has been given to you.</span>';
                                CreateOrUpdateNotification('', $request->user_id[$item->asset_code], $messages, 'unread', '', '');
                            }
                        }
                    }
                }
            }

            DB::commit();
            return $this->backWithSuccess("Fixed Items has been Distributed Successfully.");
        }catch (\Throwable $th){
            DB::rollback();
            return $this->backWithError($th->getMessage());
        }
    }

    public function show($id)
    {
        $data = [
            'users' => FixedAssetBatchItemUser::with([
                'user', 'fixedAssetLocation'
            ])
            ->where('fixed_asset_batch_item_id', $id)->get()
        ];
        return view('accounting.backend.pages.fixedAssets.fixedAssetDistributions.history', $data);
    }

}
