<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB, Cache;
use App\Models\Hr\Leave;
use App\Models\Hr\LeaveApproval;
use App\Models\Merch\MrCommonApproval;
use App\Models\Merch\OrderEntry;
use App\Models\Commercial\CmPiMaster;
use App\Models\Merch\OrderBomOtherCosting;
use App\Models\Merch\OrderOperationNCost;
use App\Models\Merch\OrderBomCostingBooking;
use App\Notifications\Hr\LeaveApprovalNotification;
use App\User;

class ApprovalController extends Controller
{
    public function orderCosting($approval_id)
    {
        $order_data = DB::table('mr_order_entry as o')
            ->select('o.order_id', 'o.order_code', 'o.order_qty', 'b.b_shortname', 's.stl_no', 's.stl_smv', 'u.hr_unit_short_name', 'o.order_delivery_date')
            ->join('mr_buyer as b', 'b.b_id', 'o.mr_buyer_b_id')
            ->join('mr_style as s', 's.stl_id', 'o.mr_style_stl_id')
            ->join('hr_unit as u', 'u.hr_unit_id', 'o.unit_id')
            ->where('order_id', $approval_id)
            ->first();

        $mca = DB::table('mr_common_approval')
            ->select('id', 'permission')
            ->where('subject_id', $approval_id)
            ->first();
        
        $order_data->subject_id = $mca->id;
        $order_data->permission = $mca->permission;    

        $orderQty = $order_data->order_qty ?? 0;

        try {
            $id = $approval_id;
            $getSupplier = supplier_by_id();
            $getArticle = article_by_id();
            $getUom = uom_by_id();
            $getColor = material_color_by_id();
            if ($id != null) {
                $items = item_by_id();
                $getOrderCosting = OrderBomCostingBooking::getOrderIdWiseOrderBOM($id);
                $getOrderCosting = collect($getOrderCosting)->map(function ($q) use ($items, $getSupplier, $getUom, $getArticle, $getColor, $orderQty) {
                    $supplier = [];
                    if ($q->mr_supplier_sup_id != null) {
                        $supplier = (object)[];
                        $supplier->id = $q->mr_supplier_sup_id;
                        $supplier->text = $getSupplier[$q->mr_supplier_sup_id]->sup_name ?? '';
                    }
                    $article = [];
                    if ($q->mr_article_id != null) {
                        $article = (object)[];
                        $article->id = $q->mr_article_id;
                        $article->text = $getArticle[$q->mr_article_id]->art_name ?? '';
                    }
                    $unitOfMeasuremant = [];
                    if ($q->uom != null) {
                        $unitOfMeasuremant = (object)[];
                        $unitOfMeasuremant->id = collect($getUom)->where('measurement_name', $q->uom)->pluck('id')->first();
                        $unitOfMeasuremant->measurement_name = $q->uom;
                        $uomData = DB::table('uom')->where('id', $unitOfMeasuremant->id)->first();
                        $unitOfMeasuremant->measurement_short_name = $uomData->measurement_short_name;
                    }
                    $color = [];
                    if ($q->clr_id != null) {
                        $color = (object)[];
                        $color->id = $q->clr_id;
                        $color->text = $getColor[$q->clr_id]->clr_name ?? '';
                    }
                    $q->item_name = $items[$q->mr_cat_item_id]->item_name ?? '';
                    $q->supplier = $supplier;
                    $q->article = $article;
                    $q->color = $color;
                    $q->unit_of_measurement = $unitOfMeasuremant;
                    $extraQty = ($q->consumption * $q->extra_percent) / 100;
                    $q->extra_qty = number_format((float)$extraQty, 4, '.', '');
                    $q->unit_consumption = number_format((float)$q->extra_qty + $q->consumption, 4, '.', '');
                    $q->garments_qty = ($q->garments_qty == null || $q->garments_qty == 0) ? $orderQty : $q->garments_qty;
                    $q->required_qty = number_format((float)$q->unit_consumption * $q->garments_qty, 4, '.', '');
                    $q->total = number_format((float)($q->unit_consumption * $q->precost_unit_price), 4, '.', '');
                    $q->total_value = number_format((float)$q->precost_unit_price * $q->required_qty, 4, '.', '');

                    if ($q->item_name == 'Thread') {
                        $size = $q->size ?? 0;
                        if (isset($q->unit_of_measurement->measurement_name) && $q->unit_of_measurement->measurement_name == 'Cone' && $size > 0) {
                            // $q->required_qty = number_format((float)(($q->garments_qty * $q->unit_consumption) / $size), 4, '.', '');
                            // $q->required_qty = number_format((float)(($q->garments_qty * $q->unit_consumption) / $size), 4, '.', '');
                            $q->required_qty = ceil(($q->garments_qty * $q->unit_consumption) / (float)$size);
                        }
                        if ($size > 0) {
                            $q->total = number_format((float)(($q->unit_consumption * $q->precost_unit_price) / (float)$size), 4, '.', '');
                        }

                        // $q->total_value = number_format((float)($q->precost_unit_price * $q->garments_qty), 4, '.', '');
                    }
                    return $q;
                });

                $value['fabrics'] = collect($getOrderCosting)->where('mcat_id', 1)->values();
                $value['trims'] = collect($getOrderCosting)->whereNotIn('mcat_id', [1])->values();
                $spOperations = OrderOperationNCost::getOrderIdWiseOperation($id, 2);

                $otherCosting = OrderBomOtherCosting::getOrderIdWiseOrderOtherCosting($id);
                $commission['buyer_comission_percent'] = $otherCosting->buyer_comission_percent ?? 0;
                $commission['agent_comission_percent'] = $otherCosting->agent_comission_percent ?? 0;
            } else {
                $spOperations = [];
                $otherCosting = [];
                $value['fabrics'] = [];
                $value['trims'] = [];
                $commission['buyer_comission_percent'] = 0;
                $commission['agent_comission_percent'] = 0;
            }

            // summary costing
            $summary['fabric_bom'] = number_format((float)collect($value['fabrics'])->sum('total') ?? 0, 4, '.', '');
            $summary['trims_bom'] = number_format((float)collect($value['trims'])->sum('total') ?? 0, 4, '.', '');
            // $embelCost = collect($spOperations)->keyBy('mr_operation_opr_id');

            $summary['testing_cost'] = number_format((float)($otherCosting->testing_cost ?? 0), 4, '.', '');
            $summary['cm'] = number_format((float)($otherCosting->cm ?? 0), 4, '.', '');
            $summary['commercial_cost'] = number_format((float)($otherCosting->commercial_cost ?? 0), 4, '.', '');
            $summary['inspection_cost'] = number_format((float)($otherCosting->inspection_cost ?? 0), 4, '.', '');
            $summary['freight_cost'] = number_format((float)($otherCosting->freight_cost ?? 0), 4, '.', '');
            $summary['courier_cost'] = number_format((float)($otherCosting->courier_cost ?? 0), 4, '.', '');
            $summary['certificate_cost'] = number_format((float)($otherCosting->certificate_cost ?? 0), 4, '.', '');
            $summary['common_ho_cost'] = number_format((float)($otherCosting->common_ho_cost ?? 0), 4, '.', '');
            $summary['tc_cost'] = number_format((float)($otherCosting->tc_cost ?? 0), 4, '.', '');
            $to_summary['net_fob'] = number_format((float)($otherCosting->net_fob ?? 0), 4, '.', '');
            $to_summary['agent_fob'] = number_format((float)($otherCosting->agent_fob ?? 0), 2, '.', '');
            $to_summary['buyer_fob'] = number_format((float)($otherCosting->buyer_fob ?? 0), 4, '.', '');
            $to_summary['total_fob'] = $to_summary['agent_fob'];


            // $value['wash_types'] = wash_type_by_id();
            $value['uom'] = collect($getUom)->values();
            $libOperation = collect(operation_by_id())->where('opr_type', 2);

            $value['operation'] = collect($spOperations)->map(function ($q) use ($libOperation) {
                $q->opr_name = $libOperation[$q->mr_operation_opr_id]->opr_name ?? '';
                $q->unit_price = $q->unit_price != '' ? $q->unit_price : 0;
                return $q;
            });

            $data['type'] = 'success';
            $data['value'] = $value;
            $data['summary'] = $summary;
            $data['to_summary'] = $to_summary;
            $data['commission'] = $commission;
            $data['order_data'] = $order_data;
            return response()->json($data);
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
            return response()->json($data);
        }
    }

