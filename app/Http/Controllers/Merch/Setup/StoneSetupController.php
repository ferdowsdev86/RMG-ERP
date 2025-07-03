<?php

namespace App\Http\Controllers\Merch\Setup;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Merch\StoneType;
use App\Models\Merch\StoneCategory;
use App\Models\Merch\McatItem;
use App\Models\Merch\MrMaterialSubCategory;
use App\Models\Merch\MainCategory;
use Validator, DB;
class StoneSetupController extends Controller{
    public function index(){
    	return view('merch.setup.stone_setup');
    }

    public function getCategoryList(){
        $qry = MrMaterialSubCategory::where('mcat_id', 6)->select('msubcat_name as category_name', 'msubcat_id')->get();
        return $qry;
    }

    public function categorySave(Request $req){        
        $req = $req->params;
        // dd($req);
        if($req['id']){
            $qry = MrMaterialSubCategory::where('msubcat_id', $req['id'])->update([
                'msubcat_name' => $req['category_name'],
                'mcat_id' => 6
            ]);
        } else {
            $qry = MrMaterialSubCategory::insert([
                'msubcat_name' => $req['category_name'],
                'mcat_id' => 6
            ]);
        }
        if($qry){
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
        $qry = McatItem::with(['mr_material_sub_category']);
        if(isset($req->msubcat_id)){
            $qry = $qry->where('mr_material_sub_cat_id', $req->msubcat_id);
        }
        $qry = $qry->orderBy('item_name', 'asc')->where('mcat_id', 6)->get();
        return $qry;
    }

    public function typeSave(Request $req){
        $req = $req->params;
        // dd($req);
        $qry = $req['id'] ? McatItem::find($req['id']) : new McatItem;
        $qry->mr_material_sub_cat_id = $req['msubcat_id'];
        $qry->mcat_id = 6;
        $qry->item_name = $req['item_name'];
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