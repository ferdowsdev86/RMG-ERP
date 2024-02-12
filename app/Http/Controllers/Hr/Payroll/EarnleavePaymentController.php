<?php

namespace App\Http\Controllers\Hr\Payroll;

use App\Exports\Hr\DailyReportExport;
use App\Http\Controllers\Controller;
use App\Jobs\ProcessEarnLeave;
use App\Models\Employee;
use App\Models\Hr\Benefits;
use App\Models\Hr\EarnLeaveProcess;
use App\Models\Hr\ElProcessApproval;
use App\Models\Hr\Location;
use App\Models\Hr\Unit;
use App\Repository\Hr\EmployeeRepository;
use App\Services\Common\CommonService;
use App\Services\Finance\FinanceService;
use Carbon\Carbon;
use DB;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class EarnleavePaymentController extends Controller
{
	protected $employee;
	protected $commService;
    protected $financeService;
    
	public function __construct(EmployeeRepository $employee, CommonService $commService, FinanceService $financeService)
	{
	    ini_set('zlib.output_compression', 1);
	    $this->employee = $employee;
	    $this->commService = $commService;
        $this->financeService = $financeService;
	}

	public function index()
	{
		try {
            $unitList = collect(unit_authorization_by_id())->sortByDesc('hr_unit_name')->pluck('hr_unit_name', 'hr_unit_id');
            unset($unitList[5], $unitList[4]);
            $data['unitList'] = $unitList;

        	return view('hr.payroll.earn-leave.index', $data);
        } catch(\Exception $e) {
            return $e->getMessage();
        }
	}

	public function process(Request $request)
	{
		$input = $request->all();
		unset($input['_token']);
		$year = $input['year'];
		$startDate = date('Y-m-d', strtotime($input['year'].'-01-01'));
		$endDate = date('Y-m-t', strtotime($input['year'].'-12-01'));
		$monthYear = date('Y-m', strtotime($endDate));
		DB::beginTransaction();
		try {
			$elProcess = $input;
			$elProcess['month'] = date('m');
			$elProcess['status'] = 0;
			$unit = unit_by_id();
			$result['unitName'] = $unit[$input['unit_id']]['hr_unit_name'];
			// earn leave process check
			$elLeave = EarnLeaveProcess::getCheckElProcess($input);
			$flag = 0;
			if($elLeave != null){
				$flag = 1;
				if($elLeave->status == 2){
					$flag = 0;
				}

				if($elLeave->status == 0 && count($elLeave->process) > 0){
					$lastProcessStatus = collect($elLeave->process)->where('id', $elLeave->process->max('id'))->where('stage_status', 1)->where('status', 0)->first();
					$flag = $lastProcessStatus == null?1:0;

				}
				
				if($flag == 1){
					toastr()->success($result['unitName'].' - '.$input['year'].' - Earn leave process already proceed!');
					return back();
				}else{
					// delete previous el payment 
					DB::table('hr_el_payment')->where('process_id', $elLeave->id)->delete();
				}
			}

			if($elLeave == null){
            	$elProcess['created_by'] = auth()->user()->id;
				$input['elProcessId'] = EarnLeaveProcess::create($elProcess)->id;
			}else{
				if($elLeave->status == 2){
					// delete previous el payment 
					DB::table('hr_el_payment')->where('process_id', $elLeave->id)->delete();
				}
            	$elProcess['updated_by'] = auth()->user()->id;
            	EarnLeaveProcess::where('id', $elLeave->id)->update($elProcess);
				$input['elProcessId'] = $elLeave->id;
            }
			// check approval process
			$getProcess = EarnLeaveProcess::getProcess();
			
            if($getProcess != null && count($getProcess->active_process) > 0){
            	$position = 1;
            	if(isset($elLeave->status) && $elLeave->status == 2){
            		$position = collect($elLeave->process)->max('position') + 1;
            	}
            	if($flag == 0){
            		$firstStage = $getProcess->active_process[0];
	                $approval = [
	                    'el_process_id' => $input['elProcessId'],
	                    'process_id' => $firstStage->id,
	                    'user_id' => auth()->user()->id,
	                    'comment' => '',
	                    'position' => $position,
	                    'stage_status' => $firstStage->serial,
	                    'permission' => $firstStage->permission,
	                ];

	                ElProcessApproval::insertOrIgnore($approval);
            	}
            }else{
            	$elProcess['status'] = 1;
            	$elProcess['updated_by'] = auth()->user()->id;
            	EarnLeaveProcess::where('id', $elLeave->id)->update($elProcess);
				$input['elProcessId'] = $elLeave->id;
            }
			
			if($input['unit_id'] == 1){
				$unit_id = [1,4,5];
			}else{
				$unit_id[] = (int)$input['unit_id'];
			}

			$getEmployee = Employee::select('associate_id', 'as_doj', 'as_ot', 'as_unit_id')
				->whereIn('as_unit_id', $unit_id)
				->whereIn('as_status', [1,6])
				// ->where('as_ot', 1)
				->get()
				->keyBy('associate_id')
				->toArray();
			// last month OT list
			$getSalary = DB::table('hr_monthly_salary')
				->select('as_id')
				->where('month', date('m', strtotime($endDate)))
				->where('year', date('Y', strtotime($endDate)))
				->whereIn('unit_id', $unit_id)
				->where('ot_status', 1)
				->whereIn('emp_status', [1,6])
				->pluck('as_id')
				->toArray();

			$getEmployeeData = collect($getEmployee)->where('as_ot', 1)->all();
			$getEmpId = collect($getEmployeeData)->pluck('associate_id')->toArray();
			$eligibleEmp = array_merge($getSalary, $getEmpId);
			$eligibleEmp = array_unique($eligibleEmp);

			$getElEmp = collect($eligibleEmp)->map(function($q) use ($getEmployee, $endDate){
				$emp = $getEmployee[$q]??'';
				if($emp != ''){
					$dojCount = Carbon::parse($emp['as_doj'])->diffInDays($endDate);
					if($dojCount > 363){
						$p = [];
						$p['associate'] = $q;
						$p['status'] = 0;
						return $p;
					}
				}
			});
			$getElEmp = array_filter($getElEmp->toArray());
			// $getElEmp = array_keys($getElEmp);
			
			// partial eligible list
			$getPartialEmp = DB::table('hr_monthly_salary')
		        ->select('as_id', 'month', 'year', 'ot_status', 'gross', 'basic', 'house', 'medical', 'transport', 'food', 'designation_id', DB::raw("CONCAT_WS('-', year, month) as month_year"))
		        ->whereIn('unit_id', $unit_id)
		        ->whereBetween(DB::raw("CONCAT_WS('-', year, month)"), [date('Y-m', strtotime($startDate)), date('Y-m', strtotime('-1 month'))])
		        ->get()
		        ->groupBy('as_id', true);
		        // dd($getPartialEmp);
		    $getPartialEmp = collect($getPartialEmp)->map(function($q, $k)use($getEmployee, $year){
		    	if(isset($getEmployee[$k])){
		    		$d = collect($q)->where('year', $year)->where('ot_status', 1)->first();
		    		if($d != ''){
		    			return $q;
		    		}
		    	}
		    });
		    $getPartialEmp = array_filter($getPartialEmp->toArray());
		    // dd($getPartialEmp);
		    // dd($getPartialEmp['19J500284O']);
	        $data = [];
	        foreach ($getPartialEmp as $key => $value) {
	            $otStatus = collect($value)->pluck('ot_status', 'month_year')->toArray();
	            if(count(array_unique($otStatus)) > 1) {
	                foreach (array_unique($otStatus) as $k => $v) {
	                    if($v == 0){

	                    	$emp = $getEmployee[$key]??'';
							if($emp != ''){
								$dojCount = Carbon::parse($emp['as_doj'])->diffInDays($endDate);
								$otMonthYear = date('Y-m', strtotime('-1 month', strtotime($k.'-01')));
								$endMonthYear = date('Y-m-t', strtotime('-1 month', strtotime($k.'-01')));
								$otMonth = date('m', strtotime($otMonthYear.'-01'));
		                    	$otYear = date('Y', strtotime($otMonthYear.'-01'));
		                    	$empData = $getPartialEmp[$key];
		                    	$salary = collect($empData)->where('month', $otMonth)->where('year', $otYear)->first()??'';
								if($dojCount > 364){
									if($endMonthYear > $endDate){
										$otMonthYear = date('Y-m', strtotime($endDate));
									}
			                    	
			                        $data[$key] = [
			                            'associate' => $key,
			                            // 'month_year' => date('Y-m', strtotime($k)),
			                            'month_year' => $otMonthYear,
			                            'gross' => $salary->gross??0,
			                            'basic' => $salary->basic??0,
			                            'house' => $salary->house??0,
			                            'medical' => $salary->medical??0,
			                            'food' => $salary->food??0,
			                            'transport' => $salary->transport??0,
			                            'designation_id' => $salary->designation_id??'',
			                            'status' => 1,
			                            'as_unit_id' => $emp['as_unit_id']
			                        ];
								}
							}
	                    }
	                }
	            }
	        }
	        
			$result['input'] = $input;
			$getEligibleEmp = array_merge($getElEmp, $data);
			
			if(count($getEligibleEmp) == 0){
				DB::rollback();
				toastr()->error("No employees found in this unit for earn leave!");
            	return back();
			}
			$result['chunkValues'] = array_chunk($getEligibleEmp, 20);
			DB::commit();
        	return view('hr.payroll.earn-leave.process', $result);
        } catch(\Exception $e) {
        	DB::rollback();
            $bug = $e->getMessage();
            toastr()->error($bug);
            return back();
        }
	}

	public function generate(Request $request)
	{
		$input = $request->all();
		try {
			$queue = (new ProcessEarnLeave($input['params'], $input['getdata']))
		        ->delay(Carbon::now()->addSeconds(2));
		        dispatch($queue);

		    return 'success';    
		} catch (\Exception $e) {
			DB::table('error')->insert(['msg' => $input['params']['unit_id'].'-'.$input['params']['year'].' - earn leave - '.$e->getMessage()]);
			return 'error';
		}
	}

	public function disburse()
	{
		
        if(auth()->user()->hasRole('Buyer Mode')){
            // return redirect('hrm/operation/salary-sheet');
        }

        try {
            $unitList = collect(unit_by_id())->pluck('hr_unit_name', 'hr_unit_id');
            $data['unitList'] = $unitList;

            $data['locationList']  = collect(location_by_id())->pluck('hr_location_name', 'hr_location_id');
            $data['areaList']      = collect(area_by_id())->pluck('hr_area_name', 'hr_area_id');
            $data['salaryMin']     = 0;
            $data['salaryMax']     = Benefits::getSalaryRangeMax();
            
            return view('hr.payroll.earn-leave.disburse', $data);
        } catch(\Exception $e) {
            return back()->with($e->getMessage());
        }
	}

	public function disburseSheet(Request $request)
	{
		$input = $request->all();

		$com['elList'] = [];
		try {
			$getEl = $this->getElByYear($request);
			$disburseDate = '';
			if(count($getEl) > 0){
				$elProIndex= array_key_first($getEl->toArray());
				$elProId = $getEl[$elProIndex]->process_id;
				$disburseDate = EarnLeaveProcess::where('id', $elProId)->pluck('disburse_date')->first()??'';
				
	            $getEmployee = collect($this->employee->getEmployeeByAssociateId(['associate_id', 'as_name', 'as_line_id', 'as_floor_id', 'as_oracle_code', 'as_doj', 'as_oracle_sl', 'temp_id', 'as_contact', 'as_gender', 'as_status_date']))->keyBy('associate_id');
	            $dataRow = $this->getElByFilter($request, $getEl, $getEmployee);

	            $getEl = $this->employee->getEmployeeByFilter($request, $dataRow);
	        	$getEl = collect($getEl)->sortBy('temp_id');

	        	$getEmpIds = collect($getEl)->pluck('associate_id');
	            $per_page = $request->perpage??6;
	            $com['elList'] = collect($getEl)
                        ->groupBy('as_unit_id',true)
                        ->map(function($q) use ($per_page){
                            return collect($q)->groupBy('as_location',true)
                            ->map(function($p) use ($per_page) {
                                return collect($p)->chunk($per_page);
                            });
                        })
                        ->all();
                $com['sum'] = $this->makeSummaryEl($getEl);
	            // employee bangla name
	            $com['empBangla'] = DB::table('hr_employee_bengali')
	            ->whereIn('hr_bn_associate_id', $getEmpIds)
	            ->pluck('hr_bn_associate_name', 'hr_bn_associate_id');
	           	
	        }
	        $com['disburseDate']= $disburseDate;
	        $com['input']       = $request->all();
            $com['unit']        = unit_by_id();
            $com['location']    = location_by_id();
            $com['line']        = line_by_id();
            $com['floor']       = floor_by_id();
            $com['department']  = department_by_id();
            $com['designation'] = designation_by_id();
            $com['section']     = section_by_id();
            $com['subSection']  = subSection_by_id();
            $com['area']        = area_by_id();
            if($input['sheet'] == 0){
            	$view = view('hr.payroll.earn-leave.disburse-sheet', $com)->render();
            }else{
            	$view = view('hr.payroll.earn-leave.payslip', $com)->render();
            }
            return response(['view' => $view]);
        } catch (\Exception $e) {
            return $e->getMessage();
            return 'error';
        }
	}

	public function getElByYear($params)
	{
		if(isset($params['emp_status']) && $params['emp_status'][0] != null){
            if($params['emp_status'][0] == 25){
	            $params['emp_status'] = [2,5];
	        }else{
	            $params['emp_status'] = $params['emp_status']??[1,6];
	        }
        }else{
            $params['emp_status'] = [1,6];
        }
        
		return DB::table('hr_el_payment')
        ->select('hr_el_payment.*')
        ->whereIn('emp_status', $params['emp_status'])
        ->where('year', $params['year'])
        ->whereIn('unit_id', auth()->user()->unit_permissions())
        ->whereIn('location_id', auth()->user()->location_permissions())
        ->when(isset($params['as_id']) && !empty($params['as_id']), function ($query) use($params){
           return $query->whereIn('associate_id',$params['as_id']);
        })
        ->orderBy('gross', 'desc')
        ->get();
    }

    public function getBenefitData($selected=''){
        $query = DB::table('hr_benefits')
        ->select('ben_as_id');
        if($selected != null){
            $query->addSelect($selected);
        }
        return $query->get()->keyBy('ben_as_id');

    }

    public function getElByFilter($input, $dataRow, $employee)
    {
        $subSection = subSection_by_id();
        $getGrade = designation_grade_by_id();
        $getDesignation = designation_by_id();
        
        return collect($dataRow)->map(function($q) use ($subSection, $employee, $getGrade, $getDesignation) {
            /*$designationGrade = $getDesignation[$q->designation_id]['grade_id']??'';
            if($designationGrade == ''){
                $gradeSequence = 0;
                $gradeName = $getDesignation[$q->designation_id]['hr_designation_grade']??'';
            }else{
                $gradeSequence = $getGrade[$designationGrade]->grade_sequence??0;
                $gradeName = $getGrade[$designationGrade]->grade_name??'';
            }*/
            if($q->grade_id != '0' && $q->grade_id != null && $q->grade_id != ''){
                $gradeSequence = $getGrade[$q->grade_id]->grade_sequence??0;
                $gradeName = $getGrade[$q->grade_id]->grade_name??'';
            }else{
                $gradeSequence = 0;
                $gradeName = '';
            }

            $q->as_section_id = $subSection[$q->sub_section_id]['hr_subsec_section_id']??'';
            $q->as_department_id = $subSection[$q->sub_section_id]['hr_subsec_department_id']??'';
            $q->as_area_id = $subSection[$q->sub_section_id]['hr_subsec_area_id']??'';
            $q->as_name = $employee[$q->associate_id]->as_name??'';

            $q->as_oracle_code = $employee[$q->associate_id]->as_oracle_code??'';
            $q->as_oracle_sl = $employee[$q->associate_id]->as_oracle_sl??'';
            $q->temp_id = $employee[$q->associate_id]->temp_id??'';
            $q->as_line_id = $employee[$q->associate_id]->as_line_id??'';
            $q->as_floor_id = $employee[$q->associate_id]->as_floor_id??'';
            $q->as_contact = $employee[$q->associate_id]->as_contact??'';
            $q->as_unit_id = $q->unit_id;
            $q->as_location = $q->location_id;
            $q->as_doj = $employee[$q->associate_id]->as_doj??'';
            $q->as_subsection_id = $q->sub_section_id;
            $q->as_designation_id = $q->designation_id;
            
            $q->serial = $q->as_oracle_sl.$q->temp_id;
            $q->service_length = Carbon::createFromFormat('Y-m-d', $q->as_doj)->diff(Carbon::now())->format('%y');
            if(isset($employee[$q->associate_id]->as_gender)){
                $q->as_gender = $employee[$q->associate_id]->as_gender;
            }
            if(isset($employee[$q->associate_id]->as_status_date)){
                $q->as_status_date = $employee[$q->associate_id]->as_status_date;
            }
            $q->grade_sequence = $gradeSequence;
            $q->grade_name = $gradeName;

            unset($q->unit_id, $q->location_id, $q->sub_section_id, $q->designation_id);
            return $q;
        });
    }

    public function makeSummaryEl($data)
    {
        $data = collect($data);
        // dd($data);
        $sum  = (object)[];
        // OT  employee summery
        $sum->totalOt       = $data->where('ot_status', 1)->count();
        $sum->totalOtAmount = $data->where('ot_status', 1)->sum('total_payable');
        // Non-OT employee summery
        $sum->totalNonot       = $data->where('ot_status', 0)->count();
        $sum->totalNonOtAmount = $data->where('ot_status', 0)->sum('total_payable');
        // Active employee summery
        $sum->totalActive       = $data->where('emp_status', 1)->count();
        $sum->totalActiveAmount = $data->where('emp_status', 1)->sum('total_payable');
        // Maternity employee summery
        $sum->totalMaternity       = $data->where('emp_status', 6)->count();
        $sum->totalMaternityAmount = $data->where('emp_status', 6)->sum('total_payable');
        // cash part summery
        $cash = $data->where('cash_payable', '>', 0);
        $sum->totalCash        = $cash->count();
        $sum->totalCashPayable = $cash->sum('cash_payable');
        // bank part summery
        $sum->totalBankPayable = $data->sum('bank_payable');
        // amount details
        $sum->totalEl        = $data->sum('total_payable');
        $sum->totalStamp     = $data->sum('stamp');
        $sum->totalEmployees = $data->count();
        
        $group = collect($data)
            ->whereIn('pay_status', [2,3])
            ->groupBy('pay_type', true)
            ->map(function($q){
                $p = (object)[];
                $p->emp = collect($q)->count();
                $p->amount = collect($q)->sum('bank_payable');
                return $p;
            })->all();
        $sum->payment_group = $group;
        
        return $sum;
    }

    public function approval($id)
    {
    	try {
    		$data['proApproval'] = ElProcessApproval::findOrFail($id);
    		$data['elProcess'] = EarnLeaveProcess::findOrFail($data['proApproval']->el_process_id);
    		$data['unitList'] = unit_by_id();
    		$data['locationList'] = collect(location_by_id())->pluck('hr_location_name', 'hr_location_id');
    		$data['areaList'] = collect(area_by_id())->pluck('hr_area_name', 'hr_area_id');
    		if(auth()->user()->can($data['proApproval']->permission) && $data['elProcess']->status == 0 && $data['proApproval']->status == 0){
	            return view('hr.payroll.earn-leave.approval_process', $data);
    		}else{
    			toastr()->error("No permission to access");
    			return back();
    		}
    	} catch (\Exception $e) {
    		$bug = $e->getMessage();
            toastr()->error($bug);
            return back();
    	}
    }

    public function report(Request $request)
    {
    	try {
    		$input = $request->all();
    		$input['location'] = !isset($input['location'])?[]:$input['location'];
    		$proApproval = ElProcessApproval::findOrFail($input['approval_id']);
    		
    		$input['unit_id'] = $input['unit'];
    		
    		if(auth()->user()->can($proApproval->permission)){
		        $result = $this->getELReport($input);

		        $elProcess = EarnLeaveProcess::findOrFail($proApproval->el_process_id);
		        $result['proApproval'] = $proApproval;
		        $result['elProcess'] = $elProcess;
		        $result['report_type'] = 'approval';
		        
		        if(isset($input['export']) && $input['export'] == 'excel'){
		            $filename = 'el report - '.$input['year'];
		            $filename .= '.xlsx';
		            return Excel::download(new DailyReportExport($result, 'el_report'), $filename);
		        }
	            $view = view('hr.payroll.earn-leave.report', $result)->render();
	            return response(['type'=>'success', 'view' => $view, 'format'=>$input['report_format']]);
    		}else{
    			return response(['type'=>'error', 'message' => 'No permission to access']);
    		}
    	} catch (\Exception $e) {
    		$bug = $e->getMessage();
            return response(['type'=>'error', 'message' => $bug]);
    	}
    }

    public function getELReport($input)
    {
    	$getEl = $this->getElByYear($input);
		if(count($getEl) > 0){
            $getEmployee = collect($this->employee->getEmployeeByAssociateId(['associate_id', 'as_name', 'as_line_id', 'as_floor_id', 'as_oracle_code', 'as_doj', 'as_oracle_sl', 'temp_id', 'as_contact', 'as_gender', 'as_status_date']))->keyBy('associate_id');
            $dataRow = $this->getElByFilter($input, $getEl, $getEmployee);
            $getEl = $this->employee->getEmployeeByFilter($input, $dataRow); 
        }

        return $this->getEarnLeaveSummary($input, $getEl);
    }

    public function getEarnLeaveSummary($input, $data)
    {
    	$result['summary'] = $this->makeSummaryEl($data);
    	$list = collect($data)
                ->groupBy($input['report_group'],true);
        if(!empty($input['selected'])){
            $input['report_format'] = 0;
        }
        if($input['report_format'] == 1){
            $list = $list->map(function($q){
                $q = collect($q);
                $sum  = (object)[];
                $sum->ot           = $q->where('ot_status', 1)->count();
                $sum->nonot        = $q->where('ot_status', 0)->count();
                $sum->total_emp    = $q->count();
                $sum->nonot_amount  = $q->where('ot_status', 0)->sum('total_payable');
                $sum->ot_amount  = $q->where('ot_status', 1)->sum('total_payable');
                
                $sum->cash_payable  = $q->sum('cash_payable');
                $sum->bank_payable  = $q->sum('bank_payable');
                $sum->stamp        = $q->sum('stamp');
                $sum->total_payable = $q->sum('total_payable');
                return $sum;
            })->all();
        }

        $result['uniqueGroup'] = $list;
        $result['input']       = $input;
        $result['format']      = $input['report_group'];
        $result['unit']        = unit_by_id();
        $result['location']    = location_by_id();
        $result['line']        = line_by_id();
        $result['floor']       = floor_by_id();
        $result['department']  = department_by_id();
        $result['designation'] = designation_by_id();
        $result['section']     = section_by_id();
        $result['subSection']  = subSection_by_id();
        $result['area']        = area_by_id();
        return $result;
    }

    public function approvalProcess(Request $request)
    {
    	$input = $request->all();
    	$elProcess = EarnLeaveProcess::getCheckElProcess($input);
    	$getProcess = EarnLeaveProcess::getProcess();
    	$message = '';
    	$type = 'error';
    	DB::beginTransaction();
    	try {
    		if($elProcess != '' && $elProcess->status == 0){
	    		$proApproval = ElProcessApproval::where('el_process_id', $elProcess->id)
	    						->where('status', 0)->first();
	    		if($proApproval != ''){
	    			$procesStatus = 0;
		    		if($input['status'] == 1){
			    		$approvalProcess = collect($getProcess->active_process)->groupBy('permission', true)->map(function($q){
			    			return $q->first();
			    		});
			    		$approvalProcessKeys = array_keys($approvalProcess->toArray());
			    		$currentStatus = $approvalProcess[$proApproval->permission]->approval_emp_type??'';
			    		if($currentStatus != ''){
			    			// final stage
			    			$procesStatus = 1;
			    			
			    		}else{
			    			// continue process
			    			$nextPermission = $approvalProcessKeys[array_search($proApproval->permission,$approvalProcessKeys)+1];
		                    $nextProcess = $approvalProcess[$nextPermission];

		                    if($nextProcess != null){
		                        $approval = [
				                    'el_process_id' => $proApproval->el_process_id,
				                    'process_id' => $nextProcess['id'],
				                    'user_id' => auth()->user()->id,
		                            'status' => 0,
		                            'position' => ($proApproval->position + 1),
		                            'stage_status' => $nextProcess['serial'],
		                            'permission' => $nextProcess['permission']
				                ];

				                ElProcessApproval::insertOrIgnore($approval);
		                    }
			    		}
			    		// update current status
			    		
				    	$approvalStatus = 1;
			    	}else{
			    		// reject process
			    		$approvalStatus = 2;
			    		$procesStatus = 2;
			    	}

			    	//
			    	if($procesStatus > 0){

			    		EarnLeaveProcess::where('id', $elProcess->id)
							->update([
								'status' => $procesStatus,
								'updated_by' => auth()->user()->id
							]);
			    	} 
			    	// dd($proApproval->id, $approvalStatus);
			    	// 
			    	ElProcessApproval::where('id', $proApproval->id)
			    		->update([
			    			'status' => $approvalStatus,
			    			'comment' => $input['comment'],
			    			'user_id' => auth()->user()->id
			    		]);
			    	// journal process
			    	if($procesStatus == 1){
			    		// 
			    		$d = $this->makeHrELJournal($input, $elProcess);
			    		
			    	}
			    	$message = 'Successfully Process';
			    	$type = 'success';
	    		}else{
	    			$message = 'Something wrong process, please contact for IT Department!';
	    		}
	    	}else{
	    		$message = 'Something wrong, please reload this page!';
	    	}
	    	// dd('done');
	    	DB::commit();
	    	return response(['type'=>$type, 'message'=>$message]);

    	} catch (\Exception $e) {
    		DB::rollback();
    		return response(['type'=>$type, 'message'=>$e->getMessage()]);
    	}
    }

    public function elIndex(Request $request)
    {
    	if(auth()->user()->hasRole('Buyer Mode')){
            // return redirect('hrm/reports/monthly-salary');
        }
    	$data['year'] = $request->year??date('Y', strtotime('-1 year'));
        $data['salaryMax'] = Benefits::getSalaryRangeMax();
    	return view('hr.reports.earn_leave.index', $data);
    }

    public function elReport(Request $request)
    {
    	try {
    		$input = $request->all();
    		$input['year'] = $request->el_year??$input['year'];
    		$input['unit_id'] = $input['unit'];
		    $result = $this->getELReport($input);
	        if(isset($input['export']) && $input['export'] == 'excel'){
	            $filename = 'el report - '.$input['year'];
	            $filename .= '.xlsx';
	            return Excel::download(new DailyReportExport($result, 'el_summery_report'), $filename);
	        }
            
            return view('hr.reports.earn_leave.report', $result)->render();
    		
    	} catch (\Exception $e) {
    		$bug = $e->getMessage();
    		return $bug;
    		// return 'error';
            return response(['type'=>'error', 'message' => $bug]);
    	}
    }

    public function makeHrELJournal($input, $elProcess)
    {
    	// dd($input, $elProcess);
    	$getEl = DB::table('hr_el_payment as s')
    		->select('associate_id', 'ot_status', 'gross', 'total_payable', 'subsec.hr_subsec_department_id as department_id')
    		->leftJoin('hr_subsection as subsec', 's.sub_section_id', 'subsec.hr_subsec_id')
    		->where('year', $input['year'])
    		->where('unit_id', $input['unit_id'])
    		->get();
    	$sum  = (object)[];
    	$sum->factoryWorkerAmount = $getEl->where('ot_status', 1)->sum('total_payable')??0;
    	$sum->factoryStaffAmount = $getEl->where('ot_status', 0)->where('department_id', 65)->sum('total_payable')??0;
    	$sum->adminStaffAmount = $getEl->where('ot_status', 0)->whereNotIn('department_id', [65])->sum('total_payable')??0;
    	$sum->totalAmount = $getEl->sum('total_payable')??0;
    	$getUnit = unit_by_id();
        
        $systemExchangeRates = $this->financeService->current_exchange_rate('USD');
        $costCenter = $this->financeService->cost_center_by_unit_dept($input['unit_id'], 52); // 52 = HR department
        if($costCenter == null){
            $data['type'] = 'error';
            $data['message'] = 'This Unit '.$getUnit[$input['unit_id']]['hr_unit_name'].' and Department HR cost center not found, Please contract Finance/IT team';
            return $data;
        }
        $default_coa = accountDefaultSettings();
        //journal
        $journalInfo = [];
        $journalInfo['unit_name'] = $getUnit[$input['unit_id']]['hr_unit_short_name'];
        $journalInfo['year_month'] = $input['year'];
        $journalInfo['cost_centre_id'] = $costCenter->id;
        $journalInfo['company_id'] = $costCenter->company_id??0;
        $journalInfo['exchange_rate_id'] = $systemExchangeRates->id;
        
        // Earn Leave
        if($sum->totalAmount > 0){
            $journalInfo['debit'] = [];
            $journalInfo['credit'] = [];
            $journalInfo['name'] = 'Earn Leave';
            $journalInfo['debit'][0]['debit_account_id'] = coa_info('501010206')->id; // Earned Leave Worker
            $journalInfo['debit'][0]['debit_amount'] = $sum->factoryWorkerAmount;
            $journalInfo['debit'][1]['debit_account_id'] = coa_info('501010302')->id; // Earned Leave Prod Staff
            $journalInfo['debit'][1]['debit_amount'] = $sum->factoryStaffAmount;
            $journalInfo['debit'][2]['debit_account_id'] = coa_info('5020106')->id; // Earned Leave
            $journalInfo['debit'][2]['debit_amount'] = $sum->adminStaffAmount;
            $journalInfo['credit'][0]['credit_account_id'] = coa_info('302030207')->id; // Provisions for Earn Leave
            $journalInfo['credit'][0]['credit_amount'] = $sum->totalAmount;
            $journalInfo['amount'] = $sum->totalAmount;
            $this->processHrSalaryJournal($journalInfo);
        }
        
        return 'success';
    }

    public function processHrSalaryJournal($journalInfo)
    {
        $data['type'] = 'success';
        // dd($journalInfo);
        try {
            $description = $journalInfo['unit_name'].' Year of '.$journalInfo['year_month'].' ';
            $journalInfo['des'] = $description.$journalInfo['name'];
            $journalInfo['item_details'] = [
                [
                    'key' => 'Unit',
                    'value' => $journalInfo['unit_name']
                ],[
                    'key' => 'Year',
                    'value' => $journalInfo['year_month']
                ],[
                    'key' => 'Amount',
                    'value' => $journalInfo['amount']
                ]
            ];
            
            $json_details = $journalInfo['item_details'];
            $item_data = [];
            $json_data = (object)[
                'source_point' => $journalInfo['des'],
                'show_json_data' => 1,
                'details' => $json_details,
                'subject_id' => '',
                'subject_type' => 'hr_el_payment',
            ];
            foreach ($journalInfo['debit'] as $key => $debit) {
                array_push($item_data, [
                    'cost_centre_id' => $journalInfo['cost_centre_id'],
                    'chart_of_account_id' => $debit['debit_account_id'],
                    'debit' => $debit['debit_amount'],
                    'credit' => 0,
                    'narration' => $journalInfo['name'].' :: '.$description,
                    'type' => 'hr_el_payment',
                    'source' => '',
                ]);
            }
            
            foreach ($journalInfo['credit'] as $key => $credit) {
                array_push($item_data, [
                    'cost_centre_id' => $journalInfo['cost_centre_id'],
                    'chart_of_account_id' => $credit['credit_account_id'],
                    'debit' => 0,
                    'credit' => $credit['credit_amount'],
                    'narration' => $journalInfo['name'].' :: '.$description,
                    'type' => 'hr_el_payment',
                    'source' => ''
                ]);
            }
            // dd($item_data);
            $result = $this->financeService->saveLedgerEntries(5, date('Y-m-d H:i:s'), 1, '', $journalInfo['name'], $item_data, $journalInfo['exchange_rate_id'], 0, 0, 0, $journalInfo['company_id'], $json_data);
            
            $data['message'] = 'Successfully journal created';
        } catch (\Exception $e) {
            $data['type'] = 'error';
            $data['message'] = $e->getMessage();
        }
        return $data;
    }
}