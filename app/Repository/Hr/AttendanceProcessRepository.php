<?php

namespace App\Repository\Hr;

use App\Contracts\Hr\AttendanceProcessInterface;
use App\Jobs\ProcessUnitWiseSalary;
use App\Models\Employee;
use App\Models\Hr\Leave;
use App\Models\Hr\Shift;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use DB;
use Illuminate\Support\Collection;

class AttendanceProcessRepository implements AttendanceProcessInterface
{
    public function __construct()
    {
        ini_set('zlib.output_compression', 1);
    }

    public function attDataChecking($input)
    {
        $getData = $this->unitWiseDataProcess($input);
        $data = collect($input['getData'])->map(function($q) {
            $p = (object)[];

        });
    }
    
    protected function unitWiseDataProcess($input)
    {
        $unit = $input['unit'];
        return collect($input['getData'])->map(function($q) use ($unit){
            $lineData = $q;
            if(!empty($lineData) && (strlen($lineData)>1)){
                return;
            }

            if(($unit==1 || $unit==4 || $unit==5)){
                $sl = substr($lineData, 0, 2);
                $date   = substr($lineData, 3, 8);
                $time   = substr($lineData, 12, 6);
                $rfid = substr($lineData, 19, 10);
                $checktime = ((!empty($date) && !empty($time))?date("Y-m-d H:i:s", strtotime("$date $time")):null);
            }else if($unit==2){
                $sl = substr($lineData, 0, 2);
                $date   = substr($lineData, 2, 8);
                $rfid = substr($lineData, 16, 10);
                $time   = substr($lineData, 10, 6);
                $checktime = ((!empty($date) && !empty($time))?date("Y-m-d H:i:s", strtotime("$date $time")):null);
            }else if($unit==8  &&  !empty($lineData) && (strlen($lineData)>1)){
                $lineData = explode(" ", $lineData);
                if(isset($lineData[2])){
                    $rfid = $lineData[0];
                    $date = $lineData[1];
                    $time = $lineData[2];
                    $checktime = ((!empty($date) && !empty($time))?date("Y-m-d H:i:s", strtotime("$date $time")):null);
                }else{
                    $msg[] = " Punch Problem!";
                    return;
                }
                
            }
            else if($unit==3  &&  !empty($lineData) && (strlen($lineData)>1)){
                if($input['device'] == 1){
                    $sl = substr($lineData, 0, 2);
                    $date   = substr($lineData, 2, 8);
                    $rfid = substr($lineData, 16, 10);
                    $time   = substr($lineData, 10, 6);
                    $checktime = ((!empty($date) && !empty($time))?date("Y-m-d H:i:s", strtotime("$date $time")):null);
                }elseif($input['device'] == 2){
                    $rfid = '0'; // only unit 3 device automation
                    $lineData = preg_split("/[\t]/", $lineData);
                    $asId = $lineData[0];
                    $checktime = explode(" ", $lineData[1]);
                    $date = $checktime[0];
                    $time = $checktime[1];
                    $checktime = ((!empty($date) && !empty($time))?date("Y-m-d H:i:s", strtotime("$date $time")):null);
                }else{
                    $msg[] = $value." - AQL device mismatch.";
                    return false;
                }
            }
            else if($unit==1001){
                $lineData = preg_replace('/\s+/', ' ', $lineData);
                $valueExloade = explode(',', $lineData);
                $dateExp = explode('/', $valueExloade[1]);
                if(count($dateExp) > 1 && count($valueExloade) > 2){
                    $dateTimeFormat = $dateExp[2].'-'.$dateExp[1].'-'.$dateExp[0].' '.$valueExloade[2];
                    $date  =  date("Y-m-d H:i:s", strtotime(str_replace("/", "-", $dateTimeFormat)));
                    $rfidNameExloade = explode('-', $valueExloade[4]);
                    $rfid = $rfidNameExloade[0];
                    $checktime = (!empty($date)?date("Y-m-d H:i:s", strtotime($date)):null);
                }
                
            }else{
                if($value != null){
                    $msg[] = $value." - Unit do not match, issue data ";
                    return false;
                }
            }
        });
    }

    public function makeEmployeeAttendanceCount($value='')
    {
        $leaveData = $this->getEmployeeLeaveData($value);
        $leaveDate = array_keys($leaveData);
        $holidayDate = $this->getEmployeeHolidayDate($value);
        $holidayDate = array_diff($holidayDate, $leaveDate);
        $date = array_merge($leaveDate, $holidayDate);

        $this->attendanceRemovalOnOffDay($value, $date);

        $data['holidayCount'] = count($holidayDate);
        $data['leaveCount'] = count($leaveDate);
        $punchCategory = $this->getEmployeePunchCategoryCount($value);
        $data['presentCount'] = $punchCategory['presentCount'];
        $data['lateCount'] = $punchCategory['lateCount'];
        $data['halfCount'] = $punchCategory['halfCount'];
        $data['otCount'] = $punchCategory['otCount'];

        $data['absentCount'] = $value['totalDay'] - ($data['presentCount'] + $data['holidayCount'] + $data['leaveCount']);
        if($data['absentCount'] < 0){
            $data['absentCount'] = 0;
        }
        return $data;
    }

