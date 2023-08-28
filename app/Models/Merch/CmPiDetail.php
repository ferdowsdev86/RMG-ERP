<?php

namespace App\Models\Merch;

use Illuminate\Database\Eloquent\Model;

class CmPiDetail extends Model
{
	protected $table = 'cm_pi_details';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
