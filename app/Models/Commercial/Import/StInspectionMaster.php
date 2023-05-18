<?php

namespace App\Models\Commercial\Import;

use Illuminate\Database\Eloquent\Model;

class StInspectionMaster extends Model
{
	protected $table = 'mbmcomm.st_inspection_master';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
