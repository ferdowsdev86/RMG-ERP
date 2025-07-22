<?php

namespace App\Http\Controllers\Pms;

use DB;
use App\User;
use App\Models\Hr\Unit;
use Illuminate\Http\Request;
use App\Models\PmsModels\IOU;
use App\Http\Controllers\BaseController;
use App\Models\PmsModels\Accounts\CostCentre;
use App\Models\PmsModels\Accounts\AccountDefaultSettings;

class IOUController extends BaseController
{
    protected $model;
    private const ALLOWED_USERS = [220];
    public function __construct(IOU $model)
    {
        $this->model = $model;
    }

    public function index()
    {
        $data['title'] = 'IOU';
        $settings = accountDefaultSettings();
        $data['iou_limit'] = auth()->user()->iou_limit ?? 0;
        $data['iou_days'] = isset($settings['iou_days']) ? $settings['iou_days'] : 0;
        if(auth()->user()->hasRole('Super Admin'))
        {
            $data['users'] = User::selectRaw("id,CONCAT(name,' | ',associate_id) as name")->get();
        }else{
            $includeUsers = User::with('employee')->whereHas('employee',function($q){
                $q->where('reporting_to',auth()->user()->associate_id);
            })->pluck('id')->toArray();
            array_push($includeUsers,auth()->user()->id);
            $data['users'] = User::selectRaw("id,CONCAT(name,' | ',associate_id) as name")->whereIn('id',$includeUsers)->get();
        }
        $data['units'] = Unit::select('hr_unit_id','hr_unit_name')->where('hr_unit_id','<>',5)->get();
        $employee = auth()->user()->employee;
        $data['self_info'] = [];
        if($employee != null){
            $data['self_info']['name'] = $employee['as_name'];
            $data['self_info']['id'] = $employee['associate_id'];
            $data['self_info']['department'] = department_by_id()[$employee['as_department_id']]['hr_department_name']??null;
            $data['self_info']['designation'] = designation_by_id()[$employee['as_designation_id']]['hr_designation_name']??null;
        }
        return view('pms.backend.pages.iou.index',$data);
    }

