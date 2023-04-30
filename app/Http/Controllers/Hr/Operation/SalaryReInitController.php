<?php

namespace App\Http\Controllers\Hr\Operation;

use App\Helpers\EmployeeHelper;
use App\Http\Controllers\Controller;
use App\Jobs\ProcessUnitWiseSalary;
use App\Models\Employee;
use App\Models\Hr\HrLateCount;
use App\Packages\QueryExtra\QueryExtra;
use App\Repository\Hr\OvertimeRepository;
use App\Repository\Hr\ShiftRepository;
use Carbon\Carbon;
use DB, Validator;
use Illuminate\Http\Request;

class SalaryReInitController extends Controller
{
    protected $shiftRepository;
    protected $overtimeRepository;
    public function __construct(ShiftRepository $shiftRepository, OvertimeRepository $overtimeRepository)
    {
        ini_set('zlib.output_compression', 1);
        $this->shiftRepository = $shiftRepository;
        $this->overtimeRepository = $overtimeRepository;
    }

    public function index()
    {
        $unitList = collect(unit_authorization_by_id())->whereNotIn('hr_unit_id', [4,5,16])->sortBy('hr_unit_id')->pluck('hr_unit_name', 'hr_unit_id');
        return view('hr.operation.salary_re_init.index', compact('unitList'));
    }

