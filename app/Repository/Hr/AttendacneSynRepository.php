<?php

namespace App\Repository\Hr;
use App\Helpers\EmployeeHelper;
use App\Jobs\ProcessAttAutoSynLineDevice;
use App\Jobs\ProcessAttendanceAutoSynData;
use App\Jobs\ProcessAttendanceFile;
use App\Jobs\ProcessAttendanceHistory;
use App\Jobs\ProcessEmployeeAbsent;
use App\Jobs\ProcessUnitWiseSalary;
use App\Models\Employee;
use App\Models\Hr\AttendanceUndeclared;
use App\Models\Hr\HolidayRoaster;
use App\Models\Hr\YearlyHolyDay;
use App\Packages\QueryExtra\QueryExtra;
use App\Repository\Hr\OvertimeRepository;
use App\Repository\Hr\ShiftRepository;
use Carbon\Carbon;
use DB, Cache;
use Illuminate\Support\Collection;

class AttendacneSynRepository
{
    protected $shiftRepository;
    protected $overtimeRepository;
    public function __construct(ShiftRepository $shiftRepository, OvertimeRepository $overtimeRepository)
    {
        ini_set('zlib.output_compression', 1);
        $this->shiftRepository = $shiftRepository;
        $this->overtimeRepository = $overtimeRepository;
    }

    public function deviceToDataSyn()
    {
        $this->zkoTechDataSynMBM();
        $this->zkoTechDataSynCEW();
        $this->hoDataSyn();
        $this->mbmLineDeviceSyn();
        $this->ceilLineDeviceSyn();
        // $this->factoryDataSyn();
        
    }

    public function zkoTechDataSynOld()
    {
        try {
            // $attsynTime = DB::table('hr_attsyn_setup')->select('mbm_syn_time', 'cew_syn_time')->first();
            $mbm_colmn = 'mbm_syn_id';
            $cew_colmn = 'cew_syn_id';
            $attsyn = DB::table('hr_attsyn_setup')->select($mbm_colmn, $cew_colmn)->first();
            $mbmSynId = $attsyn->$mbm_colmn??'';
            $cewSynId = $attsyn->$cew_colmn??'';
            /*$mbmSynTime = '';
            $cewSynTime = '';*/
            $this->zkoSynTimeProcess($mbmSynId, 'mbmface', $mbm_colmn, 1);
            $this->zkoSynTimeProcess($cewSynId, 'cewface', $cew_colmn, 8);
            return 'success';
        } catch (\Exception $e) {
            DB::table('error')->insert(['msg' => 'Att setup issue - '.$e->getMessage()]);
        }
        
    }

    public function zkoTechDataSynMBM()
    {
        try {
            $mbm_colmn = 'mbm_syn_id';
            $attsyn = DB::table('hr_attsyn_setup')->select($mbm_colmn)->first();
            $mbmSynId = $attsyn->$mbm_colmn??'';
            $this->zkoSynTimeProcess($mbmSynId, 'mbmface', $mbm_colmn, 1);
            return 'success';
        } catch (\Exception $e) {
            DB::table('error')->insert(['msg' => 'Att setup issue mbm- '.$e->getMessage()]);
        }
        
    }

    public function zkoTechDataSynCEW()
    {
        try {
            $cew_colmn = 'cew_syn_id';
            $attsyn = DB::table('hr_attsyn_setup')->select($cew_colmn)->first();
            $cewSynId = $attsyn->$cew_colmn??'';
            $this->zkoSynTimeProcess($cewSynId, 'cewface', $cew_colmn, 8);
            return 'success';
        } catch (\Exception $e) {
            DB::table('error')->insert(['msg' => 'Att setup issue cew- '.$e->getMessage()]);
        }
        
    }

    public function zkoSynTimeProcess($getlastSynId, $connection, $timeColumn, $unit)
    {
        try {
            $query = DB::connection($connection)
                ->table('iclock_transaction')
                ->select('id', 'punch_time', 'terminal_id as devid', 'emp_code as user_id', 'upload_time As entry_at');
                // ->where('status', 0);
                if($getlastSynId != ''){
                    $query->where('id', '>=', $getlastSynId);
                }
            $getData = $query->orderBy('id', 'asc')->limit(50)->get();

            if(count($getData) > 0){
                $lastIndex = $getData[count($getData)-1];
                $lastSynTime = '';
                $chunk = collect($getData)->chunk(5);
                // dd($chunk);
                $flag = 0;
                foreach ($chunk as $key => $n) { 
                    $data = $n;
                    $queueAtt = (new ProcessAttendanceAutoSynData($data, 'associate_id', $unit, 0, $connection))
                        ->onQueue('attautosyn')
                        ->delay(Carbon::now()->addSeconds(2));
                        dispatch($queueAtt);
                    // $d = $this->autoAttDataProcess($data, 'associate_id', $unit, 0, $connection);
                    if($flag == 0){
                        $lastArray = collect($n)->last();
                        $lastSynTime = $lastArray->punch_time??'';
                        $lastSynId = $lastArray->id;
                    }else{
                        $flag = 1;
                    }
                }
                /*if($flag == 0){
                    foreach ($getData as $key => $da) {
                        DB::connection($connection)
                        ->table('iclock_transaction')
                        ->where('id', $da->id)
                        ->update(['status' => 1]);
                    }
                }*/
                if($lastSynId != ''){
                    $lastSynTime = date('Y-m-d H:i:s', strtotime($lastSynTime));
                    DB::table('hr_attsyn_setup')->update([$timeColumn => $lastSynId]);
                }
                /*if(count($getData) > 0 && $unit == '8'){
                    if((date('H:i') >= '08:18' && date('H:i') <= '08:20') || (date('H:i') == '09:30' &&  date('H:i') <= '09:32')){
                        $tableName = get_att_table($unit);
                        $absentDate = date('Y-m-d', strtotime($lastSynTime));
                        $queue = (new ProcessEmployeeAbsent($tableName, [$absentDate], $unit))
                        ->delay(Carbon::now()->addSeconds(2));
                        dispatch($queue);
                    } 
                }*/
            }
            return 'success';
        } catch (\Exception $e) {
            DB::table('error')->insert(['msg' => 'Att syn from '.$timeColumn.' device - '.$e->getMessage()]);
        }
    }

