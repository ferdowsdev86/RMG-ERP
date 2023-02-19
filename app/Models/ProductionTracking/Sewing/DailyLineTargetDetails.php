<?php

namespace App\Models\ProductionTracking\Sewing;

use App\Models\Merch\MaterialColor;
use App\Models\Merch\OrderEntry;
use App\Models\Merch\PurchaseOrder;
use App\Models\Merch\Style;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DailyLineTargetDetails extends Model
{
    protected $table = 'pt_sewing_daily_line_target_details';
    protected $primaryKey = 'id';
    protected $fillable = [
        'pt_daily_line_target_id',
        'stl_id',
        'order_id',
        'po_id',
        'clr_id',
        'achieve_qty',
        'po_qty',
    ];

    protected $dates = [
        'created_at', 'updated_at'
    ];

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
}
