<?php

namespace App\Http\Controllers\Production\Reports;

use App\Exports\Production\ProductionSummaryReportExport;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

class ProductionMtdReportController extends Controller 
{
    public function index()
    {
        $data = [];
        $data['units'] = unit_by_id()->whereIn('hr_unit_id', [1, 2, 3, 16])->map(function ($item) {
            return [
                'value' => $item['hr_unit_id'], 
                'label' => $item['hr_unit_short_name']
            ];
        })->values()->toArray();

        $data['buyers'] = buyer_by_id()->map(function($item) {
            return [
                'value' => $item->b_id,
                'label' => $item->b_shortname
            ];
        })->values()->toArray();

        return view('production.reports.mtd-report', compact('data'));
    }

    public function poList(Request $request)
    {
        return DB::table("mr_purchase_order")->select(["po_id as value", "po_no as label"])->where("po_no", "LIKE", "%".$request->search_text."%")->get();
    }

    public function reports(Request $request) 
    {
        $productionDate = $request->production_date;
        $unitId = $request->unit_id;

        // OPERATION: CUTTING, SEWING, WASHING, FINISHING
        $data = DB::table("daily_productions as d")
            ->select([
                "b.b_shortname as buyer",
                "s.stl_no",
                "se.se_name as season",
                "o.order_code",
                "d.po_id",
                "p.po_no",
                "p.po_ex_fty",
                DB::raw("CONCAT_WS(' | ', c.clr_name, c.clr_addt_name) as color"),
                "p.po_qty",

                DB::raw("SUM(CASE WHEN d.prod_date = '{$productionDate}' AND d.status = 'Out' AND d.mr_operation_type_id = 1 THEN d.prod_qty ELSE 0 END) as cutting_today"),
                DB::raw("SUM(CASE WHEN d.status = 'Out' AND d.mr_operation_type_id = 1 THEN d.prod_qty ELSE 0 END) as cutting_mtd"),

                DB::raw("SUM(CASE WHEN d.prod_date = '{$productionDate}' AND d.status = 'In' AND d.mr_operation_type_id = 2 THEN d.prod_qty ELSE 0 END) as sewing_in_today"),
                DB::raw("SUM(CASE WHEN d.status = 'In' AND d.mr_operation_type_id = 2 THEN d.prod_qty ELSE 0 END) as sewing_in_mtd"),

                DB::raw("SUM(CASE WHEN d.prod_date = '{$productionDate}' AND d.status = 'Out' AND d.mr_operation_type_id = 2 THEN d.prod_qty ELSE 0 END) as sewing_out_today"),
                DB::raw("SUM(CASE WHEN d.status = 'Out' AND d.mr_operation_type_id = 2 THEN d.prod_qty ELSE 0 END) as sewing_out_mtd"),

                DB::raw("SUM(CASE WHEN d.prod_date = '{$productionDate}' AND d.status = 'In' AND d.mr_operation_type_id = 9 THEN d.prod_qty ELSE 0 END) as wash_in_today"),
                DB::raw("SUM(CASE WHEN d.status = 'In' AND d.mr_operation_type_id = 9 THEN d.prod_qty ELSE 0 END) as wash_in_mtd"),

                DB::raw("SUM(CASE WHEN d.prod_date = '{$productionDate}' AND d.status = 'Out' AND d.mr_operation_type_id = 9 THEN d.prod_qty ELSE 0 END) as wash_out_today"),
                DB::raw("SUM(CASE WHEN d.status = 'Out' AND d.mr_operation_type_id = 9 THEN d.prod_qty ELSE 0 END) as wash_out_mtd"),

                DB::raw("SUM(CASE WHEN d.prod_date = '{$productionDate}' AND d.status = 'In' AND d.mr_operation_type_id = 3 THEN d.prod_qty ELSE 0 END) as finish_in_today"),
                DB::raw("SUM(CASE WHEN d.status = 'In' AND d.mr_operation_type_id = 3 THEN d.prod_qty ELSE 0 END) as finish_in_mtd"),

                DB::raw("SUM(CASE WHEN d.prod_date = '{$productionDate}' AND d.status = 'Out' AND d.mr_operation_type_id = 3 THEN d.prod_qty ELSE 0 END) as finish_out_today"),
                DB::raw("SUM(CASE WHEN d.status = 'Out' AND d.mr_operation_type_id = 3 THEN d.prod_qty ELSE 0 END) as finish_out_mtd"),
            ])
            ->leftJoin("mr_purchase_order as p", "p.po_id", "=", "d.po_id")
            ->leftJoin("mr_order_entry as o", "o.order_id", "=", "p.mr_order_entry_order_id")
            ->leftJoin("mr_style as s", "s.stl_id", "=", "o.mr_style_stl_id")
            ->leftJoin("mr_season as se", "se.se_id", "s.mr_season_se_id")
            ->leftJoin("mr_buyer as b", "b.b_id", "=", "o.mr_buyer_b_id")
            ->leftJoin("mr_material_color as c", "c.clr_id", "=", "p.clr_id")
            ->leftJoin("po_operation_closes as pcls", "pcls.po_id", "=", "d.po_id")
            ->when(!empty($request->stl_ids), function ($q) use ($request) {
                $q->whereIn("d.stl_id", $request->stl_ids);
            })
            ->when(!empty($request->order_ids), function ($q) use ($request) {
                $q->whereIn("d.order_id", $request->order_ids);
            })
            ->when(!empty($request->po_id), function ($q) use ($request) {
                $q->where("d.po_id", $request->po_id);
            })
            ->when(!empty($request->buyer_id), function ($q) use ($request) {
                $q->where("o.mr_buyer_b_id", $request->buyer_id);
            })
            // ->where(function ($sub) {
            //     $sub->whereNull("pcls.is_sewing_close")
            //         ->orWhere("pcls.is_sewing_close", "!=", true);
            // })
            // ->where(function ($sub) {
            //     $sub->whereNull("pcls.is_finishing_close")
            //         ->orWhere("pcls.is_finishing_close", "!=", true);
            // })
            // ->where("d.po_id", 59491)
            ->whereDate('p.po_ex_fty', '>=', now()->subMonth())
            ->where("d.prod_date", "<=", $productionDate)
            ->where("d.prod_unit_id", $unitId)
            ->groupBy(
                "d.po_id",
                "b.b_shortname",
                "s.stl_no",
                "o.order_code",
                "p.po_no",
                "p.po_qty",
                "c.clr_name",
                "c.clr_addt_name"
            )
            ->orderBy("b.b_shortname")
            ->orderBy("o.order_code")
            ->orderBy("p.po_no")
            ->get();

        $poIds = $data->pluck('po_id')->unique()->values()->toArray();

        DB::enableQueryLog();
        // OPERATION: SHIPMENT
        $shipmentData = DB::table("mbm_production.pr_challan_master as m")
            ->select([
                "b.b_shortname as buyer",
                "s.stl_no",
                "se.se_name as season",
                "o.order_code",
                "cc.po_id",
                "p.po_no",
                "p.po_ex_fty",
                DB::raw("CONCAT_WS(' | ', c.clr_name, c.clr_addt_name) as color"),
                "p.po_qty",

                DB::raw("SUM(CASE WHEN m.challan_date = '{$productionDate}' THEN cc.shift_qty ELSE 0 END) as shipment_today"),
                DB::raw("SUM(cc.shift_qty) as shipment_mtd")
            ])
            ->leftJoin("mbm_production.pr_challan_child as cc", "cc.pr_challan_master_id", "m.id")
            ->leftJoin("mr_purchase_order as p", "p.po_id", "cc.po_id")->leftJoin("mr_order_entry as o", "o.order_id", "=", "p.mr_order_entry_order_id")
            ->leftJoin("mr_style as s", "s.stl_id", "=", "o.mr_style_stl_id")
            ->leftJoin("mr_season as se", "se.se_id", "s.mr_season_se_id")
            ->leftJoin("mr_buyer as b", "b.b_id", "=", "o.mr_buyer_b_id")
            ->leftJoin("mr_material_color as c", "c.clr_id", "=", "p.clr_id")
            ->when(!empty($request->stl_ids), function ($q) use ($request) {
                $q->whereIn("s.stl_id", $request->stl_ids);
            })
            ->when(!empty($request->order_ids), function ($q) use ($request) {
                $q->whereIn("o.order_id", $request->order_ids);
            })
            ->when(!empty($request->po_id), function ($q) use ($request) {
                $q->where("cc.po_id", $request->po_id);
            })
            ->when(!empty($request->buyer_id), function ($q) use ($request) {
                $q->where("o.mr_buyer_b_id", $request->buyer_id);
            })
            ->whereDate('p.po_ex_fty', '>=', now()->subMonth())
            ->where("m.challan_date", ">", '2024-01-01')
            ->whereIn("cc.po_id", $poIds)
            // ->where("cc.po_id", 59491)
            // ->where("m.challan_date", "<=", $productionDate)
            // ->where("m.unit_id", $unitId)
            ->where("m.draft_status", 2)
            ->groupBy(
                "cc.po_id",
                "b.b_shortname",
                "s.stl_no",
                "o.order_code",
                "p.po_no",
                "p.po_qty",
                "c.clr_name",
                "c.clr_addt_name"
            )
            ->orderBy("b.b_shortname")
            ->orderBy("o.order_code")
            ->orderBy("p.po_no")
            ->get();

        // // dd(DB::getQueryLog());
        // dd($poIds, $shipmentData);

        $shipmentMap = $shipmentData->keyBy('po_id');

        $details = $data->map(function ($row, $index) use ($shipmentMap) {
            $shipment = $shipmentMap[$row->po_id] ?? null;
            return [
                'sl' => $index + 1,

                'buyer' => $row->buyer,
                'style' => $row->stl_no,
                'season' => $row->season,
                'order' => $row->order_code,
                'po_id' => $row->po_id,
                'po_no' => $row->po_no,
                'po_ex_fty' => $row->po_ex_fty,
                'color' => $row->color,
                'po_qty' => (float) $row->po_qty,

                'cutting_today' => (float) $row->cutting_today,
                'cutting_mtd' => (float) $row->cutting_mtd,

                'sewing_in_today' => (float) $row->sewing_in_today,
                'sewing_in_mtd' => (float) $row->sewing_in_mtd,

                'sewing_out_today' => (float) $row->sewing_out_today,
                'sewing_out_mtd' => (float) $row->sewing_out_mtd,

                'wash_in_today' => (float) $row->wash_in_today,
                'wash_in_mtd' => (float) $row->wash_in_mtd,

                'wash_out_today' => (float) $row->wash_out_today,
                'wash_out_mtd' => (float) $row->wash_out_mtd,

                'finish_in_today' => (float) $row->finish_in_today,
                'finish_in_mtd' => (float) $row->finish_in_mtd,

                'finish_out_today' => (float) $row->finish_out_today,
                'finish_out_mtd' => (float) $row->finish_out_mtd,

                'shipment_today' => (float) ($shipment->shipment_today ?? 0),
                'shipment_mtd' => (float) ($shipment->shipment_mtd ?? 0),
            ];
        })->values();

        return [
            'summary' => [
                'production_date' => $productionDate,
                'unit_id' => $unitId,

                'total_po_qty' => round($details->sum('po_qty'), 2),

                'total_cutting_today' => round($details->sum('cutting_today'), 2),
                'total_cutting_mtd' => round($details->sum('cutting_mtd'), 2),

                'total_sewing_in_today' => round($details->sum('sewing_in_today'), 2),
                'total_sewing_in_mtd' => round($details->sum('sewing_in_mtd'), 2),

                'total_sewing_out_today' => round($details->sum('sewing_out_today'), 2),
                'total_sewing_out_mtd' => round($details->sum('sewing_out_mtd'), 2),

                'total_wash_in_today' => round($details->sum('wash_in_today'), 2),
                'total_wash_in_mtd' => round($details->sum('wash_in_mtd'), 2),

                'total_wash_out_today' => round($details->sum('wash_out_today'), 2),
                'total_wash_out_mtd' => round($details->sum('wash_out_mtd'), 2),

                'total_finish_in_today' => round($details->sum('finish_in_today'), 2),
                'total_finish_in_mtd' => round($details->sum('finish_in_mtd'), 2),

                'total_finish_out_today' => round($details->sum('finish_out_today'), 2),
                'total_finish_out_mtd' => round($details->sum('finish_out_mtd'), 2),
                'total_shipment_today' => round($details->sum('shipment_today'), 2),
                'total_shipment_mtd' => round($details->sum('shipment_mtd'), 2),
            ],

            'details' => $details,
        ];
    }

    public function excelDownload(Request $request)
    {
        $data = $this->reports($request);
        
        return Excel::download(
            new ProductionSummaryReportExport($data),
            'production_summary_report.xlsx'
        );
    }
}