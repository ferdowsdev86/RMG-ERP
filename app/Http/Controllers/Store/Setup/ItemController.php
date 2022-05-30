<?php

namespace App\Http\Controllers\Store\Setup;

use App\Models\Store\Setup\Item;
use App\Models\Store\Setup\ItemAlternative;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB, Cache,Validator;


class ItemController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $subcategory = collect(store_sub_category_by_id())->values();
        $item = Item::with('sub_category')->orderBy('id', 'desc')->get();
        return view('store.setup.item',compact('subcategory','item'));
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
        // dd($input);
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
        }

        $totalAlternateName = count($input['alternative_name']);
        try {

            $check = Item::checkUniqueItem($input);
            if($check == true){
                $data['message'] = "Item Already Exists";
                return $data;
            }

            $sub_cat_list = store_sub_category_by_id();
            $sub_cat_name = substr(collect($sub_cat_list)->where('id',$request->sub_category)->pluck('name')->toArray()[0], 0, 2);
            $item_name = substr($request->name, 0, 2);
            $item_default_code = strtoupper($sub_cat_name.$item_name);
            $item_code = Item::generateItemCode(6,$item_default_code);
            $item = new Item();
            $item->sub_category_id = $request->sub_category;
            $item->item_name = $request->name;
            $item->description = $request->description;
            $item->item_code = $item_code;
            $item->created_by = auth()->user()->id;
            $item->save();
            $last_id = $item->id;
            $alternative_name[] = $request->alternative_name;
            for($i=0;$i<$totalAlternateName;$i++){
                ItemAlternative::create([
                    'item_id' => $last_id,
                    'generic_name' => $input['alternative_name'][$i]['text']
                ]);
            }
            
            $this->logFileWrite("Item Saved", $last_id);
            Cache::forget('store_item_by_id');
            $data['type'] = 'success';
            $data['message']= 'Successfully Created';
            $data['value'] = Item::with('sub_category')->findOrFail($item->id);
            return response($data);
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
            return response($data);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Store\Setup\Item  $item
     * @return \Illuminate\Http\Response
     */
    public function show(Item $item)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Store\Setup\Item  $item
     * @return \Illuminate\Http\Response
     */
    public function edit(Item $item)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Store\Setup\Item  $item
     * @return \Illuminate\Http\Response
     */
    public function update($id,Request $request)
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
            $check_item_code = Item::where('id', '!=' , $id)->where('item_code',$request->item_code)->first();
            if($check_item_code){
                $data['message'][] = 'Item Code Already exist!';
                return $data;
            }
        }

        try {
            $item = Item::findOrFail($id);
            $item->sub_category_id = $request->sub_category;
            $item->item_name = $request->name;
            $item->description = $request->description;
            $item->item_code = $request->item_code;
            $item->save();

            $this->logFileWrite("Item Updated", $id);
            Cache::forget('store_item_by_id');
            $data['type'] = 'success';
            $data['message']= 'Successfully Updated';
            $data['value'] = Item::with('sub_category')->findOrFail($item->id);
            return response($data);
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
            return response($data);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Store\Setup\Item  $item
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $data['type'] = 'error';
        try {
            $item = Item::findOrFail($id);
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
