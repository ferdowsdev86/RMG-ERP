<?php

namespace App\Http\Controllers\Hr\Setup;

use App\Models\Hr\Machine;
use App\Models\Hr\Operation;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Validator, DB;

class MachineController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $operations = Operation::pluck('name', 'id');
        $machines = Machine::orderBy('id', 'desc')->get();
        return view('hr.setup.machine',compact('operations','machines'));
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
    		'machine_name' => 'required',
    		'opr_id' => 'required'
    	]);
    	if($validator->fails()){
    		return back()
    			->withErrors($validator)
    			->withInput();
    	}
    	else{
    		$machine= new Machine();
    		$machine->name= $request->machine_name;
    		if($machine->save())
    		{
                for($i=0;$i<sizeof($request->opr_id);$i++){
                    DB::table('hr_machine_operation')->insert([
                        'machine_id' => $machine->id,
                        'operation_id' => $request->opr_id[$i],
                        'created_by' => auth()->user()->id,
                    ]);
                }
                $this->logFileWrite("Setup Machine Entry Saved",$machine->id );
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
