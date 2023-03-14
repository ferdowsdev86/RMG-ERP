<?php

namespace App\Models\PmsModels\Accounts;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LoanSchedulePayment extends Model
{
    use SoftDeletes;

	protected $table = 'pms.loan_schedule_payments';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $fillable = [
        'loan_schedule_id',
        'month',
        'year',
        'from',
        'to',
        'date',
        'amount',
        'desc',
        'entry_id',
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

    public function entry()
    {
        return $this->belongsTo(Entry::class);
    }

    public function installments()
    {
        return $this->hasMany(LoanScheduleInstallment::class, 'loan_schedule_payment_id', 'id');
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
