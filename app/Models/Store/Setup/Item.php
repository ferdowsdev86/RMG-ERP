<?php

namespace App\Models\Store\Setup;

use Illuminate\Database\Eloquent\Model;
use DB;
class Item extends Model
{
	protected $table = 'mbm_store.setup_items';
	protected $primaryKey = 'id';
    protected $fillable = ['category_id','item_name','status'];

    protected $dates = [
        'created_at', 'updated_at'
    ];
    public static function checkUniqueItem($value)
    {
    	return DB::table('mbm_store.setup_items')
    	->where('sub_category_id', $value['sub_category'])
    	->where('item_name', $value['name'])
    	->exists();
    }
}
