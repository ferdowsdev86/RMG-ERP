<?php

namespace App\Http\Controllers\ProductionTracking;

use Carbon\Carbon;
use App\Models\Hr\Line;
use App\Models\Hr\Unit;
use App\Models\Hr\Floor;
use App\Models\Merch\Style;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use App\Models\Merch\Operation;
use App\Models\Merch\PoSizeQty;
use App\Models\Merch\OrderEntry;
use App\Models\Merch\ProductSize;
use Illuminate\Support\Facades\DB;
use App\Models\Merch\MaterialColor;
use App\Models\Merch\PurchaseOrder;
use App\Http\Controllers\Controller;
use App\Models\Inventory\MrOrderEntry;
use App\Services\Common\CommonService;
use Illuminate\Database\Eloquent\Builder;
use App\Events\HourlyProductionUpdateEvent;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Contracts\Routing\ResponseFactory;
use App\Models\ProductionTracking\Sewing\DailyLineTarget;
use App\Models\ProductionTracking\Sewing\DailyProduction;
use App\Http\Requests\ProductionTracking\DailyProductionRequest;
use App\Models\ProductionTracking\Sewing\DailyLineTargetDetails;
use App\Services\ProductionTracking\DailyLineTargetSetupService;
use App\Services\ProductionTracking\HourlyProductionOutputService;
use App\Http\Requests\ProductionTracking\DailyLineTargetSetupRequest;

class DailyLineTargetSetupController extends Controller
{
    public $services;
    public $hourlyProductionService;
    public $commonService;

    public function __construct(DailyLineTargetSetupService $dailyLineTargetSetupService, CommonService $commonService, HourlyProductionOutputService $hourlyProductionOutputService)
    {
        $this->services = $dailyLineTargetSetupService;
        $this->hourlyProductionService = $hourlyProductionOutputService;
        $this->commonService = $commonService;
    }

    /**
     * Display a listing of the resource.
     *
     */
    public function index()
    {
        try {
            // return $this->services->updateTargetManPower('2023-12-18', 1);
            // $allowedOperation = DB::table('mr_operation')->select('opr_id as value', 'opr_name as label')->whereIn('opr_name', ['Cutting', 'Sewing', 'Wash', 'Finishing'])->get();
            // $allowedOpr = [];
            // foreach($allowedOperation as $opr) {
            //     $key = $opr->value;
            //     if ($opr->value == 3) $key = 4;
            //     if ($opr->value == 9) $key = 3;
            //     $allowedOpr[$key] = [
            //         'label' => $opr->label,
            //         'value' => $opr->value,
            //     ];
            // }

            // ksort($allowedOpr);
        
            $data = [
                'hr_units' => Unit::query()->whereIn('hr_unit_id', explode(",", auth()->user()->unit_permissions))->select('hr_unit_id', 'hr_unit_short_name')->orderBy('hr_unit_name', 'desc')->whereNotIn('hr_unit_id', [4,5,9,16])->get(),
                'operation_types' => Operation::query()->select('opr_id', 'opr_name')->get(),
                'allowed_operation' => [],
                'operationtypes' => Operation::pluck('opr_name','opr_id'),
                'daily_line_targets' => [],
                'attributes' => [
                    'current_date' => now()->format('Y-m-d')
                ]
            ];
          
          //  return view('production_tracking.daily-line-target-setup.index', compact('data'));
           return view('production.daily-line-target-setup.index', compact('data'));
        } catch (\Exception $exception) {

            toastr()->error($exception->getMessage());
            return redirect()->back();
        }
    }

    public function dailyLineTargetSetupList()
    {
        try {
            return $this->services->getListData();

        } catch (\Exception $exception) {

            return response($exception->getMessage());
        }
    }

    /**
     * @param Request $request
     * @return Application|ResponseFactory|Builder|Collection|Response
     */
    public function floors(Request $request)
    {
        try {
            return Floor::query()
                ->where('hr_floor_unit_id', $request->unit_id)
                ->select('hr_floor_id', 'hr_floor_name')
                ->get();

        } catch (\Exception $exception) {

            return response($exception->getMessage());
        }
    }

