<?php

namespace App\Http\Controllers\Api;

use App\Complain;
use App\Http\Controllers\Controller;
use App\Models\Employee;
use Illuminate\Http\Request;
use DB;
use App\Models\Hr\Floor;
use App\Repository\Hr\LeaveRepository;
use App\Services\ProductionTracking\DailyLineTargetSetupService;
use Carbon\Carbon;
use DateInterval;
use DatePeriod;
use DateTime;
use App\Models\Hr\Leave;
use App\Repository\Hr\AttendanceRepository;
use App\User;
use Illuminate\Support\Facades\Validator;
use App\Repository\Hr\JobCardRepository;
use App\Notifications\Hr\LeaveApprovalNotification;

class HRController extends Controller
{   
    protected $leaveRepository;
    protected $jobCard;
    public function __construct(LeaveRepository $leaveRepository)
    {
        $this->leaveRepository = $leaveRepository;
        $this->jobCard = new JobCardRepository;
    }
    
    public function lineChange(Request $request) {
        $page = $request->input('page', 1);
        $limit = $request->input('limit', 10);

        $query = DB::table('cuttingedgedb.hr_att_line_device as m')
            ->select('m.id', 'b.as_pic as image', 'b.as_name as name', 'b.as_gender as gender', 'b.as_line_id', 'l.hr_line_name as line', 'm.in_time', 'm.out_time', 'm.updated_by', 'm.in_date')
            ->leftJoin('hr_as_basic_info AS b', 'b.as_id', 'm.as_id')
            ->leftJoin('hr_line AS l', 'l.hr_line_id', '=', 'b.as_line_id')
            ->when(!empty($request->line), function($q) use ($request){
                return $q->where('b.as_line_id', $request->line);
            })
            ->where('m.in_date', $request->date)
            ->where('b.as_unit_id', $request->unit)
            ->whereNull('m.out_time');
    
        $totalCount = $query->count();
    
        $data = $query->skip(($page - 1) * $limit)
            ->take($limit)
            ->get();
    
        $response = [
            'data' => $data,
            'page' => $page,
            'limit' => $limit,
            'total_count' => $totalCount,
        ];
    
        return response()->json($response);
    }

    public function lineChangeUpdate(Request $request) {
        // return response()->json($request->all());
        $requestData = json_decode($request->getContent(), true);
        $allData = $requestData['allData'];
        $date = $requestData['date'];
        foreach ($allData as $data) {
            $dbData = DB::table('cuttingedgedb.hr_att_line_device')->find($data['update_id']);
        
            $update = [
                'updated_by' => auth()->user()->id,
            ];
        
            if ($dbData && $dbData->out_time !== null) {
                $inTime = !empty($dbData->in_time) ? new DateTime($dbData->in_time) : null;
                $outTime = !empty($dbData->out_time) ? new DateTime($dbData->out_time) : null;

                if ($inTime !== null && $outTime !== null && $inTime->format('H:i') === $outTime->format('H:i')) {
                    // Update in_time with the existing date and '08:00:00' as the time
                    $update['in_time'] = $inTime->format('Y-m-d') . ' 08:00:00';
                }
                $update['out_time'] = $data['out_time'];
            } else {
                $update['out_time'] = $data['out_time'];
            }
        
            $result = DB::table('cuttingedgedb.hr_att_line_device')
                ->where('id', $data['update_id'])
                ->update($update);
        }
        if ($result !== false) {
            $output = app()->call('App\Services\ProductionTracking\DailyLineTargetSetupService@updateTargetManPower', [
                'production_date' => $date,
                'unitId' => 1,
            ]);
            if($output == 'done'){
                return response()->json("success");
            }else{
                return response()->json("failed");
            }
        } else {
            return response()->json("failed");
        }        
    }                     
    
