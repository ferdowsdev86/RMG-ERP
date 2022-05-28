<?php

namespace App\Http\Controllers\Merch\Reports;

use DateTime;
use DateInterval;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use App\Models\Hr\Benefits;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Exports\Hr\SalarySheetExport;
use App\Repository\Hr\SalaryRepository;
use DB, Excel, DatePeriod;
use App\Repository\Hr\EmployeeRepository;
use App\Exports\Merch\ReportBuilderExport;

class ReportBuilderController extends Controller
{
    protected $salary;
    protected $employee;
    public function __construct(SalaryRepository $salary, EmployeeRepository $employee)
    {
        ini_set('zlib.output_compression', 1);
        $this->salary = $salary;
        $this->employee = $employee;
    }

    public function index(Request $request)
    {
        $data['lastSegment'] = request()->segment(count(request()->segments()));
        $year        = $request->year ?? date('Y');
        $yearMonth   = $request->year_month ?? date('Y-m');
        $data['input']     = $request->all();
        $data['year']      = $year;
        $data['yearMonth'] = $yearMonth;
        $data['date']      = date('Y-m-d');
        $data['unitList']  = collect(unit_authorization_by_id())->pluck('hr_unit_short_name', 'hr_unit_id');
        $data['buyers']    = collect(buyer_by_id())->map(function ($buyer) {
            return collect($buyer)->only(['b_id', 'b_name']);
        })->values();

        $data['styles']    = DB::table('mr_style')->select('stl_id', 'stl_no')->get();
        $data['brands']    = DB::table('mr_brand')->select('br_id', 'br_name')->get();
        $data['orders']    =DB::table('mr_order_entry')
        ->whereIn('mr_buyer_b_id', auth()->user()->buyer_permissions())
        ->pluck('order_code','order_id');
        return view('merch.reports.index', compact('data'));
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
            // dd($input['report_type']);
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
            } elseif ($input['report_type'] == 'capacity_utilization') {
                $data = $this->capacityUtilizationReport();
            } elseif ($input['report_type'] == 'load_vs_capacity') {
                $data = $this->loadVsCapacityReport($input);
            }

