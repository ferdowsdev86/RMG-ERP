<?php

namespace App\Models\Hr;

use Illuminate\Database\Eloquent\Model;

class Operation extends Model
{
	protected $table = 'hr_operation';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];


    // protected static function boot() {
    //     parent::boot();
    //     static::creating(function ($model) {
    //         $model->created_by = auth()->user()->id;
    //         $model->updated_by = NULL;
    //     });
    //     static::updating(function ($model) {
    //         $model->updated_by = auth()->user()->id;
    //     });
    // }
}
