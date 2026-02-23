<?php
namespace App\Http\Controllers\Myaccounting;

use App\Http\Controllers\BaseController;
use Illuminate\Http\Request;
use App\Models\PmsModels\Accounts\BankAccount;
use App\Models\PmsModels\Accounts\Entry;
use App\Models\PmsModels\Accounts\EntryItem;
use App\Models\PmsModels\Accounts\ChartOfAccount;
use App\Models\Hr\Unit;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;
use DB;

class BankingInformationController extends BaseController{

    private CONST account_types = [
        1 => 'Current account', 
        2 => 'Savings account', 
        3 => 'Salary account', 
        4 => 'Fixed deposit account', 
        5 => 'Recurring deposit account', 
        6 => 'Margin account', 
        7 => 'ERQ account', 
        8 => 'DEG Loan Account', 
        9 =>  'DEG Account', 
        10 => 'OD Account', 
        11 => 'Settlement Account'
    ];
    private CONST cash_group_ids = [221,222];
    public function bankFundFlowSummary(){
        $data['units'] = Unit::where('hr_unit_id', '<>', 5)->orderBy('hr_unit_short_name', 'asc')->get();
        $data['units']->prepend((object)[
            'hr_unit_id' => 0,
            'hr_unit_short_name' => 'Select All'
        ]);
        return view('accounting.backend.pages.reports.bank-fund-flow-summary', compact('data'));
    }

