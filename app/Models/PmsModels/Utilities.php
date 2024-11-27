<?php

namespace App\Models\PmsModels;

use Illuminate\Database\Eloquent\Model;
use App\Models\PmsModels\SupplierLedgers;

class Utilities extends Model
{
	protected $table = 'utilities';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        
    ];

    protected $fillable = [
        
    ];

    public function supplierLedgers()
    {
        return $this->hasMany(SupplierLedgers::class, 'supplier_id', 'id')->where('supplier_type', 12);
    }
}