    public function mbmLineDeviceSyn()
    {
        $connection = 'mbmline';
        $unit = 1;
        $timeColumn = 'mbm_line_device_syn';
        try {
            $getlastSynId = DB::table('hr_attsyn_setup')->pluck('mbm_line_device_syn')->first();
            $query = DB::connection($connection)
                ->table('iclock_transaction')
                ->select('id', 'punch_time', 'terminal_id as devid', 'emp_code as user_id', 'upload_time As entry_at', 'area_alias', 'terminal_alias');
                if($getlastSynId != ''){
                    $query->where('id', '>=', $getlastSynId);
                }
            $getData = $query->orderBy('id', 'asc')->limit(30)->get();
            // dd($getData);
            if(count($getData) > 0){
                $chunk = collect($getData)->chunk(5);
                // dd($chunk);
                $flag = 0;
                foreach ($chunk as $key => $n) { 
                    $data = $n;
                    $queueAtt = (new ProcessAttAutoSynLineDevice($data, 'as_rfid_code', $unit, 0, $connection))
                        ->onQueue('attautosyn')
                        ->delay(Carbon::now()->addSeconds(2));
                        dispatch($queueAtt);
                    // $d = $this->autoAttLineDataProcess($data, 'as_rfid_code', $unit, 0, $connection);
                    // dd($d);
                    if($flag == 0){
                        $lastArray = collect($n)->last();
                        $lastSynId = $lastArray->id;
                    }else{
                        $flag = 1;
                    }
                }
                // dd($lastSynId);
                if($lastSynId != ''){
                    // $lastSynTime = date('Y-m-d H:i:s', strtotime($lastSynTime));
                    DB::table('hr_attsyn_setup')->update([$timeColumn => $lastSynId]);
                }
            }
            return 'success';
        } catch (\Exception $e) {
            // dd($e->getMessage());
            DB::table('error')->insert(['msg' => 'Att syn from '.$timeColumn.' device - '.$e->getMessage()]);
        }
    }

    public function ceilLineDeviceSyn()
    {
        $connection = 'ceilline';
        $unit = 2;
        $timeColumn = 'ceil_line_device_syn';
        try {
            $getlastSynId = DB::table('hr_attsyn_setup')->pluck('ceil_line_device_syn')->first();
            $query = DB::connection($connection)
                ->table('iclock_transaction')
                ->select('id', 'punch_time', 'terminal_id as devid', 'emp_code as user_id', 'upload_time As entry_at', 'area_alias', 'terminal_alias');
                if($getlastSynId != ''){
                    $query->where('id', '>=', $getlastSynId);
                }
            $getData = $query->orderBy('id', 'asc')->limit(30)->get();
            
            if(count($getData) > 0){
                $chunk = collect($getData)->chunk(5);
                // dd($chunk);
                $flag = 0;
                foreach ($chunk as $key => $n) { 
                    $data = $n;
                    $queueAtt = (new ProcessAttAutoSynLineDevice($data, 'as_rfid_code', $unit, 0, $connection))
                        ->onQueue('attautosyn')
                        ->delay(Carbon::now()->addSeconds(2));
                        dispatch($queueAtt);
                    // $d = $this->autoAttLineDataProcess($data, 'associate_id', $unit, 0, $connection);
                    // dd($d);
                    if($flag == 0){
                        $lastArray = collect($n)->last();
                        $lastSynId = $lastArray->id;
                    }else{
                        $flag = 1;
                    }
                }
                // dd($lastSynId);
                if($lastSynId != ''){
                    // $lastSynTime = date('Y-m-d H:i:s', strtotime($lastSynTime));
                    DB::table('hr_attsyn_setup')->update([$timeColumn => $lastSynId]);
                }
            }
            return 'success';
        } catch (\Exception $e) {
            // dd($e->getMessage());
            DB::table('error')->insert(['msg' => 'Att syn from '.$timeColumn.' device - '.$e->getMessage()]);
        }
    }

