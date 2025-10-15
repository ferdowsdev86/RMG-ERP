<?php

namespace App\Services\StoreInventory;

use Illuminate\Support\Facades\DB;

class MonthlyTransactionService
{
    /**
     * Insert a monthly transaction with fabrics and rolls efficiently.
     *
     * @param array $transactionData
     * @param array $fabricsData
     * @return int $transactionId
     */
    public function createMonthlyTransaction(array $transactionData, array $fabricsData)
    {
        DB::disableQueryLog(); // Prevent memory bloat

        return DB::transaction(function () use ($transactionData, $fabricsData) {
            // Step 1: Insert Monthly Transaction
            $transactionId = DB::table('mbm_store_inventory.monthly_transactions')->insertGetId([
                'unit_id' => $transactionData['unit_id'],
                'type' => $transactionData['type'],
                'month_year' => $transactionData['month_year'],
            ]);

            // Step 2: Prepare Fabrics Bulk Data
            $fabricInserts = [];
            foreach ($fabricsData as $fabric) {
                $fabricInserts[] = [
                    'mt_id' => $transactionId,
                    'order_id' => $fabric['order_id'] ?? null,
                    'clr_id' => $fabric['clr_id'] ?? null,
                    'art_id' => $fabric['art_id'] ?? null,
                    'item_id' => $fabric['item_id'] ?? null,
                    'inprocess' => $fabric['inprocess'] ?? 0,
                    'non_qc' => $fabric['non_qc'] ?? 0,
                    'qc' => $fabric['qc'] ?? 0,
                    'shade_approved' => $fabric['shade_approved'] ?? 0,
                    'stock' => $fabric['stock'] ?? 0,
                    'liability' => $fabric['liability'] ?? 0,
                    'leftover' => $fabric['leftover'] ?? 0,
                    'claim' => $fabric['claim'] ?? 0,
                    'issue' => $fabric['issue'] ?? 0,
                ];
            }

            // Step 3: Insert Fabrics in Chunks
            foreach (array_chunk($fabricInserts, 5000) as $fabricChunk) {
                DB::table('mbm_store_inventory.monthly_transaction_fabrics')->insert($fabricChunk);
            }

            // Step 4: Fetch Fabric IDs in insertion order
            // $fabricIds = DB::table('mbm_store_inventory.monthly_transaction_fabrics')
            //     ->where('mt_id', $transactionId)
            //     ->pluck('id')
            //     ->toArray();

            // Step 5: Prepare and Insert Rolls in Chunks
            // $rollInserts = [];
            // foreach ($fabricsData as $index => $fabric) {
            //     $fabricId = $fabricIds[$index];
            //     if (isset($fabric['rolls']) && is_array($fabric['rolls'])) {
            //         foreach ($fabric['rolls'] as $roll) {
            //             $rollInserts[] = [
            //                 'mtf_id' => $fabricId,
            //                 'roll_no' => $roll['roll_no'],
            //                 'sup_roll_no' => $roll['sup_roll_no'],
            //                 'cutable_width' => $roll['cutable_width'],
            //                 'inv_width' => $roll['inv_width'] ?? null,
            //                 'actual_width' => $roll['actual_width'] ?? null,
            //                 'inv_yds' => $roll['inv_yds'],
            //                 'shade' => $roll['shade'] ?? null,
            //                 'shrinkage' => $roll['shrinkage'] ?? null,
            //                 'type' => $roll['type'],
            //             ];
            //         }
            //     }

            //     // Insert rolls in batches to control memory
            //     if (count($rollInserts) >= 5000) {
            //         DB::table('monthly_transaction_rolls')->insert($rollInserts);
            //         $rollInserts = [];
            //     }
            // }

            // Insert remaining rolls
            // if (!empty($rollInserts)) {
            //     DB::table('monthly_transaction_rolls')->insert($rollInserts);
            // }

            return $transactionId;
        });
    }
}
