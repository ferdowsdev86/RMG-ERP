<?php

namespace App\Models\Store\Setup;

use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
	protected $table = '';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
