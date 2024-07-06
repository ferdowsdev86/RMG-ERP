<?php

namespace App\Http\Controllers\Hr\Operation;

use App\Helpers\Custom;
use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\Hr\Area;
use App\Models\Hr\Benefits;
use App\Models\Hr\Department;
use App\Models\Hr\Floor;
use App\Models\Hr\HrMonthlySalary;
use App\Models\Hr\SalaryAdjustMaster;
use App\Models\Hr\SalaryAudit;
use App\Models\Hr\SalaryAuditHistory;
use App\Models\Hr\SalaryIndividualAudit;
use App\Models\Hr\Section;
use App\Models\Hr\Subsection;
use App\Models\Hr\Unit;
use App\Repository\Hr\EmployeeRepository;
use App\Repository\Hr\SalaryRepository;
use App\Services\Common\CommonService;
use App\Services\Finance\FinanceService;
use Auth, DB;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class SalaryProcessController extends Controller
{
    protected $salary;
    protected $employee;
    protected $commService;
    protected $financeService;
    public function __construct(SalaryRepository $salary, EmployeeRepository $employee, CommonService $commService, FinanceService $financeService)
    {
        ini_set('zlib.output_compression', 1);
        $this->salary = $salary;
        $this->employee = $employee;
        $this->commService = $commService;
        $this->financeService = $financeService;
    }

    public function index()
    {
        //
    }
    public function unitWise(Request $request)
    {

        $input = $request->all();
        $input['department'] = $input['department']??'';
        $input['section'] = $input['section']??'';
        $input['subSection'] = $input['subSection']??'';
        $input['month'] = date('m', strtotime($input['month_year']));
        $input['year'] = date('Y', strtotime($input['month_year']));
        // dd($input);
        // return $input;
        try {
            /*$audit = 1;
            $input['unit_id'] = $input['unit'];
            $salaryStatus = SalaryAudit::checkSalaryAuditStatus($input);
            
            if($salaryStatus == null){
                $audit = 0;
            }else{
                if($salaryStatus->initial_audit == null || $salaryStatus->accounts_audit == null || $salaryStatus->management_audit == null){
                    $audit = 0;
                }
            }
            
            if($audit == 0){
                return view('hr.operation.salary.salary_status', compact('salaryStatus', 'input'));
            }*/
            ini_set('zlib.output_compression', 1);

            
            if(!in_array($input['unit'], [14,145])){
                $getUnit = Unit::getUnitNameBangla($input['unit']);
            }else if($input['unit'] == 145){
                $getUnit = 'MBM + MFW +SRT';
            }else if($input['unit'] == 14){
                $getUnit = 'MBM + MFW';
            }else if($input['unit'] == 15){
                $getUnit = 'MBM + SRT';
            }
            
            // ignore line
            $ignore = 1;

            if($input['unit'] != null && $input['department'] == ''  && $input['section'] == ''){
                $ignore = 0;
            }

            if(isset($input['line'])){
                if($input['line'] == 324) $ignore = 0;
            }

            $info = [];
            if(isset($input['area'])){
                $info['area'] = Area::where('hr_area_id',$input['area'])->first()->hr_area_name_bn??'';
            }
            if(isset($input['floor'])){
                $info['floor'] = Floor::where('hr_floor_id',$input['floor'])->first()->hr_floor_name_bn??'';
            }
            if(isset($input['department'])){
                $info['department'] = Department::where('hr_department_id',$input['department'])->first()->hr_department_name_bn??'';
            }
            if(isset($input['section'])){
                $info['section'] = Section::where('hr_section_id',$input['section'])->first()->hr_section_name_bn??'';
            }
            if(isset($input['subSection'])){
                $info['sub_sec'] = Subsection::where('hr_subsec_id',$input['subSection'])->first()->hr_subsec_name_bn??'';
            }
            // employee info
            $employeeData = DB::table('hr_as_basic_info');
            $employeeDataSql = $employeeData->toSql();
            
            // employee bang la info
            $employeeBanData = DB::table('hr_employee_bengali');
            $employeeBanDataSql = $employeeBanData->toSql();

            // employee sub section sql binding
            $subSectionData = DB::table('hr_subsection');
            $subSectionDataSql = $subSectionData->toSql();

            $queryData = DB::table('hr_monthly_salary as s')
            ->where('s.year', $input['year'])
            ->where('s.month', $input['month'])
            ->whereIn('s.unit_id', auth()->user()->unit_permissions())
            ->whereIn('s.location_id', auth()->user()->location_permissions())
            ->whereBetween('s.gross', [$input['min_sal'], $input['max_sal']])
            ->whereNotIn('s.as_id', config('base.ignore_salary'))
            ->when(!empty($input['unit']), function ($query) use($input){
                if(!in_array($input['unit'], [14,145,15])){
                    return $query->where('s.unit_id',$input['unit']);
                }else{
                    if($input['unit'] == 14)
                        $unit = [1,4];
                    else if($input['unit'] == 145)
                        $unit = [1,4,5];
                    else if($input['unit'] == 15)
                        $unit = [1,5];
                    else
                        $unit = [];

                    return $query->whereIn('s.unit_id',$unit);
                }
            })
            ->when(!empty($input['location']), function ($query) use($input){
               return $query->where('s.location_id',$input['location']);
            })
            ->when(!empty($input['employee_status']), function ($query) use($input){
                if($input['employee_status'] == 25){
                    return $query->whereIn('s.emp_status', [2,5]);
                }else{
                   return $query->where('s.emp_status', $input['employee_status']);

                }
            })
            ->when(!empty($input['area']), function ($query) use($input){
               return $query->where('subsec.hr_subsec_area_id',$input['area']);
            })
            
            ->when(!empty($input['department']), function ($query) use($input){
               return $query->where('subsec.hr_subsec_department_id',$input['department']);
            })
            ->when(!empty($input['line']), function ($query) use($input){
               return $query->where('emp.as_line_id', $input['line']);
            })
            ->when(!empty($input['floor']), function ($query) use($input){
               return $query->where('emp.as_floor_id',$input['floor']);
            })
            ->when(!empty($input['section']), function ($query) use($input){
               return $query->where('subsec.hr_subsec_section_id', $input['section']);
            })
            ->when(!empty($input['subSection']), function ($query) use($input){
               return $query->where('s.sub_section_id', $input['subSection']);
            });
            // if($ignore == 1){
            //     $queryData->where( function ($q) use ($ignore){
            //         return  $q->where('emp.as_line_id','!=', 324)
            //             ->orWhereNull('emp.as_line_id');
            //     });
            // }
            
            if(isset($input['otnonot']) && $input['otnonot'] != null){
                $queryData->where('s.ot_status',$input['otnonot']);
            }
            if(isset($input['disbursed']) && $input['disbursed'] != null){
                if($input['disbursed'] == 1){
                    $queryData->where('s.disburse_date', '!=', null);
                }else{
                    $queryData->where('s.disburse_date', null);
                }
            }
            $queryData->leftjoin(DB::raw('(' . $employeeDataSql. ') AS emp'), function($join) use ($employeeData) {
                $join->on('emp.associate_id','s.as_id')->addBinding($employeeData->getBindings());
            });
            $queryData->leftjoin(DB::raw('(' . $subSectionDataSql. ') AS subsec'), function($join) use ($subSectionData) {
                $join->on('subsec.hr_subsec_id','s.sub_section_id')->addBinding($subSectionData->getBindings());
            });
            
            if(!empty($input['pay_status'])){
                // employee benefit sql binding
                $benefitData = DB::table('hr_benefits');
                $benefitData_sql = $benefitData->toSql();
                $queryData->leftjoin(DB::raw('(' . $benefitData_sql. ') AS ben'), function($join) use ($benefitData) {
                    $join->on('ben.ben_as_id','s.as_id')->addBinding($benefitData->getBindings());
                });
                if($input['pay_status'] == "cash"){
                    $queryData->where('s.cash_payable', '>', 0);
                }elseif($input['pay_status'] != 'all'){
                    $queryData->where('s.pay_type',$input['pay_status']);
                }
            }
            

            $queryData->leftjoin(DB::raw('(' . $employeeBanDataSql. ') AS bemp'), function($join) use ($employeeBanData) {
                $join->on('bemp.hr_bn_associate_id','emp.associate_id')->addBinding($employeeBanData->getBindings());
            });
            /*if($ignore == 1){
                $queryData->whereNotIn('emp.as_line_id',[324])->orWhereNull('emp.as_line_id');
            }*/

                
            $queryData->select('s.*', 'emp.as_doj','s.as_id AS associate_id', 's.unit_id AS as_unit_id','s.location_id AS as_location', 's.designation_id AS as_designation_id', 's.ot_status AS as_ot', 'emp.as_section_id', 's.location_id', 'bemp.hr_bn_associate_name', 'emp.as_oracle_code', 'emp.temp_id',DB::raw('s.ot_hour * s.ot_rate as ot_amount'), 'subsec.hr_subsec_area_id AS as_area_id', 'subsec.hr_subsec_department_id AS as_department_id', 'subsec.hr_subsec_section_id AS as_section_id');
            $getSalaryList = $queryData->orderBy('emp.as_oracle_sl', 'asc')->orderBy('emp.temp_id', 'asc')->get();
            // dd($getSalaryList);
            $totalSalary = round($getSalaryList->sum("total_payable"));
            $totalCashSalary = round($getSalaryList->sum("cash_payable"));
            $totalBankSalary = round($getSalaryList->sum("bank_payable"));
            $totalStamp = round($getSalaryList->sum("stamp"));
            $totalTax = round($getSalaryList->sum("tds"));
            $totalOtHour = ($getSalaryList->sum("ot_hour"));
            $totalOTAmount = round($getSalaryList->sum("ot_amount"));
            $totalEmployees = count($getSalaryList);
            // return $totalEmployees;
            $employeeAssociates = collect($getSalaryList)->pluck('associate_id')->toArray();

            // salary adjust
            $salaryAddDeduct = DB::table('hr_salary_add_deduct')
                ->where('year', $input['year'])
                ->where('month', $input['month'])
                ->whereIn('associate_id', $employeeAssociates)
                ->get()->keyBy('associate_id')->toArray();
            $firstDateMonth = $input['year'].'-'.$input['month'].'-01';
            $lastDateMonth = Carbon::parse($firstDateMonth)->endOfMonth()->toDateString();

            $salaryIncrement = DB::table('hr_increment')
            ->select('associate_id','increment_amount')
            ->whereIn('associate_id', $employeeAssociates)
            ->where('effective_date','>=',$firstDateMonth)
            ->where('effective_date','<=', $lastDateMonth)
            ->get()->keyBy('associate_id')->toArray();

            // salary adjustment 
            $salaryAdjust = DB::table('hr_salary_adjust_master AS m')
            ->select(DB::raw("concat(IFNULL(d.date, ''),' ',IFNULL(d.comment, '')) as data"),'m.associate_id','d.*')
            ->where('m.month', $input['month'])
            ->where('m.year', $input['year'])
            ->leftjoin('hr_salary_adjust_details AS d', 'm.id', 'd.salary_adjust_master_id')
            ->get()
            ->groupBy('associate_id', true)
            ->map(function($q){
                return collect($q)->groupBy('type')
                        ->map(function($p){
                            $s = (object) array();
                            $s->sum = collect($p)->sum('amount');
                            $s->days = implode(',', collect($p)->pluck('data')->toArray());

                            return $s;
                        });
            });
            
            // employee designation
            $designation = designation_by_id();
            $getSection = section_by_id();
            // return $designation;

            $locationDataSet = $getSalaryList->toArray();
            // return $locationDataSet;
            if($input['unit'] != null){
                $locationList = array_column($locationDataSet, 'location_id');
                $uniqueLocation = array_unique($locationList);
            }elseif($input['unit'] == null){
                $locationList = array_column($locationDataSet, 'unit_id');
                $uniqueLocation = array_unique($locationList);
            }
            
            $perPage = $input['perpage']??6;
            $locationDataSet = array_chunk($locationDataSet, $perPage, true);
            // dd($uniqueLocatiosn);
            // $title = $getUnit->hr_unit_name_bn;
            $pageHead['current_date']   = date('Y-m-d');
            $pageHead['current_time']   = date('H:i');
            $pageHead['unit_name']      = $getUnit->hr_unit_name_bn??'';
            $pageHead['for_date']       = $input['month_year'];
            $pageHead['floor_name']     = $input['floor']??'';
            $pageHead['month']     = $input['month'];
            $pageHead['year']     = $input['year'];
            $pageHead['totalSalary'] = $totalSalary;
            $pageHead['totalOtHour'] = $totalOtHour;
            $pageHead['totalOTAmount'] = $totalOTAmount;
            $pageHead['totalStamp'] = $totalStamp;
            $pageHead['totalEmployees'] = $totalEmployees;
            $pageHead = (object)$pageHead;
            if($input['unit'] == null){
                
                $view =  view('hr.operation.salary.load_salary_sheet_unit', compact('uniqueLocation', 'getSalaryList', 'pageHead','locationDataSet', 'info', 'salaryAddDeduct', 'designation', 'getSection', 'input', 'salaryIncrement', 'salaryAdjust'))->render();
            }else{
                $view = view('hr.operation.salary.load_salary_sheet', compact('uniqueLocation', 'getSalaryList', 'pageHead','locationDataSet', 'info', 'salaryAddDeduct', 'designation', 'getSection', 'input', 'salaryIncrement', 'salaryAdjust'))->render();
            }

            return response(['view' => $view]);
        } catch (\Exception $e) {
            $bug = $e->getMessage();
            return $bug;
        }
    }

    public function employeeWise(Request $request)
    {
        
        $input = $request->all();
        $input['month'] = date('m', strtotime($input['emp_month_year']));
        $input['year'] = date('Y', strtotime($input['emp_month_year']));
        try {

            
            $info = [];
            
            // employee info
            $employeeData = DB::table('hr_as_basic_info');
            $employeeDataSql = $employeeData->toSql();
            // employee bangla info
            $employeeBanData = DB::table('hr_employee_bengali');
            $employeeBanDataSql = $employeeBanData->toSql();

            // employee sub section sql binding
            $subSectionData = DB::table('hr_subsection');
            $subSectionDataSql = $subSectionData->toSql();

            $queryData = DB::table('hr_monthly_salary as s')
            ->where('s.year', $input['year'])
            ->where('s.month', $input['month'])
            ->whereNotIn('s.as_id', config('base.ignore_salary'))
            ->whereIn('s.as_id', $input['as_id']);
            $queryData->leftjoin(DB::raw('(' . $employeeDataSql. ') AS emp'), function($join) use ($employeeData) {
                $join->on('emp.associate_id','s.as_id')->addBinding($employeeData->getBindings());
            });

            $queryData->leftjoin(DB::raw('(' . $employeeBanDataSql. ') AS bemp'), function($join) use ($employeeBanData) {
                $join->on('bemp.hr_bn_associate_id','emp.associate_id')->addBinding($employeeBanData->getBindings());
            });
            $queryData->leftjoin(DB::raw('(' . $subSectionDataSql. ') AS subsec'), function($join) use ($subSectionData) {
                $join->on('subsec.hr_subsec_id','emp.as_subsection_id')->addBinding($subSectionData->getBindings());
            });
                
            $getSalaryList = $queryData->select('s.*', 'emp.as_doj', 's.ot_status AS as_ot','emp.as_oracle_code', 's.designation_id AS as_designation_id', 'emp.as_location','s.unit_id AS as_unit_id', 'bemp.hr_bn_associate_name', 'subsec.hr_subsec_area_id AS as_area_id', 'subsec.hr_subsec_department_id AS as_department_id', 'subsec.hr_subsec_section_id AS as_section_id')->get();
            // dd($getSalaryList);
            $employeeAssociates = $queryData->select('emp.associate_id')->pluck('emp.associate_id')->toArray();
            // salary adjust
            $salaryAddDeduct = DB::table('hr_salary_add_deduct')
                ->where('year', $input['year'])
                ->where('month', $input['month'])
                ->whereIn('associate_id', $employeeAssociates)
                ->get()->keyBy('associate_id')->toArray();
            $firstDateMonth = $input['year'].'-'.$input['month'].'-01';
            $lastDateMonth = Carbon::parse($firstDateMonth)->endOfMonth()->toDateString();

            $salaryIncrement = DB::table('hr_increment')
            ->select('associate_id','increment_amount')
            ->whereIn('associate_id', $employeeAssociates)
            ->where('effective_date','>=',$firstDateMonth)
            ->where('effective_date','<=', $lastDateMonth)
            ->get()->keyBy('associate_id')->toArray();

            // salary adjustment 
            $salaryAdjust = DB::table('hr_salary_adjust_master AS m')
            ->select(DB::raw("concat(IFNULL(d.date, ''),' ',IFNULL(d.comment, '')) as data"),'m.associate_id','d.*')
            ->where('m.month', $input['month'])
            ->where('m.year', $input['year'])
            ->whereIn('m.associate_id', $employeeAssociates)
            ->leftjoin('hr_salary_adjust_details AS d', 'm.id', 'd.salary_adjust_master_id')
            ->get()
            ->groupBy('associate_id', true)
            ->map(function($q){
                return collect($q)->groupBy('type')
                        ->map(function($p){
                            $s = (object) array();
                            $s->sum = collect($p)->sum('amount');
                            $s->days = implode(',', collect($p)->pluck('data')->toArray());

                            return $s;
                        });
            });

            // employee designation
            $designation = designation_by_id();
            $getSection = section_by_id();
            // return $designation;

            $locationDataSet = $getSalaryList->toArray();
            // return $locationDataSet;
            $locationList = array_column($locationDataSet, 'as_location');
            $uniqueLocation = array_unique($locationList);
            $locationDataSet = array_chunk($locationDataSet, 5, true);
            // $title = $getUnit->hr_unit_name_bn;
            $pageHead['current_date']   = date('Y-m-d');
            $pageHead['current_time']   = date('H:i');
            $pageHead['unit_name']      = '';
            $pageHead['for_date']       = $input['emp_month_year'];
            $pageHead['floor_name']     = '';
            $pageHead['month']     = $input['month'];
            $pageHead['year']     = $input['year'];
            $pageHead = (object)$pageHead;
            if($input['formattype'] == 0){
                $viewPage = 'hr.operation.salary.load_salary_sheet_employee';
            }else{
                $viewPage = 'hr.operation.salary.load_salary_sheet';
            }
            return view($viewPage, compact('uniqueLocation', 'getSalaryList', 'pageHead','locationDataSet', 'info', 'salaryAddDeduct', 'designation', 'getSection', 'input', 'salaryIncrement', 'salaryAdjust'));
        } catch (\Exception $e) {
            $bug = $e->getMessage();
            return $bug;
        }
    }

    public function generate(Request $request)
    {
        try {
            $units = collect(unit_by_id())->pluck('hr_unit_name', 'hr_unit_id');
            if($request->unit != null && $request->month_year != null){
                $input = $request->all();
                $input['unit_id'] = $input['unit'];
                $input['month'] = date('m', strtotime($input['month_year']));
                $input['year'] = date('Y', strtotime($input['month_year']));
                $salaryStatus = SalaryAudit::checkSalaryAuditStatus($input);
                $auditHistory = SalaryAuditHistory::checkSalaryAduitHistory($input);
                return view('hr.operation.salary.aduit_status', compact('salaryStatus', 'input', 'auditHistory'));
            }

            return view('hr.operation.salary.generate', compact('units'));

        } catch (\Exception $e) {
            return $e->getMessage();
            return 'error';
        }
    }

    public function salaryAuditStatus(Request $request)
    {
        $input = $request->all();
        // return $input
        $data['type'] = 'error';
        if($input['month_year'] == ''){
            $data['message'] = 'Something Wrong, please Reload The Page';
            return $data;
        }
        // dd($request->all());
        DB::beginTransaction();
        try {
            $aduit['month'] = date('m', strtotime($input['month_year'])); 
            $aduit['year'] = date('Y', strtotime($input['month_year'])); 
            $aduit['unit_id'] = $input['unit']; 
            $salaryAuditStatus = SalaryAudit::checkSalaryAuditStatus($aduit);
            if($salaryAuditStatus != null){
                if($salaryAuditStatus->initial_audit == null){
                    $aduit['initial_audit'] = Auth::user()->id;
                    $aduit['initial_comment'] = $input['comment'];
                    $aduitHistory['stage'] = 2;
                    // special comment process
                    $getIndividualAudit = SalaryIndividualAudit::getSalaryIndividualAuditMonthStatusWise($aduit, 2);
                    if(count($getIndividualAudit) > 0){
                        $aduitHistory['special_comment'] = $getIndividualAudit->toJson();
                    }
                }elseif($salaryAuditStatus->accounts_audit == null){
                    $aduit['accounts_audit'] = Auth::user()->id;
                    $aduit['accounts_comment'] = $input['comment'];
                    $aduitHistory['stage'] = 3;
                }elseif($salaryAuditStatus->management_audit == null){
                    $aduit['management_audit'] = Auth::user()->id;
                    $aduit['management_comment'] = $input['comment'];
                    $aduitHistory['stage'] = 4;
                }
                if($input['status'] == 1){
                    $salaryAuditStatus->update($aduit);
                }else{
                    $audit = SalaryAudit::findOrFail($salaryAuditStatus->id);
                    $audit->delete();
                    // audit individual
                    // SalaryIndividualAudit::getSalaryIndividualAuditMonthWiseDelete($aduit);
                }
            }else{
                if($input['status'] == 1){
                    $aduit['hr_audit'] = Auth::user()->id;
                    $aduit['hr_comment'] = $input['comment'];
                    $aduitHistory['stage'] = 1;
                    SalaryAudit::create($aduit);
                }
            }
            
            // audit history
            $aduitHistory['month'] = $aduit['month']; 
            $aduitHistory['year'] = $aduit['year']; 
            $aduitHistory['unit_id'] = $input['unit']; 
            $aduitHistory['audit_id'] = Auth::user()->id; 
            $aduitHistory['status'] = $input['status']; 
            $aduitHistory['comment'] = $input['comment'];
            SalaryAuditHistory::create($aduitHistory); 
            // create financial journal
            if($input['status'] == 1){
                $aduitHistory['year_month'] = $aduitHistory['year'].'-'.$aduitHistory['month'];
                if($aduitHistory['stage'] == 2){
                    // provision journal
                    $d = $this->makeHrSalaryProvisionJournal($aduitHistory);
                    // dd($d, $aduitHistory);
                } else if($aduitHistory['stage'] == 3){
                    // final journal
                    // $d = $this->makeHrSalaryJournal($aduitHistory);
                    // dd($aduitHistory);
                }
            }
            // $d = $this->makeHrSalaryProvisionJournal($aduitHistory);
            // dd($d);
            $data['type'] = 'success';
            $data['message'] = 'Audit Successfully Done';
            $unit = $input['unit'];
            $month = $input['month_year'];
            $data['url'] = url('hr/operation/salary-generate?month='.$month.'&unit='.$unit);
            DB::commit();
            return $data;
        } catch (\Exception $e) {
            DB::rollback();
            $data['message'] = $e->getMessage();
            return $data;

        }
    }
    public function individualAudit(Request $request)
    {
        $input = $request->all();
        
        $data['type'] = 'error';
        if($input['month_year'] == '' || $input['as_id'] == ''){
            $data['message'] = 'Something Wrong, please reload the page and try again!';
            return $data;
        }
        try {
            $input['month'] = date('m', strtotime($input['month_year'])); 
            $input['year'] = date('Y', strtotime($input['month_year']));
            $getEmployee = Employee::select('as_id', 'as_unit_id')->where('as_id', $input['as_id'])->first();
            if($getEmployee == null){
                $data['message'] = 'Something Wrong, please reload the page and try again!';
                return $data;
            }
            $input['unit_id'] = $getEmployee->as_unit_id;
            $input['audit_by'] = auth()->user()->id;
            $checkAudit = SalaryIndividualAudit::checkSalaryIndividualAuditStatus($input);
            unset($input['month_year']);
            // return $input;
            if($checkAudit != null){
                $salaryIndividual = SalaryIndividualAudit::findOrFail($checkAudit->id);
                $salaryIndividual->update($input);
                $data['count'] = 0;
            }else{
                SalaryIndividualAudit::create($input);
                $data['count'] = 1;
            }
            if($input['status'] == '1'){
                $data['message'] = 'Audit Passed';
            }else{
                $data['message'] = 'Audit Failed';
            }
            $data['type'] = 'success';
            return $data;
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
            return $data;

        }
        
    }

    public function auditHistory(Request $request, $id)
    {
        $input = $request->all();
        $getHistory = SalaryAuditHistory::findOrFail($id);
        $getIndividualAudit = [];
        if($getHistory != null){
            if($input['status'] == 1){
                $getIndividualAudit = SalaryIndividualAudit::getSalaryIndividualAuditMonthStatusWise($getHistory, $input['status'], ['user']);
            } 
            $getEmployee = Employee::where('as_unit_id', $getHistory->unit_id)->get()->keyBy('as_id');
            return view('hr.operation.salary.audit_history', compact('getHistory', 'getEmployee', 'getIndividualAudit', 'input'));
        }else{
            return "Something Wrong!, Please try again";
        }
        
    }

    public function makeHrSalaryProvisionJournal($request='')
    {
        $getSalary = $this->salary->getSalaryByMonthForUnitJournal($request);
        
        $sum  = (object)[];
        // $sum->totalOt           = $getSalary->where('ot_status', 1)->count();
        // $sum->totalNonot        = $getSalary->where('ot_status', 0)->count();
        // $sum->totalOtHour       = $getSalary->where('ot_status', 1)->sum('ot_hour');
        // $sum->totalGrossPay     = $getSalary->sum('gross');
        $sum->totalOtAdjust     = $getSalary->where('ot_status', 1)->sum('others_adjust')??0;
        $sum->totalNonOtAdjust  = $getSalary->where('ot_status', 0)->sum('others_adjust')??0;
        $sum->totalNonotAmount  = $getSalary->where('ot_status', 0)->sum('total_payable')-$sum->totalNonOtAdjust;
        $sum->totalSalary       = $getSalary->sum('total_payable');
        $sum->tSalaryPayable    = $getSalary->sum('salary_payable');
        $sum->totalCashSalary   = $getSalary->sum('cash_payable');
        $sum->totalBankSalary   = $getSalary->sum('bank_payable');
        $sum->totalStamp        = $getSalary->sum('stamp');
        $sum->totalTax          = $getSalary->sum('tds');
        $sum->totalEmployees    = $getSalary->count();
        $sum->totalAdjust       = $getSalary->sum('others_adjust')??0;
        $sum->totalOTHourAmount = $getSalary->sum(function ($s) {
                                    return ($s->ot_hour * $s->ot_rate);
                                });
        $sum->totalAttBonus     = $getSalary->sum('attendance_bonus')??0;
        $sum->totalOtAmount     = $getSalary->where('ot_status', 1)->sum('total_payable') - ($sum->totalOTHourAmount+$sum->totalOtAdjust + $sum->totalAttBonus);
        $sum->totalIncentive    = $getSalary->sum('incentive_adjust')??0;
        $sum->totalTiffinAmount = $getSalary->sum('tiffin_adjust')??0;
        $sum->totalDinnerAmount = $getSalary->sum('dinner_adjust')??0;
        $sum->totalIftarAmount  = $getSalary->sum('iftar_adjust')??0;
        // department wise staff
        $sum->factoryOtherAdj = $getSalary->where('ot_status', 0)->where('department_id', 65)->sum('others_adjust')??0; // 65 department production
        $sum->mktOtherAdj = $getSalary->where('ot_status', 0)->where('department_id', 53)->sum('others_adjust')??0; // 53 department MARKETING & MERCHANDISING
        $sum->adminOtherAdj = $getSalary->where('ot_status', 0)->whereNotIn('department_id', [65, 53])->sum('others_adjust')??0;
        $sum->factoryAmount = $getSalary->where('ot_status', 0)->where('department_id', 65)->sum('total_payable')-$sum->factoryOtherAdj??0;
        $sum->mktAmount = $getSalary->where('ot_status', 0)->where('department_id', 53)->sum('total_payable')-$sum->mktOtherAdj??0;
        $sum->adminAmount = $getSalary->where('ot_status', 0)->whereNotIn('department_id', [65, 53])->sum('total_payable')-$sum->adminOtherAdj??0;
        // 
        $getUnit = unit_by_id();
        // dd($sum);
        $systemExchangeRates = $this->financeService->current_exchange_rate('USD');
        $costCenterProd = $this->financeService->cost_center_by_unit_dept($request['unit_id'], 65); // 52 = HR department
        if($costCenterProd == null){
            $data['type'] = 'error';
            $data['message'] = 'This Unit '.$getUnit[$request['unit_id']]['hr_unit_name'].' and Department Production cost center not found, Please contract Finance/IT team';
            return $data;
        }
        $costCenterHr = $this->financeService->cost_center_by_unit_dept($request['unit_id'], 52); // 52 = HR department
        if($costCenterHr == null){
            $data['type'] = 'error';
            $data['message'] = 'This Unit '.$getUnit[$request['unit_id']]['hr_unit_name'].' and Department HR cost center not found, Please contract Finance/IT team';
            return $data;
        }
        $costCenterMkt = $this->financeService->cost_center_by_unit_dept($request['unit_id'], 53); // 52 = HR department
        if($costCenterMkt == null){
            $data['type'] = 'error';
            $data['message'] = 'This Unit '.$getUnit[$request['unit_id']]['hr_unit_name'].' and Department MARKETING & MERCHANDISING cost center not found, Please contract Finance/IT team';
            return $data;
        }
        $default_coa = accountDefaultSettings();
        
        //journal
        $journalInfo = [];
        $journalInfo['unit_name'] = $getUnit[$request['unit_id']]['hr_unit_short_name'];
        $journalInfo['unit_id'] = $request['unit_id'];
        $journalInfo['year_month'] = $request['year_month'];
        $journalInfo['exchange_rate_id'] = $systemExchangeRates->id;
        // wages
        if($sum->totalOtAmount > 0){
            $journalInfo['debit'] = [];
            $journalInfo['credit'] = [];
            $journalInfo['name'] = 'Wages';
            $journalInfo['debit'][0]['debit_account_id'] = coa_info('501010201')->id;//$default_coa['cutting_acc_id'];
            $journalInfo['debit'][0]['debit_amount'] = $sum->totalOtAmount;
            $journalInfo['credit'][0]['credit_account_id'] = coa_info('302030202')->id;
            $journalInfo['credit'][0]['credit_amount'] = $sum->totalOtAmount;
            $journalInfo['amount'] = $sum->totalOtAmount;
            $journalInfo['cost_centre_id'] = $costCenterProd->id;
            $journalInfo['company_id'] = $costCenterProd->company_id??0;
            $d = $this->processHrSalaryJournal($journalInfo);
            // dd($d);
        }
        // OT
        if($sum->totalOTHourAmount > 0){
            $journalInfo['debit'] = [];
            $journalInfo['credit'] = [];
            $journalInfo['name'] = 'OT';
            $journalInfo['debit'][0]['debit_account_id'] = coa_info('501010202')->id;
            $journalInfo['debit'][0]['debit_amount'] = $sum->totalOTHourAmount;
            $journalInfo['credit'][0]['credit_account_id'] = coa_info('302030203')->id;
            $journalInfo['credit'][0]['credit_amount'] = $sum->totalOTHourAmount;
            $journalInfo['amount'] = $sum->totalOTHourAmount;
            $journalInfo['cost_centre_id'] = $costCenterProd->id;
            $journalInfo['company_id'] = $costCenterProd->company_id??0;
            $this->processHrSalaryJournal($journalInfo);
        }
        // Salary for factory
        if($sum->factoryAmount > 0){
            $journalInfo['debit'] = [];
            $journalInfo['credit'] = [];
            $journalInfo['name'] = 'Salary for Factory';
            $journalInfo['debit'][0]['debit_account_id'] = coa_info('501010301')->id; // factory
            $journalInfo['debit'][0]['debit_amount'] = $sum->factoryAmount;
            $journalInfo['credit'][0]['credit_account_id'] = coa_info('302030201')->id;
            $journalInfo['credit'][0]['credit_amount'] = $sum->factoryAmount;
            $journalInfo['amount'] = $sum->factoryAmount;
            $journalInfo['cost_centre_id'] = $costCenterProd->id;
            $journalInfo['company_id'] = $costCenterProd->company_id??0;
            $this->processHrSalaryJournal($journalInfo);
        }
        // Salary for General and administrative
        if($sum->adminAmount > 0){
            $journalInfo['debit'] = [];
            $journalInfo['credit'] = [];
            $journalInfo['name'] = 'Salary for Admin';
            $journalInfo['debit'][0]['debit_account_id'] = coa_info('5020101')->id; // admin
            $journalInfo['debit'][0]['debit_amount'] = $sum->adminAmount;
            $journalInfo['credit'][0]['credit_account_id'] = coa_info('302030201')->id;
            $journalInfo['credit'][0]['credit_amount'] = $sum->adminAmount;
            $journalInfo['amount'] = $sum->adminAmount;
            $journalInfo['cost_centre_id'] = $costCenterHr->id;
            $journalInfo['company_id'] = $costCenterHr->company_id??0;
            $this->processHrSalaryJournal($journalInfo);
        }

        // Salary for Selling and distribution 
        if($sum->mktAmount > 0){
            $journalInfo['debit'] = [];
            $journalInfo['credit'] = [];
            $journalInfo['name'] = 'Salary for MKT';
            $journalInfo['debit'][0]['debit_account_id'] = coa_info('5020201')->id; // mkt
            $journalInfo['debit'][0]['debit_amount'] = $sum->mktAmount;
            $journalInfo['credit'][0]['credit_account_id'] = coa_info('302030201')->id;
            $journalInfo['credit'][0]['credit_amount'] = $sum->mktAmount;
            $journalInfo['amount'] = $sum->mktAmount;
            $journalInfo['cost_centre_id'] = $costCenterMkt->id;
            $journalInfo['company_id'] = $costCenterMkt->company_id??0;
            $this->processHrSalaryJournal($journalInfo);
        }
        
        // Salary for all
        /*if($sum->totalNonotAmount > 0){
            $journalInfo['debit'] = [];
            $journalInfo['credit'] = [];
            $journalInfo['name'] = 'Salary';
            $journalInfo['debit'][0]['debit_account_id'] = coa_info('501010301')->id; // factory
            $journalInfo['debit'][0]['debit_amount'] = $sum->factoryAmount;
            $journalInfo['debit'][1]['debit_account_id'] = coa_info('5020101')->id; // admin / not found
            $journalInfo['debit'][1]['debit_amount'] = $sum->adminAmount;
            $journalInfo['debit'][2]['debit_account_id'] = coa_info('5020201')->id; // mkt / not found
            $journalInfo['debit'][2]['debit_amount'] = $sum->mktAmount;
            $journalInfo['credit'][0]['credit_account_id'] = coa_info('302030201')->id;
            $journalInfo['credit'][0]['credit_amount'] = $sum->totalNonotAmount;
            $journalInfo['amount'] = $sum->totalNonotAmount;
            $this->processHrSalaryJournal($journalInfo);
        }*/
        
        // Attendance Bonus
        if($sum->totalAttBonus > 0){
            $journalInfo['debit'] = [];
            $journalInfo['credit'] = [];
            $journalInfo['name'] = 'Attendance Bonus';
            $journalInfo['debit'][0]['debit_account_id'] = coa_info('501010209')->id;
            $journalInfo['debit'][0]['debit_amount'] = $sum->totalAttBonus;
            $journalInfo['credit'][0]['credit_account_id'] = coa_info('302030205')->id;
            $journalInfo['credit'][0]['credit_amount'] = $sum->totalAttBonus;
            $journalInfo['amount'] = $sum->totalAttBonus;
            $journalInfo['cost_centre_id'] = $costCenterProd->id;
            $journalInfo['company_id'] = $costCenterProd->company_id??0;
            $this->processHrSalaryJournal($journalInfo);
        }

        // Production Incentive
        if($sum->totalIncentive > 0){
            $journalInfo['debit'] = [];
            $journalInfo['credit'] = [];
            $journalInfo['name'] = 'Production Incentive';
            $journalInfo['debit'][0]['debit_account_id'] = coa_info('501010203')->id;
            $journalInfo['debit'][0]['debit_amount'] = $sum->totalIncentive;
            $journalInfo['credit'][0]['credit_account_id'] = coa_info('302030204')->id;
            $journalInfo['credit'][0]['credit_amount'] = $sum->totalIncentive;
            $journalInfo['amount'] = $sum->totalIncentive;
            $journalInfo['cost_centre_id'] = $costCenterProd->id;
            $journalInfo['company_id'] = $costCenterProd->company_id??0;
            $this->processHrSalaryJournal($journalInfo);
        }

        // Tiffin Bill
        if($sum->totalTiffinAmount > 0){
            $journalInfo['debit'] = [];
            $journalInfo['credit'] = [];
            $journalInfo['name'] = 'Production Incentive';
            $journalInfo['debit'][0]['debit_account_id'] = coa_info('501010211')->id;
            $journalInfo['debit'][0]['debit_amount'] = $sum->totalTiffinAmount;
            $journalInfo['credit'][0]['credit_account_id'] = coa_info('3020308')->id;
            $journalInfo['credit'][0]['credit_amount'] = $sum->totalTiffinAmount;
            $journalInfo['amount'] = $sum->totalTiffinAmount;
            $journalInfo['cost_centre_id'] = $costCenterProd->id;
            $journalInfo['company_id'] = $costCenterProd->company_id??0;
            $this->processHrSalaryJournal($journalInfo);
        }

        // Dinner Bill
        if($sum->totalDinnerAmount > 0){
            $journalInfo['debit'] = [];
            $journalInfo['credit'] = [];
            $journalInfo['name'] = 'Production Incentive';
            $journalInfo['debit'][0]['debit_account_id'] = coa_info('501010212')->id;
            $journalInfo['debit'][0]['debit_amount'] = $sum->totalDinnerAmount;
            $journalInfo['credit'][0]['credit_account_id'] = coa_info('3020309')->id;
            $journalInfo['credit'][0]['credit_amount'] = $sum->totalDinnerAmount;
            $journalInfo['amount'] = $sum->totalDinnerAmount;
            $journalInfo['cost_centre_id'] = $costCenterProd->id;
            $journalInfo['company_id'] = $costCenterProd->company_id??0;
            $this->processHrSalaryJournal($journalInfo);
        }

        // Iftar Bill
        if($sum->totalIftarAmount > 0){
            $journalInfo['debit'] = [];
            $journalInfo['credit'] = [];
            $journalInfo['name'] = 'Production Incentive';
            $journalInfo['debit'][0]['debit_account_id'] = coa_info('501010213')->id;
            $journalInfo['debit'][0]['debit_amount'] = $sum->totalIftarAmount;
            $journalInfo['credit'][0]['credit_account_id'] = coa_info('3020310')->id;
            $journalInfo['credit'][0]['credit_amount'] = $sum->totalIftarAmount;
            $journalInfo['amount'] = $sum->totalIftarAmount;
            $journalInfo['cost_centre_id'] = $costCenterProd->id;
            $journalInfo['company_id'] = $costCenterProd->company_id??0;
            $this->processHrSalaryJournal($journalInfo);
        }
        
        return 'success';
    }

    public function processHrSalaryJournal($journalInfo)
    {
        $data['type'] = 'success';
        // dd($journalInfo);
        try {
            $description = $journalInfo['unit_name'].' Month of '.$journalInfo['year_month'].' ';
            $journalInfo['des'] = $description.$journalInfo['name'];
            $journalInfo['item_details'] = [
                [
                    'key' => 'unit_id',
                    'value' => $journalInfo['unit_id']
                ],[
                    'key' => 'Unit',
                    'value' => $journalInfo['unit_name']
                ],[
                    'key' => 'Month',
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
                'subject_type' => 'hr_monthly_salary',
            ];
            foreach ($journalInfo['debit'] as $key => $debit) {
                array_push($item_data, [
                    'cost_centre_id' => $journalInfo['cost_centre_id'],
                    'chart_of_account_id' => $debit['debit_account_id'],
                    'debit' => $debit['debit_amount'],
                    'credit' => 0,
                    'narration' => $journalInfo['name'].' :: '.$description,
                    'type' => 'hr_monthly_salary',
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
                    'type' => 'hr_monthly_salary',
                    'source' => ''
                ]);
            }
            $journalDate = $journalInfo['year_month'].'-01 '.date('H:i:s');
            $date = date('Y-m-t H:i:s', strtotime($journalDate));
            
            // dd($item_data);
            $result = $this->financeService->saveLedgerEntries(5, $date, 1, '', $journalInfo['name'], $item_data, $journalInfo['exchange_rate_id'], 0, 0, 0, $journalInfo['company_id'], $json_data);
            
            $data['message'] = 'Successfully journal created';
        } catch (\Exception $e) {
            $data['type'] = 'error';
            $data['message'] = $e->getMessage();
        }
        return $data;
    }
}
