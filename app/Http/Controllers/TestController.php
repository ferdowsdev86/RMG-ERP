<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Controllers\Hr\IDGenerator as IDGenerator;
use App\Jobs\ProcessUnitWiseSalary;
use App\Jobs\ProcessAttendanceOuttime;
use App\Jobs\ProcessAttendanceIntime;
use App\Helpers\EmployeeHelper;
use App\Models\Employee;
use App\Models\Hr\AdvanceInfo;
use App\Models\Hr\MedicalInfo;
use App\Models\Hr\Absent;
use App\Models\Hr\Attendace;
use App\Models\Hr\AttendaceManual;
use App\Models\Hr\HolidayRoaster;
use App\Models\Hr\HrLateCount;
use App\Models\Hr\YearlyHolyDay;
use App\Models\Hr\Leave;
use App\Models\Hr\Shift;
use App\Models\Hr\Unit;
use App\Models\Hr\SalaryAddDeduct;
use App\Models\Hr\HrMonthlySalary;
use Rap2hpoutre\FastExcel\FastExcel;
use App\Models\Hr\SalaryAdjustMaster;
use App\Models\Hr\SalaryAdjustDetails;
use Carbon\Carbon;
use PDF, Validator, Auth, ACL, DB, DataTables, Cache;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Mail;
use App\Mail\TestMail;
use App\Jobs\ProcessAttendanceInOutTime;
use App\Jobs\ProcessBuyerSalary;


class TestController extends Controller
{
    public $timeout = 500;
    public $buyer;
    public $month;
    public $year;
    public $asId;
    public $attTable;
    public $salaryTable;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    /*public function __construct()
    {
        $this->buyer = DB::table('hr_buyer_template')->where('id',4)->first();
        $this->month = '01';
        $this->year  = 2021;
        $this->asId  = 6800;
        $this->attTable  = 'hr_buyer_att_'.$this->buyer->table_alias;
        $this->salaryTable  = 'hr_buyer_salary_'.$this->buyer->table_alias;
    }*/


    public function test()
    {
        

        //return $this->processLeftSalary();
        return '';
        
    }
    
