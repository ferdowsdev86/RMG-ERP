<?php
use App\Models\Hr\Unit;
use Illuminate\Support\Facades\DB;
use App\Models\PmsModels\Accounts\Entry;
use \App\Models\PmsModels\QuotationsItems;
use \App\Models\PmsModels\Accounts\Company;
use \App\Models\PmsModels\Accounts\EntryItem;
use \App\Models\PmsModels\Accounts\EntryType;
use \App\Models\PmsModels\Accounts\AuditEntryItem;
use \App\Models\FixedAssets\AssetCostingEntry;
use \App\Models\PmsModels\Accounts\CostCentre;
use \App\Models\PmsModels\Accounts\AccountGroup;
use \App\Models\PmsModels\Accounts\Currency;
use \App\Models\PmsModels\Accounts\ExchangeRate;
use App\Models\PmsModels\Accounts\ChequeBookPage;
use \App\Models\PmsModels\Accounts\ChartOfAccount;
use \App\Models\PmsModels\Accounts\ChequeRegister;
use App\Models\FixedAssets\FixedAssetBatchItemUser;
use \App\Models\PmsModels\Purchase\PurchaseOrderItem;
use \App\Models\PmsModels\Purchase\PurchaseOrderEntry;
use \App\Models\PmsModels\Accounts\AccountDefaultSettings;
use App\Models\PmsModels\Accounts\AuditEntry;
use \App\Models\PmsModels\Accounts\FiscalYear;
use App\Models\PmsModels\Accounts\UnrealizedCurrencyEventSetting;
use App\Models\PmsModels\CoaOb;
use App\Models\PmsModels\CoaObAudit;

function get_cash_ledgers(){
    $groups = AccountGroup::whereIn('id', [221,222])->get();
    $arr = [];
    foreach($groups as $group){
        $coas = ChartOfAccount::with(['hr_unit'])->where('account_group_id', $group->id)->get(['id', 'code', 'name', 'unit_id']);
        $arr[] = (object) [
            'id'    => $group->id,
            'name'  => $group->name,
            'code'  => $group->code,
            'unit_id' => auth()->user()->employee->as_unit_id,
            'coas'  => $coas
        ];
    }

    return $arr;
}

function getCostCentres($ledger = false, $company_id = 0){
    $companies = Company::has('costCentres')
    ->with([
        'costCentres'
    ])
    ->when($company_id > 0, function($query) use($company_id){
        return $query->where('id', $company_id);
    })
    ->get();

    $costCentres = ($company_id > 0 ? '' : '<option selected value="" data-company-id="">Choose Cost Centre</option>');
    if(isset($companies[0])){
        foreach($companies as $key => $company){
            $costCentres .= '<optgroup label="['.$company->code.'] '.$company->name.'">';
            foreach($company->costCentres as $key => $costCentre){
                $show = ($ledger ? (isset($costCentre->chartOfAccount->id) ? true : false) : true);
                if($show){
                    $costCentres .= '<option value="'.$costCentre->id.'"  data-company-id="'.$costCentre->company_id.'">&nbsp;&nbsp;['.$costCentre->code.'] '.$costCentre->name.'</option>';
                }
            }
            $costCentres .= '</optgroup>';
        }
    }

    return $costCentres;
}

function unitWiseCostCenters($unit_id = 0,$with_common='no')
{
    $units = Unit::has('cost_centers')
    ->with('cost_centers')
    ->when($unit_id > 0, function($query) use($unit_id){
        return $query->where('hr_unit_id', $unit_id);
    })
    ->get();
    $data = [];
    $data[] = ['id' => null, 'selectable' => false, 'value' => '','account_group'=>null,'company_id'=>null];
    if(!$units->isEmpty()){
        foreach($units as $key => $unit){
            $data[] = ['id' => null, 'selectable' => false, 'value' => $unit->hr_unit_name,'account_group'=>null,'company_id'=>$unit->company_id,'unit_id' => $unit->hr_unit_id];
            foreach($unit->cost_centers as $key => $costCentre){
                if($with_common == 'no')
                {
                    if($costCentre->account_group_id)
                    {
                        $data[] = ['id' => $costCentre->id, 'selectable' => true, 'value' => '  ['.$costCentre->code.'] '.$costCentre->name.' ('.$unit->hr_unit_short_name.')',
                        'account_group' => $costCentre->account_group_id,'company_id' => $costCentre->company_id,'department_id' => $costCentre->hr_department_id,'unit_id' => $unit->hr_unit_id];
                    }
                }else{
                    $data[] = ['id' => $costCentre->id, 'selectable' => true, 'value' => '  ['.$costCentre->code.'] '.$costCentre->name.' ('.$unit->hr_unit_short_name.')',
                    'account_group' => $costCentre->account_group_id,'company_id' => $costCentre->company_id,'department_id' => $costCentre->hr_department_id,'unit_id' => $unit->hr_unit_id];
                }
            }
        }
    }
    return $data;
}

function getUnitCostCentres($ledger = false, $unit_id = 0,$with_common='no'){
    $units = Unit::has('cost_centers')
    ->with([
        'cost_centers'
    ])
    ->when($unit_id > 0, function($query) use($unit_id){
        $query->where('hr_unit_id', $unit_id);
    })
    ->get();

    $costCentres = ($unit_id > 0 ? '' : '<option selected value="" data-company-id="">Choose Cost Center</option>');
    if(!$units->isEmpty()){
        foreach($units as $key => $unit){
            $costCentres .= '<optgroup label="['.$unit->hr_unit_name.']">';
            foreach($unit->cost_centers as $key => $costCentre){
                if($with_common == 'no')
                {
                    if($costCentre->account_group_id)
                    {
                        $show = ($ledger ? (isset($costCentre->chartOfAccount->id) ? true : false) : true);
                        if($show){
                            $costCentres .= '<option value="'.$costCentre->id.'" data-account_group_id="'.$costCentre->account_group_id.'"  data-company-id="'.$costCentre->company_id.'">&nbsp;&nbsp;['.$costCentre->code.'] '.$costCentre->name.'</option>';
                        }
                    }
                }else{
                    $show = ($ledger ? (isset($costCentre->chartOfAccount->id) ? true : false) : true);
                    if($show){
                        $costCentres .= '<option value="'.$costCentre->id.'" data-account_group_id="'.$costCentre->account_group_id.'"  data-company-id="'.$costCentre->company_id.'">&nbsp;&nbsp;['.$costCentre->code.'] '.$costCentre->name.'</option>';
                    }
                }
            }

            $costCentres .= '</optgroup>';
            //$costCentres .= getMDSirCostCentres();
        }

    }

    return $costCentres;
}

function getMDSirCostCentres($ledger = false, $unit_id = 0,$with_common='no'){
    $units = Unit::has('cost_centers')
    ->with([
        'cost_centers' => function ($query) {
            $query->whereIn('id', Entry::$md_sir_cost_centre);
        }
    ])
    ->get();

    $costCentres = ($unit_id > 0 ? '' : '<optgroup label="MD Sir Cost Centers">');
    if(!$units->isEmpty()){
        foreach($units as $key => $unit){
            foreach($unit->cost_centers as $key => $costCentre){
                if($with_common == 'no')
                {
                    if($costCentre->account_group_id)
                    {
                        $show = ($ledger ? (isset($costCentre->chartOfAccount->id) ? true : false) : true);
                        if($show){
                            $costCentres .= '<option value="'.$costCentre->id.'" data-account_group_id="'.$costCentre->account_group_id.'"  data-company-id="'.$costCentre->company_id.'">&nbsp;&nbsp;['.$costCentre->code.'] '.$costCentre->name.'</option>';
                        }
                    }
                }else{
                    $show = ($ledger ? (isset($costCentre->chartOfAccount->id) ? true : false) : true);
                    if($show){
                        $costCentres .= '<option value="'.$costCentre->id.'" data-account_group_id="'.$costCentre->account_group_id.'"  data-company-id="'.$costCentre->company_id.'">&nbsp;&nbsp;['.$costCentre->code.'] '.$costCentre->name.'</option>';
                    }
                }
            }
        }
    }

    $costCentres .= '</optgroup>';

    return $costCentres;
}

function accountDefaultSettings(){
    $settings = AccountDefaultSettings::find(1);
    /*$array = \Schema::getColumnListing('pms.account_default_settings');*/
    $array = array_keys($settings->getOriginal());
    $data = [];
    foreach($array as $key => $value){
        if(!in_array($value, ['id', 'created_by', 'updated_by', 'created_at', 'updated_at'])){
            $data[$value] = isset($settings->{$value}) ? $settings->{$value} : 0;
        }
    }
    return $data;
}

