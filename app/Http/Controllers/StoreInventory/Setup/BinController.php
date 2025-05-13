<?php

namespace App\Http\Controllers\StoreInventory\Setup;

use Validator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Cache;
use App\Services\Common\CommonService;
use App\Models\StoreInventory\Setup\Bin;
use App\Models\StoreInventory\Setup\Warehouse;


class BinController extends Controller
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
        //
        $data['warehouseList'] = Warehouse::get();
        $data['bin'] = [];
        return view('store_inventory.setup.bin', compact('data'));
    }

    public function list(Request $request)
    { 
     $query = Bin::with('warehouse');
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
            $data['status'] = false;

            $validator = Validator::make($request->all(), [
                "warehouse_id" => "required",
            ]);
    
            if ($validator->fails()) {
                foreach ($validator->errors()->all() as $message) {
                    $data["message"][] = $message;
                }
                return $data;
            }
    
            DB::beginTransaction();
            try {
                foreach($request->bin as $x => $val) 
                { 
                    if(DB::table('mbm_store_inventory.st_bin')->where([['warehouse_id',$request->location_id],['name',$val['name']]])->whereNull('deleted_at')->exists())
                    {
                        $data["message"] = "This record already used!";
                        return $data;
                    }else{
                        $validator = Validator::make($val,[
                            "name" => 'required'
                        ]);
                
                        if ($validator->fails()) {
                            foreach ($validator->errors()->all() as $message) {
                                $data["message"][] = $message;
                            }
                            return $data;
                        }
                    }
                    $bin = new Bin();
                    $bin->warehouse_id = $request->warehouse_id;
                    $bin->name = $val['name'];
                    $bin->created_by = auth()->user()->id;
                    $bin->save();
                }

                Cache::forget('warehouseNBin');
                
                $data['status'] = true;
                $data['message'] = 'Data Saved Successfully';
                DB::commit();
            } catch (\Throwable $th) {
                DB::rollback();
                $data['message'] = $th->getMessage();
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
        $data['status'] = false;

        $validator = Validator::make($request->all(), [
            "warehouse_id" => "required",
            "name" => "required",
          
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $data["message"][] = $message;
            }
            return $data;
        }
        else{
            if(DB::table('mbm_store_inventory.st_bin')->where([['warehouse_id',$request->country_id],['name',$request->name],['id','<>',$id],['deleted_at',null]])->exists())
            {
                $data["message"] = "This record already used!";
                return $data;
            }
        }

      
        DB::beginTransaction();
        try {

            $bin = bin::find($id);
            $bin->update(collect($request->all())->except(['id','index'])->merge([
                'updated_by'=>auth()->user()->id
            ])->all());

            $data['status'] = true;
            $data['message'] = 'Data Update Successfully';
            
            $data["value"] =  bin::with('warehouse')->findOrFail($id);

            Cache::forget('warehouseNBin');

            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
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
        $data["type"] = "error";
        try {
            $bin = Bin::findOrFail($id);
            $bin->delete();

            Cache::forget('warehouseNBin');

            $data["type"] = "success";
            $data["message"] = "Successfully Deleted";
            return response($data);
        } catch (\Exception $e) {
            $data["message"] = $e->getMessage();
            return response($data);
        }
    }
}
