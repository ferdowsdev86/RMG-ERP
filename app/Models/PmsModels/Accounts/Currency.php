<?php

namespace App\Models\PmsModels\Accounts;

use Illuminate\Database\Eloquent\Model;

class Currency extends Model
{
	protected $table = 'pms.currencies';
	protected $primaryKey = 'id';
    protected $guarded = [];
    protected $fillable = [
        'currency_type_id',
        'code',
        'name',
        'symbol',
        'hundreds',
        'country',
        'desc',
        'created_by',
        'updated_by',
        'deleted_at',
        'mr_currency_id'
    ];
    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function currencyType()
    {
        return $this->belongsTo(CurrencyType::class);
    }

    public function exchangeRates()
    {
        return $this->hasMany(ExchangeRate::class);
    }

    public function bankAccounts()
    {
        return $this->hasMany(BankAccount::class);
    }

    public function suppliers()
    {
        return $this->hasMany(\App\Models\PmsModels\SupplierCurrency::class);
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
