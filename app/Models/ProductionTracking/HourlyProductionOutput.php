<?php

namespace App\Models\ProductionTracking;

use App\Models\ProductionTracking\Sewing\DailyProduction;
use Awobaz\Compoships\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Model;

class HourlyProductionOutput extends Model
{
	protected $table = 'hourly_production_outputs';
	protected $primaryKey = 'id';
    protected $fillable = [
        "daily_production_id",
        "production_date",
        "hr_line_id",
        "nth_hour",
        "prod_qty"
    ];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    protected static function boot() {
        parent::boot();
        static::creating(function ($model) {
            // $qty = $model->qtySum($model->daily_production_id) + $model->prod_qty;
            // dd($qty);
            // if ($this->line_target_qty() < $qty) {
            //     throw new \Exception("Total hourly production output can not be greater than $this->line_target_qty");
            // }
            $model->created_by = auth()->user()->id;
            $model->updated_by = NULL;
        });
        
        static::updating(function ($model) {
            $model->updated_by = auth()->user()->id;
        });
    }

    /****************************
     * ***** RELATIONSHIP *******
     ***************************/
    public function daily_production(): BelongsTo
    {
        return $this->belongsTo(DailyProduction::class, 'id', 'daily_production_id');
    }

    /****************************
     * ******* FUNCTIONS ********
     ***************************/
    public function line_target_hour(): int
    {
        return intval($this->daily_production()->dailyLineTarget()->hour);
    }

    public function line_target_qty(): int
    {
        return intval($this->daily_production()->dailyLineTarget()->target_qty);
    }

    public function qtySum($daily_production_id): int
    {
        return HourlyProductionOutput::sum('prod_qty')
            ->where('daily_production_id', $daily_production_id);
    }
}
