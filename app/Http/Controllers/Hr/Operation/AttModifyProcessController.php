<?php

namespace App\Http\Controllers\Hr\Operation;

use App\Exports\Hr\ModifyAttDynamicReportExport;
use App\Http\Controllers\Controller;
use App\Jobs\ProcessModifySalary;
use App\Models\Employee;
use Carbon\Carbon;
use DB, DateTime;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Maatwebsite\Excel\Facades\Excel;

class AttModifyProcessController extends Controller
{
    public function __construct()
    {
        ini_set('zlib.output_compression', 1);
    }

    public function index()
    {
        $data['units'] = collect(unit_authorization_by_id())->whereIn('hr_unit_id', [1,2,8])->sortBy('hr_unit_id')
            ->map(function($q){
                return [
                    'unit_id' => $q['hr_unit_id'],
                    'unit_name' => $q['hr_unit_name'],
                    'unit_short_name' => $q['hr_unit_short_name'],
                ];
            })->all();
        return view('hr.operation.attendance_regenerate.index', compact('data'));
    }

    public function show(Request $request)
    {
        $monthYearEx = explode('-', $request['month_year']);
        $checkL['month'] = $monthYearEx[1];
        $checkL['year'] = $monthYearEx[0];
        $getSal = DB::table("hr_salary_modify_log")
            ->select('id', 's_month', 's_year', 'hour', 'general_hour', 'max_ot_hour')
            ->where('unit_id', $request['unit_id'])
            ->where('s_month', $checkL['month'])
            ->where('s_year', $checkL['year'])
            ->first();
        // check salary lock/not 
        $checkL['unit_id'] = $request['unit_id'];
        $checkLock = monthly_activity_close($checkL);
        return [
            'type' => 'success',
            'salary_status' => $checkLock,
            'data' => $getSal
        ];
    }

    public function createModifyLog($request)
    {
        try {
            $monthYearEx = explode('-', $request['month_year']);
            $getlog = DB::table('hr_salary_modify_log')
                ->where('unit_id', $request['unit_id'])
                ->where('s_month', $monthYearEx[1])
                ->where('s_year', $monthYearEx[0])
                ->first();
            DB::table('hr_salary_modify_log')->updateOrInsert(
                [
                    'unit_id' => $request['unit_id'],
                    's_month' => $monthYearEx[1],
                    's_year'  => $monthYearEx[0],
                ],
                [
                    'status' => 2,
                    'hour' => $request['ot_hour']??0,
                    'general_hour' => $request['general_day_ot_hour']??0,
                    'max_ot_hour' => $request['max_ot_hour']??0,
                ]
            );

            return [
                'type' => 'success',
                'message' => 'Done'
            ];
        } catch (\Exception $e) {
            return [
                'type' => 'error',
                'message' => $e->getMessage()
            ];
        }

    }

    public function initiate(Request $request)
    {
        // dd($request->all());
        if(!isset($request->process['value'])){
            return [
                'type' => 'error',
                'message' => 'Something wrong, please try again!'
            ];
        }
        if($request->process['value'] == 1){
            return [
                'type' => 'success',
                'message' => 'Done'
            ];
            // return $this->getCheckSalaryLock($request->fields);
        }elseif($request->process['value'] == 2){
            return $this->getGeneralDays($request->fields);
        }elseif($request->process['value'] == 3){
            return $this->getRemovePreviousAtt($request->fields);
        }elseif($request->process['value'] == 4){
            return $this->getRemovePreviousSalary($request->fields);
        }elseif($request->process['value'] == 6){
            return $this->createModifyLog($request->fields);
        }
        return [
            'type' => 'error',
            'message' => 'No process found!'
        ];
    }

    public function getGeneralDays($request)
    {
        $days = DB::table('hr_yearly_holiday_planner')
            ->where('hr_yhp_unit', $request['unit_id'])
            ->where('hr_yhp_dates_of_holidays', 'LIKE', $request['month_year'].'%')
            ->where('hr_yhp_open_status', 1)
            ->pluck('hr_yhp_dates_of_holidays', 'hr_yhp_dates_of_holidays')??[];
        return [
            'type' => 'success',
            'message' => 'Done',
            'data' => $days
        ];

    }

