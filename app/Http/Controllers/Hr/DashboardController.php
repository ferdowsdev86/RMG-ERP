<?php

namespace App\Http\Controllers\Hr;

use Cache, DB;
use Carbon\Carbon;
use App\Models\Hr\Unit;
use App\Models\Employee;
use App\Models\Hr\AttAQL;
use App\Models\Hr\AttMBM;
use App\Models\Hr\AttCEIL;
use Illuminate\Http\Request;
use App\Models\Hr\HrMonthlySalary;
use App\Http\Controllers\Controller;
use App\Models\Hr\AttendanceUndeclared;
use Illuminate\Database\Eloquent\Builder;
use App\Repository\Hr\AttendanceRepository;

class DashboardController extends Controller
{
    protected $attendanceRepository;
    private const STATUS_PRESENT = 'P';
    private const STATUS_LEAVE = 'L';
    private const STATUS_ABSENT = 'A';

    public function __construct(AttendanceRepository $attendanceRepository)
    {
        ini_set('zlib.output_compression', 1);
        $this->attendanceRepository = $attendanceRepository;
    }
    public function index()
    {
        $permitted_associate = auth()->user()->permitted_associate()->toArray();
        $permitted_asid      = auth()->user()->permitted_asid()->toArray();
        $att_chart = $this->att_data($permitted_asid );
        $ot_chart = $this->ot_data($permitted_associate);
        $salary_chart = $this->salary_data($permitted_associate);
        $today_att_chart = $this->today_att($permitted_associate);
        // $getHolidayRecord = AttendanceUndeclared::with('employee')
        // ->whereIn('as_id', $permitted_asid)
        // ->where('punch_date', date('Y-m-d'))
        // ->where('type', 1)
        // ->where('flag', 0)
        // ->limit(10)->get();
        // $getLeaveRecord = AttendanceUndeclared::with('employee')
        // ->whereIn('as_id', $permitted_asid)
        // ->where('punch_date', date('Y-m-d'))
        // ->where('type', 2)
        // ->where('flag', 0)
        // ->limit(10)->get();
        $getHolidayRecord = [];
        $getLeaveRecord = [];
        $units = DB::table('hr_unit')->whereIn('hr_unit_id',[1,2,3])->select('hr_unit_id','hr_unit_name','hr_unit_short_name')->orderBy('hr_unit_id','asc')->get()->toArray();
         $default_unit = auth()->user()->employee->as_unit_id ?? 1;
        return view('hr.dashboard.index', compact('ot_chart','salary_chart','att_chart','today_att_chart', 'getHolidayRecord', 'getLeaveRecord','units','default_unit'));
        // return view('hr.dashboard.index_dash', compact('ot_chart','salary_chart','today_att_chart', 'getHolidayRecord', 'getLeaveRecord'));
    }
    public function attSync()
    {
        cache_daily_operation();
        return redirect('hr');
    }
    public function att_data($per_id)
    {
        $att_mbm =  Cache::remember('att_mbm', 10000, function () {
            return cache_att_all_mbm();
        });
        // $att_mbm =  Cache::remember('att_mbm', 10000, function () {
        //     return cache_att_mbm();
        // });

        // $att_mfw =  Cache::remember('att_mfw', 10000, function () {
        //     return cache_att_mfw();
        // });

        // $att_mbm2 =  Cache::remember('att_mbm2', 10000, function () {
        //     return cache_att_mbm2();
        // });

        $att_aql =  Cache::remember('att_aql', 10000, function () {
            return cache_att_aql();
        });

        $att_ceil =  Cache::remember('att_ceil', 10000, function () {
            return cache_att_ceil();
        });

        $att_cew =  Cache::remember('att_cew', 10000, function () {
            return cache_att_cew();
        });
        $att_data = array();
        $now = Carbon::now();
        //$now = Carbon::parse('2019-12-31');
        // retrive last 5 month salary from cache
        for ($i= date('d'); $i > 0; $i--) {
            $thisday = $now->format('Y-m-d');

            if(isset($att_mbm[$thisday])){
                $mbm = collect($att_mbm[$thisday])->keyBy('as_id')->keys()->toArray();
                $res = array_intersect($mbm, $per_id);
                $att_data['mbm'][$thisday] = count($res);
            }else{
                $att_data['mbm'][$thisday] = 0;
            }

            if(isset($att_ceil[$thisday])){
                $ceil = collect($att_ceil[$thisday])->keyBy('as_id')->keys()->toArray();
                $res = array_intersect($ceil, $per_id);
                $att_data['ceil'][$thisday] = count($res);
            }else{
                $att_data['ceil'][$thisday] = 0;
            }

            if(isset($att_aql[$thisday])){
                $aql = collect($att_aql[$thisday])->keyBy('as_id')->keys()->toArray();
                $res = array_intersect($aql, $per_id);
                $att_data['aql'][$thisday] = count($res);
            }else{
                $att_data['aql'][$thisday] = 0;
            }

            // if(isset($att_mfw[$thisday])){
            //     $mfw = collect($att_mfw[$thisday])->keyBy('as_id')->keys()->toArray();
            //     $res = array_intersect($mfw, $per_id);
            //     $att_data['mfw'][$thisday] = count($res);
            // }else{
            //     $att_data['mfw'][$thisday] = 0;
            // }

            // if(isset($att_mbm2[$thisday])){
            //     $mbm2 = collect($att_mbm2[$thisday])->keyBy('as_id')->keys()->toArray();
            //     $res = array_intersect($mbm2, $per_id);
            //     $att_data['mbm2'][$thisday] = count($res);
            // }else{
            //     $att_data['mbm2'][$thisday] = 0;
            // }

            if(isset($att_cew[$thisday])){
                $cew = collect($att_cew[$thisday])->keyBy('as_id')->keys()->toArray();
                $res = array_intersect($cew, $per_id);
                $att_data['cew'][$thisday] = count($res);
            }else{
                $att_data['cew'][$thisday] = 0;
            }

            $now = $now->subDay();
        }
        $att_data['ceil'] = array_reverse($att_data['ceil']);
        $att_data['mbm'] = array_reverse($att_data['mbm']);
        $att_data['aql'] = array_reverse($att_data['aql']);
        // $att_data['mbm2'] = array_reverse($att_data['mbm2']);
        // $att_data['mfw'] = array_reverse($att_data['mfw']);
        $att_data['cew'] = array_reverse($att_data['cew']);

        return $att_data;

    }

