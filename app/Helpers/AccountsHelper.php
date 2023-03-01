<?php
use \App\Models\PmsModels\Accounts\Company;
use \App\Models\PmsModels\Accounts\CostCentre;
use \App\Models\PmsModels\Accounts\AccountGroup;
use \App\Models\PmsModels\Accounts\ChartOfAccount;
use \App\Models\PmsModels\Accounts\EntryItem;
use \App\Models\PmsModels\Accounts\AccountDefaultSettings;
use \App\Models\PmsModels\Accounts\ChequeRegister;
use \App\Models\PmsModels\Purchase\PurchaseOrderEntry;
use \App\Models\PmsModels\Accounts\ExchangeRate;
use \App\Models\PmsModels\Purchase\PurchaseOrderItem;
use \App\Models\PmsModels\QuotationsItems;
use \App\Models\FixedAssets\AssetCostingEntry;
use App\Models\FixedAssets\FixedAssetBatchItemUser;

function getCostCentres(){
    $companies = Company::has('costCentres')
    ->with([
        'costCentres'
    ])->get();
    $costCentres = '<option selected value="" data-company-id="">Choose Cost Centre</option>';
    if(isset($companies[0])){
        foreach($companies as $key => $company){
            $costCentres .= '<optgroup label="['.$company->code.'] '.$company->name.'">';
            foreach($company->costCentres as $key => $costCentre){
                $costCentres .= '<option value="'.$costCentre->id.'"  data-company-id="'.$costCentre->company_id.'">&nbsp;&nbsp;['.$costCentre->code.'] '.$costCentre->name.'</option>';
            }
            $costCentres .= '</optgroup>';
        }
    }

    return $costCentres;
}

function accountDefaultSettings(){
    $settings = AccountDefaultSettings::find(1);
    $array = \Schema::getColumnListing('account_default_settings');
    $data = [];
    foreach($array as $key => $value){
        if(!in_array($value, ['id', 'created_by', 'updated_by', 'created_at', 'updated_at'])){
            $data[$value] = isset($settings->$value) ? $settings->$value : 0;
        }
    }
    return $data;
}

function getAllGroupAndLedgers(){
    return [
        'groups' => AccountGroup::with(['parent', 'accountClass', 'chartOfAccounts'])->get(),
        'accounts' => ChartOfAccount::with([
            'exchangeRate.currency'
        ])->get(),
    ];
}

function coaLevels($groups, $levels = -2, $step = 0, $all = []){
    if($step == 0){
        $groups = $all['groups']->where('parent_id', 0)->sortBy('code');
    }
    
    if($groups->count() > 0){
        foreach ($groups as $key => $group) {
            $childrenGroups = $all['groups']->where('parent_id', $group->id);
            if($childrenGroups->count() > 0){
                return coaLevels($childrenGroups, $levels+1, $step+1, $all);
            }else{
                $levels++;
            }
        }
    }

    return $levels;
}


function accountGroups($groups = 0, $step = 0, $actions = true, $level = 1, $all = []){
    if($step == 0){
        $groups = $all['groups']->where('parent_id', 0)->sortBy('code');
    }

    $data = '';
    if($groups->count() > 0){
        foreach ($groups as $key => $group) {
            if($level >= $step){
                $childrenGroups = $all['groups']->where('parent_id', $group->id);
                $accounts = $all['accounts']->where('account_group_id', $group->id);
                $delete = (!isset($group->parent->id) && ($childrenGroups->count() > 0 || $accounts->count() > 0)) || (isset($group->parent->id) && ($childrenGroups->count() > 0 || $accounts->count() > 0)) ? false : true;
                $approval = view('accounting.backend.pages.approval',['object' => $group, 'table' => 'account_groups'])->render();
                if(isset($group->parent->id) && $group->parent->is_approved != 'approved'){
                    $approval = '';
                }

                $data .= '<tr class="group-'.$group->id.' levels level-'.($step+1).'">
                                <td><strong>'.spaces($step).$group->code.'</strong></td>
                                <td><strong>'.spaces($step).$group->name.'</strong></td>
                                <td class="text-center" style="text-align: center"><strong>['.($childrenGroups->count() > 0 ? ($group->group_code_starts_at.'-'.$group->group_code_ends_at) : ($group->coa_code_starts_at.'-'.$group->coa_code_ends_at)).']</strong></td>
                                <td class="text-center" style="text-align: center"><strong>Group</strong></td>
                                <td class="text-center" style="text-align: center"><strong>'.$group->accountClass->name.'</strong></td>
                                <td class="text-center" style="text-align: center">'.view('accounting.backend.pages.approval-stage',['object' => $group])->render().'</td>';
                if($actions){
                    $data .= '<td class="action-td text-center" style="text-align: center">';
                    if(auth()->user()->can('account-groups-edit')){
                        $data .= '<a class="btn btn-xs btn-primary" href="'.url('accounting/account-groups/'.$group->id.'/edit').'"><i class="la la-edit"></i></a>&nbsp;';
                    }
                                    
                    if($delete && auth()->user()->can('account-groups-delete')){
                        $data .= '<a class="btn btn-xs btn-danger" onclick="deleteMe($(this))" data-src="'.route('accounting.account-groups.destroy', $group->id).'" data-row-class="group-'.$group->id.'"><i class="la la-trash"></i></a>&nbsp;';
                    }
                
                    $data .= $approval.'      </td>';
                }
                                
                $data .= '</tr>';

                if($accounts->count() > 0){
                    foreach($accounts as $key => $account){
                        $approval = ($group->is_approved == 'approved' ? view('accounting.backend.pages.approval',['object' => $account, 'table' => 'chart_of_accounts'])->render() : '');
                        $data .= '<tr class="account-'.$account->id.' levels level-'.($step+1).'">
                                    <td>'.spaces($step, 1).$account->code.'</td>
                                    <td>'.spaces($step, 1).$account->name.'</td>
                                    <td class="text-center" style="text-align: center"></td>
                                    <td class="text-center" style="text-align: center">Ledger</td>
                                    <td class="text-center" style="text-align: center"><strong>'.$group->accountClass->name.'</strong></td>
                                    <td class="text-center" style="text-align: center">'.view('accounting.backend.pages.approval-stage',['object' => $account])->render().'</td>';
                        if($actions){
                            $data .= '<td class="action-td text-center" style="text-align: center">';
                            if(auth()->user()->can('chart-of-accounts-edit')){
                                $data .= '<a class="btn btn-xs btn-primary" href="'.url('accounting/chart-of-accounts/'.$account->id.'/edit').'"><i class="la la-edit"></i></a>&nbsp;';
                            }

                            if(auth()->user()->can('chart-of-accounts-delete')){
                                $data .= '<a class="btn btn-xs btn-danger" onclick="deleteMe($(this))" data-src="'.route('accounting.chart-of-accounts.destroy', $account->id).'" data-row-class="account-'.$account->id.'"><i class="la la-trash"></i></a>&nbsp;';
                            }
                                            
                                            
                            $data .= $approval.'  </td>';
                        }
                                    
                        $data .= '</tr>';
                    }
                }

                if($childrenGroups->count() > 0){
                    $data .= accountGroups($childrenGroups, $step+1, $actions, $level, $all);
                }
            }
        }
    }

    return $data;
}


