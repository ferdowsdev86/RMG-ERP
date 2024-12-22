<?php

namespace App\Http\Controllers\Myaccounting;

use DateTime;
use App\Models\Hr\Unit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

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
            $units = DB::table('hr_unit')->where('hr_unit_id','<>',5)->select('hr_unit_id','hr_unit_name','hr_unit_short_name')->orderBy('hr_unit_id','asc')->get()->toArray();
            array_unshift($units, (object) ["hr_unit_id" => -1, "hr_unit_name" => "All", "hr_unit_short_name" => "All"]);
            $data['units']     = $units;
            return view('accounting.backend.pages.reports.monthly-budget.report', $data);
        }else{
            return $this->backWithError('Unauthorized');
        }
    }

    public function report_data(Request $request)
    {

        $unit_id            = $request->unit_id;
        $startDate          = $request->from_date;
        $endDate            = $request->to_date;
        $revenue_coa_code   = [40101,40102,40103,40104,40105];
        $cost_coa_code      = [5010101,5010104,5010105,5010106,5010107];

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
            ];
            $current_date = date('Y-m-01', strtotime($current_date . ' +1 month'));
        }

        $expense_groups_ids = $this->getRelatedGroups(165, DB::table('pms.account_groups')->get());
        $expense_ledgers = DB::table('pms.chart_of_accounts as coa')
            ->leftJoin('pms.expense_groups as eg', 'coa.expense_group_id', '=', 'eg.id')
            ->selectRaw("
                coa.id,
                coa.name,
                coa.code,
                COALESCE(coa.expense_group_id, 0) as expense_group_id,
                COALESCE(eg.name, 'Others') as expense_group,
                COALESCE(eg.serial, 0) as serial
            ")
            ->whereIn('coa.account_group_id', $expense_groups_ids)
            ->whereNotIn('coa.code',$cost_coa_code)
            ->orderBy('coa.id')
            ->get();

        $transactions = DB::table('pms.entry_items as ei')
            ->join('pms.entries as e', 'ei.entry_id', '=', 'e.id')
            ->leftJoin('pms.cost_centres as cc', 'ei.cost_centre_id', '=', 'cc.id')
            ->selectRaw("
                ei.chart_of_account_id as id,
                DATE_FORMAT(e.date, '%b-%y') as month,
                ROUND(SUM(CASE WHEN ei.debit_credit = 'D' THEN ei.amount ELSE 0 END),0) as amount
            ")
            ->whereIn('ei.chart_of_account_id', $expense_ledgers->pluck('id')->toArray())
            ->whereBetween('e.date', [$startDate, $endDate])
            ->when(!empty($unit_id) && $unit_id != -1, function ($query) use ($unit_id) {
                $query->where('cc.hr_unit_id', $unit_id);
            })
            ->groupByRaw("ei.chart_of_account_id, DATE_FORMAT(e.date, '%b-%y')")
            ->get()
            ->keyBy(fn ($transaction) => "{$transaction->id}-{$transaction->month}");

        $month_wise_total_expense = [];
        $expense_heads = $expense_ledgers->groupBy('expense_group_id')->map(function ($group) use ($months, $transactions,$request) {
            $group_data = $group->first();
            $expense_head = [
                'id' => $group_data->expense_group_id == 0 ? 1000 : $group_data->expense_group_id,
                'code' => null,
                'name' => $group_data->expense_group,
                'months' => [],
                'ledgers' => [],
                'total_expense' => 0,
                'expand' => $request->show_ledger ?? false
            ];

            foreach ($months as $month) {
                $month_expense = 0;
                foreach ($group as $ledger) {
                    $gkey = "{$ledger->id}-{$month['month_year']}";
                    $expense_amount = $transactions[$gkey]->amount ?? 0;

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

                $expense_head['months'][$month['month_year']] =
                    ($expense_head['months'][$month['month_year']] ?? 0) + $month_expense;
                $expense_head['total_expense'] += $month_expense;
            }

            return $expense_head;
        })->sortBy('id')->values()->toArray();

        // Calculate month-wise total expenses
        $month_wise_total_expense = array_reduce($expense_heads, function ($totals, $head) {
            foreach ($head['months'] as $month => $amount) {
                $totals[$month] = ($totals[$month] ?? 0) + $amount;
            }
            return $totals;
        }, []);

        $revenue_cost_ledgers = DB::table('pms.chart_of_accounts')
        ->selectRaw("id,name,code")
        ->whereIn('code',array_merge($revenue_coa_code,$cost_coa_code))
        ->get()
        ->keyBy('code');

        $revenue_cost_transactions = DB::table('pms.entry_items as ei')
        ->join('pms.entries as e', 'ei.entry_id', '=', 'e.id')
        ->leftJoin('pms.cost_centres as cc', 'ei.cost_centre_id', '=', 'cc.id')
        ->selectRaw("
            ei.chart_of_account_id as id,
            DATE_FORMAT(e.date, '%b-%y') as month,
            COALESCE(ROUND(SUM(ABS(IF(ei.debit_credit = 'D', ei.amount, -ei.amount))),0), 0) as amount
        ")
        ->whereIn('ei.chart_of_account_id', $revenue_cost_ledgers->pluck('id')->toArray())
        ->whereBetween('e.date', [$startDate, $endDate])
        ->when(!empty($unit_id) && $unit_id != -1, function ($query) use ($unit_id) {
            $query->where('cc.hr_unit_id', $unit_id);
        })
        ->groupByRaw("ei.chart_of_account_id, DATE_FORMAT(e.date, '%b-%y')")
        ->get()
        ->keyBy(fn ($transaction) => "{$transaction->id}-{$transaction->month}");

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
        foreach ($months as $month) {
            foreach ($revenue_cost_ledgers as $ledger) {
                $type = in_array($ledger->code,$revenue_coa_code) ? 'shipment_ledger_data' : 'cost_ledger_data';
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
                $amount = $revenue_cost_transactions[$ledger->id.'-'.$month['month_year']]->amount ?? 0;
                $data[$type]['ledgers'][$ledger->id]['months'][$month['month_year']] = isset($data[$type]['ledgers'][$ledger->id]['months'][$month['month_year']]) ?
                ($data[$type]['ledgers'][$ledger->id]['months'][$month['month_year']] +  $amount) :  $amount;

                $data[$type]['months'][$month['month_year']] = isset($data[$type]['months'][$month['month_year']])
                ? $data[$type]['months'][$month['month_year']] + $amount
                : (int) $amount;
                $data[$type]['ledgers'][$ledger->id]['total_amount']  += $amount;
                $data[$type]['total_amount'] += $amount;
            }
            $month_wise_total_earning[$month['month_year']] = ($data['shipment_ledger_data']['months'][$month['month_year']] ?? 0) - ($data['cost_ledger_data']['months'][$month['month_year']] ?? 0);
            $month_wise_total_profit_loss[$month['month_year']] = $month_wise_total_earning[$month['month_year']] - $month_wise_total_expense[$month['month_year']];
        }
        $data['months']                 = $months;
        $data['expense_data']           = $month_wise_total_expense;
        $data['earning_data']           = $month_wise_total_earning;
        $data['profit_loss_data']       = $month_wise_total_profit_loss;
        $data['expense_ledger_data']    = $expense_heads;
        $data['unit_id']                = $unit_id;
        $data['month']                  = date('M-Y',strtotime($endDate));
        $data['generated_at']           = date('d F, Y h:i: A');
        $data['generated_by']           = auth()->user()->name;
        return response()->json($data);
    }

    private function getRelatedGroups($id, $allGroups)
    {
        $allGroups = $allGroups->toArray();
        $relatedIds = [];
        function findParents($id, &$relatedIds, $allGroups)
        {
            foreach ($allGroups as $group) {
                if ($group->id == $id && $group->parent_id) {
                    $relatedIds[] = $group->parent_id;
                    findParents($group->parent_id, $relatedIds, $allGroups);
                }
            }
        }

        function findChildren($id, &$relatedIds, $allGroups)
        {
            foreach ($allGroups as $group) {
                if ($group->parent_id == $id) {
                    $relatedIds[] = $group->id;
                    findChildren($group->id, $relatedIds, $allGroups);
                }
            }
        }

        $relatedIds[] = $id;
        findParents($id, $relatedIds, $allGroups);
        findChildren($id, $relatedIds, $allGroups);
        return array_unique($relatedIds);
    }


}
