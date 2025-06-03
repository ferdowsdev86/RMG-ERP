<?php
namespace App\Http\Controllers\IndustrialEngineering\LineLayoutPlan;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use PhpParser\Node\Expr\Cast\Object_;
use App\Models\MachineInventory\LineLayoutMaster;
use App\Models\MachineInventory\LineLayoutMachine;
use App\Models\MachineInventory\OperationBreakdownMaster;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;
use App\Models\MachineInventory\LineLayoutMachineOperation;

class LineLayoutPlanController extends Controller
{

    public function index()
    {
        return view('industrial_engineering.line_layout_plan.index');
    }

    public function attributes()
    {   $result['type'] = 'error';
        try {
                $data['hr_units'] = DB::table('hr_unit')->select('hr_unit_id','hr_unit_short_name')->whereIn('hr_unit_id', auth()->user()->unit_permissions())->get();

                $data['lines'] = DB::table('hr_line as l')
                                ->join('hr_floor as f', 'l.hr_line_floor_id', 'f.hr_floor_id')
                                ->join('hr_unit as u', 'l.hr_line_unit_id', 'u.hr_unit_id')
                                ->selectRaw("l.hr_line_id as line_id,CONCAT(CONCAT(l.hr_line_name,' (',f.hr_floor_name),')')as line_name,u.hr_unit_short_name as unit, u.hr_unit_id,
                                l.machine_capacity")
                                ->where('l.hr_line_unit_id', '<>', 5)
                                ->where('l.opr_id', 2)
                                ->orderBy('l.hr_line_floor_id')
                                ->orderBy('l.hr_line_id')
                                ->get()
                                ->groupBy('hr_unit_id');
                $data['buyers'] = collect(buyer_by_id())->map(function ($buyer) {
                    return collect($buyer)->only(['b_id', 'b_name']);
                })->values();
                $result['values'] = $data;
                $result['type'] = 'success';
            } catch (\Exception $e) {
                $result['message'] = $e->getMessage();
            }
        return response()->json($result);
    }

    public function dataTable(Request $request)
    {
        $query = DB::table("mbm_ie.line_layout_master as llm")
            ->join('mbm_ie.operation_breakdown_master AS obm','llm.obm_id','obm.id')
            ->join('hr_unit as u','obm.hr_unit_id','u.hr_unit_id')
            ->join('mr_style as s','obm.style_id','s.stl_id')
            ->leftJoin('mr_season as se','s.mr_season_Se_id','se.se_id')
            ->join('mr_buyer as b','obm.buyer_id','b.b_id')
            ->join('hr_line as l','obm.line_id','l.hr_line_id')
            ->join('hr_floor as f','l.hr_line_floor_id','f.hr_floor_id')
            ->selectRaw("llm.id,llm.obm_id,llm.total_machine,llm.total_employee, obm.hr_unit_id, obm.buyer_id,obm.style_id, obm.line_id, obm.efficiency, obm.planed_working_hour,obm.total_manpower,obm.total_smv, obm.planed_target, obm.pitch_time, obm.total_aml,u.hr_unit_short_name as unit_name,s.stl_no,se.se_name,b.b_name,l.hr_line_name,CONCAT(l.hr_line_name,' (',f.hr_floor_name,')') as line_name")
            ->whereIn('obm.hr_unit_id', auth()->user()->unit_permissions())
            ->when($request->filled('search'), function ($q) use ($request) {
                $searchValue = "%{$request->search}%";
                $q->where(function ($q) use ($searchValue) {
                    $q->where('u.hr_unit_short_name', 'like', $searchValue)
                        ->orWhere('s.stl_no', 'like', $searchValue)
                        ->orWhere('se.se_name', 'like', $searchValue)
                        ->orWhere('b.b_name', 'like', $searchValue)
                        ->orWhere('l.hr_line_name', 'like', $searchValue)
                        ->orWhere('f.hr_floor_name', 'like', $searchValue);
                });
            })
            ->when($request->filled('filter'), function ($q) use ($request) {
                $filter = json_decode($request->filter, true);
                if ($filter) {
                    foreach ($filter as $name => $value) {
                        $value = trim($value);

                        if (!empty($value)) {
                            switch ($name) {
                                case 'hr_unit_id':
                                    $q->where('obm.hr_unit_id',$value);
                                    break;
                                case 'stl_no':
                                    $q->where('s.stl_no','like', "%{$value}%");
                                    break;
                                case 'b_name':
                                    $q->where('b.b_name','like', "%{$value}%");
                                    break;
                                case 'hr_line_name':
                                    $q->where('l.hr_line_name','like', "%{$value}%");
                                    break;
                                default:
                                    $q->where($name, 'like', "%{$value}%");
                                    break;
                            }
                        }
                    }
                }
            })
            ->when($request->filled('orderBy') && $request->filled('orderDir'), function ($q) use ($request) {
                $q->orderBy($request->get('orderBy'), $request->get('orderDir'));
            })
            ->when(!$request->filled('orderBy') && !$request->filled('orderDir'), function ($q) {
                $q->orderByDesc('llm.id');
            });
        if ($request->per_page == 'All' && $query->count() > 0) {
            $per_page = $query->count();
        } else if ($request->per_page == 'All' && $query->count() == 0) {
            $per_page = 1;
        } else {
            $per_page = $request->per_page;
        }
        $results = $query->paginate($per_page);
        return new QueryBuilderBaseDataTableCollection($results);
    }

    public function styles($unit_id, $line_id)
    {

        $data = DB::table('mbm_ie.operation_breakdown_master as m')
            ->join('mr_style as s', 'm.style_id', 's.stl_id')
            ->join('mr_season as se', 's.mr_season_se_id', 'se.se_id')
            ->selectRaw("m.id,s.stl_id, CONCAT(s.stl_no, ' ', se.se_name) as stl_no, m.buyer_id")
            ->where('m.hr_unit_id', $unit_id)
            ->where('m.line_id', $line_id)
            ->where('llp_status','<>',1)
            ->get();
        
        return response()->json($data);
    }

    public function show(int $id)
    {
       $operations = DB::table('mbm_ie.line_layout_machine_operations as llmo')
        ->join('mbm_ie.operation_breakdown_child as obc','llmo.obc_id','obc.id')
        ->join('mbm_ie.operation_part_list as opl','obc.part_id','opl.id')
        ->join('mbm_ie.operation_libraries as ol','obc.operation_id','ol.id')
        ->join('mbm_ie.machine_library as ml','obc.mc_id','ml.id')
        ->selectRaw("llmo.id,llmo.llm_id,llmo.llmc_id,obc.obm_id, obc.part_id, obc.operation_id, obc.mc_id, obc.smv, 
        obc.aml,opl.name as part_name,ol.operation_name,ml.machine_short_name as machine_name")
        ->where('llmo.llm_id',$id)
        ->orderBy('llmo.id','asc')
        ->get()->groupBy('llmc_id')->all();
        
        $machines = DB::table('mbm_ie.line_layout_machines as llmc')
        ->join('mbm_ie.machine_library as ml','llmc.mc_id','ml.id')
        ->selectRaw("llmc.id,llmc.llm_id,llmc.mc_id,llmc.associate_id,ml.machine_short_name as mc_name")
        ->where('llmc.llm_id',$id)
        ->orderBy('llmc.id','asc')
        ->get();

        $employee_ids = count($machines) > 0 ? $machines->pluck('associate_id')->all() : [];
        $skill_matrix_employees = DB::table('mbm_ie.skill_matrix_details as smd')
        ->join('mbm_ie.skill_matrix_master as smm','smd.master_id','smm.id')
        ->join('hr_as_basic_info as h','smm.employee_id','h.associate_id')
        ->selectRaw("smm.employee_id as associate_id,smm.name,smd.machine_id,smd.operation_id,
        smd.efficiency_level,smd.assemble as smv,CONCAT_WS('_',smd.operation_id,smd.machine_id) as mo_key,h.as_pic")
        ->whereIn('smm.employee_id',$employee_ids)
        ->get()->keyBy('associate_id');

        $machines = $machines->map(function($q) use ($operations,$skill_matrix_employees){
            $q->operations = $operations[$q->id] ?? [];
            $q->suggested_employee = $q->associate_id ? ($skill_matrix_employees[$q->associate_id] ?? (Object)[]) : (Object)[];
            return $q;
        })->all();
        $machines = array_values($machines);
        if(count($machines)%2 == 1){
            $empty_machine[] = (Object)[
                'mc_id' => '',
                'mc_name' => '',
                'operations' => []
            ];
            $machines = collect($empty_machine)->merge($machines);
        }
        return response()->json($machines);
    }

    public function machine_data($id)
    {
        $obm = OperationBreakdownMaster::findOrFail($id);
         $operations = DB::table('mbm_ie.operation_breakdown_child as obc')
        ->join('mbm_ie.operation_part_list as opl','obc.part_id','opl.id')
        ->join('mbm_ie.operation_libraries as ol','obc.operation_id','ol.id')
        ->join('mbm_ie.machine_library as ml','obc.mc_id','ml.id')
        ->selectRaw("obc.*,opl.name as part_name,ol.operation_name,ml.machine_short_name as machine_name")
        ->where('obc.obm_id',$id)
        ->orderBy('obc.id','asc')
        ->get();
        $result = [];
        $opIds =  $operations->pluck('operation_id')->unique()->values()->all();
        $mcIds =  $operations->pluck('mc_id')->unique()->values()->all();

        $skill_matrix_employees = DB::table('mbm_ie.skill_matrix_details as smd')
        ->join('mbm_ie.skill_matrix_master as smm','smd.master_id','smm.id')
        ->join('hr_as_basic_info as h','smm.employee_id','h.associate_id')
        ->selectRaw("smm.employee_id as associate_id,smm.name,smd.machine_id,smd.operation_id,
        smd.efficiency_level,smd.assemble as smv,CONCAT_WS('_',smd.operation_id,smd.machine_id) as mo_key,h.as_pic")
        ->whereIn('smd.operation_id',$opIds)
        ->whereIn('smd.machine_id',$mcIds)
        ->where('smm.unit_id',$obm->hr_unit_id)
        ->where('h.as_status',1)
        ->orderByDesc('smd.efficiency_level')
        ->get()
        ->groupBy('mo_key')->map(function($q){
            return $q->sortByDesc('efficiency_level');
        })->all();

        $machines = $operations->groupBy('mc_id');
        foreach ($machines as $mc_id => $group) {
            $mc = (Object)[];
            $mc_id = $mc_id;
            $machine_name = $group->first()->machine_name;
            $totalAml = $group->sum('aml');
            $machineCount = $totalAml > 0 && $totalAml < 0.5 ? 1 : (int) round($totalAml); 
            $amlPerMachine = $totalAml / $machineCount;
            $machineIndex = 1;
            $currentBatch = [];
            $currentAml = 0;

            foreach ($group as $op) {
                $remainingAml = $op->aml;

                while ($remainingAml > 0) {
                    $spaceLeft = $amlPerMachine - $currentAml;
                    $key = $op->operation_id.'_'.$mc_id;
                    // Pick the top suggested employee (if exists)
                    $suggested = isset($skill_matrix_employees[$key]) ? $skill_matrix_employees[$key]->shift() : null;

                    // If that was the last one in the collection, unset the key
                    if (isset($skill_matrix_employees[$key]) && $skill_matrix_employees[$key]->isEmpty()) {
                        unset($skill_matrix_employees[$key]);
                    }
                    if ($remainingAml >= $spaceLeft - 0.0001) {
                        // Add portion to fill current machine
                        
                        $part = [
                            "id" =>  $op->id,
                            "obm_id" => $op->obm_id,
                            "part_id" => $op->part_id,
                            "operation_id" => $op->operation_id,
                            "mc_id" => $mc_id,
                            "operation_name" => $op->operation_name,
                            "smv" => $op->smv,
                            "part_name" => $op->part_name,
                            "aml" => round($spaceLeft, 2),
                            // 'suggested_employee' => $skill_matrix_employees[$key] ?? (Object)[]
                        ];
                        $currentBatch[] = $part;
                        $result["{$mc_id}_{$machineIndex}"]['mc_id'] = $mc_id;
                        $result["{$mc_id}_{$machineIndex}"]['mc_name'] = $machine_name;
                        $result["{$mc_id}_{$machineIndex}"]['operations'] = $currentBatch;
                        $result["{$mc_id}_{$machineIndex}"]['suggested_employee'] =  $suggested ?? (object)[];

                        // Move to next machine
                        $machineIndex++;
                        $currentBatch = [];
                        $currentAml = 0;
                        $remainingAml -= $spaceLeft;

                        if ($machineIndex > $machineCount) {
                            break 2; // Stop if machine limit reached
                        }
                    } else {
                        // Add remaining to current machine
                        $part = [
                            "id" =>  $op->id,
                            "obm_id" => $op->obm_id,
                            "part_id" => $op->part_id,
                            "operation_id" => $op->operation_id,
                            "operation_name" => $op->operation_name,
                            "mc_id" => $op->mc_id,
                            "smv" => $op->smv,
                            "part_name" => $op->part_name,
                            'aml' => round($remainingAml, 2),
                            'suggested_employee' => $skill_matrix_employees[$key] ?? (Object)[]
                        ];
                        $currentBatch[] = $part;
                        $currentAml += $remainingAml;
                        $remainingAml = 0;
                    }
                }
            }

            // Add any remaining ops to the last machine
            if (!empty($currentBatch) && $machineIndex <= $machineCount) {
                $result["{$mc_id}_{$machineIndex}"]['mc_id'] = $mc_id;
                $result["{$mc_id}_{$machineIndex}"]['mc_name'] = $machine_name;
                $result["{$mc_id}_{$machineIndex}"]['operations'] = $currentBatch;
                // $result["OL3_{$machineIndex}"] = $currentBatch;
            }
        }
        $result = array_values($result);
        if(count($result)%2 == 1){
           $result[] = [
                'mc_id' => '',
                'mc_name' => '',
                'operations' => []
            ];
        }
        $data = array_reverse($result);
        return response()->json($data);
    }

    public function store(Request $request)
    {
        $data['status'] = 'error';
        DB::beginTransaction();
        try {
            $total_machine = collect($request->machines)->whereNotNull('mc_id')->count();
            $line_layout_master = LineLayoutMaster::create([
                'obm_id' => $request->obm_id,
                'total_machine' => $total_machine,
                'created_by' => auth()->user()->id 
            ]);
            if($line_layout_master)
            {
                $machine_operations = [];
                foreach ($request->machines as $key => $machine) {
                    if(!empty($machine['mc_id']))
                    {
                        $line_layout_machine = LineLayoutMachine::create([
                            'llm_id' => $line_layout_master->id,
                            'mc_id' => $machine['mc_id'],
                            'serial' => $key+1,
                            'associate_id' => isset($machine['suggested_employee']['associate_id']) ? $machine['suggested_employee']['associate_id'] : null
                        ]);
                        foreach ($machine['operations'] as $op) {
                            $machine_operations[] = [
                                'llm_id' => $line_layout_master->id,
                                'llmc_id' => $line_layout_machine->id,
                                'obc_id' => $op['id'],
                                'created_at' => date('Y-m-d H:i:s')
                            ];
                        }
                    }
                }
                $toatl_employee = LineLayoutMachine::where('llm_id',$line_layout_master->id)->whereNotNull('associate_id')->count();
                $line_layout_master->total_employee = $toatl_employee;
                $line_layout_master->save();
                if(count($machine_operations) > 0)
                {
                    LineLayoutMachineOperation::insert($machine_operations);
                }
                OperationBreakdownMaster::findOrFail($request->obm_id)->update(['llp_status'=>1]);
                $data['status'] = 'success';
                $data['message'] = 'Layout data saved successfully';
            }else{
                $data['message'] = 'Failed to save layout data';
            }
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    public function update(int $id,Request $request)
    {
        $data['status'] = 'error';
        DB::beginTransaction();
        try {
            $total_machine = collect($request->machines)->whereNotNull('mc_id')->count();
            $line_layout_master = LineLayoutMaster::findOrFail($id);
            

            if($line_layout_master)
            {
                // $machine_operations = [];
                foreach ($request->machines as $key => $machine) {
                    if(!empty($machine['mc_id']) && !empty($machine['id']))
                    {
                        $line_layout_machine = LineLayoutMachine::findOrFail($machine['id'])->update([
                            'llm_id' => $line_layout_master->id,
                            'mc_id' => $machine['mc_id'],
                            'serial' => $key+1,
                            'associate_id' => isset($machine['suggested_employee']['associate_id']) ? $machine['suggested_employee']['associate_id'] : null
                        ]);
                        // foreach ($machine['operations'] as $op) {
                        //     $machine_operations[] = [
                        //         'llm_id' => $line_layout_master->id,
                        //         'llmc_id' => $line_layout_machine->id,
                        //         'obc_id' => $op['id'],
                        //         'created_at' => date('Y-m-d H:i:s')
                        //     ];
                        // }
                    }
                }
                $toatl_employee = LineLayoutMachine::where('llm_id',$line_layout_master->id)->whereNotNull('associate_id')->count();
                $line_layout_master->total_machine = $total_machine;
                $line_layout_master->total_employee = $toatl_employee;
                $line_layout_master->save();
                $data['status'] = 'success';
                $data['message'] = 'Layout data saved successfully';
            }else{
                $data['message'] = 'Failed to save layout data';
            }
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

}
