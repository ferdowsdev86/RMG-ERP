<?php

namespace App\Http\Controllers\ProductionTracking;

use Exception;
use Carbon\Carbon;
use App\Models\Hr\Line;
use App\Models\Hr\Unit;
use Illuminate\Http\Request;
use App\Models\Merch\Operation;
use App\Models\Merch\PoSizeQty;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use App\Exceptions\UserDisplayableException;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Models\ProductionTracking\ProductionOutputAction;
use App\Models\ProductionTracking\Sewing\DailyLineTarget;
use App\Models\ProductionTracking\Sewing\DailyProduction;
use App\Services\ProductionTracking\DailyProductionListService;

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
     * @return \Illuminate\Http\Response|\Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function index()
    {
        if(auth()->user()->can('Daily Production Create')){
            $saveFlag = 1;
        }else{
            $saveFlag = 0;
        }

        $data = [
            'units' => collect(unit_by_id())->whereNotIn('hr_unit_id', [4,5,9,16,10])->sortByDesc('hr_unit_name')->values(),
            // 'operation_types' => Operation::query()->select('opr_id', 'opr_name')->whereIn('opr_id', [1,2,3,9])->orderBy('opr_id', 'asc')->get(),
            // 'status' => ['in'=>'In', 'out'=>'Out'],
            'current_date' => now()->format('Y-m-d'),
            'floors' => collect(floor_by_id())->pluck('hr_floor_name', 'hr_floor_id'),
            'save_flag' => $saveFlag
        ];
        if($saveFlag == 1){
            $data['operation_types'] = Operation::query()->select('opr_id', 'opr_name')->whereIn('opr_id', [1,2,3])->orderBy('opr_id', 'asc')->get();
            $data['status'] = ['in'=>'In', 'out'=>'Out'];
        }else{
            $data['operation_types'] = Operation::query()->select('opr_id', 'opr_name')->whereIn('opr_id', [2])->orderBy('opr_id', 'asc')->get();
            $data['status'] = ['in'=>'In'];
        }
        $data['special_entry'] = auth()->user()->can('Special Production Entry');
        $data['cutting_out_production'] = auth()->user()->can('Cutting Out Production');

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

        $turnOfSize = false;

        try {

            $oprId = $request->opr_id;
            $status = $request->status;
            if($status == 'outside_Out') {
                $data['value'] = [];
                $hr_line = DB::table('hr_line')->where(['hr_line_unit_id' => $request->unit_id, 'hr_line_name' => Line::OUTSIDE_LINE])->first();
                if($hr_line) {
                    $line_target = DB::table('pt_sewing_daily_line_targets')->where([
                        'hr_unit_id' => $request->unit_id,
                        'production_date' => $request->production_date,
                        'opr_id' => $oprId,
                        'hr_line_id' => $hr_line->hr_line_id,
                        'hr_floor_id' => $hr_line->hr_line_floor_id
                    ])->first();

                    if($line_target) {
                        $todaysProduction = DB::table('daily_productions')
                        ->where([
                            'pt_daily_line_target_id' => $line_target->id,
                            'prod_unit_id' =>$request->unit_id,
                            'mr_operation_type_id' => $oprId,
                            'status' => 'Out',
                            'prod_date' => $request->production_date
                        ])
                        ->selectRaw("id as dp_id, stl_id,order_id,mr_operation_type_id,po_id,clr_id,clr_qty,prod_qty as out_qty,out_status,
                        e_stl_no as stl_no,e_order_code as order_code,e_po_no as po_no,e_clr_name as clr_name")
                        ->orderBy('id')
                        ->get();
                        $data['value'] = $todaysProduction;
                    }

                }

            } else {
                $user = auth()->user();

                $special_entry = $user ? $user->can('Special Production Entry') : false;

                if (
                    isset($request->unit_id) &&
                    isset($request->opr_id) &&
                    (int)$request->unit_id === Unit::MBM &&
                    (int)$request->opr_id === Line::OPR_CUTTING &&
                    !$special_entry
                ) {
                    throw new UserDisplayableException("Cutting operation with Daily Production Entry service is not allowed!");
                }

                $floor = floor_by_id();
                $line = line_by_id();
                $color = material_color_by_id();

                $ignoreLines = [];
                // as on current date it is not permitted to update record on daily production entry screen
                // if ($request->production_date == Carbon::now()->format('Y-m-d')) {
                //     $ignoreLines[] = 480; // 23
                //     // $ignoreLines[] = 471;
                //     $ignoreLines[] = 431; // 22
                //     $ignoreLines[] = 430; // 21
                //     $ignoreLines[] = 369;
                // }
                // if (!auth()->user()->hasPermissionTo('Special Production Entry', 'web')) {
                //     $ignoreLines[] = 480;
                //     // $ignoreLines[] = 471;
                //     $ignoreLines[] = 431;
                //     $ignoreLines[] = 430;
                //     $ignoreLines[] = 369;
                // }

                // $ignoreLines = array_unique($ignoreLines);

                $todaysProduction = DB::table('daily_productions as p')
                                        ->select('p.id', 'p.hr_unit_id', 't.hr_line_id', 'p.stl_id', 'p.order_id',
                                         'p.mr_operation_type_id', 'p.po_id', 'p.clr_id', 'p.prod_qty', 'p.prod_qty as prev_qty', 'p.status', DB::raw("CONCAT_WS('-',t.hr_line_id, p.prod_unit_id, p.po_id, p.clr_id, p.mr_operation_type_id) as group_key"))
                                        ->leftJoin('pt_sewing_daily_line_targets as t', 'p.pt_daily_line_target_id', 't.id')
                                        ->where('p.prod_date', '=', $request->production_date)
                                        ->where('p.prod_unit_id', $request->unit_id)
                                        ->where('p.mr_operation_type_id', $oprId);

                if (count($ignoreLines) > 0) {
                    $todaysProduction = $todaysProduction->whereNotIn('t.hr_line_id', $ignoreLines);
                }

                if (isset($request->floors) && count($request->floors) > 0) {
                    if (!in_array('all', $request->floors)) {
                        $todaysProduction = $todaysProduction->whereIn('t.hr_floor_id', $request->floors);
                    }
                }

                $todaysProduction = $todaysProduction->get();

                $poIds = $todaysProduction->pluck('po_id')->toArray();
                $lineIds = array_unique($todaysProduction->pluck('hr_line_id')->toArray());

                $washableOrders = [];
                if ((int)$oprId == Line::OPR_FINISHING && $status == 'Out') {
                    $washableOrders = collect(DB::table('mr_order_operation_n_cost')
                    ->where('mr_operation_opr_id', LINE::OPR_WASH)
                    ->whereIn('mr_order_entry_order_id',collect($todaysProduction)->pluck('order_id')->unique()->all())
                    ->pluck('mr_order_entry_order_id')
                    ->toArray())->unique()->all();
                }

                // dd($washableOrders);

                $getDailyProductionAllData = DB::table('daily_productions as p')
                                                ->leftJoin('pt_sewing_daily_line_targets as t','p.pt_daily_line_target_id', 't.id')
                                                ->select('p.id', 'p.hr_unit_id', 't.hr_line_id', 'p.stl_id', 'p.order_id',
                                                 'p.mr_operation_type_id', 'p.po_id', 'p.clr_id', 'p.prod_qty', 'p.status',
                                                 DB::raw("CONCAT_WS('-',t.hr_line_id, p.prod_unit_id, p.po_id, p.clr_id,
                                                 p.mr_operation_type_id) as group_key"),DB::raw("CONCAT_WS('-',p.prod_unit_id, p.po_id, p.clr_id, p.mr_operation_type_id) as gkey"),
                                                 'p.prod_date','p.prod_unit_id')
                                                ->where('p.prod_date', '<=', $request->production_date)
                                                ->whereIn('p.po_id', $poIds)
                                                ->where('p.prod_unit_id', $request->unit_id)
                                                ->whereIn('t.hr_line_id', $lineIds);

                $finishingData = DB::table('daily_productions as p')
                                    ->leftJoin('pt_sewing_daily_line_targets as t','p.pt_daily_line_target_id', 't.id')
                                    ->select('p.id', 'p.hr_unit_id', 't.hr_line_id', 'p.stl_id', 'p.order_id',
                                    'p.mr_operation_type_id', 'p.po_id', 'p.clr_id', 'p.prod_qty', 'p.status',
                                    DB::raw("CONCAT_WS('-',t.hr_line_id, p.prod_unit_id, p.po_id, p.clr_id,
                                    p.mr_operation_type_id) as group_key"),DB::raw("CONCAT_WS('-',p.prod_unit_id, p.po_id, p.clr_id, p.mr_operation_type_id) as gkey"),
                                    'p.prod_date','p.prod_unit_id')
                                    ->where('p.prod_date', '<=', $request->production_date)
                                    ->whereIn('p.po_id', $poIds)
                                    ->where('p.prod_unit_id', $request->unit_id)
                                    ->where('mr_operation_type_id', Line::OPR_FINISHING)->where('status','Out')->get();
                // dd($finishingData);
                $sewing_wash_production_data = [];
                if((int)$oprId == Line::OPR_FINISHING && $status == 'Out')
                {
                    $sewing_wash_production_data = DB::table('daily_productions as p')
                                                ->leftJoin('pt_sewing_daily_line_targets as t','p.pt_daily_line_target_id', 't.id')
                                                ->select('p.id', 'p.hr_unit_id', 't.hr_line_id', 'p.stl_id', 'p.order_id','p.prod_date',
                                                 'p.mr_operation_type_id', 'p.po_id', 'p.clr_id', 'p.prod_qty', 'p.status','p.rewash_qty',
                                                  DB::raw("CONCAT_WS('-',p.prod_unit_id, p.po_id, p.clr_id, p.mr_operation_type_id) as group_key"))
                                                ->where([['p.prod_date', '<=', $request->production_date],['p.prod_unit_id', $request->unit_id],['p.status','Out']])
                                                ->whereIn('p.po_id', $poIds)
                                                ->whereIn('p.mr_operation_type_id', [Line::OPR_SEWING, Line::OPR_WASH])
                                                ->get()
                                                ->groupBy('group_key');
                }
                // dd($sewing_wash_production_data);

                if (count($ignoreLines) > 0) {
                    $getDailyProductionAllData = $getDailyProductionAllData->whereNotIn('t.hr_line_id', $ignoreLines);
                }

                if (isset($request->floors) && count($request->floors) > 0) {
                    if (!in_array('all', $request->floors)) {
                        $getDailyProductionAllData = $getDailyProductionAllData->whereIn('t.hr_floor_id', $request->floors);
                    }
                }

                $getDailyProductionAllData = $getDailyProductionAllData->get();

                $poIdsForFinishProduction = $getDailyProductionAllData->pluck('po_id')->unique()->toArray();

                $dpsFinishProdByLine1 = DB::table("daily_productions as dp")
                    ->select(
                        // 'dp.id', "dp.pt_daily_line_target_id", "pt.hr_line_id", "dp.po_id", "dp.mr_operation_type_id", "dp.status", "dp.prod_qty",
                        // DB::raw("CONCAT_WS('-', dp.pt_daily_line_target_id, dp.po_id, dp.mr_operation_type_id, status) as grp_key"),
                        DB::raw("SUM(dp.prod_qty) as total"),
                        DB::raw("CONCAT_WS('-', dp.prod_unit_id, pt.hr_line_id, dp.po_id, dp.mr_operation_type_id, dp.status) as gkey")
                    )
                    ->leftJoin("pt_sewing_daily_line_targets as pt", "pt.id", "dp.pt_daily_line_target_id")
                    // ->whereIn('pt_daily_line_target_id', $pts)
                    ->where("mr_operation_type_id", LINE::OPR_FINISHING)
                    ->whereIn('dp.po_id', $poIdsForFinishProduction)
                    // ->where('dp.po_id', [41059])
                    ->groupBy('gkey')
                    ->get()->keyBy('gkey');

                // dd($dpsFinishProdByLine1);

                // dd(collect($getDailyProductionAllData));
                // $getDailyProductionAllData = DB::table('daily_productions as p')
                //                                 ->leftJoin('pt_sewing_daily_line_targets as t','p.pt_daily_line_target_id', 't.id')
                //                                 ->select('p.id', 'p.hr_unit_id', 'p.stl_id', 'p.order_id', 'p.mr_operation_type_id', 'p.po_id', 'p.clr_id', 'p.prod_qty', 'p.status', DB::raw("CONCAT_WS('-',t.hr_line_id, p.hr_unit_id, p.po_id, p.clr_id, p.mr_operation_type_id) as group_key"))
                //                                 ->where('p.prod_date', '<=', $request->production_date)
                //                                 ->get();

                $outSideLines = [641,642,643];

                $groupProdSum = [];
                if($oprId == Line::OPR_CUTTING) {
                    $groupProdSum['Out'] = collect($getDailyProductionAllData)->where('mr_operation_type_id', Line::OPR_CUTTING)->where('status', DailyProduction::STATUS_OUT)->groupBy('group_key', true)->map(function($q) {
                        return $q->sum('prod_qty') ?? 0;
                    });
                } else {
                    $groupProdSum['In'] = collect($getDailyProductionAllData)->where('status', DailyProduction::STATUS_IN)->whereNotIn('hr_line_id', $outSideLines)->groupBy('group_key', true)->map(function($q) {
                        return $q->sum('prod_qty') ?? 0;
                    });

                    if($status == DailyProduction::STATUS_OUT) {
                        $groupProdSum['Out'] = collect($getDailyProductionAllData)->where('status', DailyProduction::STATUS_OUT)->whereNotIn('hr_line_id', $outSideLines)->groupBy('group_key', true)->map(function($q) {
                            return $q->sum('prod_qty') ?? 0;
                        });
                        // dd($groupProdSum['Out']);
                    }
                }

                $protectedLines = array_merge($outSideLines, $ignoreLines); // contains outside line and ignore lines like 21 of MBM and 29 of CEIL

                $target = DB::table('pt_sewing_daily_line_targets')
                                ->select('id','hr_unit_id', 'hr_floor_id', 'hr_line_id', 'production_date', 'hour', 'target_qty')
                                ->where(['hr_unit_id'=>$request->unit_id, 'production_date'=>$request->production_date])
                                ->where('opr_id', $request->opr_id)
                                ->whereNotIn('hr_line_id', $protectedLines);

                if (isset($request->floors) && count($request->floors) > 0) {
                    if (!in_array('all', $request->floors)) {
                        $target = $target->whereIn('hr_floor_id', $request->floors);
                    }
                }

                $target = $target->orderBy('id','asc')->get();

                $getTarget = $target->keyBy('id');

                $hrLines = $target->pluck('hr_line_id')->toArray();

                $floors = DB::table('hr_line')->select('hr_line_floor_id', 'hr_line_id')->whereIn('hr_line_id', $hrLines)->get()->keyBy('hr_line_id')->toArray();

                $getTarget = collect($getTarget)->map(function($q) use ($floor, $line, $floors) {
                    $q->floor_name = $floor[$floors[$q->hr_line_id]->hr_line_floor_id]['hr_floor_name'] ?? '';
                    $q->line_name = $line[$q->hr_line_id]['hr_line_name'] ?? '';
                    $q->serial = $line[$q->hr_line_id]['serial'] ?? '';

                    return $q;
                })->sortBy('serial');

                $targetId = collect($getTarget)->pluck('id');
                $prodQuery = DB::table('daily_productions as p')
                                ->select('p.*', 'p.prod_qty as prev_qty',
                                // 's.stl_no',
                                'p.e_stl_no as stl_no',
                                // 'o.order_code',
                                'p.e_order_code as order_code',
                                // DB::raw('CASE WHEN po.ref_po_no IS NOT NULL THEN po.ref_po_no ELSE po.po_no END as po_no'),
                                'p.e_po_no as po_no',
                                't.hr_line_id')
                                ->leftJoin('mr_style as s', 'p.stl_id', 's.stl_id')
                                ->leftJoin('mr_order_entry as o', 'p.order_id', 'o.order_id')
                                ->leftJoin('mr_purchase_order as po', 'p.po_id', 'po.po_id')
                                ->leftJoin('pt_sewing_daily_line_targets as t','p.pt_daily_line_target_id', 't.id')
                                ->whereNotIn('t.hr_line_id', $protectedLines)
                                ->whereIn('p.pt_daily_line_target_id', $targetId)
                                ->where('p.mr_operation_type_id', $request->opr_id)
                                ->where('p.prod_unit_id', $request->unit_id);

                if($request->status == DailyProduction::STATUS_IN) {
                    $prodQuery->where('p.status', DailyProduction::STATUS_IN);
                }

                if($request->status == DailyProduction::STATUS_OUT) {
                    $prodQuery->where('p.status', DailyProduction::STATUS_OUT);
                }

                if (isset($request->floors) && count($request->floors) > 0) {
                    if (!in_array('all', $request->floors)) {
                        $prodQuery = $prodQuery->whereIn('t.hr_floor_id', $request->floors);
                    }
                }

                $getProduction = $prodQuery->get();
                $poIds2ChkAlreadyLocked = $getProduction->pluck('po_id')->toArray();

                $lockPo = DB::table('daily_productions as dp')
                            ->select('pt.hr_line_id','dp.po_id', 'dp.prod_date', DB::raw("CONCAT_WS('-',dp.po_id, dp.pt_daily_line_target_id) as key_prod"), DB::raw("CONCAT_WS('-',dp.po_id, pt.hr_line_id) as po_line_key"))
                            ->leftJoin('pt_sewing_daily_line_targets as pt', 'pt.id', 'dp.pt_daily_line_target_id')
                            ->whereIn('po_id', $poIds2ChkAlreadyLocked)
                            ->where('dp.out_status', 1)
                            ->get()
                            ->keyBy('po_line_key');
                // dd($lockPo);

                $maxProductionDates = null;
                if($request->status == DailyProduction::STATUS_OUT) {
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
                                            ->whereNotIn('pt.hr_line_id', $protectedLines)
                                            ->groupBy("group_key")->get()->keyBy('group_key');
                }


                $poWiseProd = collect($getProduction)->where('status', DailyProduction::STATUS_OUT)->groupBy('po_id', true)->map(function($q){
                    return $q->po_qty = collect($q)->sum('prod_qty')??0;
                });

                $status = $request->status;
                $operationId =$request->opr_id;
                $productionDate = $request->production_date;
                $productionData = $getProduction;
                $poIds = collect($getProduction)->pluck('po_id')->unique();

                if ($request->status == DailyProduction::STATUS_OUT && (intval($oprId) == Line::OPR_SEWING)) {
                    $productionIds = collect($getProduction)->pluck('id');
                    $lineLoading = DB::table('daily_production_target as pt')
                                        ->select('t.id as target_id', 'p.line', 'p.order_no', 'p.po_no', 't.plan_date', 't.plan_target', 'pt.production_id')
                                        ->join('line_loading_target as t', 'pt.target_id', 't.id')
                                        ->join('line_loading_plan as p', 't.line_loading_id', 'p.id')
                                        ->whereIn('pt.production_id', $productionIds);

                    // if (isset($request->floors) && count($request->floors) > 0) {
                    //     if (!in_array('all', $request->floors)) {
                    //         $lineLoading = $lineLoading->whereIn('pt.hr_floor_id', $request->floors);
                    //     }
                    // }

                    $lineLoading = $lineLoading->get()->groupBy('production_id', true);
                } else {
                    $lineLoading = [];
                }

                $detailsProData = collect($getProduction)->groupBy(function($item, $key) use ($floor, $line, $color, $productionData, $getTarget, $status, $poWiseProd, $productionDate, $operationId,
                $getDailyProductionAllData, $groupProdSum, $lineLoading) {
                    return $item->pt_daily_line_target_id.'-'.$item->po_id.'-'.$item->clr_id;
                })->map(function($q) use ($floor, $line, $color, $productionData, $getTarget, $status, $poWiseProd, $productionDate, $operationId,
                $getDailyProductionAllData, $groupProdSum,
                $lineLoading, $maxProductionDates, $lockPo,$washableOrders,$sewing_wash_production_data,$request,$finishingData, $dpsFinishProdByLine1) {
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


                    $p->lock_status = isset($lockPo[$p->po_id . '-' . $p->hr_line_id]) ? $lockPo[$p->po_id . '-' . $p->hr_line_id]->prod_date : false;
                    $p->clr_name = isset($color[$p->clr_id]) ? $color[$p->clr_id]->clr_name : '';
                    $pro = collect($productionData)->where('pt_daily_line_target_id', $p->pt_daily_line_target_id)->where('po_id', $p->po_id)->where('clr_id', $p->clr_id);

                    $p->in_qty = $pro->where('status', DailyProduction::STATUS_IN)->pluck('prod_qty')->first() ?? 0;
                    $p->out_qty = $pro->where('status', DailyProduction::STATUS_OUT)->pluck('prod_qty')->first() ?? 0;

                    $p->po_status = collect($getDailyProductionAllData)->where('status', $status)->where('id', $p->id)->count() != 0 ?$p->po_status:$p->po_status = '0';
                    //
                    if($status === DailyProduction::STATUS_OUT && $operationId == Line::OPR_SEWING ) {
                        if(isset($lineLoading[$p->id])) {
                            $p->line_loading_plan_target = collect($lineLoading[$p->id])->map(function($s){
                                return collect($s)->except(['production_id']);
                            })->values();
                        } else {
                            $p->line_loading_plan_target = [];
                        }
                    }

                    $sum_key = $p->hr_line_id.'-'.$p->prod_unit_id.'-'.$p->po_id.'-'.$p->clr_id.'-'.$operationId;
                    if($status === DailyProduction::STATUS_OUT && $operationId == Line::OPR_CUTTING ) {

                        $p->wpInQty = $p->clr_qty;
                        $p->totalQty = $groupProdSum['Out'][$sum_key]??0;
                        $p->wp = (int) $p->wpInQty - $p->totalQty;
                        $p->in_qty= $p->totalQty;
                    }

                    if( $operationId != Line::OPR_CUTTING ) {
                        if($status === DailyProduction::STATUS_OUT) {
                            $p->wpInQty = $groupProdSum['In'][$sum_key] ?? 0;
                            $p->in_qty = $p->wpInQty;

                            $p->totalQty = $groupProdSum['Out'][$sum_key] ?? 0;
                            $p->wp = (int) $p->wpInQty -  $p->totalQty;
                        }

                        $p->deletable = ($p->in_qty == 0 && $p->out_qty == 0) ? true : false;
                    }

                    if($status === DailyProduction::STATUS_IN && $operationId != Line::OPR_CUTTING) {
                        $p->out_qty = 0;
                        $p->wpInQty = $p->in_qty;
                        $p->wp =  $p->in_qty - $p->out_qty;
                        $p->totalQty = $groupProdSum['In'][$sum_key] ?? 0;
                    }

                    if($status === DailyProduction::STATUS_OUT && $operationId == Line::OPR_FINISHING ) {
                        // dd($status);
                        // if(in_array($p->order_id,$washableOrders)) {
                        //     $p->wpInQty = isset($sewing_wash_production_data[$p->hr_unit_id.'-'.$p->po_id.'-'.$p->clr_id.'-'.Line::OPR_WASH])? (collect($sewing_wash_production_data[$p->hr_unit_id.'-'.$p->po_id.'-'.$p->clr_id.'-'.Line::OPR_WASH])->sum('prod_qty') - collect($sewing_wash_production_data[$p->hr_unit_id.'-'.$p->po_id.'-'.$p->clr_id.'-'.Line::OPR_WASH])->sum('rewash_qty')) : 0;
                        // } else {
                        //     $p->wpInQty = isset($sewing_wash_production_data[$p->hr_unit_id.'-'.$p->po_id.'-'.$p->clr_id.'-'.Line::OPR_SEWING]) ? collect($sewing_wash_production_data[$p->hr_unit_id.'-'.$p->po_id.'-'.$p->clr_id.'-'.Line::OPR_SEWING])->sum('prod_qty') : 0;
                        // }
                        // if ($p->po_id == 39167) {
                        //     dd($p->prod_unit_id . '-' . $p->hr_line_id . '-' . $p->po_id . '-3-In', $p->prod_unit_id . '-' . $p->hr_line_id . '-' . $p->po_id . '-3-Out', $dpsFinishProdByLine1[$p->prod_unit_id . '-' . $p->hr_line_id . '-' . $p->po_id . '-3-In']??0, $dpsFinishProdByLine1[$p->prod_unit_id . '-' . $p->hr_line_id . '-' . $p->po_id . '-3-Out']??0, $p);
                        // }

                        // $p->wpInQty = $finishingData->where('mr_operation_type_id',3)->where('prod_date','<=',$request->production_date)->where('status','In')->where('po_id',$p->po_id)->sum('prod_qty');
                        // $totalFinishQty = $finishingData->where('mr_operation_type_id',3)->where('prod_date','<=',$request->production_date)->where('status','Out')->where('po_id',$p->po_id)->sum('prod_qty');
                        // dd($p->wpInQty,$totalFinishQty,$p->out_qty,$finishingData->where('mr_operation_type_id',3));
                        // $p->in_qty = $p->wpInQty -  ($totalFinishQty - $p->out_qty);
                        $p->wp = $p->in_qty - $p->totalQty;
                        // $p->in_qty = $p->in_qty - $p->totalQty < 0 ? 0 : $p->in_qty - $p->totalQty;
                        // $p->wp = $p->wpInQty - $finishingData->where('mr_operation_type_id',3)->where('prod_date','<',$request->production_date)->where('status','Out')->where('po_id',$p->po_id)->sum('prod_qty');
                        // $p->totalQty = $totalFinishQty - $p->out_qty;
                        // dd($p->wpInQty,$totalFinishQty,$p->in_qty,$p->wp,$p->totalQty);
                    }

                    $prodQty = $poWiseProd[$p->po_id] ?? 0;
                    $p->remaining_qty = $p->clr_qty - $prodQty;
                    $p->washing_status = $pro->where('status', 'In')->pluck('washing_status')->first() ?? '';

                    return $p;
                });
                // dd($detailsProData);
                $alreadyProcessedLines = [];
                $prodData = collect($getTarget)->sortBy('serial')->groupBy('hr_floor_id', true)->map(function($f, $fk) use ($floor, $line, $detailsProData, $floors, &$alreadyProcessedLines) {
                    return collect($f)->map(function($l) use ($floor, $line, $detailsProData, $floors, &$alreadyProcessedLines) {
                        if (!isset($alreadyProcessedLines[$l->hr_line_id])) {
                            $alreadyProcessedLines[$l->hr_line_id] = $l->hr_line_id;
                            $l->value = collect($detailsProData)->where('pt_daily_line_target_id', $l->id)->values();
                            $l->floor_name = $floor[$floors[$l->hr_line_id]->hr_line_floor_id]['hr_floor_name'] ?? '';
                            $l->line_name = $line[$l->hr_line_id]['hr_line_name'];
                            $l->in_qty = collect($l->value)->sum('in_qty') ?? 0;
                            $l->out_qty = collect($l->value)->sum('out_qty') ?? 0;
                            $totalCount = count($l->value);
                            $l->row_count = $totalCount > 1 ? $totalCount + 2 : $totalCount + 1;

                            return $l;
                        } else {
                            return false;
                        }
                        
                    })->filter()->values();
                })->values();
                $data['value'] = $prodData;
            }
        } catch (Exception $e) {
            $data['type'] = 'error';
            $data['message'] = $e->getMessage();
        }

        return response()->json($data);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response | \Illuminate\Http\JsonResponse 
     */
    public function store(Request $request)
    {
        try {
            $user = auth()->user();
            $special_entry = $user ? $user->can('Special Production Entry') : false;

            if ($request->has('input')
                && isset($request->input['unit_id'])
                && isset($request->input['opr_id'])
                && (int)$request->input['unit_id'] == Unit::MBM
                && (int)$request->input['opr_id'] == Line::OPR_CUTTING && !$special_entry)
            {
                throw new UserDisplayableException("Cutting operation with Daily Production Entry service is not allowed!");
            }

            return $this->productionService->storeProcess($request);
        } catch (Exception $exception) {
            return response()->json(['status' => 'error', 'message' => $exception->getMessage()], 400);
        }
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
    public function deleteDailyProductions(Request $request)
    {
        DB::beginTransaction();
        try {
            if (!$request->has('daily_production_ids')) {
                throw new UserDisplayableException("Invalid Request!");
            }

            $status = DailyProduction::whereIn('id', $request->daily_production_ids)->delete();

            if (!$status) {
                throw new UserDisplayableException("Something went wrong while performing delete operation.");
            }

            DB::commit();

            return response()->json(['stauts' => 'success', 'message' => "Delete Operation Successful!"], 200);
        } catch (Exception $ex) {
            DB::rollBack();

            return response()->json(['status' => 'error', 'message' => $ex->getMessage()], 500);
        }
    }

    public function getPo_old_function(Request $request)
    {

        // $request->input['production_date'];
        $data['type'] = 'success';
        // $turnOfSize = false;
        try {
            if($request->input['status'] == 'outside_Out')
            {
                $po_list = DB::table('mr_purchase_order as po')
                ->join('mr_order_entry as o','po.mr_order_entry_order_id','o.order_id')
                ->join('mr_style as s','o.mr_style_stl_id','s.stl_id')
                ->join('mr_country as c','po.po_delivery_country','c.cnt_id')
                ->join('mr_material_color as mc','po.clr_id','mc.clr_id')
                ->when(!empty($request->search['po']),function($q) use ($request){
                    $q->where('po.po_no','LIKE',"%".$request->search['po']."%");
                })
                ->when(!empty($request->search['style']),function($q) use ($request){
                    $q->where('s.stl_no','LIKE',"%".$request->search['style']."%");
                })
                ->when(!empty($request->search['order']),function($q) use ($request){
                    $q->where('o.order_code','LIKE',"%".$request->search['order']."%");
                })
                ->when(!empty($request->search['date']),function($q) use ($request){
                    $q->where('po.po_ex_fty',$request->search['date']);
                })
                ->selectRaw("po.po_id,po.po_no,po.po_ex_fty,po.po_qty as clr_qty,s.stl_id,s.stl_no,o.order_id,o.order_code,
                mc.clr_id,mc.clr_name,mc.clr_code,mc.clr_addt_name,c.cnt_name,po.po_type,null as out_qty,'0' as out_status,o.unit_id")
                ->get();
                $data['value'] = $po_list;
            }else{

                if (!$request->has('input')) {
                    throw new UserDisplayableException('Bad requrest with out input.');
                }
                $user = auth()->user();
                $special_entry = $user ? $user->can('Special Production Entry') : false;
                if (isset($request->input['unit_id'])
                    && isset($request->input['opr_id'])
                    && (int)$request->input['unit_id'] == Unit::MBM
                    && (int)$request->input['opr_id'] == Line::OPR_CUTTING && !$special_entry)
                {
                    throw new UserDisplayableException("PO can not be displayed for cutting production!");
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
                $poWiseTotalInNOut = [];
                $poWiseCuttingOutData = [];
                // get po Id
                if((int)$oprId == 1) {
                    $query = DB::table('mr_purchase_order as p')
                                //->select('p.po_id', 'p.po_no', 'p.po_qty as clr_qty', 'p.po_delivery_country', 'p.clr_id', 'p.po_ex_fty', 'o.order_id', 'o.order_code','o.mr_style_stl_id as stl_id', 'o.unit_id as hr_unit_id', 'p.remarks', 'p.created_at')
                                ->select('p.po_id', 'p.mr_order_entry_order_id as order_id',
                                DB::raw('CASE WHEN p.ref_po_no IS NOT NULL THEN p.ref_po_no ELSE p.po_no END as po_no'),
                                // 'p.po_no',
                                'p.po_qty as clr_qty', 'p.po_delivery_country', 'p.clr_id', 'p.po_ex_fty', 'p.remarks', 'p.created_at', 'p.ref_po_no');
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
                        $getPo = $query->orderBy('p.po_ex_fty', 'asc')->limit(10)->get();
                    } else {
                        $query = $query->leftJoin('mr_order_entry as o', 'o.order_id', 'p.mr_order_entry_order_id')->leftJoin('mr_style as stl', 'stl.stl_id', 'o.mr_style_stl_id');
                        $query->where(function ($q) use ($request) {
                            $q->whereNull('p.closing_date')->orWhere('p.closing_date', '>=', $request->input['production_date']);
                        });
                        // $query = $query->whereNull("p.closing_date")->orWhere("p.closing_date", ">=", $request->input['production_date']);
                        if (!is_null($request->search['po'])) {
                            $query->where(function($q) use($request) {
                                $q->where('p.po_no', 'LIKE', '%'.$request->search['po'].'%')
                                ->orWhere('p.ref_po_no', 'LIKE', '%'.$request->search['po'].'%');
                            });
                            // $query = $query->where('p.po_no', 'LIKE', '%'.$request->search['po'].'%')
                            //                 ->orWhere('p.ref_po_no', 'LIKE', '%'.$request->search['po'].'%');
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
                        // $query = $query->where("p.closing_date", NULL)->orWhere("p.closing_date");
                        $getPo = $query->orderBy('p.po_ex_fty', 'asc')->get();

                        // dd(DB::getQueryLog());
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
                    $getDailyProductionAllData = DB::table('daily_productions as dp')
                                                    ->select('pt.hr_line_id', 'dp.id', 'dp.hr_unit_id', 'dp.stl_id', 'dp.order_id', 'dp.mr_operation_type_id', 'dp.po_id', 'dp.clr_id', 'dp.prod_qty', 'dp.status', 'dp.po_status',
                                                    DB::raw("CONCAT_WS('-', dp.hr_unit_id, dp.po_id, dp.clr_id, dp.mr_operation_type_id) as group_key"))
                                                    ->leftJoin("pt_sewing_daily_line_targets as pt", "pt.id", "dp.pt_daily_line_target_id")
                                                    ->where('dp.prod_unit_id', $unitId)
                                                    // ->where("pt.hr_line_id", $request->data['hr_line_id'])
                                                    // ->where('dp.po_id', '42506') // need to comment out
                                                    ->get();

                    $onlyRequestedLineProduction = $getDailyProductionAllData->where("hr_line_id", $request->data['hr_line_id'])->groupBy('po_id');

                    $poWiseTotalInNOut = $onlyRequestedLineProduction->map(function ($data, $poId) {
                        return [
                            'total_in' => $data->where('status', 'In')->sum('prod_qty'),
                            'total_out' => $data->where('status', 'Out')->sum('prod_qty')
                        ];
                    });

                    // dd($poWiseTotalInNOut, $onlyRequestedLineProduction, $onlyRequestedLineProduction->where('status', 'In')->sum('prod_qty'), $onlyRequestedLineProduction->where('status', 'Out')->sum('prod_qty'));

                    if((int)$oprId == Line::OPR_SEWING) {
                        $operaId = [Line::OPR_CUTTING];
                        $ignoreId = [Line::OPR_FINISHING];
                    } elseif((int)$oprId == Line::OPR_WASH) {
                        $operaId = [Line::OPR_CUTTING, Line::OPR_SEWING];
                        $ignoreId = [Line::OPR_FINISHING];
                    } elseif((int)$oprId == Line::OPR_FINISHING) {
                        $operaId = [Line::OPR_WASH, Line::OPR_SEWING, Line::OPR_CUTTING];
                        // $ignoreId = [Line::OPR_FINISHING];
                    } else {
                        $operaId = [Line::OPR_SEWING];
                        $ignoreId = [Line::OPR_FINISHING];
                    }

                    if ((int)$oprId == Line::OPR_FINISHING && $status == 'Out') {
                        $getDailyProdRec = collect($getDailyProductionAllData)->whereIn('mr_operation_type_id', [Line::OPR_SEWING, Line::OPR_WASH])->where('status', 'Out');
                    } else {
                        $getDailyProdRec = collect($getDailyProductionAllData)->whereIn('mr_operation_type_id', $operaId);

                        if (isset($ignoreId)) {
                            $getDailyProdRec = $getDailyProdRec->whereNotIn('mr_operation_type_id', $ignoreId);
                        }
                    }

                    $dpData = clone($getDailyProductionAllData);
                    $getDailyProductionAllData = collect($getDailyProductionAllData)->whereIn('mr_operation_type_id', [$oprId]);
                    $getPurchaseIds = array_unique(array_column($getDailyProdRec->toArray(), 'po_id'));
                    // dd($getPurchaseIds);
                    /*$lineLoadingPlan = DB::table('line_loading_plan')->select('id', 'po_id')->whereIn('po_id', $getPurchaseIds)->pluck('id', 'po_id');*/
                    $lineLoadingPlan = [];
                    // $getOrdIds = array_unique(array_column($getDailyProdRec->toArray(), 'order_id'));
                                                    // dd($getOrdIds);
                    // DB::enableQueryLog();
                    $query = DB::table('mr_purchase_order as p')
                                ->select('p.po_id', 'p.mr_order_entry_order_id as order_id', 'o.order_code', 'stl.stl_no',
                                        DB::raw('CASE WHEN p.ref_po_no IS NOT NULL THEN p.ref_po_no ELSE p.po_no END as po_no'),
                                        'p.po_no as po_no_original',
                                        'p.po_qty as clr_qty', 'p.po_delivery_country', 'p.clr_id', 'p.po_ex_fty', 'p.remarks', 'p.created_at', 'p.ref_po_no', 'p.ref_po_id');
                                // ->leftJoin('mbmcomm.export_child_po_info as expo', 'expo.mr_purchase_order_id', 'p.po_id')
                                // ->leftJoin('mbmcomm.export_master as em', 'em.id', 'expo.export_master_id')
                                // ->where('export_status', '!=', 1)
                                // ->where('em.ex_factory_date', '>', $request->input['production_date'])
                                // ->orWhereNull('em.ex_factory_date')
                                // ->whereIn('p.po_id', $getPurchaseIds);

                                // dd("p.closing_date IS NULL OR p.closing_date >= " . $request->input['production_date']);
                    // $query = $query->whereRaw("p.closing_date IS NULL OR p.closing_date >= " . $request->input['production_date']);

                    $query = $query->leftJoin('mr_order_entry as o', 'o.order_id', 'p.mr_order_entry_order_id')->leftJoin('mr_style as stl', 'stl.stl_id', 'o.mr_style_stl_id');
                    if($poIds != '') {
                        $query->whereNotIn('p.po_id', $poIds);
                    }
                    $query = $query->where(function ($q) use ($request) {
                        $q->where("p.closing_date", NULL)->orWhere("p.closing_date", ">=", $request->input['production_date']);
                    });
                        // ->where('po_id', 42926)


                    if (isset($request->search) && isset($request->search['po']) && !is_null($request->search['po'])) {
                        // dd("here i am");
                        // $query->where(DB::raw("CONCAT_WS('-', p.po_no, p.ref_po_no)"), 'LIKE', '%' . $request->search['po'] . '%');
                        $query->where(function ($q) use ($request) {
                            $q->where('p.ref_po_no', 'LIKE', '%' . $request->search['po'] . '%')
                              ->orWhere('p.po_no', 'LIKE', '%' . $request->search['po'] . '%');
                        });
                    }

                    $getPo = $query->get();
                    // dd(DB::getQueryLog());
                    // dd($getPo);
                    // $poWiseCuttingOutData[] = [];
                    if (!$request->has('search') || $request->search['req_type'] == null) {
                        // $query = $query->whereBetween('p.po_ex_fty', [$start_date, $end_date]);
                        $getPo = $query->orderBy('p.po_ex_fty', 'asc')->limit(10)->get();
                    } else {
                        $getPo = $query->orderBy('p.po_ex_fty', 'asc')->get();


                        if (!is_null($request->search['po'])) {
                            // $getPo = $getPo->filter(function($po) use ($request) {
                            //     // dd($po->po_no_original, $po->po_no, $request->search['po']);
                            //     return strpos($po->po_no, $request->search['po']) !== false;
                            // });

                            // dd($getPo);

                            $pos = $getPo->pluck('po_id')->unique()->toArray();
                            $refPos = $getPo->pluck('ref_po_id')->unique()->toArray();
                            $poIds = array_merge($pos, $refPos);
                            // dd($poIds);
                            $onlyPoProductionData = $dpData->filter(function ($data) use ($poIds) {
                                return in_array($data->po_id, $poIds);
                            })->groupBy('mr_operation_type_id')->map(function ($_data) {
                                return $_data->groupBy('po_id');
                            });

                            if (isset($onlyPoProductionData[1])) {
                                $onlyPoProductionData[1]->map(function ($data, $poId) use (&$poWiseCuttingOutData) {
                                    $poWiseCuttingOutData[$poId] = $data->sum('prod_qty');
                                });
                            }

                            // dd($poWiseCuttingOutData);

                            // dd($getDailyProductionAllData);
                            // dd(count());
                            // dd($getPo);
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
                // dd(DB::getQueryLog());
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
                                    ->select('dp.id', 'o.order_code', 's.stl_no', 'dp.po_id', 'po.po_no', 'po.po_qty', 'clr.clr_name', 'dp.prod_date', 'pt.hr_line_id', DB::raw("CONCAT_WS('-',dp.po_id, pt.hr_line_id) as po_line_key"), 'po.ref_po_no')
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

                                    // dd($getDailyProductionAllData[]);
                // dump($poHasOutStatus);

                $groupProdSum = [];

                if ($oprId == 1) {
                    $groupProdSum['Out'] = collect($getDailyProductionAllData)->where('mr_operation_type_id',1)->where('status','Out')->groupBy('group_key', true)->map(function($q){
                        return $q->sum('prod_qty')??0;
                    });
                }elseif ($oprId == 3) {

                    $groupProdSum['In'] = collect($getDailyProductionAllData)->where('mr_operation_type_id',3)->where('status','In')->groupBy('group_key', true)->map(function($q){
                        return $q->sum('prod_qty')??0;
                    });
                    $groupProdSum['Out'] = collect($getDailyProductionAllData)->where('mr_operation_type_id',3)->where('status','Out')->groupBy('group_key', true)->map(function($q){
                        return $q->sum('prod_qty')??0;
                    });

                    // dd($groupProdSum['In']);
                    // $grouoProdSum['line_finish_id'] = collect($getDailyProductionAllData)->where('mr_operation_type_id',3)->where('status','In')->groupBy('group_key', true)->map(function($q) use ($request) {
                    //     dump($q);
                    //     return $q->sum(function ($_q) use ($request) {
                    //         return $_q->hr_line_id == $request['data']->hr_line_id;
                    //     })??0;
                    // });
                    // dd($request->data['hr_line_id']);
                    $groupProdSum['line_finish_in'] = collect($getDailyProductionAllData)
                        ->where('mr_operation_type_id', 3)
                        ->where('status', 'In')
                        ->groupBy('group_key')
                        ->map(function ($group) use ($request) {
                            return $group->where('hr_line_id', $request->data['hr_line_id'])->sum('prod_qty');
                        });

                    $groupProdSum['line_finish_out'] = collect($getDailyProductionAllData)
                        ->where('mr_operation_type_id', 3)
                        ->where('status', 'Out')
                        ->groupBy('group_key')
                        ->map(function ($group) use ($request) {
                            return $group->where('hr_line_id', $request->data['hr_line_id'])->sum('prod_qty');
                        });

                    // dd($grouoProdSum['line_finish_id']);

                    $groupProdSum['sewing_out'] = collect($getDailyProdRec)->whereIn('po_id',collect($getPo)->pluck('po_id')->all())
                    ->where('mr_operation_type_id',Line::OPR_SEWING)->where('status','Out')->groupBy('group_key', true)->map(function($q){
                        return $q->sum('prod_qty')??0;
                    });
                    $groupProdSum['wash_out'] = collect($getDailyProdRec)->whereIn('po_id',collect($getPo)->pluck('po_id')->all())
                    ->where('mr_operation_type_id',Line::OPR_WASH)->where('status','Out')->groupBy('group_key', true)->map(function($q){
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

                $washableOrders = [];
                if ((int)$oprId == Line::OPR_FINISHING && $status == 'Out') {
                    $washableOrders = DB::table('mr_order_operation_n_cost')
                    ->where('mr_operation_opr_id',9)
                    ->whereIn('mr_order_entry_order_id',collect($getPo)->pluck('order_id')->unique()->all())
                    ->pluck('mr_order_entry_order_id')
                    ->toArray();
                }

                $errorMessages = [];

                $getPo = collect($getPo)
                        ->map(function($q) use ($color, $country, $oprId, $status,
                        $getStyle, $getOrder,
                        $groupProdSum, $lineLoadingPlan, $keyByPoIdDailyProdictions, $poHasExport, $poHasOutStatus, $request,$washableOrders, $getDailyProductionAllData, $poWiseTotalInNOut, $poWiseCuttingOutData, &$errorMessages) {

                            $q->total_cutting_out = isset($poWiseCuttingOutData[$q->po_id]) ? $poWiseCuttingOutData[$q->po_id] : 0;
                            $q->total_cutting_out_on_ref_po = isset($q->ref_po_id) && !is_null($q->ref_po_id) && isset($poWiseCuttingOutData[$q->ref_po_id]) ? $poWiseCuttingOutData[$q->ref_po_id] : 0;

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
                                if($oprId == 3)
                                {
                                    $q->wpInQty = $groupProdSum['line_finish_in'][$sum_key] ?? 0;



                                    // if(in_array($q->order_id,$washableOrders))
                                    // {
                                    //     $q->wpInQty = $groupProdSum['wash_out'][$q->hr_unit_id.'-'.$q->po_id.'-'.$q->clr_id.'-'.Line::OPR_WASH]??0;
                                    // }else{
                                    //     $q->wpInQty = $groupProdSum['sewing_out'][$q->hr_unit_id.'-'.$q->po_id.'-'.$q->clr_id.'-'.Line::OPR_SEWING]??0;
                                    // }

                                    // dd($groupProdSum['line_finish_in'][$sum_key], $groupProdSum['line_finish_out'][$sum_key]);

                                    // dd(in_array($q->order_id,$washableOrders), $q->wpInQty, $sum_key);
                                    $q->totalQty = $groupProdSum['line_finish_out'][$sum_key] ?? 0;
                                    $q->in_qty = (int) $q->wpInQty -  $q->totalQty;

                                    // $q->totalQty = $groupProdSum['Out'][$sum_key]??0;

                                    $q->wp = $q->wpInQty -  $q->totalQty;
                                } else {
                                    if ((int)$oprId == 2) {
                                        $q->in_qty = isset($poWiseTotalInNOut[$q->po_id]) ? $poWiseTotalInNOut[$q->po_id]['total_in'] : 0;
                                        $q->totalQty = isset($poWiseTotalInNOut[$q->po_id]) ? $poWiseTotalInNOut[$q->po_id]['total_out'] : 0;
                                        $q->wp = $q->totalQty - $q->in_qty;
                                    } else {
                                        $q->wpInQty = $groupProdSum['Out'][$sum_key]??0;
                                        $q->in_qty = $q->wpInQty;
                                        $q->wp = (int) $q->wpInQty -  $q->out_qty;
                                        $q->totalQty = $groupProdSum['Out'][$sum_key]??0;
                                    }
                                    // dd($getDailyProductionAllData->where('po_id', $q->po_id)->where('status', "In")->sum('prod_qty'), $getDailyProductionAllData->where('po_id', $q->po_id)->where('status', "Out")->sum('prod_qty'), $q->po_id);

                                }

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

                            $q->is_disable = false;

                            if ($status === 'Out' && (int)$oprId == 2) {
                            // //     // dd($status, (int)$oprId, $q->total_cutting_out);
                                if ($q->total_cutting_out == 0) {
                                    // $q->is_disable = true;
                            //         $msg = "The PO: " . $q->po_no . " you are searching has no cutting production";

                            //         if (!is_null($q->ref_po_no)) {
                            //             $msg .= ", It has Master PO: " . $q->ref_po_no . " has cutting out production: " . $q->total_cutting_out_on_ref_po;
                            //         }

                            //         $msg .= "<br />পিও " . $q->po_no . " এ কোন কাটিং প্রডাকশন নেই";

                            //         if (!is_null($q->ref_po_no)) {
                            //             $msg .= ", এর মাস্টার পিও " . $q->ref_po_no . " তে কাটিং প্ৰডাকশন " . $q->total_cutting_out_on_ref_po;
                            //         }

                            //         $errorMessages[] = $msg;
                            //         // return [];
                            // //         // unset($q);
                                }
                            }

                            return $q;
                        })->filter()->sortByDesc('selection_status');

                $getPo = $getPo->values()->all();

                $_data = [];
                $withRefPo = collect($getPo)->where('ref_po_no', '!=', null);
                if ($withRefPo->count() > 0) {
                    $getPo = collect($getPo)->groupBy('po_no')->map(function($grp) use ($_data) {
                        $x = $grp->first();
                        $x->clr_qty = $grp->sum('clr_qty');

                        // $_data[] = $x;
                        return $x;
                    });
                    // $poGrp = collect($getPo)->groupBy('po_no');

                    // $getPo = collect($getPo)->map(function ($po) use ($poGrp) {
                    //     // dd($po);
                    //     // if ($po->ref_po_no) {
                    //         $po->clr_qty = $poGrp[$po->po_no]->sum('clr_qty');

                    //         return $po;
                    //     // }
                    // })->toArray();
                }


                // $getPo = collect($getPo)->groupBy('po_no')->map(function($grp) use ($_data) {
                //     $x = $grp->first();
                //     $x->clr_qty = $grp->sum('clr_qty');

                //     // $_data[] = $x;
                //     return $x;
                // });


                $data['error_message'] = $errorMessages;
                $data['value'] = $getPo;
            }

        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
            $data['type'] = 'error';
        }
        return response()->json($data);
    }

    public function getPo(Request $request)
    {
        // $request->input['production_date'];
        $data['type'] = 'success';
        // $turnOfSize = false;
        try {
            if($request->input['status'] == 'outside_Out') {
                $po_list = DB::table('mr_purchase_order as po')
                ->leftJoin('mr_order_entry as o','po.mr_order_entry_order_id','o.order_id')
                ->leftJoin('mr_style as s','o.mr_style_stl_id','s.stl_id')
                ->leftJoin('mr_country as c','po.po_delivery_country','c.cnt_id')
                ->leftJoin('mr_material_color as mc','po.clr_id','mc.clr_id')
                ->when(!empty($request->search['po']),function($q) use ($request){
                    $q->where('po.po_no','LIKE',"%".$request->search['po']."%");
                })
                ->when(!empty($request->search['style']),function($q) use ($request){
                    $q->where('s.stl_no','LIKE',"%".$request->search['style']."%");
                })
                ->when(!empty($request->search['order']),function($q) use ($request){
                    $q->where('o.order_code','LIKE',"%".$request->search['order']."%");
                })
                ->when(!empty($request->search['date']),function($q) use ($request){
                    $q->where('po.po_ex_fty',$request->search['date']);
                })
                ->selectRaw("po.po_id,po.po_no,po.po_ex_fty,po.po_qty as clr_qty,s.stl_id,s.stl_no,o.order_id,o.order_code,
                mc.clr_id,mc.clr_name,mc.clr_code,mc.clr_addt_name,c.cnt_name,po.po_type,null as out_qty,'0' as out_status,o.unit_id")
                ->get();

                $poIds = $po_list->pluck('po_id')->unique()->values()->toArray();

                // if opr is sewing then check these po are not in cutting opr on the given unit
                if ($request->input['opr_id'] == Line::OPR_SEWING) {
                    $chkOpr = Line::OPR_CUTTING;
                }

                if ($request->input['opr_id'] == Line::OPR_FINISHING) {
                    $chkOpr = Line::OPR_SEWING;
                }

                $prevOprPo = DB::table("daily_productions")
                    ->select('po_id')
                    ->where("prod_unit_id", $request->input['unit_id'])
                    ->where('mr_operation_type_id', $chkOpr)
                    ->get()->pluck('po_id')->unique()->toArray();

                $data['value'] = $po_list->reject(function ($item) use ($prevOprPo) {
                    return in_array($item->po_id, $prevOprPo);
                })->values();
            }else{
                if (!$request->has('input')) {
                    throw new UserDisplayableException('Bad requrest with out input.');
                }
                $user = auth()->user();
                $special_entry = $user ? $user->can('Special Production Entry') : false;

                if (isset($request->input['unit_id']) 
                    && isset($request->input['opr_id']) 
                    && (int)$request->input['unit_id'] == Unit::MBM 
                    && (int)$request->input['opr_id'] == Line::OPR_CUTTING
                    && !$special_entry) 
                {
                    throw new UserDisplayableException("PO can not be displayed for cutting production!");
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
                $poWiseTotalInNOut = [];
                $poWiseCuttingOutData = [];
                // get po Id
                if((int)$oprId == 1) {
                    $query = DB::table('mr_purchase_order as p')
                                //->select('p.po_id', 'p.po_no', 'p.po_qty as clr_qty', 'p.po_delivery_country', 'p.clr_id', 'p.po_ex_fty', 'o.order_id', 'o.order_code','o.mr_style_stl_id as stl_id', 'o.unit_id as hr_unit_id', 'p.remarks', 'p.created_at')
                                ->select('p.po_id', 'p.mr_order_entry_order_id as order_id',
                                DB::raw('CASE WHEN p.ref_po_no IS NOT NULL THEN p.ref_po_no ELSE p.po_no END as po_no'),
                                // 'p.po_no',
                                'p.po_qty as clr_qty', 'p.po_delivery_country', 'p.clr_id', 'p.po_ex_fty', 'p.remarks', 'p.created_at', 'p.ref_po_no');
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
                        $getPo = $query->orderBy('p.po_ex_fty', 'asc')->limit(10)->get();
                    } else {
                        $query = $query->leftJoin('mr_order_entry as o', 'o.order_id', 'p.mr_order_entry_order_id')
                                        ->leftJoin('mr_style as stl', 'stl.stl_id', 'o.mr_style_stl_id');
                                        // ->where('o.prod_unit', $request->input['unit_id']);
                        $query->where(function ($q) use ($request) {
                            $q->whereNull('p.closing_date')->orWhere('p.closing_date', '>=', $request->input['production_date']);
                        });
                        // $query = $query->whereNull("p.closing_date")->orWhere("p.closing_date", ">=", $request->input['production_date']);
                        if (!is_null($request->search['po'])) {
                            $query->where(function($q) use($request) {
                                $q->where('p.po_no', 'LIKE', '%'.$request->search['po'].'%')
                                ->orWhere('p.ref_po_no', 'LIKE', '%'.$request->search['po'].'%');
                            });
                            // $query = $query->where('p.po_no', 'LIKE', '%'.$request->search['po'].'%')
                            //                 ->orWhere('p.ref_po_no', 'LIKE', '%'.$request->search['po'].'%');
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
                        // $query = $query->where("p.closing_date", NULL)->orWhere("p.closing_date");
                        $getPo = $query->orderBy('p.po_ex_fty', 'asc')->get();

                        // dd(DB::getQueryLog());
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
                    $getDailyProductionAllData = DB::table('daily_productions as dp')
                                                    ->select('pt.hr_line_id', 'dp.id', 'dp.hr_unit_id', 'dp.stl_id', 'dp.order_id', 'dp.mr_operation_type_id', 'dp.po_id', 'dp.clr_id', 'dp.prod_qty', 'dp.status', 'dp.po_status',
                                                    DB::raw("CONCAT_WS('-', dp.hr_unit_id, dp.po_id, dp.clr_id, dp.mr_operation_type_id) as group_key"))
                                                    ->leftJoin("pt_sewing_daily_line_targets as pt", "pt.id", "dp.pt_daily_line_target_id")
                                                    ->where('dp.prod_unit_id', $unitId)
                                                    // ->where("pt.hr_line_id", $request->data['hr_line_id'])
                                                    // ->where('dp.po_id', '42506') // need to comment out
                                                    ->get();

                    $onlyRequestedLineProduction = $getDailyProductionAllData->where("hr_line_id", $request->data['hr_line_id'])->groupBy('po_id');

                    $poWiseTotalInNOut = $onlyRequestedLineProduction->map(function ($data, $poId) {
                        return [
                            'total_in' => $data->where('status', 'In')->sum('prod_qty'),
                            'total_out' => $data->where('status', 'Out')->sum('prod_qty')
                        ];
                    });

                    // dd($poWiseTotalInNOut, $onlyRequestedLineProduction, $onlyRequestedLineProduction->where('status', 'In')->sum('prod_qty'), $onlyRequestedLineProduction->where('status', 'Out')->sum('prod_qty'));

                    if((int)$oprId == Line::OPR_SEWING) {
                        $operaId = [Line::OPR_CUTTING];
                        $ignoreId = [Line::OPR_FINISHING];
                    } elseif((int)$oprId == Line::OPR_WASH) {
                        throw new UserDisplayableException('Wash not allowed here. Use challan.');
                        // $operaId = [Line::OPR_CUTTING, Line::OPR_SEWING];
                        // $ignoreId = [Line::OPR_FINISHING];
                    } elseif((int)$oprId == Line::OPR_FINISHING) {
                        // $operaId = [Line::OPR_WASH, Line::OPR_SEWING, Line::OPR_CUTTING];
                        $operaId = [Line::OPR_SEWING, Line::OPR_WASH];
                        // $ignoreId = [Line::OPR_FINISHING];
                    } else {
                        $operaId = [Line::OPR_SEWING];
                        $ignoreId = [Line::OPR_FINISHING];
                    }

                    if ((int)$oprId == Line::OPR_FINISHING && $status == 'Out') {
                        $getDailyProdRec = collect($getDailyProductionAllData)->whereIn('mr_operation_type_id', [Line::OPR_SEWING, Line::OPR_WASH])->where('status', 'Out');
                    } else {
                        $getDailyProdRec = collect($getDailyProductionAllData)->whereIn('mr_operation_type_id', $operaId);

                        if (isset($ignoreId)) {
                            $getDailyProdRec = $getDailyProdRec->whereNotIn('mr_operation_type_id', $ignoreId);
                        }
                    }

                    $dpData = clone($getDailyProductionAllData);
                    $getDailyProductionAllData = collect($getDailyProductionAllData)->whereIn('mr_operation_type_id', [$oprId]);
                    $getPurchaseIds = array_unique(array_column($getDailyProdRec->toArray(), 'po_id'));
                    // dd($getPurchaseIds);
                    /*$lineLoadingPlan = DB::table('line_loading_plan')->select('id', 'po_id')->whereIn('po_id', $getPurchaseIds)->pluck('id', 'po_id');*/
                    $lineLoadingPlan = [];
                    // $getOrdIds = array_unique(array_column($getDailyProdRec->toArray(), 'order_id'));
                                                    // dd($getOrdIds);
                    // DB::enableQueryLog();
                    $query = DB::table('mr_purchase_order as p')
                                ->select('p.po_id', 'p.mr_order_entry_order_id as order_id', 'o.order_code', 'stl.stl_no',
                                        DB::raw('CASE WHEN p.ref_po_no IS NOT NULL THEN p.ref_po_no ELSE p.po_no END as po_no'),
                                        'p.po_no as po_no_original',
                                        'p.po_qty as clr_qty', 'p.po_delivery_country', 'p.clr_id', 'p.po_ex_fty', 'p.remarks', 'p.created_at', 'p.ref_po_no', 'p.ref_po_id');
                                // ->leftJoin('mbmcomm.export_child_po_info as expo', 'expo.mr_purchase_order_id', 'p.po_id')
                                // ->leftJoin('mbmcomm.export_master as em', 'em.id', 'expo.export_master_id')
                                // ->where('export_status', '!=', 1)
                                // ->where('em.ex_factory_date', '>', $request->input['production_date'])
                                // ->orWhereNull('em.ex_factory_date')
                                // ->whereIn('p.po_id', $getPurchaseIds);

                                // dd("p.closing_date IS NULL OR p.closing_date >= " . $request->input['production_date']);
                    // $query = $query->whereRaw("p.closing_date IS NULL OR p.closing_date >= " . $request->input['production_date']);

                    $query = $query->leftJoin('mr_order_entry as o', 'o.order_id', 'p.mr_order_entry_order_id')
                                ->leftJoin('mr_style as stl', 'stl.stl_id', 'o.mr_style_stl_id');
                                // ->where('o.prod_unit', $request->input['unit_id']);
                                // dd('-',$poIds->count());
                    if($poIds->count() > 0) {
                        $query->whereNotIn('p.po_id', $poIds);
                    }
                    $query = $query->where(function ($q) use ($request) {
                        $q->where("p.closing_date", NULL)->orWhere("p.closing_date", ">=", $request->input['production_date']);
                    });
                        // ->where('po_id', 42926)
                        

                    if (isset($request->search) && isset($request->search['po']) && !is_null($request->search['po'])) {
                        // dd("here i am");
                        // $query->where(DB::raw("CONCAT_WS('-', p.po_no, p.ref_po_no)"), 'LIKE', '%' . $request->search['po'] . '%');
                        $query->where(function ($q) use ($request) {
                            $q->where('p.ref_po_no', 'LIKE', '%' . $request->search['po'] . '%')
                              ->orWhere('p.po_no', 'LIKE', '%' . $request->search['po'] . '%');
                        });
                    }

                    $getPo = $query->orderBy('p.po_ex_fty', 'asc')->get();

                    // dd($getPo);

                    if (!empty($request->input['outside'])) {
                        $osOrders = DB::table("mbm_os.os_orders as oo")
                                    ->select(
                                        'oo.id as os_order_id',
                                        'oo.os_unit_id',
                                        'po.po_id',
                                        'po.mr_order_entry_order_id as order_id',
                                        'oo.os_order_code as order_code',
                                        'oo.style as stl_no',
                                        DB::raw('CASE WHEN po.ref_po_no IS NOT NULL THEN po.ref_po_no ELSE po.po_no END as po_no'),
                                        'po.po_no as po_no_original',
                                        'ooc.clr_qty as clr_qty',
                                        'po.po_delivery_country',
                                        'po.clr_id',
                                        'ooc.delivery_date as po_ex_fty',
                                        'po.remarks',
                                        'po.created_at',
                                        'po.ref_po_no',
                                        'po.ref_po_id',
                                        DB::raw("true as is_os")
                                    )
                                    ->leftJoin("mr_order_entry as o", "o.order_code", "=", "oo.mr_order_code")  // Correct Join Based on Raw SQL
                                    ->leftJoin("mr_purchase_order as po", "po.mr_order_entry_order_id", "=", "o.order_id")
                                    ->leftJoin("mbm_os.os_order_color as ooc", function ($q) {
                                        $q->on('oo.id', '=', 'ooc.os_order_id')
                                        ->whereColumn('po.po_id', 'ooc.po_id');
                                    })
                                    ->when($request->has('search') && isset($request->search['style']), function ($q) use ($request) {
                                        $q->where('oo.style', $request->search['style']);
                                    })
                                    ->when($request->has('search') && isset($request->search['order']), function ($q) use ($request) {
                                        $q->where('oo.os_order_code', $request->search['order']);
                                    })
                                    ->when($request->has('search') && isset($request->search['po']), function ($q) use ($request) {
                                        $q->where('po.po_no', $request->search['po']);
                                    })
                                    ->orderBy('po.po_ex_fty', 'asc')
                                    ->get();
                    }
                    

                    // END OF OS ORDER
                    // dd(DB::getQueryLog());
                    // dd($getPo);
                    // $poWiseCuttingOutData[] = [];
                    if (!$request->has('search') || $request->search['req_type'] == null) {
                        // $query = $query->whereBetween('p.po_ex_fty', [$start_date, $end_date]);
                        $getPo = $query->orderBy('p.po_ex_fty', 'asc')->limit(10)->get();
                    } else {
                        
                        if (!is_null($request->search['po'])) {
                            // $getPo = $getPo->filter(function($po) use ($request) {
                            //     // dd($po->po_no_original, $po->po_no, $request->search['po']);
                            //     return strpos($po->po_no, $request->search['po']) !== false;
                            // });

                            // dd($getPo);

                            $pos = $getPo->pluck('po_id')->unique()->toArray();
                            $refPos = $getPo->pluck('ref_po_id')->unique()->toArray();
                            $poIds = array_merge($pos, $refPos);
                            // dd($poIds);
                            $onlyPoProductionData = $dpData->filter(function ($data) use ($poIds) {
                                return in_array($data->po_id, $poIds);
                            })->groupBy('mr_operation_type_id')->map(function ($_data) {
                                return $_data->groupBy('po_id');
                            });

                            if (isset($onlyPoProductionData[1])) {
                                $onlyPoProductionData[1]->map(function ($data, $poId) use (&$poWiseCuttingOutData) {
                                    $poWiseCuttingOutData[$poId] = $data->sum('prod_qty');
                                });
                            }
                            
                            // dd($poWiseCuttingOutData);

                            // dd($getDailyProductionAllData);
                            // dd(count());
                            // dd($getPo);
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
                // dd(DB::getQueryLog());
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
                                    ->select('dp.id', 'o.order_code', 's.stl_no', 'dp.po_id', 'po.po_no', 'po.po_qty', 'clr.clr_name', 'dp.prod_date', 'pt.hr_line_id', DB::raw("CONCAT_WS('-',dp.po_id, pt.hr_line_id) as po_line_key"), 'po.ref_po_no')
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
                
                                    // dd($getDailyProductionAllData[]);
                // dump($poHasOutStatus);

                $groupProdSum = [];

                if ($oprId == 1) {
                    $groupProdSum['Out'] = collect($getDailyProductionAllData)->where('mr_operation_type_id',1)->where('status','Out')->groupBy('group_key', true)->map(function($q){
                        return $q->sum('prod_qty')??0;
                    });
                } elseif ($oprId == 3) {

                    $groupProdSum['In'] = collect($getDailyProductionAllData)->where('mr_operation_type_id',3)->where('status','In')->groupBy('group_key', true)->map(function($q){
                        return $q->sum('prod_qty')??0;
                    });
                    $groupProdSum['Out'] = collect($getDailyProductionAllData)->where('mr_operation_type_id',3)->where('status','Out')->groupBy('group_key', true)->map(function($q){
                        return $q->sum('prod_qty')??0;
                    });

                    // dd($groupProdSum['In']);
                    // $grouoProdSum['line_finish_id'] = collect($getDailyProductionAllData)->where('mr_operation_type_id',3)->where('status','In')->groupBy('group_key', true)->map(function($q) use ($request) {
                    //     dump($q);
                    //     return $q->sum(function ($_q) use ($request) {
                    //         return $_q->hr_line_id == $request['data']->hr_line_id;
                    //     })??0;
                    // });
                    // dd($request->data['hr_line_id']);
                    $groupProdSum['line_finish_in'] = collect($getDailyProductionAllData)
                        ->where('mr_operation_type_id', 3)
                        ->where('status', 'In')
                        ->groupBy('group_key')
                        ->map(function ($group) use ($request) {
                            return $group->where('hr_line_id', $request->data['hr_line_id'])->sum('prod_qty');
                        });

                    $groupProdSum['line_finish_out'] = collect($getDailyProductionAllData)
                        ->where('mr_operation_type_id', 3)
                        ->where('status', 'Out')
                        ->groupBy('group_key')
                        ->map(function ($group) use ($request) {
                            return $group->where('hr_line_id', $request->data['hr_line_id'])->sum('prod_qty');
                        });

                    // dd($grouoProdSum['line_finish_id']);

                    $groupProdSum['sewing_out'] = collect($getDailyProdRec)->whereIn('po_id',collect($getPo)->pluck('po_id')->all())
                    ->where('mr_operation_type_id',Line::OPR_SEWING)->where('status','Out')->groupBy('group_key', true)->map(function($q){
                        return $q->sum('prod_qty')??0;
                    });
                    $groupProdSum['wash_out'] = collect($getDailyProdRec)->whereIn('po_id',collect($getPo)->pluck('po_id')->all())
                    ->where('mr_operation_type_id',Line::OPR_WASH)->where('status','Out')->groupBy('group_key', true)->map(function($q){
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

                $washableOrders = [];
                if ((int)$oprId == Line::OPR_FINISHING && $status == 'Out') {
                    $washableOrders = DB::table('mr_order_operation_n_cost')
                    ->where('mr_operation_opr_id',9)
                    ->whereIn('mr_order_entry_order_id',collect($getPo)->pluck('order_id')->unique()->all())
                    ->pluck('mr_order_entry_order_id')
                    ->toArray();
                }

                $errorMessages = [];

                if (!empty($request->input['outside'])) {
                    unset($getPo);
                    $getPo = $osOrders;
                }

                // $merged = $getPo->merge($osOrders);
                // unset($getPo);
                // $getPo = $merged;

                // dump($getPo);

                $getPo = collect($getPo)
                        ->map(function($q) use ($color, $country, $oprId, $status,
                        $getStyle, $getOrder,
                        $groupProdSum, $lineLoadingPlan, $keyByPoIdDailyProdictions, $poHasExport, $poHasOutStatus, $request,
                        $washableOrders, $getDailyProductionAllData, $poWiseTotalInNOut, $poWiseCuttingOutData, &$errorMessages) {
                            // dd($q);
                            $q->total_cutting_out = isset($poWiseCuttingOutData[$q->po_id]) ? $poWiseCuttingOutData[$q->po_id] : 0;
                            $q->total_cutting_out_on_ref_po = isset($q->ref_po_id) && !is_null($q->ref_po_id) && isset($poWiseCuttingOutData[$q->ref_po_id]) ? $poWiseCuttingOutData[$q->ref_po_id] : 0;

                            $order = $getOrder[$q->order_id]??'';
                            $q->order_code = (!isset($q->is_os) || (int) $q->is_os == 0) ? $order->order_code : $q->order_code;
                            $q->hr_unit_id = (!isset($q->is_os) || (int) $q->is_os == 0) ? $order->hr_unit_id : $q->os_unit_id;
                            // dd($q, $order);
                            $q->stl_id = $order->stl_id??'';
                            $style = isset($getStyle[$q->stl_id]) ? $getStyle[$q->stl_id] : '';
                            $q->stl_no = (!isset($q->is_os) || (int) $q->is_os == 0) ? $style->stl_no : $q->stl_no;
                            $q->clr_name = $color[$q->clr_id]->clr_name ?? '';
                            $b_id = $style->mr_buyer_b_id ?? '';

                            if ($b_id == '49' && $q->created_at < '2023-05-29 00:00:00') {
                                $color = explode('(', $q->remarks);
                                $q->clr_name = $color[1]??$q->remarks;
                            }

                            $q->country_name = isset($country[$q->po_delivery_country])? $country[$q->po_delivery_country]->cnt_name : '';
                            $q->id = '';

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
                                if($oprId == 3)
                                {
                                    $q->wpInQty = $groupProdSum['line_finish_in'][$sum_key] ?? 0;


                                    
                                    // if(in_array($q->order_id,$washableOrders))
                                    // {
                                    //     $q->wpInQty = $groupProdSum['wash_out'][$q->hr_unit_id.'-'.$q->po_id.'-'.$q->clr_id.'-'.Line::OPR_WASH]??0;
                                    // }else{
                                    //     $q->wpInQty = $groupProdSum['sewing_out'][$q->hr_unit_id.'-'.$q->po_id.'-'.$q->clr_id.'-'.Line::OPR_SEWING]??0;
                                    // }

                                    // dd($groupProdSum['line_finish_in'][$sum_key], $groupProdSum['line_finish_out'][$sum_key]);

                                    // dd(in_array($q->order_id,$washableOrders), $q->wpInQty, $sum_key);
                                    $q->totalQty = $groupProdSum['line_finish_out'][$sum_key] ?? 0;
                                    $q->in_qty = (int) $q->wpInQty -  $q->totalQty;

                                    // $q->totalQty = $groupProdSum['Out'][$sum_key]??0;

                                    $q->wp = $q->wpInQty -  $q->totalQty;
                                } else {
                                    if ((int)$oprId == 2) {
                                        $q->in_qty = isset($poWiseTotalInNOut[$q->po_id]) ? $poWiseTotalInNOut[$q->po_id]['total_in'] : 0;
                                        $q->totalQty = isset($poWiseTotalInNOut[$q->po_id]) ? $poWiseTotalInNOut[$q->po_id]['total_out'] : 0;
                                        $q->wp = $q->totalQty - $q->in_qty;
                                    } else {
                                        $q->wpInQty = $groupProdSum['Out'][$sum_key]??0;
                                        $q->in_qty = $q->wpInQty;
                                        $q->wp = (int) $q->wpInQty -  $q->out_qty;
                                        $q->totalQty = $groupProdSum['Out'][$sum_key]??0;
                                    }
                                    // dd($getDailyProductionAllData->where('po_id', $q->po_id)->where('status', "In")->sum('prod_qty'), $getDailyProductionAllData->where('po_id', $q->po_id)->where('status', "Out")->sum('prod_qty'), $q->po_id);
                                    
                                }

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

                            $q->is_disable = false;

                            if ($status === 'Out' && (int)$oprId == 2) {
                            // //     // dd($status, (int)$oprId, $q->total_cutting_out);
                                if ($q->total_cutting_out == 0) {
                                    // $q->is_disable = true;
                            //         $msg = "The PO: " . $q->po_no . " you are searching has no cutting production";

                            //         if (!is_null($q->ref_po_no)) {
                            //             $msg .= ", It has Master PO: " . $q->ref_po_no . " has cutting out production: " . $q->total_cutting_out_on_ref_po;
                            //         }

                            //         $msg .= "<br />পিও " . $q->po_no . " এ কোন কাটিং প্রডাকশন নেই";

                            //         if (!is_null($q->ref_po_no)) {
                            //             $msg .= ", এর মাস্টার পিও " . $q->ref_po_no . " তে কাটিং প্ৰডাকশন " . $q->total_cutting_out_on_ref_po;
                            //         }

                            //         $errorMessages[] = $msg;
                            //         // return [];
                            // //         // unset($q);
                                }
                            }

                            return $q;
                        })->filter()->sortByDesc('selection_status');
                
                $getPo = $getPo->values()->all();

                $_data = [];
                $withRefPo = collect($getPo)->where('ref_po_no', '!=', null);
                if ($withRefPo->count() > 0) {
                    $getPo = collect($getPo)->groupBy('po_no')->map(function($grp) use ($_data) {
                        $x = $grp->first();
                        $x->clr_qty = $grp->sum('clr_qty');

                        // $_data[] = $x;
                        return $x;
                    });
                    // $poGrp = collect($getPo)->groupBy('po_no');

                    // $getPo = collect($getPo)->map(function ($po) use ($poGrp) {
                    //     // dd($po);
                    //     // if ($po->ref_po_no) {
                    //         $po->clr_qty = $poGrp[$po->po_no]->sum('clr_qty');
    
                    //         return $po;
                    //     // }
                    // })->toArray();
                }
                
                
                // $getPo = collect($getPo)->groupBy('po_no')->map(function($grp) use ($_data) {
                //     $x = $grp->first();
                //     $x->clr_qty = $grp->sum('clr_qty');

                //     // $_data[] = $x;
                //     return $x;
                // });


                $data['error_message'] = $errorMessages;
                $data['value'] = $getPo;
            }

        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
            $data['type'] = 'error';
        }
        return response()->json($data);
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

    public function scanInputProcess(Request $request)
    {
        $data = $request->all();
        $data["unitList"] = DB::table("hr_unit")
            ->select("hr_unit_id", "hr_unit_short_name")
            ->whereIn('hr_unit_id', auth()->user()->unit_permissions())
            ->whereIn('hr_unit_id', [1,2,3])
            ->get();
        $unitIds = array_column($data["unitList"]->toArray(), 'hr_unit_id');
        
        $data['unit_id'] = '';
        if(in_array(1, $unitIds)){
            $data['unit_id'] = '1';
        }elseif(in_array(2, $unitIds)){
            $data['unit_id'] = '2';
        }elseif(in_array(3, $unitIds)){
            $data['unit_id'] = '3';
        }elseif(in_array(8, $unitIds)){
            $data['unit_id'] = '8';
        }
        $floorData = DB::table('hr_floor')
            ->select(
                'hr_floor.hr_floor_name',
                'hr_floor.hr_floor_id',
                'hr_floor.hr_floor_unit_id',
                'hr_line.hr_line_name',
                'hr_line.hr_line_id'
            )
            ->join('hr_line', 'hr_line.hr_line_floor_id', 'hr_floor.hr_floor_id')
            ->whereIn('hr_floor.hr_floor_unit_id', [1, 2, 3, 8])
            ->where('hr_line.opr_id', $request->opr_id)
            ->get();

        // Group unique floors by unit_id
        $data['floorList'] = collect($floorData)
            ->unique('hr_floor_id')
            ->groupBy('hr_floor_unit_id')
            ->toArray();

        // Group unique lines by floor_id
        $data['lineList'] = collect($floorData)
            ->unique('hr_line_id')
            ->groupBy('hr_floor_id')
            ->toArray();

        /*$data['floorList'] = DB::table('hr_floor')
            ->select('hr_floor.hr_floor_name', 'hr_floor.hr_floor_id', 'hr_floor.hr_floor_unit_id')
            ->join('hr_line', 'hr_line.hr_line_floor_id', 'hr_floor.hr_floor_id')
            ->whereIn('hr_floor.hr_floor_unit_id', [1, 2, 3, 8])
            ->where('hr_line.opr_id', $request->opr_id)
            ->distinct()
            ->get()
            ->groupBy('hr_floor_unit_id')
            ->toArray();*/
        return view('production.daily-production.scan-input', compact('data'));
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
        if(!empty($request->line_id)){
            $lineId = $request->line_id;
        }else{
            $lineId = auth()->user()->associate_id;
        }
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
                    ->leftJoin('mr_style as stl', 'bcm.stl_id', 'stl.stl_id')
                    ->select('sp.barcode','s.shade','csz.size_group','csz.bundle_no', 'csz.start_ply',
                    'csz.end_ply', 'csz.id as ssid', 'bcs.size_no', 's.qty',DB::raw("DATE_FORMAT(s.delivery_dt,'%d-%b-%Y') as delivery_dt"),'bcm.cut_no', 'bcm.stl_remarks','csz.bundle_category','csz.po_info','stl.stl_no',
                    'bcm.po_remarks','bcm.body',"sp.part", 'bcs.po_id')
                    ->whereIn('sp.barcode', $getBarcodes)
                    ->orderBy('sp.id', 'desc')
                    ->get();
                $cutData = collect($cutData)->map(function($q){
                    if($q->bundle_category == 1 && isset($q->po_info) && count(json_decode($q->po_info)) > 0){
                        $q->bundle_category = 2;
                    }
                    return $q;
                });
                $nonPoCutData = collect($cutData)->where('bundle_category', 2);
                $poCutData = collect($cutData)->where('bundle_category', 1);

                if(count($poCutData) > 0){
                    $poIds = array_unique(array_column($poCutData->toArray(), 'po_id'));
                    $purchase = DB::table('mr_purchase_order as p')
                        ->select(
                            DB::raw('CASE WHEN p.ref_po_no IS NOT NULL THEN p.ref_po_no ELSE p.po_no END as po_no'),
                            // 'p.po_no',
                            'p.po_id', 'p.clr_id')
                        // ->leftJoin('mr_order_entry as o', 'p.mr_order_entry_order_id', 'o.order_id')
                        // ->leftJoin('mr_style as s', 'o.mr_style_stl_id', 's.stl_id')
                        ->whereIn('p.po_id', $poIds)
                        ->get()
                        ->keyBy('po_id');
                    $getColor = material_color_by_id();
                    $poCutData = collect($poCutData)->map(function($q)use($purchase, $getColor){
                        $po = $purchase[$q->po_id]??'';
                        $q->clr_name = $getColor[$po->clr_id]->clr_name??'';
                        $q->po_no = $po->po_no??'';
                        // $q->order_code = $po->order_code??'';
                        // $q->stl_no = $po->stl_no??'';
                        $q->shade = trim(str_replace(['SHADE', 'SHADES'], '', strtoupper($q->shade)));
                        preg_match('/(?<=\()(.+)(?=\))/is', $q->body, $match);
                        if(!isset($match[0]) || $match[0] == ''){
                            $match[0] = $q->body;
                        }
                        $q->shrinkage = $match[0]??'';
                        return $q;
                    })->all();
                }
                $nonPos = [];
                if(count($nonPoCutData) > 0){
                    foreach ($nonPoCutData as $key => $cutPo) {
                        $poInfos = json_decode($cutPo->po_info);
                        foreach ($poInfos as $key => $value) {
                            $p = (object)[];
                            $p = clone $cutPo;
                            unset($p->po_info);
                            $p->po_id = $value->po_id;
                            $p->qty = $value->qty;
                            $p->clr_name = $value->clr_name;
                            $p->po_no = $value->po_no;
                            $nonPos[] = $p;
                        }
                    }
                }


                if(count($poCutData) > 0 && count($nonPos) > 0){
                    $cutData = array_merge((array)$poCutData, (array)$nonPos);
                }elseif (count($poCutData) > 0) {
                    $cutData = (array)$poCutData;
                }else{
                    $cutData = (array)$nonPos;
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
                    if(strpos($input, 'ss:') !== false){
                        $info['sl'] = $this->dataExtractInfo($input, 'sl:', 'ss:');
                    }else{
                        $info['sl'] = $this->dataExtractInfo($input, 'sl:');
                    }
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
                ->select('p.po_qty', 'p.clr_id', 'p.po_ex_fty', 'p.mr_order_entry_order_id as order_id', 'o.order_code', 's.stl_no', 's.stl_id',
                DB::raw('CASE WHEN p.ref_po_no IS NOT NULL THEN p.ref_po_no ELSE p.po_no END as po_no')
                // 'p.po_no'
                )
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
                    'e_stl_no' => $resultData['stl_no'],
                    'e_order_code' => $resultData['order_code'],
                    'e_po_no' => $resultData['po_no'],
                    'e_clr_name' => $resultData['color_name'],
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
            /*if($washStatus != ''){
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
                        'e_stl_no' => $resultData['stl_no'],
                        'e_order_code' => $resultData['order_code'],
                        'e_po_no' => $resultData['po_no'],
                        'e_clr_name' => $resultData['color_name'],
                    ]
                );
                $resultData['wash_production_id'] = $washProd->id;
            }*/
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
                            ->select(
                                DB::raw('CASE WHEN p.ref_po_no IS NOT NULL THEN p.ref_po_no ELSE p.po_no END as po_no'),
                                // 'p.po_no',
                                'p.po_id', 'p.clr_id', 'o.order_code', 's.stl_no')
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
                ->select('sp.barcode','s.shade','csz.size_group','csz.bundle_no', 'csz.start_ply','csz.bundle_category', 'csz.po_info',
                //DB::raw("CONCAT(sz.size_no,'_',csz.size_group) as group_code"),
                'csz.end_ply', 's.qty',DB::raw("DATE_FORMAT(s.delivery_dt,'%d-%b-%Y') as delivery_dt"),'bcm.cut_no', 'bcm.stl_remarks', 'bcm.po_remarks','bcm.body',"sp.part", 'bcs.po_id', 'csz.id as ssid', 'csz.input_status', 'bcs.size_no')
                ->where('sp.barcode',$request->barcode)
                ->orderBy('sp.id','asc')
                ->first();
            // dd($cutData);
            if($cutData == null){
                $data['message'] = 'No bundle data found!';
                DB::rollback();
                return response()->json($data);
            }
            $getColor = material_color_by_id();

            $lineId = $request->line_id??auth()->user()->associate_id;
            $prod_date = date('Y-m-d');
            $ptSewing = DB::table('pt_sewing_daily_line_targets')->select('id', 'hr_unit_id', 'target_qty', 'temp_target_qty')->where(['production_date'=> $prod_date, 'hr_line_id'=>$lineId, 'opr_id'=>$request->opr_id])->first()??null;
            if($ptSewing == null){
                $data['message'] = 'Daily Line target information not found!';
                DB::rollback();
                return $data;
            }
            if($cutData->bundle_category == 1 && isset($cutData->po_info) && count(json_decode($cutData->po_info)) > 0){
                $cutData->bundle_category = 2;
            }
            if($cutData->bundle_category == 1){
                $poWiseQty = [
                    $cutData->po_id => $cutData->qty
                ];
                $poIds[] = $cutData->po_id;
            }else{
                $poJson = json_decode($cutData->po_info);
                $poIds = array_column($poJson, 'po_id');

                $poWiseQty = collect($poJson)->groupBy('po_id', true)->map(function($q){
                    return $q->sum('qty')??0;
                })->all();
                // $poWiseQty = collect($poJson)->pluck('qty', 'po_id')->all();
            }

            $getPurchase = DB::table('mr_purchase_order as p')
                ->select('p.po_qty', 'p.clr_id', 'p.mr_order_entry_order_id as order_id','s.stl_no', 's.stl_id', 'p.po_no', 'p.po_id', 'o.order_code')
                ->leftJoin('mr_order_entry as o', 'p.mr_order_entry_order_id', 'o.order_id')
                ->leftJoin('mr_style as s', 'o.mr_style_stl_id', 's.stl_id')
                ->whereIn('p.po_id', $poIds)->get();
            if(count($getPurchase) == 0){
                $data['message'] = 'PO information not found!';
                DB::rollback();
                return $data;
            }
            $clrId = array_values(array_column($getPurchase->toArray(), 'clr_id'))[0];
            $cutData->clr_name = $getColor[$clrId]->clr_name??'';
            $cutData->shade = trim(str_replace(['SHADE', 'SHADES'], '', strtoupper($cutData->shade)));
            preg_match('/(?<=\()(.+)(?=\))/is', $cutData->body, $match);
            if(!isset($match[0]) || $match[0] == ''){
                $match[0] = $cutData->body;
            }
            $cutData->shrinkage = $match[0]??'';
            $resultData = [];
            foreach ($getPurchase as $key => $purchase) {
                unset($cutData->po_id);
                $purchase->qty = (int)$poWiseQty[$purchase->po_id];
                $cutPurchase = array_merge((array)$cutData, (array)$purchase);
                // dd($cutPurchase);
                $resultData[] = $cutPurchase;
            }

            foreach ($resultData as $key => $value) {
                $dailyProduction = DailyProduction::firstOrCreate(
                    [
                        'pt_daily_line_target_id' => $ptSewing->id,
                        'hr_unit_id' => $ptSewing->hr_unit_id,
                        'mr_operation_type_id' => $request->opr_id,
                        'po_id' => $value['po_id'],
                        'status' => $request->status??'In',
                        'prod_date' => $prod_date,
                    ],
                    [
                        'order_id' => $value['order_id'],
                        'stl_id' => $value['stl_id']??'',
                        'clr_id' => $value['clr_id'],
                        'clr_qty' => $value['po_qty'],
                        'prod_unit_id' => $ptSewing->hr_unit_id,
                        'e_stl_no' => $value['stl_no'],
                        'e_order_code' => $value['order_code'],
                        'e_po_no' => $value['po_no'],
                        'e_clr_name' => $value['clr_name'],
                    ]
                );
                $checkAction = DB::table('production_output_actions')
                    // ->where('daily_production_id', $dailyProduction->id)
                    // ->where('production_date', $dailyProduction->prod_date)
                    ->where('opr_id', $request['opr_id'])
                    ->where('status', $request['status'])
                    ->where('po_id', $value['po_id'])
                    ->where('group_key', $value['barcode'])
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
                    $dailyProduction->prod_qty += (int)$value['qty'];
                    $dailyProduction->save();
                }

                // save history
                ProductionOutputAction::create([
                    'production_date' => $dailyProduction->prod_date,
                    'daily_production_id' => $dailyProduction->id,
                    'hr_line_id' => $dailyProduction->dailyLineTarget->hr_line_id,
                    'action' => 'increment',
                    'po_id' => $value['po_id'],
                    'group_key' => $value['barcode'],
                    'opr_id' => $request['opr_id']??null,
                    'status' => $request['status']??null
                ]);
            }
            // dd($resultData);
            /*dd($clrId, $cutData);
            dd($poIds);
            if($cutData->bundle_category == 1){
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

                $purchase->clr_name = $getColor[$purchase->clr_id]->clr_name??'';
                $cutData->shade = trim(str_replace(['SHADE', 'SHADES'], '', strtoupper($cutData->shade)));
                preg_match('/(?<=\()(.+)(?=\))/is', $cutData->body, $match);
                if(!isset($match[0]) || $match[0] == ''){
                    $match[0] = $cutData->body;
                }
                $cutData->shrinkage = $match[0]??'';
                $resultData = array_merge((array)$cutData, (array)$purchase);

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
            }*/

            // dd($cutData);

            $getProd = DB::table('daily_productions')
                ->select('prod_qty', 'defect_qty', 'reject_qty')
                ->where('pt_daily_line_target_id', $dailyProduction->pt_daily_line_target_id)
                ->where('status', $dailyProduction->status)
                ->get();
            $data['total_prod_count'] = collect($getProd)->sum('prod_qty')??0;
            DB::commit();
            if(count($resultData)> 0){
                $data['type'] = 'success';
                $data['message'] = 'Successfully Scan and save sewing in';
                $data['value'] = array_values($resultData);
            }else{
                $data['message'] = "Something went wrong, Please try later.";
            }

        } catch (\Exception $e) {
            DB::rollback();
            // dd($e->getMessage());
            $data['message'] = "Something went wrong, Please try later.";
        }
        return response()->json($data);
    }

    public function storeDailyOutsideProduction(Request $request)
    {
        // dd($request->all());
        $data = ['status' => 'error'];
        DB::beginTransaction();
        try {
            $userId = auth()->user()->id;
            $unitId = $request->input['unit_id'];
            $productionDate = $request->input['production_date'];
            $oprId = $request->input['opr_id'];

            $hrLine = DB::table('hr_line')
                ->where(['hr_line_unit_id' => $unitId, 'hr_line_name' => 'OUTSIDE LINE'])
                ->first();

            if (!$hrLine) {
                DB::rollBack();
                $data['message'] = 'No line found for this unit!';
                return response()->json($data);
            }

            $lineId = $hrLine->hr_line_id;
            $floorId = $hrLine->hr_line_floor_id;

            $lineTarget = DB::table('pt_sewing_daily_line_targets')->where([
                'hr_unit_id' => $unitId,
                'production_date' => $productionDate,
                'opr_id' => $oprId,
                'hr_line_id' => $lineId,
                'hr_floor_id' => $floorId,
            ])->first();

            if (!$lineTarget) {
                $lineTargetId = DB::table('pt_sewing_daily_line_targets')->insertGetId([
                    'hr_unit_id' => $unitId,
                    'hr_floor_id' => $floorId,
                    'hr_line_id' => $lineId,
                    'production_date' => $productionDate,
                    'hour' => 0,
                    'target_qty' => 0,
                    'number_worker' => 0,
                    'plan_target' => 0,
                    'monthly_target' => 0,
                    'created_by' => $userId,
                    'updated_by' => $userId,
                    'created_at' => now(),
                    'updated_at' => now(),
                    'opr_id' => $oprId,
                    'act_hour' => 0,
                    'act_worker' => 0,
                    'line_Style_smv' => 0,
                    'allocated_qty' => 0,
                    'temp_target_qty' => 0,
                    'total_man_hrs' => 0,
                ]);
            } else {
                $lineTargetId = $lineTarget->id;
            }

            $totalInputQty = 0;
            $totalProductionQty = 0;
            $insertData = [];

            foreach ($request->data as $order) {
                $outQty = (int) $order['out_qty'] ?? 0;
                $totalInputQty += $outQty;

                $dproduction = DailyProduction::where([
                    'pt_daily_line_target_id' => $lineTargetId,
                    'prod_unit_id' => $unitId,
                    'stl_id' => $order['stl_id'],
                    'order_id' => $order['order_id'],
                    'mr_operation_type_id' => $oprId,
                    'po_id' => $order['po_id'],
                    'clr_id' => $order['clr_id'],
                    'status' => 'Out',
                    'prod_date' => $productionDate,
                ])->first();

                if ($dproduction) {
                    if($dproduction->update(['prod_qty' => $outQty,'updated_by' => $userId]))
                    {
                        $totalProductionQty += $outQty;
                    }
                } else {
                    $insertData[] = [
                        'pt_daily_line_target_id' => $lineTargetId,
                        'hr_unit_id' => $order['unit_id'],
                        'stl_id' => $order['stl_id'],
                        'order_id' => $order['order_id'],
                        'mr_operation_type_id' => $oprId,
                        'po_id' => $order['po_id'],
                        'clr_id' => $order['clr_id'],
                        'clr_qty' => $order['clr_qty'],
                        'prod_qty' => $outQty,
                        'defect_qty' => 0,
                        'reject_qty' => 0,
                        'status' => 'Out',
                        'created_by' => $userId,
                        'created_at' => now(),
                        'prod_date' => $productionDate,
                        'prod_unit_id' => $unitId,
                        'total_plan_target' => 0,
                        'e_stl_no' => $order['stl_no'],
                        'e_order_code' => $order['order_code'],
                        'e_po_no' => $order['po_no'],
                        'e_clr_name' => $order['clr_name'],
                    ];
                    $totalProductionQty += $outQty;
                }
            }

            if (count($insertData) > 0) {
                DB::table('daily_productions')->insert($insertData);
            }

            if ($totalInputQty != $totalProductionQty) {
                DB::rollBack();
                $data['message'] = 'Due to system error input qty and production qty mismatch!';
                return response()->json($data);
            }
            DB::commit();
            $data['status'] = 'success';
            $data['message'] = 'Data has been saved';
        } catch (\Throwable $th) {
            DB::rollBack();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    public function getExchangeData(Request $request) 
    {
        try {
            // find targets
            $targets = DB::table("pt_sewing_daily_line_targets as pt")
                        ->select("hl.hr_line_name", "hl.hr_line_id", "pt.id as pt_id", "hl.serial", "hl.opr_id")
                        ->leftJoin("hr_line as hl", "hl.hr_line_id", "pt.hr_line_id")
                        ->where("pt.hr_unit_id", $request->prod_unit_id)
                        ->where("pt.production_date", $request->prod_date)
                        ->where('hl.opr_id', LINE::OPR_FINISHING)
                        ->orderBy('hl.serial', 'asc')
                        ->get();

            $targetIds = $targets->pluck('pt_id')->unique()->toArray();

            $productions = DB::table("daily_productions as dp")
                            ->select("dp.id as dp_id", "dp.prod_qty", "dp.pt_daily_line_target_id as pt_id", "po.po_no", "dp.prod_date", "dp.prod_unit_id", "dp.po_id", "o.order_id", "o.order_code", "s.stl_id", "s.stl_no", "po.clr_id", "po.po_qty", "c.clr_name", "dp.prod_date", "dp.prod_unit_id")
                            ->leftJoin("mr_purchase_order as po", "po.po_id", "dp.po_id")
                            ->leftJoin("mr_order_entry as o", "o.order_id", "po.mr_order_entry_order_id")
                            ->leftJoin("mr_style as s", "s.stl_id", "o.mr_style_stl_id")
                            ->leftJoin("mr_material_color as c", "c.clr_id", "po.clr_id")
                            ->where("dp.status", "In")
                            ->whereIn("dp.pt_daily_line_target_id", $targetIds)
                            ->where("dp.po_id", $request->po_id)
                            ->get()
                            ->keyBy("pt_id");

            $stlId = (int)$productions->pluck("stl_id")->unique()->first();
            $stlNo = $productions->pluck("stl_no")->unique()->first();
            $orderId = (int)$productions->pluck("order_id")->unique()->first();
            $orderCode = $productions->pluck("order_code")->unique()->first();
            $poNo = $productions->pluck("po_no")->unique()->first();
            $poId = (int)$productions->pluck("po_id")->unique()->first();
            $clrQty = (int)$productions->pluck("po_qty")->unique()->first();
            $clrIn = (int)$productions->pluck("clr_id")->unique()->first();
            $clrName = $productions->pluck("clr_name")->unique()->first();
            $prodDate = $productions->pluck("prod_date")->unique()->first();
            $prodUnit = $productions->pluck("prod_unit_id")->unique()->first();

            $targets->map(function ($target) use ($productions, $stlId, $stlNo, $orderId, $orderCode, $poNo, $poId, $clrQty, $clrIn, $clrName, $prodDate, $prodUnit) {
                $target->dp_id = isset($productions[$target->pt_id]) ? $productions[$target->pt_id]->dp_id : null;
                $target->prod_qty = isset($productions[$target->pt_id]) ? $productions[$target->pt_id]->prod_qty : 0;
                $target->clr_qty = $clrQty;
                $target->clr_id = $clrIn;
                $target->clr_name = $clrName;
                $target->po_id = $poId;
                $target->po_no = $poNo;
                $target->order_id = $orderId;
                $target->order_code = $orderCode;
                $target->stl_id = $stlId;
                $target->stl_no = $stlNo;
                $target->prod_date = $prodDate;
                $target->prod_unit_id = $prodUnit;

                return $target;
            });

            return response()->json([
                'data' => [
                    'data' => $targets,
                    'po_no' => $poNo,
                    'total_in' => $targets->sum('prod_qty'),
                ], 
                'status' => 'success'
            ], 200);
        } catch (Exception $exception) {
            return response()->json(['message' => $exception->getMessage(), 'status' => 'error'], 400);
        }
    }

    public function saveExchangeData(Request $request)
    {
        DB::beginTransaction();

        try {
            collect($request->data)->map(function ($data) {
                if (!is_null($data['dp_id'])) {
                    DB::table("daily_productions")
                        ->where("id", $data['dp_id'])
                        ->update([
                            'hr_unit_id' => $data['prod_unit_id'],
                            'prod_unit_id' => $data['prod_unit_id'],
                            'prod_date' => $data['prod_date'],
                            'prod_qty' => $data['prod_qty'],
                            'pt_daily_line_target_id' => $data['pt_id'],
                            'stl_id' => $data['stl_id'],
                            'e_stl_no' => $data['stl_no'],
                            'order_id' => $data['order_id'],
                            'e_order_code' => $data['order_code'],
                            'po_id' => $data['po_id'],
                            'e_po_no' => $data['po_no'],
                            'clr_id' => $data['clr_id'],
                            'clr_qty' => $data['clr_qty'],
                            'e_clr_name' => $data['clr_name'],
                            'mr_operation_type_id' => $data['opr_id'],
                            'status' => 'In',
                            'updated_by' => auth()->user()->id,
                            'updated_at' => Carbon::now(),
                            'hr_line_id' => $data['hr_line_id']
                        ]);
                } else {
                    DB::table("daily_productions")->insert([
                            'hr_unit_id' => $data['prod_unit_id'],
                        'prod_unit_id' => $data['prod_unit_id'],
                        'prod_date' => $data['prod_date'],
                        'prod_qty' => $data['prod_qty'],
                        'pt_daily_line_target_id' => $data['pt_id'],
                        'stl_id' => $data['stl_id'],
                        'e_stl_no' => $data['stl_no'],
                        'order_id' => $data['order_id'],
                        'e_order_code' => $data['order_code'],
                        'po_id' => $data['po_id'],
                        'e_po_no' => $data['po_no'],
                        'clr_id' => $data['clr_id'],
                        'clr_qty' => $data['clr_qty'],
                        'e_clr_name' => $data['clr_name'],
                        'mr_operation_type_id' => $data['opr_id'],
                        'status' => 'In',
                        'created_by' => auth()->user()->id,
                        'created_at' => Carbon::now(),
                        'hr_line_id' => $data['hr_line_id']
                    ]);
                }
            });

            DB::commit();

            return response()->json([
                'message' => 'In quantity has been successfully distributed!',
                'status' => 'success'
            ], 200);
        } catch (Exception $exception) {
            DB::rollBack(); // rollback, not commit
            return response()->json([
                'message' => $exception->getMessage(),
                'status' => 'error'
            ], 400);
        }
    }

    public function individualProdSave(Request $request)
    {
        return $this->productionService->individualProdSave($request);
    }

}
