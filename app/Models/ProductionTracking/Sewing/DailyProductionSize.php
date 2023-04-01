<?php

namespace App\Models\ProductionTracking\Sewing;

use Illuminate\Database\Eloquent\Model;

class DailyProductionSize extends Model
{
	protected $table = 'daily_production_size';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