    public function dataTable(Request $request)
    {
        if($request->ajax()){

            if (!empty($request->iou_no)) {
                $this->model->setIOUCode($request->iou_no);
            }
            if (!empty($request->iou_from_date)) {
                $this->model->setFromDate($request->iou_from_date);
            }
            if (!empty($request->iou_to_date)) {
                $this->model->setToDate($request->iou_to_date);
            }
            if (!empty($request->user_id) && count(collect($request->user_id)->filter()->all()) > 0) {
                $this->model->setUserID($request->user_id);
            }
            if ($request->iou_approval_status != '') {
                $this->model->setIOUApprovalStatus($request->iou_approval_status);
            }
            if ($request->approval_status != '') {
                $this->model->setFinaneApprovalStatus($request->approval_status);
            }

            $this->set_datatable_default_properties($request);//set datatable default properties
            $list = $this->model->getDatatableList();//get table data
            $data = [];
            $no = $request->input('start');
            foreach ($list as $value) {
                $action = '';
                if(auth()->user()->canany(['IOU Edit']) && $value->iou_approval_status == 0 && $value->iou_category == 0){
                    $action .= ' <a class="dropdown-item btn btn-sm edit_item" href="javascript:void(0);" data-id="'.$value->id.'" data-iou-category="'.$value->iou_category.'"><i class="fa fa-edit text-primary mr-2"></i> Edit</a>';
                }
                if(auth()->user()->canany(['IOU View'])){
                    $action .= ' <a class="dropdown-item btn btn-sm view_item" href="javascript:void(0);" data-code="'.$value->iou_code.'" data-id="'.$value->id.'"><i class="fa fa-eye text-warning mr-2"></i> View</a>';
                }

                $no++;
                $row = [];
                $row[] = $no;
                $row[] = '<a class="view_item font-weight-bold" href="javascript:void(0);" data-code="'.$value->iou_code.'" data-id="'.$value->id.'">'.$value->iou_code.'</a>';
                $row[] = date('d-M-y',strtotime($value->iou_date));
                $row[] = "<table class='table table-borderless table-sm w-100 m-0'>
                <tr><td class='text-left p-0' width='30%'><b>Request</b></td><td width='5%'><b>:</b></td><td width='65%' class='text-right p-0'>".(number_format($value->total_amount,2,'.',','))."</td></tr>
                <tr><td class='text-left p-0'><b>Received</b></td><td><b>:</b></td><td class='text-right p-0'>".(number_format($value->paid_amount,2,'.',','))."</td></tr>
                <tr><td class='text-left p-0'><b>Receivable</b></td><td><b>:</b></td><td class='text-right p-0'>".(number_format($value->total_amount - $value->paid_amount,2,'.',','))."</td></tr>
                </table>";
                $row[] = "<table class='table table-borderless table-sm w-100 m-0'>
                <tr><td class='text-left p-0' width='30%'><b>Adjusted</b></td><td><b>:</b></td><td class='text-right p-0'>".(number_format($value->total_rcvd_amount,2,'.',','))."</td></tr>
                <tr><td class='text-left p-0'><b>Due</b></td><td><b>:</b></td><td class='text-right p-0'>".($value->paid_status > 0 ? number_format($value->total_amount - $value->total_rcvd_amount,2,'.',',') : '0.00')."</td></tr>
                </table>";
                // $row[] = optional($value->employee)->name.' <br>('.optional($value->employee)->associate_id.')';
                if($value->iou_category == 1){
                    $row[] = optional($value->receiver)->name.' <br>('.optional($value->receiver)->associate_id.')';
                }else{
                    $row[] = optional($value->employee)->name.' <br>('.optional($value->employee)->associate_id.')';
                }

                if(auth()->user()->hasRole('Super Admin'))
                {
                    $row[] = "<select class='form-control iou_approval_status' id='iou_approval_status_.$value->id.' onchange='ChangeApprovalStatus(this.value,$value->id,`$value->iou_code`)'>
                    <option value='0' data-id='$value->id' ".($value->iou_approval_status == 0 ? 'selected' : '').">Pending</option>
                    <option value='1' data-id='$value->id' ".($value->iou_approval_status == 1 ? 'selected' : '').">Approve</option>
                    <option value='2' data-id='$value->id' ".($value->iou_approval_status == 2 ? 'selected' : '').">Reject</option>
                    </select>";
                }elseif(auth()->user()->canany(['IOU Approve']) && $value->iou_approval_status == 0){
                    if(auth()->user()->canany(['IOU Self Approve']) && $value->total_amount <= 50000){
                        $row[] = "<select class='form-control iou_approval_status' id='iou_approval_status_.$value->id.' onchange='ChangeApprovalStatus(this.value,$value->id,`$value->iou_code`)'>
                        <option value='0' data-id='$value->id'>Pending</option>
                        <option value='1' data-id='$value->id'>Approve</option>
                        <option value='2' data-id='$value->id'>Reject</option>
                        </select>";
                    }elseif(auth()->user()->canany(['IOU Self Approve']) && in_array(auth()->user()->id,self::ALLOWED_USERS)){
                        $row[] = "<select class='form-control iou_approval_status' id='iou_approval_status_.$value->id.' onchange='ChangeApprovalStatus(this.value,$value->id,`$value->iou_code`)'>
                        <option value='0' data-id='$value->id'>Pending</option>
                        <option value='1' data-id='$value->id'>Approve</option>
                        <option value='2' data-id='$value->id'>Reject</option>
                        </select>";
                    }else{
                        if(auth()->user()->id != $value->created_by)
                        {
                            $row[] = "<select class='form-control iou_approval_status' id='iou_approval_status_.$value->id.' onchange='ChangeApprovalStatus(this.value,$value->id,`$value->iou_code`)'>
                            <option value='0' data-id='$value->id'>Pending</option>
                            <option value='1' data-id='$value->id'>Approve</option>
                            <option value='2' data-id='$value->id'>Reject</option>
                            </select>";
                        }else{
                            $row[] = $value->iou_approval_status == 0 ? "<span class='badge badge-warning'>Pending</span>" : ($value->iou_approval_status == 1 ? "<span class='badge badge-success'>Approved</span>" : "<span class='badge badge-danger'>Rejected</span>");
                        }
                    }

                }else{
                    $row[] = $value->iou_approval_status == 0 ? "<span class='badge badge-warning'>Pending</span>" : ($value->iou_approval_status == 1 ? "<span class='badge badge-success'>Approved</span>" : "<span class='badge badge-danger'>Rejected</span>");
                }

                $row[] = $value->status == 0 ? "<span class='badge badge-danger'>Pending</span>" : "<span class='badge badge-success'>Sent</span>";
                $row[] = $value->status == 1 ? ( $value->approval_status == 0 ? "<span class='badge badge-warning'>Pending</span>" : ($value->approval_status == 1 ? "<span class='badge badge-success'>Approved</span>" : "<span class='badge badge-danger'>Rejected</span>")) : '';
                $row[] = $value->approval_status == 1 && $value->cr_coa_id ? ($value->approved_date ? date('d-M-y',strtotime($value->approved_date)).'<br>'.date('h:i:s A',strtotime($value->approved_date)) : '') : '';
                $row[] = action_button($action);//custom helper function for action button
                $data[] = $row;
            }
            return $this->datatable_draw($request->input('draw'),$this->model->count_all(),
            $this->model->count_filtered(), $data);
        }
    }

