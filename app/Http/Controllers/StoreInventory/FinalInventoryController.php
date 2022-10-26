<?php

namespace App\Http\Controllers\StoreInventory;

use DB,Validator;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Services\Common\CommonService;
use App\Models\StoreInventory\StInventory;

class FinalInventoryController extends Controller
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
        $data['buyer_list'] = buyer_by_id();
        $data['sup_list'] = supplier_by_id();
        $data['color_list'] = material_color_by_id();
        return view('store_inventory.final_inventory',compact('data'));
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
        $input = $request->all();
        $data['type'] = 'error';

         $validator = Validator::make($request->all(), [
             "ware_house_id" => "required",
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
            // $store_final_inventory = DB::table('mbm_store_inventory.st_fabric_final_inventory')->insert([
            //     'inspection_id' => $input['inspection_id'],
            //     'roll_no' => $input['roll_no'],
            //     'item_inspection_id' => $input['item_inspection_id'],
            //     'ware_house_id' => $input['ware_house_id'],
            //     'bin_id' => $input['bin_id'],
            //     'created_by' => auth()->user()->id
            // ]);

            // $store_final_inventory = DB::table('mbm_store_inventory.st_inventory')
            // ->updateOrInsert(
            //     [
            //         'item_inspection_id' => $input['item_inspection_id'],
            //         'ware_house_id' => $input['ware_house_id']
            //     ],
            //     [
            //         'inspection_id' => $input['inspection_id'],
            //         'roll_no' => $input['roll_no'],
            //         'item_inspection_id' => $input['item_inspection_id'],
            //         'ware_house_id' => $input['ware_house_id'],
            //         'bin_id' => $input['bin_id'],
            //         'created_by' => auth()->user()->id
            //     ]
            // );

            $storeData = StInventory::updateOrCreate(
                [
                    'item_inspection_id' => $input['item_inspection_id'],
                    'inspection_type' => 'Fabric',
                ],
                [
                    'inspection_id' => $input['inspection_id'],
                    'roll' => $input['roll_no'],
                    'item_inspection_id' => $input['item_inspection_id'],
                    'ware_house_id' => $input['ware_house_id'],
                    'bin_id' => $input['bin_id'],
                    'gate_in_id' => $input['gate_in_id'],
                    'clr_id' => $input['clr_id'],
                    'sup_id' => $input['sup_id'],
                    'style_id' => $input['style_id'],
                    'buyer_id' => $input['buyer_id'],
                    'challan_no' => $input['challan_no'],
                    'inspection_type' => 'Fabric',
                ]
            );

            $lastId = $storeData->id;
            // $lastId = DB::getPdo()->lastInsertId();

             $data['lastId'] = $lastId;
             $data['type'] = 'success';
             $data['message'] = 'Data Saved Successfully';


             $data["value"] = DB::table('mbm_store_inventory.st_inspection_fabric')
             ->select(
                 'mbm_store_inventory.st_inspection_fabric.*',
                 'mbm_store_inventory.st_inventory.item_inspection_id',
                 'mbm_store_inventory.st_inventory.ware_house_id',
                 'mbm_store_inventory.st_inventory.bin_id',
                 'mbm_store_inventory.st_warehouse.name as warehouse_name',
                 'mbm_store_inventory.st_bin.name as bin_name',

             )
             ->leftJoin('mbm_store_inventory.st_inventory','mbm_store_inventory.st_inventory.item_inspection_id','mbm_store_inventory.st_inspection_fabric.id')
             ->leftJoin('mbm_store_inventory.st_warehouse','mbm_store_inventory.st_warehouse.id','mbm_store_inventory.st_inventory.ware_house_id')
             ->leftJoin('mbm_store_inventory.st_bin','mbm_store_inventory.st_bin.id','mbm_store_inventory.st_inventory.bin_id')
             ->where('mbm_store_inventory.st_inspection_fabric.id',$input['item_inspection_id'])
             ->where('mbm_store_inventory.st_inventory.inspection_type','Fabric')
             ->where('mbm_store_inventory.st_inspection_fabric.result',1)->first();

             DB::commit();


         } catch(\Exception $e) {
            $data['message'] =  $e->getMessage();
        }
        return response()->json($data);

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

    public function rollList(Request $request)
    {
        $query = DB::table('mbm_store_inventory.st_inspection_fabric')
        ->select(
            'mbm_store_inventory.st_inspection_fabric.*',
            'mbm_store_inventory.st_inventory.item_inspection_id',
            'mbm_store_inventory.st_inventory.ware_house_id',
            'mbm_store_inventory.st_inventory.bin_id',
            'mbm_store_inventory.st_warehouse.name as warehouse_name',
            'mbm_store_inventory.st_bin.name as bin_name',
            'mbm_store_inventory.gate_in_details.gate_in_id',
            'mbm_store_inventory.gate_in_details.clr_id',
            'mbm_store_inventory.gate_in.challan_no',
            'mbm_store_inventory.gate_in.mr_supplier_id',
            'mbm_store_inventory.gate_in.mr_buyer_b_id',
            'mbm_store_inventory.gate_in.mr_style_stl_id',
            'mbm_store_inventory.gate_in.unit_id',
            'mr_style.stl_no',

        )
        ->leftJoin('mbm_store_inventory.st_inventory','mbm_store_inventory.st_inventory.item_inspection_id','mbm_store_inventory.st_inspection_fabric.id')
        ->leftJoin('mbm_store_inventory.st_warehouse','mbm_store_inventory.st_warehouse.id','mbm_store_inventory.st_inventory.ware_house_id')
        ->leftJoin('mbm_store_inventory.st_bin','mbm_store_inventory.st_bin.id','mbm_store_inventory.st_inventory.bin_id')
        ->leftJoin('mbm_store_inventory.gate_in_details','mbm_store_inventory.gate_in_details.id','mbm_store_inventory.st_inspection_fabric.gi_child_id')
        ->leftJoin('mbm_store_inventory.gate_in','mbm_store_inventory.gate_in.id','mbm_store_inventory.gate_in_details.gate_in_id')
        ->leftJoin('mr_style','mr_style.stl_id','mbm_store_inventory.gate_in.mr_style_stl_id')
        ->where('mbm_store_inventory.st_inventory.inspection_type','Fabric')
        ->where('mbm_store_inventory.st_inspection_fabric.result',1);

        return $this->commService->sortPaginate($query, $request);

    }

    public function getWareHouse()
    {

        $data = DB::table('mbm_store_inventory.st_warehouse')->get();

        return response()->json($data);

    }
    public function getBinList()
    {

        $data = DB::table('mbm_store_inventory.st_bin')
        ->get();
        return response()->json($data);

    }
    public function getBinListIdWise($warehouse_id)
    {

        $data = DB::table('mbm_store_inventory.st_bin')
        ->where('warehouse_id',$warehouse_id)
        ->get();
        return response()->json($data);

    }
    public function getWareHouseBinWise($bin_id)
    {

        $data = DB::table('mbm_store_inventory.st_bin')
        ->select('warehouse_id')
        ->where('id',$bin_id)
        ->first();
        return response()->json($data);

    }
}