            if ($input['report_type'] == 'production_status' || $input['report_type'] == 'order_details' || $input['report_type'] == 'order_po_details' || $input['report_type'] == 'shipment_schedule') {
                if (isset($input['buyer'])) {
                    $input['buyer'] = collect(DB::table('mr_buyer')->whereIn('b_id', $input['buyer'])->get('b_name'))->pluck('b_name')->all();
                }
                if (isset($input['brand'])) {
                    $input['brand'] = collect(DB::table('mr_brand')->whereIn('br_id', $input['brand'])->get('br_name'))->pluck('br_name')->all();
                }
                if (isset($input['style'])) {
                    $input['style'] = DB::table('mr_style')->where('stl_id', $input['style'])->value('stl_no');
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
            if ($input['report_type'] != 'capacity_utilization') {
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
        //Style Search
        if (isset($input['style']) && $input['report_type'] != 'po_cutting_sheet' && count(array($input['style'])) > 0) {
            if ($input['report_type'] == 'style_details') {
                $collection = collect($collection)->where('stl_id', $input['style']);
            }
            if ($input['report_type'] == 'production_status' || $input['report_type'] == 'order_details' || $input['report_type'] == 'order_po_details') {
                $collection = collect($collection)->where('style', $input['style']);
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
                        $collection = collect($collection)->where('year', $year)->where('month', $month);
                    }
                }
            } elseif ($input['date_type'] == 'year') {
                if ($input['year'] != '') {
                    $year = $input['year'];
                    $from_date = $year . '-01-01';
                    $to_date   = $year . '-12-31';

                    if (($input['report_type'] == 'order_details' || $input['report_type'] == 'order_po_details') && isset($input['year'])) {
                        // $year = substr($year, 2, 2);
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
                    $collection = collect($collection)->whereBetween('final_inspection_date', [$from_date, $to_date]);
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

        return $collection;
    }

    protected function styleDetailsReportData()
    {
        return   DB::table('mr_style as a')
            ->select(
                'a.stl_no as style',
                'a.stl_year as year',
                'b.se_name as season',
                'd.b_name as buyer',
                'a.gender',
                'f.prd_type_name as product_type',
                'g.br_name as brand',
                'h.gmt_name as garment_type',
                'a.stl_smv as smv',
                'a.mr_buyer_b_id',
                'a.stl_id',
                'g.br_id',
                'oc.cm as cm',
                'oc.agent_fob as fob',
                'wsh.unit_price as wsh',
            )
            ->join('mr_season as b', 'a.mr_season_se_id', '=', 'b.se_id')
            ->join('mr_buyer as d', 'a.mr_buyer_b_id', '=', 'd.b_id')
            ->join('mr_product_type as f', 'a.prd_type_id', '=', 'f.prd_type_id')
            ->join('mr_brand as g', 'a.mr_buyer_b_id', '=', 'g.br_id')
            ->join('mr_garment_type as h', 'a.gmt_id', '=', 'h.gmt_id')
            ->leftJoin("mr_stl_bom_other_costing AS oc", "a.stl_id", "=", "oc.mr_style_stl_id")

            ->leftJoin('mr_style_operation_n_cost as wsh', function ($join) {
                $join->on('a.stl_id', '=', 'wsh.mr_style_stl_id')
                    ->where('wsh.mr_operation_opr_id', 9)
                    ->where('wsh.opr_type', 2);
            })


            // ->leftJoin('mr_style_operation_n_cost as wsh', 'a.stl_id', '=', 'wsh.mr_style_stl_id')
            ->where('stl_status', '=', 0)
            ->orderby('a.stl_year', 'desc')
            ->get();
    }

    protected function productionStatusReportData()
    {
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
            ->groupBy(['a.mbm_order', 'a.unit', 'a.buyer', 'a.style', 'a.item', 'a.po', 'a.del_date', 'a.po_qty'])
            ->orderBy('a.del_date', 'desc')
            ->get())->map(function ($q) {
            $q->order_no           = $q->mbm_order;
            $q->month              = date('M', strtotime($q->del_date));
            $q->year               = date('Y', strtotime($q->del_date));
            $q->style_description  = $q->item;
            $q->po_no              = $q->po;
            $q->ex_factory_date    = $q->del_date;
            $q->po_quantity        = $q->po_qty;
            $q->total_cutting      = $q->total_cut;
            $q->total_sewing       = $q->total_sew;
            $q->total_wash_send    = $q->wash_send;
            $q->total_wash_receive = $q->wash_received;
            $q->total_finishing    = $q->fns_output;
            $q->total_packing      = $q->pack_qty;
            $q->total_ship         = $q->ship_qty;
            return $q;
        })->all();
    }

    protected function orderDetailsReportData()
    {
        $monthlyOrder = DB::table('mr_order_entry as a')
            ->select(
                'e.hr_unit_short_name as unit',
                'a.order_code as order_no',
                'a.order_qty',
                'a.order_delivery_date as ex_factory_date',
                'b.se_name as season',
                'c.stl_no as style',
                'f.br_name as brand',
                'c.stl_smv as smv',
                DB::raw('0 as cm '),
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
                'd.b_name as buyer',
                'a.order_id',
                'c.stl_id',
                DB::raw('round((a.order_qty*c.stl_smv)/60) as sah'),
                DB::raw('null as file_no')
            )
            ->join('mr_season as b', 'a.mr_season_se_id', '=', 'b.se_id')
            ->join('mr_style as c', 'a.mr_style_stl_id', '=', 'c.stl_id')
            ->join('mr_buyer as d', 'a.mr_buyer_b_id', '=', 'd.b_id')
            ->join('hr_unit as e', 'a.unit_id', '=', 'e.hr_unit_id')
            ->join('mr_brand as f', 'a.mr_brand_br_id', '=', 'f.br_id')
            ->orderBy('a.order_year', 'desc')
            ->orderBy('a.order_month', 'desc')
            ->get();

        $getPoList = DB::table('mr_purchase_order')
            ->select('mr_order_entry_order_id as order_id', DB::raw('SUM(po_qty) as po_qty'))
            ->groupBy('mr_order_entry_order_id')
            ->pluck('po_qty', 'order_id');


        $monthlyOrder = collect($monthlyOrder)->map(function ($q) use ($getPoList) {
            $q->po_qty = $getPoList[$q->order_id] ?? 0;
            $q->status = 0;
            if (!isset($getPoList[$q->order_id])) {
                $q->status = 0; // 0 for Danger
            } elseif ($q->order_qty != $q->po_qty) {
                $q->status = 1; // 1 for warning
            } elseif ($q->po_qty == $q->order_qty) {
                $q->status = 2; // 2 for sucess
            }

            return $q;
        })->all();



        $MonthlyOracleOrders = DB::table('mbm_order_fileupload as a')
            ->select(
                'a.company as unit',
                'a.mbm_order as order_no',
                'a.qty as order_qty',
                'a.gdd as ex_factory_date',
                DB::raw('null as season'),
                'a.br1 as style',
                'a.smv',
                DB::raw('null as pcd_date'),
                'a.yr as year',
                'a.mon as month',
                'a.byr as buyer',
                'a.cm as cm',
                'a.fno as file_no',
                DB::raw('null as order_id'),
                DB::raw('null as brand'),
                DB::raw('null as stl_id'),
                DB::raw('round((a.qty*a.smv)/60) as sah')
            )
            ->join('mr_buyer as b', 'a.mbm_byrID', '=', 'b.b_id')
            ->orderBy('a.yr', 'desc')
            ->orderBy('a.mon', 'desc')
            ->get();

        $mbmPoList = DB::table('order_po_infos')
            ->select('mbm_order', DB::raw('SUM(qty) as po_qty'))
            ->groupBy('mbm_order')
            ->pluck('po_qty', 'mbm_order');

        $MonthlyOracleOrders = collect($MonthlyOracleOrders)->map(function ($q) use ($mbmPoList) {
            $q->po_qty = $mbmPoList[$q->order_no] ?? 0;
            $q->status = 0;
            if (!isset($mbmPoList[$q->order_no])) {
                $q->status = 0; // 0 for Danger
            } elseif ($q->order_qty != $q->po_qty) {
                $q->status = 1; // 1 for warning
            } elseif ($q->po_qty == $q->order_qty) {
                $q->status = 2; // 2 for sucess
            }
            return $q;
        })->all();

        $monthlyOrder = array_merge($monthlyOrder, $MonthlyOracleOrders);

        $orderStlId = collect($monthlyOrder)->pluck('stl_id', 'order_id')->toArray();

        $styleFob = DB::table('mr_stl_bom_other_costing')->select('mr_style_stl_id', 'cm as styleCM', 'agent_fob as styleFob')
            ->whereIn('mr_style_stl_id', array_values($orderStlId))->get()->keyBy('mr_style_stl_id');

        $orderFob = DB::table('mr_order_bom_other_costing')->select('mr_style_stl_id', 'cm as orderCM', 'agent_fob as orderFob')
            ->whereIn('mr_order_entry_order_id', array_keys($orderStlId))->get()->keyBy('mr_style_stl_id');

        $washCost = DB::table('mr_style_operation_n_cost')
            ->select('mr_style_stl_id', 'opr_type', 'mr_operation_opr_id', 'unit_price')
            ->whereIn('mr_style_stl_id', array_values($orderStlId))
            ->where('mr_operation_opr_id', 9)
            ->get()->keyBy('mr_style_stl_id');

        $monthlyOrder = collect($monthlyOrder)->map(function ($q) use ($styleFob, $orderFob, $washCost) {
            $q->unit = $q->unit == 'CEG' ? 'CEIL' : $q->unit;
            $q->cm =  $q->cm != null ? $q->cm : ($styleFob[$q->stl_id]->styleCM ?? 0);
            $q->total_fob = $styleFob[$q->stl_id]->styleFob ?? 0;
            $q->orderCM = $orderFob[$q->stl_id]->orderCM ?? 0;
            $q->orderFob = $orderFob[$q->stl_id]->orderFob ?? 0;
            $q->wash_cm = $washCost[$q->stl_id]->unit_price ?? 0;
            return $q;
        });

        return $monthlyOrder;
    }

    protected function orderPODetailsReportData($request)
    {
        $monthlyOrder = DB::table('mr_order_entry as a')
            ->select(
                'e.hr_unit_short_name as unit',
                'a.order_code as order_no',
                'a.order_qty',
                'a.order_delivery_date as ex_factory_date',
                'b.se_name as season',
                'c.stl_no as style',
                'c.stl_product_name as style_ref_2',
                'f.br_name as brand',
                'c.stl_smv as smv',
                'g.cm',
                'a.pcd as pcd_date',
               'a.order_year as year',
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
                'd.b_name as buyer',
                'a.order_id',
                'c.stl_id',
                DB::raw('round((a.order_qty*c.stl_smv)/60) as sah'),
                DB::raw('null as file_no')
            )
            ->join('mr_season as b', 'a.mr_season_se_id', '=', 'b.se_id')
            ->join('mr_style as c', 'a.mr_style_stl_id', '=', 'c.stl_id')
            ->join('mr_stl_bom_other_costing as g', 'c.stl_id', '=', 'g.mr_style_stl_id')
            ->join('mr_buyer as d', 'a.mr_buyer_b_id', '=', 'd.b_id')
            ->join('mr_brand as f', 'a.mr_brand_br_id', '=', 'f.br_id')
            ->join('hr_unit as e', 'a.unit_id', '=', 'e.hr_unit_id')
            // ->orderBy('a.order_year', 'desc')
            // ->orderBy('a.order_month', 'desc')
            ->get();
        
     

        $MonthlyOracleOrders = collect([]);

        if (!isset($request->brand)) {
            $MonthlyOracleOrders = DB::table('mbm_orders as a')
                ->select(
                    'a.company as unit',
                    'a.mbm_order as order_no',
                    'a.qty as order_qty',
                    'a.gdd as ex_factory_date',
                    'a.ssn as se_name',
                    'a.br1 as style',
                    'a.br2 as style_ref_2',
                    'a.smv',
                    'a.pcd',
                    'a.yr as year',
                    'a.mon as month',
                    'a.byr as buyer',
                    'a.cm',
                    'a.fno as file_no',
                    DB::raw('null as order_id'),
                    DB::raw('null as stl_id'),
                    DB::raw('null as brand'),
                    DB::raw('round((a.qty*a.smv)/60) as sah')
                )
                ->join('mr_buyer as b', 'a.mbm_byrID', '=', 'b.b_id')
                // ->orderBy('a.yr', 'desc')
                // ->orderBy('a.mon', 'desc')
                ->get();

        }

        $monthlyOrder = array_merge($monthlyOrder->toArray(), $MonthlyOracleOrders->toArray());


        $orderId = collect($monthlyOrder)->pluck('order_id');

        $mbmorderId = collect($MonthlyOracleOrders)->pluck('order_no');

        $orderStlId = collect($monthlyOrder)->pluck('stl_id', 'order_id')->toArray();


        $styleFob = DB::table('mr_stl_bom_other_costing')
            ->select('mr_style_stl_id', 'cm as styleCM', 'agent_fob as styleFob')
            ->whereIn('mr_style_stl_id', array_values($orderStlId))
            ->get()->keyBy('mr_style_stl_id');

        $orderFob = DB::table('mr_order_bom_other_costing')
            ->select('mr_style_stl_id', 'cm as orderCM', 'agent_fob as orderFob')
            ->whereIn('mr_order_entry_order_id', array_keys($orderStlId))
            ->get()->keyBy('mr_style_stl_id');

        $washCost = DB::table('mr_style_operation_n_cost')
            ->select('mr_style_stl_id', 'opr_type', 'mr_operation_opr_id', 'unit_price')
            ->whereIn('mr_style_stl_id', array_values($orderStlId))
            ->where('mr_operation_opr_id', 9)
            ->get()->keyBy('mr_style_stl_id');

        $erppoList = DB::table('mr_purchase_order as a')
            ->select('a.po_id as id','a.mr_order_entry_order_id','b.order_code as mbm_order', 'a.po_no', 'a.po_qty', 'a.po_ex_fty', 'c.clr_name')
            ->leftjoin('mr_order_entry as b', 'a.mr_order_entry_order_id', '=', 'b.order_id')
            ->leftJoin('mr_material_color as c', 'c.clr_id', '=', 'a.clr_id')
            ->whereIn('a.mr_order_entry_order_id', $orderId)
            ->get()->groupBy('mbm_order');

        $mbmPoList = DB::table('order_po_infos')
            ->select('id','mbm_order', 'po_nbr as po_no', 'qty as po_qty', 'po_gdd as po_ex_fty', DB::raw('null as clr_name'))
            ->whereIn('mbm_order', $mbmorderId)
            ->groupBy('mbm_order')
            ->get();

        $poList = array_merge($erppoList->toArray(), $mbmPoList->toArray());
        $monthlyOrder = collect($monthlyOrder)->map(function ($q) use ($styleFob, $orderFob, $washCost, $poList, $mbmPoList) {
            $q->uniqid = 
            $q->cm = $q->cm != null ? $q->cm : $styleFob[$q->stl_id]->styleCM ?? 0;
            $q->total_fob = $styleFob[$q->stl_id]->styleFob ?? 0;
            $q->orderCM = $orderFob[$q->stl_id]->orderCM ?? 0;
            $q->orderFob = $orderFob[$q->stl_id]->orderFob ?? 0;
            $q->wash_cm = $washCost[$q->stl_id]->unit_price ?? 0;
            $q->po_no = isset($poNumber[$q->order_no]) ? $poNumber[$q->order_no]['po_no'] : 0;
            $q->po_color = isset($poNumber[$q->order_no]) ? $poNumber[$q->order_no]['po_color'] : 0;
            $q->poList = $poList[$q->order_no] ?? [''];
            
            if (count($q->poList) > 0) {
                $q->total_po = collect($q->poList)->sum('po_qty');
            } else {
                $q->total_po = 0;
            }
            return $q;
        });

        return $monthlyOrder;
    }

    public function shipmentScheduleReport()
    {
        // $MonthlyOracleOrders = DB::table('mbm_order_fileupload as a')
        //     ->select(
        //         'a.company as unit',
        //         'a.mbm_order as order_no',
        //         'a.qty as order_qty',
        //         'a.gdd as ex_factory_date',
        //         DB::raw('null as season'),
        //         'a.br1 as style',
        //         'a.br2 as style_ref_2',
        //         'a.smv',
        //         DB::raw('null as pcd_date'),
        //         'a.yr as year',
        //         'a.mon as month',
        //         'a.byr as buyer',
        //         'a.cm',
        //         'a.fno as file_no',
        //         DB::raw('null as order_id'),
        //         DB::raw('null as stl_id'),
        //         DB::raw('null as brand'),
        //         DB::raw('round((a.qty*a.smv)/60) as sah')
        //     )
        //     ->join('mr_buyer as b', 'a.mbm_byrID', '=', 'b.b_id')
        //     ->orderBy('a.yr', 'desc')
        //     ->orderBy('a.mon', 'desc')
        //     ->get();


        $orderList = DB::table('mr_purchase_order as a')
            ->select(
                'e.hr_unit_short_name as unit',
                'b.order_code as order_no',
                'd.b_name as buyer',
                'c.stl_no as buyer_style',
                'a.po_no',
                'cnt.cnt_name as country',
                'a.po_qty',
                'mc.clr_name as color_name',
                'a.po_qty as color_qty',
                'b.order_delivery_date as final_inspection_date',
                DB::raw('DATE_ADD(b.order_delivery_date, INTERVAL 1 DAY) as tod'),
                'g.cm',
                'g.buyer_fob as fob',
                'c.stl_smv as smv',
                'wsh.unit_price as wsh',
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
            ->rightJoin('mr_order_entry as b', 'a.mr_order_entry_order_id', '=', 'b.order_id')
            ->join('mr_country as cnt', 'a.po_delivery_country', '=', 'cnt.cnt_id')
            ->join('mr_material_color as mc', 'mc.clr_id', '=', 'a.clr_id')
            ->join('mr_style as c', 'b.mr_style_stl_id', '=', 'c.stl_id')
            ->join('mr_stl_bom_other_costing as g', 'c.stl_id', '=', 'g.mr_style_stl_id')
            ->join('mr_buyer as d', 'b.mr_buyer_b_id', '=', 'd.b_id')
            ->join('mr_brand as f', 'b.mr_brand_br_id', '=', 'f.br_id')
            ->join('hr_unit as e', 'b.unit_id', '=', 'e.hr_unit_id')
            ->leftJoin('mr_style_operation_n_cost as wsh', 'b.mr_style_stl_id', '=', 'wsh.mr_style_stl_id')
            ->orderByDesc('b.order_delivery_date')
            ->get();

        // dd($erppoList);
        $oracleOrderList = DB::table('order_po_infos as po')
            ->select(
                'a.company as unit',
                'a.mbm_order as order_no',
                'po.mbm_order',
                'a.byr as buyer',
                'a.br1 as buyer_style',
                'po.po_nbr as po_no',
                'po.country',
                'po.qty as po_qty',
                DB::raw('null as color_name'),
                'po.qty as color_qty',
                'a.gdd as final_inspection_date',
                DB::raw('DATE_ADD(a.gdd, INTERVAL 1 DAY) as tod'),
                'po.po_gdd as po_ex_fty',
                'a.cm',
                'po.po_fob as fob',
                'a.smv',
                DB::raw('null as wsh'),
                'a.yr as year',
                'a.mon as month'
            )
            ->rightJoin('mbm_order_fileupload as a', 'po.mbm_order', '=', 'a.mbm_order')
            ->orderByDesc('a.gdd')
            ->get();
        $oracleOrderList = collect($oracleOrderList)->map(function ($q) {
            $q->unit = $q->unit == 'CEG' ? 'CEIL' : $q->unit;
            $q->order_no = $q->order_no ? $q->order_no : $q->mbm_order;
            return $q;
        })->all();
        $orderListData = collect(array_merge($orderList->toArray(), $oracleOrderList))->sortBy('year');
        return $orderListData->all();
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
            ->leftJoin('mr_order_entry As oe', 'po.mr_order_entry_order_id', '=', 'oe.order_id')
            ->leftJoin('mr_po_size_qty As psq', 'po.po_id', '=', 'psq.po_id')
            ->leftJoin('mr_product_size As ps', 'psq.mr_product_size_id', '=', 'ps.id')
            ->when(!empty($input['buyer']), function ($query) use ($input) {
                return $query->whereIn('oe.mr_buyer_b_id', $input['buyer']);
            })
            ->when(isset($input['style']), function ($query) use ($input) {
                return $query->where('oe.mr_style_stl_id', $input['style']);
            })
            ->when(isset($input['delivery_date']), function ($query) use ($input) {
                return $query->where('oe.order_delivery_date', $input['delivery_date']);
            })
            ->when(isset($input['po_no']), function ($query) use ($input) {
                return $query->where('po.po_no', $input['po_no']);
            })

            ->select('po.po_id as po_id', 'po.po_no as po_no', 'po.clr_id as clr_id', 'po.po_qty as po_qty', 'oe.order_delivery_date as order_delivery_date', 'psq.qty as qty', 'ps.mr_product_pallete_name as mr_product_pallete_name')
            ->orderBy('oe.order_delivery_date', 'DESC')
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
        foreach ($allPo as  $key => $po) {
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

    public function capacityUtilizationReport()
    {
        $data = [];
        $toDate = date('Y-m-t', strtotime('+3 months'));
        $fromDate = date('Y-m-01');

        $mornthYear = DB::table('mr_order_entry as a')
            ->select(DB::raw('(CASE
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
            END) AS order_mon'), 'a.order_year', 'e.hr_unit_short_name', 'a.order_qty', 'f.b_name')
            ->join('hr_unit as e', 'a.unit_id', '=', 'e.hr_unit_id')
            ->join('mr_buyer as f', 'a.mr_buyer_b_id', '=', 'f.b_id')
            ->whereBetween('a.order_delivery_date', [$fromDate, $toDate])
            ->get();

        $months = [];
        while (date('Y-m', strtotime($fromDate)) < date('Y-m', strtotime($toDate))) {
            if (count($months) == 0) {
                $fromDate = date('M-Y', strtotime($fromDate));
            } else {
                $fromDate = date('M-Y', strtotime("+1 month", strtotime($fromDate)));
            }
            $months[] = $fromDate;
        }

        $mornthYear = collect($mornthYear)->map(function ($q) {
            $q->monthyear = ($q->order_mon . "-" . $q->order_year);
            unset($q->order_mon, $q->order_year);
            return $q;
        });

        $mornthbyr = collect($mornthYear)->groupBy('hr_unit_short_name', true)
            ->map(function ($p) use ($months) {
                return collect($p)->groupBy('b_name', true)
                    ->map(function ($q) use ($months) {
                        return collect($months)->map(function ($x) use ($q) {
                            return (object)[
                                'o_qty' => collect($q)->where('monthyear', $x)->sum('order_qty') ?? 0,
                                'month' => $x
                            ];
                        });
                    });
            });

        $byr = collect($mornthYear)->groupBy('hr_unit_short_name', true)
            ->map(function ($p) use ($months) {
                return collect($months)->map(function ($x) use ($p) {
                    return (object)[
                        'o_qty' => collect($p)->where('monthyear', $x)->sum('order_qty') ?? 0,
                        'month' => $x
                    ];
                });
            });

        $byrmnthtot = collect($byr)
            ->map(function ($t) {
                return collect($t)->groupBy('month', true)
                    ->map(function ($q) {
                        return (object)[
                            'o_qty' => collect($q)->pluck('o_qty')->first()
                        ];
                    });
            });

        $byrTotal = collect($mornthYear)->groupBy('hr_unit_short_name', true)
            ->map(function ($p) use ($months) {
                return collect($p)->groupBy('b_name', true)
                    ->map(function ($q) use ($months) {
                        return (object)[
                            'bTotal' => collect($q)->whereIn('monthyear', $months)->sum('order_qty') ?? 0
                        ];
                    });
            });

        $capacityReserv = DB::table('fac_caticity as a')
            ->select('b.hr_unit_short_name', 'a.quantity')
            ->leftJoin('hr_unit as b', 'a.hr_unit_id', 'b.hr_unit_id')
            ->get();

        $capacityReserv1 = collect($capacityReserv)->groupBy('hr_unit_short_name', true)
            ->map(function ($p) {
                return (object)[
                    'capacityQty' => collect($p)->sum('quantity'),
                    'capacityQty1' => collect($p)->sum('quantity'),
                    'capacityQty2' => collect($p)->sum('quantity'),
                    'capacityQty3' => collect($p)->sum('quantity')
                ];
            });

        $mb = [];
        $capUtilize = collect($byrmnthtot)
            ->map(function ($p, $b) use ($capacityReserv1) {
                $x = 0;
                return collect($p)->map(function ($value) use ($capacityReserv1, $x, $b) {
                    if ($x > 0) {
                        $capacityColumn = 'capacityQty' . $x;
                    } else {
                        $capacityColumn = 'capacityQty';
                    }
                    $capacityResValue = $capacityReserv1[$b] ?? '';
                    if ($capacityResValue != '') {
                        $capacityQ = $capacityResValue->{$capacityColumn};
                        $mb = [
                            'capUtz' => round(($value->o_qty / $capacityQ) * 100, 2)
                        ];
                    } else {
                        $mb = [
                            'capUtz' => 0
                        ];
                    }

                    $x = $x + 1;
                    return $mb;
                });
            });
        $data['mornthbyr'] = $mornthbyr;
        $data['months'] = $months;
        $data['byrTotal'] = $byrTotal;
        $data['byrmnthtot'] = $byrmnthtot;
        $data['capacityReserv1'] = $capacityReserv1;
        $data['capUtilize'] = $capUtilize;
        // dd($data);
        return $data;
    }

    public function loadVsCapacityReport($input)
    {
       
        $data = [];

        if (!isset($input['LvCunit'])) {
            $input['LvCunit'] = null;
        }
        
        $getResvation = DB::table('mr_capacity_reservation as a')
            ->select(
                'c.hr_unit_short_name',
                'b.b_name',
                'd.prd_type_name',
                'a.res_month',
                'a.res_year',
                DB::raw('concat(a.res_year,a.res_month) as month_yr'),
                'a.res_quantity',
                'a.res_sah',
                'a.res_sewing_smv'
            )
            ->join('mr_buyer as b', 'a.b_id', '=', 'b.b_id')
            ->join('hr_unit as c', 'a.hr_unit_id', '=', 'c.hr_unit_id')
            ->join('mr_product_type as d', 'a.prd_type_id', '=', 'd.prd_type_id')
            ->where('a.res_year', '=', $input['year'])
            ->where('c.hr_unit_short_name', '=', $input['LvCunit'])
            ->orderBy('a.res_month', 'asc')
            ->get();

        $buyers = collect($getResvation)->pluck('b_name')->unique();

        $getOrder = DB::table('mr_order_entry as a')
            ->select(
                'c.hr_unit_short_name',
                'b.b_name',
                'd.prd_type_name',
                'a.order_month',
                'a.order_year',
                DB::raw('concat(a.order_year,a.order_month) as month_yr'),
                'a.order_qty'
            )
            ->selectRaw('CAST(x.stl_smv AS int) AS stl_smv')
            ->join('mr_style as x', 'a.mr_style_stl_id', '=', 'x.stl_id')
            ->join('mr_buyer as b', 'a.mr_buyer_b_id', '=', 'b.b_id')
            ->join('hr_unit as c', 'a.unit_id', '=', 'c.hr_unit_id')
            ->join('mr_product_type as d', 'x.prd_type_id', '=', 'd.prd_type_id')
            ->where('a.order_year', '=', $input['year'])
            ->where('c.hr_unit_short_name', '=', $input['LvCunit'])
            ->orderBy('a.order_month', 'asc')
            ->get();




        $order = collect($getOrder)->groupBy('month_yr', true)
            ->map(function ($q) {
                return $q->groupBy('b_name', true)
                    ->map(function ($buyer) {
                        return (object)[
                            'order_qty' => round(collect($buyer)->sum('order_qty'))
                        ];
                    });
            });

        $result = collect($getResvation)->groupBy('month_yr', true)
            ->map(function ($q) {
                return $q->groupBy('b_name', true)
                    ->map(function ($buyer) {
                        return (object)[
                            'total_res_qty' => round(collect($buyer)->sum('res_quantity')),
                            'res_sah' => round(collect($buyer)->sum('res_sah'))
                        ];
                    });
            });
        $totalRes = collect($getResvation)->groupBy('month_yr')
            ->map(function ($q) {
                return (object)[
                    'totalQty' => collect($q)->sum('res_quantity'),
                    'totalsah' => collect($q)->sum('res_sah')
                ];
            });

        $totalOrder = collect($getOrder)->groupBy('month_yr')
            ->map(function ($q) {
                $totalOrderSah = $q->sum(function ($s) {
                    return (($s->order_qty * $s->stl_smv) / 60);
                });

                return (object)[
                    'totalOrderQty' => collect($q)->sum('order_qty'),
                    'totalOrderSah' => round($totalOrderSah, 2)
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
}
