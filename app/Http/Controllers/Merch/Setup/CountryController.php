<?php

namespace App\Http\Controllers\Merch\Setup;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB, Validator;
use App\Models\Merch\Country;

class CountryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
      $data["country"] = Country::orderBy('cnt_id','desc')->get();
      return view("merch.setup.country", compact("data"));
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
            "cnt_name" => 'required'
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $data["message"][] = $message;
            }
            return $data;
        }
         else{
             if(DB::table('mr_country')->where([['cnt_name', $request->cnt_name]])->whereNull('deleted_at')->exists())
             {
                 $data["message"] = "This record already used!";
                 return $data;
             }
         }
        

        DB::beginTransaction();
        try {
            $country = new Country();
            $country->cnt_name = $request->cnt_name;
            $country->cnt_cash_incentive = $request->cnt_cash_incentive;
            $country->cnt_code = $request->cnt_code;
            $country->carton_type = $request->carton_type;
            $country->created_by = auth()->user()->id;
            $country->created_at = date('Y-m-d H:i:s');
            $country->save();

            $data["value"] = Country::findOrFail($country->cnt_id);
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
         $input = $request->all();
         
         $data['status'] = false;
   
         $validator = Validator::make($request->all(), [
            "cnt_name" => 'required'
         ]);
   
         if ($validator->fails()) {
             foreach ($validator->errors()->all() as $message) {
                 $data["message"][] = $message;
             }
             return $data;
         }
         else{
             if(DB::table('mr_country')->where([['cnt_name', $request->cnt_name],['cnt_cash_incentive', $request->cnt_cash_incentive],['cnt_code', $request->cnt_code],['carton_type', $request->carton_type]])->whereNull('deleted_at')->exists())
             {
                 $data["message"] = "This record already used!";
                 return $data;
             }
         }
           DB::beginTransaction();
           try {
               $country = Country::find($request->cnt_id);
               $country->update(collect($request->all())->except(['id','index'])->merge([
                   'updated_by'=>auth()->user()->id
               ])->all());
               $data['status'] = true;
               $data['message'] = 'Data Update Successfully';
               $data["value"] = Country::findOrFail($request->cnt_id);
              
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
              $country["type"] = "error";
              try {
                  $country = Country::findOrFail($id);
                  $country->delete();
                  $country["type"] = "success";
                  $country["message"] = "Successfully Deleted";
                  return response($country);
              } catch (\Exception $e) {
                  $country["message"] = $e->getMessage();
                  return response($country);
              }
    }
}
