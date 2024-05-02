<?php

namespace App\Http\Controllers\Myaccounting;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use \App\Models\PmsModels\Accounts\Company;
use \App\Models\PmsModels\Accounts\FiscalYear;
use \App\Models\PmsModels\Accounts\EntryType;
use \App\Models\PmsModels\Accounts\Tag;
use \App\Models\PmsModels\Accounts\AccountGroup;
use \App\Models\PmsModels\Accounts\ChartOfAccount;
use \App\Models\PmsModels\Accounts\Entry;
use \App\Models\PmsModels\Accounts\EntryItem;

use \App\Models\PmsModels\Accounts\FiscalYearClosing;
use \App\Models\PmsModels\Accounts\FiscalYearClosingLedger;

use \App\Models\PmsModels\Accounts\CurrencyType;
use \App\Models\PmsModels\Accounts\Currency;
use \App\Models\PmsModels\Accounts\ExchangeRate;

use App, DB;
use Illuminate\Support\Facades\Auth;

class TrialBalanceControllerCopy extends Controller
{
    public function __construct()
    {
        ini_set('zlib.output_compression', 1);
        ini_set('max_execution_time', 3000);
    }

    public function index()
    {
        $title = 'Report - Trial Balance';
        try {
            $fiscalYear = getActiveFiscalYear();
            $accountDefaultSettings = accountDefaultSettings();

            $trialBalance = '';
            if(request()->has('report_type')){
                $currency_id = request()->has('currency_id') ? request()->get('currency_id') : 0;
                $fiscalYear = FiscalYear::findOrFail(request()->get('fiscal_year_id'));
                $all = getAllGroupAndLedgers();

                $entryItems = EntryItem::with([
                    'entry.exchangeRate'
                ])
                ->whereHas('entry', function($query) use($fiscalYear){
                    return $query->where('date', '>=', $fiscalYear->start);
                })
                ->whereHas('entry', function($query) use($fiscalYear){
                    return $query->where('date', '<=', $fiscalYear->end);
                })
                ->whereHas('entry', function($query){
                    return $query->where('fiscal_year_id', request()->get('fiscal_year_id'));
                })
                ->whereHas('costCentre', function($query){
                    return $query->where('company_id', request()->get('company_id'));
                })
                ->get();
                $carryForwarded = FiscalYearClosingLedger::with([
                    'fiscalYearClosing.exchangeRate',
                    'chartOfAccount'
                ])
                ->whereHas('FiscalYearClosing', function($query) use($fiscalYear){
                    return $query->where('to_fiscal_year_id', $fiscalYear->id);
                })->get();



                $exchangeRates = ExchangeRate::where('currency_id', '!=', $currency_id)
                ->whereHas('entries.items', function($query) use($entryItems){
                    return $query->whereIn('id', $entryItems->pluck('id')->toArray());
                })
                ->get();

                $groupWise = false;
                if($groupWise){
                    $groups = AccountGroup::doesntHave('parent')->get();
                    if($groups->count() > 0){
                        foreach($groups as $key => $group){
                            $trialBalance .= trialbalance($group, request()->get('from'), request()->get('to'), $currency_id, 0, !(request()->has('report_type') && request()->get('report_type') == 'pdf'), $exchangeRates, $entryItems, $all, request()->get('company_id'), request()->get('fiscal_year_id'), $carryForwarded);
                        }
                    }
                }else{
                    $accounts = ChartOfAccount::with([
                        'accountGroup.accountClass',
                        'exchangeRate'
                    ])->orderBy('code', 'asc')->get();
                    $balances = [];
                    if($accounts->count() > 0){
                        foreach($accounts as $key => $account){
                            $trialbalanceLedger = trialbalanceLedger($account, request()->get('from'), request()->get('to'), $currency_id, !(request()->has('report_type') && request()->get('report_type') == 'pdf'), $exchangeRates, $entryItems, $all, request()->get('company_id'), request()->get('fiscal_year_id'), $carryForwarded);
                            $trialBalance .= $trialbalanceLedger['data'];

                            $balances['opening_balance'][] = $trialbalanceLedger['balance']['opening_balance'];
                            $balances['debit'][] = $trialbalanceLedger['balance']['debit'];
                            $balances['credit'][] = $trialbalanceLedger['balance']['credit'];
                            $balances['balance'][] = $trialbalanceLedger['balance']['balance'];
                        }

                        $trialBalance .= '<tr>
                            <td colspan="2"><strong>Total:</strong></td>
                            <td class="opening_balance_column" style="text-align: right"><strong>'.systemMoneyFormat(array_sum($balances['opening_balance'])).'</strong></td>
                            <td class="debit_column" style="text-align: right"><strong>'.systemMoneyFormat(array_sum($balances['debit'])).'</strong></td>
                            <td class="credit_column" style="text-align: right"><strong>'.systemMoneyFormat(array_sum($balances['credit'])).'</strong></td>
                            <td class="closing_balance_column" style="text-align: right"><strong>'.systemMoneyFormat(array_sum($balances['balance'])).'</strong></td>
                        </tr>';
                    }
                }
            }

            $data = [
                'title' => $title,
                'fiscalYear' => $fiscalYear,
                'accountDefaultSettings' => $accountDefaultSettings,
                'companies' => Company::has('costCentres')->get(),
                'fiscalYears' => FiscalYear::all(),
                'currencyTypes' => CurrencyType::with(['currencies'])->get(),
                'currency' => Currency::find(request()->get('currency_id')),
                'trialBalance' => $trialBalance,
            ];

            if(request()->has('report_type') && request()->get('report_type') == 'pdf'){
                return viewMPDF('accounting.backend.pages.reports.trialBalance.pdf', $data, $title, $title);
            }

            if(request()->has('report_type') && request()->get('report_type') == 'report'){
                return view('accounting.backend.pages.reports.trialBalance.report', $data);
            }

            return view('accounting.backend.pages.reports.trialBalance.index', $data);
        }catch (\Throwable $th){
            if(request()->has('report_type') && request()->get('report_type') == 'report'){
                return $th->getMessage();
            }

            return $this->backWithError($th->getMessage());
        }
    }

