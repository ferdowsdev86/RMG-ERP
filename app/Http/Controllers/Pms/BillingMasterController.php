<?php

namespace App\Http\Controllers\Pms;

use App\User;
use App\Models\Hr\Unit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\PmsModels\Suppliers;
use App\Models\PmsModels\BillingChild;
use App\Models\PmsModels\BillingMaster;
use App\Http\Controllers\BaseController;
use App\Models\PmsModels\SupplierPayment;
use Illuminate\Support\Facades\Validator;
use App\Models\PmsModels\Grn\GoodsReceivedNote;
use App\Models\PmsModels\Product;
use App\Models\PmsModels\Purchase\PurchaseOrder;
use App\Models\PmsModels\Purchase\PurchaseOrderEntry;
use App\Models\PmsModels\PurchaseOrderAmend;
use Rap2hpoutre\FastExcel\FastExcel;
use App\Models\PmsModels\Purchase\PurchaseOrderAppend;
use App\Models\PmsModels\Requisition;
use App\Models\PmsModels\LocalSupplier;
use App\Models\Merch\Supplier;
use App\Models\BillTracking\BillReceive;
use App\Models\Inventory\MrSupplier;

class BillingMasterController extends BaseController
{
    protected $model;
    public function __construct(BillingMaster $model)
    {
        $this->model = $model;
        ini_set('zlib.output_compression', 1);
        ini_set('max_execution_time', 1500);
    }

    public function index()
    {
        // $qry = SupplierPayment::where('bill_type', 'po-advance')
        // ->where('paid_amount', '>', 0)
        // ->select(
        //     'purchase_order_id as po_id',
        //     DB::raw("sum(total_amount) as adv_amount")
        // )
        // ->groupBy('purchase_order_id')
        // ->orderBy('po_id', 'desc')
        // ->get()
        // ->keyBy('po_id');
        // $bms = BillingMaster::whereIn('status', ['2', '4', '5'])
        // ->whereIn('payment_status', ['0','1'])
        // ->where('agingable_amount', 0)
        // ->where('aging_flag', 0)
        // ->select('id', 'po_id', 'bill_amount')
        // ->orderBy('po_id', 'desc')
        // ->get();
        // foreach($bms as $bms_ftc){
        //     if(isset($qry[$bms_ftc->po_id])){
        //         $agingable_amount = $bms_ftc->bill_amount - $qry[$bms_ftc->po_id]['adv_amount'];
        //         if($agingable_amount > 0){
        //             $upd = BillingMaster::find($bms_ftc->id);
        //             $upd->agingable_amount = $agingable_amount;
        //             $upd->aging_flag = 1;
        //             $upd->update();
        //         }
        //     }
        // }
        // return 3;
        
        if(auth()->user()->canany(['Bill List']))
        {
            $data['title'] = 'Bill List';
            $data['units'] = Unit::select('hr_unit_id','hr_unit_name')->where('hr_unit_id','<>',5)->get();
            $data['users'] = User::join('hr_as_basic_info','users.associate_id','hr_as_basic_info.associate_id')
            ->selectRaw("users.id,CONCAT(users.name,' | ',users.associate_id) as name,hr_as_basic_info.as_department_id")->get();
            $data['suppliers'] = Supplier::select('sup_id as id','sup_name as name')->where('status', 1)->orderBy('sup_name', 'asc')->get();
            $data['local_suppliers'] = LocalSupplier::orderBy('name', 'asc')->get();
            // $data['po_list'] = PurchaseOrder::whereHas('relGoodReceiveNote')->with('relQuotation.relSuppliers')->where([['bill_status','<>',1],['is_send','yes']])->get();
            return view('pms.backend.pages.billing.bill-list',$data);
        }else{
            return redirect()->back()->with('Unauthorized');
        }
    }

    public function managementLocalBills(){
        $suppliers = DB::table('pms.billing_master as bm')
            ->join('mr_supplier as sp', 'sp.sup_id', 'bm.supplier_id')
            ->where('bm.status', '5')
            ->select('sp.sup_name as name', 'sp.sup_id as id')
            ->groupBy('bm.supplier_id')
            ->orderBy('sp.sup_name', 'asc')
            ->get();

        $data = [
            'units' => Unit::orderBy('hr_unit_short_name', 'asc')->get(),
            'suppliers' => $suppliers
        ];
        return view('pms.backend.pages.billing.management-approval-pending', compact('data'));
    }

    public function managementLocalBillStatusChange(Request $e){
        $bill_ids = $e->selectedBills;
        if(count($bill_ids) > 0){
            foreach($bill_ids as $bill_id){
                $qry = BillingMaster::find($bill_id['id']);
                $history = json_decode($qry->history);
                $history[] = (Object)[
                    'status' => 2,
                    'name' => auth()->user()->name.' ('.auth()->user()->associate_id.')',
                    'remarks' => $e->comment,
                    'message' => 'Bill Approved by Management',
                    'date' => now()
                ];
                $qry->status = '2';
                $qry->management_remarks = $e->comment;
                $qry->history = json_encode($history);
                $qry->save();
            }

            return response()->json([
                'type' => 'success',
                'message' => 'Action Successful'
            ]);
        }
        
        $qry = BillingMaster::find($e->bill_id);
        $history = json_decode($qry->history);
        $history[] = (Object)[
            'status' => 2,
            'name' => auth()->user()->name.' ('.auth()->user()->associate_id.')',
            'remarks' => $e->comment,
            'message' => 'Bill Approved by Management',
            'date' => now()
        ];
        $qry->status = $e->bill_approve == true ? '2' : ($e->bill_reject == true ? '7' : $qry->status);
        $qry->management_remarks = $e->comment;
        $qry->history = json_encode($history);
        $qry->save();
        return response()->json([
            'type' => 'success',
            'message' => 'Action Successful'
        ]);
    }

    public function managementLocalBillData(Request $e){
        $unit_id = $e->unit_id ?? "";
        $supplier_id = $e->supplier_id ?? "";
        $bill_no = $e->bill_no ?? "";
        $amount = $e->amount ?? "";

        $qry = DB::table('pms.billing_master as bm')
        ->join('pms.purchase_orders as po', 'bm.po_id', 'po.id')
        ->join('pms.cost_centres as cc', 'cc.id', 'po.cost_centre_id')
        ->join('mr_supplier as sp', 'sp.sup_id', 'bm.supplier_id')
        ->join('hr_unit as u', 'u.hr_unit_id', 'po.hr_unit_id')
        ->join('users as usr', 'usr.id', 'bm.created_by')
        ->when($unit_id, function($q) use ($unit_id){
            $q->whereIn('po.hr_unit_id', $unit_id);
        })
        ->when($supplier_id, function($q) use ($supplier_id){
            $q->where('bm.supplier_id', $supplier_id);
        })
        ->when($bill_no, function($q) use ($bill_no){
            $q->where('bm.bill_no', 'like', '%'.$bill_no.'%');
        })
        ->when($amount, function($q) use ($amount){
            $q->where('bm.bill_amount', $amount);
        })
        ->where('bm.status', '5')
        ->select(
            'bm.id',
            'bm.bill_no',
            'bm.bill_date',
            'bm.bill_amount',
            'sp.sup_name as supplier',
            'po.reference_no as po_no',
            'u.hr_unit_short_name as unit',
            'usr.name as createdby',
            'cc.name as dept',
            'po.id as po_id',
            'po.discount',
            'po.vat',
            'po.gross_price',
            DB::raw('DATE(bm.created_at) as created_at')
        )
        ->orderBy('bm.created_at', 'desc')
        ->get()
        ->map(function($item){
            $item->po_items = DB::table('pms.purchase_order_items as poi')
                ->join('pms.products as p', 'p.id', 'poi.product_id')
                ->select(
                    'p.name as item',
                    'poi.unit_price',
                    'poi.qty',
                    'poi.sub_total_price as sub_total'
                )
                ->where('poi.po_id', $item->po_id)
                ->get();
            return $item;
        });
        return $qry;
    }

