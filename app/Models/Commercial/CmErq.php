<?php

namespace App\Models\Commercial;

use Illuminate\Database\Eloquent\Model;

class CmErq extends Model
{
	protected $table = 'mbmcomm.cm_erq';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
