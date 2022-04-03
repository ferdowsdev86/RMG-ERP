<?php

namespace App\Http\Controllers\Store\Setup;

use App\Models\Store\Setup\Item;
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
        $subcategory = collect(store__sub_category_by_id())->values();
        return view('store.setup.item',compact('subcategory'));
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
            'name' => 'required',
            'sub_category' => 'required',
            'item_code' => "required|unique:mysql_store.mbm_store.setup_items"

        ]);

        if($validator->fails()){
            foreach($validator->errors()->all() as $message){
                $data['message'][] = $message;
            }
            return $data;
        }

        $data['type'] = 'error';
        try {

            $check = Item::checkUniqueItem($input);
            if($check == true){
                $data['message'] = "Item Already Exists";
                return $data;
            }

            $item = new Item();
            $item->sub_category_id = $request->sub_category;
            $item->item_name = $request->name;
            $item->description = $request->description;
            $item->item_code = $request->item_code;
            $item->created_by = auth()->user()->id;
            $item->save();
            $last_id = $item->id;
            $this->logFileWrite("Item Saved", $last_id);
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
    public function update(Request $request, Item $item)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Store\Setup\Item  $item
     * @return \Illuminate\Http\Response
     */
    public function destroy(Item $item)
    {
        //
    }
}