    public function auditExcelDownload(Request $request)
    {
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
        if (!empty($request->audit_from_date)) {
            $this->model->setAuditFromDate($request->audit_from_date);
        }
        if (!empty($request->audit_to_date)) {
            $this->model->setAuditToDate($request->audit_to_date);
        }
        if ($request->status >= 0 && $request->status !== null) {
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
        if (!empty($request->local_supplier_id)) {
            $this->model->setIjoSupplierID($request->local_supplier_id);
        }
        if (!empty($request->unit_id)) {
            $this->model->setUnitID($request->unit_id);
        }
        $this->model->setAuditExcelDownload(1);

        $this->set_datatable_default_properties($request);//set datatable default properties
        $list = $this->model->getDatatableList();//get table data
        $departmens  = department_by_id();
        $no = $request->input('start');
        return $this->excelDownload($list,$departmens);
    }

    private function excelDownload($data,$departmens)
    {
        $filename = storage_path('purchase-bill-list.xlsx');

       (new FastExcel($data))->export($filename, function($q) use ($departmens){
            // dd($q);
            $history = $q->history ? json_decode($q->history) : [];
            $remarks = '';
            $sent_to_audit = '';
            if(count($history) > 0)
            {
                $h = collect($history)->whereIn('message',['Bill audited and approved','Bill audited and sent to audit head for approval'])->groupBy('message')->map(function($s){
                    return $s->first();
                })->all();
                if(isset($h['Bill audited and approved']))
                {
                    $remarks = $h['Bill audited and approved']->remarks;
                }
                if(isset($h['Bill audited and sent to audit head for approval']))
                {
                    $remarks = $h['Bill audited and sent to audit head for approval']->remarks;
                }

                $sta = collect($history)->whereIn('message',['Bill sent to audit'])->groupBy('message')->map(function($s){
                    return $s->first();
                })->all();
                if(isset($sta['Bill sent to audit']))
                {
                    $sent_to_audit = isset($sta['Bill sent to audit']->date) ? date('Y-m-d', strtotime($sta['Bill sent to audit']->date)) : '';
                }
            }

            $requisition = Requisition::with('requisitionItems')->find($q->purchase_order->purchaseOrderRequisitions[0]['requisition_id']);

            return [
                // 'unit' => optional($q->purchase_order->Unit)->hr_unit_short_name ?? null,
                'Unit' => isset($q->purchase_order->Unit) ? $q->purchase_order->Unit->hr_unit_short_name : null,
                'PO NO' => optional($q->purchase_order)->reference_no ?? null,
                'Requisition NO' => $requisition ? $requisition->reference_no : null,
                'Supplier' => $q->supplier_id == 2298 ? 'Local Purchase' : optional($q->supplier)->sup_name,
                'Bill No' => $q->bill_no,
                'Bill Date' => $q->bill_date,
                'Bill Input Date' => $q->created_at,
                'Sent to Audit' => $sent_to_audit,
                'Audit Date' => $q->entry ? $q->entry->date : '',
                'Bill Amount' => $q->bill_amount,
                'Submitted By' => optional($q->creator)->name,
                'Requisition by' => isset($requisition->creator->employee) ? $requisition->creator->employee->as_name : null,
                'Department' => isset($requisition->creator->employee->as_department_id) ? $departmens[$requisition->creator->employee->as_department_id]['hr_department_name'] : null,
                'Audited By' => optional($q->auditor)->name,
                'Audit Date' => $q->audit_date,
                'Status' => $q->status == '2' ? 'Approve' : ($q->status == 3 ? 'Rejected' : ($q->status == '5' ? 'Sent to Top Management' : 'Sent to Audit Head')),
                'Remarks' => $remarks
            ];
        });
        return response()->download($filename)->deleteFileAfterSend(true);
    }

    public function get_bank_transactions(Request $e){
        $data = DB::table('pms.entry_items as ei')
            ->join('pms.entries as e', 'ei.entry_id', 'e.id')
            ->join('pms.cost_centres as cc', 'cc.id', 'ei.cost_centre_id')
            ->join('pms.entry_types as et', 'et.id', 'e.entry_type_id')
            ->select(
                'ei.amount',
                'ei.debit_credit',
                'ei.entry_id',
                'ei.narration',
                'e.code',
                'e.date',
                'e.source_point',
                'cc.name as cost_center',
                'et.name as entry_type'
            )
            ->where('ei.chart_of_account_id', $e->coa_id)
            ->get();

        $arr['data'] = [];
        $total_dr = $total_cr = 0;
        foreach($data as $ftc){
            $dr = $ftc->debit_credit == 'D' ? $ftc->amount : 0;
            $cr = $ftc->debit_credit == 'C' ? $ftc->amount : 0;

            $arr['data'][] = [
                'debit' => number_format($dr),
                'credit' => number_format($cr),
                'entry_id' => $ftc->entry_id,
                'entry_type' => $ftc->entry_type,
                'narration' => $ftc->narration,
                'code' => $ftc->code,
                'date' => $ftc->date,
                'source_point' => $ftc->source_point,
                'cost_center' => $ftc->cost_center
            ];

            $total_dr += $dr;
            $total_cr += $cr;
        }

        $arr['total_dr'] = number_format($total_dr);
        $arr['total_cr'] = number_format($total_cr);
        return $arr;
    }

    public function bill_po_list()
    {

        $regularPurchase = PurchaseOrder::whereHas('relGoodReceiveNote')->whereDoesntHave('amends')->with('relQuotation.relSuppliers')->where([['bill_status','<>',1],['is_send','yes']])->get();
        $servicePurchase = PurchaseOrder::with(['relQuotation.relSuppliers'])->whereDoesntHave('amends')->where([['bill_status','<>',1],['is_send','yes'],['type',2]])->get();
        $amendPurchase = PurchaseOrder::whereHas('last_locked_amend',function($q){
            $q->where([['bill_status','<>',1],['grn_status',1],['lock_status',1]])->whereIn('approval_status',[4,5]);
        })->with(['relQuotation.relSuppliers','last_locked_amend' => function($q) {
            $q->where([['bill_status', '<>', 1], ['grn_status', 1],['lock_status',1]])->whereIn('approval_status',[4,5]);
        }])->where('type',1)->get();
        $serviceAmendPurchase = PurchaseOrder::whereHas('last_locked_amend',function($q){
            $q->where([['bill_status','<>',1],['lock_status',1]])->whereIn('approval_status',[4,5]);
        })->with(['relQuotation.relSuppliers','last_locked_amend' => function($q) {
            $q->where([['bill_status', '<>', 1], ['lock_status',1]])->whereIn('approval_status',[4,5]);
        }])->where('type',2)->get();
        // dd($amendPurchase);
        $purchaseOrders  = collect($regularPurchase)->merge($servicePurchase)->merge($amendPurchase)->merge($serviceAmendPurchase);
        return response()->json($purchaseOrders);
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
            if (!empty($request->audit_from_date)) {
                $this->model->setAuditFromDate($request->audit_from_date);
            }
            if (!empty($request->audit_to_date)) {
                $this->model->setAuditToDate($request->audit_to_date);
            }
            if ($request->status >= 0 && $request->status !== null) {
                $this->model->setStatus($request->status);
            }
            if (!empty($request->payment_status)) {
                $this->model->setPaymentStatus($request->payment_status);
            }
            if (in_array($request->verify_status, [0, 1])) {
                $this->model->setVerifyStatus($request->verify_status);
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
            if (!empty($request->local_supplier_id)) {
                $this->model->setIjoSupplierID($request->local_supplier_id);
            }
            if (!empty($request->unit_id)) {
                $this->model->setUnitID($request->unit_id);
            }

            $this->set_datatable_default_properties($request);//set datatable default properties
            $list = $this->model->getDatatableList();//get table data
            $data = [];
            $no = $request->input('start');
            $ijo_suppliers = LocalSupplier::all()->keyBy('id');
            foreach ($list as $value) {
                $action = '';
                if(auth()->user()->hasRole('Super Admin'))
                {
                    if(!in_array($value->status,[1,2])){
                        $action .= '<a class="dropdown-item btn btn-sm edit_item" href="javascript:void(0)" onclick="UploadPOAttachment($(this))"  data-id="' . $value->id . '"><i class="fa fa-edit text-primary"></i> Edit</a>';
                        if($value->bill_no && $value->invoice_file)
                        {
                            $action .= '<a class="dropdown-item btn btn-sm send_audit" href="javascript:void(0)" onclick="sendToAudit($(this))"  data-id="' . $value->id . '" data-bill="'.$value->bill_no.'"><i class="fa fa-paper-plane text-success"></i> Send To Audit</a>';
                        }
                    }
                    $action .= '<a class="dropdown-item btn btn-sm" href="javascript:void(0)" onclick="bill_history($(this))" data-id="' . $value->id . '" data-bill="'.$value->bill_no.'"><i class="fa fa-history text-warning"></i>Bill History</a>';
                }elseif(auth()->user()->canany(['Bill Edit']) && !auth()->user()->canany(['Bill Approval Audit Head','Bill Approval Audit'])){
                    if(!in_array($value->status,[1,2])){
                        $action .= '<a class="dropdown-item btn btn-sm edit_item" href="javascript:void(0)" onclick="UploadPOAttachment($(this))"  data-id="' . $value->id . '"><i class="fa fa-edit text-primary"></i> Edit</a>';
                        if($value->bill_no && $value->invoice_file)
                        {
                            $action .= '<a class="dropdown-item btn btn-sm send_audit" href="javascript:void(0)" onclick="sendToAudit($(this))"  data-id="' . $value->id . '" data-bill="'.$value->bill_no.'"><i class="fa fa-paper-plane text-success"></i> Send To Audit</a>';
                        }
                    }
                }elseif (auth()->user()->canany(['Bill Approval Audit Head','Bill Approval Audit'])) {
                    $action .= '<a class="dropdown-item btn btn-sm" href="javascript:void(0)" onclick="bill_history($(this))" data-id="' . $value->id . '" data-bill="'.$value->bill_no.'"><i class="fa fa-history text-warning"></i>Bill History</a>';
                }
                $no++;
                
                $requisition = Requisition::with('requisitionItems')->find($value->purchase_order->purchaseOrderRequisitions[0]['requisition_id']);

                $supplier_name = "";
                if($value->local_supplier_id){
                    $supplier_name = $ijo_suppliers[$value->local_supplier_id]['name'].' (Internal Job Order)';
                } else if(isset($value->purchase_order->relQuotation->relSuppliers->sup_name)){
                    $supplier_name = $value->purchase_order->relQuotation->relSuppliers->sup_name . ' (' . $value->purchase_order->relQuotation->relSuppliers->sup_code . ')';
                }
                
                $row = [];
                $row[] = $no;
                $row[] = optional($value->purchase_order->unit)->hr_unit_short_name;
                $row[] = '<a href="javascript:void(0)" onclick="billDetails('.$value->id.')"  class="font-weight-bold text-success font-weight-bold">'.$value->bill_no.'</a>';
                $row[] = $value->bill_date ? date('M d, Y', strtotime($value->bill_date)) : '';
                $row[] = $value->created_at ? date('M d, Y', strtotime($value->created_at)) : '';
                // $row[] = $value->entry && $value->entry->subject_type == 'po-bill' ? date('M d, Y', strtotime($value->date)) : '';
                $row[] =  '<a href="javascript:void(0)" onclick="purchaseOrderDetails($(this))" class="font-weight-bold text-primary"
                data-src="'.url('/pms/purchase/order-list/'.$value->po_id.'/show').($value->po_amend_id ? '?amend_id='.$value->po_amend_id : '').'">'.optional($value->purchase_order)->reference_no.($value->po_amend_id ? ' Amend-'.optional($value->po_amend)->amend_no : '').'</a>';
                // $row[] = $requisition ? $requisition->reference_no : '';
                $row[] = $supplier_name;
                $row[] = $value->purchase_order->gross_price;
                $row[] = poAdvance($value->po_id)['advance'];
                $row[] = $value->bill_amount;
                $row[] = $value->creator->name.'<br>('.$value->creator->associate_id.')';
                $row[] = $value->status == 0 ? 'N/A' : ((int) $value->purchase_order->verify_status === 1 ? "<label class='badge badge-success'>Verified</label>" : "<label class='badge badge-danger'>Not Verified</label>");

                if(auth()->user()->canany(['Bill Approval Audit Head']))
                {
                    if(in_array($value->status,[1,4]))
                    {
                        $row[] = "<select class='form-control approval_status' id='approval_status_.$value->id.' onchange='ChangeApprovalStatus(this.value,$value->id,`$value->bill_no`)'>
                        <option value=''>Pending</option>
                        <option value='2' data-id='$value->id'>Approve</option>
                        <option value='3' data-id='$value->id'>Reject</option>
                        </select>";
                    }else{
                        if($value->status == 0)
                        {
                            $row[] = "<span class='btn btn-sm btn-outline-warning'>Draft</span>";
                        }elseif ($value->status == 1) {
                            $row[] = "<span class='btn btn-sm btn-outline-primary'  onclick='bill_history($(this))'  data-id='" . $value->id . "' data-bill='".$value->bill_no."'>Sent To Audit</span>";
                        }elseif ($value->status == 2) {
                            if ($value->status == 2 && $value->finance_status == 1) {
                                if($value->payment_status == 1){
                                    $row[] = "<span class='btn btn-sm btn-outline-info' onclick='bill_history($(this))'  data-id='" . $value->id . "' data-bill='".$value->bill_no."'>Partially Complete</span>";
                                }elseif($value->payment_status == 2){
                                    $row[] = "<span class='btn btn-sm btn-outline-success' onclick='bill_history($(this))'  data-id='" . $value->id . "' data-bill='".$value->bill_no."'>Complete</span>";
                                }else{
                                    $row[] = "<span class='btn btn-sm btn-outline-black' onclick='bill_history($(this))'  data-id='" . $value->id . "' data-bill='".$value->bill_no."'>Sent for Settlement</span>";
                                }

                            }elseif ($value->status == 2 && $value->finance_status == 2) {
                                $row[] = "<span class='btn btn-sm btn-outline-danger' onclick='bill_history($(this))'  data-id='" . $value->id . "' data-bill='".$value->bill_no."'>Finance Rejected</span>";
                            }else{
                                $row[] = "<span class='btn btn-sm btn-outline-success' onclick='bill_history($(this))'  data-id='" . $value->id . "' data-bill='".$value->bill_no."'>Sent to Finance Approval</span>";
                            }

                        }elseif ($value->status == 3) {
                            $row[] = "<span class='btn btn-sm btn-outline-danger' onclick='bill_history($(this))'  data-id='" . $value->id . "' data-bill='".$value->bill_no."'>Audit Rejected</span>";
                        }elseif ($value->status == 4) {
                            $row[] = "<span class='btn btn-sm btn-outline-info' onclick='bill_history($(this))'  data-id='" . $value->id . "' data-bill='".$value->bill_no."'>Sent To Audit HOD</span>";
                        }elseif ($value->status == 5) {
                            $row[] = "<span class='btn btn-sm btn-outline-info' onclick='bill_history($(this))'  data-id='" . $value->id . "' data-bill='".$value->bill_no."'>Sent to Top Management</span>";
                        }
                    }

                }elseif (auth()->user()->canany(['Bill Approval Audit'])) {
                    if($value->status == 1)
                    {
                        $row[] = "<select class='form-control approval_status' id='approval_status_.$value->id.' onchange='ChangeApprovalStatus(this.value,$value->id,`$value->bill_no`)'>
                        <option value=''>Pending</option>
                        <option value='".($value->bill_amount > 50000 ? 4 : 2)."' data-id='$value->id'>Approve</option>
                        <option value='3' data-id='$value->id'>Reject</option>
                        </select>";
                    }else{
                        if($value->status == 0)
                        {
                            $row[] = "<span class='btn btn-sm btn-outline-warning'>Draft</span>";
                        }elseif ($value->status == 1) {
                            $row[] = "<span class='btn btn-sm btn-outline-primary' onclick='bill_history($(this))'  data-id='" . $value->id . "' data-bill='".$value->bill_no."'>Sent To Audit</span>";
                        }elseif ($value->status == 2) {
                            if ($value->status == 2 && $value->finance_status == 1) {
                                if($value->payment_status == 1){
                                    $row[] = "<span class='btn btn-sm btn-outline-info' onclick='bill_history($(this))'  data-id='" . $value->id . "' data-bill='".$value->bill_no."'>Partially Complete</span>";
                                }elseif($value->payment_status == 2){
                                    $row[] = "<span class='btn btn-sm btn-outline-success' onclick='bill_history($(this))'  data-id='" . $value->id . "' data-bill='".$value->bill_no."'>Complete</span>";
                                }else{
                                    $row[] = "<span class='btn btn-sm btn-outline-black' onclick='bill_history($(this))'  data-id='" . $value->id . "' data-bill='".$value->bill_no."'>Sent for Settlement</span>";
                                }

                            }elseif ($value->status == 2 && $value->finance_status == 2) {
                                $row[] = "<span class='btn btn-sm btn-outline-danger' onclick='bill_history($(this))'  data-id='" . $value->id . "' data-bill='".$value->bill_no."'>Finance Rejected</span>";
                            }else{
                                $row[] = "<span class='btn btn-sm btn-outline-success' onclick='bill_history($(this))'  data-id='" . $value->id . "' data-bill='".$value->bill_no."'>Sent to Finance Approval</span>";
                            }
                        }elseif ($value->status == 3) {
                            $row[] = "<span class='btn btn-sm btn-outline-danger' onclick='bill_history($(this))'  data-id='" . $value->id . "' data-bill='".$value->bill_no."'>Audit Rejected</span>";
                        }elseif ($value->status == 4) {
                            $row[] = "<span class='btn btn-sm btn-outline-info' onclick='bill_history($(this))'  data-id='" . $value->id . "' data-bill='".$value->bill_no."'>Sent To Audit HOD</span>";
                        }elseif ($value->status == 5) {
                            $row[] = "<span class='btn btn-sm btn-outline-info' onclick='bill_history($(this))'  data-id='" . $value->id . "' data-bill='".$value->bill_no."'>Sent to Top Management</span>";
                        }
                    }
                }else{
                    if($value->status == 0)
                    {
                        $row[] = "<span class='btn btn-sm btn-outline-warning'>Draft</span>";
                    }elseif ($value->status == 1) {
                        $row[] = "<span class='btn btn-sm btn-outline-primary' onclick='bill_history($(this))'  data-id='" . $value->id . "' data-bill='".$value->bill_no."'>Sent To Audit</span>";
                    }elseif ($value->status == 2) {
                        if ($value->status == 2 && $value->finance_status == 1) {
                            if($value->payment_status == 1){
                                $row[] = "<span class='btn btn-sm btn-outline-info' onclick='bill_history($(this))'  data-id='" . $value->id . "' data-bill='".$value->bill_no."'>Partially Complete</span>";
                            }elseif($value->payment_status == 2){
                                $row[] = "<span class='btn btn-sm btn-outline-success' onclick='bill_history($(this))'  data-id='" . $value->id . "' data-bill='".$value->bill_no."'>Complete</span>";
                            }else{
                                $row[] = "<span class='btn btn-sm btn-outline-black' onclick='bill_history($(this))'  data-id='" . $value->id . "' data-bill='".$value->bill_no."'>Sent for Settlement</span>";
                            }

                        }elseif ($value->status == 2 && $value->finance_status == 2) {
                            $row[] = "<span class='btn btn-sm btn-outline-danger' onclick='bill_history($(this))'  data-id='" . $value->id . "' data-bill='".$value->bill_no."'>Finance Rejected</span>";
                        }else{
                            $row[] = "<span class='btn btn-sm btn-outline-success' onclick='bill_history($(this))'  data-id='" . $value->id . "' data-bill='".$value->bill_no."'>Sent to Finance Approval</span>";
                        }
                    }elseif ($value->status == 3) {
                        $row[] = "<span class='btn btn-sm btn-outline-danger' onclick='bill_history($(this))'  data-id='" . $value->id . "' data-bill='".$value->bill_no."'>Audit Rejected</span>";
                    }elseif ($value->status == 4) {
                        $row[] = "<span class='btn btn-sm btn-outline-info' onclick='bill_history($(this))'  data-id='" . $value->id . "' data-bill='".$value->bill_no."'>Sent To Audit HOD</span>";
                    }elseif ($value->status == 5) {
                        $row[] = "<span class='btn btn-sm btn-outline-info' onclick='bill_history($(this))'  data-id='" . $value->id . "' data-bill='".$value->bill_no."'>Sent to Top Management</span>";
                    }
                }

                $row[] = $value->audited_by ? $value->auditor->name.'<br>('.$value->auditor->associate_id.')' : '';
                if($value->status == 2 && $value->payment_status == 0)
                {
                    $row[] = "<span class='btn btn-sm btn-outline-warning'>Not Paid</span>";
                }elseif ($value->status == 2 &&$value->payment_status == 1) {
                    $row[] = "<span class='btn btn-sm btn-outline-primary'>Partially Paid</span>";
                }elseif ($value->status == 2 && $value->payment_status == 2) {
                    $row[] = "<span class='btn btn-sm btn-outline-success'>".(strpos($value->purchase_order->reference_no,'IJO') !== false ? 'IOU Adjusted' : 'Full Paid')."</span>";
                }else{
                    $row[] = '';
                }

                // $row[] = $value->invoice_file ? '<a href="' . asset($value->invoice_file) . '" target="_blank" class="btn btn-primary btn-xs"><i class="las la-file-invoice"></i></a>' : '';
                // $row[] = $value->vat_file ? '<a href="' . asset($value->vat_file) . '" target="_blank" class="btn btn-success btn-xs"><i class="las la-file-invoice"></i></a>' : '';
                if(auth()->user()->canany(['Bill Edit','Bill Approval Audit Head','Bill Approval Audit']))
                {
                    $row[] = action_button($action);//custom helper function for action button
                }

                $data[] = $row;
            }
            return $this->datatable_draw($request->input('draw'),$this->model->count_all(),
            $this->model->count_filtered(), $data);
        }
    }

    public function grn_list(int $po_id, Request $request)
    {

        $data['status'] = 'error';
        $data['advance_paid'] = poAdvance($po_id)['advance'];
        // dd($data['advance_paid']);
        $purchaseOrder = PurchaseOrder::with(['amends' => function ($query) use ($request) {
            if (!empty($request->amend_id)) {
                $query->where('id', $request->amend_id);
            }
        },
            'relPurchaseOrderItems' => function ($query) use ($request) {
                if (!empty($request->amend_id)) {
                    $query->where('po_amend_id', $request->amend_id);
                }
            },
            'relPurchaseOrderItems.relProduct.category', // Load related data properly,
            'appends'
        ])
        ->where('id', $po_id)
        ->first();
        if($purchaseOrder->type == 2)
        {
            if($request->amend_id)
            {
                $amend = count($purchaseOrder->amends) > 0 ? collect($purchaseOrder->amends)->first() : [];
                $purchaseOrder->total_price = $amend->total_price ?? null;
                $purchaseOrder->vat = $amend->vat ?? null;
                $purchaseOrder->gross_price = $amend->gross_price ?? null;
            }

            $data['status'] = 'success';
            $data['po'] = $purchaseOrder;
        }else{
             $grn_list = GoodsReceivedNote::when(isset($request->amend_id) && !empty($request->amend_id),function($q) use($request){
                $q->where('po_amend_id',$request->amend_id);
             })->where([['purchase_order_id',$po_id],['bill_status','<>',1]])->get();
            if(!$grn_list->isEmpty())
            {
                $data['status'] = 'success';
                $data['grn_list'] = $grn_list;
            }
        }

        return response()->json($data);
    }

    public function store(Request $request)
    {
        // dd($request->all());
        $data['status'] = 'error';
        $po_info = PurchaseOrder::where('id', $request->po_id)->where('reference_no', 'like', 'IJO%');
        $local_supplier_id = "";
        if($po_info->exists()){
            $local_supplier_id = $request->local_supplier_id;
        }

        //existing bill check either po bill or service bill
        $bm_cq = BillingMaster::where('supplier_id', $request->supplier_id)
        ->when($local_supplier_id, function($q) use($local_supplier_id){
            $q->where('local_supplier_id', $local_supplier_id);
        })
        ->where('bill_no', $request->bill_no);
        
        $br_cq = BillReceive::where('supplier_id', $request->supplier_id)
        ->where('invoice_no', $request->bill_no)
        ->where('supplier_type', 'like', '%Supplier%');

        if($bm_cq->exists() || $br_cq->exists()){
            $data["message"] = 'Bill no '.$request->bill_no.' already submitted for this Supplier';
            return response()->json($data);
        }
        
        $rules = [
            'bill_no'  => "required",
            'invoice_file' => 'mimes:jpeg,jpg,png,gif,pdf|required',
            'vat_challan_file' => 'mimes:jpeg,jpg,png,gif,pdf|nullable'
        ];
        if($request->type == 1)
        {
            $rules['grn_id']  = "required|array";
        }

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $data["message"][] = $message;
            }
            return response()->json($data);
        }

