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
use Illuminate\Support\Facades\Log;
use App\Models\Hr\Floor;

class HourlyProductionStatusController extends Controller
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
    public function index(Request $request)
    {
        try {
            $data = [
                'units' => collect(unit_by_id())->whereIn('hr_unit_id', auth()->user()->unit_permissions())->whereIn('hr_unit_id', [1,2,3,8])->sortByDesc('hr_unit_name')->values(),
                'operation_types' => Operation::query()->select('opr_id', 'opr_name')->get(),
                'status' => ['in'=>'In', 'out'=>'Out'],
                'current_date' => now()->format('Y-m-d'),
                'floors' => collect(floor_by_id())->pluck('hr_floor_name', 'hr_floor_id')
            ];
            if(isset($request->unit_id)){
                $data['unit_id'] = $request->unit_id??1;
            }
        
            return view('production.hourly-production-report.index', compact('data'));
        } catch (\Exception $exception) {

            toastr()->error($exception->getMessage());
            return redirect()->back();
        }
    }

    public function getHourlyProductionData(Request $request)
    {
        $statusCode = 200;
        $data['type'] = 'error';
        // dd($request->all());
        if ($request->floor_id != 'all') {
            try {
                $queryDailyLine = DailyLineTarget::select('id', 'hr_line_id', 'hour', 'target_qty')
                    ->where('production_date', $request->production_date)->where('hr_unit_id', $request->unit_id);
                if($request->floor_id != 'all') {
                    $queryDailyLine->where('hr_floor_id', $request->floor_id);
                } 
                $dailyLineTarget = $queryDailyLine->get();
                
                $data['daily_target'] = $dailyLineTarget->keyBy('hr_line_id')->toArray();
                
                $prodData = [];

                $lineId = collect($dailyLineTarget)->pluck('hr_line_id');
                $hourData = DB::table('hourly_production_outputs as h')
                                ->select('h.production_date', 'dp.prod_unit_id', 'pt.hr_floor_id', 'h.hr_line_id', 'pt.hour as production_hrs', 'pt.target_qty', 'h.nth_hour', 'h.prod_qty', 'dp.prod_qty as daily_total')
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
                Log::debug($e->getMessage());
    
                $data['message'] = "Something went worng while generating report. Please try later. Thank you.";
            }
        } else {
            try {
                $queryDailyLine = DailyLineTarget::select('id', 'hr_line_id', 'hour', 'target_qty', 'hr_floor_id')
                        ->where('production_date', $request->production_date)->where('hr_unit_id', $request->unit_id);

                if($request->floor_id != 'all') {
                    $queryDailyLine->where('hr_floor_id', $request->floor_id);
                }

                $dailyLineTarget = $queryDailyLine->get();

                $data['daily_target'] = $queryDailyLine->get()->keyBy('hr_line_id')->groupBy('hr_floor_id', true);
                
                $lineId = collect($dailyLineTarget)->pluck('hr_line_id');
                $hourData = DB::table('hourly_production_outputs as h')
                                ->select('h.production_date', 'dp.prod_unit_id', 'pt.hr_floor_id', 'h.hr_line_id', 'pt.hour as production_hrs', 'pt.target_qty', 'h.nth_hour', 'h.prod_qty', 'dp.prod_qty as daily_total')
                                ->join('daily_productions as dp', 'dp.id', 'h.daily_production_id')
                                ->join('pt_sewing_daily_line_targets as pt', 'pt.id', 'dp.pt_daily_line_target_id')
                                ->where("h.production_date", $request->production_date)
                                ->where("dp.status", "Out")
                                ->whereIn("h.hr_line_id", $lineId)->get();
                $main = [];
                $largestNthHour = 0;
                collect($hourData)->groupBy(['hr_floor_id', 'hr_line_id', 'nth_hour'])->map(function($floorQ, $fk) use (&$main, $largestNthHour) {
                    // $main[$fk] = [];
                    collect($floorQ)->map(function($lineQ, $lk) use (&$main, $fk, &$largestNthHour) {
                        // $main[$fk][$lk] = [];
                        collect($lineQ)->map(function($hQ, $hk) use (&$main, $fk, $lk, &$largestNthHour) {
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
                            // return $hrs;
                        });
                        // return $lineQ;
                    });
                    // return $floorQ;
                });
                // dd($main);
                // dd($largestNthHour);
                // 
                $head = [];
                for ($i=0; $i <= $largestNthHour; $i++) { 
                    $head[$i] = $i;
                }
                // dd($head);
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
                $data['largest_nth_hour'] = intval($largestNthHour);
                $data['type'] = 'success';

                // dd($main);

                // $prodData = [];
                // $largestNthHour = [];
                // $largest_nth_hour = 0;
                // foreach($data['daily_target'] as $floor => $dailyTarget) {
                //     $dailyTarget = $dailyTarget->toArray();
                //     $lineId = collect($dailyTarget)->pluck('hr_line_id')->toArray();
                    
                //     $hourlyOutputs = DB::table('hourly_production_outputs as h')
                //         ->select('h.*', 'dp.prod_qty as daily_production_qty', 'dp.status', 'dp.pt_daily_line_target_id', DB::raw("$floor as hr_floor_id"))
                //         ->join('daily_productions as dp', 'h.daily_production_id', 'dp.id')
                //         ->whereIn('h.hr_line_id', $lineId)
                //         ->where('dp.prod_unit_id', $request->unit_id)
                //         ->where('h.production_date', $request->production_date)
                //         ->where('dp.status', 'Out')
                //         ->get();

                //     $hourlyOutputGrpByLineId = collect($hourlyOutputs)
                //                                     ->keyBy('nth_hour')
                //                                     ->groupBy('hr_line_id', true);
                    
                //     $prodData[$floor] = $hourlyOutputGrpByLineId;

                //     $largestNthHour[$floor] = 0;

                //     $t = collect($dailyTarget)->values()[0];
                
                //     if (intval($t['hour']) > $largestNthHour[$floor]) {
                //         $largestNthHour[$floor] = $t['hour'];
                //     }

                //     if (intval($t['hour'] > $largest_nth_hour)) {
                //         $largest_nth_hour = intval($t['hour']);
                //     }

                //     $totalProd = [];
                //     $processedData = [];
                // }
                
                // $totalProd = [];
                
                // foreach ($prodData as $floorId => $prod) {
                //     $totalProd[$floorId] = [];
                    
                //     foreach($prod as $lineId => $hours) {
                        
                //         $totalProd[$floorId][$lineId] = 0;
                //         foreach ($hours as $nthHrs => $hourly) {
                //             $hourly = collect($hourly)->toArray();

                //             if ($hourly['nth_hour'] > $largestNthHour[$floorId]) {
                //                 $largestNthHour[$floorId] = $hourly['nth_hour'];
                //             }
        
                //             $totalProd[$floorId][$lineId] += $hourly['prod_qty'];
                            
                //         }                    
                //     }
                // }

                // $data['lines'] = collect(line_by_id())->pluck('hr_line_name', 'hr_line_id');
                // $data['floors'] = collect(floor_by_id())->pluck('hr_floor_name', 'hr_floor_id');
                // $data['value'] = $prodData;
                // $data['largest_nth_hour'] = $largest_nth_hour;
                // $data['total_prod'] = $totalProd;
                // $data['type'] = 'success';
            } catch (\Throwable $e) {
                Log::debug($e->getMessage());
    
                $data['message'] = "Something went worng while generating report. Please try later. Thank you.";
            }
            
        }
        

        return response()->json($data, $statusCode);
    }
}
