<?php

namespace App\Http\Controllers\StoreInventory;

use App\Http\Controllers\Controller;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;
use Illuminate\Http\Request;
use App\Services\Common\CommonService;
use DB;
class ChallanReceivedController extends Controller
{
    protected $commService;

    public function __construct(CommonService $commService)
    {
        $this->commService = $commService;
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data = [];
        return view('store_inventory/challan_received', compact('data'));
    }

    function list(Request $request) {

        $query = DB::table('mbmcomm.import_master AS a')
            ->join('mbm_store_inventory.gate_in AS gi', 'a.id', 'gi.import_master_id')
            ->leftJoin('mbm_store_inventory.st_inspection_master AS im', 'gi.id', 'im.gi_id')
            ->join('mbmcomm.btb_master AS b', 'a.btb_master_id', 'b.id')
            ->leftJoin('cm_file AS cf', 'b.file_id', 'cf.id')
            ->leftJoin('mr_country AS c', 'a.country_id', 'c.cnt_id')
            ->leftJoin('mr_port AS d', 'a.port_id', 'd.id')
            ->join('mbmcomm.setup_shipping_mode AS e', 'a.ship_mode_id', 'e.id')
            ->leftjoin('mbmcomm.setup_shipping_company_name AS f', 'a.ship_company_id', 'f.id')
            ->leftjoin('mbmcomm.bill_of_entries AS boe', 'a.id', 'boe.import_master_id')
            ->leftJoin('mr_supplier as s', 'b.mr_supplier_id', 's.sup_id')
            ->leftJoin('uom', 'a.pkg_uom_id', 'uom.id')
            ->where('gi.status','>', 0)
            ->orderBy('gi.id', 'DESC')
            ->select('a.*', 'b.lc_number', 'c.cnt_name', 'd.port_name', 'e.shipping_mode_name', 'f.short_name AS shipping_company_name',
             'cf.file_no', 'boe.control_bank_sub_date', 's.sup_name', 'uom.measurement_short_name as pkg_uom', 'gi.id as challan_id','gi.challan_no', 'gi.gate_in_code','im.inspection_result')
            ->paginate($request->per_page);
//        return $this->commService->sortPaginate($query, $request);
        return new QueryBuilderBaseDataTableCollection($query, []);
    }
    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
