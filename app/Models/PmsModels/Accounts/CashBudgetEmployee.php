<?php

namespace App\Models\PmsModels\Accounts;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\User;

class CashBudgetEmployee extends Model{
    use SoftDeletes;
    protected $table = 'pms.cash_budget_employee';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function CBTC(){
        return $this->belongsTo(CashBudgetTransferChild::class, 'id', 'cash_budget_transfer_child_id');
    }
    public function user(){
        return $this->belongsTo(User::class, 'budget_input_by', 'id');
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