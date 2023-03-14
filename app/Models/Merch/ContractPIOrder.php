<?php

namespace App\Models\Merch;

use Illuminate\Database\Eloquent\Model;

class ContractPIOrder extends Model
{
	protected $table = 'contract_pi_orders';
	protected $primaryKey = 'id';
    protected $fillable = [
        'contract_pi_id','order_id','stl_id','order_code','order_qty','order_fob','contract_fob','contract_value','destination'
    ];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
