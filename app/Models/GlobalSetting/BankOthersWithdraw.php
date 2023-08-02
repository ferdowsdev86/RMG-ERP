<?php
namespace App\Models\GlobalSetting;

use Illuminate\Database\Eloquent\Model;

class BankOthersWithdraw extends Model
{
	protected $table = 'mbmcomm.bank_others_withdraw';
	protected $primaryKey = 'id';
    protected $guarded = [];
    protected $dates = [
        'created_at', 'updated_at'
    ];

}
