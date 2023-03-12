<?php

namespace App\Models\PmsModels;

use Illuminate\Database\Eloquent\Model;

class CategoryAttribute extends Model
{
	protected $table = 'pms.category_attributes';
	protected $primaryKey = 'id';
    protected $guarded = [];
    protected $fillable = [
        'category_id',
        'attribute_id',
        'serial',
        'options',
    ];
    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function attribute()
    {
        return $this->belongsTo(Attribute::class);
    }
}
