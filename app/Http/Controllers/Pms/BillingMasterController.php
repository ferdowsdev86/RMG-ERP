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
use App\Models\PmsModels\Purchase\PurchaseOrder;
use App\Models\PmsModels\Purchase\PurchaseOrderEntry;
use App\Models\PmsModels\PurchaseOrderAmend;

class BillingMasterController extends BaseController
{
    protected $model;
    public function __construct(BillingMaster $model)
    {
        $this->model = $model;
        ini_set('zlib.output_compression', 1);
    }

    public function index()
    {
        if(auth()->user()->canany(['Bill List']))
        {
            $data['title'] = 'Bill List';
            $data['units'] = Unit::select('hr_unit_id','hr_unit_name')->where('hr_unit_id','<>',5)->get();
            $data['users'] = User::join('hr_as_basic_info','users.associate_id','hr_as_basic_info.associate_id')
            ->selectRaw("users.id,CONCAT(users.name,' | ',users.associate_id) as name,hr_as_basic_info.as_department_id")->get();
            $data['suppliers'] = Suppliers::select('id','name')->get();
            // $data['po_list'] = PurchaseOrder::whereHas('relGoodReceiveNote')->with('relQuotation.relSuppliers')->where([['bill_status','<>',1],['is_send','yes']])->get();
            return view('pms.backend.pages.billing.bill-list',$data);
        }else{
            return redirect()->back()->with('Unauthorized');
        }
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

    public function supplier_aging_report_info(Request $e){
        $supplier_id    = $e->supplier_id;
        $date           = $e->date;
        $today          = date('Y-m-d');
        $_30days        = date('Y-m-d', strtotime('-30 days'));
        $_30days1       = date('Y-m-d', strtotime('-31 days'));
        $_60days        = date('Y-m-d', strtotime('-60 days'));
        $_60days1       = date('Y-m-d', strtotime('-61 days'));
        $_90days        = date('Y-m-d', strtotime('-90 days'));

        $data['data'] = DB::table('pms.supplier_payments as bm')
            ->join('pms.purchase_orders as po', 'po.id', 'bm.purchase_order_id')
            ->select(
                'po.reference_no',
                DB::raw("sum(bm.bill_amount) as bill_amount")
            )
            ->selectRaw('DATE_FORMAT(bm.created_at,"%Y-%m-%d") as bill_date')
            ->where('bm.supplier_id', $supplier_id)
            ->whereIn('bm.payment_status', [0, 1])
            ->where('bm.bill_amount', '>', 0);

            if($date){
                $data['data'] = $data['data']->whereDate('bm.created_at', '<=', $date);
            }

            $data['data'] = $data['data']->groupBy('bm.id')
            ->get();

        $data['total'] = number_format($data['data']->sum('bill_amount'));

        $data['invoice_info'] = DB::table('pms.supplier_payments as bm')
            //->join('pms.purchase_orders as po', 'po.id', 'bm.purchase_order_id')
            ->select(
                DB::raw("sum(bm.bill_amount) as invoice_amount"),
                DB::raw("sum(case when bm.paid_amount then bm.paid_amount + bm.vat_paid + bm.tax_amount else 0 end) as paid_amount"),
                DB::raw("sum(bm.bill_amount - (case when bm.paid_amount then bm.paid_amount + bm.vat_paid + bm.tax_amount else 0 end)) as due_amount"),
            )
            ->where('bm.supplier_id', $supplier_id);
            if($date){
                $data['invoice_info'] = $data['invoice_info']->whereDate('bm.created_at', '<=', $date);
            }
            
            $data['invoice_info'] = $data['invoice_info']->groupBy('bm.supplier_id')->first();

        $d_one = DB::table('pms.supplier_payments as bm')
            ->join('pms.purchase_orders as po', 'po.id', 'bm.purchase_order_id')
            ->select(
                'bm.bill_amount',
                'po.reference_no'
            )
            ->selectRaw('DATE_FORMAT(bm.created_at,"%Y-%m-%d") as bill_date')
            ->whereDate('bm.created_at', '>', $_30days);

            if($date){
                $d_one = $d_one->whereDate('bm.created_at', '<=', $date);
            }

            $d_one = $d_one->where('bm.supplier_id', $supplier_id)
            ->whereIn('bm.payment_status', [0, 1])
            ->where('bm.bill_amount', '>', 0)
            ->sum('bm.bill_amount');

        $data['one'] = number_format($d_one);

        $d_two = DB::table('pms.supplier_payments as bm')
            ->join('pms.purchase_orders as po', 'po.id', 'bm.purchase_order_id')
            ->select(
                'bm.bill_amount',
                'po.reference_no'
            )
            ->selectRaw('DATE_FORMAT(bm.created_at,"%Y-%m-%d") as bill_date')
            ->whereBetween('bm.created_at', [$_60days.' 00:00:00', $_30days1.' 23:23:59'])
            ->where('bm.supplier_id', $supplier_id)
            ->whereIn('bm.payment_status', [0, 1])
            ->where('bm.bill_amount', '>', 0);
            if($date){
                $d_two = $d_two->whereDate('bm.created_at', '<=', $date);
            }

            $d_two = $d_two->sum('bm.bill_amount');
        
        $data['two'] = number_format($d_two);

        $d_three = DB::table('pms.supplier_payments as bm')
            ->join('pms.purchase_orders as po', 'po.id', 'bm.purchase_order_id')
            ->select(
                'bm.bill_amount',
                'po.reference_no'
            )
            ->selectRaw('DATE_FORMAT(bm.created_at,"%Y-%m-%d") as bill_date')
            ->whereBetween('bm.created_at', [$_90days.' 00:00:00', $_60days1.' 23:23:59'])
            ->where('bm.supplier_id', $supplier_id)
            ->whereIn('bm.payment_status', [0, 1])
            ->where('bm.bill_amount', '>', 0);
            if($date){
                $d_three = $d_three->whereDate('bm.created_at', '<=', $date);
            }

            $d_three = $d_three->sum('bm.bill_amount');
        $data['three'] = number_format($d_three);

        $d_four = DB::table('pms.supplier_payments as bm')
            ->join('pms.purchase_orders as po', 'po.id', 'bm.purchase_order_id')
            ->select(
                'bm.bill_amount',
                'po.reference_no'
            )
            ->selectRaw('DATE_FORMAT(bm.created_at,"%Y-%m-%d") as bill_date')
            ->whereDate('bm.created_at', '<', $_90days)
            ->where('bm.supplier_id', $supplier_id)
            ->whereIn('bm.payment_status', [0, 1])
            ->where('bm.bill_amount', '>', 0);
            if($date){
                $d_four = $d_four->whereDate('bm.created_at', '<=', $date);
            }

            $d_four = $d_four->sum('bm.bill_amount');
        $data['four'] = number_format($d_four);

        return $data;
    }

    public function get_supplier_aging_report(){
        $date = request()->has('date') ? request()->date : '';
        $supplier_id = request()->has('supplier_id') ? request()->supplier_id : '';
        
        $_30days = date('Y-m-d', strtotime('-30 days'));
        $_30days1 = date('Y-m-d', strtotime('-31 days'));
        $_60days = date('Y-m-d', strtotime('-60 days'));
        $_60days1 = date('Y-m-d', strtotime('-61 days'));
        $_90days = date('Y-m-d', strtotime('-90 days'));

        $unit_summary = DB::table('pms.supplier_payments as ss')
        ->join('pms.purchase_orders as po', 'po.id', 'ss.purchase_order_id')
        ->join('hr_unit as unit', 'unit.hr_unit_id', 'po.hr_unit_id')
        ->select(
            'unit.hr_unit_short_name as unit',
            DB::raw("sum(ss.bill_amount) as amount"),
            DB::raw("sum(ss.pay_amount) as pay_amount"),
        )
        //->havingRaw('amount > 0')
        ->whereIn('ss.payment_status', [0, 1]);
        if($date){
            $unit_summary = $unit_summary->whereDate('ss.created_at', '<=', $date);
        }

        if($supplier_id){
            $unit_summary = $unit_summary->where('ss.supplier_id', $supplier_id);
        }

        $unit_summary = $unit_summary->groupBy('po.hr_unit_id')
        ->get();

        $suppliers = DB::table('pms.supplier_payments as ss')
            ->join('pms.suppliers as s', 's.id', 'ss.supplier_id')
            ->leftJoin('pms.supplier_addresses as adrs', 'adrs.supplier_id', 's.id')
            ->select(
                's.id',
                's.name',
                'adrs.address',
                DB::raw("sum(case when ss.created_at > '". $_30days ." 00:00:00' then ss.bill_amount - (case when ss.paid_amount then ss.paid_amount else 0 end) else 0 end) / 2 due_30"),
                DB::raw("sum(case when ss.created_at > '". $_60days ." 00:00:00' and ss.created_at < '". $_30days1." 23:59:59' then ss.bill_amount - (case when ss.paid_amount then ss.paid_amount else 0 end) else 0 end) / 2 due_60"),
                DB::raw("sum(case when ss.created_at >= '". $_90days ." 00:00:00' and ss.created_at < '". $_60days1." 23:59:59' then ss.bill_amount - (case when ss.paid_amount then ss.paid_amount else 0 end) else 0 end) / 2 due_90"),
                DB::raw("sum(case when ss.created_at < '". $_90days ." 00:00:00' then ss.bill_amount - (case when ss.paid_amount then ss.paid_amount else 0 end) else 0 end) / 2 due_120"),
            )
            ->where('ss.bill_amount', '>', 0)
            ->whereIn('ss.payment_status', [0, 1]);

            if($date){
                $suppliers = $suppliers->whereDate('ss.created_at', '<=', $date);
            }

            if($supplier_id){
                $suppliers = $suppliers->where('ss.supplier_id', $supplier_id);
            }

            $suppliers = $suppliers->havingRaw('due_30 > 0')
            ->orHavingRaw('due_60 > 0')
            ->orHavingRaw('due_90 > 0')
            ->orHavingRaw('due_120 > 0')
            ->groupBy('ss.supplier_id')
            ->orderBy('s.name', 'asc')
            ->get();

        $data = [];
        $total_due_30 = $total_due_60 = $total_due_90 = $total_due_gt_90 = $total_due = 0;
        foreach($suppliers as $supplier){
            $total_due_30 += $supplier->due_30;
            $total_due_60 += $supplier->due_60;
            $total_due_90 += $supplier->due_90;
            $total_due_gt_90 += $supplier->due_120;
            $total_due += $supplier->due_30 + $supplier->due_60 + $supplier->due_90 + $supplier->due_120;

            $data[] = [
                'id' => $supplier->id,
                'name' => $supplier->name,
                'address' => $supplier->address,
                'total' => number_format($supplier->due_30 + $supplier->due_60 + $supplier->due_90 + $supplier->due_120),
                'due_30' => number_format($supplier->due_30),
                'due_60' => number_format($supplier->due_60),
                'due_90' => number_format($supplier->due_90),
                'due_120' => number_format($supplier->due_120),
            ];
        }

        $data['suppliers'] = $data;        
        $data['total'] = [
            'total_due' => number_format($total_due),
            'due_30' => number_format($total_due_30),
            'due_60' => number_format($total_due_60),
            'due_90' => number_format($total_due_90),
            'due_120' => number_format($total_due_gt_90),
        ];
        $data['unit_summary'] = $unit_summary;
        $data['unit_summary_total'] = $unit_summary->sum('amount');
        return response()->json($data);
    }

    public function supplier_aging_report(){
        $today = date('Y-m-d');
        $_30days = date('Y-m-d', strtotime('-30 days'));
        $_30days1 = date('Y-m-d', strtotime('-31 days'));
        $_60days = date('Y-m-d', strtotime('-60 days'));
        $_60days1 = date('Y-m-d', strtotime('-61 days'));
        $_90days = date('Y-m-d', strtotime('-90 days'));

        $unit_summary = DB::table('pms.supplier_payments as ss')
        ->join('pms.purchase_orders as po', 'po.id', 'ss.purchase_order_id')
        ->join('hr_unit as unit', 'unit.hr_unit_id', 'po.hr_unit_id')
        ->select(
            'unit.hr_unit_short_name as unit',
            DB::raw("sum(ss.bill_amount) as amount"),
            DB::raw("sum(ss.pay_amount) as pay_amount"),
        )
        //->havingRaw('amount > 0')
        ->whereIn('ss.payment_status', [0, 1])
        ->groupBy('po.hr_unit_id')
        ->get();

        $suppliers = DB::table('pms.supplier_payments as ss')
            ->join('pms.suppliers as s', 's.id', 'ss.supplier_id')
            ->leftJoin('pms.supplier_addresses as adrs', 'adrs.supplier_id', 's.id')
            ->select(
                's.id',
                's.name',
                'adrs.address',
                DB::raw("sum(case when ss.created_at > '". $_30days ." 00:00:00' then ss.bill_amount - (case when ss.paid_amount then ss.paid_amount else 0 end) else 0 end) / 2 due_30"),
                DB::raw("sum(case when ss.created_at > '". $_60days ." 00:00:00' and ss.created_at < '". $_30days1." 23:59:59' then ss.bill_amount - (case when ss.paid_amount then ss.paid_amount else 0 end) else 0 end) / 2 due_60"),
                DB::raw("sum(case when ss.created_at >= '". $_90days ." 00:00:00' and ss.created_at < '". $_60days1." 23:59:59' then ss.bill_amount - (case when ss.paid_amount then ss.paid_amount else 0 end) else 0 end) / 2 due_90"),
                DB::raw("sum(case when ss.created_at < '". $_90days ." 00:00:00' then ss.bill_amount - (case when ss.paid_amount then ss.paid_amount else 0 end) else 0 end) / 2 due_120"),
            )
            ->where('ss.bill_amount', '>', 0)
            ->whereIn('ss.payment_status', [0, 1])
            ->havingRaw('due_30 > 0')
            ->orHavingRaw('due_60 > 0')
            ->orHavingRaw('due_90 > 0')
            ->orHavingRaw('due_120 > 0')
            ->groupBy('ss.supplier_id')
            ->orderBy('s.name', 'asc')
            ->get();

        $data = [];
        $total_due_30 = $total_due_60 = $total_due_90 = $total_due_gt_90 = $total_due = 0;
        foreach($suppliers as $supplier){
            $total_due_30 += $supplier->due_30;
            $total_due_60 += $supplier->due_60;
            $total_due_90 += $supplier->due_90;
            $total_due_gt_90 += $supplier->due_120;
            $total_due += $supplier->due_30 + $supplier->due_60 + $supplier->due_90 + $supplier->due_120;

            $data[] = [
                'id' => $supplier->id,
                'name' => $supplier->name,
                'address' => $supplier->address,
                'total' => number_format($supplier->due_30 + $supplier->due_60 + $supplier->due_90 + $supplier->due_120),
                'due_30' => number_format($supplier->due_30),
                'due_60' => number_format($supplier->due_60),
                'due_90' => number_format($supplier->due_90),
                'due_120' => number_format($supplier->due_120),
            ];
        }

        $data['suppliers'] = $data;
        $data['supplier_data'] = DB::table('pms.supplier_payments as ss')
            ->join('pms.suppliers as s', 's.id', 'ss.supplier_id')
            ->where('ss.bill_amount', '>', 0)
            ->whereIn('ss.payment_status', [0, 1])
            ->groupBy('ss.supplier_id')
            ->orderBy('s.name', 'asc')
            ->select('s.name', 's.id')
            ->get();
        $data['total'] = [
            'total_due' => number_format($total_due),
            'due_30' => number_format($total_due_30),
            'due_60' => number_format($total_due_60),
            'due_90' => number_format($total_due_90),
            'due_120' => number_format($total_due_gt_90),
        ];
        $data['unit_summary'] = $unit_summary;
        $data['unit_summary_total'] = $unit_summary->sum('amount');
        //return $data;
        return view('accounting.backend.pages.reports.supplier-aging-report', $data);
    }

    public function bill_po_list()
    {

        $regularPurchase = PurchaseOrder::whereHas('relGoodReceiveNote')->whereDoesntHave('amends')->with('relQuotation.relSuppliers')->where([['bill_status','<>',1],['is_send','yes']])->get();
        $servicePurchase = PurchaseOrder::with(['relQuotation.relSuppliers'])->whereDoesntHave('amends')->where([['bill_status','<>',1],['is_send','yes'],['type',2]])->get();
        $amendPurchase = PurchaseOrder::whereHas('last_locked_amend',function($q){
            $q->where([['bill_status','<>',1],['grn_status',1],['lock_status',1]]);
        })->with(['relQuotation.relSuppliers','last_locked_amend' => function($q) {
            $q->where([['bill_status', '<>', 1], ['grn_status', 1],['lock_status',1]]);
        }])->get();
        // dd($amendPurchase);
        $purchaseOrders  = collect($regularPurchase)->merge($servicePurchase)->merge($amendPurchase);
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
            if (!empty($request->unit_id)) {
                $this->model->setUnitID($request->unit_id);
            }

            $this->set_datatable_default_properties($request);//set datatable default properties
            $list = $this->model->getDatatableList();//get table data
            $data = [];
            $no = $request->input('start');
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
                $row = [];
                $row[] = $no;
                $row[] = optional($value->purchase_order->unit)->hr_unit_short_name;
                $row[] = '<a href="javascript:void(0)" onclick="billDetails('.$value->id.')"  class="font-weight-bold text-success font-weight-bold">'.$value->bill_no.'</a>';
                $row[] = $value->bill_date ? date('d-M-y', strtotime($value->bill_date)) : '';
                $row[] =  '<a href="javascript:void(0)" onclick="purchaseOrderDetails($(this))" class="font-weight-bold text-primary"
                data-src="'.url('/pms/purchase/order-list/'.$value->po_id.'/show').($value->po_amend_id ? '?amend_id='.$value->po_amend_id : '').'">'.optional($value->purchase_order)->reference_no.($value->po_amend_id ? ' Amend-'.optional($value->po_amend)->amend_no : '').'</a>';
                $row[] = (isset($value->purchase_order->relQuotation->relSuppliers->name) ? $value->purchase_order->relQuotation->relSuppliers->name . ' (' . $value->purchase_order->relQuotation->relSuppliers->code . ')' : '');
                $row[] = $value->purchase_order->gross_price;
                $row[] = poAdvance($value->po_id)['advance'];
                $row[] = $value->bill_amount;
                $row[] = $value->creator->name.'<br>('.$value->creator->associate_id.')';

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
        $purchaseOrder = PurchaseOrder::with('relPurchaseOrderItems.relProduct.category')->find($po_id);
        if($purchaseOrder->type == 2)
        {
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
            $collection = collect($request->all())->only(["po_id", "bill_no","bill_date","sub_total_amount","vat_amount","bill_amount","supplier_id", "remarks","transport_cost"])->merge([
                'created_by' => auth()->user()->id,
                'invoice_file' => $invoice_file,
                'vat_file' => $vat_challan_file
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
                    $purchase_order->bill_status = 1;
                    $purchase_order->update();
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
        'purchase_order.purchaseOrderRequisitions.requisition','supplier','creator','auditor','auditor_head','po_amend'])->find($id);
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
            $collection = collect($request->all())->only(["bill_no","bill_date","bill_amount","sub_total_amount","vat_amount","remarks"])->merge([
                'updated_by'   => auth()->user()->id,
                'invoice_file' => $invoice_file,
                'vat_file'     => $vat_challan_file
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
                if(auth()->user()->canany(['Bill Approval Audit Head']))
                {
                    if($bill->status == 1 && $request->status == 2)
                    {
                        $journal_flag = true;
                        $bill->audited_by = auth()->user()->id;
                        $message = 'Bill audited and approved';
                    }elseif ($bill->status == 4 && $request->status == 2) {
                        $journal_flag = true;
                        $message = 'Bill audited and approved by audit head';
                    }else{
                        $message = 'Bill audited and rejected';
                    }
                    $bill->audit_hod_id = auth()->user()->id;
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
                }
                $history[] = (Object)[
                    'status' => $request->status,
                    'name' => auth()->user()->name.' ('.auth()->user()->associate_id.')',
                    'remarks' => $request->remarks,
                    'message' => $message,
                    'date' => $dateTime
                ];
                $bill->status = $request->status;
                $bill->history = json_encode($history);
                if($bill->update())
                {
                    $data['status'] = 'success';
                    $data['message'] = $message;
                }
                $po = $bill->purchase_order;
                $exchange_rate = $po->relQuotation->exchange_rate_id;
                if($journal_flag && empty($po->iou_id) && strpos($po->reference_no, 'IJO') == false)
                {
                    $supplier_payment = SupplierPayment::create(
                        [
                            'supplier_id' => $bill->supplier_id,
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
                        ]
                    );

                    $json_data = (object)[
                        'source_point' => 'SUPPLIER BILL',
                        'show_json_data' => 1,
                        'details' => [
                            ['key'=> 'BILL NO.','value'=> $bill->bill_no],
                            ['key'=> 'PO REFERENCE NO','value'=> $po->reference_no],
                            ['key'=> 'SUPPLIER','value'=> $bill->supplier->name],
                            ['key'=> 'AMOUNT','value'=> 'BDT '.number_format($bill->sub_total_amount,2,'.',',')],
                            ['key'=> 'VAT AMOUNT','value'=> 'BDT '.number_format($bill->vat_amount,2,'.',',')],
                            ['key'=> 'BILL AMOUNT','value'=> 'BDT '.number_format($bill->bill_amount,2,'.',',')],
                            ['key'=> 'DATE','value'=> date('d-M-y',strtotime($bill->bill_date))],
                        ],
                        'subject_id' => $bill->id,
                        'subject_type' => 'po-bill',
                    ];
                    $entry_data = [];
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
                        if(collect($products)->whereNull('service_account_id')->count() > 0)
                        {
                            DB::rollback();
                            $data['message'] = 'Some products ledger account head is missing!';
                            return response()->json($data);
                        }else{
                            foreach ($products as $product) {
                                $entry_data[] = [
                                    'cost_centre_id' => $po->cost_centre_id,
                                    'chart_of_account_id' => $product->service_account_id,
                                    'debit' => $product->total_price,
                                    'credit' => 0,
                                    'narration' => 'Bill Approval :: Service Debit',
                                    'type' => 'po-bill',
                                    'source' => $bill->id
                                ];
                            }
                        }
                    }
                    $entry_data[] = [
                        'cost_centre_id' => $po->cost_centre_id,
                        'chart_of_account_id' => (isset($bill->supplier->payable_account_id) && $bill->supplier->payable_account_id > 0 ? $bill->supplier->payable_account_id : accountDefaultSettings()['supplier_payable_account']),
                        'debit' => 0,
                        'credit' => $bill->bill_amount,
                        'narration' => 'Bill Approval :: Supplier Payable Credit',
                        'type' => 'po-bill',
                        'source' => $bill->id
                    ];

                    $entry = saveLedgerEntries(5, date('Y-m-d H:i:s',strtotime($bill->bill_date)), 1, '', 'Bill Approval', $entry_data, $exchange_rate, 0, 0, 0, getCostCentreCompany($po->cost_centre_id),$json_data);
                    if ($entry['success']) {
                        PurchaseOrderEntry::create([
                            'supplier_id' => $bill->supplier_id,
                            'purchase_order_id' => $po->id,
                            'type' => 'bill-approval',
                            'entry_id' => $entry['entry']->id,
                        ]);
                        saveSupplierLedger($bill->supplier_id, date('Y-m-d',strtotime($bill->bill_date)), 0, $bill->bill_amount, '', '', 'Bill Approval :: Supplier Payable Credit', 0, 0, $exchange_rate,$entry['entry']->id);
                    }else{
                        DB::rollBack();
                        $data['status'] = 'error';
                        $data['message'] = 'Failed to create journal';
                        return response()->json($data);
                    }
                }
                DB::commit();
            }else{
                $data['message'] = 'Bill related challan\'s grn not done!';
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

