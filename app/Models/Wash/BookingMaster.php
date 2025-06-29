<?php

namespace App\Models\Wash;

use Illuminate\Database\Eloquent\Model;
use DB;

class BookingMaster extends Model{
    protected $table= 'wash.booking_masters';
    public $timestamps= true;

    public function bookings(){
        return $this->hasMany(Booking::class,'bm_id','id');
    }

    public function booking_details(){
        return $this->hasMany(BookingDetails::class,'bm_id','id');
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
