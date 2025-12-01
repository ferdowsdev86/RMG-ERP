<?php

namespace App\Http\Controllers\ProductionTracking;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use App\Models\Merch\PurchaseOrder;
use App\Http\Controllers\Controller;
use Rap2hpoutre\FastExcel\FastExcel;
use App\Exceptions\UserDisplayableException;
use Illuminate\Http\Resources\Json\JsonResource;

class TrackingController extends Controller
{
    public function poProductionGet()
    {
        if (request()->has('po_no') && request()->has('action') && request()->action == 'download') {
            return $this->poProductionPost(request());
        }

        return view('production.tracking.index');
    }

    public function poProductionPost(Request $request)
    {
        if (!$request->has('po_no')) {
            throw new UserDisplayableException('Please provide a PO');
        }

        if (!PurchaseOrder::where('po_no', $request->po_no)->exists()) {
            throw new UserDisplayableException('PO doesn\'t exists in the system');
        }

        $po = DB::table('mr_purchase_order as po')
                            ->select('hu.hr_unit_short_name', 'hl.hr_line_name', 'po.po_no', 'moe.order_code', 'ms.stl_no', 'mmc.clr_name', 'mmc.clr_code', 'po.po_qty', 'mo.opr_name', 'dp.prod_qty', 'dp.status', 'dp.prod_date')
                            ->join('daily_productions as dp', 'dp.po_id', 'po.po_id')
                            ->join('hr_unit as hu', 'hu.hr_unit_id', 'dp.prod_unit_id')
                            ->join('pt_sewing_daily_line_targets as pt', 'pt.id', 'dp.pt_daily_line_target_id')
                            ->join('hr_line as hl', 'hl.hr_line_id', 'pt.hr_line_id')
                            ->join('mr_operation as mo', 'mo.opr_id', 'dp.mr_operation_type_id')
                            ->join('mr_style as ms', 'ms.stl_id', 'dp.stl_id')
                            ->join('mr_material_color as mmc', 'mmc.clr_id', 'dp.clr_id')
                            ->join('mr_order_entry as moe', 'moe.order_id', 'dp.order_id')
                            ->where('po_no', $request->po_no)
                            ->orderBy('prod_date', 'desc')
                            ->get();
                            

        $type = 'web';
        if ($request->has('type')) {
            $type = request()->type;
        }
        
        switch($type) {
            case 'excel':
            case 'csv':
                return $this->_downloadResponse($po, $type);
            default:
                return $this->_webResponse($po);
        }
    }

    public function productionDataBank(Request $request)
    {
        return view('production.report.production-data-bank');
    }

    // public function productionDataBankList(Request $request)
    // {
    //     $monthInput = $request->input('month'); // "2024-11"
    //     $year  = null;
    //     $month = null;

    //     if ($monthInput) {
    //         [$year, $month] = explode('-', $monthInput);  // "2024", "11"
    //     }

    //     $unitId = $request->input('unit_id', 1);

    //     /**
    //      * 1) Get all PO header rows (main info)
    //      *    - Make sure mr_purchase_order.po_ex_fty has an index
    //      *    - Make sure mr_order_entry.unit_id has an index
    //      */
    //     $pos = DB::table('mr_purchase_order as mpo')
    //         ->selectRaw("
    //             mpo.po_id,
    //             hu.hr_unit_short_name,
    //             mpo.po_no,
    //             mpo.po_qty,
    //             mpo.po_ex_fty,
    //             moe.order_code,
    //             moe.order_qty,
    //             mb.b_name,
    //             mb.b_shortname,
    //             mc.cnt_name,
    //             mmc.clr_name,
    //             mmc.clr_addt_name,
    //             ms.se_name,
    //             mst.stl_no,
    //             mbr.br_name,
    //             CASE 
    //                 WHEN mpo.audit_status = 2 THEN 'Audit'
    //                 ELSE 'Not Audit'
    //             END AS audit_status
    //         ")
    //         ->leftJoin('mr_order_entry as moe', 'moe.order_id', '=', 'mpo.mr_order_entry_order_id')
    //         ->leftJoin('mr_buyer as mb', 'mb.b_id', '=', 'moe.mr_buyer_b_id')
    //         ->leftJoin('mr_country as mc', 'mc.cnt_id', '=', 'mpo.po_delivery_country')
    //         ->leftJoin('mr_material_color as mmc', 'mmc.clr_id', '=', 'mpo.clr_id')
    //         ->leftJoin('mr_season as ms', 'ms.se_id', '=', 'moe.mr_season_se_id')
    //         ->leftJoin('mr_style as mst', 'mst.stl_id', '=', 'moe.mr_style_stl_id')
    //         ->leftJoin('mr_brand as mbr', 'mbr.br_id', '=', 'moe.mr_brand_br_id')
    //         ->leftJoin('hr_unit as hu', 'hu.hr_unit_id', '=', 'moe.unit_id')
    //         ->where('hu.hr_unit_id', $unitId)
    //         ->when($year, function ($q) use ($year) {
    //             $q->whereYear('mpo.po_ex_fty', $year);
    //         })
    //         ->when($month, function ($q) use ($month) {
    //             $q->whereMonth('mpo.po_ex_fty', $month);
    //         })
    //         ->orderBy('mpo.po_ex_fty', 'asc')
    //         ->get();

    //     if ($pos->isEmpty()) {
    //         return response()->json([]);
    //     }

    //     $poIds = $pos->pluck('po_id')->toArray();

    //     /**
    //      * 2) Get all daily_productions + join pt_sewing_daily_line_targets (for cutting/sewing/finishing)
    //      *    - Ensure indexes: daily_productions.po_id, daily_productions.mr_operation_type_id, daily_productions.status
    //      */
    //     $productions = DB::table('daily_productions as dp')
    //         ->leftJoin('pt_sewing_daily_line_targets as psdlt', 'psdlt.id', '=', 'dp.pt_daily_line_target_id')
    //         ->leftJoin('hr_line as hl', 'hl.hr_line_id', '=', 'psdlt.hr_line_id')
    //         ->leftJoin('hr_floor as hf', 'hf.hr_floor_id', '=', 'psdlt.hr_floor_id')
    //         ->whereIn('dp.po_id', $poIds)
    //         ->select(
    //             'dp.po_id',
    //             'dp.prod_date',
    //             'dp.prod_qty',
    //             'dp.status',
    //             'dp.mr_operation_type_id',
    //             'dp.pt_daily_line_target_id',
    //             'psdlt.id as target_id',
    //             'psdlt.hr_line_id as target_line',
    //             'psdlt.hr_floor_id as target_floor',
    //             'psdlt.target_qty as target_qty',
    //             'hl.hr_line_name as target_line_name',
    //             'hf.hr_floor_name as target_floor_name'
    //         )
    //         ->orderBy('dp.po_id')
    //         ->orderBy('dp.prod_date', 'asc')
    //         ->get();

    //     // Group by po_id once
    //     $groupedByPo = $productions->groupBy('po_id');

    //     /**
    //      * 3) Get Challan data once
    //      *    - Ensure index: pr_challan_child_general.po_id, pr_challan_master.challan_date
    //      */
    //     $challans = DB::table('mbm_production.pr_challan_child as pcc')
    //         ->leftJoin('mbm_production.pr_challan_master as pcm', 'pcm.id', '=', 'pcc.pr_challan_master_id')
    //         ->whereIn('pcc.po_id', $poIds)
    //         ->select(
    //             'pcc.po_id',    
    //             'pcc.shift_qty',
    //             'pcm.challan_no',
    //             'pcm.challan_date'
    //         )
    //         ->orderBy('pcc.po_id')
    //         ->orderBy('pcm.challan_date', 'asc')
    //         ->get();

    //     $challanGroupedByPo = $challans->groupBy('po_id');

    //     $invoice = DB::table('mbmcomm.export_child_po_info as eci')
    //         ->leftJoin('mbmcomm.export_master as em', 'em.id', '=', 'eci.export_master_id')
    //         ->whereIn('eci.mr_purchase_order_id', $poIds)
    //         ->select(
    //             'eci.mr_purchase_order_id',
    //             'em.invoice_no',
    //             'em.invoice_date'
    //         )
    //         ->orderBy('eci.mr_purchase_order_id')
    //         ->orderBy('em.invoice_date', 'asc')
    //         ->get();

    //     $invoiceGroupedByPo = $invoice->groupBy('mr_purchase_order_id');
        
    //     /**
    //      * 4) Wash data – PRELOAD master info in one query to avoid N+1
    //      */

