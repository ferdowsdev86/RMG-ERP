<?php

namespace App\Models\BillTracking;

use Illuminate\Database\Eloquent\Model;

class BillReceiveHistory extends Model
{
	protected $table = 'mbm_bt.bill_receive_history';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
