<?php

namespace App\Models\PmsModels;
use Illuminate\Database\Eloquent\Model;

class ReceivableLocalSupplier extends Model
{
    protected $table = 'receivable_local_suppliers';
    protected $fillable = [
        'code',
        'name',
        'mobile',
        'address',
        'type'
    ];

    public function supplierLedgers(){
        return $this->hasMany(SupplierLedgers::class, 'supplier_id', 'id')->where('supplier_type', 2);
    }
}
