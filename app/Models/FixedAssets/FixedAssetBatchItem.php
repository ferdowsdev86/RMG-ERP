<?php

namespace App\Models\FixedAssets;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FixedAssetBatchItem extends Model
{
    use SoftDeletes;
	protected $table = 'pms.fixed_asset_batch_items';
	protected $primaryKey = 'id';
    protected $guarded = [];
    protected $fillable = [
        'fixed_asset_batch_id',
        'final_asset_id',
        'asset_code',
        'asset_value',

        'is_disposed',
        'disposal_type',
        'disposal_amount',
        'gain_loss',
        'disposal_remarks',
        'disposed_at',
        'disposed_by',

        'created_by',
        'updated_by',
    ];
    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function batch()
    {
        return $this->hasOne(FixedAssetBatch::class, 'id', 'fixed_asset_batch_id');
    }

    public function finalAsset()
    {
        return $this->hasOne(\App\Models\PmsModels\Product::class, 'id', 'final_asset_id');
    }

    public function users()
    {
        return $this->hasMany(FixedAssetBatchItemUser::class);
    }

    public function currentUser()
    {
        return $this->hasOne(FixedAssetBatchItemUser::class)->where('is_taken', 0)->orderBy('from', 'desc');
    }

    public function depreciations()
    {
        return $this->hasMany(FixedAssetBatchItemDepreciation::class, 'fixed_asset_batch_item_id', 'id');
    }

    public function physicalStatuses()
    {
        return $this->hasMany(FixedAssetItemPhysicalStatus::class);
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
