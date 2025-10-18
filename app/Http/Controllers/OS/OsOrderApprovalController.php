<?php

namespace App\Http\Controllers\OS;

use App\Http\Controllers\Controller;
use App\Models\Merch\MrCommonApproval;
use App\Models\OS\OsOrder;
use App\Notifications\Merch\OrderCostingApprovalNotification;
use App\User;
use DB, Cache;
use Illuminate\Http\Request;

class OsOrderApprovalController extends Controller
{
    public function list(Request $request)
    {
        $getProcess = OsOrder::getApprovalProcess();
        $data['layer'] = $getProcess->active_process ?? [];
        return view('os.orders.approval_list',$data);
    }

    public function data(Request $request)
    {
        $getUnit = DB::table('mbm_os.os_units')->pluck('unit_name', 'id');
        
        $benefitApproval = MrCommonApproval::where('approval_name', 'os_orders')->get()->groupBy('subject_id');
        $orders = DB::table('mr_common_approval as mca')
        ->leftJoin('mbm_os.os_orders as ord','mca.subject_id','=','ord.id')
        ->leftJoin("approval_process_details AS pd", "mca.process_id", "=", "pd.id")
        ->select(
            'mca.id as mca_id','pd.label_name',
            'ord.id', 'ord.mr_order_code as order_code', 'ord.mr_order_id as order_id', 'ord.cm', 'ord.order_fob', 'ord.style', 'ord.season', 'ord.product_type', 'ord.os_unit_id', 'ord.month_year', 'ord.order_qty', 'ord.odd', 'mca.subject_id as id'
        )
        ->where([['mca.status',0],['mca.approval_name','os_orders']])
        ->orderBy('mca.id','desc')
        ->get();
        
        $orderIds = collect($orders)->pluck('order_id');
        $orderCost = DB::table('mr_order_bom_other_costing')
            ->select('mr_order_entry_order_id', 'cm')
            ->whereIn('mr_order_entry_order_id', $orderIds)
            ->get()
            ->keyBy('mr_order_entry_order_id');

        $orders = collect($orders)->map(function($q) use ($getUnit,$benefitApproval, $orderCost){
            $q->unit = $getUnit[$q->os_unit_id]??'';
            
            $q->order_cm = $orderCost[$q->order_id]->cm ?? 0;
            
            if(isset($benefitApproval[$q->id])){
                $q->process = $benefitApproval[$q->id]??[];
                $processData = collect($benefitApproval[$q->id])->where('status',0)->first();
                if($processData != null){
                    $q->process_name = collect($processData)->only('permission')->values()->first();
                    $q->approval_id = collect($processData)->only('id')->values()->first();
                    $q->process_id = collect($processData)->only('process_id')->values()->first();
                }
                return $q;
            }
            return $q;
        })->all();
        // dd($benefitApproval,$orders);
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
        return view('os.orders.process_data', $data)->render();
    }

    public function changeStatus(Request $request)
    {
        if($request->ajax())
        {
            // dd($request->all());
            DB::beginTransaction();
            try {
                $msg = '';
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
                                
                                $mail_notification_data = $approval;
                                $mail_notification_data['notifiable_type'] = $getProcess->approval_name;
                                
                                $mail_notification_data['mail_subject'] = 'Os Order CM Approval Notification';
                                $mail_notification_data['mail_body'] = 'This is to inform you that GSL Order CM pending for approval process. Please kindly click the below button to complete the approval process.';
                                $notified_users = [];
                                
                                $users = User::permission($nextProcess['permission'])->get();
                                if(!$users->isEmpty())
                                {
                                    foreach ($users as $user) {
                                        array_push($notified_users,$user->id);
                                        $mail_notification_data['btn_link'] = url('os-order-cm-approval-url?email='.$user->email.'&&_token='.base64_encode('os_orders'));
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
                        OsOrder::where('id', $getProcess->subject_id)->update(['order_status' => 'Active']);
                    }
                }else{
                    OsOrder::where('id', $getProcess->subject_id)->update(['order_status' => 'Rejected']);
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
}
