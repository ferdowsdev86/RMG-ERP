<?php

namespace App\Http\Controllers\ProductionTracking;

use App\Models\Hr\Line;
use App\Models\Hr\Unit;
use App\Models\Hr\Floor;
use Illuminate\Http\Request;
use App\Models\Merch\Operation;
use App\Models\Merch\PoSizeQty;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use App\Events\HourlyProductionUpdateEvent;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Events\HourlyProductionUpdateSpecificHourEvent;
use App\Models\ProductionTracking\HourlyProductionOutput;
use App\Models\ProductionTracking\Sewing\DailyLineTarget;
use App\Models\ProductionTracking\Sewing\DailyProduction;
use App\Services\ProductionTracking\DailyProductionListService;
use App\Services\ProductionTracking\HourlyProductionOutputService;
use App\Http\Requests\ProductionTracking\HourlyProductionOutputRequest;

class HourlyProductionController extends Controller
{
    public $hourlyProductionService;
    public $dailyProductionService;

    public function __construct(HourlyProductionOutputService $hourlyProductionOutputService, DailyProductionListService $dailyProductionService)
    {
        $this->hourlyProductionService = $hourlyProductionOutputService;
        $this->dailyProductionService = $dailyProductionService;
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response|\Illuminate\View\View|\Illuminate\Contracts\View\Factory
     */
    public function index()
    {
        try {
            $data = [
                'units' => collect(unit_by_id())->whereIn('hr_unit_id', auth()->user()->unit_permissions())->whereIn('hr_unit_id', [1,2,3,8])->sortByDesc('hr_unit_name')->values(),
                'operation_types' => Operation::query()->select('opr_id', 'opr_name')->get(),
                'status' => ['in'=>'In', 'out'=>'Out'],
                'current_date' => now()->format('Y-m-d'),
                // 'floors' => collect(floor_by_id())->pluck('hr_floor_name', 'hr_floor_id')
            ];
        
            return view('production.hourly-production-output.index', compact('data'));
        } catch (\Exception $e) {
            $data['type'] = 'error';
            
            $data['message'] = "Something went wrong. Ref: " . error_logger($e);

            return response()->json($data, 400);
        }
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(HourlyProductionOutputRequest $request)
    {
        $statusCode = 200;
        try {
            $response = $this->hourlyProductionService->store($request->validated());
            if (isset($response['type']) && $response['type'] == 'error') {
                $statusCode = 400;
            }
            
            if (isset($response['status_code']) && $response['status_code'] == 422) {
                return response()->json($response, 422);
            }

            $id = $response['data']['hourly_data']->id;
            $broadcastableData = $this->hourlyProductionService->getBoradcastableDataWithSpecificHour($id);
            event(new HourlyProductionUpdateSpecificHourEvent($broadcastableData));

            return response()->json($response, $statusCode);
        } catch (\Exception $exception) {
            
            return response([
                "type" => "error",
                "message" => "Something went wrong while running update operation. Please try later. Thank you."
            ], 500);
        }
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(HourlyProductionOutputRequest $request, $id)
    {
        $statusCode = 200;
        try {
            $response = $this->hourlyProductionService->updateProductionQty($request, $id);
            
            $broadcastableData = $this->hourlyProductionService->getBoradcastableDataWithSpecificHour($id);
            event(new HourlyProductionUpdateSpecificHourEvent($broadcastableData));
            
            if (isset($response['type']) && $response['type'] == 'error') {
                $statusCode = 400;
            }

            return response()->json($response, $statusCode);
        } catch (\Exception $exception) {

            return response([
                "type" => "error",
                "message" => "Something went wrong while running update operation. Please try later. Thank you."
            ], 500);
        }
    }

    public function showByDailyProductionId(Request $request)
    {
        if (!$request->has('daily_production_id')) {
            throw new \Exception('Request has missing of daily production id');
        }
        $data['type'] = 'success';
        
        DB::beginTransaction();
        
        try {
            $dailyProductionId = intval($request->daily_production_id);
            if (is_null($request->daily_production_id)) { // as there is no production service create them first
                $dailyProduction = $this->hourlyProductionService->createDailyProductionRow($request->daily_production);
                $dailyProductionId = $dailyProduction->id;
                // delete daily target 
                DB::table('daily_production_target')->where('production_id', $dailyProductionId)->delete();
                // insert daily target
                if(isset($request->daily_production['line_loading_plan_target'])){
                    foreach($request->daily_production['line_loading_plan_target'] as $key3 => $val3) 
                    {
                        DB::table('daily_production_target')
                            ->insert([
                                'production_id'=> $dailyProductionId,
                                'target_id' => $val3['target_id'],
                                'created_by' => auth()->user()->id
                            ]);
                    } 
                }
            }

            $hourlyProductionOutput = HourlyProductionOutput::where('daily_production_id', $dailyProductionId)->get();

            $dailyProduction = DailyProduction::find($dailyProductionId);
            $target = $dailyProduction->dailyLineTarget->toArray();
            $value['hourly_outputs'] = $hourlyProductionOutput;
            $value['target'] = $target; 

            $data['type'] = 'success';
            $data['value'] = $value;
            $data['data'] = [
                'daily_production_id' => $dailyProductionId,
                'daily_production' => $dailyProduction
            ];

            DB::commit();
            
            return response()->json($data);
        } catch (\Exception $e) {
            DB::rollback();
            $data['type'] = 'error';
            $data['message'] = $e->getMessage();
            return response()->json($data);
        }
    }

    public function getDateNFloorWiseLines(Request $request)
    {
        try {
            $operation = [2, 3];
            
            $lines = Line::select('hr_line.hr_line_id', 'hr_line.hr_line_name')
                        ->join('pt_sewing_daily_line_targets', 'pt_sewing_daily_line_targets.hr_line_id', 'hr_line.hr_line_id')
                        ->where('pt_sewing_daily_line_targets.hr_unit_id', $request->unit_id)
                        ->where('pt_sewing_daily_line_targets.hr_floor_id', $request->floor_id)
                        ->where('pt_sewing_daily_line_targets.production_date', $request->production_date)
                        ->distinct()
                        ->orderBy('hr_line.serial', 'asc')
                        ->get();
            $queries = DB::getQueryLog();
            
            return response()->json($lines);

        } catch (\Exception $exception) {
            return response($exception->getMessage());
        }
    }

    function getLineTargets(Request $request)
    {
        // return $request->all();
        $data['type'] = 'success';
        try {
            $data['summery'] = [];
            $data['summery']['date'] = $request->production_date;
            $data['summery']['total_qty'] = 0;
            $data['summery']['unit'] = Unit::find($request->unit_id)->hr_unit_short_name;
            $data['summery']['line'] = Line::find($request->line_id)->hr_line_name;

            $dailyProductions = DB::table("daily_productions")
                ->select(DB::raw("daily_productions.id as daily_production_id, hr_unit.hr_unit_short_name as unit_name, hr_floor.hr_floor_name as floor_name, mr_style.stl_no, mr_order_entry.order_code, mr_purchase_order.po_no, mr_purchase_order.po_qty, mr_material_color.clr_name, mr_material_color.clr_addt_name as add_clr, daily_productions.prod_qty, pt_sewing_daily_line_targets.target_qty"))
                    ->join("pt_sewing_daily_line_targets", "pt_sewing_daily_line_targets.id", "daily_productions.pt_daily_line_target_id")
                    ->join("hr_unit", "hr_unit.hr_unit_id", "pt_sewing_daily_line_targets.hr_unit_id")
                    ->join("hr_floor", "hr_floor.hr_floor_id", "pt_sewing_daily_line_targets.hr_floor_id")
                    ->join("hr_line", "hr_line.hr_line_id", "pt_sewing_daily_line_targets.hr_line_id")
                    ->join("mr_style", "mr_style.stl_id", "daily_productions.stl_id")
                    ->join("mr_order_entry", "mr_order_entry.order_id", "daily_productions.order_id")
                    ->join("mr_purchase_order", "mr_purchase_order.po_id", "daily_productions.po_id")
                    ->join("mr_material_color", "mr_material_color.clr_id", "daily_productions.clr_id")
                ->where("daily_productions.prod_date", $request->production_date)
                ->where("daily_productions.prod_unit_id", $request->unit_id)
                ->where("daily_productions.status", 'Out')
                ->where("pt_sewing_daily_line_targets.hr_unit_id", $request->unit_id)
                ->where("pt_sewing_daily_line_targets.hr_floor_id", $request->floor_id)
                ->where("pt_sewing_daily_line_targets.hr_line_id", $request->line_id)->get();
        
            foreach ($dailyProductions as $dailyProduction) {
                $data['summery']['total_qty'] += intval($dailyProduction->prod_qty);
            }
            $data['summery']['target_qty'] = array_values($dailyProductions->toArray())[0]->target_qty??0;
            $data['data'] = $dailyProductions;

            return response()->json($data);
        } catch (\Exception $exception) {
            return response($exception->getMessage());
        }
    }

    public function increment(Request $request)
    {
        $statusCode = 200;
        try {
            $response = $this->hourlyProductionService->increment($request->all());
            if (isset($response['type']) && $response['type'] == 'error') {
                $statusCode = 400;
            }

            $broadcastableData = $this->hourlyProductionService->getBroadcastableData($request->daily_production_id);

            event(new HourlyProductionUpdateEvent($broadcastableData));
            
            return response()->json($response, $statusCode);
        } catch (\Exception $exception) {

            return response([
                "type" => "error",
                "message" => "Something went wrong while running update operation. Please try later. Thank you."
            ], 500);
        }
    }

    public function decrement(Request $request)
    {
        $statusCode = 200;
        try {
            $response = $this->hourlyProductionService->decrement($request->all());
            if (isset($response['type']) && $response['type'] == 'error') {
                $statusCode = 400;
            }

            $broadcastableData = $this->hourlyProductionService->getBroadcastableData($request->daily_production_id);

            event(new HourlyProductionUpdateEvent($broadcastableData));

            return response()->json($response, $statusCode);
        } catch (\Exception $exception) {

            return response([
                "type" => "error",
                "message" => "Something went wrong while running update operation. Please try later. Thank you."
            ], 500);
        }
    }

    public function defect(Request $request)
    {
        $statusCode = 200;
        try {
            $response = $this->hourlyProductionService->defect($request->all());
            if (isset($response['type']) && $response['type'] == 'error') {
                $statusCode = 400;
            }
            
            return response()->json($response, $statusCode);
        } catch (\Exception $exception) {

            return response([
                "type" => "error",
                "message" => "Something went wrong while running update operation. Please try later. Thank you."
            ], 500);
        }
    }
}
