<?php

namespace App\Models\Commercial;

use Illuminate\Database\Eloquent\Model;

class UdAmendFoc extends Model
{
	protected $table = 'mbmcomm.ud_amend_foc';
	protected $primaryKey = 'id';
    protected $fillable = [
        'ud_master_id','ud_amend_id','sales_contract_id','import_foc_id',
        'import_foc_booking_id','order_id','mr_cat_item_id','mr_cat_item_mcat_id',
        'uom_name','garments_qty','consumption', 'imp_qty','booking_unit_price', 'imp_value'
    ];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
