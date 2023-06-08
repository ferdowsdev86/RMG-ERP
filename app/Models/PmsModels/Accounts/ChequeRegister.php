<?php

namespace App\Models\PmsModels\Accounts;

use Illuminate\Database\Eloquent\Model;

class ChequeRegister extends Model
{
	protected $table = 'pms.cheque_registers';
	protected $primaryKey = 'id';
    protected $guarded = [
        'bank_account_id',
        'entry_id',
        'supplier_ledger_id',
        'datetime',
        'source',
        'type',
        'cheque_number',
        'debit_credit',
        'amount',
        'narration',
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

    public function entry()
    {
        return $this->belongsTo(Entry::class);
    }

    public function supplierLedger()
    {
        return $this->hasOne(\App\Models\PmsModels\SupplierLedgers::class, 'id', 'supplier_ledger_id');
    }

    public function cheques()
    {
        return $this->hasMany(ChequeRegister::class, 'cheque_number', 'cheque_number');
    }

    public function creator()
    {
        return $this->hasOne(\App\User::class, 'id', 'created_by');
    }

    public function editor()
    {
        return $this->hasOne(\App\User::class, 'id', 'updated_by');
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
