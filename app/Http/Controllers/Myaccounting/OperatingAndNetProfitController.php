<?php
namespace App\Http\Controllers\Myaccounting;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\PmsModels\MonthlyLockedReport;
use App\Http\Controllers\Myaccounting\ProfitLossReportController;

class OperatingAndNetProfitController extends Controller
{
    private $month    = null;
    private $from_date    = null;
    private $to_date      = null;
    private $report_type  = null;
    private $currency     = null;
    private $units        = [1=>'MBM',2=>'CEIL',3=>'AQL',8=>'CEW-1',17=>'CEW-2'];

    public function __construct()
    {
        ini_set('zlib.output_compression', 1);
        ini_set('max_execution_time', 3000);
    }

    public function index()
    {
        if(auth()->user()->canany(['Operating And Net Profit Report'])) {
            $title = 'Operating And Net Profit Report';
            return view('accounting.backend.pages.reports.profitLoss.operating-and-net-profit',compact('title'));
        }else{
            return $this->backWithError('Unauthorized');
        }
    }

    public function report_data(Request $request)
    {
        $this->report_type    = $request->report_type;  
        $this->month          = $request->month;
        $this->from_date      = $request->from_date;
        $this->to_date        = $request->to_date;
        $this->currency       = $request->currency;
        $report_key = $this->report_type."_".date('M-Y',strtotime($this->to_date))."_".$this->currency;
        $lockedData = MonthlyLockedReport::where('report_key',$report_key)->first();
        if($lockedData)
        {
            $data = $lockedData->report_data;
            $data['generated_at']           = date('d F, Y h:i: A');
            $data['generated_by']           = auth()->user()->name;
            return response()->json($data);
        }
        $result = $this->report_type == 'operating_profit' ? $this->operatingProfitReport() : $this->netProfitReport();
       
        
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

    private function operatingProfitReport()
    {
        $months = $this->month_data();
        $year = date('Y', strtotime($this->from_date));
        $unit_wise_profit_target = DB::table('pms.unit_wise_profit_target')
        ->select('unit_id','month_data','year','total_value')
        ->where('year',$year)
        ->orderBy('unit_id','asc')
        ->get()
        ->map(function($q) use ($months){
            $data = (Object)[];
            
            $data->unit_id = $q->unit_id;
            $data->months = collect(json_decode($q->month_data,true))->map(function($m) use ($months){
                    $m['amount'] = $m['amount'] * ($this->currency == 'USD' ? 1 : $months[$m->month]['rate']);
                    return $m;
                })->pluck('amount','month')->toArray();
            $data->total_value = array_sum($data->months);
           return $data;
        })->keyBy('unit_id')->toArray();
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
            $unit_data[$unit_id]['total_earning'] = round(array_sum($arr['earning_data'] ?? []));
            $unit_data[$unit_id]['expense_data'] = $arr['expense_data'] ?? [];
            $unit_data[$unit_id]['total_expense'] = round(array_sum($arr['expense_data'] ?? []));
            $unit_data[$unit_id]['profit_loss_data'] = $arr['profit_loss_data'] ?? [];
            $unit_data[$unit_id]['total_profit_loss'] = round(array_sum($arr['profit_loss_data'] ?? []));
            $unit_data[$unit_id]['target_operating_profit_data'] = $unit_wise_profit_target[$unit_id] ?? [];
        }

        return [
            'unit_data' => $unit_data,
            'months' => array_values($months),
            'month_chunks' => array_chunk(array_values($months),3),
            'units'  => $this->units,
            'currency'  => $this->currency,
            'report_type'  => $this->report_type,
            'report_title' => 'Operating Profit Report',
            'generated_at' => date('d F, Y h:i: A'),
            'generated_by' => isset(auth()->user()->name) ? ucwords(strtolower(auth()->user()->name)) : null
        ];

    }

