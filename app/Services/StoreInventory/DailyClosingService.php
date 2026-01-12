<?php

namespace App\Services\StoreInventory;

use Carbon\Carbon;
use App\Models\Merch\McatItem;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\StoreInventory\GateIn2InventoryController;

class DailyClosingService
{
    /**
     * Insert a monthly transaction with fabrics and rolls efficiently.
     *
     * @param array $transactionData
     * @param array $fabricsData
     * 
     * @return int $transactionId
     */
    public function handle(array $transactionData, array $fabricsData)
    {
        DB::disableQueryLog(); // Prevent memory bloat

        return DB::transaction(function () use ($transactionData, $fabricsData) {
            // Insert Monthly Transaction
            $transactionId = DB::table('mbm_store_transaction.daily_closing')->insertGetId([
                'unit_id' => $transactionData['unit_id'],
                'type' => $transactionData['type'],
                'snap_date' => $transactionData['snap_date'],
                'created_at' => $transactionData['created_at'],
            ]);

            // Prepare Fabrics Bulk Data
            $fabricInserts = [];
            foreach ($fabricsData as $fabric) {
                $fabricInserts[] = [
                    'dc_id'                 => $transactionId,
                    'order_id'              => $fabric['order_id'] ?? null,
                    'clr_id'                => $fabric['clr_id'] ?? null,
                    'art_id'                => $fabric['art_id'] ?? null,
                    'item_id'               => $fabric['item_id'] ?? null,
                    'inprocess'             => $fabric['inprocess'] ?? 0,
                    'inprocess_count'       => $fabric['inprocess_count'] ?? 0,
                    'non_qc'                => $fabric['non_qc'] ?? 0,
                    'non_qc_count'          => $fabric['non_qc_count'] ?? 0,
                    'qc'                    => $fabric['qc'] ?? 0,
                    'qc_count'              => $fabric['qc_count'] ?? 0,
                    'shade_approved'        => $fabric['shade_approved'] ?? 0,
                    'shade_approved_count'  => $fabric['shade_approved_count'] ?? 0,
                    'stock'                 => $fabric['stock'] ?? 0,
                    'stock_count'           => $fabric['stock_count'] ?? 0,
                    'liability'             => $fabric['liability'] ?? 0,
                    'liability_count'       => $fabric['liability_count'] ?? 0,
                    'leftover'              => $fabric['leftover'] ?? 0,
                    'leftover_count'        => $fabric['leftover_count'] ?? 0,
                    'claim'                 => $fabric['claim'] ?? 0,
                    'claim_count'           => $fabric['claim_count'] ?? 0,
                    'issue'                 => $fabric['issue'] ?? 0,
                    'issue_as_rcv'          => $fabric['issue_as_rcv'] ?? 0,
                    'issue_as_rcv_count'    => $fabric['issue_as_rcv_count'] ?? 0,
                ];
            }

            // Insert Fabrics in Chunks
            foreach (array_chunk($fabricInserts, 5000) as $fabricChunk) {
                DB::table('mbm_store_transaction.daily_closing_fabrics')->insert($fabricChunk);
            }

            // Fetch Fabric IDs in insertion order (sequential due to auto-increment and chunked inserts preserving order)
            $fabricIds = DB::table('mbm_store_transaction.daily_closing_fabrics')
                ->where('dc_id', $transactionId)
                ->orderBy('id')
                ->pluck('id')
                ->values()
                ->toArray();

            // Prepare Source History Bulk Data
            $rollInserts = [];
            $i = 0;
            foreach ($fabricsData as $fabric) {
                $dcfId = $fabricIds[$i++];
                $orderId = $fabric['order_id'] ?? null;

                if (isset($fabric['roll_details']) && is_array($fabric['roll_details'])) {
                    foreach ($fabric['roll_details'] as $rollInfo) {
                        $rollInserts[] = [
                            'dcf_id'       => $dcfId,
                            'roll_no'      => $rollInfo->roll_no,
                            'sup_roll_no'  => $rollInfo->sup_roll_no ?? null,
                            'inv_yds'      => $rollInfo->inv_yds ?? 0,
                            'act_yds'      => $rollInfo->act_yds ?? 0,
                            'shade'        => $rollInfo->shade ?? 0,
                            'shrinkage'    => $rollInfo->shrinkage ?? 0,
                            'type'         => $rollInfo->type ?? 0,
                            'buyer_id'     => $rollInfo->buyer_id ?? 0,
                            'warehouse_id' => $rollInfo->warehouse_id ?? 0,
                        ];
                    }
                }
            }

            // Insert Source History in Chunks
            if (!empty($rollInserts)) {
                foreach (array_chunk($rollInserts, 5000) as $srcChunk) {
                    DB::table('mbm_store_transaction.daily_closing_rolls')->insert($srcChunk);
                }
            }

            return $transactionId;
        });
    }

