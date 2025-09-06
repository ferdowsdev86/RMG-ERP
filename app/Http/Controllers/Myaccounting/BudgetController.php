<?php

namespace App\Http\Controllers\Myaccounting;

use DateTime;
use App\Models\Hr\Unit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\PmsModels\Accounts\CostCentre;

class BudgetController extends Controller{
    public function __construct(){
        ini_set('zlib.output_compression', 1);
        ini_set('max_execution_time', 3000);
    }

    public function index(){
        if(auth()->user()->canany(["Cash Budget","Budget"])) {
            $data['title'] = 'Cash Budget Report';
            $data['units'] = Unit::where('hr_unit_id','<>',5)->select('hr_unit_id','hr_unit_short_name')->get();
            $data['cost_centers'] = CostCentre::get();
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
        $cost_centers = CostCentre::where('hr_unit_id', $unit_id)->pluck('id')->toArray();
        // Fetch all cost centers to know which columns to build
        $costCenters = CostCentre::where('hr_unit_id', $unit_id)
            ->select('id', 'name')
            ->get();

        $entry_ids = DB::table('pms.entry_items as ei')
        ->join('pms.chart_of_accounts as coa', 'coa.id', 'ei.chart_of_account_id')
        ->join('pms.entries as e','ei.entry_id', 'e.id')
        ->where('ei.debit_credit', 'C')
        ->whereBetween('e.date', [$from_date, $to_date])
        ->when($unit_id,function($q) use ($unit_id){
            $q->where('ei.unit_id', $unit_id);
        })
        ->whereIn('ei.cost_centre_id', $cost_centers)
        ->whereIn('coa.account_group_id', $bank_n_hand_cash)
        // ->where('coa.code', 'like', '50%')
        ->pluck('ei.entry_id')
        ->unique();

        $qry = DB::table('pms.chart_of_accounts as coa')
            ->leftJoin('pms.entry_items as ei', 'coa.id', 'ei.chart_of_account_id')
            ->leftJoin('pms.entries as e','ei.entry_id', 'e.id')
            ->leftJoin('pms.cost_centres as cc', 'cc.id', 'ei.cost_centre_id')
            ->select(
                'cc.name as cost_center',
                'cc.id as cost_center_id',
                'coa.id',
                'coa.name as coa_name',
                'coa.code as coa_code',
                DB::raw("SUM(case when ei.debit_credit = 'D' then ei.amount else 0 end) as credit")
            )
            ->havingRaw('credit > 0')
            ->where('ei.debit_credit', 'D')
            ->whereIn('ei.cost_centre_id', $cost_centers)
            // ->whereIn('coa.account_group_id', $bank_n_hand_cash)
            ->whereIn('ei.entry_id', $entry_ids)
            ->where('coa.code', 'like', '50%')
            ->whereBetween('e.date', [$from_date, $to_date])
            ->when($unit_id,function($q) use ($unit_id){
                $q->where('ei.unit_id', $unit_id);
            })
            ->groupBy(['ei.chart_of_account_id', 'ei.cost_centre_id'])
            ->orderBy('coa.name', 'asc')
            ->get();
        
        $grouped = $qry->groupBy('coa_name');
        $report_data = $grouped->map(function ($items, $coa_name) use ($costCenters) {
            $row = [
                'coa_name' => $coa_name,
                'coa_code' => $items->first()->coa_code ?? '',
                'total' => 0,
            ];

            // Initialize all cost_center columns with 0
            foreach ($costCenters as $cc) {
                $row[$cc->id] = 0;
            }

            // Fill actual values
            foreach ($items as $item) {
                $row[$item->cost_center_id] = floatval($item->credit);
                $row['total'] += floatval($item->credit);
            }

            return $row;
        })->values(); // reset keys
        return $report_data;
    }
}