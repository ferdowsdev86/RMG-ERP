<?php

namespace App\Http\Controllers\Hr\Operation;

use App\Helpers\Attendance2;
use App\Helpers\EmployeeHelper;
use App\Http\Controllers\Controller;
use App\Jobs\BuyerManualAttandenceProcess;
use App\Jobs\ProcessAttendanceInOutTime;
use App\Jobs\ProcessAttendanceIntime;
use App\Models\Employee;
use App\Models\Hr\Benefits;
use App\Models\Hr\Shift;
use App\Models\Hr\Unit;
use App\Repository\Hr\AttendanceProcessRepository;
use App\Repository\Hr\EmployeeRepository;
use Carbon\Carbon;
use DataTables, DB, Auth, ACL, DateInterval, DatePeriod;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;

class AbsentPresentListController extends Controller
{
  protected $employee;
  protected $attProcess;
  public function __construct(EmployeeRepository $employee, AttendanceProcessRepository $attProcess)
  {
      $this->employee = $employee;
      $this->attProcess = $attProcess;
  }
  public function absentPresentIndex()
  {
    #-----------------------------------------------------------#
    $unitList  = Unit::where('hr_unit_status', '1')
    ->whereIn('hr_unit_id', auth()->user()->unit_permissions())
    ->pluck('hr_unit_name', 'hr_unit_id');
    $floorList= [];
    $lineList= [];
    $areaList  = DB::table('hr_area')->where('hr_area_status', '1')->pluck('hr_area_name', 'hr_area_id');
    $deptList= [];
    $sectionList= [];
    $subSectionList= [];
    $data['salaryMin'] = Benefits::getSalaryRangeMin();
    $data['salaryMax'] = Benefits::getSalaryRangeMax();
    return view('hr/operation/absent_or_attendance_list', compact('unitList','floorList','lineList','areaList','deptList','sectionList','subSectionList', 'data'));
  }



