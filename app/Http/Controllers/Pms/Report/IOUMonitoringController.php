<?php
namespace App\Http\Controllers\Pms\Report;

use App\User;
use Illuminate\Http\Request;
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
        $ids = [];
        if(isset($request->ids))
        {
            $ids =  $request->ids;
        }else{
            if(!auth()->user()->hasRole('Super Admin') && !auth()->user()->hasRole('Top Management'))
            {
                $includeUsers = User::with('employee')->whereHas('employee',function($q){
                    $q->where('reporting_to',auth()->user()->associate_id);
                })->pluck('id')->toArray();
                array_push($includeUsers,auth()->user()->id);
                $ids = $includeUsers;
            }
        }
        return DB::table('users as u')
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
    }

    public function iou_monitoring_data(Request $request)
    {
        $employee_ids = isset($request->employee_ids) ? $request->employee_ids : [];
        $min_amount = $request->min_amount;
        $max_amount = $request->max_amount;
        $amount_type = $request->amount_type;
        $employees = $this->employees($request);
        $data = [];

        $ijo_list_sent_to_gate_in = PurchaseOrder::whereDoesntHave('relGoodReceiveNote')
        ->where([['is_send','yes'],['is_service','<>',1],['reference_no','LIKE',"IJO%"]])
        ->when(count($employee_ids) > 0,function($q) use ($employee_ids){
            $q->whereIn('created_by',$employee_ids);
        })
        ->when(count($employee_ids) == 0 && count($employees) > 0,function($q) use ($employees){
            $q->whereIn('created_by',collect($employees)->pluck('id')->all());
        })
        ->selectRaw('created_by,SUM(gross_price) as total_amount')
        ->groupBy('created_by')
        ->get()->keyBy('created_by');

        $ijo_list_has_gate_in = collect(PurchaseOrder::with('relGoodReceiveNote')->whereDoesntHave('bills')
        ->whereHas('relGoodReceiveNote')
        ->where([['is_send','yes'],['is_service','<>',1],['reference_no','LIKE',"IJO%"]])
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

        $purchase_bills = DB::table('pms.billing_master as bm')
        ->join('pms.purchase_orders as po','bm.po_id','po.id')
        ->selectRaw("bm.created_by,SUM(bm.bill_amount) as bill_amount")
        ->where([['po.is_service','<>',1],['bm.payment_status','0'],['po.reference_no','LIKE',"IJO%"]])
        ->when(count($employee_ids) > 0,function($q) use ($employee_ids){
            $q->whereIn('bm.created_by',$employee_ids);
        })
        ->when(count($employee_ids) == 0 && count($employees) > 0,function($q) use ($employees){
            $q->whereIn('bm.created_by',collect($employees)->pluck('id')->all());
        })
        ->groupBy('bm.created_by')
        ->get()
        ->keyBy('created_by');

        $other_bills = DB::table('mbm_bt.bill_receive')
        ->selectRaw("created_by,SUM(amount) as bill_amount")
        ->where([['iou_adjustment',1],['status','<>',16]])
        ->when(count($employee_ids) > 0,function($q) use ($employee_ids){
            $q->whereIn('created_by',$employee_ids);
        })
        ->when(count($employee_ids) == 0 && count($employees) > 0,function($q) use ($employees){
            $q->whereIn('created_by',collect($employees)->pluck('id')->all());
        })
        ->groupBy('created_by')
        ->get()
        ->keyBy('created_by');

        if(count($employees) > 0)
        {
            $data = collect($employees)->map(function($q) use ($ijo_list_sent_to_gate_in,$ijo_list_has_gate_in,$purchase_bills,$other_bills){
                $q->ijo_list_sent_to_gate_in = isset($ijo_list_sent_to_gate_in[$q->id]) ? $ijo_list_sent_to_gate_in[$q->id]->total_amount : 0;
                $q->ijo_list_has_gate_in = isset($ijo_list_has_gate_in[$q->id]) ? $ijo_list_has_gate_in[$q->id] : 0;
                $q->purchase_bill_amount = isset($purchase_bills[$q->id]) ? $purchase_bills[$q->id]->bill_amount : 0;
                $cash_in_hand = $q->iou_amount - ($q->ijo_list_sent_to_gate_in + $q->ijo_list_has_gate_in + $q->purchase_bill_amount);
                // $q->others_bill_amount = isset($other_bills[$q->id]) ? $other_bills[$q->id]->bill_amount : 0;
                // $due_amount = $q->iou_amount - ($q->purchase_bill_amount + $q->others_bill_amount);
                $q->cash_in_hand = $cash_in_hand > 0 ? $cash_in_hand : 0;
                return $q;
            });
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
        if($request->type == 1)
        {
            $ijo_list = PurchaseOrder::with(['unit','iou'])->whereDoesntHave('relGoodReceiveNote')
            ->where([['is_send','yes'],['is_service','<>',1],['reference_no','LIKE',"IJO%"],['created_by',$request->id]])
            ->get();
        }else{
            $ijo_list = PurchaseOrder::with(['unit','iou','relGoodReceiveNote'])->whereDoesntHave('bills')
            ->whereHas('relGoodReceiveNote')
            ->where([['is_send','yes'],['is_service','<>',1],['reference_no','LIKE',"IJO%"],['created_by',$request->id]])
            ->get();
        }
        return response()->json($ijo_list);
    }
}
