<?php

namespace App\Models\BillTracking;

use Illuminate\Database\Eloquent\Model;

class BillReceiveFile extends Model
{
	protected $table = 'mbm_bt.bill_receive_file';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
