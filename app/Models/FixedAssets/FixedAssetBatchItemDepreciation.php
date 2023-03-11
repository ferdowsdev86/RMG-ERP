<?php

namespace App\Models\FixedAssets;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FixedAssetBatchItemDepreciation extends Model
{
    use SoftDeletes;
	protected $table = 'pms.fixed_asset_batch_item_depreciations';
	protected $primaryKey = 'id';
    protected $guarded = [];
    protected $fillable = [
        'fixed_asset_batch_item_id',
        'date',
        'from',
        'to',
        'amount',
        'remarks',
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
