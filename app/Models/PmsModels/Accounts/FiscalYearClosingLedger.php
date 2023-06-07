<?php

namespace App\Models\PmsModels\Accounts;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FiscalYearClosingLedger extends Model
{
    use SoftDeletes;

	protected $table = 'pms.fiscal_year_closing_ledgers';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $fillable = [
        'fiscal_year_closing_id',
        'chart_of_account_id',
        'previous_balance',
        'carry_forwarding_amount',
        'created_by',
        'updated_by',
        'deleted_at',
    ];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function fiscalYearClosing(){
        return $this->belongsTo(fiscalYearClosing::class);
    }

    public function chartOfAccount(){
        return $this->belongsTo(ChartOfAccount::class);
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
