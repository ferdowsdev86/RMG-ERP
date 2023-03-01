<?php

namespace App\Models\FixedAssets;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FixedAssetLocation extends Model
{
    use SoftDeletes;
	protected $table = 'pms.fixed_asset_locations';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $fillable = [
        'unit_id',
        'category_id',
        'code',
        'name',
        'contact_for_deliveries',
        'address',
        'phone',
        'mobile',
        'email',
        'created_by',
        'updated_by',
    ];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function unit()
    {
        return $this->hasOne(\App\Models\Hr\Unit::class, 'hr_unit_id', 'unit_id');
    }

    public function category()
    {
        return $this->belongsTo(\App\Models\PmsModels\Category::class);
    }

    public function grn()
    {
        return $this->hasMany(\App\Models\PmsModels\Grn\GoodsReceivedItemStockIn::class, 'fixed_asset_location_id', 'id');
    }

    public function fixedAssetBatchItemUsers()
    {
        return $this->hasMany(FixedAssetBatchItemUser::class);
    }

    public function movements()
    {
        return $this->hasMany(FixedAssetItemMovement::class, 'fixed_asset_location_id', 'id');
    }

    public function inspections()
    {
        return $this->hasMany(FixedAssetItemPhysicalStatus::class, 'fixed_asset_location_id', 'id');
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
