<?php

namespace App\Http\Controllers\ProductionTracking;

use App\Http\Controllers\Controller;
use App\Models\Hr\Line;
use Carbon\Carbon;
use DB;
use DateTime;
use DatePeriod;
use DateInterval;
use Illuminate\Http\Request;

class PlanVsShipmentController extends Controller
{
    public function index()
    {
        return "hi";
    }

    public function data(Request $request)
    {
        $data['type'] = 'error';
        try {
            $fromDate = date('Y-m-d', strtotime($request->plan_month_year.'-01'));
            $toDate = date('Y-m-t', strtotime($fromDate));
            $unitWisePlan = DB::table('line_loading_plan as llpe')
                ->select('unit_id', DB::raw('SUM(llte.plan_target) as plan'))
                ->leftJoin('line_loading_target as llte', 'llpe.id', 'llte.line_loading_id')
                ->where('plan_month_year', $request->plan_month_year)
                ->groupBy('unit_id')
                ->get()
                ->keyBy('unit_id');
            // get achievement
            $unitWiseAchievement = DB::table('daily_productions as dp')
                ->select('hr_unit_id as unit_id', DB::raw('SUM(dp.prod_qty) as achievement'))
                ->whereIn('dp.hr_unit_id', [1,2,3])
                ->where('dp.mr_operation_type_id', 2)
                ->where('dp.status', 'Out')
                ->whereBetween('dp.prod_date', [$fromDate, $toDate])
                ->groupBy('hr_unit_id')
                ->get()
                ->keyBy('unit_id');
            // get shipment
            $unitWiseShipment = DB::table('mbm_production.pr_challan_master as pcm')
                ->select('pcm.unit_id', DB::raw('SUM(pcc.shift_qty) as shipment'))
                ->leftJoin('mbm_production.pr_challan_child as pcc', 'pcm.id', 'pcc.pr_challan_master_id')
                ->whereIn('pcm.unit_id', [1,2,3])
                ->whereBetween('pcm.challan_date', [$fromDate, $toDate])
                ->groupBy('pcm.unit_id')
                ->get()
                ->keyBy('unit_id');
            
            $data['values'] = [
                'unit_wise_plan' => $unitWisePlan,
                'total_plan' => collect($unitWisePlan)->sum('plan')??0,
                'unit_wise_achieve' => $unitWiseAchievement,
                'total_achieve' => collect($unitWiseAchievement)->sum('achievement')??0,
                'unit_wise_ship' => $unitWiseShipment,
                'total_ship' => collect($unitWiseShipment)->sum('shipment')??0
            ];
            $data['type'] = 'success';
            // dd($data);
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }

    public function efficiencyData(Request $request) 
    {
        $data['type'] = 'error';
        try {
            $startOfTheMonth = Carbon::parse($request->month_year)->startOfMonth()->format('Y-m-d');
            $endOfTheMonth = Carbon::parse($request->month_year)->endOfMonth()->format('Y-m-d');
            
            $query = DB::table('pt_sewing_daily_line_targets as a')
                        ->join('daily_productions as d', 'a.id', 'd.pt_daily_line_target_id')
                        ->leftJoin('mr_style as e', 'd.stl_id', 'e.stl_id')
                        ->select(
                            'a.hr_unit_id as unit_id',
                            'a.production_date',
                            'a.hr_line_id',
                            DB::raw("SUM(CASE WHEN total_man_hrs > 0 THEN ((((production_smv*prod_qty)/60)/total_man_hrs)*100) ELSE 0 END) as eff"),
                        )
                        ->where('d.mr_operation_type_id', Line::OPR_SEWING)
                        ->where('d.prod_qty', '>', '0')
                        ->where('d.status', 'Out')
                        ->whereIn('a.hr_unit_id', [1,2,3])
                        ->where('a.hr_line_id', '<>', Line::TC_LINE_ID)
                        ->whereBetween('a.production_date', [$startOfTheMonth, $endOfTheMonth])
                        ->groupBy('a.hr_unit_id', 'a.production_date', 'a.hr_line_id')
                        ->get();
            $unitWise = collect($query)->groupBy('unit_id', true)->map(function($q){
                return round(collect($q)->avg('eff'),2)??0;
            });
            $data['values'] = [
                'unit_wise_eff' => $unitWise,
                'avg_eff' => round(collect($unitWise)->avg(),2)??0,
            ];
            $data['type'] = 'success';
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }

    public function rangeData(Request $request)
    {
        $data['type'] = 'error';
        try {
            $fromDate = date('Y-m-d', strtotime($request->from_month_year));
            $toDate = date('Y-m-t', strtotime($request->to_month_year));
            $start_month = (new DateTime($fromDate))->modify('first day of this month');
            $end_month = (new DateTime($toDate))->modify('first day of next month');
            $interval = DateInterval::createFromDateString('1 month');
            $period = new DatePeriod($start_month, $interval, $end_month);
            $months = [];
            foreach ($period as $dt) {
                $months[] = $dt->format("Y").'-'.$dt->format("m");
            }
            
            $unitWisePlan = DB::table('line_loading_plan as llpe')
                ->select('plan_month_year', DB::raw('SUM(llte.plan_target) as plan'))
                ->leftJoin('line_loading_target as llte', 'llpe.id', 'llte.line_loading_id')
                ->whereIn('plan_month_year', $months)
                ->groupBy('plan_month_year')
                ->pluck('plan', 'plan_month_year');
            
            // get achievement
            $unitWiseAchievement = DB::table('daily_productions as dp')
                ->select(
                    DB::raw("YEAR(prod_date) AS year"),
                    DB::raw("LPAD(MONTH(prod_date), 2, '0') AS month"),
                    DB::raw("SUM(dp.prod_qty) AS achievement")
                )
                ->whereIn('dp.hr_unit_id', [1, 2, 3])
                ->where('dp.mr_operation_type_id', 2)
                ->where('dp.status', 'Out')
                ->whereBetween('dp.prod_date', [$fromDate, $toDate])
                ->groupBy(DB::raw("YEAR(prod_date)"), DB::raw("MONTH(prod_date)"))
                ->get()
                ->mapWithKeys(function ($item) {
                    return ["{$item->year}-{$item->month}" => $item->achievement];
                });

            // get shipment
            $unitWiseShipment = DB::table('mbm_production.pr_challan_master as pcm')
                ->select(
                    DB::raw("YEAR(challan_date) AS year"),
                    DB::raw("LPAD(MONTH(challan_date), 2, '0') AS month"),
                    DB::raw('SUM(pcc.shift_qty) as shipment')
                )
                ->leftJoin('mbm_production.pr_challan_child as pcc', 'pcm.id', 'pcc.pr_challan_master_id')
                ->whereIn('pcm.unit_id', [1,2,3])
                ->whereBetween('pcm.challan_date', [$fromDate, $toDate])
                ->groupBy(DB::raw("YEAR(challan_date)"), DB::raw("MONTH(challan_date)"))
                ->get()
                ->mapWithKeys(function ($item) {
                    return ["{$item->year}-{$item->month}" => $item->shipment];
                });

            $planShipData = [];
            foreach ($months as $key => $value) {
                $planShipData[] = [
                    'year_month' => $value,
                    'plan' => $unitWisePlan[$value]??0,
                    'achieve' => $unitWiseAchievement[$value]??0,
                    'ship' => $unitWiseShipment[$value]??0,
                ];
            }

            $data['values'] = $planShipData;
            $data['type'] = 'success';
            // dd($data);
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }
}
