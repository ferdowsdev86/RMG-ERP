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

use App,DB;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {

        $title = 'Accounting Dashboard';
        $fiscalYear = getActiveFiscalYear();
        $all = getAllGroupAndLedgers();
        $types = EntryType::all();

        $total_bank_dr = 0;
        $total_bank_cr = 0;

        $banks = DB::table('pms.bank_accounts as ba')
            ->join('hr_unit as u', 'u.hr_unit_id', 'ba.unit_id')
            ->join('bank as b', 'b.id', 'ba.bank_id')
            ->join('pms.entry_items as ei', 'ei.chart_of_account_id', 'ba.chart_of_account_id')
            ->select(                
                'b.bank_name as name',
                'ba.bank_name as bank_short_name',
                'ba.number',
                'ba.bank_id',
                'ba.chart_of_account_id as coa_id',
                'u.hr_unit_name as unit_fullname',
                'u.hr_unit_short_name as unit',
                'u.hr_unit_id as unit_id',
                DB::raw("sum(CASE WHEN ei.debit_credit = 'D' THEN amount ELSE 0 END) as dr"),
                DB::raw("sum(CASE WHEN ei.debit_credit = 'C' THEN amount ELSE 0 END) as cr")
            )
            ->whereIn('ba.bat_id', [1,3,4,6,7,11])
            ->groupBy('ei.chart_of_account_id')
            ->orderBy('u.hr_unit_short_name')
            ->get();
        foreach($banks as $bank_i){
            $total_bank_dr += $bank_i->dr - $bank_i->cr > 0 ? $bank_i->dr - $bank_i->cr : 0;
            $total_bank_cr += $bank_i->dr - $bank_i->cr < 0 ? $bank_i->dr - $bank_i->cr : 0;
        }

        $ltls = DB::table('pms.ltl as ltl')
            ->join('pms.bank_accounts as ba', 'ltl.bank_id', 'ba.id')
            ->join('pms.ltl_draws as draw', 'draw.ltl_id', 'ltl.id')
            ->leftJoin('pms.ltl_installments as payment', 'payment.ltl_id', 'ltl.id')
            ->select(
                'ba.bank_name',
                DB::raw("sum(draw.draw_amount) as draw"),
                DB::raw("sum(case when payment.principal_journal_master_id IS NOT NULL then payment.principal else 0 end) as paid")
            )
            ->groupBy('ba.bank_name')
            ->get();

        $stls = DB::table('pms.loans as stl')
            ->join('pms.bank_accounts as ba', 'stl.bank_account_id', 'ba.id')
            ->select(
                'ba.bank_name',
                DB::raw("sum(stl.principal) as principal")
            )
            ->groupBy('ba.bank_name')
            ->get();

        $fdr = DB::table('pms.fdr')
        ->join('pms.bank_accounts as ba', 'fdr.db_id', 'ba.id')
        ->join('hr_unit as unit', 'unit.hr_unit_id', 'fdr.unit_id')
        ->select(
            'ba.bank_name',
            'unit.hr_unit_short_name as unit',
            DB::raw("sum(fdr.amount) as amount")
        )
        ->groupBy('fdr.db_id')
        ->get();

        try {
            $data = [
                'title' => $title,
                'banks' => $banks,
                'total_bank_dr' => number_format($total_bank_dr),
                'total_bank_cr' => number_format(-$total_bank_cr),
                'fdr' => $fdr,
                'total_fdr_deposit' => $fdr->sum('amount'),
                'stls' => $stls,
                'total_stl' => $stls->sum('principal'),
                'ltls' => $ltls,
                'total_ltl' => $ltls->sum('draw - paid')
                // 'typeWiseEntries' => [
                //     'overall' => typeWiseEntries(false, false, $types),
                //     'this-month' => typeWiseEntries(date('Y-m-01'), date('Y-m-t'), $types),
                //     'current-fiscal-year' => typeWiseEntries(date('Y-m-d', strtotime($fiscalYear->start)), date('Y-m-d', strtotime($fiscalYear->end)), $types),
                // ],
                // 'entryTypes' => $types,
                // 'incomes' => classWiseBalance(date('Y-m-01'), date('Y-m-t'), 3, $all),
                // 'expenses' => classWiseBalance(date('Y-m-01'), date('Y-m-t'), 4, $all),
                // 'balances' => balances($all),
            ];
            return view('accounting.backend.pages.dashboard', $data);
        }catch (\Throwable $th){
            return $this->backWithError($th->getMessage());
        }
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
