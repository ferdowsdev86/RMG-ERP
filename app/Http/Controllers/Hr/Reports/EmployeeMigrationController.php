<?php

namespace App\Http\Controllers\Hr\Reports;

use App\Http\Controllers\Controller;
use App\Models\Hr\Benefits;
use Illuminate\Http\Request;
use DB;

class EmployeeMigrationController extends Controller
{
    public function __construct()
    {
        ini_set('zlib.output_compression', 1);
    }

    public function index()
    {
        $yearMonth = $request->year_month??date('Y-m');
        $unitList  = collect(unit_by_id())->pluck('hr_unit_name', 'hr_unit_id');

        $locationList  = collect(location_by_id())->pluck('hr_location_name', 'hr_location_id');

        $areaList  = collect(area_by_id())->pluck('hr_area_name', 'hr_area_id');
        $salaryMin = 0;
        $salaryMax = Benefits::getSalaryRangeMax();
        return view('hr.reports.employee_migration.index', compact('unitList','areaList', 'salaryMin', 'salaryMax', 'locationList', 'yearMonth'));
    }

    public function report(Request $request)
    {
        $input = $request->all();

        try {
            $input['report_group'] = 'ot_status';
            $group = $input['report_group'];
            $data['unit'] = unit_by_id();
            $data['location'] = location_by_id();
            $data['area'] = area_by_id();
            $data['department'] = department_by_id();
            $data['section'] = section_by_id();
            $data['subSection'] = subSection_by_id();
            $data['designation'] = designation_by_id();
            $data['input'] = $input; 
            
            $getEmployee = DB::table('hr_as_basic_info')
                ->select('associate_id', 'as_status', 'as_doj', DB::raw('DATE_FORMAT(as_doj, "%Y-%m") as joinmonth'), 'as_ot as ot_status', 'as_status_date', 'as_department_id', DB::raw('(CASE WHEN as_unit_id IN (1,4,5) THEN 1 ELSE as_unit_id END) AS as_unit_id'))
                ->where(function($query) use ($input){
                  $query->whereBetween(DB::raw('DATE_FORMAT(as_doj, "%Y-%m")'), [date('Y-m', strtotime($input['month_from'])), date('Y-m', strtotime($input['month_to']))])
                        ->orWhereBetween(DB::raw('DATE_FORMAT(as_status_date, "%Y-%m")'), [date('Y-m', strtotime($input['month_from'])), date('Y-m', strtotime($input['month_to']))]);
                })
                // ->whereNotIn('as_status', [1,6])
                ->whereIn('as_unit_id', auth()->user()->unit_permissions())
                ->whereIn('as_location', auth()->user()->location_permissions())
                ->whereIn('as_unit_id', $input['unit'])
                ->whereIn('as_location', $input['location'])
                ->where('as_status', '!=', 0)
                ->orderBy('joinmonth', 'asc')
                ->get();
            $querySalary = DB::table('hr_monthly_salary')
                ->select('as_id', 'month', 'year', DB::raw("CONCAT(year,'-',month) AS yearmonth"),'ot_status', 'sub_section_id', 'gross', 'emp_status', 'location_id', 'pay_type', 'designation_id', DB::raw('(CASE WHEN unit_id IN (1,4,5) THEN 1 ELSE unit_id END) AS unit_id'))
                ->whereBetween(DB::raw("CONCAT(year,'-',month)"), [date('Y-m', strtotime($input['month_from'])), date('Y-m', strtotime($input['month_to']))])
                ->whereIn('unit_id', auth()->user()->unit_permissions())
                ->whereIn('location_id', auth()->user()->location_permissions())
                ->whereIn('unit_id', $input['unit'])
                ->whereIn('location_id', $input['location']);
                if($input['subSection'] != ''){
                    $querySalary->where('sub_section_id', $input['subSection']);
                }
                if($input['designation'] != ''){
                    $querySalary->where('designation_id', $input['designation']);
                }
                
                if($input['otnonot'] != ''){
                    $querySalary->where('ot_status', $input['otnonot']);
                }
            $getSalary = $querySalary->orderBy('yearmonth', 'asc')
                ->get();

            $getSalaryInfo = collect($getSalary)->map(function($q) use ($data){
                $q->as_section_id = $data['subSection'][$q->sub_section_id]['hr_subsec_section_id']??'';
                $q->as_department_id = $data['subSection'][$q->sub_section_id]['hr_subsec_department_id']??'';
                $q->as_area_id = $data['subSection'][$q->sub_section_id]['hr_subsec_area_id']??'';
                $q->as_unit_id = $q->unit_id;
                $q->as_location = $q->location_id;
                $q->as_designation_id = $q->designation_id;
                $q->as_subsection_id = $q->sub_section_id;
                return $q;
            });
            $data['getData'] = collect($getSalaryInfo)->groupBy('as_unit_id', true)
                ->map(function($u, $ukey)use($getEmployee){
                    return collect($u)->groupBy('yearmonth', true)
                        ->map(function($m, $mk)use($getEmployee, $ukey){
                            return collect($m)->groupBy('ot_status', true)
                                ->map(function($o, $okey)use($getEmployee, $mk, $ukey){
                                    $d = (object)[];
                                    $d->join_emp = collect($getEmployee)->where('as_unit_id', $ukey)->whereBetween('as_doj', [date('Y-m-d', strtotime($mk.'-01')), date('Y-m-t', strtotime($mk.'-01'))])->where('ot_status', $okey)->count()??0;
                                    $leftList = collect($getEmployee)->where('as_unit_id', $ukey)->whereBetween('as_status_date', [date('Y-m-d', strtotime($mk.'-01')), date('Y-m-t', strtotime($mk.'-01'))])->whereNotIn('as_status', [1,6])->where('ot_status', $okey);
                                    $d->left_emp = $leftList->count()??0;
                                    $d->active_emp = collect($o)->where('emp_status', 1)->count();
                                    $d->department_wise = collect($leftList)->groupBy('as_department_id', true)
                                        ->map(function($depart){
                                            return $depart->count()??0;
                                        });
                                    // $d->department_wise = collect($o)->groupBy('as_department_id', true)
                                    //     ->map(function($depart){
                                    //         return $depart->where('emp_status', 1)->count()??0;
                                    //     });
                                    return $d;
                                });

                        });
                });
            $data['department'] = collect($data['department'])->map(function($d, $k){
                if($k == 65){
                    $d['sl'] = 20;
                    $d['sort_name'] = 'Prod';
                }else if($k == 66){
                    $d['sl'] = 19;
                    $d['sort_name'] = 'Qlt';
                }else if($k == 63){
                    $d['sl'] = 18;
                    $d['sort_name'] = 'Mnt';
                }else if($k == 61){
                    $d['sl'] = 17;
                    $d['sort_name'] = 'CAD';
                }else if($k == 52){
                    $d['sl'] = 16;
                    $d['sort_name'] = 'HR';
                }else if($k == 54){
                    $d['sl'] = 15;
                    $d['sort_name'] = 'Finance';
                }else if($k == 56){
                    $d['sl'] = 14;
                    $d['sort_name'] = 'Comm';
                }else if($k == 55){
                    $d['sl'] = 13;
                    $d['sort_name'] = 'ICT';
                }else if($k == 60){
                    $d['sl'] = 12;
                    $d['sort_name'] = 'IE';
                }else if($k == 62){
                    $d['sl'] = 11;
                    $d['sort_name'] = 'Store';
                }else if($k == 64){
                    $d['sl'] = 10;
                    $d['sort_name'] = 'Trans';
                }else if($k == 58){
                    $d['sl'] = 9;
                    $d['sort_name'] = 'Plan';
                }else if($k == 57){
                    $d['sl'] = 8;
                    $d['sort_name'] = 'Project';
                }else if($k == 53){
                    $d['sl'] = 7;
                    $d['sort_name'] = 'Mkt';
                }else if($k == 59){
                    $d['sl'] = 6;
                    $d['sort_name'] = 'Audit';
                }else if($k == 67){
                    $d['sl'] = 5;
                    $d['sort_name'] = 'Wash';
                }else if($k == 68){
                    $d['sl'] = 4;
                    $d['sort_name'] = 'ALL';
                }else{
                    $d['sl'] = 1;
                    $d['sort_name'] = $d->hr_department_name;
                }
                return $d;
            })->sortByDesc('sl');
            $data['type'] = 'success';
            return view('hr.reports.employee_migration.report', $data);
        } catch (\Exception $e) {
            $data['type'] = 'error';
            $data['message'] = $e->getMessage();
            return $data;
        }
    }
}