    public function pittPayment($approval_id)
    {
        $data['master'] = DB::table('cm_pi_master as cpm')
            ->select('cpm.*', 's.sup_name as supplier', 'b.b_name as buyer', 'u.hr_unit_name as unit', 'm.mr_booking_id as booking', 'c.lc_contract_no as contact', 'f.file_no as file')
            ->leftJoin('mr_supplier as s', 'cpm.mr_supplier_sup_id', '=', 's.sup_id')
            ->leftJoin('mr_buyer as b', 'cpm.mr_buyer_b_id', '=', 'b.b_id')
            ->leftJoin('hr_unit as u', 'cpm.unit_id', '=', 'u.hr_unit_id')
            ->leftJoin('mr_booking_masters as m', 'cpm.booking_master_id', 'm.id')
            ->leftJoin('cm_sales_contract as c', 'cpm.contract_id', 'c.id')
            ->leftJoin('cm_file as f', 'c.file_no_id', 'f.id')
            ->where('cpm.id', $approval_id)
            ->first();
        
        $mca = DB::table('mr_common_approval')
            ->select('id', 'permission')
            ->where('subject_id', $approval_id)
            ->first();
        
        $data['master']->subject_id = $mca->id;
        $data['master']->permission = $mca->permission;

        $data['details'] = DB::table('cm_pi_details as p')
            ->select('item.item_name as item', 'p.pi_unit_price', 'p.pi_qty', 'p.pi_value')
            ->leftJoin('mr_order_entry as o', 'p.order_id', 'o.order_id')
            ->leftJoin('mr_cat_item as item', 'p.mr_cat_item_id', 'item.id')
            ->leftJoin('mr_supplier as s', 'p.mr_supplier_sup_id', '=', 's.sup_id')
            ->leftJoin('mr_booking as b', 'p.booking_id', 'b.id')
            ->leftJoin('uom', 'p.uom', 'uom.id')
            ->where('p.pi_id', $approval_id)
            ->orderBy('b.mr_cat_item_mcat_id', 'asc')
            ->get();

        return response()->json($data);
    }
    
