<?php

namespace App\Models\Commercial\Setup;

use Illuminate\Database\Eloquent\Model;

class BankAccountType extends Model
{
    // protected $connection = 'mbmcomm';
	protected $table = 'mbmcomm.setup_bank_account_type';
	protected $primaryKey = 'id';
    protected $fillable = ['acc_type_name'];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
