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

use \App\Models\PmsModels\Accounts\CurrencyType;
use \App\Models\PmsModels\Accounts\Currency;
use \App\Models\PmsModels\Accounts\ExchangeRate;

use App, DB;
use Illuminate\Support\Facades\Auth;

class LedgerEntriesController extends Controller
{
    public function index()
    {
        $title = 'Report - Ledger Entries';

        $chart_of_account_id = request()->has('chart_of_account_id') ? request()->get('chart_of_account_id') : 0;
        $currency_id = request()->has('currency_id') ? request()->get('currency_id') : 0;
        $from = request()->has('from') ? request()->get('from') : date('Y-m-01');
        $to = request()->has('to') ? request()->get('to') : date('Y-m-t');

        try {
            $data = [
                'title' => $title,
                'chart_of_account_id' => $chart_of_account_id,
                'from' => $from,
                'to' => $to,
                'accountDefaultSettings' => accountDefaultSettings(),
                'account' => ChartOfAccount::find($chart_of_account_id),
                'currency' => Currency::find($currency_id),
                'currencyTypes' => CurrencyType::with(['currencies'])->get(),
                'entries' => Entry::with([
                    'entryType',
                    'items.chartOfAccount.accountGroup.accountClass',
                    'exchangeRate.currency',
                    'purchaseOrder.supplier',
                    'purchaseOrder.purchaseOrder.relQuotation.relSuppliers',
                ])
                ->whereBetween('date', [$from, $to])
                ->whereHas('items', function($query) use($chart_of_account_id){
                    return $query->where('chart_of_account_id', $chart_of_account_id);
                })
                ->get(),
            ];

            if(request()->has('report_type') && request()->get('report_type') == 'pdf'){
                return viewMPDF('accounting.backend.pages.reports.ledgerEntries.pdf', $data, $title, $title);
            }

            if(request()->has('report_type') && request()->get('report_type') == 'report'){
                return view('accounting.backend.pages.reports.ledgerEntries.report', $data);
            }

            return view('accounting.backend.pages.reports.ledgerEntries.index', $data);
        }catch (\Throwable $th){
            if(request()->has('report_type') && request()->get('report_type') == 'report'){
                return $th->getMessage();
            }
            
            return $this->backWithError($th->getMessage());
        }
    }
}
