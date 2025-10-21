<?php

namespace App\Http\Controllers\MachineInventory;

use File;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\Controllers\Controller;
use App\Models\MachineInventory\SkillMatrixDetail;
use App\Models\MachineInventory\SkillMatrixMaster;
use App\Http\Resources\MachineInventory\SkillMatrixResource;
use App\Models\Hr\ProcessGrade;
use Rap2hpoutre\FastExcel\FastExcel;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;
use App\Exports\StoreInventory\ErpStore\GateInToInventory;
use App\Models\Hr\Line;


class SkillMatrixController extends Controller
{

    public function index()
    {
         if(!auth()->user()->canany(['Skill Matrix List'])) {
            return $this->backWithError('Unauthorized');
        }
        $linId =  DB::table('mbm_ie.skill_matrix_master')->pluck('line_id')->unique();
        // dd($linId);
        $data['operationList'] = DB::table('mbm_ie.operation_libraries')->select('id', 'operation_name')->distinct()->orderBy('operation_name','ASC')->get();
        $data['process_grade'] = DB::table('process_grades')->select('id', 'grade_name as name')->orderBy('id','ASC')->get();

        $data['processGradeList'] = $data['process_grade']->pluck('name', 'id')->toArray();
        $data['employees'] = DB::table('hr_worker_recruitment as h')
            ->leftJoin('hr_section as s', 'h.worker_section_id', 's.hr_section_id')
            ->leftJoin('hr_subsection as b', 'h.worker_subsection_id', 'b.hr_subsec_id')
            ->leftJoin('hr_designation as d', 'h.worker_designation_id', 'd.hr_designation_id')
            ->leftJoin('hr_unit as u', 'h.worker_unit_id', 'u.hr_unit_id')
            ->select(
                'h.revision_status',
                'h.worker_id as associate_id',
                'h.worker_name as as_name',
                'h.worker_contact',
                DB::raw('CONCAT(h.worker_name," - ",h.worker_contact) as employee_name'),
                'h.worker_nid',
                'd.hr_designation_name',
                's.hr_section_name',
                'b.hr_subsec_name',
                'u.hr_unit_short_name',
                'h.worker_doj AS as_doj',
                DB::raw('null as emp_adv_info_work_exp'),
                DB::raw('null as ben_current_salary'),
                DB::raw('null as hr_line_name'),
                'h.worker_unit_id as as_unit_id',
                'h.worker_designation_id as as_designation_id',
                'h.worker_contact as as_contact'
            )
            // ->where('h.worker_doctor_acceptance',1)
            ->whereIn('u.hr_unit_id', auth()->user()->unit_permissions())
            // ->whereNotIn('h.worker_id', $employeesMinus)
            ->get();

        $data['machines'] = DB::table('mbm_ie.machine_library')->select('id', 'machine_short_name')->get();
        $data['operations'] = DB::table('mbm_ie.operation_libraries')->select('id', 'operation_name')->get();
        $data['hr_designation'] = DB::table('hr_designation')
        // // ->select('hr_designation_id', 'hr_designation_name')
        ->whereIn('hr_designation_id', [298, 374, 398])->pluck('hr_designation_name', 'hr_designation_id');
        // $data['hr_designation'] = DB::table('hr_designation')
        // // // ->select('hr_designation_id', 'hr_designation_name')
        // ->whereIn('hr_designation_id', [298, 374, 398])->pluck('hr_designation_name', 'hr_designation_id');
        // ->get();
        // dd($data['hr_designation']);
        // $data['designation'] = DB::table('hr_designation')->select('hr_designation_id', 'hr_designation_name')->whereIn('hr_designation_id', [298, 374, 398])->pluck('hr_designation_name', 'hr_designation_id');
        $data['hr_section'] = DB::table('hr_section')->select('hr_section_id', 'hr_section_name')->get();
        $data['hr_subsection'] = DB::table('hr_subsection')->select('hr_subsec_id', 'hr_subsec_name')->get();
        $data['hr_units'] = DB::table('hr_unit')->select('hr_unit_id', 'hr_unit_short_name')
        ->whereIn('hr_unit_id', auth()->user()->unit_permissions())->whereNotIn('hr_unit_id', [4, 5, 8, 9, 16])->get();
        if(count(auth()->user()->unit_permissions()) > 2){
            $data['hr_units'] = collect([
                (object)[
                    'hr_unit_id' => '0',
                    'hr_unit_short_name' => 'All'
                ]
            ])->merge(collect($data['hr_units']));
        }
        $data['unitList'] = $data['hr_units']->pluck('hr_unit_short_name', 'hr_unit_id')->prepend('All', 0)->toArray();
        $data['current_date'] = date('Y-m-d');
        $data['point'] = DB::table('mbm_ie.operation_libraries as op')
            ->select('op.*', 'pep.*', 'op.id as op_id', 'pep.id as pep_id')
            ->leftJoin('mbm_ie.process_efficiency_point as pep', 'op.operation_type', 'pep.operation_type')
            ->get();

        $data['lines'] = DB::table('hr_line as l')
            ->join('hr_floor as f', 'l.hr_line_floor_id', 'f.hr_floor_id')
            ->join('hr_unit as u', 'l.hr_line_unit_id', 'u.hr_unit_id')
            ->selectRaw("l.hr_line_id as line_id,CONCAT(CONCAT(l.hr_line_name,' (',f.hr_floor_name),')')as line_name,u.hr_unit_short_name as unit, l.hr_line_floor_id")
            ->where('l.hr_line_unit_id', '<>', 5)
            ->whereIn('hr_line_id',$linId)
            // ->where('l.hr_line_unit_id',auth()->user()->employee->as_unit_id)
            // ->where('l.opr_id', 2)
            ->orderBy('l.hr_line_floor_id')
            ->orderBy('l.hr_line_id')
            ->get()
            ->groupBy('unit');
        // dd($data['lines']);

        $data['linesList'] = collect($data['lines'])->flatten(1)->pluck('line_name', 'line_id')->toArray();
        $hrfloorId =  collect($data['lines'])->flatten(1)->pluck('hr_line_floor_id')->toArray();
        $data['hrfloor'] = DB::table('hr_floor')
        ->whereIn('hr_floor_id',$hrfloorId)
        ->where('hr_floor_status',1)
        ->select('hr_floor_id', 'hr_floor_name as name','hr_floor_unit_id')
        ->orderBy('hr_floor_id','ASC')->get()->groupBy('hr_floor_unit_id');

        $data['section'] = collect($data['hr_section'])->pluck('hr_section_name', 'hr_section_id');
        //  section_by_id();
        $data['subSection'] = collect($data['hr_subsection'])->pluck('hr_subsec_name', 'hr_subsec_id');
        // subSection_by_id();
        $data['date'] = date('Y-m-d');
        $data['auth_user_unit'] = auth()->user()->employee->as_unit_id ?? null;


        return view('machine_inventory.skill-matrix.index-new', compact('data'));
    }


