<?php

namespace App\Models\Transport;

use Illuminate\Database\Eloquent\Model;
use App\Models\PmsModels\SupplierLedgers;

class TrSupplier extends Model
{
	protected $table = 'mbm_transport.tr_suppliers';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function supplierLedgers()
    {
        return $this->hasMany(SupplierLedgers::class, 'supplier_id', 'id')->where('supplier_type', 3);
    }
    public $nameColumn = 'name';
    public function setColumnNames($nameColumn='name')
    {
        $this->nameColumn = $nameColumn;
    }
}
