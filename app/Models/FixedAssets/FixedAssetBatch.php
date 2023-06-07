<?php

namespace App\Models\FixedAssets;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FixedAssetBatch extends Model
{
    use SoftDeletes;
	protected $table = 'pms.fixed_asset_batches';
	protected $primaryKey = 'id';
    protected $guarded = [];
    protected $fillable = [
        'goods_received_items_stock_in_id',
        'requisition_delivery_item_id',
        'cost_centre_id',
        'batch',
        'depreciation_method_id',
        'base_rate',
        'rate_multiplier',
        'depreciation_rate',
        'is_yearly',
        'years',
        'is_onetime',
        'depreciation_start_date',
        'created_by',
        'updated_by',
    ];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function goodsReceivedItemsStockIn()
    {
        return $this->belongsTo(\App\Models\PmsModels\Grn\GoodsReceivedItemStockIn::class);
    }

    public function requisitionDeliveryItem()
    {
        return $this->belongsTo(\App\Models\PmsModels\RequisitionDeliveryItem::class);
    }

    public function costCentre()
    {
        return $this->belongsTo(\App\Models\PmsModels\Accounts\CostCentre::class);
    }

    public function depreciationMethod()
    {
        return $this->belongsTo(DepreciationMethod::class);
    }

    public function items()
    {
        return $this->hasMany(FixedAssetBatchItem::class);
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
