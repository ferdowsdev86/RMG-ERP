<?php

namespace App\Models\Wash;

use Illuminate\Database\Eloquent\Model;
use DB;

class BookingDetails extends Model{
    protected $table= 'wash.booking_details';
    public $timestamps= true;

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
