<?php
namespace App\Http\Controllers\Myaccounting;

use App\User;
use App\Models\Hr\Unit;
use Illuminate\Http\Request;
use App\Models\PmsModels\IOU;
use Illuminate\Support\Facades\DB;
use App\Models\PmsModels\BillingMaster;
use App\Http\Controllers\BaseController;
use App\Models\PmsModels\EmployeeLedger;
use App\Services\Finance\FinanceService;
use App\Models\PmsModels\BillIOUAdjustment;
use App\Models\PmsModels\Accounts\BillAdjustment;

class BillingAdjustmentController extends BaseController
{
    protected $model;
    protected $financeService;

    public function __construct(BillIOUAdjustment $model,FinanceService $financeService)
    {
        $this->model = $model;
        $this->financeService = $financeService;
        ini_set('zlib.output_compression', 1);
    }

    public function index()
    {
        if(auth()->user()->canany(['Bill Adjustment']))
        {
            $data['title'] = 'Bill Adjustment List';
            $data['units'] = Unit::select('hr_unit_id','hr_unit_name')->where('hr_unit_id','<>',5)->get();
            $data['users'] = User::join('hr_as_basic_info','users.associate_id','hr_as_basic_info.associate_id')
            ->join('hr_department','hr_as_basic_info.as_department_id','hr_department.hr_department_id')
            ->selectRaw("users.id,CONCAT(CONCAT(users.name,'(',users.associate_id),') | ',hr_department.hr_department_name) as name")->get();
            return view('accounting.backend.pages.bill-adjustment.index',$data);
        }else{
            return redirect()->back()->with('Unauthorized');
        }

    }

