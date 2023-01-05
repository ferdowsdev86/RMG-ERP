<?php

namespace App\Models\MKT;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use App\Models\MKT\StyleInfoSampleFeature;
class StyleInfoSample extends Model
{
    protected $table = 'style_info_samples';
    protected $primaryKey = 'id';
    protected $guarded = [];

    protected $fillable = [
        'category',
        'style_number',
        'original_style_name',
        'end_customer',
        'description',
        'fabric_description',
        'fabric_price',
        'mill',
        'fabric_coo',
        'sam',
        'cm',
        'min_value',
        'fob',
        'image',
        'market_place',
        'sl',
        'status',
        'flx'
    ];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function styleInfoSampleFeatures()
    {
        return $this->hasMany(StyleInfoSampleFeature::class,'style_info_sample_id','id');
    }


    public function getImageAttribute($image)
    {
        if ($image && Storage::disk('public')->exists($image)) return asset('storage') . '/' . $image;
        else return asset('images/no-photo.jpg');
    }
}
