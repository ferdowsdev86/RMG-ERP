<?php

namespace App\Http\Controllers\Production\Reports;

use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\Production\CuttingMonitoringReportExport;

class CuttingMonitoringReportController extends Controller
{
    public function index()
    {
        $sql = "
        WITH requisition_totals AS (
            SELECT
                sr.order_id,
                srd.clr_id,
                o.order_code,
                c.clr_name,
                c.clr_addt_name,
                o.mr_style_stl_id,
                o.order_qty,
                o.order_delivery_date,
                SUM(srd.total_require_qty) AS required_fabric_yds,
                SUM(srd.total_issue_qty) AS issued_fabric_yds,
                SUM(srd.total_require_qty - srd.total_issue_qty) AS balance_yds
            FROM
                mbm_store_inventory.st_requisition sr
            LEFT JOIN mbm_store_inventory.st_requisition_details srd ON srd.requisition_id = sr.id
            LEFT JOIN cuttingedgedb.mr_material_color c ON c.clr_id = srd.clr_id
            LEFT JOIN cuttingedgedb.mr_order_entry o ON o.order_id = sr.order_id 
            WHERE
                sr.item_type = 1
            GROUP BY
                sr.order_id, srd.clr_id, o.order_code, c.clr_name, c.clr_addt_name, o.mr_style_stl_id, o.order_qty, o.order_delivery_date
        ),
        bundle_enriched AS (
            SELECT
                bs.line_id,
                bs.statement_date,
                bs.production_type,
                bsd.po_id,
                po.po_no,
                o.order_id,
                o.order_code,
                c.clr_id,
                c.clr_name,
                c.clr_addt_name,
                o.mr_style_stl_id,
                o.order_qty,
                o.order_delivery_date
            FROM
                mbm_production.bundle_statement bs
            LEFT JOIN mbm_production.bundle_statement_details bsd ON bsd.bs_id = bs.id
            LEFT JOIN cuttingedgedb.mr_purchase_order po ON po.po_id = bsd.po_id 
            LEFT JOIN cuttingedgedb.mr_order_entry o ON o.order_id = po.mr_order_entry_order_id 
            LEFT JOIN cuttingedgedb.mr_material_color c ON c.clr_id = po.clr_id 
            WHERE
                bs.production_type IS NOT NULL
                AND bs.unit_id = ?
                AND bs.line_id IS NOT NULL
                AND bs.total_qty > 0
        ";

        // Apply date filter if provided
        $startDate = request()->get('from_delivery_date');
        $endDate = request()->get('to_delivery_date');
        $dateWhere = '';
        $bindings = [request()->unit_id];
        if ($startDate && $endDate) {
            $dateWhere = " AND bs.statement_date BETWEEN ? AND ?";
            $bindings[] = $startDate;
            $bindings[] = $endDate;
        } elseif ($startDate) {
            $dateWhere = " AND bs.statement_date >= ?";
            $bindings[] = $startDate;
        } elseif ($endDate) {
            $dateWhere = " AND bs.statement_date <= ?";
            $bindings[] = $endDate;
        }
        $sql .= $dateWhere . "
        )
        SELECT
            COALESCE(h.hr_line_name, 'Unknown') AS Line,
            s.stl_no AS Style,
            CONCAT(rt.clr_name, ' - ', rt.clr_addt_name) AS Color,
            COALESCE(rt.order_qty, 0) AS `Order qty`,
            COALESCE(rt.required_fabric_yds, 0) AS `Required fabric`,
            COALESCE(rt.issued_fabric_yds, 0) AS `Issued fabric`,
            COALESCE(rt.balance_yds, 0) AS `Balance to receive`,
            '' AS Remarks,
            rt.order_delivery_date AS `Ex-factory`,
            MIN(CASE WHEN be.production_type = 3 THEN be.statement_date END) AS `S/S Input Date`,
            MIN(CASE WHEN be.production_type = 4 THEN be.statement_date END) AS `FTL Input Date`,
            MIN(CASE WHEN be.production_type = 2 THEN be.statement_date END) AS `Input start date`,
            MAX(be.statement_date) AS `Last Input date`,
            '' AS Remarks
        FROM
            bundle_enriched be
        LEFT JOIN requisition_totals rt ON rt.order_id = be.order_id AND rt.clr_id = be.clr_id
        LEFT JOIN cuttingedgedb.mr_style s ON s.stl_id = COALESCE(rt.mr_style_stl_id, be.mr_style_stl_id)
        LEFT JOIN cuttingedgedb.hr_line h ON h.hr_line_id = be.line_id
        GROUP BY
            COALESCE(h.hr_line_name, 'Unknown'), s.stl_no, rt.clr_name, rt.clr_addt_name, rt.order_qty, rt.required_fabric_yds, rt.issued_fabric_yds, rt.balance_yds, rt.order_delivery_date
        ORDER BY
            COALESCE(h.hr_line_name, 'Unknown'), s.stl_no, CONCAT(rt.clr_name, ' - ', rt.clr_addt_name)
        ";

        $data = collect(DB::select($sql, $bindings));

        if (request()->get('export')) {
            return Excel::download(new CuttingMonitoringReportExport($data), 'Cutting-monitiring-report-'.date('Y-m-d H-i-s').'.xlsx');
        }

        switch(request()->unit_id) {
            case 1:
                $unit = 'MBM';
                break;
            case 2:
                $unit = 'CEIL';
                break;
            case 3:
                $unit = 'AQL';
                break;
        }

        return [
            'title' => 'Cutting Monitoring Report',
            'unit_name' => $unit,
            'date_range' => request()->from_delivery_date . ' to ' . request()->to_delivery_date,
            'details' => $data,
        ];
    }
}