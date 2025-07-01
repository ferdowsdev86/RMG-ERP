<?php

namespace App\Models\Wash;

use Illuminate\Database\Eloquent\Model;
use App\Models\Merch\StoneType;
use App\Models\Merch\OrderEntry;
use App\Models\Merch\McatItem;
use DB;

class BookingDetails extends Model{
    protected $table= 'wash.booking_details';
    public $timestamps= true;

    public function item(){
        return $this->belongsTo(McatItem::class,'stone_type_id','id');
    }

    public function order(){
        return $this->belongsTo(OrderEntry::class,'order_id','order_id');
    }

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
}
