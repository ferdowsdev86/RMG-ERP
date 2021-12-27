<?php

namespace App\Models\Commercial\Setup;

use Illuminate\Database\Eloquent\Model;

class CashIncentiveCountry extends Model
{
	protected $table = 'mbmcomm.setup_cash_incentive_country';
	protected $primaryKey = 'id';
    protected $fillable = ['country_id','insentive_percentage'];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
