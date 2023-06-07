<?php

namespace App\Models\PmsModels\Accounts;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class UnrealizedCurrencyEventLedger extends Model
{
    use SoftDeletes;

	protected $table = 'pms.unrealized_currency_event_ledgers';
	protected $primaryKey = 'id';
    protected $guarded = [];
    protected $fillable = [
        'currency_event_id',
        'chart_of_account_id',
        'transaction_currency_id',
        'reporting_currency_id',
        'transaction_amount',
        'transaction_exchange_rate',
        'reporting_amount',
        'run_date_exchange_rate',
        'unrealized_amount',
        'gain',
        'loss',
        'deleted_at',
    ];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function currencyEvent(){
        return $this->hasOne(UnrealizedCurrencyEvent::class, 'id', 'currency_event_id');
    }

    public function chartOfAccount(){
        return $this->hasOne(ChartOfAccount::class, 'id', 'chart_of_account_id');
    }

    public function transactionCurrency(){
        return $this->hasOne(Currency::class, 'id', 'transaction_currency_id');
    }

    public function reportingCurrency(){
        return $this->hasOne(Currency::class, 'id', 'reporting_currency_id');
    }
}
