<?php

namespace App\Models\Merch;

use Illuminate\Database\Eloquent\Model;

class MrSupplierShade extends Model
{
	protected $table = 'mr_supplier_shades';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
