<?php

namespace App\Services\ProductionTracking;

use Carbon\Carbon;
use App\Models\Hr\Line;
use UnexpectedValueException;
use Illuminate\Support\Facades\DB;
use App\Events\HourlyOutputUpdated;
use Illuminate\Support\Facades\Log;
use App\Events\HourlyOutputInserted;
use App\Exceptions\UserDisplayableException;
use App\Models\ProductionTracking\HourlyProductionOutput;
use App\Models\ProductionTracking\ProductionOutputAction;
use App\Models\ProductionTracking\Sewing\DailyProduction;
use App\Models\ProductionTracking\Sewing\DailyProductionSize;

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

        // try {
            if (!isset($request['prod_qty']) || intval($request['prod_qty']) == 0) {
                DB::rollback();

                $data['message'] = 'Hourly production quantity can not be 0 [zero]';

                return $data;
            }

            if (!isset($request['daily_production_id']) || intval($request['daily_production_id']) == 0) {
                DB::rollback();

                $data['message'] = 'Daily production association required.';

                return $data;
            }

            $dailyProduction = DailyProduction::find($request['daily_production_id']);

            if (!$dailyProduction) {
                DB::rollBack();

                $data['message'] = 'Daily production doesn\'t exists!';

                return $data;
            }

            $alreadyExistsThisHr = HourlyProductionOutput::where('daily_production_id', $request['daily_production_id'])
                                    ->where('hr_line_id', intval($request['hr_line_id']))
                                    ->where('nth_hour', $request['nth_hour'])->exists();

            if ($alreadyExistsThisHr) {
                $data['type'] = 'error';
                $data['errors'] = ['nth_hour' => ['This hour already has a entry.']];
                $data['status_code'] = 422;

                return $data;
                // return response()->json(['errors' => ['nth_hour' => 'This hour already has a entry.']], 422);
            }

            $productionDate = Carbon::parse($request['production_date'])->format('Y-m-d');

            $hourlyEntry = HourlyProductionOutput::where('production_date', $productionDate)
                                    ->where('hr_line_id', intval($request['hr_line_id']))
                                    ->where('nth_hour', $request['nth_hour'])
                                    ->where('prod_qty', 0);

            if ($hourlyEntry->exists()) {
                $hourlyEntry->delete();
            }

            $hourlyProductionOutput = $dailyProduction->outputs()->create([
                'production_date' => $productionDate,
                'hr_line_id' => intval($request['hr_line_id']),
                'nth_hour' => $request['nth_hour'],
                'prod_qty' => intval($request['prod_qty']),
            ]);

            if ($hourlyProductionOutput) {

                $totalHourlyOut = (int)$dailyProduction->outputs()->sum('prod_qty');

                $dailyProduction->prod_qty = $totalHourlyOut;
                $saved = $dailyProduction->save();

                if (in_array((int)$dailyProduction->mr_operation_type_id, [Line::OPR_SEWING, Line::OPR_FINISHING, Line::OPR_WASH])) {

                    // total in till date
                    $totalInQtyTillDate = (int)DB::table('daily_productions as dp')->select(DB::raw('SUM(`prod_qty`) as total_prod_qty'))
                                                    ->join('pt_sewing_daily_line_targets as pt', 'pt.id', 'dp.pt_daily_line_target_id')
                                                    ->where('dp.hr_unit_id', $dailyProduction->hr_unit_id)
                                                    ->where('dp.stl_id', $dailyProduction->stl_id)
                                                    ->where('dp.order_id', $dailyProduction->order_id)
                                                    ->where('dp.mr_operation_type_id', $dailyProduction->mr_operation_type_id)
                                                    ->where('dp.po_id', $dailyProduction->po_id)
                                                    ->where('dp.clr_id', $dailyProduction->clr_id)
                                                    // ->where('dp.clr_qty', $dailyProduction->clr_qty)
                                                    ->where('dp.status', 'In')
                                                    ->where('dp.prod_unit_id', $dailyProduction->prod_unit_id)
                                                    ->where('pt.hr_line_id', $dailyProduction->dailyLineTarget->hr_line_id)
                                                    ->where('dp.prod_date', '<=', $productionDate)
                                                    ->first()->total_prod_qty;

                    $totalOutQtyTillDate = (int)DB::table('daily_productions as dp')->select(DB::raw('SUM(`prod_qty`) as total_prod_qty'))
                                                    ->join('pt_sewing_daily_line_targets as pt', 'pt.id', 'dp.pt_daily_line_target_id')
                                                    ->where('dp.hr_unit_id', $dailyProduction->hr_unit_id)
                                                    ->where('dp.stl_id', $dailyProduction->stl_id)
                                                    ->where('dp.order_id', $dailyProduction->order_id)
                                                    ->where('dp.mr_operation_type_id', $dailyProduction->mr_operation_type_id)
                                                    ->where('dp.po_id', $dailyProduction->po_id)
                                                    ->where('dp.clr_id', $dailyProduction->clr_id)
                                                    // ->where('dp.clr_qty', $dailyProduction->clr_qty)
                                                    ->where('dp.status', 'Out')
                                                    ->where('dp.prod_unit_id', $dailyProduction->prod_unit_id)
                                                    ->where('pt.hr_line_id', $dailyProduction->dailyLineTarget->hr_line_id)
                                                    ->where('dp.prod_date', '<=', $productionDate)
                                                    ->first()->total_prod_qty;

                    // dd($totalOutQtyTillDate, $totalInQtyTillDate);
                    if ($totalOutQtyTillDate > $totalInQtyTillDate) {
                        throw new UserDisplayableException('Production \'OUT\' quantity can not be greated than \'IN\' quantity');
                    }
                }

                if ($saved) {
                    DB::commit();

                    // event(new HourlyOutputInserted);

                    $data['type'] = 'success';
                    $data['message'] = 'Successfully save';
                    $data['data'] = [
                        'hourly_data' => $hourlyProductionOutput,
                        'daily_data' => $dailyProduction
                    ];

                    return $data;
                }

                DB::rollback();
    
                $data['message'] = 'Unable to update daily production.';

                return $data;
            }

            DB::rollback();
    
            $data['message'] = 'Unable to update daily production.';

            return $data;

            
        // } catch (\Exception $e) {
        //     DB::rollback();
            
        //     Log::debug($e->getMessage());
            
        //     $data['type'] = 'error';
        //     $data['message'] = $e->getMessage();
            
        //     return $data;
        // }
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
            'total_plan_target' => $daily_production['total_plan_target']??0,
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

            $dailyProduction = DailyProduction::find($hourlyOutput->daily_production_id);

            if (!$dailyProduction) {
                DB::rollback();

                $data['message'] = 'Daily production not found.';
                return $data;
            }

            $totalHourlyOut = (int)$dailyProduction->outputs()->sum('prod_qty');

            

            $dailyProduction->prod_qty = $totalHourlyOut;
            $saved = $dailyProduction->save();

            if (in_array((int)$dailyProduction->mr_operation_type_id, [Line::OPR_SEWING, Line::OPR_FINISHING, Line::OPR_WASH])) {
                // total in till date
                $totalInQtyTillDate = (int)DB::table('daily_productions as dp')->select(DB::raw('SUM(`prod_qty`) as total_prod_qty'))
                                ->join('pt_sewing_daily_line_targets as pt', 'pt.id', 'dp.pt_daily_line_target_id')
                                ->where('dp.hr_unit_id', $dailyProduction->hr_unit_id)
                                ->where('dp.stl_id', $dailyProduction->stl_id)
                                ->where('dp.order_id', $dailyProduction->order_id)
                                ->where('dp.mr_operation_type_id', $dailyProduction->mr_operation_type_id)
                                ->where('dp.po_id', $dailyProduction->po_id)
                                ->where('dp.clr_id', $dailyProduction->clr_id)
                                ->where('dp.clr_qty', $dailyProduction->clr_qty)
                                ->where('dp.status', 'In')
                                ->where('dp.prod_unit_id', $dailyProduction->prod_unit_id)
                                ->where('pt.hr_line_id', $dailyProduction->dailyLineTarget->hr_line_id)
                                ->where('dp.prod_date', '<=', $dailyProduction->prod_date)
                                ->first()->total_prod_qty;

                $totalOutQtyTillDate = (int)DB::table('daily_productions as dp')->select(DB::raw('SUM(`prod_qty`) as total_prod_qty'))
                                ->join('pt_sewing_daily_line_targets as pt', 'pt.id', 'dp.pt_daily_line_target_id')
                                ->where('dp.hr_unit_id', $dailyProduction->hr_unit_id)
                                ->where('dp.stl_id', $dailyProduction->stl_id)
                                ->where('dp.order_id', $dailyProduction->order_id)
                                ->where('dp.mr_operation_type_id', $dailyProduction->mr_operation_type_id)
                                ->where('dp.po_id', $dailyProduction->po_id)
                                ->where('dp.clr_id', $dailyProduction->clr_id)
                                ->where('dp.clr_qty', $dailyProduction->clr_qty)
                                ->where('dp.status', 'Out')
                                ->where('dp.prod_unit_id', $dailyProduction->prod_unit_id)
                                ->where('pt.hr_line_id', $dailyProduction->dailyLineTarget->hr_line_id)
                                ->where('dp.prod_date', '<=', $dailyProduction->prod_date)
                                ->first()->total_prod_qty;
                                
                if ($totalOutQtyTillDate > $totalInQtyTillDate) {
                    throw new UserDisplayableException('Production \'OUT\' quantity can not be greated than \'IN\' quantity');
                }
            }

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
            $data['data'] = [
                'hourly_data' => $hourlyOutput,
                'daily_data' => $dailyProduction,
            ];

            return $data;
        } catch (\Exception $e) {
            DB::rollback();
            
            Log::debug($e->getMessage());
            
            $data['type'] = 'error';
            $data['message'] = $e->getMessage();
            
            return $data;
        }
    }

    public function increment($request)
    {
        DB::beginTransaction();
        // dd($request);
        try {
            $flag = 0;
            if(isset($request['type'])){
                // check pass or reject
                $checkAction = DB::table('pt_prod_defect')
                    ->where('daily_production_id', $request['daily_production_id'])
                    // ->where('production_date', $request['production_date'])
                    ->where('po_id', $request['po_id'])
                    ->where('group_key', $request['group_key'])
                    ->where('type', 2)
                    ->exists();
                // dd($checkAction);
                if($checkAction){
                    $data['type'] = 'error';
                    $data['message'] = "This PO already rejected!";
                    DB::rollback();
                    return $data;
                }
                $checkAction = DB::table('production_output_actions')
                    // ->where('daily_production_id', $request['daily_production_id'])
                    // ->where('production_date', $request['production_date'])
                    ->where('opr_id', $request['opr_id'])
                    ->where('status', $request['status'])
                    ->where('po_id', $request['po_id'])
                    ->where('group_key', $request['group_key'])
                    ->where('action', 'increment')
                    ->exists();
                // dd($checkAction, $request);
                if($checkAction){
                    $data['type'] = 'error';
                    $data['message'] = "This PO already Out!";
                    DB::rollback();
                    return $data;
                }

                if($request['type'] == '2'){
                    DB::table('pt_prod_defect')->insert([
                        'daily_production_id'=>$request['daily_production_id'],
                        'production_date'=>$request['production_date'],
                        'po_id'=>$request['po_id'],
                        'group_key'=>$request['group_key'],
                        'type'=>$request['type'],
                        'created_by' => auth()->user()->id
                    ]);
                    $flag = 2;
                }
            }

            $dailyProductionId = intval($request['daily_production_id']);
            if($flag == 0){
                $nthHr = $this->detectNthHour();
                $hourlyProduction = HourlyProductionOutput::where('daily_production_id', $dailyProductionId)
                                        ->where('nth_hour', $nthHr)
                                        ->where('hr_line_id', $request['line_id'])
                                        ->where('production_date', $request['production_date']);

                if ($hourlyProduction->exists()) {
                    $hourlyProduction = $hourlyProduction->first();
                    $hourlyProduction->prod_qty += 1;
                    $hourlyProduction->save();
                    // Log::info("exists hourly row");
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
            }
            

            $dailyProduction = DailyProduction::find($dailyProductionId);

            if (!$dailyProduction) {
                DB::rollback();
            }
            if($flag == 0){
                $dailyProduction->prod_qty += 1;
            }else{
                $dailyProduction->reject_qty += 1;
            }
            $dailyProduction->save();
            // dd($dailyProduction);
            if($flag == 0){
                ProductionOutputAction::create([
                    'production_date' => $dailyProduction->prod_date,
                    'daily_production_id' => $dailyProduction->id,
                    'hr_line_id' => $dailyProduction->dailyLineTarget->hr_line_id,
                    'action' => 'increment',
                    'po_id' => $request['po_id']??null,
                    'group_key' => $request['group_key']??null,
                    'opr_id' => $request['opr_id']??null,
                    'status' => $request['status']??null
                ]);
                // save wash data
                /*if(isset($request['wash_prod_id']) && $request['wash_prod_id'] != ''){
                    $washProduction = DailyProduction::find($request['wash_prod_id']);
                    // dd($washProduction);
                    $washProduction->prod_qty += 1;
                    $washProduction->save();
                }*/
            }
            if(isset($request['total_qty'])){
                $totalQty = ((int)$request['total_qty'] + 1)??1;
            }else{
                $totalQty = 1;
            }
            $message = "Successfully Production ".$totalQty;
            $data['production_count'] = $totalQty;
            $data['prod_count'] = $dailyProduction->prod_qty;
            $data['defect_count'] = $dailyProduction->defect_qty;
            $data['reject_count'] = $dailyProduction->reject_qty;
            // total info - prod, defect, reject
            $getProd = DB::table('daily_productions')
                ->select('prod_qty', 'defect_qty', 'reject_qty')
                ->where('pt_daily_line_target_id', $dailyProduction->pt_daily_line_target_id)
                ->where('status', $dailyProduction->status)
                ->get();
            $data['total_prod_count'] = collect($getProd)->sum('prod_qty')??0;
            $data['total_defect_count'] = collect($getProd)->sum('defect_qty')??0;
            $data['total_reject_count'] = collect($getProd)->sum('reject_qty')??0;
            // $data['player'] = audio_player($message);
            DB::commit();

            $data['type'] = 'success';
            $data['message'] = 'Successfully save';

            return $data;
        } catch (\Exception $e) {
            DB::rollback();
            // dd($e->getMessage());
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
                        break;
                    }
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
                $data['message'] = 'Operation failed due to 0 stock on the first hour.';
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

    public function defect($request)
    {
        DB::beginTransaction();
        try {
            // dd($request);
            // check reject or pass
            $checkAction = DB::table('pt_prod_defect')
                ->where('daily_production_id', $request['daily_production_id'])
                // ->where('production_date', $request['production_date'])
                ->where('po_id', $request['po_id'])
                ->where('group_key', $request['group_key'])
                ->where('type', 2)
                ->exists();
            if($checkAction){
                $data['type'] = 'error';
                $data['message'] = "This PO already rejected!";
                return $data;
            }
        
            $checkAction = DB::table('production_output_actions')
                ->where('daily_production_id', $request['daily_production_id'])
                // ->where('production_date', $request['production_date'])
                ->where('po_id', $request['po_id'])
                ->where('group_key', $request['group_key'])
                ->where('action', 'increment')
                ->exists();
            if($checkAction){
                $data['type'] = 'error';
                $data['message'] = "This PO already Sewing Out!";
                return $data;
            }
            
            $request['defect_point'] = json_encode($request['defect_point']);
            $request['created_by'] = auth()->user()->id;
            DB::table('pt_prod_defect')->insert($request);
            $defectCount = DB::table('pt_prod_defect')->where('daily_production_id', $request['daily_production_id'])->count();
            $dailyProduction = DailyProduction::find($request['daily_production_id']);
            $dailyProduction->defect_qty = $defectCount;
            $dailyProduction->save();
            // $dailyProduction = DailyProduction::where('id', $request['daily_production_id'])->update(['defect_qty' => $defectCount]);

            $message = "Successfully defect ".$defectCount;
            $data['defect_count'] = $defectCount;
            $data['prod_count'] = $dailyProduction->prod_qty??0;
            $data['reject_count'] = $dailyProduction->reject_qty??0;
            // total info - prod, defect, reject
            $getProd = DB::table('daily_productions')
                ->select('prod_qty', 'defect_qty', 'reject_qty')
                ->where('pt_daily_line_target_id', $dailyProduction->pt_daily_line_target_id)
                ->where('status', $dailyProduction->status)
                ->get();
            $data['total_prod_count'] = collect($getProd)->sum('prod_qty')??0;
            $data['total_defect_count'] = collect($getProd)->sum('defect_qty')??0;
            $data['total_reject_count'] = collect($getProd)->sum('reject_qty')??0;
            // $data['player'] = audio_player($message);
            DB::commit();

            $data['type'] = 'success';
            $data['message'] = 'Defect Successfully save';

            return $data;
        } catch (\Exception $e) {
            DB::rollback();
            $data['type'] = 'error';
            $data['message'] = $e->getMessage();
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
        $current = Carbon::now()->format('H');
        if($current < 8){
            $current = 8;
        }
        return $current - $this->start + 1;
    }

    public function getBoradcastableDataWithSpecificHour(int $hourlyProdId)
    {
        $hourData = DB::table('daily_productions as dp')
                                ->select('h.production_date', 'dp.prod_unit_id', 'pt.hr_floor_id', 'h.hr_line_id', DB::raw("CASE WHEN pt.hour = 0 THEN '10' ELSE pt.hour END as production_hrs"), DB::raw("CASE WHEN pt.target_qty = 0 THEN pt.temp_target_qty ELSE pt.target_qty END as target_qty"), 'h.nth_hour', 'h.prod_qty', 'dp.prod_qty as daily_total')
                                ->join('hourly_production_outputs as h', 'h.daily_production_id', 'dp.id')
                                ->join('pt_sewing_daily_line_targets as pt', 'pt.id', 'dp.pt_daily_line_target_id')
                                ->where('h.id', $hourlyProdId)->first();
        
        return collect($hourData)->toArray();
    }

    public function getBroadcastableData(int $dailyProductionId)
    {
        $hourData = DB::table('daily_productions as dp')
                                ->select('h.production_date', 'dp.prod_unit_id', 'pt.hr_floor_id', 'h.hr_line_id', DB::raw("CASE WHEN pt.hour = 0 THEN '10' ELSE pt.hour END as production_hrs"), DB::raw("CASE WHEN pt.target_qty = 0 THEN pt.temp_target_qty ELSE pt.target_qty END as target_qty"), 'h.nth_hour', 'h.prod_qty', 'dp.prod_qty as daily_total')
                                ->join('hourly_production_outputs as h', 'h.daily_production_id', 'dp.id')
                                ->join('pt_sewing_daily_line_targets as pt', 'pt.id', 'dp.pt_daily_line_target_id')
                                ->where('dp.id', $dailyProductionId)->orderBy('h.updated_at', 'desc')->first();
        
        return collect($hourData)->toArray();
    }
}
