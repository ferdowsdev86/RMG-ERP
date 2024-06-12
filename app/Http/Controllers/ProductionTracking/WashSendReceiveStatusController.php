<?php

namespace App\Http\Controllers\ProductionTracking;

use Carbon\Carbon;
use App\Models\Merch\Buyer;
use Illuminate\Http\Request;
use App\Models\Merch\Operation;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\DailyProduction\WashSendReceiveReportExcel;

class WashSendReceiveStatusController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response|\Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function index()
    {
        try {
            $data = [
                'units' => collect(unit_by_id())->whereIn('hr_unit_id', auth()->user()->unit_permissions())->sortByDesc('hr_unit_name')->values(),
                'operation_types' => Operation::query()->select('opr_id', 'opr_name')->get(),
                'status' => ['in'=>'In', 'out'=>'Out'],
                'current_date' => date('Y-m-d', strtotime('-1 day')),
                'floors' => collect(floor_by_id())->pluck('hr_floor_name', 'hr_floor_id'),
                   ];

            $data['html'] = '<div></div>';

          return view('production.wash-send-receive-report.index', compact('data'));
        } catch (\Exception $exception) {

            toastr()->error($exception->getMessage());
            return redirect()->back();
        }

    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $data['type'] = 'error';
        try {
            $unit = $request->unit_id;
            $productionDate = $request->production_date;
            $floor = $request->floor_id;

           $unitName = DB::table('hr_unit')
            ->where('hr_unit_id',$request->unit_id)
            ->first()->hr_unit_name;


            if($request->floor_id==null){
                $floorName = 'ALL FlOORS';
            }
            else{
                $floorName = DB::table('hr_floor')
                ->where('hr_floor_id',$request->floor_id)
                ->first()->hr_floor_name;
            }
// dd($request->all());
            $headerData =  ['unit_name'=>$unitName, 'production_date'=>date("d-M-y", strtotime($request->production_date)),'floor_name'=>$floorName];
            // $purchase_orders = DB::table('mr_purchase_order as po')
            // ->leftJoin('mr_country as c','po.po_delivery_country', 'c.cnt_id')
            // ->where('po_ex_fty','>=',date('Y-m-d',strtotime($request->production_date. ' -7 days')))
            // ->select('po.po_id','po.po_ex_fty','po.po_no','po.po_qty','c.cnt_name')
            // ->when(isset($request->po_ids) && count($request->po_ids) > 0,function($q) use ($request){
            //     $q->whereIn('po.po_id',$request->po_ids);
            // })
            // ->get()->keyBy('po_id');
            // $po_ids = collect($purchase_orders)->pluck('po_id')->all();
            $operations = DB::table('mr_operation')->pluck('opr_name','opr_id');
            $dailyProductionReport = DB::table('daily_productions as p')
                                        ->leftJoin('pt_sewing_daily_line_targets as pt','p.pt_daily_line_target_id', 'pt.id')
                                        // ->leftJoin('hr_unit as u','p.prod_unit_id', 'u.hr_unit_id')
                                        // ->leftJoin('hr_line as l','pt.hr_line_id', 'l.hr_line_id')
                                        // ->leftJoin('hr_floor as f','pt.hr_floor_id', 'f.hr_floor_id')
                                        // ->leftJoin('mr_operation as op','p.mr_operation_type_id', 'op.opr_id')
                                        ->leftJoin('mr_style as s','p.stl_id', 's.stl_id')
                                        ->leftJoin('mr_order_entry as oe','p.order_id', 'oe.order_id')
                                        ->leftJoin('mr_purchase_order as po','p.po_id', 'po.po_id')
                                        ->leftJoin('mr_material_color as mc','p.clr_id', 'mc.clr_id')
                                        ->leftJoin('mr_buyer as b','oe.mr_buyer_b_id', 'b.b_id')
                                        ->leftJoin('mr_country as c','po.po_delivery_country', 'c.cnt_id')
                                        ->select('p.*','b.b_shortname','oe.mr_buyer_b_id','s.stl_no','oe.order_code','mc.clr_name',
                                        // 'op.opr_name',
                                        'po.po_no','po.po_ex_fty','po.po_qty','c.cnt_name',
                                        'oe.order_qty','s.stl_garment_description',DB::raw("CONCAT_WS('-',p.stl_id,p.order_id,p.po_id,p.clr_id,p.clr_qty) as group_key"))
                                        ->when($request->unit_id, function($q) use ($request){
                                            $q->where('p.prod_unit_id', $request->unit_id);
                                        })
                                        ->when($request->production_date, function($q) use ($request){
                                            $q->where('pt.production_date', $request->production_date);
                                        })
                                        ->when($request->floor_id, function($q) use ($request){
                                            $q->where('pt.hr_floor_id', $request->floor_id);
                                        })
                                        ->when($request->buyer_id, function($q) use ($request){
                                            $q->where('oe.mr_buyer_b_id',$request->buyer_id);
                                        })
                                        ->when($request->stl_id, function($q) use ($request){
                                            $q->where('p.stl_id',$request->stl_id);
                                        })
                                        ->when($request->order_id, function($q) use ($request){
                                            $q->where('p.order_id',$request->order_id);
                                        })
                                        ->when($request->po_no, function($q) use ($request){
                                            $q->where('po.po_no','LIKE',"%{$request->po_no}%");
                                        })
                                        ->when($request->from_delivery_date && $request->to_delivery_date, function($q) use ($request){
                                            $q->where('po.po_ex_fty',[$request->from_delivery_date,$request->to_delivery_date]);
                                        })
                                        // ->whereIn('p.po_id',$po_ids)
                                        ->where('pt.opr_id', 9)
                                        // ->where('po.po_ex_fty','>=',date('Y-m-d',strtotime($request->production_date.' -7 days')))
                                        ->groupBy('group_key');

            $dailyProductionAllData = DB::table('daily_productions as d')
                                        ->select("d.*", DB::raw("CONCAT_WS('-', d.stl_id, d.order_id, d.po_id, d.clr_id) as grp_key"))
                                        ->where('prod_unit_id', $request->unit_id)
                                        // ->whereIn('d.po_id',$po_ids)
                                        ->get();

            $dailyProductionGrp = $dailyProductionAllData->groupBy('grp_key')->toArray();

            unset($dailyProductionAllData);
            $dailyProductionReport = $dailyProductionReport->get();
            $getPacking = DB::table('mbm_production.pr_challan_child as pc')
            ->join('mbm_production.pr_challan_master as pm','pc.pr_challan_master_id','pm.id')
            ->where([['pm.unit_id', $request->unit_id],['pm.challan_type',0]])
            ->whereIn('pc.po_id',collect($dailyProductionReport)->pluck('po_id')->all())
            ->selectRaw("pc.po_id,SUM(pc.shift_qty) as ship_qty")
            ->groupBy('pc.po_id')
            ->get()
            ->pluck('ship_qty', 'po_id');

            $dailyProductionReportData = $dailyProductionReport->map(function ($dailyProduction) use ($productionDate, $dailyProductionGrp,$operations,$getPacking) {

                $dailyProductionQtyWash = collect($dailyProductionGrp[$dailyProduction->stl_id.'-'.$dailyProduction->order_id.'-'.$dailyProduction->po_id.'-'.$dailyProduction->clr_id]);

                $dailyProduction->cutQty = $dailyProductionQtyWash->where('mr_operation_type_id',1)->where('status','Out')->where('prod_date', '<=', $productionDate)->sum('prod_qty') ?? 0;

                if(intval($dailyProduction->clr_qty) >= intval($dailyProduction->cutQty)) {
                    $dailyProduction->cutQtyPercentage = 0;
                } else {
                    $dailyProduction->cutQtyPercentage = number_format((((intval($dailyProduction->cutQty)-intval($dailyProduction->clr_qty))/intval($dailyProduction->clr_qty))*100), 2, '.', '');
                }

                $dailyProduction->sendPrevDay = $dailyProductionQtyWash->where('mr_operation_type_id',9)->where('status','In')->where('prod_date','<',$productionDate)->sortDesc()->first()->prod_qty ?? 0;
                $dailyProduction->sendDay = $dailyProductionQtyWash->where('prod_date',$productionDate)->where('mr_operation_type_id',9)->where('status','In')->where('prod_date','=',$productionDate)->first()->prod_qty ?? 0;
                $dailyProduction->sendDayTotal = $dailyProductionQtyWash->where('mr_operation_type_id',9)->where('status','In')->where('prod_date', '<=', $productionDate)->sum('prod_qty') ?? 0;
                $dailyProduction->resendDayTotal = $dailyProductionQtyWash->where('mr_operation_type_id',9)->where('status','In')->where('prod_date', '<=', $productionDate)->sum('rewash_qty') ?? 0;

                $dailyProduction->receivePrevDay = $dailyProductionQtyWash->where('mr_operation_type_id',9)->where('status','Out')->where('prod_date','<',$productionDate)->sortDesc()->first()->prod_qty ?? 0;
                $dailyProduction->receiveDay = $dailyProductionQtyWash->where('prod_date',$productionDate)->where('mr_operation_type_id',9)->where('status','Out')->where('prod_date','=',$productionDate)->first()->prod_qty ?? 0;
                $dailyProduction->receiveDayTotal = $dailyProductionQtyWash->where('mr_operation_type_id',9)->where('status','Out')->where('prod_date', '<=', $productionDate)->sum('prod_qty') ?? 0;

                $dailyProduction->washSendBalance = (int) $dailyProduction->cutQty - ((int) $dailyProduction->sendDayTotal - (int) $dailyProduction->resendDayTotal);
                $dailyProduction->washReceiveBalance = (int) $dailyProduction->sendDayTotal - (int) $dailyProduction->receiveDayTotal;
                $dailyProduction->opr_name = isset($operations[$dailyProduction->mr_operation_type_id]) ? $operations[$dailyProduction->mr_operation_type_id] : null;
                // $dailyProduction->po_no = isset($purchase_orders[$dailyProduction->po_id]) ? $purchase_orders[$dailyProduction->po_id]->po_no : null;
                // $dailyProduction->po_ex_fty = isset($purchase_orders[$dailyProduction->po_id]) ? $purchase_orders[$dailyProduction->po_id]->po_ex_fty : null;
                // $dailyProduction->po_qty = isset($purchase_orders[$dailyProduction->po_id]) ? $purchase_orders[$dailyProduction->po_id]->po_qty : null;
                // $dailyProduction->cnt_name = isset($purchase_orders[$dailyProduction->po_id]) ? $purchase_orders[$dailyProduction->po_id]->cnt_name : null;
                $dailyProduction->shipped_qty = isset($getPacking[$dailyProduction->po_id]) ? $getPacking[$dailyProduction->po_id] : 0;
                // if($dailyProduction->shipped_qty > 0)
                // {
                //     return (($dailyProduction->shipped_qty/$dailyProduction->clr_qty) * 100) < 98 ? $dailyProduction : null;
                // }else{
                    return $dailyProduction;
                // }
                // return $dailyProduction;
            })->filter()->values()
                ->groupBy('b_shortname')
                ->map(function ($style) {
                    return $style->groupBy('stl_no')
                        ->map(function ($order) {
                            return $order->groupBy('order_code')
                                ->map(function ($po) {
                                    return $po->groupBy('group_key')
                                        ->map(function ($type) {
                                            return $type->groupBy('clr_name')
                                                ->map(function ($type) {
                                                    return $type->groupBy('opr_name');
                                                });
                                        });
                                });
                        });
                });

            unset($dailyProductionReport);

            $byQr = DB::table('production_output_actions as pa')
                        ->select('dp.po_id', DB::raw("count(`pa`.`id`) as total"))
                        ->join('daily_productions as dp', 'dp.id', 'pa.daily_production_id')
                        // ->join('pt_sewing_daily_line_targets as pt', 'pt.id', 'dp.pt_daily_line_target_id')
                        ->join('hr_line as l', 'l.hr_line_id', 'pa.hr_line_id')
                        ->where('l.opr_id', 3)
                        ->where('dp.prod_unit_id', $request->unit_id)
                        ->where('dp.status', 'Out')
                        ->where('pa.production_date', $request->production_date)->groupBy('po_id')->get()->keyBy('po_id')->toArray();


            $washSendReceiveContentView = view('production.report.wash-send-receive-report', compact('dailyProductionReportData','headerData', 'byQr'))->render();

            $data['value'] = $washSendReceiveContentView;
            $data['type'] = 'success';
        } catch (\Throwable $th) {
            $data['message'] = $th->getMessage();
        }

        return response()->json($data);
    }

    /**
     * Export on Excel
     *
     * @param Request $request
     * @return mixed
     */
    public function excelReport(Request $request) {

        $data['type'] = 'error';
        try {

            $unit = $request->unit_id;
            $productionDate = $request->production_date;
            $floor = $request->floor_id;

           $unitName = DB::table('hr_unit')
            ->where('hr_unit_id',$request->unit_id)
            ->first()->hr_unit_name;


            if($request->floor_id==null){
                $floorName = 'ALL FlOORS';
            }
            else{
                $floorName = DB::table('hr_floor')
                ->where('hr_floor_id',$request->floor_id)
                ->first()->hr_floor_name;
            }

            $headerData =  ['unit_name'=>$unitName, 'production_date'=>date("d-M-y", strtotime($request->production_date)),'floor_name'=>$floorName];
            // $purchase_orders = DB::table('mr_purchase_order as po')
            // ->leftJoin('mr_country as c','po.po_delivery_country', 'c.cnt_id')
            // ->where('po_ex_fty','>=',date('Y-m-d',strtotime($request->production_date. ' -7 days')))
            // ->select('po.po_id','po.po_ex_fty','po.po_no','po.po_qty','c.cnt_name')
            // ->when(isset($request->po_ids) && count($request->po_ids) > 0,function($q) use ($request){
            //     $q->whereIn('po.po_id',$request->po_ids);
            // })
            // ->get()->keyBy('po_id');
            // $po_ids = collect($purchase_orders)->pluck('po_id')->all();
            $operations = DB::table('mr_operation')->pluck('opr_name','opr_id');
            $dailyProductionReport = DB::table('daily_productions as p')
                                        ->leftJoin('pt_sewing_daily_line_targets as pt','p.pt_daily_line_target_id', 'pt.id')
                                        // ->leftJoin('hr_unit as u','p.prod_unit_id', 'u.hr_unit_id')
                                        // ->leftJoin('hr_line as l','pt.hr_line_id', 'l.hr_line_id')
                                        // ->leftJoin('hr_floor as f','pt.hr_floor_id', 'f.hr_floor_id')
                                        // ->leftJoin('mr_operation as op','p.mr_operation_type_id', 'op.opr_id')
                                        ->leftJoin('mr_style as s','p.stl_id', 's.stl_id')
                                        ->leftJoin('mr_order_entry as oe','p.order_id', 'oe.order_id')
                                        ->leftJoin('mr_purchase_order as po','p.po_id', 'po.po_id')
                                        ->leftJoin('mr_material_color as mc','p.clr_id', 'mc.clr_id')
                                        ->leftJoin('mr_buyer as b','oe.mr_buyer_b_id', 'b.b_id')
                                        ->leftJoin('mr_country as c','po.po_delivery_country', 'c.cnt_id')
                                        ->select('p.*','b.b_shortname','oe.mr_buyer_b_id','s.stl_no','oe.order_code','mc.clr_name',
                                        // 'op.opr_name',
                                        'po.po_no','po.po_ex_fty','po.po_qty','c.cnt_name',
                                        'oe.order_qty','s.stl_garment_description',DB::raw("CONCAT_WS('-',p.stl_id,p.order_id,p.po_id,p.clr_id,p.clr_qty) as group_key"))
                                        ->when($request->unit_id, function($q) use ($request){
                                            $q->where('p.prod_unit_id', $request->unit_id);
                                        })
                                        ->when($request->production_date, function($q) use ($request){
                                            $q->where('pt.production_date', $request->production_date);
                                        })
                                        ->when($request->floor_id, function($q) use ($request){
                                            $q->where('pt.hr_floor_id', $request->floor_id);
                                        })
                                        ->when($request->buyer_id, function($q) use ($request){
                                            $q->where('oe.mr_buyer_b_id',$request->buyer_id);
                                        })
                                        ->when($request->stl_id, function($q) use ($request){
                                            $q->where('p.stl_id',$request->stl_id);
                                        })
                                        ->when($request->order_id, function($q) use ($request){
                                            $q->where('p.order_id',$request->order_id);
                                        })
                                        ->when($request->po_no, function($q) use ($request){
                                            $q->where('po.po_no','LIKE',"%{$request->po_no}%");
                                        })
                                        ->when($request->from_delivery_date && $request->to_delivery_date, function($q) use ($request){
                                            $q->where('po.po_ex_fty',[$request->from_delivery_date,$request->to_delivery_date]);
                                        })
                                        // ->whereIn('p.po_id',$po_ids)
                                        ->where('pt.opr_id', 9)
                                        // ->where('po.po_ex_fty','>=',date('Y-m-d',strtotime($request->production_date.' -7 days')))
                                        ->groupBy('group_key');

            $dailyProductionAllData = DB::table('daily_productions as d')
                                        ->select("d.*", DB::raw("CONCAT_WS('-', d.stl_id, d.order_id, d.po_id, d.clr_id) as grp_key"))
                                        ->where('prod_unit_id', $request->unit_id)
                                        // ->whereIn('d.po_id',$po_ids)
                                        ->get();

            $dailyProductionGrp = $dailyProductionAllData->groupBy('grp_key')->toArray();

            unset($dailyProductionAllData);
            $dailyProductionReport = $dailyProductionReport->get();
            $getPacking = DB::table('mbm_production.pr_challan_child as pc')
            ->join('mbm_production.pr_challan_master as pm','pc.pr_challan_master_id','pm.id')
            ->where([['pm.unit_id', $request->unit_id],['pm.challan_type',0]])
            ->whereIn('pc.po_id',collect($dailyProductionReport)->pluck('po_id')->all())
            ->selectRaw("pc.po_id,SUM(pc.shift_qty) as ship_qty")
            ->groupBy('pc.po_id')
            ->get()
            ->pluck('ship_qty', 'po_id');

            $dailyProductionReportData = $dailyProductionReport->map(function ($dailyProduction) use ($productionDate, $dailyProductionGrp,$operations,$getPacking) {

                $dailyProductionQtyWash = collect($dailyProductionGrp[$dailyProduction->stl_id.'-'.$dailyProduction->order_id.'-'.$dailyProduction->po_id.'-'.$dailyProduction->clr_id]);

                $dailyProduction->cutQty = $dailyProductionQtyWash->where('mr_operation_type_id',1)->where('status','Out')->where('prod_date', '<=', $productionDate)->sum('prod_qty') ?? 0;

                if(intval($dailyProduction->clr_qty) >= intval($dailyProduction->cutQty)) {
                    $dailyProduction->cutQtyPercentage = 0;
                } else {
                    $dailyProduction->cutQtyPercentage = number_format((((intval($dailyProduction->cutQty)-intval($dailyProduction->clr_qty))/intval($dailyProduction->clr_qty))*100), 2, '.', '');
                }

                $dailyProduction->sendPrevDay = $dailyProductionQtyWash->where('mr_operation_type_id',9)->where('status','In')->where('prod_date','<',$productionDate)->sortDesc()->first()->prod_qty ?? 0;
                $dailyProduction->sendDay = $dailyProductionQtyWash->where('prod_date',$productionDate)->where('mr_operation_type_id',9)->where('status','In')->where('prod_date','=',$productionDate)->first()->prod_qty ?? 0;
                $dailyProduction->sendDayTotal = $dailyProductionQtyWash->where('mr_operation_type_id',9)->where('status','In')->where('prod_date', '<=', $productionDate)->sum('prod_qty') ?? 0;
                $dailyProduction->resendDayTotal = $dailyProductionQtyWash->where('mr_operation_type_id',9)->where('status','In')->where('prod_date', '<=', $productionDate)->sum('rewash_qty') ?? 0;

                $dailyProduction->receivePrevDay = $dailyProductionQtyWash->where('mr_operation_type_id',9)->where('status','Out')->where('prod_date','<',$productionDate)->sortDesc()->first()->prod_qty ?? 0;
                $dailyProduction->receiveDay = $dailyProductionQtyWash->where('prod_date',$productionDate)->where('mr_operation_type_id',9)->where('status','Out')->where('prod_date','=',$productionDate)->first()->prod_qty ?? 0;
                $dailyProduction->receiveDayTotal = $dailyProductionQtyWash->where('mr_operation_type_id',9)->where('status','Out')->where('prod_date', '<=', $productionDate)->sum('prod_qty') ?? 0;

                $dailyProduction->washSendBalance = (int) $dailyProduction->cutQty - ((int) $dailyProduction->sendDayTotal - (int) $dailyProduction->resendDayTotal);
                $dailyProduction->washReceiveBalance = (int) $dailyProduction->sendDayTotal - (int) $dailyProduction->receiveDayTotal;
                $dailyProduction->opr_name = isset($operations[$dailyProduction->mr_operation_type_id]) ? $operations[$dailyProduction->mr_operation_type_id] : null;
                // $dailyProduction->po_no = isset($purchase_orders[$dailyProduction->po_id]) ? $purchase_orders[$dailyProduction->po_id]->po_no : null;
                // $dailyProduction->po_ex_fty = isset($purchase_orders[$dailyProduction->po_id]) ? $purchase_orders[$dailyProduction->po_id]->po_ex_fty : null;
                // $dailyProduction->po_qty = isset($purchase_orders[$dailyProduction->po_id]) ? $purchase_orders[$dailyProduction->po_id]->po_qty : null;
                // $dailyProduction->cnt_name = isset($purchase_orders[$dailyProduction->po_id]) ? $purchase_orders[$dailyProduction->po_id]->cnt_name : null;
                $dailyProduction->shipped_qty = isset($getPacking[$dailyProduction->po_id]) ? $getPacking[$dailyProduction->po_id] : 0;
                // if($dailyProduction->shipped_qty > 0)
                // {
                //     return (($dailyProduction->shipped_qty/$dailyProduction->clr_qty) * 100) < 98 ? $dailyProduction : null;
                // }else{
                    return $dailyProduction;
                // }
                // return $dailyProduction;
            })->filter()->values()
                ->groupBy('b_shortname')
                ->map(function ($style) {
                    return $style->groupBy('stl_no')
                        ->map(function ($order) {
                            return $order->groupBy('order_code')
                                ->map(function ($po) {
                                    return $po->groupBy('group_key')
                                        ->map(function ($type) {
                                            return $type->groupBy('clr_name')
                                                ->map(function ($type) {
                                                    return $type->groupBy('opr_name');
                                                });
                                        });
                                });
                        });
                });

            unset($dailyProductionReport);

            $byQr = DB::table('production_output_actions as pa')
                        ->select('dp.po_id', DB::raw("count(`pa`.`id`) as total"))
                        ->join('daily_productions as dp', 'dp.id', 'pa.daily_production_id')
                        // ->join('pt_sewing_daily_line_targets as pt', 'pt.id', 'dp.pt_daily_line_target_id')
                        ->join('hr_line as l', 'l.hr_line_id', 'pa.hr_line_id')
                        ->where('l.opr_id', 3)
                        ->where('dp.prod_unit_id', $request->unit_id)
                        ->where('dp.status', 'Out')
                        ->where('pa.production_date', $request->production_date)->groupBy('po_id')->get()->keyBy('po_id')->toArray();


            return Excel::download(
                new WashSendReceiveReportExcel($dailyProductionReportData, $headerData),
                'wash-send-receive-report.xlsx'
            );

            // $data['value'] = $washSendReceiveContentView;
            // $data['type'] = 'success';
        } catch (\Throwable $th) {
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }
}
