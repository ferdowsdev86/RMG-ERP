<?php

namespace App\Models\Commercial;

use Illuminate\Database\Eloquent\Model;

class CashIncentiveMaster extends Model
{
	protected $table = 'mbmcomm.cm_cash_incentive_master';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
