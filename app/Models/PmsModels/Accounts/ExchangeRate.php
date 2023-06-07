<?php

namespace App\Models\PmsModels\Accounts;

use Illuminate\Database\Eloquent\Model;

class ExchangeRate extends Model
{
	protected $table = 'pms.exchange_rates';
	protected $primaryKey = 'id';
    protected $guarded = [];
    protected $fillable= [
        'currency_id',
        'reference',
        'datetime',
        'rates',
        'desc',
        'created_by',
        'updated_by',
        'deleted_at',
    ];
    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function currency()
    {
        return $this->belongsTo(Currency::class);
    }

    public function openingBalances()
    {
        return $this->hasMany(ChartOfAccount::class);
    }

    public function quotations()
    {
        return $this->hasMany(\App\Models\PmsModels\Quotations::class);
    }

    public function entries()
    {
        return $this->hasMany(Entry::class);
    }

    public function fiscalYearClosing(){
        return $this->hasMany(FiscalYearClosing::class, 'exchange_rate_id', 'id');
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
