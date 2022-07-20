<?php

namespace App\Models\Merch;

use Illuminate\Database\Eloquent\Model;

class SupplierPaymentTerm extends Model
{
	protected $table = 'mr_supplier_payments';
	protected $primaryKey = 'id';
    protected $fillable = ['mr_supplier_id', 'payment_term_id', 'payment_percent', 'day_duration', 'type', 'created_by', 'updated_by'];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
