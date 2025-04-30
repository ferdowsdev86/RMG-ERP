<?php

namespace App\Models\MconTrading;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
	protected $table = '';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
