<?php
namespace App\Http\Controllers\Pms\Report;

use App\User;
use Illuminate\Http\Request;
use App\Models\PmsModels\IOU;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\PmsModels\Purchase\PurchaseOrder;

class IOUMonitoringController extends Controller
{
    public function index(Request $request)
    {
        $data['title'] = 'IOU Monitoring';
        $data['iou_limit_edit'] = auth()->user()->hasRole('Super Admin') || auth()->user()->hasRole('Top Management') ? true : false;
        // dd($data['employees']);
        return view('pms.backend.pages.iou-monitoring.index',$data);
    }

    private function employees(Request $request)
    {
        // dd(auth()->user()->can('IOU Monitoring Special'));
        $ids = [];
        if(isset($request->ids))
        {
            $ids =  $request->ids;
        }else{
            if(!auth()->user()->hasRole('Super Admin') && !auth()->user()->hasRole('Top Management') && !auth()->user()->hasRole('Bill Tracking Finance Head') && !auth()->user()->hasRole('Accounts-Reviewer') && !auth()->user()->can('IOU Monitoring Special')){
                // dd('yes');
                $includeUsers = User::with('employee')->whereHas('employee',function($q){
                    $q->where('reporting_to',auth()->user()->associate_id);
                })->pluck('id')->toArray();
                array_push($includeUsers,auth()->user()->id);
                if(auth()->user()->id == '345'){  // 345=ruhul, 344=kangkar
                    array_push($includeUsers, '344');
                }
                $ids = $includeUsers;
            } 
            else if(auth()->user()->can('IOU Monitoring Special')){
                $includeUsers = User::with('employee')->pluck('id')->toArray();
                array_push($includeUsers,auth()->user()->id);
                if(auth()->user()->id == '345'){  // 345=ruhul, 344=kangkar
                    array_push($includeUsers, '344');
                }
                $ids = $includeUsers;
            }
        }
        
        $qry = DB::table('users as u')
        ->join('hr_as_basic_info as i', 'u.associate_id', 'i.associate_id')
        ->join('hr_department as d', 'i.as_department_id', 'd.hr_department_id')
        ->join('hr_designation as ds', 'i.as_designation_id', 'ds.hr_designation_id')
        ->join('pms.employee_ledgers as el', 'u.id', 'el.employee_id')
        ->select('u.id','u.name','u.associate_id','d.hr_department_name','ds.hr_designation_name','i.as_pic',DB::raw("IFNULL(u.iou_limit,0) as iou_limit"),
        DB::raw("CONCAT(CONCAT(u.name,' (',u.associate_id),') | ',d.hr_department_name) as custom_name"),
        // DB::raw("SUM(el.debit) as total_iou_amount"),DB::raw("SUM(el.credit) as total_paid"),
        DB::raw('SUM(el.debit) - SUM(el.credit) as iou_amount'))
        ->when(count($ids) > 0,function($q) use ($ids){
            $q->whereIn('u.id',$ids);
        })
        ->groupBy('u.id')
        ->havingRaw('SUM(el.debit) - SUM(el.credit) > 0')
        ->get();
        return $qry;
    }

