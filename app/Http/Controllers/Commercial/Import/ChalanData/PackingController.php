<?php

namespace App\Http\Controllers\Commercial\Import\ChalanData;

use App\Http\Controllers\Controller;
use App\Models\Commercial\FabricColor;
use App\Models\Commercial\FabricColorRoll;
use Illuminate\Http\Request;
use App\Models\Commercial\ImportMaster;
use DB;

class PackingController extends Controller
{
    public function create(Request $request)
    {
        $data['type'] = 'error';
        try {
            $data['import_master'] = DB::table("mbmcomm.import_master")->where('id', $request->import_id)->first();
            if($request->color_source == 1)
            {
                $orderIds = DB::table('mbmcomm.import_child_pi as icp')
                ->join('mbmcomm.import_child as ic', 'icp.import_child_id', '=', 'ic.id')
                ->where('ic.import_id', $request->import_id)
                ->select('icp.order_id')
                ->distinct()
                ->pluck('icp.order_id')
                ->toArray();


                $colors = DB::table('mr_purchase_order as po')
                ->join('mr_material_color as c','po.clr_id','c.clr_id')
                ->whereIn('po.mr_order_entry_order_id',$orderIds)
                ->select('c.clr_id',DB::raw("REPLACE(REPLACE(c.clr_name, ',', ''),'+','') as clr_name"),
                DB::raw("REPLACE(REPLACE(c.clr_addt_name, ',', ''),'+','') as clr_addt_name"),
                DB::raw("CONCAT_WS(' | ',REPLACE(REPLACE(c.clr_name, ',', ''),'+',''),REPLACE(REPLACE(c.clr_addt_name, ',', ''),'+','')) as clr_combine_name"))
                ->distinct()
                ->get()
                ->keyBy('clr_id')
                ->toArray();
                $orderMissing = array_diff($orderIds,collect($colors)->pluck('order_id')->unique()->all());
                if(count($orderMissing) > 0)
                {
                    $styleIds = DB::table('mr_order_entry')->whereIn('order_id',$orderMissing)->distinct()->pluck('mr_style_stl_id')->toArray();
                    $style_colors = DB::table('mr_style_color as sc')
                    ->join('mr_material_color as c','sc.clr_id','c.clr_id')
                    ->whereIn('sc.stl_id',$styleIds)
                    ->select('c.clr_id',DB::raw("REPLACE(REPLACE(c.clr_name, ',', ''),'+','') as clr_name"),
                    DB::raw("REPLACE(REPLACE(c.clr_addt_name, ',', ''),'+','') as clr_addt_name"),
                    DB::raw("CONCAT_WS(' | ',REPLACE(REPLACE(c.clr_name, ',', ''),'+',''),REPLACE(REPLACE(c.clr_addt_name, ',', ''),'+','')) as clr_combine_name"))
                    ->distinct()
                    ->get()
                    ->keyBy('clr_id')
                    ->toArray();
                    $colors = collect($colors)->merge($style_colors)->unique('clr_combine_name');
                }
                $data['colors'] = $colors;
            }else{
                $color_by_id = unique_material_color_by_id();
                $data['colors'] = collect($color_by_id)->filter(function($q){
                    return !empty($q->clr_name);
                })->unique('clr_name')->all();
            }

            $data['type'] = 'success';
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }

    public function package_roll_store(Request $request)
    {
        $data['status'] = 'error';
        DB::beginTransaction();
        try {

            $total_color        = count($request->colors);
            $count_color        = 0;
            $old_colors         = FabricColor::where('import_master_id',$request->import_master_id)->pluck('id')->toArray();
            $color_old_rolls    = FabricColorRoll::where('import_master_id',$request->import_master_id)->pluck('id')->toArray();
            $new_colors         = collect($request->colors)->pluck('id')->filter()->all();
            $removed_colors     = array_diff($old_colors,$new_colors);
            $user_id            = auth()->user()->id;
            $color_new_rolls    = [];
            foreach ($request->colors as $key => $value) {
                $color = FabricColor::updateOrCreate(['id' => $value['id']],[
                    'import_master_id' => $request->import_master_id,
                    'article_id' => $value['article_id'],
                    'pm_clr_id' => $value['clr_id'],
                    'pm_clr_name' => $value['clr_name'],
                    'pm_clr_addt_name' => $value['clr_addt_name'],
                    'pm_clr_code' => $key,
                    'aw_clr_id' => $value['clr_id'],
                    'aw_clr_name' => $value['clr_name'],
                    'aw_clr_addt_name' => $value['clr_addt_name'],
                    'aw_clr_code' => $key,
                    'total_roll' => count($value['rolls']),
                    'total_inv_yds' => collect($value['rolls'])->sum('inv_yds'),
                    'total_inv_mtr' => collect($value['rolls'])->sum('inv_mtr'),
                    'created_by' => $user_id,
                    'updated_by' => $user_id,
                ]);
                if($color)
                {
                    $count_color++;
                    $color_new_rolls = array_merge($color_new_rolls,  collect($value['rolls'])->pluck('id')->filter()->all());
                    foreach ($value['rolls'] as $key => $value) {
                        $roll = FabricColorRoll::updateOrCreate(['id' => $value['id']],collect($value)->except('id')->merge(['import_master_id' => $request->import_master_id,'fc_id'=>$color->id])->all());
                    }
                }
            }
            if($count_color == $total_color)
            {
                $color_removed_rolls = array_diff($color_old_rolls,$color_new_rolls);
                if(count($color_removed_rolls) > 0)
                {
                    FabricColorRoll::whereIn('id',$color_removed_rolls)->delete();
                }
                if(count($removed_colors) > 0)
                {
                    FabricColor::whereIn('id',$removed_colors)->delete();
                }
                ImportMaster::find($request->import_master_id)->update([ 'gi_type' => 1,'packing_status' => $request->type == 2 ? 1 : 2,'color_source' => $request->color_source]);
                DB::commit();
                $data['status']  = 'success';
                $data['message'] = $request->type == 2 ? 'Color rolls data drafted' : 'Color rolls data saved';
            }else{
                DB::rollback();
                $data['message'] =  $request->type == 2 ? 'Failed to draft' : 'Failed to save';
            }
        } catch (\Exception $e) {
            DB::rollback();
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }

    public function package_roll_list(Request $request)
    {
        $rolls = DB::table('mbmcomm.fabric_color_rolls')
        ->selectRaw("id, import_master_id, fc_id, sup_roll_no, cutable_width, inv_width, inv_yds, inv_mtr, lot_no")
        ->where('import_master_id',$request->import_id)
        ->orderBy('id','asc')
        ->get()->groupBy('fc_id');
        $colors = collect(DB::table('mbmcomm.fabric_colors')
        ->selectRaw("id,pm_clr_id as clr_id,pm_clr_name as clr_name,pm_clr_addt_name as clr_addt_name,CONCAT_WS(' | ',pm_clr_name,pm_clr_addt_name) as clr_combine_name,
        article_id,null as width,total_roll")
        ->where('import_master_id',$request->import_id)
        ->orderBy('id','asc')
        ->get())->map(function($q) use ($rolls){
            $q->rolls = isset($rolls[$q->id]) ?  collect($rolls[$q->id])->values()->all() : [];
            return $q;
        })->values()->all();
        return response()->json($colors);
    }

    public function supplierArticles($supplier_id)
    {
        $articles = DB::table('mr_article')->where('mr_supplier_sup_id',$supplier_id)->select('id','art_name')->get();
        return response()->json($articles);
    }

    public function backToDraft($id)
    {
        $data['status'] = 'error';
        try {
            $result = DB::table('mbmcomm.import_master')->where('id',$id)->update(['packing_status' => 1]);
            if($result)
            {
                $data['status'] = 'success';
                $data['message'] = 'Successfully back to draft stage';
            }
        } catch (\Throwable $th) {
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

}
