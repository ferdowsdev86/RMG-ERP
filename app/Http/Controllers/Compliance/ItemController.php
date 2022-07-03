<?php

namespace App\Http\Controllers\Compliance;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB, Cache,Validator;
use App\Models\Compliance\ComplianceItemModel;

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
        $subcategory = collect(compliance_sub_category_by_id())->values();
        $item = ComplianceItemModel::with('sub_category')->orderBy('id', 'desc')->get();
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
                $data['message'][] = 'Item Name Already exist!';
                return $data;
            }
        }

       /// $totalAlternateName = count($input['alternative_name']);
        try {

            $check = ComplianceItemModel::checkUniqueItem($input);
            if($check == true){
                $data['message'] = "Item Already Exists";
                return $data;
            }

           // $sub_cat_list = store_sub_category_by_id();
            //$sub_cat_name = substr(collect($sub_cat_list)->where('id',$request->sub_category)->pluck('name')->toArray()[0], 0, 2);
            //$item_name = substr($request->name, 0, 2);
           // $item_default_code = strtoupper($sub_cat_name.$item_name);
           // $item_code = ComplianceItemModel::generateItemCode(6,$item_default_code);



            $item = new ComplianceItemModel();
            $item->sub_category_id = $request->sub_category;
            $item->name = $request->name;
            $item->description = $request->description;

            $item->created_by = auth()->user()->id;
            $item->save();
            $last_id = $item->id;
            //$alternative_name[] = $request->alternative_name;

            // for($i=0;$i<$totalAlternateName;$i++){
            //     ItemAlternative::create([
            //         'item_id' => $last_id,
            //         'generic_name' => $input['alternative_name'][$i]['text']
            //     ]);
            // }

            $this->logFileWrite("Item Saved", $last_id);
            Cache::forget('store_item_by_id');
            $data['type'] = 'success';
            $data['message']= 'Successfully Created';
            $data['value'] = ComplianceItemModel::with('sub_category')->findOrFail($item->id);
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
                $data['message'][] = 'Item Name Already exist!';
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
            Cache::forget('store_item_by_id');
            $data['type'] = 'success';
            $data['message']= 'Successfully Updated';
            $data['value'] = ComplianceItemModel::with('sub_category')->findOrFail($item->id);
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
