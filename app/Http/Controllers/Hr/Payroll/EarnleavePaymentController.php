<?php

namespace App\Http\Controllers\Hr\Payroll;

use App\Http\Controllers\Controller;
use App\Jobs\ProcessEarnLeave;
use App\Models\Employee;
use App\Models\Hr\Benefits;
use App\Models\Hr\EarnLeaveProcess;
use App\Models\Hr\ElProcessApproval;
use App\Models\Hr\Location;
use App\Models\Hr\Unit;
use App\Repository\Hr\EmployeeRepository;
use Carbon\Carbon;
use DB;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class EarnleavePaymentController extends Controller
{
	protected $employee;
	public function __construct(EmployeeRepository $employee)
	{
	    ini_set('zlib.output_compression', 1);
	    $this->employee = $employee;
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
		$startDate = date('Y-m-d', strtotime($input['year'].'-01-01'));
		$endDate = date('Y-m-t', strtotime($input['year'].'-12-01'));
		$monthYear = date('Y-m', strtotime($endDate));

		try {
			$elProcess = $input;
			$elProcess['month'] = date('m');
			$unit = unit_by_id();
			$result['unitName'] = $unit[$input['unit_id']]['hr_unit_name'];
			// earn leave process check
			$elLeave = EarnLeaveProcess::getCheckElProcess($input);

			if($elLeave != null && $elLeave->as_status == 1){
				toastr()->success($result['unitName'].' - '.$input['year'].' - Earn leave process already proceed!');
				return back();
			}

			if($elLeave == null){
            	$elProcess['created_by'] = auth()->user()->id;
				$input['elProcessId'] = EarnLeaveProcess::create($elProcess)->id;
			}else{
            	$elProcess['updated_by'] = auth()->user()->id;
            	EarnLeaveProcess::where('id', $elLeave->id)->update($elProcess);
				$input['elProcessId'] = $elLeave->id;
            }
			// check approval process
			$getProcess = EarnLeaveProcess::getProcess();
			
            if($getProcess != null && count($getProcess->active_process) > 0){
            	if($elLeave == null){
            		$firstStage = $getProcess->active_process[0];
	                $approval = [
	                    'el_process_id' => $input['elProcessId'],
	                    'process_id' => $firstStage->id,
	                    'user_id' => auth()->user()->id,
	                    'comment' => '',
	                    'position' => 1,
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
				$unit = [1,4,5];
			}else{
				$unit[] = (int)$input['unit_id'];
			}

			$getSalary = DB::table('hr_monthly_salary')
				->select('as_id')
				->where('month', date('m', strtotime($endDate)))
				->where('year', date('Y', strtotime($endDate)))
				//->whereIn('unit_id', $unit)
				->where('ot_status', 1)
				->whereIn('emp_status', [1,6])
				->pluck('as_id')
				->toArray();

			$getEmployee = Employee::select('associate_id', 'as_doj', 'as_ot', 'as_unit_id')
				->whereIn('as_unit_id', $unit)
				->whereIn('as_status', [1,6])
				->get()
				->keyBy('associate_id')
				->toArray();

			$empKey = collect($getEmployee)->keys()->toArray();
			$eligibleEmp = array_intersect($empKey, $getSalary);
			$getElEmp = collect($eligibleEmp)->map(function($q) use ($getEmployee, $endDate){
				$emp = $getEmployee[$q];
				$dojCount = Carbon::parse($emp['as_doj'])->diffInDays($endDate);
				if($dojCount > 364){
					$p = [];
					$p['associate'] = $q;
					$p['status'] = 0;
					return $p;
				}
			});
			$getElEmp = array_filter($getElEmp->toArray());
			$getElEmp = collect($getElEmp)->keyBy('associate');

			// partial eligible list
			$getPartialEmp = DB::table('hr_monthly_salary')
		        ->select('as_id', 'month', 'year', 'ot_status', DB::raw("CONCAT_WS('-', year, month) as month_year"))
		        ->whereIn('unit_id', $unit)
		        ->whereBetween(DB::raw("CONCAT_WS('-', year, month)"), [date('Y-m', strtotime($startDate)), date('Y-m', strtotime($endDate))])
		        ->get()
		        ->groupBy('as_id', true);

	        $data = [];
	        foreach ($getPartialEmp as $key => $value) {
	            $otStatus = collect($value)->pluck('ot_status', 'month_year')->toArray();
	            if(count(array_unique($otStatus)) > 1) {
	                foreach (array_unique($otStatus) as $k => $v) {
	                    if($v == 0){
	                        $data[$key] = [
	                            'associate' => $key,
	                            'month_year' => date('Y-m', strtotime($k)),
	                            'status' => 1
	                        ];
	                    }
	                }
	            }
	        }
	        
	        $getPartialEmp = collect($data)->map(function($q, $k) use ($getEmployee, $endDate){
				$emp = $getEmployee[$k]??'';
				if($emp != ''){
					$dojCount = Carbon::parse($emp['as_doj'])->diffInDays($endDate);
					if($dojCount > 364){
						$q['as_unit_id'] = $emp['as_unit_id'];
						return $q;
					}
				}
			});
			$getPartialEmp = array_filter($getPartialEmp->toArray());
			$result['input'] = $input;
			$getEligibleEmp = array_merge($getElEmp->toArray(), $getPartialEmp);
			if(count($getEligibleEmp) == 0){
				toastr()->error("No employees found in this unit for earn leave!");
            	return back();
			}
			$result['chunkValues'] = array_chunk($getEligibleEmp, 20);
			
        	return view('hr.payroll.earn-leave.process', $result);
        } catch(\Exception $e) {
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

		try {
			$getEl = $this->getElByYear($request);
			
			if(count($getEl) > 0){
	            $getEmployee = collect($this->employee->getEmployeeByAssociateId(['associate_id', 'as_name', 'as_line_id', 'as_floor_id', 'as_oracle_code', 'as_doj', 'as_oracle_sl', 'temp_id', 'as_contact', 'as_gender', 'as_status_date']))->keyBy('associate_id');
	            $dataRow = $this->getElByFilter($request, $getEl, $getEmployee);

	            $getEl = $this->employee->getEmployeeByFilter($request, $dataRow);
	        	$getEl = collect($getEl)->sortBy('serial');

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

            $view = view('hr.payroll.earn-leave.disburse-sheet', $com)->render();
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
        
		$data = DB::table('hr_el_payment')
        ->select('hr_el_payment.*')
        ->whereIn('emp_status', $params['emp_status'])
        ->where('year', $params['year'])
        ->whereIn('unit_id', auth()->user()->unit_permissions())
        ->whereIn('location_id', auth()->user()->location_permissions())
        ->when(isset($params['as_id']) && !empty($params['as_id']), function ($query) use($params){
           return $query->whereIn('associate_id',$params['as_id']);
        })
        ->when(isset($params['disbursed']) && !empty($params['disbursed']), function ($query) use($params){
           if($params['disbursed'] == 1){
                return $query->whereNotNull('disburse_date');
            }else{
                return $query->whereNull('disburse_date');
            }
        })
        ->orderBy('gross', 'desc')
        ->get();

        $benefit = $this->getBenefitData(['bank_no']);

        return collect($data)->map(function($q) use ($benefit){
            $q->bank_no = $benefit[$q->associate_id]->bank_no??'';
            return $q;
        });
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
            $designationGrade = $getDesignation[$q->designation_id]['grade_id']??'';
            
            if($designationGrade == ''){
                $gradeSequence = 0;
                $gradeName = $getDesignation[$q->designation_id]['hr_designation_grade']??'';
            }else{
                $gradeSequence = $getGrade[$designationGrade]->grade_sequence??0;
                $gradeName = $getGrade[$designationGrade]->grade_name??'';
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
        $sum  = (object)[];
        $sum->totalOt          = $data->where('ot_status', 1)->count();
        
        $sum->totalNonot       = $data->where('ot_status', 0)->count();
        $sum->totalNonotAmount = $data->where('ot_status', 0)->sum('total_payable');
        $sum->totalSalary      = $data->sum('total_payable');
        $sum->totalStamp       = $data->sum('stamp');
        $sum->totalEmployees   = $data->count();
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
    		$proApproval = ElProcessApproval::findOrFail($input['approval_id']);
    		$elProcess = EarnLeaveProcess::findOrFail($proApproval->el_process_id);
    		
    		if(auth()->user()->can($proApproval->permission)){
    			$input['unit_id'] = $input['unit'];
    			$getEl = $this->getElByYear($input);
				if(count($getEl) > 0){
		            $getEmployee = collect($this->employee->getEmployeeByAssociateId(['associate_id', 'as_name', 'as_line_id', 'as_floor_id', 'as_oracle_code', 'as_doj', 'as_oracle_sl', 'temp_id', 'as_contact', 'as_gender', 'as_status_date']))->keyBy('associate_id');
		            $dataRow = $this->getElByFilter($input, $getEl, $getEmployee);
		            $getEl = $this->employee->getEmployeeByFilter($input, $dataRow); 
		        }

		        $result = $this->getEarnLeaveSummary($input, $getEl);
		        $result['proApproval'] = $proApproval;
		        $result['elProcess'] = $elProcess;
	            $view = view('hr.payroll.earn-leave.report', $result)->render();
	            return response(['view' => $view]);
    		}else{
    			toastr()->error("No permission to access");
    			return back();
    		}
    	} catch (\Exception $e) {
    		$bug = $e->getMessage();
    		return $bug;
            toastr()->error($bug);
            return back();
    	}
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
                $sum->nonotAmount  = $q->where('ot_status', 0)->sum('total_payable');
                
                $sum->cashPayable  = $q->sum('cash_payable');
                $sum->bankPayable  = $q->sum('bank_payable');
                $sum->stamp        = $q->sum('stamp');
                $sum->totalPayable = $q->sum('total_payable');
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
}