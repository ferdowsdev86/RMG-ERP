<?php

namespace App\Http\Controllers\Hr\Reports;
use App\Helpers\Custom;
use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\Hr\Area;
use App\Models\Hr\Benefits;
use App\Models\Hr\Department;
use App\Models\Hr\Floor;
use App\Models\Hr\HrMonthlySalary;
use App\Models\Hr\Location;
use App\Models\Hr\SalaryAdjustMaster;
use App\Models\Hr\Section;
use App\Models\Hr\Subsection;
use App\Models\Hr\Unit;
use App\Models\Hr\YearlyHolyDay;
use Attendance2;
use Attendance;
use Carbon\Carbon;
use DB, auth;
use Illuminate\Http\Request;

class EOTReportController extends Controller
{
    //
    public function index()
    {
        if(auth()->user()->hasRole('Buyer Mode')){
            return redirect('hrm/operation/salary-sheet');
        }

        try {
            $data['unitList']      = collect(unit_by_id())->pluck('hr_unit_name', 'hr_unit_id');
            $data['locationList']  = collect(location_by_id())->pluck('hr_location_name', 'hr_location_id');
            $data['areaList']      = collect(area_by_id())->pluck('hr_area_name', 'hr_area_id');
            $data['salaryMin']     = 0;
            $data['salaryMax']     = Benefits::getSalaryRangeMax();
            $data['getYear']       = HrMonthlySalary::select('year')->distinct('year')->orderBy('year', 'desc')->pluck('year');
            return view('hr.operation.salary.index', $data);
        } catch(\Exception $e) {
            return back()->with($e->getMessage());
        }
    }
}
