<?php

namespace App\Packages\ActivityLog;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class RollActivityLog extends Model 
{
    protected $table = 'mbm_store_inventory.roll_activity_logs';

    public $timestamps = false;

    protected $primaryKey = 'id';

    protected $guarded = [];
    protected $dates = [
        'acted_at'
    ];

    protected $casts = [
        'records' => 'array', // Automatically cast JSON to array
    ];
}