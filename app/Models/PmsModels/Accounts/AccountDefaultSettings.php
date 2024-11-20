<?php

namespace App\Models\PmsModels\Accounts;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AccountDefaultSettings extends Model
{
    use SoftDeletes;
	protected $table = 'pms.account_default_settings';
	protected $primaryKey = 'id';
    protected $guarded = [];

    // protected $fillable = [
    //     'supplier_payable',
    //     'supplier_payable_purchase',
    //     'supplier_payable_discount',
    //     'supplier_advance',

    //     'bank_account_group',

    //     'inventory_account',
    //     'cogs_account',
    //     'inventory_adjustments_account',

    //     'fixed_asset_account',
    //     'cwip_account',
    //     'cwip_asset_account',
    //     'fixed_asset_adjustment_account',

    //     'sales_account',
    //     'depreciation_cost_account',
    //     'depreciation_disposal_account',

    //     'petty_cash_account',
    //     'cash_in_hand_account',

    //     'grir_account',
    //     'supplier_payable_account',
    //     'supplier_payable_purchase_account',
    //     'supplier_payable_discount_account',
    //     'supplier_advance_account',

    //     'bank_account',
    //     'bank_interest_account',
    //     'bank_charges_account',

    //     'vat_payable',
    //     'tax_payable',

    //     'currency_id',
    //     'currency_carry_account',
    //     'currency_gain_loss_account',

    //     'balance_sheet_items',
    //     'profit_loss_items',
    //     'retained_earnings',

    //     'iou_limit',
    //     'iou_days',
    //     'emp_adv_coa',
    //     'service_cat_id',
    //     'service_sub_cat_id',
    //     'service_product_id',
    //     'trade_rcv_exp_acc_id',
    //     'ait_exp_acc_id',
    //     'dis_loan_acc_id',
    //     'lc_com_cha_acc_id',
    //     'git_material_acc_id',
    //     'git_ins_pre_acc_id',
    //     'pro_lc_cha_acc_id',
    //     'dmc_acc_id',
    //     'gite_acc_id',
    //     'tre_acc_id',
    //     're_acc_id',
    //     'fg_acc_id',
    //     'fabrics_acc_id',
    //     'ta_acc_id',
    //     'cutting_acc_id',
    //     'sewing_acc_id',
    //     'wash_acc_id',
    //     'finishing_acc_id',
    //     'packing_acc_id',
    //     'tpl_acc_id',

    //     'created_by',
    //     'updated_by',
    // ];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public static function boot(){
        parent::boot();
        static::creating(function($query){
            if(auth()->check()){
                $query->created_by = auth()->user()->id;
            }
        });
        static::updating(function($query){
            if(auth()->check()){
                $query->updated_by = auth()->user()->id;
            }
        });
    }
}
