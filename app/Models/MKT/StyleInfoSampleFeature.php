<?php

namespace App\Models\MKT;

use Illuminate\Database\Eloquent\Model;

class StyleInfoSampleFeature extends Model
{
    protected $table = 'style_info_sample_features';
    protected $primaryKey = 'id';

    protected $dates = [
        'created_at', 'updated_at'
    ];

    protected $fillable = [  'style_info_sample_id', 'features'];

    public function styleInfoSample()
    {
        return $this->belongsToMany(StyleInfoSample::class);
    }
}
