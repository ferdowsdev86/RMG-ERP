<?php

namespace App\Http\Controllers\Myaccounting;

use PDF;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;


class OperationalKPIReportController extends Controller
{
    public function __construct()
    {
        ini_set('zlib.output_compression', 1);
        ini_set('max_execution_time', 3000);
    }

    public function index()
    {
        if(auth()->user()->canany(['Operational KPI Report'])) {
            $data['title'] = 'Operational KPI Report';
            $units = DB::table('hr_unit')->whereIn('hr_unit_id',[1,2,3])->select('hr_unit_id','hr_unit_name','hr_unit_short_name')->orderBy('hr_unit_id','asc')->get()->toArray();
            $data['units']     = $units;
            return view('accounting.backend.pages.reports.operational-report.operational-kpi', $data);
        }else{
            return $this->backWithError('Unauthorized');
        }
    }

    public function report_data(Request $request)
    {
        $unit_id = $request->unit_id;
        $from_date = $request->from_date;
        $to_date = $request->to_date;
        $year = date('Y',strtotime($to_date));
        $month = date('F',strtotime($to_date));
        $units = [1=>'mbm',2=>'ceil',3=>'aql'];
        $att_table = 'hr_attendance_'.$units[$unit_id];

        $month_wise_working_days = DB::table('hr_yearly_holiday_planner')
        ->where('hr_yhp_unit', $unit_id)
        ->where('hr_yhp_open_status', '<>', 1)
        ->whereBetween('hr_yhp_dates_of_holidays', [$from_date, $to_date])
        ->selectRaw("
            DATE_FORMAT(hr_yhp_dates_of_holidays, '%Y-%m') as `year_month`,
            DATE_FORMAT(hr_yhp_dates_of_holidays, '%M') as month_name,
            COUNT(DISTINCT hr_yhp_dates_of_holidays) as total_holidays,
            DAY(LAST_DAY(MIN(hr_yhp_dates_of_holidays))) - COUNT(DISTINCT hr_yhp_dates_of_holidays) as working_days
        ")
        ->groupByRaw("YEAR(hr_yhp_dates_of_holidays), MONTH(hr_yhp_dates_of_holidays)")
        ->orderByRaw("YEAR(hr_yhp_dates_of_holidays), MONTH(hr_yhp_dates_of_holidays)")
        ->get()
        ->keyBy('month_name');

        $monthly_lines = DB::table('hourly_production_outputs as o')
        ->join('hr_line as l','o.hr_line_id','l.hr_line_id')
        ->join('daily_productions as d','o.daily_production_id','d.id')
        ->where('l.hr_line_unit_id', $unit_id)
        ->where('d.mr_operation_type_id', 2)
        ->whereBetween('o.production_date', [$from_date, $to_date])
         ->selectRaw("
            DATE_FORMAT(o.production_date, '%Y-%m') as `year_month`,
            DATE_FORMAT(o.production_date, '%M') as month_name,
            COUNT(DISTINCT l.hr_line_id) as total_lines
        ")
        ->groupByRaw("YEAR(o.production_date), MONTH(o.production_date)")
        ->orderByRaw("YEAR(o.production_date), MONTH(o.production_date)")
        ->get()
        ->keyBy('month_name');


        $salary_table_data = DB::table('hr_monthly_salary as s')
            ->join('hr_subsection as ss','s.sub_section_id','ss.hr_subsec_id')
            ->whereRaw("STR_TO_DATE(CONCAT(s.year,'-',LPAD(s.month,2,'0'),'-01'), '%Y-%m-%d') BETWEEN ? AND ?", [$from_date, $to_date])
            ->where('s.unit_id', $unit_id)
            ->selectRaw("
                LPAD(s.month, 2, '0') as month_number,
                MONTHNAME(CONCAT(s.year, '-', LPAD(s.month, 2, '0'), '-01')) as month_name,
                s.year,
                COUNT(s.as_id) as total_worker,
                SUM(CASE WHEN s.emp_status = 1 AND ss.hr_subsec_section_id = 126 AND s.ot_status = 1 THEN 1 ELSE 0 END) as direct_worker,
                SUM(CASE WHEN s.emp_status = 1 AND ss.hr_subsec_section_id = 126 AND s.ot_status = 1 THEN s.present ELSE 0 END) as present_days,
                SUM(CASE WHEN s.emp_status = 1 AND ss.hr_subsec_section_id = 126 AND s.ot_status = 1 THEN s.ot_hour ELSE 0 END) as ot_hours,
                ROUND((SUM(CASE WHEN s.emp_status = 1 AND ss.hr_subsec_section_id = 126 AND s.ot_status = 1 THEN s.present ELSE 0 END) * 8 * 60)
                + SUM(CASE WHEN s.emp_status = 1 AND ss.hr_subsec_section_id = 126 AND s.ot_status = 1 THEN s.ot_hour * 60 ELSE 0 END)) as worked_minutes
            ")
            ->groupByRaw("year, month_number")
            ->orderByRaw("year, month_number")
            ->get()
            ->keyBy('month_name');

        $production_data = DB::table('mbm_ie.day_efficiency_details as ded')
            ->join('mbm_ie.day_efficiency_snap as des', 'ded.des_id', 'des.id')
            ->where('ded.type', 2)
            ->where('des.unit_id', $unit_id)
            ->whereBetween('des.report_date', [$from_date, $to_date])
            ->selectRaw("
                DATE_FORMAT(des.report_date, '%Y-%m') as `year_month`,
                DATE_FORMAT(des.report_date, '%M') as month_name,
                SUM(ded.output_qty) as total_output_qty,
                ROUND(SUM(ded.day_sah)*60) as total_day_sah,
                SUM(ded.total_day_man_hrs) as total_day_man_hrs
            ")
            ->groupByRaw("YEAR(des.report_date), MONTH(des.report_date)")
            ->orderByRaw("YEAR(des.report_date), MONTH(des.report_date)")
            ->get()
            ->keyBy('month_name');

        $from_month = date('Y-m', strtotime($from_date));
        $to_month   = date('Y-m', strtotime($to_date));

        $cpm = DB::table('mbm_ie.ie_unit_cpm')
            ->where('unit_id', $unit_id)
            ->where('year_month', '>=', $from_month)
            ->where('year_month', '<=', $to_month)
            ->selectRaw("cpm,DATE_FORMAT(STR_TO_DATE(CONCAT(`year_month`, '-01'), '%Y-%m-%d'), '%M') as month_name")
            ->get()
            ->keyBy('month_name');


        $mwDays   = collect($month_wise_working_days); // keyed by year_month
        $lines    = collect($monthly_lines);
        $prod     = collect($production_data);
        $salary   = collect($salary_table_data);
        $cpmColl  = collect($cpm);

        // small helper to avoid division by zero and format decimals
        $safe_div = function($num, $den, $decimals = 2) {
            if ($den == 0 || $den === null) return 0;
            return (float) number_format($num / $den, $decimals, '.', '');
        };

        // helpers to safely fetch month-keyed values (works if the collections are keyed by year_month)
        $get = function($collection, $key, $field, $default = 0) {
            // data_get works with arrays/objects/collections
            return data_get($collection->get($key), $field, $default);
        };

        // --- Monthly values (safe retrieval with defaults) ---
        $monthly_working_days            = (int) $get($mwDays, $month, 'working_days', 0);
        $monthly_working_lines           = (int) $get($lines,  $month, 'total_lines', 0);
        $monthly_production_qty          = (int) $get($prod,   $month, 'total_output_qty', 0);
        $monthly_sewing_produced_minutes = (float) $get($prod,   $month, 'total_day_sah', 0);
        $monthly_sewing_worked_minutes   = (float) $get($salary, $month, 'worked_minutes', 0);
        $monthly_direct_worker           = (int)   $get($salary, $month, 'direct_worker', 0);
        $monthly_total_worker            = (int)   $get($salary, $month, 'total_worker', 0);
        $monthly_cpm                     = (float) $get($cpmColl, $month, 'cpm', 0);

        // --- Yearly aggregates (computed once) ---
        $yearly_working_days  = (int) $mwDays->sum('working_days');
        $yearly_production_qty = (int) $prod->sum('total_output_qty');
        $yearly_sewing_produced_minutes = (float) $prod->sum('total_day_sah');
        $yearly_sewing_worked_minutes = (float) $salary->sum('worked_minutes');

        $avg_monthly_lines = (int) round($lines->avg('total_lines') ?: 0);
        $avg_direct_worker = (int) round($salary->avg('direct_worker') ?: 0);
        $avg_total_worker  = (int) round($salary->avg('total_worker') ?: 0);
        $avg_cpm_year      = (float) $cpmColl->avg('cpm') ?: 0.0;

        // --- Key KPIs (safe calculations) ---
        $monthly_sewing_eff = $monthly_sewing_worked_minutes > 0
            ? $safe_div($monthly_sewing_produced_minutes, $monthly_sewing_worked_minutes, 2) * 100
            : 0;

        $yearly_sewing_eff = $yearly_sewing_worked_minutes > 0
            ? $safe_div($yearly_sewing_produced_minutes, $yearly_sewing_worked_minutes, 2) * 100
            : 0;

        $monthly_avg_sewing_smv = $monthly_production_qty > 0
            ? $safe_div($monthly_sewing_produced_minutes, $monthly_production_qty, 2)
            : 0;

        $yearly_avg_sewing_smv = $yearly_production_qty > 0
            ? $safe_div($yearly_sewing_produced_minutes, $yearly_production_qty, 2)
            : 0;

        // average working hours: (worked minutes) / (direct_worker * working_days * 60)
        $monthly_avg_working_hours = ($monthly_direct_worker > 0 && $monthly_working_days > 0)
            ? $safe_div($monthly_sewing_worked_minutes, ($monthly_direct_worker * $monthly_working_days * 60), 2)
            : 0;

        $yearly_avg_working_hours = ($avg_direct_worker > 0 && $yearly_working_days > 0)
            ? $safe_div($yearly_sewing_worked_minutes, ($avg_direct_worker * $yearly_working_days * 60), 2)
            : 0;

        // per-day production
        $monthly_per_day_production = $monthly_working_days > 0
            ? (int) round($monthly_production_qty / $monthly_working_days)
            : 0;

        $yearly_per_day_production = $yearly_working_days > 0
            ? (int) round($yearly_production_qty / $yearly_working_days)
            : 0;

        // avg per hour productivity: (per day production / working lines) / avg working hours
        $monthly_avg_per_hour_productivity = ($monthly_avg_working_hours > 0 && $monthly_working_lines > 0)
            ? (int) round(($monthly_per_day_production / $monthly_working_lines) / $monthly_avg_working_hours)
            : 0;

        $yearly_avg_per_hour_productivity = ($yearly_avg_working_hours > 0 && $avg_monthly_lines > 0)
            ? (int) round(($yearly_per_day_production / $avg_monthly_lines) / $yearly_avg_working_hours)
            : 0;

        // cost per minute & cost per unit
        $monthly_cost_per_minute = $monthly_cpm;
        $yearly_cost_per_minute  = $avg_cpm_year;

        $monthly_cost_per_unit = number_format($monthly_cost_per_minute * $monthly_avg_sewing_smv, 2, '.', '');
        $yearly_cost_per_unit  = number_format($yearly_cost_per_minute * $yearly_avg_sewing_smv, 2, '.', '');

        // --- Build data array (same shape as your original) ---
        $data = [];

        $data['production_in_house']       = ['month' => $monthly_production_qty, 'year' => $yearly_production_qty, 'decimal' => 0];
        $data['per_day_avg_production']    = ['month' => $monthly_per_day_production, 'year' => $yearly_per_day_production, 'decimal' => 0];
        $data['avg_per_hour_productivity'] = ['month' => $monthly_avg_per_hour_productivity, 'year' => $yearly_avg_per_hour_productivity, 'decimal' => 0];
        $data['avg_working_hours']         = ['month' => $monthly_avg_working_hours, 'year' => $yearly_avg_working_hours, 'decimal' => 2];

        $data['avg_sewing_smv']            = ['month' => $monthly_avg_sewing_smv, 'year' => $yearly_avg_sewing_smv, 'decimal' => 2];
        $data['avg_sewing_efficiency']     = ['month' => number_format($monthly_sewing_eff, 2, '.', ''), 'year' => number_format($yearly_sewing_eff, 2, '.', ''), 'decimal' => 2];

        $data['working_days']              = ['month' => $monthly_working_days, 'year' => $yearly_working_days, 'decimal' => 0];
        $data['working_lines']             = ['month' => $monthly_working_lines, 'year' => $avg_monthly_lines, 'decimal' => 0];

        $data['sewing_produced_minutes']   = ['month' => (int)$monthly_sewing_produced_minutes, 'year' => (int)$yearly_sewing_produced_minutes, 'decimal' => 0];
        $data['sewing_worked_minutes']     = ['month' => (int)$monthly_sewing_worked_minutes, 'year' => (int)$yearly_sewing_worked_minutes, 'decimal' => 0];

        $data['direct_workforce']          = ['month' => $monthly_direct_worker, 'year' => $avg_direct_worker, 'decimal' => 0];
        $data['total_workforce']           = ['month' => $monthly_total_worker,  'year' => $avg_total_worker,  'decimal' => 0];

        $data['cost_per_minutes']          = ['month' => $monthly_cost_per_minute, 'year' => $yearly_cost_per_minute, 'decimal' => 3];
        $data['cost_per_unit']             = ['month' => $monthly_cost_per_unit, 'year' => $yearly_cost_per_unit, 'decimal' => 2];

        // meta/result
        $result = [
            'values'       => $data,
            'month'        => $month,
            'year'         => $year ?? date('Y'),
            'unit_id'      => $unit_id ?? null,
            'generated_at' => date('d F, Y h:i: A'),
            'generated_by' => isset(auth()->user()->name) ? ucwords(strtolower(auth()->user()->name)) : null
        ];

        return response()->json($result);
    }

   



}
