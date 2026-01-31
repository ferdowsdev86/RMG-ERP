<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use App\Models\Merch\McatItem;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Rap2hpoutre\FastExcel\FastExcel;
use App\Services\StoreInventory\DailyClosingService;
use App\Services\StoreInventory\MonthlyTransactionService;
use App\Models\Inventory\ReportGeneration\MonthlyTransaction;
use App\Http\Controllers\StoreInventory\GateIn2InventoryController;

class DailyFabricClosing extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'generate:daily-fabric-closing';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create Daily Closing Record of Fabrics';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();

        ini_set('memory_limit', '1024M'); // or '2G'
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $service = new DailyClosingService();

        foreach ([
            1,
            2,
            3
        ] as $unit) {
            $mtId = $this->_makeRecord(
                $service, 
                $unit, 
                Carbon::now(), 
                $this->_gatherData($unit)
            );

            Log::info("New Fabric Daily Closing: " . $mtId);
        }
    }

    /**
     * @param DailyClosingService $service
     * @param int $unit
     * @param string $monthYear
     * @param array $data
     * @return int
     */
    private function _makeRecord(DailyClosingService $service, int $unit, Carbon $date, array $data): int
    {
        return $service->handle(
            [
                'unit_id' => $unit,
                'type' => 1,
                'snap_date' => $date->format('Y-m-d'),
                'created_at' => $date
            ],
            $data
        );
    }

    /**
     * Gather Unit Wise Data
     * 
     * @param int $unit
     * @return array
     */
    private function _gatherData(int $unit)
    {
        $groupedData = [];
        
        $remainingGreaterThenZeroChcek = true;

        $grpKey = [];

        $FPIItems = (new GateIn2InventoryController())->getCatFabItemList();
        $fabrics = $FPIItems[McatItem::ITEM_FABRIC]; // 23 refers to Fabric
        $pocketings = $FPIItems[McatItem::ITEM_POCKETING]; // 24 refers to pocketing
        $interlinings = $FPIItems[McatItem::ITEM_INTERLINING]; // 58 refers to interlining

        // $buyer = 51;

        // performing inprocess
        $data = DB::table("mbm_store_inventory.fabric_color_rolls as f")
                    ->select(
                        "f.unit_id",
                        DB::raw("COALESCE(f.order_id, f.gi_order_id) as order_id"),
                        "f.aw_clr_id as clr_id",
                        "a.id as art_id",
                        "i.id as item_id",
                        "f.unit_id as roll_unit_id",
                        DB::raw("CASE 
                            WHEN MIN(f.order_id) IS NULL OR MIN(f.gi_order_id) IS NULL THEN NULL 
                            WHEN MIN(f.order_id) = MIN(f.gi_order_id) THEN FALSE 
                            ELSE TRUE 
                        END AS is_order_changed"),

                        DB::raw("JSON_ARRAYAGG(
                                JSON_OBJECT(
                                    'roll_no', f.roll_no,
                                    'sup_roll_no', f.sup_roll_no,
                                    'inv_yds', COALESCE(NULLIF(f.act_yds, 0), f.inv_yds),
                                    'act_yds', f.act_yds,
                                    'shade', f.shade,
                                    'shrinkage', f.shrinkage_group,
                                    'type', 
                                        CASE
                                            WHEN f.is_liability = TRUE THEN 6
                                            WHEN f.is_liability = FALSE AND f.is_headcut = FALSE AND f.roll_type IN (1,2,3) THEN 1
                                            WHEN f.is_liability = FALSE AND f.is_headcut = TRUE AND f.roll_type IN (1,2,3) THEN 2  -- non_qc
                                            WHEN f.roll_type = 2 THEN 8
                                            ELSE 0
                                        END,
                                    'buyer_id', 
                                        COALESCE(
                                            mo.mr_buyer_b_id,
                                            gi.mr_buyer_b_id
                                        ),
                                    'warehouse_id',
                                        COALESCE(
                                            f.warehouse_id,
                                            b.warehouse_id,
                                            NULL
                                        )
                                )
                            ) AS roll_details
                        "),
                        // Liability fabric count
                        DB::raw("SUM(CASE WHEN f.is_liability = true THEN COALESCE(NULLIF(f.act_yds, 0), f.inv_yds) ELSE 0 END) as liability"),
                        DB::raw("SUM(CASE WHEN f.is_liability = true THEN 1 ELSE 0 END) as liability_count"),
                        
                        // Inprocess qty
                        DB::raw("SUM(CASE WHEN f.is_headcut = false AND f.is_liability = false AND f.roll_type IN (1, 2, 3) THEN COALESCE(NULLIF(f.act_yds, 0), f.inv_yds) ELSE 0 END) as inprocess"),
                        DB::raw("SUM(CASE WHEN f.is_headcut = false AND f.is_liability = false AND f.roll_type IN (1, 2, 3) THEN 1 ELSE 0 END) as inprocess_count"),
                        // DB::raw("GROUP_CONCAT(CASE WHEN f.is_headcut = true AND f.is_liability = false AND f.roll_type IN (1, 2, 3) THEN f.roll_no END SEPARATOR ', ') as nci_rolls"),
                        
                        // Inventory Non QC
                        DB::raw("SUM(CASE WHEN f.is_headcut = true AND f.is_liability = false AND f.roll_type IN (1, 2, 3) THEN COALESCE(NULLIF(f.act_yds, 0), f.inv_yds) ELSE 0 END) as non_qc"),
                        DB::raw("SUM(CASE WHEN f.is_headcut = true AND f.is_liability = false AND f.roll_type IN (1, 2, 3) THEN 1 ELSE 0 END) as non_qc_count"),
                        
                        // Claimed qty and roll count
                        DB::raw("SUM(CASE WHEN f.roll_type = 2 THEN COALESCE(NULLIF(f.act_yds, 0), f.inv_yds) ELSE 0 END) as claim"),
                        DB::raw("SUM(CASE WHEN f.roll_type = 2 THEN 1 ELSE 0 END) as claim_count"),
                        
                        // Gate-in details
                        DB::raw("GROUP_CONCAT(DISTINCT gi.id SEPARATOR ', ') as gi_ids")
                    )
                    ->leftJoin("mbm_store_inventory.gate_in as gi", "gi.id", "f.gi_id")
                    ->leftJoin("mbm_store_inventory.gate_in_details as gid", "gid.id", "f.gi_child_id")
                    ->leftJoin("mr_order_entry as mo", DB::raw("COALESCE(f.order_id, f.gi_order_id)"), "=", "mo.order_id")
                    ->leftJoin("mr_cat_item as i", function ($join) {
                        $join->on(DB::raw("IF(gid.id IS NOT NULL, gid.mr_cat_item_id, f.item_id)"), '=', 'i.id');
                    })
                    ->leftJoin("mr_article as a", "a.id", "f.art_id")
                    ->leftJoin("mr_material_color as clr", "clr.clr_id", "f.aw_clr_id")
                    ->leftJoin("mbm_store_inventory.st_inventory as inv", "inv.roll", "f.roll_no")
                    ->leftJoin("mr_supplier as sup", function ($join) {
                        $join->on(DB::raw("IF(a.mr_supplier_sup_id IS NULL, gi.mr_supplier_id, a.mr_supplier_sup_id)"), '=', 'sup.sup_id');
                    })
                    ->leftJoin("mr_buyer as bu", function ($join) {
                        $join->on(DB::raw("COALESCE(mo.mr_buyer_b_id, gi.mr_buyer_b_id)"), '=', 'bu.b_id');
                        // $join->on(DB::raw("IF(f.order_id IS NULL, gi.mr_buyer_b_id, mo.mr_buyer_b_id)"), '=', 'bu.b_id');
                    })
                    ->leftJoin("mr_style as st", "st.stl_id", "mo.mr_style_stl_id")
                    ->leftJoin("mr_season as se", "se.se_id", "st.mr_season_se_id")
                    ->leftJoin('cm_pi_details as pid', "pid.id", "gid.cm_pi_details_id")
                    ->leftJoin('cm_pi_master as pi', "pi.id", "pid.pi_id")
                    ->leftJoin('mbm_store_inventory.st_bin as b', 'f.bin_id', '=', 'b.id')
                    ->whereNull('inv.roll')
                    ->whereIn('f.roll_type', [1, 2, 3]) // discard deleted, 4 => deleted
                    ->where('f.unit_id', (int) $unit)
                    // ->where('f.unit_id', (int) 2)
                    ->where('gi.packing_status', 2)
                    ->where(DB::raw("COALESCE(NULLIF(f.act_yds, 0), f.inv_yds)"), '>', 0)
                    // ->whereIn('f.item_id', $fabrics)
                    // ->where('bu.b_id', $buyer)
                    ->groupBy(
                        DB::raw("COALESCE(f.order_id, f.gi_order_id)"),
                        "f.aw_clr_id",
                        "a.id",
                        "i.id",
                        "f.unit_id"
                    )
                    ->get();

            // $allRolls = $data->pluck('nci_rolls')
            //     ->filter()
            //     ->flatMap(fn($rolls) => explode(', ', $rolls))
            //     ->unique()
            //     ->sort();

            // dd($allRolls);

        $rolls = [];

        foreach ($data as $row) {
            $key = implode('-', [
                $row->order_id ?? '-',
                $row->clr_id ?? '-',
                $row->art_id ?? '-',
                $row->item_id ?? '-',
                $row->roll_unit_id ?? '-',
                $row->gi_ids
            ]);

            // issue key
            $_key = implode('-', [
                $row->order_id ?? '-',
                $row->clr_id ?? '-',
                $row->art_id ?? '-',
                $row->item_id ?? '-',
                $row->roll_unit_id ?? '-'
            ]);

            if (!isset($grpKey[$_key])) {
                $grpKey[] = $_key;
            }

            $rollDetails = !is_null($row->roll_details) ? collect(json_decode($row->roll_details))->toArray() : null;

            if ($rollDetails != null) {
                foreach($rollDetails as $item) {
                    // dd($item);
                   $rolls[] = is_array($item) ? $item : (array) $item;
                //   
                }
            }

            $groupedData[$key] = [
                'issue_key'             => $_key,
                'is_order_changed'      => $row->is_order_changed,
                'roll_details'          => $rollDetails,
                'unit_id'               => $row->unit_id,
                'roll_unit_id'          => $row->roll_unit_id,
                'item_id'               => $row->item_id,
                'order_id'              => $row->order_id,
                'art_id'                => $row->art_id,
                'clr_id'                => $row->clr_id,
                'liability'             => $row->liability,
                'liability_count'       => $row->liability_count,
                'inprocess'             => round((float) $row->inprocess, 2),
                'inprocess_count'       => $row->inprocess_count,
                'claim'                 => round((float) $row->claim, 2),
                'claim_count'           => $row->claim_count,
                'non_qc'                => round((float) $row->non_qc, 2),
                'non_qc_count'          => $row->non_qc_count,
                'qc'                    => (float) 0,
                'qc_count'              => 0,
                'shade_approved'        => (float) 0,
                'shade_approved_count'  => 0,
                'stock'                 => (float) 0,
                'stock_count'           => 0,
                'leftover'              => (float) 0,
                'leftover_count'        => 0,
                'issue'                 => 0,
                'issue_as_rcv'          => 0,
                'issue_as_rcv_count'    => 0,
            ];
        }
        
        // performing inventory
        $invQuery = DB::table("mbm_store_inventory.fabric_color_rolls AS f")
                    ->select(
                        "f.gi_order_id",
                        "inv.unit_id",
                        "inv.order_id",
                        "mo.order_id",
                        "inv.clr_id",
                        "a.id as art_id",
                        "i.id as item_id",
                        "inv.unit_id as roll_unit_id",

                        DB::raw("CASE 
                            WHEN f.order_id IS NULL OR f.gi_order_id IS NULL THEN NULL 
                            WHEN f.order_id = f.gi_order_id THEN FALSE 
                            ELSE TRUE 
                        END AS is_order_changed"),

                        DB::raw("JSON_ARRAYAGG(
                                JSON_OBJECT(
                                    'roll_no', f.roll_no,
                                    'sup_roll_no', f.sup_roll_no,
                                    'inv_yds', inv.remaining_qty,
                                    'act_yds', f.act_yds,
                                    'shade', f.shade,
                                    'shrinkage', f.shrinkage_group,
                                    'type', 
                                        CASE
                                            WHEN f.is_liability = TRUE THEN 6
                                            WHEN f.is_liability = FALSE AND inv.roll_stage = 1 and inv.is_shade_approve = false THEN 3
                                            WHEN f.is_liability = FALSE AND inv.roll_stage = 99 and inv.is_shade_approve = false and inv.remaining_qty > 0 THEN 3
                                            WHEN f.is_liability = FALSE AND inv.roll_stage = 99 and inv.is_shade_approve = false and inv.remaining_qty <= 0 THEN 9
                                            WHEN f.is_liability = FALSE AND inv.roll_stage = 1 and inv.is_shade_approve = true THEN 4
                                            WHEN f.is_liability = FALSE AND inv.roll_stage = 99 and inv.is_shade_approve = true and inv.remaining_qty > 0 THEN 4
                                            WHEN f.is_liability = FALSE AND inv.roll_stage = 99 and inv.is_shade_approve = true and inv.remaining_qty <= 0 THEN 9
                                            WHEN f.is_liability = FALSE AND inv.roll_stage = 2 THEN 5
                                            WHEN f.is_liability = FALSE AND inv.roll_stage = 3 THEN 7
                                            ELSE 0
                                        END,
                                    'buyer_id', 
                                        COALESCE(
                                            mo.mr_buyer_b_id,
                                            gi.mr_buyer_b_id
                                        ),
                                    'warehouse_id',
                                        COALESCE(
                                            f.warehouse_id,
                                            b.warehouse_id,
                                            NULL
                                        )
                                )
                            ) AS roll_details
                        "),

                        DB::raw("SUM(CASE WHEN f.roll_type = 2 THEN COALESCE(NULLIF(f.act_yds, 0), f.inv_yds) ELSE 0 END) as claim"),
                        DB::raw("SUM(CASE WHEN f.roll_type = 2 THEN 1 ELSE 0 END) as claim_count"),
                        
                        // Liability order fabric count
                        DB::raw("SUM(CASE WHEN f.is_liability = true THEN inv.remaining_qty ELSE 0 END) as liability"),
                        DB::raw("SUM(CASE WHEN f.is_liability = true THEN 1 ELSE 0 END) as liability_count"),
                        
                        DB::raw("0 as non_qc_inv"),

                        // shade approve inv qty
                        DB::raw("
                            SUM(
                                CASE 
                                    WHEN COALESCE(f.is_liability, 0) = 0 
                                        AND COALESCE(inv.roll_stage, 0) IN (1, 99)
                                        AND COALESCE(inv.is_shade_approve, 0) = 1 
                                    THEN COALESCE(inv.remaining_qty, 0) 
                                    ELSE 0 
                                END
                            ) AS shade_approved
                        "),

                        // Shade Approved (Count)
                        DB::raw("
                            SUM(
                                CASE 
                                    WHEN COALESCE(f.is_liability, 0) = 0 
                                        AND COALESCE(inv.roll_stage, 0) IN (1, 99) 
                                        AND COALESCE(inv.is_shade_approve, 0) = 1 
                                    THEN 1 
                                    ELSE 0 
                                END
                            ) AS shade_approved_count
                        "),
                        
                        // QC (Yards — Shade Not Approved)
                        DB::raw("
                            SUM(
                                CASE 
                                    WHEN COALESCE(f.is_liability, 0) = 0 
                                        AND COALESCE(inv.roll_stage, 0) IN (1, 99) 
                                        AND COALESCE(inv.is_shade_approve, 0) = 0 
                                    THEN COALESCE(inv.remaining_qty, 0) 
                                    ELSE 0 
                                END
                            ) AS qc
                        "),

                        // QC (Count)
                        DB::raw("
                            SUM(
                                CASE 
                                    WHEN COALESCE(f.is_liability, 0) = 0 
                                        AND COALESCE(inv.roll_stage, 0) IN (1, 99)
                                        AND COALESCE(inv.is_shade_approve, 0) = 0 
                                    THEN 1 
                                    ELSE 0 
                                END
                            ) AS qc_count
                        "),
                        
                        // Stock (Yards)
                        DB::raw("
                            SUM(
                                CASE 
                                    WHEN COALESCE(f.is_liability, 0) = 0 
                                        AND COALESCE(inv.roll_stage, 0) = 2 
                                    THEN COALESCE(inv.remaining_qty, 0) 
                                    ELSE 0 
                                END
                            ) AS stock
                        "),

                        // Stock (Count)
                        DB::raw("
                            SUM(
                                CASE 
                                    WHEN COALESCE(f.is_liability, 0) = 0 
                                        AND COALESCE(inv.roll_stage, 0) = 2 
                                    THEN 1 
                                    ELSE 0 
                                END
                            ) AS stock_count
                        "),

                        // Leftover
                        DB::raw("SUM(CASE WHEN f.is_liability = false AND inv.roll_stage = 3 THEN inv.remaining_qty ELSE 0 END) as leftover"),
                        DB::raw("SUM(CASE WHEN f.is_liability = false AND inv.roll_stage = 3 THEN 1 ELSE 0 END) as leftover_count"),
                        
                        // Show issued roll as received
                        DB::raw("SUM(CASE WHEN inv.issued_qty IS NOT NULL AND inv.issued_qty <> 0 THEN inv.issued_qty ELSE 0 END) as issue_as_rcv"),
                        DB::raw("SUM(CASE WHEN inv.issued_qty IS NOT NULL AND inv.issued_qty <> 0 THEN 1 ELSE 0 END) as issue_as_rcv_count"),
                        
                        // issued qty and roll count
                        DB::raw("SUM(inv.issued_qty) as issue"),
                        
                        // Gate-in details
                        DB::raw("GROUP_CONCAT(DISTINCT gi.id SEPARATOR ', ') as gi_ids"),
                        )
                    ->join("mbm_store_inventory.st_inventory as inv", "inv.roll", "f.roll_no")
                    ->leftJoin("mbm_store_inventory.gate_in as gi", "gi.id", "f.gi_id")
                    ->leftJoin("mbm_store_inventory.gate_in_details as gid", "gid.id", "f.gi_child_id")
                    ->leftJoin("mr_order_entry as mo", "mo.order_id", "inv.order_id")
                    ->leftJoin("mr_cat_item as i", function ($join) {
                        $join->on(DB::raw("inv.item_id"), '=', 'i.id');
                    })
                    ->leftJoin("mr_article as a", "a.id", "inv.art_id")
                    ->leftJoin("mr_material_color as clr", "clr.clr_id", "inv.clr_id")
                    ->leftJoin("mr_supplier as sup", function ($join) {
                        $join->on(DB::raw("IF(a.mr_supplier_sup_id IS NULL, gi.mr_supplier_id, a.mr_supplier_sup_id)"), '=', 'sup.sup_id');
                    })
                    ->leftJoin("mr_buyer as bu", function ($join) {
                        $join->on(DB::raw("IF(f.order_id IS NULL, gi.mr_buyer_b_id, mo.mr_buyer_b_id)"), '=', 'bu.b_id');
                    })
                    ->leftJoin("mr_style as st", "st.stl_id", "mo.mr_style_stl_id")
                    ->leftJoin("mr_season as se", "se.se_id", "st.mr_season_se_id")
                    ->leftJoin('cm_pi_details as pid', function ($join) {
                        $join->on(DB::raw("
                            IF(inv.pi_details_id IS NOT NULL, inv.pi_details_id, 
                                IF(inv.gate_in_details_id IS NOT NULL, inv.gate_in_details_id, inv.gate_in_id)
                            )
                        "), '=', 'pid.id');
                    })
                    ->leftJoin('mbm_store_inventory.st_bin as b', 'f.bin_id', '=', 'b.id')
                    ->leftJoin('cm_pi_master as pi', "pi.id", "pid.pi_id")
                    ->whereIn('f.roll_type', [1, 2, 3]) // [regular, claim, replace]
                    ->where("f.unit_id", $unit)
                    ->where("inv.unit_id", $unit)
                    ->whereNotNull("inv.roll")
                    ->whereIn("inv.roll_stage", [1, 2, 3, 99])
                    ->where("inv.inspection_type", 'Fabric')
                    // ->where("gi_order_id", 7254)
                    // ->whereIn("inv.order_id", [22739])
                    ->where('inv.remaining_qty', '>', 0)
                    // ->whereIn('inv.item_id', $fabrics)
                    // ->where('inv.roll', 26010010696)
                    // ->where('bu.b_id', $buyer)
                    ->where('gi.packing_status', 2);
                    
                    $invQuery = $invQuery->groupBy(
                        "inv.order_id",
                        "inv.clr_id",
                        "a.id",
                        "i.id",
                        "inv.unit_id"
                    )
                    ->get();

                    // dump($invQuery);
// $groupedData = [];
        foreach ($invQuery as $row) {
            $key = implode('-', [
                $row->order_id ?? '-',
                $row->clr_id ?? '-',
                $row->art_id ?? '-',
                $row->item_id ?? '-',
                $row->roll_unit_id ?? '-',
                $row->gi_ids,
            ]);

            // issue key
            $_key = implode('-', [
                $row->order_id ?? '-',
                $row->clr_id ?? '-',
                $row->art_id ?? '-',
                $row->item_id ?? '-',
                $row->roll_unit_id ?? '-'
            ]);

            if (!isset($grpKey[$_key])) {
                $grpKey[] = $_key;
            }

            // dd($_key);

            $rollDetails = !is_null($row->roll_details) ? collect(json_decode($row->roll_details))->toArray() : null;

            // dd($rollDetails);

            if (!isset($groupedData[$key])) {
                $groupedData[$key] = [
                    'issue_key'             => $_key,
                    'is_order_changed'      => $row->is_order_changed,
                    'roll_details'          => $rollDetails,
                    'unit_id'               => $row->unit_id,
                    'roll_unit_id'          => $row->roll_unit_id,
                    'item_id'               => $row->item_id,
                    'order_id'              => $row->order_id,
                    'art_id'                => $row->art_id,
                    'clr_id'                => $row->clr_id,
                    'liability'             => $row->liability,
                    'liability_count'       => $row->liability_count,
                    'inprocess'             => (float) 0,
                    'inprocess_count'       => 0,
                    'non_qc'                => (float) 0,
                    'non_qc_count'          => 0,
                    'qc'                    => $row->qc,
                    'qc_count'              => $row->qc_count,
                    'shade_approved'        => $row->shade_approved,
                    'shade_approved_count'  => $row->shade_approved_count,
                    'stock'                 => $row->stock,
                    'stock_count'           => $row->stock_count,
                    'leftover'              => $row->leftover,
                    'leftover_count'        => $row->leftover_count,
                    'claim'                 => (float) $row->claim,
                    'claim_count'           => $row->claim_count,
                    'issue'                 => $row->issue,
                    'issue_as_rcv'          => $row->issue_as_rcv,
                    'issue_as_rcv_count'    => $row->issue_as_rcv_count,
                ];
            }
            
            if (isset($groupedData[$key])) {
                foreach ($rollDetails as $roll) {
                    $groupedData[$key]['roll_details'][] = $roll;
                }
                // dd($groupedData[$key]);
                $groupedData[$key]['liability']         = round((float)$row->liability, 2);
                $groupedData[$key]['shade_approved']    = round((float)$row->shade_approved, 2);
                $groupedData[$key]['qc']                = round((float)$row->qc, 2);
                $groupedData[$key]['stock']             = round((float)$row->stock, 2);
                $groupedData[$key]['leftover']          = round((float)$row->leftover, 2);
                $groupedData[$key]['issue']             = round((float)$row->issue, 2);
            }
        }

//         $__data = [];
// collect($groupedData)->map(function ($item) use (&$__data) {
//     $rolls = $item['roll_details'] ?? [];

//     foreach ($rolls as $roll) {
//         // Safely access properties (in case of array or object)
//         $rollArray = is_object($roll) ? (array) $roll : $roll;

//         $__data[] = [
//             'roll_no' => $rollArray['roll_no'] ?? $rollArray->roll_no ?? '',
//             'inv_yds' => $rollArray['inv_yds'] ?? $rollArray->inv_yds ?? 0,
//             'type'    => $rollArray['type'] ?? $rollArray->type ?? 0,
//         ];
//     }
// });

// // === Generate and Download CSV ===
// header('Content-Type: text/csv; charset=utf-8');
// header('Content-Disposition: attachment; filename="current-OVS-rolls-' . now()->format('Y-m-d_His') . '.csv"');

// $output = fopen('php://output', 'w');

// // Add CSV header
// fputcsv($output, ['Roll No', 'Inventory Yards', 'Type']);

// // Add data rows
// foreach ($__data as $row) {
//     fputcsv($output, [
//         $row['roll_no'],
//         $row['inv_yds'],
//         $row['type'],
//     ]);
// }

// fclose($output);
// exit(); // Stop further execution

        // collect($groupedData)->map(function ($item) {
        //     (float)$item->non_qc > 0.0 || (float)
        // });

        // $x = collect($groupedData)->sum('liability')+collect($groupedData)->sum('inprocess')+collect($groupedData)->sum('non_qc')+collect($groupedData)->sum('qc')+collect($groupedData)->sum('shade_approved')+collect($groupedData)->sum('stock')+collect($groupedData)->sum('leftover');
        // dump("sum: ". $x);
        // dd("liability: ".collect($groupedData)->sum('liability'), "inprocess: ".collect($groupedData)->sum('inprocess'), "non_qc: ".collect($groupedData)->sum('non_qc'), "qc: ".collect($groupedData)->sum('qc'),"shade approve: ".collect($groupedData)->sum('shade_approved'), "stock: ".collect($groupedData)->sum('stock'), "leftover: ".collect($groupedData)->sum('leftover'), "claim: ".collect($groupedData)->sum('claim'));

        return $groupedData;
    }

    public function getData()
    {
        return $this->_gatherData(2);
    }
}
