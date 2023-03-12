<?php

namespace App\Models\PmsModels\Accounts;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LoanLog extends Model
{
    use SoftDeletes;

	protected $table = 'pms.loan_logs';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $fillable = [
        'loan_id',
        'loan_schedule_id',
        'datetime',
        'logs',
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

    public function loanSchedule()
    {
        return $this->hasOne(LoanSchedule::class);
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
