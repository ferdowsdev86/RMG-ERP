<?php

namespace App\Models\Store\Setup;

use Illuminate\Database\Eloquent\Model;
use App\Models\Store\Setup\Category;

class SubCategory extends Model
{
	protected $table = 'mbm_store.setup_sub_categories';
	protected $primaryKey = 'id';
    protected $fillable = ['category_id','name','description','status'];

    protected $dates = [
        'created_at', 'updated_at'
    ];
    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id', 'id');
    }
}
