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
use App\Models\Hr\SalaryAddDeduct;
use App\Models\Hr\SalaryAdjustMaster;
use App\Models\Hr\YearlyHolyDay;
use App\Repository\Hr\FinalSettlementRepository;
use Carbon\Carbon;
use DB, Response, Auth, Exception, DataTables, Validator;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;

class BenefitsCalculationController extends Controller
{
    
    protected $finalSettlement;

    public function  __construct(FinalSettlementRepository $finalSettlement) 
    {
        $this->finalSettlement = $finalSettlement;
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

   


    public function saveBenefits(EndofJobBenefitRequest $request)
    {
        

        $diff = abs(strtotime($request->status_date) - strtotime($employee->as_doj));            
        // To get the year divide the resultant date into 
        $years = floor($diff / (365*60*60*24));  
        // To get the month, subtract it with years and 
        $months = floor(($diff - $years * 365*60*60*24) / (30*60*60*24));  

        $earned = EarnedLeave::where('associate_id', $request->associate_id)
                ->where('leave_year', date('Y'))
                ->first();
    

        $earned_leave = $earned->remaining;


        $data = $this->storeBenefit($employee, $years, $months, $earned_leave, $request);
        $benefits = $data['benefit'];
        $status = $data['status'];

        $benefit_page = view('hr.common.end_of_job_final_pay', compact('employee','benefits','years','months'))->render();
        $salary_date = Carbon::parse($request->status_date)->subDay();
        $month_last = $salary_date->copy()->endOfMonth()->toDateString();

        $lock['month'] = date('m', strtotime($salary_date));
        $lock['year'] = date('Y', strtotime($salary_date));
        $lock['unit_id'] = $employee->as_unit_id;
        $lockActivity = monthly_activity_close($lock);

        if($salary_date->toDateString() != $month_last && $lockActivity == 0){

            $salary = EmployeeHelper::processPartialSalary($employee, $salary_date->toDateString(), $status);
            $salary_page = '';
            if($salary != ''){

                $salary_page = view('hr.common.partial_salary_sheet', compact('salary','employee' ))->render();
            }
        }else{

            // remove current month salary
            DB::table('hr_monthly_salary')
                ->where('month', date('m'))
                ->where('year', date('Y'))
                ->where('as_id', $employee->associate_id)
                ->delete();

            $salary_page = '<div class="text-center alert alert-primary"><p class="iq-alert-text">Salary of this employee already recorded in active salary sheet!</p></div>';
        }

        

        return ['benefit' => $benefit_page, 'salary' => $salary_page, 'status' => 1];
    }


 


    public function storeBenefit($employee, $years, $months, $earned_leave, $request)
    {

        $service_benefit = 0;
        $earn_leave_payment = 0;
        $subsistance_allowance = 0;
        $notice_pay = 0;
        $total_payment = 0;
        $service_days = 0;
        $death_days = 0;
        $termination_benefits = 0;
        $notice_pay_month = 0;
        $status_date = $request->status_date;

        $per_day_basic = round($employee->ben_basic/30,2);
        $per_day_gross = round($employee->ben_current_salary/30,2);

        // calculate earn leave payment
        $earn_leave_payment = $earned_leave*$per_day_gross;

        // calculate service benefit
        $service_years = $years;
        $service_months = $months;
        if( 5 <= $service_years && $service_years < 10){
            if($service_months >= 8){
                $service_years++;
            }

            $service_benefit =  (14*$service_years)*$per_day_basic;
            $service_days =  (14*$service_years);
        }else if($service_years >= 10){
            if($service_months >= 8){
                $service_years++;
            }
            $service_benefit =  (30*$service_years)*$per_day_basic;
            $service_days =  (30*$service_years);
        }

        if($request->benefit_on == 'on_resign'){
            if($request->notice_pay == 1){
                $notice_pay_month = 2;
                $notice_pay = 2*$employee->ben_basic;
            }
            $total_payment = $earn_leave_payment + $service_benefit - $notice_pay;
            $status = 2;
        }else if($request->benefit_on == 'on_left'){
            $notice_pay_month = 2;
            $notice_pay = 2*$employee->ben_basic;
            $total_payment = $earn_leave_payment + $service_benefit - $notice_pay;
            $status = 5;
            $status_date = date('Y-m-d');
        }
        else if($request->benefit_on == 'on_dismiss') {
            $subsistance_allowance = ($request->suspension_days*$per_day_basic)+1850;
            $total_payment = $earn_leave_payment + $subsistance_allowance;
            $status = 4;
        }
        else if($request->benefit_on == 'on_terminate') {
            if($request->notice_pay == 1){
                $notice_pay = 4*$employee->ben_basic;
                $notice_pay_month = 4;
            }
            $total_payment = $earn_leave_payment + $service_benefit + $notice_pay;
            $status = 3;
        }
        else if($request->benefit_on == 'on_death') {
            // death_benefit
            $death_benefit = 0;
            if($years >= 2){
                if($months > 4 && $months < 8) {
                    $years += 0.5;
                }else if($months > 8){
                    $years += 1;
                }
                if($request->death_reason == 'natural_death'){
                    $death_benefit = (30*$years)*$per_day_basic;
                    $death_days = (30*$years);

                }else if($request->death_reason  == 'duty_accidental_death'){
                    $death_benefit = (45*$years)*$per_day_basic;
                    $death_days = (45*$years);
                }
            }
            $status = 7;

            $total_payment = $earn_leave_payment + $service_benefit + $death_benefit;
        }else if($request->benefit_on == 'on_retirement') {
            $total_payment = $earn_leave_payment + $service_benefit;
            $status = 8;
        }

      
           
        $data = new HrAllGivenBenefits();
        $data->associate_id             = $request->associate_id;     
        $data->benefit_on               = $status;   
        $data->suspension_days          = $request->suspension_days??0;       
        $data->earn_leave_amount        = $earn_leave_payment;
        $data->service_days             = $service_days;
        $data->service_benefits         = round($service_benefit??0,2); 
        $data->subsistance_allowance    = round($subsistence_allowance??0,2); 
        $data->notice_pay_month         = $notice_pay_month; 
        $data->notice_pay               = round($notice_pay??0,2);
        $data->termination_benefits     = $termination_benefits??0;  
        $data->death_days               = round($death_days??0,2);  
        $data->death_reason             = $request->death_reason; 
        $data->death_benefits           = round($death_benefit??0,2);
        $data->status_date              = $request->status_date;
        $data->salary_date              = Carbon::parse($request->status_date)->subDay();
        $data->earned_leave             = $earned_leave??0;
        $data->created_by               = auth()->user()->id;
        $data->save();

        if($data){
            DB::table('hr_as_basic_info')
            ->where('associate_id', $request->associate_id)
            ->update([
                 'as_status' => $status,  
                 'as_status_date' => $request->status_date 
            ]);
        }

        return ['benefit' => $data, 'status' => $status];
    }

    public function givenBenefitList()
    {
        $unitList = DB::table('hr_unit')->pluck('hr_unit_short_name')->toArray();
        return view('hr.payroll.given_benefits_list', compact('unitList'));
    }

    public function getGivenBenefitData(Request $request)
    {
        $benefitType = [
            '2' => 'Resign',
            '3' => 'Termination',
            '4' => 'Dismiss',
            '5' => 'Left',
            '7' => 'Death',
            '8' => 'Retirement'
        ];
        $data = DB::table('hr_all_given_benefits as b')
                ->select([
                    'b.*',
                    'c.as_name',
                    'd.hr_unit_short_name as unit_name',
                    DB::raw('b.earn_leave_amount + b.service_benefits + b.subsistance_allowance + b.notice_pay + b.termination_benefits + b.death_benefits as total_amount')
                ])
                ->leftJoin('hr_as_basic_info as c', 'c.associate_id', 'b.associate_id')
                ->leftJoin('hr_unit as d', 'd.hr_unit_id', 'c.as_unit_id')
                ->whereIn('c.as_unit_id', auth()->user()->unit_permissions())
                ->whereIn('c.as_location', auth()->user()->location_permissions())
                ->orderBy('b.id', 'DESC')
                ->get();

        //$prev_month = Carbon::now()->subMonth()->format('Y-m-t');

        $lock = DB::table('salary_audit')
                        ->whereIn('unit_id', auth()->user()->unit_permissions())
                        ->orderBy('id',"DESC")
                        ->first();

        $lock_date = date('Y-m-t',strtotime($lock->year.'-'.$lock->month.'-01'));

        // dd($data);exit;
        return DataTables::of($data)->addIndexColumn()
                ->editColumn('benefit_on', function($data) use ($benefitType){
                    return $benefitType[$data->benefit_on];
                })
                ->addColumn('action', function($data) use ($lock_date) {
                    $btn = "<div class='text-nowrap'>";
                    
                    $btn .= "<a href=".url('hr/payroll/benefits?associate='.$data->associate_id)." class='btn btn-sm btn-primary' data-toggle='tooltip' title='View' style='margin-top:1px;'>
                        <i class=' fa fa-eye bigger-120'></i></a> ";

                    if(date('Y-m', strtotime($data->status_date)) == date('Y-m') || $data->status_date > $lock_date){
                        $btn .= "<a class='btn btn-sm btn-danger rollback text-white'  data-associate='".$data->associate_id."' data-name='".$data->as_name."' data-toggle='tooltip' title='Rollback Data' style='margin-top:1px;'><i class='fa fa-undo'></i></a> ";
                    }
                    

                    $btn .= "</div>";

                    return $btn;
                })
                ->rawColumns(['benefit_on','action'])
                ->toJson();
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

    
}
