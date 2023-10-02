<?php

namespace App\Http\Controllers\ProductionTracking;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Exports\DailyProduction\DailyProductionStatusExcel;
use App\Exports\DailyProduction\SewingWIPReportExcel;
use App\Models\Merch\Operation;
use App\Models\ProductionTracking\Sewing\DailyProduction;
use App\Services\Common\CommonService;
use App\Services\ProductionTracking\DailyProductionListService;
use App\Models\Merch\PoSizeQty;
use Barryvdh\DomPDF\Facade as PDF;
use Excel;
use DB;
use Carbon\Carbon;

class SewingWIPReportController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        try {
            $data = [
                'units' => collect(unit_by_id())->whereIn('hr_unit_id', auth()->user()->unit_permissions())->sortByDesc('hr_unit_name')->values(),
                'operation_types' => Operation::query()->select('opr_id', 'opr_name')->get(),
                'status' => ['in'=>'In', 'out'=>'Out'],
                'current_date' => date('Y-m-d', strtotime('-1 day')),
                'floors' => collect(floor_by_id())->pluck('hr_floor_name', 'hr_floor_id')
                   ];
          
          return view('production.sewing-wip-report.index', compact('data'));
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
        //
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

       /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function getDailyProductionData(Request $request)
    {
    
        $data['type'] = 'error';
        try {

            $floor = floor_by_id();
            $line = line_by_id();
            $color = material_color_by_id();
            $getSize = size_by_id();
          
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
           
            $data['heading'] =  ['unit_name'=>$unitName, 'production_date'=>date("d-M-Y", strtotime($request->production_date)),'floor_name'=>$floorName]; 
           

               
            $getTarget = DB::table('pt_sewing_daily_line_targets')
                ->select('id','hr_unit_id', 'hr_floor_id', 'hr_line_id', 'production_date', 'hour', 'target_qty')
                ->where('hr_unit_id',$request->unit_id)
                ->where('production_date',$request->production_date)
                ->where('opr_id', 2)
                ->when($request->floor_id, function ($query) use ($request) {
                    $query->where('hr_floor_id',$request->floor_id);
                })
                ->orderBy('id','asc')
                ->get()
                ->keyBy('id');

            $getTarget = collect($getTarget)->map(function($q)use($floor, $line){
                $q->floor_name = $floor[$q->hr_floor_id]['hr_floor_name']??'';
                $q->line_name = $line[$q->hr_line_id]['hr_line_name']??'';
                $q->serial = $line[$q->hr_line_id]['serial']??'';

                return $q;
            });

            $targetId = collect($getTarget)->pluck('id');
            $prodQuery = DB::table('daily_productions as p')
                ->select('p.*', 's.stl_no', 'o.order_code', 'po.po_no','buyer.b_shortname','t.production_date','t.hr_line_id')
                ->leftJoin('mr_style as s', 'p.stl_id', 's.stl_id')
                ->leftJoin('mr_order_entry as o', 'p.order_id', 'o.order_id')
                ->leftJoin('mr_purchase_order as po', 'p.po_id', 'po.po_id')
                ->leftJoin('mr_buyer as buyer','s.mr_buyer_b_id', 'buyer.b_id')
                ->leftJoin('pt_sewing_daily_line_targets as t','p.pt_daily_line_target_id', 't.id')
                ->whereIn('p.pt_daily_line_target_id', $targetId)
                ->where('p.mr_operation_type_id', 2);
           
            $getProduction = $prodQuery->get();
       
            $getProductionId = collect($getProduction)->unique('pt_daily_line_target_id')->pluck('pt_daily_line_target_id')->all();

            $productionDate = $request->production_date;

            $getDailyProductionAllData = DB::table('daily_productions as p')
                            ->leftJoin('mr_style as s', 'p.stl_id', 's.stl_id')
                            ->leftJoin('mr_order_entry as o', 'p.order_id', 'o.order_id')
                            ->leftJoin('mr_purchase_order as po', 'p.po_id', 'po.po_id')
                            ->leftJoin('mr_buyer as buyer','s.mr_buyer_b_id', 'buyer.b_id')
                            ->leftJoin('pt_sewing_daily_line_targets as t','p.pt_daily_line_target_id','t.id')
                            ->leftJoin('mr_material_color as c','p.clr_id','c.clr_id')
                            ->select('p.*','t.hr_line_id','s.stl_no', 'o.order_code', 'po.po_no','buyer.b_shortname','t.production_date','c.clr_name',
                                DB::raw("SUM(CASE WHEN p.status = 'Out' THEN p.prod_qty ELSE 0 END) as totalOutQty"),
                                DB::raw("SUM(CASE WHEN p.status = 'In' THEN p.prod_qty ELSE 0 END) as totalInQty"),
                                DB::raw("CONCAT_WS('-',p.stl_id,p.order_id,p.po_id,p.clr_id,p.clr_qty,t.hr_line_id,p.prod_unit_id,p.mr_operation_type_id) as group_key"),
                                DB::raw("'0' as prod_qty"),
                                DB::raw("'0' as in_qty"),
                                DB::raw("'0' as out_qty")
                            )
                            ->where('p.prod_date', '<=', $productionDate)
                            ->groupBy('group_key')
                            ->get();
            
            $lockPo = DB::table('daily_productions')
                ->select('po_id', 'prod_date', DB::raw("CONCAT_WS('-',po_id, pt_daily_line_target_id) as key_prod"))
                ->where('prod_date', '<=', $productionDate)
                ->where('out_status', 1)
                ->get()
                ->keyBy('key_prod');
          
            // $styleNullId = array_diff($targetId->all(), $getProductionId);
            // if(count($styleNullId)>0)
            // {
            //   $getTarget = collect($getTarget)->whereNotIn('id', $styleNullId)->all();
            // }

            $productionData = $getProduction;
            // dd($getDailyProductionAllData);
            $detailsProData =  collect($getDailyProductionAllData)->map(function ($value) use ($productionData,$productionDate, $lockPo) {
                $lockData = $lockPo[$value->po_id.'-'.$value->pt_daily_line_target_id]??'';
                if($lockData != '' && date('Y-m-d', strtotime($lockData->prod_date)) >= date('Y-m-d', strtotime($productionDate)) || $lockData == ''){
                    $value->in_qty = $productionData->where('hr_line_id',$value->hr_line_id)->where('po_id',$value->po_id)->where('clr_id',$value->clr_id)->where('clr_qty',$value->clr_qty)->where('status', 'In')->where('production_date', $productionDate)->pluck('prod_qty')->first()??0;
                    $value->out_qty = $productionData->where('hr_line_id',$value->hr_line_id)->where('po_id',$value->po_id)->where('clr_id',$value->clr_id)->where('clr_qty',$value->clr_qty)->where('status', 'Out')->where('production_date', $productionDate)->pluck('prod_qty')->first()??0;
                    $value->variation = $value->totalInQty-$value->totalOutQty;
                    if($value->totalInQty != 0 && $value->totalInQty != 0){
                        return $value;
                    }
                }
            })->filter()->values();
            // dd($detailsProData);
            // $detailsProData =  collect($getDailyProductionAllData)->map(function ($value) use ($productionData,$productionDate) {
            //     $value->in_qty = $productionData->where('hr_line_id',$value->hr_line_id)->where('po_id',$value->po_id)->where('clr_id',$value->clr_id)->where('clr_qty',$value->clr_qty)->where('status', 'In')->where('production_date', $productionDate)->pluck('prod_qty')->first()??0;
            //     $value->out_qty = $productionData->where('hr_line_id',$value->hr_line_id)->where('po_id',$value->po_id)->where('clr_id',$value->clr_id)->where('clr_qty',$value->clr_qty)->where('status', 'Out')->where('production_date', $productionDate)->pluck('prod_qty')->first()??0;
            //     $value->variation = $value->totalInQty-$value->totalOutQty;
            //      return $value;
            // })->reject(function ($value) {
            //     return  ($value->totalInQty == $value->totalOutQty);
            // });
          

            $prodData = collect($getTarget)->sortBy('serial')->groupBy('hr_floor_id', true)->map(function($f, $fk)use($floor, $line,$detailsProData){
                
                return collect($f)->map(function($l)use($floor, $line,$detailsProData){
                    $l->value = collect($detailsProData)->where('hr_line_id', $l->hr_line_id)->values();
                    $l->floor_name = $floor[$l->hr_floor_id]['hr_floor_name'];
                    $l->line_name = $line[$l->hr_line_id]['hr_line_name'];
                    $l->in_qty = collect($l->value)->sum('in_qty')??0;
                    $l->out_qty = collect($l->value)->sum('out_qty')??0;
                    $l->count = collect($l->value)->sum('out_qty')??0;
                    $l->row_count = count($l->value);
                    $l->variation = collect($l->value)->sum('variation')??0;
                    $l->short_qty = collect($l->value)->sum('shortQty')??0;
                    $l->total_in_qty = collect($l->value)->sum('totalInQty')??0;
                    $l->total_out_qty = collect($l->value)->sum('totalOutQty')??0;
                    return $l;
                })->values();
            })->values();
            $data['value'] = $prodData;
            $data['type'] = 'success';
        } catch (\Throwable $th) {
            $data['message'] = $th->getMessage();
        }


        return response()->json($data);
    }

