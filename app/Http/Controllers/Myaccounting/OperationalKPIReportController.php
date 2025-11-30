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

            // dd($month_wise_working_days,$monthly_lines,$salary_table_data,$production_data,$cpm);
         $data = [];
         $monthly_working_days = (int) $month_wise_working_days[$month]->working_days;
         $yearly_working_days = (int) collect($month_wise_working_days)->sum('working_days');
         $monthly_working_lines = (int) $monthly_lines[$month]->total_lines;
         $yearly_working_lines = (int) round(collect($monthly_lines)->avg('total_lines'));
         $monthly_production_qty = (int) $production_data[$month]->total_output_qty ?? 0;
         $yearly_production_qty = collect($production_data)->sum('total_output_qty');
         $monthly_sewing_produced_minutes = $production_data[$month]->total_day_sah ?? 0;
         $yearly_sewing_produced_minutes = collect($production_data)->sum('total_day_sah');
         $monthly_sewing_worked_minutes = $salary_table_data[$month]->worked_minutes ?? 0;
         $yearly_sewing_worked_minutes = collect($salary_table_data)->sum('worked_minutes');
         $monthly_sewing_eff = $monthly_sewing_worked_minutes > 0 ? number_format(($monthly_sewing_produced_minutes/$monthly_sewing_worked_minutes)*100,2,'.','') : 0;
         $yearly_sewing_eff = $yearly_sewing_worked_minutes > 0 ? number_format(($yearly_sewing_produced_minutes/$yearly_sewing_worked_minutes)*100,2,'.','') : 0;

         $monthly_avg_sewing_smv =  $monthly_production_qty > 0 ?  number_format($monthly_sewing_produced_minutes/ $monthly_production_qty,2,'.','') : 0;
         $yearly_avg_sewing_smv =  $yearly_production_qty > 0 ?  number_format($yearly_sewing_produced_minutes/ $yearly_production_qty,2,'.','') : 0;
         
        $data['production_in_house']          = ['month' => $monthly_production_qty,'year' => $yearly_production_qty,'decimal' => 0];
        $data['per_day_avg_production']       = [ 
            'month' => $monthly_working_days > 0 ? round($monthly_production_qty/$monthly_working_days) : 0,
            'year' => $yearly_working_days > 0 ? round($yearly_production_qty/$yearly_working_days) : 0,
            'decimal' => 0
        ];
        
        // $data['avg_per_hour_productivity']    = ['month' => $production_data[$month]->total_output_qty,'year' => collect($production_data)->sum('total_output_qty')];
        // $data['avg_working_hours']            = ['month' => $production_data[$month]->total_output_qty,'year' => collect($production_data)->sum('total_output_qty')];

        $data['avg_sewing_smv']               = ['month' => $monthly_avg_sewing_smv,'year' =>$yearly_avg_sewing_smv,'decimal' => 2];
        $data['avg_sewing_efficiency']        = ['month' => $monthly_sewing_eff,'year' => $yearly_sewing_eff,'decimal' => 2];
        $data['working_days']                 = ['month' => $monthly_working_days,'year' =>$yearly_working_days,'decimal' => 0];
        $data['working_lines']                = ['month' => $monthly_working_lines,'year' =>$yearly_working_lines,'decimal' => 0];
        $data['sewing_produced_minutes']      = ['month' => $monthly_sewing_produced_minutes,'year' => $yearly_sewing_produced_minutes,'decimal' => 0];
        $data['sewing_worked_minutes']        = ['month' => $monthly_sewing_worked_minutes,'year' =>  $yearly_sewing_worked_minutes,'decimal' => 0];
        $data['direct_workforce']             = ['month' => $salary_table_data[$month]->direct_worker,'year' => (int) round(collect( $salary_table_data)->avg('direct_worker')),'decimal' => 0];
        $data['total_workforce']              = ['month' => $salary_table_data[$month]->total_worker,'year' => (int) round(collect( $salary_table_data)->avg('total_worker')),'decimal' => 0];

        $data['cost_per_minutes']             = ['month' => $cpm[$month]->cpm,'year' => collect($cpm)->avg('cpm'),'decimal' => 3];

        $data['cost_per_unit']                = ['month' => number_format($data['cost_per_minutes']['month'] *  $data['avg_sewing_smv']['month'],2,'.',''),'year' => number_format($data['cost_per_minutes']['year'] *  $data['avg_sewing_smv']['year'],2,'.',''),'decimal' => 2];
        $result = [
            'values' => $data,
            'month'  => $month,
            'year'   => $year,
            'unit_id'   => $unit_id,
            'generated_at'           => date('d F, Y h:i: A'),
            'generated_by'           => ucwords(strtolower(auth()->user()->name))
        ];
        return response()->json($result);
    }

   



}
