<?php

namespace App\Models\Commercial;

use Illuminate\Database\Eloquent\Model;
use App\Models\PmsModels\SupplierLedgers;

class MrBuyer extends Model
{
    protected $table = "mr_buyer";

    public function supplierLedgers()
    {
        return $this->hasMany(SupplierLedgers::class, 'supplier_id', 'b_id')->where('supplier_type', 9);
    }
}
