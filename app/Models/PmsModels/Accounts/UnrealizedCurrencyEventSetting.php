<?php

namespace App\Models\PmsModels\Accounts;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class UnrealizedCurrencyEventSetting extends Model
{
    use SoftDeletes;

	protected $table = 'pms.unrealized_currency_event_settings';
	protected $primaryKey = 'id';
    protected $guarded = [];
    protected $fillable = [
        'asset_ledgers',
        'liability_ledgers',
        'pnl_asset_ledger_id',
        'pnl_liability_ledger_id',
        'provision_asset_ledger_id',
        'provision_liability_ledger_id',
        'created_by',
        'updated_by',
        'deleted_at',
    ];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function pnlAssetLedger(){
        return $this->hasOne(ChartOfAccount::class, 'id', 'pnl_asset_ledger_id');
    }

    public function pnlLiabilityLedger(){
        return $this->hasOne(ChartOfAccount::class, 'id', 'pnl_liability_ledger_id');
    }

    public function provisionAssetLedger(){
        return $this->hasOne(ChartOfAccount::class, 'id', 'provision_asset_ledger_id');
    }

    public function provisionLiabilityLedger(){
        return $this->hasOne(ChartOfAccount::class, 'id', 'provision_liability_ledger_id');
    }

    public function creator(){
        return $this->hasOne(\App\User::class, 'id', 'created_by');
    }

    public function editor(){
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
