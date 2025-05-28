<?php
namespace App\Http\Controllers\IndustrialEngineering\LineLayoutPlan;

use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\MachineInventory\OperationBreakdownMaster;
use PhpParser\Node\Expr\Cast\Object_;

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

    public function styles($unit_id, $line_id)
    {

        $data = DB::table('mbm_ie.operation_breakdown_master as m')
            ->join('mr_style as s', 'm.style_id', 's.stl_id')
            ->join('mr_season as se', 's.mr_season_se_id', 'se.se_id')
            ->selectRaw("m.id,s.stl_id, CONCAT(s.stl_no, ' ', se.se_name) as stl_no, m.buyer_id")
            ->where('m.hr_unit_id', $unit_id)
            ->where('m.line_id', $line_id)
            ->get();
        
        return response()->json($data);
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

}
