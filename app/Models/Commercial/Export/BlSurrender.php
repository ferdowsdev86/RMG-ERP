<?php

namespace App\Models\Commercial\Export;

use Illuminate\Database\Eloquent\Model;

class BlSurrender extends Model
{
	protected $table = 'mbmcomm.export_bl_surrender';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
