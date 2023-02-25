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
        
        $buyer = DB::table('mr_buyer')->get()->pluck('b_name', 'b_id')->toArray();

        $mr_buyer_agent = DB::table('mr_buyer_agent')->get();
        $agents = DB::table('mr_agents as a')        
        ->get();

        $agents = collect($agents)->map(function($q) use($mr_buyer_agent,$buyer){
            
            $buyers = collect($mr_buyer_agent)->where('agent_id',$q->id)->map(function($p) use($buyer){
                
                $p->b_name = $buyer[$p->buyer_id];
                return $p;
            })->pluck('b_name')->toArray();

            $q->buyer_name = implode(",",$buyers);

            return $q;
        });

        
        return view('merch.setup.buyer_agents', compact('buyer','agents'));
    }

    public function ajaxSaveAgent(Request $request){
  
       $request->validate([
        'march_agent_name' => 'required',
        'b_id' => 'required'
        ]);
    $data = array();
    $data['type'] = 'error';
    $input = $request->all();
   
    $input['march_agent_name'] = $this->quoteReplaceHtmlEntry($request->march_agent_name);
    $agent = BuyerAgent::checkExistAgent($input);
    if ($agent != null) {
        $data['message'] = ' This Agent already exists';
        return response()->json($data);
    }
   // return $input;
    DB::beginTransaction();
        try {
            

            $newAgent = new BuyerAgent();
            $newAgent->agent_name = $this->quoteReplaceHtmlEntry($request->march_agent_name);
            $newAgent->agent_address = $this->quoteReplaceHtmlEntry($request->march_agent_address);
            
            $newAgent->created_by = auth()->user()->id;
            $newAgent->save();

            $last_id = $newAgent->id;

            if (sizeof($request->b_id) > 0){
                for($i = 0; $i < sizeof($request->b_id) ; $i++){
                    DB::table('mr_buyer_agent')->insert([
                        'agent_id' => $last_id,
                        'buyer_id' => $request->b_id[$i],
                        'created_by' => auth()->user()->id,
                    ]);
                }
            }
            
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
        $buyer = DB::table('mr_buyer')->get()->pluck('b_name', 'b_id')->toArray();
        $agents = DB::table('mr_agents')
                ->where('id',$id)
                ->first();

        $agent_buyer = DB::table('mr_buyer_agent')

        ->where('agent_id',$id)
        ->get()->pluck('buyer_id');

        return view('merch.setup.buyer_agents_edit_drawer',compact('buyer','agents','agent_buyer'));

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

            BuyerAgent::where('id', $request->id)
            ->update([
                'agent_name'     => $request->march_agent_name,
                'agent_address'   => $request->march_agent_address,
                'updated_by'   => auth()->user()->id
            ]);

            $last_id = $request->id;

            $buyer_ids = DB::table('mr_buyer_agent')->where('agent_id',$request->id)->get()->pluck('buyer_id','id');
            $deleted_id = array_diff(
                $buyer_ids->toArray(),
                $request->b_id
            );
            $deleted_id_keys = collect($deleted_id)->keys();

            if(sizeof($deleted_id_keys) >0){
                for($i = 0; $i<sizeof($deleted_id_keys);$i++){
                    DB::table('mr_buyer_agent')->where('id',$deleted_id_keys[$i])->delete();
                }
            }

            if(sizeof($request->b_id) >0){
                for($i = 0; $i<sizeof($request->b_id);$i++){
                    DB::table('mr_buyer_agent')
                    ->updateOrInsert(
                        [
                            'agent_id' => $request->id,
                            'buyer_id' => $request->b_id[$i]
                        ],
                        [
                            'agent_id' => $request->id, 
                            'buyer_id' => $request->b_id[$i],
                            'created_by' => auth()->user()->id
                        ]
                    );
                }
            }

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
