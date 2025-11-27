<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DataTables;
use DB;

class SupportController extends Controller
{
    public function index()
    {
        $title = "Sync Order";

        return view('support.sync-order', compact('title'));
    }

    public function list(Request $request)
    {
        $search = $request->get('search');

        $orders = DB::table('mr_order_entry as o')
            ->join('mbm_store_inventory.st_inventory as s', 's.order_id', '=', 'o.order_id')
            ->join('mbm_store_inventory.gate_in as g', 'g.id', '=', 's.gate_in_id')
            ->when($search, function ($query, $search) {
                return $query->where('o.order_code', 'like', "%{$search}%");
            })
            ->where(function ($query) {
                $query->whereNotNull('s.bom_id')
                    ->where('g.mr_cat_id', '!=', 1)
                    ->orWhere(function ($q) {
                        $q->whereNull('s.bom_id')
                            ->where('g.mr_cat_id', '=', 1);
                    });
            })
            ->select(
                'o.order_id',
                'o.order_code',
                'o.order_qty',
                's.gate_in_id',
                'g.mr_cat_id'
            )
            ->orderBy('o.order_id', 'DESC')
            ->get();

        return response()->json($orders);
    }



    public function processSelected(Request $request)
    {
        $ids = $request->order_ids;

        if (!$ids || !is_array($ids)) {
            return response()->json([
                'status' => false,
                'message' => 'order_ids must be an array'
            ], 422);
        }

        $summary = [
            'total_orders' => count($ids),
            'successful' => 0,
            'updated' => 0,
            'failed' => 0
        ];

        $orderResults = [];

        foreach ($ids as $orderId) {
            try {
                $order = DB::table('mr_order_entry')
                    ->where('order_id', $orderId)
                    ->first();

                $orderCode = $order ? $order->order_code : "Order #{$orderId}";

                $inventoryData = DB::table('mbm_store_inventory.st_inventory as si')
                    ->leftJoin('mbm_store_inventory.st_accessories_details as sa', 'sa.order_id', '=', 'si.order_id')
                    ->leftJoin('mbm_store_inventory.gate_in_details as gid', 'gid.id', '=', 'sa.gate_in_id')
                    ->select(
                        'si.order_id',
                        'si.clr_id',
                        'si.art_id',
                        'si.item_id',
                        'si.unit_id',

                        'si.roll_stage',
                        DB::raw('SUM(si.remaining_qty) as total_remaining_qty'),
                        DB::raw("
                            CASE
                                WHEN si.bom_id IS NOT NULL THEN CONCAT(
                                    IFNULL(sa.order_id, 0), '_',
                                    IFNULL(sa.garments_qty, 0), '_',
                                    IFNULL(sa.consumption, 0), '_',
                                    IFNULL(sa.art_id, 0), '_',
                                    IFNULL(sa.po_id, 0), '_',
                                    IFNULL(sa.cnt_id, 0), '_',
                                    IFNULL(sa.clr_id, 0), '_',
                                    IFNULL(sa.size_id, 0), '_',
                                    IFNULL(sa.tape_id, 0), '_',
                                    IFNULL(sa.size, 0), '_',
                                    IFNULL(sa.size_length, 0), '_',
                                    IFNULL(sa.shade_id, 0), '_',
                                    IFNULL(sa.tex_id, 0), '_',
                                    IFNULL(sa.brand, 0), '_',
                                    IFNULL(gid.mr_order_bom_costing_booking_id, 0)
                                )
                                ELSE CONCAT(
                                    si.order_id, '_',
                                    si.clr_id, '_',
                                    si.art_id, '_',
                                    si.item_id, '_',
                                    si.unit_id
                                )
                            END as group_key
                        ")
                    )
                    ->where('si.order_id', $orderId)
                    ->groupBy('si.roll_stage')
                    ->groupBy(DB::raw("
                        CASE
                            WHEN si.bom_id IS NOT NULL THEN CONCAT(
                                IFNULL(sa.order_id, 0), '_',
                                IFNULL(sa.garments_qty, 0), '_',
                                IFNULL(sa.consumption, 0), '_',
                                IFNULL(sa.art_id, 0), '_',
                                IFNULL(sa.po_id, 0), '_',
                                IFNULL(sa.cnt_id, 0), '_',
                                IFNULL(sa.clr_id, 0), '_',
                                IFNULL(sa.size_id, 0), '_',
                                IFNULL(sa.tape_id, 0), '_',
                                IFNULL(sa.size, 0), '_',
                                IFNULL(sa.size_length, 0), '_',
                                IFNULL(sa.shade_id, 0), '_',
                                IFNULL(sa.tex_id, 0), '_',
                                IFNULL(sa.brand, 0), '_',
                                IFNULL(gid.mr_order_bom_costing_booking_id, 0)
                            )
                            ELSE CONCAT(
                                si.order_id, '_',
                                si.clr_id, '_',
                                si.art_id, '_',
                                si.item_id, '_',
                                si.unit_id
                            )
                        END
                    "))
                    ->get();


                $itemsProcessed = 0;
                $hasUpdates = false;

                foreach ($inventoryData as $row) {
                    $stock = DB::table('mbm_store_inventory.st_stocks')->where([
                        'order_id' => $row->order_id,
                        'clr_id'   => $row->clr_id,
                        'art_id'   => $row->art_id,
                        'item_id'  => $row->item_id,
                        'unit_id'  => $row->unit_id,
                    ])->first();

                    if ($stock) {
                        $updateData = [];
                        $hasUpdates = true;

                        if ($row->roll_stage == 1) {
                            $updateData['qty'] = $row->total_remaining_qty;
                        } elseif ($row->roll_stage == 2) {
                            $updateData['stock'] = $row->total_remaining_qty;
                        } elseif ($row->roll_stage == 3) {
                            $updateData['leftover_qty'] = $row->total_remaining_qty;
                        }

                        // DB::table('mbm_store_inventory.st_stocks')
                        //     ->where('id', $stock->id)
                        //     ->update($updateData);
                        if (!empty($updateData)) {
                            DB::table('mbm_store_inventory.st_stocks')
                                ->where('id', $stock->id)
                                ->update($updateData);
                        } else {
                            continue;
                        }

                    } else {
                        $insertData = [
                            'order_id' => $row->order_id,
                            'clr_id'   => $row->clr_id,
                            'art_id'   => $row->art_id,
                            'item_id'  => $row->item_id,
                            'unit_id'  => $row->unit_id,
                        ];

                        if ($row->roll_stage == 1) {
                            $insertData['qty'] = $row->total_remaining_qty;
                        } elseif ($row->roll_stage == 2) {
                            $insertData['stock'] = $row->total_remaining_qty;
                        } elseif ($row->roll_stage == 3) {
                            $insertData['leftover_qty'] = $row->total_remaining_qty;
                        }

                        DB::table('mbm_store_inventory.st_stocks')->insert($insertData);
                    }

                    $itemsProcessed++;
                }

                if ($itemsProcessed > 0) {
                    if ($hasUpdates) {
                        $status = 'updated';
                        $summary['updated']++;
                    } else {
                        $status = 'success';
                        $summary['successful']++;
                    }
                } else {
                    $status = 'failed';
                    $summary['failed']++;
                }

                $orderResults[] = [
                    'order_id' => $orderId,
                    'order_code' => $orderCode,
                    'status' => $status,
                    'items_processed' => $itemsProcessed,
                    'message' => $itemsProcessed > 0 ?
                        ($hasUpdates ? 'Existing records updated' : 'New records created') :
                        'No items found to process'
                ];

            } catch (\Exception $e) {
                $summary['failed']++;

                $orderResults[] = [
                    'order_id' => $orderId,
                    'order_code' => "Order #{$orderId}",
                    'status' => 'failed',
                    'items_processed' => 0,
                    'message' => 'Error: ' . $e->getMessage()
                ];
            }
        }

        return response()->json([
            'status' => true,
            'message' => 'Processing completed',
            'data' => [
                'summary' => $summary,
                'orders' => $orderResults
            ]
        ]);
    }

}
