<?php

namespace App\Models\PmsModels\Accounts;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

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
        'purpose'
    ];
    protected $dates = [
        'created_at', 'updated_at'
    ];

    const TYPE_SHORT_TERM = 1;
    const TYPE_LONG_TERM = 2;

    public function loanType()
    {
        return $this->belongsTo(LoanType::class);
    }

    public function bankAccount()
    {
        return $this->belongsTo(BankAccount::class);
    }

    public function schedules()
    {
        return $this->hasMany(LoanSchedule::class);
    }

    public function logs()
    {
        return $this->hasMany(LoanLog::class);
    }

    public function stlInterests()
    {
        return  $this->hasMany(FinShortTermLoanInterest::class);
    }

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
