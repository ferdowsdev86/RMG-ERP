<?php

namespace App\Http\Controllers\Hr\Operation;

use App\Helpers\EmployeeHelper;
use App\Http\Controllers\Controller;
use App\Jobs\ProcessAttendanceFile;
use App\Jobs\ProcessUnitWiseSalary;
use App\Models\Employee;
use App\Models\Hr\Absent;
use App\Models\Hr\AttendanceHistory;
use App\Models\Hr\HolidayRoaster;
use App\Models\Hr\HrLateCount;
use App\Models\Hr\ShiftRoaster;
use App\Models\Hr\YearlyHolyDay;
use App\Repository\Hr\BillAnnounceRepository;
use App\Repository\Hr\OvertimeRepository;
use App\Repository\Hr\SalaryRepository;
use App\Repository\Hr\ShiftRepository;
use Carbon\Carbon;
use DB;
use Illuminate\Http\Request;

class JobCardController extends Controller
{
    protected $billProcess;
    protected $shiftRepository;
    protected $overtimeRepository;
    protected $salaryRepository;
    public function __construct(BillAnnounceRepository $billProcess, ShiftRepository $shiftRepository, OvertimeRepository $overtimeRepository, SalaryRepository $salaryRepository)
    {
        ini_set('zlib.output_compression', 1);
        $this->billProcess = $billProcess;
        $this->shiftRepository = $shiftRepository;
        $this->overtimeRepository = $overtimeRepository;
        $this->salaryRepository = $salaryRepository;
    }
    public function singleUpdate(Request $request)
    {
        $data['type'] = 'error';

        DB::beginTransaction();
        try {
            $value = [];
            $input = $request->all();
            $date = $input['date'];
            $activity = $input['activity'];
            // return $activity;
            $info = $activity['info'];
            $shift = $input['shift_bill']['time'];

            if($input['manual'] == true){
                $value['remarks'] = 'BM';
            }
            $value['as_id'] = $info['as_id'];
            $value['hr_shift_code'] = $shift['hr_shift_code'];
            $value['line_id'] = $activity['lineId'];
            $value['ot_hour'] = 0;
            // set in, out time
            $intime = $input['intime'];
            $outtime = $input['outtime'];
            $attModel = $info['modelName'];
            $checkDay = 'open';
            $status = 1; //present
            // check OT day
            if($activity['otDate'] && array_key_exists($date, $activity['otDate'])){
                $checkDay = 'OT';
                $status = 2; //ot
            }
            // in time
            if (strpos($intime, ':') !== false) {
                list($one,$two,$three) = array_pad(explode(':',$intime),3,0);
                if((int)$one+(int)$two+(int)$three == 0) {
                    $intime = null;
                }
            }else{
                $intime = null;
            }
            // out time
            if (strpos($outtime, ':') !== false) {
                list($one,$two,$three) = array_pad(explode(':',$outtime),3,0);
                if((int)$one+(int)$two+(int)$three == 0) {
                    $outtime = null;
                }
            }else{
                $outtime = null;
            }

            $absentData = [
                'associate_id' => $info['associate_id'],
                'date' => $date
            ];
            $empData = [
                'as_id' => $info['as_id'],
                'in_date' => $date
            ];
            $value['late_status'] = 1;
            if($input['id'] != null){
                $attendance = $attModel::findOrFail($input['id']);
            }
            if($intime == null && $outtime == null){                
                if($checkDay == 'open'){
                    Absent::insertOrIgnore($absentData);
                }
                // remove attendance
                if($input['id'] != null){
                    $attendance->delete();
                }
                // remove bill
                $this->billProcess->removeBillAnncement($empData);
                $status = 0; //absent
            }else{
                $empIntime = $intime;
                if($intime == null){
                    $empIntime = $shift['hr_shift_start_time'];
                    $value['remarks'] = 'DSI';
                }

                $value['in_time'] = $date.' '.$empIntime;
                $value['out_time'] = $date.' '.$outtime;
                if($outtime == null){
                    $value['out_time'] = null;
                }

                // late status
                if($checkDay == 'OT'){
                    $value['late_status'] = 0;
                }else if($intime != null){
                    $value['in_unit'] = $info['as_unit_id'];
                    $value['late_status'] = $this->getLateStatus($info['as_unit_id'], $shift['hr_shift_name'], $date, $intime, $shift['hr_shift_start_time']);
                }

                // out time check
                if($outtime != null){
                    $value['out_unit'] = $info['as_unit_id'];
                    if($intime != null) {
                        // out time is tomorrow
                        if(strtotime(date("Y-m-d H:i:s", strtotime("+2 hours", strtotime($intime)))) > strtotime($outtime)) {
                            $dateModify = date("Y-m-d", strtotime("+1 day", strtotime($date)));
                            $value['out_time'] = $dateModify.' '.$outtime;
                        }
                    }
                }

                $value['in_date'] = $date;

                //check OT hour if out time exist
                $shiftBill = json_decode(json_encode($input['shift_bill']));
                if($intime != null && $outtime != null && $info['as_ot'] != 0){
                    $punch = (object)$value;
                    $employee = (object)$info;
                    $value['ot_hour'] = $this->overtimeRepository->calculateOvertime($punch, $employee, $shiftBill);
                }
                
                // attendance process
                $att = DB::table($info['tableName'])->where($empData)->first();
                if($input['id'] != null){
                    $value['updated_by'] = auth()->user()->associate_id;
                    // DB::table($info['tableName'])->where($empData)->update($value);
                    $attendance->update($value);
                }else{
                    $value['created_by'] = auth()->user()->associate_id;
                    // DB::table($info['tableName'])->insert($value);
                    $input['id'] = $attModel::create($value)->id;

                }
                // bill process
                $employeeValue = array_merge($info, $value);
                $this->billProcess->makeBillProcess($employeeValue, $shiftBill);
                // absent delete
                Absent::where($absentData)->delete();
            }
            if($input['type'] == 'individual'){
                $data = $this->salaryRepository->employeeMonthlySalaryProcess($info['as_id'], $info['month'], $info['year'], $info['totalDay']);
            }else{
                $data['type'] = 'success';
                $data['message'] = 'Successfully store';
            }
            DB::commit();
            $data['ot'] = $value['ot_hour'];
            $data['late'] = $value['late_status'];
            $data['status'] = $status;
            $data['intime'] = $intime;
            $data['outtime'] = $outtime;
            $data['id'] = $status == 0?'':$input['id'];
            return Response()->json($data);
        } catch (\Exception $e) {
            DB::rollback();
            $data['message'] = $e->getMessage();
            return Response()->json($data);
        }
    }

