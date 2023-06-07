<?php

namespace App\Http\Controllers\Myaccounting;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use \App\Models\PmsModels\Accounts\BankAccount;
use \App\Models\PmsModels\Accounts\Entry;
use \App\Models\PmsModels\Accounts\EntryItem;
use \App\User;

use App, DB, DataTables;
use Illuminate\Support\Facades\Auth;

class BankReconciliationHistoryController extends Controller
{
    public function headerColumns($value='')
    {
        return array(
            ['SL', 'SL'],
            ['transaction_date', 'transaction_date', 'text-center'],
            ['receipt_number', 'receipt_number', 'text-center'],
            ['type', 'type', 'text-center'],
            ['source', 'source', 'text-center'],
            ['narration', 'narration', 'text-center'],
            ['currency', 'currency', 'text-center'],
            ['debit', 'debit', 'text-right'],
            ['credit', 'credit', 'text-right'],
            ['reconciliation_date', 'reconciliation_date', 'text-center'],
            ['by', 'by', 'text-center'],
            ['at', 'at', 'text-center'],
        );
    }

    public function index()
    {
        try {
            $bankAccount = BankAccount::find(request()->get('bank_account_id'));

            if (request()->ajax()) {
                $entryItems = EntryItem::with([
                    'editor',
                    'entry.entryType',
                    'entry.purchaseOrder',
                    'entry.exchangeRate.currency'
                ])
                ->whereNotNull('reconciliation_date')
                ->whereIn('chart_of_account_id', [isset($bankAccount->chart_of_account_id) ? $bankAccount->chart_of_account_id : 0, isset($bankAccount->bank_charges_account) ? $bankAccount->bank_charges_account : 0])
                ->when(!empty(request()->get('from')) && strtotime(request()->get('from')) > 0, function($query){
                    return $query->where('reconciliation_date', '>=', request()->get('from'));
                })
                ->when(!empty(request()->get('to')) && strtotime(request()->get('to')) > 0, function($query){
                    return $query->where('reconciliation_date', '<=', request()->get('to'));
                });

                return DataTables::of($entryItems)
                    ->addIndexColumn()
                    ->addColumn('transaction_date', function ($item) {
                        return $item->entry ? $item->entry->date : '';
                    })
                    ->filterColumn('transaction_date', function ($query, $keyword) {
                        return $query->whereHas('entry', function ($query) use ($keyword) {
                            $query->where('date', 'LIKE', '%' . $keyword . '%');
                        });
                    })
                    ->orderColumn('transaction_date', function ($query, $order) {
                        return pleaseSortMe($query, $order, Entry::select('entries.date')
                            ->whereColumn('entries.id', 'entry_items.entry_id')
                            ->take(1)
                        );
                    })
                    ->addColumn('receipt_number', function ($item) {
                        return $item->entry ? $item->entry->number : '';
                    })
                    ->filterColumn('receipt_number', function ($query, $keyword) {
                        return $query->whereHas('entry', function ($query) use ($keyword) {
                            $query->where('number', 'LIKE', '%' . $keyword . '%');
                        });
                    })
                    ->orderColumn('receipt_number', function ($query, $order) {
                        return pleaseSortMe($query, $order, Entry::select('entries.number')
                            ->whereColumn('entries.id', 'entry_items.entry_id')
                            ->take(1)
                        );
                    })
                    ->addColumn('type', function ($item) {
                        return $item->entry ? $item->entry->entryType ? $item->entry->entryType->name : '' : '';
                    })
                    ->filterColumn('type', function ($query, $keyword) {
                        return $query->whereHas('entry.entryType', function ($query) use ($keyword) {
                            $query->where('name', 'LIKE', '%' . $keyword . '%');
                        });
                    })
                    ->orderColumn('type', function ($query, $order) {
                        return pleaseSortMe($query, $order, Entry::select('entry_types.name')
                            ->join('entry_types', 'entry_types.id', '=', 'entries.entry_type_id')
                            ->whereColumn('entries.id', 'entry_items.entry_id')
                            ->take(1)
                        );
                    })
                    ->addColumn('source', function ($item) {
                        return $item->entry ? $item->entry->purchaseOrder ? ucwords(str_replace('-', ' ', $item->entry->purchaseOrder->type)) : '' : '';
                    })
                    ->filterColumn('source', function ($query, $keyword) {
                        return $query->whereHas('entry.purchaseOrder', function ($query) use ($keyword) {
                            $query->where('type', 'LIKE', '%' . $keyword . '%');
                        });
                    })
                    ->orderColumn('source', function ($query, $order) {
                        return pleaseSortMe($query, $order, Entry::select('purchase_order_entries.type')
                            ->join('purchase_order_entries', 'purchase_order_entries.entry_id', '=', 'entries.id')
                            ->whereColumn('entries.id', 'entry_items.entry_id')
                            ->take(1)
                        );
                    })
                    ->addColumn('currency', function ($item) {
                        return $item->entry ? $item->entry->exchangeRate ? $item->entry->exchangeRate->currency ? $item->entry->exchangeRate->currency->code : '' : '' : '';
                    })
                    ->filterColumn('currency', function ($query, $keyword) {
                        return $query->whereHas('entry.exchangeRate.currency', function ($query) use ($keyword) {
                            $query->where('code', 'LIKE', '%' . $keyword . '%');
                        });
                    })
                    ->orderColumn('currency', function ($query, $order) {
                        return pleaseSortMe($query, $order, Entry::select('currencies.code')
                            ->join('currencies', 'currencies.id', '=', 'exchang_rates.currency_id')
                            ->join('exchang_rates', 'exchang_rates.id', '=', 'entries.exchange_rate_id')
                            ->whereColumn('entries.id', 'entry_items.entry_id')
                            ->take(1)
                        );
                    })
                    ->addColumn('debit', function ($item) {
                        return $item->debit_credit == 'D' ? systemMoneyFormat($item->amount) : '';
                    })
                    ->filterColumn('debit', function ($query, $keyword) {
                        return $query->where('amount', 'LIKE', '%' . $keyword . '%');
                    })
                    ->orderColumn('debit', function ($query, $order) {
                        return $query->orderby('amount', $order);
                    })
                    ->addColumn('credit', function ($item) {
                        return $item->debit_credit == 'C' ? systemMoneyFormat($item->amount) : '';
                    })
                    ->filterColumn('credit', function ($query, $keyword) {
                        return $query->where('amount', 'LIKE', '%' . $keyword . '%');
                    })
                    ->orderColumn('credit', function ($query, $order) {
                        return $query->orderby('amount', $order);
                    })
                    ->addColumn('by', function ($item) {
                        return $item->editor ? $item->editor->name.' ('.$item->editor->phone.')' : '';
                    })
                    ->filterColumn('by', function ($query, $keyword) {
                        return $query->whereHas('editor', function ($query) use ($keyword) {
                            $query->where('name', 'LIKE', '%' . $keyword . '%')
                                  ->orWhere('phone', 'LIKE', '%' . $keyword . '%');
                        });
                    })
                    ->orderColumn('by', function ($query, $order) {
                        return pleaseSortMe($query, $order, User::select('users.name')
                            ->whereColumn('users.id', 'entry_items.updated_by')
                            ->take(1)
                        );
                    })
                    ->addColumn('at', function ($item) {
                        return date('Y-m-d g:i a', strtotime($item->updated_at));
                    })
                    ->filterColumn('by', function ($query, $keyword) {
                        return $query->where('updated_at', 'LIKE', '%' . $keyword . '%');
                    })
                    ->orderColumn('by', function ($query, $order) {
                        return $query->orderby('updated_at', $order);
                    })
                    ->rawColumns([])
                    ->toJson();
            }

            return view('accounting.backend.pages.reconcileBankAccount.history', [
                'title' => 'Bank Reconciliation History',
                'bankAccounts' => BankAccount::all(),
                'accounts' => [isset($bankAccount->chart_of_account_id) ? $bankAccount->chart_of_account_id : 0, isset($bankAccount->bank_charges_account) ? $bankAccount->bank_charges_account : 0],
                'headerColumns' => $this->headerColumns()
            ]);
        } catch (\Throwable $th) {
            return $this->backWithError($th->getMessage());
        }
    }
}