    //     // 4.1) Base wash rows grouped by po_id (child/master)
    //     $washRows = DB::table('mbm_production.pr_challan_child_general as pccg')
    //         ->leftJoin('mbm_production.pr_challan_master as pcm', 'pcm.id', '=', 'pccg.pr_challan_master_id')
    //         ->leftJoin('cuttingedgedb.mr_purchase_order as mpo', 'mpo.po_id', '=', 'pccg.po_id')
    //         ->leftJoin('cuttingedgedb.users as u', 'u.id', '=', 'pcm.created_by')
    //         ->whereIn('pccg.po_id', $poIds)
    //         ->where('pcm.wash_type', 1)
    //         ->where('pcm.challan_type', 2)
    //         ->whereDate('pcm.challan_date', '>=', '2025-10-15')
    //         ->where(function ($q) use ($unitId) {
    //             $q->where('pcm.unit_id', $unitId)
    //             ->orWhere('pcm.to_unit_id', $unitId);
    //         })
    //         ->selectRaw("
    //             pccg.po_id,
    //             pccg.po_no,
    //             pccg.order_code,
    //             pccg.stl_no,
    //             pccg.clr_name,
    //             pccg.received_qty as prod_qty,
    //             pcm.challan_no,
    //             pcm.challan_date as prod_date,
    //             pcm.unit_id,
    //             pcm.created_at,
    //             pcm.to_unit_id,
    //             u.name,
    //             'G-FLOOR' AS floor_name,
    //             'WS' AS line_name,
    //             SUM(pccg.received_qty) AS total_received_qty,
    //             mpo.wash_receive_qty,
    //             mpo.wash_delivery_qty,
    //             CASE 
    //                 WHEN pcm.unit_id = ? THEN 'IN'
    //                 WHEN pcm.to_unit_id = ? THEN 'OUT'
    //                 ELSE 'OTHER'
    //             END AS status
    //         ", [$unitId, $unitId])
    //         ->groupBy(
    //             'pccg.po_id',
    //             'pccg.po_no',
    //             'pccg.order_code',
    //             'pccg.stl_no',
    //             'pccg.clr_name',
    //             'pcm.challan_no',
    //             'pcm.challan_date',
    //             'pcm.unit_id',
    //             'pcm.created_at',
    //             'pcm.to_unit_id',
    //             'u.name',
    //             'mpo.wash_receive_qty',
    //             'mpo.wash_delivery_qty'
    //         )
    //         ->orderBy('pccg.po_id')
    //         ->orderBy('pcm.challan_no')
    //         ->get();

    //     // Group wash rows by po_id once
    //     $washByPo = [];
    //     foreach ($washRows as $row) {
    //         $poId = $row->po_id;
    //         if (!isset($washByPo[$poId])) {
    //             $washByPo[$poId] = [
    //                 'rows'             => [],
    //                 'wash_receive_qty' => $row->wash_receive_qty,
    //                 'wash_delivery_qty'=> $row->wash_delivery_qty,
    //                 'po_no'            => $row->po_no,
    //                 'order_code'       => $row->order_code,
    //                 'stl_no'           => $row->stl_no,
    //                 'clr_name'         => $row->clr_name,
    //             ];
    //         }
    //         $washByPo[$poId]['rows'][] = $row;
    //     }

    //     // 4.2) Preload mr_purchase_order + style/color for ALL po_ids in one go
    //     $washMasterInfos = DB::table('cuttingedgedb.mr_purchase_order as mpo')
    //         ->leftJoin('cuttingedgedb.mr_order_entry as moe', 'moe.order_id', '=', 'mpo.mr_order_entry_order_id')
    //         ->leftJoin('cuttingedgedb.mr_style as ms', 'moe.mr_style_stl_id', '=', 'ms.stl_id')
    //         ->leftJoin('cuttingedgedb.mr_style_color as msc', 'ms.stl_id', '=', 'msc.stl_id')
    //         ->leftJoin('cuttingedgedb.mr_material_color as mmc', 'mmc.clr_id', '=', 'msc.clr_id')
    //         ->whereIn('mpo.po_id', $poIds)
    //         ->select(
    //             'mpo.po_id',
    //             'mpo.po_no',
    //             'mpo.wash_receive_qty',
    //             'mpo.wash_delivery_qty',
    //             'moe.order_code',
    //             'ms.stl_no',
    //             'mmc.clr_name'
    //         )
    //         ->get()
    //         ->keyBy('po_id');

    //     /**
    //      * 4.3) Build final wash IN/OUT per PO (using preloaded arrays)
    //      */
    //     $finalWash = [];

    //     foreach ($poIds as $po_id) {
    //         $grouped = [
    //             'IN'  => ['values' => [], 'total' => 0],
    //             'OUT' => ['values' => [], 'total' => 0],
    //         ];

    //         $total_in_received_qty_all  = 0;
    //         $total_out_received_qty_all = 0;
    //         $has_in  = false;
    //         $has_out = false;

    //         $po_no            = null;
    //         $order_code       = null;
    //         $stl_no           = null;
    //         $clr_name         = null;
    //         $wash_receive_qty = null;
    //         $wash_delivery_qty= null;

    //         if (isset($washByPo[$po_id])) {
    //             $info = $washByPo[$po_id];

    //             $po_no            = $info['po_no'];
    //             $order_code       = $info['order_code'];
    //             $stl_no           = $info['stl_no'];
    //             $clr_name         = $info['clr_name'];
    //             $wash_receive_qty = $info['wash_receive_qty'];
    //             $wash_delivery_qty= $info['wash_delivery_qty'];

    //             foreach ($info['rows'] as $row) {
    //                 if ($row->status === 'IN') {
    //                     $grouped['IN']['values'][] = $row;
    //                     $total_in_received_qty_all += $row->total_received_qty;
    //                     $has_in = true;
    //                 } elseif ($row->status === 'OUT') {
    //                     $grouped['OUT']['values'][] = $row;
    //                     $total_out_received_qty_all += $row->total_received_qty;
    //                     $has_out = true;
    //                 }
    //             }
    //         }

    //         // compute balance per PO
    //         $total_in  = $has_in  ? ($wash_receive_qty  - $total_in_received_qty_all)  : null;
    //         $total_out = $has_out ? ($wash_delivery_qty - $total_out_received_qty_all) : null;

    //         $po_info = $washMasterInfos->get($po_id);

    //         if ((!$has_in && !$has_out) || !isset($washByPo[$po_id])) {
    //             // No wash rows -> create from master
    //             if ($po_info) {
    //                 // IN row
    //                 $grouped['IN']['values'][] = (object)[
    //                     'po_no'            => $po_info->po_no,
    //                     'order_code'       => $po_info->order_code,
    //                     'stl_no'           => $po_info->stl_no,
    //                     'clr_name'         => $po_info->clr_name,
    //                     'wash_receive_qty' => $po_info->wash_receive_qty,
    //                     'prod_qty'         => $po_info->wash_receive_qty,
    //                     'prod_date'        => '2025-10-14',
    //                     'status'           => 'IN',
    //                     'floor_name'       => 'G-FLOOR',
    //                     'line_name'        => 'WS',
    //                     'name'             => $unitId == 1 ? 'KAMRAN HOSEN' : 'DELOWAR HOSSAIN (SHAJIBE)',
    //                     'created_at'       => '2025-10-14',
    //                 ];
    //                 $grouped['IN']['total'] = $po_info->wash_receive_qty;

    //                 // OUT row
    //                 $grouped['OUT']['values'][] = (object)[
    //                     'po_no'             => $po_info->po_no,
    //                     'order_code'        => $po_info->order_code,
    //                     'stl_no'            => $po_info->stl_no,
    //                     'clr_name'          => $po_info->clr_name,
    //                     'wash_delivery_qty' => $po_info->wash_delivery_qty,
    //                     'prod_qty'          => $po_info->wash_delivery_qty,
    //                     'prod_date'         => '2025-10-14',
    //                     'status'            => 'OUT',
    //                     'floor_name'        => 'G-FLOOR',
    //                     'line_name'         => 'WS',
    //                     'name'              => $unitId == 1 ? 'DELOWAR HOSSAIN (SHAJIBE)' : 'KAMRAN HOSEN',
    //                     'created_at'        => '2025-10-14',
    //                 ];
    //                 $grouped['OUT']['total'] = $po_info->wash_delivery_qty;
    //             }
    //         } else {
    //             // IN logic
    //             if ($total_in === null) {
    //                 $grouped['IN']['values'][] = (object)[
    //                     'po_no'            => $po_no,
    //                     'order_code'       => $order_code,
    //                     'stl_no'           => $stl_no,
    //                     'clr_name'         => $clr_name,
    //                     'wash_receive_qty' => $wash_receive_qty,
    //                     'prod_qty'         => $wash_receive_qty,
    //                     'prod_date'        => '2025-10-14',
    //                     'status'           => 'IN',
    //                     'floor_name'       => 'G-FLOOR',
    //                     'line_name'        => 'WS',
    //                     'name'             => $unitId == 1 ? 'KAMRAN HOSEN' : 'DELOWAR HOSSAIN (SHAJIBE)',
    //                     'created_at'       => '2025-10-14',
    //                 ];
    //                 $grouped['IN']['total'] = $wash_receive_qty;
    //             } else {
    //                 $grouped['IN']['values'][] = (object)[
    //                     'po_no'            => $po_no,
    //                     'order_code'       => $order_code,
    //                     'stl_no'           => $stl_no,
    //                     'clr_name'         => $clr_name,
    //                     'wash_receive_qty' => $wash_receive_qty,
    //                     'prod_qty'         => $total_in,
    //                     'prod_date'        => '2025-10-14',
    //                     'status'           => 'IN',
    //                     'floor_name'       => 'G-FLOOR',
    //                     'line_name'        => 'WS',
    //                     'name'             => $unitId == 1 ? 'KAMRAN HOSEN' : 'DELOWAR HOSSAIN (SHAJIBE)',
    //                     'created_at'       => '2025-10-14',
    //                 ];
    //                 $grouped['IN']['total'] = $total_in + $total_in_received_qty_all;
    //             }

