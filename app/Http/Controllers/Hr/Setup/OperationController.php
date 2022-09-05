<?php

namespace App\Http\Controllers\Hr\Setup;

use App\Models\Hr\Operation;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Validator,DB;

class OperationController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $operations = Operation::orderBy('id', 'desc')->get();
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
     * @param  \App\Models\Hr\Operation  $operation
     * @return \Illuminate\Http\Response
     */
    public function show(Operation $operation)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Hr\Operation  $operation
     * @return \Illuminate\Http\Response
     */
    public function edit(Operation $operation)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Hr\Operation  $operation
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Operation $operation)
    {

        $input = $request->all();

        $data['type'] = 'error';
        $input['opr_name'] = $this->quoteReplaceHtmlEntry($input['opr_name']);
        try {
          $getType = Operation::where('id', $input['opr_id'])
          ->update(['name' => $input['opr_name']]);

          $this->logFileWrite("Operation Updated", $request->opr_id);
          $data['type'] = 'success';
          $data['msg'] = 'Operation Successfully updated';
          
          return $data;
        } catch (\Exception $e) {
          $data['msg'] = $e->getMessage();
          return $data;
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Hr\Operation  $operation
     * @return \Illuminate\Http\Response
     */
    public function destroy(Operation $operation)
    {
        //
    }
    
}