    public function iou_monitoring_data(Request $request)
    {
        // return 'ok';
        $employee_ids = isset($request->employee_ids) ? $request->employee_ids : [];
        $min_amount = $request->min_amount;
        $max_amount = $request->max_amount;
        $amount_type = $request->amount_type;
        $employees = $this->employees($request);
        $data = [];
        $summary = 0;

        $ijo_list_sent_to_gate_in = PurchaseOrder::whereDoesntHave('relGoodReceiveNote')
        ->where([['is_send','<>','halt'],['send_to_gate_in','<>',0],['bill_status','<>',1],['is_service','<>',1],['reference_no','LIKE',"IJO%"]])
        ->when(count($employee_ids) > 0,function($q) use ($employee_ids){
            $q->whereIn('created_by',$employee_ids);
        })
        ->when(count($employee_ids) == 0 && count($employees) > 0,function($q) use ($employees){
            $q->whereIn('created_by',collect($employees)->pluck('id')->all());
        })
        // ->whereHas('iou')
        // ->selectRaw('created_by,SUM(gross_price) as total_amount')
        ->selectRaw('purchase_orders.created_by, SUM(CASE
        WHEN purchase_orders.send_to_gate_in = 1 THEN
             IFNULL((SELECT SUM(total_price)
                     FROM pms.purchase_order_items as poi
                     WHERE poi.send_to_gate_in = 1
                       AND poi.po_id = purchase_orders.id), 0)
        ELSE gross_price
        END) as total_amount')
        ->groupBy('purchase_orders.created_by')
        ->get()
        ->keyBy('created_by');
        // dd($ijo_list_sent_to_gate_in);

        $ijo_list_has_gate_in = collect(PurchaseOrder::with('relGoodReceiveNote')->whereDoesntHave('bills')
        ->whereHas('relGoodReceiveNote')
        ->where([['is_send','<>','halt'],['send_to_gate_in','<>',0],['bill_status','<>',1],['is_service','<>',1],['reference_no','LIKE',"IJO%"]])
        ->when(count($employee_ids) > 0,function($q) use ($employee_ids){
            $q->whereIn('created_by',$employee_ids);
        })
        ->when(count($employee_ids) == 0 && count($employees) > 0,function($q) use ($employees){
            $q->whereIn('created_by',collect($employees)->pluck('id')->all());
        })
        // ->selectRaw('created_by,COUNT(*) as total_ijo')
        // ->groupBy('created_by')
        ->get())->groupBy('created_by')->map(function($q){
            return collect($q)->map(function($p){
                return $p->relGoodReceiveNote->sum('gross_price');
            })->sum();
        });

        // dd($ijo_list_sent_to_gate_in,$ijo_list_has_gate_in);
        // collect(DB::table('pms.goods_received_notes as grn')
        // ->join('pms.purchase_orders as po','grn.purchase_order_id','po.id')
        // ->where('po.reference_no','LIKE',"IJO%")
        // ->where('po.is_service','<>',1)
        // ->when(count($employee_ids) > 0,function($q) use ($employee_ids){
        //     $q->whereIn('po.created_by',$employee_ids);
        // })
        // ->when(count($employee_ids) == 0 && count($employees) > 0,function($q) use ($employees){
        //     $q->whereIn('po.created_by',collect($employees)->pluck('id')->all());
        // })
        // ->selectRaw("po.created_by,grn.gross_price,grn.reference_no,grn.grn_reference_no")
        // ->get())->groupBy('created_by')->map(function($q){
        //     return (Object)[
        //         'gate_in_amount' => collect($q)->sum('gross_price'),
        //         'grn_amount' => collect($q)->whereNotNull('grn_reference_no')->sum('gross_price'),
        //     ];
        // });

        $purchase_bills = collect(DB::table('pms.billing_master as bm')
        ->join('pms.purchase_orders as po','bm.po_id','po.id')
        ->selectRaw("bm.created_by,bm.bill_no,bm.bill_date,bm.bill_amount as amount,(CASE WHEN bm.status = '0' OR bm.status = '3' THEN '1'
        WHEN bm.status = '1' OR bm.status = '4' THEN '2' WHEN bm.status = '2' THEN '3' END) stage,'pms' as source")
        ->where([['po.is_service','<>',1],['bm.payment_status','0'],['po.reference_no','LIKE',"IJO%"]])
        ->when(count($employee_ids) > 0,function($q) use ($employee_ids){
            $q->whereIn('bm.created_by',$employee_ids);
        })
        ->when(count($employee_ids) == 0 && count($employees) > 0,function($q) use ($employees){
            $q->whereIn('bm.created_by',collect($employees)->pluck('id')->all());
        })
        ->get())->groupBy('created_by')->map(function($q){
            return (Object)[
                'initial' => collect($q)->where('stage','1')->sum('amount'),
                'initial_records' => collect($q)->where('stage','1')->all(),
                'audit' => collect($q)->where('stage','2')->sum('amount'),
                'audit_records' => collect($q)->where('stage','2')->all(),
                'finance' => collect($q)->where('stage','3')->sum('amount'),
                'finance_records' => collect($q)->where('stage','3')->all(),
            ];
        });


        $other_bills = collect(DB::table('mbm_bt.bill_receive')
        ->selectRaw("created_by,invoice_no as bill_no,bill_of_date as bill_date,amount,(CASE
        WHEN status = '0' OR status = '1' OR status = '2'  OR status = '3' OR status = '4' OR status = '6'
        OR status = '8' OR status = '10' OR status = '11' OR status = '12' OR status = '15' THEN '1'
         WHEN status = '5' OR status = '13' THEN '2'
         WHEN status = '7' OR status = '9' OR status = '14' THEN '3' END) stage,'bill_tracking' as source")
        ->where([['iou_adjustment',1],['status','<>',16]])
        ->where('iou_id','>',0)
        ->when(count($employee_ids) > 0,function($q) use ($employee_ids){
            $q->whereIn('created_by',$employee_ids);
        })
        ->when(count($employee_ids) == 0 && count($employees) > 0,function($q) use ($employees){
            $q->whereIn('created_by',collect($employees)->pluck('id')->all());
        })
        ->get())->groupBy('created_by')->map(function($q){
            return (Object)[
                'initial' => collect($q)->where('stage','1')->sum('amount'),
                'initial_records' => collect($q)->where('stage','1')->all(),
                'audit' => collect($q)->where('stage','2')->sum('amount'),
                'audit_records' => collect($q)->where('stage','2')->all(),
                'finance' => collect($q)->where('stage','3')->sum('amount'),
                'finance_records' => collect($q)->where('stage','3')->all(),
            ];
        });

        if(count($employees) > 0)
        {
            $data = collect($employees)->map(function($q) use ($ijo_list_sent_to_gate_in,$ijo_list_has_gate_in,$purchase_bills,$other_bills, $summary, $request){
                $q->ijo_list_sent_to_gate_in    = isset($ijo_list_sent_to_gate_in[$q->id]) ? $ijo_list_sent_to_gate_in[$q->id]->total_amount : 0;
                $q->ijo_list_has_gate_in        = isset($ijo_list_has_gate_in[$q->id]) ? $ijo_list_has_gate_in[$q->id] : 0;

                $pms_initial_stage_amount   = isset($purchase_bills[$q->id]) ? $purchase_bills[$q->id]->initial : 0;
                $pms_audit_stage_amount     = isset($purchase_bills[$q->id]) ? $purchase_bills[$q->id]->audit : 0;
                $pms_finance_stage_amount   = isset($purchase_bills[$q->id]) ? $purchase_bills[$q->id]->finance : 0;

                $others_bill_initial_stage_amount   = isset($other_bills[$q->id]) ? $other_bills[$q->id]->initial : 0;
                $others_bill_audit_stage_amount     = isset($other_bills[$q->id]) ? $other_bills[$q->id]->audit : 0;
                $others_bill_finance_stage_amount   = isset($other_bills[$q->id]) ? $other_bills[$q->id]->finance : 0;

                $pms_initial_stage_records   = isset($purchase_bills[$q->id]) ? $purchase_bills[$q->id]->initial_records : [];
                $pms_audit_stage_records     = isset($purchase_bills[$q->id]) ? $purchase_bills[$q->id]->audit_records : [];
                $pms_finance_stage_records   = isset($purchase_bills[$q->id]) ? $purchase_bills[$q->id]->finance_records : [];

                $others_bill_initial_stage_records   = isset($other_bills[$q->id]) ? $other_bills[$q->id]->initial_records : [];
                $others_bill_audit_stage_records     = isset($other_bills[$q->id]) ? $other_bills[$q->id]->audit_records : [];
                $others_bill_finance_stage_records   = isset($other_bills[$q->id]) ? $other_bills[$q->id]->finance_records: [];


                $q->initial_stage_amount    = $pms_initial_stage_amount  + $others_bill_initial_stage_amount;
                $q->audit_stage_amount      = $pms_audit_stage_amount  + $others_bill_audit_stage_amount;
                $q->finance_stage_amount    = $pms_finance_stage_amount  + $others_bill_finance_stage_amount;

                $q->initial_stage_records    = array_merge($pms_initial_stage_records,$others_bill_initial_stage_records);
                $q->audit_stage_records      = array_merge($pms_audit_stage_records,$others_bill_audit_stage_records);
                $q->finance_stage_records    = array_merge($pms_finance_stage_records,$others_bill_finance_stage_records);

                $cash_in_hand = $q->iou_amount - ($q->ijo_list_sent_to_gate_in + $q->ijo_list_has_gate_in + $q->initial_stage_amount + $q->audit_stage_amount + $q->finance_stage_amount);
                $q->cash_in_hand = $cash_in_hand > 0 ? $cash_in_hand : 0;
                return $q;
            });

            if($request->get_summary){
                return $data->sum('cash_in_hand');
            }

        }else{
            $data = [];
        }

        return response()->json($data);
    }

