<?php

namespace App\Http\Controllers\Hr\Operation;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB;

class BudgetController extends Controller
{
    public function index()
    {
        $data['unitList']  = collect(unit_by_id())->whereNotIn('hr_unit_id', [4,5,9,16])->whereIn('hr_unit_id', auth()->user()->unit_permissions())->sortBy('hr_unit_id')->values();
        $data['department']  = DB::table('hr_department_new')->where('hr_department_status', 1)->orderBy('hr_department_id', 'asc')->get();
        $data['section']  = DB::table('hr_section_new as a')
        ->select('a.*', 'b.department_id as department_id')
        ->leftJoin('hr_department_section as b', 'a.hr_section_id', '=', 'b.section_id')
        ->where('a.hr_section_status', 1)->orderBy('hr_section_id', 'asc')->get();
        $data['subsection']  = DB::table('hr_subsection_new as a')
        ->select('a.*', 'b.department_id as department_id', 'b.section_id as section_id')
        ->leftJoin('hr_section_subsection as b', function($join) {
            $join->on('a.hr_subsection_id', '=', 'b.sub_section_id')
                 ->where('b.sub_section_id', '!=', 0);
        })
        ->where('a.hr_subsection_status', 1)->orderBy('a.hr_subsection_id', 'asc')->get();
        $data['budget_modify_flag'] = auth()->user()->can('HR Budget Modify');
        return view('hr/operation/budget/index', compact('data'));
    }

