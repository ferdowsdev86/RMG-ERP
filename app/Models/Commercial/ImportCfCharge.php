<?php

namespace App\Models\Commercial;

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
        'bill_types' => 'array'
    ];

    public function setBillTypesAttribute($value)
    {
        $this->attributes['bill_types'] = json_encode($value);
    }

    public static $costs = [
        ['name'=>'C&F COMMISSION','import_bill_category_type_id' => NULL,'amount'=>0],
        ['name'=>'CUSTOM DUTIES','import_bill_category_type_id' => 34,'amount'=>0],
        ['name'=>'PORT CHARGE','import_bill_category_type_id' => 33,'amount'=>0],
        ['name'=>'DEMMURRAGE CHARGE','import_bill_category_type_id' => 35,'amount'=>0],
        ['name'=>'MICELLANEOUS COST','import_bill_category_type_id' => NULL,'amount'=>0],
        ['name'=>'FREIGHT CHARGE','import_bill_category_type_id' => NULL,'amount'=>0],
        ['name'=>'TERMINAL HANDLING CHARGE','import_bill_category_type_id' => 36,'amount'=>0],
    ];
}
