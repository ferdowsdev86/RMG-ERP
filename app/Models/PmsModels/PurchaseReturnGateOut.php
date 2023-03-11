<?php

namespace App\Models\PmsModels;

use Illuminate\Database\Eloquent\Model;
use App\Models\PmsModels\PurchaseReturn;
use Illuminate\Database\Eloquent\SoftDeletes;

class PurchaseReturnGateOut extends Model
{
    use SoftDeletes;
	protected $table = 'pms.purchase_return_gate_outs';
	protected $primaryKey = 'id';
    protected $guarded = [];
    protected $fillable = [
        'purchase_return_id',
        'batch',
        'date',
        'qty',
        'created_by',
        'updated_by',
    ];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function purchaseReturn()
    {
        return $this->hasOne(PurchaseReturn::class, 'id', 'purchase_return_id');
    }

    public function gateOuts()
    {
        return $this->hasMany(PurchaseReturnGateOut::class, 'batch', 'batch');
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