    public function loadData(Request $request)
    {
        try {
            
            $unitId = $request->unit_id;
            $departmentId = $request->new_department_id;
            $sectionId = $request->new_section_id;
            $subSectionId = $request->new_subsection_id;
                      

            /** Employee (structure) data */
            $employeeData = DB::table('hr_section_subsection as ss')
                ->join('hr_department_new as d', 'ss.department_id', '=', 'd.hr_department_id')
                ->leftJoin('hr_section_new as s', 'ss.section_id', '=', 's.hr_section_id')
                ->leftJoin('hr_subsection_new as ssn', 'ss.sub_section_id', '=', 'ssn.hr_subsection_id')
                ->where('ss.status', 1)
                ->when($departmentId, function ($query) use ($departmentId) {
                    return $query->where('ss.department_id', $departmentId);
                })
                ->when($sectionId, function ($query) use ($sectionId) {
                    return $query->where('ss.section_id', $sectionId);
                })
                ->when($subSectionId, function ($query) use ($subSectionId) {
                    return $query->where('ss.sub_section_id', $subSectionId);
                })
                ->orderBy('ss.department_id', 'asc')
                ->select([
                    'ss.department_id',
                    'ss.section_id',
                    'ss.sub_section_id',
                    'd.hr_department_name as new_department',
                    's.hr_section_name as new_section',
                    'ssn.hr_subsection_name as new_subsection',
                    DB::raw("CONCAT_WS('-', ss.department_id, ss.section_id, ss.sub_section_id) as budget_key"),
                    DB::raw("NULL as change_bgcolor")
                ])
                ->get();

            /** Budget data */
            $budgetData = DB::table('hr_budget_details as bd')
                ->join('hr_budget_master as bm', 'bd.budget_id', '=', 'bm.id')
                ->where('bm.unit_id', $unitId)
                ->when($departmentId, function ($query) use ($departmentId) {
                    return $query->where('bd.department_id', $departmentId);
                })
                ->when($sectionId, function ($query) use ($sectionId) {
                    return $query->where('bd.section_id', $sectionId);
                })
                ->when($subSectionId, function ($query) use ($subSectionId) {
                    return $query->where('bd.sub_section_id', $subSectionId);
                })
                ->select([
                    'bm.unit_id',
                    'bd.ot_emp',
                    'bd.non_ot_emp',
                    'bd.man_power',
                    DB::raw("CONCAT_WS('-', bd.department_id, bd.section_id, bd.sub_section_id) as budget_key")
                ])
                ->get()
                ->keyBy('budget_key');
            // employee
            $basicInfoData = DB::table('hr_as_basic_info as b')
                ->where('b.as_unit_id', $unitId)
                ->whereNotIn('b.as_location', [12,13])
                ->whereIn('b.as_status', [1])
                ->select([
                    DB::raw("SUM(CASE WHEN b.as_ot = 1 THEN 1 ELSE 0 END) as ot_emp"),
                    DB::raw("SUM(CASE WHEN b.as_ot = 0 THEN 1 ELSE 0 END) as non_ot_emp"),
                    DB::raw("COUNT(b.as_id) as man_power"),
                    DB::raw("
                        CONCAT_WS(
                            '-', 
                            COALESCE(b.new_department_id, 0), 
                            COALESCE(b.new_section_id, 0), 
                            COALESCE(b.new_subsection_id, 0)
                        ) as budget_key
                    ")
                ])
                ->groupBy(
                    'b.new_department_id',
                    'b.new_section_id',
                    'b.new_subsection_id'
                )
                ->get()
                ->keyBy('budget_key');
            // dd($basicInfoData);
            $employeeKeys = $employeeData->pluck('budget_key');
            $budgetKeys = $budgetData->keys();

            $missingInBudget = $employeeKeys->diff($budgetKeys);
            $extraInBudget   = $budgetKeys->diff($employeeKeys);
            // dd($extraInBudget);
            /** Merge both */
            $getData = collect($employeeData)->map(function ($q) use ($budgetData, $basicInfoData, $unitId) {

                $budget = $budgetData->get($q->budget_key); // safer than array access
                $emp = $basicInfoData->get($q->budget_key);
                return (object) [
                    'department_id' => $q->department_id,
                    'section_id' => $q->section_id,
                    'sub_section_id' => $q->sub_section_id,
                    'new_department' => $q->new_department,
                    'new_section' => $q->new_section,
                    'new_subsection' => $q->new_subsection,
                    'budget_key' => $q->budget_key,
                    'change_bgcolor' => $q->change_bgcolor,
                    'unit_id' => $unitId,
                    'onroll_ot' => $emp->ot_emp ?? 0,
                    'onroll_non_ot' => $emp->non_ot_emp ?? 0,
                    'onroll_total' => $emp->man_power ?? 0,
                    'ot_emp' => $budget->ot_emp ?? 0,
                    'non_ot_emp' => $budget->non_ot_emp ?? 0,
                    'man_power' => $budget->man_power ?? 0,
                ];
            });
            // dd(collect($getData)->sum('onroll_total'));
            return response()->json([
                'type' => 'success',
                'data' => $getData,
                // 'summary' => $summary
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'type' => 'error',
                'data' => $e->getMessage()
            ]);
        }
    }

    public function update(Request $request)
    {
        // dd($request->all());
        DB::beginTransaction();
        try {
            $unitId = $request->fields['unit_id'];
            $employees = collect($request->employees)
                ->whereNotNull('change_bgcolor')
                ->values();

            $budgetId = DB::table('hr_budget_master')
                ->where('unit_id', $unitId)
                ->value('id');

            $updateData = [];
            $activityLogs = [];

            $now = now();
            $userId = auth()->id();

            /** Existing data for comparison */
            $existing = DB::table('hr_budget_details')
                ->where('budget_id', $budgetId)
                ->get()
                ->keyBy(fn($item) => $item->department_id . '-' . $item->section_id . '-' . $item->sub_section_id);

            foreach ($employees as $emp) {

                if (!is_array($emp)) {
                    $emp = (array) $emp;
                }

                $key = $emp['department_id'] . '-' . $emp['section_id'] . '-' . $emp['sub_section_id'];
                $old = $existing->get($key);

                $changes = [];

                /** Detect changes field-by-field */
                if (($emp['ot_emp'] ?? 0) != ($old->ot_emp ?? 0)) {
                    $changes['ot_emp'] = [
                        'old' => $old->ot_emp ?? 0,
                        'new' => $emp['ot_emp'] ?? 0
                    ];
                }

                if (($emp['non_ot_emp'] ?? 0) != ($old->non_ot_emp ?? 0)) {
                    $changes['non_ot_emp'] = [
                        'old' => $old->non_ot_emp ?? 0,
                        'new' => $emp['non_ot_emp'] ?? 0
                    ];
                }

                if (($emp['man_power'] ?? 0) != ($old->man_power ?? 0)) {
                    $changes['man_power'] = [
                        'old' => $old->man_power ?? 0,
                        'new' => $emp['man_power'] ?? 0
                    ];
                }

                /** Skip if no actual change */
                if (empty($changes)) {
                    continue;
                }

                /** Prepare update record */
                $upRecord = [
                    'budget_id'      => $budgetId,
                    'department_id'  => $emp['department_id'],
                    'section_id'     => $emp['section_id'],
                    'sub_section_id' => $emp['sub_section_id'],
                    'ot_emp'         => $emp['ot_emp'] ?? 0,
                    'non_ot_emp'     => $emp['non_ot_emp'] ?? 0,
                    'man_power'      => $emp['man_power'] ?? 0,
                    'updated_by'     => $userId,
                    'updated_at'     => $now,
                ];

                $updateData[] = $upRecord;

                /** Activity log (same style as yours) */
                $activityLogs[] = [
                    'log_name'     => 'budget update',
                    'description'  => 'updated',
                    'subject_type' => "App\Models\HrBudgetDetails",
                    'subject_id'   => $old->id ?? null,
                    'causer_type'  => get_class(auth()->user()),
                    'causer_id'    => $userId,
                    'properties'   => json_encode([
                        'key' => $key,
                        'changes' => $changes
                    ]),
                    'created_at'   => $now,
                    'updated_at'   => $now,
                ];
            }
            // dd($activityLogs);
            /** Save everything in transaction */
            DB::transaction(function () use ($updateData, $activityLogs) {

                foreach ($updateData as $row) {

                    DB::table('hr_budget_details')->updateOrInsert(
                        [
                            'budget_id'      => $row['budget_id'],
                            'department_id'  => $row['department_id'],
                            'section_id'     => $row['section_id'],
                            'sub_section_id' => $row['sub_section_id'],
                        ],
                        [
                            'ot_emp'     => $row['ot_emp'],
                            'non_ot_emp' => $row['non_ot_emp'],
                            'man_power'  => $row['man_power'],
                            'updated_by' => $row['updated_by'],
                            'updated_at' => $row['updated_at'],
                        ]
                    );
                }

                if (!empty($activityLogs)) {
                    DB::table('activity_log')->insert($activityLogs);
                }
            });
            
            DB::commit();
            return response()->json([
                'type' => 'success',
                'message' => 'Successfully updated'
            ]);

        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([
                'type' => 'error',
                'message' => $e->getMessage()
            ]);
        }
    }
}
