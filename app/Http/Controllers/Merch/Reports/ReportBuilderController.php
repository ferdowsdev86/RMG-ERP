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
        $year = $request->year ?? date('Y');
        $yearMonth = $request->year_month??date('Y-m');
        // $data['months'] = [];
        // for ($m=1; $m <= 12 ; $m++) { 
        //     $data['months'][] = ['value'=> $m,'name'=>date('M', mktime(0,0,0,$m))];
        // }
        $data['input'] = $request->all();
        $data['year'] = $year;
        $data['yearMonth'] = $yearMonth;
        $data['date'] = date('Y-m-d');
        $data['unitList']  = collect(unit_authorization_by_id())->pluck('hr_unit_short_name', 'hr_unit_id');
        $data['buyers']= DB::table('mr_buyer')->select('b_name')->get();
        $data['styles']= DB::table('mr_style')->select('stl_no')->get();
        $data['brands']= DB::table('mr_brand')->select('br_name')->get();
        // dd($data);
        return view('merch.reports.index', compact('data'));
    }

}
