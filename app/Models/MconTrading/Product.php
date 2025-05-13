<?php

namespace App\Models\MconTrading;

use Illuminate\Database\Eloquent\Model;
use App\Models\UOM;

class Product extends Model
{
	protected $table = 'mcontrading.products';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function category(){
        return $this->belongsTo(Category::class, 'category_id', 'id');
    }
    public function productUnit()
    {
        return $this->belongsTo(UOM::class, 'product_unit_id', 'id');
    }
}
