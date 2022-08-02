<?php

namespace App\Models\Commercial\Setup;

use Illuminate\Database\Eloquent\Model;

class Vessel extends Model
{
	protected $table = 'mbmcomm.setup_vessel_name';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
