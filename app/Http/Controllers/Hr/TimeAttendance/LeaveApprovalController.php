<?php

namespace App\Http\Controllers\Hr\TimeAttendance;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\Hr\Leave;
use App\Models\Hr\LeaveApproval;
use App\Repository\Hr\JobCardRepository;
use App\Repository\Hr\LeaveRepository;
use App\User;
use Carbon\Carbon;
use DB, Cache;
use Illuminate\Http\Request;
use App\Notifications\Hr\LeaveApprovalNotification;

class LeaveApprovalController extends Controller
{
    protected $jobCard;
    protected $leaveRepository;
    public function __construct(JobCardRepository $jobCard, LeaveRepository $leavecount)
    {
        ini_set('zlib.output_compression', 1);
        $this->jobCard = $jobCard;
        $this->leaveRepository = $leavecount;
    }
    public function list(Request $request)
    {
        $input = $request->all();

        // employee
        $employeeData = DB::table('hr_as_basic_info');
        $employeeDataSql = $employeeData->toSql();
        
        $queryData = LeaveApproval::
            select('hr_leave_approval.*', 'emp.associate_id', 'emp.as_name', 'emp.as_unit_id', 'emp.as_location', 'emp.as_designation_id', 'emp.as_department_id', 'emp.as_section_id', 'emp.as_subsection_id', 'emp.as_ot', 'emp.as_gender', 'emp.as_doj', 'emp.as_emp_type_id', 'emp.as_id')
            ->where('hr_leave_approval.status', 0)
            ->where('hr_leave_approval.user_from', auth()->user()->employee->as_id)
            ->leftjoin(DB::raw('(' . $employeeDataSql. ') AS emp'), function ($join) use ($employeeData) {
                $join->on('emp.as_id', 'hr_leave_approval.as_id')->addBinding($employeeData->getBindings());
            })->when(!empty($input['emp_status']), function ($query) use ($input) {
                return $query->whereIn('emp.as_status', $input['emp_status']);
            });
            $unitWiseData = clone $queryData;

            $queryData->when(!empty($input['unit']), function ($query) use ($input) {
                return $query->whereIn('emp.as_unit_id', $input['unit']);
            })
            ->when(!empty($input['location']), function ($query) use ($input) {
                return $query->whereIn('emp.as_location', $input['location']);
            })
            ->when(!empty($input['area']), function ($query) use ($input) {
                return $query->where('emp.as_area_id', $input['area']);
            })
            ->when(!empty($input['department']), function ($query) use ($input) {
                return $query->where('emp.as_department_id', $input['department']);
            })
            ->when(!empty($input['section']), function ($query) use ($input) {
                return $query->where('emp.as_section_id', $input['section']);
            })
            ->when(!empty($input['subSection']), function ($query) use ($input) {
                return $query->where('emp.as_subsection_id', $input['subSection']);
            })
            ->when(!empty($input['designation']), function ($query) use ($input) {
                return $query->where('emp.as_designation_id', $input['designation']);
            })
            ->when(!empty($input['otnonot']), function ($query) use ($input) {
                return $query->where('emp.as_ot', $input['otnonot']);
            })
            ->when(!empty($input['emp_type']), function ($query) use ($input) {
                return $query->whereIn('emp.as_emp_type_id', $input['emp_type']);
            });
        $getLeave = $queryData->orderBy('hr_leave_approval.id','DESC')->get();

        $getGrade = designation_grade_by_id();
        $designation = designation_by_id();

        $getLeave = collect($getLeave)->map(function($q) use ($getGrade, $designation) {
            $designationGrade = $designation[$q->as_designation_id]['grade_id']??'';
            if($designationGrade == ''){
                $gradeSequence = 0;
                $gradeName = $designation[$q->as_designation_id]['hr_designation_grade']??'';
            }else{
                $gradeSequence = $getGrade[$designationGrade]->grade_sequence??0;
                $gradeName = $getGrade[$designationGrade]->grade_name??'';
            }
            $doj = date('Y-m-d', strtotime($q->as_doj));
            $q->grade_sequence = $gradeSequence;
            $q->grade_name = $gradeName;
            
            $q->service_length = Carbon::createFromFormat('Y-m-d', $doj)->diff(Carbon::now())->format('%y.%m Years');
            return $q;
        });
        $getLeave = collect($getLeave)->sortByDesc(function ($d) {
            return $d->grade_sequence;
        });

        $employeeCount = collect($getLeave)->count();
        // dd($getLeave);
        $data['getLeave'] = $getLeave;
        $data['employeeCount'] = $employeeCount;
        $data['unit_data'] = [];
        $data['unit'] = unit_by_id();
        $data['location'] = location_by_id();
        $data['designation'] = designation_by_id();
        $data['department'] = department_by_id();
        $data['section'] = section_by_id();
        $data['empType'] = emp_type_by_id();
        $data['input'] = $request->all();
        return view('hr.approval.leave.process', $data);
    }

