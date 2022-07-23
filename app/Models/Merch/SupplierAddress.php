<?php

namespace App\Models\Merch;

use Illuminate\Database\Eloquent\Model;

class SupplierAddress extends Model
{
	protected $table = 'mr_supplier_address';
	protected $primaryKey = 'id';
    protected $fillable = ['mr_supplier_id','type','road','village','city','zip','country_id','address','created_by','updated_by'];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
