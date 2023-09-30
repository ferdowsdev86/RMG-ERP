<?php

namespace App\Http\Controllers\ProductionTracking;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Merch\Operation;
use Excel,DB;
use App\Models\Merch\Buyer;
use Carbon\Carbon;
use App\Exports\DailyProduction\CuttingProductionReportExcel;

class CuttingProductionReportController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        try {

            $data = [
                'units' => collect(unit_by_id())->whereIn('hr_unit_id', auth()->user()->unit_permissions())->whereIn('hr_unit_id', [1,2,3])->sortByDesc('hr_unit_name')->values(),
                'operation_types' => Operation::query()->select('opr_id', 'opr_name')->get(),
                'status' => ['in'=>'In', 'out'=>'Out'],
                'current_date' => date('Y-m-d', strtotime('-1 day')),
                'floors' => collect(floor_by_id())->pluck('hr_floor_name', 'hr_floor_id'),
                   ];

            $data['html'] = '<div></div>';       
          
          return view('production.cutting-production-report.index', compact('data'));
        } catch (\Exception $exception) {

            toastr()->error($exception->getMessage());
            return redirect()->back();
        }
   
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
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

            $headerData =  ['unit_name'=>$unitName, 'production_date'=>date("d-M-Y", strtotime($request->production_date)),'floor_name'=>$floorName];      
        
            $dailyProductionReport = DB::table('daily_productions as p')
            ->leftJoin('pt_sewing_daily_line_targets as pt','p.pt_daily_line_target_id', 'pt.id')
            ->leftJoin('hr_unit as u','p.prod_unit_id', 'u.hr_unit_id')
            ->leftJoin('hr_line as l','pt.hr_line_id', 'l.hr_line_id')
            ->leftJoin('hr_floor as f','pt.hr_floor_id', 'f.hr_floor_id')
            ->leftJoin('mr_operation as op','p.mr_operation_type_id', 'op.opr_id')
            ->leftJoin('mr_style as s','p.stl_id', 's.stl_id')
            ->leftJoin('mr_order_entry as oe','p.order_id', 'oe.order_id')
            ->leftJoin('mr_purchase_order as po','p.po_id', 'po.po_id')
            ->leftJoin('mr_material_color as mc','p.clr_id', 'mc.clr_id')
            ->leftJoin('mr_buyer as b','oe.mr_buyer_b_id', 'b.b_id')
            ->select('p.*','b.b_shortname','oe.mr_buyer_b_id','s.stl_no','oe.order_code','po.po_no','mc.clr_name','op.opr_name','po.po_ex_fty',DB::raw("CONCAT_WS('-',p.stl_id,p.order_id,p.po_id,p.clr_id,p.clr_qty) as group_key"))
            ->when($request->unit_id, function($q) use ($request){
                $q->where('p.prod_unit_id',$request->unit_id);
            })
            ->when($request->production_date, function($q) use ($request){
                $q->where('pt.production_date',$request->production_date);
            })
            ->when($request->floor_id, function($q) use ($request){
                $q->where('pt.hr_floor_id',$request->floor_id);
            })
            ->when(count($request->po_ids) > 0, function($q) use ($request){
                $q->whereIn('p.po_id',$request->po_ids);
            })
            ->when(count($request->stl_ids) > 0, function($q) use ($request){
                $q->whereIn('p.stl_id',$request->stl_ids);
            })
            ->where('p.mr_operation_type_id',1)
            ->where('p.status','Out')
            ->groupBy('group_key');


            $dailyProductionSewingReport = DB::table('daily_productions as p')
            ->leftJoin('pt_sewing_daily_line_targets as pt','p.pt_daily_line_target_id', 'pt.id')
            ->leftJoin('hr_unit as u','p.prod_unit_id', 'u.hr_unit_id')
            ->leftJoin('hr_line as l','pt.hr_line_id', 'l.hr_line_id')
            ->leftJoin('hr_floor as f','pt.hr_floor_id', 'f.hr_floor_id')
            ->leftJoin('mr_operation as op','p.mr_operation_type_id', 'op.opr_id')
            ->leftJoin('mr_style as s','p.stl_id', 's.stl_id')
            ->leftJoin('mr_order_entry as oe','p.order_id', 'oe.order_id')
            ->leftJoin('mr_purchase_order as po','p.po_id', 'po.po_id')
            ->leftJoin('mr_material_color as mc','p.clr_id', 'mc.clr_id')
            ->leftJoin('mr_buyer as b','oe.mr_buyer_b_id', 'b.b_id')
            ->select('p.*','b.b_shortname','oe.mr_buyer_b_id','s.stl_no','oe.order_code','po.po_no','mc.clr_name','op.opr_name','po.po_ex_fty',DB::raw("CONCAT_WS('-',p.stl_id,p.order_id,p.po_id,p.clr_id,p.clr_qty) as group_key"))
            ->when($request->unit_id, function($q) use ($request){
                $q->where('p.prod_unit_id',$request->unit_id);
            })
            ->when($request->production_date, function($q) use ($request){
                $q->where('pt.production_date',$request->production_date);
            })
            ->when($request->floor_id, function($q) use ($request){
                $q->where('pt.hr_floor_id',$request->floor_id);
            })
            ->when(count($request->po_ids) > 0, function($q) use ($request){
                $q->whereIn('p.po_id',$request->po_ids);
            })
            ->when(count($request->stl_ids) > 0, function($q) use ($request){
                $q->whereIn('p.stl_id',$request->stl_ids);
            })
            ->where('p.mr_operation_type_id',2)
            ->where('p.status','In')
            ->groupBy('group_key');

         
            $dailyProductionAllData = DB::table('daily_productions')
                                        ->where('prod_unit_id',$request->unit_id)
                                        ->whereIn('mr_operation_type_id',[1,2])
                                        ->get();

           $dataList = collect($dailyProductionReport->get())->merge($dailyProductionSewingReport->get());


           $dailyProductionReportData = collect($dataList)->map(function ($dailyProduction) use ($dailyProductionAllData,$request) {
           
                $dailyProductionQty = collect($dailyProductionAllData)
                ->where('hr_unit_id',$dailyProduction->hr_unit_id)
                ->where('stl_id',$dailyProduction->stl_id)
                ->where('order_id',$dailyProduction->order_id)
                ->where('po_id',$dailyProduction->po_id)
                ->where('clr_id',$dailyProduction->clr_id)
                ->where('mr_operation_type_id',$dailyProduction->mr_operation_type_id)
                ->where('status',$dailyProduction->status);
               
                $dailyProductionQtySewing = collect($dailyProductionAllData)
                ->where('hr_unit_id',$dailyProduction->hr_unit_id)
                ->where('stl_id',$dailyProduction->stl_id)
                ->where('order_id',$dailyProduction->order_id)
                ->where('po_id',$dailyProduction->po_id)
                ->where('clr_id',$dailyProduction->clr_id)
                ->where('mr_operation_type_id',2)
                ->where('status','In');


                $created_at = Carbon::parse($dailyProduction->created_at)->format('Y-m-d');
               // $dailyProduction->totalDayProdQty = $dailyProductionQty->whereBetween('created_at', [$created_at . " 00:00:00", $created_at . " 23:59:59"])->sum('prod_qty') ?? 0;
                $dailyProduction->totalProdQty = $dailyProductionQty->sum('prod_qty') ?? 0;

                $dailyProduction->dayInputSewing = $dailyProductionQtySewing->where('prod_date',$request->production_date)->sum('prod_qty') ?? 0;
                $dailyProduction->dayInputTotalSewing = $dailyProductionQtySewing->sum('prod_qty') ?? 0;
               
                return $dailyProduction;
            })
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

           $dailyProductionReportContentView = view('production.report.cutting-production-report', compact('dailyProductionReportData','headerData'))->render();

            $data['value'] = $dailyProductionReportContentView;
            $data['type'] = 'success';
        } catch (\Throwable $th) {
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }
    

    public function excelReport(Request $request)
    {
        //

       
      

        $data['type'] = 'error';
        try {

           $unitName = DB::table('hr_unit')
            ->where('hr_unit_id',$request['unit_id'])
            ->first()->hr_unit_name;

            if($request->floor_id==null){
                $floorName = 'ALL FlOORS';
            }
            else{
                $floorName = DB::table('hr_floor')
                ->where('hr_floor_id',$request->floor_id)
                ->first()->hr_floor_name;
            }

             $stl_ids = array_diff( explode(",",$request->stl_ids), [""]);
             $po_ids = array_diff( explode(",",$request->po_ids), [""]);


            $headerData =  ['unit_name'=>$unitName, 'production_date'=>date("d-M-Y", strtotime($request->production_date)),'floor_name'=>$floorName];      
        
            $dailyProductionReport = DB::table('daily_productions as p')
            ->leftJoin('pt_sewing_daily_line_targets as pt','p.pt_daily_line_target_id', 'pt.id')
            ->leftJoin('hr_unit as u','p.prod_unit_id', 'u.hr_unit_id')
            ->leftJoin('hr_line as l','pt.hr_line_id', 'l.hr_line_id')
            ->leftJoin('hr_floor as f','pt.hr_floor_id', 'f.hr_floor_id')
            ->leftJoin('mr_operation as op','p.mr_operation_type_id', 'op.opr_id')
            ->leftJoin('mr_style as s','p.stl_id', 's.stl_id')
            ->leftJoin('mr_order_entry as oe','p.order_id', 'oe.order_id')
            ->leftJoin('mr_purchase_order as po','p.po_id', 'po.po_id')
            ->leftJoin('mr_material_color as mc','p.clr_id', 'mc.clr_id')
            ->leftJoin('mr_buyer as b','oe.mr_buyer_b_id', 'b.b_id')
            ->select('p.*','b.b_shortname','oe.mr_buyer_b_id','s.stl_no','oe.order_code','po.po_no','mc.clr_name','op.opr_name','po.po_ex_fty',DB::raw("CONCAT_WS('-',p.stl_id,p.order_id,p.po_id,p.clr_id,p.clr_qty) as group_key"))
            ->when($request->unit_id, function($q) use ($request){
                $q->where('p.prod_unit_id',$request->unit_id);
            })
            ->when($request->production_date, function($q) use ($request){
                $q->where('pt.production_date',$request->production_date);
            })
            ->when($request->floor_id, function($q) use ($request){
                $q->where('pt.hr_floor_id',$request->floor_id);
            })
            ->when(count($po_ids) > 0, function($q) use ($request , $po_ids){
                $q->whereIn('p.po_id',$po_ids);
            })
            ->when(count($stl_ids) > 0, function($q) use ($request , $stl_ids){
                $q->whereIn('p.stl_id',$stl_ids);
            })
            ->where('p.mr_operation_type_id',1)
            ->where('p.status','Out')
            ->groupBy('group_key');


            $dailyProductionSewingReport = DB::table('daily_productions as p')
            ->leftJoin('pt_sewing_daily_line_targets as pt','p.pt_daily_line_target_id', 'pt.id')
            ->leftJoin('hr_unit as u','p.prod_unit_id', 'u.hr_unit_id')
            ->leftJoin('hr_line as l','pt.hr_line_id', 'l.hr_line_id')
            ->leftJoin('hr_floor as f','pt.hr_floor_id', 'f.hr_floor_id')
            ->leftJoin('mr_operation as op','p.mr_operation_type_id', 'op.opr_id')
            ->leftJoin('mr_style as s','p.stl_id', 's.stl_id')
            ->leftJoin('mr_order_entry as oe','p.order_id', 'oe.order_id')
            ->leftJoin('mr_purchase_order as po','p.po_id', 'po.po_id')
            ->leftJoin('mr_material_color as mc','p.clr_id', 'mc.clr_id')
            ->leftJoin('mr_buyer as b','oe.mr_buyer_b_id', 'b.b_id')
            ->select('p.*','b.b_shortname','oe.mr_buyer_b_id','s.stl_no','oe.order_code','po.po_no','mc.clr_name','op.opr_name','po.po_ex_fty',DB::raw("CONCAT_WS('-',p.stl_id,p.order_id,p.po_id,p.clr_id,p.clr_qty) as group_key"))
            ->when($request->unit_id, function($q) use ($request){
                $q->where('p.prod_unit_id',$request->unit_id);
            })
            ->when($request->production_date, function($q) use ($request){
                $q->where('pt.production_date',$request->production_date);
            })
            ->when($request->floor_id, function($q) use ($request){
                $q->where('pt.hr_floor_id',$request->floor_id);
            })
            ->when(count($po_ids) > 0, function($q) use ($request , $po_ids){
                $q->whereIn('p.po_id',$po_ids);
            })
            ->when(count($stl_ids) > 0, function($q) use ($request , $stl_ids){
                $q->whereIn('p.stl_id',$stl_ids);
            })
            ->where('p.mr_operation_type_id',2)
            ->where('p.status','In')
            ->groupBy('group_key');

         
            $dailyProductionAllData = DB::table('daily_productions')
                                        ->where('prod_unit_id',$request->unit_id)
                                        ->whereIn('mr_operation_type_id',[1,2])
                                        ->get();

           $dataList = collect($dailyProductionReport->get())->merge($dailyProductionSewingReport->get());


           $dailyProductionReportData = collect($dataList)->map(function ($dailyProduction) use ($dailyProductionAllData,$request) {
           
                $dailyProductionQty = collect($dailyProductionAllData)
                ->where('hr_unit_id',$dailyProduction->hr_unit_id)
                ->where('stl_id',$dailyProduction->stl_id)
                ->where('order_id',$dailyProduction->order_id)
                ->where('po_id',$dailyProduction->po_id)
                ->where('clr_id',$dailyProduction->clr_id)
                ->where('mr_operation_type_id',$dailyProduction->mr_operation_type_id)
                ->where('status',$dailyProduction->status);
               
                $dailyProductionQtySewing = collect($dailyProductionAllData)
                ->where('hr_unit_id',$dailyProduction->hr_unit_id)
                ->where('stl_id',$dailyProduction->stl_id)
                ->where('order_id',$dailyProduction->order_id)
                ->where('po_id',$dailyProduction->po_id)
                ->where('clr_id',$dailyProduction->clr_id)
                ->where('mr_operation_type_id',2)
                ->where('status','In');


                $created_at = Carbon::parse($dailyProduction->created_at)->format('Y-m-d');
               // $dailyProduction->totalDayProdQty = $dailyProductionQty->whereBetween('created_at', [$created_at . " 00:00:00", $created_at . " 23:59:59"])->sum('prod_qty') ?? 0;
                $dailyProduction->totalProdQty = $dailyProductionQty->sum('prod_qty') ?? 0;

                $dailyProduction->dayInputSewing = $dailyProductionQtySewing->where('prod_date',$request->production_date)->sum('prod_qty') ?? 0;
                $dailyProduction->dayInputTotalSewing = $dailyProductionQtySewing->sum('prod_qty') ?? 0;
               
                return $dailyProduction;
            })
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
 
        return Excel::download(
            new CuttingProductionReportExcel($dailyProductionReportData,$headerData),
            'cutting-production-report.xlsx'
        );



            $data['value'] = $dailyProductionReportContentView;
            $data['type'] = 'success';
        } catch (\Throwable $th) {
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }
    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }

    public function getStylePO(Request $request)
    {  

        try {

            $filterData = DB::table('daily_productions')
            ->when($request->unit_id, function($q) use ($request){
                $q->where('prod_unit_id',$request->unit_id);
            })
            ->when($request->production_date, function($q) use ($request){
                $q->where('prod_date',$request->production_date);
            })
            ->whereIn('mr_operation_type_id',[1,2])
            ->get();

            $stl_ids = collect($filterData)->pluck('stl_id')->unique()->filter()->all();
            $po_ids = collect($filterData)->pluck('po_id')->unique()->filter()->all();

            $data['styles'] = DB::table('mr_style')
            ->select("stl_id","stl_no")
            ->orderBy('stl_id', 'desc')
            ->whereIn('stl_id',$stl_ids)
            ->get();

    
            $data['po_list'] = DB::table('mr_purchase_order as po')
            ->select(
                'po.po_id',
                'po.po_no',
                 DB::raw('CONCAT(po.po_no,"-",po.po_qty,"-",clr.clr_name) AS full_name')
            )
            ->join('mr_material_color as clr', 'po.clr_id', '=', 'clr.clr_id')
            ->whereIn('po.po_id',$po_ids)
            ->whereNotNull('po.po_no')
            ->whereNotNull('po.po_qty')
            ->get();

            return $data;

        } catch (\Exception $exception) {

            return response($exception->getMessage());
        }
    }
}
