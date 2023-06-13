<?php

namespace App\Http\Controllers\ProductionTracking;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProductionTracking\HourlyProductionOutputRequest;
use App\Models\Merch\Operation;
use App\Services\ProductionTracking\DailyProductionListService;
use Illuminate\Http\Request;
use App\Models\Merch\PoSizeQty;
use App\Models\ProductionTracking\HourlyProductionOutput;
use App\Models\ProductionTracking\Sewing\DailyLineTarget;
use App\Models\ProductionTracking\Sewing\DailyProduction;
use App\Services\ProductionTracking\HourlyProductionOutputService;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\DB;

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
        
            return view('production.hourly-production-report.index', compact('data'));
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
    public function create(Request $request)
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(HourlyProductionOutputRequest $request)
    {
        // dd($request->validated());
        try {
            $response = $this->hourlyProductionService->store($request->validated());
            return response()->json($response);
        } catch (\Exception $exception) {
            return response($exception->getMessage());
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
        try {
            $response = $this->hourlyProductionService->updateProductionQty($request, $id);
            return response()->json($response);
        } catch (\Exception $exception) {
            return response($exception->getMessage());
        }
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

    public function getHourlyProductionData(Request $request)
    {
        $data['type'] = 'error';
        try {
            $dailyLineTarget = DailyLineTarget::select('id', 'hr_line_id', 'hour', 'target_qty')
                        ->where('hr_floor_id', $request->floor_id)
                        ->where('production_date', $request->production_date)
                        ->get();
            $data['daily_target'] = $dailyLineTarget->keyBy('hr_line_id')->toArray();

            $dailyLineTargetId = $dailyLineTarget->pluck('id');

            $dailyProduction = DailyProduction::whereIn('pt_daily_line_target_id', $dailyLineTargetId)
                                                ->where('prod_unit_id', $request->unit_id)
                                                ->where('prod_date', $request->production_date)
                                                ->where('status', 'Out')
                                                ->get();
            $dailyProductionId = $dailyProduction->pluck('id');
            
            $implodedDailyProductionId = implode(',', $dailyProductionId->toArray());

            $hourlyProductionOutput = HourlyProductionOutput::whereIn('daily_production_id', $dailyProductionId)
                                                                ->get();

            $hourlyProductionOutput->groupBy('daily_production_id');
            
            $prodData = [];
            $getTargetLine = DB::table('pt_sewing_daily_line_targets')
                ->where('hr_floor_id', $request->floor_id)
                ->where('production_date', $request->production_date)
                ->get();
            $lineId = collect($getTargetLine)->pluck('hr_line_id');
            $prodData = DB::table('hourly_production_outputs as h')
                ->select('h.*', 'dp.prod_qty as daily_production_qty', 'dp.status', 'dp.pt_daily_line_target_id', DB::raw("$request->floor_id as hr_floor_id"))
                ->join('daily_productions as dp', 'h.daily_production_id', 'dp.id')
                ->whereIn('h.hr_line_id', $lineId)
                ->where('dp.prod_unit_id', $request->unit_id)
                ->where('h.production_date', $request->production_date)
                ->where('dp.status', 'Out')
                ->get();
            $prodData = collect($prodData)->groupBy('hr_line_id', true);
            // dd($prodData);
            /*$prodData = DailyLineTarget::select(DB::raw('`hourly_production_data`.*, `pt_sewing_daily_line_targets`.`hr_floor_id`'))
                            ->from(DB::raw('(
                                    SELECT `hourly_production_outputs`.`id`, `hourly_production_outputs`.`hr_line_id`, `hourly_production_outputs`.`daily_production_id`, `hourly_production_outputs`.`nth_hour`, `hourly_production_outputs`.`prod_qty`, `daily_productions`.`prod_qty` as `daily_prod_qty`, `daily_productions`.`status`, `daily_productions`.`pt_daily_line_target_id` 
                                    FROM `hourly_production_outputs` 
                                    JOIN `daily_productions` ON `daily_productions`.`id`=`hourly_production_outputs`.`daily_production_id`
                                    WHERE `hourly_production_outputs`.`daily_production_id` IN ('.$implodedDailyProductionId.')
                                    ) AS hourly_production_data'))
                            ->join('pt_sewing_daily_line_targets', 'pt_sewing_daily_line_targets.id', '=', 'hourly_production_data.pt_daily_line_target_id')
                            ->where('pt_sewing_daily_line_targets.hr_floor_id', $request->floor_id)
                            ->where('pt_sewing_daily_line_targets.production_date', $request->production_date)
                            ->get()->groupBy('hr_line_id', true);*/
            // dd($prodData);
            $largestNthHour = 0;
            foreach($data['daily_target'] as $target) { // largest hour based on target
                if (intval($target['hour']) > $largestNthHour) {
                    $largestNthHour = intval($target['hour']);
                }
            }

            $totalProd = [];
            // $line = [];
            $processedData = [];
            foreach ($prodData as $key => $prod) {
                // $line[] = $key;
                $totalProd[$key] = 0;
                $processedData[$key] = [];
                foreach($prod as $hk => $hourly) {
                    if ($hourly->nth_hour > $largestNthHour) {
                        $largestNthHour = $hourly->nth_hour; // largest based on input
                    }
                    $totalProd[$key] += $hourly->prod_qty;
                    $processedData[$key][$hourly->nth_hour-1] = $hourly;
                }
            }

            $data['lines'] = collect(line_by_id())->pluck('hr_line_name', 'hr_line_id');

            $data['value'] = $processedData;
            $data['largest_nth_hour'] = intval($largestNthHour);
            $data['total_prod'] = $totalProd;
            $data['type'] = 'success';
        } catch (\Throwable $e) {
            $data['message'] = $e->getMessage();
        }

        return response()->json($data);
    }
}
