<?php

namespace App\Models\Commercial;

use Illuminate\Database\Eloquent\Model;

class BankTermsConditions extends Model
{
	protected $table = 'mbmcomm.bank_terms_conditions';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
