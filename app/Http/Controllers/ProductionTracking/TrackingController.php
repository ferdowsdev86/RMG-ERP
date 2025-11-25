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

    // public function productionDataBank(Request $request)
    // {
    //     return view('production.report.production-data-bank');
    // }

    public function productionDataBankList(Request $request)
    {
        // $monthInput = $request->input('month'); // "2024-11"
        // $year  = null;
        // $month = null;

        // if ($monthInput) {
        //     [$year, $month] = explode('-', $monthInput);  // "2024", "11"
        // }

        $month = $request->input('month');
        $year = $request->input('year');

        $unitId = $request->input('unit_id', 1);

        // 1) Get all PO header rows (main info)
        $pos = DB::table('mr_purchase_order as mpo')
            ->selectRaw("
                mpo.po_id,
                hu.hr_unit_short_name,
                mpo.po_no,
                mpo.po_qty,
                mpo.po_ex_fty,
                moe.order_code,
                moe.order_qty,
                mb.b_name,
                mb.b_shortname,
                mc.cnt_name,
                mmc.clr_name,
                ms.se_name,
                mst.stl_no,
                mbr.br_name,
                CASE 
                    WHEN mpo.audit_status = 1 THEN 'Audit'
                    ELSE 'Not Audit'
                END AS audit_status
            ")
            ->leftJoin('mr_order_entry as moe', 'moe.order_id', '=', 'mpo.mr_order_entry_order_id')
            ->leftJoin('mr_buyer as mb', 'mb.b_id', '=', 'moe.mr_buyer_b_id')
            ->leftJoin('mr_country as mc', 'mc.cnt_id', '=', 'mpo.po_delivery_country')
            ->leftJoin('mr_material_color as mmc', 'mmc.clr_id', '=', 'mpo.clr_id')
            ->leftJoin('mr_season as ms', 'ms.se_id', '=', 'moe.mr_season_se_id')
            ->leftJoin('mr_style as mst', 'mst.stl_id', '=', 'moe.mr_style_stl_id')
            ->leftJoin('mr_brand as mbr', 'mbr.br_id', '=', 'moe.mr_brand_br_id')
            ->leftJoin('hr_unit as hu', 'hu.hr_unit_id', '=', 'moe.unit_id')
            ->where('hu.hr_unit_id', $unitId)
            ->when($year, function ($q) use ($year) {
                $q->whereYear('mpo.po_ex_fty', $year);
            })
            ->when($month, function ($q) use ($month) {
                $q->whereMonth('mpo.po_ex_fty', $month);
            })
            ->orderBy('mpo.po_ex_fty', 'asc')
            ->get();

        if ($pos->isEmpty()) {
            return response()->json([]);
        }

        $poIds = $pos->pluck('po_id')->toArray();

        // 2) Get all daily_productions + join pt_sewing_daily_line_targets (for cutting)
        $productions = DB::table('daily_productions as dp')
            ->leftJoin('pt_sewing_daily_line_targets as psdlt', 'psdlt.id', '=', 'dp.pt_daily_line_target_id')
            ->leftJoin('hr_line as hl', 'hl.hr_line_id', '=', 'psdlt.hr_line_id')
            ->leftJoin('hr_floor as hf', 'hf.hr_floor_id', '=', 'psdlt.hr_floor_id')
            ->whereIn('dp.po_id', $poIds)
            ->select(
                'dp.*',
                'psdlt.id as target_id',
                'psdlt.hr_line_id as target_line',
                'psdlt.hr_floor_id as target_floor',
                'psdlt.target_qty as target_qty',
                'hl.hr_line_name as target_line_name',
                'hf.hr_floor_name as target_floor_name'
            )
            ->orderBy('dp.prod_date', 'asc')
            ->get();

        // Group by po_id
        $groupedByPo = $productions->groupBy('po_id');

        // helper: normalize status to string like 'in' or 'out'
        $normalizeStatus = function ($status) {
            $s = strtolower((string) $status);
            if (in_array($s, ['1', 'in', 'true', 'entered'], true)) {
                return 'in';
            }
            if (in_array($s, ['2', 'out', 'false', 'exited'], true)) {
                return 'out';
            }
            // fallback: return raw lower string
            return $s;
        };

        // helper closure to shape rows with pt details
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

        // 3) Build final structure – ALL rows per type + in/out (corrected filtering)
        $result = $pos->map(function ($po) use ($groupedByPo, $normalizeStatus, $mapRowWithPt) {
            $poProductions = $groupedByPo->get($po->po_id, collect());

            // filter helper for operation type + status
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

            // Wash (optional)
            $washInRows  = $filterByOpAndStatus(4, 'in');
            $washOutRows = $filterByOpAndStatus(4, 'out');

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
                'se_name'            => $po->se_name,
                'stl_no'             => $po->stl_no,
                'br_name'            => $po->br_name,
                'audit_status'       => $po->audit_status,

                // corrected in/out arrays (mapped)
                'cutting_in'   => $cuttingInRows->map($mapRowWithPt)->values(),
                'cutting_out'  => $cuttingOutRows->map($mapRowWithPt)->values(),
                'sewing_in'    => $sewingInRows->map($mapRowWithPt)->values(),
                'sewing_out'   => $sewingOutRows->map($mapRowWithPt)->values(),
                'finishing_in' => $finishingInRows->map($mapRowWithPt)->values(),
                'finishing_out'=> $finishingOutRows->map($mapRowWithPt)->values(),
                'wash_in'      => $washInRows->map($mapRowWithPt)->values(),
                'wash_out'     => $washOutRows->map($mapRowWithPt)->values(),
            ];
        });

        return response()->json($result);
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