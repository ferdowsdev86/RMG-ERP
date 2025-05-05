<?php

namespace App\Models\MconTrading;

use Illuminate\Database\Eloquent\Model;

class Warehouse extends Model
{
	protected $table = 'mcontrading.warehouses';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $fillable = [
        'name', 'code', 'phone', 'email', 'location', 'address'
    ];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
