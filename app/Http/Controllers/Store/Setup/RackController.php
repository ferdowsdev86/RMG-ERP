<?php

namespace App\Http\Controllers\Store\Setup;

use App\Models\Store\Setup\Rack;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB, Cache,Validator;

class RackController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $location = collect(location_by_id())->values();
        $rack = Rack::orderBy('id', 'desc')->get();
        return view('store.setup.rack',compact('rack','location'));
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
            'rack_name' => "required|unique:mysql_store.mbm_store.setup_racks"
        ]);

        if($validator->fails()){
            foreach($validator->errors()->all() as $message){
                $data['message'][] = $message;
            }
            return $data;
        }

        $data['type'] = 'error';
        try {
            $rack = new Rack();
            $rack->rack_name = $request->rack_name;
            $rack->created_by = auth()->user()->id;
            $rack->save();
            $last_id = $rack->id;
            $this->logFileWrite("Category Saved", $last_id);
            Cache::forget('store_rack_by_id');
            $data['type'] = 'success';
            $data['message']= 'Successfully Created';
            $data['value'] = $rack;

            return response($data);
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
            return response($data);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Store\Setup\Rack  $rack
     * @return \Illuminate\Http\Response
     */
    public function show(Rack $rack)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Store\Setup\Rack  $rack
     * @return \Illuminate\Http\Response
     */
    public function edit(Rack $rack)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Store\Setup\Rack  $rack
     * @return \Illuminate\Http\Response
     */
    public function update($id, Request $request)
    {
        $data['type'] = 'error';


        $check_rack_name = Rack::where('id', '!=' , $id)->where('rack_name',$request->rack_name)->first();
        if($check_rack_name){
            $data['message'][] = 'Rack Name Already exist!';
            return $data;
        }

        try {
            $rack = Rack::findOrFail($id);
            $rack->rack_name = $request->rack_name;
            $rack->save();

            $this->logFileWrite("Sub Category Updated", $id);

            $data['type'] = 'success';
            $data['message']= 'Successfully Updated';
            $data['value'] = $rack;
            return response($data);
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
            return response($data);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Store\Setup\Rack  $rack
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $data['type'] = 'error';
        try {
            $rack = Rack::findOrFail($id);
            $rack->delete();
            $data['type'] = 'success';
            $data['message']= 'Successfully Deleted';
            return response($data);
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
            return response($data);
        }
    }
}
