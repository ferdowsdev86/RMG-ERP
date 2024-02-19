<?php

namespace App\Models\PmsModels\Accounts;

use App\Models\Hr\Unit;
use App\Models\GlobalSetting\Bank;
use Illuminate\Database\Eloquent\Model;

class BankAccount extends Model
{
	protected $table = 'pms.bank_accounts';
	protected $primaryKey = 'id';
    protected $guarded = [];
    protected $with = ['unit'];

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
        'bank_id',
        'unit_id',
        'bat_id',
        'fdr_status'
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

    public function bank(){
        return $this->belongsTo(Bank::class,'bank_id','id');
    }

    public function unit(){
        return $this->belongsTo(Unit::class,'unit_id','hr_unit_id');
    }

    public function type(){
        return $this->belongsTo(BankAccountType::class,'bat_id','id');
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
