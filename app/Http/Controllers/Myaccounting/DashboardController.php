<?php

namespace App\Http\Controllers\Myaccounting;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use \App\Models\PmsModels\Accounts\FiscalYear;
use \App\Models\PmsModels\Accounts\EntryType;
use \App\Models\PmsModels\Accounts\Tag;
use \App\Models\PmsModels\Accounts\ChartOfAccount;
use \App\Models\PmsModels\Accounts\Entry;
use \App\Models\PmsModels\Accounts\EntryItem;

use \App\Models\PmsModels\Accounts\BankAccount;
use \App\Models\PmsModels\Accounts\ChequeBook;
use \App\Models\PmsModels\Accounts\ChequeBookPage;
use App\Services\Finance\LTLService;
use App\Models\PmsModels\Accounts\LTL;
use App\Models\PmsModels\Accounts\LTLInstallment;
use Carbon\Carbon;
use App,DB;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        // $fiscalYear = getActiveFiscalYear();
        // $all = getAllGroupAndLedgers();
        // $types = EntryType::all();

        // $total_bank_dr = 0;
        // $total_bank_cr = 0;

        // $banks = DB::table('pms.bank_accounts as ba')
        //     ->join('hr_unit as u', 'u.hr_unit_id', 'ba.unit_id')
        //     ->join('bank as b', 'b.id', 'ba.bank_id')
        //     ->join('pms.entry_items as ei', 'ei.chart_of_account_id', 'ba.chart_of_account_id')
        //     ->select(                
        //         'b.bank_name as name',
        //         'ba.bank_name as bank_short_name',
        //         'ba.number',
        //         'ba.bank_id',
        //         'ba.chart_of_account_id as coa_id',
        //         'u.hr_unit_name as unit_fullname',
        //         'u.hr_unit_short_name as unit',
        //         'u.hr_unit_id as unit_id',
        //         DB::raw("sum(CASE WHEN ei.debit_credit = 'D' THEN amount ELSE 0 END) as dr"),
        //         DB::raw("sum(CASE WHEN ei.debit_credit = 'C' THEN amount ELSE 0 END) as cr")
        //     )
        //     ->whereIn('ba.bat_id', [1,3,4,6,7,11])
        //     ->groupBy('ei.chart_of_account_id')
        //     ->orderBy('u.hr_unit_short_name')
        //     ->get();
        // foreach($banks as $bank_i){
        //     $total_bank_dr += $bank_i->dr - $bank_i->cr > 0 ? $bank_i->dr - $bank_i->cr : 0;
        //     $total_bank_cr += $bank_i->dr - $bank_i->cr < 0 ? $bank_i->dr - $bank_i->cr : 0;
        // }

        // $ltls = DB::table('pms.ltl as ltl')
        //     ->join('pms.bank_accounts as ba', 'ltl.bank_id', 'ba.id')
        //     ->join('pms.ltl_draws as draw', 'draw.ltl_id', 'ltl.id')
        //     ->leftJoin('pms.ltl_installments as payment', 'payment.ltl_id', 'ltl.id')
        //     ->select(
        //         'ba.bank_name',
        //         DB::raw("sum(draw.draw_amount) as draw"),
        //         DB::raw("sum(case when payment.principal_journal_master_id IS NOT NULL then payment.principal else 0 end) as paid")
        //     )
        //     ->groupBy('ba.bank_name')
        //     ->get();

        // $stls = DB::table('pms.loans as stl')
        //     ->join('pms.bank_accounts as ba', 'stl.bank_account_id', 'ba.id')
        //     ->select(
        //         'ba.bank_name',
        //         DB::raw("sum(stl.principal) as principal")
        //     )
        //     ->groupBy('ba.bank_name')
        //     ->get();

        // $fdr = DB::table('pms.fdr')
        // ->join('pms.bank_accounts as ba', 'fdr.db_id', 'ba.id')
        // ->join('hr_unit as unit', 'unit.hr_unit_id', 'fdr.unit_id')
        // ->select(
        //     'ba.bank_name',
        //     'unit.hr_unit_short_name as unit',
        //     DB::raw("sum(fdr.amount) as amount")
        // )
        // ->groupBy('fdr.db_id')
        // ->get();

        try {
            return view('accounting.backend.pages.dashboard');
        }catch (\Throwable $th){
            return $this->backWithError($th->getMessage());
        }
    }

    public function getReceivableSummary(){
        // //account receivable - 289, 931
        $coa_ids = [289, 931];
        $ob = DB::table('pms.coa_opening_balances')->whereIn('coa_id', $coa_ids)->get();
        $dr_ob = collect($ob)->where('balance_type', 'D')->sum('amount');
        $cr_ob = collect($ob)->where('balance_type', 'C')->sum('amount');
        $entries_dr = DB::table('pms.entries as e')
        ->join('pms.entry_items as ei', 'ei.entry_id', 'e.id')
        ->where('e.date', '>', '2024-10-31')
        ->whereIn('ei.chart_of_account_id', $coa_ids)
        ->where('ei.debit_credit', 'D')
        ->sum('ei.amount');
        $entries_cr = DB::table('pms.entries as e')
        ->join('pms.entry_items as ei', 'ei.entry_id', 'e.id')
        ->where('e.date', '>', '2024-10-31')
        ->whereIn('ei.chart_of_account_id', $coa_ids)
        ->where('ei.debit_credit', 'C')
        ->sum('ei.amount');
        $acc_receivable = $dr_ob + $entries_dr - $cr_ob - $entries_cr;
        $data = [
            'acc_receivable' => $acc_receivable
        ];
        return $data;
    }

    public function getPayableSummary(){
        //account payable - 179,180,181,182
        $coa_ids = [179,180,181,182];
        $ob = DB::table('pms.coa_opening_balances')->whereIn('coa_id', $coa_ids)->get();
        $dr_ob = collect($ob)->where('balance_type', 'D')->sum('amount');
        $cr_ob = collect($ob)->where('balance_type', 'C')->sum('amount');
        $entries_dr = DB::table('pms.entries as e')
        ->join('pms.entry_items as ei', 'ei.entry_id', 'e.id')
        ->where('e.date', '>', '2024-10-31')
        ->whereIn('ei.chart_of_account_id', $coa_ids)
        ->where('ei.debit_credit', 'D')
        ->sum('ei.amount');
        $entries_cr = DB::table('pms.entries as e')
        ->join('pms.entry_items as ei', 'ei.entry_id', 'e.id')
        ->where('e.date', '>', '2024-10-31')
        ->whereIn('ei.chart_of_account_id', $coa_ids)
        ->where('ei.debit_credit', 'C')
        ->sum('ei.amount');
        $acc_payable = $dr_ob + $entries_dr - $cr_ob - $entries_cr;
        $data = [
            'acc_payable' => $acc_payable
        ];
        return $data;
    }

    public function getCashBalanceSummary(){
        //cash in hand
        $cunitscoas = [];
        foreach(get_cash_ledgers() as $unit){
            $cps = $unit->coas;
            foreach($cps as $coa){
                $cunitscoas[] = [
                    'coa_id'    => $coa->id,
                    'unit_id'   => $coa->unit_id
                ];
            }
        }

        $unit_arr['data'] = [];
        $from = date('Y-m-d');
        $fromDate = date('Y-m-d', strtotime($from.' +1 days'));
        foreach($cunitscoas as $ftc){
            $balance = unit_opening_balance($ftc['unit_id'], '', $fromDate, $ftc['coa_id'], 1)['opening_balance'];
            $unit_arr['data'][] = (object) [
                'amount' => $balance,
            ];
        }

        $cash_balance = collect($unit_arr['data'])->sum('amount');
        
        $data = [
            'cash_balance' => $cash_balance
        ];
        return $data;
    }

    public function getBankBalanceSummary(){
        //cash at bank
        $coa_ids = DB::table('pms.chart_of_accounts')->whereIn('account_group_id', [156, 157])->pluck('id');
        $cash_bank_ob = DB::table('pms.coa_opening_balances')->whereIn('coa_id', $coa_ids)->get();
        $bank_dr_ob = collect($cash_bank_ob)->where('balance_type', 'D')->sum('amount');
        $bank_cr_ob = collect($cash_bank_ob)->where('balance_type', 'C')->sum('amount');
        $bank_entries_dr = DB::table('pms.entries as e')
        ->join('pms.entry_items as ei', 'ei.entry_id', 'e.id')
        ->where('e.date', '>', '2024-10-31')
        ->whereIn('ei.chart_of_account_id', $coa_ids)
        ->where('ei.debit_credit', 'D')
        ->sum('ei.amount');
        $bank_entries_cr = DB::table('pms.entries as e')
        ->join('pms.entry_items as ei', 'ei.entry_id', 'e.id')
        ->where('e.date', '>', '2024-10-31')
        ->whereIn('ei.chart_of_account_id', $coa_ids)
        ->where('ei.debit_credit', 'C')
        ->sum('ei.amount');
        $bank_balance = $bank_dr_ob + $bank_entries_dr - $bank_cr_ob - $bank_entries_cr;
        $data = [
            'bank_balance' => $bank_balance
        ];
        return $data;
    }

    public function getCashBudgetSummary(){
        //cash budget - last 3 months
        $bank_n_hand_cash = [156,157,220,221,222];
        $budget_months = DB::table('pms.cash_budget_transfer')
            ->groupBy('month')
            ->orderBy('month', 'asc')
            ->get();
        $startDate = Carbon::parse('first day of July')->startOfDay(); // 2025-07-01
        $endDate = Carbon::now()->endOfDay();
        $entry_ids = DB::table('pms.entry_items as ei')
            ->join('pms.chart_of_accounts as coa', 'coa.id', '=', 'ei.chart_of_account_id')
            ->join('pms.entries as e', 'ei.entry_id', '=', 'e.id')
            ->where('ei.debit_credit', 'C')
            ->whereBetween('e.date', [$startDate, $endDate])
            ->whereIn('coa.account_group_id', $bank_n_hand_cash)
            ->pluck('ei.entry_id')
            ->unique();

        $cash_budget = DB::table('pms.chart_of_accounts as coa')
            ->leftJoin('pms.entry_items as ei', 'coa.id', '=', 'ei.chart_of_account_id')
            ->leftJoin('pms.entries as e', 'ei.entry_id', '=', 'e.id')
            ->leftJoin('pms.cost_centres as cc', 'cc.id', '=', 'ei.cost_centre_id')
            ->select([
                DB::raw("DATE_FORMAT(e.date, '%Y-%m') as month"), // group key: e.g., 2025-07
                DB::raw("SUM(CASE WHEN ei.debit_credit = 'D' THEN ei.amount ELSE 0 END) as credit")
            ])
            ->where('ei.debit_credit', 'D')
            ->whereIn('ei.entry_id', $entry_ids)
            ->where('coa.code', 'like', '50%')
            ->whereBetween('e.date', [$startDate, $endDate])
            ->groupBy(DB::raw("DATE_FORMAT(e.date, '%Y-%m')"))
            ->orderBy(DB::raw("DATE_FORMAT(e.date, '%Y-%m')"))
            ->get()
            ->keyBy('month');

        $budget_transfer = DB::table('pms.cash_budget_transfer')
            ->select(
                DB::raw("sum(approved_amount) as amount"),
                DB::raw("month")
            )
            ->groupBy('month')
            ->get()
            ->keyBy('month');

        $cash_budget_arr = [];
        foreach ($cash_budget as $k => $row) {
            $formattedMonth = Carbon::createFromFormat('Y-m', $row->month)->format('M y');
            $budget = 0;
            if(isset($budget_transfer[$k])){
                $budget = $budget_transfer[$k]->amount;
            }
            $cash_budget_arr[] = [
                'month' => $formattedMonth,
                'budget' => number_format($budget, 0),                
                'amount' => number_format($row->credit, 0),
                'balance' => number_format($budget - $row->credit, 0)
            ];
        }

        $data = [
            'cash_budget' => $cash_budget_arr,
        ];
        return $data;
    }

    public function getChequeNumber($bank_account_id)
    {
        $page = DB::table('pms.cheque_book_pages as cbp')
            ->join('pms.cheque_books as cb','cbp.cheque_book_id','cb.id')
            ->leftJoin('pms.cheque_registers as cr','cbp.id','cr.cheque_book_page_id')
            ->where('cb.bank_account_id',$bank_account_id)
            ->where('cbp.is_damaged','<>',1)
            ->whereNull('cr.id')
            ->select('cbp.*')
            ->orderBy('cbp.id','asc')
            ->first();

        // $page = ChequeBookPage::whereHas('chequeBook', function($query) use($bank_account_id){
        //     return $query->where('bank_account_id', $bank_account_id);
        // })
        // ->doesntHave('entries')
        // ->where('is_damaged', 0)
        // ->first();
        return $page ? $page->page_number : '';
    }

    public function approval(Request $request)
    {
        DB::beginTransaction();
        try{
            if($request->table == "account_groups"){
                $object = \App\Models\PmsModels\Accounts\AccountGroup::findOrFail($request->id);
            }elseif($request->table == "chart_of_accounts"){
                $object = \App\Models\PmsModels\Accounts\ChartOfAccount::findOrFail($request->id);
            }elseif($request->table == "bank_accounts"){
                $object = \App\Models\PmsModels\Accounts\BankAccount::findOrFail($request->id);
            }elseif($request->table == "entries"){
                $object = \App\Models\PmsModels\Accounts\Entry::findOrFail($request->id);
            }

            if(isset($object->id)){
                $field = $request->field;
                $object->$field = $request->value;

                if($request->table == "entries"){
                    if(auth()->user()->hasPermissionTo('transaction-review')){
                        $object->reviewed_by = auth()->user()->id;
                        $object->assessed_by = auth()->user()->id;
                    }

                    if(auth()->user()->hasPermissionTo('transaction-assessment')){
                        $object->assessed_by = auth()->user()->id;
                    }

                    if(auth()->user()->hasPermissionTo('transaction-approval')){
                        $object->approved_by = auth()->user()->id;
                    }
                }

                $object->save();

                if($object){
                    $this->approvalNotification($request, $object);
                    DB::commit();
                    return response()->json([
                        'success' => true,
                        'message' => "Status has been updated!"
                    ]);
                }
            }

            return response()->json([
                'success' => false,
                'message' => "Data not found!"
            ]);
        }catch (\Throwable $th){
            DB::rollback();
            return response()->json([
                'success' => false,
                'message' => $th->getMessage()
            ]);
        }
    }

    public function approvalNotification($request, $object)
    {
        if($request->field == 'is_reviewed'){
            $previous = \App\User::role('Accounts-Requester')->first();
            if(isset($previous->id)){
                $message = '<span class="notification-links" data-title="Reviewed">A '.$this->getNotifyModule($request, $object).' with code #'.$object->code.' has been '.ucwords($request->value).' in Review</span>';
                CreateOrUpdateNotification('', $previous->id, $message, 'unread', 'accounting-review');
            }

            if($request->value == 'approved'){
                $next = \App\User::role('Accounts-Assessment')->first();
                if(isset($next->id)){
                    $message = '<span class="notification-links" data-title="Waiting for Assessment">A New '.$this->getNotifyModule($request, $object).' with code #'.$object->code.' has been reviewed and waiting for assessment</span>';
                    CreateOrUpdateNotification('', $next->id, $message, 'unread', 'accounting-assessment');
                }
            }
        }elseif($request->field == 'is_assessed'){
            $previous = \App\User::role('Accounts-Reviewer')->first();
            if(isset($previous->id)){
                $message = '<span class="notification-links" data-title="Assessed">A '.$this->getNotifyModule($request, $object).' with code #'.$object->code.' has been '.ucwords($request->value).' in assessment</span>';
                CreateOrUpdateNotification('', $previous->id, $message, 'unread', 'accounting-assessment');
            }

            if($request->value == 'approved'){
                $next = \App\User::role('Accounts')->first();
                if(isset($next->id)){
                    $message = '<span class="notification-links" data-title="Waiting for Approval">A New '.$this->getNotifyModule($request, $object).' with code #'.$object->code.' has been assessed and waiting for approval</span>';
                    CreateOrUpdateNotification('', $next->id, $message, 'unread', 'accounting-approval');
                }
            }
        }elseif($request->field == 'is_approved'){
            $previous = \App\User::role('Accounts-Assessment')->first();
            if(isset($previous->id)){
                $message = '<span class="notification-links" data-title="Approval Completed">A '.$this->getNotifyModule($request, $object).' with code #'.$object->code.' has been '.ucwords($request->value).' in Approval</span>';
                CreateOrUpdateNotification('', $previous->id, $message, 'unread', 'accounting-approval');
            }
        }
    }

    public function getNotifyModule($request, $object)
    {
        if($request->table == "account_groups"){
            return "Account Group";
        }elseif($request->table == "chart_of_accounts"){
            return "Chart of Account";
        }elseif($request->table == "bank_accounts"){
            return "Bank Account";
        }elseif($request->table == "entries"){
            return ($object->entryType->name.' Entry');
        }
    }
}
