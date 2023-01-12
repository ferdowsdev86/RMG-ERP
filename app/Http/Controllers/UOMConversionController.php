<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\UOM;
use App\Models\GlobalSetting\UOMConversion;
use Validator,DB;

class UOMConversionController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
       $data['uomConversion'] = UOMConversion::with('from_uom','to_uom')->orderByDesc('id')->get();
       $data['uom'] = UOM::orderByDesc('id')->get();
       $data['superAdmin'] = (auth()->user()->hasRole('Super Admin')) ? true : false;
        return view('general_setting.uom-conversion', compact('data'));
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
           $data['status'] = false;
   
           $validator = Validator::make($request->all(), [
               "from_uom_id" => 'required',
               "to_uom_id" => 'required',
               "value" => 'required'
           ]);
   
           if ($validator->fails()) {
               foreach ($validator->errors()->all() as $message) {
                   $data["message"][] = $message;
               }
               return $data;
           }
            else{
                if(DB::table('uom_conversion')->where([['from_uom_id', $request->from_uom_id],['to_uom_id', $request->to_uom_id]])->whereNull('deleted_at')->exists())
                {
                    $data["message"] = "This record already used!";
                    return $data;
                }
            }
           
   
           DB::beginTransaction();
           try {
               $uomConversion = new UOMConversion();
               $uomConversion->from_uom_id = $request->from_uom_id;
               $uomConversion->to_uom_id = $request->to_uom_id;
               $uomConversion->value = $request->value;
               $uomConversion->created_by = auth()->user()->id;
               $uomConversion->created_at = date('Y-m-d H:i:s');
               $uomConversion->save();
              
               $data["value"] = UOMConversion::with(['from_uom','to_uom'])->findOrFail($uomConversion->id);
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
           //
           $input = $request->all();
         
           $data['status'] = false;
     
           $validator = Validator::make($request->all(), [
            "from_uom_id" => 'required',
            "to_uom_id" => 'required',
            "value" => 'required'
           ]);
     
           if ($validator->fails()) {
               foreach ($validator->errors()->all() as $message) {
                   $data["message"][] = $message;
               }
               return $data;
           }
           else{
               if(DB::table('uom_conversion')->where([['from_uom_id', $request->from_uom_id],['to_uom_id', $request->to_uom_id],['id','<>',$id]])->whereNull('deleted_at')->exists())
               {
                   $data["message"] = "This record already used!";
                   return $data;
               }
           }
             DB::beginTransaction();
             try {
                $uomConversion = UOMConversion::find($request->id);
                $uomConversion->update(collect($request->all())->except(['id','index'])->merge([
                     'updated_by'=>auth()->user()->id
                 ])->all());
                 $data['status'] = true;
                 $data['message'] = 'Data Update Successfully';
                 $data["value"] = UOMConversion::with(['from_uom','to_uom'])->findOrFail($request->id);
                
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
            //
             $data["type"] = "error";
            try {
                $uomConversion = UOMConversion::findOrFail($id);
                $uomConversion->delete();
                $data["type"] = "success";
                $data["message"] = "Successfully Deleted";
                return response($data);
            } catch (\Exception $e) {
                $data["message"] = $e->getMessage();
                return response($data);
            }
    }
}