    public function sewingWIPReportExcel (Request $request)
    {
        //
       
        $data['type'] = 'error';
        try {

            $floor = floor_by_id();
            $line = line_by_id();
            $color = material_color_by_id();
            $getSize = size_by_id();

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
           
            $heading =  ['unit_name'=>$unitName, 'production_date'=>date("d-M-Y", strtotime($request->production_date)),'floor_name'=>$floorName]; 
           
            $getTarget = DB::table('pt_sewing_daily_line_targets')
                ->select('id','hr_unit_id', 'hr_floor_id', 'hr_line_id', 'production_date', 'hour', 'target_qty')
                ->where('hr_unit_id',$request->unit_id)
                ->where('production_date',$request->production_date)
                ->where('opr_id', 2)
                ->when($request->floor_id, function ($query) use ($request) {
                    $query->where('hr_floor_id',$request->floor_id);
                })
                ->orderBy('id','asc')
                ->get()
                ->keyBy('id');

            $getTarget = collect($getTarget)->map(function($q)use($floor, $line){
                $q->floor_name = $floor[$q->hr_floor_id]['hr_floor_name']??'';
                $q->line_name = $line[$q->hr_line_id]['hr_line_name']??'';
                $q->serial = $line[$q->hr_line_id]['serial']??'';
                
                return $q;
            });

            $targetId = collect($getTarget)->pluck('id');
            $prodQuery = DB::table('daily_productions as p')
                ->select('p.*', 's.stl_no', 'o.order_code', 'po.po_no','buyer.b_shortname','t.production_date','t.hr_line_id')
                ->leftJoin('mr_style as s', 'p.stl_id', 's.stl_id')
                ->leftJoin('mr_order_entry as o', 'p.order_id', 'o.order_id')
                ->leftJoin('mr_purchase_order as po', 'p.po_id', 'po.po_id')
                ->leftJoin('mr_buyer as buyer','s.mr_buyer_b_id', 'buyer.b_id')
                ->leftJoin('pt_sewing_daily_line_targets as t','p.pt_daily_line_target_id', 't.id')
                ->whereIn('p.pt_daily_line_target_id', $targetId)
                ->where('p.mr_operation_type_id', 2);
           
            $getProduction = $prodQuery->get();
       
            $getProductionId = collect($getProduction)->unique('pt_daily_line_target_id')->pluck('pt_daily_line_target_id')->all();

            $productionDate = $request->production_date;

            $getDailyProductionAllData = DB::table('daily_productions as p')
                            ->leftJoin('mr_style as s', 'p.stl_id', 's.stl_id')
                            ->leftJoin('mr_order_entry as o', 'p.order_id', 'o.order_id')
                            ->leftJoin('mr_purchase_order as po', 'p.po_id', 'po.po_id')
                            ->leftJoin('mr_buyer as buyer','s.mr_buyer_b_id', 'buyer.b_id')
                            ->leftJoin('pt_sewing_daily_line_targets as t','p.pt_daily_line_target_id','t.id')
                            ->leftJoin('mr_material_color as c','p.clr_id','c.clr_id')
                            ->select('p.*','t.hr_line_id','s.stl_no', 'o.order_code', 'po.po_no','buyer.b_shortname','t.production_date','c.clr_name',
                                DB::raw("SUM(CASE WHEN p.status = 'Out' THEN p.prod_qty ELSE 0 END) as totalOutQty"),
                                DB::raw("SUM(CASE WHEN p.status = 'In' THEN p.prod_qty ELSE 0 END) as totalInQty"),
                                DB::raw("CONCAT_WS('-',p.stl_id,p.order_id,p.po_id,p.clr_id,p.clr_qty,t.hr_line_id,p.prod_unit_id,p.mr_operation_type_id) as group_key"),
                                DB::raw("'0' as prod_qty"),
                                DB::raw("'0' as in_qty"),
                                DB::raw("'0' as out_qty")
                            )
                            ->where('p.prod_date', '<=', $productionDate)
                            // ->where('p.out_status', '==', 0)
                            ->groupBy('group_key')
                            ->get();
            $lockPo = DB::table('daily_productions')
                ->select('po_id', 'prod_date', DB::raw("CONCAT_WS('-',po_id, pt_daily_line_target_id) as key_prod"))
                ->where('prod_date', '<=', $productionDate)
                ->where('out_status', 1)
                ->get()
                ->keyBy('key_prod');
          
            /*$styleNullId = array_diff($targetId->all(), $getProductionId);
            if(count($styleNullId)>0)
            {
              $getTarget = collect($getTarget)->whereNotIn('id', $styleNullId)->all();
            }*/

            $productionData = $getProduction;
            $detailsProData =  collect($getDailyProductionAllData)->map(function ($value) use ($productionData,$productionDate, $lockPo) {
                $lockData = $lockPo[$value->po_id.'-'.$value->pt_daily_line_target_id]??'';
                if($lockData != '' && date('Y-m-d', strtotime($lockData->prod_date)) >= date('Y-m-d', strtotime($productionDate)) || $lockData == ''){
                    $value->in_qty = $productionData->where('hr_line_id',$value->hr_line_id)->where('po_id',$value->po_id)->where('clr_id',$value->clr_id)->where('clr_qty',$value->clr_qty)->where('status', 'In')->where('production_date', $productionDate)->pluck('prod_qty')->first()??0;
                    $value->out_qty = $productionData->where('hr_line_id',$value->hr_line_id)->where('po_id',$value->po_id)->where('clr_id',$value->clr_id)->where('clr_qty',$value->clr_qty)->where('status', 'Out')->where('production_date', $productionDate)->pluck('prod_qty')->first()??0;
                    $value->variation = $value->totalInQty-$value->totalOutQty;
                    if($value->totalInQty != 0 && $value->totalInQty != 0){
                        return $value;
                    }
                }
            })->filter()->values();
            /*$detailsProData =  collect($getDailyProductionAllData)->map(function ($value) use ($productionData,$productionDate) {
                $value->in_qty = $productionData->where('hr_line_id',$value->hr_line_id)->where('po_id',$value->po_id)->where('clr_id',$value->clr_id)->where('clr_qty',$value->clr_qty)->where('status', 'In')->where('production_date', $productionDate)->pluck('prod_qty')->first()??0;
                $value->out_qty = $productionData->where('hr_line_id',$value->hr_line_id)->where('po_id',$value->po_id)->where('clr_id',$value->clr_id)->where('clr_qty',$value->clr_qty)->where('status', 'Out')->where('production_date', $productionDate)->pluck('prod_qty')->first()??0;
                $value->variation = $value->totalInQty-$value->totalOutQty;
                 return $value;
            })->reject(function ($value) {
                return  ($value->totalInQty == $value->totalOutQty);
            });*/
          

            $dailyProductionStatusData = collect($getTarget)->sortBy('serial')->groupBy('hr_floor_id', true)->map(function($f, $fk)use($floor, $line,$detailsProData){
                
                return collect($f)->map(function($l)use($floor, $line,$detailsProData){
                    $l->value = collect($detailsProData)->where('hr_line_id', $l->hr_line_id)->values();
                    $l->floor_name = $floor[$l->hr_floor_id]['hr_floor_name'];
                    $l->line_name = $line[$l->hr_line_id]['hr_line_name'];
                    $l->in_qty = collect($l->value)->sum('in_qty')??0;
                    $l->out_qty = collect($l->value)->sum('out_qty')??0;
                    $l->count = collect($l->value)->sum('out_qty')??0;
                    $l->row_count = count($l->value);
                    $l->variation = collect($l->value)->sum('variation')??0;
                    $l->short_qty = collect($l->value)->sum('shortQty')??0;
                    $l->total_in_qty = collect($l->value)->sum('totalInQty')??0;
                    $l->total_out_qty = collect($l->value)->sum('totalOutQty')??0;
                    return $l;
                })->values();
            })->values();
            
         $data['type'] = 'success';
       
         return Excel::download(
            new SewingWIPReportExcel($dailyProductionStatusData,$heading),
            'sewing-wip-report.xlsx'
        );
        
          
        } catch (\Throwable $th) {
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }


}
