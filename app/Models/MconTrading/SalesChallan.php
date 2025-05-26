<?php

namespace App\Models\MconTrading;

use Illuminate\Database\Eloquent\Model;

class SalesChallan extends Model
{
	protected $table = 'mcontrading.sales_challan';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $fillable = [
        'challan_code','po_id','challan_date','customer_id','warehouse_id','unit_id','total_ch_qty','total_amount','vat_amount','discount_amount','net_amount','created_by','updated_by', 'delivery_address', 'remarks'
    ];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
