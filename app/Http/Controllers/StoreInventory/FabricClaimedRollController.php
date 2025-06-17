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
        })->with([
            'roll' => function ($query) {
                $query->where('unit_id', request()->unit_id); // Apply the same filter while eager loading the relationship
            }, 
            'gateIn'
        ]);
        if (request()->action == 'download' && request()->format == 'excel') {
            return (
                new FastExcel($claimedRoll->get()->map(function ($croll) {
                    return [
                        'roll' => $croll->roll_no,
                        'sup_roll' => $croll->roll->sup_roll_no,
                        'inv_yds' => $croll->roll->inv_yds,
                        'challan_no' => $croll->challan_no,
                        'gate_in_code' => $croll->gate_in_code,
                        'package' => $croll->gateIn->package,
                        'acted_by' => $croll->acted_by,
                        'acted_at' => $croll->acted_at_formatted,
                        'source' => $croll->source,
                    ];
                }))
            )->download('claimed-rolls.xlsx');
        }

        // dd($claimedRoll->get()->toArray());

        if (request()->wantsJson()) {
            return JsonResource::collection($claimedRoll->paginate(10));
        }
    }
}
