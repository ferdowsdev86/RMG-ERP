<?php

namespace App\Http\Controllers\StoreInventory\Setup;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\StoreInventory\Setup\AccessoriesCheckPoint;
use App\Services\Common\CommonService;
use Validator,DB;

class AccessoriesCheckPointController extends Controller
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
        $data['accessoriesCheckPoint'] = [];
        return view('store_inventory.setup.accessories_check_point', compact('data'));
    }

    public function list(Request $request)
    {
        $query = AccessoriesCheckPoint::select('id','name','status','created_by','updated_by','created_at','updated_at');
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
            "name" => "required",
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $data["message"][] = $message;
            }
            return $data;
        }

        if(DB::table('mbm_store_inventory.st_accessories_check_point')->where([['name',$request->name],['status',$request->status]])->whereNull('deleted_at')->exists())
        {
            $data["message"] = "This record already used!";
            return $data;
        }

        DB::beginTransaction();
        try {
                $accessoriesCheckPoint = new AccessoriesCheckPoint();
                $accessoriesCheckPoint->name = $request->name;
                $accessoriesCheckPoint->status = $request->status;
                $accessoriesCheckPoint->created_by = auth()->user()->id;
                $accessoriesCheckPoint->save();

            $data['status'] = true;
            $data['message'] = 'Data Saved Successfully';

          
            $data["value"] = $accessoriesCheckPoint;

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
        $input = $request->all();
        $data['status'] = false;

        $validator = Validator::make($request->all(), [
          "name" => "required",
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $data["message"][] = $message;
            }
            return $data;
        }
        else{
            if(DB::table('mbm_store_inventory.st_accessories_check_point')->where([['name',$request->name],['status',$request->status],['id','<>',$request->id]])->whereNull('deleted_at')->exists())
            {
                $data["message"] = "This record already used!";
                return $data;
            }
        }

      
        DB::beginTransaction();
        try {

            $accessoriesCheckPoint = AccessoriesCheckPoint::find($id);
            $accessoriesCheckPoint->update(collect($request->all())->except(['id','index'])->merge([
                'updated_by'=>auth()->user()->id
            ])->all());

            $data['status'] = true;
            $data['message'] = 'Data Update Successfully';
            
            $data["value"] = AccessoriesCheckPoint::findOrFail($id);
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
            $accessoriesCheckPoint = AccessoriesCheckPoint::findOrFail($id);
            $accessoriesCheckPoint->delete();
            $data["type"] = "success";
            $data["message"] = "Successfully Deleted";
            return response($data);
        } catch (\Exception $e) {
            $data["message"] = $e->getMessage();
            return response($data);
        }
    }
}
