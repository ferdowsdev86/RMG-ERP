<?php

namespace App\Http\Controllers\Merch\Setup;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Merch\BuyerAgent;

use Illuminate\Support\Facades\Cache;
use Validator, DB;

class AgentController extends Controller
{
    public function index()
    {
        
        $buyer = collect(buyer_by_id())->pluck('b_name', 'b_id')->toArray();
        $agents = DB::table('mr_agents')->orderBy('id', 'desc')->get();
        //dd($agents);

        if (Cache::has('buyer_by_id')) {
            Cache::forget('buyer_by_id');
        }

        return view('merch/setup/buyer_agents', compact('buyer','agents'));
    }

    public function ajaxSaveAgent(Request $request){
       // dd($request->all());
       $request->validate([
        'march_agent_name' => 'required',
        'b_id' => 'required'
    ]);
    $data = array();
    $data['type'] = 'error';
    $input = $request->all();
    //dd($input);
    // check existing buyer
    $input['march_agent_name'] = $this->quoteReplaceHtmlEntry($request->march_agent_name);
    $agent = BuyerAgent::checkExistAgent($input);
//dd($agent);
    if ($agent != null) {
        $data['message'] = ' This Agent already exists';
        return response()->json($data);
    }
   // return $input;
    DB::beginTransaction();
        try {
            

            $newAgent = new BuyerAgent();
            $newAgent->agent_name = $this->quoteReplaceHtmlEntry($request->march_agent_name);
            $arr=[];
            if (is_array($request->b_id) && sizeof($request->b_id) > 0){
                foreach($request->b_id as $buyer_id) {
                    if (!empty($buyer_id)){

                        $arr[]=$buyer_id;
                    }
                    
                }
                
                $newAgent->buyer_id= implode(',',$arr);
            }

            
        
            //$newAgent->buyer_id = $str;
            //dd($newAgent->buyer_id );
            $newAgent->agent_address = $this->quoteReplaceHtmlEntry($request->march_agent_address);
            
            $newAgent->created_by = auth()->user()->id;
            $newAgent->save();
            $last_id = $newAgent->id;
            $this->logFileWrite("Agent Added", $last_id); //log entry
            $data['type'] = 'success';
            $data['message'] = "Agent successfully Added.";
            $data['url'] = url()->previous();
            DB::commit();

            if (Cache::has('agents_by_id')) {
                Cache::forget('agents_by_id');
            }

            return response()->json($data);
        } catch (\Exception $e) {
            DB::rollback();
            $bug = $e->getMessage();
            $data['message'] = $bug;
            return response()->json($data);
        }
    }

    public function edit($id)
    {

        $buyer = collect(buyer_by_id())->pluck('b_name', 'b_id')->toArray();
        $agents = DB::table('mr_agents')
                ->where('id',$id)
                ->first();
        $agent_buyer = explode(",",$agents->buyer_id);
        // dd($buyer);
        return view('merch/setup/buyer_agents_edit_drawer',compact('buyer','agents','agent_buyer'));

    }
    public function update(Request $request)
    {
        $request->validate([
            'march_agent_name' => 'required',
            'b_id' => 'required'
        ]);
        $data['type'] = 'error';
       // return $input;
        DB::beginTransaction();
        try {
            $arr=[];
            if (is_array($request->b_id) && sizeof($request->b_id) > 0){
                foreach($request->b_id as $buyer_id) {
                    if (!empty($buyer_id)){

                        $arr[]=$buyer_id;
                    }
                    
                }
                
                $buyers= implode(',',$arr);
            }

            BuyerAgent::where('id', $request->id)
            ->update([
                'agent_name'     => $request->march_agent_name,
                'buyer_id'   => $buyers,
                'agent_address'   => $request->march_agent_address,
                'updated_by'   => auth()->user()->id
            ]);

            $last_id = $request->id;
            $this->logFileWrite("Agent Added", $last_id); //log entry
            $data['type'] = 'success';
            $data['message'] = "Agent successfully Updated.";
            
            DB::commit();
            if (Cache::has('agents_by_id')) {
                Cache::forget('agents_by_id');
            }
            return response()->json($data);
        } catch (\Exception $e) {
            DB::rollback();
            $bug = $e->getMessage();
            $data['message'] = $bug;
            return response()->json($data);
        }
    }
}