    public function leaveApplication() {
        $employee = Employee::where('associate_id', auth()->user()->associate_id)->first();
        $cDate = Carbon::parse($employee->as_doj);
        $data['dojCount'] = $cDate->diffInDays();
        $data['balance']  = $this->leaveRepository->getLeaveBalance(auth()->user()->associate_id, $employee->as_doj); 
        
        $balanceArray = json_decode(json_encode($data['balance']), true); 
        
        $total = [
            'entitled_total' => 0,
            'enjoyed_total' => 0,
            'remaining_total' => 0,
        ];
    
        foreach ($balanceArray as $leaveType => &$leaveData) {
            $leaveData['enjoyed'] = $leaveData['enjoyed'] ?? 0;
    
            if (isset($leaveData['total']) && is_numeric($leaveData['total']) && isset($leaveData['enjoyed']) && is_numeric($leaveData['enjoyed'])) {
                $leaveData['remaining'] = $leaveData['total'] - $leaveData['enjoyed'];
    
                if ($data['dojCount'] < 365 && $leaveType === 'earned') {
                    continue;
                }
    
                $total['entitled_total'] += $leaveData['total'];
                $total['enjoyed_total'] += $leaveData['enjoyed'];
                $total['remaining_total'] += $leaveData['remaining'];
            } else {
                $leaveData['remaining'] = 0;
            }
        }
    
        if (!isset($balanceArray['earned'])) {
            $balanceArray['earned'] = [
                'total' => 0,
                'enjoyed' => 0,
                'remaining' => 0,
            ];
        }
    
        if ($data['dojCount'] < 365) {
            $balanceArray['earned'] = [
                'total' => 0,
                'enjoyed' => 0,
                'remaining' => 0,
            ];
        }
    
        if (!isset($balanceArray['special'])) {
            $balanceArray['special'] = [
                'total' => 0,
                'enjoyed' => 0,
                'remaining' => 0,
            ];
        } else {
            $balanceArray['special']['enjoyed'] = $balanceArray['special']['enjoyed'] ?? 0;
            $balanceArray['special']['total'] = $balanceArray['special']['total'] ?? 0;
            $total['entitled_total'] += $balanceArray['special']['total'] ?? 0;
            $total['enjoyed_total'] += $balanceArray['special']['enjoyed'] ?? 0;
            $total['remaining_total'] += $balanceArray['special']['remaining'] ?? 0;
        }
    
        $data['balance'] = $balanceArray;
        $data['total'] = $total;
        return response()->json($data);
    }           
   
    public function leaveApplicationSave(Request $request) {
        $validator = Validator::make($request->all(),[
    		'leave_type' => 'required',
    		'leave_from' => 'required|date',
    		'leave_to' => 'max:50',
    		'send_to' => 'required',
            'leave_supporting_file' => 'mimes:docx,doc,pdf,jpg,png,jpeg|max:1024'
		]);
        
        if ($validator->fails())
        {   
            return response()->json(['type' => 'error', 'msg' => $validator->errors()]);
        }
        $request->leave_days = explode(',', $request->leave_days);
        $data = $this->leaveRepository->approvalProcessInitial($request); 
        return response()->json(['type' => $data['type'], 'msg' => $data['msg']]);
    }

