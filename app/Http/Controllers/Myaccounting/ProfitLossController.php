<?php

namespace App\Http\Controllers\Myaccounting;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use \App\Models\PmsModels\Accounts\Company;
use \App\Models\PmsModels\Accounts\AccountGroup;
use \App\Models\PmsModels\Accounts\FiscalYear;
use \App\Models\PmsModels\Accounts\EntryType;
use \App\Models\PmsModels\Accounts\Tag;
use \App\Models\PmsModels\Accounts\ChartOfAccount;
use \App\Models\PmsModels\Accounts\Entry;
use \App\Models\PmsModels\Accounts\EntryItem;

use \App\Models\PmsModels\Accounts\CurrencyType;
use \App\Models\PmsModels\Accounts\Currency;
use \App\Models\PmsModels\Accounts\ExchangeRate;

use \App\Models\PmsModels\Accounts\FiscalYearClosingLedger;

use App,DB;
use Illuminate\Support\Facades\Auth;

class ProfitLossController extends Controller
{
    public function index()
    {
        try {
            $title = 'Trading and Profit & Loss Statement';
            
            $fiscalYear = getActiveFiscalYear();
            $accountDefaultSettings = accountDefaultSettings();

            $incomes = '';
            $expenses = '';
            if(request()->has('report_type')){

                $currency_id = request()->has('currency_id') ? request()->get('currency_id') : 0;
                $company_id = request()->has('company_id') ? request()->get('company_id') : 0;
                $fiscal_year_id = request()->has('fiscal_year_id') ? request()->get('fiscal_year_id') : 0;
                $fiscalYear = FiscalYear::findOrFail($fiscal_year_id);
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
                ->whereHas('entry', function($query) use($fiscal_year_id){
                    return $query->where('fiscal_year_id', $fiscal_year_id);
                })
                ->whereHas('costCentre', function($query) use($company_id){
                    return $query->where('company_id', $company_id);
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

                $incomeGroups = AccountGroup::doesntHave('parent')->whereIn('account_class_id', [4])->get();
                $expenseGroups = AccountGroup::doesntHave('parent')->whereIn('account_class_id', [5])->get();

                $incomeBalances = [];
                $expenseBalances = [];

                $groupWise = false;

                if($groupWise){
                    if($incomeGroups->count() > 0){
                        foreach($incomeGroups as $key => $group){
                            $incomes .= balanceSheet($group, $fiscalYear->start, $fiscalYear->end, $currency_id, 0, !(request()->has('report_type') && request()->get('report_type') == 'pdf'), $exchangeRates, $entryItems, $all, $company_id, $fiscal_year_id, $carryForwarded);
                        }
                    }
                }else{
                    $chartOfAccounts = ChartOfAccount::with([
                        'accountGroup.accountClass'
                    ])
                    ->whereHas('accountGroup', function($query){
                        return $query->whereIn('account_class_id', [4]);
                    })
                    ->orderBy('code', 'asc')->get();
                    if($chartOfAccounts->count() > 0){
                        foreach($chartOfAccounts as $key => $account){
                            $balanceSheetLedger = balanceSheetLedger($account, $fiscalYear->start, $fiscalYear->end, $currency_id, 0, !(request()->has('report_type') && request()->get('report_type') == 'pdf'), $exchangeRates, $entryItems, $all, $company_id, $fiscal_year_id, $carryForwarded);
                            
                            $incomes .= $balanceSheetLedger['data'];
                            array_push($incomeBalances, $balanceSheetLedger['balance']);
                        }

                        $incomes .= '<tr>
                            <td colspan="2"><strong>Total '.$incomeGroups->pluck('name')->implode(', ').':</strong></td>
                            <td class="closing_balance_column" style="text-align: right"><strong>'.systemMoneyFormat(array_sum($incomeBalances)).'</strong></td>
                        </tr>';
                    }
                }

                if($groupWise){
                    if($expenseGroups->count() > 0){
                        foreach($expenseGroups as $key => $group){
                            $expenses .= balanceSheet($group, $fiscalYear->start, $fiscalYear->end, $currency_id, 0, !(request()->has('report_type') && request()->get('report_type') == 'pdf'), $exchangeRates, $entryItems, $all, $company_id, $fiscal_year_id, $carryForwarded);
                        }
                    }
                }else{
                    $chartOfAccounts = ChartOfAccount::with([
                        'accountGroup.accountClass'
                    ])
                    ->whereHas('accountGroup', function($query){
                        return $query->whereIn('account_class_id', [5]);
                    })
                    ->orderBy('code', 'asc')->get();
                    if($chartOfAccounts->count() > 0){
                        foreach($chartOfAccounts as $key => $account){
                            $balanceSheetLedger = balanceSheetLedger($account, $fiscalYear->start, $fiscalYear->end, $currency_id, 0, !(request()->has('report_type') && request()->get('report_type') == 'pdf'), $exchangeRates, $entryItems, $all, $company_id, $fiscal_year_id, $carryForwarded);
                            
                            $expenses .= $balanceSheetLedger['data'];
                            array_push($expenseBalances, $balanceSheetLedger['balance']);
                        }

                        $expenses .= '<tr>
                            <td colspan="2"><strong>Total '.$expenseGroups->pluck('name')->implode(', ').':</strong></td>
                            <td class="closing_balance_column" style="text-align: right"><strong>'.systemMoneyFormat(array_sum($expenseBalances)).'</strong></td>
                        </tr>';
                    }
                }
            }

            $data = [
                'title' => $title,
                'currencyTypes' => CurrencyType::with('currencies')->get(),
                'currency' => Currency::find(request()->get('currency_id')),
                'incomeGroups' => isset($incomeGroups) ? $incomeGroups : [],
                'expenseGroups' => isset($expenseGroups) ? $expenseGroups : [],
                'incomes' => $incomes,
                'expenses' => $expenses,
                'fiscalYear' => $fiscalYear,
                'accountDefaultSettings' => $accountDefaultSettings,
                'companies' => Company::has('costCentres')->get(),
                'fiscalYears' => FiscalYear::all(),
            ];

            if(request()->has('report_type') && request()->get('report_type') == 'pdf'){
                return viewMPDF('accounting.backend.pages.reports.profitLoss.pdf', $data, $title, $title);
            }

            if(request()->has('report_type') && request()->get('report_type') == 'report'){
                return view('accounting.backend.pages.reports.profitLoss.report', $data);
            }

            return view('accounting.backend.pages.reports.profitLoss.index', $data);
        }catch (\Throwable $th){
            if(request()->has('report_type') && request()->get('report_type') == 'report'){
                return $th->getMessage();
            }

            return $this->backWithError($th->getMessage());
        }
    }
}
