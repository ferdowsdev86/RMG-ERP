<?php

namespace App\Models\FixedAssets;

use App\Models\Hr\Unit;
use App\Models\Hr\Location;
use App\Models\PmsModels\Product;
use App\Models\PmsModels\ProductUnit;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\PmsModels\Accounts\ChartOfAccount;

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
    public function product()
    {
        return $this->belongsTo(Product::class,'product_id','id');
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
    public function item_depreciations()
    {
        return $this->hasMany(FixedAssetBatchItemDepreciation::class);
    }

    // Accessor for total depreciation amount
    public function getItemDepreciationsTotalAmountAttribute()
    {
        return $this->item_depreciations->sum('amount');
    }

    // Accessor for last month's depreciation amount
    public function getItemDepreciationsLastMonthAmountAttribute()
    {
        $lastMonthStartDate = date("Y-m-01", strtotime("first day of last month"));
        $lastMonthEndDate = date("Y-m-t", strtotime("last day of last month"));

        return $this->item_depreciations()
                    ->whereBetween('date', [$lastMonthStartDate, $lastMonthEndDate])
                    ->sum('amount');
    }

    public function getItemDepreciationsCurrentMonthAmountAttribute()
    {
        $monthStartDate = date("Y-m-01");
        $monthEndDate = date("Y-m-t");

        return $this->item_depreciations()
                    ->whereBetween('date', [$monthStartDate, $monthEndDate])
                    ->sum('amount');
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
