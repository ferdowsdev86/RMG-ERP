<?php

namespace App\Models\Compliance;

use Illuminate\Database\Eloquent\Model;
use App\Models\Compliance\ComplianceCategoryModel;
use Illuminate\Database\Eloquent\SoftDeletes;
use DB;

class ComplianceSubCategoryModel extends Model
{
    use SoftDeletes;
	protected $table = 'compliance_sub_category_models';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public static function checkUniqueSubCategory($value)
    {
    	return DB::table('compliance_sub_category_models')
        ->where('category_id',$value['category'])
    	->where('sub_category_name', $value['name'])
    	->exists();
        // dd($value);
    }


    public function category()
    {
        return $this->belongsTo(ComplianceCategoryModel::class,'category_id','id');
    }

    public function item()
    {
        return $this->hasMany(ComplianceItemModel::class, 'sub_category_id', 'id');
    }
}
