<?php

namespace App\Models\Commercial;

use App\Models\Commercial\Setup\SetupShippingMode;
use Illuminate\Database\Eloquent\Model;

class ImportCfCharge extends Model
{
	protected $table = 'mbmcomm.import_cf_charges';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    protected $casts = [
        'json_data' => 'array'
    ];

    public function setJsonDataAttribute($value)
    {
        $this->attributes['json_data'] = json_encode($value);
    }

    public function bill_type()
    {
        return $this->belongsTo(ImportBillCategoryType::class,'ibct_id','id');
    }
    public function shipping_mode()
    {
        return $this->belongsTo(SetupShippingMode::class,'sm_id','id');
    }
    // public static $costs = [
    //     ['name'=>'C&F COMMISSION','import_bill_category_type_id' => 61,'amount'=>0,'coa_code'=>'102010104'],
    //     ['name'=>'CUSTOM DUTIES','import_bill_category_type_id' => 34,'amount'=>0,'coa_code'=>'102010105'],
    //     ['name'=>'PORT CHARGE','import_bill_category_type_id' => 33,'amount'=>0,'coa_code'=>'102010106'],
    //     ['name'=>'DEMMURRAGE CHARGE','import_bill_category_type_id' => 35,'amount'=>0,'coa_code'=>'102010107'],
    //     ['name'=>'MICELLANEOUS COST','import_bill_category_type_id' => 63,'amount'=>0,'coa_code'=>'102010108'],
    //     ['name'=>'FREIGHT CHARGE','import_bill_category_type_id' => 60,'amount'=>0,'coa_code'=>'102010109'],
    //     ['name'=>'TERMINAL HANDLING CHARGE','import_bill_category_type_id' => 36,'amount'=>0,'coa_code'=>'102010110'],
    //     ['name'=>'TRANSPORT','import_bill_category_type_id' => 64,'amount'=>0,'coa_code'=>'102010111'],
    // ];
}
