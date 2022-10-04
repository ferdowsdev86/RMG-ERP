<?php

namespace App\Models\Commercial;

use Illuminate\Database\Eloquent\Model;

class CmIncentivePort extends Model
{
	protected $table = 'mbmcomm.cm_incentive_ports';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
