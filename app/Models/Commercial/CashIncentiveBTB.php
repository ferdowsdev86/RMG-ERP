<?php

namespace App\Models\Commercial;

use Illuminate\Database\Eloquent\Model;

class CashIncentiveBTB extends Model
{
	protected $table = 'mbmcomm.cm_cash_incentive_btb';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
