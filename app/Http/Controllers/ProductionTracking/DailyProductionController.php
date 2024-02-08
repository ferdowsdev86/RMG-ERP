<?php

namespace App\Http\Controllers\ProductionTracking;

use App\Exceptions\UserDisplayableException;
use App\Http\Controllers\Controller;
use App\Models\Merch\Operation;
use App\Models\Merch\PoSizeQty;
use App\Models\ProductionTracking\ProductionOutputAction;
use App\Models\ProductionTracking\Sewing\DailyLineTarget;
use App\Models\ProductionTracking\Sewing\DailyProduction;
use App\Services\ProductionTracking\DailyProductionListService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class DailyProductionController extends Controller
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
        if(auth()->user()->can('Daily Production Create')){
            $saveFlag = 1;
        }else{
            $saveFlag = 0;
        }
        $data = [
            'units' => collect(unit_by_id())->whereNotIn('hr_unit_id', [4,5,9,16])->sortByDesc('hr_unit_name')->values(),
            // 'operation_types' => Operation::query()->select('opr_id', 'opr_name')->whereIn('opr_id', [1,2,3,9])->orderBy('opr_id', 'asc')->get(),
            // 'status' => ['in'=>'In', 'out'=>'Out'],
            'current_date' => now()->format('Y-m-d'),
            'floors' => collect(floor_by_id())->pluck('hr_floor_name', 'hr_floor_id'),
            'save_flag' => $saveFlag
        ];
        if($saveFlag == 1){
            $data['operation_types'] = Operation::query()->select('opr_id', 'opr_name')->whereIn('opr_id', [1,2,3,9])->orderBy('opr_id', 'asc')->get();
            $data['status'] = ['in'=>'In', 'out'=>'Out'];
        }else{
            $data['operation_types'] = Operation::query()->select('opr_id', 'opr_name')->whereIn('opr_id', [2])->orderBy('opr_id', 'asc')->get();
            $data['status'] = ['in'=>'In'];
        }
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
            }
            // $getDailyProductionAllData = DB::table('daily_productions')->get();
            $getDailyProductionAllData = DB::table('daily_productions as p')
            ->leftJoin('pt_sewing_daily_line_targets as t','p.pt_daily_line_target_id', 't.id')
                    ->select('p.id', 'p.hr_unit_id', 'p.stl_id', 'p.order_id', 'p.mr_operation_type_id', 'p.po_id', 'p.clr_id', 'p.prod_qty', 'p.status', DB::raw("CONCAT_WS('-',t.hr_line_id, p.hr_unit_id, p.po_id, p.clr_id, p.mr_operation_type_id) as group_key"))
                    ->where('p.prod_date', '<=', $request->production_date)
                    ->get();
                  
            $groupProdSum = [];
            if($oprId == 1){
                $groupProdSum['Out'] = collect($getDailyProductionAllData)->where('mr_operation_type_id',1)->where('status','Out')->groupBy('group_key', true)->map(function($q){
                    return $q->sum('prod_qty')??0;
                });
            }else{
                $groupProdSum['In'] = collect($getDailyProductionAllData)->where('status','In')->groupBy('group_key', true)->map(function($q){
                        return $q->sum('prod_qty')??0;
                    });

                if($status == 'Out'){
                    $groupProdSum['Out'] = collect($getDailyProductionAllData)->where('status','Out')
                    ->groupBy('group_key', true)->map(function($q){
                        return $q->sum('prod_qty')??0;
                    });
                }
            }

            $target = DB::table('pt_sewing_daily_line_targets')
                            ->select('id','hr_unit_id', 'hr_floor_id', 'hr_line_id', 'production_date', 'hour', 'target_qty')
                            ->where(['hr_unit_id'=>$request->unit_id, 'production_date'=>$request->production_date])
                            ->where('opr_id', $request->opr_id)
                            ->orderBy('id','asc')
                            ->get();

            $getTarget = $target->keyBy('id');

            $hrLines = $target->pluck('hr_line_id')->toArray();

            $floors = DB::table('hr_line')->select('hr_line_floor_id', 'hr_line_id')->whereIn('hr_line_id', $hrLines)->get()->keyBy('hr_line_id')->toArray();
            // dd($floors);

            $getTarget = collect($getTarget)->map(function($q)use($floor, $line, $floors) {
                $q->floor_name = $floor[$floors[$q->hr_line_id]->hr_line_floor_id]['hr_floor_name'] ?? '';
                $q->line_name = $line[$q->hr_line_id]['hr_line_name'] ?? '';
                $q->serial = $line[$q->hr_line_id]['serial'] ?? '';

                return $q;
            })->sortBy('serial');

            // dd($getTarget);
            $targetId = collect($getTarget)->pluck('id');
            $prodQuery = DB::table('daily_productions as p')
                            ->select('p.*', 's.stl_no', 'o.order_code', 'po.po_no','t.hr_line_id')
                            ->leftJoin('mr_style as s', 'p.stl_id', 's.stl_id')
                            ->leftJoin('mr_order_entry as o', 'p.order_id', 'o.order_id')
                            ->leftJoin('mr_purchase_order as po', 'p.po_id', 'po.po_id')
                            ->leftJoin('pt_sewing_daily_line_targets as t','p.pt_daily_line_target_id', 't.id')
                            ->whereIn('p.pt_daily_line_target_id', $targetId)
                            ->where('p.mr_operation_type_id', $request->opr_id);

            if($request->status == 'In') {
                $prodQuery->where('p.status', 'In');
            }

            if($request->status == 'Out') {
                $prodQuery->where('p.status', 'Out');
            }
           
            $getProduction = $prodQuery->get();
            $poIds2ChkAlreadyLocked = $getProduction->pluck('po_id')->toArray();

            $lockPo = DB::table('daily_productions as dp')
                ->select('pt.hr_line_id','dp.po_id', 'dp.prod_date', DB::raw("CONCAT_WS('-',dp.po_id, dp.pt_daily_line_target_id) as key_prod"), DB::raw("CONCAT_WS('-',dp.po_id, pt.hr_line_id) as po_line_key"))
                ->leftJoin('pt_sewing_daily_line_targets as pt', 'pt.id', 'dp.pt_daily_line_target_id')
                // ->where('dp.prod_date', '<',  $request->production_date)
                ->whereIn('po_id', $poIds2ChkAlreadyLocked)
                ->where('dp.out_status', 1)
                ->get()
                ->keyBy('po_line_key');
            // dd($lockPo);

            $maxProductionDates = null;
            if($request->status == 'Out') {
                $pos = [];
                $lines = [];
                collect($getProduction)->map(function ($dp) use (&$pos, &$lines) {
                    $pos[] = $dp->po_id;
                    $lines[] = $dp->hr_line_id;
                });

                $maxProductionDates = DB::table('daily_productions as dp')
                    ->select('pt.hr_line_id', 'dp.po_id', DB::raw('MAX(dp.prod_date) as last_production_at'), DB::raw("CONCAT_WS('-',pt.hr_line_id, dp.po_id) as group_key"))
                    ->join('pt_sewing_daily_line_targets as pt', 'pt.id', 'dp.pt_daily_line_target_id')
                    ->where('dp.mr_operation_type_id', $request->opr_id)
                    ->whereIn('dp.po_id', $pos)
                    ->whereIn('pt.hr_line_id', $lines)
                    ->groupBy("group_key")->get()->keyBy('group_key');
            }
            
           
            $poWiseProd = collect($getProduction)->where('status', 'Out')->groupBy('po_id', true)->map(function($q){
                return $q->po_qty = collect($q)->sum('prod_qty')??0;
            });
            
            $status = $request->status;
            $operationId =$request->opr_id;
            $productionDate = $request->production_date;
            $productionData = $getProduction;
            $poIds = collect($getProduction)->pluck('po_id')->unique();
            if (!$turnOfSize) {
                $getPoSizeQtyExists = DB::table('daily_production_size')->whereIn('po_id', $poIds)->get();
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
            if (!$turnOfSize) {
                $poSizeQty = DB::table('mr_po_size_qty')->select('po_id', 'mr_product_size_id', 'qty')->whereIn('po_id', $poIds)->get();
                $poSizeQty = collect($poSizeQty)
                    ->groupBy('po_id', true)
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
            if($request->status == 'Out' && (intval($oprId) == 2)) {
                $productionIds = collect($getProduction)->pluck('id');
                $lineLoading = DB::table('daily_production_target as pt')
                        ->select('t.id as target_id', 'p.line', 'p.order_no', 'p.po_no', 't.plan_date', 't.plan_target', 'pt.production_id')
                        ->join('line_loading_target as t', 'pt.target_id', 't.id')
                        ->join('line_loading_plan as p', 't.line_loading_id', 'p.id')
                        ->whereIn('pt.production_id', $productionIds)
                        ->get()
                        ->groupBy('production_id', true);
            }else{
                $lineLoading = [];
            }
            $detailsProData = collect($getProduction)->groupBy(function($item, $key) use ($floor, $line, $color, $productionData, $getTarget, $status, $poWiseProd, $productionDate, $operationId, $poSizeQty, $poSizeQtyExists,$getDailyProductionAllData, $groupProdSum, $getPoSizeQtyExists, $lineLoading) {
                return $item->pt_daily_line_target_id.'-'.$item->po_id.'-'.$item->clr_id;
            })->map(function($q) use ($floor, $line, $color, $productionData, $getTarget, $status, $poWiseProd, $productionDate, $operationId, $poSizeQty, $poSizeQtyExists,$getDailyProductionAllData, $groupProdSum, $getPoSizeQtyExists, $turnOfSize, $lineLoading, $maxProductionDates, $lockPo) {
                $p = clone $q->first();
                
                if (!is_null($maxProductionDates)) {
                    $maxProdDate = $maxProductionDates[$p->hr_line_id . "-" . $p->po_id] ?? "";
                
                    $p->last_production_date = $maxProdDate->last_production_at;
                    $p->closable = false; // ability to not show in wip report
                    if ($maxProdDate->last_production_at == $p->prod_date) {
                        $p->closable = true;    
                    }
                }
                
                
                unset($p->prod_qty, $p->status, $p->washing_status, $p->created_by, $p->created_at, $p->updated_at);
                $target = $getTarget[$p->pt_daily_line_target_id] ?? '';
               
               // $p->po_size = $this->getPoSize($p->po_id,$p->id,$status,$operationId);
              // dd($status,$p->id);
              // $p->po_size = DB::table('daily_productions')->where('status',$status)->where('id', $p->id)->exists()?$this->getPoSize($p->po_id,$p->id):$this->getPoSizeinitail($p->po_id);
                if (!$turnOfSize) {
                    $p->po_size = collect($getDailyProductionAllData)->where('status',$status)->where('id', $p->id)->count() !=0 ? $this->getPoSize($p->po_id,$p->id, $getPoSizeQtyExists) : $poSizeQty[$q->po_id] ?? [];
                }
                
               
               // $p->po_size = DB::table('daily_productions')->where('status',$status)->where('id', $p->id)->exists()?$poSizeQtyExists[$p->id]??$poSizeQty[$q->po_id]:$poSizeQty[$q->po_id]??[];
                $p->lock_status = isset($lockPo[$p->po_id . '-' . $p->hr_line_id]) ? $lockPo[$p->po_id . '-' . $p->hr_line_id]->prod_date : false;
                $p->clr_name = $color[$p->clr_id]->clr_name;
                $pro = collect($productionData)->where('pt_daily_line_target_id', $p->pt_daily_line_target_id)->where('po_id', $p->po_id)->where('clr_id', $p->clr_id);
                
                $p->in_qty = $pro->where('status', 'In')->pluck('prod_qty')->first() ?? 0;
                $p->out_qty = $pro->where('status', 'Out')->pluck('prod_qty')->first() ?? 0;
              // $p->po_status = DB::table('daily_productions')->where('status',$status)->where('id', $p->id)->exists()?$p->po_status:$p->po_status='0';
              
                $p->po_status = collect($getDailyProductionAllData)->where('status', $status)->where('id', $p->id)->count() != 0 ?$p->po_status:$p->po_status = '0';
                // 
                if($status === 'Out' && $operationId == 2 ) {
                    if(isset($lineLoading[$p->id])){
                        $p->line_loading_plan_target = collect($lineLoading[$p->id])->map(function($s){
                            return collect($s)->except(['production_id']);
                        })->values();
                    }else{
                        $p->line_loading_plan_target = [];
                    }
                }
              
                $sum_key = $p->hr_line_id.'-'.$p->hr_unit_id.'-'.$p->po_id.'-'.$p->clr_id.'-'.$operationId;
                if($status === 'Out' && $operationId == 1 ) {
                    /*$poSumOut = collect($getDailyProductionAllData)
                    ->where('hr_unit_id',$p->hr_unit_id)
                    ->where('stl_id',$p->stl_id)
                    ->where('order_id',$p->order_id)
                    ->where('po_id',$p->po_id)
                    ->where('clr_id',$p->clr_id)
                    ->where('mr_operation_type_id',1)
                    ->where('status','Out')
                    ->sum('prod_qty');*/

                    $p->wpInQty = $p->clr_qty;
                    // $p->totalQty = $poSumOut ?? 0;
                    $p->totalQty = $groupProdSum['Out'][$sum_key]??0;
                    $p->wp = (int) $p->wpInQty - $p->totalQty;
                    $p->in_qty= $p->totalQty;
                }

                if( $operationId != 1 ) {
                    /*$poSumOut = collect($getDailyProductionAllData)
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
                    ->sum('prod_qty');*/

                    // $p->wpInQty = $poSumIn ?? 0;
                    if($status==='Out'){
                        $p->wpInQty = $groupProdSum['In'][$sum_key]??0;
                        $p->in_qty = $p->wpInQty;
                    
                        $p->totalQty = $groupProdSum['Out'][$sum_key]??0;
                        $p->wp = (int) $p->wpInQty -  $p->totalQty;
                    }
                    // $p->totalQty = $poSumOut ?? 0;
                    $p->deletable = ($p->in_qty == 0 && $p->out_qty == 0) ? true : false;
                }

                if($status === 'In' && $operationId != 1) {
                // $p->out_qty = DB::table('daily_productions as p')
                // ->leftJoin('pt_sewing_daily_line_targets as dlt', 'p.pt_daily_line_target_id', 'dlt.id')
                // ->where(['p.status'=>'Out', 'dlt.production_date'=> $productionDate,'p.po_id'=>$p->po_id,'p.pt_daily_line_target_id'=>$p->pt_daily_line_target_id])
                // ->sum('prod_qty');

                /*$poSumIn = collect($getDailyProductionAllData)
                    ->where('hr_unit_id',$p->hr_unit_id)
                    ->where('stl_id',$p->stl_id)
                    ->where('order_id',$p->order_id)
                    ->where('po_id',$p->po_id)
                    ->where('clr_id',$p->clr_id)
                    ->where('mr_operation_type_id',$operationId)
                    ->where('status','In')
                    ->sum('prod_qty');*/
                    
                    $p->out_qty = 0;
                    $p->wpInQty = $p->in_qty;  
                    $p->wp =  $p->in_qty - $p->out_qty;
                    // $p->totalQty = $poSumIn ?? 0;
                    $p->totalQty = $groupProdSum['In'][$sum_key]??0;
                }

                $prodQty = $poWiseProd[$p->po_id] ?? 0;
                $p->remaining_qty = $p->clr_qty - $prodQty;
                $p->washing_status = $pro->where('status', 'In')->pluck('washing_status')->first() ?? '';

                return $p;
            });
            // dd($detailsProData, $getTarget);
            $prodData = collect($getTarget)->sortBy('serial')->groupBy('hr_floor_id', true)->map(function($f, $fk) use ($floor, $line, $detailsProData, $floors) {
                return collect($f)->map(function($l) use ($floor, $line, $detailsProData, $floors) {
                    $l->value = collect($detailsProData)->where('pt_daily_line_target_id', $l->id)->values();
                    $l->floor_name = $floor[$floors[$l->hr_line_id]->hr_line_floor_id]['hr_floor_name'] ?? '';
                    // $l->floor_name = $floor[$l->hr_floor_id]['hr_floor_name'];
                    $l->line_name = $line[$l->hr_line_id]['hr_line_name'];
                    $l->in_qty = collect($l->value)->sum('in_qty') ?? 0;
                    $l->out_qty = collect($l->value)->sum('out_qty') ?? 0;
                    $totalCount = count($l->value);
                    $l->row_count = $totalCount > 1 ? $totalCount + 2 : $totalCount + 1;
                    return $l;
                })->values();
            })->values();
            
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
        $data['type'] = 'success';
        $turnOfSize = false;
        try {
            if (!$request->has('input')) {
                throw new UserDisplayableException('Bad requrest with out input.');
            }

            if (!isset($request->input['production_date'])) {
                throw new UserDisplayableException('Production Date Required.');
            }

            $color = material_color_by_id();
            $country = country_by_id();
            $unitId = $request['input']['unit_id'];
            $start_date = date('Y-m-d', strtotime('-12 month'));
            $end_date = date('Y-m-d', strtotime('+1 months'));
            $oprId = $request['input']['opr_id'];
            $status = $request['input']['status'];
            $lineId = $request['data']['hr_line_id'];
            $poIds = collect($request['data']['value'])->pluck('po_id')->values();
            $lineLoadingPlan = [];
            // get po Id
            if((int)$oprId == 1) {
                $query = DB::table('mr_purchase_order as p')
                            //->select('p.po_id', 'p.po_no', 'p.po_qty as clr_qty', 'p.po_delivery_country', 'p.clr_id', 'p.po_ex_fty', 'o.order_id', 'o.order_code','o.mr_style_stl_id as stl_id', 'o.unit_id as hr_unit_id', 'p.remarks', 'p.created_at')
                            ->select('p.po_id', 'p.mr_order_entry_order_id as order_id', 'p.po_no', 'p.po_qty as clr_qty', 'p.po_delivery_country', 'p.clr_id', 'p.po_ex_fty', 'p.remarks', 'p.created_at');
                            // ->leftJoin('mbmcomm.export_child_po_info as expo', 'expo.mr_purchase_order_id', 'p.po_id')
                            // ->leftJoin('mbmcomm.export_master as em', 'em.id', 'expo.export_master_id')
                            // ->leftJoin('mr_order_entry as o', 'o.order_id', 'p.mr_order_entry_order_id')
                            // ->where('p.export_status', '!=', 1)
                            // ->where('em.ex_factory_date', '>', $request->input['production_date'])
                            // ->orWhereNull('em.ex_factory_date')
                            
                if($poIds != '') {
                    $query->whereNotIn('p.po_id', $poIds);
                }
                if (!$request->has('search') || $request->search['req_type'] == null) {
                    $query = $query->whereBetween('p.po_ex_fty', [$start_date, $end_date]);
                    $getPo = $query->limit(10)->get();
                } else {
                    $query = $query->leftJoin('mr_order_entry as o', 'o.order_id', 'p.mr_order_entry_order_id')->leftJoin('mr_style as stl', 'stl.stl_id', 'o.mr_style_stl_id');
                    if (!is_null($request->search['po'])) {
                        $query = $query->where('p.po_no', 'LIKE', '%'.$request->search['po'].'%');
                    }
                    if (!is_null($request->search['order'])) {
                        $query = $query->where('o.order_code', 'LIKE', '%'.$request->search['order'].'%');
                    }
                    if (!is_null($request->search['style'])) {
                        $query = $query->where('stl.stl_no', 'LIKE', '%'.$request->search['style'].'%');
                    }
                    if (!is_null($request->search['date'])) {
                        $query = $query->where('p.po_ex_fty', $request->search['date']);
                    }
                    $getPo = $query->get();
                }
                
                $getPurchaseIds = array_unique(array_column($getPo->toArray(), 'po_id'));
                $getOrdIds = array_unique(array_column($getPo->toArray(), 'order_id'));
                $getDailyProductionAllData = DB::table('daily_productions')
                    ->select('id', 'hr_unit_id', 'stl_id', 'order_id', 'mr_operation_type_id', 'po_id', 'clr_id', 'prod_qty', 'status', 'po_status', DB::raw("CONCAT_WS('-', hr_unit_id, po_id, clr_id, mr_operation_type_id) as group_key"))
                    ->whereIn('order_id', $getOrdIds)
                    ->whereIn('mr_operation_type_id', [$oprId])
                    ->get();
                // $getDailyProductionAllData = collect($getDailyProductionAllData)->whereIn('mr_operation_type_id', [$oprId]);
            } else {
                $getDailyProductionAllData = DB::table('daily_productions')
                                                ->select('id', 'hr_unit_id', 'stl_id', 'order_id', 'mr_operation_type_id', 'po_id', 'clr_id', 'prod_qty', 'status', 'po_status', DB::raw("CONCAT_WS('-', hr_unit_id, po_id, clr_id, mr_operation_type_id) as group_key"))
                                                ->where('prod_unit_id', $unitId)
                                                ->get();

                if((int)$oprId == 2){
                    $operaId = [1];
                    $ignoreId = [3];
                } elseif((int)$oprId == 9){
                    $operaId = [2];
                    $ignoreId = [3];
                } elseif((int)$oprId == 3){
                    $operaId = [9,2];
                    $ignoreId = [3];
                } else{
                    $operaId = [2];
                    $ignoreId = [3];
                }
                
                $getDailyProdRec = collect($getDailyProductionAllData)->whereIn('mr_operation_type_id', $operaId)->whereNotIn('mr_operation_type_id', $ignoreId);
                
                $getDailyProductionAllData = collect($getDailyProductionAllData)->whereIn('mr_operation_type_id', [$oprId]);
                $getPurchaseIds = array_unique(array_column($getDailyProdRec->toArray(), 'po_id'));
                // dd($getPurchaseIds);
                /*$lineLoadingPlan = DB::table('line_loading_plan')->select('id', 'po_id')->whereIn('po_id', $getPurchaseIds)->pluck('id', 'po_id');*/
                $lineLoadingPlan = [];
                $getOrdIds = array_unique(array_column($getDailyProdRec->toArray(), 'order_id'));
                // DB::enableQueryLog();
                $query = DB::table('mr_purchase_order as p')
                            ->select('p.po_id', 'p.mr_order_entry_order_id as order_id', 'o.order_code', 'stl.stl_no', 'p.po_no', 'p.po_qty as clr_qty', 'p.po_delivery_country', 'p.clr_id', 'p.po_ex_fty', 'p.remarks', 'p.created_at')
                            // ->leftJoin('mbmcomm.export_child_po_info as expo', 'expo.mr_purchase_order_id', 'p.po_id')
                            // ->leftJoin('mbmcomm.export_master as em', 'em.id', 'expo.export_master_id')
                            // ->where('export_status', '!=', 1)
                            // ->where('em.ex_factory_date', '>', $request->input['production_date'])
                            // ->orWhereNull('em.ex_factory_date')
                            ->whereIn('p.po_id', $getPurchaseIds);
                
                if($poIds != '') {
                    $query->whereNotIn('p.po_id', $poIds);
                }
                $query = $query->leftJoin('mr_order_entry as o', 'o.order_id', 'p.mr_order_entry_order_id')->leftJoin('mr_style as stl', 'stl.stl_id', 'o.mr_style_stl_id');

                // dd(DB::getQueryLog());
                // $getPo = $query->get();
                if (!$request->has('search') || $request->search['req_type'] == null) {
                    // $query = $query->whereBetween('p.po_ex_fty', [$start_date, $end_date]);
                    $getPo = $query->limit(10)->get();
                } else {
                    $getPo = $query->get();
                    
                    if (!is_null($request->search['po'])) {
                        $getPo = $getPo->filter(function($po) use ($request) {
                            return strpos($po->po_no, $request->search['po']) !== false;
                        });
                        // $query = $query->where('p.po_no', 'LIKE', '%'.$request->search['po'].'%');
                    }
                    if (!is_null($request->search['order'])) {
                        $getPo = $getPo->filter(function($po) use ($request) {
                            return strpos($po->order_code, $request->search['order']) !== false;
                        });
                        // $query = $query->where('o.order_code', 'LIKE', '%'.$request->search['order'].'%');
                    }
                    if (!is_null($request->search['style'])) {
                        $getPo = $getPo->filter(function($po) use ($request) {
                            return strpos($po->stl_no, $request->search['style']) !== false;
                        });
                        // $query = $query->where('stl.stl_no', 'LIKE', '%'.$request->search['style'].'%');
                    }
                    if (!is_null($request->search['date'])) {
                        $getPo = $getPo->filter(function($po) use ($request) {
                            return strpos($po->po_ex_fty, $request->search['date']) !== false;
                        });
                        // $query = $query->where('p.po_ex_fty', $request->search['date']);
                    }
                }
            }

            // get export information
            $poHasExport = DB::table('mbmcomm.export_master as em')
                                ->select('ecpi.mr_purchase_order_id as po_id', 'po.po_no', 'po.po_qty', 'clr.clr_name', 'em.ex_factory_date', 'po.export_status')
                                ->join('mbmcomm.export_child_po_info as ecpi', 'ecpi.export_master_id', 'em.id')
                                ->join('mr_purchase_order as po', 'po.po_id', 'ecpi.mr_purchase_order_id')
                                ->join('mr_material_color as clr', 'clr.clr_id', 'po.clr_id')
                                ->whereIn('ecpi.mr_purchase_order_id', $getPurchaseIds)
                                ->get()->keyBy('po_id');

            // get po that out_status is 1
            $poHasOutStatus = DB::table('daily_productions as dp')
                                ->select('dp.id', 'o.order_code', 's.stl_no', 'dp.po_id', 'po.po_no', 'po.po_qty', 'clr.clr_name', 'dp.prod_date', 'pt.hr_line_id', DB::raw("CONCAT_WS('-',dp.po_id, pt.hr_line_id) as po_line_key"))
                                ->leftJoin('pt_sewing_daily_line_targets as pt', 'pt.id', 'dp.pt_daily_line_target_id')
                                ->leftJoin('mr_purchase_order as po', 'po.po_id', 'dp.po_id')
                                ->leftJoin('mr_material_color as clr', 'clr.clr_id', 'dp.clr_id')
                                ->leftJoin('mr_order_entry as o', 'o.order_id', 'dp.order_id')
                                ->leftJoin('mr_style as s', 's.stl_id', 'dp.stl_id')
                                ->where('dp.out_status', 1)
                                ->where('dp.mr_operation_type_id', $oprId)
                                ->where('dp.prod_unit_id', $unitId)
                                ->whereIn('dp.po_id', $getPurchaseIds)
                                ->where('dp.status', 'Out')
                                ->where('pt.hr_line_id', $lineId)
                                ->get()->keyBy('po_id');
        
            $groupProdSum = [];
            
            if ($oprId == 1) {
                $groupProdSum['Out'] = collect($getDailyProductionAllData)->where('mr_operation_type_id',1)->where('status','Out')->groupBy('group_key', true)->map(function($q){
                    return $q->sum('prod_qty')??0;
                });
            } else {
                $groupProdSum['In'] = collect($getDailyProductionAllData)->where('status','In')->groupBy('group_key', true)->map(function($q){
                        return $q->sum('prod_qty')??0;
                    });

                if($status == 'Out'){
                    $groupProdSum['Out'] = collect($getDailyProductionAllData)->where('status','Out')
                    ->groupBy('group_key', true)->map(function($q){
                        return $q->sum('prod_qty')??0;
                    });
                }
            }
            if ((intval($oprId) == 2 || intval($oprId) == 3) && strtolower($status) == 'out') {
                $turnOfSize = true;
            }
            $poSizeQty = [];
            if (!$turnOfSize) {
                $getSize = size_by_id();
                $poSizeQty = DB::table('mr_po_size_qty as psq')
                    ->select('psq.po_id', 'psq.mr_product_size_id', 'psq.qty as po_qty', DB::raw("'0' as output_qty"), 'ps.mr_product_pallete_name as size_name')
                    ->leftJoin('mr_product_size as ps', 'psq.mr_product_size_id', 'ps.id')
                    ->whereIn('psq.po_id', $getPurchaseIds)
                    ->get();
                $poSizeQty = collect($poSizeQty)->groupBy('po_id', true);
            }

            $getOrder = DB::table('mr_order_entry as o')
                ->select('o.order_id', 'o.order_code','o.mr_style_stl_id as stl_id', 'o.unit_id as hr_unit_id')
                // ->whereIn('order_id', $getOrdIds)
                ->get()
                ->keyBy('order_id');

            $getStyle = DB::table('mr_style')
                ->select('stl_no', 'stl_id', 'mr_buyer_b_id')
                //->pluck('stl_no', 'stl_id');
                ->get()
                ->keyBy('stl_id');

            $keyByPoIdDailyProdictions = $getDailyProductionAllData->keyBy('po_id');
         
            $alreadyExported = [];
            $alreadyClosed = [];

            $getPo = collect($getPo)
                    ->map(function($q) use ($color, $country, $oprId, $status, $poSizeQty, $getStyle, $getOrder, $turnOfSize,$groupProdSum, $lineLoadingPlan, $keyByPoIdDailyProdictions, $poHasExport, $poHasOutStatus, $request) {
                        
                        $order = $getOrder[$q->order_id]??'';
                        $q->order_code = $order->order_code;
                        $q->hr_unit_id = $order->hr_unit_id;
                        $q->stl_id = $order->stl_id;
                        $style = $getStyle[$q->stl_id] ?? '';
                        $q->stl_no = $style->stl_no ?? '';
                        $q->clr_name = $color[$q->clr_id]->clr_name ?? '';
                        $b_id = $style->mr_buyer_b_id ?? '';

                        if ($b_id == '49' && $q->created_at < '2023-05-29 00:00:00') {
                            $color = explode('(', $q->remarks);
                            $q->clr_name = $color[1]??$q->remarks;
                        }

                        $q->country_name = $country[$q->po_delivery_country]->cnt_name;
                        $q->id = '';
                        
                        if (!$turnOfSize) {
                            if (isset($keyByPoIdDailyProdictions[$q->po_id]) && isset($keyByPoIdDailyProdictions[$q->po_id]->po_satau) && intval($keyByPoIdDailyProdictions[$q->po_id]->po_sataus) == 2) {
                                $q->po_size = [];
                            } else {
                                $q->po_size = $poSizeQty[$q->po_id] ?? [];
                            }
                        } else {
                            $q->po_size = [];
                        }
                        $q->line_plan_id = $lineLoadingPlan[$q->po_id]??'';
                        $q->line_loading_plan_target = [];
                        $q->total_plan_target = 0;
                        $q->po_status = '0';
                        $q->in_qty = 0;
                        $q->out_qty = 0;
                        $q->remaining_qty = 0;
                        $q->mr_operation_type_id = $oprId;
                        $q->pt_daily_line_target_id = null;
                        $q->washing_status = null;
                        $q->out_status = 0;
                        $sum_key = $q->hr_unit_id.'-'.$q->po_id.'-'.$q->clr_id.'-'.$oprId;
                        if($status === 'Out' && $oprId == 1 ) {
                            $q->wpInQty = $q->clr_qty;
                            $q->totalQty = $groupProdSum['Out'][$sum_key]??0;
                            $q->wp = (int)  $q->wpInQty - $q->out_qty;
                            $q->in_qty=  $q->totalQty;
                        }

                        if($status === 'Out' && $oprId != 1 ) {
                            $q->wpInQty = $groupProdSum['In'][$sum_key]??0;
                            $q->in_qty = $q->wpInQty;
                            $q->wp = (int) $q->wpInQty -  $q->out_qty;
                            $q->totalQty = $groupProdSum['Out'][$sum_key]??0;
                        }

                        if($status === 'In' && $oprId != 1) {
                            $q->out_qty = 0;
                            $q->wpInQty = $q->in_qty;  
                            $q->wp = $q->in_qty - $q->out_qty;
                            $q->totalQty = $groupProdSum['In'][$sum_key]??0;
                        }

                        $q->isExported = false;
                        $q->isPartial = false;
                        if (isset($poHasExport[$q->po_id])) {
                            if (intval($poHasExport[$q->po_id]->export_status) == 2) $q->isPartial = true; 

                            if (is_null($poHasExport[$q->po_id]->ex_factory_date) || $poHasExport[$q->po_id]->ex_factory_date == '') $q->isExported = false;

                            $exportWithAdditional7Days = Carbon::parse($poHasExport[$q->po_id]->ex_factory_date)->addDays(7);

                            $q->isExported = !$exportWithAdditional7Days->gt(Carbon::parse($request->input['production_date']));
                        }
                        

                        $q->isClosedForWIP = false;
                        $q->lock_status = false;
                        if (isset($poHasOutStatus[$q->po_id])) {
                            $q->wipClosedAt = $poHasOutStatus[$q->po_id]->prod_date;
                            $q->lock_status = $poHasOutStatus[$q->po_id]->prod_date;
                            $q->isClosedForWIP = true;
                        }
                        // $q->lock_status = '2023-09-08';
                        if ($q->isClosedForWIP) {
                            $q->selection_status = 'closed';
                            $q->out_status = 1;
                        } else if ($q->isExported) {
                            $q->selection_status = 'exported';
                        } else {
                            $q->selection_status = 'regular';
                        }

                        if ($q->isPartial) {
                            $q->selection_status = 'partial';
                        }

                        return $q;
                    })->filter()->sortByDesc('selection_status');
                    
            $getPo = $getPo->values()->all();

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

    public function outStatusChange(Request $request)
    {
        try {
            // dd($request->all());
           
            $lastProductionDate = DB::table('daily_productions as d')
                                    ->join('pt_sewing_daily_line_targets as pt', 'pt.id', 'd.pt_daily_line_target_id')
                                    ->join('hr_line as h', 'h.hr_line_id', 'pt.hr_line_id')
                                    ->where('d.po_id', $request->po_id)
                                    ->where('d.clr_id',$request->clr_id)
                                    // ->where('d.clr_qty',$request->clr_qty)
                                    ->where('d.stl_id',$request->stl_id)
                                    ->where('d.order_id',$request->order_id)
                                    ->where('d.hr_unit_id', $request->hr_unit_id)
                                    ->where('d.prod_unit_id', $request->prod_unit_id)
                                    ->where('d.mr_operation_type_id', $request->opr_id)
                                    ->where('h.hr_line_id', $request->line_id)
                                    ->where('d.status', 'Out')->max('d.prod_date');

            if (is_null($lastProductionDate)) {
                throw new \Exception('Please save the record first');
            }

            // if (!is_null($lastProductionDate)) {
            DB::table('daily_productions as d')
                ->join('pt_sewing_daily_line_targets as pt', 'pt.id', 'd.pt_daily_line_target_id')
                ->join('hr_line as h', 'h.hr_line_id', 'pt.hr_line_id')
                ->where('d.po_id', $request->po_id)
                ->where('d.clr_id',$request->clr_id)
                // ->where('d.clr_qty',$request->clr_qty)
                ->where('d.stl_id',$request->stl_id)
                ->where('d.order_id',$request->order_id)
                ->where('d.hr_unit_id', $request->hr_unit_id)
                ->where('d.prod_unit_id', $request->prod_unit_id)
                ->where('d.mr_operation_type_id', $request->opr_id)
                ->where('d.prod_date', $lastProductionDate)
                ->where('d.status', 'Out')
                ->where('h.hr_line_id', $request->line_id)
                ->update(['d.out_status' => $request->status]);

            $id = DB::table('daily_productions as d')
                ->select('d.id')
                ->join('pt_sewing_daily_line_targets as pt', 'pt.id', 'd.pt_daily_line_target_id')
                ->join('hr_line as h', 'h.hr_line_id', 'pt.hr_line_id')
                ->where('d.po_id', $request->po_id)
                ->where('d.clr_id',$request->clr_id)
                // ->where('d.clr_qty',$request->clr_qty)
                ->where('d.stl_id',$request->stl_id)
                ->where('d.order_id',$request->order_id)
                ->where('d.hr_unit_id', $request->hr_unit_id)
                ->where('d.prod_unit_id', $request->prod_unit_id)
                ->where('d.mr_operation_type_id', $request->opr_id)
                ->where('d.prod_date', $lastProductionDate)
                ->where('d.status', 'Out')
                ->where('h.hr_line_id', $request->line_id)->first()->id;

                // dd($id);
            DB::table('wpi_lock_logs')->insert([
                'daily_production_id' => $id,
                'created_status' => $request->status,
                'created_by' => auth()->user()->id,
                'created_at' => Carbon::now()
            ]);

            // }
            // dd($lastProductionDate);
            
            // dd($x);

            // DB::table('daily_productions')
            // ->where('po_id',$request->po_id)
            // ->where('clr_id',$request->clr_id)
            // ->where('clr_qty',$request->clr_qty)
            // ->where('stl_id',$request->stl_id)
            // ->where('order_id',$request->order_id)
            // ->where('hr_unit_id',$request->hr_unit_id)
            // ->where('prod_date',$request->productionDate)
            // // ->where('status',$request->statusMode)
            // ->where('mr_operation_type_id',$request->opr_id)
            // ->update(['out_status' => $request->status]);

            return response()->json([
                'success' => true,
                'message' => 'Out Status Successful Update.'
            ]);
        } catch (\Exception $exception) {
            return response($exception->getMessage(), 400);
        }
    }

    public function lineLoadCheck(Request $request)
    {
        // dd($request->all());
        $result['type'] = 'error';
        try {
            $poId = $request->po_id;
            $getData = DB::table('line_loading_plan as p')
                    ->select('t.id as target_id', 'p.line', 'p.order_no', 'p.po_no', 't.plan_date', 't.plan_target')
                    ->join('line_loading_target as t', 'p.id', 't.line_loading_id')
                    ->where('p.po_id', $poId)
                    ->orderBy('p.line', 'asc')
                    ->get();
            $result['type'] = 'success';
            $result['value'] = $getData;
        } catch (\Exception $e) {
            $result['message'] = $e->getMessage();
        }
        return $result;
    }

    public function scanProcess(Request $request)
    {
        $data['fields'] = $request->all();
        // dd($request->all());
        if(!isset($request->opr_id) || !isset($request->status)){
            $data['fields']['opr_id'] = 2;
            $data['fields']['status'] = 'Out';
        }
        if(!in_array($request->opr_id, [2,3,9])){
            $data['fields']['opr_id'] = 2;
        }
        if(!in_array($request->status, ['In', 'Out'])){
            $data['fields']['status'] = 'Out';
        }
        // check line
        $lineId = auth()->user()->associate_id;
        $line = line_by_id()[$lineId]??'';
        // $prod_date = date('Y-m-d',strtotime('-3 day'));
        $prod_date = date('Y-m-d');
        $getDailyProd = [];
        $data['line_id'] = $line['hr_line_id']??'';
        if($line != ''){
            $data['fields']['line_name'] = $line['hr_line_name'];
            $ptSewing = DB::table('pt_sewing_daily_line_targets as t')
                ->select('t.id', 't.target_qty', 't.temp_target_qty')
                ->where('t.hr_line_id', $lineId)
                ->where('t.production_date', $prod_date)
                ->first();
            if($ptSewing != null){
                $getDailyProd = DB::table('daily_productions as p')
                    ->select('p.id','p.prod_qty', 'p.defect_qty', 'p.reject_qty')
                    ->where('p.pt_daily_line_target_id', $ptSewing->id)
                    ->where('p.mr_operation_type_id', $data['fields']['opr_id'])
                    ->where('p.status', $data['fields']['status'])
                    ->get();
                
                $data['prod_data']['prod_qty'] = collect($getDailyProd)->sum('prod_qty')??0;
                $data['prod_data']['defect_qty'] = collect($getDailyProd)->sum('defect_qty')??0;
                $data['prod_data']['reject_qty'] = collect($getDailyProd)->sum('reject_qty')??0;
                $targetQty = $ptSewing->target_qty??0;
                $tempTargetQty = $ptSewing->temp_target_qty??0;
                $data['prod_data']['target_qty'] = $targetQty > 0?$targetQty:$tempTargetQty;
            }
        }
        if($data['fields']['opr_id'] == 2 && $data['fields']['status'] == 'In'){
            if(count($getDailyProd) > 0){
                $prodId = array_column($getDailyProd->toArray(), 'id');
                $getBarcodes = DB::table('production_output_actions')
                    ->whereIn('daily_production_id', $prodId)
                    ->pluck('group_key');
                $cutData =  DB::table('mbm_production.bundle_cut_slips as sp')
                    ->join('mbm_production.bundle_cut_master as bcm','sp.bcm_id','bcm.id')
                    ->join('mbm_production.bundle_cut_size_shade AS csz','sp.bcss_id','csz.id')
                    ->join('mbm_production.bundle_cut_shade AS s', 's.id', 'csz.bc_shade_id')
                    ->join('mbm_production.bundle_cut_size AS bcs', 'csz.bc_size_id', 'bcs.id')
                    ->select('sp.barcode','s.shade','csz.size_group','csz.bundle_no', 'csz.start_ply',
                    'csz.end_ply', 'csz.id as ssid', 'bcs.size_no', 's.qty',DB::raw("DATE_FORMAT(s.delivery_dt,'%d-%b-%Y') as delivery_dt"),'bcm.cut_no', 'bcm.stl_remarks',
                    'bcm.po_remarks','bcm.body',"sp.part", 'bcs.po_id')
                    ->whereIn('sp.barcode', $getBarcodes)
                    ->orderBy('sp.id', 'desc')
                    ->get();
                if(count($cutData) > 0){
                    $poIds = array_unique(array_column($cutData->toArray(), 'po_id'));
                    $purchase = DB::table('mr_purchase_order as p')
                        ->select('p.po_no', 'p.po_id', 'p.clr_id', 'o.order_code', 's.stl_no')
                        ->leftJoin('mr_order_entry as o', 'p.mr_order_entry_order_id', 'o.order_id')
                        ->leftJoin('mr_style as s', 'o.mr_style_stl_id', 's.stl_id')
                        ->whereIn('p.po_id', $poIds)
                        ->get()
                        ->keyBy('po_id');
                    $getColor = material_color_by_id();
                    $cutData = collect($cutData)->map(function($q)use($purchase, $getColor){
                        $po = $purchase[$q->po_id]??'';
                        $q->clr_name = $getColor[$po->clr_id]->clr_name??'';
                        $q->po_no = $po->po_no??'';
                        $q->order_code = $po->order_code??'';
                        $q->stl_no = $po->stl_no??'';
                        $q->shade = trim(str_replace(['SHADE', 'SHADES'], '', strtoupper($q->shade)));
                        preg_match('/(?<=\()(.+)(?=\))/is', $q->body, $match);
                        if(!isset($match[0]) || $match[0] == ''){
                            $match[0] = $q->body;
                        }
                        $q->shrinkage = $match[0]??'';
                        return $q;
                    });
                }
                $data['cut_data'] = $cutData;
            }
            return view('production.daily-production.scan-barcode-process', compact('data'));
        }

        $data['defect_process'] = DB::table('pt_defect')->select('id', 'name')->where('status', 1)->where('opr_type', $data['fields']['opr_id'])->orderBy('sl', 'asc')->get();
        $data['defect_parts'] = DB::table('mbm_production.defect_parts')->select('id', 'name')->where('status', 1)->where('opr_type', $data['fields']['opr_id'])->orderBy('sl', 'asc')->get();
        return view('production.daily-production.scan-qrcode-process', compact('data'));
    }

    public function poData(Request $request)
    {
        // dd($request->all());
        $input = $request->data;
        $data['type'] = 'error';
        try {
            /*if(isset($input[0])){
                $input = $input[0];
            }*/
            $info = [];
            if(isset($request->scan_type) && $request->scan_type == 'machine'){
                if(strpos($input, 'ID:') !== false){
                    $info['po_id'] = $this->dataExtractInfo($input, 'ID:', 'sl:');
                }
                if(strpos($input, 'sl:') !== false){
                    $info['sl'] = $this->dataExtractInfo($input, 'sl:', 'ss:');
                }
                if(strpos($input, 'ss:') !== false){
                    $info['ss_id'] = $this->dataExtractInfo($input, 'ss:');
                }
            }else{
                $explodeData = explode("\n", $input);
                foreach ($explodeData as $key => $value) {
                    if(strpos($value, 'ID:') !== false){
                        $info['po_id'] = $this->dataExplodeInfo($value, 'ID:');
                    }
                    if(strpos($value, 'PO:') !== false){
                        $info['po_no'] = $this->dataExplodeInfo($value, 'PO:');
                    }
                    if(strpos($value, 'Order:') !== false){
                        $info['order_code'] = $this->dataExplodeInfo($value, 'Order:');
                    }
                    if(strpos($value, 'style:') !== false){
                        $info['stl_no'] = $this->dataExplodeInfo($value, 'style:');
                    }
                    // if(strpos($value, 'stlid:') !== false){
                    //     $info['stl_id'] = $this->dataExplodeInfo($value, 'stlid:');
                    // }
                    if(strpos($value, 'li:') !== false){
                        $info['line_id'] = $this->dataExplodeInfo($value, 'li:');
                    }
                    if(strpos($value, 'ss:') !== false){
                        $info['ss_id'] = $this->dataExplodeInfo($value, 'ss:');
                    }
                    if(strpos($value, 'sl:') !== false){
                        $info['sl'] = $this->dataExplodeInfo($value, 'sl:');
                    }
                }
            }
            
            // dd($info);
            if(!isset($info['po_id']) || $info['po_id'] == ''){
                $data['message'] = 'Invalid Information';
                return $data;
            }

            if(!isset($request->opr_id) || $request->opr_id == ''){
                $data['message'] = 'Operation(Sewing/Wash/Finishing) not found, please contract IT team!';
                return $data;
            }
            /*if(!isset($info['line_id']) || $info['line_id'] == ''){
                $data['message'] = 'Line Information not found!';
                return $data;
            }*/
            
            $purchase = DB::table('mr_purchase_order as p')
                ->select('p.po_qty', 'p.clr_id', 'p.po_ex_fty', 'p.mr_order_entry_order_id as order_id', 'o.order_code', 's.stl_no', 's.stl_id', 'p.po_no')
                ->leftJoin('mr_order_entry as o', 'p.mr_order_entry_order_id', 'o.order_id')
                ->leftJoin('mr_style as s', 'o.mr_style_stl_id', 's.stl_id')
                ->where('p.po_id', $info['po_id'])->first();
            // dd($purchase);
            if($purchase == null){
                $data['message'] = 'PO information not found!';
                return $data;
            }
            $purchase->color_name = collect(material_color_by_id())[$purchase->clr_id]->clr_name??'';
            $resultData = array_merge($info, (array)$purchase);
            // get line Id
            // dd($resultData);
            
            /*$lineId = DB::table('line_loading_plan')->where(['po_no'=>$resultData['po_no'], 'order_no'=>$resultData['order_code'], 'color_name'=>$resultData['color_name']])->pluck('line_id')->first()??'';
            // dd($lineId, $resultData);
            if($lineId == null){
                $data['message'] = 'This PO line loading information not found!';
                return $data;
            }*/
            // $lineId = $info['line_id'];
            if($request->opr_id == 2){
                $lineId = $info['line_id']??auth()->user()->associate_id;
            }else{
                $lineId = auth()->user()->associate_id;
            }
            // pt sewing line
            $prod_date = date('Y-m-d');
            $ptSewing = DB::table('pt_sewing_daily_line_targets')->select('id', 'hr_unit_id', 'target_qty', 'temp_target_qty')->where(['production_date'=> $prod_date, 'hr_line_id'=>$lineId, 'opr_id'=>$request->opr_id])->first()??null;
            if($ptSewing == null){
                $data['message'] = 'Daily Line target information not found!';
                return $data;
            }
            $resultData['pt_daily_line_target_id'] = $ptSewing->id;
            $resultData['hr_unit_id'] = $ptSewing->hr_unit_id;
            $resultData['target_qty'] = (int)$ptSewing->target_qty > 0?$ptSewing->target_qty:$ptSewing->temp_target_qty;
            $resultData['line_id'] = $lineId;
            $resultData['production_date'] = $prod_date;
            // dd($resultData);
            // check and create daily production
            $dailyProd = DailyProduction::firstOrCreate(
                [
                    'pt_daily_line_target_id' => $ptSewing->id,
                    'hr_unit_id' => $ptSewing->hr_unit_id,
                    'mr_operation_type_id' => $request->opr_id,
                    'po_id' => $resultData['po_id'],
                    'status' => $request->status??'Out',
                    'prod_date' => $prod_date,
                ],
                [
                    'order_id' => $resultData['order_id'],
                    'stl_id' => $resultData['stl_id']??'',
                    'clr_id' => $resultData['clr_id'],
                    'clr_qty' => $resultData['po_qty'],
                    'prod_unit_id' => $resultData['hr_unit_id'],
                ]
            );
            // washing info // 2 = 628, 1 = 334
            $resultData['wash_production_id'] = '';
            $washStatus = '';
            if($request->opr_id == 2 && $request->status == 'Out'){
                $washStatus = 'In';
            }
            // elseif($request->opr_id == 3 && $request->status == 'In'){
            //     $washStatus = 'Out';
            // }
            if($washStatus != ''){
                if($ptSewing->hr_unit_id == 1){
                    $lineId = 334;
                    $floorId = 47;
                }elseif($ptSewing->hr_unit_id == 2){
                    $lineId = 628;
                    $floorId = 115;
                }else{
                    $lineId = 629;
                    $floorId = 116;
                }
                $washOprId = 9;
                $ptWash = DailyLineTarget::firstOrCreate(
                    [
                        'hr_unit_id' => $ptSewing->hr_unit_id,
                        'hr_floor_id' => $floorId,
                        'hr_line_id' => $lineId,
                        'production_date' => $prod_date,
                        'opr_id' => $washOprId,
                    ],
                    [
                        'hour' => 0,
                        'number_worker' => 0,
                        'target_qty' => 0,
                        'plan_target' => 0,
                        'allocated_qty' => 0,
                    ]
                );
                $washProd = DailyProduction::firstOrCreate(
                    [
                        'pt_daily_line_target_id' => $ptWash->id,
                        'hr_unit_id' => $ptWash->hr_unit_id,
                        'mr_operation_type_id' => $washOprId,
                        'po_id' => $resultData['po_id'],
                        'status' => $washStatus,
                        'prod_date' => $prod_date,
                    ],
                    [
                        'order_id' => $resultData['order_id'],
                        'stl_id' => $resultData['stl_id']??'',
                        'clr_id' => $resultData['clr_id'],
                        'clr_qty' => $resultData['po_qty'],
                        'prod_unit_id' => $resultData['hr_unit_id'],
                    ]
                );
                $resultData['wash_production_id'] = $washProd->id;
            }
            $resultData['daily_production_id'] = $dailyProd->id;
            $resultData['prod_count'] = $dailyProd->prod_qty;
            $resultData['defect_count'] = $dailyProd->defect_qty;
            $resultData['reject_count'] = $dailyProd->reject_qty;
            // dd($resultData);
            $data['value'] = $resultData;
            $data['type'] = 'success';
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
        }
        return $data;
    }

    public function lineData(Request $request)
    {
        $input = $request->data;
        // dd($request->all());
        $result['type'] = 'error';
        $data['fields']['opr_id'] = $request->opr_id;
        $data['fields']['status'] = $request->status;
        try {
            $line = line_by_id()[$input]??'';
            // $prod_date = date('Y-m-d',strtotime('-3 day'));
            $prod_date = date('Y-m-d');
            $getDailyProd = [];
            if($line != '' && $line['opr_id'] != ''){
                $data['fields']['line_id'] = $line['hr_line_id']??'';
                $data['fields']['line_name'] = $line['hr_line_name'];
                $ptSewing = DB::table('pt_sewing_daily_line_targets as t')
                    ->select('t.id', 't.target_qty', 't.temp_target_qty')
                    ->where('t.hr_line_id', $data['fields']['line_id'])
                    ->where('t.production_date', $prod_date)
                    ->first();
                if($ptSewing != null){
                    $getDailyProd = DB::table('daily_productions as p')
                        ->select('p.id','p.prod_qty', 'p.defect_qty', 'p.reject_qty')
                        ->where('p.pt_daily_line_target_id', $ptSewing->id)
                        ->where('p.mr_operation_type_id', $data['fields']['opr_id'])
                        ->where('p.status', $data['fields']['status'])
                        ->get();
                    $data['prod_data']['prod_qty'] = collect($getDailyProd)->sum('prod_qty')??0;
                    $data['prod_data']['defect_qty'] = collect($getDailyProd)->sum('defect_qty')??0;
                    $data['prod_data']['reject_qty'] = collect($getDailyProd)->sum('reject_qty')??0;
                    $targetQty = $ptSewing->target_qty??0;
                    $tempTargetQty = $ptSewing->temp_target_qty??0;
                    $data['prod_data']['target_qty'] = $targetQty > 0?$targetQty:$tempTargetQty;
                }
            }
            if($data['fields']['opr_id'] == 2 && $data['fields']['status'] == 'In'){
                if(count($getDailyProd) > 0){
                    $prodId = array_column($getDailyProd->toArray(), 'id');
                    $getBarcodes = DB::table('production_output_actions')
                        ->whereIn('daily_production_id', $prodId)
                        ->pluck('group_key');
                    $cutData =  DB::table('mbm_production.bundle_cut_slips as sp')
                        ->join('mbm_production.bundle_cut_master as bcm','sp.bcm_id','bcm.id')
                        ->join('mbm_production.bundle_cut_size_shade AS csz','sp.bcss_id','csz.id')
                        ->join('mbm_production.bundle_cut_shade AS s', 's.id', 'csz.bc_shade_id')
                        ->join('mbm_production.bundle_cut_size AS bcs', 'csz.bc_size_id', 'bcs.id')
                        ->select('sp.barcode','s.shade','csz.size_group','csz.bundle_no', 'csz.start_ply',
                        'csz.end_ply', 'csz.id as ssid', 'bcs.size_no', 's.qty',DB::raw("DATE_FORMAT(s.delivery_dt,'%d-%b-%Y') as delivery_dt"),'bcm.cut_no', 'bcm.stl_remarks',
                        'bcm.po_remarks','bcm.body',"sp.part", 'bcm.po_id')
                        ->whereIn('sp.barcode', $getBarcodes)
                        ->orderBy('sp.id', 'desc')
                        ->get();
                    if(count($cutData) > 0){
                        $poIds = array_unique(array_column($cutData->toArray(), 'po_id'));
                        $purchase = DB::table('mr_purchase_order as p')
                            ->select('p.po_no', 'p.po_id', 'p.clr_id', 'o.order_code', 's.stl_no')
                            ->leftJoin('mr_order_entry as o', 'p.mr_order_entry_order_id', 'o.order_id')
                            ->leftJoin('mr_style as s', 'o.mr_style_stl_id', 's.stl_id')
                            ->whereIn('p.po_id', $poIds)
                            ->get()
                            ->keyBy('po_id');
                        $getColor = material_color_by_id();
                        $cutData = collect($cutData)->map(function($q)use($purchase, $getColor){
                            $po = $purchase[$q->po_id]??'';
                            $q->clr_name = $getColor[$po->clr_id]->clr_name??'';
                            $q->po_no = $po->po_no??'';
                            $q->order_code = $po->order_code??'';
                            $q->stl_no = $po->stl_no??'';
                            $q->shade = trim(str_replace(['SHADE', 'SHADES'], '', strtoupper($q->shade)));
                            preg_match('/(?<=\()(.+)(?=\))/is', $q->body, $match);
                            if(!isset($match[0]) || $match[0] == ''){
                                $match[0] = $q->body;
                            }
                            $q->shrinkage = $match[0]??'';
                            return $q;
                        });
                    }
                    $data['cut_data'] = $cutData;
                }
            }
            // dd($data);
            // dd($resultData);
            $result['value'] = $data;
            $result['type'] = 'success';
            $result['message'] = 'Line - '.$data['fields']['line_name'] .' switch successfully';
        } catch (\Exception $e) {
            $result['message'] = $e->getMessage();
        }
        return $result;
    }

    public function dataExplodeInfo($value, $key)
    {
        $dExplode = explode($key, $value);
        if(isset($dExplode[1])){
            return trim($dExplode[1]);
        }
        return '';
    }

    public function dataExtractInfo($value, $key, $endKey=null)
    {
        
        $dExplode = explode($key, $value);
        if(isset($dExplode[1])){
            if($endKey != null){
                $dExplode[1] = substr($dExplode[1], 0, strpos($dExplode[1], $endKey));
            }
            return trim($dExplode[1]);
        }
        return '';
    }
    
    public function bundleData(Request $request)
    {
        // dd($request->all());
        $data['type'] = 'error';
        DB::beginTransaction();
        try {
            $cutData =  DB::table('mbm_production.bundle_cut_slips as sp')
                ->join('mbm_production.bundle_cut_master as bcm','sp.bcm_id','bcm.id')
                ->join('mbm_production.bundle_cut_size_shade AS csz','sp.bcss_id','csz.id')
                ->join('mbm_production.bundle_cut_shade AS s', 's.id', 'csz.bc_shade_id')
                //->join('mbm_production.bundle_cut_size AS sz', 'sz.id', 'csz.bc_size_id')
                ->join('mbm_production.bundle_cut_size AS bcs', 'csz.bc_size_id', 'bcs.id')
                ->select('sp.barcode','s.shade','csz.size_group','csz.bundle_no', 'csz.start_ply',
                //DB::raw("CONCAT(sz.size_no,'_',csz.size_group) as group_code"),
                'csz.end_ply', 's.qty',DB::raw("DATE_FORMAT(s.delivery_dt,'%d-%b-%Y') as delivery_dt"),'bcm.cut_no', 'bcm.stl_remarks', 'bcm.po_remarks','bcm.body',"sp.part", 'bcs.po_id', 'csz.id as ssid', 'csz.input_status', 'bcs.size_no')
                ->where('sp.barcode',$request->barcode)
                ->orderBy('sp.id','asc')
                ->first();
            if($cutData == null){
                $data['message'] = 'No bundle data found!';
                DB::rollback();
                return response()->json($data);
            }
            // dd($cutData);
            $purchase = DB::table('mr_purchase_order as p')
                ->select('p.po_qty', 'p.clr_id', 'p.mr_order_entry_order_id as order_id','s.stl_no', 's.stl_id', 'p.po_no')
                ->leftJoin('mr_order_entry as o', 'p.mr_order_entry_order_id', 'o.order_id')
                ->leftJoin('mr_style as s', 'o.mr_style_stl_id', 's.stl_id')
                ->where('p.po_id', $cutData->po_id)->first();
            
            if($purchase == null){
                $data['message'] = 'PO information not found!';
                DB::rollback();
                return $data;
            }
            $getColor = material_color_by_id();
            $purchase->clr_name = $getColor[$purchase->clr_id]->clr_name??'';
            $cutData->shade = trim(str_replace(['SHADE', 'SHADES'], '', strtoupper($cutData->shade)));
            preg_match('/(?<=\()(.+)(?=\))/is', $cutData->body, $match);
            if(!isset($match[0]) || $match[0] == ''){
                $match[0] = $cutData->body;
            }
            $cutData->shrinkage = $match[0]??'';
            $resultData = array_merge((array)$cutData, (array)$purchase);
            // dd($resultData);
            // $lineId = auth()->user()->associate_id;
            $lineId = $request->line_id??auth()->user()->associate_id;
            $prod_date = date('Y-m-d');
            $ptSewing = DB::table('pt_sewing_daily_line_targets')->select('id', 'hr_unit_id', 'target_qty', 'temp_target_qty')->where(['production_date'=> $prod_date, 'hr_line_id'=>$lineId, 'opr_id'=>$request->opr_id])->first()??null;
            if($ptSewing == null){
                $data['message'] = 'Daily Line target information not found!';
                DB::rollback();
                return $data;
            }
            $dailyProduction = DailyProduction::firstOrCreate(
                [
                    'pt_daily_line_target_id' => $ptSewing->id,
                    'hr_unit_id' => $ptSewing->hr_unit_id,
                    'mr_operation_type_id' => $request->opr_id,
                    'po_id' => $resultData['po_id'],
                    'status' => $request->status??'In',
                    'prod_date' => $prod_date,
                ],
                [
                    'order_id' => $resultData['order_id'],
                    'stl_id' => $resultData['stl_id']??'',
                    'clr_id' => $resultData['clr_id'],
                    'clr_qty' => $resultData['po_qty'],
                    'prod_unit_id' => $ptSewing->hr_unit_id,
                ]
            );
            $checkAction = DB::table('production_output_actions')
                // ->where('daily_production_id', $dailyProduction->id)
                // ->where('production_date', $dailyProduction->prod_date)
                ->where('opr_id', $request['opr_id'])
                ->where('status', $request['status'])
                ->where('po_id', $resultData['po_id'])
                ->where('group_key', $resultData['barcode'])
                ->where('action', 'increment')
                ->exists();
            // dd($checkAction, $request);
            if($checkAction){
                $data['type'] = 'error';
                $data['message'] = "This Bundle already Out!";
                DB::rollback();
                return $data;
            }
            if($cutData->input_status == '0'){
                // update size shade update
                DB::table('mbm_production.bundle_cut_size_shade')->where('id', $cutData->ssid)->update(['input_status'=>1]);
                // increment production qty
                $dailyProduction->prod_qty += (int)$resultData['qty'];
                $dailyProduction->save();
            }
            
            // save history
            ProductionOutputAction::create([
                'production_date' => $dailyProduction->prod_date,
                'daily_production_id' => $dailyProduction->id,
                'hr_line_id' => $dailyProduction->dailyLineTarget->hr_line_id,
                'action' => 'increment',
                'po_id' => $resultData['po_id'],
                'group_key' => $resultData['barcode'],
                'opr_id' => $request['opr_id']??null,
                'status' => $request['status']??null
            ]);
            $getProd = DB::table('daily_productions')
                ->select('prod_qty', 'defect_qty', 'reject_qty')
                ->where('pt_daily_line_target_id', $dailyProduction->pt_daily_line_target_id)
                ->where('status', $dailyProduction->status)
                ->get();
            $data['total_prod_count'] = collect($getProd)->sum('prod_qty')??0;
            DB::commit();
            $data['type'] = 'success';
            $data['message'] = 'Successfully Scan and save sewing in';
            $data['value'] = $resultData;
        } catch (\Exception $e) {
            DB::rollback();
            $data['message'] = "Something went wrong, Please try later.";
        }
        return response()->json($data);
    }
}
