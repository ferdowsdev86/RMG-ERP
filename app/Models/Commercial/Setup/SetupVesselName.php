<?php

namespace App\Models\Commercial\Setup;

use Illuminate\Database\Eloquent\Model;

class SetupVesselName extends Model
{
	protected $table = 'mbmcomm.setup_vessel_name';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
