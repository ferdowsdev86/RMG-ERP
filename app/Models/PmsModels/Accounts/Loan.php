<?php

namespace App\Models\PmsModels\Accounts;

use Illuminate\Database\Eloquent\Model;
use App\Models\PmsModels\Accounts\LoanLog;
use App\Models\PmsModels\Accounts\Currency;
use App\Models\PmsModels\Accounts\LoanType;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\PmsModels\Accounts\BankAccount;
use App\Models\PmsModels\Accounts\LoanSchedule;
use App\Models\PmsModels\Accounts\LoanPaymentSchedule;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Loan extends Model
{
    use SoftDeletes;

	protected $table = 'pms.loans';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $fillable = [
        'loan_type_id',
        'bank_account_id',
        'code',
        'name',
        'desc',
        'cycle',
        'principal',
        'principal_paid',
        'interest_rate',
        'number_of_installments',
        'installment_amount',
        'first_instalment_date',
        'interest_calculation_starts_from',
        'status',
        'attachments',
        'created_by',
        'updated_by',
        'deleted_at',
        'draw_date',
        'daily_interest_rate',
        'maturity_date',
        'satelment_date',
        'method_actual',
        'interest_amount',
        'currency_id',
        'purpose',
        'year',
        'is_sattle'
    ];
    protected $dates = [
        'created_at', 'updated_at'
    ];

    const TYPE_SHORT_TERM = 1;
    const TYPE_LONG_TERM = 2;
    const TYPE_LEASE = 3;

    const STATUS_DRAFT = 1;
    const STATUS_PROVISIONED = 2;
    const STATUS_PAID = 3;

    const STL_SOURCE = 1;

    /**
     * ***********************************
     *************************************
     *************** SCOPE ***************
     *************************************
     * ***********************************
     */
    public function scopeType($query, int $typeId)
    {
        return $query->where('loan_type_id', $typeId);
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    /**
     * ***********************************
     *************************************
     *********** RELATIONSHIP ************
     *************************************
     * ***********************************
     */
    public function loanType()
    {
        return $this->belongsTo(LoanType::class);
    }

    public function bankAccount()
    {
        return $this->belongsTo(BankAccount::class);
    }

    public function partialPayments()
    {
        return $this->hasMany(LoanPayment::class);
    }

    public function schedules()
    {
        return $this->hasMany(LoanSchedule::class);
    }

    public function logs()
    {
        return $this->hasMany(LoanLog::class);
    }

    public function interests()
    {
        return  $this->hasMany(LoanInterest::class);
    }

    public function payment_schedule()
    {
        return  $this->hasMany(LoanPaymentSchedule::class);
    }
    public function currency()
    {
        return  $this->belongsTo(Currency::class);
    }

    /**
     * Get the post's image.
     */
    public function loanInterest()
    {
        return $this->morphMany(LoanInterestProvision::class, 'subject');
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
            }

            $query->code = self::_generateCode($query);
            $query->status = 'approved';
        });
        static::updating(function($query){
            if(auth()->check()){
                $query->updated_by = auth()->user()->id;
            }
        });
    }

    public static function _generateCode($query)
    {
        $loanType = self::TYPE_SHORT_TERM;
        
        if ($loanType === self::TYPE_SHORT_TERM) {
            $prefix = 'STL';
        }
        if ($loanType === self::TYPE_LONG_TERM) {
            $prefix = 'LTL';
        }
        if ($loanType === self::TYPE_LEASE) {
            $prefix = 'LES';
        }

        $companyPrefix = $query->bankAccount->unit->hr_unit_short_name;

        $row = self::select('code')->where('loan_type_id', $loanType);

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
