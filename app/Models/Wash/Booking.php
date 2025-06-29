<?php

namespace App\Models\Wash;

use Illuminate\Database\Eloquent\Model;
use App\Models\Merch\StoneType;
use App\Models\UOM;
use DB;

class Booking extends Model{
    protected $table= 'wash.booking';
    public $timestamps= true;

    public function item(){
        return $this->belongsTo(StoneType::class,'stone_type_id','id');
    }

    public function uom(){
        return $this->belongsTo(UOM::class,'uom_id','id');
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
