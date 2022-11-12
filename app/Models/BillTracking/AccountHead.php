<?php

namespace App\Models\BillTracking;

use Illuminate\Database\Eloquent\Model;

class AccountHead extends Model
{

    protected $connection = 'oracle';
	protected $table = 'acc_head';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];


}
