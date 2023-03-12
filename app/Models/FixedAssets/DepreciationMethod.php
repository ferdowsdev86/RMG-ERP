<?php

namespace App\Models\FixedAssets;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class DepreciationMethod extends Model
{
    use SoftDeletes;
	protected $table = 'pms.depreciation_methods';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $fillable = [
        'code',
        'name',
        'desc',
        'base_rate',
        'depreciation_rate',
        'is_yearly',
        'is_onetime',
        'status',
        'created_by',
        'updated_by',
    ];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function products()
    {
        return $this->hasMany(\App\Models\PmsModels\Product::class, 'depreciation_method_id', 'id');
    }

    public function batches()
    {
        return $this->hasMany(\App\Models\FixedAssets\FixedAssetBatch::class, 'depreciation_method_id', 'id');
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