    /**
     * Handle an incoming request.
     *
     * @param  array  $params 
     * $params = [
     *      'associate_id' =>
     *      'firstDayMonth' =>
     *      'lastDayMonth' =>
     *      'as_doj' =>
     *      'shift_roaster_status' =>
     *      'as_unit_id' =>
     *  ];
     * 
     * @return array
     */

    public function getEmployeeHolidayDate($params)
    {
        $getRosterPlanner = $this->getEmployeeRosterPlannerDate($params, [0,2]);
        return array_merge($getRosterPlanner['holiday'], $getRosterPlanner['ot']);
    }

    public function getEmployeeRosterPlannerDate($params, $status)
    {
        $rosterDate = $this->getEmployeeRosterDate($params);
        $plannerDate = ($params['shift_roaster_status']== 0)?$this->getEmployeePlannerDate($params):[];

        // Planner List
        $plannerHoliday = isset($plannerDate[0])?$plannerDate[0]->toArray():[];
        $plannerGeneral = isset($plannerDate[1])?$plannerDate[1]->toArray():[];
        $plannerOT = isset($plannerDate[2])?$plannerDate[2]->toArray():[];

        // Roster List
        $rosterHoliday = isset($rosterDate['Holiday'])?$rosterDate['Holiday']->toArray():[];
        $rosterHoliday = array_diff($rosterHoliday, $plannerHoliday);

        $rosterGeneral = isset($rosterDate['General'])?$rosterDate['General']->toArray():[];
        $rosterGeneral = array_diff($rosterGeneral, $plannerGeneral);

        $rosterOT = isset($rosterDate['OT'])?$rosterDate['OT']->toArray():[];
        $rosterOT = array_diff($rosterOT, $plannerOT);

        // get Holiday
        $result['holiday'] = []; 
        if(in_array(0, $status)){
            $plannerHoliday = array_diff($plannerHoliday, $rosterGeneral);
            $plannerHoliday = array_diff($plannerHoliday, $rosterOT);
            $holidayMerge = array_merge($rosterHoliday, $plannerHoliday);
            $result['holiday'] = array_unique($holidayMerge);
        }  

        // get General
        $result['general'] = []; 
        if(in_array(1, $status)){
            $plannerGeneral = array_diff($plannerGeneral, $rosterHoliday);
            $plannerGeneral = array_diff($plannerGeneral, $rosterOT);
            $generalMerge = array_merge($rosterGeneral, $plannerGeneral);
            $result['general'] = array_unique($generalMerge);
        }

        // get OT 
        $otDate = []; 
        if(in_array(2, $status)){
            $plannerOT = array_diff($plannerOT, $rosterHoliday);
            $plannerOT = array_diff($plannerOT, $rosterGeneral);
            $otMerge = array_merge($rosterOT, $plannerOT);
            $otDate = array_unique($otMerge);
            if(count($otDate)){
                $attDate = DB::table($params['tableName'])
                ->where('as_id', $params['as_id'])
                ->whereIn('in_date', $otDate)
                ->pluck('in_date');
                $otDate = array_diff($otDate, $attDate->toArray());
            }
        }

        $result['ot'] = $otDate;
        return $result;
    }

    public function getEmployeeRosterDate($value='')
    {
        $rosterStatus = DB::table('holiday_roaster')
        ->select('remarks','date')
        //->where('year', $value['year'])
        //->where('month', $value['month'])
        ->where('as_id', $value['associate_id'])
        ->where('date','>=', $value['firstDayMonth'])
        ->where('date','<=', $value['lastDayMonth'])
        ->get();
        return collect($rosterStatus)->groupBy('remarks', true)->map(function($q){
            return collect($q)->pluck('date');
        });
    }

    public function getEmployeePlannerDate($value='')
    {
        $yearMonth = date('Y-m', strtotime($value['year'].'-'.$value['month']));
        $query = DB::table('hr_yearly_holiday_planner')
        ->select('hr_yhp_open_status', 'hr_yhp_dates_of_holidays')
            ->where('hr_yhp_unit', $value['as_unit_id'])
            ->where('hr_yhp_dates_of_holidays','>=', $value['firstDayMonth'])
            ->where('hr_yhp_dates_of_holidays','<=', $value['lastDayMonth']);

            if($value['empdojMonth'] == $yearMonth){
                $query->where('hr_yhp_dates_of_holidays','>=', $value['as_doj']);
            }

        $plannerStatus = $query->get();
        return collect($plannerStatus)->groupBy('hr_yhp_open_status', true)->map(function($q){
            return collect($q)->pluck('hr_yhp_dates_of_holidays');
        });
    }