    public function dataTable(Request $request)
    {
        if($request->ajax()){
            // dd($request->all());
            if (!empty($request->po_no)) {
                $this->model->setPoNo($request->po_no);
            }
            if (!empty($request->grn_no)) {
                $this->model->setGrnNo($request->grn_no);
            }
            if (!empty($request->challan_no)) {
                $this->model->setChallanNo($request->challan_no);
            }
            if (!empty($request->bill_no)) {
                $this->model->setBillNo($request->bill_no);
            }
            if (!empty($request->bill_from_date)) {
                $this->model->setBillFromDate($request->bill_from_date);
            }
            if (!empty($request->bill_to_date)) {
                $this->model->setBillToDate($request->bill_to_date);
            }
            if (!empty($request->status)) {
                $this->model->setStatus($request->status);
            }
            if (!empty($request->payment_status)) {
                $this->model->setPaymentStatus($request->payment_status);
            }
            if (!empty($request->created_by)) {
                $this->model->setCreatedBy($request->created_by);
            }
            if (!empty($request->audited_by)) {
                $this->model->setAuditedBy($request->audited_by);
            }
            if (!empty($request->bill_amount)) {
                $this->model->setBillAmount($request->bill_amount);
            }
            if (!empty($request->bill_min_amount)) {
                $this->model->setBillMinAmount($request->bill_min_amount);
            }
            if (!empty($request->bill_max_amount)) {
                $this->model->setBillMaxAmount($request->bill_max_amount);
            }
            if (!empty($request->supplier_id)) {
                $this->model->setSupplierID($request->supplier_id);
            }
            if (!empty($request->unit_id)) {
                $this->model->setUnitID($request->unit_id);
            }

            $this->set_datatable_default_properties($request);//set datatable default properties
            $list = $this->model->getDatatableList();//get table data
            $data = [];
            $no = $request->input('start');
            foreach ($list as $value) {
                $action = '';
                $no++;
                $row = [];

                if(auth()->user()->canany(['Bill Approval Finance']) && empty($value->finance_hod_id))
                {
                    $row[] = '<div class="custom-control custom-checkbox">
                        <input type="checkbox" value="'.($value->id).'"
                        class="custom-control-input select_data" data-index="'.$no.'" onchange="select_single_item()" id="checkbox'.$value->id.'">
                        <label class="custom-control-label" for="checkbox'.$value->id.'"></label>
                    </div>';
                }else{
                    if(auth()->user()->canany(['Bill Adjustment Edit'])){
                        if($value->finance_hod_id && $value->settled_by)
                        {
                            $row[] = '';
                        }else{
                            $row[] = '<div class="custom-control custom-checkbox">
                                        <input type="checkbox" value="'.($value->id).'"
                                        class="custom-control-input select_data" data-index="'.$no.'" onchange="select_single_item()" id="checkbox'.$value->id.'">
                                        <label class="custom-control-label" for="checkbox'.$value->id.'"></label>
                                    </div>';
                        }
                    }else{
                        $row[] = '';
                    }
                }


                $row[] = $no;
                $row[] = optional($value->ijo->unit)->hr_unit_short_name;
                $row[] = '<a href="javascript:void(0)" onclick="billDetails('.$value->id.')"  class="font-weight-bold text-success font-weight-bold">'.$value->bill_no.'</a>';
                $row[] = $value->bill_date ? date('d-M-y', strtotime($value->bill_date)) : '';
                $row[] =  '<a href="javascript:void(0)" onclick="purchaseOrderDetails($(this))" class="font-weight-bold text-primary"
                data-src="'.route('pms.purchase.order-list.show',$value->po_id).'">'.optional($value->ijo)->reference_no.'</a>';
                $row[] = optional($value->ijo->iou)->iou_code;

                $row[] = $value->bill_amount;
                $row[] = $value->creator->name.'<br>('.$value->creator->associate_id.')';
                $row[] = $value->audit_hod_id ? ($value->auditor_head->name.'<br>'.$value->auditor_head->associate_id) : ($value->audited_by ? $value->auditor->name.'<br>('.$value->auditor->associate_id.')' : '');
                if(auth()->user()->hasRole('Super Admin') || auth()->user()->canany(['Bill Approval Finance']))
                {
                    if(empty($value->finance_hod_id))
                    {
                        $row[] = "<select class='form-control approval_status' id='approval_status_.$value->id.' onchange='ChangeApprovalStatus(this.value,$value->id,`$value->bill_no`)'>
                        <option value=''>Pending</option>
                        <option value='1' data-id='$value->id'>Approve</option>
                        <option value='2' data-id='$value->id'>Reject</option>
                        </select>";
                    }else{
                        if($value->finance_status == 0)
                        {
                            $row[] = "<span class='btn btn-sm btn-outline-warning'>Pending</span>";
                        }elseif ($value->finance_status == 1) {
                            $row[] = "<span class='btn btn-sm btn-outline-primary' data-id='" . $value->id . "' data-bill='".$value->bill_no."'>Approved</span>";
                        }elseif ($value->finance_status == 2) {
                            $row[] = "<span class='btn btn-sm btn-outline-success' data-id='" . $value->id . "' data-bill='".$value->bill_no."'>Rejected</span>";
                        }
                    }
                }else{
                    if($value->finance_status == 0)
                    {
                        $row[] = "<span class='btn btn-sm btn-outline-warning'>Pending</span>";
                    }elseif ($value->finance_status == 1) {
                        $row[] = "<span class='btn btn-sm btn-outline-primary' data-id='" . $value->id . "' data-bill='".$value->bill_no."'>Approved</span>";
                    }elseif ($value->finance_status == 2) {
                        $row[] = "<span class='btn btn-sm btn-outline-success' data-id='" . $value->id . "' data-bill='".$value->bill_no."'>Rejected</span>";
                    }
                }
                if($value->payment_status == 0)
                {
                    $row[] = "<span class='btn btn-sm btn-outline-danger'>Not Adjusted</span>";
                }else {
                    $row[] = "<span class='btn btn-sm btn-outline-success'>Adjusted</span>";
                }
                $data[] = $row;
            }
            return $this->datatable_draw($request->input('draw'),$this->model->count_all(),
            $this->model->count_filtered(), $data);
        }
    }

