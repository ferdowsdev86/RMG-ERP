<?php

namespace App\Http\Controllers\StoreInventory;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\GroupedDataMultiSheetExport;

class AgedFabricController extends Controller
{
    public function download($days)
    {
        if (!request()->has('unit_id')) {
            abort(403);
        }

        $units = explode(',', request()->unit_id);
        $serial = 0;

        $agingDate = $days;
        if (!is_null($agingDate)) {
            $agingDate = Carbon::now()->subDays($agingDate);
        }

        // DB::enableQueryLog();
        $data = DB::table("mbm_store_inventory.fabric_color_rolls as f")
                    ->select(
                        "f.unit_id",
                        DB::raw("CASE WHEN f.unit_id = 1 THEN 'MBM' WHEN f.unit_id = 2 THEN 'CEIL' WHEN f.unit_id = 3 THEN 'AQL' ELSE '-' END as unit"),
                        DB::raw("COALESCE(f.order_id, f.gi_order_id) as order_id"),
                        // "f.order_id as f_order_id",
                        // "f.gi_order_id as gi_order_id",
                        "bu.b_id as mr_buyer_b_id",
                        "bu.b_shortname",
                        "mo.order_code as order_code",
                        "mo.order_month",
                        "mo.order_year",
                        "mo.order_qty",
                        "mo.pcd",
                        "mo.order_delivery_date as ex_factory_date",
                        DB::raw("CASE WHEN mo.prod_unit = 1 THEN 'MBM' WHEN mo.prod_unit = 2 THEN 'CEIL' WHEN mo.prod_unit = 3 THEN 'AQL' ELSE '-' END as prod_unit"),
                        "mo.order_type as order_type_id",
                        DB::raw("CASE WHEN mo.order_type = 1 THEN 'Bulk' 
                                            WHEN mo.order_type = 2 THEN 'Sample' 
                                            WHEN mo.order_type = 3 THEN 'Combine' 
                                            WHEN mo.order_type = 4 THEN 'Chemical' 
                                            WHEN mo.order_type = 5 THEN 'SMS'
                                            WHEN mo.order_type = 6 THEN 'Sample Courier'
                                            WHEN mo.order_type = 7 THEN '2nd Quality'
                                            WHEN mo.order_type = 8 THEN 'Liability'
                                            WHEN mo.order_type = 9 THEN 'Excess Quantity'
                                            WHEN mo.order_type = 10 THEN 'Replenishment'
                                            WHEN mo.order_type = 99 THEN 'Dummy'
                                            END as order_type"),
                        "st.stl_no",
                        "se.se_name as season",
                        "f.aw_clr_id as clr_id",
                        "clr.clr_name",
                        "clr.clr_addt_name",
                        "a.id as art_id",
                        "sup.sup_id",
                        "sup.sup_name",
                        "a.art_name",
                        "a.composition",
                        "a.construction",
                        "i.id as item_id",
                        "i.item_name",
                        "f.unit_id as roll_unit_id",
                        "gi.id as gi_id",
                        "gi.receive_date",
                        DB::raw("DATEDIFF(CURDATE(), gi.receive_date) AS aging"),
                        "gid.id as gi_child_id",
                        DB::raw("CASE WHEN gi.id IS NULL THEN 'N/A' ELSE 'Yes' END as gate_in"),

                        "pi.id as pi_id",
                        "pi.pi_no",
                        DB::raw("CASE WHEN pid.id IS NULL THEN 'N/A' ELSE 'Yes' END as pi"),

                        DB::raw("COUNT(CASE WHEN f.checked = 1 THEN 1 END) as checked_rolls"),

                        DB::raw("SUM(CASE WHEN f.roll_type IN (1, 2, 3) THEN COALESCE(NULLIF(f.act_yds, 0), f.inv_yds) ELSE 0 END) as receive"),

                        // Inprocess qty
                        DB::raw("SUM(CASE WHEN f.roll_type IN (1, 2, 3) THEN COALESCE(NULLIF(f.act_yds, 0), f.inv_yds) ELSE 0 END) as inprocess_qty"),
                        DB::raw("COUNT(CASE WHEN f.roll_type IN (1, 2, 3) THEN 1 END) as inprocess_rolls"),

                        // Claimed qty and roll count
                        DB::raw("SUM(CASE WHEN f.roll_type = 2 THEN COALESCE(NULLIF(f.act_yds, 0), f.inv_yds) ELSE 0 END) as claimed_qty"),
                        DB::raw("COUNT(CASE WHEN f.roll_type = 2 THEN 1 END) as claimed_rolls"),

                        // Deleted qty and roll count
                        DB::raw("SUM(CASE WHEN f.roll_type = 4 THEN COALESCE(NULLIF(f.act_yds, 0), f.inv_yds) ELSE 0 END) as deleted_qty"),
                        DB::raw("COUNT(CASE WHEN f.roll_type = 4 THEN 1 END) as deleted_rolls"),

                        // Gate-in details
                        DB::raw("GROUP_CONCAT(DISTINCT gi.id SEPARATOR ', ') as gi_ids"),
                        DB::raw("GROUP_CONCAT(DISTINCT gi.challan_no SEPARATOR ', ') as challan_no"),
                        DB::raw("GROUP_CONCAT(DISTINCT gi.gate_in_code SEPARATOR ', ') as gate_in_code"),
                        DB::raw("GROUP_CONCAT(DISTINCT gi.package SEPARATOR ', ') as package")
                    )
                    ->leftJoin("mbm_store_inventory.gate_in as gi", "gi.id", "f.gi_id")
                    ->leftJoin("mbm_store_inventory.gate_in_details as gid", "gid.id", "f.gi_child_id")
                    // ->leftJoin("mr_order_entry as mo", "mo.order_id", DB::raw("COALESCE(f.order_id, f.gi_order_id)"))
                    ->leftJoin("mr_order_entry as mo", DB::raw("COALESCE(f.order_id, f.gi_order_id)"), "=", "mo.order_id")
                    ->leftJoin("mr_cat_item as i", function ($join) {
                        $join->on(DB::raw("IF(gid.id IS NOT NULL, gid.mr_cat_item_id, f.item_id)"), '=', 'i.id');
                    })
                    ->leftJoin("mr_article as a", "a.id", "f.art_id")
                    ->leftJoin("mr_material_color as clr", "clr.clr_id", "f.aw_clr_id")
                    ->leftJoin("mbm_store_inventory.st_inventory as inv", "inv.roll", "f.roll_no")
                    // ->leftJoin("mr_supplier as sup", "sup.sup_id", "a.mr_supplier_sup_id")
                    ->leftJoin("mr_supplier as sup", function ($join) {
                        $join->on(DB::raw("IF(a.mr_supplier_sup_id IS NULL, gi.mr_supplier_id, a.mr_supplier_sup_id)"), '=', 'sup.sup_id');
                    })

                    // ->leftJoin("mr_buyer as bu", "bu.b_id", "mo.mr_buyer_b_id")
                    ->leftJoin("mr_buyer as bu", function ($join) {
                        $join->on(DB::raw("IF(f.order_id IS NULL, gi.mr_buyer_b_id, mo.mr_buyer_b_id)"), '=', 'bu.b_id');
                    })
                    ->leftJoin("mr_style as st", "st.stl_id", "mo.mr_style_stl_id")
                    ->leftJoin("mr_season as se", "se.se_id", "st.mr_season_se_id")
                    ->leftJoin('cm_pi_details as pid', "pid.id", "gid.cm_pi_details_id")
                    ->leftJoin('cm_pi_master as pi', "pi.id", "pid.pi_id")
                    ->whereNull('inv.qty')
                    ->whereIn('f.roll_type', [1, 2, 3]) // discard deleted, 4 => deleted
                    ->whereIn('f.unit_id', [1, 2, 3])
                    
                    ->when(!is_null($agingDate), function ($q) use ($agingDate) {
                        $q->where("gi.receive_date", '<', $agingDate);
                    })
                    // ->where('gi.challan_no', 39661)
                    ->where('gi.packing_status', 2)
                    ->where('f.inv_yds', '>', 0)
                    ->whereIn('f.unit_id', $units);

        $data = $data->groupBy(
                        "unit_id",
                        DB::raw("COALESCE(f.order_id, f.gi_order_id)"),
                        "bu.b_shortname",
                        "mo.order_code",
                        "st.stl_no",
                        "f.aw_clr_id",
                        "clr.clr_name",
                        "clr.clr_addt_name",
                        "sup.sup_name",
                        "a.id",
                        "a.art_name",
                        "a.composition",
                        "a.construction",
                        "i.id",
                        "i.item_name",
                        "f.unit_id"
                    )
                    ->get();
        // // dd(DB::getQueryLog());
        // dd($data);

        $groupedData = [
            1 => [],
            2 => [], 
            3 => [],
        ];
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

            $serial++;

            $groupedData[$row->unit_id][$key] = [
                'serial'                    => $serial,
                'issue_key'                 => $_key,
                'unit_id'                   => $row->unit_id,
                'unit'                      => $row->unit,
                'receive_date'              => $row->receive_date,
                'aging'                     => $row->aging,
                'roll_unit_id'              => $row->roll_unit_id,
                'gi_child_id'               => $row->gi_child_id,
                'item_id'                   => $row->item_id,
                'item_name'                 => $row->item_name,
                'mr_buyer_b_id'             => $row->mr_buyer_b_id,
                'buyer'                     => $row->b_shortname,
                'order_id'                  => $row->order_id,
                'order_code'                => $row->order_code,
                'order_month'               => $row->order_month,
                'order_year'                => $row->order_year,
                'order_qty'                 => $row->order_qty,
                'pcd'                       => $row->pcd,
                'ex_factory_date'           => $row->ex_factory_date,
                'prod_unit'                 => $row->prod_unit,
                'order_type_id'             => $row->order_type_id,
                'order_type'                => $row->order_type,
                'stl_no'                    => $row->stl_no,
                'season'                    => $row->season,
                'sup_id'                    => $row->sup_id,
                'sup_name'                  => $row->sup_name,
                'art_id'                    => $row->art_id,
                'art_name'                  => $row->art_name,
                'composition'               => $row->composition,
                'construction'              => $row->construction,
                'aw_clr_id'                 => $row->clr_id,
                'color'                     => trim("{$row->clr_name} | {$row->clr_addt_name}", ' |'),
                'gate_in'                   => $row->gate_in,
                'gi_id'                     => $row->gi_id,
                'gi_ids'                    => explode(', ', $row->gi_ids),
                'challan_no'                => $row->challan_no,
                'gate_in_code'              => $row->gate_in_code,
                'package'                   => $row->package,
                'pi'                        => $row->pi,
                'pi_id'                     => $row->pi_id,
                'pi_no'                     => $row->pi_no,
                'store_in_hand'             => round((float) $row->inprocess_qty,  2),
                'checked_rolls'             => (int) $row->checked_rolls,
                'incomplete_stock_qty'      => round((float) $row->inprocess_qty, 2),
                'inprocess_rolls'           => (int) $row->inprocess_rolls,
                'total_claimed_yds'         => round((float) $row->claimed_qty, 2),
                'total_claimed_rolls'       => (int) $row->claimed_rolls,
                'deleted_qty'               => round((float) $row->deleted_qty, 2),
                'deleted_rolls'             => (int) $row->deleted_rolls,
                'inventory_qty'             => (float) 0,
                'inventory_rolls'           => (int) 0,
                'stock_qty'                 => (float) 0,
                'stock_rolls'               => (int) 0,
                'leftover'                  => (float) 0,
                'leftover_rolls'            => (int) 0,
                'receive'                   => (float) $row->receive,
                'issue'                     => 0
            ];
        }
        // dd($groupedData);
        return Excel::download(new GroupedDataMultiSheetExport($groupedData), 'aged-fabric-data-across-mbm-group-'.Carbon::now()->format('Y-m-d').'.xlsx');
    }
}