    public function process(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'unit' => 'required',
            'month_year' => 'required'
        ]);

        if ($validator->fails())
        {
            toastr()->error('Unit/Month etc required');
            return back()
            ->withErrors($validator)
            ->withInput();
        }
        try {
            // check salary lock
            $monthYearEx = explode('-', $request->month_year);
            $checkL['month'] = $monthYearEx[1];
            $checkL['year'] = $monthYearEx[0];
            $checkL['unit_id'] = $request->unit;
            $checkLock = monthly_activity_close($checkL);
            $getUnit = collect(unit_by_id());
            $unitName = $getUnit[$request->unit]['hr_unit_name'];
            if($checkLock == 1){
                $msg = 'Month of '.$request->month_year.' '.$unitName.' Salary Already Lock!';
                toastr()->error($msg);
                return redirect()->back();
            }
            $input = $request->all();
            $stage = '0';
            $responData = $this->getResponseData($stage, $input);
            $stage = $responData['stage'];
            $stageName = $responData['stageName'];
            $data = $responData['data'];
            if($stage == '1'){
                $response['chunk_values'] = array_chunk($data, 10);
            }else{
                $response['chunk_values'] = array_chunk($data, 50);
            }
            $response['request'] = $request->only(['unit', 'month_year', 'employee_status']);
            $response['request']['stage'] = $stage;
            $response['request']['stage_name'] = $stageName;
            $response['request']['unit_name'] = $unitName;
            // dd($response);
            return view('hr.operation.salary_re_init.process', $response);
        } catch (\Exception $e) {
            $bug = $e->getMessage();
            toastr()->error($bug);
            return redirect()->back();
        }
    }

    public function getResponseData($stage, $input)
    {
        $startMonth = date('Y-m-d', strtotime($input['month_year'].'-01'));
        $endMonth = date('Y-m-t', strtotime($startMonth));
        $tableName = get_att_table($input['unit']);
        $tbm =  $tableName.' AS m';
        $data = [];
        $stageName = '';
        if($stage == '0'){
            $stage = '1';
            $stageName = 'OT Hour Missing Checking';
            $data = $this->checkOtMissing($tbm, $startMonth, $endMonth);
        } 
        if($stage == '1' && count($data) == 0){
            $stage = '2';
            $stageName = 'Late Missing Checking';
            // late
            $data = $this->checkLateMissing($tbm, $startMonth, $endMonth);
        }
        if($stage == '2' && count($data) == 0){
            $stage = '3';
            $stageName = 'No Late Missing Checking';
            // no late
            $data = $this->checkNoLateMissing($tbm, $startMonth, $endMonth);
        }
        if($stage == '3' && count($data) == 0){
            $stage = '4';
            $stageName = 'Salary Process Checking';
            // salary
            $data = $this->checkSalaryProcess($input, $startMonth, $endMonth);
        }
        if($stage == '4' && count($data) == 0){
            $stage = '5';
            $stageName = 'Process Data';
        }
        
        $x = [
            'stage' => $stage,
            'stageName' => $stageName,
            'data' => $data,
        ];
        // dd($x);
        return $x;
    }

    public function checkOtMissing($tbm, $startMonth, $endMonth)
    {
        $d = DB::table($tbm)
            ->select('m.id', 'm.as_id', 'ba.associate_id', 'ba.shift_roaster_status', 'ba.as_ot', 'm.in_date', 'm.in_time', 'm.out_time', 'ba.as_designation_id', 'm.shift_end', 'm.ot_hour', 'm.remarks')
            ->leftJoin('hr_as_basic_info AS ba', function($q){
                $q->on('ba.as_id', 'm.as_id');
            })
            ->where('ba.as_ot', 1)
            ->whereBetween('in_date', [$startMonth, $endMonth])
            ->whereNotNull('in_time')
            ->whereNotNull('out_time')
            ->where('remarks', '!=', 'DSI')
            ->whereColumn('out_time', '>', 'shift_end')
            ->where('ot_hour', 0)
            ->get()
            ->toArray();
        
        $d = collect($d)->map(function($q){
            $otDiff = (strtotime($q->out_time) - (strtotime($q->shift_end) + (10 * 60)))/3600;
            if($otDiff > 0 && $q->ot_hour <= 0){
                return $q;
            }
        })->toArray();
        $d = array_values(array_filter($d));
        return $d;

    }

    public function checkLateMissing($tbm, $startMonth, $endMonth)
    {
        return DB::table($tbm)
            ->select('m.id', 'm.as_id', 'm.in_date', 'm.in_time', 'm.out_time', 'm.shift_start', 'm.late_start', 'm.hr_shift_code', 'm.remarks')
            ->whereBetween('in_date', [$startMonth, $endMonth])
            ->whereNotNull('in_time')
            ->whereColumn('in_time', '>=', 'late_start')
            // ->orWhereNull('late_start')
            ->where('late_status', 0)
            ->get()
            ->toArray();
    }

    public function checkNoLateMissing($tbm, $startMonth, $endMonth)
    {
        return DB::table($tbm)
            ->select('m.id', 'm.as_id', 'm.in_date', 'm.in_time', 'm.out_time', 'm.shift_start', 'm.late_start', 'm.hr_shift_code', 'm.remarks')
            ->whereBetween('in_date', [$startMonth, $endMonth])
            ->whereNotNull('in_time')
            ->where('remarks', '!=', 'DSI')
            ->whereColumn('in_time', '<', 'late_start')
            // ->orWhereNull('late_start')
            ->where('late_status', 1)
            ->get()
            ->toArray();
    }

    public function checkSalaryProcess($input, $startMonth, $endMonth)
    {
        $getEmployees = Employee::getEmployeeFilterWise($input)->toArray();

        $getEmployees = collect($getEmployees)
            ->map(function($q) use ($endMonth){ 
                if($endMonth >= date('Y-m-d', strtotime($q['as_doj']))){
                    if($q['as_status_date'] != null){
                        if($endMonth >= $q['as_status_date']){
                            return $q;
                        }
                    }else{
                        return $q;
                    }
                }
            });
        $getEmployees = array_filter($getEmployees->toArray());
        $data = array_column($getEmployees, 'as_id');
        return $data;
    }

    public function execute(Request $request)
    {
        $res['status'] = 'success';
        try {
            $getRequest = $request->all();
            $res['request'] = $request->all();
            $res['flag'] = $request->flag;
            $input = $getRequest['request'];
            $getData = $getRequest['getdata'];
            $stage = $input['stage'];
            $execute = $this->executeProcess($input, $getData);
            // dd($execute);
            
            if($request->flag == "1"){
                $input = $getRequest['request'];
                $stage = $input['stage'];
                $responData = $this->getResponseData($stage, $input);
                $stage = $responData['stage'];
                $stageName = $responData['stageName'];
                $data = $responData['data'];
                $res['chunk_values'] = array_chunk($data, 50);
                $res['request'] = $input;
                $res['request']['stage'] = $stage;
                $res['request']['stage_name'] = $stageName;
                // dd($res);
            }
        } catch (\Exception $e) {
            $res['status'] = 'error';
            $res['message'] = $e->getMessage();
        }
        return $res;
    }

    public function executeProcess($input, $getData)
    {
        if($input['stage'] == '1'){
            $this->processOtHour($input, $getData);
        }elseif ($input['stage'] == '2' || $input['stage'] == '3') {
            $this->processLate($input, $getData);
        }elseif($input['stage'] == '4'){
            $this->processSalary($input, $getData);
        }
    }

    public function processOtHour($input, $data)
    {
        $update = [];
        foreach ($data as $key => $value) {
            $value = (object)$value;
            if($value->out_time != null && $value->in_time != null && $value->remarks != 'DSI'){
                $getShift = $this->shiftRepository->getEmployeeShiftByDate($value->associate_id, $value->in_date);
                $getOtBreak = $this->overtimeRepository->calculateOvertimeBreak($value, $value, $getShift);
                $otHour = $getOtBreak['ot']??0;
                $break_minute = $getOtBreak['break_time']??0;
                $shift_end = $getOtBreak['shift_end']??$value->shift_end;
                $p = [
                    'ot_hour' => $otHour,
                    'break_minute' => $break_minute,
                    'shift_end' => $shift_end,
                ];
                $update[] = [
                    'data' => $p,
                    'keyval' => $value->id
                ];
            }
        }
        // dd($update);
        $tableName = get_att_table($input['unit']);
        if(count($update) > 0){
            (new QueryExtra)
            ->table($tableName)
            ->whereKey('id')
            ->bulkup($update);
        }
        return 'success';
    }

    public function processSalary($input, $data)
    {
        $mnYrEx = explode('-', $input['month_year']);
        $month = $mnYrEx[1];
        $year = $mnYrEx[0];
        $totalDay = date('t', strtotime($input['month_year'].'-01'));
        $tableName = get_att_table($input['unit']);
        foreach($data as $key => $asId) {
            $queue = (new ProcessUnitWiseSalary($tableName, $month, $year, $asId, $totalDay))
                ->onQueue('salarygenerate')
                ->delay(Carbon::now()->addSeconds(2));
                dispatch($queue);
        }
        return 'success';
    }

    public function processLate($input, $data)
    {
        $update = [];
        $asIds = array_column($data, 'as_id');
        $getEmp = DB::table('hr_as_basic_info')
            ->select('as_id', 'associate_id', 'as_unit_id', 'shift_roaster_status')
            ->whereIn('as_id', $asIds)
            ->get()
            ->keyBy('as_id');
        $getShiftCode = collect($data)->pluck('hr_shift_code')->unique();
        $getShiftMaster = DB::table('hr_shift')
            ->select('hr_shift_id', 'hr_shift_name', 'hr_shift_code', 'hr_shift_start_time', 'hr_shift_end_time', 'hr_shift_break_time', 'hr_shift_night_flag')
            ->whereIn('hr_shift_code', $getShiftCode)
            ->get()
            ->keyBy('hr_shift_code');
        // dd($getShiftMaster);
        $getShiftHistory = DB::table('hr_shift_history as h')
            ->select('h.hr_shift_id', 'h.hr_shift_code', 'h.hr_shift_start_time', 'h.hr_shift_end_time', 'h.hr_shift_break_time', 's.hr_shift_night_flag', 's.hr_shift_name')
            ->leftJoin('hr_shift as s', 'h.hr_shift_id', 's.hr_shift_id')
            ->whereIn('h.hr_shift_code', $getShiftCode)
            ->get()
            ->keyBy('hr_shift_code');
        $getShiftData = array_merge($getShiftMaster->toArray(), $getShiftHistory->toArray());

        foreach ($data as $key => $getEmpAtt) {
            $getEmpAtt = (object)$getEmpAtt;
            $getEmployee = $getEmp[$getEmpAtt->as_id]??'';
            if($getEmployee == ''){
                continue;
            }
            $today = Carbon::parse($getEmpAtt->in_date)->format('Y-m-d');
            
            // check today holiday but working day count
            $dayStatus = EmployeeHelper::employeeDateWiseStatus($today, $getEmployee->associate_id, $getEmployee->as_unit_id, $getEmployee->shift_roaster_status);
            $shift = $getShiftData[$getEmpAtt->hr_shift_code]??'';
            if($shift != ''){
                $shiftName    = $shift->hr_shift_name;
                $shiftStart   = $shift->hr_shift_start_time;
                $shiftStartHour = Carbon::createFromFormat('Y-m-d H:i:s', $today." ".$shiftStart);
                //late count
                $getLateCount = HrLateCount::getUnitShiftIdWiseCheckExists($getEmployee->as_unit_id, $shiftName);
                if($getLateCount != null){
                    if($today >= $getLateCount->date_from && $today <= $getLateCount->date_to){
                        $lateTime = $getLateCount->value;
                    }else{
                        $lateTime = $getLateCount->default_value;
                    }
                }else{
                    $lateTime = 2;
                }
                
                $addMin = '+'.$lateTime.' minute';
                $cInTime = strtotime(date('Y-m-d H:i:s', strtotime($getEmpAtt->in_time)));
                $addMinSec = '+'.$lateTime.' minute +1 seconds';
                $late_start = date('Y-m-d H:i:s', strtotime($addMinSec, strtotime($shiftStartHour)));
                $inTime = strtotime(date('Y-m-d H:i:s', strtotime($addMin, strtotime($shiftStartHour))));
                if($dayStatus == 'OT'){
                    $late = 0;
                }else if($cInTime > $inTime  || $getEmpAtt->remarks == 'DSI'){
                    $late = 1;
                }else{
                    $late = 0;
                }

                $p = [
                    'late_start' => $late_start,
                    'late_status' => $late
                ];
                $update[] = [
                    'data' => $p,
                    'keyval' => $getEmpAtt->id
                ];
            }
            
        }
        // dd($update);
        $tableName = get_att_table($input['unit']);
        if(count($update) > 0){
            (new QueryExtra)
            ->table($tableName)
            ->whereKey('id')
            ->bulkup($update);
        }
        return 'success';
    }
}
