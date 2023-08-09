<?php

namespace App\Http\Controllers\ProductionTracking;

use Illuminate\Http\Request;
use App\Models\Merch\Operation;
use App\Models\Merch\PoSizeQty;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use App\Models\ProductionTracking\Sewing\DailyProduction;
use App\Services\ProductionTracking\DailyProductionListService;

class DailyProductionControllerOld extends Controller
{
    public $productionService;

    public function __construct(DailyProductionListService $productionService)
    {
        $this->productionService = $productionService;
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data = [
            'units' => collect(unit_by_id())->whereNotIn('hr_unit_id', [4,5,9,16])->sortByDesc('hr_unit_name')->values(),
            'operation_types' => Operation::query()->select('opr_id', 'opr_name')->get(),
            'status' => ['in'=>'In', 'out'=>'Out'],
            'current_date' => now()->format('Y-m-d'),
            'floors' => collect(floor_by_id())->pluck('hr_floor_name', 'hr_floor_id')
        ];
        //return view('production_tracking.daily-production.index', compact('data'));
        return view('production.daily-production.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request)
    {
        $data['type'] = 'success';
        // dd($request->all());
        $turnOfSize = false;

        try {
            $oprId = $request->opr_id;
            $status = $request->status;

            if ((intval($oprId) == 2 || intval($oprId) == 3) && strtolower($status) == 'out') {
                $turnOfSize = true;
            }

            $floor = floor_by_id();
            $line = line_by_id();
            $color = material_color_by_id();
            
            if (!$turnOfSize) {
                $getSize = size_by_id();
                $poSizeQty = DB::table('mr_po_size_qty')->select('po_id', 'mr_product_size_id', 'qty')->get();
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
            } else {
                $poSizeQty = [];
            }

            $getDailyProductionAllData = DB::table('daily_productions')->get();

            if (!$turnOfSize) {
                $getPoSizeQtyExists = DB::table('daily_production_size')->get();
                $poSizeQtyExists = collect($getPoSizeQtyExists)->groupBy('production_id', true)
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
            } else {
                $getPoSizeQtyExists = [];
                $poSizeQtyExists = [];
            }
            
            // $poWiseSumIn = DB::table('daily_productions as p')
            //                 ->select("p.po_id",DB::raw("SUM(p.prod_qty) as prod_qty"))
            //                 ->where('p.status','In')
            //                 ->where('p.mr_operation_type_id', $request->opr_id)
            //                 ->where('p.prod_unit_id', $request->unit_id)
            //                 ->groupBy('p.po_id')
            //                 ->pluck('prod_qty','po_id');

            // $poWiseSumOut = DB::table('daily_productions as p')
            //                 ->select("p.po_id",DB::raw("SUM(p.prod_qty) as prod_qty"))
            //                 ->where('p.status','Out')
            //                 // ->where('p.mr_operation_type_id','!=',1)
            //                 ->where('p.mr_operation_type_id', $request->opr_id)
            //                 ->where('p.prod_unit_id', $request->unit_id)
            //                 ->groupBy('p.po_id')
            //                 ->pluck('prod_qty','po_id');

            $getTarget = DB::table('pt_sewing_daily_line_targets')
                            ->select('id','hr_unit_id', 'hr_floor_id', 'hr_line_id', 'production_date', 'hour', 'target_qty')
                            ->where(['hr_unit_id'=>$request->unit_id, 'production_date'=>$request->production_date])
                            ->where('opr_id', $request->opr_id)
                            ->orderBy('id','asc')
                            ->get()
                            ->keyBy('id');

            $getTarget = collect($getTarget)->map(function($q)use($floor, $line){
                $q->floor_name = $floor[$q->hr_floor_id]['hr_floor_name'] ?? '';
                $q->line_name = $line[$q->hr_line_id]['hr_line_name'] ?? '';

                return $q;
            });

            // dd($getTarget);
            $targetId = collect($getTarget)->pluck('id');
            $prodQuery = DB::table('daily_productions as p')
                            ->select('p.*', 's.stl_no', 'o.order_code', 'po.po_no')
                            ->leftJoin('mr_style as s', 'p.stl_id', 's.stl_id')
                            ->leftJoin('mr_order_entry as o', 'p.order_id', 'o.order_id')
                            ->leftJoin('mr_purchase_order as po', 'p.po_id', 'po.po_id')
                            ->whereIn('p.pt_daily_line_target_id', $targetId)
                            ->where('p.mr_operation_type_id', $request->opr_id);

            if($request->status == 'In') {
                $prodQuery->where('p.status', 'In');
            }

            if($request->status == 'Out') {
                $prodQuery->where('p.status', 'Out');
            }
           
            $getProduction = $prodQuery->get();
           
            $poWiseProd = collect($getProduction)->where('status', 'Out')->groupBy('po_id', true)->map(function($q){
                return $q->po_qty = collect($q)->sum('prod_qty')??0;
            });
            
            $status = $request->status;
            $operationId =$request->opr_id;
            $productionDate = $request->production_date;
            $productionData = $getProduction;
            $detailsProData = collect($getProduction)->groupBy(function($item, $key) use ($floor, $line, $color, $productionData, $getTarget, $status, $poWiseProd, $productionDate, $operationId, $poSizeQty, $poSizeQtyExists,$getDailyProductionAllData, $getPoSizeQtyExists) {
                return $item->pt_daily_line_target_id.'-'.$item->po_id.'-'.$item->clr_id;
            })->map(function($q) use ($floor, $line, $color, $productionData, $getTarget, $status, $poWiseProd, $productionDate, $operationId, $poSizeQty, $poSizeQtyExists,$getDailyProductionAllData, $getPoSizeQtyExists, $turnOfSize) {
                $p = clone $q->first();
                
                unset($p->prod_qty, $p->status, $p->washing_status, $p->created_by, $p->created_at, $p->updated_at);
                $target = $getTarget[$p->pt_daily_line_target_id] ?? '';
               
               // $p->po_size = $this->getPoSize($p->po_id,$p->id,$status,$operationId);
              // dd($status,$p->id);
              // $p->po_size = DB::table('daily_productions')->where('status',$status)->where('id', $p->id)->exists()?$this->getPoSize($p->po_id,$p->id):$this->getPoSizeinitail($p->po_id);
                if (!$turnOfSize) {
                    $p->po_size = collect($getDailyProductionAllData)->where('status',$status)->where('id', $p->id)->count() !=0 ? $this->getPoSize($p->po_id,$p->id, $getPoSizeQtyExists) : $poSizeQty[$q->po_id] ?? [];
                }
                
               
               // $p->po_size = DB::table('daily_productions')->where('status',$status)->where('id', $p->id)->exists()?$poSizeQtyExists[$p->id]??$poSizeQty[$q->po_id]:$poSizeQty[$q->po_id]??[];
              
                $p->clr_name = $color[$p->clr_id]->clr_name;
                $pro = collect($productionData)->where('pt_daily_line_target_id', $p->pt_daily_line_target_id)->where('po_id', $p->po_id)->where('clr_id', $p->clr_id);
                
                $p->in_qty = $pro->where('status', 'In')->pluck('prod_qty')->first() ?? 0;
                $p->out_qty = $pro->where('status', 'Out')->pluck('prod_qty')->first() ?? 0;
              // $p->po_status = DB::table('daily_productions')->where('status',$status)->where('id', $p->id)->exists()?$p->po_status:$p->po_status='0';
              
                $p->po_status = collect($getDailyProductionAllData)->where('status', $status)->where('id', $p->id)->count() != 0 ?$p->po_status:$p->po_status = '0'; 
            

                if($status === 'Out' && $operationId == 1 ) {
                    $poSumOut = collect($getDailyProductionAllData)
                    ->where('hr_unit_id',$p->hr_unit_id)
                    ->where('stl_id',$p->stl_id)
                    ->where('order_id',$p->order_id)
                    ->where('po_id',$p->po_id)
                    ->where('clr_id',$p->clr_id)
                    ->where('mr_operation_type_id',1)
                    ->where('status','Out')
                    ->sum('prod_qty');

                    $p->wpInQty = $p->clr_qty;
                    $p->totalQty = $poSumOut ?? 0;
                    $p->wp = (int) $p->wpInQty - $p->totalQty;
                    $p->in_qty= $p->totalQty;
                }

                if($status==='Out' && $operationId != 1 ) {
                    $poSumOut = collect($getDailyProductionAllData)
                    ->where('hr_unit_id',$p->hr_unit_id)
                    ->where('stl_id',$p->stl_id)
                    ->where('order_id',$p->order_id)
                    ->where('po_id',$p->po_id)
                    ->where('clr_id',$p->clr_id)
                    ->where('mr_operation_type_id',$operationId)
                    ->where('status','Out')
                    ->sum('prod_qty');

                    $poSumIn = collect($getDailyProductionAllData)
                    ->where('hr_unit_id',$p->hr_unit_id)
                    ->where('stl_id',$p->stl_id)
                    ->where('order_id',$p->order_id)
                    ->where('po_id',$p->po_id)
                    ->where('clr_id',$p->clr_id)
                    ->where('mr_operation_type_id',$operationId)
                    ->where('status','In')
                    ->sum('prod_qty');

                    $p->wpInQty = $poSumIn ?? 0;
                    $p->in_qty = $p->wpInQty;
                    $p->wp = (int) $p->wpInQty -  $p->out_qty;
                    $p->totalQty = $poSumOut ?? 0;
                    $p->deletable = ($p->in_qty == 0 && $p->out_qty == 0) ? true : false;
                }

                if($status === 'In' && $operationId != 1) {
                // $p->out_qty = DB::table('daily_productions as p')
                // ->leftJoin('pt_sewing_daily_line_targets as dlt', 'p.pt_daily_line_target_id', 'dlt.id')
                // ->where(['p.status'=>'Out', 'dlt.production_date'=> $productionDate,'p.po_id'=>$p->po_id,'p.pt_daily_line_target_id'=>$p->pt_daily_line_target_id])
                // ->sum('prod_qty');

                $poSumIn = collect($getDailyProductionAllData)
                    ->where('hr_unit_id',$p->hr_unit_id)
                    ->where('stl_id',$p->stl_id)
                    ->where('order_id',$p->order_id)
                    ->where('po_id',$p->po_id)
                    ->where('clr_id',$p->clr_id)
                    ->where('mr_operation_type_id',$operationId)
                    ->where('status','In')
                    ->sum('prod_qty');
                    
                    $p->out_qty = 0;
                    $p->wpInQty = $p->in_qty;  
                    $p->wp =  $p->in_qty - $p->out_qty;
                    $p->totalQty = $poSumIn ?? 0;
                }

                $prodQty = $poWiseProd[$p->po_id] ?? 0;
                $p->remaining_qty = $p->clr_qty - $prodQty;
                $p->washing_status = $pro->where('status', 'In')->pluck('washing_status')->first() ?? '';

                return $p;
            });
            // dd($detailsProData, $getTarget);
            $prodData = collect($getTarget)->groupBy('hr_floor_id', true)->map(function($f, $fk) use ($floor, $line, $detailsProData){
                return collect($f)->map(function($l) use ($floor, $line,$detailsProData) {
                    $l->value = collect($detailsProData)->where('pt_daily_line_target_id', $l->id)->values();
                    $l->floor_name = $floor[$l->hr_floor_id]['hr_floor_name'];
                    $l->line_name = $line[$l->hr_line_id]['hr_line_name'];
                    $l->in_qty = collect($l->value)->sum('in_qty') ?? 0;
                    $l->out_qty = collect($l->value)->sum('out_qty') ?? 0;
                    $totalCount = count($l->value);
                    $l->row_count = $totalCount > 1 ? $totalCount + 2 : $totalCount + 1;

                    return $l;
                });

            });

            $data['value'] = $prodData;
            return response()->json($data);
        } catch (\Exception $e) {
            $data['type'] = 'error';
            $data['message'] = $e->getMessage();
            return response()->json($data);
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
        return $this->productionService->storeProcess($request);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        return DailyProduction::find($id);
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
        return $this->productionService->updateProcess($request);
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

    public function getPo(Request $request)
    {
        // dd($request);

        $data['type'] = 'success';
        $turnOfSize = false;
        try {

            // dd($request->all());
            $color = material_color_by_id();
            $country = country_by_id();
            $unitId = $request['input']['unit_id'];
            $start_date = date('Y-m-d', strtotime('-3 month'));
            $end_date = date('Y-m-d', strtotime('+8 months'));
            $oprId = $request['input']['opr_id'];
            $status = $request['input']['status'];
            if ((intval($oprId) == 2 || intval($oprId) == 3) && strtolower($status) == 'out') {
                $turnOfSize = true;
            }
            $getPoIds = [];
            $poSizeQty = [];
            if (!$turnOfSize) {
                $getSize = size_by_id();
                $poSizeQty = DB::table('mr_po_size_qty')->select('po_id', 'mr_product_size_id', 'qty')->get();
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
            }

            // $poWiseSumIn = DB::table('daily_productions as p')
            //                 //->leftJoin('pt_sewing_daily_line_targets as dlt', 'p.pt_daily_line_target_id', 'dlt.id')
            //                 ->select("p.po_id",DB::raw("SUM(p.prod_qty) as prod_qty"))
            //                 ->where('p.status','In')
            //                 ->where('p.mr_operation_type_id', $oprId)
            //                 ->where('p.prod_unit_id', $request->unit_id)
            //                 ->groupBy('p.po_id')
            //                 ->pluck('prod_qty','po_id');

            // $poWiseSumOut = DB::table('daily_productions as p')
            //                 ->select("p.po_id",DB::raw("SUM(p.prod_qty) as prod_qty"))
            //                 ->where('p.status','Out')
            //                 ->where('p.mr_operation_type_id', $oprId)
            //                 ->where('p.prod_unit_id', $request->unit_id)
            //                 ->groupBy('p.po_id')
            //                 ->pluck('prod_qty','po_id');

            $getDailyProductionAllData = DB::table('daily_productions')->get();

            if((int)$oprId == 2 || (int)$oprId == 3 || (int)$oprId == 9) {
                if((int)$oprId == 2)
                {
                    $operaId = [1];
                }
                elseif((int)$oprId == 9)
                {
                    $operaId = [2];
                }
                elseif((int)$oprId == 3)
                {
                    $operaId = [9,2];
                }
                else{
                    $operaId = [2];
                }
                $getPoIds = $this->getProductionPo($request['input'], $operaId);
            }
            $poIds = collect($request['data']['value'])->pluck('po_id')->values();

            $getStyle = DB::table('mr_style')
                ->select('stl_no', 'stl_id', 'mr_buyer_b_id')
                //->pluck('stl_no', 'stl_id');
                ->get()
                ->keyBy('stl_id');
             
            $query = DB::table('mr_purchase_order as p')
                ->select('p.po_id', 'p.po_no', 'p.po_qty as clr_qty', 'p.po_delivery_country', 'p.clr_id', 'p.po_ex_fty', 'o.order_id', 'o.order_code','o.mr_style_stl_id as stl_id', 'o.unit_id as hr_unit_id', 'p.remarks', 'p.created_at')
                ->leftJoin('mr_order_entry as o', 'o.order_id', 'p.mr_order_entry_order_id');
                //->leftJoin('mr_style as s', 'o.mr_style_stl_id', 's.stl_id')
                // ->where('o.unit_id', $unitId);
            
            if((int)$oprId == 1) {
                $query->whereBetween('p.po_ex_fty', [$start_date, $end_date]);
            } elseif((int)$oprId == 2 || (int)$oprId == 3 || (int)$oprId == 9 ) {
                $query->whereIn('p.po_id', $getPoIds);
            }

            if($poIds != '') {
                $query->whereNotIn('p.po_id', $poIds);
            }

            $getPo = $query->get();
          
            $getPo = collect($getPo)->map(function($q) use ($color, $country, $oprId, $status, $poSizeQty, $getStyle, $turnOfSize,$getDailyProductionAllData) {
                $style = $getStyle[$q->stl_id] ?? '';
                $q->stl_no = $style->stl_no ?? '';
                $q->clr_name = $color[$q->clr_id]->clr_name;
                $b_id = $style->mr_buyer_b_id ?? '';

                if ($b_id == '49' && $q->created_at < '2023-05-29 00:00:00') {
                    $color = explode('(', $q->remarks);
                    $q->clr_name = $color[1]??$q->remarks;
                }

                $q->country_name = $country[$q->po_delivery_country]->cnt_name;
                $q->id = '';
                
                if (!$turnOfSize) {
                    $q->po_size = $poSizeQty[$q->po_id] ?? [];
                } else {
                    $q->po_size = [];
                }
                
                $q->po_status = '0';
                $q->in_qty = 0;
                $q->out_qty = 0;
                $q->remaining_qty = 0;
                $q->mr_operation_type_id = $oprId;
                $q->pt_daily_line_target_id = null;
                $q->washing_status = null;

                if($status === 'Out' && $oprId == 1 ) {

                    $poSumOut = collect($getDailyProductionAllData)
                    ->where('hr_unit_id',$q->hr_unit_id)
                    ->where('stl_id',$q->stl_id)
                    ->where('order_id',$q->order_id)
                    ->where('po_id',$q->po_id)
                    ->where('clr_id',$q->clr_id)
                    ->where('mr_operation_type_id',1)
                    ->where('status','Out')
                    ->sum('prod_qty');

                    $q->wpInQty = $q->clr_qty;
                    $q->totalQty = $poSumOut ?? 0;
                    $q->wp = (int)  $q->wpInQty - $q->out_qty;
                    $q->in_qty=  $q->totalQty;
                }

                if($status === 'Out' && $oprId != 1 ) {

                    $poSumOut = collect($getDailyProductionAllData)
                    ->where('hr_unit_id',$q->hr_unit_id)
                    ->where('stl_id',$q->stl_id)
                    ->where('order_id',$q->order_id)
                    ->where('po_id',$q->po_id)
                    ->where('clr_id',$q->clr_id)
                    ->where('mr_operation_type_id',$oprId)
                    ->where('status','Out')
                    ->sum('prod_qty');

                    $poSumIn = collect($getDailyProductionAllData)
                    ->where('hr_unit_id',$q->hr_unit_id)
                    ->where('stl_id',$q->stl_id)
                    ->where('order_id',$q->order_id)
                    ->where('po_id',$q->po_id)
                    ->where('clr_id',$q->clr_id)
                    ->where('mr_operation_type_id',$oprId)
                    ->where('status','In')
                    ->sum('prod_qty');

                    $q->wpInQty = $poSumIn ?? 0;
                    $q->in_qty = $q->wpInQty;
                    $q->wp = (int) $q->wpInQty -  $q->out_qty;
                    $q->totalQty = $poSumOut ?? 0;
                }

                if($status === 'In' && $oprId != 1) {
                    $poSumIn = collect($getDailyProductionAllData)
                    ->where('hr_unit_id',$q->hr_unit_id)
                    ->where('stl_id',$q->stl_id)
                    ->where('order_id',$q->order_id)
                    ->where('po_id',$q->po_id)
                    ->where('clr_id',$q->clr_id)
                    ->where('mr_operation_type_id',$oprId)
                    ->where('status','In')
                    ->sum('prod_qty');

                    $q->out_qty = 0;
                    $q->wpInQty = $q->in_qty;  
                    $q->wp = $q->in_qty - $q->out_qty;
                    $q->totalQty =  $poSumIn ?? 0;
                }

                return $q;
            });

            $data['value'] = $getPo;
           
            return response()->json($data);
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
            $data['type'] = 'error';
            return response()->json($data);
        }
    }

    public function getProductionPo($value, $oprId)
    {
        /*$targetId = DB::table('pt_sewing_daily_line_targets')
            ->select('id')
            ->where(['hr_unit_id'=>$value['unit_id'], 'production_date'=>$value['production_date']])
            ->where('opr_id', $oprId)
            ->pluck('id');*/
           // dd($value['opr_id']);
            /*$getDailyProd = DB::table('mr_po_operation_n_cost');
            $getDailyProdSql = $getDailyProd->toSql();*/

            $query = DB::table('daily_productions as p')
            ->leftJoin('mr_po_operation_n_cost as o', 'o.po_id', 'p.po_id')
            /*->leftjoin(DB::raw('(' . $getDailyProdSql. ') AS o'), function($join) use ($getDailyProd) {
                $join->on('o.po_id', 'p.po_id')->addBinding($getDailyProd->getBindings());
            })*/
            ->select('p.po_id','o.mr_operation_opr_id')
            ->when($value['opr_id'] == 9, function ($q) {
                return $q->where('o.mr_operation_opr_id', 9);
            })
           ->whereIn('p.mr_operation_type_id', $oprId)
           ->whereNotIn('p.mr_operation_type_id', [$value['opr_id']]);
           return $query->pluck('p.po_id');

    }

    public function getPoSize($poId,$productionId,$getPoSizeQtyExists)
    {
       $getSize = size_by_id();
       
          
         if(!(collect($getPoSizeQtyExists)->where('po_id', $poId)->where('production_id', $productionId)->count()!=0))
         { 
         $poSizeQty = PoSizeQty::getPoSizeQtyPoIdWise($poId);
  
         $poSizeQty = collect($poSizeQty)->map(function ($q) use ($getSize) {
                $q->size_name =
                    $getSize[$q->mr_product_size_id]->mr_product_pallete_name ??
                    "";
                    unset($q->created_at, $q->updated_at);
                $q->output_qty = 0;
                $q->po_qty = $q->qty;
                return $q;
            });
          
          return collect($poSizeQty)->keyBy("mr_product_size_id");
          }
          else 
          {
                  $poSizeQty = collect($getPoSizeQtyExists)->where('po_id', $poId)->where('production_id', $productionId)->all();
                  $poSizeQty = collect($poSizeQty)->map(function ($q) use ($getSize) {
                   $q->mr_product_size_id = $q->size_id;
                   $q->size_name =
                       $getSize[$q->mr_product_size_id]->mr_product_pallete_name ??
                       "";
                       unset($q->created_at, $q->updated_at,$q->created_by, $q->updated_by);
                   $q->output_qty = $q->qty;
                   $q->mr_product_size_id = $q->size_id;
       
                   return $q;
                 
               });
           return collect($poSizeQty)->keyBy("mr_product_size_id");
          }
      
    }
    public function getPoSizeinitail($poId)
    {
       
        $getSize = size_by_id();

        $poSizeQty = PoSizeQty::getPoSizeQtyPoIdWise($poId);

        $poSizeQty = collect($poSizeQty)->map(function ($q) use ($getSize) {
               $q->size_name =
                   $getSize[$q->mr_product_size_id]->mr_product_pallete_name ??
                   "";
                   unset($q->created_at, $q->updated_at);
               $q->output_qty = 0;
               $q->po_qty = $q->qty;
               return $q;
           });
         
         return collect($poSizeQty)->keyBy("mr_product_size_id");
    }

    public function deletePos(Request $request)
    {
        $data = [
            'type' => 'error',
            'message' => 'Something went wrong'
        ];

        DB::beginTransaction();

        try {
            $pos = [];
            $lines = [];
            $requestData = $request->all();

            collect($requestData['pos'])->map(function($req) use (&$pos, &$lines) {
                $pos[] = $req['po_id'];
                $lines[] = $req['line_id'];
            });

            $productionIds = DB::table('daily_productions')->select('id')
                ->where('prod_unit_id', $request->unit_id)
                ->where('status', $request->status)
                ->where('prod_date', $request->production_date)
                ->where('prod_qty', 0)
                ->where('mr_operation_type_id', $request->opr_id)
                ->whereIn('po_id', $pos)
                ->whereIn('pt_daily_line_target_id', $lines)->get()->pluck('id')->toArray();
            
            $deleted = DailyProduction::whereIn('id', $productionIds)->delete();

            if (!$deleted) {
                DB::rollBack();
            }

            DB::commit();

            $data['type'] = 'success';
            $data['message'] = 'Blank POs are successfully deleted.';

            return $data;
        } catch (\Exception $e) {
            DB::rollBack();

            Log::debug($e->getMessage());

            return $data;
        }
        
    }
   
}
