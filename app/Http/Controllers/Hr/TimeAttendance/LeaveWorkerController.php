<?php
namespace App\Http\Controllers\Hr\TimeAttendance;
use App\Helpers\Custom;
use App\Http\Controllers\Controller;
use App\Http\Requests\Hr\LeaveRequest;
use App\Jobs\BuyerManualLeaveApproveProcess;
use App\Jobs\ProcessMonthlySalary;
use App\Jobs\ProcessUnitWiseSalary;
use App\Models\Employee;
use App\Models\Hr\Absent;
use App\Models\Hr\Benefits;
use App\Models\Hr\EarnedLeave;
use App\Models\Hr\Leave;
use App\Models\Hr\LeaveApproval;
use App\Models\Hr\SalaryAdjustDetails;
use App\Models\Hr\SalaryAdjustMaster;
use App\Repository\Hr\AttendanceRepository;
use App\Repository\Hr\LeaveRepository; 
use Auth, Validator, ACL, DB,stdClass,DateTime, DatePeriod, DateInterval;
use Carbon\Carbon;
use Illuminate\Http\Request;


class LeaveWorkerController extends Controller
{
    protected $leaveRepository;

    public function __construct(LeaveRepository $leaveRepository)
    {
        $this->leaveRepository = $leaveRepository;
    }

    public function showForm()
    {
        return view('hr.timeattendance.leave_worker');
    }


    public function getLeaveBalance(Request $request)
    {
        try{

            $employee = Employee::where('associate_id', $request->associate_id)->first();
            $cDate = Carbon::parse($employee->as_doj);
            $dojCount = $cDate->diffInDays();
            $balance  = $this->leaveRepository->getLeaveBalance($request->associate_id, $employee->as_doj);
            $view     = view('hr.timeattendance.leave.leave-balance-employee', compact('employee','balance'))->render();

            return [
                'view' => $view,
                'balance' => $balance,
                'dojCount' => $dojCount
            ];
        }catch(\Exception $e){

        }
    }

    public function yearLeaveBalance(Request $request)
    {
        try{

            $employee = Employee::where('associate_id', $request->associate_id)->first();
            $balance  = $this->leaveRepository->getLeaveBalanceByYear($request->associate_id, date('Y', strtotime($request->date)), $employee->as_doj);
            $view = view('hr.timeattendance.leave.leave-balance-table', compact('employee','balance'))->render();

            return [
                'view' => $view,
                'balance' => $balance
            ];
        }catch(\Exception $e){

        }
    }

    

    public function splitDays(Request $request, AttendanceRepository $att)
    {
        $fromDate = $request->from_date;
        $toDate   = $request->to_date;

        $employee = Employee::where('associate_id', $request->associate_id)->first();

        // get holidays by employee and date range
        $holidays = $att->getHolidays($employee, $fromDate, $toDate);

        // get present date by employee
        $present  = $att->getPresentDateByEmployee(
                        $employee->as_id, $employee->as_unit_id, $fromDate, $toDate
                    );

        $leave    = $this->leaveRepository
                         ->leaveDays($request->associate_id, $fromDate, $toDate)
                         ->pluck('leave_from')
                         ->map(function($q){
                            return $q->toDateString();
                         });

        $leaveDate = displayBetweenTwoDates($fromDate, $toDate);

        
        return view('hr.timeattendance.leave.split-leave-days',compact('holidays','present','leaveDate','leave'))->render();
    }


    public function saveData(LeaveRequest $request)
    {
        return $this->leaveRepository->store($request);    
    }


