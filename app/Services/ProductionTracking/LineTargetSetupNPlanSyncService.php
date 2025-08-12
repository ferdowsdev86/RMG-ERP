<?php

namespace App\Services\ProductionTracking;

use Carbon\Carbon;
use App\Models\Hr\Line;
use App\Models\Hr\Unit;
use Illuminate\Support\Facades\DB;

class LineTargetSetupNPlanSyncService extends BaseService
{
    private $_today = null;
    
    private $_thisMonth = null;
    
    private $_units = null;

    /**
     * Initialize the variables
     */
    public function __construct()
    {
        $this->_today = Carbon::now()->format('Y-m-d');
        $this->_thisMonth = Carbon::now()->format('Y-m');
        $this->_units = [Unit::MBM, Unit::CEIL, Unit::AQL];
    }

    /**
     * Create and/or Update the pt and plan
     * @return bool
     */
    public function handle()
    {
        // Get all the sewing target given lines
        DB::enableQueryLog();
        $alreadyGivenTargets = DB::table("pt_sewing_daily_line_targets as t")
            ->select('t.hr_line_id', 'hr_unit_id')
            ->leftJoin("hr_line as l", "l.hr_line_id", "t.hr_line_id")
            ->where('l.opr_id', Line::OPR_SEWING)->where('t.production_date', $this->_today)
            ->whereIn('t.hr_unit_id', $this->_units)
            ->get();

        $alreadyGivenPlanTargetLines = $alreadyGivenTargets->pluck('hr_line_id')
            ->unique()
            ->toArray();

        // Clean if any lines comes null accidentally
        $alreadyGivenPlanTargetLines = null_clean_array($alreadyGivenPlanTargetLines);

        // get the lines that has no target on a given date
        $lines = DB::table('hr_line as l')
            ->select('l.hr_line_id', 'l.hr_line_name', 'l.hr_line_unit_id', 'l.hr_line_floor_id')
            ->when(count($alreadyGivenPlanTargetLines) > 0, function ($q) use ($alreadyGivenPlanTargetLines) {
                $q->whereNotIn("l.hr_line_id", $alreadyGivenPlanTargetLines);
            })
            ->where('opr_id', Line::OPR_SEWING)->get();

        // Get Plans 
        $plans = self::_getPlan($this->_units);

        // Initializing new empty array
        $insert = [];
        $lines->map(function ($item) use (&$insert, $plans) {
            // $item contains hr_line table rows with value hr_line_id, hr_line_name, hr_line_unit_id
            $insert[] = [
                'hr_unit_id' => $item->hr_line_unit_id,
                'hr_floor_id' => $item->hr_line_floor_id,
                'hr_line_id' => $item->hr_line_id,
                'production_date' => $this->_today,
                'opr_id' => 2,
                'hour' => 0,
                'act_hour' => 0,
                'act_worker' => 0,
                'number_worker' => (
                    !empty($plans[$item->hr_line_unit_id]) 
                    && !empty($plans[$item->hr_line_unit_id][$item->hr_line_id]) && !empty($plans[$item->hr_line_unit_id][$item->hr_line_id]->number_worker)
                    ) 
                    ? $plans[$item->hr_line_unit_id][$item->hr_line_id]->number_worker
                    : 0,
                'target_qty' => 0,
                'temp_target_qty' => 0,
                'plan_target' => (
                    !empty($plans[$item->hr_line_unit_id]) 
                    && !empty($plans[$item->hr_line_unit_id][$item->hr_line_id]) && !empty($plans[$item->hr_line_unit_id][$item->hr_line_id]->plan_target)
                    ) 
                    ? $plans[$item->hr_line_unit_id][$item->hr_line_id]->plan_target
                    : 0,
                'allocated_qty' => (
                    !empty($plans[$item->hr_line_unit_id]) 
                    && !empty($plans[$item->hr_line_unit_id][$item->hr_line_id]) && !empty($plans[$item->hr_line_unit_id][$item->hr_line_id]->allocated_qty)
                    ) 
                    ? $plans[$item->hr_line_unit_id][$item->hr_line_id]->allocated_qty
                    : 0,
                'line_Style_smv' => 0,
                'monthly_target' => 0
            ];

            // \Log::debug("inserting for: $item->hr_line_id");
        });

        // \Log::debug(print_r($insert, true));
        // insert
        if(count($insert) > 0){
            DB::table('pt_sewing_daily_line_targets')->insertOrIgnore($insert);
        }

        if ($alreadyGivenTargets->count() > 0) {
            // Perform update operation
            $alreadyGivenTargets->map(function ($item) use ($plans) {
                // dd($item);
                DB::table("pt_sewing_daily_line_targets as t")
                    ->where('t.hr_line_id', $item->hr_line_id)
                    ->where('t.hr_unit_id', $item->hr_unit_id)
                    ->where('t.opr_id', Line::OPR_SEWING)
                    ->where('t.production_date', $this->_today)
                    ->update([
                        'number_worker' => (!empty($plans[$item->hr_unit_id]) 
                        && !empty($plans[$item->hr_unit_id][$item->hr_line_id]) 
                        && !empty($plans[$item->hr_unit_id][$item->hr_line_id]->number_worker))
                            ? $plans[$item->hr_unit_id][$item->hr_line_id]->number_worker
                            : 0,
                        'plan_target' => (!empty($plans[$item->hr_unit_id]) && !empty($plans[$item->hr_unit_id][$item->hr_line_id]) && !empty($plans[$item->hr_unit_id][$item->hr_line_id]->plan_target)) 
                            ? $plans[$item->hr_unit_id][$item->hr_line_id]->plan_target
                            : 0,
                        'allocated_qty' => (!empty($plans[$item->hr_unit_id]) && !empty($plans[$item->hr_unit_id][$item->hr_line_id]) && !empty($plans[$item->hr_unit_id][$item->hr_line_id]->allocated_qty))
                            ? $plans[$item->hr_unit_id][$item->hr_line_id]->allocated_qty
                            : 0,
                    ]);

                // \Log::debug("update for $item->hr_line_id");
            });
        }

        return true;
    }

    /**
     * Get plan by unit and line
     * @param array $unitIds
     * @return array
     */
    private function _getPlan($unitIds = [Unit::MBM, Unit::CEIL, Unit::AQL]): array
    {
        $totalPlanTarget = DB::table('line_loading_plan_edge as p')
            ->select(
                'p.line_id',
                'p.unit_id',
                DB::raw('SUM(t.plan_target) as plan_target'),
                DB::raw('AVG(p.manpower) as number_worker'),
                DB::raw('SUM(p.allocated_qty) as allocated_qty')
            )
            ->leftJoin('line_loading_target_edge as t', function ($join) {
                $join->on('t.line_loading_id', '=', 'p.id')
                    ->where('t.plan_date', '=', $this->_today);
            })
            ->whereIn('p.unit_id', $unitIds)
            ->where('p.plan_month_year', $this->_thisMonth)
            ->groupBy('p.line_id', 'p.unit_id')
            ->get()->groupBy(['unit_id', 'line_id'])->map(function ($item) {
                return $item->map(function ($_item) {
                    return $_item->first();
                })->toArray();
            })->toArray();

        return $totalPlanTarget;
    }
}