        DB::beginTransaction();
        try {
            $invoice_file = '';
            $vat_challan_file = '';
            if ($request->hasFile('invoice_file')) {
                $invoice_file = $this->fileUpload($request->file('invoice_file'), 'upload/purchase-order/invoice');
            }
            if ($request->hasFile('vat_challan_file')) {
                $vat_challan_file = $this->fileUpload($request->file('vat_challan_file'), 'upload/purchase-order/vat-chalan');
            }
            if($request->append_id){
                // $po_info = PurchaseOrder::find($request->po_id);
                $append_info = PurchaseOrderAppend::find($request->append_id);
                $request['bill_amount'] = $append_info->amount;
                $request['vat_amount'] = 0;
                $request['sub_total_amount'] = $append_info->amount;
                $append_info->bill_status = 1;
                $append_info->save();
            }

            //$request->po_id
            $adv_amount = SupplierPayment::where('purchase_order_id', $request->po_id)
            ->where('bill_type', 'po-advance')
            ->where('paid_amount', '>', 0)
            ->sum('total_amount');
            $billed_amount = BillingMaster::where('po_id', $request->po_id)->sum('bill_amount');
            $agingable_amount = ($billed_amount + $request->bill_amount) - $adv_amount;

            $collection = collect($request->all())->only(["po_id", "bill_no","bill_date","sub_total_amount","vat_amount","bill_amount","supplier_id","local_supplier_id","remarks","transport_cost","append_id"])->merge([
                'created_by' => auth()->user()->id,
                'invoice_file' => $invoice_file,
                'vat_file' => $vat_challan_file,
                'po_amend_id' => $request->amend_id,
                'agingable_amount' => $agingable_amount > 0 ? $agingable_amount : 0
            ])->all();

            $billing_master = $this->model->create($collection);

            if($billing_master)
            {
                $purchase_order = PurchaseOrder::with('relPurchaseOrderItems')->find($request->po_id);
                if($request->type == 1)
                {
                    if(isset($request->grn_id) && count($request->grn_id) > 0)
                    {
                        $po_amend_ids = [];
                        foreach ($request->grn_id as $grn_id) {
                            $billing_child = BillingChild::create(['bm_id' => $billing_master->id,'grn_id' => $grn_id]);
                            if($billing_child)
                            {
                                $grn = GoodsReceivedNote::find($grn_id);
                                if($grn->po_amend_id)
                                {
                                    $po_amend_ids[] = $grn->po_amend_id;
                                }

                                $grn->update(['bill_status'=>1]);
                            }
                        }

                        if(count($po_amend_ids) > 0)
                        {
                            $po_amend_id = $po_amend_ids[0];
                            $total_bill_grn_qty = DB::table('pms.goods_received_items as gri')
                            ->join('pms.goods_received_notes as grn','gri.goods_received_note_id','grn.id')
                            ->where('grn.po_amend_id',$po_amend_id)
                            ->sum('qty');

                            $po_amend_products_qty = DB::table('pms.purchase_order_items as poi')
                            ->join('pms.purchase_order_amends as poa','poi.po_amend_id','poa.id')
                            ->where('poi.po_amend_id',$po_amend_id)
                            ->sum('qty');
                            $po_amend = PurchaseOrderAmend::find($po_amend_id);
                            $po_amend->bill_status = $po_amend_products_qty == $total_bill_grn_qty ? 1 : 0;
                            $po_amend->save();
                            $billingMaster = BillingMaster::find($billing_master->id);
                            $billingMaster->po_amend_id = $po_amend_id;
                            $billingMaster->save();
                        }else{
                            $po_bills_grn = DB::table('pms.billing_master as bm')
                            ->join('pms.billing_child as bc','bm.id','bc.bm_id')
                            ->where('bm.po_id',$billing_master->po_id)
                            ->pluck('bc.grn_id')->toArray();

                            $total_bill_grn_qty = DB::table('pms.goods_received_items as gri')
                            ->join('pms.goods_received_notes as grn','gri.goods_received_note_id','grn.id')
                            ->whereIn('grn.id',$po_bills_grn)
                            ->sum('qty');
                            $purchase_order->bill_status = $purchase_order->relPurchaseOrderItems->sum('qty') == $total_bill_grn_qty ? 1 : 0;
                            $purchase_order->update();
                        }

                    }
                }else{
                    $purchase_order->bill_status = $request->append_id ? 0 : 1;
                    $purchase_order->update();
                    if(!empty($request->amend_id))
                    if($request->amend_id && (int) $request->amend_id > 0)
                    {
                        PurchaseOrderAmend::find($request->amend_id)->update(['bill_status' => 1]);
                    }
                }
                $data['status'] = 'success';
                $data['message'] = 'Bill data saved successfully';
            }else{
                $data['message'] = 'Failed to save bill data';
            }
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    public function billDetails(int $id)
    {
        $bill = $this->model->with(['bill_grn.relGoodsReceivedItems','purchase_order.unit','purchase_order.relPurchaseOrderItems.relProduct.category',
        'purchase_order.purchaseOrderRequisitions.requisition','supplier','creator','auditor','auditor_head','po_amend','IjoSupplier'])->find($id);

        return view('pms.backend.pages.billing.bill-details',compact('bill'))->render();
    }

    public function edit(int $id)
    {
        $bill = $this->model->with(['bill_child','purchase_order.relPurchaseOrderItems.relProduct.category','supplier'])->find($id);
        if($bill->purchase_order->type == 1)
        {
            $grn_list = DB::table('pms.goods_received_notes')->select('id as grn_id','reference_no','grn_reference_no','grn_date as received_date','challan','challan_file','total_price','vat','gross_price',DB::raw("'0' as is_checked"))->where([['purchase_order_id',$bill->po_id],['bill_status','<>',1]])->get();
            $bill->grn_list = collect($bill->bill_child)->map(function($q){
                return (Object)[
                    'grn_id' => $q->grn_id,
                    'reference_no' => $q->grn->reference_no,
                    'grn_reference_no' => $q->grn->grn_reference_no,
                    'received_date' => $q->grn->grn_date,
                    'challan' => $q->grn->challan,
                    'challan_file' => $q->grn->challan_file,
                    'total_price' => $q->grn->total_price,
                    'vat' => $q->grn->vat,
                    'gross_price' => $q->grn->gross_price,
                    'is_checked'  => '1'
                ];
            })->merge($grn_list);
            unset($bill->bill_child);
        }

        return response()->json($bill);
    }

    public function update(Request $request)
    {
        $data['status'] = 'error';

        $po_info = PurchaseOrder::where('id', $request->po_id)->where('reference_no', 'like', 'IJO%');
        $local_supplier_id = "";
        if($po_info->exists()){
            $local_supplier_id = $request->local_supplier_id;
        }

        //check existing invoice either in po bills or service bills
        $bm_cq = BillingMaster::where('supplier_id', $request->supplier_id)
        ->when($local_supplier_id, function($q) use($local_supplier_id){
            $q->where('local_supplier_id', $local_supplier_id);
        })
        ->where('id', '<>', $request->id)
        ->where('bill_no', $request->bill_no);
        $br_cq = BillReceive::where('supplier_id', $request->supplier_id)
        ->where('invoice_no', $request->bill_no)
        ->where('supplier_type', 'like', '%Supplier%');

        if($bm_cq->exists() || $br_cq->exists()){
            $data["message"] = 'Bill no '.$request->bill_no.' already submitted for this Supplier';
            return response()->json($data);
        }

        $rules = [
            'bill_no'  => "required",
            'invoice_file' => 'mimes:jpeg,jpg,png,gif,pdf|nullable',
            'vat_challan_file' => 'mimes:jpeg,jpg,png,gif,pdf|nullable'
        ];
        if($request->type == 1)
        {
            $rules['grn_id']  = "required|array";
        }

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $data["message"][] = $message;
            }
            return response()->json($data);
        }