    private function month_data()
    {
        $months = [];
        $to_date = date('Y', strtotime($this->from_date)) . '-12-31';
        
        $month_year_rates = DB::table('pms.monthly_dollar_rates')
            ->whereBetween(
                DB::raw("STR_TO_DATE(CONCAT(year, '-', month, '-01'), '%Y-%b-%d')"),
                [$this->from_date, $this->to_date]
            )
            ->orderBy(DB::raw("STR_TO_DATE(CONCAT(year, '-', month, '-01'), '%Y-%b-%d')"))
            ->pluck('rate', DB::raw("CONCAT(month, '-', year) AS month_year"))
            ->toArray();
        
        $current_date = $this->from_date;
        while (strtotime($current_date) <= strtotime($to_date)) {
            $start_of_month   = date('Y-m-01', strtotime($current_date)); // Start of the month
            $end_of_month     = date('Y-m',strtotime($start_of_month)) == date('Y-m') ? date('Y-m-d') : date('Y-m-t', strtotime($current_date));    // End of the month
            $month_year       = date('F-Y',strtotime($start_of_month));
            $short_month_year = date('M-y',strtotime($start_of_month));
            $month_name       = date('F',strtotime($start_of_month));
            $months[$short_month_year] = [
                'start'      => $start_of_month,
                'end'        => $end_of_month,
                'month_year' => $month_year,
                'short_month_year' => $short_month_year,
                'month_name' => $month_name,
                'rate'       => $this->currency == 'USD' ? ($month_year_rates[date('M-Y',strtotime($start_of_month))] ?? 0)  : 1,
            ];
            $current_date = date('Y-m-01', strtotime($current_date . ' +1 month'));
        }
        return $months;
    }

    private function netProfitReport()
    {
        $months = $this->month_data();
        $incomeStatement = new IncomeStatementReportController();
        $req = Request::create('/', 'GET', [
            'report_type'   => 2,
            'unit_id'   => -1,
            'from_date' => $this->from_date,
            'to_date'   => $this->to_date,
            'net_profit' => true,
            'currency' => $this->currency
        ]);
        
        $arr  = $incomeStatement->report_data($req);

        $unit_data = [];

        foreach ($this->units as $unit_id => $unit_name) {
            $unit_info = $arr['per_unit'][$unit_id];
            foreach ($months as $month) {
                $month_year = $month['short_month_year'];
                $unit_data[$unit_id]['earning_data'][$month_year] = (int) round((($unit_info['result']['sales_value_data']['months'][$month_year] ?? 0) -
                 ($unit_info['result']['cogs_data']['ledgers']['materials_for_sold_products']['months'][$month_year] ?? 0)) + ($unit_info['result']['other_income_data']['months'][$month_year] ?? 0));
            
                $unit_data[$unit_id]['expense_data'][$month_year] = (int) round(($unit_info['result']['cogs_data']['ledgers']['direct_labour']['months'][$month_year] ?? 0) +
                ($unit_info['result']['cogs_data']['ledgers']['sub-contract_expenses']['months'][$month_year] ?? 0) + 
                ($unit_info['result']['cogs_data']['ledgers']['factory_overhead']['months'][$month_year] ?? 0) + 
                ($unit_info['result']['operating_expense_data']['months'][$month_year] ?? 0) + 
                ($unit_info['result']['other_expense_data']['months'][$month_year] ?? 0));

                $unit_data[$unit_id]['profit_loss_data'][$month_year] = (int) round($unit_data[$unit_id]['earning_data'][$month_year] - $unit_data[$unit_id]['expense_data'][$month_year]);
                $unit_data[$unit_id]['target_net_profit_data'][$month_year] = null;
            }
            $unit_data[$unit_id]['total_earning'] = array_sum( $unit_data[$unit_id]['earning_data']);
            $unit_data[$unit_id]['total_expense'] = array_sum($unit_data[$unit_id]['expense_data']);
            $unit_data[$unit_id]['total_profit_loss'] = array_sum($unit_data[$unit_id]['profit_loss_data']);
        }

        return [
            'unit_data' => $unit_data,
            'months' => array_values($months),
            'month_chunks' => array_chunk(array_values($months),3),
            'units'  => $this->units,
            'currency'  => $this->currency,
            'report_type'  => $this->report_type,
            'report_title' => 'Net Profit Report',
            'generated_at' => date('d F, Y h:i: A'),
            'generated_by' => isset(auth()->user()->name) ? ucwords(strtolower(auth()->user()->name)) : null
        ];
    }

}