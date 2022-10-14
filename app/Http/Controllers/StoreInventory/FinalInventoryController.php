<?php

namespace App\Http\Controllers\StoreInventory;

use DB,Validator;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Services\Common\CommonService;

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
        $data['ware_house_info'] = DB::table('mbm_store_inventory.st_warehouse')->get();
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
            $store_final_inventory = DB::table('mbm_store_inventory.st_fabric_final_inventory')->insert([
                'inspection_id' => $input['inspection_id'],
                'roll_no' => $input['roll_no'],
                'fabric_inspection_id' => $input['fabric_inspection_id'],
                'ware_house_id' => $input['ware_house_id'],
                'bin_id' => $input['bin_id'],
                'created_by' => auth()->user()->id
            ]);
 
             $data['type'] = 'success';
             $data['message'] = 'Data Saved Successfully';
 
           
             $data["value"] = $store_final_inventory;
 
             DB::commit();
             return response()->json($data);

         } catch(\Exception $e) {
            return $e->getMessage();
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

    public function rollList(Request $request)
    {
        $query = DB::table('mbm_store_inventory.st_inspection_fabric')
        ->where('status',1);
        return $this->commService->sortPaginate($query, $request);
        
    }

    public function getWareHouse()
    {
        $data = DB::table('mbm_store_inventory.st_warehouse')
        ->get();
        return response()->json($data);
        
    }
    public function getBinList($warehouse_id)
    {
        
        $data = DB::table('mbm_store_inventory.st_bin')
        ->where('warehouse_id',$warehouse_id)
        ->get();
        return response()->json($data);
        
    }
}
