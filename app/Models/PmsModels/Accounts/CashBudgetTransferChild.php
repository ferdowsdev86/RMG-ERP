<?php

namespace App\Models\PmsModels\Accounts;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\PmsModels\Accounts\CashBudgetEmployee;

class CashBudgetTransferChild extends Model{
    use SoftDeletes;
    protected $table = 'pms.cash_budget_transfer_child';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function CBT(){
        return $this->belongsTo(CashBudgetTransfer::class, 'id', 'cash_budget_transfer_id');
    }
    public function coa(){
        return $this->belongsTo(ChartOfAccount::class, 'coa_id', 'id');
    }
    public function childs(){
        return $this->hasMany(CashBudgetEmployee::class, 'cash_budget_transfer_child_id', 'id');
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