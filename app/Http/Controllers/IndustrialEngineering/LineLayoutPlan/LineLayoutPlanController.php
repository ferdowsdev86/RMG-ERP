<?php
namespace App\Http\Controllers\IndustrialEngineering\LineLayoutPlan;

use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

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
            ->selectRaw("m.id,s.stl_id, CONCAT(s.stl_no, ' ', se.se_name) as stl_no, s.mr_buyer_b_id")
            ->where('m.hr_unit_id', $unit_id)
            ->where('m.line_id', $line_id)
            ->get();
        
        return response()->json($data);
    }

    public function machine_data($id)
    {
         $operations = DB::table('mbm_ie.operation_breakdown_child as obc')
        ->join('mbm_ie.operation_part_list as opl','obc.part_id','opl.id')
        ->join('mbm_ie.operation_libraries as ol','obc.operation_id','ol.id')
        ->join('mbm_ie.machine_library as ml','obc.mc_id','ml.id')
        ->selectRaw("obc.*,opl.name as part_name,ol.operation_name,ml.machine_short_name as machine_name")
        ->where('obc.obm_id',$id)
        ->orderBy('obc.id','asc')
        ->get();
        $result = [];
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

                    if ($remainingAml >= $spaceLeft - 0.0001) {
                        // Add portion to fill current machine
                        $part = [
                            "id" =>  $op->id,
                            "obm_id" => $op->obm_id,
                            "part_id" => $op->part_id,
                            "operation_id" => $op->operation_id,
                            "operation_name" => $op->operation_name,
                            "smv" => $op->smv,
                            "part_name" => $op->part_name,
                            "aml" => round($spaceLeft, 2)
                        ];
                        $currentBatch[] = $part;
                        $result["{$mc_id}_{$machineIndex}"]['mc_id'] = $mc_id;
                        $result["{$mc_id}_{$machineIndex}"]['mc_name'] = $machine_name;
                        $result["{$mc_id}_{$machineIndex}"]['operations'] = $currentBatch;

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
                            "smv" => $op->smv,
                            "part_name" => $op->part_name,
                            'aml' => round($remainingAml, 2)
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
