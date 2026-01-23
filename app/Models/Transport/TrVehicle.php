<?php

namespace App\Models\Transport;

use App\Models\Transport\TrSupplier;
use App\Models\Merch\Supplier;
use Illuminate\Database\Eloquent\Model;
use App\Models\PmsModels\SupplierLedgers;

class TrVehicle extends Model
{
	protected $table = 'mbm_transport.tr_vehicles';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function supplierLedgers()
    {
        return $this->hasMany(SupplierLedgers::class, 'supplier_id', 'id')->where('supplier_type', 7);
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'supplier_id', 'sup_id');
    }
}
