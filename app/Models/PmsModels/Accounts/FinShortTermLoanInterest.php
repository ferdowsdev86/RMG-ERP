<?php

namespace App\Models\PmsModels\Accounts;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FinShortTermLoanInterest extends Model
{
	protected $table = 'pms.fin_stl_interests';
    public $timestamps = false;
	protected $primaryKey = 'id';
    protected $guarded = [];

    const STATUS_DRAFT = 1;
    const STATUS_CREDITED_ON_JOURNAL = 2;
    const STATUS_DEBITED_ON_JOURNAL = 3;

    public static $status = [
        '1' => 'draft',
        '2' => 'credited on journal',
        '3' => 'debited on journal'
    ];

    public function loan()
    {
        return $this->belongsTo(Loan::class);
    }
}
