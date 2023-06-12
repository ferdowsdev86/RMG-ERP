<?php

namespace App\Models\Merch;

use Illuminate\Database\Eloquent\Model;

class MrFocItem extends Model
{
	protected $table = 'mr_foc_item';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