    public function getEmployeeRosterPlannerDateWithKey($value, $parameter)
    {
        // roster section
        $getRosterData = $this->getEmployeeRosterDateWithKey($value);
        $rosterDate = collect($getRosterData)->groupBy('remarks', true)->map(function($q){
            return collect($q)->pluck('comment_all', 'date');
        });
        // planner section
        $getPlannerData = ($value['shift_roaster_status']==0)?$this->getEmployeePlannerDateWithKey($value):[];
        $plannerDate = [];
        if(count($getPlannerData) > 0){
            $plannerDate = collect($getPlannerData)->groupBy('hr_yhp_open_status', true)->map(function($q){
                return collect($q)->pluck('comment', 'hr_yhp_dates_of_holidays');
            });
        }
        $tableName = $value['tableName'];
        if(!empty($value['tb'])) {
            $tableName = $value['tb'];
        }
        // if exists festival
        if(in_array('festival', $parameter)){
            $festivalRoster = collect($getRosterData)->whereIn('type', [2,4])->pluck('date');
            $festivalPlanner = collect($getPlannerData)->where('holiday_type', [2])->pluck('hr_yhp_dates_of_holidays');
            $festivalPlannerDiff = array_diff($festivalPlanner->toArray(), $festivalRoster->toArray());
            $festivalDate = array_merge($festivalRoster->toArray(), $festivalPlannerDiff);

            if(count($festivalDate) > 0){
                $festivalDate = DB::table($tableName)
                ->where('as_id', $value['as_id'])
                ->whereIn('in_date', $festivalDate)
                ->pluck('in_date')
                ->toArray();
            }
            $result['festival'] = $festivalDate;
        }
        // Planner List
        $plannerHoliday = isset($plannerDate[0])?$plannerDate[0]->toArray():[];
        $plannerGeneral = isset($plannerDate[1])?$plannerDate[1]->toArray():[];
        $plannerOT = isset($plannerDate[2])?$plannerDate[2]->toArray():[];
        // Roster List
        $rosterHoliday = isset($rosterDate['Holiday'])?$rosterDate['Holiday']->toArray():[];
        $rosterHoliday = array_diff_key($rosterHoliday, $plannerHoliday);

        $rosterGeneral = isset($rosterDate['General'])?$rosterDate['General']->toArray():[];
        $rosterGeneral = array_diff_key($rosterGeneral, $plannerGeneral);

        $rosterOT = isset($rosterDate['OT'])?$rosterDate['OT']->toArray():[];
        $rosterOT = array_diff_key($rosterOT, $plannerOT);

        // get Holiday
        $result['holiday'] = []; 
        if(in_array(0, $parameter)){
            $plannerHoliday = array_diff_key($plannerHoliday, $rosterGeneral);
            $plannerHoliday = array_diff_key($plannerHoliday, $rosterOT);
            $holidayMerge = array_merge($rosterHoliday, $plannerHoliday);
            $holidayUnique = array_unique(array_keys($holidayMerge)); 
            $holidayFlip = array_flip($holidayUnique);
            $result['holiday'] = array_intersect_key($holidayMerge,$holidayFlip);
            // $result['holiday'] = array_unique($holidayMerge);
        }  

        // get General
        $result['general'] = []; 
        if(in_array(1, $parameter)){
            $plannerGeneral = array_diff_key($plannerGeneral, $rosterHoliday);
            $plannerGeneral = array_diff_key($plannerGeneral, $rosterOT);
            $generalMerge = array_merge($rosterGeneral, $plannerGeneral);
            $generalUnique = array_unique(array_keys($generalMerge)); 
            $generalFlip = array_flip($generalUnique);
            $result['general'] = array_intersect_key($generalMerge,$generalFlip);
            // $result['general'] = array_unique($generalMerge);
        }

        // get OT 
        $otDate = []; 
        $attDate = []; 
        if(in_array(2, $parameter)){
            $plannerOT = array_diff_key($plannerOT, $rosterHoliday);
            $plannerOT = array_diff_key($plannerOT, $rosterGeneral);
            $otMerge = array_merge($rosterOT, $plannerOT);
            $otUnique = array_unique(array_keys($otMerge)); 
            $otFlip = array_flip($otUnique);
            $otDate = array_intersect_key($otMerge,$otFlip);
            // $otDate = array_unique($otMerge);
            if(count($otDate)){
                $attDate = DB::table($tableName)
                ->where('as_id', $value['as_id'])
                ->whereIn('in_date', array_keys($otDate))
                ->pluck('remarks', 'in_date')
                ->toArray();
                $otDate = array_diff_key($otDate, $attDate);
            }
        }

        $result['ot'] = $otDate;

        // get Present OT
        $result['presentOt'] = $attDate;
        return $result;
    }

    public function getEmployeeRosterDateWithKey($value='')
    {
        return DB::table('holiday_roaster')
        ->select('remarks','date', 'comment', DB::raw("CONCAT_WS(' ',comment, reference_comment, reference_date) as comment_all"), 'type')
        ->where('year', $value['year'])
        ->where('month', $value['month'])
        ->where('as_id', $value['associate_id'])
        ->where('date','>=', $value['firstDayMonth'])
        ->where('date','<=', $value['lastDayMonth'])
        ->get();
        
    }

