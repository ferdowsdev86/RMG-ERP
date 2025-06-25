<?php

namespace App\Http\Controllers\MachineInventory;

use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Http\Resources\MachineInventory\CpmsResource;

class CPMController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response|\Illuminate\Contracts\View\Factory
     */
    public function getCpms()
    {
        if (!auth()->user()->hasAnyRole(['Super Admin', 'Developer']) && !auth()->user()->can('CPM View')) {
            return response()->json(["message" => "You don't have permission", "status" => "error"], 403);
        }

        $perPage = request()->per_page ?? 10;

        $cpms = DB::table("mbm_ie.ie_unit_cpm")
            ->select(
                DB::raw("'display' as mode"),
                "id",
                "unit_id",
                DB::raw("CASE WHEN unit_id = 1 THEN 'MBM' WHEN unit_id = 2 THEN 'CEIL' WHEN unit_id = 3 THEN 'AQL' END as unit"),
                "year_month",
                "cpm"
            )
            ->when(!empty(request()->year_month) && request()->year_month != 'null', function ($c) {
                $c->where('year_month', request()->year_month);
            })
            ->whereIn("unit_id", auth()->user()->unit_permissions())
            ->paginate($perPage); // paginate applies to the query builder, not after get()

        return CpmsResource::collection($cpms);
    }
    
    public function store(Request $request)
    {
        if (!auth()->user()->hasAnyRole(['Super Admin', 'Developer']) && !auth()->user()->can('CPM Create')) {
            return response()->json(["message" => "You don't have permission", "status" => "error"], 403);
        }

        try {
            $recordId = DB::table("mbm_ie.ie_unit_cpm")->insertGetId([
                'unit_id' => $request->unit_id,
                'year_month' => $request->year_month,
                'cpm' => $request->cpm
            ]);

            return response()->json(['message' => 'Created!', 'id' => $recordId, 'status' => 'success'], 201);
        } catch (Exception $exception) {
            return response()->json(['message' => $exception->getMessage(), 'status' => 'error'], 500);
        }
    }

    public function update(Request $request, $cpm) 
    {
        if (!auth()->user()->hasAnyRole(['Super Admin', 'Developer']) && !auth()->user()->can('CPM Update')) {
            return response()->json(["message" => "You don't have permission", "status" => "error"], 403);
        }

        try {
            DB::table("mbm_ie.ie_unit_cpm")->where('id', $cpm)->update([
                'unit_id' => $request->unit_id,
                'year_month' => $request->year_month,
                'cpm' => $request->cpm
            ]);

            return response()->json(['message' => 'Updated!', 'status' => 'success'], 200);
        } catch (Exception $exception) {
            return response()->json(['message' => $exception->getMessage(), 'status' => 'error'], 500);
        }
    }
}