    //             // OUT logic
    //             if ($has_out && $total_out !== null) {
    //                 $grouped['OUT']['values'][] = (object)[
    //                     'po_no'             => $po_no,
    //                     'order_code'        => $order_code,
    //                     'stl_no'            => $stl_no,
    //                     'clr_name'          => $clr_name,
    //                     'wash_delivery_qty' => $wash_delivery_qty,
    //                     'prod_qty'          => $total_out,
    //                     'prod_date'         => '2025-10-14',
    //                     'status'            => 'OUT',
    //                     'floor_name'        => 'G-FLOOR',
    //                     'line_name'         => 'WS',
    //                     'name'              => $unitId == 1 ? 'DELOWAR HOSSAIN (SHAJIBE)' : 'KAMRAN HOSEN',
    //                     'created_at'        => '2025-10-14',
    //                 ];
    //                 $grouped['OUT']['total'] = $total_out + $total_out_received_qty_all;
    //             }
    //         }

    //         $finalWash[$po_id] = $grouped;
    //     }

    //     /**
    //      * Helper: normalize status
    //      */
    //     $normalizeStatus = function ($status) {
    //         $s = strtolower((string) $status);
    //         if (in_array($s, ['1', 'in', 'true', 'entered'], true)) {
    //             return 'in';
    //         }
    //         if (in_array($s, ['2', 'out', 'false', 'exited'], true)) {
    //             return 'out';
    //         }
    //         return $s;
    //     };

    //     /**
    //      * Helper: map rows with pt details
    //      */
    //     $mapRowWithPt = function ($row) {
    //         return [
    //             'prod_date'  => $row->prod_date ?? null,
    //             'prod_qty'   => $row->prod_qty ?? null,
    //             'status'     => $row->status ?? null,
    //             'pt_details' => [
    //                 [
    //                     'pt_daily_line_target_id' => $row->pt_daily_line_target_id ?? null,
    //                     'target_id'               => $row->target_id ?? null,
    //                     'target_line'             => $row->target_line ?? null,
    //                     'target_line_name'        => $row->target_line_name ?? null,
    //                     'target_floor'            => $row->target_floor ?? null,
    //                     'target_floor_name'       => $row->target_floor_name ?? null,
    //                     'target_qty'              => $row->target_qty ?? null,
    //                     'prod_date'               => $row->prod_date ?? null,
    //                     'prod_qty'                => $row->prod_qty ?? null,
    //                 ]
    //             ]
    //         ];
    //     };

    //     /**
    //      * 5) Build final structure
    //      */
    //     $result = $pos->map(function ($po) use ($groupedByPo, $normalizeStatus, $mapRowWithPt, $challanGroupedByPo, $finalWash, $invoiceGroupedByPo) {
    //         $poProductions = $groupedByPo->get($po->po_id, collect());
    //         $poFinalWash   = $finalWash[$po->po_id] ?? ['IN' => ['values' => [], 'total' => 0], 'OUT' => ['values' => [], 'total' => 0]];

    //         // filter helper for operation type + status
    //         $filterByOpAndStatus = function ($opType, $wantedStatus) use ($poProductions, $normalizeStatus) {
    //             return $poProductions
    //                 ->filter(function ($r) use ($opType, $wantedStatus, $normalizeStatus) {
    //                     $opCheck = (int) ($r->mr_operation_type_id ?? 0) === (int) $opType;
    //                     $stat    = $normalizeStatus($r->status ?? '');
    //                     return $opCheck && $stat === $wantedStatus;
    //                 })
    //                 ->values();
    //         };

    //         // Cutting
    //         $cuttingInRows  = $filterByOpAndStatus(1, 'in');
    //         $cuttingOutRows = $filterByOpAndStatus(1, 'out');

    //         // Sewing
    //         $sewingInRows  = $filterByOpAndStatus(2, 'in');
    //         $sewingOutRows = $filterByOpAndStatus(2, 'out');

    //         // Finishing
    //         $finishingInRows  = $filterByOpAndStatus(3, 'in');
    //         $finishingOutRows = $filterByOpAndStatus(3, 'out');

    //         return [
    //             'po_id'              => (string) $po->po_id,
    //             'hr_unit_short_name' => $po->hr_unit_short_name,
    //             'po_no'              => $po->po_no,
    //             'po_qty'             => (string) $po->po_qty,
    //             'po_ex_fty'          => $po->po_ex_fty,
    //             'order_code'         => $po->order_code,
    //             'order_qty'          => (string) $po->order_qty,
    //             'b_name'             => $po->b_name,
    //             'b_shortname'        => $po->b_shortname,
    //             'cnt_name'           => $po->cnt_name,
    //             'clr_name'           => $po->clr_name,
    //             'clr_addt_name'      => $po->clr_addt_name,
    //             'se_name'            => $po->se_name,
    //             'stl_no'             => $po->stl_no,
    //             'br_name'            => $po->br_name,
    //             'audit_status'       => $po->audit_status,

    //             'cutting_in'    => $cuttingInRows->map($mapRowWithPt)->values(),
    //             'cutting_out'   => $cuttingOutRows->map($mapRowWithPt)->values(),
    //             'sewing_in'     => $sewingInRows->map($mapRowWithPt)->values(),
    //             'sewing_out'    => $sewingOutRows->map($mapRowWithPt)->values(),
    //             'finishing_in'  => $finishingInRows->map($mapRowWithPt)->values(),
    //             'finishing_out' => $finishingOutRows->map($mapRowWithPt)->values(),
    //             'challan'       => $challanGroupedByPo->get($po->po_id, collect()),
    //             'wash_in'       => $poFinalWash['IN'],
    //             'wash_out'      => $poFinalWash['OUT'],
    //             'invoice'       => $invoiceGroupedByPo->get($po->po_id, collect())
    //         ];
    //     });

    //     return response()->json($result);
    // }

    // public function productionDataBankList(Request $request)
    // {
    //     $fromDate = $request->input('from_date');   // e.g. "2025-11-01"
    //     $toDate   = $request->input('to_date');     // e.g. "2025-11-30"
    //     $unitId   = $request->input('unit_id', 1);

    //     // Basic validation – make sure at least from/to are present
    //     if (!$fromDate || !$toDate) {
    //         return response()->json([
    //             'status'  => 'error',
    //             'message' => 'from_date and to_date are required',
    //         ], 422);
    //     }

    //     /**
    //      * 1) Get all PO header rows (main info)
    //      */
    //     $pos = DB::table('mr_purchase_order as mpo')
    //         ->selectRaw("
    //             mpo.po_id,
    //             hu.hr_unit_short_name,
    //             mpo.po_no,
    //             mpo.po_qty,
    //             mpo.po_ex_fty,
    //             moe.order_code,
    //             moe.order_qty,
    //             mb.b_name,
    //             mb.b_shortname,
    //             mc.cnt_name,
    //             mmc.clr_name,
    //             mmc.clr_addt_name,
    //             ms.se_name,
    //             mst.stl_no,
    //             mbr.br_name,
    //             CASE 
    //                 WHEN mpo.audit_status = 2 THEN 'Audit'
    //                 ELSE 'Not Audit'
    //             END AS audit_status
    //         ")
    //         ->leftJoin('mr_order_entry as moe', 'moe.order_id', '=', 'mpo.mr_order_entry_order_id')
    //         ->leftJoin('mr_buyer as mb', 'mb.b_id', '=', 'moe.mr_buyer_b_id')
    //         ->leftJoin('mr_country as mc', 'mc.cnt_id', '=', 'mpo.po_delivery_country')
    //         ->leftJoin('mr_material_color as mmc', 'mmc.clr_id', '=', 'mpo.clr_id')
    //         ->leftJoin('mr_season as ms', 'ms.se_id', '=', 'moe.mr_season_se_id')
    //         ->leftJoin('mr_style as mst', 'mst.stl_id', '=', 'moe.mr_style_stl_id')
    //         ->leftJoin('mr_brand as mbr', 'mbr.br_id', '=', 'moe.mr_brand_br_id')
    //         ->leftJoin('hr_unit as hu', 'hu.hr_unit_id', '=', 'moe.unit_id')
    //         ->where('hu.hr_unit_id', $unitId)
    //         ->whereDate('mpo.po_ex_fty', '>=', $fromDate)
    //         ->whereDate('mpo.po_ex_fty', '<=', $toDate)
    //         ->orderBy('mpo.po_ex_fty', 'asc')
    //         ->get();