    public function ot_data($per_id)
    {

        $data = cache_monthly_ot_salary();

        $ot_data = [];

        $now = Carbon::now();
        // retrive last 5 month salary from cache
        for ($i=0; $i < 5 ; $i++) {
            $key = $now->format('Y-m');
            if(isset($data[$key])){
                $emp = $data[$key];
                $ot = collect($emp)->keyBy('as_id')->toArray();
                $ot = array_intersect_key($ot,array_flip($per_id));
                $collection = collect($ot);
                $format = $now->format('M');
                $ot_data[$format] = round($collection->sum('ot_hour'));
            }

            $now = $now->subMonth();
        }

        return array_reverse($ot_data);


    }

    public function salary_data($per_id)
    {
        $data = cache_monthly_ot_salary();
        $salary_data = [];

        $now = Carbon::now();
        // retrive last 5 month salary from cache
        for ($i=0; $i < 5 ; $i++) {
            $key = $now->format('Y-m');
            if(isset($data[$key])){
                $emp = $data[$key];
                $salary = collect($emp)->keyBy('as_id')->toArray();
                $salary = array_intersect_key($salary,array_flip($per_id));
                $collection = collect($salary);
                $salary_data['salary'][$key] = round($collection->sum('salary_payable')/100000);
                $salary_data['ot'][$key] = round($collection->sum('ot')/100000);
                $salary_data['category'][$key] = date('M',strtotime($key));
            }

            $now = $now->subMonth();
        }

        $salary_data['salary'] = array_reverse($salary_data['salary']??[]);
        $salary_data['ot'] = array_reverse($salary_data['ot']??[]);
        $salary_data['category'] = array_reverse($salary_data['category']??[]);

        return $salary_data;
    }


    public function today_att($per_id)
    {

        $today_att = Cache::remember('today_att', 10000, function  (){
            return cache_today_att();
        });

        if(isset($today_att['date']) && $today_att['date'] != date('Y-m-d')){

            Cache::put('today_att', cache_today_att(), 10000);
            $today_att = cache('today_att');
        }

        $p = array_intersect($today_att['data']['present'], $per_id);
        $a = array_intersect($today_att['data']['absent'], $per_id);
        $l = array_intersect($today_att['data']['leave'], $per_id);
        $h = array_intersect($today_att['data']['holiday'], $per_id);


        return array(
          'present' => count($p),
          'absent'  => count($a),
          'leave'   => count($l),
          'holiday' => count($h),
          'date'    => date('Y-m-d')
        );

    }


