<?php

namespace App\Models\ProductionTracking\Sewing;

use App\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DailyLineAchivementHistory extends Model
{
	protected $table = 'pt_daily_line_achieve_history';
	protected $primaryKey = 'id';
    protected $fillable = [
        "pt_daily_line_target_id",
        "achievement_qty",
        "created_time",
        "created_by",
    ];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function dailyLineTarget(): BelongsTo
    {
        return $this->belongsTo(DailyLineTarget::class, 'pt_daily_line_target_id', 'id');
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }
}
