<?php

namespace App\Http\Controllers\Myaccounting;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use \App\Models\PmsModels\Accounts\Company;
use \App\Models\PmsModels\Accounts\CostCentre;
use \App\Models\PmsModels\Accounts\FiscalYear;
use \App\Models\PmsModels\Accounts\EntryType;
use \App\Models\PmsModels\Accounts\Tag;
use \App\Models\PmsModels\Accounts\ChartOfAccount;
use \App\Models\PmsModels\Accounts\Entry;
use \App\Models\PmsModels\Accounts\EntryItem;
use \App\Models\PmsModels\Suppliers;
use \App\Models\PmsModels\Purchase\PurchaseOrder;
use \App\Models\PmsModels\Grn\GoodsReceivedItemStockIn;
use \App\Models\PmsModels\SupplierPayment;
use \App\Models\PmsModels\SupplierLedgers;
use \App\Models\PmsModels\Accounts\BankAccount;
use \App\Models\PmsModels\Accounts\AdvanceCategory;
use \App\Models\PmsModels\Purchase\PurchaseOrderEntry;

use \App\Models\PmsModels\Accounts\CurrencyType;
use \App\Models\PmsModels\Accounts\Currency;
use \App\Models\PmsModels\Accounts\ExchangeRate;

use App, DB, DataTables;
use Illuminate\Support\Facades\Auth;

class ChequeRegisterController extends Controller
{
    public function headerColumns($value='')
    {
        return array(
            ['SL', 'SL'], 
            ['bank_account', 'bank_account', 'text-center'],
            ['date', 'date', 'text-center'],
            ['receipt', 'receipt', 'text-center'],
            ['source', 'source', 'text-center'],
            ['cheque_number', 'cheque_number', 'text-center'],
            ['currency', 'currency', 'text-center'], 
            ['debit', 'debit', 'text-right'],
            ['credit', 'credit', 'text-right'],
            ['options', 'options', 'text-center','width:15%']
        );
    }

