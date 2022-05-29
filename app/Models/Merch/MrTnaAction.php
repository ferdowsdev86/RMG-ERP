<?php

namespace App\Models\Merch;

use Illuminate\Database\Eloquent\Model;

class MrTnaAction extends Model
{
	protected $table = 'mr_tna_action';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    
}
