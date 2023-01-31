<?php

namespace App\Models\Commercial;

use Illuminate\Database\Eloquent\Model;
use App\Models\Commercial\ImportBillCategoryType;

class ImportBillCategory extends Model
{
	protected $table = 'mbmcomm.import_bill_categories';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function types()
    {
        return $this->hasMany(ImportBillCategoryType::class,'imp_bill_cat_id','id')->where('status','1')->orderBy('id','asc');
    }
}
