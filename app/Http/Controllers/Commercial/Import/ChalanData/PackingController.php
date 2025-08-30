<?php

namespace App\Http\Controllers\Commercial\Import\ChalanData;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\Commercial\FabricColor;
use App\Models\Commercial\ImportMaster;
use App\Models\Commercial\FabricColorRoll;

class PackingController extends Controller
{
    public function create(Request $request)
    {
        $data['type'] = 'error';
        try {
            $data['import_master'] = DB::table("mbmcomm.import_master")->where('id', $request->import_id)->first();
            $orders = DB::table('mbmcomm.import_child_pi as icp')
                ->join('cm_pi_master as pi','icp.cm_pi_master_id','pi.id')
                ->join('cm_pi_details as pid', 'pid.id', 'icp.cm_pi_details_id')
                ->join('mbmcomm.import_child as ic', 'icp.import_child_id', 'ic.id')
                ->join('mr_order_entry as o', 'icp.order_id', 'o.order_id')
                ->join('mr_style as s', 'o.mr_style_stl_id', 's.stl_id')
                ->leftJoin('mr_material_color as c','icp.clr_id','c.clr_id')
                ->where('ic.import_id', $request->import_id)
                ->select('icp.order_id','o.order_code',
                    'ic.cm_pi_master_id','pi.pi_no','icp.cm_pi_details_id as details_id','icp.clr_id','icp.qty','icp.pi_qty','s.stl_no','icp.garment_qty','icp.consumption',
                    DB::raw("CONCAT_WS('_',ic.cm_pi_master_id,icp.order_id,icp.clr_id) as order_color"),DB::raw("CONCAT_WS('_',ic.cm_pi_master_id,icp.order_id) as order_pi"),
                    DB::raw("CONCAT_WS(' | ',REPLACE(REPLACE(c.clr_name, ',', ''),'+',''),REPLACE(REPLACE(c.clr_addt_name, ',', ''),'+','')) as clr_combine_name"),
                    DB::raw("CASE WHEN pid.uom = 3 THEN 'Mtr' WHEN pid.uom = 6 THEN 'Yds' WHEN pid.uom = 11 THEN 'Kg' END as uom_name"),
                    DB::raw("CASE WHEN pid.uom = 3 THEN ROUND(pid.pi_qty * 1.09361, 2) WHEN pid.uom = 6 THEN pid.pi_qty WHEN pid.uom = 11 THEN ROUND(((pid.pi_qty * 1000)/pid.gsm) * (1/(COALESCE(pid.cw, 0) * 0.0254)) * 1.196, 2) END as pi_qty_in_yds"),
                    "pid.cw",
                    "pid.gsm",
                    DB::raw("ROUND(COALESCE(pid.cw, 0) * 0.0254, 2) as cw_mtr"),
                    DB::raw("0 as gsm_edit_mode"),
                    DB::raw("0 as cw_edit_mode"))
                ->get();
  
            $piIds = collect($orders)->pluck('cm_pi_master_id')->unique()->toArray();
            $orderIds = collect($orders)->pluck('order_id')->unique()->toArray();
            if($request->color_source == 1)
            {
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

            // $import_order_colors = collect($orders)->groupBy('order_color')->map(function($q){
            //     return collect($q)->sum('qty');
            // });
            // $pi_wise_order_color = collect([]);
            // $pi_clr_order = DB::table('cm_pi_details as pid')
            // ->leftJoin('mr_material_color as c','pid.clr_id','c.clr_id')
            // ->leftJoin('mr_order_entry as o','pid.order_id','o.order_id')
            // ->selectRaw("pid.id,pid.order_id,o.order_code,pid.clr_id,pid.pi_qty,o.order_delivery_date,CASE WHEN pid.clr_id = 0 THEN 'NO COLOR' ELSE CONCAT_WS(' | ',REPLACE(REPLACE(c.clr_name, ',', ''),'+',''),REPLACE(REPLACE(c.clr_addt_name, ',', ''),'+','')) END as clr_combine_name")
            // ->whereIn('pid.order_id',$orderIds)
            // ->whereIn('pid.pi_id',$piIds)
            // ->where('pid.mr_cat_item_mcat_id',1)
            // ->get();


            $order_store_received = DB::table('mbm_store_inventory.fabric_color_rolls')
            ->whereIn('gi_order_id',$orderIds)
            ->whereIn('gi_pi_id',$piIds)
            ->selectRaw("gi_pi_id,gi_order_id,gi_clr_id,SUM(inv_yds) as qty,CONCAT_WS('_',gi_pi_id,gi_order_id,gi_clr_id) as order_color")
            ->groupBy('gi_pi_id','gi_order_id','gi_clr_id')
            ->get()
            ->keyBy('order_color');

            // if(collect($pi_clr_order)->where('clr_id',0)->count() > 0)
            // {
            //     $pi_size_clr_order = DB::table('cm_pi_details as pid')
            //     ->leftJoin('cm_pi_size_details as cs','pid.id','cs.cm_pi_details_id')
            //     ->leftJoin('mr_material_color as c','cs.clr_id','c.clr_id')
            //     ->leftJoin('mr_order_entry as o','pid.order_id','o.order_id')
            //     ->selectRaw("pid.id,pid.order_id,o.order_code,cs.clr_id,cs.pi_qty,o.order_delivery_date,CASE WHEN cs.clr_id = 0 THEN 'NO COLOR' ELSE CONCAT_WS(' | ',REPLACE(REPLACE(c.clr_name, ',', ''),'+',''),REPLACE(REPLACE(c.clr_addt_name, ',', ''),'+','')) END as clr_combine_name")
            //     ->whereIn('pid.order_id',$orderIds)
            //     ->whereIn('pid.pi_id',$piIds)
            //     ->where('pid.mr_cat_item_mcat_id',1)
            //     ->get()->groupBy('id');

            //     if(count($pi_size_clr_order) > 0)
            //     {
            //         foreach ($pi_clr_order as $pi_order) {
            //             if($pi_order->clr_id == 0)
            //             {
            //                 if(isset($pi_size_clr_order[$pi_order->id]))
            //                 {
            //                     foreach ($pi_size_clr_order[$pi_order->id] as $size_clr) {
            //                         $pi_wise_order_color = collect($pi_wise_order_color)->merge([$size_clr]);
            //                     }
            //                 }

            //             }else{
            //                 $pi_wise_order_color = collect($pi_wise_order_color)->merge([$pi_order]);
            //             }
            //         }
            //     }
            // }else{
            //     $pi_wise_order_color = collect($pi_wise_order_color)->merge([$pi_clr_order]);
            // }

            // $data['pi_clr_order']  = collect($orders)->groupBy('clr_id')->map(function($q) use ($order_store_received){
            //     $clr = (Object)[];
            //     $clr->clr_id = $q->first()->clr_id;
            //     $clr->clr_name = $q->first()->clr_combine_name;
            //     $clr->orders = $q->map(function($o) use ($order_store_received){
            //         $o->import_qty = $o->qty;
            //         $o->received_qty = isset($order_store_received[$o->order_id.'_'.$o->clr_id]) ? $order_store_received[$o->order_id.'_'.$o->clr_id]->qty : 0;
            //         $o->remaining_qty = $o->import_qty - $o->received_qty > 0 ? ($o->import_qty - $o->received_qty) : 0;
            //         return $o;
            //     });
            //     return $clr;
            // })->values();
            $data['pi_info'] = collect($orders)->groupBy('order_color')->map(function($q){
                return $q->first();
            })->values();
            // dd($data['pi_info']);
            $data['pi_clr_order']  = collect($orders)->groupBy('clr_id')->map(function($q) use ($order_store_received){
                $clr = (Object)[];
                $clr->clr_id = $q->first()->clr_id;
                $clr->clr_name = $q->first()->clr_combine_name;
                $clr->orders = $q->groupBy('order_pi')->map(function($o) use ($order_store_received){
                    $piOrder = $o->first();
                    $order = (Object)[];
                    $order->pi_id = $piOrder->cm_pi_master_id;
                    $order->pi_no = $piOrder->pi_no;
                    $order->stl_no = $piOrder->stl_no;
                    $order->order_id = $piOrder->order_id;
                    $order->order_code = $piOrder->order_code;
                    $order->pi_qty = $piOrder->pi_qty;
                    $order->import_qty = $o->sum('qty');
                    $order->received_qty = isset($order_store_received[$piOrder->cm_pi_master_id.'_'.$piOrder->order_id.'_'.$piOrder->clr_id]) ? $order_store_received[$piOrder->cm_pi_master_id.'_'.$piOrder->order_id.'_'.$piOrder->clr_id]->qty : 0;
                    $order->remaining_qty = $order->pi_qty - $order->received_qty > 0 ? ($order->pi_qty - $order->received_qty) : 0;
                    return $order;
                });
                $clr->import_qty = collect($clr->orders)->sum('import_qty');
                $clr->received_qty = collect($clr->orders)->sum('received_qty');
                $clr->remaining_qty = collect($clr->orders)->sum('remaining_qty');
                return $clr;
            })->values();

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
                    'order_color' => isset($value['pi_colors']) ? json_encode($value['pi_colors']) : null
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
                // if(count($color_removed_rolls) > 0)
                // {
                //     FabricColorRoll::whereIn('id',$color_removed_rolls)->delete();
                // }
                // if(count($removed_colors) > 0)
                // {
                //     FabricColor::whereIn('id',$removed_colors)->delete();
                // }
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
        article_id,null as width,total_roll,order_color")
        ->where('import_master_id',$request->import_id)
        ->orderBy('id','asc')
        ->get())->map(function($q) use ($rolls){
            $q->rolls = isset($rolls[$q->id]) ?  collect($rolls[$q->id])->values()->all() : [];
            $q->pi_colors = $q->order_color ? json_decode($q->order_color) : [];
            unset($q->order_color);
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
