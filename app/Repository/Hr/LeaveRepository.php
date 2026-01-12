<?php

namespace App\Repository\Hr;


use App\Jobs\ProcessDailyActivity;
use App\Jobs\ProcessUnitWiseSalary;
use App\Models\Employee;
use App\Models\Hr\EarnedLeave;
use App\Models\Hr\Leave;
use App\Models\Hr\LeaveApproval;
use App\Models\Hr\SalaryAdjustDetails;
use App\Models\Hr\SalaryAdjustMaster;
use App\Packages\QueryExtra\QueryExtra;
use App\Repository\Hr\AttendanceRepository;
use Carbon\Carbon;
use DB, Cache;

class LeaveRepository 
{
    const SICK_LEAVE    = 14;

    const CASUAL_LEAVE  = 10;

    const MAX_EL  = 40; // for staff employee

    protected $leaveBalanceStructure = [
        'sick' => [
            'total' => self::SICK_LEAVE,
            'enjoyed' => 0,
        ],
        'casual' => [
            'total' => self::CASUAL_LEAVE,
            'enjoyed' => 0,
        ],
        'earned' => [
            'total' => 0,
            'enjoyed' => 0,
        ],
    ];

    protected $attendanceRepository;

    public function __construct(AttendanceRepository $attendanceRepository)
    {
        $this->attendanceRepository = $attendanceRepository;
    }


    /**
     * steps of leave entry
     * 1. Leave form validation
     * 2. Leave Balance check
     * 3. If previous month, check monthly salary lock
     *    (a) locked == 1 && absent that day => employee will get leave adjustment
     *    (b) locked == 0 => salary process of previous month
     * 4. Remove present and absent records
     * 5. Process Salary
     *
     * @param  params  $request 
     * @return 
     */
    
    

    public function store($request)
    {
        DB::beginTransaction();
        try{

            $associateId = $request->leave_ass_id;
            $employee = $this->getEmployeeWithBenefit($associateId);

            $days    = count($request->leave_days);

            $verify  = $this->verifyLeaveBalanceByYear($associateId, $request->leave_type, date('Y', strtotime($request->leave_from)), $days);

            if($verify['success'] ==  false){
                return back()->withInput()->with('error', $verify['message']);
            }

            // store leave data
            $firstDateOfCurrentMonth = date('Y-m-01');

            // leave entry records
            $leaveEntry = [];

            
            $processLastMonthSalary = false;
            $processCurrentMonthSalary = false;
            $leaveAdjustment    = [];

            $minDay = min($request->leave_days);

            // $lastMonth = date('Y-m-d', strtotime('-1 month'));
            $lastMonth = date('Y-m-d', strtotime($request->leave_from));
            $lockUnitId = $employee->as_unit_id;
            if(isset($employee->as_location) && in_array($employee->as_location, [12, 13])) {
                $lockUnitId = 1;
            }
            $lockActivity = monthly_activity_close([
                'month' => date('m', strtotime($lastMonth)),
                'year'  => date('Y', strtotime($lastMonth)),
                'unit_id'  => $lockUnitId
            ]);
            


            foreach($request->leave_days as $key => $dt){
                // separate entry for leave records
                $leaveEntry[$key] = [
                    'leave_ass_id' => $associateId,
                    'leave_type'   => $request->leave_type,
                    'leave_from'   => $dt,
                    'leave_to'     => $dt,
                    'leave_status' => 1,
                    'leave_applied_date' => $request->leave_applied_date??date('Y-m-d'),
                    'leave_comment'=> $request->leave_comment??'',
                    'created_by' => auth()->user()->id
                ];

                // check leave is previous month
                if($firstDateOfCurrentMonth > $dt){
                    // leave will be adjusted if salary locked
                    if($lockActivity == 0){
                        $processLastMonthSalary = true;
                    }else{
                        // add leave adjustment comment
                        $leaveEntry[$key]['leave_comment']   = 'Adjustment for '.date('F, Y', strtotime($request->leave_applied_date));
                        // should not generate salary and make adjustment
                        $leaveAdjustment[] = $dt; 

                    }
                }else{
                    $processCurrentMonthSalary = true;
                }
            }
            //dd($leaveEntry);
            
            // if leave exists => insert
            $leave = Leave::insert($leaveEntry);

            if($leave){
                if(count($leaveAdjustment) > 0){
                    // first check is there any present exists
                    $basic = ($employee->ben_basic/30);
                    $month = date('m', strtotime($request->leave_applied_date));
                    $year = date('Y', strtotime($request->leave_applied_date));
                    $this->leaveAdjust($associateId, $month, $year, $basic ,$leaveAdjustment);
                }

                // remove absent data
                $absent = $this->attendanceRepository->removeAbsent($associateId, $request->leave_days);
                // remove attendance data
                $absent = $this->attendanceRepository->removePresent(
                        $employee->as_unit_id, $employee->as_id, $request->leave_days
                    );

                // now call salary process of last month
                if($processLastMonthSalary){
                    $this->callSalaryProcess($employee->as_id, $employee->as_unit_id, $lastMonth);
                }
                // now call salary process of current month
                if($processCurrentMonthSalary){
                    $this->callSalaryProcess($employee->as_id, $employee->as_unit_id);
                }
            }

            DB::commit();
            return back()->with('success', 'Leave successfully entry');
        } catch (\Exception $e) {
            DB::rollback();
            $bug = $e->getMessage();
            return back()->withInput()->with('error', $bug);
        }
    }

