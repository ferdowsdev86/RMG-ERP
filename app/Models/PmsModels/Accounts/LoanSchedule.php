<?php

namespace App\Models\PmsModels\Accounts;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LoanSchedule extends Model
{
    use SoftDeletes;

	protected $table = 'pms.loan_schedules';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $fillable = [
        'loan_id',
        'code',
        'principal',
        'interest_rate',
        'number_of_installments',
        'installment_amount',
        'rescheduled',
        'created_by',
        'updated_by',
        'deleted_at',
    ];
    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function loan()
    {
        return $this->belongsTo(Loan::class);
    }

    public function installments()
    {
        return $this->hasMany(LoanScheduleInstallment::class);
    }

    public function payments()
    {
        return $this->hasMany(LoanSchedulePayment::class);
    }

    public function logs()
    {
        return $this->hasMany(LoanLog::class, 'loan_schedule_id', 'id');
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
