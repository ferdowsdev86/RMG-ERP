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
            ->leftJoin('mbm_store_inventory.gate_in AS g', 'm.gi_id', 'g.id')
            ->leftJoin('mr_style AS s', 'g.mr_style_stl_id', 's.stl_id')
            ->leftJoin('mr_buyer AS b', 'g.mr_buyer_b_id', 'b.b_id')
            ->leftJoin('mr_supplier AS sp', 'g.mr_supplier_id', 'sp.sup_id')
            ->leftJoin('uom AS u', 'm.uom', 'u.id')
            ->select('m.id','g.challan_no','g.inv_no','s.stl_no','b.b_shortname','sp.sup_name',
            DB::raw("CONCAT(m.qty,' ',u.measurement_short_name) as qty"),'g.total_receive_qty',
            DB::raw('DATE_FORMAT(g.receive_date,"%d-%b-%Y") as receive_date'),'m.total_avg_point','m.inspection_result')
            ->where('m.type',1);
        return $this->commService->sortPaginate($query, $request);
    }

}
