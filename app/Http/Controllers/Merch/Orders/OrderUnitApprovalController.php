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
use App\Notifications\Merch\PlannerNotification;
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
        ->leftJoin("approval_process_details AS pd", "mca.process_id", "=", "pd.id")
        ->select('mca.id as mca_id','pd.label_name','mo.*','ms.mr_brand_br_id as brand_id','ms.mr_season_se_id as season_id','ms.stl_year','ms.stl_no')
        ->where([['mca.status',0],['mca.approval_name','order_unit']])
        ->whereIn('mo.mr_buyer_b_id', auth()->user()->buyer_permissions())
        ->when($request->buyer != '',function($q) use($request){
            $q->where("mo.mr_buyer_b_id",$request->buyer);
        })
        ->orderBy('mca.id','desc')
        ->get();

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
                            $getOrder = OrderEntry::with('style','unit','changed_unit')->where('order_id',$getProcess->subject_id)->first();
                            $mail_notification_data['order_code'] = $getOrder->order_code;
                            $mail_notification_data['from_unit'] = $getOrder->unit->hr_unit_name;
                            $mail_notification_data['to_unit'] = $getOrder->changed_unit->hr_unit_name;
                            $mail_notification_data['buyer'] = isset($getBuyer[$getOrder->style->mr_buyer_b_id]) ? $getBuyer[$getOrder->style->mr_buyer_b_id]->b_name : '';
                            $notified_users = [];
                            $users = User::permission($nextProcess['permission'])->get();
                            if(!$users->isEmpty())
                            {
                                foreach ($users as $user) {
                                    $buyer_permissions = explode(",", $user->buyer_permissions);
                                    if(in_array($getStyle->mr_buyer_b_id,$buyer_permissions))
                                    {
                                        array_push($notified_users,$user->id);
                                        $mail_notification_data['btn_link'] = url('verify-order-unit-change-approval-url?email='.$user->email.'&&_token='.base64_encode('order_unit'));
                                        $user->notify((new OrderUnitApprovalNotification($mail_notification_data))->delay(now()->addSeconds(2)));
                                    }
                                }
                            }
                            $approval['notified_id'] = implode(",",$notified_users);
                            MrCommonApproval::insertOrIgnore($approval);
                        }
                    }else{
                        $order = OrderEntry::with('style','unit','changed_unit')->where('order_id', $getProcess->subject_id)->first();
                        // dd($order);
                        $buyer = isset($getBuyer[$order->style->mr_buyer_b_id]) ? $getBuyer[$order->style->mr_buyer_b_id]->b_name : '';
                        $planner_mail_data = [
                            'mail_subject' => 'Buyer '.$buyer.' Order Unit Changed- '.$order->order_code,
                            'mail_body' => 'This is to inform you that unit has been changed from <b>'.$order->unit->hr_unit_name.'</b> to <b>'.$order->changed_unit->hr_unit_name.'</b> for the Order No. <b>"'.$order->order_code.'"</b> of buyer <b>'.$buyer.'</b> '
                        ];

                        
                        if($order->changed_unit_id)
                        {
                            $reservation = Reservation::where([
                                'hr_unit_id' => $order->changed_unit_id, 
                                'b_id' => $order->mr_buyer_b_id,
                                'res_month' => date("m",strtotime($order->order_year.'-'.$order->order_month)), 
                                'res_year' => $order->order_year,
                                'prd_type_id' => $order->style->prd_type_id
                            ])->first();
                            $order->update([
                                'unit_change_status' => 2,
                                'res_id' => $reservation ? $reservation->id : $order->res_id,
                                'unit_id' => $order->changed_unit_id,
                                'changed_unit_id'=> NULL
                            ]);
                        }
                        
                        $planning_users = User::whereIn('email',['noor.plan@aql-bd.com','sium@cuttingedgebd.com'])->get();
                        // $planning_users = User::whereIn('email',['mohammadarman.iiuc.cse@gmail.com','arman.ctgbd1394@gmail.com'])->get();
                        foreach ($planning_users as $user) {
                            $user->notify((new PlannerNotification($planner_mail_data))->delay(now()->addSeconds(2)));
                        }
                        // dd($order);
                    }
                }else{
                    OrderEntry::where('order_id', $getProcess->subject_id)->update(['unit_change_status' => 3,'changed_unit_id'=> NULL]);
                    $msg = 'Rejectes Successfully';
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
                                    $getOrder = OrderEntry::with('style','unit','changed_unit')->where('order_id',$getProcess->subject_id)->first();
                                    $mail_notification_data['order_code'] = $getOrder->order_code;
                                    $mail_notification_data['from_unit'] = $getOrder->unit->hr_unit_name;
                                    $mail_notification_data['to_unit'] = $getOrder->changed_unit->hr_unit_name;
                                    $mail_notification_data['buyer'] = isset($getBuyer[$getOrder->style->mr_buyer_b_id]) ? $getBuyer[$getOrder->style->mr_buyer_b_id]->b_name : '';
                                    $notified_users = [];
                                    $users = User::permission($nextProcess['permission'])->get();
                                    if(!$users->isEmpty())
                                    {
                                        foreach ($users as $user) {
                                            $buyer_permissions = explode(",", $user->buyer_permissions);
                                            if(in_array($getStyle->mr_buyer_b_id,$buyer_permissions))
                                            {
                                                array_push($notified_users,$user->id);
                                                $mail_notification_data['btn_link'] = url('verify-order-unit-change-approval-url?email='.$user->email.'&&_token='.base64_encode('order_unit'));
                                                $user->notify((new OrderUnitApprovalNotification($mail_notification_data))->delay(now()->addSeconds(2)));
                                            }
                                        }
                                    }
                                    $approval['notified_id'] = implode(",",$notified_users);
                                    MrCommonApproval::insertOrIgnore($approval);
                                }
                            }else{
                                $order = OrderEntry::with('style')->where('order_id', $getProcess->subject_id)->first();
                                if($order->changed_unit_id)
                                {
                                    $reservation = Reservation::where([
                                        'hr_unit_id' => $order->changed_unit_id, 
                                        'b_id' => $order->mr_buyer_b_id,
                                        'res_month' => date("m",strtotime($order->order_year.'-'.$order->order_month)), 
                                        'res_year' => $order->order_year,
                                        'prd_type_id' => $order->style->prd_type_id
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

    public function order_details(int $mca_id)
    {
        
        try {
            $approve_data = MrCommonApproval::find($mca_id);
            $id = $approve_data->subject_id;
            $order = OrderEntry::orderInfoWithStyle($id);
            $pagesize = '';


            // bom and costing information;
            $poBomNCosting = DB::table("mr_order_bom_costing_booking")
                ->where('order_id', $id)
                ->get();
            $materialCategory = collect(item_category_by_id());
            $catItem = collect(item_by_id());
            $supplier = collect(supplier_by_id());
            $article = collect(article_by_id());
            $materialColor = collect(material_color_by_id());

            if ($poBomNCosting != null) {
                $poBomNCosting = $poBomNCosting->map(function ($item) use ($materialCategory, $catItem, $supplier, $article, $materialColor) {
                    $q = collect($item)->toArray();
                    $q['mcat_id'] = $materialCategory[$q['mr_material_category_mcat_id']]->mcat_id ?? '0';
                    $q['mcat_name'] = $materialCategory[$q['mr_material_category_mcat_id']]->mcat_name ?? '';

                    $q['item_name'] = $catItem[$q['mr_cat_item_id']]->item_name ?? '';
                    $q['item_code'] = $catItem[$q['mr_cat_item_id']]->item_code ?? '';
                    $q['dependent_on'] = $catItem[$q['mr_cat_item_id']]->dependent_on ?? '';
                    $q['mr_material_sub_cat_id'] = $catItem[$q['mr_cat_item_id']]->mr_material_sub_cat_id ?? '';
                    $q['description'] = $catItem[$q['mr_cat_item_id']]->description ?? '';
                    $q['tab_index'] = $catItem[$q['mr_cat_item_id']]->tab_index ?? '';

                    $q['sup_id'] = $supplier[$q['mr_supplier_sup_id']]->sup_id ?? '';
                    $q['cnt_id'] = $supplier[$q['mr_supplier_sup_id']]->cnt_id ?? '';
                    $q['sup_name'] = $supplier[$q['mr_supplier_sup_id']]->sup_name ?? '';
                    $q['sup_address'] = $supplier[$q['mr_supplier_sup_id']]->sup_address ?? '';
                    $q['sup_type'] = $supplier[$q['mr_supplier_sup_id']]->sup_type ?? '';
                    $q['status'] = $supplier[$q['mr_supplier_sup_id']]->status ?? '';
                    $q['unit_id'] = $supplier[$q['mr_supplier_sup_id']]->unit_id ?? '';

                    $q['art_name'] = $article[$q['mr_article_id']]->art_name ?? '';
                    $q['composition'] = $article[$q['mr_article_id']]->composition ?? '';
                    $q['construction'] = $article[$q['mr_article_id']]->construction ?? '';

                    $q['clr_name'] = $materialColor[$q['clr_id']]->clr_name ?? '';
                    $q['clr_code'] = $materialColor[$q['clr_id']]->clr_code ?? '';
                    $q['clr_description'] = $materialColor[$q['clr_id']]->clr_description ?? '';





                    return $q;
                });
            }


            $poCatMcatFabs = $poBomNCosting->where('mr_material_category_mcat_id', 1);
            $poCatMcatSwings = $poBomNCosting->where('mr_material_category_mcat_id', 2);
            $poCatMcatFinishing = $poBomNCosting->where('mr_material_category_mcat_id', 3);

            $special_operations = DB::table("mr_order_operation_n_cost AS oc")
                ->leftJoin("mr_operation AS o", "oc.mr_operation_opr_id", "=", "o.opr_id")
                ->where("oc.mr_order_entry_order_id", $id)
                ->where("oc.opr_type", 2)
                ->get();

            $other_cost =  DB::table("mr_order_bom_other_costing")
                ->where('mr_order_entry_order_id', $id)
                ->first();

            return view('merch.order.show', compact(
                'order',
                'pagesize',

                'poCatMcatFabs',
                'poCatMcatSwings',
                'poCatMcatFinishing',
                'special_operations',
                'other_cost'
            ));
        } catch (\Exception $e) {

            $data['type'] = 'error';
            $data['message'] = $e->getMessage();
            return 'error';
        }

    }
}
