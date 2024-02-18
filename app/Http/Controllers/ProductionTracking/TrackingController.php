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