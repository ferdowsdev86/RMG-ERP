<?php

namespace App\Models\Commercial;

use App\User;
use App\Models\Hr\Unit;
use App\Models\Merch\MrFile;
use App\Models\GlobalSetting\Bank;
use App\Models\Merch\BuyerContact;
use App\Models\GlobalSetting\Branch;
use Illuminate\Database\Eloquent\Model;
use App\Models\Commercial\SalesContractAmend;

class SalesContract extends Model
{
    protected $table= 'cm_sales_contract';
    public $timestamps= false;

    protected $guarded = [];

    public function mr_buyer()
    {
    	return $this->hasOne('App\Models\Commercial\MrBuyer', 'b_id', 'mr_buyer_b_id');
    }
    public function mr_unit()
    {
    	return $this->hasOne(Unit::class, 'hr_unit_id', 'hr_unit_id');
    }
    public function amend()
    {
    	return $this->hasMany(SalesContractAmend::class, 'cm_sales_contract_id', 'id');
    }
    public function latest_amend()
    {
    	return $this->hasOne(SalesContractAmend::class, 'cm_sales_contract_id', 'id')->latest();
    }

    public function latest_lock_amend()
    {
        return $this->hasOne(SalesContractAmend::class, 'cm_sales_contract_id', 'id')
                    ->where('lock_status', 1)
                    ->latest();
    }

    public function approver()
    {
    	return $this->belongsTo(User::class, 'approved_by', 'id');
    }
    public function buyer_contact()
    {
    	return $this->belongsTo(BuyerContact::class, 'mr_buyer_contact_id', 'bcont_id');
    }
    public function cm_file()
    {
    	return $this->belongsTo(CmFile::class, 'file_no_id', 'id');
    }

    public function sc_files()
    {
        return $this->hasMany(MrFile::class, 'subject_id', 'id')->where('subject_type', 'sales_contract');
    }

    public function cm_bank()
    {
    	return $this->hasOne('App\Models\Commercial\Bank', 'id', 'lc_open_bank_id');
    }

    public function bank_info()
    {
    	return $this->hasOne(Bank::class, 'id', 'lc_open_bank_id');
    }
    public function branch_info()
    {
    	return $this->hasOne(Branch::class, 'id', 'lc_bank_branch_id');
    }

    public function amend_orders()
    {
        return $this->hasManyThrough(
            SalesContractOrder::class,
            SalesContractAmend::class,
            'cm_sales_contract_id', // Foreign key on cm_sales_contract_amend table...
            'cm_sales_contract_amend_id', // Foreign key on cm_sales_contract_order table...
            'id', // Local key on cm_sales_contract table...
            'id' // Local key on cm_sales_contract_amend table...
        );
    }

    public function last_locked_amend()
    {
        return $this->hasOne(SalesContractAmend::class, 'cm_sales_contract_id', 'id')->where('lock_status',1)->latest();
    }

}
