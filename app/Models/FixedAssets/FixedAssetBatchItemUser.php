<?php

namespace App\Models\FixedAssets;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FixedAssetBatchItemUser extends Model
{
    use SoftDeletes;
	protected $table = 'pms.fixed_asset_batch_item_users';
	protected $primaryKey = 'id';
    protected $guarded = [];
    protected $fillable = [
        'fixed_asset_batch_item_id',
        'fixed_asset_location_id',
        'user_id',
        'from',
        'to',
        'giving_remarks',
        'is_received',
        'receiving_remarks',
        'is_taken',
        'taken_remarks',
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

    public function user()
    {
        return $this->belongsTo(\App\User::class);
    }

    public function fixedAssetLocation()
    {
        return $this->belongsTo(FixedAssetLocation::class);
    }

    public function movements()
    {
        return $this->hasMany(FixedAssetItemMovement::class, 'fixed_asset_batch_item_user_id', 'id');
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
