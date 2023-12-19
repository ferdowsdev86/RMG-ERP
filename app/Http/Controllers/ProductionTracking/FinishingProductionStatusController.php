<?php

namespace App\Http\Controllers\ProductionTracking;

use Carbon\Carbon;
use App\Models\Merch\Buyer;
use Illuminate\Http\Request;
use App\Models\Merch\Operation;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\DailyProduction\FinishingProductionExcel;

class FinishingProductionStatusController extends Controller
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
                'units' => collect(unit_by_id())->whereIn('hr_unit_id', auth()->user()->unit_permissions())->sortByDesc('hr_unit_name')->values(),
                'operation_types' => Operation::query()->select('opr_id', 'opr_name')->get(),
                'status' => ['in'=>'In', 'out'=>'Out'],
                'current_date' => date('Y-m-d', strtotime('-1 day')),
                'floors' => collect(floor_by_id())->pluck('hr_floor_name', 'hr_floor_id'),
                   ];

            $data['html'] = '<div></div>';       
          
          return view('production.finishing-production-report.index', compact('data'));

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
     * @return \Illuminate\Http\Response | \Symfony\Component\HttpFoundation\BinaryFileResponse
     */
    public function store(Request $request)
    {
        $data['type'] = 'error';
        try {
            $unit = $request->unit_id;
            $productionDate = $request->production_date;
            $floor = $request->floor_id;

            if (!$request->has('report_type')) {
                throw new \Exception("Report type required.");
            }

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
                                        ->leftJoin('mr_country as c','po.po_delivery_country', 'c.cnt_id');
            if ($request->report_type == 'floor-wise') {
                $dailyProductionReport = $dailyProductionReport->select('f.hr_floor_id','f.hr_floor_name','l.hr_line_id','l.hr_line_name','p.*','b.b_shortname','oe.mr_buyer_b_id','s.stl_no','oe.order_code','po.po_no','mc.clr_name','op.opr_name','po.po_ex_fty','po.po_qty','oe.order_qty','c.cnt_name','s.stl_garment_description',DB::raw("CONCAT_WS('-',f.hr_floor_id, l.hr_line_id, p.stl_id,p.order_id,p.po_id,p.clr_id,p.clr_qty) as group_key"));
            }

            if ($request->report_type == 'buyer-wise') {
                $dailyProductionReport = $dailyProductionReport->select('l.hr_line_id','p.*','b.b_shortname','oe.mr_buyer_b_id','s.stl_no','oe.order_code','po.po_no','mc.clr_name','op.opr_name','po.po_ex_fty','po.po_qty','oe.order_qty','c.cnt_name','s.stl_garment_description',DB::raw("CONCAT_WS('-',p.stl_id,p.order_id,p.po_id,p.clr_id,p.clr_qty) as group_key"));
            }

            $dailyProductionReport = $dailyProductionReport->when($request->unit_id, function($q) use ($request){
                                            $q->where('p.prod_unit_id',$request->unit_id);
                                        })
                                        ->when($request->production_date, function($q) use ($request){
                                            $q->where('pt.production_date',$request->production_date);
                                        })
                                        ->when($request->floor_id, function($q) use ($request){
                                            $q->where('pt.hr_floor_id',$request->floor_id);
                                        })
                                        ->where('pt.opr_id',3) 
                                        ->groupBy('group_key');
         
            $dailyProductionAllData = DB::table('daily_productions')
                                        ->where('prod_unit_id',$request->unit_id)
                                        ->get();
    
            $dailyProductionReportData = $dailyProductionReport->get()->map(function ($dailyProduction) use ($dailyProductionAllData,$productionDate) {
                $dailyProductionQtyFinishing = collect($dailyProductionAllData)
                                                ->where('hr_unit_id',$dailyProduction->hr_unit_id)
                                                ->where('stl_id',$dailyProduction->stl_id)
                                                ->where('order_id',$dailyProduction->order_id)
                                                ->where('po_id',$dailyProduction->po_id)
                                                ->where('clr_id',$dailyProduction->clr_id);

                $dailyProduction->cutQty = $dailyProductionQtyFinishing
                                                ->where('mr_operation_type_id',1)
                                                ->where('status','Out')
                                                ->where('prod_date', '<=', $productionDate)
                                                ->sum('prod_qty') ?? 0;
                
                $dailyProduction->totalSewingQty = $dailyProductionQtyFinishing
                                                ->where('mr_operation_type_id',2)
                                                ->where('status','In')
                                                ->where('prod_date', '<=', $productionDate)
                                                ->sum('prod_qty') ?? 0;
            
                $dailyProduction->daySewingQty = $dailyProductionQtyFinishing
                                                ->where('prod_date',$productionDate)
                                                ->where('mr_operation_type_id',2)
                                                ->where('status','In')
                                                ->sum('prod_qty') ?? 0;

                $dailyProduction->totalFinishingQty = $dailyProductionQtyFinishing
                                                ->where('mr_operation_type_id',3)
                                                ->where('status','Out')
                                                ->where('prod_date', '<=', $productionDate)
                                                ->sum('prod_qty') ?? 0;

                $dailyProduction->dayFinishingQty = $dailyProductionQtyFinishing
                                                ->where('prod_date',$productionDate)
                                                ->where('mr_operation_type_id',3)
                                                ->where('status','Out')
                                                ->sum('prod_qty') ?? 0;
                
                $dailyProduction->wp = intval($dailyProduction->totalSewingQty)-intval($dailyProduction->totalFinishingQty);

                return $dailyProduction;
            });

            $byQr = DB::table('production_output_actions as pa')
                    ->select('dp.po_id', 'pa.hr_line_id', DB::raw("count(`pa`.`id`) as total, CONCAT_WS('-', pa.hr_line_id, dp.po_id) as line_po"))
                    ->join('daily_productions as dp', 'dp.id', 'pa.daily_production_id')
                    // ->join('pt_sewing_daily_line_targets as pt', 'pt.id', 'dp.pt_daily_line_target_id')
                    ->join('hr_line as l', 'l.hr_line_id', 'pa.hr_line_id')
                    ->where('l.opr_id', 3)
                    ->where('dp.prod_unit_id', $request->unit_id)
                    ->where('dp.status', 'Out')
                    ->where('pa.production_date', $request->production_date)->groupBy('line_po')->get()->keyBy('line_po')->toArray();
                    // dd($byQr);

            if ($request->report_type == 'floor-wise') {
                $dailyProductionReportData = $dailyProductionReportData->groupBy('hr_floor_name')->map(function($floor) {
                                            return $floor->groupBy('hr_line_name')->map(function ($line) {
                                                return $line->groupBy('b_shortname')->map(function ($style) {
                                                    return $style->groupBy('stl_no')->map(function ($order) {
                                                        return $order->groupBy('order_code')->map(function ($po) {
                                                            return $po->groupBy('group_key')->map(function ($type) {
                                                                return $type->groupBy('clr_name')->map(function ($type) {
                                                                    return $type->groupBy('opr_name');
                                                                });
                                                            });
                                                        });
                                                    });
                                                });
                                            });
                                        });

                if ($request->has('export_type') && $request->export_type == 'excel') {
                    return Excel::download(new FinishingProductionExcel($dailyProductionReportData, $headerData, $request->report_type, $byQr), 'finishing-production-report.xlsx');
                }

                $washSendReceiveContentView = view('production.report.finishing-production-report-floor-wise', compact('dailyProductionReportData','headerData', 'byQr'))->render();
            }

            if ($request->report_type == 'buyer-wise') {
                $dailyProductionReportData = $dailyProductionReportData->groupBy('b_shortname')->map(function ($style) {
                                                return $style->groupBy('stl_no')->map(function ($order) {
                                                    return $order->groupBy('order_code')->map(function ($po) {
                                                        return $po->groupBy('group_key')->map(function ($type) {
                                                            return $type->groupBy('clr_name')->map(function ($type) {
                                                                return $type->groupBy('opr_name');
                                                            });
                                                        });
                                                    });
                                                });
                                            });

                if ($request->has('export_type') && $request->export_type == 'excel') {
                    return Excel::download(new FinishingProductionExcel($dailyProductionReportData, $headerData, $request->report_type, $byQr), 'finishing-production-report.xlsx');
                }

                $washSendReceiveContentView = view('production.report.finishing-production-report', compact('dailyProductionReportData','headerData', 'byQr'))->render();
            }
                                        

            // dd($request->report_type, $dailyProductionReportData);

            // $washSendReceiveContentView = view('production.report.finishing-production-report', compact('dailyProductionReportData','headerData'))->render();

            

            // $data['by_qr'] = $byQr;
            $data['value'] = $washSendReceiveContentView;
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
      
        $data['type'] = 'error';
        try {

            $unit = $request->unit_id;
            $productionDate = $request->production_date;
            $floor = $request->floor_id;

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
            ->leftJoin('mr_country as c','po.po_delivery_country', 'c.cnt_id')
            ->select('p.*','b.b_shortname','oe.mr_buyer_b_id','s.stl_no','oe.order_code','po.po_no','mc.clr_name','op.opr_name','po.po_ex_fty','po.po_qty','oe.order_qty','c.cnt_name','s.stl_garment_description',DB::raw("CONCAT_WS('-',p.stl_id,p.order_id,p.po_id,p.clr_id,p.clr_qty) as group_key"))
            ->when($request->unit_id, function($q) use ($request){
                $q->where('p.prod_unit_id',$request->unit_id);
            })
            ->when($request->production_date, function($q) use ($request){
                $q->where('pt.production_date',$request->production_date);
            })
            ->when($request->floor_id, function($q) use ($request){
                $q->where('pt.hr_floor_id',$request->floor_id);
            })
            ->where('pt.opr_id',3)
            ->groupBy('group_key');

         
            $dailyProductionAllData = DB::table('daily_productions')
                                      ->where('prod_unit_id',$request->unit_id)
                                      ->get();
    
            $dailyProductionReportData = $dailyProductionReport->get()->map(function ($dailyProduction) use ($dailyProductionAllData,$productionDate) {

                $dailyProductionQtyFinishing = collect($dailyProductionAllData)
                ->where('hr_unit_id',$dailyProduction->hr_unit_id)
                ->where('stl_id',$dailyProduction->stl_id)
                ->where('order_id',$dailyProduction->order_id)
                ->where('po_id',$dailyProduction->po_id)
                ->where('clr_id',$dailyProduction->clr_id);

               $dailyProduction->cutQty = $dailyProductionQtyFinishing->where('mr_operation_type_id',1)->where('status','Out')->where('prod_date', '<=', $productionDate)->sum('prod_qty') ?? 0;
               $dailyProduction->totalSewingQty = $dailyProductionQtyFinishing->where('mr_operation_type_id',2)->where('status','In')->where('prod_date', '<=', $productionDate)->sum('prod_qty') ?? 0;
        
               $dailyProduction->daySewingQty = $dailyProductionQtyFinishing->where('prod_date',$productionDate)->where('mr_operation_type_id',2)->where('status','In')->sum('prod_qty') ?? 0;
               $dailyProduction->totalFinishingQty = $dailyProductionQtyFinishing->where('mr_operation_type_id',3)->where('status','Out')->where('prod_date', '<=', $productionDate)->sum('prod_qty') ?? 0;

               $dailyProduction->dayFinishingQty = $dailyProductionQtyFinishing->where('prod_date',$productionDate)->where('mr_operation_type_id',3)->where('status','Out')->sum('prod_qty') ?? 0;
            
               $dailyProduction->wp = intval($dailyProduction->totalSewingQty)-intval($dailyProduction->totalFinishingQty);
              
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
            new FinishingProductionExcel($dailyProductionReportData,$headerData),
            'finishing-production-report.xlsx'
        );

            $data['value'] = $washSendReceiveContentView;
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
}
