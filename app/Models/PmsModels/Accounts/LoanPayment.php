<?php

namespace App\Models\PmsModels\Accounts;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LoanPayment extends Model{
    use SoftDeletes;

	protected $table = 'pms.loan_payments';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $fillable = [
        'loan_id',
        'payment_type',
        'amount',
        'current_principal_amount',
        'due_amount',
        'current_daily_interest_amount',
        'current_total_interest_amount',
        'payment_date',
        'created_by',
        'updated_by',
        'deleted_ny',
    ];
    protected $dates = [
        'created_at', 'updated_at', 'deleted_at'
    ];

    public function loan()
    {
        return $this->belongsTo(Loan::class);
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