    public function getLateStatus($unit,$shift_name,$date,$intime,$shift_start)
    {
        $getLateCount = HrLateCount::getUnitShiftIdWiseCheckExists($unit, $shift_name);
        
        if($getLateCount != null){
            if(date('Y-m-d', strtotime($date))>= $getLateCount->date_from && date('Y-m-d', strtotime($date)) <= $getLateCount->date_to){
                $lateTime = $getLateCount->value;
            }else{
                $lateTime = $getLateCount->default_value;
            }
        }else{
            $lateTime = 2;
        }
        $addMin = '+'.$lateTime.' minute';
        $shiftinTime = strtotime(date('H:i:s', strtotime($addMin, strtotime($shift_start))));
        if(strtotime(date('H:i:s', strtotime($intime))) > $shiftinTime){
            $late = 1;
        }else{
            $late = 0;
        }
        return $late;
    }

    public function individualSalaryProcess(Request $request)
    {
        $input = $request->all();
        $info = $input['info'];
        try {
            $data = $this->salaryRepository->employeeMonthlySalaryProcess($info['as_id'], $info['month'], $info['year'], $info['totalDay']);
            return $data;
        } catch (\Exception $e) {
            $data['type'] = 'error';
            $data['message'] = $e->getMessage();
            return $data;
        }
    }