    public function dashboard_data(Request $request)
    {
        $unit_id = $request->unit_id;
        $from_date = $to_date = null;
        $from_date = date('Y-m-01',strtotime($request->date));
        $to_date = $request->date;

        $month = date('Y-m',strtotime($request->date));
        $hr_lines = DB::table('hr_line as l')
                ->join('hr_floor as f', 'l.hr_line_floor_id', 'f.hr_floor_id')
                ->selectRaw("l.hr_line_id,l.hr_line_name, l.hr_line_floor_id,f.hr_floor_name,l.operation_type")
                ->where('l.hr_line_unit_id', '<>', 5)
                ->where('l.hr_line_unit_id', $unit_id)
                // ->whereIn('l.operation_type', [1,2,3])
                ->orderBy('l.hr_line_name')
                ->orderBy('f.hr_floor_name')
                ->get()->keyBy('hr_line_id');
        $hr_floor = DB::table('hr_floor')
        ->where('hr_floor_unit_id', $unit_id)
        ->orderBy('hr_floor_name')
        ->pluck('hr_floor_name', 'hr_floor_id')
        ->toArray();

        // unit wise budget manpower
        $getBudgetMp = DB::table('hr_budget_details as bd')
            ->select('l.hr_line_floor_id', DB::raw('SUM(bd.man_power) as budget_manpower'))
            ->join('hr_budget_master as bm', 'bm.id', '=', 'bd.budget_id')
            ->join('hr_line as l', 'bd.line_id', '=', 'l.hr_line_id')
            ->where('bm.unit_id', $unit_id)
            ->groupBy('l.hr_line_floor_id')
            ->pluck('budget_manpower', 'l.hr_line_floor_id');
        // dd($getBudgetMp);

        $plan_data = DB::table('line_loading_hour_target_edge as t')
        ->select(
            'hf.hr_floor_id',
            'hf.hr_floor_name',
            'l.hr_line_name',
            'x.plan_month_year',
            DB::raw('SUM(x.man_power) as manpower'),
            't.plan_date',
            DB::raw('SUM(t.target_hour) as target_hour'),
            DB::raw('SUM(t.ot_hour) as ot_hour'),
            DB::raw('SUM(t.working_hour) as working_hour'),
            DB::raw("CONCAT(hf.hr_floor_id,'_',t.plan_date) as floor_date")
        )
        ->join('line_loading_hour_plan_edge as x', 't.line_loading_hour_plan_id', '=', 'x.id')
        ->join('hr_line as l', 'x.line_id', '=', 'l.hr_line_id')
        ->join('hr_floor as hf', 'l.hr_line_floor_id', '=', 'hf.hr_floor_id')

        // ->where('x.plan_month_year', $month)
        ->where('l.hr_line_unit_id', $unit_id)
        ->whereBetween('t.plan_date', [$from_date,$to_date])
        ->groupBy('l.hr_line_floor_id', 't.plan_date')
        ->orderBy('t.plan_date', 'asc')
        ->get();

        $date_wise_data = $this->getLatestEmployeeLines($unit_id,$from_date,$to_date,$hr_lines,$plan_data,$to_date);

        $floor_plan_data = $plan_data->groupBy('hr_floor_id')->map(function($q) use ($request,$to_date){
            $otHoursTillDate = $q->where('plan_date','<=',$to_date)->sum('ot_hour');
            return [
                'total_month_manpower' => $q->first()->manpower,
                'total_month_plan_hrs' => $otHoursTillDate,
                'date_wise_manpower' => $q->groupBy('plan_date')->map(function($d){
                    return (int) $d->first()->manpower;
                })->toArray(),
                'date_wise_plan_hrs' => $q->groupBy('plan_date')->map(function($d){
                    return (float) number_format($d->sum('ot_hour'),2,'.','');
                })->toArray(),
            ];
        })->all();

        $floor_data = [];
        foreach ($hr_floor as $floor_id => $floor_name) {
            $temp_floor_data = [
                'floor_id' => $floor_id,
                'floor_name' => $floor_name,
                'given_date_man_power' => 0,
                'given_date_day_plan' => 0,
                'given_date_day_approval' => 0,
                'given_date_plan_ot_hrs' => 0,
                'given_date_plan_cost' => 0,
                'given_date_actual_hrs' => 0,
                'given_date_actual_cost' => 0,
                'given_date_variance_hrs' => 0,
                'given_date_variance_cost' => 0,
                'budget_manpower' => 0,
                'plan_hrs' => 0,
                'plan_cost' => 0,
                'actual_ot' => 0,
                'actual_cost' => 0,
                'variance_hrs' => 0,
                'variance_cost' => 0,
                'avg_plan_hrs' => 0,
                'avg_achieve_hrs' => 0,
                'avg_variance' => 0,
            ];
            $rate = 77.9;
            // $temp_floor_data['plan_hrs'] = $floor_plan_data[$floor_id]['total_month_plan_hrs'] ?? 0;

            $temp_floor_data['budget_manpower'] = $getBudgetMp[$floor_id]?? 0;

            // $temp_floor_data['plan_cost'] = round($temp_floor_data['plan_hrs'] * $rate);
            $temp_floor_data_plan_ot = 0;
            $temp_floor_data_actual_ot = 0;
            foreach ($date_wise_data as $value) {

                $day_avg_ot_hrs             = $value['plan_avg_ot_hrs'];
                $given_date_man_power       = count($value['employees'][$floor_id] ?? []);
                $given_date_plan_ot_hrs     = round($day_avg_ot_hrs*$given_date_man_power);
                $given_date_day_plan        = $day_avg_ot_hrs;
                $given_date_day_approval    = $day_avg_ot_hrs;

                // $given_date_man_power       = $floor_plan_data[$floor_id]['given_date_manpower'] ?? 0;

                $given_date_plan_cost       = round($given_date_plan_ot_hrs * $rate);
                $given_date_actual_hrs      = round(collect($value['employees'][$floor_id] ?? [])->where('status','P')->sum('ot_hour'));
                $given_date_actual_cost     = round($given_date_actual_hrs * $rate);
                $given_date_variance_hrs    = $given_date_actual_hrs-$given_date_plan_ot_hrs;
                $given_date_variance_cost   = $given_date_actual_cost-$given_date_plan_cost;
                if($value['date'] == $request->date)
                {
                    $temp_floor_data['given_date_day_plan']       = $given_date_day_plan;
                    $temp_floor_data['given_date_day_approval']   = $given_date_day_approval;
                    $temp_floor_data['given_date_man_power']      = $given_date_man_power;
                    $temp_floor_data['given_date_plan_ot_hrs']    = $given_date_plan_ot_hrs;
                    $temp_floor_data['given_date_plan_cost']      = $given_date_plan_cost;
                    $temp_floor_data['given_date_actual_hrs']     = $given_date_actual_hrs;
                    $temp_floor_data['given_date_actual_cost']    = $given_date_actual_cost;
                    $temp_floor_data['given_date_variance_hrs']   = $given_date_variance_hrs;
                    $temp_floor_data['given_date_variance_cost']  = $given_date_variance_cost;
                }
                $temp_floor_data_plan_ot += $given_date_plan_ot_hrs;
                $temp_floor_data_actual_ot += $given_date_actual_hrs;
            }
            $temp_floor_data['plan_hrs'] = round($temp_floor_data_plan_ot);
            $temp_floor_data['plan_cost'] = round($temp_floor_data['plan_hrs'] * $rate);
            $temp_floor_data['actual_ot'] = round($temp_floor_data_actual_ot);
            if ($temp_floor_data['plan_hrs'] == 0 && $temp_floor_data['actual_ot'] == 0) {
                continue;
            }
            $temp_floor_data['actual_cost']       = round($temp_floor_data['actual_ot'] * $rate);
            $temp_floor_data['variance_hrs']      = $temp_floor_data['actual_ot'] - $temp_floor_data['plan_hrs'];
            $temp_floor_data['variance_cost']     = $temp_floor_data['actual_cost'] - $temp_floor_data['plan_cost'];
            $temp_floor_data['avg_plan_hrs']      = $temp_floor_data['budget_manpower'] > 0 ? number_format(($temp_floor_data['plan_hrs']/($temp_floor_data['budget_manpower']*14)),2,'.','') : 0;
            $temp_floor_data['avg_achieve_hrs']   = $temp_floor_data['budget_manpower'] > 0 ? number_format(($temp_floor_data['actual_ot']/($temp_floor_data['budget_manpower']*14)),2,'.','') : 0;
            $temp_floor_data['avg_variance']      = number_format($temp_floor_data['avg_achieve_hrs'] - $temp_floor_data['avg_plan_hrs'],2,'.','');
            $floor_data[$floor_id]                = $temp_floor_data;
        }
        $total_budget_manpower          = collect($floor_data)->sum('budget_manpower');
        $total_given_date_plan_ot_hrs   = collect($floor_data)->sum('given_date_plan_ot_hrs');
        $total_given_date_actual_hrs    = collect($floor_data)->sum('given_date_actual_hrs');
        $total_plan_hrs                 = collect($floor_data)->sum('plan_hrs');
        $total_actual_ot                = collect($floor_data)->sum('actual_ot');
        $avg_plan_hrs                   = ($total_plan_hrs > 0 && $total_budget_manpower > 0)?(number_format($total_plan_hrs/($total_budget_manpower*14),2,'.','')):0;
        $avg_achieve_hrs                = ($total_plan_hrs > 0 && $total_budget_manpower > 0)?(number_format($total_actual_ot/($total_budget_manpower*14),2,'.','')):0;
        $data['total'] = [
            'given_date_man_power' => collect($floor_data)->sum('given_date_man_power'),
            'given_date_day_plan' => $date_wise_data[$request->date]['plan_avg_ot_hrs'] ?? 0,
            'given_date_day_approval' => $date_wise_data[$request->date]['plan_avg_ot_hrs'] ?? 0,
            'given_date_plan_ot_hrs' => $total_given_date_plan_ot_hrs,
            'given_date_plan_cost' => collect($floor_data)->sum('given_date_plan_cost'),
            'given_date_actual_hrs' => $total_given_date_actual_hrs,
            'given_date_actual_cost' => collect($floor_data)->sum('given_date_actual_cost'),
            'given_date_variance_hrs' => collect($floor_data)->sum('given_date_variance_hrs'),
            'given_date_variance_cost' => collect($floor_data)->sum('given_date_variance_cost'),
            'budget_manpower' => $total_budget_manpower,
            'plan_hrs' => $total_plan_hrs,
            'plan_cost' => collect($floor_data)->sum('plan_cost'),
            'actual_ot' =>$total_actual_ot,
            'actual_cost' => collect($floor_data)->sum('actual_cost'),
            'variance_hrs' => collect($floor_data)->sum('variance_hrs'),
            'variance_cost' => collect($floor_data)->sum('variance_cost'),
            'avg_plan_hrs' => $avg_plan_hrs,
            'avg_achieve_hrs' => $avg_achieve_hrs,
            'avg_variance' => number_format($avg_achieve_hrs-$avg_plan_hrs,2,'.',''),
        ];
        $data['floor_data'] = array_values($floor_data);
        $data['date_wise_data'] = array_values($date_wise_data);
        $data['date'] = $request->date;
        $data['avg_ot'] = $date_wise_data[$request->date]['ot_avg'] ?? 0;

        $fullMonthOTHrs = DB::table('line_loading_hour_plan_edge as llhpe')
                ->leftJoin('line_loading_hour_target_edge as llhte', 'llhpe.id', '=', 'llhte.line_loading_hour_plan_id')
                ->where('llhpe.unit_id', $unit_id)
                ->where('llhpe.plan_month_year', date("Y-m",strtotime($request->date)))
                ->sum("llhte.ot_hour");

        $data['month_plan_ot_hrs'] = $fullMonthOTHrs;
        $data['month_plan_ot_cost'] = round($fullMonthOTHrs * $rate);
        $data['from_date'] = $from_date;
        $data['to_date'] = $to_date;
        return response()->json($data);

    }

