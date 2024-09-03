<?php

namespace App\Models\Commercial\Setup;

use Illuminate\Database\Eloquent\Model;

class CourierCharge extends Model
{
	protected $table = 'mbmcomm.courier_charges';
	protected $primaryKey = 'id';
    protected $fillable = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
