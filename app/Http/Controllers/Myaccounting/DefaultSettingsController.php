<?php

namespace App\Http\Controllers\Myaccounting;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use \App\Models\PmsModels\Accounts\AccountDefaultSettings;
use \App\Models\PmsModels\Accounts\CurrencyType;
use \App\Models\PmsModels\Accounts\AccountClass;

use App,DB;
use Illuminate\Support\Facades\Auth;

class DefaultSettingsController extends Controller
{
    private const TABLE_HEADS = [
        'grir_account' => 'GR/IR Account',
        'vat_payable' => 'VAT Payable Account',
        'tax_payable' => 'TAX Payable Account',
        'currency_gain_loss_account' => 'Currency Gain/Loss Account',
        'emp_adv_coa' => 'Employee Advance',
        'trade_rcv_exp_acc_id' => 'Trade Receivable Export Account',
        'ait_exp_acc_id' => 'AIT On Export Account',
        'dis_loan_acc_id' => 'Discount Loan Account',
        'lc_com_cha_acc_id' => 'LC Commission & Charge Account',
        'git_material_acc_id' => 'GIT Material Account',
        'git_ins_pre_acc_id' => 'GIT Insurance Premium Account',
        'pro_lc_cha_acc_id' => 'Provision LC Charge Account',
        'dmc_acc_id' => 'Direct Material Consumed Account',
        'gite_acc_id' => 'Goods In Transit Export Account',
        'tre_acc_id' => 'Trade Receivables Export Account',
        're_acc_id' => 'Revenue Export Account',
        'fg_acc_id' => 'Finished Goods Account',
        'fabrics_acc_id' => 'Fabrics Account',
        'ta_acc_id' => 'Trims & Accessories Account',
        'cutting_acc_id' => 'Cutting Account',
        'sewing_acc_id' => 'Sewing Account',
        'wash_acc_id' => 'Wash Account',
        'finishing_acc_id' => 'Finishing Account',
        'packing_acc_id' => 'Packing Account',
        'tpl_acc_id' => 'Trade Payable Local',        
        'cogs_mc_acc_id' => 'COGS Manual Charge Account',
        'expense_acc_id' => 'Expense Account',
        'expense_acc_id' => 'Expense Account',
        'clearing_expense_acc_id' => 'Clearing Expense Account',
        'cwip_plan_and_machinery_acc_id' => 'CWIP-Plant and Machinery Account',
        'tpp_acc_id' => 'Trade Payable Project',
        'supplier_advance_account_project' => 'Supplier Advance Account Project',
        'bce_acc_id' => 'Bank Charge Export Account Project',
    ];
    public function index()
    {
        try {
            $all = getAllGroupAndLedgers();
            $keys = implode(',',array_keys(self::TABLE_HEADS));
            $accountDefaultSettings = AccountDefaultSettings::selectRaw("$keys")->findOrFail(1)->toArray();
            $heads = [];

            $data = [
                'title' => 'Accounts Default Settings',
                'accountDefaultSettings' => $accountDefaultSettings,
                'accountGroupOptions' => accountGroupOptions([], 0, 0, $all),
                'chartOfAccountsOptions' => chartOfAccountsOptions([], 0, 0, $all),
                'table_heads' => self::TABLE_HEADS,
            ];
            // dd($data['heads'],$data['table_heads']);
            return view('accounting.backend.pages.settings', $data);
        }catch (\Throwable $th){
            return $this->backWithError($th->getMessage());
        }
    }

    public function store(Request $request)
    {
        try{
            $settings = AccountDefaultSettings::findOrFail(1)->update(collect($request->all())->except('_token')->all());
            return $settings ?  $this->backWithSuccess("Account Default Settings have been updated.") : $this->backWithError('Failed to update');
        }catch (\Throwable $th){
            return $this->backWithError($th->getMessage());
        }
    }
}
