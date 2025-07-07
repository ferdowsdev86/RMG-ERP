<?php

namespace App\Models\ProductionTracking\Sewing;

use App\Models\Hr\Unit;
use App\Models\Merch\Style;
use App\Models\Merch\Operation;
use App\Models\Merch\OrderEntry;
use Illuminate\Support\Facades\DB;
use App\Models\Merch\MaterialColor;
use App\Models\Merch\PurchaseOrder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\ProductionTracking\HourlyProductionOutput;

class DailyProduction extends Model
{
    protected $table = 'daily_productions';
    protected $primaryKey = 'id';

    protected $fillable = [
        'pt_daily_line_target_id',
        'hr_unit_id',
        'stl_id',
        'order_id',
        'po_id',
        'clr_id',
        'clr_qty',
        'prod_qty',
        'defect_qty',
        'reject_qty',
        'mr_operation_type_id',
        'status',
        'po_status',
        'washing_status',
        'prod_date',
        'prod_unit_id',
        'total_plan_target',
        'e_stl_no',
        'e_order_code',
        'e_po_no',
        'e_clr_name',
        'created_by',
        'updated_by',
        'hr_line_id',
        'os_order_id'
    ];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    const STATUS_IN = 'In';
    const STATUS_OUT = 'Out';

    protected static function boot() {
        parent::boot();
        //commented for temporarily zero output
        // static::retrieved(function ($model) {
        //     $firstHourlyEntryDate = DB::table("hourly_production_outputs")->min('production_date');
        //     if ($model->prod_date >= $firstHourlyEntryDate && ($model->mr_operation_type_id == 2 || $model->mr_operation_type_id == 3)) {
        //         $total_out = $model->outputs()->sum('prod_qty');
        //         $model->prod_qty = $total_out;
        //         $model->save();
        //     }
        // });
    }

    public function getStlIdAttribute($value)
    {
        return (int)($value);
    }
    public function getOrderIdAttribute($value)
    {
        return (int)($value);
    }
    public function getPoIdAttribute($value)
    {
        return (int)($value);
    }
    public function getClrIdAttribute($value)
    {
        return (int)($value);
    }

    public function dailyLineTarget(): BelongsTo
    {
        return $this->belongsTo(DailyLineTarget::class, 'pt_daily_line_target_id', 'id');
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class, 'prod_unit_id', 'hr_unit_id');
    }

    public function style(): BelongsTo
    {
        return $this->belongsTo(Style::class, 'stl_id', 'stl_id');
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(OrderEntry::class, 'order_id', 'order_id');
    }

    public function purchaseOrder(): BelongsTo
    {
        return $this->belongsTo(PurchaseOrder::class, 'po_id', 'po_id');
    }

    public function materialColor(): BelongsTo
    {
        return $this->belongsTo(MaterialColor::class, 'clr_id', 'clr_id');
    }
    public function operationType(): BelongsTo
    {
        return $this->belongsTo(Operation::class, 'mr_operation_type_id', 'opr_id');
    }

    public function outputs(): HasMany
    {
        return $this->hasMany(HourlyProductionOutput::class, 'daily_production_id', 'id');
    }

    public function sizes(): HasMany
    {
        return $this->hasMany(DailyProductionSize::class, 'production_id', 'id');
    }

    public function get_single_data($id, $selectedField=null)
    {
        $query = DailyProduction::where('id', $id);
        if($selectedField != null){
            $query->select($selectedField);
        }
        return $query->first();
    }

    public function single_update($id, $value)
    {
        return DailyProduction::where('id', $id)->update($value);
    }

    public function multi_store($value)
    {
        return DailyProduction::insertOrIgnore($value);
    }

    public function multi_delete($ids)
    {
        return DailyProduction::whereIn('id', $ids)->delete();
    }
}
