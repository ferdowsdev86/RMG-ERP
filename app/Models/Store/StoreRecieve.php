<?php

namespace App\Models\Store;

use Illuminate\Database\Eloquent\Model;

class StoreRecieve extends Model
{
	protected $table = '';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