    //     if ($pos->isEmpty()) {
    //         return response()->json([]);
    //     }

    //     $poIds = $pos->pluck('po_id')->toArray();

    //     // dd($poIds);

    //     /**
    //      * 2) daily_productions within date range
    //      */
    //     $productions = DB::table('daily_productions as dp')
    //         ->leftJoin('pt_sewing_daily_line_targets as psdlt', 'psdlt.id', '=', 'dp.pt_daily_line_target_id')
    //         ->leftJoin('hr_line as hl', 'hl.hr_line_id', '=', 'psdlt.hr_line_id')
    //         ->leftJoin('hr_floor as hf', 'hf.hr_floor_id', '=', 'psdlt.hr_floor_id')
    //         ->where('dp.prod_unit_id', $unitId)
    //         ->whereDate('dp.prod_date', '>=', $fromDate)
    //         ->whereDate('dp.prod_date', '<=', $toDate)
    //         ->select(
    //             'dp.po_id',
    //             'dp.prod_date',
    //             'dp.prod_qty',
    //             'dp.status',
    //             'dp.mr_operation_type_id',
    //             'dp.pt_daily_line_target_id',
    //             'psdlt.id as target_id',
    //             'psdlt.hr_line_id as target_line',
    //             'psdlt.hr_floor_id as target_floor',
    //             'psdlt.target_qty as target_qty',
    //             'hl.hr_line_name as target_line_name',
    //             'hf.hr_floor_name as target_floor_name'
    //         )
    //         ->orderBy('dp.po_id')
    //         ->orderBy('dp.prod_date', 'asc')
    //         ->get();

    //     $groupedByPo = $productions->groupBy('po_id');

    //     /**
    //      * 3) Challan data within date range
    //      */
    //     $challans = DB::table('mbm_production.pr_challan_child as pcc')
    //         ->leftJoin('mbm_production.pr_challan_master as pcm', 'pcm.id', '=', 'pcc.pr_challan_master_id')
    //         ->whereIn('pcc.po_id', $poIds)
    //         ->select(
    //             'pcc.po_id',    
    //             'pcc.shift_qty',
    //             'pcm.challan_no',
    //             'pcm.challan_date'
    //         )
    //         ->orderBy('pcc.po_id')
    //         ->orderBy('pcm.challan_date', 'asc')
    //         ->get();

    //     $challanGroupedByPo = $challans->groupBy('po_id');

    //     /**
    //      * Invoice data – usually not date-filtered by prod date, but you can
    //      * add whereDate if you want to restrict by invoice_date range.
    //      */
    //     $invoice = DB::table('mbmcomm.export_child_po_info as eci')
    //         ->leftJoin('mbmcomm.export_master as em', 'em.id', '=', 'eci.export_master_id')
    //         ->whereIn('eci.mr_purchase_order_id', $poIds)
    //         ->select(
    //             'eci.mr_purchase_order_id',
    //             'em.invoice_no',
    //             'em.invoice_date'
    //         )
    //         ->orderBy('eci.mr_purchase_order_id')
    //         ->orderBy('em.invoice_date', 'asc')
    //         ->get();

    //     $invoiceGroupedByPo = $invoice->groupBy('mr_purchase_order_id');
        
    //     /**
    //      * 4) Wash data – filter by challan_date RANGE + unit
    //      */

    //     $washRows = DB::table('mbm_production.pr_challan_child_general as pccg')
    //         ->leftJoin('mbm_production.pr_challan_master as pcm', 'pcm.id', '=', 'pccg.pr_challan_master_id')
    //         ->leftJoin('cuttingedgedb.mr_purchase_order as mpo', 'mpo.po_id', '=', 'pccg.po_id')
    //         ->leftJoin('cuttingedgedb.users as u', 'u.id', '=', 'pcm.created_by')
    //         ->whereIn('pccg.po_id', $poIds)
    //         ->where('pcm.wash_type', 1)
    //         ->where('pcm.challan_type', 2)
    //         ->where(function ($q) use ($unitId) {
    //             $q->where('pcm.unit_id', $unitId)
    //             ->orWhere('pcm.to_unit_id', $unitId);
    //         })
    //         ->selectRaw("
    //             pccg.po_id,
    //             pccg.po_no,
    //             pccg.order_code,
    //             pccg.stl_no,
    //             pccg.clr_name,
    //             pccg.received_qty as prod_qty,
    //             pcm.challan_no,
    //             pcm.challan_date as prod_date,
    //             pcm.unit_id,
    //             pcm.created_at,
    //             pcm.to_unit_id,
    //             u.name,
    //             'G-FLOOR' AS floor_name,
    //             'WS' AS line_name,
    //             SUM(pccg.received_qty) AS total_received_qty,
    //             mpo.wash_receive_qty,
    //             mpo.wash_delivery_qty,
    //             CASE 
    //                 WHEN pcm.unit_id = ? THEN 'IN'
    //                 WHEN pcm.to_unit_id = ? THEN 'OUT'
    //                 ELSE 'OTHER'
    //             END AS status
    //         ", [$unitId, $unitId])
    //         ->groupBy(
    //             'pccg.po_id',
    //             'pccg.po_no',
    //             'pccg.order_code',
    //             'pccg.stl_no',
    //             'pccg.clr_name',
    //             'pcm.challan_no',
    //             'pcm.challan_date',
    //             'pcm.unit_id',
    //             'pcm.created_at',
    //             'pcm.to_unit_id',
    //             'u.name',
    //             'mpo.wash_receive_qty',
    //             'mpo.wash_delivery_qty'
    //         )
    //         ->orderBy('pccg.po_id')
    //         ->orderBy('pcm.challan_no')
    //         ->get();

    //     $washByPo = [];
    //     foreach ($washRows as $row) {
    //         $poId = $row->po_id;
    //         if (!isset($washByPo[$poId])) {
    //             $washByPo[$poId] = [
    //                 'rows'             => [],
    //                 'wash_receive_qty' => $row->wash_receive_qty,
    //                 'wash_delivery_qty'=> $row->wash_delivery_qty,
    //                 'po_no'            => $row->po_no,
    //                 'order_code'       => $row->order_code,
    //                 'stl_no'           => $row->stl_no,
    //                 'clr_name'         => $row->clr_name,
    //             ];
    //         }
    //         $washByPo[$poId]['rows'][] = $row;
    //     }

    //     // 4.2) Preload mr_purchase_order + style/color for ALL po_ids
    //     $washMasterInfos = DB::table('cuttingedgedb.mr_purchase_order as mpo')
    //         ->leftJoin('cuttingedgedb.mr_order_entry as moe', 'moe.order_id', '=', 'mpo.mr_order_entry_order_id')
    //         ->leftJoin('cuttingedgedb.mr_style as ms', 'moe.mr_style_stl_id', '=', 'ms.stl_id')
    //         ->leftJoin('cuttingedgedb.mr_style_color as msc', 'ms.stl_id', '=', 'msc.stl_id')
    //         ->leftJoin('cuttingedgedb.mr_material_color as mmc', 'mmc.clr_id', '=', 'msc.clr_id')
    //         ->whereIn('mpo.po_id', $poIds)
    //         ->select(
    //             'mpo.po_id',
    //             'mpo.po_no',
    //             'mpo.wash_receive_qty',
    //             'mpo.wash_delivery_qty',
    //             'moe.order_code',
    //             'ms.stl_no',
    //             'mmc.clr_name'
    //         )
    //         ->get()
    //         ->keyBy('po_id');

    //     /**
    //      * 4.3) Build final wash IN/OUT per PO (same logic as your code)
    //      */
    //     $finalWash = [];

    //     foreach ($poIds as $po_id) {
    //         $grouped = [
    //             'IN'  => ['values' => [], 'total' => 0],
    //             'OUT' => ['values' => [], 'total' => 0],
    //         ];

