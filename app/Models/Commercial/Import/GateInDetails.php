<?php

namespace App\Models\Commercial\Import;

use Illuminate\Database\Eloquent\Model;

class GateInDetails extends Model
{
	protected $table = 'mbmcomm.gate_in_details';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
