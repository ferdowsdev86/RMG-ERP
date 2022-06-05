<?php

namespace App\Http\Controllers\Store;

use App\User;
use App\Models\Store\Stocks;
use Illuminate\Http\Request;
use App\Models\Store\Requisition;
use App\Http\Controllers\Controller;
use App\Notifications\Store\RequisitionAlertNotification;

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

    // public function getItem(Request $request)
    // {
    //     $input = $request->all();
    //     // dd($input);
    //     $data['type'] = 'error';
    //     try {
    //         $getItem = collect(store_item_by_id())->take(5);
    //         if($input['name'] != ''){
    //             $search = $input['name'];
    //             $getItem = collect(store_item_by_id())
    //                 ->filter(function($item) use ($search) {
    //                     return stripos($item->item_name,$search) !== false;
    //                 })->take(5);
    //         }
            
    //         if(count($getItem) > 0){
    //             $itemIds = array_keys($getItem->toArray());
    //             $getStock = Stocks::getItemIdWiseStocksList($itemIds);
    //             $getItem = collect($getItem)->map(function($q) use ($getStock){
    //                 $rackId = isset($getStock[$q->id]['rack_id'])?(int)$getStock[$q->id]['rack_id']:'';
    //                 $p = (object)[];
    //                 $p->item_id = $q->id;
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


    public function getItem(Request $request)
    {
        $input = $request->all();
        // dd($input);
        $data['type'] = 'error';
        try {
            $getItem = collect(store_item_by_id())->take(5);
            $getItemAlternative = collect(store_item_alternative_by_id());
            if($input['name'] != ''){
                $search = $input['name'];
                $getItem = DB::table('mbm_store.setup_items as a')
                ->leftJoin('mbm_store.setup_item_alternative as b', 'a.id', '=', 'b.')
                ->get();
            }


            ############
            $search = $request->keyword;
            $data = Db::select("associate_id","as_pic","as_oracle_code",DB::raw('CONCAT_WS(" - ", associate_id, as_name) AS associate_name'))
                ->where(function($q) use($search) {
                    $q->where("associate_id", "LIKE" , "%{$search}%");
                    $q->orWhere("as_name", "LIKE" , "%{$search}%");
                    $q->orWhere("as_oracle_code", "LIKE" , "%{$search}%");
                })
                ->whereIn('as_unit_id', auth()->user()->unit_permissions())
                ->whereIn('as_location', auth()->user()->location_permissions())
                ->whereNotIn('as_id', auth()->user()->management_permissions())
                ->take(20)
                ->get();
        }
            ###############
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

    public function requisitionCheck(Request $request)
    {
        $input = $request->all();
        $req_no = $request->req_no;
        $data['type'] = 'error';
        $text = '';
        try {
            $req_no_length = strlen($req_no);;
            if(!empty($req_no) && $req_no_length == 10){
                $getId = Requisition::getRequisitionId($req_no);
                if($getId != null){
                    $data['value'] = $getId;
                    if($getId->delivery_status == 2)
                    {
                        $getId->update(['delivery_status' => 3]);
                        $mail_notification_data['subject'] = 'Requisition Ready To Deliver - '.$getId->requisition_no;
                        $mail_notification_data['notifiable_type'] = 'requisition_approval';
                        $mail_notification_data['requisition_no'] = $getId->requisition_no;
                        $mail_notification_data['btn_link'] = url('store/requisition');
                        $mail_notification_data['email_body'] = 'This is to inform you that your Requisition <b>"'.$getId->requisition_no.'"</b> is ready to deliver.';
                        $user = User::find($getId->created_by);
                        if($user)
                        {
                            $user->notify((new RequisitionAlertNotification($mail_notification_data))->delay(now()->addSeconds(2)));
                        }
                        $data['type'] = 'warning';

                        $data['message'] = 'Requisition ready to deliver';
                        $text = 'Requisition%20ready%20to%20deliver';
                        
                    }else{
                        $data['type'] = 'success';
                        $text = 'Ready%20to%20dispatch';
                        $data['message'] = 'Requisition Item Ready to dispatch';
                    }
                }else{
                    $text = 'No%20Requisition%20found';
                    $data['message'] = 'No Requisition found';
                    
                }

                $message = file_get_contents('https://translate.google.com/translate_tts?ie=UTF-&&client=gtx&q='.$text.'&tl=en-US');
                $data['voicetext'] = "<audio controls='controls' autoplay><source src='data:audio/mpeg;base64,".base64_encode($message)."'></audio>";
            }
            
            return $data;
        } catch (\Exception $e) {
            $data['value'] = $e->getMessage();
            return $data;
        }
    }

    
    public function storeIssueAuto(Request $request)
    {
        $input = $request->all();
        $items = $input['items'];
        
        $data['type'] = 'error';
        try {
            $value = [];
            $barCode = $input['bar_code'];
            $codeSplit = str_split($barCode, 6);
            $value['item_id'] = (int)$codeSplit[0];
            $weight = substr($codeSplit[1], 0, -1);
            $value['pcs'] = (int)$weight;
            $value['weight'] = (float)($weight / 1000);
            
            $data['value'] = $value;
            $data['type'] = 'success';
            return $data;
        } catch (\Exception $e) {
            $data['value'] = $e->getMessage();
            return $data;
        }
    }
}
