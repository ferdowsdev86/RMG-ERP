<?php

namespace App\Http\Controllers\Store\Setup;

use App\Models\Store\Setup\Category;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB, Cache,Validator;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('store.setup.category');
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
        /// dd($request->all());
        $input = $request->all();
        $data['type'] = 'error';

        $validator = Validator::make($request->all(),[
            'category_name' => "required|unique:mysql_store.mbm_store.setup_categories"
        ]);

        if($validator->fails()){
            foreach($validator->errors()->all() as $message){
                $data['message'][] = $message;
            }
            return $data;
        }

        $data['type'] = 'error';
        try {
            $category = new Category();
            $category->category_name = $request->category_name;
            $category->created_by = auth()->user()->id;
            $category->save();
            $last_id = $category->id;
            $this->logFileWrite("Category Saved", $last_id);
            Cache::forget('store_category_by_id');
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
     * @param  \App\Models\Store\Setup\Category  $category
     * @return \Illuminate\Http\Response
     */
    public function show(Category $category)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Store\Setup\Category  $category
     * @return \Illuminate\Http\Response
     */
    public function edit(Category $category)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Store\Setup\Category  $category
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Category $category)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Store\Setup\Category  $category
     * @return \Illuminate\Http\Response
     */
    public function destroy(Category $category)
    {
        //
    }
}
