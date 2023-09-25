<?php

namespace App\Http\Controllers\Hr\Buyer;

use App\Http\Controllers\Controller;
use App\Repository\Hr\ShiftRepository;
use Carbon\Carbon;
use DB;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;

class BuyerJobCardController extends Controller
{
    protected $shiftRepository;
    
    public function __construct(ShiftRepository $shiftRepository)
    {
        ini_set('zlib.output_compression', 1);
        $this->shiftRepository = $shiftRepository;
    }
    public function index(Request $request)
    {
        if(isset($request->associate)){

        	$unit = unit_by_id();
        	$designation = designation_by_id();
        	$department = department_by_id();
        	$section = section_by_id();
            $subsection = subSection_by_id();
            $line = line_by_id();
            $floor = floor_by_id();

        	$associate = $request->associate;
        	$month = $request->month_year??date('Y-m');

        	$employee = DB::table('hr_as_basic_info')
                ->select('as_id', 'associate_id', 'as_oracle_code', 'as_doj', 'as_status', 'as_status_date', 'as_unit_id', 'as_name', 'as_section_id', 'as_subsection_id', 'as_designation_id', 'as_department_id', 'as_location', 'as_ot', 'as_gender')
				->where('associate_id', $associate)->first();

        	// get job card start and end date
        	$instance = Carbon::parse($month.'-01');
            $start_date = $instance->copy()->startOfMonth()->toDateString();
            $end_date = $instance->copy()->endOfMonth()->toDateString();

        	$empdojMonth = date('Y-m', strtotime($employee->as_doj));

            if(date('Y-m', strtotime($start_date)) == date('Y-m')){
                $plusend = Carbon::now()->addDay()->toDateString();
            }
            if($employee->as_status_date){
                $statusMonth = date('Y-m', strtotime($employee->as_status_date));
                if($statusMonth == $month){
                	if(in_array($employee->as_status, [2,3,4,5,7] )){
                        $end_date = $employee->as_status_date;
                    }else if($employee->as_status == 1){
                        $start_date = $employee->as_status_date;
                    }

                }
            }
            
            $plusend = Carbon::parse($end_date)->addDay()->toDateString();
            if($empdojMonth == $month){
            	$start_date = $employee->as_doj;
            }

        	$buyer = DB::table('hr_buyer_template')->where('table_alias', auth()->user()->name)->first();
            $mDates = []; // for maternity dates
            // get leave data
            if($employee->as_gender == 'Female'){
                $leaveDate = DB::table('hr_leave')
                    ->select('leave_ass_id', 'leave_from', 'leave_to', 'leave_comment', 'leave_type')
                    ->where('leave_status', 1)
                    ->where('leave_type', 'Maternity')
                    ->where('leave_ass_id', $employee->associate_id)
                    ->where('leave_to','>=', $start_date)
                    ->where('leave_from','<=', $end_date)
                    ->get();

                foreach ($leaveDate as $key => $leave) {
                    if($leave->leave_from < $start_date){
                        $leave->leave_from = $start_date;
                    }
                    $period = CarbonPeriod::create($leave->leave_from, $leave->leave_to);
                    foreach ($period as $date) {
                        if($date->format('Y-m-d') <= $end_date){
                            
                            $mDates[$date->format('Y-m-d')] = $leave->leave_type.' Leave ';
                        }
                    }
                }
            }

        	// get job card history
        	$att = DB::table('hr_buyer_att_'.$buyer->table_alias)
    			->whereBetween('in_date', [$start_date, $end_date])
    			->where('as_id', $employee->as_id)
    			->orderBy('in_date')
    			->get()->keyBy('in_date');
            // dd($att);
        	$attdata = [];
            
        	$period = new \DatePeriod(
    		     new \DateTime($start_date),
    		     new \DateInterval('P1D'),
    		     new \DateTime($plusend)
    		);

            $sum['p'] = 0;
            $sum['a'] = 0;
            $sum['ot'] = collect($att)->sum('ot_hour');
            
    		foreach ($period as $key => $dt) {
                
                $at = $att[$dt->format('Y-m-d')]??'';

    			if(isset($mDates[$dt->format('Y-m-d')])){
                    $mdata = [
                        'att_status' => 'l',
                        'remarks' => 'Maternity'
                    ];
                    $attdata[$dt->format('Y-m-d')] = (object)$mdata;
                }elseif($at){
    				$attdata[$dt->format('Y-m-d')] = $at;
                    if($at->att_status == 'p') $sum['p']++;
                    else if($at->att_status == 'a') $sum['a']++;

                    // $sum['ot'] += $at->ot_hour;
                    
    			}else{
                    if(in_array($employee->as_status,[0,2,3,4,5]) != false && $employee->as_status_date == $dt->format('Y-m-d')) { 

                        $attdata[$dt->format('Y-m-d')] = 'Not Active';
                    }else{
                        $attdata[$dt->format('Y-m-d')] = '';
                        $sum['a']++;
                    }
    				
    			}
    		}
            
            if($month < date('Y-m')){
                $salary = DB::table('hr_buyer_salary_'.$buyer->table_alias)
                        ->select('as_id', 'present', 'absent', 'ot_hour', 'ot_status', 'unit_id', 'location_id', 'designation_id', 'subsection_id')
                        ->where('as_id', $employee->as_id)
                        ->where('month', date('m', strtotime($month.'-01')))
                        ->where('year',  date('Y', strtotime($month.'-01')))
                        ->first();
                if($salary != null){
                    $sum['p'] = $salary->present;
                    $sum['a'] = $salary->absent;
                    $sum['ot'] = $salary->ot_hour;
                    $employee->as_ot = $salary->ot_status;
                    $employee->as_unit_id = $salary->unit_id;
                    $employee->as_location = $salary->location_id;
                    $employee->as_designation_id = $salary->designation_id;
                    $employee->as_subsection_id = $salary->subsection_id;
                    $employee->as_section_id = $subsection[$employee->as_subsection_id]['hr_subsec_section_id']??$employee->as_section_id;
                    $employee->as_designation_id = $salary->designation_id;
                }elseif($sum['p'] == 0){
                    $sum['a'] = 0;
                }
            }
            $getShiftCodeData = [];
            $codeEmpFlag = 0;
            if(in_array($employee->as_unit_id, [2,3,8]) && $employee->as_subsection_id == 108){
                $shiftCode = array_values(array_unique(array_column($att->toArray(), 'hr_shift_code')));
                $getShiftCodeData = DB::table('hr_shift')->select('hr_shift_name', 'hr_shift_start_time', 'hr_shift_end_time', 'hr_shift_break_time', 'hr_shift_code')->whereIn('hr_shift_code', $shiftCode)->get()->keyBy('hr_shift_code');
                $codeEmpFlag = 1;
            }
            $getShift = $this->shiftRepository->getMonthlyShiftPropertiesByEmployee($associate, date('Y-m', strtotime($month)));
        	$jobcardview =  view('hr.buyer.front.buyer_job_card', 
        		compact('attdata', 'employee', 'month', 'att', 'unit','department','designation','section','subsection','associate','sum','line','floor', 'getShift', 'getShiftCodeData', 'codeEmpFlag')
        	)->render();
        }else{
            $jobcardview = '';
        }


    	return view('hr.buyer.front.jobcard', compact('jobcardview'));

    }