    public function hoDataSyn()
    {
        try {
            $getlastSynTime = DB::table('hr_attsyn_setup')->pluck('ho_syn_id')->first()??'';
            $query = DB::connection('hoface')
                ->table('iclock_transaction')
                ->select('id', 'punch_time', 'terminal_id as devid', 'emp_code as user_id', 'upload_time As entry_at');
                if($getlastSynTime != ''){
                    $query->where('id', '>=', $getlastSynTime);
                }
            $getData = $query->groupBy('emp_code', DB::raw("DATE_FORMAT(punch_time, '%Y-%m-%d %H:%i')"))->distinct()->orderBy('punch_time', 'asc')->limit(10)->get();
            // dd($getData);
            if(count($getData) > 0){
                $lastIndex = $getData[count($getData)-1];
                $lastSynTime = '';
                $lastSynId = '';
                // $lastSynTime = $lastIndex->entry_at;
                $chunk = collect($getData)->chunk(5);

                $flag = 0;
                foreach ($chunk as $key => $n) { 
                    $data = $n;
                    // $d = $this->autoAttDataProcess($data, 'as_rfid_code', 12, 0, '');
                    $queueAtt = (new ProcessAttendanceAutoSynData($data, 'associate_id', 12, 0, ''))
                        ->onQueue('attautosyn')
                        ->delay(Carbon::now()->addSeconds(2));
                        dispatch($queueAtt);
                    if($flag == 0){
                        $lastArray = collect($n)->last();
                        $lastSynTime = $lastArray->entry_at??'';
                        $lastSynId = $lastArray->id??'';
                    }else{
                        $flag = 1;
                    }
                }
                
                if($lastSynId != ''){
                    $lastSynTime = date('Y-m-d H:i:s', strtotime($lastSynTime));
                    DB::table('hr_attsyn_setup')->update(['ho_syn_id' => $lastSynId]);
                    // if($getlastSynTime != ''){
                    //     DB::table('hr_attsyn_setup')->update(['ho_syn_time' => $lastSynTime]);
                    // }else{
                    //     DB::table('hr_attsyn_setup')->insert(['ho_syn_time' => $lastSynTime]);
                    // }
                }
            }
            return 'success';
        } catch (\Exception $e) {
            
            DB::table('error')->insert(['msg' => 'Att syn from HO device - '.$getlastSynTime.' - '.$e->getMessage()]);
        }
        
    }

    public function factoryDataSyn()
    {
        try {
            $getlastSynTime = DB::table('hr_attsyn_setup')->pluck('syn_time')->first()??'';
            $query = DB::connection('biostar')
                ->table('punchlog')
                ->select('devdt as punch_time', 'devid', 'user_id', 'createdAt As entry_at')
                ->whereIn('bsevtc', [4867]);
                if($getlastSynTime != ''){
                    $query->where('createdAt', '>=', $getlastSynTime);
                }
            $getData = $query->groupBy('user_id', DB::raw("DATE_FORMAT(devdt, '%Y-%m-%d %H')"))->distinct()->orderBy('createdAt', 'asc')->limit(10)->get();
            
            if(count($getData) > 0){
                $lastIndex = $getData[count($getData)-1];
                $lastSynTime = '';
                // $lastSynTime = $lastIndex->entry_at;
                $chunk = collect($getData)->chunk(5);

                $flag = 0;
                foreach ($chunk as $key => $n) { 
                    // $data= json_decode( json_encode($n), true);
                    $data= $n;
                    // $s = $this->attDataProcess($data);
                    $queueAtt = (new ProcessAttendanceAutoSynData($data, 'associate_id', 1, 6, ''))
                        ->onQueue('attautosyn')
                        ->delay(Carbon::now()->addSeconds(2));
                        dispatch($queueAtt);
                    if($flag == 0){
                        $lastArray = collect($n)->last();
                        $lastSynTime = $lastArray->entry_at??'';
                    }else{
                        $flag = 1;
                    }
                }
                
                if($lastSynTime != ''){
                    DB::table('hr_attsyn_setup')->update(['syn_time' => $lastSynTime]);
                    // if($getlastSynTime != ''){
                    //     DB::table('hr_attsyn_setup')->update(['syn_time' => $lastSynTime]);
                    // }else{
                    //     DB::table('hr_attsyn_setup')->insert(['syn_time' => $lastSynTime]);
                    // }
                }
            }
            return 'success';
        } catch (\Exception $e) {
            DB::table('error')->insert(['msg' => 'Att syn from device Supreme - '.$getlastSynTime.' - '.$e->getMessage()]);
        }
        
    }

    public function autoAttDataProcess($att, $searchColumn, $unit, $addHour, $connection)
    {
        $totalRow = count($att) - 1;
        $empIds = collect($att)->unique('user_id')->pluck('user_id')->all();
        // dd($empIds);
        $getEmployees = Employee::
            select('as_id', 'associate_id', 'as_unit_id', 'as_status', 'shift_roaster_status', 'as_ot', 'as_designation_id', 'as_rfid_code')
            ->whereIn($searchColumn, $empIds)
            ->where('as_status', '!=', 0)
            ->get()
            ->keyBy($searchColumn);
        try {
            $rowData = [];
            foreach ($att as $key => $value) {
                $userId = $value->user_id;
                if(strlen($userId)>1){
                    if((int)$addHour > 0){
                        $checktime = Carbon::createFromFormat('Y-m-d H:i:s', $value->punch_time)->addHours(6); // check time means punch time 
                    }else{
                        $checktime = date('Y-m-d H:i:s', strtotime($value->punch_time));
                    }
                    $as_info = $getEmployees[$userId]??'';
                    $attHis = [];
                    if($as_info !='' && $checktime != null && $as_info->as_status == 1){
                        // attendance job process
                        $queue = [];
                        $queue['checktime'] = $checktime;
                        $queue['as_info'] = $as_info;
                        $queue['unit'] = $unit;
                        if($connection != '' && isset($value->id)){
                            $queue['connection'] = $connection;
                            $queue['connection_att_id'] = $value->id;
                        }
                        $recordDate = date("Y-m-d", strtotime($checktime));
                        // check month close or not
                        $row['unit_id'] = $as_info->as_unit_id;
                        $row['month'] = date('m', strtotime($recordDate));
                        $row['year'] = date('Y', strtotime($recordDate));
                        $checkLock = monthly_activity_close($row);
                        if($checkLock == 1){
                            DB::table('error')->insert(['msg' => 'Att syn issue unit lock - '.$as_info->as_id.' - '.$as_info->as_unit_id.' - '.$recordDate]);
                            continue;
                        }
                        
                        $attHis['as_id'] = $as_info->as_id;
                        $attHis['unit_id'] = $as_info->as_unit_id;
                        $attHis['att_date'] = $recordDate;
                        $attHis['raw_data'] = $checktime;
                        $attHis['unit'] = $unit;
                        // $attHis['device_id'] = $unit;
                        $rowData[] = $attHis;
                        $queueAtt = $this->attAutoSynProcess($queue);
                    }
                }
            }
            
            if(count($rowData) > 0){
                $queueH = (new ProcessAttendanceHistory($rowData))
                ->delay(Carbon::now()->addSeconds(15));
                dispatch($queueH);
            }
            return 'success';
        } catch (\Exception $e) {
            DB::table('error')->insert(['msg' => 'Att syn unit - '.$unit.' - '.$e->getMessage()]);
            return 'error';
        }
    }

