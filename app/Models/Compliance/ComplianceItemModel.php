<?php

namespace App\Models\Compliance;
use DB;

use App\Models\Compliance\ComplianceItemModel;
use App\Models\Compliance\ComplianceSubCategoryModel;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class ComplianceItemModel extends Model
{

    use SoftDeletes;
	protected $table = 'compliance_item_models';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public static function checkUniqueItem($value)
    {
    	return DB::table('compliance_item_models')
    	->where('sub_category_id', $value['sub_category'])
    	->where('name', $value['name'])
    	->exists();
    }
    public function sub_category()
    {
        return $this->belongsTo(ComplianceSubCategoryModel::class, 'sub_category_id', 'id');
    }
    public static function generateItemCode($length,$defalult_value) {

        $characters = '0123456789';
        $charactersLength = strlen($characters);
        $code = '';

        for ($i = 0; $i < $length; $i++) {
            $code .= $characters[rand(0, $charactersLength - 1)];
        }
        $code = $defalult_value.$code;
        if(DB::table('compliance_item_models')->where('item_code',$code)->exists()){
            self::generateItemCode();
        }else{
            return $code;
        }
    }

    public static function getItemBySearch($value='')
    {
        return ComplianceItemModel::with('sub_category:id,name')
            ->where(function($q) use($value) {
                $q->where("item_name", "LIKE" , "{$value}%");
            })
            ->orWhereHas('sub_category', function ($query) use ($value) {
                $query->where('name', "LIKE" , "{$value}%");
            })
            ->take(20)
            ->get();
    }

    public function item_dependency()
    {
        return $this->belongsToMany(ComplianceItemModel::class,'compliance_item_dependencies','item_id','dependency_id','id','id')
        ->withPivot('id')
        ->withTimestamps(); 
    }
}
