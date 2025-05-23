<?php

namespace App\Models\MconTrading;

use Illuminate\Database\Eloquent\Model;

class SalesChallanDetails extends Model
{
	protected $table = 'mcontrading.sales_challan_details';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $fillable = [
        'challan_id','po_id','po_detail_id','date','product_id','category_id','uom_id','unit_price','ch_qty','unit_cost_price','avg_unit_price','avg_unit_cost_price','vat_amount','discount_amount','created_by','updated_by'
    ];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
