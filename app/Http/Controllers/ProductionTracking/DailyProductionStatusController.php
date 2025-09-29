<?php

namespace App\Http\Controllers\ProductionTracking;

use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Models\Merch\Operation;
use Barryvdh\DomPDF\Facade as PDF;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Maatwebsite\Excel\Facades\Excel;
use App\Services\Common\CommonService;
use App\Exports\DailyProduction\DailyProductionStatusExcel;
use App\Services\ProductionTracking\DailyProductionListService;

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
     * @return \Illuminate\Http\Response | \Illuminate\Contracts\View\Factory | \Illuminate\View\View
     */
    public function index()
    {
        try {
            $data = [
                'units' => collect(unit_by_id())->whereIn('hr_unit_id', auth()->user()->unit_permissions())->whereIn('hr_unit_id', [1,2,3])->sortByDesc('hr_unit_name')->values(),
                'operation_types' => Operation::query()->select('opr_id', 'opr_name')->get(),
                'status' => ['in'=>'In', 'out'=>'Out'],
                'current_date' => date('Y-m-d', strtotime('-1 day')),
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
            $productionDate = Carbon::parse($request->production_date);
            $startOfTheMonth = Carbon::parse($request->production_date)->startOfMonth()->format('Y-m-d');
            $endOfTheMonthRaw = Carbon::parse($request->production_date)->endOfMonth();
            $endOfTheMonth = Carbon::parse($request->production_date)->endOfMonth()->format('Y-m-d');

            if ($endOfTheMonthRaw->gt($productionDate)) {
                $endOfTheMonthRaw = $productionDate;
                $endOfTheMonth = $endOfTheMonthRaw->format('Y-m-d');
            }

            $floor = floor_by_id();
            $line = line_by_id();
            $color = material_color_by_id();
            $getSize = size_by_id();
            $unitName = DB::table('hr_unit')
                    ->select('hr_unit_name')
                    ->where('hr_unit_id',$request->unit_id)
                    ->first();
            $data['heading'] = ['unit_name'=>$unitName->hr_unit_name, 'production_date'=>date("d-m-Y", strtotime($request->production_date))];
               
            $getTarget = DB::table('pt_sewing_daily_line_targets')
                ->select('id','hr_unit_id', 'hr_floor_id', 'hr_line_id', 'production_date', 'hour', 'target_qty', 'number_worker', 'plan_target', 'allocated_qty', 'monthly_target', 'act_hour', 'act_worker', 'line_Style_smv', 'total_man_hrs')
                ->where(['hr_unit_id'=>$request->unit_id, 'production_date'=>$request->production_date])
                ->where('opr_id', 2)
                ->orderBy('id','asc')
                ->get()
                ->keyBy('id');

            $getTarget = collect($getTarget)->map(function($q)use($floor, $line){
                $q->floor_name = $floor[$q->hr_floor_id]['hr_floor_name']??'';
                $q->line_name = $line[$q->hr_line_id]['hr_line_name']??'';
                $q->serial = $line[$q->hr_line_id]['serial'] ?? 0;

                return $q;
            });

            $targetId = collect($getTarget)->pluck('id');
            $prodQuery = DB::table('daily_productions as p')
                ->select('p.*','s.stl_smv', 's.production_smv', 's.stl_no', 'o.order_code', 'po.po_no','buyer.b_shortname','t.production_date','t.hr_line_id')
                ->leftJoin('mr_style as s', 'p.stl_id', 's.stl_id')
                ->leftJoin('mr_order_entry as o', 'p.order_id', 'o.order_id')
                ->leftJoin('mr_purchase_order as po', 'p.po_id', 'po.po_id')
                ->leftJoin('mr_buyer as buyer','s.mr_buyer_b_id', 'buyer.b_id')
                ->leftJoin('pt_sewing_daily_line_targets as t','p.pt_daily_line_target_id', 't.id')
                ->whereIn('p.pt_daily_line_target_id', $targetId)
                ->where('p.mr_operation_type_id', 2);
           
            $getProduction = $prodQuery->get();
       
            $getProductionId = collect($getProduction)->unique('pt_daily_line_target_id')->pluck('pt_daily_line_target_id')->all();

            $dailyProductionId = collect($getProduction)->unique('po_id')->pluck('po_id')->all();
            $getDailyProductionAllData = DB::table('daily_productions as dp')
            ->leftJoin('pt_sewing_daily_line_targets as lt','dp.pt_daily_line_target_id', 'lt.id')
            ->select('dp.*','lt.hr_line_id')
            ->whereIn('dp.po_id',$dailyProductionId)
            ->get();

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
          
            $detailsProData = collect($getProduction)->groupBy(function($item, $key)use($floor, $line, $color, $productionData, $getTarget, $poWiseProd,$productionDate,$getDailyProductionAllData, $startOfTheMonth, $endOfTheMonth){
                return $item->pt_daily_line_target_id.'-'.$item->po_id.'-'.$item->clr_id.'-'.$item->production_date;
            })->map(function($q)use($floor, $line, $color, $productionData, $getTarget, $poWiseProd,$productionDate,$getDailyProductionAllData, $startOfTheMonth, $endOfTheMonth){
                $p = clone $q->first();
                unset($p->prod_qty, $p->washing_status, $p->created_by, $p->updated_at);
                $target = $getTarget[$p->pt_daily_line_target_id]??'';

               $p->clr_name = $color[$p->clr_id]->clr_name;
               $pro = collect($productionData)->where('pt_daily_line_target_id', $p->pt_daily_line_target_id)->where('po_id', $p->po_id)->where('clr_id', $p->clr_id);
               
               $p->in_qty = $pro->where('status', 'In')->pluck('prod_qty')->first()??0;
               $p->out_qty = $pro->where('status', 'Out')->pluck('prod_qty')->first()??0;
           
            //    $poSumIn = collect($getDailyProductionAllData)
            //    ->where('hr_unit_id',$p->hr_unit_id)
            //    ->where('stl_id',$p->stl_id)
            //    ->where('order_id',$p->order_id)
            //    ->where('po_id',$p->po_id)
            //    ->where('clr_id',$p->clr_id)
            //    ->where('hr_line_id',$p->hr_line_id)
            //    ->where('prod_date', '<=', $productionDate)
            //    ->where('mr_operation_type_id',2)
            //    ->where('status','In')
            //    ->sum('prod_qty');

            //    $poSumOut = collect($getDailyProductionAllData)
            //     ->where('hr_unit_id',$p->hr_unit_id)
            //     ->where('stl_id',$p->stl_id)
            //     ->where('order_id',$p->order_id)
            //     ->where('po_id',$p->po_id)
            //     ->where('clr_id',$p->clr_id)
            //     ->where('hr_line_id',$p->hr_line_id)
            //     ->where('prod_date', '<=', $productionDate)
            //     ->where('mr_operation_type_id',2)
            //     ->where('status','Out')
            //     ->sum('prod_qty');

                // Plan target till today calculation
                $totalPlanTargetTillToday = DB::table('pt_sewing_daily_line_targets as pt')
                                ->join('daily_productions as dp', 'dp.pt_daily_line_target_id', 'pt.id')
                                ->whereBetween('pt.production_date', [$startOfTheMonth, $endOfTheMonth])
                                ->whereBetween('dp.prod_date', [$startOfTheMonth, $endOfTheMonth])
                                ->where('mr_operation_type_id',2)
                                ->where('pt.hr_unit_id',$p->hr_unit_id)
                                ->where('dp.prod_unit_id',$p->hr_unit_id)
                                ->where('pt.hr_line_id',$p->hr_line_id)
                                ->where('dp.stl_id',$p->stl_id)
                                ->where('dp.order_id',$p->order_id)
                                ->where('dp.po_id',$p->po_id)
                                ->where('dp.clr_id',$p->clr_id)
                                ->where('dp.status','Out')
                                ->sum('plan_target');

                $totalAchieveTillToday = DB::table('pt_sewing_daily_line_targets as pt')
                                ->join('daily_productions as dp', 'dp.pt_daily_line_target_id', 'pt.id')
                                ->whereBetween('pt.production_date', [$startOfTheMonth, $endOfTheMonth])
                                ->whereBetween('dp.prod_date', [$startOfTheMonth, $endOfTheMonth])
                                ->where('mr_operation_type_id',2)
                                ->where('pt.hr_unit_id',$p->hr_unit_id)
                                ->where('dp.prod_unit_id',$p->hr_unit_id)
                                ->where('pt.hr_line_id',$p->hr_line_id)
                                ->where('dp.stl_id',$p->stl_id)
                                ->where('dp.order_id',$p->order_id)
                                ->where('dp.po_id',$p->po_id)
                                ->where('dp.clr_id',$p->clr_id)
                                ->where('dp.status','Out')
                                ->sum('prod_qty');

                // $p->totalInQty = (int) $poSumIn ?? 0 + (int) $p->in_qty;
                $p->totalInQty = (int) $totalPlanTargetTillToday ?? 0;
                // $p->totalOutQty = (int) $poSumOut ?? 0 + (int) $p->out_qty;
                $p->totalOutQty = (int) $totalAchieveTillToday ?? 0;
                $p->hour = $target->hour??'';
                $p->shortQty = $p->total_plan_target - $p->out_qty;
                
                $stlSmv = $p->production_smv > 0?$p->production_smv:0;
                $p->stl_smv = $stlSmv;
                
                if (intval($target->total_man_hrs) > 0) {
                    $explodedManHr = explode('.', $target->total_man_hrs);
                    $manHrs = intval($explodedManHr[0]) * 60 + intval($explodedManHr[1]);
                    $p->average = floatval($stlSmv) != 0 ? number_format((((floatval($p->out_qty) * floatval($stlSmv)) / $manHrs) * 100), 2, '.', '') : 0;
                } else {
                    $p->average = $target->act_worker!=0 && $target->act_hour!=0 && floatval($stlSmv) != 0 ? number_format((float)((((float)$stlSmv*(float)$p->out_qty)/((int)$target->act_worker*(float)$target->act_hour*60))*100), 2, '.', ''):0;
                }
               
                $p->targetEfficiency = $target->number_worker!=0 && $target->hour!=0 ?number_format((float)((((float) $target->target_qty* (float)$stlSmv)/((float)$target->number_worker*(float)$target->hour*60))*100), 2, '.', ''):0;
                // DB::connection()->enableQueryLog();

                $p->countDay = DB::table('daily_productions as dp')
                    ->join('pt_sewing_daily_line_targets as pt', 'pt.id', 'dp.pt_daily_line_target_id')
                    ->whereBetween('pt.production_date', [$startOfTheMonth, $endOfTheMonth])
                    ->whereBetween('dp.prod_date', [$startOfTheMonth, $endOfTheMonth])
                    ->where('mr_operation_type_id', 2)
                    ->where('pt.hr_unit_id',$p->hr_unit_id)
                    ->where('dp.prod_unit_id',$p->hr_unit_id)
                    ->where('pt.hr_line_id',$p->hr_line_id)
                    ->where('dp.stl_id',$p->stl_id)
                    ->where('dp.order_id',$p->order_id)
                    ->where('dp.po_id',$p->po_id)
                    ->where('dp.clr_id',$p->clr_id)
                    ->where('dp.status','Out')
                    ->count();
                    // $queries = DB::getQueryLog();
                    // dd($queries);
            //    $p->countDay = count(collect($getDailyProductionAllData)
            //    ->where('mr_operation_type_id',2)
            //    ->where('status','Out')
            //    ->where('order_id', $p->order_id)
            //    ->where('po_id', $p->po_id)
            //    ->where('clr_id', $p->clr_id)
            //    ->where('clr_qty', $p->clr_qty)
            //    ->where('stl_id', $p->stl_id)
            //    ->all());
             
               $p->totalAllocatedTarget = $target->target_qty;
               $p->variation = $p->totalOutQty-$p->totalInQty;
               
                return $p;
            });
            // dd('-----');
            $line_loading_plan = DB::table('line_loading_plan_edge')->where('unit_id', $request->unit_id)->whereIn('line_id', collect($getTarget)->pluck('hr_line_id'))->get();
            $line_loading_plan_l_p = $line_loading_plan->groupBy(['line_id', 'po_no']);
            $line_loading_plan_l_o = $line_loading_plan->groupBy(['line_id', 'order_no']);
            $line_loading_target = DB::table('line_loading_target_edge')->where('plan_date', $request->production_date)->whereIn('line_loading_id', $line_loading_plan->pluck('id'))->get();
            $line_loading_target = $line_loading_target->groupBy('line_loading_id');
          
            $prodData = collect($getTarget)->sortBy('serial')->groupBy('hr_floor_id', true)->map(function($f, $fk)use($floor, $line,$detailsProData, $line_loading_plan_l_p,$line_loading_plan_l_o, $line_loading_target){
                
                return collect($f)->map(function($l)use($floor, $line,$detailsProData,$line_loading_plan_l_p,$line_loading_plan_l_o, $line_loading_target){
                    $l->value = collect($detailsProData)->where('pt_daily_line_target_id', $l->id)->values();

                    $l->value->map(function($a)use($l,$line_loading_plan_l_p,$line_loading_plan_l_o, $line_loading_target){
                        // $a->shortQty = 0;
                        if(isset($a->po_id)&&$a->po_id!=''){
                            $a->line_loading_plan = $line_loading_plan_l_p[$a->hr_line_id][$a->po_no]??null;
                            if($a->line_loading_plan == null){
                                $a->line_loading_plan = $line_loading_plan_l_o[$a->hr_line_id][$a->order_code]??null;
                            }
                        }else{
                            $a->line_loading_plan = $line_loading_plan_l_o[$a->hr_line_id][$a->order_code]??null;
                        }
                        if(isset($a->line_loading_plan)){
                            $a->line_loading_plan = $a->line_loading_plan->first();

                            // $a->shortQty = $a->line_loading_plan->allocated_qty-$a->out_qty??0;

                            // $a->average = $a->line_loading_plan->manpower!=0 && $l->act_hour!=0 ? number_format((float)((((float)$a->stl_smv*(float)$a->out_qty)/((int)$a->line_loading_plan->manpower*(float)$l->act_hour*60))*100), 2, '.', ''):0;
                            $a->line_loading_target = $line_loading_target[$a->line_loading_plan->id]??null;
                            if(isset($a->line_loading_target)){
                                $a->line_loading_target = $a->line_loading_target->first();
                            }
                        }
                        $a->plan_eff = $a->line_loading_plan->plan_eff??0;
                        return $a;
                    });

                    $l->floor_name = $floor[$l->hr_floor_id]['hr_floor_name'];
                    $l->line_name = $line[$l->hr_line_id]['hr_line_name'];
                    $l->clr_qty = collect($l->value)->sum('clr_qty')??0;
                    $l->in_qty = collect($l->value)->sum('in_qty')??0;
                    $l->out_qty = collect($l->value)->sum('out_qty')??0;
                    $lAvg = collect($l->value)->sum('average')??0;
                    $l->avg = number_format($lAvg, 2, '.', '');
                    $l->plan_eff = collect($l->value)->sum('plan_eff')??0;
                    $l->count = collect($l->value)->sum('out_qty')??0;
                    $l->row_count = count($l->value);
                    $l->variation = collect($l->value)->sum('variation')??0;
                    // $l->short_qty = collect($l->value)->sum('shortQty')??0;
                    $l->short_qty = ($l->plan_target - $l->out_qty)??0;
                    $l->total_in_qty = collect($l->value)->sum('totalInQty')??0;
                    $l->total_out_qty = collect($l->value)->sum('totalOutQty')??0;
                    return $l;
                })->values();
                
            })->values();
            $summary['in_qty'] = 0;
            $summary['out_qty'] = 0;
            $summary['short_qty'] = 0;
            $summary['avg'] = 0;
            $summary['total_in_qty'] = 0;
            $summary['total_out_qty'] = 0;
            $summary['variation'] = 0;
            // dd($prodData);   
            foreach($prodData as $prod){
                // day input, Achieved, Short / Excess from Plan target, Achieved Efficiency, Total Plan Target till today, Total Achv. till today, Variation
                $summary['in_qty'] += collect($prod)->sum('in_qty')??0;
                $summary['out_qty'] += collect($prod)->sum('out_qty')??0;
                $summary['short_qty'] += collect($prod)->sum('short_qty')??0;
                $summary['avg'] += collect($prod)->avg('avg')??0;
                $summary['total_in_qty'] += collect($prod)->sum('total_in_qty')??0;
                $summary['total_out_qty'] += collect($prod)->sum('total_out_qty')??0;
                $summary['variation'] += collect($prod)->sum('variation')??0;
            }
            if($summary['avg'] > 0 && count($prodData) > 0){
                $summary['avg'] = number_format($summary['avg'] / count($prodData), 2, '.', '');
            }
            $data['value'] = $prodData;
            $data['summary'] = $summary;
            $data['type'] = 'success';
        } catch (\Throwable $th) {
            $data['message'] = $th->getMessage();
        }
        
        return response()->json($data);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response | \Symfony\Component\HttpFoundation\BinaryFileResponse
     */
    public function getDailyProductionDataNew(Request $request)
    {   
        $unitMap = [
            1 => 'mbm',
            2 => 'ceil',
            3 => 'aql'
        ];
        $unit = $unitMap[$request->unit_id] ?? 'mbm';
        $data['type'] = 'error';
        try {
            $productionDate = Carbon::parse($request->production_date);
            $startOfTheMonth = Carbon::parse($request->production_date)->startOfMonth()->format('Y-m-d');
            $endOfTheMonthRaw = Carbon::parse($request->production_date)->endOfMonth();
            $endOfTheMonth = Carbon::parse($request->production_date)->endOfMonth()->format('Y-m-d');

            if ($endOfTheMonthRaw->gt($productionDate)) {
                $endOfTheMonthRaw = $productionDate;
                $endOfTheMonth = $endOfTheMonthRaw->format('Y-m-d');
            }

            $sewingOpr = 2;

            $floor = floor_by_id();
            $line = line_by_id();
            $color = material_color_by_id();
            $getSize = size_by_id();
            $unitName = DB::table('hr_unit')
                    ->select('hr_unit_name')
                    ->where('hr_unit_id',$request->unit_id)
                    ->first();
            $data['heading'] = ['unit_name'=>$unitName->hr_unit_name, 'production_date'=>date("d-m-Y", strtotime($request->production_date))];

            // DB::enableQueryLog();
            // Monthly Line wise plan calculation
            // $lineWiseMonthlyPlan = DB::table('pt_sewing_daily_line_targets as pt')
            //                             ->select('pt.hr_line_id', 'l.hr_line_name', DB::raw("SUM(`plan_target`) as total_plan"))
            //                             ->leftJoin('hr_line as l', 'l.hr_line_id', 'pt.hr_line_id')
            //                             ->whereBetween('pt.production_date', [$startOfTheMonth, $productionDate->format('Y-m-d')])
            //                             ->where('pt.hr_unit_id', $request->unit_id)
            //                             ->where('pt.opr_id', $sewingOpr)
            //                             ->groupBy('pt.hr_line_id')
            //                             ->get()->keyBy('hr_line_id')->toArray();

            $lineWiseMonthlyPlan = DB::table('line_loading_plan_edge as p')
                                        ->select('p.line_id', 'l.hr_line_name', DB::raw("SUM(`plan_target`) as total_plan"))
                                        ->leftJoin('line_loading_target_edge as t', 't.line_loading_id', 'p.id')
                                        ->leftJoin('hr_line as l', 'l.hr_line_id', 'p.line_id')
                                        ->whereBetween('t.plan_date', [$startOfTheMonth, $productionDate->format('Y-m-d')])
                                        ->where('p.unit_id', $request->unit_id)
                                        ->where('p.shift_id', $request->shift_id)
                                        // ->where('pt.opr_id', $sewingOpr)
                                        ->groupBy('p.line_id')
                                        ->get()->keyBy('line_id')->toArray();
            // dd(DB::getQueryLog());

            // Monthly line wise achieve calculation
            $lineWiseMonthlyAchieve = DB::table("daily_productions as dp")
                                        ->select('l.hr_line_id', 'l.hr_line_name', DB::raw("SUM(`prod_qty`) as total_achieve"))
                                        ->leftJoin('pt_sewing_daily_line_targets as pt', 'pt.id', 'dp.pt_daily_line_target_id')
                                        ->leftJoin('hr_line as l', 'l.hr_line_id', 'pt.hr_line_id')
                                        ->where('dp.prod_unit_id', $request->unit_id)
                                        ->where('dp.mr_operation_type_id', $sewingOpr)
                                        ->where('dp.status', 'Out')
                                        ->whereBetween('dp.prod_date', [$startOfTheMonth, $productionDate])
                                        ->where('pt.shift', $request->shift_id)
                                        ->orderBy('l.hr_line_id')
                                        ->groupBy('l.hr_line_id')->get()->keyBy('hr_line_id')
                                        ->toArray();
               
            $getTarget = DB::table('pt_sewing_daily_line_targets')
                ->select('id','hr_unit_id', 'hr_floor_id', 'hr_line_id', 'production_date', 'hour', 'target_qty', 'number_worker', 'plan_target', 'allocated_qty', 'monthly_target', 'act_hour', 'act_worker', 'line_Style_smv', 'total_man_hrs')
                ->where(['hr_unit_id'=>$request->unit_id, 'production_date'=>$request->production_date])
                ->where('opr_id', 2)
                ->where('shift', $request->shift_id)
                ->orderBy('id','asc')
                ->get()
                ->keyBy('id');

            $getTarget = collect($getTarget)->map(function($q)use($floor, $line){
                $q->floor_name = $floor[$q->hr_floor_id]['hr_floor_name']??'';
                $q->line_name = $line[$q->hr_line_id]['hr_line_name']??'';
                $q->serial = $line[$q->hr_line_id]['serial'] ?? 0;

                return $q;
            });

            $targetId = collect($getTarget)->pluck('id');
            $prodQuery = DB::table('daily_productions as p')
                ->select('p.*',
                DB::raw("JSON_UNQUOTE(JSON_EXTRACT(s.unit_wise_stl_smv, '$.$unit')) as stl_smv"),
                DB::raw("JSON_UNQUOTE(JSON_EXTRACT(s.unit_wise_production_smv, '$.$unit')) AS production_smv"),
                's.stl_id', 
                's.stl_no', 'o.order_code', 'po.po_no','buyer.b_id', 'buyer.b_shortname','t.production_date','t.hr_line_id')
                ->leftJoin('mr_style as s', 'p.stl_id', 's.stl_id')
                ->leftJoin('mr_order_entry as o', 'p.order_id', 'o.order_id')
                ->leftJoin('mr_purchase_order as po', 'p.po_id', 'po.po_id')
                ->leftJoin('mr_buyer as buyer','s.mr_buyer_b_id', 'buyer.b_id')
                ->leftJoin('pt_sewing_daily_line_targets as t','p.pt_daily_line_target_id', 't.id')
                ->whereIn('p.pt_daily_line_target_id', $targetId)
                ->where('t.shift', $request->shift_id)
                ->where('p.mr_operation_type_id', 2)
                ->orderBy('b_shortname', 'ASC');

           
            $getProduction = $prodQuery->get();

            $poIDs = array_unique($getProduction->pluck('po_id')->toArray());

            $productionsPoWise = DB::table('daily_productions as dp')
                ->select('pt.hr_line_id', 'po.po_id', 'po.po_no', 'dp.prod_date', 'dp.status')
                ->join('pt_sewing_daily_line_targets as pt', 'pt.id', 'dp.pt_daily_line_target_id')
                ->join('mr_purchase_order as po', 'po.po_id', 'dp.po_id')
                ->where('pt.shift', $request->shift_id)
                ->whereIn('dp.po_id', $poIDs)
                ->where('dp.mr_operation_type_id', $sewingOpr)
                ->where('dp.prod_unit_id', $request->unit_id)->get()->toArray();

            $numberOfRunningDays = [];
            $fridayCount = 0;
            collect($productionsPoWise)->groupBy(['hr_line_id', 'po_id'])->map(function($line, $lk) use (&$numberOfRunningDays, &$fridayCount) {
                if (!isset($numberOfRunningDays[$lk])) $numberOfRunningDays[$lk] = [];

                $fridayCount = 0;
                $line->map(function ($po, $pk) use (&$numberOfRunningDays, $lk, &$fridayCount) {
                    $fridayCount = 0;
                    $fridays = [];
                    if (!isset($numberOfRunningDays[$lk][$pk])) $numberOfRunningDays[$lk][$pk] = [];
                    $start = $po->where('status', 'In')->pluck('prod_date')->min();
                    $end = $po->where('status', 'In')->pluck('prod_date')->max();
                 
                    $numOfRunningDays = 0;
                    $grace = 0;
                    $startDate = Carbon::parse($start);
                    $endDate = Carbon::parse($end);
                    
                    if ($start == 0) {
                        $numOfRunningDays = 0;
                    } else if ($start == $end) {
                        $numOfRunningDays = 1;
                    } else if ($startDate->diffInDays($endDate) == 1) {
                        $numOfRunningDays = 2;
                    } else {
                        $numOfRunningDays = $startDate->diffInDays($endDate) + 1;

                        $fridays = [];
                        $startDate = Carbon::parse($start)->next(Carbon::FRIDAY); // Get the first friday.
                        $endDate = Carbon::parse($end);

                        for ($date = $startDate; $date->lte($endDate); $date->addWeek()) {
                            $fridays[] = $date->format('Y-m-d');
                        }
                    }
                    
                    $numberOfRunningDays[$lk][$pk] = [
                        'hr_line_id' => $po->first()->hr_line_id,
                        'po_id' => $po->first()->po_id,
                        'start' => $start,
                        'end' => $end,
                        'running_days' => $numOfRunningDays - count($fridays),
                        'friday_count' => count($fridays),
                        'fridays' => $fridays,
                    ];
                });
            });
            // dd($numberOfRunningDays);

            // checking is there any production missing on line on that particular date
            $foundTargetOnProduction = $getProduction->pluck('pt_daily_line_target_id');
            $targetHavingMissingProduction = array_diff($targetId->toArray(), $foundTargetOnProduction->toArray());
            $linesHavingMissingProduction = [];
            if (count($targetHavingMissingProduction) > 0) {
                $linesHavingMissingProduction = DB::table("pt_sewing_daily_line_targets")
                                                    ->select('hr_line_id')
                                                    ->whereIn('id', $targetHavingMissingProduction)
                                                    ->get()->pluck('hr_line_id')->toArray();
                
                if (count($linesHavingMissingProduction) > 0) {
                    $lastFifteenthDate = $productionDate->subDays(15)->format('Y-m-d');
                    $prevProductionOfMissingLineOnGivenDate = DB::table('daily_productions as p')
                                                                ->select('p.*',
                                                                DB::raw("JSON_UNQUOTE(JSON_EXTRACT(s.unit_wise_stl_smv, '$.$unit')) as stl_smv"),
                                                                DB::raw("JSON_UNQUOTE(JSON_EXTRACT(s.unit_wise_production_smv, '$.$unit')) AS production_smv"), 
                                                                's.stl_id', 
                                                                's.stl_no', 'o.order_code', 'po.po_no','buyer.b_id', 'buyer.b_shortname','t.production_date','t.hr_line_id')
                                                                ->leftJoin('mr_style as s', 'p.stl_id', 's.stl_id')
                                                                ->leftJoin('mr_order_entry as o', 'p.order_id', 'o.order_id')
                                                                ->leftJoin('mr_purchase_order as po', 'p.po_id', 'po.po_id')
                                                                ->leftJoin('mr_buyer as buyer','s.mr_buyer_b_id', 'buyer.b_id')
                                                                ->leftJoin('pt_sewing_daily_line_targets as t','p.pt_daily_line_target_id', 't.id')
                                                                // ->where('t.plan_target', '>', 0)
                                                                ->whereIn('t.hr_line_id', $linesHavingMissingProduction)
                                                                // ->whereBetween('t.production_date', [$lastFifteenthDate, $request->production_date])
                                                                ->where('p.mr_operation_type_id', $sewingOpr)
                                                                ->where('t.shift', $request->shift_id)
                                                                ->orderBy('t.production_date', 'DESC')->get()->groupBy('hr_line_id');
                    
                    $prevProductionOfMissingLineOnGivenDate = collect($prevProductionOfMissingLineOnGivenDate)->map(function($lineGrp) {
                        return $lineGrp->first();
                    });

                    // strip out production quantity as the report date and production date is not same
                    $prevProductionOfMissingLineOnGivenDate = $prevProductionOfMissingLineOnGivenDate->map(function($each) {
                        if ($each->prod_date != request()->production_date) {
                            $each->prod_qty = 0;
                        }

                        return $each;
                    });

                    $getProduction = array_merge($getProduction->toArray(), $prevProductionOfMissingLineOnGivenDate->toArray());
                }
            }
       
            $getProductionId = collect($getProduction)->unique('pt_daily_line_target_id')->pluck('pt_daily_line_target_id')->all();

            $dailyProductionId = collect($getProduction)->unique('po_id')->pluck('po_id')->all();
            $dailyProductionOrderId = collect($getProduction)->unique('order_id')->pluck('order_id')->all();

            $ordersTotalIn = [];
            collect($getProduction)->where('status', 'In')->whereBetween('prod_date', [$startOfTheMonth, $endOfTheMonth])->groupBy('order_id')->map(function($orders) use (&$ordersTotalIn) {
                $ordersTotalIn[$orders->first()->order_id] = $orders->sum('prod_qty');
            });

            $ordersTotalOut = [];
            $ordersPoCount = [];
            collect($getProduction)->where('status', 'Out')->whereBetween('prod_date', [$startOfTheMonth, $endOfTheMonth])->groupBy('order_id')->map(function($orders) use (&$ordersTotalOut, &$ordersPoCount) {
                $ordersPoCount[$orders->first()->order_id] = $orders->count();
                $ordersTotalOut[$orders->first()->order_id] = $orders->sum('prod_qty');
            });

            $getDailyProductionAllData = DB::table('daily_productions as dp')
            ->leftJoin('pt_sewing_daily_line_targets as lt','dp.pt_daily_line_target_id', 'lt.id')
            ->select('dp.*','lt.hr_line_id')
            ->whereIn('dp.po_id',$dailyProductionId)
            ->get();

            $styleNullId = array_diff($targetId->all(), $getProductionId);
            $getTargetNullLine = [];
            if(count($styleNullId)>0)
            {
                if(count($linesHavingMissingProduction) > 0){
                    $getTargetNullLine = collect($getTarget)->whereIn('hr_line_id', $linesHavingMissingProduction)->all();
                }
                $getTarget = collect($getTarget)->whereNotIn('id', $styleNullId)->all(); 
            }
            
            if(count($getTargetNullLine) > 0){
                $getTarget = array_merge($getTarget, $getTargetNullLine);
            }
            
            $poWiseProd = collect($getProduction)->where('status', 'Out')->groupBy('po_id', true)->map(function($q){
                return $q->po_qty = collect($q)->sum('prod_qty')??0;
            });

            $productionDate = $request->production_date;
            $productionData = $getProduction;
          
            $getTarget = collect($getTarget)->keyBy('id')->toArray();

            $detailsProData = collect($getProduction)->groupBy(function($item, $key) use( $floor, $line, $color, $productionData, $getTarget, $poWiseProd, $productionDate,$getDailyProductionAllData, $startOfTheMonth, $endOfTheMonth) {
                return $item->pt_daily_line_target_id.'-'.$item->b_id.'-'.'-'.$item->order_id.'-'.$item->po_id.'-'.$item->clr_id.'-'.$item->production_date;
            })
            ->filter(function($q) use ($linesHavingMissingProduction) {
                return true;
            })
            ->map(function($q) use ($request, $floor, $line, $color, $productionData, $getTarget, $poWiseProd,$productionDate,$getDailyProductionAllData, $startOfTheMonth, $endOfTheMonth, $ordersTotalOut, $ordersTotalIn, $lineWiseMonthlyPlan, $lineWiseMonthlyAchieve, $sewingOpr, $numberOfRunningDays) {
                $p = clone $q->first();
                
                unset($p->prod_qty, $p->washing_status, $p->created_by, $p->updated_at);
                $target = $getTarget[$p->pt_daily_line_target_id] ?? '';

                $p->clr_name = $color[$p->clr_id]->clr_name;
                $pro = collect($productionData)->where('pt_daily_line_target_id', $p->pt_daily_line_target_id)->where('po_id', $p->po_id)->where('clr_id', $p->clr_id);
                
                $p->in_qty = $pro->where('status', 'In')->pluck('prod_qty')->first()??0;
                $p->out_qty = $pro->where('status', 'Out')->pluck('prod_qty')->first()??0;

                // Plan target till today calculation
                $totalPlanTargetTillToday = DB::table('pt_sewing_daily_line_targets as pt')
                                ->join('daily_productions as dp', 'dp.pt_daily_line_target_id', 'pt.id')
                                ->whereBetween('pt.production_date', [$startOfTheMonth, $endOfTheMonth])
                                ->whereBetween('dp.prod_date', [$startOfTheMonth, $endOfTheMonth])
                                ->where('mr_operation_type_id',$sewingOpr)
                                ->where('pt.hr_unit_id',$p->hr_unit_id)
                                ->where('pt.shift',$request->shift_id)
                                ->where('dp.prod_unit_id',$p->hr_unit_id)
                                ->where('pt.hr_line_id',$p->hr_line_id)
                                ->where('dp.stl_id',$p->stl_id)
                                ->where('dp.order_id',$p->order_id)
                                ->where('dp.po_id',$p->po_id)
                                ->where('dp.clr_id',$p->clr_id)
                                ->where('dp.status','Out')
                                ->sum('plan_target');

                $totalAchieveTillToday = DB::table('pt_sewing_daily_line_targets as pt')
                                ->join('daily_productions as dp', 'dp.pt_daily_line_target_id', 'pt.id')
                                ->whereBetween('pt.production_date', [$startOfTheMonth, $endOfTheMonth])
                                ->whereBetween('dp.prod_date', [$startOfTheMonth, $endOfTheMonth])
                                ->where('mr_operation_type_id',$sewingOpr)
                                ->where('pt.hr_unit_id',$p->hr_unit_id)
                                ->where('pt.shift',$request->shift_id)
                                ->where('dp.prod_unit_id',$p->hr_unit_id)
                                ->where('pt.hr_line_id',$p->hr_line_id)
                                ->where('dp.stl_id',$p->stl_id)
                                ->where('dp.order_id',$p->order_id)
                                ->where('dp.po_id',$p->po_id)
                                ->where('dp.clr_id',$p->clr_id)
                                ->where('dp.status','Out')
                                ->sum('prod_qty');

                $p->totalInQty = (int) $totalPlanTargetTillToday ?? 0;
                $p->totalOutQty = (int) $totalAchieveTillToday ?? 0;
                $p->hour = $target->hour??'';
                $p->shortQty = $p->total_plan_target - $p->out_qty;
                
                $stlSmv = $p->production_smv > 0?$p->production_smv:0;
                $p->stl_smv = $stlSmv;
                
                $p->average = 0;
                $p->targetEfficiency = 0;
                $p->totalAllocatedTarget = 0;
                
                if (gettype($target) == 'object') {
                    if (intval($target->total_man_hrs) > 0) {
                        $explodedManHr = explode('.', $target->total_man_hrs);
                        $manHrs = intval($explodedManHr[0]) * 60 + intval($explodedManHr[1]);
                        $p->average = floatval($stlSmv) != 0 ? number_format((((floatval($p->out_qty) * floatval($stlSmv)) / $manHrs) * 100), 2, '.', '') : 0;
                    } else {
                        $p->average = $target->act_worker!=0 && $target->act_hour!=0 && floatval($stlSmv) != 0 ? number_format((float)((((float)$stlSmv*(float)$p->out_qty)/((int)$target->act_worker*(float)$target->act_hour*60))*100), 2, '.', ''):0;
                    }

                    $p->targetEfficiency = $target->number_worker!=0 && $target->hour!=0 ?number_format((float)((((float) $target->target_qty* (float)$stlSmv)/((float)$target->number_worker*(float)$target->hour*60))*100), 2, '.', ''):0;
                    
                    $p->totalAllocatedTarget = $target->target_qty;
                }

                $p->countDay = 0;
                $p->first_sewing_in = null;
                $p->last_sewing_out = null;
                if (isset($numberOfRunningDays[$p->hr_line_id]) && isset($numberOfRunningDays[$p->hr_line_id][$p->po_id])) {
                    $p->countDay = $numberOfRunningDays[$p->hr_line_id][$p->po_id]['running_days'];
                    $p->first_sewing_in = $numberOfRunningDays[$p->hr_line_id][$p->po_id]['start'];
                    $p->last_sewing_out = $numberOfRunningDays[$p->hr_line_id][$p->po_id]['end'];
                }
                
                $p->variation = $p->totalOutQty-$p->totalInQty;

                $p->lineProduction = isset($lineWiseMonthlyAchieve[$p->hr_line_id]) && isset($lineWiseMonthlyAchieve[$p->hr_line_id]->total_achieve) ? $lineWiseMonthlyAchieve[$p->hr_line_id]->total_achieve : 0;    

                $p->linePlan = isset($lineWiseMonthlyPlan[$p->hr_line_id]) && isset($lineWiseMonthlyPlan[$p->hr_line_id]->total_plan) ? $lineWiseMonthlyPlan[$p->hr_line_id]->total_plan : 0;
                $p->lineVariation = $p->lineProduction - $p->linePlan;

                // dd($lineWiseMonthlyPlan, $lineWiseMonthlyAchieve);
                if ($p->linePlan == 0) {
                    return false;
                }
                // if ($p->linePlan > 0) {
                    return $p;
                // }
            })->filter()->values();

            $monthYear = Carbon::parse($request->production_date)->format('Y-m');
            $line_loading_plan = DB::table('line_loading_plan_edge')->where('unit_id', $request->unit_id)->where('shift_id', $request->shift_id)->where('plan_month_year', $monthYear)->whereIn('line_id', collect($getTarget)->pluck('hr_line_id'))->get();
            $line_loading_plan_l_p = $line_loading_plan->groupBy(['line_id', 'po_no']);
            $line_loading_plan_l_o = $line_loading_plan->groupBy(['line_id', 'order_no']);
            $line_loading_target_plan = DB::table('line_loading_target_edge as t')->select('t.*', 'p.line_id')->leftJoin('line_loading_plan_edge as p', 't.line_loading_id', 'p.id')->where('t.plan_date', $request->production_date)->whereIn('t.line_loading_id', $line_loading_plan->pluck('id'))->get();
            $line_loading_target = $line_loading_target_plan->groupBy('line_loading_id');
            
            $lineWisePlan = collect($line_loading_target_plan)->groupBy('line_id', true)->map(function($q){
                return $q->sum('plan_target');
            });
            
            $line_row_count = 0;
            $order_row_count = 0;
            $style_row_count = 0;
            $buyer_row_count = 0;

            // dd(collect($getTarget)->pluck('hr_line_id')->toArray());

            // $linesGeneratedReport = array_unique(collect($getTarget)->pluck('hr_line_id')->toArray());
            // $linesAlreadyHavePlan = collect($lineWiseMonthlyPlan)->pluck("hr_line_id")->toArray();
            // dd($linesAlreadyHavePlan, $linesGeneratedReport));

            $prodData = collect($getTarget)->sortBy('serial')->groupBy('hr_floor_id', true)->map(function($f, $fk)use($floor, $line,$detailsProData, $line_loading_plan_l_p,$line_loading_plan_l_o, $line_loading_target, &$line_row_count, &$buyer_row_count, &$style_row_count, &$order_row_count, $lineWisePlan, $linesHavingMissingProduction) {
    
                $x = collect($f)->map(function($l)use($floor, $line,$detailsProData,$line_loading_plan_l_p,$line_loading_plan_l_o, $line_loading_target, &$line_row_count, &$buyer_row_count, &$style_row_count, &$order_row_count, $lineWisePlan, $linesHavingMissingProduction) {
                    $_line = $l->hr_line_id ?? null;


                    if (in_array((int)$l->hr_line_id, $linesHavingMissingProduction)) {
                        $l->value = collect($detailsProData)->where('hr_line_id', $l->hr_line_id)->values();
                    } else {
                        $l->value = collect($detailsProData)->where('pt_daily_line_target_id', $l->id)->values();
                    }
                    
                    $l->plan_target = isset($lineWisePlan[$l->hr_line_id]) && (float)$lineWisePlan[$l->hr_line_id] > 0?$lineWisePlan[$l->hr_line_id]:$l->plan_target;
                    // if($l->plan_target == 0){
                    //     return null;
                    // }
                    $line_row_count = 0;
                    $l->newValue = [
                        'value' => $l->value->groupBy('b_id')->values()->map(function($buyer) use($l,$line_loading_plan_l_p,$line_loading_plan_l_o, $line_loading_target, &$line_row_count, &$buyer_row_count, &$style_row_count, &$order_row_count) {
                            $buyer_row_count = 0;
                            return [
                                'value' => collect($buyer)->groupBy('stl_id')->values()->map(function($style) use($l,$line_loading_plan_l_p,$line_loading_plan_l_o, $line_loading_target, &$line_row_count, &$buyer_row_count, &$style_row_count, &$order_row_count) {
                                    $style_row_count = 0;
                                    return [
                                        'value' => collect($style)->groupBy('order_id')->values()->map(function($order) use($l,$line_loading_plan_l_p,$line_loading_plan_l_o, $line_loading_target, &$line_row_count, &$buyer_row_count, &$style_row_count, &$order_row_count) {
                                            $line_row_count += $order->count();
                                            $buyer_row_count += $order->count();
                                            $style_row_count += $order->count();
                                            $order_row_count = $order->count();
                                            return [
                                                'value' => $order->map(function($po) use($l,$line_loading_plan_l_p,$line_loading_plan_l_o, $line_loading_target) {
                                                    if(isset($po->po_id)&&$po->po_id!='') {
                                                        $po->line_loading_plan = $line_loading_plan_l_p[$po->hr_line_id][$po->po_no]??null;
                                                        if($po->line_loading_plan == null){
                                                            $po->line_loading_plan = $line_loading_plan_l_o[$po->hr_line_id][$po->order_code]??null;
                                                        }
                                                    }else{
                                                        $po->line_loading_plan = $line_loading_plan_l_o[$po->hr_line_id][$po->order_code]??null;
                                                    }
                                                    if(isset($po->line_loading_plan)){
                                                        $po->line_loading_plan = $po->line_loading_plan->first();
                            
                                                        $po->line_loading_target = $line_loading_target[$po->line_loading_plan->id]??null;
                                                        if(isset($po->line_loading_target)){
                                                            $po->line_loading_target = $po->line_loading_target->first();
                                                        }
                                                    }
                                                    $po->plan_eff = $po->line_loading_plan->plan_eff??0;
                                                    return $po;
                                                }),
                                                'row_count' => $order_row_count,
                                            ];
                                        }),
                                        'row_count' => $style_row_count
                                    ];
                                }),
                                'row_count' => $buyer_row_count
                            ];
                        }),
                        'row_count' => $line_row_count
                    ];
                    // dd($_line);

                    
                    $l->value->map(function($a)use($l,$line_loading_plan_l_p,$line_loading_plan_l_o, $line_loading_target){
                      
                        if(isset($a->po_id)&&$a->po_id!=''){
                            $a->line_loading_plan = $line_loading_plan_l_p[$a->hr_line_id][$a->po_no]??null;
                            if($a->line_loading_plan == null){
                                $a->line_loading_plan = $line_loading_plan_l_o[$a->hr_line_id][$a->order_code]??null;
                            }
                        }else{
                            $a->line_loading_plan = $line_loading_plan_l_o[$a->hr_line_id][$a->order_code]??null;
                        }
                        if(isset($a->line_loading_plan)){
                            $a->line_loading_plan = $a->line_loading_plan->first();

                            $a->line_loading_target = $line_loading_target[$a->line_loading_plan->id]??null;
                            if(isset($a->line_loading_target)){
                                $a->line_loading_target = $a->line_loading_target->first();
                            }
                        }
                        $a->plan_eff = $a->line_loading_plan->plan_eff??0;
                        return $a;
                    });
                    
                    $l->floor_name = $floor[$l->hr_floor_id]['hr_floor_name'];
                    $l->line_name = $line[$l->hr_line_id]['hr_line_name'];
                    $l->clr_qty = collect($l->value)->sum('clr_qty')??0;
                    $l->in_qty = collect($l->value)->sum('in_qty')??0;
                    $l->out_qty = collect($l->value)->sum('out_qty')??0;
                    $lAvg = collect($l->value)->sum('average')??0;
                    $l->avg = number_format($lAvg, 2, '.', '');
                    $l->plan_eff = collect($l->value)->sum('plan_eff')??0;
                    $l->count = collect($l->value)->sum('out_qty')??0;
                    $l->row_count = count($l->value);
                    $l->variation = collect($l->value)->sum('variation')??0;
                    $l->short_qty = ($l->plan_target - $l->out_qty)??0;
                    $l->total_in_qty = collect($l->value)->sum('totalInQty')??0;
                    $l->total_out_qty = collect($l->value)->sum('totalOutQty')??0;

                    // if ($l->hr_line_id = 461) {
                    //     dd($l->hr_line_id);
                    // }
                    
                    return $l;
                })->values();

                // dd ($x);
                return $x;
                
            })->values();

            // $prodData = $prodData->map(function ($data) {
            //     dd($data);
            // });

            // return $prodData;
            
            $summary['in_qty'] = 0;
            $summary['out_qty'] = 0;
            $summary['short_qty'] = 0;
            $summary['avg'] = 0;
            $summary['total_in_qty'] = 0;
            $summary['total_out_qty'] = 0;
            $summary['variation'] = 0;
            
            foreach($prodData as $prod){
                // day input, Achieved, Short / Excess from Plan target, Achieved Efficiency, Total Plan Target till today, Total Achv. till today, Variation
                $summary['in_qty'] += collect($prod)->sum('in_qty')??0;
                $summary['out_qty'] += collect($prod)->sum('out_qty')??0;
                $summary['short_qty'] += collect($prod)->sum('short_qty')??0;
                $summary['avg'] += collect($prod)->avg('avg')??0;
                $summary['total_in_qty'] += collect($prod)->sum('total_in_qty')??0;
                $summary['total_out_qty'] += collect($prod)->sum('total_out_qty')??0;
                $summary['variation'] += collect($prod)->sum('variation')??0;
            }
            if($summary['avg'] > 0 && count($prodData) > 0){
                $summary['avg'] = number_format($summary['avg'] / count($prodData), 2, '.', '');
            }
            
            $data['value'] = $prodData;
            $data['summary'] = $summary;
            $data['type'] = 'success';
        } catch (\Throwable $th) {
            $data['message'] = $th->getMessage();
        }
        if ($request->wantsJson()) {
            return response()->json($data);
        }

        $heading = ['unit_name'=>$unitName->hr_unit_name, 'production_date'=>date("d-m-Y", strtotime($request->production_date))];

        return Excel::download(new DailyProductionStatusExcel($prodData, $heading), 'daily-production-status-report.xlsx');
        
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
            $productionDate = Carbon::parse($request->production_date);
            $startOfTheMonth = Carbon::parse($request->production_date)->startOfMonth()->format('Y-m-d');
            $endOfTheMonthRaw = Carbon::parse($request->production_date)->endOfMonth();
            $endOfTheMonth = Carbon::parse($request->production_date)->endOfMonth()->format('Y-m-d');

            if ($endOfTheMonthRaw->gt($productionDate)) {
                $endOfTheMonthRaw = $productionDate;
                $endOfTheMonth = $endOfTheMonthRaw->format('Y-m-d');
            }

            $floor = floor_by_id();
            $line = line_by_id();
            $color = material_color_by_id();
            $getSize = size_by_id();
            $unitName = DB::table('hr_unit')
                    ->select('hr_unit_name')
                    ->where('hr_unit_id',$request->unit_id)
                    ->first();
            $heading = ['unit_name'=>$unitName->hr_unit_name, 'production_date'=>date("d-m-Y", strtotime($request->production_date))];      
          
            $getTarget = DB::table('pt_sewing_daily_line_targets')
                ->select('id','hr_unit_id', 'hr_floor_id', 'hr_line_id', 'production_date', 'hour', 'target_qty', 'number_worker', 'plan_target', 'allocated_qty', 'monthly_target', 'act_hour', 'act_worker', 'line_Style_smv', 'total_man_hrs')
                ->where(['hr_unit_id'=>$request->unit_id, 'production_date'=>$request->production_date])
                ->where('opr_id', 2)
                ->orderBy('id','asc')
                ->get()
                ->keyBy('id');

            $getTarget = collect($getTarget)->map(function($q)use($floor, $line){
                $q->floor_name = $floor[$q->hr_floor_id]['hr_floor_name']??'';
                $q->line_name = $line[$q->hr_line_id]['hr_line_name']??'';
                $q->serial = $line[$q->hr_line_id]['serial'] ?? 0;

                return $q;
            });
            // dd($getTarget); 
            $targetId = collect($getTarget)->pluck('id');
          
            $prodQuery = DB::table('daily_productions as p')
                ->select('p.*','s.stl_smv', 's.production_smv', 's.stl_no', 'o.order_code', 'po.po_no','buyer.b_shortname','t.production_date','t.hr_line_id')
                ->leftJoin('mr_style as s', 'p.stl_id', 's.stl_id')
                ->leftJoin('mr_order_entry as o', 'p.order_id', 'o.order_id')
                ->leftJoin('mr_purchase_order as po', 'p.po_id', 'po.po_id')
                ->leftJoin('mr_buyer as buyer','s.mr_buyer_b_id', 'buyer.b_id')
                ->leftJoin('pt_sewing_daily_line_targets as t','p.pt_daily_line_target_id', 't.id')
                ->whereIn('p.pt_daily_line_target_id', $targetId)
                ->where('p.mr_operation_type_id', 2);
           
            $getProduction = $prodQuery->get();

            $getProductionId = collect($getProduction)->unique('pt_daily_line_target_id')->pluck('pt_daily_line_target_id')->all();

            $dailyProductionId = collect($getProduction)->unique('po_id')->pluck('po_id')->all();
            $getDailyProductionAllData = DB::table('daily_productions as dp')
            ->leftJoin('pt_sewing_daily_line_targets as lt','dp.pt_daily_line_target_id', 'lt.id')
            ->select('dp.*','lt.hr_line_id')
            ->whereIn('dp.po_id',$dailyProductionId)
            ->get();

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
          
            $detailsProData = collect($getProduction)->groupBy(function($item, $key)use($floor, $line, $color, $productionData, $getTarget, $poWiseProd,$productionDate,$getDailyProductionAllData, $startOfTheMonth, $endOfTheMonth){
                return $item->pt_daily_line_target_id.'-'.$item->po_id.'-'.$item->clr_id;
            })->map(function($q)use($floor, $line, $color, $productionData, $getTarget, $poWiseProd,$productionDate,$getDailyProductionAllData, $startOfTheMonth, $endOfTheMonth){
                $p = clone $q->first();
                
                unset($p->prod_qty, $p->washing_status, $p->created_by, $p->updated_at);
                $target = $getTarget[$p->pt_daily_line_target_id]??'';
               $p->clr_name = $color[$p->clr_id]->clr_name;
               $pro = collect($productionData)->where('pt_daily_line_target_id', $p->pt_daily_line_target_id)->where('po_id', $p->po_id)->where('clr_id', $p->clr_id);
               
               $p->in_qty = $pro->where('status', 'In')->pluck('prod_qty')->first()??0;
               $p->out_qty = $pro->where('status', 'Out')->pluck('prod_qty')->first()??0;

               //    $poSumIn = collect($getDailyProductionAllData)
            //    ->where('hr_unit_id',$p->hr_unit_id)
            //    ->where('stl_id',$p->stl_id)
            //    ->where('order_id',$p->order_id)
            //    ->where('po_id',$p->po_id)
            //    ->where('clr_id',$p->clr_id)
            //    ->where('hr_line_id',$p->hr_line_id)
            //    ->where('prod_date', '<=', $productionDate)
            //    ->where('mr_operation_type_id',2)
            //    ->where('status','In')
            //    ->sum('prod_qty');

            //    $poSumOut = collect($getDailyProductionAllData)
            //     ->where('hr_unit_id',$p->hr_unit_id)
            //     ->where('stl_id',$p->stl_id)
            //     ->where('order_id',$p->order_id)
            //     ->where('po_id',$p->po_id)
            //     ->where('clr_id',$p->clr_id)
            //     ->where('hr_line_id',$p->hr_line_id)
            //     ->where('prod_date', '<=', $productionDate)
            //     ->where('mr_operation_type_id',2)
            //     ->where('status','Out')
            //     ->sum('prod_qty');

                // Plan target till today calculation
                $totalPlanTargetTillToday = DB::table('pt_sewing_daily_line_targets as pt')
                                ->join('daily_productions as dp', 'dp.pt_daily_line_target_id', 'pt.id')
                                ->whereBetween('pt.production_date', [$startOfTheMonth, $endOfTheMonth])
                                ->whereBetween('dp.prod_date', [$startOfTheMonth, $endOfTheMonth])
                                ->where('mr_operation_type_id',2)
                                ->where('pt.hr_unit_id',$p->hr_unit_id)
                                ->where('dp.prod_unit_id',$p->hr_unit_id)
                                ->where('pt.hr_line_id',$p->hr_line_id)
                                ->where('dp.stl_id',$p->stl_id)
                                ->where('dp.order_id',$p->order_id)
                                ->where('dp.po_id',$p->po_id)
                                ->where('dp.clr_id',$p->clr_id)
                                ->where('dp.status','Out')
                                ->sum('plan_target');

                $totalAchieveTillToday = DB::table('pt_sewing_daily_line_targets as pt')
                                ->join('daily_productions as dp', 'dp.pt_daily_line_target_id', 'pt.id')
                                ->whereBetween('pt.production_date', [$startOfTheMonth, $endOfTheMonth])
                                ->whereBetween('dp.prod_date', [$startOfTheMonth, $endOfTheMonth])
                                ->where('mr_operation_type_id',2)
                                ->where('pt.hr_unit_id',$p->hr_unit_id)
                                ->where('dp.prod_unit_id',$p->hr_unit_id)
                                ->where('pt.hr_line_id',$p->hr_line_id)
                                ->where('dp.stl_id',$p->stl_id)
                                ->where('dp.order_id',$p->order_id)
                                ->where('dp.po_id',$p->po_id)
                                ->where('dp.clr_id',$p->clr_id)
                                ->where('dp.status','Out')
                                ->sum('prod_qty');

                // $p->totalInQty = (int) $poSumIn ?? 0 + (int) $p->in_qty;
                $p->totalInQty = (int) $totalPlanTargetTillToday ?? 0;
                // $p->totalOutQty = (int) $poSumOut ?? 0 + (int) $p->out_qty;
                $p->totalOutQty = (int) $totalAchieveTillToday ?? 0;

               $p->hour = $target->hour??'';
             
               $p->shortQty = $p->total_plan_target - $p->out_qty;
               // $p->average = $p->in_qty!=0?number_format((float)(($p->out_qty/$p->in_qty)*100), 2, '.', ''):0;
         
            $stlSmv = $p->production_smv > 0?$p->production_smv:0;
            $p->stl_smv = $stlSmv;
           
            if (intval($target->total_man_hrs) > 0) {
                $explodedManHr = explode('.', $target->total_man_hrs);
                $manHrs = intval($explodedManHr[0]) * 60 + intval($explodedManHr[1]);
                $p->average = floatval($stlSmv) != 0 ? number_format((((floatval($p->out_qty) * floatval($stlSmv)) / $manHrs) * 100), 2, '.', '') : 0;
            } else {
                $p->average = $target->act_worker!=0 && $target->act_hour!=0 && floatval($stlSmv) != 0 ? number_format((float)((((float)$stlSmv*(float)$p->out_qty)/((int)$target->act_worker*(float)$target->act_hour*60))*100), 2, '.', ''):0;
            }
            // $p->average = $target->act_worker!=0 && $target->act_hour!=0 ? number_format((float)((((float)$stlSmv*(float)$p->out_qty)/((int)$target->act_worker*(float)$target->act_hour*60))*100), 2, '.', ''):0;

        
            $p->countDay = DB::table('daily_productions as dp')
                                ->join('pt_sewing_daily_line_targets as pt', 'pt.id', 'dp.pt_daily_line_target_id')
                                ->whereBetween('pt.production_date', [$startOfTheMonth, $endOfTheMonth])
                                ->whereBetween('dp.prod_date', [$startOfTheMonth, $endOfTheMonth])
                                ->where('mr_operation_type_id', 2)
                                ->where('pt.hr_unit_id',$p->hr_unit_id)
                                ->where('dp.prod_unit_id',$p->hr_unit_id)
                                ->where('pt.hr_line_id',$p->hr_line_id)
                                ->where('dp.stl_id',$p->stl_id)
                                ->where('dp.order_id',$p->order_id)
                                ->where('dp.po_id',$p->po_id)
                                ->where('dp.clr_id',$p->clr_id)
                                ->where('dp.status','Out')
                                ->count();

            // $p->countDay = count(collect($getDailyProductionAllData)
            // ->where('mr_operation_type_id',2)
            // ->where('status','Out')
            // ->where('order_id', $p->order_id)
            // ->where('po_id', $p->po_id)
            // ->where('clr_id', $p->clr_id)
            // ->where('clr_qty', $p->clr_qty)
            // ->where('stl_id', $p->stl_id)
            // ->all());
               $p->totalAllocatedTarget = $target->target_qty;
               $p->variation = $p->totalOutQty-$p->totalInQty;

            $p->targetEfficiency = $target->number_worker!=0 && $target->hour!=0 ?number_format((float)((((float) $target->target_qty* (float)$stlSmv)/((float)$target->number_worker*(float)$target->hour*60))*100), 2, '.', ''):0;
               
                return $p;
            });

            $line_loading_plan = DB::table('line_loading_plan_edge')->where('unit_id', $request->unit_id)->whereIn('line_id', collect($getTarget)->pluck('hr_line_id'))->get();
            $line_loading_plan_l_p = $line_loading_plan->groupBy(['line_id', 'po_id']);
            $line_loading_plan_l_o = $line_loading_plan->groupBy(['line_id', 'order_no']);
            $line_loading_target = DB::table('line_loading_target_edge')->where('plan_date', $request->production_date)->whereIn('line_loading_id', $line_loading_plan->pluck('id'))->get();
            $line_loading_target = $line_loading_target->groupBy('line_loading_id');
            $dailyProductionStatusData = collect($getTarget)->sortBy('serial')->groupBy('hr_floor_id', true)->map(function($f, $fk)use($floor, $line,$detailsProData, $line_loading_plan_l_p,$line_loading_plan_l_o, $line_loading_target){
                
                return collect($f)->map(function($l)use($floor, $line,$detailsProData,$line_loading_plan_l_p,$line_loading_plan_l_o, $line_loading_target){
                    $l->value = collect($detailsProData)->where('pt_daily_line_target_id', $l->id)->values();

                    $l->value->map(function($a)use($l,$line_loading_plan_l_p,$line_loading_plan_l_o, $line_loading_target){
                        // $a->shortQty = 0;
                        if(isset($a->po_id)&&$a->po_id!=''){
                            $a->line_loading_plan = $line_loading_plan_l_p[$a->hr_line_id][$a->po_id]??null;
                            if($a->line_loading_plan == null){
                                $a->line_loading_plan = $line_loading_plan_l_o[$a->hr_line_id][$a->order_code]??null;
                            }
                        }else{
                            $a->line_loading_plan = $line_loading_plan_l_o[$a->hr_line_id][$a->order_code]??null;
                        }
                        if(isset($a->line_loading_plan)){
                            $a->line_loading_plan = $a->line_loading_plan->first();
                          //  $a->shortQty = $a->line_loading_plan->allocated_qty-$a->out_qty??0;
                            
                            // $a->average = $a->line_loading_plan->manpower!=0 && $l->act_hour!=0 ? number_format((float)((((float)$a->stl_smv*(float)$a->out_qty)/((int)$a->line_loading_plan->manpower*(float)$l->act_hour*60))*100), 2, '.', ''):0;
                            $a->line_loading_target = $line_loading_target[$a->line_loading_plan->id]??null;
                            if(isset($a->line_loading_target)){
                                $a->line_loading_target = $a->line_loading_target->first();
                            }
                        }
                        $a->plan_eff = $a->line_loading_plan->plan_eff??0;
                        return $a;
                    });

                    $l->floor_name = $floor[$l->hr_floor_id]['hr_floor_name'];
                    $l->line_name = $line[$l->hr_line_id]['hr_line_name'];
                    $l->in_qty = collect($l->value)->sum('in_qty')??0;
                    $l->out_qty = collect($l->value)->sum('out_qty')??0;
                    $lAvg = collect($l->value)->sum('average')??0;
                    $l->avg = number_format($lAvg, 2, '.', '');
                    $l->plan_eff = collect($l->value)->sum('plan_eff')??0;
                    $l->count = collect($l->value)->sum('out_qty')??0;
                    $l->row_count = count($l->value);
                    $l->variation = collect($l->value)->sum('variation')??0;
                    // $l->short_qty = collect($l->value)->sum('shortQty')??0;
                    $l->short_qty = ($l->plan_target - $l->out_qty)??0;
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

    public function floorAtt()
    {
        try {
            $unitList = DB::table('hr_unit')->where('hr_unit_status', '1')
                    ->whereIn('hr_unit_id', auth()->user()->unit_permissions())
                    ->whereNotIn('hr_unit_id', [4,5])
                    ->orderBy('hr_unit_name', 'desc')
                    ->pluck('hr_unit_name', 'hr_unit_id');
            $floors = collect(floor_by_id())->pluck('hr_floor_name', 'hr_floor_id');
            $lines = collect(line_by_id())->pluck('hr_line_name', 'hr_line_id');
            return view('production.reports.floor-index', compact('unitList', 'floors'));
        } catch (\Exception $exception) {
            
            toastr()->error($exception->getMessage());
            return redirect()->back();
        }
    }

    public function floorAttReport(Request $request)
    {   
        // dd($request->all());
        $data['unit'] = unit_by_id();
        $data['location'] = location_by_id();
        $data['line'] = line_by_id();
        $data['floor'] = floor_by_id();
        $data['department'] = department_by_id();
        $designation = collect(designation_by_id())->where('hr_designation_status', 1);
        $data['designation'] = $designation;
        $data['section'] = section_by_id();
        $data['subSection'] = subSection_by_id();
        $data['request'] = $request->all();
        // return response()->json($request->all());
        // dd($request->all());
        $getQuery = DB::table('hr_att_line_device as a')
            ->select('a.as_id', 'emp.as_unit_id', 'emp.as_gender', 'emp.associate_id', 'emp.as_line_id', 'emp.as_designation_id', 'emp.as_department_id', 'emp.as_floor_id', 'emp.as_pic', 'emp.as_name', 'emp.as_contact', 'emp.as_section_id', 'emp.as_subsection_id', 'a.in_time', 'a.remarks', 'a.out_time', 'a.line_id', 'a.sub_section_id', 'a.designation_id', 'a.in_date')
            ->whereIn('emp.as_department_id',[65, 66])
            ->leftJoin('hr_as_basic_info as emp', 'a.as_id', 'emp.as_id')
            ->leftJoin('hr_line as l', 'a.line_id', 'l.hr_line_id');
            if(isset($request->unit)){
                $getQuery->where('emp.as_unit_id', $request->unit);
            }
            $getQuery->when(!empty($request->floor_id), function ($query) use ($request) {
                return $query->where('l.hr_line_floor_id', $request->floor_id);
            })
            ->when(!empty($request->line_id), function ($query) use ($request) {
                return $query->where('l.hr_line_id', $request->line_id);
            });
            $getQuery->where('a.in_date', $request->in_date)
            ->orderBy('a.as_id', 'asc');
        $getAtt = $getQuery->get();
        $asIds = array_column($getAtt->toArray(), 'as_id');
        $attdata = [];
        if(count($asIds) > 0){
            $tableName = get_att_table($request->unit);
            $attdata = DB::table($tableName)
                ->select('as_id', 'in_time', 'out_time', 'break_minute', 'shift_start')
                ->where('in_date', $request->in_date)
                ->whereIn('as_id', $asIds)
                ->get()
                ->keyBy('as_id');
        }
        // dd($attdata);
        $getAtt = collect($getAtt)->map(function($q)use($designation, $attdata){
            $empAtt = $attdata[$q->as_id]??'';
            
            $q->in_time = $empAtt->in_time??$q->in_time;
            if($q->out_time != '' && $q->out_time != null){
                $addOutTime = Carbon::createFromFormat('Y-m-d H:s:i', $q->out_time)->addMinutes(20);
                if($addOutTime >= $q->out_time){
                    $q->out_time = $empAtt->out_time??'';
                }
            }
            // $q->out_time = $empAtt->out_time??$q->out_time;
            $q->break_minute = $empAtt->break_minute??0;
            $q->designation_name = $designation[$q->designation_id]['hr_designation_name'];
            $q->defult_intime = $q->in_date.' 08:00:00';
            $q->hours = 0;
            $q->operator_hours = 0;
            $q->other_hours = 0;
            if($q->out_time != '' && $q->out_time != null){
                if($q->out_time > date('Y-m-d H:i:s', strtotime('+ 10 minutes', strtotime($q->in_time)))){
                    if(isset($empAtt->shift_start) && $empAtt->shift_start > $q->in_time){
                        $to = Carbon::createFromFormat('Y-m-d H:s:i', $empAtt->shift_start);
                    }else{
                        $to = Carbon::createFromFormat('Y-m-d H:s:i', $q->in_time);
                    }
                    // $to = Carbon::createFromFormat('Y-m-d H:s:i', $q->defult_intime);
                    // $from = Carbon::createFromFormat('Y-m-d H:s:i', $q->out_time);
                    $from = Carbon::createFromFormat('Y-m-d H:s:i', $q->out_time)->subMinutes($q->break_minute);
                    
                    // $q->hours = $to->diffInHours($from);
                    $toMinutes = $to->diffInSeconds($from);
                    $minexp  = explode('.', ($toMinutes/3600));
                    $minutes = (isset($minexp[1]) ? $minexp[1] : 0);
                    $hour    = floatval('0.'.$minutes);
                    $q->hours =  number_format($minexp[0]+$hour, 2,'.','');
                    $q->hour_clock = numberToTimeClockFormat($q->hours);
                }else{
                    $q->out_time = null;
                }
            }
            
            if(date('Y-m-d') > $q->in_date && $q->hours == 0){
                $q->hours = 8;
            }
            
            // dd($q);
            if(in_array($q->designation_id, [283,298,329,374,398,400,405,414,425,454,472])){
                $q->group_name = 'OPERATOR';
                $q->group_key = 100;
                $q->operator_hours = $q->hours;
            }elseif(in_array($q->designation_id, [255,271,285,315,355])){
                $q->group_name = 'IRONMAN';
                $q->group_key = 99;
                $q->operator_hours = $q->hours;
            }elseif(in_array($q->designation_id, [201,426,473])){
                $q->group_name = 'HELPER';
                $q->group_key = 98;
                $q->operator_hours = $q->hours;
            }else{
                $q->other_hours = $q->hours;
                $q->group_name = 'OTHERS';
                $q->group_key = 1;
            }
            $q->group_key = $q->group_key.'-'.$q->as_id;
            return $q;
        })->sortByDesc('group_key');
        $data['totalOperatorHours'] = numberToTimeClockFormat(collect($getAtt)->sum('operator_hours'))??0;
        // dd($data['totalOperatorHours']);
        $data['totalOtherHours'] = numberToTimeClockFormat(collect($getAtt)->sum('other_hours'))??0;
        $data['totalHours'] = numberToTimeClockFormat(collect($getAtt)->sum('hours'))??0;
        $data['total_emp'] = collect($getAtt)->groupBy('as_id')->count();
        $data['group_emp'] = collect($getAtt)->groupBy('group_name', true)->map(function($q){
            return $q->count();
        });
        $data['attData'] = $getAtt;
        // dd($data['group_emp']);
        if($request->agent  == 'app') {
            return response()->json(
                [
                    "attData" => $getAtt,
                    "group_emp" => $data['group_emp'],
                    "totalHours" => $data['totalHours'],
                    "total_emp" => $data['total_emp']
                ]
            );
        }else{
            return view('production.reports.floor-att', compact('data'));
        }
    }

    public function shadeShrinkage($value='')
    {
        return view('production.ssreport');
    }
}