    public function activeMaternity()
    {
        // $firstDate = date('Y-m').'-01';
        $firstDate = '2021-06-10';
        $today = date('Y-m-d');
        
        $leaveEnd = DB::table('hr_maternity_leave')
            ->where('leave_to','>=',$firstDate)
            ->where('leave_to','<=',$today)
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
    
    public function makeholidayE()
    {
        $data = [];
                
            foreach($data as $d){
                DB::table('holiday_roaster')
                ->insertOrIgnore([
                    'year'  => 2021,
                    'month' => '02',
                    'as_id' => $d,
                    'date'  =>  '2021-04-02',
                    'remarks'   => 'Holiday',
                    'status' => 1
                ]);
            }
    }
    
    public function makeatt()
    {
        $data =  DB::table('hr_buyer_att_ceil4')
            ->where('in_date','>=','2021-02-01')
            ->where('in_date','<=','2021-02-28')
            ->where('in_time', 'like', '%08:02%')
            ->where('late_status',1)
            ->get();
            
        
            
        foreach($data as $k => $v){
            $in = Carbon::parse($v->in_time)->addMinute()->format('Y-m-d H:i:s');
            DB::table('hr_buyer_att_ceil4')
                ->where('id', $v->id)
                ->update(['in_time' => $in]);
        }
        
        return '';
        
        
    }
    
    public function leaveHoliday()
    {
        $roaster = ['2021-02-05','2021-02-12','2021-02-12'];
        $lv = [];
        foreach($roaster as $k => $v){
            $c = DB::table('hr_leave')
                ->whereIn('leave_ass_id', $v->associate_id)
                ->where('leave_from','>=',$v->date)
                ->where('leave_to','<=',$v->date)
                ->first();
                
            if($c){
                $lv[] = $c;
            }
        }
        
        return $lv;
    }
    
    

    public function jobcardupdate()
    {
        /*$id = DB::table('hr_monthly_salary as s')
                ->leftJoin('hr_as_basic_info as b','s.as_id','b.associate_id')
                ->where('s.month', '03')
                ->where('s.year', 2021)
                ->where('b.as_ot', 1)
                //->where('s.ot_hour','>', 0)
                ->pluck('b.as_id');*/
                
        $id = DB::table('hr_as_basic_info')
            ->whereIn('associate_id', [])->pluck('as_unit_id','as_id');
    foreach($id as $k => $i)   {   
        $tb = get_att_table($i);
        $data = DB::table($tb)
            ->where('in_date','>=','2021-03-01')
            ->where('in_date','<=','2021-03-10')
            ->where('as_id', $k)
            ->get();
    
        foreach ($data as $key => $v) 
        {
            if($v->in_time && $v->out_time){
                $queue = (new ProcessAttendanceOuttime($tb, $k, $i))
                        ->delay(Carbon::now()->addSeconds(2));
                        dispatch($queue);
            }

            

            
        }
    }
        return count($id);

    } 

    public function updateSalary()
    {
        $in = DB::table('hr_as_basic_info as b')
                ->leftJoin('hr_benefits as bn','bn.ben_as_id', 'b.associate_id')
                /*->where('as_unit_id', 2)
                ->where('as_location', 7)*/
                ->get();

        foreach ($in as $k => $val) {
            # code...
            DB::table('hr_monthly_salary')
                ->where('as_id', $val->associate_id)
                ->update([
                    'unit_id' => $val->as_unit_id,
                    'designation_id' => $val->as_designation_id,
                    'sub_section_id' => $val->as_subsection_id,
                    'location_id' => $val->as_location,
                    'pay_type' => $val->bank_name
                ]);
        }
        return 'done';
    }
    
    public function otHourCheck()
    {
        $getBasic = DB::table('hr_as_basic_info')
        ->where('as_ot', 1)
        ->whereIn('as_unit_id', [2])
        ->where('as_status', 1)
        ->pluck('as_id');
        $getat = [];
            $getData = DB::table('hr_attendance_ceil AS m')
            ->select('m.*', 'b.hr_shift_end_time', 'b.hr_shift_break_time')
            ->where('m.in_date', '>=','2021-02-01')
            ->where('m.in_date', '<=','2021-02-28')
            ->whereIn('m.as_id', $getBasic)
            ->leftJoin('hr_shift AS b', function($q){
                $q->on('b.hr_shift_code', 'm.hr_shift_code');
            })
            ->whereNotNull('m.out_time')
            ->whereNotNull('m.in_time')
            ->get();
            // dd($getData);
           
            foreach ($getData as $data) {
                $punchOut = $data->out_time;
                $shiftOuttime = date('Y-m-d', strtotime($punchOut)).' '.$data->hr_shift_end_time;
                $otDiff = ((strtotime($punchOut) - (strtotime($shiftOuttime) + (($data->hr_shift_break_time + 10) * 60))))/3600;
                if($otDiff > 0 && $data->ot_hour <= 0){
                    $getat[$data->as_id] = $data;
                    /*$queue = (new ProcessAttendanceOuttime('hr_attendance_ceil', $data->id, 2))
                        ->delay(Carbon::now()->addSeconds(2));
                        dispatch($queue);*/
                }
            }
            
            
        
        return ($getat);
       
    }
    public function lineAtt()
    {
        /*$user = DB::table('hr_as_basic_info')
            ->where('as_unit_id', 3)
            ->where('as_location', 9)
            ->pluck('as_line_id', 'as_id');

        foreach ($user as $key => $v) {
            DB::table('hr_attendance_aql')
                ->where('as_id', $key)
                ->update(['line_id' => $v]);
        }*/

        return 'hi';
    }
    public function lineUpdate()
    {
        $line = DB::table('hr_line')
                    ->select('hr_line_name','hr_line_id','hr_line_floor_id')
                    ->where('hr_line_unit_id', 3)
                    ->get()->keyBy('hr_line_name');

        $data =         [];
    $nf= [];
        foreach ($data as $key => $v) {
            if(isset($line[$v['Line']])){
                DB::table('hr_as_basic_info')
                    ->where('as_oracle_code', $key)
                    ->where('as_unit_id', 3)
                    ->update([
                        'as_line_id' => $line[$v['Line']]->hr_line_id,
                        'as_floor_id' => $line[$v['Line']]->hr_line_floor_id
                    ]);
            }else{
                $nf = [$v['Line']];
            }

        }
        return array_unique($nf);

    }


    

    public function processSalaryLeft()
    {
        $datas = DB::table('hr_as_basic_info as b')
                ->leftJoin('hr_monthly_salary as s', 's.as_id','b.associate_id')
                ->leftJoin('hr_benefits as ben', 'ben.ben_as_id', 'b.associate_id')
                ->whereIn('b.associate_id', ["17E100162N","14M100304N","17K700090P","17E100177N","18G101898N","17A500248O","18G100329N","18K100860N","18C100792N","18G100629N","15L100425N","08B100534N","11A100451N","08A100501N","17D100524N","18A100737N","19K106074N","18C101175N"
                ])
                ->where('s.month',12)
                ->where('s.year',2020)
                ->get();

        foreach ($datas as $key => $data) {
            if(isset($data->total_payable)){


                $payable = $data->present + $data->holiday + $data->absent +$data->leave;
                $perDayBasic = $data->ben_basic / 30;
                $perDayGross   = $data->ben_current_salary/ 31;
                $absent_deduct = (int) ($data->absent * $perDayBasic);

                $salaryPayable = $perDayGross*$payable - ($absent_deduct + $data->stamp);
                if($data->as_ot == 1){
                    $overtime_rate = number_format((($data->ben_basic/208)*2), 2, ".", "");
                } else {
                    $overtime_rate = 0;
                }
                $ot_payable = $overtime_rate * $data->ot_hour;

                $total_payable = ceil($salaryPayable + $ot_payable +$data->attendance_bonus + $data->production_bonus);
                $sal = [
                    'gross' => $data->ben_current_salary,
                    'basic' => $data->ben_basic,
                    'house' => $data->ben_house_rent,
                    'ot_rate' => $overtime_rate,
                    'salary_payable' => $salaryPayable,
                    'total_payable' => $total_payable,
                    'cash_payable' => $total_payable,
                    'absent_deduct' => $absent_deduct
                ];

                DB::table('hr_monthly_salary')->where('id',$data->id)->update($sal);
            }
        }

        return 'hi';
    }

    public function processPartialSalary($employee, $salary_date, $status)
    {
        $month = date('m', strtotime($salary_date));
        $year = date('Y', strtotime($salary_date));
        $total_day = date('d', strtotime($salary_date));

        $yearMonth = $year.'-'.$month;
        $empdoj = $employee->as_doj;
        $empdojMonth = date('Y-m', strtotime($employee->as_doj));
        $empdojDay = date('d', strtotime($employee->as_doj));

        $first_day = Carbon::create($salary_date)->firstOfMonth()->format('Y-m-d');
        if($empdojMonth ==  $yearMonth){
            $first_day = $employee->as_doj;
            $total_day = $total_day - $empdojDay + 1;
        }




        $table = get_att_table($employee->as_unit_id);
        $att = DB::table($table)
                ->select(
                    DB::raw('COUNT(*) as present'),
                    DB::raw('SUM(ot_hour) as ot_hour'),
                    DB::raw('COUNT(CASE WHEN late_status =1 THEN 1 END) AS late')
                )
                ->where('as_id',$employee->as_id)
                ->where('in_date','>=',$first_day)
                ->where('in_date','<=', $salary_date)
                ->first();

        $late = $att->late??0;
        $overtimes = $att->ot_hour??0; 
        $present = $att->present??0;

        $getSalary = DB::table('hr_monthly_salary')
                    ->where([
                        'as_id' => $employee->associate_id,
                        'month' => $month,
                        'year' => $year
                    ])
                    ->first();

        // check OT roaster employee
        $rosterOTCount = HolidayRoaster::where('year', $year)
        ->where('month', $month)
        ->where('as_id', $employee->associate_id)
        ->where('date','>=', $first_day)
        ->where('date','<=', $salary_date)
        ->where('remarks', 'OT')
        ->get();
        $rosterOtData = $rosterOTCount->pluck('date');

        $otDayCount = 0;
        $totalOt = count($rosterOTCount);
        // return $rosterOTCount;
        foreach ($rosterOTCount as $ot) {
            $checkAtt = DB::table($this->tableName)
            ->where('as_id', $employee->as_id)
            ->where('in_date', $ot->date)
            ->first();
            if($checkAtt != null){
                $otDayCount += 1;
            }
        }

        if($employee->shift_roaster_status == 1){
            // check holiday roaster employee
            $getHoliday = HolidayRoaster::where('year', $year)
            ->where('month', $month)
            ->where('as_id', $employee->associate_id)
            ->where('date','>=', $first_day)
            ->where('date','<=', $salary_date)
            ->where('remarks', 'Holiday')
            ->count();
            $getHoliday = $getHoliday + ($totalOt - $otDayCount);
        }else{
            // check holiday roaster employee
            $RosterHolidayCount = HolidayRoaster::where('year', $year)
            ->where('month', $month)
            ->where('as_id', $employee->associate_id)
            ->where('date','>=', $first_day)
            ->where('date','<=', $salary_date)
            ->where('remarks', 'Holiday')
            ->count();
            // check General roaster employee
            $RosterGeneralCount = HolidayRoaster::where('year', $year)
            ->where('month', $month)
            ->where('as_id', $employee->associate_id)
            ->where('date','>=', $first_day)
            ->where('date','<=', $salary_date)
            ->where('remarks', 'General')
            ->count();
            
             // check holiday shift employee
            
            if($empdojMonth == $yearMonth){
                $query = YearlyHolyDay::
                    where('hr_yhp_unit', $employee->as_unit_id)
                    ->where('hr_yhp_dates_of_holidays','>=', $first_day)
                    ->where('hr_yhp_dates_of_holidays','<=', $salary_date)
                    ->where('hr_yhp_dates_of_holidays','>=', $empdoj)
                    ->where('hr_yhp_open_status', 0);
                if(count($rosterOtData) > 0){
                    $query->whereNotIn('hr_yhp_dates_of_holidays', $rosterOtData);
                }
                $shiftHolidayCount = $query->count();
            }else{
                $query = YearlyHolyDay::
                    where('hr_yhp_unit', $employee->as_unit_id)
                    ->where('hr_yhp_dates_of_holidays','>=', $first_day)
                    ->where('hr_yhp_dates_of_holidays','<=', $salary_date)
                    ->where('hr_yhp_open_status', 0);
                if(count($rosterOtData) > 0){
                    $query->whereNotIn('hr_yhp_dates_of_holidays', $rosterOtData);
                }
                $shiftHolidayCount = $query->count();
            }
            $shiftHolidayCount = $shiftHolidayCount + ($totalOt - $otDayCount);

            if($RosterHolidayCount > 0 || $RosterGeneralCount > 0){
                $getHoliday = ($RosterHolidayCount + $shiftHolidayCount) - $RosterGeneralCount;
            }else{
                $getHoliday = $shiftHolidayCount;
            }
        }
        $getHoliday = $getHoliday < 0 ? 0:$getHoliday;

        if($employee->shift_roaster_status == 1){
            // check holiday roaster employee
            $getHoliday = HolidayRoaster::where('year', $year)
            ->where('month', $month)
            ->where('as_id', $employee->associate_id)
            ->where('date','>=', $first_day)
            ->where('date','<=', $salary_date)
            ->where('remarks', 'Holiday')
            ->count();
        }else{
            // check holiday roaster employee
            $RosterHolidayCount = HolidayRoaster::where('year', $year)
            ->where('month', $month)
            ->where('as_id', $employee->associate_id)
            ->where('date','>=', $first_day)
            ->where('date','<=', $salary_date)
            ->where('remarks', 'Holiday')
            ->count();
            // check General roaster employee
            $RosterGeneralCount = HolidayRoaster::where('year', $year)
            ->where('month', $month)
            ->where('as_id', $employee->associate_id)
            ->where('date','>=', $first_day)
            ->where('date','<=', $salary_date)
            ->where('remarks', 'General')
            ->count();
             // check holiday shift employee
            
            if($empdojMonth == $yearMonth){
                $shiftHolidayCount = YearlyHolyDay::
                    where('hr_yhp_unit', $employee->as_unit_id)
                    ->where('hr_yhp_dates_of_holidays','>=', $first_day)
                    ->where('hr_yhp_dates_of_holidays','<=', $salary_date)
                    ->where('hr_yhp_dates_of_holidays','>=', $empdoj)
                    ->where('hr_yhp_open_status', 0)
                    ->count();
            }else{
                $shiftHolidayCount = YearlyHolyDay::
                    where('hr_yhp_unit', $employee->as_unit_id)
                    ->where('hr_yhp_dates_of_holidays','>=', $first_day)
                    ->where('hr_yhp_dates_of_holidays','<=', $salary_date)
                    ->where('hr_yhp_open_status', 0)
                    ->count();
            }
            
            if($RosterHolidayCount > 0 || $RosterGeneralCount > 0){
                $getHoliday = ($RosterHolidayCount + $shiftHolidayCount) - $RosterGeneralCount;
            }else{
                $getHoliday = $shiftHolidayCount;
            }
        }

        $getHoliday = $getHoliday < 0 ? 0:$getHoliday;

        
        // get leave employee wise

        $leaveCount = DB::table('hr_leave')
        ->select(
            DB::raw("SUM(DATEDIFF(leave_to, leave_from)+1) AS total")
        )
        ->where('leave_ass_id', $employee->associate_id)
        ->where('leave_from', '>=', $first_day)
        ->where('leave_to', '<=', $salary_date)
        ->first()->total??0;

        // get absent employee wise
        $getAbsent = $total_day - ($present + $getHoliday + $leaveCount);
        if($getAbsent < 0){
            $getAbsent = 0;
        }

        // get salary add deduct id form salary add deduct table
        $getAddDeduct = SalaryAddDeduct::
        where('associate_id', $employee->associate_id)
        ->where('month',  $month)
        ->where('year',  $year)
        ->first();

        if($getAddDeduct != null){
            $deductCost = ($getAddDeduct->advp_deduct + $getAddDeduct->cg_deduct + $getAddDeduct->food_deduct + $getAddDeduct->others_deduct);
            $deductSalaryAdd = $getAddDeduct->salary_add;
            $productionBonus = $getAddDeduct->bonus_add;
            $deductId = $getAddDeduct->id;
        }else{
            $deductCost = 0;
            $deductSalaryAdd = 0;
            $deductId = null;
            $productionBonus = 0;
        }

        $dateCount = cal_days_in_month(CAL_GREGORIAN, $month, $year);

        //get add absent deduct calculation
        $perDayBasic = round(($employee->ben_basic /  $dateCount),2);
        $perDayGross = round(($employee->ben_current_salary /  $dateCount),2);
        $getAbsentDeduct = $getAbsent * $perDayBasic;

        //stamp = 10 by default all employee;
        

        if($employee->as_ot == 1){
            $overtime_rate = number_format((($employee->ben_basic/208)*2), 2, ".", "");
        } else {
            $overtime_rate = 0;
        }
        $overtime_salary = 0;
        

        $attBonus = 0;
        $totalLate = $late;
        $salary_date = $present + $getHoliday + $leaveCount;
        
        $salary = [
            'as_id' => $employee->associate_id,
            'month' => $month,
            'year'  => $year,
            'gross' => $employee->ben_current_salary??0,
            'basic' => $employee->ben_basic??0,
            'house' => $employee->ben_house_rent??0,
            'medical' => $employee->ben_medical??0,
            'transport' => $employee->ben_transport??0,
            'food' => $employee->ben_food??0,
            'late_count' => $late,
            'present' => $present,
            'holiday' => $getHoliday,
            'absent' => $getAbsent,
            'leave' => $leaveCount,
            'absent_deduct' => $getAbsentDeduct,
            'salary_add_deduct_id' => $deductId,
            'ot_rate' => $overtime_rate,
            'ot_hour' => $overtimes,
            'attendance_bonus' => $attBonus,
            'production_bonus' => $productionBonus,
            'emp_status' => $status,
            'stamp' => 0,
            'pay_status' => 1,
            'bank_payable' => 0,
            'tds' => 0
        ];
        
        

        $stamp = 0;

        $salaryAdjust = SalaryAdjustMaster::getCheckEmployeeIdMonthYearWise($employee->associate_id, $month, $year);
        $leaveAdjust = 0.00;
        if($salaryAdjust != null){
            if(isset($salaryAdjust->salary_adjust)){
                foreach ($salaryAdjust->salary_adjust as $leaveAd) {
                    $leaveAdjust += $leaveAd->amount;
                }
            }
        }

        $leaveAdjust = ceil((float)$leaveAdjust);
        
        // get salary payable calculation
        $salaryPayable = ceil(((($perDayGross*$total_day) - ($getAbsentDeduct + ($deductCost)))));
        $ot = ($overtime_rate*$overtimes);

        $totalPayable = ceil((float)($salaryPayable + $ot + $deductSalaryAdd  + $productionBonus + $leaveAdjust));
        
        $salary['total_payable'] = $totalPayable;
        $salary['cash_payable'] = $totalPayable;
        $salary['salary_payable'] = $salaryPayable;
        $salary['leave_adjust'] = $leaveAdjust;


        $getSalary = HrMonthlySalary::
                    where('as_id', $employee->associate_id)
                    ->where('month', $month)
                    ->where('year', $year)
                    ->first();

        if($getSalary == null){
            DB::table('hr_monthly_salary')->insert($salary);
        }else{
            DB::table('hr_monthly_salary')->where('id', $getSalary->id)->update($salary);  
        }
        $salary['adjust'] = $leaveAdjust - $deductCost + $deductSalaryAdd + $productionBonus;
        $salary['per_day_basic'] = $perDayBasic;
        $salary['per_day_gross'] = $perDayGross;
        $salary['salary_date'] = $total_day;
        

        return $salary;
    }


    public function migrateemployee()
    {


    }

    public function exportReport(Request $request)
    {

        if(isset($request->date)){
            $date = $request->date;
            $data = DB::table('hr_as_basic_info AS b')
                     ->leftJoin('hr_benefits as c','b.associate_id','c.ben_as_id')
                     ->whereIn('b.as_unit_id', auth()->user()->unit_permissions())
                    ->whereIn('b.as_location', auth()->user()->location_permissions())
                    ->where(function($q) use ($date){
                        $q->where(function($qa) use ($date){
                            $qa->where('b.as_status',1);
                            $qa->where('b.as_doj' , '<=', $date);
                        });
                        $q->orWhere(function($qa) use ($date){
                            $qa->whereIn('b.as_status',[2,3,4,5,6,7,8]);
                            $qa->where('b.as_status_date' , '>', $date);
                        });

                    })->get();

            $data = collect($data)->keyBy('associate_id');
            $units = auth()->user()->unit_permissions();
        
            $filename = 'Employee record -'.$date.'.xlsx';
            
            $designation = designation_by_id();
            $department = department_by_id();
            $section = section_by_id();
            $subsection = subSection_by_id();
            $unit = unit_by_id();
            $excel = [];
            foreach ($units as $key => $u) {
                
                $table = get_att_table($u).' AS a';
                $att = DB::table($table)
                        ->leftJoin('hr_as_basic_info as b','b.as_id','a.as_id')
                        ->whereIn('b.as_unit_id', auth()->user()->unit_permissions())
                        ->whereIn('b.as_location', auth()->user()->location_permissions())
                        ->leftJoin('hr_benefits as c','b.associate_id','c.ben_as_id')
                        ->where('a.in_date', $date)
                        ->get();
                
                foreach ($att as $key => $a) {
                    $excel[$a->associate_id] = array(
                        'Associate ID' => $a->associate_id,
                        'Oracle ID' => $a->as_oracle_code,
                        'Name' => $a->as_name,
                        'RF ID' => $a->as_rfid_code??0,
                        'DOJ' => date('d-M-Y', strtotime($a->as_doj)),
                        'Current Salary' => $a->ben_current_salary,
                        'Basic Salary' => $a->ben_basic,
                        'House Rent' => $a->ben_house_rent??0,
                        'Cash Amount' => $a->ben_cash_amount??0,
                        'Bank/Rocket' => $a->ben_bank_amount??0,
                        'Designation' => $designation[$a->as_designation_id]['hr_designation_name']??'',
                        'Department' => $department[$a->as_department_id]['hr_department_name']??'',
                        'Section' => $section[$a->as_section_id]['hr_section_name']??'',
                        'Sub Section' => $subsection[$a->as_subsection_id]['hr_subsec_name']??'',
                        'Unit' => $unit[$a->as_unit_id]['hr_unit_short_name']??'',
                        'OT/NONOT' => $a->as_ot == 1?'OT':'NonOT',
                        'Status' => 'Present',
                        'Late' => $a->late_status,
                        'OT Hour' => numberToTimeClockFormat($a->ot_hour),
                        'Date' => $date
                    );
                    $excel[$a->associate_id]['In Time'] = '';
                    $excel[$a->associate_id]['Out Time'] = '';
                    if($a->in_time != null && $a->remarks != 'DSI'){
                        $excel[$a->associate_id]['In Time'] = date('H.i', strtotime($a->in_time));
                    }
                    if($a->out_time != null){
                        if(date('H:i', strtotime($a->out_time)) != '00:00'){
                            $excel[$a->associate_id]['Out Time'] = date('H.i', strtotime($a->out_time));
                        }
                    }
                    $excel[$a->associate_id]['AsStatus'] = $a->as_status;
                    $excel[$a->associate_id]['AsStatusDate'] = $a->as_status_date;
                }
                
                
            }
            
            $ab = DB::table('hr_absent as a')
                    ->leftJoin('hr_as_basic_info as b','b.associate_id','a.associate_id')
                    ->leftJoin('hr_benefits as c','b.associate_id','c.ben_as_id')
                    ->whereIn('b.as_unit_id', auth()->user()->unit_permissions())
                    ->whereIn('b.as_location', auth()->user()->location_permissions())
                    ->where('a.date', $date)
                    ->whereIn('b.as_unit_id', $units)
                    ->get();

            $lv = DB::table('hr_leave as a')
                    ->leftJoin('hr_as_basic_info as b','b.associate_id','a.leave_ass_id')
                    ->leftJoin('hr_benefits as c','b.associate_id','c.ben_as_id')
                    ->whereIn('b.as_unit_id', auth()->user()->unit_permissions())
                    ->whereIn('b.as_location', auth()->user()->location_permissions())
                    ->where('a.leave_from', "<=", $date)
                    ->where('a.leave_to', ">=", $date)
                    ->whereIn('b.as_unit_id', $units)
                    ->get();

            $do = DB::table('holiday_roaster as a')
                    ->leftJoin('hr_as_basic_info as b','b.associate_id','a.as_id')
                    ->leftJoin('hr_benefits as c','b.associate_id','c.ben_as_id')
                    ->whereIn('b.as_unit_id', auth()->user()->unit_permissions())
                    ->whereIn('b.as_location', auth()->user()->location_permissions())
                    ->where('a.date', $date)
                    ->whereIn('b.as_unit_id', $units)
                    ->where('a.remarks', 'Holiday')
                    ->get();

            

            

                

            foreach ($ab as $key => $a) {
                $excel[$a->associate_id] = array(
                    'Associate ID' => $a->associate_id,
                    'Oracle ID' => $a->as_oracle_code,
                    'Name' => $a->as_name,
                    'RF ID' => $a->as_rfid_code??0,
                    'DOJ' => date('d-M-Y', strtotime($a->as_doj)),
                    'Current Salary' => $a->ben_current_salary,
                    'Basic Salary' => $a->ben_basic,
                    'House Rent' => $a->ben_house_rent??0,
                    'Cash Amount' => $a->ben_cash_amount??0,
                    'Bank/Rocket' => $a->ben_bank_amount??0,
                    'Designation' => $designation[$a->as_designation_id]['hr_designation_name']??'',
                    'Department' => $department[$a->as_department_id]['hr_department_name']??'',
                    'Section' => $section[$a->as_section_id]['hr_section_name']??'',
                    'Sub Section' => $subsection[$a->as_subsection_id]['hr_subsec_name']??'',
                    'Unit' => $unit[$a->as_unit_id]['hr_unit_short_name']??'',
                    'OT/NONOT' => $a->as_ot == 1?'OT':'NonOT',
                    'Status' => 'Absent',
                    'Late' => '',
                    'OT Hour' => '',
                    'Date' => $date,
                    'In Time' =>  '',
                    'Out Time' => '',
                    'AsStatus' => $a->as_status,
                        'AsStatusDate' => $a->as_status_date

                );
            }

            foreach ($lv as $key => $a) {
                $excel[$a->associate_id] = array(
                    'Associate ID' => $a->associate_id,
                    'Oracle ID' => $a->as_oracle_code,
                    'Name' => $a->as_name,
                    'RF ID' => $a->as_rfid_code??0,
                    'DOJ' => date('d-M-Y', strtotime($a->as_doj)),
                    'Current Salary' => $a->ben_current_salary,
                    'Basic Salary' => $a->ben_basic,
                    'House Rent' => $a->ben_house_rent??0,
                    'Cash Amount' => $a->ben_cash_amount??0,
                    'Bank/Rocket' => $a->ben_bank_amount??0,
                    'Designation' => $designation[$a->as_designation_id]['hr_designation_name']??'',
                    'Department' => $department[$a->as_department_id]['hr_department_name']??'',
                    'Section' => $section[$a->as_section_id]['hr_section_name']??'',
                    'Sub Section' => $subsection[$a->as_subsection_id]['hr_subsec_name']??'',
                    'Unit' => $unit[$a->as_unit_id]['hr_unit_short_name']??'',
                    'OT/NONOT' => $a->as_ot == 1?'OT':'NonOT',
                    'Status' => 'Leave',
                    'Late' => '',
                    'OT Hour' => '',
                    'Date' => $date,
                    'In Time' =>  '',
                    'Out Time' => '',
                    'AsStatus' => $a->as_status,
                        'AsStatusDate' => $a->as_status_date
                );
            }

            foreach ($do as $key => $a) {
                $excel[$a->associate_id] = array(
                    'Associate ID' => $a->associate_id,
                    'Oracle ID' => $a->as_oracle_code,
                    'Name' => $a->as_name,
                    'RF ID' => $a->as_rfid_code??0,
                    'DOJ' => date('d-M-Y', strtotime($a->as_doj)),
                    'Current Salary' => $a->ben_current_salary,
                    'Basic Salary' => $a->ben_basic,
                    'House Rent' => $a->ben_house_rent??0,
                    'Cash Amount' => $a->ben_cash_amount??0,
                    'Bank/Rocket' => $a->ben_bank_amount??0,
                    'Designation' => $designation[$a->as_designation_id]['hr_designation_name']??'',
                    'Department' => $department[$a->as_department_id]['hr_department_name']??'',
                    'Section' => $section[$a->as_section_id]['hr_section_name']??'',
                    'Sub Section' => $subsection[$a->as_subsection_id]['hr_subsec_name']??'',
                    'Unit' => $unit[$a->as_unit_id]['hr_unit_short_name']??'',
                    'OT/NONOT' => $a->as_ot == 1?'OT':'NonOT',
                    'Status' => 'Day Off',
                    'Late' => '',
                    'OT Hour' => '',
                    'Date' => $date,
                    'In Time' =>  '',
                    'Out Time' => '',
                    'AsStatus' => $a->as_status,
                        'AsStatusDate' => $a->as_status_date
                );
            }

            foreach ($data as $key => $a) {
                if(!isset($excel[$a->associate_id])){

                    $excel[$a->associate_id] = array(
                        'Associate ID' => $a->associate_id,
                        'Oracle ID' => $a->as_oracle_code,
                        'Name' => $a->as_name,
                        'RF ID' => $a->as_rfid_code??0,
                        'DOJ' => date('d-M-Y', strtotime($a->as_doj)),
                        'Current Salary' => $a->ben_current_salary,
                        'Basic Salary' => $a->ben_basic,
                        'House Rent' => $a->ben_house_rent??0,
                        'Cash Amount' => $a->ben_cash_amount??0,
                        'Bank/Rocket' => $a->ben_bank_amount??0,
                        'Designation' => $designation[$a->as_designation_id]['hr_designation_name']??'',
                        'Department' => $department[$a->as_department_id]['hr_department_name']??'',
                        'Section' => $section[$a->as_section_id]['hr_section_name']??'',
                        'Sub Section' => $subsection[$a->as_subsection_id]['hr_subsec_name']??'',
                        'Unit' => $unit[$a->as_unit_id]['hr_unit_short_name']??'',
                        'OT/NONOT' => $a->as_ot == 1?'OT':'NonOT',
                        'Status' => $a->as_status.' '.$a->as_status_date,
                        'Late' => '',
                        'OT Hour' => '',
                        'Date' => $date,
                        'In Time' =>  '',
                        'Out Time' => '',
                        'AsStatus' => $a->as_status,
                        'AsStatusDate' => $a->as_status_date

                    );
                }
            }

            

            return (new FastExcel(collect($excel)))->download($filename);
        }

        return view('common.employee-record');
    }





    public function bulkManualStore($request)
    {
        // dd($request->all());
        $unit=$request['as_unit_id'];
        $info = Employee::where('as_id',$request['as_id'])->first();
        $tableName= get_att_table($unit);
        $date = $request['in_date'];
        $month = '09';
        $year = '2020';

        if(strlen($request['in_time']) > 2){
            $intime = date('H:i:s', strtotime($request['in_time']));
        }else{
            $intime = date('H:i:s', strtotime($request['in_time'].'.0'));
        }

        if(strlen($request['out_time']) > 2){
            $outtime = date('H:i:s', strtotime($request['out_time']));
        }else{
            $outtime = date('H:i:s', strtotime($request['out_time'].'.0'));
        }

        
        

        $day_of_date = date('j', strtotime($date));
        $day_num = "day_".$day_of_date;
        $shift= DB::table("hr_shift_roaster")
        ->where('shift_roaster_month', $month)
        ->where('shift_roaster_year', $year)
        ->where("shift_roaster_user_id", $info->as_id)
        ->select([
            $day_num,
            'hr_shift.hr_shift_id',
            'hr_shift.hr_shift_start_time',
            'hr_shift.hr_shift_end_time',
            'hr_shift.hr_shift_code',
            'hr_shift.hr_shift_break_time',
            'hr_shift.hr_shift_night_flag'
        ])
        ->leftJoin('hr_shift', function($q) use($day_num, $unit) {
            $q->on('hr_shift.hr_shift_name', 'hr_shift_roaster.'.$day_num);
            $q->where('hr_shift.hr_shift_unit_id', $unit);
        })
        ->orderBy('hr_shift.hr_shift_id', 'desc')
        ->first();
        
        if(!empty($shift) && $shift->$day_num != null){
            $shift_start= $shift->hr_shift_start_time;
            $shift_end= $shift->hr_shift_end_time;
            $break= $shift->hr_shift_break_time;
            $nightFlag= $shift->hr_shift_night_flag;
            $shiftCode= $shift->hr_shift_code;
            $new_shift_id = $shift->hr_shift_id;
        }else{
            $shift_start= $info->shift['hr_shift_start_time'];
            $shift_end= $info->shift['hr_shift_end_time'];
            $break= $info->shift['hr_shift_break_time'];
            $nightFlag= $info->shift['hr_shift_night_flag'];
            $shiftCode= $info->shift['hr_shift_code'];
            $new_shift_id= $info->shift['hr_shift_id'];
        }

        DB::beginTransaction();
        try {
                    $checkDay = EmployeeHelper::employeeDateWiseStatus($date, $info->associate_id, $info->as_unit_id, $info->shift_roaster_status);
                    if($checkDay == 'open' || $checkDay == 'OT'){
                        $insert = [];
                        $insert['remarks'] = 'BM';
                        $insert['as_id'] = $info->as_id;
                        $insert['hr_shift_code'] = $shiftCode;

                        
                        if (strpos($intime, ':') !== false) {
                            list($one,$two,$three) = array_pad(explode(':',$intime),3,0);
                            if((int)$one+(int)$two+(int)$three == 0) {
                                $intime = null;
                            }
                        }

                        
                        if (strpos($outtime, ':') !== false) {
                            list($one,$two,$three) = array_pad(explode(':',$outtime),3,0);
                            if((int)$one+(int)$two+(int)$three == 0) {
                                $outtime = null;
                            }
                        }

                        

                        if($intime == null && $outtime == null){
                            $absentData = [
                                'associate_id' => $info->associate_id,
                                'date' => $date,
                                'hr_unit' => $info->as_unit_id
                            ];
                            $getAbsent = Absent::where($absentData)->first();
                            if($getAbsent == null && $checkDay == 'open'){
                                Absent::insert($absentData);
                            }
                        }else{
                            if($intime == '00:00:00' || $intime == null){
                                $empIntime = $shift_start;
                                $insert['remarks'] = 'DSI';
                            }else{
                                $empIntime = $intime;
                            }
                            $attInsert = 0;
                            $insert['in_time'] = $date.' '.$empIntime;
                            if($outtime == '00:00:00' || $outtime == null){
                                $insert['out_time'] = null;
                            }else{
                                $insert['out_time'] = $date.' '.$outtime;
                            }
                            if($checkDay == 'OT'){
                                $insert['late_status'] = 0;
                            }else if($intime != null){
                                $insert['in_unit'] = $unit;
                                $insert['late_status'] = $this->getLateStatus($unit, $new_shift_id,$date,$intime,$shift_start);
                            }else{
                                $insert['late_status'] = 1;
                            }
                            if($outtime != null){
                                $insert['out_unit'] = $unit;
                                $insert['out_time'] = $date.' '.$outtime;
                                if($intime != null) {
                                    // out time is tomorrow
                                    if(strtotime($intime) > strtotime($outtime)) {
                                        $dateModify = date("Y-m-d", strtotime("+1 day", strtotime($date)));
                                        $insert['out_time'] = $dateModify.' '.$outtime;
                                    }
                                }
                            }

                            //check OT hour if out time exist
                            if($intime != null && $outtime != null && $info->as_ot != 0 && $insert['remarks'] != 'DSI'){
                                $overtimes = EmployeeHelper::daliyOTCalculation($insert['in_time'], $insert['out_time'], $shift_start, $shift_end, $break, $nightFlag, $info->associate_id, $info->shift_roaster_status, $unit);
                                $insert['ot_hour'] = $overtimes;
                            }else{
                                $insert['ot_hour'] = 0;
                            }
                            $insert['in_date'] = date('Y-m-d', strtotime($insert['in_time']));
                            DB::table($tableName)->insert($insert);
                            
                            //
                            $absentWhere = [
                                'associate_id' => $info->associate_id,
                                'date' => $date,
                                'hr_unit' => $info->as_unit_id
                            ];
                            Absent::where($absentWhere)->delete();
                            
                        }
                    }else{
                        $absentWhere = [
                            'associate_id' => $info->associate_id,
                            'date' => $date,
                            'hr_unit' => $info->as_unit_id
                        ];
                        Absent::where($absentWhere)->delete();
                    }

              

            //dd($year);exit;
            $yearMonth = $year.'-'.$month;
            if($month == date('m')){
                $totalDay = date('d');
            }else{
                $totalDay = Carbon::parse($yearMonth)->daysInMonth;
            }

            DB::commit();
            return 'success';
        } catch (\Exception $e) {
            DB::rollback();
            return $e->getMessage();
             
        }
    }



    public function getLateStatus($unit,$shift_id,$date,$intime,$shift_start)
    {
        $getLateCount = HrLateCount::getUnitShiftIdWiseCheckExists($unit, $shift_id);
        if($getLateCount != null){
            if(date('Y-m-d', strtotime($date))>= $getLateCount->date_from && date('Y-m-d', strtotime($date)) <= $getLateCount->date_to){
                $lateTime = $getLateCount->value;
            }else{
                $lateTime = $getLateCount->default_value;
            }
        }else{
            $lateTime = 180;
        }
        $shiftinTime = (strtotime(date("H:i:s", strtotime($shift_start)))+$lateTime);
        if(strtotime(date('H:i:s', strtotime($intime))) > $shiftinTime){
            $late = 1;
        }else{
            $late = 0;
        }
        return $late;
    }

    

    public function noMacth()
    {
        $nomatch = [];
        foreach ($getData as $key => $value) {
            $flag=0;
            $counter=0;
            foreach ($getEmployee as $emp) {
                ++$counter;
                if($emp->as_oracle_code == $value['PID']){
                    $flag=0;
                    break;
                }else{
                    $flag++;
                    continue;
                }
            }

            if($flag>0 || $counter==0 ){
                $nomatch[] = $value['PID'];
            }
        }


        return ($nomatch);
    }


    public function check()
    {

        
        $leave_array = [];
            $absent_array = [];
            for($i=1; $i<=31; $i++) {
            $date = date('Y-m-d', strtotime('2021-01-'.$i));
            $leave = DB::table('hr_leave AS l')
                    ->where('l.leave_from', '<=', $date)
                    ->where('l.leave_to',   '>=', $date)
                    ->where('l.leave_status', '=', 1)
                    ->leftJoin('hr_as_basic_info AS b', function($q){
                        $q->on('b.associate_id', 'l.leave_ass_id');
                    })
                    ->pluck('b.as_id', 'b.associate_id');
            $leave_array[] = $leave;
            $absent_array[] = DB::table('holiday_roaster')
                    ->whereDate('date', $date)
                    ->whereIn('as_id', $leave)
                    ->get()->toArray();
            }
            // return "done";
            dump($leave_array,$absent_array);
            dd('end');
        
    }
    public function monthlycheck($value='')
    {
        $user = DB::table('hr_as_basic_info')->where('as_doj', '>=','2021-01-01')->get();
        $data = [];
        foreach ($user as $key => $e) {
            $query[] = DB::table('holiday_roaster')
                                      ->where('as_id', $e->associate_id)
                                      ->whereDate('date','<',$e->as_doj)
                                      ->get()->toArray();
            
        }
        dd($query);
        
        $leave_array = [];
        $absent_array = [];
        for($i=1; $i<=31; $i++) {
            $date = date('Y-m-d', strtotime('2020-12-'.$i));
            $leave = DB::table('hr_leave AS l')
                    ->where('l.leave_from', '<=', $date)
                    ->where('l.leave_to',   '>=', $date)
                    ->where('l.leave_status', '=', 1)
                    ->leftJoin('hr_as_basic_info AS b', function($q){
                        $q->on('b.associate_id', 'l.leave_ass_id');
                    })
                    ->pluck('b.associate_id','b.as_id');
            $leave_array[] = $leave;
            $absent_array[] = DB::table('hr_absent')
                    ->whereDate('date', $date)
                    ->whereIn('associate_id', $leave)
                    ->delete();
        }
        return $absent_array;
        dump($leave_array,$absent_array);
        dd('end');

            $leave_array = [];
            $absent_array = [];
            for($i=1; $i<=20; $i++) {
            $date = date('Y-m-d', strtotime('2020-11-'.$i));
            $leave = DB::table('hr_absent AS a')
                    ->where('a.date', '=', $date)
                    ->whereIn('b.as_unit_id', [1, 4, 5])
                    ->leftJoin('hr_as_basic_info AS b', function($q){
                        $q->on('b.associate_id', 'a.associate_id');
                    })
                    ->pluck('b.as_id', 'b.associate_id');
            $leave_array[] = $leave;
            $absent_array[] = DB::table('hr_attendance_mbm')
                    ->whereDate('in_time', $date)
                    ->whereIn('as_id', $leave)
                    ->get()->toArray();
            }
            dump($leave_array,$absent_array);
            dd('end');
    }

    public function getLeftEmployee()
    {

        $designation = designation_by_id();
        $department = department_by_id();
        $section = section_by_id();
        $subsection = subSection_by_id();
        $unit = unit_by_id();
        $disctrict = district_by_id();
        $upzilla = upzila_by_id();

        $data = DB::table('hr_as_basic_info as b')
                    ->whereIn('b.as_unit_id', [1,4,5])
                    ->whereIn('b.as_status', [2,3,4,5,7,8])
                    ->where('b.as_status_date', '>=', '2020-11-01')->where('b.as_status_date', '<=', '2020-11-30')->get();


       
           
        
        foreach ($data as $key => $e) {
            $sal[] = array(
                'Associate ID' =>  $e->associate_id,
                'Oracle ID' =>  $e->as_oracle_code,
                'RF ID' =>  $e->as_rfid_code,
                'Name' =>  $e->as_name,
                'DOJ' =>  $e->as_doj,
                'Designation' =>  $designation[$e->as_designation_id]['hr_designation_name'],
                'Section' =>  $section[$e->as_section_id]['hr_section_name'],
                'Department' =>  $department[$e->as_department_id]['hr_department_name'],
                'Unit' =>  $unit[$e->as_unit_id]['hr_unit_short_name'],
                'OT/NONOT' => $e->as_ot == 1?'OT':'NonOT',
                'Date' => $e->as_status_date,
                'Status' => emp_status_name($e->as_status)
            );
        }

        return (new FastExcel(collect($sal)))->download('Monthly Summary.xlsx');

    }
    
    
    public function getMonthlySalary(Request $request)
    {
        $month = $request->month??date('m');
        $year = $request->year??date('Y');
        $designation = designation_by_id();
        $department = department_by_id();
        $section = section_by_id();
        $subsection = subSection_by_id();
        $unit = unit_by_id();
        $disctrict = district_by_id();
        $upzilla = upzila_by_id();

        $data = DB::table('hr_monthly_salary AS s')
                    ->leftJoin('hr_as_basic_info AS b','b.associate_id','s.as_id' )
                    ->leftJoin('hr_benefits AS ben','ben.ben_as_id','b.associate_id' )
                    ->whereIn('b.as_unit_id', auth()->user()->unit_permissions())
                    ->whereIn('b.as_location', auth()->user()->location_permissions())
                    ->where('s.emp_status', 1)
                    ->where('s.month',$month )
                    ->where('s.year', $year)
                    ->get();
        
        foreach ($data as $key => $e) {
            $sal[] = array(
                'Name' =>  $e->as_name,
                'Associate ID' =>  $e->associate_id,
                'Oracle ID' =>  $e->as_oracle_code,
                'OT/NONOT' => $e->ot_status == 1?'OT':'NonOT',
                'Present' => $e->present,
                'Leave' => $e->leave,
                'Absent' => $e->absent,
                'Holiday' => $e->holiday,
                'Total Day' => $e->present + $e->leave + $e->holiday ,
                'Late Count' => $e->late_count,
                'OT Hour' => $e->ot_hour,
                'OT Rate' => $e->ot_rate,
                'OT Amount' => round($e->ot_rate*$e->ot_hour,2),
                'Att Bonus' => $e->attendance_bonus,
                'Advance Salary' => $e->partial_amount,
                'Leave Adjust' => $e->leave_adjust,
                'Absent Deduct' => $e->absent_deduct,
                'Stamp' => $e->stamp,
                'Total Salary' => $e->total_payable,
                'Bank Amount' => $e->bank_payable,
                'Cash Amount' => $e->cash_payable,
                'TDS' => $e->tds,
                'Bank Name' => $e->bank_name??'',
                'Account Number' => $e->bank_no??'',
                'Current Salary' => $e->gross,
                'Basic' => $e->basic,
                'House Rent' => $e->house,
                'RF ID' =>  $e->as_rfid_code,
                'DOJ' =>  $e->as_doj,
                'Designation' =>  $designation[$e->as_designation_id]['hr_designation_name'],
                'Section' =>  $section[$e->as_section_id]['hr_section_name'],
                'Department' =>  $department[$e->as_department_id]['hr_department_name'],
                'Unit' =>  $unit[$e->as_unit_id]['hr_unit_short_name'],
            );
        }

        return (new FastExcel(collect($sal)))->download('Monthly Salary.xlsx');

    }

    public function incrementexcel()
    {
        $data = [];
        
        $exist = []; $not = [];
        foreach ($data as $key => $val) {

            $ben = DB::table('hr_benefits as b')
                            ->leftJoin('hr_as_basic_info as a','a.associate_id','b.ben_as_id')
                            ->where('a.as_oracle_code', $key)
                            ->first();
            $up['ben_current_salary'] = $val['New Gross'];
            $up['ben_basic'] = ceil(($val['New Gross']-1850)/1.5);
            $up['ben_house_rent'] = $val['New Gross'] -1850 - $up['ben_basic'];

            if($ben->ben_bank_amount > 0){
                $up['ben_bank_amount'] = $val['New Gross'];
                $up['ben_cash_amount'] = 0;
            }else{
                $up['ben_cash_amount'] = $val['New Gross'];
                $up['ben_bank_amount'] = 0;
            }

            $exist[$key] = DB::table('hr_benefits')->where('ben_id', $ben->ben_id)->update($up);

            $tableName = get_att_table($ben->as_unit_id);

            if($ben->as_status == 1){

                $queue = (new ProcessUnitWiseSalary($tableName, date('m'), date('Y'), $ben->as_id, date('d')))
                            ->onQueue('salarygenerate')
                            ->delay(Carbon::now()->addSeconds(2));
                            dispatch($queue);
            }else{
                $not[]=$ben->associate_id;
            }

        }
        return $not;
    }
    
    public function increment()
    {
        $data = DB::table('hr_increment as ic')
                ->select('ic.*','a.as_id','a.as_unit_id','a.as_status','b.*')
                ->leftJoin('hr_as_basic_info as a','a.associate_id','ic.associate_id')
                ->leftJoin('hr_benefits as b','b.ben_as_id','ic.associate_id')
                ->where('ic.created_at','like','2021-02-01%')
                //->where('ic.status', 0)
                ->get();
                
        

        foreach ($data as $key => $d) {
           /* $gross = $d->current_salary + $d->increment_amount;
            $up['ben_current_salary'] = $gross;
            $up['ben_basic'] = ceil(($gross-1850)/1.5);
            $up['ben_house_rent'] = $gross -1850 - $up['ben_basic'];

            if($d->ben_bank_amount > 0 && $d->ben_cash_amount > 0){
                $up['ben_cash_amount'] = $gross - $d->ben_bank_amount;
            }else if ($d->ben_bank_amount > 0 && $d->ben_cash_amount == 0){
                $up['ben_bank_amount'] = $gross;
                $up['ben_cash_amount'] = 0;
            }else{
                $up['ben_bank_amount'] = 0;
                $up['ben_cash_amount'] = $gross;
            }

            DB::table('hr_benefits')->where('ben_id', $d->ben_id)->update($up);
            DB::table('hr_increment')->where('id', $d->id)->where('associate_id', $d->associate_id)->update(['status' => 1]);*/

            $tableName = get_att_table($d->as_unit_id);

            if($d->as_status == 1){
                
                $month = date('m', strtotime($d->effective_date));
              $year = date('Y', strtotime($d->effective_date));
              $t = date('t', strtotime($d->effective_date));

                $queue = (new ProcessUnitWiseSalary($tableName, $month, $year, $d->as_id, $t))
                            ->onQueue('salarygenerate')
                            ->delay(Carbon::now()->addSeconds(2));
                            dispatch($queue);
            }

        }
        return count($data);
    }
    
    public function testMail()
    {
        $data = [];

        Mail::to('rakib@mbmdhaka.com')->send(new TestMail($data));
    }

    public function makeAbsent()
    {
        $data = DB::table('hr_as_basic_info')
                ->where('shift_roaster_status',1)
                ->whereIn('as_unit_id',[1,4,5])
                ->pluck('associate_id','as_id');
        $dates = ['2020-12-11','2020-01-16','2020-01-25','2020-01-17','2020-01-18'];

        foreach ($data as $key => $val) {
            $att = DB::table('hr_attendance_mbm')
                   ->whereIn('in_date', $dates)
                   ->pluck('in_date');

            $holiday = DB::table('holiday_roaster');
        }
    }

    public function getAttFile($date)
    {
        $outdate = Carbon::parse($date)->subDays(1)->toDateString();
        $outtime = DB::table('hr_attendance_mbm as a')
                    ->select('a.out_time','b.as_rfid_code')
                    ->leftJoin('hr_as_basic_info as b', 'a.as_id', 'b.as_id')
                    ->where('a.out_time', 'like', $outdate.'%')
                    ->get();
        
        foreach ($outtime as $key => $val) {
            
        }
    }

    public function setSalaryDate()
    {
        $data = DB::table('hr_monthly_salary')->whereIn('emp_status',[2,3,4,5,6,7])->get();

        foreach ($data as $key => $v) {
            $date = date('Y-m-d', strtotime($v->year.'-'.$v->month.'-'.($v->present+$v->absent+$v->holiday+$v->leave)));
            DB::table('hr_all_given_benefits')->where('associate_id', $v->as_id)->update([
                'salary_date' => $date
            ]);
        }

    }

    public function testBuyer()
    {

        $as_id = 6800;
        $getEmployee = Employee::where('as_id', $as_id)->first();
        $yearMonth = $this->year.'-'.$this->month;
        $start_date = date($yearMonth.'-01');
        $monthDayCount = cal_days_in_month(CAL_GREGORIAN, $this->month, $this->year);
        $partial = 0;

            //$getEmployee = Employee::where('as_id', $as_id)->first();

                if($getEmployee != null && date('Y-m', strtotime($getEmployee->as_doj)) <= $yearMonth){

                    $empdoj = $getEmployee->as_doj;
                    $empdojMonth = date('Y-m', strtotime($getEmployee->as_doj));
                    
                    $empdojDay = date('d', strtotime($getEmployee->as_doj));

                    $monthlySalary = DB::table('hr_monthly_salary')
                                    ->where([
                                        'as_id' => $getEmployee->associate_id,
                                        'month' => $this->month,
                                        'year'  => $this->year
                                    ])->first();

                    if($monthlySalary){
                        
                        if($yearMonth == date('Y-m')){
                            $maxDay = date('d');
                            $end_date = date('Y-m-d');
                            $partial = 1;
                        }else{
                            $maxDay = $monthDayCount;
                            $end_date = date('Y-m-t');
                            $partial = 0;
                        }

                        if($getEmployee->as_status_date){
                            $statusMonth = date('Y-m', strtotime($getEmployee->as_status_date));
                            if($statusMonth == $yearMonth){
                                
                                if(in_array($getEmployee->as_status, [2,3,4,7] )){
                                    $maxDay = date('d', strtotime($getEmployee->as_status_date));
                                    $end_date = $getEmployee->as_status_date;
                                    $partial = 1;
                                }else if($getEmployee->as_status == 5){
                                    $salary_date = DB::table('hr_all_given_benefits')
                                                    ->where('associate_id', $getEmployee->associate_id)
                                                    ->first()
                                                    ->salary_date;

                                    if(!$salary_date){
                                        $salary_date = $getEmployee->as_status_date;
                                    }
                                    $maxDay = date('d', strtotime($salary_date));
                                    $end_date = $salary_date;
                                    $partial = 1;
                                }else if($getEmployee->as_status == 1 && $getEmployee->as_status_date != null){
                                    $maxDay = $maxDay - ((date('d', strtotime($getEmployee->as_status_date))) + 1);
                                    $start_date = $getEmployee->as_status_date;
                                    $partial = 1;
                                }
                            }
                        }

                        $att = DB::table($this->attTable)
                                ->select(
                                    DB::raw('SUM(ot_hour) as ot'),
                                    DB::raw('COUNT(*) as days'),
                                    DB::raw('COUNT(CASE WHEN att_status = "p" THEN 1 END) AS present'),
                                    DB::raw('COUNT(CASE WHEN att_status = "a" THEN 1 END) AS absent'),

                                    DB::raw('COUNT(CASE WHEN att_status = "l" THEN 1 END) AS leaves'),

                                    DB::raw('COUNT(CASE WHEN att_status = "h" THEN 1 END) AS holiday'),
                                    DB::raw('COUNT(CASE WHEN late_status =1 THEN 1 END) AS late'),
                                    DB::raw('COUNT(CASE WHEN remarks ="HD" THEN 1 END) AS halfday')
                                )
                                ->where('in_date', '>=', $start_date)
                                ->where('in_date', '<=', $end_date)
                                ->where('as_id', $as_id)
                                ->first();

                        $present = $att->present ?? 0;
                        $leave = $att->leave ?? 0;
                        $holiday = $att->holiday ?? 0;
                        $absent = abs($maxDay - ($present + $leave + $holiday));

                        $ot_hour = 0;
                        $ot_num_min = min_to_ot();

                        if($att->ot > 0){
                            $otfm = explode(".", $att->ot);

                            if(isset($otfm[1])){
                                $ot_min = sprintf("%02d", round((('0.'.$otfm[1]) * 60)));
                                $ot_hour = $otfm[0] + $ot_num_min[$ot_min];
                            }else{
                                $ot_hour = $att->ot;
                            }
                        }

                        $adv_deduct = 0;
                        $cg_deduct = 0;
                        $food_deduct = 0;
                        $others_deduct = 0;
                        $salary_add = 0;
                        $bonus_add = 0;
                        $deductCost = 0;
                        $productionBonus = 0;

                        $getAddDeduct = DB::table('hr_salary_add_deduct')
                            ->where('associate_id', $getEmployee->associate_id)
                            ->where('month', '=', $this->month)
                            ->where('year', '=', $this->year)
                            ->first();

                        if($getAddDeduct != null){
                            $adv_deduct = $getAddDeduct->advp_deduct;
                            $cg_deduct = $getAddDeduct->cg_deduct;
                            $food_deduct = $getAddDeduct->food_deduct;
                            $others_deduct = $getAddDeduct->others_deduct;
                            $salary_add = $getAddDeduct->salary_add;

                            $deductCost = ($advp_deduct + $cg_deduct + $food_deduct + $others_deduct);
                            $productionBonus = $getAddDeduct->bonus_add;
                        }


                        //get add absent deduct calculation
                        $perDayBasic = $monthlySalary->basic / 30;
                        $getAbsentDeduct = (int)($absent * $perDayBasic);
                        $getHalfDeduct = (int)($att->halfday * ($perDayBasic / 2));


                        /*
                         *get unit wise bonus rules 
                         *if employee joined this month, employee will get bonus 
                          only he/she joined at 1
                        */ 
                        $attBonus = 0;
                        if(($empdojMonth == $yearMonth && date('d', strtotime($getEmployee->as_doj)) > 1) || $partial == 1 ){
                            $attBonus = 0;
                        }else{
                            
                            $getBonusRule = DB::table('hr_attendance_bonus_dynamic')
                                ->where('unit_id', $monthlySalary->unit_id)
                                ->first();

                            if($getBonusRule != null){
                                $lateAllow = $getBonusRule->late_count;
                                $leaveAllow = $getBonusRule->leave_count;
                                $absentAllow = $getBonusRule->absent_count;
                            }else{
                                $lateAllow = 3;
                                $leaveAllow = 1;
                                $absentAllow = 1;
                            }
                            
                            if ($att->late <= $lateAllow && $leave <= $leaveAllow && $absent <= $absentAllow && $getEmployee->as_emp_type_id == 3) {

                                $lastMonth = Carbon::parse($start_date)->subMonth();
                                $l_month = $lastMonth->copy()->format('n');
                                $l_year = $lastMonth->copy()->format('Y');

                                $getLastMonthSalary = DB::table($this->salaryTable)
                                                        ->where('as_id', $as_id)
                                                        ->where('month', $l_month)
                                                        ->where('year', $l_year)
                                                        ->first();

                                if (($getLastMonthSalary != null) && ($getLastMonthSalary->attendance_bonus > 0)) {
                                    if(isset($getBonusRule->second_month)) {
                                        $attBonus = $getBonusRule->second_month;
                                    }
                                } else {
                                    if(isset($getBonusRule->first_month)) {
                                        $attBonus = $getBonusRule->first_month;
                                    }
                                }
                            }
                        }

                        if($monthlySalary->ot_status == 1){
                            $overtime_rate = number_format((($monthlySalary->basic/208)*2), 2, ".", "");
                        } else {
                            $overtime_rate = 0;
                        }

                        if(($empdojMonth == $yearMonth && date('d', strtotime($getEmployee->as_doj)) > 1)  || $partial == 1){
                            $perDayGross   = $monthlySalary->gross/$monthDayCount;
                            $totalGrossPay = ($perDayGross * $maxDay);
                            $salaryPayable = $totalGrossPay - ($getAbsentDeduct + $getHalfDeduct + $deductCost + $monthlySalary->stamp);
                        }else{
                            $salaryPayable = $monthlySalary->gross - ($getAbsentDeduct + $getHalfDeduct + $deductCost + $monthlySalary->stamp);
                        }

                        $ot = ((float)($overtime_rate) * ($ot_hour));
                        
                        $totalPayable = ceil((float)($salaryPayable + $ot + $salary_add + $bonus_add + $attBonus + $productionBonus + $monthlySalary->leave_adjust));

                        $tds = $monthlySalary->tds??0;
                        if($monthlySalary->pay_status == 1){
                            $tds = 0;
                            $cashPayable = $totalPayable;
                            $bankPayable = 0; 
                        }elseif($monthlySalary->pay_status == 2){
                            $cashPayable = 0;
                            $bankPayable = $totalPayable;
                        }else{
                            if($monthlySalary->bank_payable <= $totalPayable){
                                $cashPayable = $totalPayable - $monthlySalary->bank_payable;
                                $bankPayable = $monthlySalary->bank_payable;
                            }else{
                                $cashPayable = 0;
                                $bankPayable = $totalPayable;
                            }
                        }

                        if($bankPayable > 0 && $tds > 0 && $bankPayable > $tds){
                            $bankPayable = $bankPayable - $tds;
                        }else{
                            $tds = 0;
                        }


                        $getSalary = DB::table($this->salaryTable)
                                        ->where([
                                            'as_id' => $as_id,
                                            'month' => $this->month,
                                            'year'  => $this->year
                                        ])->first();

                        $salary = [
                            'gross' => $monthlySalary->gross,
                            'basic' => $monthlySalary->basic,
                            'house' => $monthlySalary->house,
                            'medical' => $monthlySalary->medical,
                            'transport' => $monthlySalary->transport,
                            'food' => $monthlySalary->food,
                            'late_count' => $att->late,
                            'present' => $present,
                            'holiday' => $holiday,
                            'absent' => $absent,
                            'leave' => $leave,
                            'absent_deduct' => $getAbsentDeduct,
                            'half_day_deduct' => $getHalfDeduct,
                            'adv_deduct' => $adv_deduct,
                            'cg_deduct' => $cg_deduct,
                            'food_deduct' => $food_deduct,
                            'others_deduct' => $others_deduct,
                            'salary_add' => $salary_add,
                            'bonus_add' => $bonus_add,
                            'leave_adjust' => $monthlySalary->leave_adjust,
                            'ot_rate' => $overtime_rate,
                            'ot_hour' => $ot_hour,
                            'attendance_bonus' => $attBonus,
                            'production_bonus' => $productionBonus,
                            'stamp' => $monthlySalary->stamp,
                            'total_payable' => $totalPayable,
                            'cash_payable' => $cashPayable,
                            'bank_payable' => $bankPayable,
                            'tds' => $tds,
                            'pay_status' => $monthlySalary->pay_status,
                            'pay_type' => $monthlySalary->pay_type,
                            'emp_status' => $monthlySalary->emp_status,
                            'ot_status' => $monthlySalary->ot_status,
                            'designation_id' => $monthlySalary->designation_id,
                            'subsection_id' => $monthlySalary->sub_section_id,
                            'location_id' => $monthlySalary->location_id,
                            'unit_id' => $monthlySalary->unit_id,
                            'created_by' => auth()->id()
                        ];

                        dd($salary);



                        if($getSalary){
                            DB::table($this->salaryTable)->where('id', $getSalary->id)->update($salary);
                        }else{
                            $salary['as_id'] = $getEmployee->as_id;
                            $salary['month'] = $this->month;
                            $salary['year']  = $this->year;
                            DB::table($this->salaryTable)->insert($salary);
                        }
                    }else{
                        DB::table('error')->insert([
                            'msg' => $as_id.' salary not found'
                        ]);
                    }

                }else{
                    DB::table('error')->insert([
                        'msg' => $as_id.' out of range'
                    ]);
                }
    }

    public function insertRoaster()
    {

        $json = '';

        $ex = collect(json_decode($json))->toArray();




        return 'success';
    }
    
    public function substitute()
    {
        $designation = designation_by_id();
        $department = department_by_id();
        $section = section_by_id();
        $subsection = subSection_by_id();
        $unit = unit_by_id();
        $disctrict = district_by_id();
        $upzilla = upzila_by_id();
        
        $data = DB::table('hr_as_basic_info AS b')
                ->select('r.as_id','r.in_date','b.associate_id','b.as_oracle_code','b.as_status','b.as_name','b.as_section_id','b.as_designation_id','b.as_department_id','b.as_unit_id','bn.ben_current_salary','b.as_doj')
                ->leftJoin('hr_attendance_mbm AS r','b.as_id','r.as_id')
                ->leftJoin('hr_benefits as bn','bn.ben_as_id','b.associate_id')
                ->whereIn('r.in_date',['2020-10-30','2020-10-02'])
                //->where('b.as_emp_type_id', 3)
                //->where('b.as_doj','>=','2020-08-09')
                ->get();
           
        $employees = collect($data)->groupBy('as_id');
        $sal=[];
        foreach ($employees as $key => $e) {
            $sal[$key] = array(
                'Associate ID' =>  $e[0]->associate_id,
                'Oracle ID' =>  $e[0]->as_oracle_code,
                'Name' =>  $e[0]->as_name,
                'DOJ' =>  $e[0]->as_doj,
                'Designation' =>  $designation[$e[0]->as_designation_id]['hr_designation_name'],
                'Section' =>  $section[$e[0]->as_section_id]['hr_section_name'],
                'Department' =>  $department[$e[0]->as_department_id]['hr_department_name'],
                'Unit' =>  $unit[$e[0]->as_unit_id]['hr_unit_short_name'],
                'Gross' =>  $e[0]->ben_current_salary,
                'Day' => count($e),
                'Per Day' =>  round($e[0]->ben_current_salary/31,2),
                'Total' => ceil(count($e)*round($e[0]->ben_current_salary/31,2)),
                'Status' => emp_status_name($e[0]->as_status)
                
            );
            $sal[$key]['Date1'] = '';
            $sal[$key]['Date2'] = '';
            if($e[0]->in_date == '2020-10-02'){
                $sal[$key]['Date1'] =  $e[0]->in_date;
            }else{
                $sal[$key]['Date2'] =  $e[0]->in_date;
            }
            if(isset($e[1])){
                if($e[1]->in_date == '2020-10-30'){
                    $sal[$key]['Date2'] =  $e[1]->in_date;
                }else{
                    $sal[$key]['Date1'] =  $e[1]->in_date;
                }
                  
            }
        }
        return (new FastExcel(collect($sal)))->download('Substitute Holiday Payment.xlsx');
    }
    
    public function newMigrate()
    {
        $section = subSection_by_id();
        $designation = designation_by_id();

        $emps =  [];

        $insert = [];
        foreach ($emps as $key => $v) {
            $insert[$key]['as_oracle_code'] = $key;
            $insert[$key]['worker_name'] = $v['NAME'];
            $insert[$key]['worker_doj'] = date('Y-m-d', strtotime($v['doj']));
            $insert[$key]['worker_dob'] = date('Y-m-d', strtotime($v['dob']));
            $insert[$key]['worker_ot'] = $v['OT'] == 'Y'?1:0;
            $insert[$key]['worker_gender'] = $v['sex'] == 'M'?'Male':'Female';
            $insert[$key]['worker_unit_id'] = 3;
            $insert[$key]['location_id'] = 9;
            $insert[$key]['worker_area_id'] = null;
            $insert[$key]['worker_department_id'] = null;
            $insert[$key]['worker_section_id'] = null;
            $insert[$key]['worker_subsection_id'] = null;
            $insert[$key]['worker_emp_type_id'] = null;
            $insert[$key]['worker_designation_id'] = null;
            $c = 0;
            if($v['SECTION'] != null){
                $k = $v['SECTION'];
                if(isset($section[$k])){

                    $insert[$key]['worker_area_id'] = $section[$k]['hr_subsec_area_id'];
                    $insert[$key]['worker_department_id'] = $section[$k]['hr_subsec_department_id'];
                    $insert[$key]['worker_section_id'] = $section[$k]['hr_subsec_section_id'];
                    $insert[$key]['worker_subsection_id'] = $k;
                }

            }
            if($v['DESIGNATION'] != null){

                $kd = $v['DESIGNATION'];
                if(isset($designation[$kd])){
                    $insert[$key]['worker_emp_type_id'] = $designation[$kd]['hr_designation_emp_type'];
                    $insert[$key]['worker_designation_id'] = $kd;
                }
            }

            $insert[$key]['worker_color_band_join'] = 1;
            $insert[$key]['worker_doctor_acceptance'] = 1;

        }

        return DB::table('hr_worker_recruitment')->insert($insert);

        return (count($insert));
    }
    
    public function migrateAll(){
        $data = DB::table('hr_worker_recruitment')
            ->where('worker_unit_id', 3)
            ->whereNotNull('worker_department_id')
            ->whereNotIn('as_oracle_code',['21B1060E','21B1333E','21B1421E','21B1424E','21B3240F','21B3241F','21B3430G','21B3657G','21B4655J','21B4656J'])
            ->take(15)
            ->get();
            $d = [];
        foreach ($data as $key => $worker) {
            DB::beginTransaction();
            try {
                if ( ($worker->worker_unit_id != null || $worker->worker_unit_id != ''))
                {
                    $location= DB::table('hr_location')->where('hr_location_unit_id', $worker->worker_unit_id)->orderBy('hr_location_id', 'asc')->first(['hr_location_id']); 
                    $shift_exist= DB::table('hr_shift')
                            ->where('hr_shift_unit_id', $worker->worker_unit_id)
                            ->where('hr_shift_default', 1)
                            ->pluck('hr_shift_name')
                            ->first();
                    
                    $IDGenerator = (new  \App\Http\Controllers\Hr\IDGenerator)->generator2(array(
                        'department' => $worker->worker_department_id,
                        'date' => $worker->worker_doj
                    ));

                    

                    if (!empty($IDGenerator['error']))
                    {
                    }
                    else if(strlen($IDGenerator['id']) != 10)
                    {
                    }
                    else if($shift_exist == null)
                    {
                    }
                    else
                    {
                        //Default Shift Code
                        $default_shift= DB::table('hr_shift')
                        ->where('hr_shift_unit_id', $worker->worker_unit_id)
                        ->where('hr_shift_default', 1)
                        ->pluck('hr_shift_name')
                        ->first();
                        /*---INSERT INTO BASIC INFO TABLE---*/
                        $check = Employee::insert(array(
                            'as_emp_type_id'  => $worker->worker_emp_type_id,
                            'as_unit_id'      => $worker->worker_unit_id,
                            'as_shift_id'     => $default_shift,
                            'as_area_id'      => $worker->worker_area_id,
                            'as_department_id' => $worker->worker_department_id,
                            'as_section_id'  => $worker->worker_section_id,
                            'as_subsection_id'  => $worker->worker_subsection_id,
                            'as_designation_id' => $worker->worker_designation_id,
                            'as_doj'         => (!empty($worker->worker_doj)?date('Y-m-d',strtotime($worker->worker_doj)):null),
                            'temp_id'        => $IDGenerator['temp'],
                            'associate_id'   => $IDGenerator['id'],
                            'as_name'        => $worker->worker_name,
                            'as_gender'      => $worker->worker_gender,
                            'as_dob'         => (!empty($worker->worker_dob)?date('Y-m-d',strtotime($worker->worker_dob)):null),
                            'as_contact'     => $worker->worker_contact??'',
                            'as_ot'          => $worker->worker_ot,
                            'as_oracle_code' => $worker->as_oracle_code,
                            'as_oracle_sl'   => ($worker->as_oracle_code != ''?substr($worker->as_oracle_code,3, -1):''),
                            'as_rfid_code'   => $worker->as_rfid,
                            'as_pic'         => null,
                            'created_at'     => date("Y-m-d H:i:s"),
                            'created_by'     => null,
                            'as_status'      => 1 ,
                            'as_location'    => $location->hr_location_id??''
                        ));

                        DB::table('hr_med_info')->insert(array(
                            'med_as_id'       => $IDGenerator['id'],
                            'med_height'      => $worker->worker_height,
                            'med_weight'      => $worker->worker_weight,
                            'med_tooth_str'   => $worker->worker_tooth_structure,
                            'med_blood_group' => $worker->worker_blood_group,
                            'med_ident_mark'  => (!empty($worker->worker_identification_mark)?$worker->worker_identification_mark:"N/A"),
                            'med_doct_comment'   => $worker->worker_doctor_comments,
                            'med_doct_conf_age'  => $worker->worker_doctor_age_confirm,
                            'med_doct_signature' => $worker->worker_doctor_signature
                        ));

                        DB::table('hr_as_adv_info')->insert(array(
                            'emp_adv_info_as_id' => $IDGenerator['id'],
                            'emp_adv_info_nid'   => $worker->worker_nid
                        ));


                        $t = DB::table('hr_worker_recruitment')->where('worker_id', $worker->worker_id)
                            ->delete();

                        // make default absent
                        DB::table('hr_absent')->insert([
                            'associate_id' => $IDGenerator['id'],
                            'date' => date('Y-m-d'),
                            'hr_unit' => $worker->worker_unit_id
                        ]);
                        $d[] = $IDGenerator['id'];
                        

                        Cache::forget('employee_count');
                        DB::commit();
                    }
                }
                
            } catch (\Exception $e) {
                $d[] = $e->getMessage();
                DB::rollback();
            }
        }
        Cache::forget('employee_count');

        return $d;
    }
    
    public function set_emp_type_id()
    {
        $designation = designation_by_id();
        $data = DB::table('hr_worker_recruitment')
                    ->whereIn('worker_unit_id',[3,8])
                    ->whereIn('location_id',[9,11])
                    ->get();

        foreach ($data  as $key => $v) {
            if($v->worker_designation_id != null){
                $kd = $v->worker_designation_id;
                if(isset($designation[$kd])){
                    DB::table('hr_worker_recruitment')
                        ->where('worker_id', $v->worker_id)
                        ->update([
                            'worker_emp_type_id' => $designation[$kd]['hr_designation_emp_type']
                        ]);
                }
            }
            # code...
        }
        
        return 'done';
    }
    
    public function updateRFID()
    {
        $data = [];

        foreach ($data as $key => $v) {
            DB::table('hr_as_basic_info')
                ->where('as_unit_id', 3)
                ->where('as_location', 9)
                ->where('as_oracle_code', $key)
                ->update([
                    'as_contact' => $v['as_contact']
                ]);
        }

        return 'done';
    }
    
    public function advBn()
    {
        $data = [];


        $as = DB::table('hr_as_basic_info')
            ->where('as_unit_id', 8)
            ->pluck('associate_id','as_oracle_code');

        $bn = DB::table('hr_employee_bengali')
                ->whereIn('hr_bn_associate_id', $as)
                ->pluck('hr_bn_associate_id')->toArray();
        $insert = [];
        foreach ($data as $key => $v) {
            if(isset($as[$key])){
                DB::table('hr_as_adv_info')
                    ->where('emp_adv_info_as_id', $as[$key])
                    ->update([
                        'emp_adv_info_nationality' => 'BANGLADESHI', 
                        'emp_adv_info_fathers_name' => $v['FNAME'], 
                        'emp_adv_info_mothers_name' => $v['MNAME'], 
                        'emp_adv_info_spouse' => $v['HNAME'], 
                        /*'emp_adv_info_children' => $v['CHILDREN'], */
                        //'emp_adv_info_religion' => $v['FNAME'], 
                        'emp_adv_info_per_vill' => $v['PAD1'],
                        'emp_adv_info_per_po' => $v['PPOST'],
                        /*'emp_adv_info_per_dist' => $v['PDIST'],*/
                        'emp_adv_info_pres_house_no' => $v['CAD1'],
                        'emp_adv_info_pres_road' => $v['CAD2'],
                        'emp_adv_info_pres_po' => $v['CPOST'],
                        'emp_adv_info_pres_dist' => $v['CDIST'],
                        'emp_adv_info_pres_upz' => $v['CTHANA'],
                    ]);

                if(in_array($as[$key], $bn)){
                    DB::table('hr_employee_bengali')
                        ->where('hr_bn_associate_id', $as[$key])
                        ->update([
                        'hr_bn_associate_name' => $v['Bn_name'], 
                        'hr_bn_father_name' => $v['BFATHER'], 
                        'hr_bn_mother_name' => $v['MOTHER'], 
                        'hr_bn_permanent_village' => $v['BGRAM'],
                        'hr_bn_permanent_po' => $v['BPOST'],
                        'hr_bn_present_road' => $v['ROAD_NO'],
                        'hr_bn_present_house' => $v['HOUSE_NO'],
                        'hr_bn_present_po' => $v['PO']
                    ]);

                }else{
                    $insert[$key] = [
                        'hr_bn_associate_id' => $as[$key],
                        'hr_bn_associate_name' => $v['Bn_name'], 
                        'hr_bn_father_name' => $v['BFATHER'], 
                        'hr_bn_mother_name' => $v['MOTHER'], 
                        'hr_bn_permanent_village' => $v['BGRAM'],
                        'hr_bn_permanent_po' => $v['BPOST'],
                        'hr_bn_present_road' => $v['ROAD_NO'],
                        'hr_bn_present_house' => $v['HOUSE_NO'],
                        'hr_bn_present_po' => $v['PO']
                    ];
                }
            }
        }
        DB::table('hr_employee_bengali')->insert($insert);

        return 'dd';
    }
    
    /*public function processLeftSalary()
    {
        $data = [];
        DB::table('hr_monthly_salary')
            ->where('month','02')
            ->where('unit_id', 2)
            ->where('emp_status',5)
            ->whereNotIn('as_id', array_keys($data))
            ->delete();
        $datas = DB::table('hr_as_basic_info as b')
            ->whereIn('b.associate_id', array_keys($data))
            ->leftJoin('hr_benefits as ben', 'b.associate_id','ben.ben_as_id')
            ->where('b.as_unit_id', 2)
            ->where('b.as_status', '!=', 1)
            ->get();
        foreach ($datas as $key => $v) {
            \App\Helpers\EmployeeHelper::processPartialSalary($v, $data[$v->associate_id]['DATE'],5);
        }
        return 'done';
    }*/
    
    public function isHoliday($associateId, $date){
        $ndate = Carbon::parse($date)->addDay()->toDateString(); 
        $dt = DB::table('holiday_roaster')
          ->where('date', $ndate)
          ->where('as_id', $associateId)
          ->whereIn('remarks', ['Holiday', 'OT'])
          ->first();
          
        if($dt){
            return $this->isHoliday($associateId, $ndate);
        }else{
            return $date;
        }
    }
    
    public function isGlobalHoliday($unit, $date){
        $ndate = Carbon::parse($date)->addDay()->toDateString(); 
        $dt = DB::table('hr_yearly_holiday_planner')
          ->where('hr_yhp_dates_of_holidays', $ndate)
          ->where('hr_yhp_unit', $unit)
          ->whereIn('hr_yhp_open_status', [0,2])
          ->first();
          
        if($dt){
            return $this->isGlobalHoliday($unit, $ndate);
        }else{
            return $date;
        }
    }
    
    public function processLeftSalary()
    {
        $data = DB::table('hr_attendance_mbm as a')
        ->select('b.associate_id', DB::raw('max(in_date) as in_date'))
        ->leftJoin('hr_as_basic_info as b','b.as_id','a.as_id')
        ->where('in_date', '>=', '2021-07-01')
        ->where('in_date', '<=', '2021-07-31')
        ->whereIn('b.as_status',[2,5])
        ->where('b.as_status_date', '<=', '2021-07-31')
        //->where('b.associate_id','21D111600N')
        ->groupBy('a.as_id')
        ->pluck('in_date','associate_id');
        
        /*$data = ['21C700689P' =>  '2021-07-02',
            '21F112463N' => '2021-07-03',
            '21F112539N' => '2021-07-03',
            '21F113532N' => '2021-07-03'
        ];*/
        
        $leave = DB::table('hr_leave')
         ->select('leave_ass_id', DB::raw('max(leave_to) as in_date'))
         ->where('leave_to','>=', '2021-07-01')
         ->whereIn('leave_ass_id', collect($data)->keys()->toArray())
         ->groupBy('leave_ass_id')
         ->pluck('leave_ass_id','in_date');
         
        //return ($data);
        /*$ids = DB::table('hr_monthly_salary')
            ->where('month','05')
            ->where('year','2021')
            ->whereIn('unit_id', 2)
            ->whereIn('emp_status',[2,5])
            ->whereIn('as_id', array_keys($data))
            ->pluck('as_id');
*/
        
        $datas = DB::table('hr_as_basic_info as b')
            ->whereIn('b.associate_id', collect($data)->keys()->toArray())
            ->leftJoin('hr_benefits as ben', 'b.associate_id','ben.ben_as_id')
            ->get();
            
            
        $ids = collect($datas)->pluck('associate_id');

        $ben = DB::table('hr_all_given_benefits')
                ->whereIn('associate_id',$ids)
                ->groupBy('associate_id')
                ->get()
                ->keyBy('associate_id');
        $h = [];
        foreach ($datas as $key => $v) {
            $dt = $data[$v->associate_id];
            if(isset($leave[$v->associate_id])){
                if($leave[$v->associate_id] >  $dt ){
                     $dt = $leave[$v->associate_id];
                }
            }
            // check holiday
            $dt = $this->isHoliday($v->associate_id, $dt);
            
            if($v->shift_roaster_status == 0){
                $dt = $this->isGlobalHoliday($v->as_unit_id, $dt);
            }
            
            $h[$v->associate_id] = $dt;
            
            //return $dt;
            $pq = \App\Helpers\EmployeeHelper::processPartialSalary($v, $dt ,$v->as_status);
            
            
            
            

            if(isset($ben[$v->associate_id])){
                $ldt = $ben[$v->associate_id]->status_date??$dt;

                if($dt >=  $ldt || $v->as_status == 2){

                    $ldt = Carbon::parse($dt)->addDay()->toDateString();
    

                }
                DB::table('hr_as_basic_info')
                    ->where('as_id', $v->as_id)
                    ->update(['as_status_date' => $ldt]);

               
               DB::table('hr_all_given_benefits')
                    ->where('associate_id', $v->associate_id)
                    ->update(
                        [
                            'status_date' => $ldt,
                            'salary_date' => $dt 
                        ]
                    );

            }
        }
        
        /*$p = DB::table('hr_monthly_salary')
          ->where('unit_id', 2)
          ->whereIn('emp_status',[2,5])
          ->where('month', '06')
          ->where('year', 2021)
          ->whereNotIn('as_id', collect($data)->keys()->toArray())
          ->get();*/
        return ( $h);
    }
    public function processBuyerLeftSalary()
    {
        $month = '07'; $table = 'hr_buyer_salary_ceil4'; $attTable = 'hr_buyer_att_ceil4';
        $unit = 2;
        
        $datas = DB::table('hr_monthly_salary as s')
            ->select('s.*','b.as_id as ass')
            ->leftJoin('hr_as_basic_info as b', 'b.associate_id','s.as_id')
            ->where('b.as_unit_id', $unit)
            ->where('s.month',$month)
            ->whereIn('s.emp_status',[2,5])
            ->whereNull('s.disburse_date')
            //->where('s.location_id',7)
            ->get();

        $as_id = collect($datas)->pluck('ass');


        $buyer_sal = DB::table($table.' as s')
                    ->select('s.*')
                    ->leftJoin('hr_as_basic_info as b','b.as_id','s.as_id')
                    ->whereIn('s.as_id', $as_id)
                    ->where('b.as_unit_id', $unit)
                    ->where('s.month', $month)
                    ->get()
                    ->keyBy('as_id');

        foreach ($datas as $key => $v) {
            if(isset($buyer_sal[$v->ass])){
                    $sl = $buyer_sal[$v->ass];
                    $deductCost = ($sl->adv_deduct + $sl->cg_deduct + $sl->food_deduct + $sl->others_deduct);
                    $ot = ($v->ot_rate*$sl->ot_hour);
                    $lvadjust = $sl->leave_adjust;
                    $deductSalaryAdd = $sl->salary_add;
            }else{
                    $adv_deduct = 0;
                        $cg_deduct = 0;
                        $food_deduct = 0;
                        $others_deduct = 0;
                        $salary_add = 0;
                        $bonus_add = 0;
                        $deductCost = 0;
                        $productionBonus = 0;

                        $getAddDeduct = DB::table('hr_salary_add_deduct')
                            ->where('associate_id', $v->as_id)
                            ->where('month', '=', $month)
                            ->where('year', '=', 2021)
                            ->first();

                        if($getAddDeduct != null){
                            $advp_deduct = $getAddDeduct->advp_deduct;
                            $cg_deduct = $getAddDeduct->cg_deduct;
                            $food_deduct = $getAddDeduct->food_deduct;
                            $others_deduct = $getAddDeduct->others_deduct;
                            $salary_add = $getAddDeduct->salary_add;
                            $deductSalaryAdd = $salary_add;

                            $deductCost = ($advp_deduct + $cg_deduct + $food_deduct + $others_deduct);
                            $productionBonus = $getAddDeduct->bonus_add;
                        }

                    $ot = DB::table($attTable)
                            ->where('as_id', $v->ass)
                            ->where('in_date','>=','2021-07-01')
                            ->where('in_date','<=','2021-07-31')
                            ->sum('ot_hour');
                    $ot_hour = 0;
                    $ot_num_min = min_to_ot();

                        if($ot > 0){
                            $otfm = explode(".", $ot);

                            if(isset($otfm[1])){
                                $ot_min = round((('0.'.$otfm[1]) * 60));
                                $ot_hour = $otfm[0] + ($ot_min == 1? 1:($ot_num_min[$ot_min]));
                            }else{
                                $ot_hour = $ot;
                            }
                        }

                    $ot = $ot*$v->ot_rate;
                    $lvadjust = 0;


            }
            $at = [
                'present' => $v->present,
                'absent' => $v->absent,
                'holiday' => $v->holiday,
                'late_count' => $v->late_count,
                'leave' => $v->leave,
                'ot_rate' => $v->ot_rate,
                'stamp' => $v->stamp,
                'pay_type' => null,
                'emp_status' => $v->emp_status
            ];

            $attBonus = 0;
            $salary_date = $v->present + $v->holiday + $v->leave + $v->absent;
            $stamp = $v->stamp;
            

            $perDayBasic = round(($v->basic / 30),2);
            $perDayGross = round(($v->gross /  31),2);
            $getAbsentDeduct = $v->absent * $perDayBasic;

            
            
            // get salary payable calculation
            $salaryPayable = round((($perDayGross*$salary_date) - ($getAbsentDeduct + $deductCost)), 2);
            
            $partialAmount = $v->partial_amount;
            $totalPayable = ceil((float)($salaryPayable + $ot   + $v->production_bonus + $lvadjust - $stamp - $partialAmount));
            $at['partial_amount'] = $partialAmount;
            $at['total_payable'] = $totalPayable;
            $at['cash_payable'] = $totalPayable;
            $at['bank_payable'] = 0;
            $at['salary_payable'] = $salaryPayable;
            $at['leave_adjust'] = $lvadjust;
            $at['absent_deduct'] = $getAbsentDeduct;

            if(isset($buyer_sal[$v->ass])){

                DB::table($table)
                    ->where('as_id', $v->ass)
                    ->where('id', $sl->id)
                    ->update($at);
            }else{
                $at['month'] = $month;
                $at['as_id'] = $v->ass;
                $at['year'] = 2021;

                $at['gross'] = $v->gross;
                $at['basic'] = $v->basic;
                $at['house'] = $v->house;
                $at['medical'] = $v->medical;
                $at['transport'] = $v->transport;
                $at['food'] = $v->food;
                $at['late_count'] = $v->late_count;
                $at['absent_deduct'] = $getAbsentDeduct;
                $at['adv_deduct'] = $adv_deduct;
                $at['cg_deduct'] = $cg_deduct;
                $at['food_deduct'] = $food_deduct;
                $at['others_deduct'] = $others_deduct;
                $at['salary_add'] = $salary_add;
                $at['bonus_add'] = $bonus_add;
                $at['leave_adjust'] = $v->leave_adjust;
                $at['ot_hour'] = $ot_hour;
                $at['attendance_bonus'] = 0;
                $at['production_bonus'] = $productionBonus;
                $at['stamp'] = $stamp;
                $at['salary_payable'] = $salaryPayable;
                $at['total_payable'] = $totalPayable;
                $at['cash_payable'] = $totalPayable;
                $at['bank_payable'] = 0;
                $at['tds'] = 0;
                $at['pay_status'] = $v->pay_status;
                $at['pay_type'] = $v->pay_type;
                $at['emp_status'] = $v->emp_status;
                $at['ot_status'] = $v->ot_status;
                $at['designation_id'] = $v->designation_id;
                $at['subsection_id'] = $v->sub_section_id;
                $at['location_id'] = $v->location_id;
                $at['unit_id'] = $v->unit_id;
                DB::table($table)->insert($at);
            }


            
            
        }


        $inv = DB::table($table)
        
            ->whereNotIn('as_id', $as_id)
            ->whereIn('emp_status', [2,5])
            ->where('month', $month)
            ->pluck('as_id','id');


        return $inv;
    }
    
    public function addRocket(){
        
            
        
        $data = array(
            '21E000585A' => array('Account' => '019219106163'),
            '21E000586A' => array('Account' => '019787039837'),
            '21E111663N' => array('Account' => '017539002933'),
            '21E111664N' => array('Account' => '017384219679'),
            '21E111665N' => array('Account' => '017186440103'),
            '21E111666N' => array('Account' => '017982138004'),
            '21E111667N' => array('Account' => '017651046260'),
            '21E111670N' => array('Account' => '017710316687'),
            '21E111671N' => array('Account' => '019984193194'),
            '21E111676N' => array('Account' => '019438657870'),
            '21E111678N' => array('Account' => '018789589019'),
            '21E111679N' => array('Account' => '013207989732'),
            '21E111680N' => array('Account' => '019923047331'),
            '21E111681N' => array('Account' => '016467735451'),
            '21E111682N' => array('Account' => '019570133213'),
            '21E111683N' => array('Account' => '017353173197'),
            '21E111684N' => array('Account' => '016011286803'),
            '21E111685N' => array('Account' => '019472181280'),
            '21E111690N' => array('Account' => '017569208792'),
            '21E111691N' => array('Account' => '019168310666'),
            '21E111693N' => array('Account' => '019813172105'),
            '21E111696N' => array('Account' => '019271624257'),
            '21E111697N' => array('Account' => '019145406483'),
            '21E111699N' => array('Account' => '017711721384'),
            '21E111701N' => array('Account' => '017678213276'),
            '21E111702N' => array('Account' => '017897615663'),
            '21E111703N' => array('Account' => '019568261031'),
            '21E111704N' => array('Account' => '016084049007'),
            '21E111705N' => array('Account' => '019742341167'),
            '21E111706N' => array('Account' => '014039099751'),
            '21E111707N' => array('Account' => '013169721847'),
            '21E111708N' => array('Account' => '017460321049'),
            '21E111709N' => array('Account' => '017862503165'),
            '21E111718N' => array('Account' => '013178878857'),
            '21E111719N' => array('Account' => '014090287199'),
            '21E111720N' => array('Account' => '015683440698'),
            '21E111721N' => array('Account' => '017668515369'),
            '21E111722N' => array('Account' => '019999574589'),
            '21E111723N' => array('Account' => '018168395284'),
            '21E111725N' => array('Account' => '014086040113'),
            '21E111726N' => array('Account' => '017570231550'),
            '21E111728N' => array('Account' => '013112971044'),
            '21E111729N' => array('Account' => '017427648185'),
            '21E111730N' => array('Account' => '019484804890'),
            '21E111731N' => array('Account' => '017907232774'),
            '21E111732N' => array('Account' => '017197353813'),
            '21E111733N' => array('Account' => '013105502197'),
            '21E111736N' => array('Account' => '017050435372'),
            '21E111737N' => array('Account' => '017286504319'),
            '21E111738N' => array('Account' => '019540312984'),
            '21E111741N' => array('Account' => '017154462599'),
            '21E111742N' => array('Account' => '017063113858'),
            '21E111743N' => array('Account' => '017360875191'),
            '21E111744N' => array('Account' => '018420150465'),
            '21E111745N' => array('Account' => '017903697559'),
            '21E111746N' => array('Account' => '017256733691'),
            '21E111747N' => array('Account' => '017509474885'),
            '21E111748N' => array('Account' => '017762161596'),
            '21E111749N' => array('Account' => '019060476307'),
            '21E111753N' => array('Account' => '013147964260'),
            '21E111755N' => array('Account' => '019445412098'),
            '21E111756N' => array('Account' => '017646579449'),
            '21E111759N' => array('Account' => '013042985794'),
            '21E111760N' => array('Account' => '019079013869'),
            '21E111762N' => array('Account' => '013056716225'),
            '21E111764N' => array('Account' => '019123871868'),
            '21E111765N' => array('Account' => '019774771344'),
            '21E111766N' => array('Account' => '019448948500'),
            '21E111769N' => array('Account' => '019894028875'),
            '21E111770N' => array('Account' => '017406649966'),
            '21E111774N' => array('Account' => '017898000586'),
            '21E111776N' => array('Account' => '013007812383'),
            '21E111781N' => array('Account' => '019359226182'),
            '21E111782N' => array('Account' => '019237225165'),
            '21E111784N' => array('Account' => '013153322469'),
            '21E111785N' => array('Account' => '017410399908'),
            '21E111786N' => array('Account' => '019414566023'),
            '21E111787N' => array('Account' => '013145690221'),
            '21E111789N' => array('Account' => '017013241656'),
            '21E111793N' => array('Account' => '019974288682'),
            '21E111794N' => array('Account' => '016084256380'),
            '21E111795N' => array('Account' => '017430123593'),
            '21E111806N' => array('Account' => '019802583776'),
            '21E111807N' => array('Account' => '016763138787'),
            '21E111808N' => array('Account' => '013010874159'),
            '21E111812N' => array('Account' => '019295931097'),
            '21E111813N' => array('Account' => '019503151281'),
            '21E111814N' => array('Account' => '017578704412'),
            '21E111815N' => array('Account' => '017907222043'),
            '21E111817N' => array('Account' => '016084347722'),
            '21E111818N' => array('Account' => '016783932478'),
            '21E111819N' => array('Account' => '013118083410'),
            '21E111820N' => array('Account' => '018673651026'),
            '21E111822N' => array('Account' => '017562132859'),
            '21E111823N' => array('Account' => '013243220663'),
            '21E111824N' => array('Account' => '017565765283'),
            '21E111825N' => array('Account' => '018107733368'),
            '21E111826N' => array('Account' => '019560236545'),
            '21E111828N' => array('Account' => '017525648565'),
            '21E111829N' => array('Account' => '016396937114'),
            '21E111830N' => array('Account' => '014063146427'),
            '21E111831N' => array('Account' => '013092210988'),
            '21E111832N' => array('Account' => '019237223934'),
            '21E111834N' => array('Account' => '017966451168'),
            '21E111835N' => array('Account' => '017070269601'),
            '21E111844N' => array('Account' => '017011499738'),
            '21E111847N' => array('Account' => '017334834711'),
            '21E111851N' => array('Account' => '019191718125'),
            '21E111859N' => array('Account' => '017287359594'),
            '21E111862N' => array('Account' => '017977986929'),
            '21E111871N' => array('Account' => '013243931692'),
            '21E111872N' => array('Account' => '017476686122'),
            '21E111873N' => array('Account' => '019467604394'),
            '21E111881N' => array('Account' => '017286037193'),
            '21E111885N' => array('Account' => '017273037512'),
            '21E111890N' => array('Account' => '017426584166'),
            '21E111902N' => array('Account' => '017655030862'),
            '21E111906N' => array('Account' => '016447769662'),
            '21E111916N' => array('Account' => '018338129338'),
            '21E111919N' => array('Account' => '018886812473'),
            '21E111920N' => array('Account' => '017581871822'),
            '21E111921N' => array('Account' => '019200864941'),
            '21E111923N' => array('Account' => '019913838988'),
            '21E111925N' => array('Account' => '019367585730'),
            '21E111941N' => array('Account' => '017998124423'),
            '21E111942N' => array('Account' => '013164878570'),
            '21E111946N' => array('Account' => '013056077245'),
            '21E111951N' => array('Account' => '019279651252'),
            '21E111954N' => array('Account' => '014096212694'),
            '21E111958N' => array('Account' => '018838648496'),
            '21E111970N' => array('Account' => '019901938922'),
            '21E111973N' => array('Account' => '013050755111'),
            '21E111976N' => array('Account' => '019129158517'),
            '21E111981N' => array('Account' => '019357677709'),
            '21E111983N' => array('Account' => '019161688041'),
            '21E111984N' => array('Account' => '019593538236'),
            '21E111985N' => array('Account' => '019227038161'),
            '21E111987N' => array('Account' => '017860973701'),
            '21E111988N' => array('Account' => '017278775660'),
            '21E111990N' => array('Account' => '019085629708'),
            '21E111991N' => array('Account' => '018107575842'),
            '21E111992N' => array('Account' => '019405856749'),
            '21E111993N' => array('Account' => '017776640106'),
            '21E112071N' => array('Account' => '014084562332'),
            '21E112085N' => array('Account' => '017565139094'),
            '21E112091N' => array('Account' => '017716555368'),
            '21E112092N' => array('Account' => '019188744553'),
            '21E112095N' => array('Account' => '017032185839'),
            '21E112096N' => array('Account' => '017086603086'),
            '21E112098N' => array('Account' => '017173571233'),
            '21E112099N' => array('Account' => '019501650685'),
            '21E112101N' => array('Account' => '017011487032'),
            '21E112108N' => array('Account' => '019476085783'),
            '21E112112N' => array('Account' => '013199803318'),
            '21E112115N' => array('Account' => '019364076294'),
            '21E112123N' => array('Account' => '019486801551'),
            '21E112127N' => array('Account' => '019237225354'),
            '21E112134N' => array('Account' => '017137840757'),
            '21E112137N' => array('Account' => '017579660591'),
            '21E112139N' => array('Account' => '016213068001'),
            '21E112142N' => array('Account' => '017975450280'),
            '21E112314N' => array('Account' => '019427583169'),
            '21E112331N' => array('Account' => '019067415079'),
            '21E112332N' => array('Account' => '019879290184'),
            '21E112333N' => array('Account' => '017725046963'),
            '21E501453O' => array('Account' => '018756005677'),
            '21E501454O' => array('Account' => '018415691644'),
            '21E501455O' => array('Account' => '017223310820'),
            '21E501456O' => array('Account' => '019179346532'),
            '21E501457O' => array('Account' => '016405839874'),
            '21E501458O' => array('Account' => '019679395633'),
            '21E501459O' => array('Account' => '015167471951'),
            '21E501460O' => array('Account' => '017666435966'),
            '21E501461O' => array('Account' => '017803749105'),
            '21E501462O' => array('Account' => '019525342388'),
            '21E501463O' => array('Account' => '017867731954'),
            '21E501464O' => array('Account' => '018903692535'),
            '21E501465O' => array('Account' => '016358170175'),
            '21E501466O' => array('Account' => '017180209602'),
            '21E501467O' => array('Account' => '019112074324'),
            '21E501469O' => array('Account' => '017166113949'),
            '21E501470O' => array('Account' => '017433208686'),
            '21E501471O' => array('Account' => '018784620439'),
            '21E501472O' => array('Account' => '017040404530'),
            '21E501474O' => array('Account' => '018458807671'),
            '21E501488O' => array('Account' => '019562907585'),
            '21E501491O' => array('Account' => '017256151519'),
            '21E501492O' => array('Account' => '017319929393'),
            '21E501494O' => array('Account' => '016886563442'),
            '21E501501O' => array('Account' => '019591024613'),
            '21E501503O' => array('Account' => '018883767162'),
            '21E501504O' => array('Account' => '017685937574'),
            '21E501505O' => array('Account' => '017759117620'),
            '21E501506O' => array('Account' => '017811020135'),
            '21E501526O' => array('Account' => '019980661460'),
            '21E700703P' => array('Account' => '017320958655'),
            '21E700705P' => array('Account' => '017647517405'),
            '21E700706P' => array('Account' => '017286496745'),
            '21E700707P' => array('Account' => '019923398131'),
            '21E700708P' => array('Account' => '019268891868'),
            '21E700709P' => array('Account' => '017314618428'),
            '21E700710P' => array('Account' => '017093798010'),
            '21E111698N' => array('Account' => '019140110997'),
            '21E111750N' => array('Account' => '018289257094'),
            '21E111754N' => array('Account' => '017933468722'),
            '21E111758N' => array('Account' => '017721274269'),
            '21E111778N' => array('Account' => '017052490555')
        );     
        
        $emp = DB::table('hr_as_basic_info as b')
                ->select('b.as_id','b.associate_id','ben.ben_current_salary','b.as_oracle_code')
                ->leftJoin('hr_benefits as ben','b.associate_id','ben.ben_as_id')
                ->whereIn('b.as_unit_id', [1,4,5])
                ->whereIn('b.associate_id', array_keys($data))
                ->get()->keyBy('associate_id');
        $dp = [];
        foreach($data as $key => $d){
            //$key = isset($emp[$key])?$key:'A'.$key;
            if(isset($emp[$key])){
                
            DB::table('hr_benefits')
                ->where('ben_as_id', $key)
                ->update([
                    'ben_bank_amount' => $emp[$key]->ben_current_salary,
                    'ben_cash_amount' => 0,
                    'bank_name' => 'rocket',
                    'bank_no' => $d['Account']
                  ]);
                  
           $queue = (new ProcessUnitWiseSalary('hr_attendance_mbm', '05', 2021, $emp[$key]->as_id, 31))
                            ->onQueue('salarygenerate')
                            ->delay(Carbon::now()->addSeconds(2));
                            dispatch($queue);
            }else{
                $dp[$key] = $d['Account'];
            }
        }
        return (new FastExcel(collect($dp)))->download('Rocket.xlsx');
    }
    
    public function addSalary()
    {
        $emp = DB::table('hr_as_basic_info')
                ->where('as_unit_id', 3)
                ->where('as_location',9)
                ->pluck('associate_id', 'as_oracle_code');

        $ben = DB::table('hr_benefits')
                ->whereIn('ben_as_id', $emp)
                ->get()
                ->keyBy('ben_as_id');
        $data = [];


        $up = []; $ins = [];

        foreach ($data as $key => $val) {

            if(isset($emp[$key])){
                $ass = $emp[$key];
                // check salary
                $up['ben_joining_salary'] = $val['salary'];
                $up['ben_current_salary'] = $val['salary'];
                $up['ben_basic'] = ceil(($val['salary']-1850)/1.5);
                $up['ben_house_rent'] = $val['salary'] -1850 - $up['ben_basic'];

                // bank 
              /*  if($val['dbbl'] != '#N/A'){
                    $up['ben_bank_amount'] = $val['bank'];
                    $up['ben_cash_amount'] = $val['salary'] - $val['bank'] ;
                    $up['ben_tds_amount'] = $val['tds'];
                    $up['bank_name'] = 'dbbl';
                    $up['bank_no'] = $val['dbbl'];

                }else if($val['rocket'] != '#N/A'){
                // rocket
                    $up['ben_bank_amount'] = $val['salary'];
                    $up['ben_cash_amount'] = 0 ;
                    $up['bank_name'] = 'rocket';
                    $up['bank_no'] = $val['rocket'];
                }else{*/
                // cash
                    $up['ben_bank_amount'] = 0;
                    $up['ben_cash_amount'] = $val['salary'] ;

               /* }*/


                if(isset($ben[$ass])){
                    DB::table('hr_benefits')->where('ben_as_id', $ass)->update($up);
                }else{
                    $ins[$ass]['ben_as_id'] = $ass;
                    $ins[$ass] = $up;
                    $ins[$ass]['ben_medical'] = 600;
                    $ins[$ass]['ben_transport'] = 350;
                    $ins[$ass]['ben_food'] = 900;
                    $ins[$ass]['ben_status'] = 1;
                    $ins[$ass]['ben_as_id'] = $ass;
                }
            }
        }
        
        DB::table('hr_benefits')->insert($ins);
    }



    
    public function gross2pay()
    {

        $date = '2021-07-20';
        $month =  date('m', strtotime($date));
        $year  = date('Y', strtotime($date));
        $gr = 2;
        $day_count = cal_days_in_month(CAL_GREGORIAN,$month,$year);
        
        $ex = DB::table('hr_salary_adjust_details as d')
                    ->select(DB::raw('concat(m.associate_id,d.date) as d'), 'd.amount')
                    ->leftJoin('hr_salary_adjust_master as m', 'm.id','d.salary_adjust_master_id')
                    ->where('m.month', date('n', strtotime($date)))
                    ->where('d.type', 2)
                    ->get()
                    ->pluck('amount','d');
        
        
        $data = DB::table('hr_attendance_mbm as a')
                 ->select(
                    'b.as_id','b.associate_id','b.as_unit_id', 
                    DB::raw('ben.ben_current_salary/'.$day_count.' as gs')
                )
                 ->leftJoin('hr_as_basic_info as b', 'b.as_id', 'a.as_id')
                 //->leftJoin('holiday_roaster as h', 'h.as_id', 'b.associate_id')
                 ->leftJoin('hr_benefits as ben', 'ben.ben_as_id', 'b.associate_id')
                 //->whereIn('b.associate_id',['19C101174N'])
                 ->where('b.as_subsection_id',108)
                 //->where('h.remarks','OT')
                 //->where('b.as_ot',1)
                 //->where('b.shift_roaster_status', 0)
                 //->where('b.as_doj','>','2021-05-17')
                 ->whereIn('b.as_unit_id',[1,4,5])
                 ->where('a.in_date', $date)
                 //->where('h.date', $date)
                 ->get();
                 
                 
                 
        //return count($data); 
        $chk = [];
        foreach($data as $d){
            $tableName = get_att_table($d->as_unit_id);
            
            if(isset($ex[$d->associate_id.$date])){
                
            }else{
               $chk[] =  $d->associate_id.$date;
            
                $master = SalaryAdjustMaster::firstOrNew([
                    'associate_id' => $d->associate_id,
                    'month' => $month,
                    'year' => $year
                ]);
                $master->save();

                $detail = new SalaryAdjustDetails();
                $detail->salary_adjust_master_id = $master->id;
                $detail->date                    = $date;
                $detail->amount                  = round($d->gs * $gr,2);
                $detail->type                    = 2;
                $detail->comment                 = '';
                $detail->save();
                
                $queue = (new ProcessUnitWiseSalary($tableName, $month, $year, $d->as_id, $day_count))
                    ->onQueue('salarygenerate')
                    ->delay(Carbon::now()->addSeconds(2));
                    dispatch($queue);
            }
        }
        
        return $chk;
        
    }
    
    public function giveRoaster()
    {
        $data = [];

        $emp = DB::table('hr_as_basic_info')
                ->whereIn('as_oracle_code', array_keys($data))
                ->where('as_unit_id', 8)
                ->pluck('as_oracle_code','as_id');

        foreach ($emp as $key => $v) {
            $ins[] = [
                'as_id' => $key,
                'day' => ucfirst(strtolower($data[$v]['ROSTER']))
            ];
        }
        DB::table('hr_roaster_holiday')
            ->insert($ins);

        return $emp;

    }
    
    public function makeAllDayHoliday()
    {
        return [];
        $first_day = '2021-07-31';
        $last_day  = '2021-07-31';
        
        $month = date('m', strtotime($first_day));
        
        /*$emp = DB::table('hr_as_basic_info as b')
                ->where('b.as_unit_id', 8)
                ->where('as_shift_id','!=','Night')
                ->where('as_status', 1)
                ->get();*/
                
        $emp = ['18D700098P',
'17G700100P',
'18E700111P',
'18G700113P',
'17L700114P',
'18B700125P',
'16E700131P',
'16E700133P',
'16D700137P',
'16D700142P',
'16L700143P',
'16D700144P',
'16C700145P',
'15L700147P',
'16D700148P',
'16L700152P',
'16F700154P',
'16C700155P',
'15L700157P',
'16F700159P',
'16E700160P',
'18M700171P',
'18J700172P',
'19C700176P',
'19E700179P',
'17L700185P',
'17E700195P',
'16E065035K',
'16K065037K',
'17A065038K',
'17B065042K',
'17A000090A',
'12D000095A',
'09G000097A',
'17A000098A',
'17G000099A',
'18J101385N',
'17D101387N',
'16M101392N',
'16G101393N',
'16D101394N',
'16D101395N',
'16K101396N',
'16D101398N',
'16L101401N',
'15M101403N',
'18A500200O',
'16D101408N',
'16A101409N',
'17L500204O',
'17L500205O',
'18B500206O',
'16B500211O',
'18B500212O',
'18G500213O',
'18J500214O',
'18J500217O',
'18J500219O',
'16K500220O',
'18J500221O',
'18J500223O',
'16D500226O',
'16D500227O',
'16L500228O',
'15K101410N',
'16G500237O',
'18B101412N',
'16E500240O',
'17C101419N',
'17K101422N',
'15K101439N',
'17M101444N',
'16A101451N',
'15K101453N',
'16B101458N',
'16A101460N',
'16A101464N',
'15K101465N',
'16H101466N',
'17H075018L',
'16H075020L',
'16E075022L',
'15J075024L',
'19E101479N',
'17B101482N',
'17M101484N',
'19B101485N',
'17M101489N',
'19B101491N',
'17E101495N',
'19E101501N',
'18D101502N',
'18A101512N',
'16E101513N',
'18E101520N',
'16L101521N',
'16K101524N',
'16L101526N',
'18E101537N',
'19G700198P',
'18D101541N',
'17L101542N',
'19D700209P',
'19B700217P',
'17L700221P',
'18C700224P',
'17J700230P',
'16L700231P',
'16G700233P',
'16L700235P',
'16L700236P',
'16D700237P',
'16E700240P',
'15M700245P',
'16C700247P',
'16F700248P',
'16G700253P',
'16L700257P',
'19B700265P',
'19D700266P',
'18D700298P',
'19E700304P',
'17G700312P',
'17L700315P',
'19D700327P',
'19F700328P',
'17G700333P',
'18J700336P',
'18E065045K',
'18J700342P',
'16C065046K',
'19A000105A',
'18A065057K',
'18E065060K',
'17H065062K',
'18G000117A',
'17D065071K',
'16K065073K',
'16D000123A',
'18G065076K',
'21B700419P',
'21B000515A',
'21B109462N',
'21B000519A',
'21B700426P',
'21B700427P',
'21B700435P',
'21B109473N',
'21B700441P',
'21B109474N',
'21B700445P',
'21B109475N',
'21A109481N',
'21A700463P',
'21B700468P',
'21A700469P',
'19M700470P',
'21A109485N',
'21A700473P',
'20K075137L',
'21A501183O',
'20K109491N',
'20K700476P',
'20K700478P',
'19K109495N',
'20K700480P',
'19K700482P',
'20K700483P',
'20K700486P',
'21A501184O',
'21B700490P',
'21A700494P',
'20K700497P',
'21A700498P',
'21B700500P',
'21B700502P',
'21B109499N',
'21B109501N',
'20K700509P',
'20K109504N',
'19L109506N',
'20K109508N',
'20M065186K',
'20K000530A',
'19K700515P',
'21A109510N',
'20L109512N',
'20L700534P',
'20L700535P',
'20L700536P',
'20L700537P',
'20L700538P',
'21B109515N',
'20M501190O',
'20L000534A',
'21A000535A',
'20L700551P',
'20L700553P',
'19L700554P',
'19L700555P',
'20L109520N',
'21A700556P',
'20L700560P',
'20L000538A',
'20L700562P',
'20M109524N',
'20L109526N',
'20L700567P',
'20L109530N',
'20L700568P',
'19M700572P',
'19L700573P',
'20L501191O',
'20L700577P',
'20M700581P',
'20M501192O',
'20M700588P',
'20M700589P',
'20M109534N',
'20M109535N',
'20M000539A',
'21A700592P',
'19M700600P',
'19M700602P',
'19M700603P',
'19M700604P',
'20K700612P',
'20K700613P',
'21B700620P',
'21B700621P',
'21B700622P',
'21B700623P',
'21B700627P',
'21B700629P',
'21C700635P',
'21C700642P',
'21C700644P',
'21C700645P',
'21C700646P',
'21C700647P',
'21C700648P',
'21C110606N',
'21C700653P',
'21C700654P',
'21C700655P',
'21C700665P',
'21C501322O',
'21C700673P',
'21C501323O',
'21C700676P',
'21C700678P',
'21F700679P',
'21C110684N',
'21C700685P',
'21C700686P',
'21C110943N',
'21C110952N',
'21C111131N',
'21D501445O',
'21D111527N',
'21D111528N',
'21D111550N',
'21D111613N',
'21E112278N',
'21E112284N',
'21E112285N',
'21E112287N',
'21E112289N',
'21E112290N',
'21E112294N',
'21E112299N',
'97E112304N',
'21E112316N',
'21E065198K',
'21E112330N',
'21F112475N',
'21F112477N',
'21F112479N',
'21F112483N',
'21F112484N',
'21F112485N',
'21F112486N',
'21F112501N',
'21F112590N',
'21F112592N',
'21F112593N',
'21F112608N',
'21F112663N',
'21F112664N',
'21F112665N',
'21F065200K',
'21F000597A',
'21F112689N',
'21F112890N',
'21F112891N',
'21F112893N',
'21F112894N',
'21F112895N',
'21F112896N',
'21F112897N',
'21F113005N',
'21F113024N',
'21F065210K',
'21F113026N',
'21F113027N',
'21F113030N',
'21F113031N',
'21F501742O',
'21F113475N',
'21F113476N',
'21F113478N',
'21F065217K',
'21F065218K',
'21F113479N',
'21F113480N',
'21F113514N',
'21F065219K',
'21F113515N',
'21F113530N',
'21F113532N',
'21F113534N',
'21F113544N',
'21F113548N',
'21F113549N',
'21F113550N',
'21F113553N',
'21F113555N',
'21F113564N',
'21F113565N',
'21F113566N',
'21F113568N',
'21F113569N',
'21F000616A',
'21F113572N',
'21F113573N',
'21F113574N',
'21F113600N',
'21F113669N',
'21F113675N',
'21F000623A',
'18B000193A',
'21F113547N',
'21B113477N',
'21G113834N',
'21G065230K',
'21G065231K',
'21G113832N',
'21G113835N',
'21G113827N',
'21G113825N',
'21G113833N',
'21G113831N',
'21G113828N',
'21G113829N'
];
        $emp =  DB::table('hr_as_basic_info as b')
                ->where('b.as_unit_id', 8)
                ->whereNotIn('associate_id',$emp)
                ->where('as_status', 1)
                ->pluck('associate_id')->toArray();
                return $emp;
                
        $exists = DB::table('holiday_roaster')
            ->select(
                DB::raw("CONCAT(date,as_id) AS pp"),
                'remarks'
            )
            ->where('month', $month)
            ->where('year', date('Y'))
            ->get()
            ->keyBy('pp');
        
        
            
        
        $dates = [];
        $date = $first_day;
        while($date <= $last_day){
            $dates[] = $date;
            
            $ins = [];
            foreach ($emp as $k1 => $h) {
                if(!isset($exists[$date.$h])){

                    $ins[$date.$h] = array(
                        'year'  => date('Y'),
                        'month' => $month,
                        'as_id' => $h,
                        'date'  =>  $date,
                        'remarks'   => 'Holiday',
                        'comment' => 'Special Leave',
                        'status' => 1
                    );
                    
                    DB::table('hr_absent')->where('associate_id',$h)->where('date', $date)->delete();
                }
                   
            }
            //return $ins;
            DB::table('holiday_roaster')->insertOrIgnore($ins);
            
            $date = \Carbon\Carbon::parse($date)->addDay()->toDateString();
        }
        
        return count($ins);
        
    }
    
    public function makeHoliday()
    {
        $first_day = date('Y-07-31');
        $day_count = 31;
        $date_by_day = [];
        for ($i = 31; $i <= $day_count; $i++) {
            $date = date('Y/07').'/'.$i;
            
            $date = date('Y-m-d', strtotime($date));
            $day = date('D', strtotime($date));
            $date_by_day[$day][] = $date;
            //$date_by_day[] = $date;
        }
        
        
        
        $users = DB::table('hr_as_basic_info')
                    ->where('as_unit_id', 8)
                    ->where('as_doj','>=','2021-06-01')
                    ->pluck('associate_id')->toArray();
        /*DB::table('holiday_roaster')
                ->where('month',04)
                ->whereIn('as_id', $users)
                ->delete();*/

           
        $holiday = DB::table('hr_roaster_holiday as r')
            ->select('r.*','b.associate_id')
            ->where('b.shift_roaster_status', 1)
            ->whereIn('b.as_unit_id', [8])
            ->leftJoin('hr_as_basic_info as b','b.as_id','r.as_id')
            ->get();



        $holidays = collect($holiday)
                        ->groupBy('day');
       
                        
                        
        

        $exists = DB::table('holiday_roaster')
            ->select(
                DB::raw("CONCAT(date,as_id) AS pp"),
                'remarks'
            )
            ->where('month', '07')
            ->where('year', date('Y'))
            ->get()
            ->keyBy('pp');

        foreach ($holidays as $key => $emp) {
            $ins = [];
            foreach ($emp as $k1 => $h) {
                if(isset($date_by_day[$key])){ 
                    
                    foreach ($date_by_day[$key] as $k => $v) {
                        
                        if(!isset($exists[$v.$h->associate_id])){

                            $ins[$v.$h->associate_id] = array(
                                'year'  => date('Y'),
                                'month' => '07',
                                'as_id' => $h->associate_id,
                                'date'  =>  $v,
                                'remarks'   => 'Holiday',
                                'status' => 1
                            );
                            
                            DB::table('hr_absent')->where('associate_id',$h->associate_id)->where('date', $v)->delete();
                        }
                    }
                }
            }
            DB::table('holiday_roaster')->insertOrIgnore($ins);
        }

        return 'done';
    }
    
    public function rfidpx(){
        
            $data = [];
            $errors = [];
            foreach($data as $k => $v){
                try{
                DB::table('hr_as_basic_info')
                    ->where('as_unit_id', 8)
                    ->where('as_oracle_sl', $k)
                    ->update(['as_rfid_code' =>  $v['rf']]);
                    
                }catch (\Exception $e) {
                  $errors[] = $v['rf'].$e->getMessage();
        
              }
            }
            
            return $errors;
    
}

public function setIncrementMonth()
{
        $data = DB::table('hr_as_basic_info')
            ->select('associate_id','as_doj','as_emp_type_id')
            ->get();

        $insert = [];

        foreach ($data as $key => $v) {
            if($v->as_doj){
                if($v->as_emp_type_id == 3 && $v->as_doj < '2018-12-01'){
                    $insert[$v->associate_id] = array(
                        'associate_id' => $v->associate_id,
                        'month' => 'Dec',
                        'remarks' => 'G'
                    );
                }else{
                    $insert[$v->associate_id] = array(
                        'associate_id' => $v->associate_id,
                        'month' => date('M', strtotime($v->as_doj)),
                        'remarks' => null
                    );
                }
            }
        }

        $d = array_chunk($insert, 300);

        foreach ($d as $key => $in) {
            DB::table('hr_increment_month')
                    ->insertOrIgnore($in);
        }

        return count($d);
    }
    
    public function updateDept()
    {
        $data = [];

        $sub = subSection_by_id();

        foreach ($data as $key => $v) {
            if(isset($sub[$v['sub_section_id']])){
            $ss = $sub[$v['sub_section_id']];
            DB::table('hr_as_basic_info')
                ->where('as_unit_id', 8)
                ->where('associate_id', $key)
                ->update([
                    'as_subsection_id' => $v['sub_section_id'],
                    'as_section_id' => $ss['hr_subsec_section_id'],
                    'as_department_id' => $ss['hr_subsec_department_id'],
                    'as_area_id' => $ss['hr_subsec_area_id']
                ]);
            }
        }

        return 'done';
    }
    
    public function checkDuplicate()
    {
        $p = [];
        $dt = DB::table('holiday_roaster as h')
            ->select('h.date','b.as_id','b.associate_id')
            ->leftJoin('hr_as_basic_info as b','b.associate_id','h.as_id')
            ->where('h.date','>=','2021-03-01')
            ->where('h.date','<=','2021-03-31')
            ->where('h.remarks', 'Holiday')
            ->whereIn('b.as_unit_id',[1,4,5])
            ->get();
            
        foreach($dt as $key => $d){
            /*$a = DB::table('hr_attendance_mbm')
                ->where('in_date', $d->date)
                ->where('as_id', $d->as_id)
                ->first();*/
                
            $a = DB::table('hr_absent')
                ->where('date',$d->date)
                ->where('associate_id', $d->associate_id)
                ->first();
            if($a){
                $p[] = $a ;
            }
        }
            
        return $p;
            
            
    }
    
    public function removefriday()
    {
        $dt = '2021-03-26';
        $data = DB::table('hr_shift_roaster')
            ->where('shift_roaster_month','03')
            ->where('day_26','Friday Day')
            ->pluck('shift_roaster_user_id')->toArray();

        $att = DB::table('hr_att_special')
                ->where('in_date', $dt)
                ->whereIn('as_id',$data)
                ->delete();
    }
    
    public function findFriday()
    {
        $dt = '2021-03-26';
        $data = DB::table('hr_shift_roaster as h')
            ->select('b.*')
            ->leftJoin('hr_as_basic_info as b','b.as_id','h.shift_roaster_user_id')
            ->where('h.shift_roaster_month','03')
            ->where('h.day_26','Friday Night')
            ->get()
            ->keyBy('as_id');

        $as = collect($data)->pluck('as_id')->toArray();


        $att = DB::table('hr_attendance_history')
                ->where('att_date', $dt)
                ->whereIn('as_id',$as)
                ->where('unit',8)
                ->get();

        $shift = DB::table('hr_shift')
                        ->where('hr_shift_name', 'Friday OT')
                        ->where('hr_shift_unit_id', 8)
                        ->where('ot_status', 1)
                        ->orderBy('hr_shift_id','DESC')
                        ->first();

        foreach ($att as $key => $value) {
            $this->extractSpecialOT($dt, $value->raw_data, $data[$value->as_id], $shift);
        }
        
        return 'done';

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
        $out_time_end   = $out_time->copy()->addHours(4);

       

        if($time > $in_time_begin && $time < $out_time_end ){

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
                if($dt){

                    DB::table('hr_att_special')
                        ->where('id',$last_punch->id)
                        ->where('as_id',$emp->as_id)
                        ->update($dt);
                }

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
    
    public function floorUpdate()
    {
        $data = [];

        foreach ($data as $key => $v) {
            DB::table('hr_as_basic_info')
                ->where('associate_id',$key)
                ->update(['as_floor_id' => $v['fl']]);
        }
    }
    
    public function reflectArear()
    {
        return '';
        $data = DB::table('hr_increment as i')
            ->select('i.*','b.as_id','b.as_unit_id')
            ->leftJoin('hr_as_basic_info as b','b.associate_id','i.associate_id')
            ->where('i.created_at', '>', '2021-04-20')
            ->where('i.effective_date', '>', '2020-12-31')
            ->where('i.effective_date', '<', '2021-04-01')
            ->get();
            
        $k = [];
        
        foreach($data as $key => $d){
            $arearMonths = 4 - date('n', strtotime($d->effective_date));

            $k[$d->associate_id] = $arearMonths;

           if($arearMonths > 0){
                $master = SalaryAdjustMaster::firstOrNew([
                    'associate_id' => $d->associate_id,
                    'month' => '04',
                    'year' => date('Y')
                ]);
                $master->save();
    
                $detail = new SalaryAdjustDetails();
                $detail->salary_adjust_master_id = $master->id;
                $detail->date                    = '2021-04-26';
                $detail->amount                  = ($d->increment_amount * $arearMonths);
                $detail->type                    = 3;
                $detail->save();
           }
           $tablename = get_att_table($d->as_unit_id);
           $queue = (new ProcessUnitWiseSalary($tablename, '04', 2021, $d->as_id, 30))
                            ->onQueue('salarygenerate')
                            ->delay(Carbon::now()->addSeconds(2));
                            dispatch($queue);
            
            
        }
        return $k;

    }

}