    public function onlyWithClosingBalance()
    {
        $title = 'Report - Trial Balance (Balance)';

        try {
            $fiscalYear = getActiveFiscalYear();
            $accountDefaultSettings = accountDefaultSettings();

            $trialBalance = '';
            if(request()->has('report_type')){
                $currency_id = request()->has('currency_id') ? request()->get('currency_id') : 0;
                $fiscalYear = FiscalYear::findOrFail(request()->get('fiscal_year_id'));
                $all = getAllGroupAndLedgers();

                $entryItems = EntryItem::with([
                    'entry.exchangeRate'
                ])
                ->whereHas('entry', function($query) use($fiscalYear){
                    return $query->where('date', '>=', $fiscalYear->start);
                })
                ->whereHas('entry', function($query) use($fiscalYear){
                    return $query->where('date', '<=', $fiscalYear->end);
                })
                ->whereHas('entry', function($query){
                    return $query->where('fiscal_year_id', request()->get('fiscal_year_id'));
                })
                ->whereHas('costCentre', function($query){
                    return $query->where('company_id', request()->get('company_id'));
                })
                ->get();

                $carryForwarded = FiscalYearClosingLedger::with([
                    'fiscalYearClosing.exchangeRate',
                    'chartOfAccount'
                ])
                ->whereHas('FiscalYearClosing', function($query) use($fiscalYear){
                    return $query->where('to_fiscal_year_id', $fiscalYear->id);
                })->get();

                $exchangeRates = ExchangeRate::where('currency_id', '!=', $currency_id)
                ->whereHas('entries.items', function($query) use($entryItems){
                    return $query->whereIn('id', $entryItems->pluck('id')->toArray());
                })
                ->get();

                $groupWise = false;
                if($groupWise){
                    $groups = AccountGroup::doesntHave('parent')->get();
                    if($groups->count() > 0){
                        foreach($groups as $key => $group){
                            $trialBalance .= trialbalanceOnlyClosingBalance($group, request()->get('from'), request()->get('to'), $currency_id, 0, !(request()->has('report_type') && request()->get('report_type') == 'pdf'), $exchangeRates, $entryItems, $all, request()->get('company_id'), request()->get('fiscal_year_id'), $carryForwarded);
                        }
                    }
                }else{
                    $accounts = ChartOfAccount::with([
                        'accountGroup.accountClass'
                    ])->orderBy('code', 'asc')->get();
                    $balances = [];
                    if($accounts->count() > 0){
                        foreach($accounts as $key => $account){
                            $trialbalanceLedger = trialbalanceOnlyClosingBalanceLedger($account, request()->get('from'), request()->get('to'), $currency_id, !(request()->has('report_type') && request()->get('report_type') == 'pdf'), $exchangeRates, $entryItems, $all, request()->get('company_id'), request()->get('fiscal_year_id'), $carryForwarded);
                            $trialBalance .= $trialbalanceLedger['data'];

                            $balances['opening_balance'][] = $trialbalanceLedger['balance']['opening_balance'];
                            $balances['balance'][] = $trialbalanceLedger['balance']['balance'];
                        }

                        $trialBalance .= '<tr>
                            <td colspan="2"><strong>Total:</strong></td>
                            <td class="opening_balance_column" style="text-align: right"><strong>'.systemMoneyFormat(array_sum($balances['opening_balance'])).'</strong></td>
                            <td class="closing_balance_column" style="text-align: right"><strong>'.systemMoneyFormat(array_sum($balances['balance'])).'</strong></td>
                        </tr>';
                    }
                }
            }

            $data = [
                'title' => $title,
                'fiscalYear' => $fiscalYear,
                'accountDefaultSettings' => $accountDefaultSettings,
                'companies' => Company::has('costCentres')->get(),
                'fiscalYears' => FiscalYear::all(),
                'currencyTypes' => CurrencyType::with(['currencies'])->get(),
                'currency' => Currency::find(request()->get('currency_id')),
                'trialBalance' => $trialBalance,
            ];

            if(request()->has('report_type') && request()->get('report_type') == 'pdf'){
                return viewMPDF('accounting.backend.pages.reports.trialBalance.onlyWithClosingBalancePDF', $data, $title, $title);
            }

            if(request()->has('report_type') && request()->get('report_type') == 'report'){
                return view('accounting.backend.pages.reports.trialBalance.onlyWithClosingBalanceReport', $data);
            }

            return view('accounting.backend.pages.reports.trialBalance.onlyWithClosingBalance', $data);
        }catch (\Throwable $th){
            if(request()->has('report_type') && request()->get('report_type') == 'report'){
                return $th->getMessage();
            }

            return $this->backWithError($th->getMessage());
        }
    }
}
