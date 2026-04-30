<?php

namespace App\Http\Controllers\Merch;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ShipmentMonitoringController extends Controller
{
    public function index(Request $request)
    {
        $month = $request->get('month') ?: date('Y-m');
        $fromDate = $request->get('from_date');
        $toDate = $request->get('to_date');
        $selectedUnitId = $request->get('selected_unit_id');
        $detailUnitId = $request->get('detail_unit_id');
        $detailBuyerId = $request->get('detail_buyer_id');
        $detailStyle = $request->get('detail_style');
        $detailOrder = $request->get('detail_order');
        $detailDes = $request->get('detail_des');

        if (!empty($fromDate) && !empty($toDate)) {
            $month = null;
        } elseif (!empty($month)) {
            $fromDate = null;
            $toDate = null;
        }

        $unitPermissions = auth()->user()->unit_permissions();
        $unitsQuery = DB::table('hr_unit')
            ->select('hr_unit_id', 'hr_unit_name', 'hr_unit_short_name')
            ->whereIn('hr_unit_id', $unitPermissions)
            ->orderBy('hr_unit_name', 'asc');
        $units = $unitsQuery->get();

        $buyers = DB::table('mr_buyer')
            ->select('b_id', 'b_name', 'b_shortname')
            ->orderBy('b_name', 'asc')
            ->get();

        if (!empty($fromDate) && !empty($toDate)) {
            // ── DATE RANGE: base table = mr_purchase_order ─────────────────
            $rows = DB::table('mr_purchase_order as p')
                ->join('mr_order_entry as o', 'o.order_id', '=', 'p.mr_order_entry_order_id')
                ->leftJoin('hr_unit as u', 'u.hr_unit_id', '=', 'o.prod_unit')
                ->leftJoin('mr_buyer as b', 'b.b_id', '=', 'o.mr_buyer_b_id')
                ->leftJoin('mr_style as s', 's.stl_id', '=', 'o.mr_style_stl_id')
                ->leftJoin('mr_product_type as pt', 'pt.prd_type_id', '=', 's.prd_type_id')
                ->select(
                    'u.hr_unit_id',
                    'u.hr_unit_short_name',
                    'u.hr_unit_name',
                    'b.b_id',
                    'b.b_shortname',
                    'b.b_name',
                    'o.order_id',
                    'o.order_code',
                    'o.order_qty',
                    'o.order_delivery_date',
                    's.stl_no',
                    'pt.prd_type_name',
                    'p.po_no',
                    'p.po_ex_fty',
                    'p.po_qty'
                )
                ->whereIn('o.order_type', [1, 3, 5])
                ->whereIn('o.prod_unit', $unitPermissions)
                ->whereNotNull('p.po_ex_fty')
                ->whereDate('p.po_ex_fty', '>=', $fromDate)
                ->whereDate('p.po_ex_fty', '<=', $toDate)
                ->orderBy('p.po_ex_fty', 'asc')
                ->get();
        } else {
            // ── MONTH: base table = mr_order_entry ─────────────────────────
            $monthParts  = explode('-', $month);
            $filterYear  = isset($monthParts[0]) ? (int) $monthParts[0] : (int) date('Y');
            $filterMonth = isset($monthParts[1]) ? (int) $monthParts[1] : (int) date('m');

            $poExFtySub = DB::table('mr_purchase_order')
                ->select('mr_order_entry_order_id', DB::raw('MIN(po_ex_fty) as po_ex_fty'))
                ->whereNotNull('po_ex_fty')
                ->groupBy('mr_order_entry_order_id');

            $rows = DB::table('mr_order_entry as o')
                ->leftJoin('hr_unit as u', 'u.hr_unit_id', '=', 'o.prod_unit')
                ->leftJoin('mr_buyer as b', 'b.b_id', '=', 'o.mr_buyer_b_id')
                ->leftJoin('mr_style as s', 's.stl_id', '=', 'o.mr_style_stl_id')
                ->leftJoin('mr_product_type as pt', 'pt.prd_type_id', '=', 's.prd_type_id')
                ->leftJoinSub($poExFtySub, 'po', 'po.mr_order_entry_order_id', '=', 'o.order_id')
                ->select(
                    'u.hr_unit_id',
                    'u.hr_unit_short_name',
                    'u.hr_unit_name',
                    'b.b_id',
                    'b.b_shortname',
                    'b.b_name',
                    'o.order_id',
                    'o.order_code',
                    'o.order_qty',
                    'o.order_delivery_date',
                    's.stl_no',
                    'pt.prd_type_name',
                    DB::raw("'' as po_no"),
                    'po.po_ex_fty',
                    DB::raw("0 as po_qty")
                )
                ->whereNotNull('o.order_delivery_date')
                ->whereIn('o.order_type', [1, 3, 5])
                ->whereIn('o.prod_unit', $unitPermissions)
                ->where('o.order_year', $filterYear)
                ->where('o.order_month', $filterMonth)
                ->orderBy('o.order_delivery_date', 'asc')
                ->get();
        }
        $orderIdsForSummary        = collect($rows)->pluck('order_id')->filter()->unique()->values()->all();
        $shipmentByOrderForSummary = collect([]);
        $poQtyByUnit               = collect([]);

        if (count($orderIdsForSummary) > 0) {
            // Get filtered PO IDs (respects date range filter)
            $poFilterQ = DB::table('mr_purchase_order')
                ->select('po_id', 'mr_order_entry_order_id')
                ->whereIn('mr_order_entry_order_id', $orderIdsForSummary);
            if (!empty($fromDate) && !empty($toDate)) {
                $poFilterQ->whereNotNull('po_ex_fty')
                    ->whereDate('po_ex_fty', '>=', $fromDate)
                    ->whereDate('po_ex_fty', '<=', $toDate);
            }
            $filteredPos = $poFilterQ->get();
            $filteredPoIds = $filteredPos->pluck('po_id')->filter()->all();

            // Shipment summed by order_id but only for filtered POs where ex_factory_date is not null
            if (count($filteredPoIds) > 0) {
                $shipmentByOrderForSummary = DB::table('mbmcomm.export_child_po_info as ecpi')
                    ->leftJoin('mbmcomm.export_master as em', 'em.id', '=', 'ecpi.export_master_id')
                    ->select(
                        'ecpi.mr_order_entry_order_id as order_id',
                        DB::raw('SUM(COALESCE(ecpi.inv_qty, 0)) as ship_qty')
                    )
                    ->whereIn('ecpi.mr_purchase_order_id', $filteredPoIds)
                    ->whereNotNull('em.ex_factory_date')
                    ->groupBy('ecpi.mr_order_entry_order_id')
                    ->get()
                    ->keyBy('order_id');
            }

            // PO qty per unit (same date filter)
            $poQtyQ = DB::table('mr_purchase_order as p')
                ->join('mr_order_entry as o', 'o.order_id', '=', 'p.mr_order_entry_order_id')
                ->select('o.prod_unit as unit_id', DB::raw('SUM(p.po_qty) as total_po_qty'))
                ->whereIn('p.mr_order_entry_order_id', $orderIdsForSummary);
            if (!empty($fromDate) && !empty($toDate)) {
                $poQtyQ->whereNotNull('p.po_ex_fty')
                    ->whereDate('p.po_ex_fty', '>=', $fromDate)
                    ->whereDate('p.po_ex_fty', '<=', $toDate);
            }
            $poQtyByUnit = $poQtyQ->groupBy('o.prod_unit')->get()->keyBy('unit_id');
        }

        $preferredUnitSequence = ['MBM' => 1, 'CEIL' => 2, 'AQL' => 3, 'GSL' => 4];
        $summary = collect($rows)->groupBy('hr_unit_id')->map(function ($group) use ($preferredUnitSequence, $shipmentByOrderForSummary, $poQtyByUnit) {
            $first = $group->first();
            $unitPoQty = (float) ($poQtyByUnit[$first->hr_unit_id]->total_po_qty ?? 0);

            $unitShipmentQty = $group->pluck('order_id')->filter()->unique()->sum(function ($orderId) use ($shipmentByOrderForSummary) {
                return (float) ($shipmentByOrderForSummary[$orderId]->ship_qty ?? 0);
            });

            return (object) [
                'unit_id'          => $first->hr_unit_id,
                'unit_short_name'  => $first->hr_unit_short_name ?? $first->hr_unit_name ?? 'N/A',
                'sequence'         => $preferredUnitSequence[strtoupper($first->hr_unit_short_name ?? '')] ?? 999,
                'buyer_count'      => $group->pluck('b_id')->filter()->unique()->count(),
                'order_qty'        => (float) $group->groupBy('order_id')->map(fn($g) => (float)($g->first()->order_qty ?? 0))->sum(),
                'po_qty'           => $unitPoQty,
                'shipment_qty'     => (float) $unitShipmentQty,
                'shipment_percent' => $unitPoQty > 0
                    ? round(($unitShipmentQty / $unitPoQty) * 100, 2)
                    : 0,
            ];
        })->sortBy(function ($row) {
            return sprintf('%03d-%s', $row->sequence, $row->unit_short_name);
        })->values();
        $details          = collect([]);
        $detailSummary    = (object) ['order_qty' => 0, 'production_qty' => 0, 'shipment_qty' => 0, 'shipment_percent' => 0];
        $detailStyles      = collect([]);
        $detailOrders      = collect([]);
        $detailDescriptions = collect([]);
        $effectiveUnitId   = !empty($detailUnitId) ? $detailUnitId : $selectedUnitId;

        if (!empty($effectiveUnitId)) {
            // ── PO-level detail query (always PO-based) ────────────────────
            $poDetailQuery = DB::table('mr_purchase_order as p')
                ->join('mr_order_entry as o', 'o.order_id', '=', 'p.mr_order_entry_order_id')
                ->leftJoin('mr_buyer as b', 'b.b_id', '=', 'o.mr_buyer_b_id')
                ->leftJoin('mr_style as s', 's.stl_id', '=', 'o.mr_style_stl_id')
                ->leftJoin('mr_product_type as pt', 'pt.prd_type_id', '=', 's.prd_type_id')
                ->select(
                    'b.b_id', 'b.b_name', 'b.b_shortname',
                    'o.order_id', 'o.order_code', 'o.order_qty', 'o.order_delivery_date',
                    's.stl_no', 'pt.prd_type_name',
                    'p.po_id', 'p.po_no', 'p.po_qty', 'p.po_ex_fty'
                )
                ->whereIn('o.order_type', [1, 3, 5])
                ->whereIn('o.prod_unit', $unitPermissions)
                ->where('o.prod_unit', (int) $effectiveUnitId);

            if (!empty($fromDate) && !empty($toDate)) {
                $poDetailQuery->whereNotNull('p.po_ex_fty')
                    ->whereDate('p.po_ex_fty', '>=', $fromDate)
                    ->whereDate('p.po_ex_fty', '<=', $toDate);
            } else {
                $mParts  = explode('-', $month ?? date('Y-m'));
                $dYear   = (int) ($mParts[0] ?? date('Y'));
                $dMonth  = (int) ($mParts[1] ?? date('m'));
                $poDetailQuery->whereNotNull('o.order_delivery_date')
                    ->where('o.order_year', $dYear)
                    ->where('o.order_month', $dMonth);
            }

            $detailRows = $poDetailQuery->orderBy('p.po_ex_fty', 'asc')->get();

            if (!empty($detailBuyerId)) {
                $detailRows = $detailRows->where('b_id', (int) $detailBuyerId)->values();
            }
            $detailRows = $detailRows->filter(fn($r) => (float) ($r->po_qty ?? 0) > 0)->values();

            $detailStyles       = $detailRows->pluck('stl_no')->filter()->unique()->sort()->values();
            $detailOrders       = $detailRows->pluck('order_code')->filter()->unique()->sort()->values();
            $detailDescriptions = $detailRows->pluck('prd_type_name')->filter()->unique()->sort()->values();

            if (!empty($detailStyle)) {
                $detailRows = $detailRows->filter(fn($r) => stripos((string) ($r->stl_no ?? ''), $detailStyle) !== false)->values();
            }
            if (!empty($detailOrder)) {
                $detailRows = $detailRows->filter(fn($r) => stripos((string) ($r->order_code ?? ''), $detailOrder) !== false)->values();
            }
            if (!empty($detailDes)) {
                $detailRows = $detailRows->filter(fn($r) => stripos((string) ($r->prd_type_name ?? ''), $detailDes) !== false)->values();
            }

            $poIds = $detailRows->pluck('po_id')->filter()->unique()->values()->all();
            $productionByPo = collect([]);
            $shipmentByPo   = collect([]);

            if (count($poIds) > 0) {
                $today = date('Y-m-d');

                $productionByPo = DB::table('daily_productions as dp')
                    ->select(
                        'dp.po_id',
                        DB::raw("SUM(CASE WHEN dp.mr_operation_type_id = 1 AND dp.status = 'Out' AND dp.prod_date = '{$today}' THEN dp.prod_qty ELSE 0 END) as cutting_today"),
                        DB::raw("SUM(CASE WHEN dp.mr_operation_type_id = 1 AND dp.status = 'Out' THEN dp.prod_qty ELSE 0 END) as cutting_total"),
                        DB::raw("SUM(CASE WHEN dp.mr_operation_type_id = 2 AND dp.status = 'Out' AND dp.prod_date = '{$today}' THEN dp.prod_qty ELSE 0 END) as sewing_today"),
                        DB::raw("SUM(CASE WHEN dp.mr_operation_type_id = 2 AND dp.status = 'Out' THEN dp.prod_qty ELSE 0 END) as sewing_total"),
                        DB::raw("SUM(CASE WHEN dp.mr_operation_type_id = 9 AND dp.status = 'Out' AND dp.prod_date = '{$today}' THEN dp.prod_qty ELSE 0 END) as wash_today"),
                        DB::raw("SUM(CASE WHEN dp.mr_operation_type_id = 9 AND dp.status = 'Out' THEN dp.prod_qty ELSE 0 END) as wash_total"),
                        DB::raw("SUM(CASE WHEN dp.mr_operation_type_id = 3 AND dp.status = 'Out' AND dp.prod_date = '{$today}' THEN dp.prod_qty ELSE 0 END) as finished_today"),
                        DB::raw("SUM(CASE WHEN dp.mr_operation_type_id = 3 AND dp.status = 'Out' THEN dp.prod_qty ELSE 0 END) as finished_total")
                    )
                    ->whereIn('dp.po_id', $poIds)
                    ->groupBy('dp.po_id')
                    ->get()
                    ->keyBy('po_id');

                $shipmentByPo = DB::table('mbmcomm.export_child_po_info as ecpi')
                    ->leftJoin('mbmcomm.export_master as em', 'em.id', '=', 'ecpi.export_master_id')
                    ->select(
                        'ecpi.mr_purchase_order_id',
                        DB::raw("SUM(CASE WHEN DATE(em.invoice_date) = '{$today}' THEN COALESCE(ecpi.inv_qty, 0) ELSE 0 END) as ship_today"),
                        DB::raw('SUM(COALESCE(ecpi.inv_qty, 0)) as ship_qty')
                    )
                    ->whereIn('ecpi.mr_purchase_order_id', $poIds)
                    ->whereNotNull('em.ex_factory_date')
                    ->groupBy('ecpi.mr_purchase_order_id')
                    ->get()
                    ->keyBy('mr_purchase_order_id');
            }

            $details = $detailRows->map(function ($row) use ($productionByPo, $shipmentByPo) {
                $production = $productionByPo[$row->po_id] ?? null;
                $shipment   = $shipmentByPo[$row->po_id]   ?? null;
                $poQty      = (float) ($row->po_qty ?? 0);

                return (object) [
                    'buyer'           => $row->b_shortname ?: $row->b_name ?: '-',
                    'style'           => $row->stl_no ?: '-',
                    'order'           => $row->order_code ?: '-',
                    'description'     => $row->prd_type_name ?: '-',
                    'order_qty'       => (float) ($row->order_qty ?? 0),
                    'po_no'           => $row->po_no ?: '-',
                    'po_qty'          => $poQty,
                    'po_ex_fty'       => !empty($row->po_ex_fty) ? date('d-M-Y', strtotime($row->po_ex_fty)) : '-',
                    'order_delivery_date' => !empty($row->order_delivery_date) ? date('d-M-Y', strtotime($row->order_delivery_date)) : '-',
                    'cutting_today'   => (float) ($production->cutting_today  ?? 0),
                    'cutting_total'   => (float) ($production->cutting_total  ?? 0),
                    'sewing_today'    => (float) ($production->sewing_today   ?? 0),
                    'sewing_total'    => (float) ($production->sewing_total   ?? 0),
                    'wash_today'      => (float) ($production->wash_today     ?? 0),
                    'wash_total'      => (float) ($production->wash_total     ?? 0),
                    'finished_today'  => (float) ($production->finished_today ?? 0),
                    'finished_total'  => (float) ($production->finished_total ?? 0),
                    'ship_today'      => (float) ($shipment->ship_today ?? 0),
                    'ship_qty'        => (float) ($shipment->ship_qty   ?? 0),
                    'shipment_percent'=> $poQty > 0
                        ? round(((float) ($shipment->ship_qty ?? 0) / $poQty) * 100, 2)
                        : 0,
                ];
            })->values();

            $totalPoQty       = (float) $details->sum('po_qty');
            $totalShipmentQty = (float) $details->sum('ship_qty');

            $detailSummary = (object) [
                'order_qty'       => $totalPoQty,
                'production_qty'  => (float) $details->sum('finished_total'),
                'shipment_qty'    => $totalShipmentQty,
                'shipment_percent'=> $totalPoQty > 0 ? round(($totalShipmentQty / $totalPoQty) * 100, 2) : 0,
            ];
        }

        $detailBuyers = collect([]);
        if (!empty($effectiveUnitId)) {
            $detailBuyers = collect($rows)
                ->where('hr_unit_id', (int) $effectiveUnitId)
                ->filter(function ($row) {
                    return !empty($row->b_id);
                })
                ->groupBy('b_id')
                ->map(function ($group) {
                    $first = $group->first();
                    return (object) [
                        'b_id' => $first->b_id,
                        'b_name' => $first->b_name,
                        'b_shortname' => $first->b_shortname
                    ];
                })
                ->sortBy(function ($buyer) {
                    return $buyer->b_name;
                })
                ->values();
        }

        return view('merch.shipment-monitoring', [
            'filters' => [
                'month' => $month,
                'from_date' => $fromDate,
                'to_date' => $toDate,
                'selected_unit_id' => $selectedUnitId,
                'detail_unit_id' => $detailUnitId,
                'detail_buyer_id' => $detailBuyerId,
                'detail_style' => $detailStyle,
                'detail_order' => $detailOrder,
                'detail_des' => $detailDes
            ],
            'units' => $units,
            'buyers' => $buyers,
            'summary' => $summary,
            'details' => $details,
            'detailSummary' => $detailSummary,
            'detailBuyers' => $detailBuyers,
            'detailStyles' => $detailStyles,
            'detailOrders' => $detailOrders,
            'detailDescriptions' => $detailDescriptions
        ]);
    }

