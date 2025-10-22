<?php

namespace App\Http\Controllers\Hr\Setup;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\Hr\BillAnnounceRequest;
use App\Models\Hr\BillSettings;
use App\Models\Hr\BillSpecialSettings;
use App\Models\Hr\BillType;
use App\Models\Hr\Designation;
use App\Models\Hr\EmployeeAllocation;
use App\Models\Hr\Unit;
use App\Repository\Hr\BillAnnounceRepository;
use Validator, DB;


class EmployeeAllocationController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //$employee = Employee::with('designation', 'unit', 'department', 'section', 'floor', 'line', 'location')->get()->take(10);
        //dd();
        $units = DB::table('hr_unit')->whereIn('hr_unit_id',[1,2,3,8])->get();
        return view('hr.setup.employee-allocation.index',compact('units'));
    }

    public function getLine(Request $request)
    {
        $unitId     = $request->unit_id;

        $query = DB::table('hr_line')->select('hr_line_id as id', 'hr_line_name as name');

        if ($unitId) {
            $query->where('hr_line_unit_id', $unitId);
        }

        $lines = $query->get();

        return response()->json($lines);
    }

    public function getTrades(Request $request)
    {
        $unitId     = $request->unit_id;

        $query = DB::table('hr_trade')->select('id', 'name')->where('status', 1);

        if ($unitId) {
            $query->where('unit_id', $unitId);
        }

        $trades = $query->orderBy('serial', 'asc')->get();


        return response()->json($trades);
    }

    // public function getEmployees(Request $request)
    // {
    //     $unitId   = $request->unit_id;
    //     $lineId   = $request->line_id;
    //     $dates    = explode(',', $request->dates);
    //     $tableName = get_att_table($unitId);

    //     $employees = DB::table("{$tableName} as att")
    //         ->join('hr_as_basic_info as emp', 'emp.as_id', '=', 'att.as_id')
    //         ->select(
    //             'emp.trade_id',
    //             'att.in_date as date',
    //             DB::raw('COUNT(emp.as_id) as total_employees'),
    //             DB::raw("JSON_ARRAYAGG(JSON_OBJECT('id', emp.as_id, 'name', emp.as_name)) as employees")
    //         )
    //         ->whereNotNull('emp.trade_id')
    //         ->where('emp.as_unit_id', $unitId)
    //         ->where('att.line_id', $lineId)
    //         ->whereIn('att.in_date', $dates)
    //         ->groupBy('emp.trade_id', 'att.in_date')
    //         ->orderBy('att.in_date')
    //         ->get();


    //     $efficiencyData = DB::table('mbm_ie.day_efficiency_snap as snap')
    //         ->join('mbm_ie.day_efficiency_details as details', function($join) {
    //             $join->on('snap.id', '=', 'details.des_id');
    //         })
    //         ->select(
    //             'snap.report_date',
    //             'details.line_id',
    //             DB::raw('SUM(details.efficiency) as total_efficiency'),
    //             DB::raw('AVG(details.efficiency) as avg_efficiency'),
    //             DB::raw('GROUP_CONCAT(DISTINCT details.style_no ORDER BY details.style_no ASC SEPARATOR ",") as style_nos'),
    //             DB::raw('GROUP_CONCAT(DISTINCT details.buyer ORDER BY details.buyer ASC SEPARATOR ",") as buyers')
    //         )
    //         ->where('snap.unit_id', $unitId)
    //         ->where('details.line_id', $lineId)
    //         ->whereIn('snap.report_date', $dates)   // filter by selected dates
    //         ->groupBy('snap.report_date', 'details.line_id')
    //         ->orderBy('snap.report_date')
    //         ->orderBy('details.line_id')
    //         ->get();


    //     $sumAvg = $efficiencyData->sum(function($item) {
    //         return (float) $item->avg_efficiency;
    //     });

    //     $length = $efficiencyData->count();

    //     $rate = $length > 0 ? $sumAvg / $length : 0;

    //     $tradeLevel = DB::table('hr_trade_eff_leave')
    //             ->where('status', 1)
    //             ->get()
    //             ->groupBy('trade_id')
    //             ->map(function($group) {
    //                 return $group->values();
    //             })
    //             ->mapWithKeys(function($group, $tradeId) {
    //                 return [(string)$tradeId => $group];
    //             });


    //     return response()->json(['employees'=> $employees, 'efficiencyData' => $efficiencyData, 'rate' => $rate, 'tradeLevel' => $tradeLevel ]);
    // }


    public function getEmployees(Request $request)
    {
        $unitId   = $request->unit_id;
        $shift   = $request->shift;
        $lineId   = $request->line_id;
        $dates    = explode(',', $request->dates);
        $tableName = get_att_table($unitId);

        $existingAllocations = DB::table('hr_line_incentive')
            ->where('unit_id', $unitId)
            ->where('line_id', $lineId)
            ->whereIn('date', $dates)
            ->select(
                'trade_id',
                'date',
                'employees',
                'total_employees'
            )
            ->get();

        // $attendanceEmployees = DB::table("{$tableName} as att")
        //     ->join('hr_as_basic_info as emp', 'emp.as_id', '=', 'att.as_id')
        //     ->select(
        //         'emp.trade_id',
        //         'att.in_date as date',
        //         DB::raw('COUNT(emp.as_id) as total_employees'),
        //         DB::raw("JSON_ARRAYAGG(JSON_OBJECT('id', emp.as_id, 'name', emp.as_name)) as employees")
        //     )
        //     ->whereNotNull('emp.trade_id')
        //     ->where('night_flag', $shift)
        //     ->where('emp.as_unit_id', $unitId)
        //     ->where('att.line_id', $lineId)
        //     ->whereIn('att.in_date', $dates)
        //     ->groupBy('emp.trade_id', 'att.in_date')
        //     ->get();

        // $attendanceEmployees = DB::table("{$tableName} as att")
        //     ->join('hr_as_basic_info as emp', 'emp.as_id', '=', 'att.as_id')
        //     ->select(
        //         'emp.trade_id',
        //         'att.in_date as date',
        //         DB::raw('COUNT(emp.as_id) as total_employees'),
        //         DB::raw("JSON_ARRAYAGG(JSON_OBJECT('id', emp.as_id, 'name', emp.as_name)) as employees"),
        //         // DB::raw($shift == 1 ? "'Night'" : "'Day' as shift")
        //     )
        //     ->whereNotNull('emp.trade_id')
        //     // ->when($shift == 1, function($query) {
        //     //     $query->where('night_flag', 1);
        //     // }, function($query) {
        //     //     $query->where('night_flag', '!=', 1);
        //     // })
        //     // ->where('emp.as_unit_id', $unitId)
        //     ->where('att.line_id', $lineId)
        //     ->whereIn('att.in_date', $dates)
        //     ->groupBy('emp.trade_id', 'att.in_date')
        //     ->get();

        $attendanceEmployees = DB::table("{$tableName} as att")
            ->join('hr_as_basic_info as emp', 'emp.as_id', '=', 'att.as_id')
            ->select(
                'emp.trade_id',
                'att.in_date as date',
                DB::raw('COUNT(emp.as_id) as total_employees'),
                DB::raw("JSON_ARRAYAGG(JSON_OBJECT('id', emp.as_id, 'name', emp.as_name)) as employees")
            )
            ->whereNotNull('emp.trade_id')
            ->where('att.line_id', $lineId)
            ->whereIn('att.in_date', $dates)
            // Filter employees present on all selected dates
            ->whereIn('emp.as_id', function($query) use ($dates, $lineId, $tableName) {
                $query->select('emp.as_id')
                    ->from("{$tableName} as att_sub")
                    ->join('hr_as_basic_info as emp', 'emp.as_id', '=', 'att_sub.as_id')
                    ->where('att_sub.line_id', $lineId)
                    ->whereIn('att_sub.in_date', $dates)
                    ->groupBy('emp.as_id')
                    ->havingRaw('COUNT(DISTINCT att_sub.in_date) = ?', [count($dates)]);
            })
            ->groupBy('emp.trade_id', 'att.in_date')
            ->get();




        $finalEmployees = collect();

        $allocationMap = [];
        foreach ($existingAllocations as $alloc) {
            $key = $alloc->trade_id . '_' . $alloc->date;
            $allocationMap[$key] = $alloc;
        }

        foreach ($attendanceEmployees as $attendance) {
            $key = $attendance->trade_id . '_' . $attendance->date;

            if (isset($allocationMap[$key])) {
                $alloc = $allocationMap[$key];
                $finalEmployees->push((object)[
                    'trade_id' => $attendance->trade_id,
                    'date' => $attendance->date,
                    'total_employees' => $alloc->total_employees,
                    'employees' => $alloc->employees
                ]);
                unset($allocationMap[$key]);
            } else {
                $finalEmployees->push($attendance);
            }
        }

        foreach ($allocationMap as $alloc) {
            $finalEmployees->push((object)[
                'trade_id' => $alloc->trade_id,
                'date' => $alloc->date,
                'total_employees' => $alloc->total_employees,
                'employees' => $alloc->employees
            ]);
        }

        $finalEmployees = $finalEmployees->sortBy('date')->sortBy('trade_id')->values();

        $efficiencyData = DB::table('mbm_ie.day_efficiency_snap as snap')
            ->join('mbm_ie.day_efficiency_details as details', function($join) {
                $join->on('snap.id', '=', 'details.des_id');
            })
            ->select(
                DB::raw("CASE WHEN snap.shift_id = 1 THEN 'Day' WHEN snap.shift_id = 2 THEN 'Night' END as shift"),
                'snap.report_date',
                'snap.shift_id',
                'details.line_id',
                DB::raw('SUM(details.efficiency) as total_efficiency'),
                DB::raw('AVG(details.efficiency) as avg_efficiency'),
                DB::raw('GROUP_CONCAT(DISTINCT details.style_no ORDER BY details.style_no ASC SEPARATOR ",") as style_nos'),
                DB::raw('GROUP_CONCAT(DISTINCT details.buyer ORDER BY details.buyer ASC SEPARATOR ",") as buyers')
            )
            ->where('snap.unit_id', $unitId)
            ->where('details.line_id', $lineId)
            ->whereIn('snap.report_date', $dates)
            ->where('details.type', 1)
             ->when($shift == 1, function($query) {
                $query->where('snap.shift_id', 1);
            }, function($query) {
                $query->where('snap.shift_id', '!=', 1);
            })
            ->groupBy('snap.report_date', 'snap.shift_id', 'details.line_id')
            ->orderBy('snap.report_date')
            ->orderBy('details.line_id')
            ->get();


        // dd($efficiencyData, $dates, $lineId, $unitId, $shift);
        $sumAvg = $efficiencyData->sum(function($item) {
            return (float) $item->avg_efficiency;
        });

        $length = $efficiencyData->count();

        $rate = $length > 0 ? $sumAvg / $length : 0;

        $lineData = DB::table('hr_line')->where('hr_line_id', $lineId)->first();

        $tradeLevel = DB::table('hr_trade_eff_leave')
                ->where('status', 1)
                ->get()
                ->groupBy('trade_id')
                ->map(function($group) {
                    return $group->values();
                })
                ->mapWithKeys(function($group, $tradeId) {
                    return [(string)$tradeId => $group];
                });

        return response()->json([
            'employees'=> $finalEmployees,
            'efficiencyData' => $efficiencyData,
            'rate' => $rate,
            'operationType' => $lineData->opr_id,
            'tradeLevel' => $tradeLevel
        ]);
    }


    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        DB::beginTransaction();

        try {
            $allocations = $request->allocations;
            $savedCount = 0;
            $updatedCount = 0;

            foreach ($allocations as $allocationData) {
                $payload = [
                    'name' => $allocationData['name'],
                    'unit_id' => $allocationData['unit_id'],
                    'trade_id' => $allocationData['trade_id'],
                    'line_id' => $allocationData['line_id'],
                    'employees' => json_encode($allocationData['employees']),
                    'amount' => $allocationData['rate'] * $allocationData['total_employees'],
                    'date' => $allocationData['date'],
                    'total_employees' => $allocationData['total_employees'],
                    'rate' => $allocationData['rate'],
                    'remark' => $allocationData['remark'],
                    'buyers' => $allocationData['buyers'],
                    'style_nos' => $allocationData['style_nos'],
                ];

                $existing = EmployeeAllocation::where('unit_id', $allocationData['unit_id'])
                    ->where('trade_id', $allocationData['trade_id'])
                    ->where('line_id', $allocationData['line_id'])
                    ->where('date', $allocationData['date'])
                    ->first();

                if ($existing) {
                    $existing->update($payload);
                    $allocationId = $existing->id;
                    $updatedCount++;
                } else {
                    $newAllocation = EmployeeAllocation::create($payload);
                    $allocationId = $newAllocation->id;
                    $savedCount++;
                }

                if (!empty($allocationData['employees']) && is_array($allocationData['employees'])) {
                    foreach ($allocationData['employees'] as $emp) {
                        DB::table('hr_incentive_bonus')->updateOrInsert(
                            [
                                'as_id' => $emp['associate_id'] ?? $emp['id'],
                                'line_id' => $allocationData['line_id'],
                                'date' => $allocationData['date'],
                            ],
                            [
                                'amount' => $allocationData['rate'],
                                'hr_line_incentive_id' => $allocationId,
                                'updated_at' => now(),
                                'created_at' => now(),
                            ]
                        );
                    }
                }
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => "Allocation data saved successfully! New: {$savedCount}, Updated: {$updatedCount}",
                'data' => [
                    'saved' => $savedCount,
                    'updated' => $updatedCount
                ]
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }





    public function searchEmployees(Request $request)
    {
        $search = $request->search;

        if (!$search) {
            return response()->json([
                'success' => false,
                'message' => 'Search term required'
            ]);
        }

        try {
            $employees = DB::table('hr_as_basic_info as emp')
                // ->leftJoin('hr_unit as unit', 'emp.as_unit_id', '=', 'unit.hr_unit_id')
                // ->leftJoin('hr_line as line', 'emp.as_line_id', '=', 'line.hr_line_id')
                ->where(function($query) use ($search) {
                    $query->where('emp.as_id', 'LIKE', "%{$search}%")
                        ->orWhere('emp.as_name', 'LIKE', "%{$search}%");
                })
                ->where('emp.as_status', 1)
                ->select(
                    'emp.as_id as id',
                    'emp.as_name as name',
                )
                ->limit(20)
                ->get();

            return response()->json([
                'success' => true,
                'employees' => $employees
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
