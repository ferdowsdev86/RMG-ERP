<?php

namespace App\Models\Commercial;

use Illuminate\Database\Eloquent\Model;

class OracleCashIncentiveChild extends Model
{
	protected $table = 'mbmcomm.oracle_cash_incentive_child';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
