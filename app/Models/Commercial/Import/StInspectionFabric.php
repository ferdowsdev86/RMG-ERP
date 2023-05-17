<?php

namespace App\Models\Commercial\Import;

use Illuminate\Database\Eloquent\Model;

class StInspectionFabric extends Model
{
	protected $table = 'mbmcomm.st_inspection_fabric';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
