<?php

namespace App\Http\Controllers\Myaccounting;

use PDF;
use DateTime;
use App\Models\Hr\Unit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\PmsModels\MonthlyCommonSalary;
use App\Models\PmsModels\Accounts\ChartOfAccount;
use App\Models\PmsModels\Accounts\EntryItem;
use App\Models\PmsModels\MonthlyLockedReport;
use App\Models\PmsModels\ProfitLossReport;

class ProfitLossReportController extends Controller
{
    public function __construct()
    {
        ini_set('zlib.output_compression', 1);
        ini_set('max_execution_time', 3000);
    }

    public function index()
    {
        if(auth()->user()->canany(['Profit And Loss Details Report'])) {
            $data['title'] = 'Actual Profit And Loss Details Report';
            $units = DB::table('hr_unit')->whereIn('hr_unit_id',[1,2,3,9])->select('hr_unit_id','hr_unit_name','hr_unit_short_name')->orderBy('hr_unit_id','asc')->get()->toArray();
            array_unshift($units, (object) ["hr_unit_id" => -1, "hr_unit_name" => "All", "hr_unit_short_name" => "All"]);
            $newUnit = (object) ["hr_unit_id" => -2, "hr_unit_name" => "CUTTING EDGE WASH", "hr_unit_short_name" => "CEW"];
            array_splice($units, count($units) - 1, 0, [$newUnit]);
            $data['units']     = $units;
            $data['exchange_rate_view'] = auth()->user()->hasRole('Super Admin') || auth()->user()->can('Profit Loss Report Exchange Rate') ? true : false;
            return view('accounting.backend.pages.reports.monthly-budget.report', $data);
        }else{
            return $this->backWithError('Unauthorized');
        }
    }

