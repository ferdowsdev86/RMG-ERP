<?php

namespace App\Models\FixedAssets;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FixedAssetItemMovement extends Model
{
    use SoftDeletes;
	protected $table = 'pms.fixed_asset_item_movements';
	protected $primaryKey = 'id';
    protected $guarded = [];
    protected $fillable = [
        'fixed_asset_batch_item_user_id',
        'fixed_asset_location_id',
        'user_id',
        'expected_date',
        'remarks',
        'status',
        'approved_by',
        'approval_remarks',
        'moved_by',
        'movement_remarks',
        'created_by',
        'updated_by',
    ];
    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function fixedAssetLocation()
    {
        return $this->belongsTo(FixedAssetLocation::class);
    }

    public function batchItemUser()
    {
        return $this->hasOne(FixedAssetBatchItemUser::class, 'id', 'fixed_asset_batch_item_user_id');
    }

    public function user()
    {
        return $this->hasOne(\App\User::class, 'id', 'user_id');
    }

    public function approver()
    {
        return $this->hasOne(\App\User::class, 'id', 'approved_by');
    }

    public function mover()
    {
        return $this->hasOne(\App\User::class, 'id', 'moved_by');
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
