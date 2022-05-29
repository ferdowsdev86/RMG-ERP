<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Models\Store\Stocks;
use Illuminate\Http\Request;

class AutocompleteController extends Controller
{
    public function getSupplier(Request $request)
    {
        $input = $request->all();
        $data['type'] = 'error';
        try {
            $getSupplier = collect(store_supplier_by_id())->take(5);
            if($input['name'] != ''){
                $search = $input['name'];
                $getSupplier = collect(store_supplier_by_id())
                    ->filter(function($item) use ($search) {
                        return stripos($item['sup_name'],$search) !== false;
                    })->take(5);
            }

            $data['value'] = $getSupplier;
            $data['type'] = 'success';
            return $data;
        } catch (\Exception $e) {
            $data['value'] = $e->getMessage();
            return $data;
        }
    }

    public function getItem(Request $request)
    {
        $input = $request->all();
        // dd($input);
        $data['type'] = 'error';
        try {
            $getItem = collect(store_item_by_id())->take(5);
            if($input['name'] != ''){
                $search = $input['name'];
                $getItem = collect(store_item_by_id())
                    ->filter(function($item) use ($search) {
                        return stripos($item->item_name,$search) !== false;
                    })->take(5);
            }
            
            if(count($getItem) > 0){
                $itemIds = array_keys($getItem->toArray());
                $getStock = Stocks::getItemIdWiseStocksList($itemIds);
                $getItem = collect($getItem)->map(function($q) use ($getStock){
                    $rackId = isset($getStock[$q->id]['rack_id'])?(int)$getStock[$q->id]['rack_id']:'';
                    $p = (object)[];
                    $p->item_id = $q->id;
                    $p->item_name = $q->item_name;
                    $p->rack_id = $rackId;
                    $p->uom_id = $getStock[$q->id]['uom_id']??'';
                    $p->stock_qty = $getStock[$q->id]['total_qty']??0;
                    $p->price = $getStock[$q->id]['price']??0;
                    $p->qty = 0;
                    $p->value = 0;
                    return $p;
                });
            }
            
            $data['value'] = $getItem;
            $data['type'] = 'success';
            return $data;
        } catch (\Exception $e) {
            $data['value'] = $e->getMessage();
            return $data;
        }
    }

    // public function getItemByCode(Request $request)
    // {
    //     $input = $request->all();
    //     // dd($input);
    //     $data['type'] = 'error';
    //     try {
    //         $getItem = collect(store_item_by_id())->take(5);
            
    //         if($input['item_code'] != ''){
    //             $search = $input['item_code'];
    //             $getItem = collect(store_item_by_id())
    //                 ->filter(function($item) use ($search) {
    //                     return stripos($item->item_code,$search) !== false;
    //                 })->take(5);
                    
    //         }
            
    //         if(count($getItem) > 0){
    //             $itemIds = array_keys($getItem->toArray());
    //             $getStock = Stocks::getItemIdWiseStocksList($itemIds);
    //             $getItem = collect($getItem)->map(function($q) use ($getStock){
    //                 $rackId = isset($getStock[$q->id]['rack_id'])?(int)$getStock[$q->id]['rack_id']:'';
    //                 $p = (object)[];
    //                 $p->item_id = $q->id;
    //                 $p->item_code = $q->item_code;
    //                 $p->item_name = $q->item_name;
    //                 $p->rack_id = $rackId;
    //                 $p->uom_id = $getStock[$q->id]['uom_id']??'';
    //                 $p->stock_qty = $getStock[$q->id]['total_qty']??0;
    //                 $p->price = $getStock[$q->id]['price']??0;
    //                 $p->qty = 0;
    //                 $p->value = 0;
    //                 return $p;
    //             });
    //         }
    //         $data['value'] = $getItem;
    //         $data['type'] = 'success';
    //         return $data;
    //     } catch (\Exception $e) {
    //         $data['value'] = $e->getMessage();
    //         return $data;
    //     }
    // }
}
