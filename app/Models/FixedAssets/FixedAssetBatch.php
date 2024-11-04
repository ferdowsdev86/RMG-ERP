<?php

namespace App\Models\FixedAssets;

use App\Models\Hr\Location;
use App\Models\Hr\Unit;
use App\Models\PmsModels\Accounts\ChartOfAccount;
use App\Models\PmsModels\ProductUnit;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FixedAssetBatch extends Model
{
    use SoftDeletes;
	protected $table = 'pms.fixed_asset_batches';
	protected $primaryKey = 'id';
    protected $guarded = [];


    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function subject()
    {
        return $this->morphTo();
    }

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
    public function uom()
    {
        return $this->belongsTo(ProductUnit::class,'product_unit_id','id');
    }

    public function unit()
    {
        return $this->belongsTo(Unit::class,'unit_id','hr_unit_id');
    }

    public function cwip_account()
    {
        return $this->belongsTo(ChartOfAccount::class,'cwip_account_id','id');
    }

    public function location()
    {
        return $this->belongsTo(Location::class,'hr_location_id','hr_location_id');
    }

    public function asset_account()
    {
        return $this->belongsTo(ChartOfAccount::class,'asset_account_id','id');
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