  public function getEmpAttGetData($request)
  {

    $associate_id = isset($request['associate_id'])?$request['associate_id']:'';
    $report_from  = isset($request['report_from'])?$request['report_from']:date('Y-m-d');
    $report_to    = isset($request['report_to'])?$request['report_to']:date('Y-m-d');
    $unit         = isset($request['unit'])?$request['unit']:'';
    $areaid       = isset($request['area'])?$request['area']:'';
    $departmentid = isset($request['department'])?$request['department']:'';
    $lineid       = isset($request['line_id'])?$request['line_id']:'';
    $florid       = isset($request['floor_id'])?$request['floor_id']:'';
    $section      = isset($request['section'])?$request['section']:'';
    $subSection   = isset($request['subSection'])?$request['subSection']:'';
    $min_salary   = (double)(isset($request['min_salary'])?$request['min_salary']:'');
    $max_salary   = (double)(isset($request['max_salary'])?$request['max_salary']:'');

    // dd($min_salary, $max_salary);exit;

    $otCondition = '';
    if(!empty($request['ot_hour']) && $request['condition'] == 'Equal')
    {
        $otCondition = '=';
    }elseif (!empty($request['ot_hour']) && $request['condition'] == 'Less Than') {
        $otCondition = '<';
    }elseif (!empty($request['ot_hour']) && $request['condition'] == 'Greater Than') {
        $otCondition = '>';
    }

    $tableName = get_att_table($unit);
    $attData = DB::table($tableName);

    $attData->whereBetween('in_date', [date('Y-m-d',strtotime($report_from)), date('Y-m-d',strtotime($report_to))]);

    $leaveData = DB::table('hr_leave')
                ->where('leave_from','<=', $report_from)
                ->where('leave_to','>=', $report_to)
                ->where('leave_status','1')
                ->groupBy('leave_ass_id');

    $attData_sql    = $attData->toSql();  // compiles to SQL
    $leaveData_sql  = $leaveData->toSql();  // compiles to SQL
    $query1 = DB::table('hr_as_basic_info AS b')
    ->select(
          "b.associate_id",
          "b.as_unit_id",
          "b.as_name",
          "b.as_pic",
          "b.as_doj",
          "b.as_gender",
          "b.as_contact as cell",
          "b.as_section_id",
          "sec.hr_section_name as section",
          "b.as_emp_type_id",
          "a.in_time",
          "a.out_time",
          "a.ot_hour",
          "a.late_status",
          "a.hr_shift_code",
          "a.remarks",
          "u.hr_unit_name",
          'dsg.hr_designation_name',
          "b.as_ot"
    )
    ->where(function($q) use ($request) {

        if($request['unit'] == 145){
            return $q->whereIn('b.as_unit_id',[1,4,5]);
        }else{
           return $q->where('b.as_unit_id',$request['unit']);
        }
    });
    //->where('b.as_status', 1);
    if (!empty($associate_id)) {
        $query1->where('b.associate_id', $associate_id);
    }
    if(!empty($areaid)) {
        $query1->where('b.as_area_id',$areaid);
    }
    if(!empty($departmentid)) {
        $query1->where('b.as_department_id',$departmentid);
    }
    if(!empty($floorid)) {
        $query1->where('b.as_floor_id',$floorid);
    }
    if (!empty($lineid)) {
        $query1->where('b.as_line_id', $lineid);
    }
    if (!empty($section)) {
        $query1->where('b.as_section_id', $section);
    }
    if (!empty($subSection)) {
        $query1->where('b.as_subsection_id', $subSection);
    }

    if(!empty($otCondition)){
        $query1->where('a.ot_hour',$otCondition,'0'.$request['ot_hour'].':00');
    }
    if(!empty($min_salary) && !empty($max_salary)){
        $query1->where('ben.ben_current_salary', '>=', $min_salary);
        $query1->where('ben.ben_current_salary', '<=', $max_salary);
    }

    $query1->leftjoin(DB::raw('(' . $attData_sql. ') AS a'), function($join) use ($attData) {
        $join->on('a.as_id', '=', 'b.as_id')->addBinding($attData->getBindings());
    });
    $query1->leftjoin(DB::raw('(' . $leaveData_sql. ') AS c'), function($join1) use ($leaveData) {
        $join1->on('c.leave_ass_id', '=', 'b.associate_id')->addBinding($leaveData->getBindings()); ;
    });
    $query1->leftJoin('hr_designation AS dsg', 'dsg.hr_designation_id', 'b.as_designation_id');
    $query1->leftJoin("hr_unit AS u", "u.hr_unit_id", "=", "b.as_unit_id");
      // $query1->leftJoin("hr_shift AS s", "a.hr_shift_code", "=", "s.hr_shift_code");
    $query1->leftJoin("hr_section AS sec", "sec.hr_section_id", "b.as_section_id");
    $query1->leftJoin("hr_benefits AS ben", "ben.ben_as_id", "b.associate_id");

    $employee_list = $query1->get();
    $data = [];
    foreach($employee_list as $k=>$employee) {
        if ($employee->in_time == null) {
              if(!empty($employee->leave_type)){
                $employee->status = 'Leave';
                $data[] = $employee; //'Leave';
            }

        }else {
          if($employee->remarks == 'DSI'){
            $time = explode(' ',$employee->in_time);
            if($employee->late_status == 1){
              $employee->status = 'Present (Late)';
              $employee->in_time = null;
                  $data[] = $employee; //'Present (Late)';
              } else {
                  $employee->status = 'Present';
                  $employee->in_time = null;
                  $data[] = $employee; //'Present';
              }
          }elseif ($employee->remarks == null) {
            $time = explode(' ',$employee->in_time);
            if($employee->late_status == 1){
              $employee->status = 'Present (Late)';
                  $data[] = $employee; //'Present (Late)';
              } else {
                  $employee->status = 'Present';
                  $data[] = $employee; //'Present';
              }
          }elseif ($employee->remarks == 'HD') {
            $employee->status = 'Present (Halfday)';
                $data[] = $employee; //'Present';
            }
            else{
                $time = explode(' ',$employee->in_time);
                if($employee->late_status == 1){
                  $employee->status = 'Present (Late)';
                  $data[] = $employee; //'Present (Late)';
              } else {
                  $employee->status = 'Present';
                  $data[] = $employee; //'Present';
              }
          }

      }
    }
    return $data;
  }


