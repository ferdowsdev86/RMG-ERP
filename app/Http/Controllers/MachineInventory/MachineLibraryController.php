<?php

namespace App\Http\Controllers\MachineInventory;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\MachineInventory\MachineLibrary;
use App\Models\MachineInventory\MachineModel;
use App\Services\Common\CommonService;
use DB,Validator;

class MachineLibraryController extends Controller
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
        // $data['machineLibrary'] = MachineLibrary::with('machine_model')->orderBy('id', 'desc')->get();
         $data['machineLibrary'] = [];
         return view('machine_inventory.machine_library',compact('data'));
    }

    public function list(Request $request)
    { 
        $query = MachineLibrary::with('machine_model');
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
        "machine_full_name" => 'required',
        "machine_short_name" => 'required',
        "brand_name" => 'required',
    ]);

    if ($validator->fails()) {
        foreach ($validator->errors()->all() as $message) {
            $data["message"][] = $message;
        }
        return $data;
    }
   

    DB::beginTransaction();
    try {

        $machineLibrary =  new  MachineLibrary();
        $machineLibrary->machine_full_name = $request->machine_full_name;
        $machineLibrary->machine_short_name = $request->machine_short_name;
        $machineLibrary->brand_name = $request->brand_name;
        $machineLibrary->created_by = auth()->user()->id;
        $machineLibrary->created_at = date('Y-m-d H:i:s');
        $machineLibrary->save();

        
        if(count($request->machine_model) != 0)
        {
            foreach($request->machine_model as $x => $val) 
             {
            $machineModel = new MachineModel();
            $machineModel->machine_id = $machineLibrary->id;
            $machineModel->model_name = $val['model_name'];
            $machineModel->created_by = auth()->user()->id;
            $machineModel->save();
             }
        }

        $data['status'] = true;
        $data['message'] = 'Data Saved Successfully';

      
        $data["value"] = MachineLibrary::with('machine_model')->findOrFail($machineLibrary->id);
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
     $validator = Validator::make(collect($input)->all(), [
        "machine_full_name" => 'required',
        "machine_short_name" => 'required',
        "brand_name" => 'required',
     ]);

     if ($validator->fails()) {
         foreach ($validator->errors()->all() as $message) {
             $data["message"][] = $message;
         }
         return $data;
     }
 

     DB::beginTransaction();
     try {
      
         $machineLibrary = MachineLibrary::findOrFail($id);
         $machineLibrary->machine_full_name = $input['machine_full_name'];
         $machineLibrary->machine_short_name = $input['machine_short_name'];
         $machineLibrary->brand_name = $input['brand_name'];
         $machineLibrary->updated_by = auth()->user()->id;
         $machineLibrary->save();

         if(count($input['machine_model']) != 0 )
         {

            $inputArray = array_column($input['machine_model'],'model_name');
            $databaseArray = array_column(collect(DB::table('mbm_ie.machine_model')->where('machine_id',$id)->get())->all(),'model_name');
            $diffArray =array_diff($databaseArray,$inputArray);
            foreach($input['machine_model'] as $x => $val) 
              {

                 if(DB::table('mbm_ie.machine_model')->where([['model_name',$val['model_name']],['machine_id',$id]])->exists())
                 {
                  continue;
                 }
                 else
                 {
                    $machineModel = new MachineModel();
                    $machineModel->machine_id = $id;
                    $machineModel->model_name = $val['model_name'];
                    $machineModel->created_by = auth()->user()->id;
                    $machineModel->save();
                 }
             }
         }
            foreach($diffArray as $x => $val) 
             {
                DB::table('mbm_ie.machine_model')->where('machine_id', $id)->where('model_name', $val)->delete();
             }

         $data['status'] = true;
         $data['message'] = 'Data Update Successfully';
         $data["value"] = MachineLibrary::with('machine_model')->findOrFail($id);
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
        $data["type"] = "error";
        try {
            $machineLibrary = MachineLibrary::findOrFail($id);
            $machineLibrary->delete();
            DB::table('mbm_ie.machine_model')->where('machine_id', $id)->delete();
            $data["type"] = "success";
            $data["message"] = "Successfully Deleted";
            return response($data);
        } catch (\Exception $e) {
            $data["message"] = $e->getMessage();
            return response($data);
        }
    }
}
