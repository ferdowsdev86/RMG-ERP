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
use Illuminate\Http\Resources\Json\JsonResource;
use App\Events\HourlyProductionUpdateSpecificHourEvent;
use App\Models\ProductionTracking\ProductionOutputAction;
use App\Models\ProductionTracking\Sewing\DailyLineTarget;
use App\Models\ProductionTracking\Sewing\DailyProduction;
use App\Services\ProductionTracking\DailyProductionListService;
use App\Services\ProductionTracking\HourlyProductionOutputService;

class StyleWiseFinishHourlyProductionController extends Controller
{
    public $productionService;

    public $hourlyProductionService;

    public function __construct(HourlyProductionOutputService $hourlyProductionOutputService, DailyProductionListService $productionService)
    {
        $this->hourlyProductionService = $hourlyProductionOutputService;
        $this->productionService = $productionService;
    }

    private function _getUnitWiseFloorsNLines($oprId)
    {
        $floorNLines = DB::table("hr_floor as f")
            ->select("l.hr_line_unit_id", "f.hr_floor_name", "f.hr_floor_id", "l.hr_line_id", "l.hr_line_name", "l.serial")
            ->leftJoin("hr_line as l", "l.hr_line_floor_id", "f.hr_floor_id")
            ->whereIn("l.opr_id", [$oprId])
            ->whereIn("l.hr_line_unit_id", [1,2,3])->get();

        return $floorNLines
            ->groupBy('hr_line_unit_id')
            ->map(function ($unitScope) {
                // Extract unique floors
                $floors = $unitScope
                    ->unique('hr_floor_id')
                    ->map(fn($item) => [
                        'value' => $item->hr_floor_id,
                        'label' => $item->hr_floor_name
                    ])
                    ->values()->toArray();

                // Extract lines sorted by serial
                $lines = $unitScope
                    ->sortBy('serial')
                    ->map(fn($item) => [
                        'value' => $item->hr_line_id,
                        'label' => $item->hr_line_name
                    ])
                    ->values()->toArray();

                return [
                    'floors' => $floors,
                    'lines' => $lines,
                ];
            });
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response|\Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function index()
    {
        // $floorNLinesByUnit = $this->_getUnitWiseFloorsNLines();

        // dd($this->_getUnitWiseFloorsNLines());
        $data = [
            'units' => collect(unit_by_id())->whereIn('hr_unit_id', [1,2,3])->sortByDesc('hr_unit_name')->values(),
            'current_date' => now()->format('Y-m-d'),
            'floors' => collect(floor_by_id())->pluck('hr_floor_name', 'hr_floor_id'),
            'nth_hour' => (int)Carbon::now()->subHours(7)->format('H'),
            'floors_n_lines' => [
                '2' => $this->_getUnitWiseFloorsNLines(2),
                '3' => $this->_getUnitWiseFloorsNLines(3)
            ],
        ];

        return view('production.hourly-production.style-wise', compact('data'));
    }

    public function completeProduction(Request $request)
    {
        DB::beginTransaction();
        try {
            $date = $request->date;
            $poId = $request->po_id;

            $targetId = DB::table('pt_sewing_daily_line_targets')
                        ->where('hr_unit_id', $request->params['unit'])
                        ->where('hr_floor_id', $request->params['po_data']['hr_line_floor_id'])
                        ->where('hr_line_id', $request->params['po_data']['hr_line_id'])
                        ->where('production_date', $request->params['date'])
                        ->where('opr_id', LINE::OPR_FINISHING)
                        ->value('id');
            if (is_null($targetId)) {
                throw new UserDisplayableException("Your are unable to complete the production of po " . $request->params['po_data']['e_po_no'] . " as the system don't have any production on Line: " . $request->params['po_data']['hr_line_name'] . " for " . $request->params['date']);
            }

            // Get the daily production ID for each line_id
            $dailyProdId = DB::table('daily_productions')
                ->where('pt_daily_line_target_id', $targetId)
                ->where('prod_date', $request->params['date'])
                ->where('po_id', $request->params['po_data']['po_id'])
                ->where('mr_operation_type_id', LINE::OPR_FINISHING)
                ->where('status', 'Out')
                // ->where('hr_line_id', $request->line_id)  // Now using hr_line_id to fetch the correct record
                ->value('id');
            // dd($dailyProdId);

            if (is_null($dailyProdId)) {
                throw new UserDisplayableException("Your are unable to complete the production of po " . $request->params['po_data']['e_po_no'] . " as the system don't have any production on Line: " . $request->params['po_data']['hr_line_name'] . " for " . $request->params['date']);
            }

            $status = DB::table('wpi_lock_logs')->insert([
                'daily_production_id' => $dailyProdId,
                'created_status' => 1,
                'created_by' => auth()->user()->id,
                'created_at' => Carbon::now()
            ]);

            if ($status) {
                DB::table('daily_productions')->where('id', $dailyProdId)->update(['out_status' => 1]);
            }

            DB::commit();

            return response()->json([
                'status' => 'success',
                'message' => 'PO closing successful!' 
            ], 200);

        } catch (Exception $exception) {
            DB::rollBack();

            return response()->json([
                'status' => 'error',
                'message' => $exception->getMessage(),
            ], 400);
        }
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request)
    {
        // dd($request->all());
        $data['type'] = 'success';

        $turnOfSize = false;

        $targets = DB::table("pt_sewing_daily_line_targets")
                        ->where(['hr_unit_id'=>$request->unit_id, 'production_date'=>$request->production_date])
                        ->whereNotIn('hr_line_id', [
                            480
                            // 471
                        ]);
        
        if (request()->floors && count(request()->floors) > 0 && !in_array('all', request()->floors)) {
            $targets = $targets->whereIn('hr_floor_id', request()->floors);
        }

        $targets = $targets->where('opr_id', 3)->get();

        $lines = $targets->pluck('hr_line_id')->filter(function($line) {
            return !in_array($line, [
                480
                // 471
            ]);
        })->toArray();

        $productions = DB::table("daily_productions as dp")
            ->select(
                "h.hr_line_id",
                "h.hr_line_name",
                "h.hr_line_floor_id",
                "dp.prod_unit_id",
                "dp.id",
                "dp.order_id",
                "dp.stl_id",
                "dp.clr_id",
                "dp.po_id",
                "dp.clr_qty",
                "dp.prod_qty",
                "dp.status",
                "dp.prod_date",
                "dp.e_stl_no",
                "dp.e_order_code",
                "dp.e_po_no",
                "dp.out_status",
                DB::raw("CONCAT_WS('-', h.hr_line_id, dp.stl_id) as ls_key")
                // "hpo.nth_hour",
                // "hpo.prod_qty"
                )
            // ->leftJoin("hourly_production_outputs as hpo", "hpo.daily_production_id", "dp.id")
            ->leftJoin("pt_sewing_daily_line_targets as pt", "pt.id", "dp.pt_daily_line_target_id")
            ->leftJoin("hr_line as h", "h.hr_line_id", "pt.hr_line_id")
            ->where("dp.prod_unit_id", $request->unit_id)
            ->where("dp.mr_operation_type_id", $request->opr_id)
            ->where('dp.prod_date', '<=', $request->production_date)
            ->whereNotIn('h.hr_line_id', [641, 642, 643])
            ->when($request->has('floors') && is_array($request->floors) && (count($request->floors) > 0), function ($q) use ($request) {
                $q->whereIn("pt.hr_floor_id", $request->floors);
            })
            // ->whereIn("pt.hr_floor_id", $request->floors)
            ->where('dp.out_status', 0)
            // ->where('dp.stl_id', 4257)
            // ->where('pt.hr_line_id', 393)
            ->orderBy('id', 'desc')
            // ->limit(5000)
            ->get();

        $currentDateProductions = $productions->where("prod_date", $request->production_date)->where("status", "Out");



        $currentProductionByLp = $currentDateProductions->groupBy('ls_key');


        // dd($productions, $currentDateProductions, $currentProductionByLp);

        $inProductions = $productions->where("status", "In")->groupBy('ls_key')->map(function($lpScope) {
            $totalIn = $lpScope->sum('prod_qty');
            if ($totalIn > 0) {
                return [
                    'prod_qty' => $lpScope->sum('prod_qty'),
                    'hr_line_id' => $lpScope->first()->hr_line_id,
                    'hr_line_name' => $lpScope->first()->hr_line_name,
                    'po_id' => $lpScope->first()->po_id,
                    'po_no' => $lpScope->first()->e_po_no,
                ];
            }
        })->filter();

        $outProductions = $productions->where("status", "Out")->groupBy('ls_key')->map(function($lpScope) {
            return [
                'prod_qty' => $lpScope->sum('prod_qty'),
                'hr_line_id' => $lpScope->first()->hr_line_id,
                'hr_line_name' => $lpScope->first()->hr_line_name,
                'po_id' => $lpScope->first()->po_id,
                'po_no' => $lpScope->first()->e_po_no,
            ];
        });

        $floors = floor_by_id();
        $lines = line_by_id();
        $styles = style_by_id();
        $orders = order_by_id();
        $pos = po_by_id();
        $clrs = material_color_by_id();
        $productions = $productions->groupBy(['hr_line_floor_id', 'hr_line_id', 'stl_id'])->map(function ($floorScope, $floorId) use ($floors, $lines, $inProductions, $outProductions, $currentProductionByLp, $styles, $orders, $pos, $clrs) {
            return [
                'name' => $floors[$floorId]['hr_floor_name'] ?? '',
                'values' => $floorScope->map(function ($lineScope, $lineId) use ($lines, $inProductions, $outProductions, $currentProductionByLp, $styles, $orders, $pos, $clrs) {
                    return [
                        'name' => $lines[$lineId]['hr_line_name'] ?? '',
                        'values' => $lineScope->map(function ($stlScope) use ($inProductions, $outProductions, $currentProductionByLp, $styles, $orders, $pos, $clrs, $lineId) {
                            $firstStl = $stlScope->first();
                            // var_dump($lineId.'-'.$firstStl->stl_id);
                            // $firstPo = $poScope->first();
                            // dd($lineId.'-'.$firstPo->po_id, $inProductions);
                            // CHECKING PO IS IN UNDER IN PRODUCTION
                            if (isset($inProductions[$lineId.'-'.$firstStl->stl_id])) {
                            //     // dd($inProductions[$lineId.'-'.$firstPo->po_id]);
                                $firstStl->e_stl_no = $styles[$firstStl->stl_id]->stl_no ?? $firstStl->e_stl_no;
                                $firstStl->e_order_code = $orders[$firstStl->order_id]->stl_no ?? $firstStl->e_order_code;
                                $firstStl->e_po_no = $pos[$firstStl->po_id]->po_no ?? $firstStl->e_po_no;
                                $firstStl->e_clr_name = $clrs[$firstStl->clr_id]->clr_name ?? $firstStl->e_clr_name;
                                $firstStl->search_string = $firstStl->e_stl_no . '|' . $firstStl->e_order_code . '|' . $firstStl->e_po_no;
                                $totalIn = $inProductions[$lineId.'-'.$firstStl->stl_id]['prod_qty'] ?? 0;
                                $totalOut = $outProductions[$lineId.'-'.$firstStl->stl_id]['prod_qty'] ?? 0;

                                return [
                                    'background_color' => 'inherit',
                                    'hour_modal_loading' => false,
                                    'values' => $stlScope->first(),
                                    'total_in' => $totalIn,
                                    'total_out' => $totalOut,
                                    'wip' => ($totalIn - $totalOut),
                                    'production' => isset($currentProductionByLp[$lineId.'-'.$firstStl->stl_id]) ? $currentProductionByLp[$lineId.'-'.$firstStl->stl_id]->sum('prod_qty') : 0,
                                ];
                            }
                        })->filter()->values(),
                    ];
                })->filter()->values(),
            ];
        })->values();

        // dd($productions->toArray());

        return response()->json($productions->toArray(), 200);
    }

    public function getHroulyProductions(Request $request)
    {
        if (!$request->has('style_data')) {
            throw new UserDisplayableException("Style information required!");
        }
        if (!$request->has('unit')) {
            throw new UserDisplayableException("Production Unit required!");
        }
        if (!$request->has('date')) {
            throw new UserDisplayableException("Production date required!");
        }
        if (!$request->has('opr_id')) {
            throw new UserDisplayableException("Operation required!");
        }

        $styleData = json_decode($request->style_data, true);

        $records = DB::table('daily_productions as dp')
            ->leftJoin("hourly_production_outputs as h", "h.daily_production_id", "dp.id")
            ->select(
                "dp.id as daily_prod_id",
                "dp.prod_qty",
                "h.id as hourly_prod_id",
                "h.nth_hour",
                "h.prod_qty as h_prod_qty"
            )
            ->where("dp.stl_id", $styleData['stl_id'])
            ->where("dp.mr_operation_type_id", $request->opr_id)
            ->where("dp.status", "Out")
            ->where("dp.prod_unit_id", $request->unit)
            ->where("dp.prod_date", $request->date)
            ->where("h.hr_line_id", $styleData['hr_line_id'])
            ->get();

        if ($records->isEmpty()) {
            return new JsonResource([
                'daily_prod_id' => null,
                'daily_prod_qty' => 0,
                'hourly_prod_data' => collect(range(1, 14))->map(function ($hour) {
                    return [
                        'nth_hour' => $hour,
                        'prod_qty' => 0,
                        'hourly_prod_id' => null,
                    ];
                })->toArray(),
            ]);
        }

        // Sum total daily production qty across all matching entries
        $totalDailyQty = $records->groupBy('daily_prod_id')->sum(function ($group) {
            return $group->first()->prod_qty;
        });

        // Group all hourly entries by nth_hour and sum their quantities
        $hourlySums = [];
        foreach (range(1, 14) as $i) {
            $hourlySums[$i] = [
                'nth_hour' => $i,
                'prod_qty' => 0,
                'hourly_prod_id' => null,
            ];
        }

        foreach ($records as $rec) {
            if ($rec->nth_hour !== null) {
                $hour = (int)$rec->nth_hour;
                $hourlySums[$hour]['prod_qty'] += (int)$rec->h_prod_qty;

                // Use the first non-null hourly_prod_id just for reference (optional)
                if ($hourlySums[$hour]['hourly_prod_id'] === null && $rec->hourly_prod_id !== null) {
                    $hourlySums[$hour]['hourly_prod_id'] = $rec->hourly_prod_id;
                }
            }
        }

        return new JsonResource([
            'daily_prod_id' => null, // Since this is a sum across multiple daily_prod_id entries
            'daily_prod_qty' => $totalDailyQty,
            'hourly_prod_data' => array_values($hourlySums),
        ]);
    }


    // public function getHroulyProductions(Request $request)
    // {
    //     // dd($request->all());
    //     if (!$request->has('style_data')) {
    //         throw new UserDisplayableException("Style information required!");
    //     }
    //     if (!$request->has('unit')) {
    //         throw new UserDisplayableException("Production Unit required!");
    //     }
    //     if (!$request->has('date')) {
    //         throw new UserDisplayableException("Production date required!");
    //     }

    //     $styleData = json_decode($request->style_data, true);

    //     $records = DB::table('daily_productions as dp')
    //         ->leftJoin("hourly_production_outputs as h", "h.daily_production_id", "dp.id")
    //         ->select("dp.id as daily_prod_id", "dp.prod_qty", "h.id as hourly_prod_id", "h.nth_hour", "h.prod_qty as h_prod_qty")
    //         ->where("dp.stl_id", $styleData['stl_id'])
    //         ->where("dp.mr_operation_type_id", LINE::OPR_FINISHING)
    //         ->where("dp.status", "Out")
    //         ->where("dp.prod_unit_id", $request->unit)
    //         ->where("dp.prod_date", $request->date)
    //         ->where("h.hr_line_id", $styleData['hr_line_id'])
    //         ->get();

    //     // dd($records);

    //     if ($records->isEmpty()) {
    //         // No data found, return default structure
    //         return new JsonResource([
    //             'daily_prod_id' => null,
    //             'daily_prod_qty' => 0,
    //             'hourly_prod_data' => collect(range(1, 14))->map(function ($hour) {
    //                 return [
    //                     'nth_hour' => $hour,
    //                     'prod_qty' => 0,
    //                     'hourly_prod_id' => null,
    //                 ];
    //             })->toArray(),
    //         ]);
    //     }

    //     // Data found, group by daily_prod_id
    //     return new JsonResource(
    //         $records->groupBy('daily_prod_id')->map(function ($group, $dailyProdId) {
    //             $hourlyMap = $group->keyBy('nth_hour');

    //             $hourly_prod_data = [];
    //             for ($i = 1; $i <= 14; $i++) {
    //                 $hour = isset($hourlyMap[$i]) ? $hourlyMap[$i] : null;
    //                 $hourly_prod_data[] = [
    //                     'nth_hour' => $i,
    //                     'prod_qty' => $hour ? $hour->h_prod_qty : 0,
    //                     'hourly_prod_id' => $hour ? $hour->hourly_prod_id : null,
    //                 ];
    //             }

    //             return [
    //                 'daily_prod_id' => $dailyProdId,
    //                 'daily_prod_qty' => $group->first()->prod_qty,
    //                 'hourly_prod_data' => $hourly_prod_data,
    //             ];
    //         })->first()
    //     );
    // }

    
    // public function saveHroulyProductions(Request $request)
    // {
    //     $validated = $request->validate([
    //         'date' => 'required|date',
    //         'po_id' => 'required|integer',
    //         'line_id' => 'required|integer',
    //         'hourly_prod_data' => 'required|array',
    //     ]);

    //     $date = $request->date;
    //     $poId = $request->po_id;
    //     $hourlyData = $request->hourly_prod_data;

    //     // Calculate intended production quantity
    //     $totalProdQty = collect($hourlyData)->sum(function ($item) {
    //         return intval($item['prod_qty']);
    //     });
    //     $totalInsertedQty = 0; // Actual quantity inserted

    //     DB::beginTransaction();
    //     try {
    //         $targetId = DB::table('pt_sewing_daily_line_targets')
    //             ->where('hr_unit_id', $request->unit_id)
    //             ->where('hr_floor_id', $request->floor_id)
    //             ->where('hr_line_id', $request->line_id)
    //             ->where('production_date', $date)
    //             ->where('opr_id', LINE::OPR_FINISHING)
    //             ->value('id');

    //         if (!$targetId) {
    //             $targetId = DB::table('pt_sewing_daily_line_targets')->insertGetId([
    //                 'hr_unit_id' => $request->unit_id,
    //                 'hr_floor_id' => $request->floor_id,
    //                 'hr_line_id' => $request->line_id,
    //                 'production_date' => $date,
    //                 'opr_id' => LINE::OPR_FINISHING,
    //                 'hour' => 8,
    //                 'target_qty' => 10000,
    //                 'created_by' => auth()->user()->id,
    //                 'updated_by' => auth()->user()->id,
    //                 'created_at' => now(),
    //                 'updated_at' => now(),
    //             ]);
    //         }

    //         $prevProduction = DB::table("daily_productions as dp")
    //             ->select(
    //                 DB::raw("SUM(dp.prod_qty) as total"),
    //                 DB::raw("CONCAT_WS('-', pt.hr_line_id, dp.po_id, dp.status) as lps_key"),
    //                 "pt.hr_line_id", "dp.po_id", "dp.stl_id", "dp.status", "po.po_ex_fty"
    //             )
    //             ->leftJoin("pt_sewing_daily_line_targets as pt", "pt.id", "dp.pt_daily_line_target_id")
    //             ->leftJoin("mr_purchase_order as po", "po.po_id", "dp.po_id")
    //             ->where("pt.hr_line_id", $request->line_id)
    //             ->where('stl_id', $request->stl_id)
    //             ->where('prod_unit_id', $request->unit_id)
    //             ->where('mr_operation_type_id', LINE::OPR_FINISHING)
    //             ->orderBy("po.po_ex_fty")
    //             ->groupBy("lps_key")
    //             ->get()->keyBy('lps_key');

    //         $prevPoIds = $prevProduction->pluck("po_id");
    //         $data = [];

    //         foreach ($prevPoIds as $poId) {
    //             $inKey = $request->line_id . '-' . $poId . '-In';
    //             $outKey = $request->line_id . '-' . $poId . '-Out';

    //             if (isset($prevProduction[$inKey])) {
    //                 if (isset($prevProduction[$outKey])) {
    //                     $available = $prevProduction[$inKey]->total - $prevProduction[$outKey]->total;
    //                     if ($available > 0) {
    //                         $data[$request->line_id . '-' . $poId] = [
    //                             'available' => $available,
    //                             'total_in' => $prevProduction[$inKey]->total,
    //                             'total_out' => $prevProduction[$outKey]->total,
    //                             'po_ex_fty' => $prevProduction[$outKey]->po_ex_fty,
    //                             'lp_key' => $request->line_id . '-' . $poId,
    //                             'po_id' => $poId
    //                         ];
    //                     }
    //                 } else {
    //                     $available = $prevProduction[$inKey]->total;
    //                     $data[$request->line_id . '-' . $poId] = [
    //                         'available' => $available,
    //                         'total_in' => $prevProduction[$inKey]->total,
    //                         'total_out' => 0,
    //                         'po_ex_fty' => $prevProduction[$inKey]->po_ex_fty,
    //                         'lp_key' => $request->line_id . '-' . $poId,
    //                         'po_id' => $poId
    //                     ];
    //                 }
    //             }
    //         }

    //         $productionableQty = $totalProdQty;

    //         foreach ($data as $_data) {
    //             if ($productionableQty <= 0) break;

    //             $assignedQty = min($_data['available'], $productionableQty);
    //             $productionableQty -= $assignedQty;
    //             $totalInsertedQty += $assignedQty;

    //             DB::table('daily_productions')->updateOrInsert(
    //                 [
    //                     'prod_date' => $date,
    //                     'po_id' => $_data['po_id'],
    //                     'order_id' => $request->order_id,
    //                     'stl_id' => $request->stl_id,
    //                     'clr_id' => $request->clr_id,
    //                     'clr_qty' => $request->clr_qty,
    //                     'hr_unit_id' => $request->unit_id,
    //                     'e_clr_name' => $request->e_clr_name,
    //                     'e_po_no' => $request->e_po_no,
    //                     'e_order_code' => $request->e_order_code,
    //                     'e_stl_no' => $request->e_stl_no,
    //                     'mr_operation_type_id' => LINE::OPR_FINISHING,
    //                     'status' => 'Out',
    //                     'prod_unit_id' => $request->unit_id,
    //                     'hr_line_id' => $request->line_id,
    //                     'pt_daily_line_target_id' => $targetId,
    //                 ],
    //                 [
    //                     'prod_qty' => $assignedQty,
    //                     'updated_at' => now(),
    //                 ]
    //             );
    //         }

    //         foreach ($hourlyData as $hour) {
    //             $nthHour = $hour['nth_hour'];
            
    //             // ⚠️ Clear previous hourly data for the hour
    //             DB::table('hourly_production_outputs')
    //                 ->whereDate('production_date', $date)
    //                 ->where('hr_line_id', $request->line_id)
    //                 ->where('nth_hour', $nthHour)
    //                 ->whereIn('daily_production_id', function ($query) use ($targetId, $date, $request) {
    //                     $query->select('id')
    //                         ->from('daily_productions')
    //                         ->where('pt_daily_line_target_id', $targetId)
    //                         ->where('prod_date', $date)
    //                         ->where('mr_operation_type_id', LINE::OPR_FINISHING)
    //                         ->where('status', 'Out')
    //                         ->where('hr_line_id', $request->line_id);
    //                 })
    //                 ->delete();
            
    //             // 🧠 Now distribute new qty (if > 0)
    //             $hourQtyRemaining = (int) $hour['prod_qty'];
            
    //             foreach ($data as $dKey => $_data) {
    //                 if ($hourQtyRemaining <= 0) break;
            
    //                 $poAvailableQty = $_data['available'];
    //                 $assignQty = min($poAvailableQty, $hourQtyRemaining);
            
    //                 if ($assignQty > 0) {
    //                     $dailyProdId = DB::table('daily_productions')
    //                         ->where('pt_daily_line_target_id', $targetId)
    //                         ->where('prod_date', $date)
    //                         ->where('po_id', $_data['po_id'])
    //                         ->where('mr_operation_type_id', LINE::OPR_FINISHING)
    //                         ->where('status', 'Out')
    //                         ->where('hr_line_id', $request->line_id)
    //                         ->value('id');
            
    //                     if ($dailyProdId) {
    //                         DB::table('hourly_production_outputs')->updateOrInsert(
    //                             [
    //                                 'daily_production_id' => $dailyProdId,
    //                                 'nth_hour' => $nthHour,
    //                                 'hr_line_id' => $request->line_id,
    //                             ],
    //                             [
    //                                 'prod_qty' => $assignQty,
    //                                 'production_date' => $date,
    //                                 'updated_at' => now(),
    //                             ]
    //                         );
            
    //                         $hourQtyRemaining -= $assignQty;
    //                         $data[$dKey]['available'] -= $assignQty;
    //                     }
    //                 }
    //             }
    //         }

    //         // 🔄 Recalculate daily production quantities based on hourly data
    //         $recalculated = DB::table('hourly_production_outputs as hpo')
    //             ->select('hpo.daily_production_id', DB::raw('SUM(hpo.prod_qty) as total_qty'))
    //             ->join('daily_productions as dp', 'dp.id', '=', 'hpo.daily_production_id')
    //             ->leftJoin("pt_sewing_daily_line_targets as pt", "pt.id", "dp.pt_daily_line_target_id")
    //             ->whereDate('hpo.production_date', $date)
    //             ->where('dp.pt_daily_line_target_id', $targetId)
    //             ->where('dp.prod_date', $date)
    //             ->where('pt.hr_line_id', $request->line_id)
    //             ->where('dp.mr_operation_type_id', LINE::OPR_FINISHING)
    //             ->where('dp.status', 'Out')
    //             ->groupBy('hpo.daily_production_id')
    //             ->get();

    //         if ($recalculated->count() > 0) {
    //             foreach ($recalculated as $row) {
    //                 DB::table('daily_productions')
    //                     ->where('id', $row->daily_production_id)
    //                     ->update([
    //                         'prod_qty' => $row->total_qty,
    //                         'updated_at' => now(),
    //                     ]);
    //             }
    //         }
            
    //         // DB::rollBack();

    //         DB::commit();

    //         foreach ($recalculated as $row) {

    //             $hrsData = DB::table('hourly_production_outputs')
    //                 ->select("id")
    //                 ->where('daily_production_id', $row->daily_production_id)
    //                 ->get();

    //             foreach ($hrsData as $_data) {
    //                 $broadcastableData = $this->hourlyProductionService->getBoradcastableDataWithSpecificHour($_data->id);
    //                 Log::debug(print_r($broadcastableData, true));
    //                 event(new HourlyProductionUpdateSpecificHourEvent($broadcastableData));
    //             }
    //         }

    //         return response()->json([
    //             'type' => 'success',
    //             'message' => 'Production data saved successfully.',
    //             'data' => $totalInsertedQty // actual inserted quantity
    //         ]);

    //     } catch (\Exception $e) {
    //         DB::rollBack();
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Failed to save production data.',
    //             'error' => $e->getMessage(),
    //         ], 500);
    //     }
    // }


    // public function saveHroulyProductions(Request $request)
    // {
    //     $validated = $request->validate([
    //         'date' => 'required|date',
    //         'po_id' => 'required|integer',
    //         'line_id' => 'required|integer',
    //         'hourly_prod_data' => 'required|array',
    //     ]);

    //     $date = $request->date;
    //     $hourlyData = $request->hourly_prod_data;

    //     $totalProdQty = collect($hourlyData)->sum(fn($item) => intval($item['prod_qty']));
    //     $totalInsertedQty = 0;

    //     DB::beginTransaction();
    //     try {
    //         // Fetch or insert daily line target
    //         $targetId = DB::table('pt_sewing_daily_line_targets')
    //             ->where('hr_unit_id', $request->unit_id)
    //             ->where('hr_floor_id', $request->floor_id)
    //             ->where('hr_line_id', $request->line_id)
    //             ->where('production_date', $date)
    //             ->where('opr_id', LINE::OPR_FINISHING)
    //             ->value('id');

    //         if (!$targetId) {
    //             $targetId = DB::table('pt_sewing_daily_line_targets')->insertGetId([
    //                 'hr_unit_id' => $request->unit_id,
    //                 'hr_floor_id' => $request->floor_id,
    //                 'hr_line_id' => $request->line_id,
    //                 'production_date' => $date,
    //                 'opr_id' => LINE::OPR_FINISHING,
    //                 'hour' => 8,
    //                 'target_qty' => 10000,
    //                 'created_by' => auth()->user()->id,
    //                 'updated_by' => auth()->user()->id,
    //                 'created_at' => now(),
    //                 'updated_at' => now(),
    //             ]);
    //         }

    //         // Load available PO wise data
    //         $prevProduction = DB::table("daily_productions as dp")
    //             ->select(
    //                 DB::raw("SUM(dp.prod_qty) as total"),
    //                 DB::raw("CONCAT_WS('-', pt.hr_line_id, dp.po_id, dp.status) as lps_key"),
    //                 "pt.hr_line_id", "dp.po_id", "dp.stl_id", "dp.status", "po.po_ex_fty"
    //             )
    //             ->leftJoin("pt_sewing_daily_line_targets as pt", "pt.id", "dp.pt_daily_line_target_id")
    //             ->leftJoin("mr_purchase_order as po", "po.po_id", "dp.po_id")
    //             ->where("pt.hr_line_id", $request->line_id)
    //             ->where('stl_id', $request->stl_id)
    //             ->where('prod_unit_id', $request->unit_id)
    //             ->where('mr_operation_type_id', LINE::OPR_FINISHING)
    //             ->orderBy("po.po_ex_fty")
    //             ->groupBy("lps_key")
    //             ->get()->keyBy('lps_key');

    //         $prevPoIds = $prevProduction->pluck("po_id");
    //         $data = [];

    //         foreach ($prevPoIds as $poId) {
    //             $inKey = $request->line_id . '-' . $poId . '-In';
    //             $outKey = $request->line_id . '-' . $poId . '-Out';

    //             if (isset($prevProduction[$inKey])) {
    //                 $available = isset($prevProduction[$outKey])
    //                     ? $prevProduction[$inKey]->total - $prevProduction[$outKey]->total
    //                     : $prevProduction[$inKey]->total;

    //                 if ($available > 0) {
    //                     $data[$request->line_id . '-' . $poId] = [
    //                         'available' => $available,
    //                         'total_in' => $prevProduction[$inKey]->total,
    //                         'total_out' => $prevProduction[$outKey]->total ?? 0,
    //                         'po_ex_fty' => $prevProduction[$outKey]->po_ex_fty ?? $prevProduction[$inKey]->po_ex_fty,
    //                         'lp_key' => $request->line_id . '-' . $poId,
    //                         'po_id' => $poId
    //                     ];
    //                 }
    //             }
    //         }

    //         // STEP 1: Distribute the total prod qty to daily_productions (Out)
    //         $productionableQty = $totalProdQty;

    //         foreach ($data as $_data) {
    //             if ($productionableQty <= 0) break;

    //             $assignedQty = min($_data['available'], $productionableQty);
    //             $productionableQty -= $assignedQty;
    //             $totalInsertedQty += $assignedQty;

    //             DB::table('daily_productions')->updateOrInsert(
    //                 [
    //                     'prod_date' => $date,
    //                     'po_id' => $_data['po_id'],
    //                     'order_id' => $request->order_id,
    //                     'stl_id' => $request->stl_id,
    //                     'clr_id' => $request->clr_id,
    //                     'clr_qty' => $request->clr_qty,
    //                     'hr_unit_id' => $request->unit_id,
    //                     'e_clr_name' => $request->e_clr_name,
    //                     'e_po_no' => $request->e_po_no,
    //                     'e_order_code' => $request->e_order_code,
    //                     'e_stl_no' => $request->e_stl_no,
    //                     'mr_operation_type_id' => LINE::OPR_FINISHING,
    //                     'status' => 'Out',
    //                     'prod_unit_id' => $request->unit_id,
    //                     'hr_line_id' => $request->line_id,
    //                     'pt_daily_line_target_id' => $targetId,
    //                 ],
    //                 [
    //                     'prod_qty' => $assignedQty,
    //                     'updated_at' => now(),
    //                 ]
    //             );
    //         }

    //         // STEP 2: Handle hourly_production_outputs
    //         foreach ($hourlyData as $hour) {
    //             $nthHour = $hour['nth_hour'];

    //             // Delete old hourly records for this hour
    //             DB::table('hourly_production_outputs')
    //                 ->whereDate('production_date', $date)
    //                 ->where('hr_line_id', $request->line_id)
    //                 ->where('nth_hour', $nthHour)
    //                 ->whereIn('daily_production_id', function ($query) use ($targetId, $date, $request) {
    //                     $query->select('id')
    //                         ->from('daily_productions')
    //                         ->where('pt_daily_line_target_id', $targetId)
    //                         ->where('prod_date', $date)
    //                         ->where('mr_operation_type_id', LINE::OPR_FINISHING)
    //                         ->where('status', 'Out')
    //                         ->where('hr_line_id', $request->line_id);
    //                 })
    //                 ->delete();

    //             // Distribute new hourly data
    //             $hourQtyRemaining = (int) $hour['prod_qty'];

    //             foreach ($data as $dKey => $_data) {
    //                 if ($hourQtyRemaining <= 0) break;

    //                 $assignQty = min($_data['available'], $hourQtyRemaining);

    //                 if ($assignQty > 0) {
    //                     $dailyProdId = DB::table('daily_productions')
    //                         ->where('pt_daily_line_target_id', $targetId)
    //                         ->where('prod_date', $date)
    //                         ->where('po_id', $_data['po_id'])
    //                         ->where('mr_operation_type_id', LINE::OPR_FINISHING)
    //                         ->where('status', 'Out')
    //                         ->where('hr_line_id', $request->line_id)
    //                         ->value('id');

    //                     if ($dailyProdId) {
    //                         DB::table('hourly_production_outputs')->updateOrInsert(
    //                             [
    //                                 'daily_production_id' => $dailyProdId,
    //                                 'nth_hour' => $nthHour,
    //                                 'hr_line_id' => $request->line_id,
    //                             ],
    //                             [
    //                                 'prod_qty' => $assignQty,
    //                                 'production_date' => $date,
    //                                 'updated_at' => now(),
    //                             ]
    //                         );

    //                         $hourQtyRemaining -= $assignQty;
    //                         $data[$dKey]['available'] -= $assignQty;
    //                     }
    //                 }
    //             }
    //         }

    //         // STEP 3: Recalculate daily prod_qty from all hourly outputs (even zero)
    //         $affectedDailyIds = DB::table('daily_productions')
    //             ->select('id')
    //             ->where('pt_daily_line_target_id', $targetId)
    //             ->where('prod_date', $date)
    //             ->where('mr_operation_type_id', LINE::OPR_FINISHING)
    //             ->where('status', 'Out')
    //             ->where('hr_line_id', $request->line_id)
    //             ->pluck('id');

    //         foreach ($affectedDailyIds as $dpId) {
    //             $hourlyTotal = DB::table('hourly_production_outputs')
    //                 ->where('daily_production_id', $dpId)
    //                 ->sum('prod_qty');

    //             DB::table('daily_productions')
    //                 ->where('id', $dpId)
    //                 ->update([
    //                     'prod_qty' => $hourlyTotal,
    //                     'updated_at' => now(),
    //                 ]);
    //         }

    //         DB::commit();

    //         // Dispatch events for all updated hourly records
    //         foreach ($affectedDailyIds as $dpId) {
    //             $hrsData = DB::table('hourly_production_outputs')
    //                 ->select("id")
    //                 ->where('daily_production_id', $dpId)
    //                 ->get();

    //             foreach ($hrsData as $_data) {
    //                 $broadcastableData = $this->hourlyProductionService->getBoradcastableDataWithSpecificHour($_data->id);
    //                 Log::debug(print_r($broadcastableData, true));
    //                 event(new HourlyProductionUpdateSpecificHourEvent($broadcastableData));
    //             }
    //         }

    //         return response()->json([
    //             'type' => 'success',
    //             'message' => 'Production data saved successfully.',
    //             'data' => $totalInsertedQty
    //         ]);
    //     } catch (\Exception $e) {
    //         DB::rollBack();
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Failed to save production data.',
    //             'error' => $e->getMessage(),
    //         ], 500);
    //     }
    // }



    // public function saveHroulyProductions(Request $request)
    // {
    //     $validated = $request->validate([
    //         'date' => 'required|date',
    //         'po_id' => 'required|integer',
    //         'line_id' => 'required|integer',
    //         'hourly_prod_data' => 'required|array',
    //     ]);

    //     $date = $request->date;
    //     $hourlyData = $request->hourly_prod_data;

    //     $totalProdQty = collect($hourlyData)->sum(fn($item) => intval($item['prod_qty']));
    //     $totalInsertedQty = 0;

    //     DB::beginTransaction();
    //     try {
    //         $targetId = DB::table('pt_sewing_daily_line_targets')
    //             ->where('hr_unit_id', $request->unit_id)
    //             ->where('hr_floor_id', $request->floor_id)
    //             ->where('hr_line_id', $request->line_id)
    //             ->where('production_date', $date)
    //             ->where('opr_id', LINE::OPR_FINISHING)
    //             ->value('id');

    //         if (!$targetId) {
    //             $targetId = DB::table('pt_sewing_daily_line_targets')->insertGetId([
    //                 'hr_unit_id' => $request->unit_id,
    //                 'hr_floor_id' => $request->floor_id,
    //                 'hr_line_id' => $request->line_id,
    //                 'production_date' => $date,
    //                 'opr_id' => LINE::OPR_FINISHING,
    //                 'hour' => 8,
    //                 'target_qty' => 10000,
    //                 'created_by' => auth()->user()->id,
    //                 'updated_by' => auth()->user()->id,
    //                 'created_at' => now(),
    //                 'updated_at' => now(),
    //             ]);
    //         }

    //         // Fetch previous 'In' and 'Out' productions to calculate availability per PO
    //         $prevProduction = DB::table("daily_productions as dp")
    //             ->select(
    //                 DB::raw("SUM(dp.prod_qty) as total"),
    //                 DB::raw("CONCAT_WS('-', pt.hr_line_id, dp.po_id, dp.status) as lps_key"),
    //                 "pt.hr_line_id", "dp.po_id", "dp.status", "po.po_ex_fty"
    //             )
    //             ->leftJoin("pt_sewing_daily_line_targets as pt", "pt.id", "dp.pt_daily_line_target_id")
    //             ->leftJoin("mr_purchase_order as po", "po.po_id", "dp.po_id")
    //             ->where("pt.hr_line_id", $request->line_id)
    //             ->where('stl_id', $request->stl_id)
    //             ->where('prod_unit_id', $request->unit_id)
    //             ->where('mr_operation_type_id', LINE::OPR_FINISHING)
    //             ->groupBy("lps_key")
    //             ->get()->keyBy('lps_key');

    //         $prevPoIds = $prevProduction->pluck("po_id");
    //         $data = [];

    //         foreach ($prevPoIds as $poId) {
    //             $inKey = $request->line_id . '-' . $poId . '-In';
    //             $outKey = $request->line_id . '-' . $poId . '-Out';

    //             if (isset($prevProduction[$inKey])) {
    //                 $available = $prevProduction[$inKey]->total - ($prevProduction[$outKey]->total ?? 0);
    //                 if ($available > 0) {
    //                     $data[$request->line_id . '-' . $poId] = [
    //                         'available' => $available,
    //                         'po_id' => $poId
    //                     ];
    //                 }
    //             }
    //         }

    //         // Clear all previous hourly entries for the given target/date/line
    //         DB::table('hourly_production_outputs')
    //             ->whereDate('production_date', $date)
    //             ->where('hr_line_id', $request->line_id)
    //             ->whereIn('daily_production_id', function ($query) use ($targetId, $date, $request) {
    //                 $query->select('id')
    //                     ->from('daily_productions')
    //                     ->where('pt_daily_line_target_id', $targetId)
    //                     ->where('prod_date', $date)
    //                     ->where('mr_operation_type_id', LINE::OPR_FINISHING)
    //                     ->where('status', 'Out')
    //                     ->where('hr_line_id', $request->line_id);
    //             })
    //             ->delete();

    //         // Reset hourly production per hour and distribute to daily_productions
    //         $hourlyGrouped = [];
    //         $prodQtyToDistribute = $totalProdQty;

    //         foreach ($hourlyData as $hour) {
    //             $nthHour = $hour['nth_hour'];
    //             $hourQtyRemaining = (int) $hour['prod_qty'];

    //             foreach ($data as $dKey => $_data) {
    //                 if ($hourQtyRemaining <= 0) break;

    //                 $assignQty = min($_data['available'], $hourQtyRemaining);

    //                 if ($assignQty > 0) {
    //                     $dailyProdId = DB::table('daily_productions')
    //                         ->where([
    //                             'pt_daily_line_target_id' => $targetId,
    //                             'prod_date' => $date,
    //                             'po_id' => $_data['po_id'],
    //                             'mr_operation_type_id' => LINE::OPR_FINISHING,
    //                             'status' => 'Out',
    //                             'hr_line_id' => $request->line_id,
    //                         ])
    //                         ->value('id');

    //                     if (!$dailyProdId) {
    //                         $dailyProdId = DB::table('daily_productions')->insertGetId([
    //                             'prod_date' => $date,
    //                             'po_id' => $_data['po_id'],
    //                             'order_id' => $request->order_id,
    //                             'stl_id' => $request->stl_id,
    //                             'clr_id' => $request->clr_id,
    //                             'clr_qty' => $request->clr_qty,
    //                             'hr_unit_id' => $request->unit_id,
    //                             'e_clr_name' => $request->e_clr_name,
    //                             'e_po_no' => $request->e_po_no,
    //                             'e_order_code' => $request->e_order_code,
    //                             'e_stl_no' => $request->e_stl_no,
    //                             'mr_operation_type_id' => LINE::OPR_FINISHING,
    //                             'status' => 'Out',
    //                             'prod_unit_id' => $request->unit_id,
    //                             'hr_line_id' => $request->line_id,
    //                             'pt_daily_line_target_id' => $targetId,
    //                             'created_at' => now(),
    //                             'updated_at' => now(),
    //                         ]);
    //                     }

    //                     DB::table('hourly_production_outputs')->insert([
    //                         'daily_production_id' => $dailyProdId,
    //                         'nth_hour' => $nthHour,
    //                         'hr_line_id' => $request->line_id,
    //                         'prod_qty' => $assignQty,
    //                         'production_date' => $date,
    //                         'created_at' => now(),
    //                         'updated_at' => now(),
    //                     ]);

    //                     $hourQtyRemaining -= $assignQty;
    //                     $data[$dKey]['available'] -= $assignQty;
    //                     $totalInsertedQty += $assignQty;
    //                 }
    //             }
    //         }

    //         // Recalculate daily production based on hourly entries
    //         $recalculated = DB::table('hourly_production_outputs as hpo')
    //             ->select('hpo.daily_production_id', DB::raw('SUM(hpo.prod_qty) as total_qty'))
    //             ->join('daily_productions as dp', 'dp.id', '=', 'hpo.daily_production_id')
    //             ->leftJoin("pt_sewing_daily_line_targets as pt", "pt.id", "dp.pt_daily_line_target_id")
    //             ->whereDate('hpo.production_date', $date)
    //             ->where('dp.pt_daily_line_target_id', $targetId)
    //             ->where('dp.prod_date', $date)
    //             ->where('pt.hr_line_id', $request->line_id)
    //             ->where('dp.mr_operation_type_id', LINE::OPR_FINISHING)
    //             ->where('dp.status', 'Out')
    //             ->groupBy('hpo.daily_production_id')
    //             ->get();

    //         foreach ($recalculated as $row) {
    //             DB::table('daily_productions')
    //                 ->where('id', $row->daily_production_id)
    //                 ->update([
    //                     'prod_qty' => $row->total_qty,
    //                     'updated_at' => now(),
    //                 ]);
    //         }

    //         DB::commit();

    //         foreach ($recalculated as $row) {
    //             $hrsData = DB::table('hourly_production_outputs')
    //                 ->select("id")
    //                 ->where('daily_production_id', $row->daily_production_id)
    //                 ->get();

    //             foreach ($hrsData as $_data) {
    //                 $broadcastableData = $this->hourlyProductionService->getBoradcastableDataWithSpecificHour($_data->id);
    //                 event(new HourlyProductionUpdateSpecificHourEvent($broadcastableData));
    //             }
    //         }

    //         return response()->json([
    //             'type' => 'success',
    //             'message' => 'Production data saved successfully.',
    //             'data' => $totalInsertedQty
    //         ]);

    //     } catch (\Exception $e) {
    //         DB::rollBack();
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Failed to save production data.',
    //             'error' => $e->getMessage(),
    //         ], 500);
    //     }
    // }


    public function saveHroulyProductions(Request $request)
    {
        $validated = $request->validate([
            'date' => 'required|date',
            'po_id' => 'required|integer',
            'opr_id' => 'required|integer',
            'line_id' => 'required|integer',
            'hourly_prod_data' => 'required|array',
        ]);

        $date = $request->date;
        $hourlyData = $request->hourly_prod_data;
        $totalHourQty = collect($hourlyData)->sum('prod_qty');

        DB::beginTransaction();
        try {
            // Get or create target
            $targetId = DB::table('pt_sewing_daily_line_targets')->where([
                ['hr_unit_id', $request->unit_id],
                ['hr_floor_id', $request->floor_id],
                ['hr_line_id', $request->line_id],
                ['production_date', $date],
                ['opr_id', $request->opr_id],
            ])->value('id');

            if (!$targetId) {
                $targetId = DB::table('pt_sewing_daily_line_targets')->insertGetId([
                    'hr_unit_id' => $request->unit_id,
                    'hr_floor_id' => $request->floor_id,
                    'hr_line_id' => $request->line_id,
                    'production_date' => $date,
                    'opr_id' => $request->opr_id,
                    'hour' => 8,
                    'target_qty' => 10000,
                    'created_by' => auth()->user()->id,
                    'updated_by' => auth()->user()->id,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            // ❌ Delete previous daily + hourly productions (only Out)
            $oldDailyProdIds = DB::table('daily_productions')
                ->where([
                    ['pt_daily_line_target_id', $targetId],
                    ['prod_date', $date],
                    ['hr_line_id', $request->line_id],
                    ['prod_unit_id', $request->unit_id],
                    ['stl_id', $request->stl_id],
                    ['mr_operation_type_id', $request->opr_id],
                    ['status', 'Out'],
                ])->pluck('id');

            DB::table('hourly_production_outputs')
                ->whereIn('daily_production_id', $oldDailyProdIds)
                ->delete();

            DB::table('daily_productions')
                ->whereIn('id', $oldDailyProdIds)
                ->delete();

            // ✅ If total qty is 0, just exit early
            if ($totalHourQty == 0) {

                // calculate total IN and OUT
                $totalInOut = DB::table("daily_productions as dp")
                    ->select(DB::raw("CONCAT_WS('-', dp.stl_id, dp.status) as ss_key"), DB::raw("SUM(dp.prod_qty) as total"))
                    ->leftJoin("pt_sewing_daily_line_targets as pt", "pt.id", "dp.pt_daily_line_target_id")
                    ->where("dp.stl_id", $request->stl_id)
                    ->where("dp.prod_unit_id", $request->unit_id)
                    ->where("pt.hr_line_id", $request->line_id)
                    ->groupBy('ss_key')
                    ->get()->keyBy('ss_key');

                // Get Todays Productions
                $todaysProduction = DB::table("daily_productions as dp")
                    ->select(DB::raw("SUM(dp.prod_qty) as total"))
                    ->leftJoin("pt_sewing_daily_line_targets as pt", "pt.id", "dp.pt_daily_line_target_id")
                    ->where("dp.stl_id", $request->stl_id)
                    ->where("dp.prod_date", $date)
                    ->where("dp.prod_unit_id", $request->unit_id)
                    ->where("pt.hr_line_id", $request->line_id)
                    ->where("dp.status", "Out")
                    ->value('total');

                $inKey = $request->stl_id . '-In';

                $outKey = $request->stl_id . '-Out';

                $data = [
                    'total_in' => isset($totalInOut[$inKey]) && isset($totalInOut[$inKey]->total) ? $totalInOut[$inKey]->total : 0,
                    'total_out' => isset($totalInOut[$outKey]) && isset($totalInOut[$outKey]->total) ? $totalInOut[$outKey]->total : 0,
                    'wip' => ($totalInOut[$inKey]->total ?? 0) - ($totalInOut[$outKey]->total ?? 0),
                    'today_prod' => $todaysProduction??0,
                ];

                DB::commit();
                return response()->json([
                    'type' => 'success',
                    'message' => 'Production cleared successfully.',
                    'data' => $data
                ]);
            }

            // 🔄 Get available PO-wise productionable quantity (In - Out)
            $availablePoData = DB::table("daily_productions as dp")
                ->select(
                    DB::raw("SUM(dp.prod_qty) as total"),
                    DB::raw("CONCAT_WS('-', pt.hr_line_id, dp.po_id, dp.status) as lps_key"),
                    "pt.hr_line_id", "dp.po_id", "dp.stl_id", "dp.status", "po.po_ex_fty"
                )
                ->leftJoin("pt_sewing_daily_line_targets as pt", "pt.id", "dp.pt_daily_line_target_id")
                ->leftJoin("mr_purchase_order as po", "po.po_id", "dp.po_id")
                ->where([
                    ['pt.hr_line_id', $request->line_id],
                    ['dp.stl_id', $request->stl_id],
                    ['dp.prod_unit_id', $request->unit_id],
                    ['dp.mr_operation_type_id', $request->opr_id],
                ])
                ->groupBy('lps_key')
                ->orderBy('po.po_ex_fty')
                ->get()->keyBy('lps_key');

            // 🔎 Build available PO map
            $availablePOs = [];
            foreach ($availablePoData as $key => $po) {
                if ($po->status === 'In') {
                    $outKey = $request->line_id . '-' . $po->po_id . '-Out';
                    $inQty = $po->total;
                    $outQty = $availablePoData[$outKey]->total ?? 0;
                    $available = $inQty - $outQty;

                    if ($available > 0) {
                        $availablePOs[] = [
                            'po_id' => $po->po_id,
                            'available' => $available,
                            'po_ex_fty' => $po->po_ex_fty,
                        ];
                    }
                }
            }

            // 🧠 Distribute totalHourQty among POs
            $hourlyQtyLeft = $totalHourQty;
            $insertedDaily = [];

            $avaliablePoIds = collect($availablePOs)->pluck('po_id')->unique()->toArray();
            $clrPoOrderStyle = $this->_getClrPoOrderStyleNoByPoId($avaliablePoIds);
            // dd($clrPoOrderStyle);

            foreach ($availablePOs as &$po) {
                if ($hourlyQtyLeft <= 0) break;

                $assignQty = min($hourlyQtyLeft, $po['available']);
                $hourlyQtyLeft -= $assignQty;

                $dailyProdId = DB::table('daily_productions')->insertGetId([
                    'prod_date' => $date,
                    'po_id' => $po['po_id'],
                    'order_id' => $request->order_id,
                    'stl_id' => $request->stl_id,
                    'clr_id' => $request->clr_id,
                    'clr_qty' => $clrPoOrderStyle[$po['po_id']]->po_qty,
                    'hr_unit_id' => $request->unit_id,
                    'e_clr_name' => $clrPoOrderStyle[$po['po_id']]->clr_name,
                    'e_po_no' => $clrPoOrderStyle[$po['po_id']]->po_no,
                    'e_order_code' => $clrPoOrderStyle[$po['po_id']]->order_code,
                    'e_stl_no' => $clrPoOrderStyle[$po['po_id']]->stl_no,
                    'mr_operation_type_id' => $request->opr_id,
                    'status' => 'Out',
                    'prod_unit_id' => $request->unit_id,
                    'hr_line_id' => $request->line_id,
                    'pt_daily_line_target_id' => $targetId,
                    'prod_qty' => 0, // will update later from hourly
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                $insertedDaily[] = [
                    'daily_production_id' => $dailyProdId,
                    'po_id' => $po['po_id'],
                    'available' => $assignQty,
                ];

                $po['daily_id'] = $dailyProdId;
                $po['assigned'] = 0; // track how much filled later
            }

            // ⏱ Assign hourly production outputs
            foreach ($hourlyData as $hour) {
                $nthHour = $hour['nth_hour'];
                $qty = (int) $hour['prod_qty'];

                if ($qty <= 0) continue;

                foreach ($insertedDaily as &$dp) {
                    if ($qty <= 0 || $dp['available'] <= 0) continue;

                    $assignQty = min($qty, $dp['available']);

                    DB::table('hourly_production_outputs')->insert([
                        'daily_production_id' => $dp['daily_production_id'],
                        'nth_hour' => $nthHour,
                        'hr_line_id' => $request->line_id,
                        'prod_qty' => $assignQty,
                        'production_date' => $date,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);

                    $qty -= $assignQty;
                    $dp['available'] -= $assignQty;
                }
            }

            // 🔁 Update daily_productions based on inserted hourly totals
            $hourlySums = DB::table('hourly_production_outputs')
                ->select('daily_production_id', DB::raw('SUM(prod_qty) as total_qty'))
                ->whereIn('daily_production_id', collect($insertedDaily)->pluck('daily_production_id'))
                ->groupBy('daily_production_id')
                ->get();

            foreach ($hourlySums as $row) {
                DB::table('daily_productions')->where('id', $row->daily_production_id)->update([
                    'prod_qty' => $row->total_qty,
                    'updated_at' => now(),
                ]);
            }

            $totalInOut = DB::table("daily_productions as dp")
                ->select(DB::raw("CONCAT_WS('-', dp.stl_id, dp.status) as ss_key"), DB::raw("SUM(dp.prod_qty) as total"))
                ->leftJoin("pt_sewing_daily_line_targets as pt", "pt.id", "dp.pt_daily_line_target_id")
                ->where("dp.stl_id", $request->stl_id)
                ->where("dp.prod_unit_id", $request->unit_id)
                ->where("pt.hr_line_id", $request->line_id)
                ->groupBy('ss_key')
                ->get()->keyBy('ss_key');

            $todaysProduction = DB::table("daily_productions as dp")
                ->select(DB::raw("SUM(dp.prod_qty) as total"))
                ->leftJoin("pt_sewing_daily_line_targets as pt", "pt.id", "dp.pt_daily_line_target_id")
                ->where("dp.stl_id", $request->stl_id)
                ->where("dp.prod_date", $date)
                ->where("dp.prod_unit_id", $request->unit_id)
                ->where("pt.hr_line_id", $request->line_id)
                ->where("dp.status", "Out")
                ->value('total');

            $inKey = $request->stl_id . '-In';

            $outKey = $request->stl_id . '-Out';

            $data = [
                'total_in' => isset($totalInOut[$inKey]) && isset($totalInOut[$inKey]->total) ? $totalInOut[$inKey]->total : 0,
                'total_out' => isset($totalInOut[$outKey]) && isset($totalInOut[$outKey]->total) ? $totalInOut[$outKey]->total : 0,
                'wip' => ($totalInOut[$inKey]->total ?? 0) - ($totalInOut[$outKey]->total ?? 0),
                'today_prod' => $todaysProduction,
            ];
            // End: Event Firing Area

            DB::commit();

            collect($insertedDaily)->pluck('daily_production_id')->map(function ($_dpId) {
                // Start: Event Firing Area
                $hrsData = DB::table('hourly_production_outputs')->select("id")->where('daily_production_id', $_dpId)->get();

                $hrsData->map(function ($_data) {
                    $broadcastableData = $this->hourlyProductionService->getBoradcastableDataWithSpecificHour($_data->id);
                    // dump($broadcastableData);
                    Log::debug(print_r($broadcastableData, true));
                    event(new HourlyProductionUpdateSpecificHourEvent($broadcastableData));
                });
            });
            
            return response()->json([
                'type' => 'success',
                'message' => 'Production data saved successfully.',
                'data' => $data
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'type' => 'error',
                'message' => 'Failed to save production.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    private function _getClrPoOrderStyleNoByPoId(array $poIds)
    {
        // dd($poIds);
        if (count($poIds) == 0) {
            throw new UserDisplayableException("Valid PO Required!");
        }

        return DB::table("mr_purchase_order as p")
            ->select("p.po_id", "p.po_no", "o.order_code", "s.stl_no", "c.clr_name", "p.po_qty")
            ->leftJoin("mr_material_color as c", "c.clr_id", "p.clr_id")
            ->leftJoin("mr_order_entry as o", "o.order_id", "p.mr_order_entry_order_id")
            ->leftJoin("mr_style as s", "s.stl_id", "o.mr_style_stl_id")
            ->whereIn('p.po_id', $poIds)
            ->get()
            ->keyBy('po_id');
    }



    // public function saveHroulyProductions(Request $request)
    // {
    //     // dd(request()->all());
    //     $validated = $request->validate([
    //         'date' => 'required|date',
    //         'po_id' => 'required|integer',
    //         'line_id' => 'required|integer', // line_id can be an array now
    //         'hourly_prod_data' => 'required|array',
    //     ]);

    //     $date = $request->date;
    //     $poId = $request->po_id;
    //     // $lineIds = $request->line_id;  // line_id is now an array of line IDs
    //     $hourlyData = $request->hourly_prod_data;

    //     // Calculate total production quantity
    //     $totalProdQty = collect($hourlyData)->sum(function ($item) {
    //         return intval($item['prod_qty']);
    //     });

    //     DB::beginTransaction();
    //     try {
    //         // foreach ($lineIds as $lineId) {

    //             $targetId = DB::table('pt_sewing_daily_line_targets')
    //                 ->where('hr_unit_id', $request->unit_id)
    //                 ->where('hr_floor_id', $request->floor_id)
    //                 ->where('hr_line_id', $request->line_id)
    //                 ->where('production_date', $date)
    //                 ->where('opr_id', LINE::OPR_FINISHING)
    //                 ->value('id');

    //             // dd($targetId);
            
    //             if (!$targetId) {
    //                 $targetId = DB::table('pt_sewing_daily_line_targets')->insertGetId([
    //                     'hr_unit_id' => $request->unit_id,
    //                     'hr_floor_id' => $request->floor_id,
    //                     'hr_line_id' => $request->line_id,
    //                     'production_date' => $date,
    //                     'opr_id' => LINE::OPR_FINISHING,
    //                     'hour' => 8,
    //                     'target_qty' => 10000,
    //                     'created_by' => auth()->user()->id,
    //                     'updated_by' => auth()->user()->id,
    //                     'created_at' => now(),
    //                     'updated_at' => now(),
    //                 ]);
    //             }

    //             // dd($targetId);
    //             $prevProduction = DB::table("daily_productions as dp")
    //                 ->select(DB::raw("SUM(dp.prod_qty) as total"), DB::raw("CONCAT_WS('-', pt.hr_line_id, dp.po_id, dp.status) as lps_key"), "pt.hr_line_id", "dp.po_id", "dp.stl_id", "dp.status", "po.po_ex_fty")
    //                 ->leftJoin("pt_sewing_daily_line_targets as pt", "pt.id", "dp.pt_daily_line_target_id")
    //                 ->leftJoin("mr_purchase_order as po", "po.po_id", "dp.po_id")
    //                 ->where("pt.hr_line_id", $request->line_id)
    //                 ->where('stl_id', $request->stl_id)
    //                 ->where('prod_unit_id', $request->unit_id)
    //                 ->where('mr_operation_type_id', LINE::OPR_FINISHING)
    //                 ->orderBy("po.po_ex_fty")
    //                 ->groupBy("lps_key")
    //                 ->get()->keyBy('lps_key');

    //             $prevPoIds = $prevProduction->pluck("po_id");
    //             $inKeys = [];
    //             $data = []; // contains the available production qty
    //             // $prevProductionPoGrp = $prevProduction->keyBy('po_id')->unique()->toArray();
    //             collect($prevPoIds)->map(function ($poId, $key) use (&$data, $prevPoIds, $prevProduction, $request) {
    //                 $inKey = $request->line_id . '-' . $poId . '-In';
    //                 $outKey = $request->line_id . '-' . $poId . '-Out';

    //                 if (isset($prevProduction[$inKey])) {
    //                     $inKeys[] = $inKey;

    //                     if (isset($prevProduction[$outKey])) {
    //                         if (($prevProduction[$inKey]->total - $prevProduction[$outKey]->total) > 0) {
    //                             $data[$request->line_id . '-' . $poId] = [
    //                                 'available' => ($prevProduction[$inKey]->total - $prevProduction[$outKey]->total),
    //                                 'total_in' => $prevProduction[$inKey]->total,
    //                                 'total_out' => $prevProduction[$outKey]->total,
    //                                 'po_ex_fty' => $prevProduction[$outKey]->po_ex_fty,
    //                                 'lp_key' => $request->line_id . '-' . $poId,
    //                                 'po_id' => $poId
    //                             ];
    //                         }
                            
    //                         // $data[$request->line_id . '-' . $poId] = 
    //                         // $data[$request->line_id . '-' . $poId] = ($prevProduction[$inKey]->total - $prevProduction[$outKey]->total);
    //                     } else {
    //                         $data[$request->line_id . '-' . $poId] = [
    //                             'available' => ($prevProduction[$inKey]->total - 0),
    //                             'total_in' => $prevProduction[$inKey]->total,
    //                             'total_out' => 0,
    //                             'po_ex_fty' => $prevProduction[$inKey]->po_ex_fty,
    //                             'lp_key' => $request->line_id . '-' . $poId,
    //                             'po_id' => $poId
    //                         ];
    //                     }
    //                 }

    //             });
                
    //             $productionableQty = $totalProdQty;

    //             // dd($data);

    //             foreach ($data as $_data) {
    //                 if ($productionableQty <= 0) {
    //                     break;
    //                 }

    //                 // Calculate how much to assign to this entry
    //                 $assignedQty = min($_data['available'], $productionableQty);

    //                 // Reduce remaining qty
    //                 $productionableQty -= $assignedQty;

    //                 // Now perform the insert/update with $assignedQty
    //                 DB::table('daily_productions')->updateOrInsert(
    //                     [
    //                         'prod_date' => $date,
    //                         'po_id' => $_data['po_id'],
    //                         'order_id' => $request->order_id,
    //                         'stl_id' => $request->stl_id,
    //                         'clr_id' => $request->clr_id,
    //                         'clr_qty' => $request->clr_qty,
    //                         'hr_unit_id' => $request->unit_id,
    //                         'e_clr_name' => $request->e_clr_name,
    //                         'e_po_no' => $request->e_po_no,
    //                         'e_order_code' => $request->e_order_code,
    //                         'e_stl_no' => $request->e_stl_no,
    //                         'mr_operation_type_id' => LINE::OPR_FINISHING,
    //                         'status' => 'Out',
    //                         'prod_unit_id' => $request->unit_id,
    //                         'hr_line_id' => $request->line_id, // each line is different
    //                         'pt_daily_line_target_id' => $targetId,
    //                     ],
    //                     [
    //                         'prod_qty' => $assignedQty,
    //                         'updated_at' => now(),
    //                     ]
    //                 );

    //             }

    //             foreach ($hourlyData as $hour) {
    //                 $hourQtyRemaining = (int) $hour['prod_qty'];
    //                 $nthHour = $hour['nth_hour'];
                
    //                 foreach ($data as $dKey => $_data) {
    //                     if ($hourQtyRemaining <= 0) {
    //                         break;
    //                     }
                
    //                     $poAvailableQty = $_data['available'];
    //                     $assignQty = min($poAvailableQty, $hourQtyRemaining);
                
    //                     if ($assignQty > 0) {
    //                         // Fetch correct daily_production_id
    //                         $dailyProdId = DB::table('daily_productions')
    //                             ->where('pt_daily_line_target_id', $targetId)
    //                             ->where('prod_date', $date)
    //                             ->where('po_id', $_data['po_id'])
    //                             ->where('mr_operation_type_id', LINE::OPR_FINISHING)
    //                             ->where('status', 'Out')
    //                             ->where('hr_line_id', $request->line_id)
    //                             ->value('id');
                
    //                         if ($dailyProdId) {
    //                             DB::table('hourly_production_outputs')->updateOrInsert(
    //                                 [
    //                                     'daily_production_id' => $dailyProdId,
    //                                     'nth_hour' => $nthHour,
    //                                     'hr_line_id' => $request->line_id,
    //                                 ],
    //                                 [
    //                                     'prod_qty' => $assignQty,
    //                                     'production_date' => $date,
    //                                     'updated_at' => now(),
    //                                 ]
    //                             );
                
    //                             // Reduce assigned qty from both
    //                             $hourQtyRemaining -= $assignQty;
    //                             $data[$dKey]['available'] -= $assignQty;
    //                         }
    //                     }
    //                 }
    //             }

    //         DB::commit();

    //         $hrsData = DB::table('hourly_production_outputs')->select("id")->where('daily_production_id', $dailyProdId)->get();
    //         // dd($hrsData);

    //         $hrsData->map(function ($_data) {
    //             $broadcastableData = $this->hourlyProductionService->getBoradcastableDataWithSpecificHour($_data->id);
    //             // dump($broadcastableData);
    //             Log::debug(print_r($broadcastableData, true));
    //             event(new HourlyProductionUpdateSpecificHourEvent($broadcastableData));
    //         });
    //         // dd('--');
            
    //         // DB::rollBack();

    //         return response()->json([
    //             'type' => 'success',
    //             'message' => 'Production data saved successfully.',
    //             'data' => $totalProdQty
    //         ]);

    //     } catch (\Exception $e) {
    //         DB::rollBack();
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Failed to save production data.',
    //             'error' => $e->getMessage(),
    //         ], 500);
    //     }
    // }

    public function realTimeProduction()
    {
        try {
            $data = [
                'units' => collect(unit_by_id())->whereIn('hr_unit_id', auth()->user()->unit_permissions())->whereIn('hr_unit_id', [1,2,3,8])->sortByDesc('hr_unit_name')->values(),
                'operation_types' => Operation::query()->select('opr_id', 'opr_name')->get(),
                'status' => ['in' => 'In', 'out' => 'Out'],
                'current_date' => now()->format('Y-m-d'),
                'floors' => collect(floor_by_id())->pluck('hr_floor_name', 'hr_floor_id'),
                'floors_n_lines' => $this->_getUnitWiseFloorsNLines(),
            ];
            if(isset($request->unit_id)){
                $data['unit_id'] = $request->unit_id??1;
            }
        
            return view('production.hourly-production-report.finish-productions', compact('data'));
        } catch (\Exception $exception) {

            toastr()->error($exception->getMessage());
            return redirect()->back();
        }
    }

    public function getHourlyProductionData(Request $request)
    {
        // dd($request->all());
        $statusCode = 200;
        $data['type'] = 'error';
      
        if (!$request->has('floor_id') || $request->floor_id == '' || is_null($request->floor_id)) {
            $request->floor_id = 'all';
        }

        if ($request->has('new') && $request->new == true) {
            if ($request->floor_id != 'all') {
                try {
                    $queryDailyLine = DailyLineTarget::select('id', 'hr_line_id', 'hour', 'target_qty', 'temp_target_qty')
                                                        ->where('production_date', $request->production_date)->where('hr_unit_id', $request->unit_id);
                    if($request->floor_id != 'all') {
                        $queryDailyLine->where('hr_floor_id', $request->floor_id);
                    } 
                    $dailyLineTarget = $queryDailyLine->get();
                    
                    $data['daily_target'] = $dailyLineTarget->keyBy('hr_line_id')->toArray();
                    
                    $prodData = [];
    
                    // dump(collect($dailyLineTarget)->pluck('hr_line_id'));
                    $lineId = collect($dailyLineTarget)->pluck('hr_line_id');
                    // dd($lineId);
                    $hourData = DB::table('hourly_production_outputs as h')
                                    ->select('h.production_date', 'pt.hr_unit_id as prod_unit_id', 'pt.hr_floor_id', 'h.hr_line_id', 
                                            DB::raw("CASE WHEN pt.hour = 0 THEN '10' ELSE pt.hour END as production_hrs"), 
                                            DB::raw("CASE WHEN pt.target_qty = 0 THEN pt.temp_target_qty ELSE pt.target_qty END as target_qty"), 'h.nth_hour', 'h.prod_qty', 
                                            DB::raw("'0' as daily_total")
                                            // 'dp.prod_qty as daily_total'
                                            )
                                    // ->join('daily_productions as dp', 'dp.id', 'h.daily_production_id')
                                    ->join('pt_sewing_daily_line_targets as pt', 'h.hr_line_id', 'pt.hr_line_id')
                                    ->where("h.production_date", $request->production_date)
                                    // ->where("h.hr_line_id", "pt.hr_line_id")
                                    ->where("pt.production_date", $request->production_date)
                                    // ->where("dp.status", "Out")
                                    ->whereIn("h.hr_line_id", $lineId)->get();
                    // dd($hourData);
                    $main = [];
    
                    $largestNthHour = 0;
    
                    collect($hourData)->groupBy(['hr_line_id', 'nth_hour'])->map(function($lineQ, $lk) use (&$main, &$largestNthHour) {
                        $main[$lk] = [];
                        
                        collect($lineQ)->map(function($hQ, $hk) use (&$main, $lk, &$largestNthHour) {
                            $main[$lk]['hours'][$hk] = $hQ->sum('prod_qty');
                            $main[$lk]['production_hours'] = (int)$hQ->first()->production_hrs;
                            $main[$lk]['target_quantity'] = (int)$hQ->first()->target_qty;
                            $maxNthHrOnThisItr = $hQ->max('nth_hour');
                            if ($largestNthHour < $maxNthHrOnThisItr) {
                                $largestNthHour = $maxNthHrOnThisItr;
                            }
    
                            return $hQ;
                        });
    
                        return $lineQ;
                    });
    
                    collect($main)->map(function($lineQ, $lineK) use (&$main, &$largestNthHour) {
                        $main[$lineK]['total_production'] = collect($lineQ['hours'])->sum();
                        $main[$lineK]['balance_production'] = $main[$lineK]['target_quantity'] - $main[$lineK]['total_production'];
                        $main[$lineK]['average_target'] = round($main[$lineK]['target_quantity'] / $main[$lineK]['production_hours']);
                        $lastHour = array_key_last($main[$lineK]['hours']); // entryed hours
                
                        if ($lastHour >= $main[$lineK]['production_hours']) {
                            $main[$lineK]['current_target'] = $main[$lineK]['balance_production'];
                            if ($largestNthHour < $lastHour) {
                                $largestNthHour = $lastHour;
                            }
                        } else {
                            $main[$lineK]['current_target'] = round($main[$lineK]['balance_production']/($main[$lineK]['production_hours'] - $lastHour));
                            
                            if ($largestNthHour < $main[$lineK]['production_hours']) {
                                $largestNthHour = $main[$lineK]['production_hours'];
                            }
                        }
                    });
        
                    $data['lines'] = collect(line_by_id())->pluck('hr_line_name', 'hr_line_id');
        
                    $data['value'] = $main;
                    $data['largest_nth_hour'] = intval($largestNthHour);
                    $data['type'] = 'success';
                 
                } catch (\Throwable $e) {
                    // dd($e->getMessage());
                    Log::debug($e->getMessage());
        
                    $data['message'] = "Something went wrong while generating report. Please try later. Thank you.";
                }
            } else {
                // try {
                    $queryDailyLine = DailyLineTarget::select('id', 'hr_line_id', 'hour', 'target_qty', 'temp_target_qty', 'hr_floor_id')
                            ->where('production_date', $request->production_date)->where('hr_unit_id', $request->unit_id);
    
                    if($request->floor_id != 'all') {
                        $queryDailyLine->where('hr_floor_id', $request->floor_id);
                    }
    
                    $dailyLineTarget = $queryDailyLine->get();
    
                    $data['daily_target'] = $queryDailyLine->get()->keyBy('hr_line_id')->groupBy('hr_floor_id', true);
                    
                    // $lineId = collect($dailyLineTarget)->pluck('hr_line_id');
                    $lineId = collect($dailyLineTarget)->pluck('hr_line_id');
                    $hourData = DB::table('hourly_production_outputs as h')
                                    ->select('h.production_date', 'pt.hr_unit_id as prod_unit_id', 'pt.hr_floor_id', 'h.hr_line_id', 
                                    DB::raw("CASE WHEN pt.hour = 0 THEN '10' ELSE pt.hour END as production_hrs"), 
                                    DB::raw("CASE WHEN pt.target_qty = 0 THEN pt.temp_target_qty ELSE pt.target_qty END as target_qty"), 
                                    'h.nth_hour', 'h.prod_qty', 
                                    DB::raw("'0' as daily_total"),
                                    'dp.stl_id', 
                                    // 'dp.prod_qty as daily_total'
                                    )
                                    ->join('daily_productions as dp', 'dp.id', 'h.daily_production_id')
                                    ->join('pt_sewing_daily_line_targets as pt', 'h.hr_line_id', 'pt.hr_line_id')
                                    ->where("h.production_date", $request->production_date)
                                    // ->where("dp.status", "Out")
                                    ->where("pt.production_date", $request->production_date)
                                    ->whereIn("h.hr_line_id", $lineId)->get();

                    $styleIds = $hourData->pluck('stl_id')->unique()->toArray();

                    $styleInfos = DB::table("mr_style as s")->select("s.stl_id", "s.stl_no", "s.stl_smv", "s.production_smv", "s.unit_wise_stl_smv", "s.unit_wise_production_smv", "s.ie_unit_id", "s.unit_id", "t.prd_type_name", "b.b_shortname")
                        ->leftJoin("mr_product_type as t", "t.prd_type_id", "s.prd_type_id")
                        ->leftJoin("mr_buyer as b", "b.b_id", "s.mr_buyer_b_id")
                        ->whereIn("stl_id", $styleIds)
                        ->get()->keyBy('stl_id');

                    // dd($styleInfos);

                    $main = [];
                    $largestNthHour = 0;
                    collect($hourData)->map(function($hData) use ($styleInfos) {
                        // dd($styleInfos, $hData->stl_id);
                        $hData->style_no = isset($styleInfos[$hData->stl_id]) && isset($styleInfos[$hData->stl_id]->stl_no) ? $styleInfos[$hData->stl_id]->stl_no : '';
                        $hData->smv = isset($styleInfos[$hData->stl_id]) && isset($styleInfos[$hData->stl_id]->production_smv) && (int)$styleInfos[$hData->stl_id]->production_smv > 0 ? $styleInfos[$hData->stl_id]->production_smv : $styleInfos[$hData->stl_id]->stl_smv;
                        $hData->buyer = isset($styleInfos[$hData->stl_id]) && isset($styleInfos[$hData->stl_id]->b_shortname) ? $styleInfos[$hData->stl_id]->b_shortname : '-';
                        $hData->prd_type_name = isset($styleInfos[$hData->stl_id]) && isset($styleInfos[$hData->stl_id]->prd_type_name) ? $styleInfos[$hData->stl_id]->prd_type_name : '-';
                        
                        return $hData;
                    })->groupBy(['hr_floor_id', 'hr_line_id', 'nth_hour', 'stl_id'])->map(function($floorQ, $fk) use (&$main, $largestNthHour) {
                       
                        collect($floorQ)->map(function($lineQ, $lk) use (&$main, $fk, &$largestNthHour) {
                          
                            collect($lineQ)->map(function($hQ, $hk) use (&$main, $fk, $lk, &$largestNthHour) {
                                dd($hQ);
                                // if (isset($styleInfos[$hQ->stl_id])) {
                                //     dd($styleInfos[$hQ->stl_id]);
                                // }
                                // $main[$fk][$lk]->style = $styleInfos[$hQ->stl_id] ? $styleInfos[$hQ->stl_id]->stl_no : '-'; 
                                $main[$fk][$lk]['line_id'] = $lk;
                                $main[$fk][$lk]['hours'][$hk] = $hQ->sum('prod_qty');
                                $main[$fk][$lk]['production_hours'] = (int)$hQ->first()->production_hrs;
                                $main[$fk][$lk]['target_quantity'] = (int)$hQ->first()->target_qty;
                                
                                $maxNthHrOnThisItr = $hQ->max('nth_hour');
                                if ($largestNthHour < $maxNthHrOnThisItr) {
                                    $largestNthHour = $maxNthHrOnThisItr;
                                }
                                return $hQ;
                            });
                            return $lineQ;
                        });
                        return $floorQ;
                    });

                    dd($styleInfos, $main, $hourData);
    
    
                    collect($main)->map(function($floorQ, $floorK) use (&$main, &$largestNthHour) {
                        collect($floorQ)->map(function($lineQ, $lineK) use (&$main, &$largestNthHour, $floorK) {
                            $main[$floorK][$lineK]['total_production'] = collect($lineQ['hours'])->sum();
                            $main[$floorK][$lineK]['balance_production'] = $main[$floorK][$lineK]['target_quantity'] - $main[$floorK][$lineK]['total_production'];
                            $main[$floorK][$lineK]['average_target'] = round($main[$floorK][$lineK]['target_quantity'] / $main[$floorK][$lineK]['production_hours']);
                            $lastHour = array_key_last($main[$floorK][$lineK]['hours']); // entryed hours
                    
                            if ($lastHour >= $main[$floorK][$lineK]['production_hours']) {
                                $main[$floorK][$lineK]['current_target'] = $main[$floorK][$lineK]['balance_production'];
                                
                                if ($largestNthHour < $lastHour) {
                                    $largestNthHour = $lastHour;
                                }
                            } else {
                                $main[$floorK][$lineK]['current_target'] = round($main[$floorK][$lineK]['balance_production']/($main[$floorK][$lineK]['production_hours'] - $lastHour));
                                
                                if ($largestNthHour < $main[$floorK][$lineK]['production_hours']) {
                                    $largestNthHour = $main[$floorK][$lineK]['production_hours'];
                                }
                            }
                        });
                    });
    
                    collect($main)->map(function($floorQ, $floorK) use (&$main) {
                        collect($floorQ)->map(function($lineQ, $lineK) use (&$main, $floorK) {
                            collect($lineQ['hours'])->map(function($hrs, $hk) use (&$main, $floorK, $lineK) {
                                $main[$floorK][$lineK]['_hours'][$hk]['value'] = $hrs;
                                $main[$floorK][$lineK]['_hours'][$hk]['class'] = $hrs;
                                if ($main[$floorK][$lineK]['average_target'] < $hrs) {
                                    $main[$floorK][$lineK]['_hours'][$hk]['class'] = 'table-success';
                                } else {
                                    $main[$floorK][$lineK]['_hours'][$hk]['class'] = 'bg-danger text-warning font-weight-bold';
                                }
                            });
                        });
                    });
             
                    $head = [];
                    for ($i=0; $i <= $largestNthHour; $i++) { 
                        $head[$i] = $i;
                    }
         
                    $summary = [];
                    $summary['hours'] = collect($main)->map(function($q)use($head){
                        $qHour = array_column($q, 'hours');
                        return collect($head)->map(function($h)use($qHour){
                            return collect($qHour)->sum($h)??0;
                        });
                    });
    
                    $summary['target_qty'] = collect($data['daily_target'])->map(function ($q) {
                        return $q->sum('target_qty');
                    });
    
                    $summary['total_target_qty'] = collect($summary['target_qty'])->sum();
    
                    $summary['total_production'] = collect($main)->map(function($q, $k) {
                        return collect($q)->sum('total_production');
                    });
    
                    $summary['balance_production'] = collect($main)->map(function($q, $k) {
                        return collect($q)->sum('balance_production');
                    });
                    $summary['total_hours'] = collect($head)->map(function($h) use ($summary) {
                        return collect($summary['hours'])->sum($h);
                    });
                    $summary['total_total_production'] = collect($summary['total_production'])->sum();
                    $summary['total_balance_productions'] = collect($summary['balance_production'])->sum();
                  
                    $data['lines'] = collect(line_by_id())->pluck('hr_line_name', 'hr_line_id');
                    $data['summary'] = $summary;
                    $data['value'] = $main;
                    // dd($main);
                    $data['largest_nth_hour'] = intval($largestNthHour);
                    $data['type'] = 'success';
    
                // } catch (\Throwable $e) {
                //     Log::debug($e->getMessage());
        
                //     $data['message'] = "Something went worng while generating report. Please try later. Thank you.";
                // }
                
            }
        } else {
            if ($request->floor_id != 'all') {
                try {
                    $queryDailyLine = DailyLineTarget::select('id', 'hr_line_id', 'hour', 'target_qty', 'temp_target_qty')
                        ->where('production_date', $request->production_date)->where('hr_unit_id', $request->unit_id);
                    if($request->floor_id != 'all') {
                        $queryDailyLine->where('hr_floor_id', $request->floor_id);
                    } 
                    $dailyLineTarget = $queryDailyLine->get();
                    
                    $data['daily_target'] = $dailyLineTarget->keyBy('hr_line_id')->toArray();
                    
                    $prodData = [];
    
                    $lineId = collect($dailyLineTarget)->pluck('hr_line_id');
                    $hourData = DB::table('hourly_production_outputs as h')
                                    ->select('h.production_date', 'dp.prod_unit_id', 'pt.hr_floor_id', 'h.hr_line_id', DB::raw("CASE WHEN pt.hour = 0 THEN '10' ELSE pt.hour END as production_hrs"), DB::raw("CASE WHEN pt.target_qty = 0 THEN pt.temp_target_qty ELSE pt.target_qty END as target_qty"), 'h.nth_hour', 'h.prod_qty', 'dp.prod_qty as daily_total')
                                    ->join('daily_productions as dp', 'dp.id', 'h.daily_production_id')
                                    ->join('pt_sewing_daily_line_targets as pt', 'pt.id', 'dp.pt_daily_line_target_id')
                                    ->where("h.production_date", $request->production_date)
                                    ->where("dp.status", "Out")
                                    ->whereIn("h.hr_line_id", $lineId)->get();
    
                    $main = [];
    
                    $largestNthHour = 0;
    
                    collect($hourData)->groupBy(['hr_line_id', 'nth_hour'])->map(function($lineQ, $lk) use (&$main, &$largestNthHour) {
                        $main[$lk] = [];
                        
                        collect($lineQ)->map(function($hQ, $hk) use (&$main, $lk, &$largestNthHour) {
                            $main[$lk]['hours'][$hk] = $hQ->sum('prod_qty');
                            $main[$lk]['production_hours'] = (int)$hQ->first()->production_hrs;
                            $main[$lk]['target_quantity'] = (int)$hQ->first()->target_qty;
                            $maxNthHrOnThisItr = $hQ->max('nth_hour');
                            if ($largestNthHour < $maxNthHrOnThisItr) {
                                $largestNthHour = $maxNthHrOnThisItr;
                            }
    
                            return $hQ;
                        });
    
                        return $lineQ;
                    });
    
                    collect($main)->map(function($lineQ, $lineK) use (&$main, &$largestNthHour) {
                        $main[$lineK]['total_production'] = collect($lineQ['hours'])->sum();
                        $main[$lineK]['balance_production'] = $main[$lineK]['target_quantity'] - $main[$lineK]['total_production'];
                        $main[$lineK]['average_target'] = round($main[$lineK]['target_quantity'] / $main[$lineK]['production_hours']);
                        $lastHour = array_key_last($main[$lineK]['hours']); // entryed hours
                
                        if ($lastHour >= $main[$lineK]['production_hours']) {
                            $main[$lineK]['current_target'] = $main[$lineK]['balance_production'];
                            if ($largestNthHour < $lastHour) {
                                $largestNthHour = $lastHour;
                            }
                        } else {
                            $main[$lineK]['current_target'] = round($main[$lineK]['balance_production']/($main[$lineK]['production_hours'] - $lastHour));
                            
                            if ($largestNthHour < $main[$lineK]['production_hours']) {
                                $largestNthHour = $main[$lineK]['production_hours'];
                            }
                        }
                    });
        
                    $data['lines'] = collect(line_by_id())->pluck('hr_line_name', 'hr_line_id');
        
                    $data['value'] = $main;
                    $data['largest_nth_hour'] = intval($largestNthHour);
                    $data['type'] = 'success';
                 
                } catch (\Throwable $e) {
                    // dd($e->getMessage());
                    Log::debug($e->getMessage());
        
                    $data['message'] = "Something went worng while generating report. Please try later. Thank you.";
                }
            } else {
                try {
                    $queryDailyLine = DailyLineTarget::select('id', 'hr_line_id', 'hour', 'target_qty', 'temp_target_qty', 'hr_floor_id')
                            ->where('production_date', $request->production_date)->where('hr_unit_id', $request->unit_id);
    
                    if($request->floor_id != 'all') {
                        $queryDailyLine->where('hr_floor_id', $request->floor_id);
                    }
    
                    $dailyLineTarget = $queryDailyLine->get();
    
                    $data['daily_target'] = $queryDailyLine->get()->keyBy('hr_line_id')->groupBy('hr_floor_id', true);
                    
                    $lineId = collect($dailyLineTarget)->pluck('hr_line_id');
                    $hourData = DB::table('hourly_production_outputs as h')
                                    ->select('h.production_date', 'dp.prod_unit_id', 'pt.hr_floor_id', 'h.hr_line_id', DB::raw("CASE WHEN pt.hour = 0 THEN '10' ELSE pt.hour END as production_hrs"), DB::raw("CASE WHEN pt.target_qty = 0 THEN pt.temp_target_qty ELSE pt.target_qty END as target_qty"), 'h.nth_hour', 'h.prod_qty', 'dp.prod_qty as daily_total')
                                    ->join('daily_productions as dp', 'dp.id', 'h.daily_production_id')
                                    ->join('pt_sewing_daily_line_targets as pt', 'pt.id', 'dp.pt_daily_line_target_id')
                                    ->where("h.production_date", $request->production_date)
                                    ->where("dp.status", "Out")
                                    ->whereIn("h.hr_line_id", $lineId)->get();
                    $main = [];
                    $largestNthHour = 0;
                    collect($hourData)->groupBy(['hr_floor_id', 'hr_line_id', 'nth_hour'])->map(function($floorQ, $fk) use (&$main, $largestNthHour) {
                       
                        collect($floorQ)->map(function($lineQ, $lk) use (&$main, $fk, &$largestNthHour) {
                          
                            collect($lineQ)->map(function($hQ, $hk) use (&$main, $fk, $lk, &$largestNthHour) {
                                $main[$fk][$lk]['line_id'] = $lk;
                                $main[$fk][$lk]['hours'][$hk] = $hQ->sum('prod_qty');
                                $main[$fk][$lk]['production_hours'] = (int)$hQ->first()->production_hrs;
                                $main[$fk][$lk]['target_quantity'] = (int)$hQ->first()->target_qty;
                                
                                $maxNthHrOnThisItr = $hQ->max('nth_hour');
                                if ($largestNthHour < $maxNthHrOnThisItr) {
                                    $largestNthHour = $maxNthHrOnThisItr;
                                }
                                return $hQ;
                            });
                            return $lineQ;
                        });
                        return $floorQ;
                    });
    
    
                    collect($main)->map(function($floorQ, $floorK) use (&$main, &$largestNthHour) {
                        collect($floorQ)->map(function($lineQ, $lineK) use (&$main, &$largestNthHour, $floorK) {
                            $main[$floorK][$lineK]['total_production'] = collect($lineQ['hours'])->sum();
                            $main[$floorK][$lineK]['balance_production'] = $main[$floorK][$lineK]['target_quantity'] - $main[$floorK][$lineK]['total_production'];
                            $main[$floorK][$lineK]['average_target'] = round($main[$floorK][$lineK]['target_quantity'] / $main[$floorK][$lineK]['production_hours']);
                            $lastHour = array_key_last($main[$floorK][$lineK]['hours']); // entryed hours
                    
                            if ($lastHour >= $main[$floorK][$lineK]['production_hours']) {
                                $main[$floorK][$lineK]['current_target'] = $main[$floorK][$lineK]['balance_production'];
                                
                                if ($largestNthHour < $lastHour) {
                                    $largestNthHour = $lastHour;
                                }
                            } else {
                                $main[$floorK][$lineK]['current_target'] = round($main[$floorK][$lineK]['balance_production']/($main[$floorK][$lineK]['production_hours'] - $lastHour));
                                
                                if ($largestNthHour < $main[$floorK][$lineK]['production_hours']) {
                                    $largestNthHour = $main[$floorK][$lineK]['production_hours'];
                                }
                            }
                        });
                    });
    
                    collect($main)->map(function($floorQ, $floorK) use (&$main) {
                        collect($floorQ)->map(function($lineQ, $lineK) use (&$main, $floorK) {
                            collect($lineQ['hours'])->map(function($hrs, $hk) use (&$main, $floorK, $lineK) {
                                $main[$floorK][$lineK]['_hours'][$hk]['value'] = $hrs;
                                $main[$floorK][$lineK]['_hours'][$hk]['class'] = $hrs;
                                if ($main[$floorK][$lineK]['average_target'] < $hrs) {
                                    $main[$floorK][$lineK]['_hours'][$hk]['class'] = 'table-success';
                                } else {
                                    $main[$floorK][$lineK]['_hours'][$hk]['class'] = 'bg-danger text-warning font-weight-bold';
                                }
                            });
                        });
                    });
             
                    $head = [];
                    for ($i=0; $i <= $largestNthHour; $i++) { 
                        $head[$i] = $i;
                    }
         
                    $summary = [];
                    $summary['hours'] = collect($main)->map(function($q)use($head){
                        $qHour = array_column($q, 'hours');
                        return collect($head)->map(function($h)use($qHour){
                            return collect($qHour)->sum($h)??0;
                        });
                    });
    
                    $summary['target_qty'] = collect($data['daily_target'])->map(function ($q) {
                        return $q->sum('target_qty');
                    });
    
                    $summary['total_target_qty'] = collect($summary['target_qty'])->sum();
    
                    $summary['total_production'] = collect($main)->map(function($q, $k) {
                        return collect($q)->sum('total_production');
                    });
    
                    $summary['balance_production'] = collect($main)->map(function($q, $k) {
                        return collect($q)->sum('balance_production');
                    });
                    $summary['total_hours'] = collect($head)->map(function($h) use ($summary) {
                        return collect($summary['hours'])->sum($h);
                    });
                    $summary['total_total_production'] = collect($summary['total_production'])->sum();
                    $summary['total_balance_productions'] = collect($summary['balance_production'])->sum();
                  
                    $data['lines'] = collect(line_by_id())->pluck('hr_line_name', 'hr_line_id');
                    $data['summary'] = $summary;
                    $data['value'] = $main;
                    // dd($main);
                    $data['largest_nth_hour'] = intval($largestNthHour);
                    $data['type'] = 'success';
    
                } catch (\Throwable $e) {
                    Log::debug($e->getMessage());
        
                    $data['message'] = "Something went worng while generating report. Please try later. Thank you.";
                }
                
            }
        }
        // dd($data);
        return response()->json($data, $statusCode);
    }
}