    public function getEmployeePlannerDateWithKey($value='')
    {
        $yearMonth = date('Y-m', strtotime($value['year'].'-'.$value['month']));
        $query = DB::table('hr_yearly_holiday_planner')
        ->select('hr_yhp_open_status', 'hr_yhp_dates_of_holidays', 'hr_yhp_comments', DB::raw("CONCAT_WS(' ',hr_yhp_comments, reference_comment, reference_date) as comment"), 'holiday_type')
            ->where('hr_yhp_unit', $value['as_unit_id'])
            ->where('hr_yhp_dates_of_holidays','>=', $value['firstDayMonth'])
            ->where('hr_yhp_dates_of_holidays','<=', $value['lastDayMonth']);
            if($value['empdojMonth'] == $yearMonth){
                $query->where('hr_yhp_dates_of_holidays','>=', $value['as_doj']);
            }

        $plannerStatus = $query->get();
        return $plannerStatus;
    }

    public function getEmployeeLeaveCount($value='')
    {
        return DB::table('hr_leave')
        ->where('leave_status', 1)
        ->select(
            DB::raw("SUM(DATEDIFF(leave_to, leave_from)+1) AS total")
        )
        
        ->where('leave_ass_id', $value['associate_id'])
        ->where('leave_from', '>=', $value['firstDayMonth'])
        ->where('leave_to', '<=', $value['lastDayMonth'])
        ->first()->total??0;
        
    }

    public function getEmployeeLeaveData($value='')
    {
        $leaveDate = DB::table('hr_leave')
        ->where('leave_status', 1)
        ->where('leave_ass_id', $value['associate_id'])
        ->where('leave_to','>=', $value['firstDayMonth'])
        ->where('leave_from','<=', $value['lastDayMonth'])
        ->get();
        $dates = [];
        foreach ($leaveDate as $key => $leave) {
            $period = CarbonPeriod::create($leave->leave_from, $leave->leave_to);
            foreach ($period as $date) {
                if($date->format('Y-m-d') <= $value['lastDayMonth']){
                    $comment = ($leave->leave_comment!='')?('- '.$leave->leave_comment):'';
                    $dates[$date->format('Y-m-d')] = $leave->leave_type.' Leave '.$comment;
                }
            }
        }
        
        return $dates;
    }

    public function getEmployeePunchCategoryCount($value='')
    {
        
        $data = DB::table($value['tableName'])
            ->select([
                DB::raw('count(as_id) as present'),
                DB::raw('SUM(ot_hour) as ot'),
                DB::raw('COUNT(CASE WHEN late_status =1 THEN 1 END) AS late'),
                DB::raw('COUNT(CASE WHEN remarks ="HD" THEN 1 END) AS halfday')
            ])
            ->where('as_id', $value['as_id'])
            ->where('in_date','>=', $value['firstDayMonth'])
            ->where('in_date','<=', $value['lastDayMonth'])
            ->first();
        $row['presentCount'] = $data->present??0;
        $row['lateCount'] = $data->late??0;
        $row['halfCount'] = $data->halfday??0;
        $row['otCount'] = ($value['as_ot']==1)?($data->ot??0):0;
        if($value['as_ot']==1){
            // check if Friday has extra OT
            //if($value['shift_roaster_status'] == 1 ){
                $fridayOt = collect($this->getEmployeeSpecialInfo($value))->sum('ot_hour');

                $row['otCount'] = $row['otCount'] + $fridayOt;
            //}

            $diffExplode = explode('.', $row['otCount']);
            $minutes = (isset($diffExplode[1]) ? $diffExplode[1] : 0);
            $minutes = floatval('0.'.$minutes);
            if($minutes > 0 && $minutes != 1){
                $min = (int)round($minutes*60);
                $minOT = min_to_ot();
                $minutes = $minOT[$min]??0;
            }

            $row['otCount'] = $diffExplode[0]+$minutes;
        }
        return $row;
    }

