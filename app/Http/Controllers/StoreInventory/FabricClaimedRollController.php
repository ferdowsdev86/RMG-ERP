<?php

namespace App\Http\Controllers\StoreInventory;

use Exception;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Rap2hpoutre\FastExcel\FastExcel;
use Illuminate\Support\Facades\Response;
use App\Exceptions\UserDisplayableException;
use App\Models\StoreInventory\FabricRollClaim;
use Illuminate\Http\Resources\Json\JsonResource;

class FabricClaimedRollController extends Controller
{
    // /**
    //  * Display a listing of the resource.
    //  *
    //  * @return \Illuminate\Http\Resources\Json\JsonResource|\Illuminate\View\View|\Illuminate\Contracts\View\Factory
    //  */
    public function index()
    {
        if (!request()->wantsJson() && !request()->has('action')) {
            $data["unitList"] = DB::table("hr_unit")
                ->select("hr_unit_id", "hr_unit_short_name")
                ->whereIn('hr_unit_id', auth()->user()->unit_permissions())
                ->whereIn('hr_unit_id', [1,2,3])
                ->get();
            $unitIds = array_column($data["unitList"]->toArray(), 'hr_unit_id');
            
            $data['unit_id'] = '';
            if (in_array(1, $unitIds)) {
                $data['unit_id'] = '1';
            } elseif(in_array(2, $unitIds)) {
                $data['unit_id'] = '2';
            } elseif(in_array(3, $unitIds)) {
                $data['unit_id'] = '3';
            } elseif(in_array(8, $unitIds)) {
                $data['unit_id'] = '8';
            }

            return view("store_inventory.reports.claimed-rolls", compact('data'));
        }

        $claimedRoll = FabricRollClaim::whereHas('roll', function ($query) {
            $query->where('unit_id', request()->unit_id); // Filter the related 'roll' records by unit_id
        })->with(['roll' => function ($query) {
            $query->where('unit_id', request()->unit_id); // Apply the same filter while eager loading the relationship
        }]);
        if (request()->action == 'download' && request()->format == 'excel') {
            return (
                new FastExcel($claimedRoll->get()->map(function ($roll) {
                    return [
                        'roll' => $roll->roll_no,
                        'challan_no' => $roll->challan_no,
                        'gate_in_code' => $roll->gate_in_code,
                        'acted_by' => $roll->acted_by,
                        'acted_at' => $roll->acted_at_formatted,
                        'source' => $roll->source,
                    ];
                }))
            )->download('claimed-rolls.xlsx');
        }

        if (request()->wantsJson()) {
            return JsonResource::collection($claimedRoll->paginate(10));
        }
    }
}
