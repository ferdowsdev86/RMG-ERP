<?php

namespace App\Models\Commercial\Setup;

use Illuminate\Database\Eloquent\Model;
use App\Models\PmsModels\SupplierLedgers;

class ShippingCompany extends Model
{
	protected $table = 'mbmcomm.setup_shipping_company_name';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function supplierLedgers()
    {
        return $this->hasMany(SupplierLedgers::class, 'supplier_id', 'id')->where('supplier_type', 4);
    }
}
