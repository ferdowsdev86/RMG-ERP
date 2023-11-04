<?php

namespace App\Http\Controllers;

use App\Helpers\Attendance2;
use App\Http\Controllers\Controller;
use App\Models\Conversation;
use App\Models\Employee;
use App\Models\Hr\AdvaneInfo;
use App\Models\Hr\Attendace;
use App\Models\Hr\AttendaceManual;
use App\Models\Hr\Event;
use App\Models\Hr\Leave;
use App\Models\Hr\Ot;
use App\Models\Hr\ShiftRoaster;
use App\Models\Hr\TrainingAssign;
use App\Models\Hr\Unit;
use App\User;
use App\UserLog;
use DB, ACL,stdClass, PDF, Auth, Calendar;
use DateInterval;
use DatePeriod;
use DateTime;
use Illuminate\Http\Request;


class UserDashboardController extends Controller
{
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

    public function userAttendance($info){

            $tableName    = $this->getTableName($info->as_unit_id);

            $firstDay = new \DateTime('first day of this month');
            $lastDay = new \DateTime(date('Y-m-d'));
            
            $interval = DateInterval::createFromDateString('1 day');
            $period = new DatePeriod($firstDay, $interval, $lastDay);

            $chartdata=[];
            $present=0;$absent=0;$leavecount=0;$late=0; $intime=0;
            foreach ($period as $dt) {
                    $daystart=$dt->format("Y-m-d")." 00:00:00";
                    $dayend=$dt->format("Y-m-d")." 23:59:59";

                    $attendence  = DB::table($tableName)->where('as_id',$info->as_id)
                                   ->whereBetween('in_time',[$daystart,$dayend])
                                   ->first();
                    if($attendence){
                        if($attendence->late_status==1){
                            $late++;
                        }else{
                            $intime++;
                        }
                        $present++;
                    }else{
                        $holiday=DB::table('hr_yearly_holiday_planner')
                                 ->where([
                                    'hr_yhp_dates_of_holidays' => $dt->format("Y-m-d"),
                                    'hr_yhp_unit' => 3
                                    ])
                                ->first();
                            if(!$holiday){
                                $leave = DB::table('hr_leave')
                                        ->where('leave_ass_id', $info->associate_id)
                                        ->where('leave_from','<=', $dt->format("Y-m-d"))
                                        ->where('leave_to','>=', $dt->format("Y-m-d"))
                                        ->where('leave_status','1')
                                        ->first();

                                if($leave){ 
                                    $leavecount++;    
                                }else{
                                    $absent++;                                       
                                }                                                    
                            }                                                
                    }
            }

            $chartdata=[
                'absent' => $absent,
                'present' => $present,
                'leave' => $leavecount,
                'intime' => $intime,
                'late' => $late
            ];

        return $chartdata;
    }

    public function index()
    {
        try {
            $associate_id = Auth::user()->associate_id;

            $info=Employee::where('associate_id',$associate_id)->first();

            $hr_events= Event::where('hr_as_id', $associate_id)->get();

            $conversations=Conversation::where('receiver',$associate_id)
                        ->orWhere('sender',$associate_id)
                        //->orderBy('created_at','DESC')
                        ->take(10)
                        ->get();

            $logs=UserLog::where('log_as_id',$associate_id)->orderBy('updated_at','DESC')->get();

            $roaster=ShiftRoaster::where([
                        'shift_roaster_associate_id' => $associate_id,
                        'shift_roaster_year' => date('Y'),
                        'shift_roaster_month' => date('n'),
                        'status' =>1
                        ])->first();

            $leaves=Leave::where('leave_ass_id', $associate_id)
                    ->orderBy('id', 'DESC')
                    ->take(5)
                    ->get();

            $training=DB::table("hr_training_assign AS a")
                    ->where('a.tr_as_ass_id', $associate_id)
                    ->leftJoin("hr_training AS b", "b.tr_id", "=", "a.tr_as_tr_id")
                    ->leftJoin("hr_training_names AS c", "c.hr_tr_name_id", "=", "b.tr_as_tr_id")
                    ->orderBy("b.tr_start_date", "DESC")
                    ->get();


            
            $chartdata=$this->userAttendance($info);
            

            return view('user_dashboard', compact('hr_events','chartdata','info','roaster','leaves','training','logs','conversations'));
        } catch (\Exception $e) {
            return $e;
        }

    }

