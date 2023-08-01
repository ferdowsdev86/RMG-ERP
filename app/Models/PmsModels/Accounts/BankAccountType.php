<?php

namespace App\Models\PmsModels\Accounts;

use App\Models\Hr\Unit;
use App\Models\GlobalSetting\Bank;
use Illuminate\Database\Eloquent\Model;

class BankAccountType extends Model
{
	protected $table = 'pms.bank_account_types';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];


}
