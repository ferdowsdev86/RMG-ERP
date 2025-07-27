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


    public function bankFundFlowSummary(){
        // $qry = DB::table('pms.bank_accounts')
        // ->select(
        //     'name as acc_name',
        //     'number as acc_number',
        //     'bank_name',
        //     'type as acc_type',
        //     'chart_of_account_id as coa_id'
        // )
        // ->get()
        // ->keyBy('coa_id');
        // $collect = collect($qry)->pluck('coa_id')->unique();

        // $qry1 = DB::table('pms.entries as e')
        // ->join('pms.entry_items as ei', 'ei.entry_id', 'e.id')
        // ->where('e.date', '>', '2024-10-31')
        // ->whereIn('ei.chart_of_account_id', $collect)
        // ->select(
        //     'ei.chart_of_account_id as coa_id',
        //     'ei.amount',
        //     'ei.debit_credit'
        // )
        // ->groupBy(['coa_id', 'debit_credit'])
        // ->get()
        // ->keyBy('coa_id');

        // $coas = ChartOfAccount::whereIn('id', $collect)->select('id', 'name', 'code')->get()->keyBy('id');
        // $acc_types = [null, 'Current account', 'Savings account', 'Salary account', 'Fixed deposit account', 'Recurring deposit account', 'Margin account', 'ERQ account', 'DEG Loan Account', 'DEG Account', 'OD Account', 'Settlement Account'];
        // $arr = [];
        // foreach($qry as $k => $ftc){
        //     $arr[] = [
        //         'acc_type' => $acc_types[$ftc->acc_type],
        //         'acc_number' => $ftc->acc_number,
        //         'coa_code' => isset($coas[$k]) ? $coas[$k]->code : NULL,
        //         'coa_name' => isset($coas[$k]) ? $coas[$k]->name : NULL,
        //         'coa_id' => isset($qry1[$k]) ? $qry1[$k]->coa_id : NULL,
        //         'debit' => isset($qry1[$k]) && $qry1[$k]->debit_credit == 'D' ? $qry1[$k]->amount : 0,
        //         'credit' => isset($qry1[$k]) && $qry1[$k]->debit_credit == 'C' ? $qry1[$k]->amount : 0,
        //     ];
        // }
        // return $arr;

        $data['units'] = Unit::where('hr_unit_id', '<>', 5)->get();   
        return view('accounting.backend.pages.reports.bank-fund-flow-summary', compact('data'));
    }

    public function bankFundFlowSummaryData(Request $req){
        $unit_id = request()->has('unit_id') ? request()->unit_id : '';
        $from_date = request()->has('from_date') ? request()->from_date : '';
        $to_date = request()->has('to_date') ? request()->to_date : '';

        $qry = DB::table('pms.bank_accounts')
        ->when($unit_id, function($q) use($unit_id){
            $q->where('unit_id', $unit_id);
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
        $collect = collect($qry)->pluck('coa_id')->unique();

        $qry1 = DB::table('pms.entries as e')
        ->join('pms.entry_items as ei', 'ei.entry_id', 'e.id')
        ->where('e.date', '>', '2024-10-31')
        ->whereIn('ei.chart_of_account_id', $collect)
        ->when($unit_id, function($q) use($unit_id){
            $q->where('e.unit_id', $unit_id);
        })
        ->when($from_date && $to_date, function($q) use($from_date, $to_date){
            $q->whereBetween('e.date', [$from_date, $to_date]);
        })
        ->select(
            'ei.chart_of_account_id as coa_id',
            'ei.amount',
            'ei.debit_credit'
        )
        ->groupBy(['coa_id', 'debit_credit'])
        ->get()
        ->keyBy('coa_id');

        $coas = ChartOfAccount::whereIn('id', $collect)->select('id', 'name', 'code')->get()->keyBy('id');
        $acc_types = [null, 'Current account', 'Savings account', 'Salary account', 'Fixed deposit account', 'Recurring deposit account', 'Margin account', 'ERQ account', 'DEG Loan Account', 'DEG Account', 'OD Account', 'Settlement Account'];

        $arr['qry'] = [];
        foreach($qry as $k => $ftc){
            $arr['qry'][] = [
                'acc_type' => $acc_types[$ftc->acc_type],
                'acc_number' => $ftc->acc_number,
                'coa_code' => isset($coas[$k]) ? $coas[$k]->code : NULL,
                'coa_name' => isset($coas[$k]) ? $coas[$k]->name : NULL,
                'coa_id' => isset($qry1[$k]) ? $qry1[$k]->coa_id : NULL,
                'debit' => isset($qry1[$k]) && $qry1[$k]->debit_credit == 'D' ? $qry1[$k]->amount : 0,
                'credit' => isset($qry1[$k]) && $qry1[$k]->debit_credit == 'C' ? $qry1[$k]->amount : 0,
            ];
        }

        $arr['period'] = $to_date ? 'Period: '. date('M d, Y', strtotime($from_date)) . ' to ' . date('M d, Y', strtotime($to_date)) : ''; 
        $arr['get_unit'] = $unit_id ? Unit::where('hr_unit_id', $unit_id)->first() : '';   
        $arr['total_debit'] = collect($arr['qry'])->sum('debit');
        $arr['total_credit'] = collect($arr['qry'])->sum('credit');
        return $arr;
    }
}