    /**
     * Get opening fabric records by unit and search parameter
     * 
     * @param Carbon $data
     * @param int $unit
     * @param array $params
     * 
     * @return Collection
     */
    public function getOpening(Carbon $date, int $unit, array $params)
    {
        // dd($params);
        // as the previous day closing is considered as opening
        $plainDate = $date->format('Y-m-d');
        // $prevDay = $date->subDay()->format('Y-m-d');

        // Item Area
        $FPIItems = (new GateIn2InventoryController())->getCatFabItemList();
        $fabrics = $FPIItems[McatItem::ITEM_FABRIC]; // 23 refers to Fabric
        $pocketings = $FPIItems[McatItem::ITEM_POCKETING]; // 24 refers to pocketing
        $interlinings = $FPIItems[McatItem::ITEM_INTERLINING]; // 58 refers to interlining

        // Quering
        // $openingData = DB::table("mbm_store_transaction.daily_closing as dc")
        //     // Select Area
        //     ->select(
        //         DB::raw("CONCAT_WS('_', dcr.warehouse_id, dcr.buyer_id) as wb_key"), 
        //         "w.name as warehouse", 
        //         "b.b_shortname",
        //         // "dcf.item_id",
        //         DB::raw("GROUP_CONCAT(CASE WHEN dcf.item_id IN (".implode(',', $fabrics).") THEN dcr.roll_no END SEPARATOR ', ') AS fabric_roll_no"),
        //         DB::raw("SUM(CASE WHEN dcr.type IN (1, 2, 8) and dcf.item_id IN (".implode(',', $fabrics).") THEN COALESCE(NULLIF(dcr.act_yds, 0), dcr.inv_yds) WHEN dcr.type NOT IN (1, 2, 8) and dcf.item_id IN (".implode(',', $fabrics).") THEN dcr.inv_yds END) as fabric_total_yds"),
        //         DB::raw("COUNT(CASE WHEN dcf.item_id IN (".implode(',', $fabrics).") THEN 1 END) AS fabric_roll_count"),

        //         DB::raw("GROUP_CONCAT(CASE WHEN dcf.item_id IN (".implode(',', $pocketings).") THEN dcr.roll_no END SEPARATOR ', ') AS pocketing_roll_no"),
        //         DB::raw("SUM(CASE WHEN dcr.type IN (1, 2, 8) and dcf.item_id IN (".implode(',', $pocketings).") THEN COALESCE(NULLIF(dcr.act_yds, 0), dcr.inv_yds) WHEN dcr.type NOT IN (1, 2, 8) and dcf.item_id IN (".implode(',', $pocketings).") THEN dcr.inv_yds END) as pocketing_total_yds"),
        //         DB::raw("COUNT(CASE WHEN dcf.item_id IN (".implode(',', $pocketings).") THEN 1 END) AS pocketing_roll_count"),
                
        //         DB::raw("GROUP_CONCAT(CASE WHEN dcf.item_id IN (".implode(',', $interlinings).") THEN dcr.roll_no END SEPARATOR ', ') AS interlining_roll_no"),
        //         DB::raw("SUM(CASE WHEN dcr.type IN (1, 2, 8) and dcf.item_id IN (".implode(',', $interlinings).") THEN COALESCE(NULLIF(dcr.act_yds, 0), dcr.inv_yds) WHEN dcr.type NOT IN (1, 2, 8) and dcf.item_id IN (".implode(',', $interlinings).") THEN dcr.inv_yds END) as interlining_total_yds"),
        //         DB::raw("COUNT(CASE WHEN dcf.item_id IN (".implode(',', $pocketings).") THEN 1 END) AS interlining_roll_count")
        //     )
        //     // Join area
        //     ->leftJoin("mbm_store_transaction.daily_closing_fabrics as dcf", "dcf.dc_id", "dc.id")
        //     ->leftJoin("mbm_store_transaction.daily_closing_rolls as dcr", "dcr.dcf_id", "dcf.id")
        //     ->leftJoin("mbm_store_inventory.st_warehouse as w", "w.id", "dcr.warehouse_id")
        //     ->leftJoin("mr_buyer as b", "b.b_id", "dcr.buyer_id")
        //     // Condition
        //     ->where("dc.snap_date", $plainDate)->where("dc.unit_id", $unit)
        //     ->when(isset($params['warehouse_id']) && !empty($params['warehouse_id']), function ($q) use ($params) {
        //         $q->where('dcr.warehouse_id', $params['warehouse_id']);
        //     })
        //     ->when(isset($params['buyer_id']) && count($params['buyer_id']), function ($q) use ($params) {
        //         $q->whereIn("dcr.buyer_id", $params['buyer_id']);
        //     })
        //     // Grouping
        //     ->groupBy('wb_key')
        //     // Fetching
        //     ->get();

        $openingData = DB::table('mbm_store_transaction.daily_closing as dc')
                            ->select(
                                DB::raw("CONCAT_WS('_', rolls_info.warehouse_id, rolls_info.buyer_id) as wb_key"),
                                DB::raw("w.name as warehouse"),
                                DB::raw("b.b_shortname"),

                                // === FABRIC ===
                                DB::raw("GROUP_CONCAT(CASE WHEN dcf.item_id IN (" . implode(',', $fabrics) . ") THEN rolls_info.fabric_rolls END SEPARATOR ', ') AS fabric_roll_no"),
                                DB::raw("
                                    SUM(
                                        CASE WHEN dcf.item_id IN (" . implode(',', $fabrics) . ")
                                        THEN 
                                            COALESCE(dcf.inprocess, 0) +
                                            COALESCE(dcf.non_qc, 0) +
                                            COALESCE(dcf.qc, 0) +
                                            COALESCE(dcf.shade_approved, 0) +
                                            COALESCE(dcf.stock, 0) +
                                            COALESCE(dcf.liability, 0) +
                                            COALESCE(dcf.leftover, 0)
                                        ELSE 0 END
                                    ) AS fabric_total_yds
                                "),
                                DB::raw("SUM(CASE WHEN dcf.item_id IN (" . implode(',', $fabrics) . ") THEN rolls_info.fabric_count ELSE 0 END) AS fabric_roll_count"),

                                // === POCKETING ===
                                DB::raw("GROUP_CONCAT(CASE WHEN dcf.item_id IN (" . implode(',', $pocketings) . ") THEN rolls_info.pocketing_rolls END SEPARATOR ', ') AS pocketing_roll_no"),
                                DB::raw("
                                    SUM(
                                        CASE WHEN dcf.item_id IN (" . implode(',', $pocketings) . ")
                                        THEN 
                                            COALESCE(dcf.inprocess, 0) +
                                            COALESCE(dcf.non_qc, 0) +
                                            COALESCE(dcf.qc, 0) +
                                            COALESCE(dcf.shade_approved, 0) +
                                            COALESCE(dcf.stock, 0) +
                                            COALESCE(dcf.liability, 0) +
                                            COALESCE(dcf.leftover, 0)
                                        ELSE 0 END
                                    ) AS pocketing_total_yds
                                "),
                                DB::raw("SUM(CASE WHEN dcf.item_id IN (" . implode(',', $pocketings) . ") THEN rolls_info.pocketing_count ELSE 0 END) AS pocketing_roll_count"),

                                // === INTERLINING ===
                                DB::raw("GROUP_CONCAT(CASE WHEN dcf.item_id IN (" . implode(',', $interlinings) . ") THEN rolls_info.interlining_rolls END SEPARATOR ', ') AS interlining_roll_no"),
                                DB::raw("
                                    SUM(
                                        CASE WHEN dcf.item_id IN (" . implode(',', $interlinings) . ")
                                        THEN 
                                            COALESCE(dcf.inprocess, 0) +
                                            COALESCE(dcf.non_qc, 0) +
                                            COALESCE(dcf.qc, 0) +
                                            COALESCE(dcf.shade_approved, 0) +
                                            COALESCE(dcf.stock, 0) +
                                            COALESCE(dcf.liability, 0) +
                                            COALESCE(dcf.leftover, 0)
                                        ELSE 0 END
                                    ) AS interlining_total_yds
                                "),
                                DB::raw("SUM(CASE WHEN dcf.item_id IN (" . implode(',', $interlinings) . ") THEN rolls_info.interlining_count ELSE 0 END) AS interlining_roll_count")
                            )
                            ->join('mbm_store_transaction.daily_closing_fabrics as dcf', 'dcf.dc_id', '=', 'dc.id')

                            // Subquery: Get warehouse, buyer, roll numbers, and counts from rolls (one row per dcf_id)
                            ->join(DB::raw("
                                (
                                    SELECT 
                                        dcr.dcf_id,
                                        MAX(dcr.warehouse_id) AS warehouse_id,
                                        MAX(dcr.buyer_id) AS buyer_id,
                                        GROUP_CONCAT(CASE WHEN dcf_inner.item_id IN (" . implode(',', $fabrics) . ") THEN dcr.roll_no END SEPARATOR ', ') AS fabric_rolls,
                                        COUNT(CASE WHEN dcf_inner.item_id IN (" . implode(',', $fabrics) . ") THEN 1 END) AS fabric_count,

                                        GROUP_CONCAT(CASE WHEN dcf_inner.item_id IN (" . implode(',', $pocketings) . ") THEN dcr.roll_no END SEPARATOR ', ') AS pocketing_rolls,
                                        COUNT(CASE WHEN dcf_inner.item_id IN (" . implode(',', $pocketings) . ") THEN 1 END) AS pocketing_count,

                                        GROUP_CONCAT(CASE WHEN dcf_inner.item_id IN (" . implode(',', $interlinings) . ") THEN dcr.roll_no END SEPARATOR ', ') AS interlining_rolls,
                                        COUNT(CASE WHEN dcf_inner.item_id IN (" . implode(',', $interlinings) . ") THEN 1 END) AS interlining_count
                                    FROM mbm_store_transaction.daily_closing_rolls AS dcr
                                    JOIN mbm_store_transaction.daily_closing_fabrics AS dcf_inner ON dcf_inner.id = dcr.dcf_id
                                    GROUP BY dcr.dcf_id
                                ) AS rolls_info
                            "), 'rolls_info.dcf_id', '=', 'dcf.id')

                            ->leftJoin('mbm_store_inventory.st_warehouse as w', 'w.id', '=', 'rolls_info.warehouse_id')
                            ->leftJoin('mr_buyer as b', 'b.b_id', '=', 'rolls_info.buyer_id')

                            ->where('dc.snap_date', $plainDate)
                            ->where('dc.unit_id', $unit)

                            ->when(!empty($params['warehouse_id'] ?? null), fn($q) => $q->where('rolls_info.warehouse_id', $params['warehouse_id']))
                            ->when(!empty($params['buyer_id'] ?? []), fn($q) => $q->whereIn('rolls_info.buyer_id', $params['buyer_id']))

                            ->groupBy('rolls_info.warehouse_id', 'rolls_info.buyer_id', 'w.name', 'b.b_shortname')
                            ->get();

        // Returning    
        return $openingData;
    }
}