    public function getRemovePreviousAtt($request)
    {
        $data['type'] = 'error';
        try {
            $start = date('Y-m-01', strtotime($request['month_year'].'-01'));
            $end = date('Y-m-t', strtotime($start));
            $unitId = $request['unit_id'];
            /*DB::statement("
                DELETE FROM hr_att_modification
                WHERE unit_id = ?
                AND in_date BETWEEN ? AND ?
            ", [$request['unit_id'], $start, $end]);*/

            /*$batchSize = 1000;

            do {
                // Delete a batch
                $deleted = DB::table('hr_att_modification')
                    ->where('unit_id', $request['unit_id'])
                    ->whereBetween('in_date', [$start, $end])
                    ->limit($batchSize)
                    ->delete();
            } while ($deleted > 0);*/

            DB::disableQueryLog();

            $batchSize = 5000;

            do {
                $ids = DB::table('hr_att_modification')
                    ->where('unit_id', $unitId)
                    ->whereBetween('in_date', [$start, $end])
                    ->limit($batchSize)
                    ->pluck('id');

                if ($ids->isEmpty()) break;

                DB::table('hr_att_modification')->whereIn('id', $ids)->delete();

            } while (true);

            $data['type'] = 'success';
            $data['message'] = 'Done';
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }

    public function getRemovePreviousSalary($request)
    {
        $data['type'] = 'error';
        DB::beginTransaction();
        try {
            $monthYearEx = explode('-', $request['month_year']);
            $checkL['month'] = $monthYearEx[1];
            $checkL['year'] = $monthYearEx[0];
            $getSal = DB::table("hr_salary_modification")
                ->where('unit_id', $request['unit_id'])
                ->where('month', $checkL['month'])
                ->where('year', $checkL['year'])
                ->delete();
            DB::commit();
            $data['type'] = 'success';
            $data['message'] = 'Done';
        } catch (\Exception $e) {
            DB::rollBack();
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }

    public function getCheckSalaryLock($request)
    {
        $monthYearEx = explode('-', $request['month_year']);
        $checkL['month'] = $monthYearEx[1];
        $checkL['year'] = $monthYearEx[0];
        $checkL['unit_id'] = $request['unit_id'];
        $checkLock = monthly_activity_close($checkL);
        if($checkLock == 1){
            return [
                'type' => 'error',
                'message' => 'Month of '.date('Y-m', strtotime($request['month_year'])).' Salary Already Lock!'
            ];
        }else{
            return [
                'type' => 'success',
                'message' => 'Done'
            ];
        }
    }

    public function process(Request $request)
    {
        // dd($request->all());
        $unitId = $request->unit_id;
        $month = $request->month_year;
        $baseWeek = $this->getMonthWeeksDayWise($month);
        $monthlyWeek = $baseWeek;
        // dd($monthlyWeek, $request->all());
        $offset = $request->offset ?? 0;
        $limit = 50; // chunk size
        $otHour = $request->ot_hour ?? 0;
        $generalDayOtHour = $request->general_day_ot_hour ?? 0;
        // $fullDayOtHour = $request->full_day_ot_hour ?? 0;
        $maxFullOt = $request->full_day_ot_hour ?? 0; // (8+$generalDayOtHour)??0;
        /*$request->general_days = DB::table('hr_yearly_holiday_planner')
            ->where('hr_yhp_unit', $request['unit_id'])
            ->where('hr_yhp_dates_of_holidays', 'LIKE', $request['month_year'].'%')
            ->where('hr_yhp_open_status', 1)
            ->pluck('hr_yhp_dates_of_holidays', 'hr_yhp_dates_of_holidays')->toArray()??[];*/
        // dd($request->general_days);
        $maxMonthlyDays = $request->max_monthly_days??0;
        $maxWeeklyDays = $request->max_weekly_days??0;
        if($maxMonthlyDays == 0 && $maxWeeklyDays > 0) {
            $maxMonthlyDays = $maxWeeklyDays*count($monthlyWeek);
        }
        if($maxWeeklyDays == 0 && $maxMonthlyDays > 0) {
            $maxWeeklyDays = count($monthlyWeek) ? (int)ceil($maxMonthlyDays / count($monthlyWeek)) : 0;
        }

        $generalDays = array_values($request->general_days ?? []);
        // Start of month
        $date = date('Y-m-01', strtotime($month.'-01'));
        $endDate = date('Y-m-t', strtotime($date));
        // Get users for this chunk
        $usersQuery = Employee::select('as_id', 'as_subsection_id', 'as_ot', 'as_unit_id', 'associate_id', 'as_section_id', 'as_designation_id', 'shift_roaster_status')
            ->where('as_unit_id', $unitId)
            // ->where('as_id', 21046)
            ->where(function($q) use ($date) {
                $q->where('as_status', 1)
                  ->orWhere(function($q2) use ($date) {
                      $q2->where('as_status_date', '>', $date)
                         ->whereIn('as_status', [2,3,4,5,6,7,8]);
                  });
            })
            ->skip($offset)
            ->take($limit)
            ->get();

        // Total users count
        $totalUsers = Employee::where('as_unit_id', $unitId)
            // ->where('as_id', 21046)
            ->where(function($q) use ($date) {
                $q->where('as_status', 1)
                  ->orWhere(function($q2) use ($date) {
                      $q2->where('as_status_date', '>', $date)
                         ->whereIn('as_status', [2,3,4,5,6,7,8]);
                  });
            })->count();
        $shiftTimeProcessMap = [];
        $conditions = [];
        if($unitId == 2) {
            $shiftTimeProcessMap = [
                '06:00:00' => [
                    ['out_time_start' => '19:00:00', 'out_time_end' => '20:59:59', 'amount' => 30, 'day_offset' => 0],
                    ['out_time_start' => '21:00:00', 'out_time_end' => null, 'amount' => 40, 'day_offset' => 0],
                ],
                '06:30:00' => [
                    ['out_time_start' => '19:30:00', 'out_time_end' => '21:29:59', 'amount' => 30, 'day_offset' => 0],
                    ['out_time_start' => '21:30:00', 'out_time_end' => null, 'amount' => 40, 'day_offset' => 0],
                ],
                '07:00:00' => [
                    ['out_time_start' => '20:00:00', 'out_time_end' => '21:59:59', 'amount' => 30, 'day_offset' => 0],
                    ['out_time_start' => '22:00:00', 'out_time_end' => null, 'amount' => 40, 'day_offset' => 0],
                ],
                '08:00:00' => [
                    ['out_time_start' => '21:00:00', 'out_time_end' => '22:59:59', 'amount' => 30, 'day_offset' => 0],
                    ['out_time_start' => '23:00:00', 'out_time_end' => null, 'amount' => 40, 'day_offset' => 0],
                ],
                '09:00:00' => [
                    ['out_time_start' => '22:00:00', 'out_time_end' => '23:59:59', 'amount' => 30, 'day_offset' => 0],
                    ['out_time_start' => '24:00:00', 'out_time_end' => null, 'amount' => 40, 'day_offset' => 0],
                ],
                '11:00:00' => [
                    ['out_time_start' => '00:00:00', 'out_time_end' => '01:59:59', 'amount' => 30, 'day_offset' => 1],
                    ['out_time_start' => '02:00:00', 'out_time_end' => null, 'amount' => 40, 'day_offset' => 1],
                ],
                '14:00:00' => [
                    ['out_time_start' => '03:00:00', 'out_time_end' => '04:59:59', 'amount' => 30, 'day_offset' => 1],
                    ['out_time_start' => '05:00:00', 'out_time_end' => null, 'amount' => 40, 'day_offset' => 1],
                ],
                '15:00:00' => [
                    ['out_time_start' => '04:00:00', 'out_time_end' => '05:59:59', 'amount' => 30, 'day_offset' => 1],
                    ['out_time_start' => '06:00:00', 'out_time_end' => null, 'amount' => 40, 'day_offset' => 1],
                ],
            ];
            $ramadanShiftTimeProcessMap = [
                '06:00:00' => [
                    ['out_time_start' => '19:30:00', 'out_time_end' => '21:29:59', 'amount' => 30, 'day_offset' => 0],
                    ['out_time_start' => '21:30:00', 'out_time_end' => null, 'amount' => 40, 'day_offset' => 0],
                ],
                '06:30:00' => [
                    ['out_time_start' => '20:00:00', 'out_time_end' => '21:59:59', 'amount' => 30, 'day_offset' => 0],
                    ['out_time_start' => '22:00:00', 'out_time_end' => null, 'amount' => 40, 'day_offset' => 0],
                ],
                '07:00:00' => [
                    ['out_time_start' => '20:30:00', 'out_time_end' => '22:29:59', 'amount' => 30, 'day_offset' => 0],
                    ['out_time_start' => '22:30:00', 'out_time_end' => null, 'amount' => 40, 'day_offset' => 0],
                ],
                '08:00:00' => [
                    ['out_time_start' => '21:30:00', 'out_time_end' => '23:29:59', 'amount' => 30, 'day_offset' => 0],
                    ['out_time_start' => '23:30:00', 'out_time_end' => null, 'amount' => 40, 'day_offset' => 0],
                ],
                '11:00:00' => [
                    ['out_time_start' => '00:30:00', 'out_time_end' => '02:29:59', 'amount' => 30, 'day_offset' => 1],
                    ['out_time_start' => '02:30:00', 'out_time_end' => null, 'amount' => 40, 'day_offset' => 1],
                ],
                '14:00:00' => [
                    ['out_time_start' => '03:00:00', 'out_time_end' => '04:59:59', 'amount' => 30, 'day_offset' => 1],
                    ['out_time_start' => '05:00:00', 'out_time_end' => null, 'amount' => 40, 'day_offset' => 1],
                ],
            ];
            $conditions = [
                [
                    'sections' => [124, 170],
                    'designations' => [225, 354, 432, 436],
                    'amount' => 40,
                    'new_amount' => 50,
                ],
                [
                    'sections' => [124, 170],
                    'designations' => [225, 354, 432, 436],
                    'amount' => 30,
                    'new_amount' => 35,
                ],
                [
                    'sections' => [127, 171],
                    'designations' => [255, 256, 271, 272, 302, 315, 355, 371],
                    'amount' => 40,
                    'new_amount' => 50,
                ],
                [
                    'sections' => [127, 171],
                    'designations' => [255, 256, 271, 272, 302, 315, 355, 371],
                    'amount' => 30,
                    'new_amount' => 35,
                ],
            ];
        }
        try {
            $tableName = get_att_table($unitId);
            $userIds = $usersQuery->pluck('as_id');
            $associateIds = $usersQuery->pluck('associate_id');
            // dd($userIds);
            $userKeyWise = collect($usersQuery)->keyBy('as_id');
            // get roaster employee get holiday day
            $userHolidayDay = DB::table('hr_roaster_holiday')
                ->select('day', 'as_id')
                ->whereIn('as_id', $userIds)
                ->pluck('day', 'as_id');
            // dd($userHolidayDay);
            // get general holiday
            $generalEmpDays = DB::table('holiday_roaster')
                ->select('as_id as associate_id', 'date', 'type')
                ->whereIn('as_id', $associateIds)
                ->whereBetween('date', [$date, $endDate])
                ->where('remarks', 'General')
                ->get()
                ->groupBy('associate_id')
                ->map(function ($dates) {
                    return $dates->pluck('type', 'date')->toArray();
                });

            $otEmpDays = DB::table('holiday_roaster')
                ->select('as_id as associate_id', 'date')
                ->whereIn('as_id', $associateIds)
                ->whereBetween('date', [$date, $endDate])
                ->where('remarks', 'OT')
                ->get()
                ->groupBy('associate_id')
                ->map(function ($dates) {
                    return $dates->pluck('date', 'date')->toArray();
                });
            // dd($generalEmpDays, $otEmpDays);
            $table_columns = Schema::getColumnListing($tableName);
            $exclude_columns = ['id'];
            $select = array_diff($table_columns, (array) $exclude_columns);
            $getAttendace = DB::table($tableName)
                ->select($select)
                ->addSelect(DB::raw("'0' as tiffin_bill, '0' as dinner_bill, '0' as night_bill, '0' as lunch_bill, '0' as ifter_bill, '0' as modify_flag"))
                ->whereIn('as_id', $userIds)
                ->whereBetween('in_date', [$date, $endDate])
                // ->where('as_id', 21046)
                ->orderBy('in_date', 'asc')
                ->get()
                ->groupBy('as_id');
            // get bill
            $getBill = DB::table('hr_bill')
                ->select('as_id', 'bill_date', 'bill_type', 'amount')
                ->whereIn('as_id', $userIds)
                ->whereBetween('bill_date', [$date, $endDate])
                ->get()
                ->groupBy('as_id')
                ->map(function ($userBills) {
                    return $userBills->groupBy('bill_date')
                        ->map(function ($dateBills) {
                            return $dateBills->pluck('amount', 'bill_type');
                        });
                });
            $getShiftCode = collect($getAttendace)->flatten(1)->pluck('hr_shift_code')->unique()->values();

            $getShiftIdByCode = [];
            $allBreaks = collect();

            if ($getShiftCode->isNotEmpty()) {

                $getShiftIds = DB::table('hr_shift')
                    ->whereIn('hr_shift_code', $getShiftCode)
                    ->pluck('hr_shift_id', 'hr_shift_code');

                $getShiftHistoryIds = DB::table('hr_shift_history')
                    ->whereIn('hr_shift_code', $getShiftCode)
                    ->pluck('hr_shift_id', 'hr_shift_code');

                $getShiftIdByCode = $getShiftIds
                    ->merge($getShiftHistoryIds)
                    ->toArray();

                if (!empty($getShiftIdByCode)) {

                    $startOfMonth = $month . '-01';
                    $endOfMonth   = date('Y-m-t', strtotime($startOfMonth));

                    $allBreaks = DB::table('hr_shift_extra_break')
                        ->select('hr_shift_id', 'start_date', 'end_date', 'hr_break_start_time', 'hr_shift_break_time')
                        ->whereIn('hr_shift_id', $getShiftIdByCode)
                        ->where(function ($q) use ($startOfMonth, $endOfMonth) {
                            $q->where('start_date', '<=', $endOfMonth)
                              ->where('end_date', '>=', $startOfMonth);
                        })
                        ->get()
                        ->groupBy('hr_shift_id');
                }
            }
            // dd($allBreaks, $getShiftCode, $getShiftIdByCode);
            $romadarStart = date('Y-m-d', strtotime('2026-02-19'));
            $romadarEnd = date('Y-m-d', strtotime('2026-03-19'));
            $insertData = [];
            foreach ($getAttendace as $userId => $userAtt) {
                // dd($userAtt);
                // Ensure array of objects (avoid collection overhead)
                if ($userAtt instanceof \Illuminate\Support\Collection) {
                    $userAtt = $userAtt->all();
                }
                $totalDays = count($userAtt);
                $maxOtHour = $totalDays * $request->ot_hour;
                $totalOt   = collect($userAtt)->sum('ot_hour');
                $userInfo  = $userKeyWise[$userId];

                // if(in_array($userInfo['as_unit_id'], [2,8]) && $userInfo['as_subsection_id'] == 108) {
                //     $finalAtt = $userAtt;
                // } else
                if($userInfo['as_ot'] == 0) {
                    if ($request->max_ot_hour > 0) {
                        foreach ($userAtt as &$uAtt) {

                            // Calculate max allowed out time for the day
                            $maxDayOutTime = date(
                                'Y-m-d H:i:s',
                                strtotime("+{$request->max_ot_hour} hours", strtotime($uAtt->shift_end))
                            );
                            if (isset($request->general_days[$uAtt->in_date]) || (isset($generalEmpDays[$userInfo['associate_id']]) && isset($generalEmpDays[$userInfo['associate_id']][$uAtt->in_date]))) {
                                $maxDayOutTime = date(
                                    'Y-m-d H:i:s',
                                    strtotime("+{$generalDayOtHour} hours", strtotime($uAtt->shift_end))
                                );
                            }

                            // Actual recorded out time
                            $nonOtOutTime = date('Y-m-d H:i:s', strtotime($uAtt->out_time));
                            
                            // If employee stayed beyond allowed out limit
                            if ($nonOtOutTime > $maxDayOutTime) {

                                $uAtt->modify_flag = 1;
                                $uAtt->o_time = $uAtt->out_time;

                                // Add a small random offset to prevent exact same second overlap
                                $extraSeconds = rand(1, 50);

                                $uAtt->out_time = date(
                                    'Y-m-d H:i:s',
                                    strtotime("+{$extraSeconds} seconds", strtotime($maxDayOutTime))
                                );
                            }
                        }
                        unset($uAtt);
                    }
                    $finalAtt = $userAtt;
                } else {
                    if($totalOt == 0) {
                        $finalAtt = $userAtt;
                    } else {
                        // --- Sort by OT DESC ---
                        // usort($userAtt, fn($a, $b) => $b->ot_hour <=> $a->ot_hour);
                        usort($userAtt, fn($a, $b) => $a->ot_hour <=> $b->ot_hour);
                        if ($totalDays === 0) continue;

                        // weekly calculate
                        $makeAttData = [];
                        $passedDates = [];
                        $attCollection = collect($userAtt);

                        $allowMonthlyDays = $maxMonthlyDays;
                        $allowWeeklyDays = $maxWeeklyDays;
                        if($userInfo['shift_roaster_status'] == 1) {
                            $weekDay = $userHolidayDay[$userInfo['as_id']]??'Fri';
                            $monthlyWeek = $this->getMonthWeeksDayWise($month, $weekDay);
                        } else {
                            $weekDay = 'Fri';
                            $monthlyWeek = $baseWeek;
                        }
                        foreach ($monthlyWeek as $wKey => $week) {
                            // dd($week);
                            /*if (date('D', strtotime($week['week_end'])) === $weekDay) {
                                $week['week_end'] = date('Y-m-d', strtotime('-1 day', strtotime($week['week_end'])));
                                if($week['week_start'] > $week['week_end']) {
                                    $week['week_end'] = $week['week_start'];
                                }
                            }*/
                            $weeklyAtt     = $attCollection->whereBetween('in_date', [$week['week_start'], $week['week_end']])->toArray();
                            $weekTotalPresent = count($weeklyAtt);
                            $weekActiveAtt = array_filter($weeklyAtt, fn($d) => (float)$d->ot_hour > 0);
                            $weekTotalDays = count($weekActiveAtt);
                            // $remainingOt   = $weekTotalDays * $request->ot_hour;
                            $totalWeekDays = (int) round((strtotime($week['week_end']) - strtotime($week['week_start'])) / 86400) + 1;
                            
                            if (date('D', strtotime($week['week_end'])) === $weekDay && $weekTotalPresent == $totalWeekDays) {
                                $weekTotalPresent = max(($weekTotalPresent - 1), 0);
                            }
                            
                            $remainingOt   = min($weekTotalPresent * $otHour, 24); // max ot hour in week 24
                            if($userInfo['as_unit_id'] == 8) {
                                // check special ot hour
                                $specialOt = DB::table('hr_att_special')
                                    ->where('as_id', $userInfo['as_id'])
                                    ->whereBetween('in_date', [$week['week_start'], $week['week_end']])
                                    ->sum('ot_hour');
                                if($specialOt > 0) {
                                    $remainingOt = max($remainingOt-$specialOt, 0);
                                }
                            }
                            // dd($remainingOt);
                            $weekTotalOt   = collect($weeklyAtt)->sum('ot_hour');
                            $perDayOt      = ($remainingOt > 0 && $weekTotalDays > 0) ? $remainingOt / $weekTotalDays : 0;
                            
                            $allowWeekDays = min($allowWeeklyDays, max(0, $allowMonthlyDays));

                            // check full day ot exists
                            if(isset($otEmpDays[$userInfo['associate_id']])) {
                                $priorityAtt = collect($weeklyAtt)->whereIn('in_date', array_values($otEmpDays[$userInfo['associate_id']]))->sortByDesc('ot_hour')->values();
                                if(count($priorityAtt) > 0) {
                                    $normalAtt = collect($weeklyAtt)->whereNotIn('in_date', array_values($otEmpDays[$userInfo['associate_id']]))->sortBy('ot_hour')->values();
                                    $weeklyAtt = $priorityAtt->merge($normalAtt)->values();
                                }
                            }
                            /*if (isset($otEmpDays[$userInfo['associate_id']]) && !empty($otEmpDays[$userInfo['associate_id']])) {
                                $specialDates = array_values($otEmpDays[$userInfo['associate_id']]); // preserve order from array
                                $specialLookup = array_flip($specialDates); // date => index

                                // priority items sorted by the index of date in $specialDates
                                $priorityAtt = $weeklyAtt
                                    ->filter(fn($r) => in_array($r['in_date'], $specialDates))
                                    ->sortBy(fn($r) => $specialLookup[$r['in_date']] ?? PHP_INT_MAX)
                                    ->values();

                                if ($priorityAtt->isNotEmpty()) {
                                    $normalAtt = $weeklyAtt
                                        ->reject(fn($r) => in_array($r['in_date'], $specialDates))
                                        ->values();

                                    $weeklyAtt = $priorityAtt->concat($normalAtt)->values();
                                }
                            }*/

                            foreach ($weeklyAtt as $key => $attData) {
                                $fullDayOtFlag = false;
                                $limitAllow = false;
                                $ot = (float) $attData->ot_hour;
                                $attData->o_time = $attData->out_time;
                                $attDate = $attData->in_date;
                                $attTsattTs   = strtotime($attDate);

                                $gOtDay = isset($otEmpDays[$userInfo['associate_id']][$attData->in_date]) ? 1 : 0;
                                $seconds = rand(0, 50);
                                $minutes = 0;
                                $hours = 0;

                                // No OT possible
                                if ($ot == 0 || $perDayOt == 0 || $remainingOt <= 0) {
                                    $attData->ot_hour = 0;
                                    $minutes = rand(0, 8);
                                    $attData->out_time = date('Y-m-d H:i:s', strtotime("+{$hours} hours {$minutes} minutes {$seconds} seconds", strtotime($attData->shift_end)));
                                    if($ot != $attData->ot_hour) {
                                        $attData->modify_flag = 1;
                                    }
                                    $makeAttData[] = $attData;
                                    continue;
                                }

                                // allow days 
                                if($remainingOt > 0 && $allowWeekDays > 0) {
                                    if($ot <= $remainingOt && $ot > $otHour) {
                                        $limitAllow = true;
                                        // $allowWeekDays = max(0, $allowWeekDays - 1);
                                        // $allowMonthlyDays = max(0, $allowMonthlyDays - 1);
                                    }
                                }
                                
                                // --- Max OT Hour Limitation ---
                                if ($request->max_ot_hour > 0 && $attData->ot_hour > $request->max_ot_hour && $gOtDay == 0) {
                                    $attData->ot_hour = $request->max_ot_hour;
                                    $attData->modify_flag = 1;
                                }

                                // Determine allowed OT for the day
                                $dayOt = $attData->ot_hour;

                                if ($attData->ot_hour > $perDayOt && $limitAllow == false) {
                                    $dayOt = (round($perDayOt) > $remainingOt)
                                        ? floor($perDayOt * 2) / 2
                                        : round(min($perDayOt, $remainingOt));

                                    // Preserve fractional OT if exists
                                    if (strpos((string)$ot, '.') !== false) {
                                        [, $fraction] = explode('.', (string)$ot);
                                        if ((int)$fraction > 0) {
                                            $dayOt = (float)("{$dayOt}.{$fraction}");
                                            $dayOt = min($dayOt, $ot, $remainingOt);
                                        }
                                    }
                                }
                                // check exists then ot hour
                                if($dayOt > $otHour && $allowWeekDays == 0 && $limitAllow == false) {
                                    $dayOt = $otHour;
                                }

                                // Apply general day logic if applicable
                                if (isset($request->general_days[$attData->in_date]) || (isset($generalEmpDays[$userInfo['associate_id']]) && isset($generalEmpDays[$userInfo['associate_id']][$attData->in_date])) || $gOtDay == 1) {
                                    if ($gOtDay == 1) {
                                        if($maxFullOt == 0) { // full ot == 0 then weekend
                                            continue;
                                        }
                                        $fullDayOtFlag = true;
                                        $dayOt = min($attData->ot_hour, $maxFullOt);
                                    } else {
                                        $isSpecialCase = isset($generalEmpDays[$userInfo['associate_id']]) && isset($generalEmpDays[$userInfo['associate_id']][$attData->in_date]) && $generalEmpDays[$userInfo['associate_id']][$attData->in_date] == 2 && in_array($userInfo['as_unit_id'], [2,8]) && $userInfo['as_subsection_id'] == 108;

                                        if (!$isSpecialCase) {
                                            $dayOt = min($dayOt, $generalDayOtHour);
                                        }
                                    }
                                }


                                // Limit by remaining OT
                                $dayOt = min($dayOt, $remainingOt);
                                
                                // Calculate out time
                                $hours = floor($dayOt);
                                $minutes = round(($dayOt - $hours) * 60);
                                if ($minutes == 0) {
                                    $minutes = rand(0, 8); // slight randomness if zero
                                }
                                
                                // Set out time if changed

                                if ($dayOt != $ot) {
                                    if ($fullDayOtFlag) {
                                        // check break time
                                        $modifyFullDayOt = 0;
                                        if($hours == 8) {
                                            $attData->out_time = date('Y-m-d H:i:s', strtotime("+{$minutes} minutes {$seconds} seconds", strtotime($attData->shift_end)));
                                        } elseif($hours < 8 && $hours > 4) {
                                            $minutes = $attData->break_minute;
                                            $attData->out_time = date('Y-m-d H:i:s', strtotime("+{$hours} hours {$minutes} minutes {$seconds} seconds", strtotime($attData->shift_start)));
                                        } else if($hours > 8) {
                                            $hours = $hours - 8;
                                            $attData->out_time = date('Y-m-d H:i:s', strtotime("+{$hours} hours {$minutes} minutes {$seconds} seconds", strtotime($attData->shift_end)));
                                        } else {
                                            $attData->out_time = date('Y-m-d H:i:s', strtotime("+{$hours} hours {$minutes} minutes {$seconds} seconds", strtotime($attData->shift_start)));
                                        }
                                    }else {
                                        $attData->out_time = date('Y-m-d H:i:s', strtotime("+{$hours} hours {$minutes} minutes {$seconds} seconds", strtotime($attData->shift_end)));
                                        
                                        $shiftEnd = strtotime($attData->shift_end);

                                        // OT in seconds
                                        $otSeconds = ($hours * 3600) + ($minutes * 60) + $seconds;

                                        // Step 1: normal out time (without break)
                                        $calculatedOut = $shiftEnd + $otSeconds;

                                        // Ramadan condition
                                        if (($attData->in_date >= $romadarStart) && ($attData->in_date <= $romadarEnd)) {

                                            if (isset($getShiftIdByCode[$attData->hr_shift_code])) {

                                                $shiftId = $getShiftIdByCode[$attData->hr_shift_code];
                                                $extraBreak = null;
                                                if ($shiftId && isset($allBreaks[$shiftId])) {

                                                    $extraBreak = $allBreaks[$shiftId]->first(function ($row) use ($attData) {
                                                        return $row->start_date <= $attData->in_date
                                                            && $row->end_date >= $attData->in_date;
                                                    });
                                                }

                                                if ($extraBreak) {

                                                    // Break start datetime
                                                    $breakStart = strtotime($attData->in_date . ' ' . $extraBreak->hr_break_start_time);
                                                    $breakStartAdd = strtotime($attData->in_date . ' ' . $extraBreak->hr_break_start_time . ' +10 minutes');
                                                    $breakEnd   = $breakStart + ($extraBreak->hr_shift_break_time * 60);

                                                    // Break duration
                                                    $breakDuration = $extraBreak->hr_shift_break_time * 60;

                                                    // Step 2: Check if OT crosses break start
                                                    /*if ($calculatedOut > $breakStartAdd) {
                                                        // Add break time
                                                        $calculatedOut += $breakDuration;
                                                        // dd($attData->out_time, date('Y-m-d H:i:s', $calculatedOut), $attData);
                                                        // Final out time
                                                        $attData->out_time = date('Y-m-d H:i:s', $calculatedOut);
                                                    }*/
                                                    if ($calculatedOut > $breakStartAdd) {

                                                        // Calculate how much OT falls inside break
                                                        $overlap = min($calculatedOut, $breakEnd) - $breakStart;

                                                        if ($overlap > 0) {
                                                            // Push that overlap AFTER break
                                                            $calculatedOut = $breakEnd + ($calculatedOut - $breakStart);
                                                            $attData->out_time = date('Y-m-d H:i:s', $calculatedOut);
                                                        }
                                                    }
                                                    
                                                }
                                            }
                                            
                                        }
                                    }
                                }

                                // Update final values
                                if ($ot != $dayOt) {
                                    $attData->modify_flag = 1;
                                }
                                $attData->ot_hour = $dayOt;
                                if($dayOt > $otHour) {
                                    $allowWeekDays = max(0, $allowWeekDays - 1);
                                    $allowMonthlyDays = max(0, $allowMonthlyDays - 1);
                                }
                                // Update remaining OT
                                $remainingOt -= $dayOt;
                                $passedDates[$attData->in_date] = true;

                                // Recalculate per-day OT
                                if ($remainingOt > 0) {
                                    $remainDays = count(array_filter($weekActiveAtt, fn($d) => !isset($passedDates[$d->in_date])));
                                    $perDayOt = $remainDays > 0 ? $remainingOt / $remainDays : 0;
                                } else {
                                    $perDayOt = 0;
                                }

                                $makeAttData[] = $attData;
                            }
                            // dd($makeAttData, $week, $weekTotalDays, $weeklyMaxOtHour, $weekTotalOt, $weeklyAtt);
                        }
                        $finalAtt = $makeAttData;
                        usort($finalAtt, fn($a, $b) => strcmp($a->in_date, $b->in_date));
                    }
                }
                // dd($finalAtt);
                // calculate tiffin/dinner/night
                foreach ($finalAtt as &$attF) {
                    $attF->unit_id = $userInfo['as_unit_id'];
                    $billForDate = $getBill[$userId][$attF->in_date] ?? [];
                    // Check ifter bill
                    if (isset($billForDate[4])) {
                        $attF->ifter_bill = $billForDate[4] ?? 0;
                    }
                    // Check dinner bill
                    if (isset($billForDate[2])) {
                        $attF->dinner_bill = $billForDate[2] ?? 0;
                    }
                    // tiffin and night and dinner
                    if (!empty($billForDate)) {
                        if($attF->modify_flag == 0) {
                            // Check tiffin bill
                            if (isset($billForDate[1])) {
                                $attF->tiffin_bill = $billForDate[1]??0;
                            }

                            // Check night bill
                            if (isset($billForDate[5])) {
                                $attF->night_bill = $billForDate[5] ?? 0;
                            }
                        }else{
                            if($userInfo['as_unit_id'] == 1) {
                                // Check tiffin bill
                                if(($attF->in_date >= $romadarStart) && ($attF->in_date <= $romadarEnd)){
                                    if (isset($billForDate[1]) && $attF->out_time > date('Y-m-d H:i:s', strtotime('+13 hours 59 minutes 59 seconds', strtotime($attF->shift_start)))) {
                                        $attF->tiffin_bill = 35;
                                    }
                                    if (isset($billForDate[5]) && $attF->out_time > date('Y-m-d H:i:s', strtotime('+18 hours 29 minutes 59 seconds', strtotime($attF->shift_start)))) {
                                        $attF->night_bill = $billForDate[5] ?? 0;
                                    }
                                } else {
                                    if (isset($billForDate[1]) && $attF->out_time > date('Y-m-d H:i:s', strtotime('+12 hours 59 minutes 59 seconds', strtotime($attF->shift_start)))) {
                                        $attF->tiffin_bill = 35;
                                    }

                                    if (isset($billForDate[5]) && $attF->out_time > date('Y-m-d H:i:s', strtotime('+16 hours 59 minutes 59 seconds', strtotime($attF->shift_start)))) {
                                        $attF->night_bill = $billForDate[5] ?? 0;
                                    }
                                }
                                
                            } elseif($userInfo['as_unit_id'] == 2) {
                                // Check night bill
                                if(($attF->in_date >= $romadarStart) && ($attF->in_date <= $romadarEnd)){
                                    if (isset($billForDate[5]) && $attF->out_time > date('Y-m-d H:i:s', strtotime('+17 hours 29 minutes 59 seconds', strtotime($attF->shift_start)))) {
                                        $attF->night_bill = 100;
                                    }
                                }else{
                                    if (isset($billForDate[5]) && $attF->out_time > date('Y-m-d H:i:s', strtotime('+16 hours 59 minutes 59 seconds', strtotime($attF->shift_start)))) {
                                        $attF->night_bill = 100;
                                    }
                                }
                                

                                // Check tiffin bill
                                if (isset($billForDate[1])) {
                                    $shiftStartTime = date('H:i:s', strtotime($attF->shift_start));
                                    $outTime        = date('H:i:s', strtotime($attF->out_time));
                                    $tiffinBill     = 0;
                                    if(($attF->in_date >= $romadarStart) && ($attF->in_date <= $romadarEnd)){
                                        $shiftTimeData = $ramadanShiftTimeProcessMap[$shiftStartTime]??null;
                                    }else{
                                        $shiftTimeData = $shiftTimeProcessMap[$shiftStartTime]??null;
                                    }

                                    // if (!empty($shiftTimeProcessMap[$shiftStartTime])) {
                                    if ($shiftTimeData != null) {

                                        foreach ($shiftTimeData as $rule) {
                                            $day = $attF->in_date;
                                            $dayOffset = $rule['day_offset'] ?? 0;
                                            $adjustedDate = date('Y-m-d', strtotime("+$dayOffset days", strtotime($day)));
                                            
                                            // Define the out time range based on settings
                                            $outStart = $adjustedDate . ' ' . $rule['out_time_start'];
                                            $outEnd = $rule['out_time_end'] ? $adjustedDate . ' ' . $rule['out_time_end'] : null;

                                            if ($outEnd) {
                                                // If $outEnd exists, check if out_time is between $outStart and $outEnd
                                                $validOutTime = ($attF->out_time >= $outStart && $attF->out_time <= $outEnd);
                                            } else {
                                                // If $outEnd is null, only check if out_time is after $outStart
                                                $validOutTime = ($attF->out_time >= $outStart);
                                            }
                                            
                                            if ($validOutTime) {
                                                $billAmount = $rule['amount'];
                                                
                                                // Apply conditions only if available
                                                if (!empty($conditions)) {
                                                    foreach ($conditions as $cond) {
                                                        if (
                                                            in_array($userInfo['as_section_id'], $cond['sections'] ?? []) &&
                                                            in_array($userInfo['as_designation_id'], $cond['designations'] ?? []) &&
                                                            $billAmount == $cond['amount']
                                                        ) {
                                                            $billAmount = $cond['new_amount'];
                                                            break;
                                                        }
                                                    }
                                                }

                                                // Assign only tiffin bill
                                                $tiffinBill = $billAmount;
                                                break;
                                            }
                                        }
                                    }

                                    $attF->tiffin_bill = $tiffinBill;
                                }
                            }
                        }
                        
                    }
                    $insertData[] = (array)$attF;
                }
                unset($attF);
                /*dd($maxOtHour, collect($finalAtt)->sum('ot_hour'), $finalAtt, collect($finalAtt)->map(function($q){
                    return [$q->in_date => $q->ot_hour];
                })->values());*/

            }
            // dd($insertData);
            // inset data
            if (count($insertData) > 0) {
                collect($insertData)->chunk(100)->each(function ($chunk) {
                    DB::table('hr_att_modification')->insertOrIgnore($chunk->toArray());
                });
            }
            // dd($insertData);
            // job salary process
            if(count($userIds) > 0) {
                $sMonth = date('m', strtotime($date));
                $sYear = date('Y', strtotime($date));
                $queue = (new ProcessModifySalary($userIds, $sMonth, $sYear, $unitId))
                ->onQueue('salarygenerate')
                ->delay(Carbon::now()->addSeconds(2));
                dispatch($queue);
            }
            
            // Update offset and progress
            $offset += $usersQuery->count();
            $progress = $totalUsers ? ($offset / $totalUsers) * 100 : 100;

            return response()->json([
                'offset' => $offset,
                'total' => $totalUsers,
                'progress' => $progress,
                'done' => $offset >= $totalUsers,
            ]);

        } catch (\Exception $e) {
            // Handle any unexpected errors
            return response()->json([
                'error' => 'Processing failed at offset ' . $offset,
                'message' => $e->getMessage(),
                'offset' => $offset,
                'progress' => $totalUsers ? ($offset / $totalUsers) * 100 : 0,
                'done' => false
            ], 500);
        }
    }

    public function getMonthWeeksDayWise(string $monthYear, string $endDay='Fri'): array {
        $firstDay = DateTime::createFromFormat('Y-m-d', $monthYear . '-01');
        if (!$firstDay) {
            throw new InvalidArgumentException("Invalid month format. Use YYYY-MM");
        }

        $lastDay = (clone $firstDay)->modify('last day of this month');

        // Day map (ISO-8601)
        $dayMap = [
            'Mon' => 1, 'Monday' => 1,
            'Tue' => 2, 'Tuesday' => 2,
            'Wed' => 3, 'Wednesday' => 3,
            'Thu' => 4, 'Thursday' => 4,
            'Fri' => 5, 'Friday' => 5,
            'Sat' => 6, 'Saturday' => 6,
            'Sun' => 7, 'Sunday' => 7,
        ];

        if (!isset($dayMap[$endDay])) {
            throw new InvalidArgumentException("Invalid day name");
        }

        $endDayNum   = $dayMap[$endDay];
        $startDayNum = ($endDayNum % 7) + 1; // next day

        $weeks = [];

        // ---- Find first start day in month ----
        $currentStart = clone $firstDay;
        while ((int)$currentStart->format('N') !== $startDayNum) {
            $currentStart->modify('+1 day');
        }

        // ---- Partial first week ----
        if ($firstDay < $currentStart) {
            $weeks[] = [
                'week_start' => $firstDay->format('Y-m-d'),
                'week_end'   => (clone $currentStart)->modify('-1 day')->format('Y-m-d'),
            ];
        }

        // ---- Full weeks ----
        while ($currentStart <= $lastDay) {
            $currentEnd = (clone $currentStart)->modify('+6 days');

            if ($currentEnd > $lastDay) {
                $currentEnd = clone $lastDay;
            }

            $weeks[] = [
                'week_start' => $currentStart->format('Y-m-d'),
                'week_end'   => $currentEnd->format('Y-m-d'),
            ];

            $currentStart->modify('+7 days');
        }

        return $weeks;
    }

    public function getMonthWeeksDayBased(string $monthYear): array {
        $firstDay = DateTime::createFromFormat('Y-m-d', $monthYear . '-01');
        if (!$firstDay) throw new InvalidArgumentException("Invalid month format. Use YYYY-MM.");

        $lastDay = (clone $firstDay)->modify('last day of this month');

        $weeks = [];

        // ---- Find first Saturday of the month ----
        $firstSaturday = clone $firstDay;

        if ($firstSaturday->format('N') != 6) {   // N: 1=Mon ... 6=Sat ... 7=Sun
            $firstSaturday->modify('next saturday');
        }

        // ---- If month does NOT start on Saturday, add partial first week ----
        if ($firstDay < $firstSaturday) {
            $partialEnd = (clone $firstSaturday)->modify('-1 day');

            $weeks[] = [
                'week_start' => $firstDay->format('Y-m-d'),
                'week_end'   => $partialEnd->format('Y-m-d'),
            ];
        }

        // ---- Add full Saturday-based weeks ----
        $currentStart = clone $firstSaturday;

        while ($currentStart <= $lastDay) {
            $currentEnd = (clone $currentStart)->modify('+6 days');

            if ($currentEnd > $lastDay) {
                $currentEnd = clone $lastDay;
            }

            $weeks[] = [
                'week_start' => $currentStart->format('Y-m-d'),
                'week_end'   => $currentEnd->format('Y-m-d'),
            ];

            $currentStart = (clone $currentStart)->modify('+7 days');
        }

        return $weeks;

        /*$firstDay = DateTime::createFromFormat('Y-m-d', $monthYear . '-01');
        if (!$firstDay) throw new InvalidArgumentException("Invalid month format. Use YYYY-MM.");

        $lastDay = (clone $firstDay)->modify('last day of this month');
        $lastDayNum = (int)$lastDay->format('d');

        $weeks = [];
        $startDay = 1;

        while ($startDay <= $lastDayNum) {
            $endDay = min($startDay + 6, $lastDayNum);

            $weeks[] = [
                'week_start' => sprintf("%s-%02d", $monthYear, $startDay),
                'week_end'   => sprintf("%s-%02d", $monthYear, $endDay),
            ];

            $startDay = $endDay + 1;
        }

        return $weeks;*/
    }

    public function processOld(Request $request)
    {
        $unitId = $request->unit_id;
        $month = $request->month_year;
        $offset = $request->offset ?? 0;
        $limit = 50; // chunk size
        $otHour = $request->ot_hour ?? 0;
        $generalDayOtHour = $request->general_day_ot_hour ?? 0;
        $maxFullOt = (8+$generalDayOtHour)??0;
        
        $generalDays = array_values($request->general_days ?? []);
        // Start of month
        $date = date('Y-m-01', strtotime($month.'-01'));
        $endDate = date('Y-m-t', strtotime($date));
        // Get users for this chunk
        $usersQuery = Employee::select('as_id', 'as_subsection_id', 'as_ot', 'as_unit_id', 'associate_id', 'as_section_id', 'as_designation_id')
            ->where('as_unit_id', $unitId)
            // ->where('as_id', 29)
            ->where(function($q) use ($date) {
                $q->where('as_status', 1)
                  ->orWhere(function($q2) use ($date) {
                      $q2->where('as_status_date', '>', $date)
                         ->whereIn('as_status', [2,3,4,5,6,7,8]);
                  });
            })
            ->skip($offset)
            ->take($limit)
            ->get();
        
        // Total users count
        $totalUsers = Employee::where('as_unit_id', $unitId)
        // ->where('as_id', 29)
            ->where(function($q) use ($date) {
                $q->where('as_status', 1)
                  ->orWhere(function($q2) use ($date) {
                      $q2->where('as_status_date', '>', $date)
                         ->whereIn('as_status', [2,3,4,5,6,7,8]);
                  });
            })->count();
        $shiftTimeProcessMap = [];
        $conditions = [];
        if($unitId == 2) {
            $shiftTimeProcessMap = [
                '06:00:00' => [
                    ['out_time_start' => '19:00:00', 'out_time_end' => '20:59:59', 'amount' => 30, 'day_offset' => 0],
                    ['out_time_start' => '21:00:00', 'out_time_end' => null, 'amount' => 40, 'day_offset' => 0],
                ],
                '06:30:00' => [
                    ['out_time_start' => '19:30:00', 'out_time_end' => '21:29:59', 'amount' => 30, 'day_offset' => 0],
                    ['out_time_start' => '21:30:00', 'out_time_end' => null, 'amount' => 40, 'day_offset' => 0],
                ],
                '07:00:00' => [
                    ['out_time_start' => '20:00:00', 'out_time_end' => '21:59:59', 'amount' => 30, 'day_offset' => 0],
                    ['out_time_start' => '22:00:00', 'out_time_end' => null, 'amount' => 40, 'day_offset' => 0],
                ],
                '08:00:00' => [
                    ['out_time_start' => '21:00:00', 'out_time_end' => '22:59:59', 'amount' => 30, 'day_offset' => 0],
                    ['out_time_start' => '23:00:00', 'out_time_end' => null, 'amount' => 40, 'day_offset' => 0],
                ],
                '11:00:00' => [
                    ['out_time_start' => '00:00:00', 'out_time_end' => '01:59:59', 'amount' => 30, 'day_offset' => 1],
                    ['out_time_start' => '02:00:00', 'out_time_end' => null, 'amount' => 40, 'day_offset' => 1],
                ],
                '14:00:00' => [
                    ['out_time_start' => '03:00:00', 'out_time_end' => '04:59:59', 'amount' => 30, 'day_offset' => 1],
                    ['out_time_start' => '05:00:00', 'out_time_end' => null, 'amount' => 40, 'day_offset' => 1],
                ],
            ];
            $conditions = [
                [
                    'sections' => [124, 170],
                    'designations' => [225, 354, 432, 436],
                    'amount' => 40,
                    'new_amount' => 50,
                ],
                [
                    'sections' => [124, 170],
                    'designations' => [225, 354, 432, 436],
                    'amount' => 30,
                    'new_amount' => 35,
                ],
                [
                    'sections' => [127, 171],
                    'designations' => [255, 256, 271, 272, 302, 315, 355, 371],
                    'amount' => 40,
                    'new_amount' => 50,
                ],
                [
                    'sections' => [127, 171],
                    'designations' => [255, 256, 271, 272, 302, 315, 355, 371],
                    'amount' => 30,
                    'new_amount' => 35,
                ],
            ];
        }
        try {
            $tableName = get_att_table($unitId);
            $userIds = $usersQuery->pluck('as_id');
            $associateIds = $usersQuery->pluck('associate_id');
            // dd($userIds);
            $userKeyWise = collect($usersQuery)->keyBy('as_id');
            // get general holiday
            $otEmpDays = [];
            if(!empty($request->general_days)) {
                $otEmpDays = DB::table('holiday_roaster')
                    ->select('as_id as associate_id', 'date')
                    ->whereIn('date', array_values($request->general_days))
                    ->where('remarks', 'OT')
                    ->get()
                    ->groupBy('associate_id')
                    ->map(function ($dates) {
                        return $dates->pluck('date', 'date')->toArray();
                    });
            }
            $generalEmpDays = [];
            if($unitId == 1) {
                $generalEmpDays = DB::table('holiday_roaster')
                    ->select('as_id as associate_id', 'date')
                    ->whereIn('as_id', $associateIds)
                    ->whereBetween('date', [$date, $endDate])
                    ->where('remarks', 'General')
                    ->get()
                    ->groupBy('associate_id')
                    ->map(function ($dates) {
                        return $dates->pluck('date', 'date')->toArray();
                    });

                $otEmpDays = DB::table('holiday_roaster')
                    ->select('as_id as associate_id', 'date')
                    ->whereIn('as_id', $associateIds)
                    ->whereBetween('date', [$date, $endDate])
                    ->where('remarks', 'OT')
                    ->get()
                    ->groupBy('associate_id')
                    ->map(function ($dates) {
                        return $dates->pluck('date', 'date')->toArray();
                    });
            }
            // dd($generalEmpDays);
            $table_columns = Schema::getColumnListing($tableName);
            $exclude_columns = ['id'];
            $select = array_diff($table_columns, (array) $exclude_columns);
            $getAttendace = DB::table($tableName)
                ->select($select)
                ->addSelect(DB::raw("'0' as tiffin_bill, '0' as dinner_bill, '0' as night_bill, '0' as lunch_bill, '0' as ifter_bill, '0' as modify_flag"))
                ->whereIn('as_id', $userIds)
                ->whereBetween('in_date', [$date, $endDate])
                // ->where('as_id', 29)
                ->orderBy('in_date', 'asc')
                ->get()
                ->groupBy('as_id');
            // get bill
            $getBill = DB::table('hr_bill')
                ->select('as_id', 'bill_date', 'bill_type', 'amount')
                ->whereIn('as_id', $userIds)
                ->whereBetween('bill_date', [$date, $endDate])
                ->get()
                ->groupBy('as_id')
                ->map(function ($userBills) {
                    return $userBills->groupBy('bill_date')
                        ->map(function ($dateBills) {
                            return $dateBills->pluck('amount', 'bill_type');
                        });
                });
            // dd($getBill);

            $insertData = [];
            foreach ($getAttendace as $userId => $userAtt) {
                // Ensure array of objects (avoid collection overhead)
                if ($userAtt instanceof \Illuminate\Support\Collection) {
                    $userAtt = $userAtt->all();
                }
                $totalDays = count($userAtt);
                $maxOtHour = $totalDays * $request->ot_hour;
                $totalOt   = collect($userAtt)->sum('ot_hour');
                $userInfo  = $userKeyWise[$userId];

                if($userInfo['as_unit_id'] == 2 && $userInfo['as_subsection_id'] == 108) {
                    $finalAtt = $userAtt;
                } elseif($userInfo['as_ot'] == 0) {
                    if ($request->max_ot_hour > 0) {
                        foreach ($userAtt as &$uAtt) {

                            // Calculate max allowed out time for the day
                            $maxDayOutTime = date(
                                'Y-m-d H:i:s',
                                strtotime("+{$request->max_ot_hour} hours", strtotime($uAtt->shift_end))
                            );
                            if (isset($request->general_days[$uAtt->in_date]) || (isset($generalEmpDays[$userInfo['associate_id']]) && isset($generalEmpDays[$userInfo['associate_id']][$uAtt->in_date]))) {
                                $maxDayOutTime = date(
                                    'Y-m-d H:i:s',
                                    strtotime("+{$generalDayOtHour} hours", strtotime($uAtt->shift_end))
                                );
                            }

                            // Actual recorded out time
                            $nonOtOutTime = date('Y-m-d H:i:s', strtotime($uAtt->out_time));
                            
                            // If employee stayed beyond allowed out limit
                            if ($nonOtOutTime > $maxDayOutTime) {

                                $uAtt->modify_flag = 1;
                                $uAtt->o_time = $uAtt->out_time;

                                // Add a small random offset to prevent exact same second overlap
                                $extraSeconds = rand(1, 50);

                                $uAtt->out_time = date(
                                    'Y-m-d H:i:s',
                                    strtotime("+{$extraSeconds} seconds", strtotime($maxDayOutTime))
                                );
                            }
                        }
                        unset($uAtt);
                    }
                    $finalAtt = $userAtt;
                } else {
                    if($totalOt == 0) {
                        $finalAtt = $userAtt;
                    } else {
                        // --- Sort by OT DESC ---
                        usort($userAtt, fn($a, $b) => $b->ot_hour <=> $a->ot_hour);
                        if ($totalDays === 0) continue;
                        $halfDays   = (int)ceil($totalDays / 2);
                        $firstHalf  = array_slice($userAtt, 0, $halfDays);
                        if ($request->max_ot_hour > 0 || !empty($generalDays) || !empty($generalEmpDays)) {
                            foreach ($firstHalf as &$fHAtt) {
                                // Initialize flags and variables
                                $fullDayOtFlag = false;
                                $timeChangeFlag = false;
                                $fHAtt->o_time = $fHAtt->out_time;
                                $otDay = isset($otEmpDays[$userInfo['associate_id']][$fHAtt->in_date]) ? 1 : 0;
                                
                                // --- Max OT Hour Limitation ---
                                if ($request->max_ot_hour > 0 && $fHAtt->ot_hour > $request->max_ot_hour && $otDay == 0) {
                                    $fHAtt->ot_hour = $request->max_ot_hour;
                                    $fHAtt->modify_flag = 1;
                                    $timeChangeFlag = true;
                                }
                                // --- General Day Handling ---
                                if (isset($request->general_days[$fHAtt->in_date]) || (isset($generalEmpDays[$userInfo['associate_id']]) && isset($generalEmpDays[$userInfo['associate_id']][$fHAtt->in_date]))) {

                                    // Calculate target out time for general day
                                    $generalDayOutTime = date(
                                        'Y-m-d H:i:s',
                                        strtotime("+{$generalDayOtHour} hours", strtotime($fHAtt->shift_end))
                                    );

                                    $actGeneralDayOutTime = date('Y-m-d H:i:s', strtotime($fHAtt->out_time));

                                    // If employee worked more than general-day allowed hours
                                    if ($actGeneralDayOutTime > $generalDayOutTime) {

                                        $timeChangeFlag = true;
                                        $fHAtt->modify_flag = 1;
                                        if ($otDay == 1) {
                                            // If it's an OT-marked day, deduct extra hours beyond allowed OT
                                            $fullDayOtFlag = true;
                                            $diffInHours = round(
                                                abs(strtotime($actGeneralDayOutTime) - strtotime($generalDayOutTime)) / 3600,
                                                2
                                            );
                                            
                                            if($fHAtt->ot_hour > $maxFullOt) {
                                                // $fHAtt->ot_hour = max(0, $fHAtt->ot_hour - $diffInHours);
                                                $fHAtt->ot_hour = $maxFullOt;
                                            }
                                            
                                        } else {
                                            // On general days without OT flag — restrict OT to allowed limit
                                            $fHAtt->ot_hour = $generalDayOtHour;
                                        }
                                    }
                                }

                                // --- Update Out Time if OT or General Day Rules Changed ---
                                if ($timeChangeFlag) {
                                    $otHourMinute = (float) $fHAtt->ot_hour;

                                    // Convert decimal hours to hours + minutes
                                    $hours = floor($otHourMinute);
                                    $minutes = round(($otHourMinute - $hours) * 60);
                                    $seconds = rand(0, 50);

                                    // Randomize minutes slightly if exactly 0
                                    if ($minutes == 0) {
                                        $minutes = rand(0, 8);
                                    }

                                    // For full-day OT, override hours with general-day limit
                                    if ($fullDayOtFlag) {
                                        $hours = $generalDayOtHour;
                                    }

                                    // Set out_time
                                    $fHAtt->out_time = date(
                                        'Y-m-d H:i:s',
                                        strtotime("+{$hours} hours {$minutes} minutes {$seconds} seconds", strtotime($fHAtt->shift_end))
                                    );
                                    
                                }
                            }

                            unset($fHAtt);
                        }
                        $secondHalf = array_slice($userAtt, $halfDays);
                        // --- First half actual OT ---
                        $firstHalfOtSum = array_reduce($firstHalf, fn($s, $d) => $s + (float)$d->ot_hour, 0);
                        $remainingOt    = max($maxOtHour - $firstHalfOtSum, 0);

                        // --- Second half active OT days ---
                        $secondHalfActive = array_filter($secondHalf, fn($d) => (float)$d->ot_hour > 0);
                        $totalCount       = count($secondHalfActive);
                        $perDayOt         = ($remainingOt > 0 && $totalCount > 0) ? $remainingOt / $totalCount : 0;

                        $newActive   = [];
                        $passedDates = [];
                        foreach ($secondHalf as $attData) {
                            $gFullDayOtFlag = false;
                            $ot = (float) $attData->ot_hour;
                            $attData->o_time = $attData->out_time;

                            $gOtDay = isset($otEmpDays[$userInfo['associate_id']][$attData->in_date]) ? 1 : 0;
                            $seconds = rand(0, 50);
                            $minutes = 0;
                            $hours = 0;

                            // No OT possible
                            if ($ot == 0 || $perDayOt == 0 || $remainingOt <= 0) {
                                $attData->ot_hour = 0;
                                $minutes = rand(0, 8);
                                $attData->out_time = date('Y-m-d H:i:s', strtotime("+{$hours} hours {$minutes} minutes {$seconds} seconds", strtotime($attData->shift_end)));
                                if($ot != $attData->ot_hour) {
                                    $attData->modify_flag = 1;
                                }
                                $newActive[] = $attData;
                                continue;
                            }

                            // Determine allowed OT for the day
                            $dayOt = $attData->ot_hour;
                            if ($attData->ot_hour > $perDayOt) {
                                $dayOt = (round($perDayOt) > $remainingOt)
                                    ? floor($perDayOt * 2) / 2
                                    : round(min($perDayOt, $remainingOt));

                                // Preserve fractional OT if exists
                                if (strpos((string)$ot, '.') !== false) {
                                    [, $fraction] = explode('.', (string)$ot);
                                    if ((int)$fraction > 0) {
                                        $dayOt = (float)("{$dayOt}.{$fraction}");
                                        $dayOt = min($dayOt, $ot, $remainingOt);
                                    }
                                }
                            }

                            // Apply general day logic if applicable
                            if (isset($request->general_days[$attData->in_date]) || (isset($generalEmpDays[$userInfo['associate_id']]) && isset($generalEmpDays[$userInfo['associate_id']][$attData->in_date]))) {
                                if ($gOtDay == 1) {
                                    $gFullDayOtFlag = true;
                                    $dayOt = min($attData->ot_hour, $maxFullOt);
                                } else {
                                    $dayOt = min($dayOt, $generalDayOtHour);
                                }
                            }

                            // Limit by remaining OT
                            $dayOt = min($dayOt, $remainingOt);

                            // Calculate out time
                            $hours = floor($dayOt);
                            $minutes = round(($dayOt - $hours) * 60);
                            if ($minutes == 0) {
                                $minutes = rand(0, 8); // slight randomness if zero
                            }
                            if ($gFullDayOtFlag) {
                                $hours = $generalDayOtHour;
                            }

                            // Set out time if changed

                            if ($dayOt != $ot) {
                                $attData->out_time = date('Y-m-d H:i:s', strtotime("+{$hours} hours {$minutes} minutes {$seconds} seconds", strtotime($attData->shift_end)));
                            }

                            // Update final values
                            if ($ot != $dayOt) {
                                $attData->modify_flag = 1;
                            }
                            $attData->ot_hour = $dayOt;

                            // Update remaining OT
                            $remainingOt -= $dayOt;
                            $passedDates[$attData->in_date] = true;

                            // Recalculate per-day OT
                            if ($remainingOt > 0) {
                                $remainDays = count(array_filter($secondHalfActive, fn($d) => !isset($passedDates[$d->in_date])));
                                $perDayOt = $remainDays > 0 ? $remainingOt / $remainDays : 0;
                            } else {
                                $perDayOt = 0;
                            }

                            $newActive[] = $attData;
                        }

                        // --- Merge final results ---
                        $finalAtt = array_merge($firstHalf, $newActive);
                        usort($finalAtt, fn($a, $b) => strcmp($a->in_date, $b->in_date));
                    }
                }

                // calculate tiffin/dinner/night
                foreach ($finalAtt as &$attF) {
                    $attF->unit_id = $userInfo['as_unit_id'];
                    $billForDate = $getBill[$userId][$attF->in_date] ?? [];
                    // Check ifter bill
                    if (isset($billForDate[4])) {
                        $attF->ifter_bill = $billForDate[4] ?? 0;
                    }
                    // Check dinner bill
                    if (isset($billForDate[2])) {
                        $attF->dinner_bill = $billForDate[2] ?? 0;
                    }
                    // tiffin and night and dinner
                    if (!empty($billForDate)) {
                        if($attF->modify_flag == 0) {
                            // Check tiffin bill
                            if (isset($billForDate[1])) {
                                $attF->tiffin_bill = $billForDate[1]??0;
                            }

                            // Check night bill
                            if (isset($billForDate[5])) {
                                $attF->night_bill = $billForDate[5] ?? 0;
                            }
                        }else{
                            if($userInfo['as_unit_id'] == 1) {
                                // Check tiffin bill
                                if (isset($billForDate[1]) && $attF->out_time > date('Y-m-d H:i:s', strtotime('+12 hours 59 minutes 59 seconds', strtotime($attF->shift_start)))) {
                                    $attF->tiffin_bill = 35;
                                }

                                // Check night bill
                                if (isset($billForDate[5])) {
                                    $attF->night_bill = $billForDate[5] ?? 0;
                                }
                            } elseif($userInfo['as_unit_id'] == 2) {
                                // Check night bill
                                if (isset($billForDate[5]) && $attF->out_time > date('Y-m-d H:i:s', strtotime('+15 hours 59 minutes 59 seconds', strtotime($attF->shift_start)))) {
                                    $attF->night_bill = 100;
                                }

                                // Check tiffin bill
                                if (isset($billForDate[1])) {
                                    $shiftStartTime = date('H:i:s', strtotime($attF->shift_start));
                                    $outTime        = date('H:i:s', strtotime($attF->out_time));
                                    $tiffinBill     = 0;

                                    if (!empty($shiftTimeProcessMap[$shiftStartTime])) {

                                        foreach ($shiftTimeProcessMap[$shiftStartTime] as $rule) {
                                            $day = $attF->in_date;
                                            $dayOffset = $rule['day_offset'] ?? 0;
                                            $adjustedDate = date('Y-m-d', strtotime("+$dayOffset days", strtotime($day)));
                                            
                                            // Define the out time range based on settings
                                            $outStart = $adjustedDate . ' ' . $rule['out_time_start'];
                                            $outEnd = $rule['out_time_end'] ? $adjustedDate . ' ' . $rule['out_time_end'] : null;

                                            if ($outEnd) {
                                                // If $outEnd exists, check if out_time is between $outStart and $outEnd
                                                $validOutTime = ($attF->out_time >= $outStart && $attF->out_time <= $outEnd);
                                            } else {
                                                // If $outEnd is null, only check if out_time is after $outStart
                                                $validOutTime = ($attF->out_time >= $outStart);
                                            }
                                            
                                            if ($validOutTime) {
                                                $billAmount = $rule['amount'];
                                                
                                                // Apply conditions only if available
                                                if (!empty($conditions)) {
                                                    foreach ($conditions as $cond) {
                                                        if (
                                                            in_array($userInfo['as_section_id'], $cond['sections'] ?? []) &&
                                                            in_array($userInfo['as_designation_id'], $cond['designations'] ?? []) &&
                                                            $billAmount == $cond['amount']
                                                        ) {
                                                            $billAmount = $cond['new_amount'];
                                                            break;
                                                        }
                                                    }
                                                }

                                                // Assign only tiffin bill
                                                $tiffinBill = $billAmount;
                                                break;
                                            }
                                        }
                                    }

                                    $attF->tiffin_bill = $tiffinBill;
                                }
                            }
                        }
                        
                    }
                    $insertData[] = (array)$attF;
                }
                unset($attF);
                /*dd($maxOtHour, collect($finalAtt)->sum('ot_hour'), $finalAtt, collect($finalAtt)->map(function($q){
                    return [$q->in_date => $q->ot_hour];
                })->values());*/

            }
            // dd($insertData);
            // inset data
            if (count($insertData) > 0) {
                collect($insertData)->chunk(100)->each(function ($chunk) {
                    DB::table('hr_att_modification')->insertOrIgnore($chunk->toArray());
                });
            }
            // dd($insertData);
            // job salary process
            if(count($userIds) > 0) {
                $sMonth = date('m', strtotime($date));
                $sYear = date('Y', strtotime($date));
                $queue = (new ProcessModifySalary($userIds, $sMonth, $sYear, $unitId))
                ->onQueue('salarygenerate')
                ->delay(Carbon::now()->addSeconds(2));
                dispatch($queue);
            }
            
            // Update offset and progress
            $offset += $usersQuery->count();
            $progress = $totalUsers ? ($offset / $totalUsers) * 100 : 100;

            return response()->json([
                'offset' => $offset,
                'total' => $totalUsers,
                'progress' => $progress,
                'done' => $offset >= $totalUsers,
            ]);

        } catch (\Exception $e) {
            // Handle any unexpected errors
            return response()->json([
                'error' => 'Processing failed at offset ' . $offset,
                'message' => $e->getMessage(),
                'offset' => $offset,
                'progress' => $totalUsers ? ($offset / $totalUsers) * 100 : 0,
                'done' => false
            ], 500);
        }
    }

    public function excel(Request $request)
    {
        // dd($request->all());
        $unit_id = $request->input('unit_id');
        $month_year = $request->input('month_year');
        $category = $request->input('category');

        $start = date('Y-m-01', strtotime($month_year . '-01'));
        $end = date('Y-m-t', strtotime($start));
        $month = date('m', strtotime($start));
        $year = date('Y', strtotime($start));

        $fileName = "{$category}_{$unit_id}_{$month_year}.xlsx";

        return Excel::download(
            new ModifyAttDynamicReportExport($unit_id, $start, $end, $month, $year, $category),
            $fileName
        );
    }

}
