<?php

namespace App\Http\Controllers\StoreInventory;

use App\Http\Controllers\Controller;
use App\Packages\QueryExtra\QueryExtra;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SupportController extends Controller
{
    public function getOrder(Request $request)
    {
        // dd($request->all());
        try {
            $getInv = DB::table('mbm_store_inventory.st_inventory as inv')
                ->select(
                    'inv.order_id',
                    'inv.bom_id',
                    'o.order_code',
                    'o.order_qty',
                    'i.item_name',
                    'inv.item_id',

                    DB::raw("CONCAT_WS('-', inv.order_id, IFNULL(inv.bom_id, 0), inv.item_id) as group_key"),

                    DB::raw("SUM(CASE WHEN inv.roll_stage = 1 OR inv.roll_stage = 99 THEN inv.remaining_qty ELSE 0 END) as inv_qty"),
                    DB::raw("SUM(CASE WHEN inv.roll_stage = 2 THEN inv.remaining_qty ELSE 0 END) as stock_qty"),
                    DB::raw("SUM(CASE WHEN inv.roll_stage = 3 THEN inv.remaining_qty ELSE 0 END) as leftover_qty"),

                    DB::raw("SUM(inv.qty) as receive_qty"),
                    DB::raw("SUM(inv.issued_qty) as issued_qty"),
                    DB::raw("SUM(inv.booking_qty) as booking_qty")
                )
                ->leftJoin('mr_order_entry as o', 'inv.order_id', '=', 'o.order_id')
                ->leftJoin('mr_cat_item as i', 'inv.item_id', '=', 'i.id')
                ->whereIn('inv.order_id', $request->order_ids)
                ->where('inv.remaining_qty', '>', 0)
                ->groupBy(
                    'inv.order_id',
                    'inv.bom_id',
                    'inv.item_id',
                    'o.order_code',
                    'o.order_qty',
                    'i.item_name'
                )
                ->orderBy('inv.item_id')
                ->get();


            $getStock = DB::table('mbm_store_inventory.st_stocks')
                ->select(
                    'order_id',
                    'bom_id',
                    'item_id',

                    DB::raw("CONCAT_WS('-', order_id, IFNULL(bom_id, 0), item_id) as group_key"),

                    DB::raw("SUM(qty) as st_inv_qty"),
                    DB::raw("SUM(stock) as st_stock_qty"),
                    DB::raw("SUM(issued_qty) as st_issued_qty"),
                    DB::raw("SUM(receive_qty) as st_receive_qty"),
                    DB::raw("SUM(leftover_qty) as st_leftover_qty"),
                    DB::raw("SUM(booking_qty) as st_booking_qty")
                )
                ->whereIn('order_id', $request->order_ids)
                ->groupBy('order_id', 'bom_id', 'item_id')
                ->get()
                ->keyBy('group_key');

            $getInv = $getInv
                ->groupBy('order_id')
                ->map(function ($rows) use ($getStock) {

                    $orderInfo = $rows->first();

                    return (object) [
                        'order_id'   => $orderInfo->order_id,
                        'order_code' => $orderInfo->order_code,
                        'order_qty'  => $orderInfo->order_qty,

                        'items' => $rows->map(function ($item) use ($getStock) {

                            $stock = $getStock->get($item->group_key);
                            if($item->booking_qty == 0) {
                                $item->booking_qty = null;
                            }
                            return collect($item)
                                ->merge($stock ? collect($stock)->except('group_key') : [])
                                ->all();
                        })
                    ];
                });
            // dd($getInv);
            return response()->json([
                'type' => 'success',
                'values' => $getInv
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'type' => 'error',
                'message' => $e->getMessage()
            ]);
        }

    }

    public function syncItem(Request $request)
    {
        // dd($request->all());
        $data['type'] = 'error';
        DB::beginTransaction();
        try {
            // check item and bom
            $getBom = DB::table('mr_order_bom_costing_booking')
                ->select('id', 'mr_cat_item_id', 'order_id')
                ->where('order_id', $request->order_id)
                ->where('mr_cat_item_id', $request->item_id)
                ->get();
            if(empty($getBom) || count($getBom) == 0) {
                $data['message'] = 'Order Costing item not found!';
                return $data;
            }
            $getItemCat = DB::table('mr_cat_item')
                ->where('id', $request->item_id)
                ->pluck('mcat_id')
                ->first();
            $getBomIds = collect($getBom)->pluck('id')->unique()->values()->toArray();
            if((int)$request->bom_id > 0) {
                if(!in_array($request->bom_id, $getBomIds)) {
                    $data['message'] = 'Order Costing item BOM ID not found!';
                    return $data;
                }
            }else {
                $request->bom_id = $getBomIds[0];
            }
            // dd($request->bom_id);
            $stockInsert = [];
            $stockUpdate = [];

            // update bom id st_inventory and fabric_color_roll
            if($getItemCat == 1) {
                // fabric
                DB::table('mbm_store_inventory.fabric_color_rolls')
                    ->where('order_id', $request->order_id)
                    ->where('item_id', $request->item_id)
                    ->where(function ($q) {
                        $q->whereNull('assign_bom_id')
                          ->orWhere('assign_bom_id', 0);
                                })
                    ->update(['assign_bom_id'=>$request->bom_id]);
            }
            // st inventory
            DB::table('mbm_store_inventory.st_inventory')
                ->where('order_id', $request->order_id)
                ->where('item_id', $request->item_id)
                ->where(function ($q) {
                    $q->whereNull('bom_id')
                      ->orWhere('bom_id', 0);
                })
                ->update(['bom_id'=>$request->bom_id]);
            
            // check item category
            
            if($getItemCat == 1) {
                // fabric
                $itemCategory = 1;
                $getInv = DB::table('mbm_store_inventory.st_inventory as inv')
                    ->where('inv.order_id', $request->order_id)
                    ->where('inv.item_id', $request->item_id)
                    ->selectRaw("
                        COALESCE(inv.inp_from_unit_id, inv.unit_id) AS unit_id, inv.order_id, inv.item_id, inv.clr_id, inv.bom_id, inv.art_id, inv.uom_id, gid.consumption, inv.bin_id,

                        SUM(CASE WHEN inv.roll_stage = 1 THEN inv.remaining_qty ELSE 0 END) as inv_qty,
                        SUM(CASE WHEN inv.roll_stage = 2 THEN inv.remaining_qty ELSE 0 END) as stock_qty,
                        SUM(CASE WHEN inv.roll_stage = 3 THEN inv.remaining_qty ELSE 0 END) as leftover_qty,

                        SUM(inv.qty) as receive_qty,
                        SUM(inv.issued_qty) as issued_qty,
                        SUM(inv.booking_qty) as booking_qty,

                        CONCAT_WS(
                            '-',
                            COALESCE(inv.inp_from_unit_id, inv.unit_id),
                            inv.order_id,
                            inv.item_id,
                            IFNULL(inv.clr_id, 0),
                            IFNULL(inv.bom_id, 0),
                            IFNULL(inv.art_id, 0)
                        ) as group_key
                    ")
                    ->leftJoin('mbm_store_inventory.gate_in_details as gid', 'inv.gate_in_details_id', 'gid.id')
                    ->groupBy(
                        DB::raw("COALESCE(inv.inp_from_unit_id, inv.unit_id)"),'inv.order_id','inv.item_id','inv.clr_id','inv.bom_id','inv.art_id'
                    )

                    ->get();
                    
                if(count($getInv) > 0) {
                    // get order qty and clr qty
                    $orderQty = DB::table('mr_order_entry')
                        ->where('order_id', $request->order_id)
                        ->pluck('order_qty')
                        ->first()??0;

                    $clrQty = DB::table('mr_purchase_order')
                        ->select('mr_order_entry_order_id', DB::raw("SUM(po_qty) as total_qty"), 'clr_id')
                        ->where('mr_order_entry_order_id', $request->order_id)
                        ->groupBy('clr_id')
                        ->pluck('total_qty', 'clr_id');

                    // get stock and update
                    $stQuery = DB::table('mbm_store_inventory.st_stocks')
                        ->where('order_id', $request->order_id)
                        ->select(
                            'id', 'qty', 'receive_qty', 'garment_qty', 'order_qty',
                            DB::raw("CONCAT_WS(
                                '-',
                                unit_id,
                                order_id,
                                item_id,
                                IFNULL(clr_id, 0),
                                IFNULL(bom_id, 0),
                                IFNULL(art_id, 0)
                            ) as group_key")
                        )
                        ->get()
                        ->keyBy('group_key');
                    // update if exists stock found 
                    DB::table('mbm_store_inventory.st_stocks')
                        ->where('order_id', $request->order_id)
                        ->where('item_id', $request->item_id)
                        ->update([
                            'receive_qty' => 0,
                            'issued_qty' => 0,
                            'qty' => 0,
                            'stock' => 0,
                            'booking_qty' => 0,
                            'leftover_qty' => 0,
                        ]);
                    
                    $userId = auth()->user()->id;

                    foreach ($getInv as $inv) {

                        // Normalize object → array
                        $inv = (array) $inv;

                        $groupKey = $inv['group_key'];

                        $st = [
                            'order_id'       => $inv['order_id'],
                            'item_id'        => $inv['item_id'],
                            'clr_id'         => $inv['clr_id'],
                            'art_id'         => $inv['art_id'] ?? null,
                            'garment_qty'    => $orderQty,
                            'order_qty'      => $clrQty[$inv['clr_id']] ?? $orderQty,
                            'bom_id'         => $inv['bom_id'],
                            'pi_consumption' => $inv['consumption'],
                            'uom_id'         => $inv['uom_id'],
                            'bin_id'         => $inv['bin_id'],
                            'unit_id'        => $inv['unit_id'],
                            'item_type'      => 1,
                            'created_by'     => $userId,

                            // quantities (safe defaults)
                            'qty'            => $inv['inv_qty'] ?? 0,
                            'leftover_qty'   => $inv['leftover_qty'] ?? 0,
                            'receive_qty'    => $inv['receive_qty'] ?? 0,
                            'issued_qty'     => $inv['issued_qty'] ?? 0,
                            'stock'          => $inv['stock_qty'] ?? 0,
                            'booking_qty'    => $inv['booking_qty'] ?? 0,
                        ];

                        // Existing stock row
                        if (!empty($stQuery[$groupKey])) {

                            $stockUpdate[] = [
                                'keyval' => $stQuery[$groupKey]->id,
                                'data'   => [
                                    'garment_qty'  => $st['garment_qty'],
                                    'order_qty'    => $st['order_qty'],
                                    'qty'          => $st['qty'],
                                    'receive_qty'  => $st['receive_qty'],
                                    'leftover_qty' => $st['leftover_qty'],
                                    'issued_qty'   => $st['issued_qty'],
                                    'stock'        => $st['stock'],
                                    'booking_qty'  => $st['booking_qty'],
                                    'bom_id'       => $st['bom_id'],
                                    'bin_id'       => $st['bin_id'],
                                    'updated_by'   => $userId,
                                    'updated_at'   => now(),
                                ]
                            ];

                        } else {
                            $stockInsert[] = $st;
                        }
                    }

                }
            } else {
                // accessories
                $itemCategory = 2;
                
                $getInv = DB::table('mbm_store_inventory.st_inventory as inv')
                    ->where('inv.order_id', $request->order_id)
                    ->where('inv.item_id', $request->item_id)
                    ->selectRaw("
                        inv.unit_id, inv.order_id, inv.item_id, inv.clr_id, inv.bom_id, inv.art_id, inv.uom_id, gid.consumption, inv.bin_id, inv.po_id, inv.cnt_id,inv.size_id, inv.tape_id, inv.size_name, inv.size_length, inv.shade_id, inv.tex_id, inv.thread_brand, 

                        SUM(CASE WHEN inv.roll_stage = 1 THEN inv.remaining_qty ELSE 0 END) as inv_qty,
                        SUM(CASE WHEN inv.roll_stage = 2 THEN inv.remaining_qty ELSE 0 END) as stock_qty,
                        SUM(CASE WHEN inv.roll_stage = 3 THEN inv.remaining_qty ELSE 0 END) as leftover_qty,

                        SUM(inv.qty) as receive_qty,
                        SUM(inv.issued_qty) as issued_qty,
                        SUM(inv.booking_qty) as booking_qty,

                        CONCAT_WS(
                            '-',
                            inv.unit_id,
                            inv.order_id,
                            inv.item_id,
                            IFNULL(inv.po_id, 0),
                            IFNULL(inv.cnt_id, 0),
                            IFNULL(inv.clr_id, 0),
                            IFNULL(inv.size_id, 0),
                            IFNULL(inv.tape_id, 0),
                            IFNULL(inv.size_name, 0),
                            IFNULL(inv.size_length, 0),
                            IFNULL(inv.shade_id, 0),
                            IFNULL(inv.tex_id, 0),
                            IFNULL(inv.thread_brand, 0),
                            IFNULL(inv.bom_id, 0),
                            IFNULL(inv.art_id, 0)
                        ) as group_key
                    ")
                    ->leftJoin('mbm_store_inventory.gate_in_details as gid', 'inv.gate_in_details_id', 'gid.id')
                    ->groupBy(
                        'inv.unit_id',
                        'inv.order_id',
                        'inv.item_id',
                        'inv.po_id',
                        'inv.cnt_id',
                        'inv.clr_id',
                        'inv.size_id',
                        'inv.tape_id',
                        'inv.size_name',
                        'inv.size_length',
                        'inv.shade_id',
                        'inv.tex_id',
                        'inv.thread_brand',
                        'inv.bom_id',
                        'inv.art_id'
                    )

                    ->get();
                if(count($getInv) > 0) {
                    // get order qty and clr qty
                    $orderQty = DB::table('mr_order_entry')
                        ->where('order_id', $request->order_id)
                        ->pluck('order_qty')
                        ->first()??0;

                    $clrQty = DB::table('mr_purchase_order')
                        ->select('mr_order_entry_order_id', DB::raw("SUM(po_qty) as total_qty"), 'clr_id')
                        ->where('mr_order_entry_order_id', $request->order_id)
                        ->groupBy('clr_id')
                        ->pluck('total_qty', 'clr_id');

                    // get stock and update
                    $stQuery = DB::table('mbm_store_inventory.st_stocks')
                        ->where('order_id', $request->order_id)
                        ->select(
                            'id', 'qty', 'receive_qty', 'garment_qty', 'order_qty',
                            DB::raw("CONCAT_WS(
                                '-',
                                unit_id,
                                order_id,
                                item_id,
                                IFNULL(po_id, 0),
                                IFNULL(cnt_id, 0),
                                IFNULL(clr_id, 0),
                                IFNULL(size_id, 0),
                                IFNULL(tape_id, 0),
                                IFNULL(size_name, 0),
                                IFNULL(size_length, 0),
                                IFNULL(shade_id, 0),
                                IFNULL(tex_id, 0),
                                IFNULL(thread_brand, 0),
                                IFNULL(bom_id, 0),
                                IFNULL(art_id, 0)
                            ) as group_key")
                        )
                        ->get()
                        ->keyBy('group_key');
                    // update if exists stock found 
                    DB::table('mbm_store_inventory.st_stocks')
                        ->where('order_id', $request->order_id)
                        ->where('item_id', $request->item_id)
                        ->update([
                            'receive_qty' => 0,
                            'issued_qty' => 0,
                            'qty' => 0,
                            'stock' => 0,
                            'booking_qty' => 0,
                            'leftover_qty' => 0,
                        ]);
                    
                    $userId = auth()->user()->id;

                    foreach ($getInv as $inv) {

                        // Normalize object → array
                        $inv = (array) $inv;

                        $groupKey = $inv['group_key'];
                        $st = [
                            'order_id'       => $inv['order_id'],
                            'item_id'        => $inv['item_id'],
                            'clr_id'         => $inv['clr_id'],
                            'art_id'         => $inv['art_id'] ?? null,
                            'garment_qty'    => $orderQty,
                            'order_qty'      => $clrQty[$inv['clr_id']] ?? $orderQty,
                            'bom_id'         => $inv['bom_id'],
                            'pi_consumption' => $inv['consumption'],
                            'uom_id'         => $inv['uom_id'],
                            'bin_id'         => $inv['bin_id'],
                            'unit_id'        => $inv['unit_id'],
                            'item_type'      => 1,
                            'created_by'     => $userId,
                            'po_id'          => $inv['po_id']??null,
                            'cnt_id'         => $inv['cnt_id']??null,
                            'size_id'        => $inv['size_id']??null,
                            'tape_id'        => $inv['tape_id']??null,
                            'size_name'      => $inv['size_name']??null,
                            'size_length'    => $inv['size_length']??null,
                            'shade_id'       => $inv['shade_id']??null,
                            'tex_id'         => $inv['tex_id']??null,
                            'thread_brand'   => $inv['thread_brand']??null,

                            // quantities (safe defaults)
                            'qty'            => $inv['inv_qty'] ?? 0,
                            'leftover_qty'   => $inv['leftover_qty'] ?? 0,
                            'receive_qty'    => $inv['receive_qty'] ?? 0,
                            'issued_qty'     => $inv['issued_qty'] ?? 0,
                            'stock'          => $inv['stock_qty'] ?? 0,
                            'booking_qty'    => $inv['booking_qty'] ?? 0,
                        ];

                        // Existing stock row
                        if (!empty($stQuery[$groupKey])) {

                            $stockUpdate[] = [
                                'keyval' => $stQuery[$groupKey]->id,
                                'data'   => [
                                    'garment_qty'  => $st['garment_qty'],
                                    'order_qty'    => $st['order_qty'],
                                    'qty'          => $st['qty'],
                                    'receive_qty'  => $st['receive_qty'],
                                    'leftover_qty' => $st['leftover_qty'],
                                    'issued_qty'   => $st['issued_qty'],
                                    'stock'        => $st['stock'],
                                    'booking_qty'  => $st['booking_qty'],
                                    'bom_id'       => $st['bom_id'],
                                    'bin_id'       => $st['bin_id'],
                                    'updated_by'   => $userId,
                                    'updated_at'   => now(),
                                ]
                            ];

                        } else {
                            $stockInsert[] = $st;
                        }
                    }

                }
            }
            // dd($stockUpdate, $stockInsert);
            // insert
            if(count($stockInsert) > 0) {
                DB::table('mbm_store_inventory.st_stocks')->insert($stockInsert);
            }

            if(count($stockUpdate) > 0){
                (new QueryExtra)
                ->table('mbm_store_inventory.st_stocks')
                ->whereKey('id')
                ->bulkup($stockUpdate);
            }

            DB::commit();
            $data['type'] = 'success';
            $data['message'] = 'Successfully sync order item';

        } catch (\Exception $e) {
            DB::rollback();
            $data['message'] = $e->getMessage();
        }
        return $data;
    }
}
