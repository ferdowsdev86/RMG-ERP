<?php

namespace App\Http\Controllers\BillTracking\Setup;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BillTracking\Setup\TransportName;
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
        //

        $data['transportName'] = TransportName::orderByDesc('id')->get();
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
            "transport_name" => "required",
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $data["message"][] = $message;
            }
            return $data;
        }

        if(DB::table('transport_name')->where([['transport_name',$request->transport_name]])->whereNull('deleted_at')->exists())
        {
            $data["message"] = "This record already used!";
            return $data;
        }

        DB::beginTransaction();
        try {
                $transportName = new TransportName();
                $transportName->transport_name = $request->transport_name;
                $transportName->created_by = auth()->user()->id;
                $transportName->save();

            $data['status'] = true;
            $data['message'] = 'Data Saved Successfully';

          
            $data["value"] = $transportName;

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
            "transport_name" => "required",
           ]);
   
           if ($validator->fails()) {
               foreach ($validator->errors()->all() as $message) {
                   $data["message"][] = $message;
               }
               return $data;
           }
           else{
               if(DB::table('transport_name')->where([['transport_name',$request->transport_name]])->whereNull('deleted_at')->exists())
               {
                   $data["message"] = "This record already used!";
                   return $data;
               }
           }
           
           DB::beginTransaction();
           try {
   
               $transportName = TransportName::find($id);
               $transportName->update(collect($request->all())->except(['id','index'])->merge([
                   'updated_by'=>auth()->user()->id
               ])->all());
   
               $data['status'] = true;
               $data['message'] = 'Data Update Successfully';
               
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
            $transportName = TransportName::findOrFail($id);
            $transportName->delete();
            $data["type"] = "success";
            $data["message"] = "Successfully Deleted";
            return response($data);
        } catch (\Exception $e) {
            $data["message"] = $e->getMessage();
            return response($data);
        }
    }
}