    public function getEmployeeMonthStartNEndInfo($value='')
    {
        $partial = 0;
        $empdojDay = date('d', strtotime($value['as_doj']));
        $empdojMonth = date('Y-m', strtotime($value['as_doj']));
        $totalDay = $value['totalDay'];
        $monthDayCount  = Carbon::parse($value['yearMonth'])->daysInMonth;
        $firstDateMonth = $value['yearMonth'].'-01';
        
        $lastDateMonth = $value['yearMonth'].'-'.$value['totalDay'];
        if($value['yearMonth'] == date('Y-m')){
            $lastDateMonth = date('Y-m-d');
            $totalDay = date('d');
        }
        if($empdojMonth == $value['yearMonth']){
            $totalDay = $totalDay - ((int) $empdojDay-1);
            $firstDateMonth = date('Y-m-d', strtotime($value['as_doj']));
        }elseif($empdojMonth > $value['yearMonth']){
            $firstDateMonth = '0000-00-00';
            $lastDateMonth = '0000-00-00';
            $totalDay = 0;
        }elseif($value['as_status'] != 1 && $value['as_status'] != 6 && $value['yearMonth'] > date('Y-m', strtotime($value['as_status_date']))){
            $firstDateMonth = '0000-00-00';
            $lastDateMonth = '0000-00-00';
            $totalDay = 0;
        }
        
        list($year,$month) = explode('-', $value['yearMonth']);

        if($value['as_status_date'] != null){
            $sDate = $value['as_status_date'];
            $sDay = Carbon::parse($sDate)->format('d');

            list($yearL,$monthL,$dateL) = explode('-',$value['as_status_date']);
            if($year == $yearL && $month == $monthL) {

                if($value['as_status'] == 1){
                    $firstDateMonth = $value['as_status_date'];
                    $calculateDay = $totalDay - ((int) $sDay-1);
                    if($calculateDay > 0){
                        $totalDay = $calculateDay;
                    }
                    
                    if(date('Y-m', strtotime($value['yearMonth'].'-01')) == date('Y-m') && date('t', strtotime($value['yearMonth'].'-01')) > date('d')){
                        $lastDateMonth = date('Y-m-d');
                    }else{
                        $lastDateMonth = date('Y-m-t', strtotime($value['yearMonth'].'-01'));
                    }
                }

                // left,terminate,resign, suspend, delete
                if(in_array($value['as_status'],[0,2,3,4,5,7]) != false) {      
                    $lastDateMonth = $value['as_status_date'];
                    $totalDay = date('d', strtotime($value['as_status_date']));
                    
                    if(($yearL.'-'.$monthL) == $value['yearMonth']){
                        if($empdojMonth == $value['yearMonth']){
                            $totalDay = ((int) $dateL - (int) $empdojDay);
                        }else{
                            $totalDay = ((int) $dateL-1);
                        }
                    }
                }
            }
        }
        
        if($monthDayCount > $totalDay){
            $partial = 1;
        }
        
        return [
            'empdojMonth' => $empdojMonth,
            'firstDayMonth' => $firstDateMonth,
            'lastDayMonth' => $lastDateMonth,
            'partial' => $partial,
            'totalDay' => $totalDay, 
            'monthDayCount' => $monthDayCount
        ];
    }

    public function attendanceRemovalOnOffDay($value, $date)
    {
        // present delete
        $present = DB::table($value['tableName'])
        ->where('as_id', $value['as_id'])
        ->whereIn('in_date', $date)
        ->delete();
        
        // delete undeclared attendance
        $attDate = DB::table($value['tableName'])
        ->where('as_id', $value['as_id'])
        ->where('in_date','>=', $value['firstDayMonth'])
        ->where('in_date','<=', $value['lastDayMonth'])
        ->pluck('in_date')->toArray();
        
        $dateMerge = array_merge($date, $attDate);
        $dateUnique = array_unique($dateMerge); 
        // absent delete
        $absent = DB::table('hr_absent')
        ->where('associate_id', $value['associate_id'])
        ->whereIn('date', $dateUnique)
        ->delete();

        DB::table('hr_attendance_undeclared')
        ->where('as_id', $value['as_id'])
        ->whereIn('punch_date', $attDate)
        ->delete();

        return 'success';
    }

    public function getEmployeePresentInfo($value='')
    {
        /*$allowedMonths = ['2024-03', '2024-04', '2024-05', '2024-06', '2024-07'];
        if($value['as_unit_id'] == 2 && in_array(date('Y-m', strtotime($value['firstDayMonth'])), $allowedMonths)){
            $yearMonth = explode('-', $value['firstDayMonth']);
            if(date('Y-m', strtotime($value['firstDayMonth'])) != date('Y-m')){
                $value['tableName'] = 'hr_att_temp';
            }
        }*/
        
        return DB::table($value['tableName'])
        ->where('as_id', $value['as_id'])
        ->where('in_date','>=', $value['firstDayMonth'])
        ->where('in_date','<=', $value['lastDayMonth'])
        ->orderBy('in_date')
        ->get();
    }

    public function getEmployeeOutsideInfo($value='')
    {
        $outsideInfo = DB::table('hr_outside')
        ->where('as_id', $value['associate_id'])
        ->where('start_date', '>=', $value['firstDayMonth'])
        ->where('end_date', '<=', $value['lastDayMonth'])
        ->where('status', 1)
        ->get();
        $dates = [];
        foreach ($outsideInfo as $key => $outside) {
            $period = CarbonPeriod::create($outside->start_date, $outside->end_date);
            foreach ($period as $date) {
                $dates[$date->format('Y-m-d')] = $outside->requested_location;
            }
        }
        
        return $dates;
    }

    public function getEmployeeSpecialInfo($value='')
    {
        return DB::table('hr_att_special')
        ->where('as_id', $value['as_id'])
        ->where('in_date','>=', $value['firstDayMonth'])
        ->where('in_date','<=', $value['lastDayMonth'])
        ->orderBy('in_date')
        ->get();
    }

    public function getEmployeeAbsentInfoWithComment($value='')
    {
        return DB::table('hr_absent')
        ->where('associate_id', $value['associate_id'])
        ->where('date','>=', $value['firstDayMonth'])
        ->where('date','<=', $value['lastDayMonth'])
        ->orderBy('date')
        ->pluck('comment', 'date');
    }

    public function getEmployeePresntOnFestivalHoliday($associateId, $startDate, $endDate = null)
    {
        $employee = get_employee_by_id($associateId);
        $attTable = get_att_table($employee->as_unit_id);
        return $attTable;
    }

