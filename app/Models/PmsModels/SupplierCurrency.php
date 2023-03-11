<?php

namespace App\Models\PmsModels;

use Illuminate\Database\Eloquent\Model;

class SupplierCurrency extends Model
{
	protected $table = 'pms.supplier_currencies';
	protected $primaryKey = 'id';
    protected $guarded = [];
    protected $fillable = [
        'supplier_id',
        'currency_id',
    ];
    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function supplier()
    {
        return $this->belongsTo(Suppliers::class);
    }

    public function currency()
    {
        return $this->belongsTo(\App\Models\PmsModels\Accounts\Currency::class);
    }
}