function accountGroupTree($groups = 0, $step = 0, $actions = true, $level = 1, $all = []){
    if($step == 0){
        $groups = $all['groups']->where('parent_id', 0)->sortBy('code');
    }

    $data = '';
    if($groups->count() > 0){
        foreach ($groups as $key => $group) {
            if($level >= $step){
                $childrenGroups = $all['groups']->where('parent_id', $group->id);
                $accounts = $all['accounts']->where('account_group_id', $group->id);
                $options = "";
                $delete = (!isset($group->parent->id) && ($childrenGroups->count() > 0 || $accounts->count() > 0)) || (isset($group->parent->id) && ($childrenGroups->count() > 0 || $accounts->count() > 0)) ? false : true;
                $approval = view('accounting.backend.pages.approval',['object' => $group, 'table' => 'account_groups'])->render();
                if(isset($group->parent->id) && $group->parent->is_approved != 'approved'){
                    $approval = '';
                }
                
                $data .= '<li>['.$group->code.'] '.$group->name;

                if($accounts->count() > 0){
                    $data .= '<ul>';
                    foreach($accounts as $key => $account){
                        $approval = ($group->is_approved == 'approved' ? view('accounting.backend.pages.approval',['object' => $account, 'table' => 'chart_of_accounts'])->render() : '');
                        $data .= '<li>['.$account->code.'] '.$account->name.'</li>';
                    }
                    $data .= '</ul>';
                }

                if($childrenGroups->count() > 0){
                    $data .= '<ul>';
                    $data .= accountGroupTree($childrenGroups, $step+1, $actions, $level, $all);
                    $data .= '</ul>';
                }

                $data .= '</li>';
            }
        }
    }

    return $data;
}

// function getGroupCode($id){
//     $group = AccountGroup::find($id);
//     $prefix = (isset($group->id) ? $group->code : '');
//     $prev = AccountGroup::when(isset($group->id), function($query) use($group){
//         return $query->where('parent_id', $group->id);
//     })
//     ->when(!isset($group->id), function($query){
//         return $query->doesntHave('parent');
//     })->count();

//     $count = (int)($prev)+1;
//     $zeroos = str_repeat("0", (strlen($prefix)+2)-strlen($prefix)-strlen($count));
//     return $prefix.$zeroos.$count;
// }

// function getCOACode($account_group_id){
//     $group = AccountGroup::find($account_group_id);
//     $prefix = isset($group->id) ? $group->code : '';
//     $prev = ChartOfAccount::when(isset($group->id), function($query) use($group){
//         return $query->where('account_group_id', $group->id);
//     })->count();
//     $count = (int)($prev)+1;
//     $zeroos = str_repeat("0", (strlen($prefix)+2)-strlen($prefix)-strlen($count));
//     return $prefix.$zeroos.$count;
// }

function accountGroupOptions($groups, $chosen = 0, $step = 0, $all = []){
    if($step == 0){
        $groups = $all['groups']->where('parent_id', 0)->sortBy('code');
    }

    $data = '';
    if($groups->count() > 0){
        foreach ($groups as $key => $group) {
            $data .=    '<option value="'.$group->id.'" '.($chosen == $group->id ? 'selected' : '').'>'.spaces($step).'['.$group->code.'] '.$group->name.'</option>';

            $childrenGroups = $all['groups']->where('parent_id', $group->id);
            if($childrenGroups->count() > 0){
                $data .= accountGroupOptions($childrenGroups, $chosen, $step+1, $all);
            }
        }
    }

    return $data;
}

