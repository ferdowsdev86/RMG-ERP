<?php

namespace App\Models\Compliance;

use Illuminate\Database\Eloquent\Model;
use App\Models\Compliance\ComplianceCategoryModel;
use Illuminate\Database\Eloquent\SoftDeletes;
use DB;

class ComplianceMasterModel extends Model
{
	protected $table = 'compliance_master_models';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public static function checkUniqueMaster($value)
    {
    	return DB::table('compliance_sub_category_models')
    	->where('sub_category_name', $value['name'])
    	->exists();
    }


    public function itemMaster()
    {
        return $this->belongsTo(ComplianceCategoryModel::class, 'category_id', 'id');
    }

    public function item()
    {
        return $this->belongsTo(ComplianceItemModel::class, 'item_id', 'id');
    }

    
}
