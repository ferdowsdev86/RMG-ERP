<?php

namespace App\Models\PmsModels\Accounts;

use App\Models\Hr\Unit;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class LTLMonthlyPrincipal extends Model
{

	protected $table = 'pms.ltl_principal_provisions';
	protected $primaryKey = 'id';
    protected $guarded = [];

    public $timestamps = false;

    protected $fillable = [
        'ltl_id',
        'provision_no',
        'ltl_installment_id',
        'provision_date',
        'number_of_days',
        'amount',
        'journal_master_id'
    ];

    protected $appends = ['provision_status'];
    
    /**
     * ***********************************
     *************************************
     ************* ACCESSOR **************
     *************************************
     * ***********************************
     */
    public function getProvisionStatusAttribute()
    {
        return $this->journal_master_id ? 'Provisioned' : 'Not Provisioned';
    }

    /**
     * ***********************************
     *************************************
     *************** SCOPE ***************
     *************************************
     * ***********************************
     */

    /**
     * ***********************************
     *************************************
     *********** RELATIONSHIP ************
     *************************************
     * ***********************************
     */
    public function installments()
    {
        return $this->belongsTo(LTLInstallment::class, 'ltl_installment_id', 'id');
    }

    public function loan()
    {
        return $this->belongsTo(LTL::class, 'ltl_id', 'id');
    }
}
