<?php

namespace App\Http\Controllers\Myaccounting;

use DateTime;
use App\Models\Hr\Unit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class BudgetController extends Controller{
    public function __construct(){
        ini_set('zlib.output_compression', 1);
        ini_set('max_execution_time', 3000);
    }

    public function index(){
        if(auth()->user()->canany(["Cash Budget","Budget"])) {
            $data['title'] = 'Cash Budget Report';
            $data['units'] = Unit::where('hr_unit_id','<>',5)->select('hr_unit_id','hr_unit_short_name')->get();
            return view('accounting.backend.pages.reports.cash-budget.index', $data);
        }else{
            return $this->backWithError('Unauthorized');
        }
    }

    public function getData(Request $req){
        $unit_id   = $req->unit_id;
        $from_date = $req->from_date ?? '2024-11-01';
        $to_date   = $req->to_date ?? date('Y-m-t');
        $bank_n_hand_cash = [156,157,220,221,222];
        $qry = DB::table('pms.chart_of_accounts as coa')
            ->leftJoin('pms.entry_items as ei', 'coa.id', 'ei.chart_of_account_id')
            ->leftJoin('pms.entries as e','ei.entry_id', 'e.id')
            ->leftJoin('pms.cost_centres as cc', 'ei.cost_centre_id', 'cc.id')
            ->leftJoin('hr_unit as unit', 'unit.hr_unit_id', 'ei.unit_id')
            ->select(
                'unit.hr_unit_short_name as unit',
                'cc.name as cost_center',
                'coa.id',
                'coa.name as coa_name',
                DB::raw("SUM(case when ei.debit_credit = 'C' then ei.amount else 0 end) as credit")
            )
            ->havingRaw('credit > 0')
            ->where('ei.debit_credit', 'C')
            ->whereIn('coa.account_group_id', $bank_n_hand_cash)
            ->whereBetween('e.date', [$from_date, $to_date])
            ->when($unit_id && !in_array('-1', $unit_id),function($q) use ($unit_id){
                $q->whereIn('ei.unit_id', $unit_id);
            })
            ->groupBy(['ei.cost_centre_id', 'ei.chart_of_account_id'])
            ->orderBy('unit.hr_unit_short_name', 'asc')
            ->orderBy('cc.name', 'asc')
            ->get();
        return $qry;
    }
}