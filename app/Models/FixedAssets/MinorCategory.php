<?php

namespace App\Models\FixedAssets;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\PmsModels\Product;
class MinorCategory extends Model
{
    use SoftDeletes;
	protected $table = 'pms.asset_minor_category';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $fillable = [
        'name',
        'created_by',
        'updated_by',
    ];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function major()
    {
        return $this->belongsTo(MajorCategory::class, 'major_category_id', 'id');
    }

    public function items()
    {
        return $this->hasMany(Product::class, 'asset_category_code', 'id');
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