    public function updateIouLimit(Request $request)
    {
        $data['status'] = 'error';
        $user = User::find($request->id)->update(['iou_limit' => $request->iou_limit]);
        if($user)
        {
            $data['status'] = 'success';
            $data['message'] = 'IOU limit has been updated';
        }else{
            $data['message'] = 'Failed to update IOU limit';
        }
        return response()->json($data);
    }

    public function employee_ijo_list(Request $request)
    {
        // dd($request->type);
        if($request->type == 1)
        {
            $ijo_list = PurchaseOrder::with(['unit','iou'])
            ->with('relPurchaseOrderItems')
            // ->whereHas('iou')
            ->whereDoesntHave('relGoodReceiveNote')
            ->where([['is_send','<>','halt'],['send_to_gate_in','<>',0],['bill_status','<>',1],['is_service','<>',1],['reference_no','LIKE',"IJO%"],['created_by',$request->id]])
            ->get();
        }else{
            $ijo_list = PurchaseOrder::with(['unit','iou','relGoodReceiveNote'])
            ->whereDoesntHave('bills')
            ->whereHas('relGoodReceiveNote')
            ->where([['is_send','<>','halt'],['send_to_gate_in','<>',0],['bill_status','<>',1],['is_service','<>',1],['reference_no','LIKE',"IJO%"],['created_by',$request->id]])
            ->get();
        }
        return response()->json($ijo_list);
    }

    public function employee_iou_list($id)
    {
        $iou_list = IOU::where('created_by',$id)->selectRaw("iou_code,total_amount - IFNULL(total_rcvd_amount,0) as due_amount,iou_date")->whereNotNull('paid_by')->where([['aj_status','<>',2]])->get();
        return response()->json($iou_list);
    }
}
