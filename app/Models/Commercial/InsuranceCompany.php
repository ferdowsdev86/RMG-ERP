<?php

namespace App\Models\Commercial;

use Illuminate\Database\Eloquent\Model;
use App\Models\PmsModels\SupplierLedgers;

class InsuranceCompany extends Model
{
	protected $table = "mbmcomm.setup_insurance_company_name";
    protected $primaryKey = 'id';
    protected $guarded = [];
    public $timestamps = false;

    public function supplierLedgers()
    {
        return $this->hasMany(SupplierLedgers::class, 'supplier_id', 'id')->where('supplier_type', 6);
    }
}
