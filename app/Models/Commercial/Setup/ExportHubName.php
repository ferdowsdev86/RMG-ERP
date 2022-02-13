<?php

namespace App\Models\Commercial\Setup;

use Illuminate\Database\Eloquent\Model;

class ExportHubName extends Model
{
	protected $table = 'mbmcomm.setup_export_hub_name';
	protected $primaryKey = 'id';
    protected $fillable = ['hub_name'];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
