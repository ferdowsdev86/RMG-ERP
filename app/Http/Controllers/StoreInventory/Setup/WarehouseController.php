<?php

namespace App\Http\Controllers\StoreInventory\Setup;

use Validator;
use App\Models\Hr\Location;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Cache;
use App\Services\Common\CommonService;
use App\Models\StoreInventory\Setup\Warehouse;


class WarehouseController extends Controller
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
        $data['locationList'] = Location::get();
      // $data['warehouse'] = Warehouse::with('location')->orderBy('id', 'desc')->get();
       $data['warehouse'] = [];
       return view('store_inventory.setup.warehouse', compact('data'));
    }


    public function list(Request $request)
   { 
	$query = Warehouse::with('location');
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
            "location_id" => "required",
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $data["message"][] = $message;
            }
            return $data;
        }

        DB::beginTransaction();
        try {
            foreach($request->warehouse as $x => $val) 
            { 
                if(DB::table('mbm_store_inventory.st_warehouse')->where([['location_id',$request->location_id],['name',$val['name']]])->whereNull('deleted_at')->exists())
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
                $warehouse = new Warehouse();
                $warehouse->location_id = $request->location_id;
                $warehouse->name = $val['name'];
                $warehouse->created_by = auth()->user()->id;
                $warehouse->save();

                Cache::forget('warehouseNBin');
            }

            DB::commit();

            $data['status'] = true;
            $data['message'] = 'Data Saved Successfully';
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
            "location_id" => "required",
            "name" => "required",
          
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $data["message"][] = $message;
            }
            return $data;
        }
        else{
            if(DB::table('mbm_store_inventory.st_warehouse')->where([['location_id',$request->country_id],['name',$request->name],['id','<>',$id],['deleted_at',null]])->exists())
            {
                $data["message"] = "This record already used!";
                return $data;
            }
        }

      
        DB::beginTransaction();
        try {

            $warehouse = Warehouse::find($id);
            $warehouse->update(collect($request->all())->except(['id','index'])->merge([
                'updated_by'=>auth()->user()->id
            ])->all());

            $data['status'] = true;
            $data['message'] = 'Data Update Successfully';
            
            $data["value"] = Warehouse::with('location')->findOrFail($id);
            
            DB::commit();

            Cache::forget('warehouseNBin');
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
            $warehouse = Warehouse::findOrFail($id);
            $warehouse->delete();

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
