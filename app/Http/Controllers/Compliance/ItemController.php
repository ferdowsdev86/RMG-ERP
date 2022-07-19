<?php

namespace App\Http\Controllers\Compliance;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB, Cache,Validator;
use App\Models\Compliance\ComplianceItemModel;
use App\Models\Compliance\ComplianceSubCategoryModel;


class ItemController extends Controller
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

    public function complianceItem()
    {
        $subcategory = ComplianceSubCategoryModel::get();
        $item = ComplianceItemModel::orderBy('id', 'desc')->get();
        $item->map(function($q) use($subcategory){
            $q->sub_category_name=$subcategory->where('id',$q->sub_category_id)->first()->sub_category_name??null;
            return $q;
        });
        return view('compliance.item',compact('subcategory','item'));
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
        $data['type'] = 'error';

        $validator = Validator::make($request->all(),[
            'sub_category' => 'required',
            'name' => 'required',

        ]);

        if($validator->fails()){
            foreach($validator->errors()->all() as $message){
                $data['message'][] = $message;
            }
            return $data;
        }else{
            $check_item_code = ComplianceItemModel::where('name',$request->name)->where('sub_category_id',$request->sub_category)->first();
            if($check_item_code){
                $data['message'][] = 'This Sub Category, Item Name Already exist!';
                return $data;
            }
        }

       DB::beginTransaction();
        try {





            $item = new ComplianceItemModel();
            $item->sub_category_id = $request->sub_category;
            $item->name = $request->name;
            $item->description = $request->description;

            $item->created_by = auth()->user()->id;
            $item->save();
            $last_id = $item->id;


            $this->logFileWrite("Item Saved", $last_id);
            $data['type'] = 'success';
            $data['message']= 'Successfully Created';
            $subcategory = DB::table('compliance_sub_category_models')->get();
            $item->sub_category_name=$subcategory->where('id',$item->sub_category_id)->first()->sub_category_name??null;
            $data['value'] = $item;
            DB::commit();

            return response($data);
        } catch (\Exception $e) {
            DB::rollback();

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
        $data['type'] = 'error';

        $validator = Validator::make($request->all(),[
            'name' => 'required',
            'sub_category' => 'required'
        ]);

        if($validator->fails()){
            foreach($validator->errors()->all() as $message){
                $data['message'][] = $message;
            }
            return $data;
        }else{
            $check_item_code = ComplianceItemModel::where('id', '!=' , $id)->where('name',$request->name)->where('sub_category_id',$request->sub_category)->first();
            if($check_item_code){
                $data['message'][] = 'This SubCategory, Item Name Already exist!';
                return $data;
            }
        }

        try {
            $item = ComplianceItemModel::findOrFail($id);
            $item->sub_category_id = $request->sub_category;
            $item->name = $request->name;
            $item->description = $request->description;
            $item->save();

            $this->logFileWrite("Item Updated", $id);
            // Cache::forget('store_item_by_id');
            $data['type'] = 'success';
            $data['message']= 'Successfully Updated';
            $subcategory = DB::table('compliance_sub_category_models')->get();
            $item->sub_category_name=$subcategory->where('id',$item->sub_category_id)->first()->sub_category_name??null;
            $data['value'] = $item;
            return response($data);
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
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
        $data['type'] = 'error';
        try {
            $item = ComplianceItemModel::findOrFail($id);
            $item->delete();
            $data['type'] = 'success';
            $data['message']= 'Successfully Deleted';
            return response($data);
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
            return response($data);
        }
    }
}
