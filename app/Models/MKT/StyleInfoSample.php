<?php

namespace App\Models\MKT;

use Illuminate\Database\Eloquent\Model;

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
    ];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function styleInfoSampleFeatures()
    {
        return $this->hasMany(StyleInfoSampleFeature::class);
    }


    public function getImageAttribute($image)
    {
        return (String) ($image ? asset('storage') .'/'. $image : asset('images/no-photo.jpg'));
    }
}
