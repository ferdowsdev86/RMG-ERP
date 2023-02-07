<?php

namespace App\Models\Commercial;

use Illuminate\Database\Eloquent\Model;

class UdAmendPI extends Model
{
	protected $table = 'mbmcomm.ud_amend_pi';
	protected $primaryKey = 'id';
    protected $fillable = [
        'ud_master_id','ud_amend_id','sales_contract_id','btb_master_id','import_master_id',
        'import_pi_id','cm_pi_master_id','cm_pi_details_id','order_id',
        'mr_cat_item_mcat_id','mr_cat_item_id','imp_uom_id','garments_qty',
        'consumption','imp_qty','imp_value','pi_type',
    ];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
