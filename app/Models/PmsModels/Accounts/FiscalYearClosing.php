<?php

namespace App\Models\PmsModels\Accounts;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FiscalYearClosing extends Model
{
    use SoftDeletes;

	protected $table = 'pms.fiscal_year_closings';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $fillable = [
        'reference',
        'date',
        'time',
        'company_id',
        'from_fiscal_year_id',
        'to_fiscal_year_id',
        'exchange_rate_id',
        'balance',
        'profit_loss',
        'retained_earnings',
        'created_by',
        'updated_by',
        'deleted_at',
    ];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function company(){
        return $this->hasOne(Company::class, 'id', 'company_id');
    }

    public function fromFiscalYear(){
        return $this->hasOne(FiscalYear::class, 'id', 'from_fiscal_year_id');
    }

    public function toFiscalYear(){
        return $this->hasOne(FiscalYear::class, 'id', 'to_fiscal_year_id');
    }

    public function exchangeRate(){
        return $this->hasOne(ExchangeRate::class, 'id', 'exchange_rate_id');
    }

    public function ledgers(){
        return $this->hasMany(FiscalYearClosingLedger::class, 'fiscal_year_closing_id', 'id');
    }

    public function creator(){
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
