<?php

namespace App\Http\Controllers\Commercial\Setup;

use App\Models\Commercial\Setup\CnfAgentContact;
use App\Services\Common\CommonService;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Validator,DB;

class CnfAgentContactController extends Controller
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
        $agent = DB::table('mbmcomm.setup_cnf_agent_master')
        ->select('id','agent_name')
        ->get();
       // $cnfAgent = CnfAgentContact::with(['agent'])->orderBy('id', 'desc')->get();
        // dd($agent);
        $cnfAgent =[];
        return view('commercial.setup.cnf_agent_contact',compact('agent','cnfAgent'));
    }

    public function list(Request $request)
    {
        $query = CnfAgentContact::with(['agent']);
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
            'agent_master_id' => 'required',
            'person_name' => 'required',
            'contact_no' => 'required',
            'address' => 'required'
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
            $cnf_agent_contact = new CnfAgentContact();
            $cnf_agent_contact->agent_master_id = $request->agent_master_id;
            $cnf_agent_contact->person_name = $request->person_name;
            $cnf_agent_contact->contact_no = $request->contact_no;
            $cnf_agent_contact->address = $request->address;
            $cnf_agent_contact->created_by = auth()->user()->id;
            $cnf_agent_contact->save();
            $last_id  = $cnf_agent_contact->id;
            $this->logFileWrite("Cnf Agent Contact Saved", $last_id);
            $data['type'] = 'success';
            $data['message']= 'Successfully Created';
            $cnfAgentContact = CnfAgentContact::with(['agent'])->orderBy('id', 'desc')->first();
            $data['value'] = $cnfAgentContact;
            return response($data);
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
            return response($e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Commercial\Setup\CnfAgentContact  $cnfAgentContact
     * @return \Illuminate\Http\Response
     */
    public function show(CnfAgentContact $cnfAgentContact)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Commercial\Setup\CnfAgentContact  $cnfAgentContact
     * @return \Illuminate\Http\Response
     */
    public function edit(CnfAgentContact $cnfAgentContact)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Commercial\Setup\CnfAgentContact  $cnfAgentContact
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, CnfAgentContact $cnfAgentContact)
    {
        //dd($request->all());
        $validator= Validator::make($request->all(),[
            'agent_master_id' => 'required',
            'person_name' => 'required',
            'contact_no' => 'required',
            'address' => 'required'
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
            $cnf_agent_contact = CnfAgentContact::find($request->id);
            $cnf_agent_contact->agent_master_id = $request->agent_master_id;
            $cnf_agent_contact->person_name = $request->person_name;
            $cnf_agent_contact->contact_no = $request->contact_no;
            $cnf_agent_contact->address = $request->address;
            $cnf_agent_contact->updated_by = auth()->user()->id;
            $cnf_agent_contact->save();
            $id = $request->id;
            $this->logFileWrite("Cash Incentive Country Contact Updated", $id);
            $data['type'] = 'success';
            $data['message']= 'Successfully Updated';
            $cnfAgentContact = CnfAgentContact::with(['agent'])->where('id',$request->id)->get();
            $data['value'] = $cnfAgentContact;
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
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Commercial\Setup\CnfAgentContact  $cnfAgentContact
     * @return \Illuminate\Http\Response
     */
    public function destroy(CnfAgentContact $cnfAgentContact)
    {
        $data['type'] = 'error';
        try {
            $cnf_agent_contact = CnfAgentContact::findOrFail($cnfAgentContact->id);
            $cnf_agent_contact->delete();
            $data['type'] = 'success';
            $data['message']= 'Successfully Deleted';
            return response($data);
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
            return response($data);
        }
    }
}
