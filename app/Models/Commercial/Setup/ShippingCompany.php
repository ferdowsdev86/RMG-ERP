<?php

namespace App\Models\Commercial\Setup;

use Illuminate\Database\Eloquent\Model;

class ShippingCompany extends Model
{
	protected $table = 'mbmcomm.setup_shipping_company_name';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