    public function index()
    {
        try {
            $entries = Entry::with([
                'purchaseOrder',
                'exchangeRate.currency',
                'items.chartOfAccount.bankAccounts',
                'entryType'
            ])
            ->has('items.chartOfAccount.bankAccounts')
            ->when(!datatableOrdering(), function($query){
                return $query->orderby('id', 'desc');
            });

            if (request()->ajax()) {
                return DataTables::of($entries)
                ->addIndexColumn()
                ->addColumn('bank_account', function($entry){
                    $banks = [];
                    if($entry->items->count() > 0){
                        foreach($entry->items as $key => $item){
                            if($item->chartOfAccount->bankAccounts->count() > 0){
                                foreach($item->chartOfAccount->bankAccounts as $key => $bankAccount){
                                    array_push($banks, '['.$bankAccount->number.'] '.$bankAccount->name.' ('.$bankAccount->bank_name.')');
                                }
                            }
                        }
                    }

                    return implode(', ', $banks);
                })
                ->filterColumn('bank_account', function ($query, $keyword) {
                    return $query->whereHas('items.chartOfAccount.bankAccounts', function($query) use($keyword){
                        return $query->where(function($query) use($keyword){
                            return $query->where('number', 'LIKE', '%'.$keyword.'%')
                            ->orWhere('name', 'LIKE', '%'.$keyword.'%')
                            ->orWhere('bank_name', 'LIKE', '%'.$keyword.'%');
                        });
                    });
                })
                ->orderColumn('bank_account', function ($query, $order) {
                    return pleaseSortMe($query, $order, EntryItem::select('bank_accounts.number')
                        ->join('bank_accounts', 'bank_accounts.chart_of_account_id', '=', 'chart_of_accounts.id')
                        ->join('chart_of_accounts', 'chart_of_accounts.id', '=', 'entry_items.chart_of_account_id')
                        ->whereColumn('entry_items.entry_id', 'entries.id')
                        ->take(1)
                    );
                })
                ->addColumn('receipt', function($entry){
                    return  $entry->number;
                })
                ->filterColumn('receipt', function ($query, $keyword) {
                    return $query->where('number', 'LIKE', '%'.$keyword.'%');
                })
                ->orderColumn('receipt', function ($query, $order) {
                    return $query->orderby('number', $order);
                })
                ->addColumn('type', function($entry){
                    return $entry->entryType->name;
                })
                ->filterColumn('type', function ($query, $keyword) {
                    return $query->whereHas('entryType', function ($query) use($keyword) {
                        $query->where('name', 'LIKE', '%'.$keyword.'%');
                    });
                })
                ->orderColumn('type', function ($query, $order) {
                    return pleaseSortMe($query, $order, EntryType::select('entry_types.name')
                        ->whereColumn('entry_types.id', 'entries.entry_type_id')
                        ->take(1)
                    );
                })
                ->addColumn('source', function($entry){
                    return $entry->purchaseOrder ? ucwords(str_replace('-', ' ', $entry->purchaseOrder->type)) : $entry->notes;
                })
                ->filterColumn('source', function ($query, $keyword) {
                    return $query->where(function($query) use($keyword){
                        return $query->where(function($query) use($keyword){
                            return $query->whereHas('purchaseOrder', function ($query) use($keyword) {
                                $query->where('type', 'LIKE', '%'.$keyword.'%');
                            });
                        })
                        ->orWhere(function($query) use($keyword){
                            return $query->where('notes', 'LIKE', '%'.$keyword.'%');
                        });
                    });
                })
                ->orderColumn('source', function ($query, $order) {
                    return pleaseSortMe($query, $order, PurchaseOrderEntry::select('purchase_order_entries.type')
                        ->whereColumn('purchase_order_entries.entry_id', 'entries.id')->take(1)
                    );
                })
                ->addColumn('cheque_number', function($entry){
                    return $entry->purchaseOrder ? ucwords(str_replace('-', ' ', $entry->purchaseOrder->type)) : $entry->notes;
                })
                ->filterColumn('cheque_number', function ($query, $keyword) {
                    return $query->where(function($query) use($keyword){
                        return $query->where(function($query) use($keyword){
                            return $query->whereHas('purchaseOrder', function ($query) use($keyword) {
                                $query->where('type', 'LIKE', '%'.$keyword.'%');
                            });
                        })
                        ->orWhere(function($query) use($keyword){
                            return $query->where('notes', 'LIKE', '%'.$keyword.'%');
                        });
                    });
                })
                ->orderColumn('cheque_number', function ($query, $order) {
                    return pleaseSortMe($query, $order, PurchaseOrderEntry::select('purchase_order_entries.type')
                        ->whereColumn('purchase_order_entries.entry_id', 'entries.id')->take(1)
                    );
                })
                ->addColumn('currency', function($entry){
                    return $entry->exchangeRate ? $entry->exchangeRate->currency->code : '';
                })
                ->filterColumn('currency', function ($query, $keyword) {
                    return $query->whereHas('exchangeRate.currency', function ($query) use($keyword) {
                        $query->where('code', 'LIKE', '%'.$keyword.'%');
                    });
                })
                ->orderColumn('currency', function ($query, $order) {
                    return pleaseSortMe($query, $order, ExchangeRate::select('currencies.code')
                        ->join('currencies', 'currencies.id', '=', 'exchange_rates.currency_id')
                        ->whereColumn('exchange_rates.id', 'entries.exchange_rate_id')
                        ->take(1)
                    );
                })
                ->addColumn('options', function($entry){
                    $actions = view('accounting.backend.pages.approval-stage',[
                        'object' => $entry
                    ])->render();

                    $actions .= view('accounting.backend.pages.approval',[
                        'object' => $entry,
                        'table' => 'entries'
                    ])->render();

                    if(auth()->user()->hasPermissionTo('entry-view')){
                        $actions .= '<a class="btn btn-xs btn-primary mt-1 mb-1" target="_blank" href="'.url('accounting/entries/'.$entry->id).'"><i class="lar la-eye"></i>&nbsp;Transactions</a>';
                    }

                    return $actions;
                })
                ->rawColumns(['options'])
                ->make(true);
            }

            return view('accounting.backend.pages.chequeRegister.index', [
                'title' => 'Cheque Register',
                'headerColumns' => $this->headerColumns()
            ]);
        }catch (\Throwable $th){
            return $this->backWithError($th->getMessage());
        }
    }
}
