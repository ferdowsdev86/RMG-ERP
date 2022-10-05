<?php

namespace App\Http\Controllers\BillTracking\Setup;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BillTracking\Setup\BillType;
use Validator,DB;

class TransportNameController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data['department'] = collect(department_by_id())->values();
        $data['billType'] = BillType::with('department')->orderByDesc('id')->get();
        return view('bill-tracking.setup.transport_setup',compact('data'));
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
            "bill_type" => "required",
            "department_id" => "required",
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $data["message"][] = $message;
            }
            return $data;
        }

        if(DB::table('bill_type')->where([['bill_type',$request->bill_type],['department_id',$request->department_id]])->whereNull('deleted_at')->exists())
        {
            $data["message"] = "This record already used!";
            return $data;
        }

        DB::beginTransaction();
        try {
                $billType = new BillType();
                $billType->bill_type = $request->bill_type;
                $billType->department_id = $request->department_id;
                $billType->created_by = auth()->user()->id;
                $billType->save();

            $data['status'] = true;
            $data['message'] = 'Data Saved Successfully';
            $billType->department = collect(department_by_id())->where('hr_department_id', $billType->department_id)->first();
            $data["value"] = $billType;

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
           //
       $input = $request->all();
       $data['status'] = false;

       $validator = Validator::make($request->all(), [
            "bill_type" => "required",
            "department_id" => "required",
       ]);

       if ($validator->fails()) {
           foreach ($validator->errors()->all() as $message) {
               $data["message"][] = $message;
           }
           return $data;
       }
       else{
           if(DB::table('bill_type')->where([['id', '!=', $id],['bill_type',$request->bill_type],['department_id',$request->department_id]])->whereNull('deleted_at')->exists())
           {
               $data["message"] = "This record already used!";
               return $data;
           }
       }

       DB::beginTransaction();
       try {

           $transportName = BillType::find($id);
           $transportName->update(collect($request->all())->except(['id','index'])->merge([
               'updated_by'=>auth()->user()->id
           ])->all());

           $data['status'] = true;
           $data['message'] = 'Data Update Successfully';
           $transportName->department = collect(department_by_id())->where('hr_department_id', $transportName->department_id)->first();
           $data["value"] =  $transportName;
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
            $transportName = BillType::findOrFail($id);
            if(auth()->user()->hasRole('Super Admin')){
                $transportName->forceDelete();
            }else{
                $transportName->delete();
            }
            $data["type"] = "success";
            $data["message"] = "Successfully Deleted";
            return response($data);
        } catch (\Exception $e) {
            $data["message"] = $e->getMessage();
            return response($data);
        }
    }
}
