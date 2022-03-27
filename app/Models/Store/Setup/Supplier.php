<?php

namespace App\Models\Store\Setup;

use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
	// protected $connection = 'mbmcomm';
	protected $table = 'mb_store.setup_bank_account_type';
	protected $primaryKey = 'id';
    protected $fillable = ['acc_type_name'];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
