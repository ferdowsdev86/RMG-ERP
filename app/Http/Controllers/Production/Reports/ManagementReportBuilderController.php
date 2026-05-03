<?php
namespace App\Http\Controllers\Production\Reports;

use Str;
use Carbon\Carbon;
use App\Models\Hr\Line;
use App\Models\Hr\Unit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Packages\QueryExtra\QueryExtra;
use App\Models\ProductionTracking\Sewing\DailyLineTarget;
use App\Http\Controllers\Production\Operation\DailyProduction;

class ManagementReportBuilderController extends Controller
{
    public function __construct()
    {
        ini_set('zlib.output_compression', 1);
        ini_set('max_execution_time', 1500);
    }
    public function index()
    {
        $data = [
            'units' => Unit::where('hr_unit_id','<>',5)->select('hr_unit_id','hr_unit_short_name','hr_unit_name')->get(),
            'current_date' => date('Y-m-d', strtotime('-1 day')),
            'today' => date('Y-m-d'),
            'floors' => collect(floor_by_id())->pluck('hr_floor_name', 'hr_floor_id'),
        ];
        $accessUnits = [1, 2, 3, 8];
        $accessUnit = null;
        foreach ($accessUnits as $unit) {
            if (in_array($unit, auth()->user()->unit_permissions())) {
                $accessUnit = $unit;
                break;
            }
        }
        $data['cut_to_ship_modify'] = auth()->user()->can('Cut To Ship Modify');
        $data['unit_id'] = $accessUnit ?? auth()->user()->unit_permissions()[0];
        $data['buyers']  = DB::table('mr_buyer')->select('b_id','b_shortname')->get();
        return view('production.management.index', compact('data'));
    }

    public function gslOrderList(Request $request)
    {
        $orders = DB::table('mbm_os.os_orders')
        ->where('os_order_code','LIKE',"%{$request->search_text}%")
        ->selectRaw("id,os_order_code")
        ->get();
        return response()->json($orders);
    }

    public function report_data(Request $request)
    {
        $result['type'] = 'success';
        $input = $request->all();
        try {
            if ($input['report_type'] == 'cut_to_ship') {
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
            }else if ($input['report_type'] == 'day_wise_cut_to_ship') {
                $data = $this->cuttingToShipTrackingReport($input);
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
            }else if ($input['report_type'] == 'color_wise') {
                $data = $this->colorWiseReport($input);
                $result['input'] = $input;
                $result['data'] = $data;
                $urldata = http_build_query($input) . "\n";
                $result['url_data'] = url("/merch/reports/builder?$urldata&export=excel");
                // if (isset($input['export']) && $input['export'] == 'excel') {
                //     $filename = str_replace(' ', '-', ucwords(str_replace('_', ' ', $input['report_type'])) . ' Report');
                //     $filename .= '.xlsx';
                //     return Excel::download(new ReportBuilderExport($result, 'report_builder'), $filename);
                // }
                return response()->json($result);
            }
        } catch (\Exception $e) {
            $result['type'] = 'error';
            $result['message'] = $e->getMessage();
        }
        return response()->json($result);
    }

