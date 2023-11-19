<?php

namespace App\Http\Controllers\ProductionTracking\Setup;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB, Validator;
use App\Models\Merch\BuyerWiseItem;
use App\Models\Merch\Buyer;
use App\Models\Merch\McatItem;
use App\Models\ProductionTracking\Setup\CuttingPercentage;



class CuttingPercentageController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        $data["cuttingPercentage"] = CuttingPercentage::orderBy("id", "desc")->get();
        return view("production.setup.cutting_percentage", compact("data"));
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
        $input = $request->all();
        $data["status"] = false;
        $validator = Validator::make($request->all(), [
            "percentage" => "required"
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $data["message"][] = $message;
            }
            return $data;
        }

        DB::beginTransaction();
        try {

        if($request->qtySeg==null)
         {
                $data["message"] = "Max Value, Min Value and Qty required !!!!";
                return $data;
         }

        foreach($request->qtySeg as $x => $val) 
            {
            if(DB::table('mbm_production.cut_plan_percentage')
            ->where('percentage',$request->percentage)
            ->where('max_val',$val['max_val'])
            ->where('min_val',$val['min_val'])
            ->where('qty',$val['qty'])
            ->whereNull('deleted_at')->exists())
            {
                $data["message"] = "This record already used!";
                return $data;
            }
                $cuttingPercentage = new CuttingPercentage();
                $cuttingPercentage->percentage = $request->percentage;
                $cuttingPercentage->max_val = $val['max_val'];
                $cuttingPercentage->min_val = $val['min_val'];
                $cuttingPercentage->qty = $val['qty'];
                $cuttingPercentage->created_by = auth()->user()->id;
                $cuttingPercentage->save();
            }

            $data["status"] = true;
            $data["message"] = "Data Saved Successfully";
            $data["value"] = CuttingPercentage::orderBy("id", "desc")->get();

            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            $data["message"] = $th->getMessage();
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
            "percentage" => "required"
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $data["message"][] = $message;
            }
            return $data;
        }
        else
        {
            if(DB::table('mbm_production.cut_plan_percentage')->where([['percentage',$request->percentage],['max_val',$request->address],['min_val',$request->license_no],['qty',$request->qty],['id','<>',$id]])->whereNull('deleted_at')->exists())
            {
                $data["message"] = "This record already used!";
                return $data;
            }
        }

      
        DB::beginTransaction();
        try {

            $cuttingPercentage = CuttingPercentage::find($id);
            $cuttingPercentage->update(collect($request->all())->except(['id','index'])->merge([
                'updated_by'=>auth()->user()->id
            ])->all());

            $data['status'] = true;
            $data['message'] = 'Data Update Successfully';
            
            $data["value"] = CuttingPercentage::orderBy("id", "desc")->get();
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
            $cuttingPercentage = CuttingPercentage::findOrFail($id);
            $cuttingPercentage->delete();
            $data["type"] = "success";
            $data["message"] = "Successfully Deleted";
        } catch (\Exception $e) {
            $data["message"] = $e->getMessage();
        }
        return response($data);
    }
}
