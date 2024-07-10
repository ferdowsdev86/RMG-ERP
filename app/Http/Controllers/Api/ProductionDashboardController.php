<?php

namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use DB;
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

    public function weeklyData() {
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
}