    public function autoAttLineDataProcess($att, $searchColumn, $unit, $addHour, $connection)
    {
        // dd($att, $searchColumn, $unit, $addHour, $connection);
        $totalRow = count($att) - 1;
        $empIds = collect($att)->unique('user_id')->pluck('user_id')->all();
        // dd($empIds);
        $getEmployees = Employee::
            select('as_id', 'associate_id', 'as_unit_id', 'as_status', 'shift_roaster_status', 'as_ot', 'as_designation_id', 'as_rfid_code', 'as_subsection_id')
            ->whereIn($searchColumn, $empIds)
            // ->where('as_status', '!=', 0)
            ->get()
            ->keyBy($searchColumn);
        $getLine = collect(line_by_id())->where('hr_line_unit_id', $unit)->where('hr_line_status', 1)->pluck('hr_line_id','hr_line_name');
        try {
            $rowData = [];
            foreach ($att as $key => $value) {
                $userId = $value->user_id;
                if(strlen($userId)>1){
                    if((int)$addHour > 0){
                        $checktime = Carbon::createFromFormat('Y-m-d H:i:s', $value->punch_time)->addHours(6); // check time means punch time 
                    }else{
                        $checktime = date('Y-m-d H:i:s', strtotime($value->punch_time));
                    }
                    $as_info = $getEmployees[$userId]??'';
                    $attHis = [];
                    if($as_info !='' && $checktime != null && $as_info->as_status == 1){
                        // attendance job process
                        $queue = [];
                        $queue['checktime'] = $checktime;
                        $queue['as_info'] = $as_info;
                        $queue['unit'] = $unit;
                        if($connection != '' && isset($value->id)){
                            $queue['connection'] = $connection;
                            $queue['connection_att_id'] = $value->id;
                        }
                        // check line
                        $lineInfoEx = explode('$',$value->terminal_alias);
                        $lineName = end($lineInfoEx);
                        $lineId = $getLine[$lineName]??'';
                        // dd($lineId);
                        if($lineId == ''){
                            DB::table('error')->insert(['msg' => 'Att syn line device issue - '.$value->terminal_alias.' - '.$as_info->as_id.' - '.$as_info->as_unit_id]);
                            continue;
                        }
                        // dd($lineName);
                        $recordDate = date("Y-m-d", strtotime($checktime));
                        // check month close or not
                        $row['unit_id'] = $as_info->as_unit_id;
                        $row['month'] = date('m', strtotime($recordDate));
                        $row['year'] = date('Y', strtotime($recordDate));
                        $checkLock = monthly_activity_close($row);
                        if($checkLock == 1){
                            DB::table('error')->insert(['msg' => 'Att syn issue unit lock - '.$as_info->as_id.' - '.$as_info->as_unit_id.' - '.$recordDate]);
                            continue;
                        }
                        
                        $attHis['line_id'] = $lineId;
                        // $attHis['associate_id'] = $as_info->associate_id;
                        $attHis['as_id'] = $as_info->as_id;
                        $attHis['designation_id'] = $as_info->as_designation_id;
                        $attHis['sub_section_id'] = $as_info->as_subsection_id;
                        $attHis['unit_id'] = $as_info->as_unit_id;
                        $attHis['in_date'] = $recordDate;
                        $attHis['raw_data'] = $checktime;
                        $attHis['unit_id'] = $unit;
                        // $attHis['device_id'] = $unit;
                        $rowData[] = $attHis;
                        $queueAtt = $this->attLineDeviceProcess($attHis);
                        // dd($queueAtt);
                    }
                }
            }
            // dd($rowData);
            
            return 'success';
        } catch (\Exception $e) {
            dd($e->getMessage());
            DB::table('error')->insert(['msg' => 'Att syn unit - '.$unit.' - '.$e->getMessage()]);
            return 'error';
        }
    }

