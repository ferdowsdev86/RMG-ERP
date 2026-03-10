<?php

namespace App\Http\Controllers\Merch;

use App\Http\Controllers\Controller;
use App\Models\Commercial\CmPiMaster;
use App\Models\Hr\LeaveApproval;
use App\Models\Merch\MrCommonApproval;
use App\Models\PmsModels\Accounts\ChequeRegister;
use App\Models\PmsModels\BillingMaster;
use App\Notifications\Merch\NotifyWithEmail;
use App\User;
use DB;
use Illuminate\Http\Request;

class ApprovalSectionController extends Controller
{
    public function index($user_agent = null, $approval_name = null)
    {
        $getData = MrCommonApproval::select('id', 'notified_id', 'approval_name', 'description', 'permission')
            // ->whereNotIn('approval_name', ['cf_bill', 'tt_rtgs_bill', 'sales_contract_amend'])
            ->whereIn('approval_name', ['pi_tt_payment', 'bill_approval', 'order_costing', 'courier_document_approval', 'sub_contract_audit', 'sub_contract_bill_approval','tt_rtgs_bill', 'os_orders'])
            ->when(!auth()->user()->hasRole('Super Admin'),function($q){
                $q ->whereRaw("FIND_IN_SET(?, notified_id)", [auth()->user()->id]);
            })
            ->where('status', 0)
            ->get();

        $getData = collect($getData)->groupBy('approval_name', true)
            ->map(function($q, $k){
                $category = 10;
                $category_name = 'Others';

                $url = url("merch/approval-section/$k");
                if($k == 'style_costing'){
                    $url = url('merch/style/style-approval-list');
                    $category = 2;
                    $category_name = 'Merchandising';
                }elseif($k == 'order_costing'){
                    $url = url('merch/order/costing-approval-list');
                    $category = 2;
                    $category_name = 'Merchandising';
                }elseif($k == 'os_orders'){
                    $url = url('os-order-cm-approval-list');
                    $category = 3;
                    $category_name = 'GSL';
                }elseif($k == 'courier_document_approval'){
                    $url = url('accounting/courier-document-approval');
                    $category = 4;
                    $category_name = 'Finance';
                }elseif($k == 'sub_contract_audit'){
                    $url = url('merch/sub-contract-approval');
                    $category = 3;
                    $category_name = 'GSL';
                }elseif($k == 'sales_contract_amend'){
                    $url = url('merch/sales_contract/sales_contract_list');
                    $category = 2;
                    $category_name = 'Merchandising';
                }elseif($k == 'pi_tt_payment'){
                    $url = url('merch/proforma-invoice/tt-payment-approval-list');
                    $category = 2;
                    $category_name = 'Merchandising';
                }elseif($k == 'bill_approval'){
                    $url = url('/bill-tracking-approval');
                    $category = 1;
                    $category_name = 'Bill Tracking';

                }elseif($k == 'sub_contract_bill_approval'){
                    $url = url('/bill-tracking-approval'. ($k == 'sub_contract_bill_approval' ? '?sc' : ''));
                    $category = 3;
                    $category_name = 'GSL';

                }elseif($k == 'tt_rtgs_bill'){
                    $url = url('/bill-tracking-approval?search_text=tt_rtgs');
                    $category = 1;
                    $category_name = 'Bill Tracking TT/RTGS';
                }
                $p = (object)[];
                $p->url = $url;
                $p->category = $category;
                $p->category_name = $category_name;
                $p->count = $q->count();
                if($k == 'pi_tt_payment'){
                    $name = "Row Materials TT/RTGS";
                }elseif($k == 'sales_contract_amend'){
                    $name = 'Sales Contract';
                }elseif($k == 'courier_document_approval'){
                    $name = 'Courier Document';
                }elseif($k == 'sub_contract_audit'){
                    $name = 'Sub Contract';
                }elseif($k == 'bill_approval'){
                    $name = 'Bill Tracking';
                }elseif($k == 'sub_contract_bill_approval'){
                    $name ='Sub Contract Bill Tracking';
                }elseif($k == 'tt_rtgs_bill'){
                    $name = 'Bill Tracking TT/RTGS';
                }elseif($k == 'os_orders'){
                    $name = 'GSL CM';
                }else{
                    $name = $k;
                }
                $p->name = @$name;
                return $p;
            });

        if($user_agent == 'app' && $approval_name == null){
            $queryData = LeaveApproval::where('hr_leave_approval.status', 0)
            ->where('hr_leave_approval.user_from', auth()->user()->employee->as_id)
            ->leftJoin(DB::raw("(SELECT * FROM hr_as_basic_info) AS emp"), function ($join) {
                $join->on('emp.as_id', 'hr_leave_approval.as_id');
            })
            ->where('emp.as_status', 1);

            if($queryData->count() > 0) {
                $getData['employee_leave'] = [
                    'url' => '',
                    'count' => $queryData->count(),
                ];
            }

            return response()->json($getData);

        } else if($user_agent == 'app' && $approval_name != null){
            if($approval_name == 'order_costing'){
                $queryApi = DB::table('mr_common_approval as a')
                ->select('a.notified_id', 'a.approval_name', 'a.subject_id as id', 'a.permission', 'o.order_code', 'order_qty', 'b.b_shortname', 's.stl_no')
                ->join('mr_order_entry as o', 'o.order_id', 'a.subject_id')
                ->join('mr_buyer as b', 'b.b_id', 'o.mr_buyer_b_id')
                ->join('mr_style as s', 's.stl_id', 'o.mr_style_stl_id')
                ->where('a.status', 0)
                ->where('a.approval_name', $approval_name)
                ->get();
            }elseif ($approval_name == 'pi_tt_payment'){
                $queryApi = DB::table('mr_common_approval as mca')
                ->select('mca.id', 'mca.subject_id', 'mca.notified_id', 'mca.approval_name', 'mca.permission','pi.pi_no', 'pi.tt_foc_type', 'pi.total_pi_qty', 'pi.total_pi_value', 'b.b_shortname')
                ->leftJoin('cm_pi_master as pi','mca.subject_id','=','pi.id')
                ->leftJoin("approval_process_details AS pd", "mca.process_id", "=", "pd.id")
                ->leftJoin('mr_buyer as b', 'b.b_id', 'pi.mr_buyer_b_id')
                ->where([['mca.status',0],['mca.approval_name','pi_tt_payment']])
                ->orderBy('mca.id','desc')
                ->get();
            }elseif($approval_name == 'employee_leave'){
                $queryData = DB::table('hr_leave_approval')
                ->select([
                    'hr_leave_approval.id',
                    'hr_leave_approval.start_date',
                    'hr_leave_approval.end_date',
                    'hr_leave_approval.type',
                    'emp.as_name',
                    'd.hr_designation_name as designation',
                    'dept.hr_department_name as department',
                ])
                ->join(DB::raw('(SELECT * FROM hr_as_basic_info) AS emp'), function ($join) {
                    $join->on('emp.as_id', '=', 'hr_leave_approval.as_id');
                })
                ->leftJoin("hr_designation AS d", "d.hr_designation_id", "emp.as_designation_id")
                ->leftJoin("hr_department AS dept", "dept.hr_department_id", "emp.as_department_id")
                ->where('hr_leave_approval.status', 0)
                ->where('hr_leave_approval.user_from', auth()->user()->employee->as_id)
                ->where('emp.as_status', 1)
                ->get();
                foreach ($queryData as $result) {
                    $result->approval_name = "employee_leave";
                }
                return response()->json($queryData);
            }elseif($approval_name == 'tt_rtgs_bill'){
                $queryData  = MrCommonApproval::with(['subject','creator'])
                    ->where('status',0)
                    ->where('approval_name','tt_rtgs_bill')
                    ->whereIn('permission',['TT RTGS Level One','TT RTGS Level Two','TT RTGS Level Three','TT RTGS Level Four'])
                    ->whereRaw("FIND_IN_SET(?, notified_id)", [auth()->user()->id])
                    ->orderByDesc('id')
                    ->get();
                return response()->json($queryData);
            }elseif($approval_name == 'tt_bill'){
                $queryData  = MrCommonApproval::with(['subject','creator'])
                    ->where('status',0)
                    ->where('approval_name','tt_bill')
                    ->whereIn('permission',['TT Bill Submiitter','TT HOD','TT Audit','TT Audit Head','TT Management Approval','TT Settlement'])
                    ->whereRaw("FIND_IN_SET(?, notified_id)", [auth()->user()->id])
                    ->orderByDesc('id')
                    ->get();
                return response()->json($queryData);
            }elseif($approval_name == 'bill_approval'){
                $queryData  = MrCommonApproval::with(['subject','creator'])
                    ->where('status',0)
                    ->where('approval_name','bill_approval')
                    ->whereIn('permission',['Cost and Freight Bill Approver','Bill Approval Approver', 'Cost and Freight Bill Reviewer','TT RTGS Level One','TT RTGS Level Two','TT RTGS Level Three','TT RTGS Level Four','TT Bill Submiitter','TT HOD','TT Audit','TT Audit Head','TT Management Approval','TT Settlement','Bill Approval Top Management','Cost and Freight Bill Top Management'])
                    ->whereRaw("FIND_IN_SET(?, notified_id)", [auth()->user()->id])
                    ->orderByDesc('id')
                    ->get();
                return response()->json($queryData);
            }else{
                return response()->json('Not Found');
            }

            $getDataApi = collect($queryApi)->map(function($q){
                $notiEx = explode(',', $q->notified_id);
                if((auth()->user()->canany([$q->permission]) && in_array(auth()->user()->id, $notiEx)) || auth()->user()->hasRole('Super Admin')){
                    return $q;
                }
            })->filter();
            $d = collect($getDataApi)->groupBy('approval_name', true);

            if (isset($d[$approval_name])) {
                return response()->json($d[$approval_name]);
            } else {
                return response()->json(['msg' => 'Not Found!']);
            }

        }

        $chequeRegister = ChequeRegister::where('approval_status',0)->count();        
        if ($chequeRegister > 0) {
            $chequeApproval = collect([
                'cheque_register' => (object)[
                    'name' => 'Cheque Register',
                    'url' => url('/accounting/cheque-register'),
                    'count' => $chequeRegister,
                    'category' => 4,
                    'category_name' => 'Finance',
                ]
            ]);

            $getData = $getData->isNotEmpty()
                ? $getData->merge($chequeApproval)
                : $chequeApproval;
        }

        //PI pending on management approval
        $pi_approvla_pending = CmPiMaster::where('management_approval_status', 0)->count();        
        if ($pi_approvla_pending > 0) {
            $pi_approval = collect([
                'management_pi_approval' => (object)[
                    'name' => 'PI Approval',
                    'url' => url('/merch/management-pi-approval'),
                    'count' => $pi_approvla_pending,
                    'category' => 2,
                    'category_name' => 'Merchandising',
                ]
            ]);

            $getData = $getData->isNotEmpty()
                ? $getData->merge($pi_approval)
                : $pi_approval;
        }

        //PO Bill on management approval
        $po_bill_approvla_pending = BillingMaster::where('status', '5')->count();        
        if ($po_bill_approvla_pending > 0) {
            $po_bill_approval = collect([
                'management_po_bill_approval' => (object)[
                    'name' => 'Local Bills',
                    'url' => url('/pms/management/local-bills'),
                    'count' => $po_bill_approvla_pending,
                    'category' => 1,
                    'category_name' => 'Bill Tracking',
                ]
            ]);

            $getData = $getData->isNotEmpty()
                ? $getData->merge($po_bill_approval)
                : $po_bill_approval;
        }

        $categoryWiseData = collect($getData)->sortBy('category')->groupBy('category')
            ->map(function($q){
                return [
                    'name' => $q->first()->category_name,
                    'data' => $q
                ];
            });

        return view('merch/approval_section.index', compact('categoryWiseData'));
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
