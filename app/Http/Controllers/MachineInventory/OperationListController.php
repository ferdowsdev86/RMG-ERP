<?php

namespace App\Http\Controllers\MachineInventory;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\MachineInventory\OperationList;
use App\Services\Common\CommonService;
use DB,Validator;

class OperationListController extends Controller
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
        $data['operationList'] = [];
        return view('machine_inventory.operation_library',compact('data'));
    }

    public function list(Request $request)
    { 
        $query = OperationList::select('id','operation_name','operation_type','created_by','updated_by','created_at','updated_at');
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
             "operation_name" => "required",
         ]);
 
         if ($validator->fails()) {
             foreach ($validator->errors()->all() as $message) {
                 $data["message"][] = $message;
             }
             return $data;
         }

         if(DB::table('mbm_ie.operation_list')->where([['operation_name',$request->operation_name]])->whereNull('deleted_at')->exists())
         {
             $data["message"] = "This record already used!";
             return $data;
         }
 
         DB::beginTransaction();
         try {
                 $operationLibrary = new OperationList();
                 $operationLibrary->operation_name = $request->operation_name;
                 $operationLibrary->operation_type = $request->operation_type;
                 $operationLibrary->created_by = auth()->user()->id;
                 $operationLibrary->save();
 
             $data['status'] = true;
             $data['message'] = 'Data Saved Successfully';
 
           
             $data["value"] = $operationLibrary;
 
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
           "operation_name" => "required"
         ]);
 
         if ($validator->fails()) {
             foreach ($validator->errors()->all() as $message) {
                 $data["message"][] = $message;
             }
             return $data;
         }
         else{
             if(DB::table('mbm_ie.operation_list')->where([['operation_name',$request->operation_name],['id','<>',$request->id]])->whereNull('deleted_at')->exists())
             {
                 $data["message"] = "This record already used!";
                 return $data;
             }
         }
 
       
         DB::beginTransaction();
         try {
 
             $operationLibrary = OperationList::find($id);
             $operationLibrary->update(collect($request->all())->except(['id','index'])->merge([
                 'updated_by'=>auth()->user()->id
             ])->all());
 
             $data['status'] = true;
             $data['message'] = 'Data Update Successfully';
             
             $data["value"] = OperationList::findOrFail($id);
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
            $operationList = OperationList::findOrFail($id);
            $operationList->delete();
            $data["type"] = "success";
            $data["message"] = "Successfully Deleted";
            return response($data);
        } catch (\Exception $e) {
            $data["message"] = $e->getMessage();
            return response($data);
        }
    }
}
