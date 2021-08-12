<?php

namespace App\Http\Controllers\Hr\Operation;

use App\Http\Controllers\Controller;
use App\Models\Hr\Absent;
use App\Models\Hr\HrLateCount;
use App\Repository\Hr\BillAnnounceRepository;
use App\Repository\Hr\OvertimeRepository;
use App\Repository\Hr\SalaryRepository;
use App\Repository\Hr\ShiftRepository;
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
            if($intime == null && $outtime == null){                
                if($checkDay == 'open'){
                    Absent::insertOrIgnore($absentData);
                }
                // remove attendance
                DB::table($info['tableName'])->where($empData)->delete();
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
                if($att != null){
                    $value['updated_by'] = auth()->user()->associate_id;
                    DB::table($info['tableName'])->where($empData)->update($value);
                }else{
                    $value['created_by'] = auth()->user()->associate_id;
                    DB::table($info['tableName'])->insert($value);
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
                $lateTime = $getLateCount->value*60;
            }else{
                $lateTime = $getLateCount->default_value*60;
            }
        }else{
            $lateTime = 120;
        }
        $shiftinTime = (strtotime(date("H:i:s", strtotime($shift_start)))+$lateTime);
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
        return $input;
    }
}
