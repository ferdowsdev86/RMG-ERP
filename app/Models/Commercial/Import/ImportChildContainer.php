<?php

namespace App\Models\Commercial\Import;

use Illuminate\Database\Eloquent\Model;

class ImportChildContainer extends Model
{
	protected $table = 'mbmcomm.import_child_container';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
