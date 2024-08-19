<?php
namespace App\Http\Controllers\ProductionTracking;

use App\Models\Hr\Unit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Exports\DailyProduction\WashReceivedDeliveredReportExcel;
use App\Models\Merch\PurchaseOrder;
use App\Models\Production\SubContractFactory;
use Excel;

class DailyWashSendReceiveReportController extends Controller
{
    public function index()
    {
        // header("Content-Type: application/xls");
        // header("Content-Disposition: attachment; filename=po-wise-wash-balance-report.xls");
        // header("Pragma: no-cache");
        // header("Expires: 0");
        // $colors = material_color_by_id();

        // $washProductionOutData = DB::table('daily_productions as p')
        //             ->join('mr_order_entry as o','p.order_id', 'o.order_id')
        //             ->join('mr_style as s','p.stl_id', 's.stl_id')
        //             ->join('mr_purchase_order as po','p.po_id', 'po.po_id')
        //             ->join('mr_buyer as b','o.mr_buyer_b_id', 'b.b_id')
        //             ->select('b.b_id','b.b_shortname as buyer','s.stl_no','p.stl_id','o.order_code','p.order_id','p.po_id',
        //             'po.po_no','p.hr_unit_id','p.clr_id','p.clr_qty',DB::raw("SUM(p.prod_qty) as prod_qty"),DB::raw("SUM(p.rewash_qty) as rewash_qty"),
        //             DB::raw("CONCAT_WS('-',p.stl_id,p.order_id,p.po_id,p.clr_id) as group_key"))
        //             ->where('p.prod_unit_id', 2)
        //             ->where('p.status', 'Out')
        //             ->where('p.mr_operation_type_id', 9)
        //             ->orderBy('b.b_id','asc')
        //             ->groupBy('group_key')
        //             ->get()->keyBy('group_key');

        // $washProductionInData = collect(DB::table('daily_productions as p')
        // ->join('mr_order_entry as o','p.order_id', 'o.order_id')
        // ->join('mr_style as s','p.stl_id', 's.stl_id')
        // ->join('mr_purchase_order as po','p.po_id', 'po.po_id')
        // ->join('mr_buyer as b','o.mr_buyer_b_id', 'b.b_id')
        // ->select('b.b_id','b.b_shortname as buyer','s.stl_no','p.stl_id','o.order_code','p.order_id','p.po_id',
        // 'po.po_no','p.hr_unit_id','p.clr_id','p.clr_qty',DB::raw("SUM(p.prod_qty) as prod_qty"),DB::raw("SUM(p.rewash_qty) as rewash_qty"),
        // DB::raw("CONCAT_WS('-',p.stl_id,p.order_id,p.po_id,p.clr_id) as group_key"))
        // ->where('p.prod_unit_id', 2)
        // ->where('p.status', 'In')
        // ->where('p.mr_operation_type_id', 9)
        // ->orderBy('b.b_id','asc')
        // ->groupBy('group_key')
        //             ->get())->map(function($q) use ($colors,$washProductionOutData){

        //                 $clr_name = isset($colors[$q->clr_id]) ? ($q->b_id == 68 ? $colors[$q->clr_id]->clr_name.(!empty($colors[$q->clr_id]->clr_addt_name) ? ' | '.$colors[$q->clr_id]->clr_addt_name : '') : $colors[$q->clr_id]->clr_name) : null;

        //                 $po = (Object)[];
        //                 $po->buyer = $q->buyer;
        //                 $po->stl_no = $q->stl_no;
        //                 $po->order_code = $q->order_code;
        //                 $po->po_no = $q->po_no;
        //                 $po->clr_name = $clr_name;
        //                 $po->po_qty = $q->clr_qty;
        //                 $po->in_qty = $q->prod_qty - $q->rewash_qty;
        //                 $po->out_qty = isset($washProductionOutData[$q->group_key]) ? ($washProductionOutData[$q->group_key]->prod_qty - $washProductionOutData[$q->group_key]->rewash_qty) : 0;
        //                 $po->balance = $po->in_qty - $po->out_qty;
        //                 return $po;
        //             });
        // $table = '<table border="1">
        // <thead>
        // <tr>
        // <th>Buyer</th>
        // <th>Style</th>
        // <th>Order Code</th>
        // <th>PO No</th>
        // <th>Color</th>
        // <th>Color Qty</th>
        // <th>Wash In Qty</th>
        // <th>Wash Out Qty</th>
        // <th>Wash Balance Qty</th>
        // </tr>
        // </thead>
        // <tbody>';
        // foreach ($washProductionInData as $key => $value) {
        //     $table .= '<tr><td>'.$value->buyer.'</td>
        //     <td>'.$value->stl_no.'</td>
        //     <td>'.$value->order_code.'</td>
        //     <td style="mso-number-format:\'@\';">'.$value->po_no.'</td>
        //     <td>'.$value->clr_name.'</td>
        //     <td>'.$value->po_qty.'</td>
        //     <td>'.$value->in_qty.'</td>
        //     <td>'.$value->out_qty.'</td>
        //     <td>'.$value->balance.'</td></tr>';
        // }
        // $table .= '</tbody>
        // </table>';
        // return $table;
        // // exit;
        // ///////
        $data['units'] = Unit::select('hr_unit_id','hr_unit_name','hr_unit_short_name')->whereIn('hr_unit_id',[1,2,3,8,17])->get();
        $data['buyers'] = DB::table('mr_buyer')->select('b_id','b_shortname')->get();
        $data['current_date'] = date('Y-m-d',strtotime('-1 day'));
        return view('production_tracking.report.daily-wash-send-received',compact('data'));
    }

