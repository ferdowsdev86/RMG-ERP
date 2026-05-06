<?php

namespace App\Http\Controllers\Merch\Reports;

use DB, Str;
use PDF;
use Excel;
use DateTime;
use stdClass;
use DatePeriod;
use DateInterval;
use App\Models\Hr\Line;
use App\Models\Hr\Unit;
use App\Models\Merch\Brand;
use App\Models\Merch\Style;
use Illuminate\Http\Request;
use App\Models\Merch\OrderEntry;
use App\Models\Merch\MrTnaAction;
use App\Models\Merch\TnaTemplate;
use App\Models\Merch\GarmentsType;
use App\Models\Merch\PurchaseOrder;
use App\Http\Controllers\Controller;
use App\Models\Merch\TnaActionHistory;
use App\Exports\Merch\ReportBuilderExport;
use App\Exports\Merch\OrderDetailsReportExport;
use App\Exports\Merch\OrderPODetailsReportExport;
use Carbon\Carbon;

class ReportBuilderController extends Controller
{

    public function __construct()
    {
        ini_set('zlib.output_compression', 1);
        ini_set('max_execution_time', 800);
    }

    public function index(Request $request)
    {
        /*$data['lastSegment'] = request()->segment(count(request()->segments()));
        // dd($data);
        $year = $request->year ?? date('Y');
        $yearMonth = $request->year_month ?? date('Y-m');
        $data['input'] = $request->all();
        // $data['reportType'] = ['Style Details' => 'style_details'];
        $data['year'] = $year;
        $data['yearMonth'] = $yearMonth;
        $data['fromMonYear'] = date('Y-m');
        $data['toMonYear'] = date('Y-m', strtotime('+5 months'));
        $data['date'] = date('Y-m-d', strtotime('-1 day'));
        $data['unitList'] = collect(unit_authorization_by_id())->pluck('hr_unit_short_name', 'hr_unit_id');
        $data['buyers'] = collect(buyer_by_id())->map(function ($buyer) {
            return collect($buyer)->only(['b_id', 'b_name']);
        })->values();
        $data['brands'] = Brand::select('br_id', 'br_name')->get();
        // dd( $data['brands'] );
        $data['product_types'] = DB::table('mr_product_type')->select('prd_type_id', 'prd_type_name')->orderBy('status', 'desc')->get();
        $data['garment_types'] = DB::table('mr_garment_type')->select('gmt_id', 'gmt_name')->get();
        $data['styles'] = [];
        $data['orders'] = [];
        $data['reqMonth'] = [date('M-Y'), date('M-Y', strtotime('+1 month'))];
        $data['role'] = auth()->user()->hasRole('Super Admin') || auth()->user()->canany(['File Search']) ? true : false;
        try {
            // $data['oracle_files'] = $data['role'] ? oracle_db()->table('ELC')->select('fno')->whereNull('closedt')->distinct()->get() : [];
            $data['oracle_files'] = [];
        } catch (\Exception $e) {
            $data['oracle_files'] = [];
        }
        $data['erp_files'] = DB::table('cm_file')->select('id','file_no')->orderBy('file_no','asc')->get();
        $data['items'] = DB::table('mr_cat_item')
            ->select('id', 'item_name')
            ->get();*/
        return view('merch.reports.index');
    }

    public function attributes(Request $request)
    {
        $result['type'] = 'error';
        try {
            // $data['lastSegment'] = request()->segment(count(request()->segments()));
            $year = $request->year ?? date('Y');
            $yearMonth = $request->year_month ?? date('Y-m');
            $data['input'] = $request->all();
            // $data['reportType'] = ['Style Details' => 'style_details'];
            $data['year'] = $year;
            $data['yearMonth'] = $yearMonth;
            $data['fromMonYear'] = date('Y-m');
            $data['toMonYear'] = date('Y-m', strtotime('+5 months'));
            $data['date'] = date('Y-m-d', strtotime('-1 day'));
            $data['unitList'] = collect(unit_authorization_by_id())->pluck('hr_unit_short_name', 'hr_unit_id');
            $data['buyers'] = collect(buyer_by_id())->map(function ($buyer) {
                return collect($buyer)->only(['b_id', 'b_name']);
            })->values();
            $data['brands'] = Brand::select('br_id', 'br_name')->get();
            // dd( $data['brands'] );
            $data['product_types'] = DB::table('mr_product_type')->select('prd_type_id', 'prd_type_name')->orderBy('status', 'desc')->get();
            $data['garment_types'] = DB::table('mr_garment_type')->select('gmt_id', 'gmt_name')->get();
            $data['styles'] = [];
            // $data['styles'] = DB::table('mr_style')->select('stl_id', 'stl_no')->get();
            /*$data['orders'] = DB::table('mr_order_entry')
                ->whereIn('mr_buyer_b_id', auth()->user()->buyer_permissions())
                ->select('order_id', 'order_code')
                ->get();*/
            $data['orders'] = [];
            $data['reqMonth'] = [date('M-Y'), date('M-Y', strtotime('+1 month'))];
            $data['role'] = auth()->user()->hasRole('Super Admin') || auth()->user()->canany(['File Search']) ? true : false;
            $data['oracle_files'] = [];
            $data['erp_files'] = DB::table('cm_file')->select('id','file_no')->orderBy('file_no','asc')->get();
            $data['items'] = DB::table('mr_cat_item')
                ->select('id', 'item_name')
                ->get();
            $result['values'] = $data;
            $result['type'] = 'success';
        } catch (\Exception $e) {
            $result['message'] = $e->getMessage();
        }
        return response()->json($result);
    }

    public function tna_style_order_templates_data(Request $request)
    {
        if ((int) $request->buyer) {
            if ($request->type == 'Style') {
                $data['styles'] = $this->style_list((int) $request->buyer);
                $data['templates'] = $this->template_list((int) $request->buyer, 1); //1=Style Templates
            } elseif ($request->type == 'Order') {
                $data['orders'] = $this->order_list((int) $request->buyer, null);
                $data['templates'] = $this->template_list((int) $request->buyer, 2); //2=Order Templates
            } else {
                $data['styles'] = $this->style_list((int) $request->buyer);
                $data['orders'] = $this->order_list((int) $request->buyer, null);
                $data['templates'] = $this->template_list((int) $request->buyer, 2);
            }
            return response()->json($data);
        }
    }

    public function style_wise_order_list(Request $request)
    {

        $orders = $this->order_list((int) $request->buyer, (int) $request->style);
        return response()->json($orders);
    }

    protected function style_list(int $buyer_id)
    {
        return DB::table('mr_tna_action as mta')
            ->selectRaw('ms.stl_id,ms.stl_no')
            ->join('mr_style as ms', 'mta.tna_action_id', '=', 'ms.stl_id')
            ->where('mta.tna_action_type', 1)
            ->where('ms.mr_buyer_b_id', $buyer_id)
            ->groupBy('mta.tna_action_id')
            ->get();
    }

    protected function order_list(int $buyer_id, int $style_id = null)
    {
        return DB::table('mr_tna_action as mta')
            ->selectRaw('mo.order_id,mo.order_code')
            ->join('mr_order_entry as mo', 'mta.tna_action_id', '=', 'mo.order_id')
            ->where('mta.tna_action_type', 2)
            ->where('mo.mr_buyer_b_id', $buyer_id)
            ->when($style_id, function ($q) use ($style_id) {
                $q->where('mo.mr_style_stl_id', $style_id);
            })
            ->groupBy('mta.tna_action_id')
            ->get();
    }

    public function template_list(int $buyer_id, int $type = null)
    {
        $templates = DB::table('mr_tna_buyer_template as mtb')
            ->select('mt.id', 'mt.tna_temp_name')
            ->join('mr_tna_template as mt', 'mtb.mr_tna_template_id', '=', 'mt.id')
            ->where('mtb.mr_buyer_b_id', (int) $buyer_id)
            ->when($type, function ($q) use ($type) {
                $q->where('mt.type', $type);
            })
            ->get();
        if($templates->isEmpty()) {
            $templates = DB::table('mr_tna_template')
                ->when($type, function ($q) use ($type) {
                    $q->where('type', $type);
                })
                ->select('id', 'tna_temp_name')
                ->get();
        }
        return $templates;
    }

    public function report_data(Request $request)
    {
        // dd($request->all());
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
        if (!isset($request->buyer)) {
            $input['buyer'] = [];
        }
        if (!isset($request->brand)) {
            $input['brand'] = [];
        }
        try {
            if ($input['report_type'] == 'shipment_schedule') {
                if (isset($input['brand'])) {
                    $input['brand'] = collect(DB::table('mr_brand')->whereIn('br_id', $input['brand'])->get('br_name'))->pluck('br_name')->all();
                }
                if (isset($input['style'])) {
                    $input['style'] = collect(DB::table('mr_style')->whereIn('stl_id', $input['style'])->get())->pluck('stl_no');
                }
                if (isset($input['order'])) {
                    $input['order'] = DB::table('mr_order_entry')->where('order_id', $input['order'])->value('order_code');
                }
            }

            if (in_array($input['report_type'],['order_details','order_consumption_monitoring','order_reconciliation','order_po_details','pi_details','pcd_incorrect']) ) {

                if (isset($input['brand'])) {
                    $input['brand'] = collect(DB::table('mr_brand')->whereIn('br_id', $input['brand'])->get('br_name'))->pluck('br_name')->all();
                }
                if (isset($input['style'])) {
                    if(!empty($input['style']) && !is_array($input['style'])) {
                        $input['style'] = [$input['style']];
                    }
                    $input['style'] = collect(DB::table('mr_style')->whereIn('stl_id', $input['style'])->get())->pluck('stl_no');
                }
                if (isset($input['order'])) {
                    $input['order'] = DB::table('mr_order_entry')->where('order_id', $input['order'])->value('order_code');
                }
            }
            if ($input['report_type'] == 'style_details') //Style Details Report
            {
                $data = collect($this->styleDetailsReportData($input))->all();
            } elseif ($input['report_type'] == 'production_status') { //Production Status Report
                $data = $this->productionStatusReportData();
            } elseif ($input['report_type'] == 'production') { //Production Report
                $data = $this->productionReportData($input);
            } elseif ($input['report_type'] == 'order_details' || $input['report_type'] == 'pcd_incorrect') { //Order Details Report
                $data = $this->orderDetailsReportData($input);
            } elseif ($input['report_type'] == 'order_consumption_monitoring') { //Order Details Report
                $data = $this->orderConsumptionMonitoringReportData($input);
            }  elseif ($input['report_type'] == 'order_reconciliation') { //Order Details Report
                $data = $this->orderReconciliationReportData($input);
            } elseif ($input['report_type'] == 'order_po_details') { //Order PO Details Report
                $data = $this->orderPODetailsReportData($input);
            } elseif ($input['report_type'] == 'pi_details') { //PI Details Report
                $data = $this->piDetailsReportData($input);
            }  elseif ($input['report_type'] == 'pi_cad_review') { //PI Details Report
                $data = $this->piCadReveiwReportData($input);
            } elseif ($input['report_type'] == 'shipment_schedule') {
                $data = $this->shipmentScheduleReport($input);
            } elseif ($input['report_type'] == 'shipment_plan') {
                $data = $this->shipmentPlanReport($input);
            } elseif ($input['report_type'] == 'po_cutting_sheet') {
                $data = $this->poCuttingSheetReport($input);
                $result['input'] = $input;
                $result['data'] = $data;
                $result['view'] = view('merch.reports.po_cutting_table', compact('data'))->render();
                if (isset($input['export']) && $input['export'] == 'excel') {
                    $filename = str_replace(' ', '-', ucwords(str_replace('_', ' ', $input['report_type'])) . ' Report');
                    $filename .= '.csv';
                    return Excel::download(new ReportBuilderExport($result, 'report_builder'), $filename);
                }
                return response()->json($result);
            } elseif ($input['report_type'] == 'cutting_to_ship') {
                $data = $this->cuttingToShipReport($input);
                $result['input'] = $input;
                $result['data'] = $data;
                $urldata = http_build_query($input) . "\n";
                $result['url_data'] = url("/merch/reports/builder?$urldata&export=excel");
                if (isset($input['export']) && $input['export'] == 'excel') {
                    $filename = str_replace(' ', '-', ucwords(str_replace('_', ' ', $input['report_type'])) . ' Report');
                    $filename .= '.xlsx';
                    return Excel::download(new ReportBuilderExport($result, 'report_builder'), $filename);
                }
                return response()->json($result);
            } elseif ($input['report_type'] == 'sales_turnover') {
                $data = $this->salesTurnoverReport($input);
                $result['input'] = $input;
                $result['data'] = $data;
                $urldata = http_build_query($input) . "\n";
                $result['url_data'] = url("/merch/reports/builder?$urldata&export=excel");
                if (isset($input['export']) && $input['export'] == 'excel') {
                    $filename = str_replace(' ', '-', ucwords(str_replace('_', ' ', $input['report_type'])) . ' Report');
                    $filename .= '.xlsx';
                    return Excel::download(new ReportBuilderExport($result, 'report_builder'), $filename);
                }
                return response()->json($result);
            } elseif ($input['report_type'] == 'capacity_utilization' || $input['report_type'] == 'capacity_utilization_prod_unit_base') {
                $data = $this->capacityUtilizationReport($input);
                $result['input'] = $input;
                $result['data'] = $data;

                if (isset($input['export']) && $input['export'] == 'excel') {

                    $result['data']['reqMonth'] = [date('M-Y'), date('M-Y', strtotime('+1 month'))];
                    $filename = str_replace(' ', '-', ucwords(str_replace('_', ' ', $input['report_type'])) . ' Report');
                    if (isset($input['export_type']) && $input['export_type'] == 'pdf') {

                        $pdf = PDF::loadView('merch.reports.capacity-utilization-pdf', $result,[
                            'format' => 'A4-L'
                          ]);
                        return $pdf->download($filename.'.pdf');
                    }
                    $filename .= '.xlsx';
                    return Excel::download(new ReportBuilderExport($result, 'report_builder'), $filename);
                }
                return response()->json($result);
            } elseif ($input['report_type'] == 'load_vs_capacity') {
                $data = $this->loadVsCapacityReport($input);
                $result['input'] = $input;
                $result['data'] = $data;
                return response()->json($result);
            } elseif ($input['report_type'] == 'tna') {
                $data = $this->tnaReport($input);
            } elseif ($input['report_type'] == 'sample') {
                $data = $this->sampleReport($input);
                $result['input'] = $input;
                $result['data'] = $data;
                $result['view'] = view('merch.reports.sample_table', compact('data'))->render();
                return response()->json($result);
            } elseif ($input['report_type'] == 'bom_monitoring') {
                $data = $this->bomMonitoringReport($input);
                $result['input'] = $input;
                $result['data'] = $data;
                return response()->json($result);
            } elseif ($input['report_type'] == 'bom_monitoring_detail_report') {
                $data = $this->bomMonitoringDetailReport($input);
                $result['input'] = $input;
                $result['data'] = $data;
                return response()->json($result);

            } elseif ($input['report_type'] == 'raw_material_monitoring') {
                $data = $this->materialTransactionReport($input);
                $result['input'] = $input;
                $result['data'] = $data;
                return response()->json($result);
            } elseif ($input['report_type'] == 'planning_report') {
                $data = $this->planningReport($input);
                $result['input'] = $input;
                $result['data'] = $data;
                return response()->json($result);
            } elseif ($input['report_type'] == 'erp_stock') {
                $data = $this->erpStock($input);
                $result['input'] = $input;
                $result['data'] = $data;
                return response()->json($result);
            } elseif ($input['report_type'] == 'production_count') {
                return $this->productionCountReport($input);
            }  elseif ($input['report_type'] == 'defect_product') {
                $data = $this->defectProductReport($input);
                $result['input'] = $input;
                $result['data'] = $data;
                return response()->json($result);
            } elseif ($input['report_type'] == 'order_to_ship') {
                $data = $this->order_to_ship_report($input);
                $result['input'] = $input;
                $result['data'] = $data;
                return response()->json($result);
            }elseif($input['report_type'] == 'style_reconciliation'){
                $data = $this->styleReconciliationReport($input);
                $result['input'] = $input;
                $result['data'] = $data;
                return response()->json($result);
            }

            if ($input['report_type'] == 'production_status') {
                if (isset($input['buyer'])) {
                    $input['buyer'] = collect(DB::table('mr_buyer')->whereIn('b_id', $input['buyer'])->get('b_shortname'))->pluck('b_shortname')->all();
                }
            }

            if (in_array($input['report_type'],['shipment_schedule','order_details','order_consumption_monitoring','order_reconciliation','pcd_incorrect','style_details','order_po_details','pi_details', 'pi_cad_review','shipment_plan'])) {
                $getData = $data;
            } else {
                $getData = $this->getFilterAll($input, $data);
            }

            // Filter Report Data According To Search Parameters
            if ($input['report_type'] == 'order_details') {
                // dd(bn_money(round(collect($getData)->sum('total_order_fob'))));
                $result['total_order'] = collect($getData['buyer_wise_data'])->flatten(1)->sum('order_qty');
                $result['total_cm'] = round(collect($getData['buyer_wise_data'])->flatten(1)->sum('total_order_cm'));
                $result['total_wash'] = round(collect($getData['buyer_wise_data'])->flatten(1)->sum('total_order_wash'));
                $result['total_fob'] = round(collect($getData['buyer_wise_data'])->flatten(1)->sum('total_order_fob'));

            }
            if ($input['report_type'] == 'order_consumption_monitoring') {
                // dd(bn_money(round(collect($getData)->sum('total_order_fob'))));
                $result['total_order'] = collect($getData)->flatten(1)->sum('order_qty');
                $result['total_cm'] = round(collect($getData)->flatten(1)->sum('total_order_cm'));
                $result['total_wash'] = round(collect($getData)->flatten(1)->sum('total_order_wash'));
                $result['total_fob'] = round(collect($getData)->flatten(1)->sum('total_order_fob'));

            }
            if ($input['report_type'] == 'pcd_incorrect') {
                // dd(bn_money(round(collect($getData)->sum('total_order_fob'))));
                $result['total_order'] = collect($getData)->sum('order_qty');
                $result['total_cm'] = round(collect($getData)->sum('total_order_cm'));
                $result['total_wash'] = round(collect($getData)->sum('total_order_wash'));
                $result['total_fob'] = round(collect($getData)->sum('total_order_fob'));

            }

            if ($input['report_type'] == 'order_po_details') {

                $result['total_order'] = collect($getData['buyer_wise_data'])->flatten(1)->sum('order_qty');
                $result['total_cm'] = round(collect($getData['buyer_wise_data'])->flatten(1)->sum('total_order_cm'));
                $result['total_wash'] = round(collect($getData['buyer_wise_data'])->flatten(1)->sum('total_order_wash'));
                $result['total_fob'] = round(collect($getData['buyer_wise_data'])->flatten(1)->sum('total_order_fob'));
                $result['total_po'] = collect($getData['buyer_wise_data'])->flatten(1)->sum('total_po');
                $result['total_po_value'] = collect($getData['buyer_wise_data'])->flatten(1)->sum('total_po_value');
                $result['total_export_po'] = collect($getData['buyer_wise_data'])->flatten(1)->sum('total_export_po');
                $result['total_hub_export_po'] = collect($getData['buyer_wise_data'])->flatten(1)->sum('total_hub_export_po');
                $result['total_hub_export_po_value'] = collect($getData['buyer_wise_data'])->flatten(1)->sum('total_hub_export_po_value');
                $result['total_export_po_value'] = collect($getData['buyer_wise_data'])->flatten(1)->sum('total_export_po_value');
                $result['total_this_export_po'] = collect($getData['buyer_wise_data'])->flatten(1)->sum('total_this_export_po');
                $result['total_this_export_po_value'] = collect($getData['buyer_wise_data'])->flatten(1)->sum('total_this_export_po_value');

            }
            // dd($result);
            if ($input['report_type'] == 'shipment_schedule') {
                if (isset($input['unit']) && count($input['unit']) > 0) {
                    $unit = '';
                    $count = count($input['unit']);
                    foreach ($input['unit'] as $i => $u) {
                        if (!(int) $u) {
                            $unit .= $u . ($count == 1 ? '' : ', ');
                        }
                    }
                    $result['unit'] = $unit;
                } else {
                    $result['unit'] = 'All';
                }
                if (isset($input['from_date']) && isset($input['to_date'])) {
                    if ($input['from_date'] != '' && $input['to_date'] != '') {
                        $result['from_date'] = date('Y-m-d', strtotime($input['from_date']));
                        $result['to_date'] = date('Y-m-d', strtotime($input['to_date']));
                    }
                }
                $result['total_po_qty'] = collect($getData)->sum('po_qty');
                $result['total_cm'] = collect($getData)->sum('cm');
                $result['total_wash'] = collect($getData)->sum('wsh');
                $result['total_fob'] = collect($getData)->sum('fob');

            }

            if ($input['report_type'] == 'style_details') {
                $result['total_cm'] = collect($getData)->sum('cm');
                $result['total_wash'] = collect($getData)->sum('wsh');
                $result['total_fob'] = collect($getData)->sum('fob');
            }

            // dd(count($result['total_order']));

            $urldata = http_build_query($input) . "\n";
            if (!in_array($input['report_type'], ['capacity_utilization', 'capacity_utilization_prod_unit_base', 'tna', 'shipment_plan'])) {
                $input['columns'] = collect($input['columns'])->sortBy('sl');
            }
            $result['data'] = $getData;
            $result['input'] = $input;
            $result['url_data'] = url("/merch/reports/builder?$urldata&export=excel");
            if (isset($input['export']) && $input['export'] == 'excel') {
                if($input['report_type'] == 'order_details')
                {
                    $filename = str_replace(' ', '-', ucwords(str_replace('_', ' ', (isset($input['show_details']) && $input['show_details'] == 'true' ? $input['report_type'] : 'Order Summary'))) . ' Report');
                }elseif($input['report_type'] == 'order_po_details'){
                    $filename = str_replace(' ', '-', ucwords(str_replace('_', ' ', (isset($input['show_details']) ? ($input['show_details'] == 'true' ? $input['report_type'] : 'Order PO Summary') : 'Order PO Wise Details'))) . ' Report');
                }else{
                    $filename = str_replace(' ', '-', ucwords(str_replace('_', ' ', $input['report_type'])) . ' Report');
                }
                $filename .= '.xlsx';
                return Excel::download(new ReportBuilderExport($result, 'report_builder'), $filename);
            }
        } catch (\Exception $e) {
            $result['type'] = 'error';
            $result['message'] = $e->getMessage();
        }
        return response()->json($result);
    }

    public function erpStock($input)
    {
        $styles = style_by_id();
        $query = DB::table("mbm_store_inventory.st_stocks as s")
                        ->select(
                            "hu.hr_unit_short_name as unit","o.mr_style_stl_id",
                            "s.item_id", "i.item_name", "i.item_code", "i.mcat_id", "o.order_code as order", "c.clr_name as color",
                            "a.art_name as article", "by.b_shortname as buyer", "s.garment_qty", "s.thread_brand",
                            "u.measurement_short_name as uom", "s.item_type", "s.acc_type", "s.issued_stock",
                            's.order_id', 's.item_id', DB::raw('SUM(receive_qty) as receive_qty'), DB::raw('SUM(receive_stock) as receive_stock'),
                            DB::raw('SUM(qty) as inventory_qty'), DB::raw('SUM(stock) as stock_qty'),
                            DB::raw('SUM(leftover_qty) as leftover_stock'),
                            DB::raw('SUM(issued_qty) as issue_qty'),
                            DB::raw('MAX(approved_consumption) as issue_consumption'),)
                        ->leftJoin("mr_cat_item as i", "i.id", "s.item_id")
                        ->leftJoin("mr_order_entry as o", "o.order_id", "s.order_id")
                        ->leftJoin("mr_material_color as c", "c.clr_id", "s.clr_id")
                        ->leftJoin("mr_article as a", "a.id", "s.art_id")
                        ->leftJoin("mr_buyer as by", "by.b_id", "o.mr_buyer_b_id")
                        ->leftJoin("uom as u", "u.id", "s.uom_id")
                        ->join("hr_unit as hu", "hu.hr_unit_id", "s.unit_id")
                        ->when(isset($input['unit']) && count($input['unit']) > 0, function ($q) use ($input) {
                            $q->whereIn('hu.hr_unit_short_name', $input['unit']);
                        })
                        ->when(isset($input['buyer']) && count($input['buyer']) > 0, function ($q) use ($input) {
                            $q->whereIn('o.mr_buyer_b_id', $input['buyer']);
                        })
                        ->when(isset($input['order']),function($q) use ($input){
                            $q->where('s.order_id', "=", $input['order']);
                        })
                        ->when(isset($input['category']),function($q) use ($input){
                            if($input['category'] == 1){
                                $q->where('i.mcat_id', "=", 1);
                            } elseif ($input['category'] == 2){
                                $q->where('i.mcat_id', ">", 1);
                            }
                        })
                        ->groupBy('s.order_id','s.item_id')
                        ->get();
        $query->transform(function ($item) use ($styles) {
            $styleId = $item->mr_style_stl_id;
            $item->style = isset($styles[$styleId]) ? $styles[$styleId]['stl_no'] : null;
            return $item;
        });
        return $query;
    }

    public function materialTransactionReport($input)
    {
        $data = [];
        $buyer = buyer_by_id();
        $item = item_by_id();

        $orderQuery = DB::table('mr_order_entry as a')
            ->leftJoin('mr_style as b', 'a.mr_style_stl_id', '=', 'b.stl_id')
            ->leftJoin('hr_unit as c', 'a.unit_id', '=', 'c.hr_unit_id')
            ->where('a.order_qty', '>', 0)
            ->select('a.order_id', 'a.order_code', 'a.order_qty', 'a.mr_buyer_b_id', 'a.order_delivery_date', 'a.pcd', 'b.stl_no', 'c.hr_unit_short_name')
            ->when(isset($input['style']) && count($input['style']) > 0, function ($q) use ($input) {
                $q->whereIn('b.stl_id', $input['style']);
            })
            ->when(isset($input['order']) && $input['order'] != '', function ($q) use ($input) {
                $q->where('a.order_id', $input['order']);
            })
            ->when(isset($input['from_date']) && isset($input['to_date']), function ($q) use ($input) {
                $fromDate = date('Y-m-d', strtotime($input['from_date']));
                $toDate = date('Y-m-d', strtotime($input['to_date']));
                $q->whereBetween('a.pcd', [$fromDate, $toDate]);
            })
            ->when(isset($input['unit']) && count($input['unit']) > 0, function ($q) use ($input) {
                $q->whereIn('c.hr_unit_short_name', $input['unit']);
            })
            ->when(isset($input['buyer']) && count($input['buyer']) > 0, function ($q) use ($input) {
                $q->whereIn('a.mr_buyer_b_id', $input['buyer']);
            });

        $order = $orderQuery->get();
        // Fetching order IDs
        $ordIds = $order->pluck('order_id')->unique()->toArray();

        $filteredItems = isset($input['items']) && count($input['items']) > 0 ? $input['items'] : [];

        // Fetching ord_bom_cost_bk data
        $ord_bom_cost_bk = DB::table('mr_order_bom_costing_booking as bom')
            ->select('bom.mr_cat_item_id', 'bom.order_id', 'bom.uom', 'bom.id as bom_cost_bk_id','m.clr_name', 'bom.item_description', 'bom.consumption', 'bom.extra_percent', 'bom.garments_qty', 'bom.precost_req_qty', 'bom.precost_unit_price', 'bom.precost_value', DB::raw('CASE WHEN bom.mr_material_category_mcat_id = "1" THEN "Fab" ELSE "Trims" END as main_item'), DB::raw('FORMAT(((bom.consumption / 100) * bom.extra_percent) + bom.consumption, 4) as unit_consumption'), 'bom.mr_material_category_mcat_id as cat_id')
            ->leftJoin('mr_material_color as m','bom.clr_id','=','m.clr_id')
            ->whereIn('bom.order_id', $ordIds)
            ->when(!empty($filteredItems), function($r) use($filteredItems){
                $r->whereIn('bom.mr_cat_item_id', $filteredItems);
            })
            ->orderBy('mr_material_category_mcat_id', 'asc')
            ->get()
            ->groupBy('order_id');
            // dd($ord_bom_cost_bk);
        // Fetching st_inventory data
        $st_inventory_records = DB::table('mbm_store_inventory.st_stocks')
            ->select('order_id', 'item_id', DB::raw('SUM(receive_qty) as receive_qty'), DB::raw('SUM(qty) as inventory_qty'), DB::raw('SUM(stock) as stock_qty'), DB::raw('SUM(leftover_qty) as leftover_stock'), DB::raw('SUM(issued_qty) as issue_qty'), DB::raw('MAX(approved_consumption) as issue_consumption'))
            ->whereIn('order_id', $ordIds)
            ->groupBy('order_id', 'item_id')
            ->get();

        // Add an array to store stock opening data
        $openingStock = [];
        if (isset($input['from_date'])) {
            // Calculate opening stock before the "from_date"
            $openingStockRecords = DB::table('mbm_store_inventory.st_stocks')
                ->select('order_id', 'item_id', DB::raw('SUM(qty) as opening_stock_qty'))
                ->whereIn('order_id', $ordIds)
                ->where('created_at', '<', date('Y-m-d', strtotime($input['from_date']))) // Before the "from_date"
                ->groupBy('order_id', 'item_id')
                ->get();

            // Store opening stock data for each order and item
            foreach ($openingStockRecords as $record) {
                $key = $record->order_id . '-' . $record->item_id;
                $openingStock[$key] = $record->opening_stock_qty;
            }
        }

        $st_inventory = [];

        $totalReceived = 0;
        $totalIssued = 0;
        $totalAvailable = 0;
        $totalOpeningStock = 0;

        foreach ($st_inventory_records as $record) {
            $key = $record->order_id . '-' . $record->item_id;
            $st_inventory[$key] = [
                'order_id' => $record->order_id,
                'item_id' => $record->item_id,
                'receive_qty' => $record->receive_qty,
                'stock_qty' => $record->stock_qty,
                'leftover_qty' => $record->leftover_stock,
                'inventory_qty' => $record->inventory_qty,
                'issue_consumption' => $record->issue_consumption,
                'issue_qty' => $record->issue_qty,
                'return_stock_qty' => $st_return[$key]->stock_qty??0,
                'return_leftover_qty' => $st_return[$key]->leftover_qty??0,
                'opening_stock_qty' => $openingStock[$key] ?? 0
            ];
            // Accumulate totals
            $totalReceived += $record->receive_qty;
            $totalIssued += $record->issue_qty;
            $totalAvailable += $record->inventory_qty - $record->issue_qty;
            $totalOpeningStock += $openingStock[$key] ?? 0;
        }

        // Fetching the fabric inventory data for orders
        $fabInv = DB::table('mbm_store_inventory.st_inspection_fabric as f')
            ->select('f.order_id', 'gid.mr_cat_item_id as item_id', 'gid.created_at', 'gid.mr_order_bom_costing_booking_id as obcb_id', DB::raw('SUM(CASE WHEN f.act_yds > 0 THEN f.act_yds ELSE f.inv_yds END) as act_yds'), DB::raw('SUM(inv.qty) as bin_qty'))
            ->leftJoin('mbm_store_inventory.gate_in_details as gid', 'f.gi_child_id', 'gid.id')
            ->leftJoin('mbm_store_inventory.st_inventory as inv', 'inv.roll', '=', 'f.roll_no')
            // ->whereNull('inv.qty')
            ->whereIn('f.order_id', $ordIds)
            ->groupBy('gid.mr_order_bom_costing_booking_id')
            ->get()
            ->keyBy('obcb_id');
        // Fetching the trims inventory data for orders trimsInv
        $trimsDetails = DB::table('mbm_store_inventory.st_accessories_details as f')
            ->select('f.order_id', 'gid.mr_cat_item_id as item_id', 'gid.created_at', 'gid.mr_order_bom_costing_booking_id as obcb_id', DB::raw('SUM(CASE WHEN f.qty > 0 THEN f.qty ELSE f.receive_qty END) as act_yds'))
            ->leftJoin('mbm_store_inventory.gate_in_details as gid', 'f.gate_in_details_id', 'gid.id')
            ->whereIn('f.order_id', $ordIds)
            ->groupBy('gid.mr_order_bom_costing_booking_id')
            ->get()
            ->keyBy('obcb_id');
        $trimsInv = DB::table('mbm_store_inventory.st_inventory as f')
            ->select('f.order_id', 'f.item_id', 'gid.mr_order_bom_costing_booking_id as obcb_id', DB::raw('SUM(f.qty) as bin_qty'))
            ->leftJoin('mbm_store_inventory.gate_in_details as gid', 'f.gate_in_details_id', 'gid.id')
            ->whereIn('f.order_id', $ordIds)
            ->groupBy('gid.mr_order_bom_costing_booking_id')
            ->get()
            ->keyBy('obcb_id');
        // Fetching buyer, supplier and item data
        $buyer = buyer_by_id();
        $item = item_by_id();
        // dd($pi_details);
        // Processing each order
        collect($order)->each(function ($q) use ($buyer, $item, $ord_bom_cost_bk, $st_inventory, $fabInv, $trimsInv, $trimsDetails) {
            // Adding buyer information to the order
            $q->buyer = $buyer[$q->mr_buyer_b_id]->b_shortname ?? null;

            // Adding order BOM cost breakdown
            $q->ord_bom_cost_bk = isset($ord_bom_cost_bk[$q->order_id]) ? $ord_bom_cost_bk[$q->order_id]->groupBy('main_item') : null;

            // Processing each BOM cost breakdown item
            collect($q->ord_bom_cost_bk)->each(function ($z, $key) use ($item, $st_inventory, $q, $fabInv, $trimsInv, $trimsDetails) {
                collect($z)->each(function ($p) use ($item, $st_inventory, $q, $fabInv, $trimsInv, $trimsDetails) {
                    // Adding item name to the BOM cost breakdown item
                    $p->item_name = $item[$p->mr_cat_item_id]->item_name ?? null;
                    if($p->cat_id == 1){
                        $actYds = $fabInv[$p->bom_cost_bk_id]->act_yds??0;
                        $binYds = $fabInv[$p->bom_cost_bk_id]->bin_qty??0;
                        $gateInDate = $fabInv[$p->bom_cost_bk_id]->created_at??null;
                    }else{
                        $actYds = $trimsDetails[$p->bom_cost_bk_id]->act_yds??0;
                        $binYds = $trimsInv[$p->bom_cost_bk_id]->bin_qty??0;
                        $gateInDate = $trimsInv[$p->bom_cost_bk_id]->created_at??null;
                    }
                    $p->incomplete_qty = $actYds-$binYds;
                    $p->gate_in_date = $gateInDate != null?date('Y-m-d', strtotime($gateInDate)):null;
                    $receiveQty = isset($st_inventory[$q->order_id.'-'.$p->mr_cat_item_id]) && isset($st_inventory[$q->order_id.'-'.$p->mr_cat_item_id]['receive_qty'])?$st_inventory[$q->order_id.'-'.$p->mr_cat_item_id]['receive_qty']:0;
                    $p->received_qty = $receiveQty+$p->incomplete_qty;
                    $p->gate_in_qty = round($actYds);
                    $p->received_qty_round = round($p->received_qty);
                    $p->inventory_qty = isset($st_inventory[$q->order_id.'-'.$p->mr_cat_item_id]) && isset($st_inventory[$q->order_id.'-'.$p->mr_cat_item_id]['inventory_qty'])?round($st_inventory[$q->order_id.'-'.$p->mr_cat_item_id]['inventory_qty']):0;
                    $p->issue_consumption = isset($st_inventory[$q->order_id.'-'.$p->mr_cat_item_id]) && isset($st_inventory[$q->order_id.'-'.$p->mr_cat_item_id]['leftover_qty'])?$st_inventory[$q->order_id.'-'.$p->mr_cat_item_id]['issue_consumption']:0;
                    $p->leftover_qty = isset($st_inventory[$q->order_id.'-'.$p->mr_cat_item_id]) && isset($st_inventory[$q->order_id.'-'.$p->mr_cat_item_id]['leftover_qty'])?round($st_inventory[$q->order_id.'-'.$p->mr_cat_item_id]['leftover_qty']):0;
                    $p->stock_qty = isset($st_inventory[$q->order_id.'-'.$p->mr_cat_item_id]) && isset($st_inventory[$q->order_id.'-'.$p->mr_cat_item_id]['stock_qty'])?round($st_inventory[$q->order_id.'-'.$p->mr_cat_item_id]['stock_qty']):0;
                    $p->issue_qty = isset($st_inventory[$q->order_id.'-'.$p->mr_cat_item_id]) && isset($st_inventory[$q->order_id.'-'.$p->mr_cat_item_id]['issue_qty'])?round($st_inventory[$q->order_id.'-'.$p->mr_cat_item_id]['issue_qty']):0;
                    $p->return_stock_qty = isset($st_inventory[$q->order_id.'-'.$p->mr_cat_item_id]) && isset($st_inventory[$q->order_id.'-'.$p->mr_cat_item_id]['return_stock_qty'])?round($st_inventory[$q->order_id.'-'.$p->mr_cat_item_id]['return_stock_qty']):0;
                    $p->opening_stock_qty = isset($st_inventory[$q->order_id.'-'.$p->mr_cat_item_id]) && isset($st_inventory[$q->order_id.'-'.$p->mr_cat_item_id]['opening_stock_qty'])?round($st_inventory[$q->order_id.'-'.$p->mr_cat_item_id]['opening_stock_qty']):0;
                    $p->available_qty = $p->received_qty - $p->issue_qty;
                    $p->available_qty_round = round($p->available_qty);
                    return $p;
                });
            });

            return $q;
        });

        $data['items'] = $order;
        $data['input'] = $input;
        $data['sum'] = [
            'total_received' => round($totalReceived),
            'total_issued' => round($totalIssued),
            'total_available' => round($totalAvailable),
            'total_opening_stock' => round($totalOpeningStock)
        ];
        // dd($data);
        return $data;
    }

    public function planningReport($input)
    {
        $data = [];
        $buyers = buyer_by_id();
        $brands = brand_by_id();
        $getItem = item_by_id();
        $units = unit_by_id();
        $suppliers = supplier_by_id();
        $articles = article_by_id();
        $getClr = material_color_by_id();
        if(isset($input['unit_category']) && $input['unit_category'] == 'production'){
            $unitName = 'a.prod_unit';
        }else{
            $unitName = 'a.unit_id';
        }
        $orderQuery = DB::table('mr_order_entry as a')
            ->whereIn('a.mr_buyer_b_id', auth()->user()->buyer_permissions())
            ->leftJoin('mr_style as b', 'a.mr_style_stl_id', '=', 'b.stl_id')
            ->leftJoin('hr_unit as c', $unitName, '=', 'c.hr_unit_id')
            ->where('a.order_qty', '>', 0)
            ->select($unitName.' as unit', 'a.unit_id as contract_unit', 'a.prod_unit as production_unit','a.order_id', 'a.order_code', 'a.order_qty', 'a.mr_buyer_b_id', 'a.mr_brand_br_id', 'a.order_delivery_date', 'a.pcd', 'b.stl_no', 'c.hr_unit_short_name')
            ->when(isset($input['style']) && count($input['style']) > 0, function ($q) use ($input) {
                $q->whereIn('b.stl_id', $input['style']);
            })
            ->when(isset($input['order']) && $input['order'] != '', function ($q) use ($input) {
                $q->where('a.order_id', $input['order']);
            })
            ->when(isset($input['ex_factory_from']) && isset($input['ex_factory_to']), function ($q) use ($input) {
                $fromDate = date('Y-m-d', strtotime($input['ex_factory_from']));
                $toDate = date('Y-m-d', strtotime($input['ex_factory_to']));
                $q->whereBetween('a.pcd', [$fromDate, $toDate]);
            })
            ->when(isset($input['unit']) && count($input['unit']) > 0, function ($q) use ($input) {
                $q->whereIn('c.hr_unit_short_name', $input['unit']);
            })
            ->when(isset($input['buyer']) && count($input['buyer']) > 0, function ($q) use ($input) {
                $q->whereIn('a.mr_buyer_b_id', $input['buyer']);
            });
        $orders = $orderQuery->get();
        // Fetching order IDs
        $ordIds = $orders->pluck('order_id')->unique()->toArray();

        // pi
        $getPi = DB::table('cm_pi_details')
            ->select('order_id', 'mr_cat_item_id as item_id', DB::raw('SUM(pi_qty) as t_pi_qty'), DB::raw('CONCAT_WS("-", order_id, mr_cat_item_id) as ord_item'))
            ->whereIn('order_id', $ordIds)
            ->groupBy('ord_item')
            ->get()
            ->keyBy('ord_item');
        $filteredItems = isset($input['items']) && count($input['items']) > 0 ? $input['items'] : [];
        //
        $getBom = DB::table('mr_order_bom_costing_booking as bom')
            ->select('bom.id', 'bom.mr_cat_item_id as item_id', 'bom.order_id', 'bom.uom', 'bom.id as bom_cost_bk_id', 'm.clr_name', 'bom.item_description', 'bom.consumption', 'bom.extra_percent', 'bom.garments_qty', 'bom.precost_req_qty', 'bom.precost_unit_price', 'bom.precost_value', 'bom.mr_material_category_mcat_id as cat_id',
                DB::raw('ROUND(((bom.consumption / 100) * bom.extra_percent) + bom.consumption, 4) as unit_consumption'),
                DB::raw('CONCAT_WS("-", bom.order_id, bom.mr_cat_item_id) as ord_item'),
                DB::raw('CASE
                            WHEN bom.mr_material_category_mcat_id = "1" THEN "Fab"
                            WHEN bom.mr_material_category_mcat_id = "2" THEN "Sewing"
                            ELSE "Finishing"
                        END as main_item')
            )
            ->leftJoin('mr_material_color as m', 'bom.clr_id', '=', 'm.clr_id')
            ->whereIn('bom.order_id', $ordIds)
            ->when(!empty($filteredItems), function ($query) use ($filteredItems) {
                $query->whereIn('bom.mr_cat_item_id', $filteredItems);
            })
            ->orderBy('bom.mr_material_category_mcat_id', 'asc')
            ->orderBy('bom.mr_cat_item_id', 'asc')
            ->get();
        $ordBOM = $getBom->groupBy('order_id');
        // fabric receive
        /*$fabInv = DB::table('mbm_store_inventory.fabric_color_rolls as f')
            ->select(
                'g.mr_supplier_id',
                'f.art_id',
                DB::raw('COALESCE(f.gi_order_id, f.order_id) as order_id'),
                DB::raw('COALESCE(f.gi_clr_id, f.aw_clr_id) as clr_id'),
                DB::raw('MIN(g.created_at) as receive_date'),
                DB::raw('SUM(CASE WHEN f.act_yds > 0 THEN f.act_yds ELSE f.inv_yds END) as qty'),
                DB::raw('CONCAT(COALESCE(f.gi_order_id, f.order_id), "-", CASE WHEN p.mr_cat_item_id > 0 THEN p.mr_cat_item_id ELSE "23" END, "-", COALESCE(f.gi_clr_id, f.aw_clr_id)) as ord_clr'),
                DB::raw('CONCAT_WS("-", COALESCE(f.gi_order_id, f.order_id), CASE WHEN p.mr_cat_item_id > 0 THEN p.mr_cat_item_id ELSE "23" END) as ord_item'),
                DB::raw('CASE WHEN p.mr_cat_item_id > 0 THEN p.mr_cat_item_id ELSE "23" END as item_id')
            )
            ->leftJoin('mbm_store_inventory.gate_in as g', 'f.gi_id', '=', 'g.id')
            ->leftJoin('cm_pi_details as p', 'f.gi_pi_id', '=', 'p.pi_id')
            ->where(function ($query) use ($ordIds) {
                $query->whereIn('f.gi_order_id', $ordIds)
                      ->orWhereIn('f.order_id', $ordIds);
            })
            ->groupBy(
                'g.mr_supplier_id',
                'f.art_id',
                DB::raw('COALESCE(f.gi_order_id, f.order_id)'),
                DB::raw('COALESCE(f.gi_clr_id, f.aw_clr_id)'),
                DB::raw('CASE WHEN p.mr_cat_item_id > 0 THEN p.mr_cat_item_id ELSE "23" END')
            )
            ->get();

        $fabInvOrd = collect($fabInv)->groupBy('ord_item', true);*/
        $fabInvOrd = DB::table('mbm_store_inventory.fabric_color_rolls as f')
            ->select(
                'g.mr_supplier_id',
                'f.art_id',
                'f.gi_order_id',
                'f.order_id',
                'f.gi_clr_id', 'f.aw_clr_id','g.id as gi_id', 'g.created_at','f.act_yds', 'f.inv_yds',
                DB::raw('CASE WHEN p.mr_cat_item_id > 0 THEN p.mr_cat_item_id ELSE "23" END as item_id')
            )
            ->leftJoin('mbm_store_inventory.gate_in as g', 'f.gi_id', '=', 'g.id')
            ->leftJoin('cm_pi_details as p', 'f.gi_pi_id', '=', 'p.pi_id')
            ->where(function ($query) use ($ordIds) {
                $query->whereIn('f.gi_order_id', $ordIds)
                      ->orWhereIn('f.order_id', $ordIds);
            })
            ->get();

        $orderItem = collect($ordBOM)->map(function($ord)use($fabInvOrd, $getClr, $getItem, $getPi, $suppliers, $articles){
            $mainItemId = collect($ord)->where('cat_id', 1)->sortByDesc('unit_consumption')->pluck('id')->first();
            return collect($ord)->map(function($item) use ($mainItemId, $fabInvOrd, $getClr, $getItem, $getPi, $suppliers, $articles) {
                $item->main_item = ($item->id === $mainItemId) ? 1 : 0;
                $item->color_count = 1;
                $item->total_receive = 0;
                $item->booking_qty = 0;
                $itemId = $item->item_id;
                if($item->main_item == 1){
                    $item->item_name = 'Shell';
                    $item->item_id = 23;
                }else{
                    $item->item_name = $getItem[$item->item_id]->item_name;
                }
                if(in_array($item->item_name, ['Shell', 'Fabric'])){
                    $item->item_name = 'Shell';
                    $item->item_id = 23;
                }

                // fabric, receive gi order, allocation order wise
                if($item->item_id == 23){
                    $item->booking_qty = isset($getPi[$item->ord_item])?$getPi[$item->ord_item]->t_pi_qty:0;
                    $ordClr = [];
                    $giOrder = collect($fabInvOrd)->where('gi_order_id', $item->order_id)->where('item_id', $itemId);
                    if($giOrder != null){
                        $giClr = collect($giOrder)->pluck('gi_clr_id')->unique();
                        if(count($giClr) > 0){
                            $ordClr = $giClr;
                        }
                    }
                    $allocationOrder = collect($fabInvOrd)->where('order_id', $item->order_id)->where('item_id', $itemId);
                    if($allocationOrder != null){
                        $allocationClr = collect($allocationOrder)->pluck('aw_clr_id')->unique();
                        if(count($allocationClr) > 0){
                            $ordClr = $allocationClr;
                        }
                    }
                    if(count($giClr) > 0 && count($allocationClr) > 0){
                        $ordClr = array_unique(array_merge($giClr->toArray(), $allocationClr->toArray()));
                    }
                    $item->ord_receive = collect($ordClr)->map(function($c)use($allocationOrder, $giOrder,$getClr, $suppliers, $articles){
                        $mill = '';
                        $art = '';
                        $receive_date = '';
                        $giClr = collect($giOrder)->where('gi_clr_id', $c);
                        $receiveQty = $giClr->sum('inv_yds')??0;
                        if($giClr != null){
                            $mill = $giClr->pluck('mr_supplier_id')->first()??'';
                            $art = $giClr->pluck('art_id')->first()??'';
                            $receive_date = $giClr->sortBy('created_at')->pluck('created_at')->first()??'';
                        }
                        $alClr = collect($allocationOrder)->where('aw_clr_id', $c);
                        $allocationQty = $alClr->sum('inv_yds')??0;
                        if($alClr != null){
                            if($mill == ''){
                                $mill = $alClr->pluck('mr_supplier_id')->first()??'';
                            }
                            if($art == ''){
                                $art = $alClr->pluck('art_id')->first()??'';
                            }
                            if($receive_date == ''){
                                $receive_date = $alClr->sortBy('created_at')->pluck('created_at')->first()??'';
                            }
                        }
                        $clrName = $getClr[$c]->clr_name??null;
                        $clrAddtName = $getClr[$c]->clr_addt_name??null;
                        return [
                            'mill' => $suppliers[$mill]->sup_name??null,
                            'art_name' => $articles[$art]->art_name??null,
                            'clr_name' => $clrAddtName != null?$clrAddtName:$clrName,
                            'pc_nine' => $clrName,
                            'receive_qty' => $receiveQty,
                            'allocation_qty' => $allocationQty,
                            'receive_date' => $receive_date,
                        ];
                    })->values();

                    if(count($ordClr) == 0){
                        $item->ord_receive[] = [
                            'mill' => '',
                            'art_name' => '',
                            'clr_name' => '',
                            'pc_nine' => '',
                            'receive_qty' => 0,
                            'allocation_qty' => '',
                            'receive_date' => '',
                        ];
                    }
                    $item->total_receive = collect($item->ord_receive)->sum('receive_qty')??0;
                    $item->color_count = collect($item->ord_receive)->count() > 0?collect($item->ord_receive)->count():1;
                }

                if(($item->cat_id == 1 && $item->booking_qty > 0) || $item->cat_id != 1){
                    return $item;
                }
            })->keyBy('item_id');
        })->flatten(1)->filter();
        // dd($orderItem);
        $getItems = collect($orderItem)->unique('item_id')->where('item_id', '!=', 23)->groupBy('cat_id', true)->map(function($q)use($getItem){
            return collect($q)->pluck('item_id')->unique()->map(function($i)use($getItem){
                // return [$i=>$getItem[$i]->item_name];
                return [
                    'item_id' => $i,
                    'item_name'=>$getItem[$i]->item_name
                ];
            })->keyBy('item_id')->all();
        })->all();

        // if($orderItem->where('item_id',23)->count() == 0){
        //     $getItems[1][] = [
        //         23 => 'Shell'
        //     ];
        // }
        ksort($getItems);
        $getItemHead = collect($orderItem)->unique('item_id')->where('item_id', '!=', 23)->groupBy('cat_id', true)->map(function($q, $k){
            if($k==1){
                return (count($q)??0)+10;
            }else{
                return count($q);
            }
        })->all();
        $orderItemGroup = collect($orderItem)->groupBy('order_id');
        $orders = collect($orders)->map(function($q)use($units, $buyers, $brands, $orderItemGroup){
            if(isset($orderItemGroup[$q->order_id])){
                $q->contract_unit_name = $units[$q->contract_unit]['hr_unit_short_name']??null;
                $q->production_unit_name = $units[$q->production_unit]['hr_unit_short_name']??null;
                $q->buyer_name = $buyers[$q->mr_buyer_b_id]->b_shortname??null;
                $q->brand_name = $brands[$q->mr_brand_br_id]->br_name??null;
                $q->items = collect($orderItemGroup[$q->order_id])->keyBy('item_id')??[];
                if(isset($q->items[23])){
                    $q->color_count = isset($q->items[23])?$q->items[23]->color_count:1;
                    return $q;
                }
            }
        })->sortBy('pcd')->filter();

        $data['items'] = $getItems;
        $data['items_head'] = $getItemHead;
        $data['input'] = $input;
        $data['values'] = $orders;
        // dd($data);
        return $data;
    }

    public function materialTransactionReport1($input)
    {
        $data = [];
        $buyer = buyer_by_id();
        $item = item_by_id();

        $orderQuery = DB::table('mr_order_entry as a')
                    ->leftJoin('mr_style as b', 'a.mr_style_stl_id', '=', 'b.stl_id')
                    ->leftJoin('hr_unit as c', 'a.unit_id', '=', 'c.hr_unit_id')
                    ->where('a.order_qty', '>', 0)
                        ->select('a.order_id', 'a.order_code', 'a.order_qty', 'a.mr_buyer_b_id', 'a.order_delivery_date', 'a.pcd', 'b.stl_no', 'c.hr_unit_short_name')
                        ->when(isset($input['style']) && count($input['style']) > 0, function ($q) use ($input) {
                            $q->whereIn('b.stl_id', $input['style']);
                        })
                        ->when(isset($input['order']) && $input['order'] != '', function ($q) use ($input) {
                            $q->where('a.order_id', $input['order']);
                        })
                        ->when(isset($input['from_date']) && isset($input['to_date']), function ($q) use ($input) {
                            $fromDate = date('Y-m-d', strtotime($input['from_date']));
                            $toDate = date('Y-m-d', strtotime($input['to_date']));
                            $q->whereBetween('a.pcd', [$fromDate, $toDate]);
                        })
                        ->when(isset($input['unit']) && count($input['unit']) > 0, function ($q) use ($input) {
                            $q->whereIn('c.hr_unit_short_name', $input['unit']);
                        })
                        ->when(isset($input['buyer']) && count($input['buyer']) > 0, function ($q) use ($input) {
                            $q->whereIn('a.mr_buyer_b_id', $input['buyer']);
                        });

        $order = $orderQuery->get();
        // Fetching order IDs
        $ordIds = $order->pluck('order_id')->unique()->toArray();

        // return $ordIds;

        // Fetching ord_bom_cost_bk data
        $ord_bom_cost_bk = DB::table('mr_order_bom_costing_booking as mobcb')
                            ->select(
                                'mobcb.id',
                                'mobcb.mr_cat_item_id',
                                'mobcb.order_id',
                                'mobcb.uom',
                                'mobcb.id as bom_cost_bk_id',
                                'mobcb.consumption',
                                'mobcb.extra_percent',
                                'mobcb.garments_qty',
                                'mobcb.precost_req_qty',
                                'mobcb.precost_unit_price',
                                'mobcb.precost_value',
                                DB::raw('CASE WHEN mobcb.mr_material_category_mcat_id = "1" THEN "Fab" ELSE "Trims" END as main_item'),
                                DB::raw('CASE WHEN mobcb.mr_material_category_mcat_id = "1" THEN "Fab" ELSE "Trims" END as main_item'),
                                DB::raw('FORMAT((mobcb.consumption * (1 + (mobcb.extra_percent / 100))), 4) as unit_consumption'),
                                'mobcb.mr_material_category_mcat_id as cat_id',
                                DB::raw('CONCAT(mobcb.order_id, "-", mobcb.mr_cat_item_id) as obcb_id')
                            )
                            ->leftJoin('cm_pi_details as cpd', 'cpd.mr_order_bom_costing_booking_id', '=', 'mobcb.id')
                            ->where('cpd.pi_qty', '>', 0)
                            ->where('mobcb.consumption', '>', 0)
                            ->whereIn('mobcb.order_id', $ordIds)
                            ->orderBy('mobcb.mr_material_category_mcat_id', 'asc')
                            ->groupBy('mobcb.id')
                            ->get();

        return $ord_bom_cost_bk;

        $stock_issue_query = DB::table('mbm_store_inventory.st_stocks as ss')
            ->select(
                'ss.order_id',
                'ss.item_id',
                'mci.mcat_id',
                'mci.id',
                DB::raw("
                    CASE
                        WHEN mci.mcat_id = 1
                            AND (mci.id != 23 AND mci.id != 24 AND mci.id != 175)
                        THEN 'Shell'
                        ELSE mci.item_name
                    END as item_name
                "),
                'ss.receive_qty',
                'ss.receive_stock',
                'ss.qty',
                'ss.stock',
                'ss.issued_qty',
                'ss.issued_stock',
                DB::raw('CONCAT(ss.order_id, "-", (CASE
                        WHEN mci.mcat_id = 1
                            AND (mci.id != 23 AND mci.id != 24 AND mci.id != 175)
                        THEN "Shell"
                        ELSE mci.item_name
                    END)) as obcb_id')
            )
            ->leftJoin('mr_cat_item as mci', 'ss.item_id','mci.id')
            ->whereIn('ss.order_id', $ordIds)
            ->get()
            ->groupBy('obcb_id')->map(function($q){
                return (Object)[
                    'total_receive' => $q->sum('receive_qty') + $q->sum('receive_stock'),
                    'total_issue' => $q->sum('issued_qty') + $q->sum('issued_stock'),
                    'balance' => $q->sum('qty') + $q->sum('stock')
                ];
            });

        return $stock_issue_query;

        $category_wise_items = collect($ord_bom_cost_bk)->groupBy('main_item')->map(function ($q) use ($item, $stock_issue_query) {
            return $q->groupBy('mr_cat_item_id')->map(function ($i, $item_id) use ($item,$stock_issue_query) {

                return $i->map(function ($sub_item) use ($item, $item_id, $stock_issue_query) {
                    $item_name = ($sub_item->cat_id == 1 && ($sub_item->mr_cat_item_id != 23 || $sub_item->mr_cat_item_id != 24 || $sub_item->mr_cat_item_id != 175))
                        ? 'Shell'
                        : $item[$item_id]->item_name;

                    return (object)[
                        'mr_cat_item_id' => $sub_item->mr_cat_item_id,
                        'item_name' => $item_name,
                        'order_id' => $sub_item->order_id,
                        'consumption' => $sub_item->consumption,
                        'total' => 1, // Since this is now mapped per item, count is 1
                    ];
                });
            })->flatten(1)->groupBy('item_name')->map(function ($grouped_items, $item_name) use($stock_issue_query) {
                $order_item = $stock_issue_query[$grouped_items[0]->order_id .'-'.$item_name] ?? [];
                return (object)[
                    'item_name' => $item_name,
                    'mr_cat_item_id' => $grouped_items->first()->mr_cat_item_id,
                    'order_id' => $grouped_items[0]->order_id,
                    'total_received' => isset($order_item->total_receive) ? $order_item->total_receive : 0,
                    'total_issue' => isset($order_item->total_issue) ? $order_item->total_issue : 0,
                    'total_balance' => isset($order_item->balance) ? $order_item->balance : 0,
                    'total' => $grouped_items->count(),
                ];
            })->sortByDesc('total')->values();
        });

        // return $category_wise_items;

        $ord_bom_cost_bk = collect($ord_bom_cost_bk)->groupBy('order_id');



        // return $stock_issue_query;
        $order = collect($order)->map(function ($q) use ($buyer, $ord_bom_cost_bk, $stock_issue_query, $item) {
            // Adding buyer information to the order
            $q->buyer = $buyer[$q->mr_buyer_b_id]->b_shortname ?? '';

            // Adding order code
            $q->order_code = $q->order_code ?? rand(1300, 1303); // Assuming order_code is available, else assign a random value for demonstration

            // Adding order BOM cost breakdown
            $q->ord_bom_cost_bk = isset($ord_bom_cost_bk[$q->order_id]) ? $ord_bom_cost_bk[$q->order_id]->groupBy('main_item') : null;

            // Processing each BOM cost breakdown item
            collect($q->ord_bom_cost_bk)->map(function ($z, $key) use ($q, $stock_issue_query, $item) {
                return collect($z)->map(function ($p) use ($q, $stock_issue_query, $item) {
                    $p->item_name = ($p->cat_id == 1 && ($p->mr_cat_item_id != 23 || $p->mr_cat_item_id != 24 || $p->mr_cat_item_id != 175))
                        ? 'Shell'
                        : $item[$p->mr_cat_item_id]->item_name;
                    // $total_received = ($p->cat_id == 1 && ($p->mr_cat_item_id != 23 || $p->mr_cat_item_id != 24 || $p->mr_cat_item_id != 175))
                    //     ? (isset($stock_issue_query[$q->order_id . '-' . $p->mr_cat_item_id])
                    //          ? $stock_issue_query[$q->order_id . '-' . $p->mr_cat_item_id]->total_receive
                    //          : 0)
                    //     : (isset($stock_issue_query[$q->order_id . '-' . $p->mr_cat_item_id])
                    //     ? $stock_issue_query[$q->order_id . '-' . $p->mr_cat_item_id]->total_receive
                    //     : 0);

                    $total_received = isset($stock_issue_query[$q->order_id . '-' . $p->item_name])
                        ? $stock_issue_query[$q->order_id . '-' . $p->item_name]->total_receive
                        : 0;

                    $p->total_received = number_format($total_received, 2);

                    $total_issue = isset($stock_issue_query[$q->order_id . '-' . $p->item_name])
                        ? $stock_issue_query[$q->order_id . '-' . $p->item_name]->total_issue
                        : 0;
                    $p->total_issue = number_format($total_issue, 2);

                    $total_balance = isset($stock_issue_query[$q->order_id . '-' . $p->item_name])
                        ? $stock_issue_query[$q->order_id . '-' . $p->item_name]->balance
                        : 0;
                    $p->total_balance = number_format($total_balance, 2);
                    return $p;
                });
            });
            return $q;
        });

        $data['order'] = $order;
        $data['items'] =  $category_wise_items;
        // dd($data);
        return $data;
    }

    protected function getFilterAll($input, $dataRow)
    {
        //    dd($unit);
        $collection = collect($dataRow);
        //Unit Search
        if (isset($input['unit']) && count($input['unit']) > 0) {
            if ($input['report_type'] == 'production_status') {
                $collection = collect($collection)->whereIn('unit', $input['unit']);
            }
        }
        //Buyer Search
        if (isset($input['buyer']) && count($input['buyer']) > 0) {

            if ($input['report_type'] == 'production_status') {
                $collection = collect($collection)->whereIn('buyer', $input['buyer']);
            }
        }

        //Style Search
        if (isset($input['style']) && $input['report_type'] == 'production_status' && count($input['style']) > 0) {
            $collection = collect($collection)->whereIn('style', $input['style']);
        }
        //Order Search
        if (isset($input['order']) && $input['report_type'] == 'production_status') {
            $collection = collect($collection)->where('mbm_order', $input['order']);
        }
        if (isset($input['po_no'])) {
            if ($input['report_type'] == 'production_status') {
                $collection = collect($collection)->where('po', $input['po_no']);
            }

        }
        //Month/Year/Date Range Search
        if (isset($input['date_type'])) {

            $from_date = '';
            $to_date = '';

            if ($input['date_type'] == 'month') {
                if ($input['year_month'] != '') {
                    $year_month = $input['year_month'];
                    $from_date = date('Y-m-01', strtotime($year_month));
                    $to_date = date('Y-m-t', strtotime($year_month));
                }
            } elseif ($input['date_type'] == 'year') {
                if ($input['year'] != '') {
                    $year = $input['year'];
                    $from_date = $year . '-01-01';
                    $to_date = $year . '-12-31';
                }
            } else {
                if ($input['from_date'] != '' && $input['to_date'] != '') {
                    $from_date = date('Y-m-d', strtotime($input['from_date']));
                    $to_date = date('Y-m-d', strtotime($input['to_date']));
                }
            }
            if ($input['report_type'] == 'production_status') {
                if ($from_date != '' && $to_date != '') {

                    $collection = collect($collection)->whereBetween('del_date', [$from_date, $to_date]);
                }
            }

        }

        if (isset($input['global_search'])) {

            if ($input['report_type'] == 'production_status') {
                $collection = collect($collection)->filter(function ($item) use ($input) {
                    return strtolower($item->unit) == strtolower($input['global_search']) ||
                    strtolower($item->month) == strtolower($input['global_search']) ||
                    strtolower($item->year) == strtolower($input['global_search']) ||
                    strtolower($item->order_no) == strtolower($input['global_search']) ||
                    strtolower($item->buyer) == strtolower($input['global_search']) ||
                    strtolower($item->style) == strtolower($input['global_search']) ||
                    strtolower($item->style_description) == strtolower($input['global_search']) ||
                    strtolower($item->po_no) == strtolower($input['global_search']) ||
                    strtolower($item->ex_factory_date) == strtolower($input['global_search']) ||
                    $item->po_quantity == $input['global_search'] ||
                    $item->total_cutting == $input['global_search'] ||
                    $item->total_sewing == $input['global_search'] ||
                    $item->total_wash_send == $input['global_search'] ||
                    $item->total_wash_receive == $input['global_search'] ||
                    $item->total_finishing == $input['global_search'] ||
                    $item->total_packing == $input['global_search'] ||
                    $item->total_ship == $input['global_search'];
                });
            }
        }

        // dd($collection);
        return $collection;
    }

    private function salesTurnoverReport($input)
    {
        $units = collect(unit_by_id())->pluck('hr_unit_id','hr_unit_short_name')->all();
        $unitIds = isset($input['unit']) && count($input['unit']) > 0 ? array_values(array_intersect_key($units, array_flip($input['unit']))) : [];
        $buyersIds = isset($input['buyer']) && count($input['buyer']) > 0 ? $input['buyer'] : [];
        $fileIds = isset($input['file_id']) && count($input['file_id']) > 0 ? $input['file_id'] : [];
        $exports = DB::table('mbmcomm.export_master as e')

            ->leftJoin('cm_file as f', 'e.file_id', '=', 'f.id')
            ->leftJoin('mr_buyer as byr', 'e.buyer_id', '=', 'byr.b_id')

            ->leftJoin('cm_sales_contract as s', 'e.cm_sales_contract_id', '=', 's.id')
            ->leftJoin('bank as b', 's.lc_open_bank_id', '=', 'b.id')

            ->leftJoin('mbmcomm.elc as elc', 'e.elc_id', '=', 'elc.id')
            ->leftJoin('bank as leanb', 'elc.lean_bank_id', '=', 'leanb.id')

            ->leftJoin('mr_country as c', 'e.country_id', '=', 'c.cnt_id')
            ->leftJoin('hr_unit as unit','f.hr_unit','=','unit.hr_unit_id')
            ->leftJoin('mbmcomm.setup_shipping_mode as ssm', 'e.ship_mode_id', '=', 'ssm.id')
            ->leftJoin('mbmcomm.cm_bank_advice_child as ba', 'e.id', '=', 'ba.export_master_id')
            ->select('e.id',
            'f.file_no','e.invoice_no','e.exp_no',DB::raw("COALESCE(b.short_code,leanb.short_code) as bank"),
            'unit.hr_unit_short_name as unit', 'byr.b_shortname as buyer','e.elc_no',
            'e.item',
            // 'e.garment_description','e.fabric_description',
            DB::raw("(SELECT SUM(carton_qty) FROM mbmcomm.export_child_po_info AS exp_child WHERE exp_child.export_master_id = e.id) as pkg"),
            'ssm.shipping_mode_name as shipping_mode',DB::raw("(REPLACE(FORMAT(e.total_invoice_value,2),',','')) as value"),
            'c.cnt_name as destination','e.total_invoice_qty as qty',
            DB::raw("DATE_FORMAT(e.invoice_date,'%d-%b-%y') as invoice_date"),
            DB::raw("DATE_FORMAT(e.exp_date,'%d-%b-%y') as exp_date"),
            DB::raw("DATE_FORMAT(e.ex_factory_date,'%d-%b-%y') as ex_factory_date"),
            DB::raw("DATE_FORMAT(e.vessel_sail,'%d-%b-%y') as vessel_sail"),
           'e.bl_no',DB::raw("DATE_FORMAT(e.bl_date,'%d-%b-%y') as bl_date"),
            DB::raw("(REPLACE(FORMAT(IFNULL(ba.rim_value,0),2),',','')) as ram"),
            // DB::raw("(REPLACE(FORMAT(IFNULL(ba.fc_amount,0),2),',','')) as fc_amount"),
            // DB::raw("(REPLACE(FORMAT(IFNULL(ba.cd_amount,0),2),',','')) as cd_amount"),
            // DB::raw("(REPLACE(FORMAT(IFNULL(ba.fcy_amount,0),2),',','')) as fcy_amount"),
            // DB::raw("(REPLACE(FORMAT(IFNULL(ba.fcc_charge,0),2),',','')) as fcc_charge"),
            // DB::raw("(REPLACE(FORMAT(IFNULL(ba.rate,0),2),',','')) as ex_rate"),
            DB::raw("DATE_FORMAT(ba.rdt,'%d-%b-%y') as rdt")
            )
            ->whereIn('e.lc_type',[1,2])//1=Sales Contract,2=ELC
            ->whereNotNull('ba.rdt')
            ->when(isset($input['export_invoices']) && !empty($input['export_invoices']),function($q) use ($input){
                $q->whereIn('e.invoice_no',preg_split("/,|:| |;/", $input['export_invoices']));
            })
            ->when(count($fileIds) > 0,function($q) use ($fileIds){
                $q->whereIn('e.file_id',$fileIds);
            })
            ->when(count($buyersIds) > 0,function($q) use ($buyersIds){
                $q->whereIn('e.buyer_id',$buyersIds);
            })
            ->when(count($unitIds) > 0,function($q) use ($unitIds){
                $q->whereIn('f.hr_unit',$unitIds);
            });

            if(isset($input['export_search_dates']) && count($input['export_search_dates']) > 0)
            {
                foreach ($input['export_search_dates'] as $value) {
                    // dd($value);
                    if(isset($input['export']) && $input['export'] == 'excel')
                    {
                        $value = json_decode(collect($value));
                    }else{
                        $value = json_decode($value);
                    }

                    $exports = $exports->when(!empty($value->from_value) && !empty($value->to_value),function($q) use ($value){
                        $column = ($value->search_key != 'rdt' ? "e." : "ba.").$value->search_key;
                        $q->whereBetween($column,[$value->from_value,$value->to_value])->orderBy($column,'asc');
                    });
                }
            }
        $exports = $exports->orderBy('e.id','asc')->get();
        $data['export'] = $exports;
        $data['total_invoice_value'] = number_format(collect($exports)->sum('value'),2,'.',',');
        $data['total_ram_value'] = number_format(collect($exports)->sum('ram'),2,'.',',');
        $data['total_qty'] = collect($exports)->sum('qty');
        $data['run_time']     = date('l, F d Y').' '.date('h:i A');
        return $data;
    }

    protected function style_wash_types()
    {
        return collect(DB::table('mr_stl_wash_type as swt')
                ->select('wt.wash_name', 'wc.category_name', 'swt.mr_style_stl_id')
                ->join('mr_wash_type as wt', 'swt.mr_wash_type_id', '=', 'wt.id')
                ->join('mr_wash_category as wc', 'wt.mr_wash_category_id', '=', 'wc.id')
                ->get())
            ->groupBy('mr_style_stl_id')
            ->all();
    }
    protected function styleDetailsReportData($input)
    {
        $wash_types = $this->style_wash_types();
        // dd($input);
        $year = '';
        if (isset($input['date_type'])) {
            if ($input['date_type'] == 'year') {
                $year = $input['year'];
            }
        }
        $styles = DB::table('mr_style as a')
            ->select(
                'a.stl_no as style',
                'a.stl_year as year',
                'b.se_name as season','a.costing_status','a.bom_status',
                'd.b_name as buyer',
                'a.gender',
                'a.costing_consumption as cad_consumption',
                'f.prd_type_name as product_type',
                'g.br_name as brand',
                'h.gmt_name as garment_type',
                'a.stl_smv as smv',
                'a.mr_buyer_b_id',
                'a.stl_id',
                'g.br_id',
                'a.prd_type_id',
                'a.gmt_id',
                'oc.cm as cm',
                'oc.agent_fob as fob',
                'wsh.unit_price as wsh',
                DB::raw("IFNULL(wsh.unit_price,'N/A') as wash"),
            )
            ->leftJoin('mr_season as b', 'a.mr_season_se_id', '=', 'b.se_id')
            ->leftJoin('mr_buyer as d', 'a.mr_buyer_b_id', '=', 'd.b_id')
            ->leftJoin('mr_product_type as f', 'a.prd_type_id', '=', 'f.prd_type_id')
            ->leftJoin('mr_brand as g', 'a.mr_brand_br_id', '=', 'g.br_id')
            ->leftJoin('mr_garment_type as h', 'a.gmt_id', '=', 'h.gmt_id')
            ->leftJoin("mr_stl_bom_other_costing AS oc", "a.stl_id", "=", "oc.mr_style_stl_id")

            ->leftJoin('mr_style_operation_n_cost as wsh', function ($join) {
                $join->on('a.stl_id', '=', 'wsh.mr_style_stl_id')
                    ->where('wsh.mr_operation_opr_id', 9)
                    ->where('wsh.opr_type', 2);
            })
            ->where('stl_status', '=', 0)
            ->when(!empty($input['buyer']), function ($q) use ($input) {
                $q->whereIn('a.mr_buyer_b_id', $input['buyer']);
            })
            ->when(!empty($input['product_type']) && is_array($input['product_type']), function ($q) use ($input) {
                $q->whereIn('a.prd_type_id', $input['product_type']);
            })
            ->when(!empty($input['garment_type']) && is_array($input['garment_type']), function ($q) use ($input) {
                $q->whereIn('a.gmt_id', $input['garment_type']);
            })
            ->when(!empty($input['brand']) && is_array($input['brand']), function ($q) use ($input) {
                $q->whereIn('a.mr_brand_br_id', $input['brand']);
            })
            ->when(!empty($input['style']), function ($q) use ($input) {
                $q->where('a.stl_id', $input['style']);
            })
            ->when($year, function ($q) use ($year) {
                $q->where('a.stl_year', $year);
            })
            ->orderby('a.stl_year', 'desc')
            ->get();
        // dd($styles);
        $stlIds = collect($styles)->pluck('stl_id');
        // $styleFOB = DB::table('mr_stl_bom_other_costing')
        //     ->whereIn('mr_style_stl_id', $stlIds)
        //     ->pluck('agent_fob', 'mr_style_stl_id');
        $styleOrder = DB::table('mr_order_entry')
            ->whereIn('mr_style_stl_id', $stlIds)
            ->pluck('order_id', 'mr_style_stl_id');
        $styleEditFlag = auth()->user()->can('Edit Style')?1:0;
        if (!$styles->isEmpty()) {
            $styles = collect($styles)->map(function ($q) use ($wash_types, $input, $styleOrder, $styleEditFlag) {
                $q->wash_type = '';
                $q->wash_type_data = '';
                if(isset($q->stl_id))
                {
                    if (isset($wash_types[$q->stl_id])) {
                        if (isset($input['export']) && $input['export'] == 'excel') {
                            $q->wash_type_data = collect($wash_types[$q->stl_id])->groupBy('category_name')->map(function ($c, $key) {
                                return rtrim(implode(', ', collect($c)->pluck('wash_name')->values()->all()), ',');
                            })->all();
                            $q->wash_type = rtrim(implode(', ', collect($q->wash_type_data)->keys()->all()), ',');
                        } else {
                            $q->wash_type_data = collect($wash_types[$q->stl_id])->groupBy('category_name')->map(function ($c, $key) {
                                $wash = new stdClass;
                                $wash->name = trim(str_replace('Wash','',$key));
                                $wash->types = collect($c)->pluck('wash_name')->values()->all();
                                return $wash;
                            })->values()->all();
                            $q->wash_type = rtrim(implode(', ', collect($q->wash_type_data)->pluck('name')->all()), ',');
                        }
                    }
                }
                $button = "";
                $editClass = 'disabled-color';
                $editDisble = 'disabled';
                if ($styleEditFlag == 1 || in_array($q->costing_status, [0,3])) {
                    $editClass = '';
                    $editDisble = '';
                }
                $button .= '<a href="'.url("merch/style/edit/$q->stl_id").'" target="_blank" class="dropdown-item btn btn-md iq-header popover-text '.$editClass.'"'.$editDisble.'><i class="ace-icon fa fa-pencil icon-color-edit bigger-120"></i>  Style Edit</a>';
                $copyClass = '';
                $copyDisble = '';
                if(!isset($styleOrder[$q->stl_id])){
                    $copyClass = 'disabled-color';
                    $copyDisble = 'disabled';
                }
                $button .= '<a href="'.url("merch/style/style_copy_search?style_no=$q->stl_id").'" target="_blank" class="dropdown-item btn btn-md iq-header popover-text '.$copyClass.'"'.$copyDisble.'><i class="ace-icon fa fa-copy icon-color-edit bigger-120"></i>  Style Copy</a>';

                $ordClass = 'disabled-color';
                $ordDisble = 'disabled';
                if ($q->bom_status == 1 && $q->costing_status == 1) {
                    $ordClass = '';
                    $ordDisble = '';
                }
                $button .= '<a href="'.url("merch/orders/create?stl_id=$q->stl_id").'" target="_blank" class="dropdown-item btn btn-md iq-header popover-text '.$ordClass.'"'.$ordDisble.'><i class="ace-icon fa fa-cart-plus icon-color-edit bigger-120"></i>  Place To Order</a>';

                $button .= '<a href="'.url("merch/style-costing/$q->stl_id").'" target="_blank" class="dropdown-item btn btn-md iq-header popover-text"><i class="las la-dollar-sign icon-action"></i> Style Costing</a>';
                $button .= '<a href="'.url("merch/style/bom-single-view/$q->stl_id").'" target="_blank" class="dropdown-item btn btn-md iq-header popover-text"><i class="las la-file-invoice icon-action"></i> Style BOM View</a>';
                $button .= '<a href="'.url("merch/style/style_profile/$q->stl_id").'" target="_blank" class="dropdown-item btn btn-md iq-header popover-text"><i class="las la-eye icon-action"></i> Style Profile</a>';

                $editClass = 'disabled-color';
                $editDisble = 'disabled';
                if(isset($styleOrder[$q->stl_id])){
                    $editClass = '';
                    $editDisble = '';
                }

                $button .= '<a  data-type="Order List" data-stlid="'.$q->stl_id.'" data-stlno="'.$q->style.'" class="dropdown-item btn btn-md popover-text style-order '.$editClass.'"'.$editDisble.'><i class="ace-icon fa fa-list icon-color-edit bigger-120"></i>  Order List</a>';

                $unlClass = 'disabled-color';
                $unlDisble = 'disabled';
                if($q->costing_status == 1){
                    $unlClass = '';
                    $unlDisble = '';
                }
                // $button .= '<a class="dropdown-item btn btn-md popover-text '.$unlClass.'"'.$unlDisble.' onClick="showUnlockStyleModal('.$q->stl_id.')"><i class="ace-icon fa fa-lock icon-color-edit bigger-120"></i> Style Unlock</a>';
                $q->button = $button;
                return $q;

            });
            if (isset($input['global_search'])) {
                if ($input['report_type'] == 'style_details') {
                    $styles = collect($styles)->filter(function ($item) use ($input) {
                        return strtolower($item->buyer) == strtolower($input['global_search']) ||
                        strtolower($item->style) == strtolower($input['global_search']) ||
                        strtolower($item->brand) == strtolower($input['global_search']) ||
                        strtolower($item->product_type) == strtolower($input['global_search']) ||
                        strtolower($item->garment_type) == strtolower($input['global_search']) ||
                        strtolower($item->season) == strtolower($input['global_search']) ||
                        $item->cm == $input['global_search'] ||
                        $item->wash == $input['global_search'] ||
                        $item->fob == $input['global_search'] ||
                        $item->smv == $input['global_search'] ||
                        $item->year == $input['global_search'] ||
                        strtolower($item->gender) == strtolower($input['global_search']);
                    });
                }
            }
        }

        return $styles;
    }

    protected function productionStatusReportData()
    {

        // dd(collect(DB::table('production_infos')->select('buyer')->distinct('buyer')->get())->pluck('buyer'));
        return collect(DB::table('production_infos as a')
                ->select(
                    'a.mbm_order',
                    'a.unit',
                    'a.buyer',
                    'a.style',
                    'a.item',
                    'a.po',
                    'a.del_date',
                    'a.po_qty',
                    DB::raw('SUM(a.day_cut) as total_cut'),
                    DB::raw('SUM(a.sew_output) as total_sew'),
                    DB::raw('SUM(a.wash_send) as wash_send'),
                    DB::raw('SUM(a.wash_received) as wash_received'),
                    DB::raw('SUM(a.fns_output) as fns_output'),
                    DB::raw('SUM(a.pack_qty) as pack_qty'),
                    DB::raw('SUM(a.ship_qty) as ship_qty')
                )
            // ->where('buyer','H&M')
            // ->whereBetween('del_date',['2022-06-01' , '2022-06-30'])
                ->groupBy(['a.mbm_order', 'a.unit', 'a.buyer', 'a.style', 'a.item', 'a.po', 'a.del_date', 'a.po_qty'])
                ->orderBy('a.del_date', 'desc')
                ->get())->map(function ($q) {
            $q->order_no = $q->mbm_order;
            $q->month = date('M', strtotime($q->del_date));
            $q->year = date('Y', strtotime($q->del_date));
            $q->style_description = $q->item;
            $q->po_no = $q->po;
            $q->ex_factory_date = $q->del_date;
            $q->po_quantity = $q->po_qty;
            $q->total_cutting = $q->total_cut;
            $q->total_sewing = $q->total_sew;
            $q->total_wash_send = $q->wash_send;
            $q->total_wash_receive = $q->wash_received;
            $q->total_finishing = $q->fns_output;
            $q->total_packing = 0;
            $q->total_ship = 0;
            // $q->total_packing      = $q->pack_qty;
            // $q->total_ship         = $q->ship_qty;
            return $q;
        })->all();
    }

    protected function orderDetailsReportData($input)
    {
        $units = unit_by_id();
        $brands = brand_by_id();
        $buyers = buyer_by_id();
        $seasons = season_by_id();
        $productType = product_type_by_id();
        $gmtType = garment_type_by_id();

        $wash_types = $this->style_wash_types();
        $unit = [];
        $brand = [];

        if (isset($input['brand']) && count($input['brand']) > 0) {
            $brand = $input['brand'];
        }
        if (isset($input['unit']) && count($input['unit']) > 0) {
            $unit = $input['unit'];
            if (in_array('CEIL', $input['unit'])) {
                array_push($unit, 'CEG');
            }
        }

        $year = '';
        $month = '';
        $order_year = '';
        $order_month = '';
        if ($input['date_type'] == 'month') {
            if ($input['year_month'] != '') {
                $year_month = $input['year_month'];
                $year = substr(date('Y', strtotime($year_month)), 2, 2);
                $month = date("M", strtotime($year_month));

                $order_year = (int) date('Y', strtotime($year_month));
                $order_month = (int) date("m", strtotime($year_month));
            }
        } elseif ($input['date_type'] == 'year') {
            if ($input['year'] != '') {
                $year = substr($input['year'], 2, 2);
                $order_year = $input['year'];
            }
        }
        if(isset($input['unit_category']) && $input['unit_category'] == 'production'){
            $unitName = 'a.prod_unit';
        }else{
            $unitName = 'a.unit_id';
        }

        $erpOrders = collect(DB::table('mr_order_entry as a')
                ->select(
                    $unitName.' as unit',
                    'a.unit_id as contract_unit',
                    'a.prod_unit as production_unit',
                    'a.unit_change_status','a.order_id',
                    'a.bom_status','a.costing_status',
                    'a.order_code as order_no',
                    'a.order_qty',
                    'a.order_id',
                    'a.order_delivery_date as ex_factory_date',
                    'a.mr_season_se_id as season',
                    'a.mill',
                    'c.stl_no as style',
                    'c.stl_img_link',
                    'a.mr_brand_br_id as brand',
                    'c.stl_smv as smv',
                    'bc.cm',
                    'a.order_month',
                    'a.order_year',
                    'a.lsa_status',
                    'a.created_at',
                    'a.created_by',
                    DB::raw("
                        CASE 
                            WHEN COALESCE(NULLIF(a.high_priority, ''), 'N') = 'N'
                            THEN 'Regular'
                            ELSE a.high_priority
                        END AS priority_label
                    "),
                    // DB::raw('0 as cm '),
                    'a.pcd as pcd_date',
                    DB::raw('substring(a.order_year,3,2) as year'),
                    \DB::raw('(CASE
                    WHEN a.order_month = "1" THEN "Jan"
                    WHEN a.order_month = "2" THEN "Feb"
                    WHEN a.order_month = "3" THEN "Mar"
                    WHEN a.order_month = "4" THEN "Apr"
                    WHEN a.order_month = "5" THEN "May"
                    WHEN a.order_month = "6" THEN "Jun"
                    WHEN a.order_month = "7" THEN "Jul"
                    WHEN a.order_month = "8" THEN "Aug"
                    WHEN a.order_month = "9" THEN "Sep"
                    WHEN a.order_month = "10" THEN "Oct"
                    WHEN a.order_month = "11" THEN "Nov"
                    WHEN a.order_month = "12" THEN "Dec"
                    ELSE 0
                    END) AS month'),
                    DB::raw('(CASE
                    WHEN a.order_type = "1" THEN "Bulk"
                    WHEN a.order_type = "2" THEN "Sample"
                    WHEN a.order_type = "3" THEN "Combine"
                    WHEN a.order_type = "4" THEN "Chemical"
                    WHEN a.order_type = "5" THEN "SMS"
                    WHEN a.order_type = "6" THEN "Sample Courier"
                    WHEN a.order_type = "7" THEN "2nd Quality"
                    WHEN a.order_type = "8" THEN "Liability"
                    WHEN a.order_type = "9" THEN "Excess Quantity"
                    WHEN a.order_type = "10" THEN "Replenishment"
                    WHEN a.order_type = "99" THEN "Dummy"
                    ELSE 0
                    END) AS order_type'),
                    'a.mr_buyer_b_id as buyer',
                    'a.order_id',
                    'c.stl_id', 'c.prd_type_id', 'c.gmt_id', 'a.mr_buyer_b_id as b_id',
                    DB::raw('round((a.order_qty*c.stl_smv)/60) as sah'),'c.gender', 'c.stl_description as style_description'
                    // oracle_db()->select("SELECT fno AS file_no from mbm_order WHERE erp_id=? ",['a.order_id'])
                    // DB::raw('null as file_no')
                )
                // ->leftJoin('mr_season as b', 'a.mr_season_se_id', '=', 'b.se_id')
                ->leftJoin('mr_style as c', 'a.mr_style_stl_id', '=', 'c.stl_id')
                // ->leftJoin('mr_buyer as d', 'a.mr_buyer_b_id', '=', 'd.b_id')
                // ->leftJoin('hr_unit as e', 'a.unit_id', '=', 'e.hr_unit_id')
                // ->leftJoin('mr_brand as f', 'a.mr_brand_br_id', '=', 'f.br_id')
                ->leftJoin('mr_order_bom_other_costing as bc', 'a.order_id', '=', 'bc.mr_order_entry_order_id')
                // ->leftJoin('cm_sales_contract_order as sco', 'a.order_id', '=', 'sco.mr_order_entry_order_id')
                // ->whereNotIn('a.order_code', $monthlyOracleOrders)
                ->where($unitName, '<>', 8)
                ->where('a.order_qty', '>', 0)
                // ->whereIn('a.order_type', [1,3])
                // ->when(count($unit) > 0, function ($q) use ($unit) {
                //     $q->whereIn('e.hr_unit_short_name', $unit);
                // })
                // ->when(isset($input['buyer']) && count($input['buyer']) > 0, function ($q) use ($input) {
                //     $q->whereIn('d.b_id', $input['buyer']);
                // })
                // ->when(isset($input['brand']) && count($input['brand']) > 0, function ($q) use ($input) {
                //     $q->whereIn('f.br_name', $input['brand']);
                // })
                ->when(isset($input['style']) && count($input['style']) > 0, function ($q) use ($input) {
                    $q->whereIn('c.stl_no', $input['style']);
                })
                ->when(isset($input['order']) && $input['order'] != '', function ($q) use ($input) {
                    $q->where('a.order_code', $input['order']);
                })
                ->when(isset($input['ex_factory_from']) && $input['ex_factory_from'] != '', function ($q) use ($input) {
                    // $q->where('a.order_delivery_date', $input['ex_factory_date']);
                    $q->whereBetween('a.order_delivery_date', [$input['ex_factory_from'], $input['ex_factory_to']]);
                })
                ->when($order_year, function ($q) use ($order_year) {
                    $q->where('a.order_year', $order_year);
                })
                ->when($order_month, function ($q) use ($order_month) {
                    $q->where('a.order_month', $order_month);
                })
                // ->orderBy('e.hr_unit_short_name', 'asc')
                ->orderBy('a.mr_buyer_b_id', 'asc')
                ->orderBy('a.order_year', 'desc')
                ->orderBy('a.order_month', 'desc')
                ->get());

        if($input['report_type'] == 'pcd_incorrect'){
            $erpOrders = collect($erpOrders)->map(function($q){
                $date = $q->order_year.'-'.$q->order_month.'-01';
                $checkDate = date('Y-m-d', strtotime('-1 month', strtotime($date)));
                $checkPcd = date('Y-m-25', strtotime($checkDate));
                $q->check_pcd = $checkPcd;
                if($checkPcd > $q->pcd_date){
                    return $q;
                }
            })->filter();
        }

        $order_ids = collect($erpOrders)->pluck('order_id');
        $userIds = collect($erpOrders)->pluck('created_by')->unique();
        if(!empty($userIds)) {
            $getUser = DB::table('users')->whereIn('id', $userIds)
                ->pluck('name', 'id');
        } else {
            $getUser = [];
        }

        // dd($erpOrders);
        $uniqueLineTargets = DB::table('daily_productions')
        ->select('order_id', 'pt_daily_line_target_id')
        ->whereIn('order_id',$order_ids)
        ->where('mr_operation_type_id',2)
        ->where('status','Out')
        ->distinct()
        ->groupBy('order_id', 'pt_daily_line_target_id');

        // order wise cad consumption
        $ordCadCons = DB::table('order_color_consumption as oc')
            ->leftJoin('mr_cat_item as i', function ($join) {
                $join->on('oc.item_id', '=', 'i.id');
            })
            ->select(
                'oc.order_id',
                DB::raw('AVG(oc.bulk_consumption) as consumption')
            )
            ->whereIn('oc.order_id', $order_ids)
            ->where(function ($query) {
                $query->where('i.ref_item', '=', 'fabric')
                      ->orWhereNull('oc.item_id');
            })
            ->groupBy('oc.order_id')
            ->pluck('consumption', 'oc.order_id');;
        // dd($ordCadCons);

        // Main query to sum hours and workers
        $order_productions = DB::table('pt_sewing_daily_line_targets as lt')
        ->joinSub($uniqueLineTargets, 'unique_line_targets', function ($join) {
            $join->on('lt.id', '=', 'unique_line_targets.pt_daily_line_target_id');
        })
        ->select(
            'unique_line_targets.order_id',
            DB::raw('SUM(lt.total_man_hrs) as working_hour'),
            // DB::raw('SUM(lt.mo+lt.helper+lt.iron_man) as manpower')
        )
        ->groupBy('unique_line_targets.order_id')
        ->get()->keyBy('order_id');


        $sales_contact_amend = DB::table('cm_sales_contract_amend as a')
        ->select('a.amend_no', 'a.cm_sales_contract_id', 'a.id')
        ->orderBy('a.amend_no', 'desc')
        ->get();
        $sales_contact_amend = collect($sales_contact_amend)
        ->groupBy('cm_sales_contract_id', true)
        ->map(function($q){
            return $q->pluck('id')->first();
        });

        $file_info = DB::table('cm_file')->get()->pluck('file_no','id');

        $sales_contact_info = DB::table('cm_sales_contract_order as a')
        ->leftJoin('cm_sales_contract as c','a.cm_sales_contract_id','c.id')
        ->select('a.mr_order_entry_order_id', 'c.lc_contract_no', 'c.file_no_id')
        ->whereIn('a.cm_sales_contract_amend_id', $sales_contact_amend)
        ->get();
        $sales_contact_info = collect($sales_contact_info)
        ->groupBy('mr_order_entry_order_id', true)
        ->map(function($q) use($file_info){
            $p = $q->first();
            $p->file_no =isset($file_info[$p->file_no_id])? $file_info[$p->file_no_id] : '';
            return $p;
        });


        // dd($salesContract);
        // dd($order_ids,$erpOrders);
        if (empty($brand) && count($brand) == 0) {
            $MonthlyOracleOrders = $this->getForOrderOraOrders($unit, $input, $year, $month);
        } else {
            $MonthlyOracleOrders = collect([]);
        }

        $oracleOrdersFile = collect($MonthlyOracleOrders)->whereNotNull('erp_id')->pluck('file_no', 'erp_id')->all();

        $orderStlId = collect($erpOrders)->pluck('stl_id', 'order_id')->filter()->toArray();

        $orderId = collect($erpOrders)->pluck('order_id')->filter()->toArray();
        $styleFob = DB::table('mr_stl_bom_other_costing')->select('mr_style_stl_id', 'cm as styleCM', 'agent_fob as styleFob')
            ->whereIn('mr_style_stl_id', array_values($orderStlId))->get()->keyBy('mr_style_stl_id');

        $orderFob = DB::table('mr_order_bom_other_costing')->select('mr_order_entry_order_id', 'cm as orderCM', 'agent_fob as orderFob')
            ->whereIn('mr_order_entry_order_id', array_keys($orderStlId))->get()->keyBy('mr_order_entry_order_id');

        $washCost = DB::table('mr_order_operation_n_cost')
            ->select('mr_order_entry_order_id','unit_price')
            ->whereIn('mr_order_entry_order_id', array_values($orderId))
            ->where('mr_operation_opr_id', 9)
            ->where('opr_type', 2)
            ->get()->keyBy('mr_order_entry_order_id');

        $orderPoQty = PurchaseOrder::orderWisePoQty();
        $unitsSortingOrder = ['MBM' => 1,'CEIL'=>2,'AQL'=>3,'GSL'=>4];
        $report_data = collect($erpOrders)->map(function ($q) use ($styleFob, $orderFob, $washCost, $wash_types, $input,$orderPoQty,$oracleOrdersFile,
        $sales_contact_info,$units,$brands,$buyers,$seasons, $productType, $gmtType,$order_productions,$unitsSortingOrder, $getUser, $ordCadCons) {
            // $q->cm =  $q->cm != null ? $q->cm : $styleFob[$q->stl_id]->styleCM ?? 0;
            // $q->total_fob = $styleFob[$q->stl_id]->styleFob ?? 0;
            $q->unit = isset($units[$q->unit]) ? $units[$q->unit]['hr_unit_short_name'] : $q->unit;
            $q->unit_name = isset($units[$q->unit]) ? $units[$q->unit]['hr_unit_name'] : $q->unit;
            $q->unit_sort = $unitsSortingOrder[$q->unit] ?? 5;
            $q->contract_unit = isset($units[$q->contract_unit]) ? $units[$q->contract_unit]['hr_unit_short_name'] : $q->contract_unit;
            $q->production_unit = isset($units[$q->production_unit]) ? $units[$q->production_unit]['hr_unit_short_name'] : $q->production_unit;
            $q->buyer = isset($buyers[$q->buyer]) ? $buyers[$q->buyer]->b_shortname : $q->buyer;
            $q->buyer_name = isset($buyers[$q->buyer]) ? $buyers[$q->buyer]->b_name : $q->buyer;
            $q->brand = isset($brands[$q->brand]) ? $brands[$q->brand]->br_name : $q->brand;
            $q->season = isset($seasons[$q->season]) ? $seasons[$q->season]->se_name : $q->season;
            $q->product_type = $productType[$q->prd_type_id]->prd_type_name??'';
            $q->garment_type = $gmtType[$q->gmt_id]->gmt_name??'';
            $q->orderCM = $orderFob[$q->order_id]->orderCM ?? 0;
            $q->total_fob = $orderFob[$q->order_id]->orderFob ?? 0;
            $q->total_order_fob = $q->order_qty * $q->total_fob;
            $q->total_order_cm = $q->order_qty * $q->cm;
            $q->month_year = $q->month.'-'.$q->year;
            $q->wash_cm = $washCost[$q->order_id]->unit_price ?? 0;
            $q->wash = $washCost[$q->order_id]->unit_price ?? 0;
            $q->total_order_wash = $q->order_qty * $q->wash;
            $q->wash_type = '';
            $q->wash_type_data = '';
            $q->cpm = ($q->cm > 0 && $q->smv > 0) ? $q->cm/$q->smv : 0;
            $q->cm_smv = number_format((float)$q->cpm, 2, '.', '');
            $q->total_order_cpm = $q->order_qty * $q->cpm;
            $q->ex_factory_date = ($q->ex_factory_date != null && $q->ex_factory_date != '')?date('Y-m-d', strtotime($q->ex_factory_date)):'';
            $erp_file_no = isset($sales_contact_info[$q->order_id]->file_no) ? $sales_contact_info[$q->order_id]->file_no : '';
            $q->sales_contract_no = isset($sales_contact_info[$q->order_id]->lc_contract_no) ? $sales_contact_info[$q->order_id]->lc_contract_no : '';
            $q->file_no = !empty($erp_file_no)  ? $erp_file_no : $oracleOrdersFile[$q->order_id] ??'';

            $available_minute = 60 * ($order_productions[$q->order_id]->working_hour ?? 0);
            $epm = $available_minute > 0 ? (float)$q->total_order_cm/(float)$available_minute : 0;
            // $q->manpower = $order_productions[$q->order_id]->manpower ?? 0;
            $q->working_hour =$order_productions[$q->order_id]->working_hour ?? 0;
            $q->available_minute = $available_minute;
            $q->epm = number_format($epm,4,'.','');
            if(!empty($ordCadCons[$q->order_id])) {
                $q->cad_consumption = number_format(($ordCadCons[$q->order_id]), 3, '.', '')??0;
            } else {
                $q->cad_consumption = '-';
            }
            
            $q->created_by = $getUser[$q->created_by]??null;
            // dd(($order_productions[$q->order_id]->manpower ?? 0),($order_productions[$q->order_id]->working_hour ?? 0), $q->total_order_cm,$available_minute);
            if(isset($q->stl_id))
            {
                if (isset($wash_types[$q->stl_id])) {
                    if (isset($input['export']) && $input['export'] == 'excel') {
                        $q->wash_type_data = collect($wash_types[$q->stl_id])->groupBy('category_name')->map(function ($c, $key) {
                            return rtrim(implode(', ', collect($c)->pluck('wash_name')->values()->all()), ',');
                        })->all();
                        $q->wash_type = rtrim(implode(', ', collect($q->wash_type_data)->keys()->all()), ',');
                    } else {
                        $q->wash_type_data = collect($wash_types[$q->stl_id])->groupBy('category_name')->map(function ($c, $key) {
                            $wash = new stdClass;
                            $wash->name = trim(str_replace('Wash','',$key));
                            $wash->types = collect($c)->pluck('wash_name')->values()->all();
                            return $wash;
                        })->values()->all();
                        $q->wash_type = rtrim(implode(', ', collect($q->wash_type_data)->pluck('name')->all()), ',');
                    }
                }
            }
            if(file_exists( public_path().$q->stl_img_link)){
                $q->stl_img_link = $q->stl_img_link;
            }
            else{
                $q->stl_img_link = '/assets/files/style/placeholder.png';
            }

            $totalPoQty = $orderPoQty[$q->order_id]??0;
            $button = '<a class="order-new dropdown-item btn btn-md iq-header popover-text" data-type="Order View" id="order-view-' . $q->order_id . '" data-orderid="' . $q->order_id . '" ><i class="las la-fighter-jet icon-action"></i> Order Quick View</a>';
            $editClass = 'disabled-color';
            $editDisble = 'disabled';
            if ($q->unit_change_status != 1) {
                $editClass = '';
                $editDisble = '';
            }

            // $button .= '<a data-type="Order Edit" data-orderid="'.$q->order_id.'" class="dropdown-item btn btn-md iq-header popover-text add-new '.$editClass.'"'.$editDisble.'><i class="ace-icon fa fa-pencil icon-color-edit bigger-120"></i>  Order Edit</a>';

            $button .= '<a href="'.url("merch/order-costing/$q->order_id").'" target="_blank" class="dropdown-item btn btn-md iq-header popover-text"><i class="las la-dollar-sign icon-action"></i> Order Costing</a>';

            $poClass = 'disabled-color';
            $poDisble = 'disabled';
            if ($q->bom_status == 1 && $q->costing_status == 1) {
                $poClass = '';
                $poDisble = '';
            }
            $button .= '<a href="'.url("merch/po-order?order_id=$q->order_id").'" target="_blank" class="dropdown-item btn btn-md iq-header popover-text '.$poClass.'"'.$poDisble.'><i class="ace-icon fa fa-cart-plus icon-color-edit bigger-120"></i>  Place To PO</a>';

            $button .= '<a href="'.url("merch/order/orderSingleview/$q->order_id").'" target="_blank" class="dropdown-item btn btn-md iq-header popover-text"><i class="las la-file-invoice icon-action"></i> Order BOM View</a>';

            $button .= '<a href="'.url("merch/orders/$q->order_id?view_type=view").'" target="_blank" class="dropdown-item btn btn-md iq-header popover-text"><i class="las la-eye icon-action"></i> Order View</a>';
            $button .= '<a href="'.url("merch/orders/costingView/$q->order_id/view").'" target="_blank" class="dropdown-item btn btn-md iq-header popover-text"><i class="las la-eye icon-action"></i> Order Costing View</a>';

            $poliClass = '';
            $poliDisble = '';
            if($totalPoQty == 0){
                $poliClass = 'disabled-color';
                $poliDisble = 'disabled';
            }
            $button .= '<a data-type="PO List" data-orderid="'.$q->order_id.'" class="dropdown-item btn btn-md iq-header popover-text order-new '.$poliClass.'"'.$poliDisble.'><i class="ace-icon fa fa-list icon-color-edit bigger-120"></i>  PO List</a>';

            $button .= '<a data-type="Booking Report" data-orderid="'.$q->order_id.'" class="dropdown-item btn btn-md iq-header popover-text order-new"><i class="ace-icon las la-file-invoice icon-color-edit bigger-120"></i>  Booking Report</a>';

            $unlClass = 'disabled-color';
            $unlDisble = 'disabled';
            if($totalPoQty == 0 && $q->costing_status == 1){
                $unlClass = '';
                $unlDisble = '';
            }
            // $button .= '<a class="dropdown-item btn btn-md popover-text '.$unlClass.'"'.$unlDisble.' onClick="showUnlockOrderModal('.$q->order_id.')"><i class="ace-icon fa fa-lock icon-color-edit bigger-120"></i> Order Unlock</a>';


            $q->button = $button;
            return $q;
        });
        
        if(count($unit) > 0)
        {
            $report_data = $report_data->whereIn('unit',$unit)->sortBy('unit');
        }
        if(isset($input['buyer']) && count($input['buyer']) > 0)
        {
            $report_data = $report_data->whereIn('b_id',$input['buyer']);
        }
        if(isset($input['brand']) && count($input['brand']) > 0)
        {
            $report_data = $report_data->whereIn('brand',$input['brand']);
        }
        if (isset($input['global_search'])) {
            $report_data = collect($report_data)->filter(function ($item) use ($input) {
                return strtolower($item->unit) == strtolower($input['global_search']) ||
                strtolower($item->order_no) == strtolower($input['global_search']) ||
                strtolower($item->file_no) == strtolower($input['global_search']) ||
                strtolower($item->month) == strtolower($input['global_search']) ||
                strtolower($item->year) == strtolower($input['global_search']) ||
                strtolower($item->buyer) == strtolower($input['global_search']) ||
                strtolower($item->brand) == strtolower($input['global_search']) ||
                strtolower($item->style) == strtolower($input['global_search']) ||
                strtolower($item->season) == strtolower($input['global_search']) ||
                $item->order_qty == $input['global_search'] ||
                strtolower($item->pcd_date) == strtolower($input['global_search']) ||
                strtolower($item->ex_factory_date) == strtolower($input['global_search']) ||
                $item->smv == $input['global_search'] ||
                $item->cm == $input['global_search'] ||
                $item->wash_cm == $input['global_search'] ||
                $item->total_fob == $input['global_search'] ||
                $item->sah == $input['global_search'];
            });
        }
        if (isset($input['file_no'])) {
            $file_no = $input['file_no'];
            $report_data = collect($report_data)->where('file_no',$file_no);

        }
        $data = [
            'buyer_wise_data' => $report_data->sortBy('buyer')->groupBy('buyer_name'),
            'unit_wise_data' => $report_data->sortBy('unit_sort')->groupBy('unit')->map(function($u,$ukey){
                $unit = (Object)[];
                $unit->name = $ukey;
                $unit->buyers = collect($u)->sortBy('buyer')->groupBy('buyer_name')->map(function($b,$bkey){
                    $buyer = (Object)[];
                    $buyer->name = $bkey;
                    $buyer->total_style = $b->pluck('style')->unique()->count();
                    $buyer->product_types = collect($b)->groupBy('product_type')->map(function($p,$pkey){
                        $product_type = (Object)[];
                        $product_type->name = $pkey;
                        $product_type->order_qty = $p->sum('order_qty');
                        $product_type->sah = $p->sum('sah');
                        $product_type->avg_smv = $p->avg('smv');
                        $product_type->avg_epm = $p->avg('epm');
                        $product_type->cm = $p->avg('cm');
                        $product_type->total_cm = $p->sum('total_order_cm');
                        $product_type->wash_cm = $p->avg('wash_cm');
                        $product_type->total_wash_cm = $p->sum('total_order_wash');
                        $product_type->fob = $p->avg('total_fob');
                        $product_type->total_fob = $p->sum('total_order_fob');
                        return $product_type;
                    })->values();
                    return $buyer;
                })->values();
                $unit->total_style = $unit->buyers->sum('total_style');
                $unit->order_qty = $u->sum('order_qty');
                $unit->sah = $u->sum('sah');
                $unit->avg_smv = $u->avg('smv');
                $unit->avg_epm = $u->avg('epm');
                $unit->cm = $u->avg('cm');
                $unit->total_cm = $u->sum('total_order_cm');
                $unit->wash_cm = $u->avg('wash_cm');
                $unit->total_wash_cm = $u->sum('total_order_wash');
                $unit->fob = $u->avg('total_fob');
                $unit->total_fob = $u->sum('total_order_fob');
                return $unit;
            })->values(),
        ];
        // dd($data['unit_wise_data']);
        // dd($report_data->groupBy('buyer_name'));
        return $data;
    }

    protected function orderConsumptionMonitoringReportData($input)
    {

        $units = unit_by_id();
        $brands = brand_by_id();
        $buyers = buyer_by_id();
        $seasons = season_by_id();
        $productType = product_type_by_id();
        $gmtType = garment_type_by_id();

        $wash_types = $this->style_wash_types();
        $unit = [];
        $brand = [];

        if (isset($input['brand']) && count($input['brand']) > 0) {
            $brand = $input['brand'];
        }
        if (isset($input['unit']) && count($input['unit']) > 0) {
            $unit = $input['unit'];
            if (in_array('CEIL', $input['unit'])) {
                array_push($unit, 'CEG');
            }
        }


        $year = '';
        $month = '';
        $order_year = '';
        $order_month = '';
        if ($input['date_type'] == 'month') {
            if ($input['year_month'] != '') {
                $year_month = $input['year_month'];
                $year = substr(date('Y', strtotime($year_month)), 2, 2);
                $month = date("M", strtotime($year_month));

                $order_year = (int) date('Y', strtotime($year_month));
                $order_month = (int) date("m", strtotime($year_month));
            }
        } elseif ($input['date_type'] == 'year') {
            if ($input['year'] != '') {
                $year = substr($input['year'], 2, 2);
                $order_year = $input['year'];
            }
        }
        $erppoOrderList = [];
        // DB::enableQueryLog();
        if(isset($input['range_type']) && $input['range_type'] == 'po' && isset($input['from_date']) && $input['from_date'] != '' && isset($input['to_date']) && $input['to_date'] != '')
        {
            $erppoOrderList = DB::table('mr_purchase_order as a')
            ->select('mr_order_entry_order_id as order_id','a.po_ex_fty')
            ->whereBetween('po_ex_fty', [$input['from_date'], $input['to_date']])
            ->distinct()
            ->pluck('order_id')->toArray();
        }elseif (isset($input['range_type']) && $input['range_type'] == 'issue' && isset($input['from_date']) && $input['from_date'] != '' && isset($input['to_date']) && $input['to_date'] != '') {
            $erppoOrderList = DB::table('mbm_store_inventory.st_issue')
            ->select('ref_order_id')
            ->whereBetween('issue_date', [$input['from_date'], $input['to_date']])
            ->distinct()
            ->pluck('ref_order_id')->toArray();
        }


        $erpOrders = collect(DB::table('mr_order_entry as a')
                ->select(
                    'a.unit_id as unit',
                    'a.unit_change_status','a.order_id',
                    'a.bom_status','a.costing_status',
                    'a.order_code as order_no',
                    'a.order_qty',
                    'a.order_id',
                    'a.order_delivery_date as ex_factory_date',
                    'a.mr_season_se_id as season',
                    'c.stl_no as style',
                    'c.stl_img_link',
                    'a.mr_brand_br_id as brand',
                    'c.stl_smv as smv',
                    'bc.cm',
                    'a.order_month',
                    'a.order_year',
                    'a.lsa_status','a.order_status','a.bulk_consumption',
                    // DB::raw('0 as cm '),
                    'a.pcd as pcd_date',
                    DB::raw('substring(a.order_year,3,2) as year'),
                    \DB::raw('(CASE
                    WHEN a.order_month = "1" THEN "Jan"
                    WHEN a.order_month = "2" THEN "Feb"
                    WHEN a.order_month = "3" THEN "Mar"
                    WHEN a.order_month = "4" THEN "Apr"
                    WHEN a.order_month = "5" THEN "May"
                    WHEN a.order_month = "6" THEN "Jun"
                    WHEN a.order_month = "7" THEN "Jul"
                    WHEN a.order_month = "8" THEN "Aug"
                    WHEN a.order_month = "9" THEN "Sep"
                    WHEN a.order_month = "10" THEN "Oct"
                    WHEN a.order_month = "11" THEN "Nov"
                    WHEN a.order_month = "12" THEN "Dec"
                    ELSE 0
                    END) AS month'),
                    'a.mr_buyer_b_id as buyer',
                    'a.order_id',
                    'c.stl_id', 'c.prd_type_id', 'c.gmt_id', 'a.mr_buyer_b_id as b_id',
                    DB::raw('round((a.order_qty*c.stl_smv)/60) as sah'),'c.gender', 'c.stl_description as style_description'
                )
                ->leftJoin('mr_style as c', 'a.mr_style_stl_id', '=', 'c.stl_id')
                ->leftJoin('hr_unit as u', 'a.unit_id', '=', 'u.hr_unit_id')
                ->leftJoin('mr_order_bom_other_costing as bc', 'a.order_id', '=', 'bc.mr_order_entry_order_id')
                ->where('a.unit_id', '<>', 8)
                ->where('a.order_qty', '>', 0)
                ->when(isset($input['style']) && count($input['style']) > 0, function ($q) use ($input) {
                    $q->whereIn('c.stl_no', $input['style']);
                })
                ->when(count($unit) > 0, function ($q) use ($unit) {
                    $q->whereIn('u.hr_unit_short_name', $unit);
                })
                ->when(isset($input['order']) && $input['order'] != '', function ($q) use ($input) {
                    $q->where('a.order_code', $input['order']);
                })
                ->when(isset($input['range_type']) && $input['range_type'] == 'order' && isset($input['from_date']) && $input['from_date'] != '', function ($q) use ($input) {
                    // $q->where('a.order_delivery_date', $input['ex_factory_date']);
                    $q->whereBetween('a.order_delivery_date', [$input['from_date'], $input['to_date']]);
                })
                ->when($order_year, function ($q) use ($order_year) {
                    $q->where('a.order_year', $order_year);
                })
                ->when($order_month, function ($q) use ($order_month) {
                    $q->where('a.order_month', $order_month);
                })
                ->when(count($erppoOrderList) > 0,function($q) use ($erppoOrderList){
                    $q->whereIn('a.order_id',$erppoOrderList);
                })
                ->orderBy('a.mr_buyer_b_id', 'asc')
                ->orderBy('a.order_year', 'desc')
                ->orderBy('a.order_month', 'desc')
                ->get());


        $order_ids = collect($erpOrders)->pluck('order_id');

        // $orderClrCon = DB::table('order_color_consumption')
        //         ->whereIn('order_id', $order_ids)
        //         ->where('bulk_consumption', '>', 0)
        //         ->select(DB::raw('AVG(bulk_consumption) as bulk_consumption'), 'order_id')
        //         ->groupBy('order_id')
        //         ->get()
        //         ->pluck('bulk_consumption', 'order_id');
        // dd($orderClrCon);

        $order_achieve_cons = collect(DB::table('mbm_production.cut_plan_order_color_achieve_consumption as ac')
            ->join('mr_order_entry as o','ac.order_id','o.order_id')
            ->join('mr_material_color as c','ac.clr_id','c.clr_id')
            ->leftJoin('order_color_consumption as oc', function ($q) {
                $q->on('oc.order_id', '=', 'ac.order_id')
                  ->on('oc.clr_id', '=', 'ac.clr_id');
            })
            ->selectRaw("o.order_id,o.order_code,ac.clr_id,ac.achieve_consumption,ac.fabric_req_qty,ac.net_consumption,ac.wastage_consumption,ac.clr_qty,ac.width,ac.fabric_rcv_qty,
            CASE WHEN c.clr_addt_name IS NOT NULL THEN CONCAT(c.clr_name,' (', c.clr_addt_name,')') ELSE c.clr_name END clr_name,oc.bulk_consumption")
            ->whereIn('ac.order_id', $order_ids)
            ->get())
            ->groupBy('order_id')->map(function($q){
                // $order = $q->first();
                // return (Object)[
                //     'order_id' => $order->order_id,
                //     'order_code' => $order->order_code,
                //     'achieve_consumption' => $q->avg('achieve_consumption'),
                //     'fabric_req_qty' => $q->sum('fabric_req_qty'),
                //     'colors' => $q
                // ];
                // dd($q);
                return collect($q)->groupBy('clr_id', true)->map(function($r){
                    return (Object)[
                        'achieve_consumption' => $r->avg('achieve_consumption'),
                        'fabric_req_qty' => $r->sum('fabric_req_qty'),
                    ];
                });
            });

        // dd($order_achieve_cons);
        $ord_bom_cost_bk = collect(DB::table('mr_order_bom_costing_booking')
            ->select('mr_cat_item_id', 'id as bom_cost_bk_id', 'consumption','order_id',
            'extra_percent', DB::raw('FORMAT(((consumption * IFNULL(extra_percent,0))/100) + consumption, 4) as unit_consumption'),'size')
            ->whereIn('order_id', $order_ids)
            ->where('mr_material_category_mcat_id', 1)
            ->get()
            ->groupBy('order_id'))->map(function($q){
                return $q->sortByDesc('unit_consumption')->first();
            });
        $cutComple = collect(DB::table('mbm_production.cut_complete')
            ->select('order_id', 'clr_id')
            ->whereIn('order_id', $order_ids)
            ->get())
            ->groupBy('order_id', true)
                ->map(function($q){
                    return $q->keyBy('clr_id');
                });
        // dd($cutComple);

        $booking_details = collect(DB::table('mr_booking')
            ->select('mr_order_bom_costing_booking_id as bom_cost_bk_id', 'booking_consumption', 'mr_booking_id', 'booking_qty','order_id')
            ->whereIn('order_id', $order_ids)
            ->whereIn('mr_order_bom_costing_booking_id',collect($ord_bom_cost_bk)->pluck('bom_cost_bk_id')->all())
            ->get()
            ->groupBy('order_id'))->map(function($q){
                $data = $q->first();
                return (Object)[
                    'order_id' => $data->order_id,
                    'bom_cost_bk_id' => $data->bom_cost_bk_id,
                    'booking_consumption' => $q->avg('booking_consumption'),
                ];
            });

        $pi_details = collect(DB::table('cm_pi_details')
            ->select('pi_id', 'mr_order_bom_costing_booking_id as bom_cost_bk_id', 'consumption as pi_consumption','order_id', 'garments_qty','pi_qty','size')
            ->whereIn('order_id', $order_ids)
            ->whereIn('mr_order_bom_costing_booking_id',collect($ord_bom_cost_bk)->pluck('bom_cost_bk_id')->all())
            ->get()
            ->groupBy('order_id'))->map(function($q){
                $data = $q->first();
                $gmt_qty = $q->sum('garments_qty') ?? 0;
                $pi_qty = $q->sum('pi_qty') ?? 0;
                return (Object)[
                    'order_id' => $data->order_id,
                    'bom_cost_bk_id' => $data->bom_cost_bk_id,
                    'pi_consumption' => $gmt_qty > 0 && $pi_qty > 0 ? ($pi_qty/$gmt_qty) : 0,
                    'garment_qty' => $gmt_qty,
                    'width' => $data->size,
                    'pi_qty' => $pi_qty,
                ];
            });

        $order_received_widths = DB::table('mbm_store_inventory.fabric_color_rolls')
            ->whereIn('order_id',$order_ids)
            ->selectRaw("order_id,MAX(act_width) as act_width")
            ->groupBy('order_id')
            ->get()
            ->keyBy('order_id');
        $getColor = material_color_by_id();
        $stock_return = collect(DB::table('mbm_store_inventory.st_return_details')
            ->select('order_id','clr_id', 'stock_qty', 'inventory_qty')
            ->whereIn('order_id', $order_ids)
            ->get()
            ->groupBy('order_id'))->map(function($r){
                return collect($r)->groupBy('clr_id', true)->map(function($q, $ck){
                    // return (Object)[
                    //     'total_return_qty' => $q->sum('stock_qty') + $q->sum('inventory_qty'),
                    // ];
                    return ($q->sum('stock_qty') + $q->sum('inventory_qty'))??0;
                });
            });
        $poClrQty = collect(DB::table('mr_purchase_order')
            ->select('mr_order_entry_order_id as order_id', 'clr_id', 'po_qty')
            ->whereIn('mr_order_entry_order_id', $order_ids)
            ->get()
            ->groupBy('order_id'))->map(function($r){
                return collect($r)->groupBy('clr_id', true)->map(function($q, $ck){
                    return $q->sum('po_qty')??0;
                });
            });
        $issueQuery = DB::table('mbm_store_inventory.st_stocks')
            ->select(DB::raw("COALESCE(approved_consumption,pi_consumption) as issue_consumption"),'order_id','item_id','receive_qty', 'receive_stock','issued_qty','issued_stock','qty','stock', 'clr_id',
                DB::raw("CONCAT(order_id, '-', IFNULL (clr_id, '')) as order_clr")
            )
            ->whereIn('order_id', $order_ids)
            ->whereIn('item_id', collect($ord_bom_cost_bk)->pluck('mr_cat_item_id')->unique()->all());
        if (isset($input['range_type']) && $input['range_type'] === 'issue') {
            $issueQuery->where(DB::raw('COALESCE(issued_qty, 0) + COALESCE(issued_stock, 0)'), '>', 0);
        }
        $issue_details = $issueQuery->get();

        $issue_details = collect($issue_details)->groupBy('order_id')->map(function($r, $ordKey)use($getColor, $stock_return, $poClrQty, $order_achieve_cons, $cutComple){
                return collect($r)->groupBy('clr_id', true)->map(function($q, $ck)use($ordKey, $getColor, $stock_return, $poClrQty, $order_achieve_cons, $cutComple){
                    $returnStock = $stock_return[$ordKey]??'';
                    $poClr = $poClrQty[$ordKey]??'';
                    $achData = $order_achieve_cons[$ordKey]??'';
                    $cutComplate = $cutComple[$ordKey]??[];
                    $issueQty = ($q->sum('issued_qty') + $q->sum('issued_stock'));
                    if(isset($cutComplate[$ck])){
                        $clrStatus = 'Closed';
                    }elseif($issueQty > 0){
                        $clrStatus = 'Running';
                    }else{
                        $clrStatus = 'Pending';
                    }
                    // $clrStatus = isset($cutComplate[$ck])?'Close':'Running';
                    $returnQty = 0;
                    $clrQty = 0;
                    $achCon = 0;
                    $fabReqQty = 0;
                    if($returnStock != ''){
                        $returnQty = $returnStock[$ck]??0;
                    }
                    if($poClr != ''){
                        $clrQty = $poClr[$ck]??0;
                    }
                    if($achData != ''){
                        $achCon = $achData[$ck]->achieve_consumption??0;
                        $fabReqQty = $achData[$ck]->fabric_req_qty??0;
                    }
                    $clrName = '';
                    if(isset($getColor[$ck])){
                        $addClr = $getColor[$ck]->clr_addt_name??null;
                        if($addClr != null){
                            $clrName = $addClr;
                        }else{
                            $clrName = $getColor[$ck]->clr_name??'';
                        }
                    }

                    return (Object)[
                        'clr_name' => $clrName,
                        'issue_consumption' => number_format($q->where('issue_consumption', '>', 0)->max('issue_consumption'),4,'.',''),
                        'total_receive' => $q->sum('receive_qty') + $q->sum('receive_stock'),
                        'total_issue' => $issueQty,
                        'balance' => $q->sum('qty') + $q->sum('stock'),
                        'return_qty' => $returnQty,
                        'item_id' => $q->first()->item_id??23,
                        'clr_qty' => $clrQty,
                        'ach_cons' => $achCon,
                        'fab_req_qty' => $fabReqQty,
                        'cut_complete' => $clrStatus,
                    ];
                });
            });
        // dd($issue_details);

        // $uniqueLineTargets = DB::table('daily_productions')
        // ->select('order_id', 'pt_daily_line_target_id')
        // ->whereIn('order_id',$order_ids)
        // ->where('mr_operation_type_id',2)
        // ->where('status','Out')
        // ->distinct()
        // ->groupBy('order_id', 'pt_daily_line_target_id');

        // Main query to sum hours and workers
        $order_productions = [];
        // $order_productions = DB::table('pt_sewing_daily_line_targets as lt')
        // ->joinSub($uniqueLineTargets, 'unique_line_targets', function ($join) {
        //     $join->on('lt.id', '=', 'unique_line_targets.pt_daily_line_target_id');
        // })
        // ->select(
        //     'unique_line_targets.order_id',
        //     DB::raw('SUM(lt.total_man_hrs) as working_hour'),
        //     // DB::raw('SUM(lt.mo+lt.helper+lt.iron_man) as manpower')
        // )
        // ->groupBy('unique_line_targets.order_id')
        // ->get()->keyBy('order_id');


        // $sales_contact_amend = DB::table('cm_sales_contract_amend as a')
        // ->select('a.amend_no', 'a.cm_sales_contract_id', 'a.id')
        // ->orderBy('a.amend_no', 'desc')
        // ->get();
        // $sales_contact_amend = collect($sales_contact_amend)
        // ->groupBy('cm_sales_contract_id', true)
        // ->map(function($q){
        //     return $q->pluck('id')->first();
        // });

        // $file_info = DB::table('cm_file')->get()->pluck('file_no','id');
        $sales_contact_info = [];
        // $sales_contact_info = DB::table('cm_sales_contract_order as a')
        // ->leftJoin('cm_sales_contract as c','a.cm_sales_contract_id','c.id')
        // ->select('a.mr_order_entry_order_id', 'c.lc_contract_no', 'c.file_no_id')
        // ->whereIn('a.cm_sales_contract_amend_id', $sales_contact_amend)
        // ->get();
        // $sales_contact_info = collect($sales_contact_info)
        // ->groupBy('mr_order_entry_order_id', true)
        // ->map(function($q) use($file_info){
        //     $p = $q->first();
        //     $p->file_no =isset($file_info[$p->file_no_id])? $file_info[$p->file_no_id] : '';
        //     return $p;
        // });


        // dd($salesContract);
        // dd($order_ids,$erpOrders);
        //
        // if (empty($brand) && count($brand) == 0) {
        //     $MonthlyOracleOrders = $this->getForOrderOraOrders($unit, $input, $year, $month);
        // } else {
        //     $MonthlyOracleOrders = collect([]);
        // }

        //$oracleOrdersFile = collect($MonthlyOracleOrders)->whereNotNull('erp_id')->pluck('file_no', 'erp_id')->all();
        $oracleOrdersFile = collect([]);

        $orderStlId = collect($erpOrders)->pluck('stl_id', 'order_id')->filter()->toArray();

        // $orderId = collect($erpOrders)->pluck('order_id')->filter()->toArray();
        // $styleFob = DB::table('mr_stl_bom_other_costing')->select('mr_style_stl_id', 'cm as styleCM', 'agent_fob as styleFob')
        //     ->whereIn('mr_style_stl_id', array_values($orderStlId))->get()->keyBy('mr_style_stl_id');

        $orderFob = DB::table('mr_order_bom_other_costing')->select('mr_order_entry_order_id', 'cm as orderCM', 'agent_fob as orderFob')
            ->whereIn('mr_order_entry_order_id', array_keys($orderStlId))->get()->keyBy('mr_order_entry_order_id');

        // $washCost = DB::table('mr_order_operation_n_cost')
        //     ->select('mr_order_entry_order_id','unit_price')
        //     ->whereIn('mr_order_entry_order_id', array_values($orderId))
        //     ->where('mr_operation_opr_id', 9)
        //     ->where('opr_type', 2)
        //     ->get()->keyBy('mr_order_entry_order_id');

        $orderPoQty = PurchaseOrder::orderWisePoQty();

        // $queries = DB::getQueryLog();
        // dd($queries);
        $unitsSortingOrder = ['MBM' => 1,'CEIL'=>2,'AQL'=>3,'GSL'=>4];
        $report_data = collect($erpOrders)->map(function ($q) use ( $orderFob, $wash_types, $input,$orderPoQty,$oracleOrdersFile,
            $sales_contact_info,$units,$brands,$buyers,$seasons, $productType, $gmtType,$order_productions,$unitsSortingOrder,$ord_bom_cost_bk,
            $booking_details,$pi_details,$issue_details,$stock_return,$order_received_widths, $order_achieve_cons) {
            // $q->cm =  $q->cm != null ? $q->cm : $styleFob[$q->stl_id]->styleCM ?? 0;
            // $q->total_fob = $styleFob[$q->stl_id]->styleFob ?? 0;
            $q->unit = isset($units[$q->unit]) ? $units[$q->unit]['hr_unit_short_name'] : $q->unit;
            $q->unit_name = isset($units[$q->unit]) ? $units[$q->unit]['hr_unit_name'] : $q->unit;
            $q->unit_sort = $unitsSortingOrder[$q->unit] ?? 5;
            $q->buyer = isset($buyers[$q->buyer]) ? $buyers[$q->buyer]->b_shortname : $q->buyer;
            $q->buyer_name = isset($buyers[$q->buyer]) ? $buyers[$q->buyer]->b_name : $q->buyer;
            $q->brand = isset($brands[$q->brand]) ? $brands[$q->brand]->br_name : $q->brand;
            $q->season = isset($seasons[$q->season]) ? $seasons[$q->season]->se_name : $q->season;
            $q->product_type = $productType[$q->prd_type_id]->prd_type_name??'';
            $q->garment_type = $gmtType[$q->gmt_id]->gmt_name??'';
            $q->orderCM = $orderFob[$q->order_id]->orderCM ?? 0;
            $q->total_fob = $orderFob[$q->order_id]->orderFob ?? 0;
            $q->total_order_fob = $q->order_qty * $q->total_fob;
            $q->total_order_cm = $q->order_qty * $q->cm;
            $q->month_year = $q->month.'-'.$q->year;
            $q->gmt_qty = $q->order_qty;
            // $q->wash_cm = $washCost[$q->order_id]->unit_price ?? 0;
            // $q->wash = $washCost[$q->order_id]->unit_price ?? 0;
            // $q->total_order_wash = $q->order_qty * $q->wash;
            // $q->wash_type = '';
            // $q->wash_type_data = '';
            $q->cpm = $q->smv > 0 ? $q->cm/$q->smv : 0;
            $q->total_order_cpm = $q->order_qty * $q->cpm;
            $q->ex_fty = ($q->ex_factory_date != null && $q->ex_factory_date != '')?date('Y-m-d', strtotime($q->ex_factory_date)):'';
            // $erp_file_no = isset($sales_contact_info[$q->order_id]->file_no) ? $sales_contact_info[$q->order_id]->file_no : '';
            // $q->sales_contract_no = isset($sales_contact_info[$q->order_id]->lc_contract_no) ? $sales_contact_info[$q->order_id]->lc_contract_no : '';
            // $q->file_no = !empty($erp_file_no)  ? $erp_file_no : $oracleOrdersFile[$q->order_id] ??'';

            $available_minute = 60 * ($order_productions[$q->order_id]->working_hour ?? 0);
            $epm = $available_minute > 0 ? (float)$q->total_order_cm/(float)$available_minute : 0;
            // $q->manpower = $order_productions[$q->order_id]->manpower ?? 0;
            $q->working_hour =$order_productions[$q->order_id]->working_hour ?? 0;
            $q->available_minute = $available_minute;
            $q->epm = number_format($epm,4,'.','');

            $q->c_cons = number_format($ord_bom_cost_bk[$q->order_id]->unit_consumption ?? 0,4,'.','') ?? 0;
            $q->order_req_qty = round($q->order_qty * $q->c_cons);
            // $q->b_cons = number_format($booking_details[$q->order_id]->booking_consumption ?? 0,4,'.','') ?? 0;

            $q->width =$pi_details[$q->order_id]->width ?? null;
            $q->act_width = null;
            $q->marker_type = null;
            // $q->booking_required_qty = round($q->booking_cons*$q->order_qty);
            $q->b_cons = number_format($pi_details[$q->order_id]->pi_consumption ?? 0,4,'.','') ?? 0;
            $q->style = Str::limit($q->style, 11);
            $q->b_qty = $pi_details[$q->order_id]->garment_qty??0;
            $q->f_qty = $pi_details[$q->order_id]->pi_qty??0;
            $q->received_width = isset($order_received_widths[$q->order_id]) ? round($order_received_widths[$q->order_id]->act_width) : null;
            $q->order_status = $q->order_status == 'Closed' ? 'Closed' : 'Running';
            $q->bulk_cons = $q->bulk_consumption ?? 0;
            // clr wise group
            $color = $issue_details[$q->order_id]??'';

            if($color == ''){
                $color = collect([
                    'cut_complete' => '-',
                    'clr_name' => '-',
                    'clr_qty' => '-',
                    'iss_cons' => '-',
                    'bulk_cons' => '-',
                    'recv_qty' => '-',
                    'issue_req_qty' => '-',
                    'iss_qty' => '-',
                    'item_id' => '-',
                    'return' => '-',
                    'act_return_qty' => '-',
                    'return_diff' => '-',
                    'balance' => '-',
                    'saved_access' => '-',
                    'achieve_cons_data' => [],
                    'achieve_cons' => '-',
                    'fab_req_qty' => '-',
                    'achieve_saved_access' => '0',
                ])->toArray();
                $q->clr_data = [$color];
            }else{
                $color = collect($color)->map(function($clr)use($q){
                    $reqQty = round($q->bulk_consumption * $clr->clr_qty)??0;
                    $issueQty = round($clr->total_issue)??0;
                    $actReturnQty = $clr->total_issue > $reqQty ? round($clr->total_issue) - $reqQty : 0;
                    $returnDiffQty = $clr->return_qty > 0 ? ($clr->return_qty != $actReturnQty ? ($actReturnQty - round($clr->return_qty)) : 0) : 0;
                    $achSaveAcc = ($clr->fab_req_qty ?? 0) > 0 ? ($clr->fab_req_qty -  $issueQty) : 0;
                    return [
                        'clr_name' => $clr->clr_name,
                        'cut_complete' => $clr->cut_complete,
                        'clr_qty' => $clr->clr_qty,
                        'iss_cons' => number_format($clr->issue_consumption ?? 0,4,'.',''),
                        'bulk_cons' => $q->bulk_consumption,
                        'recv_qty' => round($clr->total_receive)??0,
                        'issue_req_qty' => $reqQty,
                        'iss_qty' => $issueQty,
                        'item_id' => $clr->item_id??23,
                        'return' => round($clr->return_qty)??0,
                        'act_return_qty' => $actReturnQty,
                        'return_diff' => $returnDiffQty,
                        'balance' => round($clr->balance)??0,
                        'saved_access' => '',
                        'achieve_cons_data' => [],
                        'achieve_cons' => $clr->ach_cons??0,
                        'fab_req_qty' => $clr->fab_req_qty??0,
                        'achieve_saved_access' => $achSaveAcc,
                    ];
                });
                $q->clr_data = $color;
            }

            $q->clr_length = count($q->clr_data)+1??1;
            $q->recv_qty = collect($color)->sum('recv_qty')??0;
            $q->iss_qty = collect($color)->sum('iss_qty')??0;
            $q->return = collect($color)->sum('return')??0;
            $q->balance = collect($color)->sum('balance')??0;

            // $q->iss_cons = number_format($issue_details[$q->order_id]->issue_consumption ?? 0,4,'.','') ?? 0;
            //
            // $q->recv_qty = isset($issue_details[$q->order_id]) ? round($issue_details[$q->order_id]->total_receive) : 0;

            $q->req_qty = round($q->bulk_cons * $q->order_qty);
            // $q->iss_qty = isset($issue_details[$q->order_id]) ? round($issue_details[$q->order_id]->total_issue) : 0;

            // $q->item_id = isset($issue_details[$q->order_id]) && isset($issue_details[$q->order_id]->item_id)?$issue_details[$q->order_id]->item_id:23;

            // $q->return = isset($stock_return[$q->order_id]->total_return_qty) ? round($stock_return[$q->order_id]->total_return_qty) : 0;
            // $q->return = isset($issue_details[$q->order_id]) ? round($issue_details[$q->order_id]->total_receive) : 0;

            // $q->act_return_qty = $q->iss_qty > $q->req_qty ? $q->iss_qty - $q->req_qty : 0;
            // $q->return_diff = $q->return > 0 ? ($q->return != $q->act_return_qty ? ($q->act_return_qty - $q->return) : 0) : 0;
            // $q->balance = isset($issue_details[$q->order_id]) ? round($issue_details[$q->order_id]->balance) : 0;
            // $q->saved_access = $q->req_qty > 0 ? ($q->f_qty - $q->req_qty) : 0;


            // $q->achieve_cons_data = $order_achieve_cons[$q->order_id]??[];
            // $q->achieve_cons = $order_achieve_cons[$q->order_id]->achieve_consumption ?? null;
            // $q->fab_req_qty = $order_achieve_cons[$q->order_id]->fabric_req_qty ?? null;
            // $q->achieve_saved_access = ($order_achieve_cons[$q->order_id]->fabric_req_qty ?? 0) > 0 ? ($order_achieve_cons[$q->order_id]->fabric_req_qty -  $q->req_qty) : 0;


            // dd(($order_productions[$q->order_id]->manpower ?? 0),($order_productions[$q->order_id]->working_hour ?? 0), $q->total_order_cm,$available_minute);
            // if(isset($q->stl_id))
            // {
            //     if (isset($wash_types[$q->stl_id])) {
            //         if (isset($input['export']) && $input['export'] == 'excel') {
            //             $q->wash_type_data = collect($wash_types[$q->stl_id])->groupBy('category_name')->map(function ($c, $key) {
            //                 return rtrim(implode(', ', collect($c)->pluck('wash_name')->values()->all()), ',');
            //             })->all();
            //             $q->wash_type = rtrim(implode(', ', collect($q->wash_type_data)->keys()->all()), ',');
            //         } else {
            //             $q->wash_type_data = collect($wash_types[$q->stl_id])->groupBy('category_name')->map(function ($c, $key) {
            //                 $wash = new stdClass;
            //                 $wash->name = trim(str_replace('Wash','',$key));
            //                 $wash->types = collect($c)->pluck('wash_name')->values()->all();
            //                 return $wash;
            //             })->values()->all();
            //             $q->wash_type = rtrim(implode(', ', collect($q->wash_type_data)->pluck('name')->all()), ',');
            //         }
            //     }
            // }
            if(file_exists( public_path().$q->stl_img_link)){
                $q->stl_img_link = $q->stl_img_link;
            }
            else{
                $q->stl_img_link = '/assets/files/style/placeholder.png';
            }

            $totalPoQty = $orderPoQty[$q->order_id]??0;
            $button = '<a class="order-new dropdown-item btn btn-md iq-header popover-text" data-type="Order View" id="order-view-' . $q->order_id . '" data-orderid="' . $q->order_id . '" ><i class="las la-fighter-jet icon-action"></i> Order Quick View</a>';
            $editClass = 'disabled-color';
            $editDisble = 'disabled';
            if ($q->unit_change_status != 1) {
                $editClass = '';
                $editDisble = '';
            }

            // $button .= '<a data-type="Order Edit" data-orderid="'.$q->order_id.'" class="dropdown-item btn btn-md iq-header popover-text add-new '.$editClass.'"'.$editDisble.'><i class="ace-icon fa fa-pencil icon-color-edit bigger-120"></i>  Order Edit</a>';

            $button .= '<a href="'.url("merch/order-costing/$q->order_id").'" target="_blank" class="dropdown-item btn btn-md iq-header popover-text"><i class="las la-dollar-sign icon-action"></i> Order Costing</a>';

            $poClass = 'disabled-color';
            $poDisble = 'disabled';
            if ($q->bom_status == 1 && $q->costing_status == 1) {
                $poClass = '';
                $poDisble = '';
            }
            $button .= '<a href="'.url("merch/po-order?order_id=$q->order_id").'" target="_blank" class="dropdown-item btn btn-md iq-header popover-text '.$poClass.'"'.$poDisble.'><i class="ace-icon fa fa-cart-plus icon-color-edit bigger-120"></i>  Place To PO</a>';

            $button .= '<a href="'.url("merch/order/orderSingleview/$q->order_id").'" target="_blank" class="dropdown-item btn btn-md iq-header popover-text"><i class="las la-file-invoice icon-action"></i> Order BOM View</a>';

            $button .= '<a href="'.url("merch/orders/$q->order_id?view_type=view").'" target="_blank" class="dropdown-item btn btn-md iq-header popover-text"><i class="las la-eye icon-action"></i> Order View</a>';
            $button .= '<a href="'.url("merch/orders/costingView/$q->order_id/view").'" target="_blank" class="dropdown-item btn btn-md iq-header popover-text"><i class="las la-eye icon-action"></i> Order Costing View</a>';

            $poliClass = '';
            $poliDisble = '';
            if($totalPoQty == 0){
                $poliClass = 'disabled-color';
                $poliDisble = 'disabled';
            }
            $button .= '<a data-type="PO List" data-orderid="'.$q->order_id.'" class="dropdown-item btn btn-md iq-header popover-text order-new '.$poliClass.'"'.$poliDisble.'><i class="ace-icon fa fa-list icon-color-edit bigger-120"></i>  PO List</a>';

            $button .= '<a data-type="Booking Report" data-orderid="'.$q->order_id.'" class="dropdown-item btn btn-md iq-header popover-text order-new"><i class="ace-icon las la-file-invoice icon-color-edit bigger-120"></i>  Booking Report</a>';

            $unlClass = 'disabled-color';
            $unlDisble = 'disabled';
            if($totalPoQty == 0 && $q->costing_status == 1){
                $unlClass = '';
                $unlDisble = '';
            }
            // $button .= '<a class="dropdown-item btn btn-md popover-text '.$unlClass.'"'.$unlDisble.' onClick="showUnlockOrderModal('.$q->order_id.')"><i class="ace-icon fa fa-lock icon-color-edit bigger-120"></i> Order Unlock</a>';


            $q->button = $button;
            return $q;
        });

        $report_data = collect($report_data)->where('b_cons', '>', 0);

        if(count($unit) > 0 && count($report_data) > 0)
        {
            $report_data = $report_data->whereIn('unit',$unit)->sortBy('unit');
        }
        if(isset($input['buyer']) && count($input['buyer']) > 0 && count($report_data) > 0)
        {
            $report_data = $report_data->whereIn('b_id',$input['buyer']);
        }
        if(isset($input['brand']) && count($input['brand']) > 0 && count($report_data) > 0)
        {
            $report_data = $report_data->whereIn('brand',$input['brand']);
        }
        // if (isset($input['global_search'])) {
        //     $report_data = collect($report_data)->filter(function ($item) use ($input) {
        //         return strtolower($item->unit) == strtolower($input['global_search']) ||
        //         strtolower($item->order_no) == strtolower($input['global_search']) ||
        //         strtolower($item->file_no) == strtolower($input['global_search']) ||
        //         strtolower($item->month) == strtolower($input['global_search']) ||
        //         strtolower($item->year) == strtolower($input['global_search']) ||
        //         strtolower($item->buyer) == strtolower($input['global_search']) ||
        //         strtolower($item->brand) == strtolower($input['global_search']) ||
        //         strtolower($item->style) == strtolower($input['global_search']) ||
        //         strtolower($item->season) == strtolower($input['global_search']) ||
        //         $item->order_qty == $input['global_search'] ||
        //         strtolower($item->pcd_date) == strtolower($input['global_search']) ||
        //         strtolower($item->ex_factory_date) == strtolower($input['global_search']) ||
        //         $item->smv == $input['global_search'] ||
        //         $item->cm == $input['global_search'] ||
        //         $item->wash_cm == $input['global_search'] ||
        //         $item->total_fob == $input['global_search'] ||
        //         $item->sah == $input['global_search'];
        //     });
        // }
        if (isset($input['file_no']) && count($report_data) > 0) {
            $file_no = $input['file_no'];
            $report_data = collect($report_data)->where('file_no',$file_no);

        }
        $data = $report_data->sortBy('buyer')->groupBy('buyer_name');

        return $data;
    }

    protected function orderReconciliationReportData($input)
    {
        $units = unit_by_id();
        $brands = brand_by_id();
        $buyers = buyer_by_id();
        $seasons = season_by_id();
        $productType = product_type_by_id();
        $gmtType = garment_type_by_id();

        $year = '';
        $month = '';
        $order_year = '';
        $order_month = '';
        if ($input['date_type'] == 'month') {
            if ($input['year_month'] != '') {
                $year_month = $input['year_month'];
                $year = substr(date('Y', strtotime($year_month)), 2, 2);
                $month = date("M", strtotime($year_month));

                $order_year = (int) date('Y', strtotime($year_month));
                $order_month = (int) date("m", strtotime($year_month));
            }
        } elseif ($input['date_type'] == 'year') {
            if ($input['year'] != '') {
                $year = substr($input['year'], 2, 2);
                $order_year = $input['year'];
            }
        }

        $erpOrders = collect(DB::table('mr_order_entry as a')
            ->select('a.unit_id as unit', 'a.unit_change_status','a.order_id', 'a.bom_status','a.costing_status', 'a.order_code as order_no', 'a.order_qty', 'a.order_id', 'a.order_delivery_date as ex_factory_date', 'a.mr_season_se_id as season', 'c.stl_no as style_name', 'c.stl_img_link', 'a.mr_brand_br_id as brand', 'c.stl_smv as s_smv','c.production_smv as p_smv', 'bc.cm as unit_pre_cm', 'bc.agent_fob as unit_fob', 'a.order_month as month', 'a.order_year', 'a.lsa_status', 'a.pcd as pcd_date', DB::raw('substring(a.order_year,3,2) as year'), 'a.mr_buyer_b_id as buyer', 'a.order_id', 'c.stl_id', 'c.prd_type_id', 'c.gmt_id', 'a.mr_buyer_b_id as b_id','c.gender', 'c.stl_description as style_description', 'a.sales_contract_id',
                'c.unit_wise_stl_smv as stl_smv',
                'c.unit_wise_production_smv as production_smv',
            )
            ->leftJoin('mr_style as c', 'a.mr_style_stl_id', '=', 'c.stl_id')
            ->leftJoin('mr_order_bom_other_costing as bc', 'a.order_id', '=', 'bc.mr_order_entry_order_id')
            ->where('a.unit_id', '<>', 8)
            ->where('a.order_qty', '>', 0)
            ->when(isset($input['unit']) && count($input['unit']) > 0, function ($q) use ($input) {
                $q->whereIn('a.unit_id', $input['unit']);
            })
            ->when(isset($input['buyer']) && count($input['buyer']) > 0, function ($q) use ($input) {
                $q->whereIn('a.mr_buyer_b_id', $input['buyer']);
            })
            ->when(isset($input['brand']) && count($input['brand']) > 0, function ($q) use ($input) {
                $q->whereIn('a.mr_brand_br_id', $input['brand']);
            })
            ->when(isset($input['style']) && count($input['style']) > 0, function ($q) use ($input) {
                $q->whereIn('c.stl_no', $input['style']);
            })
            ->when(isset($input['order']) && $input['order'] != '', function ($q) use ($input) {
                $q->where('a.order_code', $input['order']);
            })
            ->when(isset($input['ex_factory_from']) && $input['ex_factory_from'] != '', function ($q) use ($input) {
                $q->whereBetween('a.order_delivery_date', [$input['ex_factory_from'], $input['ex_factory_to']]);
            })
            ->when($order_year, function ($q) use ($order_year) {
                $q->where('a.order_year', $order_year);
            })
            ->when($order_month, function ($q) use ($order_month) {
                $q->where('a.order_month', $order_month);
            })
            ->orderBy('a.mr_buyer_b_id', 'asc')
            ->orderBy('a.order_year', 'desc')
            ->orderBy('a.order_month', 'desc')
            ->get());
        // dd($input, $erpOrders);
        /*$scIds = collect($erpOrders)->pluck('sales_contract_id')->unique()->values();
        $sales_contact_info = DB::table('cm_sales_contract as sc')
                ->select('sc.id as sc_id', 'sc.lc_contract_no', 'cm.file_no')
                ->leftJoin('cm_file as cm', 'sc.file_no_id', 'cm.id')
                ->whereIn('sc.id', $scIds)
                ->get()
                ->keyBy('sc_id');*/


        /*$washCost = DB::table('mr_order_operation_n_cost')
            ->select('mr_order_entry_order_id','unit_price')
            ->whereIn('mr_order_entry_order_id', array_values($orderId))
            ->where('mr_operation_opr_id', 9)
            ->where('opr_type', 2)
            ->get()->keyBy('mr_order_entry_order_id');*/


        $orderData = collect($erpOrders)->map(function ($q) use ($input,$units,$brands,$buyers,$seasons, $productType, $gmtType) {
            $q->unit_id = $q->unit;
            $q->unit = isset($units[$q->unit]) ? $units[$q->unit]['hr_unit_short_name'] : $q->unit;
            $q->unit_name = isset($units[$q->unit]) ? $units[$q->unit]['hr_unit_name'] : $q->unit;
            $unitLower = strtolower($q->unit);
            $q->stl_smv = json_decode($q->stl_smv)->$unitLower??$q->s_smv;
            $q->production_smv = json_decode($q->production_smv)->$unitLower??$q->p_smv;
            $q->sewing_smv = $q->production_smv;
            $q->buyer = isset($buyers[$q->buyer]) ? $buyers[$q->buyer]->b_shortname : $q->buyer;
            $q->buyer_name = isset($buyers[$q->buyer]) ? $buyers[$q->buyer]->b_name : $q->buyer;
            $q->brand = isset($brands[$q->brand]) ? $brands[$q->brand]->br_name : $q->brand;
            $q->season = isset($seasons[$q->season]) ? $seasons[$q->season]->se_name : $q->season;
            $q->product_type = $productType[$q->prd_type_id]->prd_type_name??'';
            $q->garment_type = $gmtType[$q->gmt_id]->gmt_name??'';
            $q->total_fob = $q->unit_fob;
            $q->total_order_fob = $q->order_qty * $q->total_fob;
            $q->cm = $q->unit_pre_cm;
            $q->total_order_cm = $q->order_qty * $q->cm;
            $q->month_year = $q->month.'-'.$q->year;
            // $q->wash_cm = $washCost[$q->order_id]->unit_price ?? 'N/A';
            // $q->wash = $washCost[$q->order_id]->unit_price ?? 0;
            // $q->total_order_wash = $q->order_qty * $q->wash;
            // $q->wash_type = '';
            // $q->wash_type_data = '';
            $q->ex_factory_date = ($q->ex_factory_date != null && $q->ex_factory_date != '')?date('Y-m-d', strtotime($q->ex_factory_date)):'';
            // $erp_file_no = isset($sales_contact_info[$q->order_id]->file_no) ? $sales_contact_info[$q->order_id]->file_no : '';
            // $q->sales_contract_no = isset($sales_contact_info[$q->order_id]->lc_contract_no) ? $sales_contact_info[$q->order_id]->lc_contract_no : '';
            // $q->file_no = !empty($erp_file_no)  ? $erp_file_no : '';
            if(isset($q->stl_id))
            {
                /*if (isset($wash_types[$q->stl_id])) {
                    if (isset($input['export']) && $input['export'] == 'excel') {
                        $q->wash_type_data = collect($wash_types[$q->stl_id])->groupBy('category_name')->map(function ($c, $key) {
                            return rtrim(implode(', ', collect($c)->pluck('wash_name')->values()->all()), ',');
                        })->all();
                        $q->wash_type = rtrim(implode(', ', collect($q->wash_type_data)->keys()->all()), ',');
                    } else {
                        $q->wash_type_data = collect($wash_types[$q->stl_id])->groupBy('category_name')->map(function ($c, $key) {
                            $wash = new stdClass;
                            $wash->name = trim(str_replace('Wash','',$key));
                            $wash->types = collect($c)->pluck('wash_name')->values()->all();
                            return $wash;
                        })->values()->all();
                        $q->wash_type = rtrim(implode(', ', collect($q->wash_type_data)->pluck('name')->all()), ',');
                    }
                }*/
            }
            if(file_exists( public_path().$q->stl_img_link)){
                $q->stl_img_link = $q->stl_img_link;
            }
            else{
                $q->stl_img_link = '/assets/files/style/placeholder.png';
            }

            $button = '<a class="order-new dropdown-item btn btn-md iq-header popover-text" data-type="Order View" id="order-view-' . $q->order_id . '" data-orderid="' . $q->order_id . '" ><i class="las la-fighter-jet icon-action"></i> Order Quick View</a>';
            $editClass = 'disabled-color';
            $editDisble = 'disabled';
            if ($q->unit_change_status != 1) {
                $editClass = '';
                $editDisble = '';
            }

            $button .= '<a href="'.url("merch/order-costing/$q->order_id").'" target="_blank" class="dropdown-item btn btn-md iq-header popover-text"><i class="las la-dollar-sign icon-action"></i> Order Costing</a>';

            $poClass = 'disabled-color';
            $poDisble = 'disabled';
            if ($q->bom_status == 1 && $q->costing_status == 1) {
                $poClass = '';
                $poDisble = '';
            }
            $button .= '<a href="'.url("merch/po-order?order_id=$q->order_id").'" target="_blank" class="dropdown-item btn btn-md iq-header popover-text '.$poClass.'"'.$poDisble.'><i class="ace-icon fa fa-cart-plus icon-color-edit bigger-120"></i>  Place To PO</a>';

            $button .= '<a href="'.url("merch/order/orderSingleview/$q->order_id").'" target="_blank" class="dropdown-item btn btn-md iq-header popover-text"><i class="las la-file-invoice icon-action"></i> Order BOM View</a>';

            $button .= '<a href="'.url("merch/orders/$q->order_id?view_type=view").'" target="_blank" class="dropdown-item btn btn-md iq-header popover-text"><i class="las la-eye icon-action"></i> Order View</a>';
            $button .= '<a href="'.url("merch/orders/costingView/$q->order_id/view").'" target="_blank" class="dropdown-item btn btn-md iq-header popover-text"><i class="las la-eye icon-action"></i> Order Costing View</a>';

            $poliClass = '';
            $poliDisble = '';

            $button .= '<a data-type="PO List" data-orderid="'.$q->order_id.'" class="dropdown-item btn btn-md iq-header popover-text order-new '.$poliClass.'"'.$poliDisble.'><i class="ace-icon fa fa-list icon-color-edit bigger-120"></i>  PO List</a>';

            $button .= '<a data-type="Booking Report" data-orderid="'.$q->order_id.'" class="dropdown-item btn btn-md iq-header popover-text order-new"><i class="ace-icon las la-file-invoice icon-color-edit bigger-120"></i>  Booking Report</a>';

            $q->button = $button;
            return $q;
        })->keyBy('order_id');

        if (isset($input['global_search'])) {
            $orderData = collect($orderData)->filter(function ($item) use ($input) {
                return strtolower($item->unit) == strtolower($input['global_search']) ||
                strtolower($item->order_no) == strtolower($input['global_search']) ||
                strtolower($item->file_no) == strtolower($input['global_search']) ||
                strtolower($item->month) == strtolower($input['global_search']) ||
                strtolower($item->year) == strtolower($input['global_search']) ||
                strtolower($item->buyer) == strtolower($input['global_search']) ||
                strtolower($item->brand) == strtolower($input['global_search']) ||
                strtolower($item->style) == strtolower($input['global_search']) ||
                strtolower($item->season) == strtolower($input['global_search']) ||
                $item->order_qty == $input['global_search'] ||
                strtolower($item->pcd_date) == strtolower($input['global_search']) ||
                strtolower($item->ex_factory_date) == strtolower($input['global_search']) ||
                $item->smv == $input['global_search'] ||
                $item->cm == $input['global_search'] ||
                $item->wash_cm == $input['global_search'] ||
                $item->total_fob == $input['global_search'] ||
                $item->sah == $input['global_search'];
            });
        }
        if (isset($input['file_no'])) {
            $file_no = $input['file_no'];
            $orderData = collect($orderData)->where('file_no',$file_no);
        }

        $orderId = collect($orderData)->pluck('order_id')->unique()->filter()->toArray();
        $prodData = DB::table('daily_productions as d')
            ->leftJoin('pt_sewing_daily_line_targets as pt', 'd.pt_daily_line_target_id', 'pt.id')
            ->select(
                'd.pt_daily_line_target_id',
                'd.order_id',
                DB::raw('SUM(d.prod_qty) as sewing_qty'),
                'd.po_id',
                'd.clr_id',
                'd.mr_operation_type_id',
                'd.prod_date as production_date',
                'd.stl_id',
                'd.e_po_no as po_no',
                'd.clr_qty as po_qty',
                'pt.hr_line_id',
                'pt.hr_floor_id',
                DB::raw("CONCAT_WS('-', pt_daily_line_target_id, po_id) as po_key"),
                'pt.total_man_hrs as man_hours', DB::raw("mo+helper+iron_man as man_power"),
            )
            ->whereIn('d.order_id', $orderId)
            ->where('d.mr_operation_type_id', Line::OPR_SEWING)
            ->where('d.prod_qty', '>', '0')
            ->where('d.status', 'Out')
            ->groupBy(DB::raw("CONCAT_WS('-', pt_daily_line_target_id, po_id)"))
            ->orderBy('order_id', 'asc')
            ->get();
        //
        // dd($prodData);
        $lines = line_by_id();
        $floors = floor_by_id();
        $prodData = collect($prodData)
            ->map(function($q)use($orderData, $lines, $floors){
                $order = $orderData[$q->order_id]??'';
                if($order != ''){
                    $p = (object) array_merge((array) $q, (array) $order);
                    $p->line = $lines[$p->hr_line_id]['hr_line_name']??'';
                    $p->floor = $floors[$p->hr_floor_id]['hr_floor_name']??'';
                    $p->working_hour = 0;
                    $p->day_eff = 0;
                    $p->production_cost = 0;
                    $p->unit_cost = 0; // post unit cost
                    $p->total_fob = round($p->sewing_qty*$p->unit_fob, 2);
                    $p->total_pre_cm = round($p->sewing_qty*$p->unit_pre_cm, 2);
                    $p->unit_post_cm = $p->unit_pre_cm;
                    $p->total_post_cm = round($p->sewing_qty*$p->unit_post_cm, 2);
                    // $p->cpm = $p->unit_post_cm > 0 && $p->production_smv > 0?round($p->unit_post_cm/$p->production_smv,2):0;
                    $p->cpm_ww = 0.04;
                    if($p->unit_id == 3){
                        $p->cpm_ww = 0.055;
                    }elseif($p->unit_id == 1){
                        $p->cpm_ww = 0.05;
                    }
                    if($p->man_hours > 0 && $p->man_power > 0){
                        $p->working_hour = round($p->man_hours/$p->man_power, 2);
                        $p->production_cost = round(($p->man_hours*60)*$p->cpm_ww, 2);
                        if($p->production_cost > 0){
                            $p->unit_cost = round($p->production_cost/$p->sewing_qty,2);
                        }
                        if($p->production_smv > 0){
                            $sah = ($p->sewing_qty*$p->production_smv)/60;
                            if($p->man_hours > 0){
                                $p->day_eff = round((($sah/$p->man_hours)*100), 2);
                            }
                        }

                    }
                    $p->produced_hour = round($sah)??0;
                    $p->profit_loss = round($p->total_post_cm-$p->production_cost, 2);
                    $p->unit_p_l = round($p->profit_loss > 0?$p->profit_loss/$p->sewing_qty:0, 2);
                    return $p;
                }

            })->values();
        return $prodData;
    }

    protected function orderPODetailsReportData($input)
    {
        // dd($input);
        // $oracleDB = oracle_db();
        $wash_types = $this->style_wash_types();
        $unit = [];
        $brand = [];
        if (isset($input['brand']) && count($input['brand']) > 0) {
            $brand = $input['brand'];
        }
        if (isset($input['unit']) && count($input['unit']) > 0) {
            $unit = $input['unit'];
            if (in_array('CEIL', $input['unit'])) {
                array_push($unit, 'CEG');
            }
        }
        $from_date = '';
        $to_date = '';
        $year = '';
        $month = '';
        $order_year = '';
        $order_month = '';
        if ($input['date_type'] == 'month') {
            if ($input['year_month'] != '') {
                $year_month = $input['year_month'];
                $year = substr(date('Y', strtotime($year_month)), 2, 2);
                $month = date("M", strtotime($year_month));

                $order_year = (int) date('Y', strtotime($year_month));
                $order_month = (int) date("m", strtotime($year_month));
            }
        } elseif ($input['date_type'] == 'year') {
            if ($input['year'] != '') {
                $year = substr($input['year'], 2, 2);
                $order_year = $input['year'];
            }
        }
        // dd($input);
        if(isset($input['unit_category']) && $input['unit_category'] == 'production'){
            $unitName = 'a.prod_unit';
        }else{
            $unitName = 'a.unit_id';
        }
        if($input['ex_factory_category'] != 'po') {
            $nullPoOrders = collect(DB::table('mr_order_entry as a')
                ->select(
                    'a.order_id as erp_id',
                    'a.unit_id as contract_unit',
                    'a.prod_unit as production_unit',
                    'e.hr_unit_short_name as unit',
                    'a.order_code as order_no',
                    'a.order_qty',
                    'a.mill',
                    'a.order_delivery_date as ex_factory_date',
                    'b.se_name as season',
                    'c.stl_no as style',
                    'f.br_name as brand',
                    'c.stl_smv as smv',
                    'bc.cm',
                    // DB::raw('0 as cm '),
                    'a.pcd as pcd_date',
                    'a.created_at',
                    'a.created_by',
                    DB::raw("
                        CASE 
                            WHEN COALESCE(NULLIF(a.high_priority, ''), 'N') = 'N'
                            THEN 'Regular'
                            ELSE a.high_priority
                        END AS priority_label
                    "),
                    DB::raw('substring(a.order_year,3,2) as year'),
                    \DB::raw('(CASE
                    WHEN a.order_month = "1" THEN "Jan"
                    WHEN a.order_month = "2" THEN "Feb"
                    WHEN a.order_month = "3" THEN "Mar"
                    WHEN a.order_month = "4" THEN "Apr"
                    WHEN a.order_month = "5" THEN "May"
                    WHEN a.order_month = "6" THEN "Jun"
                    WHEN a.order_month = "7" THEN "Jul"
                    WHEN a.order_month = "8" THEN "Aug"
                    WHEN a.order_month = "9" THEN "Sep"
                    WHEN a.order_month = "10" THEN "Oct"
                    WHEN a.order_month = "11" THEN "Nov"
                    WHEN a.order_month = "12" THEN "Dec"
                    ELSE 0
                    END) AS month'),
                    DB::raw('(CASE
                    WHEN a.order_type = "1" THEN "Bulk"
                    WHEN a.order_type = "2" THEN "Sample"
                    WHEN a.order_type = "3" THEN "Combine"
                    WHEN a.order_type = "4" THEN "Chemical"
                    WHEN a.order_type = "5" THEN "SMS"
                    WHEN a.order_type = "6" THEN "Sample Courier"
                    WHEN a.order_type = "7" THEN "2nd Quality"
                    WHEN a.order_type = "8" THEN "Liability"
                    WHEN a.order_type = "9" THEN "Excess Quantity"
                    WHEN a.order_type = "10" THEN "Replenishment"
                    WHEN a.order_type = "99" THEN "Dummy"
                    ELSE 0
                    END) AS order_type'),
                    'd.b_name as buyer',
                    'a.order_id',
                    'c.stl_id', 'd.b_id',
                    DB::raw('round((a.order_qty*c.stl_smv)/60) as sah')
                )
                ->leftJoin('mr_purchase_order as p', 'a.order_id', '=', 'p.mr_order_entry_order_id')
                ->leftJoin('mr_season as b', 'a.mr_season_se_id', '=', 'b.se_id')
                ->leftJoin('mr_style as c', 'a.mr_style_stl_id', '=', 'c.stl_id')
                ->leftJoin('mr_buyer as d', 'a.mr_buyer_b_id', '=', 'd.b_id')
                ->leftJoin('hr_unit as e', $unitName, '=', 'e.hr_unit_id')
                ->leftJoin('mr_brand as f', 'a.mr_brand_br_id', '=', 'f.br_id')
                ->leftJoin('mr_order_bom_other_costing as bc', 'a.order_id', '=', 'bc.mr_order_entry_order_id')
                ->whereNull('p.mr_order_entry_order_id')
                ->where('a.order_qty', '>', 0)
                ->when(count($unit) > 0, function ($q) use ($unit) {
                    $q->whereIn('e.hr_unit_short_name', $unit);
                })
                ->when(isset($input['priority_label']) && count($input['priority_label']) > 0, function ($q) use ($input) {
                    $q->whereIn('a.high_priority', $input['priority_label']);
                    if(in_array($input['priority_label'], ['N'])) {
                        $q->orWhereNull('a.high_priority');
                    }
                })
                ->when(isset($input['buyer']) && count($input['buyer']) > 0, function ($q) use ($input) {
                    $q->whereIn('d.b_id', $input['buyer']);
                })
                ->when(isset($input['brand']) && count($input['brand']) > 0, function ($q) use ($input) {
                    $q->whereIn('f.br_name', $input['brand']);
                })
                ->when(isset($input['style']) && count($input['style']) > 0, function ($q) use ($input) {
                    $q->whereIn('c.stl_no', $input['style']);
                })
                ->when(isset($input['order']) && $input['order'] != '', function ($q) use ($input) {
                    $q->where('a.order_code', $input['order']);
                })
                ->when(isset($input['ex_factory_from']) && $input['ex_factory_from'] != '', function ($q) use ($input) {
                    // $q->where('a.order_delivery_date', $input['ex_factory_date']);
                    $q->whereBetween('a.order_delivery_date', [$input['ex_factory_from'], $input['ex_factory_to']]);
                })
                ->when($order_year, function ($q) use ($order_year) {
                    $q->where('a.order_year', $order_year);
                })
                ->when($order_month, function ($q) use ($order_month) {
                    $q->where('a.order_month', $order_month);
                })
                ->whereIn('a.order_type', [1,2,3,5,6,7,9])
                // ->unique('a.order_id')
                ->orderBy('a.order_year', 'desc')
                ->orderBy('a.order_month', 'desc')
                ->get())->all();
            
        } else{
            $nullPoOrders = [];
        }
        $notNullPoOrders = collect(DB::table('mr_order_entry as a')
                ->select(
                    'a.order_id as erp_id',
                    'a.unit_id as contract_unit',
                    'a.prod_unit as production_unit',
                    'e.hr_unit_short_name as unit',
                    'a.order_code as order_no',
                    'a.order_qty',
                    'a.mill',
                    'a.order_delivery_date as ex_factory_date',
                    'b.se_name as season',
                    'c.stl_no as style',
                    'f.br_name as brand',
                    'c.stl_smv as smv',
                    'bc.cm',
                    // DB::raw('0 as cm '),
                    'a.pcd as pcd_date',
                    'a.created_at',
                    'a.created_by',
                    DB::raw("
                        CASE 
                            WHEN COALESCE(NULLIF(a.high_priority, ''), 'N') = 'N'
                            THEN 'Regular'
                            ELSE a.high_priority
                        END AS priority_label
                    "),
                    DB::raw('substring(a.order_year,3,2) as year'),
                    \DB::raw('(CASE
                    WHEN a.order_month = "1" THEN "Jan"
                    WHEN a.order_month = "2" THEN "Feb"
                    WHEN a.order_month = "3" THEN "Mar"
                    WHEN a.order_month = "4" THEN "Apr"
                    WHEN a.order_month = "5" THEN "May"
                    WHEN a.order_month = "6" THEN "Jun"
                    WHEN a.order_month = "7" THEN "Jul"
                    WHEN a.order_month = "8" THEN "Aug"
                    WHEN a.order_month = "9" THEN "Sep"
                    WHEN a.order_month = "10" THEN "Oct"
                    WHEN a.order_month = "11" THEN "Nov"
                    WHEN a.order_month = "12" THEN "Dec"
                    ELSE 0
                    END) AS month'),
                    DB::raw('(CASE
                    WHEN a.order_type = "1" THEN "Bulk"
                    WHEN a.order_type = "2" THEN "Sample"
                    WHEN a.order_type = "3" THEN "Combine"
                    WHEN a.order_type = "4" THEN "Chemical"
                    WHEN a.order_type = "5" THEN "SMS"
                    WHEN a.order_type = "6" THEN "Sample Courier"
                    WHEN a.order_type = "7" THEN "2nd Quality"
                    WHEN a.order_type = "8" THEN "Liability"
                    WHEN a.order_type = "9" THEN "Excess Quantity"
                    WHEN a.order_type = "10" THEN "Replenishment"
                    WHEN a.order_type = "99" THEN "Dummy"
                    ELSE 0
                    END) AS order_type'),
                    'd.b_name as buyer',
                    'a.order_id',
                    'c.stl_id', 'd.b_id',
                    DB::raw('round((a.order_qty*c.stl_smv)/60) as sah')
                )
                ->leftJoin('mr_purchase_order as p', 'a.order_id', '=', 'p.mr_order_entry_order_id')
                ->leftJoin('mr_season as b', 'a.mr_season_se_id', '=', 'b.se_id')
                ->leftJoin('mr_style as c', 'a.mr_style_stl_id', '=', 'c.stl_id')
                ->leftJoin('mr_buyer as d', 'a.mr_buyer_b_id', '=', 'd.b_id')
                ->leftJoin('hr_unit as e', $unitName, '=', 'e.hr_unit_id')
                ->leftJoin('mr_brand as f', 'a.mr_brand_br_id', '=', 'f.br_id')
                ->leftJoin('mr_order_bom_other_costing as bc', 'a.order_id', '=', 'bc.mr_order_entry_order_id')
                // ->whereNotNull('p.mr_order_entry_order_id')
                ->where('a.order_qty', '>', 0)
                ->when(count($unit) > 0, function ($q) use ($unit) {
                    $q->whereIn('e.hr_unit_short_name', $unit);
                })
                ->when(isset($input['priority_label']) && count($input['priority_label']) > 0, function ($q) use ($input) {
                    $q->whereIn('a.high_priority', $input['priority_label']);
                    if(in_array($input['priority_label'], ['N'])) {
                        $q->orWhereNull('a.high_priority');
                    }
                })
                ->when(isset($input['buyer']) && count($input['buyer']) > 0, function ($q) use ($input) {
                    $q->whereIn('d.b_id', $input['buyer']);
                })
                ->when(isset($input['brand']) && count($input['brand']) > 0, function ($q) use ($input) {
                    $q->whereIn('f.br_name', $input['brand']);
                })
                ->when(isset($input['style']) && count($input['style']) > 0, function ($q) use ($input) {
                    $q->whereIn('c.stl_no', $input['style']);
                })
                ->when(isset($input['order']) && $input['order'] != '', function ($q) use ($input) {
                    $q->where('a.order_code', $input['order']);
                })
                ->when(isset($input['ex_factory_from']) && $input['ex_factory_from'] != '', function ($q) use ($input) {
                    if($input['ex_factory_category'] == 'order') {
                        $q->where('a.order_delivery_date', $input['ex_factory_date']);
                    } else {
                        $q->whereBetween('p.po_ex_fty', [$input['ex_factory_from'], $input['ex_factory_to']]);
                    }
                })
                ->when($order_year, function ($q) use ($order_year) {
                    $q->where('a.order_year', $order_year);
                })
                ->when($order_month, function ($q) use ($order_month) {
                    $q->where('a.order_month', $order_month);
                })
                ->whereIn('a.order_type', [1,2,3,5,6,7,9])
                // ->unique('a.order_id')
                ->groupBy('a.order_id')
                ->orderBy('a.order_year', 'desc')
                ->orderBy('a.order_month', 'desc')
                ->get())->all();
        
        $monthlyOrder = collect($nullPoOrders ?? [])
        ->merge($notNullPoOrders ?? [])
        ->unique('erp_id')
        ->values();
        // $monthlyOrder = array_merge($nullPoOrders, $notNullPoOrders);
        // dd(collect($nullPoOrders)->sum('order_qty'), collect($notNullPoOrders)->unique('erp_id')->sum('order_qty'),collect($monthlyOrder)->sum('order_qty'), $nullPoOrders, $monthlyOrder);
        // $MonthlyOracleOrders = $this->getMonthlyOracleOrders($unit, $input, $year, $month);
        $MonthlyOracleOrders = [];

        $orderId = collect($monthlyOrder)->pluck('order_id');
        $userIds = collect($monthlyOrder)->pluck('created_by')->unique();
        if(!empty($userIds)) {
            $getUser = DB::table('users')->whereIn('id', $userIds)
                ->pluck('name', 'id');
        } else {
            $getUser = [];
        }
        $oracleOrders = collect($MonthlyOracleOrders)->whereNull('erp_id')->all(); // collect oracle orders onle

        $oracleOrdersFile = collect($MonthlyOracleOrders)->whereNotNull('erp_id')->pluck('file_no', 'erp_id')->all();

        $sales_contact_amend = DB::table('cm_sales_contract_amend as a')
        ->select('a.amend_no', 'a.cm_sales_contract_id', 'a.id')
        ->orderBy('a.amend_no', 'desc')
        ->get();
        $sales_contact_amend = collect($sales_contact_amend)
        ->groupBy('cm_sales_contract_id', true)
        ->map(function($q){
            return $q->pluck('id')->first();
        });

        $file_info = DB::table('cm_file')->get()->pluck('file_no','id');

        $sales_contact_info = DB::table('cm_sales_contract_order as a')
        ->leftJoin('cm_sales_contract as c','a.cm_sales_contract_id','c.id')
        ->select('a.mr_order_entry_order_id', 'c.lc_contract_no', 'c.file_no_id')
        ->whereIn('a.cm_sales_contract_amend_id', $sales_contact_amend)
        ->get();
        $sales_contact_info = collect($sales_contact_info)
        ->groupBy('mr_order_entry_order_id', true)
        ->map(function($q) use($file_info){
            $p = $q->first();
            $p->file_no =isset($file_info[$p->file_no_id])? $file_info[$p->file_no_id] : '';
            return $p;
        });

        /*$monthlyOrder = collect($monthlyOrder)->map(function ($q, $k) use ($oracleOrdersFile, $sales_contact_info) {
            $erp_file_no = isset($sales_contact_info[$q->order_id]->file_no) ? $sales_contact_info[$q->order_id]->file_no : '';
            $q->sales_contract_no = isset($sales_contact_info[$q->order_id]->lc_contract_no) ? $sales_contact_info[$q->order_id]->lc_contract_no : '';
            $q->file_no = !empty($erp_file_no)  ? $erp_file_no : $oracleOrdersFile[$q->order_id] ??'';
            return $q;
        });*/
        $monthlyOrder = array_merge($monthlyOrder->toArray(), $oracleOrders);

        $mbmorderId = collect($MonthlyOracleOrders)->pluck('order_no');

        $orderStlId = collect($monthlyOrder)->pluck('stl_id', 'order_id')->toArray();

        $styleFob = DB::table('mr_stl_bom_other_costing')
            ->select('mr_style_stl_id', 'cm as styleCM', 'agent_fob as styleFob')
            ->whereIn('mr_style_stl_id', array_values($orderStlId))
            ->get()->keyBy('mr_style_stl_id');

        $orderFob = DB::table('mr_order_bom_other_costing')
            ->select('mr_order_entry_order_id', 'cm as orderCM', 'agent_fob as orderFob')
            ->whereIn('mr_order_entry_order_id', array_keys($orderStlId))
            ->get()->keyBy('mr_order_entry_order_id');

        $washCost = DB::table('mr_style_operation_n_cost')
            ->select('mr_style_stl_id', 'opr_type', 'mr_operation_opr_id', 'unit_price as wash_price', DB::raw("IFNULL(unit_price,'N/A') as unit_price"))
            ->whereIn('mr_style_stl_id', array_values($orderStlId))
            ->where('mr_operation_opr_id', 9)
            ->get()->keyBy('mr_style_stl_id');

        /*$poQuery = DB::table('mr_purchase_order as a')
            ->select([
                'a.po_id as id', 'a.mr_order_entry_order_id', 'b.order_code as mbm_order', 'a.po_no', 'a.po_qty', 'a.po_ex_fty', 'c.clr_name', 'cnt.cnt_name as country', 'a.item_description', 'a.selling_fob',
                DB::raw('a.po_qty * a.selling_fob as po_value'),
                DB::raw("SUM(CASE WHEN em.ex_factory_date IS NOT NULL && em.ex_factory_date >= ".$input['ex_factory_from']." && em.ex_factory_date <= ".$input['ex_factory_to']." THEN epo.inv_qty ELSE 0 END) as this_export_qty")
                DB::raw("SUM(CASE WHEN em.ex_factory_date IS NULL THEN 0 ELSE epo.inv_qty END) as export_qty"),
                DB::raw("SUM(CASE WHEN em.hub_ex_factory_date IS NOT NULL THEN (epo.inv_qty-IFNULL(epo.transfer_qty,0)) ELSE 0 END) as hub_export_qty"),
                DB::raw("MAX(CASE WHEN em.ex_factory_date IS NULL THEN 0 ELSE epo.unit_price END) as export_price"),
                DB::raw("SUM(CASE WHEN em.ex_factory_date IS NULL THEN 0 ELSE epo.unit_price * epo.inv_qty END) as export_value"),
            ])
            ->leftJoin('mbmcomm.export_child_po_info as epo', 'a.po_id', '=', 'epo.mr_purchase_order_id')
            ->leftJoin('mbmcomm.export_master as em', 'epo.export_master_id', '=', 'em.id')
            ->leftJoin('mr_order_entry as b', 'a.mr_order_entry_order_id', '=', 'b.order_id')
            ->leftJoin('mr_material_color as c', 'c.clr_id', '=', 'a.clr_id')
            ->leftJoin('mr_country as cnt', 'a.po_delivery_country', '=', 'cnt.cnt_id');
        if(isset($input['ex_factory_from']) && $input['ex_factory_from'] != ''){
            $poQuery->whereBetween('a.po_ex_fty', [$input['ex_factory_from'], $input['ex_factory_to']]);
        }else {
            $poQuery->whereIn('a.mr_order_entry_order_id', $orderId);
        }
         
        $poList = $poQuery->groupBy('a.po_id')
            ->get()
            ->groupBy('mbm_order');*/
        // Safely quote the dates to prevent SQL injection
        $from = DB::getPdo()->quote($input['ex_factory_from'] ?? '0000-00-00');
        $to   = DB::getPdo()->quote($input['ex_factory_to'] ?? '9999-12-31');

        $poQuery = DB::table('mr_purchase_order as a')
            ->select([ 'a.po_id as id', 'a.mr_order_entry_order_id', 'b.order_code as mbm_order', 'a.po_no', 'a.po_qty', 'a.po_ex_fty', 'c.clr_name', 'cnt.cnt_name as country', 'a.item_description',
                'a.sent_commercial',
                // 'a.selling_fob',
                DB::raw("CASE WHEN a.sent_commercial = 1 THEN a.selling_fob ELSE a.country_fob END as selling_fob"),
                // DB::raw('a.po_qty * a.selling_fob as po_value'),
                DB::raw("CASE WHEN a.sent_commercial = 1 THEN (a.po_qty * a.selling_fob) ELSE (a.po_qty * a.country_fob) END as po_value"),
                DB::raw("SUM(CASE 
                            WHEN em.ex_factory_date IS NOT NULL 
                                 AND em.ex_factory_date >= $from 
                                 AND em.ex_factory_date <= $to
                            THEN epo.inv_qty 
                            ELSE 0 
                         END) as this_export_qty"),
                DB::raw("SUM(CASE 
                            WHEN em.ex_factory_date IS NOT NULL 
                                 AND em.ex_factory_date >= $from 
                                 AND em.ex_factory_date <= $to
                            THEN epo.value 
                            ELSE 0 
                         END) as this_export_value"),
                DB::raw("SUM(CASE 
                            WHEN em.ex_factory_date IS NULL 
                            THEN 0 
                            ELSE epo.inv_qty 
                         END) as export_qty"),
                DB::raw("SUM(CASE 
                            WHEN em.hub_ex_factory_date IS NOT NULL 
                            THEN (epo.inv_qty - IFNULL(epo.transfer_qty, 0)) 
                            ELSE 0 
                         END) as hub_export_qty"),
                DB::raw("SUM(CASE 
                            WHEN em.hub_ex_factory_date IS NOT NULL 
                            THEN ((epo.inv_qty - IFNULL(epo.transfer_qty, 0)) * epo.unit_price) 
                            ELSE 0 
                         END) as hub_export_value"),
                DB::raw("MAX(CASE 
                            WHEN em.ex_factory_date IS NULL 
                            THEN 0 
                            ELSE epo.unit_price 
                         END) as export_price"),
                DB::raw("SUM(CASE 
                            WHEN em.ex_factory_date IS NULL 
                            THEN 0 
                            ELSE epo.unit_price * epo.inv_qty 
                         END) as export_value"),
            ])
            ->leftJoin('mbmcomm.export_child_po_info as epo', 'a.po_id', '=', 'epo.mr_purchase_order_id')
            ->leftJoin('mbmcomm.export_master as em', 'epo.export_master_id', '=', 'em.id')
            ->leftJoin('mr_order_entry as b', 'a.mr_order_entry_order_id', '=', 'b.order_id')
            ->leftJoin('mr_material_color as c', 'c.clr_id', '=', 'a.clr_id')
            ->leftJoin('mr_country as cnt', 'a.po_delivery_country', '=', 'cnt.cnt_id');

        if (!empty($input['ex_factory_from']) && !empty($input['ex_factory_to'])) {
            $poQuery->whereBetween('a.po_ex_fty', [$input['ex_factory_from'], $input['ex_factory_to']]);
        } else {
            $poQuery->whereIn('a.mr_order_entry_order_id', $orderId);
        }

        $poList = $poQuery->groupBy('a.po_id')
            ->get()
            ->groupBy('mbm_order');

        // $mbmPoList = $this->getOraPoList($mbmorderId);

        // $poList = array_merge($mbmPoList->toArray(), $erppoList->toArray());

        if (isset($input['po_no']) && $input['po_no'] != '') {
            $poList = collect($poList)->map(function ($q) use ($input) {
                if (collect($q)->contains('po_no', $input['po_no'])) {
                    return $q;
                }
                return null;
            })->filter();
        }

        $units = unit_by_id();
        $unitsSortingOrder = ['MBM' => 1,'CEIL'=>2,'AQL'=>3,'GSL'=>4];
        $monthlyOrder = collect($monthlyOrder)->map(function ($q, $k) use ($styleFob, $orderFob, $washCost, $poList, $input, $oracleOrdersFile,$sales_contact_info, $wash_types,$unitsSortingOrder, $units, $getUser) {
            $q = (object) $q;
            $q->created_by = $getUser[$q->created_by]??null;
            $erp_file_no = isset($sales_contact_info[$q->order_id]->file_no) ? $sales_contact_info[$q->order_id]->file_no : '';
            $q->contract_unit = isset($units[$q->contract_unit]) ? $units[$q->contract_unit]['hr_unit_short_name'] : $q->contract_unit;
            $q->production_unit = isset($units[$q->production_unit]) ? $units[$q->production_unit]['hr_unit_short_name'] : $q->production_unit;
            $q->sales_contract_no = isset($sales_contact_info[$q->order_id]->lc_contract_no) ? $sales_contact_info[$q->order_id]->lc_contract_no : '';
            $q->file_no = !empty($erp_file_no)  ? $erp_file_no : $oracleOrdersFile[$q->order_id] ??'';
            // $q->file_no = $oracleOrdersFile[$q->order_id] ??'';
            // $q->cm = $q->cm != null ? $q->cm : $styleFob[$q->stl_id]->styleCM ?? 0;
            // $q->total_fob = $styleFob[$q->stl_id]->styleFob ?? 0;
            $q->orderCM = $orderFob[$q->order_id]->orderCM ?? 0;
            $q->orderFob = $orderFob[$q->order_id]->orderFob ?? 0;
            $q->total_fob = $orderFob[$q->order_id]->orderFob ?? 0;
            $q->wash_cm = $washCost[$q->stl_id]->unit_price ?? 0;
            $q->wsh_cm = $washCost[$q->stl_id]->wash_price ?? 0;
            
            $q->wash_type = '';
            $q->wash_type_data = '';
            $q->unit_sort = $unitsSortingOrder[$q->unit] ?? 5;
            if(isset($q->stl_id))
            {
                if (isset($wash_types[$q->stl_id])) {
                    if (isset($input['export']) && $input['export'] == 'excel') {
                        $q->wash_type_data = collect($wash_types[$q->stl_id])->groupBy('category_name')->map(function ($c, $key) {
                            return rtrim(implode(', ', collect($c)->pluck('wash_name')->values()->all()), ',');
                        })->all();
                        $q->wash_type = rtrim(implode(', ', collect($q->wash_type_data)->keys()->all()), ',');
                    } else {
                        $q->wash_type_data = collect($wash_types[$q->stl_id])->groupBy('category_name')->map(function ($c, $key) {
                            $wash = new stdClass;
                            $wash->name = trim(str_replace('Wash','',$key));
                            $wash->types = collect($c)->pluck('wash_name')->values()->all();
                            return $wash;
                        })->values()->all();
                        $q->wash_type = rtrim(implode(', ', collect($q->wash_type_data)->pluck('name')->all()), ',');
                    }
                }
            }
            $q->poList = $poList[$q->order_no] ?? [];
            $button = '<a class="order-new dropdown-item btn btn-md iq-header popover-text" data-type="Order View" id="order-view-' . $q->order_id . '" data-orderid="' . $q->order_id . '" ><i class="las la-fighter-jet icon-action"></i> Order Quick View</a>';

            $button .= '<a href="'.url("merch/order-costing/$q->order_id").'" target="_blank" class="dropdown-item btn btn-md iq-header popover-text"><i class="las la-dollar-sign icon-action"></i> Order Costing</a>';

            $button .= '<a href="'.url("merch/po-order?order_id=$q->order_id").'" target="_blank" class="dropdown-item btn btn-md iq-header popover-text"><i class="ace-icon fa fa-cart-plus icon-color-edit bigger-120"></i>  Place To PO</a>';

            $button .= '<a href="'.url("merch/order/orderSingleview/$q->order_id").'" target="_blank" class="dropdown-item btn btn-md iq-header popover-text"><i class="las la-file-invoice icon-action"></i> Order BOM View</a>';

            $button .= '<a href="'.url("merch/orders/$q->order_id?view_type=view").'" target="_blank" class="dropdown-item btn btn-md iq-header popover-text"><i class="las la-eye icon-action"></i> Order View</a>';
            $button .= '<a href="'.url("merch/orders/costingView/$q->order_id/view").'" target="_blank" class="dropdown-item btn btn-md iq-header popover-text"><i class="las la-eye icon-action"></i> Order Costing View</a>';

            $button .= '<a data-type="PO List" data-orderid="'.$q->order_id.'" class="dropdown-item btn btn-md iq-header popover-text order-new"><i class="ace-icon fa fa-list icon-color-edit bigger-120"></i>  PO List</a>';

            $button .= '<a data-type="Booking Report" data-orderid="'.$q->order_id.'" class="dropdown-item btn btn-md popover-text order-new"><i class="ace-icon las la-file-invoice icon-color-edit bigger-120"></i>  Booking Report</a>';
            $q->button = $button;
            if (count($q->poList) > 0) {
                $q->total_po = collect($q->poList)->sum('po_qty');
                $q->total_po_value = collect($q->poList)->sum('po_value');
                $q->total_export_po = collect($q->poList)->sum('export_qty');
                $q->total_this_export_po = collect($q->poList)->sum('this_export_qty');
                $q->total_this_export_po_value = collect($q->poList)->sum('this_export_value');
                $q->total_hub_export_po = collect($q->poList)->sum('hub_export_qty');
                $q->total_hub_export_po_value = collect($q->poList)->sum('hub_export_value');
                $q->total_export_po_value = collect($q->poList)->sum('export_value');
                $q->count_po = collect($q->poList)->count();
                $q->po_ids = collect($q->poList)->pluck('id')->values()->all();
            } else {
                $q->total_po = 0;
                $q->total_po_value = 0;
                $q->total_export_po = 0;
                $q->total_this_export_po = 0;
                $q->total_hub_export_po = 0;
                $q->total_this_export_po_value = 0;
                $q->total_hub_export_po_value = 0;
                $q->total_export_po_value = 0;
                $q->count_po = 0;
                $q->po_ids = [];
            }
            if($q->total_po > 0 && $q->total_po != $q->order_qty) {
                $q->order_qty = $q->total_po;
            }
            if($q->count_po > 0) {
                $q->total_order_fob = $q->total_po_value;
            }else{
                $q->total_order_fob = $q->order_qty * $q->total_fob;
            }
            /*if($q->total_po > 0 && $q->total_po ==  $q->order_qty) {
                $q->total_order_fob = $q->total_po_value;
            }elseif($q->total_po > 0 && $q->total_po != $q->order_qty) {
                $q->order_qty = $q->total_po;
                $q->total_order_fob = $q->total_po_value;
            }else{
                $q->total_order_fob = $q->order_qty * $q->total_fob;
            }*/
            // $q->total_order_fob = $q->order_qty * $q->total_fob;
            $q->total_order_cm = $q->order_qty * $q->cm;
            $q->total_order_wash = $q->order_qty * $q->wsh_cm;

            if (isset($input['po_no']) && $input['po_no'] != '') {
                if (collect($q->poList)->contains('po_no', $input['po_no'])) {
                    return $q;
                } else {
                    return null;
                }
            } else {
                return $q;
            }

        })->filter();
        // dd($monthlyOrder);
        // dd($monthlyOrder->sum('total_po_value'), $monthlyOrder->sum('total_order_fob'), $monthlyOrder->where('count_po', '=', 0)->sum('total_order_fob'), $monthlyOrder->where('count_po', '=', 0)->count(), $monthlyOrder->where('count_po', '=', 0)->pluck('order_no'));
        // po size
        $getPoSize = [];
        $getSize = [];
        if(!empty($input['headline_type']) && $input['headline_type'] == 2) {
            // get po size data
            $poIds = collect($monthlyOrder)->pluck('po_ids')->flatten()->unique()->values();
            if(count($poIds) > 0) {
                $getPoSize = DB::table('mr_po_size_qty as psq')
                    ->join('mr_product_size as s', 'psq.mr_product_size_id', '=', 's.id')
                    ->select(
                        'psq.po_id',
                        's.mr_product_pallete_name as size_name',
                        DB::raw('SUM(psq.qty) as qty_sum')
                    )
                    ->whereIn('psq.po_id', $poIds)
                    ->groupBy('psq.po_id', 's.mr_product_pallete_name')
                    ->get();

                $getSize = $getPoSize->pluck('size_name')->unique()->sort()->values();

                $getPoSize = $getPoSize->groupBy('po_id')->map(function ($items) {
                    return $items->pluck('qty_sum', 'size_name');
                });
            }
        }
        // dd($getSize, $getPoSize);
        $data = [
            /*'buyer_wise_data' => $monthlyOrder->sortBy('buyer')->groupBy('buyer')
                ->map(function($b){
                    return $b->sortBy('ex_factory_date');
                }),*/
            'buyer_wise_data' => $monthlyOrder
                ->sortBy('buyer')
                ->groupBy('buyer')
                ->map(function ($buyerGroup) {
                    return $buyerGroup->sortBy('ex_factory_date')->values();
                }),
            'unit_wise_data' => $monthlyOrder->sortBy('unit_sort')->groupBy('unit')->map(function($u,$ukey){
                $unit = (Object)[];
                $unit->name = $ukey;
                $unit->buyers = collect($u)->sortBy('buyer')->groupBy('buyer')->map(function($b,$bkey){
                    $buyer                = (Object)[];
                    $buyer->name          = $bkey;
                    $buyer->total_style   = $b->pluck('style')->unique()->count();
                    $buyer->total_order   = $b->pluck('order_no')->unique()->count();
                    $buyer->total_po      = $b->sum('count_po');
                    $buyer->order_qty     = $b->sum('order_qty');
                    $buyer->po_qty        = $b->sum('total_po');
                    $buyer->total_po_value = $b->sum('total_po_value');
                    $buyer->export_po_qty = $b->sum('total_export_po');
                    $buyer->this_export_po_qty = $b->sum('total_this_export_po');
                    $buyer->this_export_po_value = $b->sum('total_this_export_po_value');
                    $buyer->hub_export_po_qty = $b->sum('total_hub_export_po');
                    $buyer->hub_export_po_value = $b->sum('total_hub_export_po_value');
                    $buyer->total_export_po_value = $b->sum('total_export_po_value');
                    $buyer->cm            = $b->avg('cm');
                    $buyer->total_cm      = $b->sum('total_order_cm');
                    $buyer->wash_cm       = $b->avg('wsh_cm');
                    $buyer->total_wash_cm = $b->sum('total_order_wash');
                    $buyer->fob           = $b->avg('total_fob');
                    $buyer->total_fob     = $b->sum('total_order_fob');
                    return $buyer;
                })->values();
                $unit->total_style    = $u->pluck('style')->unique()->count();
                $unit->total_order    = $u->pluck('order_no')->unique()->count();
                $unit->total_po       = $u->sum('count_po');
                $unit->order_qty      = $u->sum('order_qty');
                $unit->po_qty         = $u->sum('total_po');
                $unit->total_po_value = $u->sum('total_po_value');
                $unit->export_po_qty = $u->sum('total_export_po');
                $unit->this_export_po_qty = $u->sum('total_this_export_po');
                $unit->this_export_po_value = $u->sum('total_this_export_po');
                $unit->hub_export_po_qty = $u->sum('total_this_export_po_value');
                $unit->hub_export_po_value = $u->sum('total_hub_export_po_value');
                $unit->total_export_po_value = $u->sum('total_export_po_value');
                $unit->cm             = $u->avg('cm');
                $unit->total_cm       = $u->sum('total_order_cm');
                $unit->wash_cm        = $u->avg('wsh_cm');
                $unit->total_wash_cm  = $u->sum('total_order_wash');
                $unit->fob            = $u->avg('total_fob');
                $unit->total_fob      = $u->sum('total_order_fob');
                return $unit;
            })->values(),
            'sizes' => $getSize,
            'po_sizes' => $getPoSize,
        ];
        return $data;

        // return $monthlyOrder;
    }

    protected function piDetailsReportData($input)
    {
        // dd($input['date_type']);

        $color = material_color_by_id();
        $supplier = supplier_by_id();
        $item = item_by_id();
        $buyer = buyer_by_id();
        $uoms = uom_by_id();
        $unit = $input['unit'];
        $brand = $input['brand'];
        $from_date = '';
        $to_date = '';
        $year = '';
        $month = '';
        $order_year = '';
        $order_month = '';
        $dateRange = '';
        // dd($input);
        if($input['date_type'] == 'range'){
            if($input['from_date'] != '' && $input['to_date'] != ''){
                $from_date = $input['from_date'];
                $to_date = $input['to_date'];
            }else{
                $from_date =  $to_date = date('Y-m-d');
            }

            $dateRange = [$from_date, $to_date];
        }elseif($input['date_type'] == 'month'){
            if($input['year_month'] != ''){
                $year_month = $input['year_month'];
            }else{
                $year_month = date('Y-m');
            }

            $year = substr(date('Y', strtotime($year_month)), 2, 2);
            $month = date("m", strtotime($year_month));
            $from_date = date('Y-m-d', strtotime($year.'-'.$month.'-'.'01'));
            $date = new DateTime($from_date);
            $date->modify('last day of this month');
            $to_date = $date->format('Y-m-d');
            $dateRange = [$from_date, $to_date];
        }elseif($input['date_type'] == 'year'){
            if($input['year'] != ''){
                $year = $input['year'];
            }else{
                $year = date('Y');
            }
            $from_date = date('Y-m-d', strtotime($year.'-'.'01'.'-'.'01'));
            $to_date = date('Y-m-d', strtotime($year.'-'.'12'.'-'.'31'));
            $dateRange = [$from_date, $to_date];
        }

        // dd($input);

        $refPiIds = DB::table('cm_pi_details as d')
            ->join('cm_pi_master as m', 'd.pi_id', '=', 'm.id')
            ->join('mr_order_bom_costing_booking as bom', 'd.mr_order_bom_costing_booking_id', '=', 'bom.id')
            ->join('mr_order_entry as o', 'd.order_id', '=', 'o.order_id')
            ->join('mr_style as stl', 'o.mr_style_stl_id', '=', 'stl.stl_id')
            ->join('mr_buyer as byr', 'o.mr_buyer_b_id', '=', 'byr.b_id')
            ->join('hr_unit as e', 'o.unit_id', '=', 'e.hr_unit_id')
            ->whereNotNull('m.ref_pi_id')
            ->whereNotNull('d.mr_cat_item_id')
            ->where('m.pi_no', '!=', '')
            ->where('d.pi_qty', '>', 0)
            ->where(function ($query) use ($dateRange) {
                $query->whereBetween('o.order_delivery_date', $dateRange)
                    ->orWhereNull('o.order_delivery_date');
            })
            ->when(isset($input['order']) && $input['order'] != '', function ($q) use ($input) {
                $q->where('o.order_code', $input['order']);
            })
            ->when(isset($input['style']) && count($input['style']) > 0, function ($q) use ($input) {
                $q->whereIn('stl.stl_no', $input['style']);
            })
            ->when(count($unit) > 0, function ($q) use ($unit) {
                $q->whereIn('e.hr_unit_short_name', $unit);
            })
            ->when(isset($input['buyer']) && count($input['buyer']) > 0, function ($q) use ($input) {
                $q->whereIn('o.mr_buyer_b_id', $input['buyer']);
            })
            ->distinct()
            ->pluck('m.ref_pi_id');



        $results = DB::table('cm_pi_details as d')
            ->whereNotIn('d.pi_id', $refPiIds)
            ->join('cm_pi_master as m', 'd.pi_id', '=', 'm.id')
            ->join('mr_order_bom_costing_booking as bom', 'd.mr_order_bom_costing_booking_id', '=', 'bom.id')
            ->join('mr_order_entry as o', 'd.order_id', '=', 'o.order_id')
            ->join('mr_style as stl', 'o.mr_style_stl_id', '=', 'stl.stl_id')
            // ->join('mr_buyer as byr', 'o.mr_buyer_b_id', '=', 'byr.b_id')
            ->join('mr_cat_item as mmi', 'd.mr_cat_item_id', '=', 'mmi.id')
            // ->join('mr_supplier as ms', 'm.mr_supplier_sup_id', '=', 'ms.sup_id')
            ->leftJoin("mr_material_sub_cat as subc","subc.msubcat_id","mmi.mr_material_sub_cat_id")
            ->join('hr_unit as e', 'o.unit_id', '=', 'e.hr_unit_id')
            ->whereNotNull('d.mr_cat_item_id')
            ->where('m.pi_no', '!=', '')
            ->where('d.pi_qty', '>', 0)
            ->where('d.order_id', '!=', 0)
            ->where(function ($query) use ($dateRange) {
                $query->whereBetween('o.order_delivery_date', $dateRange)
                    ->orWhereNull('o.order_delivery_date');
            })
            ->when(isset($input['order']) && $input['order'] != '', function ($q) use ($input) {
                $q->where('o.order_code', $input['order']);
            })
            ->when(isset($input['style']) && count($input['style']) > 0, function ($q) use ($input) {
                $q->whereIn('stl.stl_no', $input['style']);
            })
            ->when(count($unit) > 0, function ($q) use ($unit) {
                $q->whereIn('e.hr_unit_short_name', $unit);
            })
            ->when(isset($input['buyer']) && count($input['buyer']) > 0, function ($q) use ($input) {
                $q->whereIn('o.mr_buyer_b_id', $input['buyer']);
            })

            ->select(
                'd.pi_id',
                'o.unit_id',
                'm.pi_no',
                'm.pi_date',
                'd.order_id',
                'subc.msubcat_name as sub_category',
                // 'ms.sup_name as supplier',
                DB::raw("ROUND(bom.consumption + (CASE WHEN bom.extra_percent > 0 THEN (bom.consumption * bom.extra_percent) / 100 ELSE 0 END), 2) AS unit_consumption"),
                'mmi.item_name',
                'd.pi_qty',
                'd.pi_value',
                'd.uom',
                'o.order_code',
                'm.contract_id',
                'o.mr_buyer_b_id',
                'm.mr_supplier_sup_id',
                'd.mr_cat_item_id',
                'd.garments_qty',
                'stl.stl_no',
            )
            ->orderBy('m.pi_no', 'ASC')
            ->get();
            // dd($results[0]->contract_id);
            $contractId = collect($results)->pluck('contract_id');

            $sales_contact_info = DB::table('cm_sales_contract as c')
            ->select('c.id','c.lc_contract_no', 'c.file_no_id')
            ->whereIn('c.id', $contractId)
            ->get()->keyBy('id');
            $file_no_id =  collect($sales_contact_info)->pluck('file_no_id');
            $file_info = DB::table('cm_file')->select('file_no','id')->whereIn('id',$file_no_id)->get()->keyBy('id');


            $getPI = collect($results)->map(function($q)use($buyer, $supplier, $item, $uoms, $sales_contact_info,$file_info){
                    $q->pi_no = Str::limit($q->pi_no, 20);
                    $q->buyer = $buyer[$q->mr_buyer_b_id]->b_name??'n/a';
                    $q->supplier = $supplier[$q->mr_supplier_sup_id]->sup_name??'n/a';
                    $q->uom = isset($uoms[$q->uom]) ? $uoms[$q->uom]->measurement_short_name : 'n/a';
                    $q->sales_contract = isset($sales_contact_info[$q->contract_id]->lc_contract_no) ? $sales_contact_info[$q->contract_id]->lc_contract_no : '';

                    if(isset($sales_contact_info[$q->contract_id])){
                    $q->file_no = isset($file_info[$sales_contact_info[$q->contract_id]->file_no_id]) ? $file_info[$sales_contact_info[$q->contract_id]->file_no_id]->file_no : '';
                    }else{
                        $q->file_no = 'N/A';
                    }
                    $q->item_category = $item[$q->mr_cat_item_id]->mcat_id == 1?'Fabric':'Trims';
                    return $q;
                });
            return $getPI;











        // $getPI = DB::table('cm_pi_details as d')
        //     ->select('d.pi_id', 'm.pi_no', 'm.ref_pi_id', 'm.pi_date', 'm.mr_supplier_sup_id', 'd.order_id', 'd.mr_cat_item_id', 'd.clr_id', 'd.size', 'd.pi_qty', 'd.pi_value', 'bom.uom', 'o.order_code', 'd.garments_qty', 'stl.stl_no', 'o.mr_buyer_b_id')
        //     ->leftJoin('cm_pi_master as m', 'd.pi_id', 'm.id')
        //     ->leftJoin('mr_order_bom_costing_booking as bom', 'd.mr_order_bom_costing_booking_id', 'bom.id')
        //     ->leftJoin('mr_order_entry as o', 'd.order_id', 'o.order_id')
        //     ->leftJoin('mr_style as stl', 'o.mr_style_stl_id', 'stl.stl_id')
        //     ->leftJoin('mr_buyer as byr', 'o.mr_buyer_b_id', '=', 'byr.b_id')
        //     ->leftJoin('hr_unit as e', 'o.unit_id', '=', 'e.hr_unit_id')
        //     ->where('m.pi_no', '!=', '')
            // ->when(count($unit) > 0, function ($q) use ($unit) {
            //     $q->whereIn('e.hr_unit_short_name', $unit);
            // })
            // ->when(isset($input['buyer']) && count($input['buyer']) > 0, function ($q) use ($input) {
            //     $q->whereIn('o.mr_buyer_b_id', $input['buyer']);
            // })
            // ->when(isset($input['style']) && count($input['style']) > 0, function ($q) use ($input) {
            //     $q->whereIn('stl.stl_no', $input['style']);
            // })
            // ->when(isset($input['order']) && $input['order'] != '', function ($q) use ($input) {
            //     $q->where('o.order_code', $input['order']);
            // })
            // ->when(isset($input['ex_factory_from']) && $input['ex_factory_from'] != '', function ($q) use ($input) {
            //     // $q->where('o.order_delivery_date', $input['ex_factory_date']);
            //     $q->whereBetween('o.order_delivery_date', [$input['ex_factory_from'], $input['ex_factory_to']]);
            // })
            // ->when($order_year, function ($q) use ($order_year) {
            //     $q->where('o.order_year', $order_year);
            // })
            // ->when($order_month, function ($q) use ($order_month) {
            //     $q->where('o.order_month', $order_month);
            // })
        //     ->where('d.pi_qty', '>', 0)
        //     ->whereNotNull('d.mr_cat_item_id')
        //     ->orderBy('m.pi_no', 'asc')
        //     ->get();

        // $refPI = collect($getPI)->pluck('ref_pi_id')->filter()->toArray();

        // if(count($refPI) > 0){
        //     $getPI = collect($getPI)->whereNotIn('pi_id', $refPI)->all();
        // }

        // $sales_contact_amend = DB::table('cm_sales_contract_amend as a')
        //     ->select('a.amend_no', 'a.cm_sales_contract_id', 'a.id')
        //     ->orderBy('a.amend_no', 'desc')
        //     ->get();
        // $sales_contact_amend = collect($sales_contact_amend)
        //     ->groupBy('cm_sales_contract_id', true)
        //     ->map(function ($q) {
        //         return $q->pluck('id')->first();
        //     });

        // $file_info = DB::table('cm_file')->get()->pluck('file_no', 'id');

        // $sales_contact_info = DB::table('cm_sales_contract_order as a')
        //     ->leftJoin('cm_sales_contract as c', 'a.cm_sales_contract_id', 'c.id')
        //     ->select('a.mr_order_entry_order_id', 'c.lc_contract_no', 'c.file_no_id')
        //     ->whereIn('a.cm_sales_contract_amend_id', $sales_contact_amend)
        //     ->get();
        // $sales_contract = collect($sales_contact_info)
        //     ->groupBy('mr_order_entry_order_id', true)
        //     ->map(function ($q) use ($file_info) {
        //         $p = $q->first();
        //         $p->file_no = isset($file_info[$p->file_no_id]) ? $file_info[$p->file_no_id] : '';
        //         return $p;
        //     });
        // $getPI = collect($getPI)->map(function($q)use($buyer, $supplier, $sales_contract, $item){
        //     $q->pi_no = Str::limit($q->pi_no, 20);
        //     $q->buyer = $buyer[$q->mr_buyer_b_id]->b_name??'n/a';
        //     $q->supplier = $supplier[$q->mr_supplier_sup_id]->sup_name??'n/a';
        //     $q->sales_contract = isset($sales_contract[$q->order_id]->lc_contract_no) ? $sales_contract[$q->order_id]->lc_contract_no : '';
        //     $q->file_no = isset($sales_contract[$q->order_id]->file_no) ? $sales_contract[$q->order_id]->file_no : '';
        //     $q->item_category = $item[$q->mr_cat_item_id]->mcat_id == 1?'Fabric':'Trims';
        //     $q->item_name = $item[$q->mr_cat_item_id]->item_name;
        //     return $q;
        // });


    }

    protected function piCadReveiwReportData($input)
    {
        $color = material_color_by_id();
        $supplier = supplier_by_id();
        $item = item_by_id();
        $buyer = buyer_by_id();
        $unit = $input['unit'];
        $brand = $input['brand'];
        $from_date = '';
        $to_date = '';
        $year = '';
        $month = '';
        $order_year = '';
        $order_month = '';
        if ($input['date_type'] == 'month') {
            if ($input['year_month'] != '') {
                $year_month = $input['year_month'];
                $year = substr(date('Y', strtotime($year_month)), 2, 2);
                $month = date("M", strtotime($year_month));
                $order_year = (int) date('Y', strtotime($year_month));
                $order_month = (int) date("m", strtotime($year_month));
            }
        } elseif ($input['date_type'] == 'year') {
            if ($input['year'] != '') {
                $year = substr($input['year'], 2, 2);
                $order_year = $input['year'];
            }
        }
        // dd($input);
        $getPI = DB::table('cm_pi_details as d')
            ->select('d.pi_id', 'm.pi_no', 'm.pi_date', 'm.mr_supplier_sup_id', 'd.order_id', 'd.mr_cat_item_id', 'd.clr_id', 'd.size', 'd.pi_qty', 'd.pi_value', 'bom.uom', 'o.order_code', 'd.garments_qty', 'stl.stl_no', 'o.mr_buyer_b_id', 'd.comment as cad_review', 'd.consumption as pi_consumption', 'm.booking_master_id', 'bm.mr_booking_id as booking_no')
            ->leftJoin('cm_pi_master as m', 'd.pi_id', 'm.id')
            ->leftJoin('mr_booking_masters as bm', 'm.booking_master_id', 'bm.id')
            ->leftJoin('mr_order_bom_costing_booking as bom', 'd.mr_order_bom_costing_booking_id', 'bom.id')
            ->leftJoin('mr_order_entry as o', 'd.order_id', 'o.order_id')
            ->leftJoin('mr_style as stl', 'o.mr_style_stl_id', 'stl.stl_id')
            ->leftJoin('mr_buyer as byr', 'o.mr_buyer_b_id', '=', 'byr.b_id')
            ->leftJoin('hr_unit as e', 'o.unit_id', '=', 'e.hr_unit_id')
            ->where('m.pi_no', '!=', '')
            ->where('m.review_status', 1)
            ->when(count($unit) > 0, function ($q) use ($unit) {
                $q->whereIn('e.hr_unit_short_name', $unit);
            })
            ->when(isset($input['buyer']) && count($input['buyer']) > 0, function ($q) use ($input) {
                $q->whereIn('o.mr_buyer_b_id', $input['buyer']);
            })
            ->when(isset($input['style']) && count($input['style']) > 0, function ($q) use ($input) {
                $q->whereIn('stl.stl_no', $input['style']);
            })
            ->when(isset($input['order']) && $input['order'] != '', function ($q) use ($input) {
                $q->where('o.order_code', $input['order']);
            })
            ->when(isset($input['ex_factory_from']) && $input['ex_factory_from'] != '', function ($q) use ($input) {
                // $q->where('o.order_delivery_date', $input['ex_factory_date']);
                $q->whereBetween('o.order_delivery_date', [$input['ex_factory_from'], $input['ex_factory_to']]);
            })
            ->when($order_year, function ($q) use ($order_year) {
                $q->where('o.order_year', $order_year);
            })
            ->when($order_month, function ($q) use ($order_month) {
                $q->where('o.order_month', $order_month);
            })
            ->where('d.pi_qty', '>', 0)
            ->whereNotNull('d.mr_cat_item_id')
            ->orderBy('m.pi_no', 'asc')
            // ->groupBy('d.pi_id')
            ->get();

        $sales_contact_amend = DB::table('cm_sales_contract_amend as a')
            ->select('a.amend_no', 'a.cm_sales_contract_id', 'a.id')
            ->orderBy('a.amend_no', 'desc')
            ->get();
        $sales_contact_amend = collect($sales_contact_amend)
            ->groupBy('cm_sales_contract_id', true)
            ->map(function ($q) {
                return $q->pluck('id')->first();
            });

        $file_info = DB::table('cm_file')->get()->pluck('file_no', 'id');

        $sales_contact_info = DB::table('cm_sales_contract_order as a')
            ->leftJoin('cm_sales_contract as c', 'a.cm_sales_contract_id', 'c.id')
            ->select('a.mr_order_entry_order_id', 'c.lc_contract_no', 'c.file_no_id')
            ->whereIn('a.cm_sales_contract_amend_id', $sales_contact_amend)
            ->get();
        $sales_contract = collect($sales_contact_info)
            ->groupBy('mr_order_entry_order_id', true)
            ->map(function ($q) use ($file_info) {
                $p = $q->first();
                $p->file_no = isset($file_info[$p->file_no_id]) ? $file_info[$p->file_no_id] : '';
                return $p;
            });
        $getPI = collect($getPI)->map(function($q)use($buyer, $supplier, $sales_contract, $item){
            $q->pi_no = Str::limit($q->pi_no, 20);
            $q->buyer = $buyer[$q->mr_buyer_b_id]->b_shortname??'n/a';
            $q->supplier_full = $supplier[$q->mr_supplier_sup_id]->sup_name??'n/a';
            $q->supplier = Str::limit($q->supplier_full, 15);
            $q->sales_contract = isset($sales_contract[$q->order_id]->lc_contract_no) ? $sales_contract[$q->order_id]->lc_contract_no : '';
            $q->file_no = isset($sales_contract[$q->order_id]->file_no) ? $sales_contract[$q->order_id]->file_no : '';
            $q->item_category = $item[$q->mr_cat_item_id]->mcat_id == 1?'Fabric':'Trims';
            $q->item_name = $item[$q->mr_cat_item_id]->item_name;
            return $q;
        });

        return $getPI;
    }

    public function shipmentScheduleReport($input)
    {
        $wash_types = $this->style_wash_types();
        $unit = [];
        $brand = [];
        if (isset($input['brand']) && count($input['brand']) > 0) {
            $brand = $input['brand'];
        }
        if (isset($input['unit']) && count($input['unit']) > 0) {
            $unit = $input['unit'];
            if (in_array('CEIL', $input['unit'])) {
                array_push($unit, 'CEG');
            }
        }
        $from_date = '';
        $to_date = '';
        if (isset($input['from_date']) && $input['from_date'] != '' && isset($input['to_date']) && $input['to_date'] != '') {
            $from_date = date('Y-m-d', strtotime($input['from_date']));
            $to_date = date('Y-m-d', strtotime($input['to_date']));
        }
        // dd($input);
        // if (empty($brand) && count($brand) == 0) {

        //     $oracleOrderList = collect(oracle_db()->table('order_po_info as po')
        //             ->join('mbm_order as o', 'po.mbm_order', '=', 'o.mbm_order')
        //             ->join('style_information as s', 'o.auto_code', '=', 's.auto_code')
        //             ->join('byr_info as b', 'o.byr', '=', 'b.byr')
        //             ->select(DB::raw("CASE
        //                 WHEN  o.company = 'CEG'
        //                 THEN  'CEIL'
        //                 ELSE o.company
        //             END AS unit"),
        //                 'po.mbm_order as order_no', 'o.erp_id',
        //                 'po.mbm_order',
        //                 'o.byr as buyer',
        //                 'b.erp_id as b_id',
        //                 'o.br1 as buyer_style',
        //                 'po.po_nbr as po_no',
        //                 'po.country',
        //                 'po.qty as po_qty',
        //                 DB::raw('null as color_name'),
        //                 DB::raw('null as brand'),
        //                 'po.qty as color_qty',
        //                 DB::raw("to_char(po.po_gdd,'yyyy-mm-dd') as final_inspection_date"),
        //                 DB::raw("to_char(po.po_gdd + NUMTODSINTERVAL('1','DAY'),'yyyy-mm-dd') as tod"),
        //                 DB::raw("to_char(po.po_gdd,'yyyy-mm-dd') as po_ex_fty"),
        //                 DB::raw('null as wash_type'),
        //                 DB::raw('null as wash_type_data'),
        //                 's.cm',
        //                 'po.po_fob as fob',
        //                 's.smv',
        //                 's.wsh',
        //                 's.wsh as wash',
        //                 'o.yr as year',
        //                 'o.mon as month')
        //             ->whereNotNull('po.po_nbr')
        //             ->whereNotNull('po.qty')
        //             ->whereNull('o.erp_id')
        //             ->when(count($unit) > 0, function ($q) use ($unit) {
        //                 $q->whereIn('o.company', $unit);
        //             })
        //             ->when(isset($input['buyer']) && count($input['buyer']) > 0, function ($q) use ($input) {
        //                 $q->whereIn('b.erp_id', $input['buyer']);
        //             })
        //         // ->when(isset($input['brand']) && count($input['brand']) > 0,function($q) use ($input){
        //         //     $q->whereIn('b.erp_id', $input['brand'])
        //         // })
        //             ->when(isset($input['style']) && count($input['style']) > 0, function ($q) use ($input) {
        //                 $q->whereIn('o.br1', $input['style']);
        //             })
        //             ->when(isset($input['order']) && $input['order'] != '', function ($q) use ($input) {
        //                 $q->where('po.mbm_order', $input['order']);
        //             })
        //             ->when(isset($input['po_no']) && $input['po_no'] != '', function ($q) use ($input) {
        //                 $q->where('po.po_nbr', $input['po_no']);
        //             })
        //             ->when($from_date && $to_date, function ($q) use ($from_date, $to_date) {

        //                 $q->whereRaw("to_char(po.po_gdd,'yyyy-mm-dd') BETWEEN ? AND ?", [$from_date, $to_date]);
        //                 // $q->whereBetween('po.po_gdd', [$from_date, $to_date]);
        //             })
        //             ->orderByDesc('po.po_gdd')
        //             ->get());
        // } else {
            $oracleOrderList = collect([]);
        // }
        // dd($oracleOrderList);
        // $oracleOrders = collect($oracleOrderList)->whereNotNull('erp_id')->pluck('order_no')->all();
        if(isset($input['unit_category']) && $input['unit_category'] == 'production'){
            $unitName = 'b.prod_unit';
        }else{
            $unitName = 'b.unit_id';
        }
        $erpOrderList = collect(DB::table('mr_purchase_order as a')
                ->select(
                    'a.inco_term as inco_term',
                    'a.ship_mode as ship_mode',
                    'a.vendor_code as vendor_code',
                    'a.season_code as season_code',
                    'a.country_address',
                    'a.seller',
                    'a.comments',
                    'b.order_year as year',
                    'a.carton_size',
                    'a.carton_qty',
                    'b.order_id',
                    'a.request_status',
                    'b.unit_id as contract_unit',
                    'b.prod_unit as production_unit',
                    'e.hr_unit_short_name as unit',
                    'b.order_code as order_no',
                    'd.b_name as buyer',
                    'b.mr_buyer_b_id as b_id',
                    'c.stl_no as buyer_style',
                    'a.po_no',
                    'cnt.cnt_name as country',
                    'a.po_qty',
                    'mc.clr_name as color_name',
                    'f.br_name as brand',
                    'a.po_qty as color_qty',
                    // 'a.po_ex_fty as final_inspection_date',
                    DB::raw('CASE WHEN b.mr_buyer_b_id = "44" THEN DATE_SUB(a.po_ex_fty, INTERVAL 1 DAY) ELSE a.po_ex_fty END as final_inspection_date'),
                    'a.priority_flag',
                    'a.re_cycle_flag',
                    DB::raw('DATE_ADD(a.po_ex_fty, INTERVAL 1 DAY) as tod'),
                    DB::raw('DATE_SUB(a.po_ex_fty, INTERVAL 7 DAY) as ex_fty_date'),
                    DB::raw('(CASE
                    WHEN a.selling_fob < "0" THEN a.country_fob
                    ELSE a.selling_fob
                    END) as unit_price_po'),
                    DB::raw('(CASE
                    WHEN d.b_id = "68" THEN a.others
                    ELSE ""
                    END) as dc_code_plant'),
                    DB::raw('(CASE
                    WHEN a.rfid_requirement = "1" THEN "Yes"
                    WHEN a.rfid_requirement = "0" THEN "No"
                    ELSE a.rfid_requirement
                    END) as rfid_requirement'),
                    DB::raw('(CASE
                    WHEN a.hanger_status = "1" THEN "Yes"
                    ELSE "No"
                    END) as hanger_status'),
                    // 'b.order_delivery_date as final_inspection_date',
                    // DB::raw('DATE_ADD(b.order_delivery_date, INTERVAL 1 DAY) as tod'),
                    'a.po_ex_fty',
                    'a.carton_qty',
                    'a.carton_size',
                    'a.mr_order_entry_order_id as order_id',
                    'b.order_delivery_date as order_delivery_date',
                    'b.lsa_status',
                    'a.po_id',
                    'g.cm',
                    'g.agent_fob as fob',
                    'c.stl_smv as smv',
                    'a.created_by as created_by',
                    'wsh.unit_price as wsh', 'c.stl_id',
                    DB::raw("IFNULL(wsh.unit_price,'N/A') as wash"),
                    // DB::raw('null as wsh'),
                    \DB::raw('(CASE
                    WHEN b.order_month = "1" THEN "Jan"
                    WHEN b.order_month = "2" THEN "Feb"
                    WHEN b.order_month = "3" THEN "Mar"
                    WHEN b.order_month = "4" THEN "Apr"
                    WHEN b.order_month = "5" THEN "May"
                    WHEN b.order_month = "6" THEN "Jun"
                    WHEN b.order_month = "7" THEN "Jul"
                    WHEN b.order_month = "8" THEN "Aug"
                    WHEN b.order_month = "9" THEN "Sep"
                    WHEN b.order_month = "10" THEN "Oct"
                    WHEN b.order_month = "11" THEN "Nov"
                    WHEN b.order_month = "12" THEN "Dec"
                    ELSE 0
                    END) AS month'),
                    'a.item_description as po_description'
                    // DB::raw('substring(b.order_year,3,2) as year')
                )
                ->join('mr_order_entry as b', 'a.mr_order_entry_order_id', '=', 'b.order_id')
                ->leftJoin('mr_country as cnt', 'a.po_delivery_country', '=', 'cnt.cnt_id')
                ->leftJoin('mr_material_color as mc', 'a.clr_id', '=', 'mc.clr_id')
                ->leftJoin('mr_style as c', 'b.mr_style_stl_id', '=', 'c.stl_id')
                // ->leftJoin('mr_stl_bom_other_costing as g', 'c.stl_id', '=', 'g.mr_style_stl_id')
                ->leftJoin('mr_order_bom_other_costing as g', 'b.order_id', '=', 'g.mr_order_entry_order_id')
                ->leftJoin('mr_buyer as d', 'b.mr_buyer_b_id', '=', 'd.b_id')
                ->leftJoin('mr_brand as f', 'b.mr_brand_br_id', '=', 'f.br_id')
                // ->leftJoin('hr_unit as e', 'b.unit_id', '=', 'e.hr_unit_id')
                ->leftJoin('hr_unit as e', $unitName, '=', 'e.hr_unit_id')
                ->leftJoin('users as u', 'a.sent_by', '=', 'u.id')
                ->leftJoin('mr_order_operation_n_cost as wsh', function ($join) {
                    $join->on('b.order_id', '=', 'wsh.mr_order_entry_order_id')
                        ->where('wsh.mr_operation_opr_id', 9)
                        ->where('wsh.opr_type', 2);
                })
            // ->whereNotIn('b.order_code',$oracleOrders)
                ->whereNotNull('a.po_no')
                ->whereNotNull('a.po_qty')
                ->when(count($unit) > 0, function ($q) use ($unit) {
                    $q->whereIn('e.hr_unit_short_name', $unit);
                })
                ->when(isset($input['buyer']) && count($input['buyer']) > 0, function ($q) use ($input) {
                    $q->whereIn('b.mr_buyer_b_id', $input['buyer']);
                })
                ->when(isset($input['brand']) && count($input['brand']) > 0, function ($q) use ($input) {
                    $q->whereIn('f.br_name', $input['brand']);
                })
                ->when(isset($input['style']) && count($input['style']) > 0, function ($q) use ($input) {
                    $q->whereIn('c.stl_no', $input['style']);
                })
                ->when(isset($input['order']) && $input['order'] != '', function ($q) use ($input) {
                    $q->where('b.order_code', $input['order']);
                })
                ->when(isset($input['po_no']) && $input['po_no'] != '', function ($q) use ($input) {
                    $q->where('a.po_no', $input['po_no']);
                })
                ->when($from_date && $to_date, function ($q) use ($from_date, $to_date, $input) {
                    if(isset($input['range_type']) && $input['range_type'] == 'order'){
                        $q->whereBetween('b.order_delivery_date', [$from_date, $to_date]);
                    }else{
                        $q->whereBetween('a.po_ex_fty', [$from_date, $to_date]);
                    }
                })
                //  ->when($from_date && $to_date, function ($q) use ($from_date, $to_date) {
                //     $q->whereBetween('b.order_delivery_date', [$from_date, $to_date]);
                // })
                ->orderByDesc('a.po_ex_fty')
                ->get());


                $sales_contact_amend = DB::table('cm_sales_contract_amend as a')
                   ->select('a.amend_no', 'a.cm_sales_contract_id', 'a.id')
                   ->orderBy('a.amend_no', 'desc')
                   ->get();
                $sales_contact_amend = collect($sales_contact_amend)
                   ->groupBy('cm_sales_contract_id', true)
                   ->map(function($q){
                       return $q->pluck('id')->first();
                   });

                $file_info = DB::table('cm_file')->get()->pluck('file_no','id');

                 $sales_contact_info = DB::table('cm_sales_contract_order as a')
                   ->leftJoin('cm_sales_contract as c','a.cm_sales_contract_id','c.id')
                   ->select('a.mr_order_entry_order_id', 'c.lc_contract_no', 'c.file_no_id')
                   ->whereIn('a.cm_sales_contract_amend_id', $sales_contact_amend)
                   ->get();
                $sales_contact_info = collect($sales_contact_info)
                   ->groupBy('mr_order_entry_order_id', true)
                   ->map(function($q) use($file_info){
                       $p = $q->first();
                       $p->file_no =isset($file_info[$p->file_no_id])? $file_info[$p->file_no_id] : '';
                       return $p;
                   });

                $users = DB::table('users')->pluck('name', 'id');

                $getBom = DB::table('mr_order_bom_costing_booking as mro')
                    ->select('mro.order_id', 'ar.art_name','mrs.sup_name','mrc.cnt_name')
                    ->leftJoin('mr_article as ar', 'mro.mr_article_id', '=', 'ar.id')
                    ->leftJoin('mr_cat_item as i', 'mro.mr_cat_item_id', '=', 'i.id')
                    ->leftJoin('mr_supplier as mrs', 'mrs.sup_id', '=', 'ar.mr_supplier_sup_id')
                    ->leftJoin('mr_country as mrc', 'mrs.cnt_id', '=', 'mrc.cnt_id')
                    // ->where('mr_material_category_mcat_id',1)
                    ->where('i.ref_item','fabric')
                    ->orderBy('mro.order_id', 'asc')
                    ->distinct('mro.order_id')
                    ->get();
                $getBom = collect($getBom)->groupBy('order_id', true)->map(function($q){
                    return $q->first();
                });
                $units = unit_by_id();
                $erpOrderList = collect($erpOrderList)->map(function ($q, $key)use($sales_contact_info, $getBom, $users, $units) {

                    $order_bom_costing_booking = $getBom[$q->order_id]??[];
                    $q->article = $order_bom_costing_booking->art_name??'';
                    $q->sup_name = $order_bom_costing_booking->sup_name??'';
                    $q->cnt_name = $order_bom_costing_booking->cnt_name??'';
                    $q->comments = $q->comments != null?$q->comments:'Price OK';
                    $q->lc_contract_no = isset($sales_contact_info[$q->order_id]->lc_contract_no) ? $sales_contact_info[$q->order_id]->lc_contract_no : '';
                    $q->file_no = isset($sales_contact_info[$q->order_id]->file_no) ? $sales_contact_info[$q->order_id]->file_no : '';
                    $q->created_by = $users[$q->created_by]??'';
                    $q->delay_code = $q->priority_flag=='1'?'D8':'Blank';
                    $q->pre_recycled = $q->re_cycle_flag=='1'?'Pre Recycled':'No';
                    $q->contract_unit = isset($units[$q->contract_unit]) ? $units[$q->contract_unit]['hr_unit_short_name'] : $q->contract_unit;
                    $q->production_unit = isset($units[$q->production_unit]) ? $units[$q->production_unit]['hr_unit_short_name'] : $q->production_unit;
                    // if($q->lsa_status == 'LSA'){
                    //     $q->seller = 'APPAREL';
                    // }else{
                    //     $q->seller = $q->contract_unit;
                    // }
                    return $q;
                });


        $orderListData = $erpOrderList->merge($oracleOrderList)->map(function ($q) use ($wash_types, $input) {
            $q->wash_type = '';
            $q->wash_type_data = '';
            if(isset($q->stl_id))
            {
                if (isset($wash_types[$q->stl_id])) {
                    if (isset($input['export']) && $input['export'] == 'excel') {
                        $q->wash_type_data = collect($wash_types[$q->stl_id])->groupBy('category_name')->map(function ($c, $key) {
                            return rtrim(implode(', ', collect($c)->pluck('wash_name')->values()->all()), ',');
                        })->all();
                        $q->wash_type = rtrim(implode(', ', collect($q->wash_type_data)->keys()->all()), ',');
                    } else {
                        $q->wash_type_data = collect($wash_types[$q->stl_id])->groupBy('category_name')->map(function ($c, $key) {
                            $wash = new stdClass;
                            $wash->name = trim(str_replace('Wash','',$key));
                            $wash->types = collect($c)->pluck('wash_name')->values()->all();
                            return $wash;
                        })->values()->all();
                        $q->wash_type = rtrim(implode(', ', collect($q->wash_type_data)->pluck('name')->all()), ',');
                    }
                }
            }

            $button = '<a class="order-new dropdown-item btn btn-md iq-header popover-text" data-type="Order View" id="order-view-' . $q->order_id . '" data-orderid="' . $q->order_id . '" ><i class="las la-fighter-jet icon-action"></i> Order Quick View</a>';


            $button .= '<a href="'.url("merch/order-costing/$q->order_id").'" target="_blank" class="dropdown-item btn btn-md iq-header popover-text"><i class="las la-dollar-sign icon-action"></i> Order Costing</a>';

            $button .= '<a href="'.url("merch/po-order?order_id=$q->order_id").'" target="_blank" class="dropdown-item btn btn-md iq-header popover-text"><i class="ace-icon fa fa-cart-plus icon-color-edit bigger-120"></i>  Place To PO</a>';

            $button .= '<a href="'.url("merch/order/orderSingleview/$q->order_id").'" target="_blank" class="dropdown-item btn btn-md iq-header popover-text"><i class="las la-file-invoice icon-action"></i> Order BOM View</a>';

            $button .= '<a href="'.url("merch/orders/costingView/$q->order_id/view").'" target="_blank" class="dropdown-item btn btn-md iq-header popover-text"><i class="las la-eye icon-action"></i> Order Costing View</a>';

            $button .= '<a data-type="PO List" data-orderid="'.$q->order_id.'" class="dropdown-item btn btn-md iq-header popover-text order-new"><i class="ace-icon fa fa-list icon-color-edit bigger-120"></i>  PO List</a>';

            $button .= '<a data-type="Booking Report" data-orderid="'.$q->order_id.'" class="dropdown-item btn btn-md iq-header popover-text order-new"><i class="ace-icon las la-file-invoice icon-color-edit bigger-120"></i>  Booking Report</a>';

            $button .= '<a href="'.url("merch/po-profile/$q->po_id").'" target="_blank" class="dropdown-item btn btn-md popover-text"><i class="las la-file-invoice icon-action"></i> PO View</a>';
            $q->button = $button;
            return $q;

        })->sortBy('po_ex_fty');
        if (isset($input['global_search'])) {
            $orderListData = collect($orderListData)->filter(function ($item) use ($input) {
                return strtolower($item->unit) == strtolower($input['global_search']) ||
                strtolower($item->order_no) == strtolower($input['global_search']) ||
                strtolower($item->buyer) == strtolower($input['global_search']) ||
                strtolower($item->brand) == strtolower($input['global_search']) ||
                strtolower($item->buyer_style) == strtolower($input['global_search']) ||
                strtolower($item->po_no) == strtolower($input['global_search']) ||
                $item->po_qty == $input['global_search'] ||
                strtolower($item->country) == strtolower($input['global_search']) ||
                strtolower($item->color_name) == strtolower($input['global_search']) ||
                strtolower($item->color_qty) == strtolower($input['global_search']) ||
                strtolower($item->final_inspection_date) == strtolower($input['global_search']) ||
                strtolower($item->tod) == strtolower($input['global_search']) ||
                $item->cm == $input['global_search'] ||
                $item->wsh == $input['global_search'] ||
                $item->fob == $input['global_search'] ||
                $item->smv == $input['global_search'];
            });
        }
        // dd($orderListData);
        return $orderListData;
    }

    public function shipmentPlanReport($input)
    {
        // dd($input);
        $unit = unit_by_id();
        $prodType = product_type_by_id();
        $buyer = buyer_by_id();
        $from_date = '';
        $to_date = '';
        if ($input['date_type'] == 'month') {
            if ($input['year_month'] != '') {
                $year_month = $input['year_month'];
                $from_date = date('Y-m-d', strtotime($year_month.'-01'));
                $to_date = date('Y-m-t', strtotime($from_date));
            }
        }else{
            if (isset($input['from_date']) && $input['from_date'] != '' && isset($input['to_date']) && $input['to_date'] != '') {
                $from_date = date('Y-m-d', strtotime($input['from_date']));
                $to_date = date('Y-m-d', strtotime($input['to_date']));
            }
        }
        if($from_date == '' && $to_date == ''){
            return ['values'=>[], 'weeks'=>[]];
        }
        $oracleOrderList = collect([]);
        $getData = DB::table('mr_order_entry as o')
            ->select('s.stl_no', 's.stl_id', 's.prd_type_id', 'o.mr_buyer_b_id','o.order_qty', 'o.order_delivery_date', 'o.unit_id', 'o.order_id', 'oc.agent_fob', DB::raw('oc.agent_fob * o.order_qty as total_fob'))
            ->leftJoin('mr_style as s', 'o.mr_style_stl_id', '=', 's.stl_id')
            ->leftJoin('mr_order_bom_other_costing as oc', 'o.order_id', '=', 'oc.mr_order_entry_order_id')
            ->when(isset($input['buyer']) && count($input['buyer']) > 0, function ($q) use ($input) {
                $q->whereIn('o.mr_buyer_b_id', $input['buyer']);
            })
            ->when(isset($input['prod_type']) && count($input['prod_type']) > 0, function ($q) use ($input) {
                $q->whereIn('s.prd_type_id', $input['prod_type']);
            })
            ->when($from_date && $to_date, function ($q) use ($from_date, $to_date, $input) {
                $q->whereBetween('o.order_delivery_date', [$from_date, $to_date]);
            })
            ->where('o.order_qty', '>', 0)
            ->orderBy('o.mr_buyer_b_id', 'asc')
            ->orderBy('s.prd_type_id', 'asc')
            ->get();
        // dd($getData);
        $getData = collect($getData)->map(function($q)use($unit, $prodType, $buyer){
            $q->unit_name = $unit[$q->unit_id]['hr_unit_short_name'];
            $q->prod_name = $prodType[$q->prd_type_id]->prd_type_name??'';
            $q->buyer_name = $buyer[$q->mr_buyer_b_id]->b_shortname;
            $q->group = $q->mr_buyer_b_id.'-'.$q->stl_id.'-'.$q->prd_type_id;
            if($q->buyer_name == 'LEVIS'){
                $q->b_sl = 100;
            }else if($q->buyer_name == 'JCP'){
                $q->b_sl = 99;
            }else if($q->buyer_name == 'H&M'){
                $q->b_sl = 98;
            }else if($q->buyer_name == 'G-STAR'){
                $q->b_sl = 97;
            }else if($q->buyer_name == 'OVS'){
                $q->b_sl = 96;
            }else if($q->buyer_name == 'BOR'){
                $q->b_sl = 95;
            }else if($q->buyer_name == 'PPJ'){
                $q->b_sl = 94;
            }else if($q->buyer_name == 'SANMAR'){
                $q->b_sl = 93;
            }else{
                $q->b_sl = 1;
            }
            return $q;
        })->sortByDesc('b_sl');
        if(count($input['unit'])>0){
            $getData = collect($getData)->whereIn('unit_name', $input['unit'])->sortByDesc('b_sl');
        }
        $totalQty = $getData->sum('order_qty')??0;
        $totalFob = round($getData->sum('total_fob'))??0;
        // dd($input['unit']);
        $dates = array();
        $fromDate = strtotime($from_date);
        $endDate = strtotime($to_date);
        // 86400 sec = 24 hrs = 60*60*24 = 1 day
        for ($currentDate = $fromDate; $currentDate <= $endDate; $currentDate += (86400)) {
            $dates[] = date('Y-m-d', $currentDate);
        }
        $weeks = array_chunk($dates, 7);
        $weeks_dates = collect($weeks)->map(function($w){
            $wn = (object)[];
            $wn->s_date = $w[0];
            $wn->e_date = end($w);
            $year = date('Y', strtotime($wn->s_date));

            $ms_date = date('M,d', strtotime($wn->s_date));
            $me_date = date('M,d', strtotime($wn->e_date));
            $s_month = date('m', strtotime($wn->s_date));
            $e_month = date('m', strtotime($wn->e_date));
            if($s_month == $e_month){
                $ms = date('M', strtotime($wn->s_date));
                $s_d = date('d', strtotime($wn->s_date));
                $e_d = date('d', strtotime($wn->e_date));
                $wn->name = $ms.', '.$s_d.' - '.$e_d;
            }else{
                $wn->name = $ms_date.' - '.$me_date;
            }
            // $wn->name = $year.', '.
            return $wn;
        });
        // total qty

        $getOrder = collect($getData)->groupBy('mr_buyer_b_id', true)
            ->map(function($b, $bk)use($weeks, $buyer){
                $groupWise = (object)[];
                $groupWise->items = collect($b)->groupBy('group', true)
                ->map(function($q)use($weeks){
                    $p = (object)[];
                    $p = array_values($q->toArray())[0];
                    $p->total_qty = $q->sum('order_qty')??0;
                    $p->total_ord_ids = $q->pluck('order_id')??[];
                    $p->weeks = collect($weeks)->map(function($w)use($q){
                        $s_date = $w[0];
                        $e_date = end($w);
                        return collect($q)->whereBetween('order_delivery_date', [$s_date, $e_date])->sum('order_qty')??0;
                    });
                    $p->weeks_ord_ids = collect($weeks)->map(function($w)use($q){
                        $s_date = $w[0];
                        $e_date = end($w);
                        return collect($q)->whereBetween('order_delivery_date', [$s_date, $e_date])->pluck('order_id')??[];
                    });
                    return $p;
                });
                $groupWise->status = 'n';
                $groupWise->b_qty = collect($b)->sum('order_qty')??0;
                $totalCount = collect($groupWise->items)->count()??1;
                $groupWise->count = $totalCount + 2;
                $groupWise->item_count = $totalCount;
                $groupWise->b_name = $buyer[$bk]->b_shortname;
                $groupWise->b_id = $bk;
                $weekColumn = array_column($groupWise->items->toArray(), 'weeks');
                $groupWise->weeks = collect($weeks)->map(function($ws, $wk)use($weekColumn){
                    return collect($weekColumn)->sum($wk);
                });
                // dd($groupWise);
                return $groupWise;
            });
        // $totalQty = $getOrder->sum('b_qty');
        // dd($getOrder);
        $monthName = '';
        if($input['date_type'] == 'month'){
            $monthName = date('F Y', strtotime($input['year_month'].'-01'));
        }
        return ['values'=>$getOrder, 'weeks'=>$weeks, 'weeks_name'=>$weeks_dates, 'from_date'=> $from_date, 'to_date'=> $to_date, 'totalQty'=>$totalQty, 'totalFob'=>$totalFob, 'unit'=>$input['unit'], 'monthName' => $monthName];
    }

    public function poCuttingSheetReport($input)
    {
        $buyerName = [];
        if (!empty($input['buyer'])) {
            $buyer = collect(buyer_by_id());
            $buyerName = collect($buyer)->whereIn('b_id', $input['buyer'])->pluck('b_name')->toArray();
        }
        $style = null;
        if (isset($input['style'])) {
            $style = DB::table('mr_style')->where('stl_id', $input['style'])->first();
        }

        $data = [];
        $getColors = material_color_by_id();
        $allPo = collect(DB::table('mr_purchase_order As po')
                ->join('mr_order_entry As oe', 'po.mr_order_entry_order_id', '=', 'oe.order_id')
                ->join('mr_po_size_qty As psq', 'po.po_id', '=', 'psq.po_id')
                ->join('mr_product_size As ps', 'psq.mr_product_size_id', '=', 'ps.id')
                ->leftJoin('mr_style As sty', 'oe.mr_style_stl_id', '=', 'sty.stl_id')
                ->when(!empty($input['buyer']), function ($query) use ($input) {
                    return $query->whereIn('oe.mr_buyer_b_id', $input['buyer']);
                })
                ->when(!empty($input['unit']), function ($query) use ($input) {
                    return $query->whereIn('oe.unit_id', $input['unit']);
                })
                ->when(isset($input['style']), function ($query) use ($input) {
                    return $query->where('oe.mr_style_stl_id', $input['style']);
                })
                ->when(isset($input['from_date']), function ($query) use ($input) {
                    return $query->whereBetween('po.po_ex_fty', [$input['from_date'], $input['to_date']]);
                })
                ->when(isset($input['po_no']), function ($query) use ($input) {
                    return $query->where('po.po_no', $input['po_no']);
                })
                ->select('po.po_id as po_id', 'po.po_no as po_no', 'po.clr_id as clr_id', 'po.po_qty as po_qty', 'po.po_ex_fty as order_delivery_date', 'psq.qty as qty', 'ps.mr_product_pallete_name as mr_product_pallete_name', 'oe.order_code'
                    , 'sty.stl_no'
                )
                ->orderBy('po.po_ex_fty', 'DESC')
            // ->where('oe.order_delivery_date','>=',date("Y-m-d"))
                ->get());

        $colors = [];
        $sizes = [];
        $po_no = [];
        //po colors and sizes
        foreach ($allPo as $po) {
            if ($getColors[$po->clr_id]) {
                $colors[$po->clr_id] = $getColors[$po->clr_id];
            }
            if ($po->mr_product_pallete_name && $po->qty) {
                $sizes[$po->mr_product_pallete_name] = $po->mr_product_pallete_name;
            }
            if ($po->po_no) {
                $po_no[$po->po_no] = $po->po_no;
            }
        }
        $allPo = $allPo->groupBy('po_no');
        $newPo = [];
        foreach ($allPo as $key => $po) {
            $testPo = ($po->groupBy('clr_id'));
            foreach ($testPo as $key2 => $po2) {
                $newPo[$key][$key2] = ($po2->groupBy('order_delivery_date'));
            }
        }

        $data['colors'] = $colors;
        $data['sizes'] = $sizes;
        $data['po'] = $newPo;
        $data['po_no'] = $po_no;
        $data['buyer_name'] = $buyerName;
        $data['style'] = $style;
        return $data;
    }

    public function capacityUtilizationReport($input)
    {
        $data = [];
        // $fromDate = date('Y-m-d');
        // $toDate = date('Y-m-t', strtotime('+5 months'));
        $fromDate = ($input['from_month'] == null || $input['from_month'] == '')?date('Y-m-d'):date('Y-m-d', strtotime($input['from_month'].'-01'));
        $toDate = ($input['to_month'] == null || $input['to_month'] == '')?date('Y-m-t', strtotime('+5 months')):date('Y-m-t', strtotime($input['to_month'].'-01'));

        $start_month = (new DateTime($fromDate))->modify('first day of this month');
        $end_month = (new DateTime($toDate))->modify('first day of next month');
        $interval = DateInterval::createFromDateString('1 month');
        $period = new DatePeriod($start_month, $interval, $end_month);
        $capacity_months = [];
        foreach ($period as $dt) {
            $capacity_months[] = $dt->format("m");
        }
        $fromMonYear = date('Y-m', strtotime($fromDate));
        $toMonYear = date('Y-m', strtotime($toDate));
        $fromSMonYear = date('y-m', strtotime($fromDate));
        $toSMonYear = date('y-m', strtotime($toDate));
        // $unit = unit_by_id();
        $unit = Unit::select('hr_unit_id', 'hr_unit_short_name')->orderBy('hr_unit_name','DESC')->get()->keyBy('hr_unit_id')->toArray();
        // $buyer = buyer_by_id();
        $buyer =  DB::table('mr_buyer')->select('b_id', 'b_shortname')->get()->keyBy('b_id')->toArray();
        if (count($input['unit']) > 0) {
            $input['unit'] = collect($unit)->whereIn('hr_unit_short_name', $input['unit'])->pluck('hr_unit_id')->all()??[];
        }
        // Mapping
        $unitNameMap = collect($unit)->pluck('hr_unit_short_name', 'hr_unit_id')->toArray();
        $buyerNameMap = collect($buyer)->pluck('b_shortname', 'b_id')->toArray();
        $bryShortCode = collect($buyer)->pluck('b_id', 'b_shortname');

        $buyerRanks = [
            'LEVIS' => 100, 'JCP' => 99, 'H&M' => 98, 'G-STAR' => 97,
            'OVS' => 96, 'BOR' => 95, 'PPJ' => 94, 'SANMAR' => 93,
        ];

        // ============================
        // 1. Fetch Reservation Data
        // ============================
        $queryReservation = DB::table('mr_capacity_reservation')
            ->select(
                'hr_unit_id', 'b_id',
                DB::raw("CONCAT(res_year, '-', LPAD(res_month, 2, '0')) as month_year"),
                'res_quantity', 'res_sah', 'res_sewing_smv'
            )
            ->whereRaw("CONCAT(res_year, '-', LPAD(res_month, 2, '0')) BETWEEN ? AND ?", [$fromMonYear, $toMonYear])
            ->where('res_quantity', '>', 0);

        if (!empty($input['unit'])) {
            $queryReservation->whereIn('hr_unit_id', $input['unit']);
        }
        if (!empty($input['buyer'])) {
            $queryReservation->whereIn('b_id', $input['buyer']);
        }

        $getReservation = $queryReservation->orderBy('hr_unit_id')->get();

        $mappedReservations = $getReservation->map(function ($r) use ($unitNameMap, $buyerNameMap, $buyerRanks) {
            $r->monthyear_f = date('M-Y', strtotime($r->month_year . '-01'));
            $r->hr_unit_id = in_array($r->hr_unit_id, [1, 4, 5]) ? 1 : $r->hr_unit_id;
            $r->unit_name = $unitNameMap[$r->hr_unit_id] ?? '';
            $r->buyer_name = $buyerNameMap[$r->b_id] ?? '';
            $r->b_sl = $buyerRanks[$r->buyer_name] ?? 1;
            return $r;
        })->sortByDesc('b_sl')->groupBy('unit_name');

        $resBuyerUnit = $mappedReservations->map(fn($unitGroup) =>
            $unitGroup->groupBy('buyer_name')->map(fn($buyerGroup) =>
                $buyerGroup->groupBy('monthyear_f')->map(fn($monthGroup) => (object) [
                    'r_qty' => $monthGroup->sum('res_quantity'),
                    'b_id' => $monthGroup->first()->b_id ?? null,
                ])
            )
        );

        // ============================
        // 2. Get Last Friday for Order History
        // ============================
        $lastFriday = Carbon::parse('last Friday');
        $friday = $lastFriday->weekOfYear === Carbon::now()->weekOfYear ? $lastFriday->subWeek() : $lastFriday;
        $friday = $friday->setTime(0, 0, 1);
        $today = now();

        $orderHistory = DB::table('activity_log')
            ->where('log_name', 'order')
            ->where('description', 'updated')
            ->whereBetween('created_at', [$friday, $today])
            ->whereNotNull(DB::raw("JSON_UNQUOTE(JSON_EXTRACT(properties, '$.attributes.order_qty'))"))
            ->pluck('subject_id')
            ->flip();

        // ============================
        // 3. Fetch Orders
        // ============================
        $unitField = ($input['unit_category'] ?? '') === 'production' ? 'a.prod_unit' : 'a.unit_id';

        $orders = DB::table('mr_order_entry as a')
            ->join('mr_style as s', 'a.mr_style_stl_id', '=', 's.stl_id')
            ->select(
                'a.order_id', 'a.order_month', 'a.order_year',
                DB::raw("$unitField as unit_id"), 'a.order_qty',
                's.stl_smv', 'a.mr_buyer_b_id as b_id', 'a.order_code as order_no',
                DB::raw('(s.stl_smv * a.order_qty) / 60 as order_sah')
            )
            ->whereBetween(DB::raw("CONCAT(a.order_year, '-', LPAD(a.order_month, 2, '0'))"), [$fromMonYear, $toMonYear])
            ->where($unitField, '<>', 8)
            ->where('a.order_qty', '>', 0)
            ->whereIn('a.order_type', [1, 3, 5]);

        if (!empty($input['unit'])) {
            $orders->whereIn(DB::raw($unitField), $input['unit']);
        }
        if (!empty($input['buyer'])) {
            $orders->whereIn('a.mr_buyer_b_id', $input['buyer']);
        }

        $monthNames = [
            '1' => 'Jan', '2' => 'Feb', '3' => 'Mar', '4' => 'Apr', '5' => 'May',
            '6' => 'Jun', '7' => 'Jul', '8' => 'Aug', '9' => 'Sep', '10' => 'Oct',
            '11' => 'Nov', '12' => 'Dec'
        ];

        $mornthYear = $orders->orderBy(DB::raw($unitField))
            ->orderBy('a.mr_buyer_b_id')
            ->orderByDesc('a.order_year')
            ->orderByDesc('a.order_month')
            ->get()
            ->map(function($order) use ($unitNameMap, $buyerNameMap, $monthNames, $orderHistory, $buyerRanks) {
                $order->hr_unit_short_name = $unitNameMap[$order->unit_id] ?? '';
                $order->b_name = $buyerNameMap[$order->b_id] ?? '';
                $order->monthyear = $monthNames[(int)$order->order_month] . '-' . $order->order_year;
                $order->qty_status = $orderHistory->has($order->order_id) ? 1 : 0;
                $order->b_sl = $buyerRanks[$order->b_name] ?? 1;
                return $order;
            });

        // ============================
        // 4. Generate Month Range
        // ============================
        $months = [];
        $start = Carbon::parse($fromDate)->startOfMonth();
        $end = Carbon::parse($toDate)->startOfMonth();
        while ($start <= $end) {
            $months[] = $start->format('M-Y');
            $start->addMonth();
        }

        // ============================
        // 5. Group Orders
        // ============================
        $mornthYear = $mornthYear->sortByDesc('b_sl');
        $getOrders = $mornthYear->groupBy('hr_unit_short_name')
            ->map(fn($unitGroup) => $unitGroup->groupBy('b_name'));

        // ============================
        // 6. Final Monthly Comparison Report
        // ============================
        $mornthbyr = $getOrders->map(function($buyers, $unitKey) use ($resBuyerUnit, $months, $bryShortCode) {
            return $buyers->map(function($orders, $buyerKey) use ($resBuyerUnit, $months, $unitKey, $bryShortCode) {
                return collect($months)->map(function($month) use ($orders, $resBuyerUnit, $unitKey, $buyerKey, $bryShortCode) {
                    $obId = $bryShortCode[$buyerKey] ?? '';
                    $resData = $resBuyerUnit[$unitKey][$buyerKey][$month] ?? null;
                    $rQty = $resData->r_qty ?? 0;
                    $bId = $resData->b_id ?? $obId;

                    $filtered = $orders->where('monthyear', $month);
                    $ordQty = $filtered->sum('order_qty');
                    $ordSah = round($filtered->sum('order_sah'));
                    $qtyChangeStatus = $filtered->where('qty_status', 1)->count();

                    $perDivi = ($ordQty > 0 && $rQty > 0) ? round(100 - (($ordQty / $rQty) * 100)) : 0;

                    return (object)[
                        'r_qty' => $rQty,
                        'o_qty' => $ordQty,
                        'o_sah' => $ordSah,
                        'd_qty' => $ordQty - $rQty,
                        'month' => $month,
                        'b_id' => $bId,
                        'per_divi' => $perDivi,
                        'qty_status' => $qtyChangeStatus > 0 ? 1 : 0
                    ];
                });
            });
        });

        $byr = collect($mornthYear)->groupBy('hr_unit_short_name', true)
            ->map(function ($p) use ($months) {
                return collect($months)->map(function ($x) use ($p) {
                    return (object) [
                        'o_qty' => collect($p)->where('monthyear', $x)->sum('order_qty') ?? 0,
                        'o_sah' => round(collect($p)->where('monthyear', $x)->sum('order_sah') ?? 0),
                        'o_change' => collect($p)->where('monthyear', $x)->where('qty_status', 1)->count() ?? 0,
                        'month' => $x,
                    ];
                });
            });
        $factory_capacity = collect(DB::table('factory_capacity as a')
                ->select('b.hr_unit_short_name', 'a.*', DB::raw("((((a.manpower * a.working_hour * a.working_day)* (a.effecienty/100)) * 60)/avg_smv) as quantity", 'capacity_sah'), DB::raw("CONCAT_WS('-', year, month) AS month_year"))
                ->leftJoin('hr_unit as b', 'a.hr_unit_id', 'b.hr_unit_id')
                ->whereBetween(DB::raw("CONCAT_WS('-', year, month)"), [$fromMonYear, $toMonYear])
                ->get());
        $factoryCapacity = collect($factory_capacity)->groupBy('hr_unit_short_name', true)->map(function($u){
            $d = collect($u)->map(function($q){
                $q->month_year = date('M-Y', strtotime($q->month_year.'-01'));
                return $q;
            });
            return collect($d)->groupBy('month_year', true)->map(function($m){
                return $m->sum('capacity_sah')??0;
            });
        });
        // dd($byr);
        $byrmnthtot = collect($byr)
            ->map(function ($t, $ukey) use($factoryCapacity){
                return collect($t)->groupBy('month', true)
                    ->map(function ($q, $mKey) use($factoryCapacity, $ukey){
                        $orderQty = round($q->sum('o_qty') ?? 0);
                        $orderSah = round($q->sum('o_sah') ?? 0);
                        // Capacity
                        $capacity = isset($factoryCapacity[$ukey][$mKey])
                            ? (int) $factoryCapacity[$ukey][$mKey]
                            : 0;
                        // Booking %
                        $booking_percentage = ($orderSah > 0 && $capacity > 0)
                            ? round(($orderSah / $capacity) * 100)
                            : 0;
                        return (object) [
                            'o_qty' => $orderQty,
                            'o_sah' => $orderSah,
                            'c_qty' => $capacity,
                            'booking_percentage' => $booking_percentage,
                            'o_change' => round(collect($q)->pluck('o_change')->first()??0),
                        ];
                    });
            });

        $byrTotal = collect($mornthYear)->groupBy('hr_unit_short_name', true)
            ->map(function ($p) use ($months) {
                return collect($p)->groupBy('b_name', true)
                    ->map(function ($q) use ($months) {
                        return (object) [
                            'bTotal' => collect($q)->whereIn('monthyear', $months)->sum('order_qty') ?? 0,
                            'sahTotal' => round(collect($q)->whereIn('monthyear', $months)->sum('order_sah') ?? 0),
                        ];
                    });
            });

        
        // dd($mappedReservations);
        $reserveNdevi = collect($mappedReservations)->map(function($u, $ukey)use($byrmnthtot, $factoryCapacity){
            return collect($u)->groupBy('monthyear_f', true)->map(function($s, $mKey)use($ukey, $byrmnthtot, $factoryCapacity){
                $orderQty = $byrmnthtot[$ukey][$mKey]->o_qty??0;
                $orderSah = round($byrmnthtot[$ukey][$mKey]->o_sah??0);
                $capacity = 0;
                if(isset($factoryCapacity[$ukey])){
                    if(isset($factoryCapacity[$ukey][$mKey])){
                        $capacity = (int)$factoryCapacity[$ukey][$mKey]??0;
                    }
                }
                $v = (object)[];
                $v->r_qty = $s->sum('res_quantity')??0;
                $v->d_qty =  (int)$orderQty - (int)$v->r_qty;
                $v->c_qty =  $capacity;
                $v->o_qty =  $orderQty;
                $v->o_sah =  $orderSah;
                if($v->r_qty > 0 && $orderQty > 0)
                {
                    // $v->booking_percentage = round((($orderQty/$v->r_qty) * 100));
                    if($v->o_sah > 0 && $v->c_qty > 0){
                        $capacityDivi = round((($v->o_sah/$v->c_qty) * 100));
                    }else{
                        $capacityDivi = 0;
                    }
                    $v->booking_percentage = $capacityDivi;
                }else{
                    $v->booking_percentage = 0;
                }
                if($v->r_qty > 0 && $orderQty > 0)
                {
                    $v->over_booked = $v->booking_percentage > 100 ? true : false;
                }elseif($v->r_qty > 0 && $orderQty == 0)
                {
                    $v->over_booked = false;
                }else{
                    $v->over_booked = false;
                }

                return $v;
            });
        })->filter();
        // dd($reserveNdevi);
        $reserveNdeviSum = collect($reserveNdevi)->map(function($q){
            $booking_percentage = 0;
            $over_booked = false;
            $total_reservation = collect($q)->sum('r_qty');
            $total_capacity = collect($q)->sum('c_qty');
            $total_placed = collect($q)->sum('o_qty');
            if($total_reservation > 0 && $total_placed > 0)
            {
                $booking_percentage = ($total_placed/$total_reservation) * 100;
            }

            if($total_reservation > 0 && $total_placed > 0)
            {
                $over_booked = $booking_percentage > 100 ? true : false;
            }elseif($total_reservation > 0 && $total_placed == 0)
            {
                $over_booked = false;
            }
            return (object) [
                'r_sum_qty' => $total_reservation,
                'd_sum_qty' => collect($q)->sum('d_qty'),
                'c_sum_qty' => $total_capacity,
                'booking_percentage' => $booking_percentage > 0 ? round($booking_percentage) : 0,
                'over_booked'        => $over_booked,
            ];
        });
        $data['from_month_year'] = date('M-Y', strtotime($fromMonYear.'-01'));
        $data['to_month_year'] = date('M-Y', strtotime($toMonYear.'-01'));

        $data['mornthbyr'] = $mornthbyr;
        $main_unit = [];
        $other_unit = [];
        $monFlag = 0;
        $checkMonth = [];
        $untrackData = [];
        $trackData = [];
        if(count($months) > 1){
            $monFlag = 1;
            $checkMonth = [$months[0], $months[1]];

        }

        $sorted = $mornthbyr->sortKeysDesc();
        // dd($sorted);
        foreach ($sorted as $ukey => $mrnData) {
            $untrackData[$ukey]['others'] = [];
            foreach ($mrnData as $bkey => $byrData) {
                $checkQty = collect($byrData)->sum('o_qty')??0;
                if($checkQty != 0){
                    $checkOrd = collect($byrData)->take(2)->where('o_qty', '>', 0);
                    if(count($checkOrd) > 1){
                        $trackData[$ukey][$bkey]['value'] = 'y';
                    }else{
                        $trackData[$ukey][$bkey]['value'] = 'n';
                        foreach ($byrData as $key => $d) {
                            if(isset($untrackData[$ukey]['others'][$key])){
                                $untrackData[$ukey]['others'][$key]['r_qty'] += $d->r_qty;
                                $untrackData[$ukey]['others'][$key]['o_qty'] += $d->o_qty;
                                $untrackData[$ukey]['others'][$key]['o_sah'] += $d->o_sah;
                                $untrackData[$ukey]['others'][$key]['d_qty'] += $d->d_qty;
                                $untrackData[$ukey]['others'][$key]['month'] = $d->month;
                                $untrackData[$ukey]['others'][$key]['per_divi'] += $d->per_divi;
                            }else{
                                $untrackData[$ukey]['others'][$key]['r_qty'] = $d->r_qty;
                                $untrackData[$ukey]['others'][$key]['o_qty'] = $d->o_qty;
                                $untrackData[$ukey]['others'][$key]['o_sah'] = $d->o_sah;
                                $untrackData[$ukey]['others'][$key]['d_qty'] = $d->d_qty;
                                $untrackData[$ukey]['others'][$key]['month'] = $d->month;
                                $untrackData[$ukey]['others'][$key]['per_divi'] = $d->per_divi;
                            }
                        }
                        $untrackData[$ukey]['order_qty'] = collect($untrackData[$ukey]['others'])->sum('o_qty')??0;
                    }

                    if(in_array($ukey, ['MBM', 'CEIL', 'AQL'])){
                        $main_unit[$ukey][$bkey] = $byrData;
                    }else{
                        $other_unit[$ukey][$bkey] = $byrData;
                    }

                }
            }

        }

        // dd($other_unit);
        $data['report_main_unit'] = collect($main_unit)->sortByDesc('');
        $data['report_other_unit'] = $other_unit;
        $data['months'] = $months;
        $data['byrTotal'] = $byrTotal;
        $data['byrmnthtot'] = $byrmnthtot;
        $data['factoryCapacity'] = $factoryCapacity;
        $data['reserveNdevi'] = $reserveNdevi;
        // dd($data['reserveNdevi']);
        $data['reserveNdeviSum'] = $reserveNdeviSum;
        $data['trackData'] = $trackData;
        $data['untrackData'] = $untrackData;
        // dd($data['reserveNdeviSum']);
        return $data;
    }

    public function loadVsCapacityReport($input)
    {

        $data = [];

        if (!isset($input['LvCunit'])) {
            $input['LvCunit'] = null;
        }
        $buyer_by_id = buyer_by_id();
        $product_type_by_id = product_type_by_id();

        $getResvation = DB::table('mr_capacity_reservation as a')
            ->select(
                'c.hr_unit_short_name',
                'a.b_id',
                'a.prd_type_id',
                'a.res_month',
                'a.res_year',
                DB::raw('concat(a.res_year,a.res_month) as month_yr'),
                'a.res_quantity',
                'a.res_sah',
                'a.res_sewing_smv'
            )
            ->leftJoin('hr_unit as c', 'a.hr_unit_id', '=', 'c.hr_unit_id')
            ->where('a.res_year', '=', $input['year'])
            ->where('c.hr_unit_short_name', '=', $input['LvCunit'])
            ->orderBy('a.res_month', 'asc')
            ->get();

        $getResvation = $getResvation->map(function ($q) use ($buyer_by_id, $product_type_by_id) {
            $q->b_name = $buyer_by_id[$q->b_id]->b_name ?? null;
            $q->prd_type_name = $product_type_by_id[$q->prd_type_id]->prd_type_name ?? null;
            return $q;
        });

        $buyers = collect($getResvation)->pluck('b_name')->unique();

        $getOrder = DB::table('mr_order_entry as a')
            ->select(
                'c.hr_unit_short_name',
                'a.order_code as order_no',
                'a.mr_buyer_b_id',
                'x.prd_type_id',
                'a.order_month',
                'a.order_year',
                DB::raw('concat(a.order_year,a.order_month) as month_yr'),
                'a.order_qty'
            )
            ->selectRaw('CAST(x.stl_smv AS int) AS stl_smv')
            ->leftJoin('mr_style as x', 'a.mr_style_stl_id', '=', 'x.stl_id')
            ->leftJoin('hr_unit as c', 'a.unit_id', '=', 'c.hr_unit_id')
            ->whereNotNull('a.mr_buyer_b_id')
            ->where('a.order_year', '=', $input['year'])
            ->whereIn('a.order_type', [1,3,5])
            ->where('c.hr_unit_short_name', '=', $input['LvCunit'])
            ->orderBy('a.order_month', 'asc')
            ->get();

        $getOrder = $getOrder->map(function ($q) use ($buyer_by_id, $product_type_by_id) {
            // dd($buyer_by_id[$q->mr_buyer_b_id]->b_name??null);
            $q->b_name = $buyer_by_id[$q->mr_buyer_b_id]->b_name ?? null;
            // $q->prd_type_name=$product_type_by_id[$q->prd_type_id]->prd_type_name??null;
            return $q;
        });
        $getOrder1 = $this->getLoadOraOrders($input);

        $getOrder1 = collect($getOrder1)->map(function ($q) use ($input, $buyer_by_id) {
            switch ($q->order_month) {
                case 'Jan':
                    $q->order_month = '1';
                    break;
                case 'Feb':
                    $q->order_month = '2';

                    break;
                case 'Mar':
                    $q->order_month = '3';

                    break;
                case 'Apr':
                    $q->order_month = '4';

                    break;
                case 'May':
                    $q->order_month = '5';

                    break;
                case 'Jun':
                    $q->order_month = '6';

                    break;
                case 'Jul':
                    $q->order_month = '7';

                    break;
                case 'Aug':
                    $q->order_month = '8';

                    break;
                case 'Sep':
                    $q->order_month = '9';

                    break;
                case 'Oct':
                    $q->order_month = '10';

                    break;
                case 'Nov':
                    $q->order_month = '11';
                    break;
                case 'Dec':
                    $q->order_month = '12';

                    break;

                default:
                    $q->order_month = '0';
            }
            $q->order_year = $input['year'];

            $q->month_yr = $q->order_year . $q->order_month;
            $q->prd_type_id = null;
            $q->b_name = $buyer_by_id[$q->mr_buyer_b_id]->b_name ?? null;
            return $q;
        });
        $oracleOrders = [];
        $monthlyOracleOrders = $getOrder1->whereNotNull('erp_id')->pluck('order_no')->all();
        foreach ($getOrder as $key => $value) {
            if (!in_array($value->order_no, $monthlyOracleOrders)) {
                $oracleOrders[] = collect($value)->all();
            }
        }

        $oracleOrders = $oracleOrders;
        $getOrder1 = $getOrder1->toArray();
        $getOrder = array_merge($getOrder1, $oracleOrders);
        $getOrder = collect($getOrder);

        $order = collect($getOrder)->groupBy('month_yr', true)
            ->map(function ($q) {
                return $q->groupBy('b_name', true)
                    ->map(function ($buyer) {
                        return (object) [
                            'order_qty' => round(collect($buyer)->sum('order_qty')),
                        ];
                    });
            });

        $result = collect($getResvation)->groupBy('month_yr', true)
            ->map(function ($q) {
                return $q->groupBy('b_name', true)
                    ->map(function ($buyer) {
                        return (object) [
                            'total_res_qty' => round(collect($buyer)->sum('res_quantity')),
                            'res_sah' => round(collect($buyer)->sum('res_sah')),
                        ];
                    });
            });

        $totalRes = collect($getResvation)->groupBy('month_yr')
            ->map(function ($q) {
                return (object) [
                    'totalQty' => collect($q)->sum('res_quantity'),
                    'totalsah' => collect($q)->sum('res_sah'),
                ];
            });

        $totalOrder = collect($getOrder)->groupBy('month_yr')
            ->map(function ($q) {
                $totalOrderSah = $q->sum(function ($s) {
                    return (isset($s->order_qty)) ? (($s->order_qty * $s->stl_smv) / 60) : 0;
                });

                return (object) [
                    'totalOrderQty' => collect($q)->sum('order_qty'),
                    'totalOrderSah' => round($totalOrderSah, 2),
                ];
            });
        $total_capacity = DB::table('fac_caticity as a')
            ->select('b.hr_unit_short_name', 'a.quantity')
            ->leftJoin('hr_unit as b', 'a.hr_unit_id', 'b.hr_unit_id')
            ->where('b.hr_unit_short_name', '=', $input['LvCunit'])
            ->first();

        $data['buyers'] = $buyers;
        $data['data'] = $result;
        $data['order'] = $order;
        $data['totalRes'] = $totalRes;
        $data['totalOrder'] = $totalOrder;
        $data['total_capacity'] = $total_capacity;
        $data['LvCunit'] = $input['LvCunit'];
        return $data;
    }

    public function tnaReport($input)
    {
        // dd($input);
        if (!isset($input['tna_buyer'])) {
            $input['tna_buyer'] = '';
        }
        if (!isset($input['tna_style'])) {
            $input['tna_style'] = '';
        }
        if (!isset($input['tna_type'])) {
            $input['tna_type'] = '';
        }
        if (!isset($input['tna_order'])) {
            $input['tna_order'] = '';
        }
        if (!isset($input['tna_template'])) {
            $input['tna_template'] = '';
        }

        $template = TnaTemplate::with('libraries')->find($input['tna_template']);
        if ($input['tna_type'] == 'Style') {
            $tna_data = DB::table('mr_tna_action as mta')
                ->selectRaw('mta.id,mta.tna_action_id,mta.tna_action_type,b.b_name,ms.stl_id,ms.mr_buyer_b_id,ms.stl_no,ms.bom_status,ms.costing_status')
                ->join('mr_style as ms', 'mta.tna_action_id', '=', 'ms.stl_id')
                ->join('mr_buyer as b', 'ms.mr_buyer_b_id', '=', 'b.b_id')
                ->where('mta.tna_action_type', 1)
                ->where('ms.mr_buyer_b_id', $input['tna_buyer'])
                ->when($input['tna_style'] != '', function ($q) use ($input) {
                    $q->where('ms.stl_id', $input['tna_style']);
                })
                ->groupBy('mta.tna_action_id')
                ->get();
            $tna_data = collect($tna_data)->map(function ($style) use ($template) {
                $style_tna_actions = [];
                if (!$template->libraries->isEmpty()) {
                    foreach ($template->libraries as $value) {
                        // dd($value);
                        $style_action = new stdClass;
                        $style_action->id = $value->id;
                        $style_tna_action = DB::table('mr_tna_action as mta')
                            ->selectRaw('mta.*,u.name as action_completed_by,u.associate_id')
                            ->leftJoin('users as u', 'mta.updated_by', '=', 'u.id')
                            ->where([
                                'mta.tna_action_type' => 1,
                                'mta.tna_action_id' => $style->stl_id,
                                'mta.mr_tna_library_id' => $value->mr_tna_library_id,
                            ])
                            ->first();
                        $style_action->action_id = $style_tna_action ? $style_tna_action->id : '';
                        $style_action->stl_id = $style->stl_id;
                        $style_action->stl_no = $style->stl_no;
                        $style_action->tna_action_id = $style_tna_action ? $style_tna_action->tna_action_id : '';
                        $style_action->tna_action_type = $style_tna_action ? $style_tna_action->tna_action_type : '';
                        $style_action->library_id = $value->mr_tna_library_id;
                        $style_action->tna_library_name = $value->library->tna_lib_action;
                        $style_action->stage_date = '';
                        $style_action->action_date = $style_tna_action ? ($style_tna_action->tna_action_date ?? '') : '';
                        $style_action->new_date = $style_tna_action ? ($style_tna_action->new_date ?? '') : '';
                        $style_action->btn_type = $style_tna_action ? ($style_tna_action->tna_action_date ? 'btn-success' : 'btn-danger') : 'btn-danger';
                        $style_action->bg_color = $style_tna_action ? ($style_tna_action->tna_action_date ? 'bg-success' : 'bg-danger') : 'bg-danger';
                        $style_action->status = $style_tna_action ? ($style_tna_action->tna_action_date ? 'Done' : 'Not Done') : 'Not Done';
                        $style_action->action_completed_by = $style_tna_action ? $style_tna_action->action_completed_by : '';
                        $style_tna_actions[] = $style_action;
                    }
                }
                $style->tna_actions = array_chunk($style_tna_actions, 5);

                return $style;
            });
        } elseif ($input['tna_type'] == 'Order') {
            $tna_data = DB::table('mr_tna_action as mta')
                ->selectRaw('mta.id,mta.tna_action_id,mta.tna_action_type,b.b_name,mo.order_id,mo.order_code,mo.mr_buyer_b_id,mo.order_delivery_date,mo.mr_style_stl_id,ms.stl_no,mo.bom_status,mo.costing_status')
                ->join('mr_order_entry as mo', 'mta.tna_action_id', '=', 'mo.order_id')
                ->join('mr_style as ms', 'mo.mr_style_stl_id', '=', 'ms.stl_id')
                ->join('mr_buyer as b', 'mo.mr_buyer_b_id', '=', 'b.b_id')
                ->where('mta.tna_action_type', 2)
                ->where('ms.mr_buyer_b_id', $input['tna_buyer'])
                ->when($input['tna_order'] != '', function ($q) use ($input) {
                    $q->where('mo.order_id', $input['tna_order']);
                })
                ->groupBy('mta.tna_action_id')
                ->get();
            $tna_data = collect($tna_data)->map(function ($order) use ($template) {
                $order_tna_actions = [];
                if (!$template->libraries->isEmpty()) {
                    foreach ($template->libraries as $value) {

                        $libray2 = DB::table('mr_tna_template_to_library')
                            ->select(['id', 'offset_day'])
                            ->where('mr_tna_template_id', $template->id)
                            ->where('id', '>', $value->id)
                            ->get();

                        $total_lead_days = $template->lead_days;
                        $begin_date = date('Y-m-d', strtotime('-' . $total_lead_days . ' day', strtotime($order->order_delivery_date)));

                        $offset2 = $value->offset_day;

                        foreach ($libray2 as $lib2) {
                            $offset2 += $lib2->offset_day;
                        }
                        $order_action = new stdClass;
                        $order_action->id = $value->id;
                        $order_action->library_id = $value->mr_tna_library_id;
                        $order_action->offset2 = $offset2;
                        $order_action->stage_date = date('Y-m-d', strtotime('-' . $offset2 . ' day', strtotime($begin_date)));
                        $order_tna_action = DB::table('mr_tna_action as mta')
                            ->selectRaw('mta.*,u.name as action_completed_by,u.associate_id')
                            ->leftJoin('users as u', 'mta.updated_by', '=', 'u.id')
                            ->where([
                                'mta.tna_action_type' => 2,
                                'mta.tna_action_id' => $order->order_id,
                                'mta.mr_tna_library_id' => $value->mr_tna_library_id,
                            ])
                            ->first();
                        $order_action->stl_id = $order->mr_style_stl_id;
                        $order_action->order_id = $order->order_id;
                        $order_action->stl_no = $order->stl_no;
                        $order_action->order_code = $order->order_code;
                        $order_action->action_id = $order_tna_action ? $order_tna_action->id : ''; //tna_action table primary key
                        $order_action->tna_action_id = $order_tna_action ? $order_tna_action->tna_action_id : ''; //primary key of style or order table
                        $order_action->tna_action_type = $order_tna_action ? $order_tna_action->tna_action_type : ''; //type style or order
                        $order_action->new_date = $order_tna_action ? $order_tna_action->new_date : '';
                        $order_action->action_data = $order_tna_action ? json_decode($order_tna_action->data) : '';
                        $order_action->action_status = $order_tna_action ? $order_tna_action->status : 0;
                        $order_action->action_status_text = $order_tna_action ? TNA_ACTION_STATUS[$order_tna_action->status] : '';
                        $order_action->action_completed_by = $order_tna_action ? $order_tna_action->action_completed_by : '';
                        if ($order_tna_action->tna_action_date) {
                            if ($order_tna_action->new_date) {
                                if (($order_tna_action->new_date > $order_tna_action->tna_action_date)) {
                                    $order_action->btn_type = 'btn-success';
                                    $order_action->bg_color = 'bg-success';
                                    $order_action->status = 'Done';
                                } else {
                                    $order_action->btn_type = 'btn-danger';
                                    $order_action->bg_color = 'bg-danger';
                                    $order_action->status = 'Late';
                                }
                            } else {
                                if (($order_action->stage_date > $order_tna_action->tna_action_date)) {
                                    $order_action->btn_type = 'btn-success';
                                    $order_action->bg_color = 'bg-success';
                                    $order_action->status = 'Done';
                                } else {
                                    $order_action->btn_type = 'btn-danger';
                                    $order_action->bg_color = 'bg-danger';
                                    $order_action->status = 'Late';
                                }
                            }

                            $order_action->action_date = $order_tna_action->tna_action_date;
                        } else {
                            if ($order_tna_action->new_date) {
                                if (($order_tna_action->new_date > date('Y-m-d'))) {
                                    $date1 = date_create($order_tna_action->new_date);
                                    $date2 = date_create(date('Y-m-d'));
                                    $diff = date_diff($date1, $date2);

                                    if ($diff->days < 3) {
                                        $order_action->btn_type = 'btn-warning';
                                        $order_action->bg_color = 'bg-warning';
                                        $order_action->status = 'Warning';
                                    } else {
                                        $order_action->btn_type = 'btn-secondary';
                                        $order_action->bg_color = 'bg-secondary';
                                        $order_action->status = '';
                                    }
                                } else {
                                    $order_action->btn_type = 'btn-danger';
                                    $order_action->bg_color = 'bg-danger';
                                    $order_action->status = 'Late';
                                }
                            } else {
                                if (($order_action->stage_date > date('Y-m-d'))) {
                                    $date1 = date_create($order_action->stage_date);
                                    $date2 = date_create(date('Y-m-d'));
                                    $diff = date_diff($date1, $date2);

                                    if ($diff->days < 3) {
                                        $order_action->btn_type = 'btn-warning';
                                        $order_action->bg_color = 'bg-warning';
                                        $order_action->status = 'Warning';
                                    } else {
                                        $order_action->btn_type = 'btn-secondary';
                                        $order_action->bg_color = 'bg-secondary';
                                        $order_action->status = '';
                                    }
                                } else {
                                    $order_action->btn_type = 'btn-danger';
                                    $order_action->bg_color = 'bg-danger';
                                    $order_action->status = 'Late';
                                }
                            }

                            $order_action->action_date = '';
                        }
                        $order_action->tna_library_name = $value->library->tna_lib_action;

                        $order_tna_actions[] = $order_action;
                    }
                }
                $order->tna_actions = array_chunk($order_tna_actions, 5);
                return $order;
            });

        } else {
            //
        }

        return $tna_data;
    }

    public function tnaTrafficLightReport(Request $request)
    {

        try {
            $input = collect($request->all());

            $template = TnaTemplate::with('libraries')->find($input['tna_template']);
            if ($input['tna_type'] == 'Style') {
                $tna_data = DB::table('mr_tna_action as mta')
                    ->selectRaw('mta.id,mta.tna_action_id,mta.tna_action_type,b.b_name,ms.stl_id,ms.mr_buyer_b_id,ms.stl_no,ms.bom_status,ms.costing_status')
                    ->join('mr_style as ms', 'mta.tna_action_id', '=', 'ms.stl_id')
                    ->join('mr_buyer as b', 'ms.mr_buyer_b_id', '=', 'b.b_id')
                    ->where('mta.tna_action_type', 1)
                    ->where('ms.mr_buyer_b_id', $input['tna_buyer'])
                    ->where('ms.stl_id', $input['stl_id'])
                    ->groupBy('mta.tna_action_id')
                    ->first();
                $style_tna_actions = [];
                if (!$template->libraries->isEmpty()) {
                    foreach ($template->libraries as $value) {
                        // dd($value);
                        $style_action = new stdClass;
                        $style_action->id = $value->id;
                        $style_tna_action = DB::table('mr_tna_action as mta')
                            ->selectRaw('mta.*,u.name as action_completed_by,u.associate_id')
                            ->leftJoin('users as u', 'mta.updated_by', '=', 'u.id')
                            ->where([
                                'mta.tna_action_type' => 1,
                                'mta.tna_action_id' => $tna_data->stl_id,
                                'mta.mr_tna_library_id' => $value->mr_tna_library_id,
                            ])
                            ->first();
                        $style_action->action_id = $style_tna_action ? $style_tna_action->id : '';
                        $style_action->stl_id = $tna_data->stl_id;
                        $style_action->stl_no = $tna_data->stl_no;
                        $style_action->tna_action_id = $style_tna_action ? $style_tna_action->tna_action_id : '';
                        $style_action->tna_action_type = $style_tna_action ? $style_tna_action->tna_action_type : '';
                        $style_action->library_id = $value->mr_tna_library_id;
                        $style_action->tna_library_name = $value->library->tna_lib_action;
                        $style_action->stage_date = '';
                        $style_action->action_date = $style_tna_action ? ($style_tna_action->tna_action_date ?? '') : '';
                        $style_action->new_date = $style_tna_action ? ($style_tna_action->new_date ?? '') : '';
                        $style_action->btn_type = $style_tna_action ? ($style_tna_action->tna_action_date ? 'btn-success' : 'btn-danger') : 'btn-danger';
                        $style_action->bg_color = $style_tna_action ? ($style_tna_action->tna_action_date ? 'bg-success' : 'bg-danger') : 'bg-danger';
                        $style_action->status = $style_tna_action ? ($style_tna_action->tna_action_date ? 'Done' : 'Not Done') : 'Not Done';
                        $style_action->action_completed_by = $style_tna_action ? $style_tna_action->action_completed_by : '';
                        $style_tna_actions[] = $style_action;
                    }
                }
                $tna_data->tna_actions = array_chunk($style_tna_actions, 5);
            } elseif ($input['tna_type'] == 'Order') {
                $tna_data = DB::table('mr_tna_action as mta')
                    ->selectRaw('mta.id,mta.tna_action_id,mta.tna_action_type,b.b_name,mo.order_id,mo.order_code,mo.mr_buyer_b_id,mo.order_delivery_date,mo.mr_style_stl_id,ms.stl_no,mo.bom_status,mo.costing_status')
                    ->join('mr_order_entry as mo', 'mta.tna_action_id', '=', 'mo.order_id')
                    ->join('mr_style as ms', 'mo.mr_style_stl_id', '=', 'ms.stl_id')
                    ->join('mr_buyer as b', 'mo.mr_buyer_b_id', '=', 'b.b_id')
                    ->where('mta.tna_action_type', 2)
                    ->where('ms.mr_buyer_b_id', $input['tna_buyer'])
                    ->where('mo.order_id', $input['order_id'])
                    ->groupBy('mta.tna_action_id')
                    ->first();
                $order_tna_actions = [];
                if (!$template->libraries->isEmpty()) {
                    foreach ($template->libraries as $value) {

                        $libray2 = DB::table('mr_tna_template_to_library')
                            ->select(['id', 'offset_day'])
                            ->where('mr_tna_template_id', $template->id)
                            ->where('id', '>', $value->id)
                            ->get();

                        $total_lead_days = $template->lead_days;

                        $begin_date = date('Y-m-d', strtotime('-' . $total_lead_days . ' day', strtotime($tna_data->order_delivery_date)));

                        $offset2 = $value->offset_day;

                        foreach ($libray2 as $lib2) {
                            $offset2 += $lib2->offset_day;
                        }

                        $order_action = new stdClass;
                        $order_action->id = $value->id;
                        $order_action->library_id = $value->mr_tna_library_id;
                        $order_action->offset2 = $offset2;
                        $order_action->stage_date = date('Y-m-d', strtotime('-' . $offset2 . ' day', strtotime($begin_date)));
                        $order_tna_action = DB::table('mr_tna_action as mta')
                            ->selectRaw('mta.*,u.name as action_completed_by,u.associate_id')
                            ->leftJoin('users as u', 'mta.updated_by', '=', 'u.id')
                            ->where([
                                'mta.tna_action_type' => 2,
                                'mta.tna_action_id' => $tna_data->order_id,
                                'mta.mr_tna_library_id' => $value->mr_tna_library_id,
                            ])
                            ->first();
                        $order_action->stl_id = $tna_data->mr_style_stl_id;
                        $order_action->order_id = $tna_data->order_id;
                        $order_action->stl_no = $tna_data->stl_no;
                        $order_action->order_code = $tna_data->order_code;
                        $order_action->action_id = $order_tna_action ? $order_tna_action->id : ''; //tna_action table primary key
                        $order_action->tna_action_id = $order_tna_action ? $order_tna_action->tna_action_id : ''; //primary key of style or order table
                        $order_action->tna_action_type = $order_tna_action ? $order_tna_action->tna_action_type : ''; //type style or order
                        $order_action->new_date = $order_tna_action ? $order_tna_action->new_date : '';
                        $order_action->action_data = $order_tna_action ? json_decode($order_tna_action->data) : '';
                        $order_action->action_status = $order_tna_action ? $order_tna_action->status : 0;
                        $order_action->action_status_text = $order_tna_action ? TNA_ACTION_STATUS[$order_tna_action->status] : '';
                        $order_action->action_completed_by = $order_tna_action ? $order_tna_action->action_completed_by : '';
                        if ($order_tna_action->tna_action_date) {
                            if ($order_tna_action->new_date) {
                                if (($order_tna_action->new_date > $order_tna_action->tna_action_date)) {
                                    $order_action->btn_type = 'btn-success';
                                    $order_action->bg_color = 'bg-success';
                                    $order_action->status = 'Done';
                                } else {
                                    $order_action->btn_type = 'btn-danger';
                                    $order_action->bg_color = 'bg-danger';
                                    $order_action->status = 'Late';
                                }
                            } else {
                                if (($order_action->stage_date > $order_tna_action->tna_action_date)) {
                                    $order_action->btn_type = 'btn-success';
                                    $order_action->bg_color = 'bg-success';
                                    $order_action->status = 'Done';
                                } else {
                                    $order_action->btn_type = 'btn-danger';
                                    $order_action->bg_color = 'bg-danger';
                                    $order_action->status = 'Late';
                                }
                            }

                            $order_action->action_date = $order_tna_action->tna_action_date;
                        } else {
                            if ($order_tna_action->new_date) {
                                if (($order_tna_action->new_date > date('Y-m-d'))) {
                                    $date1 = date_create($order_tna_action->new_date);
                                    $date2 = date_create(date('Y-m-d'));
                                    $diff = date_diff($date1, $date2);

                                    if ($diff->days < 3) {
                                        $order_action->btn_type = 'btn-warning';
                                        $order_action->bg_color = 'bg-warning';
                                        $order_action->status = 'Warning';
                                    } else {
                                        $order_action->btn_type = 'btn-secondary';
                                        $order_action->bg_color = 'bg-secondary';
                                        $order_action->status = '';
                                    }
                                } else {
                                    $order_action->btn_type = 'btn-danger';
                                    $order_action->bg_color = 'bg-danger';
                                    $order_action->status = 'Late';
                                }
                            } else {
                                if (($order_action->stage_date > date('Y-m-d'))) {
                                    $date1 = date_create($order_action->stage_date);
                                    $date2 = date_create(date('Y-m-d'));
                                    $diff = date_diff($date1, $date2);

                                    if ($diff->days < 3) {
                                        $order_action->btn_type = 'btn-warning';
                                        $order_action->bg_color = 'bg-warning';
                                        $order_action->status = 'Warning';
                                    } else {
                                        $order_action->btn_type = 'btn-secondary';
                                        $order_action->bg_color = 'bg-secondary';
                                        $order_action->status = '';
                                    }
                                } else {
                                    $order_action->btn_type = 'btn-danger';
                                    $order_action->bg_color = 'bg-danger';
                                    $order_action->status = 'Late';
                                }
                            }

                            $order_action->action_date = '';
                        }
                        $order_action->tna_library_name = $value->library->tna_lib_action;

                        $order_tna_actions[] = $order_action;
                    }
                }
                $tna_data->tna_actions = array_chunk($order_tna_actions, 5);

            } else {
                //
            }
            // dd($tna_data);
            return response()->json($tna_data);
        } catch (\Throwable $th) {
            return response()->json($th->getMessage());
        }
    }

    public function store_tna_action_data(Request $request)
    {
        DB::beginTransaction();
        try {
            $input = collect($request->data)->all();
            // dd($input);
            $status = ($input['complete_date'] && ($input['target_date'] > $input['complete_date'])) ? 1 : 4;
            if ($input['new_date']) {
                $status = 2; //Date Changed
            }
            $action_data = [];
            if (count($input['action_data'])) {
                foreach ($input['action_data'] as $key => $value) {
                    if ($value['action_key'] && $value['action_value']) {
                        $action_data[] = $value;
                    }
                }
            }
            $user_id = auth()->user()->id;
            $tna_action = MrTnaAction::find($input['action_id'])->update([
                'tna_action_date' => $input['complete_date'],
                'new_date' => $input['new_date'],
                'status' => $status,
                'data' => count($action_data) > 0 ? json_encode($action_data) : null,
                'updated_by' => $user_id,
                'updated_at' => date('Y-m-d H:i:s'),
            ]);
            if ($tna_action) {
                TnaActionHistory::create([
                    'mr_tna_action_id' => $input['action_id'],
                    'tna_action_date' => $input['complete_date'],
                    'comment' => $input['comment'],
                    'temp_data' => count($action_data) > 0 ? json_encode($action_data) : null,
                    'action_status' => $status ?? 0,
                    'created_by' => $user_id,
                    'created_at' => date('Y-m-d H:i:s'),
                ]);
                $output = ['status' => 'success', 'msg' => 'Data Saved Successfully'];
                DB::commit();
            } else {
                $output = ['status' => 'success', 'msg' => 'Failed To Save Data'];
            }
        } catch (\Throwable $th) {
            DB::rollback();
            $output = ['status' => 'success', 'msg' => $th->getMessage()];

        }
        return response()->json($output);
    }

    public function getDependentDataList(Request $request)
    {
        $data = [];
        if ($request->type == 'buyer') {
            $data['brands'] = Brand::getBuyerWiseBrand($request->buyer);
        }
        if ($request->type == 'product_type') {
            $data['garment_types'] = GarmentsType::getProductTypeWiseGarmentTypeList($request->product_type);
        }
        if ($request->type == 'buyer' || $request->type == 'brand' || $request->type == 'product_type' || $request->type == 'garment_type') {

            if ($request->report_type == 'production_status') {
                $query = DB::table('production_infos')
                    ->leftJoin('mr_buyer', 'production_infos.buyer', '=', 'mr_buyer.b_name')
                    ->select('style as stl_id', 'style as stl_no');
                if (is_array($request->buyer) && count($request->buyer) > 0) {
                    $query->whereIn('mr_buyer.b_id', $request->buyer);
                }
                $data['styles'] = $query->distinct()->get();
            } else {
                $data['styles'] = Style::getDynamicFieldWiseStyleList(['buyer' => $request->buyer ?? '', 'brand' => $request->brand ?? '', 'product_type' => $request->product_type ?? '', 'garment_type' => $request->garment_type ?? '']);
            }

        }

        if ($request->type == 'buyer' || $request->type == 'brand' || $request->type == 'style') {
            if ($request->report_type == 'production_status') {
                $query = DB::table('production_infos')
                    ->leftJoin('mr_buyer', 'production_infos.buyer', '=', 'mr_buyer.b_name')
                    ->leftJoin('mr_style', 'production_infos.style', '=', 'mr_style.stl_no')
                    ->select('mbm_order as order_id', 'mbm_order as order_code');
                if (is_array($request->buyer) && count($request->buyer) > 0) {
                    $query->whereIn('mr_buyer.b_id', $request->buyer);
                }
                if (is_array($request->style) && count($request->style) > 0) {
                    $query->whereIn('production_infos.style', $request->style);
                }
                $data['orders'] = $query->distinct()->get();
            } else {

                $data['orders'] = OrderEntry::getDynamicFieldWiseOrderList(['buyer' => $request->buyer ?? '', 'brand' => $request->brand ?? '', 'style' => $request->style ?? '']);
            }
        }

        return response()->json($data);
    }

    public function sampleReport($input)
    {

        $data = [];
        $getSample = DB::table('mr_sample_requisition as a')
            ->join('mr_buyer as b', 'a.buyer', 'b.b_id')
            ->leftJoin('mr_sample_type as c', 'a.sample_type', 'c.sample_id')
            ->join('mr_style as d', 'a.style', 'd.stl_id')
            ->join('mr_product_type as e', 'a.product_type', 'e.prd_type_id')
            ->join('mr_garment_type as f', 'a.garment_type', 'f.gmt_id')
            ->where('a.tracking_status', 1)
            ->where('a.deleted_at', null)
            ->orderBy('a.req_id', 'desc')
            ->when(isset($input['style']), function ($query) use ($input) {
                return $query->whereIn('a.style', $input['style']);
            })
            ->select('b.b_name as buyer', 'd.stl_no as style', 'e.prd_type_name as product', 'f.gmt_name as garment_description', 'a.color as color', 'c.sample_name as sample_type', 'a.quantity as quantity', 'a.requisition_date as requisition_date', 'a.send_date as sample_delevary_date', 'a.req_id as req_id', 'a.tracking_status as tracking_status', 'a.sample_types as types')
            ->get();

        $development_data = DB::table('mr_sample_tracking_development_status_history')
            ->get();
        $development_data = collect($development_data);

        $bulk_data = DB::table('mr_sample_tracking_bulk_status_history as a')
            ->leftJoin('mr_sample_type as b', 'a.sample_id', 'b.sample_id')
            ->select('a.*', 'b.sample_name')
            ->get();
        $bulk_data = collect($bulk_data);

        $getSample->map(function ($q, $key) use ($bulk_data, $development_data) {
            $p = [];
            $q->types = $q->types ?? '1';
            if ($q->types == '2' || $q->types == '3') {
                $material_status = 'Material Status';
                $production_status = 'Production Status';
                $dispatch_buyer = 'Dispatch to Buyer';
                $send_test = 'Send to Test';
                $test_status = 'Test Status';
                $buyer_status = 'Buyer Status';
                $p[$material_status] = $development_data->where('req_id', $q->req_id)->where('role', 1) ?? null;
                $p[$production_status] = $development_data->where('req_id', $q->req_id)->where('role', 2) ?? null;
                $p[$dispatch_buyer] = $development_data->where('req_id', $q->req_id)->where('role', 3) ?? null;
                $p[$send_test] = $development_data->where('req_id', $q->req_id)->where('role', 4) ?? null;
                $p[$test_status] = $development_data->where('req_id', $q->req_id)->where('role', 5) ?? null;
                $p[$buyer_status] = $development_data->where('req_id', $q->req_id)->where('role', 6) ?? null;
            }
            if ($q->types == '1' || $q->types == '3') {
                $bulk_o = $bulk_data->where('req_id', $q->req_id)->where('role', 2)->groupBy('sample_name') ?? null;
                $production_status = 'Production Status';
                $p[$production_status] = $bulk_data->where('req_id', $q->req_id)->where('role', 1) ?? null;
                if (isset($bulk_o)) {
                    foreach ($bulk_o as $key => $item) {
                        $p[$key] = $item;
                    }
                }
            }
            $q->sample = collect($p);
            return $q;
        });
        $data = $getSample;
        return $data;
    }
    public function bomMonitoringReport($input)
    {

        $data = [];
        if ($input['monitoring_type'] == "ORDER") {

            $buyer = buyer_by_id();
            $item = item_by_id();

            $order_query = DB::table('mr_order_entry as a')
            ->leftJoin('mr_style as b', 'a.mr_style_stl_id', 'b.stl_id')
            ->select('a.order_id', 'a.order_code', 'a.order_qty', 'a.mr_buyer_b_id', 'b.stl_no');
            if (isset($input['orders'])) {
                $order_query->whereIn('a.order_id', $input['orders']);
            }
            if (isset($input['date_type']) && $input['date_type'] == "year" && isset($input['year'])) {
                $order_query->where('a.order_year', $input['year']);
            }
            if (isset($input['date_type']) && $input['date_type'] == "month" && isset($input['year_month'])) {
                $year_month = explode('-', $input['year_month']);
                $year = $year_month[0];
                $month = $year_month[1];
                $order_query->where('a.order_month', $month)->where('a.order_year', $year);
            }
            if (isset($input['date_type']) && $input['date_type'] == "range" && isset($input['from_date']) && isset($input['to_date'])) {
                $from_date = date('Y-m-d', strtotime($input['from_date']));
                $to_date = date('Y-m-d', strtotime($input['to_date']));
                $order_query->whereBetween('a.order_delivery_date', [$from_date, $to_date]);
            }
            $order = $order_query->get();
            $ord_bom_cost_bk = DB::table('mr_order_bom_costing_booking')->select('mr_cat_item_id', 'order_id', 'uom', 'id as bom_cost_bk_id', 'consumption', 'extra_percent', 'garments_qty', 'precost_req_qty', 'precost_unit_price', 'precost_value')->whereIn('order_id', $order->pluck('order_id'))->orderBy('mr_material_category_mcat_id', 'asc')->get()->groupBy('order_id');

            $pi_details = DB::table('cm_pi_details')->select('mr_order_bom_costing_booking_id as bom_cost_bk_id', 'consumption as pi_consumption', 'pi_qty')->whereIn('order_id', $order->pluck('order_id'))->get()->groupBy('bom_cost_bk_id');

            $st_inventory = DB::table('mbm_store_inventory.st_inventory')->select('gate_in_details_id', 'qty')->whereIn('order_id', $order->pluck('order_id'))->get();
            $gate_in_details = DB::table('mbm_store_inventory.gate_in_details as a')->leftJoin('cm_pi_details as b', 'a.cm_pi_details_id', 'b.id')->select('a.id as gate_in_details_id', 'b.mr_order_bom_costing_booking_id as bom_cost_bk_id')->whereIn('a.id', $st_inventory->pluck('gate_in_details_id')->unique())->get()->keyBy('gate_in_details_id');
            collect($st_inventory)->map(function ($q) use($gate_in_details){
                $q->bom_cost_bk_id = $gate_in_details[$q->gate_in_details_id]->bom_cost_bk_id ?? null;
                return $q;
            });
            $st_inventory = $st_inventory->groupBy('bom_cost_bk_id');

            collect($order)->map(function ($q) use ($buyer, $item, $ord_bom_cost_bk, $pi_details, $st_inventory) {
                $q->buyer = $buyer[$q->mr_buyer_b_id]->b_shortname ?? null;
                $q->ord_bom_cost_bk = $ord_bom_cost_bk[$q->order_id] ?? null;

                collect($q->ord_bom_cost_bk)->map(function ($p) use ($item, $pi_details, $st_inventory) {
                    $p->item_name = $item[$p->mr_cat_item_id]->item_name ?? null;
                    $p->pi_consumption = isset($pi_details[$p->bom_cost_bk_id]) ? $pi_details[$p->bom_cost_bk_id]->avg('pi_consumption') : null;
                    $p->pi_qty = isset($pi_details[$p->bom_cost_bk_id]) ? $pi_details[$p->bom_cost_bk_id]->sum('pi_qty') : null;
                    $p->received_qty = isset($st_inventory[$p->bom_cost_bk_id])? $st_inventory[$p->bom_cost_bk_id]->sum('qty'): null;
                    $p->remaining_qty = $p->pi_qty - $p->received_qty;
                    return $p;
                });

                return $q;
            });

            $data = $order;
        }

        return $data;
    }

    public function bomMonitoringDetailReport($input)
    {
        $data = [];
        $buyer = buyer_by_id();
        $item = item_by_id();

        $orderQuery = DB::table('mr_order_entry as a')
            ->leftJoin('mr_style as b', 'a.mr_style_stl_id', '=', 'b.stl_id')
            ->leftJoin('hr_unit as c', 'a.unit_id', '=', 'c.hr_unit_id')
            ->where('a.order_qty', '>', 0)
            ->select('a.order_id', 'a.order_code', 'a.order_qty', 'a.mr_buyer_b_id', 'a.order_delivery_date', 'a.pcd', 'b.stl_no', 'c.hr_unit_short_name')
            ->when(isset($input['style']) && count($input['style']) > 0, function ($q) use ($input) {
                $q->whereIn('b.stl_id', $input['style']);
            })
            ->when(isset($input['order']) && $input['order'] != '', function ($q) use ($input) {
                $q->where('a.order_id', $input['order']);
            })
            ->when(isset($input['from_date']) && isset($input['to_date']), function ($q) use ($input) {
                $fromDate = date('Y-m-d', strtotime($input['from_date']));
                $toDate = date('Y-m-d', strtotime($input['to_date']));
                $q->whereBetween('a.pcd', [$fromDate, $toDate]);
            })
            ->when(isset($input['unit']) && count($input['unit']) > 0, function ($q) use ($input) {
                $q->whereIn('c.hr_unit_short_name', $input['unit']);
            })
            ->when(isset($input['buyer']) && count($input['buyer']) > 0, function ($q) use ($input) {
                $q->whereIn('a.mr_buyer_b_id', $input['buyer']);
            });

        $order = $orderQuery->get();
        // Fetching order IDs
        $ordIds = $order->pluck('order_id')->unique()->toArray();

        // Fetching ord_bom_cost_bk data
        $ord_bom_cost_bk = DB::table('mr_order_bom_costing_booking')
            ->select('mr_cat_item_id', 'order_id', 'uom', 'id as bom_cost_bk_id', 'consumption', 'extra_percent', 'garments_qty', 'precost_req_qty', 'precost_unit_price', 'precost_value', DB::raw('CASE WHEN mr_material_category_mcat_id = "1" THEN "Fab" ELSE "Trims" END as main_item'), DB::raw('FORMAT(((consumption / 100) * extra_percent) + consumption, 4) as unit_consumption'), 'mr_material_category_mcat_id as cat_id')
            ->whereIn('order_id', $ordIds)
            ->orderBy('mr_material_category_mcat_id', 'asc')
            ->get()
            ->groupBy('order_id');

        // Fetching booking_details data
        $booking_details = DB::table('mr_booking')
            ->select('mr_order_bom_costing_booking_id as bom_cost_bk_id', 'booking_consumption', 'mr_booking_id', 'booking_qty')
            ->whereIn('order_id', $ordIds)
            ->get()
            ->groupBy('bom_cost_bk_id');

        // Fetching pi_details and related data
        $pi_dtl = DB::table('cm_pi_details as cd')
            ->leftJoin('cm_pi_master as cm', 'cd.pi_id', 'cm.id')
            ->select('cd.pi_id', 'cd.mr_order_bom_costing_booking_id as bom_cost_bk_id', 'cd.consumption as pi_consumption', 'cd.pi_qty', 'cd.pi_value', 'cm.btb_status', 'cd.pi_unit_price', 'cd.id as pi_details_id', 'cm.contract_id', 'cm.mr_supplier_sup_id', 'cm.pi_no', 'cm.pi_date')
            ->whereIn('cd.order_id', $ordIds)
            ->get();

        // dd($pi_dtl);
        // Extracting relevant IDs for subsequent queries
        $piIds = $pi_dtl->pluck('pi_id')->toArray();
        $contractIds = $pi_dtl->pluck('contract_id')->unique()->toArray();
        $pi_details = $pi_dtl->groupBy('bom_cost_bk_id');
        // Fetching related contract data
        $sales_contract = DB::table('cm_sales_contract as cs')
            ->select('cs.id', 'cs.lc_contract_no', 'cf.file_no')
            ->leftJoin('cm_file as cf', 'cs.file_no_id', 'cf.id')
            ->whereIn('cs.id', $contractIds)
            ->get()
            ->keyBy('id');

        // Fetching consignment data
        $consignment = DB::table('mbmcomm.import_child as ic')
            ->select('ic.cm_pi_master_id', 'bm.lc_number', 'bm.lc_date', 'bm.total_amend_amount', 'im.transp_doc_no1 as bl_no', 'im.transp_doc_date as etd_date', 'im.eta_ctg as eta_date')
            ->leftJoin('mbmcomm.import_master as im', 'ic.import_id', 'im.id')
            ->leftJoin('mbmcomm.btb_master as bm', 'im.btb_master_id', 'bm.id')
            ->whereIn('ic.cm_pi_master_id', $piIds)
            ->get()
            ->keyBy('cm_pi_master_id');

        // Fetching consignment item-wise data
        $consingItemWise = DB::table('mbmcomm.import_child_item_details as icid')
            ->select('icid.cm_pi_master_id', 'icid.cm_pi_details_id', DB::raw('SUM(icid.qty) AS qty'), DB::raw('SUM(icid.imp_value) AS value'))
            ->whereIn('icid.cm_pi_master_id', $piIds)
            ->groupBy('cm_pi_details_id')
            ->get()
            ->keyBy('cm_pi_details_id');

        // Fetching st_inventory data
        $st_inventory_records = DB::table('mbm_store_inventory.st_stocks')
            ->select('order_id', 'item_id', DB::raw('SUM(receive_qty) as receive_qty'), DB::raw('SUM(qty) as inventory_qty'), DB::raw('SUM(stock) as stock_qty'), DB::raw('SUM(leftover_qty) as leftover_stock'), DB::raw('SUM(issued_qty) as issue_qty'), DB::raw('MAX(approved_consumption) as issue_consumption'))
            ->whereIn('order_id', $ordIds)
            ->groupBy('order_id', 'item_id')
            ->get();

        // Fetching st_return data
        /*$st_return = DB::table('mbm_store_inventory.st_return_details')
            ->select('order_id', 'item_id', DB::raw('SUM(stock_qty) as stock_qty'), DB::raw('SUM(leftover_qty) as leftover_qty'), DB::raw("CONCAT_WS('-', order_id, item_id) as item_key"))
            ->whereIn('order_id', $ordIds)
            ->groupBy('order_id', 'item_id')
            ->get()
            ->keyBy('item_key');*/
        $st_return = [];
        // Transforming the records into a keyed array
        $st_inventory = [];

        foreach ($st_inventory_records as $record) {
            $key = $record->order_id . '-' . $record->item_id;
            $st_inventory[$key] = [
                'order_id' => $record->order_id,
                'item_id' => $record->item_id,
                'receive_qty' => $record->receive_qty,
                'stock_qty' => $record->stock_qty,
                'leftover_qty' => $record->leftover_stock,
                'inventory_qty' => $record->inventory_qty,
                'issue_consumption' => $record->issue_consumption,
                'issue_qty' => $record->issue_qty,
                'return_stock_qty' => $st_return[$key]->stock_qty??0,
                'return_leftover_qty' => $st_return[$key]->leftover_qty??0,
            ];
        }

        // Fetching the fabric inventory data for orders
        $fabInv = DB::table('mbm_store_inventory.st_inspection_fabric as f')
            ->select('f.order_id', 'gid.mr_cat_item_id as item_id', 'gid.created_at', 'gid.mr_order_bom_costing_booking_id as obcb_id', DB::raw('SUM(CASE WHEN f.act_yds > 0 THEN f.act_yds ELSE f.inv_yds END) as act_yds'), DB::raw('SUM(inv.qty) as bin_qty'))
            ->leftJoin('mbm_store_inventory.gate_in_details as gid', 'f.gi_child_id', 'gid.id')
            ->leftJoin('mbm_store_inventory.st_inventory as inv', 'inv.roll', '=', 'f.roll_no')
            // ->whereNull('inv.qty')
            ->whereIn('f.order_id', $ordIds)
            ->groupBy('gid.mr_order_bom_costing_booking_id')
            ->get()
            ->keyBy('obcb_id');
        // Fetching the trims inventory data for orders trimsInv
        $trimsDetails = DB::table('mbm_store_inventory.st_accessories_details as f')
            ->select('f.order_id', 'gid.mr_cat_item_id as item_id', 'gid.created_at', 'gid.mr_order_bom_costing_booking_id as obcb_id', DB::raw('SUM(CASE WHEN f.qty > 0 THEN f.qty ELSE f.receive_qty END) as act_yds'))
            ->leftJoin('mbm_store_inventory.gate_in_details as gid', 'f.gate_in_details_id', 'gid.id')
            ->whereIn('f.order_id', $ordIds)
            ->groupBy('gid.mr_order_bom_costing_booking_id')
            ->get()
            ->keyBy('obcb_id');
        $trimsInv = DB::table('mbm_store_inventory.st_inventory as f')
            ->select('f.order_id', 'f.item_id', 'gid.mr_order_bom_costing_booking_id as obcb_id', DB::raw('SUM(f.qty) as bin_qty'))
            ->leftJoin('mbm_store_inventory.gate_in_details as gid', 'f.gate_in_details_id', 'gid.id')
            ->whereIn('f.order_id', $ordIds)
            ->groupBy('gid.mr_order_bom_costing_booking_id')
            ->get()
            ->keyBy('obcb_id');
        // Fetching buyer, supplier and item data
        $buyer = buyer_by_id();
        $item = item_by_id();
        $supplier = supplier_by_id();
        // dd($pi_details);
        // Processing each order
        collect($order)->each(function ($q) use ($buyer, $item, $ord_bom_cost_bk, $booking_details, $pi_details, $consignment, $consingItemWise, $st_inventory, $sales_contract, $supplier, $fabInv, $trimsInv, $trimsDetails) {
            // Adding buyer information to the order
            $q->buyer = $buyer[$q->mr_buyer_b_id]->b_shortname ?? null;

            // Adding order BOM cost breakdown
            $q->ord_bom_cost_bk = isset($ord_bom_cost_bk[$q->order_id]) ? $ord_bom_cost_bk[$q->order_id]->groupBy('main_item') : null;

            // Processing each BOM cost breakdown item
            collect($q->ord_bom_cost_bk)->each(function ($z, $key) use ($item, $booking_details, $pi_details, $consignment, $consingItemWise, $st_inventory, $sales_contract, $supplier, $q, $fabInv, $trimsInv, $trimsDetails) {
                collect($z)->each(function ($p) use ($item, $booking_details, $pi_details, $consignment, $consingItemWise, $st_inventory, $sales_contract, $supplier, $q, $fabInv, $trimsInv, $trimsDetails) {
                    // Adding item name to the BOM cost breakdown item
                    $p->item_name = $item[$p->mr_cat_item_id]->item_name ?? null;

                    $p->unit_consumption = number_format($p->unit_consumption, 4, '.', '');
                    $p->pi_id = isset($pi_details[$p->bom_cost_bk_id]) ? $pi_details[$p->bom_cost_bk_id][0]->pi_id : null;
                    $p->pi_consumption = isset($pi_details[$p->bom_cost_bk_id]) ? $pi_details[$p->bom_cost_bk_id]->avg('pi_consumption') : null;
                    $p->pi_price = isset($pi_details[$p->bom_cost_bk_id]) ? $pi_details[$p->bom_cost_bk_id]->avg('pi_unit_price') : null;
                    $p->pi_details_id = isset($pi_details[$p->bom_cost_bk_id]) ? $pi_details[$p->bom_cost_bk_id]->pluck('pi_details_id')->first():'';
                    $supplier_id = isset($pi_details[$p->bom_cost_bk_id]) ? $pi_details[$p->bom_cost_bk_id]->pluck('mr_supplier_sup_id')->first():'';
                    $p->pi_no = isset($pi_details[$p->bom_cost_bk_id]) ? $pi_details[$p->bom_cost_bk_id]->pluck('pi_no')->first():'';
                    $p->pi_date = isset($pi_details[$p->bom_cost_bk_id]) ? $pi_details[$p->bom_cost_bk_id]->pluck('pi_date')->first():'';
                    $p->supplier_no = $supplier_id != ''?$supplier[$supplier_id]->sup_name:'';
                    $contract_id = isset($pi_details[$p->bom_cost_bk_id]) ? $pi_details[$p->bom_cost_bk_id]->pluck('contract_id')->first():'';
                    if($contract_id != ''){
                        $p->contract_no = $sales_contract[$contract_id]->lc_contract_no??'';
                        $p->file_no = $sales_contract[$contract_id]->file_no??'';
                    }else{
                        $p->contract_no = '';
                        $p->file_no = '';
                    }
                    $p->pi_qty = isset($pi_details[$p->bom_cost_bk_id]) ? $pi_details[$p->bom_cost_bk_id]->sum('pi_qty') : 0;
                    $p->pi_value = isset($pi_details[$p->bom_cost_bk_id]) ? $pi_details[$p->bom_cost_bk_id]->sum('pi_value') : 0;
                    $p->pi_status = isset($pi_details[$p->bom_cost_bk_id]) ? '1' : '0';

                    $p->booking_consumption = isset($booking_details[$p->bom_cost_bk_id]) ? $booking_details[$p->bom_cost_bk_id]->avg('booking_consumption') : null;
                    $p->booking_no = isset($booking_details[$p->bom_cost_bk_id]) ? $booking_details[$p->bom_cost_bk_id]->pluck('mr_booking_id')->first() : null;
                    $p->booking_qty = isset($booking_details[$p->bom_cost_bk_id]) ? $booking_details[$p->bom_cost_bk_id]->sum('booking_qty') : 0;
                    $p->booking_status = isset($booking_details[$p->bom_cost_bk_id]) ? '1': '0';

                    $p->btb_status = isset($pi_details[$p->bom_cost_bk_id]) ? $pi_details[$p->bom_cost_bk_id][0]->btb_status : '0';
                    $p->consignment_status = isset($pi_details[$p->bom_cost_bk_id]) && isset($consignment[$p->pi_id]) ? '1' : '0';
                    $p->consignment_qty = $consingItemWise[$p->pi_details_id]->qty??0;
                    $p->consignment_value = $consingItemWise[$p->pi_details_id]->value??0;
                    $p->lc_no = $consignment[$p->pi_id]->lc_number??'';
                    $p->btb_date = $consignment[$p->pi_id]->lc_date??'';
                    $p->lc_value = $consignment[$p->pi_id]->total_amend_amount??0;
                    $p->bl_no = $consignment[$p->pi_id]->bl_no??0;
                    $p->eta_date = $consignment[$p->pi_id]->eta_date??null;
                    $p->etd_date = $consignment[$p->pi_id]->etd_date??null;

                    if($p->cat_id == 1){
                        $actYds = $fabInv[$p->bom_cost_bk_id]->act_yds??0;
                        $binYds = $fabInv[$p->bom_cost_bk_id]->bin_qty??0;
                        $gateInDate = $fabInv[$p->bom_cost_bk_id]->created_at??null;
                    }else{
                        $actYds = $trimsDetails[$p->bom_cost_bk_id]->act_yds??0;
                        $binYds = $trimsInv[$p->bom_cost_bk_id]->bin_qty??0;
                        $gateInDate = $trimsInv[$p->bom_cost_bk_id]->created_at??null;
                    }
                    // $p->received_status = isset($st_inventory[$q->order_id.'-'.$p->mr_cat_item_id]) ? '1' : '0';
                    $p->received_status = $actYds > 0 ? '1' : '0';
                    $p->incomplete_qty = $actYds-$binYds;
                    $p->gate_in_date = $gateInDate != null?date('Y-m-d', strtotime($gateInDate)):null;
                    $receiveQty = isset($st_inventory[$q->order_id.'-'.$p->mr_cat_item_id]) && isset($st_inventory[$q->order_id.'-'.$p->mr_cat_item_id]['receive_qty'])?$st_inventory[$q->order_id.'-'.$p->mr_cat_item_id]['receive_qty']:0;
                    $p->received_qty = $receiveQty+$p->incomplete_qty;
                    $p->gate_in_qty = round($actYds);
                    $p->inventory_qty = isset($st_inventory[$q->order_id.'-'.$p->mr_cat_item_id]) && isset($st_inventory[$q->order_id.'-'.$p->mr_cat_item_id]['inventory_qty'])?round($st_inventory[$q->order_id.'-'.$p->mr_cat_item_id]['inventory_qty']):0;
                    $p->issue_consumption = isset($st_inventory[$q->order_id.'-'.$p->mr_cat_item_id]) && isset($st_inventory[$q->order_id.'-'.$p->mr_cat_item_id]['leftover_qty'])?$st_inventory[$q->order_id.'-'.$p->mr_cat_item_id]['issue_consumption']:0;
                    $p->leftover_qty = isset($st_inventory[$q->order_id.'-'.$p->mr_cat_item_id]) && isset($st_inventory[$q->order_id.'-'.$p->mr_cat_item_id]['leftover_qty'])?round($st_inventory[$q->order_id.'-'.$p->mr_cat_item_id]['leftover_qty']):0;
                    $p->stock_qty = isset($st_inventory[$q->order_id.'-'.$p->mr_cat_item_id]) && isset($st_inventory[$q->order_id.'-'.$p->mr_cat_item_id]['stock_qty'])?round($st_inventory[$q->order_id.'-'.$p->mr_cat_item_id]['stock_qty']):0;
                    $p->issue_qty = isset($st_inventory[$q->order_id.'-'.$p->mr_cat_item_id]) && isset($st_inventory[$q->order_id.'-'.$p->mr_cat_item_id]['issue_qty'])?round($st_inventory[$q->order_id.'-'.$p->mr_cat_item_id]['issue_qty']):0;
                    $p->return_stock_qty = isset($st_inventory[$q->order_id.'-'.$p->mr_cat_item_id]) && isset($st_inventory[$q->order_id.'-'.$p->mr_cat_item_id]['return_stock_qty'])?round($st_inventory[$q->order_id.'-'.$p->mr_cat_item_id]['return_stock_qty']):0;
                    $p->return_leftover_qty = isset($st_inventory[$q->order_id.'-'.$p->mr_cat_item_id]) && isset($st_inventory[$q->order_id.'-'.$p->mr_cat_item_id]['return_leftover_qty'])?round($st_inventory[$q->order_id.'-'.$p->mr_cat_item_id]['return_leftover_qty']):0;
                    if($p->received_qty > 0 && $p->pi_qty > 0){
                        $p->receive_percentage = number_format(($p->received_qty / $p->pi_qty) * 100, 2, '.', '');
                    }else{
                        $p->receive_percentage = 0;
                    }
                    return $p;
                });
            });

            return $q;
        });

        $data = $order;
        // dd($data);
        return $data;
    }

    public function productionCountReport($input='')
    {
        $data['type'] = 'success';
        // dd($input);
        try {

            $prodPo = DB::table('mr_purchase_order as a')
                ->select('b.order_code as order_no', 'a.po_no', 'b.unit_id', 'b.mr_buyer_b_id as b_id','b.order_id', 'a.po_id', 'a.po_ex_fty', 'b.order_delivery_date', 'a.po_qty', 'b.order_qty','a.clr_id', 'a.wash_receive_qty as wash_in', 'a.wash_delivery_qty as po_wash',
                    DB::raw("(SELECT SUM(dp.prod_qty) FROM daily_productions as dp WHERE dp.po_id = a.po_id AND dp.status = 'Out' AND dp.mr_operation_type_id = '1') as po_cutting"),
                    DB::raw("(SELECT SUM(dp.prod_qty) FROM daily_productions as dp WHERE dp.po_id = a.po_id AND dp.status = 'In' AND dp.mr_operation_type_id = '2') as sewing_in"),
                    DB::raw("(SELECT SUM(dp.prod_qty) FROM daily_productions as dp WHERE dp.po_id = a.po_id AND dp.status = 'Out' AND dp.mr_operation_type_id = '2') as po_sewing"),
                    // DB::raw("(SELECT SUM(dp.prod_qty - dp.rewash_qty) FROM daily_productions as dp WHERE dp.po_id = a.po_id AND dp.status = 'In' AND dp.mr_operation_type_id = '9' AND dp.wash_send_unit_id NOT IN ('17', '8')) as wash_in"),
                    // DB::raw("(SELECT SUM(dp.prod_qty - dp.rewash_qty) FROM daily_productions as dp WHERE dp.po_id = a.po_id AND dp.status = 'Out' AND dp.mr_operation_type_id = '9' AND dp.wash_send_unit_id NOT IN ('17', '8')) as po_wash"),
                    DB::raw("(SELECT SUM(dp.prod_qty) FROM daily_productions as dp WHERE dp.po_id = a.po_id AND dp.status = 'Out' AND dp.mr_operation_type_id = '3') as po_finishing"),
                    DB::raw("(SELECT SUM(dp.prod_qty) FROM daily_productions as dp WHERE dp.po_id = a.po_id AND dp.status = 'In' AND dp.mr_operation_type_id = '3') as finishing_in"),
                    DB::raw("(SELECT SUM(dp.packing_qty) FROM mbm_production.pr_po_packing as dp WHERE dp.po_id = a.po_id AND dp.lock_status = '1') as po_packing"),
                    DB::raw("(SELECT DATE_FORMAT(dp.packing_date,'%Y-%m-%d') FROM mbm_production.pr_po_packing as dp WHERE dp.po_id = a.po_id AND dp.lock_status = '1' ORDER BY dp.id ASC LIMIT 1) as po_packing_date"),
                    DB::raw("(SELECT SUM(dp.shift_qty) FROM mbm_production.pr_challan_child as dp WHERE dp.po_id = a.po_id) as po_ship_qty"),
                )
                ->join('mr_order_entry as b', 'a.mr_order_entry_order_id', 'b.order_id')
                // ->join('mr_style as c', 'b.mr_style_stl_id', 'c.stl_id')
                ->whereNotNull('a.po_no')
                ->whereNotNull('a.po_qty')
                ->when(isset($input['order']) && $input['order'] != '', function ($q) use ($input) {
                    $q->where('b.order_id', $input['order']);
                })
                ->groupBy('a.po_id')
                ->get();
            $colors = material_color_by_id();
            $order_data = collect($prodPo)->first();
            $order = (object)[];
            $order->order_no =  $order_data->order_no;
            $order->order_delivery_date =  $order_data->order_delivery_date;
            $order->order_qty =  $order_data->order_qty;
            $order->po_list =  collect($prodPo)->map(function($p)use($colors){
                $p->before_one_day = date('Y-m-d',strtotime($p->po_ex_fty.' -1 day'));
                // $p->before_three_day = date('Y-m-d',strtotime($p->po_ex_fty.' -3 day'));
                $p->bg_color = '';
                $p->clr_name = Str::limit($colors[$p->clr_id]->clr_name, 10)??'';
                $p->full_clr_name = $colors[$p->clr_id]->clr_name??'';
                $p->cutting_wip = $p->po_cutting - $p->sewing_in;
                $p->sewing_wip = $p->sewing_in - $p->po_sewing;
                $p->wash_wip = $p->wash_in - $p->po_wash;
                $p->finishing_wip = $p->finishing_in - $p->po_finishing;
                $p->bg_color = '';
                return $p;
            })->values();
            $order->po_qty =  collect($prodPo)->sum('po_qty');
            $order->order_cutting =  collect($prodPo)->sum('po_cutting');
            $order->sewing_in =  collect($prodPo)->sum('sewing_in');
            $order->cutting_wip = $order->order_cutting - $order->sewing_in;
            $order->order_sewing =  collect($prodPo)->sum('po_sewing');
            $order->sewing_wip = $order->sewing_in - $order->order_sewing;
            $order->wash_in =  collect($prodPo)->sum('wash_in');
            $order->order_wash =  collect($prodPo)->sum('po_wash');
            $order->wash_wip = $order->wash_in - $order->order_wash;
            $order->finishing_in =  collect($prodPo)->sum('finishing_in');
            $order->order_finishing =  collect($prodPo)->sum('po_finishing');
            $order->finishing_wip = $order->finishing_in - $order->order_finishing;
            $order->order_packing =  collect($prodPo)->sum('po_packing');
            $order->order_ship_qty =  collect($prodPo)->sum('po_ship_qty');
            $order->rows =  collect($prodPo)->count();
            $order->bg_color = $order->order_ship_qty < collect($prodPo)->sum('po_qty')  ? 'background:#d9f1f7;' : '';
            $order->cut_to_ship_percent = 0;
            $order->ord_to_ship_percent = 0;
            if($order->order_ship_qty > 0 && $order->order_qty > 0){
                $order->ord_to_ship_percent = number_format((float)($order->order_ship_qty / $order->order_qty)*100, 2, '.', '');
            }
            if($order->order_ship_qty > 0 && $order->order_cutting > 0){
                $order->cut_to_ship_percent = number_format((float)($order->order_ship_qty / $order->order_cutting)*100, 2, '.', '');
            }

            $data['data'] = $order;
        } catch (\Exception $e) {
            $data['type'] = 'error';
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }

    public function defectProductReport($input='')
    {
        $data = new stdClass;
        $data->type = 'success';

        try {
            // dd($data);
        } catch (\Exception $e) {
            $data->type = 'error';
            $data->message = $e->getMessage();
        }
        return response()->json($data);
    }

    public function capacity_utilization_order_details_report_data(Request $request)
    {
        $data = new stdClass;
        $data->type = 'success';

        try {

            $input = $request->all();
            // dd($input);
            // if(isset($input['month_year'])){
            //     unset($input['columns'][0], $input['columns'][5]);
            // }
            $unit = [];
            $units = unit_by_id();
            if ($request->has('unit') && !empty($request->unit)) {
                if(is_array($request->unit)){
                    $unit = $request->unit;
                }else{
                    $unit[] = $request->unit;
                }
                // if (in_array('CEIL', $unit)) {
                //     array_push($unit, 'CEG');
                // }
                // if ($request->unit == 'CEIL') {
                //     array_push($unit, 'CEG');
                // }
                $unitData = $units->whereIn('hr_unit_short_name', $unit)->pluck('hr_unit_short_name', 'hr_unit_id')->all();
                $unitIds = array_keys($unitData);
            }

            $buyer_id = isset($request->buyer) ? $request->buyer : [];

            $month_year = $request->month_year ?? '';
            if(isset($request->from_month) && $request->from_month != null){
                $from_date = date('Y-m-01', strtotime($request->from_month.'-01'));
                $to_date = date('Y-m-t', strtotime($request->to_month.'-01'));
            }else{
                $from_date = date('Y-m-01');
                $to_date = date('Y-m-t', strtotime('+5 months'));
            }
            // dd($from_date,$to_date);
            $months = [];
            $years = [];
            $order_months = [];
            $order_years = [];

            $erpMonYear = [];
            $oracleMonYear = [];
            if(isset($request->sortable) && $request->sortable != null){
                $sortable = json_decode($request->sortable);
                $typeBy = $sortable->desc?'desc':'asc';
            }

            if (isset($month_year) && !empty($month_year)) {
                // $erpMonYear[] = explode('-', $month_year)[1].'-'.(int) date('m',strtotime(explode('-', $month_year)[0]));
                $erpMonYear[] = date('Y-n', strtotime($month_year));
                $oracleMonYear[] = substr(explode('-', $month_year)[1], 2, 2).'-'.explode('-', $month_year)[0];

            } else {
                $start_month = (new DateTime($from_date))->modify('first day of this month');
                $end_month = (new DateTime($to_date))->modify('first day of next month');
                $interval = DateInterval::createFromDateString('1 month');
                $period = new DatePeriod($start_month, $interval, $end_month);
                $months = [];
                foreach ($period as $dt) {
                    $erpMonYear[] = $dt->format("Y").'-'.(int) $dt->format("m");
                    $oracleMonYear[] = substr($dt->format("Y"), 2, 2).'-'.$dt->format("M");
                }
            }
            if(count($erpMonYear) >= 2)
            {
                $fromErpMonYear = collect($erpMonYear)->first();
                $toErpMonYear = collect($erpMonYear)->last();
            }else{
                $fromErpMonYear = $erpMonYear[0];
                $toErpMonYear = $erpMonYear[0];
            }

            $season = season_by_id();
            $brand = brand_by_id();
            $buyer = buyer_by_id();
            $garmentType = garment_type_by_id();
            $productType = product_type_by_id();
            if(isset($input['unit_category']) && $input['unit_category'] == 'production'){
                $unitName = 'a.prod_unit';
            }else{
                $unitName = 'a.unit_id';
            }
            $queryOrders = DB::table('mr_order_entry as a')
                ->select(
                    // 'e.hr_unit_short_name as unit',
                    'a.order_code as order_no',
                    'a.order_qty',
                    'a.high_priority',
                    DB::raw("
                        CASE 
                            WHEN COALESCE(NULLIF(a.high_priority, ''), 'N') = 'N'
                            THEN 'Regular'
                            ELSE a.high_priority
                        END AS priority_label
                    "),
                    DB::raw("
                        CASE 
                            WHEN COALESCE(NULLIF(a.high_priority, ''), 'N') = 'N'
                            THEN 0
                            ELSE a.order_qty
                        END AS priority_order_qty
                    "),
                    'a.order_delivery_date as ex_factory_date',
                    'a.mr_season_se_id as se_id',
                    // 'b.se_name as season',
                    'c.stl_no as style',
                    'a.mr_brand_br_id as br_id',
                    // 'f.br_name as brand',
                    'c.stl_smv as smv',
                    // 'bc.cm',
                    // DB::raw('0 as cm '),
                    'a.pcd as pcd_date',
                    'a.order_month',
                    'a.order_year',
                    //'a.unit_id',
                    $unitName.' as unit_id',
                    DB::raw('substring(a.order_year,3,2) as year'),
                    'a.order_id',
                    'c.stl_id', 'a.mr_buyer_b_id as b_id','c.prd_type_id', 'c.gmt_id',
                    DB::raw('round((a.order_qty*c.stl_smv)/60) as sah'),
                )
                // ->leftJoin('mr_season as b', 'a.mr_season_se_id', '=', 'b.se_id')
                ->leftJoin('mr_style as c', 'a.mr_style_stl_id', '=', 'c.stl_id')
                // ->leftJoin('mr_buyer as d', 'a.mr_buyer_b_id', '=', 'd.b_id')
                // ->leftJoin('hr_unit as e', 'a.unit_id', '=', 'e.hr_unit_id')
                // ->leftJoin('mr_brand as f', 'a.mr_brand_br_id', '=', 'f.br_id')
                // ->leftJoin('mr_order_bom_other_costing as bc', 'a.order_id', '=', 'bc.mr_order_entry_order_id')
                ->where($unitName, '<>', 8)
                ->whereIn('a.order_type', [1,3,5])
                ->where('a.order_qty', '>', 0)
                ->when(count($unit) > 0, function ($q) use ($unitIds, $unitName) {
                    // $q->whereIn('e.hr_unit_short_name', $unit);
                    $q->whereIn($unitName, $unitIds);
                })
                ->when(count($buyer_id) > 0, function ($q) use ($buyer_id) {
                    $q->whereIn('a.mr_buyer_b_id', $buyer_id);
                })
                ->when(count($erpMonYear) > 0, function ($q) use ($erpMonYear) {
                    $q->whereIn(DB::raw("CONCAT_WS('-', a.order_year, a.order_month)"), $erpMonYear);
                });
            if(isset($request->search_ord_month_year) && $request->search_ord_month_year != null){
                $queryOrders->where(DB::raw("CONCAT_WS('-', order_year, order_month)"), date('Y-n', strtotime($request->search_ord_month_year.'-01')));
            }
            if(isset($request->search_from_date) && $request->search_from_date != null){
                if(isset($request->search_date_type) && $request->search_date_type != null){
                    $queryOrders->where($request->search_date_type, '>=', $request->search_from_date);
                }

            }
            if(isset($request->search_to_date) && $request->search_to_date != null){
                if(isset($request->search_date_type) && $request->search_date_type != null){
                    $queryOrders->where($request->search_date_type, '<=', $request->search_to_date);
                }

            }
            $queryOrders->orderBy($unitName, 'asc')
                ->orderBy('a.mr_buyer_b_id', 'asc')
                ->orderBy('a.order_year', 'desc')
                ->orderBy('a.order_month', 'desc');
            if(isset($request->sortable) && $request->sortable != null){
                $queryOrders->orderBy($sortable->field, $typeBy);
            }
            $erpOrders = $queryOrders->get();
            // dd($erpOrders);
            // $oracle_orders = collect($MonthlyOracleOrders)->whereNull('erp_id');

            // $oracleOrdersFile = collect($MonthlyOracleOrders)->whereNotNull('erp_id')->pluck('file_no', 'erp_id')->all();

            // $erpOrders = collect($erpOrders)->map(function ($q, $k) use ($oracleOrdersFile) {
            //     $q->file_no = $oracleOrdersFile[$q->order_id] ?? '';
            //     return $q;
            // });

            // $monthlyOrder = collect($erpOrders)->merge($oracle_orders)->sortByDesc('year');
            $monthlyOrder = collect($erpOrders)->sortByDesc('year');

            // dd($monthlyOrder);
            $orderStlId = collect($monthlyOrder)->pluck('stl_id', 'order_id')->filter()->toArray();
            $wash_types = $this->style_ids_wash_types(array_values($orderStlId));
            $styleFob = DB::table('mr_stl_bom_other_costing')->select('mr_style_stl_id', 'cm as styleCM', 'agent_fob as styleFob')
                ->whereIn('mr_style_stl_id', array_values($orderStlId))->get()->keyBy('mr_style_stl_id');

            $orderFob = DB::table('mr_order_bom_other_costing')->select('mr_order_entry_order_id', 'cm as orderCM', 'agent_fob as orderFob')
                ->whereIn('mr_order_entry_order_id', array_keys($orderStlId))->get()->keyBy('mr_order_entry_order_id');

            $washCost = DB::table('mr_style_operation_n_cost')
                ->select('mr_style_stl_id', 'opr_type', 'mr_operation_opr_id', 'unit_price')
                ->whereIn('mr_style_stl_id', array_values($orderStlId))
                ->where('mr_operation_opr_id', 9)
                ->get()->keyBy('mr_style_stl_id');
            $purchaseOrder = DB::table('mr_purchase_order')
                ->select('mr_order_entry_order_id', 'po_qty')
                ->whereIn('mr_order_entry_order_id', array_keys($orderStlId))
                ->get()
                ->groupBy('mr_order_entry_order_id', true);
            $z = date("Y-m-d", strtotime("last Friday"));
            $z = (date('W', strtotime($z)) == date('W')) ? (strtotime($z)-7*86400+7200) : strtotime($z);
            $friday = date("Y-m-d", $z);
            $friday = date("Y-m-d H:i:s", strtotime($friday.' 00:00:01'));
            $today = date('Y-m-d H:i:s');
            $orderHistory = DB::table('activity_log')
                ->select('subject_id', 'properties', 'created_at', 'causer_id')
                ->where('log_name', 'order')
                ->where('description', 'updated')
                ->whereBetween('created_at', [$friday, $today])
                ->whereRaw("JSON_EXTRACT(properties, '$.attributes.order_qty') IS NOT NULL")
                ->orderBy('id', 'asc')
                ->get()
                ->keyBy('subject_id');
            $userIds = collect($orderHistory)->pluck('causer_id')->unique()->values();
            $users = [];
            if(count($userIds) > 0){
                $users = DB::table('users')->whereIn('id', $userIds)->pluck('name', 'id');
            }
            $report_data = collect($monthlyOrder)->map(function ($q) use ($styleFob, $orderFob, $washCost, $wash_types, $input, $purchaseOrder, $season, $brand, $buyer, $productType, $garmentType, $orderHistory, $users, $units) {
                // $q->cm =  isset($q->cm) ? $q->cm : ($styleFob[$q->stl_id]->styleCM ?? 0);
                $q->style = Str::limit($q->style, 15);
                $q->unit = $units[$q->unit_id]['hr_unit_short_name']??'';
                $ordMonth = date('M', mktime(0, 0, 0, $q->order_month, 10));
                $q->month = $ordMonth;
                $q->buyer = $buyer[$q->b_id]->b_shortname??'';
                $q->brand = $brand[$q->br_id]->br_name??'';
                $q->season = $season[$q->se_id]->se_name??'';
                $q->product = $productType[$q->prd_type_id]->prd_type_name??'';
                $q->garment = $garmentType[$q->gmt_id]->gmt_name??'';
                $total_fob = $orderFob[$q->order_id]->orderFob ?? 0;
                $q->total_fob = number_format((float)$total_fob, 2, '.', '');
                $orderCM = $orderFob[$q->order_id]->orderCM ?? 0;
                $q->orderCM = number_format((float)$orderCM, 2, '.', '');
                $q->month_year = $ordMonth.'-'.substr($q->order_year, -2);
                $poInfo = $purchaseOrder[$q->order_id]??[];
                $poQty = collect($poInfo)->sum('po_qty')??0;
                $poCount = count($poInfo);
                // $q->po_qty = $q->order_qty > $poQty?'<span class="text-red">'.$poQty.'</span>':$poQty;
                $q->po_qty = $poQty;
                $q->orderFob = $orderFob[$q->order_id]->orderFob ?? 0;
                if(isset($washCost[$q->stl_id]->unit_price)){
                    $q->wash_cm = (float)$washCost[$q->stl_id]->unit_price;
                }else{
                    $q->wash_cm = 'Non Wash';
                }
                // $q->cm = number_format((float)$q->cm, 2, '.', '');
                $q->cm = number_format((float)$orderCM, 2, '.', '');

                $q->wash = $washCost[$q->stl_id]->unit_price ?? 0;
                $q->cm_smv = 0;
                if($q->cm > 0 && $q->smv > 0){
                    $q->cm_smv = number_format((float)($q->cm !=null && $q->smv != null)?$q->cm/$q->smv:0, 2, '.', '');
                }
                $q->sah = $q->sah != null?(float)$q->sah:0;
                $q->wash_type = '';
                // $q->ex_factory_date = $q->ex_factory_date != null?date('Y-m-d', strtotime($q->ex_factory_date)):'';
                $q->ex_factory_sl = $q->ex_factory_date != null?strtotime($q->ex_factory_date):0;
                $q->wash_type_data = '';

                $q->ex_factory_date = $q->ex_factory_date != null?date('d-M-y', strtotime($q->ex_factory_date)):'';
                $q->pcd_date = $q->pcd_date != null?date('d-M-y', strtotime($q->pcd_date)):'';
                $days = 0;
                if($q->pcd_date != null && $q->ex_factory_date != null){
                    $difference = strtotime($q->ex_factory_date) - strtotime($q->pcd_date);
                    if($difference > 0){
                        $days = abs($difference/(60 * 60)/24);
                    }
                }
                $daysName = $days > 1?' days':' day';
                $q->lead_day = $days;
                $q->lead_time = $days.$daysName;
                $q->t_order_fob = $q->order_qty * $q->total_fob;
                $q->t_order_cm = $q->order_qty * $q->cm;
                $q->t_order_wash = $q->order_qty * $q->wash;
                if(isset($q->stl_id))
                {
                    if (isset($wash_types[$q->stl_id])) {
                        if (isset($input['excel']) && $input['excel'] == 'download') {
                            $q->wash_type_data = collect($wash_types[$q->stl_id])->groupBy('category_name')->map(function ($c, $key) {
                                return rtrim(implode(', ', collect($c)->pluck('wash_name')->values()->all()), ',');
                            })->all();
                            $q->wash_type = rtrim(implode(', ', collect($q->wash_type_data)->keys()->all()), ',');
                        } else {
                            $q->wash_type_data = collect($wash_types[$q->stl_id])->groupBy('category_name')->map(function ($c, $key) {
                                $wash = new stdClass;
                                $wash->name = trim(str_replace('Wash','',$key));
                                $wash->types = collect($c)->pluck('wash_name')->values()->all();
                                return $wash;
                            })->values()->all();
                            $q->wash_type = rtrim(implode(', ', collect($q->wash_type_data)->pluck('name')->all()), ',');
                        }
                    }
                }
                $ordHistory = $orderHistory[$q->order_id]??'';
                $q->order_old_qty = $q->order_qty;
                $q->t_old_order_fob = $q->t_order_fob;
                $q->t_old_order_cm = $q->t_order_cm;
                // $q->t_old_order_wash = 0;
                $q->old_sah = $q->sah;
                $q->modify_user = null;
                $q->modify_flag = 0;
                $q->modify_at = null;
                if($ordHistory != ''){
                    $q->modify_flag = 1;
                    $q->order_old_qty = json_decode($ordHistory->properties)->old->order_qty??0;
                    $q->modify_user = $users[$ordHistory->causer_id]??'';
                    $q->modify_at = date('Y-m-d H:i:s', strtotime($ordHistory->created_at));
                    $q->t_old_order_fob = $q->order_old_qty * $q->total_fob;
                    $q->t_old_order_cm = $q->order_old_qty * $q->cm;
                    // $q->t_old_order_wash = $q->order_old_qty * $q->wash;
                    $q->old_sah = $q->order_old_qty*$q->smv > 0?round(($q->order_old_qty*$q->smv)/60):0;
                }
                $q->wash_type = Str::limit($q->wash_type, 10);
                return $q;
            })->sortByDesc('unit')->values();

            if (isset($input['global_search'])) {
                $report_data = collect($report_data)->filter(function ($item) use ($input) {
                    return strtolower($item->unit) == strtolower($input['global_search']) ||
                    strtolower($item->order_no) == strtolower($input['global_search']) ||
                    strtolower($item->file_no) == strtolower($input['global_search']) ||
                    strtolower($item->month) == strtolower($input['global_search']) ||
                    strtolower($item->year) == strtolower($input['global_search']) ||
                    strtolower($item->buyer) == strtolower($input['global_search']) ||
                    strtolower($item->brand) == strtolower($input['global_search']) ||
                    strtolower($item->style) == strtolower($input['global_search']) ||
                    strtolower($item->season) == strtolower($input['global_search']) ||
                    $item->order_qty == $input['global_search'] ||
                    strtolower($item->pcd_date) == strtolower($input['global_search']) ||
                    strtolower($item->ex_factory_date) == strtolower($input['global_search']) ||
                    $item->smv == $input['global_search'] ||
                    $item->cm == $input['global_search'] ||
                    $item->wash_cm == $input['global_search'] ||
                    $item->total_fob == $input['global_search'] ||
                    $item->sah == $input['global_search'];

                });
            }

            $data->report = $report_data->all();
            $data->group_report = collect($report_data->all())->groupBy('buyer', true)->map(function($q){
                $p = (object)[];
                $p->data = collect($q)->sortBy('ex_factory_sl');
                $p->monthWiseData = collect($p->data)->groupBy('month_year', true)
                    ->map(function($m){
                        $ym = (object)[];
                        $ym->data = collect($m)->sortBy('ex_factory_sl');
                        $ym->count = collect($m)->count();
                        $ym->modify_status = ($m->sum('order_old_qty') - $m->sum('order_qty')) == 0?0:1;
                        $ym->summary = [
                            'order_qty' => bn_money($m->sum('order_qty')??0),
                            'priority_order_qty' => bn_money($m->sum('priority_order_qty')??0),
                            'priority_percent' => ($m->sum('priority_order_qty')??0 > 0 && $m->sum('order_qty')??0 > 0) ?($m->sum('priority_order_qty')/$m->sum('order_qty'))*100:0,
                            'cm' => bn_money(round($m->sum('t_order_cm')))??0,
                            'cm_smv' => number_format((float)$m->sum('cm_smv')??0, 2, '.', ''),
                            'wash_cm' => number_format((float)$m->where('wash_cm', '!=', 'Non Wash')->sum('wash_cm')??0, 2, '.', ''),
                            'sah' => bn_money($m->sum('sah')??0),
                            'total_fob' => bn_money(round($m->sum('t_order_fob')))??0,
                        ];
                        return $ym;
                    });
                $p->count = collect($q)->count();
                $p->modify_status = ($q->sum('order_old_qty') - $q->sum('order_qty')) == 0?0:1;
                $p->summary = [
                    'order_qty' => bn_money($q->sum('order_qty')??0),
                    'priority_order_qty' => bn_money($q->sum('priority_order_qty')??0),
                    'priority_percent' => ($q->sum('priority_order_qty')??0 > 0 && $q->sum('order_qty')??0 > 0) ?($q->sum('priority_order_qty')/$q->sum('order_qty'))*100:0,
                    'cm' => bn_money(round($q->sum('t_order_cm')))??0,
                    'cm_smv' => number_format((float)$q->sum('cm_smv')??0, 2, '.', ''),
                    'wash_cm' => number_format((float)$q->where('wash_cm', '!=', 'Non Wash')->sum('wash_cm')??0, 2, '.', ''),
                    'sah' => bn_money($q->sum('sah')??0),
                    'total_fob' => bn_money(round($q->sum('t_order_fob')))??0,
                ];
                $p->old_summary = [
                    'order_qty' => bn_money($q->sum('order_old_qty')??0),
                    'cm' => bn_money(round($q->sum('t_old_order_cm')))??0,
                    'sah' => bn_money($q->sum('old_sah')??0),
                    'total_fob' => bn_money(round($q->sum('t_old_order_fob')))??0,
                ];
                $p->div = [
                    'order_qty' => ($q->sum('order_qty')-$q->sum('order_old_qty')??0),
                    'cm' => (round($q->sum('t_order_cm') - $q->sum('t_old_order_cm')))??0,
                    'sah' => ($q->sum('sah') - $q->sum('old_sah')??0),
                    'total_fob' => (round($q->sum('t_order_fob') - $q->sum('t_old_order_fob')))??0,
                ];
                return $p;
            });
            $data->check_modify = collect($data->group_report)->where('modify_status', 1)->count()??0;

            $totalQty = $report_data->sum('order_qty')??0;
            $data->total_qty = bn_money($totalQty);
            $data->priority_order_qty = bn_money($report_data->sum('priority_order_qty')??0);
            $data->priority_percent = ($report_data->sum('priority_order_qty')??0 > 0 && $report_data->sum('order_qty')??0 > 0) ?($report_data->sum('priority_order_qty')/$report_data->sum('order_qty'))*100:0;
            $data->unit = str_replace(', CEG','',rtrim(implode(', ',$unit),','));
            $data->total_sah = bn_money(round($report_data->sum('sah'))??0);
            $data->total_cm = bn_money(round($report_data->sum('t_order_cm')));
            $data->total_wash = bn_money(round($report_data->sum('t_order_wash')));
            $data->total_fob = bn_money(round($report_data->sum('t_order_fob')));
            // dd($data);
            if (count($erpMonYear) > 1) {
                $data->month_year = date('M,Y',strtotime(collect($erpMonYear)->first())) . '-' . date('M,Y',strtotime(collect($erpMonYear)->last()));
            } else {
                $data->month_year = date('M,Y',strtotime(collect($erpMonYear)->first()));
            }


            $data->input = $input;
            if (isset($request->pdf) && $request->pdf == 'download') {
                $wash_types = collect($data->report)->pluck('wash_type')->filter()->unique()->values()->all();
                $wash_columns = [];
                if (count($wash_types) > 0) {
                    foreach ($wash_types as $item) {
                        $items = explode(',', $item);
                        foreach ($items as $value) {
                            $wash_columns[] = trim($value);
                        }
                    }
                }
                $data->wash_columns = collect($wash_columns)->unique()->values()->all();
                $data->total_order_qty = collect($data->report)->sum('order_qty')??0;
                // dd($data);
                $pdf = PDF::loadView('merch.reports.order-details-pdf', compact('data'));
                return $pdf->stream('Order-Details-Report.pdf');
            }
            if (isset($request->excel) && $request->excel != null && $request->excel == 'download') {
                $filename = 'Order-Details-Report.xlsx';
                return Excel::download(new OrderDetailsReportExport($data), $filename);
            }

            // dd($data->group_report);
        } catch (\Exception $e) {
            $data->type = 'error';
            $data->message = $e->getMessage();
        }
        return response()->json($data);
    }

    protected function style_ids_wash_types($stlIds)
    {
        return collect(DB::table('mr_stl_wash_type as swt')
                ->select('wt.wash_name', 'wc.category_name', 'swt.mr_style_stl_id')
                ->whereIn('swt.mr_style_stl_id', $stlIds)
                ->join('mr_wash_type as wt', 'swt.mr_wash_type_id', '=', 'wt.id')
                ->join('mr_wash_category as wc', 'wt.mr_wash_category_id', '=', 'wc.id')
                ->get())
            ->groupBy('mr_style_stl_id')
            ->all();
    }

    public function capacity_utilization_order_po_details_report_data(Request $request)
    {
        $data = new stdClass;
        $result['type'] = 'success';

        try {
            $wash_types = $this->style_wash_types();
            $input = $request->all();
            $order_no  = $request->order_no;
            $erpOrderList = collect(DB::table('mr_purchase_order as a')
                ->select(
                    'e.hr_unit_short_name as unit',
                    'b.order_code as order_no',
                    'd.b_name as buyer', 'b.mr_buyer_b_id as b_id',
                    'c.stl_no as buyer_style',
                    'a.po_no',
                    'cnt.cnt_name as country',
                    'a.po_qty',
                    'mc.clr_name as color_name',
                    'f.br_name as brand',
                    'a.po_qty as color_qty',
                    'a.po_ex_fty as final_inspection_date',
                    DB::raw('DATE_ADD(a.po_ex_fty, INTERVAL 1 DAY) as tod'),
                    // 'b.order_delivery_date as final_inspection_date',
                    // DB::raw('DATE_ADD(b.order_delivery_date, INTERVAL 1 DAY) as tod'),
                    'a.po_ex_fty',
                    'g.cm',
                    'g.buyer_fob as fob',
                    'c.stl_smv as smv',
                    'wsh.unit_price as wsh', 'c.stl_id',
                    DB::raw("IFNULL(wsh.unit_price,'N/A') as wash"),
                    // DB::raw('null as wsh'),
                    \DB::raw('(CASE
                    WHEN b.order_month = "1" THEN "Jan"
                    WHEN b.order_month = "2" THEN "Feb"
                    WHEN b.order_month = "3" THEN "Mar"
                    WHEN b.order_month = "4" THEN "Apr"
                    WHEN b.order_month = "5" THEN "May"
                    WHEN b.order_month = "6" THEN "Jun"
                    WHEN b.order_month = "7" THEN "Jul"
                    WHEN b.order_month = "8" THEN "Aug"
                    WHEN b.order_month = "9" THEN "Sep"
                    WHEN b.order_month = "10" THEN "Oct"
                    WHEN b.order_month = "11" THEN "Nov"
                    WHEN b.order_month = "12" THEN "Dec"
                    ELSE 0
                    END) AS month'),
                            DB::raw('substring(b.order_year,3,2) as year')
                        )
                ->join('mr_order_entry as b', 'a.mr_order_entry_order_id', '=', 'b.order_id')
                ->leftJoin('mr_country as cnt', 'a.po_delivery_country', '=', 'cnt.cnt_id')
                ->leftJoin('mr_material_color as mc', 'a.clr_id', '=', 'mc.clr_id')
                ->leftJoin('mr_style as c', 'b.mr_style_stl_id', '=', 'c.stl_id')
                ->leftJoin('mr_order_bom_other_costing as g', 'b.order_id', '=', 'g.mr_order_entry_order_id')
                ->leftJoin('mr_buyer as d', 'b.mr_buyer_b_id', '=', 'd.b_id')
                ->leftJoin('mr_brand as f', 'b.mr_brand_br_id', '=', 'f.br_id')
                ->leftJoin('hr_unit as e', 'b.unit_id', '=', 'e.hr_unit_id')
                ->leftJoin('mr_order_operation_n_cost as wsh', function ($join) {
                    $join->on('b.order_id', '=', 'wsh.mr_order_entry_order_id')
                        ->where('wsh.mr_operation_opr_id', 9)
                        ->where('wsh.opr_type', 2);
                })
                ->where('b.order_code', $order_no)
                ->orderByDesc('a.po_ex_fty')
                ->get());
            $oracleOrderList = $this->getOraCapacityPoInfo($order_no);

            $orderListData = $erpOrderList->merge($oracleOrderList)->map(function ($q) use ($wash_types, $input) {
                $q->wash_type = '';
                $q->wash_type_data = '';
                if(isset($q->stl_id))
                {
                    if (isset($wash_types[$q->stl_id])) {
                        if (isset($input['excel']) && $input['excel'] == 'download') {
                            $q->wash_type_data = collect($wash_types[$q->stl_id])->groupBy('category_name')->map(function ($c, $key) {
                                return rtrim(implode(', ', collect($c)->pluck('wash_name')->values()->all()), ',');
                            })->all();
                            $q->wash_type = rtrim(implode(', ', collect($q->wash_type_data)->keys()->all()), ',');
                        } else {
                            $q->wash_type_data = collect($wash_types[$q->stl_id])->groupBy('category_name')->map(function ($c, $key) {
                                $wash = new stdClass;
                                $wash->name = trim(str_replace('Wash','',$key));
                                $wash->types = collect($c)->pluck('wash_name')->values()->all();
                                return $wash;
                            })->values()->all();
                            $q->wash_type = rtrim(implode(', ', collect($q->wash_type_data)->pluck('name')->all()), ',');
                        }
                    }
                }

                return $q;

            })->sortBy('po_ex_fty');
            // dd($orderListData);

            if (isset($input['global_search'])) {
                $orderListData = collect($orderListData)->filter(function ($item) use ($input) {
                    return strtolower($item->unit) == strtolower($input['global_search']) ||
                    strtolower($item->order_no) == strtolower($input['global_search']) ||
                    strtolower($item->buyer) == strtolower($input['global_search']) ||
                    strtolower($item->brand) == strtolower($input['global_search']) ||
                    strtolower($item->buyer_style) == strtolower($input['global_search']) ||
                    strtolower($item->po_no) == strtolower($input['global_search']) ||
                    $item->po_qty == $input['global_search'] ||
                    strtolower($item->country) == strtolower($input['global_search']) ||
                    strtolower($item->color_name) == strtolower($input['global_search']) ||
                    strtolower($item->color_qty) == strtolower($input['global_search']) ||
                    strtolower($item->final_inspection_date) == strtolower($input['global_search']) ||
                    strtolower($item->tod) == strtolower($input['global_search']) ||
                    $item->cm == $input['global_search'] ||
                    $item->wsh == $input['global_search'] ||
                    $item->fob == $input['global_search'] ||
                    $item->smv == $input['global_search'];
                });
            }

            $result['unit'] = $request->unit;
            $result['order_no'] = $request->order_no;
            $result['style'] = $request->style;
            $result['buyer'] = $request->buyer;
            $result['brand'] = $request->brand;
            $result['order_qty'] = $request->order_qty;
            $result['ex_factory_date'] = $request->ex_factory_date;
            $result['total_po_qty'] = collect($orderListData)->sum('po_qty');
            $result['total_cm'] = collect($orderListData)->sum('cm');
            $result['total_wash'] = collect($orderListData)->sum('wsh');
            $result['total_fob'] = collect($orderListData)->sum('fob');
            $result['data'] = $orderListData;
            $result['input'] = $input;
            // dd($result);

            if ($request->excel == 'download') {
                $filename = 'Order-'.$request->order_no.'-PO-Details-Report.xlsx';
                return Excel::download(new OrderPODetailsReportExport($result), $filename);
            }

        } catch (\Exception $e) {
            $result['type'] = 'error';
            $result['message'] = $e->getMessage();
        }
        return response()->json($result);
    }

    public function productionReportData($input)
    {
        // dd($input);
        $from_date = '';
        $to_date = '';
        if (isset($input['ex_factory_date']) && $input['ex_factory_date'] != '') {
            $exFactoryDate = date('Y-m-d', strtotime($input['ex_factory_date']));
        }else{
            $exFactoryDate = date('Y-m-d');
        }
        // 21 day previous
        $exFactoryPre = date('Y-m-d', strtotime('-21 days', strtotime($exFactoryDate)));
        // dd($exFactoryPre);
        if(isset($input['unit_category']) && $input['unit_category'] == 'production'){
            $unitName = 'b.prod_unit';
        }else{
            $unitName = 'b.unit_id';
        }
        $poQuery = DB::table('mr_purchase_order as a')
            ->select(
                $unitName.' as unit',
                'b.unit_id as contract_unit',
                'b.prod_unit as production_unit',
                // 'd.b_name as buyer',
                'c.stl_no as style',
                'c.prd_type_id',
                'c.mr_season_se_id',
                'c.mr_brand_br_id as br_id',
                'b.order_code as order_no',
                'a.po_no',
                'b.mr_buyer_b_id as b_id',
                'b.mr_style_stl_id as stl_id',
                'b.order_id',
                'a.po_id',
                'a.po_ex_fty',
                'b.order_delivery_date',
                'a.po_delivery_country',
                'a.others',
                'a.vendor_code',
                'a.priority_flag',
                'a.po_qty',
                'a.clr_id',
                'b.order_qty as group_qty'
            )
            ->join('mr_order_entry as b', 'a.mr_order_entry_order_id', 'b.order_id')
            ->join('mr_style as c', 'b.mr_style_stl_id', 'c.stl_id')
            // ->join('mr_buyer as d', 'b.mr_buyer_b_id', 'd.b_id')
            ->leftJoin('hr_unit as e', $unitName, '=', 'e.hr_unit_id')
            ->whereNotNull('a.po_no')
            ->where('a.po_qty', '>', 0)
            ->when(isset($input['unit']) && count($input['unit']) > 0, function ($q) use ($input) {
                $q->whereIn('e.hr_unit_short_name', $input['unit']);
            })
            ->when(isset($input['buyer']) && count($input['buyer']) > 0, function ($q) use ($input) {
                $q->whereIn('b.mr_buyer_b_id', $input['buyer']);
            })
            ->when(isset($input['style']) && count($input['style']) > 0, function ($q) use ($input) {
                $q->whereIn('b.mr_style_stl_id', $input['style']);
            })
            ->when(isset($input['order']) && $input['order'] != '', function ($q) use ($input) {
                $q->where('b.order_id', $input['order']);
            })
            ->when(isset($input['po_no']) && $input['po_no'] != '', function ($q) use ($input) {
                $q->where('a.po_no', $input['po_no']);
            })
            ->whereDate('a.po_ex_fty', '>=', $exFactoryPre)
            ->orderBy('b.order_id','asc')
            ->orderBy('a.po_ex_fty','asc');
        $master_data = $poQuery->get();
        $getPoIds = collect($master_data)->pluck('po_id')->unique()->values();
        $dailyProduction = DB::table('daily_productions as dp')
            ->selectRaw("po_id, mr_operation_type_id, status,
                MIN(CASE WHEN dp.status = 'Out' AND dp.mr_operation_type_id = '1' THEN dp.prod_date ELSE NULL END) as cutting_start_date,
                MIN(CASE WHEN dp.status = 'Out' AND dp.mr_operation_type_id = '2' THEN dp.prod_date ELSE NULL END) as input_start_date,
                MIN(CASE WHEN dp.status = 'Out' AND dp.mr_operation_type_id = '1' THEN dp.prod_date ELSE NULL END) as line_id,
                SUM(CASE WHEN dp.status = 'Out' AND dp.mr_operation_type_id = '1' THEN dp.prod_qty ELSE 0 END) as total_cutting,
                SUM(CASE WHEN dp.status = 'In' AND dp.mr_operation_type_id = '2' THEN dp.prod_qty ELSE 0 END) as total_sewing_in,
                SUM(CASE WHEN dp.status = 'Out' AND dp.mr_operation_type_id = '2' THEN dp.prod_qty ELSE 0 END) as total_sewing,
                SUM(CASE WHEN dp.status = 'In' AND dp.mr_operation_type_id = '9' THEN (dp.prod_qty - dp.rewash_qty) ELSE 0 END) as total_wash_send,
                SUM(CASE WHEN dp.status = 'Out' AND dp.mr_operation_type_id = '9' THEN (dp.prod_qty - dp.rewash_qty) ELSE 0 END) as total_wash,
                SUM(CASE WHEN dp.status = 'In' AND dp.mr_operation_type_id = '3' THEN dp.prod_qty ELSE 0 END) as total_finishing_in,
                SUM(CASE WHEN dp.status = 'Out' AND dp.mr_operation_type_id = '3' THEN dp.prod_qty ELSE 0 END) as total_finishing"
            )
            ->whereIn('po_id', $getPoIds)
            ->whereNotIn('dp.prod_unit_id', [8, 17])
            ->groupBy('po_id')
            ->get()
            ->keyBy('po_id');

        $getPacking = DB::table('mbm_production.pr_po_packing')
            ->selectRaw("po_id,SUM(packing_qty) as total_packing")
            ->where('lock_status', 1)
            ->whereIn('po_id', $getPoIds)
            ->groupBy('po_id')
            ->get()
            ->keyBy('po_id');
        $getShip = DB::table('mbm_production.pr_challan_child as pcc')
            ->selectRaw("po_id,SUM(shift_qty) as total_ship, pcm.challan_date as ship_date")
            ->leftJoin("mbm_production.pr_challan_master as pcm", 'pcc.pr_challan_master_id', 'pcm.id')
            ->whereIn('po_id', $getPoIds)
            ->groupBy('po_id')
            ->get()
            ->keyBy('po_id');
        // dd($getShip);
        $units = collect(unit_by_id())->pluck('hr_unit_short_name', 'hr_unit_id');
        $buyers = collect(buyer_by_id())->pluck('b_shortname', 'b_id');
        $colors = material_color_by_id();
        $brands = collect(brand_by_id())->pluck('br_name', 'br_id');
        $countries = collect(country_by_id())->pluck('cnt_name', 'cnt_id');
        $product_type = collect(product_type_by_id())->pluck('prd_type_name', 'prd_type_id');
        $seasons = collect(season_by_id())->pluck('se_name', 'se_id');
        $colors = material_color_by_id();
        $master_data = collect($master_data)->map(function($q)use($dailyProduction, $getPacking, $getShip, $units, $buyers, $colors, $brands, $product_type, $countries, $seasons){
            $q->season = $seasons[$q->mr_season_se_id]??null;
            $q->delay_code = $q->priority_flag == 0?'No':'D8';
            $q->sales_contract_unit = $units[$q->contract_unit]??null;
            $q->production_unit = $units[$q->production_unit]??null;
            $q->buyer = $buyers[$q->b_id]??null;
            $q->brand = $brands[$q->br_id]??null;
            $q->countries = $countries[$q->po_delivery_country]??null;
            $q->product_type = $product_type[$q->prd_type_id]??null;
            $q->pc_nine = $colors[$q->clr_id]->clr_name??null;
            $q->color_name = $colors[$q->clr_id]->clr_addt_name??null;
            if($q->color_name == null){
                $q->color_name = $q->pc_nine;
            }
            $q->planed_ex_factory = $q->po_ex_fty;
            $q->inspection_pass_date = null;
            $q->cutting_start_date = null;
            $q->orginal_ex_factory = null;
            $q->lacl_approval_date = null;
            $q->planning_input_date = null;
            $q->planning_output_end_date = null;
            $q->ship_date = null;
            $q->fm_finalized_date = null;
            $q->inspection_offer_date = null;
            $q->input_date = null;
            $q->line_number = null;
            $q->total_input_qty = 0;
            $q->hod_as_per_po = null;
            $q->total_cutting = 0;
            $q->total_sewing = 0;
            $q->total_wash_send = 0;
            $q->wash = 0;
            $q->finishing_input = 0;
            $q->total_finishing = 0;
            $q->packing = 0;
            $q->ship_qty = 0;
            $q->ship_date = null;
            if(isset($dailyProduction[$q->po_id])){
                $prod = $dailyProduction[$q->po_id]??null;
                $q->cutting_start_date = $prod->cutting_start_date??null;
                $q->input_date = $prod->input_start_date??null;
                $q->total_cutting = $prod->total_cutting??0;
                $q->total_input_qty = $prod->total_sewing_in??0;
                $q->total_sewing = $prod->total_sewing??0;
                $q->total_wash_send = $prod->total_wash_send??0;
                $q->wash = $prod->total_wash??0;
                $q->finishing_input = $prod->total_finishing_in??0;
                $q->total_finishing = $prod->total_finishing??0;
            }
            if(isset($getPacking[$q->po_id])){
                $q->packing = $getPacking[$q->po_id]->total_packing??0;
            }
            if(isset($getShip[$q->po_id])){
                $q->ship_qty = $getShip[$q->po_id]->total_ship??0;
                $q->ship_date = $getShip[$q->po_id]->ship_date??null;
            }
            $q->total_wash_rev = $q->wash;
            $q->cutting_wip = $q->total_cutting - $q->total_input_qty;
            $q->cutting_balance = $q->total_cutting > 0 && ($q->po_qty - $q->total_cutting) > 0?($q->po_qty - $q->total_cutting):0;
            $q->cutting_percent = $q->total_cutting > 0?round(($q->total_cutting/$q->po_qty)*100):0;
            $q->sewing_wip = $q->total_input_qty - $q->total_sewing;
            $q->sewing_balance = ($q->total_cutting - $q->total_sewing) > 0?($q->total_cutting - $q->total_sewing):0;
            $q->wash_wip = $q->total_wash_send - $q->wash;
            $q->finishing_wip = $q->finishing_input - $q->total_finishing;
            $q->finishing_balance = ($q->total_cutting - $q->total_finishing) > 0?($q->total_cutting - $q->total_finishing):0;;
            return $q;
        })->values();
        $data['master_data'] = collect($master_data)->chunk(100);
        // $data['master_data'] = $master_data;
        return $master_data;
    }

    public function cuttingToShipReport($input)
    {
        // dd($input);
        
        $from_date = !empty($input['from_date']) ? date('Y-m-d', strtotime($input['from_date'])) : null;
        $to_date   = !empty($input['to_date']) ? date('Y-m-d', strtotime($input['to_date'])) : null;

        // Dynamic shipment subquery (filter challan_date only if export-po)
        $shipmentSub = DB::table('mbm_production.pr_challan_child as dp')
            ->join('mbm_production.pr_challan_master as pcm', 'dp.pr_challan_master_id', '=', 'pcm.id')
            ->when($input['range_type'] === 'export-po' && $from_date && $to_date, function ($q) use ($from_date, $to_date) {
                $q->whereBetween('pcm.challan_date', [$from_date, $to_date]);
            })
            ->select('dp.po_id', DB::raw('SUM(dp.shift_qty) as total'))
            ->groupBy('dp.po_id');

        $from = $input['production_from'] ?? null;
        $to = $input['production_to'] ?? null;

        // Optional date filter string
        $dateFilter = '';
        if (!empty($from) && !empty($to)) {
            $dateFilter = "AND prod_date BETWEEN '$from' AND '$to'";
        }

        // Dynamically build the subqueries
        $dpCutting = "
            (SELECT po_id, SUM(prod_qty) as total 
             FROM daily_productions 
             WHERE status = 'Out' AND mr_operation_type_id = 1 $dateFilter 
             GROUP BY po_id
            ) as dp_cutting";

        $dpSewing = "
            (SELECT po_id, SUM(prod_qty) as total 
             FROM daily_productions 
             WHERE status = 'Out' AND mr_operation_type_id = 2 $dateFilter 
             GROUP BY po_id
            ) as dp_sewing";

        // $dpWash = "
        //     (SELECT po_id, SUM(prod_qty - rewash_qty) as total 
        //      FROM daily_productions 
        //      WHERE status = 'Out' AND mr_operation_type_id = 9 
        //      AND wash_send_unit_id NOT IN (17, 8) $dateFilter 
        //      GROUP BY po_id
        //     ) as dp_wash";

        $dpFinishing = "
            (SELECT po_id, SUM(prod_qty) as total 
             FROM daily_productions 
             WHERE status = 'Out' AND mr_operation_type_id = 3 $dateFilter 
             GROUP BY po_id
            ) as dp_finishing";


        $master_data = DB::table('mr_purchase_order as a')
            ->select(
                'e.hr_unit_short_name as unit',
                'd.b_name as buyer',
                'c.stl_no',
                'b.order_code as order_no',
                'a.po_no',
                'b.unit_id',
                'b.mr_buyer_b_id as b_id',
                'c.stl_id',
                'c.prd_type_id',
                'b.mr_season_se_id',
                'b.order_id',
                'a.po_id',
                'a.po_ex_fty',
                'b.order_delivery_date',
                'a.po_qty',
                'b.order_qty',
                'b.os_status',
                'a.wash_delivery_qty as po_wash',
                DB::raw('COALESCE(dp_cutting.total, 0) as po_cutting'),
                DB::raw('COALESCE(dp_sewing.total, 0) as po_sewing'),
                // DB::raw('COALESCE(dp_wash.total, 0) as po_wash'),
                DB::raw('COALESCE(dp_finishing.total, 0) as po_finishing'),
                DB::raw('COALESCE(dp_packing.total, 0) as po_packing'),
                DB::raw('dp_packing_date.first_date as po_packing_date'),
                DB::raw('COALESCE(dp_ship.total, 0) as po_ship_qty')
            )
            ->join('mr_order_entry as b', 'a.mr_order_entry_order_id', '=', 'b.order_id')
            ->join('mr_style as c', 'b.mr_style_stl_id', '=', 'c.stl_id')
            ->join('mr_buyer as d', 'b.mr_buyer_b_id', '=', 'd.b_id')
            ->join('hr_unit as e', 'b.prod_unit', '=', 'e.hr_unit_id')
            /*->leftJoin(DB::raw("(SELECT po_id, SUM(prod_qty) as total FROM daily_productions WHERE status = 'Out' AND mr_operation_type_id = 1 GROUP BY po_id) as dp_cutting"), 'a.po_id', '=', 'dp_cutting.po_id')
            ->leftJoin(DB::raw("(SELECT po_id, SUM(prod_qty) as total FROM daily_productions WHERE status = 'Out' AND mr_operation_type_id = 2 GROUP BY po_id) as dp_sewing"), 'a.po_id', '=', 'dp_sewing.po_id')
            ->leftJoin(DB::raw("(SELECT po_id, SUM(prod_qty - rewash_qty) as total FROM daily_productions WHERE status = 'Out' AND mr_operation_type_id = 9 AND wash_send_unit_id NOT IN (17, 8) GROUP BY po_id) as dp_wash"), 'a.po_id', '=', 'dp_wash.po_id')
            ->leftJoin(DB::raw("(SELECT po_id, SUM(prod_qty) as total FROM daily_productions WHERE status = 'Out' AND mr_operation_type_id = 3 GROUP BY po_id) as dp_finishing"), 'a.po_id', '=', 'dp_finishing.po_id')*/
            ->leftJoin(DB::raw($dpCutting), 'a.po_id', '=', 'dp_cutting.po_id')
            ->leftJoin(DB::raw($dpSewing), 'a.po_id', '=', 'dp_sewing.po_id')
            // ->leftJoin(DB::raw($dpWash), 'a.po_id', '=', 'dp_wash.po_id')
            ->leftJoin(DB::raw($dpFinishing), 'a.po_id', '=', 'dp_finishing.po_id')
            ->leftJoin(DB::raw("(SELECT po_id, SUM(packing_qty) as total FROM mbm_production.pr_po_packing WHERE lock_status = 1 GROUP BY po_id) as dp_packing"), 'a.po_id', '=', 'dp_packing.po_id')
            ->leftJoin(DB::raw("(SELECT po_id, MIN(DATE_FORMAT(packing_date,'%Y-%m-%d')) as first_date FROM mbm_production.pr_po_packing WHERE lock_status = 1 GROUP BY po_id) as dp_packing_date"), 'a.po_id', '=', 'dp_packing_date.po_id')
            ->leftJoinSub($shipmentSub, 'dp_ship', function ($join) {
                $join->on('a.po_id', '=', 'dp_ship.po_id');
            })

            ->whereNotNull('a.po_no')
            ->whereNotNull('a.po_qty')
            ->when(!empty($input['unit']), fn($q) => $q->whereIn('e.hr_unit_short_name', $input['unit']))
            ->when(!empty($input['buyer']), fn($q) => $q->whereIn('b.mr_buyer_b_id', $input['buyer']))
            ->when(!empty($input['style']), fn($q) => $q->whereIn('c.stl_id', $input['style']))
            ->when(!empty($input['order']), fn($q) => $q->where('b.order_id', $input['order']))
            ->when(!empty($input['po_no']), fn($q) => $q->where('a.po_no', $input['po_no']));

        // Apply ex_factory date range only for export-po
        if ($input['range_type'] === 'export-po') {
            $master_data
                ->leftJoin('mbmcomm.export_child_po_info as ecpi', 'a.po_id', '=', 'ecpi.mr_purchase_order_id')
                ->leftJoin('mbmcomm.export_master as em', 'ecpi.export_master_id', '=', 'em.id')
                ->when($from_date && $to_date, fn($q) => $q->whereBetween('em.ex_factory_date', [$from_date, $to_date]));
        } else {
            $master_data->when($from_date && $to_date, function ($q) use ($from_date, $to_date, $input) {
                $field = ($input['range_type'] ?? '') === 'order' ? 'b.order_delivery_date' : 'a.po_ex_fty';
                $q->whereBetween($field, [$from_date, $to_date]);
            });
        }

        $data = $master_data->orderBy('b.unit_id', 'asc')->get();
        // dd($data);

        if($input['cutting_to_ship_type'] == 1)
        {
            $master_data->orderBy('b.order_delivery_date','asc');
        }else{
            $master_data->orderBy('a.po_ex_fty','asc');
        }
        $getSeason = season_by_id();
        $getProductType = product_type_by_id();
        // dd($master_data);
        $poIdsGet = collect($master_data->get())->pluck('po_id')->unique();
        $osPoIds = collect($data)->where('os_status', '!=', 0)->pluck('po_id')->unique();
        
        $getGslProduction = collect(DB::table('mbm_os.os_daily_productions')
            ->selectRaw('mr_order_id as order_id, po_id,
                SUM(cutting_qty) as cutting_qty, 
                SUM(sewing_qty) as sewing_qty,
                SUM(wash_qty) as wash_qty, 
                SUM(finish_qty) as finish_qty, 
                SUM(packing_qty) as packing_qty, 
                SUM(ship_qty) as ship_qty
            ')
            ->whereIn('po_id', $osPoIds)
            ->when(!empty($from) && !empty($to), function($q) use ($from, $to) {
                $q->whereBetween('prod_date', [$from, $to]);
            })
            ->groupBy('mr_order_id', 'po_id')
            ->get())
            ->groupBy('order_id')
            ->map(function ($group) {
                return $group->keyBy('po_id');
            });
        // dd($getGslProduction);

        if(!empty($input['unit'])){
            $units = array_map('strtolower', $input['unit']);
        }else{
            $units = ['mbm', 'ceil', 'aql'];
        }
        // dd($input);
        $lineTargetIds =  DB::table('daily_productions as d')
        ->whereIn('d.po_id', $poIdsGet)->pluck('pt_daily_line_target_id')->unique();

        $productionInfo =  DB::table('pt_sewing_daily_line_targets as a')
        ->leftJoin('daily_productions as d', 'a.id', '=', 'd.pt_daily_line_target_id')
        ->leftJoin('mr_style as e', 'd.stl_id', '=', 'e.stl_id')
        ->select(
            'a.*',
            'e.mr_buyer_b_id',
            'e.unit_wise_stl_smv as stl_smv',
            'e.unit_wise_production_smv as production_smv',
            // DB::raw("JSON_UNQUOTE(JSON_EXTRACT(e.unit_wise_stl_smv, '$.$unit')) as stl_smv"),
            // DB::raw("JSON_UNQUOTE(JSON_EXTRACT(e.unit_wise_production_smv, '$.$unit')) as production_smv"),
            'd.order_id',
            'd.status as d_p_status',
            'd.prod_qty as d_p_prod_qty',
            'd.po_id',
            'd.clr_id',
            'd.mr_operation_type_id',
            'd.prod_date as d_prod_date',
            'd.stl_id',
            'a.hr_line_id',
            'a.total_man_hrs',
            'a.man_hrs'
            // DB::raw("(COALESCE(a.mo, 0) + COALESCE(a.helper, 0) + COALESCE(a.iron_man, 0)) as total_man_power"),
            // DB::raw("CONCAT_WS('-', a.hr_line_id, a.hr_unit_id) as group_key"),
            // DB::raw("CONCAT_WS('-', d.pt_daily_line_target_id, d.po_id) as target_po_key"),
            // DB::raw("CONCAT_WS('-', a.id, d.prod_date) as target_date_key")
        )
        ->where('d.status', 'Out')
        ->where('a.total_man_hrs', '>', 0)
        ->where('d.mr_operation_type_id', 2)
        ->whereIn('d.pt_daily_line_target_id', $lineTargetIds)
        ->get()->groupBy('id');

        collect($productionInfo)->map(function($a){
            collect($a)->map(function($b) use($a){
                $b->totalProdQty = collect($a)->sum('d_p_prod_qty');
                $b->total_man_hrs = collect($a)->first()->total_man_hrs ?? 0;
                return $b;
            });
            return $a;

        })->values();

        $arraymarageData = collect($productionInfo)->flatten(1)->keyby('po_id')->toArray();
        
        $master_data = collect($master_data->groupBy('a.po_id')->get())
            ->groupBy('order_id')
            ->map(function ($poGroup) use ($getSeason, $getProductType, $arraymarageData, $getGslProduction) {
                $orderData = $poGroup->first();

                $order = (object)[
                    'unit'                 => $orderData->unit,
                    'buyer'                => $orderData->buyer,
                    'stl_no'               => $orderData->stl_no,
                    'product_type'         => $getProductType[$orderData->prd_type_id]->prd_type_name ?? null,
                    'season_name'          => $getSeason[$orderData->mr_season_se_id]->se_name ?? null,
                    'order_no'             => $orderData->order_no,
                    'order_delivery_date'  => $orderData->order_delivery_date,
                    'order_qty'            => $orderData->order_qty,
                ];

                $osProd = $orderData->os_status != 0 ? ($getGslProduction[$orderData->order_id] ?? null) : null;

                $singleOrderManHrs = 0;
                $productionSmv = 0;

                $order->po_list = $poGroup->map(function ($po) use ($arraymarageData, $osProd, &$singleOrderManHrs, &$productionSmv) {
                    $poInfo = $arraymarageData[$po->po_id] ?? null;

                    // SMV logic
                    $findSmvs = collect($arraymarageData)->where('stl_id', $po->stl_id)->first();
                    $unitKey = strtolower($po->unit);
                    $productionSmvs = $findSmvs ? (json_decode($findSmvs->production_smv, true)[$unitKey] ?? 0) : 0;
                    $po->before_one_day = date('Y-m-d', strtotime($po->po_ex_fty . ' -1 day'));

                    $totalManHrs   = $poInfo->total_man_hrs ?? 0;
                    $totalProdQty  = $poInfo->totalProdQty ?? 0;
                    $thisPoProdQty = $po->po_sewing ?? 0;

                    $singleItemManHrs = $totalProdQty > 0 ? ($totalManHrs / $totalProdQty) : 0;
                    $po->single_item_man_hrs = round($thisPoProdQty * $singleItemManHrs);

                    $singleOrderManHrs += $po->single_item_man_hrs;
                    $productionSmv = $productionSmvs;
                    $po->production_smv = $productionSmvs;

                    // Background color logic
                    $po->bg_color = 'background:#ffb7b7;'; // default red
                    if (!empty($po->po_packing_date)) {
                        if ($po->po_packing_date <= $po->before_one_day && $po->po_ship_qty != 0) {
                            $po->bg_color = '';
                        } elseif ($po->po_ship_qty != 0) {
                            $po->bg_color = '';
                        }
                    }
                    
                    // OS production additions
                    if ($osProd) {
                        $osPoData = $osProd[$po->po_id] ?? null;
                        if ($osPoData) {
                            $po->po_cutting   += $osPoData->cutting_qty;
                            $po->po_sewing    += $osPoData->sewing_qty;
                            // $po->po_wash      += $osPoData->wash_qty;
                            $po->po_finishing += $osPoData->finish_qty;
                            $po->po_packing   += $osPoData->packing_qty;
                        }
                    }
                    if($po->po_qty >= $po->po_ship_qty) {
                        $po->bg_color = '';
                    }
                    return $po;
                })->values();

                // Aggregate metrics
                $order->single_order_man_hrs = $singleOrderManHrs;
                $order->order_production_smv = round($productionSmv);

                $order->po_qty     = $poGroup->sum('po_qty') ?? 0;
                $order->po_count   = $poGroup->count() ?? 0;
                $order->rows       = $order->po_count;

                // OS production sums
                $order->order_cutting   = $poGroup->sum('po_cutting');
                $order->order_sewing    = $poGroup->sum('po_sewing');
                $order->order_wash      = $poGroup->sum('po_wash');
                $order->order_finishing = $poGroup->sum('po_finishing');
                $order->order_packing   = $poGroup->sum('po_packing');
                $order->order_ship_qty  = $poGroup->sum('po_ship_qty');

                $order->bg_color = $order->order_ship_qty < $order->po_qty ? 'background:#d9f1f7;' : '';

                return $order;
            })
            ->values();


        // dd($master_data);

        $data['category'] = $input['cutting_to_ship_type']??1;
        $data['master_data'] = $master_data;
        return $data;
    }
    public function bom_monitoring_booking_data($order_id, $bm_cost_bk_id)
    {
        $data = [];

        $mr_booking = DB::table('mr_booking as b')
        ->leftJoin('mr_article as c','b.art_id', 'c.id')
        ->leftJoin('mr_cat_item as d', 'b.mr_cat_item_id', 'd.id')
        ->select('b.mr_cat_item_id', 'b.order_id', 'b.uom', 'b.mr_order_bom_costing_booking_id as bom_cost_bk_id', 'b.qty as garments_qty', 'c.art_name', 'c.composition', 'c.construction', 'b.booking_qty', 'b.mr_cat_item_mcat_id', 'b.depends_on', 'b.id as booking_id', 'd.item_name')
        ->where('b.order_id', $order_id)
        ->where('b.mr_order_bom_costing_booking_id', $bm_cost_bk_id)
        ->orderBy('b.mr_cat_item_mcat_id', 'asc')
        ->get();

        $details_size = DB::table('mr_booking_details')->whereIn('booking_id',$mr_booking->pluck('booking_id'))->get();

        foreach ($mr_booking as $item) {
            if ($item->item_name == 'Thread' && $item->depends_on != '0') {
                $new_item = new \StdClass();
                $new_item = clone $item;
                $details = collect([]);
                $size_details = isset($pi_size_details[$new_item->cm_pi_details_id]) ? $pi_size_details[$new_item->cm_pi_details_id] : [];
                $with_color  = collect($size_details)->where('clr_id', '<>', 0);
                if (count($with_color) > 0) {
                    $with_color = collect($with_color)->groupBy('clr_id')->map(function ($q) {
                        $sd = (object)[];
                        $sd->clr_id = collect($q)->first()->clr_id;
                        $sd->clr_name = collect($q)->first()->clr_name;
                        $sd->pc_nine = collect($q)->first()->pc_nine;
                        $sd->garment_qty = collect($q)->first()->garment_qty;
                        $sd->shades = collect($q)->map(function ($sd) {
                            $sd->shade_text = $sd->shade_id . '_' . $sd->remarks;
                            return $sd;
                        })->groupBy('shade_text')->map(function ($sd) {
                            $shade = (object)[];
                            $shade->shade_id = collect($sd)->first()->shade_id;
                            $shade->shade_name = collect($sd)->first()->shade_name;
                            $shade->remarks = collect($sd)->first()->remarks;
                            $shade->texes = collect($sd);

                            $shade->total_qty = collect($sd)->sum('pi_qty');
                            $shade->total_value = collect($sd)->sum('pi_value');
                            $shade->rowSpan = count($shade->texes);
                            return $shade;
                        })->values();
                        $sd->rowSpan = collect($sd->shades)->sum('rowSpan');
                        return $sd;
                    });
                    $details = collect($details)->merge($with_color);
                }

                $without_color = collect($size_details)->where('clr_id', 0);
                if (count($without_color) > 0) {
                    $without_color = collect($without_color)->groupBy('garment_qty')->map(function ($q) {
                        $sd = (object)[];
                        $sd->clr_id = '';
                        $sd->clr_name = '';
                        $sd->pc_nine = '';
                        $sd->garment_qty = collect($q)->first()->garment_qty;
                        $sd->shades = collect($q)->map(function ($sd) {
                            $sd->shade_text = $sd->shade_id . '_' . $sd->remarks;
                            return $sd;
                        })->groupBy('shade_text')->map(function ($sd) {
                            $shade = (object)[];
                            $shade->shade_id = collect($sd)->first()->shade_id;
                            $shade->shade_name = collect($sd)->first()->shade_name;
                            $shade->texes = collect($sd);
                            $shade->total_qty = collect($sd)->sum('pi_qty');
                            $shade->total_value = collect($sd)->sum('pi_value');
                            $shade->rowSpan = count($shade->texes);
                            return $shade;
                        })->values();
                        $sd->rowSpan = collect($sd->shades)->sum('rowSpan');
                        return $sd;
                    });
                    $details = collect($details)->merge($without_color);
                }
                $new_item->pi_size_details = $details;
                foreach ($new_item->pi_size_details as $dtl1) {
                    foreach ($dtl1->shades as $dtl2) {
                        foreach ($dtl2->texes as $dtl3) {
                            $new_item->clr_id = $dtl3->clr_id ?? null;
                            $new_item->clr_name = $dtl3->clr_name ?? null;
                            $new_item->tape_id = null;
                            $new_item->tape_color = null;
                            $new_item->size_length = $dtl3->length ?? null;
                            $new_item->mr_product_size_name = $dtl3->size ?? null;
                            $new_item->mr_product_size_id = $dtl3->size_id ?? null;
                            $new_item->pi_qty = $dtl3->pi_qty ?? null;
                            $new_item->pi_value = $dtl3->pi_value ?? null;
                            $new_item->pi_unit_price = $dtl3->pi_price ?? null;
                            $new_item->pc_nine = $dtl3->pc_nine ?? null;
                            $new_item->zipper_details_id = null;
                            $new_item->size_details_id = $dtl3->id ?? null;
                            $new_item->stl_description = $dtl3->remarks ?? null;
                            $new_item->shade_name = $dtl3->shade_name ?? null;
                            $new_item->shade_id = $dtl3->shade_id ?? null;
                            $new_item->brand = $dtl3->brand ?? null;
                            $new_item->brand_id = $dtl3->brand_id ?? null;
                            $new_item->tex_name = $dtl3->tex_name ?? null;
                            $new_item->tex_id = $dtl3->tex_id ?? null;
                            $new_item->qty = null;
                            $new_item->pre_imp_qty = $con_imp_pi_data->where('cm_pi_master_id', $dtl3->cm_pi_master_id)->where('cm_pi_details_id', $dtl3->cm_pi_details_id)->where('cm_pi_size_details_id', $dtl3->id)->sum('qty') ?? null;
                            $new_item->garment_qty = $dtl3->garment_qty ?? null;
                            $new_item->consumption = $dtl3->pi_unit_consumption ?? null;
                            $new_item->teeth_color =  null;
                            $new_item->puller_color =  null;
                            $new_item->teeth_color_reference =  null;
                            $new_item->puller_color_reference =  null;
                            $new_item->country_id = $dtl3->country_id ?? null;
                            $new_item->country_name = $dtl3->country_name ?? null;
                            $xy = clone $new_item;
                            $new_pi[] = $xy;
                        }
                    }
                }
            } elseif (($item->item_name == 'Zipper' || $item->item_name == 'Hidden Zipper' || $item->item_name == 'Drawcord') && ($item->depends_on != '0')) {
                $new_item = new \StdClass();
                $new_item = clone $item;
                $size_dtls = isset($zipper_details[$new_item->cm_pi_details_id]) ? $zipper_details[$new_item->cm_pi_details_id] : [];
                $new_item->pi_size_details = collect($size_dtls)->groupBy('clr_id')->map(function ($z) {
                    $color = (object)[];
                    $color->clr_id = collect($z)->first()->clr_id;
                    $color->clr_name = collect($z)->first()->clr_name;
                    $color->pc_nine = collect($z)->first()->pc_nine;
                    $color->tape = collect($z)->groupBy('tape_id')->map(function ($t) {
                        $tape = (object)[];
                        $tape->tape_id = collect($t)->first()->tape_id;
                        $tape->tape_color = collect($t)->first()->tape_color;
                        $tape->sizes = collect($t)->map(function ($s) {
                            $product_size = explode(',', $s->mr_product_size_name);
                            $sizes =  [];
                            if (count($product_size) > 0) {

                                foreach ($product_size as $key => $value) {
                                    $size_name = preg_split("/(\/| \?|=|X|x|-)/", $value)[0];
                                    $check_size = preg_split("/(\/| \?|=|X|x|-)/", $value);
                                    $check_size_integer = end($check_size);
                                    $sizes[] = !(int) $check_size_integer ? $value : $check_size_integer;
                                }
                            }

                            $s->mr_product_size_name = count($sizes) > 0 ? rtrim(implode(', ', $sizes), ',') : '';

                            return $s;
                        });
                        $tape->rowSpan = count($t);
                        return $tape;
                    })->values();
                    $color->rowSpan = count($z);
                    return $color;
                })->values();
                foreach ($new_item->pi_size_details as $dtl1) {
                    foreach ($dtl1->tape as $dtl2) {
                        foreach ($dtl2->sizes as $dtl3) {
                            $new_item->clr_id = $dtl3->clr_id ?? null;
                            $new_item->clr_name = $dtl3->clr_name ?? null;
                            $new_item->tape_id = $dtl3->tape_id ?? null;
                            $new_item->tape_color = $dtl3->tape_color ?? null;
                            $new_item->size_length = $dtl3->size_length ?? null;
                            $new_item->mr_product_size_name = $dtl3->size_name ?? null;
                            $new_item->mr_product_size_id = null;
                            $new_item->pi_qty = $dtl3->pi_qty ?? null;
                            $new_item->pi_value = $dtl3->pi_value ?? null;
                            $new_item->pi_unit_price = $dtl3->pi_price ?? null;
                            $new_item->pc_nine = $dtl3->pc_nine ?? null;
                            $new_item->zipper_details_id = $dtl3->id ?? null;
                            $new_item->size_details_id = null;
                            $new_item->shade_name = null;
                            $new_item->shade_id = null;
                            $new_item->brand = null;
                            $new_item->brand_id = null;
                            $new_item->tex_name = null;
                            $new_item->tex_id = null;
                            $new_item->qty = null;
                            $new_item->pre_imp_qty = $con_imp_pi_data->where('cm_pi_master_id', $dtl3->cm_pi_master_id)->where('cm_pi_details_id', $dtl3->cm_pi_details_id)->where('cm_pi_zipper_details_id', $dtl3->id)->sum('qty') ?? null;
                            $new_item->garment_qty = $dtl3->qty ?? null;
                            $new_item->consumption = $dtl3->pi_unit_consumption ?? null;
                            $new_item->teeth_color = $dtl3->teeth_color ?? null;
                            $new_item->puller_color = $dtl3->puller_color ?? null;
                            $new_item->teeth_color_reference = $dtl3->teeth_color_reference ?? null;
                            $new_item->puller_color_reference = $dtl3->puller_color_reference ?? null;
                            $new_item->country_id = null;
                            $new_item->country_name = null;
                            $xy = clone $new_item;
                            $new_pi[] = $xy;
                        }
                    }
                }
            } else {
                if ($item->depends_on == '0') {
                    $item->tape_id = null;
                    $item->tape_color = null;
                    $item->size_length = null;
                    $item->pc_nine = null;
                    $item->zipper_details_id = null;
                    $item->size_details_id = null;
                    $item->shade_name = null;
                    $item->shade_id = null;
                    $item->brand = null;
                    $item->brand_id = null;
                    $item->tex_name = null;
                    $item->tex_id = null;
                    $item->qty = null;
                    $item->pre_imp_qty = $con_imp_pi_data->where('cm_pi_master_id', $item->id)->where('cm_pi_details_id', $item->cm_pi_details_id)->sum('qty') ?? null;
                    $item->teeth_color =  null;
                    $item->puller_color =  null;
                    $item->teeth_color_reference =  null;
                    $item->puller_color_reference =  null;
                    $item->country_id = null;
                    $item->country_name = null;

                    $xy = clone $item;
                    $new_pi[] = $xy;
                } else {
                    if ($item->depends_on == '1' || $item->depends_on == '4') {
                        $details = $details_size->where('booking_id', $item->booking_id);
                        // dd($details);
                        foreach ($details as $detail) {
                            // dd($item);
                            $item->clr_id = $detail->first()->clr_id ?? null;
                            $item->clr_name = $detail->first()->clr_name ?? null;
                            $item->tape_id = null;
                            $item->tape_color = null;
                            $item->size_length = null;
                            $item->pc_nine = null;
                            $item->zipper_details_id = null;
                            $item->size_details_id = $detail->first()->id ?? null;
                            $item->shade_name = null;
                            $item->shade_id = null;
                            $item->brand = null;
                            $item->brand_id = null;
                            $item->tex_name = null;
                            $item->tex_id = null;
                            $item->mr_product_size_name = $detail->first()->mr_product_size_name ?? null;
                            $item->mr_product_size_id = $detail->first()->size_id ?? null;
                            $item->pi_qty = $detail->sum('pi_qty') ?? null;
                            $item->pi_value = $detail->sum('pi_value') ?? null;
                            $item->pi_unit_price = $detail->avg('pi_price') ?? null;
                            $item->qty = null;
                            $item->pre_imp_qty = $con_imp_pi_data->where('cm_pi_master_id', $detail->first()->cm_pi_master_id)->where('cm_pi_details_id', $detail->first()->cm_pi_details_id)->where('cm_pi_size_details_id', $detail->first()->id)->sum('qty') ?? null;
                            $item->garment_qty = $detail->first()->garment_qty ?? null;
                            $item->consumption = $detail->first()->pi_unit_consumption ?? null;
                            $item->teeth_color =  null;
                            $item->puller_color =  null;
                            $item->teeth_color_reference =  null;
                            $item->puller_color_reference =  null;
                            $item->country_name =  $detail->first()->country_name ?? null;
                            $item->country_id =  $detail->first()->country_id ?? null;

                            $xy = clone $item;
                            $new_pi[] = $xy;
                        }
                    } elseif ($item->depends_on == '2') {
                        $details = $details_size->where('cm_pi_details_id', $item->cm_pi_details_id)->groupBy('size_id');
                        foreach ($details as $detail) {
                            $item->clr_id = $detail->first()->clr_id ?? null;
                            $item->clr_name = $detail->first()->clr_name ?? null;
                            $item->tape_id = null;
                            $item->tape_color = null;
                            $item->size_length = null;
                            $item->pc_nine = null;
                            $item->zipper_details_id = null;
                            $item->size_details_id = $detail->first()->id ?? null;
                            $item->shade_name = null;
                            $item->shade_id = null;
                            $item->brand = null;
                            $item->brand_id = null;
                            $item->tex_name = null;
                            $item->tex_id = null;
                            $item->mr_product_size_name = $detail->first()->mr_product_size_name ?? null;
                            $item->mr_product_size_id = $detail->first()->size_id ?? null;
                            $item->pi_qty = $detail->sum('pi_qty') ?? null;
                            $item->pi_value = $detail->sum('pi_value') ?? null;
                            $item->pi_unit_price = $detail->avg('pi_price') ?? null;
                            $item->qty = null;
                            $item->pre_imp_qty = $con_imp_pi_data->where('cm_pi_master_id', $detail->first()->cm_pi_master_id)->where('cm_pi_details_id', $detail->first()->cm_pi_details_id)->where('cm_pi_size_details_id', $detail->first()->id)->sum('qty') ?? null;
                            $item->garment_qty = $detail->first()->garment_qty ?? null;
                            $item->consumption = $detail->first()->pi_unit_consumption ?? null;
                            $item->teeth_color =  null;
                            $item->puller_color =  null;
                            $item->teeth_color_reference =  null;
                            $item->puller_color_reference =  null;
                            $item->country_name =  $detail->first()->country_name ?? null;
                            $item->country_id =  $detail->first()->country_id ?? null;
                            $xy = clone $item;
                            $new_pi[] = $xy;
                        }
                    } elseif ($item->depends_on == '3' || $item->depends_on == '5') {
                        $details = $details_size->where('cm_pi_details_id', $item->cm_pi_details_id)->groupBy('clr_id', 'size_id');
                        foreach ($details as $detail) {
                            foreach ($detail as $dtl) {

                                $item->clr_id = $dtl->clr_id ?? null;
                                $item->clr_name = $dtl->clr_name ?? null;
                                $item->tape_id = null;
                                $item->tape_color = null;
                                $item->size_length = null;
                                $item->pc_nine = null;
                                $item->zipper_details_id = null;
                                $item->size_details_id = $dtl->id ?? null;;
                                $item->shade_name = null;
                                $item->shade_id = null;
                                $item->brand = null;
                                $item->brand_id = null;
                                $item->tex_name = null;
                                $item->tex_id = null;
                                $item->mr_product_size_name = $dtl->mr_product_size_name ?? null;
                                $item->mr_product_size_id = $dtl->size_id ?? null;
                                $item->pi_qty = $dtl->pi_qty ?? null;
                                $item->pre_imp_qty = $con_imp_pi_data->where('cm_pi_master_id', $detail->first()->cm_pi_master_id)->where('cm_pi_details_id', $detail->first()->cm_pi_details_id)->where('cm_pi_size_details_id', $detail->first()->id)->sum('qty') ?? null;
                                $item->pi_value = $dtl->pi_value ?? null;
                                $item->pi_unit_price = $dtl->pi_price ?? null;
                                $item->qty = null;
                                $item->garment_qty = $dtl->garment_qty ?? null;
                                $item->consumption = $dtl->pi_unit_consumption ?? null;
                                $item->teeth_color =  null;
                                $item->puller_color =  null;
                                $item->teeth_color_reference =  null;
                                $item->puller_color_reference =  null;
                                $item->country_name =  $detail->first()->country_name ?? null;
                                $item->country_id =  $detail->first()->country_id ?? null;
                                $xy = clone $item;
                                $new_pi[] = $xy;
                            }
                        }
                    }
                }
            }
        }
        dd($mr_booking);
        dd( $mr_booking);
        dd($mr_booking, $bm_cost_bk_id);


        return $data;
    }

    public function order_to_ship_report($input)
    {
        // dd($input);
        $orders = DB::table('mr_order_entry as o')
        ->leftJoin('hr_unit as u','o.unit_id','u.hr_unit_id')
        ->leftJoin('mr_buyer as b','o.mr_buyer_b_id','b.b_id')
        ->leftJoin('mr_style as s','o.mr_style_stl_id','s.stl_id')
        ->leftJoin('mr_product_type as p','s.prd_type_id','p.prd_type_id')
        ->selectRaw("o.order_id,o.order_code,u.hr_unit_short_name as unit,b.b_name,
        s.stl_no,p.prd_type_name as product_type,DATE_FORMAT(o.pcd,'%d-%b-%Y') as pcd,
        DATE_FORMAT(o.order_delivery_date,'%d-%b-%Y') as order_delivery_date,o.order_qty")
        ->when(isset($input['unit']) && count($input['unit']),function($q) use ($input){
            $q->whereRaw('u.hr_unit_short_name IN (?)', $input['unit']);
        })
        ->when(isset($input['buyer']) && count($input['buyer']),function($q) use ($input){
            $q->whereIn('o.mr_buyer_b_id', $input['buyer']);
        })
        ->when(isset($input['style']) && count($input['style']),function($q) use ($input){
            $q->whereIn('o.mr_style_stl_id', $input['style']);
        })
        ->when(isset($input['prod_type']) && count($input['prod_type']),function($q) use ($input){
            $q->whereIn('s.prd_type_id', $input['prod_type']);
        })
        ->when(isset($input['orders']) && count($input['orders']),function($q) use ($input){
            $q->whereIn('o.order_id', $input['orders']);
        })
        ->when(isset($input['date_type']) && $input['date_type'] == "year" && isset($input['year']),function($q) use ($input){
            $start_date = date('Y-01-01',strtotime($input['year']));
            $end_date = date('Y-12-31',strtotime($input['year']));
            $q->whereBetween('o.order_delivery_date', [$start_date,$end_date]);
        })
        ->when(isset($input['date_type']) && $input['date_type'] == "month" && isset($input['year_month']),function($q) use ($input){
            $year_month = explode('-', $input['year_month']);
            $year = $year_month[0];
            $month = $year_month[1];
            $start_date = date($year.'-'.$month.'-01',strtotime($year.'-'.$month));
            $end_date = date($year.'-'.$month.'-t',strtotime($year.'-'.$month));
            $q->whereBetween('o.order_delivery_date', [$start_date,$end_date]);
        })
        ->when(isset($input['date_type']) && $input['date_type'] == "range" && isset($input['from_date']) && isset($input['to_date']),function($q) use ($input){
            $from_date = date('Y-m-d', strtotime($input['from_date']));
            $to_date = date('Y-m-d', strtotime($input['to_date']));
            $q->whereBetween('o.order_delivery_date', [$from_date, $to_date]);
        })
        ->where('o.order_qty','>',0)
        ->orderBy('o.pcd','asc')
        ->orderBy('o.order_delivery_date','asc')
        ->get();

        $order_ids = collect($orders)->pluck('order_id')->all();
        $chunkSize = 500;
        $order_prod = collect([]);
        $order_pack = collect([]);
        $order_ship = collect([]);
        $order_sales = collect([]);
        foreach (array_chunk($order_ids, $chunkSize) as $chunk) {
            // $pos = DB::table('mr_purchase_order as po')
            // ->selectRaw("
            // po.mr_order_entry_order_id as order_id,
            // (SELECT COALESCE(SUM(dp.prod_qty), 0) FROM daily_productions as dp WHERE dp.po_id = po.po_id AND dp.status = 'Out' AND dp.mr_operation_type_id = '1') as po_cutting,
            // (SELECT COALESCE(SUM(dp.prod_qty), 0) FROM daily_productions as dp WHERE dp.po_id = po.po_id AND dp.status = 'Out' AND dp.mr_operation_type_id = '2') as po_sewing,
            // (SELECT COALESCE(SUM(dp.prod_qty), 0) FROM daily_productions as dp WHERE dp.po_id = po.po_id AND dp.status = 'Out' AND dp.mr_operation_type_id = '9') as po_wash,
            // (SELECT COALESCE(SUM(dp.prod_qty), 0) FROM daily_productions as dp WHERE dp.po_id = po.po_id AND dp.status = 'Out' AND dp.mr_operation_type_id = '3') as po_finishing,
            // (SELECT COALESCE(SUM(dp.packing_qty), 0) FROM mbm_production.pr_po_packing as dp WHERE dp.po_id = po.po_id AND dp.lock_status = '1') as po_packing,
            // (SELECT COALESCE(SUM(dp.shift_qty), 0) FROM mbm_production.pr_challan_child as dp WHERE dp.po_id = po.po_id) as po_ship_qty,
            // (SELECT COALESCE(SUM(epo.inv_qty), 0) FROM mbmcomm.export_child_po_info as epo WHERE epo.mr_purchase_order_id = po.po_id AND epo.export_master_id != 0) as sales_qty,
            // REPLACE(FORMAT((SELECT COALESCE(SUM(epo.value), 0) FROM mbmcomm.export_child_po_info as epo WHERE epo.mr_purchase_order_id = po.po_id AND epo.export_master_id != 0), 2), ',', '') as sales_value
            // ")
            // ->whereIn('po.mr_order_entry_order_id', $chunk)
            // ->get();
            $prod = DB::table('mr_purchase_order as po')
            ->selectRaw("
                po.mr_order_entry_order_id as order_id,
                SUM(CASE WHEN dp.status = 'Out' AND dp.mr_operation_type_id = '1' THEN dp.prod_qty ELSE 0 END) as po_cutting,
                SUM(CASE WHEN dp.status = 'Out' AND dp.mr_operation_type_id = '2' THEN dp.prod_qty ELSE 0 END) as po_sewing,
                SUM(CASE WHEN dp.status = 'Out' AND dp.mr_operation_type_id = '9' THEN (dp.prod_qty - dp.rewash_qty) ELSE 0 END) as po_wash,
                SUM(CASE WHEN dp.status = 'Out' AND dp.mr_operation_type_id = '3' THEN dp.prod_qty ELSE 0 END) as po_finishing
            ")
            ->leftJoin('daily_productions as dp', function ($join) {
                $join->on('dp.po_id', '=', 'po.po_id')
                    ->where('dp.status', '=', 'Out');
            })
            ->whereIn('po.mr_order_entry_order_id', $chunk)
            ->groupBy('po.mr_order_entry_order_id')
            ->get();
            $order_prod = collect($order_prod)->merge($prod);

            $pack = DB::table('mr_purchase_order as po')
            ->selectRaw("po.mr_order_entry_order_id as order_id, SUM(CASE WHEN pp.lock_status = '1' THEN pp.packing_qty ELSE 0 END) as po_packing")
            ->leftJoin('mbm_production.pr_po_packing as pp', 'pp.po_id', '=', 'po.po_id')
            ->whereIn('po.mr_order_entry_order_id', $chunk)
            ->groupBy(
                'po.mr_order_entry_order_id'
            )
            ->get();
            $order_pack = collect($order_pack)->merge($pack);

            $ship = DB::table('mr_purchase_order as po')
            ->selectRaw("po.mr_order_entry_order_id as order_id, SUM(pc.shift_qty) as po_ship_qty")
            ->leftJoin('mbm_production.pr_challan_child as pc', 'pc.po_id', '=', 'po.po_id')
            ->whereIn('po.mr_order_entry_order_id', $chunk)
            ->groupBy(
                'po.mr_order_entry_order_id'
            )
            ->get();
            $order_ship = collect($order_ship)->merge($ship);

            $sales = DB::table('mr_purchase_order as po')
            ->selectRaw("po.mr_order_entry_order_id as order_id, SUM(CASE WHEN epo.export_master_id != 0 THEN epo.inv_qty ELSE 0 END) as sales_qty,
            REPLACE(FORMAT(SUM(CASE WHEN epo.export_master_id != 0 THEN epo.value ELSE 0 END), 2), ',', '') as sales_value")
            ->leftJoin('mbmcomm.export_child_po_info as epo', function ($join) {
                $join->on('epo.mr_purchase_order_id', '=', 'po.po_id')
                    ->where('epo.export_master_id', '!=', 0);
            })
            ->whereIn('po.mr_order_entry_order_id', $chunk)
            ->groupBy(
                'po.mr_order_entry_order_id'
            )
            ->get();

            $order_sales = collect($order_sales)->merge($sales);

        }
        $order_prod = collect($order_prod)->values()->keyBy('order_id')->all();
        $order_pack = collect($order_pack)->values()->keyBy('order_id')->all();
        $order_ship = collect($order_ship)->values()->keyBy('order_id')->all();
        $order_sales = collect($order_sales)->values()->keyBy('order_id')->all();
        $order_pos = [];
        foreach ([$order_prod, $order_pack, $order_ship, $order_sales] as $array) {
            foreach ($array as $orderId => $value) {
                if (!isset($order_pos[$orderId])) {
                    $order_pos[$orderId] = (array)$value;
                } else {
                    $order_pos[$orderId] = array_merge($order_pos[$orderId], (array)$value);
                }
            }
        }

        $data = [];
        $data['orders'] = $orders;
        $data['order_po'] = $order_pos;

        return $data;
    }

    public function orderBomDetailReport(int $order_id)
    {

        $supplier = supplier_by_id();
        $bom_costing = DB::table('mr_order_bom_costing_booking as ob')
        ->leftJoin('mr_cat_item as i','ob.mr_cat_item_id','i.id')
        ->select('ob.id','ob.mr_cat_item_id','i.item_name','ob.uom','ob.garments_qty', 'ob.precost_req_qty',
        DB::raw('CASE WHEN ob.mr_material_category_mcat_id = "1" THEN "Fabric" ELSE "Trims" END as category'),
        DB::raw('FORMAT(((ob.consumption / 100) * IFNULL(ob.extra_percent,0)) + ob.consumption, 4) as consumption'))
        ->where('ob.order_id', $order_id)
        ->orderBy('ob.mr_material_category_mcat_id', 'asc')
        ->get();

        $booking_details = collect(DB::table('mr_booking')
        ->select('mr_order_bom_costing_booking_id as bom_costing_id', 'mr_booking_id', 'booking_qty','booking_value')
        ->where('order_id', $order_id)
        ->get()
        ->groupBy('bom_costing_id'))->map(function($q){
            return (Object)[
                'booking_qty' => collect($q)->sum('booking_qty'),
                'booking_value' => number_format(collect($q)->sum('booking_value'),2,'.','')
            ];
        });

        $pi_details = DB::table('cm_pi_details as cd')
        ->leftJoin('cm_pi_master as cm', 'cd.pi_id', 'cm.id')
        ->select('cd.pi_id','cm.pi_no', 'cd.mr_order_bom_costing_booking_id as bom_costing_id',
        'cd.pi_qty', 'cd.pi_value', 'cm.btb_status', 'cd.id as pi_details_id', 'cm.mr_supplier_sup_id as sup_id','cm.ref_pi_id',
        DB::raw("(SELECT SUM(icp.qty) FROM mbmcomm.import_child_pi as icp WHERE icp.cm_pi_details_id = cd.id) as import_qty"),
        DB::raw("(SELECT REPLACE(FORMAT(IFNULL(SUM(icp.imp_value),0),2),',','') FROM mbmcomm.import_child_pi as icp WHERE icp.cm_pi_details_id = cd.id) as imp_value"),
        DB::raw("(SELECT GROUP_CONCAT(icp.id SEPARATOR ',')
        FROM mbmcomm.import_child_pi as icp WHERE icp.cm_pi_details_id = cd.id
        GROUP BY icp.cm_pi_details_id) as import_child_pi"))
        ->where('cd.order_id', $order_id)
        ->get();

        $ref_pi_ids = collect($pi_details)->pluck('ref_pi_id')->all();
        $pi_details = collect($pi_details)->whereNotIn('pi_id',$ref_pi_ids);
        // $piIds      = collect($pi_details)->pluck('pi_id');

        $gate_in_details = collect(DB::table('mbm_store_inventory.gate_in_details as gi')
        ->leftJoin('mbm_store_inventory.gate_in as g','gi.gate_in_id','g.id')
        ->leftJoin('mbmcomm.import_child_item_details as icd','gi.import_child_details_id','icd.id')
        ->select('gi.id','gi.cm_pi_details_id','gi.receive_qty','gi.import_child_details_id',
        'g.receive_date',
        DB::raw("REPLACE(FORMAT(IFNULL((icd.imp_value/icd.qty) * gi.receive_qty,0),2),',','') as imp_value"),
        DB::raw("(SELECT REPLACE(FORMAT(IFNULL(cpd.pi_unit_price,0),4),',','') FROM cm_pi_details as cpd WHERE cpd.id = gi.cm_pi_details_id) as pi_unit_price"))
        ->where('gi.order_id', $order_id)
        ->get())->map(function($q){
            if(empty($q->import_child_details_id))
            {
                $q->imp_value = number_format($q->receive_qty * $q->pi_unit_price,2,'.','');
            }
            return $q;
        });

        $pi_details = collect($pi_details)->map(function($q) use ($gate_in_details){
            $q->received_qty = collect($gate_in_details)->where('cm_pi_details_id',$q->pi_details_id)->sum('receive_qty');
            $q->received_value = collect($gate_in_details)->where('cm_pi_details_id',$q->pi_details_id)->sum('imp_value');
            $q->gate_in_details_id = rtrim(implode(',',collect($gate_in_details)->where('cm_pi_details_id',$q->pi_details_id)->pluck('id')->all()),',');
            $q->receive_date = collect($gate_in_details)->count() > 0 ? collect($gate_in_details)->sortByDesc('receive_date')->first()->receive_date : '';
            $q->btb_qty = $q->btb_status == 1 ? $q->pi_qty : 0;
            $q->btb_value = $q->btb_status == 1 ? $q->pi_value : 0;
            return $q;
        });

        $pi_details = $pi_details->groupBy('bom_costing_id')->map(function($q,$key){
            $receive_date = collect($q)->sortByDesc('receive_date')->first()->receive_date;
            $import_child_pi = collect($q)->pluck('import_child_pi')->filter()->values()->all();
            $gate_in_details_id = collect($q)->pluck('gate_in_details_id')->filter()->values()->all();

            $import_child_piMergedArray = [];
            if(count($import_child_pi) > 0){
                foreach ($import_child_pi as $values) {
                    $import_child_piMergedArray = array_merge($import_child_piMergedArray, explode(',', $values));
                }
            }
            $gate_in_detailsMergedArray = [];
            if(count($gate_in_details_id) > 0){
                foreach ($gate_in_details_id as $values) {
                    $gate_in_detailsMergedArray = array_merge($gate_in_detailsMergedArray, explode(',', $values));
                }
            }

            return (Object)[
                "pi_qty"=> collect($q)->sum('pi_qty'),
                "pi_value"=> number_format(collect($q)->sum('pi_value'),2,'.',''),
                "btb_qty" => collect($q)->sum('btb_qty'),
                "btb_value" => number_format(collect($q)->sum('btb_value'),2,'.',''),
                "import_qty"=> collect($q)->sum('import_qty'),
                "imp_value"=> number_format(collect($q)->sum('imp_value'),2,'.',''),
                "received_qty"=> collect($q)->sum('received_qty'),
                "received_value"=> number_format(collect($q)->sum('received_value'),2,'.',''),
                'receive_date' => $receive_date,
                'import_child_pi' => $import_child_piMergedArray,
                'gate_in_details_id' => $gate_in_detailsMergedArray,
                'pi_id' => collect($q)->pluck('pi_id')->all()
            ];
            return $key;
        });
        $data['bom_costing'] = $bom_costing;
        $data['booking_details'] = $booking_details;
        $data['pi_details'] = $pi_details;
        return response()->json($data);

    }

    public function orderItemDetailReport(Request $request)
    {
        // dd($request->all());
        $type = $request->type;
        $data['item_details'] = [];

        $pi_details = DB::table('cm_pi_details as cd')
        ->leftJoin('cm_pi_master as cm', 'cd.pi_id', 'cm.id')
        ->leftJoin('mr_supplier as sup', 'cm.mr_supplier_sup_id', 'sup.sup_id')
        ->leftJoin('mr_cat_item as j', 'cd.mr_cat_item_id', 'j.id')
        ->leftJoin('uom', 'cd.uom', 'uom.id')
        ->select('cd.id','cd.pi_id','cd.mr_order_bom_costing_booking_id as bom_costing_id',
        'cd.pi_qty', 'cd.pi_unit_price','cd.pi_value','sup.sup_name','cm.pi_no',DB::raw("DATE_FORMAT(cm.pi_date,'%d-%b-%Y') as pi_date"),'j.item_name','uom.measurement_short_name as uom_name','cd.depends_on','cm.mr_buyer_b_id')
        ->where('cd.mr_order_bom_costing_booking_id', $request->bom_id)
        ->get()->keyBy('pi_id');

        $data['pi_details'] = collect($pi_details)->groupBy('pi_id')->map(function($q){
            $pi = collect($q)->first();
            return (Object)[
                'pi_no'=> $pi->pi_no,
                'pi_date'=> $pi->pi_date,
                'sup_name'=> $pi->sup_name,
                'pi_qty'=> collect($q)->sum('pi_qty'),
                'pi_value'=> number_format(collect($q)->sum('pi_value'),2,'.',''),
            ];
        })->values();
        $data['btb_details'] = [];
        if(count($request->pi_ids))
        {
            $btb_child_pi = collect(DB::table('mbmcomm.btb_child_pi as bcp')
                ->leftJoin('cm_pi_master as cpm','bcp.cm_pi_master_id','cpm.id')
                ->leftJoin('mbmcomm.btb_child as bc','bcp.btb_child_id','bc.id')
                ->leftJoin('mbmcomm.btb_master as b','bcp.btb_master_id','b.id')
                ->leftJoin('mr_supplier as s','b.mr_supplier_id','s.sup_id')
                ->whereIn('cm_pi_master_id',$request->pi_ids)
                ->selectRaw("bcp.btb_master_id,bcp.btb_child_id,b.lc_number,bc.amend_no,bcp.cm_pi_master_id,cpm.pi_no,s.sup_name")
                ->get())->groupBy('btb_master_id')->map(function($b) use ($pi_details){
                    $btb = (Object)[];
                    $btb->lc_no = collect($b)->first()->lc_number;
                    $btb->sup_name = collect($b)->first()->sup_name;
                    $btb->amends  = collect($b)->groupBy('btb_child_id')->map(function($q) use ($pi_details){
                        $amend = (Object)[];
                        $amend->amend_no = collect($q)->first()->amend_no;
                        $amend->pi_list = collect($q)->map(function($p) use ($pi_details){
                            $p->qty =  isset($pi_details[$p->cm_pi_master_id]) ? $pi_details[$p->cm_pi_master_id]->pi_qty : 0;
                            $p->value =  isset($pi_details[$p->cm_pi_master_id]) ? $pi_details[$p->cm_pi_master_id]->pi_value : 0;
                            return $p;
                        })->values();
                        return $amend;
                    })->values();
                    return $btb;
                })->values();
            $data['btb_details'] = $btb_child_pi;
        }
        $data['consignment_details'] = [];
        if(count($request->import_child_pi_ids) > 0)
        {
            $data['consignment_details'] = DB::table('mbmcomm.import_child_pi as icp')
                            ->leftJoin('mbmcomm.import_child as ic','icp.import_child_id','ic.id')
                            ->leftJoin('mbmcomm.import_master as im','ic.import_id','im.id')
                            ->leftJoin('mbmcomm.btb_master as btb','im.btb_master_id','btb.id')
                            ->leftJoin('cm_pi_master as cpm','icp.cm_pi_master_id','cpm.id')
                            ->leftJoin('mr_supplier as s','btb.mr_supplier_id','s.sup_id')
                            ->whereIn('icp.id',$request->import_child_pi_ids)
                            ->selectRaw("SUM(icp.qty) as qty,SUM(icp.imp_value) as value,btb.lc_number as lc_no,im.transp_doc_no1 as bl_no,s.sup_name,cpm.pi_no")
                            ->groupBy('icp.cm_pi_details_id')
                            ->get();
        }

        $data['store_info'] = [];

        if(count($request->gate_in_details_id) > 0)
        {
            $gate_in = collect(DB::table('mbm_store_inventory.gate_in_details AS gid')
            ->leftJoin('mbm_store_inventory.gate_in AS g', 'gid.gate_in_id', 'g.id')
            ->leftJoin('mbmcomm.import_child_item_details as pid', 'gid.import_child_details_id', 'pid.id')
            ->leftJoin('cm_pi_details as b', 'gid.cm_pi_details_id', 'b.id')
            ->whereIn('gid.id',$request->gate_in_details_id)
            ->where('gid.receive_qty','>',0)
            ->select('g.challan_no','g.package','gid.receive_qty','gid.roll_qty',
            DB::raw("DATE_FORMAT(g.receive_date,'%d-%b-%Y') as receive_date"),
            DB::raw("REPLACE(FORMAT(IFNULL((pid.imp_value/pid.qty) * gid.receive_qty,0),2),',','') as receive_value"),
            DB::raw("REPLACE(FORMAT(IFNULL(b.pi_unit_price * gid.receive_qty,0),2),',','') as dreceive_value")
            )
            ->get())->groupBy('challan_no')->map(function($q,$challan_no){
                $challan = collect($q)->first();
                return (Object)[
                    'challan_no' => $challan_no,
                    'receive_date' => $challan->receive_date,
                    'receive_qty' => collect($q)->sum('receive_qty'),
                    'roll_qty' => collect($q)->sum('roll_qty'),
                    'receive_value' => number_format(collect($q)->sum('receive_value'),2,'.',''),
                    'dreceive_value' => number_format(collect($q)->sum('dreceive_value'),2,'.',''),
                ];
            })->values();
            $data['store_info'] = $gate_in;
        }


        // if($request->category == 'Fabric'){

        //     if(count($request->gate_in_details_id) > 0)
        //     {
        //         $fabric_inspection = DB::table('mbm_store_inventory.st_inspection_fabric AS f')
        //         ->select(
        //             'f.*',
        //             'im.imp_code',
        //             'im.inv_no',
        //             's.sup_name',
        //             'b.b_name',
        //             'b.b_id',
        //             'g.package',
        //             'st.stl_no',
        //             'g.challan_no',
        //             'g.id as gate_id',
        //             'g.shrinkage_sheet',
        //             'gid.gate_in_id',
        //             // DB::raw('ROUND(sum(f.inv_yds),2) as total_inv_yds'),
        //             DB::raw("CONCAT(CONCAT(gid.gate_in_id,'_',CONCAT(f.reference_clr_id,'_',CONCAT(REPLACE(f.clr_name,' ','_'),'_',f.reference_clr_code))),'_',f.stl_id) as ref_code"),
        //             'clr.clr_name',
        //             'gid.art_id',
        //             'art.art_name',
        //             'f.clr_name as ref_clr_name'
        //         )
        //         ->leftJoin('mbm_store_inventory.gate_in_details AS gid', 'f.gi_child_id', 'gid.id')
        //         ->leftJoin('mbm_store_inventory.gate_in AS g', 'gid.gate_in_id', 'g.id')
        //         ->leftJoin('mbmcomm.import_master AS im', 'gid.import_master_id', 'im.id')
        //         ->leftJoin('mr_supplier AS s', 'g.mr_supplier_id', 's.sup_id')
        //         ->leftJoin('mr_buyer AS b', 'g.mr_buyer_b_id', 'b.b_id')
        //         ->leftJoin('mr_style AS st', 'f.stl_id', 'st.stl_id')
        //         ->leftJoin('mr_material_color AS clr', 'f.clr_id', 'clr.clr_id')
        //         ->leftJoin('mr_article AS art', 'gid.art_id', 'art.id')
        //         ->whereIN('f.gi_child_id',$request->gate_in_details_id)
        //         ->whereNotNull('f.clr_name')
        //         ->whereNotNull('f.reference_clr_code')
        //         ->orderBy('f.id', 'asc')
        //         // ->where('g.challan_no','IP230810012')
        //         // ->groupBy(['g.challan_no', 'f.reference_clr_id',  'f.clr_name','f.reference_clr_code' ])
        //         ->get();
        //         $data['fabric_inspection'] = collect($fabric_inspection)->groupBy('ref_code')->map(function ($q) {
        //             $data = (object)[];
        //             $data = collect($q)->first();
        //             $data->total_roll = collect($q)->count();
        //             $data->total_inv_yds = number_format(collect($q)->sum('inv_yds'), 2, '.', ',');
        //             return $data;
        //         })->values()->all();
        //     }
        // }else{
        //     $data['accessories_info'] = $this->store_accessories_details($request);
        // }

        return $data;
    }

    protected function item_pi_details($pi_details)
    {
        $item_list = ['Zipper', 'Hidden Zipper','Drawcord','Draw Cord', 'Thread','D-core'];
        $group_pi = collect($pi_details)->groupBy('pi_id')->map(function($q){
            $first_item = collect($q)->first();
            return (Object)[
                'pi_no' => $first_item->pi_no,
                'sup_name'=> $first_item->sup_name,
                'items' => $q
            ];
        });

        foreach ($group_pi as $pi) {
            foreach ($pi->items as $item) {
                $size_data = DB::table('cm_pi_size_details as zd')
                        ->leftJoin('mr_material_color as c', 'zd.clr_id', 'c.clr_id')
                        ->leftJoin('mr_supplier_shades as s', 'zd.shade_id', 's.id')
                        ->leftJoin('mr_thread_brand as b', 'zd.brand', 'b.id')
                        ->leftJoin('mr_tex_count as tx', 'zd.tex_id', 'tx.id')
                        ->leftJoin('mr_product_size as si', 'zd.size_id', 'si.id')
                        ->leftJoin('mr_purchase_order as d', 'zd.po_id', 'd.po_id')
                        ->where('zd.cm_pi_details_id', $item->id)
                        ->select(
                            'zd.*',
                            'c.clr_name',
                            's.shade_name',
                            'b.name as brand_name',
                            'tx.tex_name',
                            'tx.length',
                            'si.mr_product_pallete_name as size_name',
                            'd.remarks as pc_nine'
                        )
                        ->get();
                if (in_array($item->item_name, $item_list)) {
                    if ($item->item_name == 'Thread' || $item->item_name == 'D-core') {

                        $details = collect([]);
                        $with_color = collect($size_data)->where('clr_id', '<>', 0);
                        if (count($with_color) > 0) {
                            $with_color = collect($with_color)->groupBy('clr_id')->map(function ($q) {
                                $sd = (object) [];
                                $sd->clr_id = collect($q)->first()->clr_id;
                                $sd->clr_name = collect($q)->first()->clr_name;
                                $sd->pc_nine = collect($q)->first()->pc_nine;
                                $sd->shades = collect($q)->map(function ($sd) {
                                    $sd->shade_text = $sd->shade_id . '_' . $sd->remarks;
                                    return $sd;
                                })->groupBy('shade_text')->map(function ($sd) {
                                    $shade = (object) [];
                                    $shade->shade_id = collect($sd)->first()->shade_id;
                                    $shade->shade_name = collect($sd)->first()->shade_name;
                                    $shade->remarks = collect($sd)->first()->remarks;
                                    $shade->texes = $sd;
                                    $shade->rowSpan = count($shade->texes);
                                    return $shade;
                                })->values();
                                $sd->rowSpan = collect($sd->shades)->sum('rowSpan');
                                return $sd;
                            });
                            $details = collect($details)->merge($with_color);
                        }

                        $without_color = collect($size_data)->where('clr_id', 0);
                        if (count($without_color) > 0) {
                            // dd(collect($without_color)->where('import_child_item_details_id', $item->import_child_details_id)->groupBy('garment_qty'));
                            $without_color = collect($without_color)->groupBy('garment_qty')->map(function ($q) {
                                $sd = (object) [];
                                $sd->clr_id = '';
                                $sd->clr_name = '';
                                $sd->pc_nine = '';
                                $sd->shades = collect($q)->map(function ($sd) {
                                    $sd->shade_text = $sd->shade_id . '_' . $sd->remarks;
                                    return $sd;
                                })->groupBy('shade_text')->map(function ($sd) {
                                    $shade = (object) [];
                                    $shade->shade_id = collect($sd)->first()->shade_id;
                                    $shade->shade_name = collect($sd)->first()->shade_name;
                                    $shade->remarks = collect($sd)->first()->remarks;
                                    $shade->texes = $sd;
                                    $shade->rowSpan = count($shade->texes);
                                    return $shade;
                                })->values();
                                $sd->rowSpan = collect($sd->shades)->sum('rowSpan');
                                return $sd;
                            });
                            $details = collect($details)->merge($without_color);
                        }
                        $size_details = $details;
                    } else {
                        $zipper_size_data = DB::table('cm_pi_zipper_details as zd')
                        ->leftJoin('mr_material_color as c', 'zd.clr_id', 'c.clr_id')
                        ->leftJoin('mr_tape_color as t', 'zd.tape_id', 't.id')
                        ->leftJoin('mr_purchase_order as d', 'zd.po_id', 'd.po_id')
                        ->where('zd.cm_pi_details_id', $item->id)
                        ->select(
                            'zd.*',
                            'c.clr_name',
                            't.tape_color',
                            'd.remarks as pc_nine'
                        )
                        ->get();
                        $size_details = collect($zipper_size_data)->groupBy('clr_id')->map(function ($q) {
                            $color = (object) [];
                            $color->clr_id = collect($q)->first()->clr_id;
                            $color->clr_name = collect($q)->first()->clr_name;
                            $color->pc_nine = collect($q)->first()->pc_nine;
                            $color->tape = collect($q)->groupBy('tape_id')->map(function ($t) {
                                $tape = (object) [];
                                $tape->tape_id = collect($t)->first()->tape_id;
                                $tape->tape_color = collect($t)->first()->tape_color;
                                $tape->tape_qty = collect($t)->sum('pi_qty');
                                $tape->tape_value = number_format(collect($t)->sum('pi_value'),2,'.','');
                                $tape->sizes = $t;
                                $tape->rowSpan = count($t);
                                return $tape;
                            })->values();
                            $color->rowSpan = count($q);
                            return $color;
                        })->values();
                    }

                    $item->size_details = $size_details;
                }else{
                    if ($item->depends_on == 1 || $item->depends_on == 2 || $item->depends_on == 3 || $item->depends_on == 5) {
                        $item->size_details = $size_data;
                        $item->rowSpan = count($size_data);
                    } else {
                        $item->size_details = [];
                        $item->rowSpan = 1;
                    }
                }
            }
        }

        return $group_pi;
    }

    protected function store_accessories_details($data)
    {

        $item_list = ['Zipper', 'Hidden Zipper','Drawcord','Draw Cord', 'Thread','D-core'];
        $items = DB::table('mbm_store_inventory.gate_in_details as a')
            ->leftJoin('mbm_store_inventory.st_accessories_inspection as acc', 'a.id', 'acc.gi_child_id')
            ->leftJoin('mbm_store_inventory.gate_in as g', 'a.gate_in_id', 'g.id')
            ->leftJoin('mbmcomm.import_child_item_details as pid', 'a.import_child_details_id', 'pid.id')
            ->leftJoin('mr_cat_item as j', 'a.mr_cat_item_id', 'j.id')
            ->leftJoin('mr_material_color as c', 'a.clr_id', 'c.clr_id')
            // ->leftJoin('mr_article as k', 'pid.art_id', 'k.id')
            ->leftJoin('uom as i', 'a.pi_uom_id', 'i.id')
            ->select(
                'a.*',
                'acc.id as acc_inspection_id',
                'acc.acc_code',
                'j.item_name',
                'g.challan_no',
                'g.mr_buyer_b_id',
                'g.direct_status',
                'g.d_gate_in_master_id',
                'a.depends_on as g_depends_on',
                'a.garment_qty as g_garment_qty',
                'a.consumption as g_consumption',
                'c.clr_name',
                'i.measurement_short_name as uom_name',
                'i.measurement_short_name as uom',
                'pid.pi_qty',
                'pid.depends_on as p_depends_on',
                'acc.received_qty',DB::raw("REPLACE(FORMAT(IFNULL((pid.imp_value/pid.qty) * a.receive_qty,0),2),',','') as imp_value"),
                'pid.garment_qty as p_garment_qty',
                'pid.consumption as p_consumption'
            )
            ->where('acc.received_qty', '>', 0)
            ->whereIn('a.id', $data->gate_in_details_id)
            ->get();

        $gate_ins = collect($items)->groupBy('gate_in_id')->map(function ($g) {
            return (Object)[
                'challan_no' => collect($g)->first()->challan_no,
                'items' =>  collect($g)->map(function($q){
                    $q->pi_qty = $q->direct_status == '1' ? $q->import_child_pi_qty : $q->pi_qty;
                    $q->depends_on = $q->direct_status == '1' ? $q->g_depends_on : $q->p_depends_on;
                    $q->garment_qty = $q->direct_status == '1' ? $q->g_garment_qty : $q->p_garment_qty;
                    $q->consumption = $q->direct_status == '1' ? $q->g_consumption : $q->p_consumption;
                    return $q;
                })
            ];
        });

        foreach ($gate_ins as $gate_in) {
            if (collect($gate_in->items)->first()->direct_status == "1") {

                $item_wise_pi_data = collect($this->getItemWisePiData($gate_in));

                $size_data = [];

                foreach ($item_wise_pi_data as $pi) {
                    // dd($pi);
                    $pi_info = (object)[
                        'id' => null,
                        'import_child_id' => null,
                        'cm_pi_master_id' => $pi->id ?? null,
                        'cm_pi_details_id' => $pi->cm_pi_details_id ?? null,
                        'mr_cat_item_id' => $pi->mr_cat_item_id ?? null,
                        'mr_cat_item_mcat_id' => $pi->mr_cat_item_mcat_id ?? null,
                        'clr_id' => $pi->clr_id ?? null,
                        'tape_id' => $pi->tape_id ?? null,
                        'size_length' => $pi->size_length ?? null,
                        'pc_nine' => $pi->pc_nine ?? null,
                        'shade_id' => $pi->shade_id ?? null,
                        'brand_id' => $pi->brand_id ?? null,
                        'brand' => $pi->brand ?? null,
                        'tex_id' => $pi->tex_id ?? null,
                        'uom' => $pi->uom ?? null,
                        'mr_product_size_id' => $pi->mr_product_size_id ?? null,
                        'mr_product_size_name' => $pi->mr_product_size_name ?? null,
                        'order_id' => $pi->order_id ?? null,
                        'pi_qty' => $pi->pi_qty ?? null,
                        'receive_qty' => $pi->receive_qty ?? 0,
                        'pi_value' => $pi->pi_value ?? null,
                        'imp_value' => $pi->imp_value ?? null,
                        'pi_unit_price' => $pi->pi_unit_price ?? null,
                        'stl_description' => $pi->stl_description ?? null,
                        'stl_description' => $pi->stl_description ?? null,
                        'qty' => null,
                        'depends_on' => $pi->depends_on ?? null,
                        'created_at' => null,
                        'updated_at' => null,
                        'import_child_item_details_id' => null,
                        'garment_qty' => $pi->garment_qty ?? null,
                        'consumption' => $pi->consumption ?? null,
                        'teeth_color' => $pi->teeth_color ?? null,
                        'puller_color' => $pi->puller_color ?? null,
                        'teeth_color_reference' => $pi->teeth_color_reference ?? null,
                        'puller_color_reference' => $pi->puller_color_reference ?? null,
                        'puller_color_reference' => $pi->puller_color_reference ?? null,
                        'imp_uom' => $pi->uom ?? null,
                        'cm_pi_size_details_id' => $pi->size_details_id ?? null,
                        'cm_pi_zipper_details_id' => $pi->zipper_details_id ?? null,
                        'country_id' => $pi->country_id ?? null,
                        'uom_name' => $pi->measurement_short_name ?? null,
                        'clr_name' => $pi->clr_name ?? null,
                        'tape_color' => $pi->tape_color ?? null,
                        'shade_name' => $pi->shade_name ?? null,
                        'tex_name' => $pi->tex_name ?? null,
                        'length' => $pi->size_length ?? null,
                        'size_name' => $pi->mr_product_size_name ?? null,
                        'pi_no' => $pi->pi_no ?? null,

                    ];
                    $size_data[] = $pi_info;
                }
                // dd($size_data);
                $size_data = collect($size_data);
            } else {
                $import_child_details_id = collect($gate_in->items)->pluck('import_child_details_id')->all();
                $size_data = DB::table('mbmcomm.import_child_pi as zd')
                    ->leftJoin('mr_material_color as c', 'zd.clr_id', 'c.clr_id')
                    ->leftJoin('mbm_store_inventory.st_accessories_details as acc', 'zd.id', 'acc.import_child_pi_id')
                    ->leftJoin('mr_supplier_shades as s', 'zd.shade_id', 's.id')
                    ->leftJoin('mr_thread_brand as b', 'zd.brand', 'b.id')
                    ->leftJoin('mr_tex_count as tx', 'zd.tex_id', 'tx.id')
                    ->leftJoin('mr_tape_color as t', 'zd.tape_id', 't.id')
                    ->leftJoin('mr_product_size as si', 'zd.mr_product_size_id', 'si.id')
                    ->leftJoin('uom', 'zd.uom', 'uom.id')
                    ->leftJoin('cm_pi_master as pim', 'zd.cm_pi_master_id', 'pim.id')
                    ->whereIn('zd.import_child_item_details_id', $import_child_details_id)
                    ->select(
                        'zd.*',
                        'uom.measurement_short_name as uom_name',
                        'c.clr_name',
                        't.tape_color',
                        's.shade_name',
                        'tx.tex_name',
                        'tx.length',
                        'acc.receive_qty',
                        'si.mr_product_pallete_name as size_name',
                        'pim.pi_no',DB::raw("REPLACE(FORMAT(IFNULL(zd.pi_unit_price * acc.receive_qty,0),2),',','') as imp_value"),
                    )
                    ->get();
            }
            foreach ($gate_in->items as $item) {
                $st_accessories_details_data = DB::table('mbm_store_inventory.st_accessories_details')
                    ->where('gate_in_details_id', $item->id)
                    ->get();

                if (in_array($item->item_name, $item_list)) {
                    if ($item->item_name == 'Thread' || $item->item_name == 'D-core') {
                        $details = collect([]);
                        $with_color = collect($size_data)->where('clr_id', '<>', 0);
                        if (count($with_color) > 0) {
                            $with_color = collect($with_color)->where('import_child_item_details_id', $item->import_child_details_id)->groupBy('clr_id')->map(function ($q) {
                                $sd = (object) [];
                                $sd->clr_id = collect($q)->first()->clr_id;
                                $sd->clr_name = collect($q)->first()->clr_name;
                                $sd->pc_nine = collect($q)->first()->pc_nine;
                                $sd->shades = collect($q)->map(function ($sd) {
                                    $sd->shade_text = $sd->shade_id . '_' . $sd->stl_description;
                                    return $sd;
                                })->groupBy('shade_text')->map(function ($sd) {
                                    $shade = (object) [];
                                    $shade->shade_id = collect($sd)->first()->shade_id;
                                    $shade->shade_name = collect($sd)->first()->shade_name;
                                    $shade->remarks = collect($sd)->first()->stl_description;
                                    $shade->texes = collect($sd)->map(function ($t) {
                                        $t->receive_qty = optional($t)->receive_qty ? optional($t)->receive_qty : 0;
                                        return $t;
                                    });
                                    $shade->rowSpan = count($shade->texes);
                                    return $shade;
                                })->values();
                                $sd->rowSpan = collect($sd->shades)->sum('rowSpan');
                                return $sd;
                            });
                            $details = collect($details)->merge($with_color);
                        }

                        $without_color = collect($size_data)->where('clr_id', 0);
                        if (count($without_color) > 0) {
                            // dd(collect($without_color)->where('import_child_item_details_id', $item->import_child_details_id)->groupBy('garment_qty'));
                            $without_color = collect($without_color)->where('import_child_item_details_id', $item->import_child_details_id)->groupBy('garment_qty')->map(function ($q) {
                                $sd = (object) [];
                                $sd->clr_id = '';
                                $sd->clr_name = '';
                                $sd->pc_nine = '';
                                $sd->shades = collect($q)->map(function ($sd) {
                                    $sd->shade_text = $sd->shade_id . '_' . $sd->stl_description;
                                    return $sd;
                                })->groupBy('shade_text')->map(function ($sd) {
                                    $shade = (object) [];
                                    $shade->shade_id = collect($sd)->first()->shade_id;
                                    $shade->shade_name = collect($sd)->first()->shade_name;
                                    $shade->remarks = collect($sd)->first()->stl_description;
                                    $shade->texes = collect($sd)->map(function ($t) {
                                        $t->receive_qty = optional($t)->receive_qty ? optional($t)->receive_qty : 0;
                                        return $t;
                                    });
                                    $shade->rowSpan = count($shade->texes);
                                    return $shade;
                                })->values();
                                $sd->rowSpan = collect($sd->shades)->sum('rowSpan');
                                return $sd;
                            });
                            $details = collect($details)->merge($without_color);
                        }
                        $size_details = $details;
                    } else {

                        $size_details = collect($size_data)->where('import_child_item_details_id', $item->import_child_details_id)->groupBy('clr_id')->map(function ($q) {
                            $color = (object) [];
                            $color->clr_id = collect($q)->first()->clr_id;
                            $color->clr_name = collect($q)->first()->clr_name;
                            $color->pc_nine = collect($q)->first()->pc_nine;
                            // $color->teeth_color = collect($q)->first()->teeth_color;
                            // $color->puller_color = collect($q)->first()->puller_color;
                            $color->teeth_color = '';
                            $color->puller_color = '';
                            $color->tape = collect($q)->groupBy('tape_id')->map(function ($t) {
                                $tape = (object) [];
                                $tape->tape_id = collect($t)->first()->tape_id;
                                $tape->tape_color = collect($t)->first()->tape_color;
                                $tape->sizes = collect($t)->map(function ($s) {
                                    $product_size = explode(',', $s->mr_product_size_name);
                                    $sizes = [];
                                    if (count($product_size) > 0) {

                                        foreach ($product_size as $key => $value) {
                                            $size_name = preg_split("/(\/| \?|=|X|x|-)/", $value)[0];
                                            $check_size = preg_split("/(\/| \?|=|X|x|-)/", $value);
                                            $check_size_integer = end($check_size);
                                            $sizes[] = !(int) $check_size_integer ? $value : $check_size_integer;
                                        }
                                    }

                                    $s->mr_product_size_name = count($sizes) > 0 ? rtrim(implode(', ', $sizes), ',') : '';
                                    $s->receive_qty = optional($s)->receive_qty ? optional($s)->receive_qty : 0;
                                    return $s;
                                });
                                $tape->rowSpan = count($t);
                                return $tape;
                            })->values();
                            $color->rowSpan = count($q);
                            return $color;
                        })->values();
                    }

                    $item->size_details = $size_details;
                } else {
                    if ($item->depends_on == 1 || $item->depends_on == 2 || $item->depends_on == 3 || $item->depends_on == 5) {
                        if ($items->first()->direct_status == "1") {
                            $newSizeDetails = collect($size_data)->where('cm_pi_details_id', $item->cm_pi_details_id)->map(function ($s) use($st_accessories_details_data) {
                                $s->receive_qty = $st_accessories_details_data->where('cm_pi_size_details_id', $s->cm_pi_size_details_id)->first()->receive_qty ?? 0;
                                return $s;
                            });
                        }else{
                            $newSizeDetails = collect($size_data)->where('import_child_item_details_id', $item->import_child_details_id)->map(function ($s) {
                                $s->receive_qty = optional($s)->receive_qty ? optional($s)->receive_qty : 0;
                                return $s;
                            });
                        }
                        $formatSizeDetails = [];
                        foreach ($newSizeDetails as $key => $newSize) {
                            $formatSizeDetails[] = $newSize;
                        }

                        $item->size_details = $formatSizeDetails;

                        $item->rowSpan = count($size_data);
                    } else {

                        if ($items->first()->direct_status == "1") {
                            $acc_details = $st_accessories_details_data->where('gate_in_id', $item->gate_in_id)->where('cm_pi_details_id', $item->cm_pi_details_id)->first();
                        } else {
                            $acc_details = $st_accessories_details_data->where('import_child_details_id', $item->import_child_details_id)->first();
                        }

                        $item->receive_qty = $acc_details ? $acc_details->receive_qty : $item->received_qty;
                        $item->imp_value = $acc_details ? number_format($item->pi_unit_price * $item->receive_qty,2,'.','') : $item->imp_value;
                        $item->size_details = [];
                    }
                }
            }
        }
        // dd($gate_ins);
        return $gate_ins;
    }

    public function getItemWisePiData($data)
    {

        $cm_pi_details_id = collect($data->items)->pluck('cm_pi_details_id')->all();
        $gate_in_id = collect($data->items)->pluck('gate_in_id')->all()[0];

        $getColor = material_color_by_id();
        $getCountry = country_by_id();
        $pi = DB::table('cm_pi_master as a')
            ->join('cm_pi_details as b', 'a.id', 'b.pi_id')
            ->join('mr_order_entry as f', 'b.order_id', 'f.order_id')
            ->leftJoin('mr_style as h', 'f.mr_style_stl_id', 'h.stl_id')
            ->leftJoin('uom as g', 'b.uom', 'g.id')
            ->leftJoin('mr_article as i', 'b.art_id', 'i.id')
            ->leftJoin('mr_cat_item as d', 'b.mr_cat_item_id', 'd.id')
            ->leftJoin('mr_product_size as e', 'b.size', 'e.id')
            // ->leftJoin('mbm_store_inventory.st_accessories_details as acc', 'b.id', 'acc.cm_pi_details_id')
            ->select([
                'a.*',
                'b.id as cm_pi_details_id',
                'b.pi_qty',
                'b.pi_value',
                'b.pi_value as imp_value',
                'b.pi_unit_price',
                'b.depends_on',
                'b.mr_cat_item_id',
                'b.clr_id',
                'b.size as mr_product_size_id',
                'b.mr_cat_item_mcat_id',
                'b.uom',
                'b.order_id',
                'b.consumption',
                'b.garments_qty as garment_qty',
                'b.pi_revision_price',
                'b.pi_revision_value',
                'b.art_id as article_id',
                DB::raw('false AS imp_uom'),
                // DB::raw('null AS imp_value'),
                'd.item_name',
                'e.mr_product_pallete_name as mr_product_size_name',
                'g.measurement_short_name',
                'h.stl_description',
                'i.construction',
                'h.stl_id',
                'h.stl_no',
                // 'acc.receive_qty',
            ])
            ->whereIn('b.id', $cm_pi_details_id)
            ->orderBy('a.pi_no', 'ASC')
            ->distinct('a.id')
            ->get();
        $pi = collect($pi)->map(function ($q) use ($getColor) {
            $q->pi_unit_price = (string)(($q->pi_revision_price != null && $q->pi_revision_price != "0") ? $q->pi_revision_price : $q->pi_unit_price);
            $q->pi_value = ($q->pi_revision_value != null && $q->pi_revision_value != "0") ? $q->pi_revision_value : $q->pi_value;
            $q->imp_value = ($q->pi_revision_value != null && $q->pi_revision_value != "0") ? $q->pi_revision_value : $q->imp_value;
            $q->clr_name = isset($getColor[$q->clr_id]->clr_name) ? $getColor[$q->clr_id]->clr_name : '';
            $q->clr_name .=  isset($getColor[$q->clr_id]->clr_addt_name) ? ' ' . $getColor[$q->clr_id]->clr_addt_name : '';
            return $q;
        });


        $details_size = DB::table('cm_pi_size_details as a')
            ->leftJoin('mr_product_size as c', 'a.size_id', 'c.id')
            ->whereIn('cm_pi_details_id', $cm_pi_details_id)
            ->select([
                'a.*','a.pi_value as imp_value',
                'c.mr_product_pallete_name as mr_product_size_name',
            ])
            ->orderBy('a.id', 'asc')
            ->get();

        collect($details_size)->map(function ($q) use ($getColor, $getCountry) {
            $q->pi_price = ($q->pi_revision_price != null && $q->pi_revision_price != "0") ? $q->pi_revision_price : $q->pi_price;
            $q->pi_value = ($q->pi_revision_value != null && $q->pi_revision_value != "0") ? $q->pi_revision_value : $q->pi_value;
            $q->imp_value = ($q->pi_revision_value != null && $q->pi_revision_value != "0") ? $q->pi_revision_value : $q->imp_value;
            $q->clr_name = isset($getColor[$q->clr_id]->clr_name) ? $getColor[$q->clr_id]->clr_name : '';
            $q->clr_name .=  isset($getColor[$q->clr_id]->clr_addt_name) ? ' ' . $getColor[$q->clr_id]->clr_addt_name : '';
            $q->country_name = $getCountry[$q->country_id]->cnt_name ?? null;
            return $q;
        });

        $pi_size_details = DB::table('cm_pi_size_details as sd')
            ->leftJoin('mr_product_size as s', 'sd.size_id', 's.id')
            ->leftJoin('mr_purchase_order as mpo', 'sd.po_id', '=', 'mpo.po_id')
            ->leftJoin('mr_supplier_shades as t', 'sd.shade_id', 't.id')
            ->leftJoin('mr_thread_brand as b', 'sd.brand', 'b.id')
            ->leftJoin('mr_tex_count as tx', 'sd.tex_id', 'tx.id')
            ->leftJoin('mbm_store_inventory.st_accessories_details as acc', 'sd.id', 'acc.cm_pi_size_details_id')
            ->select(
                'sd.*',
                'mpo.remarks as pc_nine','sd.pi_value as imp_value',
                's.mr_product_pallete_name as size',
                't.shade_name',
                'b.id as brand_id',
                'b.name as brand',
                'tx.tex_name',
                'tx.length',
                DB::raw("(CASE WHEN acc.gate_in_id = $gate_in_id THEN acc.receive_qty ELSE 0 END) as receive_qty")
            )
            ->whereIn('sd.cm_pi_details_id', $cm_pi_details_id)
            // ->when($gate_id,function($q) use ($gate_id){
            //     $q->where('acc.gate_in_id',$gate_id);
            // })
            ->orderBy('sd.id', 'asc')
            ->get();
        collect($pi_size_details)->map(function ($q) use ($getColor, $getCountry) {
            $q->pi_price = ($q->pi_revision_price != null && $q->pi_revision_price != "0") ? $q->pi_revision_price : $q->pi_price;
            $q->pi_value = ($q->pi_revision_value != null && $q->pi_revision_value != "0") ? $q->pi_revision_value : $q->pi_value;
            $q->imp_value = ($q->pi_revision_value != null && $q->pi_revision_value != "0") ? $q->pi_revision_value : $q->imp_value;
            $q->clr_name = isset($getColor[$q->clr_id]->clr_name) ? $getColor[$q->clr_id]->clr_name : '';
            $q->clr_name .=  isset($getColor[$q->clr_id]->clr_addt_name) ? ' ' . $getColor[$q->clr_id]->clr_addt_name : '';
            $q->country_name = $getCountry[$q->country_id]->cnt_name ?? null;
            return $q;
        });
        if (!$pi_size_details->isEmpty()) {
            $pi_size_details = collect($pi_size_details)->groupBy('cm_pi_details_id', true);
        }

        $zipper_details = DB::table('cm_pi_zipper_details as zd')
            ->leftJoin('mr_tape_color as t', 'zd.tape_id', 't.id')
            ->leftJoin('mr_purchase_order as mpo', 'zd.po_id', '=', 'mpo.po_id')
            ->leftJoin('mbm_store_inventory.st_accessories_details as acc', 'zd.id', 'acc.cm_pi_zipper_details_id')
            ->select(
                'zd.*',
                't.tape_color','zd.pi_value as imp_value',
                'mpo.remarks as pc_nine',
                DB::raw("(CASE WHEN acc.gate_in_id = $gate_in_id THEN acc.receive_qty ELSE 0 END) as receive_qty")
            )
            ->whereIn('zd.cm_pi_details_id', $cm_pi_details_id)
            ->get();

        collect($zipper_details)->map(function ($q) use ($getColor) {
            $q->clr_name = isset($getColor[$q->clr_id]->clr_name) ? $getColor[$q->clr_id]->clr_name : '';
            $q->clr_name .=  isset($getColor[$q->clr_id]->clr_addt_name) ? ' ' . $getColor[$q->clr_id]->clr_addt_name : '';
            return $q;
        });
        if (!$zipper_details->isEmpty()) {
            $zipper_details = collect($zipper_details)->groupBy('cm_pi_details_id', true);
        }

        // $con_imp_pi_data = DB::table('mbmcomm.import_child_pi')->whereIn('cm_pi_master_id', $pi->pluck('id'))->get();
        $pi = $pi->toArray();

        $new_pi = [];
        foreach ($pi as $item) {
            if ($item->item_name == 'Thread' && $item->depends_on != '0') {
                $new_item = new \StdClass();
                $new_item = clone $item;
                $details = collect([]);
                $size_details = isset($pi_size_details[$new_item->cm_pi_details_id]) ? $pi_size_details[$new_item->cm_pi_details_id] : [];
                $with_color  = collect($size_details)->where('clr_id', '<>', 0);
                if (count($with_color) > 0) {
                    $with_color = collect($with_color)->groupBy('clr_id')->map(function ($q) {
                        $sd = (object)[];
                        $sd->clr_id = collect($q)->first()->clr_id;
                        $sd->clr_name = collect($q)->first()->clr_name;
                        $sd->pc_nine = collect($q)->first()->pc_nine;
                        $sd->garment_qty = collect($q)->first()->garment_qty;
                        $sd->shades = collect($q)->map(function ($sd) {
                            $sd->shade_text = $sd->shade_id . '_' . $sd->remarks;
                            return $sd;
                        })->groupBy('shade_text')->map(function ($sd) {
                            $shade = (object)[];
                            $shade->shade_id = collect($sd)->first()->shade_id;
                            $shade->shade_name = collect($sd)->first()->shade_name;
                            $shade->remarks = collect($sd)->first()->remarks;
                            $shade->texes = collect($sd);
                            $shade->total_qty = collect($sd)->sum('pi_qty');
                            $shade->total_value = collect($sd)->sum('imp_value');
                            $shade->rowSpan = count($shade->texes);
                            return $shade;
                        })->values();
                        $sd->rowSpan = collect($sd->shades)->sum('rowSpan');
                        return $sd;
                    });
                    $details = collect($details)->merge($with_color);
                }

                $without_color = collect($size_details)->where('clr_id', 0);
                if (count($without_color) > 0) {
                    $without_color = collect($without_color)->groupBy('garment_qty')->map(function ($q) {
                        $sd = (object)[];
                        $sd->clr_id = '';
                        $sd->clr_name = '';
                        $sd->pc_nine = '';
                        $sd->garment_qty = collect($q)->first()->garment_qty;
                        $sd->shades = collect($q)->map(function ($sd) {
                            $sd->shade_text = $sd->shade_id . '_' . $sd->remarks;
                            return $sd;
                        })->groupBy('shade_text')->map(function ($sd) {
                            $shade = (object)[];
                            $shade->shade_id = collect($sd)->first()->shade_id;
                            $shade->shade_name = collect($sd)->first()->shade_name;
                            $shade->texes = collect($sd);
                            $shade->total_qty = collect($sd)->sum('pi_qty');
                            $shade->total_value = collect($sd)->sum('imp_value');
                            $shade->rowSpan = count($shade->texes);
                            return $shade;
                        })->values();
                        $sd->rowSpan = collect($sd->shades)->sum('rowSpan');
                        return $sd;
                    });
                    $details = collect($details)->merge($without_color);
                }
                $new_item->pi_size_details = $details;
                foreach ($new_item->pi_size_details as $dtl1) {
                    foreach ($dtl1->shades as $dtl2) {
                        foreach ($dtl2->texes as $dtl3) {
                            $new_item->check = false;
                            $new_item->clr_id = $dtl3->clr_id ?? null;
                            $new_item->clr_name = $dtl3->clr_name ?? null;
                            $new_item->tape_id = null;
                            $new_item->tape_color = null;
                            $new_item->size_length = $dtl3->length ?? null;
                            $new_item->mr_product_size_name = $dtl3->size ?? null;
                            $new_item->mr_product_size_id = $dtl3->size_id ?? null;
                            $new_item->pi_qty = $dtl3->pi_qty ?? null;
                            $new_item->receive_qty = $dtl3->receive_qty ?? null;
                            $new_item->pi_value = $dtl3->pi_value ?? null;
                            $new_item->imp_value = $dtl3->pi_value ?? null;
                            $new_item->pi_unit_price = (string)$dtl3->pi_price ?? null;
                            $new_item->pc_nine = $dtl3->pc_nine ?? null;
                            $new_item->zipper_details_id = null;
                            $new_item->size_details_id = $dtl3->id ?? null;
                            $new_item->stl_description = $dtl3->remarks ?? null;
                            $new_item->shade_name = $dtl3->shade_name ?? null;
                            $new_item->shade_id = $dtl3->shade_id ?? null;
                            $new_item->brand = $dtl3->brand ?? null;
                            $new_item->brand_id = $dtl3->brand_id ?? null;
                            $new_item->tex_name = $dtl3->tex_name ?? null;
                            $new_item->tex_id = $dtl3->tex_id ?? null;
                            $new_item->qty = null;
                            // $new_item->pre_imp_qty = $con_imp_pi_data->where('cm_pi_master_id', $dtl3->cm_pi_master_id)->where('cm_pi_details_id', $dtl3->cm_pi_details_id)->where('cm_pi_size_details_id', $dtl3->id)->sum('qty') ?? null;
                            $new_item->garment_qty = $dtl3->garment_qty ?? null;
                            $new_item->consumption = $dtl3->pi_unit_consumption ?? null;
                            $new_item->teeth_color =  null;
                            $new_item->puller_color =  null;
                            $new_item->teeth_color_reference =  null;
                            $new_item->puller_color_reference =  null;
                            $new_item->country_id = $dtl3->country_id ?? null;
                            $new_item->country_name = $dtl3->country_name ?? null;
                            $new_item->article_id =$item->article_id ?? null;
                            $xy = clone $new_item;
                            $new_pi[] = $xy;
                        }
                    }
                }
            } elseif (($item->item_name == 'Zipper' || $item->item_name == 'Hidden Zipper') && ($item->depends_on != '0')) {
                $new_item = new \StdClass();
                $new_item = clone $item;
                $size_dtls = isset($zipper_details[$new_item->cm_pi_details_id]) ? $zipper_details[$new_item->cm_pi_details_id] : [];
                $new_item->pi_size_details = collect($size_dtls)->groupBy('clr_id')->map(function ($z) {
                    $color = (object)[];
                    $color->clr_id = collect($z)->first()->clr_id;
                    $color->clr_name = collect($z)->first()->clr_name;
                    $color->pc_nine = collect($z)->first()->pc_nine;
                    $color->tape = collect($z)->groupBy('tape_id')->map(function ($t) {
                        $tape = (object)[];
                        $tape->tape_id = collect($t)->first()->tape_id;
                        $tape->tape_color = collect($t)->first()->tape_color;
                        $tape->sizes = collect($t)->map(function ($s) {
                            $product_size = explode(',', $s->mr_product_size_name);
                            $sizes =  [];
                            if (count($product_size) > 0) {

                                foreach ($product_size as $key => $value) {
                                    $size_name = preg_split("/(\/| \?|=|X|x|-)/", $value)[0];
                                    $check_size = preg_split("/(\/| \?|=|X|x|-)/", $value);
                                    $check_size_integer = end($check_size);
                                    $sizes[] = !(int) $check_size_integer ? $value : $check_size_integer;
                                }
                            }

                            $s->mr_product_size_name = count($sizes) > 0 ? rtrim(implode(', ', $sizes), ',') : '';

                            return $s;
                        });
                        $tape->rowSpan = count($t);
                        return $tape;
                    })->values();
                    $color->rowSpan = count($z);
                    return $color;
                })->values();
                foreach ($new_item->pi_size_details as $dtl1) {
                    foreach ($dtl1->tape as $dtl2) {
                        foreach ($dtl2->sizes as $dtl3) {
                            $new_item->check = false;
                            $new_item->clr_id = $dtl3->clr_id ?? null;
                            $new_item->clr_name = $dtl3->clr_name ?? null;
                            $new_item->tape_id = $dtl3->tape_id ?? null;
                            $new_item->tape_color = $dtl3->tape_color ?? null;
                            $new_item->size_length = $dtl3->size_length ?? null;
                            $new_item->mr_product_size_name = $dtl3->size_name ?? null;
                            $new_item->mr_product_size_id = null;
                            $new_item->pi_qty = $dtl3->pi_qty ?? null;
                            $new_item->receive_qty = $dtl3->receive_qty ?? null;
                            $new_item->pi_value = $dtl3->pi_value ?? null;
                            $new_item->imp_value = $dtl3->pi_value ?? null;
                            $new_item->pi_unit_price = (string)$dtl3->pi_price ?? null;
                            $new_item->pc_nine = $dtl3->pc_nine ?? null;
                            $new_item->zipper_details_id = $dtl3->id ?? null;
                            $new_item->size_details_id = null;
                            $new_item->shade_name = null;
                            $new_item->shade_id = null;
                            $new_item->brand = null;
                            $new_item->brand_id = null;
                            $new_item->tex_name = null;
                            $new_item->tex_id = null;
                            $new_item->qty = null;
                            // $new_item->pre_imp_qty = $con_imp_pi_data->where('cm_pi_master_id', $dtl3->cm_pi_master_id)->where('cm_pi_details_id', $dtl3->cm_pi_details_id)->where('cm_pi_zipper_details_id', $dtl3->id)->sum('qty') ?? null;
                            $new_item->garment_qty = $dtl3->qty ?? null;
                            $new_item->consumption = $dtl3->pi_unit_consumption ?? null;
                            $new_item->teeth_color = $dtl3->teeth_color ?? null;
                            $new_item->puller_color = $dtl3->puller_color ?? null;
                            $new_item->teeth_color_reference = $dtl3->teeth_color_reference ?? null;
                            $new_item->puller_color_reference = $dtl3->puller_color_reference ?? null;
                            $new_item->country_id = null;
                            $new_item->country_name = null;
                            $new_item->article_id =$item->article_id ?? null;
                            $xy = clone $new_item;
                            $new_pi[] = $xy;
                        }
                    }
                }
            } else {
                if ($item->depends_on == '0') {
                    $item->check = false;
                    $item->tape_id = null;
                    $item->tape_color = null;
                    $item->size_length = null;
                    $item->pc_nine = null;
                    $item->zipper_details_id = null;
                    $item->size_details_id = null;
                    $item->shade_name = null;
                    $item->shade_id = null;
                    $item->brand = null;
                    $item->brand_id = null;
                    $item->tex_name = null;
                    $item->tex_id = null;
                    $item->qty = null;
                    // $item->pre_imp_qty = $con_imp_pi_data->where('cm_pi_master_id', $item->id)->where('cm_pi_details_id', $item->cm_pi_details_id)->sum('qty') ?? null;
                    $item->teeth_color =  null;
                    $item->puller_color =  null;
                    $item->teeth_color_reference =  null;
                    $item->puller_color_reference =  null;
                    $item->country_id = null;
                    $item->country_name = null;
                    $item->article_id = $item->article_id ?? null;
                    $item->imp_value = $item->imp_value ?? null;
                    $xy = clone $item;
                    $new_pi[] = $xy;
                } else {
                    if ($item->depends_on == '1' || $item->depends_on == '4') {
                        if ($item->depends_on == '1') {
                            $details = $details_size->where('cm_pi_details_id', $item->cm_pi_details_id)->groupBy('clr_id');
                        } else {
                            $details = $details_size->where('cm_pi_details_id', $item->cm_pi_details_id)->groupBy('country_name');
                        }
                        foreach ($details as $detail) {
                            $item->check = false;
                            $item->clr_id = $detail->first()->clr_id ?? null;
                            $item->clr_name = $detail->first()->clr_name ?? null;
                            $item->tape_id = null;
                            $item->tape_color = null;
                            $item->size_length = null;
                            $item->pc_nine = null;
                            $item->zipper_details_id = null;
                            $item->size_details_id = $detail->first()->id ?? null;
                            $item->shade_name = null;
                            $item->shade_id = null;
                            $item->brand = null;
                            $item->brand_id = null;
                            $item->tex_name = null;
                            $item->tex_id = null;
                            $item->mr_product_size_name = $detail->first()->mr_product_size_name ?? null;
                            $item->mr_product_size_id = $detail->first()->size_id ?? null;
                            $item->pi_qty = $detail->sum('pi_qty') ?? null;
                            $item->pi_value = $detail->sum('pi_value') ?? null;
                            $item->imp_value = $detail->sum('pi_value') ?? null;
                            $item->pi_unit_price = (string)$detail->avg('pi_price') ?? null;
                            $item->qty = null;
                            // $item->pre_imp_qty = $con_imp_pi_data->where('cm_pi_master_id', $detail->first()->cm_pi_master_id)->where('cm_pi_details_id', $detail->first()->cm_pi_details_id)->where('cm_pi_size_details_id', $detail->first()->id)->sum('qty') ?? null;
                            $item->garment_qty = $detail->first()->garment_qty ?? null;
                            $item->consumption = $detail->first()->pi_unit_consumption ?? null;
                            $item->teeth_color =  null;
                            $item->puller_color =  null;
                            $item->teeth_color_reference =  null;
                            $item->puller_color_reference =  null;
                            $item->country_name =  $detail->first()->country_name ?? null;
                            $item->country_id =  $detail->first()->country_id ?? null;
                            $item->article_id =$item->article_id ?? null;

                            $xy = clone $item;
                            $new_pi[] = $xy;
                        }
                    } elseif ($item->depends_on == '2') {
                        $details = $details_size->where('cm_pi_details_id', $item->cm_pi_details_id)->groupBy('size_id');
                        foreach ($details as $detail) {
                            $item->check = false;
                            $item->clr_id = $detail->first()->clr_id ?? null;
                            $item->clr_name = $detail->first()->clr_name ?? null;
                            $item->tape_id = null;
                            $item->tape_color = null;
                            $item->size_length = null;
                            $item->pc_nine = null;
                            $item->zipper_details_id = null;
                            $item->size_details_id = $detail->first()->id ?? null;
                            $item->shade_name = null;
                            $item->shade_id = null;
                            $item->brand = null;
                            $item->brand_id = null;
                            $item->tex_name = null;
                            $item->tex_id = null;
                            $item->mr_product_size_name = $detail->first()->mr_product_size_name ?? null;
                            $item->mr_product_size_id = $detail->first()->size_id ?? null;
                            $item->pi_qty = $detail->sum('pi_qty') ?? null;
                            $item->pi_value = $detail->sum('pi_value') ?? null;
                            $item->imp_value = $detail->sum('pi_value') ?? null;
                            $item->pi_unit_price = (string)$detail->avg('pi_price') ?? null;
                            $item->qty = null;
                            // $item->pre_imp_qty = $con_imp_pi_data->where('cm_pi_master_id', $detail->first()->cm_pi_master_id)->where('cm_pi_details_id', $detail->first()->cm_pi_details_id)->where('cm_pi_size_details_id', $detail->first()->id)->sum('qty') ?? null;
                            $item->garment_qty = $detail->first()->garment_qty ?? null;
                            $item->consumption = $detail->first()->pi_unit_consumption ?? null;
                            $item->teeth_color =  null;
                            $item->puller_color =  null;
                            $item->teeth_color_reference =  null;
                            $item->puller_color_reference =  null;
                            $item->country_name =  $detail->first()->country_name ?? null;
                            $item->country_id =  $detail->first()->country_id ?? null;
                            $item->article_id =$item->article_id ?? null;
                            $xy = clone $item;
                            $new_pi[] = $xy;
                        }
                    } elseif ($item->depends_on == '3' || $item->depends_on == '5') {
                        $details = $details_size->where('cm_pi_details_id', $item->cm_pi_details_id)->groupBy('clr_id', 'size_id');
                        foreach ($details as $detail) {
                            foreach ($detail as $dtl) {
                                $item->check = false;
                                $item->clr_id = $dtl->clr_id ?? null;
                                $item->clr_name = $dtl->clr_name ?? null;
                                $item->tape_id = null;
                                $item->tape_color = null;
                                $item->size_length = null;
                                $item->pc_nine = null;
                                $item->zipper_details_id = null;
                                $item->size_details_id = $dtl->id ?? null;;
                                $item->shade_name = null;
                                $item->shade_id = null;
                                $item->brand = null;
                                $item->brand_id = null;
                                $item->tex_name = null;
                                $item->tex_id = null;
                                $item->mr_product_size_name = $dtl->mr_product_size_name ?? null;
                                $item->mr_product_size_id = $dtl->size_id ?? null;
                                $item->pi_qty = $dtl->pi_qty ?? null;
                                // $item->pre_imp_qty = $con_imp_pi_data->where('cm_pi_master_id', $detail->first()->cm_pi_master_id)->where('cm_pi_details_id', $detail->first()->cm_pi_details_id)->where('cm_pi_size_details_id', $detail->first()->id)->sum('qty') ?? null;
                                $item->pi_value = $dtl->pi_value ?? null;
                                $item->imp_value = $dtl->pi_value ?? null;
                                $item->pi_unit_price = (string)$dtl->pi_price ?? null;
                                $item->qty = null;
                                $item->garment_qty = $dtl->garment_qty ?? null;
                                $item->consumption = $dtl->pi_unit_consumption ?? null;
                                $item->teeth_color =  null;
                                $item->puller_color =  null;
                                $item->teeth_color_reference =  null;
                                $item->puller_color_reference =  null;
                                $item->country_name =  $detail->first()->country_name ?? null;
                                $item->country_id =  $detail->first()->country_id ?? null;
                                $item->article_id =$item->article_id ?? null;
                                $xy = clone $item;
                                $new_pi[] = $xy;
                            }
                        }
                    }
                }
            }
        }
        // dd($new_pi);
        return $new_pi;
        // } catch (\Exception $e) {
        //     return [];
        // }
    }

    public function getMonthlyOracleOrders($unit, $input, $year, $month)
    {
        try {
            $oracleDB = oracle_db();
            return collect($oracleDB->table('mbm_order as a')
                ->select(
                    'a.company as unit',
                    'a.mbm_order as order_no',
                    'a.qty as order_qty',
                    'a.gdd as ex_factory_date',
                    DB::raw('null as season'),
                    'a.br1 as style',
                    's.smv',
                    'a.pcd as pcd_date',
                    'a.yr as year',
                    'a.mon as month',
                    'a.byr as buyer',
                    'b.erp_id as b_id',
                    's.cm',
                    'a.fno as file_no', 'a.erp_id',
                    DB::raw('null as order_id'),
                    DB::raw('null as brand'),
                    DB::raw('null as wash_type'),
                    DB::raw('null as wash_type_data'),
                    DB::raw('null as stl_id'),
                    DB::raw('round((a.qty*s.smv)/60) as sah')
                )
                ->join('byr_info as b', 'a.byr', '=', 'b.byr')
                ->join('style_information as s', 'a.auto_code', '=', 's.auto_code')
                ->when(count($unit) > 0, function ($q) use ($unit) {
                    $q->whereIn('a.company', $unit);
                })
                ->when(isset($input['buyer']) && count($input['buyer']) > 0, function ($q) use ($input) {
                    $q->whereIn('b.erp_id', $input['buyer']);
                })
                ->when(isset($input['style']) && count($input['style']) > 0, function ($q) use ($input) {
                    $q->whereIn('a.br1', $input['style']);
                })
                ->when(isset($input['order']) && $input['order'] != '', function ($q) use ($input) {
                    $q->where('a.mbm_order', $input['order']);
                })

                /*->when(isset($input['ex_factory_from']) && $input['ex_factory_from'] != '', function ($q) use ($input) {

                    // $q->whereRaw("to_char(a.gdd,'yyyy-mm-dd') = ?", $input['ex_factory_date']);
                    $q->whereBetween(DB::raw("to_char(a.gdd,'yyyy-mm-dd') = ?"), [$input['ex_factory_from'], $input['ex_factory_to']]);
                })*/
                ->when(isset($input['ex_factory_from']) && $input['ex_factory_from'] != '', function ($q) use ($input) {

                    $q->whereRaw("to_char(a.gdd,'yyyy-mm-dd') >= ?", $input['ex_factory_from']);
                })
                ->when(isset($input['ex_factory_to']) && $input['ex_factory_to'] != '', function ($q) use ($input) {

                    $q->whereRaw("to_char(a.gdd,'yyyy-mm-dd') <= ?", $input['ex_factory_to']);
                })
                ->when($year, function ($q) use ($year) {
                    $q->where('a.yr', $year);
                })
                ->when($month, function ($q) use ($month) {
                    $q->where('a.mon', $month);
                })
                ->orderBy('a.yr', 'desc')
                ->orderBy('a.mon', 'desc')
                ->get())->all();
        } catch (\Exception $e) {
            return [];
        }
    }

    public function getOraPoList($mbmorderId)
    {
        try {
            $oracleDB = oracle_db();
            return $oracleDB->table('order_po_info')
            ->select('po_code as id', 'mbm_order', 'po_nbr as po_no', 'qty as po_qty', 'po_gdd as po_ex_fty', DB::raw('null as clr_name'),DB::raw('null as country'))
            ->whereIn('mbm_order', $mbmorderId)
            ->get()->groupBy('mbm_order');
        } catch (\Exception $e) {
            return [];
        }
    }

    public function getForOrderOraOrders($unit, $input, $year, $month)
    {
        try {
            return collect([]);
            return oracle_db()->table('mbm_order as a')
                ->select(
                    // 'a.company as unit',
                    DB::raw("CASE
                                            WHEN  a.company = 'CEG'
                                            THEN  'CEIL'
                                            ELSE a.company
                                        END AS unit"),
                    'a.mbm_order as order_no',
                    'a.qty as order_qty',
                    // 'a.gdd as ex_factory_date',
                    DB::raw("to_char(a.gdd,'yyyy-mm-dd') as ex_factory_date"),
                    DB::raw('null as season'),
                    // DB::raw('null as wash_type'),
                    // DB::raw('null as wash_type_data'),
                    'a.br1 as style',
                    's.smv',
                    // 'a.pcd as pcd_date',
                    DB::raw("to_char(a.pcd,'yyyy-mm-dd') as pcd_date"),
                    'a.yr as year',
                    'a.mon as month',
                    // 'a.byr as buyer',
                    DB::raw("CASE WHEN a.byr = 'LVI' THEN 'LEVIS'
                            WHEN a.byr = 'HNM' THEN 'H&M'
                            WHEN a.byr = 'GST' THEN 'G-STAR'
                             ELSE a.byr END AS buyer"),
                    'b.erp_id as b_id',
                    // 's.cm',
                    DB::raw("COALESCE(s.cm, 0) as cm"),
                    'a.fno as file_no', 'a.erp_id',
                    DB::raw('null as order_id'),
                    DB::raw('null as brand'),
                    DB::raw('null as stl_id'),
                    DB::raw('round((a.qty*s.smv)/60) as sah')
                )
                ->join('byr_info as b', 'a.byr', '=', 'b.byr')
                ->join('style_information as s', 'a.auto_code', '=', 's.auto_code')
                // ->whereNull('a.erp_id')
                ->where('a.company', '<>', 'CEW')
                ->where('a.company', '<>', 'SR1')
                ->where('a.company', '<>', 'SR2')
                ->where('a.company', '<>', 'SUB')
                ->where('a.qty', '>', 0)
                ->when(count($unit) > 0, function ($q) use ($unit) {
                    $q->whereIn('a.company', $unit);
                })
                ->when(isset($input['buyer']) && count($input['buyer']) > 0, function ($q) use ($input) {
                    $q->whereIn('b.erp_id', $input['buyer']);
                })
                ->when(isset($input['style']) && count($input['style']) > 0, function ($q) use ($input) {
                    $q->whereIn('a.br1', $input['style']);
                })
                ->when(isset($input['order']) && $input['order'] != '', function ($q) use ($input) {
                    $q->where('a.mbm_order', $input['order']);
                })

                /*->when(isset($input['ex_factory_from']) && $input['ex_factory_from'] != '', function ($q) use ($input) {

                    // $q->whereRaw("to_char(a.gdd,'yyyy-mm-dd') = ?", $input['ex_factory_date']);
                    $q->whereBetween(DB::raw("to_char(a.gdd,'yyyy-mm-dd') = ?"), [$input['ex_factory_from'], $input['ex_factory_to']]);
                })*/
                ->when(isset($input['ex_factory_from']) && $input['ex_factory_from'] != '', function ($q) use ($input) {

                    $q->whereRaw("to_char(a.gdd,'yyyy-mm-dd') >= ?", $input['ex_factory_from']);
                })
                ->when(isset($input['ex_factory_to']) && $input['ex_factory_to'] != '', function ($q) use ($input) {

                    $q->whereRaw("to_char(a.gdd,'yyyy-mm-dd') <= ?", $input['ex_factory_to']);
                })
                ->when($year, function ($q) use ($year) {
                    $q->where('a.yr', $year);
                })
                ->when($month, function ($q) use ($month) {
                    $q->where('a.mon', $month);
                })
                ->orderBy('a.company', 'asc')
                ->orderBy('b.erp_id', 'asc')
                ->orderBy('a.mon', 'desc')
                ->orderBy('a.yr', 'desc')
                ->get();
        } catch (\Exception $e) {
            return [];
        }
    }

    public function getLoadOraOrders($input)
    {
        try {
            return oracle_db()->table('mbm_order as a')
            ->select(
                'a.company as hr_unit_short_name', //fuad
                'a.mbm_order as order_no',
                'a.qty as order_qty', //fuad
                // 's.product_id as prd_type_id',//fuad
                's.smv as stl_smv',
                'a.yr as order_year', //fuad
                'a.mon as order_month', //fuad
                'a.erp_id',
                'b.erp_id as mr_buyer_b_id', //fuad
            )
            ->join('byr_info as b', 'a.byr', '=', 'b.byr')
            ->join('style_information as s', 'a.auto_code', '=', 's.auto_code')
            ->whereNotNull('b.erp_id')
            ->where('a.company', '=', $input['LvCunit'])
            ->where('a.yr', '=', substr($input['year'], 2))
            ->orderBy('a.yr', 'desc')
            ->orderBy('a.mon', 'desc')
            ->get();
        } catch (\Exception $e) {
            return [];
        }
    }

    public function getOraCapacityPoInfo($order_no)
    {
        try {
            return collect(oracle_db()->table('order_po_info as po')
                ->join('mbm_order as o', 'po.mbm_order', '=', 'o.mbm_order')
                ->join('style_information as s', 'o.auto_code', '=', 's.auto_code')
                ->join('byr_info as b', 'o.byr', '=', 'b.byr')
                ->select(DB::raw("CASE
                    WHEN  o.company = 'CEG'
                    THEN  'CEIL'
                    ELSE o.company
                    END AS unit"),
                    'po.mbm_order as order_no', 'o.erp_id',
                    'po.mbm_order',
                    'o.byr as buyer',
                    'b.erp_id as b_id',
                    'o.br1 as buyer_style',
                    'po.po_nbr as po_no',
                    'po.country',
                    'po.qty as po_qty',
                    DB::raw('null as color_name'),
                    DB::raw('null as brand'),
                    'po.qty as color_qty',
                    DB::raw("to_char(po.po_gdd,'yyyy-mm-dd') as final_inspection_date"),
                    DB::raw("to_char(po.po_gdd + NUMTODSINTERVAL('1','DAY'),'yyyy-mm-dd') as tod"),
                    DB::raw("to_char(po.po_gdd,'yyyy-mm-dd') as po_ex_fty"),
                    DB::raw('null as wash_type'),
                    DB::raw('null as wash_type_data'),
                    's.cm',
                    'po.po_fob as fob',
                    's.smv',
                    's.wsh',
                    's.wsh as wash',
                    'o.yr as year',
                    'o.mon as month')
                ->whereNotNull('po.po_nbr')
                ->whereNotNull('po.qty')
                ->whereNull('o.erp_id')
                ->where('po.mbm_order', $order_no)
                ->orderByDesc('po.po_gdd')
                ->get());
        } catch (\Exception $e) {
            return [];
        }
    }

    public function itemIssue(Request $request)
    {
        $data['type'] = 'error';
        try {
            $getIssue = DB::table('mbm_store_inventory.st_issue as si')
                ->select('si.ref_order_id', 'si.order_no', 'si.style_no', 'si.issue_qty', 'sid.stock', 'sid.qty', DB::raw('CASE WHEN req_qty > 0 THEN sid.req_qty ELSE sid.qty + sid.stock END as req_qty'), 'sid.approved_consumption', 'sid.description', 'si.issue_date', 'sid.order_id', DB::raw('CASE WHEN sid.order_id = '.$request->order_id.' THEN "Self Order" ELSE "Other Order" END as status'), 'i.item_name')
                ->leftJoin('mbm_store_inventory.st_issue_details as sid', 'si.id', 'sid.issue_id')
                ->leftJoin('mr_cat_item as i', 'sid.item_id', 'i.id')
                // ->leftJoin('users as u', 'si.created_by', 'u.id')
                ->where('si.ref_order_id', $request->order_id)
                ->where('sid.item_id', $request->item_id)
                ->orderBy('si.issue_date', 'asc')
                ->get();
            $groupWise = collect($getIssue)->groupBy('status', true)->sortByDesc('status')->all();
            // dd($groupWise);
            $data['type'] = 'success';
            $data['values'] = $groupWise;
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
        }
        return $data;
    }

    public function styleReconciliation(Request $request){
        $input = $request->all();
        $data = $this->styleReconciliationReport($input);
        $result['input'] = $input;
        $result['data'] = $data;
        return response()->json($result);

    }

    public function styleReconciliationReport($input){
        $colors = material_color_by_id();
        $buyers = buyer_by_id();
        $units = unit_by_id();
        $unit = collect($units)->whereIn('hr_unit_short_name',$input['unit'])->pluck('hr_unit_id')->toArray();

        $from_date = '';
        $to_date = '';
        $year = '';
        $month = '';
        $dateRange = '';

        if($input['date_type'] == 'range'){
            if($input['from_date'] != '' && $input['to_date'] != ''){
                $from_date = $input['from_date'];
                $to_date = $input['to_date'];
            }else{
                $from_date =  $to_date = date('Y-m-d');
            }

            $dateRange = [$from_date, $to_date];
        }elseif($input['date_type'] == 'month'){
            if($input['year_month'] != ''){
                $year_month = $input['year_month'];
            }else{
                $year_month = date('Y-m');
            }

            $year = substr(date('Y', strtotime($year_month)), 2, 2);
            $month = date("m", strtotime($year_month));
            $from_date = date('Y-m-d', strtotime($year.'-'.$month.'-'.'01'));
            $date = new DateTime($from_date);
            $date->modify('last day of this month');
            $to_date = $date->format('Y-m-d');
            $dateRange = [$from_date, $to_date];
        }elseif($input['date_type'] == 'year'){
            if($input['year'] != ''){
                $year = $input['year'];
            }else{
                $year = date('Y');
            }
            $from_date = date('Y-m-d', strtotime($year.'-'.'01'.'-'.'01'));
            $to_date = date('Y-m-d', strtotime($year.'-'.'12'.'-'.'31'));
            $dateRange = [$from_date, $to_date];
        }



        // dd($input);

        $poid = DB::table('mr_purchase_order as po')
                ->leftJoin('mbmcomm.export_child_po_info as ecp', 'ecp.mr_purchase_order_id', '=', 'po.po_id')
                ->leftJoin('mr_order_entry as oe', 'oe.order_id', '=', 'po.mr_order_entry_order_id')
                ->select(
                    DB::raw("CONCAT_WS('-', oe.mr_style_stl_id, oe.mr_season_se_id) as group_key"),
                    DB::raw('SUM(po.po_qty) as po_qty'),
                    DB::raw('SUM(ecp.inv_qty) as inv_qty'),
                    DB::raw('((SUM(ecp.inv_qty) * 100) / NULLIF(SUM(po.po_qty), 0)) as achievement_percentage')
                )
                ->where(function ($query) use ($dateRange) {
                    $query->whereBetween(DB::raw('DATE(po.created_at)'), $dateRange)
                        ->orWhereNull('po.created_at');
                })
                ->when(count($unit) > 0, function ($q) use ($unit) {
                    $q->whereIn('oe.unit_id', $unit);
                })
                ->when(isset($input['buyer']) && count($input['buyer']) > 0, function ($q) use ($input) {
                    $q->whereIn('oe.mr_buyer_b_id', $input['buyer']);
                })
                ->when(isset($input['style']) && count($input['style']) > 0, function ($q) use ($input) {
                    $q->where('oe.mr_season_se_id', $input['style']);
                })
                ->when(isset($input['order']) && $input['order'] != '', function ($q) use ($input) {
                    $q->where('oe.order_id', $input['order']);
                })
                ->when(isset($input['po_no']) && $input['po_no'] != '', function ($q) use ($input) {
                    $q->where('po.po_no', $input['po_no']);
                })
                ->groupBy(DB::raw("CONCAT_WS('-', oe.mr_style_stl_id, oe.mr_season_se_id)"))
                ->when(isset($input['achievement']) && $input['achievement'] !== '', function ($q) use ($input) {
                    $q->havingRaw('achievement_percentage >= ?', [$input['achievement']]);
                    $q->havingRaw('achievement_percentage < ?', [100]);
                })


                ->get()
                ->pluck('group_key')
                ->toArray();



                if (!empty($poid)) {
                $query = DB::table('mr_purchase_order as po')
                        // ->where('export_master_id','!=',0)
                        // ->leftJoin('mr_purchase_order as po', 'po.po_id', 'ecp.mr_purchase_order_id')
                        ->leftJoin('mr_order_entry as oe', 'oe.order_id', 'po.mr_order_entry_order_id')
                        ->leftJoin('mbmcomm.export_child_po_info as ecp','ecp.mr_purchase_order_id','po.po_id')
                        ->leftJoin('mr_style as s', 's.stl_id', 'oe.mr_style_stl_id')
                        ->leftJoin('mr_season as ss', 'ss.se_id', 's.mr_season_se_id')
                        ->select(
                            'oe.order_code',
                            'oe.order_id',
                            'oe.mr_buyer_b_id',
                            'oe.mr_style_stl_id',
                            'oe.unit_id',
                            'oe.order_qty',
                            'po.po_no',
                            'po.po_id',
                            'po.po_qty',
                            'po.export_status',
                            'po.season_code',
                            'ss.se_id',
                            'ss.se_name',
                            's.stl_id',
                            's.stl_product_name',
                            's.stl_no',
                            'po.season_code',
                            'po.clr_id',
                            'ecp.id as ecp_id',
                            'ecp.inv_qty',
                            'ecp.clr_code',
                            DB::raw('((ecp.inv_qty * 100) / po.po_qty) as epp'),
                            DB::raw("CONCAT_WS('-',s.stl_id, ss.se_id) as group_key")
                        )
                        ->where('oe.order_code','!=','24H1LEV233')
                        ->havingRaw('group_key IN (' . implode(',', array_map('intval', $poid)) . ')')
                        // ->whereRaw('po.po_qty < ecp.inv_qty')
                        ->when(count($unit) > 0, function ($q) use ($unit) {
                            $q->whereIn('oe.unit_id', $unit);
                        })
                        ->when(isset($input['buyer']) && count($input['buyer']) > 0, function ($q) use ($input) {
                            $q->whereIn('oe.mr_buyer_b_id', $input['buyer']);
                        })
                        ->when(isset($input['style']) && count($input['style']) > 0, function ($q) use ($input) {
                            $q->where('ss.se_id', $input['style']);
                        })
                        // ->when(isset($input['order']) && $input['order'] != '', function ($q) use ($input) {
                        //     $q->where('oe.order_id', $input['order']);
                        // })
                        ->when(isset($input['po_no']) && $input['po_no'] != '', function ($q) use ($input) {
                            $q->where('po.po_no', $input['po_no']);
                        })
                        // ->when(isset($input['achievement']) && $input['achievement'] != '', function ($q) use ($input) {
                        //     $q->whereRaw('((ecp.inv_qty * 100) / po.po_qty) >= ?', [$input['achievement']]);
                        // })
                        ->get()->toArray();

                        $poid = collect($query)->pluck('po_id')->toArray();
                        // dd($query );

                        $poInfo = DB::table('daily_productions as dp')
                            ->select('dp.po_id', DB::raw('SUM(dp.prod_qty) as prod_qty'))
                            ->where('mr_operation_type_id', 1)
                            ->whereIn('dp.po_id', $poid)
                            ->where('status','Out')
                            ->groupBy('dp.po_id')
                            ->get()->keyBy('po_id')->toArray();

                            // dd( $poInfo);


                        // $orderUnique = collect($query)->unique('order_id')->values()->toArray();
                        // $poUnique = collect($query)->unique('po_id')->values()->toArray();
                        $styleSeasonWiseGrp = collect($query)->groupBy('group_key')->toArray();
                        $repotData = [];

                        $totalStlQty = 0;
                        $totalOrderQty = 0;
                        $totalPOQty = 0;
                        $totalInvQty = 0;
                        $totalCuttQty = 0;

                        $data = collect($styleSeasonWiseGrp)->map(function($q) use ($units, $buyers, $poInfo, &$totalCuttQty, &$totalInvQty, &$totalPOQty, &$totalOrderQty,&$totalStlQty, &$repotData) {
                            $qd = $q[0];
                            $groupData = [];
                            $groupData['stl_product_name'] = $qd->stl_product_name ?? 'N/A';
                            $groupData['stl_no'] = $qd->stl_no ?? 'N/A';
                            $groupData['stl_id'] = $qd->stl_id ?? 'N/A';
                            $groupData['se_name'] = $qd->se_name ?? 'N/A';
                            $groupData['se_id'] = $qd->se_id ?? 'N/A';
                            $groupData['unit_name'] = isset($units[$qd->unit_id]) ? $units[$qd->unit_id]['hr_unit_short_name'] : 'N/A';
                            $groupData['b_name'] = isset($buyers[$qd->mr_buyer_b_id]) ? $buyers[$qd->mr_buyer_b_id]->b_shortname : 'N/A';
                            $groupData['stl_qty'] = collect(collect($q)->unique('po_id')->values()->toArray())->sum('po_qty');
                            $totalStlQty += $groupData['stl_qty'];
                            $orderWiseGrp = collect($q)->groupBy('order_id')->toArray();

                            $orders = collect($orderWiseGrp)->map(function ($a) use($poInfo, &$totalCuttQty, &$totalInvQty, &$totalPOQty, &$totalOrderQty){
                                $ad = $a[0];
                                $orderData = [];
                                $orderData['order_qty'] = $ad->order_qty ?? 0;
                                $orderData['order_code'] = $ad->order_code ?? 0;
                                $orderData['order_qty_p'] = collect($a)->sum('po_qty');
                                $totalOrderQty +=   collect(collect($a)->unique('order_id')->values()->toArray())->sum('order_qty');


                                $poId = collect(collect($a)->unique('po_id')->values()->toArray())->pluck('po_id')->toArray();
                                $orderData['order_cutt_qty'] =  collect($poInfo)->whereIn('po_id',$poId)->sum('prod_qty');
                                $orderData['order_cutt_pct'] = number_format((($orderData['order_cutt_qty'] * 100) / $orderData['order_qty']),2);
                                $orderData['order_inv_qty'] =  collect($a)->sum('inv_qty');
                                $orderData['order_inv_epp'] =  number_format((($orderData['order_inv_qty'] * 100) / $orderData['order_qty']),2);
                                $poWiseGrp = collect($a)->groupBy('po_id')->toArray();

                                $poData = collect($poWiseGrp)->map(function ($c) use($poInfo, &$totalCuttQty, &$totalInvQty, &$totalPOQty) {
                                    $cd = $c[0];
                                    $pos = [];
                                    $pos['po_no'] =  $cd->po_no;
                                    $pos['po_qty'] =  $cd->po_qty;
                                    $totalPOQty += $pos['po_qty'];
                                    $pos['epp'] = number_format($cd->epp,2);
                                    $pos['inv_qty'] = $cd->inv_qty;
                                    $pos['cutt_qty'] = isset($poInfo[$cd->po_id]) ? $poInfo[$cd->po_id]->prod_qty : 0;
                                    $totalInvQty +=  $pos['inv_qty'];
                                    $totalCuttQty +=  $pos['cutt_qty'];
                                    if($cd->po_qty > 0){
                                    $pct =  number_format((($pos['cutt_qty'] * 100) / $cd->po_qty),2);
                                    }else{
                                        $pct = 'n/a';
                                    }
                                    $pos['pct'] = $pct;
                                    return $pos;
                                })->values();
                                $orderData['pos'] = $poData;
                                return $orderData;
                            })->values();
                            $groupData['orders'] = $orders;
                            $repotData[] = $groupData;
                            return $q;
                        })->values();


                        $repotData['totalOrderQty'] =  $totalOrderQty;
                        $repotData['totalPoQty'] = $totalPOQty;
                        $repotData['totalInvQty'] = $totalInvQty;
                        $repotData['totalCuttQty'] = $totalCuttQty;
                        $repotData['totalStlQty'] = $totalStlQty;

                return $repotData;
        }else{
            return [];
        }

    }


}
