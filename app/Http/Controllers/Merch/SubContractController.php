<?php
namespace App\Http\Controllers\Merch;

use App\User;
use Illuminate\Http\Request;
use App\Models\Merch\SubContract;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Cache;
use App\Models\Inventory\MrOrderEntry;
use App\Models\Merch\MrCommonApproval;
use App\Models\Merch\SubContractOrder;
use App\Models\Merch\SubContractSupplier;
use App\Models\Merch\SubContractInvoice;
use App\Models\Merch\Buyer;
use App\Models\BillTracking\BillReceive;
use App\Models\PmsModels\Accounts\CostCentre;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;
use App\Notifications\BillReceive\BillSubmissionNotification;
use App\Models\PmsModels\SupplierPayment;
use App\Models\PmsModels\SupplierLedgers;
use App\Services\Finance\FinanceService;
use App\Models\OS\OsOrder;
use App\Models\OS\Unit as OsUnit;
class SubContractController extends Controller
{
    protected $financeService;
    public function __construct(FinanceService $financeService)
    {
        $this->financeService = $financeService;
        ini_set('zlib.output_compression', 1);
    }

    public function index()
    {
        if(!auth()->user()->canany(['Sub Contract']))
        {
            return $this->backWithError('You don\'t have permission to access this page');
        }
        $data['units'] = DB::table('mbm_os.os_units')->select('shortcode', 'id')->orderBy('shortcode', 'asc')->get();
        $data['unit_wise_lines'] = DB::table('hr_line')->select('hr_line_id','hr_line_name','hr_line_unit_id')->where('contract_status',1)->get();       
        $data['suppliers'] = DB::table('mr_supplier')->get(['sup_id as id', 'sup_name'])->keyBy('id')->toArray();
        // return $data['suppliers'];
        return view('merch.sub-contract.index', compact('data'));
    }

    public function invoices(){
        $data['units'] = DB::table('mbm_os.os_units')->select('shortcode', 'id')->orderBy('shortcode', 'asc')->get();
        $data['suppliers'] = DB::table('mr_supplier')->get(['sup_id as id', 'sup_name'])->keyBy('id')->toArray();
        $data['buyers'] = DB::table('mbm_os.os_orders as o')
        ->join('mr_buyer as b', 'b.b_id', 'o.mr_buyer_id')
        ->select('o.mr_buyer_id as b_id', 'b_shortname')
        ->groupBy('mr_buyer_id')
        ->orderBy('b_shortname', 'asc')
        ->get(); //buyer_by_id();
        $data['hr_units'] = DB::table('hr_unit')->select('hr_unit_id as id', 'hr_unit_short_name as name')->get();
        return view('merch.sub-contract.invoices', compact('data'));
    }

    public function getInvoiceInfo($inv_no){
        $qry =  SubContractInvoice::with([
            'sc_order', 
            'sc_order.order', 
            'sc_order.sub_contract',
            'sc_order.sub_contract.unit', 
            'sc_order.sub_contract.supplier'
        ])->where('invoice_no', $inv_no)->get();
        return $qry;
    }

    public function getInvoiceDetails($id){
        $qry = DB::table('mbm_bt.bill_receive as br')        
        ->join('sub_contract_invoices as sci', 'sci.bill_receive_id', 'br.id')
        // ->join('mbm_os.os_orders as o', 'o.id', 'sci.sc_order_id')
        ->join('mbm_os.os_units as unit', 'unit.id', 'sci.os_unit_id')
        ->join('mr_buyer as buyer', 'buyer.b_id', 'sci.buyer_id')
        // ->join('mr_order_entry as moe', 'moe.order_id', 'odp.mr_order_id')
        // ->join('mr_material_color as clr', 'clr.clr_id', 'odp.clr_id')
        // ->join('mr_purchase_order as po', 'po.po_id', 'odp.po_id')
        ->where('sci.bill_receive_id', $id)
        ->where('sci.received_qty', '>', 0)
        ->select(
            'br.*',
            'sci.order_code as os_order_code',
            'sci.mr_order_code',
            'sci.style as os_style',
            'sci.cm',
            'sci.order_code as mr_order_code',
            // 'clr.clr_name',
            // 'po.po_no',
            'sci.invoice_no',
            'sci.received_qty as finish_qty',
            'unit.shortcode as unit',
            'buyer.b_shortname as buyer'
        )
        ->get();

        // $qry = DB::table('mbm_os.os_daily_productions as odp')
        // ->join('mbm_os.os_orders as o', 'o.id', 'odp.os_order_id')
        // ->join('sub_contract_invoices as sci', 'sci.id', 'odp.sub_contract_invoice_id')
        // ->join('mbm_os.os_units as unit', 'unit.id', 'sci.os_unit_id')
        // ->join('mr_buyer as buyer', 'buyer.b_id', 'sci.buyer_id')
        // ->join('mr_order_entry as moe', 'moe.order_id', 'odp.mr_order_id')
        // ->join('mr_material_color as clr', 'clr.clr_id', 'odp.clr_id')
        // ->join('mr_purchase_order as po', 'po.po_id', 'odp.po_id')
        // ->where('odp.sub_contract_invoice_id', $id)
        // ->where('odp.finish_qty', '>', 0)
        // ->select(
        //     'odp.*',
        //     'o.os_order_code',
        //     'o.mr_order_code',
        //     'o.style as os_style',
        //     'o.cm',
        //     'moe.order_code as mr_order_code',
        //     'clr.clr_name',
        //     'po.po_no',
        //     'sci.invoice_no',
        //     'unit.shortcode as unit',
        //     'buyer.b_shortname as buyer'
        // )
        // ->get();
        return $qry;
    }

