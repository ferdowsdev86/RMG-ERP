<?php

namespace App\Models\PmsModels\Accounts;

use App\Exceptions\UserDisplayableException;
use Illuminate\Database\Eloquent\Model;

class LTLInstallmentBackup extends Model
{

	protected $table = 'pms.ltl_installments_backup';
	protected $primaryKey = 'id';
    public $timestamps = false;
    protected $guarded = [];

    protected $fillable = [
        'ltl_installment_id',
        'installment_no',
        'installment_date',
        'interest_rate',
        'interest',
        'principal',
        'outstanding'
    ];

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

    public function installment()
    {
        return $this->belongsTo(LTLInstallment::class);
    }

    /**
     * ***********************************
     *************************************
     *************** BOOT ****************
     *************************************
     * ***********************************
     */
    public static function boot(){
        parent::boot();
        static::updating(function($query){
            throw new UserDisplayableException('The record you want to delete is readonly');
        });
        static::deleting(function($query){
            throw new UserDisplayableException('The record you want to delete is readonly');
        });
    }
}
