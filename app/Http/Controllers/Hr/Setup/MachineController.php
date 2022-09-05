<?php

namespace App\Http\Controllers\Hr\Setup;

use App\Models\Hr\Machine;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class MachineController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $machines = Operation::pluck('name', 'id');
        return view('hr.setup.operation',compact('operations'));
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
        $validator= Validator::make($request->all(),[
    		'operation_name' => 'required'
    	]);
    	if($validator->fails()){
    		return back()
    			->withErrors($validator)
    			->withInput();
    	}
    	else{
    		$operation= new Operation();
    		$operation->name= $request->operation_name;
    		if($operation->save())
    		{
                $this->logFileWrite("Setup Operation Entry Saved",$operation->id );
    			toastr()->success('Saved Successfully!');
                return back();
    		}
    		else{
    			return back();
    			toastr()->error('Something Went Wrong!');
                return back();
    		}
    	}
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Hr\Machine  $machine
     * @return \Illuminate\Http\Response
     */
    public function show(Machine $machine)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Hr\Machine  $machine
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
     * @param  \App\Models\Hr\Machine  $machine
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Machine $machine)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Hr\Machine  $machine
     * @return \Illuminate\Http\Response
     */
    public function destroy(Machine $machine)
    {
        //
    }
}