    public function getContractList($inv_no){
        $qry =  SubContractInvoice::with(['sc_order', 'sc_order.order', 'bill_receive'])->where('invoice_no', $inv_no)->get();
        return $qry;
    }

    public function getInvoiceList(Request $request){
        if($request->from_sp == 1 && $request->bill_type == 'Sub Contract'){
            $qry = DB::table('mbm_bt.bill_receive')
            ->where('bill_receive_type', 94)
            ->where('supplier_id', $request->supplier_id)
            ->where('status', '<>', 16)
            ->get(['id', 'invoice_no as inv_no']);
        } else if($request->from_sp == 1 && $request->bill_type == 'Oracle Reference'){
            $qry = DB::table('mbm_bt.bill_receive')
            ->where('bill_receive_type', 129)
            ->where('supplier_id', $request->supplier_id)
            ->where('status', '<>', 16)
            ->get(['id', 'invoice_no as inv_no']);
        } else {
            $qry = DB::table('pms.billing_master')
            ->where('payment_status', '<>', 2)
            ->where('supplier_id', $request->supplier_id)
            ->get(['id', 'bill_no as inv_no']);
        }

        return $qry;
    }

    public function getInvoices(Request $request){
        // $qry = DB::table('mbm_bt.bill_receive as br')
        // ->join('sub_contract_invoices as sci', 'sci.invoice_no', 'br.invoice_no')
        // ->join('mbm_os.os_units as unit', 'unit.id', 'br.unit_id')
        // ->join('sub_contract_supplier as scs', 'scs.id', 'br.supplier_id')
        // ->select(
        //     'br.*',
        //     'unit.shortcode as unit',
        //     'scs.sup_name as supplier',
        //     'sci.status as invoice_status',
        //     DB::raw('sum(sci.qty) as qty'),
        //     DB::raw('sum(sci.value) as value'),
        //     DB::raw('sum(sci.received_qty) as received_qty'),
        //     DB::raw('sum(sci.received_value) as received_value')
        // )
        // ->where('br.bill_receive_type', 94)
        // ->when(isset($request->unit_id) && !empty($request->unit_id),function($q) use ($request){
        //     $q->where('br.unit_id', $request->unit_id);
        // })
        // ->when(isset($request->supplier_id) && !empty($request->supplier_id),function($q) use ($request){
        //     $q->where('br.supplier_id',$request->supplier_id);
        // })
        // ->when(isset($request->invoice_no) && !empty($request->invoice_no),function($q) use ($request){
        //     $q->where('br.invoice_no', 'like', '%'.$request->invoice_no.'%');
        // })
        // ->when(isset($request->from_date) && isset($request->to_date),function($q) use ($request){
        //     $q->whereBetween('br.bill_of_date', [request()->from_date, request()->to_date]);
        // })
        // ->groupBy('sci.invoice_no')
        // ->latest()
        // ->get();

        $qry = DB::table('mbm_bt.bill_receive as br')
        ->leftJoin('hr_unit as u', 'u.hr_unit_id', 'br.unit_id')
        ->leftJoin('mr_buyer as b', 'b.b_id', 'br.buyer_id')
        ->leftJoin('mr_supplier as sup', 'sup.sup_id', 'br.supplier_id')
        ->select(
            'br.id',
            'br.invoice_no',
            'br.amount',
            'br.bill_of_date as invoice_date',
            'u.hr_unit_short_name as to_unit',
            'b.b_shortname as buyer',
            'br.status as br_status',
            'sup.sup_name as from_unit'
        )
        ->where('br.gsl_unit', 1)
        ->orderBy('br.id', 'desc')
        ->get();

        return $qry;
    }

    public function supplierContractList($supplier_id){
        $data['qry'] = SubContract::whereBillStatus(0)->whereStatus(3)->whereSupplierId($supplier_id)->get();
        $data['adjustable'] = SubContract::whereBillStatus(1)->whereIsAdjusted(0)->sum(DB::raw('total_value - total_rcvd_value'));
        return $data;
    }

    public function pendingApprovalData(){
        $qry = DB::table('mr_common_approval as mca')
        ->join('sub_contracts as msc', 'msc.id', 'mca.subject_id')
        ->join('hr_unit as unit', 'unit.hr_unit_id', 'msc.unit_id')
        ->leftJoin('sub_contract_supplier as supplier', 'supplier.id', 'msc.supplier_id')
        ->select(
            'msc.*',
            'mca.id as mca_id',
            'unit.hr_unit_name as shipper',
            'supplier.sup_name as supplier',
            'mca.status as mca_status',
        )
        ->where('mca.approval_name', 'sub_contract_audit')
        ->where('mca.status', 0)        
        ->latest()
        ->get();
        
        return $qry;
    }

