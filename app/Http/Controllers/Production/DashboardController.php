<?php

namespace App\Http\Controllers\Production;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB;

class DashboardController extends Controller
{
    public function __construct()
    {
        ini_set('zlib.output_compression', 1);
    }

    public function index()
    {
        $data['report_date'] = date('Y-m-d', strtotime('-1 day'));
        $data['current_date'] = date('Y-m-d');
        $data['unitList'] = collect(unit_by_id())->whereNotIn('hr_unit_id', [4,5,8])->pluck('hr_unit_short_name', 'hr_unit_id');
        return view('production.dashboard', compact('data'));
    }

    public function report(Request $request)
    {
        $input = $request->all();
        // get 3 unit data mbm, ceil, aql
        $value = array();
        $data['type'] = 'success';
        try {
            $date = date('Y-m-d', strtotime($request->date));
            $startDate = date('Y-m-01', strtotime($request->date));
            $endDate = $date;
            $getEmployee = DB::connection('hrm')
                ->table("hr_as_basic_info")
                ->select('as_id', 'as_doj', 'as_status_date', 'as_status', 'as_emp_type_id', 'as_subsection_id', 'as_department_id', DB::raw("CASE WHEN as_unit_id IN (1,4,5) then 1 ELSE as_unit_id END AS as_unit_id"))
                //->whereIn('as_unit_id', [1,2,3,4,5])
                ->whereNotIn('as_status', [0])
                ->get()
                ->keyBy('as_id');

            $requirement = collect($getEmployee)->whereBetween('as_doj', [$startDate, $endDate])->groupBy('as_unit_id', true);

            $lefty = collect($getEmployee)->whereBetween('as_status_date', [$startDate, $endDate])->whereIn('as_status', [2,5])->groupBy('as_unit_id', true);
            
            $mbmData = $this->getAttendanceData('hr_attendance_mbm', $startDate, $date, $getEmployee);
            $ceilData = $this->getAttendanceData('hr_attendance_ceil', $startDate, $date, $getEmployee); 
            $aqlData = $this->getAttendanceData('hr_attendance_aql', $startDate, $date, $getEmployee);
            // absent 
            $absent = DB::connection('hrm')
                ->table("hr_absent")
                ->select('associate_id', DB::raw("CASE WHEN hr_unit IN (1,4,5) then 1 ELSE hr_unit END AS hr_unit"))
                ->where('date', $date)
                ->get();
            $absentUnit = collect($absent)->groupBy('hr_unit', true)->map(function($q){
                return $q->count();
            });
            
            $value['MBM'] = $this->getProData($mbmData, $absentUnit[1]??0);
            $value['CEIL'] = $this->getProData($ceilData, $absentUnit[2]??0);
            $value['AQL'] = $this->getProData($aqlData, $absentUnit[3]??0);
            
            // production status
            $production = DB::table('group_production_status')
                ->select('unit_id', 'production_date', 'prod_plan', 'prod_achive', 'sah_plan', 'sah_achive', 'eff_plan', 'eff_achive', 'hour_plan')
                ->whereBetween('production_date', [$startDate, $endDate])
                ->get()
                ->groupBy('unit_id', true);
            $unit = collect(unit_by_id())->whereNotIn('hr_unit_id', [4,5,8])->pluck('hr_unit_id', 'hr_unit_short_name');
            $value['prodSta'] = collect($unit)->map(function($q, $k)use($date, $production, $requirement, $lefty){
                $p = (object)[];
                $prod = null;
                if(isset($production[$q])){
                    $prod = collect($production[$q])->where('production_date', $date)->first()??null;
                    if($prod != null){
                        $prod = (array)$prod;
                        $prod['prod_divi'] = $prod['prod_plan'] - $prod['prod_achive'];
                        $prod['prod_divi_per'] = 0;
                        if($prod['prod_divi'] != 0){
                            $prod['prod_divi_per'] = number_format((float)($prod['prod_divi']/$prod['prod_plan'])*100??0, 2, '.', '');
                        }
                        $prod['sah_divi'] = $prod['sah_plan'] - $prod['sah_achive'];
                        $prod['sah_divi_per'] = 0;
                        if($prod['sah_divi'] != 0){
                            $prod['sah_divi_per'] = number_format((float)($prod['sah_divi']/$prod['sah_plan'])*100??0, 2, '.', '');
                        }
                        $prod['eff_divi'] = $prod['eff_plan'] - $prod['eff_achive'];
                        $prod['eff_divi_per'] = 0;
                        if($prod['eff_divi'] != 0){
                            $prod['eff_divi_per'] = number_format((float)($prod['eff_divi']/$prod['eff_plan'])*100??0, 2, '.', '');
                        }
                    }
                }
                if($prod == null){
                    $prod = [
                        'prod_plan' => 0,
                        'prod_achive' => 0,
                        'prod_divi' => 0,
                        'prod_divi_per' => 0,
                        'sah_plan' => 0,
                        'sah_achive' => 0,
                        'sah_divi' => 0,
                        'sah_divi_per' => 0,
                        'eff_plan' => 0,
                        'eff_achive' => 0,
                        'eff_divi' => 0,
                        'eff_divi_per' => 0,
                        'hour_plan' => 0,
                    ];
                }
                // requirement
                
                if(isset($requirement[$q])){
                    $prod['requirement'] = collect($requirement[$q])->where('as_doj', $date)->count()??0;
                    $p->cumulative['requirement'] = collect($requirement[$q])->count()??0;
                }else{
                    $prod['requirement'] = 0;
                    $p->cumulative['requirement'] = 0;
                }

                // lefty
                
                if(isset($lefty[$q])){
                    $prod['lefty'] = collect($lefty[$q])->where('as_status_date', $date)->count()??0;
                    $p->cumulative['lefty'] = collect($lefty[$q])->count()??0;
                }else{
                    $prod['lefty'] = 0;
                    $p->cumulative['lefty'] = 0;
                }

                $p->daily = $prod;
                $p->cumulative['prod_plan'] = isset($production[$q])?collect($production[$q])->sum('prod_plan'):0;
                $p->cumulative['prod_achive'] = isset($production[$q])?collect($production[$q])->sum('prod_achive'):0;
                $p->cumulative['sah_plan'] = isset($production[$q])?collect($production[$q])->sum('sah_plan'):0;
                $p->cumulative['sah_achive'] = isset($production[$q])?collect($production[$q])->sum('sah_achive'):0;
                $p->cumulative['eff_plan'] = isset($production[$q])?collect($production[$q])->sum('eff_plan'):0;
                $p->cumulative['eff_achive'] = isset($production[$q])?collect($production[$q])->sum('eff_achive'):0;
                $p->cumulative['prod_divi'] = ($p->cumulative['prod_plan'] - $p->cumulative['prod_achive'])??0;
                $p->cumulative['prod_divi_per'] = 0;
                if($p->cumulative['prod_divi'] != 0){
                    $p->cumulative['prod_divi_per'] = number_format((float)($p->cumulative['prod_divi']/$p->cumulative['prod_plan'])*100??0, 2, '.', '');
                }
                $p->cumulative['sah_divi'] = ($p->cumulative['sah_plan'] - $p->cumulative['sah_achive'])??0;
                $p->cumulative['sah_divi_per'] = 0;
                if($p->cumulative['sah_divi'] != 0){
                    $p->cumulative['sah_divi_per'] = number_format((float)($p->cumulative['sah_divi']/$p->cumulative['sah_plan'])*100??0, 2, '.', '');
                }
                $p->cumulative['eff_divi'] = ($p->cumulative['eff_plan'] - $p->cumulative['eff_achive'])??0;
                $p->cumulative['eff_divi_per'] = 0;
                if($p->cumulative['eff_divi'] != 0){
                    $p->cumulative['eff_divi_per'] = number_format((float)($p->cumulative['eff_divi']/$p->cumulative['eff_plan'])*100??0, 2, '.', '');
                }
                
                return $p;
            });
            
            $data['value'] = $value;
            return response()->json($data);
        } catch (\Exception $e) {
            $data['type'] = 'error';
            $data['message'] = $e->getMessage();
            return response()->json($data);
        }
    }

