<?php

namespace App\Models\StoreInventory;

use Illuminate\Database\Eloquent\Model;

class OnePointFiveInspection extends Model
{
	protected $table = '';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
