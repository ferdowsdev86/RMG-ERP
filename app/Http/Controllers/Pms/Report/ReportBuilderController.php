<?php

namespace App\Http\Controllers\Pms\Report;

use App\Exports\BillReceive\ReportBuilderExport;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

class ReportBuilderController extends Controller
{
    public function index(Request $request){
        $data['lastSegment'] = request()->segment(count(request()->segments()));
        $year = $request->year ?? date('Y');
        $yearMonth = $request->year_month ?? date('Y-m');
        $data['input'] = $request->all();
        $data['year'] = $year;
        $data['yearMonth'] = $yearMonth;
        $data['fromMonYear'] = date('Y-m');
        $data['toMonYear'] = date('Y-m', strtotime('+5 months'));
        $data['date'] = date('Y-m-d');
        $data['unitList'] = collect(unit_authorization_by_id())->pluck('hr_unit_short_name', 'hr_unit_id');
        return view('pms.reports.index', compact('data'));
    }

    public function report_data(Request $request)
    {
        $result['type'] = 'success';
        $result['total_order'] = 0;
        $result['total_cm'] = 0;
        $result['total_wash'] = 0;
        $result['total_fob'] = 0;
        $result['year'] = '';
        $result['month'] = '';
        $input = $request->all();

        if (!isset($request->unit)) {
            $input['unit'] = [];
        }
        try {
            $result['data'] = $this->grnSummaryReportData($input);
            $result['input'] = $input;
            $urldata = http_build_query($input) . "\n";
            $result['url_data'] = url("/merch/reports/builder?$urldata&export=excel");
            if (isset($input['export']) && $input['export'] == 'excel') {
                $filename = str_replace(' ', '-', ucwords(str_replace('_', ' ', $input['report_type'])) . ' Report');
                $filename .= '.xlsx';
                return Excel::download(new ReportBuilderExport($result, 'report_builder'), $filename);
            }
        } catch (\Exception $e) {
            $result['type'] = 'error';
            $result['message'] = $e->getMessage();
        }
        return response()->json($result);
    }

    protected function grnSummaryReportData($input)
    {
        $from_date = \Carbon\Carbon::parse($input['from_date'])->startOfDay();
        $to_date = \Carbon\Carbon::parse($input['to_date'])->endOfDay();
        $resultQuery = DB::table("pms.goods_received_items as gri")
                    ->select('gri.id', 'grn.grn_status','gri.product_id', 'gri.qty', 'po.reference_no as po_no','grn.reference_no as gatein_no','grn.grn_reference_no as grn_no','gri.challan_qty','grn.created_at as gatein_date','grn.grn_date')
                    ->join('pms.goods_received_notes as grn', 'gri.goods_received_note_id', 'grn.id')
                    ->join('pms.purchase_orders as po', 'grn.purchase_order_id', 'po.id')
                    ->when(!empty($from_date) && !empty($to_date), function($q) use ($from_date, $to_date) {
                        $q->whereBetween('grn.created_at', [$from_date, $to_date]);
                    })
                    ->when(isset($input['unit']) && count($input['unit']) > 0, function ($q) use ($input) {
                        $q->whereIn('po.hr_unit_id', $input['unit']);
                    });
        $data['result'] = $resultQuery->get();
        $data['challan_qty_total'] = round($resultQuery->sum('challan_qty'), 2);
        $data['grn_qty_total'] = round($resultQuery->sum('qty'), 2);
        $data['unitList']  = collect(unit_by_id())->pluck('hr_unit_short_name', 'hr_unit_id');
        $data['products_by_id'] = DB::table("pms.products")
                    ->pluck('name', 'id')
                    ->toArray();
        $data['inputs'] = $input;
        $data['stype'] = isset($input['summary_type']) ? $input['summary_type'] : 'na';
        return $data;
    }
}