  function find_missing($holidayDate, $numeros, $absentCount)
  {
      $numeros = array_filter(array_unique($numeros), function ($v) { return $v >= 0; });
      sort($numeros);
      
      $conseq = array(); 
      $ii = 0;
      $max = count($numeros);

      for($i = 0; $i < $max; $i++) {
        $dates1 = strtotime($numeros[$i]);
        $conseq[$ii][] = date('Y-m-d',$dates1);
        if($i + 1 < $max) {
          $dates2 = strtotime($numeros[$i + 1]);
          $dif = $dates2 - $dates1;
          if($dif >= 90000) {
              $ii++;
          }   
        }
      }
      $data['type'] = false;
      foreach ($conseq as $key => $value) {
        $acAbsent = array_diff($value, $holidayDate);
        if($absentCount <= count($acAbsent)){
          $data['type'] = true;
          $data['absent'] = $acAbsent;
          $data['absentCount'] = count($acAbsent);
          return $data;
        }
      }
      return $data;
  }


  public function getAbsentData($request)
  {
    // return $request;
    $getDesignation = designation_by_id();
    $getSection = section_by_id();
    $getEmployee = collect($this->employee->getEmployeesByStatus($request))->keyBy('associate_id');
    $getEmpIds = collect($getEmployee)->pluck('associate_id');
    $getAsIds = collect($getEmployee)->pluck('as_id');
    $startDate = $request['report_from'];
    $endDate = $request['report_to'];
    $units[] = $request['unit'];
    // attendance
    $getAtt = $this->getAttendanceData($request['unit'], $startDate, $endDate);
    // leave
    $getLeave = $this->getLeaveData($startDate, $endDate);

    // holiday
    $getHoliday = $this->getHolidayData($startDate, $endDate);

    // holiday roster
    $getRoster = $this->getRosterHolidayData($startDate, $endDate);
    
    $rosterGeneral = collect($getRoster)->where('remarks', 'General')
      ->groupBy('as_id', true)
      ->map(function($q){
          return $q->sortBy('date')->pluck('date');
      })->toArray();

    $rosterHoliday = collect($getRoster)->whereIn('remarks', ['Holiday', 'OT'])
      ->groupBy('as_id', true)
      ->map(function($q){
          return $q->sortBy('date')->pluck('date');
      })->toArray();
    $additionColumn = [];
    $startDate = new \DateTime($startDate);
    $endDate = new \DateTime($endDate);
    $endDate->modify("+1 day");
    $interval = DateInterval::createFromDateString('1 day');
    $dates = new DatePeriod($startDate, $interval, $endDate);
    
    // data
    $empData = collect($getEmployee)->map(function($q) use ($getAtt, $getLeave, $getHoliday, $rosterHoliday, $rosterGeneral, $dates){
        $asId = $q->as_id;
        $associate = $q->associate_id;
        $q->absenteeism = [];
        $q->holidays = [];
        $q->last_present = isset($getAtt[$asId])?last(array_keys($getAtt[$asId])):'';
        $empGenerate = $rosterGeneral[$associate]??[];
        $empHoliday = isset($getHoliday[$q->as_unit_id])?array_diff($getHoliday[$q->as_unit_id], $empGenerate):'';

        foreach($dates as $key => $dt){
          $date = $dt->format('Y-m-d');
          // check att/holiday/leave/absent
          $attData = [];
          if(strtotime($date) >= strtotime($q->as_doj)){
            if(isset($getLeave[$associate]) && in_array($date, $getLeave[$associate])){
                continue;
            }else if(isset($getAtt[$asId]) && in_array($date, array_keys($getAtt[$asId]))){
                continue;
            }else if(isset($rosterHoliday[$associate]) && in_array($date, $rosterHoliday[$associate])){
                $q->holidays[] = $date;
            }else if($q->shift_roaster_status == 0 && in_array($date, $empHoliday)){
                $q->holidays[] = $date;
            }else{
              // $q->absenteeism[] = date('d/m', strtotime($date));
              $q->absenteeism[] = $date;
            }
          } 
        }
        $q->absenteeism = array_merge($q->absenteeism, $q->holidays);
        return $q;
    });
    
    $data = [];
    foreach ($empData as $key => $abs) {
      $value = [];
      $value['as_id'] = $abs->as_id;
      $value['associate_id'] = $abs->associate_id;
      $value['firstDayMonth'] = $request['report_from'];
      $value['lastDayMonth'] = $request['report_to'];
      $value['as_unit_id'] = $abs->as_unit_id;
      $value['as_doj'] = $abs->as_doj;
      $value['shift_roaster_status'] = $abs->shift_roaster_status;
      $value['year'] = date('Y', strtotime($request['report_from']));
      $value['month'] = date('m', strtotime($request['report_from']));
      $value['empdojMonth'] = date('Y-m', strtotime($abs->as_doj));
      $value['tableName'] = get_att_table($abs->as_unit_id);
      $checkDate = $this->find_missing($abs->holidays, $abs->absenteeism, $request['consecutive_day']);
      if($checkDate['type'] !== true){
        continue;
      }
      $d = (object)[];
      $d->absent_count = $checkDate['absentCount'];
      
      $firstDate = current($checkDate['absent']);
      $dateMonth = '';
      foreach ($checkDate['absent'] as $value) {
        $dt=explode('-', $value);
        $dateMonth .= $dt[2].'/'.$dt[1];
        $dateMonth .= ', ';
      }
      
      $d->as_oracle_code      = $abs->as_oracle_code;
      $d->associate_id        = $abs->associate_id;
      $d->as_unit_id          = $abs->as_unit_id;
      $d->as_name             = $abs->as_name;
      $d->as_doj              = $abs->as_doj;
      $d->cell                = $abs->as_contact;
      $d->section             = $getSection[$abs->as_section_id]['hr_section_name']??'';
      $d->as_pic              = $abs->as_pic;
      $d->as_gender           = $abs->as_gender;
      $d->hr_designation_name = $getDesignation[$abs->as_designation_id]['hr_designation_name']??'';
      $d->last_date           = $presentData[$abs->as_id]??'';
      
      $d->first_date = $firstDate;
      $d->dates         = $dateMonth;
      $data[] = $d;
    }
    
    if(count($data) > 0){
      $data = collect($data)->sortByDesc('absent_count')->values();
    }

    return $data;
  }