    public function getDateWiseFloors(Request $request)
    {
        try {
           $operation = (int) $request->operation;
           $floorFiltter = DB::table('pt_sewing_daily_line_targets')
            ->where('hr_unit_id', $request->unit_id)
            ->where('production_date', $request->production_date)
            ->where('opr_id', $operation)
            ->pluck('hr_floor_id')
            ->unique()
            ->filter()
            ->all();

            $floorData = Floor::query()
            ->where('hr_floor_unit_id', $request->unit_id)
            ->whereIn('hr_floor_id', $floorFiltter)
            ->select('hr_floor_id', 'hr_floor_name')
            ->orderBy('serial', 'asc')
            ->get();
            // dd($floorData);
          // if(count($floorData)>0)
          // {
          //   $floorData = collect($floorData)->prepend(['hr_floor_id'=>'','hr_floor_name'=>'ALL FLOORS'])->all();
          // }
            
            return  $floorData;

        } catch (\Exception $exception) {

            return response($exception->getMessage());
        }
    }

  

    /**
     * @param Request $request
     * @return Application|ResponseFactory|Builder|Collection|Response
     */
    public function floorLines(Request $request)
    {
        try {
            return Line::query()
                ->where('hr_line_floor_id', $request->floor_id)
                ->select('hr_line_id', 'hr_line_name')
                ->get();

        } catch (\Exception $exception) {
            return response($exception->getMessage());
        }

    }



    public function getPoQtyColorWise(Request $request)
    {
        try {
            $po = PurchaseOrder::query()
                ->where('po_id', $request->po_id)
                ->where('clr_id', $request->clr_id)
                ->select('clr_id', 'po_qty')
                ->first();

            $operation = Operation::query()->where('opr_id', $request->mr_operation_type_id)->first();

            $totalProdQty = DailyProduction::where([
                'hr_unit_id' => $request->unit_id,
                'stl_id' => $request->stl_id,
                'order_id' => $request->order_id,
                'po_id' => $request->po_id,
                'clr_id' => $request->clr_id,
                'mr_operation_type_id' => $request->mr_operation_type_id,
                'status' => $request->status,
                'washing_status' => $operation->opr_name == 'Wash' ? $request->washing_status : null,
            ])->sum('prod_qty') ?? 0;

            return [
                'clr_qty' => $po ? (int)$po->po_qty : 0,
                'totalProdQty' => (int)$totalProdQty,
            ];

        } catch (\Exception $exception) {
            return \response([
                'success' => false,
                'message' => $exception->getMessage()
            ]);
        }
    }

    /**
     * Show the form for creating a new resource.
     *
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     */
    public function store(DailyLineTargetSetupRequest $request)
    {
        try {
            return $this->services->store($request);

        } catch (\Exception $exception) {

            return response($exception->getMessage());
        }
    }

    public function storeStyle(DailyProductionRequest $request)
    {
        try {
            return $this->services->storeStyleInfo($request);

        } catch (\Exception $exception) {

            return response($exception->getMessage());
        }
    }

    /**
     * Display the specified resource.
     *
     */
    public function show($id)
    {
        try {
            return $this->services->dailyLineTargetDependencyData($id);

        } catch (\Exception $exception) {

            return response($exception->getMessage());
        }
    }

