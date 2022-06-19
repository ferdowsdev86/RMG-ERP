<?php
namespace App\Http\Controllers\Commercial\Reports;

use App\Models\Merch\Brand;
use App\Models\Merch\Style;
use Illuminate\Http\Request;
use App\Models\Merch\OrderEntry;
use App\Http\Controllers\Controller;
use App\Exports\Commercial\ReportBuilderExport;
use DB, Excel, DateTime, DatePeriod, DateInterval, stdClass;

class ReportBuilderController extends Controller
{

    public function index(Request $request)
    {
        $data['lastSegment']    = request()->segment(count(request()->segments()));
        $year                   = $request->year ?? date('Y');
        $yearMonth              = $request->year_month ?? date('Y-m');
        $data['input']          = $request->all();
        $data['year']           = $year;
        $data['yearMonth']      = $yearMonth;
        $data['date']           = date('Y-m-d');
        $data['unitList']       = collect(unit_authorization_by_id())->pluck('hr_unit_short_name', 'hr_unit_id');
        $data['buyers']         = collect(buyer_by_id())->map(function ($buyer) {
                                    return collect($buyer)->only(['b_id', 'b_name']);
                                })->values();

        $data['styles']         = DB::table('mr_style')->select('stl_id', 'stl_no')->get();
        $data['orders']         = DB::table('mr_order_entry')
                                    ->whereIn('mr_buyer_b_id', auth()->user()->buyer_permissions())
                                    ->select('order_id','order_code')
                                    ->get();
        return view('commercial.reports.index', compact('data'));
    }