    public function approval(Request $request)
    {   
        // return response()->json($leaveData);
        $input = $request->all();
        DB::beginTransaction();
        try {
            $getLeaveApproval = LeaveApproval::findOrFail($input['id']);
            if($input['type'] == 'approval'){
                // leave for pending
                $leaveAppStatus = 1;
                $leaveStatus = 0;
            }else{
                // leave for reject
                $leaveAppStatus = 2;
                $leaveStatus = 2;
            }
            $getLeave = Leave::where('laid', $getLeaveApproval->laid)
                ->update([
                    'leave_status'=>$leaveStatus,
                    'updated_by' => auth()->user()->id
                ]);
            // get leave approval
            $getLeaveApproval->update(['status'=>$leaveAppStatus]);
            Cache::forget('leave_approval_count');
            DB::commit();
            $msg = 'Successfully Done!';
            //send notification
            $leaveData = DB::table('hr_leave_approval')
                            ->select(
                                'emp.associate_id',
                                'hr_unit.hr_unit_short_name as unit',
                                'emp.as_location',
                                'emp.as_name as employee',
                                'start_date',
                                'end_date',
                            )
                            ->leftJoin("hr_as_basic_info AS emp", "hr_leave_approval.as_id", "emp.as_id")
                            ->leftJoin("hr_unit", "hr_unit.hr_unit_id", "emp.as_unit_id")
                            ->where('hr_leave_approval.id', $request->id)
                            ->first();
            $user = User::where('associate_id', $leaveData->associate_id)->first();
            $leaveData->created_by = auth()->user()->id;
            if($user){
                $notification_data['data'] = $leaveData;
                $notification_data['notifiable_id'] = $request->id;
                $notification_data['notifiable_type'] = 'leave_approval';
                $user->notify((new LeaveApprovalNotification($notification_data))->delay(now()->addSeconds(2)));
            }
            return response()->json(['type'=>'success', 'msg'=>$msg]); 
        } catch (\Exception $e) {
            DB::rollback();
            $msg = $e->getMessage();
            return response()->json(['type'=>'error', 'msg'=>$msg]); 
        }
    }

    public function single(Request $request)
    {
        $input = $request->all();
        // return $input;
        try {

            
            if($input['page_type'] == 'approval'){
                $data['getApproval'] = LeaveApproval::findOrFail($input['id']);
                $data['getLeave'] = $data['getApproval']->properties;
                $monthYear = $input['yearMonth'];
            }else{
                $data['getLeave'] = Leave::where('id', $input['id'])->first();
                $data['getApproval'] = LeaveApproval::with('userfrom')->where('laid', $input['laid'])->orderby('id', 'asc')->get();
                $monthYear = date('Y-m', strtotime($data['getLeave']->leave_from));
            }

            $card = [
                'associate' => $input['associate'],
                'month_year' => $monthYear
            ];
            
            $result = $this->jobCard->jobCardByMonth($card);

            $data['jobCard'] = view('hr/reports/job_card/report', $result)->render();
            $data['balance'] = $this->leaveRepository->getLeaveBalance($input['associate'], $input['as_doj']);
            $data['page_type'] = $input['page_type'];
            $data['department'] = department_by_id();
            $data['designation'] = designation_by_id();
            $data['result'] = $result;
            // dd($data['result']['unit']);
            return view('hr.approval.leave.single', $data);
        } catch (\Exception $e) {
            $bug = $e->getMessage();
            return $bug;
            return 'error';
        }
    }

    public function view(Request $request)
    {
        $input = $request->all();

        $data['type'] = 'success';
        try {
            $data['employee'] = Employee::getEmployeeAssIdWiseSelectedField($input['associate'], ['associate_id', 'as_name', 'as_designation_id', 'as_department_id', 'as_unit_id', 'as_doj']);
            $data['leave'] = Leave::where('id', $input['id'])->first();
            $data['leaveApproval'] = LeaveApproval::with('userfrom')->where('laid', $input['laid'])->orderby('id', 'asc')->get();
            $data['unit'] = unit_by_id();
            $data['department'] = department_by_id();
            $data['designation'] = designation_by_id();
            $data['section'] = section_by_id();
            return view('hr.approval.leave.view', $data);
            return ($data['leaveApproval']);
        } catch (\Exception $e) {
            $data['type'] = 'error';
            $data['message'] = $e->getMessage();
            return $data;
        }
    }
}
