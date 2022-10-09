<?php

namespace App\Models\BillTracking\Setup;

use Illuminate\Database\Eloquent\Model;

class TransportName extends Model
{
	protected $table = 'transport_name';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
