<?php

namespace App\Models\Commercial\Import;

use Illuminate\Database\Eloquent\Model;

class StAccessoriesDetails extends Model
{
	protected $table = 'mbmcomm.st_accessories_details';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