    public function attDataProcess($att)
    {
        $totalRow = count($att) - 1;
        $rowData = [];
        $unit = 1; // device id place unit
        $empIds = collect($att)->unique('user_id')->pluck('user_id')->all();
        
        $getEmployees = Employee::
            select('as_id', 'associate_id', 'as_unit_id', 'as_status', 'shift_roaster_status', 'as_ot', 'as_designation_id')
            ->whereIn('associate_id', $empIds)
            ->where('as_status', '!=', 0)
            ->get()
            ->keyBy('associate_id');
        // dd($getEmployees);
        try {
            foreach ($att as $key => $value) {
                $userId = $value->user_id;
                $checktime = Carbon::createFromFormat('Y-m-d H:i:s', $value->punch_time)->addHours(6); // check time means punch time 
                if(strlen($userId)>0){
                    $as_info = $getEmployees[$userId]??'';
                    $attHis = [];
                    if($as_info !='' && $checktime != null){
                        $recordDate = date("Y-m-d", strtotime($checktime));
                        $attHis['as_id'] = $as_info->as_id;
                        $attHis['unit_id'] = $as_info->as_unit_id;
                        $attHis['att_date'] = $recordDate;
                        $attHis['raw_data'] = $checktime;
                        $attHis['unit'] = $unit;
                        $attHis['device_id'] = $value->devid;
                        $rowData[] = $attHis;
                        // dd($rowData);
                        if($totalRow == $key && count($rowData) > 0){
                            // $queueH = (new ProcessAttendanceHistory($rowData))
                            // ->delay(Carbon::now()->addSeconds(15));
                            // dispatch($queueH);
                        }
                    }
                    
                    if($as_info !='' && $checktime != null && $as_info->as_status == 1){
                        
                        // attendance job process
                        $queue = [];
                        $queue['checktime'] = $checktime;
                        $queue['as_info'] = $as_info;
                        $queue['unit'] = $unit;
                        
                        $queueAtt = $this->attAutoSynProcess($queue);
                        // $queueAtt = (new ProcessAttendanceAutoSynData($queue))
                        // ->onQueue('attautosyn')
                        // ->delay(Carbon::now()->addSeconds(2));
                        // dispatch($queueAtt);
                    }
                }
            }
            if(count($rowData) > 0){
                $queueH = (new ProcessAttendanceHistory($rowData))
                ->delay(Carbon::now()->addSeconds(15));
                dispatch($queueH);
            }
            
            return 'success';
        } catch (\Exception $e) {
            DB::table('error')->insert(['msg' => 'Att syn in-house - '.$e->getMessage()]);
            return 'error';
        }
    }

    public function attAutoSynProcess($rawData)
    {
        $as_info = $rawData['as_info'];
        $yesterday = date('Y-m-d', strtotime('-1 day', strtotime($rawData['checktime']))); 
        $today = date('Y-m-d', strtotime($rawData['checktime']));
        // get shift section
        $getShiftDate = $this->shiftRepository->getRangeWiseShiftPropertiesByEmployee($as_info->associate_id, $yesterday, $today);
        $getShift = $getShiftDate[$today];
        // $shift = $getShift->time;
        $this->attendanceCrud($rawData, $getShift);
    }

    public function attendanceCrud($rawData, $getShift)
    {
        $checktime = $rawData['checktime'];
        $as_info = $rawData['as_info'];
        $unit = $rawData['unit'];
        $unitId = $as_info['as_unit_id'];
        $month = date('m', strtotime($checktime));
        $year = date('Y', strtotime($checktime));
        $today = date("Y-m-d", strtotime($checktime));
        $day_of_date = date('j', strtotime($checktime));
        $tableName = get_att_table($unitId);
        try {
            $checkHolidayFlag = 0;
            // check holiday individual
            $getHoliday = HolidayRoaster::getHolidayYearMonthAsIdDateWise($year, $month, $as_info->associate_id, $today);
             //dd($getHoliday);exit;
            if($getHoliday != null && $getHoliday->remarks == 'Holiday'){
                $checkHolidayFlag = 1;
            }else if($getHoliday == null){
                if($as_info->shift_roaster_status == 0){
                    $getYearlyHoliday = YearlyHolyDay::getCheckUnitDayWiseHoliday($as_info->as_unit_id, $today);
                    if($getYearlyHoliday != null && $getYearlyHoliday->hr_yhp_open_status == 0){
                        $checkHolidayFlag = 1;
                    }
                }
            }

            $checkLeaveFlag = 0;
            $getLeave = DB::table('hr_leave')
                ->where('leave_ass_id', $as_info->associate_id)
                ->where('leave_from', '<=', $today)
                ->where('leave_to', '>=', $today)
                ->where('leave_status',1)
                ->exists();
            
            if($getLeave){
                $checkLeaveFlag = 1;
            }
            // $getShift = (object)$getShift;

            $shift = $getShift->time;
            if((int)$shift->intime_range < 1){
                $shift->intime_range = 4;
            }
            $shift_name         = $shift->hr_shift_name;
            $shift_code         = $shift->hr_shift_code;
            $shift_start_time   = $shift->hr_shift_start_time;
            $shift_end_time     = $shift->hr_shift_end_time;
            $shift_break_time   = $shift->hr_shift_break_time;
            $shift_night_flag   = $shift->hr_shift_night_flag;
            $intimeRange        = (int)$shift->intime_range??4;
            $billEligible       = '';

            if($intimeRange < 1){
                $intimeRange = 4;
            }
            //
            $queueName = 'default';
            if($unit == 2){
                $queueName = 'ceilatt';
            }
            $data = [];
            $punch_date = date('Y-m-d', strtotime($checktime));

            $shift_start = $punch_date." ".$shift_start_time;
            $shift_end = $punch_date." ".$shift_end_time;
            $shift_time_end = date("Y-m-d H:i:s", strtotime("+".$shift_break_time." minute", strtotime($punch_date.' '.$shift_end_time)));
            if($shift_night_flag == "1"){
                $shift_time_end = date("Y-m-d H:i:s", strtotime("+1 day", strtotime($shift_time_end)));
            }
            $shift_in_time = Carbon::createFromFormat('Y-m-d H:i:s', $shift_start);
            $shift_out_time = Carbon::createFromFormat('Y-m-d H:i:s', $shift_end);
        
            if($shift_out_time < $shift_in_time){
                $shift_out_time = $shift_out_time->copy()->addDays(1);
            }

            //shift start range
            $shift_start_begin = $shift_in_time->copy()->subHours(2); // 2 hour
            $shift_start_end = $shift_in_time->copy()->addHours($intimeRange);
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
                    $checkDay = EmployeeHelper::employeeDateWiseStatus(date('Y-m-d', strtotime($last_punch->out_time)), $as_info->associate_id, $as_info->as_unit_id, $as_info->shift_roaster_status);
                    if($checkDay == 'open'){
                        if($last_punch->in_time != null){ 
                            DB::table($tableName)->where('id', $last_punch->id)->update([
                                'out_time' => null, 'ot_hour' => 0]);
                        }else{
                            DB::table($tableName)->where('id', $last_punch->id)->delete();
                        }
                    }
                    $last_punch = DB::table($tableName)->where('id', $last_punch->id)->first();

                }
            }

