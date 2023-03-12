<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Flutter extends Model
{
	protected $table = "flutter";
	public $fillable = [
		'name',
        'phone',
        'email',
	];
}