  public function attendanceReportData(Request $request)
  {
    $input = $request->all();

    $data = [];
    $type = $request->type;
    if($type == 'Absent'){
      $data = $this->getAbsentData($request->all());
    }elseif($type == 'Intime-Outtime Empty'){
      $results = $this->getEmpAttGetData($request->all());
                // dd($results[0]);
      $asids = array_unique(array_column($results,'associate_id'),SORT_REGULAR);
      foreach ($asids as $k=>$asid) {
        $dates_in_miss  = '';
        $dates_out_miss = '';
        $count_in_miss = 0;
        $count_out_miss = 0;
        $rs = new Shift;
        foreach ($results as $d) {
          if( $d->status == 'Present' && $d->out_time == ''){
            if($asid == $d->associate_id){
              if($d->out_time == ''){
                $dat = date('d', strtotime($d->in_time));
                $dates_out_miss .= $dat.',';
                ++$count_out_miss;
              }
              $rs->absent_count = 'In-Time-Empty: '.$count_in_miss.'<br/>'.'Out-Time-Empty: '.$count_out_miss.'';
              $rs->associate_id     = $d->associate_id;
              $rs->as_unit_id       = $d->hr_unit_name;
              $rs->as_name        = $d->as_name;
              $rs->cell           = $d->cell ;
              $rs->section        = $d->section;
              $rs->as_pic         = $d->as_pic;
              $rs->as_gender        = $d->as_gender;
              $rs->hr_designation_name = $d->hr_designation_name;
              $rs->hr_unit_name       = $d->hr_unit_name;
              $rs->dates         = 'In-Time-Empty: '.$dates_in_miss.'<br/>'.'Out-Time-Empty: '.$dates_out_miss.'';

              $data[$k] = $rs;
            }
          }
          if( $d->status == 'Present' && $d->in_time == ''){
            if($asid == $d->associate_id){
              if($d->in_time == ''){
                $dat = date('d', strtotime($d->out_time));
                $dates_in_miss .= $dat.',';
                ++$count_in_miss;
              }
              $rs->absent_count = 'In-Time-Empty: '.$count_in_miss.'<br/>'.'Out-Time-Empty: '.$count_out_miss.'';
              $rs->associate_id     = $d->associate_id;
              $rs->as_unit_id       = $d->hr_unit_name;
              $rs->as_name        = $d->as_name;
              $rs->cell           = $d->cell ;
              $rs->section        = $d->section;
              $rs->as_pic         = $d->as_pic;
              $rs->as_gender        = $d->as_gender;
              $rs->hr_designation_name = $d->hr_designation_name;
              $rs->hr_unit_name       = $d->hr_unit_name;
              $rs->dates         = 'In-Time-Empty: '.$dates_in_miss.'<br/>'.'Out-Time-Empty: '.$dates_out_miss.'';

              $data[$k] = $rs;
            }
          }
        }
      }

    }elseif ($type == 'Present(Intime Empty)') {
      $results = $this->getEmpAttGetData($request->all());
      $asids = array_unique(array_column($results,'associate_id'),SORT_REGULAR);
      foreach ($asids as $k=>$asid) {
        $dates = '';
        $count = 1;
        $rs = new Shift;
        foreach ($results as $d) {

          if($d->status == 'Present' && $d->in_time == '' ){
            if($asid == $d->associate_id){

              $dat = date('d', strtotime($d->out_time));
              $dates .= $dat.',';

              $rs->dates = $dates;
              $rs->absent_count =$count;
              $rs->associate_id 		= $d->associate_id;
              $rs->as_unit_id   		= $d->hr_unit_name;
              $rs->as_name     		= $d->as_name;
              $rs->cell     			= $d->cell ;
              $rs->section     		= $d->section;
              $rs->as_pic      		= $d->as_pic;
              $rs->as_gender    		= $d->as_gender;
              $rs->hr_designation_name = $d->hr_designation_name;
              $rs->hr_unit_name      	= $d->hr_unit_name;
              $rs->dates         = $dates;

              $data[$k] = $rs;
              $count++;
            }
          }
        }
      }

    }elseif ($type == 'Present(Outtime Empty)') {
      $results = $this->getEmpAttGetData($request->all());

      $asids = array_unique(array_column($results,'associate_id'),SORT_REGULAR);
      foreach ($asids as $k=>$asid) {
        $dates = '';
        $count = 1;
        $rs = new Shift;
        foreach ($results as $d) {

          if($d->status == 'Present' && $d->out_time == '' ){
            if($asid == $d->associate_id){

              $dat = date('d', strtotime($d->in_time));
              $dates .= $dat.',';

              $rs->dates = $dates;
              $rs->absent_count =$count;
              $rs->associate_id 		= $d->associate_id;
              $rs->as_unit_id   		= $d->hr_unit_name;
              $rs->as_name     		= $d->as_name;
              $rs->cell     			= $d->cell ;
              $rs->section     		= $d->section;
              $rs->as_pic      		= $d->as_pic;
              $rs->as_gender    		= $d->as_gender;
              $rs->hr_designation_name = $d->hr_designation_name;
              $rs->hr_unit_name      	= $d->hr_unit_name;
              $rs->dates         = $dates;

              $data[$k] = $rs;
              $count++;
            }
          }
        }
      }
    }elseif ($type == 'Present (Late(Outtime Empty))') {
      $results = $this->getEmpAttGetData($request->all());

      $asids = array_unique(array_column($results,'associate_id'),SORT_REGULAR);
      foreach ($asids as $k=>$asid) {
        $dates = '';
        $count = 1;
        $rs = new Shift;
        foreach ($results as $d) {

          if($d->status == 'Present (Late)' && $d->out_time == '' ){
            if($asid == $d->associate_id){

              $dat = date('d', strtotime($d->in_time));
              $dates .= $dat.',';

              $rs->dates = $dates;
              $rs->absent_count =$count;
              $rs->associate_id 		= $d->associate_id;
              $rs->as_unit_id   		= $d->hr_unit_name;
              $rs->as_name     		= $d->as_name;
              $rs->cell     			= $d->cell ;
              $rs->section     		= $d->section;
              $rs->as_pic      		= $d->as_pic;
              $rs->as_gender    		= $d->as_gender;
              $rs->hr_designation_name = $d->hr_designation_name;
              $rs->hr_unit_name      	= $d->hr_unit_name;
              $rs->dates         = $dates;

              $data[$k] = $rs;
              $count++;
            }
          }
        }
      }
    }elseif ($type == 'Present (Halfday)') {
      $results = $this->getEmpAttGetData($request->all());

      $asids = array_unique(array_column($results,'associate_id'),SORT_REGULAR);
      foreach ($asids as $k=>$asid) {
        $dates = '';
        $count = 1;
        $rs = new Shift;
        foreach ($results as $d) {

          if($d->status == 'Present (Halfday)' && $d->out_time == '' ){
            if($asid == $d->associate_id){

              $dat = date('d', strtotime($d->in_time));
              $dates .= $dat.',';

              $rs->dates = $dates;
              $rs->absent_count =$count;
              $rs->associate_id 		= $d->associate_id;
              $rs->as_unit_id   		= $d->hr_unit_name;
              $rs->as_name     		= $d->as_name;
              $rs->cell     			= $d->cell ;
              $rs->section     		= $d->section;
              $rs->as_pic      		= $d->as_pic;
              $rs->as_gender    		= $d->as_gender;
              $rs->hr_designation_name = $d->hr_designation_name;
              $rs->hr_unit_name      	= $d->hr_unit_name;
              $rs->dates         = $dates;

              $data[$k] = $rs;
              $count++;
            }
          }
        }
      }
    }elseif ($type == 'Present (Late)') {
      $results = $this->getEmpAttGetData($request->all());

      $asids = array_unique(array_column($results,'associate_id'),SORT_REGULAR);
      foreach ($asids as $k=>$asid) {
        $dates = '';
        $count = 1;
        $rs = new Shift;
        foreach ($results as $d) {

          if($d->status == 'Present (Late)' && $d->out_time == '' ){
            if($asid == $d->associate_id){

              $dat = date('d', strtotime($d->in_time));
              $dates .= $dat.',';

              $rs->dates = $dates;
              $rs->absent_count =$count;
              $rs->associate_id 		= $d->associate_id;
              $rs->as_unit_id   		= $d->hr_unit_name;
              $rs->as_name     		= $d->as_name;
              $rs->cell     			= $d->cell ;
              $rs->section     		= $d->section;
              $rs->as_pic      		= $d->as_pic;
              $rs->as_gender    		= $d->as_gender;
              $rs->hr_designation_name = $d->hr_designation_name;
              $rs->hr_unit_name      	= $d->hr_unit_name;
              $rs->dates         = $dates;

              $data[$k] = $rs;
              $count++;
            }
          }
        }
      }
    }
    elseif ($type == 'Present') {
      $results = $this->getEmpAttGetData($request->all());

      $asids = array_unique(array_column($results,'associate_id'),SORT_REGULAR);
      foreach ($asids as $k=>$asid) {
        $dates = '';
        $count = 1;
        $rs = new Shift;
        foreach ($results as $d) {

          if($d->status == 'Present' && $d->out_time != '' && $d->in_time != '' ){
            if($asid == $d->associate_id){

              $dat = date('d', strtotime($d->in_time));
              $dates .= $dat.',';

              $rs->dates = $dates;
              $rs->absent_count =$count;
              $rs->associate_id 		= $d->associate_id;
              $rs->as_unit_id   		= $d->hr_unit_name;
              $rs->as_name     		= $d->as_name;
              $rs->cell     			= $d->cell ;
              $rs->section     		= $d->section;
              $rs->as_pic      		= $d->as_pic;
              $rs->as_gender    		= $d->as_gender;
              $rs->hr_designation_name = $d->hr_designation_name;
              $rs->hr_unit_name      	= $d->hr_unit_name;
              $rs->dates         = $dates;

              $data[$k] = $rs;
              $count++;
            }
          }
        }
      }
    }
    else{
      $results = $this->getEmpAttGetData($request->all());
      foreach ($results as $d) {
        if($d->status == $type )
          $data[] = $d;
      }

    }

    $perm = check_permission('Attendance Operation');

    $date = isset($request->report_from)?$request->report_from:date('Y-m-d');
    $actionMonth = isset($request->report_to)?date('Y-m', strtotime($request->report_to)):date('Y-m');

    return DataTables::of($data)->addIndexColumn()
    ->addColumn('pic', function ($data) {
      return '<img src="'.emp_profile_picture($data).'" class="min-img-file">';
    })
    ->editColumn('associate_id', function($data){
      $oracleId = '<br>'.$data->as_oracle_code??'';
      return $data->associate_id.$oracleId;
    })
    ->editColumn('dates', function($data){
      return $data->dates;
    })
    ->editColumn('last_present', function($data){
      return $data->last_date??'';
    })
    ->editColumn('absent_count', function($data){
      return $data->absent_count;
    })

    ->addColumn('action', function($data) use ($actionMonth, $type, $perm){
      if($type == 'Absent' && $perm == true){
        $url = url("hr/operation/warning-notice?associate=$data->associate_id&month_year=$actionMonth&start_date=$data->first_date&days=$data->absent_count");
        return '<a href="'.$url.'" class="btn btn-sm btn-outline-success" target="blank" data-toggle="tooltip" data-placement="top" title="Take action for '.$data->as_name.'" data-original-title="Take action for '.$data->as_name.'"><i class="las la-random"></i></a>';
      }else{  
        return '';
      }

    })
    ->rawColumns(['pic', 'associate_id', 'dates', 'last_present', 'absent_count', 'action'])
    ->make(true);
  }

