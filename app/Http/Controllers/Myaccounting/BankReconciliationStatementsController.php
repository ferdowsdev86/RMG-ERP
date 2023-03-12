<?php

namespace App\Http\Controllers\Myaccounting;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use \App\Models\PmsModels\Accounts\BankAccount;
use \App\Models\PmsModels\Accounts\Entry;
use \App\Models\PmsModels\Accounts\EntryItem;
use \App\Models\PmsModels\Accounts\BankReconciliationStatement;

use App,DB;
use Illuminate\Support\Facades\Auth;

class BankReconciliationStatementsController extends Controller
{
    public function index()
    {
        $title = 'Bank Reconciliation Statements';
        
        try {
            $bankAccount = BankAccount::find(request()->get('bank_account_id'));
            $data = [
                'title' => $title,
                'bankAccounts' => BankAccount::all(),
                'statements' => BankReconciliationStatement::with([
                    'bankAccount.currency',
                    'creator'
                ])
                ->where('bank_account_id', request()->get('bank_account_id'))
                ->when(!empty(request()->get('from')) && strtotime(request()->get('from')) > 0, function($query){
                    return $query->where('date', '>=', request()->get('from'));
                })
                ->when(!empty(request()->get('to')) && strtotime(request()->get('to')) > 0, function($query){
                    return $query->where('date', '<=', request()->get('to'));
                })
                ->get()
            ];
            return view('accounting.backend.pages.bankReconciliationStatements.index', $data);
        }catch (\Throwable $th){
            return $this->backWithError($th->getMessage());
        }
    }

    public function show($id)
    {
        $statement = BankReconciliationStatement::findOrFail($id);
        $accounts = [isset($statement->bankAccount->chart_of_account_id) ? $statement->bankAccount->chart_of_account_id : 0];
        $title = 'BR Statement #'.$statement->code;
        
        try {
            return viewMPDF('accounting.backend.pages.bankReconciliationStatements.statement', [
                'title' => $title,
                'accounts' => $accounts,
                'statement' => $statement,
            ], $title, $title);
        }catch (\Throwable $th){
            return $this->backWithError($th->getMessage());
        }
    }
}
