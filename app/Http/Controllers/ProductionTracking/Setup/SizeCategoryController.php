<?php

namespace App\Http\Controllers\ProductionTracking\Setup;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB, Validator;
use Illuminate\Validation\Rule;

class SizeCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data["sizeCategory"] = DB::table('mbm_production.size_category')->orderBy("id", "desc")->get();
        return view("production.setup.size_category", compact("data"));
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
        $response["success"] = false;
        $rules = [
            'size_name' => 'required|string',
            'category_name' => 'required|string',
        ];

        $messages = [
            'size_name.required' => 'Size is required.',
            'category_name.required' => 'Category is required.',
        ];

        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            $response["message"] = $validator->errors()->first();
        } else {
            $existingRecord = DB::table('mbm_production.size_category')
                ->where('size_name', $request->size_name)
                ->where('category_name', $request->category_name)
                ->first();

            if ($existingRecord) {
                $response["message"] = "Record with Size and Category combination already exists!";
            } else {
                if ($request->id) {
                    DB::table('mbm_production.size_category')
                        ->where('id', $request->id)
                        ->update([
                            'size_name' => $request->size_name,
                            'category_name' => $request->category_name,
                            'updated_by' => auth()->user()->id,
                            'updated_at' => now()
                        ]);
                } else {
                    DB::table('mbm_production.size_category')->insert([
                        'size_name' => $request->size_name,
                        'category_name' => $request->category_name,
                        'created_by' => auth()->user()->id,
                        'created_at' => now()
                    ]);
                }

                $response["success"] = true;
                $response["message"] = "Data Saved Successfully";
                $response["updatedData"] = DB::table('mbm_production.size_category')->orderBy("id", "desc")->get();
            }
        }

        return response()->json($response);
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
    public function destroy($id)
    {
        DB::table('mbm_production.size_category')->where('id', $id)->delete();
        $all = DB::table('mbm_production.size_category')->orderBy("id", "desc")->get();
        return response()->json([
            'status' => true,
            'message' => 'Data Deleted Successfully',
            'value' => $all
        ]);
    }
}