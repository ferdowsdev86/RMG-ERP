<?php

namespace App\Http\Controllers\Store\Setup;

use App\Models\Store\Setup\Machine;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB, Cache,Validator;

class MachineController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $machine = Machine::orderBy('id', 'desc')->get();
        return view('store.setup.machine',compact('machine'));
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
            'machine_no' => "required",
            'machine_name' => "required"
        ]);

        if($validator->fails()){
            foreach($validator->errors()->all() as $message){
                $data['message'][] = $message;
            }
            return $data;
        }
        $check = Machine::checkUniqueMachine($input);
        if($check == true){
            $data['message'] = "Machine Already Exists";
            return $data;
        }
        try {
            $machine = new Machine();
            $machine->machine_no = $request->machine_no;
            $machine->machine_name = $request->machine_name;
            $machine->created_by = auth()->user()->id;
            $machine->save();
            $last_id = $machine->id;
            $this->logFileWrite("Machine Saved", $last_id);
            Cache::forget('store_machine_by_id');
            $data['type'] = 'success';
            $data['message']= 'Successfully Created';
            $data['value'] = $machine;

            return response($data);
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
            return response($data);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Store\Setup\Machine  $machine
     * @return \Illuminate\Http\Response
     */
    public function show(Machine $machine)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Store\Setup\Machine  $machine
     * @return \Illuminate\Http\Response
     */
    public function edit(Machine $machine)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Store\Setup\Machine  $machine
     * @return \Illuminate\Http\Response
     */
    public function update($id, Request $request)
    {
        $input = $request->all();
        $data['type'] = 'error';

        $validator = Validator::make($request->all(),[
            'machine_no' => "required",
            'machine_name' => "required"
        ]);

        if($validator->fails()){
            foreach($validator->errors()->all() as $message){
                $data['message'][] = $message;
            }
            return $data;
        }
        $check = Machine::checkUniqueMachine($input);
        if($check == true){
            $data['message'] = "Machine Already Exists";
            return $data;
        }

        try {
            $machine = Machine::findOrFail($id);
            $machine->machine_no = $request->machine_no;
            $machine->machine_name = $request->machine_name;
            $machine->save();
            Cache::forget('store_machine_by_id');
            $this->logFileWrite("Machine Updated", $id);

            $data['type'] = 'success';
            $data['message']= 'Successfully Updated';
            $data['value'] = $machine;
            return response($data);
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
            return response($data);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Store\Setup\Machine  $machine
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $data['type'] = 'error';
        try {
            $rack = Machine::findOrFail($id);
            $rack->delete();
            Cache::forget('store_machine_by_id');
            $data['type'] = 'success';
            $data['message']= 'Successfully Deleted';
            return response($data);
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
            return response($data);
        }
    }
}
