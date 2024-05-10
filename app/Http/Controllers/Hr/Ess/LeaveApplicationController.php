<?php

namespace App\Http\Controllers\Hr\Ess;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\Hr\Leave;
use App\Repository\Hr\LeaveRepository;
use Carbon\Carbon;
use Auth, DB, Validator, ACL,DateTime, DatePeriod, DateInterval, stdClass;
use Illuminate\Http\Request;

class LeaveApplicationController extends Controller
{
    protected $leaveRepository;

    public function __construct(LeaveRepository $leaveRepository)
    {
        $this->leaveRepository = $leaveRepository;
    }

	public function showForm()
    {
        $data['type'] = [
            'Casual' => 'Casual',
            'Earned' => 'Earned',
            'Sick' => 'Sick',
            'Special' => 'Special'
        ];
        $employee = Employee::select('associate_id', 'as_doj', 'as_id', 'reporting_to')->where('associate_id', auth()->user()->associate_id)->first();
        if($employee == null){
            return back();
        }
        $employee->reporting_type = 'Male';
        if($employee->reporting_to != null){
            $employee->reporting_type = Employee::select('as_gender')->where('associate_id', $employee->reporting_to)->pluck('as_gender')->first()??'Male';
        }
        $cDate = Carbon::parse($employee->as_doj);
        $data['dojCount'] = $cDate->diffInDays();
        $data['employee'] = $employee;
        $data['balance'] = $this->leaveRepository->getLeaveBalance($employee->associate_id, $employee->as_doj);
		return view('hr/ess/leave_application', $data);
	}

	public function saveData(Request $request)
    {
        $validator= Validator::make($request->all(),[
    		'leave_type' => 'required',
    		'leave_from' => 'required|date',
    		'leave_to' => 'max:50',
    		'send_to' => 'required',
            'leave_supporting_file' => 'mimes:docx,doc,pdf,jpg,png,jpeg|max:1024'
		]);
    	
        if ($validator->fails())
        {
            return back()
                ->withInput()
                ->withErrors($validator)
                ->with('error', 'Please fill up all required fields!');
        }
        
        $data = $this->leaveRepository->approvalProcessInitial($request);
        return back()->with($data['type'], $data['msg']);
	}

