<?php

namespace App\Models\Commercial\Import;

use Illuminate\Database\Eloquent\Model;

class StInspectionFabricDraft extends Model
{
	protected $table = 'mbmcomm.st_inspection_fabric_draft';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
