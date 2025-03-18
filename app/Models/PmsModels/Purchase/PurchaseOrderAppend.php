<?php

namespace App\Models\PmsModels\Purchase;
use Illuminate\Database\Eloquent\Model;

class PurchaseOrderAppend extends Model{
    protected $table = 'pms.purchase_order_service_appends';
    protected $fillable = [
        'po_id',
        'append_no',
        'bill_status',
        'amount',
        'vat_percentage',
        'vat',
        'total_amount',
        'remarks'
    ];
}