    public function cuttingToShipReport($input)
    {
        // dd(!empty($input['stl_no']),$input);
        $from_date = '';
        $to_date = '';
        if(isset($input['shipment_flag']) && $input['shipment_flag'] == 'true'){
            $shipFlag = 1;
        }else{
            $shipFlag = 0;
        }
        $fromToStatus = 0;
        if($shipFlag == 1){
            if(empty($input['from_delivery_date']) && empty($input['to_delivery_date'])) {
                $fromToStatus = 1;
            }
            if($input['from_delivery_date'] == ''){
                $input['from_delivery_date'] = date('Y-m-d');
            }
            if($input['to_delivery_date'] == ''){
                $input['to_delivery_date'] = $input['from_delivery_date'];
            }
            $from_date = date('Y-m-d', strtotime($input['from_delivery_date']));
            $to_date = date('Y-m-d', strtotime($input['to_delivery_date']));
            $fromSelectedDate = $from_date;
        }else if (isset($input['production_date']) && $input['production_date'] != '') {
            /*$from_date = date('Y-m-d', strtotime($input['production_date']));
            $to_date = date('Y-m-d', strtotime('+30 days', strtotime($input['production_date'])));*/
            $from_date = date('Y-m-01', strtotime($input['production_date']));
            $fromSelectedDate = date('Y-m-d', strtotime($input['production_date']));
            $to_date = date('Y-m-t', strtotime($input['production_date']));
        }else{
            if($from_date == ''){
                $from_date = date('Y-m-d');
                $fromSelectedDate = $from_date;
            }
            if($to_date == ''){
                $to_date = $from_date;
            }
        }
        // dd($from_date, $to_date);
        $nonProdPO = DB::table('mr_purchase_order as a')
            ->select(
                'c.stl_no',
                'c.stl_img_link',
                'c.gender',
                'c.prd_type_id',
                'b.order_month as month',
                'b.order_year',
                'b.pcd as pcd_date',
                'b.order_id',
                'b.order_code as order_no',
                'b.unit_id',
                'b.mr_buyer_b_id as b_id',
                'b.mr_style_stl_id as stl_id',
                'b.order_delivery_date',
                'b.order_qty',
                'b.mr_season_se_id',
                'a.po_no',
                'a.po_id',
                'a.clr_id',
                'a.po_ex_fty',
                'a.po_qty',
                'a.wash_receive_qty',
                'a.wash_delivery_qty',
                DB::raw("'0' as stl_flag"),
                DB::raw("'regular' as category"),
                // DB::raw("'1' as ord_flag"),
                DB::raw("'0' as po_cutting"),
                DB::raw("'0' as sewing_in"),
                DB::raw("'0' as po_sewing"),
                DB::raw("'0' as finishing_in"),
                DB::raw("'0' as po_finishing"),
                DB::raw("'0' as wash_in"),
                DB::raw("'0' as po_wash"),
                DB::raw("(SELECT SUM(dp.packing_qty) FROM mbm_production.pr_po_packing as dp WHERE dp.po_id = a.po_id AND dp.lock_status = '1') as po_packing"),
                DB::raw("(SELECT SUM(dp.shift_qty) FROM mbm_production.pr_challan_child as dp WHERE dp.po_id = a.po_id) as po_ship_qty"),
                'a.po_delivery_country'
            )
            ->join('mr_order_entry as b', 'a.mr_order_entry_order_id', 'b.order_id')
            ->join('mr_style as c', 'b.mr_style_stl_id', '=', 'c.stl_id')
            ->leftJoin('daily_productions as dp', 'a.po_id', 'dp.po_id')
            ->whereNotNull('a.po_no')
            ->whereNotNull('a.po_qty')
            ->where('b.prod_unit', $input['unit_id'])
            ->whereBetween('a.po_ex_fty', [$from_date, $to_date])
            ->whereNull('dp.po_id')
            ->when(isset($input['stl_id']), function ($q) use ($input) {
                $q->where('b.mr_style_stl_id', $input['stl_id']);
            })
            ->when(isset($input['buyer_id']), function ($q) use ($input) {
                $q->where('b.mr_buyer_b_id', $input['buyer_id']);
            })
            ->when(isset($input['order_id']) && $input['order_id'] != '', function ($q) use ($input) {
                $q->where('a.mr_order_entry_order_id', $input['order_id']);
            })
            ->when(isset($input['stl_no']) && !empty($input['stl_no']), function ($q) use ($input) {
                $q->where('c.stl_no', 'like', '%'.$input['stl_no'].'%');
            })
            ->when(isset($input['po_no']) && $input['po_no'] != '', function ($q) use ($input) {
                $q->where('a.po_no', 'like', '%'.$input['po_no'].'%');
            })
            ->get();

        $countries = country_by_id();

        $todayProdPo = [];
        $prodPoIds = [];

        if($shipFlag == 0){
            $todayProdPo = DB::table('daily_productions')
                ->select('po_id', 'mr_operation_type_id')
                ->where('prod_date', date('Y-m-d',strtotime($fromSelectedDate)))
                ->where('prod_unit_id', $input['unit_id'])
                ->where('prod_qty', '>', 0)
                // ->distinct()
                ->groupBy('po_id')
                ->pluck('mr_operation_type_id', 'po_id');
            if(count($todayProdPo) > 0){
                $prodPoIds = array_unique(array_keys($todayProdPo->toArray()));
            }
        }

        $prodPoQuery = DB::table('mr_purchase_order as a')
            ->select(
                'b.order_month as month',
                'b.order_year',
                'b.pcd as pcd_date',
                'b.order_code as order_no',
                'b.unit_id',
                'b.mr_buyer_b_id as b_id',
                'b.mr_style_stl_id as stl_id',
                'b.order_id',
                'b.order_delivery_date',
                'b.order_qty',
                'b.mr_season_se_id',
                'a.po_no',
                'a.po_id',
                'a.clr_id',
                'a.po_ex_fty',
                'a.po_qty',
                'dp.e_stl_no as stl_no',
                'a.wash_receive_qty as wash_in',
                'a.wash_delivery_qty as po_wash',
                DB::raw("'0' as stl_flag"),
                DB::raw("'regular' as category"),
                DB::raw("SUM(CASE WHEN dp.status = 'Out' AND dp.mr_operation_type_id = '1' THEN dp.prod_qty ELSE 0 END) as po_cutting"),
                DB::raw("SUM(CASE WHEN dp.status = 'In' AND dp.mr_operation_type_id = '2' THEN dp.prod_qty ELSE 0 END) as sewing_in"),
                DB::raw("SUM(CASE WHEN dp.status = 'Out' AND dp.mr_operation_type_id = '2' THEN dp.prod_qty ELSE 0 END) as po_sewing"),
                DB::raw("SUM(CASE WHEN dp.status = 'In' AND dp.mr_operation_type_id = '3' THEN dp.prod_qty ELSE 0 END) as finishing_in"),
                DB::raw("SUM(CASE WHEN dp.status = 'Out' AND dp.mr_operation_type_id = '3' THEN dp.prod_qty ELSE 0 END) as po_finishing"),
                // DB::raw("SUM(CASE WHEN dp.status = 'In' AND dp.mr_operation_type_id = '9' AND dp.wash_send_unit_id NOT IN ('17', '8') THEN (dp.prod_qty - dp.rewash_qty) ELSE 0 END) as wash_in"),
                // DB::raw("SUM(CASE WHEN dp.status = 'Out' AND dp.mr_operation_type_id = '9' AND dp.wash_send_unit_id NOT IN ('17', '8') THEN (dp.prod_qty - dp.rewash_qty) ELSE 0 END) as po_wash"),
                DB::raw("(SELECT SUM(packing_qty) FROM mbm_production.pr_po_packing WHERE po_id = a.po_id AND lock_status = '1') as po_packing"),
                DB::raw("(SELECT SUM(shift_qty) FROM mbm_production.pr_challan_child WHERE po_id = a.po_id) as po_ship_qty"),
                'a.po_delivery_country'
            )
            ->join('mr_order_entry as b', 'a.mr_order_entry_order_id', '=', 'b.order_id');
        if($shipFlag == 1 && isset($input['all_po_status']) && $input['all_po_status'] == true){
            $prodPoQuery->leftJoin('daily_productions as dp', 'a.po_id', '=', 'dp.po_id')
                // ->where('b.prod_unit', $input['unit_id'])
                ->where(function($query) use($input) {
                    $query->where('b.prod_unit', $input['unit_id'])
                        ->orWhere('dp.wash_send_unit_id', $input['unit_id']);
                });
        }else{
            $prodPoQuery->join('daily_productions as dp', 'a.po_id', '=', 'dp.po_id')
                // ->where('dp.prod_unit_id', $input['unit_id'])
                ->where(function($query) use($input) {
                    $query->where('dp.prod_unit_id', $input['unit_id'])
                        ->orWhere('dp.wash_send_unit_id', $input['unit_id']);
                });
        }

        $prodPoQuery->whereNotNull('a.po_no')
            ->whereNotNull('a.po_qty')
            ->when(isset($input['stl_id']), function ($q) use ($input) {
                $q->where('dp.stl_id', $input['stl_id']);
            })
            ->when(isset($input['buyer_id']), function ($q) use ($input) {
                $q->where('b.mr_buyer_b_id', $input['buyer_id']);
            })
            ->when(isset($input['order_id']) && $input['order_id'] != '', function ($q) use ($input) {
                $q->where('a.mr_order_entry_order_id', $input['order_id']);
            })
            ->when(isset($input['stl_no']) && !empty($input['stl_no']), function ($q) use ($input) {
                $q->where('dp.e_stl_no', 'like', '%'.$input['stl_no'].'%');
            })
            ->when(isset($input['po_no']) && $input['po_no'] != '', function ($q) use ($input) {
                $q->where('a.po_no', 'like', '%'.$input['po_no'].'%');
            });

        if($shipFlag == 1){
            if($fromToStatus == 0) {
                $prodPoQuery->where(function ($o) use ($from_date, $to_date) {
                    $o->whereBetween('a.po_ex_fty', [$from_date, $to_date]);
                });
            }
           
        }else{
            $prodPoQuery->where(function ($o) use ($from_date, $to_date, $prodPoIds) {
                // $o->whereDate('a.po_ex_fty', '>=', date('Y-m-d',strtotime($from_date. ' -7 days')));
                // $o->whereDate('a.po_ex_fty', '>=', date('Y-m-d',strtotime($from_date)));
                $o->whereBetween('a.po_ex_fty', [$from_date, $to_date]);
                // ->orWhereDate('dp.prod_date', date('Y-m-d',strtotime($from_date)));
                if(count($prodPoIds) > 0){
                    $o->orWhereIn('a.po_id', $prodPoIds);
                }
            });
        }

        $prodPo = $prodPoQuery->groupBy('a.po_id')->get();

        // gsl production
        $gslProdPoQuery = DB::table('mr_purchase_order as a')
            ->select(
                'b.order_month as month',
                'b.order_year',
                'b.pcd as pcd_date',
                'b.order_code as order_no',
                'b.unit_id',
                'b.mr_buyer_b_id as b_id',
                'b.mr_style_stl_id as stl_id',
                'b.order_id',
                'b.order_delivery_date',
                'b.order_qty',
                'b.mr_season_se_id',
                'a.po_no',
                'a.po_id',
                'a.clr_id',
                'a.po_ex_fty',
                'a.po_qty',
                's.stl_no',
                DB::raw("'gsl' as category"),
                DB::raw("'0' as stl_flag"),
                DB::raw("SUM(cutting_qty) as po_cutting"),
                DB::raw("SUM(wash_send) as wash_in"),
                DB::raw("SUM(wash_qty) as po_wash"),
                DB::raw("'0' as sewing_in"),
                DB::raw("SUM(sewing_qty) as po_sewing"),
                DB::raw("'0' as finishing_in"),
                DB::raw("SUM(finish_qty) as po_finishing"),
                DB::raw("SUM(packing_qty) as po_packing"),
                DB::raw("SUM(ship_qty) as po_ship_qty"),
                'a.po_delivery_country'
            )
            ->join('mr_order_entry as b', 'a.mr_order_entry_order_id', '=', 'b.order_id')
            ->join('mr_style as s', 'b.mr_style_stl_id', '=', 's.stl_id');
        $gslProdPoQuery->join('mbm_os.os_daily_productions as dp', 'a.po_id', '=', 'dp.po_id');

        $gslProdPoQuery->whereNotNull('a.po_no')
            ->whereNotNull('a.po_qty')
            ->when(isset($input['stl_id']), function ($q) use ($input) {
                $q->where('s.stl_id', $input['stl_id']);
            })
            ->when(isset($input['buyer_id']), function ($q) use ($input) {
                $q->where('b.mr_buyer_b_id', $input['buyer_id']);
            })
            ->when(isset($input['order_id']) && $input['order_id'] != '', function ($q) use ($input) {
                $q->where('a.mr_order_entry_order_id', $input['order_id']);
            })
            ->when(isset($input['os_order_id']) && $input['os_order_id'] != '', function ($q) use ($input) {
                $q->where('dp.os_order_id', $input['os_order_id']);
            })
            ->when(isset($input['stl_no']) && !empty($input['stl_no']), function ($q) use ($input) {
                $q->where('s.stl_no', 'like', '%'.$input['stl_no'].'%');
            })
            ->when(isset($input['po_no']) && $input['po_no'] != '', function ($q) use ($input) {
                $q->where('a.po_no', 'like', '%'.$input['po_no'].'%');
            });

        if($shipFlag == 1){
            if($fromToStatus == 0) {
                $gslProdPoQuery->where(function ($o) use ($from_date, $to_date) {
                    $o->whereBetween('a.po_ex_fty', [$from_date, $to_date]);
                });
            }
           
        }else{
            $gslProdPoQuery->where(function ($o) use ($from_date, $to_date, $prodPoIds) {
                $o->whereBetween('a.po_ex_fty', [$from_date, $to_date]);
                if(count($prodPoIds) > 0){
                    $o->orWhereIn('a.po_id', $prodPoIds);
                }
            });
        }

        $gslProdPo = $gslProdPoQuery->groupBy('a.po_id')->get();
        // dd($gslProdPo);
        $getStlIds = collect($prodPo)->pluck('stl_id')->unique()->values();
        if(count($getStlIds) > 0){
            $getStlProd = DB::table('mr_style')
                ->select('stl_id', 'prd_type_id')
                ->whereIn('stl_id', $getStlIds)
                ->pluck('prd_type_id', 'stl_id');
        }else{
            $getStlProd = [];
        }


        if(count($nonProdPO) > 0 && count($prodPo) > 0) {
            $prodPo = array_merge($nonProdPO->toArray(), $prodPo->toArray());
        }elseif(count($nonProdPO) > 0){
            $prodPo = $nonProdPO;
        }

        // get and stuffing ref po
        $poIds = collect($prodPo)->pluck('po_id')->unique()->toArray();

        $tree = [];
        if (count($poIds) > 0) {
            $refPos = DB::table('mr_purchase_order as po')->select('po.po_id', 'po.po_no', 'po.ref_po_id', 'po.ref_po_no')->whereIn('po.ref_po_id', $poIds)->get()->groupBy('ref_po_id')->map(function ($v, $k) use (&$tree) {
                $tree[$k] = implode(', ', $v->pluck('po_no')->unique()->toArray());
            });
        }

        $prodPo = collect($prodPo)->map(function ($row) use ($tree) {
            $row->ref_pos = isset($row->po_id) && isset($tree[$row->po_id]) ? $tree[$row->po_id] : null;

            return $row;
        })->toArray();
        // end of get and stuffing ref po

        // $prodPo = collect($prodPo)->sortBy('po_ex_fty');
        $ordIds = collect($prodPo)->pluck('order_id')->unique()->values();
        // dd($ordIds);
        $pi_data = [];
        $st_issue = [];
        if(count($ordIds) > 0){
            $pi_data = DB::table('cm_pi_details as cd')
                ->select('cd.order_id','cd.consumption as pi_consumption', DB::raw('SUM(pi_qty) as pi_qty'), DB::raw("CONCAT_WS('-', order_id, mr_cat_item_id) as order_item"))
                ->whereIn('cd.order_id', $ordIds)
                ->where('cd.mr_cat_item_mcat_id', 1)
                ->groupBy('order_id', 'mr_cat_item_id')
                ->get();
            $pi_data = collect($pi_data)->groupBy('order_id', true);
            $st_issue = DB::table('mbm_store_inventory.st_stocks')
            ->select('order_id', 'item_id', DB::raw("CONCAT_WS('-', order_id, item_id) as order_item"), DB::raw('SUM(receive_qty) as receive_qty'), DB::raw('SUM(issued_qty) as issue_qty'), 'approved_consumption as issue_consumption')
            ->whereIn('order_id', $ordIds)
            ->where('item_type', 1)
            ->groupBy('order_id', 'item_id')
            ->get();
            $st_issue = collect($st_issue)->groupBy('order_id', true);
        }

        $units = unit_by_id();
        $buyers = buyer_by_id();
        $colors = material_color_by_id();
        $getSeason = season_by_id();
        $getProductType = product_type_by_id();
        $sevenDayBefore = date('Y-m-d',strtotime($from_date. ' -7 days'));
        $orderIds = collect($prodPo)->pluck('order_id')->unique()->all();

        $prodPo = collect($prodPo)->merge($gslProdPo)->sortBy('po_ex_fty')->groupBy('order_id')->map(function($q)use($units, $buyers, $colors, $st_issue, $pi_data, $sevenDayBefore, $todayProdPo,
         $countries,$getSeason, $getProductType, $getStlProd){
            $order_data = collect($q)->first();
            $order = (object)[];
            $order->stl_flag = $order_data->stl_flag;
            $order->gender = $order_data->stl_flag == 1?$order_data->gender:'';
            if($order_data->stl_flag == 1 && file_exists( public_path().$order_data->stl_img_link)){
                $order->stl_img_link = $order_data->stl_img_link;
                $order->product_type =  $getProductType[$order_data->prd_type_id]->prd_type_name??null;
            } else{
                $order->stl_img_link = '/assets/files/style/placeholder.png';
                $prodId = $getStlProd[$order_data->stl_id]??null;
                $order->product_type = null;
                if($prodId > 0){
                    $order->product_type = $getProductType[$prodId]->prd_type_name??null;
                }
            }
            $order->month = $order_data->month;

            $order->season_name =  $getSeason[$order_data->mr_season_se_id]->se_name??null;
            $order->order_year = $order_data->order_year;
            $order->pcd_date = $order_data->pcd_date;
            $order->unit = $units[$order_data->unit_id]['hr_unit_short_name']??'';
            $order->buyer = $buyers[$order_data->b_id]->b_shortname??'';
            $order->stl_id = $order_data->stl_id;
            $order->style = $order_data->stl_no;
            $order->stl_no = Str::limit($order_data->stl_no, 11);
            $order->order_id = $order_data->order_id;
            $order->order_no = $order_data->order_no;
            $order->order_delivery_date = $order_data->order_delivery_date;
            $order->order_qty =  $order_data->order_qty;
            // fabric pi, consumption, receive, issue qty, issue consumption
            $piInfo = $pi_data[$order_data->order_id]??'';
            $issueInfo = $st_issue[$order_data->order_id]??'';
            $order->pi_consumption = 0;
            $order->pi_qty = 0;
            $order->receive_qty = 0;
            $order->issue_qty = 0;
            $order->issue_consumption = 0;
            if($piInfo != ''){
                if(count($piInfo) > 1){
                    $order->pi_consumption = collect($piInfo)->max('pi_consumption')??0;
                    $order->pi_qty = collect($piInfo)->max('pi_qty')??0;
                }else{
                    $order->pi_consumption = array_values($piInfo->toArray())[0]->pi_consumption??0;
                    $order->pi_qty = array_values($piInfo->toArray())[0]->pi_qty??0;
                }
            }
            if($issueInfo != ''){
                $order->receive_qty = round(collect($issueInfo)->sum('receive_qty'))??0;
                $order->issue_qty = collect($issueInfo)->sum('issue_qty')??0;
                $order->issue_consumption = collect($issueInfo)->max('issue_consumption')??0;
            }
            $order->po_list =  collect($q)->map(function($p)use($colors, $sevenDayBefore, $todayProdPo, $countries){
                $p->before_one_day = date('Y-m-d',strtotime($p->po_ex_fty.' -1 day'));
                // $p->before_three_day = date('Y-m-d',strtotime($p->po_ex_fty.' -3 day'));
                $p->bg_color = '';
                $p->po_opr_color = null;
                if($sevenDayBefore > $p->po_ex_fty){
                    $p->po_opr_color = $todayProdPo[$p->po_id]??null;
                }
                $p->clr_name = Str::limit($colors[$p->clr_id]->clr_name, 10)??'';
                $p->full_clr_name = $colors[$p->clr_id]->clr_name??'';
                if($p->category == 'gsl') {
                    $p->cutting_wip = $p->po_cutting - $p->po_sewing;
                    $p->sewing_wip = $p->po_cutting > 0?($p->po_cutting - $p->po_sewing):0;
                    $p->wash_wip = $p->wash_in - $p->po_wash;
                    $p->finishing_wip = $p->po_wash > 0?($p->po_wash - $p->po_finishing) : 0;
                }else{
                    $p->cutting_wip = $p->po_cutting - $p->sewing_in;
                    $p->sewing_wip = $p->sewing_in - $p->po_sewing;
                    $p->wash_wip = $p->wash_in - $p->po_wash;
                    $p->finishing_wip = $p->finishing_in > 0 && $p->po_finishing > 0 ?  $p->finishing_in - $p->po_finishing : 0;
                }
                
                $p->country = $countries[$p->po_delivery_country]->cnt_name;
                $fg_stock = abs($p->finishing_wip) - $p->po_ship_qty;
                $p->fg_stock = $fg_stock > 0 ? $fg_stock : 0;
                $p->packing_wip = $p->po_packing - $p->po_ship_qty;
                return $p;
            })->values();

            $order->summary_flag = false;
            $order->rows = collect($q)->count();
            if(count($order->po_list) > 1) {
                $order->rows += 1;
                $order->summary_flag = true;
            }

            $order->po_qty =  collect($q)->sum('po_qty');
            $order->order_cutting =  collect($q)->sum('po_cutting');
            $order->sewing_in =  collect($q)->sum('sewing_in');
            $order->cutting_wip = $order->order_cutting - $order->sewing_in;
            $order->order_sewing =  collect($q)->sum('po_sewing');
            // $order->opr_cost = number_format($order->order_sewing * ($orderOperationCost[$order->order_id] ?? 0),2,'.','');
            $order->sewing_wip = $order->sewing_in - $order->order_sewing;
            $order->wash_in =  collect($q)->sum('wash_in');
            $order->order_wash =  collect($q)->sum('po_wash');
            $order->wash_wip = $order->wash_in - $order->order_wash;
            $order->finishing_in =  collect($q)->sum('finishing_in');
            $order->order_finishing =  collect($q)->sum('po_finishing');
            $order->finishing_wip = $order->finishing_in > 0 && $order->order_finishing > 0 ? $order->finishing_in - $order->order_finishing : 0;
            $order->order_packing =  collect($q)->sum('po_packing');
            $order->order_ship_qty =  collect($q)->sum('po_ship_qty');
            $fg_stock = abs($order->finishing_wip) - $order->order_ship_qty;
            $order->fg_stock =  $fg_stock > 0 ? $fg_stock : 0;
            $order->packing_wip = $order->order_packing - $order->order_ship_qty;
            
            $order->bg_color = $order->order_ship_qty < collect($q)->sum('po_qty')  ? 'background:#d9f1f7;' : '';
            // $cnts = array_unique($q->pluck('po_delivery_country')->map(function ($cntId) use ($countries) {
            //     return $countries[$cntId]->cnt_name;
            // })->toArray());
            // $order->countries = implode(', ', $cnts);

            return $order;
        })->values();
        // dd($prodPo);
        $data['master_data'] = $prodPo; // $prodPo->chunk(100);
        $data['category'] = 2;
        $data['from_date'] = $from_date;
        $data['to_date'] = $to_date;
        return $data;
    }