    public function unitAbsentProcess($unitId, $dates)
    {
        try {
            if ($unitId == 1) {
                $getEmployees = Employee::with('shift')
                    ->where('as_status', 1)
                    ->whereIn('as_unit_id', [1, 4, 5, 9])
                    ->get()
                    ->keyBy('as_id');
            } else {
                $getEmployees = Employee::with('shift')
                    ->where('as_status', 1)
                    ->where('as_unit_id', $unitId)
                    ->get()
                    ->keyBy('as_id');
            }

            $getEmp = array_column($getEmployees->toArray(), 'as_id');
            $tableName = get_att_table($unitId);
            $getYearMonth = [];
            $insert = [];

            foreach ($dates as $date) {
                $year = Carbon::parse($date)->format('Y');
                $month = Carbon::parse($date)->format('m');
                $getYearMonth[] = $year.'-'.$month;

                $getData = DB::table($tableName)
                    ->select('as_id')
                    ->where('in_date', $date)
                    ->pluck('as_id')
                    ->toArray();

                $arrayDiff = array_values(array_diff($getEmp, $getData));

                // Make sure plucks are Collections and access them safely with ->get(...)
                $getLeaves = DB::table('hr_leave')
                    ->select('leave_ass_id', 'leave_from', 'leave_to')
                    ->where('leave_from', '<=', $date)
                    ->where('leave_to', '>=', $date)
                    ->where('leave_status', 1)
                    ->get()
                    ->keyBy('leave_ass_id');

                $getAbsents = DB::table('hr_absent')
                    ->select('associate_id', 'date')
                    ->where('date', $date)
                    ->pluck('date', 'associate_id'); // Collection

                $holidayRoasters = DB::table('holiday_roaster')
                    ->select('as_id', 'date', 'remarks')
                    ->where('date', $date)
                    ->whereIn('remarks', ['Holiday', 'OT'])
                    ->pluck('date', 'as_id'); // Collection keyed by as_id

                $yrHolidays = DB::table('hr_yearly_holiday_planner')
                    ->select('hr_yhp_unit', 'hr_yhp_dates_of_holidays', 'hr_yhp_open_status')
                    ->where('hr_yhp_unit', $unitId)
                    ->where('hr_yhp_dates_of_holidays', $date)
                    ->whereIn('hr_yhp_open_status', [0, 2])
                    ->pluck('hr_yhp_dates_of_holidays', 'hr_yhp_unit');

                $getShift = collect(); // ensure it's a Collection

                if ($date == date('Y-m-d') && count($arrayDiff) > 0) {
                    $day_of_date = Carbon::parse($date)->format('j');
                    $day_num = "day_".$day_of_date;
                    $getShift = DB::table("hr_shift_roaster")
                        ->where('shift_roaster_month', $month)
                        ->where('shift_roaster_year', $year)
                        ->whereIn("shift_roaster_user_id", $arrayDiff)
                        ->select([
                            $day_num,
                            'hr_shift.hr_shift_start_time',
                            'shift_roaster_user_id'
                        ])
                        ->leftJoin('hr_shift', function ($q) use ($day_num) {
                            $q->on('hr_shift.hr_shift_name', 'hr_shift_roaster.'.$day_num);
                        })
                        ->orderBy('hr_shift.hr_shift_id', 'desc')
                        ->get()
                        ->keyBy('shift_roaster_user_id');
                }

                foreach ($arrayDiff as $value) {
                    // safe access to employee from Collection
                    $getEmployee = $getEmployees->get($value); // returns null if not found

                    if ($getEmployee !== null) {
                        $flag = 0;
                        $eligible = 1;
                        $shiftFlag = 0;

                        // check rejoin date for maternity/left employee
                        if (!empty($getEmployee->as_status_date)) {
                            $sDate = $getEmployee->as_status_date;
                            $sYear = Carbon::parse($sDate)->format('Y');
                            $sMonth = Carbon::parse($sDate)->format('m');

                            if ($sYear == $year && $month == $sMonth) {
                                if ($date < $sDate) {
                                    $eligible = 0;
                                }
                            }
                        }

                        if ($eligible == 1) {
                            if ($date == date('Y-m-d')) {
                                // DO NOT reassign the outer $unitId - use a new variable
                                $empUnitId = $getEmployee->as_unit_id;

                                // safe fetch of shift row as object (or null)
                                $shift = $getShift->get($getEmployee->as_id) ?? null;

                                // check object and property existence before using
                                if (is_object($shift) && isset($shift->$day_num) && $shift->$day_num != null) {
                                    $startTime = $shift->hr_shift_start_time ?? null;
                                    $cShifStartTime = $startTime ? strtotime(date("H:i", strtotime($startTime))) : null;
                                    $shiftDateTime = $startTime ? date("Y-m-d H:i", strtotime($date.' '.$startTime)) : null;
                                } else {
                                    // fallback to relation shift object (also check it exists)
                                    $relShiftStart = data_get($getEmployee, 'shift.hr_shift_start_time'); // safe getter
                                    $cShifStartTime = $relShiftStart ? strtotime(date("H:i", strtotime($relShiftStart))) : null;
                                    $shiftDateTime = $relShiftStart ? date("Y-m-d H:i", strtotime($date.' '.$relShiftStart)) : null;
                                }

                                if ($shiftDateTime && $shiftDateTime > date('Y-m-d 11:00') && date('Y-m-d H:i') < date('Y-m-d 11:00')) {
                                    $shiftFlag = 1;
                                }
                            }

                            if ($date >= $getEmployee->as_doj && $shiftFlag == 0) {
                                // Use safe Collection access methods
                                $getHoliday = $holidayRoasters->get($getEmployee->associate_id) ?? null;
                                if ($getHoliday === null && ($getEmployee->shift_roaster_status ?? 0) == 0) {
                                    $getHoliday = $yrHolidays->get($getEmployee->as_unit_id) ?? null;
                                }

                                if ($getHoliday === null) {
                                    $getAbsent = $getAbsents->get($getEmployee->associate_id) ?? '';
                                    $getLeave = $getLeaves->get($getEmployee->associate_id) ?? '';

                                    if ($getLeave == '' && $getAbsent == '') {
                                        $insert[] = [
                                            'associate_id' => $getEmployee->associate_id,
                                            'hr_unit' => $getEmployee->as_unit_id,
                                            'date' => $date
                                        ];
                                    }
                                }
                            }
                        }
                    }
                }
            }

            if (count($insert) > 0) {
                $chunk = collect($insert)->chunk(100);
                foreach ($chunk as $n) {
                    DB::table('hr_absent')->insertOrIgnore(collect($n)->toArray());
                }
            }

            // active employee salary generate
            $getYearMonth = array_unique($getYearMonth);
            foreach ($getYearMonth as $yearMonthV) {
                $vYear = Carbon::parse($yearMonthV)->format('Y');
                $vMonth = Carbon::parse($yearMonthV)->format('m');

                if ($vMonth == date('m')) {
                    $totalDay = date('d');
                } else {
                    $totalDay = Carbon::parse($yearMonthV)->daysInMonth;
                }

                foreach ($getEmp as $emp) {
                    $queuesal = 'salarygenerate';
                    if ($unitId == 2) {
                        $queuesal = 'ceilsalarygenerate';
                    }

                    $queue = (new ProcessUnitWiseSalary($tableName, $vMonth, $vYear, $emp, $totalDay))
                        ->onQueue($queuesal)
                        ->delay(Carbon::now()->addSeconds(10));
                    dispatch($queue);
                }
            }

            // update cache
            cache_daily_operation($unitId);

        } catch (\Exception $e) {
            DB::table('error')->insert(['msg' => 'absent- '.$e->getMessage(), 'trace' => $e->getTraceAsString()]);
        }

    }

