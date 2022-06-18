<?php

namespace App\Models\Merch;

use Illuminate\Database\Eloquent\Model;

class ProductionInfo extends Model
{
	protected $table = 'production_infos';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
