<?php

namespace App\Models\Commercial\Setup;

use Illuminate\Database\Eloquent\Model;

class ExportHubName extends Model
{
	protected $table = '';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