    public function updateFinanceStatus(Request $request)
    {
        $data['status'] = 'error';
        DB::beginTransaction();
        try {
            $total_bill = count($request->ids);
            $updated_bill = 0;
            $billingMasters = $this->model->whereIn('id',$request->ids)->get();
            foreach ($billingMasters as $bill) {
                $history = json_decode($bill->history);
                $history[] = (Object)[
                    'status' => $request->finance_status == 1 ? 2 : 3,
                    'name' => auth()->user()->name.' ('.auth()->user()->associate_id.')',
                    'remarks' => '',
                    'message' => 'Finance HOD '.($request->finance_status == 1 ? 'Approved' : 'Rejected'),
                    'date' => date('d-M-Y h:i:s A')
                ];
                $updated = $this->model->find($bill->id)->update(['finance_status'=>$request->finance_status,'finance_hod_id'=>auth()->user()->id,'history'=>json_encode($history)]);
                if($updated)
                {
                    $updated_bill++;
                }
            }
            if($total_bill == $updated_bill)
            {
                $data['status'] = 'success';
                $data['message'] = $request->finance_status == 1 ? 'All Bills Approved' : 'All Bills Rejected';
            }else{
                $data['message'] = 'Failed';
            }
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    public function bill_info(Request $request)
    {
        $data['status'] = 'error';
        $bills = $this->model->with(['creator','ijo.iou'])->whereIn('id',$request->ids)->get();
        $creator = collect($bills)->pluck('created_by')->unique()->values()->all();
        if(count($creator) > 1)
        {
            $data['message'] = 'Bill creator must be same';
        }else{
            $employee = collect($bills)->first()->creator;
            $data['status'] = 'success';
            $data['bills'] = $bills;
            $data['employee'] = $employee->name.' ('.$employee->associate_id.')';
            $data['ledger'] = EmployeeLedger::where('employee_id',$creator[0])->selectRaw("SUM(debit) - SUM(credit) as amount")->first();
            $data['iou_list'] = IOU::where([['employee_id',$creator[0]],['aj_status','<>',2]])->whereNotNull('paid_by')
            ->select('id','iou_code',DB::raw("total_amount - IFNULL(total_rcvd_amount,0) as due_amount"))
            ->get();
        }
        return response()->json($data);
    }

    public function store(Request $request)
    {
        $data['status'] = 'error';
        DB::beginTransaction();
        try {

            $total_adjusted_amount = 0;
            $billAmount = $request->total_bill_amount;
            $receivableAmount = $request->total_receivable_amount ?? 0;
            $payableAmount = $request->total_payable_amount ?? 0;
            $bills = $this->model->with(['creator','ijo'])->whereIn('id',$request->bills)->get();
            $ijo_no = implode(', ',collect($bills)->map(function($q){
                return ['ijo_no' => $q->ijo->reference_no];
            })->pluck('ijo_no')->all());
            $employee = collect($bills)->first()->creator;
            $created_by = collect($bills)->first()->created_by;
            $cost_center_id = collect($bills)->first()->ijo->cost_centre_id;
            $default_coa = accountDefaultSettings();
            $grir_acc_id  = $default_coa['grir_account'];
            $cash_acc_id  = $default_coa['cash_in_hand_account'];
            $emp_adv_acc_id  = $default_coa['emp_adv_coa'];
            $rate = getExchangeRates(1, date('Y-m-d H:i:s'), date('Y-m-d H:i:s'));
            $exchangeRateId = isset($rate['rate']->id) ? $rate['rate']->id : false;
            if($request->type == 3)
            {
                $bill_list = [];
                foreach ($bills as $bill) {
                    $billData = $this->model->find($bill->id);
                    $history = json_decode($billData->history);
                    $history[] = (Object)[
                        'status' => 1,
                        'name' => auth()->user()->name.' ('.auth()->user()->associate_id.')',
                        'remarks' => $request->remarks ?? '',
                        'message' => 'Finance bill adjustment done',
                        'date' => date('d-M-Y h:i:s A')
                    ];
                    $bill_list[] = [
                        'bill_id' => $bill->id,
                        'bill_no' => $bill->bill_no,
                        'amount' => $bill->bill_amount,
                    ];
                    $billData->update(['paid_amount'=>$billData->bill_amount,'payment_status'=>'2','history'=>json_encode($history),'settled_by'=>auth()->user()->id]);
                }
                $bill_adjustment = BillAdjustment::create([
                    'code' => date('ymdHis').rand(11,99),
                    'type' => $request->type,
                    "total_bill_amount" => $request->total_bill_amount,
                    "total_iou_amount" => $request->type == 3 ? 0 : $request->total_iou_amount,
                    "total_receivable_amount" => $request->type == 3 ? 0 : $request->total_receivable_amount,
                    "total_payable_amount" => $request->total_payable_amount,
                    "bills" => json_encode($bill_list),
                    "iou" => json_encode([]),
                    "created_by" => auth()->user()->id,
                ]);

                $json_data = (object)[
                    'source_point' => 'BILL IOU ADJUSTMENT',
                    'show_json_data' => 1,
                    'details' => [
                        ['key'=> 'BILL NO.','value'=> implode(', ',collect($bills)->pluck('bill_no')->all())],
                        ['key'=> 'IJO NO.','value'=> $ijo_no],
                        ['key'=> 'EMPLOYEE','value'=> $employee->name.' ['.$employee->associate_id.']'],
                        ['key'=> 'BILL AMOUNT','value'=> 'BDT '.number_format($request->total_bill_amount,2,'.',',')],
                    ],
                    'subject_id' => $bill_adjustment->id,
                    'subject_type' => 'bill_cash_adjustment'
                ];

                $item_data = [];
                array_push($item_data, [
                    'cost_centre_id' => $cost_center_id,
                    'chart_of_account_id' => $grir_acc_id,
                    'debit' => $request->total_bill_amount,
                    'credit' => 0,
                    'narration' => "BILL :: GR/IR",
                    'type' => 'bill_cash_adjustment',
                    'source' => $bill_adjustment->id,
                ]);
                array_push($item_data, [
                    'cost_centre_id' => $cost_center_id,
                    'chart_of_account_id' => $cash_acc_id ,
                    'debit' => 0,
                    'credit' => $payableAmount,
                    'narration' => "Bill cash adjustment :: cash paid to  ". $employee->name.' ['.$employee->associate_id.']',
                    'type' => 'bill_cash_adjustment',
                    'source' => $bill_adjustment->id
                ]);
                $journal = $this->financeService->saveLedgerEntries(5, date('Y-m-d H:i:s'), 1, '', 'Bill Cash Adjustment', $item_data,$exchangeRateId, 0, 0, 0, $cost_center_id, $json_data);
                if($journal['success'] == true)
                {
                    $data['status'] = 'success';
                    $data['message'] = 'Bills successfully adjusted';
                }else{
                    DB::rollback();
                    $data['message'] = 'Failed to create bill journal!';
                    return response()->json($data);
                }
            }else{
                if(isset($request->iou_id) && count($request->iou_id) > 0 && $request->type == 2)
                {
                    $iou_list = IOU::whereIn('id',$request->iou_id)->where('aj_status','<>',2)->whereNotNull('paid_by')->orderBy('id','asc')->get();
                }else{
                    $iou_list = IOU::where([['employee_id',$created_by],['aj_status','<>',2]])->whereNotNull('paid_by')->orderBy('id','asc')->get();
                }
                if(!$iou_list->isEmpty())
                {
                    $adjusted_ious = [];
                    foreach ($iou_list as $key => $iou) {
                        if($billAmount > 0)
                        {
                            $billAmount = $billAmount + (isset($request->total_receivable_amount) ? $receivableAmount : 0);
                            $iou_data = IOU::find($iou->id);
                            $iou_due_amount = $iou->total_amount - ($iou_data->total_rcvd_amount ?? 0);
                            $adjusted_amount = $iou_due_amount == $billAmount ? $billAmount : ($iou_due_amount > $billAmount ? $billAmount : $iou_due_amount);
                            $billAmount -= $adjusted_amount;
                            $total_adjusted_amount += $adjusted_amount;
                            $iou_data->total_rcvd_amount += $adjusted_amount;
                            $iou_data->aj_status = $iou_data->total_rcvd_amount == $iou_data->total_amount ? 2 : 1;//1=Partial,2=Full
                            $iou_data->save();
                            $adjusted_ious[] = [
                                'iou_id' => $iou_data->id,
                                'iou_code' => $iou_data->iou_code,
                                'amount' => $adjusted_amount
                            ];
                        }else{
                            break;
                        }

                    }

                    if($total_adjusted_amount <= 0)
                    {
                        DB::rollback();
                        $data['message'] = 'System error!';
                        return response()->json($data);
                    }else{
                        $bill_list = [];
                        foreach ($bills as $bill) {
                            $billData = $this->model->find($bill->id);
                            $history = json_decode($billData->history);
                            $history[] = (Object)[
                                'status' => 1,
                                'name' => auth()->user()->name.' ('.auth()->user()->associate_id.')',
                                'remarks' => $request->remarks ?? '',
                                'message' => 'Finance IOU adjustment done',
                                'date' => date('d-M-Y h:i:s A')
                            ];
                            $bill_list[] = [
                                'bill_id' => $bill->id,
                                'bill_no' => $bill->bill_no,
                                'amount' => $bill->bill_amount,
                            ];
                            $billData->update(['paid_amount'=>$billData->bill_amount,'payment_status'=>'2','history'=>json_encode($history),'settled_by'=>auth()->user()->id]);
                        }

                        $bill_adjustment = BillAdjustment::create([
                            'code' => date('ymdHis').rand(11,99),
                            'type' => $request->type,
                            "total_bill_amount" => $request->total_bill_amount,
                            "total_iou_amount" => $request->total_iou_amount,
                            "total_receivable_amount" => $request->total_receivable_amount,
                            "total_payable_amount" => $request->total_payable_amount,
                            "bills" => json_encode($bill_list),
                            "iou" => json_encode($adjusted_ious),
                            "created_by" => auth()->user()->id,
                        ]);


                        $json_data = (object)[
                            'source_point' => 'BILL IOU ADJUSTMENT',
                            'show_json_data' => 1,
                            'details' => [
                                ['key'=> 'BILL NO.','value'=> implode(', ',collect($bills)->pluck('bill_no')->all())],
                                ['key'=> 'IJO NO.','value'=> $ijo_no],
                                ['key'=> 'IOU NO.','value'=> implode(', ',collect($adjusted_ious)->pluck('iou_code')->all())],
                                ['key'=> 'EMPLOYEE','value'=> $employee->name.' ['.$employee->associate_id.']'],
                                ['key'=> 'BILL AMOUNT','value'=> 'BDT '.number_format($request->total_bill_amount,2,'.',',')],
                            ],
                            'subject_id' => $bill_adjustment->id,
                            'subject_type' => 'bill_iou_adjustment'
                        ];

                        $item_data = [];
                        array_push($item_data, [
                            'cost_centre_id' => $cost_center_id,
                            'chart_of_account_id' => $grir_acc_id,
                            'debit' => $request->total_bill_amount,
                            'credit' => 0,
                            'narration' => "BILL IOU :: GR/IR Adjustment ",
                            'type' => 'bill_iou_adjustment',
                            'source' => $bill_adjustment->id,
                        ]);
                        if($payableAmount > 0)
                        {
                            array_push($item_data, [
                                'cost_centre_id' => $cost_center_id,
                                'chart_of_account_id' =>  $emp_adv_acc_id,
                                'debit' => 0,
                                'credit' => $total_adjusted_amount,
                                'narration' => "BILL IOU adjustment:: employee ". $employee->name.' ['.$employee->associate_id.']',
                                'type' => 'bill_iou_adjustment',
                                'source' => $bill_adjustment->id,
                            ]);
                            array_push($item_data, [
                                'cost_centre_id' => $cost_center_id,
                                'chart_of_account_id' => $cash_acc_id ,
                                'debit' => 0,
                                'credit' => $payableAmount,
                                'narration' => "Bill IOU adjustment :: cash paid to  ". $employee->name.' ['.$employee->associate_id.']',
                                'type' => 'bill_iou_adjustment',
                                'source' => $bill_adjustment->id
                            ]);
                        }elseif($receivableAmount > 0){
                            array_push($item_data, [
                                'cost_centre_id' => $cost_center_id,
                                'chart_of_account_id' =>  $emp_adv_acc_id,
                                'debit' => 0,
                                'credit' => $total_adjusted_amount,
                                'narration' => "BILL IOU adjustment :: employee ". $employee->name.' ['.$employee->associate_id.']',
                                'type' => 'bill_iou_adjustment',
                                'source' => $bill_adjustment->id,
                            ]);
                            array_push($item_data, [
                                'cost_centre_id' => $cost_center_id,
                                'chart_of_account_id' => $cash_acc_id ,
                                'debit' => $receivableAmount,
                                'credit' => 0,
                                'narration' => "BILL IOU adjustment :: cash received from ". $employee->name.' ['.$employee->associate_id.']',
                                'type' => 'bill_iou_adjustment',
                                'source' => $bill_adjustment->id
                            ]);

                        }else{
                            array_push($item_data, [
                                'cost_centre_id' => $cost_center_id,
                                'chart_of_account_id' => $emp_adv_acc_id,
                                'debit' => 0,
                                'credit' => $total_adjusted_amount,
                                'narration' => "BILL IOU :: Employee Adjustment  ". $employee->name.' ['.$employee->associate_id.']',
                                'type' => 'bill_iou_adjustment',
                                'source' => $bill_adjustment->id
                            ]);
                        }
                        $journal = $this->financeService->saveLedgerEntries(5, date('Y-m-d H:i:s'), 1, '', 'Bill IOU Adjustment', $item_data,$exchangeRateId, 0, 0, 0, $cost_center_id, $json_data);
                        if($journal['success'] == true)
                        {
                            EmployeeLedger::create([
                                'employee_id' => $created_by,
                                'date' => date('Y-m-d'),
                                'debit' => 0,
                                'credit' => $total_adjusted_amount,
                                'payment_type' => 'cash',
                                'payment_details' => 'Bill IOU Adjustment',
                                'notes' =>  $request->remarks ? $request->remarks : 'IOU '.implode(', ',collect($adjusted_ious)->pluck('iou_code')->all()).' adjusted',
                                'bank_account_id' => 0,
                                'exchange_rate_id' => $exchangeRateId,
                                'subject_type' => 'App\Models\PmsModels\IOU',
                                'subject_id'   => $iou_data->id,
                                'entry_id' => $journal['entry']->id
                            ]);
                            $data['status'] = 'success';
                            $data['message'] = 'Bills IOU successfully adjusted';
                        }else{
                            DB::rollback();
                            $data['message'] = 'Failed to create bill journal!';
                            return response()->json($data);
                        }

                    }
                }else{
                    $data['message'] = 'IOU Data Not Found!';
                }
            }
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

}