    //         $total_in_received_qty_all  = 0;
    //         $total_out_received_qty_all = 0;
    //         $has_in  = false;
    //         $has_out = false;

    //         $po_no            = null;
    //         $order_code       = null;
    //         $stl_no           = null;
    //         $clr_name         = null;
    //         $wash_receive_qty = null;
    //         $wash_delivery_qty= null;

    //         if (isset($washByPo[$po_id])) {
    //             $info = $washByPo[$po_id];

    //             $po_no            = $info['po_no'];
    //             $order_code       = $info['order_code'];
    //             $stl_no           = $info['stl_no'];
    //             $clr_name         = $info['clr_name'];
    //             $wash_receive_qty = $info['wash_receive_qty'];
    //             $wash_delivery_qty= $info['wash_delivery_qty'];

    //             foreach ($info['rows'] as $row) {
    //                 if ($row->status === 'IN') {
    //                     $grouped['IN']['values'][] = $row;
    //                     $total_in_received_qty_all += $row->total_received_qty;
    //                     $has_in = true;
    //                 } elseif ($row->status === 'OUT') {
    //                     $grouped['OUT']['values'][] = $row;
    //                     $total_out_received_qty_all += $row->total_received_qty;
    //                     $has_out = true;
    //                 }
    //             }
    //         }

    //         // compute balance per PO
    //         $total_in  = $has_in  ? ($wash_receive_qty  - $total_in_received_qty_all)  : null;
    //         $total_out = $has_out ? ($wash_delivery_qty - $total_out_received_qty_all) : null;

    //         $po_info = $washMasterInfos->get($po_id);

    //         if ((!$has_in && !$has_out) || !isset($washByPo[$po_id])) {
    //             // No wash rows -> create from master
    //             if ($po_info) {
    //                 // IN row
    //                 $grouped['IN']['values'][] = (object)[
    //                     'po_no'            => $po_info->po_no,
    //                     'order_code'       => $po_info->order_code,
    //                     'stl_no'           => $po_info->stl_no,
    //                     'clr_name'         => $po_info->clr_name,
    //                     'wash_receive_qty' => $po_info->wash_receive_qty,
    //                     'prod_qty'         => $po_info->wash_receive_qty,
    //                     'prod_date'         => '2025-10-14',
    //                     'status'           => 'IN',
    //                     'floor_name'       => 'G-FLOOR',
    //                     'line_name'        => 'WS',
    //                     'name'             => $unitId == 1 ? 'KAMRAN HOSEN' : 'DELOWAR HOSSAIN (SHAJIBE)',
    //                     'created_at'        => '2025-10-14',
    //                 ];
    //                 $grouped['IN']['total'] = $po_info->wash_receive_qty;

    //                 // OUT row
    //                 $grouped['OUT']['values'][] = (object)[
    //                     'po_no'             => $po_info->po_no,
    //                     'order_code'        => $po_info->order_code,
    //                     'stl_no'            => $po_info->stl_no,
    //                     'clr_name'          => $po_info->clr_name,
    //                     'wash_delivery_qty' => $po_info->wash_delivery_qty,
    //                     'prod_qty'          => $po_info->wash_delivery_qty,
    //                     'prod_date'         => '2025-10-14',
    //                     'status'            => 'OUT',
    //                     'floor_name'        => 'G-FLOOR',
    //                     'line_name'         => 'WS',
    //                     'name'              => $unitId == 1 ? 'DELOWAR HOSSAIN (SHAJIBE)' : 'KAMRAN HOSEN',
    //                     'created_at'        => '2025-10-14',
    //                 ];
    //                 $grouped['OUT']['total'] = $po_info->wash_delivery_qty;
    //             }
    //         } else {
    //             // IN logic
    //             if ($total_in === null) {
    //                 $grouped['IN']['values'][] = (object)[
    //                     'po_no'            => $po_no,
    //                     'order_code'       => $order_code,
    //                     'stl_no'           => $stl_no,
    //                     'clr_name'         => $clr_name,
    //                     'wash_receive_qty' => $wash_receive_qty,
    //                     'prod_qty'         => $wash_receive_qty,
    //                     'created_at'        => '2025-10-14',
    //                     'status'           => 'IN',
    //                     'floor_name'       => 'G-FLOOR',
    //                     'line_name'        => 'WS',
    //                     'name'             => $unitId == 1 ? 'KAMRAN HOSEN' : 'DELOWAR HOSSAIN (SHAJIBE)',
    //                     'created_at'        => '2025-10-14',
    //                 ];
    //                 $grouped['IN']['total'] = $wash_receive_qty;
    //             } else {
    //                 $grouped['IN']['values'][] = (object)[
    //                     'po_no'            => $po_no,
    //                     'order_code'       => $order_code,
    //                     'stl_no'           => $stl_no,
    //                     'clr_name'         => $clr_name,
    //                     'wash_receive_qty' => $wash_receive_qty,
    //                     'prod_qty'         => $total_in,
    //                     'created_at'        => '2025-10-14',
    //                     'status'           => 'IN',
    //                     'floor_name'       => 'G-FLOOR',
    //                     'line_name'        => 'WS',
    //                     'name'             => $unitId == 1 ? 'KAMRAN HOSEN' : 'DELOWAR HOSSAIN (SHAJIBE)',
    //                     'created_at'        => '2025-10-14',
    //                 ];
    //                 $grouped['IN']['total'] = $total_in + $total_in_received_qty_all;
    //             }

    //             // OUT logic
    //             if ($has_out && $total_out !== null) {
    //                 $grouped['OUT']['values'][] = (object)[
    //                     'po_no'             => $po_no,
    //                     'order_code'        => $order_code,
    //                     'stl_no'            => $stl_no,
    //                     'clr_name'          => $clr_name,
    //                     'wash_delivery_qty' => $wash_delivery_qty,
    //                     'prod_qty'          => $total_out,
    //                     'created_at'        => '2025-10-14',
    //                     'status'            => 'OUT',
    //                     'floor_name'        => 'G-FLOOR',
    //                     'line_name'         => 'WS',
    //                     'name'              => $unitId == 1 ? 'DELOWAR HOSSAIN (SHAJIBE)' : 'KAMRAN HOSEN',
    //                     'created_at'        => '2025-10-14',
    //                 ];
    //                 $grouped['OUT']['total'] = $total_out + $total_out_received_qty_all;
    //             }
    //         }

    //         $finalWash[$po_id] = $grouped;
    //     }

    //     // Helper: normalize status
    //     $normalizeStatus = function ($status) {
    //         $s = strtolower((string) $status);
    //         if (in_array($s, ['1', 'in', 'true', 'entered'], true)) {
    //             return 'in';
    //         }
    //         if (in_array($s, ['2', 'out', 'false', 'exited'], true)) {
    //             return 'out';
    //         }
    //         return $s;
    //     };

    //     // Helper: map rows with pt details
    //     $mapRowWithPt = function ($row) {
    //         return [
    //             'prod_date'  => $row->prod_date ?? null,
    //             'prod_qty'   => $row->prod_qty ?? null,
    //             'status'     => $row->status ?? null,
    //             'pt_details' => [
    //                 [
    //                     'pt_daily_line_target_id' => $row->pt_daily_line_target_id ?? null,
    //                     'target_id'               => $row->target_id ?? null,
    //                     'target_line'             => $row->target_line ?? null,
    //                     'target_line_name'        => $row->target_line_name ?? null,
    //                     'target_floor'            => $row->target_floor ?? null,
    //                     'target_floor_name'       => $row->target_floor_name ?? null,
    //                     'target_qty'              => $row->target_qty ?? null,
    //                     'prod_date'               => $row->prod_date ?? null,
    //                     'prod_qty'                => $row->prod_qty ?? null,
    //                 ]
    //             ]
    //         ];
    //     };

    //     /**
    //      * 5) Build final structure
    //      */
    //     $result = $pos->map(function ($po) use ($groupedByPo, $normalizeStatus, $mapRowWithPt, $challanGroupedByPo, $finalWash, $invoiceGroupedByPo) {
    //         $poProductions = $groupedByPo->get($po->po_id, collect());
    //         $poFinalWash   = $finalWash[$po->po_id] ?? ['IN' => ['values' => [], 'total' => 0], 'OUT' => ['values' => [], 'total' => 0]];

    //         // filter helper for operation type + status
    //         $filterByOpAndStatus = function ($opType, $wantedStatus) use ($poProductions, $normalizeStatus) {
    //             return $poProductions
    //                 ->filter(function ($r) use ($opType, $wantedStatus, $normalizeStatus) {
    //                     $opCheck = (int) ($r->mr_operation_type_id ?? 0) === (int) $opType;
    //                     $stat    = $normalizeStatus($r->status ?? '');
    //                     return $opCheck && $stat === $wantedStatus;
    //                 })
    //                 ->values();
    //         };

