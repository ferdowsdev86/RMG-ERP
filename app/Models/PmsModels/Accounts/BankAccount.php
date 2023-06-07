<?php

namespace App\Models\PmsModels\Accounts;

use Illuminate\Database\Eloquent\Model;

class BankAccount extends Model
{
	protected $table = 'pms.bank_accounts';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $fillable = [
        'code',
        'type',
        'name',
        'number',
        'bank_name',
        'bank_address',
        'last_reconciled_date',
        'ending_reconcile_balance',
        'chart_of_account_id',
        'bank_charges_account',
        'currency_id',
        'is_reviewed',
        'is_assessed',
        'is_approved',
        'created_by',
        'updated_by',
        'deleted_at',
    ];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function chartOfAccount()
    {
        return $this->hasOne(ChartOfAccount::class, 'id', 'chart_of_account_id');
    }

    public function bankChargesAccount()
    {
        return $this->hasOne(ChartOfAccount::class, 'id', 'bank_charges_account');
    }

    public function currency(){
        return $this->belongsTo(Currency::class);
    }

    public function bankReconciliationStatements()
    {
        return $this->hasMany(BankReconciliationStatement::class);
    }

    public function loans()
    {
        return $this->hasMany(Loan::class);
    }

    public function chequeBooks()
    {
        return $this->hasMany(ChequeBook::class);
    }

    public static function boot(){
        parent::boot();
        static::creating(function($query){
            if(\Auth::check()){
                $query->created_by = @\Auth::user()->id;
            }
        });
        static::updating(function($query){
            if(\Auth::check()){
                $query->updated_by = @\Auth::user()->id;
            }
        });
    }
}
