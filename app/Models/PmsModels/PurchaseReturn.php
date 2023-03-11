<?php

namespace App\Models\PmsModels;

use Illuminate\Database\Eloquent\Model;
use App\Models\PmsModels\Grn\GoodsReceivedItem;
use Illuminate\Database\Eloquent\SoftDeletes;

class PurchaseReturn extends Model
{
    use SoftDeletes;
	protected $table = 'pms.purchase_returns';
	protected $primaryKey = 'id';
    protected $guarded = [];
    protected $fillable = [
        'goods_received_item_id',
        'code',
        'return_note',
        'return_qty',
        'received_qty',
        'status',
    ];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function relGoodsReceivedItems()
    {
        return $this->belongsTo(GoodsReceivedItem::class, 'goods_received_item_id', 'id');
    }

    public function gateOuts()
    {
        return $this->hasMany(PurchaseReturnGateOut::class, 'purchase_return_id', 'id');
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