    /**
     * Show the form for editing the specified resource.
     *
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     */
    public function update(DailyLineTargetSetupRequest $request, $id)
    {
        try {
            return $this->services->update($request, $id);

        } catch (\Exception $exception) {

            return response($exception->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     */
    public function destroy($id)
    {
        try {
            $dailyLinetarget = DailyLineTarget::query()->find($id);
            if ($dailyLinetarget) {
                $dailyLinetarget->dailyProductions()->delete();
                $dailyLinetarget->delete();
                return \response()->json([
                    'success' => true,
                    'message' => 'Daily Line target setup delete successful.'
                ]);
            } else {
                return \response()->json([
                    'success' => true,
                    'message' => 'Daily Line target not found.'
                ]);
            }

        } catch (\Exception $exception) {
            return \response([
                'success' => false,
                'message' => $exception->getMessage()
            ]);
        }
    }

    public function getStyles($id)
    {
        try {
            $poWiseStyleIds = MrOrderEntry::query()->where('unit_id', $id)->select('order_id', 'mr_style_stl_id')
                ->whereHas('purchaseOrder', function ($po) {
                    $po->where('po_ex_fty', '>=', now()->format('Y-m-d'));
                })->get()->pluck('mr_style_stl_id');
            return Style::query()->whereIn('stl_id', $poWiseStyleIds)->select('stl_id', 'stl_no')->orderBy('stl_id', 'desc')->get();
        } catch (\Exception $exception) {
            return \response([
                'success' => false,
                'message' => $exception->getMessage()
            ]);
        }

    }

    public function styleWiseColorInfo(Request $request, $id)
    {
        try {

            $mrOrderEntry = MrOrderEntry::query()->where('unit_id', $id);
            if ($request->filled('stl_id')) {
                $mrOrderEntry = $mrOrderEntry->where('mr_style_stl_id', (string)$request->stl_id);
            }
            if ($request->filled('from_date') && $request->filled('to_date')) {
                $mrOrderEntry = $mrOrderEntry->whereHas('purchaseOrder', function ($po) {
                    $po->whereBetween('po_ex_fty', [request('from_date'), request('to_date')]);
                });
            } else {
                $mrOrderEntry = $mrOrderEntry->whereHas('purchaseOrder', function ($po) {
                    $po->where('po_ex_fty', '>=', now()->format('Y-m-d'));
                });
            }

            return $mrOrderEntry->with('style:stl_id,stl_no', 'purchaseOrder:po_id,po_no,po_qty,clr_id,mr_order_entry_order_id', 'purchaseOrder.materialColor:clr_id,clr_name')
                ->select('order_id', 'order_code', 'mr_style_stl_id')
                ->get();

        } catch (\Exception $exception) {
            return \response([
                'success' => false,
                'message' => $exception->getMessage()
            ]);
        }
    }

    public function getFloorsByOprId(Request $request)
    {
        $floors = DB::table('hr_line as l')
                    ->select(DB::raw('DISTINCT(f.hr_floor_id)'), 'f.hr_floor_name')
                    ->join('hr_floor as f', 'f.hr_floor_id', 'l.hr_line_floor_id')
                    ->where('l.hr_line_unit_id', $request->unit_id)
                    ->where('l.opr_id', '<>', NULL)
                    ->Where('l.opr_id', '<>', '')
                    ->where('l.opr_id', 'LIKE', '%'.$request->opr_id.'%')
                    ->get();

        return response()->json($floors);
    }

    public function getAvailableLinesForTarget(Request $request)
    {
        $lineQuery = DB::table('hr_line as l')
                        ->select('l.hr_line_id', 'l.hr_line_name', 'f.hr_floor_name', 'f.hr_floor_id')
                        ->join('hr_floor as f', 'f.hr_floor_id', 'l.hr_line_floor_id')
                        ->where('l.hr_line_unit_id', $request->unit_id)
                        ->where('l.opr_id', '<>', NULL)
                        ->Where('l.opr_id', '<>', '');

        if ($request->has('floor_id') && ($request->floor_id != null || $request->floor_id != "")) {
            $lineQuery->where('l.hr_line_floor_id', $request->floor_id);
        }

        $lineResult = $lineQuery->where('l.opr_id', 'LIKE', '%'.$request->opr_id.'%')
                                ->orderBy('l.serial', 'asc')
                                ->get();

        // dd($lineResult);

        $existingLineTarget = DB::table('pt_sewing_daily_line_targets')
            ->where('hr_unit_id', $request->unit_id)
            ->when(!empty($request->shift_id), function ($q) use ($request) {
                $q->where('shift', $request->shift_id);
            });

        if ($request->has('floor_id') && ($request->floor_id != null || $request->floor_id != "")) {
            $existingLineTarget = $existingLineTarget->where('hr_floor_id', $request->floor_id);
        }

        if ($request->has('prod_date')) {
            $existingLineTarget = $existingLineTarget->where('production_date', $request->prod_date);
        }

        $existingLineTarget = $existingLineTarget->get();

        // dd($existingLineTarget);
        // $existingLineTarget = DailyLineTarget::transformCollectionWithCast($existingLineTarget->get())->groupBy('shift');

        // dd($existingLineTarget);

        $lineResult = $lineResult->map(function($result) use ($existingLineTarget) {
            $existingLineTarget = collect($existingLineTarget)
                                        ->where('hr_line_id', $result->hr_line_id)
                                        ->where('hr_floor_id', $result->hr_floor_id);
            $existingLineTargeInDayShift = collect($existingLineTarget)
                                        ->where('hr_line_id', $result->hr_line_id)
                                        ->where('hr_floor_id', $result->hr_floor_id)->where('shift', DailyLineTarget::SHIFT_DAY)->first();
            $existingLineTargeInNightShift = collect($existingLineTarget)
                                        ->where('hr_line_id', $result->hr_line_id)
                                        ->where('hr_floor_id', $result->hr_floor_id)->where('shift', DailyLineTarget::SHIFT_NIGHT)->first();
            // $shift = null;
            // if (!empty($existingLineTargeInDayShift)) {
            //     $shift = DailyLineTarget::SHIFT_DAY;
            // }
            // if (!empty($existingLineTargeInNightShift)) {
            //     $shift = DailyLineTarget::SHIFT_NIGHT;
            // }
            // dump($existingLineTargeInDayShift, $existingLineTargeInNightShift);
            
            $result->day_id = !is_null($existingLineTargeInDayShift) && !empty($existingLineTargeInDayShift->id) ? $existingLineTargeInDayShift->id : null;
            $result->night_id = !is_null($existingLineTargeInNightShift) && !empty($existingLineTargeInNightShift->id) ? $existingLineTargeInNightShift->id : null;

            $result->day_total_man_hrs = !is_null($existingLineTargeInDayShift) && !empty($existingLineTargeInDayShift->total_man_hrs) ? $existingLineTargeInDayShift->total_man_hrs : null;
            $result->night_total_man_hrs = !is_null($existingLineTargeInNightShift) && !empty($existingLineTargeInNightShift->total_man_hrs) ? $existingLineTargeInNightShift->total_man_hrs : null;
            
            $result->day_man_hrs = !is_null($existingLineTargeInDayShift) && !empty($existingLineTargeInDayShift->man_hrs) ? unserialize($existingLineTargeInDayShift->man_hrs) : [['hour' => 8, 'worker' => !is_null($existingLineTargeInDayShift) && !empty($existingLineTargeInDayShift->act_worker) ? $existingLineTargeInDayShift->act_worker : 0]];
            $result->night_man_hrs = !is_null($existingLineTargeInNightShift) && !empty($existingLineTargeInNightShift->man_hrs) ? unserialize($existingLineTargeInNightShift->man_hrs) : [['hour' => 8, 'worker' => !is_null($existingLineTargeInNightShift) && !empty($existingLineTargeInNightShift->act_worker) ? $existingLineTargeInNightShift->act_worker : 0]];

            $result->day_target_hour = !is_null($existingLineTargeInDayShift) && !empty($existingLineTargeInDayShift->hour) ? $existingLineTargeInDayShift->hour : null;
            $result->night_target_hour = !is_null($existingLineTargeInNightShift) && !empty($existingLineTargeInNightShift->hour) ? $existingLineTargeInNightShift->hour : null;

            $result->day_floor_quantity = !is_null($existingLineTargeInDayShift) && !empty($existingLineTargeInDayShift->target_qty) ? $existingLineTargeInDayShift->target_qty : null;
            $result->night_floor_quantity = !is_null($existingLineTargeInNightShift) && !empty($existingLineTargeInNightShift->target_qty) ? $existingLineTargeInNightShift->target_qty : null;

            $result->day_total_worker = !is_null($existingLineTargeInDayShift) && !empty($existingLineTargeInDayShift->number_worker) ? $existingLineTargeInDayShift->number_worker : 0;
            $result->night_total_worker = !is_null($existingLineTargeInNightShift) && !empty($existingLineTargeInNightShift->number_worker) ? $existingLineTargeInNightShift->number_worker : 0;

            $result->day_plan_target = !is_null($existingLineTargeInDayShift) && !empty($existingLineTargeInDayShift->plan_target) ? $existingLineTargeInDayShift->plan_target : null;
            $result->night_plan_target = !is_null($existingLineTargeInNightShift) && !empty($existingLineTargeInNightShift->plan_target) ? $existingLineTargeInNightShift->plan_target : null;

            $result->day_monthly_target = !is_null($existingLineTargeInDayShift) && !empty($existingLineTargeInDayShift->monthly_target) ? $existingLineTargeInDayShift->monthly_target : 0;
            $result->night_monthly_target = !is_null($existingLineTargeInNightShift) && !empty($existingLineTargeInNightShift->monthly_target) ? $existingLineTargeInNightShift->monthly_target : 0;

            $result->day_actual_hour = !is_null($existingLineTargeInDayShift) && !empty($existingLineTargeInDayShift->act_hour) ? $existingLineTargeInDayShift->act_hour : 0;
            $result->night_actual_hour = !is_null($existingLineTargeInNightShift) && !empty($existingLineTargeInNightShift->act_hour) ? $existingLineTargeInNightShift->act_hour : 0;

            $result->day_actual_worker = !is_null($existingLineTargeInDayShift) && !empty($existingLineTargeInDayShift->act_worker) ? $existingLineTargeInDayShift->act_worker : 0;
            $result->night_actual_worker = !is_null($existingLineTargeInNightShift) && !empty($existingLineTargeInNightShift->act_worker) ? $existingLineTargeInNightShift->act_worker : 0;

            // $result->shift = $shift;
            // dump($result);
            return $result;

            // return DailyLineTarget::transformDataWithCast($result);
        });
        // dd($lineResult);

        // $lineResultGrp = $lineResult->groupBy('shift')->map(function ($item) {
        //     return $item->keyBy("hr_line_id");
        // });
        // dd($lineResultGrp);

        // $lineResultGrp['day'];

        // $lineResult = DailyLineTarget::transformCollectionWithCast($lineResult);
        
        return response()->json($lineResult);
    }

    public function generateAvailableLinesForTarget(Request $request)
    {
        DB::beginTransaction();
        // dd($request->all());
        try {
            if (!$request->has('unit_id') || intval($request->unit_id) == 0) {
                throw new \Exception("Unit information required.");
            }

            if (!$request->has('prod_date')) {
                throw new \Exception("Production date required.");
            }

            if (!$request->has('opr_id')) {
                throw new \Exception("Operation information required.");
            }

            $lines_for_target = collect($request->lines_for_target)->filter(function($line) {
                // dd($line);
                // if (!isset($line["production_without_target"]) || (isset($line["production_without_target"]) && $line["production_without_target"] == false)) {
                //     return !is_null($line['target_hour']) && !is_null($line['floor_quantity']);
                // }

                // if (isset($line["production_without_target"]) && $line["production_without_target"] == true) {
                //     return !is_null($line['target_hour']);
                // }

                if (empty($line["production_without_target"])) {
                    return (
                        ($line['day_target_hour'] !== null && $line['day_floor_quantity'] !== null)
                        || 
                        ($line['night_target_hour'] !== null && $line['night_floor_quantity'] !== null)
                    );
                }

                if (!empty($line['production_without_target'])) {
                    !is_null($line['day_target_hour']) || !is_null($line['night_target_hour']);
                }
            });

            // dd($lines_for_target);

            if ($lines_for_target->count() == 0) {
                throw new \Exception("Please mention both target hour and plan target on at least one line.");
            }
            $getLineIds = array_column($lines_for_target->toArray(), 'hr_line_id');
            $getLineIds = array_merge($getLineIds, ["630", "631", "632", '633']);
            // dd($getLineIds);
            // line replace 461=24 - 632, 633, 451 = 11 - 630, 631
            // get line loading plan
            if($request->opr_id == Line::OPR_SEWING) {
                $getLinePlan = DB::table('line_loading_plan_edge as p')
                    ->select('p.allocated_qty', 'p.manpower', 'p.line', 'p.order_no', 'p.po_no',
                        'p.line_id',
                        // DB::raw("CASE
                        //         WHEN line_id = 632 THEN 461
                        //         WHEN line_id = 633 THEN 461
                        //         WHEN line_id = 630 THEN 451
                        //         WHEN line_id = 631 THEN 451
                        //         ELSE line_id END AS line_id")
                    )
                    ->where('p.unit_id', $request->unit_id)
                    ->whereIn('p.line_id', $getLineIds)
                    ->where('p.plan_month_year', Carbon::parse($request->prod_date)->format('Y-m'))
                    ->orderBy('p.line', 'asc')
                    ->get();

                $getLineTarget = DB::table('line_loading_plan_edge as p')
                    ->select(DB::raw("SUM(t.plan_target) as plan_target"),
                        'p.line_id',
                        // DB::raw("CASE
                        //         WHEN line_id = 632 THEN 461
                        //         WHEN line_id = 633 THEN 461
                        //         WHEN line_id = 630 THEN 451
                        //         WHEN line_id = 631 THEN 451
                        //         ELSE line_id END AS line_id")
                    )
                    ->leftJoin('line_loading_target_edge as t', 'p.id', 't.line_loading_id')
                    ->where('p.unit_id', $request->unit_id)
                    ->whereIn('p.line_id', $getLineIds)
                    ->where('t.plan_date', $request->prod_date)
                    ->orderBy('p.line', 'asc')
                    ->groupBy('p.line_id')
                    ->get()
                    ->keyBy('line_id');
                
                $lineWisePlan = collect($getLinePlan)->groupBy('line_id', true)->map(function($q, $lk)use($getLineTarget){
                    $p = (object)[];
                    $p->manpower = $q->where('manpower', '>', 0)->pluck('manpower')->first()??0;
                    $p->plan_target = $getLineTarget[$lk]->plan_target??0;
                    $p->allocated_qty = $q->sum('allocated_qty')??0;
                    return $p;
                });
            } else {
                $lineWisePlan = [];
            }
            // dd($lineWisePlan);
            
            $pt_ids = [];
            $lines_for_target->map(function($line) use ($request, $lineWisePlan, &$pt_ids) {
                // dd($line);
                
                $allocated_qty = $lineWisePlan[$line['hr_line_id']]->allocated_qty??0;
                $plan_target = $lineWisePlan[$line['hr_line_id']]->plan_target??0;
                $manpower = $lineWisePlan[$line['hr_line_id']]->manpower??0;
                $dailyLineTarget = DailyLineTarget::where('hr_unit_id', $request->unit_id)
                                    ->where('hr_floor_id', $line['hr_floor_id'])
                                    ->where('hr_line_id', $line['hr_line_id'])
                                    ->where('opr_id', $request['opr_id'])
                                    ->where('production_date', $request->prod_date);
                // dump($dailyLineTarget->get());
                // $totalManHrs = 0;
                $dayTotalManHrs = 0;
                $nightTotalManHrs = 0;
                
                // $totalManMinutes = collect($line['man_hrs'])->sum('calcResMin');
                $dayTotalManMinutes = collect($line['day_man_hrs'])->sum('calcResMin');
                $nightTotalManMinutes = collect($line['night_man_hrs'])->sum('calcResMin');

                // $totalManMinInHr = $totalManMinutes / 60;
                $dayTotalManMinInHr = $dayTotalManMinutes / 60;
                $nightTotalManMinInHr = $nightTotalManMinutes / 60;

                // $explodedHr = explode('.', $totalManMinInHr);
                // $onlyDecimal = $totalManMinInHr - intval($explodedHr[0]);
                $dayExplodedHr = explode('.', $dayTotalManMinInHr);
                $dayOnlyDecimal = $dayTotalManMinInHr - intval($dayExplodedHr[0]);
                $nightExplodedHr = explode('.', $nightTotalManMinInHr);
                $nightOnlyDecimal = $nightTotalManMinInHr - intval($nightExplodedHr[0]);
                
                // $minPart = intval(round($onlyDecimal * 60));
                // $totalManHrs = floatval($explodedHr[0] . '.' . $minPart);
                $dayMinPart = intval(round($dayOnlyDecimal * 60));
                $dayTotalManHrs = floatval($dayExplodedHr[0] . '.' . $dayMinPart);
                $nightMinPart = intval(round($nightOnlyDecimal * 60));
                $nightTotalManHrs = floatval($nightExplodedHr[0] . '.' . $nightMinPart);
                // dd($dayTotalManHrs, $nightTotalManHrs);
                
                if (!empty($line['day_target_hour'])) { // inserting day target
                    $dataValue = [
                        'hr_unit_id' => $request->unit_id,
                        'hr_floor_id' => $line['hr_floor_id'],
                        'hr_line_id' => $line['hr_line_id'],
                        'opr_id' => $request->opr_id,
                        'hour' => $line['day_target_hour']??0,
                        'act_hour' => $line['day_actual_hour'],
                        'act_worker' => $line['day_actual_worker'],
                        'line_Style_smv' => $line['line_Style_smv']??0,
                        'production_date' => $request->prod_date,
                        'target_qty' => $line['day_floor_quantity']??0,
                        // 'number_worker' => $manpower,
                        // 'plan_target' => $plan_target,
                        // 'allocated_qty' => $allocated_qty,
                        'monthly_target' => $line['day_monthly_target']??0,
                        'updated_by' => auth()->id(),
                        'shift' => 'day',
                    ];

                    if($request->opr_id != Line::OPR_SEWING) {
                        $dataValue['man_hrs'] = serialize($line['day_man_hrs']);
                        $dataValue['total_man_hrs'] = $dayTotalManHrs;
                    }

                    $lastInsertedId = null;
                    $dayDailyLineTarget = DailyLineTarget::where('hr_unit_id', $request->unit_id)
                                    ->where('hr_floor_id', $line['hr_floor_id'])
                                    ->where('hr_line_id', $line['hr_line_id'])
                                    ->where('opr_id', $request['opr_id'])
                                    ->where('production_date', $request->prod_date)
                                    ->where('shift', DailyLineTarget::SHIFT_DAY)->first();
                    
                    if ($dayDailyLineTarget) {
                        $dayDailyLineTarget->update($dataValue);
                        $lastInsertedId = $dayDailyLineTarget->id;
                        $pt_ids[] = $dayDailyLineTarget->id;
                    } else {
                        $dataValue['created_by'] = auth()->id();
                        $lineTarget = DailyLineTarget::create($dataValue);
                        $lastInsertedId = $lineTarget->id;
                        $pt_ids[] = $lineTarget->id;
                    }
                    if($lastInsertedId && isset($line['day_lines_style_for_target'])) {
                        if( $request->opr_id == 2 || $request->opr_id == 3 ) {
                            foreach($line['day_lines_style_for_target'] as $row) {

                            $checkTarget = DB::table('daily_line_style_targets')
                                    ->where('pt_sewing_id', $lastInsertedId)
                                    ->where('style_id', $row['style_id'])
                                    ->where('production_date', $request->prod_date)
                                    ->first();

                                if ($checkTarget) {
                                    DB::table('daily_line_style_targets')
                                        ->where('id', $checkTarget->id)
                                        ->update([
                                            'style_id' => $row['style_id'],
                                            'production_date' => $request->prod_date,
                                            'hr_unit_id' => $request->unit_id,
                                            'target_qty' => $row['lines_style_for_target'],
                                            'stl_no' => $row['stl_no'],
                                            'updated_by' => auth()->id(),
                                            'updated_at' => now(),
                                        ]);

                                    
                                } else {
                                    DB::table('daily_line_style_targets')->insert([
                                        'pt_sewing_id' => $lastInsertedId,
                                        'style_id' => $row['style_id'],
                                        'production_date' => $request->prod_date,
                                        'hr_unit_id' => $request->unit_id,
                                        'target_qty' => $row['lines_style_for_target'],
                                        'stl_no'     => $row['stl_no'],
                                        'created_by' => auth()->id(),
                                        'created_at' => now(),
                                        'updated_at' => now(),
                                        'updated_by' => auth()->id(),
                                    ]);
                                }
                            }
                        }
                    }
                }

                if (!empty($line['night_target_hour'])) { // inserting line target
                    $dataValue = [
                        'hr_unit_id' => $request->unit_id,
                        'hr_floor_id' => $line['hr_floor_id'],
                        'hr_line_id' => $line['hr_line_id'],
                        'opr_id' => $request->opr_id,
                        'hour' => $line['night_target_hour']??0,
                        'act_hour' => $line['night_actual_hour'],
                        'act_worker' => $line['night_actual_worker'],
                        'line_Style_smv' => $line['line_Style_smv']??0,
                        'production_date' => $request->prod_date,
                        'target_qty' => $line['night_floor_quantity']??0,
                        // 'number_worker' => $manpower,
                        // 'plan_target' => $plan_target,
                        // 'allocated_qty' => $allocated_qty,
                        'monthly_target' => $line['night_monthly_target']??0,
                        'updated_by' => auth()->id(),
                        'shift' => 'night',
                    ];

                    if($request->opr_id != Line::OPR_SEWING) {
                        $dataValue['man_hrs'] = serialize($line['night_man_hrs']);
                        $dataValue['total_man_hrs'] = $nightTotalManHrs;
                    }
                    // dd($dataValue);

                    $lastInsertedId = null;
                    $nightDailyLineTarget = DailyLineTarget::where('hr_unit_id', $request->unit_id)
                                    ->where('hr_floor_id', $line['hr_floor_id'])
                                    ->where('hr_line_id', $line['hr_line_id'])
                                    ->where('opr_id', $request['opr_id'])
                                    ->where('production_date', $request->prod_date)
                                    ->where('shift', DailyLineTarget::SHIFT_NIGHT)->first();
           
                    if ($nightDailyLineTarget) {
                        $nightDailyLineTarget->update($dataValue);
                        $lastInsertedId = $nightDailyLineTarget->id;
                        $pt_ids[] = $nightDailyLineTarget->id;
                    } else {
                        $dataValue['created_by'] = auth()->id();
                        $lineTarget = DailyLineTarget::create($dataValue);
                        $lastInsertedId = $lineTarget->id;
                        $pt_ids[] = $lineTarget->id;
                    }
                    if($lastInsertedId && isset($line['night_lines_style_for_target'])) {
                        if( $request->opr_id == 2 || $request->opr_id == 3 ) {
                            foreach($line['night_lines_style_for_target'] as $row) {
                                // dd();
                                
                            $checkTarget = DB::table('daily_line_style_targets')
                                    ->where('pt_sewing_id', $lastInsertedId)
                                    ->where('style_id', $row['style_id'])
                                    ->where('production_date', $request->prod_date)
                                    ->first();

                                if ($checkTarget) {
                                    DB::table('daily_line_style_targets')
                                        ->where('id', $checkTarget->id)
                                        ->update([
                                            'style_id' => $row['style_id'],
                                            'production_date' => $request->prod_date,
                                            'hr_unit_id' => $request->unit_id,
                                            'target_qty' => $row['lines_style_for_target'],
                                            'stl_no' => $row['stl_no'],
                                            'updated_by' => auth()->id(),
                                            'updated_at' => now(),
                                        ]);

                                    
                                } else {
                                    DB::table('daily_line_style_targets')->insert([
                                        'pt_sewing_id' => $lastInsertedId,
                                        'style_id' => $row['style_id'],
                                        'production_date' => $request->prod_date,
                                        'hr_unit_id' => $request->unit_id,
                                        'target_qty' => $row['lines_style_for_target'],
                                        'stl_no'     => $row['stl_no'],
                                        'created_by' => auth()->id(),
                                        'created_at' => now(),
                                        'updated_at' => now(),
                                        'updated_by' => auth()->id(),
                                    ]);
                                }
                            }
                        }
                    }
                }

                // $dataValue = [
                //     'hr_unit_id' => $request->unit_id,
                //     'hr_floor_id' => $line['hr_floor_id'],
                //     'hr_line_id' => $line['hr_line_id'],
                //     'opr_id' => $request->opr_id,
                //     'hour' => $line['target_hour']??0,
                //     'act_hour' => $line['actual_hour'],
                //     'act_worker' => $line['actual_worker'],
                //     'line_Style_smv' => $line['line_Style_smv']??0,
                //     'production_date' => $request->prod_date,
                //     'target_qty' => $line['floor_quantity']??0,
                //     // 'number_worker' => $manpower,
                //     // 'plan_target' => $plan_target,
                //     // 'allocated_qty' => $allocated_qty,
                //     'monthly_target' => $line['monthly_target']??0,
                //     'updated_by' => auth()->id(),
                // ];

                // if($request->opr_id != Line::OPR_SEWING) {
                //     $dataValue['man_hrs'] = serialize($line['man_hrs']);
                //     $dataValue['total_man_hrs'] = $totalManHrs;
                // }
                
                // if ((int)$line['hr_line_id'] == Line::PROTECTED_LINE_ID && !auth()->user()->hasAnyRole(['Super Admin', 'Developer'])) { // only developer can insert and update this roles
                //     if (isset($dataValue['total_man_hrs'])) unset($dataValue['total_man_hrs']);
                //     if (isset($dataValue['mo'])) unset($dataValue['mo']);
                //     if (isset($dataValue['helper'])) unset($dataValue['helper']);
                //     if (isset($dataValue['iron_man'])) unset($dataValue['iron_man']);
                // }
            });

            // insert wash target
            $dailyLineWashTarget = DailyLineTarget::where('hr_unit_id', $request->unit_id)
                                                    ->where('opr_id', 9)
                                                    ->where('production_date', $request->prod_date);

            if (!$dailyLineWashTarget->exists()) {
                // retrieve wash line
                $washLine = DB::table('hr_line')
                    ->select('hr_line_floor_id', 'hr_line_id')
                    ->where('hr_line_unit_id', $request->unit_id)
                    ->where('opr_id', 9)->first();

                if (!is_null($washLine)) {
                    $dailyLineTarget =  DailyLineTarget::create([
                        'hr_unit_id' => $request->unit_id,
                        'hr_floor_id' => $washLine->hr_line_floor_id,
                        'hr_line_id' => $washLine->hr_line_id,
                        'opr_id' => 9,
                        'hour' => 0,
                        'act_hour' => 0,
                        'act_worker' => 0,
                        'line_Style_smv' => 0,
                        'production_date' => $request->prod_date,
                        'target_qty' => 0,
                        'number_worker' => 0,
                        'plan_target' => 0,
                        'monthly_target' => 0,
                        'created_by' => auth()->id(),
                        'updated_by' => auth()->id(),
                    ]);
                }
            }

             // insert wash target
            $dailyLineWashTarget =DB::table('daily_line_style_targets')
                                ->where('hr_unit_id', $request->unit_id)
                                ->where('opr_id', 9)
                                ->where('production_date', $request->prod_date);



            $dailyProductions = DailyProduction::select('id')->whereIn('pt_daily_line_target_id', $pt_ids)->get();
            
            foreach($dailyProductions as $production) {
                $broadcastableData = $this->hourlyProductionService->getBroadcastableData($production['id']);

                event(new HourlyProductionUpdateEvent($broadcastableData));
            } 
            
            DB::commit();

            return response()->json([
                'type' => 'success',
                'message' => 'Line target generation successful!'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            
            return response()->json([
                'type' => 'error',
                'message' => $e->getMessage()
            ], 400);
        }        
    }
}
