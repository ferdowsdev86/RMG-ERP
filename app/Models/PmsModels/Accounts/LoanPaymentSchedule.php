<?php

namespace App\Models\PmsModels\Accounts;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LoanPaymentSchedule extends Model
{
	protected $table = 'pms.loan_payment_schedules';
    public $timestamps = false;
	protected $primaryKey = 'id';
    protected $guarded = [];

    public static $status = [
        '0' => 'Due',
        '1' => 'Paid',
    ];

    public function loan()
    {
        return $this->belongsTo(Loan::class);
    }
}