    //         // Cutting
    //         $cuttingInRows  = $filterByOpAndStatus(1, 'in');
    //         $cuttingOutRows = $filterByOpAndStatus(1, 'out');

    //         // Sewing
    //         $sewingInRows  = $filterByOpAndStatus(2, 'in');
    //         $sewingOutRows = $filterByOpAndStatus(2, 'out');

    //         // Finishing
    //         $finishingInRows  = $filterByOpAndStatus(3, 'in');
    //         $finishingOutRows = $filterByOpAndStatus(3, 'out');

    //         return [
    //             'po_id'              => (string) $po->po_id,
    //             'hr_unit_short_name' => $po->hr_unit_short_name,
    //             'po_no'              => $po->po_no,
    //             'po_qty'             => (string) $po->po_qty,
    //             'po_ex_fty'          => $po->po_ex_fty,
    //             'order_code'         => $po->order_code,
    //             'order_qty'          => (string) $po->order_qty,
    //             'b_name'             => $po->b_name,
    //             'b_shortname'        => $po->b_shortname,
    //             'cnt_name'           => $po->cnt_name,
    //             'clr_name'           => $po->clr_name,
    //             'clr_addt_name'      => $po->clr_addt_name,
    //             'se_name'            => $po->se_name,
    //             'stl_no'             => $po->stl_no,
    //             'br_name'            => $po->br_name,
    //             'audit_status'       => $po->audit_status,

    //             'cutting_in'    => $cuttingInRows->map($mapRowWithPt)->values(),
    //             'cutting_out'   => $cuttingOutRows->map($mapRowWithPt)->values(),
    //             'sewing_in'     => $sewingInRows->map($mapRowWithPt)->values(),
    //             'sewing_out'    => $sewingOutRows->map($mapRowWithPt)->values(),
    //             'finishing_in'  => $finishingInRows->map($mapRowWithPt)->values(),
    //             'finishing_out' => $finishingOutRows->map($mapRowWithPt)->values(),
    //             'challan'       => $challanGroupedByPo->get($po->po_id, collect()),
    //             'wash_in'       => $poFinalWash['IN'],
    //             'wash_out'      => $poFinalWash['OUT'],
    //             'invoice'       => $invoiceGroupedByPo->get($po->po_id, collect())
    //         ];
    //     });

    //     return response()->json($result);
    // }

