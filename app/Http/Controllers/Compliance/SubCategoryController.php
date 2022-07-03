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
        $category = collect(compliance_category_by_id())->values();
        $subCategory = ComplianceSubCategoryModel::with("category")
            ->orderBy("id", "desc")
            ->get();
        return view(
            "compliance.subCategory",
            compact("category", "subCategory")
        );
    }

    public function complianceSubCategory()
    {
        // return compliance_category_by_id();

        $category = collect(compliance_category_by_id())->values();
        $subCategory = ComplianceSubCategoryModel::with("category")
            ->orderBy("id", "desc")
            ->get();
        return view(
            "compliance.subCategory",
            compact("category", "subCategory")
        );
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
            "name" => "required",
            "category" => "required",
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $data["message"][] = $message;
            }
            return $data;
        }

        $data["type"] = "error";
        $check = ComplianceSubCategoryModel::checkUniqueSubCategory($input);
        if ($check == true) {
            $data["message"] = "Sub Category Already Exists";
            return $data;
        }
        try {
            $sub_category = new ComplianceSubCategoryModel();
            $sub_category->category_id = $request->category;
            $sub_category->sub_category_name = $request->name;
            $sub_category->remarks = $request->remarks;
            $sub_category->created_by = auth()->user()->id;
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
        $data["type"] = "error";

        $validator = Validator::make($request->all(), [
            "category" => "required",
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $data["message"][] = $message;
            }
            return $data;
        } else {
            $check_sub_category_name = ComplianceSubCategoryModel::where(
                "id",
                "!=",
                $id
            )->where('category_id',$request->category)
                ->where("sub_category_name", $request->sub_category_name)
                ->first();
            if ($check_sub_category_name) {
                $data["message"][] = "This Category, Sub Category Name Already exist!";
                return $data;
            }
        }

        try {
            $sub_category = ComplianceSubCategoryModel::findOrFail($id);
            $sub_category->category_id = $request->category;
            $sub_category->sub_category_name = $request->sub_category_name;
            $sub_category->remarks = $request->remarks;
            $sub_category->save();

            $this->logFileWrite("Sub Category Updated", $id);

            $data["type"] = "success";
            $data["message"] = "Successfully Updated";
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
