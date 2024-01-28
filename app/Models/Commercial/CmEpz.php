<?php

namespace App\Models\Commercial;

use Illuminate\Database\Eloquent\Model;

class CmEpz extends Model
{
	protected $table = "mbmcomm.cm_epz";

    protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