            if($shift_start_begin <= $check_time && $check_time <= $shift_start_end  && $checkHolidayFlag == 0 && $checkLeaveFlag == 0){
                // $checkInTimeFlag = 0;
                if(empty($last_punch)){
                    $punchId = DB::table($tableName)
                    ->insertGetId([
                        'as_id' => $as_info->as_id,
                        'in_date' => date('Y-m-d', strtotime($checktime)),
                        'in_time' => $checktime,
                        'hr_shift_code' => $shift_code,
                        'break_minute' => $shift_break_time??null,
                        'shift_start' => $shift_start??null,
                        'shift_end' => $shift_time_end??null,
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
            else if(($shift_end_begin <= $check_time) && ($check_time <= $shift_end_end)  && $checkHolidayFlag == 0 && $checkLeaveFlag == 0){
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
                        'in_time' => date('Y-m-d H:i:s', strtotime($shift_start)),
                        'out_time' => $checktime,
                        'hr_shift_code' => $shift_code,
                        'break_minute' => $shift_break_time??null,
                        'shift_start' => $shift_start??null,
                        'shift_end' => $shift_time_end??null,
                        'remarks'       => "DSI",
                        'in_unit' => $unit,
                        'out_unit' => $unit
                    ]);
                }
            }
            else{
                // if Friday night check att exist in morning
                // check if shift has times
                if($shift->ot_shift != null){
                    $ot_shift = DB::table('hr_shift')
                        ->where('hr_shift_name', $shift->ot_shift)
                        ->where('hr_shift_unit_id', $shift->hr_shift_unit_id)
                        ->where('ot_status', 1)
                        ->orderBy('hr_shift_id','DESC')
                        ->first();
                    if($ot_shift){
                        $sot = $this->extractSpecialOT($punch_date, $check_time, $as_info, $ot_shift);
                        if($sot == 1) return 'success';
                    }
                }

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
                    return "Month Activity Lock";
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

                $getShift = $this->shiftRepository->getEmployeeShiftByDate($as_info->associate_id, $punch_date);
                $shift = $getShift->time;

                $shift_name= $shift->hr_shift_name;
                $shift_code_new= $shift->hr_shift_code;
                $shift_start_time= $shift->hr_shift_start_time;
                $shift_end_time= $shift->hr_shift_end_time;
                $shift_night_flag= $shift->hr_shift_night_flag;
                $shift_break_time = $shift->hr_shift_break_time;
                $billEligible = '';
                $intimeRange = (int)$shift->intime_range??4;
                $billEligible  = '';
                if($intimeRange < 1){
                    $intimeRange = 4;
                }

                $shift_start = $punch_date." ".$shift_start_time;
                $shift_end = $punch_date." ".$shift_end_time;
                $shift_time_end = date("Y-m-d H:i:s", strtotime("+".$shift_break_time." minute", strtotime($punch_date.' '.$shift_end_time)));
                if($shift_night_flag == "1"){
                    $shift_time_end = date("Y-m-d H:i:s", strtotime("+1 day", strtotime($shift_time_end)));
                }
                $shift_in_time_new = Carbon::createFromFormat('Y-m-d H:i:s', $shift_start);

                $shift_out_time_new = Carbon::createFromFormat('Y-m-d H:i:s', $shift_end);
                // return $shift_in_time_new.' '.$shift_out_time_new;
            
                if($shift_out_time_new < $shift_in_time_new){
                    $shift_out_time_new = $shift_out_time_new->copy()->addDays(1);
                }

                //shift start range
                $shift_start_begin_new = $shift_in_time_new->copy()->subHours(2); // 2 hour
                $shift_start_end_new = $shift_in_time_new->copy()->addHours($intimeRange);
                //shift end rage
                $shift_end_begin_new = $shift_start_end_new->copy()->addSeconds(1); // after 4 hour
                // $shift_end_end= $shift_out_time_new+28800; // 8 hour OT calculate in previous system
                // $shift_end_end= $shift_end_begin+68399; // 18 hour 59 minute 59 second
                $shiftDiffNew = strtotime($shift_out_time_new) - strtotime($shift_in_time_new); //total shift time
                $totalShiftDiffNew = $shiftDiffNew + ($shift_break_time*60); // allow time 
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
                    // eliminate out time if out of range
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
                            DB::table($tableName)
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
                        // check this day holiday or leave
                        $today = date('Y-m-d', strtotime($check_time->copy()->subDays(1)->format('Y-m-d')));

                        $checkLeaveFlag = 0;
                        $getLeave = DB::table('hr_leave')
                        ->where('leave_ass_id', $as_info->associate_id)
                        ->where('leave_from', '<=', $today)
                        ->where('leave_to', '>=', $today)
                        ->where('leave_status',1)
                        ->exists();
                        
                        if($getLeave){
                            $checkLeaveFlag = 1;
                        }
                        $checkHolidayFlag = 0;
                        // check holiday individual
                        $getHoliday = HolidayRoaster::getHolidayYearMonthAsIdDateWise($year, $month, $as_info->associate_id, $today);
                         //dd($getHoliday);exit;
                        if($getHoliday != null && $getHoliday->remarks == 'Holiday'){
                            $checkHolidayFlag = 1;
                            // $msg[] = $value." - ".$today." Holiday for roster this employee";
                            // continue;
                        }else if($getHoliday == null){
                            if($as_info->shift_roaster_status == 0){
                                $getYearlyHoliday = YearlyHolyDay::getCheckUnitDayWiseHoliday($as_info->as_unit_id, $today);
                                 //dd($getYearlyHoliday);exit;
                                if($getYearlyHoliday != null && $getYearlyHoliday->hr_yhp_open_status == 0){
                                    $checkHolidayFlag = 1;
                                    // $msg[] = $value." - ".$today." Holiday for this employee";
                                    // continue;
                                }
                            }
                        }
                        if(!empty($shift_code_new) && $checkHolidayFlag == 0 && $checkLeaveFlag == 0){
                            $defaultInTime = date("Y-m-d H:i:s", strtotime($shift_start));
                            $punchId = DB::table($tableName)
                            ->insertGetId([
                                'as_id' => $as_info->as_id,
                                'in_date' => date('Y-m-d', strtotime($defaultInTime)),
                                'in_time' => $defaultInTime,
                                'out_time'      => $checktime,
                                'hr_shift_code' => $shift_code_new,
                                'break_minute' => $shift_break_time??null,
                                'shift_start' => $shift_start??null,
                                'shift_end' => $shift_time_end??null,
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
            // process attendance
            if(isset($last_punch) && !empty($last_punch) && $last_punch != null){
                $punchId = $last_punch->id;
            }
            if(isset($punchId) && $punchId != null){
                /*if(!isset($last_punch) || $last_punch == null){
                    $last_punch = DB::table($tableName)
                    ->where('id', $punchId)
                    ->first();
                }*/
                $last_punch = DB::table($tableName)
                    ->where('id', $punchId)
                    ->first();
                if($last_punch != null){
                    $break_minute = $shift_break_time;
                    $shift_start = $last_punch->in_date.' '.$shift_start_time;
                    $shift_end = date("Y-m-d H:i:s", strtotime("+".$break_minute." minute", strtotime($last_punch->in_date.' '.$shift_end_time)));
                    if($shift_night_flag == "1"){
                        $shift_end = date("Y-m-d H:i:s", strtotime("+1 day", strtotime($shift_end)));
                    }
                    $otHour = 0;
                    // OT hour 
                    if($as_info->as_ot == '1'){
                        if($last_punch->out_time != null && $last_punch->in_time != null && $last_punch->remarks != 'DSI'){
                            $punch = (object)$last_punch;
                            // $otHour = $this->overtimeRepository->calculateOvertime($punch, $as_info, $getShift);
                            $getOtBreak = $this->overtimeRepository->calculateOvertimeBreak($punch, $as_info, $getShift);
                            $otHour = $getOtBreak['ot']??0;
                            $break_minute = $getOtBreak['break_time']??$break_minute;
                            $shift_end = $getOtBreak['shift_end']??$shift_end;
                        }
                    }
                    DB::table($tableName)
                    ->where('id', $last_punch->id)
                    ->update([
                        'ot_hour' => $otHour,
                        'break_minute' => $break_minute,
                        'shift_start' => $shift_start,
                        'shift_end' => $shift_end,
                        'night_flag' => $shift_night_flag
                    ]); 
                }

                $queue = (new ProcessAttendanceFile($tableName, $punchId, $shift_name, $shift_start_time, $billEligible, $shift_night_flag))
                ->onQueue($queueName)
                ->delay(Carbon::now()->addSeconds(2));
                dispatch($queue);

                if($unit == 1001){
                    $yearMonth = date('Y-m', strtotime($checktime));
                    $month = date('m', strtotime($checktime)); 
                    $year = date('Y', strtotime($checktime)); 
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
            }else{
                $attType = 0;
                if($checkHolidayFlag == 1){
                    $attType = 1; // 1 for holiday 
                }elseif($checkLeaveFlag == 1){
                    $attType = 2; // 2 for leave 
                }

                if($attType != 0){
                    AttendanceUndeclared::insertOrIgnore([
                        'as_id' => $as_info->as_id,
                        'unit_id' => $as_info->as_unit_id,
                        'punch_date' => date('Y-m-d', strtotime($checktime)),
                        'punch_time' => date('H:i:s', strtotime($checktime)),
                        'type' => $attType
                    ]);
                }

            }
            
            return 'success';
        } catch (\Exception $e) {
            DB::table('error')->insert(['msg' => 'Att syn from attendance - '.$e->getMessage()]);
            return 'error';
        }
    }

    public function attLineDeviceProcess($rawData='')
    {
        // dd($rawData);
        try {
            $checkAtt = DB::table('hr_att_line_device')
                ->where('as_id', $rawData['as_id'])
                ->where('in_date', $rawData['in_date'])
                ->where('line_id', $rawData['line_id'])
                ->orderBy('id', 'desc')
                ->first();
            if($checkAtt == null){
                $rawData['in_time'] = $rawData['raw_data'];
                unset($rawData['raw_data']);
                DB::table('hr_att_line_device')
                    ->insert($rawData);
            }else{
                // check update intime/outtime
                if($checkAtt->in_time > $rawData['raw_data']){
                    // in update
                    DB::table('hr_att_line_device')->where('id', $checkAtt->id)->update(['in_time' => $rawData['raw_data']]);
                }elseif($checkAtt->out_time < $rawData['raw_data']){
                    // out update
                    DB::table('hr_att_line_device')->where('id', $checkAtt->id)->update(['out_time' => $rawData['raw_data']]);
                }
            }
            
        } catch (\Exception $e) {
            DB::table('error')->insert(['msg' => 'Att line device syn unit - '.$unit.' - as_id'.$rawData['as_id'].' - '.$e->getMessage()]);
        }
    }

    public function absentProcess($date = '')
    {
        $date = $date == ''?date('Y-m-d'):$date;
        $units = [
            1
        ];
        foreach ($units as $unit) {
            $tableName = get_att_table($unit);
            $queryEmp = DB::table('hr_as_basic_info')
            ->select('as_id', 'associate_id', 'as_status_date', 'as_doj', 'as_unit_id', 'shift_roaster_status')
            ->where('as_status', 1);
            if($unit == 1){
                $queryEmp->whereIn('as_unit_id', [1, 4, 5, 9]);
            }else{
                $queryEmp->where('as_unit_id', $unit);
            }
            $getEmp = $queryEmp->get()->keyBy('as_id');
            $getEmpIds = collect($getEmp)->pluck('as_id');
            $getData = DB::table($tableName)
            ->select('as_id')
            ->where('in_date', $date)
            ->pluck('as_id')
            ->toArray();

            $arrayDiff = array_diff($getEmpIds, $getData);
            $absentInsert = [];
            foreach ($arrayDiff as $key => $value) {
                $getEmployee = $getEmp[$value]??'';
                if($getEmployee != ''){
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
                        
                        if($date >= $getEmployee->as_doj && $shiftFlag == 0){
                            $getHoliday = HolidayRoaster::getHolidayYearMonthAsIdDateWiseRemarkMulti($year, $month, $getEmployee->associate_id, $date, ['Holiday', 'OT']);
                            if($getHoliday == null && $getEmployee->shift_roaster_status == 0){
                                $getHoliday = YearlyHolyDay::getCheckUnitDayWiseHolidayStatusMulti($getEmployee->as_unit_id, $date, [0, 2]);
                            }
                            
                            if($getHoliday == null){
                                $getLeave = DB::table('hr_leave')
                                ->where('leave_ass_id', $getEmployee->associate_id)
                                ->where('leave_from', '<=', $date)
                                ->where('leave_to', '>=', $date)
                                ->where('leave_status',1)
                                ->first();
                                //
                                $getAbsent = DB::table('hr_absent')
                                ->where('associate_id', $getEmployee->associate_id)
                                ->where('hr_unit', $getEmployee->as_unit_id)
                                ->where('date', $date)
                                ->first();

                                if($getLeave == '' && $getAbsent == ''){
                                    $absentInsert[] = [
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

            // insert Absent
            if(count($absentInsert) > 0){
                $chunk = collect($absentInsert)->chunk(50);
                foreach ($chunk as $key => $n) {        
                    DB::table('hr_absent')->insertOrIgnore(collect($n)->toArray());
                }

                // update cache
                cache_daily_operation($unit);
            }
        }
    }

    public function extractSpecialOT($date, $time, $emp, $shift)
    {
        $start = $date." ".$shift->hr_shift_start_time;

        $in_time = Carbon::createFromFormat('Y-m-d H:i:s', $start);
        $in_time_begin = $in_time->copy()->subHours(2);
        $in_time_end   = $in_time->copy()->addHours(1);



        $end   = $date." ".$shift->hr_shift_end_time;
        $out_time = Carbon::createFromFormat('Y-m-d H:i:s', $end);
        $out_time_begin = $in_time_end->copy()->addSecond();
        $out_time_end   = $out_time->copy()->addHours(5);

        $last_punch = DB::table('hr_att_special')
                        ->where([
                            'in_date' => $date,
                            'as_id' => $emp->as_id
                        ])
                        ->first();
        $dt = [];

        if($last_punch){
            // check in
            if(($in_time_begin <= $time &&  $in_time_end >= $time) && ($time <= $last_punch->in_time  || $last_punch->in_time == null)){
                $dt['in_time'] = $time;
                $last_punch->in_time = $time;
            }else if(($out_time_begin <= $time &&  $out_time_end >= $time) && ($time >= $last_punch->out_time || $last_punch->out_time == null )){
                $dt['out_time'] = $time;
                $last_punch->out_time = $time;
            }

            // update ot
            if($last_punch->in_time != null && $last_punch->out_time != null){
                $dt['ot_hour'] = $this->fullot($last_punch->in_time, $start, $last_punch->out_time,  $shift->hr_shift_break_time);

            }
            DB::table('hr_att_special')
                ->where('id',$last_punch->id)
                ->where('as_id',$emp->as_id)
                ->update($dt);

        }else{
            $dt = array(
                'in_date' => $date,
                'as_id' => $emp->as_id,
                'hr_shift_code' => $shift->hr_shift_code
            );
            if($in_time_begin <= $time &&  $in_time_end >= $time){
                $dt['in_time'] = $time;
            }else if($out_time_begin <= $time &&  $out_time_end >= $time){
                $dt['out_time'] = $time;
            }else{
                return 0;
            }
            DB::table('hr_att_special')
                ->insert($dt);
        }
        return 1;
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
	
}