<?php

namespace App\Http\Controllers\Merch\Orders;

use App\User;
use Illuminate\Http\Request;
use App\Models\Merch\OrderEntry;
use App\Models\Merch\Reservation;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use App\Models\Merch\MrCommonApproval;
use App\Notifications\Merch\OrderUnitApprovalNotification;

class OrderUnitApprovalController extends Controller
{
    public function index(Request $request)
    {
        $data['buyer'] = collect(buyer_by_id())->pluck('b_name', 'b_id')->toArray();
        $getProcess = OrderEntry::getProcess();
        $data['layer'] = $getProcess->active_process ?? [];
        return view('merch.orders.approval_list',$data);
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
        ->where([['mca.status',0],['mca.approval_name','order_unit']])
        ->when($request->buyer != '',function($q) use($request){
            $q->where("mo.mr_buyer_b_id",$request->buyer);
        })
        ->get();
        // dd($orders);


        $orders = collect($orders)->map(function($q) use ($getBuyer,$getBrand,$getSeason,$getUnit,$benefitApproval){

            $q->old_unit = isset($getUnit[$q->unit_id]) ? $getUnit[$q->unit_id]['hr_unit_name'] : '';            
            $q->new_unit = isset($getUnit[$q->changed_unit_id]) ? $getUnit[$q->changed_unit_id]['hr_unit_name'] : '';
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
        $data['orders'] = $orders;
        $data['input'] = $request->all();
        // dd($data['orders']);
        return view('merch.orders.approval_process_data', $data)->render();
    }

    public function changeOrderUnitApproveStatus(Request $request)
    {
        if($request->ajax())
        {
            // dd($request->all());
            DB::beginTransaction();
            try {
                $getBuyer = buyer_by_id();
                $approvalProcess = collect($request->approval_process)->keyBy('permission');
                $approvalProcessKeys = array_keys($approvalProcess->toArray());
                $getProcess = MrCommonApproval::with('process_details')->findOrFail($request->mca_id);
                $pendingProcess = $approvalProcess[$request->process_name];
                $getProcess->comment = $request->comment ?? '';
                $getProcess->status = $request->status;
                $getProcess->causer_id =  auth()->user()->id;
                $getProcess->updated_by = auth()->user()->id;
                $result = $getProcess->update();
                if($getProcess->status == 1){
                    if($getProcess->process_details->stage == 0)
                    {
                        $nextPermission = $approvalProcessKeys[array_search($request->process_name,$approvalProcessKeys)+1];
                        $nextProcess = $approvalProcess[$nextPermission];
                        if($nextProcess != null){
                            $approval = array(
                                'process_id' => $nextProcess['id'],
                                'approval_name' => $getProcess->approval_name,
                                'description' => $getProcess->description,
                                'subject_type' => $getProcess->subject_type,
                                'subject_id' => $getProcess->subject_id,
                                'causer_type' => 'App\User',
                                'status' => 0,
                                'position' => $nextPermission,
                                'stage_status' => $nextProcess['serial'],
                                'permission' => $nextProcess['permission'],
                                'created_by' => auth()->user()->id,
                                'created_at' => date('Y-m-d H:i:s')
                            );
                            MrCommonApproval::insertOrIgnore($approval);
                            $approval['notifiable_type'] = $getProcess->approval_name;
                            $getOrder = OrderEntry::with('style','unit','changed_unit')->where('order_id',$getProcess->subject_id)->first();
                            $approval['order_code'] = $getOrder->order_code;
                            $approval['from_unit'] = $getOrder->unit->hr_unit_name;
                            $approval['to_unit'] = $getOrder->changed_unit->hr_unit_name;
                            $approval['buyer'] = isset($getBuyer[$getOrder->style->mr_buyer_b_id]) ? $getBuyer[$getOrder->style->mr_buyer_b_id]->b_name : '';
                            $users = User::permission($nextProcess['permission'])->get();
                            if(!$users->isEmpty())
                            {
                                foreach ($users as $user) {
                                    $approval['btn_link'] = url('verify-order-unit-change-approval-url?email='.$user->email.'&&_token='.base64_encode('order_unit'));
                                    $user->notify((new OrderUnitApprovalNotification($approval))->delay(now()->addSeconds(2)));
                                }
                            }
                        }
                    }else{
                        $order = OrderEntry::with('style')->where('order_id', $getProcess->subject_id)->first();
                        
                        if($order->changed_unit_id)
                        {
                            $reservation = Reservation::where([
                                'hr_unit_id' => $order->changed_unit_id, 
                                'b_id' => $order->mr_buyer_b_id,
                                'res_month' => date("m",strtotime($order->order_year.'-'.$order->order_month)), 
                                'res_year' => $order->order_year
                            ])->first();
                            $order->update([
                                'unit_change_status' => 2,
                                'res_id' => $reservation ? $reservation->id : $order->res_id,
                                'unit_id' => $order->changed_unit_id,
                                'changed_unit_id'=> NULL
                            ]);
                        }
                        // dd($order);
                    }
                }else{
                    OrderEntry::where('order_id', $getProcess->subject_id)->update(['unit_change_status' => 3,'changed_unit_id'=> NULL]);
                }
                if($result)
                {
                    $output = ['status'=>'success','msg'=> 'Status changed Successfully'];
                }else{
                    $output = ['status'=>'error','msg'=>'Failed to change status!'];
                }
                Cache::forget('typewise_approval_count');
                DB::commit();
            } catch (\Throwable $th) {
                DB::rollBack();
                $output = ['status'=>'error','msg'=> $th->getMessage()];
            }

            return response()->json($output);
        }
    }

    public function processBulkApproval(Request $request)
    {
        if($request->ajax())
        {
            // dd($request->all());
            DB::beginTransaction();
            try {
                $getBuyer = buyer_by_id();
                $approvalProcess = collect($request->approval_process)->keyBy('permission');
                $approvalProcessKeys = array_keys($approvalProcess->toArray());
                $inserted = 0;
                if(!empty($request->data) && count($request->data) > 0)
                {
                    foreach ($request->data as $data)
                    {
                        $getProcess = MrCommonApproval::with('process_details')->findOrFail($data['id']);
                        $pendingProcess = $approvalProcess[$data['process_name']];
                        $getProcess->comment = $request->comment ?? '';
                        $getProcess->status = $request->status;
                        $getProcess->causer_id =  auth()->user()->id;
                        $getProcess->updated_by = auth()->user()->id;
                        $result = $getProcess->update();
                        if($getProcess->status == 1){
                            if($getProcess->process_details->stage == 0)
                            {
                                $nextPermission = $approvalProcessKeys[array_search($data['process_name'],$approvalProcessKeys)+1];

                                $nextProcess = $approvalProcess[$nextPermission];
                                if($nextProcess != null){
                                    $approval = array(
                                        'process_id' => $nextProcess['id'],
                                        'approval_name' => $getProcess->approval_name,
                                        'description' => $getProcess->description,
                                        'subject_type' => $getProcess->subject_type,
                                        'subject_id' => $getProcess->subject_id,
                                        'causer_type' => 'App\User',
                                        // 'causer_id' => auth()->user()->id,
                                        'status' => 0,
                                        'position' => $nextPermission,
                                        'stage_status' => $nextProcess['serial'],
                                        'permission' => $nextProcess['permission'],
                                        'created_by' => auth()->user()->id,
                                        'created_at' => date('Y-m-d H:i:s')
                                    );
                                    MrCommonApproval::insertOrIgnore($approval);
                                    $approval['notifiable_type'] = $getProcess->approval_name;
                                    $getOrder = OrderEntry::with('style','unit','changed_unit')->where('order_id',$getProcess->subject_id)->first();
                                    $approval['order_code'] = $getOrder->order_code;
                                    $approval['from_unit'] = $getOrder->unit->hr_unit_name;
                                    $approval['to_unit'] = $getOrder->changed_unit->hr_unit_name;
                                    $approval['buyer'] = isset($getBuyer[$getOrder->style->mr_buyer_b_id]) ? $getBuyer[$getOrder->style->mr_buyer_b_id]->b_name : '';
                                    $users = User::permission($nextProcess['permission'])->get();
                                    if(!$users->isEmpty())
                                    {
                                        foreach ($users as $user) {
                                            $approval['btn_link'] = url('verify-order-unit-change-approval-url?email='.$user->email.'&&_token='.base64_encode('order_unit'));
                                            $user->notify((new OrderUnitApprovalNotification($approval))->delay(now()->addSeconds(2)));
                                        }
                                    }
                                }
                            }else{
                                $order = OrderEntry::with('style')->where('order_id', $getProcess->subject_id)->first();
                                if($order->changed_unit_id)
                                {
                                    $reservation = Reservation::where([
                                        'hr_unit_id' => $order->changed_unit_id, 
                                        'b_id' => $order->mr_buyer_b_id,
                                        'res_month' => date("m",strtotime($order->order_year.'-'.$order->order_month)), 
                                        'res_year' => $order->order_year
                                    ])->first();
                                    $order->update([
                                        'unit_change_status' => 2,
                                        'res_id' => $reservation ? $reservation->id : $order->res_id,
                                        'unit_id' => $order->changed_unit_id,
                                        'changed_unit_id'=> NULL
                                    ]);
                                }
                            }
                        }else{
                            OrderEntry::where('order_id', $getProcess->subject_id)->update(['unit_change_status' => 3,'changed_unit_id'=> NULL]);
                        }
                        $result ? $inserted++ : '';

                    }
                }

                if($inserted > 0)
                {
                    $output = ['status'=>'success','msg'=> 'All Status changed Successfully'];
                }else{
                    $output = ['status'=>'error','msg'=>'Failed to change all status!'];
                }
                Cache::forget('typewise_approval_count');
                DB::commit();
            } catch (\Throwable $th) {
                DB::rollBack();
                $output = ['status'=>'error','msg'=> $th->getMessage()];
            }
            return response()->json($output);
        }
    }

    public function verify_approval_url(Request $request)
    {
        if(auth()->check())
        {
            if(($request->email == auth()->user()->email) && (base64_decode($request->_token) == 'order_unit'))
            {
                return redirect('merch/order/order-unit-approval-list');
            }else{
                return redirect('merchandising');
            }
        }else{
            $user = User::where('email',$request->email)->first();
            if($user)
            {
                if (Auth::loginUsingId($user->id)) {
                    return redirect('merch/order/order-unit-approval-list');
                }else{
                    return redirect('merchandising');
                }
            }else{
                return redirect('merchandising');
            }
        }
    }
}
