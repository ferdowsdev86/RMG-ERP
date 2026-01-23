<?php

namespace App\Models\FixedAssets;

use Illuminate\Database\Eloquent\Model;
use App\Models\Merch\Supplier;
class AssetCostingEntry extends Model
{
	protected $table = 'pms.asset_costing_entries';
	protected $primaryKey = 'id';
    protected $guarded = [];
    protected $fillable = [
        'supplier_id',
        'purchase_order_id',
        'goods_received_items_stock_in_id',
        'requisition_delivery_item_id',
        'date',
        'time',
        'cost',
        'details',
        'attachments',
        'created_by',
        'updated_by',
    ];
    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function supplier()
    {
        return $this->hasOne(Supplier::class, 'sup_id', 'supplier_id');
    }

    public function purchaseOrder()
    {
        return $this->belongsTo(\App\Models\PmsModels\Purchase\PurchaseOrder::class);
    }

    public function goodsReceivedItemsStockIn()
    {
        return $this->belongsTo(\App\Models\PmsModels\Grn\GoodsReceivedItemStockIn::class);
    }

    public function requisitionDeliveryItem()
    {
        return $this->belongsTo(\App\Models\PmsModels\RequisitionDeliveryItem::class);
    }

    public function creator()
    {
        return $this->hasOne(\App\User::class, 'id', 'created_by');
    }

    public static function boot(){
        parent::boot();
        static::creating(function($query){
            if(auth()->check()){
                $query->created_by = auth()->user()->id;
            }
        });
        static::updating(function($query){
            if(\auth()->check()){
                $query->updated_by = auth()->user()->id;
            }
        });
    }
}
