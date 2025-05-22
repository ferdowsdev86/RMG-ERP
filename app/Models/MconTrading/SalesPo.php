<?php

namespace App\Models\MconTrading;

use Illuminate\Database\Eloquent\Model;

class SalesPo extends Model
{
	protected $table = 'mcontrading.sales_po';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $fillable = [
        'po_code','po_date','customer_id','warehouse_id','unit_id','total_amount','vat_amount','discount_amount','net_amount','created_by','updated_by'
    ];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