function chartOfAccountsOptions($groups, $chosen = 0, $step = 0, $all = []){
    if($step == 0){
        $groups = $all['groups']->where('parent_id', 0)->sortBy('code');
    }

    $data = '';
    if($groups->count() > 0){
        foreach ($groups as $key => $group) {
            $data .= '<option disabled style="color: black !important">'.spaces($step).'['.$group->code.'] '.$group->name.'</option>';
            
            $accounts = $all['accounts']->where('account_group_id', $group->id);
            if($accounts->count() > 0){
                foreach($accounts as $key => $account){
                    $data .=    '<option data-closing-balance="0" value="'.$account->id.'" '.($chosen == $account->id ? 'selected' : '').'>'.spaces($step+2).'['.$account->code.'] '.$account->name.'</option>';
                }
            }

            $childrenGroups = $all['groups']->where('parent_id', $group->id);
            if($childrenGroups->count() > 0){
                $data .= chartOfAccountsOptions($childrenGroups, $chosen, $step+1, $all);
            }
        }
    }

    return $data;
}

function getAccounts($account_group_id){
    return ChartOfAccount::where('account_group_id', $account_group_id)->get();
}

function ledgerOpeningBalance($group, $account, $currency_id = 1){
    $rate = ($currency_id != $account->exchangeRate->currency_id ? exchangeRate($account->exchangeRate, $currency_id) : 1);
    return actualValue($group->accountClass, $account->type, $account->opening_balance*$rate);
}

function actualValue($class, $type, $amount = 0){
    $positive = isPositive($class, $type);
    $amount = ($positive ? $amount : ($amount*(-1)));
    return ($amount == -0 ? 0 : $amount);
}

function isPositive($class, $type){
    $positive = false;
    if($type == "D"){
        $positive = ($class->is_debit_positive == 1 ? true : false);
    }elseif($type == "C"){
        $positive = ($class->is_credit_positive == 1 ? true : false);
    }

    return $positive;
}

function ledgerBalance($group, $account, $type, $from = false, $to = false, $currency_id = 1, $exchangeRates = [], $entryItems = [], $all = []){

    $items = $entryItems->where('chart_of_account_id', $account->id)->where('debit_credit', $type);
    $items = $items->filter(function ($entity, $key) use($currency_id) {
        return isset($entity->entry->exchangeRate->currency_id) && $entity->entry->exchangeRate->currency_id == $currency_id;
    });
    $items->all();
    $amount = $items->sum('amount');

    $exchangeRates = $exchangeRates->where('currency_id', '!=', $currency_id);
    $exchangeRates = $exchangeRates->filter(function ($entity, $key) use($account, $type) {
        return $entity->entries->filter(function ($entity, $key) use($account, $type) {
            return $entity->items->filter(function ($entity, $key) use($account, $type) {
                return $entity->where('chart_of_account_id', $account->id)
                              ->where('debit_credit', $type);
            });
        });
    });
    $exchangeRates->all();

    if($exchangeRates->count() > 0){
        foreach($exchangeRates as $key => $exchangeRate){
            $rate = (isset(json_decode($exchangeRate->rates, true)[$currency_id]['rate']) ? json_decode($exchangeRate->rates, true)[$currency_id]['rate'] : 1);

            $itemAmounts = $entryItems->where('chart_of_account_id', $account->id)->where('debit_credit', $type);
            $itemAmounts = $itemAmounts->filter(function ($entity, $key) use($exchangeRate) {
                return isset($entity->entry->exchange_rate_id) && $entity->entry->exchange_rate_id == $exchangeRate->id;
            });
            $itemAmounts->all();
            $itemAmount = $itemAmounts->sum('amount');

            $amount += ($itemAmount*$rate);
        }
    }

    return actualValue($group->accountClass, $type, $amount);
}

function ledgerClosingBalance($group, $account, $from = false, $to = false, $currency_id = 1, $exchangeRates = [], $entryItems = [], $all = []){
    $opening_balance = 0;
    $debit = 0;
    $credit = 0;
    if(isset($account->id)){
        $opening_balance = ledgerOpeningBalance($group, $account, $currency_id);
        $debit = ledgerBalance($group, $account, 'D', $from, $to, $currency_id, $exchangeRates, $entryItems, $all);
        $credit = ledgerBalance($group, $account, 'C', $from, $to, $currency_id, $exchangeRates, $entryItems, $all);
    }

    return [
        'opening_balance' => $opening_balance,
        'debit' => $debit,
        'credit' => $credit,
        'balance' => $debit+$credit+$opening_balance,
    ];
}

function getGroupAmount($group, $accounts, $type, $positive, $currency_id, $exchangeRates = [], $all = []){
    $array = $all['accounts']->whereIn('id', $accounts)
    ->where('type', $type);

    $array = $array->filter(function ($entity, $key) use($group, $positive) {
        return $group->accountClass->is_debit_positive == $positive;
    });
    $array->all();
    
    $array = $array->filter(function ($entity, $key) use($currency_id) {
        return $entity->exchangeRate->currency_id == $currency_id;
    });
    $array->all();

    $amount = $array->sum('opening_balance');

    $exchangeAmount = getGroupExchangeRateAmount($group, $accounts, $type, $positive, $currency_id, $exchangeRates, $all);

    return $amount+$exchangeAmount;
}

