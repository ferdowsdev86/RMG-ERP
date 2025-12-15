<?php

namespace App\Http\Controllers\Myaccounting;

use PDF;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\PmsModels\MonthlyLockedReport;
use Illuminate\Http\Response as HttpResponse;
use App\Http\Controllers\Myaccounting\ProfitLossReportController;

class ProductionPerformanceReportController extends Controller
{
    private $from_date = null;
    private $to_date = null;
    private $report_type = null;
    private $currency = null;
    private $units = [1=>'MBM',2=>'CEIL',3=>'AQL',8=>'CEW-1',17=>'CEW-2'];
    public function __construct()
    {
        ini_set('zlib.output_compression', 1);
        ini_set('max_execution_time', 3000);
    }

    public function index()
    {
        if(auth()->user()->canany(['Production VS Export Performance','Wash Production Performance'])) {
            $title = 'Production Performance Report';
            return view('accounting.backend.pages.reports.operational-report.production-performance',compact('title'));
        }else{
            return $this->backWithError('Unauthorized');
        }
    }

    public function report_data(Request $request)
    {
        $this->report_type    = $request->report_type;
        $this->from_date      = $request->from_date;
        $this->to_date        = $request->to_date;
        $this->currency        = $request->currency;
        $report_key = $this->report_type."_".date('M-Y',strtotime($this->to_date))."_".$this->currency;
        $lockedData = MonthlyLockedReport::where('report_key',$report_key)->first();
        if($lockedData)
        {
            $data = $lockedData->report_data;
            $data['generated_at']           = date('d F, Y h:i: A');
            $data['generated_by']           = auth()->user()->name;
            return response()->json($data);
        }
        $result = $this->report_type == 'production_vs_export' ? $this->productionVsExportPerformanceReport() : $this->washProductionPerformanceReport();
        if(!MonthlyLockedReport::where('report_key',$report_key)->exists())
        {
            MonthlyLockedReport::create([
                'report_key' => $report_key, 
                'currency' =>$this->currency ,
                'month_year' => date('M-Y',strtotime($this->to_date)), 
                'report_data' => $result, 
                'created_by'  => auth()->user()->id, 
            ]);
        }
        return response()->json($result);
    }

