<?php

namespace App\Models\Merch;

use Illuminate\Database\Eloquent\Model;

class ColorAttribute extends Model
{
	protected $table = 'color_attriburtes';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
