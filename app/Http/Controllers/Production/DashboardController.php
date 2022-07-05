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
            $getRequirement = DB::connection('hrm')
                ->table("hr_as_basic_info")
                ->select('as_unit_id', 'as_doj')
                ->whereBetween('as_doj', [$startDate, $endDate])
                ->get()
                ->groupBy('as_unit_id', true);
            
            // ot hour
            $mbmData = DB::connection('hrm')
                ->table("hr_attendance_mbm as a")
                ->select('a.as_id', 'a.ot_hour', 'b.as_emp_type_id', 'b.as_subsection_id', 'b.as_department_id')
                ->leftJoin('hr_as_basic_info as b', 'a.as_id', 'b.as_id')
                ->where('a.in_date', $date)
                ->get();
            

            $ceilData = DB::connection('hrm')
                ->table("hr_attendance_ceil as a")
                ->select('a.as_id', 'a.ot_hour', 'b.as_emp_type_id', 'b.as_subsection_id', 'b.as_department_id')
                ->leftJoin('hr_as_basic_info as b', 'a.as_id', 'b.as_id')
                ->where('a.in_date', $date)
                ->get();
            

            $aqlData = DB::connection('hrm')
                ->table("hr_attendance_aql as a")
                ->select('a.as_id', 'a.ot_hour', 'b.as_emp_type_id', 'b.as_subsection_id', 'b.as_department_id')
                ->leftJoin('hr_as_basic_info as b', 'a.as_id', 'b.as_id')
                ->where('a.in_date', $date)
                ->get();
            

            //$opr = [138,214,219,229,231,306,343,349,351,353,356,378];
            $value['MBM'] = $this->getProData($mbmData);
            $value['CEIL'] = $this->getProData($ceilData);
            $value['AQL'] = $this->getProData($aqlData);
            
            // production status
            $production = DB::table('group_production_status')
                ->select('unit_id', 'production_date', 'prod_plan', 'prod_achive', 'sah_plan', 'sah_achive', 'eff_plan', 'eff_achive', 'ship_qty', 'ship_values')
                ->whereBetween('production_date', [$startDate, $endDate])
                ->get()
                ->groupBy('unit_id', true);
            $unit = collect(unit_by_id())->whereNotIn('hr_unit_id', [4,5,8])->pluck('hr_unit_id', 'hr_unit_short_name');
            $value['prodSta'] = collect($unit)->map(function($q, $k)use($date, $production, $getRequirement){
                $p = (object)[];
                $prod = null;
                if(isset($production[$q])){
                    $prod = collect($production[$q])->where('production_date', $date)->first()??null;
                    if($prod != null){
                        $prod = (array)$prod;
                        $prod['prod_divi'] = $prod['prod_plan'] - $prod['prod_achive'];
                        $prod['sah_divi'] = $prod['sah_plan'] - $prod['sah_achive'];
                        $prod['eff_divi'] = $prod['eff_plan'] - $prod['eff_achive'];
                    }
                }
                if($prod == null){
                    $prod = [
                        'prod_plan' => 0,
                        'prod_achive' => 0,
                        'prod_divi' => 0,
                        'sah_plan' => 0,
                        'sah_achive' => 0,
                        'sah_divi' => 0,
                        'eff_plan' => 0,
                        'eff_achive' => 0,
                        'eff_divi' => 0,
                        'ship_qty' => 0,
                        'ship_values' => 0,
                    ];
                }
                // requirement
                $require = null;
                if(isset($getRequirement[$q])){
                    $prod['requirement'] = collect($getRequirement[$q])->where('as_doj', $date)->count()??0;
                    $p->cumulative['requirement'] = collect($getRequirement[$q])->count()??0;
                }else{
                    $prod['requirement'] = 0;
                    $p->cumulative['requirement'] = 0;
                }

                
                $p->daily = $prod;
                $p->cumulative['prod_plan'] = isset($production[$q])?collect($production[$q])->sum('prod_plan'):0;
                $p->cumulative['prod_achive'] = isset($production[$q])?collect($production[$q])->sum('prod_achive'):0;
                $p->cumulative['sah_plan'] = isset($production[$q])?collect($production[$q])->sum('sah_plan'):0;
                $p->cumulative['sah_achive'] = isset($production[$q])?collect($production[$q])->sum('sah_achive'):0;
                $p->cumulative['eff_plan'] = isset($production[$q])?collect($production[$q])->sum('eff_plan'):0;
                $p->cumulative['eff_achive'] = isset($production[$q])?collect($production[$q])->sum('eff_achive'):0;
                $p->cumulative['prod_divi'] = ($p->cumulative['prod_plan'] - $p->cumulative['prod_achive'])??0;
                $p->cumulative['sah_divi'] = ($p->cumulative['sah_plan'] - $p->cumulative['sah_achive'])??0;
                $p->cumulative['eff_divi'] = ($p->cumulative['eff_plan'] - $p->cumulative['eff_achive'])??0;
                $p->cumulative['ship_qty'] = isset($production[$q])?collect($production[$q])->sum('ship_qty'):0;
                $p->cumulative['ship_values'] = isset($production[$q])?collect($production[$q])->sum('ship_values'):0;
                return $p;
            });
            // dd($value['prodSta']);
            $data['value'] = $value;
            return response()->json($data);
        } catch (\Exception $e) {
            $data['type'] = 'error';
            $data['message'] = $e->getMessage();
            return response()->json($data);
        }
    }

    public function getProData($data)
    {
        $proData = collect($data)->whereNotIn('as_location', [12,13])->whereNotIn('as_department_id', [67]);
        $groupSub = collect($proData)->groupBy('as_subsection_id', true)->map(function($q){
            return $q->count();
        });
        
        $opr = ($groupSub[138]??0)+($groupSub[214]??0)+($groupSub[219]??0)+($groupSub[229]??0)+($groupSub[231]??0)+($groupSub[306]??0)+($groupSub[343]??0)+($groupSub[349]??0)+($groupSub[351]??0)+($groupSub[353]??0)+($groupSub[356]??0)+($groupSub[378]??0);
        
        $present = $proData->count();
        $ot = collect($data)->sum('ot_hour');
        $otHour = numberToTimeClockFormat($ot);
        return [
            'worker' => collect($data)->where('as_emp_type_id', 3)->count(),
            'staff_mana' => collect($data)->whereIn('as_emp_type_id', [1,2])->count(),
            'total' => $present,
            'ot' => $otHour,
            'mmr' => round(($present/($opr < 1?1:$opr)),2)
        ];
    }
}
