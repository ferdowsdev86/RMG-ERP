<?php

namespace App\Models\PmsModels;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Attribute extends Model
{
    use SoftDeletes;
	protected $table = 'pms.attributes';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $fillable = [
        'code',
        'name',
        'description',
        'searchable',
    ];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function options()
    {
        return $this->hasMany(AttributeOption::class);
    }

    public function categories()
    {
        return $this->hasMany(CategoryAttribute::class);
    }

    public function products()
    {
        return $this->hasMany(CategoryAttribute::class);
    }
}