    public function eventSettings(Request $request){
        $associate_id = Auth::user()->associate_id;
        if(isset($request->event_title)&&isset($request->event_start)&&isset($request->event_end)){
            if(isset($request->id)){
                $hr_event = Event::find($request->id);
                $hr_event->update($request->all());
            }else{
                $hr_event= new Event;
                $hr_event->event_title = $request->event_title;
                $hr_event->event_start = $request->event_start;
                $hr_event->event_end = $request->event_end;
                $hr_event->hr_as_id = $associate_id;
                $hr_event->save();

                $hr_event = Event::find($hr_event->id);
            }
            return response()->json(['hr_event' => $hr_event]);
        }else{
            return '';
        }
        
    }

    public function sendMessage(Request $request){

            $conversation= new Conversation;

            $conversation->sender = $request->sender;
            $conversation->receiver = $request->receiver;
            $conversation->message = $request->message;
            $conversation->save();

            $associate_id = Auth::user()->associate_id;
            $info=Employee::where('associate_id',$associate_id)->first();

            $conversations=Conversation::where('receiver',$associate_id)
                        ->orWhere('sender',$associate_id)
                        //->orderBy('created_at','DESC')
                        ->take(10)
                        ->get();

            

            return view('conversation', compact('conversations','info'))->render();


            
    }

    public function deleteMessage(Request $request){

            $conversation= Conversation::find($request->id)->delete();
            $associate_id = Auth::user()->associate_id;
            $info=Employee::where('associate_id',$associate_id)->first();

            $conversations=Conversation::where('receiver',$associate_id)
                        ->orWhere('sender',$associate_id)
                        ->orderBy('created_at','DESC')
                        ->take(5)
                        ->get();      
                             
            return view('conversation', compact('conversations','info'))->render();

            
    }

    public function userSearch(Request $request)
    {
      
     //dd(auth()->user()->management_permissions());

        $data = []; 
        if($request->has('keyword'))
        {
            $search = $request->keyword;
            $data = User::select("associate_id", DB::raw('CONCAT_WS(" - ", associate_id, name) AS user_name'))
                ->where(function($q) use($search) {
                    $q->where("associate_id", "LIKE" , "%{$search}%");
                    $q->orWhere("name", "LIKE" , "%{$search}%");
                })
                ->get();
        }

        return response()->json($data);
    }

    public function conversations(){
        $associate_id = Auth::user()->associate_id;
        $info=Employee::where('associate_id',$associate_id)->first();

        $conversations=Conversation::where('receiver',$associate_id)
                        ->orWhere('sender',$associate_id)
                        ->orderBy('created_at','DESC')
                        ->take(5)
                        ->get();

        return view('conversation', compact('conversations','info'))->render();

    }

    public function getEmployee(Request $request)
    {
        try {
            $associateId = $request->associate;
            $employee = Employee::where('associate_id', $associateId)->first();
            $unit = Unit::orderBy('hr_unit_name','DESC')->get()->keyBy('hr_unit_id')->toArray();
            $view = view('common.employee-basic', compact('employee', 'unit'))->render();
            return $view;
        } catch (\Exception $e) {
            return 'error';
        }
    }
    
    public function notifyRead(Request $request)
    {
        DB::table('notifications')->where('id', $request->id)->update(['read_at'=>date('Y-m-d H:i:s')]);
    }

    public function scanQr(Request $request)
    {
        $data['type'] = 'text-danger';
        try {
            $user = User::where('associate_id', $request->associate)->first();
            if($user != null){
                // check line
                $line = line_by_id()[$request->associate]??'';
                if($line != '' && $line['opr_id'] != ''){
                    Auth::login($user);
                    if(auth()->user()){
                        $data['type'] = 'text-success';
                        $data['url'] = url('/');
                        $data['message'] = 'Login Successfully';
                        return response()->json($data);
                    }
                }
                
            }
            $data['message'] = 'Invalid user!';
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }
}
