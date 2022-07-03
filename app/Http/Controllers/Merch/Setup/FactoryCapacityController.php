<?php

namespace App\Http\Controllers\Merch\Setup;

use App\User;
use Validator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\Merch\FactoryCapacity;
use Illuminate\Support\Facades\Cache;
use App\Http\Requests\Merch\FactoryCapacityFormRequest;

class FactoryCapacityController extends Controller
{
    public function index()
    {
        $data['units'] = DB::table('hr_unit')->select('hr_unit_id','hr_unit_short_name')->get();
        // dd($data['units']);
        $months = [];
        for ($i=0;$i < 12; $i++) { 
            $months[] = ["key"=>sprintf("%02d", $i+1),"value"=>date('M',strtotime('January +'.$i.' Month'))];
        }
        $data['months'] = $months;
        $data['year'] = date('Y');
        $data['capacities'] = FactoryCapacity::with('unit:hr_unit_id,hr_unit_short_name', 'created_by:id,name')->orderBy('id', 'desc')->get();
        return view('merch.setup.factory-capacity', compact('data'));
    }

    public function store(FactoryCapacityFormRequest $request)
    {
        DB::beginTransaction();
        try {
            $capacity = FactoryCapacity::create(collect($request->validated())->merge(['created_by'=>auth()->user()->id])->all());
            if($capacity)
            {
                $output = ['status'=>true,'message'=>'Data Has Been Saved Successfully'];
                $output['value'] = FactoryCapacity::with('unit:hr_unit_id,hr_unit_short_name', 'created_by:id,name')->findOrFail($capacity->id);
            }else{
                $output = ['status'=>false,'message'=>'Failed To Save Data'];
            }
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            $output = ['status'=>false,'message'=>$th->getMessage()];
        }
        return response()->json($output);
    }

    public function update($id, FactoryCapacityFormRequest $request)
    {
        DB::beginTransaction();
        try {
            $capacity = FactoryCapacity::with('unit:hr_unit_id,hr_unit_short_name', 'created_by:id,name')->findOrFail($request->id)->update(collect($request->validated())->merge(['updated_by'=>auth()->user()->id])->all());

            if($capacity)
            {
                $output = ['status'=>true,'message'=>'Data Has Been Updated Successfully'];
                $output['value'] = FactoryCapacity::with('unit:hr_unit_id,hr_unit_short_name', 'created_by:id,name')->findOrFail($request->id);
            }else{
                $output = ['status'=>false,'message'=>'Failed To Save Data'];
            }
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            $output = ['status'=>false,'message'=>$th->getMessage()];
        }
        return response()->json($output);
    }

    public function destroy($id)
    {

        DB::beginTransaction();
        try {
            $updated = FactoryCapacity::findOrFail($id)->delete();
            if($updated)
            {
                $output = ['status'=>true,'message'=>'Data Has Been Deleted Successfully'];
            }else{
                $output = ['status'=>false,'message'=>'Failed To Delete Data'];
            }
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            $output = ['status'=>false,'message'=>$th->getMessage()];
        }
        return response()->json($output);
    }


}
