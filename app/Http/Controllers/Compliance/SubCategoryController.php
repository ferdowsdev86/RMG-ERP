<?php

namespace App\Http\Controllers\Compliance;

use App\Models\Compliance\ComplianceSubCategoryModel;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB, Cache, Validator;

class SubCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
      
    }

    public function complianceSubCategory()
    {
        $data['category'] = collect(compliance_category_by_id())->values();
        $data['subCategory'] = ComplianceSubCategoryModel::with("category")
            ->orderBy("id", "desc")
            ->get(); 
        return view("compliance.subCategory", compact('data'));
       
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
        $data["type"] = "error";

        $validator = Validator::make($request->all(), [
            "category_id" => "required",
            "sub_category_name" => 'required',
            
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $data["message"][] = $message;
            }
            return $data;
        }
        else{
            if(DB::table('compliance_sub_category_models')->where([['category_id',$request->category_id],['sub_category_name',$request->sub_category_name]])->exists())
            {
                $data["message"] = "This data is already used!";
                return $data;
            }
        }

        try {
            $sub_category = new ComplianceSubCategoryModel();
            $sub_category->category_id = $request->category_id;
            $sub_category->sub_category_name = $request->sub_category_name;
            $sub_category->remarks = $request->remarks;
            $sub_category->created_by = auth()->user()->id;
            $sub_category->created_at = date('Y-m-d H:i:s');
            $sub_category->save();

            $last_id = $sub_category->id;

            $this->logFileWrite("Sub Category Saved", $last_id);
            Cache::forget("store_sub_category_by_id");
            $data["type"] = "success";
            $data["message"] = "Successfully Created";

            $data["value"] = ComplianceSubCategoryModel::with(
                "category"
            )->findOrFail($sub_category->id);

            return response($data);
        } catch (\Exception $e) {
            $data["message"] = $e->getMessage();
            return response($data);
        }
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
        $input = $request->all();
        $data['status'] = false;

        $validator = Validator::make($request->all(), [
            "category_id" => "required",
            "sub_category_name" => 'required',
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $data["message"][] = $message;
            }
            return $data;
        }
        else{
            if(DB::table('compliance_sub_category_models')->where([['category_id',$request->category_id],['sub_category_name',$request->sub_category_name],['id','<>',$request->id]])->exists())
            {
                $data["message"] = "The Sub Category is already used!";
                return $data;
            }
        }
        DB::beginTransaction();
        try {
            $sub_category = ComplianceSubCategoryModel::find($id);
            $sub_category->update(collect($request->all())->except(['id','index'])->merge([
                'update_by'=>auth()->user()->id  
            ])->all());
            $data['status'] = true;
            $data['message'] = 'Data Update Successfully';
    
            $data["value"] = ComplianceSubCategoryModel::with("category")->findOrFail($id);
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
        $data["type"] = "error";
        try {
            $sub_category = ComplianceSubCategoryModel::findOrFail($id);
            $sub_category->delete();
            $data["type"] = "success";
            $data["message"] = "Successfully Deleted";
            return response($data);
        } catch (\Exception $e) {
            $data["message"] = $e->getMessage();
            return response($data);
        }
    }
}
