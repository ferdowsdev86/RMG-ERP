<?php

namespace App\Models\Commercial\Import;

use Illuminate\Database\Eloquent\Model;

class ImportChild extends Model
{
	protected $table = 'mbmcomm.import_child';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
