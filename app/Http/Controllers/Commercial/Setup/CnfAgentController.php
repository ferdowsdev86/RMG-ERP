<?php

namespace App\Http\Controllers\Commercial\Setup;

use App\Models\Commercial\Setup\CnfAgent;
use App\Services\Common\CommonService;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Validator,DB;

class CnfAgentController extends Controller
{
    protected $commService;

    public function __construct(CommonService $commService)
    {
        $this->commService = $commService;
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
       // $cnfAgent = CnfAgent::orderBy('id', 'desc')->get();
       $cnfAgent =[];
        return view('commercial.setup.cnf_agent',compact('cnfAgent'));
    }

    public function list(Request $request)
  {
	$query = CnfAgent::select('id','agent_type','agent_name','created_by','created_at','updated_at','status','updated_by');
	return $this->commService->sortPaginate($query, $request);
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
            $data['value'] = $cnf_agent;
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
        //dd($request->all());  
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
            
            $cnf_agent = CnfAgent::find($request->id);
            $cnf_agent->agent_name = $request->name;
            $cnf_agent->agent_type = $request->agent_type;
            $cnf_agent->updated_by = auth()->user()->id;
            $cnf_agent->save();
            $id = $request->id;
            $this->logFileWrite("Cnf Agent Updated", $id);
            $data['type'] = 'success';
            $data['message']= 'Successfully Updated';
            $data['value'] = $cnf_agent;
            return response($data);
        } catch (\Exception $e) {
            $errorCode = $e->errorInfo[1];
            if($errorCode == 1062){
                $data['message'] = 'This Cnf Agent already exists, Please choose another';
              }else{
                $data['message'] = $e->getMessage();
              }
            
            return response($data);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Commercial\Setup\CnfAgent  $cnfAgent
     * @return \Illuminate\Http\Response
     */
    public function destroy(CnfAgent $cnfAgent)
    {
        $data['type'] = 'error';
        try {
            $cnf_agent = CnfAgent::findOrFail($cnfAgent->id);
            $cnf_agent->delete();
            $data['type'] = 'success';
            $data['message']= 'Successfully Deleted';
            return response($data);
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
            return response($data);
        }
    }
}
