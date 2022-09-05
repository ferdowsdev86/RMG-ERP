<?php

namespace App\Http\Controllers\Merch\Setup;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Merch\MrThreadBrand;
use Validator,DB;

class ThreadBrandController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data['mrThreadBrand'] = MrThreadBrand::orderBy('id', 'desc')->get();
        return view('merch.setup.thread_brand',compact('data'));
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
             "name" => 'required',
         ]);
 
         if ($validator->fails()) {
             foreach ($validator->errors()->all() as $message) {
                 $data["message"][] = $message;
             }
             return $data;
         }else{
             if(DB::table('mr_thread_brand')->where('name',$request->name)->whereNull('deleted_at')->exists())
             {
                 $data["message"] = "This data already used!";
                 return $data;
             }
         }
 
         DB::beginTransaction();
         try {
                 $mrThreadBrand = new MrThreadBrand();
                 $mrThreadBrand->name = $request->name;
                 $mrThreadBrand->created_by = auth()->user()->id;
                 $mrThreadBrand->created_at = date('Y-m-d H:i:s');
                 $mrThreadBrand->save();
               
             
             $data['status'] = true;
             $data['message'] = 'Data Saved Successfully';
             $data["value"] = $mrThreadBrand;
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
               "name" => 'required'
           ]);
   
           if ($validator->fails()) {
               foreach ($validator->errors()->all() as $message) {
                   $data["message"][] = $message;
               }
               return $data;
           }else{
               if(DB::table('mr_thread_brand')->where([['name',$request->name],['id','<>',$request->id]])
               ->whereNull('deleted_at')
               ->exists())
               {
                   $data["message"] = "This data already used!";
                   return $data;
               }
           }
           DB::beginTransaction();
           try {
               $code = MrThreadBrand::find($id);
               $code->update(collect($request->all())->except(['id','index'])->merge([
                   'updated_by'=>auth()->user()->id
               ])->all());
               
               $data['status'] = true;
               $data['message'] = 'Data Update Successfully';
               $data["value"] = $code;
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
        $mrThreadBrand["type"] = "error";
        try {
            $mrThreadBrand = MrThreadBrand::findOrFail($id);
            $mrThreadBrand->delete();
            $mrThreadBrand["type"] = "success";
            $mrThreadBrand["message"] = "Successfully Deleted";
            return response($mrThreadBrand);
        } catch (\Exception $e) {
            $mrThreadBrand["message"] = $e->getMessage();
            return response($mrThreadBrand);
        }
    }
}
