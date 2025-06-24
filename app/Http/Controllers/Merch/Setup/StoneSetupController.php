<?php

namespace App\Http\Controllers\Merch\Setup;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Merch\StoneType;
use App\Models\Merch\StoneCategory;
use Validator, DB;
class StoneSetupController extends Controller{
    public function index(){
        // $data['list'] = StoneType::with('mr_stone_category')->orderBy('id', "DESC")->get();        
        // $data['category'] = StoneCategory::pluck('category_name','id')->toArray();
        // return $data;
    	return view('merch.setup.stone_setup');
    }

    public function getCategoryList(){
        $qry = StoneCategory::select('category_name', 'id')->orderBy('category_name', 'asc')->get();
        return $qry;
    }

    public function categorySave(Request $req){        
        $req = $req->params;
        $qry = $req['id'] ? StoneCategory::find($req['id']) : new StoneCategory;
        $qry->category_name = $req['category_name'];
        if($qry->save()){
            return response()->json([
                'error' => false,
                'msg' => 'Stone Category Successfully '. ($req['id'] ? 'Updated' : 'Saved')
            ]);
        }

        return response()->json([
            'error' => true,
            'msg' => 'Unable to save Stone Category'
        ]);
    }

    public function getTypeList(Request $req){
        $qry = StoneType::with(['mr_stone_category']);
        if(isset($req->mr_stone_category_id)){
            $qry = $qry->where('mr_stone_category_id', $req->mr_stone_category_id);
        }
        $qry = $qry->orderBy('stone_name', 'asc')->get();
        return $qry;
    }

    public function typeSave(Request $req){
        $req = $req->params;
        $qry = $req['id'] ? StoneType::find($req['id']) : new StoneType;
        $qry->mr_stone_category_id = $req['mr_stone_category_id'];
        $qry->stone_name = $req['stone_name'];
        $qry->process_time = $req['process_time'];
        $qry->chemical = $req['chemical'];
        $qry->consumption_rate = $req['consumption_rate'];

        if($qry->save()){
            return response()->json([
                'error' => false,
                'msg' => 'Stone Type Successfully '. ($req['id'] ? 'Updated' : 'Saved')
            ]);
        }

        return response()->json([
            'error' => true,
            'msg' => 'Unable to save Stone Type'
        ]);
    }
}