    /**
     * Get employee basic info
     *
     * @param  string  $associateId 
     * @return collection
     */

    public function getEmployeeWithBenefit($associateId)
    {
        return DB::table('hr_as_basic_info as b')
                ->select('b.as_id','b.associate_id','b.as_unit_id', 'b.as_location','b.as_doj','b.shift_roaster_status','ben.ben_current_salary','ben.ben_basic')
                ->leftJoin('hr_benefits as ben','b.associate_id','ben.ben_as_id')
                ->where('b.associate_id', $associateId)
                ->first();
    }


    /**
     * call salary process
     *
     * @param  string  $as_id 
     * @param  int  $unit_id 
     * @param  date  $monthYear 
     * @return boolean
     */

    public function callSalaryProcess($as_id, $unit_id, $date = null)
    {
        $nMonth = ($date == null)? date('Y-m-d'):$date;
        $table = get_att_table($unit_id);
        $month = date('m', strtotime($nMonth));
        $year  = date('Y', strtotime($nMonth));
        $days  = ($date == null)?date('d'):date('t',strtotime($nMonth));

        $queue = (new ProcessUnitWiseSalary($table, $month, $year, $as_id, $days))
            ->onQueue('salarygenerate')
            ->delay(Carbon::now()->addSeconds(2));
            dispatch($queue);
    }


    /**
     * add leave adjustment
     *
     * @param  string  $associate_id 
     * @param  string  $month 
     * @param  string  $year 
     * @param  array   $adjust_days 
     * @return boolean
     */

    public function leaveAdjust($associate_id, $month, $year, $basic ,$adjust_days)
    {
        if(count($adjust_days)){
            $master = SalaryAdjustMaster::firstOrNew([
                'associate_id' => $associate_id,
                'month' => $month,
                'year' => $year
            ]);
            $master->save();

            $adjust = [];
            foreach($adjust_days as $key => $dt){
                $adjust[] = [
                    'salary_adjust_master_id' => $master->id,
                    'date' => $dt,
                    'amount' => round($basic,2),
                    'type'   => 1
                ];
            }
            SalaryAdjustDetails::insert($adjust);
        }
    }


    public function chekLockActivity($date, $unit)
    {
        return monthly_activity_close([
            'month' => date('m', strtotime($date)),
            'year'  => date('Y', strtotime($date)),
            'unit'  => $unit
        ]);
    }

    /**
     * get leave days of an employee
     *
     * @param  string  $associateId 
     * @param  string  $startDate 
     * @param  string  $endDate 
     * @return array
     */


    public function leaveDays($associateId, $startDate, $endDate = null)
    {
        return Leave::where('leave_ass_id', $associateId)
            ->when($endDate != null, function($q) use ($startDate, $endDate) {
                $q->where('leave_from','>=', $startDate)
                  ->where('leave_from','<=', $endDate);
            })->when($endDate == null, function($q) use ($startDate) {
                $q->where('leave_from',$startDate);
            })
            ->get();
    }

    /**
     * verify leave balance Employee
     *
     * @param  string  $asId 
     * @param  string  $type 
     * @param  int     $day 
     * @return array
     */