        DB::beginTransaction();
        try {
            $billing_master = $this->model->with('bill_grn')->find($request->id);

            $invoice_file = $billing_master->invoice_file ? $billing_master->invoice_file : '';
            $vat_challan_file = $billing_master->vat_file ? $billing_master->vat_file : '';
            if ($request->hasFile('invoice_file')) {
                $invoice_file = $this->fileUpload($request->file('invoice_file'), 'upload/purchase-order/invoice');
                if (!empty($billing_master->invoice_file) && $invoice_file ) {
                    if (file_exists(public_path($billing_master->invoice_file))) {
                        unlink(public_path($billing_master->invoice_file));
                    }
                }

            }
            if ($request->hasFile('vat_challan_file')) {
                $vat_challan_file = $this->fileUpload($request->file('vat_challan_file'), 'upload/purchase-order/vat-chalan');

                if (!empty($billing_master->vat_file) && $vat_challan_file) {
                    if (file_exists(public_path($billing_master->vat_file))) {
                        unlink(public_path($billing_master->vat_file));
                    }
                }
            }

            $adv_amount = SupplierPayment::where('purchase_order_id', $request->id)
            ->where('bill_type', 'po-advance')
            ->where('paid_amount', '>', 0)
            ->sum('total_amount');
            $billed_amount = BillingMaster::where('po_id', $request->id)->sum('bill_amount');
            $agingable_amount = ($billed_amount + $request->bill_amount) - $adv_amount;

            $collection = collect($request->all())->only(["bill_no","bill_date","bill_amount","sub_total_amount","vat_amount","remarks"])->merge([
                'updated_by'        => auth()->user()->id,
                'invoice_file'      => $invoice_file,
                'vat_file'          => $vat_challan_file,
                'agingable_amount' => $agingable_amount
            ])->all();

            $billing_master->update($collection);
            if($billing_master)
            {
                $purchase_order = PurchaseOrder::with('relPurchaseOrderItems')->find($billing_master->po_id);
                if($request->type == 1)
                {
                    if(isset($request->grn_id) && count($request->grn_id) > 0)
                    {
                        $new_grn_id = $request->grn_id;
                        $old_grn_id = collect($billing_master->bill_grn)->pluck('id')->all();
                        $removed_grn_id = array_diff($old_grn_id,$new_grn_id);
                        foreach ($request->grn_id as $grn_id) {
                            $billing_child = BillingChild::updateOrCreate(['bm_id' => $billing_master->id,'grn_id' => $grn_id],['bm_id' => $billing_master->id,'grn_id' => $grn_id]);
                            if($billing_child)
                            {
                                GoodsReceivedNote::find($grn_id)->update(['bill_status'=>1]);
                            }
                        }
                        if(count($removed_grn_id) > 0)
                        {
                            BillingChild::whereIn('grn_id',$removed_grn_id)->delete();
                            GoodsReceivedNote::whereIn('id',$removed_grn_id)->update(['bill_status'=>0]);
                        }
                        $po_bills_grn = DB::table('pms.billing_master as bm')
                        ->join('pms.billing_child as bc','bm.id','bc.bm_id')
                        ->where('bm.po_id',$billing_master->po_id)
                        ->pluck('bc.grn_id')->toArray();

                        $total_bill_grn_qty = DB::table('pms.goods_received_items as gri')
                        ->join('pms.goods_received_notes as grn','gri.goods_received_note_id','grn.id')
                        ->whereIn('grn.id',$po_bills_grn)
                        ->sum('qty');


                        $purchase_order->bill_status = $purchase_order->relPurchaseOrderItems->sum('qty') == $total_bill_grn_qty ? 1 : 0;

                    }
                }else{
                    $purchase_order->bill_status = 1;
                }
                $purchase_order->update();
                $data['status'] = 'success';
                $data['message'] = 'Bill data updated successfully';
            }else{
                $data['message'] = 'Failed to update bill data';
            }

            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    public function sendToAudit(int $id)
    {
        $data['status'] = 'error';
        $flag = false;
        $bill = $this->model->with(['purchase_order','bill_grn'])->findOrFail($id);
        if($bill->purchase_order->type == 1)
        {
            $flag = collect($bill->bill_grn)->count() == collect($bill->bill_grn)->where('grn_status',1)->count() ? false : true;
        }
        if(!$flag)
        {
            $history = $bill->history ? json_decode($bill->history) : [];
            $history[] = (Object)[
                'status' => '1',
                'name' => auth()->user()->name.' ('.auth()->user()->associate_id.')',
                'message' => 'Bill sent to audit',
                'remarks' => '',
                'date' => date('d-M-Y h:i:s A')
            ];

            $bill->update(['status'=>'1','audited_by' => '','history' => json_encode($history)]);
            if($bill)
            {
                $data['status'] = 'success';
                $data['message'] = 'Sent to audit';
            }else{
                $data['message'] = 'Failed to send';
            }
        }else{
            $gate_ins = implode(', ',collect($bill->bill_grn)->where('grn_status','<>',1)->pluck('reference_no')->all());
            $data['message'] = 'Please complete this '.$gate_ins.' gate in grn stage to send audit';
        }

        return response()->json($data);
    }

    public function billStatusUpdate(Request $request)
    {
        $data['status'] = 'error';
        $po_audit_check = BillingMaster::with('purchase_order')->find($request->id);        
        if(isset($po_audit_check->purchase_order) && (int) $po_audit_check->purchase_order->verify_status === 0){
            $data['message'] = 'PO audit is pending of this bill. Please contact with Mr. Amdadul. Ext: 1103';
            return $data;
        }
        // dd($po_audit_check->purchase_order->verify_status);
        DB::beginTransaction();
        try {
            $journal_flag = false;
            $flag = false;
            $bill = $this->model->with(['purchase_order.relQuotation','purchase_order.relPurchaseOrderItems','supplier','bill_grn'])->findOrFail($request->id);
            if($bill->purchase_order->type == 1)
            {
                $flag = collect($bill->bill_grn)->count() == collect($bill->bill_grn)->where('grn_status',1)->count() ? false : true;
            }
            if(!$flag)
            {
                $history = json_decode($bill->history);
                $dateTime = date('d-M-Y h:i:s A');
                $bill_status = "";
                if(auth()->user()->canany(['Bill Approval Audit Head'])){
                    if($bill->status == 1 && $request->status == 2){
                        $journal_flag = true;
                        $bill->audited_by = auth()->user()->id;
                        $message = 'Bill audited and approved';
                        $bill->audit_date = date('Y-m-d');
                    }elseif ($bill->status == 4 && $request->status == 2) {
                        $journal_flag = true;
                        $message = 'Bill audited and approved by audit head';
                    }else{
                        $message = 'Bill audited and rejected';
                        $bill->audit_date = date('Y-m-d');
                    }
                    $bill->audit_hod_id = auth()->user()->id;
                    $bill_status = $bill->bill_amount > 500000 ? '5' : $request->status;
                }else{
                    if($bill->status == 1 && $request->status == 2)
                    {
                        $journal_flag = true;
                        $message = 'Bill audited and approved';
                    }elseif ($bill->status == 1 && $request->status == 4) {
                        $message = 'Bill audited and sent to audit head for approval';
                    }else{
                        $message = 'Bill audited and rejected';
                    }
                    $bill->audited_by = auth()->user()->id;
                    $bill->audit_date = date('Y-m-d');
                    $bill_status = $request->status;
                }
                $history[] = (Object)[
                    'status' => $bill_status,
                    'name' => auth()->user()->name.' ('.auth()->user()->associate_id.')',
                    'remarks' => $request->remarks,
                    'message' => $message,
                    'date' => $dateTime
                ];
                $bill->status = $bill_status;
                $bill->history = json_encode($history);
                if($bill->update()){
                    $data['status'] = 'success';
                    $data['message'] = $message;
                }
                $po = $bill->purchase_order;
                $exchange_rate = $po->relQuotation->exchange_rate_id;
                if($journal_flag && empty($po->iou_id) && strpos($po->reference_no, 'IJO') == false){
                    $supplier_payment = SupplierPayment::create([
                        'supplier_id' => $bill->supplier_id,
                        'local_supplier_id' => $bill->local_supplier_id,
                        'purchase_order_id' => $bill->po_id,
                        'bill_type' => 'po',
                        'bill_number' => $bill->bill_no,
                        'transection_date' => date('Y-m-d H:i:s'),
                        'transection_type' => 'purchase',
                        'exchange_rate_id' => $exchange_rate,
                        'sub_total_amount' => $bill->sub_total_amount,
                        'vat_amount' => $bill->vat_amount,
                        'tax_amount' => $bill->tax_amount,
                        'total_amount' => $bill->bill_amount,
                        'bill_amount' => $bill->bill_amount,
                        'bm_id' => $bill->id,
                        'status' => 'audited'
                    ]);

                    $payable_account_id = (isset($bill->supplier->payable_account_id) && $bill->supplier->payable_account_id > 0 ? $bill->supplier->payable_account_id : accountDefaultSettings()['supplier_payable_account']);
                    if($po['project_id'] > 0){
                        $payable_account_id = (isset($bill->supplier->payable_account_id_project) && $bill->supplier->payable_account_id_project > 0 ? $bill->supplier->payable_account_id_project : accountDefaultSettings()['tpp_acc_id']);
                    }

                    $json_data = (object)[
                        'source_point' => 'SUPPLIER BILL',
                        'show_json_data' => 1,
                        'details' => [
                            ['key'=> 'BILL NO.','value'=> $bill->bill_no],
                            ['key'=> 'PO REFERENCE NO','value'=> $po->reference_no],
                            ['key'=> 'SUPPLIER','value'=> @$bill->supplier->sup_name],
                            ['key'=> 'AMOUNT','value'=> 'BDT '.number_format($bill->sub_total_amount,2,'.',',')],
                            ['key'=> 'VAT AMOUNT','value'=> 'BDT '.number_format($bill->vat_amount,2,'.',',')],
                            ['key'=> 'BILL AMOUNT','value'=> 'BDT '.number_format($bill->bill_amount,2,'.',',')],
                            ['key'=> 'DATE','value'=> date('d-M-y',strtotime($bill->bill_date))],
                        ],
                        'subject_id' => $bill->id,
                        'subject_type' => 'po-bill',
                    ];
                    $entry_data = [];
                    $ait_entry_data = [];
                    $entry_amount = 0;
                    if($bill->purchase_order->type == 1)
                    {
                        $entry_data[] = [
                            'cost_centre_id' => $po->cost_centre_id,
                            'chart_of_account_id' => accountDefaultSettings()['grir_account'],
                            'debit' => $bill->bill_amount,
                            'credit' => 0,
                            'narration' => 'Bill Approval :: GR/IR Debit',
                            'type' => 'po-bill',
                            'source' => $bill->id
                        ];                        
                    }else{
                        $products = $bill->purchase_order->relPurchaseOrderItems;
                        $products = collect($products);
                        if($bill->po_amend_id && (int) $bill->po_amend_id > 0)
                        {
                            $products = $products->where('po_amend_id', $bill->po_amend_id);
                        }
                        // dd($products);
                        // $null_acc = $products->whereNull('service_account_id');
                        // $zero_acc = $products->where('service_account_id', 0);
                        // $get_products_info = Product::whereIn('id', $products->pluck('product_id'));
                        // $t_err = count($null_acc) + count($zero_acc);
                        // if($t_err > 0)
                        // {
                        //     DB::rollback();
                        //     $data['status'] = 'error';
                        //     $data['message'] = 'Some products ledger account head is missing!';
                        //     return response()->json($data);
                        // }else{
                            foreach ($products as $product) {
                                $service_account_id = $product->service_account_id;
                                $product_info = Product::find($product->product_id);
                                if($service_account_id == 0 || $service_account_id == '' || $service_account_id == null){
                                    if($product_info){
                                        $service_account_id = $product_info->expense_account_id;
                                    }
                                }
                                //CEL-FD/2025/C-36/37478
                                if($service_account_id <= 0){
                                    DB::rollback();
                                    $data['status'] = 'error';
                                    $data['message'] = 'No expense ledger find for some products of this service PO';
                                    return response()->json($data);
                                }
                                $po_append = PurchaseOrderAppend::where('po_id', $product->po_id)->first();
                                $entry_data[] = [
                                    'cost_centre_id' => $po->cost_centre_id,
                                    'chart_of_account_id' => $service_account_id,
                                    'debit' => $po_append ? $po_append->amount : $product->total_price,
                                    'credit' => 0,
                                    'narration' => 'Bill Approval :: Service Debit',
                                    'type' => 'po-bill',
                                    'source' => $bill->id
                                ];

                                $entry_amount += $po_append ? $po_append->amount : $product->total_price;
                            }
                        // }
                    }

                    $ait_amount = $ait_vat = $ait_tax = 0;
                    
                    $adv_check = SupplierPayment::where('purchase_order_id', $bill->purchase_order->id)->where('bill_type', 'po-advance')->get();
                    $clc_adv_check = collect($adv_check);
                    $adv_tax = $clc_adv_check->sum('tax_amount');
                    $adv_last_tax_amount = $clc_adv_check->sum('last_tax_amount');
                    $total_ait_provision = $clc_adv_check->sum('total_ait_provision');
                    $adv_vat = $clc_adv_check->sum('vat_amount');
                    $adv_payment = $clc_adv_check->sum('paid_amount');
                    $rest_amount = $bill->bill_amount - $adv_payment - $adv_vat - ($adv_last_tax_amount > 0 ? $adv_last_tax_amount : $adv_tax);
                    // dd($rest_amount);
                    
                    if($bill->purchase_order->vat > 0){
                        $ait_vat = $bill->vat_amount;
                        if($bill->purchase_order->vat > 0){
                            $ait_vat = ($bill->purchase_order->vat / $bill->purchase_order->total_price) * $bill->sub_total_amount;
                        } 
                        // else if($bill->purchase_order->vat_percentage > 0){
                        //     $ait_vat = ($bill->purchase_order->vat_percentage/100) * $rest_amount;
                        // } 
                        else if($rest_amount <> $bill->purchase_order->total_price){
                            $ait_vat = ($bill->purchase_order->vat / $bill->purchase_order->total_price) * $rest_amount;
                        }

                        $ait_amount += $ait_vat;
                        $ait_entry_data[] = [
                            'cost_centre_id' => $po->cost_centre_id,
                            'chart_of_account_id' => accountDefaultSettings()['vat_payable'],
                            'debit' => 0,
                            'credit' => $ait_vat,
                            'narration' => 'AIT Provision',
                            'type' => 'po-bill-ait-provision',
                            'source' => $bill->id
                        ];    
                    }
                    if($bill->purchase_order->tax > 0){
                        $ait_tax = $bill->tax_amount;
                        if($total_ait_provision > 0){
                            $ait_tax = $adv_tax - $total_ait_provision;
                        } else {
                            // if($bill->purchase_order->tax_percentage > 0){
                            //     $ait_tax = ($bill->purchase_order->tax_percentage/100) * $rest_amount;
                            // }
                            if($bill->purchase_order->tax > 0){
                                $ait_tax = ($bill->purchase_order->tax / $bill->purchase_order->total_price) * $bill->sub_total_amount;
                            } 
                            else if($rest_amount <> $bill->purchase_order->total_price){
                                $ait_tax = ($bill->purchase_order->tax / $bill->purchase_order->total_price) * $rest_amount;
                            }    
                        }

                        $ait_amount += $ait_tax;
                        $ait_entry_data[] = [
                            'cost_centre_id' => $po->cost_centre_id,
                            'chart_of_account_id' => accountDefaultSettings()['tax_payable'],
                            'debit' => 0,
                            'credit' => $ait_tax,
                            'narration' => 'AIT Provision',
                            'type' => 'po-bill-ait-provision',
                            'source' => $bill->id
                        ];
                    }
                    
                    $entry_data[] = [
                        'cost_centre_id' => $po->cost_centre_id,
                        'chart_of_account_id' => $payable_account_id,
                        'debit' => 0,
                        'credit' => $entry_amount > 0 ? $entry_amount : $bill->bill_amount,
                        'narration' => 'Bill Approval :: Supplier Payable Credit',
                        'type' => 'po-bill',
                        'source' => $bill->id
                    ];

                    //vat & tax
                    if($ait_amount > 0){
                        $ait_json_data = (object)[
                            'source_point' => 'SUPPLIER BILL',
                            'show_json_data' => 1,
                            'compliance' => $bill->purchase_order->compliance_status,
                            'details' => [
                                ['key'=> 'BILL NO.','value'=> $bill->bill_no],
                                ['key'=> 'PO REFERENCE NO','value'=> $po->reference_no],
                                ['key'=> 'SUPPLIER','value'=> @$bill->supplier->sup_name],
                                ['key'=> 'AMOUNT','value'=> 'BDT '.number_format($bill->sub_total_amount,2,'.',',')],
                                ['key'=> 'PO VAT AMOUNT','value'=> 'BDT '.number_format($bill->purchase_order->vat,2,'.',',')],
                                ['key'=> 'Bill VAT AMOUNT','value'=> 'BDT '.number_format($ait_vat,2,'.',',')],
                                ['key'=> 'Tax AMOUNT','value'=> 'BDT '.number_format($bill->purchase_order->tax,2,'.',',')],
                                ['key'=> 'Bill Tax AMOUNT','value'=> 'BDT '.number_format($ait_tax,2,'.',',')],
                                ['key'=> 'BILL AMOUNT','value'=> 'BDT '.number_format($rest_amount,2,'.',',')],
                                ['key'=> 'DATE','value'=> date('d-M-y',strtotime($bill->bill_date))],
                            ],
                            'subject_id' => $bill->id,
                            'subject_type' => 'po-bill-ait-provision',
                        ];
                        $ait_provision_payable_acc_id = 181;//trade payable local
                        if($bill->purchase_order->project_id > 0){
                            $ait_provision_payable_acc_id = 182;//trade payable project
                        }
                        $ait_entry_data[] = [
                            'cost_centre_id' => $po->cost_centre_id,
                            'chart_of_account_id' => $ait_provision_payable_acc_id,
                            'debit' => $ait_amount,
                            'credit' => 0,
                            'narration' => 'AIT Provision',
                            'type' => 'po-bill-ait-provision',
                            'source' => $bill->id
                        ];    
                    }
                    // dd(collect($entry_data)->sum('debit'),collect($entry_data)->sum('credit'));
                    if(collect($entry_data)->sum('debit') != collect($entry_data)->sum('credit')){
                        DB::rollback();
                        $data['status'] = 'error';
                        $data['message'] = 'Debit and credit amount mismatch!';
                        return response()->json($data);
                    }

                    $entry = saveLedgerEntries(5, date('Y-m-d H:i:s'), 1, '', 'Bill Approval', $entry_data, $exchange_rate, 0, 0, 0, getCostCentreCompany($po->cost_centre_id),$json_data);
                    if($po->compliance_status == 1){
                        saveComplianceEntries(5, date('Y-m-d H:i:s'), 1, '', 'Bill Approval', $entry_data, $exchange_rate, 0, 0, 0, getCostCentreCompany($po->cost_centre_id),$json_data);
                    }
                    if($ait_amount > 0){
                        if(collect($ait_entry_data)->sum('debit') != collect($ait_entry_data)->sum('credit')){
                            DB::rollback();
                            $data['status'] = 'error';
                            $data['message'] = 'Debit and credit amount mismatch on AIT Provision!';
                            return response()->json($data);
                        }

                        $ait_entry = saveLedgerEntries(5, date('Y-m-d H:i:s'), 1, '', 'AIT Provision', $ait_entry_data, $exchange_rate, 0, 0, 0, getCostCentreCompany($po->cost_centre_id),$ait_json_data);                        
                        if($po->compliance_status == 1){
                            saveComplianceEntries(5, date('Y-m-d H:i:s'), 1, '', 'AIT Provision', $ait_entry_data, $exchange_rate, 0, 0, 0, getCostCentreCompany($po->cost_centre_id),$ait_json_data);
                        }
                    }   
                    
                    if ($entry['success']) {                        
                        $bm = BillingMaster::find($bill->id);
                        $bm->audit_entry_id = $entry['entry']->id;
                        if($ait_amount > 0 && $ait_entry['success']){
                            $bm->audit_entry_id_ait = $ait_entry['entry']->id;
                        }
                        $bm->save();

                        PurchaseOrderEntry::create([
                            'supplier_id' => $bill->supplier_id,
                            'local_supplier_id' => $bill->local_supplier_id,
                            'purchase_order_id' => $po->id,
                            'type' => 'bill-approval',
                            'entry_id' => $entry['entry']->id,
                        ]);

                        saveSupplierLedger($bill->supplier_id, date('Y-m-d'), 0, $bill->bill_amount, '', '', 'Bill Approval :: Supplier Payable Credit', 0, 0, $exchange_rate, $entry['entry']->id, $payable_account_id);
                    }else{
                        DB::rollBack();
                        $data['status'] = 'error';
                        $data['message'] = $entry['message'];
                        return response()->json($data);
                    }
                }

                DB::commit();
            }else{
                $data['message'] = "Bill related challan's grn not done!";
            }
        } catch (\Throwable $th) {
            DB::rollBack();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    public function billHistory(int $id)
    {
        $bill = $this->model->findOrFail($id);
        $bill_history = json_decode($bill->history);
        return view('pms.backend.pages.billing.bill-history',compact('bill_history'))->render();
    }
}