    public function unitWiseShift(Request $request)
    {
        try {
            return DB::select("SELECT
                    s1.hr_shift_id,
                    s1.hr_shift_name,
                    s1.hr_shift_code,
                    s1.hr_shift_start_time,
                    s1.hr_shift_end_time,
                    s1.hr_shift_break_time
                    FROM hr_shift s1
                    LEFT JOIN hr_shift s2
                    ON (s1.hr_shift_unit_id = s2.hr_shift_unit_id AND s1.hr_shift_name = s2.hr_shift_name AND s1.hr_shift_id < s2.hr_shift_id)
                    LEFT JOIN hr_unit AS u
                    ON u.hr_unit_id = s1.hr_shift_unit_id
                    WHERE s2.hr_shift_id IS NULL AND s1.hr_shift_unit_id= $request->as_unit_id");
        } catch (\Exception $e) {
            return $e->getMessage();
            return 'error';
        }
    }

    public function otStore(Request $request)
    {
        $input = $request->all();
        $data['type'] = 'error';
        DB::beginTransaction();
        try {
            $shiftProperty = $this->shiftRepository->getTodaysShiftPropertiesByName($input['as_unit_id'], $input['in_date'], $input['shift']['ot_shift']);
            $shift = $shiftProperty->time;

            $dt = array(
                'in_date' => $input['in_date'],
                'as_id' => $input['as_id'],
                'hr_shift_code' => $shift->hr_shift_code
            );

            $start =  $input['in_date']." ".$shift->hr_shift_start_time;
            $intime =  $input['in_date']." ".($input['in_time']??'');
            $outtime =  $input['in_date']." ".($input['out_time']??'');

            $otHour = 0;
            if($intime != '' && $outtime != ''){
                $otHour = $this->fullot($intime, $start, $outtime,  $shift->hr_shift_break_time);
            }
            $dt['ot_hour'] = $otHour;
            $dt['in_time'] = $intime;
            $dt['out_time'] = $outtime;
            
            DB::table('hr_att_special')->insert($dt);
            $tableName = get_att_table($input['as_unit_id']);
            if($otHour > 0){
                $month = date('m', strtotime($input['in_date']));
                $year = date('Y', strtotime($input['in_date']));
                $totalDay = date('t', strtotime($input['in_date']));
                $data = $this->salaryRepository->employeeMonthlySalaryProcess($input['as_id'], $month, $year, $totalDay); 
            }
            $data['type'] = 'success';
            $data['value'] = $dt;
            $data['url'] = url()->previous();
            DB::commit();
            return Response()->json($data);
        } catch (\Exception $e) {
            DB::rollback();
            $data['message'] = $e->getMessage();
            return Response()->json($data);
        }
    }

    public function spOtUpdate(Request $request)
    {
        $input = $request->all();
        // return $input;
        $data['type'] = 'error';
        DB::beginTransaction();
        try {
            $shiftProperty = $this->shiftRepository->getShiftPropertiesByTodaysSingleCode($input['hr_shift_code'], $input['in_date']);
            $shift = $shiftProperty->time;

            $dt = array(
                'in_date' => $input['in_date'],
                'as_id' => $input['as_id'],
                'hr_shift_code' => $shift->hr_shift_code
            );

            $start =  $input['in_date']." ".$shift->hr_shift_start_time;
            $intime =  $input['in_date']." ".($input['in_time']??'');
            $outtime =  $input['in_date']." ".($input['out_time']??'');

            $otHour = 0;
            if($intime != '' && $outtime != ''){
                $otHour = $this->fullot($intime, $start, $outtime,  $shift->hr_shift_break_time);
            }
            $dt['ot_hour'] = $otHour;
            $dt['in_time'] = $intime;
            $dt['out_time'] = $outtime;
            
            DB::table('hr_att_special')->where('id', $input['id'])->update($dt);
            $month = date('m', strtotime($input['in_date']));
            $year = date('Y', strtotime($input['in_date']));
            $totalDay = date('t', strtotime($input['in_date']));
            $data = $this->salaryRepository->employeeMonthlySalaryProcess($input['as_id'], $month, $year, $totalDay);
            $data['ot'] = $otHour;
            DB::commit();
            return Response()->json($data);
        } catch (\Exception $e) {
            DB::rollback();
            $data['message'] = $e->getMessage();
            return Response()->json($data);
        }
    }

    public function fullot($start, $shift_start, $end, $break)
    {
        $start = $start < $shift_start? $shift_start:$start;
        $diff = (strtotime($end) - (strtotime($start) + ($break*60)))/3600;
        $diff = $diff < 0 ? 0:$diff;

        $part    = explode('.', $diff);
        $minutes = (isset($part[1]) ? $part[1] : 0);
        $minutes = floatval('0.'.$minutes);
        // return $minutes;
        if($minutes > 0.16667 && $minutes <= 0.75) $minutes = $minutes;
        else if($minutes >= 0.75) $minutes = 1;
        else $minutes = 0;
        
        if($minutes > 0 && $minutes != 1){
            $min = (int)round($minutes*60);
            $minOT = min_to_ot();
            $minutes = $minOT[$min]??0;
        }

        $overtimes = $part[0] + $minutes;
        $overtimes = number_format((float)$overtimes, 3, '.', '');

        return  $overtimes;
    }

    public function singleShiftChange(Request $request)
    {
        $input = $request->all();
        
        $data['type'] = 'error';
        try {
            $year = date('Y', strtotime($input['date']));
            $month = date('n', strtotime($input['date']));
            $day= date('j', strtotime($input['date']));
            $day= "day_".$day;
            $shiftProperty = $this->shiftRepository->getShiftPropertiesByTodaysSingleCode($input['shift_code'], $input['date']);
            $shift = $shiftProperty->time;
            if($shift != null){
                $shiftEndTime = $shift->hr_shift_end_time;
                $shifttime2 = intdiv($shift->hr_shift_break_time, 60).':'. ($shift->hr_shift_break_time % 60);

                $secsShift = strtotime($shifttime2)-strtotime("00:00:00");
                $hrShiftEnd = date("H:i",strtotime($shiftEndTime)+$secsShift); 
                $shift->startout = date('H:i', strtotime($shift->hr_shift_start_time)).' - '.$hrShiftEnd;
                $data['shift'] = $shift;
                // return $shift;
                $roster = ShiftRoaster::where('shift_roaster_user_id', $input['as_id'])
                ->where('shift_roaster_year', $year)
                ->where('shift_roaster_month', $month)
                ->first();
                if($roster != null){
                    $roster->update([$day => $shift->hr_shift_name]);
                    $getId = $roster->shift_roaster_id;
                }else{
                    $getId = ShiftRoaster::create([
                        'shift_roaster_associate_id' => $input['shift_roaster_associate_id'],
                        'shift_roaster_user_id' => $input['as_id'],
                        'shift_roaster_year' => $year,
                        'shift_roaster_month' => $month,
                        $day => $shift->hr_shift_name
                    ])->shift_roaster_id;
                }

                $data['value'] = $this->attendanceReCalculation($input['as_id'], $input['date']);
            }
            $data['type'] = 'success';
            $data['msg'] = 'Successfully Change Shift';
            return $data;
        } catch (\Exception $e) {
            $data['msg'] = $e->getMessage();
            return $data;
        }
    }

    public function absentReason(Request $request)
    {
        $input = $request->all();
        $data['type'] = 'error';
        try {
            Absent::updateOrCreate(
                [
                    'associate_id' => $input['associate_id'],
                    'date' => $input['date'],
                ],
                [
                    'hr_unit' => $input['hr_unit'],
                    'comment' => $input['comment'],
                ]
            );
            $data['type'] = 'success';
            $data['message'] = 'Successfully change absent reason';
            return Response()->json($data);
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
            return Response()->json($data);
        }
    }

    public function attendanceReCalculation($asId, $recordDate)
    {
        // get two days attendance 

        try {
            $today = date('Y-m-d', strtotime($recordDate));
            $tomorrow  = date('Y-m-d', strtotime($today. ' +1 day'));
            $getAttendance = AttendanceHistory::where('as_id', $asId)
            ->whereBetween('att_date', [$today, $tomorrow])
            ->get();
            $as_info = Employee::where('as_id', $asId)->first();
            $unit = $as_info->as_unit_id;
            $getAtt = '';
            $unitId = $as_info->as_unit_id;
            $tableName = get_att_table($unitId);
            $queueName = 'default';
            // return ($getAttendance);
            if(count($getAttendance) > 0 && $as_info != null){
                
                if($as_info->as_unit_id == 2){
                    $queueName = 'ceilatt';
                }
                $data = [];
                foreach ($getAttendance as $att) {
                    $checktime = $att->raw_data;
                    $punch_date = date('Y-m-d', strtotime($checktime));
                    $day_of_date = date('j', strtotime($checktime));
                    $day_num = "day_".$day_of_date;
                    $month = date('m', strtotime($checktime));
                    $year = date('Y', strtotime($checktime));

                    if($as_info->as_ot == 1 && in_array($unitId, [1, 4, 5])){
                       if(!in_array($as_info->as_unit_id, [1,4,5])){
                            $msg[] = $as_info->associate_id." - ".$today." This employee assign other unit";
                            continue;
                        }
                    }else if($as_info->as_ot == 1 && $as_info->as_unit_id != $unitId){
                        $msg[] = $as_info->associate_id." - ".$today." This employee assign other unit";
                        continue;
                    }
                    // check lock month
                    $checkL['month'] = $month;
                    $checkL['year'] = $year;
                    $checkL['unit_id'] = $as_info->as_unit_id;
                    $checkLock = monthly_activity_close($checkL);
                    if($checkLock == 1){
                        $msg[] = $as_info->associate_id." - ".$today." Month Activity Lock";
                        continue;
                    }
                    $today = date("Y-m-d", strtotime($checktime));

                     //dd($today);exit;
                    // leave check individual
                    $getLeave = DB::table('hr_leave')
                    ->where('leave_ass_id', $as_info->associate_id)
                    ->where('leave_from', '<=', $today)
                    ->where('leave_to', '>=', $today)
                    ->where('leave_status',1)
                    ->first();

                    if($getLeave != null){
                        $msg[] = $as_info->associate_id." - ".$today." Leave for this employee";
                        continue;
                    }
                    $checkHolidayFlag = 0;
                    // check holiday individual
                    $getHoliday = HolidayRoaster::getHolidayYearMonthAsIdDateWise($year, $month, $as_info->associate_id, $today);
                     //dd($getHoliday);exit;
                    if($getHoliday != null && $getHoliday->remarks == 'Holiday'){
                        $checkHolidayFlag = 1;
                        // $msg[] = $as_info->associate_id." - ".$today." Holiday for roster this employee";
                        // continue;
                    }else if($getHoliday == null){
                        if($as_info->shift_roaster_status == 0){
                            $getYearlyHoliday = YearlyHolyDay::getCheckUnitDayWiseHoliday($as_info->as_unit_id, $today);
                             //dd($getYearlyHoliday);exit;
                            if($getYearlyHoliday != null && $getYearlyHoliday->hr_yhp_open_status == 0){
                                $checkHolidayFlag = 1;
                                // $msg[] = $as_info->associate_id." - ".$today." Holiday for this employee";
                                // continue;
                            }
                        }
                    }

                    $shift= DB::table("hr_shift_roaster")
                    ->where('shift_roaster_month', $month)
                    ->where('shift_roaster_year', $year)
                    ->where("shift_roaster_user_id", $as_info->as_id)
                    ->select([
                        $day_num,
                        'hr_shift.hr_shift_name',
                        'hr_shift.hr_shift_id',
                        'hr_shift.hr_shift_start_time',
                        'hr_shift.hr_shift_end_time',
                        'hr_shift.hr_shift_code',
                        'hr_shift.hr_shift_break_time',
                        'hr_shift.hr_shift_night_flag',
                        'hr_shift.bill_eligible'

                    ])
                    ->leftJoin('hr_shift', function($q) use($day_num, $unitId) {
                        $q->on('hr_shift.hr_shift_name', 'hr_shift_roaster.'.$day_num);
                        $q->where('hr_shift.hr_shift_unit_id', $unitId);
                    })
                    ->orderBy('hr_shift.hr_shift_id', 'desc')
                    ->first();

                    if(!empty($shift) && $shift->$day_num != null){
                        $shift_name= $shift->hr_shift_name;
                        $shift_code= $shift->hr_shift_code;
                        $shift_start_time= $shift->hr_shift_start_time;
                        $shift_end_time= $shift->hr_shift_end_time;
                        $shift_break_time= $shift->hr_shift_break_time;
                        $shift_night_flag = $shift->hr_shift_night_flag;
                        $billEligible = $shift->bill_eligible;
                    }
                    else{
                        $shift_name= $as_info->shift['hr_shift_name'];
                        $shift_code= $as_info->shift['hr_shift_code'];
                        $shift_start_time= $as_info->shift['hr_shift_start_time'];
                        $shift_end_time= $as_info->shift['hr_shift_end_time'];
                        $shift_break_time= $as_info->shift['hr_shift_break_time'];
                        $shift_night_flag = $as_info->shift['hr_shift_night_flag'];
                        $billEligible = $as_info->shift['bill_eligible'];
                    }

                    $shift_start = $punch_date." ".$shift_start_time;
                    $shift_end = $punch_date." ".$shift_end_time;
                    $shift_in_time = Carbon::createFromFormat('Y-m-d H:i:s', $shift_start);
                    $shift_out_time = Carbon::createFromFormat('Y-m-d H:i:s', $shift_end);
                
                    if($shift_out_time < $shift_in_time){
                        $shift_out_time = $shift_out_time->copy()->addDays(1);
                    }

                    //shift start range
                    $shift_start_begin = $shift_in_time->copy()->subHours(2); // 2 hour
                    $shift_start_end = $shift_in_time->copy()->addHours(4); //4 hour
                    //shift end rage
                    $shift_end_begin = $shift_start_end->copy()->addSeconds(1); // after 4 hour
                    // $shift_end_end= $shift_out_time+28800; // 8 hour OT calculate in previous system
                    // $shift_end_end= $shift_end_begin+68399; // 18 hour 59 minute 59 second

                    $shiftDiff = strtotime($shift_out_time) - strtotime($shift_in_time); //total shift time
                    $totalShiftDiff = $shiftDiff + ($shift_break_time*60) + 7500; // 7500 = 2:05 extra allow time 
                    $otAllow = 86400 - $totalShiftDiff; //86400 = 24 hour

                    // $otAllow = 46000 - ($shift_break_time*60);// 13- hour 00 minute 00 second
                    $shift_end_end = $shift_out_time->copy()->addSeconds($otAllow);
         
                    //check time
                    $check_time = Carbon::createFromFormat('Y-m-d H:i:s', $checktime);
                    //get existing punch
                    $last_punch= DB::table($tableName)
                    ->where('as_id', $as_info->as_id)
                    ->where('in_date', '=', $check_time->format('Y-m-d'))
                    ->first();
                    if($last_punch){
                        if((($shift_start_begin >= $last_punch->in_time || $last_punch->in_time >= $shift_start_end)  && $last_punch->in_time != null) || $last_punch->remarks == 'DSI'){
                            if($last_punch->out_time != null){   
                                DB::table($tableName)->where('id', $last_punch->id)->update([
                                        'in_time' => null, 'ot_hour' => 0, 'late_status' => 0]);
                            }else{
                                DB::table($tableName)->where('id', $last_punch->id)->delete();
                            }
                            $last_punch = DB::table($tableName)->where('id', $last_punch->id)->first();


                        }
                        if(($shift_end_begin >= $last_punch->out_time || $last_punch->out_time >= $shift_end_end ) && $last_punch->out_time != null){
                            if($last_punch->in_time != null){ 
                                DB::table($tableName)->where('id', $last_punch->id)->update([
                                    'out_time' => null, 'ot_hour' => 0]);
                            }else{
                                DB::table($tableName)->where('id', $last_punch->id)->delete();
                            }
                            $last_punch = DB::table($tableName)->where('id', $last_punch->id)->first();

                        }
                    }
                    if($shift_start_begin <= $check_time && $check_time <= $shift_start_end  && $checkHolidayFlag == 0){
                        // $checkInTimeFlag = 0;
                        if(empty($last_punch)){
                            $punchId = DB::table($tableName)
                            ->insertGetId([
                                'as_id' => $as_info->as_id,
                                'in_date' => date('Y-m-d', strtotime($checktime)),
                                'in_time' => $checktime,
                                'hr_shift_code' => $shift_code,
                                'in_unit' => $unit,
                                'remarks' => ''
                            ]);

                            // $checkInTimeFlag = 1;

                        }else{
                            $lastInTime = $last_punch->in_time;
                            $newInTime = $checktime;
                            if($newInTime <= $lastInTime || $last_punch->remarks == 'DSI' || $last_punch->in_time == null){
                                $punchId = $last_punch->id;
                                DB::table($tableName)
                                ->where('id', $last_punch->id)
                                ->where('as_id', $as_info->as_id)
                                ->update([
                                    'in_time' => $newInTime,
                                    'in_unit' => $unit,
                                    'hr_shift_code' => $shift_code,
                                    'remarks' => ''
                                ]);
                                
                                // $checkInTimeFlag = 2;
                            }

                        }

                    }
                    else if(($shift_end_begin <= $check_time) && ($check_time <= $shift_end_end)  && $checkHolidayFlag == 0){
                        if(!empty($last_punch)){
                            $punchId = $last_punch->id;
                            // $checkOutTimeFlag = 0;
                            if($last_punch->out_time == null){
                                DB::table($tableName)
                                ->where('id', $last_punch->id)
                                ->where('as_id', $as_info->as_id)
                                ->update([
                                    'out_time' => $checktime,
                                    'out_unit' => $unit
                                ]);



                                // $checkOutTimeFlag = 1;
                            }else{
                                $lastOutTime = $last_punch->out_time;
                                $newOutTime = $checktime;
                                if($newOutTime >= $lastOutTime ){
                                    DB::table($tableName)
                                    ->where('id', $last_punch->id)
                                    ->where('as_id', $as_info->as_id)
                                    ->update([
                                        'out_time' => $newOutTime,
                                        'out_unit' => $unit
                                    ]);

                                    // $checkOutTimeFlag = 1;
                                }
                            }

                        }
                        else{
                            $punchId = DB::table($tableName)
                            ->insertGetId([
                                'as_id' => $as_info->as_id,
                                'in_date' => date('Y-m-d', strtotime($shift_start)),
                                'in_time' => date('Y-m-d H:i:s', strtotime('+4 minutes', strtotime($shift_start))),
                                'out_time' => $checktime,
                                'hr_shift_code' => $shift_code,
                                'remarks'       => "DSI",
                                'in_unit' => $unit,
                                'out_unit' => $unit
                            ]);
                        }
                    }
                    else{
                        $shift_code_new=null;
                        if($day_of_date == 1){
                            $day_of_date = $check_time->copy()->subDays(1);
                            $day_of_date= $day_of_date->format('j');
                            if($month ==1){
                                $month=12;
                                $year= $year-1;
                            }else{
                                $month= $month-1;
                            }
                            $day_num= "day_".($day_of_date);
                        }else{
                            $day_num= "day_".($day_of_date-1);
                        }

                        // check lock month
                        $checkLP['month'] = $month;
                        $checkLP['year'] = $year;
                        $checkLP['unit_id'] = $as_info->as_unit_id;
                        $checkLockP = monthly_activity_close($checkLP);
                        if($checkLockP == 1){
                            $msg[] = $as_info->associate_id." - ".$today." Month Activity Lock";
                            continue;
                        }
                            
                        // return $day_num;
                        $shift= DB::table("hr_shift_roaster")
                        ->where('shift_roaster_month', $month)
                        ->where('shift_roaster_year', $year)
                        ->where("shift_roaster_user_id", $as_info->as_id)
                        ->orderBy('shift_roaster_id', "DESC")
                        ->select([
                            $day_num,
                            'hr_shift.hr_shift_start_time',
                            'hr_shift.hr_shift_end_time',
                            'hr_shift.hr_shift_name',
                            'hr_shift.hr_shift_code',
                            'hr_shift.hr_shift_night_flag',
                            'hr_shift.hr_shift_break_time',
                            'hr_shift.bill_eligible'
                        ])
                        ->leftJoin('hr_shift', function($q) use($day_num, $unitId) {
                            $q->on('hr_shift.hr_shift_name', 'hr_shift_roaster.'.$day_num);
                            $q->where('hr_shift.hr_shift_unit_id', $unitId);
                        })
                        ->orderBy('hr_shift.hr_shift_id', 'desc')
                        ->first();

                        if(!empty($shift) && $shift->$day_num != null){
                            $shift_name= $shift->hr_shift_name;
                            $shift_code_new= $shift->hr_shift_code;
                            $shift_start_time= $shift->hr_shift_start_time;
                            $shift_end_time= $shift->hr_shift_end_time;
                            $shift_night_flag= $shift->hr_shift_night_flag;
                            $shift_break_time = $shift->hr_shift_break_time;
                            $billEligible = $shift->bill_eligible;
                        }
                        else{
                            $defaultshift = $as_info->shift;
                            $shift_name= $defaultshift['hr_shift_name'];
                            $shift_code_new= $defaultshift['hr_shift_code'];
                            $shift_start_time= $defaultshift['hr_shift_start_time'];
                            $shift_end_time= $defaultshift['hr_shift_end_time'];
                            $shift_night_flag= $defaultshift['hr_shift_night_flag'];
                            $shift_break_time = $defaultshift['hr_shift_break_time'];
                            $billEligible = $defaultshift['bill_eligible'];
                        }

                        
                        $last_punch= DB::table($tableName)
                        ->where('as_id', $as_info->as_id)
                        ->where('in_date', $check_time->copy()->subDays(1)->format('Y-m-d'))
                        ->orderBy('id', "DESC")
                        ->first();
                        // return $check_time->copy()->subDays(1)->format('Y-m-d');
                        $outPunchDate = $punch_date;
                        if($last_punch != null){
                            $punch_date = date('Y-m-d', strtotime($last_punch->in_date));
                        }else{
                            if($shift_night_flag == 1){
                                $punch_date = $check_time->copy()->subDays(1)->format('Y-m-d');
                            }
                        }

                        $shift_start = $punch_date." ".$shift_start_time;
                        $shift_end = $punch_date." ".$shift_end_time;

                        $shift_in_time_new = Carbon::createFromFormat('Y-m-d H:i:s', $shift_start);

                        $shift_out_time_new = Carbon::createFromFormat('Y-m-d H:i:s', $shift_end);
                        // return $shift_in_time_new.' '.$shift_out_time_new;
                    
                        if($shift_out_time_new < $shift_in_time_new){
                            $shift_out_time_new = $shift_out_time_new->copy()->addDays(1);
                        }

                        //shift start range
                        $shift_start_begin_new = $shift_in_time_new->copy()->subHours(2); // 2 hour
                        $shift_start_end_new = $shift_in_time_new->copy()->addHours(4); //4 hour
                        //shift end rage
                        $shift_end_begin_new = $shift_start_end_new->copy()->addSeconds(1); // after 4 hour
                        // $shift_end_end= $shift_out_time_new+28800; // 8 hour OT calculate in previous system
                        // $shift_end_end= $shift_end_begin+68399; // 18 hour 59 minute 59 second
                        $shiftDiffNew = strtotime($shift_out_time_new) - strtotime($shift_in_time_new); //total shift time
                        $totalShiftDiffNew = $shiftDiffNew + ($shift_break_time*60) + 7500; // 7500 = 2:05 extra allow time 
                        $otAllow = 86400 - $totalShiftDiffNew; //86400 = 24 hour
                        // $otAllow = 46000 - ($shift_break_time*60);// 13- hour 00 minute 00 second
                        $shift_end_end_new = $shift_out_time_new->copy()->addSeconds($otAllow);
                        if($checkHolidayFlag == 1){
                            $shift_end_end_new = $shift_end_end_new->copy()->addHours(6);
                        }
                        
                        //check time
                        $check_time = Carbon::createFromFormat('Y-m-d H:i:s', $checktime);

                        if($last_punch){
                            if((($shift_start_begin_new >= $last_punch->in_time || $last_punch->in_time >= $shift_start_end_new)  && $last_punch->in_time != null) || $last_punch->remarks == 'DSI'){
                                if($last_punch->out_time != null){ 
                                    DB::table($tableName)->where('id', $last_punch->id)->update([
                                        'in_time' => null, 'ot_hour' => 0, 'late_status' => 0]);
                                }else{
                                    DB::table($tableName)->where('id', $last_punch->id)->delete();
                                }

                                $last_punch = DB::table($tableName)->where('id', $last_punch->id)->first();


                            }
                            if(($shift_end_begin_new >= $last_punch->out_time || $last_punch->out_time >= $shift_end_end_new ) && $last_punch->out_time != null){
                                if($last_punch->in_time != null){ 
                                    DB::table($tableName)->where('id', $last_punch->id)->update([
                                        'out_time' => null, 'ot_hour' => 0]);
                                }else{
                                    DB::table($tableName)->where('id', $last_punch->id)->delete();
                                }

                                $last_punch = DB::table($tableName)->where('id', $last_punch->id)->first();

                            }
                        }
                        if($shift_end_begin_new <= $check_time && $check_time <= $shift_end_end_new){
                            if(!empty($last_punch)){
                                $punchId = $last_punch->id;
                                // $checkOutTimeFlag = 0;
                                if($last_punch->out_time == null){
                                    $hi = DB::table($tableName)
                                    ->where('id', $last_punch->id)
                                    ->update([
                                        'out_time' => $checktime,
                                        'out_unit' => $unit
                                    ]);


                                    // $checkOutTimeFlag = 1;
                                }else{
                                    $lastOutTime = $last_punch->out_time;
                                    $newOutTime = $checktime;
                                    if($newOutTime >= $lastOutTime){
                                        DB::table($tableName)
                                        ->where('id', $last_punch->id)
                                        ->where('as_id', $as_info->as_id)
                                        ->update([
                                            'out_time' => $newOutTime,
                                            'out_unit' => $unit
                                        ]);

                                        // $checkOutTimeFlag = 1;
                                    }
                                }
                            }else{
                                if(!empty($shift_code_new) && $checkHolidayFlag == 0 && $checkLeaveFlag == 0){
                                    $defaultInTime = date('Y-m-d H:i:s', strtotime('+4 minutes', strtotime($shift_start)));
                                    $punchId = DB::table($tableName)
                                    ->insertGetId([
                                        'as_id' => $as_info->as_id,
                                        'in_date' => date('Y-m-d', strtotime($defaultInTime)),
                                        'in_time' => $defaultInTime,
                                        'out_time'      => $checktime,
                                        'hr_shift_code' => $shift_code_new,
                                        'remarks'       => "DSI",
                                        'in_unit' => $unit,
                                        'out_unit' => $unit
                                    ]);
                                }
                            }
                        }elseif(!empty($last_punch) && $check_time <= $shift_end_end_new && ($checkHolidayFlag == 1 || $checkLeaveFlag == 1)){
                            $punchId = $last_punch->id;
                            DB::table($tableName)
                            ->where('id', $last_punch->id)
                            ->where('as_id', $as_info->as_id)
                            ->update([
                                'out_time' => $checktime,
                                'out_unit' => $unit
                            ]);
                        }

                    }
                }
            }

            if($as_info != null){
                if(count($getAttendance) == 0){
                    $checktime = $recordDate;
                    $punch_date = date('Y-m-d', strtotime($checktime));
                    $day_of_date = date('j', strtotime($checktime));
                    $day_num = "day_".$day_of_date;
                    $month = date('m', strtotime($checktime));
                    $year = date('Y', strtotime($checktime));

                    $shift= DB::table("hr_shift_roaster")
                    ->where('shift_roaster_month', $month)
                    ->where('shift_roaster_year', $year)
                    ->where("shift_roaster_user_id", $as_info->as_id)
                    ->orderBy('shift_roaster_id', "DESC")
                    ->select([
                        $day_num,
                        'hr_shift.hr_shift_start_time',
                        'hr_shift.hr_shift_end_time',
                        'hr_shift.hr_shift_name',
                        'hr_shift.hr_shift_code',
                        'hr_shift.hr_shift_night_flag',
                        'hr_shift.hr_shift_break_time',
                        'hr_shift.bill_eligible'
                    ])
                    ->leftJoin('hr_shift', function($q) use($day_num, $unitId) {
                        $q->on('hr_shift.hr_shift_name', 'hr_shift_roaster.'.$day_num);
                        $q->where('hr_shift.hr_shift_unit_id', $unitId);
                    })
                    ->orderBy('hr_shift.hr_shift_id', 'desc')
                    ->first();

                    if(!empty($shift) && $shift->$day_num != null){
                        $shift_code_new= $shift->hr_shift_code;
                    }
                    else{
                        $shift_code_new= $as_info->shift['hr_shift_code'];
                    }

                    DB::table($tableName)
                        ->where('as_id', $asId)
                        ->where('in_date', $recordDate)
                        ->update(['hr_shift_code' => $shift_code_new]);
                }

                // get data
                $getAtt = DB::table($tableName)
                ->select('id','as_id', 'in_date', 'in_time', 'out_time', 'ot_hour', 'hr_shift_code')
                ->where('as_id', $asId)
                ->where('in_date', $recordDate)
                ->first();

                $otHour = 0;
                if($getAtt != null){
                    $getShift = $this->shiftRepository->getEmployeeShiftByDate($as_info->associate_id, $getAtt->in_date);
                    $shift = $getShift->time;;
                    
                    
                    if($shift != null){
                        if($as_info->as_ot == 1 && $getAtt->out_time != null && $getAtt->in_time != null){
                            // $otHour = EmployeeHelper::daliyOTCalculation($getAtt->in_time, $getAtt->out_time, $shift->hr_shift_start_time, $shift->hr_shift_end_time, $shift->hr_shift_break_time, $shift->hr_shift_night_flag, $as_info->associate_id, $as_info->shift_roaster_status, $as_info->as_unit_id);

                            
                            $punch = (object)$getAtt;
                            $otHour = $this->overtimeRepository->calculateOvertime($punch, $as_info, $getShift);
                        }

                        DB::table($tableName)
                        ->where('id', $getAtt->id)
                        ->update(['ot_hour' => $otHour]);

                        // 
                        $queue = (new ProcessAttendanceFile($tableName, $getAtt->id, $shift->hr_shift_name, $shift->hr_shift_start_time, '', $shift->hr_shift_night_flag))
                        ->onQueue($queueName)
                        ->delay(Carbon::now()->addSeconds(2));
                        dispatch($queue);

                        $firstDateMonth = Carbon::parse($recordDate)->startOfMonth()->toDateString();
                        $lastDateMonth = Carbon::parse($recordDate)->endOfMonth()->toDateString();
                        $getOt = DB::table($tableName)
                        ->select([
                            DB::raw('SUM(ot_hour) as ot')
                        ])
                        ->where('as_id', $asId)
                        ->where('in_date','>=',$firstDateMonth)
                        ->where('in_date','<=', $lastDateMonth)
                        ->first();
                        
                        $getAtt->ot_hour = numberToTimeClockFormat($otHour);
                        $getAtt->in_time = $getAtt->in_time != null?date('H:i:s', strtotime($getAtt->in_time)):'';
                        $getAtt->out_time = $getAtt->out_time != null?date('H:i:s', strtotime($getAtt->out_time)):'';
                        $getAtt->totalOt = numberToTimeClockFormat($getOt->ot??0);
                    }else{
                        $getAtt = '';
                    }
                }
                    
                
                // salary process
                $yearMonth = date('Y-m', strtotime($recordDate));
                $month = date('m', strtotime($recordDate)); 
                $year = date('Y', strtotime($recordDate)); 
                if($month == date('m')){
                    $totalDay = date('d');
                }else{
                    $totalDay = Carbon::parse($yearMonth)->daysInMonth;
                }
                $queue = (new ProcessUnitWiseSalary($tableName, $month, $year, $as_info->as_id, $totalDay))
                ->onQueue('salarygenerate')
                ->delay(Carbon::now()->addSeconds(2));
                dispatch($queue);
            }
            return $getAtt;
        } catch (\Exception $e) {
            return $e->getMessage();
            return 'error';
        }
    }
}
