<?php

namespace App\Models\ProductionTracking;

use App\Models\Hr\Line;
use App\Models\ProductionTracking\Sewing\DailyProduction;
use Awobaz\Compoships\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Model;

class ProductionOutputAction extends Model
{
	protected $table = 'production_output_actions';
	protected $primaryKey = 'id';
    protected $fillable = [
        "production_date",
        "daily_production_id",
        "hr_line_id",
        "action",
        "po_id",
        "group_key",
        "opr_id",
        "status",
        // "created_by"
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
            throw new \Exception('Can\'t perform update operation due to logical condition.');
        });
        
        static::deleting(function ($model) {
            throw new \Exception('Can\'t perform delete operation due to logical condition.');
        });
    }

    /****************************
     * ***** RELATIONSHIP *******
     ***************************/
    public function daily_production(): BelongsTo
    {
        return $this->belongsTo(DailyProduction::class, 'id', 'daily_production_id');
    }

    public function line(): BelongsTo
    {
        return $this->belongsTo(Line::class, 'hr_line_id', 'hr_line_id');
    }
}
