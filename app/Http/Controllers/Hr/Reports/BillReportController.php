<?php

namespace App\Http\Controllers\Hr\Reports;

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
        return view('hr.reports.bill.index', $data);
    }

    public function report(Request $request)
    {
        if($request->date_type == 'month'){
            $request->from_date = date('Y-m-01', strtotime($request->month_year));
            $request->to_date = date('Y-m-t', strtotime($request->month_year));
        }

        $getBill = $this->bill->getBillByRange($request);
        return $getBill;
        // if(count($getbill) > 0){
        //     $getEmployee = collect($this->employee->getEmployeeByAssociateId(['associate_id', 'as_name', 'as_line_id', 'as_floor_id', 'as_oracle_code', 'as_doj']))->keyBy('associate_id');
        //     $dataRow = $this->bill->getSalaryByFilter($request, $getbill, $getEmployee);
        //     $getbill = $this->employee->getEmployeeByFilter($request, $dataRow);
        // }
        // $result = $this->bill->getBillReport($request, $getBill);
        // if(isset($request->export)){
        //     $filename = 'Bill Report - ';
        //     $filename .= '.xlsx';
        //     return Excel::download(new SalarySheetExport($result, 'report'), $filename);
        // }
        // return view('hr.reports.bill.report', $result)->render();
        return $request->to_date;
    }
}
