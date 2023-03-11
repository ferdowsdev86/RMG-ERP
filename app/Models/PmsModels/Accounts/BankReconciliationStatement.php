<?php

namespace App\Models\PmsModels\Accounts;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BankReconciliationStatement extends Model
{
    use SoftDeletes;
	protected $table = 'pms.bank_reconciliation_statements';
	protected $primaryKey = 'id';
    protected $guarded = [];
    protected $fillable = [
        'bank_account_id',
        'code',
        'date',
        'book_balance',
        'bank_interest_earned',
        'bank_interest_earned_narration',
        'bank_balance',
        'reconciling_amount',
        'bank_charges',
        'bank_charges_narration',
        'difference',
        'reconciling_entries',
        'pending_entries',
        'created_by',
        'updated_by',
    ];
    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function bankAccount()
    {
        return $this->belongsTo(BankAccount::class);
    }

    public function creator()
    {
        return $this->hasOne(\App\User::class, 'id', 'created_by');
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
