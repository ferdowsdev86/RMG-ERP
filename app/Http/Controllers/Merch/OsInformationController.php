<?php

namespace App\Http\Controllers\Merch;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class OsInformationController extends Controller
{
    public function index()
    {
        $data['unit_list']  = DB::table('mbm_os.os_units')->select('id', 'unit_name', 'shortcode')->get();
        $data['buyer_list'] = DB::table('mr_buyer')->select('b_id', 'b_name', 'b_shortname')->get();
        $data['style_list'] = DB::table('mbm_os.os_orders')->select('style')->distinct()->whereNotNull('style')->orderBy('style')->get();
        $data['os_orders']  = DB::table('mbm_os.os_orders')->select('id', 'os_order_code', 'mr_order_code')->get();

        return view('merch.os-information.index', compact('data'));
    }

    public function dataTable(Request $request)
    {
        try {
            $fromDate = $request->from_date ?? null;
            $toDate   = $request->to_date   ?? null;
            $hasDate  = $fromDate && $toDate;

            // Ship Qty per ERP order filtered by vessel_sail if dates given
            $shipSub = DB::table('mbmcomm.export_child_po_info as ecpi_s')
                ->join('mbmcomm.export_master as em_s', 'em_s.id', '=', 'ecpi_s.export_master_id')
                ->select('ecpi_s.mr_order_entry_order_id', DB::raw('SUM(ecpi_s.inv_qty) as total_ship'))
                ->when($hasDate, fn($q) => $q->whereBetween('em_s.vessel_sail', [$fromDate, $toDate]))
                ->groupBy('ecpi_s.mr_order_entry_order_id');

            // PO Ship per PO filtered by vessel_sail if dates given
            $poShipSub = DB::table('mbmcomm.export_child_po_info as ecpi_p')
                ->join('mbmcomm.export_master as em_p', 'em_p.id', '=', 'ecpi_p.export_master_id')
                ->select('ecpi_p.mr_purchase_order_id', DB::raw('SUM(ecpi_p.inv_qty) as inv_qty'))
                ->when($hasDate, fn($q) => $q->whereBetween('em_p.vessel_sail', [$fromDate, $toDate]))
                ->groupBy('ecpi_p.mr_purchase_order_id');

            // PO Sewing per PO from os_daily_productions
            $sewingSub = DB::table('mbm_os.os_daily_productions')
                ->select('po_id', DB::raw('SUM(sewing_qty) as total_sewing'))
                ->where('po_id', '>', 0)
                ->groupBy('po_id');

            $rows = DB::table('mr_order_entry as o')
                ->join('mbm_os.os_orders as os', 'os.mr_order_id', '=', 'o.order_id')
                ->join('mbm_os.os_order_color as oc', 'oc.os_order_id', '=', 'os.id')
                ->join('mbm_os.os_units as pou', 'pou.id', '=', 'oc.os_unit_id')
                ->join('mr_buyer as b', 'b.b_id', '=', 'o.mr_buyer_b_id')
                ->leftJoin('hr_unit as hu', 'hu.hr_unit_id', '=', 'o.unit_id')
                ->leftJoin('hr_unit as pu', 'pu.hr_unit_id', '=', 'o.prod_unit')
                ->leftJoin('mr_style as ms', 'ms.stl_id', '=', 'o.mr_style_stl_id')
                ->leftJoin('mr_purchase_order as mpo', 'mpo.po_id', '=', 'oc.po_id')
                ->leftJoinSub($shipSub,   'dp',    'dp.mr_order_entry_order_id', '=', 'o.order_id')
                ->leftJoinSub($sewingSub, 'dp_po', 'dp_po.po_id',                '=', 'oc.po_id')
                ->leftJoinSub($poShipSub, 'ecpi',  'ecpi.mr_purchase_order_id',  '=', 'oc.po_id')
                ->select(
                    'o.order_id',
                    'os.id as os_order_id',
                    // ERP section
                    'o.order_code as erp_order_no',
                    'o.order_qty',
                    'b.b_name as buyer_name',
                    'hu.hr_unit_short_name as contract_unit',
                    'pu.hr_unit_short_name as production_unit',
                    'ms.stl_no as style',
                    DB::raw('COALESCE(dp.total_ship, 0) as ship_qty'),
                    // ERP PO section
                    'mpo.po_no as erp_po_no',
                    DB::raw('COALESCE(mpo.po_qty, 0) as erp_po_qty'),
                    // OS section
                    'os.os_order_code',
                    'pou.shortcode as os_factory',
                    'os.style as gsl_style',
                    'os.order_qty as gsl_order_qty',
                    'os.cm as gsl_original_cm',
                    'os.cm as os_rate',
                    'os.type as order_type',
                    // PO section
                    'oc.po_no',
                    DB::raw('COALESCE(dp_po.total_sewing, 0) as po_sewing'),
                    DB::raw('COALESCE(ecpi.inv_qty, 0) as po_ship')
                )
                ->where('os.order_qty', '>', 0)
                ->when(!empty($request->unit_id),     fn($q) => $q->whereIn('os.os_unit_id', $request->unit_id))
                ->when(!empty($request->buyer_id),    fn($q) => $q->whereIn('o.mr_buyer_b_id', $request->buyer_id))
                ->when(!empty($request->style),       fn($q) => $q->whereIn('os.style', $request->style))
                ->when(!empty($request->os_order_id), fn($q) => $q->whereIn('os.id', $request->os_order_id))
                // When date range given, only show POs with shipments in that period
                ->when($hasDate, fn($q) => $q->where('ecpi.inv_qty', '>', 0))
                ->orderBy('o.order_id', 'desc')
                ->orderBy('os.id', 'asc')
                ->orderBy('oc.id', 'asc')
                ->get();

            // Group: order_id → os_order_id → po rows
            $grouped = [];
            foreach ($rows as $row) {
                $grouped[$row->order_id][$row->os_order_id][] = $row;
            }

            $result = [];
            $serial = 1;

            foreach ($grouped as $osOrderGroups) {
                // total rows for ERP rowspan
                $erpRowspan = array_sum(array_map('count', $osOrderGroups));
                $erpFirst   = true;

                foreach ($osOrderGroups as $poRows) {
                    $osRowspan    = count($poRows);
                    $osFirst      = true;
                    $osShipQty    = collect($poRows)->sum('po_ship');

                    foreach ($poRows as $row) {
                        $result[] = [
                            // ERP columns (rowspan = erpRowspan, shown only on first row)
                            'serial'          => $erpFirst ? $serial : null,
                            'erp_rowspan'     => $erpFirst ? $erpRowspan : 0,
                            'contract_unit'   => $row->contract_unit,
                            'production_unit' => $row->production_unit,
                            'buyer_name'      => $row->buyer_name,
                            'erp_order_no'    => $row->erp_order_no,
                            'style'           => $row->style,
                            'order_qty'       => $row->order_qty,
                            'ship_qty'        => $row->ship_qty,
                            // ERP PO columns (individual per row)
                            'erp_po_no'       => $row->erp_po_no,
                            'erp_po_qty'      => $row->erp_po_qty,
                            // OS columns (rowspan = osRowspan, shown only on first PO row)
                            'os_rowspan'      => $osFirst ? $osRowspan : 0,
                            'os_order_code'   => $row->os_order_code,
                            'os_factory'      => $row->os_factory,
                            'gsl_style'       => $row->gsl_style,
                            'gsl_order_qty'   => $row->gsl_order_qty,
                            'gsl_original_cm' => $row->gsl_original_cm,
                            'os_rate'         => $row->os_rate,
                            'order_type'      => $row->order_type,
                            'os_ship_qty'     => $osFirst ? $osShipQty : null,
                            // PO columns (individual each row)
                            'po_no'           => $row->po_no,
                            'po_sewing'       => $row->po_sewing,
                            'po_ship'         => $row->po_ship,
                        ];
                        $erpFirst = false;
                        $osFirst  = false;
                    }
                }
                $serial++;
            }

            return response()->json(['type' => 'success', 'data' => $result]);
        } catch (\Exception $e) {
            return response()->json(['type' => 'error', 'message' => $e->getMessage()]);
        }
    }

    public function store(Request $request) { return response()->json([]); }
    public function show($id) { return response()->json([]); }
    public function update(Request $request, $id) { return response()->json([]); }
    public function destroy($id) { return response()->json([]); }
}
