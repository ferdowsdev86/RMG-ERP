<?php

namespace App\Http\Controllers\Merch;

use App\Http\Controllers\Controller;
use App\Models\Merch\MrCommonApproval;
use App\Notifications\Merch\NotifyWithEmail;
use App\User;
use DB;
use Illuminate\Http\Request;

class ApprovalSectionController extends Controller
{
    public function index()
    {
        $query = MrCommonApproval::select('id', 'notified_id', 'approval_name', 'description', 'permission')
            ->where('status', 0)
            ->get();
        $getData = collect($query)->map(function($q){
            $notiEx = explode(',', $q->notified_id);
            if((auth()->user()->canany([$q->permission]) && in_array(auth()->user()->id, $notiEx)) || auth()->user()->hasRole('Super Admin')){
                return $q;
            }
        })->filter();
        $getData = collect($getData)->groupBy('approval_name', true)
            ->map(function($q, $k){
                $url = url("merch/approval-section/$k");
                if($k == 'style_costing'){
                    $url = url('merch/style/style-approval-list');
                }elseif($k == 'order_costing'){
                    $url = url('merch/order/costing-approval-list');
                }elseif($k == 'sales_contract_amend'){
                    $url = url('merch/sales_contract/sales_contract_list');
                }elseif($k == 'pi_tt_payment'){
                    $url = url('merch/proforma-invoice/tt-payment-approval-list');
                }
                $p = (object)[];
                $p->url = $url;
                $p->count = $q->count();
                return $p;
            });
        return view('merch/approval_section.index', compact('getData'));
    }

    public function typeWise($type)
    {
        $query = MrCommonApproval::with('subject')
            ->where('approval_name', $type)
            ->where('status', 0)
            ->get();
        $getData = collect($query)->map(function($q){
            $notiEx = explode(',', $q->notified_id);
            if((auth()->user()->canany([$q->permission]) && in_array(auth()->user()->id, $notiEx)) || auth()->user()->hasRole('Super Admin')){
                return $q;
            }
        })->filter();
        $getSupplier = supplier_by_id();
        $getBuyer = buyer_by_id();
        $users = User::pluck('name', 'id');
        return view('merch/approval_section.type_wise', compact('getData', 'type', 'getSupplier', 'users', 'getBuyer'));
    }

    public function process(Request $request, $type)
    {
        DB::beginTransaction();
        try {
            $query = MrCommonApproval::findOrFail($request->id);
            // dd($query);
            if($query != '' && $query->status == 0){
                $modal = $query->subject_type;
                $modalId = $query->subject_id;
                $singleData = $modal::findOrFail($modalId);
                $flag = 0;
                if($request->type == 'approval'){
                    $status = 1;
                    $getProcess = $modal::getBlockPiProcess();
                    if($getProcess != null && count($getProcess->active_process) > 0){
                        $activeProcess = collect($getProcess->active_process)->where('stage', '>', $query->position)->sortBy('stage');
                        if(count($activeProcess) > 0){
                            $flag = 1;
                            $firstStage = $activeProcess[0];
                            $approval = [
                                'process_id' => $firstStage->id,
                                'approval_name' => $type,
                                'description' => $query->description,
                                'subject_type' => $query->subject_type,
                                'subject_id' => $singleData->id,
                                'causer_type' => 'App\User',
                                'position' => $query->position+1,
                                'stage_status' => $firstStage->serial,
                                'permission' => $firstStage->permission,
                                'created_by' => auth()->user()->id,
                                'created_at' => date('Y-m-d H:i:s')
                            ];
                            
                            $buyer = $getBuyer[$singleData->mr_buyer_b_id]->b_name??'';
                            $mail_notification_data = $approval;
                            $mail_notification_data['notifiable_type'] = $type;
                            $mail_notification_data['subject'] = $buyer.$query->description.' Notification - '.$singleData->pi_no;
                            $mail_notification_data['body'] = 'This is to inform you that PI No.: <b>"'.$singleData->pi_no.'"</b> of the buyer <b>'.$buyer.'</b> is pending for approval process. Please kindly click the below button to complete the approval process.';

                            $notified_users = [];

                            // dd($mail_notification_data);

                            $users = User::permission($firstStage->permission)->get();
                            $getUser = [];
                            foreach ($users as $user) {
                                $byrPer = explode(',', $user->buyer_permissions);
                                if(array_intersect(auth()->user()->buyer_permissions(), $byrPer)){
                                    $getUser[] = $user;
                                }
                            }
                            if(count($getUser) == 0){
                                $users = User::whereIn('email', ['ferdows.alam@mbm.group'])->get();
                            }
                            if(!$users->isEmpty())
                            {
                                foreach ($users as $user) {
                                    array_push($notified_users,$user->id);
                                    $mail_notification_data['btn_link'] = url('merch/approval-section/block_pi');
                                    $user->notify((new NotifyWithEmail($mail_notification_data))->delay(now()->addSeconds(2)));
                                }
                            }
                            $approval['notified_id'] = implode(",",$notified_users);
                            MrCommonApproval::insertOrIgnore($approval);

                            Cache::forget('typewise_approval_count');
                        }
                        
                    }
                }else{
                    $status = 2;
                }
                
                $query->update(['causer_id'=>auth()->user()->id,'updated_by'=>auth()->user()->id,'comment'=>$request->comment, 'status'=>$status]);
                if($flag == 0){
                    $singleData->update(['approval'=>$status]);
                }
                $msg = 'Successfully process';
            }else{
                // no data found
                $msg = 'No Data Found!';
            }
            DB::commit();
            $data['type'] = 'success';
            $data['message'] = $msg;
            return $data;
        } catch (\Exception $e) {
            DB::rollback();
            $data['type'] = 'error';
            $data['message'] = $e->getMessage();
            return $data;
        }
    }
}
