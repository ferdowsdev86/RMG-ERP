<?php

namespace App\Models\Store\Setup;

use Illuminate\Database\Eloquent\Model;
use App\Models\Store\Setup\Category;
use Illuminate\Database\Eloquent\SoftDeletes;
use DB;

class SubCategory extends Model
{
    use SoftDeletes;
	protected $table = 'mbm_store.setup_sub_categories';
	protected $primaryKey = 'id';
    protected $fillable = ['category_id','name','description','status'];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public static function checkUniqueSubCategory($value)
    {
    	return DB::table('mbm_store.setup_sub_categories')
    	->where('name', $value['name'])
    	->exists();
    }


    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id', 'id');
    }
}
