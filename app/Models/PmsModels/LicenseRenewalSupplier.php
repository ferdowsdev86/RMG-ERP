<?php

namespace App\Models\PmsModels;

use Illuminate\Database\Eloquent\Model;
use App\Models\PmsModels\SupplierLedgers;

class LicenseRenewalSupplier extends Model
{
	protected $table = 'license_renewal_suppliers';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function supplierLedgers()
    {
        return $this->hasMany(SupplierLedgers::class, 'supplier_id', 'id')->where('supplier_type', 15);
    }
}