<?php

namespace App\Repository\Hr;

use App\Contracts\Hr\JobCardInterface;
use App\Models\Employee;
use App\Models\Hr\HolidayRoaster;
use App\Models\Hr\HrMonthlySalary;
use App\Models\Hr\Leave;
use App\Models\Hr\Unit;
use App\Repository\Hr\AttendanceProcessRepository;
use App\Repository\Hr\ShiftRepository;
use Carbon\Carbon;
use DB;
use Illuminate\Support\Collection;

class JobCardRepository
{
    protected $attProcess;
    protected $shiftRepository;
    
    public function __construct()
    {
        ini_set('zlib.output_compression', 1);
        $this->attProcess = new AttendanceProcessRepository;
        $this->shiftRepository = new ShiftRepository;
    }

    public function jobCardByMonth($value='')
    {
        $employee = Employee::where('associate_id', $value['associate'])->first(['as_id', 'as_doj', 'as_unit_id', 'associate_id', 'as_status_date', 'as_ot', 'shift_roaster_status', 'as_emp_type_id', 'as_designation_id', 'as_subsection_id', 'as_location', 'as_status', 'as_oracle_code', 'as_name', 'as_section_id', 'as_gender', 'as_line_id', 'as_floor_id']);
        
        $row = [];
        $row['yearMonth'] = $value['month_year'];
        $row['month'] = date('m', strtotime($value['month_year']));
        $row['year'] = date('Y', strtotime($value['month_year']));
        $row['totalDay'] = Carbon::parse($row['yearMonth'])->daysInMonth;
        $row['tableName'] = get_att_table($employee['as_unit_id']);
        $row['modelName'] = get_att_model($employee['as_unit_id']);
        $tbMap = [
            'mode'   => 'hr_att_temp',
            'modify' => 'hr_att_modification',
        ];
        $row['params_tb'] = $value['tb']??null;

        $row['tb'] = isset($value['tb']) && $value['tb'] !== 'null'
            ? ($tbMap[$value['tb']] ?? $row['tableName'])
            : $row['tableName'];
        $row = array_merge($row, $employee->toArray());

        $basicInfo = $this->attProcess->getEmployeeMonthStartNEndInfo($row);
        $row = array_merge($row, $basicInfo);
        return $this->makeJobCard($row);
    }

