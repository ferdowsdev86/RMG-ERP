<?php

namespace App\Models\ProductionTracking;

use Illuminate\Database\Eloquent\Model;

class LineLoadingHourTarget extends Model
{
	protected $table = 'line_loading_hour_target';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
