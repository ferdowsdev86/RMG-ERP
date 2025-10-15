<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Services\StoreInventory\MonthlyTransactionService;
use App\Models\Inventory\ReportGeneration\MonthlyTransaction;

class MonthlyFabricTransaction extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'generage:monthly-fabric-transaction';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create Monthly Closing Record of Fabrics';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $service = new MonthlyTransactionService();

        foreach ([1,2,3] as $unit) {
            $mtId = $this->_makeRecord(
                $service, 
                $unit, 
                Carbon::now()->format('Y-m'), 
                $this->_gatherData($unit)
            );

            Log::info("New Fabric Monthly Transaction: " . $mtId);
        }
    }

    /**
     * @param MonthlyTransactionService $service
     * @param int $unit
     * @param string $monthYear
     * @param array $data
     * @return int
     */
    private function _makeRecord(MonthlyTransactionService $service, int $unit, string $monthYear, array $data): int
    {
        return $service->createMonthlyTransaction(
            [
                'unit_id' => $unit,
                'type' => 1,
                'month_year' => $monthYear,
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
    private function _gatherData(int $unit): array
    {
        $groupedData = [];
        
        $remainingGreaterThenZeroChcek = true;

        $grpKey = [];

        // performing inprocess
        $data = DB::table("mbm_store_inventory.fabric_color_rolls as f")
                    ->select(
                        "f.unit_id",
                        DB::raw("COALESCE(f.order_id, f.gi_order_id) as order_id"),
                        "f.aw_clr_id as clr_id",
                        "a.id as art_id",
                        "i.id as item_id",
                        "f.unit_id as roll_unit_id",

                        // Liability fabric count
                        DB::raw("SUM(CASE WHEN f.is_liability = true THEN COALESCE(NULLIF(f.act_yds, 0), f.inv_yds) ELSE 0 END) as liability"),
                        
                        // Inprocess qty
                        DB::raw("SUM(CASE WHEN f.is_headcut = false AND f.is_liability = false AND f.roll_type IN (1, 2, 3) THEN COALESCE(NULLIF(f.act_yds, 0), f.inv_yds) ELSE 0 END) as inprocess"),
                        
                        // Inventory Non QC
                        DB::raw("SUM(CASE WHEN f.is_headcut = true AND f.is_liability = false AND f.roll_type IN (1, 2, 3) THEN COALESCE(NULLIF(f.act_yds, 0), f.inv_yds) ELSE 0 END) as non_qc"),
                        
                        // Claimed qty and roll count
                        DB::raw("SUM(CASE WHEN f.roll_type = 2 THEN COALESCE(NULLIF(f.act_yds, 0), f.inv_yds) ELSE 0 END) as claim"),
                        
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
                        $join->on(DB::raw("IF(f.order_id IS NULL, gi.mr_buyer_b_id, mo.mr_buyer_b_id)"), '=', 'bu.b_id');
                    })
                    ->leftJoin("mr_style as st", "st.stl_id", "mo.mr_style_stl_id")
                    ->leftJoin("mr_season as se", "se.se_id", "st.mr_season_se_id")
                    ->leftJoin('cm_pi_details as pid', "pid.id", "gid.cm_pi_details_id")
                    ->leftJoin('cm_pi_master as pi', "pi.id", "pid.pi_id")
                    ->whereNull('inv.qty')
                    ->whereIn('f.roll_type', [1, 2, 3]) // discard deleted, 4 => deleted
                    ->where('f.unit_id', (int) $unit)
                    ->where('gi.packing_status', 2)
                    ->where('f.inv_yds', '>', 0)
                    ->groupBy(
                        DB::raw("COALESCE(f.order_id, f.gi_order_id)"),
                        "f.aw_clr_id",
                        "a.id",
                        "i.id",
                        "f.unit_id"
                    )
                    ->get();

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

            $groupedData[$key] = [
                'issue_key'         => $_key,
                'unit_id'           => $row->unit_id,
                'roll_unit_id'      => $row->roll_unit_id,
                'item_id'           => $row->item_id,
                'order_id'          => $row->order_id,
                'art_id'            => $row->art_id,
                'clr_id'            => $row->clr_id,
                'liability'         => $row->liability,
                'inprocess'         => round((float) $row->inprocess, 2),
                'claim'             => round((float) $row->claim, 2),
                'non_qc'            => round((float) $row->non_qc, 2),
                'qc'                => (float) 0,
                'shade_approved'    => (float) 0,
                'stock'             => (float) 0,
                'leftover'          => (float) 0,
                'issue'             => 0
            ];
        }
        
        // performing inventory
        $invQuery = DB::table("mbm_store_inventory.fabric_color_rolls AS f")
                    ->select(
                        "inv.unit_id",
                        "inv.order_id",
                        "mo.order_id",
                        "inv.clr_id",
                        "a.id as art_id",
                        "i.id as item_id",
                        "inv.unit_id as roll_unit_id",
                        DB::raw("SUM(CASE WHEN f.roll_type = 2 THEN COALESCE(NULLIF(f.act_yds, 0), f.inv_yds) ELSE 0 END) as claim"),
                        
                        // Liability order fabric count
                        DB::raw("SUM(CASE WHEN f.is_liability = true THEN inv.remaining_qty ELSE 0 END) as liability"),
                        
                        DB::raw("0 as non_qc_inv"),

                        // shade approve inv qty
                        DB::raw("SUM(CASE WHEN f.is_liability = false AND inv.roll_stage = 1 AND inv.is_shade_approve = true THEN inv.remaining_qty ELSE 0 END) as shade_approved"),
                        
                        // shade not approve inv qty
                        DB::raw("SUM(CASE WHEN f.is_liability = false AND inv.roll_stage = 1 AND inv.is_shade_approve = false THEN inv.remaining_qty ELSE 0 END) as qc"),
                        
                        // Stock qty and roll count
                        DB::raw("SUM(CASE WHEN f.is_liability = false AND inv.roll_stage = 2 THEN inv.remaining_qty ELSE 0 END) as stock"),

                        // Leftover
                        DB::raw("SUM(CASE WHEN f.is_liability = false AND inv.roll_stage = 3 THEN inv.remaining_qty ELSE 0 END) as leftover"),
                        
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
                    ->leftJoin('cm_pi_master as pi', "pi.id", "pid.pi_id")
                    ->whereIn('f.roll_type', [1, 2, 3]) // [regular, claim, replace]
                    ->where("f.unit_id", $unit)
                    ->where("inv.unit_id", $unit)
                    ->whereNotNull("inv.roll")
                    ->when($remainingGreaterThenZeroChcek, function ($q) {
                        // Case TRUE: Must have remaining > 0, only stages 1,2,3
                        $q->where("inv.remaining_qty", ">", 0)
                        ->whereIn("inv.roll_stage", [1, 2, 3]);
                    }, function ($q) {
                        // Case FALSE: No remaining check, stages 1,2,3,99 allowed
                        $q->whereIn("inv.roll_stage", [1, 2, 3, 99]);
                    })
                    ->where("inv.inspection_type", 'Fabric')
                    ->where('gi.packing_status', 2);
                    
                    $invQuery = $invQuery->groupBy(
                        "inv.order_id",
                        "inv.clr_id",
                        "a.id",
                        "i.id",
                        "inv.unit_id"
                    )
                    ->get();

        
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

            if (!isset($groupedData[$key])) {
                $groupedData[$key] = [
                    'issue_key'         => $_key,
                    'unit_id'           => $row->unit_id,
                    'roll_unit_id'      => $row->roll_unit_id,
                    'item_id'           => $row->item_id,
                    'order_id'          => $row->order_id,
                    'art_id'            => $row->art_id,
                    'clr_id'            => $row->clr_id,
                    'liability'         => $row->liability,
                    'shade_approved'    => $row->shade_approved,
                    'qc'                => $row->qc,
                    'inprocess'         => (float) 0,
                    'non_qc'            => (float) 0,
                    'claim'             => (float) $row->claim,
                    'issue'             => $row->issue,
                ];
            }

            if (isset($groupedData[$key])) {
                if(!isset($groupedData[$key]['leftover'])){
                    $groupedData[$key]['leftover'] = 0;
                }
                if(!isset($groupedData[$key]['stock'])){
                    $groupedData[$key]['stock'] = 0;
                }
                
                $groupedData[$key]['liability']         = round((float)$row->liability, 2);
                $groupedData[$key]['shade_approved']    = round((float)$row->shade_approved, 2);
                $groupedData[$key]['qc']                = round((float)$row->qc, 2);
                $groupedData[$key]['stock']             += round((float)$row->stock, 2);
                $groupedData[$key]['leftover']          += round((float)$row->leftover, 2);
                $groupedData[$key]['issue']             = round((float)$row->issue, 2);
            }   
        }

        return $groupedData;
    }
}
