<?php

namespace App\Models\Commercial;

use Illuminate\Database\Eloquent\Model;

class BTBChildInsurance extends Model
{
	protected $table = 'mbmcomm.btb_child_insurance';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

}
