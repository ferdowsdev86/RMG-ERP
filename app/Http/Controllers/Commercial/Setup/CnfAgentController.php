<?php

namespace App\Http\Controllers\Commercial\Setup;

use App\Models\Commercial\Setup\CnfAgent;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Validator,DB;

class CnfAgentController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $agent = DB::table('mbmcomm.setup_cnf_agent_master')
        ->select('id','agent_name')
        ->get();
        $country = collect(country_by_id())->values();
        // dd($agent,$country);
        return view('commercial.setup.cnf_agent',compact('agent'));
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
            'name' => 'required',
            'agent_type' => 'required'
        ]);

        if($validator->fails()){
            foreach ($validator->errors()->all() as $message){
                $data['type'] = 'error';
                $data['message']= $message;
            }
            return response($data);
        }
        $data['type'] = 'error';

        try {
            $cnf_agent = new CnfAgent();
            $cnf_agent->agent_name = $request->name;
            $cnf_agent->agent_type = $request->agent_type;
            $cnf_agent->created_by = auth()->user()->id;
            $cnf_agent->save();
            $last_id  = $cnf_agent->id;
            $this->logFileWrite("Cnf Agent Saved", $last_id);
            $data['type'] = 'success';
            $data['message']= 'Successfully Created';
            return response($data);
        } catch (\Exception $e) {
            $errorCode = $e->errorInfo[1];
            if($errorCode == 1062){
                $data['message'] = $e->errorInfo[2];
              }else{
                $data['message'] = $e->getMessage();
              }
            return response($data);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Commercial\Setup\CnfAgent  $cnfAgent
     * @return \Illuminate\Http\Response
     */
    public function show(CnfAgent $cnfAgent)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Commercial\Setup\CnfAgent  $cnfAgent
     * @return \Illuminate\Http\Response
     */
    public function edit(CnfAgent $cnfAgent)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Commercial\Setup\CnfAgent  $cnfAgent
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, CnfAgent $cnfAgent)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Commercial\Setup\CnfAgent  $cnfAgent
     * @return \Illuminate\Http\Response
     */
    public function destroy(CnfAgent $cnfAgent)
    {
        //
    }
}
