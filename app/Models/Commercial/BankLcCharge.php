<?php

namespace App\Models\Commercial;

use Illuminate\Database\Eloquent\Model;

class BankLcCharge extends Model
{
	protected $table = 'mbmcomm.bank_lc_charge';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
