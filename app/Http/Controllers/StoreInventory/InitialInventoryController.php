<?php

namespace App\Http\Controllers\StoreInventory;

use App\Http\Controllers\Controller;
use App\Models\StoreInventory\GateInDetails;
use App\Models\StoreInventory\InspectionMaster;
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
            ->leftJoin('mbm_store_inventory.gate_in AS gi', 'a.id', 'gi.import_master_id')
            ->leftJoin('mbmcomm.btb_master AS b', 'a.btb_master_id', 'b.id')
            ->leftJoin('cm_file AS cf', 'b.file_id', 'cf.id')
            ->leftJoin('mr_country AS c', 'a.country_id', 'c.cnt_id')
            ->leftJoin('mr_port AS d', 'a.port_id', 'd.id')
            ->leftJoin('mbmcomm.setup_shipping_mode AS e', 'a.ship_mode_id', 'e.id')
            ->leftJoin('mbmcomm.setup_shipping_company_name AS f', 'a.ship_company_id', 'f.id')
            ->leftJoin('mbmcomm.bill_of_entries AS boe', 'a.id', 'boe.import_master_id')
            ->leftJoin('mr_supplier as s', 'b.mr_supplier_id', 's.sup_id')
            ->leftJoin('uom', 'a.pkg_uom_id', 'uom.id')
            ->where('gi.status', '>', 0)
            ->orderBy('gi.id', 'DESC')
            ->select('a.*', 'b.lc_number', 'c.cnt_name', 'd.port_name', 'e.shipping_mode_name', 'f.short_name AS shipping_company_name', 
            'cf.file_no', 'boe.control_bank_sub_date', 's.sup_name', 'uom.measurement_short_name as pkg_uom', 'gi.challan_no', 'gi.gate_in_code', 
            'gi.id as gate_in_id', 'gi.status as gate_in_status', 'gi.mr_cat_id', 'gi.width');

        return $this->commService->sortPaginate($query, $request);
        // $data=$query->get();
        // $perPage = $request->itemsPerPage??10;
        // return (new Collection($data))->paginate($perPage);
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
            $total_roll_qty = collect($request->pi_data)->sum('roll_qty')??0;
            $total_receive_qty = collect($request->pi_data)->sum('qty')??0;
            $inspection = InspectionMaster::updateOrCreate(
                ['gi_id' => $request->gate_in_id],
                [
                    'inspection_date' => date('Y-m-d'),
                    'type' => $request->mr_cat_id,
                    'qty' => $total_receive_qty,
                    'uom' => $request->pkg_uom_id,
                    'package_qty' => $total_roll_qty,
                    'width' => $request->width,
                ]);
            $insId = $inspection->id;
            foreach ($request->pi_data as $item) {
                // $total_receive_qty += $item['qty'] ?? 0;
                // $total_roll_qty += $item['roll_qty'] ?? 0;

                $st_child_data = GateInDetails::updateOrCreate(
                    ['gate_in_id' => $request->gate_in_id, 'import_child_pi_id' => $item['import_child_pi_id']],
                    [
                        'cm_pi_details_id' => $item['cm_pi_details_id'],
                        'clr_id' => $item['clr_id'],
                        'pi_unit_price' => $item['pi_unit_price'],
                        'import_child_pi_qty' => $item['challan_qty'],
                        'receive_qty' => $item['qty'] ?? 0,
                        'pi_uom_id' => $item['pi_uom_id'],
                        'roll_qty' => $item['roll_qty'] ?? 0,
                        'mr_cat_item_id' => $item['mr_cat_item_id'] ?? null,
                        'order_id' => $item['order_id'] ?? null,
                        'art_id' => $item['art_id'] ?? null,
                    ]);
                if (in_array(2, explode(',', $request->mr_cat_id)) || in_array(3, explode(',', $request->mr_cat_id))) {
                    DB::table('mbm_store_inventory.st_accessories_inspection')->updateOrInsert(
                        ['gi_child_id' => $st_child_data->id],
                        [
                            'inspection_id' => $insId,
                            'received_qty' => $item['qty'] ?? 0,
                            'acc_code' => substr(number_format(time() * rand(), 0, '', ''), 0, 3) . date('ymd'),
                        ]);
                }
            }
            DB::table('mbm_store_inventory.gate_in')->where('id', $request->gate_in_id)->update(['width' => $request->width, 'total_roll_qty' => $total_roll_qty, 'total_receive_qty' => $total_receive_qty, 'status' => 2]);
            
            $total_receive_qty = DB::table('mbm_store_inventory.gate_in')->where('import_master_id', $request->import_master_id)->sum('total_receive_qty');
            if ($total_receive_qty < $request->package) {
                DB::table('mbmcomm.import_master')->where('id', $request->import_master_id)->update(['store_receive_status' => 2]);
            }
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
                ->leftJoin('mr_cat_item as g', 'c.mr_cat_item_id', 'g.id')
                ->leftJoin('mr_article as h', 'c.art_id', 'h.id')
                ->select('a.*', 'b.qty as challan_qty', 'b.id as import_child_pi_id', 'c.id as cm_pi_details_id', 'c.clr_id', 'c.pi_unit_price', 'c.uom as pi_uom_id', 'c.mr_cat_item_id', 'c.order_id', 'c.art_id', 'd.pi_no', 'e.clr_name', 'f.measurement_short_name', 'g.item_name', 'h.art_name')
                ->where('a.import_id', $import_master_id)->get();
            $data['master_data']['inv_no'] = $data['child_data']->first()->inv_no ?? null;
            $data['master_data']['inv_date'] = $data['child_data']->first()->inv_date ?? null;
            $data['master_data']['pi_no'] = $data['child_data']->first()->pi_no ?? null;
            $data['master_data']['gate_in_id'] = $gate_id;

            $gate_in_details = DB::table('mbm_store_inventory.gate_in_details')->where('gate_in_id', $gate_id)->get();
            collect($data['child_data'])->map(function ($q) use ($gate_in_details) {
                $gate = $gate_in_details->where('import_child_pi_id', $q->import_child_pi_id)->first();
                $q->qty = isset($gate->receive_qty) ? $gate->receive_qty : $q->challan_qty;
                $q->roll_qty = isset($gate->roll_qty) ? $gate->roll_qty : null;
                return $q;
            });
            $data['file'] = DB::table('mbm_store_inventory.st_file')->where(['subject_id' => $gate_id, 'subject_type' => 'gate_in'])->get();
            $data['type'] = 'success';
            return $data;
        } catch (\Exception $e) {
            $data['type'] = 'error';
            $data['message'] = $e->getMessage();
            return $data;
        }
    }
    public function get_roll_info($import_master_id, $gate_id)
    {
        try {
            $data['color'] = DB::table('mbm_store_inventory.gate_in_details as a')
                ->Join('mr_material_color as b', 'a.clr_id', 'b.clr_id')
                ->where('a.gate_in_id', $gate_id)
                ->select('b.clr_id', 'b.clr_name')
                ->get();
            $data['st_inspection_master'] = DB::table('mbm_store_inventory.st_inspection_master')->where('gi_id', $gate_id)->first();

            $data['inspection_roll'] = DB::table('mbm_store_inventory.st_inspection_fabric')
                ->where('inspection_id', $data['st_inspection_master']->id)
                ->select('id', 'inspection_id', 'sup_roll_no', 'roll_no', 'inv_width', 'act_width', 'lot_no', 'inv_yds', 'act_yds', 'clr_id', 'inv_point', 'inv_weight', 'inv_net_weight')
                ->get();
            $color = material_color_by_id();
            collect($data['inspection_roll'])->map(function ($q) use ($color) {
                $q->clr_name = $color[$q->clr_id]->clr_name ?? null;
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
    public function get_acc_info($import_master_id, $gate_id)
    {
        try {
            DB::statement(DB::raw('set @type_one=1'));
            $data1 = DB::table('mbm_store_inventory.gate_in_details as a')
                ->join('cm_pi_details as b', 'a.cm_pi_details_id', 'b.id')
                ->join('mr_booking_details as c', 'b.booking_id', 'c.booking_id')
                ->leftJoin('mr_material_color as d', 'a.clr_id', 'd.clr_id')
                ->leftJoin('mr_tape_color as e', 'c.tape_id', 'e.id')
                ->leftJoin('mr_tex_count as f', 'c.tex_id', 'f.id')
                ->leftJoin('mr_supplier_shades as g', 'c.shade_id', 'g.id')
                ->leftJoin('mr_product_size as h', 'c.size_id', 'h.id')
                ->leftJoin('uom as i', 'a.pi_uom_id', 'i.id')
                ->leftJoin('mr_cat_item as j', 'a.mr_cat_item_id', 'j.id')
                ->leftJoin('mr_article as k', 'a.art_id', 'k.id')
                ->where('a.gate_in_id', $gate_id)
                ->distinct()
                ->select('a.*', 'b.booking_id', 'c.id as booking_details_id', DB::raw('@type_one := @type_one AS type'), 'c.tape_id', 'c.shade_id', 'c.tex_id', 'c.qty', 'd.clr_name', 'e.tape_color', 'f.tex_name', 'g.shade_name', 'h.mr_product_pallete_name as size', 'i.measurement_short_name', 'j.item_name', 'k.art_name')
                ->get()->toArray();

            DB::statement(DB::raw('set @type_two=2'));
            DB::statement(DB::raw('set @default=null'));
            $data2 = DB::table('mbm_store_inventory.gate_in_details as a')
                ->leftJoin('cm_pi_details as b', 'a.cm_pi_details_id', 'b.id')
                ->leftJoin('mr_booking_size_details as c', 'b.booking_id', 'c.booking_id')
                ->leftJoin('mr_material_color as d', 'a.clr_id', 'd.clr_id')
                ->leftJoin('mr_tape_color as e', 'c.tape_id', 'e.id')
                ->leftJoin('uom as i', 'a.pi_uom_id', 'i.id')
                ->leftJoin('mr_cat_item as j', 'a.mr_cat_item_id', 'j.id')
                ->leftJoin('mr_article as k', 'a.art_id', 'k.id')
                ->where('a.gate_in_id', $gate_id)
                ->select('a.*', 'b.booking_id', 'c.id as booking_details_id', DB::raw('@type_two := @type_two AS type'), 'c.tape_id', DB::raw('@default := @default AS shade_id'), DB::raw('@default := @default AS tex_id'), 'c.size_name as size', 'c.qty', 'd.clr_name', 'e.tape_color', DB::raw('@default := @default AS tex_name'), DB::raw('@default := @default AS shade_name'), 'i.measurement_short_name', 'j.item_name', 'k.art_name')
                ->get()->toArray();

            $data['value'] = collect(array_merge($data1, $data2));

            $inserted_data = DB::table('mbm_store_inventory.st_accessories_details')->where('gate_in_id', $gate_id)->get();

            collect($data['value'])->map(function ($q) use ($inserted_data) {
                $ins_data = $inserted_data->where('type', $q->type)->where('booking_details_id', $q->booking_details_id)->where('booking_id', $q->booking_id)->where('booking_details_id', $q->booking_details_id)->where('gate_in_details_id', $q->id)->first();

                $q->receive_qty = null;
                $q->barcode = null;

                if ($ins_data) {
                    $q->receive_qty = $ins_data->receive_qty ?? null;
                    $q->barcode = $ins_data->barcode ?? null;
                }
                return $q;
            });
            $gateChildId = null;
            if(count($data['value']) > 0){
                $gateChildId = $data['value'][0]->id;
            }
            $data['acc_inspection'] = DB::table('mbm_store_inventory.st_accessories_inspection')
                ->select('id','acc_code', 'inspection_id')
                ->where('gi_child_id', $gateChildId)
                ->first();
            $data['type'] = 'success';
            return $data;
        } catch (\Exception $e) {
            $data['type'] = 'error';
            $data['message'] = $e->getMessage();
            return $data;
        }
    }
    public function roll_store(Request $request)
    {
        DB::beginTransaction();
        try {
            $st_inspection_master = $request->master_data;
            $rollData = [
                'inspection_id' => $st_inspection_master['id'],
                'gi_child_id' => $st_inspection_master['gi_id'],
                'sup_roll_no' => $request->roll_no,
                'roll_no' => date('ymd') . substr(number_format(time() * rand(), 0, '', ''), 0, 3),
                'inv_width' => $st_inspection_master['width'],
                'act_width' => $request->act_width,
                'lot_no' => $request->shade,
                'inv_yds' => $request->qty,
                'act_yds' => $request->act_qty,
                'clr_id' => $request->clr_id,
                'inv_point' => $request->point,
                'inv_weight' => $request->weight,
                'inv_net_weight' => $request->net_weight,
            ];
            $id = DB::table('mbm_store_inventory.st_inspection_fabric')->insertGetId($rollData);
            $rollData['id'] = $id;
            $rollData['clr_name'] = material_color_by_id()[$rollData['clr_id']]->clr_name ?? null;
            $data['roll_data'] = $rollData;
            $total_act_yds = DB::table('mbm_store_inventory.st_inspection_fabric')->where('inspection_id', $st_inspection_master['id'])->sum('act_yds');
            DB::table('mbm_store_inventory.st_inspection_master')->where('id', $st_inspection_master['id'])->update(['act_qty' => $total_act_yds]);
            DB::commit();
            $data['type'] = 'success';
            $data['message'] = 'Roll Has Been Updated Successfully';
            return $data;
        } catch (\Exception $e) {
            DB::rollback();
            $data['type'] = 'error';
            $data['message'] = $e->getMessage();
            return $data;
        }
    }
    public function acc_store(Request $request)
    {
        DB::beginTransaction();
        try {
            foreach ($request->acc_data as $acc_data) {
                DB::table('mbm_store_inventory.st_accessories_details')->updateOrInsert(
                    [
                        'gate_in_id' => $acc_data['gate_in_id'],
                        'gate_in_details_id' => $acc_data['id'],
                        'booking_id' => $acc_data['booking_id'],
                        'booking_details_id' => $acc_data['booking_details_id'],
                        'cm_pi_details_id' => $acc_data['cm_pi_details_id'],
                        'type' => $acc_data['type'],
                    ],
                    [
                        'clr_id' => $acc_data['clr_id'],
                        'pi_uom_id' => $acc_data['pi_uom_id'],
                        'qty' => $acc_data['qty'],
                        'size' => $acc_data['size'],
                        'receive_qty' => $acc_data['receive_qty'],
                        'mr_cat_item_id' => $acc_data['mr_cat_item_id'],
                        'art_id' => $acc_data['art_id'],
                        'order_id' => $acc_data['order_id'],
                        'tape_id' => $acc_data['tape_id'],
                        'shade_id' => $acc_data['shade_id'],
                        'tex_id' => $acc_data['tex_id'],
                        'barcode' => date('d') . substr(number_format(time() * rand(), 0, '', ''), 0, 3) . date('ym'),
                    ]);
            }

            DB::commit();
            $data['type'] = 'success';
            $data['message'] = 'Accessories Has Been Updated Successfully';
            return $data;
        } catch (\Exception $e) {
            DB::rollback();
            $data['type'] = 'error';
            $data['message'] = $e->getMessage();
            return $data;
        }
    }
    public function roll_delete($id, Request $request)
    {
        DB::beginTransaction();
        try {
            DB::table('mbm_store_inventory.st_inspection_fabric')->where('id', $id)->delete();
            $total_act_yds = DB::table('mbm_store_inventory.st_inspection_fabric')->where('inspection_id', $request->id)->sum('act_yds');
            DB::table('mbm_store_inventory.st_inspection_master')->where('id', $request->id)->update(['act_qty' => $total_act_yds]);
            DB::commit();
            $data['type'] = 'success';
            $data['message'] = 'Roll Has Been deleted Successfully';
            return $data;
        } catch (\Exception $e) {
            DB::rollback();
            $data['type'] = 'error';
            $data['message'] = $e->getMessage();
            return $data;
        }
    }
}
