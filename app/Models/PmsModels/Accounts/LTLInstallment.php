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