    public function report_data(Request $request)
    {
        $result['type'] = 'success';
        $result['total_order'] = 0;
        $result['year'] = '';
        $result['month'] = '';
        $input = $request->all();
        // dd($input);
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
            if ($input['report_type'] == 'style_details') //Style Details Report
            {
                $data = collect($this->styleDetailsReportData())->all();
            } elseif ($input['report_type'] == 'production_status') { //Porduction Status Report
                $data = $this->productionStatusReportData();
            } elseif ($input['report_type'] == 'order_details') { //Order Details Report
                $data = $this->orderDetailsReportData();
            } elseif ($input['report_type'] == 'order_po_details') { //Order PO Details Report
                $data = $this->orderPODetailsReportData($request);
            } elseif ($input['report_type'] == 'shipment_schedule') {
                $data = $this->shipmentScheduleReport();
            } elseif ($input['report_type'] == 'po_cutting_sheet') {
                $data = $this->poCuttingSheetReport($input);
                $result['input']=$input;
                $result['data']=$data;
                $result['view'] = view('merch.reports.po_cutting_table', compact('data'))->render();
                if (isset($input['export']) && $input['export'] == 'excel') {
                    $filename = str_replace(' ', '-', ucwords(str_replace('_', ' ', $input['report_type'])) . ' Report');
                    $filename .= '.xlsx';
                    return Excel::download(new ReportBuilderExport($result, 'report_builder'), $filename);
                }
                return response()->json($result);
            } elseif ($input['report_type'] == 'capacity_utilization') {
                $data = $this->capacityUtilizationReport();
                $result['input']=$input;
                $result['data']=$data;
                return response()->json($result);
            } elseif ($input['report_type'] == 'load_vs_capacity') {
                $data = $this->loadVsCapacityReport($input);
                $result['input']=$input;
                $result['data']=$data;
                return response()->json($result);
            }elseif ($input['report_type'] == 'tna') {
                $data = $this->tnaReport($input);
            }elseif ($input['report_type'] == 'sample') {
                $data = $this->sampleReport($input);
                $result['input']=$input;
                $result['data']=$data;
                $result['view'] = view('merch.reports.sample_table', compact('data'))->render();
                return response()->json($result);
            }

            if ($input['report_type'] == 'order_details' || $input['report_type'] == 'order_po_details' || $input['report_type'] == 'shipment_schedule') {
                if (isset($input['buyer'])) {
                    $input['buyer'] = collect(DB::table('mr_buyer')->whereIn('b_id', $input['buyer'])->get('b_name'))->pluck('b_name')->all();
                }
                if (isset($input['brand'])) {
                    $input['brand'] = collect(DB::table('mr_brand')->whereIn('br_id', $input['brand'])->get('br_name'))->pluck('br_name')->all();
                }
                if (isset($input['style'])) {
                    $input['style'] = collect(DB::table('mr_style')->whereIn('stl_id', $input['style'])->get())->pluck('stl_no');
                }
                if(($input['report_type'] == 'shipment_schedule' ||  $input['report_type'] == 'order_po_details') && isset($input['order']))
                {
                    $input['order'] = DB::table('mr_order_entry')->where('order_id', $input['order'])->value('order_code');
                }
            }

            $getData = $this->getFilterAll($input, $data);
            // Filter Report Data According To Search Parameters
            if ($input['report_type'] == 'order_details') {
                $result['total_order'] = collect($getData)->sum('order_qty');
            }
            if ($input['report_type'] == 'order_po_details') {
                $Ordermap = collect($getData)->groupBy('year', true)
                            ->map(function ($q) {
                                return (object)[
                                    'totalOrderQty' => collect($q)->sum('order_qty')
                                ];
                            });
                $result['total_order'] = collect($Ordermap)->pluck('totalOrderQty')->first();
            }

            if ($input['report_type'] == 'shipment_schedule') {
                if (isset($input['unit']) && count($input['unit']) > 0) {
                    $unit = '';
                    $count = count($input['unit']);
                    foreach ($input['unit'] as $i => $u) {
                        if (!(int)$u) {
                            $unit .= $u . ($count == 1 ? '' : ', ');
                        }
                    }
                    $result['unit'] = $unit;
                }else{
                    $result['unit'] = 'All';
                }

                if ($input['date_type'] == 'month') {
                    if ($input['year_month'] != '') {
                        $year_month = $input['year_month'];
                        $result['year'] = date('Y', strtotime($year_month));
                        $result['month'] = date('M', strtotime($year_month));
                    }
                }
            }

            // dd(count($result['total_order']));

            $urldata = http_build_query($input) . "\n";
            if ($input['report_type'] != 'capacity_utilization' && $input['report_type'] != 'tna') {
                $input['columns']  = collect($input['columns'])->sortBy('sl');
            }
            $result['data']     = $getData;
            $result['input']    = $input;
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

    protected function getFilterAll($input, $dataRow)
    {
        $collection = collect($dataRow);
        //Unit Search
        if (isset($input['unit']) && count($input['unit']) > 0) {
            if ($input['report_type'] == 'production_status' || $input['report_type'] == 'order_details' || $input['report_type'] == 'order_po_details' || $input['report_type'] == 'shipment_schedule') {
                // $unit = $input['unit'];
                // if (in_array('CEIL', $input['unit'])) {
                //     array_push($unit, 'CEG');
                // }

                $collection = collect($collection)->whereIn('unit', $input['unit']);
                // dd($collection->all());
            }
        }
        //Buyer Search
        if (isset($input['buyer']) && count($input['buyer']) > 0) {
            if ($input['report_type'] == 'style_details') {
                $collection = collect($collection)->whereIn('mr_buyer_b_id', $input['buyer']);
            }
            if ($input['report_type'] == 'production_status' || $input['report_type'] == 'order_details' || $input['report_type'] == 'order_po_details' || $input['report_type'] == 'shipment_schedule') {
                $collection = collect($collection)->whereIn('buyer', $input['buyer']);
            }
        }

        //Product Type && Garment Type Search
        if ($input['report_type'] == 'style_details') {
            if (isset($input['product_type']) && count($input['product_type']) > 0) {
                $collection = collect($collection)->whereIn('prd_type_id', $input['product_type']);
            }
            if (isset($input['garment_type']) && count($input['garment_type']) > 0) {
                $collection = collect($collection)->whereIn('gmt_id', $input['garment_type']);
            }

        }

        //Brand Search
        if (isset($input['brand']) && count($input['brand']) > 0) {
            if ($input['report_type'] == 'style_details') {
                $collection = collect($collection)->whereIn('br_id', $input['brand']);
            }
            if ($input['report_type'] == 'order_details' || $input['report_type'] == 'order_po_details') {
                $collection = collect($collection)->whereIn('brand', $input['brand']);
            }
        }

        // dd($input,$collection);
        //Style Search
        if (isset($input['style']) && $input['report_type'] != 'po_cutting_sheet' && count($input['style']) > 0) {
            if ($input['report_type'] == 'shipment_schedule') {
                $collection = collect($collection)->whereIn('buyer_style', $input['style']);
            }
            if ($input['report_type'] == 'style_details') {
                $collection = collect($collection)->whereIn('stl_id', $input['style']);
            }
            if ($input['report_type'] == 'production_status' || $input['report_type'] == 'order_details' || $input['report_type'] == 'order_po_details') {

                $collection = collect($collection)->whereIn('style', $input['style']);
            }
        }
        //Order Search
        if (isset($input['order']) && ($input['report_type'] == 'production_status' || $input['report_type'] == 'order_details' || $input['report_type'] == 'order_po_details' || $input['report_type'] == 'shipment_schedule')) {
            if ($input['report_type'] == 'production_status') {
                $collection = collect($collection)->where('mbm_order', $input['order']);
            }
            if ($input['report_type'] == 'shipment_schedule') {
                $collection = collect($collection)->where('order_no', $input['order']);
            }
        }
        if (isset($input['po_no'])) {
            if ($input['report_type'] == 'production_status') {
                $collection = collect($collection)->where('po', $input['po_no']);
            }
            if ($input['report_type'] == 'shipment_schedule') {
                $collection = collect($collection)->where('po_no', $input['po_no']);
            }
        }
        // dd($input,$collection);

        //Month/Year/Date Range Search
        if (isset($input['date_type'])) {

            $from_date = '';
            $to_date   = '';

            if ($input['date_type'] == 'month') {
                if ($input['year_month'] != '') {
                    $year_month = $input['year_month'];
                    $from_date = date('Y-m-01', strtotime($year_month));
                    $to_date   = date('Y-m-t', strtotime($year_month));


                    if (($input['report_type'] == 'order_details' || $input['report_type'] == 'order_po_details') && isset($input['year_month'])) {
                        $year = date('Y', strtotime($year_month));
                        $month = date("M", strtotime($year_month));
                        // dd($year,$month);
                        if($input['report_type'] == 'order_details'){
                            $year = substr($year, 2, 2);
                        }
                        $collection = collect($collection)->where('year', $year)->where('month', $month);
                    }
                }
            } elseif ($input['date_type'] == 'year') {
                if ($input['year'] != '') {
                    $year = $input['year'];

                    $from_date = $year . '-01-01';
                    $to_date   = $year . '-12-31';

                    if (($input['report_type'] == 'style_details' || $input['report_type'] == 'order_details' || $input['report_type'] == 'order_po_details') && isset($input['year'])) {
                        if($input['report_type'] == 'order_details'){
                            $year = substr($year, 2, 2);
                        }

                        // dd($year);
                        $collection = collect($collection)->where('year', $year);
                    }
                }
            } else {
                if ($input['from_date'] != '' && $input['to_date'] != '') {
                    $from_date = date('Y-m-d', strtotime($input['from_date']));
                    $to_date   = date('Y-m-d', strtotime($input['to_date']));
                }
            }
            if ($input['report_type'] == 'production_status') {
                if ($from_date != '' && $to_date != '') {
                    $collection = collect($collection)->whereBetween('del_date', [$from_date, $to_date]);
                }
            }
            if ($input['report_type'] == 'shipment_schedule') {
                if ($from_date != '' && $to_date != '') {
                    $collection = collect($collection)->whereBetween('tod', [$from_date, $to_date]);
                }
            }
            if ($input['report_type'] == 'order_po_details') {
                if ($from_date != '' && $to_date != '') {
                    $start_month    = (new DateTime($from_date))->modify('first day of this month');
                    $end_month      = (new DateTime($to_date))->modify('first day of next month');
                    $interval = DateInterval::createFromDateString('1 month');
                    $period   = new DatePeriod($start_month, $interval, $end_month);
                    $months = [];
                    foreach ($period as $dt) {
                        $months[] = $dt->format("M");
                    }
                    $year = date('Y', strtotime($from_date));

                    $collection = collect($collection)->whereIn('month', $months)->where('year', $year);
                }
            }
        }

        //Ex Factory Date Search
        if (isset($input['ex_factory_date'])) {
            $ex_factory_date = $input['ex_factory_date'] ? date('Y-m-d', strtotime($input['ex_factory_date'])) : date('Y-m-d');
            if ($input['report_type'] == 'order_details' || $input['report_type'] == 'order_po_details') {
                $collection = collect($collection)->where('ex_factory_date', $ex_factory_date);
            }
        }

        if(isset($input['global_search']))
        {

            if($input['report_type'] == 'style_details' || $input['report_type'] == 'order_details' || $input['report_type'] == 'production_status' || $input['report_type'] == 'order_details' ||
             $input['report_type'] == 'shipment_schedule')
            {
                // dd($input['global_search']);
                if($input['report_type'] == 'style_details'){
                    $collection = collect($collection)->filter(function($item) use ($input){
                        return strtolower($item->buyer) == strtolower($input['global_search']) ||
                        strtolower($item->style) == strtolower($input['global_search']) ||
                        strtolower($item->brand) == strtolower($input['global_search']) ||
                        strtolower($item->product_type) == strtolower($input['global_search']) ||
                        strtolower($item->garment_type) == strtolower($input['global_search']) ||
                        strtolower($item->season) == strtolower($input['global_search']) ||
                        $item->cm == $input['global_search'] ||
                        $item->wsh == $input['global_search'] ||
                        $item->fob == $input['global_search'] ||
                        $item->smv == $input['global_search'] ||
                        $item->year == $input['global_search'] ||
                        strtolower($item->gender) == strtolower($input['global_search']);
                    });
                }
                if($input['report_type'] == 'production_status'){
                    $collection = collect($collection)->filter(function($item) use ($input){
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
                if($input['report_type'] == 'order_details'){
                    $collection = collect($collection)->filter(function($item) use ($input){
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
                if($input['report_type'] == 'shipment_schedule'){
                    $collection = collect($collection)->filter(function($item) use ($input){
                        return strtolower($item->unit) == strtolower($input['global_search']) ||
                        strtolower($item->order_no) == strtolower($input['global_search']) ||
                        strtolower($item->buyer) == strtolower($input['global_search']) ||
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

            }
        }


        return $collection;
    }



}
