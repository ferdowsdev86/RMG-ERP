<?php

namespace App\Models\Merch;

use Illuminate\Database\Eloquent\Model;
use App\Models\PmsModels\SupplierPayment;
use App\Models\PmsModels\SupplierLedgers;

class SubContractSupplier extends Model
{
	protected $table = 'sub_contract_supplier';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function relPayments()
    {
        return $this->hasMany(SupplierPayment::class, 'supplier_id','id');
    }

    public function supplierLedgers()
    {
        return $this->hasMany(SupplierLedgers::class, 'supplier_id', 'id')->where('supplier_type', 10);
    }
    public $nameColumn = 'sup_name';
    public function setColumnNames($nameColumn='sup_name')
    {
        $this->nameColumn = $nameColumn;
    }
}
