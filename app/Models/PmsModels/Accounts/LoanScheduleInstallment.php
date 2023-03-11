<?php

namespace App\Models\PmsModels\Accounts;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LoanScheduleInstallment extends Model
{
    use SoftDeletes;

	protected $table = 'pms.loan_schedule_installments';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $fillable = [
        'loan_schedule_id',
        'month',
        'year',
        'from',
        'to',
        'installment',
        'principal',
        'interest_rate',
        'interest',
        'urpa',
        'provision',
        'provision_entry_id',
        'provision_reversal',
        'provision_reversal_entry_id',
        'paid',
        'loan_schedule_payment_id',
        'rescheduled',
        'created_by',
        'updated_by',
        'deleted_at',
    ];
    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function loanSchedule()
    {
        return $this->belongsTo(loanSchedule::class);
    }

    public function provisionEntry()
    {
        return $this->hasOne(Entry::class, 'id', 'provision_entry_id');
    }

    public function provisionReversalEntry()
    {
        return $this->hasOne(Entry::class, 'id', 'provision_reversal_entry_id');
    }

    public function loanSchedulePayment()
    {
        return $this->hasOne(LoanSchedulePayment::class, 'id', 'loan_schedule_payment_id');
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