    public function reportData(Request $request)
    {
        $data['status'] = 'error';
        try {
            // dd($request->all());

            $units = Unit::select('hr_unit_short_name','hr_unit_id','hr_unit_name')->get()->keyBy('hr_unit_id');
            $production_date = $request->production_date;
            $production_current_date =  date('Y-m-d',strtotime($request->production_date.' +1 day'));
            $start_date = date('Y-m-01',strtotime($production_date.' -1 month'));
            $end_date = date('Y-m-t',strtotime($production_date));

            if($request->type == 1)
            {
                $washMonthlyProductionData = DB::table('daily_productions as p')
                    ->join('mr_order_entry as o','p.order_id', 'o.order_id')
                    ->join('mr_buyer as b','o.mr_buyer_b_id', 'b.b_id')
                    ->select('b.b_id','b.b_shortname as buyer','p.e_stl_no as stl_no','p.stl_id','p.e_order_code as order_code','p.order_id','p.po_id',
                    'p.e_po_no as po_no','p.hr_unit_id',
                    DB::raw("CONCAT_WS('-',p.stl_id,p.order_id,p.po_id,p.clr_id) as group_key"))
                    ->when($request->unit_id, function($q) use ($request){
                        $q->where('p.prod_unit_id', $request->unit_id);
                    })
                    ->when($request->factory_id, function($q) use ($request){
                        $q->where('p.wash_send_unit_id', $request->factory_id);
                    })
                    ->when($request->buyer_id, function($q) use ($request){
                        $q->where('o.mr_buyer_b_id',$request->buyer_id);
                    })
                    ->when($request->stl_id, function($q) use ($request){
                        $q->where('p.stl_id',$request->stl_id);
                    })
                    ->when($request->order_id, function($q) use ($request){
                        $q->where('p.order_id',$request->order_id);
                    })
                    ->when($request->po_no, function($q) use ($request){
                        $q->whereIn('p.e_po_no',preg_split("/,|:| |;/", $request->po_no));
                    })
                    ->where('p.mr_operation_type_id', 9)
                    ->orderBy('b.b_id','asc')
                    ->groupBy('group_key')
                    ->get();

                $poIds = collect($washMonthlyProductionData)->pluck('po_id')->unique()->all();
                $styleIds = collect($washMonthlyProductionData)->pluck('stl_id')->unique()->all();
                $styles = DB::table('mr_style as s')
                ->join('mr_product_type as pt','s.prd_type_id','pt.prd_type_id')
                ->whereIn('s.stl_id',$styleIds)
                ->pluck('pt.prd_type_name','s.stl_id')
                ->toArray();
                $washCategories = collect(DB::table('mr_stl_wash_type as swt')
                    ->select('wt.wash_name', 'wc.category_name', 'swt.mr_style_stl_id')
                    ->join('mr_wash_type as wt', 'swt.mr_wash_type_id', '=', 'wt.id')
                    ->join('mr_wash_category as wc', 'wt.mr_wash_category_id', '=', 'wc.id')
                    ->whereIn('swt.mr_style_stl_id',$styleIds)
                    ->get())
                ->groupBy('mr_style_stl_id')
                ->all();

                $purchaseOrders = DB::table('mr_purchase_order as p')
                ->join('mr_material_color as mc','p.clr_id', 'mc.clr_id')
                ->join('mr_country as c','p.po_delivery_country', 'c.cnt_id')
                ->whereIn('p.po_id',$poIds)
                ->select('p.po_id','p.po_ex_fty','p.po_qty','mc.clr_name','mc.clr_code','mc.clr_addt_name','c.cnt_name','p.wash_report_status')
                ->get()->keyBy('po_id');
                $washAllProductionData = DB::table('daily_productions as d')
                    ->select('d.stl_id', 'd.order_id', 'd.po_id', 'd.clr_id', 'd.prod_qty','d.rewash_qty','d.status','d.prod_date',
                    DB::raw("CONCAT_WS('-', d.stl_id, d.order_id, d.po_id, d.clr_id) as grp_key"))
                    ->where([['d.prod_unit_id', $request->unit_id],['d.mr_operation_type_id', 9]])
                    ->whereIn('d.po_id',$poIds)
                    ->get()->groupBy('grp_key');
                $washBalanceData = DB::table('mbm_production.wash_balance_childs as wbc')
                ->join('mbm_production.wash_balances as wb','wbc.wash_balance_id','wb.id')
                ->join('mr_purchase_order as po','wbc.po_id','po.po_id')
                ->join('mr_order_entry as o','po.mr_order_entry_order_id','o.order_id')
                ->join('mr_style as s','o.mr_style_stl_id','s.stl_id')
                ->selectRaw("wb.factory_unit_id,wbc.send_qty,wbc.rcvd_qty,wb.date,CONCAT_WS('-', s.stl_id, o.order_id, wbc.po_id, po.clr_id) as grp_key")
                ->where('wb.wash_unit_id', $request->unit_id)
                ->whereIn('wbc.po_id',$poIds)
                ->get()->groupBy('grp_key');

                $reportData = collect($washMonthlyProductionData)->map(function($q) use ($styles,$purchaseOrders,$production_date,$washBalanceData,$washAllProductionData,$units,$washCategories){
                    // $clr = isset($purchaseOrders[$q->po_id]) ? $purchaseOrders[$q->po_id]->clr_name.($purchaseOrders[$q->po_id]->clr_code ? ' | '.$purchaseOrders[$q->po_id]->clr_code : '').($purchaseOrders[$q->po_id]->clr_addt_name ? ' | '.$purchaseOrders[$q->po_id]->clr_addt_name : '') : '';
                    $q->clr_name        = $purchaseOrders[$q->po_id]->clr_name ?? null;
                    $q->factory         = $units[$q->hr_unit_id]->hr_unit_short_name ?? null;
                    $q->cnt_name        = $purchaseOrders[$q->po_id]->cnt_name ?? null;
                    $q->po_qty          = $purchaseOrders[$q->po_id]->po_qty ?? null;
                    $q->shipment_date   = $purchaseOrders[$q->po_id]->po_ex_fty ?? null;
                    $q->status          = $purchaseOrders[$q->po_id]->wash_report_status ?? null;
                    $q->item            = $styles[$q->stl_id] ?? null;

                    $q->act_rcvd_qty = null;
                    $q->rcvd_qty = null;
                    $q->act_send_qty = null;
                    $q->send_qty = null;
                    $q->update_status = false;

                    $prev_rcvd          = collect($washAllProductionData[$q->group_key])->where('status','In')->where('prod_date','<',$production_date)->sum('prod_qty') ?? 0;
                    $prev_rewash_rcvd   = collect($washAllProductionData[$q->group_key])->where('status','In')->where('prod_date','<',$production_date)->sum('rewash_qty') ?? 0;
                    $prev_balance_rcvd   = isset($washBalanceData[$q->group_key]) ? (collect($washBalanceData[$q->group_key])->where('date','<',$production_date)->sum('rcvd_qty') ?? 0) : 0;

                    $prod_date_rcvd          = collect($washAllProductionData[$q->group_key])->where('status','In')->where('prod_date',$production_date)->sum('prod_qty') ?? 0;
                    $prod_date_rewash_rcvd   = collect($washAllProductionData[$q->group_key])->where('status','In')->where('prod_date',$production_date)->sum('rewash_qty') ?? 0;
                    $prod_date_balance_rcvd   = isset($washBalanceData[$q->group_key]) ? (collect($washBalanceData[$q->group_key])->where('date',$production_date)->sum('rcvd_qty') ?? 0) : 0;

                    $prev_dlvrd          = collect($washAllProductionData[$q->group_key])->where('status','Out')->where('prod_date','<',$production_date)->sum('prod_qty') ?? 0;
                    $prev_rewash_dlvrd   = collect($washAllProductionData[$q->group_key])->where('status','Out')->where('prod_date','<',$production_date)->sum('rewash_qty') ?? 0;
                    $prev_balance_dlvrd   = isset($washBalanceData[$q->group_key]) ? (collect($washBalanceData[$q->group_key])->where('date','<',$production_date)->sum('send_qty') ?? 0) : 0;

                    $prod_date_dlvrd          = collect($washAllProductionData[$q->group_key])->where('status','Out')->where('prod_date',$production_date)->sum('prod_qty') ?? 0;
                    $prod_date_rewash_dlvrd   = collect($washAllProductionData[$q->group_key])->where('status','Out')->where('prod_date',$production_date)->sum('rewash_qty') ?? 0;
                    $prod_date_balance_dlvrd   = isset($washBalanceData[$q->group_key]) ? (collect($washBalanceData[$q->group_key])->where('date',$production_date)->sum('send_qty') ?? 0) : 0;



                    // $production_current_date_dlvrd          = collect($washAllProductionData[$q->group_key])->where('status','Out')->where('prod_date',$production_current_date)->sum('prod_qty') ?? 0;
                    // $production_current_date_rewash_dlvrd   = collect($washAllProductionData[$q->group_key])->where('status','Out')->where('prod_date',$production_current_date)->sum('rewash_qty') ?? 0;

                    $q->prev_rcvd_qty = ($prev_rcvd - $prev_rewash_rcvd) + $prev_balance_rcvd;
                    $q->prod_date_rcvd_qty = ($prod_date_rcvd - $prod_date_rewash_rcvd) + $prod_date_balance_rcvd;
                    $q->total_rcvd_qty = $q->prev_rcvd_qty + $q->prod_date_rcvd_qty;

                    $q->prev_dlvrd_qty = ($prev_dlvrd - $prev_rewash_dlvrd) + $prev_balance_dlvrd;
                    $q->prod_date_dlvrd_qty = ($prod_date_dlvrd - $prod_date_rewash_dlvrd) + $prod_date_balance_dlvrd;
                    // $q->production_current_date_dlvrd_qty = ($production_current_date_dlvrd ?? 0) - ($production_current_date_rewash_dlvrd ?? 0);
                    $q->total_dlvrd_qty = $q->prev_dlvrd_qty + $q->prod_date_dlvrd_qty;

                    $q->balance_qty = $q->total_rcvd_qty - $q->total_dlvrd_qty;
                    $q->wash_type = isset($washCategories[$q->stl_id]) ? implode(', ',collect($washCategories[$q->stl_id])->pluck('category_name')->unique()->all()) : null;

                    if($q->status == 1 && $q->balance_qty >= 0)
                    {
                        return $q;
                    }

                    return null;

                })->filter()->values()->groupBy('buyer')->map(function($style){
                    return $style->sortBy('shipment_date')->values();
                });

            }else{
                $factories = SubContractFactory::pluck('name','id')->toArray();
                $reportData = collect(DB::table('mbm_production.sub_contract_wash_po as scwp')
                ->join('mbm_production.sub_contract_washes as scw','scwp.sub_contract_wash_id','scw.id')
                ->selectRaw("scw.scf_id,scw.date,scw.type,scwp.buyer,scwp.style,scwp.color,scwp.item,scwp.wash_category,scwp.qty,
                CONCAT_WS('-', LOWER(scwp.buyer), LOWER(scwp.style), LOWER(scwp.color)) as grp_key")
                ->where('scw.wash_unit_id', $request->unit_id)
                ->where('scw.date','<=',$production_date)
                ->get())
                ->groupBy('grp_key')->map(function($q) use ($factories,$production_date){
                    $data = $q->first();
                    $data->factory = $factories[$data->scf_id] ?? null;
                    $data->prev_rcvd_qty = collect($q)->where('type',2)->where('date','<',$production_date)->sum('qty') ?? 0;
                    $data->prod_date_rcvd_qty = collect($q)->where('type',2)->where('date',$production_date)->sum('qty') ?? 0;
                    $data->total_rcvd_qty =  $data->prev_rcvd_qty + $data->prod_date_rcvd_qty;
                    $data->prev_dlvrd_qty = collect($q)->where('type',1)->where('date','<',$production_date)->sum('qty') ?? 0;
                    $data->prod_date_dlvrd_qty = collect($q)->where('type',1)->where('date',$production_date)->sum('qty') ?? 0;
                    $data->total_dlvrd_qty =  $data->prev_dlvrd_qty + $data->prod_date_dlvrd_qty;
                    $data->balance_qty = $data->total_rcvd_qty - $data->total_dlvrd_qty;
                    $data->po_qty = 0;
                    return $data;
                })->groupBy('buyer');
            }
            $data['value'] = [];
            if(count($reportData) > 0)
            {
                $data['status'] = 'success';
                $data['value'] = $reportData;
                $data['po_qty'] = $reportData->flatten(1)->sum('po_qty');
                $data['prev_rcvd_qty'] = $reportData->flatten(1)->sum('prev_rcvd_qty');
                $data['prod_date_rcvd_qty'] = $reportData->flatten(1)->sum('prod_date_rcvd_qty');
                $data['total_rcvd_qty'] = $reportData->flatten(1)->sum('total_rcvd_qty');
                $data['prev_dlvrd_qty'] = $reportData->flatten(1)->sum('prev_dlvrd_qty');
                $data['prod_date_dlvrd_qty'] = $reportData->flatten(1)->sum('prod_date_dlvrd_qty');
                $data['total_dlvrd_qty'] = $reportData->flatten(1)->sum('total_dlvrd_qty');
                $data['balance_qty'] = $reportData->flatten(1)->sum('balance_qty');
                if(isset($request->excel) && $request->excel == 'download')
                {
                    $data['type'] = $request->type;
                    $data['date'] = $production_date;
                    $data['unit'] = $units[$request->unit_id]->hr_unit_name ?? null;
                    $data['unit_id'] = $request->unit_id;
                    $filename = ($request->type == 1 ? 'Wash-Daily-In-House-Received-Delivery-' : 'Wash-Sub-Contract-Daily-Received-Delivery-').date('d_m_y',strtotime($production_date));
                    $filename .= '.xlsx';
                    return Excel::download(new WashReceivedDeliveredReportExcel($data, 'report_builder'), $filename);
                }

            }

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