     private function getLatestEmployeeLines($unit_id,$from_date,$to_date,$hr_lines,$plan_data)
    {
        $getOtPlan = DB::table('line_loading_hour_plan_edge as llhpe')
                ->selectRaw('llhpe.unit_id,
                    AVG(CASE WHEN target_hour > 0 THEN (ot_hour/man_power) ELSE 0 END) as avg_ot,llhte.plan_date')
                ->leftJoin('line_loading_hour_target_edge as llhte', 'llhpe.id', '=', 'llhte.line_loading_hour_plan_id')
                ->where('llhpe.unit_id', $unit_id)
                ->whereBetween('llhte.plan_date', [$from_date,$to_date])
                ->groupBy('llhte.plan_date')
                ->get()->keyBy('plan_date');

        $employee_list = DB::table('hr_as_basic_info as h')
            ->leftJoin('hr_benefits as b','b.ben_as_id','h.associate_id')
            ->select(
                'h.as_id',
                'h.associate_id',
                'h.as_name',
                'h.as_line_id as default_line_id',
                'h.as_section_id',
                'b.ben_basic',
                'h.as_doj', 'h.as_status', 'h.as_status_date', 'h.shift_roaster_status'
            )
            ->where('h.as_ot',1)
            // ->where('h.as_doj', '<=', $from_date)
            ->where([['h.as_unit_id',$unit_id]])
            // ->where(function($q) use ($from_date){
            //     $q->where(function($qa){
            //         $qa->where('h.as_status',1);
            //     });
            //     $q->orWhere(function($qa) use ($from_date){
            //         $qa->whereIn('h.as_status',[2,3,4,5,6,7,8]);
            //         $qa->where('h.as_status_date' , '>', $from_date);
            //     });
            // })
            ->get();
            // ->keyBy('as_id');


        $associateIds = $employee_list->pluck('associate_id')->toArray();

        $table_name = get_att_table($unit_id);

        // Fetch attendance data
        $attendance = DB::table($table_name)
        // ->whereIn('as_id',array_keys($employee_list->toArray()))
        ->whereBetween('in_date',[$from_date,$to_date])
        ->whereNotNull('line_id')
        ->select('as_id', 'in_date', 'line_id','ot_hour',DB::raw("CONCAT(in_date,'_',as_id) as date_as_id"))
        ->get()
        ->groupBy('date_as_id')->map(function($q){
            return $q->first();
        })
        ->all();

        // Fetch holidays
        $holidays = DB::table('hr_yearly_holiday_planner')
        ->whereBetween('hr_yhp_dates_of_holidays',[$from_date,$to_date])
        ->where([['hr_yhp_open_status',0],['hr_yhp_unit',$unit_id]])
        ->pluck('hr_yhp_dates_of_holidays')
        ->toArray();

         // Fetch station changes
        $stations = DB::table('hr_station')
        ->whereIn('associate_id', $associateIds)
        ->where(function ($query) use ($from_date, $to_date) {
            $query->whereBetween('start_date', [$from_date, $to_date])
                    ->orWhereBetween('end_date', [$from_date, $to_date])
                    ->orWhere(function ($q) use ($from_date, $to_date) {
                        $q->where('start_date', '<=', $to_date)
                        ->where('end_date', '>=', $from_date);
                    });
        })
        ->select('associate_id', 'changed_line as line_id', 'start_date', 'end_date')
        ->get()
        ->groupBy('associate_id')
        ->map(function ($rows) {
            return $rows->map(fn($row) => [
                'line_id' => $row->line_id,
                'start_date' => Carbon::parse($row->start_date)->format('Y-m-d'),
                'end_date' => $row->end_date ? Carbon::parse($row->end_date)->format('Y-m-d') : null,
            ])->toArray();
        })
        ->toArray();

        // Fetch leaves
        $leaves = DB::table('hr_leave')
            ->whereIn('leave_ass_id', $associateIds)
            ->where(function ($query) use ($from_date, $to_date) {
                $query->whereBetween('leave_from', [$from_date, $to_date])
                      ->orWhereBetween('leave_to', [$from_date, $to_date])
                      ->orWhere(function ($q) use ($from_date, $to_date) {
                          $q->where('leave_from', '<=', $to_date)
                            ->where('leave_to', '>=', $from_date);
                      });
            })
            ->select('leave_ass_id', 'leave_from', 'leave_to')
            ->get()
            ->groupBy('leave_ass_id')
            ->map(function ($rows) {
                return $rows->map(fn($row) => [
                    'leave_from' => Carbon::parse($row->leave_from)->format('Y-m-d'),
                    'leave_to' => Carbon::parse($row->leave_to)->format('Y-m-d'),
                ])->toArray();
            })
            ->toArray();

        $dateWiseData = [];
        $startDate = Carbon::parse($from_date);
        $endDate = Carbon::parse($to_date);

        while ($startDate <= $endDate) {
            $dateStr = $startDate->format('Y-m-d');
            $dateWiseEmployees = $employee_list->filter(function ($e) use ($dateStr) {
                    if ($e->as_doj > $dateStr) return false;
                    if ($e->as_status == 1) return true;
                    return in_array($e->as_status, [2,3,4,5,6,7,8]) && $e->as_status_date > $dateStr;
                })->values();

            $total_emp = $dateWiseEmployees->count();
            if (!in_array($dateStr, $holidays)) {
                $employees = $dateWiseEmployees->map(function ($employee) use ($dateStr, $attendance, $stations, $leaves,$hr_lines) {
                        $employee = (array) $employee;
                        $employee['ot_hour'] = 0;
                        $employee['per_hr_ot_cost'] = ($employee['ben_basic']/208)*2;
                        $employee['ot_cost'] = 0;
                        // Check attendance

                        if (isset($attendance[$dateStr.'_'.$employee['as_id']])) {
                            $emp = $attendance[$dateStr.'_'.$employee['as_id']];
                            $employee['line_id'] = $emp->line_id;
                            $employee['ot_hour'] = $emp->ot_hour;
                            $employee['ot_cost'] = $employee['ot_hour'] * $employee['per_hr_ot_cost'];
                            $employee['status'] = self::STATUS_PRESENT;
                            $employee['floor_id'] = $hr_lines[$emp->line_id]->hr_line_floor_id ?? null;
                            $employee['floor_name'] = $hr_lines[$emp->line_id]->hr_floor_name ?? null;
                            return $employee;
                        }

                        // Check leave
                        $onLeave = isset($leaves[$employee['associate_id']]) &&
                            collect($leaves[$employee['associate_id']])->contains(function ($leave) use ($dateStr) {
                                return $dateStr >= $leave['leave_from'] && $dateStr <= $leave['leave_to'];
                            });

                        if ($onLeave) {
                            $employee['line_id'] = $employee['default_line_id'];
                            $employee['status'] = self::STATUS_LEAVE;
                            $employee['floor_id'] = $hr_lines[$employee['default_line_id']]->hr_line_floor_id ?? null;
                            $employee['floor_name'] = $hr_lines[$employee['default_line_id']]->hr_floor_name ?? null;
                            return $employee;
                        }

                        // Check station change
                        $stationLineId = null;
                        if (isset($stations[$employee['associate_id']])) {
                            $stationLineId = collect($stations[$employee['associate_id']])->first(function ($station) use ($dateStr) {
                                return $dateStr >= $station['start_date'] && (!$station['end_date'] || $dateStr <= $station['end_date']);
                            })['line_id'] ?? null;
                        }

                        $employee['line_id'] = $stationLineId ?? $employee['default_line_id'];
                        $employee['status'] = self::STATUS_ABSENT;
                        $employee['floor_id'] = $hr_lines[$employee['line_id']]->hr_line_floor_id ?? null;
                        $employee['floor_name'] = $hr_lines[$employee['line_id']]->hr_floor_name ?? null;
                        return $employee;
                    })->values();

                $ot_emp = $employees->where('status','P')->count();
                $ot_hrs = round($employees->where('status','P')->sum('ot_hour'));
                $ot_cost = round($employees->where('status','P')->sum('ot_cost'));
                $ot_avg = $ot_emp > 0 ? number_format($ot_hrs/$ot_emp,2,'.','') : 0;

                // $plan_manpower = collect($plan_data)->where('plan_date',$dateStr)->sum('manpower');

                // $plan_ot_hour = round(collect($plan_data)->where('plan_date',$dateStr)->sum('ot_hour'));
                // $day_plan_avg_ot = $ot_emp > 0 ? number_format($plan_ot_hour/$ot_emp,2,'.','') : 0;
                // $day_plan_avg_ot = $plan_manpower > 0 ? number_format($plan_ot_hour/$plan_manpower,2,'.','') : 0;
                $avgOThrs = number_format($getOtPlan[$dateStr]->avg_ot ?? 0,2,'.','');
                $dateWiseData[$dateStr] = [
                    'date' => $dateStr,
                    'employees' => $employees->groupBy('floor_id')->all(),
                    'total_ot_emp' => $total_emp,
                    'ot_emp' => $ot_emp,
                    'ot_hrs' => $ot_hrs,
                    'ot_cost' => $ot_cost,
                    'ot_avg' => $ot_avg,
                    'plan_ot_hour' => round($avgOThrs * $ot_emp),
                    'plan_avg_ot_hrs' => $avgOThrs,
                    'variance' => number_format($ot_avg - $avgOThrs,2,'.','')
                ];

                // if($dateStr == '2025-07-06')
                // {
                //     dd([
                //         'total_ot_emp' => $total_emp,
                //         'ot_emp' => $ot_emp,
                //         'ot_hrs' => $ot_hrs,
                //         'ot_cost' => $ot_cost,
                //         'ot_avg' => $ot_avg,
                //         'plan_ot_hour' => round($avgOThrs * $ot_emp),
                //         'plan_avg_ot_hrs' => $avgOThrs,
                //         'variance' => number_format($ot_avg - $avgOThrs,2,'.','')
                //     ]);
                // }
            }
            $startDate->addDay();
        }
        return $dateWiseData;
    }

    public function recruitmentData(Request $request)
    {
        $unit_id = $request->unit_id;
        $month_from_date = date('Y-m-01', strtotime($request->date));
        $month_to_date   = $request->date;

        $quaterly_to_date   = $request->date;
        $quaterly_from_date = date('Y-m-01', strtotime('-3 months', strtotime($request->date)));

        $baseQuery = DB::table('hr_as_basic_info')
            ->select('as_id', 'as_ot', 'associate_id', 'as_doj', 'as_status_date', 'as_status')
            ->where('as_unit_id',$unit_id);

        // Recruits
        $mtd_recruits = (clone $baseQuery)->whereBetween('as_doj', [$month_from_date, $month_to_date])->get();
        $quaterly_recruits = (clone $baseQuery)->whereBetween('as_doj', [$quaterly_from_date, $quaterly_to_date])->get();

        // Left/Resigned
        $mtd_left_or_resign = (clone $baseQuery)->whereIn('as_status', [2,5])->whereBetween('as_status_date', [$month_from_date, $month_to_date])->get();
        $quaterly_left_or_resign = (clone $baseQuery)->whereIn('as_status', [2,5])->whereBetween('as_status_date', [$quaterly_from_date, $quaterly_to_date])->get();

        $data = (Object)[
            // Recruits
            'mtd_total_recruits' => $mtd_recruits->count(),
            'mtd_total_recruits_worker' => $mtd_recruits->where('as_ot', 1)->count(),
            'mtd_total_recruits_staff' => $mtd_recruits->where('as_ot', '<>', 1)->count(),

            'qtd_total_recruits' => $quaterly_recruits->count(),
            'qtd_total_recruits_worker' => $quaterly_recruits->where('as_ot', 1)->count(),
            'qtd_total_recruits_staff' => $quaterly_recruits->where('as_ot', '<>', 1)->count(),

            // Left/Resigned
            'mtd_total_left_or_resign' => $mtd_left_or_resign->count(),
            'mtd_total_left_or_resign_worker' => $mtd_left_or_resign->where('as_ot', 1)->count(),
            'mtd_total_left_or_resign_staff' => $mtd_left_or_resign->where('as_ot', '<>', 1)->count(),

            'qtd_total_left_or_resign' => $quaterly_left_or_resign->count(),
            'qtd_total_left_or_resign_worker' => $quaterly_left_or_resign->where('as_ot', 1)->count(),
            'qtd_total_left_or_resign_staff' => $quaterly_left_or_resign->where('as_ot', '<>', 1)->count(),
            'quaterly_from_date' => $quaterly_from_date,
            'quaterly_to_date' => $quaterly_to_date,
        ];

        return response()->json($data);
    }

    public function activeEmployee(Request $request)
    {
        $unit_id = $request->unit_id;
        $date   = $request->date;
        $getEmp = DB::table('hr_as_basic_info')
                ->select('as_id', 'as_ot', 'associate_id', 'as_doj', 'as_status_date', 'as_status', 
                'as_emp_type_id', 'as_section_id', 'as_subsection_id', 'as_department_id', 'as_designation_id','as_gender', 'as_location', DB::raw("CASE WHEN as_unit_id IN (1,4,5) then 1 ELSE as_unit_id END AS as_unit_id"))
                ->where('as_unit_id', $unit_id)
                ->where('as_doj' , '<=', $date)
                ->where(function($q) use ($date){
                    $q->where(function($qa){
                        $qa->where('as_status',1);
                    });
                    if($date != date('Y-m-d')){
                        $q->orWhere(function($qa) use ($date){
                            $qa->whereIn('as_status',[2,3,4,5,6,7,8]);
                            $qa->where('as_status_date' , '>', $date);
                        });
                    }
                })
                ->cursor();
        $getEmp = collect($getEmp)->keyBy('as_id');
        $unitWiseOtEmp = collect($getEmp)->where('as_ot', 1)->count();
        $associates = collect($getEmp)->pluck('associate_id', 'as_id')->toArray();
        $holidayOT = $this->getDashHolidays($date, $getEmp, $associates);
        // get leave by associate_id
        $leave = $this->attendanceRepository->getLeave($date)->toArray();
        $leaveWithKey = $leave;
        if(count($leave) > 0) {
            $leave = array_combine($leave, $leaveWithKey);
        }
        $attendance_table = [
            1 => 'hr_attendance_mbm',
            2 => 'hr_attendance_ceil',
            3 => 'hr_attendance_aql'
        ];
        $attData = $this->getAttendanceData($attendance_table[$unit_id], $date, $date, $unit_id, $unitWiseOtEmp);
        
        $empData = collect($getEmp)->map(function($q)use($attData,$leave, $holidayOT){
            $att_status = 'a';
            if(!empty($attData['att'][$q->as_id])) {
                $att_status = 'p';
            }else if(!empty($leave[$q->associate_id])) {
                $att_status = 'l';
            }else if(!empty($holidayOT['ot'][$q->associate_id])) {
                $att_status = 'h';
            }else if(!empty($holidayOT['holiday'][$q->associate_id])) {
                $att_status = 'h';
            }
             $q->att_status = $att_status;
             return $q;

        });
        
        $data = (Object)[
            'total_onroll'     => count($empData),
            'total_male'       => collect($empData)->where('as_gender','Male')->count(),
            'total_female'     => collect($empData)->where('as_gender','Female')->count(),
            'worker_male'      => collect($empData)->where('as_ot', 1)->where('as_gender','Male')->count(),
            'worker_female'    => collect($empData)->where('as_ot', 1)->where('as_gender','Female')->count(),
            'worker_onroll'    => collect($empData)->where('as_ot', 1)->count(),
            'staff_male'     => collect($empData)->where('as_ot', 0)->where('as_gender','Male')->count(),
            'staff_female'     => collect($empData)->where('as_ot', 0)->where('as_gender','Female')->count(),
            'staff_onroll'     => collect($empData)->where('as_ot', 0)->count(),
            'total_present'    => collect($empData)->where('att_status', 'p')->count(),
            'worker_present'   => collect($empData)->where('att_status', 'p')->where('as_ot', 1)->count(),
            'staff_present'    => collect($empData)->where('att_status', 'p')->where('as_ot', 0)->count(),
            'total_absent'     => collect($empData)->where('att_status', 'a')->count(),
            'worker_absent'    => collect($empData)->where('att_status', 'a')->where('as_ot', 1)->count(),
            'staff_absent'     => collect($empData)->where('att_status', 'a')->where('as_ot', 0)->count(),
            'total_leave'      => collect($empData)->where('att_status', 'l')->count(),
            'worker_leave'     => collect($empData)->where('att_status', 'l')->where('as_ot', 1)->count(),
            'staff_leave'      => collect($empData)->where('att_status', 'l')->where('as_ot', 0)->count(),
        ];
        return response()->json($data);
    }

    public function getDashHolidayRoaster($date, $associate)
    {
        return DB::table('holiday_roaster')
            ->select('remarks', 'as_id')
            ->where('date', $date)
            ->whereIn('as_id', $associate)
            ->get()
            ->keyBy('as_id');
    }

    public function getDashHolidays($date, $employees, $associates)
    {
        // get holidays form holiday roaster
        $roaster = $this->getDashHolidayRoaster($date, $associates);
        $holiday = collect($roaster)
            ->where('remarks', 'Holiday')
            ->pluck('as_id');

        $ot = collect($roaster)
            ->where('remarks', 'OT')
            ->pluck('as_id');

        // check is there any global holiday
        $holidayUnits = $this->attendanceRepository->getHolidayPlanner($date);
        if (count($holidayUnits) > 0) {
            $shiftEmployee = collect($employees)
                ->where('shift_roaster_status', 0)
                ->whereIn('as_unit_id', $holidayUnits)
                ->pluck('associate_id', 'as_id');

            $general = collect($roaster)
                ->whereIn('as_id', $shiftEmployee)
                ->where('remarks', 'General')
                ->pluck('as_id');

            $holiday = collect($holiday)
                ->merge($shiftEmployee) // merge global holiday employees
                ->diff($general) // remove general employees
                ->diff($ot)
                ->unique();
        }
        $holidayCopy = $holiday;
        if(count($holiday) > 0) {
            $holiday = array_combine($holiday->toArray(), $holidayCopy->toArray());
        }

        return [
            'ot' => $ot,
            'holiday' => $holiday
        ];
    }

     public function getAttendanceData($tableName, $startDate, $date, $unitId, $otEmp = 0)
    {
        // 1. Get cumulative data (total hours, OT hours, OT amount)
        $data = DB::table("$tableName as m")
            ->selectRaw("
                ROUND(SUM((TIMESTAMPDIFF(MINUTE, m.in_time, m.out_time) - m.break_minute) / 60), 2) as hours,
                SUM(m.ot_hour) as ot_hour,
                SUM(m.ot_hour * ((ben.ben_basic / 208) * 2)) as ot_amount
            ")
            ->leftJoin('hr_as_basic_info as b', 'm.as_id', '=', 'b.as_id')
            ->leftJoin('hr_benefits as ben', 'b.associate_id', '=', 'ben.ben_as_id')
            ->whereBetween('m.in_date', [$startDate, $date])
            ->first();

        // 2. Date-wise attendance data
        $dateWiseAtt = DB::table($tableName.' as m')
            ->selectRaw('in_date, 
                ROUND(SUM((TIMESTAMPDIFF(MINUTE, in_time, out_time) - break_minute) / 60), 2) as hours, 
                SUM(ot_hour) as ot_hour, 
                AVG(ot_hour) as avg_ot, 
                count(*) as ot_emp')
            ->leftJoin('hr_as_basic_info as b', 'm.as_id', 'b.as_id')
            ->whereBetween('in_date', [$startDate, $date])
            ->where('b.as_ot', 1)
            ->groupBy('in_date')
            ->get()
            ->keyBy('in_date');

        // 3. Get section data for OT calculations
        $getSection = collect(section_by_id())->pluck('hr_section_name', 'hr_section_id');

        // 4. Section-wise OT (achieved and planned)
        if($unitId == 8) {
            $sectionWiseOt['WASHING'] = [
                'name' => 'WASHING',
                'plan_ot_hour' => 3,
                'achive_ot_hour' => $dateWiseAtt[$date]->avg_ot ?? 0
            ];
        } else {
            $resultSecOt = DB::table($tableName.' as m')
                ->selectRaw('
                    b.as_section_id, 
                    SUM(ot_hour) as ot_hour,
                    AVG(CASE WHEN b.as_ot = 1 THEN m.ot_hour END) as avg_ot,
                    CASE 
                        WHEN b.as_section_id IN (170,124) THEN 124
                        WHEN b.as_section_id IN (126,168) THEN 126
                        WHEN b.as_section_id IN (131,210,173) THEN 131
                        WHEN b.as_section_id IN (230,143,169,147,144) THEN 147
                        WHEN b.as_section_id IN (127,171) THEN 127
                        ELSE 12
                    END as section_id
                ')
                ->leftJoin('hr_as_basic_info as b', 'm.as_id', 'b.as_id')
                ->where('in_date', $date)
                ->where('b.as_ot', 1)
                ->groupBy(DB::raw("
                    CASE 
                        WHEN b.as_section_id IN (170,124) THEN 124
                        WHEN b.as_section_id IN (126,168) THEN 126
                        WHEN b.as_section_id IN (131,210,173) THEN 131
                        WHEN b.as_section_id IN (230,143,169,147,144) THEN 147
                        WHEN b.as_section_id IN (127,171) THEN 127
                        ELSE 12
                    END
                "))
                ->get();

            $planSectionOt = DB::table('line_loading_hour_plan_edge as llhpe')
                ->selectRaw("
                    SUM(llhte.ot_hour) as plan_ot_hour,
                    SUM(llhte.ot_hour)/SUM(llhpe.man_power) as avg_ot_hour,
                    CASE 
                        WHEN llhpe.opr_id = 1 THEN 124
                        WHEN llhpe.opr_id = 2 THEN 126
                        WHEN llhpe.opr_id = 11 THEN 131
                        WHEN llhpe.opr_id = 10 THEN 147
                        WHEN llhpe.opr_id = 3 THEN 127
                        ELSE 12
                    END as section_id
                ")
                ->leftJoin('line_loading_hour_target_edge as llhte', 'llhpe.id', '=', 'llhte.line_loading_hour_plan_id')
                ->where('llhte.plan_date', $date)
                ->where('llhpe.unit_id', $unitId)
                ->groupBy(DB::raw("
                    CASE 
                        WHEN llhpe.opr_id = 1 THEN 124
                        WHEN llhpe.opr_id = 2 THEN 126
                        WHEN llhpe.opr_id = 11 THEN 131
                        WHEN llhpe.opr_id = 10 THEN 147
                        WHEN llhpe.opr_id = 3 THEN 127
                        ELSE 12
                    END
                "))
                ->pluck('avg_ot_hour', 'section_id');

            $sectionWiseOt = $resultSecOt->groupBy('section_id')->mapWithKeys(function ($section, $sectionKey) use ($getSection, $planSectionOt) {
                $sectionName = $getSection[$sectionKey] ?? 'Others';

                return [
                    $sectionName => [
                        'name' => $sectionName,
                        'achive_ot_hour' => $section->sum('avg_ot'),
                        'plan_ot_hour' => floatval($planSectionOt[$sectionKey] ?? 0),
                    ]
                ];
            })->sortByDesc('achive_ot_hour');
        }

        // 5. Final data to return
        $cumulativeOt = $data->ot_hour??0;
        $cumulativeWorking = $data->hours??0;
        $cumulativeOtAmount = $data->ot_amount??0;

        $att = DB::table($tableName.' as m')
            ->select('m.as_id', 'ot_hour', 'b.as_subsection_id', 'b.as_department_id', 'b.as_location', DB::raw('ROUND(((TIMESTAMPDIFF(MINUTE, in_time, out_time) - break_minute) / 60), 2) as working_hour'))
            ->leftJoin('hr_as_basic_info as b', 'm.as_id', 'b.as_id')
            ->where('in_date', $date)
            ->get()
            ->keyBy('as_id');

        return [
            'cumulativeOt' => round($cumulativeOt),
            'cumulativeOtAmount' => round($cumulativeOtAmount),
            'cumulativeWorking' => $cumulativeWorking,
            'date_wise_att' => $dateWiseAtt,
            'att' => $att,
            'section_ot' => $sectionWiseOt
        ];

    }

}
