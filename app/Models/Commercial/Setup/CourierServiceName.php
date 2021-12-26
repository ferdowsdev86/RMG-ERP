<?php

namespace App\Models\Commercial\Setup;

use Illuminate\Database\Eloquent\Model;

class CourierServiceName extends Model
{
	protected $table = 'mbmcomm.setup_courier_service_name';
	protected $primaryKey = 'id';
    protected $fillable = ['courier_service_name','short_name'];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