    public function auditApproval(Request $e){
        $data['status'] = 'error';
        DB::beginTransaction();
        try {
            $qry = SubContract::find($e->record_id);
            $qry->status = 3;
            $qry->save();

            $qry = MrCommonApproval::find($e->approval_id);
            $qry->status = 1;
            $qry->comment = $e->comments;
            $qry->save();

            $data['status'] = 'success';
            $data['message'] = 'Successfully Audited';

            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    public function pendingApprovalList(){
        $data['units'] = unit_by_id()->values();
        $data['unit_wise_lines'] = DB::table('hr_line')->select('hr_line_id','hr_line_name','hr_line_unit_id')->where('contract_status',1)->get();
        $data['suppliers'] = sub_contract_suppliers();
        return view('merch.sub-contract.approval-list', compact('data'));
    }

    public function sendToAudit($id){
        $qry = SubContract::find($id);

        $approval_name = 'sub_contract_audit';
        $description = 'Sub Contract Audit';
        
        $getProcess = SubContract::getAuditProcess();
        //dd($getProcess->active_process[0]);
        if($getProcess != null && count($getProcess->active_process) > 0){
            $firstStage = $getProcess->active_process[0];                
            $users = User::where('associate_id', auth()->user()->employee->reporting_to)->get();

            $flag = 1;
            if($users->isEmpty()){
                $flag = 0;
            }

            if($flag == 0){
                $data['error'] = true;
                $data['msg'] = 'No Approval Person (HOD) found';
                return response()->json($data);
            }

            $approval = [
                'process_id'    => $firstStage->id,
                'approval_name' => $approval_name,
                'description'   => $description,
                'subject_type'  => 'App\Models\Merch\SubContract',
                'subject_id'    => $qry->id,
                'causer_type'   => 'App\User',
                'position'      => 1,
                'stage_status'  => $firstStage->serial,
                'permission'    => $firstStage->permission,
                'created_by'    => auth()->user()->id,
                'created_at'    => date('Y-m-d H:i:s')
            ];

            $notified_users = [];
            if(!$users->isEmpty()){
                foreach ($users as $user) {
                    array_push($notified_users,$user->id);
                }
            }
            $approval['notified_id'] = implode(",", $notified_users);
            MrCommonApproval::insertOrIgnore($approval);    
        }

        $qry->status = 2;
        $qry->save();
        return $qry->status;
    }

    public function dataTable(Request $request)
    {
        $query = SubContract::with(['order_list', 'order_list.sc_invoices'])
        ->when(isset($request->contract_no) && !empty($request->contract_no),function($q) use ($request){
            $q->where('contract_no','LIKE',"%{$request->contract_no}%");
        })
        ->when(isset($request->unit_id) && !empty($request->unit_id),function($q) use ($request){
            $q->whereIn('unit_id',$request->unit_id);
        })
        ->when(isset($request->supplier_id) && !empty($request->supplier_id),function($q) use ($request){
            $q->where('supplier_id',$request->supplier_id);
        })

        ->when(isset($request->type) && !empty($request->type),function($q) use ($request){
            $q->where('type',$request->type);
        })
        ->when(isset($request->from_contract_date) && !empty($request->from_contract_date) && isset($request->to_contract_date) && !empty($request->to_contract_date),function($q) use ($request){
            $q->whereBetween('contract_date',[$request->from_contract_date,$request->to_contract_date]);
        })
        ->when(isset($request->from_expiry_date) && !empty($request->from_expiry_date) && isset($request->to_expiry_date) && !empty($request->to_expiry_date),function($q) use ($request){
            $q->whereBetween('expiry_date',[$request->from_expiry_date,$request->to_expiry_date]);
        })
        ->when($request->filled('orderBy') && $request->filled('orderDir'), function ($q) use ($request) {
            $q->orderBy($request->get('orderBy'), $request->get('orderDir'));
        })
        ->when(!$request->filled('orderBy') && !$request->filled('orderDir'), function ($q) use ($request) {
            $q->orderByDesc('id');
        });

        if ($request->per_page == 'All' && $query->count() > 0) {
            $per_page = $query->count();
        } else if ($request->per_page == 'All' && $query->count() == 0) {
            $per_page = 1;
        } else {
            $per_page = $request->per_page;
        }
        $query = $query->paginate($per_page);
        return new QueryBuilderBaseDataTableCollection($query);
    }

    public function store(Request $request)
    {
        $data['status'] = 'error';        
        DB::beginTransaction();
        try {
            
            if($request['supplier_name']){
                $supplier_id = DB::table('sub_contract_supplier')->insertGetId([
                    'sup_name' => $request['supplier_name']
                ]);
                $request['supplier_id'] = $supplier_id;
            }

            //dd(collect($request->all()));
            $subContract = SubContract::create(collect($request->all())->except(['id','order_list','supplier_name', 'contract_id', 'selected_contract_id', 'bill_adjustment', 'previous_dues'])->merge(['created_by' => auth()->user()->id])->all());            
            if($subContract)
            {
                $orderList = [];
                foreach ($request->order_list as $key => $value) {
                    $orderList[$value['order_id']] = collect($value)->only(['order_qty','order_cm','value'])->all();
                }
                if(count($orderList) > 0)
                {
                    $subContract->orders()->sync($orderList);
                    MrOrderEntry::whereIn('order_id',collect($request->order_list)->pluck('order_id')->all())->update(['sub_contract_status' => 1]);
                }
                $data['status'] = 'success';
                $data['message'] = 'Sub contract created successfully';
            }else{
                $data['message'] = 'Failed to create sub contract';
            }
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    public function show($id)
    {
        //dd($id);
        $subContract = SubContract::findOrFail($id);
        $subContract->order_list = DB::table('sub_contract_orders as so')
        ->join('mr_order_entry as o','so.order_id','o.order_id')
        ->join('mr_style as s','o.mr_style_stl_id','s.stl_id')
        ->join('mr_buyer as b','o.mr_buyer_b_id','b.b_id')
        ->selectRaw("so.id,o.order_id,o.order_code,s.stl_id,s.stl_no,b.b_id,b.b_shortname,so.order_cm,so.order_qty,
        so.value,so.received_qty,so.received_value,o.order_delivery_date, so.shipped_qty as currentShippedQty, 0 as shipped_qty")
        ->where('so.sub_contract_id',$id)
        ->get();
        $subContract->due_amount = DB::table('sub_contract_orders as so')
        ->join('sub_contract_invoices as sci','so.id','sci.sc_order_id')
        ->selectRaw('sum(sci.value - sci.received_value) as due_amount')
        ->where('so.sub_contract_id', $id)
        ->first();

        return response()->json($subContract);
    }

    public function getAdvanceInvoiceList($req_sup_id){
        $sup_id = OsUnit::find($req_sup_id);
        $qry = BillReceive::where('bill_receive_type', 173)
        ->where('supplier_id', $sup_id->mr_supplier_id)
        ->get(['id', 'invoice_no']);
        return $qry;
    }

    public function update(int $id,Request $request)
    {
        $data['status'] = 'error';
        DB::beginTransaction();
        try {
            $subContract = SubContract::with('orders')->find($id);
            $subContract->update(collect($request->all())->except(['id','order_list','actions','created_by','updated_by','created_at','updated_at'])->merge(['updated_by' => auth()->user()->id])->all());
            if($subContract)
            {
                $oldOrders = collect($subContract->orders)->pluck('order_id')->all();
                $newOrders = collect($request->order_list)->pluck('order_id')->all();
                $removedOrders = array_diff($oldOrders,$newOrders);
                $orderList = [];
                foreach ($request->order_list as $key => $value) {
                    $orderList[$value['order_id']] = collect($value)->only(['order_qty','order_cm','value'])->all();
                }
                if(count($orderList) > 0)
                {
                    $subContract->orders()->sync($orderList);
                    MrOrderEntry::whereIn('order_id',$newOrders)->update(['sub_contract_status' => 1]);
                    if(count($removedOrders) > 0)
                    {
                        MrOrderEntry::whereIn('order_id',$removedOrders)->update(['sub_contract_status' => 0]);
                    }
                }
                $data['status'] = 'success';
                $data['message'] = 'Sub contract updated successfully';
            }else{
                $data['message'] = 'Failed to update sub contract';
            }
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    public function orderList(Request $request)
    {
        $from_date = $request->from_date ?? date('Y-m-01');
        $to_date = $request->to_date ?? date('Y-m-d');
        $os_unit_id = $request->unit_id;
        $hr_unit_id = $request->hr_unit_id;

        $orders = DB::table('mbm_production.pr_challan_master as pcm')
        ->join('mbm_production.pr_challan_child_general as pccg', 'pccg.pr_challan_master_id', 'pcm.id')
        ->join('mbm_os.os_orders as oso', 'oso.id', 'pccg.order_id')
        ->whereColumn('pccg.shift_qty', '>', 'pccg.invoice_qty')
        ->where('pcm.os_unit_id', $os_unit_id)
        ->where('pcm.to_unit_id', $hr_unit_id)
        ->select(
            'pccg.*',
            'oso.cm as order_cm',
            'pcm.challan_no',
            'pcm.challan_date'
        )
        ->when($from_date && $to_date, function($q) use ($from_date, $to_date){
            $q->whereBetween('pcm.challan_date', [$from_date, $to_date]);
        })
        ->when($request->buyer_id, function($q) use ($request){
            $q->where('oso.mr_buyer_id', $request->buyer_id);
        })
        ->when($request->style_no, function($q) use ($request){
            $q->where('pccg.stl_no', 'LIKE', "%".$request->style_no."%");
        })
        ->when($request->order_code, function($q) use ($request){
            $q->where('pccg.order_code', 'LIKE', "%".$request->order_code."%");
        })
        ->when($request->challan_no, function($q) use ($request){
            $q->where('pcm.challan_no', 'LIKE', "%".$request->challan_no."%");
        })
        ->orderBy('pcm.challan_no', 'asc')
        ->get();

        return response()->json($orders);


        $orders = DB::table('mbm_os.os_orders as oso')
        ->join('mr_order_entry as o','o.order_id','oso.mr_order_id')
        ->join('mr_style as s','o.mr_style_stl_id','s.stl_id')
        ->select(
            "oso.id",
            "s.stl_no",
            "oso.style",
            "s.stl_id",

            "o.order_id",
            "oso.os_order_code as order_code",
            "oso.mr_order_code as mr_order_code",

            "oso.order_qty",
            "oso.cm as order_cm",
            
            DB::raw("(SELECT SUM(p.total_shift_qty) 
                FROM mbm_production.pr_challan_master p 
                WHERE p.total_shift_qty > 0 AND p.os_unit_id = oso.id AND p.challan_date BETWEEN '{$from_date}' AND '{$to_date}') as total_prod_qty")
            // DB::raw("(SELECT SUM(p.finish_qty) 
            //     FROM mbm_os.os_daily_productions p 
            //     // WHERE p.finish_qty > 0 AND p.os_order_id = oso.id AND p.prod_date BETWEEN '{$from_date}' AND '{$to_date}') as total_prod_qty")
        )
        ->when($request->style_no, function($q) use ($request){
            $q->where(function($sub) use ($request){
                $sub->where('oso.style', 'LIKE', "%".$request->style_no."%")
                ->orWhere('oso.mr_style', 'LIKE', "%".$request->style_no."%");
            });
        })
        ->when($request->order_code, function($q) use ($request){
            $q->where(function($sub) use ($request){
                $sub->where('oso.os_order_code', 'LIKE', "%".$request->order_code."%")
                ->orWhere('oso.mr_order_code', 'LIKE', "%".$request->order_code."%");
            });
        })
        ->when($request->unit_id, function($q) use ($request){
            $q->where('oso.os_unit_id', $request->unit_id);
        })
        ->when($request->buyer_id, function($q) use ($request){
            $q->where('oso.buyer_id', $request->buyer_id);
        })
        ->havingRaw('total_prod_qty > 0')
        // ->where('oso.invoice_status', 0)
        ->get();
        return response()->json($orders);
    } 

    public function invoiceStore(Request $e){
        $data['status'] = 'error';
        // dd($e->all());
        DB::beginTransaction();
        try {
            $os_unit_id = $e->unit_id;
            $hr_unit_id = $e->hr_unit_id;
            $buyer_id = $e->buyer_id;
            $invoice_no = $e->invoice_no;
            $invoice_date = $e->invoice_date;
            $value = $e->total_value;
            $order_list = $e->order_list;
            // dd($order_list);
            $employee = auth()->user()->employee;
            $cost_center = CostCentre::where([
                'hr_unit_id' => $os_unit_id,
                'hr_department_id' => $employee->as_department_id,
            ])->first();            
            $cost_center2 = CostCentre::where([
                'hr_unit_id' => $employee->as_unit_id,
                'hr_department_id' => $employee->as_department_id,
            ])->first();
            $os_qry = OsUnit::find($os_unit_id);
            $billData = [
                'code' => 'BL'.date('ymdHis'),
                'invoice_no' => $invoice_no,
                'bill_receive_type' => 94,
                'transport_bill_type' => null,
                'department_id' => auth()->user()->employee->as_department_id,
                'amount' => $value,
                'currency' => 2,
                'cost_center' => $cost_center ? $cost_center->id : ($cost_center2 ? $cost_center2->id : NULL),
                'unit_id' => $hr_unit_id,
                'gsl_unit' => 1,
                'buyer_id' => $buyer_id,
                'supplier_id' => $os_qry->mr_supplier_id,
                'supplier_type' => 'App\Models\Merch\Supplier',
                'bill_of_date' => $invoice_date,
                'created_by' => auth()->user()->id,
                'author_id' => auth()->user()->id,
                'created_at' => now(),
                'status' => 0,
                'sc_adv_bill_receive_id' => $e->bill_receive_id_adv
            ];

            $bill = BillReceive::insertGetId($billData);
            if(count($order_list) > 0){
                foreach($order_list as $order_list_ftc){
                    DB::table('sub_contract_invoices')->insertGetId([
                        'invoice_no' => $invoice_no,
                        'qty' => $order_list_ftc['rcv_qty'],
                        'value' => $order_list_ftc['order_cm'] * $order_list_ftc['rcv_qty'],
                        'received_qty' => $order_list_ftc['rcv_qty'],
                        'received_value' => $order_list_ftc['order_cm'] * $order_list_ftc['rcv_qty'],
                        'bill_receive_id' => $bill,
                        'created_at' => now(),
                        'created_by' => auth()->user()->id,
                        'invoice_date' => $invoice_date,
                        'os_unit_id' => $os_unit_id,
                        'hr_unit_id' => $hr_unit_id,
                        'buyer_id' => $buyer_id,
                        'pr_challan_child_general_id' => $order_list_ftc['id'],
                        'cm' => $order_list_ftc['order_cm'],
                        'stl_no' => $order_list_ftc['stl_no'],
                        'style' => $order_list_ftc['style'],
                        'stl_id' => $order_list_ftc['stl_id'],
                        'clr_id' => $order_list_ftc['clr_id'],
                        'order_id' => $order_list_ftc['order_id'],
                        'order_code' => $order_list_ftc['order_code'],
                        'sc_order_id' => $order_list_ftc['order_id'],
                        'bill_receive_id_adv' => $e->bill_receive_id_adv
                    ]);

                    $inv_qry = OsOrder::find($order_list_ftc['order_id']);
                    $inv_qry->invoice_qty = $inv_qry->invoice_qty + $order_list_ftc['rcv_qty'];
                    $inv_qry->save();
                }
            }

            // $odp_ids = collect($order_list)->pluck('id');
            // $odp_qry = DB::table('mbm_os.os_daily_productions')
            // ->whereIn('os_order_id', $odp_ids)
            // ->whereBetween('prod_date', [$e->from_date, $e->to_date])
            // ->where('remaining_qty', '>', 0)
            // ->orderBy('id', 'asc')
            // ->get();
            // $iouAmount = collect($odp_qry)->map(function($i){
            //     return $i->finish_qty - ($i->invoice_qty ?? 0);
            // })->sum();

            // $opr_ins = [];
            // foreach($odp_qry as $ftc){
            //     foreach($order_list as $ol){
            //         if($ftc->os_order_id == $ol->id){
            //             $adj_amount = $ol['rcv_qty'];
            //             $odp_data = DB::table('mbm_os.os_daily_productions')->where('id', $ftc->id)->first();
            //             $rem_qty = $odp_data->finish_qty - ($odp_data->invoice_qty ?? 0);
            //             $adjusted_amount = $rem_qty == $adj_amount ? $adj_amount : ($rem_qty > $adj_amount ? $adj_amount : $rem_qty);
            //             $adj_amount -= $adjusted_amount;
            //             $odp_data->update([
            //                 'invoice_qty' => $odp_data->invoice_qty + $adjusted_amount,
            //                 'remaining_qty' => $rem_qty
            //             ]);

            //             $opr_ins[] = [
            //                 'os_daily_productions_id' => $ftc->id,
            //             ];
            //         }
            //     }
            // }
            
            // DB::table('mbm_os.os_production_receive')->insert($opr_ins);

            $data['status'] = 'success';
            $data['message'] = 'Sub Contract Invoice Successfully Created!';
            DB::commit();
        } catch (\Exception $e) {
            DB::rollback();
            $data['message'] = $e->getMessage();
        }

        return $data;
    }

    public function receivedStore(Request $request)
    {
        //dd(count($request->all()));
        //dd($request[0]['bill_receive_id']);
        //new version code (by Md. Niamat)
        $data['status'] = 'error';
        DB::beginTransaction();
        try {
            $reverse_amount = 0;
            foreach($request->all() as $req){
                $sco = SubContractOrder::find($req['sc_order_id']);
                
                $scinv = SubContractInvoice::find($req['id']);
                $scinv->received_qty = $req['received_qty'];
                //$scinv->value = $sco->order_cm * $sco->qty;
                $scinv->received_value = $sco->order_cm * $req['received_qty'];
                $scinv->save();

                $reverse_amount += $req['received_value'];

                //data update on sub-contract-order table                
                $sco->received_qty = $sco->received_qty + $req['received_qty'];
                $sco->received_value = $sco->received_qty * $sco->order_cm;
                $sco->save();

                $sc = SubContract::find($sco->sub_contract_id);
                $sc->total_rcvd_qty = $sc->total_rcvd_qty + $sco->received_qty;
                $sc->total_rcvd_value = $sc->total_rcvd_qty * $sco->order_cm;
                $sc->pending_bill = NULL;
                $sc->save();
            };

            //if($reverse_amount > 0){
                $supplier_info = SubContractSupplier::find($request[0]['supplier_id']);
                
                $bill_info = BillReceive::find($request[0]['bill_receive_id']);

                $json_details = [];
                $json_details[] =  ['key'=> 'Bill No.','value'=> $bill_info->invoice_no];
                $json_details[] =  ['key'=> 'Supplier','value'=> @$supplier_info->sup_name];
                $json_details[] =  ['key'=> 'AMOUNT','value'=> $reverse_amount];
                $json_details[] =  ['key'=> 'DATE','value'=> date('d-M-y')];
                $json_data = (object)[
                    'source_point' => 'Sub Contract BILL',
                    'show_json_data' => 1,
                    'details' => $json_details,
                    'subject_id' => $bill_info->id,
                    'subject_type' => 'Sub Contract Bill',
                ];

                $item_data = [];
                array_push($item_data, [
                    'cost_centre_id' => $bill_info->cost_center,
                    'chart_of_account_id' => 831,
                    'debit' => $reverse_amount,
                    'credit' => 0,
                    'narration' => @$supplier_info->sup_name." - item received against invoice :: ". $bill_info->invoice_no,
                    'type' => 'Sub Contract Bill',
                    'source' => $bill_info->id
                ]);

                array_push($item_data, [
                    'cost_centre_id' => $bill_info->cost_center,
                    'chart_of_account_id' => 933,
                    'debit' => 0,
                    'credit' => $reverse_amount,
                    'narration' => @$supplier_info->sup_name." - item received against invoice :: ". $bill_info->invoice_no,
                    'type' => 'Sub Contract Bill',
                    'source' => $bill_info->id,
                ]);

                $journal = $this->financeService->saveLedgerEntries(5, date('Y-m-d H:i:s'), 1, '', 'Bill Receivable', $item_data,  3 , 0, 0, 0, ($bill_info->cost_center ? $bill_info->unit_id : 0), $json_data);

                $supplier_ledger = (object)[
                    'supplier_id' => $bill_info->supplier_id,
                    'date' => date('Y-m-d'),
                    'debit' => 0,
                    'credit' => $reverse_amount,
                    'payment_type' => NULL,
                    'payment_details' => NULL,
                    'notes' => 'Item received against invoice no :: '. $bill_info->invoice_no,
                    'bank_account_id' => 0,
                    'supplier_payment_id' => 0,
                    'exchange_rate_id' => 3,
                    'supplier_type'=> 10,
                    'entry_id' => $journal['entry']->id
                ];
                $this->financeService->saveSupplierLedger($supplier_ledger, 10);

                SubContractInvoice::where('invoice_no', $bill_info->invoice_no)->update([
                    'reversed_journal_id' => $journal['entry']->id
                ]);

                // SupplierLedgers::create([
                //     'supplier_id' => $request->supplier_id,
                //     'supplier_payment_id' => 0,
                //     'date' => date('Y-m-d'),
                //     'exchange_rate_id' => 3,
                //     'opening_balance' => 0,
                //     'debit' => $reverse_amount,
                //     'credit' => 0,
                //     'closing_balance' => 0,
                //     'payment_type' => NULL,
                //     'payment_details' => NULL,
                //     'notes' => 'Reverse Journal',
                //     'bank_account_id' => 0,
                //     'supplier_type' => 10,
                //     'entry_id' => $journal['entry']->id
                // ]);
            //}

            $data['status'] = 'success';
            $data['message'] = 'Sub contract received successfully';

            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);

        //ex version code (by Md. Arman)
        $data['status'] = 'error';
        DB::beginTransaction();
        try {
            $subContract = SubContract::find($request->id);
            $subContract->update(collect($request->all())->only(['total_rcvd_qty','total_rcvd_value'])
            ->merge([
                'updated_by' => auth()->user()->id,
                //'status' => $request->total_qty == $request->total_rcvd_qty ? 1 : 0,            
                'received_status' => $request->total_qty == $request->total_rcvd_qty ? 2 : 1
            ])->all());
            if($subContract)
            {
                foreach ($request->order_list as $key => $value) {
                    SubContractOrder::find($value['id'])->update(collect($value)->only(['received_qty','received_value'])->all());
                }
                $data['status'] = 'success';
                $data['message'] = 'Sub contract received successfully';
            }else{
                $data['message'] = 'Failed to receive sub contract';
            }
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    public function billSubmit(Request $request)
    {
        $data['status'] = 'error'; 
        DB::beginTransaction();
        try {
            $input = json_decode($request->item);
            //dd($input);
            $amount     = 0;
            $orders     = $input->order_list;
            $shippedQty = 0;
            //total_shipped_qty
            //shipped_qty
            foreach ($orders as $key => $value) {
                if($value->shipped_qty > 0){
                    $subc = SubContractOrder::find($value->id);
                    $subc->shipped_qty = $subc->shipped_qty + $value->shipped_qty; // update(collect($value)->only(['shipped_qty'])->all());
                    $subc->update();

                    $amount     += $value->order_cm * $value->shipped_qty;
                    $shippedQty += $value->shipped_qty;

                    $sc_invoice = [
                        'supplier_id' => $input->supplier_id,
                        'invoice_no' => $input->invoice_no,
                        'invoice_date' => $input->invoice_date,
                        'qty' => $value->shipped_qty,
                        'value' => $value->order_cm * $value->shipped_qty,
                        'cm' => $value->order_cm,
                        'sc_order_id' => $value->id,
                        'created_by' => auth()->user()->id
                    ];

                    SubContractInvoice::create($sc_invoice);    
                }                
            }

            $scqry = SubContract::find($input->id);
            $scqry->total_shipped_qty = $shippedQty;
            $scqry->invoice_no = ($scqry->invoice_no ? $scqry->invoice_no.','.$input->invoice_no : $input->invoice_no);
            $scqry->invoice_date = $input->invoice_date;
            $scqry->pending_bill = $input->invoice_no;
            $scqry->save();
            
            $departmentId = auth()->user()->employee->as_department_id;

            $cost_center = CostCentre::where([
                'hr_unit_id' => $input->unit_id,
                'hr_department_id' => $departmentId,
            ])->first();

            $supplier_name = SubContractSupplier::find($input->supplier_id);

            $billData = [
                'code' => 'BL'.date('ymdHis'),
                'invoice_no' => $input->invoice_no,
                'bill_receive_type' => 94,//Sub Contract Bill Type
                'transport_bill_type' => null,
                'department_id' => auth()->user()->employee->as_department_id,
                'amount' => $amount,
                //'remarks' => $input->remarks,
                'currency' => 2,//BDT
                'cost_center' => $cost_center->id,
                'unit_id' => $input->unit_id,
                'supplier_id' => $input->supplier_id,
                'supplier_name' => '', //$supplier_name->sup_name,
                'supplier_type' => 'App\Models\Merch\SubContractSupplier',
                'bill_of_date' => $input->invoice_date,
                'created_by' => auth()->user()->id,
                'author_id' => auth()->user()->id,
                'status' => 51,//Sent to CEO stage
                'subject_id' => '',//$subContract->id,
                'subject_type' => 'App\Models\Merch\SubContractInvoice',
            ];

            // 0=Initial,
            // 1=Sent to HOD,
            // 2=HOD Rejected,
            // 3=Sent to Merchant,
            // 4=Merchant Rejected,
            // 5=Sent to Audit,
            // 6=Audit Rejected,
            // 7=Sent to Finance,
            // 8=Finance Rejected,
            // 9=Finance Approved,
            // 10=Sent Bill Reveiwer ,
            // 11=Bill Reviewer Accept,
            // 12=Bill Reviewer Reject,
            // 13=Audit Review,
            // 14=Finance Reviewer,
            // 15=Finance Rejected,
            // 16=Complete
            // 51=Sent to CEO,52=Sent to DMD

            //dd($billData);
            $bill = BillReceive::create($billData);            

            if ($request->hasFile("files")) {
                foreach ($request->files as $files) {
                    $bill_receive_file = [];
                    foreach ($files as $file) {
                        $filename = time() . "-" . preg_replace('/[^a-zA-Z0-9.]/','-',$file->getClientOriginalName());
                        $directory = 'assets/files/BillTracking/BillReceive/' . date('ymdHis') . '/';
                        if (!is_dir($directory)) {
                            mkdir($directory, 0755, true);
                        }

                        $file->move(public_path($directory), $filename);
                        $dir = $directory . $filename;
                        $bill_receive_file[] = [
                            'bill_receive_id' => $bill->id,
                            'file_path' => $dir,
                            'file_name' => preg_replace('/[^a-zA-Z0-9.]/','-',$file->getClientOriginalName()),
                            'extension' => $file->getClientOriginalExtension()
                        ];
                    }
                    DB::table('mbm_bt.bill_receive_file')->insert($bill_receive_file);
                }
                if(DB::table('mbm_bt.bill_receive_file')->where('bill_receive_id',$bill->id)->count() > 0)
                {
                    BillReceive::findOrFail($bill->id)->update(['file_path'=>1]);
                }
            }
            $billReceive = BillReceive::with('bill')->findOrFail($bill->id);
            $bill_name = $billReceive->bill->bill_type;
            $getProcess  = BillReceive::subContractGetBillProcess();
            $approval_name = 'sub_contract_bill_approval';
            $description = 'Bill';
            $flag = 1;
            if($getProcess != null && count($getProcess->active_process) > 0){
                $firstStage = $getProcess->active_process[0];

                $users = User::with('employee')->permission($firstStage->permission)->get();
                //dd($firstStage);
                if($users->isEmpty()){
                    $flag = 0;
                }
                if($flag == 0){
                    $data['message'] = 'No approval person found!';
                    return response()->json($data);
                }
                $approval = [
                    'process_id' => $firstStage->id,
                    'approval_name' => $approval_name,
                    'description' => $description,
                    'subject_type' => 'App\Models\BillTracking\BillReceive',
                    'subject_id' => $bill->id,
                    'causer_type' => 'App\User',
                    'position' => 1,
                    'stage_status' => $firstStage->serial,
                    'permission' => $firstStage->permission,
                    'created_by' => auth()->user()->id,
                    'created_at' => date('Y-m-d H:i:s')
                ];
                $approve_data_exist = false;
                $approve_data_exist = !MrCommonApproval::where('approval_name',$approval_name)
                ->where('permission',$firstStage->permission)
                ->where('status',0)
                ->where('subject_id',$bill->id)->exists();
                if($approve_data_exist)
                {
                    $notified_users = [];
                    if(!$users->isEmpty())
                    {
                        foreach ($users as $user) {
                            array_push($notified_users,$user->id);
                            $notification_data = [];
                            $notification_data['url'] = url('/bill-tracking-approval?sc');
                            $notification_data['title'] = "New ".strtolower($bill_name)." bill sent for approval. Bill Invoice No. $billReceive->invoice_no";
                            $user->notify(new BillSubmissionNotification($notification_data));
                        }
                    }
                    $approval['notified_id'] = implode(",",$notified_users);
                    MrCommonApproval::insertOrIgnore($approval);
                }
                Cache::forget('typewise_approval_count');
            }
            if($bill)
            {
                $data['status'] = 'success';
                $data['message'] = 'Bill saved and sent to CEO';
            }else{
                $data['message'] = 'Failed!';
            }

            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }
}
