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
use App\Models\Hr\HrLineIncentiveList;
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

    public function list(Request $request)
    {
        $query = DB::table('hr_line_incentive_list as li')
            ->join('hr_unit as u', 'u.hr_unit_id', '=', 'li.unit_id')
            ->join('hr_line as l', 'l.hr_line_id', '=', 'li.line_id')
            ->leftJoin('hr_line_incentive_list_stage_history as stage', 'stage.id', '=', 'li.stage_id')
            ->select(
                'li.*',
                'u.hr_unit_name as unit_name',
                'l.hr_line_name',
                'stage.is_hr_confirm',
                'stage.hr_confirm_comment',
                'stage.hr_confirm_date',
                'stage.is_audit_confirm',
                'stage.audit_confirm_comment',
                'stage.audit_confirm_date'
            );
        
        $query->where(function ($q) {
            $q->where('stage.is_hr_confirm', '!=', 'confirmed')
            ->orWhere('stage.is_audit_confirm', '!=', 'confirmed')
            ->orWhereNull('stage.is_hr_confirm')
            ->orWhereNull('stage.is_audit_confirm');
        });

        // Apply filters (all optional)
        if ($request->filled('unit_id')) {
            $query->where('li.unit_id', $request->unit_id);
        }

        // Add floor filter
        if ($request->filled('floor_id')) {
            $query->where('l.hr_line_floor_id', $request->floor_id);
        }

        if ($request->filled('line_id')) {
            $query->where('li.line_id', $request->line_id);
        }

        if ($request->filled('shift')) {
            $query->where('li.shift', $request->shift);
        }

        if ($request->filled('bill_date_from') && $request->filled('bill_date_to')) {
            $query->whereBetween('li.bill_date', [$request->bill_date_from, $request->bill_date_to]);
        } elseif ($request->filled('bill_date_from')) {
            $query->where('li.bill_date', '>=', $request->bill_date_from);
        } elseif ($request->filled('bill_date_to')) {
            $query->where('li.bill_date', '<=', $request->bill_date_to);
        }

        // Order by latest first
        $query->orderBy('li.id', 'desc');

        // Get per page value (default 20)
        $perPage = $request->get('per_page', 20);
        // Validate per page value
        $perPage = in_array($perPage, [20, 30, 50, 100]) ? $perPage : 20;

        // Paginate results
        $lists = $query->paginate($perPage)->withQueryString();

        $units = DB::table('hr_unit')->whereIn('hr_unit_id',[1,2,3,8])->get();

        // Get floors based on selected unit
        $floors = collect();
        if ($request->filled('unit_id')) {
            $floors = DB::table('hr_floor')
                ->where('hr_floor_unit_id', $request->unit_id)
                ->get();
        }
        
        // Get lines based on selected unit and floor
        $linesQuery = DB::table('hr_line')->whereIn('opr_id', [2,3]);
        
        if ($request->filled('unit_id')) {
            $linesQuery->where('hr_line_unit_id', $request->unit_id);
        }
        
        if ($request->filled('floor_id')) {
            $linesQuery->where('hr_line_floor_id', $request->floor_id);
        }
        
        $lines = $linesQuery->get();

        return view('hr.setup.employee-allocation.list', compact('lists', 'units', 'lines', 'floors'));
    }

    public function send(Request $request)
    {
        try {
            $id = $request->id;

            if (!$id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid ID.'
                ]);
            }

            DB::table('hr_line_incentive_list')
                ->where('id', $id)
                ->update([
                    'is_send' => 1,
                    'status' => 1,
                    'updated_at' => now()
                ]);

            return response()->json([
                'success' => true,
                'message' => 'Allocation sent successfully.'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }
    }

    public function hrApprovalList(Request $request)
    {
        $query = DB::table('hr_line_incentive_list as li')
            ->join('hr_unit as u', 'u.hr_unit_id', '=', 'li.unit_id')
            ->join('hr_line as l', 'l.hr_line_id', '=', 'li.line_id')
            ->leftJoin('hr_line_incentive_list_stage_history as stage', 'stage.id', '=', 'li.stage_id')
            ->select(
                'li.*',
                'u.hr_unit_name as unit_name',
                'l.hr_line_name',
                'stage.is_hr_confirm',
                'stage.hr_confirm_comment',
                'stage.hr_confirm_date',
                'stage.is_audit_confirm',
                'stage.audit_confirm_comment',
                'stage.audit_confirm_date'
            );

        $query->whereIn('li.status', [1, 2]);
        
    
        // $query->where(function ($q) {
        //     $q->where('stage.is_hr_confirm', '!=', 'confirmed')
        //     ->orWhere('stage.is_audit_confirm', '!=', 'confirmed')
        //     ->where('li.status', '=', 1)
        //     ->orWhereNull('stage.is_hr_confirm')
        //     ->orWhereNull('stage.is_audit_confirm');
        // });

        // Apply filters (all optional)
        if ($request->filled('unit_id')) {
            $query->where('li.unit_id', $request->unit_id);
        }

        // Add floor filter
        if ($request->filled('floor_id')) {
            $query->where('l.hr_line_floor_id', $request->floor_id);
        }

        if ($request->filled('line_id')) {
            $query->where('li.line_id', $request->line_id);
        }

        if ($request->filled('shift')) {
            $query->where('li.shift', $request->shift);
        }

        if ($request->filled('bill_date_from') && $request->filled('bill_date_to')) {
            $query->whereBetween('li.bill_date', [$request->bill_date_from, $request->bill_date_to]);
        } elseif ($request->filled('bill_date_from')) {
            $query->where('li.bill_date', '>=', $request->bill_date_from);
        } elseif ($request->filled('bill_date_to')) {
            $query->where('li.bill_date', '<=', $request->bill_date_to);
        }

        // Order by latest first
        $query->orderBy('li.id', 'desc');

        // Get per page value (default 20)
        $perPage = $request->get('per_page', 20);
        // Validate per page value
        $perPage = in_array($perPage, [20, 30, 50, 100]) ? $perPage : 20;

        // Paginate results
        $lists = $query->paginate($perPage)->withQueryString();

        $units = DB::table('hr_unit')->whereIn('hr_unit_id',[1,2,3,8])->get();

        // Get floors based on selected unit
        $floors = collect();
        if ($request->filled('unit_id')) {
            $floors = DB::table('hr_floor')
                ->where('hr_floor_unit_id', $request->unit_id)
                ->get();
        }
        
        // Get lines based on selected unit and floor
        $linesQuery = DB::table('hr_line')->whereIn('opr_id', [2,3]);
        
        if ($request->filled('unit_id')) {
            $linesQuery->where('hr_line_unit_id', $request->unit_id);
        }
        
        if ($request->filled('floor_id')) {
            $linesQuery->where('hr_line_floor_id', $request->floor_id);
        }
        
        $lines = $linesQuery->get();

        return view('hr.setup.employee-allocation.hr-approval-list', compact('lists', 'units', 'lines', 'floors'));
    }

    public function auditApprovalList(Request $request)
    {
        $query = DB::table('hr_line_incentive_list as li')
            ->join('hr_unit as u', 'u.hr_unit_id', '=', 'li.unit_id')
            ->join('hr_line as l', 'l.hr_line_id', '=', 'li.line_id')
            ->leftJoin('hr_line_incentive_list_stage_history as stage', 'stage.id', '=', 'li.stage_id')
            ->select(
                'li.*',
                'u.hr_unit_name as unit_name',
                'l.hr_line_name',
                'stage.is_hr_confirm',
                'stage.hr_confirm_comment',
                'stage.hr_confirm_date',
                'stage.is_audit_confirm',
                'stage.audit_confirm_comment',
                'stage.audit_confirm_date'
            );
        
        $query->where('li.status', '=', 2);
        
        // $query->where(function ($q) {
        //     $q->where('stage.is_hr_confirm', '!=', 'confirmed')
        //     ->orWhere('stage.is_audit_confirm', '!=', 'confirmed')
        //     ->orWhere('li.stage_id', '!=', null)
        //     ->orWhereNull('li.stage_id', '=', 1)
        //     ->orWhereNull('stage.is_hr_confirm')
        //     ->orWhereNull('stage.is_audit_confirm');
        // });

        // Apply filters (all optional)
        if ($request->filled('unit_id')) {
            $query->where('li.unit_id', $request->unit_id);
        }

        // Add floor filter
        if ($request->filled('floor_id')) {
            $query->where('l.hr_line_floor_id', $request->floor_id);
        }

        if ($request->filled('line_id')) {
            $query->where('li.line_id', $request->line_id);
        }

        if ($request->filled('shift')) {
            $query->where('li.shift', $request->shift);
        }

        if ($request->filled('bill_date_from') && $request->filled('bill_date_to')) {
            $query->whereBetween('li.bill_date', [$request->bill_date_from, $request->bill_date_to]);
        } elseif ($request->filled('bill_date_from')) {
            $query->where('li.bill_date', '>=', $request->bill_date_from);
        } elseif ($request->filled('bill_date_to')) {
            $query->where('li.bill_date', '<=', $request->bill_date_to);
        }

        // Order by latest first
        $query->orderBy('li.id', 'desc');

        // Get per page value (default 20)
        $perPage = $request->get('per_page', 20);
        // Validate per page value
        $perPage = in_array($perPage, [20, 30, 50, 100]) ? $perPage : 20;

        // Paginate results
        $lists = $query->paginate($perPage)->withQueryString();

        $units = DB::table('hr_unit')->whereIn('hr_unit_id',[1,2,3,8])->get();

        // Get floors based on selected unit
        $floors = collect();
        if ($request->filled('unit_id')) {
            $floors = DB::table('hr_floor')
                ->where('hr_floor_unit_id', $request->unit_id)
                ->get();
        }
        
        // Get lines based on selected unit and floor
        $linesQuery = DB::table('hr_line')->whereIn('opr_id', [2,3]);
        
        if ($request->filled('unit_id')) {
            $linesQuery->where('hr_line_unit_id', $request->unit_id);
        }
        
        if ($request->filled('floor_id')) {
            $linesQuery->where('hr_line_floor_id', $request->floor_id);
        }
        
        $lines = $linesQuery->get();

        return view('hr.setup.employee-allocation.audit-approval-list', compact('lists', 'units', 'lines', 'floors'));
    }

    public function approvedList(Request $request)
    {
        $query = DB::table('hr_line_incentive_list as li')
            ->join('hr_unit as u', 'u.hr_unit_id', '=', 'li.unit_id')
            ->join('hr_line as l', 'l.hr_line_id', '=', 'li.line_id')
            ->leftJoin('hr_line_incentive_list_stage_history as stage', 'stage.id', '=', 'li.stage_id')
            ->select(
                'li.*',
                'u.hr_unit_name as unit_name',
                'l.hr_line_name',
                'stage.is_hr_confirm',
                'stage.hr_confirm_comment',
                'stage.hr_confirm_date',
                'stage.is_audit_confirm',
                'stage.audit_confirm_comment',
                'stage.audit_confirm_date'
            );
        
        $query->where(function ($q) {
            $q->where('stage.is_hr_confirm', '=', 'confirmed')
            ->Where('stage.is_audit_confirm', '=', 'confirmed')
            ->Where('li.status', '=', 3);
        });

        // Apply filters (all optional)
        if ($request->filled('unit_id')) {
            $query->where('li.unit_id', $request->unit_id);
        }

        // Add floor filter
        if ($request->filled('floor_id')) {
            $query->where('l.hr_line_floor_id', $request->floor_id);
        }

        if ($request->filled('line_id')) {
            $query->where('li.line_id', $request->line_id);
        }

        if ($request->filled('shift')) {
            $query->where('li.shift', $request->shift);
        }

        if ($request->filled('bill_date_from') && $request->filled('bill_date_to')) {
            $query->whereBetween('li.bill_date', [$request->bill_date_from, $request->bill_date_to]);
        } elseif ($request->filled('bill_date_from')) {
            $query->where('li.bill_date', '>=', $request->bill_date_from);
        } elseif ($request->filled('bill_date_to')) {
            $query->where('li.bill_date', '<=', $request->bill_date_to);
        }

        // Order by latest first
        $query->orderBy('li.id', 'desc');

        // Get per page value (default 20)
        $perPage = $request->get('per_page', 20);
        // Validate per page value
        $perPage = in_array($perPage, [20, 30, 50, 100]) ? $perPage : 20;

        // Paginate results
        $lists = $query->paginate($perPage)->withQueryString();

        $units = DB::table('hr_unit')->whereIn('hr_unit_id',[1,2,3,8])->get();
        
        // Get floors based on selected unit
        $floors = collect();
        if ($request->filled('unit_id')) {
            $floors = DB::table('hr_floor')
                ->where('hr_floor_unit_id', $request->unit_id)
                ->get();
        }
        
        // Get lines based on selected unit and floor
        $linesQuery = DB::table('hr_line')->whereIn('opr_id', [2,3]);
        
        if ($request->filled('unit_id')) {
            $linesQuery->where('hr_line_unit_id', $request->unit_id);
        }
        
        if ($request->filled('floor_id')) {
            $linesQuery->where('hr_line_floor_id', $request->floor_id);
        }
        
        $lines = $linesQuery->get();

        return view('hr.setup.employee-allocation.approved-list', compact('lists', 'units', 'lines'));
    }
    public function getLine(Request $request)
    {
        $unitId     = $request->unit_id;
        $floorId    = $request->floor_id;

        $query = DB::table('hr_line')
            ->select('hr_line_id as id', 'hr_line_name as name')
            ->whereIn('opr_id', [2, 3]);

        if ($unitId) {
            $query->where('hr_line_unit_id', $unitId);
        }

        // Add floor filter if floor_id is provided
        if ($floorId) {
            $query->where('hr_line_floor_id', $floorId);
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

    private function validateDateConflicts($unitId, $lineId, $shift, $dates)
    {
        $existingDateRanges = DB::table('hr_line_incentive_list')
        ->where('unit_id', $unitId)
        ->where('line_id', $lineId)
        ->where('shift', $shift)
        ->select('dates')
        ->get();

        foreach ($existingDateRanges as $range) {
            $rangeDates = array_map('trim', explode(',', $range->dates));

            $matchedDates = array_intersect($dates, $rangeDates);

            // CASE 1: No overlap → check next
            if (empty($matchedDates)) {
                continue;
            }

            // CASE 2: Exact match → allow
            if (count($matchedDates) === count($dates) && count($dates) === count($rangeDates)) {
                return ['allowed' => true, 'conflicts' => []];
            }

            // CASE 3: Any overlap but not exact → block
            return [
                'allowed' => false,
                'conflicts' => $matchedDates
            ];
        }

        // No overlap with any row
        return ['allowed' => true, 'conflicts' => []];
    }


    public function getEmployees(Request $request)
    {
        $unitId   = $request->unit_id;
        $shift    = $request->shift;
        $lineId   = $request->line_id;
        $dates    = explode(',', $request->dates);
        $tableName = get_att_table($unitId);

        // Validate date conflicts
        $validation = $this->validateDateConflicts($unitId, $lineId, $shift, $dates);
        
        if (!$validation['allowed']) {
            return response()->json([
                'success' => false,
                'message' => 'Some dates already have allocations in other date ranges.',
                'conflicting_dates' => array_values($validation['conflicts']),
                'status' => 'conflict'
            ], 409);
        }

        // dd($shift);
        $night_flag = $shift == 2 ? 1 : 0;

        // Get existing allocations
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

        // dd($existingAllocations);
 
        // Get attendance-based employees with associate_id included
        $presentEmployeesSubQuery = DB::table('hr_attendance_ceil as att_sub')
            ->select('att_sub.as_id')
            ->where('att_sub.line_id', $lineId)
            ->where('att_sub.night_flag', $night_flag)
            ->whereIn('att_sub.in_date', $dates)
            ->groupBy('att_sub.as_id')
            ->havingRaw('COUNT(DISTINCT att_sub.in_date) = ?', [count($dates)]);
        $attendanceEmployees = DB::table('hr_attendance_ceil as att')
            ->join('hr_as_basic_info as emp', 'emp.as_id', '=', 'att.as_id')
            ->leftjoin('hr_designation as hd', 'hd.hr_designation_id', '=', 'emp.as_designation_id')
            ->joinSub($presentEmployeesSubQuery, 'present_emp', function ($join) {
                $join->on('present_emp.as_id', '=', 'emp.as_id');
            })
            ->select(
                'emp.trade_id','att.in_date as date',
                DB::raw('COUNT(DISTINCT emp.as_id) as total_employees'),
                DB::raw("JSON_ARRAYAGG(DISTINCT JSON_OBJECT(
                    'id', emp.as_id,
                    'associate_id', emp.associate_id,
                    'name', emp.as_name, 'designation', hd.hr_designation_name
                )) as employees")
            )
            ->whereNotNull('emp.trade_id')
            ->where('att.line_id', $lineId)
            ->where('att.night_flag', $night_flag)
            ->whereIn('att.in_date', $dates)
            ->groupBy('emp.trade_id', 'att.in_date')
            ->get();
        // dd($attendanceEmployees);
        // $attendanceEmployees = DB::table("{$tableName} as att")
        //     ->join('hr_as_basic_info as emp', 'emp.as_id', '=', 'att.as_id')
        //     ->select(
        //         'emp.trade_id',
        //         'att.in_date as date',
        //         DB::raw('COUNT(emp.as_id) as total_employees'),
        //         DB::raw("JSON_ARRAYAGG(JSON_OBJECT(
        //             'id', emp.as_id,
        //             'associate_id', emp.associate_id,
        //             'name', emp.as_name
        //         )) as employees")
        //     )
        //     ->whereNotNull('emp.trade_id')
        //     ->where('att.line_id', $lineId)
        //     ->whereIn('att.in_date', $dates)
        //     // Include only employees present on all selected dates
        //     ->whereIn('emp.as_id', function($query) use ($dates, $lineId, $tableName) {
        //         $query->select('emp.as_id')
        //             ->from("{$tableName} as att_sub")
        //             ->join('hr_as_basic_info as emp', 'emp.as_id', '=', 'att_sub.as_id')
        //             ->where('att_sub.line_id', $lineId)
        //             ->whereIn('att_sub.in_date', $dates)
        //             ->groupBy('emp.as_id')
        //             ->havingRaw('COUNT(DISTINCT att_sub.in_date) = ?', [count($dates)]);
        //     })
        //     ->groupBy('emp.trade_id', 'att.in_date')
        //     ->get();

        // Merge attendance and existing allocations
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
        $lineData = DB::table('hr_line')->where('hr_line_id', $lineId)->first();
        // Efficiency data
        // dd($lineData->opr_id);
        $efficiencyData = collect([]);
        if($lineData->opr_id == 2)
        {
            $efficiencyData = DB::table('mbm_ie.day_efficiency_snap as snap')
            ->join('mbm_ie.day_efficiency_details as details', function($join) {
                $join->on('snap.id', '=', 'details.des_id');
            })
            ->select(
                DB::raw("CASE WHEN snap.shift_id = 1 THEN 'Day' WHEN snap.shift_id = 2 THEN 'Night' END as shift"),
                'snap.report_date',
                'snap.shift_id',
                'details.line_id',
                DB::raw('SUM(details.line_efficiency) as total_efficiency'),
                DB::raw('AVG(details.line_efficiency) as avg_efficiency'),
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
            ->get()->map(function($q){
                $q->style_nos = explode(',',$q->style_nos);
                $q->buyers = explode(',',$q->buyers);
                return $q;
            })->values();

        }elseif ($lineData->opr_id == 3) {
            // dd('here');
            // $efficiencyData = DB::table("pythondb.ie_finish_eff_report_finishingefficiency")
            // ->selectRaw("line_id,date as report_date,buyer,style,achieved_eff as avg_efficiency")
            // ->where('unit_id', $unitId)
            // ->where('line_id', $lineId)
            // ->whereIn('date', $dates)
            // ->groupBy('line_id','date')
            // ->get()->map(function($q){
            //     $q->buyers = json_decode(str_replace("'", '"', $q->buyer), true);
            //     $q->style_nos = json_decode(str_replace("'", '"', $q->style), true);
            //     return $q;
            // })->values();

            $efficiencyData = DB::table("pythondb.ie_finish_eff_report_finishingefficiency")
            ->select(
                DB::raw("CASE WHEN shift = 1 THEN 'Day' WHEN shift = 2 THEN 'Night' END as shift"),
                'date as report_date',
                'shift as shift_id',
                'line_id',
                'buyer',
                'style',
                DB::raw('SUM(achieved_eff) as total_efficiency'),
                DB::raw('AVG(achieved_eff) as avg_efficiency'),
                DB::raw("GROUP_CONCAT(DISTINCT style ORDER BY style ASC SEPARATOR ',') as style_nos"),
                DB::raw("GROUP_CONCAT(DISTINCT buyer ORDER BY buyer ASC SEPARATOR ',') as buyers")
            )
            ->where('unit_id', $unitId)
            ->where('line_id', $lineId)
            ->whereIn('date', $dates)
            ->when($shift == 1, function($query){
                $query->where('shift', 1);
            }, function($query){
                $query->where('shift', '!=', 1);
            })
            ->groupBy('date','shift','line_id')
            ->orderBy('date')
            ->get()
            ->map(function($q){

                $q->buyers = json_decode(str_replace("'", '"', $q->buyer), true);
                $q->style_nos = json_decode(str_replace("'", '"', $q->style), true);
                return $q;
            })
            ->values();
        }

        // dd($efficiencyData);
        
        // dd($efficiencyData);
        // $sumAvg = $efficiencyData->sum(fn($item) => (float) $item->avg_efficiency);
        // $length = $efficiencyData->count();
        // $rate = $length > 0 ? $sumAvg / $length : 0;
        $rate = number_format($efficiencyData->min('avg_efficiency'),2,'.','');

        // $rate = number_format($efficiencyData->avg('avg_efficiency'), 2, '.', '');
        // dd($rate);        

        $tradeLevel = DB::table('hr_trade_eff_leave')
            ->where('status', 1)
            ->get()
            ->groupBy('trade_id')
            ->map(fn($group) => $group->values())
            ->mapWithKeys(fn($group, $tradeId) => [(string)$tradeId => $group]);

        // dd($tradeLevel);

        return response()->json([
            'employees' => $finalEmployees,
            'efficiencyData' => $efficiencyData,
            'rate' => $rate,
            'operationType' => $lineData->opr_id ?? null,
            'tradeLevel' => $tradeLevel,
            'styles' => implode(', ',$efficiencyData->pluck('style_nos')->flatten()->unique()->values()->all()),
            'buyers' => implode(', ',$efficiencyData->pluck('buyers')->flatten()->unique()->values()->all())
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

            $efficiencyData = $request->efficiency ?? [];
            $dates = $request->dates ?? [];

            $bill_date = $request->bill_date;
            $half = $request->half;
            $half_date = $request->half_date;

            // Calculate average efficiency
            $totalEfficiency = array_sum(array_column($efficiencyData, 'avg_efficiency'));
            $effCount = count($efficiencyData);
            $avgEfficiency = $effCount > 0 ? $totalEfficiency / $effCount : 0;

            // Convert data formats
            $datesText = is_array($dates) ? implode(',', $dates) : $dates;
            $buyers = collect($allocations)
                ->pluck('buyers')
                ->filter()
                ->unique()
                ->values()
                ->implode(',');
            $style_nos = collect($allocations)
                ->pluck('style_nos')
                ->filter()
                ->unique()
                ->values()
                ->implode(',');
            $payloadForMaster = [
                'unit_id' => $allocations[0]['unit_id'],
                'line_id' => $allocations[0]['line_id'],
                'total_employee' => 0,
                'total_days' => 3,
                'rate' => 0,
                // 'buyers' => $allocations[0]['buyers'],
                // 'style_nos' => $allocations[0]['style_nos'],
                'buyers' => $buyers,
                'style_nos' => $style_nos,
                'bill_date' => $bill_date,
                'half' => $half,
                'half_date' => $half_date,
                'created_by' => auth()->id() ?? 1,
                'updated_at' => now(),
                'efficiency_info' => json_encode($efficiencyData),
                'avg_efficiency' => $avgEfficiency,
                // 'bill_date' => $request['bill_date'],
                'shift' => $request['shift'],
                'dates' => $datesText
            ];

            // dd($payloadForMaster);

            $existing = DB::table('hr_line_incentive_list')
                ->where('line_id', $payloadForMaster['line_id'])
                ->where('bill_date', $payloadForMaster['bill_date'])
                ->where('shift', $payloadForMaster['shift'])
                ->where('dates', $payloadForMaster['dates'])
                ->first();

            if ($existing) {
                $listId = $existing->id;
                DB::table('hr_line_incentive_list')
                    ->where('id', $existing->id)
                    ->update($payloadForMaster);
            } else {
                $payloadForMaster['created_at'] = now();
                $listId = DB::table('hr_line_incentive_list')->insertGetId($payloadForMaster);
            }


            $totalAmount = 0;
            $totalEmployees = 0;
            $totalRates = 0;
            foreach ($allocations as $allocationData) {
                $amount = ($allocationData['rate'] * $allocationData['total_employees']);
                $totalAmount += $amount;
                
                $totalEmployees += $allocationData['total_employees'];
                $totalRates += $allocationData['rate'];

                $payload = [
                    'name' => $allocationData['name'],
                    'unit_id' => $allocationData['unit_id'],
                    'trade_id' => $allocationData['trade_id'],
                    'line_id' => $allocationData['line_id'],
                    'employees' => json_encode($allocationData['employees']),
                    'amount' => $amount,
                    'date' => $allocationData['date'],
                    'total_employees' => $allocationData['total_employees'],
                    'rate' => $allocationData['rate'],
                    'remark' => $allocationData['remark'],
                    'buyers' => $buyers,
                    'style_nos' => $style_nos,
                    'hr_line_incentive_list_id' => $listId,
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

                        $check = null;

                        // If emp is not proper array or id missing, fetch from DB
                        if (!is_array($emp) || !isset($emp['id'])) {
                            $check = DB::table('hr_as_basic_info')
                                ->where('associate_id', $emp['associate_id'])
                                ->first();
                        }

                        DB::table('hr_incentive_bonus')->updateOrInsert(
                            [
                                'as_id' => $emp['id'] ?? $check->as_id,
                                'line_id' => (int) $allocationData['line_id'],
                                'date' => $allocationData['date'],
                                'hr_line_incentive_id' => $allocationId,
                            ],
                            [
                                'amount' => $allocationData['rate'],
                                'updated_at' => now(),
                                'created_at' => now(),
                            ]
                        );
                    }
                }
            }

            $totalEmployee = $totalEmployees / 3;
            $totalRate = $totalRates / 3;

            DB::table('hr_line_incentive_list')->where('id', $listId)->update(['total_amount'=> $totalAmount]);
            DB::table('hr_line_incentive_list')->where('id', $listId)->update(['total_employee'=> $totalEmployee]);
            DB::table('hr_line_incentive_list')->where('id', $listId)->update(['rate'=> $totalRate]);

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
                ->leftjoin('hr_designation as hd', 'hd.hr_designation_id', '=', 'emp.as_designation_id')
                ->where(function($query) use ($search) {
                    $query->where('emp.as_id', 'LIKE', "%{$search}%")
                        ->orWhere('emp.associate_id', 'LIKE', "%{$search}%")
                        ->orWhere('emp.as_name', 'LIKE', "%{$search}%");
                })
                // ->where('emp.as_status', 1)
                ->select(
                    'emp.as_id as id',
                    'emp.as_name as name',
                    'emp.associate_id',
                    'hd.hr_designation_name as designation'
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

    public function checkAttendance(Request $request)
    {
        try {
            $empId = $request->emp_id;
            $dates = $request->dates;

            // Step 1: Get as_id from hr_basic_info
            $employee = DB::table('hr_as_basic_info')
                ->where('associate_id', $empId)
                ->select('as_id')
                ->first();

            if (!$employee) {
                return response()->json([
                    'success' => false,
                    'message' => 'Employee not found'
                ]);
            }

            $asId = $employee->as_id;

            $absentDates = [];
            $presentDates = [];

            foreach ($dates as $date) {

                // Step 2: Check attendance using as_id
                $attendance = DB::table('hr_attendance_ceil')
                    ->where('as_id', $asId)
                    ->whereDate('in_date', $date)
                    ->first();

                if (!$attendance) {
                    $absentDates[] = $date;
                } else {
                    $presentDates[] = $date;
                }
            }

            if (count($absentDates) > 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'Employee absent on some dates',
                    'absent_dates' => $absentDates,
                    'present_dates' => $presentDates
                ]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Employee present on all dates',
                'present_dates' => $presentDates
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error checking attendance: ' . $e->getMessage()
            ], 500);
        }
    }
    public function checkTrade(Request $request)
    {
        try {
            $empId = $request->emp_id;
            $tradeId = $request->trade_id;

            // dd($empId);
            
            // Get employee's trade from your employee table
            $employee = DB::table('hr_as_basic_info')
                ->where('associate_id', $empId)
                ->first();
            
            if (!$employee) {
                return response()->json([
                    'success' => false,
                    'message' => 'Employee not found'
                ]);
            }
            
            // Check if employee's trade matches
            if ($employee->trade_id != $tradeId) {
                // dd("HI");
                // Get trade names for better error message
                $empTrade = DB::table('hr_trade')->where('id', $employee->trade_id)->value('name');
                $selectedTrade = DB::table('hr_trade')->where('id', $tradeId)->value('name');
                
                return response()->json([
                    'success' => false,
                    'message' => "Employee trade ({$empTrade}) does not match selected trade ({$selectedTrade})"
                ]);
            }
            
            return response()->json([
                'success' => true,
                'message' => 'Trade matches'
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error checking trade: ' . $e->getMessage()
            ], 500);
        }
    }


    public function view($id)
    {
        try {
            // Get main incentive data
            $incentiveData = DB::table('hr_line_incentive_list as li')
                ->join('hr_unit as u', 'u.hr_unit_id', '=', 'li.unit_id')
                ->leftJoin('hr_line as l', 'l.hr_line_id', '=', 'li.line_id')
                ->leftJoin('users as us', 'us.id', '=', 'li.created_by')
                ->select(
                    'li.*',
                    'u.hr_unit_name as unit_name',
                    'l.*',
                    'us.name as received_by'
                )
                ->where('li.id', $id)
                ->first();

            if (!$incentiveData) {
                abort(404, 'Incentive record not found');
            }

            // Parse the dates from the incentive data
            $dates = [];
            if ($incentiveData->dates) {
                $dates = explode(',', $incentiveData->dates);
            }

            $tradeData = DB::table('hr_line_incentive as lid')
                ->where('lid.hr_line_incentive_list_id', $id)
                ->where('lid.amount', '>', 0)
                ->join('hr_unit as u', 'u.hr_unit_id', '=', 'lid.unit_id')
                ->groupBy('lid.name')
                ->orderBy('trade_id')
                ->get();

            return view('hr.setup.employee-allocation.view', compact('incentiveData', 'tradeData', 'dates'));
        } catch (\Exception $e) {
            abort(404, 'Incentive record not found: ' . $e->getMessage());
        }
    }

    public function sheet($id)
    {
        try {
            // Get main incentive data
            $hr_line_incentive = DB::table('hr_line_incentive as hli')
                ->select('hli.*')
                ->where('hli.hr_line_incentive_list_id', $id)
                ->get();
            
            $incentiveData = DB::table('hr_line_incentive_list as li')
                ->join('hr_unit as u', 'u.hr_unit_id', '=', 'li.unit_id')
                ->leftJoin('hr_line as l', 'l.hr_line_id', '=', 'li.line_id')
                ->select(
                    'li.*',
                    'u.hr_unit_name as unit_name',
                    'l.*'
                )
                ->where('li.id', $id)
                ->first();

            // dd($incentiveData);

            $shift = $incentiveData->shift;

            // Extract IDs
            $lineIncentiveIds = $hr_line_incentive->pluck('id')->toArray();
            $lineIncentiveLines = $hr_line_incentive->pluck('line_id')->toArray();

            $lineId = $lineIncentiveLines[0];
            $unitId = $hr_line_incentive[0]->unit_id;
            
            // Get all dates from all records and make them unique
            $allDates = [];
            foreach ($hr_line_incentive as $record) {
                if (!empty($record->date)) {
                    // Split the dates string if it contains commas
                    $recordDates = explode(',', $record->date);
                    foreach ($recordDates as $date) {
                        // Clean each date (remove quotes and trim)
                        $cleanDate = trim($date, '"\' ');
                        if (!empty($cleanDate)) {
                            $allDates[] = $cleanDate;
                        }
                    }
                }
            }

            // dd($allDates);
            
            // Get unique dates and re-index
            $dates = array_values(array_unique($allDates));
            
            // Sort dates if needed
            sort($dates);

            // Group by as_id and sum amount
            $hr_incentive_bonus = DB::table('hr_incentive_bonus as hib')
                ->select(
                    'hib.as_id',
                    'hbi.as_name',
                    'hbi.associate_id',
                    'hd.hr_designation_name',
                    DB::raw('SUM(hib.amount) as total_amount'),
                    DB::raw('COUNT(*) as total_days')
                )
                ->leftJoin('hr_as_basic_info as hbi', 'hib.as_id', '=', 'hbi.as_id')
                ->leftJoin('hr_designation as hd', 'hbi.as_designation_id', '=', 'hd.hr_designation_id')
                ->whereIn('hib.hr_line_incentive_id', $lineIncentiveIds)
                ->groupBy('hib.as_id', 'hbi.as_name', 'hbi.associate_id')
                ->get();
            
            $lineData = DB::table('hr_line')
                ->where('hr_line_id', $lineId)
                ->first();

            // dd($lineData);

            // Initialize efficiency data collection
            $efficiencyData = collect([]);

            // Get efficiency data based on opr_id - USING ORIGINAL QUERIES
            if ($lineData && $lineData->opr_id == 2) {
                $efficiencyData = DB::table('mbm_ie.day_efficiency_snap as snap')
                    ->join('mbm_ie.day_efficiency_details as details', function($join) {
                        $join->on('snap.id', '=', 'details.des_id');
                    })
                    ->select(
                        DB::raw("CASE WHEN snap.shift_id = 1 THEN 'Day' WHEN snap.shift_id = 2 THEN 'Night' END as shift"),
                        'snap.report_date',
                        'snap.shift_id',
                        'details.line_id',
                        DB::raw('SUM(details.line_efficiency) as total_efficiency'),
                        DB::raw('AVG(details.line_efficiency) as avg_efficiency'),
                        DB::raw('GROUP_CONCAT(DISTINCT details.style_no ORDER BY details.style_no ASC SEPARATOR ",") as style_nos'),
                        DB::raw('GROUP_CONCAT(DISTINCT details.buyer ORDER BY details.buyer ASC SEPARATOR ",") as buyers')
                    )
                    ->where('snap.unit_id', $unitId)
                    ->where('details.line_id', $lineId)
                    ->whereIn('snap.report_date', $dates)
                    ->where('details.type', 1)
                    ->groupBy('snap.report_date', 'snap.shift_id', 'details.line_id')
                    ->orderBy('snap.report_date')
                    ->orderBy('details.line_id')
                    ->get()
                    ->map(function($q) {
                        $q->style_nos = explode(',', $q->style_nos);
                        $q->buyers = explode(',', $q->buyers);
                        return $q;
                    })
                    ->values();
                // dd($efficiencyData);

            } elseif ($lineData && $lineData->opr_id == 3) {
                // $efficiencyData = DB::table("pythondb.ie_finish_eff_report_finishingefficiency")
                //     ->selectRaw("line_id, date as report_date, buyer, style, achieved_eff as avg_efficiency")
                //     ->where('unit_id', $unitId)
                //     ->where('line_id', $lineId)
                //     ->whereIn('date', $dates)
                //     ->groupBy('line_id', 'date')
                //     ->get()
                //     ->map(function($q) {
                //         $q->buyers = json_decode(str_replace("'", '"', $q->buyer), true);
                //         $q->style_nos = json_decode(str_replace("'", '"', $q->style), true);
                //         unset($q->buyer, $q->style);
                //         return $q;
                //     })
                //     ->values();
                $efficiencyData = DB::table("pythondb.ie_finish_eff_report_finishingefficiency")
                ->select(
                    DB::raw("CASE WHEN shift = 1 THEN 'Day' WHEN shift = 2 THEN 'Night' END as shift"),
                    'date as report_date',
                    'shift as shift_id',
                    'line_id',
                    DB::raw('SUM(achieved_eff) as total_efficiency'),
                    DB::raw('AVG(achieved_eff) as avg_efficiency'),
                    DB::raw("GROUP_CONCAT(DISTINCT style ORDER BY style ASC SEPARATOR ',') as style_nos"),
                    DB::raw("GROUP_CONCAT(DISTINCT buyer ORDER BY buyer ASC SEPARATOR ',') as buyers")
                )
                ->where('unit_id', $unitId)
                ->where('line_id', $lineId)
                ->whereIn('date', $dates)
                ->groupBy('date','shift','line_id')
                ->orderBy('date')
                ->when($shift == 1, function($query){
                $query->where('shift', 1);
                }, function($query){
                    $query->where('shift', '!=', 1);
                })
                ->get()
                ->map(function($q){

                    $q->buyers = $q->buyers ? explode(',', $q->buyers) : [];
                    $q->style_nos = $q->style_nos ? explode(',', $q->style_nos) : [];

                    return $q;
                })
                ->values();
            }

            // dd($efficiencyData);

            // Format the data for the view - since we don't have per-person efficiency,
            // we'll just pass the original data
            $formattedData = $hr_incentive_bonus->map(function($item) {
                return [
                    'as_id' => $item->as_id,
                    'as_name' => $item->as_name,
                    'associate_id' => $item->associate_id,
                    'designation_name' => $item->hr_designation_name,
                    'total_amount' => number_format($item->total_amount, 2),
                    'total_days' => $item->total_days
                ];
            });

            // dd($formattedData, $efficiencyData, $dates, $lineData);

            return view('hr.payroll.incentive.incentive-sheet', compact('formattedData', 'efficiencyData', 'dates', 'lineData', 'incentiveData'));
            
        } catch (\Exception $e) {
            abort(404, 'Incentive record not found: ' . $e->getMessage());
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
        // Get the main allocation list
        $allocationList = HrLineIncentiveList::with(['unit', 'line'])
            ->where('id', $id)
            ->first();
        
        if (!$allocationList) {
            abort(404, 'Allocation not found');
        }

        // dd($allocationList);
        
        return view('hr.setup.employee-allocation.edit', compact('allocationList'));
    }
    
    public function getAllocationDetails(Request $request)
    {
        try {
            $allocationListId = $request->allocation_list_id;
            
            // Get the allocation list
            $allocationList = HrLineIncentiveList::find($allocationListId);
            
            if (!$allocationList) {
                return response()->json([
                    'success' => false,
                    'message' => 'Allocation list not found'
                ]);
            }
            
            // Get dates
            $dates = explode(',', $allocationList->dates);
            
            // Get all trades for this unit
            $trades = DB::table('hr_trade')
                ->select('id', 'name')
                ->where('status', 1)
                ->orderBy('serial', 'asc')
                ->get();
            
            // Get allocations for this list
            $allocations = EmployeeAllocation::where('hr_line_incentive_list_id', $allocationListId)
                ->get();
            
            // Build employee details
            $employeeDetails = [];
            foreach ($allocations as $allocation) {
                $tradeId = $allocation->trade_id;
                $date = $allocation->date;
                
                if (!isset($employeeDetails[$tradeId])) {
                    $employeeDetails[$tradeId] = [];
                }
                
                $employees = json_decode($allocation->employees, true) ?: [];
                $employeeDetails[$tradeId][$date] = $employees;
            }

            // dd($employeeDetails);
            
            return response()->json([
                'success' => true,
                'allocationList' => $allocationList,
                'dates' => $dates,
                'trades' => $trades,
                'allocations' => $allocations,
                'employeeDetails' => $employeeDetails
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request)
    {
        DB::beginTransaction();
        
        try {
            $allocationListId = $request->allocation_list_id;
            $allocations = $request->allocations;
            $unitId = $request->unit_id;
            $lineId = $request->line_id;
            $updatedCount = 0;
            $savedCount = 0;
            
            $dates = $request->dates ?? [];
            $bill_date = $request->bill_date;
            $shift = $request->shift ?? 1;
            $efficiencyData = $request->efficiency ?? [];
            
            $datesText = is_array($dates) ? implode(',', $dates) : $dates;
            
            // Handle efficiency data properly
            $efficiencyInfo = null;
            $avgEfficiency = 0;
            
            // Check if efficiencyData is not empty
            if (!empty($efficiencyData)) {
                // If efficiencyData is a string (JSON), decode it
                if (is_string($efficiencyData)) {
                    $efficiencyData = json_decode($efficiencyData, true);
                }
                
                // If it's an array/collection after decoding
                if (is_array($efficiencyData) || is_object($efficiencyData)) {
                    $efficiencyData = collect($efficiencyData);
                    
                    // Calculate average efficiency
                    $totalEfficiency = $efficiencyData->sum('avg_efficiency');
                    $effCount = $efficiencyData->count();
                    $avgEfficiency = $effCount > 0 ? $totalEfficiency / $effCount : 0;
                    
                    // Encode for storage
                    $efficiencyInfo = json_encode($efficiencyData);
                }
            }
            
            // If efficiencyData is empty, try to get from existing record
            if (empty($efficiencyInfo)) {
                $existingList = DB::table('hr_line_incentive_list')
                    ->where('id', $allocationListId)
                    ->first();
                
                if ($existingList) {
                    $efficiencyInfo = $existingList->efficiency_info;
                    $avgEfficiency = $existingList->avg_efficiency;
                }
            }
            
            // Get buyers and styles from allocations
            $buyers = collect($allocations)
                ->pluck('buyers')
                ->filter()
                ->unique()
                ->values()
                ->implode(',');
            $style_nos = collect($allocations)
                ->pluck('style_nos')
                ->filter()
                ->unique()
                ->values()
                ->implode(',');
            
            // Update or create the main list record
            $listData = [
                'unit_id' => $unitId,
                'line_id' => $lineId,
                'buyers' => $buyers,
                'style_nos' => $style_nos,
                'bill_date' => $bill_date,
                'shift' => $shift,
                'dates' => $datesText,
                'efficiency_info' => $efficiencyInfo,
                'avg_efficiency' => $avgEfficiency,
                'updated_at' => now(),
            ];
            
            $existingList = DB::table('hr_line_incentive_list')
                ->where('id', $allocationListId)
                ->first();
            
            if ($existingList) {
                DB::table('hr_line_incentive_list')
                    ->where('id', $allocationListId)
                    ->update($listData);
            } else {
                $listData['created_at'] = now();
                $listData['created_by'] = auth()->id() ?? 1;
                $allocationListId = DB::table('hr_line_incentive_list')->insertGetId($listData);
            }
            
            // First, get all existing allocations for this list
            $existingAllocations = EmployeeAllocation::where('hr_line_incentive_list_id', $allocationListId)
                ->get()
                ->keyBy(function ($item) {
                    return $item->trade_id . '_' . $item->date;
                });
            
            // Track which combinations we've processed
            $processedKeys = [];
            
            $totalAmount = 0;
            $totalEmployees = 0;
            $totalRates = 0;
            
            foreach ($allocations as $allocationData) {
                $key = $allocationData['trade_id'] . '_' . $allocationData['date'];
                $processedKeys[] = $key;
                
                $amount = ($allocationData['rate'] * $allocationData['total_employees']);
                $totalAmount += $amount;
                $totalEmployees += $allocationData['total_employees'];
                $totalRates += $allocationData['rate'];
                
                $payload = [
                    'name' => $allocationData['name'],
                    'unit_id' => $unitId,
                    'trade_id' => $allocationData['trade_id'],
                    'line_id' => $lineId,
                    'employees' => json_encode($allocationData['employees']),
                    'amount' => $amount,
                    'date' => $allocationData['date'],
                    'total_employees' => $allocationData['total_employees'],
                    'rate' => $allocationData['rate'],
                    'remark' => $allocationData['remark'] ?? null,
                    'buyers' => $buyers,
                    'style_nos' => $style_nos,
                    'hr_line_incentive_list_id' => $allocationListId,
                    'updated_at' => now(),
                ];
                
                if (isset($existingAllocations[$key])) {
                    // Update existing allocation
                    $existingAllocations[$key]->update($payload);
                    $allocationId = $existingAllocations[$key]->id;
                    $updatedCount++;
                } else {
                    // Create new allocation
                    $payload['created_at'] = now();
                    $newAllocation = EmployeeAllocation::create($payload);
                    $allocationId = $newAllocation->id;
                    $savedCount++;
                }
                
                // Update incentive bonus records
                if (!empty($allocationData['employees']) && is_array($allocationData['employees'])) {
                    // First, delete existing records for this date and line and allocation
                    DB::table('hr_incentive_bonus')
                        ->where('line_id', $lineId)
                        ->where('date', $allocationData['date'])
                        ->where('hr_line_incentive_id', $allocationId)
                        ->delete();
                    
                    // Insert new records
                    foreach ($allocationData['employees'] as $emp) {

                        $employee = DB::table('hr_as_basic_info')
                                ->where('associate_id', $emp['associate_id'])
                                ->first();

                        DB::table('hr_incentive_bonus')->updateOrInsert([
                                    'as_id' => $employee->as_id,
                                    'line_id' => (int) $lineId,
                                    'date' => $allocationData['date'],
                                    'amount' => $allocationData['rate'],
                                    'hr_line_incentive_id' => $allocationId,
                                    'updated_at' => now(),
                                    'created_at' => now(),
                                ]);
                    }
                }
            }
            
            // Delete any allocations that are no longer present
            foreach ($existingAllocations as $key => $existing) {
                if (!in_array($key, $processedKeys)) {
                    // Delete related incentive bonus records first
                    DB::table('hr_incentive_bonus')
                        ->where('hr_line_incentive_id', $existing->id)
                        ->delete();
                    
                    // Then delete the allocation
                    $existing->delete();
                    $deletedCount = ($deletedCount ?? 0) + 1;
                }
            }
            
            // Calculate averages for the list
            $dateCount = count($dates);
            $totalEmployee = $dateCount > 0 ? $totalEmployees / $dateCount : 0;
            $totalRate = $dateCount > 0 ? $totalRates / $dateCount : 0;
            
            // Update the main list with totals
            DB::table('hr_line_incentive_list')
                ->where('id', $allocationListId)
                ->update([
                    'total_amount' => $totalAmount,
                    'total_employee' => $totalEmployee,
                    'rate' => $totalRate,
                    'updated_at' => now()
                ]);
            
            DB::commit();
            
            return response()->json([
                'success' => true,
                'message' => "Allocation data updated successfully! New: {$savedCount}, Updated: {$updatedCount}" . (isset($deletedCount) ? ", Deleted: {$deletedCount}" : ""),
                'data' => [
                    'saved' => $savedCount,
                    'updated' => $updatedCount,
                    'deleted' => $deletedCount ?? 0
                ]
            ]);
            
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Error updating allocation: ' . $e->getMessage(),
                'line' => $e->getLine(),
                'file' => $e->getFile()
            ], 500);
        }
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

    public function getFloor(Request $request)
    {
        $floors = DB::table('hr_floor')
            ->where('hr_floor_unit_id', $request->unit_id)
            ->get();
        
        return response()->json($floors);
    }

    public function report(Request $request)
    {
        // Get units (only specific units as per your requirement)
        $units = DB::table('hr_unit')->whereIn('hr_unit_id', [1,2,3,8])->get();
        
        // Get floors (initially empty or all based on selected unit)
        $floors = collect();
        $selectedFloor = null;
        
        if ($request->filled('unit_id')) {
            $floors = DB::table('hr_floor')
                ->where('hr_floor_unit_id', $request->unit_id)
                ->get();
                
            // Get selected floor name if floor_id is provided
            if ($request->filled('floor_id')) {
                $selectedFloor = DB::table('hr_floor')
                    ->where('hr_floor_id', $request->floor_id)
                    ->first();
            }
        }

        // dd($floors);
        
        // Get report data only if filters are applied
        $reportData = collect();
        
        if ($request->filled('unit_id') && $request->filled('date')) {
            $reportData = $this->getReportData($request);
        }
        
        return view('hr.payroll.incentive.incentive-summary-report', compact('units', 'floors', 'reportData', 'request', 'selectedFloor'));
    }

    private function getReportData(Request $request)
    {
        $query = DB::table('hr_line_incentive_list as hlil')
            ->leftJoin('hr_line as hl', 'hlil.line_id', '=', 'hl.hr_line_id')
            ->leftJoin('hr_floor as hf', 'hl.hr_line_floor_id', '=', 'hf.hr_floor_id')
            ->select(
                'hlil.line_id',
                'hl.hr_line_name',
                'hl.serial',
                'hlil.half_date',
                'hlil.half',
                DB::raw("CASE 
                    WHEN hl.opr_id = 2 THEN 'Sewing' 
                    WHEN hl.opr_id = 3 THEN 'Finishing' 
                 END as opr_name"),
                DB::raw('SUM(hlil.total_amount) as total_amount'),
                DB::raw('COUNT(hlil.line_id) as total_quantity')
            )
            ->whereIn('hl.opr_id', [2, 3]);

        // Filters
        if ($request->filled('unit_id')) {
            $query->where('hlil.unit_id', $request->unit_id);
        }

        if ($request->filled('floor_id')) {
            $query->where('hl.hr_line_floor_id', $request->floor_id);
        }

        if ($request->filled('shift')) {
            $query->where('hlil.shift', $request->shift);
        }

        if ($request->filled('date')) {

            $date = $request->date; // format: YYYY-MM
            $half = $request->get('half', 'all');

            // Exact match (since DB stores YYYY-MM)
            $query->where('hlil.half_date', $date);

            // Half filter
            if ($half == '1' || $half == '2') {
                $query->where('hlil.half', (int) $half);
            }
        }

        $query->groupBy('hlil.line_id', 'hl.hr_line_name', 'hl.serial')
            ->orderBy('hl.serial', 'asc');

        return $query->get();
    }

    public function delete(Request $request)
    {
        try {
            $id = $request->id;
            
            // Validate if ID exists
            if (!$id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid allocation ID provided.'
                ], 400);
            }

            // Step 1: Get the hr_line_incentive_list record
            $hr_line_incentive_list = DB::table('hr_line_incentive_list')
                ->where('id', $id)
                ->first();

            if (!$hr_line_incentive_list) {
                return response()->json([
                    'success' => false,
                    'message' => 'Allocation record not found.'
                ], 404);
            }

            // Check if already confirmed - prevent deletion
            // if ($hr_line_incentive_list->is_hr_confirm == 'confirmed') {
            //     return response()->json([
            //         'success' => false,
            //         'message' => 'Cannot delete confirmed allocation. Please contact HR for assistance.'
            //     ], 403);
            // }

            // Step 2: Get all hr_line_incentive IDs from hr_line_incentive table
            // that belong to this hr_line_incentive_list
            $hr_line_incentive_ids = DB::table('hr_line_incentive')
                ->where('hr_line_incentive_list_id', $id)
                ->pluck('id')
                ->toArray();

            // Step 3: Delete from hr_incentive_bonus (child table) using the line incentive IDs
            if (!empty($hr_line_incentive_ids)) {
                $deletedBonus = DB::table('hr_incentive_bonus')
                    ->whereIn('hr_line_incentive_id', $hr_line_incentive_ids)
                    ->delete();
                
                \Log::info("Deleted {$deletedBonus} records from hr_incentive_bonus");
            }

            // Step 4: Delete from hr_line_incentive (middle table)
            $deletedLineIncentive = DB::table('hr_line_incentive')
                ->where('hr_line_incentive_list_id', $id)
                ->delete();
            
            \Log::info("Deleted {$deletedLineIncentive} records from hr_line_incentive");

            // Step 5: Delete from hr_line_incentive_list (parent table)
            $deletedList = DB::table('hr_line_incentive_list')
                ->where('id', $id)
                ->delete();
            
            \Log::info("Deleted main record from hr_line_incentive_list with ID: {$id}");

            return response()->json([
                'success' => true,
                'message' => 'Incentive allocation and all associated data have been deleted successfully.',
                'deleted_records' => [
                    'bonus_records' => !empty($hr_line_incentive_ids) ? ($deletedBonus ?? 0) : 0,
                    'line_incentive_records' => $deletedLineIncentive,
                    'main_record' => $deletedList
                ]
            ]);

        } catch (\Exception $e) {
            \Log::error('Error deleting incentive allocation: ' . $e->getMessage());
            \Log::error($e->getTraceAsString());
            
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while deleting the allocation: ' . $e->getMessage()
            ], 500);
        }
    }

    public function bulkApprove(Request $request)
    {
        try {
            $allocationIds = $request->allocation_ids;
            $comment = $request->comment;
            
            // Convert to array if it's a string
            if (is_string($allocationIds)) {
                $allocationIds = array_map('trim', explode(',', $allocationIds));
            }
            
            if (empty($allocationIds) || !is_array($allocationIds)) {
                return response()->json([
                    'success' => false,
                    'message' => 'No allocations selected for approval.'
                ], 400);
            }
            
            // Remove duplicates
            $allocationIds = array_unique($allocationIds);
            
            $successCount = 0;
            $failedAllocations = [];
            $alreadyConfirmed = [];
            
            DB::beginTransaction();
            
            try {
                foreach ($allocationIds as $allocationId) {
                    // Get the incentive list
                    $incentiveList = DB::table('hr_line_incentive_list')
                        ->where('id', $allocationId)
                        ->lockForUpdate()
                        ->first();
                    
                    if (!$incentiveList) {
                        $failedAllocations[] = [
                            'id' => $allocationId,
                            'reason' => 'Allocation not found'
                        ];
                        continue;
                    }
                    
                    // Check if stage_id is null
                    if (is_null($incentiveList->stage_id)) {
                        // Create new stage history record
                        $stageId = DB::table('hr_line_incentive_list_stage_history')->insertGetId([
                            'is_hr_confirm' => 'confirmed',
                            'hr_confirm_comment' => $comment ?? 'Bulk approved by HR',
                            'hr_confirm_date' => now(),
                            'is_audit_confirm' => 'pending',
                            'audit_confirm_comment' => null,
                            'audit_confirm_date' => null,
                            'created_at' => now(),
                            'updated_at' => now(),
                            'hr_by' => auth()->user()->id
                        ]);
                        
                        // Update the incentive list with stage_id
                        DB::table('hr_line_incentive_list')
                            ->where('id', $allocationId)
                            ->update([
                                'stage_id' => $stageId,
                                'status' => DB::raw("
                                    CASE
                                        WHEN status = 1 THEN 2
                                        WHEN status = 2 THEN 3
                                        ELSE status
                                    END
                                "),
                                'updated_at' => now()
                            ]);
                        
                        $successCount++;
                    } else {
                        // Stage already exists, check stage history
                        $existingStage = DB::table('hr_line_incentive_list_stage_history')
                            ->where('id', $incentiveList->stage_id)
                            ->first();
                        
                        if (!$existingStage) {
                            // Stage history missing - create new one
                            $newStageId = DB::table('hr_line_incentive_list_stage_history')->insertGetId([
                                'is_hr_confirm' => 'confirmed',
                                'hr_confirm_comment' => $comment ?? 'Bulk approved by HR',
                                'hr_confirm_date' => now(),
                                'is_audit_confirm' => 'pending',
                                'audit_confirm_comment' => null,
                                'audit_confirm_date' => null,
                                'created_at' => now(),
                                'updated_at' => now(),
                                'hr_by' => auth()->user()->id
                            ]);
                            
                            DB::table('hr_line_incentive_list')
                                ->where('id', $allocationId)
                                ->update([
                                    'stage_id' => $newStageId,
                                    'status' => DB::raw("
                                        CASE
                                            WHEN status = 1 THEN 2
                                            WHEN status = 2 THEN 3
                                            ELSE status
                                        END
                                    "),
                                    'updated_at' => now()
                                ]);
                            
                            $successCount++;
                        } 
                        elseif ($existingStage->is_hr_confirm == 'confirmed') {
                            // Already confirmed
                            $alreadyConfirmed[] = [
                                'id' => $allocationId,
                                'date' => $existingStage->hr_confirm_date
                            ];
                        }
                        elseif ($existingStage->is_hr_confirm == 'rejected') {
                            // Was rejected - update to confirmed
                            DB::table('hr_line_incentive_list_stage_history')
                                ->where('id', $incentiveList->stage_id)
                                ->update([
                                    'is_hr_confirm' => 'confirmed',
                                    'hr_confirm_comment' => $comment ?? 'Bulk approved by HR (changed from rejected)',
                                    'hr_confirm_date' => now(),
                                    'updated_at' => now(),
                                    'hr_by' => auth()->user()->id
                                ]);
                            
                            $successCount++;
                        }
                        elseif ($existingStage->is_hr_confirm == 'pending') {
                            // Update pending to confirmed
                            DB::table('hr_line_incentive_list_stage_history')
                                ->where('id', $incentiveList->stage_id)
                                ->update([
                                    'is_hr_confirm' => 'confirmed',
                                    'hr_confirm_comment' => $comment ?? 'Bulk approved by HR',
                                    'hr_confirm_date' => now(),
                                    'updated_at' => now(),
                                    'hr_by' => auth()->user()->id
                                ]);
                            
                            $successCount++;
                        }
                        else {
                            $failedAllocations[] = [
                                'id' => $allocationId,
                                'reason' => 'Unknown status: ' . $existingStage->is_hr_confirm
                            ];
                        }
                    }
                }
                
                DB::commit();
                
            } catch (\Exception $e) {
                DB::rollBack();
                throw $e;
            }
            
            $totalCount = count($allocationIds);
            $message = "Successfully approved {$successCount} out of {$totalCount} allocations.";
            
            if (!empty($alreadyConfirmed)) {
                $confirmedIds = array_column($alreadyConfirmed, 'id');
                $message .= " Already confirmed: " . implode(', ', $confirmedIds);
            }
            
            if (!empty($failedAllocations)) {
                $failedIds = array_column($failedAllocations, 'id');
                $message .= " Failed: " . implode(', ', $failedIds);
            }
            
            return response()->json([
                'success' => $successCount > 0,
                'message' => $message,
                'success_count' => $successCount,
                'already_confirmed' => $alreadyConfirmed,
                'failed_allocations' => $failedAllocations
            ]);
            
        } catch (\Exception $e) {
            \Log::error('Bulk approval error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while processing bulk approval: ' . $e->getMessage()
            ], 500);
        }
    }
}