    public function report_data(Request $request)
    {
        
        $default_coa = accountDefaultSettings();
        $unit_id            = $request->unit_id;
        $sub_unit_id        = isset($request->sub_unit_id) ? $request->sub_unit_id : null;
        $startDate          = $request->from_date;
        $endDate            = $request->to_date;
        if($startDate >= date('Y-01-01') && $endDate <= date('Y-06-30'))
        {
            $endDate = date('Y-06-30');
        }
        $revenue_coa_code   = [40113,40102,40103,40104,40105,40106,40107,40108,40109,40111,40112,40115,40116];//40110 will show next
        $cost_coa_code      = [5010101,5010104,5010105,5010106,5010107];
        $wash_unit_ids      = [8,17];//8=CEW1,17=CEW2

        $report_key = "profit_loss_report_".$unit_id."_".$sub_unit_id."_".date('M-Y',strtotime($endDate))."_".$request->currency;
        $lockedData = MonthlyLockedReport::where('report_key',$report_key)->first();
        if($lockedData && !isset($request->performancce_report))
        {
            $data = $lockedData->report_data;
            $data['generated_at']           = date('d F, Y h:i: A');
            $data['generated_by']           = auth()->user()->name;
            if(isset($request->pdf) && $request->pdf == 'download')
            {
                $filename = 'Actual-Profit-And-Loss-Details-Report-' . date('Y-m-d') . '.pdf';
                $data['unit'] = Unit::find(!in_array($unit_id,[-1,-2]) ? $unit_id : ($unit_id == -2 ? 8 : 1));
                $pdf = PDF::loadView('accounting.backend.pages.reports.monthly-budget.pdf', compact('data'));
                return $pdf->download($filename);
            }
            return response()->json($data);
        }

        $wash_revenue = [
            '40105' => [
                'Jan-25' => [
                    '8' => 51835,
                    '17' => 95817,
                ],
                'Feb-25' => [
                    '8' => 33293,
                    '17' => 85147,
                ]
            ],
            '40111' => [
                'Jan-25' => [
                    '8' => 103596,
                    '17' => 69024,
                ]
            ],
        ];

        $export_freight_insurance_charge_unit_ratio = [
            1=> 0.6,
            2=>0.4
        ];
        $other_charges_ledger_codes = [501010311,5020204,501010349,5020214,
        501010321,501010341,501010338,5020215];
        // $export_freight_insurance_ledger_codes = [5020213,5020237];
        list($unit_pct_ratio,$unit_mkt_pct_ratio,$foreign_employee_ids,$common_mkt_employee_ids,
        $commonLocationIds,$excludeEmployeeIds,$hr_common_monthly_salary,$hr_mkt_monthly_salary,
        $common_transactions,$fcl2_transactions,
        $foreign_employee_salary,$bank_charge_transaction,$other_charge_transactions,
        $export_freight_insurance_charge_transactions,$other_charges_unit_ratio,$wash_salary,
        $marketing_salary_data_from_library,$foreign_cash_payment,$mgmt_salaries,$profit_loss_report_custom_data ) = [
             [],[],[],[],[],[],[],[],[],[],[],[],[],[],[],[],[],[],[],[]
        ];

        $month_year_rates = DB::table('pms.monthly_dollar_rates')
        ->whereBetween(
            DB::raw("STR_TO_DATE(CONCAT(year, '-', month, '-01'), '%Y-%b-%d')"),
            [$startDate, $endDate]
        )
        ->orderBy(DB::raw("STR_TO_DATE(CONCAT(year, '-', month, '-01'), '%Y-%b-%d')"))
        ->pluck('rate', DB::raw("CONCAT(month, '-', year) AS month_year"))
        ->toArray();



        $months = [];
        $current_date = $startDate;
        while (strtotime($current_date) <= strtotime($endDate)) {
            $start_of_month = date('Y-m-01', strtotime($current_date)); // Start of the month
            $end_of_month = date('Y-m',strtotime($start_of_month)) == date('Y-m') ? date('Y-m-d') : date('Y-m-t', strtotime($current_date));    // End of the month
            $month_year = date('M-y',strtotime($start_of_month));
            $month_name = date('F',strtotime($start_of_month));
            $months[] = [
                'start' => $start_of_month,
                'end' => $end_of_month,
                'month_year' => $month_year,
                'month_name' => $month_name,
                'rate' => $request->currency == 'USD' ? ($month_year_rates[date('M-Y',strtotime($start_of_month))] ?? 0)  : 1
            ];
            $current_date = date('Y-m-01', strtotime($current_date . ' +1 month'));
        }
      
        $common_cost_centers = DB::table('pms.cost_centres')->whereNull('account_group_id')->pluck('id')->toArray();

        $expense_groups_ids = $this->getRelatedGroups(165, DB::table('pms.account_groups')->get());
        $expense_groups_ids = array_merge($expense_groups_ids,[137,139]);
        $expense_ledgers = DB::table('pms.chart_of_accounts as coa')
            ->leftJoin('pms.expense_groups as eg', 'coa.expense_group_id', 'eg.id')
            ->leftJoin('pms.account_groups as ag', 'coa.account_group_id', 'ag.id')
            ->selectRaw("
                coa.id,
                coa.name,
                coa.code,coa.account_group_id,
                COALESCE(coa.expense_group_id, 0) as expense_group_id,
                COALESCE(eg.name, 'Others') as expense_group,ag.name as account_group,ag.code as account_group_code,
                COALESCE(eg.serial, 0) as serial
            ")
            ->whereIn('coa.account_group_id', $expense_groups_ids)
            ->whereNotIn('account_group_id',[191,205,219,190,206])
            ->whereNotIn('coa.code',array_merge($cost_coa_code,['5020159']))
            ->where([['coa.expense_show', 1]])
            ->when(!empty($unit_id) && $unit_id==-1, function ($q) {
                $q->where(function($q2) {
                    $q2->where('coa.unit_id', '<>', 21)
                    ->orWhereNull('coa.unit_id');
                });
            })
            ->when(!empty($unit_id) && !in_array($unit_id,[-1,-2]), function ($query) use ($unit_id) {
                $query->where(function($q) use ($unit_id) {
                    $q->whereNull('coa.unit_id')
                    ->orWhere('coa.unit_id', $unit_id);
                });
            })
            ->when(!empty($unit_id) && $unit_id == -2, function ($query) use ($wash_unit_ids) {
                $query->where(function($q) use ($wash_unit_ids) {
                    $q->whereNull('coa.unit_id')
                    ->orWhereIn('coa.unit_id', $wash_unit_ids);
                });
            })
            ->orderBy('coa.id')
            ->get();
        $financial_expense_ledgers = DB::table('pms.chart_of_accounts as coa')
            ->leftJoin('pms.expense_groups as eg', 'coa.expense_group_id', 'eg.id')
            ->leftJoin('pms.account_groups as ag', 'coa.account_group_id', 'ag.id')
            ->selectRaw("
                coa.id,
                coa.name,
                coa.code,coa.account_group_id,
                COALESCE(coa.expense_group_id, 0) as expense_group_id,
                COALESCE(eg.name, 'Others') as expense_group,ag.name as account_group,ag.code as account_group_code,
                COALESCE(eg.serial, 0) as serial
            ")
            ->whereIn('account_group_id',[191,205,219,190,206])
            ->orderBy('coa.id')
            ->get();

        $expense_ledgers = $expense_ledgers->merge($financial_expense_ledgers);
        $lastMaxSerial = $expense_ledgers->max('serial') + 1;
        $lastMaxExpenseGroupId = $expense_ledgers->max('expense_group_id') + 1;

       //191=Bank Charge-FCC,219 = EPP Charge,205 = Interest on upas loan,190=Bank Charge-Factoring,206= Interest on discount loan
        $expense_ledger_ids = $expense_ledgers->whereNotIn('account_group_id',[191,205,219,190,206])->pluck('id')->toArray();
        // $expense_ledger_ids = !empty($unit_id) && $unit_id != -1 ? $expense_ledgers->whereNotIn('account_group_id',[191,205,219,190,206])->pluck('id')->toArray() : $expense_ledgers->pluck('id')->toArray();


        $bank_ledgers = $expense_ledgers->whereIn('account_group_id',[191,205,219,190,206])->groupBy('account_group_id')->map(function($q)  use ($lastMaxSerial,$lastMaxExpenseGroupId){
                $account_group = $q->first();
                return (Object)[
                    "id"=> $account_group->account_group_id,
                    "name"=> $account_group->account_group,
                    "code"=> $account_group->account_group_code,
                    "account_group_id"=> null,
                    "expense_group_id"=> $lastMaxExpenseGroupId,
                    "expense_group"=> 'Financial Expense',
                    "account_group"=> null,
                    "account_group_code"=> null,
                    "serial"=> $lastMaxSerial,
                ];
            });


        $transactions = DB::table('pms.entry_items as ei')
            ->join('pms.entries as e', 'ei.entry_id', '=', 'e.id')
            ->leftJoin('pms.cost_centres as cc', 'ei.cost_centre_id', '=', 'cc.id')
            ->selectRaw("
                ei.chart_of_account_id as id,
                DATE_FORMAT(e.date, '%b-%y') as month,
               COALESCE(ROUND(SUM(IF(ei.debit_credit = 'D', ei.amount, -ei.amount)), 0), 0) as amount
            ")
            ->whereIn('ei.chart_of_account_id', $expense_ledger_ids)
            ->whereBetween('e.date', [$startDate, $endDate])
            ->where('e.unit_id','<>',21)
            ->when(!empty($unit_id) && !in_array($unit_id,[-1,-2]), function ($query) use ($unit_id,$common_cost_centers) {
                $query->where('e.unit_id', $unit_id)->whereNotIn('ei.cost_centre_id', $common_cost_centers);
            })
            ->when(!empty($unit_id) && $unit_id == -2, function ($query) use ($wash_unit_ids,$common_cost_centers) {
                $query->whereIn('e.unit_id', $wash_unit_ids)->whereNotIn('ei.cost_centre_id', $common_cost_centers);
            })
            ->groupByRaw("ei.chart_of_account_id, DATE_FORMAT(e.date, '%b-%y')")
            ->get()
            ->keyBy(fn ($transaction) => "{$transaction->id}-{$transaction->month}");

        $expense_ledgers = $expense_ledgers->whereNotIn('account_group_id',[191,205,219,190,206])->merge($bank_ledgers);
        $other_charge_ledger_ids = $expense_ledgers->whereIn('code',$other_charges_ledger_codes)->pluck('id')->toArray();

        $bank_charge_transaction = DB::table('pms.entry_items as ei')
        ->join('pms.entries as e', 'ei.entry_id', '=', 'e.id')
        ->join('pms.chart_of_accounts as c', 'ei.chart_of_account_id', '=', 'c.id')
        // ->leftJoin('pms.cost_centres as cc', 'ei.cost_centre_id', '=', 'cc.id')
        ->selectRaw("
            DATE_FORMAT(e.date, '%b-%y') as month,c.account_group_id,CONCAT_WS('-',c.account_group_id,DATE_FORMAT(e.date, '%b-%y')) as group_key,
            COALESCE(ROUND(SUM(IF(ei.debit_credit = 'D', ei.amount, -ei.amount)), 0), 0) as amount
        ")
        // ->when($unit_id != -1,function($q){
        //     $q->whereIn('e.unit_id', [1,2,3,8,17]);
        // })
        ->where('e.unit_id','<>',21)
        ->whereIn('c.account_group_id', [191,205,219,190,206])
        ->whereNotIn('ei.chart_of_account_id',$other_charge_ledger_ids)
        ->whereBetween('e.date', [$startDate, $endDate])
        ->groupByRaw("c.account_group_id,DATE_FORMAT(e.date, '%b-%y')")
        ->get()
        ->keyBy('group_key');

        // if($unit_id != -2)
        // {
            // dd(array_merge($other_charge_ledger_ids, [530]));
            // $other_charge_transactions = DB::table('pms.entry_items as ei')
            // ->join('pms.entries as e', 'ei.entry_id', '=', 'e.id')
            // ->selectRaw("
            //     ei.chart_of_account_id as id,
            //     DATE_FORMAT(e.date, '%b-%y') as month,
            //     COALESCE(ROUND(SUM(IF(ei.debit_credit = 'D', ei.amount, -ei.amount)), 0), 0) as amount
            // ")
            // ->whereIn('ei.chart_of_account_id',$other_charge_ledger_ids)//530=L/C commission & charges merge with Bank Charge Import
            // ->whereIn('e.unit_id',[1,2,3])
            // ->whereBetween('e.date', [$startDate, $endDate])
            // ->groupByRaw("ei.chart_of_account_id, DATE_FORMAT(e.date, '%b-%y')")
            // ->get()
            // ->keyBy(fn ($transaction) => "{$transaction->id}-{$transaction->month}");

            $other_charge_transactions = DB::table('pms.entry_items as ei')
            ->join('pms.entries as e', 'ei.entry_id', '=', 'e.id')
            ->selectRaw("
                CASE
                    WHEN ei.chart_of_account_id = 530 AND e.date >= '2025-05-01' THEN 317
                    ELSE ei.chart_of_account_id
                END as id,
                DATE_FORMAT(e.date, '%b-%y') as month,
                COALESCE(ROUND(SUM(IF(ei.debit_credit = 'D', ei.amount, -ei.amount)), 0), 0) as amount
            ")
            ->whereIn('ei.chart_of_account_id', array_merge($other_charge_ledger_ids, [530]))
            ->whereIn('e.unit_id', [1, 2, 3])
            ->whereBetween('e.date', [$startDate, $endDate])
            ->groupByRaw("
                CASE
                    WHEN ei.chart_of_account_id = 530 AND e.date >= '2025-05-01' THEN 317
                    ELSE ei.chart_of_account_id
                END,
                DATE_FORMAT(e.date, '%b-%y')
            ")
            ->get()
            ->keyBy(fn ($transaction) => "{$transaction->id}-{$transaction->month}");
            // dd($other_charge_transactions);

        // }
        if(!empty($unit_id) && $unit_id != -1)
        {
            $unit_pct_ratio = DB::table('pms.unit_wise_salary_ratio')->selectRaw("ratio_pct/100 as pct, CASE WHEN unit_id IN (8,17) THEN -2 ELSE unit_id END as unit_id")->get()->pluck('pct','unit_id')->toArray();
            $unit_mkt_pct_ratio = DB::table('pms.unit_wise_mkt_team_salary_ratio')->selectRaw("ratio_pct/100 as pct, unit_id")->get()->pluck('pct','unit_id')->toArray();
            $foreign_employee_ids = DB::table('hr_as_basic_info')->where('foreign_local', 'F')->pluck('associate_id')->toArray();
            $common_mkt_employee_ids = DB::table('hr_as_basic_info')->where('mkt_team_common_group', 1)->pluck('associate_id')->toArray();
            $commonLocationIds = DB::table('hr_location')->where('common_salary_status', 1)->pluck('hr_location_id')->toArray();
            $excludeEmployeeIds = array_merge($foreign_employee_ids, $common_mkt_employee_ids);

            $hr_common_monthly_salary = $this->common_employee_salary($excludeEmployeeIds,$startDate, $endDate,$commonLocationIds);

            $hr_mkt_monthly_salary = $this->mkt_employee_salary($startDate, $endDate,$common_mkt_employee_ids);

            $marketing_salary_data_from_library = $this->marketing_salary_data_from_library($startDate, $endDate);

            // $foreign_employee_salary = $this->foreign_employee_salary($unit_id, $startDate, $endDate);

            $common_transactions = DB::table('pms.entry_items as ei')
                ->join('pms.entries as e', 'ei.entry_id', '=', 'e.id')
                ->leftJoin('pms.cost_centres as cc', 'ei.cost_centre_id', '=', 'cc.id')
                ->selectRaw("
                    ei.chart_of_account_id as id,
                    DATE_FORMAT(e.date, '%b-%y') as month,
                    COALESCE(ROUND(SUM(IF(ei.debit_credit = 'D', ei.amount, -ei.amount)), 0), 0) as amount
                ")
                ->whereIn('ei.chart_of_account_id', $expense_ledger_ids)
                ->whereIn('ei.cost_centre_id', $common_cost_centers)
                ->whereBetween('e.date', [$startDate, $endDate])
                ->whereNotIn('ei.unit_id', [10,21])
                ->groupByRaw("ei.chart_of_account_id, DATE_FORMAT(e.date, '%b-%y')")
                ->get()
                ->keyBy(fn ($transaction) => "{$transaction->id}-{$transaction->month}");
            // $unit_wise_common_transactions = DB::table('pms.entry_items as ei')
            //     ->join('pms.entries as e', 'ei.entry_id', '=', 'e.id')
            //     ->leftJoin('pms.cost_centres as cc', 'ei.cost_centre_id', '=', 'cc.id')
            //     ->selectRaw("
            //         ei.chart_of_account_id as id,
            //         DATE_FORMAT(e.date, '%b-%y') as month,
            //         COALESCE(ROUND(SUM(IF(ei.debit_credit = 'D', ei.amount, -ei.amount)), 0), 0) as amount
            //     ")
            //     ->whereIn('ei.chart_of_account_id', $expense_ledger_ids)
            //     ->whereIn('ei.cost_centre_id', $common_cost_centers)
            //     ->whereBetween('e.date', [$startDate, $endDate])
            //     ->whereNotIn('ei.unit_id', [10,21])
            //     ->when(!empty($unit_id) && !in_array($unit_id,[-1,-2]), function ($query) use ($unit_id,$common_cost_centers) {
            //         $query->where('e.unit_id', $unit_id);
            //     })
            //     ->when(!empty($unit_id) && $unit_id == -2, function ($query) use ($wash_unit_ids,$common_cost_centers) {
            //         $query->whereIn('e.unit_id', $wash_unit_ids);
            //     })
            //     ->groupByRaw("ei.chart_of_account_id, DATE_FORMAT(e.date, '%b-%y')")
            //     ->get()
            //     ->keyBy(fn ($transaction) => "{$transaction->id}-{$transaction->month}");

            $fcl2_transactions = DB::table('pms.entry_items as ei')
                ->join('pms.entries as e', 'ei.entry_id', '=', 'e.id')
                // ->leftJoin('pms.cost_centres as cc', 'ei.cost_centre_id', '=', 'cc.id')
                ->selectRaw("
                    ei.chart_of_account_id as id,
                    DATE_FORMAT(e.date, '%b-%y') as month,
                    COALESCE(ROUND(SUM(IF(ei.debit_credit = 'D', ei.amount, -ei.amount)), 0), 0) as amount
                ")
                ->whereIn('ei.chart_of_account_id', $expense_ledger_ids)
                ->whereBetween('e.date', [$startDate, $endDate])
                ->when(!empty($unit_id) && $unit_id != -1, function ($query) use ($unit_id) {
                    $query->where('e.unit_id', 10);
                })
                ->groupByRaw("ei.chart_of_account_id, DATE_FORMAT(e.date, '%b-%y')")
                ->get()
                ->keyBy(fn ($transaction) => "{$transaction->id}-{$transaction->month}");

            if($unit_id == -2 && !empty($sub_unit_id))
            {
                $wash_salary = $this->wash_salary($excludeEmployeeIds,$startDate, $endDate,$commonLocationIds,$sub_unit_id);
            }

            // $mgmt_salaries = DB::table('pms.monthly_salary_mgmt_pl_report')
            // ->selectRaw("
            //     DATE_FORMAT(STR_TO_DATE(CONCAT(year, '-',
            //         CASE month
            //             WHEN 'Jan' THEN '01'
            //             WHEN 'Feb' THEN '02'
            //             WHEN 'Mar' THEN '03'
            //             WHEN 'Apr' THEN '04'
            //             WHEN 'May' THEN '05'
            //             WHEN 'Jun' THEN '06'
            //             WHEN 'Jul' THEN '07'
            //             WHEN 'Aug' THEN '08'
            //             WHEN 'Sep' THEN '09'
            //             WHEN 'Oct' THEN '10'
            //             WHEN 'Nov' THEN '11'
            //             WHEN 'Dec' THEN '12'
            //         END, '-01'
            //     ), '%Y-%m-%d'), '%b-%y') as month_year,
            //     IFNULL(dmd,0)+IFNULL(ceo,0) as amount,dmd,ceo
            // ")
            // ->whereRaw("
            //     STR_TO_DATE(CONCAT(year, '-',
            //         CASE month
            //             WHEN 'Jan' THEN '01'
            //             WHEN 'Feb' THEN '02'
            //             WHEN 'Mar' THEN '03'
            //             WHEN 'Apr' THEN '04'
            //             WHEN 'May' THEN '05'
            //             WHEN 'Jun' THEN '06'
            //             WHEN 'Jul' THEN '07'
            //             WHEN 'Aug' THEN '08'
            //             WHEN 'Sep' THEN '09'
            //             WHEN 'Oct' THEN '10'
            //             WHEN 'Nov' THEN '11'
            //             WHEN 'Dec' THEN '12'
            //         END, '-01'
            //     ), '%Y-%m-%d') BETWEEN ? AND ?", [$startDate, $endDate])
            // ->get()
            // ->keyBy('month_year');
            // dd($mgmt_salaries);

            $profit_loss_report_custom_data = ProfitLossReport::selectRaw("
                DATE_FORMAT(STR_TO_DATE(CONCAT(year, '-',
                    CASE month
                        WHEN 'Jan' THEN '01'
                        WHEN 'Feb' THEN '02'
                        WHEN 'Mar' THEN '03'
                        WHEN 'Apr' THEN '04'
                        WHEN 'May' THEN '05'
                        WHEN 'Jun' THEN '06'
                        WHEN 'Jul' THEN '07'
                        WHEN 'Aug' THEN '08'
                        WHEN 'Sep' THEN '09'
                        WHEN 'Oct' THEN '10'
                        WHEN 'Nov' THEN '11'
                        WHEN 'Dec' THEN '12'
                    END, '-01'
                ), '%Y-%m-%d'), '%b-%y') as month_year,
                unit_id,ledger_data
            ")
            ->whereRaw("
                STR_TO_DATE(CONCAT(year, '-',
                    CASE month
                        WHEN 'Jan' THEN '01'
                        WHEN 'Feb' THEN '02'
                        WHEN 'Mar' THEN '03'
                        WHEN 'Apr' THEN '04'
                        WHEN 'May' THEN '05'
                        WHEN 'Jun' THEN '06'
                        WHEN 'Jul' THEN '07'
                        WHEN 'Aug' THEN '08'
                        WHEN 'Sep' THEN '09'
                        WHEN 'Oct' THEN '10'
                        WHEN 'Nov' THEN '11'
                        WHEN 'Dec' THEN '12'
                    END, '-01'
                ), '%Y-%m-%d') BETWEEN ? AND ?", [$startDate, $endDate])
            ->when(!empty($unit_id) && $unit_id != -1, function ($query) use ($unit_id,$sub_unit_id) {
                if($unit_id == -2 && !empty($sub_unit_id))
                {
                    $query->where('unit_id',$sub_unit_id);
                }else{
                    $query->where('unit_id',$unit_id);
                }
            })
            ->get()
            ->keyBy('month_year');

            // $foreign_cash_payment =  DB::table('pms.entry_items as ei')
            // ->join('pms.entries as e', 'ei.entry_id', '=', 'e.id')
            // // ->leftJoin('pms.cost_centres as cc', 'ei.cost_centre_id', '=', 'cc.id')
            // ->selectRaw("
            //     ei.chart_of_account_id as id,
            //     DATE_FORMAT(e.date, '%b-%y') as month,
            //     COALESCE(ROUND(ABS(SUM(IF(ei.debit_credit = 'D', ei.amount, -ei.amount))),0), 0) as amount
            // ")
            // ->where('ei.chart_of_account_id', 307)//307 = Salary Production Staff
            // ->whereNotNull('e.foreing_employee_id')
            // ->when(!empty($unit_id) && $unit_id != -1, function ($query) use ($unit_id) {
            //     $query->where('e.unit_id', $unit_id);
            // })
            // ->whereBetween('e.date', [$startDate, $endDate])
            // ->groupByRaw("ei.chart_of_account_id, DATE_FORMAT(e.date, '%b-%y')")
            // ->get()
            // ->keyBy(fn ($transaction) => "{$transaction->id}-{$transaction->month}");

        }

        $other_charges_unit_ratio = $this->other_charge_unit_ratio($startDate,$endDate);
        
        // dd($other_charges_unit_ratio);

        $month_wise_total_expense = [];

        $expense_heads = $expense_ledgers->groupBy('expense_group_id')->map(function ($group) use ($months, $transactions,$unit_id,
        $unit_pct_ratio,$unit_mkt_pct_ratio,$foreign_employee_ids,$excludeEmployeeIds,$foreign_employee_salary,$month_year_rates,
        $common_transactions,$fcl2_transactions,$bank_charge_transaction,$hr_common_monthly_salary,$hr_mkt_monthly_salary,$marketing_salary_data_from_library,$other_charges_ledger_codes,
        $other_charge_transactions,$other_charges_unit_ratio,$sub_unit_id,$wash_salary,$foreign_cash_payment,$mgmt_salaries,
        $profit_loss_report_custom_data,$request) {
            $group_data = $group->first();
            $expense_head = [
                'id' => $group_data->expense_group_id == 0 ? 1000 : $group_data->expense_group_id,
                'code' => null,
                'name' => $group_data->expense_group,
                'serial' =>  $group_data->expense_group_id == 0 ? 1000 : ($group_data->expense_group_id == 29 ? 1001 : $group_data->serial),
                'months' => [],
                'ledgers' => [],
                'total_expense' => 0,
                'expand' => $request->show_ledger == 'true' ? true : false
            ];

            foreach ($months as $month) {
                $month_expense = 0;
                $costomData = isset($profit_loss_report_custom_data[$month['month_year']]) ? collect($profit_loss_report_custom_data[$month['month_year']]->ledger_data['expense_ledger_data'])->keyBy('id') : [];

                foreach ($group as $ledger) {
                    $gkey = "{$ledger->id}-{$month['month_year']}";
                    if(!empty($unit_id) && $unit_id != -1)
                    {
                        // dd($profit_loss_report_custom_data[$month['month_year']]->ledger_data);
                        // dd(collect($profit_loss_report_custom_data[$month['month_year']]->ledger_data['expense_ledger_data'])->keyBy('id'));

                        
                        if(empty($ledger->account_group_id))
                        {
                            
                            // $lg_exp_amount = isset($costomData[$expense_head['id']]['ledgers'][$ledger->id]) && $costomData[$expense_head['id']]['ledgers'][$ledger->id]['final_amount'] > 0 ? $costomData[$expense_head['id']]['ledgers'][$ledger->id]['final_amount'] : (($bank_charge_transaction[$gkey]->amount ?? 0)  * ($other_charges_unit_ratio[$month['month_year']]['units'][$unit_id]['pct'] ?? 0));
                            if(isset($costomData[$expense_head['id']]['ledgers'][$ledger->id]))
                            {
                               
                                if($costomData[$expense_head['id']]['ledgers'][$ledger->id]['final_amount'] > 0)
                                {
                                     $lg_exp_amount = $costomData[$expense_head['id']]['ledgers'][$ledger->id]['final_amount'];
                                }elseif ($costomData[$expense_head['id']]['ledgers'][$ledger->id]['final_amount'] == -1) {
                                     $lg_exp_amount = 0;
                                }else{
                                    
                                    $lg_exp_amount = (($bank_charge_transaction[$gkey]->amount ?? 0)  * ($unit_pct_ratio[$unit_id] ?? 0));
                                    if(!empty($sub_unit_id))
                                    {
                                        $lg_exp_amount = ($sub_unit_id == 8 ? 0.55 : 0.45) * $lg_exp_amount;
                                    }
                                }
                            }else{

                                $lg_exp_amount = (($bank_charge_transaction[$gkey]->amount ?? 0)  * ($unit_pct_ratio[$unit_id] ?? 0));
                                if(!empty($sub_unit_id))
                                {
                                    $lg_exp_amount = ($sub_unit_id == 8 ? 0.55 : 0.45) * $lg_exp_amount;
                                }
                            }
                            
                            // $lg_exp_amount = isset($costomData[$expense_head['id']]['ledgers'][$ledger->id]) && $costomData[$expense_head['id']]['ledgers'][$ledger->id]['final_amount'] > 0 ? $costomData[$expense_head['id']]['ledgers'][$ledger->id]['final_amount'] : (($bank_charge_transaction[$gkey]->amount ?? 0)  * ($unit_pct_ratio[$unit_id] ?? 0));
                            $expense_amount = $month['rate'] > 0 ? round($lg_exp_amount / $month['rate']) : 0;
                        }else{
                            $dollar_rate = $month_year_rates[date('M-Y',strtotime($month['start']))] ?? 0;
                            if(in_array($ledger->code,['501010201','501010301','5020101','5020201']))
                            {
                                $common_mkt_salary_amount = $common_salary_amount = $foreign_salary_amount = 0;
                                $ledger_amount = $transactions[$gkey]->amount ?? 0;
                                $expense_amount = 0;
                                $cew_pct = $sub_unit_id == 8 ? 0.55 : 0.45;
                                 
                                if($ledger_amount > 0 || (isset($costomData[$expense_head['id']]['ledgers'][$ledger->id]) && 
                                ($costomData[$expense_head['id']]['ledgers'][$ledger->id]['final_amount'] > 0 ||
                                 $costomData[$expense_head['id']]['ledgers'][$ledger->id]['final_amount'] == -1)))
                                {
                                    
                                    if($ledger->code == '501010201')//Wages
                                    {
                                        $group_common_wages_amount = $hr_common_monthly_salary[$month['month_year']]['ot_employee'] ?? 0;
                                        if($unit_id == -2 && !empty($sub_unit_id))
                                        {
                                            $ledger_amount = $wash_salary[$month['month_year']]['ot_employee'] ?? 0;
                                            $ledger_amount += ($group_common_wages_amount * ($unit_pct_ratio[$unit_id] ?? 0)) * $cew_pct;
                                        }else{

                                            $unit_common_wages_amount = $hr_common_monthly_salary[$month['month_year']]['unit_wise_ot_employee'][$unit_id] ?? 0;
                                            $ledger_amount -= $unit_common_wages_amount;
                                            $ledger_amount += $group_common_wages_amount * ($unit_pct_ratio[$unit_id] ?? 0);
                                        }
                                        if(isset($costomData[$expense_head['id']]['ledgers'][$ledger->id]) && ($costomData[$expense_head['id']]['ledgers'][$ledger->id]['final_amount'] > 0 ||
                                        $costomData[$expense_head['id']]['ledgers'][$ledger->id]['final_amount'] == -1))
                                        {
                                            $ledger_amount = $costomData[$expense_head['id']]['ledgers'][$ledger->id]['final_amount'] == -1 ? 0 : $costomData[$expense_head['id']]['ledgers'][$ledger->id]['final_amount'];
                                        }
                                        $expense_amount = $month['rate'] > 0 ? round($ledger_amount / $month['rate']) : 0;
                                    }
                                    if($ledger->code == '5020101')//Salary & allowances (Admin)
                                    {
                                        // dd($common_transactions['407-'.$month['month_year']]->amount ?? 0);
                                        //    dd($ledger_amount,$month['month_year'],$costomData);
                                        $group_common_amount = $hr_common_monthly_salary[$month['month_year']]['non_ot_employee'][$ledger->id] ?? 0;
                                        if($unit_id == -2 )
                                        {
                                            // $unit_common_amount = $unit_wise_common_transactions['407-'.$month['month_year']]->amount ?? 0;
                                            // $ledger_amount -= $unit_common_amount;
                                            $ledger_amount += (($group_common_amount + ($common_transactions['407-'.$month['month_year']]->amount ?? 0)) * ($unit_pct_ratio[$unit_id] ?? 0));
                                            if($sub_unit_id)
                                            {
                                                $ledger_amount = $ledger_amount * $cew_pct;
                                            }
                                        }else{
                                            $unit_common_amount = $hr_common_monthly_salary[$month['month_year']]['unit_wise_non_ot_employee'][$unit_id][$ledger->id] ?? 0;
                                            $ledger_amount -= $unit_common_amount;
                                            $ledger_amount += ($group_common_amount + ($common_transactions['407-'.$month['month_year']]->amount ?? 0)) * ($unit_pct_ratio[$unit_id] ?? 0);
                                        }
                                        if(isset($costomData[$expense_head['id']]['ledgers'][$ledger->id]) && ($costomData[$expense_head['id']]['ledgers'][$ledger->id]['final_amount'] > 0 ||
                                        $costomData[$expense_head['id']]['ledgers'][$ledger->id]['final_amount'] == -1))
                                        {
                                            $ledger_amount = $costomData[$expense_head['id']]['ledgers'][$ledger->id]['final_amount'] == -1 ? 0 : $costomData[$expense_head['id']]['ledgers'][$ledger->id]['final_amount'];
                                        }
                                        $expense_amount = $month['rate'] > 0 ? round($ledger_amount / $month['rate']) : 0;
                                    }
                                    if($ledger->code == '5020201')//Salary & allowances (S & D)
                                    {
                                        $group_common_amount = $hr_common_monthly_salary[$month['month_year']]['non_ot_employee'][$ledger->id] ?? 0;
                                        $mkt_team_group_salary = isset($marketing_salary_data_from_library[$month['month_year']]['group_total']) && $marketing_salary_data_from_library[$month['month_year']]['group_total'] > 0  ? $marketing_salary_data_from_library[$month['month_year']]['group_total'] : ($hr_mkt_monthly_salary[$month['month_year']]['group_total'] ?? 0);
                                        if($unit_id == -2)
                                        {
                                            $unit_common_amount = $hr_common_monthly_salary[$month['month_year']]['unit_wise_non_ot_employee'][$unit_id][$ledger->id] ?? 0;
                                            $mkt_team_unit_wise_salary = $marketing_salary_data_from_library[$month['month_year']]['unit_wise_total'][$unit_id] ?? ($hr_mkt_monthly_salary[$month['month_year']]['unit_wise_total'][$unit_id] ?? 0);
                                            // if($month['month_year'] == 'Oct-25'){
                                            //     dd($unit_common_amount, $mkt_team_unit_wise_salary,$mkt_team_group_salary);
                                            // }
                                            
                                            $ledger_amount -= ($unit_common_amount + $mkt_team_unit_wise_salary);
                                            // if($month['month_year'] == 'Oct-25'){
                                            //     dd($ledger_amount,($group_common_amount * ($unit_pct_ratio[$unit_id] ?? 0)),($mkt_team_group_salary * ($unit_mkt_pct_ratio[$unit_id] ?? 0)));
                                            // }
                                            $ledger_amount = $ledger_amount + ($group_common_amount * ($unit_pct_ratio[$unit_id] ?? 0));
                                            
                                            if(!empty($sub_unit_id))
                                            {
                                                $ledger_amount = $ledger_amount * $cew_pct;
                                            }
                                        }else{
                                            $unit_common_amount = $hr_common_monthly_salary[$month['month_year']]['unit_wise_non_ot_employee'][$unit_id][$ledger->id] ?? 0;
                                            $mkt_team_unit_wise_salary = $marketing_salary_data_from_library[$month['month_year']]['unit_wise_total'][$unit_id] ?? ($hr_mkt_monthly_salary[$month['month_year']]['unit_wise_total'][$unit_id] ?? 0);
                                            
                                            $ledger_amount -= ($unit_common_amount + $mkt_team_unit_wise_salary);
                                            $ledger_amount = $ledger_amount + ($group_common_amount * ($unit_pct_ratio[$unit_id] ?? 0)) + ($mkt_team_group_salary * ($unit_mkt_pct_ratio[$unit_id] ?? 0));
                                        }
                                        if(isset($costomData[$expense_head['id']]['ledgers'][$ledger->id]) && ($costomData[$expense_head['id']]['ledgers'][$ledger->id]['final_amount'] > 0 ||
                                        $costomData[$expense_head['id']]['ledgers'][$ledger->id]['final_amount'] == -1))
                                        {
                                            $ledger_amount = $costomData[$expense_head['id']]['ledgers'][$ledger->id]['final_amount'] == -1 ? 0 : $costomData[$expense_head['id']]['ledgers'][$ledger->id]['final_amount'];
                                        }
                                        $expense_amount = $month['rate'] > 0 ? round($ledger_amount / $month['rate']) : 0;
                                    }
                                    if($ledger->code == '501010301')//Salary Prod Staff
                                    {
                                        $group_common_amount = $hr_common_monthly_salary[$month['month_year']]['non_ot_employee'][$ledger->id] ?? 0;
                                        if($unit_id == -2)
                                        {
                                            // $ledger_amount = $wash_salary[$month['month_year']]['non_ot_employee'][$ledger->id] ?? 0;
                                            // if($month['month_year'] == 'Oct-25'){
                                            //     dd($ledger_amount,$group_common_amount,($unit_pct_ratio[$unit_id] ?? 0));
                                            // }
                                            $ledger_amount = $ledger_amount + ($group_common_amount * ($unit_pct_ratio[$unit_id] ?? 0));
                                            
                                            if(!empty($sub_unit_id))
                                            {
                                                $ledger_amount = $ledger_amount * $cew_pct;
                                            }
                                        }else{
                                            $unit_common_amount = $hr_common_monthly_salary[$month['month_year']]['unit_wise_non_ot_employee'][$unit_id][$ledger->id] ?? 0;
                                            $ledger_amount -= $unit_common_amount;
                                            $ledger_amount = $ledger_amount + ($group_common_amount * ($unit_pct_ratio[$unit_id] ?? 0));
                                        }
                                        if(isset($costomData[$expense_head['id']]['ledgers'][$ledger->id]) && ($costomData[$expense_head['id']]['ledgers'][$ledger->id]['final_amount'] > 0 ||
                                        $costomData[$expense_head['id']]['ledgers'][$ledger->id]['final_amount'] == -1))
                                        {
                                            $ledger_amount = $costomData[$expense_head['id']]['ledgers'][$ledger->id]['final_amount'] == -1 ? 0 : $costomData[$expense_head['id']]['ledgers'][$ledger->id]['final_amount'];
                                        }
                                        $expense_amount = $month['rate'] > 0 ? round($ledger_amount / $month['rate']) : 0;
                                    }
                                }

                            }elseif (in_array($ledger->code,$other_charges_ledger_codes) && in_array($unit_id,[1,2,3])) {
                                $ledger_expense_amount = isset($other_charge_transactions[$gkey]->amount) ? $other_charge_transactions[$gkey]->amount : 0;
                                $total_expense_amount = $ledger_expense_amount * ($other_charges_unit_ratio[$month['month_year']]['units'][$unit_id]['pct'] ?? 0);
                                // $total_expense_amount = $ledger_expense_amount * ($unit_pct_ratio[$unit_id] ?? 0);
                                $lg_exp_amount = $total_expense_amount;
                                 if(isset($costomData[$expense_head['id']]['ledgers'][$ledger->id]) && ($costomData[$expense_head['id']]['ledgers'][$ledger->id]['final_amount'] > 0 ||
                                $costomData[$expense_head['id']]['ledgers'][$ledger->id]['final_amount'] == -1))
                                {
                                    $lg_exp_amount = $costomData[$expense_head['id']]['ledgers'][$ledger->id]['final_amount'] == -1 ? 0 : $costomData[$expense_head['id']]['ledgers'][$ledger->id]['final_amount'];
                                }
                                $expense_amount = $month['rate'] > 0 ? round($lg_exp_amount / $month['rate']) : 0;
                            }else{
                                $common_expense = isset($common_transactions[$gkey]->amount) ? $common_transactions[$gkey]->amount : 0;
                                $fcl2_expense = isset($fcl2_transactions[$gkey]->amount) ? $fcl2_transactions[$gkey]->amount : 0;
                                $ledger_expense_amount = isset($transactions[$gkey]->amount) ? $transactions[$gkey]->amount : 0;

                                if($ledger->code == '501010375')
                                {
                                    $amount = 15000 * $dollar_rate;

                                    if ($unit_id == 2) {

                                        $ledger_expense_amount += $amount;
                                    } elseif ($unit_id == -2) {
                                        if(!empty($sub_unit_id))
                                        {
                                            $cew_pct = $sub_unit_id == 8 ? 0.55 : 0.45;
                                            $ledger_expense_amount -= $amount;
                                            $ledger_expense_amount = ($ledger_expense_amount * $cew_pct);
                                        }else{
                                            $ledger_expense_amount -= $amount;
                                        }

                                    }
                                }elseif ($unit_id == -2 && !empty($sub_unit_id))
                                {
                                    $ledger_expense_amount = $ledger_expense_amount * ($sub_unit_id == 8 ? 0.55 : 0.45);
                                }

                                if($unit_id == -2 && !empty($sub_unit_id))
                                {
                                    $total_expense_amount = ((($common_expense * ($unit_pct_ratio[$unit_id] ?? 0)) + ($fcl2_expense * ($unit_pct_ratio[$unit_id] ?? 0))) * ($sub_unit_id == 8 ? 0.55 : 0.45)) + $ledger_expense_amount;
                                }else{
                                    $total_expense_amount = ($common_expense * ($unit_pct_ratio[$unit_id] ?? 0)) + ($fcl2_expense * ($unit_pct_ratio[$unit_id] ?? 0)) + $ledger_expense_amount;
                                }
                                
                                $lg_exp_amount = $total_expense_amount;
                                // dd($lg_exp_amount);
                                 if(isset($costomData[$expense_head['id']]['ledgers'][$ledger->id]) && ($costomData[$expense_head['id']]['ledgers'][$ledger->id]['final_amount'] > 0 ||
                                $costomData[$expense_head['id']]['ledgers'][$ledger->id]['final_amount'] == -1))
                                {
                                    $lg_exp_amount = $costomData[$expense_head['id']]['ledgers'][$ledger->id]['final_amount'] == -1 ? 0 : $costomData[$expense_head['id']]['ledgers'][$ledger->id]['final_amount'];
                                }
                               
                                $expense_amount = $month['rate'] > 0 ? round($lg_exp_amount / $month['rate']) : 0;
                            }
                        }

                    }else{
                        if(empty($ledger->account_group_id))
                        {
                            $expense_amount = $month['rate'] > 0 ? round(($bank_charge_transaction[$gkey]->amount ?? 0) / $month['rate']) : 0;
                        }else{

                            $expense_amount = isset($transactions[$gkey]->amount) ? ($month['rate'] > 0 ? round($transactions[$gkey]->amount / $month['rate']) : 0) : 0;
                        }
                    }

                    if (!isset($expense_head['ledgers'][$ledger->id])) {
                        $expense_head['ledgers'][$ledger->id] = [
                            'id' => $ledger->id,
                            'name' => $ledger->name,
                            'code' => $ledger->code,
                            'months' => [],
                            'total_expense' => 0,
                        ];
                    }
                    $expense_head['ledgers'][$ledger->id]['months'][$month['month_year']] =
                        ($expense_head['ledgers'][$ledger->id]['months'][$month['month_year']] ?? 0) + $expense_amount;

                    $expense_head['ledgers'][$ledger->id]['total_expense'] += $expense_amount;
                    $month_expense += $expense_amount;
                }
                $expense_head['months'][$month['month_year']] = ($expense_head['months'][$month['month_year']] ?? 0) + $month_expense;
                $expense_head['total_expense'] += $month_expense;
            }

            return $expense_head;
        })->sortBy('serial')->values()->toArray();

        // Calculate month-wise total expenses
        $month_wise_total_expense = array_reduce($expense_heads, function ($totals, $head) {
            // if($head['id'] != 29){
            //     foreach ($head['months'] as $month => $amount) {
            //         $totals[$month] = ($totals[$month] ?? 0) + $amount;
            //     }
            // }
            // return $totals;
            if ($head['id'] == 29) return $totals;

            foreach ($head['months'] as $month => $amount) {
                $totals[$month] = ($totals[$month] ?? 0) + $amount;
            }

            return $totals;
        }, []);

        $revenue_ledgers = DB::table('pms.chart_of_accounts')
        ->selectRaw("id,name,code")
        ->whereIn('code',$revenue_coa_code)
        ->get()
        ->keyBy('code');
        $cost_ledgers = DB::table('pms.chart_of_accounts')
        ->selectRaw("id,name,code")
        ->whereIn('code',$cost_coa_code)
        ->get()
        ->keyBy('code');

        $revenue_cost_ledgers = collect($revenue_ledgers)->merge($cost_ledgers)->keyBy('code');

        $revenue_transactions = DB::table('pms.entry_items as ei')
            ->join('pms.entries as e', 'ei.entry_id', '=', 'e.id')
            // ->leftJoin('pms.cost_centres as cc', 'ei.cost_centre_id', '=', 'cc.id')
            ->selectRaw("
                ei.chart_of_account_id as id,
                DATE_FORMAT(e.date, '%b-%y') as month,
                COALESCE(ROUND(SUM(IF(ei.debit_credit = 'C', ei.amount, -ei.amount)), 0), 0) as amount
            ")
            ->whereIn('ei.chart_of_account_id', $revenue_ledgers->pluck('id')->toArray())
            ->whereBetween('e.date', [$startDate, $endDate])
            ->when(!empty($unit_id) && !in_array($unit_id,[-1,-2]), function ($query) use ($unit_id) {
                $query->where('e.unit_id', $unit_id);
            })
            ->when(!empty($unit_id) && $unit_id == -2, function ($query) use ($sub_unit_id,$wash_unit_ids){
                if(!empty($sub_unit_id))
                {
                    $query->where('e.unit_id', $sub_unit_id);
                }else{
                    $query->whereIn('e.unit_id', $wash_unit_ids);
                }
            })
            ->groupByRaw("ei.chart_of_account_id, DATE_FORMAT(e.date, '%b-%y')")
            ->get()
            ->keyBy(fn ($transaction) => "{$transaction->id}-{$transaction->month}");

        $cost_transactions = DB::table('pms.entry_items as ei')
            ->join('pms.entries as e', 'ei.entry_id', '=', 'e.id')
            // ->leftJoin('pms.cost_centres as cc', 'ei.cost_centre_id', '=', 'cc.id')
            ->selectRaw("
                ei.chart_of_account_id as id,
                DATE_FORMAT(e.date, '%b-%y') as month,
                COALESCE(ROUND(SUM(IF(ei.debit_credit = 'D', ei.amount, -ei.amount)), 0), 0) as amount
            ")
            ->whereIn('ei.chart_of_account_id', $cost_ledgers->pluck('id')->toArray())
            ->whereBetween('e.date', [$startDate, $endDate])
            ->when(!empty($unit_id) && !in_array($unit_id,[-1,-2]), function ($query) use ($unit_id) {
                $query->where('e.unit_id', $unit_id);
            })
            ->when(!empty($unit_id) && $unit_id == -2, function ($query) use ($sub_unit_id,$wash_unit_ids){
                if(!empty($sub_unit_id))
                {
                    $query->where('e.unit_id', $sub_unit_id);
                }else{
                    $query->whereIn('e.unit_id', $wash_unit_ids);
                }
            })
            ->groupByRaw("ei.chart_of_account_id, DATE_FORMAT(e.date, '%b-%y')")
            ->get()
            ->keyBy(fn ($transaction) => "{$transaction->id}-{$transaction->month}");

        $revenue_cost_transactions = collect($revenue_transactions)->merge($cost_transactions);

        $data['shipment_ledger_data'] = [
            'name' => 'Shipment Value',
            'total_amount' => 0,
            'ledgers' => [],
            'months' => []
        ];
        $data['cost_ledger_data'] = [
            'name' => 'Cost Of Material',
            'total_amount' => 0,
            'ledgers' => [],
            'months' => []
        ];
        $month_wise_total_earning = [];
        $month_wise_total_profit_loss = [];
        
        $data['discount_transaction'] = DB::table('pms.entry_items as ei')
            ->join('pms.entries as e', 'ei.entry_id', '=', 'e.id')
            ->selectRaw("
                ei.chart_of_account_id as id,
                DATE_FORMAT(e.date, '%b-%y') as month,
                COALESCE(ROUND(SUM(IF(ei.debit_credit = 'D', ei.amount, -ei.amount)), 0), 0) as amount
            ")
            ->where('ei.chart_of_account_id', 1120)
            ->whereBetween('e.date', [$startDate, $endDate])
            ->when(!empty($unit_id) && !in_array($unit_id,[-1,-2]), function ($query) use ($unit_id) {
                $query->where('e.unit_id', $unit_id);
            })
            ->when(!empty($unit_id) && $unit_id == -2, function ($query) use ($sub_unit_id,$wash_unit_ids){
                if(!empty($sub_unit_id))
                {
                    $query->where('e.unit_id', $sub_unit_id);
                }else{
                    $query->whereIn('e.unit_id', $wash_unit_ids);
                }
            })
            ->groupByRaw("DATE_FORMAT(e.date, '%b-%y')")
            ->get()
            ->keyBy(fn ($transaction) => "{$transaction->month}");

            // ->map(function($q,$month) use ($month_year_rates,$request,$profit_loss_report_custom_data){
                
            //     $month_key = date('M-Y', strtotime('01-' . $month));
            //     $dollar_rate = $request->currency == 'BDT' ? 1 : ($month_year_rates[$month_key] ?? 0);
            //     if($custom_discount_ledger_data && ($custom_discount_ledger_data['final_amount'] > 0 || $custom_discount_ledger_data['final_amount'] < 0))
            //     {
            //         if($custom_discount_ledger_data['final_amount'] > 0)
            //         {
            //             $q->amount = $request->currency == 'BDT' ? round($custom_discount_ledger_data['final_amount'] * $dollar_rate) : ($dollar_rate > 0 ? round($custom_discount_ledger_data['final_amount'] / $dollar_rate) : 0);
            //         }else{
            //             $q->amount = 0;
            //         }
            //     }else{
            //         $q->amount = $request->currency == 'BDT' ? round($q->amount * $dollar_rate) : ($dollar_rate > 0 ? round($q->amount / $dollar_rate) : 0);
            //     }
            //     return $q;
            // });
            // dd($data['discount_transaction']);
       
        foreach ($months as $month) {
            $custom_shipment_ledger_data = isset($profit_loss_report_custom_data[$month['month_year']]) ?  $profit_loss_report_custom_data[$month['month_year']]->ledger_data['shipment_ledger_data']['ledgers'] : [];
            $custom_cost_ledger_data = isset($profit_loss_report_custom_data[$month['month_year']]) ?  $profit_loss_report_custom_data[$month['month_year']]->ledger_data['cost_ledger_data']['ledgers'] : [];
            $custom_discount_ledger_data = isset($profit_loss_report_custom_data[$month['month_year']]) ?  (isset($profit_loss_report_custom_data[$month['month_year']]->ledger_data['discount_ledger_data']) ? $profit_loss_report_custom_data[$month['month_year']]->ledger_data['discount_ledger_data'] : null) : null;
            $dollar_rate = $request->currency == 'BDT' ? ($month_year_rates[date('M-Y',strtotime($month['start']))] ?? 0) : 1;
     
            if(!isset($data['discount_transaction'][$month['month_year']]))
            {
                $data['discount_transaction'][$month['month_year']] = (Object)[
                    'month' => $month['month_year'],
                    'amount' => 0
                ];
            }
            if($custom_discount_ledger_data && ($custom_discount_ledger_data['final_amount'] > 0 || $custom_discount_ledger_data['final_amount'] < 0))
            {
                if($custom_discount_ledger_data['final_amount'] > 0)
                {
                    $data['discount_transaction'][$month['month_year']]->amount = $request->currency == 'BDT' ? round($custom_discount_ledger_data['final_amount'] * 1) : (($month_year_rates[date('M-Y',strtotime($month['start']))] ?? 0) > 0 ? round($custom_discount_ledger_data['final_amount'] / ($month_year_rates[date('M-Y',strtotime($month['start']))] ?? 0)) : 0);
                }else{
                    $data['discount_transaction'][$month['month_year']]->amount = 0;
                }
            }else{
                
                $data['discount_transaction'][$month['month_year']]->amount = $request->currency == 'BDT' ? 
                round($data['discount_transaction'][$month['month_year']]->amount * 1) : 
                ($dollar_rate > 0 && ($month_year_rates[date('M-Y',strtotime($month['start']))] ?? 0) > 0 ? round($data['discount_transaction'][$month['month_year']]->amount / ($month_year_rates[date('M-Y',strtotime($month['start']))] ?? 0)) : 0);
            }
            
            foreach ($revenue_cost_ledgers as $ledger) {
                if(in_array($ledger->code,$revenue_coa_code))
                {
                    $type = 'shipment_ledger_data';
                    $customData = $custom_shipment_ledger_data;
                }else{
                    $type = 'cost_ledger_data';
                    $customData = $custom_cost_ledger_data;
                }
                // $type = in_array($ledger->code,$revenue_coa_code) ? 'shipment_ledger_data' : 'cost_ledger_data';

                if(!isset($data[$type]['ledgers'][$ledger->id]))
                {
                    $data[$type]['ledgers'][$ledger->id] = [
                        'id' => $ledger->id,
                        'name' => $ledger->name,
                        'code' => $ledger->code,
                        'months' => [],
                        'total_amount' => 0,
                    ];
                }
                if(in_array($ledger->code,['40105','40111']))
                {
                    if($unit_id == -2)
                    {
                        if(isset($wash_revenue[$ledger->code][$month['month_year']]))
                        {
                            $amount = $sub_unit_id ? $wash_revenue[$ledger->code][$month['month_year']][$sub_unit_id] : collect($wash_revenue[$ledger->code][$month['month_year']])->sum();
                            $amount = round($amount * $dollar_rate);
                        }else{
                            $amount = $revenue_cost_transactions[$ledger->id.'-'.$month['month_year']]->amount ?? 0;
                            $amount = $month['rate'] > 0 ? round($amount/$month['rate']) : 0;
                        }

                    }elseif ($unit_id == -1) {
                        if(isset($wash_revenue[$ledger->code][$month['month_year']]))
                        {
                            $amount = collect($wash_revenue[$ledger->code][$month['month_year']])->sum();
                            $amount = round($amount * $dollar_rate);
                        }else{
                            $amount = $revenue_cost_transactions[$ledger->id.'-'.$month['month_year']]->amount ?? 0;
                            $amount = $month['rate'] > 0 ? round($amount/$month['rate']) : 0;
                        }


                    }else{
                        $amount = $revenue_cost_transactions[$ledger->id.'-'.$month['month_year']]->amount ?? 0;
                        $lg_final_amount = $amount;
                        if(isset($customData[$ledger->id]) && ($customData[$ledger->id]['final_amount'] > 0 || $customData[$ledger->id]['final_amount'] == -1))
                        {
                            $lg_final_amount = $customData[$ledger->id]['final_amount'] == -1 ? 0 : $customData[$ledger->id]['final_amount'];
                        }
                        $amount = $month['rate'] > 0 ? round($lg_final_amount/$month['rate']) : 0;
                    }


                }elseif($ledger->code == '40113')
                {
                    if( $unit_id == - 1)
                    {
                        $lg_final_amount = $other_charges_unit_ratio[$month['month_year']]['total_value'] ?? 0;
                        $amount = round($lg_final_amount * $dollar_rate);
                    }else{
                        if($unit_id != -2)
                        {
                            if(isset($customData[$ledger->id]) && ($customData[$ledger->id]['final_amount'] > 0 || $customData[$ledger->id]['final_amount'] == -1))
                            {
                                $lg_final_amount = $customData[$ledger->id]['final_amount'] == -1 ? 0 : $customData[$ledger->id]['final_amount'];
                                $amount = $lg_final_amount;
                                $amount = $month['rate'] > 0 ? round($amount/$month['rate']) : 0;
                            }else{
                                $lg_final_amount = $other_charges_unit_ratio[$month['month_year']]['units'][$unit_id]['total_value'] ?? 0;
                                $amount = round($lg_final_amount * $dollar_rate);
                            }

                        }else{
                            if(!empty($sub_unit_id))
                            {
                                if(isset($customData[$ledger->id]) && ($customData[$ledger->id]['final_amount'] > 0 || $customData[$ledger->id]['final_amount'] == -1))
                                {
                                    $lg_final_amount = $customData[$ledger->id]['final_amount'] == -1 ? 0 : $customData[$ledger->id]['final_amount'];
                                    $amount = $lg_final_amount;
                                    $amount = $month['rate'] > 0 ? round($amount/$month['rate']) : 0;
                                }else{
                                    $lg_final_amount = $other_charges_unit_ratio[$month['month_year']]['units'][$unit_id]['total_value'] ?? 0;
                                    $amount = round($lg_final_amount * $dollar_rate);
                                }
                            }else{
                                $lg_final_amount = $other_charges_unit_ratio[$month['month_year']]['units'][$unit_id]['total_value'] ?? 0;
                                $amount = round($lg_final_amount * $dollar_rate);
                            }
                        }
                    }


                }else{
                    $amount = $revenue_cost_transactions[$ledger->id.'-'.$month['month_year']]->amount ?? 0;

                    if($ledger->code == '40103' && $unit_id == -2)
                    {
                        $amount = $amount * 0.98;//40103=Deemed Export  For Cutting Edge Wash show 98%
                    }else{
                        if($unit_id != -1)
                        {
                             if(isset($customData[$ledger->id]) && ($customData[$ledger->id]['final_amount'] > 0 || $customData[$ledger->id]['final_amount'] == -1))
                            {
                                $amount = $customData[$ledger->id]['final_amount'] == -1 ? 0 : $customData[$ledger->id]['final_amount'];
                            }
                           
                        }
                    }
                    $amount = $month['rate'] > 0 ? round($amount/$month['rate']) : 0;
                }

                $data[$type]['ledgers'][$ledger->id]['months'][$month['month_year']] = isset($data[$type]['ledgers'][$ledger->id]['months'][$month['month_year']]) ?
                ($data[$type]['ledgers'][$ledger->id]['months'][$month['month_year']] +  $amount) :  $amount;

                $data[$type]['months'][$month['month_year']] = isset($data[$type]['months'][$month['month_year']])
                ? $data[$type]['months'][$month['month_year']] + $amount
                : (int) $amount;
                $data[$type]['ledgers'][$ledger->id]['total_amount']  += $amount;
                $data[$type]['total_amount'] += $amount;
            }
            $month_wise_total_earning[$month['month_year']] = ($data['shipment_ledger_data']['months'][$month['month_year']] ?? 0) - (($data['cost_ledger_data']['months'][$month['month_year']] ?? 0) + ($data['discount_transaction'][$month['month_year']]->amount ?? 0));
            $month_wise_total_profit_loss[$month['month_year']] = $month_wise_total_earning[$month['month_year']] - $month_wise_total_expense[$month['month_year']];
        }
        
        $data['discount_transaction_total_amount'] = collect($data['discount_transaction'])->values()->sum('amount');
        $data['months']                 = $months;
        $data['expense_data']           = $month_wise_total_expense;
        $data['earning_data']           = $month_wise_total_earning;
        $data['profit_loss_data']       = $month_wise_total_profit_loss;
        if(isset($request->performancce_report))
        {
            $data['other_charges_unit_ratio'] = $other_charges_unit_ratio;
            return $data;
        }
        $data['expense_ledger_data']    = $expense_heads;
        $data['unit_id']                = $unit_id;
        $data['sub_unit_id']            = $sub_unit_id;
        $data['month']                  = date('M-Y',strtotime($endDate));
        $data['generated_at']           = date('d F, Y h:i: A');
        $data['generated_by']           = auth()->user()->name;
        $data['currency']           = $request->currency;
        if(isset($request->pdf) && $request->pdf == 'download')
        {
            $filename = 'Actual-Profit-And-Loss-Details-Report-' . date('Y-m-d') . '.pdf';
            $data['unit'] = Unit::find(!in_array($unit_id,[-1,-2]) ? $unit_id : ($unit_id == -2 ? 8 : 1));
            $pdf = PDF::loadView('accounting.backend.pages.reports.monthly-budget.pdf', compact('data'));
            return $pdf->download($filename);
        }
        // if(!MonthlyLockedReport::where('report_key',$report_key)->exists())
        // {
        //     MonthlyLockedReport::create([
        //         'report_key' => $report_key, 
        //         'currency' => $data['currency'] ,
        //         'month_year' => $data['month'], 
        //         'report_data' => $data, 
        //         'created_by'  => auth()->user()->id, 
        //     ]);
        // }
        return response()->json($data);
    }

    private function other_charge_unit_ratio($startDate,$endDate)
    {
        $other_charges_unit_ratio = collect([]);
        if($startDate < '2026-01-01' || $endDate < '2026-01-01')
        {
            $other_charges_unit_ratio = DB::table('mbmcomm.export_child_po_info as a')
            ->leftJoin('mr_order_entry as o', 'a.mr_order_entry_order_id', '=', 'o.order_id')
            ->leftJoin('hr_unit as u','a.production_unit_id','=','u.hr_unit_id')
            ->join('mbmcomm.export_master as e', 'a.export_master_id', '=', 'e.id')
            ->whereNull('a.hub_export_master_id')
            ->whereRaw("COALESCE(e.ex_factory_date,e.hub_ex_factory_date) BETWEEN ? AND ?", [$startDate, $endDate])
            ->selectRaw("DATE_FORMAT(COALESCE(e.ex_factory_date,e.hub_ex_factory_date), '%b-%y') as month_year,a.production_unit_id as unit_id,a.value as ship_value,
            e.inspection_charge,e.pli_discount,e.spl_discount,e.transport_charge,e.total_discount_amount,e.buyer_id,a.inv_qty as ship_qty,e.invoice_value")
            ->get()
            ->map(function($q){
                if($q->buyer_id == 51)
                {
                    $q->after_discount_ship_value = number_format($q->ship_value - ($q->inspection_charge/100 * $q->ship_value),2,'.','');
                }elseif ($q->buyer_id == 44) {
                    $q->after_discount_ship_value = number_format($q->ship_value - ((($q->pli_discount ?? 0)+($q->spl_discount ?? 0))/100 * $q->ship_value) + ($q->ship_qty*($q->transport_charge??0)),2,'.','');
                }elseif ($q->buyer_id == 167) {
                    // dd($q->total_discount_amount/$q->invoice_value);
                    $q->after_discount_ship_value = number_format($q->ship_value - ($q->ship_value * (($q->total_discount_amount??0)/$q->invoice_value)),2,'.','');
                }elseif ($q->buyer_id == 171) {
                    $q->after_discount_ship_value = number_format($q->ship_value - (($q->ship_value*0.05)+($q->ship_value*0.011)),2,'.','');
                }else{
                    $q->after_discount_ship_value = $q->ship_value;
                }
                return $q;
            })
            ->groupBy('month_year')->map(function($m,$key){
                if($key == 'Jan-25')
                {
                    return [
                        'total_value' => 10350666,
                        'units' => [
                            1 => [
                                'total_value' => 3042260,
                                'pct' => 0.2939192511863488
                            ],
                            2 => [
                                'total_value' => 6332350,
                                'pct' => 0.6117818892040377
                            ],
                            3 => [
                                'total_value' => 976056,
                                'pct' => 0.0942988596096135
                            ],
                        ]
                    ];
                }else{
                    $total_value = $m->sum('after_discount_ship_value');
                    return [
                        'total_value' => $total_value,
                        'units' => $m->sortBy('unit_id')->groupBy('unit_id')->map(function($u) use ($total_value){
                            $unit_qty = $u->sum('ship_qty');
                            $unit_value = $u->sum('after_discount_ship_value');
                            return [
                                'total_qty' => $unit_qty,
                                'total_value' => $unit_value,
                                'pct' => $unit_value/$total_value
                            ];
                        })->all()
                    ];
                }
            })->all();

            $targetStart = '2025-04-06';
            $targetEnd   = '2025-04-30';

            if ($targetStart >= $startDate && $targetEnd <= $endDate) {
                $april_month_charges_unit_ratio = DB::table('mbmcomm.export_child_po_info as a')
                    ->leftJoin('mr_order_entry as o', 'a.mr_order_entry_order_id', '=', 'o.order_id')
                    ->leftJoin('hr_unit as u','a.production_unit_id','=','u.hr_unit_id')
                    ->join('mbmcomm.export_master as e', 'a.export_master_id', '=', 'e.id')
                    ->whereNull('a.hub_export_master_id')
                    ->whereRaw("COALESCE(e.ex_factory_date,e.hub_ex_factory_date) BETWEEN ? AND ?", [$targetStart, $targetEnd])
                    ->selectRaw("DATE_FORMAT(COALESCE(e.ex_factory_date,e.hub_ex_factory_date), '%b-%y') as month_year,a.production_unit_id as unit_id,SUM(a.value) as ship_value,
                    e.inspection_charge,e.pli_discount,e.spl_discount,e.transport_charge,e.total_discount_amount,e.buyer_id,a.inv_qty as ship_qty,e.invoice_value")
                    ->groupByRaw("a.production_unit_id,DATE_FORMAT(COALESCE(e.ex_factory_date,e.hub_ex_factory_date), '%b-%y')")
                    ->get()
                    ->map(function($q){
                        if($q->buyer_id == 51)
                        {
                            $q->after_discount_ship_value = number_format($q->ship_value - ($q->inspection_charge/100 * $q->ship_value),2,'.','');
                        }elseif ($q->buyer_id == 44) {
                            $q->after_discount_ship_value = number_format($q->ship_value - ((($q->pli_discount ?? 0)+($q->spl_discount ?? 0))/100 * $q->ship_value) + ($q->ship_qty*($q->transport_charge??0)),2,'.','');
                        }elseif ($q->buyer_id == 167) {
                            // dd($q->total_discount_amount/$q->invoice_value);
                            $q->after_discount_ship_value = number_format($q->ship_value - ($q->ship_value * (($q->total_discount_amount??0)/$q->invoice_value)),2,'.','');
                        }elseif ($q->buyer_id == 171) {
                            $q->after_discount_ship_value = number_format($q->ship_value - (($q->ship_value*0.05)+($q->ship_value*0.011)),2,'.','');
                        }else{
                            $q->after_discount_ship_value = $q->ship_value;
                        }
                        return $q;
                    })
                    ->groupBy('month_year')->map(function($m,$key){
                        $total_value = $m->sum('after_discount_ship_value');
                        return [
                            'total_value' => $total_value,
                            'units' => $m->sortBy('unit_id')->groupBy('unit_id')->map(function($u) use ($total_value){
                                $unit_qty = $u->sum('ship_qty');
                                $unit_value = $u->sum('after_discount_ship_value');
                                return [
                                    'total_qty' => $unit_qty,
                                    'total_value' => $unit_value,
                                    'pct' => $unit_value/$total_value
                                ];
                            })->all()
                        ];
                    })->all();
                    $replace_month = array_key_first($april_month_charges_unit_ratio);
                    $other_charges_unit_ratio[$replace_month] = $april_month_charges_unit_ratio[$replace_month];
            }
        }else{
            $removeInvoices = [
                'AQL-436-250127',
                'AQL-436-250128',
                'AQL-442-250119',
                'CEIL-562-253951',
                'CEIL-562-254008',
                'CEIL-564-253770',
                'CEIL-568-254000',
                'CEIL-568-254012',
                'CEIL-570-253783',
                'CEIL-571-253971',
                'CEIL-571-253975',
                'CEIL-571-253989',
                'CEIL-571-253990',
                'CEIL-571-253991',
                'CEIL-571-253992',
                'CEIL-571-253993',
                'CEIL-571-253994',
                'CEIL-571-254002',
                'CEIL-571-254003',
                'CEIL-571-254007',
                'CEIL-571-254050',
                'CEIL-571-254051',
                'CEIL-575-253981',
                'CEIL-575-253982',
                'MBM-1011-251892',
                'MBM-1012-251869',
                'MBM-1013-251812',
                'MBM-1013-251891',
                'AQL-429-250131',
                'AQL-445-250115',
                'AQL-445-250132',
                'CEIL-570-253967',
                'CEIL-570-253969',
                'CEIL-571-253973',
                'CEIL-571-253976',
                'CEIL-577-253968',
                'CEIL-577-253970',
                'MBM-1004-251889',
                'MBM-1004-251893',
                'MBM-1004-251908',
                'MBM-1004-251911',
                'MBM-1004-251912',
                'CEIL-570-253962',
                'CEIL-573-253934',
                'CEIL-573-253995',
                'CEIL-573-253996',
                'CEIL-573-253997',
                'CEIL-573-253998',
                'CEIL-573-253999',
                'MBM-1014-251887',
                'AQL-445-250133',
                'CEIL-568-253978',
                'CEIL-571-253974',
                'CEIL-575-254010',
                'CEIL-575-254011',
                'MBM-1013-251913',
                'CEIL-562-253980',
                'CEIL-562-254016',
                'CEIL-562-254018',
                'CEIL-562-254054',
                'CEIL-568-253886',
                'CEIL-571-254048',
                'CEIL-571-254049',
                'MBM-1011-251927',
                'MBM-1012-251928',
                'MBM-1013-251914',
                'MBM-1013-251918',
                'MBM-1013-251929',
                'MBM-1013-251931',
                'MBM-1013-260001',
                'CEIL-575-254009',
                'MBM-1004-251906',
                'MBM-1004-251907',
                'CEIL-564-254026',
                'CEIL-564-254027',
                'CEIL-566-254028',
                'CEIL-566-254042',
                'CEIL-567-254024',
                'CEIL-575-254039',
                'MBM-1013-251878',
                'MBM-1013-251923',
                'MBM-1013-251924',
                'MBM-1013-251932',
                'CEIL-564-253961',
                'CEIL-566-254022',
                'CEIL-570-253965',
                'CEIL-575-254040',
                'CEIL-575-254053',
                'CEIL-575-260007',
                'MBM-1011-251919',
                'MBM-1011-251922',
                'MBM-1012-251925',
                'MBM-1012-251934',
                'MBM-1013-251877',
                'MBM-1013-251879',
                'MBM-1013-251917',
                'MBM-1013-251926',
                'MBM-1013-251930',
                'MBM-1013-251933',
                'MBM-1011-251888',
                'MBM-1014-251852',
                'MBM-1014-251853',
                'MBM-1014-251854',
                'MBM-1014-251855',
                'MBM-1014-251856',
                'MBM-1014-251882',
                'MBM-1014-251883',
                'MBM-1014-251884',
                'MBM-1014-251885',
                'MBM-1014-251886',
                'CEIL-570-254023',
                'CEIL-571-260273',
                'CEIL-571-260274',
                'CEIL-571-260275'
            ];


            $other_charges_unit_ratio = DB::table('mbmcomm.export_child_po_info as a')
            ->join('mr_order_entry as o', 'a.mr_order_entry_order_id', '=', 'o.order_id')
            ->join('mbmcomm.export_master as e', 'a.export_master_id', '=', 'e.id')
            ->join('cm_file as cf', 'e.file_id', '=', 'cf.id')
            ->join('mr_purchase_order as po', 'a.mr_purchase_order_id', '=', 'po.po_id')
            ->where('e.is_hub','<>',1)
            ->whereNotIn('e.invoice_no',$removeInvoices)
            // ->whereIn('e.invoice_no',$aql_inv)
            ->whereBetween("e.finance_vessel_sail", [$startDate, $endDate])
            ->selectRaw("DATE_FORMAT(e.finance_vessel_sail, '%b-%y') as month_year,
            o.prod_unit as unit_id,o.os_status,o.order_id,
            a.value as ship_value,po.po_no,po.po_id,
            e.file_id,cf.hr_unit as contract_unit_id,e.invoice_no,
            e.inspection_charge,e.pli_discount,e.spl_discount,e.transport_charge,e.total_discount_amount,e.buyer_id,a.inv_qty as ship_qty,e.invoice_value")
            ->get();
            $osOrdIds = collect($other_charges_unit_ratio)->where('os_status', 1)->pluck('order_id')->unique();
            $gslUnit = [];
            if(count($osOrdIds) > 0) {
                $gslUnit = DB::table('mbm_os.os_orders as oo')
                ->select(
                    'oo.mr_order_id',
                    DB::raw("
                        GROUP_CONCAT(
                            DISTINCT TRIM(ou.shortcode)
                            ORDER BY TRIM(ou.shortcode)
                            SEPARATOR ', '
                        ) as unit
                    ")
                )
                ->leftJoin('mbm_os.os_units as ou', 'oo.os_unit_id', '=', 'ou.id')
                ->whereIn('oo.mr_order_id', $osOrdIds)
                ->groupBy('oo.mr_order_id')
                ->pluck('unit', 'mr_order_id');
            }
            $units = [1=>'MBM',2 =>'CEIL',3=>'AQL', 16=>'GSL'];
            $units_by_name = ['MBM'=>1,'CEIL'=>2,'AQL'=>3, 'GSL'=>16];
            $other_charges_unit_ratio = $other_charges_unit_ratio->map(function($q) use ($units,$units_by_name,$gslUnit){
                if($q->unit_id == 16 && $q->os_status > 0) {
                     $osUnit = $gslUnit[$q->order_id]??null;
                  
                    if($osUnit)
                    {
                        if(in_array($osUnit, ['MBM', 'CEIL', 'AQL'])) {
                            $q->unit_id = $units_by_name[$osUnit] ?? null;

                        }else{
                            $q->unit_id = $q->contract_unit_id;
                        }
                    }
                    
                }elseif ($q->unit_id == 16) {
                    $q->unit_id = $q->contract_unit_id;
                }

                if($q->buyer_id == 51)
                {
                    $q->after_discount_ship_value = number_format($q->ship_value - ($q->inspection_charge/100 * $q->ship_value),2,'.','');
                }elseif ($q->buyer_id == 44) {
                    $q->after_discount_ship_value = number_format($q->ship_value - ((($q->pli_discount ?? 0)+($q->spl_discount ?? 0))/100 * $q->ship_value) + ($q->ship_qty*($q->transport_charge??0)),2,'.','');
                }elseif ($q->buyer_id == 167) {
                    $q->after_discount_ship_value = number_format($q->ship_value - ($q->ship_value * (($q->total_discount_amount??0)/$q->invoice_value)),2,'.','');
                }elseif ($q->buyer_id == 171) {
                    $q->after_discount_ship_value = number_format($q->ship_value - (($q->ship_value*0.05)+($q->ship_value*0.011)),2,'.','');
                }else{
                    $q->after_discount_ship_value = $q->ship_value;
                }
                return $q;
            })->groupBy('month_year')->map(function($m,$key){
                if($key == 'Jan-25')
                {
                    return [
                        'total_value' => 10350666,
                        'units' => [
                            1 => [
                                'total_value' => 3042260,
                                'pct' => 0.2939192511863488
                            ],
                            2 => [
                                'total_value' => 6332350,
                                'pct' => 0.6117818892040377
                            ],
                            3 => [
                                'total_value' => 976056,
                                'pct' => 0.0942988596096135
                            ],
                        ]
                    ];
                }else{
                    $total_value = $m->sum('after_discount_ship_value');
                    return [
                        'total_value' => $total_value,
                        'units' => $m->sortBy('unit_id')->groupBy('unit_id')->map(function($u) use ($total_value){
                            $unit_qty = $u->sum('ship_qty');
                            $unit_value = $u->sum('after_discount_ship_value');
                            return [
                                'total_qty' => $unit_qty,
                                'total_value' => $unit_value,
                                'pct' => $unit_value/$total_value
                            ];
                        })->all()
                    ];
                }
            })->all();
        }

        return $other_charges_unit_ratio;
    }

    // private function getRelatedGroups($id, $allGroups)
    // {
    //     $allGroups = $allGroups->toArray();
    //     $relatedIds = [];
    //     function findParents($id, &$relatedIds, $allGroups)
    //     {
    //         foreach ($allGroups as $group) {
    //             if ($group->id == $id && $group->parent_id) {
    //                 $relatedIds[] = $group->parent_id;
    //                 findParents($group->parent_id, $relatedIds, $allGroups);
    //             }
    //         }
    //     }

    //     function findChildren($id, &$relatedIds, $allGroups)
    //     {
    //         foreach ($allGroups as $group) {
    //             if ($group->parent_id == $id) {
    //                 $relatedIds[] = $group->id;
    //                 findChildren($group->id, $relatedIds, $allGroups);
    //             }
    //         }
    //     }

    //     $relatedIds[] = $id;
    //     findParents($id, $relatedIds, $allGroups);
    //     findChildren($id, $relatedIds, $allGroups);
    //     return array_unique($relatedIds);
    // }

    private function getRelatedGroups($id, $allGroups)
    {
        // accept Collection or array
        $groups = $allGroups instanceof \Illuminate\Support\Collection
            ? $allGroups->toArray()
            : (is_array($allGroups) ? $allGroups : (array)$allGroups);

        $relatedIds = [];
        $relatedIds[] = $id;

        // collect parents
        $this->collectParents($id, $groups, $relatedIds);

        // collect children
        $this->collectChildren($id, $groups, $relatedIds);

        return array_values(array_unique($relatedIds));
    }


    private function collectParents($id, array $groups, array &$relatedIds): void
    {
        foreach ($groups as $group) {
            // $group might be stdClass or array
            $gid = is_object($group) ? ($group->id ?? null) : ($group['id'] ?? null);
            $parent = is_object($group) ? ($group->parent_id ?? null) : ($group['parent_id'] ?? null);

            if ($gid == $id && $parent) {
                // avoid infinite loop if already added
                if (!in_array($parent, $relatedIds, true)) {
                    $relatedIds[] = $parent;
                    $this->collectParents($parent, $groups, $relatedIds);
                }
            }
        }
    }


    private function collectChildren($id, array $groups, array &$relatedIds): void
    {
        foreach ($groups as $group) {
            $gid = is_object($group) ? ($group->id ?? null) : ($group['id'] ?? null);
            $parent = is_object($group) ? ($group->parent_id ?? null) : ($group['parent_id'] ?? null);

            if ($parent == $id) {
                if (!in_array($gid, $relatedIds, true)) {
                    $relatedIds[] = $gid;
                    $this->collectChildren($gid, $groups, $relatedIds);
                }
            }
        }
    }

    private function wash_salary($excludeEmployeeIds,$startDate, $endDate,$locationIds,$sub_unit_id)
    {
        $specificAsIds = ['18C000040A','12F500059O','07H000148A','14K000168A','19A000239A',
        '12J020012C','19J000390A','15H000395A','10M000397A','10L000398A','22J025027D','23K000841A','23K503169O','24A075309L','24G090107M','24H010154B'];
        $temp_salary =  DB::table("hr_salary_temp as s")
        ->join('hr_subsection as hss', 's.sub_section_id', 'hss.hr_subsec_id')
        ->join('hr_section as hs', 'hss.hr_subsec_section_id', 'hs.hr_section_id')
        ->join('hr_department as hd', 'hss.hr_subsec_department_id', 'hd.hr_department_id')
        ->join('hr_as_basic_info as hb', 's.as_id', 'hb.associate_id')
        ->join('hr_unit as u', 's.unit_id', 'u.hr_unit_id')
        ->join('pms.chart_of_accounts as c', 'hd.coa_id', 'c.id')
        ->where('s.emp_status', '<>', 5)
        ->whereBetween(
            DB::raw("STR_TO_DATE(CONCAT(s.year, '-', s.month, '-01'), '%Y-%m-%d')"),
            [$startDate, $endDate]
        )
        ->whereNotIn('s.location_id', $locationIds)
        ->whereIn('s.unit_id',[8,17])
        ->whereNotIn('s.as_id', array_merge(config('base.ignore_salary'),$specificAsIds,$excludeEmployeeIds))
        ->selectRaw("
            s.unit_id,u.hr_unit_short_name,hb.as_name,s.salary_payable,s.total_payable,hd.hr_department_id,s.ot_status,s.as_id,
            hd.coa_id,CONCAT(c.name,' (',c.code,')') as coa,hd.hr_department_name,hs.hr_section_name,".($sub_unit_id == 17 ? '1-IFNULL(hs.cew1_salary_ratio,1) as ratio' : 'COALESCE(hs.cew1_salary_ratio,1) as ratio' ).",
            ".($sub_unit_id == 17 ? '((1-IFNULL(hs.cew1_salary_ratio,1)) * s.salary_payable) as new_salary_payable' : 'COALESCE(hs.cew1_salary_ratio,1) * s.salary_payable as new_salary_payable' ).",
            ".($sub_unit_id == 17 ? '((1-IFNULL(hs.cew1_salary_ratio,1)) * s.total_payable) as new_total_payable' : 'COALESCE(hs.cew1_salary_ratio,1) * s.total_payable as new_total_payable' ).",
            DATE_FORMAT(STR_TO_DATE(CONCAT(s.year, '-', s.month, '-01'), '%Y-%m-%d'), '%b-%y') as month_year,
            CONCAT_WS('_',s.as_id,DATE_FORMAT(STR_TO_DATE(CONCAT(s.year, '-', s.month, '-01'), '%Y-%m-%d'), '%b-%y')) as gkey
        ")
        ->get();

        $month_salary =  DB::table("hr_monthly_salary as s")
        ->join('hr_subsection as hss', 's.sub_section_id', 'hss.hr_subsec_id')
        ->join('hr_section as hs', 'hss.hr_subsec_section_id', 'hs.hr_section_id')
        ->join('hr_department as hd', 'hss.hr_subsec_department_id', 'hd.hr_department_id')
        ->join('hr_as_basic_info as hb', 's.as_id', 'hb.associate_id')
        ->join('hr_unit as u', 's.unit_id', 'u.hr_unit_id')
        ->join('pms.chart_of_accounts as c', 'hd.coa_id', 'c.id')
        ->where('s.emp_status', '<>', 5)
        ->whereBetween(
            DB::raw("STR_TO_DATE(CONCAT(s.year, '-', s.month, '-01'), '%Y-%m-%d')"),
            [$startDate, $endDate]
        )
        ->whereNotIn('s.location_id', $locationIds)
        ->whereIn('s.unit_id',[8,17])
        ->whereNotIn('s.as_id', array_merge(config('base.ignore_salary'),$specificAsIds,$excludeEmployeeIds))
        ->selectRaw("
            s.unit_id,u.hr_unit_short_name,hb.as_name,s.salary_payable,s.total_payable,hd.hr_department_id,s.ot_status,s.as_id,
            hd.coa_id,CONCAT(c.name,' (',c.code,')') as coa,hd.hr_department_name,hs.hr_section_name,".($sub_unit_id == 17 ? '1-IFNULL(hs.cew1_salary_ratio,1) as ratio' : 'COALESCE(hs.cew1_salary_ratio,1) as ratio' ).",
            ".($sub_unit_id == 17 ? '((1-IFNULL(hs.cew1_salary_ratio,1)) * s.salary_payable) as new_salary_payable' : 'COALESCE(hs.cew1_salary_ratio,1) * s.salary_payable as new_salary_payable' ).",
            ".($sub_unit_id == 17 ? '((1-IFNULL(hs.cew1_salary_ratio,1)) * s.total_payable) as new_total_payable' : 'COALESCE(hs.cew1_salary_ratio,1) * s.total_payable as new_total_payable' ).",
            DATE_FORMAT(STR_TO_DATE(CONCAT(s.year, '-', s.month, '-01'), '%Y-%m-%d'), '%b-%y') as month_year,
            CONCAT_WS('_',s.as_id,DATE_FORMAT(STR_TO_DATE(CONCAT(s.year, '-', s.month, '-01'), '%Y-%m-%d'), '%b-%y')) as gkey
        ")
        ->get();
        $month_salary = collect($month_salary)->whereNotIn('gkey',collect($temp_salary)->pluck('gkey')->all());
        $salary = collect($temp_salary)->merge($month_salary);

        $salary = $salary->groupBy('month_year')->map(function($q){
            $ot_employee = $q->where('ot_status',1)->sum('new_salary_payable');
            $non_ot_employee = $q->where('ot_status','<>',1)->groupBy('coa_id')->map(function($s){
                return $s->sum('new_total_payable');
            })->all();
            return compact('ot_employee','non_ot_employee');
        })->all();

        return $salary;
    }

    private function common_employee_salary($excludeEmployeeIds,$startDate, $endDate,$locationIds)
    {
        $specificAsIds = ['18C000040A','12F500059O','07H000148A','14K000168A','19A000239A',
        '12J020012C','19J000390A','15H000395A','10M000397A','10L000398A','22J025027D','23K000841A','23K503169O','24A075309L','24G090107M','24H010154B','25B010171B'];
        // dd($locationIds);
        // $temp_salary =  DB::table("hr_salary_temp as s")
        // ->join('hr_subsection as hss', 's.sub_section_id', '=', 'hss.hr_subsec_id')
        // ->join('hr_department as hs', 'hss.hr_subsec_department_id', '=', 'hs.hr_department_id')
        // ->join('hr_as_basic_info as hb', 's.as_id', '=', 'hb.associate_id')
        // ->join('hr_unit as u', 's.unit_id', '=', 'u.hr_unit_id')
        // ->join('pms.chart_of_accounts as c', 'hs.coa_id', '=', 'c.id')
        // ->where('s.emp_status', '<>', 5)
        // ->whereBetween(
        //     DB::raw("STR_TO_DATE(CONCAT(s.year, '-', s.month, '-01'), '%Y-%m-%d')"),
        //     [$startDate, $endDate]
        // )
        // ->whereIn('s.location_id', $locationIds)
        // ->whereNotIn('s.as_id', array_merge(config('base.ignore_salary'),$specificAsIds,$excludeEmployeeIds))
        // ->selectRaw("
        //     s.unit_id,u.hr_unit_short_name,hb.as_name,(s.salary_payable+IFNULL(s.partial_amount,0)) as salary_payable,(s.total_payable+IFNULL(s.stamp,0)+IFNULL(s.partial_amount,0)) as total_payable,hs.hr_department_id,s.ot_status,s.as_id,hs.coa_id,CONCAT(c.name,' (',c.code,')') as coa,hs.hr_department_name,
        //     DATE_FORMAT(STR_TO_DATE(CONCAT(s.year, '-', s.month, '-01'), '%Y-%m-%d'), '%b-%y') as month_year,
        //     CONCAT_WS('_',s.as_id,DATE_FORMAT(STR_TO_DATE(CONCAT(s.year, '-', s.month, '-01'), '%Y-%m-%d'), '%b-%y')) as gkey
        // ")
        // ->get();

        $month_salary =  DB::table("hr_monthly_salary as s")
        ->join('hr_subsection as hss', 's.sub_section_id', '=', 'hss.hr_subsec_id')
        ->join('hr_department as hs', 'hss.hr_subsec_department_id', '=', 'hs.hr_department_id')
        ->join('hr_as_basic_info as hb', 's.as_id', '=', 'hb.associate_id')
        ->join('hr_unit as u', 's.unit_id', '=', 'u.hr_unit_id')
        ->join('pms.chart_of_accounts as c', 'hs.coa_id', '=', 'c.id')
        ->leftJoin('hr_salary_add_deduct as d', 's.salary_add_deduct_id', '=', 'd.id')
        ->where('s.emp_status', '<>', 5)
        ->whereBetween(
            DB::raw("STR_TO_DATE(CONCAT(s.year, '-', s.month, '-01'), '%Y-%m-%d')"),
            [$startDate, $endDate]
        )
        ->whereIn('s.location_id', $locationIds)
        ->whereNotIn('s.as_id', array_merge(config('base.ignore_salary'),$specificAsIds,$excludeEmployeeIds))
        ->selectRaw("
            s.unit_id,u.hr_unit_short_name,hb.as_name,(s.salary_payable+IFNULL(s.partial_amount,0)) as salary_payable,
            ((s.total_payable+IFNULL(s.stamp,0)+IFNULL(s.partial_amount,0)+IFNULL(d.advp_deduct,0) + IFNULL(d.cg_deduct,0) + IFNULL(d.others_deduct,0) + 
            IFNULL(d.tiffin_deduct,0) + IFNULL(d.night_deduct,0) + IFNULL(d.dinner_deduct,0) + 
            IFNULL(d.production_deduct,0)) - (IFNULL(s.tiffin_adjust,0)+IFNULL(s.iftar_adjust,0)+IFNULL(s.night_adjust,0))) as total_payable,hs.hr_department_id,s.ot_status,s.as_id,hs.coa_id,CONCAT(c.name,' (',c.code,')') as coa,hs.hr_department_name,
            DATE_FORMAT(STR_TO_DATE(CONCAT(s.year, '-', s.month, '-01'), '%Y-%m-%d'), '%b-%y') as month_year,
            CONCAT_WS('_',s.as_id,DATE_FORMAT(STR_TO_DATE(CONCAT(s.year, '-', s.month, '-01'), '%Y-%m-%d'), '%b-%y')) as gkey
        ")
        ->get();
        $fcl2_temp_salary =  DB::table("hr_salary_temp as s")
        ->join('hr_subsection as hss', 's.sub_section_id', '=', 'hss.hr_subsec_id')
        ->join('hr_department as hs', 'hss.hr_subsec_department_id', '=', 'hs.hr_department_id')
        ->join('hr_as_basic_info as hb', 's.as_id', '=', 'hb.associate_id')
        ->join('hr_unit as u', 's.unit_id', '=', 'u.hr_unit_id')
        ->join('pms.chart_of_accounts as c', 'hs.coa_id', '=', 'c.id')
         ->leftJoin('hr_salary_add_deduct as d', 's.salary_add_deduct_id', '=', 'd.id')
        ->where('s.emp_status', '<>', 5)
        ->whereBetween(
            DB::raw("STR_TO_DATE(CONCAT(s.year, '-', s.month, '-01'), '%Y-%m-%d')"),
            [$startDate, $endDate]
        )
        ->where('s.unit_id',10)
        ->whereNotIn('s.location_id', $locationIds)
        ->whereNotIn('s.as_id', array_merge(config('base.ignore_salary'),$specificAsIds,$excludeEmployeeIds))
        ->selectRaw("
            s.unit_id,u.hr_unit_short_name,hb.as_name,(s.salary_payable+IFNULL(s.partial_amount,0)) as salary_payable,
           ((s.total_payable+IFNULL(s.stamp,0)+IFNULL(s.partial_amount,0)+IFNULL(d.advp_deduct,0) + IFNULL(d.cg_deduct,0) + IFNULL(d.others_deduct,0) + 
            IFNULL(d.tiffin_deduct,0) + IFNULL(d.night_deduct,0) + IFNULL(d.dinner_deduct,0) + 
            IFNULL(d.production_deduct,0)) - (IFNULL(s.tiffin_adjust,0)+IFNULL(s.iftar_adjust,0)+IFNULL(s.night_adjust,0))) as total_payable,hs.hr_department_id,s.ot_status,s.as_id,hs.coa_id,CONCAT(c.name,' (',c.code,')') as coa,hs.hr_department_name,
            DATE_FORMAT(STR_TO_DATE(CONCAT(s.year, '-', s.month, '-01'), '%Y-%m-%d'), '%b-%y') as month_year,
            CONCAT_WS('_',s.as_id,DATE_FORMAT(STR_TO_DATE(CONCAT(s.year, '-', s.month, '-01'), '%Y-%m-%d'), '%b-%y')) as gkey
        ")
        ->get();

        $fcl2_month_salary =  DB::table("hr_monthly_salary as s")
        ->join('hr_subsection as hss', 's.sub_section_id', '=', 'hss.hr_subsec_id')
        ->join('hr_department as hs', 'hss.hr_subsec_department_id', '=', 'hs.hr_department_id')
        ->join('hr_as_basic_info as hb', 's.as_id', '=', 'hb.associate_id')
        ->join('hr_unit as u', 's.unit_id', '=', 'u.hr_unit_id')
        ->join('pms.chart_of_accounts as c', 'hs.coa_id', '=', 'c.id')
        ->leftJoin('hr_salary_add_deduct as d', 's.salary_add_deduct_id', '=', 'd.id')
        ->where('s.emp_status', '<>', 5)
        ->whereBetween(
            DB::raw("STR_TO_DATE(CONCAT(s.year, '-', s.month, '-01'), '%Y-%m-%d')"),
            [$startDate, $endDate]
        )
        ->where('s.unit_id',10)
        ->whereNotIn('s.location_id', $locationIds)
        ->whereNotIn('s.as_id', array_merge(config('base.ignore_salary'),$specificAsIds,$excludeEmployeeIds))
        ->selectRaw("
            s.unit_id,u.hr_unit_short_name,hb.as_name,(s.salary_payable+IFNULL(s.partial_amount,0)) as salary_payable,
            ((s.total_payable+IFNULL(s.stamp,0)+IFNULL(s.partial_amount,0)+IFNULL(d.advp_deduct,0) + IFNULL(d.cg_deduct,0) + IFNULL(d.others_deduct,0) + 
            IFNULL(d.tiffin_deduct,0) + IFNULL(d.night_deduct,0) + IFNULL(d.dinner_deduct,0) + 
            IFNULL(d.production_deduct,0)) - (IFNULL(s.tiffin_adjust,0)+IFNULL(s.iftar_adjust,0)+IFNULL(s.night_adjust,0))) as total_payable,hs.hr_department_id,s.ot_status,s.as_id,hs.coa_id,CONCAT(c.name,' (',c.code,')') as coa,hs.hr_department_name,
            DATE_FORMAT(STR_TO_DATE(CONCAT(s.year, '-', s.month, '-01'), '%Y-%m-%d'), '%b-%y') as month_year,
            CONCAT_WS('_',s.as_id,DATE_FORMAT(STR_TO_DATE(CONCAT(s.year, '-', s.month, '-01'), '%Y-%m-%d'), '%b-%y')) as gkey
        ")
        ->get();
        // $month_salary = collect($month_salary)->whereNotIn('gkey',collect($temp_salary)->pluck('gkey')->all());
        $fcl2_month_salary = collect($fcl2_month_salary)->whereNotIn('gkey',collect($fcl2_temp_salary)->pluck('gkey')->all());
        $salary = $month_salary;
        // $salary = collect($temp_salary)->merge($month_salary);
        $fcl2_salary = collect($fcl2_temp_salary)->merge($fcl2_month_salary);

        $salary = $salary->merge($fcl2_salary);
        // $table = "<table border='1'>
        // <thead>
        // <tr>
        // <td>Unit</td>
        // <td>Department</td>
        // <td>Name</td>
        // <td>ID</td>
        // <td>OT Status</td>
        // <td>Amount</td>
        // <td>Ledger</td>

        // </tr>
        // </thead>
        // <tbody>";

        // foreach ($salary->groupBy('month_year')['Feb-26'] as $value) {
        //         $table .= "<tr>
        //         <td>{$value->hr_unit_short_name}</td>
        //         <td>{$value->hr_department_name}</td>
        //         <td>{$value->as_name}</td>
        //         <td>{$value->as_id}</td>
        //         <td>".($value->ot_status ? 'OT' : 'NON OT')."</td>
        //         <td>".($value->ot_status ? $value->salary_payable : $value->total_payable)."</td>
        //         <td>".($value->ot_status ? 'Wages (501010201)' : $value->coa)."</td>
        //         </tr>";
        // }
        // $table .= "</tbody>
        // </table>";
        // echo "<pre>";
        // echo $table;
        // exit;

        $salary = $salary->groupBy('month_year')->map(function($q){
            $ot_employee = $q->where('ot_status',1)->sum('salary_payable');
            $non_ot_employee = $q->where('ot_status','<>',1)->groupBy('coa_id')->map(function($s){
                return $s->sum('total_payable');
            })->all();
            $unit_wise_ot_employee = $q->where('ot_status',1)->groupBy('unit_id')->map(function($u){
                return $u->sum('salary_payable');
            })->all();
            $unit_wise_non_ot_employee = $q->where('ot_status','<>',1)->groupBy('unit_id')->map(function($u){
                return $u->groupBy('coa_id')->map(function($s){
                    return $s->sum('total_payable');
                })->all();
            })->all();
            return compact('ot_employee','non_ot_employee','unit_wise_ot_employee','unit_wise_non_ot_employee');
        })->all();
        return $salary;
    }

    private function mkt_employee_salary($startDate, $endDate, $ids)
    {
        $temp_salary =  DB::table("hr_salary_temp as s")
        ->join('hr_subsection as hss', 's.sub_section_id', '=', 'hss.hr_subsec_id')
        ->join('hr_section as hs', 'hss.hr_subsec_section_id', '=', 'hs.hr_section_id')
        ->join('hr_as_basic_info as hb', 's.as_id', '=', 'hb.associate_id')
        ->leftJoin('hr_salary_add_deduct as d', 's.salary_add_deduct_id', '=', 'd.id')
        ->where('s.emp_status', '<>', 5)
        ->whereBetween(
            DB::raw("STR_TO_DATE(CONCAT(s.year, '-', s.month, '-01'), '%Y-%m-%d')"),
            [$startDate, $endDate]
        )
        ->whereIn('s.as_id', $ids)
        ->whereNotIn('s.location_id', [12,13,18,19])
        ->selectRaw("
        ((s.total_payable+IFNULL(s.stamp,0)+IFNULL(s.partial_amount,0)+IFNULL(d.advp_deduct,0) + IFNULL(d.cg_deduct,0) + IFNULL(d.others_deduct,0) + 
        IFNULL(d.tiffin_deduct,0) + IFNULL(d.night_deduct,0) + IFNULL(d.dinner_deduct,0) + 
        IFNULL(d.production_deduct,0)) - (IFNULL(s.tiffin_adjust,0)+IFNULL(s.iftar_adjust,0)+IFNULL(s.night_adjust,0))) as total_payable,s.unit_id,
            s.as_id,hb.as_name,
            DATE_FORMAT(STR_TO_DATE(CONCAT(s.year, '-', s.month, '-01'), '%Y-%m-%d'), '%b-%y') as month_year,
            CONCAT_WS('_', s.as_id, DATE_FORMAT(STR_TO_DATE(CONCAT(s.year, '-', s.month, '-01'), '%Y-%m-%d'), '%b-%y')) as gkey
        ")
        ->get();


        $month_salary =  DB::table("hr_monthly_salary as s")
        ->join('hr_subsection as hss', 's.sub_section_id', '=', 'hss.hr_subsec_id')
        ->join('hr_section as hs', 'hss.hr_subsec_section_id', '=', 'hs.hr_section_id')
        ->join('hr_as_basic_info as hb', 's.as_id', '=', 'hb.associate_id')
        ->leftJoin('hr_salary_add_deduct as d', 's.salary_add_deduct_id', '=', 'd.id')
        ->where('s.emp_status', '<>', 5)
        ->whereBetween(
            DB::raw("STR_TO_DATE(CONCAT(s.year, '-', s.month, '-01'), '%Y-%m-%d')"),
            [$startDate, $endDate]
        )
        ->whereIn('s.as_id',$ids)
        ->selectRaw("
            ((s.total_payable+IFNULL(s.stamp,0)+IFNULL(s.partial_amount,0)+IFNULL(d.advp_deduct,0) + IFNULL(d.cg_deduct,0) + IFNULL(d.others_deduct,0) + 
            IFNULL(d.tiffin_deduct,0) + IFNULL(d.night_deduct,0) + IFNULL(d.dinner_deduct,0) + 
            IFNULL(d.production_deduct,0)) - (IFNULL(s.tiffin_adjust,0)+IFNULL(s.iftar_adjust,0)+IFNULL(s.night_adjust,0))) as total_payable,s.unit_id,
            s.as_id,hb.as_name,
            DATE_FORMAT(STR_TO_DATE(CONCAT(s.year, '-', s.month, '-01'), '%Y-%m-%d'), '%b-%y') as month_year,
            CONCAT_WS('_', s.as_id, DATE_FORMAT(STR_TO_DATE(CONCAT(s.year, '-', s.month, '-01'), '%Y-%m-%d'), '%b-%y')) as gkey
        ")
        ->get();

        $month_salary = collect($month_salary)->whereNotIn('gkey',collect($temp_salary)->pluck('gkey')->all());

        $salary = collect($temp_salary)->merge($month_salary)->groupBy('month_year')->map(function($q){
            return [
                'group_total' => $q->sum('total_payable'),
                'unit_wise_total' => $q->groupBy('unit_id')->map(function($u){
                    return $u->sum('total_payable');
                })->all()
            ];
        })->all();
        return $salary;
    }

    private function foreign_employee_salary($unit_id,$startDate, $endDate)
    {
        $temp_salary =  DB::table("hr_salary_temp as s")
        ->join('hr_subsection as hss', 's.sub_section_id', '=', 'hss.hr_subsec_id')
        ->join('hr_section as hs', 'hss.hr_subsec_section_id', '=', 'hs.hr_section_id')
        ->join('hr_as_basic_info as hb', 's.as_id', '=', 'hb.associate_id')
        ->join('hr_department as hd', 'hss.hr_subsec_department_id', '=', 'hd.hr_department_id')
        ->where('s.emp_status', '<>', 5)
        ->whereBetween(
            DB::raw("STR_TO_DATE(CONCAT(s.year, '-', s.month, '-01'), '%Y-%m-%d')"),
            [$startDate, $endDate]
        )
        ->where([['s.unit_id', $unit_id],['hb.foreign_local','F']])
        ->selectRaw("
           (s.total_payable+IFNULL(s.stamp,0)) as total_payable,s.unit_id,
            s.as_id,hb.as_name,hd.coa_id,
            DATE_FORMAT(STR_TO_DATE(CONCAT(s.year, '-', s.month, '-01'), '%Y-%m-%d'), '%b-%y') as month_year,
            CONCAT_WS('_', s.as_id, DATE_FORMAT(STR_TO_DATE(CONCAT(s.year, '-', s.month, '-01'), '%Y-%m-%d'), '%b-%y')) as gkey
        ")
        ->get();

        $month_salary =  DB::table("hr_monthly_salary as s")
        ->join('hr_subsection as hss', 's.sub_section_id', '=', 'hss.hr_subsec_id')
        ->join('hr_section as hs', 'hss.hr_subsec_section_id', '=', 'hs.hr_section_id')
        ->join('hr_as_basic_info as hb', 's.as_id', '=', 'hb.associate_id')
        ->join('hr_department as hd', 'hss.hr_subsec_department_id', '=', 'hd.hr_department_id')
        ->where('s.emp_status', '<>', 5)
        ->whereBetween(
            DB::raw("STR_TO_DATE(CONCAT(s.year, '-', s.month, '-01'), '%Y-%m-%d')"),
            [$startDate, $endDate]
        )
        ->where([['s.unit_id', $unit_id],['hb.foreign_local','F']])
        ->selectRaw("
            (s.total_payable+IFNULL(s.stamp,0)) as total_payable,s.unit_id,
            s.as_id,hb.as_name,hd.coa_id,
            DATE_FORMAT(STR_TO_DATE(CONCAT(s.year, '-', s.month, '-01'), '%Y-%m-%d'), '%b-%y') as month_year,
            CONCAT_WS('_', s.as_id, DATE_FORMAT(STR_TO_DATE(CONCAT(s.year, '-', s.month, '-01'), '%Y-%m-%d'), '%b-%y')) as gkey
        ")
        ->get();

        $month_salary = collect($month_salary)->whereNotIn('gkey',collect($temp_salary)->pluck('gkey')->all());

        $salary = collect($temp_salary)->merge($month_salary)->groupBy('month_year')->map(function($q){
            return [
                'group_total' => $q->sum('total_payable'),
                'unit_wise_total' => $q->groupBy('unit_id')->map(function($u){
                    return $u->groupBy('coa_id')->map(function($s){
                        return $s->sum('total_payable');
                    })->all();
                })->all()
            ];
        })->all();
        return $salary;
    }


    private function marketing_salary_data_from_library($startDate, $endDate)
    {
        $data = MonthlyCommonSalary::selectRaw("
            DATE_FORMAT(STR_TO_DATE(CONCAT(year, '-',
                CASE month
                    WHEN 'Jan' THEN '01'
                    WHEN 'Feb' THEN '02'
                    WHEN 'Mar' THEN '03'
                    WHEN 'Apr' THEN '04'
                    WHEN 'May' THEN '05'
                    WHEN 'Jun' THEN '06'
                    WHEN 'Jul' THEN '07'
                    WHEN 'Aug' THEN '08'
                    WHEN 'Sep' THEN '09'
                    WHEN 'Oct' THEN '10'
                    WHEN 'Nov' THEN '11'
                    WHEN 'Dec' THEN '12'
                END, '-01'
            ), '%Y-%m-%d'), '%b-%y') as month_year,
            salary_data
        ")
        ->whereRaw("
            STR_TO_DATE(CONCAT(year, '-',
                CASE month
                    WHEN 'Jan' THEN '01'
                    WHEN 'Feb' THEN '02'
                    WHEN 'Mar' THEN '03'
                    WHEN 'Apr' THEN '04'
                    WHEN 'May' THEN '05'
                    WHEN 'Jun' THEN '06'
                    WHEN 'Jul' THEN '07'
                    WHEN 'Aug' THEN '08'
                    WHEN 'Sep' THEN '09'
                    WHEN 'Oct' THEN '10'
                    WHEN 'Nov' THEN '11'
                    WHEN 'Dec' THEN '12'
                END, '-01'
            ), '%Y-%m-%d') BETWEEN ? AND ?", [$startDate, $endDate])
        ->get()
        ->keyBy('month_year')->map(function($q){
            $marketing = $q->salary_data['marketing_team'] ?? [];
            return [
                'group_total' => $marketing['total_amount'] ?? 0,
                'unit_wise_total' => collect($marketing['employees'])->groupBy('as_unit_id')->map(function($e){
                    return $e->sum('salary');
                })->all()
            ];
        })->all();
        return $data;
    }

    public function group_ledgers(Request $request)
    {
        $startDate          = $request->months[0]['start'];
        $endDate            = $request->months[5]['end'];
        $unit_id            = $request->unit_id;
        $account_group_id   = $request->coa_id;
        $months             = $request->months;

        $expense_ledgers = DB::table('pms.chart_of_accounts')
            ->selectRaw("id,name,code,account_group_id")
            ->where('account_group_id', $account_group_id)
            ->where('code','<>','5020159')
            ->orderBy('code','asc')
            ->get();

        $bank_charge_transaction = DB::table('pms.entry_items as ei')
        ->join('pms.entries as e', 'ei.entry_id', '=', 'e.id')
        ->selectRaw("
           ei.chart_of_account_id, DATE_FORMAT(e.date, '%b-%y') as month,CONCAT_WS('-',ei.chart_of_account_id,DATE_FORMAT(e.date, '%b-%y')) as group_key,
            COALESCE(ROUND(ABS(SUM(IF(ei.debit_credit = 'D', ei.amount, -ei.amount))),0), 0) as amount
        ")
        ->whereIn('ei.chart_of_account_id', collect($expense_ledgers)->pluck('id')->all())
        ->whereBetween('e.date', [$startDate, $endDate])
        ->groupByRaw("ei.chart_of_account_id,DATE_FORMAT(e.date, '%b-%y')")
        ->get()
        ->keyBy('group_key');
        $ledger_data = [];
        $month_wise_total = [];
        foreach ($expense_ledgers as $key => $value) {
            foreach ($months as $month) {
                $gkey = "{$value->id}-{$month['month_year']}";
                if(!isset($ledger_data[$value->id]))
                {
                    $ledger_data[$value->id] = [
                        'id' => $value->id,
                        'code' => $value->code,
                        'name' => $value->name,
                        'account_group_id' => $value->account_group_id,
                        'months' => [],
                        'total_amount' => 0,
                    ];
                }
                $ledger_amount =  $month['rate'] > 0 ? round(($bank_charge_transaction[$gkey]->amount ?? 0) / $month['rate']) : 0;
                if(isset($ledger_data[$value->id]['months'][$month['month_year']]))
                {
                    $ledger_data[$value->id]['months'][$month['month_year']] +=  $ledger_amount;
                }else{
                    $ledger_data[$value->id]['months'][$month['month_year']] =  $ledger_amount;
                }
                if(isset($month_wise_total[$month['month_year']]))
                {
                    $month_wise_total[$month['month_year']] += $ledger_amount;
                }else{
                    $month_wise_total[$month['month_year']] = $ledger_amount;
                }
                $ledger_data[$value->id]['total_amount'] += $ledger_amount;
            }
        }
        return response()->json(compact('ledger_data','month_wise_total'));

    }


}
