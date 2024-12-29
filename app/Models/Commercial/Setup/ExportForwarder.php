<?php

namespace App\Models\Commercial\Setup;

use Illuminate\Database\Eloquent\Model;
use App\Models\PmsModels\SupplierLedgers;

class ExportForwarder extends Model
{
	protected $table = 'mbmcomm.export_forwarder';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function supplierLedgers()
    {
        return $this->hasMany(SupplierLedgers::class, 'supplier_id', 'id')->where('supplier_type', 5);
    }

    public $nameColumn = 'name';
    public function setColumnNames($nameColumn='name')
    {
        $this->nameColumn = $nameColumn;
    }
}
