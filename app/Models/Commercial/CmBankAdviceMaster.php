<?php

namespace App\Models\Commercial;

use Illuminate\Database\Eloquent\Model;

class CmBankAdviceMaster extends Model
{
	protected $table = 'mbmcomm.cm_bank_advice_master';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