    private function generateIOUNO()
    {
        $iou = DB::table('pms.iou')->orderByDesc('id')->first();
        $iou_no = 'IOU-'.date('y').'-01';
        if($iou)
        {
            $iou_no = 'IOU-'.date('y').'-'.sprintf("%02d", $iou->id+1);
        }
        if(DB::table('pms.iou')->where('iou_code',$iou_no)->exists())
        {
            return $this->generateIOUNO();
        }else{
            return $iou_no;
        }

    }

    private function generateLoanIOUNO($iouCode)
    {
        $iou_no = 'LOAN-'.date('y').'-'.$iouCode;
        if(DB::table('pms.iou')->where('iou_code',$iou_no)->exists())
        {
            $iouCode = $iouCode+1;
            return $this->generateLoanIOUNO($iouCode);
        }else{
            return $iou_no;
        }
    }

    public function store(Request $request)
    {
        $data['status'] = 'error';
        // dd($request->all());
        DB::beginTransaction();
        try {
            $iouCategory = 0;
            if(isset($request->iou_category) && $request->iou_category == 'true'){
                $iouCategory = 1;
            }
            $user_due = employee_due(auth()->user()->id);
            $iou_limit = auth()->user()->iou_limit ?? 0;
            if($iouCategory == 0){
                if(($request->total_amount+$user_due) > $iou_limit)
                {
                    $text = "Total IOU Limit is $iou_limit.";
                    if($user_due > 0)
                    {
                        $text .= " Your Previous due $user_due.";
                    }
                    $text .= "Your can create ".($iou_limit - $user_due)." amount IOU Now.";
                    $data['message'] = $text ;
                    return response()->json($data);
                }

                $request['total_amount'] = collect($request->form_data)->sum('amount');
                //dd($request->all());
                if(empty($request->update_id))
                {
                    $iou_code = $this->generateIOUNO();
                    $cost_center = CostCentre::where(['hr_unit_id'=>$request->hr_unit_id,'hr_department_id'=>auth()->user()->employee->as_department_id])->first();
                    //dd($request->all());
                    $iou = IOU::create(collect($request->all())->only(['iou_date','total_amount','remarks'])->merge([
                        'iou_code'=>$iou_code,
                        'hr_unit_id'=>$request->hr_unit_id,
                        'cost_center_id'=>$cost_center ? $cost_center->id : '',
                        'created_by'=>auth()->user()->id,
                        'employee_id'=>auth()->user()->id,
                    ])->all());
                    $iou_data = IOU::with('po')->findOrFail($iou->id);
                }else{
                    $iou_data = IOU::with('po')->findOrFail($request->update_id);
                    //dd($request->all());
                    $iou_data->update(collect($request->all())->only(['iou_date','total_amount','remarks','hr_unit_id'])->merge(['updated_by'=>auth()->user()->id])->all());
                }
                if($iou_data)
                {
                    $iou_po_old_list = collect($iou_data->po)->pluck('id')->all();
                    $iou_po_new_list = collect($request->form_data)->pluck('po_id')->all();
                    $iou_po_removed_list = array_diff($iou_po_old_list,$iou_po_new_list);
                    if($request->has('form_data') && count($request->form_data) > 0)
                    {
                        $po_data = [];
                        foreach ($request->form_data as $key => $value) {
                            if(isset($value['po_id']) && isset($value['qty']) && $value['amount'] > 0)
                            {
                                $po_data[$value['po_id']] = ['qty'=>$value['qty'],'amount'=>$value['amount']];
                            }
                        }
                        if(count($po_data) > 0)
                        {
                            $iou_data->po()->sync($po_data);
                        }
                        DB::table('pms.purchase_orders')->whereIn('id',$iou_po_new_list)->update(['iou_id'=>$iou_data->id]);
                    }
                    if(count($iou_po_removed_list) > 0)
                    {
                        DB::table('pms.purchase_orders')->whereIn('id',$iou_po_removed_list)->update(['iou_id'=>NULL]);
                    }
                    if(empty($request->update_id))
                    {
                        $reportingID = auth()->user()->employee->reporting_to;
                        if($reportingID)
                        {
                            $user = User::where('associate_id',$reportingID)->first();
                            if($user)
                            {
                                $message= '<span class="notification-links" data-src="'.url('pms/iou').'" data-title="IOU Details">IOU No:'.$iou_data->iou_code.'.Waiting for Approval.</span>';
                                CreateOrUpdateNotification('',$user->id,$message,'unread','send-to-finance','');
                            }
                        }
                    }

                    $data['status'] = 'success';
                    $data['message'] = 'Data Has Been Saved';
                }else{
                    $data['message'] = 'Failed To Save Data';
                }
            }else{
                if(!isset($request->id) || $request->id == null){
                    $data['message'] = "Employee selected issue, please search and selected again";
                    return response()->json($data);
                }
                $totalLoanAmount = collect($request->form_data)->sum('amount')??0;
                if($totalLoanAmount == 0){
                    $data['message'] = "The loan amount must be greater than 0.";
                    return response()->json($data);
                }
                $iouCodeData = DB::table('pms.iou')->where('iou_category', 1)->orderByDesc('id')->pluck('iou_code')->first();
                if ($iouCodeData != null) {
                    $iouCodeParts = explode('-', $iouCodeData);
                    $lastPart = end($iouCodeParts);
                    $iouCodeExists = is_numeric($lastPart) ? $lastPart + 1 : 1;
                    $iouCode = str_pad($iouCodeExists, 2, '0', STR_PAD_LEFT);
                } else {
                    // Default if no previous code exists
                    $iouCode = '01';
                }
                $iou_code = $this->generateLoanIOUNO($iouCode);
                $cost_center = CostCentre::where(['hr_unit_id'=>$request->hr_unit_id,'hr_department_id'=>auth()->user()->employee->as_department_id])->first();

                $iou = IOU::create(collect($request->all())->only(['iou_date','remarks'])->merge([
                    'iou_code'=>$iou_code,
                    'hr_unit_id'=>$request->hr_unit_id,
                    'total_amount'=>$totalLoanAmount,
                    'cost_center_id'=>$cost_center ? $cost_center->id : '',
                    'created_by'=>auth()->user()->id,
                    'employee_id'=>$request->id,
                    'iou_category'=>$iouCategory,
                ])->all());

                if(empty($request->update_id))
                {
                    $reportingID = auth()->user()->employee->reporting_to;
                    if($reportingID)
                    {
                        $user = User::where('associate_id',$reportingID)->first();
                        if($user)
                        {
                            $message= '<span class="notification-links" data-src="'.url('pms/iou').'" data-title="IOU Details">IOU No:'.$iou_code.'.Waiting for Approval.</span>';
                            CreateOrUpdateNotification('',$user->id,$message,'unread','send-to-finance','');
                        }
                    }
                }
                $data['status'] = 'success';
                $data['message'] = 'Data Has Been Saved';
            }

            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    public function show(int $id)
    {
        $data['status'] = 'error';
        try {
            $data['iou'] = IOU::with(['po','employee','iou_approver','unit', 'receiver'])->findOrFail($id);
            if($data['iou'] && $data['iou']->employee && $data['iou']['iou_category'] == '1'){
                $employee = DB::table('hr_as_basic_info')->select('as_name', 'associate_id', 'as_department_id', 'as_designation_id')->where('associate_id', $data['iou']->employee->associate_id)->first();
                $data['iou']['name'] = $employee->as_name??null;
                $data['iou']['associate_id'] = $employee->associate_id??null;
                $data['iou']['department'] = department_by_id()[$employee->as_department_id]['hr_department_name']??null;
                $data['iou']['designation'] = designation_by_id()[$employee->as_designation_id]['hr_designation_name']??null;
            }

            if($data['iou'])
            {
                $data['status'] = 'success';
            }
        } catch (\Throwable $th) {
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    public function change_approval_status($id,Request $request)
    {
        $data['status'] = 'error';
        try {
            $status = $request->status;
            $iou = IOU::find($id);

            if($iou->iou_category == 0){
                $user_due = employee_due($iou->created_by);
                $iou_limit = User::find($iou->created_by)->iou_limit ?? 0;
                if(($iou->total_amount+$user_due) > $iou_limit)
                {
                    $text = "Total IOU Limit is $iou_limit.";
                    if($user_due > 0)
                    {
                        $text .= " Your Previous due $user_due.";
                    }
                    $text .= "Your can create ".($iou_limit - $user_due)." amount IOU Now.";
                    $data['message'] = $text ;
                    return response()->json($data);
                }
            }

            $iou->iou_approval_status = $status;
            $iou->iou_approved_by = auth()->user()->id;
            if($iou->iou_approval_status == 1)
            {
                $iou->status = 1;
                $iou->finance_sent_dt = date('Y-m-d H:i:s');
                if(auth()->user()->canany(['Finance IOU Approve']) && !auth()->user()->hasRole('Super Admin'))
                {
                    $iou->approval_status = 1;
                    $iou->approved_date = date('Y-m-d H:i:s');
                    $iou->approved_by = auth()->user()->id;
                }
            }

            if($iou->update())
            {
                if(!auth()->user()->canany(['Finance IOU Approve']))
                {
                    if($iou->iou_approval_status == 1 && $iou->status = 1)
                    {
                        $users = User::permission('Finance IOU Approve')->get();
                        if(!$users->isEmpty())
                        {
                            $message= '<span class="notification-links" data-src="'.url('accounting/iou-list').'" data-title="IOU Details">IOU No:'.$iou->iou_code.'.Waiting for Approval.</span>';
                            foreach ($users as $user) {
                                CreateOrUpdateNotification('',$user->id,$message,'unread','send-to-finance','');
                            }
                        }
                    }
                }

                $data['status'] = 'success';
                $data['message'] = $iou->iou_approval_status == 1 ? 'Approved and sent to finance department' : 'Rejected successfully';
            }else{
                $data['message'] = 'Failed!';
            }
        } catch (\Throwable $th) {
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    public function ijo_list(Request $request)
    {
        $iou_id = $request->iou_id;
        $po_list = DB::table('pms.purchase_orders as po')
        ->join('pms.quotations as q','po.quotation_id','q.id')
        ->select('po.id','po.reference_no',DB::raw("DATE_FORMAT(po.po_date,'%d-%b-%y') as po_date"),'po.gross_price as amount',
        DB::raw("(SELECT SUM(qi.qty) FROM pms.quotations_items as qi WHERE qi.quotation_id = q.id) as qty"))
        ->where('q.type','direct-purchase')
        ->whereNull('po.iou_id')
        ->get();
        if($iou_id)
        {
            $iou_po_list = DB::table('pms.purchase_orders as po')
            ->join('pms.quotations as q','po.quotation_id','q.id')
            ->join('pms.iou_po as ipo','po.id','ipo.po_id')
            ->select('po.id','po.reference_no','po.po_date','ipo.amount','ipo.qty')
            ->where('q.type','direct-purchase')
            ->where('po.iou_id',$iou_id)
            ->get();
            $po_list = collect($po_list)->merge($iou_po_list)->values();
        }
        return response()->json($po_list);
    }

    public function employee_due()
    {
        $id = auth()->user()->id;
        $previous_data = DB::table('pms.employee_ledgers')
                                            ->selectRaw('SUM(debit) - SUM(credit) as balance')
                                            ->when($id,function($q) use ($id){
                                                $q->where('employee_id',$id);
                                            })
                                            ->groupBy('employee_id')
                                            ->first();
        return $previous_data ? $previous_data->balance : 0;
    }

    public function employeeSearch(Request $request)
    {
        $input = $request->all();
        $data = array();
        if(!empty($input['keyvalue'])){
            $queryData = DB::table('users AS u')
                ->select('u.id', 'b.as_id', 'b.associate_id','b.as_name','b.as_designation_id','b.as_department_id')
                ->where('b.as_status', '!=', 0)
                ->join('hr_as_basic_info as b', 'u.associate_id', 'b.associate_id')
                ->whereIn('b.as_location', auth()->user()->location_permissions())
                ->whereIn('b.as_unit_id', auth()->user()->unit_permissions())
                ->where(function ($query) use ($input) {
                    $query->where('b.associate_id', 'LIKE', '%' . $input['keyvalue'] . '%')
                        ->orWhere('b.as_name', 'LIKE', '%' . $input['keyvalue'] . '%');
                });

            $getEmployee = $queryData->limit(10)->get();
            // dd($getEmployee);
            $getDepartment = department_by_id();
            $getDesignation = designation_by_id();
            foreach ($getEmployee as $emp) {
                $empAdjust = (object)[];
                $empAdjust->id = $emp->id;
                $empAdjust->as_id = $emp->as_id;
                $empAdjust->associate_id = $emp->associate_id;
                $empAdjust->name = $emp->as_name;
                $empAdjust->designation = $getDesignation[$emp->as_designation_id]['hr_designation_name']??'';
                $empAdjust->department = $getDepartment[$emp->as_department_id]['hr_department_name']??'';
                $empAdjust->label = $emp->as_name.'-'.$emp->associate_id.'-'.$empAdjust->department;
                $data[] = $empAdjust;
            }
        }
        return $data;
    }
}