    public function ttrtgsBill($approval_id){
        $data = MrCommonApproval::with(['subject', 'creator'])
            ->where('approval_name', 'tt_rtgs_bill')
            ->whereIn('permission', ['TT RTGS Level One', 'TT RTGS Level Two', 'TT RTGS Level Three', 'TT RTGS Level Four'])
            ->where('id', $approval_id)
            ->first();
        if($data){
            return response()->json($data);
        } else {
            return response()->json(['message' => 'Not Found'], 404);
        }
    }

    public function leave($approval_id)
    {
        $data = DB::table('hr_leave_approval')
            ->select(
                'hr_leave_approval.id',
                'emp.associate_id',
                'hr_leave_approval.type',
                'hr_leave_approval.start_date',
                'hr_leave_approval.end_date',
                'emp.as_name as employee',
                'emp.as_doj as doj',
                'd.hr_designation_name as designation',
                'dept.hr_department_name as department',
                'hr_unit.hr_unit_short_name as unit',
                'hr_section.hr_section_name as section',
                'emp.as_location',
            )
            ->leftJoin("hr_as_basic_info AS emp", "hr_leave_approval.as_id", "emp.as_id")
            ->leftJoin("hr_designation AS d", "d.hr_designation_id", "emp.as_designation_id")
            ->leftJoin("hr_department AS dept", "dept.hr_department_id", "emp.as_department_id")
            ->leftJoin("hr_unit", "hr_unit.hr_unit_id", "emp.as_unit_id")
            ->leftJoin("hr_section", "hr_section.hr_section_id", "emp.as_section_id")
            ->where('hr_leave_approval.status', 0)
            ->where('hr_leave_approval.id', $approval_id)
            ->first();

        if ($data) {
            $start_date = strtotime($data->start_date);
            $end_date = strtotime($data->end_date);

            if ($start_date !== false && $end_date !== false) {
                $days = floor(($end_date - $start_date) / 86400) + 1;
                $data->leave_days = $days;
            } else {
                $data->leave_days = 0;
            }
        } else {
            $data = (object)['leave_days' => 0];
        }

        return response()->json($data);
    }

