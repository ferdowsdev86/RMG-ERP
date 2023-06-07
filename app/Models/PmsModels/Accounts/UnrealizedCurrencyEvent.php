<?php

namespace App\Models\PmsModels\Accounts;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class UnrealizedCurrencyEvent extends Model
{
    use SoftDeletes;

	protected $table = 'pms.unrealized_currency_events';
	protected $primaryKey = 'id';
    protected $guarded = [];
    protected $fillable = [
        'reference',
        'run_date',
        'reversal_date',
        'payable',
        'receivable',
        'created_by',
        'updated_by',
        'deleted_at',
    ];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function ledgers(){
        return $this->hasMany(UnrealizedCurrencyEventLedger::class, 'currency_event_id', 'id');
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
