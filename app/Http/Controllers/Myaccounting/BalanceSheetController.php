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

use App, DB, DataTables;
use Illuminate\Support\Facades\Auth;

class BalanceSheetController extends Controller
{
    public function index()
    {
        try {
            $title = 'Report - Balance Sheet';            
            //$fiscalYear = getActiveFiscalYear();
            $accountDefaultSettings = accountDefaultSettings();
            $assets = $date = $liabilities = '';
            if(request()->has('report_type')){

                $currency_id = request()->has('currency_id') ? request()->get('currency_id') : 0;
                $company_id = request()->has('company_id') ? request()->get('company_id') : 0;
                $date = request()->has('date') ? request()->date : 0;
                //$fiscal_year_id = request()->has('fiscal_year_id') ? request()->get('fiscal_year_id') : 0;
                //$fiscalYear = FiscalYear::findOrFail($fiscal_year_id);
                $all = getAllGroupAndLedgers();

                $entryItems = EntryItem::with([
                    'entry.exchangeRate'
                ])
                ->whereHas('entry', function($query) use($date){
                    return $query->where('date', '>=', $date);
                })
                // ->whereHas('entry', function($query) use($fiscalYear){
                //     return $query->where('date', '<=', $fiscalYear->end);
                // })
                // ->whereHas('entry', function($query) use($fiscal_year_id){
                //     return $query->where('fiscal_year_id', $fiscal_year_id);
                // })
                ->whereHas('costCentre', function($query) use($company_id){
                    return $query->where('company_id', $company_id);
                })
                ->get();

                // $carryForwarded = FiscalYearClosingLedger::with([
                //     'fiscalYearClosing.exchangeRate',
                //     'chartOfAccount'
                // ])
                // ->whereHas('FiscalYearClosing', function($query) use($fiscalYear){
                //     return $query->where('to_fiscal_year_id', $fiscalYear->id);
                // })->get();

                $exchangeRates = ExchangeRate::where('currency_id', '!=', $currency_id)
                ->whereHas('entries.items', function($query) use($entryItems){
                    return $query->whereIn('id', $entryItems->pluck('id')->toArray());
                })
                ->get();

                $assetGroups = AccountGroup::doesntHave('parent')->whereIn('account_class_id', [1])->get();
                $liabilityGroups = AccountGroup::doesntHave('parent')->whereIn('account_class_id', [2, 3])->get();

                $assetBalances = [];
                $liabilityBalances = [];

                $groupWise = false;
                if($groupWise){
                    if($assetGroups->count() > 0){
                        foreach($assetGroups as $key => $group){
                            //$assets .= balanceSheet($group, $fiscalYear->start, $fiscalYear->end, $currency_id, 0, !(request()->has('report_type') && request()->get('report_type') == 'pdf'), $exchangeRates, $entryItems, $all, $company_id, $fiscal_year_id, $carryForwarded);
                            $assets .= balanceSheet($group, '', $date, $currency_id, 0, !(request()->has('report_type') && request()->get('report_type') == 'pdf'), $exchangeRates, $entryItems, $all, $company_id, '', '');
                        }
                    }
                }else{
                    $chartOfAccounts = ChartOfAccount::with([
                        'accountGroup.accountClass'
                    ])
                    ->whereHas('accountGroup', function($query){
                        return $query->whereIn('account_class_id', [1]);
                    })
                    ->orderBy('code', 'asc')->get();
                    if($chartOfAccounts->count() > 0){
                        foreach($chartOfAccounts as $key => $account){
                            $balanceSheetLedger = balanceSheetLedger($account, '', $date, $currency_id, 0, !(request()->has('report_type') && request()->get('report_type') == 'pdf'), $exchangeRates, $entryItems, $all, $company_id, '', '');
                            
                            $assets .= $balanceSheetLedger['data'];
                            array_push($assetBalances, $balanceSheetLedger['balance']);
                        }

                        $assets .= '<tr>
                            <td colspan="2"><strong>Total '.$assetGroups->pluck('name')->implode(', ').':</strong></td>
                            <td class="closing_balance_column" style="text-align: right"><strong>'.systemMoneyFormat(array_sum($assetBalances)).'</strong></td>
                        </tr>';
                    }
                }

                if($groupWise){
                    if($liabilityGroups->count() > 0){
                        foreach($liabilityGroups as $key => $group){
                            $liabilities .= balanceSheet($group, '', $date, $currency_id, 0, !(request()->has('report_type') && request()->get('report_type') == 'pdf'), $exchangeRates, $entryItems, $all, $company_id, '', '');
                        }
                    }
                }else{
                    $chartOfAccounts = ChartOfAccount::with([
                        'accountGroup.accountClass'
                    ])
                    ->whereHas('accountGroup', function($query){
                        return $query->whereIn('account_class_id', [2, 3]);
                    })
                    ->orderBy('code', 'asc')->get();
                    if($chartOfAccounts->count() > 0){
                        foreach($chartOfAccounts as $key => $account){
                            $balanceSheetLedger = balanceSheetLedger($account, '', $date, $currency_id, 0, !(request()->has('report_type') && request()->get('report_type') == 'pdf'), $exchangeRates, $entryItems, $all, $company_id, '', '');
                            
                            $liabilities .= $balanceSheetLedger['data'];
                            array_push($liabilityBalances, $balanceSheetLedger['balance']);
                        }

                        $liabilities .= '<tr>
                            <td colspan="2"><strong>Total '.$liabilityGroups->pluck('name')->implode(', ').':</strong></td>
                            <td class="closing_balance_column" style="text-align: right"><strong>'.systemMoneyFormat(array_sum($liabilityBalances)).'</strong></td>
                        </tr>';
                    }
                }
            }

            $data = [
                'title' => $title,
                'currencyTypes' => CurrencyType::with('currencies')->get(),
                'currency' => Currency::find(request()->get('currency_id')),
                'assetGroups' => isset($assetGroups) ? $assetGroups : [],
                'liabilityGroups' => isset($liabilityGroups) ? $liabilityGroups : [],
                'assets' => $assets,
                'liabilities' => $liabilities,
                'date' => $date,                
                'accountDefaultSettings' => $accountDefaultSettings,
                'companies' => Company::has('costCentres')->get(),
                //'fiscalYear' => $fiscalYear,
                //'fiscalYears' => FiscalYear::all(),
            ];

            if(request()->has('report_type') && request()->get('report_type') == 'pdf'){
                return viewMPDF('accounting.backend.pages.reports.balanceSheet.pdf', $data, $title, $title);
            }

            if(request()->has('report_type') && request()->get('report_type') == 'report'){
                return view('accounting.backend.pages.reports.balanceSheet.report', $data);
            }

            return view('accounting.backend.pages.reports.balanceSheet.index', $data);
        }catch (\Throwable $th){
            if(request()->has('report_type') && request()->get('report_type') == 'report'){
                return $th->getMessage();
            }

            return $this->backWithError($th->getMessage());
        }
    }
}
