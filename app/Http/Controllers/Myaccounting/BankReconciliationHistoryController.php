<?php

namespace App\Http\Controllers\Myaccounting;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use \App\Models\PmsModels\Accounts\BankAccount;
use \App\Models\PmsModels\Accounts\Entry;
use \App\Models\PmsModels\Accounts\EntryItem;

use App,DB;
use Illuminate\Support\Facades\Auth;

class BankReconciliationHistoryController extends Controller
{
    public function index()
    {
        $title = 'Bank Reconciliation History';
        
        try {
            $bankAccount = BankAccount::find(request()->get('bank_account_id'));
            $data = [
                'title' => $title,
                'bankAccounts' => BankAccount::all(),
                'accounts' => [isset($bankAccount->chart_of_account_id) ? $bankAccount->chart_of_account_id : 0, isset($bankAccount->bank_charges_account) ? $bankAccount->bank_charges_account : 0],
                'entryItems' => EntryItem::whereNotNull('reconciliation_date')
                ->whereIn('chart_of_account_id', [isset($bankAccount->chart_of_account_id) ? $bankAccount->chart_of_account_id : 0, isset($bankAccount->bank_charges_account) ? $bankAccount->bank_charges_account : 0])
                ->when(!empty(request()->get('from')) && strtotime(request()->get('from')) > 0, function($query){
                    return $query->where('reconciliation_date', '>=', request()->get('from'));
                })
                ->when(!empty(request()->get('to')) && strtotime(request()->get('to')) > 0, function($query){
                    return $query->where('reconciliation_date', '<=', request()->get('to'));
                })
                ->get()
            ];
            return view('accounting.backend.pages.reconcileBankAccount.history', $data);
        }catch (\Throwable $th){
            return $this->backWithError($th->getMessage());
        }
    }
}
