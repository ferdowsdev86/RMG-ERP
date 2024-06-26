<?php

namespace App\Models\PmsModels\Accounts;

use Illuminate\Database\Eloquent\Model;

class LTLInstallment extends Model
{

	protected $table = 'pms.ltl_installments';
	protected $primaryKey = 'id';
    public $timestamps = false;
    protected $guarded = [];

    protected $fillable = [
        'installment_no',
        'installment_date',
        'interest_rate',
        'interest',
        'principal',
        'outstanding',
        'status'
    ];

    const STATUS_PROVISIONED = 1;
    const STATUS_PAID = 2;

    protected $appends = ['is_changed', 'edit_mode', 'backup', 'principal_provision_status', 'interest_provision_status', 'editable'];

    /**
     * ***********************************
     *************************************
     ************** ACCESSOR *************
     *************************************
     * ***********************************
     */
    public function getPrincipalProvisionStatusAttribute()
    {
        return $this->principal_journal_master_id ? 'Paid' : 'Not Paid';
    }

    public function getInterestProvisionStatusAttribute()
    {
        return $this->interest_journal_master_id ? 'Paid' : 'Not Paid';
    }
    
     /**
     * By default return false value
     *
     * @return boolean
     */
    public function getIsChangedAttribute()
    {
        return false;
    }

    /**
     * By default return false value
     *
     * @return boolean
     */
    public function getEditModeAttribute()
    {
        return false;
    }

    public function getBackupAttribute()
    {
        return [
            'installment_date' => $this->installment_date,
            'interest' => $this->interest,
            'interest_rate' => $this->interest_rate,
        ];
    }

    /**
     * By default return false value
     *
     * @return boolean
     */
    public function getEditableAttribute()
    {
        return is_null($this->interest_journal_master_id) && is_null($this->principal_journal_master_id) ? true : false;
    }

    /**
     * ***********************************
     *************************************
     *************** SCOPE ***************
     *************************************
     * ***********************************
     */
    public function scopePaid($query)
    {
        return $query->where('status', self::STATUS_PROVISIONED);
    }

    public function scopeProvisioned($query)
    {
        return $query->where('status', self::STATUS_PAID);
    }

    /**
     * ***********************************
     *************************************
     *********** RELATIONSHIP ************
     *************************************
     * ***********************************
     */
    public function ltl()
    {
        return $this->belongsTo(LTL::class);
    }

    public function installmentBackup()
    {
        return $this->hasMany(LTLInstallmentBackup::class);
    }
}
