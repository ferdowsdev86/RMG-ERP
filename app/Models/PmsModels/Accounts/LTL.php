<?php

namespace App\Models\PmsModels\Accounts;

use Carbon\Carbon;
use App\Models\Hr\Unit;
use Illuminate\Database\Eloquent\Model;
use App\Models\PmsModels\Accounts\LTLMonthlyPrincipal;

class LTL extends Model
{

	protected $table = 'pms.ltl';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $fillable = [
        'code',
        'bank_account_id',
        'loan_type',
        'payment_frequency',
        'code',
        'unit_id',
        'bank_id',
        'currency_id',
        'start_date',
        'end_date',
        'sattlement_date',
        'loan_period',
        'grace_period',
        'principal',
        'sanctioned_amount',
        'interest_rate_fixed',
        'interest_rate_sofr',
        'interest_rate',
        'interest_amount',
        'adjustment',
        'total_quarter',
        'grace_period_quarter',
        'last_drawable_date',
        'created_by',
        'reference_no',
    ];
    protected $dates = [
        'created_at', 'updated_at'
    ];

    protected $appends = ['unit_name', 'bank_name', 'currency', 'status', 'draw_amount', 'is_settled'];

    const LOAN_TYPE_DEG = 'deg';
    const LOAN_TYPE_NON_DEG = 'non deg';

    /**
     * ***********************************
     *************************************
     ************* ACCESSOR **************
     *************************************
     * ***********************************
     */
    public function getUnitNameAttribute()
    {
        return $this->unit->hr_unit_short_name;
    }
    public function getBankNameAttribute()
    {
        return $this->bank->bank_name;
    }
    public function getCurrencyAttribute()
    {
        return pms_currencies()[$this->currency_id]->code;
    }

    public function getStatusAttribute()
    {
        return 'active';
        // return !is_null($this->journal_master_id) ? 'active' : 'inactive';
    }

    public function getDrawAmountAttribute()
    {
        return $this->draws->sum('draw_amount');
    }

    public function getIsSettledAttribute()
    {

        if (!is_null($this->settlement_journal_master_id)) {
            return true;
        } else {
            $lastInstallment = $this->installments->last();
            
            if (!is_null($lastInstallment->interest_journal_master_id) && !is_null($lastInstallment->principal_journal_master_id)) {
                return true;
            }
        }
        
        return false;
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
    public function draws()
    {
        return $this->hasMany(LTLDraw::class, 'ltl_id', 'id');
    }

    public function installments()
    {
        return $this->hasMany(LTLInstallment::class, 'ltl_id', 'id');
    }

    public function monthlyInterests()
    {
        return $this->hasMany(LTLMonthlyInterest::class, 'ltl_id', 'id');
    }

    public function monthlyPrincipals()
    {
        return $this->hasMany(LTLMonthlyPrincipal::class, 'ltl_id', 'id');
    }

    public function unit()
    {
        return $this->belongsTo(Unit::class, 'unit_id', 'hr_unit_id');
    }

    public function bank()
    {
        return $this->belongsTo(BankAccount::class);
    }

    public function installmentBackup()
    {
        return $this->hasMany(LTLInstallmentBackup::class, 'ltl_id', 'id');
    }
    
    public function currency()
    {
        return  $this->belongsTo(Currency::class);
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
        static::creating(function($query){
            if(auth()->check()){
                $query->created_by = auth()->user()->id;
                $query->created_at = Carbon::now();
            }

            $query->code = self::_generateCode($query);
        });

        static::updating(function($query){
            if(auth()->check()){
                $query->updated_by = auth()->user()->id;
                $query->updated_at = Carbon::now();
            }
        });
    }

    public static function _generateCode($query)
    {
        $prefix = 'LTL';

        if (request()->unit_id == 1) {
            $companyPrefix = 'MBM';
        }

        if (request()->unit_id == 2) {
            $companyPrefix = 'CEIL';
        }

        if (request()->unit_id == 3) {
            $companyPrefix = 'AQL';
        }
        
        $row = self::select('code');

        if ($row->exists()) {
            $code = $row->orderBy('id', 'desc')->first()->code;
            $explodedCode = explode('-', $code);
            $explodedCode[2] = intval($explodedCode[2] + 1);

            $explodedCode[2] = sprintf('%05d', $explodedCode[2]);

            return implode('-', [$prefix, $companyPrefix, $explodedCode[2]]);
        }

        return $prefix . '-' . $companyPrefix . '-' . sprintf('%05d', 1);
    }
}
