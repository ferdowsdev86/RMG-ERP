<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Complain extends Model
{
	protected $table = 'complains';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
