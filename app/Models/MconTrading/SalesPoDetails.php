<?php

namespace App\Models\MconTrading;

use Illuminate\Database\Eloquent\Model;

class SalesPoDetails extends Model
{
	protected $table = 'mcontrading.sales_po_details';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $fillable = [
        'po_id','date','product_id','category_id','uom_id','unit_price','po_qty','dispatch_qty','status','unit_cost_price','avg_unit_price','avg_unit_cost_price','vat_amount','discount_amount','created_by','updated_by'
    ];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