    public function cuttingToShipTrackingReport($input)
    {
        // dd(!empty($input['stl_no']),$input);
        $from_date = '';
        $to_date = '';
        if(isset($input['shipment_flag']) && $input['shipment_flag'] == 'true'){
            $shipFlag = 1;
        }else{
            $shipFlag = 0;
        }
        $fromToStatus = 0;
        if($shipFlag == 1){
            if(empty($input['from_delivery_date']) && empty($input['to_delivery_date'])) {
                $fromToStatus = 1;
            }
            if($input['from_delivery_date'] == ''){
                $input['from_delivery_date'] = date('Y-m-d');
            }
            if($input['to_delivery_date'] == ''){
                $input['to_delivery_date'] = $input['from_delivery_date'];
            }
            $from_date = date('Y-m-d', strtotime($input['from_delivery_date']));
            $to_date = date('Y-m-d', strtotime($input['to_delivery_date']));
        }else if (isset($input['production_date']) && $input['production_date'] != '') {
            $from_date = date('Y-m-d', strtotime($input['production_date']));
            $to_date = date('Y-m-d', strtotime('+30 days', strtotime($input['production_date'])));
        }else{
            if($from_date == ''){
                $from_date = date('Y-m-d');
            }
            if($to_date == ''){
                $to_date = $from_date;
            }
        }

        $nonProdPO = DB::table('mr_purchase_order as a')
            ->select(
                'c.stl_no',
                'c.stl_img_link',
                'c.gender',
                'c.prd_type_id',
                'b.order_month as month',
                'b.order_year',
                'b.pcd as pcd_date',
                'b.order_id',
                'b.order_code as order_no',
                'b.unit_id',
                'b.mr_buyer_b_id as b_id',
                'b.mr_style_stl_id as stl_id',
                'b.order_delivery_date',
                'b.order_qty',
                'b.mr_season_se_id',
                'a.po_no',
                'a.po_id',
                'a.clr_id',
                'a.po_ex_fty',
                'a.po_qty',
                'a.wash_receive_qty',
                'a.wash_delivery_qty',
                DB::raw("'0' as stl_flag"),
                // DB::raw("'1' as ord_flag"),
                DB::raw("'0' as po_cutting"),
                DB::raw("'0' as sewing_in"),
                DB::raw("'0' as po_sewing"),
                DB::raw("'0' as finishing_in"),
                DB::raw("'0' as po_finishing"),
                DB::raw("'0' as wash_in"),
                DB::raw("'0' as po_wash"),
                DB::raw("(SELECT SUM(dp.packing_qty) FROM mbm_production.pr_po_packing as dp WHERE dp.po_id = a.po_id AND dp.lock_status = '1') as po_packing"),
                DB::raw("(SELECT SUM(dp.shift_qty) FROM mbm_production.pr_challan_child as dp WHERE dp.po_id = a.po_id) as po_ship_qty"),
                'a.po_delivery_country'
            )
            ->join('mr_order_entry as b', 'a.mr_order_entry_order_id', 'b.order_id')
            ->join('mr_style as c', 'b.mr_style_stl_id', '=', 'c.stl_id')
            ->leftJoin('daily_productions as dp', 'a.po_id', 'dp.po_id')
            ->whereNotNull('a.po_no')
            ->whereNotNull('a.po_qty')
            ->where('b.prod_unit', $input['unit_id'])
            ->whereBetween('a.po_ex_fty', [$from_date, $to_date])
            ->whereNull('dp.po_id')
            ->when(isset($input['stl_id']), function ($q) use ($input) {
                $q->where('b.mr_style_stl_id', $input['stl_id']);
            })
            ->when(isset($input['buyer_id']), function ($q) use ($input) {
                $q->where('b.mr_buyer_b_id', $input['buyer_id']);
            })
            ->when(isset($input['order_id']) && $input['order_id'] != '', function ($q) use ($input) {
                $q->where('a.mr_order_entry_order_id', $input['order_id']);
            })
            ->when(isset($input['stl_no']) && !empty($input['stl_no']), function ($q) use ($input) {
                $q->where('c.stl_no', 'like', '%'.$input['stl_no'].'%');
            })
            ->when(isset($input['po_no']) && $input['po_no'] != '', function ($q) use ($input) {
                $q->where('a.po_no', 'like', '%'.$input['po_no'].'%');
            })
            ->get();

        $countries = country_by_id();

        $todayProdPo = [];
        $prodPoIds = [];
        if($shipFlag == 0){
            $todayProdPo = DB::table('daily_productions')
                ->select('po_id', 'mr_operation_type_id')
                ->where('prod_date', date('Y-m-d',strtotime($from_date)))
                ->where('prod_unit_id', $input['unit_id'])
                ->where('prod_qty', '>', 0)
                // ->distinct()
                ->groupBy('po_id')
                ->pluck('mr_operation_type_id', 'po_id');
            if(count($todayProdPo) > 0){
                $prodPoIds = array_unique(array_keys($todayProdPo->toArray()));
            }
        }

        $prodPoQuery = DB::table('mr_purchase_order as a')
            ->leftJoin(
                'mbm_production.pr_challan_child as pcc',
                'pcc.po_id',
                '=',
                'a.po_id'
            )
            ->leftJoin(
                'mbm_production.pr_challan_master as pc',
                'pc.id',
                '=',
                'pcc.pr_challan_master_id'
            )
            ->select(
                'b.order_month as month',
                'b.order_year',
                'b.pcd as pcd_date',
                'b.order_code as order_no',
                'b.unit_id',
                'b.mr_buyer_b_id as b_id',
                'b.mr_style_stl_id as stl_id',
                'b.order_id',
                'b.order_delivery_date',
                'b.order_qty',
                'b.mr_season_se_id',
                'a.po_no',
                'a.po_id',
                'a.clr_id',
                'a.po_ex_fty',
                'a.po_qty',
                'dp.e_stl_no as stl_no',
                'a.wash_receive_qty as wash_in',
                'a.wash_delivery_qty as po_wash',
                DB::raw("'0' as stl_flag"),
                DB::raw("SUM(CASE WHEN dp.status = 'Out' AND dp.mr_operation_type_id = '1' THEN dp.prod_qty ELSE 0 END) as po_cutting"),
                DB::raw("SUM(CASE WHEN dp.status = 'In' AND dp.mr_operation_type_id = '2' THEN dp.prod_qty ELSE 0 END) as sewing_in"),
                DB::raw("SUM(CASE WHEN dp.status = 'Out' AND dp.mr_operation_type_id = '2' THEN dp.prod_qty ELSE 0 END) as po_sewing"),
                DB::raw("SUM(CASE WHEN dp.status = 'In' AND dp.mr_operation_type_id = '3' THEN dp.prod_qty ELSE 0 END) as finishing_in"),
                DB::raw("SUM(CASE WHEN dp.status = 'Out' AND dp.mr_operation_type_id = '3' THEN dp.prod_qty ELSE 0 END) as po_finishing"),

                /* ===== DAILY PRODUCTION ===== */
                DB::raw("SUM(CASE 
                    WHEN dp.prod_date='{$from_date}' 
                    AND dp.mr_operation_type_id=1 
                    AND dp.status='Out' 
                    THEN dp.prod_qty ELSE 0 END) as daily_cutting"),

                DB::raw("SUM(CASE 
                    WHEN dp.prod_date='{$from_date}' 
                    AND dp.mr_operation_type_id=2 
                    AND dp.status='Out' 
                    THEN dp.prod_qty ELSE 0 END) as daily_sewing"),

                DB::raw("SUM(CASE 
                    WHEN dp.prod_date='{$from_date}' 
                    AND dp.mr_operation_type_id=9 
                    AND dp.status='Out' 
                    THEN dp.prod_qty ELSE 0 END) as daily_wash"),

                DB::raw("SUM(CASE 
                    WHEN dp.prod_date='{$from_date}' 
                    AND dp.mr_operation_type_id=3 
                    AND dp.status='Out' 
                    THEN dp.prod_qty ELSE 0 END) as daily_finishing"),

                DB::raw("
                    (
                        SELECT SUM(pcc.shift_qty)
                        FROM mbm_production.pr_challan_child pcc
                        JOIN mbm_production.pr_challan_master pc ON pc.id = pcc.pr_challan_master_id
                        WHERE pcc.po_id = a.po_id
                        AND pc.challan_date = '{$from_date}'
                    ) AS daily_ship_qty
                "),


                // DB::raw("SUM(CASE WHEN dp.status = 'In' AND dp.mr_operation_type_id = '9' AND dp.wash_send_unit_id NOT IN ('17', '8') THEN (dp.prod_qty - dp.rewash_qty) ELSE 0 END) as wash_in"),
                // DB::raw("SUM(CASE WHEN dp.status = 'Out' AND dp.mr_operation_type_id = '9' AND dp.wash_send_unit_id NOT IN ('17', '8') THEN (dp.prod_qty - dp.rewash_qty) ELSE 0 END) as po_wash"),
                DB::raw("(SELECT SUM(packing_qty) FROM mbm_production.pr_po_packing WHERE po_id = a.po_id AND lock_status = '1') as po_packing"),
                DB::raw("(SELECT SUM(shift_qty) FROM mbm_production.pr_challan_child WHERE po_id = a.po_id) as po_ship_qty"),
                'a.po_delivery_country'
            )
            ->join('mr_order_entry as b', 'a.mr_order_entry_order_id', '=', 'b.order_id');
        if($shipFlag == 1 && isset($input['all_po_status']) && $input['all_po_status'] == true){
            $prodPoQuery->leftJoin('daily_productions as dp', 'a.po_id', '=', 'dp.po_id')
                // ->where('b.prod_unit', $input['unit_id'])
                ->where(function($query) use($input) {
                    $query->where('b.prod_unit', $input['unit_id'])
                        ->orWhere('dp.wash_send_unit_id', $input['unit_id']);
                });
        }else{
            $prodPoQuery->join('daily_productions as dp', 'a.po_id', '=', 'dp.po_id')
                // ->where('dp.prod_unit_id', $input['unit_id'])
                ->where(function($query) use($input) {
                    $query->where('dp.prod_unit_id', $input['unit_id'])
                        ->orWhere('dp.wash_send_unit_id', $input['unit_id']);
                });
        }

        $prodPoQuery->whereNotNull('a.po_no')
            ->whereNotNull('a.po_qty')
            ->when(isset($input['stl_id']), function ($q) use ($input) {
                $q->where('dp.stl_id', $input['stl_id']);
            })
            ->when(isset($input['buyer_id']), function ($q) use ($input) {
                $q->where('b.mr_buyer_b_id', $input['buyer_id']);
            })
            ->when(isset($input['order_id']) && $input['order_id'] != '', function ($q) use ($input) {
                $q->where('a.mr_order_entry_order_id', $input['order_id']);
            })
            ->when(isset($input['stl_no']) && !empty($input['stl_no']), function ($q) use ($input) {
                $q->where('dp.e_stl_no', 'like', '%'.$input['stl_no'].'%');
            })
            ->when(isset($input['po_no']) && $input['po_no'] != '', function ($q) use ($input) {
                $q->where('a.po_no', 'like', '%'.$input['po_no'].'%');
            });

        if($shipFlag == 1){
            if($fromToStatus == 0) {
                $prodPoQuery->where(function ($o) use ($from_date, $to_date) {
                    $o->whereBetween('a.po_ex_fty', [$from_date, $to_date]);
                });
            }
           
        }else{
            $prodPoQuery->where(function ($o) use ($from_date, $prodPoIds) {
                $o->whereDate('a.po_ex_fty', '>=', date('Y-m-d',strtotime($from_date. ' -7 days')));
                // ->orWhereDate('dp.prod_date', date('Y-m-d',strtotime($from_date)));
                if(count($prodPoIds) > 0){
                    $o->orWhereIn('a.po_id', $prodPoIds);
                }
            });
        }

        $prodPo = $prodPoQuery->groupBy('a.po_id')->get();

        $getStlIds = collect($prodPo)->pluck('stl_id')->unique()->values();
        if(count($getStlIds) > 0){
            $getStlProd = DB::table('mr_style')
                ->select('stl_id', 'prd_type_id')
                ->whereIn('stl_id', $getStlIds)
                ->pluck('prd_type_id', 'stl_id');
        }else{
            $getStlProd = [];
        }


        if(count($nonProdPO) > 0 && count($prodPo) > 0) {
            $prodPo = array_merge($nonProdPO->toArray(), $prodPo->toArray());
        }elseif(count($nonProdPO) > 0){
            $prodPo = $nonProdPO;
        }

        // get and stuffing ref po
        $poIds = collect($prodPo)->pluck('po_id')->unique()->toArray();

        $tree = [];
        if (count($poIds) > 0) {
            $refPos = DB::table('mr_purchase_order as po')->select('po.po_id', 'po.po_no', 'po.ref_po_id', 'po.ref_po_no')->whereIn('po.ref_po_id', $poIds)->get()->groupBy('ref_po_id')->map(function ($v, $k) use (&$tree) {
                $tree[$k] = implode(', ', $v->pluck('po_no')->unique()->toArray());
            });
        }

        $prodPo = collect($prodPo)->map(function ($row) use ($tree) {
            $row->ref_pos = isset($row->po_id) && isset($tree[$row->po_id]) ? $tree[$row->po_id] : null;

            return $row;
        })->toArray();
        // end of get and stuffing ref po

        // $prodPo = collect($prodPo)->sortBy('po_ex_fty');
        $ordIds = collect($prodPo)->pluck('order_id')->unique()->values();
        // dd($ordIds);
        $pi_data = [];
        $st_issue = [];
        if(count($ordIds) > 0){
            $pi_data = DB::table('cm_pi_details as cd')
                ->select('cd.order_id','cd.consumption as pi_consumption', DB::raw('SUM(pi_qty) as pi_qty'), DB::raw("CONCAT_WS('-', order_id, mr_cat_item_id) as order_item"))
                ->whereIn('cd.order_id', $ordIds)
                ->where('cd.mr_cat_item_mcat_id', 1)
                ->groupBy('order_id', 'mr_cat_item_id')
                ->get();
            $pi_data = collect($pi_data)->groupBy('order_id', true);
            $st_issue = DB::table('mbm_store_inventory.st_stocks')
            ->select('order_id', 'item_id', DB::raw("CONCAT_WS('-', order_id, item_id) as order_item"), DB::raw('SUM(receive_qty) as receive_qty'), DB::raw('SUM(issued_qty) as issue_qty'), 'approved_consumption as issue_consumption')
            ->whereIn('order_id', $ordIds)
            ->where('item_type', 1)
            ->groupBy('order_id', 'item_id')
            ->get();
            $st_issue = collect($st_issue)->groupBy('order_id', true);
        }

        $units = unit_by_id();
        $buyers = buyer_by_id();
        $colors = material_color_by_id();
        $getSeason = season_by_id();
        $getProductType = product_type_by_id();
        $sevenDayBefore = date('Y-m-d',strtotime($from_date. ' -7 days'));
        $orderIds = collect($prodPo)->pluck('order_id')->unique()->all();

        $prodPo = collect($prodPo)->sortBy('po_ex_fty')->groupBy('order_id')->map(function($q)use($units, $buyers, $colors, $st_issue, $pi_data, $sevenDayBefore, $todayProdPo,
         $countries,$getSeason, $getProductType, $getStlProd){
            $order_data = collect($q)->first();
            $order = (object)[];
            $order->stl_flag = $order_data->stl_flag;
            $order->gender = $order_data->stl_flag == 1?$order_data->gender:'';
            if($order_data->stl_flag == 1 && file_exists( public_path().$order_data->stl_img_link)){
                $order->stl_img_link = $order_data->stl_img_link;
                $order->product_type =  $getProductType[$order_data->prd_type_id]->prd_type_name??null;
            } else{
                $order->stl_img_link = '/assets/files/style/placeholder.png';
                $prodId = $getStlProd[$order_data->stl_id]??null;
                $order->product_type = null;
                if($prodId > 0){
                    $order->product_type = $getProductType[$prodId]->prd_type_name??null;
                }
            }
            $order->month = $order_data->month;

            $order->season_name =  $getSeason[$order_data->mr_season_se_id]->se_name??null;
            $order->order_year = $order_data->order_year;
            $order->pcd_date = $order_data->pcd_date;
            $order->unit = $units[$order_data->unit_id]['hr_unit_short_name']??'';
            $order->buyer = $buyers[$order_data->b_id]->b_shortname??'';
            $order->stl_id = $order_data->stl_id;
            $order->style = $order_data->stl_no;
            $order->stl_no = Str::limit($order_data->stl_no, 11);
            $order->order_id = $order_data->order_id;
            $order->order_no = $order_data->order_no;
            $order->order_delivery_date = $order_data->order_delivery_date;
            $order->order_qty =  $order_data->order_qty;
            // fabric pi, consumption, receive, issue qty, issue consumption
            $piInfo = $pi_data[$order_data->order_id]??'';
            $issueInfo = $st_issue[$order_data->order_id]??'';
            $order->pi_consumption = 0;
            $order->pi_qty = 0;
            $order->receive_qty = 0;
            $order->issue_qty = 0;
            $order->issue_consumption = 0;
            if($piInfo != ''){
                if(count($piInfo) > 1){
                    $order->pi_consumption = collect($piInfo)->max('pi_consumption')??0;
                    $order->pi_qty = collect($piInfo)->max('pi_qty')??0;
                }else{
                    $order->pi_consumption = array_values($piInfo->toArray())[0]->pi_consumption??0;
                    $order->pi_qty = array_values($piInfo->toArray())[0]->pi_qty??0;
                }
            }
            if($issueInfo != ''){
                $order->receive_qty = round(collect($issueInfo)->sum('receive_qty'))??0;
                $order->issue_qty = collect($issueInfo)->sum('issue_qty')??0;
                $order->issue_consumption = collect($issueInfo)->max('issue_consumption')??0;
            }
            $order->po_list =  collect($q)->map(function($p)use($colors, $sevenDayBefore, $todayProdPo, $countries){
                $p->before_one_day = date('Y-m-d',strtotime($p->po_ex_fty.' -1 day'));
                // $p->before_three_day = date('Y-m-d',strtotime($p->po_ex_fty.' -3 day'));
                $p->bg_color = '';
                $p->po_opr_color = null;
                if($sevenDayBefore > $p->po_ex_fty){
                    $p->po_opr_color = $todayProdPo[$p->po_id]??null;
                }
                $p->clr_name = Str::limit($colors[$p->clr_id]->clr_name, 10)??'';
                $p->full_clr_name = $colors[$p->clr_id]->clr_name??'';
                $p->cutting_wip = $p->po_cutting - $p->sewing_in;
                $p->sewing_wip = $p->sewing_in - $p->po_sewing;
                $p->wash_wip = $p->wash_in - $p->po_wash;
                $p->finishing_wip = $p->finishing_in > 0 && $p->po_finishing > 0 ?  $p->finishing_in - $p->po_finishing : 0;
                $p->country = $countries[$p->po_delivery_country]->cnt_name;
                $fg_stock = abs($p->finishing_wip) - $p->po_ship_qty;
                $p->fg_stock = $fg_stock > 0 ? $fg_stock : 0;
                return $p;
            })->values();

            $order->summary_flag = false;
            $order->rows = collect($q)->count();
            if(count($order->po_list) > 1) {
                $order->rows += 1;
                $order->summary_flag = true;
            }

            $order->po_qty =  collect($q)->sum('po_qty');
            $order->order_cutting =  collect($q)->sum('po_cutting');
            $order->sewing_in =  collect($q)->sum('sewing_in');
            $order->cutting_wip = $order->order_cutting - $order->sewing_in;
            $order->order_sewing =  collect($q)->sum('po_sewing');
            // $order->opr_cost = number_format($order->order_sewing * ($orderOperationCost[$order->order_id] ?? 0),2,'.','');
            $order->sewing_wip = $order->sewing_in - $order->order_sewing;
            $order->wash_in =  collect($q)->sum('wash_in');
            $order->order_wash =  collect($q)->sum('po_wash');
            $order->wash_wip = $order->wash_in - $order->order_wash;
            $order->finishing_in =  collect($q)->sum('finishing_in');
            $order->order_finishing =  collect($q)->sum('po_finishing');
            $order->finishing_wip = $order->finishing_in > 0 && $order->order_finishing > 0 ? $order->finishing_in - $order->order_finishing : 0;
            $order->order_packing =  collect($q)->sum('po_packing');
            $order->order_ship_qty =  collect($q)->sum('po_ship_qty');
            $fg_stock = abs($order->finishing_wip) - $order->order_ship_qty;
            $order->fg_stock =  $fg_stock > 0 ? $fg_stock : 0;
            
            $order->bg_color = $order->order_ship_qty < collect($q)->sum('po_qty')  ? 'background:#d9f1f7;' : '';
            // $cnts = array_unique($q->pluck('po_delivery_country')->map(function ($cntId) use ($countries) {
            //     return $countries[$cntId]->cnt_name;
            // })->toArray());
            // $order->countries = implode(', ', $cnts);

            /* ===== ORDER TODAY SUMMARY ===== */
            $order->daily_cutting   = collect($q)->sum('daily_cutting');
            $order->daily_sewing    = collect($q)->sum('daily_sewing');
            $order->daily_wash      = collect($q)->sum('daily_wash');
            $order->daily_finishing = collect($q)->sum('daily_finishing');
            $order->daily_shipping   = collect($q)->sum('daily_ship_qty');

            return $order;
        })->values();
        // dd($prodPo);
        $data['master_data'] = $prodPo; // $prodPo->chunk(100);
        $data['category'] = 2;
        $data['from_date'] = $from_date;
        $data['to_date'] = $to_date;
        return $data;
    }

    public function colorWiseReport($input)
    {
        $unit_id = $input['unit_id'];
        $date = $input['production_date'];
        $stl_id = isset($input['stl_id']) ? $input['stl_id']  : null;
        $order_id = isset($input['order_id']) ? $input['order_id'] : null;
        $po_no = isset($input['po_no']) ? $input['po_no'] : null;
        $buyer_id = isset($input['buyer_id']) ? $input['buyer_id'] : null;
        $from_date = isset($input['from_delivery_date']) ? $input['from_delivery_date'] : null;
        $to_date = isset($input['to_delivery_date']) ? $input['to_delivery_date'] : null;
        $buyers = DB::table('mr_buyer')->select('b_shortname','b_id')->orderBy('b_id','asc')->get();
        $purchaseOrders = DB::table('mr_purchase_order as po')
        ->leftJoin('po_operation_closes as sc', 'po.po_id', 'sc.po_id')
        ->leftJoin('mr_order_entry as o', 'o.order_id', 'po.mr_order_entry_order_id')
        ->leftJoin('mr_style as s', 'o.mr_style_stl_id', 's.stl_id')
        ->leftJoin('mr_material_color as c', 'po.clr_id', 'c.clr_id')
        // ->where('po.po_ex_fty','>=',date('Y-m-d',strtotime($date.' -7 days')))
        ->where(function ($query) {
            $query->whereNull('sc.is_sewing_close') // include rows where no close info
            ->orWhere('sc.is_sewing_close', '<>', 1)
            ->orWhere(function ($q) {
                $q->where('sc.is_sewing_close', '=', 1)
                    ->whereDate('sc.is_sewing_close', '>=', Carbon::now());
            });
        })
        ->when($stl_id,function($q) use ($stl_id){
            $q->where('s.stl_id',$stl_id);
        })
        ->when($order_id,function($q) use ($order_id){
            $q->where('o.order_id',$order_id);
        })
        ->when($buyer_id,function($q) use ($buyer_id){
            $q->where('o.mr_buyer_b_id',$buyer_id);
        })
        ->when($from_date && $to_date, function($q) use ($from_date,$to_date){
            $q->where('po.po_ex_fty',[$from_date,$to_date]);
        })
        ->when($unit_id,function($q) use ($unit_id){
            $q->where('o.unit_id',$unit_id);
        })
        ->when($po_no,function($q) use ($po_no){
            $q->where('po.po_no','LIKE',"%{$po_no}%");
        })
        ->selectRaw("po.po_id,po.po_no,po.po_qty,po.po_ex_fty,o.order_id,o.order_code,s.stl_id,s.stl_no,
        c.clr_id,c.clr_name,c.clr_code,c.clr_addt_name,o.mr_buyer_b_id as b_id")
        ->get();

        $productions =  DB::table('daily_productions as dp')
        ->selectRaw("po_id,status,prod_qty,prod_date,mr_operation_type_id,CONCAT_WS('_',po_id,mr_operation_type_id,status) as gkey")
        ->whereIn('po_id',collect($purchaseOrders)->pluck('po_id')->all())
        ->when($unit_id,function($q) use ($unit_id){
            $q->where('dp.prod_unit_id',$unit_id);
        })
        ->orderByDesc('prod_date')
        ->get()->groupBy('gkey');

        $getPacking = DB::table('mbm_production.pr_challan_child as pc')
        ->join('mbm_production.pr_challan_master as pm','pc.pr_challan_master_id','pm.id')
        ->where([['pm.unit_id', $unit_id],['pm.challan_type',0]])
        ->whereIn('pc.po_id',collect($purchaseOrders)->pluck('po_id')->all())
        ->selectRaw("pc.po_id,SUM(pc.shift_qty) as ship_qty")
        ->groupBy('pc.po_id')
        ->get()
        ->pluck('ship_qty', 'po_id');


        $buyers = $buyers->whereIn('b_id',collect($purchaseOrders)->pluck('b_id')->unique()->all());

        $data = [];
        $buyerPurchseOrders = $purchaseOrders->groupBy('b_id');
        $buyer_total = [
            'order_qty' => 0,
            'plan_qty' => 0,
            'cutting_out' => 0,
            'total_cutting_out' => 0,
            'sewing_in' => 0,
            'total_sewing_in' => 0,
            'sewing_in_wip' => 0,
            'sewing_out' => 0,
            'total_sewing_out' => 0,
            'sewing_out_wip' => 0,
            'wash_in' => 0,
            'total_wash_in' => 0,
            'wash_in_wip' => 0,
            'wash_out' => 0,
            'total_wash_out' => 0,
            'wash_out_wip' => 0,
            'finish_out' => 0,
            'total_finish' => 0,
            'finish_wip'   => 0
        ];
        foreach ($buyers as $key => $buyer) {
            $styles = isset($buyerPurchseOrders[$buyer->b_id]) ? collect($buyerPurchseOrders[$buyer->b_id])->groupBy('stl_id') : [];
            $style_total = (Object)[
                'order_qty' => 0,
                'plan_qty' => 0,
                'cutting_out' => 0,
                'total_cutting_out' => 0,
                'sewing_in' => 0,
                'total_sewing_in' => 0,
                'sewing_in_wip' => 0,
                'sewing_out' => 0,
                'total_sewing_out' => 0,
                'sewing_out_wip' => 0,
                'wash_in' => 0,
                'total_wash_in' => 0,
                'wash_in_wip' => 0,
                'wash_out' => 0,
                'total_wash_out' => 0,
                'wash_out_wip' => 0,
                'finish_out' => 0,
                'total_finish' => 0,
                'finish_wip'   => 0
            ];
            $buyer->styles = collect($styles)->map(function($s) use ($productions,$getPacking,&$buyer_total,&$style_total,$date){
                $stl = $s->first();
                $style = (Object)[];
                $style->stl_id = $stl->stl_id;
                $style->stl_no = $stl->stl_no;
                $order_total = (Object)[
                    'order_qty' => 0,
                    'plan_qty' => 0,
                    'cutting_out' => 0,
                    'total_cutting_out' => 0,
                    'sewing_in' => 0,
                    'total_sewing_in' => 0,
                    'sewing_in_wip' => 0,
                    'sewing_out' => 0,
                    'total_sewing_out' => 0,
                    'sewing_out_wip' => 0,
                    'wash_in' => 0,
                    'total_wash_in' => 0,
                    'wash_in_wip' => 0,
                    'wash_out' => 0,
                    'total_wash_out' => 0,
                    'wash_out_wip' => 0,
                    'finish_out' => 0,
                    'total_finish' => 0,
                    'finish_wip'   => 0
                ];
                $style->orders = collect($s)->groupBy('order_id')->map(function($o) use ($productions,$getPacking,&$buyer_total,&$style_total,&$order_total,$date){
                    $ord = $o->first();
                    $order = (Object)[];
                    $order->order_id = $ord->order_id;
                    $order->order_no = $ord->order_code;
                    $order->po_list = [];
                    foreach ($o as $okey => $po) {

                        $flag = false;
                        $poData                       = (Object)[];
                        $poData->po_id                = $po->po_id;
                        $poData->po_no                = $po->po_no;
                        $poData->po_ex_fty            = $po->po_ex_fty;
                        $poData->po_qty               = $po->po_qty;
                        $poData->clr_name             = $po->clr_name;
                        $poData->clr_code             = $po->clr_code;
                        $poData->clr_addt_name        = $po->clr_addt_name;
                        $poData->shipped_qty          = $getPacking[$po->po_id] ?? 0;
                        if($poData->shipped_qty > 0)
                        {
                            if(round(($poData->shipped_qty/$poData->po_qty) * 100) < 98)
                            {
                                $flag = true;
                            }
                        }else{
                            $flag = true;
                        }
                        if($flag)
                        {
                            $poCuttOutKey   = $po->po_id.'_1_Out';
                            $poSewingInKey  = $po->po_id.'_2_In';
                            $poSewingOutKey = $po->po_id.'_2_Out';
                            $poWashInKey    = $po->po_id.'_9_In';
                            $poWashOutKey   = $po->po_id.'_9_Out';
                            $poFinishOutKey = $po->po_id.'_3_Out';

                            $poPoructionCuttingOut    = $productions[$poCuttOutKey] ?? collect([]);
                            $poPoructionSewingIn      = $productions[$poSewingInKey] ?? collect([]);
                            $poPoructionSewingOut     = $productions[$poSewingOutKey] ?? collect([]);
                            $poPoructionWashIn        = $productions[$poWashInKey] ?? collect([]);
                            $poPoructionWashOut       = $productions[$poWashOutKey] ?? collect([]);
                            $poPoructionFinishOut     = $productions[$poFinishOutKey] ?? collect([]);

                            $poData->plan_pct             = (int) 103;
                            $poData->plan_qty             = (int) ceil($poData->po_qty * ($poData->plan_pct/100));
                            $poData->cutting_out          = $poPoructionCuttingOut->where('prod_date',$date)->sum('prod_qty') ?? 0;
                            $poData->total_cutting_out    = $poPoructionCuttingOut->sum('prod_qty') ?? 0;
                            $poData->cutting_pct          = ($poData->total_cutting_out > 0 && $poData->po_qty > 0) ? number_format((($poData->total_cutting_out/$poData->po_qty)*100),2,'.','') : 0;
                            $poData->sewing_in            = $poPoructionSewingIn->where('prod_date',$date)->sum('prod_qty') ?? 0;
                            $poData->total_sewing_in      = $poPoructionSewingIn->sum('prod_qty') ?? 0;
                            $poData->sewing_in_wip        = $poData->total_cutting_out - $poData->total_sewing_in;
                            $poData->sewing_out           = $poPoructionSewingOut->where('prod_date',$date)->sum('prod_qty') ?? 0;
                            $poData->total_sewing_out     = $poPoructionSewingOut->sum('prod_qty') ?? 0;
                            $poData->sewing_out_wip       = $poData->total_sewing_in  - $poData->total_sewing_out;
                            $poData->wash_in              = $poPoructionWashIn->where('prod_date',$date)->sum('prod_qty') ?? 0;
                            $poData->total_wash_in        = $poPoructionWashIn->sum('prod_qty') ?? 0;
                            $poData->wash_in_wip          = $poData->total_sewing_out - $poData->total_wash_in;
                            $poData->wash_out             = $poPoructionWashOut->where('prod_date',$date)->sum('prod_qty') ?? 0;
                            $poData->total_wash_out       = $poPoructionWashOut->sum('prod_qty') ?? 0;
                            $poData->wash_out_wip         = $poData->total_wash_in - $poData->total_wash_out;
                            $poData->finish_out           = $poPoructionFinishOut->where('prod_date',$date)->sum('prod_qty') ?? 0;
                            $poData->total_finish         = $poPoructionFinishOut->sum('prod_qty') ?? 0;
                            $poData->finish_wip           = $poData->total_wash_out - $poData->total_finish;

                            $order->po_list[] = $poData;

                            $order_total->order_qty += $poData->po_qty;
                            $order_total->plan_qty += $poData->plan_qty;
                            $order_total->cutting_out += $poData->cutting_out;
                            $order_total->total_cutting_out += $poData->total_cutting_out;
                            $order_total->sewing_in += $poData->sewing_in;
                            $order_total->total_sewing_in += $poData->total_sewing_in;
                            $order_total->sewing_in_wip += $poData->sewing_in_wip;
                            $order_total->sewing_out += $poData->sewing_out;
                            $order_total->total_sewing_out += $poData->total_sewing_out;
                            $order_total->sewing_out_wip += $poData->sewing_out_wip ;
                            $order_total->wash_in += $poData->wash_in;
                            $order_total->total_wash_in += $poData->total_wash_in;
                            $order_total->wash_in_wip += $poData->wash_in_wip;
                            $order_total->wash_out += $poData->wash_out;
                            $order_total->total_wash_out += $poData->total_wash_out;
                            $order_total->wash_out_wip += $poData->wash_out_wip;
                            $order_total->finish_out += $poData->finish_out;
                            $order_total->total_finish += $poData->total_finish;
                            $order_total->finish_wip   += $poData->finish_wip;

                            $style_total->order_qty += $poData->po_qty;
                            $style_total->plan_qty += $poData->plan_qty;
                            $style_total->cutting_out += $poData->cutting_out;
                            $style_total->total_cutting_out += $poData->total_cutting_out;
                            $style_total->sewing_in += $poData->sewing_in;
                            $style_total->total_sewing_in += $poData->total_sewing_in;
                            $style_total->sewing_in_wip += $poData->sewing_in_wip;
                            $style_total->sewing_out += $poData->sewing_out;
                            $style_total->total_sewing_out += $poData->total_sewing_out;
                            $style_total->sewing_out_wip += $poData->sewing_out_wip ;
                            $style_total->wash_in += $poData->wash_in;
                            $style_total->total_wash_in += $poData->total_wash_in;
                            $style_total->wash_in_wip += $poData->wash_in_wip;
                            $style_total->wash_out += $poData->wash_out;
                            $style_total->total_wash_out += $poData->total_wash_out;
                            $style_total->wash_out_wip += $poData->wash_out_wip;
                            $style_total->finish_out += $poData->finish_out;
                            $style_total->total_finish += $poData->total_finish;
                            $style_total->finish_wip   += $poData->finish_wip;
                        }

                    }
                    $order->total_row = count($order->po_list);
                    return $order->total_row > 0 ? $order : null;
                })->filter()->values();
                $style->total = $order_total;
                $style->total_row = collect($style->orders)->sum('total_row');
                $style->total_order = collect($style->orders)->count();
                return $style->total_row > 0 ? $style : null;
            })->filter()->values();
            $buyer->total = $style_total;
            $buyer->total_row = collect($buyer->styles)->sum('total_row');
            $buyer->total_style = collect($buyer->styles)->count();
            // dd($buyer->total_row);
            if($buyer->total_row > 0)
            {
                $data[] = $buyer;
            }
        }

        return $data;
    }

    public function poBaseProduction(Request $request)
    {
        // dd($request->all());
        try {
            $oprId = $request->opr_id;
            // DB::enableQueryLog();
            if($request->category == 'gsl') {
                $getProData = DB::table('mbm_os.os_daily_productions as dp')
                    ->select('dp.*', 'ou.unit_name', 'oo.type', 'ou.fty_code')
                    ->leftJoin('mbm_os.os_orders as oo', 'dp.os_order_id', 'oo.id')
                    ->leftJoin('mbm_os.os_units as ou', 'oo.os_unit_id', 'ou.id')
                    ->where('dp.po_id', $request->po_id)
                    ->orderBy('oo.os_unit_id', 'asc')
                    ->get();

                $userId = collect($getProData)->pluck('created_by')->filter()->unique()->values();
                $users = [];
                if(count($userId) > 0) {
                    $users = DB::table('users')->whereIn('id', $userId)->pluck('name', 'id')->all();
                }
                $getData = [];
                if($request->opr_id == 9) {
                    $inValues = collect($getProData)->map(function($q)use($users, $oprId){
                        $q->name = $users[$q->created_by]??null;
                        $q->floor_name = '-';
                        $q->line_name = $q->fty_code;
                        $q->created_at = date('Y-m-d', strtotime($q->created_at));
                        $q->edit_category = 'existing';
                        $q->prod_qty = $q->wash_send;
                        $q->history = null;
                        return $q;
                    })->where('prod_qty', '>', 0)->values();
                    // dd($inValues);
                    $getData['In'] = (object)[
                        'values' => $inValues,
                        'total' =>collect($inValues)->sum('prod_qty')??0
                    ];
                }

                $outValues = collect($getProData)->map(function($q)use($users, $oprId){
                    $q->name = $users[$q->created_by]??null;
                    $q->floor_name = '-';
                    $q->line_name = $q->fty_code;
                    $q->created_at = date('Y-m-d', strtotime($q->created_at));
                    $q->edit_category = 'existing';
                    if($oprId == 1) {
                        $q->prod_qty = $q->cutting_qty;
                    }elseif($oprId == 2) {
                        $q->prod_qty = $q->sewing_qty;
                    }elseif($oprId == 3) {
                        $q->prod_qty = $q->finish_qty;
                    }elseif($oprId == 9) {
                        $q->prod_qty = $q->wash_qty;
                    }
                    $q->history = null;
                    return $q;
                })->where('prod_qty', '>', 0)->values();

                $getData['Out'] = (object)[
                    'values' => $outValues,
                    'total' =>collect($outValues)->sum('prod_qty')??0
                ];
            } else {
                $getData = DB::table('daily_productions as dp')
                    ->select('pt.hr_floor_id', 'pt.hr_line_id', 'dp.e_clr_name',
                        // 'dp.status',
                        DB::raw("CASE
                            WHEN {$request->opr_id} = " . LINE::OPR_WASH . "
                                AND dp.mr_operation_type_id = " . LINE::OPR_WASH . "
                                AND dp.status = 'IN' THEN 'IN'

                            WHEN {$request->opr_id} = " . LINE::OPR_WASH . "
                                AND dp.mr_operation_type_id = " . LINE::OPR_FINISHING . "
                                AND dp.status = 'IN' THEN 'OUT'

                            ELSE dp.status
                        END as status"),

                        DB::raw("(dp.prod_qty - dp.rewash_qty) as prod_qty"), 'dp.created_by', 'dp.updated_by', 'dp.created_at', 'dp.updated_at', 'dp.prod_date', 'dp.pt_daily_line_target_id', 'dp.id', DB::raw("(dp.prod_qty - dp.rewash_qty) as existing_qty"),
                        DB::raw("CASE 
                                WHEN dp.status = 'Out' AND dp.mr_operation_type_id = 2 
                                THEN EXISTS (
                                    SELECT 1
                                    FROM mbm_ie.day_efficiency_snap snp
                                    WHERE snp.report_date = dp.prod_date
                                    AND snp.unit_id = dp.prod_unit_id
                                )
                                ELSE 0
                            END as is_edit_disable")
                    )
                    ->leftJoin('pt_sewing_daily_line_targets as pt', 'dp.pt_daily_line_target_id', 'pt.id')
                    // ->leftJoin('mbm_ie.day_efficiency_snap as snp', function ($on) {
                    //     $on->on('snp.report_date', '=', 'dp.prod_date')
                    //     ->on('snp.unit_id', '=', 'dp.prod_unit_id');
                    // })
                    ->where('dp.po_id', $request->po_id)
                    ->when((int)$request->opr_id != LINE::OPR_WASH, function ($query) use ($request) {
                        $query->where('dp.mr_operation_type_id', $request->opr_id);
                    })
                    ->when((int)$request->opr_id == LINE::OPR_WASH, function ($query) {
                        $query->where('dp.status', 'IN')->whereIn('dp.mr_operation_type_id', [LINE::OPR_WASH, LINE::OPR_FINISHING]);
                    })
                    ->where('dp.prod_unit_id', $request->prod_unit_id)
                    ->where('dp.prod_qty', '>', 0)
                    ->orderBy('dp.status', 'asc')
                    ->orderBy('dp.created_at', 'desc')
                    ->get()->map(function ($item) {
                        $item->is_edit_disable = ($item->is_edit_disable == "0") ? false : true; 
                        return $item;
                    })
                    ->toArray();
                    
                // dd(DB::getQueryLog());
                if(count($getData) > 0){
                    $userId = array_unique(array_column($getData, 'created_by'));
                    $prodIds = array_unique(array_column($getData, 'id'));
                    $activity = DB::table('mbm_production.production_activity as pa')
                        ->select('pa.production_id', 'pa.old_qty', 'pa.new_qty', 'u.name as created_by', 'pa.created_at')
                        ->leftJoin('users as u', 'pa.created_by', 'u.id')
                        ->whereIn('pa.production_id', $prodIds)
                        ->orderBy('pa.id', 'asc')
                        ->get()
                        ->groupBy('production_id', true);

                    $users = DB::table('users')->whereIn('id', $userId)->pluck('name', 'id')->all();

                    $floor = floor_by_id();
                    $line = line_by_id();
                    $getData = collect($getData)->groupBy('status', true)->map(function($data)use($users, $floor, $line, $activity){
                        $p = (object)[];
                        $p->values = collect($data)->map(function($q)use($users, $floor, $line, $activity){
                            if($q->updated_by != null){
                                $name = $users[$q->updated_by]??null;
                                $crated_at = date('Y-m-d', strtotime($q->updated_at));
                            }
                            if(!isset($name) || $name == null){
                                $name = $users[$q->created_by]??null;
                            }
                            if(!isset($crated_at) || $crated_at == null){
                                $crated_at = date('Y-m-d', strtotime($q->created_at));
                            }
                            $q->name = $name;
                            $q->floor_name = $floor[$q->hr_floor_id]['hr_floor_name']??'';
                            $q->line_name = $line[$q->hr_line_id]['hr_line_name']??'';
                            $q->created_at = $crated_at;
                            $q->edit_category = 'existing';
                            $q->history = $activity[$q->id]??null;
                            return $q;
                        })->values();
                        $p->total = collect($p->values)->sum('prod_qty')??0;
                        return $p;
                    });
                }

                if($request->view_type == 'edit'){
                    if($request->opr_id == '1'){
                        if(count($getData) == 0){
                            $getData['Out']->values = [];
                        }
                    }else{
                        if(count($getData) < 2){
                            if(!isset($getData['In'])){
                                $getData['In'] = new \stdClass();
                                $getData['In']->values = [];
                            }
                            if(!isset($getData['Out'])){
                                $getData['Out'] = new \stdClass();
                                $getData['Out']->values = [];
                            }
                        }
                    }
                }
            }
            
            $data['type'] = 'success';
            $data['values'] = $getData;
            if ((int)$request->opr_id == LINE::OPR_WASH) {
                $data['out_line'] = [
                    'floor' => 'WASHING FLOOR',
                    'line' => 'WASHING LINE'
                ];
            }
        } catch (\Exception $e) {
            $data['type'] = 'error';
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }

    // public function poUnitBaseProduction(Request $request)
    // {
    //     try {
    //         $po_id = $request->input('po_id');
    //         $unit_id = $request->input('prod_unit_id');

    //         $results = DB::select("
    //             SELECT 
    //                 pccg.po_no,
    //                 pccg.order_code,
    //                 pccg.stl_no,
    //                 pccg.clr_name,
    //                 pccg.received_qty as `prod_qty`,
    //                 pcm.challan_no,
    //                 pcm.challan_date as `prod_date`,
    //                 pcm.unit_id,
    //                 pcm.created_at,
    //                 pcm.to_unit_id,
    //                 u.name,
    //                 'G-FLOOR' AS floor_name,
    //                 'WS' AS line_name,
    //                 SUM(pccg.received_qty) AS total_received_qty,
    //                 mpo.wash_receive_qty,
    //                 mpo.wash_delivery_qty,
    //                 CASE 
    //                     WHEN pcm.unit_id = :unit_id THEN 'IN'
    //                     WHEN pcm.to_unit_id = :unit_id THEN 'OUT'
    //                     ELSE 'OTHER'
    //                 END AS status
    //             FROM mbm_production.pr_challan_child_general AS pccg
    //             LEFT JOIN mbm_production.pr_challan_master AS pcm 
    //                 ON pcm.id = pccg.pr_challan_master_id
    //             LEFT JOIN cuttingedgedb.mr_purchase_order AS mpo 
    //                 ON mpo.po_id = pccg.po_id
    //             LEFT JOIN cuttingedgedb.users AS u
    //                 ON u.id = pcm.created_by
    //             WHERE 
    //                 pccg.po_id = :po_id
    //                 AND pcm.wash_type = 1
    //                 AND pcm.challan_type = 2
    //                 AND (pcm.unit_id = :unit_id OR pcm.to_unit_id = :unit_id)
    //                 AND pcm.challan_date >= '2025-10-15'
    //             GROUP BY pcm.challan_no
    //         ", [
    //             'po_id' => $po_id,
    //             'unit_id' => $unit_id
    //         ]);

    //         $grouped = [
    //             'IN' => [
    //                 'values' => [],
    //                 'total' => 0
    //             ],
    //             'OUT' => [
    //                 'values' => [],
    //                 'total' => 0
    //             ]
    //         ];

    //         $total_in_received_qty_all = 0;
    //         $total_out_received_qty_all = 0;
    //         $has_in = false;
    //         $has_out = false;
    //         $po_no = $results[0]->po_no ?? null;
    //         $order_code = $results[0]->order_code ?? null;
    //         $stl_no = $results[0]->stl_no ?? null;
    //         $clr_name = $results[0]->clr_name ?? null;
    //         $wash_receive_qty = $results[0]->wash_receive_qty ?? null;
    //         $wash_delivery_qty =  $results[0]->wash_delivery_qty ?? null;

    //         foreach ($results as $row) {
    //             if ($row->status === 'IN') {
    //                 $grouped['IN']['values'][] = $row;
    //                 $total_in_received_qty_all += $row->total_received_qty;
    //                 $has_in = true;
    //             } elseif ($row->status === 'OUT') {
    //                 $grouped['OUT']['values'][] = $row;
    //                 $total_out_received_qty_all += $row->total_received_qty;
    //                 $has_out = true;
    //             }
    //         }

    //         // Calculate the final totals based on presence of IN or OUT
    //         $total_in = $has_in ? ($wash_receive_qty - $total_in_received_qty_all) : null;
    //         $total_out = $has_out ? ($wash_delivery_qty - $total_out_received_qty_all) : null;

    //         // dd($total_in);

    //         if ($total_in == null){
    //             $grouped['IN']['values'][] = (object)[
    //                 'po_no' => $po_no,
    //                 'order_code' => $order_code,
    //                 'stl_no' => $stl_no,
    //                 'clr_name' => $clr_name,
    //                 'wash_receive_qty' => $wash_receive_qty,
    //                 'prod_qty' => $wash_receive_qty,
    //                 'prod_date' => '2025-10-14',
    //                 'status' => 'IN',
    //                 'floor_name' => 'G-FLOOR',
    //                 'line_name' => 'WS',
    //                 'name' => 'KAMRAN HOSEN',
    //                 'created_at' => '2025-10-14'
    //             ];
    //             $grouped['IN']['total'] = $wash_receive_qty;
    //         } else {
    //             $grouped['IN']['values'][] = (object)[
    //                 'po_no' => $po_no,
    //                 'order_code' => $order_code,
    //                 'stl_no' => $stl_no,
    //                 'clr_name' => $clr_name,
    //                 'wash_receive_qty' => $wash_receive_qty,
    //                 'prod_qty' => $total_in,
    //                 'prod_date' => "2025-10-14",
    //                 'status' => 'IN',
    //                 'floor_name' => 'G-FLOOR',
    //                 'line_name' => 'WS',
    //                 'name' => 'KAMRAN HOSEN',
    //                 'created_at' => '2025-10-14'
    //             ];
    //             $grouped['IN']['total'] = $total_in + $total_in_received_qty_all;
    //         }

    //         if ($has_out) {
    //             $grouped['OUT']['values'][] = (object)[
    //                 'po_no' => $po_no,
    //                 'order_code' => $order_code,
    //                 'stl_no' => $stl_no,
    //                 'clr_name' => $clr_name,
    //                 'wash_delivery_qty' => $wash_delivery_qty,
    //                 'prod_qty' => $total_out,
    //                 'prod_date' => "2025-10-14",
    //                 'status' => 'OUT',
    //                 'floor_name' => 'G-FLOOR',
    //                 'line_name' => 'WS',
    //                 'name' => 'DELOWAR HOSSAIN (SHAJIBE)',
    //                 'created_at' => '2025-10-14'
    //             ];
    //             $grouped['OUT']['total'] = $total_out + $total_out_received_qty_all;
    //         }

    //         $out_line = [
    //             'floor' => 'WASHING FLOOR',
    //             'line' => 'WASHING LINE'
    //         ];

    //         return response()->json([
    //             'type' => 'success',
    //             'values' => $grouped,
    //             'out_line' => $out_line
    //         ], 200);

    //     } catch (\Exception $e) {
    //         return response()->json([
    //             'type' => 'error',
    //             'message' => $e->getMessage(),
    //         ], 500);
    //     }
    // }

    public function poUnitBaseProduction(Request $request)
    {
        try {
            $po_id = $request->input('po_id');
            $unit_id = $request->input('prod_unit_id');

            // dd($unit_id, $po_id);

            $results = DB::select("
                SELECT 
                    pccg.po_no,
                    pccg.order_code,
                    pccg.stl_no,
                    pccg.clr_name,
                    pccg.received_qty as `prod_qty`,
                    pcm.challan_no,
                    pcm.challan_date as `prod_date`,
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
                        WHEN pcm.unit_id = :unit_id THEN 'IN'
                        WHEN pcm.to_unit_id = :unit_id THEN 'OUT'
                        ELSE 'OTHER'
                    END AS status
                FROM mbm_production.pr_challan_child_general AS pccg
                LEFT JOIN mbm_production.pr_challan_master AS pcm 
                    ON pcm.id = pccg.pr_challan_master_id
                LEFT JOIN cuttingedgedb.mr_purchase_order AS mpo 
                    ON mpo.po_id = pccg.po_id
                LEFT JOIN cuttingedgedb.users AS u
                    ON u.id = pcm.created_by
                WHERE 
                    pccg.po_id = :po_id
                    AND pcm.wash_type = 1
                    AND pcm.challan_type = 2
                    AND (pcm.unit_id = :unit_id OR pcm.to_unit_id = :unit_id)
                    AND pcm.challan_date >= '2025-10-15'
                GROUP BY pcm.challan_no
            ", [
                'po_id' => $po_id,
                'unit_id' => $unit_id
            ]);

            // dd($results);

            $grouped = [
                'IN' => ['values' => [], 'total' => 0],
                'OUT' => ['values' => [], 'total' => 0]
            ];

            // dd($grouped);

            $total_in_received_qty_all = 0;
            $total_out_received_qty_all = 0;
            $has_in = false;
            $has_out = false;

            $po_no = $results[0]->po_no ?? null;
            $order_code = $results[0]->order_code ?? null;
            $stl_no = $results[0]->stl_no ?? null;
            $clr_name = $results[0]->clr_name ?? null;
            $wash_receive_qty = $results[0]->wash_receive_qty ?? null;
            $wash_delivery_qty = $results[0]->wash_delivery_qty ?? null;

            foreach ($results as $row) {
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

            // dd($grouped);

            // dd($wash_delivery_qty);
            // dd($total_out_received_qty_all);

            // Calculate totals
            $total_in = $has_in ? ($wash_receive_qty - $total_in_received_qty_all) : null;
            $total_out = $has_out ? ($wash_delivery_qty - $total_out_received_qty_all) : null;

            // 🔹 When both IN and OUT not found or results are empty, fetch from mr_purchase_order
            if ((!$has_in && !$has_out) || empty($results)) {
                $po_info = DB::table('cuttingedgedb.mr_purchase_order as mpo')
                    ->leftJoin('cuttingedgedb.mr_order_entry as moe', 'moe.order_id', '=', 'mpo.mr_order_entry_order_id')
                    ->leftJoin('cuttingedgedb.mr_style as ms', 'moe.mr_style_stl_id', '=', 'ms.stl_id')
                    ->leftJoin('cuttingedgedb.mr_style_color as msc', 'ms.stl_id', '=', 'msc.stl_id')
                    ->leftJoin('cuttingedgedb.mr_material_color as mmc', 'mmc.clr_id', '=', 'msc.clr_id')
                    ->where('mpo.po_id', $po_id)
                    ->select(
                        'mpo.po_no',
                        'mpo.wash_receive_qty',
                        'mpo.wash_delivery_qty',
                        'moe.order_code',
                        'ms.stl_no',
                        'mmc.clr_name'
                    )
                    ->first();


                if ($po_info) {
                    $grouped['IN']['values'][] = (object)[
                        'po_no' => $po_info->po_no,
                        'order_code' => $po_info->order_code,
                        'stl_no' => $po_info->stl_no,
                        'clr_name' => $po_info->clr_name,
                        'wash_receive_qty' => $po_info->wash_receive_qty,
                        'prod_qty' => $po_info->wash_receive_qty,
                        'prod_date' => '',
                        'status' => 'IN',
                        'floor_name' => 'G-FLOOR',
                        'line_name' => 'WS',
                        // 'name' => 'KAMRAN HOSEN',
                        'name' => $unit_id == 1 ? 'KAMRAN HOSEN' : 'DELOWAR HOSSAIN (SHAJIBE)',
                        'created_at' => ''
                    ];
                    $grouped['IN']['total'] = $po_info->wash_receive_qty;

                    $grouped['OUT']['values'][] = (object)[
                        'po_no' => $po_info->po_no,
                        'order_code' => $po_info->order_code,
                        'stl_no' => $po_info->stl_no,
                        'clr_name' => $po_info->clr_name,
                        'wash_delivery_qty' => $po_info->wash_delivery_qty,
                        'prod_qty' => $po_info->wash_delivery_qty,
                        'prod_date' => '',
                        'status' => 'OUT',
                        'floor_name' => 'G-FLOOR',
                        'line_name' => 'WS',
                        'name' => $unit_id == 1 ? 'DELOWAR HOSSAIN (SHAJIBE)' : 'KAMRAN HOSEN',
                        'created_at' => ''
                    ];
                    $grouped['OUT']['total'] = $po_info->wash_delivery_qty;
                }
            } else {
                // dd($total_in, $total_out);
                // Existing logic for IN
                if ($total_in == null && $total_in != 0) {
                    // dd("hi1");
                    $grouped['IN']['values'][] = (object)[
                        'po_no' => $po_no,
                        'order_code' => $order_code,
                        'stl_no' => $stl_no,
                        'clr_name' => $clr_name,
                        'wash_receive_qty' => $wash_receive_qty,
                        'prod_qty' => $wash_receive_qty,
                        'prod_date' => '',
                        'status' => 'IN',
                        'floor_name' => 'G-FLOOR',
                        'line_name' => 'WS',
                        'name' => $unit_id == 1 ? 'KAMRAN HOSEN' : 'DELOWAR HOSSAIN (SHAJIBE)',
                        'created_at' => ''
                    ];
                    $grouped['IN']['total'] = $wash_receive_qty;
                } else {
                    // dd("hi2");
                    if($total_in > 0){
                        $grouped['IN']['values'][] = (object)[
                            'po_no' => $po_no,
                            'order_code' => $order_code,
                            'stl_no' => $stl_no,
                            'clr_name' => $clr_name,
                            'wash_receive_qty' => $wash_receive_qty,
                            'prod_qty' => $total_in,
                            'prod_date' => "",
                            'status' => 'IN',
                            'floor_name' => 'G-FLOOR',
                            'line_name' => 'WS',
                            'name' => $unit_id == 1 ? 'KAMRAN HOSEN' : 'DELOWAR HOSSAIN (SHAJIBE)',
                            'created_at' => ''
                        ];
                        $grouped['IN']['total'] = $total_in + $total_in_received_qty_all;                        
                    }else{
                        $grouped['IN']['total'] = $total_in + $total_in_received_qty_all;
                    }
                }

                // dd($grouped);

                // Existing logic for OUT
                if ($has_out) {
                    if ($total_out > 0){
                        $grouped['OUT']['values'][] = (object)[
                            'po_no' => $po_no,
                            'order_code' => $order_code,
                            'stl_no' => $stl_no,
                            'clr_name' => $clr_name,
                            'wash_delivery_qty' => $wash_delivery_qty,
                            'prod_qty' => $total_out,
                            'prod_date' => "",
                            'status' => 'OUT',
                            'floor_name' => 'G-FLOOR',
                            'line_name' => 'WS',
                            // 'name' => 'DELOWAR HOSSAIN (SHAJIBE)',
                            'name' => $unit_id == 1 ? 'DELOWAR HOSSAIN (SHAJIBE)' : 'KAMRAN HOSEN',
                            'created_at' => ''
                        ];
                        $grouped['OUT']['total'] = $total_out + $total_out_received_qty_all;
                    }else{
                        $grouped['OUT']['total'] = $total_out + $total_out_received_qty_all;
                    }
                }
            }

            // dd($grouped);

            $out_line = [
                'floor' => 'WASHING FLOOR',
                'line' => 'WASHING LINE'
            ];

            return response()->json([
                'type' => 'success',
                'values' => $grouped,
                'out_line' => $out_line
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'type' => 'error',
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function ptData(Request $request)
    {
        $data['type'] = 'error';
        try {
            $data['line_list'] = DB::table('pt_sewing_daily_line_targets as lt')
                ->select('lt.id as pt_daily_line_target_id', 'lt.hr_floor_id', 'lt.hr_line_id', 'l.hr_line_name as line_name')
                ->leftJoin('hr_line as l', 'lt.hr_line_id', 'l.hr_line_id')
                ->where(['lt.hr_unit_id'=>$request->prod_unit_id, 'lt.production_date'=>$request->prod_date])
                ->where('lt.opr_id', $request->opr_id)
                ->whereNotIn('lt.hr_line_id', [
                    "641",
                    "642",
                    "643",
                    // "471",
                    // "480",
                    // "369"
                    ])->orderBy('lt.id','asc')->get();
            if(count($data['line_list']) > 0){
                $data['type'] = 'success';
            }else{
                $data['message'] = 'Target&nbsp;not&nbsp;entry!';
            }
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }

    public function poProdUpdate(Request $request)
    {
        // dd($request->all());
        $data['type'] = 'error';
        DB::beginTransaction();
        try {
            $insert = [];
            $update = [];
            $historyInsert = [];
            foreach ($request->info as $status => $production) {
                $snapShotDates = DB::table("mbm_ie.day_efficiency_snap")
                    ->select('report_date')
                    ->whereIn('report_date', collect($production['values'])->pluck('prod_date')->unique()->toArray())
                    ->where('unit_id', $request->prod_unit_id)
                    ->get()->pluck('report_date')->toArray();

                foreach ($production['values'] as $key => $value) {
                    if (($request->opr == LINE::OPR_SEWING && $value['status'] == 'Out') && in_array($value['prod_date'], $snapShotDates)) {
                        continue;
                    }
                    
                    if($value['edit_category'] == 'new' && (int)$value['prod_qty'] > 0){
                        $insert[] = [
                            'pt_daily_line_target_id' => $value['pt_daily_line_target_id'],
                            'hr_unit_id' => $request->data['unit_id'],
                            'stl_id' => $request->data['stl_id'],
                            'order_id' => $request->data['order_id'],
                            'mr_operation_type_id' => $request->opr,
                            'clr_id' => $request->data['clr_id'],
                            'po_id' => $request->data['po_id'],
                            'clr_qty' => $request->data['po_qty'],
                            'prod_qty' => $value['prod_qty'],
                            'status' => $value['status'],
                            'prod_date' => $value['prod_date'],
                            'prod_unit_id' => $request->prod_unit_id,
                            'e_stl_no' => $request->data['stl_no'],
                            'e_order_code' => $request->data['order_no'],
                            'e_po_no' => $request->data['po_no'],
                            'e_clr_name' => $request->data['full_clr_name'],
                            'created_by' => auth()->user()->id,
                            'created_at' => date('Y-m-d H:i:s'),
                        ];
                    }else if($value['existing_qty'] != $value['prod_qty']){
                        $update[] = [
                            'data' => [
                                'prod_qty' => $value['prod_qty'],
                                'updated_by' => auth()->user()->id
                            ],
                            'keyval' => $value['id']
                        ];
                        $historyInsert[] = [
                            'production_id' => $value['id'],
                            'old_qty' => $value['existing_qty'],
                            'new_qty' => $value['prod_qty'],
                            'created_by' => auth()->user()->id,
                        ];
                    }
                }
            }
            // insert
            if(count($insert) > 0){
                foreach ($insert as $key => $value) {
                    $conditions = [
                        'pt_daily_line_target_id' => $value['pt_daily_line_target_id'],
                        'stl_id' => $value['stl_id'],
                        'order_id' => $value['order_id'],
                        'mr_operation_type_id' => $value['mr_operation_type_id'],
                        'clr_id' => $value['clr_id'],
                        'po_id' => $value['po_id'],
                        'clr_qty' => $value['clr_qty'],
                        'status' => $value['status'],
                        'prod_date' => $value['prod_date'],
                        'prod_unit_id' => $value['prod_unit_id'],
                    ];

                    $exists = DB::table("daily_productions")
                        ->where($conditions)
                        ->where('prod_qty', 0)
                        ->exists();

                    if ($exists) {
                        DB::table("daily_productions")
                            ->where($conditions)
                            ->update(['prod_qty' => $value['prod_qty']]);

                        unset($insert[$key]);
                    }
                }

                if (count($insert) > 0) {
                    DB::table('daily_productions')->insert($insert);
                }
            }

            // update
            if(count($update) > 0){
                (new QueryExtra)
                ->table('daily_productions')
                ->whereKey('id')
                ->bulkup($update);
            }
            // insert history
            if(count($historyInsert) > 0){
                DB::table('mbm_production.production_activity')->insert($historyInsert);
            }
            $data['type'] = 'success';
            DB::commit();
            $data['message'] = 'Update successfully';
        } catch (\Exception $e) {
            DB::rollback();
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }
}
