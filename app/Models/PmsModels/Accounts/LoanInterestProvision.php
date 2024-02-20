<?php

namespace App\Models\PmsModels\Accounts;

use Illuminate\Database\Eloquent\Model;

class LoanInterestProvision extends Model
{
	protected $table = 'pms.loan_interest_provisions';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function subject()
    {
        return $this->morphTo();
    }

}
