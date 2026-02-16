<?php

namespace App\Models\Merch;

use Illuminate\Database\Eloquent\Model;

class SizeAttribute extends Model
{
	protected $table = 'size_attributes';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
