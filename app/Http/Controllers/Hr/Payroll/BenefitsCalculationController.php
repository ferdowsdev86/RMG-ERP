<?php

namespace App\Http\Controllers\Hr\Payroll;

use App\Helpers\BnConvert;
use App\Helpers\EmployeeHelper;
use App\Http\Controllers\Controller;
use App\Http\Controllers\Hr\Reports\JobCardController as JobCard;
use App\Http\Requests\Hr\EndofJobBenefitRequest;
use App\Models\Employee;
use App\Models\Hr\AttendanceBonus;
use App\Models\Hr\EarnedLeave;
use App\Models\Hr\HolidayRoaster;
use App\Models\Hr\HrAllGivenBenefits;
use App\Models\Hr\HrMonthlySalary;
use App\Models\Hr\Leave;
use App\Models\Hr\SalaryAddDeduct;
use App\Models\Hr\SalaryAdjustMaster;
use App\Models\Hr\YearlyHolyDay;
use App\Repository\Hr\FinalSettlementRepository;
use App\Repository\Hr\LeaveRepository;
use Carbon\Carbon;
use DB, Response, Auth, Exception, DataTables, Validator;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;

class BenefitsCalculationController extends Controller
{
    
    protected $finalSettlement;
    protected $leave;

    public function  __construct(FinalSettlementRepository $finalSettlement, LeaveRepository $leave) 
    {
        $this->finalSettlement = $finalSettlement;
        $this->leave = $leave;
    }

    public function index(){
    	return view('hr.payroll.end-of-job.benefits');
    }

    public function getEmployeeDetails(Request $request)
    {
    	try{
            
            return $this->finalSettlement->getEndOfJobPropertiessByEmployee($request);

    	}catch(\Exception $e){
    		return $e->getMessage();
    	}
    }

    protected function checkExist($key, $arr)
    {
        $value = Carbon::parse($key)->addDay()->toDateString();
        if(in_array($value, $arr->toArray())){
            $key = $value;
            return $this->checkExist($key, $arr);
        }
        return $key;
    }

    public function getEmpJobcard($request)
    {
        // check first last month salary locked or not
        $result = $this->finalSettlement->getJobCardofLastWorking((array)$request);
        $lastLeaveDate = collect($result['leaveDate'])->keys()->last();
        $lastPresentDate = collect($result['presentDate'])->keys()->last();
        $last_date = max($lastPresentDate, $lastLeaveDate);

        if($last_date){
            $holidays = collect($result['holidayDate'])->keys();
            $last_date = $this->checkExist($last_date, $holidays);
        }else{
            $last_date = Carbon::parse($request->month_year.'-01')->subMonth()->endOfMonth()->toDateString();
        }


        $card = view('hr/reports/job_card/report', $result)->render();

        return array(
            'jobcard' => $card,
            'lastdate' => $last_date
        );
    }

    public function previewEOJBenefits(EndofJobBenefitRequest $request)
    {
        $d = $this->leave->employeeEarnLeaveUpdate($request->all());

        return $this->finalSettlement->processPrivewBenefits($request);
    }

    public function storeEOJBenefits(Request $request)
    { 
        $input = $request->all();
        return $this->finalSettlement->processStoreBenefits($input);
    }
    public function saveBenefits(EndofJobBenefitRequest $request)
    {
        return $this->finalSettlement->processBenefits($request);
    }

    public function previewBenefits($id)
    {
        $benefits = HrAllGivenBenefits::find($id);

        $employee = get_employee_by_id($benefits->associate_id);

        $jobDuration = $this->finalSettlement->getJobDuration($employee->as_doj, $benefits->status_date);

        return view('hr.common.end_of_job_final_pay', compact('employee','benefits','jobDuration'))->render();
    }

    public function givenBenefitList()
    {
        $months = [];
        $unitList = collect(unit_authorization_by_id())->pluck('hr_unit_short_name');
        $month = $request->year_month??date('Y-m');
        $date = Carbon::parse($month);
        $now = Carbon::now();
        if($date->diffInMonths($now) <= 6 ){
            $max = Carbon::now()->addMonth(1);
        }else{
            $max = $date->addMonths(6);
            $months[date('Y-m')] = 'Current';
        }

        for ($i=1; $i <= 12 ; $i++) { 
            $months[$max->format('Y-m')] = $max->format('M, y');
            $max = $max->subMonth(1);
        }
        // dd($months);
        return view('hr.payroll.given_benefits_list', compact('unitList','month','months'));
    }

