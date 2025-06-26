<?php

namespace App\Models\Wash;

use Illuminate\Database\Eloquent\Model;
use DB;

class Booking extends Model{
    protected $table= 'wash.booking';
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
