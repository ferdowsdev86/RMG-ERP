<?php

namespace App\Http\Controllers\Hr\Reports;

use App\Http\Controllers\Controller;
use App\Models\Hr\HrMonthlySalary;
use Illuminate\Http\Request;
use DB;

class CrossAnalysisController extends Controller
{
    public function index()
    {
        return view('hr.reports.cross_analysis.index');
    }

    public function report(Request $request)
    {
        $input = $request->all();
        try {
            $data['input'] = $input;
            $query = HrMonthlySalary::
                    select(DB::raw("CONCAT(year,'-',month) AS yearmonth"), 'hr_as_basic_info.'.$input['type'], DB::raw("SUM(gross) AS totalSalary"), DB::raw("COUNT(*) AS empCount"), DB::raw('COUNT(CASE WHEN emp_status = 2 THEN emp_status END) AS resignemp, COUNT(CASE WHEN emp_status = 5 THEN emp_status END) AS leftemp'))
                    ->join('hr_as_basic_info', 'hr_monthly_salary.as_id', 'hr_as_basic_info.associate_id')
                    ->whereIn('hr_as_basic_info.'.$input['type'], $input['category_data'])
                    ->whereBetween(DB::raw("CONCAT(year,'-',month)"), [date('Y-m', strtotime($input['month_from'])), date('Y-m', strtotime($input['month_to']))]);
                if($input['otnonot'] != ''){
                    $query->where('hr_as_basic_info.as_ot', $input['otnonot']);
                }
            $data['getSalary'] = $query->orderBy('yearmonth', 'asc')
                    ->groupBy('yearmonth', $input['type'])
                    ->get();

            $data['unit'] = unit_by_id();
            $data['location'] = location_by_id();
            $data['department'] = department_by_id();
            $data['section'] = section_by_id();
            $data['subSection'] = subSection_by_id();
            $data['designation'] = designation_by_id();
            return view('hr.reports.cross_analysis.report', $data);
        } catch (\Exception $e) {
            return 'error';
        }
    }
}
