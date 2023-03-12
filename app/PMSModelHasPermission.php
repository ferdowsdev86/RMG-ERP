<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class PMSModelHasPermission extends Model
{
    protected $table = "model_has_permissions";
    public $fillable = [
        'permission_id',
        'model_type',
        'model_id'
    ];
    public $timestamps = false;
}