    protected function makeJobCard($value='')
    {
        // month lock check
        if(isset($value['as_location']) && in_array($value['as_location'], [12, 13])) {
            $lock['unit_id'] = 1;
        }else {
            $lock['unit_id']  = $value['as_unit_id'];
        }
        
        $lock['month']  = $value['month'];
        $lock['year']  = $value['year'];
        $data['lock'] = monthly_activity_close($lock);
        $value['lock_status'] = $data['lock'];
        if($data['lock'] == 1) {
            // check modify
            $checkModifyAtt = DB::table('hr_salary_modify_log')
                ->where('unit_id', $value['as_unit_id'])
                ->where('s_month', $value['month'])
                ->where('s_year', $value['year'])
                ->where('status', 2)
                ->exists();
            if($checkModifyAtt) {
                if($value['params_tb'] == 'null' || $value['params_tb'] == null) {
                    $value['tb'] = 'hr_att_modification';
                } elseif($value['params_tb'] == 'mode') {
                    $value['tb'] = $value['tableName'];
                }
            }
        }

        $leaveDate = $this->attProcess->getEmployeeLeaveData($value);
        if($value['yearMonth'] < date('Y-m')){
            $value = $this->employeePreviousBasicInfo($value);
        }
        ksort($leaveDate);
        $rosterPlanner = $this->attProcess->getEmployeeRosterPlannerDateWithKey($value, [0,1,2]);
        $otDate = $rosterPlanner['ot'];
        $holidayDate = $rosterPlanner['holiday'] + $rosterPlanner['ot'];
        $holidayDate = array_diff_key($holidayDate, $leaveDate); 
        ksort($holidayDate);
        
        $otPresentDate = $rosterPlanner['presentOt'];
        ksort($otPresentDate);

        $generalDate = $rosterPlanner['general'];
        ksort($generalDate);

        $offDay = ($holidayDate + $leaveDate);
        // outside work
        $outsideDate = $this->attProcess->getEmployeeOutsideInfo($value);
        // present info
        $value['tableName'] = isset($value['tb']) && $value['tb'] != null?$value['tb']:$value['tableName'];
        $getPresent = $this->attProcess->getEmployeePresentInfo($value);

        $presentInDate = collect($getPresent)->keyBy('in_date');
        $presentDiffDate = array_diff_key($presentInDate->toArray(), $offDay);
        $presentDate = array_diff_key($presentDiffDate, $outsideDate);
        $presentKeyDate = array_keys($presentDiffDate);
        $otHour = 0;
        if($value['as_ot']==1){
            $otHour = collect($presentDate)->sum('ot_hour');
            
        }
        // special attendance for check if Friday has extra OT
        $specialAttDate = [];
        if($value['as_ot']==1){
            $specialInfo = $this->attProcess->getEmployeeSpecialInfo($value);
            $specialAttDate = collect($specialInfo)->keyBy('in_date');
            $fridayOt = collect($specialInfo)->sum('ot_hour');
            $otHour = $otHour + $fridayOt;
        }

        $value['otHour'] = $otHour;
        $totalAbsent = $value['totalDay'] - (count($leaveDate) + count($holidayDate) + count($presentDiffDate));
        $value['totalAbsent'] = $totalAbsent < 0?0:$totalAbsent;
        $value['totalPresent'] = count($presentDiffDate);
        if($value['yearMonth'] < date('Y-m')){
            // $value = $this->employeePreviousInfo($value);
            $value = $this->employeePreviousSalaryInfo($value);
        }
        // absent info
        $absentDate = $this->attProcess->getEmployeeAbsentInfoWithComment($value);
        
        $data['edit_permission'] = auth()->user()->can('Job Card Edit')?1:0;
        $data['as_status_name'] = emp_status_name($value['as_status']);
        $data['info'] = $value;
        $data['leaveDate'] = $leaveDate;
        $data['otDate'] = $otDate;
        $data['holidayDate'] = $holidayDate;
        $data['otPresentDate'] = $otPresentDate;
        $data['generalDate'] = $generalDate;
        $data['offDay'] = $offDay;
        $data['presentDate'] = $presentDate;
        $data['outsideDate'] = $outsideDate;
        $data['presentKeyDate'] = $presentKeyDate;
        $data['specialAttDate'] = $specialAttDate;
        $data['absentDate'] = $absentDate;
        $data['unit'] = unit_by_id();
        $data['section'] = section_by_id();
        $data['designation'] = designation_by_id();
        $data['line'] = line_by_id();
        $data['floor'] = floor_by_id();
        $data['getShift'] = $this->shiftRepository->getMonthlyShiftPropertiesByEmployee($value['associate_id'], date('Y-m', strtotime($value['yearMonth'])));
        foreach ($data['getShift'] as $date => $q) {
            $day = date('D', strtotime($date));
            $breakMiniute = '';
            $desFlag = 0;
            if($q->break_rules != null && $data['lock'] == 1){
                foreach ($q->break_rules as $key => $break_rules) {
                    if(!in_array($day, explode(',', $break_rules['days']))){
                        continue;
                    }
                    if($break_rules['designations'] != null){
                        if(!in_array($value['as_designation_id'], explode(',', $break_rules['designations']))){
                            continue;
                        }else{
                            $desFlag = 1;
                        }
                    }
                    
                    if($break_rules['start_date'] == null && $break_rules['end_date'] == null){
                        $breakMiniute = $break_rules['break_time'];
                    }elseif($break_rules['end_date'] == null){
                        $breakMiniute = $break_rules['break_time'];
                    }elseif($date >= $break_rules['start_date'] && $date <= $break_rules['end_date']){
                        $breakMiniute = $break_rules['break_time'];
                    }
                    if($desFlag == 1){
                        break;
                    }
                }
            }
            if($breakMiniute != ''){
                $data['getShift'][$date]->time = clone $data['getShift'][$date]->time;
                $data['getShift'][$date]->time->hr_shift_break_time = $breakMiniute;
            }
        }
        
        return $data;
    }
    public function employeePreviousInfo($value='')
    {
        if(isset($value['tb']) && $value['tb'] == 'hr_att_temp'){
            $salary = DB::table('hr_salary_temp')
            ->where('as_id', $value['associate_id'])
            ->where('month', $value['month'])
            ->where('year', $value['year'])
            ->first();
        }else{
            $salary = HrMonthlySalary::
            where('as_id', $value['associate_id'])
            ->where('month', $value['month'])
            ->where('year', $value['year'])
            ->first();
        }
        // $salary = HrMonthlySalary::
        //     where('as_id', $value['associate_id'])
        //     ->where('month', $value['month'])
        //     ->where('year', $value['year'])
        //     ->first();
        
        if($salary != null){
            $subSection = subSection_by_id();
            $value['as_designation_id'] = $salary->designation_id??$value['as_designation_id'];
            $value['as_section_id'] = $subSection[$salary->sub_section_id]['hr_subsec_section_id']??$value['as_section_id'];
            $value['as_unit_id'] = $salary->unit_id??$value['as_unit_id'];
            $value['as_ot'] = $salary->ot_status??$value['as_ot'];
            $value['otHour'] = $salary->ot_status == 1?$salary->ot_hour:$value['otHour'];
            $value['totalPresent'] = $salary->present??$value['totalPresent'];
            $value['totalAbsent'] = $salary->absent??$value['totalAbsent'];
            $value['tableName'] = get_att_table($value['as_unit_id']);
            $value['modelName'] = get_att_model($value['as_unit_id']);
        }
        return $value;
    }

