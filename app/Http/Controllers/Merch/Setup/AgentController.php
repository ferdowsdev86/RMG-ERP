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
        $bagents = collect($agents)->pluck('buyer_id');
//dd($bagents);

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

        if (Cache::has('buyer_by_id')) {
            Cache::forget('buyer_by_id');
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
