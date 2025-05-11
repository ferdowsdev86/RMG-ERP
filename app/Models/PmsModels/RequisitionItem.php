<?php

namespace App\Models\PmsModels;

use App\Models\Inventory\MrCatItem;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class RequisitionItem extends Model
{
    protected $table = 'pms.requisition_items';
    use SoftDeletes;
    protected $fillable = [
        'requisition_id',
        'product_id',
        'qty',
        'requisition_qty',
        'delivery_qty',
        'purchase_qty',
        'qc_qty',
        'comment',
        'is_send',
        'po_generate',
        'particulars',
        'import_bill_tc_id',
        'amount',
        'price',
        'parent_id',
        'replaced_product_id'
    ];

    public function requisition()
    {
        return $this->belongsTo(Requisition::class, 'requisition_id', 'id');
    }

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id', 'id');
    }
    public function mconTradingItems()
    {
        return $this->belongsTo(\App\Models\MconTrading\Product::class, 'product_id', 'id');
    }
    public function material()
    {
        return $this->belongsTo(MrCatItem::class, 'product_id', 'id');
    }

    public function notification()
    {
        return $this->hasOne(Notification::class, 'requisition_item_id', 'id');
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
