<?php

namespace App\Http\Controllers\Store\Setup;

use App\Models\Store\Setup\SubCategory;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB, Cache,Validator;

class SubCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {   
        $category = collect(store_category_by_id())->values();
        return view('store.setup.sub_category',compact('category'));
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
        // dd($request->all());
        $input = $request->all();
        $data['type'] = 'error';

        $validator = Validator::make($request->all(),[
            'name' => "required|unique:mysql_store.mbm_store.setup_sub_categories",
            'category' => "required"
        ]);

        if($validator->fails()){
            foreach($validator->errors()->all() as $message){
                $data['message'][] = $message;
            }
            return $data;
        }

        $data['type'] = 'error';
        try {
            $sub_category = new SubCategory();
            $sub_category->category_id = $request->category;
            $sub_category->name = $request->name;
            $sub_category->description = $request->remarks;
            $sub_category->created_by = auth()->user()->id;
            $sub_category->save();
            $last_id = $sub_category->id;
            $this->logFileWrite("Sub Category Saved", $last_id);
            Cache::forget('store__sub_category_by_id');
            $data['type'] = 'success';
            $data['message']= 'Successfully Created';
            //$data['value'] = $supplier;
            
            return response($data);
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
            return response($data);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Store\Setup\SubCategory  $subCategory
     * @return \Illuminate\Http\Response
     */
    public function show(SubCategory $subCategory)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Store\Setup\SubCategory  $subCategory
     * @return \Illuminate\Http\Response
     */
    public function edit(SubCategory $subCategory)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Store\Setup\SubCategory  $subCategory
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, SubCategory $subCategory)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Store\Setup\SubCategory  $subCategory
     * @return \Illuminate\Http\Response
     */
    public function destroy(SubCategory $subCategory)
    {
        //
    }
}
