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
            $getData = collect();


            if($input['report_type'] == 'style_details')
            {
                $data = collect($this->styleDetailsReportData())->all();
            }elseif ($input['report_type'] == 'production_status') {
                if(isset($input['buyer'])){
                    $input['buyer'] = collect(DB::table('mr_buyer')->whereIn('b_id',$input['buyer'])->get('b_name'))->pluck('b_name')->all();
                }
                $data = $this->productionStatusReportData();
            }elseif ($input['report_type'] == 'order_details') {
                # code...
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

        if(isset($input['unit']) && count($input['unit']) > 0){
            if($input['report_type'] == 'production_status')
            {
                $collection = collect($collection)->whereIn('unit', $input['unit']);
            }
        }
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
        if(isset($input['brand']) && count($input['brand']) > 0){
            if($input['report_type'] == 'style_details')
            {
                $collection = collect($collection)->whereIn('br_id', $input['brand']);
            }
        }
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
}
