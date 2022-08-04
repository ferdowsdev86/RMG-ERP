<?php

namespace App\Http\Controllers\Commercial\Setup;

use App\Http\Controllers\Controller;
use App\Models\Commercial\LCCharge;
use Illuminate\Http\Request;
use Validator,DB;

class LCChargeController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data['lc_charge']  = LCCharge::orderBy('id', 'desc')->get();
        return view('commercial.setup.lc_charge',compact('data'));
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
        $input = $request->all();
        $data['status'] = false;
        DB::beginTransaction();
        try {
            $code = LCCharge::find($id);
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

  
}