  public function getAttendanceData($unit, $startDate, $endDate)
    {
      $getUnitTable = [];
      $getUnitTable[] = get_att_table($unit);
      
      $getUnitTable = array_unique($getUnitTable);
      $getAtt = [];
      foreach ($getUnitTable as $table) {
          $att = DB::table($table)
              ->select('as_id', 'in_date', 'late_status', 'remarks', DB::raw('DATE_FORMAT(in_time, "%H:%i") as intime'), DB::raw('DATE_FORMAT(out_time, "%H:%i") as outtime'))
              ->whereBetween('in_date', [$startDate, $endDate])
              ->orderBy('in_date')
              ->get()
              ->groupBy('as_id', true);

          $attKey = collect($att)->map(function($q){
              return collect($q)->keyBy('in_date');
          })->toArray();

          if(count($getAtt) > 0){
              $getAtt = $getAtt + $attKey;
          }else{
              $getAtt = $attKey;
          }
      }
      return $getAtt;
  }

  public function getLeaveData($startDate, $endDate)
  {
      $getLeave = DB::table('hr_leave')
          ->select('leave_ass_id', 'leave_from', 'leave_to')
          ->where('leave_to','>=', $startDate)
          ->where('leave_from','<=', $endDate)
          ->get()
          ->groupBy('leave_ass_id', true);
      $leaveData = [];
      foreach ($getLeave as $key => $leave) {
          foreach ($leave as $l) {
              $period = CarbonPeriod::create($l->leave_from, $l->leave_to);
              foreach ($period as $date) {
                  if($date->format('Y-m-d') >= $startDate && $date->format('Y-m-d') <= $endDate){
                      $leaveData[$key][] = $date->format('Y-m-d');
                  }
              }
          }
      }
      return $leaveData;
  }

  public function getHolidayData($startDate, $endDate)
  {
      $getHoliday = DB::table('hr_yearly_holiday_planner')
          ->select('hr_yhp_unit', 'hr_yhp_dates_of_holidays')
          ->whereBetween('hr_yhp_dates_of_holidays', [$startDate, $endDate])
          ->whereIn('hr_yhp_open_status', [0,2])
          ->get()
          ->groupBy('hr_yhp_unit', true);
      return collect($getHoliday)->map(function($q){
          return $q->sortBy('hr_yhp_dates_of_holidays')->pluck('hr_yhp_dates_of_holidays');
      })->toArray();
  }

  public function getRosterHolidayData($startDate, $endDate)
  {
      return DB::table('holiday_roaster')
          ->select('as_id', 'date', 'remarks')
          ->whereBetween('date', [$startDate, $endDate])
          // ->whereIn('remarks', ['Holiday', 'OT', 'General'])
          ->get();
      // return collect($getRosterHoliday)->map(function($q){
      //     return $q->sortBy('date')->pluck('date');
      // })->toArray();
  }
}
