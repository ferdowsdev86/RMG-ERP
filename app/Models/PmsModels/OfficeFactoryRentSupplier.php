<?php

namespace App\Models\PmsModels;

use Illuminate\Database\Eloquent\Model;
use App\Models\PmsModels\SupplierLedgers;

class OfficeFactoryRentSupplier extends Model
{
	protected $table = 'office_factory_rent_supplier';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        
    ];

    protected $fillable = [
        
    ];

    public function supplierLedgers()
    {
        return $this->hasMany(SupplierLedgers::class, 'supplier_id', 'id')->where('supplier_type', 13);
    }
    public $nameColumn = 'name';
    public function setColumnNames($nameColumn='name')
    {
        $this->nameColumn = $nameColumn;
    }
}
