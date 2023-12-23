<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB;
use App\Models\Hr\Floor;
use App\Services\ProductionTracking\DailyLineTargetSetupService;
use DateTime;

class HRController extends Controller
{
    public function lineChange(Request $request) {
        // return response()->json($request->all());
        $page = $request->input('page', 1);
        $limit = $request->input('limit', 10);

        $query = DB::table('cuttingedgedb.hr_att_line_device as m')
            ->select('m.id', 'b.as_pic as image', 'b.as_name as name', 'b.as_gender as gender', 'l.hr_line_name as line', 'm.in_time', 'm.out_time', 'm.updated_by', 'm.in_date')
            ->leftJoin('hr_as_basic_info AS b', 'b.as_id', 'm.as_id')
            ->leftJoin('hr_line AS l', 'l.hr_line_id', '=', 'b.as_line_id')
            ->where('m.in_date', $request->date)
            ->whereNull('m.out_time');
    
        $totalCount = $query->count();
    
        $data = $query->skip(($page - 1) * $limit)
            ->take($limit)
            ->get();
    
        $response = [
            'data' => $data,
            'page' => $page,
            'limit' => $limit,
            'total_count' => $totalCount,
        ];
    
        return response()->json($response);
    }

    public function lineChangeUpdate(Request $request) {
        // return response()->json($request->all());
        $requestData = json_decode($request->getContent(), true);
        $allData = $requestData['allData'];
        $date = $requestData['date'];
        foreach ($allData as $data) {
            $dbData = DB::table('cuttingedgedb.hr_att_line_device')->find($data['update_id']);
        
            $update = [
                'updated_by' => auth()->user()->id,
            ];
        
            if ($dbData && $dbData->out_time !== null) {
                $inTime = !empty($dbData->in_time) ? new DateTime($dbData->in_time) : null;
                $outTime = !empty($dbData->out_time) ? new DateTime($dbData->out_time) : null;

                if ($inTime !== null && $outTime !== null && $inTime->format('H:i') === $outTime->format('H:i')) {
                    // Update in_time with the existing date and '08:00:00' as the time
                    $update['in_time'] = $inTime->format('Y-m-d') . ' 08:00:00';
                }
                $update['out_time'] = $data['out_time'];
            } else {
                $update['out_time'] = $data['out_time'];
            }
        
            $result = DB::table('cuttingedgedb.hr_att_line_device')
                ->where('id', $data['update_id'])
                ->update($update);
        }
        if ($result !== false) {
            $output = app()->call('App\Services\ProductionTracking\DailyLineTargetSetupService@updateTargetManPower', [
                'production_date' => $date,
                'unitId' => 1,
            ]);
            if($output == 'done'){
                return response()->json("success");
            }else{
                return response()->json("failed");
            }
        } else {
            return response()->json("failed");
        }        
    }    

    public function floorAttendance() {
        $unitList = DB::table('hr_unit')->where('hr_unit_status', '1')
                    ->whereIn('hr_unit_id', auth()->user()->unit_permissions())
                    ->whereNotIn('hr_unit_id', [4,5])
                    ->orderBy('hr_unit_name', 'desc')
                    ->pluck('hr_unit_name', 'hr_unit_id');

        if($unitList){
            return response()->json(["unitList" => $unitList]);
        }else{
            return response()->json([]);
        }
    }
    
    public function floorByUnit($id) {
        $floorList = Floor::where('hr_floor_unit_id', $id)
                    ->select([
                        'hr_floor_name as name', 
                        'hr_floor_id as id'
                    ])
                    ->get();
        if($floorList){
            return response()->json(["floorList" => $floorList]);
        }else{
            return response()->json([]);
        }
    }
}
