<?php

namespace App\Http\Controllers\StoreInventory\Inspection;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Services\Common\CommonService;

class FourPointInspectionController extends Controller
{
    protected $commService;

    public function __construct(CommonService $commService)
    {
        $this->commService = $commService;
    }

   public function index()
    {
        return view('store_inventory.inspection.four-point-inspection');
    }

    function list(Request $request) {

        $query = DB::table('mbm_store_inventory.st_inspection_master as m')
            ->join('mbm_store_inventory.gate_in AS g', 'm.gi_id', 'g.id')
            ->select();
        return $this->commService->sortPaginate($query, $request);
    }

}
