<?php

namespace App\Models\PmsModels;

use Illuminate\Database\Eloquent\Model;
use App\Models\Merch\Supplier;
class SupplierPaymentTerm extends Model
{
	protected $table = 'pms.supplier_payment_terms';
	protected $primaryKey = 'id';
    protected $guarded = [];
    protected $fillable=[
        'parent_id',
        'supplier_id',
        'payment_term_id',
        'payment_percent',
        'day_duration',
        'type',
        'service_payment',
        'remarks',
    ];

    CONST ADVANCE = 'paid';
    CONST DUE = 'due';

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function relPaymentTerm()
    {
        return $this->belongsTo(PaymentTerm::class,'payment_term_id', 'id');
    }

    public function relSupplier()
    {
        return $this->belongsTo(Supplier::class, 'supplier_id', 'sup_id');
        return $this->belongsTo(Suppliers::class,'supplier_id ', 'id');
    }
}
