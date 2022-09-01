<?php

namespace App\Models\Merch;

use Illuminate\Database\Eloquent\Model;

class MrStyleColor extends Model
{
	protected $table = 'mr_style_color';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