function getGroupExchangeRateAmount($group, $accounts, $type, $positive, $currency_id, $exchangeRates = [], $all = []){
    $total_amount = 0;
    $exchangeRates = $exchangeRates->filter(function ($entity, $key) use($group, $type) {
        return $group->chartOfAccounts->where('type', $type)->count() > 0;
    });
    $exchangeRates->all();

    $exchangeRates = $exchangeRates->filter(function ($entity, $key) use($group, $positive) {
        return $group->accountClass->is_debit_positive == $positive;
    });
    $exchangeRates->all();

    if($exchangeRates->count() > 0){
        foreach ($exchangeRates as $key => $exchangeRate) {
            $rate = (isset(json_decode($exchangeRate->rates, true)[$currency_id]['rate']) ? json_decode($exchangeRate->rates, true)[$currency_id]['rate'] : 1);
            
            $array = $all['accounts']->whereIn('id', $accounts)
            ->where('type', $type)
            ->where('exchange_rate_id', $exchangeRate->id);

            $array = $array->filter(function ($entity, $key) use($group, $positive) {
                return $group->accountClass->is_debit_positive == $positive;
            });
            $array->all();

            $amount = $array->sum('opening_balance');

            $total_amount += (($amount*$rate)*-1);
        }
    }

    return $total_amount;
}

function groupOpeningBalance($group, $currency_id = 1, $accounts = [], $exchangeRates = [], $all = []){
    $debit_positive = getGroupAmount($group, $accounts, 'D', 1, $currency_id, $exchangeRates, $all);
    $debit_negative = getGroupAmount($group, $accounts, 'D', 0, $currency_id, $exchangeRates, $all)*(-1);

    $credit_positive = getGroupAmount($group, $accounts, 'C', 1, $currency_id, $exchangeRates, $all);
    $credit_negative = getGroupAmount($group, $accounts, 'C', 0, $currency_id, $exchangeRates, $all)*(-1);

    return $debit_positive+$debit_negative+$credit_positive+$credit_negative;
}

function getAllAccounts($account_group_id, $accounts = [], $all = []){
    $groups = collect($all['groups']->where('parent_id', $account_group_id))->sortBy('code');
    if($groups->count() > 0){
        foreach ($groups as $key => $group) {
            $chartOfAccounts = $all['accounts']->where('account_group_id', $group->id);
            if($chartOfAccounts->count() > 0){
                array_push($accounts, $chartOfAccounts->pluck('id')->toArray());
            }

            if($all['groups']->where('parent_id', $group->id)->count() > 0){
                return getAllAccounts($group->id, $accounts, $all);
            }
        }
    }

    return $accounts;
}

function groupBalance($group, $type, $from = false, $to = false, $currency_id = 1, $accounts = [], $exchangeRates = [], $entryItems = [], $all = []){
    
    $items = $entryItems->whereIn('chart_of_account_id', $accounts)->where('debit_credit', $type);
    $items = $items->filter(function ($entity, $key) use($currency_id) {
        return isset($entity->entry->exchangeRate->currency_id) && $entity->entry->exchangeRate->currency_id == $currency_id;
    });
    $items->all();
    $amount = $items->sum('amount');



    $exchangeRates = $exchangeRates->where('currency_id', '!=', $currency_id);
    $exchangeRates = $exchangeRates->filter(function ($entity, $key) use($accounts, $type) {
        return $entity->entries->filter(function ($entity, $key) use($accounts, $type) {
            return $entity->items->filter(function ($entity, $key) use($accounts, $type) {
                return $entity->whereIn('chart_of_account_id', $accounts)
                              ->where('debit_credit', $type);
            });
        });
    });
    $exchangeRates->all();

    if($exchangeRates->count() > 0){
        foreach ($exchangeRates as $key => $exchangeRate) {
            $rate = (isset(json_decode($exchangeRate->rates, true)[$currency_id]['rate']) ? json_decode($exchangeRate->rates, true)[$currency_id]['rate'] : 1);

            $itemAmounts = $entryItems->whereIn('chart_of_account_id', $accounts)->where('debit_credit', $type);
            $itemAmounts = $itemAmounts->filter(function ($entity, $key) use($exchangeRate) {
                return isset($entity->entry->exchange_rate_id) && $entity->entry->exchange_rate_id == $exchangeRate->id;
            });
            $itemAmounts->all();
            $itemAmount = $itemAmounts->sum('amount');

            $amount += ($itemAmount*$rate);
        }
    }

    return actualValue($group->accountClass, $type, $amount);
}

function groupClosingBalance($group, $from = false, $to = false, $currency_id = 1, $accounts = [], $exchangeRates = [], $entryItems = [], $all = []){
    $accounts = call_user_func_array('array_merge', getAllAccounts($group->id, [], $all) ?: [[]]);
    $accounts = array_merge($accounts, $all['accounts']->where('account_group_id', $group->id)->pluck('id')->toArray());

    $opening_balance = groupOpeningBalance($group, $currency_id, $accounts, $exchangeRates, $all);
    $debit = groupBalance($group, 'D', $from, $to, $currency_id, $accounts, $exchangeRates, $entryItems, $all);
    $credit = groupBalance($group, 'C', $from, $to, $currency_id, $accounts, $exchangeRates, $entryItems, $all);

    return [
        'opening_balance' => $opening_balance,
        'debit' => $debit,
        'credit' => $credit,
        'balance' => $debit+$credit+$opening_balance,
    ];
}

function entryTypeRestrictions($key = false){
	$restrictions = [
		1 => [
			'name' => 'Unrestricted',
		],
		2 => [
			'name' => 'Atleast one Bank or Cash account must be present on Debit side',
		],
		3 => [
			'name' => 'Atleast one Bank or Cash account must be present on Credit side',
		],
		4 => [
			'name' => 'Only Bank or Cash account can be present on both Debit and Credit side',
		],
		5 => [
			'name' => 'Only NON Bank or Cash account can be present on both Debit and Credit side',
		],
	];

	return ($key && array_key_exists($key, $restrictions) ? $restrictions[$key] : $restrictions);
}