    public function unitAbsentProcessOld($unitId, $dates)
    {
        try {
            if($unitId == 1){
                $getEmployees = Employee::with('shift')
                ->where('as_status', 1)
                ->whereIn('as_unit_id', [1, 4, 5, 9])
                ->get()->keyBy('as_id');
            }else{
                $getEmployees = Employee::with('shift')
                ->where('as_status', 1)
                ->where('as_unit_id', $unitId)
                ->get()->keyBy('as_id');
            }
            $getEmp = array_column($getEmployees->toArray(), 'as_id');
            $tableName = get_att_table($unitId);
            $getYearMonth = [];
            $insert = [];
            foreach($dates as $date){
                $year = Carbon::parse($date)->format('Y');
                $month = Carbon::parse($date)->format('m');
                $getYearMonth[] = $year.'-'.$month;
                $getData = DB::table($tableName)
                ->select('as_id')
                ->where('in_date', $date)
                ->pluck('as_id')
                ->toArray(); 
                
                $arrayDiff = array_values(array_diff($getEmp, $getData));
                // $getEmployees = Employee::whereIn('as_id', $arrayDiff)->get()->keyBy('as_id');
                $getLeaves = DB::table('hr_leave')
                    ->select('leave_ass_id', 'leave_from', 'leave_to')
                    ->where('leave_from', '<=', $date)
                    ->where('leave_to', '>=', $date)
                    ->where('leave_status',1)
                    ->get()
                    ->keyBy('leave_ass_id');
                $getAbsents = DB::table('hr_absent')
                    ->select('associate_id', 'date')
                    ->where('date', $date)
                    ->pluck('date', 'associate_id');
                $holidayRoasters = DB::table('holiday_roaster')
                    ->select('as_id', 'date', 'remarks')
                    ->where('date', $date)
                    ->whereIn('remarks', ['Holiday', 'OT'])
                    ->pluck('date', 'as_id');
                $yrHolidays = DB::table('hr_yearly_holiday_planner')
                    ->select('hr_yhp_unit', 'hr_yhp_dates_of_holidays', 'hr_yhp_open_status')
                    ->where('hr_yhp_unit', $unitId)
                    ->where('hr_yhp_dates_of_holidays', $date)
                    ->whereIn('hr_yhp_open_status', [0, 2])
                    ->pluck('hr_yhp_dates_of_holidays', 'hr_yhp_unit');
                $getShift = [];
                if($date == date('Y-m-d') && count($arrayDiff) > 0){
                    $day_of_date = Carbon::parse($date)->format('j');
                    $day_num = "day_".$day_of_date;
                    $getShift= DB::table("hr_shift_roaster")
                    ->where('shift_roaster_month', $month)
                    ->where('shift_roaster_year', $year)
                    ->whereIn("shift_roaster_user_id", $arrayDiff)
                    ->select([
                        $day_num,
                        'hr_shift.hr_shift_start_time',
                        'shift_roaster_user_id'
                    ])
                    ->leftJoin('hr_shift', function($q) use($day_num) {
                        $q->on('hr_shift.hr_shift_name', 'hr_shift_roaster.'.$day_num);
                        // $q->where('hr_shift.hr_shift_unit_id', $unitId);
                    })
                    ->orderBy('hr_shift.hr_shift_id', 'desc')
                    ->get()
                    ->keyBy('shift_roaster_user_id');
                    // dd($arrayDiff, $getShift);
                }
                foreach ($arrayDiff as $key => $value) {
                    // $getEmployee = Employee::where('as_id', $value)->first();
                    $getEmployee = $getEmployees[$value]??null;
                    if($getEmployee != null){
                        $flag = 0;
                        $eligible = 1;
                        $shiftFlag = 0;

                        // check rejoin date for maternity/left employee
                        if($getEmployee->as_status_date != null){
                            $sDate = $getEmployee->as_status_date;
                            $sYear = Carbon::parse($sDate)->format('Y');
                            $sMonth = Carbon::parse($sDate)->format('m');

                            if($sYear == $year && $month == $sMonth){
                                if($date < $sDate){
                                    $eligible = 0;
                                }
                            }
                        }
                        if($eligible  == 1){
                            
                            if($date == date('Y-m-d')){
                                $unitId = $getEmployee->as_unit_id;
                                $shift = $getShift[$getEmployee->as_id]??'';
                                if(!empty($shift) && $shift->$day_num != null){
                                    $cShifStartTime = strtotime(date("H:i", strtotime($shift->hr_shift_start_time)));
                                    $shiftDateTime = date("Y-m-d H:i", strtotime($date.' '.$shift->hr_shift_start_time));
                                }
                                else{
                                    $cShifStartTime = strtotime(date("H:i", strtotime($getEmployee->shift['hr_shift_start_time'])));
                                    $shiftDateTime = date("Y-m-d H:i", strtotime($date.' '.$getEmployee->shift['hr_shift_start_time']));
                                }
                                if($shiftDateTime > date('Y-m-d 11:00') && date('Y-m-d H:i') < date('Y-m-d 11:00')){
                                    $shiftFlag = 1;
                                }
                            }

                            if($date >= $getEmployee->as_doj && $shiftFlag == 0){
                                // $getHoliday = HolidayRoaster::getHolidayYearMonthAsIdDateWiseRemarkMulti($year, $month, $getEmployee->associate_id, $date, ['Holiday', 'OT']);
                                $getHoliday = $holidayRoasters[$getEmployee->associate_id]??null;
                                if($getHoliday == null && $getEmployee->shift_roaster_status == 0){
                                    // $getHoliday = YearlyHolyDay::getCheckUnitDayWiseHolidayStatusMulti($getEmployee->as_unit_id, $date, [0, 2]);
                                    $getHoliday = $yrHolidays[$getEmployee->as_unit_id]??null;
                                }
                                
                                if($getHoliday == null){
                                    $getAbsent = $getAbsents[$getEmployee->associate_id]??'';
                                    $getLeave = $getLeaves[$getEmployee->associate_id]??'';
                                    if($getLeave == '' && $getAbsent == ''){
                                        // $status = $this->absentCreate($getEmployee->associate_id, $getEmployee->as_unit_id, $date);
                                        $insert[] = [
                                            'associate_id' => $getEmployee->associate_id,
                                            'hr_unit'  => $getEmployee->as_unit_id,
                                            'date'  => $date
                                        ];
                                    }
                                }
                            } 
                        }

                    }
                }
            }
            // dd($insert);
            // absent insert
            if(count($insert) > 0){
                $chunk = collect($insert)->chunk(100);
                foreach ($chunk as $key => $n) {        
                    DB::table('hr_absent')->insertOrIgnore(collect($n)->toArray());
                }
            }
            // active employee salary generate
            $getYearMonth = array_unique($getYearMonth);
            foreach ($getYearMonth as $yearMonthV) {
                $vYear = Carbon::parse($yearMonthV)->format('Y');
                $vMonth = Carbon::parse($yearMonthV)->format('m');

                if($vMonth == date('m')){
                    $totalDay = date('d');
                }else{
                    $totalDay = Carbon::parse($yearMonthV)->daysInMonth;
                }

                foreach ($getEmp as $emp) {
                    $queuesal = 'salarygenerate';
                    if($unitId == 2){
                        $queuesal = 'ceilsalarygenerate';
                    }

                    $queue = (new ProcessUnitWiseSalary($tableName, $vMonth, $vYear, $emp, $totalDay))
                    ->onQueue($queuesal)
                    ->delay(Carbon::now()->addSeconds(10));
                    dispatch($queue);
                }

            }
            // update cache
            cache_daily_operation($unitId);
            
        } catch (\Exception $e) {
            DB::table('error')->insert(['msg' => 'absent- '.$e->getMessage()]);
        }
    }
}