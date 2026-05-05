<?php
namespace App\Http\Controllers\ProductionTracking;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\Merch\PurchaseOrder;

class DailyWashSendReceiveReportController extends Controller
{
    public function index()
    {
        $data['units'] = DB::table('hr_unit')->whereIn('hr_unit_id',[1,2,3])->select('hr_unit_id','hr_unit_name','hr_unit_short_name')->get()->keyBy('hr_unit_id');
        $data['buyers'] = DB::table('mr_buyer')->select('b_id','b_name')->orderBy('b_name','asc')->get();
        $data['current_date'] = date('Y-m-d',strtotime('-1 day'));
        return view('production_tracking.report.daily-wash-send-received',compact('data'));
    }

    public function reportData(Request $request)
    {
        $data['status'] = 'error';
        try {
            list($unit_id,$buyer_ids,$stl_ids,$order_ids,$po_ids,$date) = [
                $request->unit_id,
                $request->buyer_ids ?? [],
                $request->stl_ids ?? [],
                $request->order_ids ?? [],
                $request->po_ids ?? [],
                $request->production_date
            ];

            $date_wise_challan_data = DB::table('mbm_production.pr_challan_master as m')
                ->join('mbm_production.pr_challan_child_general as c','m.id','c.pr_challan_master_id')
                ->join('mr_order_entry AS o', 'c.order_id', '=', 'o.order_id')
                ->where(fn($q) => $q->where('m.unit_id',$unit_id)->orWhere('m.to_unit_id',$unit_id))
                ->when(count($buyer_ids) > 0, fn($q) => $q->whereIn('o.mr_buyer_b_id',$buyer_ids))
                ->when(count($stl_ids) > 0, fn($q) => $q->whereIn('o.mr_style_stl_id',$stl_ids))
                ->when(count($order_ids) > 0, fn($q) => $q->whereIn('o.order_id',$order_ids))
                ->when(count($po_ids) > 0, fn($q) => $q->whereIn('c.po_id',$po_ids))
                ->where('m.challan_date',$date)
                ->where([
                    ['m.challan_type',2],//2=Wash
                    ['m.draft_status',2],//2=Final
                    ['m.receive_status',1],//1=Received
                ])
                ->where('m.wash_type','<>',2)//2=Rewash
                ->where('o.wash_close',1)
                ->selectRaw("
                    c.po_id,
                    m.challan_date,
                    SUM(CASE 
                        WHEN m.unit_id IN (8,17) AND m.wash_type=1 THEN c.received_qty
                        WHEN m.to_unit_id IN (8,17) AND m.wash_type=4 AND m.wash_return_type=1 THEN -c.received_qty
                        ELSE 0 END) wash_received_qty,
                    SUM(CASE 
                        WHEN m.unit_id NOT IN (8,17) AND m.wash_type=1 THEN c.received_qty
                        WHEN m.to_unit_id NOT IN (8,17) AND m.wash_type=5 AND m.wash_return_type=1 THEN -c.received_qty
                        ELSE 0 END) wash_sent_qty,
                    SUM(CASE 
                        WHEN m.unit_id IN (8,17) AND m.wash_type=3 THEN c.received_qty
                        WHEN m.to_unit_id IN (8,17) AND m.wash_type=4 AND m.wash_return_type=2 THEN -c.received_qty
                        ELSE 0 END) rhinestone_received_qty,
                    SUM(CASE 
                        WHEN m.unit_id NOT IN (8,17) AND m.wash_type=3 THEN c.received_qty
                        WHEN m.to_unit_id NOT IN (8,17) AND m.wash_type=5 AND m.wash_return_type=2 THEN -c.received_qty
                        ELSE 0 END) rhinestone_delivery_qty
                ")
                ->groupBy('c.po_id')
                ->get()
                ->groupBy('po_id')
                ->map(function ($rows) {
                    return (object)[
                        'today_rcv'        => $rows->sum('wash_received_qty'),
                        'today_send'       => $rows->sum('wash_sent_qty'),
                        'today_stone_rcv'  => $rows->sum('rhinestone_received_qty'),
                        'today_stone_send' => $rows->sum('rhinestone_sent_qty'),
                    ];
                });

            $challan_po_ids = $date_wise_challan_data->keys()->toArray();
            $with_wip_zero  = $request->with_wip_zero;
            $monthStart = date('Y-m-01');
            $po_data = DB::table('mr_purchase_order AS po')
                ->join('mr_order_entry AS o', 'po.mr_order_entry_order_id', '=', 'o.order_id')
                ->join('mr_material_color AS c', 'po.clr_id', '=', 'c.clr_id')
                ->join('hr_unit AS u', 'o.prod_unit', '=', 'u.hr_unit_id')
                ->join('mr_buyer AS b', 'o.mr_buyer_b_id', '=', 'b.b_id')
                ->join('mr_style AS s', 'o.mr_style_stl_id', '=', 's.stl_id')
                ->join('mr_country AS cn', 'po.po_delivery_country', '=', 'cn.cnt_id')
                ->leftJoin('mr_product_type AS pt', 's.prd_type_id', '=', 'pt.prd_type_id')
                ->where(function ($q) use ($challan_po_ids,$monthStart) {
                    $q->where(function ($sub) use ($challan_po_ids, $monthStart) {
                        $sub->where('po.po_ex_fty', '>=', $monthStart);

                        if (!empty($challan_po_ids)) {
                            $sub->orWhereIn('po.po_id', $challan_po_ids);
                        }
                    })
                    ->where(function ($sub) {
                        $sub->whereRaw('COALESCE(po.wash_receive_qty,0) >= COALESCE(po.wash_delivery_qty,0)')
                            ->orWhereRaw('COALESCE(po.reinstone_receive_qty,0) >= COALESCE(po.reinstone_delivery_qty,0)');
                    });
                })
                ->where('o.wash_close',1)
                ->when($unit_id, fn ($q) => $q->where('o.prod_unit', $unit_id))
                ->when(count($stl_ids) > 0, fn($q) => $q->whereIn('o.mr_style_stl_id',$stl_ids))
                ->when(count($order_ids) > 0, fn($q) => $q->whereIn('o.order_id',$order_ids))
                ->when(count($po_ids) > 0, fn($q) => $q->whereIn('po.po_id',$po_ids))
                
                ->selectRaw("
                    s.stl_id,
                    o.order_id,
                    c.clr_id,
                    u.hr_unit_short_name as unit,
                    b.b_id,
                    b.b_name as buyer,
                    pt.prd_type_name as item,
                    s.stl_no,
                    c.clr_name,
                    o.order_qty,
                    o.order_code,
                    po.po_id,
                    po.po_no,
                    po.po_ex_fty,
                    po.po_qty,
                    cn.cnt_name,o.wash_close,po.wash_report_status,
                    COALESCE(po.wash_receive_qty,0) wash_send_qty,
                    COALESCE(po.wash_delivery_qty,0) wash_receive_qty,
                    COALESCE(po.reinstone_receive_qty,0) reinstone_send_qty,
                    COALESCE(po.reinstone_delivery_qty,0) reinstone_receive_qty,
                    GREATEST(COALESCE(po.wash_receive_qty,0)-COALESCE(po.wash_delivery_qty,0),0) wash_wip,
                    GREATEST(COALESCE(po.reinstone_receive_qty,0)-COALESCE(po.reinstone_delivery_qty,0),0) stone_wip
                ")
                ->orderBy('b.b_id','asc')
                ->orderBy('s.stl_id','asc')
                ->orderBy('o.order_id','asc')
                ->orderBy('c.clr_id','asc')
                ->orderBy('po.po_ex_fty','asc')
                ->get()
                ->keyBy('po_id');
                // dd($po_data);
            $po_ids = array_keys($po_data->toArray());

            $cutting = DB::table('daily_productions')
            ->whereIn('po_id',$po_ids)
            ->where('mr_operation_type_id',1)
            ->where('status','Out')
            ->selectRaw("po_id,SUM(prod_qty) as cut_qty")
            ->groupBy('po_id')
            ->pluck('cut_qty','po_id')
            ->toArray();
            $gsl_cutting = DB::table('mbm_os.os_daily_productions')
            ->whereIn('po_id',$po_ids)
            ->selectRaw("po_id,SUM(cutting_qty) as cut_qty")
            ->groupBy('po_id')
            ->pluck('cut_qty','po_id')
            ->toArray();
            $sewing = DB::table('daily_productions')
            ->whereIn('po_id',$po_ids)
            ->where('mr_operation_type_id',2)
            ->where('status','Out')
            ->selectRaw("po_id,SUM(prod_qty) as sewing_qty")
            ->groupBy('po_id')
            ->pluck('sewing_qty','po_id')
            ->toArray();
            $gsl_sewing = DB::table('mbm_os.os_daily_productions')
            ->whereIn('po_id',$po_ids)
            ->selectRaw("po_id,SUM(sewing_qty) as sewing_qty")
            ->groupBy('po_id')
            ->pluck('sewing_qty','po_id')
            ->toArray();
            $reinstone_exist = false;
            $po_data =  $po_data->map(function($q,$po_id) use ($date_wise_challan_data,$cutting,$gsl_cutting,$sewing,$gsl_sewing,$with_wip_zero,&$reinstone_exist){
                $c = $date_wise_challan_data[$po_id] ?? (object)[];
                $q->cutting_qty = ($cutting[$po_id] ?? 0)+($gsl_cutting[$po_id]??0);
                $q->sewing_qty = ($sewing[$po_id] ?? 0)+($gsl_sewing[$po_id]??0);

                $q->today_rcv = $c->today_rcv ?? 0;
                $q->today_send = $c->today_send ?? 0;
                $q->today_stone_rcv = $c->today_stone_rcv ?? 0;
                $q->today_stone_send = $c->today_stone_send ?? 0;
                $q->prev_send = max(0,$q->wash_send_qty - ($c->today_send ?? 0));
                $q->prev_rcv = max(0,$q->wash_receive_qty - ($c->today_rcv ?? 0));
                $q->prev_stone_send = max(0,$q->reinstone_send_qty - ($c->today_stone_send ?? 0));
                $q->prev_stone_rcv = max(0,$q->reinstone_receive_qty - ($c->today_stone_rcv ?? 0));
                if($q->today_stone_rcv > 0 || $q->today_stone_send || $q->stone_wip > 0)
                {
                    $reinstone_exist = true;
                }
       
                if($q->today_rcv > 0 || $q->today_send > 0 || $q->today_stone_rcv > 0 || $q->today_stone_send > 0)
                {
                    return $q;
                }elseif ($q->wash_report_status == 1 && ($q->wash_wip > 0 || $q->stone_wip > 0)) {
                    return $q;
                }elseif ($with_wip_zero == 'true' && $q->wash_wip == 0 && $q->stone_wip == 0) {
                    return $q;
                }
                return null;
            })->filter()->values();
            $data['po_list'] = $po_data;
            $data['unit_id'] = $unit_id;
            $data['reinstone_exist'] = $reinstone_exist;
            $data['report_date'] = date('d-F-Y',strtotime($request->production_date));
            $data['generated_at'] = date('l F d, Y h:i A');
            $data['generated_by'] = ucwords(strtolower(auth()->user()->name));
        } catch (\Throwable $th) {
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    public function washPOClosed(Request $request)
    {
        $data['status'] = 'error';
        try {
            $updated = PurchaseOrder::whereIn('po_id',$request->po_ids)->update(['wash_report_status'=>2]);
            if($updated)
            {
                $data['status'] = 'success';
                $data['message'] = 'Successfully closed';
            }else{
                $data['message']='Failed to update';
            }
        } catch (\Throwable $th) {
            $data['message']=$th->getMessage();
        }
        return response()->json($data);
    }

}