function bankAccountTypes($key = false){
    $accountTypes = [
        1 => [
            'name' => 'Current account',
        ],
        2 => [
            'name' => 'Savings account',
        ],
        3 => [
            'name' => 'Salary account',
        ],
        4 => [
            'name' => 'Fixed deposit account',
        ],
        5 => [
            'name' => ' Recurring deposit account',
        ],
    ];

    return ($key && array_key_exists($key, $accountTypes) ? $accountTypes[$key] : $accountTypes);
}

function balanceSheet($group, $from, $to, $currency_id = 1, $step = 0, $link = true, $exchangeRates = [], $entryItems = [], $all = []){
    $groups = collect($all['groups']->where('parent_id', $group->id))->sortBy('code');

    $data = '';
    if($groups->count() > 0){
        foreach ($groups as $key => $group) {
            $childrenGroups = $all['groups']->where('parent_id', $group->id);
            $chartOfAccounts = $all['accounts']->where('account_group_id', $group->id);
            $delete = (!isset($group->parent->id) && ($childrenGroups->count() > 0 || $chartOfAccounts->count() > 0)) || (isset($group->parent->id) && ($childrenGroups->count() > 0 || $chartOfAccounts->count() > 0)) ? false : true;

            $data .= '<tr class="group-'.$group->id.'">
                            <td><strong>'.spaces($step).'['.$group->code.'] '.$group->name.'</strong></td>
                            <td style="text-align: right"><strong>'.systemMoneyFormat(groupClosingBalance($group, $from, $to, $currency_id, [], $exchangeRates, $entryItems, $all)['balance']).'</strong></td>
                       </tr>';

            
            if($chartOfAccounts->count() > 0){
                foreach($chartOfAccounts as $key => $account){
                    $data .= '<tr class="account-'.$account->id.'">
                                <td>'.($link ? '<a href="'.url('accounting/ledger-statement?chart_of_account_id='.$account->id.'&from='.$from.'&to='.$to).'" target="_blank">' : '').spaces($step, 1).'['.$account->code.'] '.$account->name.($link ? '</a>' : '').'</td>
                                <td class="amount" style="text-align: right">'.systemMoneyFormat(ledgerClosingBalance($group, $account, false, $to, $currency_id, $exchangeRates, $entryItems, $all)['balance']).'</td>
                            </tr>';

                    // $data .= '<tr class="account-'.$account->id.'">
                    //             <td>'.($link ? '<a href="'.url('accounting/ledger-statement?chart_of_account_id='.$account->id.'&from='.$from.'&to='.$to).'" target="_blank">' : '').spaces($step, 1).'['.$account->code.'] '.$account->name.($link ? '</a>' : '').'</td>
                    //             <td class="amount" style="text-align: right"></td>
                    //         </tr>';
                }
            }
            if($childrenGroups->count() > 0){
                $data .= balanceSheet($group, $from, $to, $currency_id, $step+1, $link, $exchangeRates, $entryItems, $all);
            }
        }
    }
    
    return $data;
}

function trialbalance($group, $start, $end, $currency_id = 1, $step = 0, $link = true, $exchangeRates = [], $entryItems = [], $all = []){
    $groups = collect($all['groups']->where('parent_id', $group->id))->sortBy('code');

    $data = '';
    foreach ($groups as $key => $group) {
        $childrenGroups = $all['groups']->where('parent_id', $group->id);
        $chartOfAccounts = $all['accounts']->where('account_group_id', $group->id);
        $delete = (!isset($group->parent->id) && ($childrenGroups->count() > 0 || $chartOfAccounts->count() > 0)) || (isset($group->parent->id) && ($childrenGroups->count() > 0 || $chartOfAccounts->count() > 0)) ? false : true;

        $group_opening = groupClosingBalance($group, false, $start, $currency_id, [], $exchangeRates, $entryItems, $all);
        $group_closing = groupClosingBalance($group, $start, $end, $currency_id, [], $exchangeRates, $entryItems, $all);
        $data .= '<tr class="group-'.$group->id.'">
                        <td><strong>'.spaces($step).'['.$group->code.'] '.$group->name.'</strong></td>
                        <td class="opening_balance_column" style="text-align: right"><strong>'.systemMoneyFormat($group_opening['balance']).'</strong></td>
                        <td class="debit_column" style="text-align: right"><strong>'.systemMoneyFormat($group_closing['debit']).'</strong></td>
                        <td class="credit_column" style="text-align: right"><strong>'.systemMoneyFormat($group_closing['credit']).'</strong></td>
                        <td class="closing_balance_column" style="text-align: right"><strong>'.systemMoneyFormat(($group_opening['balance']+$group_closing['balance'])).'</strong></td>
                   </tr>';

        if($chartOfAccounts->count() > 0){
            foreach($chartOfAccounts as $key => $account){
                $ledger_opening = ledgerClosingBalance($group, $account, false, $start, $currency_id, $exchangeRates, $entryItems, $all);
                $ledger_closing = ledgerClosingBalance($group, $account, $start, $end, $currency_id, $exchangeRates, $entryItems, $all);
                $data .= '<tr class="account-'.$account->id.'">
                            <td>'.($link ? '<a href="'.url('accounting/ledger-statement?chart_of_account_id='.$account->id.'&from='.$start.'&to='.$end).'" target="_blank">' : '').spaces($step, 1).'['.$account->code.'] '.$account->name.($link ? '</a>' : '').'</td>
                            <td class="opening_balance_column" style="text-align: right">'.systemMoneyFormat($ledger_opening['balance']).'</td>
                            <td class="debit_column" style="text-align: right">'.systemMoneyFormat($ledger_closing['debit']).'</td>
                            <td class="credit_column" style="text-align: right">'.systemMoneyFormat($ledger_closing['credit']).'</td>
                            <td class="closing_balance_column" style="text-align: right">'.systemMoneyFormat(($ledger_opening['balance']+$ledger_closing['balance'])).'</td>
                        </tr>';
            }
        }
        if($childrenGroups->count() > 0){
            $data .= trialbalance($group, $start, $end, $currency_id, $step+1, $link, $exchangeRates, $entryItems, $all);
        }
    }

    return $data;
}

