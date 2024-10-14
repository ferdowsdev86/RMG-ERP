<?php

namespace App\Http\Controllers\Myaccounting;

use App\Models\Hr\Unit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class TrialBalanceController extends Controller
{
    public function __construct()
    {
        ini_set('zlib.output_compression', 1);
        ini_set('max_execution_time', 3000);
    }

    public function index()
    {

        if(auth()->user()->canany(['trial-balance'])) {
            $data['title'] = 'Trial Balance';
            $data['units'] = Unit::where('hr_unit_id','<>',5)->select('hr_unit_id','hr_unit_name')->get();
            $data['current_date'] = date('Y-m-d');
            return view('accounting.backend.pages.reports.trialBalance.index', $data);
        }else{
            return $this->backWithError('Unauthorized');
        }
    }

    public function report_data(Request $request)
    {
        $unit_id   = $request->unit_id;
        $startDate = $request->from_date;
        $endDate   = $request->to_date;

        $leadger_heads = DB::table('pms.chart_of_accounts as coa')
            ->leftJoin('pms.account_groups as accg', 'accg.id', 'coa.account_group_id')
            ->select(
                'coa.id', 
                'coa.name', 
                'coa.code',
                'coa.account_group_id',
                'accg.name as group_name'
            )
            ->orderBy('coa.code', 'asc')->get()->toArray();
        //$leadger_heads = ledgerHeads();
        // Fetch opening balances
        $openingBalances = DB::table('pms.chart_of_accounts as coa')
            ->select('coa.id', 'coa.name', 'coa.code')
            ->leftJoin('pms.entry_items as ei', 'coa.id', '=', 'ei.chart_of_account_id')
            ->leftJoin('pms.entries as e','ei.entry_id', 'e.id')
            ->leftJoin('pms.cost_centres as cc', 'ei.cost_centre_id', '=', 'cc.id')
            ->where('e.date', '<', $startDate)
            ->when(!empty($unit_id) && $unit_id != -1, function ($q) use ($unit_id) {
                //$q->where('cc.hr_unit_id', $unit_id);
                $q->where('coa.unit_id', $unit_id);
            })
            ->selectRaw('COALESCE(IF(coa.type = "D", coa.opening_balance, -coa.opening_balance) + SUM(IF(ei.debit_credit = "D", ei.amount, -ei.amount)), 0) as opening_balance')
            ->groupBy('coa.id', 'coa.name', 'coa.code')
            ->get()
            ->keyBy('id');

        // Fetch transactions within the period
        $transactions = DB::table('pms.chart_of_accounts as coa')
            ->leftJoin('pms.entry_items as ei', 'coa.id', 'ei.chart_of_account_id')
            ->leftJoin('pms.entries as e','ei.entry_id', 'e.id')
            ->leftJoin('pms.cost_centres as cc', 'ei.cost_centre_id', 'cc.id')
            ->select(
                'coa.id', 
                'coa.name', 
                'coa.code',
                DB::raw("SUM(case when ei.debit_credit = 'D' then ei.amount else 0 end) as debit"),
                DB::raw("SUM(case when ei.debit_credit = 'C' then ei.amount else 0 end) as credit")
            )
            ->whereBetween('e.date', [$startDate, $endDate])
            ->when(!empty($unit_id) && $unit_id != -1,function($q) use ($unit_id){
                $q->where('cc.hr_unit_id',$unit_id);
            })
            ->groupBy('coa.id', 'coa.name', 'coa.code')
            ->get()
            ->keyBy('id');

        return response()->json([
            'accounts' => $leadger_heads,
            'openingBalances' => $openingBalances,
            'transactions' => $transactions,
            'unit_id'   => $request->unit_id,
            'start_date' => $request->from_date,
            'end_date'   => $request->to_date,
            'genrated_at' => date('d F, Y h:i: A')
        ]);
    }
}
