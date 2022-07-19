<?php

namespace App\Http\Controllers\Merch\Setup;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PaymentTermController extends Controller
{
    public function index()
    {
        $data['payment_terms'] = PaymentTerm::orderBy('id', 'desc')->get();
        return view('merch.setup.payment-terms', compact('data'));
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