function trialbalanceOnlyClosingBalance($group, $start, $end, $currency_id = 1, $step = 0, $link = true, $exchangeRates = [], $entryItems = [], $all = []){
    $groups = collect($all['groups']->where('parent_id', $group->id))->sortBy('code');

    $data = '';
    foreach ($groups as $key => $group) {
        $childrenGroups = $all['groups']->where('parent_id', $group->id);
        $chartOfAccounts = $all['accounts']->where('account_group_id', $group->id);
        $delete = (!isset($group->parent->id) && ($childrenGroups->count() > 0 || $chartOfAccounts->count() > 0)) || (isset($group->parent->id) && ($childrenGroups->count() > 0 || $chartOfAccounts->count() > 0)) ? false : true;

        $group_opening = groupClosingBalance($group, false, $start, $currency_id, [], $exchangeRates, $entryItems, $all);
        $group_closing = groupClosingBalance($group, $start, $end, $currency_id, [], $exchangeRates, $entryItems, $all);
        $data .= '<tr class="group-'.$group->id.'">
                        <td><strong>'.spaces($step).'['.$group->code.'] '.$group->name.'</strong></td>
                        <td class="opening_balance_column" style="text-align: right"><strong>'.systemMoneyFormat($group_opening['balance']).'</strong></td>
                        <td class="closing_balance_column" style="text-align: right"><strong>'.systemMoneyFormat(($group_opening['balance']+$group_closing['balance'])).'</strong></td>
                   </tr>';

        if($chartOfAccounts->count() > 0){
            foreach($chartOfAccounts as $key => $account){
                $ledger_opening = ledgerClosingBalance($group, $account, false, $start, $currency_id, $exchangeRates, $entryItems, $all);
                $ledger_closing = ledgerClosingBalance($group, $account, $start, $end, $currency_id, $exchangeRates, $entryItems, $all);
                $data .= '<tr class="account-'.$account->id.'">
                            <td>'.($link ? '<a href="'.url('accounting/ledger-statement?chart_of_account_id='.$account->id.'&from='.$start.'&to='.$end).'" target="_blank">' : '').spaces($step, 1).'['.$account->code.'] '.$account->name.($link ? '</a>' : '').'</td>
                            <td class="opening_balance_column" style="text-align: right">'.systemMoneyFormat($ledger_opening['balance']).'</td>
                            <td class="closing_balance_column" style="text-align: right">'.systemMoneyFormat(($ledger_opening['balance']+$ledger_closing['balance'])).'</td>
                        </tr>';
            }
        }
        if($childrenGroups->count() > 0){
            $data .= trialbalanceOnlyClosingBalance($group, $start, $end, $currency_id, $step+1, $link, $exchangeRates, $entryItems, $all);
        }
    }

    return $data;
}

function reviewStatus($object){
    $is_reviewed = (!empty($object->is_reviewed) ? $object->is_reviewed : 'pending');
    $is_assessed = (!empty($object->is_assessed) ? $object->is_assessed : 'pending');
    $is_approved = (!empty($object->is_approved) ? $object->is_approved : 'pending');

    if(auth()->user()->hasRole('Accounts-Reviewer')){
        $is_reviewed = 'approved';
    }

    if(auth()->user()->hasRole('Accounts-Assessment')){
        $is_reviewed = 'approved';
        $is_assessed = 'approved';
    }

    if(auth()->user()->hasRole('Accounts')){
        $is_reviewed = 'approved';
        $is_assessed = 'approved';
        $is_approved = 'approved';
    }

    $object->is_reviewed = $is_reviewed;
    $object->is_assessed = $is_assessed;
    $object->is_approved = $is_approved;
    $object->save();
}

