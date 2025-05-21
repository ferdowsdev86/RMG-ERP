<?php

namespace App\Models\MachineInventory;

use Illuminate\Database\Eloquent\Model;

class OperationLibrary extends Model
{
	protected $table = 'mbm_ie.operation_libraries';
	protected $primaryKey = 'id';
    protected $fillable = ['code','name','type','created_by','updated_by'];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
