<?php

namespace App\Models\PmsModels\Accounts;

use App\User;
use App\Models\Hr\Unit;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\PmsModels\Accounts\CashBudgetTransferChild;

class CashBudgetTransfer extends Model{
    use SoftDeletes;
    protected $table = 'pms.cash_budget_transfer';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function childs(){
        return $this->hasMany(CashBudgetTransferChild::class, 'cash_budget_transfer_id', 'id');
    }

    public function unit(){
        return $this->belongsTo(Unit::class, 'unit_id', 'hr_unit_id');
    }

    public function cost_center(){
        return $this->belongsTo(CostCentre::class, 'cost_center_id', 'id');
    }

    public function created_by(){
        return $this->belongsTo(User::class, 'created_by', 'id');
    }

    public function budget_input_by(){
        return $this->belongsTo(User::class, 'budget_input_by', 'id');
    }

    public function budget_approved_by(){
        return $this->belongsTo(User::class, 'budget_approved_by', 'id');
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