    # store data
    public function leaveApprove($id, $type)
    {
        DB::beginTransaction();
        try {
            $leave = Leave::findOrFail($id);
            $leave->update([
                'leave_status' => $type,
                'leave_updated_by' => auth()->user()->associate_id,
                'updated_by' => auth()->user()->id
            ]);
            
            if($type == 1){
                // get adjust month
                $yearMonth = date('Y-m', strtotime($leave->leave_to));
                $getEmployee = DB::table('hr_as_basic_info')->select('associate_id', 'as_unit_id')->where('associate_id', $leave->leave_ass_id)->first();
                  // check activity lock/unlock
                $lock['month'] = date('m', strtotime($yearMonth));
                $lock['year'] = date('Y', strtotime($yearMonth));
                $lock['unit_id'] = $getEmployee->as_unit_id;
                $lockActivity = monthly_activity_close($lock);
                if($lockActivity == 1){
                    // check last open month
                    $getMonthYear = $this->getUnitSalaryOpenMonthYear($getEmployee->as_unit_id, date('Y-m-d', strtotime('-1 month')));

                    $checkAbsent = Absent::checkDateRangeEmployeeAbsent($leave->leave_from, $leave->leave_to, $leave->leave_ass_id);
                    $month = date('m', strtotime($getMonthYear));
                    $year = date('Y', strtotime($getMonthYear));
                    if(count($checkAbsent) > 0){
                        foreach ($checkAbsent as $absent) {
                            $getAbsent = Absent::findOrFail($absent->id);
                            $getAbsent->delete();
                        }
                        $getBenefit = DB::table('hr_monthly_salary')->select('basic')->where('as_id', $leave->leave_ass_id)->where('year', $lock['year'])->where('month', $lock['month'])->first();
                        $perDayBasic = $getBenefit->basic / 30;
                        $getSalaryAdjust = SalaryAdjustMaster::getCheckEmployeeIdMonthYearWise($leave->leave_ass_id, $month, $year);
                      
                        if($getSalaryAdjust == null){
                            $mId = SalaryAdjustMaster::insertEmployeeIdMonthYearWise($leave->leave_ass_id, $month, $year); 
                        }else{
                            $mId = $getSalaryAdjust->id;
                        }
                        foreach ($checkAbsent as $absent) {
                            $getData['master_id'] = $mId;
                            $getData['date'] = $absent->date;
                            $getData['amount'] = $perDayBasic;
                            $getData['type'] = 1;
                            $getData['status'] = 1;
                            $getMasterDetails = SalaryAdjustDetails::getCheckEmployeeWiseMasterDetails($getData);
                            if($getMasterDetails == null){
                                SalaryAdjustDetails::insertMasterDetails($getData);
                            }
                          
                        }
                        // leave update
                        $leave->update(['leave_comment' => 'Adjustment for '.date('F, Y', strtotime($getMonthYear))]);
                              
                    }
                }
                
            }
            
            DB::commit();
            toastr()->success("Successfully Done!");
            return back();
        } catch (\Exception $e) {
            DB::rollback();
            $bug = $e->getMessage();
            toastr()->error($bug);
            return back();
        }
    }

    public function getUnitSalaryOpenMonthYear($unitId, $date)
    {
        $lock['month'] = date('m', strtotime($date));
        $lock['year'] = date('Y', strtotime($date));
        $lock['unit_id'] = $unitId;
        $lockActivity = monthly_activity_close($lock);
        if($lockActivity == 0){
            // check last open month
            $newDate = date('Y-m-d', strtotime('-1 month', strtotime($date)));
            $this->getUnitSalaryOpenMonthYear($unitId, $newDate);
        }else{
            return date('Y-m-d', strtotime('+1 month', strtotime($date)));
        }
    }

    public function LeaveStatusCheckAndUpdate(){
        $leave_exists= Leave::where('leave_status', 1)
                            ->where('leave_complete_status', 0)
                            ->whereDate('leave_from', date('Y-m-d'))
                            ->get();
        if(!empty($leave_exists)){

            foreach($leave_exists AS $leave){
                DB::table('hr_leave')
                    ->where('id', $leave->id)
                    ->update([
                        'leave_complete_status' => 1
                        ]);

               // $this->logFileWrite('Leave Status Updated!', $leave->leave_ass_id);

                if($leave->leave_type == "Maternity"){
                    DB::table('hr_as_basic_info')
                        ->where('associate_id', $leave->leave_ass_id)
                        ->update([
                            'as_status' => 6
                            ]);
                }
            }
        }



        $leave_exists= Leave::where('leave_status', 1)
                            ->where('leave_complete_status', 1)
                            ->whereDate('leave_to', date('Y-m-d', strtotime("-1 days")))
                            ->get();

        if(!empty($leave_exists)){

            foreach($leave_exists AS $leave){
                DB::table('hr_leave')
                    ->where('id', $leave->id)
                    ->update([
                        'leave_complete_status' => 2
                        ]);

               // $this->logFileWrite('Leave Status Updated!', $leave->leave_ass_id);

                if($leave->leave_type == "Maternity"){
                    DB::table('hr_as_basic_info')
                        ->where('associate_id', $leave->leave_ass_id)
                        ->update([
                            'as_status' => 1
                            ]);
                }
            }
        }
    }
}
