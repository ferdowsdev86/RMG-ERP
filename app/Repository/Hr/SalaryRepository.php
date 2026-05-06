<?php

namespace App\Repository\Hr;

use App\Contracts\Hr\SalaryInterface;
use Illuminate\Support\Facades\Schema;
use App\Models\Employee;
use App\Models\Hr\AttendanceBonusConfig;
use App\Models\Hr\Benefits;
use App\Models\Hr\HrMonthlySalary;
use App\Models\Hr\PartialSalary;
use App\Models\Hr\SalaryAddDeduct;
use App\Models\Hr\SalaryAdjustDetails;
use App\Models\Hr\SalaryAdjustMaster;
use App\Models\Hr\Unit;
use App\Repository\Hr\AttendanceProcessRepository;
use App\Services\Finance\FinanceService;
use Carbon\Carbon;
use DB;
use Illuminate\Support\Collection;

class SalaryRepository implements SalaryInterface
{
    public $attProcess;
    protected $financeService;
    public function __construct(AttendanceProcessRepository $attProcess, FinanceService $financeService)
    {
        ini_set('zlib.output_compression', 1);
        $this->attProcess = $attProcess;
        $this->financeService = $financeService;

    }
    public function getSalaryReport($input, $data)
    {
        $result['summary']      = $this->makeSummarySalary($data);
        if(isset($input['salary_report_type']) && $input['salary_report_type'] == 'all' && $input['report_format'] == 0){
            $list = collect($data)->groupBy('ot_status',true);;
        }else{
            $list = collect($data)
                ->groupBy($input['report_group'],true);
        }
        
        if(!empty($input['selected'])){
            $input['report_format'] = 0;
        }
        if($input['report_format'] == 1){
            $list = $list->map(function($q){
                $q = collect($q);
                $sum  = (object)[];
                $sum->ot            = $q->where('ot_status', 1)->count();
                
                $sum->nonot         = $q->where('ot_status', 0)->count();
                $sum->nonotAdjust   = $q->where('ot_status', 0)->sum('others_adjust')??0;
                $sum->otAdjust   = $q->where('ot_status', 1)->sum('others_adjust')??0;
                $sum->nonotAmount   = $q->where('ot_status', 0)->sum('total_payable')-$sum->nonotAdjust;
                $sum->otHour        = $q->where('ot_status', 1)->sum('ot_hour');
                $sum->otHourAmount  = $q->sum(function ($s) {
                                        return ($s->ot_hour * $s->ot_rate);
                                    });
                $sum->otAmount      = $q->where('ot_status', 1)->sum('total_payable') - ($sum->otHourAmount + $sum->otAdjust);
                $sum->cashPayable   = $q->sum('cash_payable');
                $sum->bankPayable   = $q->sum('bank_payable');
                $sum->stamp         = $q->sum('stamp');
                $sum->tds           = $q->sum('tds');
                $sum->advanceAmount = $q->sum('partial_amount');
                $sum->advCashPayable   = $q->sum('partial_cash');
                $sum->advBankPayable   = $q->sum('partial_bank');
                $sum->salaryPayable = $q->sum('salary_payable');
                $sum->grossPayable = $q->sum('gross');
                $sum->totalPayable  = $q->sum('total_payable');
                $sum->foodAmount    = $q->sum('food_deduct');
                $sum->deductAmount  = $q->sum('others_deduct')??0;
                $sum->adjustAmount  = $q->sum('others_adjust')??0;
                return $sum;
            })->all();
        }

        $result['uniqueGroup'] = $list;
        $result['input']       = $input->all();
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

    public function getSalaryByFilter($input, $dataRow, $employee)
    {
        $subSection = subSection_by_id();
        // $getFoodDeduct = $this->getFoodDeductList($input['year_month']);
        $getDeduct = $this->getDeductList($input['year_month']);
        $getPartialSal = $this->getPartialSalaryList($input['year_month']);
        $format = $input['format']??'old';
        $getGrade = designation_grade_by_id();
        $getDesignation = designation_by_id();
        return collect($dataRow)->map(function($q) use ($subSection, $employee, $getDeduct, $getGrade, $getDesignation, $getPartialSal, $format) {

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
            if($format == 'new') {
                $q->as_section_id = $q->section_id;
                $q->as_department_id = $q->department_id;
                $q->as_subsection_id = $q->subsection_id;
            } else {
                $q->as_section_id = $subSection[$q->sub_section_id]['hr_subsec_section_id']??'';
                $q->as_department_id = $subSection[$q->sub_section_id]['hr_subsec_department_id']??'';
                $q->as_subsection_id = $q->sub_section_id;
            }

            $q->as_area_id = $subSection[$q->sub_section_id]['hr_subsec_area_id']??'';
            $q->as_name = $employee[$q->as_id]->as_name??'';
            $q->as_oracle_code = $employee[$q->as_id]->as_oracle_code??'';
            $q->as_oracle_sl = $employee[$q->as_id]->as_oracle_sl??'';
            $q->temp_id = $employee[$q->as_id]->temp_id??'';
            $q->as_line_id = $employee[$q->as_id]->as_line_id??'';
            $q->as_floor_id = $employee[$q->as_id]->as_floor_id??'';
            $q->as_contact = $employee[$q->as_id]->as_contact??'';
            $q->as_unit_id = $q->unit_id;
            $q->as_location = $q->location_id;
            $q->as_doj = $employee[$q->as_id]->as_doj??'';
            $q->as_designation_id = $q->designation_id;
            $q->food_deduct = $getDeduct[$q->as_id]->food_deduct??0;
            $q->others_deduct = $getDeduct[$q->as_id]->other_deduct??0;
            $q->others_adjust = ($q->tiffin_adjust+$q->night_adjust+$q->dinner_adjust+$q->incentive_adjust+$q->iftar_adjust);
            $q->serial = $q->temp_id;
            $q->as_doj = date('Y-m-d', strtotime($q->as_doj));
            $q->service_length = Carbon::createFromFormat('Y-m-d', $q->as_doj)->diff(Carbon::now())->format('%y')??'';
            if(isset($employee[$q->as_id]->as_gender)){
                $q->as_gender = $employee[$q->as_id]->as_gender;
            }
            if(isset($employee[$q->as_id]->as_status_date)){
                $q->as_status_date = $employee[$q->as_id]->as_status_date;
            }
            $q->grade_sequence = $gradeSequence;
            $q->grade_name = $gradeName;
            // partial salary
            $q->partial_cash = 0;
            $q->partial_bank = 0;
            if($q->partial_amount > 0){
                $emp = $employee[$q->as_id];
                $q->partial_cash = $getPartialSal[$emp->id]->cash_payable??0;
                $q->partial_bank = $getPartialSal[$emp->id]->bank_payable??0;
            }
            unset($q->unit_id, $q->location_id, $q->sub_section_id, $q->designation_id);
            return $q;
        });

        // return collect($getSalary)->sortByDesc('grade_sequence');
    }

    protected function getPartialSalaryList($yearMonth)
    {
        $yearMonthExp = explode('-', $yearMonth);
        return DB::table('hr_partial_salary')
            ->select('as_id', 'bank_payable', 'cash_payable')
            ->where('year', $yearMonthExp[0])
            ->where('month', $yearMonthExp[1])
            ->get()
            ->keyBy('as_id');
    }

    protected function getDeductList($yearMonth)
    {
        $yearMonthExp = explode('-', $yearMonth);
        return DB::table('hr_salary_add_deduct')
        ->select('associate_id', 'month', 'year', 'food_deduct', DB::raw('(advp_deduct+cg_deduct+others_deduct+tiffin_deduct+night_deduct+dinner_deduct+production_deduct) as other_deduct'))
        ->where('year', $yearMonthExp[0])
        ->where('month', $yearMonthExp[1])
        ->get()
        ->keyBy('associate_id');
    }

    protected function getFoodDeductList($yearMonth)
    {
        $yearMonthExp = explode('-', $yearMonth);
        return DB::table('hr_salary_add_deduct')
        ->where('year', $yearMonthExp[0])
        ->where('month', $yearMonthExp[1])
        ->pluck('food_deduct', 'associate_id');
    }

    public function getSalaryByMonth($params)
    {
        if(isset($params['emp_status']) && $params['emp_status'][0] == 25){
            $params['emp_status'] = [2,5];
        }else{
            $params['emp_status'] = $params['emp_status']??[1];
        }
        
        $yearMonthExp = explode('-', $params['year_month']);
        $tableName = 'hr_monthly_salary';
        
        if(isset($params['salary_type'])){
            if($params['salary_type'] == 'a-salary' || $params['salary_type'] == 'o-et'){
                $tableName = 'hr_salary_temp';
            }
        }

        // dd($params->all());
        /*$allowedMonths = ['2024-03', '2024-04', '2024-05', '2024-06', '2024-07'];
        if(in_array(7, auth()->user()->location_permissions()) && in_array($params['year_month'], $allowedMonths)){
            $tableName = 'hr_salary_temp';
        }*/
        $unitIds = auth()->user()->unit_permissions();
        $modifyUnitIds = collect();

        // Override units if passed in params
        if (!empty($params['unit'])) {
            $unitIds = $params['unit'];
            if(!is_array($unitIds)) {
                $unitIds = [$unitIds];
            }
        }

        // Get modified salary unit IDs
        $modifyUnitIds = DB::table('hr_salary_modify_log as sml')
            ->join('salary_audit as sa', function ($join) {
                $join->on('sml.unit_id', '=', 'sa.unit_id')
                     ->on('sml.s_month', '=', 'sa.month')
                     ->on('sml.s_year', '=', 'sa.year');
            })
            ->whereIn('sml.unit_id', $unitIds ?? [])
            ->where([
                ['sml.s_month', '=', $yearMonthExp[1] ?? date('m')],
                ['sml.s_year', '=', $yearMonthExp[0] ?? date('Y')],
                ['sml.status', '=', 2],
            ])
            ->distinct()
            ->pluck('sml.unit_id');

        // Exclude modified units from main salary
        $mainUnitIds = array_values(array_diff($unitIds, $modifyUnitIds->toArray()));
        if(count($modifyUnitIds) > 0) {
            if(!empty($params['salary_type']) && ($params['salary_type'] == 'a-salary' || $params['salary_type'] == 'o-et')) {
                $modifyUnitIds = collect();
                $mainUnitIds = $unitIds;
                if($tableName == 'hr_salary_temp'){
                    $tableName = 'hr_monthly_salary';
                }
            }
        }

        // Shared salary query builder closure
        $getSalaryData = function ($table, $unitList) use ($params, $yearMonthExp) {
            $query = DB::table($table)
                ->select($table . '.*', DB::raw('ROUND(ot_hour * ot_rate, 2) AS ot_amount'))
                ->whereIn('emp_status', $params['emp_status'])
                ->where('year', $yearMonthExp[0])
                ->where('month', $yearMonthExp[1])
                ->whereIn('unit_id', auth()->user()->unit_permissions())
                ->whereIn('unit_id', $unitList)
                ->whereIn('location_id', auth()->user()->location_permissions())
                ->when(!empty($params['as_id']), fn($q) => $q->whereIn('as_id', $params['as_id']))
                ->when(isset($params['disbursed']), function ($q) use ($params) {
                    return $params['disbursed'] == 1
                        ? $q->whereNotNull('disburse_date')
                        : $q->whereNull('disburse_date');
                });

            // Restrict top management access if user not permitted
            $topManagement = config('base.top_management_salary');
            if (!auth()->user()->can('Management Salary Access')) {
                $query->whereNotIn('as_id', $topManagement);
            }

            return $query->orderBy('gross', 'desc')->get()->toArray();
        };

        // Fetch salary data
        $mainSalary   = !empty($mainUnitIds) ? $getSalaryData($tableName, $mainUnitIds) : [];
        $modifySalary = $modifyUnitIds->isNotEmpty() ? $getSalaryData('hr_salary_modification', $modifyUnitIds->toArray()) : [];
        
        // Merge both salary data
        $data = array_merge($mainSalary, $modifySalary);

        // Attach benefit info
        $benefit = $this->getBenefitData(['bank_no']);

        return collect($data)->map(function ($q) use ($benefit) {
            $q->bank_no = $benefit[$q->as_id]->bank_no ?? '';
            return $q;
        });


        /*$unitIds = auth()->user()->unit_permissions();
        $modifyUnitIds = [];
        
        if($tableName == 'hr_monthly_salary') {
            if(!empty($params['unit'])) {
                $unitIds = $params['unit'];
            }
            // check modify salary
            $modifyUnitIds = DB::table('hr_salary_modify_log as sml')
                ->join('salary_audit as sa', function ($join) {
                    $join->on('sml.unit_id', '=', 'sa.unit_id')
                         ->on('sml.s_month', '=', 'sa.month')
                         ->on('sml.s_year', '=', 'sa.year');
                })
                ->whereIn('sml.unit_id', $unitIds ?? [])
                ->where([
                    ['sml.s_month', '=', $yearMonthExp[1] ?? date('m')],
                    ['sml.s_year', '=', $yearMonthExp[0] ?? date('Y')],
                    ['sml.status', '=', 2],
                ])
                ->distinct()
                ->pluck('sml.unit_id');
        }
        if(count($modifyUnitIds) > 0){
            $unitIds = array_values(array_diff($unitIds, $modifyUnitIds->toArray()));
        }

        $mainSalary = [];
        $modifySalary = [];
        if(count($unitIds) > 0) {
            $salaryQuery = DB::table($tableName)
                ->select($tableName.'.*', DB::raw('round(ot_hour * ot_rate,2) AS ot_amount'))
                ->whereIn('emp_status', $params['emp_status'])
                ->where('year', $yearMonthExp[0])
                ->where('month', $yearMonthExp[1])
                ->whereIn('unit_id', auth()->user()->unit_permissions())
                ->whereIn('unit_id', $unitIds)
                ->whereIn('location_id', auth()->user()->location_permissions())
                ->when(isset($params['as_id']) && !empty($params['as_id']), function ($query) use($params){
                   return $query->whereIn('as_id',$params['as_id']);
                })
                ->when(isset($params['disbursed']) && !empty($params['disbursed']), function ($query) use($params){
                   if($params['disbursed'] == 1){
                        return $query->whereNotNull('disburse_date');
                    }else{
                        return $query->whereNull('disburse_date');
                    }
                });
            $top_management_salary = config('base.top_management_salary');
            if(!auth()->user()->can('Management Salary Access')){
                $salaryQuery->whereNotIn('as_id', $top_management_salary);
            }
            $mainSalary = $salaryQuery->orderBy('gross', 'desc')->get()->toArray();
        }
        if(count($modifyUnitIds) > 0) {
            $salaryModifyQuery = DB::table('hr_salary_modification')
                ->select('*', DB::raw('round(ot_hour * ot_rate,2) AS ot_amount'))
                ->whereIn('emp_status', $params['emp_status'])
                ->where('year', $yearMonthExp[0])
                ->where('month', $yearMonthExp[1])
                ->whereIn('unit_id', auth()->user()->unit_permissions())
                ->whereIn('unit_id', $modifyUnitIds)
                ->whereIn('location_id', auth()->user()->location_permissions())
                ->when(isset($params['as_id']) && !empty($params['as_id']), function ($query) use($params){
                   return $query->whereIn('as_id',$params['as_id']);
                })
                ->when(isset($params['disbursed']) && !empty($params['disbursed']), function ($query) use($params){
                   if($params['disbursed'] == 1){
                        return $query->whereNotNull('disburse_date');
                    }else{
                        return $query->whereNull('disburse_date');
                    }
                });
            $top_management_salary = config('base.top_management_salary');
            if(!auth()->user()->can('Management Salary Access')){
                $salaryModifyQuery->whereNotIn('as_id', $top_management_salary);
            }
            $modifySalary = $salaryModifyQuery->orderBy('gross', 'desc')->get()->toArray();
        }
        $data = array_merge($mainSalary, $modifySalary);
        // dd($data);
        $benefit = $this->getBenefitData(['bank_no']);
        return collect($data)->map(function($q) use ($benefit){
            $q->bank_no = $benefit[$q->as_id]->bank_no??'';
            return $q;
        });*/
    }

    protected function getBenefitData($selected=''){
        $query = DB::table('hr_benefits')
        ->select('ben_as_id');
        if($selected != null){
            $query->addSelect($selected);
        }
        return $query->get()->keyBy('ben_as_id');

    }

    public function getSalaryByMonthForUnitJournal($params)
    {
        // dd($params);
        if(isset($params['emp_status']) && $params['emp_status'][0] == 25){
            $params['emp_status'] = [2,5];
        }else{
            $params['emp_status'] = $params['emp_status'] ?? [1];
        }
        
        //$yearMonthExp = explode('-', $params['year_month']);
        $tableName = 'hr_monthly_salary';
        $checkTempLog = DB::table('hr_salary_modify_log')
            ->where('unit_id', $params['unit_id'])
            ->where('s_year', $params['year'])
            ->where('s_month', $params['month'])
            //->where('s_year', $yearMonthExp[0])
            //->where('s_month', $yearMonthExp[1])
            ->where('status', 1)
            ->exists();

        if($checkTempLog){
            $tableName = 'hr_salary_temp';
        }
        
        if($params['unit_id'] == 1){
            $params['unit_id'] = [1,4,5];
        }else{
            $params['unit_id'] = [$params['unit_id']];
        }
        
        $data = DB::table($tableName.' as s')
        ->select('as_id', 'gross', 'salary_payable', 'tiffin_adjust', 'night_adjust', 'iftar_adjust', 'dinner_adjust', 'incentive_adjust', 'stamp', 'partial_amount', DB::raw('(total_payable + partial_amount + IFNULL(sad.food_deduct,0)) as total_payable'), 'cash_payable', 'bank_payable', 'tds', DB::raw('round(ot_hour * ot_rate,2) AS ot_amount'), DB::raw('tiffin_adjust + night_adjust + dinner_adjust + incentive_adjust + iftar_adjust as others_adjust'), 'attendance_bonus', 'ot_hour', 'ot_rate', 'ot_status', 'subsec.hr_subsec_department_id as department_id', 'pay_status', 'sad.food_deduct')
        ->leftJoin('hr_subsection as subsec', 's.sub_section_id', 'subsec.hr_subsec_id')
        ->leftJoin('hr_salary_add_deduct as sad', function($leftJoin)
        {
            $leftJoin->on('s.as_id', '=', 'sad.associate_id');
            $leftJoin->on('s.year', '=', 'sad.year');
            $leftJoin->on('s.month', '=', 'sad.month');
        })
        ->whereIn('emp_status', $params['emp_status'])
        ->where('s.year', $params['year'])//$yearMonthExp[0])
        ->where('s.month', $params['month'])//$yearMonthExp[1])
        ->whereIn('s.unit_id', $params['unit_id'])
        ->whereNotIn('s.as_id', config('base.ignore_salary'))
        ->orderBy('gross', 'desc')
        ->get();
        return $data;
    }

    public function makeSummarySalary($data)
    {
        $data = collect($data);
        $sum  = (object)[];
        $sum->totalOt          = $data->where('ot_status', 1)->count();
        
        $sum->totalNonot       = $data->where('ot_status', 0)->count();
        $sum->totalOtAdjust = $data->where('ot_status', 1)->sum('others_adjust')??0;
        $sum->totalNonOtAdjust = $data->where('ot_status', 0)->sum('others_adjust')??0;
        $sum->totalNonotAmount = $data->where('ot_status', 0)->sum('total_payable')-$sum->totalNonOtAdjust;
        $sum->totalOtHour      = $data->where('ot_status', 1)->sum('ot_hour');
        $sum->totalGrossPay    = $data->sum('gross');
        $sum->totalSalary      = $data->sum('total_payable');
        $sum->tSalaryPayable   = $data->sum('salary_payable');
        $sum->totalCashSalary  = $data->sum('cash_payable');
        $sum->totalBankSalary  = $data->sum('bank_payable');
        $sum->totalStamp       = $data->sum('stamp');
        $sum->totalTax         = $data->sum('tds');
        $sum->totalAttBonus    = $data->sum('attendance_bonus');
        $sum->totalAdvanceAmount = $data->sum('partial_amount');
        $sum->totalAdvCashSalary  = $data->sum('partial_cash');
        $sum->totalAdvBankSalary  = $data->sum('partial_bank');
        $sum->totalEmployees   = $data->count();
        $sum->totalFood        = $data->sum('food_deduct');
        $sum->totalDeduct      = $data->sum('others_deduct')??0;
        $sum->totalAdjust      = $data->sum('others_adjust')??0;
        $sum->totalOTHourAmount   = $data->sum(function ($s) {
                                    return ($s->ot_hour * $s->ot_rate);
                                });
        $sum->totalOtAmount    = $data->where('ot_status', 1)->sum('total_payable') - ($sum->totalOTHourAmount+$sum->totalOtAdjust);
        return $sum;
    }

    public function makeEmployeeBenefitValue($value='')
    {
        $addDeduct = $this->getEmployeeSalaryAddDeduct($value);
        $stamp = $this->getEmployeeStampAmount($value);
        $attBonus = $this->getEmployeeAttendanceBonus($value);
        $salaryAdjust = $this->getEmployeeSalaryAdjust($value);
        $value = array_merge($value, $addDeduct, $stamp, $attBonus, $salaryAdjust);
        $salaryPayable = $this->getEmployeeSalaryPayable($value);

        $value = array_merge($value, $salaryPayable);
        $cashBank = $this->getEmployeeSalaryCashBank($value);
        return array_merge($value, $cashBank);
    }

    public function getEmployeeSalaryAddDeduct($value='')
    {
        $getAddDeduct = SalaryAddDeduct::
            where('associate_id', $value['associate_id'])
            ->where('month', '=', $value['month'])
            ->where('year', '=', $value['year'])
            ->first();
        if($getAddDeduct != null){
            $row['deductCost'] = ($getAddDeduct->advp_deduct + $getAddDeduct->cg_deduct + $getAddDeduct->food_deduct + $getAddDeduct->others_deduct + $getAddDeduct->tiffin_deduct + $getAddDeduct->night_deduct + $getAddDeduct->dinner_deduct + $getAddDeduct->production_deduct);
            $row['deductSalaryAdd'] = $getAddDeduct->salary_add;
            $row['productionBonus'] = $getAddDeduct->bonus_add;
            $row['deductId'] = $getAddDeduct->id;
        }else{
            $row['deductCost'] = 0;
            $row['deductSalaryAdd'] = 0;
            $row['deductId'] = null;
            $row['productionBonus'] = 0;
        }
        return $row;
    }

    public function getEmployeeStampAmount($value='')
    {
        $stamp = 10;
        if($value['ben_cash_amount'] == 0 && $value['as_emp_type_id'] == 3){
            $stamp = 0;
        }
        return ['stamp'=>$stamp];
    }

    public function getEmployeeAttendanceBonus($value='')
    {         
        /*
         *get unit wise bonus rules 
         *if employee joined this month, employee will get bonus 
          only he/she joined at 1
        */ 
        $attBonus = 0;
        if(($value['empdojMonth'] == $value['yearMonth'] && date('d', strtotime($value['as_doj'])) > 1) || $value['partial'] == 1 ){
            $attBonus = 0;
        }else{
            $getBonusRule = AttendanceBonusConfig::
            where('unit_id', $value['as_unit_id'])
            ->first();
            if($getBonusRule != null){
                $lateAllow = $getBonusRule->late_count;
                $leaveAllow = $getBonusRule->leave_count;
                $absentAllow = $getBonusRule->absent_count;
            }else{
                $lateAllow = 3;
                $leaveAllow = 1;
                $absentAllow = 1;
            }
            
            if ($value['lateCount'] <= $lateAllow && $value['leaveCount'] <= $leaveAllow && $value['absentCount'] <= $absentAllow && $value['as_ot'] == 1) { // $value['as_emp_type_id'] == 3
                $lastMonth = date('m', strtotime('-1 months', strtotime($value['year'].'-'.$value['month'].'-01')));
                if($lastMonth == '12'){
                    $value['year'] = $value['year'] - 1;
                }
                $getLastMonthSalary = HrMonthlySalary::
                    select('attendance_bonus')
                    ->where('as_id', $value['associate_id'])
                    ->where('month', $lastMonth)
                    ->where('year', $value['year'])
                    ->first();
                if (($getLastMonthSalary != null) && ($getLastMonthSalary->attendance_bonus > 0)) {
                    if(isset($getBonusRule->second_month)) {
                        $attBonus = $getBonusRule->second_month;
                    }
                } else {
                    if(isset($getBonusRule->first_month)) {
                        $attBonus = $getBonusRule->first_month;
                    }
                }
            }
        }
        return ['attBonus'=>$attBonus];
    }

    public function getEmployeeSalaryAdjust($value='')
    {
        $salaryAdjust = SalaryAdjustMaster::getCheckEmployeeIdMonthYearWise($value['associate_id'], $value['month'], $value['year']);

        $leaveAdjust = 0;
        $incrementAdjust = 0;
        $salaryAdd = 0;
        $bonusAdjust = 0;
        $bill = 0;
        $tiffinBill = 0;
        $nightBill = 0;
        $dinnerBill = 0;
        $iftarBill = 0;
        $incentiveBonus = 0;
        if($salaryAdjust != null){
            $adj = DB::table('hr_salary_adjust_details')
                ->where('salary_adjust_master_id', $salaryAdjust->id)
                ->get();

            $leaveAdjust = collect($adj)->where('type',1)->sum('amount');
            $incrementAdjust = collect($adj)->where('type',3)->sum('amount');
            $bonusAdjust = collect($adj)->where('type',4)->sum('amount');
            $salaryAdd = collect($adj)->where('type',2)->sum('amount');
            
        }
        
        /*if(in_array($value['as_unit_id'], [1,2,3,4,5,9,10,19]) || in_array($value['as_location'], [12,13])){
            
        }*/
        $getBill = DB::table('hr_bill')
            ->select('bill_type', 'amount')
            ->where('as_id', $value['as_id'])
            ->whereBetween('bill_date', [$value['firstDayMonth'], $value['lastDayMonth']])
            ->where('pay_status', 0)
            ->get();
        $billType = collect($getBill)->groupBy('bill_type', true)->map(function($q){
            return $q->sum('amount')??0;
        });
        $tiffinBill = $billType[1]??0;
        $nightBill = $billType[5]??0;
        $dinnerBill = $billType[2]??0;
        
        /*if((in_array($value['as_unit_id'], [1,4,5,9,10,19]) || in_array($value['as_location'], [12,13])) && $value['as_ot'] == 1){
            $bill = collect($getBill)->sum('amount')??0;
            $iftarBill = $billType[4]??0;
        }else{
            $bill = collect($getBill)->whereIn('bill_type', [1,2,5])->sum('amount')??0;
        }*/
        $bill = collect($getBill)->sum('amount')??0;
        $iftarBill = $billType[4]??0;
        
        if($value['as_unit_id'] == 2){
            $checkModify = DB::table('hr_salary_modify_log')->select('unit_id', 'tiffin_status', 'night_status')->where('unit_id', $value['as_unit_id'])->where('s_month', $value['month'])->where('s_year', $value['year'])->where('status', 1)->first();
            if($checkModify != null){
                $flag = 0;
                $sectionId = collect(subSection_by_id())->where('hr_subsec_id', $value['as_subsection_id'])->pluck('hr_subsec_section_id')->first()??'';
                if(in_array($sectionId, [127,171]) && in_array($value['as_designation_id'], [255,256, 271, 272, 302, 315, 355, 371])){
                    $flag = 1;
                }elseif(in_array($sectionId, [124,170]) && in_array($value['as_designation_id'], [225,354, 432, 436])){
                    $flag = 1;
                }
                $tiffBillCount = collect($getBill)->where('bill_type', 1)->count()??0;

                if($tiffBillCount > 0){
                    if($checkModify->tiffin_status == 1){
                        $tiffinBill = $flag == 1?($tiffBillCount*35):($tiffBillCount*30);
                    }
                    $nightBill = 0;
                    $bill = $tiffinBill + $dinnerBill + $iftarBill;
                }
            }   
        }
        if(!in_array($value['as_unit_id'], [2,3,8])) {
            $incentiveBonus = DB::table('hr_incentive_bonus')
                ->select('amount')
                ->where('as_id', $value['as_id'])
                ->whereBetween('date', [$value['firstDayMonth'], $value['lastDayMonth']])
                ->where('pay_status', 0)
                ->sum('amount')??0;
        }
        
        return [
            'leaveAdjust' => ((float) $leaveAdjust),
            'incrementAdjust' => ((float) $incrementAdjust),
            'salaryAdd' => ((float) $salaryAdd),
            'bonusAdjust' => ((float) $bonusAdjust),
            'billAdjust' => ((float) $bill),
            'tiffinBillAdjust' => ((float) $tiffinBill),
            'nightBillAdjust' => ((float) $nightBill),
            'dinnerBillAdjust' => ((float) $dinnerBill),
            'iftarBillAdjust' => ((float) $iftarBill),
            'incentiveAdjust' => ((float) $incentiveBonus)
        ];
        
    }

    public function getEmployeeSalaryPayable($value='')
    {
        $perDayBasic = $value['ben_basic'] / 30;
        $getAbsentDeduct = (int)($value['absentCount'] * $perDayBasic);
        $getHalfDeduct = (int)($value['halfCount'] * ($perDayBasic / 2));
        $overtime_rate = number_format((($value['ben_basic']/208)*2), 2, ".", "");
        $overtime_rate = ($value['as_ot']==1)?($overtime_rate):0;

        if(($value['empdojMonth'] == $value['yearMonth'] && date('d', strtotime($value['as_doj'])) > 1) || $value['monthDayCount'] > $value['totalDay'] || $value['partial'] == 1){
            $perDayGross   = $value['ben_current_salary']/$value['monthDayCount'];
            $totalGrossPay = ($perDayGross * $value['totalDay']);
            
        }else{
            $totalGrossPay = $value['ben_current_salary'];
        }

        $salaryPayable = $totalGrossPay - ($getAbsentDeduct + $getHalfDeduct + $value['deductCost'] + $value['stamp']);

        $otAmount = ((float)($overtime_rate) * ($value['otCount']));
        // check and include partial salary
        // $partialAmount = PartialSalary::getEmployeeWisePartialAmount($value);
        $partialAmountData = PartialSalary::getEmployeeWisePartialTotalAmount($value);
        $partialAmount = 0;
        $partialCashAmount = 0;
        $partialBankAmount = 0;
        if($partialAmountData != null){
            $partialAmount = $partialAmountData->total_payable;
            $partialCashAmount = $partialAmountData->cash_payable;
            $partialBankAmount = $partialAmountData->bank_payable;
        }

        $totalPayable = ceil((float)($salaryPayable + $otAmount + $value['deductSalaryAdd'] + $value['attBonus'] + $value['productionBonus'] + $value['billAdjust'] + $value['incentiveAdjust'] + $value['leaveAdjust'] + $value['salaryAdd'] + $value['incrementAdjust'] + $value['bonusAdjust']) - $partialAmount);
        return [
            'salaryPayable' => $salaryPayable,
            'overtime_rate' => $overtime_rate,
            'totalPayable'  => $totalPayable,
            'absentDeduct'  => $getAbsentDeduct,
            'halfDeduct'    => $getHalfDeduct,
            'partialAmount' => $partialAmount,
            'partialCashAmount' => $partialCashAmount,
            'partialBankAmount' => $partialBankAmount
        ];
    }

    public function getEmployeeSalaryCashBank($value='')
    {

        $payStatus = 1; // cash pay
        if($value['ben_bank_amount'] > 0 && $value['ben_cash_amount'] > 0){
            $payStatus = 3; // partial pay
        }elseif($value['ben_bank_amount'] > 0){
            $payStatus = 2; // bank pay
        }

        $tds = $value['ben_tds_amount']??0;
        if($payStatus == 1){
            $tds = 0;
            $cashPayable = $value['totalPayable'];
            $bankPayable = 0; 
        }elseif($payStatus == 2){
            $areaAmount = isset($value['incrementAdjust'])?($value['incrementAdjust'] + $value['bonusAdjust']):0;
            if($areaAmount > 0){
                $cashPayable = $areaAmount;
                $bankPayable = $value['totalPayable'] - $areaAmount;
                $payStatus = 3;
            }else{
                $cashPayable = 0;
                $bankPayable = $value['totalPayable'];
            }
        }else{
            if(isset($value['partialBankAmount']) && $value['partialBankAmount'] > 0){
                // $bankParcent = round(($value['ben_bank_amount']/$value['ben_current_salary'])*100, 2);
                // $payBank = ceil(($value['totalPayable']/100)*$bankParcent);
                // $value['ben_bank_amount'] = $payBank;
                $value['ben_bank_amount'] = $value['ben_bank_amount'] - $value['partialBankAmount'];
            }
            
            if($value['ben_bank_amount'] <= $value['totalPayable']){
                $cashPayable = $value['totalPayable'] - $value['ben_bank_amount'];
                $bankPayable = $value['ben_bank_amount'];
            }else{
                $cashPayable = 0;
                $bankPayable = $value['totalPayable'];
            }
        }

        if($bankPayable > 0 && $tds > 0 && $bankPayable > $tds){
            $bankPayable = $bankPayable - $tds;
        }else{
            $tds = 0;
        }

        return [
            'payStatus' => $payStatus,
            'cashPayable' => $cashPayable,
            'bankPayable' => $bankPayable,
            'tds' => $tds
        ];
    }

    public function slaryStore($value='')
    {
        $gradeId = collect(designation_by_id())[$value['as_designation_id']]['grade_id']??0;
        
        try {
            HrMonthlySalary::updateOrCreate(
            [
                'as_id' => $value['associate_id'],
                'month' => $value['month'],
                'year' => $value['year']
            ],
            [
                'ot_status' => $value['as_ot'],
                'unit_id' => $value['as_unit_id'],
                'grade_id' => $gradeId,
                'designation_id' => $value['as_designation_id'],
                'sub_section_id' => $value['as_subsection_id'],
                'subsection_id' => $value['new_subsection_id'],
                'section_id' => $value['new_section_id'],
                'department_id' => $value['new_department_id'],
                'location_id' => $value['as_location'],
                'pay_type' => ($value['payStatus'] != 1?$value['bank_name']:''),
                'gross' => $value['ben_current_salary'],
                'basic' => $value['ben_basic'],
                'house' => $value['ben_house_rent'],
                'medical' => $value['ben_medical'],
                'transport' => $value['ben_transport'],
                'food' => $value['ben_food'],
                'late_count' => $value['lateCount'],
                'present' => $value['presentCount'],
                'holiday' => $value['holidayCount'],
                'absent' => $value['absentCount'],
                'leave' => $value['leaveCount'],
                'absent_deduct' => $value['absentDeduct'],
                'half_day_deduct' => $value['halfDeduct'],
                'salary_add_deduct_id' => $value['deductId'],
                'salary_payable' => $value['salaryPayable'],
                'ot_rate' => $value['overtime_rate'],
                'ot_hour' => $value['otCount'],
                'attendance_bonus' => $value['attBonus'],
                'production_bonus' => $value['productionBonus'],
                'tiffin_adjust' => $value['tiffinBillAdjust'],
                'night_adjust' => $value['nightBillAdjust'],
                'dinner_adjust' => $value['dinnerBillAdjust'],
                'iftar_adjust' => $value['iftarBillAdjust'],
                'incentive_adjust' => $value['incentiveAdjust'],
                'leave_adjust' => $value['leaveAdjust'],
                'stamp' => $value['stamp'],
                'pay_status' => $value['payStatus'],
                'emp_status' => $value['as_status'],
                'partial_amount' => $value['partialAmount'],
                'total_payable' => $value['totalPayable'],
                'cash_payable' => $value['cashPayable'],
                'bank_payable' => $value['bankPayable'],
                'tds' => $value['tds'],
                'roaster_status' => $value['shift_roaster_status']
            ]);
            return $value;
        } catch (\Exception $e) {
            return $e->getMessage();
        }
    }

    public function employeeMonthlySalaryProcess($asId, $month, $year, $totalDay)
    {
        $data['type'] = 'error';
        $getEmployee = Employee::where('as_id', $asId)->where('as_status', 1)->first(['as_id', 'as_doj', 'as_unit_id', 'associate_id', 'as_status_date', 'as_ot', 'shift_roaster_status', 'as_emp_type_id', 'as_designation_id', 'as_subsection_id', 'as_location', 'as_status', 'as_gender', 'new_department_id', 'new_section_id', 'new_subsection_id']);
        
        $row['month'] = $month;
        $row['year'] = $year;
        $row['yearMonth'] = date('Y-m', strtotime($row['year'].'-'.$row['month']));
        if($getEmployee != null && date('Y-m', strtotime($getEmployee->as_doj)) == $row['yearMonth']){
            if($month == date('m')){
                $row['totalDay'] = date('d');
            }else{
                $row['totalDay'] = Carbon::parse($row['yearMonth'])->daysInMonth;
            }
        }else{
            $row['totalDay'] = $totalDay;
        }
        
        
        try {
            if($getEmployee != null && date('Y-m', strtotime($getEmployee->as_doj)) <= $row['yearMonth']){
                $row['tableName'] = get_att_table($getEmployee->as_unit_id);
                $row['unit_id'] = $getEmployee->as_unit_id;
                // check lock month
                // $checkLock = monthly_activity_close($row);
                $lockUnitId = $row['unit_id'];
                // Check if employee location is set and within [12, 13]
                if (!empty($getEmployee->as_location) && in_array($getEmployee->as_location, [12, 13])) {
                    $lockUnitId = 1;
                }
                // Call the monthly_activity_close function with required parameters
                $checkLock = monthly_activity_close([
                    'month'   => $row['month'],
                    'year'    => $row['year'],
                    'unit_id' => $lockUnitId,
                ]);
                if($checkLock == 1){
                    return 'error';
                }
                // get employee benefit
                $getBenefit = Benefits::getEmployeeAssIdwise($getEmployee->associate_id);
                if($getBenefit == null){
                    return 'error';
                }

                $row = array_merge($row, $getEmployee->toArray());
                // employee basic info
                $startNendInfo = $this->attProcess->getEmployeeMonthStartNEndInfo($row);
                
                $row = array_merge($row, $startNendInfo);
                // extra gross payment for Full OT and festival Holiday Attendance and Only OT holder
                // only MBM, MBM-2, SRT unit 
                // if(in_array($getEmployee->as_unit_id, [1,4,5])){
                    
                    if($getEmployee->as_ot == 1){
                       $rosterPlanner = $this->attProcess->getEmployeeRosterPlannerDateWithKey($row, [0,1,2,'festival']);
                        $presentOtDate = [];
                        $festivalDate = [];
                        $master = '';

                        if((isset($rosterPlanner['presentOt']) && count($rosterPlanner['presentOt']) > 0) || (isset($rosterPlanner['festival']) && count($rosterPlanner['festival']) > 0)){
                            $master = SalaryAdjustMaster::firstOrNew([
                                'associate_id' => $getEmployee->associate_id,
                                'month' => $month,
                                'year' => $year
                            ]);
                            $master->save();
                            $oneGross = ($getBenefit->ben_current_salary/30);
                            $oneBasic = ($getBenefit->ben_basic/30);
                            // Full Day OT Present Payment for only mbm
                            /*if(isset($rosterPlanner['presentOt']) && count($rosterPlanner['presentOt']) > 0 && in_array($getEmployee->as_unit_id, [1,4,5])){
                                $presentOtDate = array_keys($rosterPlanner['presentOt']);
                                foreach($rosterPlanner['presentOt'] as $date => $comment){
                                    
                                    SalaryAdjustDetails::updateOrCreate(
                                    [
                                        'salary_adjust_master_id' => $master->id,
                                        'date' => $date,
                                        'type' => 2,
                                    ],
                                    [
                                        'amount' => number_format((float)$oneGross, 2, '.', ''),
                                        'comment' => ''
                                    ]);

                                }
                                
                            }*/
                            // remove Full Day OT Present Payment for only mbm date (2023-12-02)
                            // festival holiday payment
                            if(isset($rosterPlanner['festival']) && count($rosterPlanner['festival']) > 0){
                                $festivalDate = $rosterPlanner['festival'];
                                // dd($presentOtDate);
                                $twoBasic = ($oneBasic*2);
                                foreach($rosterPlanner['festival'] as $fdate){
                                    
                                    SalaryAdjustDetails::updateOrCreate(
                                    [
                                        'salary_adjust_master_id' => $master->id,
                                        'date' => $fdate,
                                        'type' => 2
                                    ],
                                    [
                                        'amount' => number_format((float)$twoBasic, 2, '.', ''),
                                        'comment' => 'festival'
                                    ]);

                                }
                            }
                        }
                        
                        if($master != null){
                            
                            $typeTwoDateM = array_merge($presentOtDate, $festivalDate);
                            $typeTwoDate = array_unique($typeTwoDateM);
                            
                            //remove another date salary adjust
                            SalaryAdjustDetails::
                            join('hr_salary_adjust_master', 'hr_salary_adjust_details.salary_adjust_master_id', 'hr_salary_adjust_master.id')
                            ->where('hr_salary_adjust_master.associate_id', $getEmployee->associate_id)
                            ->where('hr_salary_adjust_master.month', $month)
                            ->where('hr_salary_adjust_master.year', $year)
                            ->where('hr_salary_adjust_details.type', 2)
                            ->whereNotIn('hr_salary_adjust_details.date', $typeTwoDate)
                            ->delete();
                        }else{
                            SalaryAdjustDetails::
                            join('hr_salary_adjust_master', 'hr_salary_adjust_details.salary_adjust_master_id', 'hr_salary_adjust_master.id')
                            ->where('hr_salary_adjust_master.associate_id', $getEmployee->associate_id)
                            ->where('hr_salary_adjust_master.month', $month)
                            ->where('hr_salary_adjust_master.year', $year)
                            ->where('hr_salary_adjust_details.type', 2)
                            ->delete();
                        } 
                    }else{    
                        //remove another date salary adjust
                        SalaryAdjustDetails::
                        join('hr_salary_adjust_master', 'hr_salary_adjust_details.salary_adjust_master_id', 'hr_salary_adjust_master.id')
                        ->where('hr_salary_adjust_master.associate_id', $getEmployee->associate_id)
                        ->where('hr_salary_adjust_master.month', $month)
                        ->where('hr_salary_adjust_master.year', $year)
                        ->where('hr_salary_adjust_details.type', 2)
                        ->delete();  
                    }
                    
                // }
                
                // attendance count like - present, holiday, leave, absent, late etc.
                $attCount = $this->attProcess->makeEmployeeAttendanceCount($row);
                $row = array_merge($row, $getBenefit->toArray(), $attCount);
                if(($row['leaveCount'] + $row['holidayCount'] + $row['presentCount'] + $row['absentCount']) > $row['totalDay']){
                    DB::table('error')->insert(['msg' => $asId.' total day less than job card count']);
                    $data['message'] = ' total day less than job card count';
                    return $data;
                }
                // all benefit calculate for pay
                $benefit = $this->makeEmployeeBenefitValue($row);
                // dd($benefit);
                // salary store
                $salaryInfo = $this->slaryStore($benefit);

                $data['value'] = $salaryInfo;
            }

            $data['type'] = 'success';
            $data['message'] = 'Successfully updated';
            return $data;
        } catch (\Exception $e) {
            DB::table('error')->insert(['msg' => $asId.' '.$e->getMessage()]);
            $data['message'] = $e->getMessage();
            return $data;
        }
    }

    public function employeeLeftlyMonthlySalaryProcess($associateIds)
    {
        $data['type'] = 'error';
        $getEmployees = DB::table('hr_as_basic_info as b')
            ->leftJoin('hr_all_given_benefits as agb', 'b.associate_id', 'agb.associate_id')
            ->whereIn('b.associate_id', $associateIds)
            ->whereNotIn('b.as_status', [1,6])
            ->select('b.as_id', 'b.as_doj', 'b.as_unit_id', 'b.associate_id', 'b.as_status_date', 'b.as_ot', 'b.shift_roaster_status', 'b.as_emp_type_id', 'b.as_designation_id', 'b.as_subsection_id', 'b.as_location', 'b.as_status', 'b.as_gender', 'b.as_status_date', 'agb.benefit_on', 'agb.salary_date', 'agb.status_date')
            ->get();
        $msg = [];
        foreach ($getEmployees as $key => $getEmployee) {
            $row = [];
            $day = date('d', strtotime($getEmployee->as_status_date));
            if((int)$day == 1){
                $msg[] = $getEmployee->associate_id.' - leftly date issue '.$getEmployee->salary_date;
                continue;
            }
            
            $row['month'] = date('m', strtotime($getEmployee->salary_date));
            $row['year'] = date('Y', strtotime($getEmployee->salary_date));
            $row['yearMonth'] = date('Y-m', strtotime($getEmployee->salary_date));
            $row['totalDay'] = (int)date('d', strtotime($getEmployee->salary_date));
            $row['tableName'] = get_att_table($getEmployee->as_unit_id);
            $row['unit_id'] = $getEmployee->as_unit_id;
            $month = $row['month'];
            $year = $row['year'];
            // check lock month
            
            // get employee benefit
            $getBenefit = Benefits::getEmployeeAssIdwise($getEmployee->associate_id);
            if($getBenefit == null){
                $msg[] = $getEmployee->associate_id.' - No benefit found!';
                continue;
            }
 
            $row = array_merge($row, (array)$getEmployee);
            // employee basic info
            $startNendInfo = $this->attProcess->getEmployeeMonthStartNEndInfo($row);
            
            $row = array_merge($row, $startNendInfo);
            if($getEmployee->as_ot == 1){
               $rosterPlanner = $this->attProcess->getEmployeeRosterPlannerDateWithKey($row, [0,1,2,'festival']);
                $presentOtDate = [];
                $festivalDate = [];
                $master = '';

                if((isset($rosterPlanner['presentOt']) && count($rosterPlanner['presentOt']) > 0) || (isset($rosterPlanner['festival']) && count($rosterPlanner['festival']) > 0)){
                    $master = SalaryAdjustMaster::firstOrNew([
                        'associate_id' => $getEmployee->associate_id,
                        'month' => $month,
                        'year' => $year
                    ]);
                    $master->save();
                    $oneGross = ($getBenefit->ben_current_salary/30);
                    $oneBasic = ($getBenefit->ben_basic/30);
                    
                    // festival holiday payment
                    if(isset($rosterPlanner['festival']) && count($rosterPlanner['festival']) > 0){
                        $festivalDate = $rosterPlanner['festival'];
                        // dd($presentOtDate);
                        $twoBasic = ($oneBasic*2);
                        foreach($rosterPlanner['festival'] as $fdate){
                            
                            SalaryAdjustDetails::updateOrCreate(
                            [
                                'salary_adjust_master_id' => $master->id,
                                'date' => $fdate,
                                'type' => 2
                            ],
                            [
                                'amount' => number_format((float)$twoBasic, 2, '.', ''),
                                'comment' => 'festival'
                            ]);

                        }
                    }
                }
                
                if($master != null){
                    
                    $typeTwoDateM = array_merge($presentOtDate, $festivalDate);
                    $typeTwoDate = array_unique($typeTwoDateM);
                    
                    //remove another date salary adjust
                    SalaryAdjustDetails::
                    join('hr_salary_adjust_master', 'hr_salary_adjust_details.salary_adjust_master_id', 'hr_salary_adjust_master.id')
                    ->where('hr_salary_adjust_master.associate_id', $getEmployee->associate_id)
                    ->where('hr_salary_adjust_master.month', $month)
                    ->where('hr_salary_adjust_master.year', $year)
                    ->where('hr_salary_adjust_details.type', 2)
                    ->whereNotIn('hr_salary_adjust_details.date', $typeTwoDate)
                    ->delete();
                }else{
                    SalaryAdjustDetails::
                    join('hr_salary_adjust_master', 'hr_salary_adjust_details.salary_adjust_master_id', 'hr_salary_adjust_master.id')
                    ->where('hr_salary_adjust_master.associate_id', $getEmployee->associate_id)
                    ->where('hr_salary_adjust_master.month', $month)
                    ->where('hr_salary_adjust_master.year', $year)
                    ->where('hr_salary_adjust_details.type', 2)
                    ->delete();
                } 
            }else{    
                //remove another date salary adjust
                SalaryAdjustDetails::
                join('hr_salary_adjust_master', 'hr_salary_adjust_details.salary_adjust_master_id', 'hr_salary_adjust_master.id')
                ->where('hr_salary_adjust_master.associate_id', $getEmployee->associate_id)
                ->where('hr_salary_adjust_master.month', $month)
                ->where('hr_salary_adjust_master.year', $year)
                ->where('hr_salary_adjust_details.type', 2)
                ->delete();  
            }
            
            // attendance count like - present, holiday, leave, absent, late etc.
            $attCount = $this->attProcess->makeEmployeeAttendanceCount($row);
            $row = array_merge($row, $getBenefit->toArray(), $attCount);

            if(($row['leaveCount'] + $row['holidayCount'] + $row['presentCount'] + $row['absentCount']) > $row['totalDay']){
                $msg[] = $getEmployee->associate_id.' - total day less than job card count '.($row['leaveCount'] + $row['holidayCount'] + $row['presentCount'] + $row['absentCount']).' - '.$row['totalDay'];
                continue;
            }
            // all benefit calculate for pay
            $benefit = $this->makeEmployeeBenefitValue($row);
            // dd($benefit);
            // salary store
            $salaryInfo = $this->slaryStore($benefit);

            $msg[] = $salaryInfo;
        }
        dd($msg);
        dd($getEmployee);
        
    }

    public function makeHrSalaryProvisionJournal($request='')
    {
        $getSalary = $this->getSalaryByMonthForUnitJournal($request);
        //return $request;
        $sum = $this->summaryForAllJournal($getSalary);
        // dd($sum);
        if($sum->totalTiffinAmount == 0 && $sum->totalNightAmount == 0 && $request['unit_id'] == 3){
            $reStartDate = date('Y-m-d', strtotime($request['year_month'].'-01'));
            $reEndDate = date('Y-m-t', strtotime($reStartDate));
            $getBill = DB::table('hr_bill as hb')
                ->select('hb.bill_type', 'hb.amount')
                ->leftJoin('hr_as_basic_info as b', 'hb.as_id', 'b.as_id')
                ->where('b.as_unit_id', $request['unit_id'])
                ->whereBetween('bill_date', [$reStartDate, $reEndDate])
                ->where('hb.pay_status', 0)
                ->get();
            $billType = collect($getBill)->groupBy('bill_type', true)->map(function($q){
                return $q->sum('amount')??0;
            });
            $sum->totalTiffinAmount = $billType[1]??0;
            $sum->totalNightAmount = $billType[5]??0;
            $sum->totalDinnerAmount = ($billType[2]??0) + $sum->totalNightAmount;
        }

        // 
        $getUnit = Unit::orderBy('hr_unit_name','DESC')->get()->keyBy('hr_unit_id')->toArray(); //unit_by_id();
        // check already exists
        $getProvision = DB::table('pms.entries')
            ->select('debit', 'credit', 'notes')
            ->whereJsonContains('json_details', [['key' => 'unit_id','value' => $request['unit_id']],['key' => 'month','value' => $request['year_month']],['key' => 'category','value' => 'provision']])
            ->get()
            ->keyBy('notes');
        
        $systemExchangeRates = $this->financeService->current_exchange_rate('USD');
        $costCenters = [
            'prod' => $this->financeService->cost_center_by_unit_dept($request['unit_id'], 65),
            'hr' => $this->financeService->cost_center_by_unit_dept($request['unit_id'], 52),
            'mkt' => $this->financeService->cost_center_by_unit_dept($request['unit_id'], 53),
        ];

        // return $costCenters;
        // dd($costCenters);
        foreach ($costCenters as $key => $costCenter) {
            if ($costCenter === null) {
                /*return [
                    'type' => 'error',
                    'message' => "This Unit {$getUnit[$request['unit_id']]['hr_unit_name']} and Department {$key} cost center not found, Please contact Finance/IT team"
                ];*/
            }
        }
        
        //journal
        $journalInfo = [
            'unit_name' => $getUnit[$request['unit_id']]['hr_unit_short_name'],
            'unit_id' => $request['unit_id'],
            'year_month' => $request['year_month'],
            'exchange_rate_id' => $systemExchangeRates->id,
            'date' => date('Y-m-t H:i:s', strtotime("{$request['year_month']}-01 ".date('H:i:s'))),
            'category' => 'provision',
        ];

        $provisions = $this->setProvisionData($sum, $costCenters);
        $arr = [];
        foreach ($provisions as $name => $provision) {
            // $arr[] = [
            //     'debit' => 'debit_amount - '. $provision['amount'].', '.coa_info($provision['debit_account_id'])->id,
            //     'credit' => 'credit_amount - '. $provision['amount'].', '.coa_info($provision['credit_account_id'])->id,
            //     'name' => $name,
            //     'amount' => $provision['amount'],
            //     'cost_centre_id' => $provision['cost_center'] ? $provision['cost_center']->id : 1,
            //     'company_id' => $provision['cost_center'] ? $provision['cost_center']->company_id : 0,
            // ];
            if (!isset($getProvision[$name]) && $provision['amount'] > 0) {
                if(isset($provision['cost_center']->id)){
                    //$arr[] = 'id: '. @$provision['cost_center']->id .', co id: '. @$provision['cost_center']->company_id;
                    $journalInfo['debit'] = [['debit_account_id' => coa_info($provision['debit_account_id'])->id, 'debit_amount' => $provision['amount']]];
                    $journalInfo['credit'] = [['credit_account_id' => coa_info($provision['credit_account_id'])->id, 'credit_amount' => $provision['amount']]];
                    $journalInfo['name'] = $name;
                    $journalInfo['amount'] = $provision['amount'];
                    $journalInfo['cost_centre_id'] = $provision['cost_center'] ? $provision['cost_center']->id : 1;
                    $journalInfo['company_id'] = $provision['cost_center'] ? $provision['cost_center']->company_id : 0;
                    $arr[] = $this->processHrSalaryJournal($journalInfo);    
                }
            }
        }

        return $arr;
    }
    public function setProvisionData($sum, $costCenters)
    {
        return [
            'Wages' => [
                'amount' => $sum->totalOtAmount,
                'debit_account_id' => '501010201',
                'credit_account_id' => '302030202',
                'cost_center' => $costCenters['prod']
            ],
            'OT' => [
                'amount' => $sum->totalOTHourAmount,
                'debit_account_id' => '501010202',
                'credit_account_id' => '302030203',
                'cost_center' => $costCenters['prod']
            ],
            'Salary for Factory' => [
                'amount' => $sum->factoryAmount,
                'debit_account_id' => '501010301',
                'credit_account_id' => '302030210',
                'cost_center' => $costCenters['prod']
            ],
            'Salary for Admin' => [
                'amount' => $sum->adminAmount,
                'debit_account_id' => '5020101',
                'credit_account_id' => '302030201',
                'cost_center' => $costCenters['hr']
            ],
            'Salary for MKT' => [
                'amount' => $sum->mktAmount,
                'debit_account_id' => '5020201',
                'credit_account_id' => '302030209',
                'cost_center' => $costCenters['mkt']
            ],
            'Attendance Bonus' => [
                'amount' => $sum->totalAttBonus,
                'debit_account_id' => '501010209',
                'credit_account_id' => '302030205',
                'cost_center' => $costCenters['prod']
            ],
            'Production Incentive' => [
                'amount' => $sum->totalIncentive,
                'debit_account_id' => '501010203',
                'credit_account_id' => '302030204',
                'cost_center' => $costCenters['prod']
            ],
            'Tiffin Bill' => [
                'amount' => $sum->totalTiffinAmount,
                'debit_account_id' => '501010211',
                'credit_account_id' => '3020308',
                'cost_center' => $costCenters['prod']
            ],
            'Dinner Bill' => [
                'amount' => $sum->totalDinnerAmount,
                'debit_account_id' => '501010212',
                'credit_account_id' => '3020309',
                'cost_center' => $costCenters['prod']
            ],
            'Iftar Bill' => [
                'amount' => $sum->totalIftarAmount,
                'debit_account_id' => '501010213',
                'credit_account_id' => '3020310',
                'cost_center' => $costCenters['prod']
            ]
        ];
    }
    public function makeHrSalaryActualJournal($request='')
    {
        $getSalary = $this->getSalaryByMonthForUnitJournal($request);
        $sum = $this->summaryForAllJournal($getSalary);
        // bank part
        $sum->bankOtAdjust     = $getSalary->where('ot_status', 1)->where('pay_status', '!=', 1)->sum('others_adjust')??0;
        $sum->bankOTHourAmount = $getSalary->where('ot_status', 1)->where('pay_status', '!=', 1)->sum(function ($s) {
                                    return ($s->ot_hour * $s->ot_rate);
                                });
        $sum->bankAttBonus     = $getSalary->where('ot_status', 1)->where('pay_status', '!=', 1)->sum('attendance_bonus')??0;
        $sum->bankOtAmount     = $getSalary->where('ot_status', 1)->where('pay_status', '!=', 1)->sum('total_payable') - ($sum->bankOTHourAmount+$sum->bankOtAdjust + $sum->bankAttBonus);
        $sum->bankIncentive    = $getSalary->where('pay_status', '!=', 1)->sum('incentive_adjust')??0;
        $sum->bankTiffinAmount = $getSalary->where('pay_status', '!=', 1)->sum('tiffin_adjust')??0;
        $sum->bankNightAmount = $getSalary->where('pay_status', '!=', 1)->sum('night_adjust')??0;
        $sum->bankDinnerAmount = $getSalary->where('pay_status', '!=', 1)->sum('dinner_adjust')??0;
        $sum->bankIftarAmount  = $getSalary->where('pay_status', '!=', 1)->sum('iftar_adjust')??0;

        $sum->bankFactoryAmount = $getSalary->where('ot_status', 0)->whereIn('department_id', [58,60,61,62,63,65,66,73])->sum('bank_payable')??0;
        $sum->bankMktAmount = $getSalary->where('ot_status', 0)->whereIn('department_id', [53,56,71])->sum('bank_payable')??0;
        $sum->bankAdminAmount = $getSalary->where('ot_status', 0)->whereNotIn('department_id', [53,56,71,58,60,61,62,63,65,66,73])->sum('bank_payable')??0;
        
        // get provision journal
        // Retrieve system exchange rates and cost centers
        $systemExchangeRates = $this->financeService->current_exchange_rate('USD');
        $costCenters = [
            'prod' => $this->financeService->cost_center_by_unit_dept($request['unit_id'], 65),
            'hr' => $this->financeService->cost_center_by_unit_dept($request['unit_id'], 52),
            'mkt' => $this->financeService->cost_center_by_unit_dept($request['unit_id'], 53),
        ];

        // Validate cost centers
        foreach ($costCenters as $key => $costCenter) {
            if ($costCenter === null) {
                return [
                    'type' => 'error',
                    'message' => "This Unit {$getUnit[$request['unit_id']]['hr_unit_name']} and Department {$key} cost center not found, Please contact Finance/IT team"
                ];
            }
        }

        // Fetch provisions
        $getProvision = DB::table('pms.entries')
            ->select('debit', 'credit', 'notes')
            ->whereJsonContains('json_details', [
                ['key' => 'unit_id', 'value' => $request['unit_id']],
                ['key' => 'month', 'value' => $request['year_month']],
                ['key' => 'category', 'value' => 'provision']
            ])
            ->get()
            ->keyBy('notes');

        // Set provision data
        $provisions = $this->setProvisionData($sum, $costCenters);

        // Prepare journal info
        $journalInfo = [
            'unit_name' => $getUnit[$request['unit_id']]['hr_unit_short_name'],
            'unit_id' => $request['unit_id'],
            'year_month' => $request['year_month'],
            'exchange_rate_id' => $systemExchangeRates->id,
        ];

        // Helper function to create journal entry
        function createJournalEntry($journalInfo, $totalAmount, $bankAmount, $getProvision, $category, $coaDebit, $coaCredit, $coaBank, $coaCash, $costCenter, $processHrSalaryJournal) {
            if ($totalAmount > 0) {
                $journalInfo['debit'] = [];
                $journalInfo['credit'] = [];
                $journalInfo['name'] = $category;
                $journalInfo['cost_centre_id'] = $costCenter->id;
                $journalInfo['company_id'] = $costCenter->company_id;
                
                $dateFormat = function($format, $dateString = 'now') {
                    return date($format, strtotime($dateString));
                };

                $setJournalEntry = function($debitAccountId, $debitAmount, $creditAccountId, $creditAmount, $category, $date, $journalInfo, $processHrSalaryJournal) {
                    $journalInfo['debit'][0]['debit_account_id'] = coa_info($debitAccountId)->id;
                    $journalInfo['debit'][0]['debit_amount'] = $debitAmount;
                    $journalInfo['credit'][0]['credit_account_id'] = coa_info($creditAccountId)->id;
                    $journalInfo['credit'][0]['credit_amount'] = $creditAmount;
                    $journalInfo['amount'] = $debitAmount;
                    $journalInfo['date'] = $date;
                    $journalInfo['category'] = $category;
                    $processHrSalaryJournal($journalInfo);
                };

                if (!isset($getProvision[$category])) {
                    // Provision entry
                    $setJournalEntry($coaDebit, $totalAmount, $coaCredit, $totalAmount, 'provision', $dateFormat('Y-m-t H:i:s', "{$journalInfo['year_month']}-01"), $journalInfo, $processHrSalaryJournal);

                    // Actual entry
                    $setJournalEntry($coaCredit, $totalAmount, $coaBank, $totalAmount, 'actual', $dateFormat('Y-m-d H:i:s'), $journalInfo, $processHrSalaryJournal);
                    if ($remainAmount = $totalAmount - $bankAmount > 10) {
                        $journalInfo['credit'][1]['credit_account_id'] = coa_info($coaCash)->id;
                        $journalInfo['credit'][1]['credit_amount'] = $remainAmount;
                    }
                } else {
                    // Actual entry
                    $setJournalEntry($coaCredit, $getProvision[$category]->debit, 'bankAcc', $totalAmount, 'actual', $dateFormat('Y-m-d H:i:s'), $journalInfo, $processHrSalaryJournal);
                    if ($remainAmount = $totalAmount - $bankAmount > 10) {
                        $journalInfo['credit'][1]['credit_account_id'] = coa_info($coaCash)->id;
                        $journalInfo['credit'][1]['credit_amount'] = $remainAmount;
                    }
                    $provisionRemain = $getProvision[$category]->debit - $totalAmount;
                    if ($provisionRemain < 0) {
                        $journalInfo['debit'][2]['debit_account_id'] = coa_info($coaDebit)->id;
                        $journalInfo['debit'][2]['debit_amount'] = abs($provisionRemain);
                    } else {
                        $journalInfo['credit'][2]['credit_account_id'] = coa_info($coaDebit)->id;
                        $journalInfo['credit'][2]['credit_amount'] = abs($provisionRemain);
                    }
                }
            }
        }

        // Define categories and corresponding COA
        $categories = [
            ['sumProperty' => 'totalOtAmount', 'bankProperty' => 'bankOtAmount', 'category' => 'Wages', 'coaDebit' => '501010201', 'coaCredit' => '302030202'],
            ['sumProperty' => 'totalOTHourAmount', 'bankProperty' => 'bankOTHourAmount', 'category' => 'OT', 'coaDebit' => '501010202', 'coaCredit' => '302030203'],
            ['sumProperty' => 'factoryAmount', 'bankProperty' => 'bankFactoryAmount', 'category' => 'Salary for Factory', 'coaDebit' => '501010301', 'coaCredit' => '302030210'],
            ['sumProperty' => 'adminAmount', 'bankProperty' => 'bankAdminAmount', 'category' => 'Salary for Admin', 'coaDebit' => '5020101', 'coaCredit' => '302030201'],
            ['sumProperty' => 'mktAmount', 'bankProperty' => 'bankMktAmount', 'category' => 'Salary for MKT', 'coaDebit' => '5020201', 'coaCredit' => '302030209'],
            ['sumProperty' => 'totalAttBonus', 'bankProperty' => 'bankAttBonus', 'category' => 'Attendance Bonus', 'coaDebit' => '501010209', 'coaCredit' => '302030205'],
            ['sumProperty' => 'totalIncentive', 'bankProperty' => 'bankIncentive', 'category' => 'Production Incentive', 'coaDebit' => '501010203', 'coaCredit' => '302030204'],
            ['sumProperty' => 'totalTiffinAmount', 'bankProperty' => 'bankTiffinAmount', 'category' => 'Tiffin Bill', 'coaDebit' => '501010211', 'coaCredit' => '3020308'],
            ['sumProperty' => 'totalDinnerAmount', 'bankProperty' => 'bankDinnerAmount', 'category' => 'Dinner Bill', 'coaDebit' => '501010212', 'coaCredit' => '3020309'],
            ['sumProperty' => 'totalIftarAmount', 'bankProperty' => 'bankIftarAmount', 'category' => 'Iftar Bill', 'coaDebit' => '501010213', 'coaCredit' => '3020310'],
        ];

        // Create journal entries for each category
        foreach ($categories as $category) {
            if(in_array($request['unit_id'], [2, 8, 17])){
                $bankAccount = '10208020110';
            }else if(in_array($request['unit_id'], [3])){
                $bankAccount = '10208020116';
            }else{
                $bankAccount = '10208020102';
            }
            $cashAccount = '1020801';
            createJournalEntry(
                $journalInfo,
                $sum->{$category['sumProperty']},
                $sum->{$category['bankProperty']},
                $getProvision,
                $category['category'],
                $category['coaDebit'],
                $category['coaCredit'],
                $bankAccount,
                $cashAccount,
                $costCenters[$category['category'] === 'Salary for Admin' ? 'hr' : ($category['category'] === 'Salary for MKT' ? 'mkt' : 'prod')],
                [$this, 'processHrSalaryJournal']
            );
        }

        return 'success';
    }

    public function processHrSalaryJournal($journalInfo)
    {
        $data['type'] = 'success';
        //dd($journalInfo);
        try {
            $description = $journalInfo['unit_name'].' Month of '.$journalInfo['year_month'].' ';
            $journalInfo['des'] = $description.$journalInfo['name'];
            $journalInfo['item_details'] = [
                [
                    'key' => 'Unit',
                    'value' => $journalInfo['unit_name']
                ],[
                    'key' => 'month',
                    'value' => $journalInfo['year_month']
                ],[
                    'key' => 'Amount',
                    'value' => $journalInfo['amount']
                ],[
                    'key' => 'unit_id',
                    'value' => $journalInfo['unit_id']
                ],[
                    'key' => 'category',
                    'value' => $journalInfo['category']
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
                'unit_id' => $journalInfo['unit_id'],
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
            
            $result = $this->financeService->saveLedgerEntries(5, $journalInfo['date'], 1, '', $journalInfo['name'], $item_data, $journalInfo['exchange_rate_id'], 0, 0, 0, $journalInfo['company_id'], $json_data, '', 1);
            
            $data['message'] = 'Successfully journal created';
            $data['journal'] = $result;
        } catch (\Exception $e) {
            $data['type'] = 'error';
            $data['message'] = $e->getMessage();
        }
        return $data;
    }

    public function summaryForAllJournal($getSalary='')
    {
        $sum  = (object)[];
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
        $sum->totalOtAmount     = ($getSalary->where('ot_status', 1)->sum('total_payable')+$getSalary->where('ot_status', 1)->sum('stamp')) - ($sum->totalOTHourAmount+$sum->totalOtAdjust + $sum->totalAttBonus);
        $sum->totalIncentive    = $getSalary->sum('incentive_adjust')??0;
        $sum->totalTiffinAmount = $getSalary->sum('tiffin_adjust')??0;
        $sum->totalNightAmount = $getSalary->sum('night_adjust')??0;
        $sum->totalDinnerAmount = ($getSalary->sum('dinner_adjust')??0) + $sum->totalNightAmount;
        $sum->totalIftarAmount  = $getSalary->sum('iftar_adjust')??0;
        $sum->totalFoodDeduct   = $getSalary->sum('food_deduct')??0;
        
        // department wise staff
        $sum->factoryOtherAdj = $getSalary->where('ot_status', 0)->whereIn('department_id', [58,60,61,62,63,65,66,73])->sum('others_adjust')??0; // 65 department production
        $sum->mktOtherAdj = $getSalary->where('ot_status', 0)->whereIn('department_id', [53,56,71])->sum('others_adjust')??0; // 53 department MARKETING & MERCHANDISING
        $sum->adminOtherAdj = $getSalary->where('ot_status', 0)->whereNotIn('department_id', [53,56,71,58,60,61,62,63,65,66,73])->sum('others_adjust')??0;
        $sum->factoryAmount = ($getSalary->where('ot_status', 0)->whereIn('department_id', [58,60,61,62,63,65,66,73])->sum('total_payable') + $getSalary->where('ot_status', 0)->whereIn('department_id', [58,60,61,62,63,65,66,73])->sum('stamp'))-$sum->factoryOtherAdj??0;
        $sum->mktAmount = ($getSalary->where('ot_status', 0)->whereIn('department_id', [53,56,71])->sum('total_payable')+$getSalary->where('ot_status', 0)->whereIn('department_id', [53,56,71])->sum('stamp'))-$sum->mktOtherAdj??0;
        $sum->adminAmount = ($getSalary->where('ot_status', 0)->whereNotIn('department_id', [53,56,71,58,60,61,62,63,65,66,73])->sum('total_payable')+$getSalary->where('ot_status', 0)->whereNotIn('department_id', [53,56,71,58,60,61,62,63,65,66,73])->sum('stamp'))-$sum->adminOtherAdj??0;
        return $sum;
    }

    // modify salary
    public function employeeModifySalaryProcess($asIds, $month, $year, $unitId)
    {
        $data['type'] = 'error';
        try {
            $startDate = date('Y-m-d', strtotime($year.'-'.$month.'-01'));
            $endDate = date('Y-m-t', strtotime($startDate));
            if(count($asIds) == 0) {
                $data['message'] = 'No employee found';
                return $data;
            }
            // get attendance
            $getAtt = DB::table('hr_att_modification')
                ->selectRaw('
                    as_id,
                    SUM(ot_hour) as ot_hour,
                    SUM(tiffin_bill) as total_tiffin_bill,
                    SUM(dinner_bill) as total_dinner_bill,
                    SUM(night_bill) as total_night_bill,
                    SUM(lunch_bill) as total_lunch_bill,
                    SUM(ifter_bill) as total_ifter_bill,
                    COUNT(*) as present
                ')
                ->whereIn('as_id', $asIds)
                ->whereBetween('in_date', [$startDate, $endDate])
                ->groupBy('as_id')
                ->get()
                ->keyBy('as_id');
            $spAtt = DB::table('hr_att_special')
                ->select('as_id', DB::raw('SUM(ot_hour) as ot_hour'))
                ->whereIn('as_id', $asIds)
                ->whereBetween('in_date', [$startDate, $endDate])
                ->groupBy('as_id')
                ->pluck('ot_hour', 'as_id');

            if(count($getAtt) == 0) {
                $data['message'] = 'No attendance found';
                return $data;
            }

            $getEmployees = DB::table('hr_as_basic_info as b')
                ->select('b.as_id', 'b.associate_id', 'ben.ben_bank_amount', 'ben.ben_cash_amount', 'ben.ben_tds_amount')
                ->leftJoin('hr_benefits as ben', 'b.associate_id', 'ben.ben_as_id')
                ->whereIn('b.as_id', $asIds)
                ->get()
                ->keyBy('associate_id');
            
            $associateIds = collect($getEmployees)->pluck('associate_id')->unique()->values();
            $columns = Schema::getColumnListing('hr_monthly_salary');
            $columns = array_diff($columns, ['id', 'created_at', 'created_by', 'updated_at', 'updated_by']);

            $getActSalary = DB::table('hr_monthly_salary')
                ->select($columns)
                ->where('month', $month)
                ->where('year', $year)
                ->whereIn('as_id', $associateIds)
                ->get();
            $getPartialSalary = DB::table('hr_partial_salary as p')
                ->select('p.as_id', 'p.total_payable', 'p.cash_payable', 'p.bank_payable')
                ->whereIn('p.as_id', $asIds)
                ->where('p.month', $month)
                ->where('p.year', $year)
                ->get()
                ->keyBy('as_id');
            // adjustment salary inc, bonus
            $getAdj = DB::table('hr_salary_adjust_details as sad')
                ->join('hr_salary_adjust_master as sam', 'sad.salary_adjust_master_id', '=', 'sam.id')
                ->selectRaw('
                    sam.associate_id,
                    SUM(CASE WHEN sad.type = 3 THEN sad.amount ELSE 0 END) AS increment_adjust,
                    SUM(CASE WHEN sad.type = 4 THEN sad.amount ELSE 0 END) AS bonus_adjust
                ')
                ->whereIn('sam.associate_id', $associateIds)
                ->where('sam.month', $month)
                ->where('sam.year', $year)
                ->whereIn('sad.type', [3, 4])
                ->groupBy('sam.associate_id')
                ->get()
                ->keyBy('associate_id');
            // dd($getEmployees);

            $inserts = [];
            foreach ($getActSalary as $key => $salary) {
                $empBasic = $getEmployees[$salary->as_id]??null;
                
                $otAmountNew = 0;
                $otAmount = ($salary->ot_rate*$salary->ot_hour);
                $oldOtHour = $salary->ot_hour;
                $allBill = ($salary->tiffin_adjust+$salary->dinner_adjust+$salary->iftar_adjust+$salary->night_adjust);
                if($empBasic == null) {
                    continue;
                }
                $asId = $empBasic->as_id;
                $attInfo = $getAtt[$asId]??null;
                if($attInfo == null) {
                    continue;
                }
                $change = 0;
                if($salary->ot_status == 1) {
                    // att special ot
                    $fridayOt = $spAtt[$asId]??0;
                    if($fridayOt > 0) {
                        $attInfo->ot_hour = (float) $attInfo->ot_hour + $fridayOt;
                    }
                    if($salary->ot_hour != $attInfo->ot_hour) {
                        $change = 1;
                        $salary->ot_hour = $attInfo->ot_hour;
                        $otAmountNew = ($salary->ot_rate*$salary->ot_hour);
                    }
                } else {
                    if($salary->tiffin_adjust > 0 || $salary->dinner_adjust > 0 || $salary->iftar_adjust > 0 || $salary->night_adjust) {
                        $change = 1;
                    }
                }
                if($change == 1) {
                    $allNewBill = 
                        (float)$attInfo->total_tiffin_bill +
                        (float)$attInfo->total_dinner_bill +
                        (float)$attInfo->total_night_bill +
                        (float)$attInfo->total_lunch_bill +
                        (float)$attInfo->total_ifter_bill;


                    $totalPayable = $salary->total_payable - ($otAmount + $allBill);
                    $empBasic->incrementAdjust = isset($getAdj[$salary->as_id])?($getAdj[$salary->as_id]->increment_adjust??0):0;
                    $empBasic->bonusAdjust = isset($getAdj[$salary->as_id])?($getAdj[$salary->as_id]->bonus_adjust??0):0;
                    $empBasic->partialBankAmount = isset($getPartialSalary[$asId])?($getPartialSalary[$asId]->bank_payable??0):0;

                    $empBasic->totalPayable = ceil((float)($totalPayable+$otAmountNew+$allNewBill));
                    $getBankCash = $this->getEmployeeSalaryCashBank((array)$empBasic);

                    // adjustment
                    $salary->tiffin_adjust = $attInfo->total_tiffin_bill;
                    $salary->dinner_adjust = $attInfo->total_dinner_bill;
                    $salary->iftar_adjust = $attInfo->total_ifter_bill;
                    $salary->night_adjust = $attInfo->total_night_bill;
                    $salary->total_payable = $empBasic->totalPayable;
                    $salary->tds = $getBankCash['tds']??0;
                    $salary->cash_payable = $getBankCash['cashPayable']??0;
                    $salary->bank_payable = $getBankCash['bankPayable']??0;
                    $salary->pay_status = $getBankCash['payStatus']??1;
                    if ($salary->present != $attInfo->present) {

                        $totalDays = $salary->present
                            + $salary->absent
                            + $salary->holiday
                            + $salary->leave;

                        $salary->present = $attInfo->present;

                        $currentTotalDays = $salary->present
                            + $salary->absent
                            + $salary->holiday
                            + $salary->leave;

                        if ($totalDays > $currentTotalDays) {
                            $remainingDays = $totalDays - $currentTotalDays;

                            $salary->holiday += $remainingDays;

                            // optional: recompute if needed later
                            $currentTotalDays = $salary->present
                                + $salary->absent
                                + $salary->holiday
                                + $salary->leave;
                        }
                    }
                }
                $inserts[] = (array)$salary;
            }
            // dd($inserts);
            if (count($inserts) > 0) {
                collect($inserts)->chunk(25)->each(function ($chunk) {
                    DB::table('hr_salary_modification')->insertOrIgnore($chunk->toArray());
                });
            }

        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
            DB::table('error')->insert(['msg' => 'modify salary create error: '.$e->getMessage()]);
        }
        return $data;
    }
}