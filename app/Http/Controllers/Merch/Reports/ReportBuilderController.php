<?php
namespace App\Http\Controllers\Merch\Reports;

use App\Exports\Hr\SalarySheetExport;
use App\Http\Controllers\Controller;
use App\Models\Hr\Benefits;
use App\Repository\Hr\EmployeeRepository;
use App\Repository\Hr\SalaryRepository;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use DB, Excel, DateInterval, DatePeriod;
use Illuminate\Http\Request;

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
        $yearMonth   = $request->year_month??date('Y-m');
        $data['input']     = $request->all();
        $data['year']      = $year;
        $data['yearMonth'] = $yearMonth;
        $data['date']      = date('Y-m-d');
        $data['unitList']  = collect(unit_authorization_by_id())->pluck('hr_unit_short_name', 'hr_unit_id');
        $data['buyers']    = DB::table('mr_buyer')->select('b_id','b_name')->get();
        $data['styles']    = DB::table('mr_style')->select('stl_id','stl_no')->get();
        $data['brands']    = DB::table('mr_brand')->select('br_id','br_name')->get();
        // dd($data);
        return view('merch.reports.index', compact('data'));
    }

    public function report_data(Request $request)
    {
        $result['type'] = 'success';
        $input = $request->all();
        if(!isset($request->unit)){
            $input['unit'] = [];
        }
        if(!isset($request->buyer)){
            $input['buyer'] = [];
        }
        if(!isset($request->brand)){
            $input['brand'] = [];
        }
        try {
            if($input['report_type'] == 'style_details')
            {
                $data = collect($this->styleDetailsReportData())->all();
            }elseif ($input['report_type'] == 'production_status') {
                if(isset($input['buyer'])){
                    $input['buyer'] = collect(DB::table('mr_buyer')->whereIn('b_id',$input['buyer'])->get('b_name'))->pluck('b_name')->all();
                }
                $data = $this->productionStatusReportData();
            }elseif ($input['report_type'] == 'order_details') {
                $data = $this->orderDetailsReportData($request);
            }

            $getData = $this->getFilterAll($input, $data);
            // dd($getData);
            $urldata = http_build_query($input) . "\n";
            $input['columns'] = collect($input['columns'])->sortBy('sl');
            $result['data'] = $getData;
            $result['input'] = $input;
            $result['url_data'] = url("/merch/reports/builder?$urldata&export=excel");
            if(isset($input['export']) && $input['export'] == 'excel'){
                //
            }
        }catch (\Exception $e) {
            $result['type'] = 'error';
            $result['message'] = $e->getMessage();
        }
        return response()->json($result);
    }

    protected function getFilterAll($input, $dataRow)
    {
        $collection = collect($dataRow);
        //Unit Search
        if(isset($input['unit']) && count($input['unit']) > 0){
            if($input['report_type'] == 'production_status')
            {
                $collection = collect($collection)->whereIn('unit', $input['unit']);
            }
        }
        //Buyer Search
        if(isset($input['buyer']) && count($input['buyer']) > 0){
            if($input['report_type'] == 'style_details')
            {
                $collection = collect($collection)->whereIn('mr_buyer_b_id', $input['buyer']);
            }
            if($input['report_type'] == 'production_status')
            {
                $collection = collect($collection)->whereIn('buyer', $input['buyer']);
            }
        }
        //Style Search
        if(isset($input['style']) && count($input['style']) > 0){
            if($input['report_type'] == 'style_details')
            {
                $collection = collect($collection)->where('stl_id', $input['style']);
            }
            if($input['report_type'] == 'production_status')
            {
                $collection = collect($collection)->where('style', $input['style']);
            }
        }
        //Brand Search
        if(isset($input['brand']) && count($input['brand']) > 0){
            if($input['report_type'] == 'style_details')
            {
                $collection = collect($collection)->whereIn('br_id', $input['brand']);
            }
        }
        //Month/Year/Date Range Search
        if(isset($input['date_type'])){

            $from_date = date('Y-m-01');
            $to_date   = date('Y-m-t');
            if($input['date_type'] == 'month')
            {
                $year_month = $input['year_month'] ?? date('Y-m');
                $from_date = date('Y-m-01',strtotime($year_month));
                $to_date   = date('Y-m-t',strtotime($year_month));
            }elseif ($input['date_type'] == 'year') {
                $year = $input['year'] ?? date('Y');
                $from_date = date('Y-01-01',strtotime($year));
                $to_date   = date('Y-12-31',strtotime($year));
            }else{
                if($input['from_date'] != '' && $input['to_date'] != '')
                {
                    $from_date = date('Y-m-d',strtotime($input['from_date']));
                    $to_date   = date('Y-m-d',strtotime($input['to_date']));
                }
            }
            if($input['report_type'] == 'production_status')
            {
                $collection = collect($collection)->whereBetween('del_date', [$from_date,$to_date]);
            }
        }
        //Ex Factory Date Search
        if(isset($input['ex_factory_date'])){
            $ex_factory_date = $input['ex_factory_date'] ? date('Y-m-d',strtotime($input['ex_factory_date'])) : date('Y-m-d');
        }

        return $collection;
    }

    protected function styleDetailsReportData()
    {
        return DB::table('mr_style as a')
        ->select('a.stl_no as style','a.stl_year as year','b.se_name as season','d.b_name as buyer','a.gender',
        'f.prd_type_name as product_type','g.br_name as brand','h.gmt_name as garment_type','a.stl_smv as smv','a.mr_buyer_b_id','a.stl_id','g.br_id')
        ->join('mr_season as b','a.mr_season_se_id','=','b.se_id')
        ->join('mr_buyer as d','a.mr_buyer_b_id','=','d.b_id')
        ->join('mr_product_type as f','a.prd_type_id','=','f.prd_type_id')
        ->join('mr_brand as g','a.mr_buyer_b_id','=','g.br_id')
        ->join('mr_garment_type as h','a.gmt_id','=','h.gmt_id')
        ->where('stl_status','=',0)
        ->get();
    }

    protected function productionStatusReportData()
    {
        return collect(DB::table('production_infos as a')
        ->select('a.mbm_order','a.unit','a.buyer', 'a.style','a.item','a.po','a.del_date' ,'a.po_qty',
            DB::raw('SUM(a.day_cut) as total_cut'),
            DB::raw('SUM(a.sew_output) as total_sew'),
            DB::raw('SUM(a.wash_send) as wash_send'),
            DB::raw('SUM(a.wash_received) as wash_received'),
            DB::raw('SUM(a.fns_output) as fns_output'),
            DB::raw('SUM(a.pack_qty) as pack_qty'),
            DB::raw('SUM(a.ship_qty) as ship_qty'))
        ->groupBy(['a.mbm_order','a.unit','a.buyer', 'a.style','a.item','a.po','a.del_date' ,'a.po_qty'])
        ->get())->map(function($q){
            $q->order_no           = $q->mbm_order;
            $q->month              = date('M',strtotime($q->del_date));
            $q->year               = date('Y',strtotime($q->del_date));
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

    protected function orderDetailsReportData($request)
    {
        $monthlyOrder = DB::table('mr_order_entry as a')
		->select('a.order_code','a.order_qty','a.order_delivery_date','b.se_name','c.stl_no','f.br_name', 'c.stl_smv',DB::raw('0 as styleCM '),
			'a.pcd',DB::raw('substring(a.order_year,3,2) as order_year'),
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
            END) AS order_mon'),'d.b_name','a.order_id','c.stl_id',
	    DB::raw('round((a.order_qty*c.stl_smv)/60) as sah'),DB::raw('null as file_no'))
		->join('mr_season as b','a.mr_season_se_id','=','b.se_id')
		->join('mr_style as c','a.mr_style_stl_id','=','c.stl_id')
		->join('mr_buyer as d','a.mr_buyer_b_id','=','d.b_id')
		->join('hr_unit as e','a.unit_id','=','e.hr_unit_id')
		->join('mr_brand as f','a.mr_brand_br_id','=','f.br_id')
		// ->when($request->month != null, function($q) use($request){
        //         $q->where('a.order_month',$request->month);
        //     })
		// ->when($request->buyer_id != null, function($q) use($request){
        //         $q->where('a.mr_buyer_b_id',$request->buyer_id);
        //     })
		// ->when($request->br_id != null, function($q) use($request){
		// 		$q->where('a.mr_brand_br_id',$request->br_id);
		// 	})
		// ->when($request->style_id != null, function($q) use($request){
        //         $q->where('a.mr_style_stl_id',$request->style_id);
        //     })
		// ->when($request->exFactory != null, function($q) use($request){
        //         $q->where('a.order_delivery_date',$request->exFactory);
        //     })
		// ->where('a.order_year','=',$request->year)
		// ->where('e.hr_unit_short_name','=',$request->unit)
		->get();

		$getPoList = DB::table('mr_purchase_order')
			->select('mr_order_entry_order_id as order_id', DB::raw('SUM(po_qty) as po_qty'))
			->groupBy('mr_order_entry_order_id')
			->pluck('po_qty', 'order_id');


		$monthlyOrder = collect($monthlyOrder)->map(function($q) use ($getPoList){
			$q->po_qty = $getPoList[$q->order_id]??0;
			$q->status = 0;
			if(!isset($getPoList[$q->order_id])){
				$q->status = 0; // 0 for Danger
			}elseif($q->order_qty != $q->po_qty){
				$q->status = 1; // 1 for warning
			}elseif($q->po_qty == $q->order_qty){
				$q->status = 2; // 2 for sucess
			}

			return $q;
		})->all();

		$MonthlyOracleOrders=DB::table('mbm_orders as a')
         ->select('a.company','a.mbm_order as order_code','a.qty as order_qty','a.gdd as order_delivery_date','a.ssn as se_name','a.br1 as stl_no','a.smv as stl_smv','a.pcd','a.yr as order_year','a.mon as order_mon','a.byr as b_name','a.cm as styleCM','a.fno as file_no',
         DB::raw('null as order_id'),DB::raw('null as br_name'),DB::raw('null as stl_id'),
         DB::raw('round((a.qty*a.smv)/60) as sah'))
        //  ->join('mr_buyer as b','a.mbm_byrID','=','b.b_id')
        //  ->when(!empty($request->month) && substr(date("F", mktime(0, 0, 0, $request->month??date('m'), 10)),0,3) != null, function($q) use($request){
        //         $q->where('a.mon',substr(date("F", mktime(0, 0, 0, $request->month??date('m'), 10)),0,3));
        //     })
        //  ->when($request->buyer_id != null, function($q) use($request){
        //         $q->where('a.mbm_byrID',$request->buyer_id);
        //     })
		// ->where('a.yr','=',substr($request->year,2,2))
		// ->where('a.company','=',$request->unit)
		// ->where('a.mbm_order', 'Y0269C')
		->get();

		$mbmPoList= DB::table('order_po_infos')
			->select('mbm_order',DB::raw('SUM(qty) as po_qty'))
			->groupBy('mbm_order')
			->pluck('po_qty', 'mbm_order');
		// dd($mbmPoList);

		$MonthlyOracleOrders = collect($MonthlyOracleOrders)->map(function($q) use ($mbmPoList){
			$q->po_qty = $mbmPoList[$q->order_code]??0;
			$q->status = 0;
			if(!isset($mbmPoList[$q->order_code])){
				$q->status = 0; // 0 for Danger
			}elseif($q->order_qty != $q->po_qty){
				$q->status = 1; // 1 for warning
			}elseif($q->po_qty == $q->order_qty){
				$q->status = 2; // 2 for sucess
			}
			return $q;
		})->all();


		$monthlyOrder = array_merge($monthlyOrder, $MonthlyOracleOrders);
		// dd($monthlyOrder);


		$orderStlId = collect($monthlyOrder)->pluck('stl_id','order_id')->toArray();



		$styleFob=DB::table('mr_stl_bom_other_costing')->select('mr_style_stl_id','cm as styleCM','agent_fob as styleFob')
		->whereIn('mr_style_stl_id',array_values($orderStlId))->get()->keyBy('mr_style_stl_id');

		$orderFob=DB::table('mr_order_bom_other_costing')->select('mr_style_stl_id','cm as orderCM','agent_fob as orderFob')
		->whereIn('mr_order_entry_order_id',array_keys($orderStlId))->get()->keyBy('mr_style_stl_id');

		$washCost=DB::table('mr_style_operation_n_cost')
		->select('mr_style_stl_id','opr_type','mr_operation_opr_id','unit_price')
		->whereIn('mr_style_stl_id',array_values($orderStlId))
		->where('mr_operation_opr_id',9)
		->get()->keyBy('mr_style_stl_id');



		$monthlyOrder = collect($monthlyOrder)->map(function($q) use ($styleFob, $orderFob,$washCost){
			$q->styleCM =  $q->styleCM != null?$q->styleCM:($styleFob[$q->stl_id]->styleCM??0);
			$q->styleFob = $styleFob[$q->stl_id]->styleFob??0;
			$q->orderCM = $orderFob[$q->stl_id]->orderCM??0;
			$q->orderFob = $orderFob[$q->stl_id]->orderFob??0;
			$q->stylewashcm = $washCost[$q->stl_id]->unit_price??0;
			return $q;
		});

        dd($monthlyOrder[0]);
		return $monthlyOrder;
    }
}
