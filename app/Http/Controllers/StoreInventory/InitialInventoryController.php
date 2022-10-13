<?php

namespace App\Http\Controllers\StoreInventory;

use App\Http\Controllers\Controller;
use App\Services\Common\CommonService;
use DB;
use Illuminate\Http\Request;

class InitialInventoryController extends Controller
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
        return view('store_inventory/initial_inventory', compact('data'));
    }

    function list(Request $request) {

        $query = DB::table('mbmcomm.import_master AS a')
            ->join('mbm_store_inventory.gate_in AS gi', 'a.id', 'gi.import_master_id')
            ->join('mbmcomm.btb_master AS b', 'a.btb_master_id', 'b.id')
            ->leftJoin('cm_file AS cf', 'b.file_id', 'cf.id')
            ->leftJoin('mr_country AS c', 'a.country_id', 'c.cnt_id')
            ->leftJoin('mr_port AS d', 'a.port_id', 'd.id')
            ->join('mbmcomm.setup_shipping_mode AS e', 'a.ship_mode_id', 'e.id')
            ->leftjoin('mbmcomm.setup_shipping_company_name AS f', 'a.ship_company_id', 'f.id')
            ->leftjoin('mbmcomm.bill_of_entries AS boe', 'a.id', 'boe.import_master_id')
            ->leftJoin('mr_supplier as s', 'b.mr_supplier_id', 's.sup_id')
            ->leftJoin('uom', 'a.pkg_uom_id', 'uom.id')
            ->where('gi.status', '>', 0)
            ->orderBy('gi.id', 'DESC')
            ->select('a.*', 'b.lc_number', 'c.cnt_name', 'd.port_name', 'e.shipping_mode_name', 'f.short_name AS shipping_company_name', 'cf.file_no', 'boe.control_bank_sub_date', 's.sup_name', 'uom.measurement_short_name as pkg_uom', 'gi.challan_no', 'gi.gate_in_code', 'gi.id as gate_in_id', 'gi.status as gate_in_status');
        return $this->commService->sortPaginate($query, $request);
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
        DB::beginTransaction();
        try {
            $total_receive_qty = 0;
            foreach($request->pi_data as $item){
                $total_receive_qty += $item['qty']??0;

                DB::table('mbm_store_inventory.gate_in_details')->updateOrInsert(
                    ['gate_in_id' => $request->gate_in_id, 'import_child_pi_id' => $item['import_child_pi_id']],
                    [
                        'cm_pi_details_id' => $item['cm_pi_details_id'],
                        'clr_id' => $item['clr_id'],
                        'pi_unit_price' => $item['pi_unit_price'],
                        'import_child_pi_qty' => $item['challan_qty'],
                        'receive_qty' => $item['qty']??0,
                        'pi_uom_id' => $item['pi_uom_id'],
                        'roll_qty' => $item['roll_qty'],
                    ]);
            }
            DB::table('mbm_store_inventory.gate_in')->where('id', $request->gate_in_id)->update(['total_receive_qty'=> $total_receive_qty, 'status'=>2]);
            DB::commit();
            $data['type'] = 'success';
            $data['message'] = 'Receive Qty Has Been Updated Successfully';
            return $data;
        } catch (\Exception $e) {
            DB::rollback();
            $data['type'] = 'error';
            $data['message'] = $e->getMessage();
            return $data;
        }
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

    public function get_pi_info($import_master_id, $gate_id)
    {
        try {
            $data['child_data'] = DB::table('mbmcomm.import_child as a')
                ->join('mbmcomm.import_child_pi as b', 'a.id', 'b.import_child_id')
                ->leftJoin('cm_pi_details as c', 'b.cm_pi_details_id', 'c.id')
                ->leftjoin('cm_pi_master as d', 'c.pi_id', 'd.id')
                ->leftJoin('mr_material_color as e', 'c.clr_id', 'e.clr_id')
                ->leftJoin('uom as f', 'c.uom', 'f.id')
                ->select('a.*', 'b.qty as challan_qty', 'b.id as import_child_pi_id', 'c.id as cm_pi_details_id', 'c.clr_id', 'c.pi_unit_price','c.uom as pi_uom_id', 'd.pi_no', 'e.clr_name', 'f.measurement_short_name')
                ->where('a.import_id', $import_master_id)->get();
            $data['master_data']['inv_no'] = $data['child_data']->first()->inv_no ?? null;
            $data['master_data']['inv_date'] = $data['child_data']->first()->inv_date ?? null;
            $data['master_data']['pi_no'] = $data['child_data']->first()->pi_no ?? null;
            $data['master_data']['gate_in_id'] = $gate_id;

            $gate_in_details = DB::table('mbm_store_inventory.gate_in_details')->where('gate_in_id', $gate_id)->get();
            collect($data['child_data'])->map(function($q) use($gate_in_details){
                $gate = $gate_in_details->where('import_child_pi_id', $q->import_child_pi_id)->first();
                $q->qty = isset($gate->receive_qty)?$gate->receive_qty:$q->challan_qty;
                $q->roll_qty = isset($gate->roll_qty)?$gate->roll_qty:null;
                return $q;
            });
            $data['type'] = 'success';
            return $data;
        } catch (\Exception $e) {
            $data['type'] = 'error';
            $data['message'] = $e->getMessage();
            return $data;
        }
    }
}
