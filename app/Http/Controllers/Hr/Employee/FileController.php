<?php

namespace App\Http\Controllers\Hr\Employee;

use App\Http\Controllers\Controller;
use App\Models\Hr\Unit;
use Carbon\Carbon;
use DB;
use Illuminate\Http\Request;

class FileController extends Controller
{
	public function index()
	{
		$data['unitList']  = collect(unit_authorization_by_id())
                ->pluck('hr_unit_name', 'hr_unit_id');
        $data['locationList']  = collect(location_by_id())->pluck('hr_location_name', 'hr_location_id');

        $data['areaList'] = collect(area_by_id())->pluck('hr_area_name', 'hr_area_id');
        $type = [
	        	'job_application' => 'Job Application',
	        	'appointment_letter' => 'Appointment Letter',
	        	'nominee' => 'Nominee',
	        	'background_verification' => 'Background Verification',
	            // 'increment'=> 'Increment',
	            'night_concern'=> 'Night Concern',
	            'rocket_requisition'=> 'Rocket Account Requisition',
	            'performance_appraisal_form'=> 'Performance Appraisal',
	            'leave_register'=> 'Leave Register',
	        ];
	    if(auth()->user()->can('Increment List')){
        	$type['wages_adjustment'] = 'Wages Adjustment';
        	$type['increment'] = 'Increment';
        }
        
        $data['files'] = $type;
        if(auth()->user()->can('Increment List')){
        	$data['files']['increment'] = 'Increment';
        }
        if(auth()->user()->can('Salary Certificate')){
        	$type['salary_certificate'] = 'Salary Certificate';
        }
        $data['singleFiles'] = $type;
        return view('hr.employee.files.index', $data);
	}

