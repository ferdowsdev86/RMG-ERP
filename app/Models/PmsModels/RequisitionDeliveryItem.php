<?php

namespace App\Models\PmsModels;

use Illuminate\Database\Eloquent\Model;

class RequisitionDeliveryItem extends Model
{
	protected $table = 'pms.requisition_delivery_items';
	protected $primaryKey = 'id';
    protected $fillable = ['requisition_delivery_id','product_id','delivery_qty','status','warehouse_id',
    'cost_center_id','sub_cost_center_id','cwip_coa_id','inv_cwip','inv_coa_id','cc_coa_id'];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id', 'id');
    }

    public function relRequisitionDelivery()
    {
        return $this->belongsTo(RequisitionDelivery::class, 'requisition_delivery_id', 'id');
    }

    public function batches()
    {
        return $this->hasMany(\App\Models\FixedAssets\FixedAssetBatch::class);
    }

    public function assetCostingEntries()
    {
        return $this->hasMany(\App\Models\FixedAssets\AssetCostingEntry::class, 'requisition_delivery_item_id', 'id');
    }

    public function warehouse()
    {
        return $this->hasOne(\App\Models\PmsModels\Warehouses::class, 'id', 'warehouse_id');
    }

    //define static boot/register for created_by & updated_by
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
