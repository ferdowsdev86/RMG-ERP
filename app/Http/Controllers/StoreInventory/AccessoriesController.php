<?php

namespace App\Http\Controllers\StoreInventory;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Services\Common\CommonService;
use App\Models\StoreInventory\StStocks;
use Illuminate\Support\Facades\Validator;
use App\Models\StoreInventory\StInventory;

class AccessoriesController extends Controller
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

        $color_list = material_color_by_id();
        $ware_house_list = DB::table('mbm_store_inventory.st_warehouse')->get()->pluck('name', 'id');
        $bin_list = DB::table('mbm_store_inventory.st_bin')->get()->pluck('name', 'id');
        $buyer_list = buyer_by_id();
        $sup_list = supplier_by_id();
        $item_list = item_by_id();

        $st_accessories_info = DB::table(
            "mbm_store_inventory.st_accessories_inspection_summary as a"
        )
            ->leftJoin(
                "mbm_store_inventory.gate_in_details as gd",
                "a.gi_child_id",
                "gd.id"
            )
            ->leftJoin("mbm_store_inventory.gate_in as g", "g.id", "gd.gate_in_id")
            ->leftJoin(
                "mr_order_entry as ord",
                "ord.order_id",
                "a.order_id"
            )
            ->leftJoin(
                "mr_style as stl",
                "stl.stl_id",
                "a.stl_id"
            )

            ->where(function ($q) {
                $q->where("a.inspection_result", 1)->orWhere(
                    "a.nc_inspection_result",
                    1
                );
            })
            ->select(
                "a.nc_inspection_result as nc_inspection_result_status",
                "a.inspection_result as inspection_result_status",
                "a.acc_code",
                "a.id as st_inspection_id",
                "gd.clr_id",
                "a.gi_child_id as gate_in_details_id",
                "a.gate_in_id",
                "a.acc_code",
                "a.nc_status",
                "a.inspection_result",
                "a.nc_inspection_result",
                "a.checked_qty",
                "a.one_pt_five_status",
                "a.received_qty as receive_qty",
                "a.order_id",
                "a.mr_cat_item_id",
                "g.mr_supplier_id",
                "stl.stl_no",
                "ord.order_code",
                "g.mr_buyer_b_id",
                "g.challan_no",
                "a.stl_id as mr_style_stl_id",
            )
            ->orderByDesc("st_inspection_id")
            ->get();
        // dd($st_accessories_info);
        $st_inventory_info = StInventory::where('inspection_type', 'Accessories')->get()->keyby('item_inspection_id');

        $data["accessoriers"] = collect($st_accessories_info)->map(function ($q) use ($st_inventory_info, $color_list, $ware_house_list, $bin_list, $item_list, $sup_list, $buyer_list) {

            $q->bin_id = isset($st_inventory_info[$q->st_inspection_id]['bin_id']) ? $st_inventory_info[$q->st_inspection_id]['bin_id'] : '';
            $q->ware_house_id = isset($st_inventory_info[$q->st_inspection_id]['ware_house_id']) ? $st_inventory_info[$q->st_inspection_id]['ware_house_id'] : '';
            $q->bin_name = $q->bin_id != '' ? $bin_list[$q->bin_id] : '';
            $q->ware_house_name = $q->ware_house_id != '' ? $ware_house_list[$q->ware_house_id] : '';
            $q->color_name = isset($color_list[$q->clr_id]->clr_name) ? $color_list[$q->clr_id]->clr_name : '';
            $q->item_name = isset($item_list[$q->mr_cat_item_id]->item_name) ? $item_list[$q->mr_cat_item_id]->item_name : '';
            $q->sup_name = isset($sup_list[$q->mr_supplier_id]->sup_name) ? $sup_list[$q->mr_supplier_id]->sup_name : '';
            $q->buyer_name = isset($buyer_list[$q->mr_buyer_b_id]->b_name) ? $buyer_list[$q->mr_buyer_b_id]->b_name : '';
            
            return $q;
        });

        // ###################################################################
        // $st_accessories_info = DB::table("mbm_store_inventory.st_accessories_details as a")
        //     ->leftJoin(
        //         "mbm_store_inventory.st_accessories_inspection as sti",
        //         "sti.id",
        //         "a.st_acc_inspection_id"
        //     )
        //     ->leftJoin(
        //         "mbm_store_inventory.gate_in_details as gd",
        //         "gd.id",
        //         "a.gate_in_details_id"
        //     )
        //     ->leftJoin(
        //         "mbm_store_inventory.gate_in as gi",
        //         "gi.id",
        //         "gd.gate_in_id"
        //     )
        //     ->leftJoin(
        //         "mr_order_entry as ord",
        //         "ord.order_id",
        //         "a.order_id"
        //     )
        //     ->leftJoin(
        //         "mr_style as stl",
        //         "stl.stl_id",
        //         "ord.mr_style_stl_id"
        //     )
        //     ->where(function ($q) {
        //         $q->where("sti.inspection_result", 1)->orWhere(
        //             "sti.nc_inspection_result",
        //             1
        //         );
        //     })
        //     ->select(
        //         "a.*",
        //         "sti.nc_inspection_result as nc_inspection_result_status",
        //         "sti.inspection_result as inspection_result_status",
        //         "sti.acc_code",
        //         "sti.id as st_acc_inspection_id",
        //         "sti.acc_code",
        //         "sti.nc_status",
        //         "sti.inspection_result",
        //         "sti.nc_inspection_result",
        //         "sti.checked_qty",
        //         "sti.one_pt_five_status",
        //         "gd.mr_cat_item_id",
        //         "gi.mr_supplier_id",
        //         "stl.stl_no",
        //         "gi.mr_buyer_b_id",
        //         "gi.challan_no",
        //         "ord.mr_style_stl_id",
        //     )
        //     ->orderByDesc("a.id")
        //     ->get();




        // $st_inventory_info = StInventory::where('inspection_type','Accessories')->get()->keyby('item_inspection_id');

        // $data["accessoriers"] = collect($st_accessories_info)->map(function($q) use($st_inventory_info,$color_list,$ware_house_list,$bin_list,$item_list,$sup_list,$buyer_list){

        //     $q->bin_id = isset($st_inventory_info[$q->st_acc_inspection_id]['bin_id']) ? $st_inventory_info[$q->st_acc_inspection_id]['bin_id'] : '' ;
        //     $q->ware_house_id = isset($st_inventory_info[$q->st_acc_inspection_id]['ware_house_id']) ? $st_inventory_info[$q->st_acc_inspection_id]['ware_house_id'] :'';
        //     $q->bin_name = $q->bin_id != '' ? $bin_list[$q->bin_id] : '' ;
        //     $q->ware_house_name = $q->ware_house_id != '' ? $ware_house_list[$q->ware_house_id] :'';
        //     $q->color_name = isset($color_list[$q->clr_id]->clr_name) ? $color_list[$q->clr_id]->clr_name :'';
        //     $q->item_name = isset($item_list[$q->mr_cat_item_id]->item_name) ? $item_list[$q->mr_cat_item_id]->item_name :'';
        //     $q->sup_name = isset($sup_list[$q->mr_supplier_id]->sup_name) ? $sup_list[$q->mr_supplier_id]->sup_name :'';
        //     $q->buyer_name = isset($buyer_list[$q->mr_buyer_b_id]->b_name) ? $buyer_list[$q->mr_buyer_b_id]->b_name :'';
        //     return $q;
        // });


        return view("store_inventory.accessories_inventory", compact("data"));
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
        // dd($request->all());
        $ware_house_list = DB::table('mbm_store_inventory.st_warehouse')->get()->pluck('name', 'id');
        $bin_list = DB::table('mbm_store_inventory.st_bin')->get()->pluck('name', 'id');

        $input = $request->all();
        $data["type"] = "error";

        $validator = Validator::make($request->all(), [
            "warehouse_id" => "required",
            "bin_id" => "required",
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $data["message"][] = $message;
            }
            return $data;
        }

        DB::beginTransaction();
        try {
            // dd($input);
            $unit_id = DB::table('mbm_store_inventory.st_warehouse')->where('id', $input['warehouse_id'])->pluck('unit_id')->first();
            // get gate in details
            $getGid = DB::table('mbm_store_inventory.gate_in_details as gd')
                ->select('gd.id', 'gd.cm_pi_details_id', 'gd.pi_id')
                ->where('gd.id', $request->inspection_data['gate_in_details_id'])
                ->first();
            if ($getGid == null || $getGid->pi_id == null) {
                $data["message"] = "PI Info not found!, Please contact IT Team";
                return $data;
            }
            if ($getGid->cm_pi_details_id == null) {
                $getPi = DB::table('cm_pi_details')
                    ->select('id as pi_details_id', 'pi_qty', 'pi_value', 'depends_on')
                    ->where('pi_id', $getGid->pi_id)
                    ->first();
                DB::table('mbm_store_inventory.gate_in_details')
                    ->where('id', $getGid->id)
                    ->update(['cm_pi_details_id' => $getPi->pi_details_id]);
            } else {
                $getPi = DB::table('cm_pi_details')
                    ->select('id as pi_details_id', 'pi_qty', 'pi_value', 'depends_on')
                    ->where('id', $getGid->cm_pi_details_id)
                    ->first();
            }
            $item_id = $input['inspection_data']['mr_cat_item_id'];
            $pi_qty = $getPi->pi_qty ?? 0;
            $pi_value = $getPi->pi_value ?? 0;
            $pi_details_id = $getPi->pi_details_id;
            $unitPrice = 0;
            if ($pi_qty > 0 && $pi_value > 0) {
                $unitPrice = number_format((float)$pi_value / $pi_qty, 2, '.', '');
            }

            $accInsId = DB::table('mbm_store_inventory.st_accessories_inspection_summary')
                ->where('acc_code', $input['acc_code'])->pluck('st_acc_inspection_id')->first() ?? '';
            if ($accInsId != '') {
                $accesories_detail_info = DB::table('mbm_store_inventory.st_accessories_details')->where('st_acc_inspection_id', $accInsId)->where('receive_qty', '>', 0)->get();
            } else {
                $accesories_detail_info = DB::table('mbm_store_inventory.st_accessories_details')->where('st_acc_inspection_sum_id', $input['inspection_data']['st_inspection_id'])->get();
            }

            if ($accesories_detail_info == null) {
                $accesories_detail_info = DB::table('mbm_store_inventory.st_accessories_details')->where('st_acc_inspection_sum_id', $input['inspection_data']['st_inspection_id'])->get();
            }


            /*if(in_array($getPi->depends_on, [3,5])){
                $accInsId = DB::table('mbm_store_inventory.st_accessories_inspection_summary')
                    ->where('acc_code', $input['acc_code'])->pluck('st_acc_inspection_id')->first()??'';
                if($accInsId != ''){
                    $accesories_detail_info = DB::table('mbm_store_inventory.st_accessories_details')->where('st_acc_inspection_id',$accInsId)->get();
                }else{
                    $accesories_detail_info = DB::table('mbm_store_inventory.st_accessories_details')->where('st_acc_inspection_sum_id',$input['inspection_data']['st_inspection_id'])->get();
                }
            }else{
                // item name
                $itemName = $input['inspection_data']['item_name']??'';
                if($item_id == 167 || $item_id == 632){
                    $accesories_detail_info = DB::table('mbm_store_inventory.st_accessories_details')->where('st_acc_inspection_sum_id',$input['inspection_data']['st_inspection_id'])->get();
                }else{
                    $accesories_detail_info = DB::table('mbm_store_inventory.st_accessories_details')->where('st_acc_inspection_sum_id',$input['inspection_data']['st_inspection_id'])->get();
                }
                
            }*/

            // if (!isset($accesories_detail_info->first()->depends_on)) {
            //     $cm_pi_details = DB::table('cm_pi_details')->whereIn('id', $accesories_detail_info->pluck('cm_pi_details_id'))->get()->keyBy('id');
            //     collect($accesories_detail_info)->map(function ($q) use ($cm_pi_details) {
            //         $q->depends_on = isset($cm_pi_details[$q->cm_pi_details_id]) ? $cm_pi_details[$q->cm_pi_details_id]->depends_on : $q->depends_on;
            //         $q->booking_id = isset($cm_pi_details[$q->cm_pi_details_id]) ? $cm_pi_details[$q->cm_pi_details_id]->booking_id : $q->booking_id;
            //         $q->clr_id = ((!isset($q->clr_id)) && isset($cm_pi_details[$q->cm_pi_details_id])) ? $cm_pi_details[$q->cm_pi_details_id]->clr_id : $q->clr_id;
            //         $q->pi_uom_id = ((!isset($q->pi_uom_id)||$q->pi_uom_id=='0') && isset($cm_pi_details[$q->cm_pi_details_id])) ? $cm_pi_details[$q->cm_pi_details_id]->uom : $q->pi_uom_id;
            //     });
            // }
            $depends_on = collect($accesories_detail_info)->first()->depends_on;
            // dd($depends_on);
            // $item_id = $input['inspection_data']['mr_cat_item_id'];
            $current_st_inventory = StInventory::where('item_inspection_id', $input['inspection_data']['st_inspection_id'])
                ->where('inspection_type', 'Accessories')
                ->first();

            if ($item_id == 26 || $item_id == 586 || $item_id == 189 || $item_id == 636) {
                /*
                 * Zipper Section start
                 *
                 * */

                $prev_stock_qty = 0;
                // dd($accesories_detail_info);
                $accesories_detail_info = collect($accesories_detail_info)->map(function ($q) use ($input) {
                    $current_stock_data = StStocks::where('order_id', $input['inspection_data']['order_id'])
                        ->where('item_id', $input['inspection_data']['mr_cat_item_id'])
                        ->where('clr_id', $input['inspection_data']['clr_id'])
                        ->where('tape_id', $q->tape_id)
                        ->where('size_length', $q->size_length)
                        ->first();

                    $q->current_stock_data = $current_stock_data;
                    $q->current_stock_qty = $current_stock_data != null ? $current_stock_data->qty : 0;

                    return $q;
                });

                // dd($accesories_detail_info);

                if ($current_st_inventory != null) {
                    // dd('no');

                    $storeData = StInventory::where('item_inspection_id', $input['inspection_data']['st_inspection_id'])
                        ->where('inspection_type', 'Accessories')
                        ->update(
                            [
                                'ware_house_id' => $input['warehouse_id'],
                                'bin_id' => $input['bin_id'],
                                'pi_details_id' => $pi_details_id,
                                'unit_price' => $unitPrice,
                                'updated_by' => auth()->user()->id
                            ]
                        );
                } else {

                    for ($i = 0; $i < count($accesories_detail_info); $i++) {

                        $storeData = StInventory::create(
                            [
                                'inspection_id' => $input['inspection_data']['st_inspection_id'],
                                'acc_code' => $input['inspection_data']['acc_code'],
                                'item_inspection_id' => $input['inspection_data']['st_inspection_id'],
                                'ware_house_id' => $input['warehouse_id'],
                                'bin_id' => $input['bin_id'],
                                'gate_in_id' => $input['gate_in_id'],
                                'gate_in_details_id' => $input['inspection_data']['gate_in_details_id'],
                                'pi_details_id' => $pi_details_id,
                                'unit_price' => $unitPrice,
                                'clr_id' => $input['inspection_data']['clr_id'],
                                'sup_id' => $input['inspection_data']['mr_supplier_id'],
                                'style_id' => $input['inspection_data']['mr_style_stl_id'],
                                'buyer_id' => $input['inspection_data']['mr_buyer_b_id'],
                                'challan_no' => $input['inspection_data']['challan_no'],
                                'order_id' => $input['inspection_data']['order_id'],
                                'item_id' => $input['inspection_data']['mr_cat_item_id'],
                                'uom_id' => isset($accesories_detail_info[$i]->pi_uom_id) ? $accesories_detail_info[$i]->pi_uom_id : 0,
                                'qty' => $accesories_detail_info[$i]->receive_qty,
                                'stock_qty' => $prev_stock_qty,
                                'remaining_qty' => $accesories_detail_info[$i]->receive_qty,
                                'tape_id' => $accesories_detail_info[$i]->tape_id,
                                'depends_on' => 3,
                                'size_length' => $accesories_detail_info[$i]->size_length,
                                'inspection_type' => 'Accessories',
                                'created_by' => auth()->user()->id
                            ]
                        );

                        if ($accesories_detail_info[$i]->current_stock_data != null) {

                            $current_stock_qty = $accesories_detail_info[$i]->current_stock_qty;
                            $updated_stock_qty = $current_stock_qty + $accesories_detail_info[$i]->receive_qty;

                            StStocks::where('order_id', $input['inspection_data']['order_id'])
                                ->where('item_id', $input['inspection_data']['mr_cat_item_id'])
                                ->where('clr_id', $input['inspection_data']['clr_id'])
                                ->where('tape_id', $accesories_detail_info[$i]->tape_id)
                                ->where('size_length', $accesories_detail_info[$i]->size_length)
                                ->update(
                                    [

                                        'qty' => $updated_stock_qty,
                                        'updated_by' => auth()->user()->id,
                                        'bin_id' => $input['bin_id'],
                                        'unit_id' => $unit_id
                                    ]
                                );
                        } else {

                            StStocks::create(
                                [
                                    'order_id' => $input['inspection_data']['order_id'],
                                    'item_id' => $input['inspection_data']['mr_cat_item_id'],
                                    'clr_id' => $input['inspection_data']['clr_id'],
                                    'qty' => $accesories_detail_info[$i]->receive_qty,
                                    'garment_qty' => $accesories_detail_info[$i]->garments_qty,
                                    'pi_consumption' => $accesories_detail_info[$i]->consumption,
                                    'uom_id' => isset($accesories_detail_info[$i]->pi_uom_id) ? $accesories_detail_info[$i]->pi_uom_id : 0,
                                    'tape_id' => $accesories_detail_info[$i]->tape_id,
                                    'depends_on' => 3,
                                    'size_length' => $accesories_detail_info[$i]->size_length,
                                    'item_type' => 2,
                                    'acc_type' => 1,
                                    'created_by' => auth()->user()->id,
                                    'bin_id' => $input['bin_id'],
                                    'unit_id' => $unit_id
                                ]
                            );
                        }
                    }
                }

                $data["warehouse_id"] = $input['warehouse_id'];
                $data["warehouse_name"] = $ware_house_list[$data["warehouse_id"]];
                $data["bin_id"] = $input['bin_id'];
                $data["bin_name"] =  $bin_list[$input['bin_id']];

                /*
                 * Zipper Section End
                 *
                 * */
            } else if ($item_id == 167 || $item_id == 632) {
                /*
                 * Start Thread Information
                 *
                 * */

                $prev_stock_qty = 0;

                $accesories_detail_info = collect($accesories_detail_info)->map(function ($q) use ($input) {

                    $current_stock_data = StStocks::where('order_id', $input['inspection_data']['order_id'])
                        ->where('item_id', $input['inspection_data']['mr_cat_item_id'])
                        ->where('clr_id', $input['inspection_data']['clr_id'])
                        /*->where('tape_id',$q->tape_id)
                    ->where('size_length',$q->size_length)*/
                        ->where('shade_id', $q->shade_id)
                        ->where('tex_id', $q->tex_id)
                        ->first();

                    $q->current_stock_data = $current_stock_data;
                    $q->current_stock_qty = $current_stock_data != null ? $current_stock_data->qty : 0;

                    return $q;
                });

                // dd($accesories_detail_info);

                if ($current_st_inventory != null) {
                    // dd('no');

                    $storeData = StInventory::where('item_inspection_id', $input['inspection_data']['st_inspection_id'])
                        ->where('inspection_type', 'Accessories')
                        ->update(
                            [
                                'ware_house_id' => $input['warehouse_id'],
                                'bin_id' => $input['bin_id'],
                                'pi_details_id' => $pi_details_id,
                                'unit_price' => $unitPrice,
                                'updated_by' => auth()->user()->id
                            ]
                        );
                } else {

                    for ($i = 0; $i < count($accesories_detail_info); $i++) {

                        $storeData = StInventory::create(
                            [
                                'inspection_id' => $input['inspection_data']['st_inspection_id'],
                                'acc_code' => $input['inspection_data']['acc_code'],
                                'item_inspection_id' => $input['inspection_data']['st_inspection_id'],
                                'ware_house_id' => $input['warehouse_id'],
                                'bin_id' => $input['bin_id'],
                                'gate_in_id' => $input['gate_in_id'],
                                'gate_in_details_id' => $input['inspection_data']['gate_in_details_id'],
                                'pi_details_id' => $pi_details_id,
                                'unit_price' => $unitPrice,
                                'clr_id' => $input['inspection_data']['clr_id'],
                                'sup_id' => $input['inspection_data']['mr_supplier_id'],
                                'style_id' => $input['inspection_data']['mr_style_stl_id'],
                                'buyer_id' => $input['inspection_data']['mr_buyer_b_id'],
                                'challan_no' => $input['inspection_data']['challan_no'],
                                'order_id' => $input['inspection_data']['order_id'],
                                'item_id' => $input['inspection_data']['mr_cat_item_id'],
                                'uom_id' => $input['inspection_data']['st_inspection_id'],
                                'shade_id' => $accesories_detail_info[$i]->shade_id,
                                'tex_id' => $accesories_detail_info[$i]->tex_id,
                                'qty' => $accesories_detail_info[$i]->receive_qty,
                                'stock_qty' => $prev_stock_qty,
                                'remaining_qty' => $accesories_detail_info[$i]->receive_qty,
                                'inspection_type' => 'Accessories',
                                'created_by' => auth()->user()->id
                            ]
                        );

                        if ($accesories_detail_info[$i]->current_stock_data != null) {

                            $current_stock_qty = $accesories_detail_info[$i]->current_stock_qty;
                            $updated_stock_qty = $current_stock_qty + $accesories_detail_info[$i]->receive_qty;

                            StStocks::where('order_id', $input['inspection_data']['order_id'])
                                ->where('item_id', $input['inspection_data']['mr_cat_item_id'])
                                ->where('clr_id', $input['inspection_data']['clr_id'])
                                /*->where('tape_id',$accesories_detail_info[$i]->tape_id)
                            ->where('size_length',$accesories_detail_info[$i]->size_length)*/
                                ->where('shade_id', $accesories_detail_info[$i]->shade_id)
                                ->where('tex_id', $accesories_detail_info[$i]->tex_id)
                                ->update(
                                    [
                                        'qty' => $updated_stock_qty,
                                        'updated_by' => auth()->user()->id,
                                        'bin_id' => $input['bin_id'],
                                        'unit_id' => $unit_id
                                    ]
                                );
                        } else {

                            StStocks::create(
                                [
                                    'order_id' => $input['inspection_data']['order_id'],
                                    'item_id' => $input['inspection_data']['mr_cat_item_id'],
                                    'clr_id' => $input['inspection_data']['clr_id'],
                                    'qty' => $accesories_detail_info[$i]->receive_qty,
                                    'garment_qty' => $accesories_detail_info[$i]->garments_qty,
                                    'pi_consumption' => $accesories_detail_info[$i]->consumption,
                                    'uom_id' => 7,
                                    'tape_id' => $accesories_detail_info[$i]->tape_id,
                                    'depends_on' => 3,
                                    'size_length' => $accesories_detail_info[$i]->size_length,
                                    'shade_id' => $accesories_detail_info[$i]->shade_id,
                                    'tex_id' => $accesories_detail_info[$i]->tex_id,
                                    'item_type' => 2,
                                    'acc_type' => 1,
                                    'created_by' => auth()->user()->id,
                                    'bin_id' => $input['bin_id'],
                                    'unit_id' => $unit_id
                                ]
                            );
                        }
                    }
                }

                $data["warehouse_id"] = $input['warehouse_id'];
                $data["warehouse_name"] = $ware_house_list[$data["warehouse_id"]];
                $data["bin_id"] = $input['bin_id'];
                $data["bin_name"] =  $bin_list[$input['bin_id']];

                /*
                 * End Thread Information
                 *
                 * */
            } else {
                if ($depends_on == 0) {
                    $prev_stock_qty = 0;
                    $accesories_detail_info = collect($accesories_detail_info)->map(function ($q) use ($input) {

                        $current_stock_data = StStocks::where('order_id', $input['inspection_data']['order_id'])
                            ->where('item_id', $input['inspection_data']['mr_cat_item_id'])
                            ->first();
                        $q->current_stock_data = $current_stock_data;
                        $q->current_stock_qty = $current_stock_data != null ? $current_stock_data->qty : 0;
                        return $q;
                    });

                    if ($current_st_inventory != null) {
                        $storeData = StInventory::where('item_inspection_id', $input['inspection_data']['st_inspection_id'])
                            ->where('inspection_type', 'Accessories')
                            ->update(
                                [
                                    'ware_house_id' => $input['warehouse_id'],
                                    'bin_id' => $input['bin_id'],
                                    'pi_details_id' => $pi_details_id,
                                    'unit_price' => $unitPrice,
                                    'updated_by' => auth()->user()->id
                                ]
                            );
                    } else {
                        for ($i = 0; $i < count($accesories_detail_info); $i++) {
                            $storeData = StInventory::create(
                                [
                                    'inspection_id' => $input['inspection_data']['st_inspection_id'],
                                    'acc_code' => $input['inspection_data']['acc_code'],
                                    'item_inspection_id' => $input['inspection_data']['st_inspection_id'],
                                    'ware_house_id' => $input['warehouse_id'],
                                    'bin_id' => $input['bin_id'],
                                    'gate_in_id' => $input['gate_in_id'],
                                    'gate_in_details_id' => $input['inspection_data']['gate_in_details_id'],
                                    'pi_details_id' => $pi_details_id,
                                    'unit_price' => $unitPrice,
                                    'clr_id' => $input['inspection_data']['clr_id'],
                                    'sup_id' => $input['inspection_data']['mr_supplier_id'],
                                    'style_id' => $input['inspection_data']['mr_style_stl_id'],
                                    'buyer_id' => $input['inspection_data']['mr_buyer_b_id'],
                                    'challan_no' => $input['inspection_data']['challan_no'],
                                    'order_id' => $input['inspection_data']['order_id'],
                                    'item_id' => $input['inspection_data']['mr_cat_item_id'],
                                    'uom_id' => isset($accesories_detail_info[$i]->pi_uom_id) ? $accesories_detail_info[$i]->pi_uom_id : 0,
                                    'depends_on' => $depends_on,
                                    'qty' => $accesories_detail_info[$i]->receive_qty,
                                    'stock_qty' => $prev_stock_qty,
                                    'remaining_qty' => $accesories_detail_info[$i]->receive_qty,
                                    'inspection_type' => 'Accessories',
                                    'created_by' => auth()->user()->id
                                ]
                            );

                            if ($accesories_detail_info[$i]->current_stock_data != null) {
                                $current_stock_qty = $accesories_detail_info[$i]->current_stock_qty;
                                $updated_stock_qty = $current_stock_qty + $accesories_detail_info[$i]->receive_qty;
                                StStocks::where('order_id', $input['inspection_data']['order_id'])
                                    ->where('item_id', $input['inspection_data']['mr_cat_item_id'])
                                    ->where('size_id', $accesories_detail_info[$i]->size_id)
                                    ->update(
                                        [
                                            'qty' => $updated_stock_qty,
                                            'updated_by' => auth()->user()->id,
                                            'bin_id' => $input['bin_id'],
                                            'unit_id' => $unit_id
                                        ]
                                    );
                            } else {
                                StStocks::create(
                                    [
                                        'order_id' => $input['inspection_data']['order_id'],
                                        'item_id' => $input['inspection_data']['mr_cat_item_id'],
                                        'clr_id' => $input['inspection_data']['clr_id'],
                                        'qty' => $accesories_detail_info[$i]->receive_qty,
                                        'garment_qty' => $accesories_detail_info[$i]->garments_qty,
                                        'pi_consumption' => $accesories_detail_info[$i]->consumption,
                                        'uom_id' => isset($accesories_detail_info[$i]->pi_uom_id) ? $accesories_detail_info[$i]->pi_uom_id : 0,
                                        'depends_on' => $depends_on,
                                        'item_type' => 2,
                                        'acc_type' => 1,
                                        'created_by' => auth()->user()->id,
                                        'bin_id' => $input['bin_id'],
                                        'unit_id' => $unit_id
                                    ]
                                );
                            }
                        }
                    }

                    $data["warehouse_id"] = $input['warehouse_id'];
                    $data["warehouse_name"] = $ware_house_list[$data["warehouse_id"]];
                    $data["bin_id"] = $input['bin_id'];
                    $data["bin_name"] =  $bin_list[$input['bin_id']];
                } else if ($depends_on == 1) {
                    $prev_stock_qty = 0;
                    $accesories_detail_info = collect($accesories_detail_info)->map(function ($q) use ($input) {

                        $current_stock_data = StStocks::where('order_id', $input['inspection_data']['order_id'])
                            ->where('item_id', $input['inspection_data']['mr_cat_item_id'])
                            ->where('clr_id', $q->clr_id)
                            ->first();
                        $q->current_stock_data = $current_stock_data;
                        $q->current_stock_qty = $current_stock_data != null ? $current_stock_data->qty : 0;

                        return $q;
                    });

                    // dd($current_st_inventory);

                    if ($current_st_inventory != null) {
                        // dd('no');

                        $storeData = StInventory::where('item_inspection_id', $input['inspection_data']['st_inspection_id'])
                            ->where('inspection_type', 'Accessories')
                            ->update(
                                [
                                    'ware_house_id' => $input['warehouse_id'],
                                    'bin_id' => $input['bin_id'],
                                    'pi_details_id' => $pi_details_id,
                                    'unit_price' => $unitPrice,
                                    'updated_by' => auth()->user()->id
                                ]
                            );
                    } else {

                        for ($i = 0; $i < count($accesories_detail_info); $i++) {

                            $storeData = StInventory::create(
                                [
                                    'inspection_id' => $input['inspection_data']['st_inspection_id'],
                                    'acc_code' => $input['inspection_data']['acc_code'],
                                    'item_inspection_id' => $input['inspection_data']['st_inspection_id'],
                                    'ware_house_id' => $input['warehouse_id'],
                                    'bin_id' => $input['bin_id'],
                                    'gate_in_id' => $input['gate_in_id'],
                                    'gate_in_details_id' => $input['inspection_data']['gate_in_details_id'],
                                    'pi_details_id' => $pi_details_id,
                                    'unit_price' => $unitPrice,
                                    'clr_id' => $input['inspection_data']['clr_id'],
                                    'sup_id' => $input['inspection_data']['mr_supplier_id'],
                                    'style_id' => $input['inspection_data']['mr_style_stl_id'],
                                    'buyer_id' => $input['inspection_data']['mr_buyer_b_id'],
                                    'challan_no' => $input['inspection_data']['challan_no'],
                                    'order_id' => $input['inspection_data']['order_id'],
                                    'item_id' => $input['inspection_data']['mr_cat_item_id'],
                                    'uom_id' => isset($accesories_detail_info[$i]->pi_uom_id) ? $accesories_detail_info[$i]->pi_uom_id : 0,
                                    'qty' => $accesories_detail_info[$i]->receive_qty,
                                    'stock_qty' => $prev_stock_qty,
                                    'remaining_qty' => $accesories_detail_info[$i]->receive_qty,
                                    'inspection_type' => 'Accessories',
                                    'created_by' => auth()->user()->id
                                ]
                            );

                            if ($accesories_detail_info[$i]->current_stock_data != null) {
                                $current_stock_qty = $accesories_detail_info[$i]->current_stock_qty;
                                $updated_stock_qty = $current_stock_qty + $accesories_detail_info[$i]->receive_qty;

                                StStocks::where('order_id', $input['inspection_data']['order_id'])
                                    ->where('item_id', $input['inspection_data']['mr_cat_item_id'])
                                    ->where('clr_id', $accesories_detail_info[$i]->clr_id)
                                    ->update(
                                        [
                                            'qty' => $updated_stock_qty,
                                            'updated_by' => auth()->user()->id,
                                            'bin_id' => $input['bin_id'],
                                            'unit_id' => $unit_id
                                        ]
                                    );
                            } else {
                                StStocks::create(
                                    [
                                        'order_id' => $input['inspection_data']['order_id'],
                                        'item_id' => $input['inspection_data']['mr_cat_item_id'],
                                        'clr_id' => $input['inspection_data']['clr_id'],
                                        'qty' => $accesories_detail_info[$i]->receive_qty,
                                        'garment_qty' => $accesories_detail_info[$i]->garments_qty,
                                        'pi_consumption' => $accesories_detail_info[$i]->consumption,
                                        'uom_id' => isset($accesories_detail_info[$i]->pi_uom_id) ? $accesories_detail_info[$i]->pi_uom_id : 0,
                                        'depends_on' => $depends_on,
                                        'item_type' => 2,
                                        'acc_type' => 1,
                                        'created_by' => auth()->user()->id,
                                        'bin_id' => $input['bin_id'],
                                        'unit_id' => $unit_id
                                    ]
                                );
                            }
                        }
                    }

                    $data["warehouse_id"] = $input['warehouse_id'];
                    $data["warehouse_name"] = $ware_house_list[$data["warehouse_id"]];
                    $data["bin_id"] = $input['bin_id'];
                    $data["bin_name"] =  $bin_list[$input['bin_id']];
                } else if ($depends_on == 2) {
                    $prev_stock_qty = 0;
                    $accesories_detail_info = collect($accesories_detail_info)->map(function ($q) use ($input) {

                        $current_stock_data = StStocks::where('order_id', $input['inspection_data']['order_id'])
                            ->where('item_id', $input['inspection_data']['mr_cat_item_id'])
                            ->where('size_id', $q->size_id)
                            ->first();

                        $q->current_stock_data = $current_stock_data;
                        $q->current_stock_qty = $current_stock_data != null ? $current_stock_data->qty : 0;

                        return $q;
                    });

                    // dd($current_st_inventory);

                    if ($current_st_inventory != null) {
                        // dd('no');

                        $storeData = StInventory::where('item_inspection_id', $input['inspection_data']['st_inspection_id'])
                            ->where('inspection_type', 'Accessories')
                            ->update(
                                [
                                    'ware_house_id' => $input['warehouse_id'],
                                    'bin_id' => $input['bin_id'],
                                    'pi_details_id' => $pi_details_id,
                                    'unit_price' => $unitPrice,
                                    'updated_by' => auth()->user()->id
                                ]
                            );
                    } else {

                        for ($i = 0; $i < count($accesories_detail_info); $i++) {

                            $storeData = StInventory::create(
                                [
                                    'inspection_id' => $input['inspection_data']['st_inspection_id'],
                                    'acc_code' => $input['inspection_data']['acc_code'],
                                    'item_inspection_id' => $input['inspection_data']['st_inspection_id'],
                                    'ware_house_id' => $input['warehouse_id'],
                                    'bin_id' => $input['bin_id'],
                                    'gate_in_id' => $input['gate_in_id'],
                                    'gate_in_details_id' => $input['inspection_data']['gate_in_details_id'],
                                    'pi_details_id' => $pi_details_id,
                                    'unit_price' => $unitPrice,
                                    'clr_id' => $input['inspection_data']['clr_id'],
                                    'sup_id' => $input['inspection_data']['mr_supplier_id'],
                                    'style_id' => $input['inspection_data']['mr_style_stl_id'],
                                    'buyer_id' => $input['inspection_data']['mr_buyer_b_id'],
                                    'challan_no' => $input['inspection_data']['challan_no'],
                                    'order_id' => $input['inspection_data']['order_id'],
                                    'item_id' => $input['inspection_data']['mr_cat_item_id'],
                                    'uom_id' => isset($accesories_detail_info[$i]->pi_uom_id) ? $accesories_detail_info[$i]->pi_uom_id : 0,
                                    'qty' => $accesories_detail_info[$i]->receive_qty,
                                    'stock_qty' => $prev_stock_qty,
                                    'remaining_qty' => $accesories_detail_info[$i]->receive_qty,
                                    'size_id' => $accesories_detail_info[$i]->size_id,
                                    'inspection_type' => 'Accessories',
                                    'created_by' => auth()->user()->id
                                ]
                            );

                            if ($accesories_detail_info[$i]->current_stock_data != null) {

                                $current_stock_qty = $accesories_detail_info[$i]->current_stock_qty;
                                $updated_stock_qty = $current_stock_qty + $accesories_detail_info[$i]->receive_qty;

                                StStocks::where('order_id', $input['inspection_data']['order_id'])
                                    ->where('item_id', $input['inspection_data']['mr_cat_item_id'])
                                    // ->where('size_id',$q->size_id)
                                    ->where('size_id', $accesories_detail_info[$i]->size_id)
                                    ->update(
                                        [
                                            'qty' => $updated_stock_qty,
                                            'updated_by' => auth()->user()->id,
                                            'bin_id' => $input['bin_id'],
                                            'unit_id' => $unit_id
                                        ]
                                    );
                            } else {

                                StStocks::create(
                                    [
                                        'order_id' => $input['inspection_data']['order_id'],
                                        'item_id' => $input['inspection_data']['mr_cat_item_id'],
                                        'clr_id' => $input['inspection_data']['clr_id'],
                                        'qty' => $accesories_detail_info[$i]->receive_qty,
                                        'garment_qty' => $accesories_detail_info[$i]->garments_qty,
                                        'pi_consumption' => $accesories_detail_info[$i]->consumption,
                                        'uom_id' => isset($accesories_detail_info[$i]->pi_uom_id) ? $accesories_detail_info[$i]->pi_uom_id : 0,
                                        'size_id' => $accesories_detail_info[$i]->size_id,
                                        'depends_on' => $depends_on,
                                        'item_type' => 2,
                                        'acc_type' => 1,
                                        'created_by' => auth()->user()->id,
                                        'bin_id' => $input['bin_id'],
                                        'unit_id' => $unit_id
                                    ]
                                );
                            }
                        }
                    }

                    $data["warehouse_id"] = $input['warehouse_id'];
                    $data["warehouse_name"] = $ware_house_list[$data["warehouse_id"]];
                    $data["bin_id"] = $input['bin_id'];
                    $data["bin_name"] =  $bin_list[$input['bin_id']];
                } else if ($depends_on == 3 || $depends_on == 5) {
                    $prev_stock_qty = 0;
                    $accesories_detail_info = collect($accesories_detail_info)->map(function ($q) use ($input) {
                        $current_stock_data = StStocks::where('order_id', $input['inspection_data']['order_id'])
                            ->where('item_id', $input['inspection_data']['mr_cat_item_id'])
                            ->where('size_id', $q->size_id)
                            ->where('clr_id', $q->clr_id)
                            ->first();
                        $q->current_stock_data = $current_stock_data;
                        $q->current_stock_qty = $current_stock_data != null ? $current_stock_data->qty : 0;
                        return $q;
                    });
                    
                    // dd($current_st_inventory,$accesories_detail_info);
                    if ($current_st_inventory != null) {
                        $storeData = StInventory::where('item_inspection_id', $input['inspection_data']['st_inspection_id'])
                            ->where('inspection_type', 'Accessories')
                            ->update(
                                [
                                    'ware_house_id' => $input['warehouse_id'],
                                    'bin_id' => $input['bin_id'],
                                    'pi_details_id' => $pi_details_id,
                                    'unit_price' => $unitPrice,
                                    'updated_by' => auth()->user()->id
                                ]
                            );
                    } else {
                        for ($i = 0; $i < count($accesories_detail_info); $i++) {
                            $storeData = StInventory::create(
                                [
                                    'inspection_id' => $input['inspection_data']['st_inspection_id'],
                                    'acc_code' => $input['inspection_data']['acc_code'],
                                    'item_inspection_id' => $input['inspection_data']['st_inspection_id'],
                                    'ware_house_id' => $input['warehouse_id'],
                                    'bin_id' => $input['bin_id'],
                                    'gate_in_id' => $input['gate_in_id'],
                                    'gate_in_details_id' => $input['inspection_data']['gate_in_details_id'],
                                    'pi_details_id' => $pi_details_id,
                                    'unit_price' => $unitPrice,
                                    'clr_id' => $input['inspection_data']['clr_id'],
                                    'size_id' => $accesories_detail_info[$i]->size_id,
                                    'sup_id' => $input['inspection_data']['mr_supplier_id'],
                                    'style_id' => $input['inspection_data']['mr_style_stl_id'],
                                    'buyer_id' => $input['inspection_data']['mr_buyer_b_id'],
                                    'challan_no' => $input['inspection_data']['challan_no'],
                                    'order_id' => $input['inspection_data']['order_id'],
                                    'item_id' => $input['inspection_data']['mr_cat_item_id'],
                                    'uom_id' => isset($accesories_detail_info[$i]->pi_uom_id) ? $accesories_detail_info[$i]->pi_uom_id : 0,
                                    'qty' => $accesories_detail_info[$i]->receive_qty,
                                    'stock_qty' => $prev_stock_qty,
                                    'remaining_qty' => $accesories_detail_info[$i]->receive_qty,
                                    'inspection_type' => 'Accessories',
                                    'created_by' => auth()->user()->id
                                ]
                            );
                            // dd($accesories_detail_info[$i]->current_stock_data, $accesories_detail_info);
                            if ($accesories_detail_info[$i]->current_stock_data != null) {

                                $current_stock_qty = $accesories_detail_info[$i]->current_stock_qty;
                                $updated_stock_qty = $current_stock_qty + $accesories_detail_info[$i]->receive_qty;

                                StStocks::where('order_id', $input['inspection_data']['order_id'])
                                    ->where('item_id', $input['inspection_data']['mr_cat_item_id'])
                                    ->where('size_id', $accesories_detail_info[$i]->size_id)
                                    ->where('clr_id', $accesories_detail_info[$i]->clr_id)
                                    ->update(
                                        [
                                            'qty' => $updated_stock_qty,
                                            'updated_by' => auth()->user()->id,
                                            'bin_id' => $input['bin_id'],
                                            'unit_id' => $unit_id
                                        ]
                                    );
                            } else {
                                StStocks::create(
                                    [
                                        'order_id' => $input['inspection_data']['order_id'],
                                        'item_id' => $input['inspection_data']['mr_cat_item_id'],
                                        'clr_id' => $input['inspection_data']['clr_id'],
                                        'qty' => $accesories_detail_info[$i]->receive_qty,
                                        'garment_qty' => $accesories_detail_info[$i]->garments_qty,
                                        'pi_consumption' => $accesories_detail_info[$i]->consumption,
                                        'uom_id' => isset($accesories_detail_info[$i]->pi_uom_id) ? $accesories_detail_info[$i]->pi_uom_id : 0,
                                        'size_id' => $accesories_detail_info[$i]->size_id,
                                        'depends_on' => $depends_on,
                                        'item_type' => 2,
                                        'acc_type' => 1,
                                        'created_by' => auth()->user()->id,
                                        'bin_id' => $input['bin_id'],
                                        'unit_id' => $unit_id
                                    ]
                                );
                            }
                        }
                    }

                    $data["warehouse_id"] = $input['warehouse_id'];
                    $data["warehouse_name"] = $ware_house_list[$data["warehouse_id"]];
                    $data["bin_id"] = $input['bin_id'];
                    $data["bin_name"] =  $bin_list[$input['bin_id']];
                }
            }
            $data["type"] = "success";
            $data["message"] = "Data Saved Successfully";
            DB::commit();
            return response()->json($data);
        } catch (\Exception $e) {
            $data["message"] = $e->getMessage();
            return response()->json($data);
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
}