	public function getFile(Request $request)
	{
		$input = $request->all();
		 // dd($input);
		$input['area'] = isset($request['area'])?$request['area']:'';
		$input['unit'] = isset($request['unit'])?$request['unit']:'';
		$input['location'] = isset($request['location'])?$request['location']:'';
        $input['department'] = isset($request['department'])?$request['department']:'';
        $input['otnonot'] = isset($request['otnonot'])?$request['otnonot']:'';
        $input['line']    = isset($request['line'])?$request['line']:'';
        $input['floor']   = isset($request['floor'])?$request['floor']:'';
        $input['section'] = isset($request['section'])?$request['section']:'';
        $input['subsec']  = isset($request['subSection'])?$request['subSection']:'';
        $input['as_id']  = isset($request['as_id'])?$request['as_id']:'';
        $input['doj_from']  = isset($request['doj_from'])?$request['doj_from']:'';
        $input['doj_to']  = isset($request['doj_to'])?$request['doj_to']:'';
        try{
        	ini_set('zlib.output_compression', 1);
        	// employee basic sql binding
            $emp = DB::table('hr_as_basic_info as b');
			if(in_array($input['files'], ['increment', 'wages_adjustment'])){
        		$emp->select(
            		'b.as_id', 'b.as_emp_type_id', 'b.as_designation_id', 'b.as_unit_id', 'b.as_location', 'b.as_department_id', 'b.as_section_id', 'b.as_subsection_id', 'b.as_doj', 'b.associate_id', 'b.temp_id', 'b.as_name', 'b.as_gender', 'b.as_ot', 'b.as_oracle_code', 'b.as_oracle_sl',
            		'bn.hr_bn_associate_name',
            		'be.ben_joining_salary', 'be.ben_current_salary', 'be.ben_basic', 'be.ben_house_rent', 'be.ben_medical', 'be.ben_transport', 'be.ben_food'
            	);
        	}else if(in_array($input['files'], ['salary_certificate'])){
        		$emp->select(
            		'b.as_id', 'b.as_emp_type_id', 'b.as_designation_id', 'b.as_unit_id', 'b.as_location', 'b.as_department_id', 'b.as_section_id', 'b.as_subsection_id', 'b.as_doj', 'b.associate_id', 'b.temp_id', 'b.as_name', 'b.as_gender', 'b.as_ot', 'b.as_oracle_sl',
            		'bn.hr_bn_associate_name', 'be.ben_current_salary', 'be.ben_basic', 'be.ben_house_rent', 'be.ben_medical', 'be.ben_transport', 'be.ben_food', 'be.bank_no', 'be.bank_name', 'be.ben_cash_amount', 'be.ben_bank_amount', 'be.ben_tds_amount'
            	)->where('be.ben_bank_amount', '>', 0);
        	}else{
            	$emp->select(
            		'b.*','a.*','bn.*','be.*',
            		# permanent district & upazilla
	                "per_dist.dis_name AS permanent_district",
	                "per_dist.dis_name_bn AS permanent_district_bn",
	                "per_upz.upa_name AS permanent_upazilla",
	                "per_upz.upa_name_bn AS permanent_upazilla_bn",
	                # present district & upazilla
	                "pres_dist.dis_name AS present_district",
	                "pres_dist.dis_name_bn AS present_district_bn",
	                "pres_upz.upa_name AS present_upazilla",
	                "pres_upz.upa_name_bn AS present_upazilla_bn",
	                'hr_shift.hr_shift_start_time',
	                'hr_shift.hr_shift_end_time',
	                'hr_shift.hr_shift_break_time'
            	);
        	}
	        $emp->whereIn('b.as_unit_id', auth()->user()->unit_permissions())
	            ->whereIn('b.as_location', auth()->user()->location_permissions())
	            ->when(!empty($input['unit']), function ($q) use($input){
	               return $q->where('b.as_unit_id',$input['unit']);
	            })
	            ->when(!empty($input['area']), function ($q) use($input){
	               return $q->where('b.as_area_id',$input['area']);
	            })
	            ->when(!empty($input['department']), function ($q) use($input){
	               return $q->where('b.as_department_id',$input['department']);
	            })
	            ->when(!empty($input['section']), function ($q) use($input){
	               return $q->where('b.as_section_id',$input['section']);
	            })
	            ->when(!empty($input['subsec']), function ($q) use($input){
	               return $q->where('b.as_subsection_id',$input['subsec']);
	            })
	            ->when(!empty($input['line']), function ($q) use($input){
	               return $q->where('b.as_line_id',$input['line']);
	            })
	            ->when(!empty($input['floor']), function ($q) use($input){
	               return $q->where('b.as_floor_id',$input['floor']);
	            })
	            ->when(!empty($input['location']), function ($q) use($input){
	               return $q->where('b.as_location',$input['location']);
	            })
	            ->when($input['otnonot'] != null, function ($q) use($input){
	               return $q->where('b.as_ot',$input['otnonot']);
	            })
	            ->when(!empty($input['as_id']), function ($q) use($input){
	               return $q->whereIn('b.associate_id',$input['as_id']);
	            })
	            ->when(!empty($input['doj_from']), function ($q) use($input){
	               return $q->where('b.as_doj','>=',$input['doj_from']);
	            })
	            ->when(!empty($input['doj_to']), function ($q) use($input){
	               return $q->where('b.as_doj','<=',$input['doj_to']);
	            })
	            ->leftJoin('hr_employee_bengali AS bn', 'bn.hr_bn_associate_id', '=', 'b.associate_id')
	            ->leftJoin('hr_benefits AS be', 'be.ben_as_id', '=' , 'b.associate_id');
	        if(!in_array($input['files'], ['increment', 'wages_adjustment'])){
	            $emp->leftJoin("hr_as_adv_info AS a", "a.emp_adv_info_as_id", "=", "b.associate_id")
	            #permanent district & upazilla
	            ->leftJoin('hr_dist AS per_dist', 'per_dist.dis_id', '=', 'a.emp_adv_info_per_dist')
	            ->leftJoin('hr_upazilla AS per_upz', 'per_upz.upa_id', '=', 'a.emp_adv_info_per_upz')
	            #present district & upazilla
	            ->leftJoin('hr_dist AS pres_dist', 'pres_dist.dis_id', '=', 'a.emp_adv_info_pres_dist')
	            ->leftJoin('hr_upazilla AS pres_upz', 'pres_upz.upa_id', '=', 'a.emp_adv_info_pres_upz')
	            ->leftJoin('hr_shift', function($join)
                 {
                     $join->on('hr_shift.hr_shift_name', 'b.as_shift_id')
                        ->on('hr_shift.hr_shift_id', DB::raw("(select max(hr_shift_id) from hr_shift WHERE hr_shift.hr_shift_name = b.as_shift_id AND hr_shift.hr_shift_unit_id = b.as_unit_id )"));
                 });
	        }
	        $emp->orderBy('b.as_oracle_sl')
	            ->orderBy('b.temp_id');

		    if($input['files'] == 'night_concern'){
		    	$emp->where('as_gender','Female');
		    }

		    $top_management_salary = config('base.top_management_salary');
		    if(in_array($input['files'], ['increment', 'wages_adjustment'])){
		    	if(!auth()->user()->can('Management Salary Access')){
	                $emp->whereNotIn('associate_id', $top_management_salary);
	            }
		    }
            
		    $data['employees'] = $emp->get();

			// dd($increment_details);
			$data['unit'] = Unit::get()->keyBy('hr_unit_id')->toArray();
	        // $data['unit'] = unit_by_id();
            $data['line'] = line_by_id();
            $data['floor'] = floor_by_id();
            $data['department'] = department_by_id();
            $data['designation'] = designation_by_id();
            $data['section'] = section_by_id();
            $data['subSection'] = subSection_by_id();
            $data['area'] = area_by_id();
            $data['location'] = location_by_id();
            $locationAuthorizedIds = collect($data['location'])->pluck('hr_authorized')->unique()->filter()->values();
            if(!empty($locationAuthorizedIds)) {
            	$authorizeDes = DB::table('hr_as_basic_info as b')
            		->select('d.hr_designation_id', 'd.hr_designation_name', 'd.hr_designation_name_bn', 'b.associate_id', 'b.as_name')
            		->leftJoin('hr_designation as d', 'b.as_designation_id', 'd.hr_designation_id')
            		->whereIn('b.associate_id', $locationAuthorizedIds)
            		->get()
            		->keyBy('associate_id');
            	$data['location'] = collect($data['location'])->map(function($q) use ($authorizeDes) {
				    if (isset($authorizeDes[$q['hr_authorized']])) {
				        $q = array_merge($q, (array)$authorizeDes[$q['hr_authorized']]);
				    }
				    return $q;
				})->toArray();
            }
            
            $data['emp_type'] = emp_type_by_id();
			$data['print_date'] = isset($input['report_print_date'])?date('Y-m-d', strtotime($input['report_print_date'])):date('Y-m-d');
			// dd($data['emp_type']);
            $view = '';
            if($input['files'] == 'increment'){
            	$view = $this->getMultiIncrement($data, $input);
            }
            if($input['files'] == 'salary_certificate'){
            	if(!empty($input['authorize_id'])){
            		$authorized = DB::table('hr_as_basic_info')
            			->select('as_name', 'as_designation_id', 'as_department_id', 'as_contact')
	            		->where('associate_id', $input['authorize_id'])
	            		->first();
            	}else{
            		$authorized = collect([]);
            	}
            	$data['structure'] = DB::table('hr_salary_structure')
                    ->where('status', 1)
                    ->first();
            	$data['authorized'] = $authorized;
            	// dd($data);
            	$view = view('hr.employee.files.salary_certificate', $data)->render();
            }
            if($input['files'] == 'night_concern'){
		        $view = view('hr.employee.files.night_concern', $data)->render();
		    }else if($input['files'] == 'job_application'){
		        $view = view('hr.employee.files.job_application', $data)->render();
		    }else if($input['files'] == 'appointment_letter'){
		    	// divide into two group
		    	$bangla = collect($data['employees'])->filter(function($q){
		    		return $q->as_emp_type_id ==3;
		    	});
		    	if(count($bangla) > 0){
		    		$data['employees'] = $bangla;
			        $view = view('hr.employee.files.appointment_letter_bn', $data)->render();
		    	}

		    	$english = collect($data['employees'])->filter(function($q){
		    		return $q->as_emp_type_id !=3;
		    	});
		    	
		    	
		    	if(count($english) > 0){
		    		$data['employees'] = $english;
			        $view .= view('hr.employee.files.appointment_letter_en', $data)->render();
		    	}

		    }else if($input['files'] == 'nominee'){
		        $view = view('hr.employee.files.nominee', $data)->render();
		    }else if($input['files'] == 'background_verification'){
		        $view = view('hr.employee.files.background_verification', $data)->render();
		    }else if($input['files'] == 'rocket_requisition'){
		        $view = view('hr.employee.files.rocket_requisition', $data)->render();
		    }else if($input['files'] == 'performance_appraisal_form'){
		    	$increment_details = DB::table('hr_increment')
					->when($input['as_id'] != null, function ($q) use($input){
		               return $q->whereIn('associate_id',$input['as_id']);
		            })
					->orderBy('effective_date','desc')
					->get()
					->groupBy('associate_id', true);
				$data['increment_details'] = collect($increment_details)
		            ->map(function($q){
		            	return $q->first();
		            });
		    	$educations = DB::table('hr_education AS e')
		            ->select('education_degree_id_1', 'education_as_id')
		            ->orderBy('education_passing_year', 'desc')
		            ->get()
		            ->groupBy('education_as_id', true);
	            $data['educations'] = collect($educations)
		            ->map(function($q){
		            	$dataFirst = $q->first();
		            	return $dataFirst->education_degree_id_1;
		            });
	            $data['educationDegree'] = DB::table('hr_education_degree_title')
	            ->select('education_degree_title', 'id')
	            ->pluck('education_degree_title', 'id');
		        $view = view('hr.employee.files.performance_appraisal_form', $data)->render();
		    }else if($input['files'] == 'wages_adjustment'){
		    	$gazetteQuery = DB::table('hr_salary_gazette')
                    ->select('associate_id', 'old_grade', 'old_basic', 'old_house_rent', 'old_medical', 'old_transport', 'old_food', 'old_salary', 'old_designation', 'new_grade', 'new_basic', 'new_house_rent', 'new_medical', 'new_transport', 'new_food', 'new_salary', 'new_designation', 'new_grade_section');
                if(isset($input['unit']) && $input['unit'] != ''){
                    $gazetteQuery->where('unit_id', $input['unit']);
                }else if(isset($input['as_id']) && count($input['as_id']) > 0){
                	$gazetteQuery->whereIn('associate_id', $input['as_id']);
                }
                $data['gazette_data'] = $gazetteQuery->get()->keyBy('associate_id');
                $designa = collect($data['designation'])->pluck('hr_designation_name', 'hr_designation_name_bn')->toArray();
                $designa = array_map(function($val) { return strtolower(str_replace(["\n", ' ', '-', "'", '"'], '', $val)); }, $designa);
                $data['designation_name'] = array_flip($designa);
                // dd($data['employees']);
                $view = view('hr.common.wages_adjustment', $data)->render();
		    }else if($input['files'] == 'leave_register'){
				$earnLeave = DB::table('hr_earned_leave')
									->select('associate_id', 'carried', 'earned', 'enjoyed', 'paid')
									->where('leave_year', date('Y'))
									->get()
									->groupBy('associate_id');

				$attendance = DB::table('hr_monthly_salary')
									->select('as_id', 'month', DB::raw('SUM(present) as total_present'))
									->where('year', date('Y'))
									->groupBy('as_id', 'month')
									->orderBy('month')
									->get()
									->groupBy('as_id')
									->map(function ($group) {
										$runningTotal = 0;
										return $group->sortBy('month')->map(function ($monthlyData) use (&$runningTotal) {
											$runningTotal += $monthlyData->total_present ?? 0;
											return (object)[
												'month' => $monthlyData->month,
												'total_present' => $runningTotal - $monthlyData->total_present,
											];
										});
									});			

				$enjoyedData = DB::table('hr_leave')
									->select('leave_ass_id', 'leave_from')
									->where('leave_type', 'Earned')
									->whereYear('leave_from', date('Y'))
									->get()
									->groupBy('leave_ass_id')
									->map(function ($group) {
										$rTotal = 0;
										return $group->groupBy(function ($item) {
											return Carbon::parse($item->leave_from)->format('m');
										})->map(function ($monthGroup) use (&$rTotal) {
											$cmc = $monthGroup->count() ?? 0;
											$rTotal += $cmc;
											return ($rTotal - $cmc) > 0 ? $rTotal - $cmc : 0;
										});
									});

				$earnLeave = DB::table('hr_earned_leave')
									->select('associate_id', 'carried', 'earned', 'enjoyed', 'paid')
									->where('leave_year', date('Y'))
									->get()
									->groupBy('associate_id');

									$data['leaveData'] = DB::table('hr_leave')
									->select('leave_ass_id', 'leave_type', 'leave_from', 'leave_to', DB::raw('DATEDIFF(leave_to, leave_from) + 1 as days'))
									->where('leave_status', 1)
									->whereYear('leave_from', date('Y'))
									->get()
									->groupBy('leave_ass_id')
									->map(function ($q) use ($enjoyedData, $earnLeave, $attendance) {
										return collect($q)->groupBy(function ($data) {
											return Carbon::parse($data->leave_from)->format('m');
										})->sortBy(function ($item, $key) {
											return $key;
										})->map(function ($d) use ($enjoyedData, $earnLeave, $attendance) {
											$eid = $d[0]->leave_ass_id;
											$monthKey = Carbon::parse($d[0]->leave_from)->format('m');
											$enjoyed = $enjoyedData[$eid][$monthKey] ?? 0;
											$totalPresent = !empty($attendance[$eid][$monthKey-1]->total_present) ? $attendance[$eid][$monthKey-1]->total_present : 0;
											$earn = $totalPresent > 0 ? intval($totalPresent / 18) : 0;
											$carried = !empty($earnLeave[$eid][0]->carried) ? $earnLeave[$eid][0]->carried : 0;
											$earned = (intval($carried) - $enjoyed) + $earn;
											return (Object)[
												'month' => $monthKey,
												'data' => $d,
												'enjoyed' => $enjoyed,
												'carried' => $carried,
												'earn' => $earn,
												'totalPresent' => $totalPresent,
											];
										})->values();
									});								
				// return [
				// 	'leaveData'=> $data['leaveData']['10A700002P'],
				// 	'earnLeave'=> $earnLeave['10A700002P'],
				// 	'enjoyedData'=> $enjoyedData['10A700002P'],
				// ];
				// return $data['leaveData']['20M027045E'];
				$data['earnLeave'] = $earnLeave;
		    	$view = view('hr.employee.files.leave', $data)->render();
			}

	        return response([
	        	'view' => $view
	        ]);

        }catch(\Exception $e){
        	return response(['msg' => $e->getMessage()]);
        }

	}

