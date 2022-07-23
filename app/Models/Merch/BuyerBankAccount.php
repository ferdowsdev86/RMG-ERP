<?php

namespace App\Models\Merch;

use Illuminate\Database\Eloquent\Model;

class BuyerBankAccount extends Model
{
	protected $table = 'buyer_bank_accounts';
	protected $primaryKey = 'id';
    protected $fillable = [
        'mr_buyer_id','account_name','account_no','bank_id','bank_branch_id','currency_id','bank_guarantee','created_by','updated_by'
    ];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