    public function leaveHistory(Request $request){
        $getLeave = DB::table('hr_leave as l')
            ->select(
                "l.*","f.file",
                DB::raw("
                    CASE
                        WHEN l.leave_status = '0' THEN 'Applied'
                        WHEN l.leave_status = '1' THEN 'Approved'
                        WHEN l.leave_status = '2' THEN 'Declined'
                        WHEN l.leave_status = '3' THEN 'Processing'
                    END AS leave_status_name
                ")
            )
            ->where("l.leave_ass_id", $request->associate_id)
            ->leftJoin("hr_file as f", "f.subject_id", '=' ,"l.id")
            ->orderBy('l.id', 'desc')
            ->get();
        return view('hr.ess.leave_list', compact('getLeave'))->render();
        // return response()->json($history);
    }
    public function getTableName($unit)
    {
        $tableName = "";
       //CEIL
        if($unit == 2){
            $tableName= "hr_attendance_ceil AS a";
        }
        //AQl
        else if($unit == 3){
            $tableName= "hr_attendance_aql AS a";
        }
        // MBM
        else if($unit == 1 || $unit == 4 || $unit == 5 || $unit == 9){
            $tableName= "hr_attendance_mbm AS a";
        }
        //HO
        else if($unit == 6){
            $tableName= "hr_attendance_ho AS a";
        }
        // CEW
        else if($unit == 8){
            $tableName= "hr_attendance_cew AS a";
        }
        else{
            $tableName= "hr_attendance_mbm AS a";
        }
        return $tableName;
    }


    public function associatesLeave(Request $request)
    {
        $info = Employee::select(
                        'as_id',
                        'associate_id',
                        'as_unit_id',
                        'as_gender',
                        'as_name',
                        'as_oracle_code',
                        'as_doj',
                        'as_pic',
                        'as_designation_id',
                        'as_department_id',
                        'as_section_id'
                    )
                    ->where('associate_id', $request->associate_id)
                    ->orWhere('as_oracle_code', $request->associate_id)
                    ->first();

        $leaves = DB::table('hr_leave')
                ->select(
                    DB::raw("
                        YEAR(leave_from) AS year,
                        SUM(CASE WHEN leave_type = 'Casual' THEN DATEDIFF(leave_to, leave_from)+1 END) AS casual,
                        SUM(CASE WHEN leave_type = 'Earned' THEN DATEDIFF(leave_to, leave_from)+1 END) AS earned,
                        SUM(CASE WHEN leave_type = 'Sick' THEN DATEDIFF(leave_to, leave_from)+1 END) AS sick,
                        SUM(CASE WHEN leave_type = 'Special' THEN DATEDIFF(leave_to, leave_from)+1 END) AS special,
                        SUM(DATEDIFF(leave_to, leave_from)+1) AS total
                    ")
                )
                ->where('leave_status', '1')
                ->where(DB::raw("YEAR(leave_from)"), date('Y'))
                ->where("leave_ass_id", $request->associate_id)
                ->first();

        $earned = DB::table('hr_earned_leave')
                    ->where('associate_id', $request->associate_id)
                    ->get()->keyBy('leave_year');
        $remain = 0;
        foreach ($earned as $key => $lv) {
            $remain += ($lv->earned - $lv->enjoyed);
        }
        $earnedLeaves[date('Y')]['remain'] = $remain+$leaves->earned;
        $earnedLeaves[date('Y')]['enjoyed'] = $leaves->earned;
        $earnedLeaves[date('Y')]['earned'] = $remain;

        return view('hr.timeattendance.associates_leave',compact('earnedLeaves','leaves','info'))->render();
    }

    public function leaveCheck(Request $request){

        $associate_id= $request->associate_id;
        $info = Employee::select(
                        'as_id',
                        'associate_id',
                        'as_unit_id',
                        'as_gender'
                    )
                    ->where('associate_id', $request->associate_id)
                    ->first();

        $statement = [];
        $statement['stat'] = "false";
        // Earned Leave Restriction
        if($request->leave_type== "Earned"){

            /*$earned = DB::table('hr_earned_leave')
                        ->select(DB::raw('sum(earned - enjoyed) as l'))
                        ->where('associate_id', $associate_id)
                        ->groupBy('associate_id')->first()->l??0 ;

            $avail = (int) ($earned/2);
            if($avail >= 1){
                $statement['stat'] = "true";
            }else{
                $statement['stat'] = "false";
                $statement['msg'] = 'This employee has  '.$earned.' day(s) of Earned Leave and can take only '.$avail. ' day(s)' ;
            }*/
            $statement['stat'] = "true";
        }
        // Casual Leave Restriction
        if($request->leave_type== "Casual"){
            $leaves = DB::table("hr_leave")
                ->select(
                    DB::raw("
                        SUM(CASE WHEN leave_type = 'Casual' THEN DATEDIFF(leave_to, leave_from)+1 END) AS casual
                    ")
                )
                ->where("leave_ass_id", $request->associate_id)
                ->where("leave_status", "1")
                ->where(function ($q){
                    $q->where(DB::raw("YEAR(leave_from)"), '=', date("Y"));
                })
                ->first();
            if($leaves->casual < 10){
                $statement['stat'] = "true";
                $statement['msg'] = $leaves->casual;
            }else{
                $statement['msg'] = 'This employee has taken 10 day(s) of Casual(10) Leave';
            }
        }
        // Sick Leave Restriction
        if($request->leave_type== "Sick"){
            $leaves = DB::table("hr_leave")
                ->select(
                    DB::raw("
                        SUM(CASE WHEN leave_type = 'Sick' THEN DATEDIFF(leave_to, leave_from)+1 END) AS sick
                    ")
                )
                ->where("leave_ass_id", $request->associate_id)
                ->where("leave_status", "1")
                ->where(function ($q){
                    $q->where(DB::raw("YEAR(leave_from)"), '=', date("Y"));
                })
                ->first();
            if($leaves->sick < 14){
                $statement['stat'] = "true";
                $statement['msg'] = $leaves->sick;
            }else{
                $statement['msg'] = 'This employee has taken 14 day(s) of Sick(14) Leave';
            }
        }

        if($request->leave_type== "Special"){
            $statement['stat'] = "true";
        }
        return $statement;
    }

    public function leaveLeangthCheck(Request $request){

        return emp_remain_leave_check($request);
    }

    public function attendanceCheck(Request $request)
    {
        $associate_id= $request->associate_id;
        $info = Employee::select(
                        'as_id',
                        'associate_id',
                        'as_unit_id',
                        'as_gender'
                    )
                    ->where('associate_id', $request->associate_id)
                    ->first();
        $table = get_att_table($info->as_unit_id).' AS a';

        $from_date   = new \DateTime($request->from_date);
        $to_date     = new \DateTime($request->to_date);
        $to_date->modify("+1 day");
        $interval    = DateInterval::createFromDateString('1 day');
        $period      = new DatePeriod($from_date, $interval, $to_date);

        $statement = [];
        $statement['stat'] = true;
        $statement['msg']  = 'This employee already has attendance at ';
        foreach ($period as $dt) {
            $check = DB::table($table)
                     ->where('a.as_id',$info->as_id)
                     ->where('in_date',$dt->format("Y-m-d"))
                     ->first();
            if($check){
                $statement['stat'] = false;
                $statement['msg'] .= $dt->format("Y-m-d");
            }
        }

        return $statement;

    }

}
