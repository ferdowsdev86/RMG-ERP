<?php

namespace App\Models\BillTracking;

use Illuminate\Database\Eloquent\Model;

class BtCommercialInvoice extends Model
{
	protected $table = 'mbm_bt.bt_commercial_invoice';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    protected $with = ['source'];

    public function source()
    {
        return $this->morphTo();
    }
}
