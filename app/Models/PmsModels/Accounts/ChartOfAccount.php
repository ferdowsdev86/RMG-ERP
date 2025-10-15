<?php

namespace App\Models\PmsModels\Accounts;

use App\Models\Hr\Unit;
use App\Models\PmsModels\CoaOb;
use App\Models\PmsModels\CoaObAudit;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ChartOfAccount extends Model
{
    use SoftDeletes;
    protected $table = 'pms.chart_of_accounts';
    protected $primaryKey = 'id';
    protected $guarded = [];
    protected $fillable = [
        'account_group_id',
        'code',
        'name',
        'type',
        'exchange_rate_id',
        'opening_balance',
        'bank_or_cash',
        'reconciliation',
        'notes',
        'is_reviewed',
        'is_assessed',
        'is_approved',
        'created_by',
        'updated_by',
        'unit_id',
        'opening_balance_time',
        'opening_balance_date',
        'depreciation_rate',
        'expense_group_id'
    ];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function accountGroup()
    {
        return $this->belongsTo(AccountGroup::class);
    }

    public function exchangeRate()
    {
        return $this->belongsTo(ExchangeRate::class);
    }
    public function hr_unit()
    {
        return $this->belongsTo(Unit::class,'unit_id','hr_unit_id');
    }

    public function entries()
    {
        return $this->hasMany(Entry::class);
    }

    public function bankAccounts()
    {
        return $this->hasMany(BankAccount::class, 'chart_of_account_id', 'id');
    }

    public function openingBalances()
    {
        return $this->hasMany(CoaOb::class, 'coa_id', 'id');
    }
    public function openingBalancesAudit()
    {
        return $this->hasMany(CoaObAudit::class, 'coa_id', 'id');
    }

    public function costCentres()
    {
        return $this->hasMany(CostCentre::class, 'chart_of_account_id', 'id');
    }

    public function fiscalYearClosingLedgers(){
        return $this->hasMany(FiscalYearClosingLedger::class, 'chart_of_account_id', 'id');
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
