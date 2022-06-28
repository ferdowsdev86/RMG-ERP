<?php

namespace App\Http\Controllers\Compliance;

use App\Models\Compliance\ComplianceCategoryModel;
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
        //
    }
    public function complianceCategory()
    {
        return view('compliance.category');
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

        //return $request;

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
            
            $category = new ComplianceCategoryModel();
            $category->category_name = $request->category_name;
            $category->remarks = $request->category_remarks;
            $category->status = 0;
            $category->update_by = auth()->user()->id;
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
    }
}
