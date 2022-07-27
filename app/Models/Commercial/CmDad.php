<?php

namespace App\Models\Commercial;

use Illuminate\Database\Eloquent\Model;

class CmDad extends Model
{
	protected $table = 'mbmcomm.cm_dad';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
