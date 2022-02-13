<?php

namespace App\Models\Hr;

use Illuminate\Database\Eloquent\Model;

class EarnLeavePayment extends Model
{
	protected $table = 'hr_el_payment';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
