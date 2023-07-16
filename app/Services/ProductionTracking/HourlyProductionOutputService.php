<?php

namespace App\Services\ProductionTracking;

use App\Events\HourlyOutputInserted;
use App\Events\HourlyOutputUpdated;
use App\Models\ProductionTracking\HourlyProductionOutput;
use App\Models\ProductionTracking\ProductionOutputAction;
use App\Models\ProductionTracking\Sewing\DailyProduction;
use App\Models\ProductionTracking\Sewing\DailyProductionSize;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class HourlyProductionOutputService extends BaseService
{
    public $dailyProduction;

    public $start;

    public function __construct(DailyProduction $dailyProduction)
    {
        $this->dailyProduction = $dailyProduction;
    }

    public function store($request)
    {
        DB::beginTransaction();

        $data['type'] = 'error';
        $data['message'] = 'Something went wrong';

        try {
            // get latest hour
            // $nthHour = $this->generateNthHour($request);

            // dd($nthHour);

            // if system suggested nth hour is less than supplied nth hour, system nth hour to supplied nth hour - 1 will take 0;
            // if ($nthHour < intval($request['nth_hour'])) {
            //     $data['prev_data'] = [];
            //     for ($i = $nthHour; $i < intval($request['nth_hour']); $i++) {
            //         $hourlyInput = HourlyProductionOutput::create([
            //             'daily_production_id' => intval($request['daily_production_id']),
            //             'production_date' => Carbon::parse($request['production_date'])->format('Y-m-d'),
            //             'hr_line_id' => intval($request['hr_line_id']),
            //             'nth_hour' => $i,
            //             'prod_qty' => 0,
            //         ]);

            //         $data['prev_data'][] = $hourlyInput->toArray();
            //         unset($hourlyInput);
            //     }
            // }

            $productionDate = Carbon::parse($request['production_date'])->format('Y-m-d');

            $hourlyEntry = HourlyProductionOutput::where('production_date', $productionDate)
                                    ->where('hr_line_id', intval($request['hr_line_id']))
                                    ->where('nth_hour', $request['nth_hour'])
                                    ->where('prod_qty', 0);

            if ($hourlyEntry->exists()) {
                $hourlyEntry->delete();
            }

            // daily production
            $hourlyProductionOutput = HourlyProductionOutput::create([
                'daily_production_id' => intval($request['daily_production_id']),
                'production_date' => $productionDate,
                'hr_line_id' => intval($request['hr_line_id']),
                'nth_hour' => $request['nth_hour'],
                'prod_qty' => intval($request['prod_qty']),
            ]);

            $dailyProduction = DailyProduction::find($hourlyProductionOutput->daily_production_id);

            if (!$dailyProduction) {
                DB::rollback();

                $data['message'] = 'Daily production not found.';
                return $data;
            }

            $dailyProduction->prod_qty = intval($dailyProduction->prod_qty) + intval($hourlyProductionOutput->prod_qty);
            $saved = $dailyProduction->save();

            // event(new HourlyOutputInserted);
            if (!$saved) {
                DB::rollback();

                $data['message'] = 'Unable to update daily production.';
                return $data;
            }

            DB::commit();
            // fire an broadcasting event
            $data['type'] = 'success';
            $data['message'] = 'Successfully save';
            $data['data'] = $hourlyProductionOutput;

            return $data;
        } catch (\Exception $e) {
            DB::rollback();
            
            Log::debug($e->getMessage());
            
            $data['type'] = 'error';
            $data['message'] = "Something went wrong, Please try later.";
            
            return $data;
        }
    }

    public function createDailyProductionRow($daily_production)
    {
        $dailyProduction = DailyProduction::create([
            'pt_daily_line_target_id' => $daily_production['pt_daily_line_target_id'],
            'hr_unit_id' => $daily_production['hr_unit_id'],
            'stl_id' => $daily_production['stl_id'],
            'order_id' => $daily_production['order_id'],
            'mr_operation_type_id' => $daily_production['mr_operation_type_id'],
            'po_id' => $daily_production['po_id'],
            'clr_id' => $daily_production['clr_id'],
            'clr_qty' => $daily_production['clr_qty'],
            'prod_qty' => 0, // need to be 0 at initial
            'status' => $daily_production['status'],
            'prod_date' => $daily_production['prod_date'],
            'prod_unit_id' => $daily_production['prod_unit_id'],
            'po_status' => (int) $daily_production['po_status'],
            'washing_status' => $daily_production['washing_status'],
            'created_by' => auth()->user()->id
        ]);

        if (isset($daily_production['po_size'])) {
            foreach($daily_production['po_size'] as $key => $value) {
                DailyProductionSize::create([
                    'production_id' => $dailyProduction->id,
                    'po_id' => $value['po_id'],
                    'size_id' => $value['mr_product_size_id'],
                    'po_qty' => $value['po_qty']==null ? 0 : $value['po_qty'],
                    'qty' => (int) $value['output_qty'],
                    'created_by' => auth()->user()->id
                ]);
            }
        }

        return $dailyProduction;
    }

    public function updateProductionQty($request, $hourlyOutputId) {
        if (!$request->has('prod_qty')) {
            $data['type'] = 'error';
            $data['message'] = 'Output quantity is not supplied';
            
            return $data;
        }

        DB::beginTransaction();


        $data['type'] = 'error';
        $data['message'] = 'Something went wrong';

        try {
            $hourlyOutput = HourlyProductionOutput::find($hourlyOutputId);
            $prevQty = $hourlyOutput->prod_qty;
            $hourlyOutput->prod_qty = $request->prod_qty;
            $hourlyOutput->save();
            // dd($request);

            $dailyProduction = DailyProduction::find($hourlyOutput->daily_production_id);

            if (!$dailyProduction) {
                DB::rollback();

                $data['message'] = 'Daily production not found.';
                return $data;
            }

            $dailyProduction->prod_qty = intval($dailyProduction->prod_qty) - intval($prevQty) + intval($hourlyOutput->prod_qty);
            $saved = $dailyProduction->save();

            if (!$saved) {
                DB::rollback();

                $data['message'] = 'Unable to update daily production.';
                return $data;
            }

            // event(new HourlyOutputUpdated);
            DB::commit();
            // fire an broadcasting event
            $data['type'] = 'success';
            $data['message'] = 'Successfully save';
            $data['data'] = $hourlyOutput;

            return $data;
        } catch (\Exception $e) {
            DB::rollback();
            
            Log::debug($e->getMessage());
            
            $data['type'] = 'error';
            $data['message'] = "Something went wrong, Please try later.";
            
            return $data;
        }
    }

    public function increment($request)
    {
        DB::beginTransaction();
        try {
            $dailyProductionId = intval($request['daily_production_id']);
            $nthHr = $this->detectNthHour();
            
            $hourlyProduction = HourlyProductionOutput::where('daily_production_id', $dailyProductionId)
                                    ->where('nth_hour', $nthHr)
                                    ->where('hr_line_id', $request['line_id'])
                                    ->where('production_date', $request['production_date']);

            if ($hourlyProduction->exists()) {
                $hourlyProduction = $hourlyProduction->first();
                $hourlyProduction->prod_qty += 1;
                $hourlyProduction->save();
                Log::info("exists hourly row");
            } else {
                $hourlyProduction = HourlyProductionOutput::create([
                    'production_date' => $request['production_date'],
                    'hr_line_id' => $request['line_id'],
                    'daily_production_id' => $request['daily_production_id'],
                    'prod_qty' => 1,
                    'nth_hour' => $nthHr
                ]);
                Log::info("new hourly row created");
            }

            $dailyProduction = DailyProduction::find($dailyProductionId);

            if (!$dailyProduction) {
                DB::rollback();
            }

            $dailyProduction->prod_qty += 1;
            $dailyProduction->save();

            ProductionOutputAction::create([
                'production_date' => $dailyProduction->prod_date,
                'daily_production_id' => $dailyProduction->id,
                'hr_line_id' => $dailyProduction->dailyLineTarget->hr_line_id,
                'action' => 'increment'
            ]);
            $totalQty = ((int)$request['total_qty'] + 1)??1;
            $message = "Successfully Production ".$totalQty;
            $data['production_count'] = $totalQty;
            // $data['player'] = audio_player($message);
            DB::commit();

            $data['type'] = 'success';
            $data['message'] = 'Successfully save';

            return $data;
        } catch (\Exception $e) {
            DB::rollback();
            
            Log::debug($e->getMessage());
            
            $data['type'] = 'error';
            $data['message'] = "Something went wrong, Please try later.";
            
            return $data;
        }
    }

    public function decrement($request)
    {
        DB::beginTransaction();

        try {
            $dailyProductionId = intval($request['daily_production_id']);
            $nthHr = $this->detectNthHour();
            $isHourRowMutated = false;

            $hourlyProduction = null;
            while ($nthHr > 0) {

                $hourlyProduction = HourlyProductionOutput::where('daily_production_id', $dailyProductionId)
                                    ->where('nth_hour', $nthHr);

                if ($hourlyProduction->exists()) {
                    
                    $hourlyProduction = $hourlyProduction->first();
                    $prevQty = $hourlyProduction->prod_qty;
                    $hourlyProduction->prod_qty = $hourlyProduction->prod_qty <= 0 ? 0 : $hourlyProduction->prod_qty - 1;
                    $hourlyProduction->save();

                    $newQty = $hourlyProduction->prod_qty;
                    if ($prevQty > $newQty) {
                        $isHourRowMutated = true;
                    }
                    break;
                }

                $nthHr--;

            }

            $dailyProduction = DailyProduction::find($dailyProductionId);

            if (!$dailyProduction) {
                DB::rollback();
            }
           
            if ($isHourRowMutated) {
                $dailyProduction->prod_qty = $dailyProduction->prod_qty <= 0 ? 0 : $dailyProduction->prod_qty - 1;
                $dailyProduction->save();

                ProductionOutputAction::create([
                    'production_date' => $dailyProduction->prod_date,
                    'daily_production_id' => $dailyProduction->id,
                    'hr_line_id' => $dailyProduction->dailyLineTarget->hr_line_id,
                    'action' => 'decrement'
                ]);

                DB::commit();
            }
            
            if ($isHourRowMutated) {
                $data['type'] = 'success';
                $data['message'] = 'Successfully save';
            } else {
                $data['type'] = 'error';
                $data['message'] = 'Operation failed';
            }
            
            return $data;
        } catch (\Exception $e) {
            DB::rollback();
            
            Log::debug($e->getMessage());
            
            $data['type'] = 'error';
            $data['message'] = "Something went wrong, Please try later.";
            
            return $data;
        }
    }

    private function generateNthHour(Array $request): int
    {
        $nthHour = 1;

        $lastHourlyOutput = HourlyProductionOutput::select('nth_hour')
                                ->where('production_date', $request['production_date'])
                                ->where('hr_line_id', $request['hr_line_id'])
                                ->orderBy('nth_hour', 'DESC')->first();

        if (!is_null($lastHourlyOutput) && $lastHourlyOutput instanceof \App\Models\ProductionTracking\HourlyProductionOutput) {
            $nthHour = $lastHourlyOutput->nth_hour + 1;
        }
        
        return $nthHour;
    }

    private function detectNthHour(): int {
        $this->start = 8;
        $current = \Carbon\Carbon::now()->format('H');
        if($current < 8){
            $current = 8;
        }
        return $current - $this->start + 1;
    }
}
