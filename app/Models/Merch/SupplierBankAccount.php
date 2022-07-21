<?php

namespace App\Models\Merch;

use Illuminate\Database\Eloquent\Model;

class SupplierBankAccount extends Model
{
	protected $table = 'supplier_bank_accounts';
	protected $primaryKey = 'id';
    protected $fillable = [
        'mr_supplier_id','account_name','account_no','bank_id','bank_branch_id',
        'currency_id','bank_guarantee','created_by','updated_by'
    ];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
