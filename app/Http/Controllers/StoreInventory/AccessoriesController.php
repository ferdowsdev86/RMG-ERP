<?php

namespace App\Http\Controllers\StoreInventory;

use DB, Validator;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Services\Common\CommonService;
use App\Models\StoreInventory\StStocks;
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
        $ware_house_list = DB::table('mbm_store_inventory.st_warehouse')->get()->pluck('name','id');
        $bin_list = DB::table('mbm_store_inventory.st_bin')->get()->pluck('name','id');
        $buyer_list = buyer_by_id();
        $sup_list = supplier_by_id();
        $item_list = item_by_id();
        
        $st_accessories_info = DB::table(
            "mbm_store_inventory.st_accessories_inspection as a"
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
                "gd.order_id"
            )
            ->leftJoin(
                "mr_style as stl",
                "stl.stl_id",
                "ord.mr_style_stl_id"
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
                "g.id as gate_in_id",
                "a.acc_code",
                "a.nc_status",
                "a.inspection_result",
                "a.nc_inspection_result",
                "a.checked_qty",
                "a.one_pt_five_status",
                "gd.receive_qty",
                "gd.order_id",
                "gd.mr_cat_item_id",
                "g.mr_supplier_id",
                "stl.stl_no",
                "g.mr_buyer_b_id",
                "g.challan_no",
                "ord.mr_style_stl_id",
            )
            ->orderByDesc("st_inspection_id")
            ->get();

            $st_inventory_info = StInventory::where('inspection_type','Accessories')->get()->keyby('item_inspection_id');

            $data["accessoriers"] = collect($st_accessories_info)->map(function($q) use($st_inventory_info,$color_list,$ware_house_list,$bin_list,$item_list,$sup_list,$buyer_list){

                $q->bin_id = isset($st_inventory_info[$q->st_inspection_id]['bin_id']) ? $st_inventory_info[$q->st_inspection_id]['bin_id'] : '' ;
                $q->ware_house_id = isset($st_inventory_info[$q->st_inspection_id]['ware_house_id']) ? $st_inventory_info[$q->st_inspection_id]['ware_house_id'] :'';
                $q->bin_name = $q->bin_id != '' ? $bin_list[$q->bin_id] : '' ;
                $q->ware_house_name = $q->ware_house_id != '' ? $ware_house_list[$q->ware_house_id] :'';
                $q->color_name = isset($color_list[$q->clr_id]->clr_name) ? $color_list[$q->clr_id]->clr_name :'';
                $q->item_name = isset($item_list[$q->mr_cat_item_id]->item_name) ? $item_list[$q->mr_cat_item_id]->item_name :'';
                $q->sup_name = isset($sup_list[$q->mr_supplier_id]->sup_name) ? $sup_list[$q->mr_supplier_id]->sup_name :'';
                $q->buyer_name = isset($buyer_list[$q->mr_buyer_b_id]->b_name) ? $buyer_list[$q->mr_buyer_b_id]->b_name :'';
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
        //

        $ware_house_list = DB::table('mbm_store_inventory.st_warehouse')->get()->pluck('name','id');
        $bin_list = DB::table('mbm_store_inventory.st_bin')->get()->pluck('name','id');

        $input = $request->all();
        // dd($input);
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

            $accesories_detail_info = DB::table('mbm_store_inventory.st_accessories_details')->where('st_acc_inspection_id',$input['inspection_data']['st_inspection_id'])->get();

            $depends_on = collect($accesories_detail_info)->first()->depends_on;
            
            $item_id = $input['inspection_data']['mr_cat_item_id'];
            // dd($depends_on,$input['inspection_data']['st_inspection_id'],$item_id,$accesories_detail_info );
            $current_st_inventory = StInventory::where('item_inspection_id',$input['inspection_data']['st_inspection_id'])
                ->where('inspection_type','Accessories')
                ->first();
                
            if($item_id == 26){

                $prev_stock_qty = 0;

                $accesories_detail_info = collect($accesories_detail_info)->map(function($q) use($input){
                   
                    $current_stock_data = StStocks::where('order_id',$input['inspection_data']['order_id'])
                    ->where('item_id',$input['inspection_data']['mr_cat_item_id'])
                    ->where('clr_id',$input['inspection_data']['clr_id'])
                    ->where('tape_id',$q->tape_id)
                    ->where('size_length',$q->size_length)
                    ->first();

                    $q->current_stock_data = $current_stock_data;
                    $q->current_stock_qty = $current_stock_data != null? $current_stock_data->qty : 0;

                    return $q;
                });

                // dd($accesories_detail_info);

                if($current_st_inventory != null){
                    // dd('no');
                    
                    $storeData = StInventory::where('item_inspection_id',$input['inspection_data']['st_inspection_id'])
                    ->where('inspection_type','Accessories')
                    ->update(
                        [
                            'ware_house_id' => $input['warehouse_id'],
                            'bin_id' => $input['bin_id'],
                            'updated_by' => auth()->user()->id
                        ]
                    );
    
                }else{

                    for($i = 0; $i < count($accesories_detail_info); $i++){

                        $storeData = StInventory::create(
                            [
                                'inspection_id' => $input['inspection_data']['st_inspection_id'],
                                'acc_code' => $input['inspection_data']['acc_code'],
                                'item_inspection_id' => $input['inspection_data']['st_inspection_id'],
                                'ware_house_id' => $input['warehouse_id'],
                                'bin_id' => $input['bin_id'],
                                'gate_in_id' => $input['gate_in_id'],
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

                        if($accesories_detail_info[$i]->current_stock_data != null){
                   
                            $current_stock_qty = $accesories_detail_info[$i]->current_stock_qty ;
                            $updated_stock_qty = $current_stock_qty + $accesories_detail_info[$i]->receive_qty;
        
                            StStocks::where('order_id',$input['inspection_data']['order_id'])
                            ->where('item_id',$input['inspection_data']['mr_cat_item_id'])
                            ->where('clr_id',$input['inspection_data']['clr_id'])
                            ->where('tape_id',$accesories_detail_info[$i]->tape_id)
                            ->where('size_length',$accesories_detail_info[$i]->size_length)
                            ->update(
                                [
                                    
                                    'qty' => $updated_stock_qty,
                                    'updated_by' => auth()->user()->id
                                ]
                            );
        
                        }else{
                           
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
                                    'created_by' => auth()->user()->id
                                ]
                            );
                        }

                    }
                                 
                }

                $data["warehouse_id"] = $input['warehouse_id'];
                $data["warehouse_name"] = $ware_house_list[$data["warehouse_id"]];
                $data["bin_id"] = $input['bin_id'];
                $data["bin_name"] =  $bin_list[$input['bin_id']];

            }else if($item_id == 167){

                $prev_stock_qty = 0;

                dd($accesories_detail_info);

                $accesories_detail_info = collect($accesories_detail_info)->map(function($q) use($input){
                   
                    $current_stock_data = StStocks::where('order_id',$input['inspection_data']['order_id'])
                    ->where('item_id',$input['inspection_data']['mr_cat_item_id'])
                    ->where('clr_id',$input['inspection_data']['clr_id'])
                    ->where('tape_id',$q->tape_id)
                    ->where('size_length',$q->size_length)
                    ->first();

                    $q->current_stock_data = $current_stock_data;
                    $q->current_stock_qty = $current_stock_data != null? $current_stock_data->qty : 0;

                    return $q;
                });

                // dd($accesories_detail_info);

                if($current_st_inventory != null){
                    // dd('no');
                    
                    $storeData = StInventory::where('item_inspection_id',$input['inspection_data']['st_inspection_id'])
                    ->where('inspection_type','Accessories')
                    ->update(
                        [
                            'ware_house_id' => $input['warehouse_id'],
                            'bin_id' => $input['bin_id'],
                            'updated_by' => auth()->user()->id
                        ]
                    );
    
                }else{

                    for($i = 0; $i < count($accesories_detail_info); $i++){

                        $storeData = StInventory::create(
                            [
                                'inspection_id' => $input['inspection_data']['st_inspection_id'],
                                'acc_code' => $input['inspection_data']['acc_code'],
                                'item_inspection_id' => $input['inspection_data']['st_inspection_id'],
                                'ware_house_id' => $input['warehouse_id'],
                                'bin_id' => $input['bin_id'],
                                'gate_in_id' => $input['gate_in_id'],
                                'clr_id' => $input['inspection_data']['clr_id'],
                                'sup_id' => $input['inspection_data']['mr_supplier_id'],
                                'style_id' => $input['inspection_data']['mr_style_stl_id'],
                                'buyer_id' => $input['inspection_data']['mr_buyer_b_id'],
                                'challan_no' => $input['inspection_data']['challan_no'],
                                'order_id' => $input['inspection_data']['order_id'],
                                'item_id' => $input['inspection_data']['mr_cat_item_id'],
                                'uom_id' => $input['inspection_data']['st_inspection_id'],
                                'qty' => $accesories_detail_info[$i]->receive_qty,
                                'stock_qty' => $prev_stock_qty,
                                'remaining_qty' => $accesories_detail_info[$i]->receive_qty,
                                'inspection_type' => 'Accessories',
                                'created_by' => auth()->user()->id
                            ]
                        );

                        if($accesories_detail_info[$i]->current_stock_data != null){
                   
                            $current_stock_qty = $accesories_detail_info[$i]->current_stock_qty ;
                            $updated_stock_qty = $current_stock_qty + $accesories_detail_info[$i]->receive_qty;
        
                            StStocks::where('order_id',$input['inspection_data']['order_id'])
                            ->where('item_id',$input['inspection_data']['mr_cat_item_id'])
                            ->where('clr_id',$input['inspection_data']['clr_id'])
                            ->where('tape_id',$accesories_detail_info[$i]->tape_id)
                            ->where('size_length',$accesories_detail_info[$i]->size_length)
                            ->update(
                                [
                                    
                                    'qty' => $updated_stock_qty,
                                    'updated_by' => auth()->user()->id
                                ]
                            );
        
                        }else{
                           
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
                                    'item_type' => 2,
                                    'acc_type' => 1,
                                    'created_by' => auth()->user()->id
                                ]
                            );
                        }

                    }
                                 
                }

                $data["warehouse_id"] = $input['warehouse_id'];
                $data["warehouse_name"] = $ware_house_list[$data["warehouse_id"]];
                $data["bin_id"] = $input['bin_id'];
                $data["bin_name"] =  $bin_list[$input['bin_id']];
               

            }else{
                if($depends_on ==0){

                    $prev_stock_qty = 0;
                    $accesories_detail_info = collect($accesories_detail_info)->map(function($q) use($input){
                    
                        $current_stock_data = StStocks::where('order_id',$input['inspection_data']['order_id'])
                        ->where('item_id',$input['inspection_data']['mr_cat_item_id'])
                        ->first();
                        $q->current_stock_data = $current_stock_data;
                        $q->current_stock_qty = $current_stock_data != null? $current_stock_data->qty : 0;

                        return $q;
                    });

                    // dd($current_st_inventory);

                    if($current_st_inventory != null){
                        // dd('no');
                        
                        $storeData = StInventory::where('item_inspection_id',$input['inspection_data']['st_inspection_id'])
                        ->where('inspection_type','Accessories')
                        ->update(
                            [
                                'ware_house_id' => $input['warehouse_id'],
                                'bin_id' => $input['bin_id'],
                                'updated_by' => auth()->user()->id
                            ]
                        );
        
                    }else{

                        for($i = 0; $i < count($accesories_detail_info); $i++){

                            $storeData = StInventory::create(
                                [
                                    'inspection_id' => $input['inspection_data']['st_inspection_id'],
                                    'acc_code' => $input['inspection_data']['acc_code'],
                                    'item_inspection_id' => $input['inspection_data']['st_inspection_id'],
                                    'ware_house_id' => $input['warehouse_id'],
                                    'bin_id' => $input['bin_id'],
                                    'gate_in_id' => $input['gate_in_id'],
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

                            if($accesories_detail_info[$i]->current_stock_data != null){
                    
                                $current_stock_qty = $accesories_detail_info[$i]->current_stock_qty ;
                                $updated_stock_qty = $current_stock_qty + $accesories_detail_info[$i]->receive_qty;
            
                                StStocks::where('order_id',$input['inspection_data']['order_id'])
                                ->where('item_id',$input['inspection_data']['mr_cat_item_id'])
                                ->where('size_id',$q->size_id)
                                ->update(
                                    [
                                        
                                        'qty' => $updated_stock_qty,
                                        'updated_by' => auth()->user()->id
                                    ]
                                );
            
                            }else{
                            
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
                                        'created_by' => auth()->user()->id
                                    ]
                                );
                            }

                        }
                                    
                    }

                    $data["warehouse_id"] = $input['warehouse_id'];
                    $data["warehouse_name"] = $ware_house_list[$data["warehouse_id"]];
                    $data["bin_id"] = $input['bin_id'];
                    $data["bin_name"] =  $bin_list[$input['bin_id']];

                    
                }else if($depends_on ==1){
                    $prev_stock_qty = 0;
                    $accesories_detail_info = collect($accesories_detail_info)->map(function($q) use($input){
                    
                        $current_stock_data = StStocks::where('order_id',$input['inspection_data']['order_id'])
                        ->where('item_id',$input['inspection_data']['mr_cat_item_id'])
                        ->where('clr_id',$q->clr_id)
                        ->first();
                        $q->current_stock_data = $current_stock_data;
                        $q->current_stock_qty = $current_stock_data != null? $current_stock_data->qty : 0;

                        return $q;
                    });

                    // dd($current_st_inventory);

                    if($current_st_inventory != null){
                        // dd('no');
                        
                        $storeData = StInventory::where('item_inspection_id',$input['inspection_data']['st_inspection_id'])
                        ->where('inspection_type','Accessories')
                        ->update(
                            [
                                'ware_house_id' => $input['warehouse_id'],
                                'bin_id' => $input['bin_id'],
                                'updated_by' => auth()->user()->id
                            ]
                        );
        
                    }else{

                        for($i = 0; $i < count($accesories_detail_info); $i++){

                            $storeData = StInventory::create(
                                [
                                    'inspection_id' => $input['inspection_data']['st_inspection_id'],
                                    'acc_code' => $input['inspection_data']['acc_code'],
                                    'item_inspection_id' => $input['inspection_data']['st_inspection_id'],
                                    'ware_house_id' => $input['warehouse_id'],
                                    'bin_id' => $input['bin_id'],
                                    'gate_in_id' => $input['gate_in_id'],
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

                            if($accesories_detail_info[$i]->current_stock_data != null){
                    
                                $current_stock_qty = $accesories_detail_info[$i]->current_stock_qty ;
                                $updated_stock_qty = $current_stock_qty + $accesories_detail_info[$i]->receive_qty;
            
                                StStocks::where('order_id',$input['inspection_data']['order_id'])
                                ->where('item_id',$input['inspection_data']['mr_cat_item_id'])
                                ->where('clr_id',$q->clr_id)
                                ->update(
                                    [
                                        
                                        'qty' => $updated_stock_qty,
                                        'updated_by' => auth()->user()->id
                                    ]
                                );
            
                            }else{
                            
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
                                        'created_by' => auth()->user()->id
                                    ]
                                );
                            }

                        }
                                    
                    }

                    $data["warehouse_id"] = $input['warehouse_id'];
                    $data["warehouse_name"] = $ware_house_list[$data["warehouse_id"]];
                    $data["bin_id"] = $input['bin_id'];
                    $data["bin_name"] =  $bin_list[$input['bin_id']];

                }else if($depends_on ==2){
                    $prev_stock_qty = 0;
                    $accesories_detail_info = collect($accesories_detail_info)->map(function($q) use($input){
                    
                        $current_stock_data = StStocks::where('order_id',$input['inspection_data']['order_id'])
                        ->where('item_id',$input['inspection_data']['mr_cat_item_id'])
                        ->where('size_id',$q->size_id)
                        ->first();

                        $q->current_stock_data = $current_stock_data;
                        $q->current_stock_qty = $current_stock_data != null? $current_stock_data->qty : 0;

                        return $q;
                    });

                    // dd($current_st_inventory);

                    if($current_st_inventory != null){
                        // dd('no');
                        
                        $storeData = StInventory::where('item_inspection_id',$input['inspection_data']['st_inspection_id'])
                        ->where('inspection_type','Accessories')
                        ->update(
                            [
                                'ware_house_id' => $input['warehouse_id'],
                                'bin_id' => $input['bin_id'],
                                'updated_by' => auth()->user()->id
                            ]
                        );
        
                    }else{

                        for($i = 0; $i < count($accesories_detail_info); $i++){

                            $storeData = StInventory::create(
                                [
                                    'inspection_id' => $input['inspection_data']['st_inspection_id'],
                                    'acc_code' => $input['inspection_data']['acc_code'],
                                    'item_inspection_id' => $input['inspection_data']['st_inspection_id'],
                                    'ware_house_id' => $input['warehouse_id'],
                                    'bin_id' => $input['bin_id'],
                                    'gate_in_id' => $input['gate_in_id'],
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

                            if($accesories_detail_info[$i]->current_stock_data != null){
                    
                                $current_stock_qty = $accesories_detail_info[$i]->current_stock_qty ;
                                $updated_stock_qty = $current_stock_qty + $accesories_detail_info[$i]->receive_qty;
            
                                StStocks::where('order_id',$input['inspection_data']['order_id'])
                                ->where('item_id',$input['inspection_data']['mr_cat_item_id'])
                                ->where('size_id',$q->size_id)
                                ->update(
                                    [
                                        
                                        'qty' => $updated_stock_qty,
                                        'updated_by' => auth()->user()->id
                                    ]
                                );
            
                            }else{
                            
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
                                        'created_by' => auth()->user()->id
                                    ]
                                );
                            }

                        }
                                    
                    }

                    $data["warehouse_id"] = $input['warehouse_id'];
                    $data["warehouse_name"] = $ware_house_list[$data["warehouse_id"]];
                    $data["bin_id"] = $input['bin_id'];
                    $data["bin_name"] =  $bin_list[$input['bin_id']];
                }else if($depends_on ==3){
                    $prev_stock_qty = 0;
                    $accesories_detail_info = collect($accesories_detail_info)->map(function($q) use($input){
                    
                        $current_stock_data = StStocks::where('order_id',$input['inspection_data']['order_id'])
                        ->where('item_id',$input['inspection_data']['mr_cat_item_id'])
                        ->where('size_id',$q->size_id)
                        ->where('clr_id',$q->clr_id)
                        ->first();

                        $q->current_stock_data = $current_stock_data;
                        $q->current_stock_qty = $current_stock_data != null? $current_stock_data->qty : 0;

                        return $q;
                    });

                    // dd($current_st_inventory);

                    if($current_st_inventory != null){
                        // dd('no');
                        
                        $storeData = StInventory::where('item_inspection_id',$input['inspection_data']['st_inspection_id'])
                        ->where('inspection_type','Accessories')
                        ->update(
                            [
                                'ware_house_id' => $input['warehouse_id'],
                                'bin_id' => $input['bin_id'],
                                'updated_by' => auth()->user()->id
                            ]
                        );
        
                    }else{

                        for($i = 0; $i < count($accesories_detail_info); $i++){

                            $storeData = StInventory::create(
                                [
                                    'inspection_id' => $input['inspection_data']['st_inspection_id'],
                                    'acc_code' => $input['inspection_data']['acc_code'],
                                    'item_inspection_id' => $input['inspection_data']['st_inspection_id'],
                                    'ware_house_id' => $input['warehouse_id'],
                                    'bin_id' => $input['bin_id'],
                                    'gate_in_id' => $input['gate_in_id'],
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

                            if($accesories_detail_info[$i]->current_stock_data != null){
                    
                                $current_stock_qty = $accesories_detail_info[$i]->current_stock_qty ;
                                $updated_stock_qty = $current_stock_qty + $accesories_detail_info[$i]->receive_qty;
            
                                StStocks::where('order_id',$input['inspection_data']['order_id'])
                                ->where('item_id',$input['inspection_data']['mr_cat_item_id'])
                                ->where('size_id',$q->size_id)
                                ->where('clr_id',$q->clr_id)
                                ->update(
                                    [
                                        
                                        'qty' => $updated_stock_qty,
                                        'updated_by' => auth()->user()->id
                                    ]
                                );
            
                            }else{
                            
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
                                        'created_by' => auth()->user()->id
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


    public function storeCopy(Request $request)
    {
        //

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
            $storeData = StInventory::updateOrCreate(
                [
                    'item_inspection_id' => $input['item_inspection_id'],
                    'inspection_type' => 'Accessories',
                ],
                [
                "item_inspection_id" => $input["item_inspection_id"],
                "inspection_id" => $input["inspection_id"],
                "ware_house_id" => $input["warehouse_id"],
                "bin_id" => $input["bin_id"],
                "gate_in_id" => $input["gate_in_id"],
                "clr_id" => $input["clr_id"],
                "sup_id" => $input["sup_id"],
                "style_id" => $input["style_id"],
                "buyer_id" => $input["buyer_id"],
                "challan_no" => $input["challan_no"],
                "inspection_type" => "Accessories",
            ]);

            $data["type"] = "success";
            $data["message"] = "Data Saved Successfully";

            $data["value"] = DB::table(
                "mbm_store_inventory.st_accessories_inspection as a"
            )
                ->leftJoin(
                    "mbm_store_inventory.gate_in_details as gd",
                    "a.gi_child_id",
                    "gd.id"
                )
                ->leftJoin("mr_cat_item as i", "gd.mr_cat_item_id", "i.id")
                ->leftJoin("mr_order_entry as o", "gd.order_id", "o.order_id")
                ->leftJoin(
                    "mbm_store_inventory.st_inspection_master as m",
                    "a.inspection_id",
                    "m.id"
                )
                ->leftJoin("mbm_store_inventory.st_inventory as sti", "sti.item_inspection_id", "a.id")
                ->leftJoin("mbm_store_inventory.gate_in as g", "m.gi_id", "g.id")
                ->leftJoin("mr_style AS s", "g.mr_style_stl_id", "s.stl_id")
                ->leftJoin("mr_buyer AS b", "g.mr_buyer_b_id", "b.b_id")
                ->leftJoin("mr_supplier AS sp", "g.mr_supplier_id", "sp.sup_id")
                ->leftJoin("uom AS um", "gd.pi_uom_id", "um.id")
                ->leftJoin("hr_unit AS h", "g.unit_id", "h.hr_unit_id")
                ->leftJoin("users as u", "a.inspected_by", "u.id")
                ->leftJoin('mbm_store_inventory.st_warehouse as stw','stw.id','sti.ware_house_id')
                ->leftJoin('mbm_store_inventory.st_bin as stb','stb.id','sti.bin_id')
                ->where(function ($q) {
                    $q->where("a.inspection_result", 1)->orWhere(
                        "a.nc_inspection_result",
                        1
                    );
                })
                ->where('a.id',$input['item_inspection_id'])
                ->where('sti.inspection_type','Accessories')
                ->select(
                    "stw.name as warehouse_name",
                    "stw.id as warehouse_id",
                    "stb.name as bin_name",
                    "stb.id as bin_id",
                    "a.nc_inspection_result as nc_inspection_result_status",
                    "a.inspection_result as inspection_result_status",
                    "a.id",
                    "gd.clr_id",
                    "g.id as gate_in_id",
                    "b.b_id as buyer_id",
                    "s.stl_id as style_id",
                    "s.stl_no",
                    "a.id",
                    "a.acc_code",
                    "a.nc_status",
                    "a.inspection_result",
                    "a.nc_inspection_result",
                    "a.checked_qty",
                    "o.order_code",
                    "b.b_shortname",
                    "sp.sup_name",
                    "sp.sup_id",
                    DB::raw(
                        "CASE WHEN a.inspection_result = '1' THEN 'Pass'  WHEN a.inspection_result = '2' THEN 'Fail' ELSE '' END AS inspection_result"
                    ),
                    DB::raw(
                        "CASE WHEN a.one_pt_five_status = '1' THEN 'Done'  WHEN a.one_pt_five_status = '2' THEN 'Fail' ELSE '' END AS one_five_status"
                    ),
                    "g.challan_no",
                    DB::raw(
                        'DATE_FORMAT(a.inspection_date,"%d-%b-%Y") AS inspection_date'
                    ),
                    "h.hr_unit_short_name",
                    "a.one_pt_five_status",
                    "i.item_name",
                    "gd.receive_qty",
                    "u.name"
                )->first();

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