function saveLedgerEntries($entry_type_id, $datetime, $tag_id, $number, $notes, $items, $exchange_rate_id = 3, $is_advance = 0, $advance_category_id = 0){
    if(isset($items[0]) && collect($items)->sum('debit')+collect($items)->sum('credit') > 0){
        \DB::beginTransaction();
        try{
            $entryType = \App\Models\PmsModels\Accounts\EntryType::findOrFail($entry_type_id);
            $fiscalYear = \App\Models\PmsModels\Accounts\FiscalYear::where('closed', 0)->orderBy('id', 'desc')->first();
            $code = entryUniqueCode(strlen($entryType->prefix)+12, $entryType->prefix.'-'.date('ymd', strtotime($datetime)).'-', 'entries', 'code');
            
            $entry = \App\Models\PmsModels\Accounts\Entry::create([
                'code' => $code,
                'fiscal_year_id' => $fiscalYear->id,
                'entry_type_id' => $entryType->id,
                'tag_id' => $tag_id,
                'number' => (empty($number) ? $code : $number),
                'date' => date('Y-m-d', strtotime($datetime)),
                'time' => date('H:i:s', strtotime($datetime)),
                'exchange_rate_id' => $exchange_rate_id,
                'debit' => collect($items)->sum('debit'),
                'credit' => collect($items)->sum('credit'),
                'is_advance' => $is_advance,
                'advance_category_id' => $advance_category_id,
                'notes' => (empty($notes) ? $code : $notes),
            ]);

            reviewStatus($entry);

            foreach($items as $key => $item){
                if($item['debit'] > 0 || $item['credit'] > 0){
                    \App\Models\PmsModels\Accounts\EntryItem::create([
                        'entry_id' => $entry->id,
                        'cost_centre_id' => isset($item['cost_centre_id']) ? $item['cost_centre_id'] : 0,
                        'chart_of_account_id' => $item['chart_of_account_id'],
                        'amount' => ($item['debit'] > 0 ? $item['debit'] : $item['credit']),
                        'debit_credit' => ($item['debit'] > 0 ? 'D' : 'C'),
                        'narration' => isset($item['narration']) ? $item['narration'] : '',
                    ]);
                }
            }

            $reviewer = \App\User::role('Accounts-Reviewer')->first();
            if(isset($reviewer->id)){
                $message = '<span class="notification-links" data-title="Waiting for Review">A New '.$entryType->name.' Entry with code #'.$entry->code.' has been submitted and waiting for review</span>';
                CreateOrUpdateNotification('', $reviewer->id, $message, 'unread', 'accounting-review');
            }

            DB::commit();
            return [
                'success' => true,
                'message' => "Entry Has been saved successfully.",
                'entry' => $entry
            ];
        }catch (\Throwable $th){
            \DB::rollback();
            return [
                'success' => false,
                'message' => $th->getMessage()
            ];
        }
    }

    return [
        'success' => false,
        'message' => "No Items Available!"
    ];
}

function saveSupplierLedger($supplier_id, $date, $debit, $credit, $payment_type = 'cash', $payment_details = '', $notes = '', $bank_account_id = 0, $supplier_payment_id = 0){
    $opening_balance = supplierOpeningBalance($supplier_id);
    $closing_balance = ((($debit*-1)+$credit))+$opening_balance['balance'];

    return \App\Models\PmsModels\SupplierLedgers::create([
        'supplier_id' => $supplier_id,
        'supplier_payment_id' => $supplier_payment_id,
        'date' => $date,
        'opening_balance' => $opening_balance['balance'],
        'debit' => $debit,
        'credit' => $credit,
        'closing_balance' => $closing_balance,
        'payment_type' => $payment_type,
        'payment_details' => $payment_details,
        'notes' => $notes,
        'bank_account_id' => $bank_account_id
    ]);
}

function saveGLForObjects($parent, $object, $request, $field, $account_group_id){
    if(!empty($request->ledger_name[$field])){
        if(isset($object->id)){
            $object->name = $request->ledger_name[$field];
            $object->type = $request->ledger_type[$field];
            $object->exchange_rate_id = getExchangeRates(systemCurrency()->id, date('Y-m-d'), date('H:i:s'))['rate']->id;
            $object->opening_balance = $request->opening_balance[$field];
            $object->save();
        }else{
            $object = ChartOfAccount::create([
                'account_group_id' => $account_group_id,
                'code' => uniqueCodeWithoutPrefix(4,'chart_of_accounts','code'),
                'name' => $request->ledger_name[$field],
                'type' => $request->ledger_type[$field],
                'exchange_rate_id' => getExchangeRates(systemCurrency()->id, date('Y-m-d'), date('H:i:s'))['rate']->id,
                'opening_balance' => $request->opening_balance[$field],
                'notes' => $request->ledger_name[$field],
            ]);
        }

        $parent->$field = $object->id;
        $parent->save();
    }
}

function calculateDepreciationAmount($item, $from, $to){
    $from = (strtotime($item->batch->depreciation_start_date) > strtotime($from) ? $item->batch->depreciation_start_date : $from);

    $amount = 0;
    $depriciatedAmount = $item->depreciations->sum('amount');

    $percentage = $item->batch->depreciation_rate;

    $price = assetValue($item);

    $perDay = ($price > 0 && $percentage > 0 ? (($price*($percentage/100))/365) : 0);

    $date1 = new \DateTime($from);
    $date2 = new \DateTime($to);
    $days  = $date2->diff($date1)->format('%a');
    
    $amount = $days*$perDay;

    $due = $price-$depriciatedAmount;

    return systemDoubleValue($amount > $due ? $due : $amount);
}

function assetValue($item){
    $po_id = 0;
    $unit_price = 0;
    $vat_percentage = 0;

    $purchaseOrders = $item->batch->requisitionDeliveryItem->relRequisitionDelivery->relRequisition->purchaseOrders;
    if($purchaseOrders->count() > 0){
        foreach ($purchaseOrders as $purchaseOrder) {
            $purchaseOrderItem = $purchaseOrder->purchaseOrder->relPurchaseOrderItems->where('product_id', $item->batch->requisitionDeliveryItem->product_id)->first();
            if(isset($purchaseOrderItem->id)){
                $po_id = $purchaseOrderItem->po_id;
                $unit_price = $purchaseOrderItem->unit_price;
            }

            $quotationsItem = $purchaseOrder->purchaseOrder->relQuotation->relQuotationItems->where('product_id', $item->batch->requisitionDeliveryItem->product_id)->first();
            if(isset($quotationsItem->id)){
                $vat_percentage = $quotationsItem->vat_percentage;
            }
        }
    }

    $price = ($unit_price+($vat_percentage > 0 ? $unit_price*($vat_percentage/100) : 0));

    $costings = $item->batch->requisitionDeliveryItem->assetCostingEntries->sum('cost');
    $cost = ($costings > 0 ? $costings/$item->batch->items->count() : 0);

    return $price+$cost;
}

