<?php
namespace App\Http\Controllers\Hr\Reports;
use App\Http\Controllers\Controller;
use App\Models\Hr\Unit;
use App\Repository\Hr\EmployeeRepository;
use DB, Validator, PDF;
use Illuminate\Http\Request;

class EmployeeReportController extends Controller
{
	protected $employeeRepository;

	public function __construct(EmployeeRepository $employeeRepository)
	{
		ini_set('zlib.output_compression', 1);
		$this->employeeRepository = $employeeRepository;
	}

    public function report(Request $request)
    {
    	$unitList   = Unit::whereIn('hr_unit_id', auth()->user()->unit_permissions())->
			pluck("hr_unit_name", "hr_unit_id");
    	$statusList = [
    		1 => 'Active', 
    		2 => 'Resign', 
    		3 => 'Terminate', 
    		4 => 'Suspend'
    	];

    	$info = array(); 
    	if (!empty($request->unit) && !empty($request->status))
    	{
	    	$info = array(
				"unit"        => $request->unit, 
				"status"      => $request->unit,
				"unit_name"   => $unitList[$request->unit],
				"status_name" => $statusList[$request->status]
			);
    	}
	    $title = null;	

		$reports = DB::table("hr_as_basic_info AS b")
			->select(
			"b.associate_id", 
			"b.as_name", 
			"b.as_doj", 
			"b.as_dob",
			"b.as_ot",
			"b.as_gender",
			"d.hr_designation_name",
			"d.hr_designation_grade",
			"s.hr_section_name",
			"dp.hr_department_name",
			"bn.ben_current_salary",
			"f.hr_floor_name",
			"l.hr_line_name",
			"adv.emp_adv_info_religion",
			"adv.emp_adv_info_per_dist",
			"hd.dis_name",
			DB::raw("
				CASE
					WHEN b.as_emp_type_id != 1 THEN d.hr_designation_grade
					ELSE NULL
				END AS hr_designation_grade
			") 
		)
		->leftJoin("hr_designation AS d", "d.hr_designation_id", "=", "b.as_designation_id")
		->leftJoin("hr_department AS dp", "dp.hr_department_id", "=", "b.as_department_id")
		->leftJoin("hr_section AS s", "s.hr_section_id", "=", "b.as_section_id")
		->leftJoin("hr_benefits AS bn", "bn.ben_as_id", "=", "b.associate_id")
        ->leftJoin("hr_floor AS f", "f.hr_floor_id", "=", "b.as_floor_id")
        ->leftJoin("hr_line AS l", "l.hr_line_id", "=", "b.as_line_id")
        ->leftJoin("hr_as_adv_info AS adv", "adv.emp_adv_info_as_id", "=", "b.associate_id")
        ->leftJoin("hr_dist AS hd", "hd.dis_id", "=", "adv.emp_adv_info_per_dist") 
		->where("b.as_unit_id", $request->unit)
		->whereIn('b.as_unit_id', auth()->user()->unit_permissions())
		->where("b.as_status", $request->status)		
		->orderBy("b.associate_id", "ASC")
		->get();

		foreach($reports AS $rp){ 
	         $title = DB::table("hr_education AS he") 
	         	->where("he.education_as_id",  $rp->associate_id)	
	         	->orderBy('he.education_level_id', "DESC")
				->leftJoin("hr_education_degree_title AS t", "t.id", "=","he.education_degree_id_1")
				->pluck("t.education_degree_title")
				->first();
			$rp->education_title = $title; 
		}

        if ($request->get('pdf') == true) 
        { 
            $pdf = PDF::loadView('hr/reports/employee_report_pdf', [
            	'info' => $info,
            	'reports' => $reports,
            	'title' => $rp->education_title
			]);
            return $pdf->download('Employee_Report_'.date('d_F_Y').'.pdf');
        }

		return view("hr/reports/employee_report", compact(
        	'info',
        	'reports',
        	'unitList',
        	'statusList',
        	'title'
        ));

    }

    public function summary()
    {
    	$data = [];
    	return view('hr.reports.employee.summary_index', compact('data'));
    }

    public function summaryReport(Request $request)
    {
    	// dd($request->all());
    	$date = $request->report_date ?? date('Y-m-d');

		$getEmployee = $this->employeeRepository
		    ->getEmployeeBy($request, $date, [
		        'as_unit_id','as_emp_type_id','as_area_id',
		        'as_department_id','as_section_id','as_ot'
		    ]);

		$unitSummary = [];
		$summary = [];
		$getEmployee = collect($getEmployee)->sortBy('as_unit_id');

		if ($getEmployee->isNotEmpty()) {

		    // ---- lookup lists once ----
		    $getUnit       = collect(unit_by_id())->pluck('hr_unit_short_name', 'hr_unit_id');
		    $getEmpType    = collect(emp_type_by_id())->pluck('hr_emp_type_name', 'emp_type_id');
		    $getArea       = collect(area_by_id())->pluck('hr_area_name', 'hr_area_id');
		    $getDepartment = collect(department_by_id())->pluck('hr_department_name', 'hr_department_id');
		    $getSection    = collect(section_by_id())->pluck('hr_section_name', 'hr_section_id');
		    $summary = [
				'total' => collect($getEmployee)->count()??0,
				'ot_total' => collect($getEmployee)->where('as_ot', 1)->count()??0,
				'non_ot_total' => collect($getEmployee)->where('as_ot', 0)->count()??0,
			];
		    // ---------- UNIT SUMMARY ----------
		    $unitSummary = $getEmployee
		        ->groupBy('as_unit_id')
		        ->map(function ($rows, $unitId) use ($getUnit) {
		            return (object)[
		                'unit_id'    => $unitId,
		                'unit_name'  => $getUnit[$unitId] ?? null,
		                'unit_count' => $rows->count(),
		                'ot_emp'     => $rows->where('as_ot', 1)->count(),
		                'non_ot_emp' => $rows->where('as_ot', 0)->count(),
		            ];
		        });
		    // dd($unitSummary);
		    // ---------- NESTED HIERARCHY ----------
		    $getEmployee = $getEmployee
		        ->groupBy('as_unit_id')
		        ->map(function ($unitRows, $unitId) use ($getUnit, $getArea, $getDepartment, $getSection) {

		            return (object)[
		                'unit_name'  => $getUnit[$unitId] ?? null,
		                'unit_count' => $unitRows->count(),

		                'data' => $unitRows->sortBy('as_area_id')->groupBy('as_area_id')
		                    ->map(function ($areaRows, $areaId) use ($getArea, $getDepartment, $getSection) {
		                        return (object)[
		                            'area_name'  => $getArea[$areaId] ?? null,
		                            'area_count' => $areaRows->count(),
		                            'area_id'    => $areaId,
		                            'data' => $areaRows->sortBy('as_department_id')->groupBy('as_department_id')
		                                ->map(function ($deptRows, $deptId) use ($getDepartment, $getSection) {
		                                    return (object)[
		                                        'department_name'  => $getDepartment[$deptId] ?? null,
		                                        'department_count' => $deptRows->count(),
		                                        'department_id'    => $deptId,

		                                        'data' => $deptRows->sortBy('as_section_id')->groupBy('as_section_id')
		                                            ->map(function ($secRows, $secId) use ($getSection) {
		                                                return (object)[
		                                                    'section_name'  => $getSection[$secId] ?? null,
		                                                    'section_count' => $secRows->count(),
		                                                    'section_id'    => $secId
		                                                ];
		                                            }),
		                                    ];
		                                }),
		                        ];
		                    }),
		            ];
		        });
		}

		unset($request->_token);
		$request->report_date = $date;
		
		return view('hr.reports.employee.summary_report',
		    compact('request', 'getEmployee', 'unitSummary', 'summary')
		)->render();

    }

    public function detailsReport(Request $request)
    {
    	// dd($request->all());
    	$date = isset($request->report_date)?$request->report_date:date('Y-m-d');
    	$getEmployee = DB::table('hr_as_basic_info as b')
    		->select('b.associate_id', 'b.as_name', 'b.as_pic', 'b.as_gender', 'b.as_ot', 'b.as_contact', 'b.as_subsection_id', 'b.as_section_id', 'b.as_department_id', 'b.as_emp_type_id', 'b.as_area_id', 'b.as_location', 'b.as_designation_id', 'b.as_unit_id', 'b.as_line_id', 'b.as_floor_id', 'ben.ben_current_salary as salary')
    		->leftJoin('hr_benefits as ben', 'ben.ben_as_id', 'b.associate_id')
    		->whereIn('b.as_unit_id', auth()->user()->unit_permissions())
            ->whereIn('b.as_location', auth()->user()->location_permissions())
    		->when(!empty($request->field) && !empty($request->value), function ($query) use($request){
                $query->where($request->field, $request->value);
            })
            ->when(!empty($request->area), function ($query) use($request){
                $query->where('b.as_area_id', $request->area);
            })
            ->when(!empty($request->unit), function ($query) use($request){
                $query->where('b.as_unit_id', $request->unit);
            })
            ->where('b.as_doj' , '<=', $date)
            ->where(function($q) use ($date){
                $q->where(function($qa) use ($date){
                    $qa->where('b.as_status',1);
                });
                $q->orWhere(function($qa) use ($date){
                    $qa->whereIn('b.as_status',[2,3,4,5,6,7,8]);
                    $qa->where('b.as_status_date' , '>=', $date);
                });

            })
            ->orderBy('b.temp_id', 'ASC')
    		->get();
    	// lib
    	$getUnit = collect(unit_by_id())->pluck('hr_unit_short_name', 'hr_unit_id');
		$getEmpType = collect(emp_type_by_id())->pluck('hr_emp_type_name', 'emp_type_id');
		$getArea = collect(area_by_id())->pluck('hr_area_name', 'hr_area_id');
		$getDepartment = collect(department_by_id())->pluck('hr_department_name', 'hr_department_id');
		$getDesignation = designation_by_id();
		$getSection = collect(section_by_id())->pluck('hr_section_name', 'hr_section_id');
		$getSubSection = collect(subSection_by_id())->pluck('hr_subsec_name', 'hr_subsec_id');
		$getFloor = collect(floor_by_id())->pluck('hr_floor_name', 'hr_floor_id');
		$getLine = collect(line_by_id())->pluck('hr_line_name', 'hr_line_id');
		$getLocation = collect(location_by_id())->pluck('hr_location_name', 'hr_location_id');

		// salary
		$salaryFlag = auth()->user()->can('Salary Report');

    	$getEmployee = collect($getEmployee)->map(function($q)use($getUnit, $getLocation, $getArea, $getDesignation, $getDepartment, $getSection, $getSubSection, $getFloor, $getLine, $salaryFlag){
    		$q->unit_name = $getUnit[$q->as_unit_id]?? null;
    		$q->location_name = $getLocation[$q->as_location]?? null;
    		$q->emp_type_name = $getEmpType[$q->as_emp_type_id]?? null;
    		$q->area_name = $getArea[$q->as_area_id]?? null;
    		$q->designation_name = $getDesignation[$q->as_designation_id]['hr_designation_name']?? null;
    		$q->grade_sequence = $getDesignation[$q->as_designation_id]['grade_sequence']??0;
    		$q->department_name = $getDepartment[$q->as_department_id]?? null;
    		$q->section_name = $getSection[$q->as_section_id]?? null;
    		$q->sub_section_name = $getSubSection[$q->as_subsection_id]?? null;
    		$q->floor_name = $getFloor[$q->as_floor_id]?? null;
    		$q->line_name = $getLine[$q->as_line_id]?? null;
    		$q->sl_key = $q->grade_sequence.$q->salary;
    		if(!$salaryFlag) {
    			$q->salary = '-';
    		}
    		return $q;
    	})->sortByDesc('sl_key');
    	
    	$subSectionSummary = collect($getEmployee)->groupBy('as_subsection_id')
			->map(function($q, $subsecKey){
				$subSection = (object)[];
				$subSection->name = $q->first()->sub_section_name;
				$subSection->id = $subsecKey;
				$subSection->count = $q->count()??0;
				$subSection->ot_count = $q->where('as_ot', 1)->count()??0;
				$subSection->non_ot_count = $q->where('as_ot', 0)->count()??0;
				return $subSection;
			});
		$locationList = collect($getEmployee)->pluck('location_name', 'as_location');
		$locationList = $locationList->prepend('ALL Location', 0);
		$subSectionList = collect($subSectionSummary)->pluck('name', 'id');
		$subSectionList = $subSectionList->prepend('ALL Sub Section', 0);
		// dd($locationList, $subSectionList);
		$unitName = '';
		$areaName = '';
		if(!empty($request->unit)) {
			$unitName = $getUnit[$request->unit]??null;
		}
		if(!empty($request->area)) {
			$areaName = $getArea[$request->area]??null;
		}

		if(isset($request->filter_location) && $request->filter_location != 0) {
			$getEmployee = collect($getEmployee)->where('as_location', $request->filter_location);
		}else{
			$request->filter_location = 0;
		}

		$summary = [
			'total' => collect($getEmployee)->count()??0,
			'ot_total' => collect($getEmployee)->where('as_ot', 1)->count()??0,
			'non_ot_total' => collect($getEmployee)->where('as_ot', 0)->count()??0,
		];
		$subSectionFilterStatus = null;
		$otNonOtFilterStatus = null;
		if(isset($request->filter_sub_section) && $request->filter_sub_section != 0 && $request->filter_sub_section != null) {
			$getEmployee = collect($getEmployee)->where('as_subsection_id', $request->filter_sub_section);
			$subSectionFilterStatus = $request->filter_sub_section;
		}else{
			$request->filter_sub_section = 0;
		}
		if(isset($request->filter_ot_nonot) && $request->filter_ot_nonot != null) {
			$getEmployee = collect($getEmployee)->where('as_ot', $request->filter_ot_nonot);
			$otNonOtFilterStatus = $request->filter_ot_nonot;
		}else{
			$request->filter_ot_nonot = null;
		}
		$requestInput = request()->all();
		unset($requestInput['filter_location']);
		unset($requestInput['filter_sub_section']);
		unset($requestInput['filter_ot_nonot']);
		
		$queryParam = http_build_query($requestInput);
		
		$totalEmp = collect($getEmployee)->count()??0;
		return view('hr.reports.employee.employee_details', compact('request', 'totalEmp', 'subSectionSummary', 'getEmployee', 'unitName', 'areaName', 'locationList', 'subSectionList', 'queryParam', 'summary', 'otNonOtFilterStatus', 'subSectionFilterStatus'))->render();
    	
    }

}
