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
        'interest',
        'principal',
        'outstanding',
        'status'
    ];

    const STATUS_PROVISIONED = 1;
    const STATUS_PAID = 2;

    protected $appends = ['is_changed', 'edit_mode', 'backup'];

    /**
     * ***********************************
     *************************************
     ************** ACCESSOR *************
     *************************************
     * ***********************************
     */
    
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
            'interest' => $this->interest
        ];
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