    public function verifyLeaveBalance($asId, $type, $day = 0)
    {
        $type     = strtolower($type);
        if($type != 'special'){
            $balance  = $this->getLeaveBalance($asId);
            
            $availNow = $balance->{$type}->total - $balance->{$type}->enjoyed;
            //$availNow = ($type == 'earned' )?($availNow/2):$availNow;
            if($day > $availNow){
                return [
                    'success' => false,
                    'message' => 'This employee has only '.$availNow.' day(s) of '.ucwords($type).' leave'  
                ];
            }
        }

        return [
            'success' => true
        ];
    }

    /**
     * verify leave balance Employee
     *
     * @param  string  $asId 
     * @param  string  $type 
     * @param  int     $day 
     * @param  int     $year 
     * @return array
     */

    public function verifyLeaveBalanceByYear($asId, $type, $year, $day = 0)
    {
        $type     = strtolower($type);
        if($type != 'special'){
            $balance  = $this->getLeaveBalanceByYear($asId, $year);
            
            $availNow = $balance->{$type}->total - $balance->{$type}->enjoyed;
            //$availNow = ($type == 'earned' )?($availNow/2):$availNow;
            if($day > $availNow){
                return [
                    'success' => false,
                    'message' => 'This employee has only '.$availNow.' day(s) of '.ucwords($type).' leave'  
                ];
            }
        }

        return [
            'success' => true
        ];
    }

    /**
     * get leave balance of an Employee
     *
     * @param  string  $asId 
     * @param  string  $type 
     * @param  int     $day 
     * @return array   of balance sheet ref to $this->leaveBalanceStructure
     */
    public function getLeaveBalance($asId, $as_doj = null)
    {

        $enjoyed = $this->getEnjoyedLeaveByYear($asId);
        $earned  = $this->getEarnedLeaveBalance($asId);

        // convert array to object
        $bl = json_decode(json_encode($this->leaveBalanceStructure));

        // if a employee joined current year override default amount
        if($as_doj){
            if($as_doj > date('Y-01-01') ){
                $month = date('m', strtotime($as_doj));
                $bl->sick->total    = ceil((self::SICK_LEAVE/12)*(12-($month-1)));
                $bl->casual->total  = ceil((self::CASUAL_LEAVE/12)*(12-($month-1)));
            }
        }

        if($enjoyed){
            $bl->sick->enjoyed    = $enjoyed->sick;
            $bl->casual->enjoyed  = $enjoyed->casual;
            $bl->special          = $enjoyed->special;
        }

        if(count($earned)>0){
            $bl->earned->total   = $earned->first()->total; 
            if($enjoyed->earned == 0){
                $bl->earned->enjoyed = $earned->first()->enjoyed;
            }else{
                $bl->earned->enjoyed = $enjoyed->earned; 
            }
        }

        return $bl;

    }

    /**
     * get leave balance of an Employee
     *
     * @param  string  $asId 
     * @param  string  $type 
     * @param  int     $day 
     * @param  int     $year 
     * @return array   of balance sheet ref to $this->leaveBalanceStructure
     */
    public function getLeaveBalanceByYear($asId, $year, $as_doj=null)
    {


        $enjoyed = $this->getEnjoyedLeaveByYear($asId, $year);
        $earned  = $this->getEarnedLeaveBalance($asId, $year);

        // convert array to object
        $bl = json_decode(json_encode($this->leaveBalanceStructure));

        // if a employee joined current year override default amount
        if($as_doj){
            if($as_doj > date('Y-01-01') ){
                $month = date('m', strtotime($as_doj));
                $bl->sick->total    = ceil((self::SICK_LEAVE/12)*(12-($month-1)));
                $bl->casual->total  = ceil((self::CASUAL_LEAVE/12)*(12-($month-1)));
            }
        }

        if($enjoyed){
            $bl->sick->enjoyed    = $enjoyed->sick;
            $bl->casual->enjoyed  = $enjoyed->casual;
            $bl->special          = $enjoyed->special;
        }

        if(count($earned)>0){
            $bl->earned->total   = $earned->first()->total; 
            $bl->earned->enjoyed = $earned->first()->enjoyed; 
        }

        return $bl;

    }