function unrealizedCurrencyEventSettings(){
    $settings = UnrealizedCurrencyEventSetting::find(1);
    $array = \Schema::getColumnListing('unrealized_currency_event_settings');
    $data = [];
    foreach($array as $key => $value){
        $data[$value] = in_array($value, ['asset_ledgers', 'liability_ledgers']) ? json_decode($settings->$value, true) : $settings->$value;
    }
    return $data;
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
                $childrenGroups = $all['groups']->where('parent_id', $group->id)->sortBy('code');
                $accounts = $all['accounts']->where('account_group_id', $group->id)->sortBy('code');
                $delete = (!isset($group->parent->id) && ($childrenGroups->count() > 0 || $accounts->count() > 0)) || (isset($group->parent->id) && ($childrenGroups->count() > 0 || $accounts->count() > 0)) ? false : true;
                $approval = view('accounting.backend.pages.approval',['object' => $group, 'table' => 'account_groups'])->render();
                if(isset($group->parent->id) && $group->parent->is_approved != 'approved'){
                    $approval = '';
                }

                $data .= '<tr class="group-'.$group->id.' levels level-'.($step+1).' coa" data-code="'.$group->code.'" data-name="'.$group->name.'">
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
                        $data .= '<tr class="account-'.$account->id.' levels level-'.($step+1).' coa" data-code="'.$account->code.'" data-name="'.$account->name.'">
                                    <td>'.spaces($step, 1).$account->code.'</td>
                                    <td>'.spaces($step, 1).$account->name.($account->unit_id ? '('.optional($account->hr_unit)->hr_unit_short_name.')' : '').'</td>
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

function accountGroupsAudit($groups = 0, $step = 0, $actions = true, $level = 1, $all = []){
    if($step == 0){
        $groups = $all['groups']->where('parent_id', 0)->sortBy('code');
    }

    $data = '';
    if($groups->count() > 0){
        foreach ($groups as $key => $group) {
            if($level >= $step){
                $childrenGroups = $all['groups']->where('parent_id', $group->id)->sortBy('code');
                $accounts = $all['accounts']->where('account_group_id', $group->id)->sortBy('code');
                $delete = (!isset($group->parent->id) && ($childrenGroups->count() > 0 || $accounts->count() > 0)) || (isset($group->parent->id) && ($childrenGroups->count() > 0 || $accounts->count() > 0)) ? false : true;
                $approval = view('accounting.backend.pages.approval',['object' => $group, 'table' => 'account_groups'])->render();
                if(isset($group->parent->id) && $group->parent->is_approved != 'approved'){
                    $approval = '';
                }

                $data .= '<tr class="group-'.$group->id.' levels level-'.($step+1).' coa" data-code="'.$group->code.'" data-name="'.$group->name.'">
                <td><strong>'.spaces($step).$group->code.'</strong></td>
                <td><strong>'.spaces($step).$group->name.'</strong></td>
                <td class="text-center" style="text-align: center"><strong>['.($childrenGroups->count() > 0 ? ($group->group_code_starts_at.'-'.$group->group_code_ends_at) : ($group->coa_code_starts_at.'-'.$group->coa_code_ends_at)).']</strong></td>
                <td class="text-center" style="text-align: center"><strong>Group</strong></td>
                <td class="text-center" style="text-align: center"><strong>'.$group->accountClass->name.'</strong></td>
                <td class="text-center" style="text-align: center">'.view('accounting.backend.pages.approval-stage',['object' => $group])->render().'</td>';
                if($actions){
                    $data .= '<td class="action-td text-center" style="text-align: center">';
                    if(auth()->user()->can('account-groups-edit')){
                        $data .= '<a class="btn btn-xs btn-primary" href="'.url('audit/account-groups/'.$group->id.'/edit').'"><i class="la la-edit"></i></a>&nbsp;';
                    }

                    if($delete && auth()->user()->can('account-groups-delete')){
                        $data .= '<a class="btn btn-xs btn-danger" onclick="deleteMe($(this))" data-src="'.route('audit.account-groups.destroy', $group->id).'" data-row-class="group-'.$group->id.'"><i class="la la-trash"></i></a>&nbsp;';
                    }
                    $data .= $approval.'      </td>';
                }
                $data .= '</tr>';

                if($accounts->count() > 0){
                    foreach($accounts as $key => $account){
                        $approval = ($group->is_approved == 'approved' ? view('accounting.backend.pages.approval',['object' => $account, 'table' => 'chart_of_accounts'])->render() : '');
                        $data .= '<tr class="account-'.$account->id.' levels level-'.($step+1).' coa" data-code="'.$account->code.'" data-name="'.$account->name.'">
                        <td>'.spaces($step, 1).$account->code.'</td>
                        <td>'.spaces($step, 1).$account->name.($account->unit_id ? '('.optional($account->hr_unit)->hr_unit_short_name.')' : '').'</td>
                        <td class="text-center" style="text-align: center"></td>
                        <td class="text-center" style="text-align: center">Ledger</td>
                        <td class="text-center" style="text-align: center"><strong>'.$group->accountClass->name.'</strong></td>
                        <td class="text-center" style="text-align: center">'.view('accounting.backend.pages.approval-stage',['object' => $account])->render().'</td>';
                        if($actions){
                            $data .= '<td class="action-td text-center" style="text-align: center">';
                            if(auth()->user()->can('chart-of-accounts-edit')){
                                $data .= '<a class="btn btn-xs btn-primary" href="'.url('audit/coa/'.$account->id.'/edit').'"><i class="la la-edit"></i></a>&nbsp;';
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
                    $data .= accountGroupsAudit($childrenGroups, $step+1, $actions, $level, $all);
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
                $childrenGroups = $all['groups']->where('parent_id', $group->id)->sortBy('code');
                $accounts = $all['accounts']->where('account_group_id', $group->id)->sortBy('code');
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

function chartOfAccountsOptions($groups, $chosen = 0, $step = 0, $all = [], $unit_id = null, $nospace = null){
    if($step == 0){
        $groups = $all['groups']->where('parent_id', 0)->sortBy('code');
    }

    $data = '';
    if($groups->count() > 0){
        foreach ($groups as $key => $group) {
            $data .= '<option disabled style="color: red !important">'.spaces($step).'['.$group->code.'] '.$group->name.'</option>';

            $accounts = $all['accounts']->where('account_group_id', $group->id);
            if($accounts->count() > 0){
                foreach($accounts as $key => $account){
                    //get unit wise bank accounts in custom journal entry module
                    if($unit_id){
                        $combine_units = [8, 17];
                        if(in_array($unit_id, $combine_units)){
                            $unit_id = 2;
                        }

                        if(in_array($account->account_group_id, [157,211]) && $account->unit_id == $unit_id){
                            $data .=    '<option data-closing-balance="0" value="'.$account->id.'" '.($chosen == $account->id ? 'selected' : '').'>'. ($nospace ? '' : spaces($step+2)) .'['.$account->code.' - U'.$account->unit_id.' - G'.$account->account_group_id.'] '.$account->name.'</option>';
                        } else if(!in_array($group->id, [157,211])) {
                            $data .=    '<option data-closing-balance="0" value="'.$account->id.'" '.($chosen == $account->id ? 'selected' : '').'>'. ($nospace ? '' : spaces($step+2)) .'['.$account->code.'] '.$account->name.'</option>';
                        }
                    } else {
                        $data .=    '<option data-closing-balance="0" value="'.$account->id.'" '.($chosen == $account->id ? 'selected' : '').'>'. ($nospace ? '' : spaces($step+2)) .'['.$account->code.'] '.$account->name.'</option>';
                    }
                }
            }

            $childrenGroups = $all['groups']->where('parent_id', $group->id);
            if($childrenGroups->count() > 0){
                $data .= chartOfAccountsOptions($childrenGroups, $chosen, $step+1, $all, $unit_id, $nospace);
            }
        }
    }

    return $data;
}

function getAllGroupAndLedgers($terms = null,$group_ids = []){
    $qry = ChartOfAccount::with([
        'exchangeRate.currency','hr_unit'
    ])->when(count($group_ids) > 0,function($q) use ($group_ids){
        $q->whereIn('account_group_id',$group_ids);
    });

    if($terms){
        $qry = $qry->select('id', 'code', 'name', 'account_group_id')
        ->where("name", "like", "%".$terms."%")
        ->orWhere('code', "like", "%".$terms."%");
    }

    $qry = $qry->get();
    return [
        'groups' => AccountGroup::with(['parent', 'accountClass', 'chartOfAccounts'])->when(count($group_ids) > 0,function($q) use ($group_ids){
            $q->whereIn('id',$group_ids);
        })->get(),
        'accounts' => $qry, //ChartOfAccount::with(['exchangeRate.currency','hr_unit'])->get()
    ];
}

function getAllGroupAndLedgers2($terms = null){
    $master_qry = DB::table('pms.chart_of_accounts as coa')
    ->join('pms.account_groups as ag', 'ag.id', 'coa.account_group_id')
    ->select(
        'ag.id',
        'ag.name',
        'ag.code',
        'ag.parent_id',
    );

    if($terms){
        $master_qry = $master_qry->where(function($q) use ($terms){
            $q->where("coa.name", "like", "%".$terms."%")
            ->orWhere("coa.code", "like", "%".$terms);
        });
    }

    $master_qry = $master_qry->groupBy('coa.account_group_id')->get();

    $master_data = [];
    foreach($master_qry as $master_ftc){
        $coa = DB::table('pms.chart_of_accounts')
            ->select(
                'id', 'code', 'name'
            );

            if($terms){
                $coa = $coa->where(function($q) use ($terms, $master_ftc){
                    $q->where("account_group_id", $master_ftc->id)
                    ->where("name", "like", "%".$terms."%")
                    ->orWhere("code", "like", "%".$terms);
                });
            }

        $coa = $coa->get()->toArray();

        $mdata = (object) [
            'id' =>  '4.'.$master_ftc->id,
            'name' => $master_ftc->name,
            'code' => $master_ftc->code,
            'parent_id' => $master_ftc->parent_id,
            'strlen' => strlen($master_ftc->code),
            'main' => $coa
        ];

        $parent_qry1 = DB::table('pms.account_groups')->select('id', 'parent_id', 'name', 'code')->where('id', $master_ftc->parent_id);
        if($parent_qry1->exists()){
            $parent_qry1 = $parent_qry1->first();

            $abc2 = (object) [
                'id' => '3.'.$parent_qry1->id,
                'name' => $parent_qry1->name,
                'code' => $parent_qry1->code,
                'parent_id' => $parent_qry1->parent_id,
                'data' => $mdata
            ];

            $parent_qry2 = DB::table('pms.account_groups')->select('id', 'parent_id', 'name', 'code')->where('id', $parent_qry1->parent_id);
            if($parent_qry2->exists()){
                $parent_qry2 = $parent_qry2->first();
                $abc3 = (object) [
                    'id' => '2.'.$parent_qry2->id,
                    'name' => $parent_qry2->name,
                    'code' => $parent_qry2->code,
                    'parent_id' => $parent_qry2->parent_id,
                    'data' => (object) $abc2
                ];

                $parent_qry3 = DB::table('pms.account_groups')->select('id', 'parent_id', 'name', 'code')->where('id', $parent_qry2->parent_id);
                if($parent_qry3->exists()){
                    $parent_qry3 = $parent_qry3->first();
                    $abc = (object) [
                        'id' =>  '1.'.$parent_qry3->id,
                        'name' => $parent_qry3->name,
                        'code' => $parent_qry3->code,
                        'parent_id' => $parent_qry3->parent_id,
                        'data' => (object) $abc3
                    ];
                } else {
                    $abc = $abc3;
                }
            } else {
                $abc = $abc2;
            }
        } else {
            $abc = $mdata;
        }

        $master_data[] = $abc;
    }

    //return $master_data;

    $label_1 = [];
    $label_2 = [];
    $label_3 = [];
    $label_4 = [];
    $testing_rslt = "";
    foreach($master_data as $k => $ftc){
        $main_1 = @$ftc->data->main;
        $main_2 = @$ftc->data->data->main;
        $main_3 = @$ftc->data->data->data->main;

        $data_1 = @$ftc->data;
        $data_2 = @$ftc->data->data;
        $data_3 = @$ftc->data->data->data;

        //$testing_rslt .= gettype($data_1).' - '.gettype($main_1).' >> ';
        //$testing_rslt .= gettype($data_2).' - '.gettype($main_2).' >> ';
        //$testing_rslt .= gettype($data_3).' - '.gettype($main_3).'<br>';

        //object - NULL >> object - array >> NULL - NULL<br>object - NULL >> object - NULL >> object - array<br>object - NULL >> object - NULL >> object - array<br>object - NULL >> object - array >> NULL - NULL<br>object - NULL >> object - array >> NULL - NULL<br>

        if(!in_array($ftc->code, $label_1)){
            $label_1[] = $ftc->code;
            $testing_rslt .= '<li class="disabled"><a role="option" class="dropdown-item disabled" style="color: red !important;" id="bs-select-2-'.$k.'" aria-disabled="true" tabindex="-1"><span class="text">['.$ftc->code.'] '.$ftc->name.'</span></a></li>';
        }

        if($data_1 && gettype($data_1) == 'object' && !in_array($data_1->code, $label_2)){
            $label_2[] = $data_1->code;
            $testing_rslt .= '<li class="disabled"><a role="option" class="dropdown-item disabled" style="color: red !important;" id="bs-select-2-'.$k.'" aria-disabled="true" tabindex="-1"><span class="text ml-2">['.$data_1->code.'] '.$data_1->name .'</span></a></li>';

            if(gettype($main_1) == 'array'){
                foreach($main_1 as $main_1_ftc){
                    $testing_rslt .= '<li rid="'.$main_1_ftc->id.'"><a role="option" class="dropdown-item" id="bs-select-2-'.$k.'" tabindex="0" aria-setsize="591" aria-posinset="'.$main_1_ftc->id.'"><span class="text ml-4">['.$main_1_ftc->code.'] '.$main_1_ftc->name .'</span></a></li>';
                    //$testing_rslt .= '--['.$main_1_ftc->code.'] '.$main_1_ftc->name .'<br>';
                }
            }
        }

        if($data_2 && gettype($data_2) == 'object' && !in_array($data_2->code, $label_3)){
            $label_3[] = $data_2->code;
            $testing_rslt .= '<li class="disabled"><a role="option" class="dropdown-item disabled" style="color: red !important;" id="bs-select-2-'.$k.'" aria-disabled="true" tabindex="-1"><span class="text ml-4">['.$data_2->code.'] '.$data_2->name.'</li>';
            if(gettype($main_2) == 'array'){
                foreach($main_2 as $main_2_ftc){
                    $testing_rslt .= '<li rid="'.$main_2_ftc->id.'"><a role="option" class="dropdown-item" id="bs-select-2-'.$k.'" tabindex="0" aria-setsize="591" aria-posinset="'.$main_2_ftc->id.'"><span class="text ml-6">['.$main_2_ftc->code.'] '.$main_2_ftc->name .'</span></a></li>';
                    //$testing_rslt .= '---['.$main_2_ftc->code.'] '.$main_2_ftc->name .'<br>';
                }
            }
        }

        if($data_3 && gettype($data_3) == 'object' && !in_array($data_3->code, $label_4)){
            $label_4[] = $data_3->code;
            $testing_rslt .= '<li class="disabled"><a role="option" class="dropdown-item disabled" style="color: red !important;" id="bs-select-2-'.$k.'" aria-disabled="true" tabindex="-1"><span class="text ml-6">['.$data_3->code.'] '.$data_3->name.'</span></a></li>';
            if(gettype($main_3) == 'array'){
                foreach($main_3 as $main_3_ftc){
                    $testing_rslt .= '<li rid="'.$main_3_ftc->id.'"><a role="option" class="dropdown-item" id="bs-select-2-'.$k.'" tabindex="0" aria-setsize="591" aria-posinset="'.$main_3_ftc->id.'"><span class="text ml-8">['.$main_3_ftc->code.'] '.$main_3_ftc->name .'</span></a></li>';
                    //$testing_rslt .= '----['.$main_3_ftc->code.'] '.$main_3_ftc->name .'<br>';
                }
            }
        }
    }

    return $testing_rslt;
}

function chartOfAccounts($groups, $chosen = 0, $step = 0, $all = [], $data)
{
    if ($step == 0) {
        $groups = $all['groups']->where('parent_id', 0)->sortBy('code');
    }

    if ($groups->count() > 0) {
        foreach ($groups as $key => $group) {
            // $data[] = ['id' => null, 'selectable' => false, 'value' => spaces2($step) . '[' . $group->code . '] ' . $group->name, 'selected' => false];
            $accounts = $all['accounts']->where('account_group_id', $group->id);
            if ($accounts->count() > 0) {
                foreach ($accounts as $key => $account) {
                    // $data[] = ['id' => $account->id, 'selectable' => true, 'value' => spaces2($step + 2) . '[' . $account->code . '] ' . $account->name, 'selected' => $chosen == $account->id ? true : false];
                    $data[] = ['id' => $account->id, 'selectable' => true, 'value' =>  '[' . $account->code . '] ' . $account->name, 'selected' => $chosen == $account->id ? true : false];
                }
            }

            $childrenGroups = $all['groups']->where('parent_id', $group->id);
            if ($childrenGroups->count() > 0) {
                $data = chartOfAccounts($childrenGroups, $chosen, $step + 1, $all, $data);
            }
        }
    }

    return $data;
}
function chartOfAccountsWithGroup($groups, $step = 0, $all = [], $data)
{
    if ($step == 0) {
        $groups = $all['groups']->where('parent_id', 0)->sortBy('code');
    }

    if ($groups->count() > 0) {
        foreach ($groups as $key => $group) {
            $data[] = ['id' => null, 'selectable' => false, 'value' => spaces2($step) . '[' . $group->code . '] ' . $group->name];

            $accounts = $all['accounts']->where('account_group_id', $group->id);
            if ($accounts->count() > 0) {
                foreach ($accounts as $key => $account) {
                    $data[] = ['id' => $account->id, 'selectable' => true, 'value' => spaces2($step + 1) . '[' . $account->code . '] ' . $account->name.($account->unit_id ? ' ('.$account->hr_unit->hr_unit_short_name.')' : ''),'account_group_id' => $account->account_group_id];
                    // $data[] = ['id' => $account->id, 'selectable' => true, 'value' =>  '[' . $account->code . '] ' . $account->name, 'selected' => $chosen == $account->id ? true : false];
                }
            }

            $childrenGroups = $all['groups']->where('parent_id', $group->id);
            if ($childrenGroups->count() > 0) {
                $data = chartOfAccountsWithGroup($childrenGroups, $step + 1, $all, $data);
            }
        }
    }

    return $data;
}

function getAccounts($account_group_id){
    return ChartOfAccount::where('account_group_id', $account_group_id)->get();
}

function ledgerOpeningBalance($group, $account, $currency_id = 1, $company_id = 0, $fiscal_year_id = 0, $carryForwarded = []){
    $rate = ($currency_id != $account->exchangeRate->currency_id ? exchangeRate($account->exchangeRate, $currency_id) : 1);
    $opening_balance = actualValue($group->accountClass, $account->type, $account->opening_balance*$rate);

    $carryForwardedAmount = 0;
    if(isset($carryForwarded[0]) && $carryForwarded->where('chart_of_account_id', $account->id)->count() > 0){
        foreach($carryForwarded->where('chart_of_account_id', $account->id) as $key => $carry){
            $rate = ($currency_id != $carry->fiscalYearClosing->exchangeRate->currency_id ? exchangeRate($carry->fiscalYearClosing->exchangeRate, $currency_id) : 1);
            $carryForwardedAmount += $carry->carry_forwarding_amount*$rate;
        }
    }

    return $opening_balance+$carryForwardedAmount;
}

function actualValue($class, $type, $amount = 0){
    $positive = isPositive($class, $type);
    $amount = ($positive ? $amount : ($amount*(-1)));
    return ($amount == -0 ? 0 : $amount);
}

function isPositive($class, $type){
    $positive = false;
    if($type == "D"){
        $positive = true;
        // $positive = ($class->is_debit_positive == 1 ? true : false);
    }elseif($type == "C"){
        $positive = false;
        // $positive = ($class->is_credit_positive == 1 ? true : false);
    }

    return $positive;
}

function ledgerBalance($group, $account, $type, $from = false, $to = false, $currency_id = 1, $exchangeRates = [], $entryItems = [], $all = [], $company_id = 0, $fiscal_year_id = 0, $carryForwarded = []){

    if($from && $to){
       $items = $entryItems->where('entry.date', '>=', $from)
        ->where('entry.date', '<=', $to)
        ->where('chart_of_account_id', $account->id)
        ->where('debit_credit', $type);
    } else if($to) {
        $items = $entryItems->where('entry.date', '>=', $to)
        ->where('chart_of_account_id', $account->id)
        ->where('debit_credit', $type);
    }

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

            if($from && $to){
                $itemAmounts = $entryItems->where('entry.date', '>=', $from)
                ->where('entry.date', '<=', $to)
                ->where('chart_of_account_id', $account->id)
                ->where('debit_credit', $type);
            } else if($to){
                $itemAmounts = $entryItems->where('entry.date', '>=', $to)
                ->where('chart_of_account_id', $account->id)
                ->where('debit_credit', $type);
            }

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

function ledgerClosingBalance($group, $account, $from = false, $to = false, $currency_id = 1, $exchangeRates = [], $entryItems = [], $all = [], $company_id = 0, $fiscal_year_id = 0, $carryForwarded = []){
    //$fiscalYear = FiscalYear::find($fiscal_year_id);
    $opening_balance = 0;
    $debit = 0;
    $credit = 0;
    if(isset($account->id)){
        $opening_balance = ledgerOpeningBalance($group, $account, $currency_id, $company_id, $fiscal_year_id, $carryForwarded);

        //$opening_debit = ledgerBalance($group, $account, 'D', $fiscalYear->start, date('Y-m-d', strtotime($from.' -1 days')), $currency_id, $exchangeRates, $entryItems, $all, $company_id, $fiscal_year_id, $carryForwarded);
        $opening_debit = ledgerBalance($group, $account, 'D', $from, $to, $currency_id, $exchangeRates, $entryItems, $all, $company_id, $fiscal_year_id, $carryForwarded);
        //$opening_credit = ledgerBalance($group, $account, 'C', $fiscalYear->start, date('Y-m-d', strtotime($from.' -1 days')), $currency_id, $exchangeRates, $entryItems, $all, $company_id, $fiscal_year_id, $carryForwarded);
        $opening_credit = ledgerBalance($group, $account, 'C', $from, $to, $currency_id, $exchangeRates, $entryItems, $all, $company_id, $fiscal_year_id, $carryForwarded);

        $debit = ledgerBalance($group, $account, 'D', $from, $to, $currency_id, $exchangeRates, $entryItems, $all, $company_id, $fiscal_year_id, $carryForwarded);
        $credit = ledgerBalance($group, $account, 'C', $from, $to, $currency_id, $exchangeRates, $entryItems, $all, $company_id, $fiscal_year_id, $carryForwarded);
    }

    return [
        'opening_balance' => $opening_balance+$opening_debit+$opening_credit,
        'debit' => $debit,
        'credit' => $credit,
        'balance' => $debit+$credit+($opening_balance+$opening_debit+$opening_credit),
    ];
}

function unit_opening_balance($unit_id, $cost_center = null, $date_up_to, $chart_of_account_id, $ledgerStatement = null){
    $cost_center_id = $cost_center;
    $qry = EntryItem::with(['entry', 'costCentre.unit'])
    ->whereHas('entry', function($query) use($date_up_to){
        return $query->whereDate('date', '<', $date_up_to)->whereDate('date', '>', '2024-10-31');
    });

    if($unit_id){
        $qry = $qry->where('unit_id', $unit_id);
    }
    
    $qry = $qry->where('chart_of_account_id', $chart_of_account_id);

    if($cost_center){
        //ict = 22
        $cost_center_id = DB::table('pms.cost_centres')->where("hr_unit_id", $unit_id)->where('name', $cost_center)->first()->id;
        $qry = $qry->where('cost_centre_id', $cost_center_id);
    }

    $qry = $qry->select(
        DB::raw("sum(CASE WHEN debit_credit = 'D' THEN amount ELSE -amount END) as op_balance")
    )->first();

    $ob = DB::table('pms.chart_of_accounts')->find($chart_of_account_id);
    
    if($ledgerStatement){
        $CoaOb = CoaOb::where('unit_id', $unit_id)->where('coa_id', $chart_of_account_id)->first();
        $op_balance = $qry->op_balance;
        if($CoaOb){
            if($CoaOb->balance_type == 'D'){
                $op_balance += $CoaOb->amount;
            } else if($CoaOb->balance_type == 'C'){
                $op_balance -= $CoaOb->amount;
            }
        }
        return [
            'opening_balance' => $op_balance
        ];    
    }

    return [
        'opening_balance' => ($ob ? $ob->opening_balance : 0) + $qry->op_balance
    ];
}
function audit_unit_opening_balance($unit_id, $cost_center = null, $date_up_to, $chart_of_account_id, $ledgerStatement = null){
    $cost_center_id = $cost_center;
    $qry = AuditEntryItem::with(['entry', 'costCentre.unit'])
    ->whereHas('entry', function($query) use($date_up_to){
        return $query->whereDate('date', '<', $date_up_to)->whereDate('date', '>', '2024-10-31');
    });

    if($unit_id){
        $qry = $qry->where('unit_id', $unit_id);
    }
    
    $qry = $qry->where('chart_of_account_id', $chart_of_account_id);

    if($cost_center){
        //ict = 22
        $cost_center_id = DB::table('pms.cost_centres')->where("hr_unit_id", $unit_id)->where('name', $cost_center)->first()->id;
        $qry = $qry->where('cost_centre_id', $cost_center_id);
    }

    $qry = $qry->select(
        DB::raw('(sum(CASE WHEN debit_credit = "D" THEN amount ELSE 0 END) - sum(CASE WHEN debit_credit = "C" THEN amount ELSE 0 END)) as op_balance')
    )->first();

    $ob = DB::table('pms.chart_of_accounts')->find($chart_of_account_id);
    
    if($ledgerStatement){
        $CoaOb = CoaObAudit::where('unit_id', $unit_id)->where('coa_id', $chart_of_account_id)->first();
        $op_balance = $qry->op_balance;
        if($CoaOb){
            if($CoaOb->balance_type == 'D'){
                $op_balance += $CoaOb->amount;
            } else if($CoaOb->balance_type == 'C'){
                $op_balance -= $CoaOb->amount;
            }
        }
        return [
            'opening_balance' => $op_balance
        ];    
    }

    return [
        'opening_balance' => ($ob ? $ob->opening_balance : 0) + $qry->op_balance
    ];
}

function getGroupAmount($group, $accounts, $type, $currency_id, $exchangeRates = [], $all = [], $company_id = 0, $fiscal_year_id = 0, $carryForwarded = []){
    $array = $all['accounts']->whereIn('id', $accounts)
    ->where('type', $type);

    $array = $array->filter(function ($entity, $key) use($currency_id) {
        return $entity->exchangeRate->currency_id == $currency_id;
    });
    $array->all();

    $amount = $array->sum('opening_balance');

    $amount = ($type == 'D' ? $amount : $amount*(-1));

    $exchangeAmount = getGroupExchangeRateAmount($group, $accounts, $type, $currency_id, $exchangeRates, $all, $company_id, $fiscal_year_id, $carryForwarded);

    return $amount+$exchangeAmount;
}

function getGroupExchangeRateAmount($group, $accounts, $type, $currency_id, $exchangeRates = [], $all = [], $company_id = 0, $fiscal_year_id = 0, $carryForwarded = []){
    $total_amount = 0;
    $exchangeRates = $exchangeRates->filter(function ($entity, $key) use($group, $type) {
        return $group->chartOfAccounts->where('type', $type)->count() > 0;
    });
    $exchangeRates->all();

    if($exchangeRates->count() > 0){
        foreach ($exchangeRates as $key => $exchangeRate) {
            $rate = (isset(json_decode($exchangeRate->rates, true)[$currency_id]['rate']) ? json_decode($exchangeRate->rates, true)[$currency_id]['rate'] : 1);

            $array = $all['accounts']->whereIn('id', $accounts)
            ->where('type', $type)
            ->where('exchange_rate_id', $exchangeRate->id);

            $amount = $array->sum('opening_balance');

            $total_amount += ($amount*$rate);
        }
    }

    $total_amount = ($type == 'D' ? $total_amount : $total_amount*(-1));

    return $total_amount;
}

function groupOpeningBalance($group, $currency_id = 1, $accounts = [], $exchangeRates = [], $all = [], $company_id = 0, $fiscal_year_id = 0, $carryForwarded = []){
    $debit = getGroupAmount($group, $accounts, 'D', $currency_id, $exchangeRates, $all, $company_id, $fiscal_year_id, $carryForwarded);
    $credit = getGroupAmount($group, $accounts, 'C', $currency_id, $exchangeRates, $all, $company_id, $fiscal_year_id, $carryForwarded);

    $carryForwardedAmount = 0;
    if(isset($accounts[0])){
        foreach ($accounts as $key => $account) {
            if($carryForwarded->where('chart_of_account_id', $account)->count() > 0){
                $carry = $carryForwarded->where('chart_of_account_id', $account)->first();

                $rate = ($currency_id != $carry->fiscalYearClosing->exchangeRate->currency_id ? exchangeRate($carry->fiscalYearClosing->exchangeRate, $currency_id) : 1);
                $carryForwardedAmount += $carry->carry_forwarding_amount*$rate;
            }
        }
    }

    return $debit+$credit+$carryForwardedAmount;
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

function groupBalance($group, $type, $from = false, $to = false, $currency_id = 1, $accounts = [], $exchangeRates = [], $entryItems = [], $all = [], $company_id = 0, $fiscal_year_id = 0, $carryForwarded = []){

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

function groupClosingBalance($group, $from = false, $to = false, $currency_id = 1, $accounts = [], $exchangeRates = [], $entryItems = [], $all = [], $company_id = 0, $fiscal_year_id = 0, $carryForwarded = []){
    $accounts = call_user_func_array('array_merge', getAllAccounts($group->id, [], $all) ?: [[]]);
    $accounts = array_merge($accounts, $all['accounts']->where('account_group_id', $group->id)->pluck('id')->toArray());

    $opening_balance = groupOpeningBalance($group, $currency_id, $accounts, $exchangeRates, $all, $company_id, $fiscal_year_id, $carryForwarded);
    $debit = groupBalance($group, 'D', $from, $to, $currency_id, $accounts, $exchangeRates, $entryItems, $all, $company_id, $fiscal_year_id, $carryForwarded);
    $credit = groupBalance($group, 'C', $from, $to, $currency_id, $accounts, $exchangeRates, $entryItems, $all, $company_id, $fiscal_year_id, $carryForwarded);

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
            'name' => 'Recurring deposit account',
        ],
        6 => [
            'name' => 'Margin account',
        ],
        7 => [
            'name' => 'ERQ account',
        ],
        8 => [
            'name' => 'DEG Loan Account',
        ],
        9 => [
            'name' => 'DEG Account',
        ],
        10 => [
            'name' => 'OD Account',
        ],
        11 => [
            'name' => 'Settlement Account',
        ],
    ];

    return ($key && array_key_exists($key, $accountTypes) ? $accountTypes[$key] : $accountTypes);
}

function balanceSheet($group, $from, $to, $currency_id = 1, $step = 0, $link = true, $exchangeRates = [], $entryItems = [], $all = [], $company_id = 0, $fiscal_year_id = 0, $carryForwarded = []){
    $groups = collect($all['groups']->where('parent_id', $group->id))->sortBy('code');

    $data = '';
    if($groups->count() > 0){
        foreach ($groups as $key => $group) {
            $childrenGroups = $all['groups']->where('parent_id', $group->id);
            $chartOfAccounts = $all['accounts']->where('account_group_id', $group->id);
            $delete = (!isset($group->parent->id) && ($childrenGroups->count() > 0 || $chartOfAccounts->count() > 0)) || (isset($group->parent->id) && ($childrenGroups->count() > 0 || $chartOfAccounts->count() > 0)) ? false : true;

            $data .= '<tr class="group-'.$group->id.'">
                        <td><strong>'.spaces($step).'['.$group->code.'] '.$group->name.'</strong></td>
                        <td style="text-align: right"><strong>'.systemMoneyFormat(groupClosingBalance($group, $from, $to, $currency_id, [], $exchangeRates, $entryItems, $all, $company_id, $fiscal_year_id, $carryForwarded)['balance']).'</strong></td>
                    </tr>';


            if($chartOfAccounts->count() > 0){
                foreach($chartOfAccounts as $key => $account){
                    $data .= '<tr class="account-'.$account->id.'">
                                <td>'.($link ? '<a href="'.url('accounting/ledger-statement?chart_of_account_id='.$account->id.'&from='.$from.'&to='.$to).'" target="_blank">' : '').spaces($step, 1).'['.$account->code.'] '.$account->name.($link ? '</a>' : '').'</td>
                                <td class="amount" style="text-align: right">'.systemMoneyFormat(ledgerClosingBalance($group, $account, false, $to, $currency_id, $exchangeRates, $entryItems, $all, $company_id, $fiscal_year_id, $carryForwarded)['balance']).'</td>
                            </tr>';
                }
            }
            if($childrenGroups->count() > 0){
                $data .= balanceSheet($group, $from, $to, $currency_id, $step+1, $link, $exchangeRates, $entryItems, $all, $company_id, $fiscal_year_id, $carryForwarded);
            }
        }
    }

    return $data;
}

function balanceSheetLedger($account, $from, $to, $currency_id = 1, $step = 0, $link = true, $exchangeRates = [], $entryItems = [], $all = [], $company_id = 0, $fiscal_year_id = 0, $carryForwarded = []){
    $balance = ledgerClosingBalance($account->accountGroup, $account, false, $to, $currency_id, $exchangeRates, $entryItems, $all, $company_id, $fiscal_year_id, $carryForwarded);
    $data = '<tr class="account-'.$account->id.'">
        <td>'.($link ? '<a href="'.url('accounting/ledger-statement?chart_of_account_id='.$account->id.'&from='.$from.'&to='.$to).'" target="_blank">' : '').$account->code.($link ? '</a>' : '').'</td>
        <td>'.($link ? '<a href="'.url('accounting/ledger-statement?chart_of_account_id='.$account->id.'&from='.$from.'&to='.$to).'" target="_blank">' : '').$account->name.($link ? '</a>' : '').'</td>
        <td class="amount" style="text-align: right">'.systemMoneyFormat($balance['balance']).'</td>
    </tr>';

    return [
        'balance' => $balance['balance'],
        'data' => $data,
    ];
}

function trialbalance($group, $start, $end, $currency_id = 1, $step = 0, $link = true, $exchangeRates = [], $entryItems = [], $all = [], $company_id = 0, $fiscal_year_id = 0, $carryForwarded = []){
    $groups = collect($all['groups']->where('parent_id', $group->id))->sortBy('code');

    $data = '';
    foreach ($groups as $key => $group) {
        $childrenGroups = $all['groups']->where('parent_id', $group->id);
        $chartOfAccounts = $all['accounts']->where('account_group_id', $group->id);
        $delete = (!isset($group->parent->id) && ($childrenGroups->count() > 0 || $chartOfAccounts->count() > 0)) || (isset($group->parent->id) && ($childrenGroups->count() > 0 || $chartOfAccounts->count() > 0)) ? false : true;

        $group_balance = groupClosingBalance($group, $start, $end, $currency_id, [], $exchangeRates, $entryItems, $all, $company_id, $fiscal_year_id, $carryForwarded);
        $data .= '<tr class="group-'.$group->id.'">
                        <td><strong>'.$group->code.'</strong></td>
                        <td><strong>'.$group->name.'</strong></td>
                        <td class="opening_balance_column" style="text-align: right"><strong>'.systemMoneyFormat($group_balance['opening_balance']).'</strong></td>
                        <td class="debit_column" style="text-align: right"><strong>'.systemMoneyFormat($group_balance['debit']).'</strong></td>
                        <td class="credit_column" style="text-align: right"><strong>'.systemMoneyFormat($group_balance['credit']).'</strong></td>
                        <td class="closing_balance_column" style="text-align: right"><strong>'.systemMoneyFormat($group_balance['balance']).'</strong></td>
                   </tr>';

        if($chartOfAccounts->count() > 0){
            foreach($chartOfAccounts as $key => $account){
                $ledger_balance = ledgerClosingBalance($group, $account, $start, $end, $currency_id, $exchangeRates, $entryItems, $all, $company_id, $fiscal_year_id, $carryForwarded);
                $data .= '<tr class="account-'.$account->id.'">
                            <td>'.($link ? '<a href="'.url('accounting/ledger-statement?chart_of_account_id='.$account->id.'&from='.$start.'&to='.$end).'" target="_blank">' : '').$account->code.($link ? '</a>' : '').'</td>
                            <td>'.($link ? '<a href="'.url('accounting/ledger-statement?chart_of_account_id='.$account->id.'&from='.$start.'&to='.$end).'" target="_blank">' : '').$account->name.($link ? '</a>' : '').'</td>
                            <td class="opening_balance_column" style="text-align: right">'.systemMoneyFormat($ledger_balance['opening_balance']).'</td>
                            <td class="debit_column" style="text-align: right">'.systemMoneyFormat($ledger_balance['debit']).'</td>
                            <td class="credit_column" style="text-align: right">'.systemMoneyFormat($ledger_balance['credit']).'</td>
                            <td class="closing_balance_column" style="text-align: right">'.systemMoneyFormat($ledger_balance['balance']).'</td>
                        </tr>';
            }
        }
        if($childrenGroups->count() > 0){
            $data .= trialbalance($group, $start, $end, $currency_id, $step+1, $link, $exchangeRates, $entryItems, $all, $company_id, $fiscal_year_id, $carryForwarded);
        }
    }

    return $data;
}

function trialbalanceLedger($account, $start, $end, $currency_id = 1, $link = true, $exchangeRates = [], $entryItems = [], $all = [], $company_id = 0, $fiscal_year_id = 0, $carryForwarded = []){
    $ledger_balance = ledgerClosingBalance($account->accountGroup, $account, $start, $end, $currency_id, $exchangeRates, $entryItems, $all, $company_id, $fiscal_year_id, $carryForwarded);
    $data = '<tr class="account-'.$account->id.'">
        <td>'.($link ? '<a href="'.url('accounting/ledger-statement?chart_of_account_id='.$account->id.'&from='.$start.'&to='.$end).'" target="_blank">' : '').$account->code.($link ? '</a>' : '').'</td>
        <td>'.($link ? '<a href="'.url('accounting/ledger-statement?chart_of_account_id='.$account->id.'&from='.$start.'&to='.$end).'" target="_blank">' : '').$account->name.($link ? '</a>' : '').'</td>
        <td class="opening_balance_column" style="text-align: right">'.systemMoneyFormat($ledger_balance['opening_balance']).'</td>
        <td class="debit_column" style="text-align: right">'.systemMoneyFormat($ledger_balance['debit']).'</td>
        <td class="credit_column" style="text-align: right">'.systemMoneyFormat($ledger_balance['credit']).'</td>
        <td class="closing_balance_column" style="text-align: right">'.systemMoneyFormat($ledger_balance['balance']).'</td>
    </tr>';

    return [
        'balance' => $ledger_balance,
        'data' => $data,
    ];
}

function trialbalanceOnlyClosingBalance($group, $start, $end, $currency_id = 1, $step = 0, $link = true, $exchangeRates = [], $entryItems = [], $all = [], $company_id = 0, $fiscal_year_id = 0, $carryForwarded = []){
    $groups = collect($all['groups']->where('parent_id', $group->id))->sortBy('code');

    $data = '';
    foreach ($groups as $key => $group) {
        $childrenGroups = $all['groups']->where('parent_id', $group->id);
        $chartOfAccounts = $all['accounts']->where('account_group_id', $group->id);
        $delete = (!isset($group->parent->id) && ($childrenGroups->count() > 0 || $chartOfAccounts->count() > 0)) || (isset($group->parent->id) && ($childrenGroups->count() > 0 || $chartOfAccounts->count() > 0)) ? false : true;

        $group_balance = groupClosingBalance($group, $start, $end, $currency_id, [], $exchangeRates, $entryItems, $all, $company_id, $fiscal_year_id, $carryForwarded);
        $data .= '<tr class="group-'.$group->id.'">
                        <td><strong>'.spaces($step).'['.$group->code.'] '.$group->name.'</strong></td>
                        <td class="opening_balance_column" style="text-align: right"><strong>'.systemMoneyFormat($group_balance['opening_balance']).'</strong></td>
                        <td class="closing_balance_column" style="text-align: right"><strong>'.systemMoneyFormat($group_balance['balance']).'</strong></td>
                   </tr>';

        if($chartOfAccounts->count() > 0){
            foreach($chartOfAccounts as $key => $account){
                $ledger_balance = ledgerClosingBalance($group, $account, $start, $end, $currency_id, $exchangeRates, $entryItems, $all, $company_id, $fiscal_year_id, $carryForwarded);
                $data .= '<tr class="account-'.$account->id.'">
                            <td>'.($link ? '<a href="'.url('accounting/ledger-statement?chart_of_account_id='.$account->id.'&from='.$start.'&to='.$end).'" target="_blank">' : '').spaces($step, 1).'['.$account->code.'] '.$account->name.($link ? '</a>' : '').'</td>
                            <td class="opening_balance_column" style="text-align: right">'.systemMoneyFormat($ledger_balance['opening_balance']).'</td>
                            <td class="closing_balance_column" style="text-align: right">'.systemMoneyFormat($ledger_balance['balance']).'</td>
                        </tr>';
            }
        }
        if($childrenGroups->count() > 0){
            $data .= trialbalanceOnlyClosingBalance($group, $start, $end, $currency_id, $step+1, $link, $exchangeRates, $entryItems, $all, $company_id, $fiscal_year_id, $carryForwarded);
        }
    }

    return $data;
}

function trialbalanceOnlyClosingBalanceLedger($account, $start, $end, $currency_id = 1, $link = true, $exchangeRates = [], $entryItems = [], $all = [], $company_id = 0, $fiscal_year_id = 0, $carryForwarded = []){
    $ledger_balance = ledgerClosingBalance($account->accountGroup, $account, $start, $end, $currency_id, $exchangeRates, $entryItems, $all, $company_id, $fiscal_year_id, $carryForwarded);
    $data = '<tr class="account-'.$account->id.'">
        <td>'.($link ? '<a href="'.url('accounting/ledger-statement?chart_of_account_id='.$account->id.'&from='.$start.'&to='.$end).'" target="_blank">' : '').$account->code.($link ? '</a>' : '').'</td>
        <td>'.($link ? '<a href="'.url('accounting/ledger-statement?chart_of_account_id='.$account->id.'&from='.$start.'&to='.$end).'" target="_blank">' : '').$account->name.($link ? '</a>' : '').'</td>
        <td class="opening_balance_column" style="text-align: right">'.systemMoneyFormat($ledger_balance['opening_balance']).'</td>
        <td class="closing_balance_column" style="text-align: right">'.systemMoneyFormat($ledger_balance['balance']).'</td>
    </tr>';

    return [
        'balance' => $ledger_balance,
        'data' => $data,
    ];
}

function reviewStatus($object, $user = false){
    $prepared_by = auth()->user()->id; //(isset($object->prepared_by) && !empty($object->prepared_by) ? $object->prepared_by : auth()->user()->id);

    $is_reviewed = (!empty($object->is_reviewed) ? $object->is_reviewed : 'pending');
    $reviewed_by = (isset($object->reviewed_by) && !empty($object->reviewed_by) ? $object->reviewed_by : 0);

    $is_assessed = (!empty($object->is_assessed) ? $object->is_assessed : 'pending');
    $assessed_by = (isset($object->assessed_by) && !empty($object->assessed_by) ? $object->assessed_by : 0);

    $is_approved = (!empty($object->is_approved) ? $object->is_approved : 'pending');
    $approved_by = (isset($object->approved_by) && !empty($object->approved_by) ? $object->approved_by : 0);

    if(auth()->user()->hasPermissionTo('transaction-review')){
        $is_reviewed = 'approved';
        $reviewed_by = auth()->user()->id;

        $is_assessed = 'approved';
        $assessed_by = auth()->user()->id;
    }

    if(auth()->user()->hasPermissionTo('transaction-assessment')){
        $is_reviewed = 'approved';
        $reviewed_by = auth()->user()->id;

        $is_assessed = 'approved';
        $assessed_by = auth()->user()->id;
    }

    if(auth()->user()->hasPermissionTo('transaction-approval')){
        $is_reviewed = 'approved';
        $reviewed_by = auth()->user()->id;

        $is_assessed = 'approved';
        $assessed_by = auth()->user()->id;

        $is_approved = 'approved';
        $approved_by = auth()->user()->id;
    }

    if($user){
        $object->prepared_by = $prepared_by;
        $object->reviewed_by = $reviewed_by;
        $object->assessed_by = $assessed_by;
        $object->approved_by = $approved_by;
    }

    $object->is_reviewed = $is_reviewed;
    $object->is_assessed = $is_assessed;
    $object->is_approved = $is_approved;
    $object->save();
}

function getCostCentreCompany($id){
    $costCentre = CostCentre::find($id);
    return isset($costCentre->company_id) ? $costCentre->company_id : 0;
}

function getActiveFiscalYear($company_id = 0){
    return FiscalYear::whereDoesntHave('fromFiscalYearClosing', function($query) use($company_id){
        return $query->where('company_id', ($company_id == 0 ? (isset(auth()->user()->costCentre->company_id) ? auth()->user()->costCentre->company_id : 0) : $company_id));
    })
    ->orderBy('id', 'desc')->first();
}

function saveLedgerEntries($entry_type_id, $datetime, $tag_id, $number, $notes, $items, $exchange_rate_id = 3, $is_advance = 0, $advance_category_id = 0, $is_manual = 0, $company_id = 0,$optional_data = null){

    if($company_id == 0){
        $company_id = auth()->user()->costCentre ? auth()->user()->costCentre->company_id : 0;
    }

    if(isset($items[0]) && collect($items)->sum('debit')+collect($items)->sum('credit') > 0){
        if(collect($items)->sum('debit') != collect($items)->sum('credit')){
            DB::rollback();
            return [
                'success' => false,
                'message' => 'Debit and credit amount mismatch'
            ];
        }
        
        //dd(collect($items)->sum('debit')+collect($items)->sum('credit'));
        DB::beginTransaction();
        try{
            $entryType = EntryType::findOrFail($entry_type_id);
            $fiscalYear = FiscalYear::whereDoesntHave('fromFiscalYearClosing', function($query) use($company_id){
                return $query->where('company_id', $company_id);
            })
            ->first();
            $code = entryUniqueCode(strlen($entryType->prefix)+12, $entryType->prefix.'-'.date('ymd', strtotime($datetime)).'-', 'pms.entries', 'code');
            if(DB::table('pms.entries')->where('code',$code )->exists())
            {
                $code = entryUniqueCode(strlen($entryType->prefix)+12, $entryType->prefix.'-'.date('ymd', strtotime($datetime)).'-', 'pms.entries', 'code');
            }

            $entry_check = false;
            $random_code = isset($optional_data->random_code) ? $optional_data->random_code : NULL;
            if(isset($optional_data->random_code)){
                $entry_check = Entry::whereRandomCode($optional_data->random_code)->exists();
            }

            //dd($entry_check);

            $fiscalDate = date('Y-m-d', strtotime($datetime));
            $FiscalYearID = 7; //for current 2025-2026
            if($fiscalDate){
                $fyId = FiscalYear::where('start', '<', $fiscalDate)->orderBy('start', 'desc')->first();
                if($fyId){
                    $FiscalYearID = $fyId->id;
                }
            }

            if(!$entry_check){
                $entry = Entry::create([
                    'code' => $code,
                    'fiscal_year_id' => $FiscalYearID, //$fiscalYear->id,
                    'entry_type_id' => $entryType->id,
                    'tag_id' => $tag_id,
                    'number' => (empty($number) ? $code : $number),
                    'date' => $fiscalDate,
                    'time' => date('H:i:s', strtotime($datetime)),
                    'exchange_rate_id' => $exchange_rate_id,
                    'debit' => collect($items)->sum('debit'),
                    'credit' => collect($items)->sum('credit'),
                    'is_advance' => $is_advance,
                    'advance_category_id' => $advance_category_id,
                    'notes' => (empty($notes) ? $code : $notes),
                    'is_manual' => $is_manual,
                    'subject_type' => isset($optional_data->subject_type) ? $optional_data->subject_type : '',
                    'source_point' => isset($optional_data->source_point) ? $optional_data->source_point : '',
                    'subject_id' => isset($optional_data->subject_id) ? $optional_data->subject_id : '',
                    'show_json_data' => isset($optional_data->show_json_data) ? $optional_data->show_json_data : '',
                    'json_details' => isset($optional_data->details) ? $optional_data->details : '',
                    'compliance_status' => isset($optional_data->compliance) ? $optional_data->compliance : 0,
                    'prepared_by' => auth()->user()->id,
                    'reviewed_by' => auth()->user()->id,
                    'assessed_by' => auth()->user()->id,
                    'approved_by' => auth()->user()->id,
                    'is_reviewed' => 'approved',
                    'is_assessed' => 'approved',
                    'is_approved' => 'approved',
                    'random_code' => $random_code
                ]);
                //reviewStatus($entry, true);

                $unit_id = isset($optional_data->unit_id) ? $optional_data->unit_id : NULL;
                foreach($items as $key => $item){
                    if($unit_id == NULL && isset($item['cost_centre_id'])){
                        $unit_id = CostCentre::find($item['cost_centre_id'])->hr_unit_id;
                    }

                    if($item['debit'] > 0 || $item['credit'] > 0){
                        EntryItem::create([
                            'entry_id' => $entry->id,
                            'cost_centre_id' => isset($item['cost_centre_id']) ? $item['cost_centre_id'] : 0,
                            'sub_cost_center_id' => isset($item['sub_cost_center_id']) ? $item['sub_cost_center_id'] : 0,
                            'chart_of_account_id' => $item['chart_of_account_id'],
                            'amount' => ($item['debit'] > 0 ? $item['debit'] : $item['credit']),
                            'debit_credit' => ($item['debit'] > 0 ? 'D' : 'C'),
                            'narration' => isset($item['narration']) ? $item['narration'] : '',
                            'type' => isset($item['type']) ? $item['type'] : '',
                            'source' => isset($item['source']) ? $item['source'] : '',
                            'unit_id' => $unit_id,
                            'supplier_id' => isset($item['supplier_id']) ? $item['supplier_id'] : NULL,
                            'supplier_type' => isset($item['supplier_type']) ? $item['supplier_type'] : NULL,
                        ]);
                    }
                }

                Entry::where('id', $entry->id)->update([
                    'unit_id' => $unit_id
                ]);

                // if($entry->is_reviewed == 'pending'){
                //     $reviewer = \App\User::role('Accounts-Reviewer')->first();
                //     if(isset($reviewer->id)){
                //         $message = '<span class="notification-links" data-title="Waiting for Review">A New '.$entryType->name.' Entry with code #'.$entry->code.' has been submitted and waiting for review</span>';
                //         CreateOrUpdateNotification('', $reviewer->id, $message, 'unread', 'accounting-review');
                //     }
                // }

                DB::commit();
                return [
                    'success' => true,
                    'message' => "Entry Has been saved successfully.",
                    'entry' => $entry,
                    'random_code' => auth()->user()->id . '-'. date('ymdHis') . '-'. rand(1000, 9999) . '-'. uniqid()
                ];
            }
        }catch (\Throwable $th){
            DB::rollback();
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

function saveComplianceEntries($entry_type_id, $datetime, $tag_id, $number, $notes, $items, $exchange_rate_id = 3, $is_advance = 0, $advance_category_id = 0, $is_manual = 0, $company_id = 0,$optional_data = null){

    if($company_id == 0){
        $company_id = auth()->user()->costCentre ? auth()->user()->costCentre->company_id : 0;
    }

    if(isset($items[0]) && collect($items)->sum('debit')+collect($items)->sum('credit') > 0){
        if(collect($items)->sum('debit') != collect($items)->sum('credit')){
            DB::rollback();
            return [
                'success' => false,
                'message' => 'Debit and credit amount mismatch'
            ];
        }
        
        //dd(collect($items)->sum('debit')+collect($items)->sum('credit'));
        DB::beginTransaction();
        try{
            $entryType = EntryType::findOrFail($entry_type_id);
            $fiscalYear = FiscalYear::whereDoesntHave('fromFiscalYearClosing', function($query) use($company_id){
                return $query->where('company_id', $company_id);
            })
            ->first();
            $code = entryUniqueCode(strlen($entryType->prefix)+12, $entryType->prefix.'-'.date('ymd', strtotime($datetime)).'-', 'pms.entries', 'code');
            if(DB::table('pms.entries')->where('code',$code )->exists())
            {
                $code = entryUniqueCode(strlen($entryType->prefix)+12, $entryType->prefix.'-'.date('ymd', strtotime($datetime)).'-', 'pms.entries', 'code');
            }

            $entry_check = false;
            $random_code = isset($optional_data->random_code) ? $optional_data->random_code : NULL;
            if(isset($optional_data->random_code)){
                $entry_check = AuditEntry::whereRandomCode($optional_data->random_code)->exists();
            }

            //dd($entry_check);

            $fiscalDate = date('Y-m-d', strtotime($datetime));
            $FiscalYearID = 7; //for current 2025-2026
            if($fiscalDate){
                $fyId = FiscalYear::where('start', '<', $fiscalDate)->orderBy('start', 'desc')->first();
                if($fyId){
                    $FiscalYearID = $fyId->id;
                }
            }

            if(!$entry_check){
                $entry = AuditEntry::create([
                    'code' => $code,
                    'fiscal_year_id' => $FiscalYearID, //$fiscalYear->id,
                    'entry_type_id' => $entryType->id,
                    'tag_id' => $tag_id,
                    'number' => (empty($number) ? $code : $number),
                    'date' => $fiscalDate,
                    'time' => date('H:i:s', strtotime($datetime)),
                    'exchange_rate_id' => $exchange_rate_id,
                    'debit' => collect($items)->sum('debit'),
                    'credit' => collect($items)->sum('credit'),
                    'is_advance' => $is_advance,
                    'advance_category_id' => $advance_category_id,
                    'notes' => (empty($notes) ? $code : $notes),
                    'is_manual' => $is_manual,
                    'subject_type' => isset($optional_data->subject_type) ? $optional_data->subject_type : '',
                    'source_point' => isset($optional_data->source_point) ? $optional_data->source_point : '',
                    'subject_id' => isset($optional_data->subject_id) ? $optional_data->subject_id : '',
                    'show_json_data' => isset($optional_data->show_json_data) ? $optional_data->show_json_data : '',
                    'json_details' => isset($optional_data->details) ? $optional_data->details : '',
                    'compliance_status' => isset($optional_data->compliance) ? $optional_data->compliance : 0,
                    'prepared_by' => auth()->user()->id,
                    'reviewed_by' => auth()->user()->id,
                    'assessed_by' => auth()->user()->id,
                    'approved_by' => auth()->user()->id,
                    'is_reviewed' => 'approved',
                    'is_assessed' => 'approved',
                    'is_approved' => 'approved',
                    'random_code' => $random_code
                ]);
                //reviewStatus($entry, true);

                $unit_id = isset($optional_data->unit_id) ? $optional_data->unit_id : NULL;
                foreach($items as $key => $item){
                    if($unit_id == NULL && isset($item['cost_centre_id'])){
                        $unit_id = CostCentre::find($item['cost_centre_id'])->hr_unit_id;
                    }

                    if($item['debit'] > 0 || $item['credit'] > 0){
                        AuditEntryItem::create([
                            'entry_id' => $entry->id,
                            'cost_centre_id' => isset($item['cost_centre_id']) ? $item['cost_centre_id'] : 0,
                            'sub_cost_center_id' => isset($item['sub_cost_center_id']) ? $item['sub_cost_center_id'] : 0,
                            'chart_of_account_id' => $item['chart_of_account_id'],
                            'amount' => ($item['debit'] > 0 ? $item['debit'] : $item['credit']),
                            'debit_credit' => ($item['debit'] > 0 ? 'D' : 'C'),
                            'narration' => isset($item['narration']) ? $item['narration'] : '',
                            'type' => isset($item['type']) ? $item['type'] : '',
                            'source' => isset($item['source']) ? $item['source'] : '',
                            'unit_id' => $unit_id,
                            'supplier_id' => isset($item['supplier_id']) ? $item['supplier_id'] : NULL,
                            'supplier_type' => isset($item['supplier_type']) ? $item['supplier_type'] : NULL,
                        ]);
                    }
                }

                AuditEntry::where('id', $entry->id)->update([
                    'unit_id' => $unit_id
                ]);

                DB::commit();
                return [
                    'success' => true,
                    'message' => "Entry Has been saved successfully.",
                    'entry' => $entry,
                    'random_code' => auth()->user()->id . '-'. date('ymdHis') . '-'. rand(1000, 9999) . '-'. uniqid()
                ];
            }
        }catch (\Throwable $th){
            DB::rollback();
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
function saveSupplierLedger($supplier_id, $date, $debit, $credit, $payment_type = 'cash', $payment_details = '', $notes = '',
 $bank_account_id = 0, $supplier_payment_id = 0, $exchange_rate_id = false,$entry_id =null, $get_coa_id = null){
    $opening_balance = supplierOpeningBalance($supplier_id);
    $closing_balance = ((($debit*-1)+$credit))+$opening_balance['balance'];

    $coa_id = $get_coa_id;
    if($get_coa_id == null){
        if($entry_id){
            $items = EntryItem::whereEntryId($entry_id);
            if($debit > 0){
                $items = $items->where('amount', $debit)->where('debit_credit', 'D');
            }

            if($credit > 0){
                $items = $items->where('amount', $credit)->where('debit_credit', 'C');
            }

            $items = $items->first();
            $coa_id = $items ? $items->chart_of_account_id : '';
        }    
    }
    

    return \App\Models\PmsModels\SupplierLedgers::create([
        'supplier_id' => $supplier_id,
        'supplier_payment_id' => $supplier_payment_id,
        'date' => $date,
        'exchange_rate_id' => $exchange_rate_id,
        'opening_balance' => $opening_balance['balance'],
        'debit' => $debit,
        'credit' => $credit,
        'closing_balance' => $closing_balance,
        'payment_type' => $payment_type,
        'payment_details' => $payment_details,
        'notes' => $notes,
        'bank_account_id' => $bank_account_id,
        'supplier_type' => 1,
        'entry_id' => $entry_id,
        'coa_id' => $coa_id
    ]);
}

function saveGLForObjects($parent, $object, $request, $field, $account_group_id){
    $systemCurrency = systemCurrency();
    if(!empty($request->ledger_name[$field])){
        if(isset($object->id)){
            $object->name = $request->ledger_name[$field];
            $object->type = $request->ledger_type[$field];
            $object->exchange_rate_id = getExchangeRates($systemCurrency->id, date('Y-m-d'), date('H:i:s'))['rate']->id;
            $object->opening_balance = $request->opening_balance[$field];
            $object->save();
        }else{
            $object = ChartOfAccount::create([
                'account_group_id' => $account_group_id,
                'code' => uniqueCodeWithoutPrefix(4, 'pms.chart_of_accounts', 'code'),
                'name' => $request->ledger_name[$field],
                'type' => $request->ledger_type[$field],
                'exchange_rate_id' => getExchangeRates($systemCurrency->id, date('Y-m-d'), date('H:i:s'))['rate']->id,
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
    $days  = $date2->diff($date1)->format('%a')+1;

    $amount = $days*$perDay;

    $due = $price-$depriciatedAmount;

    return systemDoubleValue($amount > $due ? $due : $amount);
}

// function calculateAssetValue($item){
//     $unit_price = 0;
//     $vat_percentage = 0;

//     $purchaseOrderItem = $item->batch->goodsReceivedItemsStockIn->relPurchaseOrder->relPurchaseOrderItems->where('product_id', $item->batch->goodsReceivedItemsStockIn->relGoodsReceivedItems->product_id)->first();
//     if(isset($purchaseOrderItem->id)){
//         $unit_price = $purchaseOrderItem->unit_price;
//     }

//     $quotationsItem = $item->batch->goodsReceivedItemsStockIn->relPurchaseOrder->relQuotation->relQuotationItems->where('product_id', $item->batch->goodsReceivedItemsStockIn->relGoodsReceivedItems->product_id)->first();
//     if(isset($quotationsItem->id)){
//         $vat_percentage = $quotationsItem->vat_percentage;
//     }

//     $price = ($unit_price+($vat_percentage > 0 ? $unit_price*($vat_percentage/100) : 0));

//     $costings = $item->batch->goodsReceivedItemsStockIn->assetCostingEntries->sum('cost');
//     $cost = ($costings > 0 ? $costings/$item->batch->items->count() : 0);

//     return $price+$cost;
// }

function assetValue($item){
    return $item->asset_value;
}

function entryItemCodes($entry, $type){
    return ChartOfAccount::whereIn('id', $entry->items->where('debit_credit', $type)->pluck('chart_of_account_id')->toArray())->pluck('code')->implode(', ');
}

function systemDoubleValue($value, $digits = 4){
    return sprintf('%.'.$digits.'f', floor($value*10000*($value>0?1:-1))/10000*($value>0?1:-1));
}

function savePOEntry($entry, $supplier_id, $po_id, $type){
    if($entry['success']){
        PurchaseOrderEntry::updateOrCreate([
            'supplier_id' => $supplier_id,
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
    $currency = Currency::find($currency_id);

    $date = ($date ? $date : date('Y-m-d'));
    $time = ($time ? $time : date('H:i:s'));
    $rate = ExchangeRate::where('currency_id', $currency_id)
    ->when($id, function($query) use($id){
        return $query->where('id', $id);
    })
    ->when(!$id, function($query) use($date, $time){
        return $query->where('datetime', '<=', $date.' '.$time);
    })
    ->orderBy('datetime', 'desc')
    ->first();

    $rates = [];
    if(isset($rate->id)){
        $exchangeRates = json_decode($rate->rates, true);
        if(is_array($exchangeRates) && count($exchangeRates) > 0){
            $rates = [];
            foreach($exchangeRates as $this_currency_id => $this_rate){
                $this_currency = Currency::find($this_currency_id);
                if(isset($this_currency->id)){
                    $rates[$this_currency_id] = [
                        'currency' => $this_currency,
                        'rate' => isset($this_rate['rate']) ? $this_rate['rate'] : (isset($this_rate['buying_rate']) ? $this_rate['buying_rate'] : 0),
                        'buying_rate' => isset($this_rate['buying_rate']) ? $this_rate['buying_rate'] : (isset($this_rate['rate']) ? $this_rate['rate'] : 0),
                        'selling_rate' => isset($this_rate['selling_rate']) ? $this_rate['selling_rate'] : (isset($this_rate['rate']) ? $this_rate['rate'] : 0),
                        'tt_clean_rate' => isset($this_rate['tt_clean_rate']) ? $this_rate['tt_clean_rate'] : (isset($this_rate['selling_rate']) ? $this_rate['selling_rate'] : 0),
                        'description' => $this_rate['description']
                    ];
                }else{
                    echo $this_currency_id.'<br>';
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

function getDailyExchangeRates($currency_id, $date = false, $time = false, $id = false){
    $currency = Currency::find($currency_id);

    $date = ($date ? $date : date('Y-m-d'));
    $time = ($time ? $time : date('H:i:s'));
    $rate = ExchangeRate::where('currency_id', $currency_id)
    ->when($id, function($query) use($id){
        return $query->where('id', $id);
    })
    ->when(!$id, function($query) use($date, $time){
        return $query->where('datetime', '<=', $date.' '.$time);
    })
    ->orderBy('datetime', 'desc')
    ->first();

    $rates = [];
    if(isset($rate->id)){
        $exchangeRates = json_decode($rate->rates, true);
        if(is_array($exchangeRates) && count($exchangeRates) > 0){
            $rates = [];
            foreach($exchangeRates as $this_currency_id => $this_rate){
                $this_currency = Currency::find($this_currency_id);
                if(isset($this_currency->id)){
                    $rates[$this_currency->code] = [
                        'currency' => $this_currency,
                        // 'rate' => $this_rate['rate'],
                        'rate' => isset($this_rate['rate']) ? $this_rate['rate'] : (isset($this_rate['buying_rate']) ? $this_rate['buying_rate'] : 0),
                        'buying_rate' => isset($this_rate['buying_rate']) ? $this_rate['buying_rate'] : (isset($this_rate['rate']) ? $this_rate['rate'] : 0),
                        'selling_rate' => isset($this_rate['selling_rate']) ? $this_rate['selling_rate'] : (isset($this_rate['rate']) ? $this_rate['rate'] : 0),
                        'tt_clean_rate' => isset($this_rate['tt_clean_rate']) ? $this_rate['tt_clean_rate'] : (isset($this_rate['selling_rate']) ? $this_rate['selling_rate'] : 0),
                        'description' => $this_rate['description']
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
    return Currency::find($currency_id);
}

function exchangeRate($exchangeRate, $currency_id){
    $rates = json_decode($exchangeRate->rates, true);
    return isset($rates[$currency_id]['rate']) ? $rates[$currency_id]['rate'] : 1;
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

function saveCheque($bank_account_id, $entry_id, $supplier_ledger_id = 0, $datetime = false, $source = '', $type = '', $cheque_number = '', $debit_credit = 'C', $amount = 0, $narration = '',$supplier_type='',$supplier_id=''){
    // dd('bank_account_id = '.$bank_account_id, 'entry_id = '.$entry_id, 'supplier_ledger_id = '.$supplier_ledger_id, $datetime, $source, $type, $cheque_number, $debit_credit, $amount, $narration);
    $data['status'] = 'error';
    try {
        // $cheque_book_page = DB::table('pms.cheque_book_pages as cbp')
        // ->join('pms.cheque_books as cb','cbp.cheque_book_id','cb.id')
        // ->where('cb.bank_account_id',$bank_account_id)
        // ->whereNull('cbp.entry_id')
        // ->select('cbp.id')
        // ->orderBy('cbp.id','asc')
        // ->first();
        $cheque_book_page = DB::table('pms.cheque_book_pages as cbp')
                            ->join('pms.cheque_books as cb','cbp.cheque_book_id','cb.id')
                            ->leftJoin('pms.cheque_registers as cr','cbp.id','cr.cheque_book_page_id')
                            ->where('cb.bank_account_id',$bank_account_id)
                            ->where('cbp.is_damaged','<>',1)
                            ->whereNull('cr.id')
                            ->select('cbp.*')
                            ->orderBy('cbp.id','asc')
                            ->first();
        if($cheque_book_page)
        {
            $register = ChequeRegister::create([
                'bank_account_id' => $bank_account_id,
                'entry_id' => $entry_id,
                'supplier_ledger_id' => $supplier_ledger_id,
                'cheque_number' => $cheque_number,
                'cheque_date' => $datetime ? date('Y-m-d',strtotime($datetime)) : date('Y-m-d'),
                'source' => $source,
                'type' => $type,
                'debit_credit' => $debit_credit,
                'amount' => $amount,
                'narration' => $narration,
                'cheque_book_page_id' => $cheque_book_page->id,
                'subject_type' => $supplier_type,
                'subject_id' => $supplier_id,
            ]);
            ChequeBookPage::find($cheque_book_page->id)->update(['entry_id'=>$entry_id]);
            if($register)
            {
                $data['status'] = 'success';
            }else{
                $data['message'] = 'Failed to register cheque book';
            }
            // \App\Models\PmsModels\Accounts\ChequeBookPageEntry::updateOrCreate([
            //     'cheque_book_page_id' => \App\Models\PmsModels\Accounts\ChequeBookPage::where('page_number', $cheque_number)->first()->id,
            //     'entry_id' => $entry_id
            // ]);
        }else{
            $data['status'] = 'error'; $data['message'] = 'No cheque book page available for this bank. Please add a new cheque book.';
        }
    } catch (\Throwable $th) {
        $data['message'] = $th->getMessage();
    }
    return $data;
}

function transactionSource($item){
    //dd($item->type);
    $source = '';
    try{
        if(isset($item->type) && !empty($item->type)){
            $data = [];
            if($item->entry->show_json_data == 1)
            {
                $data['model'] = $item;
                $source = view('accounting.backend.pages.transanctionSources.commercial', $data)->render();
            }else{
                if($item->type == 'grn' || $item->type == 'pms_grn_expense'){                    
                    $model = \App\Models\PmsModels\Grn\GoodsReceivedItemStockIn::findOrFail($item->source);
                }elseif($item->type == 'product-delivery'){
                    $model = \App\Models\PmsModels\RequisitionDeliveryItem::findOrFail($item->source);
                }elseif($item->type == 'po-bill'){
                    $model = \App\Models\PmsModels\Purchase\PurchaseOrderAttachment::findOrFail($item->source);
                }elseif(in_array($item->type, ['advance-payment', 'advance-clearing', 'supplier-payment'])){
                    $model = \App\Models\PmsModels\SupplierPayment::findOrFail($item->source);
                }elseif($item->type == 'asset-cost-entry'){
                    $model = \App\Models\FixedAssets\AssetCostingEntry::findOrFail($item->source);
                }elseif($item->type == 'cwip-to-asset'){
                    $model = \App\Models\FixedAssets\FixedAssetBatch::findOrFail($item->source);
                }elseif($item->type == 'final-asset'){
                    $model = \App\Models\FixedAssets\FixedAssetBatchItem::where('asset_code', $item->source)->first();
                }elseif($item->type == 'depreciation'){
                    $sources = isset(json_decode($item->source, true)['asset_code']) ? json_decode($item->source, true) : [
                        'asset_code' => '',
                        'from' => '',
                        'to' => '',
                    ];
                    $model = \App\Models\FixedAssets\FixedAssetBatchItem::where('asset_code', $sources['asset_code'])->first();
                    $data['sources'] = $sources;

                }elseif($item->type == 'disposal'){
                    $model = \App\Models\FixedAssets\FixedAssetBatchItem::where('asset_code', $item->source)->first();
                }

                $data['model'] = $model;
                $itemType = $item->type;
                if($item->type == 'pms_grn_expense'){
                    $itemType = 'grn';
                }

                $source = view('accounting.backend.pages.transanctionSources.'.$itemType, $data)->render();                
            }
        }
    } catch (\Throwable $th) {
        $source = false;
    }

    return $source;
}

function transactionVendor($item){
    $vendor = false;
    $accountDefaultSettings = accountDefaultSettings();
    $coa = [$accountDefaultSettings['vat_payable'], $accountDefaultSettings['tax_payable']];
    try{
        if(isset($item->type) && !empty($item->type)){
            if($item->type == 'po-bill'){
                $model = \App\Models\PmsModels\Purchase\PurchaseOrderAttachment::findOrFail($item->source);
                array_push($coa, $model->relPurchaseOrder->relQuotation->relSuppliers->payable_account_id > 0 ? $model->relPurchaseOrder->relQuotation->relSuppliers->payable_account_id : $accountDefaultSettings['supplier_payable_account']);
                array_push($coa, $model->relPurchaseOrder->relQuotation->relSuppliers->advance_account_id > 0 ? $model->relPurchaseOrder->relQuotation->relSuppliers->advance_account_id : $accountDefaultSettings['supplier_advance_account']);
                if(in_array($item->chart_of_account_id, $coa)){
                    $vendor = '<br>['.$model->relPurchaseOrder->relQuotation->relSuppliers->sup_code .'] '.$model->relPurchaseOrder->relQuotation->relSuppliers->sup_name;
                }
            }elseif(in_array($item->type, ['advance-payment', 'advance-clearing', 'supplier-payment'])){
                $model = \App\Models\PmsModels\SupplierPayment::findOrFail($item->source);
                array_push($coa, $model->relSupplier->payable_account_id > 0 ? $model->relSupplier->payable_account_id : $accountDefaultSettings['supplier_payable_account']);
                array_push($coa, $model->relSupplier->advance_account_id > 0 ? $model->relSupplier->advance_account_id : $accountDefaultSettings['supplier_advance_account']);
                if(in_array($item->chart_of_account_id, $coa)){
                    $vendor = '<br>['.$model->relSupplier->code.'] '.$model->relSupplier->name;
                }
            }elseif($item->type == 'asset-cost-entry'){
                $model = \App\Models\FixedAssets\AssetCostingEntry::findOrFail($item->source);
                array_push($coa, $model->purchaseOrder->relQuotation->relSuppliers->payable_account_id > 0 ? $model->purchaseOrder->relQuotation->relSuppliers->payable_account_id : $accountDefaultSettings['supplier_payable_account']);
                array_push($coa, $model->purchaseOrder->relQuotation->relSuppliers->advance_account_id > 0 ? $model->purchaseOrder->relQuotation->relSuppliers->advance_account_id : $accountDefaultSettings['supplier_advance_account']);
                if(in_array($item->chart_of_account_id, $coa)){
                    $vendor = $model->supplier ? '<br>['.$model->supplier->code.'] '.$model->supplier->name : ('<br>['.$model->purchaseOrder->relQuotation->relSuppliers->sup_code.'] '.$model->purchaseOrder->relQuotation->relSuppliers->sup_name);
                }
            }
        }
    } catch (\Throwable $th) {

    }

    return $vendor;
}

function getEntryVendor($entry){
    $supplier = '';
    if(isset($entry->purchaseOrder->id)){
        if(isset($entry->purchaseOrder->supplier->id)){
            $supplier = $entry->purchaseOrder->supplier->name.' ('.$entry->purchaseOrder->supplier->code.')';
        }else{
            $supplier = $entry->purchaseOrder->purchaseOrder->relQuotation->relSuppliers->sup_name.' ('.$entry->purchaseOrder->purchaseOrder->relQuotation->relSuppliers->sup_code.')';
        }
    }
    return $supplier;
}


function entryCompanies($entry){
    $companies = [];
    if($entry->items->count() > 0){
        foreach($entry->items as $key => $item){
            $company = '['.$item->costCentre->company->code.'] '.$item->costCentre->company->name;
            if(!in_array($company, $companies)){
                array_push($companies, $company);
            }
        }
    }

    return implode(', ', $companies);
}
function entryUnits($entry){
    $units = [];
    if($entry->items->count() > 0){
        foreach($entry->items as $key => $item){
            //$unit = $item->costCentre->unit->hr_unit_name;
            $unit = $item->unit->hr_unit_name;
            if(!in_array($unit, $units)){
                array_push($units, $unit);
            }
        }
    }

    return implode(', ', $units);
}


function coa_info($value)
{
    return DB::table('pms.chart_of_accounts')
    ->where(function($q) use ($value){
        $q->where('code',$value)->orWhere('id',$value);
    })
    ->first();
}