function entryItemCodes($entry, $type){
    return ChartOfAccount::whereIn('id', $entry->items->where('debit_credit', $type)->pluck('chart_of_account_id')->toArray())->pluck('code')->implode(', ');
}

function systemDoubleValue($value, $digits = 4){
    return sprintf('%.'.$digits.'f', floor($value*10000*($value>0?1:-1))/10000*($value>0?1:-1));
}

function savePOEntry($entry, $po_id, $type){
    if($entry['success']){
        PurchaseOrderEntry::updateOrCreate([
            'purchase_order_id' => $po_id,
            'type' => $type,
            'entry_id' => $entry['entry']->id,
        ],[
            'updated_at' => date('Y-m-d H:i:s')
        ]);
    }
}

function systemMoneyFormat($amount = 0, $symbol = ''){
    return implode('.', explode('.', number_format($amount, 2))).$symbol;
}

function getExchangeRates($currency_id, $date = false, $time = false, $id = false){
    $currency = \App\Models\PmsModels\Accounts\Currency::find($currency_id);

    $date = ($date ? $date : date('Y-m-d'));
    $time = ($time ? $time : date('H:i:s'));
    $rate = \App\Models\PmsModels\Accounts\ExchangeRate::where('currency_id', $currency_id)
    ->when($id, function($query) use($id){
        return $query->where('id', $id);
    })
    ->when(!$id, function($query) use($date, $time){
        return $query->where('datetime', '<=', $date.' '.$time);
    })
    ->orderBy('datetime', 'desc')
    ->first();

    $rates = false;
    if(isset($rate->id)){
        $exchangeRates = json_decode($rate->rates, true);
        if(is_array($exchangeRates) && count($exchangeRates) > 0){
            $rates = [];
            foreach($exchangeRates as $this_currency_id => $this_rate){
                $this_currency = \App\Models\PmsModels\Accounts\Currency::find($this_currency_id);
                if(isset($this_currency->id)){
                    $rates[$this_currency_id] = [
                        'currency' => $this_currency,
                        'rate' => $this_rate['rate'],
                        'description' => $this_rate['rate']
                    ];
                }
            }
        }
    }

    return [
        'currency' => $currency,
        'rate' => isset($rate->id) ? $rate : false,
        'rates' => $rates
    ];
}

function systemCurrency($currency_id = 0, $accountDefaultSettings = false){
    if(!$accountDefaultSettings){
        $accountDefaultSettings = accountDefaultSettings();
    }
    
    if($currency_id == 0){
        $currency_id = $accountDefaultSettings['currency_id'];
    }
    return \App\Models\PmsModels\Accounts\Currency::find($currency_id);
}

function exchangeRate($exchangeRate, $currency_id){
    $rate = getExchangeRates($exchangeRate->currency_id, false, false, $exchangeRate->id);
    $rates = (is_array($rate['rates']) ? $rate['rates'] : json_decode($rate['rates'], true));
    if(isset($rates[$currency_id]['rate'])){
        return $rates[$currency_id]['rate'];
    }

    return 1;
}

function loanCycles(){
    return [
        'monthly' => [
            'name' => 'Monthly',
            'days' => 30,
        ],
        'quarterly' => [
            'name' => 'Quarterly',
            'days' => 90,
        ],
        'semianually' => [
            'name' => 'Semi-anually',
            'days' => 180,
        ],
        'annually' => [
            'name' => 'annually',
            'days' => 360,
        ]
    ];
}

function sumOfSendRFP($product_id, $requisition_id, $delivery = true){
    return \App\Models\PmsModels\RequisitionDeliveryItem::where('product_id', $product_id)
        ->when($delivery, function($query) use($requisition_id){
            return $query->whereHas('relRequisitionDelivery', function($query) use($requisition_id){
                $query->where('requisition_id', $requisition_id);
            });
        })
        ->whereHas('relRequisitionDelivery.relRequisition', function($query){
            return $query->where('status', 1)
                         ->where('request_status','send_rfp')
                         ->whereHas('requisitionItems', function($query){
                            $query->where('is_send','no');
                         });
        })
        ->sum('delivery_qty');
}

function FixedAssetBatchItemUserData($item)
{
    return FixedAssetBatchItemUser::where([
        'fixed_asset_batch_item_id' => $item->id,
        'is_taken' => 0,
    ])->orderBy('from', 'desc')->first();
}

function saveCheque($bank_account_id, $entry_id, $supplier_ledger_id = 0, $datetime = false, $source = '', $type = '', $debit_credit = 'C', $amount = 0){
    ChequeRegister::updateOrCreate([
        'bank_account_id' => $bank_account_id,
        'entry_id' => $entry_id,
        'supplier_ledger_id' => $supplier_ledger_id,
    ], [
        'datetime' => $datetime ? $datetime : date('Y-m-d H:i:s'),
        'source' => $source,
        'type' => $type,
        'debit_credit' => $debit_credit,
        'amount' => $amount,
    ]);
}