    public function bankFundFlowSummaryData(Request $req){
        $unit_id = request()->has('unit_id') ? request()->unit_id : '';
        if($unit_id && in_array(0, $unit_id)){
            $unit_id = "";
        }
        $from_date = request()->has('from_date') ? request()->from_date : '';
        $to_date = request()->has('to_date') ? request()->to_date : '';
        $type = request()->has('type') ? request()->type : '';
        $arr['period'] = $to_date ? 'Period: '. date('M d, Y', strtotime($from_date)) . ' to ' . date('M d, Y', strtotime($to_date)) : ''; 
        $arr['get_unit'] = $unit_id ? Unit::where('hr_unit_id', $unit_id)->first() : ''; 
        
        $arr['qry'] = [];
        $arr['cash_qry'] = [];
        $arr['cash_total_debit'] = $arr['cash_total_credit'] = $arr['total_debit'] = $arr['total_credit'] = 0;
        if($type && ($type == 2 || $type == 3)){
            $cash_in_hand_coas = ChartOfAccount::whereIn('unit_id', $unit_id)->where('name', 'like', '%cash in hand%')->pluck('id');
            $cash_in_hands = ChartOfAccount::whereIn('unit_id', $unit_id)
            ->where('name', 'like', '%cash in hand%')
            ->select('id', 'name', 'code')
            ->get()
            ->keyBy('id')
            ->toArray();
            
            // return $cash_in_hands;
            for($i = 0; $i < count($cash_in_hand_coas); $i++){
                $entry_ids = DB::table('pms.entry_items as ei')
                ->join('pms.entries as e', 'e.id', 'ei.entry_id')
                ->whereBetween('e.date', [$from_date, $to_date])
                ->whereIn('chart_of_account_id', [$cash_in_hand_coas[$i]])
                ->pluck('entry_id');

                $arr['cash_qry'][$cash_in_hands[$cash_in_hand_coas[$i]]['name']] = DB::table('pms.entry_items as ei')
                ->join('pms.chart_of_accounts as coa', 'coa.id', 'ei.chart_of_account_id')
                ->select(
                    'coa.id as coa_id',
                    'coa.name as name',
                    'coa.code as code',
                    'ei.debit_credit as debit_credit',
                    DB::raw('sum(ei.amount) as amount'),
                    // DB::raw("sum(when debit_credit = 'D' ei.amount else 0 end) as debit"),
                    // DB::raw("sum(when debit_credit = 'C' ei.amount else 0 end) as credit"),
                )
                ->whereNotIn('chart_of_account_id', [$cash_in_hand_coas[$i]])
                ->whereIn('entry_id', $entry_ids)
                ->groupBy(['chart_of_account_id', 'debit_credit'])
                ->get();
            }

            $queryData = collect($arr['cash_qry'])->flatten(1);
            $arr['cash_total_debit'] = collect($queryData)->where('debit_credit', 'D')->sum('amount');
            $arr['cash_total_credit'] = collect($queryData)->where('debit_credit', 'C')->sum('amount');
        }
        
        if($type && ($type == 1 || $type == 3)){
            $qry = DB::table('pms.bank_accounts')
                ->when($unit_id, function($q) use($unit_id){
                    $q->whereIn('unit_id', $unit_id);
                })
                ->select(
                    'name as acc_name',
                    'number as acc_number',
                    'bank_name',
                    'type as acc_type',
                    'chart_of_account_id as coa_id'
                )
                ->get()
                ->keyBy('coa_id');
            $current_account_coa_ids = $qry->where('acc_type',1)->pluck('coa_id')->unique()->filter()->toArray();
            $uniqueCoaIds = $qry->pluck('coa_id')->unique()->filter()->toArray();

            $entries = Entry::with('items.chartOfAccount')
            ->whereHas('items', fn($q) =>
                $q->whereIn('chart_of_account_id', $uniqueCoaIds)
                ->where('amount', '>', 0)
            )
            ->where('date', '>', '2024-10-31')
            ->when($unit_id, fn($q) =>  $q->whereIn('unit_id', $unit_id))
            ->when($from_date && $to_date, fn($q) => $q->whereBetween('date', [$from_date, $to_date]))
            ->where('debit', '>', 0)
            ->where('credit', '>', 0)
            ->get();
            $debit_credit_cash_check = [];
            $entryIds = [];
            foreach ($entries as $key => $entry) {
                $debit_credit_cash_check[$key] = [
                    'cash' => [
                        'debit' => false,
                        'credit' => false,
                    ],
                    'cash_bank' => [
                        'debit' => false,
                        'credit' => false,
                    ],
                ];
                foreach ($entry->items as $item) {
                    
                    if($item->debit_credit == 'D' && in_array($item->chartOfAccount->account_group_id,self::cash_group_ids))
                    {
                        $debit_credit_cash_check[$key]['cash']['debit'] = true;
                        $debit_credit_cash_check[$key]['cash_bank']['debit'] = true;
                    }
                    if($item->debit_credit == 'C' && in_array($item->chartOfAccount->account_group_id,self::cash_group_ids))
                    {
                        $debit_credit_cash_check[$key]['cash']['credit'] = true;
                        $debit_credit_cash_check[$key]['cash_bank']['credit'] = true;
                    }

                    if($item->debit_credit == 'D' && in_array($item->chart_of_account_id,$uniqueCoaIds) && !in_array($item->chart_of_account_id,$current_account_coa_ids))
                    {
                        $debit_credit_cash_check[$key]['cash_bank']['debit'] = true;
                    }
                if($item->debit_credit == 'C' && in_array($item->chart_of_account_id,$uniqueCoaIds) && !in_array($item->chart_of_account_id,$current_account_coa_ids))
                    {
                        $debit_credit_cash_check[$key]['cash_bank']['credit'] = true;
                    }
                }
                if($debit_credit_cash_check[$key]['cash']['debit'] == true && $debit_credit_cash_check[$key]['cash']['credit'] == true)
                {
                    continue;
                }
                if($debit_credit_cash_check[$key]['cash_bank']['debit'] == true && $debit_credit_cash_check[$key]['cash_bank']['credit'] == true)
                {
                    continue;
                }
                $entryIds[] = $entry->id;
            }
                
            $relatedEntries = DB::table('pms.entry_items as ei')
                ->leftJoin('pms.entry_items as eir', 'eir.entry_id', 'ei.entry_id')
                ->leftJoin('pms.chart_of_accounts as coa', 'coa.id', 'eir.chart_of_account_id')
                ->whereIn('ei.entry_id', $entryIds)
                ->whereIn('ei.chart_of_account_id', $uniqueCoaIds)
                ->whereNotIn('eir.chart_of_account_id', $uniqueCoaIds)
                ->select(
                    'coa.code', 'coa.name',
                    'ei.chart_of_account_id as ei_coa_id',
                    'eir.chart_of_account_id as eir_coa_id',
                    DB::raw("SUM(CASE WHEN eir.debit_credit = 'D' THEN eir.amount ELSE 0 END) as debit"),
                    DB::raw("SUM(CASE WHEN eir.debit_credit = 'C' THEN eir.amount ELSE 0 END) as credit")
                )
                ->groupBy('ei.chart_of_account_id', 'eir.chart_of_account_id')
                ->get()
                ->groupBy('ei_coa_id');

            // $acc_types = [null, 'Current account', 'Savings account', 'Salary account', 'Fixed deposit account', 'Recurring deposit account', 'Margin account', 'ERQ account', 'DEG Loan Account', 'DEG Account', 'OD Account', 'Settlement Account'];
            
            foreach($qry as $k => $ftc){
                $debit = $credit = 0;
                if(isset($relatedEntries[$k])){
                    $debit += collect($relatedEntries[$k])->sum('debit');
                    $credit += collect($relatedEntries[$k])->sum('credit');
                }
                $arr['qry'][] = [
                    'acc_type' => self::account_types[$ftc->acc_type],
                    'acc_number' => $ftc->bank_name.' ['.$ftc->acc_number.']',
                    'rowspan' => isset($relatedEntries[$k]) ? count($relatedEntries[$k]) : '',
                    'ledgers' => isset($relatedEntries[$k]) ? $relatedEntries[$k] : '',
                    'debit' => $debit,
                    'credit' => $credit,
                ];
            }
            
            $arr['total_debit'] = collect($arr['qry'])->sum('debit');
            $arr['total_credit'] = collect($arr['qry'])->sum('credit');
        }
        
        return $arr;
    }
}