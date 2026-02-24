<?php

namespace App\Http\Controllers\ProductionTracking;

use Carbon\Carbon;
use App\Models\Hr\Floor;
use Illuminate\Http\Request;
use App\Models\Merch\Operation;
use App\Models\Merch\PoSizeQty;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Models\ProductionTracking\HourlyProductionOutput;
use App\Models\ProductionTracking\Sewing\DailyLineTarget;
use App\Models\ProductionTracking\Sewing\DailyProduction;
use App\Services\ProductionTracking\DailyProductionListService;
use App\Services\ProductionTracking\HourlyProductionOutputService;
use App\Http\Requests\ProductionTracking\HourlyProductionOutputRequest;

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
                'units' => collect(unit_by_id())->whereIn('hr_unit_id', auth()->user()->unit_permissions())->whereIn('hr_unit_id', [1,2,3])->sortByDesc('hr_unit_name')->values(),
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

                array_unshift($floors, ['value' => 'all', 'label' => 'All Floor']);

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

    public function indexForTV(Request $request)
    {
        try {
            $data = [
                'units' => collect(unit_by_id())->whereIn('hr_unit_id', auth()->user()->unit_permissions())->whereIn('hr_unit_id', [1,2,3])->sortByDesc('hr_unit_name')->values(),
                'operation_types' => Operation::query()->select('opr_id', 'opr_name')->get(),
                'status' => ['in' => 'In', 'out' => 'Out'],
                'current_date' => now()->format('Y-m-d'),
                'floors' => collect(floor_by_id())->pluck('hr_floor_name', 'hr_floor_id'),
                'floors_n_lines' => [
                    '1' => $this->_getUnitWiseFloorsNLines(1),
                    '2' => $this->_getUnitWiseFloorsNLines(2),
                    '3' => $this->_getUnitWiseFloorsNLines(3)
                ],
                

            ];
            if(isset($request->unit_id)){
                $data['unitId'] = $request->unit_id ?? (auth()->user()->unit_permissions()[0]??1);
            }else{
                $data['unitId'] = auth()->user()->employee->as_unit_id??(auth()->user()->unit_permissions()[0]??1);
            }
            
            return view('production.hourly-production-report.index-for-tv', compact('data'));
        } catch (\Exception $exception) {

            toastr()->error($exception->getMessage());
            return redirect()->back();
        }
    }

    public function rtpIndex()
    {
        $data = [];
        $data['units'] = DB::table('hr_unit')->select('hr_unit_id', 'hr_unit_short_name')->whereIn('hr_unit_id', [1,2,3])->get()->toArray();
        $data['floors'] = DB::table('hr_floor')
                                ->distinct()
                                ->select('hr_floor.hr_floor_name', 'hr_floor.hr_floor_id', 'hr_floor.hr_floor_unit_id')
                                ->join('hr_line', 'hr_line.hr_line_floor_id', 'hr_floor.hr_floor_id')
                                ->whereIn('hr_floor.hr_floor_unit_id', [1,2,3])
                                ->where('hr_line.opr_id', 2)
                                ->get()->groupBy('hr_floor_unit_id')->toArray();
        $data['current_date'] = Carbon::now()->format('Y-m-d');

        return view('production.hourly-production-report.rtp-index', compact('data'));
    }

    public function rtpDetails(Request $request)
    {
        $isAllReport = false;
        if (!$request->has('floor') || $request->floor == 'all') {
            $isAllReport = true;
        }

        $data = $this->_hourlyProductionDetails($request);

        $data['is_all_report'] = $isAllReport;
        $data['floors'] = collect(floor_by_id())->pluck('hr_floor_name', 'hr_floor_id');
        $data['lines'] = collect(line_by_id())->pluck('hr_line_name', 'hr_line_id');
        $data['production_date'] = Carbon::parse($request->date)->format('Y-m-d');

        return view('production.hourly-production-report.rtp-details', compact('data'));
    }

    private function _hourlyProductionDetails(Request $request)
    {
        if (!$request->has('floor') || $request->floor == '' || is_null($request->floor)) {
            $request->floor = 'all';
        }

        if ($request->has('new') && $request->new == true) {
            if ($request->floor != 'all') {
                try {
                    $queryDailyLine = DailyLineTarget::select('id', 'hr_line_id', 'hour', 'target_qty', 'temp_target_qty')
                                                        ->where('production_date', $request->date)->where('hr_unit_id', $request->unit_id);
                    
                    $queryDailyLine->where('hr_floor_id', $request->floor);
                    
                    $dailyLineTarget = $queryDailyLine->get();
                    
                    $data['daily_target'] = $dailyLineTarget->keyBy('hr_line_id')->toArray();
                    
                    $prodData = [];
    
                    $lineId = collect($dailyLineTarget)->pluck('hr_line_id');
                    $hourData = DB::table('hourly_production_outputs as h')
                                    ->select('h.production_date', 'pt.hr_unit_id as prod_unit_id', 'pt.hr_floor_id', 'h.hr_line_id', 
                                            DB::raw("CASE WHEN pt.hour = 0 THEN '10' ELSE pt.hour END as production_hrs"), 
                                            DB::raw("CASE WHEN pt.target_qty = 0 THEN pt.temp_target_qty ELSE pt.target_qty END as target_qty"), 
                                            'h.nth_hour', 'h.prod_qty', 
                                            DB::raw("'0' as daily_total")
                                            // 'dp.prod_qty as daily_total'
                                            )
                                    // ->join('daily_productions as dp', 'dp.id', 'h.daily_production_id')
                                    ->join('pt_sewing_daily_line_targets as pt', 'h.hr_line_id', 'pt.hr_line_id')
                                    ->where("h.production_date", $request->date)
                                    // ->where("dp.status", "Out")
                                    ->where("pt.production_date", $request->date)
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
    
                    return $data;
                } catch (\Throwable $e) {
                    // dd($e->getMessage());
                    Log::debug($e->getMessage());
        
                    $data['message'] = "Something went worng while generating report. Please try later. Thank you.";
                }
            } else {
                try {
                    // DB::connection()->enableQueryLog();
                    $queryDailyLine = DailyLineTarget::select('id', 'hr_line_id', 'hour', 'target_qty', 'temp_target_qty', 'hr_floor_id')
                                                        ->where('production_date', $request->date)->where('hr_unit_id', $request->unit_id);
                    if($request->floor != 'all') {
                        $queryDailyLine->where('hr_floor_id', $request->floor);
                    }
    
                    $dailyLineTarget = $queryDailyLine->get();
                    // $x = DB::getQueryLog();
                    // dd($dailyLineTarget);
    
                    $data['daily_target'] = $queryDailyLine->get()->keyBy('hr_line_id')->groupBy('hr_floor_id', true);
                    
                    $lineId = collect($dailyLineTarget)->pluck('hr_line_id');
                    $hourData = DB::table('hourly_production_outputs as h')
                                    ->select('h.production_date', 'pt.hr_unit_id as prod_unit_id', 'pt.hr_floor_id', 'h.hr_line_id', 
                                                DB::raw("CASE WHEN pt.hour = 0 THEN '10' ELSE pt.hour END as production_hrs"), 
                                                DB::raw("CASE WHEN pt.target_qty = 0 THEN pt.temp_target_qty ELSE pt.target_qty END as target_qty"), 
                                                'h.nth_hour', 'h.prod_qty', 
                                                DB::raw("'0' as daily_total")
                                                // 'dp.prod_qty as daily_total'
                                                )
                                    // ->join('daily_productions as dp', 'dp.id', 'h.daily_production_id')
                                    ->join('pt_sewing_daily_line_targets as pt', 'h.hr_line_id', 'pt.hr_line_id')
                                    ->where("h.production_date", $request->date)
                                    // ->where("dp.status", "Out")
                                    ->where("pt.production_date", $request->date)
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
    
                    return $data;
                } catch (\Throwable $e) {
                    Log::debug($e->getMessage());
        
                    $data['message'] = "Something went worng while generating report. Please try later. Thank you.";
                }
                
            }
        } else {
            if ($request->floor != 'all') {
                try {
                    $queryDailyLine = DailyLineTarget::select('id', 'hr_line_id', 'hour', 'target_qty', 'temp_target_qty')
                        ->where('production_date', $request->date)->where('hr_unit_id', $request->unit_id);
                    
                    $queryDailyLine->where('hr_floor_id', $request->floor);
                    
                    $dailyLineTarget = $queryDailyLine->get();
                    
                    $data['daily_target'] = $dailyLineTarget->keyBy('hr_line_id')->toArray();
                    
                    $prodData = [];
    
                    $lineId = collect($dailyLineTarget)->pluck('hr_line_id');
                    $hourData = DB::table('hourly_production_outputs as h')
                                    ->select('h.production_date', 'dp.prod_unit_id', 'pt.hr_floor_id', 'h.hr_line_id', DB::raw("CASE WHEN pt.hour = 0 THEN '10' ELSE pt.hour END as production_hrs"), DB::raw("CASE WHEN pt.target_qty = 0 THEN pt.temp_target_qty ELSE pt.target_qty END as target_qty"), 'h.nth_hour', 'h.prod_qty', 'dp.prod_qty as daily_total')
                                    ->join('daily_productions as dp', 'dp.id', 'h.daily_production_id')
                                    ->join('pt_sewing_daily_line_targets as pt', 'pt.id', 'dp.pt_daily_line_target_id')
                                    ->where("h.production_date", $request->date)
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
    
                    return $data;
                } catch (\Throwable $e) {
                    // dd($e->getMessage());
                    Log::debug($e->getMessage());
        
                    $data['message'] = "Something went worng while generating report. Please try later. Thank you.";
                }
            } else {
                try {
                    // DB::connection()->enableQueryLog();
                    $queryDailyLine = DailyLineTarget::select('id', 'hr_line_id', 'hour', 'target_qty', 'temp_target_qty', 'hr_floor_id')
                            ->where('production_date', $request->date)->where('hr_unit_id', $request->unit_id);
                    if($request->floor != 'all') {
                        $queryDailyLine->where('hr_floor_id', $request->floor);
                    }
    
                    $dailyLineTarget = $queryDailyLine->get();
                    // $x = DB::getQueryLog();
                    // dd($dailyLineTarget);
    
                    $data['daily_target'] = $queryDailyLine->get()->keyBy('hr_line_id')->groupBy('hr_floor_id', true);
                    
                    $lineId = collect($dailyLineTarget)->pluck('hr_line_id');
                    $hourData = DB::table('hourly_production_outputs as h')
                                    ->select('h.production_date', 'dp.prod_unit_id', 'pt.hr_floor_id', 'h.hr_line_id', DB::raw("CASE WHEN pt.hour = 0 THEN '10' ELSE pt.hour END as production_hrs"), DB::raw("CASE WHEN pt.target_qty = 0 THEN pt.temp_target_qty ELSE pt.target_qty END as target_qty"), 'h.nth_hour', 'h.prod_qty', 'dp.prod_qty as daily_total')
                                    ->join('daily_productions as dp', 'dp.id', 'h.daily_production_id')
                                    ->join('pt_sewing_daily_line_targets as pt', 'pt.id', 'dp.pt_daily_line_target_id')
                                    ->where("h.production_date", $request->date)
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
    
                    return $data;
                } catch (\Throwable $e) {
                    Log::debug($e->getMessage());
        
                    $data['message'] = "Something went worng while generating report. Please try later. Thank you.";
                }
                
            }
        }
    }

    public function getHourlyProductionData(Request $request)
    {
        // dd($request->all());
        $styles = collect(style_by_id());
        $statusCode = 200;
        $data['type'] = 'error';
      
        if (empty($request->floor_id)) {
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
                    $queryHourData = DB::table('hourly_production_outputs as h')
                                    ->select('h.production_date', 'pt.hr_unit_id as prod_unit_id', 'pt.hr_floor_id', 'h.hr_line_id','dp.stl_id',
                                            DB::raw("CASE WHEN pt.hour = 0 THEN '10' ELSE pt.hour END as production_hrs"), 
                                            DB::raw("CASE WHEN pt.target_qty = 0 THEN pt.temp_target_qty ELSE pt.target_qty END as target_qty"), 'h.nth_hour', 'h.prod_qty', 
                                            DB::raw("'0' as daily_total"),
                                            'l.serial as line_serial'
                                            // 'dp.prod_qty as daily_total'
                                            )
                                    ->join('daily_productions as dp', 'dp.id', 'h.daily_production_id')
                                    ->join('pt_sewing_daily_line_targets as pt', 'dp.pt_daily_line_target_id', 'pt.id')
                                    ->leftJoin("hr_line as l", "l.hr_line_id", "pt.hr_line_id")
                                    ->where("pt.opr_id", $request->opr_id)
                                    ->where("h.production_date", $request->production_date)
                                    // ->where("h.hr_line_id", "pt.hr_line_id")
                                    ->where("pt.production_date", $request->production_date)
                                    // ->where("dp.status", "Out")
                                    ->whereIn("h.hr_line_id", $lineId);
                    if(isset($request->shift) && $request->shift != '') {
                        $queryHourData->where('pt.shift', $request->shift);
                    }
                    $hourData = $queryHourData->orderBy("l.serial", 'asc')
                        ->get();
                    // dd($hourData);
                    $main = [];
    
                    $largestNthHour = 0;
    
                    collect($hourData)->groupBy(['hr_line_id', 'nth_hour'])->map(function($lineQ, $lk) use (&$main, &$largestNthHour, $styles) {
                        $main[$lk] = [];
                        
                        collect($lineQ)->map(function($hQ, $hk) use (&$main, $lk, &$largestNthHour, $styles) {

                            $styleInfo =  collect(collect($hQ)->unique('stl_id')->values()->all())->count('stl_id');
                            $main[$lk]['number_of_style'] = $styleInfo;
                            $style_id = (int)$hQ->first()->stl_id;
                            if((int)$hQ->first()->prod_unit_id == 1) {
                                    $style_number = substr($styles->get($style_id)['stl_no'] ?? '', 0, 5);
                            } else {
                                    $style_number = $styles->get($style_id)['stl_no'] ?? '';
                            }
                            $main[$lk]['style_id'] = $style_id;
                            $main[$lk]['style_number'] = $style_number;

                            $main[$lk]['line_id'] = $lk;
                            $main[$lk]['style_id'] = $lk;
                            $main[$lk]['style_name'] = $lk;
                            $main[$lk]['line_serial'] = (int)$hQ->first()->line_serial;
                            $main[$lk]['hours'][$hk] = $hQ->sum('prod_qty');
                            $main[$lk]['production_hours'] = (float)$hQ->first()->production_hrs;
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
                try {
                    // dd($request->all());
                    $queryDailyLine = DailyLineTarget::select('id', 'hr_line_id', 'hour', 'target_qty', 'temp_target_qty', 'hr_floor_id')
                            ->where('production_date', $request->production_date)->where('hr_unit_id', $request->unit_id)
                            ->where('opr_id', $request->opr_id);
    
                    if ($request->floor_id != 'all') {
                        $queryDailyLine->where('hr_floor_id', $request->floor_id);
                    }
                    if(isset($request->shift) && $request->shift != '') {
                        $queryDailyLine->where('shift', $request->shift);
                    }
                    $dailyLineTarget = $queryDailyLine->get();
    
                    $data['daily_target'] = $queryDailyLine->get()->keyBy('hr_line_id')->groupBy('hr_floor_id', true);
                    
                    // $lineId = collect($dailyLineTarget)->pluck('hr_line_id');
                    $lineId = collect($dailyLineTarget)->pluck('hr_line_id');
                    $queryHourData = DB::table('hourly_production_outputs as h')
                        ->select('h.production_date', 'pt.hr_unit_id as prod_unit_id', 'pt.hr_floor_id', 'pt.shift', 'h.hr_line_id', 'dp.stl_id',
                        DB::raw("CASE WHEN pt.hour = 0 THEN '10' ELSE pt.hour END as production_hrs"), 
                        DB::raw("CASE WHEN pt.target_qty = 0 THEN pt.temp_target_qty ELSE pt.target_qty END as target_qty"), 
                        'h.nth_hour', 'h.prod_qty', 
                        DB::raw("'0' as daily_total"),
                        'l.serial as line_serial'
                        // 'dp.prod_qty as daily_total'
                        )
                        ->join('daily_productions as dp', 'dp.id', 'h.daily_production_id')
                        ->join('pt_sewing_daily_line_targets as pt', 'dp.pt_daily_line_target_id', 'pt.id')
                        ->leftJoin("hr_line as l", "l.hr_line_id", "pt.hr_line_id")
                        ->where("h.production_date", $request->production_date)
                        ->where("pt.opr_id", $request->opr_id)
                        // ->where("dp.status", "Out")
                        ->where("pt.production_date", $request->production_date)
                        ->whereIn("h.hr_line_id", $lineId);
                    if(isset($request->shift) && $request->shift != '') {
                        $queryHourData->where('pt.shift', $request->shift);
                    }
                    $hourData = $queryHourData->orderBy("l.serial", 'asc')
                        ->get();
                    $maxNthHour = collect($hourData)->max('nth_hour')??0;
                    $main = [];
                    $largestNthHour = 0;
                    collect($hourData)->groupBy(['hr_floor_id', 'hr_line_id', 'nth_hour'])->map(function($floorQ, $fk) use (&$main, $largestNthHour, $styles) {
                       
                        collect($floorQ)->map(function($lineQ, $lk) use (&$main, $fk, &$largestNthHour, $styles ) {
                          
                            collect($lineQ)->map(function($hQ, $hk) use (&$main, $fk, $lk, &$largestNthHour, $styles) {
                                $styleInfo =  collect(collect($hQ)->unique('stl_id')->values()->all())->count('stl_id');
                                $main[$fk][$lk]['number_of_style'] = $styleInfo;
                                $style_id = (int)$hQ->first()->stl_id;
                                if((int)$hQ->first()->prod_unit_id == 1) {
                                        $style_number = substr($styles->get($style_id)['stl_no'] ?? '', 0, 5);
                                } else {
                                        $style_number = $styles->get($style_id)['stl_no'] ?? '';
                                }
                                $main[$fk][$lk]['style_id'] = $style_id;
                                $main[$fk][$lk]['style_number'] = $style_number;


                                $main[$fk][$lk]['line_id'] = $lk;
                                $main[$fk][$lk]['line_serial'] = (int)$hQ->first()->line_serial;
                                $main[$fk][$lk]['hours'][$hk] = $hQ->sum('prod_qty');
                                $main[$fk][$lk]['production_hours'] = (float)$hQ->first()->production_hrs;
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
    
                    // dd($main);
                    collect($main)->map(function($floorQ, $floorK) use (&$main, &$largestNthHour) {
                        collect($floorQ)->map(function($lineQ, $lineK) use (&$main, &$largestNthHour, $floorK) {
                            $main[$floorK][$lineK]['total_production'] = collect($lineQ['hours'])->sum();
                            $main[$floorK][$lineK]['balance_production'] = $main[$floorK][$lineK]['target_quantity'] - $main[$floorK][$lineK]['total_production'];
                            $main[$floorK][$lineK]['average_target'] = round($main[$floorK][$lineK]['target_quantity'] / $main[$floorK][$lineK]['production_hours']);
                            $main[$floorK][$lineK]['total_hours'] = count($main[$floorK][$lineK]['hours'])??0;
                            // dd($main[$floorK][$lineK]['total_hours'], $main[$floorK][$lineK]['hours']);
                            $dueTarget = ($main[$floorK][$lineK]['average_target']*$main[$floorK][$lineK]['total_hours']);
                            $lagsTarget = ($main[$floorK][$lineK]['average_target']*$main[$floorK][$lineK]['total_hours'])-$main[$floorK][$lineK]['total_production'];
                            $short_dev = 0;
                            if($lagsTarget > 0 && $dueTarget > 0) {
                                $short_dev = round(($lagsTarget/$dueTarget)*100, 2);
                            }
                            $main[$floorK][$lineK]['lags_target'] = $lagsTarget;
                            $main[$floorK][$lineK]['short_dev'] = $short_dev;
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
                                /*if ($main[$floorK][$lineK]['average_target'] < $hrs) {
                                    $main[$floorK][$lineK]['_hours'][$hk]['class'] = 'bg-success';
                                } else {
                                    $main[$floorK][$lineK]['_hours'][$hk]['class'] = 'bg-danger text-warning font-weight-bold';
                                }*/
                                if ($hrs >= 1.05 * $main[$floorK][$lineK]['average_target']) {
                                    $main[$floorK][$lineK]['_hours'][$hk]['class'] = 'bg-blue text-white font-weight-bold';
                                } elseif ($hrs >= $main[$floorK][$lineK]['average_target']) {
                                    $main[$floorK][$lineK]['_hours'][$hk]['class'] = 'bg-success text-white font-weight-bold';
                                } elseif ($hrs >= 0.9 * $main[$floorK][$lineK]['average_target']) {
                                    $main[$floorK][$lineK]['_hours'][$hk]['class'] = 'bg-yellow text-black font-weight-bold';
                                } else {
                                    $main[$floorK][$lineK]['_hours'][$hk]['class'] = 'bg-danger text-white font-weight-bold';
                                }
                            });
                        });
                    });
                    // dd($main);
             
                    $head = [];
                    $hourHead = [];
                    for ($i=0; $i <= $maxNthHour; $i++) { 
                        $head[$i] = $i;
                        if($i > 0) {
                            if($i == 5) {
                                // $hourHead['4.1'] = 'Break';
                                $hourHead[] = ['key'=> '4.1', 'label'=> 'Break'];
                            }
                            $hourHead[] = ['key'=> $i, 'label'=> $i];
                        }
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
                    $summary['short_dev'] = collect($main)->map(function($q, $k) {
                        return round(collect($q)->sum('short_dev'), 2);
                    });
                    $summary['lags_target'] = collect($main)->map(function($q, $k) {
                        return collect($q)->sum('lags_target');
                    });
                    $summary['total_hours'] = collect($head)->map(function($h) use ($summary) {
                        return collect($summary['hours'])->sum($h);
                    });
                    $summary['total_total_production'] = collect($summary['total_production'])->sum();
                    $summary['total_balance_productions'] = collect($summary['balance_production'])->sum();
                  
                    $lineIdArr = $lineId->toArray();
                    $data['lines'] = collect(line_by_id())->pluck('hr_line_name', 'hr_line_id')
                    ->map(function ($line, $k) use ($lineIdArr) {
                        // dump($line, $lineIdArr);
                        return in_array($k, $lineIdArr) ? $line : false;
                        // return in_array($line, $lineIdArr);
                    })->filter();
                    $data['floors'] = [];
                    if(isset($summary['target_qty'])) {
                        $floorIds = array_keys($summary['target_qty']->toArray());
                        $data['floors'] = collect(floor_by_id())->whereIn('hr_floor_id', $floorIds)->map(function($q){
                            return $q['hr_floor_name'];
                        });
                    }
                    $data['summary'] = $summary;
                    $data['value'] = $main;
                    $data['largest_nth_hour'] = intval($largestNthHour);
                    $data['hour_head'] = $hourHead;
                    // dd($summary);
                    $data['type'] = 'success';
                } catch (\Throwable $e) {
                    // dd($e->getMessage());
                    Log::debug($e->getMessage());
        
                    $data['message'] = "Something went wrong while generating report. Please try later. Thank you.";
                }
                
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
                                    ->select('h.production_date', 'dp.prod_unit_id', 'pt.hr_floor_id', 'h.hr_line_id','dp.stl_id', DB::raw("CASE WHEN pt.hour = 0 THEN '10' ELSE pt.hour END as production_hrs"), DB::raw("CASE WHEN pt.target_qty = 0 THEN pt.temp_target_qty ELSE pt.target_qty END as target_qty"), 'h.nth_hour', 'h.prod_qty', 'dp.prod_qty as daily_total', 'l.serial as line_serial')
                                    ->join('daily_productions as dp', 'dp.id', 'h.daily_production_id')
                                    ->join('pt_sewing_daily_line_targets as pt', 'pt.id', 'dp.pt_daily_line_target_id')
                                    ->leftJoin("hr_line as l", "l.hr_line_id", "pt.hr_line_id")
                                    ->where('pt.opr_id', $request->opr_id)
                                    ->where("h.production_date", $request->production_date)
                                    ->where("dp.status", "Out")
                                    ->whereIn("h.hr_line_id", $lineId)->orderBy("l.serial", 'asc')->get();
    
                    $main = [];
    
                    $largestNthHour = 0;
    
                    collect($hourData)->groupBy(['hr_line_id', 'nth_hour'])->map(function($lineQ, $lk) use (&$main, &$largestNthHour,$styles) {
                        $main[$lk] = [];
                        
                        collect($lineQ)->map(function($hQ, $hk) use (&$main, $lk, &$largestNthHour, $styles) {
                            $styleInfo =  collect(collect($hQ)->unique('stl_id')->values()->all())->count('stl_id');
                            $main[$lk]['number_of_style'] = $styleInfo;
                            $style_id = (int)$hQ->first()->stl_id;
                            if((int)$hQ->first()->prod_unit_id == 1) {
                                    $style_number = substr($styles->get($style_id)['stl_no'] ?? '', 0, 5);
                            } else {
                                    $style_number = $styles->get($style_id)['stl_no'] ?? '';
                            }
                            $main[$lk]['style_id'] = $style_id;
                            $main[$lk]['style_number'] = $style_number;

                            $main[$lk]['line_id'] = $lk;
                            $main[$lk]['line_serial'] = (int)$hQ->first()->line_serial;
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
                // dd($request->all());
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
                                    ->select('h.production_date','h.id', 'dp.prod_unit_id', 'pt.hr_floor_id', 'h.hr_line_id','dp.stl_id', DB::raw("CASE WHEN pt.hour = 0 THEN '10' ELSE pt.hour END as production_hrs"), DB::raw("CASE WHEN pt.target_qty = 0 THEN pt.temp_target_qty ELSE pt.target_qty END as target_qty"), 'h.nth_hour', 'h.prod_qty', 'dp.prod_qty as daily_total', 'l.serial as line_serial')
                                    ->join('daily_productions as dp', 'dp.id', 'h.daily_production_id')
                                    ->join('pt_sewing_daily_line_targets as pt', 'pt.id', 'dp.pt_daily_line_target_id')
                                    ->leftJoin("hr_line as l", "l.hr_line_id", "pt.hr_line_id")
                                    ->where('pt.opr_id', $request->opr_id)
                                    ->where("h.production_date", $request->production_date)
                                    ->where("dp.status", "Out")
                                    ->whereIn("h.hr_line_id", $lineId)
                                    ->orderBy("l.serial", 'asc')->get();

                    $main = [];
                    $largestNthHour = 0;
                    collect($hourData)->groupBy(['hr_floor_id', 'hr_line_id', 'nth_hour'])->map(function($floorQ, $fk) use (&$main, $largestNthHour, $styles) {
                        collect($floorQ)->map(function($lineQ, $lk) use (&$main, $fk, &$largestNthHour, $styles) {
                            collect($lineQ)->map(function($hQ, $hk) use (&$main, $fk, $lk, &$largestNthHour, $styles) {
                                $styleInfo =  collect(collect($hQ)->unique('stl_id')->values()->all())->count('stl_id');
                                $main[$fk][$lk]['number_of_style'] = $styleInfo;
                                $style_id = (int)$hQ->first()->stl_id;
                                if((int)$hQ->first()->prod_unit_id == 1) {
                                     $style_number = substr($styles->get($style_id)['stl_no'] ?? '', 0, 5);
                                } else {
                                     $style_number = $styles->get($style_id)['stl_no'] ?? '';
                                }
                                $main[$fk][$lk]['style_id'] = $style_id;
                                $main[$fk][$lk]['style_number'] = $style_number;
                              
                                $main[$fk][$lk]['line_id'] = $lk;
                                $main[$fk][$lk]['line_serial'] = (int)$hQ->first()->line_serial;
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
                // dd($data);
                
            }
        }
        return response()->json($data, $statusCode);
    }
}
