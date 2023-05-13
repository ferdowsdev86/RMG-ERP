<?php

namespace App\Http\Controllers\Merch\Salescontract;

use DB;
use App\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Cache;
use App\Models\Merch\MrCommonApproval;
use App\Models\Commercial\SalesContract;
use App\Models\Commercial\SalesContractAmend;
use App\Notifications\Merch\SalesContractApprovalNotification;

class SalesContractApprovalController extends Controller
{
    public function index(Request $request)
    {       
        $getProcess = SalesContractAmend::getProcess();
        $data['layer'] = $getProcess->active_process ?? [];
        return view('merch.salescontract.approval_list',$data);
    }

    public function process_data(Request $request)
    {
        // dd($request->all());
        $getBuyer = buyer_by_id();
        $saleContractApproval = MrCommonApproval::where('approval_name', 'sales_contract_amend')->get()->groupBy('subject_id', true);
        $contract_data = DB::table('mr_common_approval as mca')
        ->leftJoin('cm_sales_contract_amend as sca','mca.subject_id','=','sca.id')
        ->leftJoin('cm_sales_contract as sc','sca.cm_sales_contract_id','=','sc.id')
        ->leftJoin("approval_process_details AS pd", "mca.process_id", "=", "pd.id")
        ->select('mca.id as mca_id','pd.label_name','sca.*','sc.lc_contract_no','sc.mr_buyer_b_id','sc.id as sales_contract_id')
        ->where([['mca.status',0],['mca.approval_name','sales_contract_amend']])
        ->whereIn('sc.mr_buyer_b_id', auth()->user()->buyer_permissions())
        ->when($request->buyer != '',function($q) use($request){
            $q->where("sc.mr_buyer_b_id",$request->buyer);
        })
        ->orderBy('mca.id','desc')
        ->get();
        
        $contract_data = collect($contract_data)->map(function($q) use ($saleContractApproval,$getBuyer){
            
            if(isset($saleContractApproval[$q->id])){
                $q->process = $saleContractApproval[$q->id]??[];
                $q->b_name = isset($getBuyer[$q->mr_buyer_b_id]) ? $getBuyer[$q->mr_buyer_b_id]->b_name : '';
                $processData = collect($saleContractApproval[$q->id])->where('status',0)->first();
                if($processData != null){
                    $q->process_name = collect($processData)->only('permission')->values()->first();
                    $q->approval_id = collect($processData)->only('id')->values()->first();
                    $q->process_id = collect($processData)->only('process_id')->values()->first();
                }
                return $q;
            }
            return $q;
        })->all();



        $data['contract_data'] = $contract_data;
        $data['input'] = $request->all();
        return view('merch.salescontract.approval_process', $data)->render();
    }

    public function changeApproveStatus(Request $request)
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
                $getProcess = MrCommonApproval::with('process_details')->findOrFail($request->mca_id);
                $pendingProcess = $approvalProcess[$request->process_name];
                $getProcess->comment = $request->comment ?? '';
                $getProcess->status = $request->status;
                $getProcess->causer_id =  auth()->user()->id;
                $getProcess->updated_by = auth()->user()->id;
                $result = $getProcess->update();

                $amend = SalesContractAmend::find($getProcess->subject_id);
                $sales_id = $amend['cm_sales_contract_id'];
                $sales = SalesContract::with("mr_buyer", "mr_unit")->find($sales_id);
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
                            
                            
                            $mail_notification_data = $approval;
                            $mail_notification_data['notifiable_type'] = $getProcess->approval_name;
                            $notified_users = [];
                            $users = User::permission($nextProcess['permission'])->get();

                            if(!$users->isEmpty())
                            {
                                foreach ($users as $user) {
                                    $buyer = explode(",", $user->buyer_permissions); 
                                    if(in_array($sales['mr_buyer_b_id'], $buyer)){
                                        array_push($notified_users,$user->id);
                                        $data['btn_link'] = url('verify-order-costing-approval-url?email='.$user->email.'&&_token='.base64_encode('sales_contract_amendment'));
                                        $user->notify((new SalesContractApprovalNotification($data))->delay(now()->addSeconds(2)));
                                    }
                                }
                            }
                            
                            $approval['notified_id'] = implode(",",$notified_users);
                            MrCommonApproval::insertOrIgnore($approval);
                        }
                    }else{
                        // SalesContractAmend::where('id', $getProcess->subject_id)->update(['lock_status' => 1]);
                        $amend->update([
                            "lock_status" => 1,
                            "sent_by" => auth()->user()->id
                        ]);
                        if($amend['amend_no'] ==0){
                            $sales->update([
                                "buyer_status" => 1
                            ]);
                        }

                    }
                }else{
                    SalesContractAmend::where('id', $getProcess->subject_id)->update(['lock_status' => 3]);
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
                        $getProcess = MrCommonApproval::with('process_details')->findOrFail($data['id']);
                        $pendingProcess = $approvalProcess[$data['process_name']];
                        $getProcess->comment = $request->comment ?? '';
                        $getProcess->status = $request->status;
                        $getProcess->causer_id =  auth()->user()->id;
                        $getProcess->updated_by = auth()->user()->id;
                        $result = $getProcess->update();
                        $amend = SalesContractAmend::find($getProcess->subject_id);
                        $sales_id = $amend['cm_sales_contract_id'];
                        $sales = SalesContract::with("mr_buyer", "mr_unit")->find($sales_id);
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
                                        'status' => 0,
                                        'position' => $nextPermission,
                                        'stage_status' => $nextProcess['serial'],
                                        'permission' => $nextProcess['permission'],
                                        'created_by' => auth()->user()->id,
                                        'created_at' => date('Y-m-d H:i:s')
                                    );
                                    
                                    $mail_notification_data = $approval;
                                    $mail_notification_data['notifiable_type'] = $getProcess->approval_name;
                                    $notified_users = [];
                                    $users = User::permission($nextProcess['permission'])->get();

                                    if(!$users->isEmpty())
                                    {
                                        foreach ($users as $user) {
                                            $buyer = explode(",", $user->buyer_permissions); 
                                            if(in_array($sales['mr_buyer_b_id'], $buyer)){
                                                array_push($notified_users,$user->id);
                                                $data['btn_link'] = url('verify-order-costing-approval-url?email='.$user->email.'&&_token='.base64_encode('sales_contract_amendment'));
                                                $user->notify((new SalesContractApprovalNotification($data))->delay(now()->addSeconds(2)));
                                            }
                                        }
                                    }
                                    
                                    $approval['notified_id'] = implode(",",$notified_users);
                                    MrCommonApproval::insertOrIgnore($approval);
                                
                                }
                            }else{
                                $amend->update([
                                    "lock_status" => 1,
                                    "sent_by" => auth()->user()->id
                                ]);
                                if($amend['amend_no'] ==0){
                                    $sales->update([
                                        "buyer_status" => 1
                                    ]);
                                }
                            }
                        }else{

                            SalesContractAmend::where('id', $getProcess->subject_id)->update(['lock_status' => 3]);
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
            if(($request->email == auth()->user()->email) && (base64_decode($request->_token) == 'sales_contract_amendment'))
            {
                return redirect('merch/sales_contract/sales_contract_list');
            }else{
                return redirect('merchandising');
            }
        }else{
            $user = User::where('email',$request->email)->first();
            if($user)
            {
                if (Auth::loginUsingId($user->id)) {
                    return redirect('merch/sales_contract/sales_contract_list');
                }else{
                    return redirect('merchandising');
                }
            }else{
                return redirect('merchandising');
            }
        }
    }
}
