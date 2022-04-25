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
            $input['unit'] = array_keys(unit_authorization_by_id()->toArray());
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
                $styles = collect(DB::table('mr_style as a')
                            ->select('a.stl_no as style','a.stl_year as year','b.se_name as season','d.b_name as buyer','a.gender',
                            'f.prd_type_name as product_type','g.br_name as brand','h.gmt_name as garment_type','a.stl_smv as smv','a.mr_buyer_b_id','a.stl_id','g.br_id')
                            ->join('mr_season as b','a.mr_season_se_id','=','b.se_id')
                            ->join('mr_buyer as d','a.mr_buyer_b_id','=','d.b_id')
                            ->join('mr_product_type as f','a.prd_type_id','=','f.prd_type_id')
                            ->join('mr_brand as g','a.mr_buyer_b_id','=','g.br_id')
                            ->join('mr_garment_type as h','a.gmt_id','=','h.gmt_id')
                            ->where('stl_status','=',0)
                            ->get())->all();
                $getData = $this->getFilterAll($input, $styles);

            }
            $input['columns'] = collect($input['columns'])->sortBy('sl');
            $result['data'] = $getData;
            $result['input'] = $input;
            $result['url_data'] = url("/hr/reports/employees-report?$urldata&export=excel");
            if(isset($input['export']) && $input['export'] == 'excel'){
                //
            }
        }catch (\Exception $e) {
            dd($e->getMessage());
            $result['type'] = 'error';
            $result['message'] = $e->getMessage();
        }
        return response()->json($result);
    }

    protected function getFilterAll($input, $dataRow)
    {
        $collection = collect($dataRow);
        if($input['report_type'] == 'style_details')
        {
            if(isset($input['buyer']) && count($input['buyer']) > 0){
                $collection = collect($collection)->whereIn('mr_buyer_b_id', $input['buyer']);
            }
            if(isset($input['style']) && count($input['style']) > 0){
                $collection = collect($collection)->where('stl_id', $input['style']);
            }
            if(isset($input['brand']) && count($input['brand']) > 0){
                $collection = collect($collection)->whereIn('br_id', $input['brand']);
            }
        }
        return $collection;
    }

    protected function st
}
