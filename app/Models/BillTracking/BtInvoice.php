<?php

namespace App\Models\BillTracking;

use Illuminate\Database\Eloquent\Model;

class BtInvoice extends Model
{
	protected $table = 'mbm_bt.bt_invoice';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
