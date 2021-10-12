<?php

namespace App\Http\Controllers\Hr\Reports;

use App\Exports\Hr\SalarySheetExport;
use App\Http\Controllers\Controller;
use App\Models\Hr\Benefits;
use App\Repository\Hr\EmployeeRepository;
use App\Repository\Hr\SalaryRepository;
use Maatwebsite\Excel\Facades\Excel;
use Carbon\Carbon;
use DB, DataTables;
use Illuminate\Http\Request;

class SalaryReportController extends Controller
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
        if(auth()->user()->hasRole('Buyer Mode')){
            return redirect('hrm/reports/monthly-salary');
        }
        $yearMonth = $request->year_month??date('Y-m');
        if(date('d') < 10){
            $yearMonth = date('Y-m', strtotime('-1 month'));
        }
    	$data['yearMonth'] = $yearMonth;
    	$data['months'] = monthly_navbar($data['yearMonth']);
        $data['salaryMax'] = Benefits::getSalaryRangeMax();
    	return view('hr.reports.salary.index', $data);
    }

    public function report(Request $request)
    {
        $getSalary = $this->processSalary($request);
    	$result = $this->salary->getSalaryReport($request, $getSalary);
        if(isset($request->export)){
            $filename = 'Salary Report - ';
            $filename .= '.xlsx';
            return Excel::download(new SalarySheetExport($result, 'report'), $filename);
        }
    	return view('hr.reports.salary.report', $result)->render();
    }

    public function processSalary($request)
    {
        $getSalary = $this->salary->getSalaryByMonth($request);
        if(count($getSalary) > 0){
            $getEmployee = collect($this->employee->getEmployeeByAssociateId(['associate_id', 'as_name', 'as_line_id', 'as_floor_id', 'as_oracle_code', 'as_doj', 'as_oracle_sl', 'temp_id', 'as_contact']))->keyBy('associate_id');
            $dataRow = $this->salary->getSalaryByFilter($request, $getSalary, $getEmployee);
            $getSalary = $this->employee->getEmployeeByFilter($request, $dataRow);
        }
        return $getSalary;
    }

    public function salaryDataTable(Request $request)
    {
        $data = $this->processSalary($request);
        $designation = designation_by_id();
        $department = department_by_id();
        $section = section_by_id();
        $subSection = subSection_by_id();
        $line = line_by_id();
        return Datatables::of($data)
            ->addIndexColumn()
            ->addColumn('pic', function($data){
                return 'q';
            })
            ->addColumn('associate_id', function($data) use ($request){
                $month = $request->year_month;
                $jobCard = url("hr/operation/job_card?associate=$data->as_id&month_year=$month");
                return '<a class="job_card" data-name="'.$data->as_name.'" data-associate="'.$data->as_id.'" data-month-year="'.$month.'" data-toggle="tooltip" data-placement="top" title="" data-original-title="Job Card">'.$data->as_id.'</a> <br> '.$data->as_oracle_code;
            })
            ->addColumn('as_name', function($data){
                return $data->as_name.'<br> - '.$data->as_contact;
            })
            ->addColumn('hr_designation_name', function($data) use ($designation){
                return $designation[$data->as_designation_id]['hr_designation_name']??'';
            })
            ->addColumn('hr_department_name', function($data) use ($department){
                return $department[$data->as_department_id]['hr_department_name']??'';
            })
            ->addColumn('hr_section_name', function($data) use ($section){
                return $section[$data->as_section_id]['hr_section_name']??'';
            })
            // ->addColumn('hr_subsection_name', function($data) use ($subSection){
            //     return $subSection[$data->as_subsection_id]['hr_subsec_name']??'';
            // })
            ->addColumn('hr_line_name', function($data) use ($line){
                return $line[$data->as_line_id]['hr_line_name']??'';
            })
            ->addColumn('ot_status', function($data){
                return $data->ot_status == 1?'OT':'Non-OT';
            })
            ->addColumn('ot_hour', function($data){
                return numberToTimeClockFormat($data->ot_hour);
            })
            ->addColumn('total_day', function($data){
                return ($data->present + $data->holiday + $data->leave);
            })
            ->rawColumns(['DT_RowIndex', 'pic', 'associate_id', 'as_name', 'hr_designation_name', 'hr_department_name','hr_line_name', 'ot_status', 'present', 'absent', 'leave', 'holiday', 'ot_hour', 'total_day'])
            ->make(true);
    }

    public function bankSheetReport(Request $request)
    {
        $result['getEmployee'] = $this->processSalary($request);
        $result['input']       = $request->all();
        $result['unit']        = unit_by_id();
        $result['location']    = location_by_id();
        $result['line']        = line_by_id();
        $result['floor']       = floor_by_id();
        $result['department']  = department_by_id();
        $result['designation'] = designation_by_id();
        $result['section']     = section_by_id();
        $result['subSection']  = subSection_by_id();
        $result['area']        = area_by_id();
        $result['routing']     = bank_routing();
        if(isset($request->export)){
            $filename = 'Salary Report - ';
            $filename .= '.xlsx';
            return Excel::download(new SalarySheetExport($result, 'bank-report'), $filename);
        }
        return view('hr.payroll.bank_part.reports', $result)->render();
    }

    public function disburseSheet(Request $request)
    {
        try {
            $getSalary = $this->processSalary($request);
            $getSalary = collect($getSalary)->sortBy('serial');

            $getEmpIds = collect($getSalary)->pluck('as_id');
            $per_page = $request->perpage??6;
            $com['salaryList'] = collect($getSalary)
                            ->groupBy('as_unit_id',true)
                            ->map(function($q) use ($per_page){
                                return collect($q)->groupBy('as_location',true)
                                ->map(function($p) use ($per_page) {
                                    return collect($p)->chunk($per_page);
                                });
                            })
                            ->all();
            $com['sum'] = $this->salary->makeSummarySalary($getSalary);

            // employee bangla name
            $com['empBangla'] = DB::table('hr_employee_bengali')
            ->whereIn('hr_bn_associate_id', $getEmpIds)
            ->pluck('hr_bn_associate_name', 'hr_bn_associate_id');

            // salary adjust
            $com['salaryAddDeduct'] = DB::table('hr_salary_add_deduct')
                ->where('year', date('Y', strtotime($request->year_month)))
                ->where('month', date('m', strtotime($request->year_month)))
                ->get()->keyBy('associate_id')->toArray();

            $firstDateMonth = date('Y-m-d', strtotime($request->year_month.'-01'));
            $lastDateMonth = date('Y-m-t', strtotime($firstDateMonth));

            $com['salaryIncrement'] = DB::table('hr_increment')
                ->select('associate_id','increment_amount')
                ->where('effective_date','>=',$firstDateMonth)
                ->where('effective_date','<=', $lastDateMonth)
                ->get()->keyBy('associate_id')->toArray();

            // salary adjustment 
            $com['salaryAdjust'] = DB::table('hr_salary_adjust_master AS m')
            ->select(DB::raw("concat(IFNULL(d.date, ''),' ',IFNULL(d.comment, '')) as data"),'m.associate_id','d.*')
            ->where('m.month', date('m', strtotime($request->year_month)))
            ->where('m.year', date('Y', strtotime($request->year_month)))
            ->leftjoin('hr_salary_adjust_details AS d', 'm.id', 'd.salary_adjust_master_id')
            ->get()
            ->groupBy('associate_id', true)
            ->map(function($q){
                return collect($q)->groupBy('type')
                    ->map(function($p){
                        $s = (object) array();
                        $s->sum = collect($p)->sum('amount');
                        $s->days = implode(',', collect($p)->pluck('data')->toArray());
                        return $s;
                    });
            });

            $com['input']       = $request->all();
            $com['unit']        = unit_by_id();
            $com['location']    = location_by_id();
            $com['line']        = line_by_id();
            $com['floor']       = floor_by_id();
            $com['department']  = department_by_id();
            $com['designation'] = designation_by_id();
            $com['section']     = section_by_id();
            $com['subSection']  = subSection_by_id();
            $com['area']        = area_by_id();

            if(isset($request->sheet) && $request->sheet == '1'){
                $view = view('hr.operation.salary.payslip', $com)->render();
            }else{
                $view = view('hr.operation.salary.disbursed', $com)->render();
            }
            return response(['view' => $view]);
        } catch (\Exception $e) {
            return $e->getMessage();
            return 'error';
        }
    }

    public function previewSalary(Request $request)
    {
        $employee = get_employee_by_id($request->associate_id);
        $voucher = '';
        $exp = explode("-",$request->salary_date);
        $salary = DB::table('hr_monthly_salary')
            ->where('as_id', $employee->associate_id)
            ->where('year', $exp[0])
            ->where('month', $exp[1])
            ->first();

        if($salary){
            $voucher = view('hr.common.partial_salary_sheet', compact('salary','employee'))->render();
        }else{
            $voucher = '<p class="text-center">No partial salary found!</p>';
        }
        return $voucher;
    }

    public function salaryAudit(Request $request)
    {
        
        $getSalary = $this->processSalary($request);
        dd($getSalary);
        $result = $this->salary->getSalaryReport($request, $getSalary);
        if(isset($request->export)){
            $filename = 'Salary Report - ';
            $filename .= '.xlsx';
            return Excel::download(new SalarySheetExport($result, 'report'), $filename);
        }
        return view('hr.reports.salary.report', $result)->render();
    }

    // summery
    public function summeryIndex(Request $request)
    {
        $yearMonth = $request->year_month??date('Y-m');
        if(date('d') < 10){
            $yearMonth = date('Y-m', strtotime('-1 month'));
        }
        $data['yearMonth'] = $yearMonth;
        $data['months'] = monthly_navbar($data['yearMonth']);
        $data['salaryMax'] = Benefits::getSalaryRangeMax();
        return view('hr.reports.salary_summery.index', $data);
    }

    public function summeryReport(Request $request)
    {
        $getSalary = $this->salary->getSalaryByMonth($request);
        if(count($getSalary) > 0){
            $getEmployee = collect($this->employee->getEmployeeByAssociateId(['associate_id', 'as_name', 'as_line_id', 'as_floor_id', 'as_oracle_code', 'as_doj', 'as_oracle_sl', 'temp_id', 'as_contact']))->keyBy('associate_id');
            $dataRow = $this->salary->getSalaryByFilter($request, $getSalary, $getEmployee);
            $getSalary = $this->employee->getEmployeeByFilterAll($request, $dataRow);
        }
        $result = $this->salary->getSalaryReport($request, $getSalary);
        if(isset($request->export)){
            $filename = 'Salary Report - ';
            $filename .= '.xlsx';
            return Excel::download(new SalarySheetExport($result, 'summery_report'), $filename);
        }
        return view('hr.reports.salary_summery.report', $result)->render();
    }
}
