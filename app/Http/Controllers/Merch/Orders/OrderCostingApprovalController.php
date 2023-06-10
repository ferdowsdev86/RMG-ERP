<?php

namespace App\Http\Controllers\Merch\Orders;

use App\User;
use Illuminate\Http\Request;
use App\Models\Merch\OrderEntry;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use App\Models\Merch\MrCommonApproval;
use App\Notifications\Merch\OrderCostingApprovalNotification;

class OrderCostingApprovalController extends Controller
{

    public function index(Request $request)
    {
        $data['buyer'] = collect(buyer_by_id())->pluck('b_name', 'b_id')->toArray();
        $getProcess = OrderEntry::getCostingProcess();
        $data['layer'] = $getProcess->active_process ?? [];
        return view('merch.orders.costing_approval_list',$data);
    }

    public function process_data(Request $request)
    {
        $getBuyer = buyer_by_id();
        $getUnit = unit_by_id();
        $getSeason = season_by_id();
        $getBrand = brand_by_id();

        $benefitApproval = MrCommonApproval::where('approval_name', 'order_costing')->get()->groupBy('subject_id');
        $orders = DB::table('mr_common_approval as mca')
        ->leftJoin('mr_order_entry as mo','mca.subject_id','=','mo.order_id')
        ->leftJoin("mr_style AS ms", "mo.mr_style_stl_id", "=", "ms.stl_id")
        ->leftJoin("approval_process_details AS pd", "mca.process_id", "=", "pd.id")
        ->select('mca.id as mca_id','pd.label_name','mo.*','ms.mr_brand_br_id as brand_id','ms.mr_season_se_id as season_id','ms.stl_year','ms.stl_no')
        ->where([['mca.status',0],['mca.approval_name','order_costing']])
        // ->whereIn('ms.mr_team_id', login_user_team())
        ->when($request->buyer != '',function($q) use($request){
            $q->where("mo.mr_buyer_b_id",$request->buyer);
        })
        ->orderBy('mca.id','desc')
        ->get();
        $orderIds = collect($orders)->pluck('order_id');
        $orderFOB = DB::table('mr_order_bom_other_costing')
            ->whereIn('mr_order_entry_order_id', $orderIds)
            ->pluck('agent_fob', 'mr_order_entry_order_id');

        $orders = collect($orders)->map(function($q) use ($getBuyer,$getBrand,$getSeason,$getUnit,$benefitApproval,$orderFOB){
            $q->unit = isset($getUnit[$q->unit_id]) ? $getUnit[$q->unit_id]['hr_unit_name'] : '';
            $q->b_name = isset($getBuyer[$q->mr_buyer_b_id]) ? $getBuyer[$q->mr_buyer_b_id]->b_name : '';
            $q->br_name = isset($getBrand[$q->brand_id]) ?  $getBrand[$q->brand_id]->br_name : '';
            $q->se_name = isset($getSeason[$q->season_id]) ?  $getSeason[$q->season_id]->se_name . '-' . $q->stl_year : '';
            $q->fob = $orderFOB[$q->order_id] ?? 0;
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
        // dd($data['styles']);
        return view('merch.orders.costing_process_data', $data)->render();
    }

    public function changeOrderCostingApproveStatus(Request $request)
    {
        if($request->ajax())
        {
            // dd($request->all());
            DB::beginTransaction();
            try {
                $msg = '';
                $getBuyer = buyer_by_id();
                $approvalProcess = collect($request->approval_process)->keyBy('permission');
                $approvalProcessKeys = array_keys($approvalProcess->toArray());
                $getProcess = MrCommonApproval::with('process_details', 'subject')->findOrFail($request->mca_id);
                $pendingProcess = $approvalProcess[$request->process_name];
                $getProcess->comment = $request->comment ?? '';
                $getProcess->status = $request->status;
                $getProcess->causer_id =  auth()->user()->id;
                $getProcess->updated_by = auth()->user()->id;
                $result = $getProcess->update();
                if($getProcess->status == 1){
                    $finalFlag = 0;
                    if(!isset($approvalProcessKeys[array_search($request->process_name,$approvalProcessKeys)+1])){
                        $finalFlag = 1;
                    }
                    if($finalFlag == 0){
                        $nextPermission = $approvalProcessKeys[array_search($request->process_name,$approvalProcessKeys)+1];
                        $nextProcess = $approvalProcess[$nextPermission];
<<<<<<< HEAD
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
                            $getOrder = OrderEntry::with('style')->where('order_id',$getProcess->subject_id)->first();
                            $buyer = isset($getBuyer[$getOrder->mr_buyer_b_id]) ? $getBuyer[$getOrder->mr_buyer_b_id]->b_name : '';
                            $mail_notification_data = $approval;
                            $mail_notification_data['notifiable_type'] = $getProcess->approval_name;
                            $mail_notification_data['mail_subject'] = 'Buyer '.$buyer.' Order Costing Approval Notification - '.$getOrder->order_code;
                            $mail_notification_data['mail_body'] = 'This is to inform you that Order No.: <b>"'.$getOrder->order_code.'"</b> of the buyer <b>'.$buyer.'</b> is
                            pending for approval process. Please kindly click the below button to complete the approval process.';
                            $notified_users = [];
                            $users = User::permission($nextProcess['permission'])->whereHas('user_team',function($q) use ($getOrder){
                                $q->where('mr_team_id',$getOrder->style->mr_team_id);
                            })->get();
                            if(!$users->isEmpty())
                            {
                                foreach ($users as $user) {
                                        array_push($notified_users,$user->id);
                                        $mail_notification_data['btn_link'] = url('verify-order-costing-approval-url?email='.$user->email.'&&_token='.base64_encode('order_costing'));
                                        $user->notify((new OrderCostingApprovalNotification($mail_notification_data))->delay(now()->addSeconds(2)));

                                }
=======
                        $cpmFlag = 0;
                        $ordId = $getProcess->subject_id;
                        $stlId = $getProcess->subject['mr_style_stl_id'];
                        $smv = DB::table('mr_style')
                            ->where('stl_id', $stlId)
                            ->pluck('stl_smv')
                            ->first()??0;
                        $ordCm = DB::table('mr_order_bom_other_costing')
                            ->where('mr_order_entry_order_id', $ordId)
                            ->pluck('cm')
                            ->first()??0;
                        if($ordCm > 0 && $smv > 0){
                            $cpm = $ordCm/$smv;
                            if($cpm <= .04){
                                $cpmFlag = 1;
>>>>>>> 74fa66cdcb74f8172bfe63af988ded5bea0b4a09
                            }
                        }else{
                            $cpmFlag = 1;
                        }
                        if($getProcess->process_details->stage == 1 && $nextProcess != null && $cpmFlag == 1){
                            $getProcess->process_details->stage = 0;
                        }

                        if($getProcess->process_details->stage == 0)
                        {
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
                                $getOrder = OrderEntry::with('style')->where('order_id',$getProcess->subject_id)->first();
                                $buyer = isset($getBuyer[$getOrder->mr_buyer_b_id]) ? $getBuyer[$getOrder->mr_buyer_b_id]->b_name : '';
                                $mail_notification_data = $approval;
                                $mail_notification_data['notifiable_type'] = $getProcess->approval_name;
                                $mail_notification_data['mail_subject'] = 'Buyer '.$buyer.' Order Costing Approval Notification - '.$getOrder->order_code;
                                $mail_notification_data['mail_body'] = 'This is to inform you that Order No.: <b>"'.$getOrder->order_code.'"</b> of the buyer <b>'.$buyer.'</b> is
                                pending for approval process. Please kindly click the below button to complete the approval process.';
                                $notified_users = [];
                                $users = User::permission($nextProcess['permission'])->whereHas('user_team',function($q) use ($getOrder){
                                    $q->where('mr_team_id',$getOrder->style->mr_team_id);
                                })->get();
                                if(!$users->isEmpty())
                                {
                                    foreach ($users as $user) {
                                            array_push($notified_users,$user->id);
                                            $mail_notification_data['btn_link'] = url('verify-order-costing-approval-url?email='.$user->email.'&&_token='.base64_encode('order_costing'));
                                            $user->notify((new OrderCostingApprovalNotification($mail_notification_data))->delay(now()->addSeconds(2)));
                                        
                                    }
                                }
                                $approval['notified_id'] = implode(",",$notified_users);
                                MrCommonApproval::insertOrIgnore($approval);
                            }else{
                                $finalFlag = 1;
                            }
                        }else{
                            $finalFlag = 1;
                        }
                    }
                    if($finalFlag == 1){
                        OrderEntry::where('order_id', $getProcess->subject_id)->update(['costing_status' => 1]);
                    }
                }else{
                    OrderEntry::where('order_id', $getProcess->subject_id)->update(['costing_status' => 3]);
                    $msg = 'Rejected Successfully';
                }
                if($result)
                {
                    $output = ['status'=>'success','msg'=> $msg ? $msg : 'Approved Successfully'];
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
                $msg = '';
                $getBuyer = buyer_by_id();
                $approvalProcess = collect($request->approval_process)->keyBy('permission');
                $approvalProcessKeys = array_keys($approvalProcess->toArray());
                $inserted = 0;
                if(!empty($request->data) && count($request->data) > 0)
                {
                    foreach ($request->data as $data)
                    {
                        $getProcess = MrCommonApproval::with('process_details', 'subject')->findOrFail($data['id']);
                        $pendingProcess = $approvalProcess[$data['process_name']];
                        $getProcess->comment = $request->comment ?? '';
                        $getProcess->status = $request->status;
                        $getProcess->causer_id =  auth()->user()->id;
                        $getProcess->updated_by = auth()->user()->id;
                        $result = $getProcess->update();
                        if($getProcess->status == 1){
                            $finalFlag = 0;
                            if(!isset($approvalProcessKeys[array_search($data['process_name'],$approvalProcessKeys)+1])){
                                $finalFlag = 1;
                            }
                            if($finalFlag == 0){
                                $nextPermission = $approvalProcessKeys[array_search($data['process_name'],$approvalProcessKeys)+1];
                                $nextProcess = $approvalProcess[$nextPermission];
<<<<<<< HEAD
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
                                    $getOrder = OrderEntry::with('style')->where('order_id',$getProcess->subject_id)->first();
                                    $buyer = isset($getBuyer[$getOrder->mr_buyer_b_id]) ? $getBuyer[$getOrder->mr_buyer_b_id]->b_name : '';
                                    $mail_notification_data = $approval;
                                    $mail_notification_data['notifiable_type'] = $getProcess->approval_name;
                                    $mail_notification_data['mail_subject'] = 'Buyer '.$buyer.' Order Costing Approval Notification - '.$getOrder->order_code;
                                    $mail_notification_data['mail_body'] = 'This is to inform you that Order No.: <b>"'.$getOrder->order_code.'"</b> of the buyer <b>'.$buyer.'</b> is
                                    pending for approval process. Please kindly click the below button to complete the approval process.';
                                    $notified_users = [];
                                    $users = User::permission($nextProcess['permission'])->whereHas('user_team',function($q) use ($getOrder){
                                        $q->where('mr_team_id',$getOrder->style->mr_team_id);
                                    })->get();
                                    if(!$users->isEmpty())
                                    {
                                        foreach ($users as $user) {
                                                array_push($notified_users,$user->id);
                                                $mail_notification_data['btn_link'] = url('verify-order-costing-approval-url?email='.$user->email.'&&_token='.base64_encode('order_costing'));
                                                $user->notify((new OrderCostingApprovalNotification($mail_notification_data))->delay(now()->addSeconds(2)));

                                        }
=======
                                $cpmFlag = 0;
                                $ordId = $getProcess->subject_id;
                                $stlId = $getProcess->subject['mr_style_stl_id'];
                                $smv = DB::table('mr_style')
                                    ->where('stl_id', $stlId)
                                    ->pluck('stl_smv')
                                    ->first()??0;
                                $ordCm = DB::table('mr_order_bom_other_costing')
                                    ->where('mr_order_entry_order_id', $ordId)
                                    ->pluck('cm')
                                    ->first()??0;
                                if($ordCm > 0 && $smv > 0){
                                    $cpm = $ordCm/$smv;
                                    if($cpm <= .04){
                                        $cpmFlag = 1;
>>>>>>> 74fa66cdcb74f8172bfe63af988ded5bea0b4a09
                                    }
                                }else{
                                    $cpmFlag = 1;
                                }
                                if($getProcess->process_details->stage == 1 && $nextProcess != null && $cpmFlag == 1){
                                    $getProcess->process_details->stage = 0;
                                }
                                if($getProcess->process_details->stage == 0)
                                {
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
                                        $getOrder = OrderEntry::with('style')->where('order_id',$getProcess->subject_id)->first();
                                        $buyer = isset($getBuyer[$getOrder->mr_buyer_b_id]) ? $getBuyer[$getOrder->mr_buyer_b_id]->b_name : '';
                                        $mail_notification_data = $approval;
                                        $mail_notification_data['notifiable_type'] = $getProcess->approval_name;
                                        $mail_notification_data['mail_subject'] = 'Buyer '.$buyer.' Order Costing Approval Notification - '.$getOrder->order_code;
                                        $mail_notification_data['mail_body'] = 'This is to inform you that Order No.: <b>"'.$getOrder->order_code.'"</b> of the buyer <b>'.$buyer.'</b> is
                                        pending for approval process. Please kindly click the below button to complete the approval process.';
                                        $notified_users = [];
                                        $users = User::permission($nextProcess['permission'])->whereHas('user_team',function($q) use ($getOrder){
                                            $q->where('mr_team_id',$getOrder->style->mr_team_id);
                                        })->get();
                                        if(!$users->isEmpty())
                                        {
                                            foreach ($users as $user) {
                                                    array_push($notified_users,$user->id);
                                                    $mail_notification_data['btn_link'] = url('verify-order-costing-approval-url?email='.$user->email.'&&_token='.base64_encode('order_costing'));
                                                    $user->notify((new OrderCostingApprovalNotification($mail_notification_data))->delay(now()->addSeconds(2)));
                                                
                                            }
                                        }
                                        $approval['notified_id'] = implode(",",$notified_users);
                                        MrCommonApproval::insertOrIgnore($approval);
                                    }else{
                                        $finalFlag = 1;
                                    }
                                }else{
                                    $finalFlag = 1;
                                }
                            }
                            if($finalFlag == 1){
                                OrderEntry::where('order_id', $getProcess->subject_id)->update(['costing_status' => 1]);
                            }
                        }else{
                            OrderEntry::where('order_id', $getProcess->subject_id)->update(['costing_status' => 3]);
                            $msg = 'All Selected Rejected Successfully';
                        }
                        $result ? $inserted++ : '';

                    }
                }

                if($inserted > 0)
                {
                    $output = ['status'=>'success','msg'=> $msg ? $msg : 'All Selected Approved Successfully'];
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
            if(($request->email == auth()->user()->email) && (base64_decode($request->_token) == 'order_costing'))
            {
                return redirect('merch/order/costing-approval-list');
            }else{
                return redirect('merchandising');
            }
        }else{
            $user = User::where('email',$request->email)->first();
            if($user)
            {
                if (Auth::loginUsingId($user->id)) {
                    return redirect('merch/order/costing-approval-list');
                }else{
                    return redirect('merchandising');
                }
            }else{
                return redirect('merchandising');
            }
        }
    }

}
