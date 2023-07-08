<?php

namespace App\Models\Inventory;

use App\Models\Commercial\CmPiMaster;
use Illuminate\Database\Eloquent\Model;
use App\Models\PmsModels\SupplierLedgers;

class MrSupplier extends Model
{
    protected $table = 'mr_supplier';
    protected $primaryKey = 'sup_id';

    public function CmPiMaster()
    {
        return $this->hasMany(CmPiMaster::class);
    }
    public function supplierLedgers()
    {
        return $this->hasMany(SupplierLedgers::class, 'supplier_id', 'sup_id')->where('supplier_type', 1);
    }
}
