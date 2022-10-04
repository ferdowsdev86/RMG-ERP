<?php

namespace App\Http\Controllers\Store;

use App\User;
use Validator, DB;
use Illuminate\Http\Request;
use App\Models\Store\Requisition;
use App\Http\Controllers\Controller;
use App\Models\Store\RequisitionDetails;
use App\Notifications\Store\RequisitionAlertNotification;
use App\Notifications\Store\RequisitionApprovalNotification;
use App\Notifications\Store\RequisitionApprovedNotification;

class RequisitionController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        // $getRequisition = Requisition::with(['unit', 'department'])->orderBy('id', 'desc');
        // if(!auth()->user()->hasRole('Super Admin'))
        // {
        //     $getRequisition->where('created_by',auth()->user()->id);
        // }
        
        // $getRequisition = $getRequisition->get();
        $getRequisition = [];
        return view('store.requisition.list',compact('getRequisition'));
    }

    public function list(Request $request)
    {
        $itemsPerPage = 10;
        $query = Requisition::with(['unit', 'department']);
        if($request->has('status')){
            if($request->get('status') == 1){
                if(!auth()->user()->hasRole('Super Admin')){
                    $query->where('approve_by', auth()->user()->id);
                }
            }
            $query->where('status', $request->get('status'));
        }else{
            if(!auth()->user()->hasRole('Super Admin'))
            {
                $query->where('created_by',auth()->user()->id);
            }
        }
        
        if($request->has('sortBy')){
            $sortEx = explode('.', $request->get('sortBy'));
            if(count($sortEx) > 1){
                $sortBy = $sortEx[1];
            }else{
                $sortBy = $sortEx[0];
            }
            if($request->get('sortDesc') === 'true'){
                $query->orderBy($sortBy, 'desc');
            }else{
                $query->orderBy($sortBy, 'asc');
            }
        }else{
            $query->orderBy('id', 'desc');
        }
        if($request->has('itemsPerPage')){
            $itemsPerPage = $request->get('itemsPerPage');
            if($itemsPerPage == -1){
                $itemsPerPage = $query->count();
            }
        }
        return $query->paginate($itemsPerPage);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $data['idate'] = date("Y-m-d");
        $data['selected_unit'] = auth()->user()->employee != ''?(int)auth()->user()->employee->as_unit_id:'';
        $data['unit'] = collect(unit_authorization_by_id())->values();
        $data['department'] = collect(department_by_id())->values();
        $data['uom'] = collect(uom_by_id())->values();
        $data['machine'] = collect(store_machine_by_id())->values();
        return view('store.requisition.create', compact('data'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {

        $result['type'] = 'error';
        $validator = Validator::make($request->all(), [
            'unit_id' => 'required',
            'department_id' => 'required',
        ]);

        if($validator->fails()){
            foreach ($validator->errors()->all() as $message){
                $result['message'][] = $message;
            }
            return $result;
        }
        $input = $request->all();

        // check item
        $totalItem = count($input['item_details']);
        if($input['item_details'][0]['item_id'] == ''){
            $result['message'][] = 'No Item Choose!';
            return $result;
        }

        DB::beginTransaction();
        try {
            // create requisition master
            $requisition_no = Requisition::generateRequisitionNo(10);
            $input['requisition_no'] = $requisition_no;

            $input['created_by'] = auth()->user()->id;
            $requisitionId = Requisition::create($input)->id;

            // process item
            $requisitionItem = [];
            for ($i=0; $i < $totalItem; $i++) {
                $singleItem = $input['item_details'][$i];
                if($singleItem['item_id'] != ''){
                    $itemId = $singleItem['item_id'];
                    $itemData = [
                        'item_id' => $singleItem['item_id'],
                        'machine_id' => $singleItem['machine_id'],
                        'uom_id' => $singleItem['uom_id'],
                        'qty' => $singleItem['qty'],
                        'requisition_id' => $requisitionId
                    ];

                    $requisitionItem[] = $itemData;
                }

            }

            // create requisition item
            if(count($requisitionItem) > 0){
                $requisitionChunk = collect($requisitionItem)->chunk(10);
                foreach ($requisitionChunk as $key => $n) {
                    RequisitionDetails::insertOrIgnore(collect($n)->toArray());
                }
            }

            /* Start :: Approval */
            $getProcess = Requisition::getProcess();
            
            if($getProcess != null && count($getProcess->active_process) > 0){
                $firstStage = $getProcess->active_process[0];
                $mail_notification_data['subject'] = 'Requisition Approval Notification - '.$requisition_no;
                $mail_notification_data['notifiable_type'] = 'requisition_approval';
                $mail_notification_data['requisition_no'] = $requisition_no;
                $mail_notification_data['btn_link'] = url('store/requisition-approval-list');
                $mail_notification_data['email_body'] = 'This is to inform you that a new Requisition <b>"'.$requisition_no.'"</b> is pending for approval process. Please kindly click the below button to complete the approval process.';
                $users = User::permission($firstStage->permission)->get();
                if(!$users->isEmpty())
                {
                    foreach ($users as $user) {
                        $user->notify((new RequisitionApprovalNotification($mail_notification_data))->delay(now()->addSeconds(2)));
                    }
                }
            }

            DB::commit();
            $result['type'] = 'success';
            $result['url'] = url("store/requisition");
            $result['message'][] = 'Requisition created and sent for approval';
            return $result;
        } catch (\Exception $e) {
            DB::rollback();
            $result['message'][] = $e->getMessage();
            return $result;
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        try {
            $uom = uom_by_id();
            $unit = unit_authorization_by_id();
            $item = store_item_by_id();
            $department = department_by_id();
            $machine = store_machine_by_id();
            $requisition = Requisition::findOrFail($id);
            $user = DB::table('users')
            ->leftJoin('mbm_store.issue as issue', 'users.id', '=', 'issue.created_by')
            ->leftJoin('hr_as_basic_info', 'users.associate_id', '=', 'hr_as_basic_info.associate_id')
            ->leftJoin('hr_designation', 'hr_as_basic_info.as_designation_id', '=', 'hr_designation.hr_designation_id')
            ->leftJoin('hr_department', 'hr_as_basic_info.as_department_id', '=', 'hr_department.hr_department_id')
            ->select('users.id as id','users.name as name', 'hr_designation.hr_designation_name as designation_name','hr_department.hr_department_name as department_name','issue.requisition_id as issue_requisition_id')
            ->get();
            $user =collect($user);
            $requisition->issued_by=$user->where('issue_requisition_id', $id)->first();
            $requisition->created_by=$user->where('id', $requisition->created_by)->first();
            $requisition->approve_by=$user->where('id', $requisition->approve_by)->first();
            $requisition->unit_name = $unit[$requisition->unit_id]['hr_unit_name']??'';
            $requisition->unit_logo = $unit[$requisition->unit_id]['hr_unit_logo']??'';
            $requisition->unit_address = $unit[$requisition->unit_id]['hr_unit_address']??'';
            $requisition->unit_telephone = $unit[$requisition->unit_id]['hr_unit_telephone']??'';
            $requisition->department_name = $department[$requisition->department_id]['hr_department_name']??'';
            $details = collect($requisition->details)->map(function($q) use ($uom,$item,$machine){
                $q->uom_name = $uom[$q->uom_id]->measurement_name??'';
                $q->item_name = $item[$q->item_id]->item_name??'';
                $q->machine_name = $machine[$q->machine_id]['machine_name']??'';
                $q->machine_no = $machine[$q->machine_id]['machine_no']??'';
                return $q;
            });
            
            return view('store.requisition.show',compact('requisition'));
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
            return response($data);
        }
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $data['type'] = 'error';
        DB::beginTransaction();
        try {
            $requisition = Requisition::findOrFail($id);
            if($requisition->status > 0){
                $data['message'] = "Requisition cannot be deleted because this Requisition is processed";
                return response($data);
            }
            $detailsId = [];
            foreach ($requisition->details as $key => $details) {
                $detailsId[] = $details->id;
            }

            // details delete
            if(count($detailsId) > 0){
                RequisitionDetails::whereIn('id', $detailsId)->delete();
            }
            // requisition delete
            $requisition->delete();
            DB::commit();
            $data['type'] = 'success';
            $data['message']= 'Successfully Deleted';
            return response($data);
        } catch (\Exception $e) {
            DB::rollback();
            $data['message'] = $e->getMessage();
            return response($data);
        }
    }

    public function approvalList()
    {
        // $getRequisition = Requisition::with(['unit', 'department'])->where('status', 0)->orderBy('id', 'desc')->get();
        $getRequisition = [];
        return view('store.requisition.approval-list',compact('getRequisition'));
    }

    public function approvedList()
    {
        // $data = [];
        // $query = Requisition::with(['unit', 'department'])->where('status', 1);
        // if(!auth()->user()->hasRole('Super Admin')){
        //     $query->where('approve_by', auth()->user()->id);
        // }
        // $getRequisition  = $query->orderBy('id', 'desc')->get();

        // $data['items']=$getRequisition??null;
        $data['approvedList'] = true;
        $data['items'] = null;
        return view('store.requisition.approved-list',compact('data'));
    }

    public function approval($id)
    {
        $data['type'] = 'error';
        try {
            $requisition = Requisition::findOrFail($id);
            $requisition->update(['status'=>1, 'approve_by' => auth()->user()->id]);

            if($requisition->status == 1){
                //Store Man Notification
                $mail_notification_data['subject'] = 'Requisition For Deliver - '.$requisition->requisition_no;
                $mail_notification_data['notifiable_type'] = 'requisition_approval';
                $mail_notification_data['requisition_no'] = $requisition->requisition_no;
                $mail_notification_data['btn_link'] = url('store/issue-pending');
                $mail_notification_data['email_body'] = 'This is to inform you that a new Requisition <b>"'.$requisition->requisition_no.'"</b> has been approved for deliver. Click the below button to deliver it.';
                $users = User::permission('Manage Store')->get();
                if(!$users->isEmpty())
                {
                    foreach ($users as $user) {
                        $user->notify((new RequisitionApprovedNotification($mail_notification_data))->delay(now()->addSeconds(2)));
                    }
                }

                //Requisition Sender Notification
                $mail_notification_data['subject'] = 'Requisition Approved - '.$requisition->requisition_no;
                $mail_notification_data['notifiable_type'] = 'requisition_approval';
                $mail_notification_data['requisition_no'] = $requisition->requisition_no;
                $mail_notification_data['btn_link'] = url('store/requisition');
                $mail_notification_data['email_body'] = 'This is to inform you that your Requisition <b>"'.$requisition->requisition_no.'"</b> has been approved.';
                $user = User::find($requisition->created_by);
                if($user)
                {
                    $user->notify((new RequisitionAlertNotification($mail_notification_data))->delay(now()->addSeconds(2)));
                }
            }

            $data['type'] = 'success';
            $data['message']= 'Successfully Approved';
            return response($data);
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
            return response($data);
        }
    }
    public function requisitionIsseueSlip(Request $request){
        $uom = uom_by_id();
        $item = store_item_by_id();
        $department = department_by_id();

        $requisition = Requisition::findOrFail($request->req_id);
        $requisition->created_by=DB::table('users')->where('id', $requisition->created_by)->first();
        $requisition->department_name = $department[$requisition->department_id]['hr_department_name']??'';
        $requisition->details = collect($requisition->details)->map(function($q) use ($uom,$item){
            $q->uom_name = $uom[$q->uom_id]->measurement_name??'';
            $q->item_name = $item[$q->item_id]->item_name??'';
            return $q;
        });
        return json_encode($requisition);
    }
}
