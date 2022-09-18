<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CountryDeCode extends Model
{
	protected $table = 'country_de_code';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
