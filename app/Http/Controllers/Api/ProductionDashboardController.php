<?php

namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Hr\Floor;
use DB;
use Illuminate\Support\Facades\Log;

class ProductionDashboardController extends Controller
{
    public function index() {
        $unitPermission = auth()->user()->unit_permissions();
        $unitList = DB::table('hr_unit')->where('hr_unit_status', '1')
        ->whereIn('hr_unit_id', auth()->user()->unit_permissions())
                    ->whereIn('hr_unit_id', auth()->user()->unit_permissions())
                    ->whereIn('hr_unit_id', [1,2,3])
                    ->whereNotIn('hr_unit_id', [4,5])
                    ->orderBy('hr_unit_name', 'desc')
                    ->pluck('hr_unit_short_name', 'hr_unit_id');
        if($unitList){
            return response()->json(["unitList" => $unitList, "currentUnit" => $unitPermission[0]]);
        }else{
            return response()->json([]);
        }
    }

    public function reportUnit() {
        $unitPermission = auth()->user()->unit_permissions();
        $unitList = collect(unit_by_id())->whereIn('hr_unit_id', auth()->user()->unit_permissions())->whereIn('hr_unit_id', [1,2,3,8])->sortByDesc('hr_unit_name')->pluck('hr_unit_short_name', 'hr_unit_id');
        if($unitList){
            return response()->json(["unitList" => $unitList, "currentUnit" => $unitPermission[0]]);
        }else{
            return response()->json([]);
        }
    }

    public function dateWiseFloors(Request $request)
    {
        try {
            $operation = (int) $request->operation;
            $floorFiltter = DB::table('pt_sewing_daily_line_targets')
                ->where('hr_unit_id', $request->unit_id)
                ->where('production_date', $request->production_date)
                ->where('opr_id', $operation)
                ->pluck('hr_floor_id')
                ->unique()
                ->filter()
                ->all();

            $floorData = Floor::query()
                ->where('hr_floor_unit_id', $request->unit_id)
                ->whereIn('hr_floor_id', $floorFiltter)
                ->select('hr_floor_id', 'hr_floor_name')
                ->orderBy('serial', 'asc')
                ->get();

            return response()->json($floorData);

        } catch (\Exception $exception) {
            return response()->json([
                'error' => 'An error occurred while fetching floor data',
                'message' => $exception->getMessage()
            ], 500);
        }
    }

    public function lineByUnit(Request $request){
        // return $request->all();
        $query = DB::table('cuttingedgedb.hr_att_line_device as m')
        ->select('m.line_id', 'l.hr_line_name')
        ->leftJoin('hr_as_basic_info AS b', 'b.as_id', 'm.as_id')
        ->leftJoin('hr_line AS l', 'l.hr_line_id', '=', 'm.line_id')
        // ->where('m.in_date', $request->date)
        // ->where('b.as_unit_id', $request->unit)
        // ->whereNull('m.out_time')
        ->distinct()
        ->get();

        if($query){
            return response()->json(["lineList" => $query]);
        }else{
            return response()->json([]);
        }
    }
    
    public function lineByFloor(Request $request){
        // return $request->all();
        $query = DB::table('cuttingedgedb.hr_att_line_device as m')
        ->select('b.as_line_id', 'l.hr_line_name','b.as_floor_id')
        ->leftJoin('hr_as_basic_info AS b', 'b.as_id', 'm.as_id')
        ->leftJoin('hr_line AS l', 'l.hr_line_id', '=', 'b.as_line_id')
        ->where('m.in_date', $request->date)
        ->where('b.as_floor_id', $request->floor)
        ->whereNull('m.out_time')
        ->distinct()
        ->get();

        if($query){
            return response()->json(["lineList" => $query]);
        }else{
            return response()->json([]);
        }
    }


}