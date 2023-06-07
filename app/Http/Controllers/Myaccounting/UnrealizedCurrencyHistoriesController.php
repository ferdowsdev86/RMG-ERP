<?php

namespace App\Http\Controllers\Myaccounting;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use \App\Models\PmsModels\Accounts\ChartOfAccount;
use \App\Models\PmsModels\Accounts\UnrealizedCurrencyEventSetting;
use \App\Models\PmsModels\Accounts\UnrealizedCurrencyEvent;
use \App\Models\PmsModels\Accounts\UnrealizedCurrencyEventLedger;

use \App\Models\PmsModels\Accounts\Currency;
use \App\Models\PmsModels\Accounts\ExchangeRate;
use \App\Models\PmsModels\Accounts\EntryItem;

use \App\Models\PmsModels\Suppliers;
use \App\Models\PmsModels\SupplierPayment;

use \App\User;

use App, DB, DataTables;
use Illuminate\Support\Facades\Auth;

class UnrealizedCurrencyHistoriesController extends Controller
{
    public function headerColumns($value='')
    {
        return array(
            ['SL', 'SL'], 
            ['reference', 'reference', 'text-center'],
            ['run_date', 'run_date', 'text-center'],
            ['reversal_date', 'reversal_date', 'text-center'],
            ['payables', 'payables', 'text-center'],
            ['receivables', 'receivables', 'text-center'],
            ['processed_by', 'processed_by', 'text-center'],
            ['processed_at', 'processed_at', 'text-center'],
        );
    }

    public function index()
    {
        try {
            if (request()->ajax()) {
                $events = UnrealizedCurrencyEvent::with([
                    'ledgers', 'creator'
                ])
                ->when(!datatableOrdering(), function($query){
                    return $query->orderby('id', 'desc');
                });

                return DataTables::of($events)
                ->addIndexColumn()
                ->addColumn('reference', function($event){
                    return '<a class="text-primary" onclick="showLedgers($(this))" data-id="'.$event->id.'" data-reference="'.$event->reference.'">'.$event->reference.'</a>';
                })
                ->addColumn('payables', function($event){
                    return $event->payable == 1 ? '<a class="btn btn-xs btn-primary">Yes</a>' : '';
                })
                ->addColumn('receivables', function($event){
                    return $event->receivable == 1 ? '<a class="btn btn-xs btn-primary">Yes</a>' : '';
                })
                ->addColumn('processed_by', function($event){
                    return $event->creator ? $event->creator->name : '';
                })
                ->filterColumn('processed_by', function($query, $keyword){
                    return $query->whereHas('creator', function($query) use($keyword){
                        return $query->where('name', 'LIKE', '%'.$keyword.'%');
                    });
                })
                ->orderColumn('debit_ledger', function ($query, $order) {
                    return pleaseSortMe($query, $order, User::select('users.name')
                        ->whereColumn('users.id', 'unrealized_currency_events.created_by')
                    );
                })
                ->addColumn('processed_at', function($event){
                    return date('Y-m-d g:i a', strtotime($event->created_at));
                })
                ->rawColumns(['reference', 'payables', 'receivables'])
                ->make(true);
            }

            return view('accounting.backend.pages.unrealizedCurrencyEvaluation.histories', [
                'title' => 'Unrealized Currency Events',
                'headerColumns' => $this->headerColumns()
            ]);
        }catch (\Throwable $th){
            return $this->backWithError($th->getMessage());
        }
    }

    public function show($id)
    {
        try{
            return view('accounting.backend.pages.unrealizedCurrencyEvaluation.ledgers', [
                'event' => UnrealizedCurrencyEvent::with([
                    'ledgers.chartOfAccount',
                    'ledgers.transactionCurrency',
                    'ledgers.reportingCurrency',
                ])->findOrFail($id)
            ]);
        }catch (\Throwable $th){
            return $th->getMessage();
        }
    }
}
