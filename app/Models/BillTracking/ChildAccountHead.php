<?php

namespace App\Models\BillTracking;

use Illuminate\Database\Eloquent\Model;

class ChildAccountHead extends Model
{
    protected $connection = 'oracle';
	protected $table = 'child_acc_head';
	//protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