    public function getGivenBenefitData(Request $request)
    {
        $authUnit = array_keys(unit_authorization_by_id()->toArray());
        $data = DB::table('hr_all_given_benefits as b')
            ->select([
                'b.id',
                'b.associate_id',
                'b.benefit_on',
                'b.earn_leave_amount',
                'b.service_benefits',
                'b.subsistance_allowance',
                'b.notice_pay',
                'b.termination_benefits',
                'b.death_benefits',
                'b.status',
                'b.comment',
                'b.salary_date',
                'b.status_date',
                DB::raw('(
                    b.earn_leave_amount + b.service_benefits + b.subsistance_allowance + 
                    b.notice_pay + b.termination_benefits + b.death_benefits
                ) as total_amount'),
                'e.as_id',
                'e.as_name',
                'e.as_unit_id',
                'u.hr_unit_short_name as unit_name'
            ])
            ->join('hr_as_basic_info as e', 'b.associate_id', '=', 'e.associate_id')
            ->leftJoin('hr_unit as u', 'e.as_unit_id', '=', 'u.hr_unit_id')
            ->where('e.as_status', '!=', 0)
            ->whereIn('e.as_unit_id', $authUnit)
            ->orderByDesc('b.id');

        $benefitType = [
            '2' => 'Resign',
            '3' => 'Termination',
            '4' => 'Dismiss',
            '5' => 'Left',
            '7' => 'Death',
            '8' => 'Retirement'
        ];

        $unit = unit_by_id();
        $undoAcc = auth()->user()->can('End of Job Benefits');

        return DataTables::of($data)
            ->addIndexColumn()
            ->editColumn('benefit_on', function($data) use ($benefitType){
                return $benefitType[$data->benefit_on] ?? 'N/A';
            })
            ->editColumn('unit_name', function($data) use ($unit){
                return $unit[$data->as_unit_id]['hr_unit_short_name'] ?? 'Unknown';
            })
            ->editColumn('total_amount', function($data){
                return number_format($data->total_amount, 2);
            })
            ->filter(function ($query) use ($request) {
                if ($request->has('search') && $request->search['value'] != '') {
                    $search = strtolower($request->search['value']); // ensure lowercase for regex or LIKE

                    $query->where(function($q) use ($search) {
                        $q->orWhereRaw('LOWER(b.associate_id) LIKE ?', ["%{$search}%"])
                          ->orWhereRaw('LOWER(e.as_name) LIKE ?', ["%{$search}%"])
                          ->orWhereRaw('LOWER(b.benefit_on) LIKE ?', ["%{$search}%"])
                          ->orWhereRaw('LOWER(b.status_date) LIKE ?', ["%{$search}%"])
                          ->orWhereRaw('LOWER(u.hr_unit_short_name) LIKE ?', ["%{$search}%"]);
                    });
                }
            })
            ->addColumn('status', function($data){
                return $data->status == 0 ? 'Pending' : 'Approve';
            })
            ->addColumn('action', function($data) use ($undoAcc){
                $btn = "<div class='text-nowrap'>";
                $btn .= "<a href=".url('hr/payroll/benefits?associate='.$data->associate_id)." class='btn btn-sm btn-primary' data-toggle='tooltip' title='View' style='margin-top:1px;'>
                            <i class='fa fa-eye bigger-120'></i></a> ";
                if($data->status == 0){
                    $btn .= "<a class='btn btn-sm btn-warning text-white' data-associate='{$data->associate_id}' data-name='{$data->as_name}' data-toggle='tooltip' title='Pending for approval' style='margin-top:1px;'><i class='fa fa-ban'></i></a> ";
                } else {
                    if($data->status == 2){
                        $btn .= "<a class='btn btn-sm btn-danger text-white' data-associate='{$data->associate_id}' data-name='{$data->as_name}' data-toggle='tooltip' title='{$data->comment}' style='margin-top:1px;'><i class='las la-exclamation-circle'></i></a> ";
                    }
                    if($undoAcc){
                        $btn .= "<a class='btn btn-sm btn-danger reprocess text-white' data-associate='{$data->associate_id}' data-as_id='{$data->as_id}' data-type='{$data->benefit_on}' data-id='{$data->id}' data-name='{$data->as_name}' data-salary-date='{$data->salary_date}' data-status-date='{$data->status_date}' data-toggle='tooltip' title='Re-process for approval' style='margin-top:1px;'><i class='fa fa-undo'></i></a> ";
                    }
                }
                $btn .= "</div>";
                return $btn;
            })
            ->rawColumns(['action'])
            ->make(true);
    }


    public function associtaeSearch(Request $request)
    {

 
        $cantacces = [];
     
        $userIdNotAccessible = DB::table('roles')
               ->whereIn('name',$cantacces)
               ->leftJoin('model_has_roles','roles.id','model_has_roles.role_id')
               ->pluck('model_has_roles.model_id');


        $data = [];
        if($request->has('keyword'))
        {
            $search = $request->keyword;
            $data = Employee::select("associate_id", DB::raw('CONCAT_WS(" - ", associate_id, as_name) AS associate_name'))
                ->where(function($q) use($search) {
                    $q->where("associate_id", "LIKE" , "%{$search}%");
                    $q->orWhere("as_name", "LIKE" , "%{$search}%");
                })
                ->whereIn('as_unit_id', auth()->user()->unit_permissions())
                ->whereNotIn('as_id', auth()->user()->management_permissions())
                ->take(20)
                ->get();
        }

        return response()->json($data);
    }

    public function earnLeaveUpdate($params)
    {

        $associate = $params['associate_id'];
        $employee = Employee::getEmployeeAssIdWiseSelectedField($associate, ['as_id', 'as_unit_id']);
        $tableName = get_att_table($employee->as_unit_id);
        $year = date('Y', strtotime($params['status_date']));
        $el = Leave::select(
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

        EarnedLeave::where('associate_id', $associate)
            ->where('leave_year', $year)
            ->update(['enjoyed'=> $el, 'earned'=>$elEarn]);

        return 'success';
    }

    public function leaveJobs()
    {
        // return $this->leave->earnLeaveCarrie();
        return $this->leave->processEarnLeave();
    }
}
