<?php

namespace App\Http\Controllers\StoreInventory;

use App\Http\Controllers\Controller;
use App\Services\Common\CommonService;
use DB;
use Illuminate\Http\Request;
use Validator;

class GateInController extends Controller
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
        return view('store_inventory/gate_in', compact('data'));
    }

    function list(Request $request) {

        $query = DB::table('mbmcomm.import_master AS a')
            ->join('mbmcomm.btb_master AS b', 'a.btb_master_id', 'b.id')
            ->leftJoin('cm_file AS cf', 'b.file_id', 'cf.id')
            ->leftJoin('mr_country AS c', 'a.country_id', 'c.cnt_id')
            ->leftJoin('mr_port AS d', 'a.port_id', 'd.id')
            ->join('mbmcomm.setup_shipping_mode AS e', 'a.ship_mode_id', 'e.id')
            ->leftjoin('mbmcomm.setup_shipping_company_name AS f', 'a.ship_company_id', 'f.id')
            ->leftjoin('mbmcomm.bill_of_entries AS boe', 'a.id', 'boe.import_master_id')
            ->leftJoin('mr_supplier as s', 'b.mr_supplier_id', 's.sup_id')
            ->leftJoin('uom', 'a.pkg_uom_id', 'uom.id')
            ->leftjoin('mbm_store_inventory.gate_in AS gi', 'a.id', 'gi.import_master_id')
            ->where('a.delivery', '<>', null)
            ->where('a.store_receive_status', '<>', 1)
            ->select('a.*', 'b.lc_number', 'c.cnt_name', 'd.port_name', 'e.shipping_mode_name', 'f.short_name AS shipping_company_name', 'cf.file_no', 'boe.control_bank_sub_date', 's.sup_name', 'uom.measurement_short_name as pkg_uom', 'gi.challan_no', 'gi.gate_in_code');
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
        $validator = Validator::make($request->all(), [
            'challan_no' => 'required | unique:mysql_store_inventory.mbm_store_inventory.gate_in,challan_no,' . $id . ',import_master_id',
        ]);
        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $data['message'][] = $message;
            }
            $data['type'] = 'error';
            return $data;
        }

        DB::beginTransaction();
        try {
            // $store_receive_status = 2;

            // if ($request->total_received_qty == $request->package) {
            //     $store_receive_status = 1;
            // }
            // DB::table('mbmcomm.import_master')->where('id', $id)->update(['store_receive_qty' => $request->total_received_qty, 'store_receive_status' => $store_receive_status]);

            $master_data = DB::table('mbmcomm.import_master as a')
                ->join('mbmcomm.btb_master as b', 'a.btb_master_id', 'b.id')
                ->leftJoin('mbmcomm.import_child as c', 'a.id', 'c.import_id')
                ->leftJoin('mbmcomm.import_child_pi as d', 'c.id', 'd.import_child_id')
                ->leftJoin('cm_pi_details as e', 'd.cm_pi_details_id', 'e.id')
                ->leftJoin('mr_order_entry as f', 'e.order_id', 'f.order_id')
                ->leftJoin('mr_style as g', 'f.mr_style_stl_id', 'g.stl_id')
                ->leftJoin('mr_article as h', 'e.art_id', 'h.id')

                ->select('a.*', 'b.mr_supplier_id', 'b.mr_cat_id', 'c.inv_no', 'c.inv_date', 'e.pi_id', 'f.mr_style_stl_id', 'f.mr_buyer_b_id', 'f.unit_id', 'g.stl_description', 'h.construction')
                ->where('a.id', $id)->first();
            $gate_in_code = 'GIN-' . date('y/m/d') . '-' . substr(number_format(time() * rand(), 0, '', ''), 0, 3);

            DB::table('mbm_store_inventory.gate_in')->updateOrInsert(
                ['import_master_id' => $id],
                [
                    'gate_in_code' => $gate_in_code,
                    'challan_no' => $request->challan_no,
                    'mr_cat_id' => $master_data->mr_cat_id ?? null,
                    'mr_supplier_id' => $master_data->mr_supplier_id ?? null,
                    'mr_style_stl_id' => $master_data->mr_style_stl_id ?? null,
                    'mr_buyer_b_id' => $master_data->mr_buyer_b_id ?? null,
                    'unit_id' => $master_data->unit_id ?? null,
                    'pi_id' => $master_data->pi_id ?? null,
                    'package' => $master_data->package ?? null,
                    'inv_no' => $master_data->inv_no ?? null,
                    'inv_date' => $master_data->inv_date ?? null,
                    'delivery' => $master_data->delivery ?? null,
                    'stl_description' => $master_data->stl_description ?? null,
                    'construction' => $master_data->construction ?? null,
                    'pkg_uom_id' => $master_data->pkg_uom_id ?? null,
                    'receive_date' => $request->receive_date,
                    'received_by' => auth()->user()->id,
                ]);

            DB::commit();
            $data['type'] = 'success';
            $data['message'] = 'Receive Qty Has Been Updated Successfully';
            $data['gate_in_code'] = $gate_in_code;
            return $data;
        } catch (\Exception $e) {
            DB::rollback();
            $data['type'] = 'error';
            $data['message'] = $e->getMessage();
            return $data;
        }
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

    public function slip_data($import_master_id)
    {
        DB::table('mbmcomm.import_master')->where('id', $import_master_id)->update(['store_receive_status' => 1]);
        DB::table('mbm_store_inventory.gate_in')->where('import_master_id', $import_master_id)->update(['status' => 1]);


        // $data['child_data'] = DB::table('mbmcomm.import_child as a')
        //     ->leftJoin('mbmcomm.import_child_pi as b', 'a.id', 'b.import_child_id')
        //     ->leftJoin('cm_pi_details as c', 'b.cm_pi_details_id', 'c.id')
        //     ->leftjoin('cm_pi_master as d', 'c.pi_id', 'd.id')
        //     ->leftJoin('mr_material_color as e', 'c.clr_id', 'e.clr_id')
        //     ->leftJoin('uom as f', 'c.uom', 'f.id')
        //     ->select('a.*', 'b.qty as challan_qty', 'd.pi_no', 'e.clr_name', 'f.measurement_short_name')
        //     ->where('a.import_id', $import_master_id)->get();
        // $data['master_data']['inv_no'] = $data['child_data']->first()->inv_no ?? null;
        // $data['master_data']['inv_date'] = $data['child_data']->first()->inv_date ?? null;
        // $data['master_data']['pi_no'] = $data['child_data']->first()->pi_no ?? null;

        $data = [];
        return $data;
    }
}
