<?php

namespace App\Http\Controllers\Myaccounting;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use \App\Models\PmsModels\Accounts\BankAccount;
use \App\Models\PmsModels\Accounts\Entry;
use \App\Models\PmsModels\Accounts\EntryItem;
use \App\Models\PmsModels\Accounts\BankReconciliationStatement;
use \App\User;

use App, DB, DataTables;
use Illuminate\Support\Facades\Auth;

class BankReconciliationStatementsController extends Controller
{
    public function headerColumns($value='')
    {
        return array(
            ['SL', 'SL'],
            ['reference', 'reference', 'text-center'],
            ['date', 'date', 'text-center'],
            ['currency', 'currency', 'text-center'],
            ['last_reconciled_balance', 'last_reconciled_balance', 'text-right'],
            ['bank_interest_earned', 'bank_interest_earned', 'text-right'],
            ['reconciling_amount', 'reconciling_amount', 'text-right'],
            ['bank_charges', 'bank_charges', 'text-right'],
            ['by', 'by', 'text-center'],
            ['at', 'at', 'text-center'],
        );
    }

    public function index()
    {
        try {
            $bankAccount = BankAccount::find(request()->get('bank_account_id'));

            if (request()->ajax()) {
                $statements = BankReconciliationStatement::with([
                    'bankAccount.currency',
                    'creator'
                ])
                ->where('bank_account_id', request()->get('bank_account_id'))
                ->when(!empty(request()->get('from')) && strtotime(request()->get('from')) > 0, function($query){
                    return $query->where('date', '>=', request()->get('from'));
                })
                ->when(!empty(request()->get('to')) && strtotime(request()->get('to')) > 0, function($query){
                    return $query->where('date', '<=', request()->get('to'));
                });

                return DataTables::of($statements)
                    ->addIndexColumn()
                    ->addColumn('reference', function ($statement) {
                        return '<a href="'.url('accounting/bank-reconciliation-statements/'.$statement->id).'" target="_blank">'.$statement->code.'</a>';
                    })
                    ->filterColumn('reference', function ($query, $keyword) {
                        return $query->where('code', 'LIKE', '%' . $keyword . '%');
                    })
                    ->orderColumn('reference', function ($query, $order) {
                        return $query->orderby('code', $order);
                    })
                    ->addColumn('currency', function ($statement) {
                        return $statement->bankAccount->currency->code;
                    })
                    ->filterColumn('currency', function ($query, $keyword) {
                        return $query->whereHas('bankAccount.currency', function ($query) use ($keyword) {
                            $query->where('code', 'LIKE', '%' . $keyword . '%');
                        });
                    })
                    ->orderColumn('currency', function ($query, $order) {
                        return pleaseSortMe($query, $order, BankAccount::select('currencies.code')
                            ->join('currencies', 'currencies.id', '=', 'bank_accounts.currency_id')
                            ->whereColumn('bank_accounts.id', 'bank_reconciliation_statements.bank_account_id')
                            ->take(1)
                        );
                    })
                    ->addColumn('last_reconciled_balance', function ($statement) {
                        return systemMoneyFormat($statement->book_balance);
                    })
                    ->filterColumn('last_reconciled_balance', function ($query, $keyword) {
                        return $query->where('book_balance', 'LIKE', '%' . $keyword . '%');
                    })
                    ->orderColumn('last_reconciled_balance', function ($query, $order) {
                        return $query->orderby('book_balance', $order);
                    })
                    ->addColumn('closing_balance', function ($statement) {
                        return systemMoneyFormat($statement->book_balance);
                    })
                    ->filterColumn('closing_balance', function ($query, $keyword) {
                        return $query->where('book_balance', 'LIKE', '%' . $keyword . '%');
                    })
                    ->orderColumn('closing_balance', function ($query, $order) {
                        return $query->orderby('book_balance', $order);
                    })
                    ->addColumn('by', function ($statement) {
                        return $statement->creator ? $statement->creator->name.' ('.$statement->creator->phone.')' : '';
                    })
                    ->filterColumn('by', function ($query, $keyword) {
                        return $query->whereHas('creator', function ($query) use ($keyword) {
                            $query->where('name', 'LIKE', '%' . $keyword . '%')
                                  ->orWhere('phone', 'LIKE', '%' . $keyword . '%');
                        });
                    })
                    ->orderColumn('by', function ($query, $order) {
                        return pleaseSortMe($query, $order, User::select('users.name')
                            ->whereColumn('users.id', 'entry_items.created_by')
                            ->take(1)
                        );
                    })
                    ->addColumn('at', function ($statement) {
                        return date('Y-m-d g:i a', strtotime($statement->created_at));
                    })
                    ->filterColumn('by', function ($query, $keyword) {
                        return $query->where('created_at', 'LIKE', '%' . $keyword . '%');
                    })
                    ->orderColumn('by', function ($query, $order) {
                        return $query->orderby('created_at', $order);
                    })
                    ->editColumn('bank_interest_earned', function ($statement) {
                        return systemMoneyFormat($statement->bank_interest_earned);
                    })
                    ->editColumn('reconciling_amount', function ($statement) {
                        return systemMoneyFormat($statement->reconciling_amount);
                    })
                    ->editColumn('bank_charges', function ($statement) {
                        return systemMoneyFormat($statement->bank_charges);
                    })
                    ->editColumn('difference', function ($statement) {
                        return systemMoneyFormat($statement->difference);
                    })
                    ->rawColumns(['reference'])
                    ->toJson();
            }

            return view('accounting.backend.pages.bankReconciliationStatements.index', [
                'title' => 'Bank Reconciliation Statements',
                'bankAccounts' => BankAccount::all(),
                'accounts' => [isset($bankAccount->chart_of_account_id) ? $bankAccount->chart_of_account_id : 0, isset($bankAccount->bank_charges_account) ? $bankAccount->bank_charges_account : 0],
                'headerColumns' => $this->headerColumns()
            ]);
        } catch (\Throwable $th) {
            return $this->backWithError($th->getMessage());
        }
    }

    public function show($id)
    {
        $statement = BankReconciliationStatement::with([
            'bankAccount.currency'
        ])->findOrFail($id);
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
