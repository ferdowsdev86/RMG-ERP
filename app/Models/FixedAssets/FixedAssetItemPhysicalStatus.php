<?php

namespace App\Models\FixedAssets;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FixedAssetItemPhysicalStatus extends Model
{
    use SoftDeletes;
	protected $table = 'pms.fixed_asset_batch_item_physical_statuses';
	protected $primaryKey = 'id';
    protected $guarded = [];
    protected $fillable = [
        'fixed_asset_batch_item_id',
        'fixed_asset_location_id',
        'user_id',
        'inspector_id',
        'date',
        'time',
        'remarks',
        'ratings',
        'image',
        'created_by',
        'updated_by',
    ];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function batchItem()
    {
        return $this->hasOne(FixedAssetBatchItem::class, 'id', 'fixed_asset_batch_item_id');
    }

    public function fixedAssetLocation()
    {
        return $this->belongsTo(FixedAssetLocation::class);
    }

    public function user()
    {
        return $this->hasOne(\App\User::class, 'id', 'user_id');
    }

    public function inspector()
    {
        return $this->hasOne(\App\User::class, 'id', 'inspector_id');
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