	public function getMultiIncrement($data, $input)
	{
		$getEmployee = collect($data['employees'])->keyBy('associate_id');
		// dd($getEmployee);
		$startDate = date('Y-m-d', strtotime($input['year_month'].'-01'));
		$lastDate = date('Y-m-t', strtotime($input['year_month'].'-01'));
		$month = date('m', strtotime($startDate));
		$year = date('Y', strtotime($startDate));
		$getIncrement = DB::table('hr_increment')
			->select('associate_id', 'current_salary', 'increment_type', 'increment_amount', 'amount_type', 'effective_date')
			->where('effective_date', '>=', $startDate)
			->where('effective_date', '<=', $lastDate)
			->where('status', 1)
			->get()
			->keyBy('associate_id');

		$incrementHistory = DB::table('hr_increment_approval')
			->select('associate_id', 'designation_id')
	        ->where('effective_date', '>=', $startDate)
	        ->where('effective_date', '<=', $lastDate)
	        ->where('status', 1)
	        ->get()
	        ->keyBy('associate_id');

        $promotionHistory = DB::table('hr_promotion')
        	->select('associate_id', 'current_designation_id', 'previous_designation_id', 'effective_date')
	        ->where('effective_date', '>=', $startDate)
	        ->where('effective_date', '<=', $lastDate)
	        ->where('status', 1)
	        ->get()
	        ->keyBy('associate_id');
	    
	    $salaryStru = DB::table('hr_salary_structure')
	    ->select('basic', 'house_rent', 'medical', 'transport', 'food', DB::raw('house_rent+medical+transport+food as others'))
	    	->whereDate('created_at', '<', $lastDate)
	    	->orderBy('id', 'desc')
	    	->first();
	    // dd($salaryStru);
	    
		$getIncrement = collect($getIncrement)->map(function($q) use ($getEmployee, $incrementHistory, $promotionHistory, $salaryStru){
			$employee = $getEmployee[$q->associate_id]??'';
			$salary = $getSalary[$q->associate_id]??'';
			if($employee != ''){
				$gross = $q->current_salary + $q->increment_amount;
				$q->emp_type = $employee->as_emp_type_id;
				$q->temp_id = $employee->temp_id;
				$q->employee = $employee;
				if($salaryStru != ''){
					$q->employee->ben_basic = ceil(($gross-$salaryStru->others)/$salaryStru->basic);
					$q->employee->ben_house_rent = $gross - $q->employee->ben_basic - $salaryStru->others;
					$q->employee->ben_medical = $salaryStru->medical;
					$q->employee->ben_transport = $salaryStru->transport;
					$q->employee->ben_food = $salaryStru->food;
				}
				$q->employee->ben_current_salary = $gross;
				$q->inc_promotion = $incrementHistory[$q->associate_id]??'';
				$q->promotion = $promotionHistory[$q->associate_id]??'';
				return $q;
			}
			return null;
		})->sortBy('temp_id');
		unset($data['employees'], $data['line'], $data['floor']);
		$getIncrement = array_filter($getIncrement->toArray());
		$data['incrementWorker'] = collect($getIncrement)->where('emp_type', 3);
		$data['incrementStaff'] = collect($getIncrement)->whereIn('emp_type', [1,2]);
		$data['print_date'] = isset($input['report_print_date'])?date('Y-m-d', strtotime($input['report_print_date'])):date('Y-m-d');
		// dd($data);
		return view('hr.common.increment_letter_bn_en', $data)->render();

	}

	public function gethistory(Request $request,$id)
	{
		// dd($id);
		
        try{
			$emp = DB::table('hr_basic_info_view')
			     ->where('associate_id',$id)
            	->first();

            $increment_history = DB::table('hr_increment_view')
			     ->where('associate_id',$id)
			     ->orderby('effective_date','asc')
            	->get();

            $promotion_history = DB::table('hr_promotion_view')
			     ->where('associate_id',$id)
			     ->orderby('effective_date','asc')
            	->get();
            	
            	// dd($promotion_history);
     

        return view('hr.employee.files.increment_promotion_history', compact('emp','increment_history', 'promotion_history'))->render();
          }catch(\Exception $e){
        	return response(['msg' => $e->getMessage()]);
        }
	}
}