    /**
     * get enjoyed leave balance of a year an Employee
     *
     * @param  string  $asId 
     * @param  int     $year 
     * @return collection   of leave amount 
     */
    public function getEnjoyedLeaveByYear($asId, $year = null)
    {
        $year = ($year == null)?date('Y'):$year;

        return  Leave::select(
                    DB::raw("
                        SUM(CASE WHEN leave_type = 'Casual' THEN DATEDIFF(leave_to, leave_from)+1 END) AS casual,
                        SUM(CASE WHEN leave_type = 'Earned' THEN DATEDIFF(leave_to, leave_from)+1 END) AS earned,
                        SUM(CASE WHEN leave_type = 'Sick' THEN DATEDIFF(leave_to, leave_from)+1 END) AS sick,
                        SUM(CASE WHEN leave_type = 'Special' THEN DATEDIFF(leave_to, leave_from)+1 END) AS special,
                        SUM(DATEDIFF(leave_to, leave_from)+1) AS total
                    ")
                )
                ->where('leave_status', '1')
                ->whereYear('leave_from', $year)
                ->where("leave_ass_id", $asId)
                ->first();
    }

    /**
     * get editable leave of an Employee after salary lock
     *
     * @param  date    $cutoffDate 
     * @param  string  $associateId 
     * @return collection   
     */
    public function getEditAbleLeave($cutoffDate, $associateId = null)
    {
        return  Leave::where('leave_from','>=', $cutoffDate)
                ->when($associateId != null, function($q){
                    $q->where("leave_ass_id", $associateId);
                })
                ->get();
    }

    /**
     * get earned leave balance of employees
     *
     * @param  string  $asId 
     * @return collection   of leave amount 
     */
    public function getEarnedLeaveBalance($asId, $year = null)
    {
        $year = ($year == null)?date('Y'):$year;
        $asId = is_array($asId)?$asId:[$asId];
        
        return EarnedLeave::whereIn('associate_id', $asId)
                ->where('leave_year', $year)
                ->get();
    }

    public function approvalProcessInitial($request)
    {
        DB::beginTransaction();
        try{

            $associateId = $request->leave_ass_id;
            $employee = $this->getEmployeeWithBenefit($associateId);
            // check already exists
            $check = LeaveApproval::where('as_id', $employee->as_id)->where('start_date', $request->start_date)->where('end_date', $request->end_date)->exists();

            if($check == true){
                $msg = 'Already Exists!';
                return (['type'=>'error', 'msg'=>$msg]);
            }
            
            $days    = count($request->leave_days);

            $verify  = $this->verifyLeaveBalance($associateId, $request->leave_type, $days);

            if($verify['success'] ==  false){
                return (['type'=>'error', 'msg'=>$verify['message']]);
            }
            
            // leave entry records
            $leaveEntry = [];
            $laid = $employee->as_id.date('y', strtotime($request->leave_from)).date('n', strtotime($request->leave_from)).date('d').rand(10,99);
            
            // $lastMonth = date('Y-m-d', strtotime('-1 month'));
            $lastMonth = date('Y-m-d', strtotime($request->leave_from));
            $lockUnitId = $employee->as_unit_id;
            if(isset($employee->as_location) && in_array($employee->as_location, [12, 13])) {
                $lockUnitId = 1;
            }
            $lockActivity = monthly_activity_close([
                'month' => date('m', strtotime($lastMonth)),
                'year'  => date('Y', strtotime($lastMonth)),
                'unit_id'  => $lockUnitId
            ]);

            $leaveProperty = [];
            if($lockActivity == 0){
                foreach($request->leave_days as $key => $dt){
                    // separate entry for leave records
                    $leaveFData = [
                        'leave_ass_id' => $associateId,
                        'leave_type'   => $request->leave_type,
                        'leave_from'   => $dt,
                        'leave_to'     => $dt,
                    ];
                    $leaveProperty[] = $leaveFData;
                    $leaveLData = [
                        'leave_status' => 3, // for approval process
                        'leave_applied_date' => $request->leave_applied_date??date('Y-m-d'),
                        'leave_comment'=> $request->leave_comment??'',
                        'laid'=> $laid,
                        'created_by' => auth()->user()->id
                    ];
                    if($request->platform_app == '1'){
                        $leaveLData['platform_app'] = $request->platform_app;
                    };
                    $leaveData = array_merge($leaveFData, $leaveLData);
                    // dd($leaveData);
                    $leaveEntry[$key] = $leaveData;
                }

                $properties = json_encode($leaveProperty);
                $userFrom = Employee::where('associate_id', $request->send_to)->pluck('as_id')->first();
                // if leave exists => insert
                foreach ($leaveEntry as $entry) {
                    $leaveId = Leave::insertGetId($entry);
                    // File upload
                    $leave_file = '';
                    if ($request->hasFile('leave_supporting_file')) {
                        $filename = time() . "-" . $request->leave_supporting_file->getClientOriginalName();
                        // dump($filename);
                        $directory = 'assets/files/hr_leave/' . date("Y") . '/' . date("m") . '/' . date("d") . '/';
                        if (!is_dir($directory)) {
                            mkdir($directory, 0755, true);
                        }
                        $directory = '/' . $directory;
                        $request->leave_supporting_file->move(public_path($directory), $filename);
        
                        $leave_file = $directory . $filename;
                        // dump($leave_file);
                    }

                    $file =  DB::table('hr_file')->insert([
                        'name' => 'employee_leave',
                        'subject_id' => $leaveId,
                        'subject_type' => 'App\Models\Hr\Leave',
                        'file' => $leave_file,
                    ]);
                }

                // process for approval
                LeaveApproval::create([
                    'as_id' => $employee->as_id,
                    'laid' => $laid,
                    'user_to' => $employee->as_id,
                    'user_from' => $userFrom,
                    'type' => $request->leave_type,
                    'start_date' => $request->leave_from,
                    'end_date' => $request->leave_to,
                    'comment' => $request->leave_comment,
                    'properties' => $properties
                ]);
                $msg = 'Leave Process for Approval';
            }else{
                $msg = 'Leave month activity close!, Please contact HR';
            }
            Cache::forget('leave_approval_count');
            DB::commit();
            return (['type'=>'success', 'msg'=>$msg]);
        } catch (\Exception $e) {
            DB::rollback();
            $msg = $e->getMessage();
            return (['type'=>'error', 'msg'=>$msg]);
        }
    }

    /**
     * get earned leave process by year
     */
    public function processEarnLeave($year = null)
    {
        try {
            $year = ($year == null)?date('Y'):$year;
            $employees = Employee::getActiveEmployeeList(['associate_id', 'as_emp_type_id', 'as_ot']);
            $employeeAtt = $this->getThisYearAttendance(collect($employees)->keys(), $year);

            $previousLeave = $this->getEarnedLeaveBalanceInfo($year);
            
            $leaveEnjoy = $this->getEarnLeaveEnjoy($year);

            $insert = [];

            $update = [];

            foreach($employeeAtt as $key => $att){
                if(isset($employees[$key])){
                    $associateId = $employees[$key]->associate_id;
                    $enjoyLeave = $leaveEnjoy[$associateId]??0;
                    $elEarn = round($att/18, 2);

                    // check previous record 
                    if(isset($previousLeave[$associateId])){
                        // organist data for bulk update
                        if($employees[$key]->as_emp_type_id != 3){ // 3 for worker
                            $empEl = $previousLeave[$associateId];
                            $currentB = ($empEl->carried + $elEarn) - ($enjoyLeave + $empEl->paid);
                            if($currentB > self::MAX_EL){
                                $elEarn = $elEarn - ($currentB - self::MAX_EL);
                                if($elEarn < 0){
                                    $elEarn = 0;
                                }
                            }
                        }
                        $update[$associateId] = [
                            'data'  => [
                                'earned' => $elEarn,
                                'enjoyed' => $enjoyLeave
                            ],
                            'keyval' => $previousLeave[$associateId]->id
                        ];
                    }else{
                        // bulk insert
                        $insert[$associateId] = [
                            'associate_id' => $associateId,
                            'leave_year' => $year,
                            'carried' => 0,
                            'earned' => $elEarn,
                            'enjoyed' => $enjoyLeave
                        ];
                    }
                }

            }

            // bulk update query
            // DB::table('error')->insert(['msg' => count($update).'-'.count($insert)]);

            $update = collect($update)->chunk(200)->toArray();

            foreach($update as $key => $up){
                (new QueryExtra)
                    ->table('hr_earned_leave') 
                    ->whereKey('id')  
                    ->bulkup($up); 
            }

            // bulk insert
            $insert = collect($insert)->chunk(200)->toArray();

            foreach($insert as $key => $ins){
                DB::table('hr_earned_leave')->insertOrIgnore($ins);
            }
            return 'success';

        } catch (\Exception $e) {
            DB::table('error')->insert(['msg' => 'Earn leave process problem - '.$e->getMessage()]);
            return 'error';
        }

    }

    protected function getThisYearAttendance($employees, $year)
    {
        $attTable = collect(attendance_table())->unique();

        
        $query = DB::table(collect($attTable)->first())
            ->whereYear('in_date' , $year)
            ->select(DB::raw('count(*) as present'),'as_id')
            ->whereIn('as_id', $employees)
            ->groupBy('as_id');


        // union all attendance table
        foreach($attTable as $key => $table){
            if(collect($attTable)->first() != $table){
                $q = DB::table($table)
                    ->select(DB::raw('count(*) as present'),'as_id')
                    ->whereYear('in_date' , $year)
                    ->whereIn('as_id', $employees)
                    ->groupBy('as_id');
                $query->union($q);
            }
        }

        // fetch and return employees with present count from query
        return $query->get()
                ->pluck('present','as_id');
    }

    protected function getEarnedLeaveBalanceInfo($year = null)
    {
        $year = ($year == null)?date('Y'):$year;
        return EarnedLeave::select('id','associate_id','carried','earned', 'enjoyed', 'paid', 'extra_enjoyed')
                ->where('leave_year', $year)
                ->get()
                ->keyBy('associate_id');
    }

    protected function getEarnLeaveEnjoy($year)
    {
        $earnLeave = Leave::select(
                'leave_ass_id',
                DB::raw("
                    YEAR(leave_from) AS year,
                    SUM(CASE WHEN leave_type = 'Earned' THEN DATEDIFF(leave_to, leave_from)+1 END) AS earned
                ")
            )
            ->where('leave_status', '1')
            ->whereYear('leave_from', $year)
            ->groupBy('year', 'leave_ass_id')
            ->pluck('earned','leave_ass_id')
            ->toArray();
        return array_filter($earnLeave);
    }

    /**
     * year ending leave Carrie next year
    */
    public function earnLeaveCarrie()
    {
        $year = date('Y');
        $previousYear = date('Y', strtotime('-1 year'));

        // $employees = Employee::getActiveEmployeeAsId();
        $employees = Employee::getActiveEmployeeList(['as_id', 'as_emp_type_id', 'as_ot', 'as_unit_id'], 'associate_id');

        $employees = collect($employees)->whereIn('as_unit_id',[2]);

        $getPreviousEarn = DB::table('hr_earned_leave')
            ->where('leave_year', $previousYear)
            ->get()
            ->keyBy('associate_id');

        $getCurrentEarn = DB::table('hr_earned_leave')
            ->where('leave_year', $year)
            ->get()
            ->keyBy('associate_id');

        $getEmployee = collect($employees)->chunk(200);
        
        $insert = [];
        $update = [];
        foreach ($getEmployee as $chunkEmployee) {
            foreach ($chunkEmployee as $key => $value) {

                $previousEL = $getPreviousEarn[$key]??'';
                $earn = $getCurrentEarn[$key]??'';

                $enjoyEL = 0;
                $carried = 0;
                $earned = 0;
                if($previousEL != ''){
                    $carried = ($previousEL->carried + $previousEL->earned) - ($previousEL->enjoyed + $previousEL->paid);
                }
                if($value->as_emp_type_id != 3 && ($carried > self::MAX_EL)){
                    $carried = self::MAX_EL;
                }
                $carried = number_format($carried, 3, '.', '');
                $earnData = [
                        'associate_id' => $key,
                        'leave_year' => $year,
                        'carried' => $carried,
                        'earned' => $earned,
                        'enjoyed' => $enjoyEL
                    ];
                if($earn == ''){
                    // insert
                    $insert[] = $earnData;
                }else{
                    $update[] = [
                        'data' => $earnData,
                        'keyval' => $earn->id
                    ];
                }
            }
        }
        // dd($insert, $update);
        // insert
        if(count($insert) > 0){
            $chunkIns = collect($insert)->chunk(200);
            foreach ($chunkIns as $key => $n) {        
                DB::table('hr_earned_leave')->insertOrIgnore(collect($n)->toArray());
            }
        }
        // update
        if(count($update) > 0){
            $chunkUpd = collect($update)->chunk(200);
            foreach ($chunkUpd as $key => $n) {      
                (new QueryExtra)
                ->table('hr_earned_leave')
                ->whereKey('id')
                ->bulkup(collect($n)->toArray());
            }
            
        }
        // current earn leave count
        $queue = (new ProcessDailyActivity())
                ->delay(Carbon::now()->addSeconds(2));
                dispatch($queue);
        return 'success';
    }

    public function employeeEarnLeaveUpdate($params)
    {
        $associate = $params['associate_id'];
        $employee = Employee::getEmployeeAssIdWiseSelectedField($associate, ['as_id', 'as_unit_id', 'as_emp_type_id', 'as_doj']);
        $cDate = Carbon::parse($employee->as_doj);
        $dojCount = $cDate->diffInDays();
        $year = date('Y', strtotime($params['status_date']));
        if($dojCount > 365){
            $tableName = get_att_table($employee->as_unit_id);
            
            $elEnjoy = Leave::select(
                    DB::raw("
                        SUM(CASE WHEN leave_type = 'Earned' THEN DATEDIFF(leave_to, leave_from)+1 END) AS earned
                    ")
                )
                ->where('leave_status', '1')
                ->whereYear('leave_from', $year)
                ->where("leave_ass_id", $associate)
                ->pluck('earned')
                ->first()??0;
            $att = DB::table($tableName)
                ->select(DB::raw('count(*) as present'))
                ->whereYear('in_date' , $year)
                ->where('as_id', $employee->as_id)
                ->pluck('present')
                ->first()??0;
            $elEarn = 0;
            if($att > 0){
                $elEarn = round($att/18, 2);
            }
            $empEl = EarnedLeave::where('associate_id', $associate)
                ->where('leave_year', $year)->first();
            if($empEl == null){
                $empEl = $this->employeeEarnLeaveCarries($associate, $params['status_date'], $employee->as_emp_type_id);
            }

            if($empEl != null){
                if($employee->as_emp_type_id != 3){ // 3 for worker
                    $currentB = ($empEl->carried + $elEarn) - ($elEnjoy + $empEl->paid);
                    if($currentB > self::MAX_EL){
                        $elEarn = $elEarn - ($currentB - self::MAX_EL);
                        if($elEarn < 0){
                            $elEarn = 0;
                        }
                    }
                }

                EarnedLeave::where('associate_id', $associate)
                    ->where('leave_year', $year)
                    ->update(['enjoyed'=> $elEnjoy, 'earned'=>$elEarn]);
            }
        }else{
           EarnedLeave::where('associate_id', $associate)
            ->where('leave_year', $year)
            ->delete();
        }

        return 'success';
    }

    public function employeeEarnLeaveCarries($associate, $date, $empType)
    {
        $year = date('Y', strtotime($date));
        $previousYear = date('Y', strtotime('-1 year', strtotime($date)));
        $preEmpEl = EarnedLeave::where('associate_id', $associate)
        ->where('leave_year', $previousYear)->first();
        if($preEmpEl != null){
            $carried = ($preEmpEl->carried + $preEmpEl->earned) - ($preEmpEl->enjoyed + $preEmpEl->paid);
            if($empType != 3 && ($carried > self::MAX_EL)){
                $carried = self::MAX_EL;
            }
            $carried = number_format($carried, 3, '.', '');
            $id = EarnedLeave::insertGetId([
                'associate_id' => $associate,
                'leave_year' => $year,
                'carried' => $carried,
                'earned' => 0,
                'enjoyed' => 0,
                'paid' => 0
            ]);
            return EarnedLeave::findOrFail($id);
        }
        return null;
    }

    public function activeMaternity($date=null)
    {
        $today = $date!=null?$date:date('Y-m-d');
        $previousDay = date('Y-m-d', strtotime('-1 day', strtotime($today)));
        
        $leaveEnd = DB::table('hr_maternity_leave')
            ->whereBetween('leave_to',[$previousDay, $today])
            ->get();
        
        foreach($leaveEnd as $k => $lv){
            DB::table('hr_as_basic_info')
             ->where('associate_id', $lv->associate_id)
             ->where('as_status', 6)
             ->update([
                 'as_status' => 1,
                 'as_status_date' => \Carbon\Carbon::parse($lv->leave_to)->addDay()->toDateString()
            ]);
        }
        return $leaveEnd;
    }
}