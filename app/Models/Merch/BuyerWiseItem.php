<?php

namespace App\Models\Merch;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Traits\LogsActivity;
use App\Models\Merch\Buyer;
use App\Models\Merch\McatItem;

class BuyerWiseItem extends Model
{
    use SoftDeletes,LogsActivity;
	protected $table = 'mr_buyer_items';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at','deleted_at'
    ];

    protected static $logAttributes = ['buyer_id','item_id','gross_status','qty_seg'];
    protected static $logName = 'mr_buyer_items';
    protected static $logOnlyDirty = true;

    protected static function boot() {
        parent::boot();
        static::creating(function ($model) {
            $model->created_by = auth()->user()->id;
            $model->updated_by = NULL;
        });
        static::updating(function ($model) {
            $model->updated_by = auth()->user()->id;
        });
    }

    public function buyer()
    {
        return $this->belongsTo(Buyer::class,'buyer_id','b_id');
    }

    public function item()
    {
        return $this->belongsTo(McatItem::class,'item_id','id');
    }
}