    public function updateStatus(Request $request)
    {

        // return response()->json($request->all());
        if ($request->approval_name == 'order_costing') {
            // $users = User::where('id', 18)->get();
            // if (!$users->isEmpty()) {
            //     foreach ($users as $user) {
            //         $this->notifyapp('New Requisition Created', 'Click to Show Details and Approve', 2246, 'order_costing', $user->device_token);
            //         return response()->json($user->device_token);
            //     }
            // }
            // return response()->json('end');
            $getProcess = OrderEntry::getCostingProcess();
            $approval_process = $getProcess->active_process ?? [];
            // return response()->json($approval_process);
            DB::beginTransaction();
            try {
                $msg = '';
                $getBuyer = buyer_by_id();
                $approvalProcess = collect($approval_process)->keyBy('permission');
                $approvalProcessKeys = array_keys($approvalProcess->toArray());
                $getProcess = MrCommonApproval::with('process_details', 'subject')->findOrFail($request->mca_id);
                $pendingProcess = $approvalProcess[$request->process_name];
                $getProcess->comment = $request->comment ?? '';
                $getProcess->status = $request->status;
                $getProcess->causer_id =  auth()->user()->id;
                $getProcess->updated_by = auth()->user()->id;

                $result = $getProcess->update();
                if ($getProcess->status == 1) {
                    $finalFlag = 0;
                    if (!isset($approvalProcessKeys[array_search($request->process_name, $approvalProcessKeys) + 1])) {
                        $finalFlag = 1;
                    }
                    if ($finalFlag == 0) {
                        $nextPermission = $approvalProcessKeys[array_search($request->process_name, $approvalProcessKeys) + 1];
                        $nextProcess = $approvalProcess[$nextPermission];
                        $cpmFlag = 0;
                        $ordId = $getProcess->subject_id;
                        $stlId = $getProcess->subject['mr_style_stl_id'];
                        $smv = DB::table('mr_style')
                            ->where('stl_id', $stlId)
                            ->pluck('stl_smv')
                            ->first() ?? 0;
                        $ordCm = DB::table('mr_order_bom_other_costing')
                            ->where('mr_order_entry_order_id', $ordId)
                            ->pluck('cm')
                            ->first() ?? 0;
                        if ($ordCm > 0 && $smv > 0) {
                            $cpm = number_format((float)$ordCm / $smv, 2, '.', '');
                            if ($cpm < .04) {
                                $cpmFlag = 1;
                            }
                        } else {
                            $cpmFlag = 1;
                        }
                        if ($getProcess->process_details->stage == 1 && $nextProcess != null && $cpmFlag == 1) {
                            $getProcess->process_details->stage = 0;
                        }

                        if ($getProcess->process_details->stage == 0) {
                            if ($nextProcess != null) {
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
                                $getOrder = OrderEntry::with('style')->where('order_id', $getProcess->subject_id)->first();
                                $buyer = isset($getBuyer[$getOrder->mr_buyer_b_id]) ? $getBuyer[$getOrder->mr_buyer_b_id]->b_name : '';
                                $mail_notification_data = $approval;
                                $mail_notification_data['notifiable_type'] = $getProcess->approval_name;
                                $mail_notification_data['mail_subject'] = 'Buyer ' . $buyer . ' Order Costing Approval Notification - ' . $getOrder->order_code;
                                $mail_notification_data['mail_body'] = 'This is to inform you that Order No.: <b>"' . $getOrder->order_code . '"</b> of the buyer <b>' . $buyer . '</b> is
                                pending for approval process. Please kindly click the below button to complete the approval process.';
                                $notified_users = [];
                                /*$users = User::permission($nextProcess['permission'])->whereHas('user_team',function($q) use ($getOrder){
                                    $q->where('mr_team_id',$getOrder->style->mr_team_id);
                                })->get();*/
                                $users = User::permission($nextProcess['permission'])->get();
                                if (!$users->isEmpty()) {
                                    foreach ($users as $user) {
                                        $this->notifyapp($mail_notification_data['mail_subject'], $mail_notification_data['mail_body'], $getProcess->subject_id, $getProcess->approval_name, $user->device_token);
                                        // array_push($notified_users, $user->id);
                                        // $mail_notification_data['btn_link'] = url('verify-order-costing-approval-url?email=' . $user->email . '&&_token=' . base64_encode('order_costing'));
                                        // $user->notify((new OrderCostingApprovalNotification($mail_notification_data))->delay(now()->addSeconds(2)));
                                    }
                                }
                                $approval['notified_id'] = implode(",", $notified_users);
                                MrCommonApproval::insertOrIgnore($approval);
                            } else {
                                $finalFlag = 1;
                            }
                        } else {
                            $finalFlag = 1;
                        }
                    }

                    if ($finalFlag == 1) {
                        OrderEntry::where('order_id', $getProcess->subject_id)->update(['costing_status' => 1]);
                    }
                } else {
                    OrderEntry::where('order_id', $getProcess->subject_id)->update(['costing_status' => 3]);
                    $msg = 'Rejected Successfully';
                }

                if ($result) {
                    $output = ['status' => 'success', 'msg' => $msg ? $msg : 'Approved Successfully'];
                } else {
                    $output = ['status' => 'error', 'msg' => 'Failed to change status!'];
                }
                Cache::forget('typewise_approval_count');
                DB::commit();
            } catch (\Throwable $th) {
                DB::rollBack();
                $output = ['status' => 'error', 'msg' => $th->getMessage()];
            }
            return response()->json($output);
        } else if ($request->approval_name == 'pi_tt_payment') {
            DB::beginTransaction();
            try {
                $msg = '';
                $getBuyer = buyer_by_id();
                $getProcess = CmPiMaster::getTTProcess();
                $approval_process = $getProcess->active_process ?? [];
                $approvalProcess = collect($approval_process)->keyBy('permission');
                $approvalProcessKeys = array_keys($approvalProcess->toArray());
                $getProcess = MrCommonApproval::with('process_details')->findOrFail($request->mca_id);
                $pendingProcess = $approvalProcess[$request->process_name];
                $getProcess->comment = $request->comment ?? '';
                $getProcess->status = $request->status;
                $getProcess->causer_id =  auth()->user()->id;
                $getProcess->updated_by = auth()->user()->id;
                $result = $getProcess->update();
                if ($getProcess->status == 1) {
                    if ($getProcess->process_details->stage == 0) {
                        $nextPermission = $approvalProcessKeys[array_search($request->process_name, $approvalProcessKeys) + 1];

                        $nextProcess = $approvalProcess[$nextPermission];
                        if ($nextProcess != null) {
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
                            $getPi = CmPiMaster::findOrFail($getProcess->subject_id);

                            $mail_notification_data = $approval;
                            $mail_notification_data['notifiable_type'] = $getProcess->approval_name;
                            $mail_notification_data['mail_subject'] = $getPi->pi_no . ' TT Payment Approval Notification';
                            $mail_notification_data['mail_body'] = 'This is to inform you that PI No.: <b>"' . $getPi->pi_no . '"</b> is
                            pending for TT payment approval process. Please kindly click the below button to complete the approval process.';
                            $users = User::permission($nextProcess['permission'])->get();
                            if (!$users->isEmpty()) {
                                foreach ($users as $user) {
                                    $this->notifyapp($mail_notification_data['mail_subject'], $mail_notification_data['mail_body'], $getProcess->subject_id, $getProcess->approval_name, $user->device_token);
                                    // array_push($notified_users, $user->id);
                                    // $mail_notification_data['btn_link'] = url('verify-pi-tt-payment-approval-url?email=' . $user->email . '&&_token=' . base64_encode('pi_tt_payment'));
                                    // $user->notify((new PITTPaymentApprovalNotification($mail_notification_data))->delay(now()->addSeconds(2)));
                                }
                            }
                            $approval['notified_id'] = implode(",", $notified_users);
                            MrCommonApproval::insertOrIgnore($approval);
                        }
                    } else {
                        CmPiMaster::findOrFail($getProcess->subject_id)->update(['tt_approval_status' => 1]);
                    }
                } else {
                    CmPiMaster::findOrFail($getProcess->subject_id)->update(['tt_approval_status' => 2]);
                    $msg = 'Rejected Successfully';
                }
                if ($result) {
                    $output = ['status' => 'success', 'msg' => $msg ? $msg : 'Approved Successfully'];
                } else {
                    $output = ['status' => 'error', 'msg' => 'Failed to change status!'];
                }
                Cache::forget('typewise_approval_count');
                DB::commit();
            } catch (\Throwable $th) {
                DB::rollBack();
                $output = ['status' => 'error', 'msg' => $th->getMessage()];
            }
            return response()->json($output);
        } else if ($request->approval_name == 'employee_leave') {
            DB::beginTransaction();
            try {
                $getLeaveApproval = LeaveApproval::findOrFail($request->mca_id);
                if ($request->status == 1) {
                    // leave for pending
                    $leaveStatus = 0;
                } else {
                    // leave for reject
                    $leaveStatus = 2;
                }
                $getLeave = Leave::where('laid', $getLeaveApproval->laid)
                    ->update([
                        'leave_status' => $leaveStatus,
                        'updated_by' => auth()->user()->id
                    ]);
                // get leave approval
                $getLeaveApproval->update(['status' => 1]);
                Cache::forget('leave_approval_count');
                
                $msg = 'Successfully Done!';
                              
                // Send notification start
                $leaveData = DB::table('hr_leave_approval')
                            ->select(
                                'emp.associate_id',
                                'hr_unit.hr_unit_short_name as unit',
                                'emp.as_location',
                                'emp.as_name as employee',
                                'start_date',
                                'end_date',
                            )
                            ->leftJoin("hr_as_basic_info AS emp", "hr_leave_approval.as_id", "emp.as_id")
                            ->leftJoin("hr_unit", "hr_unit.hr_unit_id", "emp.as_unit_id")
                            ->where('hr_leave_approval.id', $request->mca_id)
                            ->first();
                $leaveData->created_by = auth()->user()->id;
                if($leaveData->as_location == 12){
                    $leavePer = "MBM HR";
                }else{
                    $leavePer = $leaveData->unit." HR";
                }
                $users = User::permission($leavePer)->orWhere('associate_id', $leaveData->associate_id)->get();
                $notification_data['data'] = $leaveData;
                $notification_data['notifiable_id'] = $request->mca_id;
                $notification_data['notifiable_type'] = 'leave_approval';
                if (!$users->isEmpty()) {
                    foreach ($users as $user) {
                        $user->notify((new LeaveApprovalNotification($notification_data))->delay(now()->addSeconds(2)));
                        $this->notifyapp("New Leave Application Approved", "Leave Application of .$leaveData->employee. has Approved.", $request->mca_id, $request->approval_name, $user->device_token);
                        // $mail_notification_data['btn_link'] = url('verify-pi-tt-payment-approval-url?email=' . $user->email . '&&_token=' . base64_encode('pi_tt_payment'));
                        // $user->notify((new PITTPaymentApprovalNotification($mail_notification_data))->delay(now()->addSeconds(2)));
                    }
                }
                // Send notification end
                DB::commit();
                return response()->json(['type' => 'success', 'msg' => $msg]);
            } catch (\Exception $e) {
                DB::rollback();
                $msg = $e->getMessage();
                return response()->json(['type' => 'error', 'msg' => $msg]);
            }
        } else {
            $output = ['status' => 'error', 'msg' => 'Not Found!'];
            return response()->json($output);
        }
    }

    static public function notifyapp($title, $body, $id, $type, $device_key)
    {
        $url = "https://fcm.googleapis.com/fcm/send";
        $serverKey = env('FCM_SERVER_KEY', 'sync');

        $dataArr = [
            'id' => $id,
            'type' => $type,
            "click_action" => "FLUTTER_NOTIFICATION_CLICK",
            "STATUS" => "done"
        ];

        $data = [
            "registration_ids" => [$device_key],
            "notification" => [
                "title" => $title,
                "body" => $body,
                "sound" => "default",
            ],
            "data" => $dataArr,
            "priority" => "high",
        ];

        $encodedData = json_encode($data);

        $headers = [
            "Authorization:key=" . $serverKey,
            "Content-Type: application/json",
        ];

        $ch = curl_init();

        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($ch, CURLOPT_HTTP_VERSION, CURL_HTTP_VERSION_1_1);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $encodedData);

        $result = curl_exec($ch);

        if ($result === FALSE) {
            return [
                'message' => 'failed',
                'r' => $result,
                'success' => false,
            ];
        } else {
            return [
                'message' => 'success',
                'r' => $result,
                'success' => true,
            ];
        }
    }
}
