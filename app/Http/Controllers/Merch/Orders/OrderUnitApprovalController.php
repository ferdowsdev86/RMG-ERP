<?php

namespace App\Http\Controllers\Merch\Orders;

use Illuminate\Http\Request;
use App\Models\Merch\OrderEntry;
use App\Http\Controllers\Controller;

class OrderUnitApprovalController extends Controller
{
    public function index(Request $request)
    {
        $data['buyer'] = collect(buyer_by_id())->pluck('b_name', 'b_id')->toArray();
        $getProcess = OrderEntry::getProcess();
        $data['layer'] = $getProcess->active_process ?? [];
        return view('merch.style.approval_list',$data);
    }

    public function process_data(Request $request)
    {
        // dd($request->all());
        $getBuyer = buyer_by_id();
        $getUnit = unit_by_id();
        $getSeason = season_by_id();
        $getBrand = brand_by_id();

        $benefitApproval = MrCommonApproval::where('approval_name', 'order_unit')->get()->groupBy('subject_id', true);
        // dd($benefitApproval);
        $orders = DB::table('mr_common_approval as mca')
        ->leftJoin('mr_order_entry as mo','mca.subject_id','=','mo.order_id')
        ->leftJoin("mr_style AS ms", "mo.mr_style_stl_id", "=", "ms.stl_id")
        ->select('mca.id as mca_id','mo.*','ms.mr_brand_br_id as brand_id','ms.mr_season_se_id as season_id','ms.stl_year','ms.stl_no')
        ->where('mca.status',0)
        ->when($request->buyer != '',function($q) use($request){
            $q->where("mo.mr_buyer_b_id",$request->buyer);
        })
        ->get();
        dd($orders);


        $orders = collect($orders)->map(function($q) use ($getBuyer,$getBrand,$getProductType,$getSeason,$styleFOB,$getAgents,$benefitApproval){

            $q->b_name = isset($getBuyer[$q->mr_buyer_b_id]) ? $getBuyer[$q->mr_buyer_b_id]->b_name : '';
            $q->br_name = isset($getBrand[$q->brand_id]) ?  $getBrand[$q->brand_id]->br_name : '';
            $q->se_name = isset($getSeason[$q->season_id]) ?  $getSeason[$q->season_id]->se_name . '-' . $q->stl_year : '';
            if(isset($benefitApproval[$q->order_id])){
                $q->process = $benefitApproval[$q->order_id]??[];
                $processData = collect($benefitApproval[$q->order_id])->where('status',0)->first();
                if($processData != null){
                    $q->process_name = collect($processData)->only('permission')->values()->first();
                    $q->approval_id = collect($processData)->only('id')->values()->first();
                    $q->process_id = collect($processData)->only('process_id')->values()->first();
                }
                return $q;
            }
            return $q;
        })->all();
        $orders = collect($orders)->map(function($q){
            if(count($q->process) > 0){
                foreach($q->process as $pp){
                    if(auth()->user()->canany([$pp->permission]) && $pp->status == 0){
                        return json_decode(json_encode((object) $q), FALSE);
                    }
                }
            }
            return null;
        });
        $orders = array_filter($orders->toArray());
        $data['styles'] = $orders;
        $data['input'] = $request->all();
        // dd($data['styles']);
        return view('merch.orders.approval_process_data', $data)->render();
    }
}
