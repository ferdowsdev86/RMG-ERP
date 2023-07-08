<?php

namespace App\Http\Controllers\ProductionTracking;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Exports\DailyProduction\DailyProductionStatusExcel;
use App\Models\Merch\Operation;
use App\Models\ProductionTracking\Sewing\DailyProduction;
use App\Services\Common\CommonService;
use App\Services\ProductionTracking\DailyProductionListService;
use App\Models\Merch\PoSizeQty;
use Barryvdh\DomPDF\Facade as PDF;
use Excel;
use DB;
use Carbon\Carbon;
class DailyProductionStatusController extends Controller
{

    public $services;
    public $commonService;

    public function __construct(DailyProductionListService $dailyProductionListService, CommonService $commonService)
    {
        $this->services = $dailyProductionListService;
        $this->commonService = $commonService;
    }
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
                'current_date' => now()->format('Y-m-d'),
                'floors' => collect(floor_by_id())->pluck('hr_floor_name', 'hr_floor_id')
            ];
        
      // return view('production_tracking.production-report.index', compact('data'));
         return view('production.production-report.index', compact('data'));
    } catch (\Exception $exception) {

            toastr()->error($exception->getMessage());
            return redirect()->back();
        }
    }

    public function store(Request $request)
    {
        //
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
    public function getDailyProductionData(Request $request)
    {
        $data['type'] = 'error';
        try {

            $floor = floor_by_id();
            $line = line_by_id();
            $color = material_color_by_id();
            $getSize = size_by_id();
            $unitName = DB::table('hr_unit')
                    ->select('hr_unit_name')
                    ->where('hr_unit_id',$request->unit_id)
                    ->first();
            $data['heading'] = ['unit_name'=>$unitName->hr_unit_name, 'production_date'=>date("d-m-Y", strtotime($request->production_date))];      
           
            $poSizeQty = DB::table('mr_po_size_qty')
                    ->select('po_id', 'mr_product_size_id', 'qty')
                    ->get();
            $poSizeQty = collect($poSizeQty)->groupBy('po_id', true)
                ->map(function($r)use($getSize){
                    return collect($r)->map(function($q)use($getSize){
                        $q->size_name = $getSize[$q->mr_product_size_id]->mr_product_pallete_name ??"";
                        unset($q->created_at, $q->updated_at);
                        $q->output_qty = 0;
                        $q->po_qty = $q->qty;
                        return $q;
                    });
                });

                $poSizeQtyExists = DB::table('daily_production_size')->get();
                $poSizeQtyExists = collect($poSizeQtyExists)->groupBy('production_id', true)
                ->map(function($r)use($getSize){
                    return collect($r)->map(function($q)use($getSize){
                        $q->mr_product_size_id = $q->size_id;
                        $q->size_name =
                            $getSize[$q->mr_product_size_id]->mr_product_pallete_name ??
                            "";
                            unset($q->created_at, $q->updated_at,$q->created_by, $q->updated_by);
                        $q->output_qty = $q->qty;
                        $q->mr_product_size_id = $q->size_id;
                        return $q;
                    });
                });

                $poWiseSumIn = DB::table('daily_productions as p')
                ->select("p.po_id",DB::raw("SUM(p.prod_qty) as prod_qty"))
                ->where('p.status','In')
                ->groupBy('p.po_id')
                ->pluck('prod_qty','po_id');

                $poWiseSumOut = DB::table('daily_productions as p')
                ->select("p.po_id",DB::raw("SUM(p.prod_qty) as prod_qty"))
                ->where('p.status','Out')
                ->where('p.mr_operation_type_id','!=',1)
                ->groupBy('p.po_id')
                ->pluck('prod_qty','po_id');

                $totalDailyProductionData = DB::table('daily_productions as p')
                ->leftJoin('pt_sewing_daily_line_targets as t','p.pt_daily_line_target_id', 't.id')
                ->where('p.mr_operation_type_id',2)
                ->where('p.status','Out')
                ->get();
               
            $getTarget = DB::table('pt_sewing_daily_line_targets')
                ->select('id','hr_unit_id', 'hr_floor_id', 'hr_line_id', 'production_date', 'hour', 'target_qty', 'number_worker', 'plan_target', 'monthly_target', 'act_hour', 'act_worker', 'line_Style_smv')
                ->where(['hr_unit_id'=>$request->unit_id, 'production_date'=>$request->production_date])
                ->where('opr_id', 2)
                ->orderBy('id','asc')
                ->get()
                ->keyBy('id');

            $getTarget = collect($getTarget)->map(function($q)use($floor, $line){
                $q->floor_name = $floor[$q->hr_floor_id]['hr_floor_name']??'';
                $q->line_name = $line[$q->hr_line_id]['hr_line_name']??'';
                return $q;
            });

            $targetId = collect($getTarget)->pluck('id');
            $prodQuery = DB::table('daily_productions as p')
                ->select('p.*','s.stl_smv', 's.production_smv', 's.stl_no', 'o.order_code', 'po.po_no','buyer.b_shortname','t.production_date')
                ->leftJoin('mr_style as s', 'p.stl_id', 's.stl_id')
                ->leftJoin('mr_order_entry as o', 'p.order_id', 'o.order_id')
                ->leftJoin('mr_purchase_order as po', 'p.po_id', 'po.po_id')
                ->leftJoin('mr_buyer as buyer','s.mr_buyer_b_id', 'buyer.b_id')
                ->leftJoin('pt_sewing_daily_line_targets as t','p.pt_daily_line_target_id', 't.id')
                ->whereIn('p.pt_daily_line_target_id', $targetId)
                ->where('p.mr_operation_type_id', 2);
           
            $getProduction = $prodQuery->get();
       
            $getProductionId = collect($getProduction)->unique('pt_daily_line_target_id')->pluck('pt_daily_line_target_id')->all();
            $styleNullId = array_diff($targetId->all(), $getProductionId);
            if(count($styleNullId)>0)
            {
              $getTarget = collect($getTarget)->whereNotIn('id', $styleNullId)->all();
            }

            $poWiseProd = collect($getProduction)->where('status', 'Out')->groupBy('po_id', true)->map(function($q){
                return $q->po_qty = collect($q)->sum('prod_qty')??0;
            });

            $productionDate = $request->production_date;
            $productionData = $getProduction;
          
            $detailsProData = collect($getProduction)->groupBy(function($item, $key)use($floor, $line, $color, $productionData, $getTarget, $poWiseProd,$productionDate,$poSizeQty,$poSizeQtyExists,$poWiseSumIn,$poWiseSumOut,$totalDailyProductionData){
                return $item->pt_daily_line_target_id.'-'.$item->po_id.'-'.$item->clr_id.'-'.$item->production_date;
            })->map(function($q)use($floor, $line, $color, $productionData, $getTarget, $poWiseProd,$productionDate,$poSizeQty,$poSizeQtyExists,$poWiseSumIn,$poWiseSumOut,$totalDailyProductionData){
                $p = clone $q->first();
                unset($p->prod_qty, $p->washing_status, $p->created_by, $p->updated_at);
                $target = $getTarget[$p->pt_daily_line_target_id]??'';

               $p->clr_name = $color[$p->clr_id]->clr_name;
               $pro = collect($productionData)->where('pt_daily_line_target_id', $p->pt_daily_line_target_id)->where('po_id', $p->po_id)->where('clr_id', $p->clr_id);
               
               $p->in_qty = $pro->where('status', 'In')->pluck('prod_qty')->first()??0;
               $p->out_qty = $pro->where('status', 'Out')->pluck('prod_qty')->first()??0;
           

               $p->totalInQty = $poWiseSumIn[$p->po_id]??0;
               $p->totalInQty = (int) $p->totalInQty + (int) $p->in_qty;
               $p->totalOutQty = $poWiseSumOut[$p->po_id]??0;
               $p->totalOutQty = (int) $p->totalOutQty + (int) $p->out_qty;;
               $p->hour = $target->hour??'';
               $p->shortQty = $p->out_qty-$target->plan_target;
               //$p->average = $p->in_qty!=0?number_format((float)(($p->out_qty/$p->in_qty)*100), 2, '.', ''):0;
              // $p->average = $target->number_worker!=0? number_format((float)((((float)$p->out_qty* (float)$p->stl_smv)/((int)$target->number_worker*60))*100), 2, '.', ''):0;
               $stlSmv = $p->production_smv > 0?$p->production_smv:$target->line_Style_smv;
              $p->average = $target->act_worker!=0 && $target->act_hour!=0 ? number_format((float)((((float)$stlSmv*(float)$p->out_qty)/((int)$target->act_worker*(float)$target->act_hour*60))*100), 2, '.', ''):0;
            //   $wantedEfficiency = $stlSmv > 0?$stlSmv/100:0.8;
            //   $p->targetEfficiency = $p->stl_smv!=0 ?number_format((float)((((int)$target->number_worker*(float)$target->hour*60)/(float)$p->stl_smv)*$wantedEfficiency), 2, '.', ''):0;
          
            $p->targetEfficiency = $target->number_worker!=0 && $target->hour!=0 ?number_format((float)((((float) $target->target_qty* (float)$stlSmv)/((float)$target->number_worker*(float)$target->hour*60))*100), 2, '.', ''):0;
            
            $p->countDay = count(collect($totalDailyProductionData)->where('order_id', $p->order_id)->where('po_id', $p->po_id)->where('clr_id', $p->clr_id)->where('clr_qty', $p->clr_qty)->where('stl_id', $p->stl_id)->all());
             
               $p->totalAllocatedTarget = $target->target_qty;
               $p->variation = $p->totalOutQty-$p->totalInQty;
               
                return $p;
            });

         
            $prodData = collect($getTarget)->sortBy('line_name')->groupBy('hr_floor_id', true)->map(function($f, $fk)use($floor, $line,$detailsProData){
                
                return collect($f)->map(function($l)use($floor, $line,$detailsProData){
                    $l->value = collect($detailsProData)->where('pt_daily_line_target_id', $l->id)->values();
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

    public function dailyProductionStatusExcel (Request $request)
    {
        //
       
        $data['type'] = 'error';
        try {

            $floor = floor_by_id();
            $line = line_by_id();
            $color = material_color_by_id();
            $getSize = size_by_id();
            $unitName = DB::table('hr_unit')
                    ->select('hr_unit_name')
                    ->where('hr_unit_id',$request->unit_id)
                    ->first();
            $heading = ['unit_name'=>$unitName->hr_unit_name, 'production_date'=>date("d-m-Y", strtotime($request->production_date))];      
           
            $poSizeQty = DB::table('mr_po_size_qty')
                    ->select('po_id', 'mr_product_size_id', 'qty')
                    ->get();

            $poSizeQty = collect($poSizeQty)->groupBy('po_id', true)
                ->map(function($r)use($getSize){
                    return collect($r)->map(function($q)use($getSize){
                        $q->size_name = $getSize[$q->mr_product_size_id]->mr_product_pallete_name ??"";
                        unset($q->created_at, $q->updated_at);
                        $q->output_qty = 0;
                        $q->po_qty = $q->qty;
                        return $q;
                    });
                });

                $poSizeQtyExists = DB::table('daily_production_size')->get();
                $poSizeQtyExists = collect($poSizeQtyExists)->groupBy('production_id', true)
                ->map(function($r)use($getSize){
                    return collect($r)->map(function($q)use($getSize){
                        $q->mr_product_size_id = $q->size_id;
                        $q->size_name =
                            $getSize[$q->mr_product_size_id]->mr_product_pallete_name ??
                            "";
                            unset($q->created_at, $q->updated_at,$q->created_by, $q->updated_by);
                        $q->output_qty = $q->qty;
                        $q->mr_product_size_id = $q->size_id;
                        return $q;
                    });
                });

                $poWiseSumIn = DB::table('daily_productions as p')
                ->select("p.po_id",DB::raw("SUM(p.prod_qty) as prod_qty"))
                ->where('p.status','In')
                ->groupBy('p.po_id')
                ->pluck('prod_qty','po_id');

                $poWiseSumOut = DB::table('daily_productions as p')
                ->select("p.po_id",DB::raw("SUM(p.prod_qty) as prod_qty"))
                ->where('p.status','Out')
                ->where('p.mr_operation_type_id','!=',1)
                ->groupBy('p.po_id')
                ->pluck('prod_qty','po_id');

                $totalDailyProductionData = DB::table('daily_productions as p')
                ->leftJoin('pt_sewing_daily_line_targets as t','p.pt_daily_line_target_id', 't.id')
                ->where('p.mr_operation_type_id',2)
                ->where('p.status','Out')
                ->get();
               
            $getTarget = DB::table('pt_sewing_daily_line_targets')
                ->select('id','hr_unit_id', 'hr_floor_id', 'hr_line_id', 'production_date', 'hour', 'target_qty', 'number_worker', 'plan_target', 'monthly_target', 'act_hour', 'act_worker', 'line_Style_smv')
                ->where(['hr_unit_id'=>$request->unit_id, 'production_date'=>$request->production_date])
                ->where('opr_id', 2)
                ->orderBy('id','asc')
                ->get()
                ->keyBy('id');

            $getTarget = collect($getTarget)->map(function($q)use($floor, $line){
                $q->floor_name = $floor[$q->hr_floor_id]['hr_floor_name']??'';
                $q->line_name = $line[$q->hr_line_id]['hr_line_name']??'';
                return $q;
            });
            // dd($getTarget); 
            $targetId = collect($getTarget)->pluck('id');
          
            $prodQuery = DB::table('daily_productions as p')
                ->select('p.*','s.stl_smv', 's.production_smv', 's.stl_no', 'o.order_code', 'po.po_no','buyer.b_shortname')
                ->leftJoin('mr_style as s', 'p.stl_id', 's.stl_id')
                ->leftJoin('mr_order_entry as o', 'p.order_id', 'o.order_id')
                ->leftJoin('mr_purchase_order as po', 'p.po_id', 'po.po_id')
                ->leftJoin('mr_buyer as buyer','s.mr_buyer_b_id', 'buyer.b_id')
                ->whereIn('p.pt_daily_line_target_id', $targetId)
                ->where('p.mr_operation_type_id', 2);
           
            $getProduction = $prodQuery->get();

            $getProductionId = collect($getProduction)->unique('pt_daily_line_target_id')->pluck('pt_daily_line_target_id')->all();
            $styleNullId = array_diff($targetId->all(), $getProductionId);
            if(count($styleNullId)>0)
            {
              $getTarget = collect($getTarget)->whereNotIn('id', $styleNullId)->all();
            }
           
            $poWiseProd = collect($getProduction)->where('status', 'Out')->groupBy('po_id', true)->map(function($q){
                return $q->po_qty = collect($q)->sum('prod_qty')??0;
            });
            
        
           
            $productionDate = $request->production_date;
            $productionData = $getProduction;
          
            $detailsProData = collect($getProduction)->groupBy(function($item, $key)use($floor, $line, $color, $productionData, $getTarget, $poWiseProd,$productionDate,$poSizeQty,$poSizeQtyExists,$poWiseSumIn,$poWiseSumOut,$totalDailyProductionData){
                return $item->pt_daily_line_target_id.'-'.$item->po_id.'-'.$item->clr_id;
            })->map(function($q)use($floor, $line, $color, $productionData, $getTarget, $poWiseProd,$productionDate,$poSizeQty,$poSizeQtyExists,$poWiseSumIn,$poWiseSumOut,$totalDailyProductionData){
                $p = clone $q->first();
                
                unset($p->prod_qty, $p->washing_status, $p->created_by, $p->updated_at);
                $target = $getTarget[$p->pt_daily_line_target_id]??'';
               $p->clr_name = $color[$p->clr_id]->clr_name;
               $pro = collect($productionData)->where('pt_daily_line_target_id', $p->pt_daily_line_target_id)->where('po_id', $p->po_id)->where('clr_id', $p->clr_id);
               
               $p->in_qty = $pro->where('status', 'In')->pluck('prod_qty')->first()??0;
               $p->out_qty = $pro->where('status', 'Out')->pluck('prod_qty')->first()??0;

               $p->totalInQty = $poWiseSumIn[$p->po_id]??0;
               $p->totalInQty = (int) $p->totalInQty + (int) $p->in_qty;
               $p->totalOutQty = $poWiseSumOut[$p->po_id]??0;
               $p->totalOutQty = (int) $p->totalOutQty + (int) $p->out_qty;;
               $p->hour = $target->hour??'';
              // $p->shortQty = $p->out_qty-$p->in_qty;
              // $p->shortQty = $target->plan_target-$p->out_qty;
               $p->shortQty = $p->out_qty-$target->plan_target;
               $p->average = $p->in_qty!=0?number_format((float)(($p->out_qty/$p->in_qty)*100), 2, '.', ''):0;
              // number_format((float)((((float)$p->stl_smv*(float)$p->out_qty)/((int)$target->number_worker*(int)$target->hour))*100), 2, '.', '')
              // number_format((float)((((int)$target->number_worker*(int)$target->hour*60)/(float)$p->stl_smv)*0.8), 2, '.', '')
               //$p->average = $target->number_worker!=0? number_format((float)((((float)$p->out_qty* (float)$p->stl_smv)/((int)$target->number_worker*60))*100), 2, '.', ''):0;
            //    $p->average = $target->number_worker!=0 && $target->hour!=0 ? (((float)$p->stl_smv*(float)$p->out_qty)/((int)$target->number_worker*(int)$target->hour))*100:0;
            //    $p->targetEfficiency = $p->stl_smv!=0 ?(((int)$target->number_worker*(int)$target->hour*60)/(float)$p->stl_smv)*0.8:0;
            /*$p->average = $target->number_worker!=0 && $target->hour!=0 ? number_format((float)((((float)$p->stl_smv*(float)$p->out_qty)/((int)$target->number_worker*(int)$target->hour*60))*100), 2, '.', ''):0;
            $p->targetEfficiency = $p->stl_smv!=0 ?number_format((float)((((int)$target->number_worker*(int)$target->hour*60)/(float)$p->stl_smv)*0.8), 2, '.', ''):0;*/
            $stlSmv = $p->production_smv > 0?$p->production_smv:$target->line_Style_smv;
            // $p->average = $target->number_worker!=0 && $target->hour!=0 ? number_format((float)((((float)$stlSmv*(float)$p->out_qty)/((int)$target->act_worker*(float)$target->act_hour*60))*100), 2, '.', ''):0;
            $p->average = $target->act_worker!=0 && $target->act_hour!=0 ? number_format((float)((((float)$stlSmv*(float)$p->out_qty)/((int)$target->act_worker*(float)$target->act_hour*60))*100), 2, '.', ''):0;
        //   $wantedEfficiency = $target->line_Style_smv > 0?$target->line_Style_smv/100:0.8;
        //   $p->targetEfficiency = $p->stl_smv!=0 ?number_format((float)((((int)$target->number_worker*(float)$target->hour*60)/(float)$p->stl_smv)*$wantedEfficiency), 2, '.', ''):0;
               $p->countDay = count(collect($totalDailyProductionData)->where('order_id', $p->order_id)->where('po_id', $p->po_id)->where('clr_id', $p->clr_id)->where('clr_qty', $p->clr_qty)->where('stl_id', $p->stl_id)->all());
               $p->totalAllocatedTarget = $target->target_qty;
               $p->variation = $p->totalOutQty-$p->totalInQty;
          $p->targetEfficiency = $target->number_worker!=0 && $target->hour!=0 ?number_format((float)((((float) $target->target_qty* (float)$stlSmv)/((float)$target->number_worker*(float)$target->hour*60))*100), 2, '.', ''):0;
               
                return $p;
            });

            // dd($detailsProData, $getTarget);

         

            $dailyProductionStatusData = collect($getTarget)->sortBy('line_name')->groupBy('hr_floor_id', true)->map(function($f, $fk)use($floor, $line,$detailsProData){
                
                return collect($f)->map(function($l)use($floor, $line,$detailsProData){
                    $l->value = collect($detailsProData)->where('pt_daily_line_target_id', $l->id)->values();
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
            new DailyProductionStatusExcel($dailyProductionStatusData,$heading),
            'daily-production-status-report.xlsx'
        );
        
          
        } catch (\Throwable $th) {
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }
}