    public function leaveCheck($leaveType){

        $associate_id = auth()->user()->associate_id;
        $info = Employee::select(
                        'as_id',
                        'associate_id',
                        'as_unit_id',
                        'as_gender'
                    )
                    ->where('associate_id', $associate_id)
                    ->first();

        $statement = [];
        $statement['stat'] = "false";
        // Earned Leave Restriction
        if($leaveType == "Earned"){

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
        if($leaveType == "Casual"){
            $leaves = DB::table("hr_leave")
                ->select(
                    DB::raw("
                        SUM(CASE WHEN leave_type = 'Casual' THEN DATEDIFF(leave_to, leave_from)+1 END) AS casual
                    ")
                )
                ->where("leave_ass_id", $associate_id)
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
        if($leaveType == "Sick"){
            $leaves = DB::table("hr_leave")
                ->select(
                    DB::raw("
                        SUM(CASE WHEN leave_type = 'Sick' THEN DATEDIFF(leave_to, leave_from)+1 END) AS sick
                    ")
                )
                ->where("leave_ass_id", $associate_id)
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

        if($leaveType == "Special"){
            $statement['stat'] = "true";
        }
        return $statement;
    }

    public function leaveLengthCheck(Request $request, AttendanceRepository $att){
        // return $request->all();
        $statement = [];
        $statement['stat'] = "false";
        $associate_id = auth()->user()->associate_id;
        // return $associate_id;
        if(auth()->user()->associate_id == $associate_id){
            $hello = 'You have';
        }else{
            $hello = 'This employee has';
        }

        $member_join_date = DB::table('hr_as_basic_info')->where('associate_id', $associate_id)->first();
        $member_join_year = date('Y', strtotime($member_join_date->as_doj));
        $member_join_month = date('m', strtotime($member_join_date->as_doj));


        if($request->leave_type== "Earned"){
            $statement['stat'] = "true";
            /*$earned = DB::table('hr_earned_leave')
                        ->select(DB::raw('sum(earned - enjoyed) as l'))
                        ->where('associate_id', $associate_id)
                        ->groupBy('associate_id')->first()->l??0;
            //dd($earned, $request->sel_days);
            $avail = (int) ($earned/2);
            if($avail >= $request->sel_days){
                $statement['stat'] = "true";
            }else{
                $statement['stat'] = "false";
                if($earned >0){
                    $statement['msg'] = $hello.' only '.$earned.' day(s) of Earned Leave and you can take only '.$avail. ' day(s)' ;
                }else{
                    $statement['msg'] = $hello.' no earned leave';
                }
            }*/
        }



        if($request->leave_type== "Casual"){
            $leaves = DB::table("hr_leave")
                ->select(
                    DB::raw("
                        SUM(CASE WHEN leave_type = 'Casual' THEN DATEDIFF(leave_to, leave_from)+1 END) AS casual
                    ")
                )
                ->where("leave_ass_id", $associate_id)
                ->where("leave_status", "1")
                ->where(function ($q){
                    $q->where(DB::raw("YEAR(leave_from)"), '=', date("Y"));
                })
                ->first();

            if ($member_join_year == Carbon::now()->year){
                $casual = ceil((10/12)*(12-($member_join_month-1)))-$leaves->casual;
            } else{
                $casual = 10-$leaves->casual;
            }

            if($request->sel_days <= $casual){
                $statement['stat'] = "true";
            }else{
                $statement['msg'] = $hello.' '.$casual.' day(s) of Casual Leave';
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
                ->where("leave_ass_id", $associate_id)
                ->where("leave_status", "1")
                ->where(function ($q){
                    $q->where(DB::raw("YEAR(leave_from)"), '=', date("Y"));
                })
                ->first();

            if ($member_join_year == Carbon::now()->year){
                $sick = ceil((14/12)*(12-($member_join_month-1)))-$leaves->sick;
            } else{
                $sick = 14-$leaves->sick;
            }
            if($request->sel_days <= $sick){
                $statement['stat'] = "true";
            }else{
                if ($member_join_year == Carbon::now()->year){
                    $sick = ceil((14/12)*(12-($member_join_month-1)))-$leaves->sick;
                    $statement['msg'] = $hello.' '.$sick.' day(s) of Sick('.ceil((14/12)*(12-($member_join_month-1))).') Leave';
                } else{
                    $statement['msg'] = $hello.' '.$sick.' day(s) of Sick(14) Leave';
                }
            }
        }
        // Maternity Leave Restriction
        if($request->leave_type== "Maternity"){
            $leaves = DB::table("hr_leave")
                ->select(
                    DB::raw("
                        SUM(CASE WHEN leave_type = 'Maternity' THEN DATEDIFF(leave_to, leave_from)+1 END) AS maternity
                    ")
                )
                ->where("leave_ass_id", $associate_id)
                ->where("leave_status", 1)
                ->where(function ($q){
                    $q->where(DB::raw("YEAR(leave_from)"), '=', date("Y"));
                })
                ->first();
            $remain = 112-($leaves->maternity??0);
            //dd($request->sel_days);
            if($leaves == null || ($leaves != null && $request->sel_days< $remain) ) {
                $statement['stat'] = "true";
            }else if (($leaves != null && $request->sel_days > $remain)){
                $statement['msg'] = $hello.' only '.$remain.' day(s) remain';
            }else{
                $statement['msg'] = $hello.' already taken Maternity Leave';
            }
        }
        if($request->leave_type == "Special"){
            $statement['stat'] = "true";
        }

        if($statement['stat'] == 'true'){
            $from_date = new \DateTime($request->from_date);
            $to_date = new \DateTime($request->to_date);
            $to_date->modify("+1 day");
            $interval = DateInterval::createFromDateString('1 day');
            $period = new DatePeriod($from_date, $interval, $to_date);
            //dd($period );
            $statement['msg'] = $hello.' already taken/applied for leave at <br>';
            foreach ($period as $dt) {
                $leave = Leave::where('leave_from','<=', $dt->format("Y-m-d"))
                            ->where('leave_to','>=', $dt->format("Y-m-d"))
                            ->where('leave_ass_id', $associate_id)
                            ->when($request, function($query) use ($request) {
                                if(isset($request->leave_id)){
                                    $query->where('id', '!=', $request->leave_id);
                                }
                            })
                            ->first();
                if($leave){
                    if($leave->leave_status == 1){
                        $status = '<span style="color:#00b300;">Approved</span>';
                    }else if($leave->leave_status == 0){
                        $status = 'Applied';
                    }else{
                        $status = '';
                    }
                    $statement['stat'] = "false";
                    $statement['msg'] .= $dt->format("Y-m-d").' <span style="color:#000;">--- '.$leave->leave_type.'---</span> '.$status.'<br>';
                }
            }
        }
        $employee = Employee::where('associate_id', $associate_id)->first();
        $statement['holidays'] = $att->getHolidays($employee, $request->from_date, $request->to_date);
        $statement['leave_ass_id'] = $associate_id;
        $statement['reporting_to'] = $employee->reporting_to;
        $supervisor = DB::table('hr_as_basic_info AS bi')
                        ->select('bi.as_name','dp.hr_department_name','dg.hr_designation_name','dg.hr_designation_name_bn','dp.hr_department_name_bn', 'bn.hr_bn_associate_name')
                        ->leftJoin('hr_department AS dp', 'dp.hr_department_id', '=', 'bi.as_department_id')
                        ->leftJoin('hr_designation AS dg', 'dg.hr_designation_id', '=', 'bi.as_designation_id')
                        ->leftJoin('hr_employee_bengali AS bn', 'bn.hr_bn_associate_id', '=', 'bi.associate_id')
                        ->where('bi.associate_id', $employee->reporting_to)
                        ->first();
        $statement['reporting_name'] = $supervisor->as_name ?? 'N/A';
        $statement['reporting_name_bn'] = $supervisor->hr_bn_associate_name ?? 'N/A';
        $statement['reporting_designation'] = $supervisor->hr_designation_name ?? 'N/A';
        $statement['reporting_designation_bn'] = $supervisor->hr_designation_name_bn ?? 'N/A';
        $statement['reporting_department'] = $supervisor->hr_department_name ?? 'N/A';
        $statement['reporting_department_bn'] = $supervisor->hr_department_name_bn ?? 'N/A';
        return $statement;
    }
    
    public function lineChangeData() {
        $unitList = DB::table('hr_unit')->where('hr_unit_status', '1')
                    ->whereIn('hr_unit_id', auth()->user()->unit_permissions())
                    ->whereNotIn('hr_unit_id', [4,5])
                    ->orderBy('hr_unit_name', 'desc')
                    ->pluck('hr_unit_short_name', 'hr_unit_id');

        if($unitList){
            return response()->json(["unitList" => $unitList]);
        }else{
            return response()->json([]);
        }
    }

    public function updateComplainStatus($complainId, $status) {
        // return $complainId;
        $complain = Complain::find($complainId);
        if (!$complain) {
            return response()->json(["status" => 'failed', "message" => 'Complain not found']);
        }
    
        $notificationData = [
            'notifiable_id' => $complainId,
        ];
    
        switch ($status) {
            case 1:
                $notificationData['notifiable_type'] = 'complain_comments_approve';
                $notificationData['data'] = [
                    'en' => 'Dear User, We have started an investigation on your complaint we will soon update you on the findings and the result of the investigation.',
                    'bn' => 'প্রিয় সহকর্মী, আমরা আপনার অভিযোগটির উপর ভিত্তি করে একটি তদন্ত শুরু করেছি। খুব শিঘ্রই আপনাকে তদন্তের ফলাফল জানিয়ে দেয়া হবে।',
                ];
                $complain->status = 'Approved';
                $complain->approved_by = auth()->user()->id;
                break;
            case 2:
                $notificationData['notifiable_type'] = 'complain_comments_decline';
                $complain->status = 'Declined';
                $complain->declined_by = auth()->user()->id;
                break;
            default:
                return response()->json(["status" => 'failed', "message" => 'Invalid status']);
        }

        $user = User::find($complain->created_by);
        if (!$user) {
            return response()->json(["status" => 'failed', "message" => 'User not found']);
        }
        $user->notify((new LeaveApprovalNotification($notificationData))->delay(now()->addSeconds(2)));
    
        if ($complain->save()) {
            return response()->json(["status" => 'success', "message" => 'Complain status updated successfully']);
        } else {
            return response()->json(["status" => 'failed', "message" => 'Failed to update complain status']);
        }
    }    
    
    public function comments(Request $request) {
        $id = DB::table('complain_comments')->insertGetId([
            "description" => $request->description,
            "complain_id" => $request->complain_id,
            "created_by" => auth()->user()->id,
        ]);
        $complain = DB::table('complains')->where('id', $request->complain_id)->first();
        $newComment = DB::table('complain_comments')->where('id', $id)->first();
        //send notification to the complain creator
        $user = User::find($complain->created_by);
        if($user){
            $notification_data['data'] = $newComment;
            $notification_data['notifiable_id'] = $request->complain_id;
            $notification_data['notifiable_type'] = 'complain_comments';
            $user->notify((new LeaveApprovalNotification($notification_data))->delay(now()->addSeconds(2)));
        }
        return response()->json($newComment);
    }    
    
    public function commentList($complainId) {
        $data = DB::table('complain_comments')->where('complain_id', $complainId)->orderBy('id', 'DESC')->get();
        return response()->json($data);
    }    
    
    public function floorAttendance() {
        $unitList = DB::table('hr_unit')->where('hr_unit_status', '1')
                    ->whereIn('hr_unit_id', auth()->user()->unit_permissions())
                    ->whereNotIn('hr_unit_id', [4,5])
                    ->orderBy('hr_unit_name', 'desc')
                    ->pluck('hr_unit_short_name', 'hr_unit_id');

        if($unitList){
            return response()->json(["unitList" => $unitList]);
        }else{
            return response()->json([]);
        }
    }
    
    public function complain() {
        $query = DB::table('hr_unit')->where('hr_unit_status', '1')
                    ->whereIn('hr_unit_id', auth()->user()->unit_permissions())
                    ->whereNotIn('hr_unit_id', [4,5])
                    ->orderBy('hr_unit_name', 'desc');
        
        $unitList = $query->pluck('hr_unit_short_name', 'hr_unit_id');
        $unitListBn = $query->pluck('hr_unit_name_bn', 'hr_unit_id');

        $departmentQuery = DB::table('hr_department')->where('hr_department_status', '1')->orderBy('hr_department_name', 'asc');
        $departmentList = $departmentQuery->pluck('hr_department_name', 'hr_department_id');
        $departmentListBn = $departmentQuery->pluck('hr_department_name_bn', 'hr_department_id');
        $userId = auth()->user()->associate_id;
        $user = DB::table('hr_employee_bengali')->where('hr_bn_associate_id', $userId)->first();
        $userName = auth()->user()->name;
        $userNameBn = $user->hr_bn_associate_name;
        
        $bnNameById = DB::table('hr_employee_bengali')->pluck('hr_bn_associate_name','hr_bn_associate_id');

        if($unitList){
            return response()->json(["unitList" => $unitList, "unitListBn" => $unitListBn, "departmentList" => $departmentList, "departmentListBn" => $departmentListBn, "userId" => $userId, "userName" => $userName, "userNameBn" => $userNameBn,"bnNameById"=>$bnNameById]);
        }else{
            return response()->json([]);
        }
    }
    
    public function fetchUser($deptId) {
        $userList = DB::table('users as u')
                    ->select('u.id','u.name','bi.associate_id')
                    ->leftJoin('hr_as_basic_info as bi','bi.associate_id','=','u.associate_id')
                    ->where('bi.as_status', 1)
                    ->when($deptId != 0, function ($query) use ($deptId) {
                        return $query->where('bi.as_department_id', $deptId);
                    })
                    ->pluck('name', 'associate_id');
        if($userList){
            return response()->json(["userList" => $userList]);
        }else{
            return response()->json([]);
        }
    }
    
    public function floorByUnit($id) {
        $floorList = Floor::where('hr_floor_unit_id', $id)
                    ->select([
                        'hr_floor_name as name', 
                        'hr_floor_id as id'
                    ])
                    ->get();
        if($floorList){
            return response()->json(["floorList" => $floorList]);
        }else{
            return response()->json([]);
        }
    }

    public function complainSubmit(Request $request) {
        // return response()->json($request->all());
        // Validate the request data
        $validatedData = $request->validate([
            'empIdValue' => 'nullable|string|max:11',
            'deptId' => 'nullable|integer',
            'complainTypeValue' => 'required|string|max:50',
            'complainReasonValue' => 'required|string|max:50',
            'description' => 'nullable|string',
            'supporting_file' => 'nullable|mimes:docx,doc,pdf,jpg,png,jpeg|max:1024'
        ]);

        $user = DB::table('hr_as_basic_info')->where('associate_id', $validatedData['empIdValue'])->first();
    
        // Create a new complain record
        $complain = new Complain();
        $complain->as_id = $user->as_id ?? '';
        $complain->emp_name = $request->empNameValue ?? '';
        $complain->designation = $request->empDesignationValue ?? '';
        $complain->department_id = $validatedData['deptId'] ?? '';
        $complain->complain_type = $validatedData['complainTypeValue'];
        $complain->complain_reason = $validatedData['complainReasonValue'];
        $complain->description = $validatedData['description'] ?? '';
        $complain->publish_personal_info = $request->personalInfoPublished ?? '';
        $complain->status = 'Pending';
        $complain->created_by = auth()->user()->id;
        $complain->save();

        // File upload
        $supporting_file = '';
        if ($request->hasFile('supporting_file')) {
            $filename = time() . "-" . $request->supporting_file->getClientOriginalName();
            // dump($filename);
            $directory = 'assets/files/complains/' . date("Y") . '/' . date("m") . '/' . date("d") . '/';
            if (!is_dir($directory)) {
                mkdir($directory, 0755, true);
            }
            $directory = '/' . $directory;
            $request->supporting_file->move(public_path($directory), $filename);

            $supporting_file = $directory . $filename;
            // dump($supporting_file);
        }

        $file =  DB::table('hr_file')->insert([
            'name' => 'complains',
            'subject_id' => $complain->id,
            'subject_type' => 'App\Models\Complain',
            'file' => $supporting_file,
        ]);

        $notificationData = [
            'data' => [
                'en' => 'Dear user, Thank you for reaching out to us. We have received your complain and are working on it. We will soon update you on the progress.',
                'bn' => 'প্রিয় সহকর্মী, আমাদের সাথে যোগাযোগ করার জন্য আপনাকে ধন্যবাদ। আমরা আপনার অভিযোগটি নিয়ে কাজ করছি। খুব দ্রুত, আমাদের পরবর্তী পদক্ষেপ আপনাকে জানিয়ে দেয়া হবে। ',
            ],
            'notifiable_id' => $complain->id,
            'notifiable_type' => 'complain_comments_create',
        ];
        $user = User::find($complain->created_by);
        $user->notify((new LeaveApprovalNotification($notificationData))->delay(now()->addSeconds(2)));
    
        // Return a JSON response
        if ($complain) {
            return response()->json(['type' => 'success', 'msg' => 'Complain created successfully']);
        } else {
            return response()->json(['type' => 'error', 'msg' => 'Failed to create complain'], 500);
        }
    }
    
    public function complainList(){
        $data = DB::table('complains as c')
                    ->select('habi.associate_id', 'habi.as_name', 'c.emp_name', 'c.status', 'c.id','hu.hr_unit_short_name','hr_department_name','c.complain_type', 'c.complain_reason', 'c.description','c.created_at','cb.as_name as cb_name','u.associate_id as cb_as_id')
                    ->leftJoin('hr_as_basic_info as habi', 'habi.as_id', '=', 'c.as_id')
                    ->leftJoin('users as u', 'u.id', '=', 'c.created_by')
                    ->leftJoin('hr_as_basic_info as cb', 'cb.associate_id', '=', 'u.associate_id')
                    ->leftJoin('hr_unit as hu', 'hu.hr_unit_id', '=', 'c.unit_id')
                    ->leftJoin('hr_department as hd', 'hd.hr_department_id', '=', 'c.department_id')
                    ->orderBy('c.id', 'desc')
                    ->get();
        return response()->json($data);
    }
    
    public function attendance(Request $request){
        $request['associate'] = auth()->user()->associate_id;
        $result = $this->jobCard->jobCardByMonth($request);
        return response()->json($result);
    }
    
    public function announcements(){
        $habi = DB::table('hr_as_basic_info')->where('associate_id', auth()->user()->associate_id)->first();
        $query = DB::table('announcements as a')
                    ->orderBy('a.id', 'desc')
                    ->where([['status', 'Active'], ['unit_id', $habi->as_unit_id]])
                    ->orwhere([['status', 'Active'], ['unit_id', null]]);
        $dataEn = $query->pluck('title')->toArray();
        $dataBn = $query->pluck('title_bn')->toArray();
        $noti_count = DB::table('notifications')
                            ->where('notifiable_id', auth()->user()->id)
                            ->where('type', 'App\Notifications\HR\LeaveApprovalNotification')
                            ->whereNull('app_read_at')
                            ->count();
        $superadmin = auth()->user()->hasRole('Super Admin');
        return response()->json(['en' => $dataEn, 'bn' => $dataBn, 'noti_count' => $noti_count, 'superadmin' => $superadmin]);
    }
    
    public function menus(){
        $menuPermissions = auth()->user()->getAllPermissions();
        $menuPermissionNames = $menuPermissions->pluck('name')->all();
        return response()->json($menuPermissionNames);
    }
}