    public function productionDataBankList(Request $request)
    {
        $isDateRange = (int) $request->input('is_date_range', 0); // 0 = fixed, 1 = dynamic
        $unitId      = $request->input('unit_id', 1);

        // Pagination inputs
        $page    = max(1, (int) $request->input('page', 1));         // default page 1
        $perPage = max(1, (int) $request->input('per_page', 100));   // default 100 rows

        $offset  = ($page - 1) * $perPage;

        // -------------------------
        // 1) Date range handling
        // -------------------------
        if ($isDateRange === 0) {
            // Fixed date range: 2025-01-01 to today
            $fromDate = '2025-01-01';
            $toDate   = \Carbon\Carbon::today()->format('Y-m-d');
        } else {
            $fromDate = $request->input('from_date');
            $toDate   = $request->input('to_date');

            if (empty($fromDate)) {
                $fromDate = \Carbon\Carbon::today()->format('Y-m-d');
            }
            if (empty($toDate)) {
                $toDate = \Carbon\Carbon::today()->format('Y-m-d');
            }
        }

        // -------------------------
        // 2) Main production query
        // -------------------------
        $baseQuery = DB::table('daily_productions as dp')
            ->leftJoin('pt_sewing_daily_line_targets as psdlt', 'psdlt.id', '=', 'dp.pt_daily_line_target_id')
            ->leftJoin('hr_line as hl', 'hl.hr_line_id', '=', 'psdlt.hr_line_id')
            ->leftJoin('hr_floor as hf', 'hf.hr_floor_id', '=', 'psdlt.hr_floor_id')
            ->leftJoin('mr_purchase_order as mpo', 'mpo.po_id', '=', 'dp.po_id')
            ->leftJoin('mr_order_entry as moe', 'moe.order_id', '=', 'mpo.mr_order_entry_order_id')
            ->leftJoin('mr_buyer as mb', 'mb.b_id', '=', 'moe.mr_buyer_b_id')
            ->leftJoin('mr_country as mc', 'mc.cnt_id', '=', 'mpo.po_delivery_country')
            ->leftJoin('mr_material_color as mmc', 'mmc.clr_id', '=', 'mpo.clr_id')
            ->leftJoin('mr_season as ms', 'ms.se_id', '=', 'moe.mr_season_se_id')
            ->leftJoin('mr_style as mst', 'mst.stl_id', '=', 'moe.mr_style_stl_id')
            ->leftJoin('mr_brand as mbr', 'mbr.br_id', '=', 'moe.mr_brand_br_id')
            ->leftJoin('hr_unit as hu', 'hu.hr_unit_id', '=', 'moe.unit_id')
            ->where('dp.prod_unit_id', $unitId)
            ->whereIn('dp.mr_operation_type_id', [1, 2, 3])
            ->whereBetween('dp.prod_date', [$fromDate, $toDate]);

        // Total count of DISTINCT POs in this date range + unit
        $total = (clone $baseQuery)
            ->select(DB::raw('COUNT(DISTINCT dp.po_id) as total_po'))
            ->value('total_po');

        // Now select actual rows with pagination
        $productions = $baseQuery
            ->select(
                'dp.po_id',
                'dp.prod_date',
                'dp.prod_qty',
                'dp.status',
                'dp.mr_operation_type_id',
                'dp.pt_daily_line_target_id',

                'psdlt.id as target_id',
                'psdlt.hr_line_id as target_line',
                'psdlt.hr_floor_id as target_floor',
                'psdlt.target_qty as target_qty',
                'hl.hr_line_name as target_line_name',
                'hf.hr_floor_name as target_floor_name',

                'mpo.po_id as mpo_po_id',
                'hu.hr_unit_short_name',
                'mpo.po_no',
                'mpo.po_qty',
                'mpo.po_ex_fty',
                'moe.order_code',
                'moe.order_qty',
                'mb.b_name',
                'mb.b_shortname',
                'mc.cnt_name',
                'mmc.clr_name',
                'mmc.clr_addt_name',
                'ms.se_name',
                'mst.stl_no',
                'mbr.br_name',
                DB::raw('CASE WHEN mpo.audit_status = 2 THEN "Audit" ELSE "Not Audit" END AS audit_status')
            )
            ->orderBy('dp.prod_date', 'asc')
            ->offset($offset)
            ->limit($perPage)
            ->get();

        // If no productions, return empty immediately (saves time)
        if ($productions->isEmpty()) {
            return response()->json([
                'total' => $total,
                'data'  => [],
            ]);
        }

        // groupBy PO **after** we know we have data
        $groupedByPo = $productions->groupBy('po_id');

        // Unique PO IDs of this page
        $poIds = $productions->pluck('po_id')->unique()->values()->toArray();

        // --------------------------------
        // 3) Challan data (only if poIds)
        // --------------------------------
        $challanGroupedByPo = collect();
        if (!empty($poIds)) {
            $challans = DB::table('mbm_production.pr_challan_child as pcc')
                ->leftJoin('mbm_production.pr_challan_master as pcm', 'pcm.id', '=', 'pcc.pr_challan_master_id')
                ->whereIn('pcc.po_id', $poIds)
                ->select(
                    'pcc.po_id',
                    'pcc.shift_qty',
                    'pcm.challan_no',
                    'pcm.challan_date'
                )
                ->orderBy('pcc.po_id')
                ->orderBy('pcm.challan_date', 'asc')
                ->get();

            $challanGroupedByPo = $challans->groupBy('po_id');
        }

        // --------------------------------
        // 4) Invoice data (per PO)
        // --------------------------------
        $invoiceGroupedByPo = collect();
        if (!empty($poIds)) {
            $invoice = DB::table('mbmcomm.export_child_po_info as eci')
                ->leftJoin('mbmcomm.export_master as em', 'em.id', '=', 'eci.export_master_id')
                ->whereIn('eci.mr_purchase_order_id', $poIds)
                ->select(
                    'eci.mr_purchase_order_id',
                    'em.invoice_no',
                    'em.invoice_date'
                )
                ->orderBy('eci.mr_purchase_order_id')
                ->orderBy('em.invoice_date', 'asc')
                ->get();

            $invoiceGroupedByPo = $invoice->groupBy('mr_purchase_order_id');
        }

        // --------------------------------
        // 5) Wash data (IN/OUT per PO)
        // --------------------------------
        $washByPo = [];
        $washMasterInfos = collect();

        if (!empty($poIds)) {
            // 5.1) Wash rows
            $washRows = DB::table('mbm_production.pr_challan_child_general as pccg')
                ->leftJoin('mbm_production.pr_challan_master as pcm', 'pcm.id', '=', 'pccg.pr_challan_master_id')
                ->leftJoin('cuttingedgedb.mr_purchase_order as mpo', 'mpo.po_id', '=', 'pccg.po_id')
                ->leftJoin('cuttingedgedb.users as u', 'u.id', '=', 'pcm.created_by')
                ->whereIn('pccg.po_id', $poIds)
                ->where('pcm.wash_type', 1)
                ->where('pcm.challan_type', 2)
                ->where(function ($q) use ($unitId) {
                    $q->where('pcm.unit_id', $unitId)
                    ->orWhere('pcm.to_unit_id', $unitId);
                })
                ->selectRaw("
                    pccg.po_id,
                    pccg.po_no,
                    pccg.order_code,
                    pccg.stl_no,
                    pccg.clr_name,
                    pccg.received_qty as prod_qty,
                    pcm.challan_no,
                    pcm.challan_date as prod_date,
                    pcm.unit_id,
                    pcm.created_at,
                    pcm.to_unit_id,
                    u.name,
                    'G-FLOOR' AS floor_name,
                    'WS' AS line_name,
                    SUM(pccg.received_qty) AS total_received_qty,
                    mpo.wash_receive_qty,
                    mpo.wash_delivery_qty,
                    CASE 
                        WHEN pcm.unit_id = ? THEN 'IN'
                        WHEN pcm.to_unit_id = ? THEN 'OUT'
                        ELSE 'OTHER'
                    END AS status
                ", [$unitId, $unitId])
                ->groupBy(
                    'pccg.po_id',
                    'pccg.po_no',
                    'pccg.order_code',
                    'pccg.stl_no',
                    'pccg.clr_name',
                    'pcm.challan_no',
                    'pcm.challan_date',
                    'pcm.unit_id',
                    'pcm.created_at',
                    'pcm.to_unit_id',
                    'u.name',
                    'mpo.wash_receive_qty',
                    'mpo.wash_delivery_qty'
                )
                ->orderBy('pccg.po_id')
                ->orderBy('pcm.challan_no')
                ->get();

            foreach ($washRows as $row) {
                $poId = $row->po_id;
                if (!isset($washByPo[$poId])) {
                    $washByPo[$poId] = [
                        'rows'             => [],
                        'wash_receive_qty' => $row->wash_receive_qty,
                        'wash_delivery_qty'=> $row->wash_delivery_qty,
                        'po_no'            => $row->po_no,
                        'order_code'       => $row->order_code,
                        'stl_no'           => $row->stl_no,
                        'clr_name'         => $row->clr_name,
                    ];
                }
                $washByPo[$poId]['rows'][] = $row;
            }

            // 5.2) Master wash info per PO
            $washMasterInfos = DB::table('cuttingedgedb.mr_purchase_order as mpo')
                ->leftJoin('cuttingedgedb.mr_order_entry as moe', 'moe.order_id', '=', 'mpo.mr_order_entry_order_id')
                ->leftJoin('cuttingedgedb.mr_style as ms', 'moe.mr_style_stl_id', '=', 'ms.stl_id')
                ->leftJoin('cuttingedgedb.mr_style_color as msc', 'ms.stl_id', '=', 'msc.stl_id')
                ->leftJoin('cuttingedgedb.mr_material_color as mmc', 'mmc.clr_id', '=', 'msc.clr_id')
                ->whereIn('mpo.po_id', $poIds)
                ->select(
                    'mpo.po_id',
                    'mpo.po_no',
                    'mpo.wash_receive_qty',
                    'mpo.wash_delivery_qty',
                    'moe.order_code',
                    'ms.stl_no',
                    'mmc.clr_name'
                )
                ->get()
                ->keyBy('po_id');
        }

        // 5.3) Build final wash data per PO
        $finalWash = [];
        foreach ($poIds as $po_id) {
            $grouped = [
                'IN'  => ['values' => [], 'total' => 0],
                'OUT' => ['values' => [], 'total' => 0],
            ];

            $total_in_received_qty_all  = 0;
            $total_out_received_qty_all = 0;
            $has_in  = false;
            $has_out = false;

            $po_no            = null;
            $order_code       = null;
            $stl_no           = null;
            $clr_name         = null;
            $wash_receive_qty = null;
            $wash_delivery_qty= null;

            if (isset($washByPo[$po_id])) {
                $info = $washByPo[$po_id];

                $po_no            = $info['po_no'];
                $order_code       = $info['order_code'];
                $stl_no           = $info['stl_no'];
                $clr_name         = $info['clr_name'];
                $wash_receive_qty = $info['wash_receive_qty'];
                $wash_delivery_qty= $info['wash_delivery_qty'];

                foreach ($info['rows'] as $row) {
                    if ($row->status === 'IN') {
                        $grouped['IN']['values'][] = $row;
                        $total_in_received_qty_all += $row->total_received_qty;
                        $has_in = true;
                    } elseif ($row->status === 'OUT') {
                        $grouped['OUT']['values'][] = $row;
                        $total_out_received_qty_all += $row->total_received_qty;
                        $has_out = true;
                    }
                }
            }

            $total_in  = $has_in  ? ($wash_receive_qty  - $total_in_received_qty_all)  : null;
            $total_out = $has_out ? ($wash_delivery_qty - $total_out_received_qty_all) : null;

            $po_info = $washMasterInfos->get($po_id);

            if ((!$has_in && !$has_out) || !isset($washByPo[$po_id])) {
                // No wash rows -> create from master
                if ($po_info) {
                    // IN row
                    $grouped['IN']['values'][] = (object)[
                        'po_no'            => $po_info->po_no,
                        'order_code'       => $po_info->order_code,
                        'stl_no'           => $po_info->stl_no,
                        'clr_name'         => $po_info->clr_name,
                        'wash_receive_qty' => $po_info->wash_receive_qty,
                        'prod_qty'         => $po_info->wash_receive_qty,
                        'prod_date'        => '2025-10-14',
                        'status'           => 'IN',
                        'floor_name'       => 'G-FLOOR',
                        'line_name'        => 'WS',
                        'name'             => $unitId == 1 ? 'KAMRAN HOSEN' : 'DELOWAR HOSSAIN (SHAJIBE)',
                        'created_at'       => '2025-10-14',
                    ];
                    $grouped['IN']['total'] = $po_info->wash_receive_qty;

                    // OUT row
                    $grouped['OUT']['values'][] = (object)[
                        'po_no'             => $po_info->po_no,
                        'order_code'        => $po_info->order_code,
                        'stl_no'            => $po_info->stl_no,
                        'clr_name'          => $po_info->clr_name,
                        'wash_delivery_qty' => $po_info->wash_delivery_qty,
                        'prod_qty'          => $po_info->wash_delivery_qty,
                        'prod_date'         => '2025-10-14',
                        'status'            => 'OUT',
                        'floor_name'        => 'G-FLOOR',
                        'line_name'         => 'WS',
                        'name'              => $unitId == 1 ? 'DELOWAR HOSSAIN (SHAJIBE)' : 'KAMRAN HOSEN',
                        'created_at'        => '2025-10-14',
                    ];
                    $grouped['OUT']['total'] = $po_info->wash_delivery_qty;
                }
            } else {
                // IN logic
                if ($total_in === null) {
                    $grouped['IN']['values'][] = (object)[
                        'po_no'            => $po_no,
                        'order_code'       => $order_code,
                        'stl_no'           => $stl_no,
                        'clr_name'         => $clr_name,
                        'wash_receive_qty' => $wash_receive_qty,
                        'prod_qty'         => $wash_receive_qty,
                        'prod_date'        => '2025-10-14',
                        'status'           => 'IN',
                        'floor_name'       => 'G-FLOOR',
                        'line_name'        => 'WS',
                        'name'             => $unitId == 1 ? 'KAMRAN HOSEN' : 'DELOWAR HOSSAIN (SHAJIBE)',
                        'created_at'       => '2025-10-14',
                    ];
                    $grouped['IN']['total'] = $wash_receive_qty;
                } else {
                    $grouped['IN']['values'][] = (object)[
                        'po_no'            => $po_no,
                        'order_code'       => $order_code,
                        'stl_no'           => $stl_no,
                        'clr_name'         => $clr_name,
                        'wash_receive_qty' => $wash_receive_qty,
                        'prod_qty'         => $total_in,
                        'prod_date'        => '2025-10-14',
                        'status'           => 'IN',
                        'floor_name'       => 'G-FLOOR',
                        'line_name'        => 'WS',
                        'name'             => $unitId == 1 ? 'KAMRAN HOSEN' : 'DELOWAR HOSSAIN (SHAJIBE)',
                        'created_at'       => '2025-10-14',
                    ];
                    $grouped['IN']['total'] = $total_in + $total_in_received_qty_all;
                }

                // OUT logic
                if ($has_out && $total_out !== null) {
                    $grouped['OUT']['values'][] = (object)[
                        'po_no'             => $po_no,
                        'order_code'        => $order_code,
                        'stl_no'            => $stl_no,
                        'clr_name'          => $clr_name,
                        'wash_delivery_qty' => $wash_delivery_qty,
                        'prod_qty'          => $total_out,
                        'prod_date'         => '2025-10-14',
                        'status'            => 'OUT',
                        'floor_name'        => 'G-FLOOR',
                        'line_name'         => 'WS',
                        'name'              => $unitId == 1 ? 'DELOWAR HOSSAIN (SHAJIBE)' : 'KAMRAN HOSEN',
                        'created_at'        => '2025-10-14',
                    ];
                    $grouped['OUT']['total'] = $total_out + $total_out_received_qty_all;
                }
            }

            $finalWash[$po_id] = $grouped;
        }

        // -------------------------
        // Helpers
        // -------------------------
        $normalizeStatus = function ($status) {
            $s = strtolower((string) $status);
            if (in_array($s, ['1', 'in', 'true', 'entered'], true)) {
                return 'in';
            }
            if (in_array($s, ['2', 'out', 'false', 'exited'], true)) {
                return 'out';
            }
            return $s;
        };

        $mapRowWithPt = function ($row) {
            return [
                'prod_date'  => $row->prod_date ?? null,
                'prod_qty'   => $row->prod_qty ?? null,
                'status'     => $row->status ?? null,
                'pt_details' => [
                    [
                        'pt_daily_line_target_id' => $row->pt_daily_line_target_id ?? null,
                        'target_id'               => $row->target_id ?? null,
                        'target_line'             => $row->target_line ?? null,
                        'target_line_name'        => $row->target_line_name ?? null,
                        'target_floor'            => $row->target_floor ?? null,
                        'target_floor_name'       => $row->target_floor_name ?? null,
                        'target_qty'              => $row->target_qty ?? null,
                        'prod_date'               => $row->prod_date ?? null,
                        'prod_qty'                => $row->prod_qty ?? null,
                    ]
                ]
            ];
        };

        // ------------------------------------------------
        // 6) Build final structure per PO (using first row
        //    of productions per PO as "header" source)
        // ------------------------------------------------
        $pos = $groupedByPo->map(function ($rows) {
            // first row for header info
            return $rows->first();
        })->values();

        $result = $pos->map(function ($po) use ($groupedByPo, $normalizeStatus, $mapRowWithPt, $challanGroupedByPo, $finalWash, $invoiceGroupedByPo) {
            $poProductions = $groupedByPo->get($po->po_id, collect());
            $poFinalWash   = $finalWash[$po->po_id] ?? ['IN' => ['values' => [], 'total' => 0], 'OUT' => ['values' => [], 'total' => 0]];

            $filterByOpAndStatus = function ($opType, $wantedStatus) use ($poProductions, $normalizeStatus) {
                return $poProductions
                    ->filter(function ($r) use ($opType, $wantedStatus, $normalizeStatus) {
                        $opCheck = (int) ($r->mr_operation_type_id ?? 0) === (int) $opType;
                        $stat    = $normalizeStatus($r->status ?? '');
                        return $opCheck && $stat === $wantedStatus;
                    })
                    ->values();
            };

            // Cutting
            $cuttingInRows  = $filterByOpAndStatus(1, 'in');
            $cuttingOutRows = $filterByOpAndStatus(1, 'out');

            // Sewing
            $sewingInRows  = $filterByOpAndStatus(2, 'in');
            $sewingOutRows = $filterByOpAndStatus(2, 'out');

            // Finishing
            $finishingInRows  = $filterByOpAndStatus(3, 'in');
            $finishingOutRows = $filterByOpAndStatus(3, 'out');

            return [
                'po_id'              => (string) $po->po_id,
                'hr_unit_short_name' => $po->hr_unit_short_name,
                'po_no'              => $po->po_no,
                'po_qty'             => (string) $po->po_qty,
                'po_ex_fty'          => $po->po_ex_fty,
                'order_code'         => $po->order_code,
                'order_qty'          => (string) $po->order_qty,
                'b_name'             => $po->b_name,
                'b_shortname'        => $po->b_shortname,
                'cnt_name'           => $po->cnt_name,
                'clr_name'           => $po->clr_name,
                'clr_addt_name'      => $po->clr_addt_name,
                'se_name'            => $po->se_name,
                'stl_no'             => $po->stl_no,
                'br_name'            => $po->br_name,
                'audit_status'       => $po->audit_status,

                'cutting_in'    => $cuttingInRows->map($mapRowWithPt)->values(),
                'cutting_out'   => $cuttingOutRows->map($mapRowWithPt)->values(),
                'sewing_in'     => $sewingInRows->map($mapRowWithPt)->values(),
                'sewing_out'    => $sewingOutRows->map($mapRowWithPt)->values(),
                'finishing_in'  => $finishingInRows->map($mapRowWithPt)->values(),
                'finishing_out' => $finishingOutRows->map($mapRowWithPt)->values(),
                'challan'       => $challanGroupedByPo->get($po->po_id, collect()),
                'wash_in'       => $poFinalWash['IN'],
                'wash_out'      => $poFinalWash['OUT'],
                'invoice'       => $invoiceGroupedByPo->get($po->po_id, collect())
            ];
        });

        return response()->json([
            'total' => $total,
            'data'  => $result,
        ]);
    }




    private function _downloadResponse($po, $type = 'csv')
    {
        $extension = '.csv';

        if ($type == 'excel') {
            $extension = '.xlsx';
        }

        return (new FastExcel($po))->download('po-production-report-of-'.$po[0]->po_no.$extension, function($row) {
            return [
                'PRODUCTION DATE' => $row->prod_date,
                'UNIT' => $row->hr_unit_short_name,
                'LINE' => $row->hr_line_name,
                'PO.' => $row->po_no,
                'ORDER' => $row->order_code,
                'STYLE' => $row->stl_no,
                'COLOR NAME' => $row->clr_name,
                'COLOR CODE' => $row->clr_code,
                'QUANTITY' => $row->po_qty,
                'OPERATION' => $row->opr_name,
                'PRODUCTION QTY' => $row->prod_qty,
                'STATUS' => $row->status
            ];
        });
    }

    private function _webResponse($po)
    {
        $po = $po->groupBy(['hr_unit_short_name', 'prod_date', 'hr_line_name', 'opr_name', 'status'])->values();

        $unitRowCount = 0;
        $dateRowCount = 0;
        $lineRowCount = 0;
        $oprRowCount = 0;
        $statusRowCount = 0;
        $po = $po->map(function($p) use (&$unitRowCount, &$dateRowCount, &$lineRowCount, &$oprRowCount, &$statusRowCount) {
            $unitRowCount = 0;
            return [
                'values' => $p->values()->map(function ($h) use (&$unitRowCount, &$dateRowCount, &$lineRowCount, &$oprRowCount, &$statusRowCount) {
                    $dateRowCount = 0;
                    return [
                        'values' => $h->values()->map(function($l) use (&$unitRowCount, &$dateRowCount, &$lineRowCount, &$oprRowCount, &$statusRowCount) {
                            $lineRowCount = 0;
                            return [
                                'values' => $l->values()->map(function($o) use (&$unitRowCount, &$dateRowCount, &$lineRowCount, &$oprRowCount, &$statusRowCount) {
                                    $oprRowCount = 0;
                                    return [
                                        'values' => $o->values()->map(function($s) use (&$unitRowCount, &$dateRowCount, &$lineRowCount, &$oprRowCount, &$statusRowCount) {
                                            $unitRowCount += $s->count();
                                            $dateRowCount += $s->count();
                                            $lineRowCount += $s->count();
                                            $oprRowCount += $s->count();
                                            $statusRowCount = $s->count();
                                            return [
                                                'values' => $s->values()->map(function($d) {
                                                    $d->prod_date = Carbon::parse($d->prod_date)->toFormattedDateString();
                                                    return $d;
                                                }),
                                                'row_count' => $statusRowCount,                            
                                            ];
                                        }),
                                        'row_count' => $oprRowCount
                                    ];
                                }),
                                'row_count' => $lineRowCount,
                            ];
                        }),
                        'row_count' => $dateRowCount,
                    ];
                }),
                'row_count' => $unitRowCount,
            ];
        });
        
        return response()->json($po);
    }
}