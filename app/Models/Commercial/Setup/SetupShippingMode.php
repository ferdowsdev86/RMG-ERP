<?php

namespace App\Models\Commercial\Setup;

use Illuminate\Database\Eloquent\Model;

class SetupShippingMode extends Model
{
	protected $table = 'mbmcomm.setup_shipping_mode';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
