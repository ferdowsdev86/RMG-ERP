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
use App\Models\PmsModels\Accounts\ChartOfAccount;
use App\Models\PmsModels\Accounts\CostCentre;
use App\Models\PmsModels\HrDepartment;

class BillingAdjustmentController extends BaseController
{
    protected $model;
    protected $financeService;

    public function __construct(BillIOUAdjustment $model,FinanceService $financeService)
    {
        $this->model = $model;
        $this->financeService = $financeService;
        ini_set('zlib.output_compression', 1);
        ini_set('max_execution_time', 1500);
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
            $data['cash_ledgers'] = get_cash_ledgers();
            return view('accounting.backend.pages.bill-adjustment.index',$data);
        }else{
            return redirect()->back()->with('Unauthorized');
        }

    }

    public function dataTable(Request $request)
    {
        if($request->ajax()){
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
            if (!empty($request->finance_status)) {
                $this->model->setFinanceStatus($request->finance_status);
            }
            if (!empty($request->adjustment_status)) {
                $this->model->setAdjustmentStatus($request->adjustment_status);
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
                $row[] = isset($value->ijo) ? optional($value->ijo->unit)->hr_unit_short_name : "N//a";
                $row[] = '<a href="javascript:void(0)" onclick="billDetails('.$value->id.')"  class="font-weight-bold text-success font-weight-bold">'.$value->bill_no.'</a>';
                $row[] = $value->bill_date ? date('d-M-y', strtotime($value->bill_date)) : '';
                $row[] =  '<a href="javascript:void(0)" onclick="purchaseOrderDetails($(this))" class="font-weight-bold text-primary"
                data-src="'.url('/pms/purchase/order-list/'.$value->po_id.'/show').($value->po_amend_id ? '?amend_id='.$value->po_amend_id : '').'">'.optional($value->ijo)->reference_no.($value->po_amend_id ? ' Amend-'.optional($value->po_amend)->amend_no : '').'</a>';
                $row[] = isset($value->ijo) ? optional($value->ijo->iou)->iou_code : '';

                $row[] = $value->bill_amount;
                $row[] = $value->creator->name;
                $row[] = $value->audit_hod_id ? optional($value->auditor_head)->name : ($value->audited_by ? optional($value->auditor)->name : '');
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
                $row[] = isset($value->ijo) && $value->ijo->type == 1 ? "<span class='btn btn-sm btn-outline-primary'>Regular</span>" : "<span class='btn btn-sm btn-outline-warning'>Service</span>";
                $row[] = $value->payment_status == 0 ? "<span class='btn btn-sm btn-outline-danger'>Not Adjusted</span>" : ($value->payment_status == 1 ? "<span class='btn btn-sm btn-outline-warning'>Partially Adjusted</span>" : "<span class='btn btn-sm btn-outline-success'>Adjusted</span>");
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
        $bills = $this->model->with(['creator','ijo.iou','ijo.unit'])->whereIn('id',$request->ids)->get();

        $creator = collect($bills)->pluck('created_by')->unique()->values()->all();
        if(count($creator) > 1)
        {
            $data['message'] = 'Bill creator must be same';
        }else{
            $mixedBillExistCheck = $bills->map(function($q){
                return $q->ijo->type;
            })->unique()->filter()->all();
            if(count($mixedBillExistCheck) > 1){
                $data['message'] = 'The service bill must be adjusted separately.';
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
        }
        return response()->json($data);
    }

    public function store(Request $request)
    {
        $data['status'] = 'error';
        DB::beginTransaction();
        try {
            $total_adjusted_amount = 0;
            $billAmount = $request->sub_total_amount;
            $receivableAmount = $request->total_receivable_amount ?? 0;
            $payableAmount    = $request->total_payable_amount ?? 0;
            $unit_wise_bills = collect($request->bills)->sortBy('unit_id')->groupBy('unit_id')->map(function($q){
                return $q->keyBy('id');
            });

            $bills = $this->model->with(['creator','ijo'])->whereIn('id',collect($request->bills)->pluck('id')->all())->get();
            if($bills->where('payment_status',2)->count() > 0)
            {
                DB::rollback();
                $data['message'] = implode(', ',collect($bills)->where('payment_status',2)->pluck('bill_no')->all())." this bills already settled. Refresh page.";
                return response()->json($data);
            }else{
                $ijoData = collect($bills)->map(function($q){
                    return ['ijo_no' => $q->ijo->reference_no,'type' => $q->ijo->type];
                });
                $type = $ijoData->where('type',2)->count();
                $ijo_no = implode(', ',$ijoData->pluck('ijo_no')->all());
                $employee = collect($bills)->first()->creator;
                $created_by = collect($bills)->first()->created_by;
                $department_id = User::with('employee')->find($created_by)->employee->as_department_id;
                $default_coa = accountDefaultSettings();
                $grir_acc_id  = $default_coa['grir_account'];
                $cash_acc_id  = $request->cash_ledger; //$default_coa['cash_in_hand_account'];
                //dd($cash_acc_id);
                $emp_adv_acc_id  = $default_coa['emp_adv_coa'];
                $vat_acc_id  = $default_coa['vat_payable'];
                $tax_acc_id  = $default_coa['tax_payable'];
                $rate = getExchangeRates(1, date('Y-m-d H:i:s'), date('Y-m-d H:i:s'));
                $exchangeRateId = isset($rate['rate']->id) ? $rate['rate']->id : false;
                $data['journals'] = [];
                if($request->type == 3)
                {
                    $billsData = $bills->keyBy('id');
                    $bill_adjustment = BillAdjustment::create([
                        'code' => date('ymdHis').rand(11,99),
                        'type' => $request->type,
                        "sub_total_amount" => $request->sub_total_amount,
                        "total_vat_amount" => $request->total_vat_amount,
                        "total_tax_amount" => $request->total_tax_amount,
                        "total_bill_amount" => $request->total_bill_amount,
                        "total_iou_amount" => $request->total_iou_amount,
                        "total_receivable_amount" => $request->total_receivable_amount,
                        "total_payable_amount" => $request->total_payable_amount,
                        // "bills" => json_encode($bill_list),
                        "iou" => json_encode([]),
                        "created_by" => auth()->user()->id,
                    ]);
                    $bill_list = [];
                    foreach ($unit_wise_bills as $key => $unit_bills) {
                        $cost_center_id = $billsData[collect($unit_bills)->first()['id']]->ijo->cost_centre_id;
                        $unit_id = NULL;
                        if($cost_center_id){
                            $unit_id = CostCentre::find($cost_center_id)->hr_unit_id;
                        }

                        if($unit_id){
                            $bill_wise_cash_point = ChartOfAccount::whereIn('account_group_id', [221,222])->where('unit_id', $unit_id);
                            if($bill_wise_cash_point->exists()){
                                $cash_acc_id = $bill_wise_cash_point->first()->id;
                            }
                        }

                        foreach ($unit_bills as $bill) {
                            $billData = $billsData[$bill['id']] ?? [];
                            $history = json_decode($billData->history);
                            $history[] = (Object)[
                                'status' => 1,
                                'name' => auth()->user()->name.' ('.auth()->user()->associate_id.')',
                                'remarks' => $request->remarks ?? '',
                                'message' => 'Finance IOU adjustment done',
                                'date' => date('d-M-Y h:i:s A')
                            ];
                            $bill_list[] = [
                                'bill_id' => $billData->id,
                                'bill_no' => $billData->bill_no,
                                'sub_totasl_amount' => $billData->sub_total_amount,
                                'vat_amount' => $billData->vat_amount,
                                'tax_amount' => isset($unit_bills[$billData->id]) ? $unit_bills[$billData->id]['tax_amount'] : 0,
                                'amount' => $billData->bill_amount,
                            ];
                            BillingMaster::find($billData->id)->update([
                                'paid_amount'=>$billData->bill_amount,
                                'payment_status'=>'2',
                                'history'=>json_encode($history),
                                'settled_by'=>auth()->user()->id,
                                'tax_pct' => isset($unit_bills[$billData->id]) ? $unit_bills[$billData->id]['tax_pct'] : 0,
                                'tax_amount' => isset($unit_bills[$billData->id]) ? $unit_bills[$billData->id]['tax_amount'] : 0,
                            ]);
                        }

                        $item_data = [];
                        $vatTaxData = [];
                        $vat_tax_json_data = (Object)[];

                        $json_data = (object)[
                            'source_point' => 'BILL ADJUSTMENT',
                            'show_json_data' => 1,
                            'details' => [
                                ['key'=> 'BILL NO.','value'=> implode(', ',collect($unit_bills)->pluck('bill_no')->all())],
                                ['key'=> 'IJO NO.','value'=> $ijo_no],
                                ['key'=> 'EMPLOYEE','value'=> $employee->name.' ['.$employee->associate_id.']'],
                            ],
                            'subject_id' => $bill_adjustment->id,
                            'unit_id' => $unit_id,
                            'subject_type' => 'bill_adjustment'
                        ];

                        $vat_tax_json_data = (object)[
                            'source_point' => 'BILL VAT & TAX',
                            'show_json_data' => 1,
                            'details' => [
                                ['key'=> 'BILL NO.','value'=> implode(', ',collect($unit_bills)->pluck('bill_no')->all())],
                                ['key'=> 'IJO NO.','value'=> $ijo_no],
                            ],
                            'subject_id' => $bill_adjustment->id,
                            'unit_id' => $unit_id,
                            'subject_type' => 'bill_vat_tax'
                        ];
                        $billTotalAmount = collect($unit_bills)->sum('sub_total_amount');
                        $billVatAmount = collect($unit_bills)->sum('vat_amount');
                        $billTaxAmount = collect($unit_bills)->sum('tax_amount');

                        array_push($item_data, [
                            'cost_centre_id' => $cost_center_id,
                            'chart_of_account_id' => $grir_acc_id,
                            'debit' => $billTotalAmount,
                            'credit' => 0,
                            'narration' => "BILL adjustment :: GR/IR debit [Bill No. ".implode(', ',collect($unit_bills)->pluck('bill_no')->all())."]",
                            'type' => 'bill_adjustment',
                            'source' => $bill_adjustment->id,
                        ]);
                        array_push($item_data, [
                            'cost_centre_id' => $cost_center_id,
                            'chart_of_account_id' =>  $cash_acc_id,
                            'debit' => 0,
                            'credit' => $billTotalAmount,
                            'narration' => "BILL adjustment :: Bill No. ".implode(', ',collect($unit_bills)->pluck('bill_no')->all())." cash credit",
                            'type' => 'bill_adjustment',
                            'source' => $bill_adjustment->id,
                        ]);

                        $totalVatTaxAmount = ($billVatAmount ?? 0) + ($billTaxAmount ?? 0);
                        if($totalVatTaxAmount > 0)
                        {
                            array_push($vatTaxData, [
                                'cost_centre_id' => $cost_center_id,
                                'chart_of_account_id' => $grir_acc_id,
                                'debit' => number_format($totalVatTaxAmount,2,'.',''),
                                'credit' => 0,
                                'narration' => "BILL adjustment :: GR/IR debit [Bill No. ".implode(', ',collect($unit_bills)->pluck('bill_no')->all())."]",
                                'type' => 'bill_adjustment',
                                'source' => $bill_adjustment->id,
                            ]);
                        }
                        if($billVatAmount > 0)
                        {
                            array_push($vatTaxData, [
                                'cost_centre_id' => $cost_center_id,
                                'chart_of_account_id' => $vat_acc_id ,
                                'debit' => 0,
                                'credit' => $billVatAmount,
                                'narration' => "Bill adjustment :: [Bill No. ".implode(', ',collect($unit_bills)->where('vat_amount','>',0)->pluck('bill_no')->all())."] vat credit",
                                'type' => 'bill_adjustment_vat_tax',
                                'source' => $bill_adjustment->id
                            ]);
                            $vat_tax_json_data->details[] = ['key'=> 'VAT AMOUNT','value'=> 'BDT '.$billVatAmount];
                        }
                        if($billTaxAmount > 0)
                        {
                            array_push($vatTaxData, [
                                'cost_centre_id' => $cost_center_id,
                                'chart_of_account_id' => $tax_acc_id ,
                                'debit' => 0,
                                'credit' => $billTaxAmount,
                                'narration' => "Bill adjustment :: [Bill No. ".implode(', ',collect($unit_bills)->where('tax_amount','>',0)->pluck('bill_no')->all())."] tax credit",
                                'type' => 'bill_adjustment_vat_tax',
                                'source' => $bill_adjustment->id
                            ]);
                            $vat_tax_json_data->details[] = ['key'=> 'TAX AMOUNT','value'=> 'BDT '.$billTaxAmount];
                        }

                    }

                    if(collect($item_data)->sum('debit') == collect($item_data)->sum('credit'))
                    {
                        $journal = $this->financeService->saveLedgerEntries(5, date('Y-m-d H:i:s'), 1, '', 'Bill Adjustment', $item_data,$exchangeRateId, 0, 0, 0, $cost_center_id, $json_data);

                        if($journal['success'] == true)
                        {
                            $data['journals'][] =  $journal['entry']->id;
                            if(count($vatTaxData)>0)
                            {
                                $vatTaxJournal = $this->financeService->saveLedgerEntries(5, date('Y-m-d H:i:s'), 1, '', 'Bill Vat & Tax', $vatTaxData,$exchangeRateId, 0, 0, 0, $cost_center_id, $vat_tax_json_data);
                                $data['journals'][] =  $vatTaxJournal['entry']->id;
                            }

                        }else{
                            DB::rollback();
                            $data['message'] = 'Failed to create bill journal!';
                            return response()->json($data);
                        }
                    }else{
                        DB::rollback();
                        $data['message'] = 'Failed to create bill journal beacuse debit and credit balance mismatch!';
                        return response()->json($data);
                    }

                    foreach($bill_list as $bill_list_ftc){
                        $qry = BillingMaster::find($bill_list_ftc['bill_id']);
                        $qry->payment_entry_ids = json_encode($data['journals']);
                        $qry->save();
                    }

                    BillAdjustment::find($bill_adjustment->id)->update([ "bills" => json_encode($bill_list)]);
                }else{
                    if(isset($request->iou) && count($request->iou) > 0 && $request->type == 2)
                    {
                        $iou_list = IOU::whereIn('id',$request->iou)->where('aj_status','<>',2)->whereNotNull('paid_by')->orderBy('id','asc')->get();
                    }else{
                        $iou_list = IOU::where([['employee_id',$created_by],['aj_status','<>',2]])->whereNotNull('paid_by')->orderBy('id','asc')->get();
                    }

                    if(!$iou_list->isEmpty())
                    {
                        $adjusted_ious = [];
                        $billAmount = $billAmount + (isset($request->total_receivable_amount) ? $receivableAmount : 0);
                        $iouAmount = collect($iou_list)->map(function($i){
                            return $i->total_amount - ($i->total_rcvd_amount ?? 0);
                        })->sum();

                        if(($iouAmount+$payableAmount) >= $billAmount)
                        {
                            foreach ($iou_list as $key => $iou) {
                                if($billAmount > 0)
                                {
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

                            if($total_adjusted_amount == ($request->sub_total_amount + $request->total_receivable_amount ?? 0))
                            {
                                $billsData = $bills->keyBy('id');
                                $bill_adjustment = BillAdjustment::create([
                                    'code' => date('ymdHis').rand(11,99),
                                    'type' => $request->type,
                                    "sub_total_amount" => $request->sub_total_amount,
                                    "total_vat_amount" => $request->total_vat_amount,
                                    "total_tax_amount" => $request->total_tax_amount,
                                    "total_bill_amount" => $request->total_bill_amount,
                                    "total_iou_amount" => $request->total_iou_amount,
                                    "total_receivable_amount" => $request->total_receivable_amount,
                                    "total_payable_amount" => $request->total_payable_amount,
                                    // "bills" => json_encode($bill_list),
                                    "iou" => json_encode($adjusted_ious),
                                    "created_by" => auth()->user()->id,
                                ]);
                                // dd($bill_adjustment);
                                $unitIndex = array_keys($unit_wise_bills->toArray());
                                $lastIndex = end($unitIndex);
                                $bill_list = [];
                                foreach ($unit_wise_bills as $key => $unit_bills) {

                                    $cost_center_id = CostCentre::where(['hr_unit_id'=>$key,'hr_department_id'=>$department_id])->first()->id;

                                    $unit_id = NULL;
                                    if($cost_center_id){
                                        $unit_id = CostCentre::find($cost_center_id)->hr_unit_id;
                                    }

                                    if($unit_id){
                                        $bill_wise_cash_point = ChartOfAccount::whereIn('account_group_id', [221,222])->where('unit_id', $unit_id);
                                        if($bill_wise_cash_point->exists()){
                                            $cash_acc_id = $bill_wise_cash_point->first()->id;
                                        }
                                    }

                                    foreach ($unit_bills as $bill) {
                                        $billData = $billsData[$bill['id']] ?? [];
                                        $history = json_decode($billData->history);
                                        $history[] = (Object)[
                                            'status' => 1,
                                            'name' => auth()->user()->name.' ('.auth()->user()->associate_id.')',
                                            'remarks' => $request->remarks ?? '',
                                            'message' => 'Finance IOU adjustment done',
                                            'date' => date('d-M-Y h:i:s A')
                                        ];
                                        $bill_list[] = [
                                            'bill_id' => $billData->id,
                                            'bill_no' => $billData->bill_no,
                                            'sub_totasl_amount' => $billData->sub_total_amount,
                                            'vat_amount' => $billData->vat_amount,
                                            'tax_amount' => isset($unit_bills[$billData->id]) ? $unit_bills[$billData->id]['tax_amount'] : 0,
                                            'amount' => $billData->bill_amount,
                                        ];
                                        BillingMaster::find($billData->id)->update([
                                            'paid_amount'=>$billData->bill_amount,
                                            'payment_status'=>'2',
                                            'history'=>json_encode($history),
                                            'settled_by'=>auth()->user()->id,
                                            'tax_pct' => isset($unit_bills[$billData->id]) ? $unit_bills[$billData->id]['tax_pct'] : 0,
                                            'tax_amount' => isset($unit_bills[$billData->id]) ? $unit_bills[$billData->id]['tax_amount'] : 0,
                                        ]);
                                    }

                                    $item_data = [];
                                    $vatTaxData = [];
                                    $vat_tax_json_data = (Object)[];
                                    $employee_advance_amount = 0;
                                    $json_data = (object)[
                                        'source_point' => 'BILL IOU ADJUSTMENT',
                                        'show_json_data' => 1,
                                        'details' => [
                                            ['key'=> 'BILL NO.','value'=> implode(', ',collect($unit_bills)->pluck('bill_no')->all())],
                                            // ['key'=> 'IJO NO.','value'=> $ijo_no],
                                            ['key'=> 'EMPLOYEE','value'=> $employee->name.' ['.$employee->associate_id.']'],
                                        ],
                                        'subject_id' => $bill_adjustment->id,
                                        'unit_id' => $unit_id,
                                        'subject_type' => 'bill_adjustment'
                                    ];

                                    $vat_tax_json_data = (object)[
                                        'source_point' => 'BILL VAT & TAX',
                                        'show_json_data' => 1,
                                        'details' => [
                                            ['key'=> 'BILL NO.','value'=> implode(', ',collect($unit_bills)->pluck('bill_no')->all())],
                                            // ['key'=> 'IJO NO.','value'=> $ijo_no],
                                        ],
                                        'subject_id' => $bill_adjustment->id,
                                        'unit_id' => $unit_id,
                                        'subject_type' => 'bill_vat_tax'
                                    ];
                                    if($type > 0)
                                    {
                                        $bill_products = DB::table('pms.purchase_order_items as poi')
                                            ->join('pms.billing_master as bm','poi.po_id','bm.po_id')
                                            ->join('pms.products as p','poi.product_id','p.id')
                                            ->whereIn('bm.id',collect($unit_bills)->pluck('id')->all())
                                            ->select('poi.sub_total_price','poi.vat','poi.total_price','poi.service_account_id',
                                            'bm.id','p.sku','p.name')->get();
                                        $serviceAmount = 0;
                                        $serviceTaxAmount = 0;
                                        $serviceVatAmount = 0;
                                        if($bill_products->whereNull('service_account_id')->count() > 0)
                                        {
                                            DB::rollback();
                                            $data['message'] = 'Some products ledger account head is missing!';
                                            return response()->json($data);
                                        }else{
                                            $bill_products = $bill_products->groupBy('id');
                                            foreach ($bill_products as $billId => $bill_product) {
                                                foreach ($bill_product as $product) {
                                                    $productTaxPct = isset($unit_bills[$billId]) ? $unit_bills[$billId]['tax_pct'] : 0;
                                                    $productTaxAmount = ceil($product->sub_total_price * ($productTaxPct/100));
                                                    $productAmount = number_format($product->sub_total_price - $productTaxAmount,2,'.','');
                                                    $productVatAmount = $product->vat ?? 0;
                                                    $serviceAmount += $productAmount;
                                                    $serviceTaxAmount +=  $productTaxAmount;
                                                    $serviceVatAmount +=  $productVatAmount;
                                                    array_push($item_data, [
                                                        'cost_centre_id' => $cost_center_id,
                                                        'chart_of_account_id' => $product->service_account_id,
                                                        'debit' => $productAmount,
                                                        'credit' => 0,
                                                        'narration' => "Purchase bill adjustment",
                                                        'type' => 'bill_iou_adjustment',
                                                        'source' => $bill_adjustment->id,
                                                    ]);
                                                    if($productTaxAmount > 0 || $productVatAmount > 0)
                                                    {
                                                        array_push($vatTaxData, [
                                                            'cost_centre_id' => $cost_center_id,
                                                            'chart_of_account_id' => $product->service_account_id,
                                                            'debit' => ($productTaxAmount + $productVatAmount),
                                                            'credit' => 0,
                                                            'narration' => "Purchase bill adjustment",
                                                            'type' => 'bill_adjustment_vat_tax',
                                                            'source' => $bill_adjustment->id,
                                                        ]);
                                                        $vat_tax_json_data->details[] = ['key'=> 'PRODUCT','value'=> "$product->name ($product->sku) [Vat: $productVatAmount & Tax: $productTaxAmount]"];
                                                    }
                                                }
                                            }
                                            if($receivableAmount > 0 && $lastIndex == $key)
                                            {
                                                $employee_advance_amount = $serviceAmount + ($receivableAmount > 0 ? $receivableAmount : 0);
                                            }else{
                                                $employee_advance_amount = $serviceAmount;
                                            }
                                            array_push($item_data, [
                                                'cost_centre_id' => $cost_center_id,
                                                'chart_of_account_id' =>  $emp_adv_acc_id,
                                                'debit' => 0,
                                                'credit' => $employee_advance_amount,
                                                'narration' => "BILL adjustment :: Bill No. ".implode(', ',collect($unit_bills)->pluck('bill_no')->all())." employee advance credit ". $employee->name.' ['.$employee->associate_id.']',
                                                'type' => 'bill_adjustment',
                                                'source' => $bill_adjustment->id,
                                            ]);
                                            if(($receivableAmount > 0 || $payableAmount > 0) && $lastIndex == $key)
                                            {
                                                array_push($item_data, [
                                                    'cost_centre_id' => $cost_center_id,
                                                    'chart_of_account_id' => $cash_acc_id ,
                                                    'debit' => $receivableAmount > 0 ? $receivableAmount : 0,
                                                    'credit' => $payableAmount > 0 ? $payableAmount : 0,
                                                    'narration' => "BILL adjustment :: Bill No. ".implode(', ',collect($unit_bills)->pluck('bill_no')->all())." cash received from ". $employee->name.' ['.$employee->associate_id.']',
                                                    'type' => 'bill_adjustment',
                                                    'source' => $bill_adjustment->id
                                                ]);
                                            }

                                            if($serviceVatAmount > 0)
                                            {
                                                array_push($vatTaxData, [
                                                    'cost_centre_id' => $cost_center_id,
                                                    'chart_of_account_id' => $vat_acc_id ,
                                                    'debit' => 0,
                                                    'credit' => $serviceVatAmount,
                                                    'narration' => "Bill IOU adjustment :: vat credit",
                                                    'type' => 'bill_adjustment_vat_tax',
                                                    'source' => $bill_adjustment->id
                                                ]);
                                                $vat_tax_json_data->details[] = ['key'=> 'VAT AMOUNT','value'=> 'BDT '.$serviceVatAmount];
                                            }
                                            if($serviceTaxAmount > 0)
                                            {
                                                array_push($vatTaxData, [
                                                    'cost_centre_id' => $cost_center_id,
                                                    'chart_of_account_id' => $tax_acc_id ,
                                                    'debit' => 0,
                                                    'credit' => $serviceTaxAmount,
                                                    'narration' => "Bill IOU adjustment :: tax credit",
                                                    'type' => 'bill_adjustment_vat_tax',
                                                    'source' => $bill_adjustment->id
                                                ]);
                                                $vat_tax_json_data->details[] = ['key'=> 'TAX AMOUNT','value'=> 'BDT '.$serviceTaxAmount];
                                            }
                                        }
                                    }else{

                                        $billTotalAmount = collect($unit_bills)->sum('sub_total_amount');
                                        $billVatAmount = collect($unit_bills)->sum('vat_amount');
                                        $billTaxAmount = collect($unit_bills)->sum('tax_amount');

                                        array_push($item_data, [
                                            'cost_centre_id' => $cost_center_id,
                                            'chart_of_account_id' => $grir_acc_id,
                                            'debit' => $billTotalAmount,
                                            'credit' => 0,
                                            'narration' => "BILL adjustment :: GR/IR debit [Bill No. ".implode(', ',collect($unit_bills)->pluck('bill_no')->all())."]",
                                            'type' => 'bill_adjustment',
                                            'source' => $bill_adjustment->id,
                                        ]);
                                        if($receivableAmount > 0 && $lastIndex == $key)
                                        {
                                            $employee_advance_amount = $billTotalAmount + ($receivableAmount > 0 ? $receivableAmount : 0);
                                        }else{
                                            $employee_advance_amount = $billTotalAmount;
                                        }
                                        array_push($item_data, [
                                            'cost_centre_id' => $cost_center_id,
                                            'chart_of_account_id' =>  $emp_adv_acc_id,
                                            'debit' => 0,
                                            'credit' => $employee_advance_amount,
                                            'narration' => "BILL adjustment :: Bill No. ".implode(', ',collect($unit_bills)->pluck('bill_no')->all())." employee advance credit ". $employee->name.' ['.$employee->associate_id.']',
                                            'type' => 'bill_adjustment',
                                            'source' => $bill_adjustment->id,
                                        ]);
                                        if(($receivableAmount > 0 || $payableAmount > 0) && $lastIndex == $key)
                                        {
                                            array_push($item_data, [
                                                'cost_centre_id' => $cost_center_id,
                                                'chart_of_account_id' => $cash_acc_id ,
                                                'debit' => $receivableAmount > 0 ? $receivableAmount : 0,
                                                'credit' => $payableAmount > 0 ? $payableAmount : 0,
                                                'narration' => "BILL adjustment :: Bill No. ".implode(', ',collect($unit_bills)->pluck('bill_no')->all())." cash received from ". $employee->name.' ['.$employee->associate_id.']',
                                                'type' => 'bill_adjustment',
                                                'source' => $bill_adjustment->id
                                            ]);
                                        }

                                        $totalVatTaxAmount = ($billVatAmount ?? 0) + ($billTaxAmount ?? 0);
                                        if($totalVatTaxAmount > 0)
                                        {
                                            array_push($vatTaxData, [
                                                'cost_centre_id' => $cost_center_id,
                                                'chart_of_account_id' => $grir_acc_id,
                                                'debit' => number_format($totalVatTaxAmount,2,'.',''),
                                                'credit' => 0,
                                                'narration' => "BILL adjustment :: GR/IR debit [Bill No. ".implode(', ',collect($unit_bills)->pluck('bill_no')->all())."]",
                                                'type' => 'bill_adjustment',
                                                'source' => $bill_adjustment->id,
                                            ]);
                                        }
                                        if($billVatAmount > 0)
                                        {
                                            array_push($vatTaxData, [
                                                'cost_centre_id' => $cost_center_id,
                                                'chart_of_account_id' => $vat_acc_id ,
                                                'debit' => 0,
                                                'credit' => $billVatAmount,
                                                'narration' => "Bill adjustment :: [Bill No. ".implode(', ',collect($unit_bills)->where('vat_amount','>',0)->pluck('bill_no')->all())."] vat credit",
                                                'type' => 'bill_adjustment_vat_tax',
                                                'source' => $bill_adjustment->id
                                            ]);
                                            $vat_tax_json_data->details[] = ['key'=> 'VAT AMOUNT','value'=> 'BDT '.$billVatAmount];
                                        }
                                        if($billTaxAmount > 0)
                                        {
                                            array_push($vatTaxData, [
                                                'cost_centre_id' => $cost_center_id,
                                                'chart_of_account_id' => $tax_acc_id ,
                                                'debit' => 0,
                                                'credit' => $billTaxAmount,
                                                'narration' => "Bill adjustment :: [Bill No. ".implode(', ',collect($unit_bills)->where('tax_amount','>',0)->pluck('bill_no')->all())."] tax credit",
                                                'type' => 'bill_adjustment_vat_tax',
                                                'source' => $bill_adjustment->id
                                            ]);
                                            $vat_tax_json_data->details[] = ['key'=> 'TAX AMOUNT','value'=> 'BDT '.$billTaxAmount];
                                        }

                                    }
                                    // if($lastIndex == $key)
                                    // {
                                    // dd($item_data,collect($item_data)->sum('debit'),collect($item_data)->sum('credit'));
                                    // }


                                    if(collect($item_data)->sum('debit') == collect($item_data)->sum('credit'))
                                    {
                                        $journal = $this->financeService->saveLedgerEntries(5, date('Y-m-d H:i:s'), 1, '', 'Bill Adjustment', $item_data,$exchangeRateId, 0, 0, 0, $cost_center_id, $json_data);

                                        if($journal['success'] == true)
                                        {
                                            $data['journals'][] =  $journal['entry']->id;
                                            if(count($vatTaxData)>0)
                                            {
                                                $vatTaxJournal = $this->financeService->saveLedgerEntries(5, date('Y-m-d H:i:s'), 1, '', 'Bill Vat & Tax', $vatTaxData,$exchangeRateId, 0, 0, 0, $cost_center_id, $vat_tax_json_data);
                                                $data['journals'][] = $vatTaxJournal['entry']->id;
                                            }
                                            if($employee_advance_amount > 0)
                                            {
                                                if(!EmployeeLedger::where(['entry_id' => $journal['entry']->id])->exists())
                                                {
                                                    EmployeeLedger::create([
                                                        'employee_id' => $created_by,
                                                        'date' => date('Y-m-d'),
                                                        'debit' => 0,
                                                        'credit' => $employee_advance_amount,
                                                        'payment_type' => 'cash',
                                                        'payment_details' => 'Bill Adjustment',
                                                        'notes' =>  $request->remarks ? $request->remarks : 'BIll adjustment :: Bill No. '.implode(', ',collect($unit_bills)->pluck('bill_no')->all()),
                                                        'bank_account_id' => 0,
                                                        'exchange_rate_id' => $exchangeRateId,
                                                        'subject_type' => 'App\Models\PmsModels\Accounts\BillAdjustment',
                                                        'subject_id'   => $bill_adjustment->id,
                                                        'entry_id' => $journal['entry']->id
                                                    ]); 
                                                }
                                            }

                                        }else{
                                            DB::rollback();
                                            $data['message'] = 'Failed to create bill journal!';
                                            return response()->json($data);
                                        }
                                    }else{
                                        DB::rollback();
                                        $data['message'] = 'Failed to create bill journal beacuse debit and credit balance mismatch!';
                                        return response()->json($data);
                                    }
                                }

                                foreach($bill_list as $bill_list_ftc2){
                                    $qry = BillingMaster::find($bill_list_ftc2['bill_id']);
                                    $qry->payment_entry_ids = json_encode($data['journals']);
                                    $qry->save();
                                }

                                BillAdjustment::find($bill_adjustment->id)->update([ "bills" => json_encode($bill_list)]);
                            }
                        }else{
                            DB::rollback();
                            $data['message'] = "IOU amount $iouAmount not enough to adjust bill!";
                            return response()->json($data);
                        }


                    }else{
                        $data['message'] = 'No IOU Found for adjustment!';
                    }
                }

                if(count($data['journals']) > 0)
                {
                    $data['status'] = 'success';
                    $data['message'] = 'Bill adjustment successfully done';
                }
            }
            // dd($data);
            /******************/
            // $submit_bills = collect($request->bills)->keyBy('id');
            // $total_adjusted_amount = 0;
            // $billAmount = $request->sub_total_amount;
            // $vatAmount = $request->total_vat_amount;
            // $taxAmount = $request->total_tax_amount;

            // $bills = $this->model->with(['creator','ijo'])->whereIn('id',collect($request->bills)->pluck('id')->all())->get();
            // $ijoData = collect($bills)->map(function($q){
            //     return ['ijo_no' => $q->ijo->reference_no,'type' => $q->ijo->type];
            // });
            // $type = $ijoData->where('type',2)->count();
            // $ijo_no = implode(', ',$ijoData->pluck('ijo_no')->all());

            // $employee = collect($bills)->first()->creator;
            // $created_by = collect($bills)->first()->created_by;
            // $cost_center_id = collect($bills)->first()->ijo->cost_centre_id;
            // $default_coa = accountDefaultSettings();
            // $grir_acc_id  = $default_coa['grir_account'];
            // $cash_acc_id  = $default_coa['cash_in_hand_account'];
            // $emp_adv_acc_id  = $default_coa['emp_adv_coa'];
            // $vat_acc_id  = $default_coa['vat_payable'];
            // $tax_acc_id  = $default_coa['tax_payable'];
            // $rate = getExchangeRates(1, date('Y-m-d H:i:s'), date('Y-m-d H:i:s'));
            // $exchangeRateId = isset($rate['rate']->id) ? $rate['rate']->id : false;
            // if($request->type == 3)
            // {
            //     $bill_list = [];
            //     foreach ($bills as $bill) {
            //         $billData = $this->model->find($bill->id);
            //         $history = json_decode($billData->history);
            //         $history[] = (Object)[
            //             'status' => 1,
            //             'name' => auth()->user()->name.' ('.auth()->user()->associate_id.')',
            //             'remarks' => $request->remarks ?? '',
            //             'message' => 'Finance bill adjustment done',
            //             'date' => date('d-M-Y h:i:s A')
            //         ];
            //         $bill_list[] = [
            //             'bill_id' => $bill->id,
            //             'bill_no' => $bill->bill_no,
            //             'amount' => $bill->bill_amount,
            //         ];
            //         $billData->update([
            //             'paid_amount'=>$billData->bill_amount,
            //             'payment_status'=>'2',
            //             'history'=>json_encode($history),
            //             'settled_by'=>auth()->user()->id,
            //             'tax_pct' => isset($submit_bills[$bill->id]) ? $submit_bills[$bill->id]['tax_pct'] : 0,
            //             'tax_amount' => isset($submit_bills[$bill->id]) ? $submit_bills[$bill->id]['tax_amount'] : 0,
            //         ]);
            //     }
            //     $bill_adjustment = BillAdjustment::create([
            //         'code' => date('ymdHis').rand(11,99),
            //         'type' => $request->type,
            //         "sub_total_amount" => $request->sub_total_amount,
            //         "total_vat_amount" => $request->total_vat_amount,
            //         "total_tax_amount" => $request->total_tax_amount,
            //         "total_bill_amount" => $request->total_bill_amount,
            //         "total_iou_amount" => $request->type == 3 ? 0 : $request->total_iou_amount,
            //         "total_receivable_amount" => $request->type == 3 ? 0 : $request->total_receivable_amount,
            //         "total_payable_amount" => $request->total_payable_amount,
            //         "bills" => json_encode($bill_list),
            //         "iou" => json_encode([]),
            //         "created_by" => auth()->user()->id,
            //     ]);

            //     $json_data = (object)[
            //         'source_point' => 'BILL IOU ADJUSTMENT',
            //         'show_json_data' => 1,
            //         'details' => [
            //             ['key'=> 'BILL NO.','value'=> implode(', ',collect($bills)->pluck('bill_no')->all())],
            //             ['key'=> 'IJO NO.','value'=> $ijo_no],
            //             ['key'=> 'EMPLOYEE','value'=> $employee->name.' ['.$employee->associate_id.']'],
            //             ['key'=> 'BILL AMOUNT','value'=> 'BDT '.number_format($request->total_bill_amount,2,'.',',')],
            //         ],
            //         'subject_id' => $bill_adjustment->id,
            //         'subject_type' => 'bill_cash_adjustment'
            //     ];

            //     $item_data = [];
            //     array_push($item_data, [
            //         'cost_centre_id' => $cost_center_id,
            //         'chart_of_account_id' => $grir_acc_id,
            //         'debit' => $request->total_bill_amount,
            //         'credit' => 0,
            //         'narration' => "Bill adjustment :: GR/IR Debit",
            //         'type' => 'bill_cash_adjustment',
            //         'source' => $bill_adjustment->id,
            //     ]);
            //     array_push($item_data, [
            //         'cost_centre_id' => $cost_center_id,
            //         'chart_of_account_id' => $cash_acc_id ,
            //         'debit' => 0,
            //         'credit' => $payableAmount,
            //         'narration' => "Bill adjustment :: cash credit to ". $employee->name.' ['.$employee->associate_id.']',
            //         'type' => 'bill_cash_adjustment',
            //         'source' => $bill_adjustment->id
            //     ]);

            //     $journal = $this->financeService->saveLedgerEntries(5, date('Y-m-d H:i:s'), 1, '', 'Bill Cash Adjustment', $item_data,$exchangeRateId, 0, 0, 0, $cost_center_id, $json_data);
            //     if($journal['success'] == true)
            //     {
            //         $data['entry'] =  $journal['entry'];
            //         $data['status'] = 'success';
            //         $data['message'] = 'Bills successfully adjusted';
            //     }else{
            //         DB::rollback();
            //         $data['message'] = 'Failed to create bill journal!';
            //         return response()->json($data);
            //     }
            // }else{
            //     if(isset($request->iou) && count($request->iou) > 0 && $request->type == 2)
            //     {
            //         $iou_list = IOU::whereIn('id',$request->iou)->where('aj_status','<>',2)->whereNotNull('paid_by')->orderBy('id','asc')->get();
            //     }else{
            //         $iou_list = IOU::where([['employee_id',$created_by],['aj_status','<>',2]])->whereNotNull('paid_by')->orderBy('id','asc')->get();
            //     }

            //     if(!$iou_list->isEmpty())
            //     {
            //         $adjusted_ious = [];
            //         $billAmount = $billAmount + (isset($request->total_receivable_amount) ? $receivableAmount : 0);
            //         $iouAmount = collect($iou_list)->map(function($i){
            //             return $i->total_amount - ($i->total_rcvd_amount ?? 0);
            //         })->sum();

            //         if(($iouAmount+$payableAmount) >= $billAmount)
            //         {
            //             foreach ($iou_list as $key => $iou) {
            //                 if($billAmount > 0)
            //                 {
            //                     $iou_data = IOU::find($iou->id);
            //                     $iou_due_amount = $iou->paid_amount - ($iou_data->total_rcvd_amount ?? 0);
            //                     $adjusted_amount = $iou_due_amount == $billAmount ? $billAmount : ($iou_due_amount > $billAmount ? $billAmount : $iou_due_amount);
            //                     $billAmount -= $adjusted_amount;
            //                     $total_adjusted_amount += $adjusted_amount;
            //                     $iou_data->total_rcvd_amount += $adjusted_amount;
            //                     $iou_data->aj_status = $iou_data->total_rcvd_amount == $iou_data->total_amount ? 2 : 1;//1=Partial,2=Full
            //                     $iou_data->save();
            //                     $adjusted_ious[] = [
            //                         'iou_id' => $iou_data->id,
            //                         'iou_code' => $iou_data->iou_code,
            //                         'amount' => $adjusted_amount
            //                     ];
            //                 }else{
            //                     break;
            //                 }
            //             }
            //         }else{
            //             DB::rollback();
            //             $data['message'] = "IOU amount $iouAmount not enough to adjust bill!";
            //             return response()->json($data);
            //         }

            //         if($total_adjusted_amount <= 0)
            //         {
            //             DB::rollback();
            //             $data['message'] = 'System error!';
            //             return response()->json($data);
            //         }else{
            //             $bill_list = [];
            //             foreach ($bills as $bill) {
            //                 $billData = $this->model->find($bill->id);
            //                 $history = json_decode($billData->history);
            //                 $history[] = (Object)[
            //                     'status' => 1,
            //                     'name' => auth()->user()->name.' ('.auth()->user()->associate_id.')',
            //                     'remarks' => $request->remarks ?? '',
            //                     'message' => 'Finance IOU adjustment done',
            //                     'date' => date('d-M-Y h:i:s A')
            //                 ];
            //                 $bill_list[] = [
            //                     'bill_id' => $bill->id,
            //                     'bill_no' => $bill->bill_no,
            //                     'amount' => $bill->bill_amount,
            //                 ];
            //                 $billData->update([
            //                     'paid_amount'=>$billData->bill_amount,
            //                     'payment_status'=>'2',
            //                     'history'=>json_encode($history),
            //                     'settled_by'=>auth()->user()->id,
            //                     'tax_pct' => isset($submit_bills[$bill->id]) ? $submit_bills[$bill->id]['tax_pct'] : 0,
            //                     'tax_amount' => isset($submit_bills[$bill->id]) ? $submit_bills[$bill->id]['tax_amount'] : 0,
            //                 ]);
            //             }

            //             $bill_adjustment = BillAdjustment::create([
            //                 'code' => date('ymdHis').rand(11,99),
            //                 'type' => $request->type,
            //                 "sub_total_amount" => $request->sub_total_amount,
            //                 "total_vat_amount" => $request->total_vat_amount,
            //                 "total_tax_amount" => $request->total_tax_amount,
            //                 "total_bill_amount" => $request->total_bill_amount,
            //                 "total_iou_amount" => $request->total_iou_amount,
            //                 "total_receivable_amount" => $request->total_receivable_amount,
            //                 "total_payable_amount" => $request->total_payable_amount,
            //                 "bills" => json_encode($bill_list),
            //                 "iou" => json_encode($adjusted_ious),
            //                 "created_by" => auth()->user()->id,
            //             ]);



            //             $item_data = [];
            //             $vatTaxData = [];
            //             $vat_tax_json_data = (Object)[];
            //             if($type > 0)
            //             {
            //                 $json_data = (object)[
            //                     'source_point' => 'BILL IOU ADJUSTMENT',
            //                     'show_json_data' => 1,
            //                     'details' => [
            //                         ['key'=> 'BILL NO.','value'=> implode(', ',collect($bills)->pluck('bill_no')->all())],
            //                         ['key'=> 'IJO NO.','value'=> $ijo_no],
            //                         ['key'=> 'IOU NO.','value'=> implode(', ',collect($adjusted_ious)->pluck('iou_code')->all())],
            //                         ['key'=> 'EMPLOYEE','value'=> $employee->name.' ['.$employee->associate_id.']'],
            //                     ],
            //                     'subject_id' => $bill_adjustment->id,
            //                     'subject_type' => 'bill_iou_adjustment'
            //                 ];
            //                 $vat_tax_json_data = (object)[
            //                     'source_point' => 'BILL VAT & TAX',
            //                     'show_json_data' => 1,
            //                     'details' => [
            //                         ['key'=> 'BILL NO.','value'=> implode(', ',collect($bills)->pluck('bill_no')->all())],
            //                         ['key'=> 'IJO NO.','value'=> $ijo_no],
            //                     ],
            //                     'subject_id' => $bill_adjustment->id,
            //                     'subject_type' => 'bill_iou_adjustment'
            //                 ];
            //                 $bill_products = DB::table('pms.purchase_order_items as poi')
            //                 ->join('pms.billing_master as bm','poi.po_id','bm.po_id')
            //                 ->join('pms.products as p','poi.product_id','p.id')
            //                 ->whereIn('bm.id',collect($bills)->pluck('id')->all())
            //                 ->select('poi.sub_total_price','poi.vat','poi.total_price','poi.service_account_id','bm.id','p.sku','p.name')->get();
            //                 $serviceAmount = 0;
            //                 $serviceTaxAmount = 0;
            //                 $serviceVatAmount = 0;
            //                 if($bill_products->whereNull('service_account_id')->count() > 0)
            //                 {
            //                     DB::rollback();
            //                     $data['message'] = 'Some products ledger account head is missing!';
            //                     return response()->json($data);
            //                 }else{
            //                     $bill_products = $bill_products->groupBy('id');

            //                     foreach ($bill_products as $billId => $bill_product) {
            //                         foreach ($bill_product as $product) {
            //                             $productTaxPct = isset($submit_bills[$billId]) ? $submit_bills[$billId]['tax_pct'] : 0;
            //                             $productTaxAmount = ceil($product->sub_total_price * ($productTaxPct/100));
            //                             $productAmount = number_format($product->sub_total_price - $productTaxAmount,2,'.','');
            //                             $productVatAmount = $product->vat ?? 0;
            //                             $serviceAmount += $productAmount;
            //                             $serviceTaxAmount +=  $productTaxAmount;
            //                             $serviceVatAmount +=  $productVatAmount;
            //                             array_push($item_data, [
            //                                 'cost_centre_id' => $cost_center_id,
            //                                 'chart_of_account_id' => $product->service_account_id,
            //                                 'debit' => $productAmount,
            //                                 'credit' => 0,
            //                                 'narration' => "Purchase bill adjustment",
            //                                 'type' => 'bill_iou_adjustment',
            //                                 'source' => $bill_adjustment->id,
            //                             ]);
            //                             if($productTaxAmount > 0 || $productVatAmount > 0)
            //                             {
            //                                 array_push($vatTaxData, [
            //                                     'cost_centre_id' => $cost_center_id,
            //                                     'chart_of_account_id' => $product->service_account_id,
            //                                     'debit' => ($productTaxAmount + $productVatAmount),
            //                                     'credit' => 0,
            //                                     'narration' => "Purchase bill adjustment",
            //                                     'type' => 'bill_adjustment_vat_tax',
            //                                     'source' => $bill_adjustment->id,
            //                                 ]);
            //                                 $vat_tax_json_data->details[] = ['key'=> 'PRODUCT','value'=> "$product->name ($product->sku) [Vat: $productVatAmount & Tax: $productTaxAmount]"];
            //                             }
            //                         }
            //                     }
            //                     $json_data->details[] = ['key'=> 'BILL AMOUNT','value'=> 'BDT '.number_format($serviceAmount,2,'.',',')];
            //                     array_push($item_data, [
            //                         'cost_centre_id' => $cost_center_id,
            //                         'chart_of_account_id' =>  $emp_adv_acc_id,
            //                         'debit' => 0,
            //                         'credit' => $total_adjusted_amount,
            //                         'narration' => "Purchase bill adjustment ". $employee->name.' ['.$employee->associate_id.']',
            //                         'type' => 'bill_iou_adjustment',
            //                         'source' => $bill_adjustment->id,
            //                     ]);
            //                     if($payableAmount > 0)
            //                     {
            //                         array_push($item_data, [
            //                             'cost_centre_id' => $cost_center_id,
            //                             'chart_of_account_id' => $cash_acc_id ,
            //                             'debit' => 0,
            //                             'credit' => $payableAmount,
            //                             'narration' => "Purchase bill adjustment :: cash paid",
            //                             'type' => 'bill_iou_adjustment',
            //                             'source' => $bill_adjustment->id
            //                         ]);
            //                         $json_data->details[] = ['key'=> 'CASH PAID AMOUNT','value'=> 'BDT '.number_format($payableAmount,2,'.',',')];
            //                     }
            //                     if($receivableAmount > 0){
            //                         array_push($item_data, [
            //                             'cost_centre_id' => $cost_center_id,
            //                             'chart_of_account_id' => $cash_acc_id ,
            //                             'debit' => $receivableAmount,
            //                             'credit' => 0,
            //                             'narration' => "Purchase bill adjustment :: cash received from ". $employee->name.' ['.$employee->associate_id.']',
            //                             'type' => 'bill_iou_adjustment',
            //                             'source' => $bill_adjustment->id
            //                         ]);
            //                         $json_data->details[] = ['key'=> 'CASH RECEIVED AMOUNT','value'=> 'BDT '.number_format($receivableAmount,2,'.',',')];
            //                     }
            //                 }

            //                 if($serviceVatAmount > 0)
            //                 {
            //                     array_push($vatTaxData, [
            //                         'cost_centre_id' => $cost_center_id,
            //                         'chart_of_account_id' => $vat_acc_id ,
            //                         'debit' => 0,
            //                         'credit' => $serviceVatAmount,
            //                         'narration' => "Bill IOU adjustment :: vat credit",
            //                         'type' => 'bill_adjustment_vat_tax',
            //                         'source' => $bill_adjustment->id
            //                     ]);
            //                     $vat_tax_json_data->details[] = ['key'=> 'VAT AMOUNT','value'=> 'BDT '.$serviceVatAmount];
            //                 }
            //                 if($serviceTaxAmount > 0)
            //                 {
            //                     array_push($vatTaxData, [
            //                         'cost_centre_id' => $cost_center_id,
            //                         'chart_of_account_id' => $tax_acc_id ,
            //                         'debit' => 0,
            //                         'credit' => $serviceTaxAmount,
            //                         'narration' => "Bill IOU adjustment :: tax credit",
            //                         'type' => 'bill_adjustment_vat_tax',
            //                         'source' => $bill_adjustment->id
            //                     ]);
            //                     $vat_tax_json_data->details[] = ['key'=> 'TAX AMOUNT','value'=> 'BDT '.$serviceTaxAmount];
            //                 }

            //             }else{
            //                 $json_data = (object)[
            //                     'source_point' => 'BILL IOU ADJUSTMENT',
            //                     'show_json_data' => 1,
            //                     'details' => [
            //                         ['key'=> 'BILL NO.','value'=> implode(', ',collect($bills)->pluck('bill_no')->all())],
            //                         ['key'=> 'IJO NO.','value'=> $ijo_no],
            //                         ['key'=> 'IOU NO.','value'=> implode(', ',collect($adjusted_ious)->pluck('iou_code')->all())],
            //                         ['key'=> 'EMPLOYEE','value'=> $employee->name.' ['.$employee->associate_id.']'],
            //                         ['key'=> 'AMOUNT','value'=> 'BDT '.number_format($request->sub_total_amount,2,'.',',')],
            //                     ],
            //                     'subject_id' => $bill_adjustment->id,
            //                     'subject_type' => 'bill_iou_adjustment'
            //                 ];
            //                 array_push($item_data, [
            //                     'cost_centre_id' => $cost_center_id,
            //                     'chart_of_account_id' => $grir_acc_id,
            //                     'debit' => number_format($request->sub_total_amount + $request->total_vat_amount + $request->total_tax_amount,2,'.',''),
            //                     'credit' => 0,
            //                     'narration' => "BILL IOU adjustment :: GR/IR debit ",
            //                     'type' => 'bill_iou_adjustment',
            //                     'source' => $bill_adjustment->id,
            //                 ]);
            //                 if($payableAmount > 0)
            //                 {
            //                     array_push($item_data, [
            //                         'cost_centre_id' => $cost_center_id,
            //                         'chart_of_account_id' =>  $emp_adv_acc_id,
            //                         'debit' => 0,
            //                         'credit' => $total_adjusted_amount,
            //                         'narration' => "BILL IOU adjustment:: employee advance credit". $employee->name.' ['.$employee->associate_id.']',
            //                         'type' => 'bill_iou_adjustment',
            //                         'source' => $bill_adjustment->id,
            //                     ]);
            //                     if($request->total_vat_amount > 0)
            //                     {
            //                         array_push($item_data, [
            //                             'cost_centre_id' => $cost_center_id,
            //                             'chart_of_account_id' => $vat_acc_id ,
            //                             'debit' => 0,
            //                             'credit' => $request->total_vat_amount,
            //                             'narration' => "Bill IOU adjustment :: vat credit",
            //                             'type' => 'bill_iou_adjustment',
            //                             'source' => $bill_adjustment->id
            //                         ]);
            //                         $json_data->details[] = ['key'=> 'VAT AMOUNT','value'=> 'BDT '.number_format($request->total_vat_amount,2,'.',',')];
            //                     }
            //                     if($request->total_tax_amount > 0)
            //                     {
            //                         array_push($item_data, [
            //                             'cost_centre_id' => $cost_center_id,
            //                             'chart_of_account_id' => $tax_acc_id ,
            //                             'debit' => 0,
            //                             'credit' => $request->total_tax_amount,
            //                             'narration' => "Bill IOU adjustment :: tax credit",
            //                             'type' => 'bill_iou_adjustment',
            //                             'source' => $bill_adjustment->id
            //                         ]);
            //                         $json_data->details[] = ['key'=> 'TAX AMOUNT','value'=> 'BDT '.number_format($request->total_tax_amount,2,'.',',')];
            //                     }
            //                     array_push($item_data, [
            //                         'cost_centre_id' => $cost_center_id,
            //                         'chart_of_account_id' => $cash_acc_id ,
            //                         'debit' => 0,
            //                         'credit' => $payableAmount,
            //                         'narration' => "Bill IOU adjustment :: cash paid",
            //                         'type' => 'bill_iou_adjustment',
            //                         'source' => $bill_adjustment->id
            //                     ]);
            //                     $json_data->details[] = ['key'=> 'CASH PAID AMOUNT','value'=> 'BDT '.number_format($payableAmount,2,'.',',')];
            //                 }elseif($receivableAmount > 0){
            //                     array_push($item_data, [
            //                         'cost_centre_id' => $cost_center_id,
            //                         'chart_of_account_id' =>  $emp_adv_acc_id,
            //                         'debit' => 0,
            //                         'credit' => $total_adjusted_amount,
            //                         'narration' => "BILL IOU adjustment :: employee advance credit ". $employee->name.' ['.$employee->associate_id.']',
            //                         'type' => 'bill_iou_adjustment',
            //                         'source' => $bill_adjustment->id,
            //                     ]);
            //                     if($request->total_vat_amount > 0)
            //                     {
            //                         array_push($item_data, [
            //                             'cost_centre_id' => $cost_center_id,
            //                             'chart_of_account_id' => $vat_acc_id ,
            //                             'debit' => 0,
            //                             'credit' => $request->total_vat_amount,
            //                             'narration' => "Bill IOU adjustment :: vat credit",
            //                             'type' => 'bill_iou_adjustment',
            //                             'source' => $bill_adjustment->id
            //                         ]);
            //                         $json_data->details[] = ['key'=> 'VAT AMOUNT','value'=> 'BDT '.number_format($request->total_vat_amount,2,'.',',')];
            //                     }
            //                     if($request->total_tax_amount > 0)
            //                     {
            //                         array_push($item_data, [
            //                             'cost_centre_id' => $cost_center_id,
            //                             'chart_of_account_id' => $tax_acc_id ,
            //                             'debit' => 0,
            //                             'credit' => $request->total_tax_amount,
            //                             'narration' => "Bill IOU adjustment :: tax credit",
            //                             'type' => 'bill_iou_adjustment',
            //                             'source' => $bill_adjustment->id
            //                         ]);
            //                         $json_data->details[] = ['key'=> 'TAX AMOUNT','value'=> 'BDT '.number_format($request->total_tax_amount,2,'.',',')];
            //                     }
            //                     array_push($item_data, [
            //                         'cost_centre_id' => $cost_center_id,
            //                         'chart_of_account_id' => $cash_acc_id ,
            //                         'debit' => $receivableAmount,
            //                         'credit' => 0,
            //                         'narration' => "BILL IOU adjustment :: cash received from ". $employee->name.' ['.$employee->associate_id.']',
            //                         'type' => 'bill_iou_adjustment',
            //                         'source' => $bill_adjustment->id
            //                     ]);
            //                     $json_data->details[] = ['key'=> 'CASH RECEIVED AMOUNT','value'=> 'BDT '.number_format($receivableAmount,2,'.',',')];

            //                 }else{
            //                     if($request->total_vat_amount > 0)
            //                     {
            //                         array_push($item_data, [
            //                             'cost_centre_id' => $cost_center_id,
            //                             'chart_of_account_id' => $vat_acc_id ,
            //                             'debit' => 0,
            //                             'credit' => $request->total_vat_amount,
            //                             'narration' => "Bill IOU adjustment :: vat credit",
            //                             'type' => 'bill_iou_adjustment',
            //                             'source' => $bill_adjustment->id
            //                         ]);
            //                         $json_data->details[] = ['key'=> 'VAT AMOUNT','value'=> 'BDT '.number_format($request->total_vat_amount,2,'.',',')];
            //                     }
            //                     if($request->total_tax_amount > 0)
            //                     {
            //                         array_push($item_data, [
            //                             'cost_centre_id' => $cost_center_id,
            //                             'chart_of_account_id' => $tax_acc_id ,
            //                             'debit' => 0,
            //                             'credit' => $request->total_tax_amount,
            //                             'narration' => "Bill IOU adjustment :: tax credit",
            //                             'type' => 'bill_iou_adjustment',
            //                             'source' => $bill_adjustment->id
            //                         ]);
            //                         $json_data->details[] = ['key'=> 'TAX AMOUNT','value'=> 'BDT '.number_format($request->total_tax_amount,2,'.',',')];
            //                     }
            //                     array_push($item_data, [
            //                         'cost_centre_id' => $cost_center_id,
            //                         'chart_of_account_id' => $emp_adv_acc_id,
            //                         'debit' => 0,
            //                         'credit' => $total_adjusted_amount,
            //                         'narration' => "BILL IOU adjustment :: employee advance credit  ". $employee->name.' ['.$employee->associate_id.']',
            //                         'type' => 'bill_iou_adjustment',
            //                         'source' => $bill_adjustment->id
            //                     ]);
            //                 }
            //                 $json_data->details[] =['key'=> 'BILL AMOUNT','value'=> 'BDT '.number_format($request->total_bill_amount,2,'.',',')];
            //             }

            //             if(collect($item_data)->sum('debit') == collect($item_data)->sum('credit'))
            //             {
            //                 $journal = $this->financeService->saveLedgerEntries(5, date('Y-m-d H:i:s'), 1, '', 'Bill IOU Adjustment', $item_data,$exchangeRateId, 0, 0, 0, $cost_center_id, $json_data);
            //                 if(count($vatTaxData)>0)
            //                 {
            //                     $vatTaxJournal = $this->financeService->saveLedgerEntries(5, date('Y-m-d H:i:s'), 1, '', 'Bill Vat & Tax', $vatTaxData,$exchangeRateId, 0, 0, 0, $cost_center_id, $vat_tax_json_data);
            //                 }
            //                 if($journal['success'] == true)
            //                 {
            //                     EmployeeLedger::create([
            //                         'employee_id' => $created_by,
            //                         'date' => date('Y-m-d'),
            //                         'debit' => 0,
            //                         'credit' => $total_adjusted_amount,
            //                         'payment_type' => 'cash',
            //                         'payment_details' => 'Bill IOU Adjustment',
            //                         'notes' =>  $request->remarks ? $request->remarks : 'IOU ::'.implode(', ',collect($adjusted_ious)->pluck('iou_code')->all()).' adjusted',
            //                         'bank_account_id' => 0,
            //                         'exchange_rate_id' => $exchangeRateId,
            //                         'subject_type' => 'App\Models\PmsModels\IOU',
            //                         'subject_id'   => $iou_data->id,
            //                         'entry_id' => $journal['entry']->id
            //                     ]);
            //                     $data['entry'] =  $journal['entry'];
            //                     $data['status'] = 'success';
            //                     $data['message'] = 'Bills successfully adjusted';
            //                 }else{
            //                     DB::rollback();
            //                     $data['message'] = 'Failed to create bill journal!';
            //                     return response()->json($data);
            //                 }
            //             }else{
            //                 DB::rollback();
            //                 $data['message'] = 'Failed to create bill journal beacuse debit and credit balance mismatch!';
            //                 return response()->json($data);
            //             }

            //         }
            //     }else{
            //         $data['message'] = 'No IOU Found for adjustment!';
            //     }
            // }
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

}
