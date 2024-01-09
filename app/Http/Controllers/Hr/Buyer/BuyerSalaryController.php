<?php

namespace App\Http\Controllers\Hr\Buyer;

use App\Exports\Hr\BuyerSalaryExport;
use App\Exports\Hr\SalarySheetExport;
use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\Hr\Area;
use App\Models\Hr\Benefits;
use App\Models\Hr\Department;
use App\Models\Hr\Floor;
use App\Models\Hr\HrMonthlySalary;
use App\Models\Hr\Leave;
use App\Models\Hr\Location;
use App\Models\Hr\SalaryAdjustMaster;
use App\Models\Hr\Section;
use App\Models\Hr\Subsection;
use App\Models\Hr\Unit;
use App\Models\Hr\YearlyHolyDay;
use App\Repository\Hr\EmployeeRepository;
use App\Repository\Hr\SalaryRepository;
use Carbon\Carbon;
use DB;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class BuyerSalaryController extends Controller
{
    protected $employee;
    public function __construct(SalaryRepository $salary, EmployeeRepository $employee)
    {
        ini_set('zlib.output_compression', 1);
        $this->salary = $salary;
        $this->employee = $employee;
    }
    
    public function index()
    {
        
        try {
            $data['unitList'] = collect(unit_by_id())->pluck('hr_unit_name', 'hr_unit_id');
            
            $data['locationList']  = collect(location_by_id())->pluck('hr_location_name', 'hr_location_id');

            $data['areaList'] = collect(area_by_id())->pluck('hr_area_name', 'hr_area_id');
            $data['floorList'] = floor_by_id();
            $data['salaryMin'] = 0;
            $data['salaryMax'] = Benefits::getSalaryRangeMax();

            return view('hr.buyer.front.salary_index', $data);
        } catch(\Exception $e) {
            return $e->getMessage();
        }
    }

    public function unitWise(Request $request)
    {
        $buyer = DB::table('hr_buyer_template')->where('table_alias', auth()->user()->name)->first();
        $salarytable = 'hr_buyer_salary_'.$buyer->table_alias;

        $input = $request->all();
        $input['unit'] = $input['unit']??'';
        $input['department'] = $input['department']??'';
        $input['section'] = $input['section']??'';
        $input['subSection'] = $input['subSection']??'';
        $input['month'] = date('m', strtotime($input['month_year']));
        $input['year'] = date('Y', strtotime($input['month_year']));
        
        try {
            
            // ignore line
            /*$ignore = 1;

            if($input['unit'] != null && $input['department'] == ''  && $input['section'] == ''){
                $ignore = 0;
            }

            if(isset($input['line'])){
                if($input['line'] == 324) $ignore = 0;
            }*/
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

            $queryData = DB::table($salarytable.' as s')
           ->whereIn('s.unit_id', auth()->user()->unit_permissions())
            ->whereIn('s.location_id', auth()->user()->location_permissions())
            ->where('s.year', $input['year'])
            ->where('s.month', $input['month'])
            ->whereBetween('s.gross', [$input['min_sal'], $input['max_sal']])
            //->whereNotIn('s.as_id', config('base.ignore_salary'))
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
               return $query->where('s.subsection_id', $input['subSection']);
            });
           /* if($ignore == 1){
                $queryData->where( function ($q) use ($ignore){
                    return  $q->where('emp.as_line_id','!=', 324)
                        ->orWhereNull('emp.as_line_id');
                });
            }*/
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
                $join->on('emp.as_id','s.as_id')->addBinding($employeeData->getBindings());
            });
            $queryData->leftjoin(DB::raw('(' . $subSectionDataSql. ') AS subsec'), function($join) use ($subSectionData) {
                $join->on('subsec.hr_subsec_id','s.subsection_id')->addBinding($subSectionData->getBindings());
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

                
            $queryData->select('s.*','emp.associate_id', 'emp.as_doj', 's.unit_id AS as_unit_id','s.location_id AS as_location', 's.designation_id AS as_designation_id', 's.ot_status AS as_ot', 'emp.as_section_id', 's.location_id', 'bemp.hr_bn_associate_name', 'emp.as_oracle_code',DB::raw('s.ot_hour * s.ot_rate as ot_amount'), 'subsec.hr_subsec_area_id AS as_area_id', 'subsec.hr_subsec_department_id AS as_department_id', 'subsec.hr_subsec_section_id AS as_section_id');
            $getSalaryList = $queryData->orderBy('emp.as_oracle_sl', 'asc')->orderBy('emp.temp_id','asc')->get();
            
            $totalSalary = round($getSalaryList->sum("total_payable"));
            $totalCashSalary = round($getSalaryList->sum("cash_payable"));
            $totalBankSalary = round($getSalaryList->sum("bank_payable"));
            $totalStamp = round($getSalaryList->sum("stamp"));
            $totalTax = round($getSalaryList->sum("tds"));
            $totalOtHour = ($getSalaryList->sum("ot_hour"));
            $totalOTAmount = round($getSalaryList->sum("ot_amount"));
            $totalAdvanceAmount = round($getSalaryList->sum("partial_amount"));
            $totalEmployees = count($getSalaryList);
            // return $totalEmployees;
            $employeeAssociates = collect($getSalaryList)->pluck('associate_id')->toArray();

            // salary adjust
            $salaryAddDeduct = DB::table('hr_salary_add_deduct')
                ->where('year', $input['year'])
                ->where('month', $input['month'])
                ->whereIn('associate_id', $employeeAssociates)
                ->get()->keyBy('associate_id')->toArray();
            // employee designation
            $designation = designation_by_id();
            $getSection = section_by_id();
            // return $designation;

            $locationDataSet = $getSalaryList->toArray();
            // return $locationDataSet;
            if($input['unit'] != null){
                $locationList = array_column($locationDataSet, 'unit_id');
                $uniqueLocation = array_unique($locationList);
            }elseif($input['unit'] == null){
                $locationList = array_column($locationDataSet, 'unit_id');
                $uniqueLocation = array_unique($locationList);
            }

            $salaryAdjust = DB::table('hr_salary_adjust_master AS m')
            ->select(DB::raw("concat(IFNULL(d.date, ''),' ',IFNULL(d.comment, '')) as data"),'m.associate_id','d.*')
            ->where('m.month', date('m', strtotime($request->month_year)))
            ->where('m.year', date('Y', strtotime($request->month_year)))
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
            $pageHead['totalAdvanceAmount'] = $totalAdvanceAmount;
            $pageHead['totalStamp'] = $totalStamp;
            $pageHead['totalEmployees'] = $totalEmployees;
            $pageHead = (object)$pageHead;

            /*if($input['unit'] == null){*/
                
                $view =  view('hr.buyer.front.salary_sheet_group', compact('uniqueLocation', 'getSalaryList', 'pageHead','locationDataSet', 'info', 'salaryAddDeduct', 'designation', 'getSection', 'input','buyer', 'salaryAdjust'))->render();
            /*}else{
                $view = view('hr.operation.salary.salary_sheet_group', compact('uniqueLocation', 'getSalaryList', 'pageHead','locationDataSet', 'info', 'salaryAddDeduct', 'designation', 'getSection', 'input'))->render();
            }*/

            return response(['view' => $view]);
        } catch (\Exception $e) {
            $bug = $e->getMessage();
            return $bug;
        }
    }


    public function employeeWise(Request $request)
    {
        $buyer = DB::table('hr_buyer_template')->where('table_alias', auth()->user()->name)->first();
        $salarytable = 'hr_buyer_salary_'.$buyer->table_alias;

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

            $queryData = DB::table($salarytable.' as s')
            ->where('s.year', $input['year'])
            ->where('s.month', $input['month'])
            ->whereIn('emp.associate_id', $input['as_id']);
            $queryData->leftjoin(DB::raw('(' . $employeeDataSql. ') AS emp'), function($join) use ($employeeData) {
                $join->on('emp.as_id','s.as_id')->addBinding($employeeData->getBindings());
            });

            $queryData->leftjoin(DB::raw('(' . $employeeBanDataSql. ') AS bemp'), function($join) use ($employeeBanData) {
                $join->on('bemp.hr_bn_associate_id','emp.associate_id')->addBinding($employeeBanData->getBindings());
            });
            $queryData->leftjoin(DB::raw('(' . $subSectionDataSql. ') AS subsec'), function($join) use ($subSectionData) {
                $join->on('subsec.hr_subsec_id','emp.as_subsection_id')->addBinding($subSectionData->getBindings());
            });
                
            $getSalaryList = $queryData->select('s.*','emp.associate_id', 'emp.as_doj', 's.ot_status AS as_ot','emp.as_oracle_code', 's.designation_id AS as_designation_id', 'emp.as_location','s.unit_id AS as_unit_id', 'bemp.hr_bn_associate_name', 'subsec.hr_subsec_area_id AS as_area_id', 'subsec.hr_subsec_department_id AS as_department_id', 'subsec.hr_subsec_section_id AS as_section_id')->get();
            // dd($getSalaryList);
            $employeeAssociates = $queryData->select('emp.associate_id')->pluck('emp.associate_id')->toArray();
            // salary adjust
            $salaryAddDeduct = DB::table('hr_salary_add_deduct')
                ->where('year', $input['year'])
                ->where('month', $input['month'])
                ->whereIn('associate_id', $employeeAssociates)
                ->get()->keyBy('associate_id')->toArray();

            $salaryAdjust = DB::table('hr_salary_adjust_master AS m')
            ->select(DB::raw("concat(IFNULL(d.date, ''),' ',IFNULL(d.comment, '')) as data"),'m.associate_id','d.*')
            ->whereIn('m.associate_id', $employeeAssociates)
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
            /*if($input['formattype'] == 0){*/
                $viewPage = 'hr.buyer.front.salary_sheet_single';
            /*}else{
                $viewPage = 'hr.operation.salary.load_salary_sheet';
            }*/
            return view($viewPage, compact('uniqueLocation', 'getSalaryList', 'pageHead','locationDataSet', 'info', 'salaryAddDeduct', 'designation', 'getSection', 'input','buyer', 'salaryAdjust'));
        } catch (\Exception $e) {
            $bug = $e->getMessage();
            return $bug;
        }
    }

    public function reports()
    {
        // $unitList  = Unit::where('hr_unit_status', '1')
        // ->whereIn('hr_unit_id', auth()->user()->unit_permissions())
        // ->orderBy('hr_unit_name', 'desc')
        // ->pluck('hr_unit_name', 'hr_unit_id');

        // $locationList  = Location::where('hr_location_status', '1')
        // ->whereIn('hr_location_id', auth()->user()->location_permissions())
        // ->orderBy('hr_location_name', 'desc')
        // ->pluck('hr_location_name', 'hr_location_id');

        // $areaList  = DB::table('hr_area')->where('hr_area_status', '1')->pluck('hr_area_name', 'hr_area_id');
        // $salaryMin = Benefits::getSalaryRangeMin();
        // $salaryMax = Benefits::getSalaryRangeMax();
        // return view('hr.buyer.reports.salary_index', compact('unitList','areaList', 'salaryMin', 'salaryMax', 'locationList'));

        $yearMonth = $request->year_month??date('Y-m');
        if(date('d') < 10){
            $yearMonth = date('Y-m', strtotime('-1 month'));
        }
        $data['yearMonth'] = $yearMonth;
        $data['salaryMax'] = Benefits::getSalaryRangeMax();
        return view('hr.buyer.reports.index', $data);
    }

    public function salaryReport(Request $request)
    {
        $input = $request->all();
        try {
            $buyer = DB::table('hr_buyer_template')->where('table_alias', auth()->user()->name)->first();
            $salarytable = 'hr_buyer_salary_'.$buyer->table_alias;

            
            $yearMonth = explode('-', $input['month']);
            $month = $yearMonth[1];
            $year = $yearMonth[0];


            $input['area']       = isset($request['area'])?$request['area']:'';
            $input['otnonot']    = isset($request['otnonot'])?$request['otnonot']:'';
            $input['department'] = isset($request['department'])?$request['department']:'';
            $input['line_id']    = isset($request['line_id'])?$request['line_id']:'';
            $input['floor_id']   = isset($request['floor_id'])?$request['floor_id']:'';
            $input['section']    = isset($request['section'])?$request['section']:'';
            $input['subSection'] = isset($request['subSection'])?$request['subSection']:'';
            $input['location'] = isset($request['location'])?$request['location']:'';

            // employee basic sql binding
            $employeeData = DB::table('hr_as_basic_info');
            $employeeData_sql = $employeeData->toSql();

            // employee benefit sql binding
            $benefitData = DB::table('hr_benefits');
            $benefitData_sql = $benefitData->toSql();

            // employee basic sql binding
            $designationData = DB::table('hr_designation');
            $designationData_sql = $designationData->toSql();

            // employee sub section sql binding
            $subSectionData = DB::table('hr_subsection');
            $subSectionDataSql = $subSectionData->toSql();

            $getEmployee = array();
            $format = $request['report_group'];
            $uniqueGroups = ['all'];

            $queryData = DB::table($salarytable.' AS s')
            ->whereNotIn('s.as_id', config('base.ignore_salary'))
            ->whereIn('s.unit_id', auth()->user()->unit_permissions())
            ->whereIn('s.location_id', auth()->user()->location_permissions());
            if($input['report_format'] == 0 && !empty($input['employee'])){
                $queryData->where('s.as_id', 'LIKE', '%'.$input['employee'] .'%');
            }
            $queryData->where('s.year', $year)
            ->where('s.month', $month)
            ->whereBetween('s.gross', [$input['min_sal'], $input['max_sal']])
            ->when(!empty($input['unit']), function ($query) use($input){
               return $query->where('s.unit_id',$input['unit']);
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
            ->when(!empty($input['pay_status']), function ($query) use($input){
                if($input['pay_status'] == 'cash'){
                    return $query->where('s.cash_payable', '>', 0);
                }elseif($input['pay_status'] != 'all'){
                    return $query->where('s.pay_type', $input['pay_status']);
                }
            })
            ->when(!empty($input['area']), function ($query) use($input){
               return $query->where('subsec.hr_subsec_area_id',$input['area']);
            })
            ->when(!empty($input['department']), function ($query) use($input){
               return $query->where('subsec.hr_subsec_department_id',$input['department']);
            })
            ->when(!empty($input['line_id']), function ($query) use($input){
               return $query->where('emp.as_line_id', $input['line_id']);
            })
            ->when(!empty($input['floor_id']), function ($query) use($input){
               return $query->where('emp.as_floor_id',$input['floor_id']);
            })
            ->when($request['otnonot']!=null, function ($query) use($input){
               return $query->where('s.ot_status',$input['otnonot']);
            })
            ->when(!empty($input['section']), function ($query) use($input){
               return $query->where('subsec.hr_subsec_section_id', $input['section']);
            })
            ->when(!empty($input['subSection']), function ($query) use($input){
               return $query->where('s.subsection_id', $input['subSection']);
            })
            ->orderBy('emp.as_department_id', 'ASC');
            $queryData->leftjoin(DB::raw('(' . $employeeData_sql. ') AS emp'), function($join) use ($employeeData) {
                $join->on('emp.as_id','s.as_id')->addBinding($employeeData->getBindings());
            });
            $queryData->leftjoin(DB::raw('(' . $benefitData_sql. ') AS ben'), function($join) use ($benefitData) {
                $join->on('ben.ben_as_id','emp.associate_id')->addBinding($benefitData->getBindings());
            });
            $queryData->leftjoin(DB::raw('(' . $designationData_sql. ') AS deg'), function($join) use ($designationData) {
                $join->on('deg.hr_designation_id','s.designation_id')->addBinding($designationData->getBindings());
            });
            $queryData->leftjoin(DB::raw('(' . $subSectionDataSql. ') AS subsec'), function($join) use ($subSectionData) {
                $join->on('subsec.hr_subsec_id','s.subsection_id')->addBinding($subSectionData->getBindings());
            });
           
            
            if($input['report_format'] == 1 && $input['report_group'] != null){
                $queryData->select(DB::raw('count(*) as total'), DB::raw('sum(total_payable) as groupTotal'),DB::raw('COUNT(CASE WHEN s.ot_status = 1 THEN s.ot_status END) AS ot, COUNT(CASE WHEN s.ot_status = 0 THEN s.ot_status END) AS nonot'),
                DB::raw('sum(salary_payable) as groupSalary'), DB::raw('sum(cash_payable) as groupCashSalary'),DB::raw('sum(stamp) as groupStamp'),DB::raw('sum(tds) as groupTds'), DB::raw('sum(bank_payable) as groupBankSalary'), DB::raw('sum(ot_hour) as groupOt'), DB::raw('sum(ot_hour * ot_rate) as groupOtAmount'),DB::raw("SUM(IF(ot_status=0,total_payable,0)) AS totalNonOt"),DB::raw("SUM(s.food_deduct) AS foodDeduct"), DB::raw("SUM(partial_amount) AS partialAmount"));
                if($input['report_group'] == 'as_unit_id'){
                    $queryData->addSelect('s.unit_id AS as_unit_id');
                    $queryData->groupBy('s.unit_id');
                }elseif($input['report_group'] == 'as_designation_id'){
                    $queryData->addSelect('s.designation_id AS as_designation_id');
                    $queryData->groupBy('s.designation_id');
                }elseif($input['report_group'] == 'as_subsection_id'){
                    $queryData->addSelect('s.sub_section_id AS as_subsection_id');
                    $queryData->groupBy('s.sub_section_id');
                }elseif($input['report_group'] == 'as_department_id'){
                    $queryData->addSelect('subsec.hr_subsec_department_id AS as_department_id');
                    $queryData->groupBy('subsec.hr_subsec_department_id');
                }elseif($input['report_group'] == 'as_section_id'){
                    $queryData->addSelect('subsec.hr_subsec_section_id AS as_section_id');
                    $queryData->groupBy('subsec.hr_subsec_section_id');
                }else{
                    $queryData->addSelect('emp.'.$input['report_group']);
                    $queryData->groupBy('emp.'.$input['report_group']);
                }
            }else{
                $queryData->select('s.unit_id AS as_unit_id','emp.associate_id AS associate_id', 's.designation_id AS as_designation_id','subsec.hr_subsec_area_id AS as_area_id', 'subsec.hr_subsec_department_id AS as_department_id', 'subsec.hr_subsec_section_id AS as_section_id', 's.subsection_id AS as_subsection_id', 's.pay_type AS bank_name');
                $queryData->addSelect('deg.hr_designation_position','deg.hr_designation_name', 'ben.bank_no','emp.as_id','emp.as_gender', 'emp.as_oracle_code', 'emp.as_line_id', 'emp.as_floor_id', 'emp.as_pic', 'emp.as_name', 's.present', 's.absent', 's.ot_hour', 's.ot_rate', 's.total_payable','s.salary_payable', 's.bank_payable', 's.cash_payable', 's.tds', 's.stamp', 's.pay_status',DB::raw('(ot_hour * ot_rate) as otAmount'), 's.partial_amount');
                
            }

            $getEmployee = $queryData->orderBy('deg.hr_designation_position', 'asc')->get();

            if($input['report_format'] == 1 && $input['report_group'] != null){
                $totalSalary = round(array_sum(array_column($getEmployee->toArray(),'groupTotal')));
                $totalCashSalary = round(array_sum(array_column($getEmployee->toArray(),'groupCashSalary')));
                $totalBankSalary = round(array_sum(array_column($getEmployee->toArray(),'groupBankSalary')));
                $totalStamp = round(array_sum(array_column($getEmployee->toArray(),'groupStamp')));
                $totalTax = round(array_sum(array_column($getEmployee->toArray(),'groupTds')));
                $totalEmployees = array_sum(array_column($getEmployee->toArray(),'total'));
                $totalOtHour = array_sum(array_column($getEmployee->toArray(),'groupOt'));
                $totalOTAmount = round(array_sum(array_column($getEmployee->toArray(),'groupOtAmount')));
                $totalPartialAmount = round(array_sum(array_column($getEmployee->toArray(),'partialAmount')));
            }else{
                $datas = collect($getEmployee);
                $totalSalary = round($datas->sum("total_payable"));
                $totalCashSalary = round($datas->sum("cash_payable"));
                $totalBankSalary = round($datas->sum("bank_payable"));
                $totalStamp = round($datas->sum("stamp"));
                $totalTax = round($datas->sum("tds"));
                $totalOtHour = ($datas->sum("ot_hour"));
                $totalOTAmount = round($datas->sum('otAmount'));
                $totalPartialAmount = round($datas->sum("partial_amount"));
                $totalEmployees = count($getEmployee);
            }

            if($format != null && count($getEmployee) > 0 && $input['report_format'] == 0){
                $getEmployeeArray = $getEmployee->toArray();
                $formatBy = array_column($getEmployeeArray, $request['report_group']);
                $uniqueGroups = array_unique($formatBy);
                if (!array_filter($uniqueGroups)) {
                    $uniqueGroups = ['all'];
                    $format = '';
                }
            }
            $uniqueGroupEmp = [];
            if($format != null && count($getEmployee) > 0 && $input['report_format'] == 0){
                $uniqueGroupEmp = collect($getEmployee)->groupBy($request['report_group'],true);
                
            }
            // dd($uniqueGroupEmp);
            if($input['pay_status'] == null){

                $view = view('hr.reports.monthly_activity.salary.report', compact('uniqueGroups', 'format', 'getEmployee', 'input', 'totalSalary', 'totalEmployees', 'totalOtHour','totalOTAmount', 'totalCashSalary', 'totalBankSalary', 'totalTax', 'totalStamp', 'totalPartialAmount'))->render();
            }else{
                $view = view('hr.reports.monthly_activity.salary.report_payment_wise', compact('uniqueGroups', 'format', 'getEmployee', 'input', 'totalSalary', 'totalEmployees', 'totalOtHour','totalOTAmount', 'totalCashSalary', 'totalBankSalary', 'totalTax', 'totalStamp', 'uniqueGroupEmp', 'totalPartialAmount'))->render();
            }
            return $view;
        } catch (\Exception $e) {
            return $e->getMessage();
            return 'error';
        }
    }

    public function salaryReportExcel(Request $request)
    {
        $input = $request->all();
        return Excel::download(new BuyerSalaryExport($input), 'salary.xlsx');
    }

    public function groupSalary(Request $request)
    {
        $input = $request->all();
        try {

            $buyer = DB::table('hr_buyer_template')->where('table_alias', auth()->user()->name)->first();
            $salarytable = 'hr_buyer_salary_'.$buyer->table_alias;

            $yearMonth = explode('-', $input['month']);
            $month = $yearMonth[1];
            $year = $yearMonth[0];

            $input['area']       = isset($request['area'])?$request['area']:'';
            $input['otnonot']    = isset($request['otnonot'])?$request['otnonot']:'';
            $input['department'] = isset($request['department'])?$request['department']:'';
            $input['line_id']    = isset($request['line_id'])?$request['line_id']:'';
            $input['floor_id']   = isset($request['floor_id'])?$request['floor_id']:'';
            $input['section']    = isset($request['section'])?$request['section']:'';
            $input['subSection'] = isset($request['subSection'])?$request['subSection']:'';

            // employee basic sql binding
            $employeeData = DB::table('hr_as_basic_info');
            $employeeData_sql = $employeeData->toSql();

            // employee benefit sql binding
            $benefitData = DB::table('hr_benefits');
            $benefitData_sql = $benefitData->toSql();

            // employee basic sql binding
            $designationData = DB::table('hr_designation');
            $designationData_sql = $designationData->toSql();

            $getEmployee = array();
            $format = $request['report_group'];
            $uniqueGroups = ['all'];

            $queryData = DB::table($salarytable.' AS s')
            ->whereNotIn('s.as_id', config('base.ignore_salary'))
            ->whereIn('s.unit_id', auth()->user()->unit_permissions())
            ->whereIn('s.location_id', auth()->user()->location_permissions())
            ->where('emp.'.$input['report_group'], $input['selected']);
            $queryData->where('s.year', $year)
            ->where('s.month', $month)
            ->whereBetween('s.gross', [$input['min_sal'], $input['max_sal']])
            ->when(!empty($input['unit']), function ($query) use($input){
               return $query->where('emp.as_unit_id',$input['unit']);
            })
            ->when(!empty($input['location']), function ($query) use($input){
               return $query->where('emp.as_location',$input['location']);
            })
            ->when(!empty($input['employee_status']), function ($query) use($input){
                if($input['employee_status'] == 25){
                    return $query->whereIn('s.emp_status', [2,5]);
                }else{
                   return $query->where('s.emp_status', $input['employee_status']);

                }
            })
            ->when(!empty($input['pay_status']), function ($query) use($input){
                if($input['pay_status'] == "cash"){
                    return $query->where('ben.ben_cash_amount', '>', 0);
                }elseif($input['pay_status'] != 'cash' && $input['pay_status'] != 'all'){
                    return $query->where('ben.bank_name',$input['pay_status']);
                }
            })
            ->when(!empty($input['area']), function ($query) use($input){
               return $query->where('emp.as_area_id',$input['area']);
            })
            ->when(!empty($input['department']), function ($query) use($input){
               return $query->where('emp.as_department_id',$input['department']);
            })
            ->when(!empty($input['line_id']), function ($query) use($input){
               return $query->where('emp.as_line_id', $input['line_id']);
            })
            ->when(!empty($input['floor_id']), function ($query) use($input){
               return $query->where('emp.as_floor_id',$input['floor_id']);
            })
            ->when($request['otnonot']!=null, function ($query) use($input){
               return $query->where('emp.as_ot',$input['otnonot']);
            })
            ->when(!empty($input['section']), function ($query) use($input){
               return $query->where('emp.as_section_id', $input['section']);
            })
            ->when(!empty($input['subSection']), function ($query) use($input){
               return $query->where('emp.as_subsection_id', $input['subSection']);
            })
            ->orderBy('emp.as_department_id', 'ASC');
            $queryData->leftjoin(DB::raw('(' . $employeeData_sql. ') AS emp'), function($join) use ($employeeData) {
                $join->on('emp.as_id','s.as_id')->addBinding($employeeData->getBindings());
            });
            $queryData->leftjoin(DB::raw('(' . $benefitData_sql. ') AS ben'), function($join) use ($benefitData) {
                $join->on('ben.ben_as_id','emp.associate_id')->addBinding($benefitData->getBindings());
            });
            $queryData->leftjoin(DB::raw('(' . $designationData_sql. ') AS deg'), function($join) use ($designationData) {
                $join->on('deg.hr_designation_id','emp.as_designation_id')->addBinding($designationData->getBindings());
            });

            $queryData->select('deg.hr_designation_position','deg.hr_designation_name', 'ben.bank_name','ben.bank_no', 'ben.ben_tds_amount','emp.as_id','emp.as_gender', 'emp.as_oracle_code', 'emp.associate_id', 'emp.as_unit_id', 'emp.as_line_id', 'emp.as_designation_id', 'emp.as_department_id', 'emp.as_floor_id', 'emp.as_pic', 'emp.as_name', 'emp.as_section_id', 's.present', 's.absent', 's.ot_hour', 's.ot_rate', 's.total_payable','s.salary_payable', 's.bank_payable', 's.cash_payable', 's.tds', 's.stamp', 's.pay_status');
            $totalSalary = round($queryData->sum("s.total_payable"));
            $totalCashSalary = round($queryData->sum("s.cash_payable"));
            $totalBankSalary = round($queryData->sum("s.bank_payable"));
            $totalStamp = round($queryData->sum("s.stamp"));
            $totalTax = round($queryData->sum("s.tds"));
            $totalOtHour = ($queryData->sum("s.ot_hour"));
            $totalOTAmount = round($queryData->sum(DB::raw('s.ot_hour * s.ot_rate')));

            $getEmployee = $queryData->orderBy('deg.hr_designation_position', 'asc')->get();
            
            $totalEmployees = count($getEmployee);
            $auditedEmployee = [];
            
            return view('hr.reports.monthly_activity.salary.group_salary_details', compact('uniqueGroups', 'format', 'getEmployee', 'input', 'totalSalary', 'totalEmployees', 'totalOtHour','totalOTAmount', 'totalCashSalary', 'totalBankSalary', 'totalTax', 'totalStamp', 'auditedEmployee'));
        } catch (\Exception $e) {
            return $e->getMessage();
            return 'error';
        }
    }

    public function payslip(Request $request)
    {

        $data = $request->all();
        $unitList      = Unit::where('hr_unit_status', '1')
            ->whereIn('hr_unit_id', auth()->user()->unit_permissions())
            ->orderBy('hr_unit_name', 'desc')
            ->pluck('hr_unit_name', 'hr_unit_id');
        $locationList  = Location::where('hr_location_status', '1')
        ->whereIn('hr_location_id', auth()->user()->location_permissions())
        ->orderBy('hr_location_name', 'desc')
        ->pluck('hr_location_name', 'hr_location_id');

         $areaList = Area::where('hr_area_status', '1')->pluck('hr_area_name', 'hr_area_id');

        
        $salaryMin      = Benefits::getSalaryRangeMin();
        $salaryMax     = Benefits::getSalaryRangeMax();
        $getYear      = HrMonthlySalary::select('year')->distinct('year')->orderBy('year', 'desc')->pluck('year');

        $floorList= DB::table('hr_floor')
                        ->where('hr_floor_unit_id', $request->unit)
                        ->pluck('hr_floor_name', 'hr_floor_id');

        $deptList= DB::table('hr_department')
                        ->where('hr_department_area_id', $request->area)
                        ->pluck('hr_department_name', 'hr_department_id');
        $sectionList= DB::table('hr_section')
                        ->where('hr_section_department_id', $request->department)
                        ->pluck('hr_section_name', 'hr_section_id');


        $subSectionList= DB::table('hr_subsection')
                        ->where('hr_subsec_section_id', $request->section)
                        ->pluck('hr_subsec_name', 'hr_subsec_id');

        return view("hr.buyer.front.payslip_index", compact(
            "data",
            "unitList",
            "areaList",
            "floorList",
            "deptList",
            "sectionList",
            "subSectionList",
            "getYear",
            "locationList",
            "salaryMin",
            "salaryMax"
        ));
    }

    public function unitWisePayslip(Request $request)
    {
        $buyer = DB::table('hr_buyer_template')->where('table_alias', auth()->user()->name)->first();
        $salarytable = 'hr_buyer_salary_'.$buyer->table_alias;

        $input = $request->all();
        $input['unit'] = $input['unit']??'';
        $input['department'] = $input['department']??'';
        $input['section'] = $input['section']??'';
        $input['subSection'] = $input['subSection']??'';
        $input['month'] = date('m', strtotime($input['month_year']));
        $input['year'] = date('Y', strtotime($input['month_year']));
        
        try {
            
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

            $queryData = DB::table($salarytable.' as s')
            ->whereIn('s.unit_id', auth()->user()->unit_permissions())
            ->whereIn('s.location_id', auth()->user()->location_permissions())
            ->where('s.year', $input['year'])
            ->where('s.month', $input['month'])
            ->whereBetween('s.gross', [$input['min_sal'], $input['max_sal']])
            //->whereNotIn('s.as_id', config('base.ignore_salary'))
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
               return $query->where('s.subsection_id', $input['subSection']);
            });
            if($ignore == 1){
                $queryData->where( function ($q) use ($ignore){
                    return  $q->where('emp.as_line_id','!=', 324)
                        ->orWhereNull('emp.as_line_id');
                });
            }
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
                $join->on('emp.as_id','s.as_id')->addBinding($employeeData->getBindings());
            });
            $queryData->leftjoin(DB::raw('(' . $subSectionDataSql. ') AS subsec'), function($join) use ($subSectionData) {
                $join->on('subsec.hr_subsec_id','s.subsection_id')->addBinding($subSectionData->getBindings());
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

                
            $queryData->select('s.*','emp.associate_id', 'emp.as_doj', 's.unit_id AS as_unit_id','s.location_id AS as_location', 's.designation_id AS as_designation_id', 's.ot_status AS as_ot', 'emp.as_section_id', 's.location_id', 'bemp.hr_bn_associate_name', 'emp.as_oracle_code',DB::raw('s.ot_hour * s.ot_rate as ot_amount'), 'subsec.hr_subsec_area_id AS as_area_id', 'subsec.hr_subsec_department_id AS as_department_id', 'subsec.hr_subsec_section_id AS as_section_id');
            $getSalaryList = $queryData->orderBy('emp.as_oracle_sl', 'asc')->orderBy('emp.temp_id','asc')->get();
            // dd($getSalaryList);
            $totalSalary = round($getSalaryList->sum("total_payable"));
            $totalCashSalary = round($getSalaryList->sum("cash_payable"));
            $totalBankSalary = round($getSalaryList->sum("bank_payable"));
            $totalStamp = round($getSalaryList->sum("stamp"));
            $totalTax = round($getSalaryList->sum("tds"));
            $totalOtHour = ($getSalaryList->sum("ot_hour"));
            $totalOTAmount = round($getSalaryList->sum("ot_amount"));
            $totalAdvanceAmount = round($getSalaryList->sum("partial_amount"));
            $totalEmployees = count($getSalaryList);
            // return $totalEmployees;
            $employeeAssociates = collect($getSalaryList)->pluck('associate_id')->toArray();

            // salary adjust
            $salaryAddDeduct = DB::table('hr_salary_add_deduct')
                ->where('year', $input['year'])
                ->where('month', $input['month'])
                ->whereIn('associate_id', $employeeAssociates)
                ->get()->keyBy('associate_id')->toArray();
            // employee designation
            $designation = designation_by_id();
            $getSection = section_by_id();
            // return $designation;

            $locationDataSet = $getSalaryList->toArray();
            // return $locationDataSet;
            if($input['unit'] != null){
                $locationList = array_column($locationDataSet, 'unit_id');
                $uniqueLocation = array_unique($locationList);
            }elseif($input['unit'] == null){
                $locationList = array_column($locationDataSet, 'unit_id');
                $uniqueLocation = array_unique($locationList);
            }
            
            $perPage = $input['perpage']??4;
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
            $pageHead['totalAdvanceAmount'] = $totalAdvanceAmount;
            $pageHead['totalStamp'] = $totalStamp;
            $pageHead['totalEmployees'] = $totalEmployees;
            $pageHead = (object)$pageHead;


                $view =  view('hr.buyer.front.buyer_pay_slip', compact('uniqueLocation', 'getSalaryList', 'pageHead','locationDataSet', 'info', 'salaryAddDeduct', 'designation', 'getSection', 'input','buyer'))->render();
           
            return response(['view' => $view]);
        } catch (\Exception $e) {
            $bug = $e->getMessage();
            return $bug;
        }
    }

    public function disburse(Request $request)
    {
        $buyer = DB::table('hr_buyer_template')->where('table_alias', auth()->user()->name)->first();
        $salarytable = 'hr_buyer_salary_'.$buyer->table_alias;
        $attTable = 'hr_buyer_att_'.$buyer->table_alias;
        
        $input = $request->all();
        $input['unit'] = $input['unit']??'';
        $input['location'] = $input['location']??'';
        $input['department'] = $input['department']??'';
        $input['section'] = $input['section']??'';
        $input['subSection'] = $input['subSection']??'';
        $input['month'] = date('m', strtotime($input['month_year']));
        $input['year'] = date('Y', strtotime($input['month_year']));
        // 
        // $com['unit']        = unit_by_id();
        // $com['location']    = location_by_id();
        // $com['line']        = line_by_id();
        $com['floor']       = floor_by_id();
        $com['department']  = department_by_id();
        // $com['designation'] = designation_by_id();
        $com['section']     = section_by_id();
        $com['subSection']  = subSection_by_id();
        $com['area']        = area_by_id();
        try {
            $info = [];
            if(isset($input['area'])){
                $info['area'] = $com['area'][$input['area']]['hr_area_name_bn']??'';
            }
            if(isset($input['floor'])){
                $info['floor'] = $com['floor'][$input['floor']]['hr_floor_name_bn']??'';
            }
            if(isset($input['department'])){
                $info['department'] = $com['department'][$input['department']]['hr_department_name_bn']??'';
            }
            if(isset($input['section'])){
                $info['section'] = $com['section'][$input['section']]['hr_section_name_bn']??'';
            }
            if(isset($input['subSection'])){
                $info['sub_sec'] = $com['subSection'][$input['subSection']]['hr_subsec_name_bn']??'';
            }
            // dd($input,$info);
            // employee info
            $employeeData = DB::table('hr_as_basic_info');
            $employeeDataSql = $employeeData->toSql();
            
            // employee bang la info
            $employeeBanData = DB::table('hr_employee_bengali');
            $employeeBanDataSql = $employeeBanData->toSql();

            // employee sub section sql binding
            $subSectionData = DB::table('hr_subsection');
            $subSectionDataSql = $subSectionData->toSql();

            $queryData = DB::table($salarytable.' as s')
            ->whereIn('s.unit_id', auth()->user()->unit_permissions())
            ->whereIn('s.location_id', auth()->user()->location_permissions())
            ->where('s.year', $input['year'])
            ->where('s.month', $input['month'])
            ->when(isset($input['max_sal']), function ($query) use($input){
               return $query->whereBetween('s.gross', [$input['min_sal'], $input['max_sal']]);
            })
            //->whereNotIn('s.as_id', config('base.ignore_salary'))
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
            ->when(isset($input['as_id']) && count($input['as_id']) > 0, function ($query) use($input){
               return $query->whereIn('emp.associate_id',$input['as_id']);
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
               return $query->where('s.subsection_id', $input['subSection']);
            })
            ->when(!empty($input['pay_status']), function ($query) use($input){
                if($input['pay_status'] == "cash"){
                    return $query->where('s.cash_payable', '>', 0);
                }elseif($input['pay_status'] != 'all'){
                    return $query->where('s.pay_type',$input['pay_status']);
                }
            });
           /* if($ignore == 1){
                $queryData->where( function ($q) use ($ignore){
                    return  $q->where('emp.as_line_id','!=', 324)
                        ->orWhereNull('emp.as_line_id');
                });
            }*/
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
                $join->on('emp.as_id','s.as_id')->addBinding($employeeData->getBindings());
            });
            $queryData->leftjoin(DB::raw('(' . $subSectionDataSql. ') AS subsec'), function($join) use ($subSectionData) {
                $join->on('subsec.hr_subsec_id','s.subsection_id')->addBinding($subSectionData->getBindings());
            });
            
            $queryData->leftjoin(DB::raw('(' . $employeeBanDataSql. ') AS bemp'), function($join) use ($employeeBanData) {
                $join->on('bemp.hr_bn_associate_id','emp.associate_id')->addBinding($employeeBanData->getBindings());
            });

            $queryData->select('s.*','emp.associate_id', 'emp.as_doj', 's.unit_id AS as_unit_id','s.location_id AS as_location', 's.designation_id AS as_designation_id', 's.ot_status AS as_ot', 'emp.as_section_id', 's.location_id', 'bemp.hr_bn_associate_name', 'emp.as_oracle_code',DB::raw('s.ot_hour * s.ot_rate as ot_amount'), 'subsec.hr_subsec_area_id AS as_area_id', 'subsec.hr_subsec_department_id AS as_department_id', 'subsec.hr_subsec_section_id AS as_section_id');
            $getSalaryList = $queryData->orderBy('emp.temp_id','asc')->get();
            // dd($getSalaryList);
            $totalSalary = round($getSalaryList->sum("total_payable"));
            $totalCashSalary = round($getSalaryList->sum("cash_payable"));
            $totalBankSalary = round($getSalaryList->sum("bank_payable"));
            $totalStamp = round($getSalaryList->sum("stamp"));
            $totalTax = round($getSalaryList->sum("tds"));
            $totalOtHour = ($getSalaryList->sum("ot_hour"));
            $totalOTAmount = round($getSalaryList->sum("ot_amount"));
            $totalAdvanceAmount = round($getSalaryList->sum("partial_amount"));
            $totalEmployees = count($getSalaryList);
            // return $totalEmployees;
            $employeeAssociates = collect($getSalaryList)->pluck('associate_id')->toArray();

            // salary adjust
            $salaryAddDeduct = DB::table('hr_salary_add_deduct')
                ->where('year', $input['year'])
                ->where('month', $input['month'])
                ->whereIn('associate_id', $employeeAssociates)
                ->get()->keyBy('associate_id')->toArray();
            // employee designation
            $designation = designation_by_id();
            $getSection = section_by_id();
            // return $designation;

            $locationDataSet = $getSalaryList->toArray();
            // return $locationDataSet;
            if($input['unit'] != null){
                $locationList = array_column($locationDataSet, 'unit_id');
                $uniqueLocation = array_unique($locationList);
            }elseif($input['unit'] == null){
                $locationList = array_column($locationDataSet, 'unit_id');
                $uniqueLocation = array_unique($locationList);
            }
            $firstDateMonth = date('Y-m-d', strtotime($request->month_year.'-01'));
            $lastDateMonth = date('Y-m-t', strtotime($firstDateMonth));

            $salaryIncrement = DB::table('hr_increment')
                ->select('associate_id','increment_amount')
                ->where('effective_date','>=',$firstDateMonth)
                ->where('effective_date','<=', $lastDateMonth)
                ->get()->keyBy('associate_id')->toArray();

            $salaryAdjust = DB::table('hr_salary_adjust_master AS m')
            ->select(DB::raw("concat(IFNULL(d.date, ''),' ',IFNULL(d.comment, '')) as data"),'m.associate_id','d.*')
            ->where('m.month', date('m', strtotime($request->month_year)))
            ->where('m.year', date('Y', strtotime($request->month_year)))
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

            // addition payment date
            $additionDate = DB::table($attTable)
                ->select('as_id', 'in_date')
                ->where(DB::raw('DATE_FORMAT(in_date, "%Y-%m")'), $input['month_year'])
                ->where('additional_flag', '>', 0)
                ->get()
                ->groupBy('as_id', true)
                ->map(function($p){
                    $s = (object) array();
                    $s->days = implode(',', collect($p)->pluck('in_date')->toArray());
                    return $s;
                });
            
            $salaryGazetteQuery = DB::table('hr_salary_gazette')
                ->select('associate_id', DB::raw('new_salary-old_salary as adjust'))
                ->where('yr_mon', $request->month_year);
            if(isset($request->unit) && $request->unit != ''){
                $salaryGazetteQuery->where('unit_id', $request->unit);
            }elseif(isset($request->as_id) && count($request->as_id) > 0){
                $salaryGazetteQuery->whereIn('associate_id', $request->as_id);
            }
            $salaryGazette = $salaryGazetteQuery->pluck('adjust', 'associate_id');

            $perPage = $input['perpage']??6;
            $locationDataSet = array_chunk($locationDataSet, $perPage, true);
            // dd($uniqueLocatiosn);
            // $title = $getUnit->hr_unit_name_bn;
            $pageHead['current_date'] = date('Y-m-d');
            $pageHead['current_time'] = date('H:i');
            $pageHead['unit_name']    = $getUnit->hr_unit_name_bn??'';
            $pageHead['for_date']     = $input['month_year'];
            $pageHead['floor_name']   = $input['floor']??'';
            $pageHead['month'] = $input['month'];
            $pageHead['year'] = $input['year'];
            $pageHead['totalSalary'] = $totalSalary;
            $pageHead['totalOtHour'] = $totalOtHour;
            $pageHead['totalOTAmount'] = $totalOTAmount;
            $pageHead['totalAdvanceAmount'] = $totalAdvanceAmount;
            $pageHead['totalStamp'] = $totalStamp;
            $pageHead['totalEmployees'] = $totalEmployees;
            $pageHead = (object)$pageHead;
            
            if($input['sheet'] == 0){
                
                $view =  view('hr.buyer.front.salary_sheet_group', compact('uniqueLocation', 'getSalaryList', 'pageHead','locationDataSet', 'info', 'salaryAddDeduct', 'designation', 'getSection', 'input','buyer', 'salaryAdjust', 'com', 'salaryIncrement', 'additionDate', 'salaryGazette'))->render();
            }else{
                $view =  view('hr.buyer.front.buyer_pay_slip', compact('uniqueLocation', 'getSalaryList', 'pageHead','locationDataSet', 'info', 'salaryAddDeduct', 'designation', 'getSection', 'input','buyer', 'com', 'salaryIncrement', 'additionDate', 'salaryGazette'))->render();
            }

            return response(['view' => $view]);
        } catch (\Exception $e) {
            $bug = $e->getMessage();
            return $bug;
        }
    }

    public function sheetReports(Request $request)
    {
        $data = $this->processSalary($request);
        $result = $this->salary->getSalaryReport($request, $data['getSalary']);
        if(isset($request->export)){
            $result['salaryAdjust'] = $data['salaryAdjust'];
            // type wise leave
            $result['leave_type'] = Leave::
                select('leave_ass_id', DB::raw('DATE_FORMAT(leave_to, "%Y-%m") as month_year'), DB::raw("SUM(CASE WHEN leave_type = 'Casual' THEN DATEDIFF(leave_to, leave_from)+1 END) AS casual"), DB::raw("SUM(CASE WHEN leave_type = 'Sick' THEN DATEDIFF(leave_to, leave_from)+1 END) AS sick"), DB::raw("SUM(CASE WHEN leave_type = 'Earned' THEN DATEDIFF(leave_to, leave_from)+1 END) AS earn"), DB::raw("SUM(CASE WHEN leave_type = 'Special' THEN DATEDIFF(leave_to, leave_from)+1 END) AS special"))
                ->where('leave_from', '>=', date('Y-m-d', strtotime($request->year_month.'-01')))
                ->where('leave_to', '<=', date('Y-m-t', strtotime($request->year_month.'-01')))
                ->groupBy('leave_ass_id', 'month_year')
                ->get()
                ->keyBy('leave_ass_id');


            $filename = 'Salary Report - ';
            $filename .= '.xlsx';
            return Excel::download(new SalarySheetExport($result, 'report'), $filename);
        }
        return view('hr.reports.salary.report', $result)->render();
    }

    public function processSalary($params)
    {
        // return $params->all();
        $buyer = DB::table('hr_buyer_template')->select('table_alias')->where('table_alias', auth()->user()->name)->first();
        $salarytable = 'hr_buyer_salary_'.$buyer->table_alias.' AS s';

        if(isset($params['emp_status']) && $params['emp_status'][0] == 25){
            $params['emp_status'] = [2,5];
        }else{
            $params['emp_status'] = $params['emp_status']??[1];
        }
        
        $yearMonthExp = explode('-', $params['year_month']);
        // basic
        $employeeData = DB::table('hr_as_basic_info');
        $employeeDataSql = $employeeData->toSql();
        // salary sheet
        $query = DB::table($salarytable)
            ->select('s.*','b.associate_id', 'b.as_name', 'b.as_line_id', 'b.as_floor_id', 'b.as_oracle_code', 'b.as_doj', 'b.as_oracle_sl', 'b.temp_id', 'b.as_contact', 'b.as_gender', 'b.as_status_date', DB::raw('round(ot_hour * ot_rate,2) AS ot_amount'));
        $query->leftjoin(DB::raw('(' . $employeeDataSql. ') AS b'), function($join) use ($employeeData) {
            $join->on('b.as_id','s.as_id')->addBinding($employeeData->getBindings());
        }); 
        $data = $query->whereIn('s.emp_status', $params['emp_status'])
            ->where('s.year', $yearMonthExp[0])
            ->where('s.month', $yearMonthExp[1])
            ->whereIn('s.unit_id', auth()->user()->unit_permissions())
            ->whereIn('s.location_id', auth()->user()->location_permissions())
            // ->when(isset($params['as_id']) && !empty($params['as_id']), function ($query) use($params){
            //    return $query->whereIn('as_id',$params['as_id']);
            // })
            ->when(isset($params['disbursed']) && !empty($params['disbursed']), function ($query) use($params){
               if($params['disbursed'] == 1){
                    return $query->whereNotNull('s.disburse_date');
                }else{
                    return $query->whereNull('s.disburse_date');
                }
            })
            ->orderBy('s.gross', 'desc')
            ->get();

        $salaryAdjust = DB::table('hr_salary_adjust_master AS m')
        ->select(DB::raw("concat(IFNULL(d.date, ''),' ',IFNULL(d.comment, '')) as data"),'m.associate_id','d.*')
        ->where('m.month', date('m', strtotime($params['year_month'])))
        ->where('m.year', date('Y', strtotime($params['year_month'])))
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

        $benefit = $this->getBenefitData(['bank_no']);

        $getSalary = collect($data)->map(function($q) use ($benefit, $salaryAdjust){
            $salaryAdjustAmount = 0;$bonusAdjustAmount = 0;
            if(isset($salaryAdjust[$q->associate_id][3])){
                $salaryAdjustAmount = $salaryAdjust[$q->associate_id][3]->sum;
            }

            if(isset($salaryAdjust[$q->associate_id][4])){
                $bonusAdjustAmount = $salaryAdjust[$q->associate_id][4]->sum;
            }
            $q->total_payable = $q->total_payable + $salaryAdjustAmount + $bonusAdjustAmount;
            $q->cash_payable = $q->cash_payable + $salaryAdjustAmount + $bonusAdjustAmount;
            $q->as_id = $q->associate_id;
            $q->bank_no = $benefit[$q->associate_id]->bank_no??'';
            return $q;
        });

        if(count($getSalary) > 0){
            $dataRow = $this->getSalaryByFilter($params, $getSalary);
            $getSalary = $this->employee->getEmployeeByFilter($params, $dataRow);
        }
        $result['salaryAdjust'] = $salaryAdjust;
        $result['getSalary'] = $getSalary;

        return $result;
    }

    protected function getBenefitData($selected=''){
        $query = DB::table('hr_benefits')
        ->select('ben_as_id');
        if($selected != null){
            $query->addSelect($selected);
        }
        return $query->get()->keyBy('ben_as_id');

    }

    public function getSalaryByFilter($input, $dataRow)
    {
        
        $subSection = subSection_by_id();
        $getFoodDeduct = $this->getFoodDeductList($input['year_month']);
        $getGrade = designation_grade_by_id();
        $getDesignation = designation_by_id();

        return collect($dataRow)->map(function($q) use ($subSection, $getFoodDeduct, $getGrade, $getDesignation) {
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
            $q->as_section_id = $subSection[$q->subsection_id]['hr_subsec_section_id']??'';
            $q->as_department_id = $subSection[$q->subsection_id]['hr_subsec_department_id']??'';
            $q->as_area_id = $subSection[$q->subsection_id]['hr_subsec_area_id']??'';
            $q->as_unit_id = $q->unit_id;
            $q->as_location = $q->location_id;
            $q->as_subsection_id = $q->subsection_id;
            $q->as_designation_id = $q->designation_id;
            $q->food_deduct = $getFoodDeduct[$q->as_id]??0;
            $q->serial = $q->as_oracle_sl.$q->temp_id;
            $q->service_length = Carbon::createFromFormat('Y-m-d', $q->as_doj)->diff(Carbon::now())->format('%y');
            $q->grade_sequence = $gradeSequence;
            $q->grade_name = $gradeName;
            unset($q->unit_id, $q->location_id, $q->subsection_id, $q->designation_id);
            return $q;
        });

        // return collect($getSalary)->sortByDesc('grade_sequence');
    }

    protected function getFoodDeductList($yearMonth)
    {
        $yearMonthExp = explode('-', $yearMonth);
        return DB::table('hr_salary_add_deduct')
        ->where('year', $yearMonthExp[0])
        ->where('month', $yearMonthExp[1])
        ->pluck('food_deduct', 'associate_id');
    }

}