    public function indexList(Request $request)
    {

        $section = collect(section_by_id())->pluck('hr_section_name', 'hr_section_id');
        $subSection = collect(subSection_by_id())->pluck('hr_subsec_name', 'hr_subsec_id');

        if ($request->input('export') === 'excelpro') {
             $filterData = (Object) $request->filter;
        }else{
            $filterData = json_decode($request->filter);
        }
       
        if(!isset($filterData->unit_id)){
            $unit_id = auth()->user()->unit_permissions();
        }else{
            $unit_id = [isset($filterData->unit_id) ? $filterData->unit_id : auth()->user()->employee->as_unit_id];
        }

        $linId =  DB::table('mbm_ie.skill_matrix_master')
                  ->whereIn('unit_id',$unit_id)->pluck('line_id')->unique();

        $lines = Line::select('hr_line_id', 'hr_line_name as name')
        // ->where('opr_id', 2)
        ->whereIn('hr_line_id',$linId)
        ->whereIn('hr_line_unit_id', $unit_id)
        ->orderBy('hr_line_id', 'asc')
        ->get()
        ->keyBy('hr_line_id') // keyBy should be used before toArray()
        ->toArray();

        $employeeIds = DB::table('hr_as_basic_info')
                    ->where('as_status', '!=',1)
                    ->when(!empty($unit_id), function ($q) use ($unit_id) {
                        $q->whereIn('as_unit_id', $unit_id);
                    })
                    ->pluck('associate_id') // Fetch only 'associate_id'
                    ->toArray();

        $after7day =  date('Y-m-d', strtotime('-7 days'));

        $query = DB::table('mbm_ie.skill_matrix_master as sm')
            ->select(
                'sm.*',
                'u.hr_unit_short_name',
                'g.grade_name',
                'd.hr_designation_name',
                'pg.grade_name as pg_name',
                'sm.id as master_id',
                DB::raw("
                CASE
                    WHEN sm.employee_id IS NOT NULL THEN sm.employee_id
                    ELSE sm.temp_id
                END
                as employeeId"),
                DB::raw("CONCAT(sm.average_efficiency,'%') as averageEfficiency"),
            )
            ->leftJoin('hr_designation as d', 'sm.designation_id', 'd.hr_designation_id')
            ->leftJoin('hr_grade as g', 'd.grade_id', 'g.id')
            ->leftJoin('process_grades as pg', 'sm.pg_id', 'pg.id')
            ->leftJoin('mbm_ie.skill_matrix_details as smd', 'sm.id', 'smd.master_id')
            ->leftJoin('hr_unit as u', 'sm.unit_id', 'u.hr_unit_id')
            ->whereIn('sm.unit_id',$unit_id)
            // ->where("sm.doj",">=",$after7day)
            ->when($request->filled('search'), function ($q) use ($request) {
                $q->where(function ($o) use ($request) {
                    $o->where('u.hr_unit_short_name', 'like', "%{$request->search}%")
                        ->orWhere('g.grade_name', 'like', "%{$request->search}%")
                        ->orWhere('d.hr_designation_name', 'like', "%{$request->search}%")
                        ->orWhere('pg.grade_name', 'like', "%{$request->search}%")
                        ->orWhere('sm.contract_no', 'like', "%{$request->search}%")
                        ->orWhere('sm.total_earn_point', 'like', "%{$request->search}%")
                        ->orWhere('sm.noom', 'like', "%{$request->search}%")
                        ->orWhere('sm.noop', 'like', "%{$request->search}%")
                        ->orWhere('sm.line_no', 'like', "%{$request->search}%")
                        ->orWhere('sm.name', 'like', "%{$request->search}%")
                        ->orWhere('sm.average_efficiency', 'like', "%{$request->search}%")
                        ->orWhere('sm.employee_id', 'like', "%{$request->search}%");
                });
            })
            ->when($request->filled('filter'), function ($q) use ($request, $section) {
                if ($request->input('export') === 'excelpro') {
                    $filter = (Object) $request->filter;
                }else{
                    $filter = json_decode($request->filter, true);
                }
                if ($filter) {
                    foreach ($filter as $name => $value) {
                        $value = trim($value);
                        if (!empty($value)) {
                            switch ($name) {
                                case 'employee_id':
                                    $q->whereRaw("COALESCE(sm.employee_id, sm.temp_id) LIKE ?", "%{$value}%");
                                    break;
                                // case 'section':
                                    // dd(section_by_id());
                                    // $sid = collect(section_by_id())->filter(function($h) use ($value){
                                    //     return stripos($h['hr_section_name'] ?? '', trim($value)) !== false;
                                    // });
                                    // $hr_section_ids = $sid->pluck('hr_section_id')->toArray() ?? [];

                                    // if (!empty($sid)) {
                                    //     $id = DB::table('hr_as_basic_info')
                                    //         ->select('associate_id', 'worker_id')
                                    //         ->whereIn('hr_section_id', $hr_section_ids)
                                    //         ->get();
                                    //     if (!empty($id->worker_id)) {
                                    //         $q->where('sm.temp_id', $id->worker_id);
                                    //     } elseif (!empty($id->associate_id)) {
                                    //         $q->where('sm.employee_id', $id->associate_id);
                                    //     } else {
                                    //         $id2 = DB::table('hr_worker_recruitment')
                                    //             ->select('worker_id')
                                    //             ->Where('worker_id', 'like', "%{$value}%")
                                    //             ->first();
                                    //         $q->where('sm.temp_id',  $id2->worker_id);
                                    //     }
                                    // }

                                    // break;

                                // case 'sub_section':
                                //     $sid = collect(subSection_by_id())->Where('hr_subsec_name', 'like', "%{trim($value)}%")->first();
                                //     if (!empty($sid)) {
                                //         $id = DB::table('hr_as_basic_info')
                                //             ->select('associate_id', 'worker_id')
                                //             ->Where('associate_id', $sid->hr_subsec_id)
                                //             ->orWhere('worker_id', $sid->hr_subsec_id)->first();
                                //         if (!empty($id->worker_id)) {
                                //             $q->where('sm.temp_id', $id->worker_id);
                                //         } elseif (!empty($id->associate_id)) {
                                //             $q->where('sm.employee_id', $id->associate_id);
                                //         } else {
                                //             $id2 = DB::table('hr_worker_recruitment')
                                //                 ->select('worker_id')
                                //                 ->Where('worker_id', 'like', "%{$value}%")
                                //                 ->first();
                                //             $q->where('sm.temp_id',  $id2->worker_id);
                                //         }
                                //     }
                                //     break;
                                case 'name':
                                    $q->where('sm.name', 'like', "%{$value}%");
                                    break;

                                case 'contract_no':
                                    $q->where('sm.contract_no', 'like', "%{$value}%");
                                    break;

                                case 'pg_name': // pg id
                                    $q->where('pg.grade_name', $value);
                                    break;

                                case 'hr_designation_name':
                                    $q->where('d.hr_designation_name', $value);
                                    break;

                                case 'designation_id':
                                    $q->where('d.hr_designation_id', $value);
                                    break;

                                case 'grade_name':
                                    $q->where('g.grade_name', 'like', "%{$value}%");
                                    break;

                                case 'unit_id':
                                    $q->where('sm.unit_id', $value);
                                    break;

                                case 'grade_id':
                                        $q->where('g.id', $value)
                                          ->orWhere('g.grade_name', 'like', "%{$value}%");
                                        break;

                                case 'pg_id':
                                    $q->where('sm.pg_id', $value);
                                    break;

                                case 'line_id':
                                    $q->where('sm.line_id', $value);
                                    break;
                                case 'averageEfficiency':
                                    $q->where('sm.average_efficiency', $value);
                                    break;

                                case 'total_earn_point':
                                    $q->where('sm.total_earn_point', $value);
                                    break;

                                case 'noom':
                                    $q->where('sm.noom', $value);
                                    break;

                                case 'line_no':
                                    $q->where('sm.line_no', $value);
                                    break;

                                case 'op_id':
                                    $q->where('smd.operation_id', $value);
                                    break;

                                case 'from_date':
                                    if (!empty($filter['from_date'])) {
                                        $q->where('sm.doj', '>=', $filter['from_date']);
                                    }
                                    break;

                                case 'to_date':
                                    if (!empty($filter['to_date'])) {
                                        $q->where('sm.doj', '<=', $filter['to_date']);
                                    }
                                    break;
                                default:
                                   if($name == 'date'){
                                    break;
                                   }else{
                                    $q->where($name, 'like', "%{$value}%");
                                    break;
                                   }
                                   break;
                            }
                        }
                    }
                }
            })
            ->where(function ($q) use ($employeeIds) {
                $q->where(function ($sub) use ($employeeIds) {
                    $sub->whereNotNull('sm.employee_id')
                        ->whereNotIn('sm.employee_id', $employeeIds);
                })->orWhereNull('sm.employee_id');
            })
            ->groupBy(DB::raw("CASE WHEN sm.employee_id IS NOT NULL THEN sm.employee_id ELSE sm.temp_id END"))
            ->when($request->filled('orderBy') && $request->filled('orderDir'), function ($q) use ($request) {
                $q->orderBy($request->orderBy, $request->orderDir);
            }, function ($q) {
                $q->orderBy('sm.id', 'desc');
            });

        if ($request->filled('per_page') && $request->per_page === 'All') {
            $results = $query->get(); // Get all results when 'All' is specified
        } else {
            $perPage = $request->per_page ?? 15; // Default to 15 items per page if not specified
            $results = $query->paginate($perPage);
        }

        $getEmployeeIds = collect($results->items())->pluck('employee_id')->filter()->values()->toArray();
        $getEmpWorkerIds = collect($results->items())->pluck('temp_id')->filter()->values()->toArray();
        $employeeQuery = DB::table('hr_as_basic_info')
            ->select('as_id','associate_id', 'worker_id', 'as_section_id', 'as_subsection_id','as_line_id', 'as_floor_id','as_unit_id')
            ->whereIn('associate_id', $getEmployeeIds);
        if (count($getEmpWorkerIds) > 0) {
            $employeeQuery->orWhereIn('worker_id', $getEmpWorkerIds);
        }

        $getEmployee = $employeeQuery->get();
        $unitWiseEmployeeAsId = $getEmployee->groupBy('as_unit_id')->map(function($q){
            return $q->pluck('associate_id','as_id')->toArray();
        })->toArray();
        $employeeAttendance = [];
        foreach (array_keys($unitWiseEmployeeAsId) as $key => $unit_id) {

            $table_name = get_att_table($unit_id);
            $attendance = DB::table($table_name)
            ->whereIn('as_id',array_keys($unitWiseEmployeeAsId[$unit_id] ?? []))
            ->where('in_date',date("Y-m-d"))
            ->pluck( 'in_date','as_id')
            ->toArray();
            $employeeAttendance += $attendance;
        }
        $attendanceStatus = [];
        foreach ($unitWiseEmployeeAsId as $unit_id => $employees) {
            foreach ($employees as $as_id => $associate_id) {
                $attendanceStatus[$associate_id] = isset($employeeAttendance[$as_id]) 
                    ? 'P' 
                    : 'A';
            }
        }

        $employeeData = collect($getEmployee)->keyBy('associate_id');
        $employeeWorkerData = collect($getEmployee)->keyBy('worker_id');
        $floorList = DB::table('hr_floor')
            ->pluck('hr_floor_name', 'hr_floor_id');
        // requirement worker

        if (count($getEmpWorkerIds) > 0) {
            $reqWorker = DB::table('hr_worker_recruitment')
                ->select('worker_id', 'worker_section_id', 'worker_subsection_id')
                ->whereIn('worker_id', $getEmpWorkerIds)
                ->get()
                ->keyBy('worker_id');
        } else {
            $reqWorker = [];
        }
        // hr_floor
        $results->getCollection()->transform(function ($q) use ($employeeData, $employeeWorkerData, $reqWorker, $section, $subSection, $floorList, $lines,$attendanceStatus) {
            $emp = (object)[];
            if (isset($employeeData[$q->employee_id])) {
                $emp = $employeeData[$q->employee_id];
            } elseif (isset($employeeWorkerData[$q->temp_id])) {
                $emp = $employeeWorkerData[$q->temp_id];
            } elseif (isset($reqWorker[$q->temp_id])) {
                $emp = $reqWorker[$q->temp_id];
            }
            // dd($employeeData);
            if ($emp != null) {
                $q->employee_id = $emp->associate_id ?? $emp->worker_id ?? 'N/A';
                $q->section_id = $emp->as_section_id ?? $emp->worker_section_id ?? 'N/A';
                $q->sub_section_id = $emp->as_subsection_id ?? $emp->worker_subsection_id ?? 'N/A';
                $q->hr_floor_id = $emp->as_floor_id ?? $emp->as_floor_id ?? 'N/A';
                $q->lineNo = $emp->as_line_id ?? $emp->as_line_id ?? null;

            } else {
                $q->section_id = null;
                $q->sub_section_id = null;
                $q->hr_floor_id = null;
                $q->lineNo = null;
            }

            $q->section = $section[$q->section_id] ?? null;
            $q->sub_section = $subSection[$q->sub_section_id] ?? null;
            $floor = $floorList[$q->hr_floor_id] ?? null;
            $q->lineNos = $lines[$q->lineNo]['name'] ?? null;
            // $q->line_id = $lines[$q->lineNo]['hr_line_id'] ?? null;
            if (!empty($floor)) {
                $q->line_no = $q->lineNos . '(' .  $floor . ')';
            } else {
                $q->line_no = $q->lineNos;
            }
            $q->attendance = $attendanceStatus[$q->employee_id] ?? 'A';
            return $q;
        });

        if ($request->input('export') === 'excelpro') {
            $data = collect($results)->toArray();
            return Excel::download(new GateInToInventory(
                $data,
                [
                    'title' => "Skill Matrix List",
                    'prev_request' => $request->all(),
                ]
            ), "skill-matrix-list.xlsx");
        }

        return new QueryBuilderBaseDataTableCollection($results);
    }

    public function skillMatrixOperationData(Request $request)
    {

        $unit_id = $request->unit_id;
        $designation_id = $request->designation_id;
        $grade_id = $request->grade_id;
        $pg_id = $request->pg_id;
        $line_id = $request->line_id;
        $date = $request->date;
        $op_id = $request->op_id;

        if(isset($unit_id) && $unit_id == 0){
            $unit_id = auth()->user()->unit_permissions();
        }else{
            $unit_id = [isset($unit_id) ? $unit_id : auth()->user()->employee->as_unit_id];
        }


        // auth()->user()->unit_permissions()
        $linId =  DB::table('mbm_ie.skill_matrix_master')
                  ->whereIn('unit_id',$unit_id)->pluck('line_id')->unique();


        $data = DB::table('mbm_ie.operation_libraries as op')
            ->select('op.id', 'op.operation_name')
            ->when($op_id, function ($q) use ($op_id) { // Use `$op_id` inside closure
                return $q->where('op.id', $op_id);
            })
            ->orderBy('op.operation_name', 'ASC')
            ->get();

        $lines = Line::select('hr_line_id', 'hr_line_name as name')
        // ->where('opr_id', 2)
        ->whereIn('hr_line_unit_id',$linId)
        // ->when($unit_id, function ($q) use ($unit_id) {
        //     return $q->where('hr_line_unit_id', $unit_id);
        // })
        ->orderBy('hr_line_id', 'asc')
        ->get()
        ->keyBy('hr_line_id') // keyBy should be used before toArray()
        ->toArray();

        // dd($lines);

        $matrixData = DB::table('mbm_ie.skill_matrix_master as sm')
            ->leftJoin('mbm_ie.skill_matrix_details as smd', 'smd.master_id', '=', 'sm.id')
            ->leftJoin('hr_designation as d', 'sm.designation_id', 'd.hr_designation_id')
            ->leftJoin('hr_grade as g', 'd.grade_id', 'g.id')
            ->where('sm.employee_id', '!=', '')
            // ->where('sm.unit_id', 1)
            ->when($unit_id, function ($q) use ($unit_id) { // Use `$unit_id` inside closure
                return $q->where('sm.unit_id', $unit_id);
            })
            ->when($op_id, function ($q) use ($op_id) { // Use `$unit_id` inside closure
                return $q->where('smd.operation_id', $op_id);
            })
            ->when($line_id, function ($q) use ($line_id) { // Use `$unit_id` inside closure
                return $q->where('sm.line_id', $line_id);
            })
            ->select('sm.*', 'smd.operation_id','g.grade_name',
                'd.hr_designation_name',)
            ->get()
            ->groupBy('operation_id')
            ->toArray();

        // dd($matrixData);
        // All other tacking operation


        $getEmployeeIds = collect($matrixData)
            ->flatten(1)
            ->pluck('employee_id')
            ->toArray();


        $floorList = DB::table('hr_floor')
            ->pluck('hr_floor_name', 'hr_floor_id');

        $employeeQuery = DB::table('hr_as_basic_info')
            ->select('associate_id', 'as_id', 'worker_id', 'as_section_id', 'as_subsection_id','as_line_id', 'as_floor_id')
            ->where('as_status',1)
            ->whereIn('associate_id', $getEmployeeIds)
            ->when($unit_id, function ($q) use ($unit_id) { // Use `$unit_id` inside closure
                return $q->where('as_unit_id', $unit_id);
            })
            ->when($designation_id, function ($q) use ($designation_id) { // Use `$unit_id` inside closure
                return $q->where('as_designation_id', $designation_id);
            })
            ->when($line_id, function ($q) use ($line_id) { // Use `$unit_id` inside closure
                return $q->where('as_line_id', $line_id);
            })
            ->get()->keyBy('associate_id');

        $as_ids = collect($employeeQuery)
            ->flatten(1)
            ->pluck('as_id')
            ->toArray();

        $employeeIds = collect($employeeQuery)
            ->flatten(1)
            ->pluck('associate_id')
            ->toArray();
            // dd($employeeIds);

        $hr_absent = DB::table('hr_absent')
            ->when($unit_id, function ($q) use ($unit_id) { // Use `$unit_id` inside closure
                return $q->where('hr_unit', $unit_id);
            })
            ->whereIn('associate_id', $getEmployeeIds)
            ->where('date', $date)
            ->get()->keyBy('associate_id');

        $holiday = DB::table('holiday_roaster')
                        ->whereIn('as_id', $getEmployeeIds)
                        ->where('date', $date)
                        ->get()->keyBy('as_id');


        $attendData = [];
        if(!empty($unit_id)){
            $tb = get_att_table($unit_id);
            $tableName =  $tb . ' AS a';
            $attData = DB::table($tableName);
            $attendData =  $attData->whereIn('as_id', $as_ids)->whereBetween('a.in_time', [date('Y-m-d', strtotime($date)) . " " . "00:00:00", date('Y-m-d', strtotime($date)) . " " . "23:59:59"])
                ->get()->keyBy('as_id');
        }else{
            $unitList = unit_by_id();

            foreach($unitList as $unit){
                // dd($unit);
                $tb = get_att_table($unit['hr_unit_id']);
                $tableName =  $tb . ' AS a';
                $attData = DB::table($tableName);
                $attendData [] =  $attData->whereIn('as_id', $as_ids)->whereBetween('a.in_time', [date('Y-m-d', strtotime($date)) . " " . "00:00:00", date('Y-m-d', strtotime($date)) . " " . "23:59:59"])
                    ->get()->keyBy('as_id');
                    // dd($attendData);
            }

        }


        // dd($attendData);
        $attendData = collect($attendData)
        ->flatten(1)
        ->keyBy('as_id') // Call keyBy before converting to an array
        ->toArray(); // Convert to an array at the end



        collect($matrixData)->map(function ($q) use ($employeeQuery, $hr_absent, $attendData, $floorList, $holiday, $lines) {
            collect($q)->map(function ($a) use ($employeeQuery, $hr_absent, $attendData, $floorList, $holiday, $lines) {
                $emplyInfo = isset($employeeQuery[$a->employee_id]) ? $employeeQuery[$a->employee_id] : [];
                $a->absent_text = isset($hr_absent[$a->employee_id]) ? 'A' : '';
                $a->absent = isset($hr_absent[$a->employee_id]) ? 1 : 0;
                $a->holiday = isset($holiday[$a->employee_id]) ? 1 : 0;
                $floor = null;
                if($emplyInfo){
                    $a->present = isset($attendData[$emplyInfo->as_id]) ? 1 : 0;
                    $a->present_text = isset($attendData[$emplyInfo->as_id]) ? 'P' : '';
                    $a->attendance = isset($attendData[$emplyInfo->as_id]) ? 'P' : 'A';
                    $floor = $floorList[$emplyInfo->as_floor_id] ?? null;
                    $a->lineNo = $lines[$emplyInfo->as_line_id]['name'] ?? null;
                }else{
                    $a->present = 2;
                    $a->present_text = '';
                    $a->attendance = 1;
                    $a->lineNo = '';
                }
                if( $a->present == 0){
                    $a->absent = 1;
                }

                $a->grade = $a->grade_name ?? 'N/A';
                $a->designation = $a->hr_designation_name ?? 'N/A';
                $a->machine = $a->noom;

                if (!empty($floor)) {
                    $a->line = $a->lineNo . '(' .  $floor . ')';
                } else {
                    $a->line = '';
                }
                return $a;
            });
            return $q;
        });



        collect($data)->map(function ($q) use ($matrixData, $employeeIds) {
            $mDatas = isset($matrixData[$q->id]) ? $matrixData[$q->id] : [];

            // $mData = collect($mDatas)->whereIn('employee_id', $employeeIds)->toArray();
            $mData = collect($mDatas)->whereIn('employee_id', $employeeIds)->unique('employee_id')->values()->toArray();


            $q->number_of_employees = count($mData);
            $q->number_of_presents = collect($mData)->where('present', 1)->count('id');
            $q->number_of_absents = collect($mData)->where('absent', 1)->count('id');
            $q->employee_row = $mData;

            return $q;
        });

        // dd($data);
        return response()->json($data);
    }

    public function operationListGet($master_id)
    {
        $data['operationList'] = DB::table('mbm_ie.skill_matrix_details as smd')
            ->leftJoin('mbm_ie.operation_libraries as ol', 'smd.operation_id', 'ol.id')
            ->select('ol.id', 'smd.master_id as master_id', 'ol.operation_name')
            ->where('smd.master_id', $master_id)
            ->get();

        return response()->json($data);
    }

    public function indexOld()
    {
        $data['worker_associate'] = DB::table('mbm_ie.skill_matrix_master as a')
            ->leftJoin('hr_as_basic_info as b', 'a.temp_id', 'b.worker_id')
            ->whereNotNull('a.temp_id')
            ->pluck('b.associate_id', 'a.id');

        $data['process_grade'] = DB::table('process_grades')->select('id', 'grade_name as name')->get();

        $data['employees'] = DB::table('hr_worker_recruitment as h')
            ->leftJoin('hr_section as s', 'h.worker_section_id', 's.hr_section_id')
            ->leftJoin('hr_subsection as b', 'h.worker_subsection_id', 'b.hr_subsec_id')
            ->leftJoin('hr_designation as d', 'h.worker_designation_id', 'd.hr_designation_id')
            ->leftJoin('hr_unit as u', 'h.worker_unit_id', 'u.hr_unit_id')
            ->select(
                'h.revision_status',
                'h.worker_id as associate_id',
                'h.worker_name as as_name',
                'h.worker_contact',
                DB::raw('CONCAT(h.worker_name," - ",h.worker_contact) as employee_name'),
                'h.worker_nid',
                'd.hr_designation_name',
                's.hr_section_name',
                'b.hr_subsec_name',
                'u.hr_unit_short_name',
                'h.worker_doj AS as_doj',
                DB::raw('null as emp_adv_info_work_exp'),
                DB::raw('null as ben_current_salary'),
                DB::raw('null as hr_line_name'),
                'h.worker_unit_id as as_unit_id',
                'h.worker_designation_id as as_designation_id',
                'h.worker_contact as as_contact'
            )
            // ->where('h.worker_doctor_acceptance',1)
            ->whereIn('u.hr_unit_id', auth()->user()->unit_permissions())
            // ->whereNotIn('h.worker_id', $employeesMinus)
            ->get();

        $data['machines'] = DB::table('mbm_ie.machine_library')->select('id', 'machine_short_name')->get();
        $data['operations'] = DB::table('mbm_ie.operation_libraries')->select('id', 'operation_name')->get();
        $data['hr_designation'] = DB::table('hr_designation')->select('hr_designation_id', 'hr_designation_name')->whereIn('hr_designation_id', [298, 374, 398])->get();
        $data['designation'] = DB::table('hr_designation')->select('hr_designation_id', 'hr_designation_name')->whereIn('hr_designation_id', [298, 374, 398])->pluck('hr_designation_name', 'hr_designation_id');
        $data['hr_section'] = DB::table('hr_section')->select('hr_section_id', 'hr_section_name')->get();
        $data['hr_subsection'] = DB::table('hr_subsection')->select('hr_subsec_id', 'hr_subsec_name')->get();
        $data['hr_units'] = DB::table('hr_unit')->select('hr_unit_id', 'hr_unit_short_name')->whereIn('hr_unit_id', auth()->user()->unit_permissions())->whereNotIn('hr_unit_id', [4, 5, 8, 9, 16])->get();
        $data['current_date'] = date('Y-m-d');
        $data['point'] = DB::table('mbm_ie.operation_libraries as op')
            ->select('op.*', 'pep.*', 'op.id as op_id', 'pep.id as pep_id')
            ->leftJoin('mbm_ie.process_efficiency_point as pep', 'op.operation_type', 'pep.operation_type')
            ->get();
        $data['lines'] = DB::table('hr_line as l')
            ->join('hr_floor as f', 'l.hr_line_floor_id', 'f.hr_floor_id')
            ->join('hr_unit as u', 'l.hr_line_unit_id', 'u.hr_unit_id')
            ->selectRaw("l.hr_line_id as line_id,CONCAT(CONCAT(l.hr_line_name,' (',f.hr_floor_name),')')as line_name,u.hr_unit_short_name as unit")
            ->where('l.hr_line_unit_id', '<>', 5)
            ->where('l.opr_id', 2)
            ->orderBy('l.hr_line_floor_id')
            ->orderBy('l.hr_line_id')
            ->get()
            ->groupBy('unit');

        return view('machine_inventory.skill-matrix.index', compact('data'));
    }

    public function list_data(Request $request)
    {
        $data['type'] = 'error';
        try {
            $limit = 15;
            if ($request->has('limit') && !empty($request->limit)) {
                $limit = $request->limit == "All" ? -1 : $request->limit;
            }
            $from_date = $to_date = "";
            $from_efficiency = $to_efficiency = "";
            $employee_id = $request->has('employee_id') && !empty($request->employee_id) ? $request->employee_id : '';

            $name = $request->has('name') && !empty($request->name) ? $request->name : '';
            $contact_no = $request->has('contact_no') && !empty($request->contact_no) ? $request->contact_no : '';
            $unit_id = $request->has('unit_id') && !empty($request->unit_id) ? $request->unit_id : '';
            $designation_id = $request->has('designation_id') && !empty($request->designation_id) ? $request->designation_id : '';
            $department_id = $request->has('department_id') && !empty($request->department_id) ? $request->department_id : '';
            $line_id = $request->has('line_id') && !empty($request->line_id) ? $request->line_id : '';
            $grade_id = $request->has('grade_id') && !empty($request->grade_id) ? $request->grade_id : '';
            $pg_id = $request->has('pg_id') && !empty($request->pg_id) ? $request->pg_id : '';

            if ($request->has('from_date') && $request->has('to_date')) {
                if (!empty($request->from_date) && !empty($request->to_date)) {
                    $from_date = $request->from_date;
                    $to_date = $request->to_date;
                }
            }
            if ($request->has('from_efficiency') && $request->has('to_efficiency')) {
                if (!empty($request->from_efficiency) && !empty($request->to_efficiency)) {
                    $from_efficiency = $request->from_efficiency;
                    $to_efficiency = $request->to_efficiency;
                }
            }

            $query = DB::table('mbm_ie.skill_matrix_master as sm')
                ->leftJoin('hr_designation as d', 'sm.designation_id', 'd.hr_designation_id')
                ->leftJoin('hr_grade as g', 'd.grade_id', 'g.id')
                ->select('sm.*', 'g.grade_name')
                ->when($employee_id, function ($q) use ($employee_id) {
                    $q->where('sm.employee_id', 'LIKE', "%{$employee_id}%");
                })
                ->when($from_efficiency && $to_efficiency, function ($q) use ($from_efficiency, $to_efficiency) {
                    $q->whereBetween('sm.average_efficiency', [$from_efficiency, $to_efficiency]);
                })
                ->when($name, function ($q) use ($name) {
                    $q->where('sm.name', 'LIKE', "%{$name}%");
                })
                ->when($contact_no, function ($q) use ($contact_no) {
                    $q->where('sm.contract_no', 'LIKE', "%{$contact_no}%");
                })
                ->when($line_id, function ($q) use ($line_id) {
                    $q->where('sm.line_id', 'LIKE', "%{$line_id}%");
                })
                ->when($unit_id, function ($q) use ($unit_id) {
                    $q->where('sm.unit_id', $unit_id);
                })
                ->when(!$unit_id, function ($q) {
                    $q->whereIn('sm.unit_id', auth()->user()->unit_permissions());
                })
                ->when($designation_id, function ($q) use ($designation_id) {
                    $q->where('sm.designation_id', $designation_id);
                })
                ->when($designation_id, function ($q) use ($designation_id) {
                    $q->where('sm.designation_id', $designation_id);
                })
                ->when($grade_id, function ($q) use ($grade_id) {
                    $q->where('g.grade_name', $grade_id);
                })
                ->when($pg_id, function ($q) use ($pg_id) {
                    $q->where('sm.pg_id', 'LIKE', "%{$pg_id}%");
                })
                ->when($from_date && $to_date, function ($q) use ($from_date, $to_date) {
                    $q->whereBetween('sm.doj', [$from_date, $to_date]);
                })
                ->orderByDesc('sm.id')->get();
            // dd( $query[200]);

            if ($request->excel == 'download') {
                $associates = DB::table('mbm_ie.skill_matrix_master as a')
                    ->leftJoin('hr_as_basic_info as b', 'a.temp_id', 'b.worker_id')
                    ->whereNotNull('a.temp_id')
                    ->pluck('b.associate_id', 'a.id');
                $filename = 'skill-matrix-list.xlsx';
                $exportedFilePath = (new FastExcel($query->get()))->export($filename, function ($row) use ($associates) {
                    if ($row->employee_id) {
                        $data = DB::table('hr_as_basic_info as h')
                            ->leftJoin('hr_designation as d', 'h.as_designation_id', 'd.hr_designation_id')
                            ->leftJoin('hr_as_adv_info as a', 'h.associate_id', 'a.emp_adv_info_as_id')
                            ->leftJoin('hr_section as s', 'h.as_section_id', 's.hr_section_id')
                            ->leftJoin('hr_subsection as ss', 'h.as_subsection_id', 'ss.hr_subsec_id')
                            ->leftJoin('hr_grade as g', 'd.grade_id', 'g.id')
                            ->leftJoin('hr_unit as u', 'h.as_unit_id', 'u.hr_unit_id')
                            ->select(
                                'h.as_name as name',
                                'h.worker_id',
                                'd.hr_designation_name as designation',
                                'h.as_doj as doj',
                                's.hr_section_name as section',
                                'ss.hr_subsec_name as sub_section',
                                'h.as_unit_id as unit_id',
                                'u.hr_unit_short_name as unit',
                                'h.as_contact as contact',
                                'g.grade_name'
                            )
                            ->where('h.associate_id', $row->employee_id)
                            ->first();
                    } else {
                        // dd('ok');
                        $data = DB::table('hr_worker_recruitment as h')
                            ->leftJoin('hr_section as s', 'h.worker_section_id', 's.hr_section_id')
                            ->leftJoin('hr_subsection as b', 'h.worker_subsection_id', 'b.hr_subsec_id')
                            ->leftJoin('hr_designation as d', 'h.worker_designation_id', 'd.hr_designation_id')
                            ->leftJoin('hr_grade as g', 'd.grade_id', 'g.id')
                            ->leftJoin('hr_unit as u', 'h.worker_unit_id', 'u.hr_unit_id')
                            ->select(
                                'h.worker_name as name',
                                'h.worker_id',
                                'h.worker_contact as contact',
                                'd.hr_designation_name as designation',
                                's.hr_section_name as section',
                                'b.hr_subsec_name as sub_section',
                                'u.hr_unit_short_name as unit',
                                'h.as_unit_id as unit_id',
                                'h.worker_doj as doj',
                                'g.grade_name'
                            )
                            ->where('h.worker_id', $row->temp_id)
                            ->first();
                    }



                    if ($data) {
                        $row->name = $data->name ?? '';
                        $row->worker_id = $data->worker_id ?? '';
                        $row->designation = $data->designation ?? '';
                        $row->doj = $data->doj ?? '';
                        $row->contact = $data->contact ?? '';
                        $row->section = $data->section ?? '';
                        $row->sub_section = $data->sub_section ?? '';
                        $row->grade_name = $data->grade_name ?? '';
                        $row->unit = $data->unit ?? '';
                    } else {
                        $data = DB::table('hr_as_basic_info as h')
                            ->leftJoin('hr_designation as d', 'h.as_designation_id', 'd.hr_designation_id')
                            ->leftJoin('hr_as_adv_info as a', 'h.associate_id', 'a.emp_adv_info_as_id')
                            ->leftJoin('hr_section as s', 'h.as_section_id', 's.hr_section_id')
                            ->leftJoin('hr_subsection as ss', 'h.as_subsection_id', 'ss.hr_subsec_id')
                            ->leftJoin('hr_unit as u', 'h.as_unit_id', 'u.hr_unit_id')
                            ->select(
                                'h.as_name as name',
                                'h.worker_id',
                                'd.hr_designation_name as designation',
                                'h.as_doj as doj',
                                's.hr_section_name as section',
                                'ss.hr_subsec_name as sub_section',
                                'u.hr_unit_short_name as unit',
                                'h.as_contact as contact'
                            )
                            ->where('h.worker_id', $row->temp_id)
                            ->first();

                        $row->name = $data->name ?? '';
                        $row->worker_id = $data->worker_id ?? '';
                        $row->designation = $data->designation ?? '';
                        $row->doj = $data->doj ?? '';
                        $row->contact = $data->contact ?? '';
                        $row->section = $data->section ?? '';
                        $row->sub_section = $data->sub_section ?? '';
                        $row->grade_name = $data->grade_name ?? '';
                        $row->unit = $data->unit ?? '';
                    }
                    return [
                        'Unit' => $row->unit,
                        'Employee ID' => $row->employee_id ?? $associates[$row->id] ?? $row->worker_id,
                        'Name' => $row->name,
                        'Contact No.' => $row->contact,
                        'Grade' => $row->grade_name,
                        'Process Grade' => $row->process_grade,
                        'Designation' => $row->designation,
                        'Section' => $row->section,
                        'Sub Section' => $row->sub_section,
                        'DOJ' => $row->doj,
                        'Avg. Efficiency' => $row->average_efficiency,
                        'Total Earn Point' => $row->total_earn_point,
                        'No. Of Machine' => $row->noom,
                        'No. Of Operation' => $row->noop,
                        'Line No.' => $row->line_no,
                        'Last Update Date' => $row->last_update_date,
                    ];
                });
                $explodedPath = explode('/', $exportedFilePath);
                $fileName = $explodedPath[count($explodedPath) - 1];
                return response()->json(['download' => config('app.url') . '/' . $fileName]);
            }

            if ($limit == -1) {
                $limit = $query->count();
            }

            $query = $query->paginate($limit);


            $data = tap($query, function ($q) use ($name, $contact_no, $unit_id, $designation_id, $from_date, $to_date) {
                $q->getCollection()->transform(function ($value) use ($name, $contact_no, $unit_id, $designation_id, $from_date, $to_date) {

                    if ($value->employee_id) {
                        $data = DB::table('hr_as_basic_info as h')
                            ->leftJoin('hr_designation as d', 'h.as_designation_id', 'd.hr_designation_id')
                            ->leftJoin('hr_as_adv_info as a', 'h.associate_id', 'a.emp_adv_info_as_id')
                            ->leftJoin('hr_section as s', 'h.as_section_id', 's.hr_section_id')
                            ->leftJoin('hr_subsection as ss', 'h.as_subsection_id', 'ss.hr_subsec_id')
                            ->leftJoin('hr_grade as g', 'd.grade_id', 'g.id')
                            ->leftJoin('hr_unit as u', 'h.as_unit_id', 'u.hr_unit_id')
                            ->select(
                                'h.as_name as name',
                                'h.worker_id',
                                'd.hr_designation_name as designation',
                                'h.as_doj as doj',
                                's.hr_section_name as section',
                                'ss.hr_subsec_name as sub_section',
                                'u.hr_unit_short_name as unit',
                                'h.as_contact as contact',
                                'g.grade_name'
                            )
                            ->where('h.associate_id', $value->employee_id)
                            ->first();
                    } else {
                        // dd('ok');
                        $data = DB::table('hr_worker_recruitment as h')
                            ->leftJoin('hr_section as s', 'h.worker_section_id', 's.hr_section_id')
                            ->leftJoin('hr_subsection as b', 'h.worker_subsection_id', 'b.hr_subsec_id')
                            ->leftJoin('hr_designation as d', 'h.worker_designation_id', 'd.hr_designation_id')
                            ->leftJoin('hr_grade as g', 'd.grade_id', 'g.id')
                            ->leftJoin('hr_unit as u', 'h.worker_unit_id', 'u.hr_unit_id')
                            ->select(
                                'h.worker_name as name',
                                'h.worker_id',
                                'h.worker_contact as contact',
                                'd.hr_designation_name as designation',
                                's.hr_section_name as section',
                                'b.hr_subsec_name as sub_section',
                                'u.hr_unit_short_name as unit',
                                'h.worker_doj as doj',
                                'g.grade_name'
                            )
                            ->where('h.worker_id', $value->temp_id)
                            ->first();
                    }



                    if ($data) {
                        $value->name = $data->name ?? '';
                        $value->worker_id = $data->worker_id ?? '';
                        $value->designation = $data->designation ?? '';
                        $value->doj = $data->doj ?? '';
                        $value->contact = $data->contact ?? '';
                        $value->section = $data->section ?? '';
                        $value->sub_section = $data->sub_section ?? '';
                        $value->grade_name = $data->grade_name ?? '';
                        $value->unit = $data->unit ?? '';
                        return $value;
                    } else {
                        $data = DB::table('hr_as_basic_info as h')
                            ->leftJoin('hr_designation as d', 'h.as_designation_id', 'd.hr_designation_id')
                            ->leftJoin('hr_as_adv_info as a', 'h.associate_id', 'a.emp_adv_info_as_id')
                            ->leftJoin('hr_section as s', 'h.as_section_id', 's.hr_section_id')
                            ->leftJoin('hr_subsection as ss', 'h.as_subsection_id', 'ss.hr_subsec_id')
                            ->leftJoin('hr_unit as u', 'h.as_unit_id', 'u.hr_unit_id')
                            ->select(
                                'h.as_name as name',
                                'h.worker_id',
                                'd.hr_designation_name as designation',
                                'h.as_doj as doj',
                                's.hr_section_name as section',
                                'ss.hr_subsec_name as sub_section',
                                'u.hr_unit_short_name as unit',
                                'h.as_contact as contact'
                            )
                            ->where('h.worker_id', $value->temp_id)
                            ->first();

                        $value->name = $data->name ?? '';
                        $value->worker_id = $data->worker_id ?? '';
                        $value->designation = $data->designation ?? '';
                        $value->doj = $data->doj ?? '';
                        $value->contact = $data->contact ?? '';
                        $value->section = $data->section ?? '';
                        $value->sub_section = $data->sub_section ?? '';
                        $value->grade_name = $data->grade_name ?? '';
                        $value->unit = $data->unit ?? '';
                        return $value;
                    }
                    return null;
                })->filter()->values();
                return $q;
            })->filter()->values();

            return SkillMatrixResource::collection($query);
        } catch (\Throwable $th) {
            $data['message'] = $th->getMessage();
            return response()->json($data);
        }
    }
    public function employee_list(Request $request)
    {

        $search_text = $request->search;

        // $employeesMinus = DB::table('mbm_ie.skill_matrix_master')->whereNotNull('temp_id')->pluck('temp_id');
        if ($request->type == true) {
            $employees = DB::table('hr_worker_recruitment as h')
                ->leftJoin('hr_section as s', 'h.worker_section_id', 's.hr_section_id')
                ->leftJoin('hr_subsection as b', 'h.worker_subsection_id', 'b.hr_subsec_id')
                ->leftJoin('hr_designation as d', 'h.worker_designation_id', 'd.hr_designation_id')
                ->leftJoin('hr_unit as u', 'h.worker_unit_id', 'u.hr_unit_id')
                ->select(
                    'h.revision_status',
                    'h.worker_id as associate_id',
                    'h.worker_name as as_name',
                    'h.worker_contact',
                    DB::raw("CONCAT(h.worker_name,' - ',h.worker_contact,' (',d.hr_designation_name,')') as employee_name"),
                    'h.worker_nid',
                    'd.hr_designation_name',
                    's.hr_section_name',
                    'b.hr_subsec_name',
                    'u.hr_unit_short_name',
                    'h.worker_doj AS as_doj',
                    DB::raw('null as emp_adv_info_work_exp'),
                    DB::raw('null as ben_current_salary'),
                    DB::raw('null as hr_line_name'),
                    DB::raw('null as as_line_id'),
                    'h.worker_unit_id as as_unit_id',
                    'h.worker_designation_id as as_designation_id',
                    'h.worker_contact as as_contact'
                )
                ->where(function ($q) use ($search_text) {
                    $q->where('h.worker_name', 'LIKE', "%{$search_text}%")
                        ->orWhere('h.worker_contact', 'LIKE', "%{$search_text}%");
                })
                // ->where('h.worker_doctor_acceptance',1)
                ->whereIn('u.hr_unit_id', auth()->user()->unit_permissions())
                // ->whereNotIn('h.worker_id', $employeesMinus)
                ->get();
        } else {



            // $textLent = strlen($search_text);
            // if ($textLent <= 5) {
            //     $employees = DB::table('hr_worker_recruitment as r')
            //         ->select('r.worker_id as associate_id', 'r.worker_name', DB::raw('CONCAT(r.worker_id, " - ", r.worker_name) as employee_name'))
            //         ->where(function ($query) use ($search_text) {
            //             $query->where('r.worker_id', 'like', "%{$search_text}%")
            //                 ->orWhere('r.worker_name', 'like', "%{$search_text}%");
            //         })
            //         ->get();
            // } else {

                $employees = DB::table('hr_as_basic_info as h')
                    ->leftJoin('hr_designation as d', 'h.as_designation_id', 'd.hr_designation_id')
                    ->leftJoin('hr_as_adv_info as a', 'h.associate_id', 'a.emp_adv_info_as_id')
                    ->leftJoin('hr_benefits as b', 'h.associate_id', 'b.ben_as_id')
                    ->leftJoin('hr_unit as u', 'h.as_unit_id', 'u.hr_unit_id')
                    ->leftJoin('hr_line as l', 'h.as_line_id', 'l.hr_line_id')
                    ->select(
                        'h.associate_id',
                        'h.as_name',
                        'b.ben_current_salary',
                        DB::raw("CONCAT(h.as_name,' - ',h.associate_id,' (',d.hr_designation_name,')') as employee_name"),
                        'd.hr_designation_name',
                        'a.emp_adv_info_work_exp',
                        'h.as_doj',
                        'u.hr_unit_short_name',
                        'l.hr_line_name','h.as_line_id',
                        'h.as_unit_id',
                        'h.as_designation_id',
                        'h.as_contact',
                        'd.hr_designation_grade'
                    )
                    ->where(function ($q) use ($search_text) {
                        $q->where('h.as_name', 'LIKE', "%{$search_text}%")
                            ->orWhere('h.associate_id', 'LIKE', "%{$search_text}%");
                    })
                    ->where('h.as_status', 1)
                    ->whereIn('u.hr_unit_id', auth()->user()->unit_permissions())
                    ->get();
            // }

        }

        return response()->json($employees);
    }

    public function store(Request $request)
    {
        $data['type'] = 'error';
        DB::beginTransaction();
        try {
            $flag = false;
            if ($request->employee_type == true) {
                $flag = DB::table('mbm_ie.skill_matrix_master')->where('temp_id', $request->employee_id)->exists();
                $collection = collect($request->all())->only([
                    'noom',
                    'noop',
                    'line_no',
                    'line_id',
                    'last_update_date',
                    'average_efficiency',
                    'total_earn_point',
                    'new_emp_designation_id',
                    'new_employee_salary',
                    'doj',
                    'unit_id',
                    'name',
                    'designation_id',
                    'contract_no',
                    'process_grade',

                ])
                    ->merge(['temp_id' => $request->employee_id, 'created_by' => auth()->user()->id])
                    ->all();
                $empTypeId = null;
                if ($request->new_emp_designation_id != null) {
                    $designationData = designation_by_id();
                    $empTypeId = $designationData[$request->new_emp_designation_id]['hr_designation_emp_type'];
                }
                DB::table('hr_worker_recruitment')->where('worker_id', $request->employee_id)
                    ->update([
                        'worker_salary' => $request->new_employee_salary,
                        'worker_designation_id' => $request->new_emp_designation_id,
                        'worker_emp_type_id' => $empTypeId,
                        'revision_status' => 1,
                        'ie_status' => 1
                    ]);
            } else {

                $flag = DB::table('mbm_ie.skill_matrix_master')->where('employee_id', $request->employee_id)->exists();
                $pg_id = collect($request->skills)->whereNotNull('pg_id')->count() > 0 ? collect($request->skills)->whereNotNull('pg_id')->first()['pg_id'] : null;

                if (empty($request->designation_id)) {
                    $designation_id = $request->new_emp_designation_id;
                } else {
                    $designation_id = $request->designation_id;
                }
                $collection = collect($request->all())->only([
                    'employee_id',
                    'line_id',
                    'noom',
                    'noop',
                    'line_no',
                    'last_update_date',
                    'average_efficiency',
                    'proposed_increment',
                    'proposed_grade_id',
                    'proposed_gross_salary',
                    'total_earn_point',
                    'doj',
                    'unit_id',
                    'name',
                    'designation_id',
                    'contract_no',
                    'process_grade'
                ])
                    ->merge(['pg_id' => $pg_id, 'designation_id' => $designation_id, 'created_by' => auth()->user()->id])
                    ->all();
            }

            if (!$flag) {
                $master = SkillMatrixMaster::create($collection);
                if ($master) {
                    if ($request->has('skills') && count($request->skills) > 0) {
                        $skills = [];
                        foreach ($request->skills as $key => $value) {
                            $skills[] = collect($value)->merge(['master_id' => $master->id, 'created_by' => auth()->user()->id])->all();
                        }
                        if (count($skills) > 0) {
                            SkillMatrixDetail::insert($skills);
                        }
                    }

                    if(!empty($master->line_id))
                    {
                        $lineData = DB::table('hr_line')->where('hr_line_id',$master->line_id)->first();
                        if($lineData)
                        {
                            $hrStation = DB::table('hr_station')->where('associate_id',$master->employee_id)->latest()->first();

                            if($hrStation)
                            {
                                $start_date = date("Y-m-d",strtotime($hrStation->start_date));
                                $end_date = $start_date == date("Y-m-d") ? date("Y-m-d 00:00:00") : date("Y-m-d 00:00:00",strtotime('-1 day'));
                                DB::table('hr_station')->where('station_id',$hrStation->station_id)->update(['end_date' => $end_date,'updated_by'=>auth()->user()->id,'updated_at' => date('Y-m-d H:i:s')]);
                                DB::table('hr_station')->insert([
                                'associate_id' => $request->employee_id,
                                'unit_id' => $lineData->hr_line_unit_id,
                                'changed_floor' => $lineData->hr_line_floor_id,
                                'changed_line' => $lineData->hr_line_id,
                                'start_date' => date('Y-m-d 00:00:00'),
                                'created_by'=>auth()->user()->id,
                                'created_at' => date('Y-m-d H:i:s')
                                ]);
                            }else{
                                DB::table('hr_station')->insert([
                                'associate_id' => $request->employee_id,
                                'unit_id' => $lineData->hr_line_unit_id,
                                'changed_floor' => $lineData->hr_line_floor_id,
                                'changed_line' => $lineData->hr_line_id,
                                'start_date' => date('Y-m-d 00:00:00'),
                                'created_by'=>auth()->user()->id,
                                'created_at' => date('Y-m-d H:i:s')
                                ]);
                            }
                        }
                    }

                    $data['type'] = 'success';
                    $data['message'] = 'Data has been saved successfully';
                } else {
                    $data['message'] = 'Failed to save data!';
                }
            } else {
                $data['message'] = 'This employee skill matrix data already submitted for this month!';
            }

            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    public function edit(int $id)
    {

        $data['type'] = 'success';
        try {
            $master = DB::table('mbm_ie.skill_matrix_master as s')
                ->leftJoin('hr_designation as pd', 's.proposed_grade_id', 'pd.hr_designation_id')
                ->where('s.id', $id)
                ->select('s.*', 'pd.hr_designation_name as proposed_designation')
                ->first();

            if ($master->employee_id) {
                $info = DB::table('hr_as_basic_info as h')
                    ->leftJoin('hr_designation as d', 'h.as_designation_id', 'd.hr_designation_id')
                    ->leftJoin('hr_as_adv_info as a', 'h.associate_id', 'a.emp_adv_info_as_id')
                    ->leftJoin('hr_benefits as b', 'h.associate_id', 'b.ben_as_id')
                    ->leftJoin('hr_unit as u', 'h.as_unit_id', 'u.hr_unit_id')
                    ->select('h.associate_id', 'h.as_name', 'd.hr_designation_name', 'a.emp_adv_info_work_exp', 'h.as_doj', 'b.ben_current_salary', 'u.hr_unit_short_name', 'h.as_contact as contact', 'd.hr_designation_grade')
                    ->where('h.associate_id', $master->employee_id)
                    ->first();
            } else {
                $info = DB::table('hr_worker_recruitment as h')
                    ->leftJoin('hr_section as s', 'h.worker_section_id', 's.hr_section_id')
                    ->leftJoin('hr_subsection as b', 'h.worker_subsection_id', 'b.hr_subsec_id')
                    ->leftJoin('hr_designation as d', 'h.worker_designation_id', 'd.hr_designation_id')
                    ->leftJoin('hr_unit as u', 'h.worker_unit_id', 'u.hr_unit_id')
                    ->select(
                        'h.worker_id as associate_id',
                        'h.worker_name as as_name',
                        'h.worker_contact',
                        'h.worker_nid',
                        'd.hr_designation_name',
                        's.hr_section_name',
                        'b.hr_subsec_name',
                        'u.hr_unit_short_name',
                        'h.worker_doj AS as_doj',
                        DB::raw('null as emp_adv_info_work_exp'),
                        DB::raw('null as ben_current_salary'),
                        'h.worker_contact as contact'
                    )
                    ->where('h.worker_id', $master->temp_id)
                    ->first();

                if (empty($info)) {
                    $info = DB::table('hr_as_basic_info as h')
                        ->leftJoin('hr_designation as d', 'h.as_designation_id', 'd.hr_designation_id')
                        ->leftJoin('hr_as_adv_info as a', 'h.associate_id', 'a.emp_adv_info_as_id')
                        ->leftJoin('hr_benefits as b', 'h.associate_id', 'b.ben_as_id')
                        ->leftJoin('hr_unit as u', 'h.as_unit_id', 'u.hr_unit_id')
                        ->select('h.associate_id', 'h.as_name', 'd.hr_designation_name', 'a.emp_adv_info_work_exp', 'h.as_doj', 'b.ben_current_salary', 'u.hr_unit_short_name', 'h.as_contact as contact', 'd.hr_designation_grade')
                        ->where('h.worker_id', $master->temp_id)
                        ->first();
                }
            }
            $data['master'] = collect($master)->merge($info);
            $data['details'] = DB::table('mbm_ie.skill_matrix_details')->where('master_id', $id)->get();
            $data['type'] = "success";
        } catch (\Throwable $th) {
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    public function update(Request $request, int $id)
    {
        $data['type'] = 'error';
        DB::beginTransaction();
        try {
            $master = SkillMatrixMaster::find($id);
            $pg_id = collect($request->skills)->whereNotNull('pg_id')->count() > 0 ? collect($request->skills)->whereNotNull('pg_id')->first()['pg_id'] : null;
            if ($request->employee_type == false) {
                $collection = collect($request->all())->only([
                    'noom',
                    'noop',
                    'line_id',
                    'last_update_date',
                    'average_efficiency',
                    'proposed_increment',
                    'proposed_grade_id',
                    'proposed_gross_salary',
                    'total_earn_point'
                ])
                    ->merge(['pg_id' => $pg_id, 'updated_by' => auth()->user()->id])
                    ->all();

                if(!empty($request->line_id) && ($request->line_id != $master->line_id))
                {
                    $lineData = DB::table('hr_line')->where('hr_line_id',$request->line_id)->first();
                    if($lineData)
                    {
                        $hrStation = DB::table('hr_station')->where('associate_id',$request->employee_id)->latest()->first();

                        if($hrStation)
                        {
                            $start_date = date("Y-m-d",strtotime($hrStation->start_date));
                            $end_date = $start_date == date("Y-m-d") ? date("Y-m-d 00:00:00") : date("Y-m-d 00:00:00",strtotime('-1 day'));
                            DB::table('hr_station')->where('station_id',$hrStation->station_id)->update(['end_date' => $end_date,'updated_by'=>auth()->user()->id,'updated_at' => date('Y-m-d H:i:s')]);
                            DB::table('hr_station')->insert([
                               'associate_id' => $request->employee_id,
                               'unit_id' => $lineData->hr_line_unit_id,
                               'changed_floor' => $lineData->hr_line_floor_id,
                               'changed_line' => $lineData->hr_line_id,
                               'start_date' => date('Y-m-d 00:00:00'),
                               'created_by'=>auth()->user()->id,
                                'created_at' => date('Y-m-d H:i:s')
                            ]);
                        }else{
                            DB::table('hr_station')->insert([
                               'associate_id' => $request->employee_id,
                               'unit_id' => $lineData->hr_line_unit_id,
                               'changed_floor' => $lineData->hr_line_floor_id,
                               'changed_line' => $lineData->hr_line_id,
                               'start_date' => date('Y-m-d 00:00:00'),
                               'created_by'=>auth()->user()->id,
                                'created_at' => date('Y-m-d H:i:s')
                            ]);
                        }
                    }
                }
            } else {
                $collection = collect($request->all())->only([
                    'noom',
                    'noop',
                    'line_id',
                    'last_update_date',
                    'average_efficiency',
                    'total_earn_point',
                    'new_emp_designation_id',
                    'new_employee_salary',
                    'doj',
                    'unit_id',
                    'name',
                    'designation_id',
                    'contract_no'
                ])
                    ->merge(['pg_id' => $pg_id, 'updated_by' => auth()->user()->id])
                    ->all();
                DB::table('hr_worker_recruitment')->where('worker_id', $request->associate_id)->update([
                    'worker_salary' => $request->new_employee_salary,
                    'worker_designation_id' => $request->new_emp_designation_id,
                    'revision_status' => 1,
                    'ie_status' => 1
                ]);


            }


            if ($master->update($collection)) {
                if ($request->has('skills') && count($request->skills) > 0) {
                    $old_details = collect(SkillMatrixDetail::where('master_id', $id)->pluck('id'))->all();
                    $new_details    = collect($request->skills)->pluck('id')->all();
                    $remove_details = array_diff($old_details, $new_details);
                    foreach ($request->skills as $key => $value) {
                        $details_collection = collect($value)->except([
                            'id',
                            'master_id',
                            "created_by",
                            "updated_by",
                            "created_at",
                            "updated_at"
                        ])->merge(['master_id' => $id]);
                        if (isset($value['id']) && !empty($value['id'])) {
                            SkillMatrixDetail::findOrFail($value['id'])->update(
                                $details_collection->merge(['updated_by' => auth()->user()->id])->all()
                            );
                        } else {
                            SkillMatrixDetail::create($details_collection->merge(['created_by' => auth()->user()->id])->all());
                        }
                    }
                    if (count($remove_details) > 0) {
                        SkillMatrixDetail::whereIn('id', $remove_details)->delete();
                    }
                }
                $data['type'] = 'success';
                $data['message'] = 'Data has been updated successfully';
            } else {
                $data['message'] = 'Failed to update data!';
            }

            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    public function show(int $id)
    {
        // $master = DB::table('mbm_ie.skill_matrix_master as sm')
        // ->leftJoin('hr_as_basic_info as h','sm.employee_id','h.associate_id')
        // ->leftJoin('hr_designation as d','h.as_designation_id','d.hr_designation_id')
        // ->leftJoin('hr_unit as u','h.as_unit_id','u.hr_unit_id')
        // ->leftJoin('hr_designation as pd','sm.proposed_grade_id','d.hr_designation_id')
        // ->leftJoin('hr_as_adv_info as a','sm.employee_id','a.emp_adv_info_as_id')
        // ->leftJoin('hr_benefits as b','h.associate_id','b.ben_as_id')
        // ->select('sm.employee_id', 'sm.temp_id', 'sm.average_efficiency', 'sm.noom', 'sm.noop', 'sm.line_no', DB::raw('DATE_FORMAT(sm.last_update_date,"%d-%b-%Y") as last_update_date'),
        // 'sm.proposed_increment', 'sm.proposed_gross_salary',
        // 'h.associate_id','h.as_name','d.hr_designation_name','pd.hr_designation_name as proposed_designation','a.emp_adv_info_work_exp',DB::raw('DATE_FORMAT(h.as_doj,"%d-%b-%Y") as doj'),'b.ben_current_salary','u.hr_unit_name as unit_name')
        // ->where('sm.id',$id)
        // ->first();

        $master = DB::table('mbm_ie.skill_matrix_master as s')
            ->leftJoin('hr_designation as pd', 's.proposed_grade_id', 'pd.hr_designation_id')
            ->leftJoin('hr_designation as nd', 's.new_emp_designation_id', 'nd.hr_designation_id')
            ->where('s.id', $id)
            ->select('s.*', 'pd.hr_designation_name as proposed_designation', 'nd.hr_designation_name as new_designation')
            ->first();

        // $master = DB::table('mbm_ie.skill_matrix_master as s')
        //     ->leftJoin('hr_designation as pd','s.proposed_grade_id','pd.hr_designation_id')
        //     ->where('s.id',$id)
        //     ->select('s.*','pd.hr_designation_name as proposed_designation')
        //     ->first();

        if ($master->employee_id) {
            $info = DB::table('hr_as_basic_info as h')
                ->leftJoin('hr_designation as d', 'h.as_designation_id', 'd.hr_designation_id')
                ->leftJoin('hr_as_adv_info as a', 'h.associate_id', 'a.emp_adv_info_as_id')
                ->leftJoin('hr_benefits as b', 'h.associate_id', 'b.ben_as_id')
                ->leftJoin('hr_unit as u', 'h.as_unit_id', 'u.hr_unit_id')
                ->select(
                    'h.associate_id',
                    'h.as_name',
                    'd.hr_designation_name',
                    'a.emp_adv_info_work_exp',
                    'h.as_doj',
                    'b.ben_current_salary',
                    'u.hr_unit_name as unit_name',
                    'u.hr_unit_short_name as unit',
                    'h.as_contact as contact'
                )
                ->where('h.associate_id', $master->employee_id)
                ->first();
        } else {
            $info = DB::table('hr_worker_recruitment as h')
                ->leftJoin('hr_section as s', 'h.worker_section_id', 's.hr_section_id')
                ->leftJoin('hr_subsection as b', 'h.worker_subsection_id', 'b.hr_subsec_id')
                ->leftJoin('hr_designation as d', 'h.worker_designation_id', 'd.hr_designation_id')
                ->leftJoin('hr_unit as u', 'h.worker_unit_id', 'u.hr_unit_id')
                ->select(
                    'h.worker_id as associate_id',
                    'h.worker_name as as_name',
                    'h.worker_contact',
                    'h.worker_nid',
                    'd.hr_designation_name',
                    's.hr_section_name',
                    'b.hr_subsec_name',
                    'u.hr_unit_name as unit_name',
                    'u.hr_unit_short_name as unit',
                    'h.worker_doj AS as_doj',
                    DB::raw('null as emp_adv_info_work_exp'),
                    DB::raw('null as ben_current_salary'),
                    'h.worker_contact as contact'
                )
                ->where('h.worker_id', $master->temp_id)
                ->first();

            if (empty($info)) {
                $info = DB::table('hr_as_basic_info as h')
                    ->leftJoin('hr_designation as d', 'h.as_designation_id', 'd.hr_designation_id')
                    ->leftJoin('hr_as_adv_info as a', 'h.associate_id', 'a.emp_adv_info_as_id')
                    ->leftJoin('hr_benefits as b', 'h.associate_id', 'b.ben_as_id')
                    ->leftJoin('hr_unit as u', 'h.as_unit_id', 'u.hr_unit_id')
                    ->select('h.associate_id', 'h.as_name', 'd.hr_designation_name', 'a.emp_adv_info_work_exp', 'h.as_doj', 'b.ben_current_salary', 'u.hr_unit_name as unit_name', 'u.hr_unit_short_name as unit', 'h.as_contact as contact')
                    ->where('h.worker_id', $master->temp_id)
                    ->first();
            }
        }
        $master = collect($master)->merge($info);
        $master['details'] = DB::table('mbm_ie.skill_matrix_details as d')
            ->leftJoin('mbm_ie.machine_library as m', 'd.machine_id', 'm.id')
            ->leftJoin('mbm_ie.operation_libraries as o', 'd.operation_id', 'o.id')
            ->select('d.*', 'm.machine_short_name', 'o.operation_name')
            ->where('d.master_id', $id)
            ->get();

        // dd($master);
        return response()->json($master);
    }

    public function employee_qrcode_scanner()
    {
        return view('machine_inventory.skill-matrix.qrcode-scanner');
    }

    public function employeeDataGet(Request $request)
    {

        $data['skill'] = DB::table('mbm_ie.skill_matrix_master as s')
        ->leftJoin('hr_as_basic_info as h','s.employee_id','h.associate_id')
        ->leftJoin('hr_designation as d','h.as_designation_id','d.hr_designation_id')
        ->whereRaw("COALESCE(s.employee_id, s.temp_id) = ?", [$request->search])
        ->selectRaw("s.*,COALESCE(s.employee_id, s.temp_id) as associate_id,
        CONCAT(s.name,' - ',COALESCE(s.employee_id, s.temp_id),' (',d.hr_designation_name,')') as employee_name")
        ->first();

                // dd([$request->search,$data['skill']]);
        if(!empty($data['skill'])){
            $data['details'] = DB::table('mbm_ie.skill_matrix_details as d')
                            ->leftJoin('mbm_ie.machine_library as m', 'd.machine_id', 'm.id')
                            ->leftJoin('mbm_ie.operation_libraries as o', 'd.operation_id', 'o.id')
                            ->select('d.*', 'm.machine_short_name', 'o.operation_name')
                            ->where('d.master_id', $data['skill']->id)
                            ->get();
            $data['max_eff_level'] =  $data['details']->max('efficiency_level');
            $data['type'] = 'success';
            return response()->json($data);
        }else{
            $data['type'] = 'error';
            $data['message'] = "This Worker ID is not found in the system!";
            return response()->json($data);
        }


    }
    public function skillMatrixDetailsStore(Request $request){
        $status = 'error';
        DB::beginTransaction();
        try {
            $date = date('Y-m-d');
            $master = $request->master_id ? SkillMatrixMaster::findOrFail($request->master_id) : null;
            if ($request->employee_type == true) {
                $collection = collect($request->all())->only([
                    'line_no',
                    'last_update_date',
                    'average_efficiency',
                    'total_earn_point',
                    'new_emp_designation_id',
                    'new_employee_salary',
                    'doj',
                    'unit_id',
                    'name',
                    'designation_id',
                    'contract_no',
                    'process_grade'
                ])
                ->merge(['temp_id' => $request->workerId,'last_update_date' => $date])
                ->all();
                $empTypeId = null;
                if ($request->new_emp_designation_id != null) {
                    $designationData = designation_by_id();
                    $empTypeId = $designationData[$request->new_emp_designation_id]['hr_designation_emp_type'];
                }
                $worker = DB::table('hr_worker_recruitment')->where('worker_id', $request->workerId)->first();
                DB::table('hr_worker_recruitment')->where('worker_id', $request->workerId)
                    ->update([
                        'worker_salary' => $request->new_employee_salary > 0 ? $request->new_employee_salary : $worker->worker_salary,
                        'worker_designation_id' => $request->new_emp_designation_id ? $request->new_emp_designation_id : $worker->worker_designation_id,
                        'worker_emp_type_id' => $empTypeId ? $empTypeId : $worker->worker_emp_type_id,
                        'revision_status' => 1,
                        'ie_status' => 1
                    ]);

            }else{
                if (empty($request->designation_id)) {
                    $designation_id = $request->new_emp_designation_id;
                } else {
                    $designation_id = $request->designation_id;
                }
                $collection = collect($request->all())->only([
                    'noom',
                    'noop',
                    'line_no',
                    'last_update_date',
                    'average_efficiency',
                    'proposed_increment',
                    'proposed_grade_id',
                    'proposed_gross_salary',
                    'total_earn_point',
                    'doj',
                    'unit_id',
                    'name',
                    'designation_id',
                    'contract_no',
                    'process_grade'
                ])
                ->merge(['employee_id'=>$request->workerId,'designation_id' => $designation_id,'last_update_date' => $date])
                ->all();
            }
            if($master)
            {
                $master->update(collect($collection)->merge(['updated_by' => auth()->user()->id])->all());
            }else{
                $master = SkillMatrixMaster::create(collect($collection)->merge(['created_by' => auth()->user()->id])->all());
            }
            $details = SkillMatrixDetail::create([
                'master_id' => $master->id,
                'machine_id' => $request->machine,
                'operation_id' => $request->operation,
                'assemble' => $request->smv,
                'cycle1' => $request->laps[0]['lap'] ?? 0,
                'cycle2' => $request->laps[1]['lap'] ?? 0,
                'cycle3' => $request->laps[2]['lap'] ?? 0,
                'cycle4' => $request->laps[3]['lap'] ?? 0,
                'cycle5' => $request->laps[4]['lap'] ?? 0,
                'average_cycle' => $request->avgTime,
                'efficiency_level' => $request->efficiency_level,
                'earn_point' => $request->earn_point,
                'pg_id' => $request->pg_id ?? null,
                'created_by' => auth()->user()->id,
            ]);
            if($details)
            {
                if($request->pg_id)
                {
                    SkillMatrixDetail::where('master_id', $master->id)->where('id','<>',$details->id)->update(['pg_id' => null]);
                }
                $details = SkillMatrixDetail::where('master_id', $master->id)->get();
                SkillMatrixMaster::findOrFail($master->id)->update([
                    'pg_id' => !empty($request->pg_id) ? $request->pg_id : $master->pg_id,
                    'noom' => $details->pluck('machine_id')->unique()->count(),
                    'noop' => $details->pluck('operation_id')->unique()->count(),
                    'average_efficiency' => round($details->sum('efficiency_level') / $details->count()),
                    'total_earn_point' => $details->sum('earn_point'),
                    'line_id' => $request->line ? $request->line : $master->line_id,
                    'updated_by' => auth()->user()->id
                ]);
                if(!empty($master->line_id) && !empty($master->employee_id))
                {
                    $lineData = DB::table('hr_line')->where('hr_line_id',$master->line_id)->first();
                    if($lineData)
                    {
                        $hrStation = DB::table('hr_station')->where('associate_id',$master->employee_id)->latest()->first();
                        if($hrStation)
                        {
                            $start_date = date("Y-m-d",strtotime($hrStation->start_date));
                            $end_date = $start_date == date("Y-m-d") ? date("Y-m-d 00:00:00") : date("Y-m-d 00:00:00",strtotime('-1 day'));
                            DB::table('hr_station')->where('station_id',$hrStation->station_id)->update(['end_date' => $end_date,'updated_by'=>auth()->user()->id,'updated_at' => date('Y-m-d H:i:s')]);
                            DB::table('hr_station')->insert([
                               'associate_id' => $master->employee_id,
                               'unit_id' => $lineData->hr_line_unit_id,
                               'changed_floor' => $lineData->hr_line_floor_id,
                               'changed_line' => $lineData->hr_line_id,
                               'start_date' => date('Y-m-d 00:00:00'),
                               'created_by'=>auth()->user()->id,
                               'created_at' => date('Y-m-d H:i:s')
                            ]);
                        }else{
                            DB::table('hr_station')->insert([
                               'associate_id' => $master->employee_id,
                               'unit_id' => $lineData->hr_line_unit_id,
                               'changed_floor' => $lineData->hr_line_floor_id,
                               'changed_line' => $lineData->hr_line_id,
                               'start_date' => date('Y-m-d 00:00:00'),
                               'created_by'=>auth()->user()->id,
                               'created_at' => date('Y-m-d H:i:s')
                            ]);
                        }
                    }
                }
                DB::commit();
                $status = 'success';
                $message = 'Data saved successfully';
                $statusCode = 201;
            }else{
                DB::rollBack();
                $statusCode = 422;
                $message = 'Faield to save';
            }

        } catch (\Exception $e) {
            DB::rollBack();
            $statusCode = 400;
            $message = $e->getMessage();
        }
        return response()->json(['status' => $status, 'message' => $message], $statusCode);
        // dd($data);
    }

    public function show_employee_id_wise_data($employee_id)
    {
        $data['type'] = 'error';
        try {
            $master = DB::table('hr_as_basic_info as h')
                ->join('mbm_ie.skill_matrix_master as sm', function ($join) {
                    $join->on('h.associate_id', '=', 'sm.employee_id')
                        ->orOn('h.worker_id', '=', 'sm.temp_id');
                })
                ->leftJoin('hr_designation as d', 'h.as_designation_id', '=', 'd.hr_designation_id')
                ->leftJoin('hr_unit as u', 'h.as_unit_id', '=', 'u.hr_unit_id')
                ->leftJoin('hr_designation as pd', 'sm.proposed_grade_id', '=', 'pd.hr_designation_id')
                ->leftJoin('hr_as_adv_info as a', 'h.associate_id', '=', 'a.emp_adv_info_as_id')
                ->leftJoin('hr_benefits as b', 'h.associate_id', '=', 'b.ben_as_id')
                ->select(
                    'sm.id',
                    'h.associate_id as employee_id',
                    'sm.temp_id',
                    'sm.average_efficiency',
                    'sm.total_earn_point',
                    'sm.noom',
                    'sm.noop',
                    'sm.line_no',
                    DB::raw('DATE_FORMAT(sm.last_update_date, "%d-%b-%Y") as last_update_date'),
                    'sm.proposed_increment',
                    'sm.proposed_gross_salary',
                    'h.associate_id',
                    'h.as_name',
                    'd.hr_designation_name',
                    'pd.hr_designation_name as proposed_designation',
                    'a.emp_adv_info_work_exp',
                    DB::raw('DATE_FORMAT(h.as_doj, "%d-%b-%Y") as doj'),
                    'b.ben_current_salary',
                    'u.hr_unit_name as unit_name',
                    'h.as_pic',
                    'h.as_contact',
                    'h.as_gender'
                )
                ->where('h.associate_id', $employee_id)
                ->first();
            if ($master) {
                if (!File::exists(public_path($master->as_pic))) {
                    $master->as_pic = $master->as_gender == 'Male' ?  '/assets/images/user/01.jpg' : '/assets/images/user/02.jpg';
                }
                // dd($master->as_pic);
                $master->details = DB::table('mbm_ie.skill_matrix_details as d')
                    ->leftJoin('mbm_ie.machine_library as m', 'd.machine_id', 'm.id')
                    ->leftJoin('mbm_ie.operation_libraries as o', 'd.operation_id', 'o.id')
                    ->select('d.*', 'm.machine_short_name', 'o.operation_name')
                    ->where('d.master_id', $master->id)
                    ->get();
                $data['master'] = $master;
                $data['type'] = 'success';
            } else {
                $data['message'] = "Invalid QR Code!";
            }
        } catch (\Throwable $th) {
            $data['message'] = $th->getMessage();
        }

        return response()->json($data);
    }

    public function get_point(Request $request)
    {
        $data['type'] = 'error';
        DB::beginTransaction();
        try {

            $point = DB::table('mbm_ie.operation_libraries as op')
                ->leftJoin('mbm_ie.process_efficiency_point as pep', 'op.operation_type', 'pep.operation_type')
                ->where('op.id', $request->skills['operation_id'])
                ->Where('pep.from_avg', '<=', $request->skills['efficiency_level'])
                ->Where('pep.to_avg', '>=', $request->skills['efficiency_level'])
                ->first();
            if ($request->employee_type == false) {
                $data['value'] = $point->existing_operator_score ?? 0;
            }
            if ($request->employee_type == true) {
                $data['value'] = $point->new_operator_score ?? 0;
            }


            $data['type'] = 'success';
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    public function get_final_result(Request $request)
    {
        $data['type'] = 'error';
        DB::beginTransaction();
        try {

            $point = DB::table('mbm_ie.grade_point_salary as gps')
                ->where('gps.point_range', $request->total_earn_point)
                ->first();

            $data['salary'] = $point->salary_range ?? 0;
            $data['grade'] = $point->grade_point;
            $data['designation'] = DB::table('hr_designation')
                ->select('hr_designation_id', 'hr_designation_name')
                //->where('hr_designation_grade', $point->grade_point)
                ->whereIn('hr_designation_id', [298, 374, 398])
                ->get();


            $data['type'] = 'success';
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }


    public function newIndex()
    {
        if(!auth()->user()->canany(['Skill Matrix List'])) {
            return $this->backWithError('Unauthorized');
        }
        return view('industrial_engineering.skill-matrix.index');
    }


    public function newIndexAttributes()
    {
        $data['operationList'] = DB::table('mbm_ie.operation_libraries')->select('id','operation_name','operation_type')->orderBy('operation_name','ASC')->get();
        $data['machineList'] = DB::table('mbm_ie.machine_library')->distinct()->orderBy('machine_full_name','ASC')->get();
        $data['operationPartList'] = DB::table('mbm_ie.operation_part_list')->distinct()->orderBy('name','ASC')->get();
        $linId =  DB::table('mbm_ie.skill_matrix_master')->pluck('line_id')->unique();
        $data['lines'] = DB::table('hr_line as l')
        ->join('hr_floor as f', 'l.hr_line_floor_id', 'f.hr_floor_id')
        ->join('hr_unit as u', 'l.hr_line_unit_id', 'u.hr_unit_id')
        ->selectRaw("l.hr_line_id as line_id,CONCAT(CONCAT(l.hr_line_name,' (',f.hr_floor_name),')')as line_name,u.hr_unit_short_name as unit")
        ->where('l.hr_line_unit_id', '<>', 5)
        ->whereIn('hr_line_id',$linId)
        ->orderBy('l.hr_line_floor_id')
        ->orderBy('l.hr_line_id')
        ->get()
        ->groupBy('unit');
        $data['linesList'] = collect($data['lines'])->flatten(1)->toArray();
        $data['hr_units'] = DB::table('hr_unit')->select('hr_unit_id','hr_unit_short_name')->whereIn('hr_unit_id', auth()->user()->unit_permissions())->get();
        $data['point'] = DB::table('mbm_ie.operation_libraries as op')
        ->select('op.*', 'pep.*', 'op.id as op_id', 'pep.id as pep_id')
        ->leftJoin('mbm_ie.process_efficiency_point as pep', 'op.operation_type', 'pep.operation_type')
        ->get();
        $data['processGradeList'] = DB::table('process_grades')->select('id', 'grade_name as name')->orderBy('id','ASC')->get();
         $data['employees'] = DB::table('hr_worker_recruitment as h')
            ->leftJoin('hr_section as s', 'h.worker_section_id', 's.hr_section_id')
            ->leftJoin('hr_subsection as b', 'h.worker_subsection_id', 'b.hr_subsec_id')
            ->leftJoin('hr_designation as d', 'h.worker_designation_id', 'd.hr_designation_id')
            ->leftJoin('hr_unit as u', 'h.worker_unit_id', 'u.hr_unit_id')
            //  ->whereNotExists(function ($query) {
            //     $query->select(DB::raw(1))
            //         ->from('mbm_ie.skill_matrix_master as sm')
            //         ->whereColumn('sm.temp_id', 'h.worker_id');
            // })
            ->select(
                'h.revision_status',
                'h.worker_id as associate_id',
                'h.worker_name as as_name',
                'h.worker_contact',
                DB::raw('CONCAT(h.worker_name," - ",h.worker_contact) as employee_name'),
                'h.worker_nid',
                'd.hr_designation_name',
                's.hr_section_name',
                'b.hr_subsec_name',
                'u.hr_unit_short_name',
                'h.worker_doj AS as_doj',
                DB::raw('null as emp_adv_info_work_exp'),
                DB::raw('null as ben_current_salary'),
                DB::raw('null as hr_line_name'),
                'h.worker_unit_id as as_unit_id',
                'h.worker_designation_id as as_designation_id',
                'h.worker_contact as as_contact','d.hr_designation_grade'
            )
            // ->where('h.worker_doctor_acceptance',1)
            ->whereIn('u.hr_unit_id', auth()->user()->unit_permissions())
            // ->whereNotIn('h.worker_id', $employeesMinus)
            ->get();

        $data['hr_designation'] = DB::table('hr_designation')
        ->whereIn('hr_designation_id', [298, 374, 398])->select('hr_designation_name', 'hr_designation_id')->get();

        return response()->json($data);
    }



}
