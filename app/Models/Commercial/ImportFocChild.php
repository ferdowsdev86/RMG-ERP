<?php

namespace App\Models\Commercial;

use Illuminate\Database\Eloquent\Model;

class ImportFocChild extends Model
{
	protected $table = 'mbmcomm.import_foc_child';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
