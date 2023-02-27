<?php

namespace App\Models\Commercial\Setup;

use Illuminate\Database\Eloquent\Model;

class ExportForwarder extends Model
{
	protected $table = 'mbmcomm.export_forwarder';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
