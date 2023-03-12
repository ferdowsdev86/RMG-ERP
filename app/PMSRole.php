<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class PMSRole extends Model
{
	protected $table = "roles";
	public $fillable = [
		'name',
        'word_restrictions',
        'guard_name',
	];
}
