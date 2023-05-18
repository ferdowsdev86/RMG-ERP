<?php

namespace App\Models\Commercial\Import;

use Illuminate\Database\Eloquent\Model;

class GateInDetailsFabricSummary extends Model
{
	protected $table = 'mbmcomm.gate_in_details_fabric_summary';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
