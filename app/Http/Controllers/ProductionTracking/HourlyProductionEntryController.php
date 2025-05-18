<?php

namespace App\Http\Controllers\ProductionTracking;

use Exception;
use Carbon\Carbon;
use App\Models\Hr\Line;
use Illuminate\Http\Request;
use App\Models\Merch\Operation;
use App\Models\Merch\PoSizeQty;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Response;
use App\Events\HourlyProductionUpdateEvent;
use App\Exceptions\UserDisplayableException;
use App\Models\ProductionTracking\ProductionOutputAction;
use App\Models\ProductionTracking\Sewing\DailyLineTarget;
use App\Models\ProductionTracking\Sewing\DailyProduction;
use App\Services\ProductionTracking\DailyProductionListService;
use App\Services\ProductionTracking\HourlyProductionOutputService;

class HourlyProductionEntryController extends Controller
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
            'units' => collect(unit_by_id())->whereNotIn('hr_unit_id', [4,5,9,16])->sortByDesc('hr_unit_name')->values(),
            // 'operation_types' => Operation::query()->select('opr_id', 'opr_name')->whereIn('opr_id', [1,2,3,9])->orderBy('opr_id', 'asc')->get(),
            // 'status' => ['in'=>'In', 'out'=>'Out'],
            'current_date' => now()->format('Y-m-d'),
            'floors' => collect(floor_by_id())->pluck('hr_floor_name', 'hr_floor_id'),
            'save_flag' => $saveFlag,
            'nth_hour' => (int)Carbon::now()->subHours(7)->format('H')
        ];
        if($saveFlag == 1){
            $data['operation_types'] = Operation::query()->select('opr_id', 'opr_name')->whereIn('opr_id', [2])->orderBy('opr_id', 'asc')->get();
            $data['status'] = ['out'=>'Out'];
        }else{
            $data['operation_types'] = Operation::query()->select('opr_id', 'opr_name')->whereIn('opr_id', [2])->orderBy('opr_id', 'asc')->get();
            $data['status'] = ['in'=>'In'];
        }
        //return view('production_tracking.daily-production.index', compact('data'));
        return view('production.hourly-production.index', compact('data'));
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

        $targets = DB::table("pt_sewing_daily_line_targets")
                        ->where(['hr_unit_id'=>$request->unit_id, 'production_date'=>$request->production_date]);
                        // ->whereNotIn('hr_line_id', [
                        //     // 480
                        //     // 471
                        // ]);
        
        if (request()->floors && count(request()->floors) > 0 && !in_array('all', request()->floors)) {
            $targets = $targets->whereIn('hr_floor_id', request()->floors);
        }

        $targets = $targets->where('opr_id', $request->opr_id)->get();

        // dd($targets, $targets->pluck('hr_line_id'));

        $lines = $targets->pluck('hr_line_id')->filter(function($line) {
            return !in_array($line, [
                480
                // 471
            ]);
        })->toArray();

        $productions = DB::table("hourly_production_outputs")
                            ->where('nth_hour', $request->hour)
                            ->where('production_date', $request->production_date)
                            ->where('daily_production_id', 0)
                            ->whereIn('hr_line_id', $lines)
                            ->get()
                            ->keyBy('hr_line_id')
                            ->toArray();

        $floors = floor_by_id();
        $lines = line_by_id();
        $data = [];
        // dd($lines);
        $targets = $targets->map(function($target) use ($floors, $lines, $productions, $request, &$data) {
            $target->floor_name = $floors[$target->hr_floor_id]['hr_floor_name'];
            $target->line_name = $lines[$target->hr_line_id]['hr_line_name'];
            $target->serial = (int)$lines[$target->hr_line_id]['serial'];
            $target->hour_input = isset($productions[$target->hr_line_id]) 
                                    ? $productions[$target->hr_line_id]
                                    : [
                                        'id' => null,
                                        'production_date' => $request->production_date,
                                        'hr_line_id' => $target->hr_line_id,
                                        // 'hr_line_name' => $lines[$target->hr_line_id]['hr_line_name'],
                                        'daily_production_id' => 0,
                                        'nth_hour' => $request->hour,
                                        'prod_qty' => 0
                                    ];

            $data[$target->serial] = $target;
            
            return $target;
        })->sortBy('serial')->groupBy('hr_floor_id');

        // $targets = collect($data)->groupBy('hr_floor_id', true);

        return response()->json($targets->toArray(), 200);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        DB::beginTransaction();
        $data = [];
        try {
            collect($request['data'])->map(function ($d) use ($request, &$data) {
                collect($d)->map(function($x) use ($request, &$data) {
                    $data[] = [
                        'production_date' => $x['hour_input']['production_date'],
                        'hr_floor_id' => $x['hr_floor_id'],
                        'hr_line_id' => $x['hour_input']['hr_line_id'],
                        'production_hrs' => $x['hour'],
                        'target_qty' => $x['target_qty'],
                        'daily_production_id' => $x['hour_input']['daily_production_id'],
                        'nth_hour' => $x['hour_input']['nth_hour'],
                        'prod_qty' => $x['hour_input']['prod_qty'],
                        'daily_total' => 0
                    ];

                    if ($x['hour_input']['id'] == null && (int)$x['hour_input']['prod_qty'] > 0) {
                        $inserted = DB::table('hourly_production_outputs')->insert([
                            'production_date' => $x['hour_input']['production_date'],
                            'hr_line_id' => $x['hour_input']['hr_line_id'],
                            'daily_production_id' => $x['hour_input']['daily_production_id'],
                            'nth_hour' => $x['hour_input']['nth_hour'],
                            'prod_qty' => $x['hour_input']['prod_qty'],
                            'created_at' => Carbon::now(),
                            'created_by' => auth()->user()->id
                        ]);

                    }
    
                    if (!is_null($x['hour_input']['id'])) {
                        DB::table('hourly_production_outputs')->where('id', $x['hour_input']['id'])->update([
                            'production_date' => $x['hour_input']['production_date'],
                            'hr_line_id' => $x['hour_input']['hr_line_id'],
                            'daily_production_id' => $x['hour_input']['daily_production_id'],
                            'nth_hour' => $x['hour_input']['nth_hour'],
                            'prod_qty' => $x['hour_input']['prod_qty'],
                            'updated_at' => Carbon::now(),
                            'updated_by' => auth()->user()->id
                        ]);
                    }
                });
            });
    
            DB::commit();

            foreach ($data as $d) {
                event(new HourlyProductionUpdateEvent($d));
            }

            return response()->json(['message' => 'Data has been saved successuflly!'], 200);
        } catch (Exception $exception) {
            DB::rollBack();

            return response()->json(['message' => $exception->getMessage()], 400);
        }
    }
}
