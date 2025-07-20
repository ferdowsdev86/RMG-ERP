<?php

namespace App\Models\PmsModels\Accounts;

use Illuminate\Database\Eloquent\Model;
use App\Models\BillTracking\BillReceive;
use App\Models\Hr\Unit;
class EntryItem extends Model
{
	protected $table = 'pms.entry_items';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $fillable = [
        'entry_id',
        'unit_id',
        'cost_centre_id',
        'sub_cost_center_id',
        'chart_of_account_id',
        'amount',
        'debit_credit',
        'reconciliation_date',
        'narration',
        'type',
        'source',
        'deleted_at',
        'supplier_id','supplier_type'
    ];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function entry()
    {
        return $this->belongsTo(Entry::class);
    }

    public function billRcv()
    {
        return $this->belongsTo(BillReceive::class, 'source', 'id');
    }

    public function unit()
    {
        return $this->belongsTo(Unit::class, 'unit_id', 'hr_unit_id');
    }

    public function costCentre()
    {
        return $this->belongsTo(CostCentre::class);
    }

    public function subCostCenter()
    {
        return $this->belongsTo(CostCentre::class);
    }

    public function chartOfAccount()
    {
        return $this->belongsTo(ChartOfAccount::class);
    }

    public function editor()
    {
        return $this->hasOne(\App\User::class, 'id', 'updated_by');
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
