<?php

namespace App\Models\Compliance;

use Illuminate\Database\Eloquent\Model;

class ComplianceCategoryModel extends Model
{
	protected $table = 'compliance_category_models';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];


    public function sub_category(){
        return $this->hasMany(ComplianceSubCategoryModel::class,'category_id','id');
    }
}