    public function getProData($unitData, $absent)
    {
        $cumulaOt = $unitData['cumulativeOt']??0;
        $data = $unitData['att']??[];

        $proData = collect($data)->whereNotIn('as_location', [12,13])->whereNotIn('as_department_id', [67]);
        $groupSub = collect($proData)->groupBy('as_subsection_id', true)->map(function($q){
            return $q->count();
        });
        //$opr = [138,214,219,229,231,306,343,349,351,353,356,378];
        $opr = ($groupSub[138]??0)+($groupSub[214]??0)+($groupSub[219]??0)+($groupSub[229]??0)+($groupSub[231]??0)+($groupSub[306]??0)+($groupSub[343]??0)+($groupSub[349]??0)+($groupSub[351]??0)+($groupSub[353]??0)+($groupSub[356]??0)+($groupSub[378]??0);
        
        $present = $proData->count();
        $ot = collect($data)->sum('ot_hour');
        $otHour = numberToTimeClockFormat($ot);
        $cumulaOt = numberToTimeClockFormat($cumulaOt);
        $otEmp = collect($data)->where('as_emp_type_id', 3)->count();
        $avgOt = numberToTimeClockFormat(round($ot/($otEmp == 0?1:$otEmp),2));
        return [
            'worker' => $otEmp,
            'staff_mana' => collect($data)->whereIn('as_emp_type_id', [1,2])->count(),
            'total' => $present,
            'ot' => $otHour,
            'avgOt' => $avgOt,
            'cumulaOt' => $cumulaOt,
            'absentPer' => round(($absent/$present)*100,2),
            'mmr' => round(($present/($opr < 1?1:$opr)),2)
        ];
    }

    public function getAttendanceData($tableName, $startDate, $date, $employee)
    {
        $cumulativeOt = DB::connection('hrm')
            ->table($tableName)
            ->select('ot_hour')
            ->whereBetween('in_date', [$startDate,$date])
            ->where('ot_hour', '>', 0)
            ->sum('ot_hour');

        $data = DB::connection('hrm')
            ->table($tableName)
            ->select('as_id', 'ot_hour')
            ->where('in_date', $date)
            ->get();
        $att = collect($data)->map(function($q)use($employee){
            $q->as_emp_type_id = $employee[$q->as_id]->as_emp_type_id;
            $q->as_subsection_id = $employee[$q->as_id]->as_subsection_id;
            $q->as_department_id = $employee[$q->as_id]->as_department_id;
            return $q;
        });

        return [
            'cumulativeOt' => $cumulativeOt,
            'att' =>$att
        ];
    }
}
