<?php

namespace App\Models\Store\Setup;

use Illuminate\Database\Eloquent\Model;
use App\Models\Store\Setup\SubCategory;
use Illuminate\Database\Eloquent\SoftDeletes;
use DB;
class Item extends Model
{
    use SoftDeletes;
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
    public function sub_category()
    {
        return $this->belongsTo(SubCategory::class, 'sub_category_id', 'id');
    }
    public static function generateItemCode($length,$defalult_value) {

        $characters = '0123456789';
        $charactersLength = strlen($characters);
        $code = '';

        for ($i = 0; $i < $length; $i++) {
            $code .= $characters[rand(0, $charactersLength - 1)];
        }
        $code = $defalult_value.$code;
        if(DB::table('mbm_store.setup_items')->where('item_code',$code)->exists()){
            self::generateItemCode();
        }else{
            return $code;
        }
    }
}