    public function employeePreviousBasicInfo($value='')
    {
        // $allowedMonths = ['2024-03', '2024-04', '2024-05', '2024-06', '2024-07'];
        // if ($value['as_unit_id'] == 2 && in_array(date('Y-m', strtotime($value['year'].'-'.$value['month'].'-01')), $allowedMonths)) {
        $selectColumns = [
            'as_id', 'designation_id', 'sub_section_id', 'unit_id', 
            'ot_status', 'ot_hour', 'present', 'absent', 'roaster_status'
        ];

        $salaryQuery = null;
        if (isset($value['tb'])) {
            if ($value['tb'] === 'hr_att_temp') {
                $salaryQuery = DB::table('hr_salary_temp');
            } elseif ($value['tb'] === 'hr_att_modification') {
                if($value['lock_status'] == 1) {
                    $salaryQuery = DB::table('hr_salary_modification');
                }else {
                    $salaryQuery = null; // explicitly no query
                }
            } else {
                $salaryQuery = HrMonthlySalary::query();
            }
        } else {
            $salaryQuery = HrMonthlySalary::query();
        }

        // Execute the query only if it's defined
        $salary = $salaryQuery
            ? $salaryQuery->select($selectColumns)
                          ->where('as_id', $value['associate_id'])
                          ->where('month', $value['month'])
                          ->where('year', $value['year'])
                          ->first()
            : null;
        /*if (isset($value['tb']) && $value['tb'] == 'hr_att_temp') {
            $salary = DB::table('hr_salary_temp')
            ->select('as_id', 'designation_id', 'sub_section_id', 'unit_id', 'ot_status', 'ot_hour', 'present', 'absent', 'roaster_status')
            ->where('as_id', $value['associate_id'])
            ->where('month', $value['month'])
            ->where('year', $value['year'])
            ->first();
        }else{
            $salary = HrMonthlySalary::
            select('as_id', 'designation_id', 'sub_section_id', 'unit_id', 'ot_status', 'ot_hour', 'present', 'absent', 'roaster_status')
            ->where('as_id', $value['associate_id'])
            ->where('month', $value['month'])
            ->where('year', $value['year'])
            ->first();
        }*/
        /*$salary = HrMonthlySalary::
            select('as_id', 'designation_id', 'sub_section_id', 'unit_id', 'ot_status', 'ot_hour', 'present', 'absent', 'roaster_status')
            ->where('as_id', $value['associate_id'])
            ->where('month', $value['month'])
            ->where('year', $value['year'])
            ->first();*/
        
        if($salary != null){
            $subSection = subSection_by_id();
            $value['as_designation_id'] = $salary->designation_id??$value['as_designation_id'];
            $value['as_section_id'] = $subSection[$salary->sub_section_id]['hr_subsec_section_id']??$value['as_section_id'];
            $value['as_unit_id'] = $salary->unit_id??$value['as_unit_id'];
            $value['as_ot'] = $salary->ot_status??$value['as_ot'];
            $value['tableName'] = get_att_table($value['as_unit_id']);
            $value['modelName'] = get_att_model($value['as_unit_id']);
            if($salary->roaster_status != null){
                $value['shift_roaster_status'] = $salary->roaster_status??$value['shift_roaster_status'];
            }
        }
        $value['getSalary'] = $salary;
        return $value;
    }

    public function employeePreviousSalaryInfo($value='')
    {
        if($value['getSalary'] != null){
            $salary = $value['getSalary'];
            $value['otHour'] = $salary->ot_status == 1?$salary->ot_hour:$value['otHour'];
            $value['totalPresent'] = $salary->present??$value['totalPresent'];
            $value['totalAbsent'] = $salary->absent??$value['totalAbsent'];
            unset($value['getSalary']);
        }
        return $value;
    }
}