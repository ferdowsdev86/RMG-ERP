<?php

namespace App\Http\Controllers\Myaccounting;

use DateTime;
use App\Models\Hr\Unit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class MonthlyBudgetController extends Controller
{
    public function __construct()
    {
        ini_set('zlib.output_compression', 1);
        ini_set('max_execution_time', 3000);
    }

    public function index()
    {
        if(auth()->user()->canany(['Monthly Budget Report'])) {
            $data['title'] = 'Monthly Budget Report';
            $data['units'] = Unit::where('hr_unit_id','<>',5)->select('hr_unit_id','hr_unit_name')->get();
            $date_range = $this->getHalfYearDateRange();
            $data['from_date'] = $date_range['start'];
            $data['to_date'] = $date_range['end'];
            return view('accounting.backend.pages.reports.monthly-budget.index', $data);
        }else{
            return $this->backWithError('Unauthorized');
        }
    }

    public function report_data(Request $request)
    {
        $unit_id   = $request->unit_id;
        $startDate = $request->from_date;
        $endDate   = $request->to_date;

        $months = [];
        $current_date = $startDate;
        while (strtotime($current_date) <= strtotime($endDate)) {
            $start_of_month = date('Y-m-01', strtotime($current_date)); // Start of the month
            $end_of_month = date('Y-m-t', strtotime($current_date));    // End of the month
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

        $prev_one_year_start_date = date('Y-m-d', strtotime($startDate . ' -1 year'));
        $prev_one_year_end_date = date('Y-m-t', strtotime($startDate . ' -1 day'));

        $transactions = DB::table('pms.chart_of_accounts as coa')
            ->leftJoin('pms.entry_items as ei', 'coa.id', 'ei.chart_of_account_id')
            ->leftJoin('pms.entries as e','ei.entry_id', 'e.id')
            ->leftJoin('pms.cost_centres as cc', 'ei.cost_centre_id', 'cc.id')
            ->select('coa.id',DB::raw("SUM(case when ei.debit_credit = 'D' then ei.amount else 0 end) as debit"))
            ->whereIn('coa.expense_type',['F','V'])
            ->whereBetween('e.date', [$prev_one_year_start_date, $prev_one_year_end_date])
            ->when(!empty($unit_id) && $unit_id != -1,function($q) use ($unit_id){
                $q->where('cc.hr_unit_id',$unit_id);
            })
            ->groupBy('coa.id')
            ->get()
            ->keyBy('id');

        $expense_ledgers = DB::table('pms.chart_of_accounts')
        ->selectRaw("id,name,code,expense_type,expense_show")
        ->whereIn('expense_type',['F','V'])
        ->orderBy('id')
        ->get();
        $month_wise_total_expense = [];
        $expense_heads = [];

        // foreach ($expense_ledgers as $key => $expense) {
        //     $total_expense_amount = isset($transactions[$expense->id]) ? round($transactions[$expense->id]->debit) : 0;
        //     $per_month_expense_amount = $total_expense_amount > 0 ? round($total_expense_amount/12) : 0;

        //     if($per_month_expense_amount < 1000)
        //     {
        //         if(!isset($expense_heads[0]))
        //         {
        //             $expense_heads[0]['id'] = 0;
        //             $expense_heads[0]['code'] = null;
        //             $expense_heads[0]['name'] = 'Others';
        //             $expense_heads[0]['expense_type'] = 'F';
        //             $expense_heads[0]['expense_show'] = 1;
        //             $expense_heads[0]['months'] = [];
        //             $expense_heads[0]['total_expense'] = 0;
        //             foreach ($months as $month) {
        //                 $expense_heads[0]['months'][$month['month_year']] = (int) $per_month_expense_amount;
        //                 $expense_heads[0]['total_expense'] += (int) $per_month_expense_amount;
        //                 if(isset($month_wise_total_expense[$month['month_year']]))
        //                 {
        //                     $month_wise_total_expense[$month['month_year']] += (int) $per_month_expense_amount;
        //                 }else{
        //                     $month_wise_total_expense[$month['month_year']]  = (int) $per_month_expense_amount;
        //                 }
        //             }
        //         }else{
        //             foreach ($months as $month) {
        //                 $expense_heads[0]['months'][$month['month_year']] += (int) $per_month_expense_amount;
        //                 $expense_heads[0]['total_expense'] += (int) $per_month_expense_amount;
        //                 if(isset($month_wise_total_expense[$month['month_year']]))
        //                 {
        //                     $month_wise_total_expense[$month['month_year']] += (int) $per_month_expense_amount;
        //                 }else{
        //                     $month_wise_total_expense[$month['month_year']]  = (int) $per_month_expense_amount;
        //                 }
        //             }
        //         }
        //     }else{
        //         $expense_heads[$expense->id]['id'] = $expense->id;
        //         $expense_heads[$expense->id]['code'] = $expense->code;
        //         $expense_heads[$expense->id]['name'] = $expense->name;
        //         $expense_heads[$expense->id]['expense_type'] = $expense->expense_type;
        //         $expense_heads[$expense->id]['expense_show'] = $expense->expense_show;
        //         $expense_heads[$expense->id]['months'] = [];
        //         $expense_heads[$expense->id]['total_expense'] = 0;
        //         foreach ($months as $month) {
        //             $expense_heads[$expense->id]['months'][$month['month_year']] = (int) $per_month_expense_amount;
        //             $expense_heads[$expense->id]['total_expense'] += (int) $per_month_expense_amount;
        //             if(isset($month_wise_total_expense[$month['month_year']]))
        //             {
        //                 $month_wise_total_expense[$month['month_year']] += (int) $per_month_expense_amount;
        //             }else{
        //                 $month_wise_total_expense[$month['month_year']]  = (int) $per_month_expense_amount;
        //             }
        //         }
        //     }
        // }

        foreach ($expense_ledgers as $key => $expense) {
            $total_expense_amount = isset($transactions[$expense->id]) ? round($transactions[$expense->id]->debit) : 0;
            $per_month_expense_amount = $total_expense_amount > 0 ? round($total_expense_amount / 12) : 0;

            // Initialize 'Others' category if necessary
            if ($per_month_expense_amount < 1000) {
                if (!isset($expense_heads[0])) {
                    $expense_heads[0] = [
                        'id' => 0,
                        'code' => null,
                        'name' => 'Others',
                        'expense_type' => 'F',
                        'expense_show' => 1,
                        'months' => [],
                        'total_expense' => 0,
                    ];
                }

                // Add per month expense to 'Others'
                foreach ($months as $month) {
                    $expense_heads[0]['months'][$month['month_year']] = isset($expense_heads[0]['months'][$month['month_year']])
                        ? $expense_heads[0]['months'][$month['month_year']] + (int)$per_month_expense_amount
                        : (int)$per_month_expense_amount;

                    $expense_heads[0]['total_expense'] += (int)$per_month_expense_amount;

                    // Update month-wise total expense
                    $month_wise_total_expense[$month['month_year']] = (isset($month_wise_total_expense[$month['month_year']]))
                        ? $month_wise_total_expense[$month['month_year']] + (int)$per_month_expense_amount
                        : (int)$per_month_expense_amount;
                }
            } else {
                // Initialize expense head details
                $expense_heads[$expense->id] = [
                    'id' => $expense->id,
                    'code' => $expense->code,
                    'name' => $expense->name,
                    'expense_type' => $expense->expense_type,
                    'expense_show' => $expense->expense_show,
                    'months' => [],
                    'total_expense' => 0,
                ];

                // Add per month expense to the specific expense head
                foreach ($months as $month) {
                    $expense_heads[$expense->id]['months'][$month['month_year']] = isset($expense_heads[$expense->id]['months'][$month['month_year']])
                        ? $expense_heads[$expense->id]['months'][$month['month_year']] + (int)$per_month_expense_amount
                        : (int)$per_month_expense_amount;

                    $expense_heads[$expense->id]['total_expense'] += (int)$per_month_expense_amount;

                    // Update month-wise total expense
                    $month_wise_total_expense[$month['month_year']] = (isset($month_wise_total_expense[$month['month_year']]))
                        ? $month_wise_total_expense[$month['month_year']] + (int)$per_month_expense_amount
                        : (int)$per_month_expense_amount;
                }
            }
        }

        usort($expense_heads, function($a, $b) {
            // Keep 'Others' (id = 0) at the end of the array
            if ($a['id'] === 0) return 1; // Move 'Others' to the end
            if ($b['id'] === 0) return -1; // Move 'Others' to the end

            // Sort by total_expense in descending order
            return $b['total_expense'] <=> $a['total_expense'];
        });

        $month_years = collect($months)->pluck('month_year')->all();
        $reservation_data = DB::table('mr_capacity_reservation')
        ->when(!empty($unit_id) && $unit_id != -1,function($q) use ($unit_id){
            $q->where('hr_unit_id',$unit_id);
        })
        ->selectRaw("hr_unit_id as unit_id,b_id,prd_type_id,DATE_FORMAT(CONCAT_WS('-', res_year, res_month,'01'), '%b-%y') as month_year,res_quantity,
        res_quantity * IFNULL(avg_fob,0) as shipment_value,
        res_quantity * IFNULL(avg_cm,0) as making_cost,
        (res_quantity * IFNULL(avg_fob,0)) - (res_quantity * IFNULL(avg_cm,0)) as material_cost
        ")
        ->where('res_quantity','>',0)
        ->whereIn(
            DB::raw("DATE_FORMAT(CONCAT_WS('-', res_year, res_month,'01'), '%b-%y')"),
            $month_years
        )
        ->get()->groupBy('month_year')->map(function($q){
            $shipment_value = round(collect($q)->sum('shipment_value'));
            $material_cost = round(collect($q)->sum('material_cost'));
            return [
                'shipment_value' => $shipment_value,
                'material_cost' => $material_cost,
                'total_eraning' => ($shipment_value ?? 0) - ($material_cost ?? 0),
            ];
        });

        $data['months']                 = $months;
        $data['reservation_data']       = $reservation_data;
        $data['expense_data']           = $month_wise_total_expense;
        $data['expense_ledger_data']    = $expense_heads;
        $data['unit_id']  = $unit_id;
        return response()->json($data);

    }

    private function getHalfYearDateRange() {
        // Get the current month and year
        $current_date = new DateTime();
        $current_month = (int)$current_date->format('m');
        $current_year = $current_date->format('Y');

        if ($current_month >= 1 && $current_month <= 6) {
            // First half of the year (January to June)
            $start = "$current_year-01-01"; // January 1st
            $end = "$current_year-06-30";   // June 30th
        } else {
            // Second half of the year (July to December)
            $start = "$current_year-07-01"; // July 1st
            $end = "$current_year-12-31";   // December 31st
        }
        return [
            'start' => $start,
            'end' => $end
        ];
    }


}