    public function exportDetails(Request $request)
    {
        $month = $request->get('month') ?: date('Y-m');
        $fromDate = $request->get('from_date');
        $toDate = $request->get('to_date');
        $selectedUnitId = $request->get('selected_unit_id');
        $detailUnitId = $request->get('detail_unit_id');
        $detailBuyerId = $request->get('detail_buyer_id');
        $detailStyle = $request->get('detail_style');
        $detailOrder = $request->get('detail_order');
        $detailDes = $request->get('detail_des');

        if (!empty($fromDate) && !empty($toDate)) {
            $month = null;
        } elseif (!empty($month)) {
            $fromDate = null;
            $toDate = null;
        }

        $unitPermissions = auth()->user()->unit_permissions();

        if (!empty($fromDate) && !empty($toDate)) {
            // ── DATE RANGE: base table = mr_purchase_order ─────────────────
            $rows = DB::table('mr_purchase_order as p')
                ->join('mr_order_entry as o', 'o.order_id', '=', 'p.mr_order_entry_order_id')
                ->leftJoin('hr_unit as u', 'u.hr_unit_id', '=', 'o.prod_unit')
                ->leftJoin('mr_buyer as b', 'b.b_id', '=', 'o.mr_buyer_b_id')
                ->leftJoin('mr_style as s', 's.stl_id', '=', 'o.mr_style_stl_id')
                ->leftJoin('mr_product_type as pt', 'pt.prd_type_id', '=', 's.prd_type_id')
                ->select(
                    'u.hr_unit_id',
                    'b.b_id',
                    'b.b_shortname',
                    'b.b_name',
                    'o.order_id',
                    'o.order_code',
                    'o.order_qty',
                    'o.order_delivery_date',
                    'p.po_ex_fty',
                    's.stl_no',
                    'pt.prd_type_name',
                    'p.po_qty'
                )
                ->whereIn('o.order_type', [1, 3, 5])
                ->whereIn('o.prod_unit', $unitPermissions)
                ->whereNotNull('p.po_ex_fty')
                ->whereDate('p.po_ex_fty', '>=', $fromDate)
                ->whereDate('p.po_ex_fty', '<=', $toDate)
                ->orderBy('p.po_ex_fty', 'asc')
                ->get();
        } else {
            // ── MONTH: base table = mr_order_entry ─────────────────────────
            $monthParts  = explode('-', $month);
            $filterYear  = isset($monthParts[0]) ? (int) $monthParts[0] : (int) date('Y');
            $filterMonth = isset($monthParts[1]) ? (int) $monthParts[1] : (int) date('m');

            $poExFtySub = DB::table('mr_purchase_order')
                ->select('mr_order_entry_order_id', DB::raw('MIN(po_ex_fty) as po_ex_fty'))
                ->whereNotNull('po_ex_fty')
                ->groupBy('mr_order_entry_order_id');

            $rows = DB::table('mr_order_entry as o')
                ->leftJoin('hr_unit as u', 'u.hr_unit_id', '=', 'o.prod_unit')
                ->leftJoin('mr_buyer as b', 'b.b_id', '=', 'o.mr_buyer_b_id')
                ->leftJoin('mr_style as s', 's.stl_id', '=', 'o.mr_style_stl_id')
                ->leftJoin('mr_product_type as pt', 'pt.prd_type_id', '=', 's.prd_type_id')
                ->leftJoinSub($poExFtySub, 'po', 'po.mr_order_entry_order_id', '=', 'o.order_id')
                ->select(
                    'u.hr_unit_id',
                    'b.b_id',
                    'b.b_shortname',
                    'b.b_name',
                    'o.order_id',
                    'o.order_code',
                    'o.order_qty',
                    'o.order_delivery_date',
                    'po.po_ex_fty',
                    's.stl_no',
                    'pt.prd_type_name',
                    DB::raw("0 as po_qty")
                )
                ->whereNotNull('o.order_delivery_date')
                ->whereIn('o.order_type', [1, 3, 5])
                ->whereIn('o.prod_unit', $unitPermissions)
                ->where('o.order_year', $filterYear)
                ->where('o.order_month', $filterMonth)
                ->orderBy('o.order_delivery_date', 'asc')
                ->get();
        }

        $effectiveUnitId = !empty($detailUnitId) ? $detailUnitId : $selectedUnitId;
        $detailRows = collect($rows);
        if (!empty($effectiveUnitId)) {
            $detailRows = $detailRows->where('hr_unit_id', (int) $effectiveUnitId)->values();
        }
        if (!empty($detailBuyerId)) {
            $detailRows = $detailRows->where('b_id', (int) $detailBuyerId)->values();
        }
        if (!empty($detailStyle)) {
            $detailRows = $detailRows->filter(function ($row) use ($detailStyle) {
                return stripos((string) ($row->stl_no ?? ''), (string) $detailStyle) !== false;
            })->values();
        }
        if (!empty($detailOrder)) {
            $detailRows = $detailRows->filter(function ($row) use ($detailOrder) {
                return stripos((string) ($row->order_code ?? ''), (string) $detailOrder) !== false;
            })->values();
        }
        if (!empty($detailDes)) {
            $detailRows = $detailRows->filter(function ($row) use ($detailDes) {
                return stripos((string) ($row->prd_type_name ?? ''), (string) $detailDes) !== false;
            })->values();
        }
        $detailRows = $detailRows->filter(function ($row) {
            return (float) ($row->order_qty ?? 0) > 0;
        })->values();

        $orderIds = $detailRows->pluck('order_id')->filter()->unique()->values()->all();
        $productionByOrder = collect([]);
        $shipmentByOrder = collect([]);
        if (count($orderIds) > 0) {
            $today = date('Y-m-d');
            $productionByOrder = DB::table('daily_productions as dp')
                ->select(
                    'dp.order_id',
                    DB::raw("SUM(CASE WHEN dp.mr_operation_type_id = 1 AND dp.status = 'Out' AND dp.prod_date = '{$today}' THEN dp.prod_qty ELSE 0 END) as cutting_today"),
                    DB::raw("SUM(CASE WHEN dp.mr_operation_type_id = 1 AND dp.status = 'Out' AND dp.prod_date <= '{$today}' THEN dp.prod_qty ELSE 0 END) as cutting_total"),
                    DB::raw("SUM(CASE WHEN dp.mr_operation_type_id = 2 AND dp.status = 'Out' AND dp.prod_date = '{$today}' THEN dp.prod_qty ELSE 0 END) as sewing_today"),
                    DB::raw("SUM(CASE WHEN dp.mr_operation_type_id = 2 AND dp.status = 'Out' AND dp.prod_date <= '{$today}' THEN dp.prod_qty ELSE 0 END) as sewing_total"),
                    DB::raw("SUM(CASE WHEN dp.mr_operation_type_id = 9 AND dp.status = 'Out' AND dp.prod_date = '{$today}' THEN dp.prod_qty ELSE 0 END) as wash_today"),
                    DB::raw("SUM(CASE WHEN dp.mr_operation_type_id = 9 AND dp.status = 'Out' AND dp.prod_date <= '{$today}' THEN dp.prod_qty ELSE 0 END) as wash_total"),
                    DB::raw("SUM(CASE WHEN dp.mr_operation_type_id = 3 AND dp.status = 'Out' AND dp.prod_date = '{$today}' THEN dp.prod_qty ELSE 0 END) as finished_today"),
                    DB::raw("SUM(CASE WHEN dp.mr_operation_type_id = 3 AND dp.status = 'Out' AND dp.prod_date <= '{$today}' THEN dp.prod_qty ELSE 0 END) as finished_total")
                )
                ->whereIn('dp.order_id', $orderIds)
                ->groupBy('dp.order_id')
                ->get()
                ->keyBy('order_id');

            $shipmentByOrder = DB::table('mbmcomm.export_child_po_info as ecpi')
                ->leftJoin('mbmcomm.export_master as em', 'em.id', '=', 'ecpi.export_master_id')
                ->select(
                    'ecpi.mr_order_entry_order_id as order_id',
                    DB::raw("SUM(CASE WHEN DATE(em.invoice_date) = '{$today}' THEN COALESCE(ecpi.inv_qty, 0) ELSE 0 END) as ship_today"),
                    DB::raw('SUM(COALESCE(ecpi.inv_qty, 0)) as ship_qty'),
                    DB::raw('MAX(em.invoice_date) as ship_date')
                )
                ->whereIn('ecpi.mr_order_entry_order_id', $orderIds)
                ->groupBy('ecpi.mr_order_entry_order_id')
                ->get()
                ->keyBy('order_id');
        }

        $details = $detailRows
            ->groupBy(function ($row) {
                return ($row->b_id ?? 0) . '|' . ($row->stl_no ?? 'N/A') . '|' . ($row->order_code ?? 'N/A') . '|' . ($row->prd_type_name ?? 'N/A') . '|' . ($row->order_qty ?? 0);
            })
            ->map(function ($group) use ($productionByOrder, $shipmentByOrder) {
                $first = $group->first();
                $poExFty = !empty($first->po_ex_fty) ? date('d-M-Y', strtotime($first->po_ex_fty)) : '-';
                $production = $productionByOrder[$first->order_id] ?? null;
                $shipment = $shipmentByOrder[$first->order_id] ?? null;

                return [
                    'buyer' => $first->b_shortname ?: $first->b_name ?: '-',
                    'style' => $first->stl_no ?: '-',
                    'order' => $first->order_code ?: '-',
                    'des' => $first->prd_type_name ?: '-',
                    'order_qty' => (float) ($first->order_qty ?? 0),
                    'del_date' => $poExFty,
                    'cutting_today' => (float) ($production->cutting_today ?? 0),
                    'cutting_total' => (float) ($production->cutting_total ?? 0),
                    'sew_today' => (float) ($production->sewing_today ?? 0),
                    'sew_total' => (float) ($production->sewing_total ?? 0),
                    'wash_today' => (float) ($production->wash_today ?? 0),
                    'wash_total' => (float) ($production->wash_total ?? 0),
                    'finished_today' => (float) ($production->finished_today ?? 0),
                    'finished_total' => (float) ($production->finished_total ?? 0),
                    'ship_today' => (float) ($shipment->ship_today ?? 0),
                    'ship_qty' => (float) ($shipment->ship_qty ?? 0),
                    'shipment_percent' => (float) ($first->order_qty ?? 0) > 0
                        ? round(((float) ($shipment->ship_qty ?? 0) / (float) $first->order_qty) * 100, 2)
                        : 0,
                ];
            })
            ->values();

        $handle = fopen('php://temp', 'w+');
        fputcsv($handle, ['#', 'Buyer', 'Style', 'Order', 'Des', 'Order Qty', 'Ex-Fty Date', 'Cutting Today', 'Cutting Total', 'Sew Today', 'Sew Total', 'Wash Today', 'Wash Total', 'Finished Today', 'Finished Total', 'Today Ship', 'Ship Qty', 'Shipment %']);
        foreach ($details as $index => $row) {
            fputcsv($handle, [
                $index + 1,
                $row['buyer'],
                $row['style'],
                $row['order'],
                $row['des'],
                $row['order_qty'],
                $row['del_date'],
                $row['cutting_today'],
                $row['cutting_total'],
                $row['sew_today'],
                $row['sew_total'],
                $row['wash_today'],
                $row['wash_total'],
                $row['finished_today'],
                $row['finished_total'],
                $row['ship_today'],
                $row['ship_qty'],
                $row['shipment_percent'],
            ]);
        }
        rewind($handle);
        $csv = stream_get_contents($handle);
        fclose($handle);
        $csv = "\xEF\xBB\xBF" . $csv;

        $fileName = 'shipment-monitoring-details-' . date('Ymd-His') . '.csv';

        return response($csv, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $fileName . '"',
        ]);
    }
}
