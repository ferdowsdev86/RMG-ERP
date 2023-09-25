<?php

namespace App\Models\ProductionTracking\Sewing;

use App\Models\Hr\Floor;
use App\Models\Hr\Line;
use App\Models\Hr\Unit;
use App\Models\Merch\MaterialColor;
use App\Models\Merch\OrderEntry;
use App\Models\Merch\ProductSize;
use App\Models\Merch\PurchaseOrder;
use App\Models\Merch\Style;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DailyLineTarget extends Model
{
	protected $table = 'pt_sewing_daily_line_targets';
	protected $primaryKey = 'id';
    protected $fillable = [
        'hr_unit_id',
        'hr_floor_id',
        'hr_line_id',
        'opr_id',
        'production_date',
        'target_qty',
        'hour',
        'act_hour',
        'act_worker',
        'line_Style_smv',
        'number_worker',
        'plan_target',
        'monthly_target',
        'allocated_qty',
        'temp_target_qty',
        'total_man_hrs',
        'man_hrs',
        'created_by',
        'updated_by'
    ];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function dailyProductions()
    {
        return $this->hasMany(DailyProduction::class, 'pt_daily_line_target_id', 'id');
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class, 'hr_unit_id', 'hr_unit_id');
    }

    public function floor(): BelongsTo
    {
        return $this->belongsTo(Floor::class, 'hr_floor_id', 'hr_floor_id');
    }

    public function line(): BelongsTo
    {
        return $this->belongsTo(Line::class, 'hr_line_id', 'hr_line_id');
    }


}
