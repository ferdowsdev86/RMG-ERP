<?php

namespace App\Http\Controllers\Hr\Reports;

use App\Exports\Hr\DailyReportExport;
use App\Exports\Hr\SummaryExport;
use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\Hr\Area;
use App\Models\Hr\Attendace;
use App\Models\Hr\Location;
use App\Models\Hr\Section;
use App\Models\Hr\Subsection;
use App\Models\Hr\Unit;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use DB, PDF;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class SummaryReportController extends Controller
{
	public function index(Request $request)
	{
		$unitList  = Unit::where('hr_unit_status', '1')
            ->whereIn('hr_unit_id', auth()->user()->unit_permissions())
            ->orderBy('hr_unit_name', 'desc')
            ->pluck('hr_unit_name', 'hr_unit_id');
        $locationList  = Location::where('hr_location_status', '1')
            ->whereIn('hr_location_id', auth()->user()->location_permissions())
            ->orderBy('hr_location_name', 'desc')
            ->pluck('hr_location_name', 'hr_location_id');
        $areaList  = DB::table('hr_area')->where('hr_area_status', '1')->pluck('hr_area_name', 'hr_area_id');

        $reportType = [
            'ot'=>'OT', 
            'ot_analysis'=>'OT Analysis', 
            'working_hour' => 'Working Hour',
            'ot_levis' => 'OT (Ls format)',
        ];
        
        if(!auth()->user()->hasRole('Buyer Mode')){
            $reportType['hourly_ot_lnf'] = 'LNF (Hourly OT)';
            $reportType['hourly_ot'] = 'Hourly OT Report';
            $reportType['leave'] = 'Leave';
            $reportType['left_resign'] = 'Left & Resign';
            $reportType['recruitment'] = 'Recruitment';
            $reportType['absentreason'] = 'Habitual Absent List';
            $reportType['latewarning'] = 'late warning Letter';
            $reportType['linechangedaily'] = 'Current Line Wise Manpower';
        }
        
        $signatory_name= DB::table('hr_signatory_name')
        ->whereIn('hr_unit_id', auth()->user()->unit_permissions())
        ->orderBy('as_name','asc')
        ->pluck('as_name', 'as_id');

        // dd($signatory_name,$unitList);

        return view('hr/reports/summary/index', compact('unitList','areaList','locationList','reportType','signatory_name'));
	}

    public function attendanceReport(Request $request)
    {
        $input = $request->all();
        try {
            
            ini_set('zlib.output_compression', 1);
            
            $input['area']       = isset($request['area'])?$request['area']:'';
            $input['location']       = isset($request['location'])?$request['location']:'';
            $input['otnonot']    = isset($request['otnonot'])?$request['otnonot']:'';
            $input['department'] = isset($request['department'])?$request['department']:'';
            $input['line_id']    = isset($request['line_id'])?$request['line_id']:'';
            $input['floor_id']   = isset($request['floor_id'])?$request['floor_id']:'';
            $input['section']    = isset($request['section'])?$request['section']:'';
            $input['subSection'] = isset($request['subSection'])?$request['subSection']:'';

            $format = $request['report_group']??'';

            if($input['report_type'] == 'leave'){
                return $this->getLeaveSummary($request, $input);
            }
            // OT report
            if($input['report_type'] == 'ot_analysis'){
                return $this->getOtAnalysisReport($request, $input);
            }

            $unit = unit_by_id();
            $location = location_by_id();
            $line = line_by_id();
            $floor = floor_by_id();
            $department = department_by_id();
            $designation = designation_by_id();
            $section = section_by_id();
            $subSection = subSection_by_id();
            $area = area_by_id();

            $getEmployee = array();
            $data = array();
            $format = $request['report_group'];
            $uniqueGroups = ['all'];
            $totalValue = 0;

            // employee basic sql binding
            $employeeData = DB::table('hr_as_basic_info');
            $employeeData_sql = $employeeData->toSql();

            // extra OT sql binding
            $extraOtData = DB::table('hr_att_special');
            $extraOtData_sql = $extraOtData->toSql();

            // unit
            if($input['unit'] == 145){
                $units = [1,4,5];
            }else{
                $units = [$input['unit']];
            }
            // shift
            if($input['report_type'] == 'working_hour'){
                $shiftData = DB::table('hr_shift')->whereIn('hr_shift_unit_id', $units);
                $shiftDataSql = $shiftData->toSql();
            }

            $tableName = get_att_table($request['unit']).' AS a';
            if(!empty($input['from_date'])) {
                $month = date('m', strtotime($input['from_date']));
                $year = date('Y', strtotime($input['from_date']));
                
                $checkModifyAtt = DB::table('hr_salary_modify_log as sml')
                    ->join('salary_audit as sa', function ($join) {
                        $join->on('sml.unit_id', '=', 'sa.unit_id')
                             ->on('sml.s_month', '=', 'sa.month')
                             ->on('sml.s_year', '=', 'sa.year');
                    })
                    ->where('sml.unit_id', $request['unit'])
                    ->where('sml.s_month', $month)
                    ->where('sml.s_year', $year)
                    ->where('sml.status', 2)
                    ->exists();
                if($checkModifyAtt) {
                    $tableName = 'hr_att_modification AS a';
                }
            }

            if($input['report_type'] == 'ot' || $input['report_type'] == 'working_hour' || $input['report_type'] == 'late' || $input['report_type'] == 'ot_levis'){
                if(auth()->user()->hasRole('Buyer Mode')){
                    $buyer = DB::table('hr_buyer_template')->select('table_alias')->where('table_alias', auth()->user()->name)->first();

                    $attData = DB::table('hr_buyer_att_'.$buyer->table_alias.' AS a')
                        ->where('a.in_date','>=', $input['from_date'])
                        ->where('a.in_date','<=', $input['to_date'])
                        ->where('a.att_status', 'p');
                }else{
                    $attData = DB::table($tableName)
                        ->where('a.in_date','>=', $input['from_date'])
                        ->where('a.in_date','<=', $input['to_date']);
                }
                
            }else if($input['report_type'] == 'left_resign'){

                $attData = DB::table('hr_as_basic_info AS emp')
                            ->whereIn('emp.as_status', [2,5])
                            ->where('emp.as_status_date','>=', $input['from_date'])
                            ->where('emp.as_status_date','<=', $input['to_date']);

            }else if($input['report_type'] == 'recruitment'){

                $attData = DB::table('hr_as_basic_info AS emp')
                            ->where('emp.as_doj','>=', $input['from_date'])
                            ->where('emp.as_doj','<=', $input['to_date']);
                            if(isset($request['as_status'])){
                                $attData->where('emp.as_status', 1);
                            }

            }else if($input['report_type'] == 'absent'){
                $attData = DB::table('hr_absent AS a')
                ->where('a.date', $request['date']);
            }else if($input['report_type'] == 'leave'){
                $attData = DB::table('hr_leave AS l')
                ->whereRaw('? between leave_from and leave_to', [$request['date']])
                ->where('l.leave_status',1);
            }

            // employee check
            if($input['report_format'] == 0 && !empty($input['employee'])){
                $attData->where('emp.associate_id', 'LIKE', '%'.$input['employee'] .'%');
            }
            $attData->whereIn('emp.as_unit_id', auth()->user()->unit_permissions())
            ->whereIn('emp.as_location', auth()->user()->location_permissions())
            ->when(!empty($input['unit']), function ($query) use($input){
                if($input['unit'] == 145){
                    return $query->whereIn('emp.as_unit_id',[1, 4, 5]);
                }else{
                    return $query->where('emp.as_unit_id',$input['unit']);
                }
            })
            ->when(!empty($input['location']), function ($query) use($input){
               return $query->where('emp.as_location',$input['location']);
            })
            ->when(!empty($input['area']), function ($query) use($input){
               return $query->where('emp.as_area_id',$input['area']);
            })
            ->when(!empty($input['department']), function ($query) use($input){
               return $query->where('emp.as_department_id',$input['department']);
            })
            ->when(!empty($input['line_id']), function ($query) use($input){
               return $query->where('emp.as_line_id', $input['line_id']);
            })
            ->when(!empty($input['floor_id']), function ($query) use($input){
               return $query->where('emp.as_floor_id',$input['floor_id']);
            })
            ->when($request['otnonot']!=null, function ($query) use($input){
               return $query->where('emp.as_ot',$input['otnonot']);
            })
            ->when(!empty($input['section']), function ($query) use($input){
               return $query->where('emp.as_section_id', $input['section']);
            })
            ->when(!empty($input['subSection']), function ($query) use($input){
               return $query->where('emp.as_subsection_id', $input['subSection']);
            })
            ->when(!empty($input['selected']), function ($query) use($input){
                if($input['selected'] == 'null'){
                    return $query->whereNull('emp.'.$input['report_group']);
                }else{
                    return $query->where('emp.'.$input['report_group'], $input['selected']);
                }
            });

            // if non basic table then join basic

            if($input['report_type'] == 'ot' || $input['report_type'] == 'working_hour' || $input['report_type'] == 'ot_levis'){
                $attData->leftjoin(DB::raw('(' . $employeeData_sql. ') AS emp'), function($join) use ($employeeData) {
                    $join->on('a.as_id', '=', 'emp.as_id')->addBinding($employeeData->getBindings());
                });
            }

            if($input['report_group'] == 'ot_hour'){
                $groupBy = 'a.'.$input['report_group'];
                $attData->orderBy('a.ot_hour','desc');
            }else{
                $groupBy = 'emp.'.$input['report_group'];
            }

            if($input['report_type'] == 'ot'){
                
                $attData->where('emp.as_ot', 1);
                $attData->leftJoin('hr_benefits AS bn', 'bn.ben_as_id', 'emp.associate_id');
                if($input['report_format'] == 1 && $input['report_group'] != null){

                    $attData->select($groupBy, DB::raw('count( distinct emp.as_id) as total'), DB::raw('sum(ot_hour) as groupOt'), DB::raw('sum(a.ot_hour*(bn.ben_basic/104)) as ot_amount'))->groupBy($groupBy);
                    // $alldata = $attData->get();
                    // $totalOtHour =  array_sum(array_column($alldata->toArray(),'groupOt'));
                    // $totalOtAmount =  array_sum(array_column($alldata->toArray(),'ot_amount'));
                }else{
                    $attData->select('emp.as_id', 'emp.as_gender', 'emp.as_unit_id', 'emp.as_shift_id', 'emp.as_oracle_code', 'emp.associate_id', 'emp.as_line_id', 'emp.as_designation_id', 'emp.as_department_id', 'emp.as_floor_id', 'emp.as_pic', 'emp.as_name', 'emp.as_contact', 'emp.as_section_id','emp.as_subsection_id', DB::raw('sum(a.ot_hour) as ot_hour'), DB::raw('sum(a.ot_hour*(bn.ben_basic/104)) as ot_amount'),DB::raw('count(  a.in_date) as days'))->orderBy('a.ot_hour','desc')->groupBy('emp.as_id');
                    // $alldata = $attData->get();
                    // $totalOtHour = array_sum(array_column($alldata->toArray(),'ot_hour'));
                    // $totalOtAmount =  array_sum(array_column($alldata->toArray(),'ot_amount'));
                    
                }
                
                // $totalValue = numberToTimeClockFormat($totalOtHour);

            }else if($input['report_type'] == 'ot_levis'){
                $attData->leftjoin(DB::raw('(' . $extraOtData_sql. ') AS sp'), function($join) use ($extraOtData) {
                    $join->on('a.as_id', '=', 'sp.as_id')
                    ->on('a.in_date', 'sp.in_date')
                    ->addBinding($extraOtData->getBindings());
                });
                $attData->select('emp.as_id', 'emp.as_gender', 'emp.as_unit_id', 'emp.as_shift_id', 'emp.as_oracle_code', 'emp.associate_id', 'emp.as_line_id', 'emp.as_designation_id', 'emp.as_department_id', 'emp.as_floor_id', 'emp.as_pic', 'emp.as_name', 'emp.as_contact', 'emp.as_section_id','emp.as_subsection_id', 
                    // DB::raw('sum(a.ot_hour) as ot_hour'), 
                    DB::raw('SUM(
                        CASE WHEN sp.ot_hour IS NOT NULL AND sp.ot_hour > 0 THEN sp.ot_hour ELSE 0 END 
                        + a.ot_hour
                    ) AS ot_hour'),
                    DB::raw('count(a.in_date) as days'),
                    DB::raw('
                        CASE
                            WHEN SUM(
                                CASE WHEN sp.ot_hour IS NOT NULL AND sp.ot_hour > 0 THEN sp.ot_hour ELSE 0 END 
                                + a.ot_hour
                            ) > 100 THEN "100"
                            WHEN SUM(
                                CASE WHEN sp.ot_hour IS NOT NULL AND sp.ot_hour > 0 THEN sp.ot_hour ELSE 0 END 
                                + a.ot_hour
                            ) >= 91 THEN "91-100"
                            WHEN SUM(
                                CASE WHEN sp.ot_hour IS NOT NULL AND sp.ot_hour > 0 THEN sp.ot_hour ELSE 0 END 
                                + a.ot_hour
                            ) >= 81 THEN "81-90"
                            WHEN SUM(
                                CASE WHEN sp.ot_hour IS NOT NULL AND sp.ot_hour > 0 THEN sp.ot_hour ELSE 0 END 
                                + a.ot_hour
                            ) >= 71 THEN "71-80"
                            WHEN SUM(
                                CASE WHEN sp.ot_hour IS NOT NULL AND sp.ot_hour > 0 THEN sp.ot_hour ELSE 0 END 
                                + a.ot_hour
                            ) >= 61 THEN "61-70"
                            WHEN SUM(
                                CASE WHEN sp.ot_hour IS NOT NULL AND sp.ot_hour > 0 THEN sp.ot_hour ELSE 0 END 
                                + a.ot_hour
                            ) >= 53 THEN "53-60"
                            WHEN SUM(
                                CASE WHEN sp.ot_hour IS NOT NULL AND sp.ot_hour > 0 THEN sp.ot_hour ELSE 0 END 
                                + a.ot_hour
                            ) >= 0 THEN "0-52"
                        END AS r'
                    )
                )->orderBy('a.ot_hour','desc')
                ->where('emp.as_ot',1)
                ->groupBy('emp.as_id');

                $data = $attData->get();
                
                if(isset($request['filter']) && $request['filter'] != null){
                    $data = $data->filter(function ($item) use ($request) {
                        return $item->r == $request['filter'];
                    });
                }

                $totalEmployees = count($data);
                    
                $uniqueGroups = $data->groupBy($input['report_group'], true);

                return view('hr.reports.summary.ot_levis_52', compact('uniqueGroups', 'format', 'input', 'unit', 'location', 'line', 'floor', 'department', 'designation', 'section', 'subSection', 'area','totalEmployees'));

            }else if($input['report_type'] == 'working_hour'){
                // $attData->leftjoin(DB::raw('(' . $shiftDataSql. ') AS s'), function($join) use ($shiftData) {
                //     $join->on('a.hr_shift_code', '=', 's.hr_shift_code')->addBinding($shiftData->getBindings());
                // });
                // $attData->whereNotNull('a.out_time');
                if($input['report_format'] == 1 && $input['report_group'] != null){
                    
                    $attData->select($groupBy, DB::raw('count( distinct emp.as_id) as total'), DB::raw('sum((TIMESTAMPDIFF(minute, in_time, out_time) - break_minute)) as groupHourDuration'))->groupBy($groupBy);
                    
                    $totalWorkingMinute =  array_sum(array_column($attData->get()->toArray(),'groupHourDuration'));
                }else{
                    $attData->select('emp.as_id', 'emp.as_gender', 'emp.as_shift_id', 'emp.as_oracle_code', 'emp.associate_id', 'emp.as_line_id', 'emp.as_unit_id','emp.as_designation_id', 'emp.as_department_id', 'emp.as_floor_id', 'emp.as_pic', 'emp.as_name', 'emp.as_contact', 'emp.as_section_id','emp.as_subsection_id', DB::raw('sum(a.ot_hour) as ot_hour'),DB::raw('count(  a.in_date) as days'))->groupBy('a.as_id');
                    $attData->addSelect(DB::raw('sum((TIMESTAMPDIFF(minute, in_time, out_time) - break_minute)) as hourDuration'));
                    $totalWorkingMinute =  array_sum(array_column($attData->get()->toArray(),'hourDuration'));
                    
                }

                $hours = $totalWorkingMinute == 0?0:floor($totalWorkingMinute / 60);
                $minutes = $totalWorkingMinute == 0?0:($totalWorkingMinute % 60);
                $totalValue = sprintf('%02d Hours, %02d Minutes', $hours, $minutes);
            }else if($input['report_type'] == 'left_resign'){
                if($input['report_format'] == 1 && $input['report_group'] != null){
                    
                    $attData->select(
                        'emp.'.$input['report_group'], 
                        DB::raw('count(*) as total'),
                        DB::raw("COUNT(CASE WHEN as_status = '5' THEN as_status END) AS lefts,
                            COUNT(CASE WHEN as_status = '2' THEN as_status END) AS resigns
                        ")
                    )
                    ->groupBy('emp.'.$input['report_group']);
                    
                }
            }else if($input['report_type'] == 'recruitment'){
                    
                $attData->select(
                    'emp.as_id', 'emp.as_gender', 'emp.as_unit_id', 'emp.as_shift_id', 'emp.as_oracle_code', 'emp.associate_id', 'emp.as_line_id', 'emp.as_designation_id', 'emp.as_department_id', 'emp.as_floor_id', 'emp.as_pic', 'emp.as_name', 'emp.as_contact', 'emp.as_section_id','emp.as_subsection_id','emp.as_status','emp.as_doj','emp.as_ot'
                );
                $getEmployee = $attData->get();

                
                $totalEmployees = count($getEmployee);
                
                if($input['report_group'] != null){
                    $uniqueGroups = collect($getEmployee)
                    ->groupBy($input['report_group'], true);
                }
                if($input['report_format'] == 1 && $input['report_group'] != null && count($getEmployee) > 0){
                
                    $uniqueGroups = $uniqueGroups
                        ->map(function($q) use($input){
                        $p = (object)[];
                        $p->active = collect($q)
                                        ->where('as_status',1)
                                        ->count();
                        $p->left = collect($q)
                                    ->whereIn('as_status',[2,3,4,5,6,7,8])
                                    ->count();

                        return $p;

                    })->all();
                
                }

                return view('hr.reports.summary.recruitment', compact('uniqueGroups', 'format', 'getEmployee', 'input', 'totalEmployees', 'unit', 'location', 'line', 'floor', 'department', 'designation', 'section', 'subSection', 'area'));
            }

            if($input['report_group'] == 'as_section_id' || $input['report_group'] == 'as_subsection_id'){
                $attData->orderBy('emp.as_department_id', 'asc');
            }else if($input['report_group'] == 'as_line_id'){
                $attData->orderBy('emp.as_unit_id', 'asc');
            }else{
                $attData->orderBy($groupBy, 'asc');
            }

           if($input['report_group'] == 'as_subsection_id'){
                $attData->orderBy('emp.as_section_id', 'asc');
            } 

            $getEmployee = $attData->get();

            if($format != null && count($getEmployee) > 0 && $input['report_format'] == 0){
                $uniqueGroups = collect($getEmployee)->groupBy($request['report_group'],true);
                
            }

            if($input['report_type'] == 'ot'){
                if($input['report_format'] == 1 && $input['report_group'] != null){
                    $totalOtHour =  array_sum(array_column($getEmployee->toArray(),'groupOt'));
                }else{
                    $totalOtHour = array_sum(array_column($getEmployee->toArray(),'ot_hour'));
                }
                $totalOtAmount =  array_sum(array_column($getEmployee->toArray(),'ot_amount'));
                $totalValue = numberToTimeClockFormat($totalOtHour);
            }
            
            if($input['report_format'] == 1 && $input['report_group'] != null){
                $totalEmployees = array_sum(array_column($getEmployee->toArray(),'total'));
            }else{
                $totalEmployees = count($getEmployee);
            }

            if($input['report_type'] == 'working_hour'){
                $avgMin = $totalWorkingMinute == 0?0:$totalWorkingMinute / $totalEmployees;
                $aHours = $avgMin == 0?0:floor($avgMin / 60);
                $aMinutes = $avgMin == 0?0:($avgMin % 60);
                $totalAvgHour = sprintf('%02d Hours, %02d Minutes', $aHours, $aMinutes);
            }
           
            if($input['report_type'] == 'ot'){
                return view('hr.reports.summary.ot_summary', compact('uniqueGroups', 'format', 'getEmployee', 'input', 'totalEmployees','totalValue', 'unit', 'location', 'line', 'floor', 'department', 'designation', 'section', 'subSection', 'area','totalOtAmount'));
            }else if($input['report_type'] == 'working_hour'){
                return view('hr.reports.summary.working_hour_summary', compact('uniqueGroups', 'format', 'getEmployee', 'input', 'totalEmployees', 'totalValue', 'totalAvgHour', 'unit', 'location', 'line', 'floor', 'department', 'designation', 'section', 'subSection', 'area'));
            }else if($input['report_type'] == 'left_resign'){
                return view('hr.reports.summary.left_resign', compact('uniqueGroups', 'format', 'getEmployee', 'input', 'totalEmployees', 'unit', 'location', 'line', 'floor', 'department', 'designation', 'section', 'subSection', 'area'));
            }
        } catch (\Exception $e) {
            $bug = $e->getMessage();
            return $bug;
            return 'error';
        }
    }

    public function getLeaveSummary($request, $input)
    {
        $unit = unit_by_id();
        $location = location_by_id();
        $line = line_by_id();
        $floor = floor_by_id();
        $department = department_by_id();
        $designation = designation_by_id();
        $section = section_by_id();
        $subSection = subSection_by_id();
        $area = area_by_id();

        $from = $input['from_date']; $to = $input['to_date'];
        DB::statement("SET @from='".$from."', @to='".$to."'");
        $data =  DB::table('hr_leave as l')
            ->select(
                'b.as_id', 'b.as_gender', 'b.as_unit_id', 'b.as_shift_id', 'b.as_oracle_code', 'b.associate_id', 'b.as_line_id', 'b.as_designation_id', 'b.as_department_id', 'b.as_floor_id', 'b.as_pic', 'b.as_name', 'b.as_contact', 'b.as_section_id','b.as_subsection_id','l.leave_type',
                DB::raw('
                    SUM((CASE 
                        WHEN (l.leave_from <= @from &&  l.leave_to <= @to) 
                            THEN  DATEDIFF(l.leave_to, @from)+1
                        WHEN (leave_from <= @from && leave_to >= @to) 
                            THEN DATEDIFF(@to, @from)+1
                        WHEN (l.leave_from >= @from && l.leave_to >= @to) 
                            THEN DATEDIFF(@to, l.leave_from)+1
                        ELSE
                            DATEDIFF(l.leave_to, l.leave_from)+1
                    END)) AS days'
                )
            )
            ->leftjoin('hr_as_basic_info as b','b.associate_id','l.leave_ass_id')
            ->where('l.leave_to','>=',$input['from_date'])
            ->where('l.leave_from','<=',$input['to_date'])
            ->where('l.leave_status',1)
            ->where('l.leave_type','!=','Maternity');
            if($input['report_format'] == 0 && !empty($input['employee'])){
                $data->where('associate_id', 'LIKE', '%'.$input['employee'] .'%');
            }
        $data = $data->whereIn('b.as_unit_id', auth()->user()->unit_permissions())
            ->whereIn('b.as_location', auth()->user()->location_permissions())
            ->when(!empty($input['unit']), function ($query) use($input){
                if($input['unit'] == 145){
                    return $query->whereIn('b.as_unit_id',[1, 4, 5]);
                }else{
                    return $query->where('b.as_unit_id',$input['unit']);
                }
            })
            ->when(!empty($input['location']), function ($query) use($input){
               return $query->where('b.as_location',$input['location']);
            })
            ->when(!empty($input['area']), function ($query) use($input){
               return $query->where('b.as_area_id',$input['area']);
            })
            ->when(!empty($input['department']), function ($query) use($input){
               return $query->where('b.as_department_id',$input['department']);
            })
            ->when(!empty($input['line_id']), function ($query) use($input){
               return $query->where('b.as_line_id', $input['line_id']);
            })
            ->when(!empty($input['floor_id']), function ($query) use($input){
               return $query->where('b.as_floor_id',$input['floor_id']);
            })
            ->when($request['otnonot']!=null, function ($query) use($input){
               return $query->where('b.as_ot',$input['otnonot']);
            })
            ->when(!empty($input['section']), function ($query) use($input){
               return $query->where('b.as_section_id', $input['section']);
            })
            ->when(!empty($input['subSection']), function ($query) use($input){
               return $query->where('b.as_subsection_id', $input['subSection']);
            })
            ->when(!empty($input['selected']), function ($query) use($input){
                if($input['selected'] == 'null'){
                    return $query->whereNull('b.'.$input['report_group']);
                }else{
                    return $query->where('b.'.$input['report_group'], $input['selected']);
                }
            })

            ->groupBy('l.leave_ass_id','leave_type')
            ->get();

        
        $uniqueGroups = collect($data)
            ->groupBy('associate_id')
            ->map(function($data){
                $lv = collect($data)->pluck('days','leave_type')->toArray();
                $p = $data[0];
                foreach ($lv as $k => $v) {
                    $p->{$k} = $v;
                }
                return $p; 
            });
        $totalEmployees = count($uniqueGroups);
        $uniqueGroups = collect($uniqueGroups)
            ->groupBy($input['report_group'],true);

        
        //dd($uniqueGroups);

        $format = $request['report_group'];
        if($input['report_format'] == 1){
            $uniqueGroups = collect($uniqueGroups)
                ->map(function($q){
                    $p = (object)[];
                    $p->emp = $q;
                    $p->Sick = 0;
                    $p->Casual = 0;
                    $p->Earned = 0;
                    $p->Special = 0;
                    $p->SickDays = 0;
                    $p->CasualDays = 0;
                    $p->EarnedDays = 0;
                    $p->SpecialDays = 0;
                    foreach ($q as $key => $v) {
                        $p->{$v->leave_type}++;
                        $p->{$v->leave_type.'Days'} += $v->{$v->leave_type};
                    }
                    return $p;
                });

        }

        $dataReport['uniqueGroups'] = $uniqueGroups;
        $dataReport['format'] = $format;
        $dataReport['input'] = $input;
        $dataReport['totalEmployees'] = $totalEmployees;
        $dataReport['unit'] = $unit;
        $dataReport['location'] = $location;
        $dataReport['floor'] = $floor;
        $dataReport['department'] = $department;
        $dataReport['designation'] = $designation;
        $dataReport['line'] = $line;
        $dataReport['floor'] = $floor;
        $dataReport['area'] = $area;
        $dataReport['subSection'] = $subSection;
        $dataReport['section'] = $section;
        
        if(isset($input['export'])){
            $filename = 'Leave report - '.$request['date'];
            $filename .= '.xlsx';
            return Excel::download(new DailyReportExport($dataReport, $input['report_type']), $filename);
        }

        return view('hr.reports.summary.leave', $dataReport);

    }

    public function getOtAnalysisReport($request, $input)
    {

        $tableName = get_att_table($input['unit']).' AS a';
        if(!empty($input['from_date'])) {
            $month = date('m', strtotime($input['from_date']));
            $year = date('Y', strtotime($input['from_date']));
            
            $checkModifyAtt = DB::table('hr_salary_modify_log as sml')
                ->join('salary_audit as sa', function ($join) {
                    $join->on('sml.unit_id', '=', 'sa.unit_id')
                         ->on('sml.s_month', '=', 'sa.month')
                         ->on('sml.s_year', '=', 'sa.year');
                })
                ->where('sml.unit_id', $input['unit'])
                ->where('sml.s_month', $month)
                ->where('sml.s_year', $year)
                ->where('sml.status', 2)
                ->exists();
            if($checkModifyAtt) {
                $tableName = 'hr_att_modification AS a';
            }
        }
        // get Employee
        $getEmployee = DB::table('hr_as_basic_info')
            ->select('as_id', 'as_name', 'associate_id', 'as_unit_id', 'as_location', 'as_department_id', 'as_designation_id', 'as_section_id', 'as_subsection_id', 'as_ot', 'as_line_id', 'as_floor_id', 'as_oracle_sl', 'temp_id', 'as_doj')
            ->where('as_status', '!=', 0)
            ->whereIn('as_unit_id', auth()->user()->unit_permissions())
            ->whereIn('as_location', auth()->user()->location_permissions())
            ->when(!empty($input['unit']), function ($query) use($input){
                if($input['unit'] == 145){
                    return $query->whereIn('as_unit_id',[1, 4, 5]);
                }else{
                    return $query->where('as_unit_id',$input['unit']);
                }
            })
            ->when(!empty($input['location']), function ($query) use($input){
               return $query->where('as_location',$input['location']);
            })
            ->when(!empty($input['area']), function ($query) use($input){
               return $query->where('as_area_id',$input['area']);
            })
            ->when(!empty($input['department']), function ($query) use($input){
               return $query->where('as_department_id',$input['department']);
            })
            // ->when(!empty($input['line_id']), function ($query) use($input){
            //    return $query->where('as_line_id', $input['line_id']);
            // })
            // ->when(!empty($input['floor_id']), function ($query) use($input){
            //    return $query->where('as_floor_id',$input['floor_id']);
            // })
            ->when($input['otnonot']!=null, function ($query) use($input){
               return $query->where('as_ot',$input['otnonot']);
            })
            ->when(!empty($input['section']), function ($query) use($input){
               return $query->where('as_section_id', $input['section']);
            })
            ->when(!empty($input['subSection']), function ($query) use($input){
               return $query->where('as_subsection_id', $input['subSection']);
            })
            ->get()
            ->keyBy('as_id');

        
        if(auth()->user()->hasRole('Buyer Mode')){
            $buyer = DB::table('hr_buyer_template')->select('table_alias')->where('table_alias', auth()->user()->name)->first();

            $getAtt = DB::table('hr_buyer_att_'.$buyer->table_alias.' AS a')
                ->select('a.as_id', 'a.in_date', 'a.ot_hour', 'a.line_id', 'a.hr_shift_code')
                ->whereBetween('a.in_date', [$input['from_date'], $input['to_date']])
                ->where('a.att_status', 'p')
                ->orderBy('in_date', 'asc')
                ->get();
        }else{
            $getAtt = DB::table($tableName)
            ->select('a.as_id', 'a.in_date', 'a.ot_hour', 'a.line_id', 'a.hr_shift_code')
            ->whereBetween('a.in_date', [$input['from_date'], $input['to_date']])
            ->orderBy('in_date', 'asc')
            ->get();
        }

        // group by as id
        $getAttAsid = collect($getAtt)->groupBy('as_id', true);

        $getEmpData = collect($getEmployee)->map(function($q, $k) use ($getAttAsid, $input){
            // dd($getAttAsid[$k]);
            $a = $getAttAsid[$k]??'';
            if($a != ''){
                $lastAtt = array_key_last($a->toArray());
                $q->att = collect($a)->pluck('ot_hour', 'in_date');
                $q->line_id = $a[$lastAtt]->line_id??$q->as_line_id;
                $q->total_ot = collect($a)->sum('ot_hour');
                if(isset($input['set_ot_value']) && $input['set_ot_value'] > 0){
                    $warningValue = $input['set_ot_value'] * 0.8;
                    if($q->total_ot >= $input['set_ot_value']){
                        $q->set_color = 'bg-danger';
                    }else if($q->total_ot >= $warningValue){
                        $q->set_color = 'bg-warning';
                    }else{
                        $q->set_color = 'bg-default';
                    }
                }
                return $q;
            }
        });
        $getEmpData = array_filter($getEmpData->toArray());

        $data['setCategoryWise'] = collect($getEmpData)->groupBy('set_color', true)->map(function($q){
            return $q->count();
        });
        // dd($data['setCategoryWise']);
        $dates = [];
        $period = CarbonPeriod::create($input['from_date'], $input['to_date']);
        foreach ($period as $date) {
            $dates[] = $date->format('Y-m-d');
        }
                    
        // dd($date)
        $data['date_range'] = $dates;
        $data['getEmpData'] = collect($getEmpData)->sortByDesc('total_ot');
        $data['totalValue'] = collect($getEmpData)->sum('total_ot');
        $data['totalEmployees'] = collect($getEmpData)->count();
        $data['input'] = $input;
        $data['unit'] = unit_by_id();
        $data['location'] = location_by_id();
        $data['line'] = line_by_id();
        $data['floor'] = floor_by_id();
        $data['department'] = department_by_id();
        $data['designation'] = designation_by_id();
        $data['section'] = section_by_id();
        $data['subSection'] = subSection_by_id();
        $data['area'] = area_by_id();
        if(isset($request->export)){
            $filename = 'OT Analysis Report - ';
            $filename .= '.xlsx';
            return Excel::download(new DailyReportExport($data, 'ot_analysis'), $filename);
        }
        return view('hr.reports.summary.ot_analysis_summary', $data);
        
    }

    public function excel(Request $request)
    {
        $input = $request->all();
        $filename = 'Summary Report ';

        if($input['report_type'] == 'ot' || $input['report_type'] == 'ot_levis'){
            $filename = 'Over Time Report ';
        }else if($input['report_type'] == 'working_hour'){
            $filename = 'Working Hour Report ';
        }else if($input['report_type'] == 'left_resign'){
            $filename = 'Left & Resign Report ';
        }else if($input['report_type'] == 'recruitment'){
            $filename = 'Recruitment Report ';
        }else{
            return back();
        }
        $filename .= $input['from_date'].' to '.$input['to_date'];
        $filename .= '.xlsx';
        return Excel::download(new SummaryExport($input), $filename);
    }



}