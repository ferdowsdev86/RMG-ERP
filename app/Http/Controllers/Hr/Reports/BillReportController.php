<?php

namespace App\Http\Controllers\Hr\Reports;

use App\Exports\Hr\BillExport;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\Controllers\Controller;
use App\Models\Hr\Benefits;
use App\Repository\Hr\BillAnnounceRepository;
use App\Repository\Hr\EmployeeRepository;
use Illuminate\Http\Request;

class BillReportController extends Controller
{
    protected $bill;
    protected $employee;
    public function __construct(BillAnnounceRepository $bill, EmployeeRepository $employee)
    {
        ini_set('zlib.output_compression', 1);
        $this->bill = $bill;
        $this->employee = $employee;
    }
    public function index()
    {
        $data['yearMonth'] = $request->year_month??date('Y-m');
        $data['form_date'] = $request->form_date??date('Y-m-01');
        $data['to_date'] = $request->to_date??date('Y-m-d', strtotime('-1 day'));
        $data['months'] = monthly_navbar($data['yearMonth']);
        $data['salaryMax'] = Benefits::getSalaryRangeMax();
        $data['billType'] = bill_type_by_id();
        return view('hr.reports.bill.index', $data);
    }

    public function report(Request $request)
    {
        if($request->date_type == 'month'){
            $request->from_date = date('Y-m-01', strtotime($request->month_year));
            $request->to_date = date('Y-m-t', strtotime($request->month_year));
        }
        $getBill = $this->bill->getBillGroupByEmpId($request);

        if(count($getBill) > 0){
            $getEmployee = collect($this->employee->getEmployeeByAssociateId(['as_id','associate_id', 'as_name', 'as_line_id', 'as_floor_id', 'as_oracle_code', 'as_doj', 'as_section_id', 'as_subsection_id', 'as_unit_id', 'as_location', 'as_department_id', 'as_designation_id', 'as_ot']))->keyBy('as_id');
            $dataRow = $this->bill->getBillByFilter($request, $getBill, $getEmployee);
            // unit location permission
            $dataRow = collect($dataRow)->whereIn('as_unit_id', auth()->user()->unit_permissions())
            ->whereIn('as_location', auth()->user()->location_permissions());
            // basic filter
            $getBill = $this->employee->getEmployeeByFilter($request, $dataRow);
            // dd($getBill);
        }
        $result = $this->bill->getBillSummerReport($request, $getBill);

        if(isset($request->export)){
            $filename = 'Bill Report - ';
            $filename .= '.xlsx';
            return Excel::download(new BillExport($result, [], 'report'), $filename);
        }
        return view('hr.reports.bill.report', $result)->render();
    }
}
