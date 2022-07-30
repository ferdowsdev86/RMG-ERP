<?php

namespace App\Models\Commercial;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;

class GarmentHSCode extends Model
{
	protected $table = 'mbmcomm.garment_hs_code';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    
}