    private function productionVsExportPerformanceReport()
    {
        $unit_data = [];
        $profitLoss = new ProfitLossReportController();
        foreach ($this->units as $unit_id => $unit_name) {
           $req = Request::create('/', 'GET', [
                'unit_id'   => in_array($unit_id,[1,2,3]) ? $unit_id : -2,
                'from_date' => $this->from_date,
                'to_date'   => $this->to_date,
                'sub_unit_id' => in_array($unit_id,[1,2,3]) ? null : $unit_id,
                'performancce_report' => true,
                'currency' => $this->currency
            ]);
            
            $arr  = $profitLoss->report_data($req);
            $unit_data[$unit_id]['earning_data'] = $arr['earning_data'] ?? [];
            $unit_data[$unit_id]['expense_data'] = $arr['expense_data'] ?? [];
            $unit_data[$unit_id]['profit_loss_data'] = $arr['profit_loss_data'] ?? [];
            $unit_data[$unit_id]['shipment_data'] = $arr['other_charges_unit_ratio'] ?? [];
        }

        $months = $this->month_data();

        $unit_month_wise_working_days = DB::table('hr_yearly_holiday_planner')
            ->whereIn('hr_yhp_unit', [1,2,3])
            ->where('hr_yhp_open_status', '0')
            ->whereBetween('hr_yhp_dates_of_holidays', [$this->from_date, $this->to_date])
            ->selectRaw("
                hr_yhp_unit,
                YEAR(hr_yhp_dates_of_holidays) AS yr,
                (DATE_FORMAT(hr_yhp_dates_of_holidays, '%M-%Y')) as `month_year`,
                CONCAT_WS('_',hr_yhp_unit,(DATE_FORMAT(hr_yhp_dates_of_holidays, '%M-%Y'))) AS unit_month_year,
                DATE_FORMAT(hr_yhp_dates_of_holidays, '%M') AS month_name,
                COUNT(DISTINCT hr_yhp_dates_of_holidays) AS total_holidays,
                (DAY(LAST_DAY(MIN(hr_yhp_dates_of_holidays))) - COUNT(DISTINCT hr_yhp_dates_of_holidays)) AS working_days
            ")
            ->groupByRaw("
                hr_yhp_unit,
                YEAR(hr_yhp_dates_of_holidays),
                MONTH(hr_yhp_dates_of_holidays)
            ")
            ->orderByRaw("
                hr_yhp_unit,
                YEAR(hr_yhp_dates_of_holidays),
                MONTH(hr_yhp_dates_of_holidays)
            ")
            ->get()->keyBy('unit_month_year');

       $unit_month_wise_ot_holder_data = DB::table('hr_monthly_salary')
            ->whereRaw("STR_TO_DATE(CONCAT(year,'-',LPAD(month,2,'0'),'-01'), '%Y-%m-%d') BETWEEN ? AND ?", [$this->from_date, $this->to_date])
            ->whereIn('unit_id', [1,2,3])
            ->where('emp_status', 1)
            ->where('ot_status', 1)
            ->selectRaw("
                unit_id,
                LPAD(month, 2, '0') AS month_number,
                MONTHNAME(CONCAT(year, '-', LPAD(month, 2, '0'), '-01')) AS month_name,
                year,
                CONCAT(unit_id,'_',MONTHNAME(CONCAT(year, '-', LPAD(month, 2, '0'), '-01')),'-',year) as unit_month_year,
                COUNT(as_id) AS ot_manpower,
                ROUND(SUM(ot_hour)) AS ot_hour
            ")
            ->groupByRaw("unit_id, year, LPAD(month,2,'0')")
            ->orderByRaw("unit_id, year, LPAD(month,2,'0')")
            ->get()->keyBy('unit_month_year');

        $unit_month_wise_production_data = DB::table('mbm_ie.day_efficiency_details as ded')
            ->join('mbm_ie.day_efficiency_snap as des', 'ded.des_id', 'des.id')
            ->where('ded.type', 2)
            ->whereIn('des.unit_id', [1,2,3])
            ->whereBetween('des.report_date', [$this->from_date, $this->to_date])
            ->selectRaw("
                des.unit_id,
                DATE_FORMAT(des.report_date, '%M-%Y') as `month_year`,
                DATE_FORMAT(des.report_date, '%M') as month_name,
                CONCAT_WS('_',des.unit_id,DATE_FORMAT(des.report_date, '%M-%Y')) as unit_month_year,
                SUM(ded.output_qty) as total_output_qty,
                ROUND(SUM(ded.day_sah)) as total_sah_hr,
                ROUND(SUM(ded.day_sah)*60) as total_sah_minute,
                SUM(ded.total_day_man_hrs) as total_man_hour
            ")
            ->groupByRaw("des.unit_id,YEAR(des.report_date), MONTH(des.report_date)")
            ->orderByRaw("des.unit_id,YEAR(des.report_date), MONTH(des.report_date)")
            ->get()->keyBy('unit_month_year');

        foreach ($months  as $key => &$month) {
            $total_sah_minutes = 0;
            foreach ($this->units as $unit_id => $unit_name) {
                $groupKey = $unit_id.'_'.$month['month_year'];
                $produce_qty = $unit_month_wise_production_data[$groupKey]->total_output_qty ?? 0; 
                $sah_hrs = $unit_month_wise_production_data[$groupKey]->total_sah_hr ?? 0;
                $sah_minutes = $unit_month_wise_production_data[$groupKey]->total_sah_minute ?? 0;
                $total_sah_minutes += $sah_minutes;
                $avg_smv_min = $produce_qty > 0 ? (int) round($sah_minutes/$produce_qty) : 0;
                $available_man_hour = $unit_month_wise_production_data[$groupKey]->total_man_hour ?? 0;
                $avg_efficiency = $available_man_hour > 0 ? round(($sah_hrs/$available_man_hour)*100) : 0;
                $ot_manpower = $unit_month_wise_ot_holder_data[$groupKey]->ot_manpower ?? 0;
                $ot_hour = $unit_month_wise_ot_holder_data[$groupKey]->ot_hour ?? 0;
                $avg_working_day_per_month = $unit_month_wise_working_days[$groupKey]->working_days ?? 0;
                $per_person_ot = $ot_manpower > 0 ? number_format($ot_hour/$ot_manpower,2,'.','') : 0;
                $per_person_per_day_ot = $avg_working_day_per_month > 0 ? number_format($per_person_ot/$avg_working_day_per_month,2,'.','') : 0;
                $month['production_headings']['produce_qty']['units'][$unit_id] = $produce_qty;
                $month['production_headings']['produce_qty']['total'] += $produce_qty;
                $month['production_headings']['sah_hrs']['units'][$unit_id] = round($sah_hrs/1000); 
                $month['production_headings']['sah_hrs']['total'] += round($sah_hrs/1000);
                $month['production_headings']['avg_smv_min']['units'][$unit_id] = $avg_smv_min; 
                $month['production_headings']['available_man_hour']['units'][$unit_id] = $available_man_hour; 
                $month['production_headings']['available_man_hour']['total'] += $available_man_hour;
                $month['production_headings']['avg_efficiency']['units'][$unit_id] = $avg_efficiency; 
                $month['production_headings']['no_of_machine']['units'][$unit_id] = 0; 
                $month['production_headings']['no_of_machine']['total'] += 0;
                $month['production_headings']['ot_manpower']['units'][$unit_id] = $ot_manpower; 
                $month['production_headings']['ot_manpower']['total'] += $ot_manpower;
                $month['production_headings']['ot_hour']['units'][$unit_id] = $ot_hour; 
                $month['production_headings']['ot_hour']['total'] += $ot_hour;
                $month['production_headings']['avg_working_day_per_month']['units'][$unit_id] = $avg_working_day_per_month; 
                $month['production_headings']['per_person_ot']['units'][$unit_id] = $per_person_ot; 
                $month['production_headings']['per_person_per_day_ot']['units'][$unit_id] = $per_person_per_day_ot; 

                $ship_qty_pcs = $unit_data[$unit_id]['shipment_data'][$month['short_month_year']]['units'][$unit_id]['total_qty'] ?? 0;
                $ship_value = $unit_data[$unit_id]['shipment_data'][$month['short_month_year']]['units'][$unit_id]['total_value'] ?? 0;
                $avg_price = $ship_qty_pcs > 0 ? number_format($ship_value/$ship_qty_pcs,2,'.','') : 0;
                $month['export_headings']['ship_qty_pcs']['units'][$unit_id] =  $ship_qty_pcs;
                $month['export_headings']['ship_qty_pcs']['total'] += $ship_qty_pcs;
                $month['export_headings']['ship_value']['units'][$unit_id] = (int) round($ship_value/1000);
                $month['export_headings']['ship_value']['total'] += $ship_value;
                $month['export_headings']['avg_price']['units'][$unit_id] =  $avg_price;

                $total_revenue = $unit_data[$unit_id]['earning_data'][$month['short_month_year']] ?? 0;
                $total_expense = $unit_data[$unit_id]['expense_data'][$month['short_month_year']] ?? 0;
                $total_profit_loss = $unit_data[$unit_id]['profit_loss_data'][$month['short_month_year']] ?? 0;
                $month['export_profit_loss_headings']['total_revenue']['units'][$unit_id] =  (int) round($total_revenue/1000);
                $month['export_profit_loss_headings']['total_revenue']['total'] += $total_revenue;
                $month['export_profit_loss_headings']['total_expense']['units'][$unit_id] =  (int) round($total_expense/1000);
                $month['export_profit_loss_headings']['total_expense']['total'] += $total_expense;
                $month['export_profit_loss_headings']['total_profit_loss']['units'][$unit_id] =  (int) round($total_profit_loss/1000);
                $month['export_profit_loss_headings']['total_profit_loss']['total'] += $total_profit_loss;

                $profit_pctg_on_fob = $ship_value > 0 ? number_format(($total_profit_loss/$ship_value)*100,2,'.','') : 0;
                $profit_pctg_on_cm = $total_revenue > 0 ? number_format(($total_profit_loss/$total_revenue)*100,2,'.','') : 0;
                $month['export_profit_loss_pctg_headings']['profit_pctg_on_fob']['units'][$unit_id] =  $profit_pctg_on_fob;
                $month['export_profit_loss_pctg_headings']['profit_pctg_on_cm']['units'][$unit_id] =  $profit_pctg_on_cm;

            }

            $month['production_headings']['avg_smv_min']['total'] = $month['production_headings']['produce_qty']['total'] > 0 ? 
            (int) round($total_sah_minutes/$month['production_headings']['produce_qty']['total']) : 0;
            $month['production_headings']['avg_efficiency']['total'] = ($month['production_headings']['available_man_hour']['total'] > 0 ?
                round((($month['production_headings']['sah_hrs']['total']*1000)/$month['production_headings']['available_man_hour']['total'])*100) : 0);

            $unit_working_days = array_filter($month['production_headings']['avg_working_day_per_month']['units'], fn($v) => (float)$v > 0);
            $avg_working_day   = array_sum($unit_working_days) / count($unit_working_days);
            $month['production_headings']['avg_working_day_per_month']['total'] = round($avg_working_day);

            $month['production_headings']['per_person_ot']['total'] = $month['production_headings']['ot_manpower']['total'] > 0 ? 
            number_format($month['production_headings']['ot_hour']['total']/$month['production_headings']['ot_manpower']['total'],2,'.','') : 0;
            $month['production_headings']['per_person_per_day_ot']['total'] = $month['production_headings']['avg_working_day_per_month']['total'] > 0 ? 
            number_format($month['production_headings']['per_person_ot']['total']/$month['production_headings']['avg_working_day_per_month']['total'],2,'.','') : 0;
            
             $month['export_headings']['avg_price']['total'] = $month['export_headings']['ship_qty_pcs']['total'] > 0 ?
              number_format($month['export_headings']['ship_value']['total']/$month['export_headings']['ship_qty_pcs']['total'],2,'.','') : 0;

            

            $month['export_profit_loss_pctg_headings']['profit_pctg_on_fob']['total'] = $month['export_headings']['ship_value']['total'] > 0 ?
             number_format(($month['export_profit_loss_headings']['total_profit_loss']['total']/$month['export_headings']['ship_value']['total'])*100,2,'.','') : 0;
        
            $month['export_profit_loss_pctg_headings']['profit_pctg_on_cm']['total'] = $month['export_profit_loss_headings']['total_revenue']['total'] > 0 ?
             number_format(($month['export_profit_loss_headings']['total_profit_loss']['total']/$month['export_profit_loss_headings']['total_revenue']['total'])*100,2,'.','') : 0;
        
            $month['export_headings']['ship_value']['total'] = (int) round($month['export_headings']['ship_value']['total']/1000);

            $month['export_profit_loss_headings']['total_revenue']['total'] = (int) round( $month['export_profit_loss_headings']['total_revenue']['total']/1000);
            $month['export_profit_loss_headings']['total_expense']['total'] = (int) round( $month['export_profit_loss_headings']['total_expense']['total']/1000);
            $month['export_profit_loss_headings']['total_profit_loss']['total'] = (int) round( $month['export_profit_loss_headings']['total_profit_loss']['total']/1000);
        }
        unset($month);
        return [
            'heading' => $this->heading_list(),
            'values' => $months,
            'units'  => $this->units,
            'currency'  => $this->currency,
            'report_type'  => $this->report_type,
            'report_title' => 'Production VS Export Performance',
            'generated_at' => date('d F, Y h:i: A'),
            'generated_by' => isset(auth()->user()->name) ? ucwords(strtolower(auth()->user()->name)) : null
        ];
    }

    private function month_data()
    {
        $months = [];
        $month_year_rates = DB::table('pms.monthly_dollar_rates')
            ->whereBetween(
                DB::raw("STR_TO_DATE(CONCAT(year, '-', month, '-01'), '%Y-%b-%d')"),
                [$this->from_date, $this->to_date]
            )
            ->orderBy(DB::raw("STR_TO_DATE(CONCAT(year, '-', month, '-01'), '%Y-%b-%d')"))
            ->pluck('rate', DB::raw("CONCAT(month, '-', year) AS month_year"))
            ->toArray();
        $current_date = $this->from_date;
        while (strtotime($current_date) <= strtotime($this->to_date)) {
            $start_of_month   = date('Y-m-01', strtotime($current_date)); // Start of the month
            $end_of_month     = date('Y-m',strtotime($start_of_month)) == date('Y-m') ? date('Y-m-d') : date('Y-m-t', strtotime($current_date));    // End of the month
            $month_year       = date('F-Y',strtotime($start_of_month));
            $short_month_year = date('M-y',strtotime($start_of_month));
            $month_name       = date('F',strtotime($start_of_month));
            $months[] = array_merge([
                'start'      => $start_of_month,
                'end'        => $end_of_month,
                'month_year' => $month_year,
                'short_month_year' => $short_month_year,
                'month_name' => $month_name,
                'rate'       => $this->currency == 'USD' ? ($month_year_rates[date('M-Y',strtotime($start_of_month))] ?? 0)  : 1,
            ],$this->heading_list());
            $current_date = date('Y-m-01', strtotime($current_date . ' +1 month'));
        }
        return $months;
    }

    private function heading_list()
    {
        return [
            'production_headings'   => [
                    'produce_qty'               => ['title' => 'Produce Qty (Pcs)','units' => [],'total' => 0,'decimal' => 0],
                    'sah_hrs'                   => ['title' => 'SAH Hrs/K','units' => [],'total' => 0,'decimal' => 0],
                    'avg_smv_min'               => ['title' => 'Average SMV Min.','units' => [],'total' => 0,'decimal' => 0],
                    'available_man_hour'        => ['title' => 'Available Man Hour','units' => [],'total' => 0,'decimal' => 0],
                    'avg_efficiency'            => ['title' => 'Avaerage Efficiency','units' => [],'total' => 0,'decimal' => 0],
                    'no_of_machine'             => ['title' => 'No. Of Machine','units' => [],'total' => 0,'decimal' => 0],
                    'ot_manpower'               => ['title' => 'OT Manpower','units' => [],'total' => 0,'decimal' => 0],
                    'avg_working_day_per_month' => ['title' => 'Average Working Day/Month','units' => [],'total' => 0,'decimal' => 0],
                    'ot_hour'                   => ['title' => 'OT Hour','units' => [],'total' => 0,'decimal' => 0],
                    'per_person_ot'             => ['title' => 'Per Person OT','units' => [],'total' => 0,'decimal' => 2],
                    'per_person_per_day_ot'     => ['title' => 'Per Person Per Day OT','units' => [],'total' => 0,'decimal' => 2],
                ],
                'export_headings'  => [
                    'ship_qty_pcs' => ['title' => 'Ship Qty (Pcs)','units' => [],'total' => 0,'decimal' => 0],
                    'ship_value' => ['title' => 'Ship Value ($)/K','units' => [],'total' => 0,'decimal' => 0],
                    'avg_price' => ['title' => 'Average Price ($)/PC','units' => [],'total' => 0,'decimal' => 2],
                ],
                'export_profit_loss_headings'  => [
                    'total_revenue' => ['title' => 'Total Revenue ($)/K','units' => [],'total' => 0,'decimal' => 0],
                    'total_expense' => ['title' => 'Total Expense ($)/K','units' => [],'total' => 0,'decimal' => 0],
                    'total_profit_loss' => ['title' => 'Total Profit & Loss ($)/K','units' => [],'total' => 0,'decimal' => 0],
                ],
                'export_profit_loss_pctg_headings'  => [
                    'profit_pctg_on_fob' => ['title' => 'Profit % On FOB','units' => [],'total' => 0,'decimal' => 2],
                    'profit_pctg_on_cm' => ['title' => 'Profit % On CM','units' => [],'total' => 0,'decimal' => 2],
                ],
        ];
    }

    private function washProductionPerformanceReport()
    {
        
    }
}