    public function edit(Request $request)
    {
        if(isset($request->associate)){

            $unit = unit_by_id();
            $designation = designation_by_id();
            $department = department_by_id();
            $section = section_by_id();
            $subsection = subSection_by_id();
            $shift = shift_by_code();

            $associate = $request->associate;
            $month = $request->month_year??date('Y-m');

            $employee = DB::table('hr_as_basic_info')
                        ->where('associate_id', $associate)->first();


            // get job card start and end date
            $instance = Carbon::parse($month.'-01');
            $start_date = $instance->copy()->startOfMonth()->toDateString();
            $end_date = $instance->copy()->endOfMonth()->toDateString();

            $shifts = $this->getShiftByCode($employee->as_unit_id, $end_date);
            $empdojMonth = date('Y-m', strtotime($employee->as_doj));

            if($employee->as_status_date){
                $statusMonth = date('Y-m', strtotime($employee->as_status_date));
                if($statusMonth == $month){
                    if(in_array($employee->as_status, [2,3,4,5,7] )){
                        $end_date = $employee->as_status_date;
                    }else if($employee->as_status == 1){
                        $start_date = $employee->as_status_date;
                    }

                }
            }

            $shift_history = DB::table('hr_shift_roaster')
                             ->where('shift_roaster_user_id', $employee->as_id)
                             ->where('shift_roaster_month', $instance->copy()->format('m'))
                             ->where('shift_roaster_year', $instance->copy()->format('Y'))
                             ->first();

            $default_shift = $shifts[$employee->as_shift_id];


            if($empdojMonth == $month){
                $start_date = $employee->as_doj;
            }

            $buyer = DB::table('hr_buyer_template')->where('id', 1)->first();

            // get job card history

            $att = DB::table('hr_buyer_att_'.$buyer->table_alias)
                    ->whereBetween('in_date', [$start_date, $end_date])
                    ->where('as_id', $employee->as_id)
                    ->orderBy('in_date')
                    ->get()->keyBy('in_date');

            $attdata = [];

            $plusend = Carbon::parse($end_date)->addDay()->toDateString();
            $period = new \DatePeriod(
                 new \DateTime($start_date),
                 new \DateInterval('P1D'),
                 new \DateTime($plusend)
            );


            foreach ($period as $key => $dt) {
                if(isset($att[$dt->format('Y-m-d')])){
                    $attdata[$dt->format('Y-m-d')] = $att[$dt->format('Y-m-d')];
                }else{
                    $attdata[$dt->format('Y-m-d')] = '';
                }
            }

            $jobcardview =  view('hr.buyer.front.buyer_job_card_edit', 
                compact('attdata', 'employee', 'month', 'att', 'unit','department','designation','section','subsection','associate','shift','default_shift')
            )->render();
        }else{
            $jobcardview = '';
        }


        return view('hr.buyer.front.jobcard_edit', compact('jobcardview'));

    }

    public function getShiftByCode($unit, $date)
    {
        return DB::table('hr_shift')
            ->where('hr_shift_unit_id', $unit)
            ->orderBy('hr_shift_id','ASC')
            ->where('created_at','<=',$date)
            ->pluck('hr_shift_code', 'hr_shift_name');
    }


    
}
