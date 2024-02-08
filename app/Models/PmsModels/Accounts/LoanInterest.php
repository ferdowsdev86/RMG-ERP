<?php

namespace App\Models\PmsModels\Accounts;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LoanInterest extends Model
{
	protected $table = 'pms.loan_interests';
    public $timestamps = false;
	protected $primaryKey = 'id';
    protected $guarded = [];

    const STATUS_DRAFT = 1;
    const STATUS_PROVISIONED = 2;
    const STATUS_PAID = 3;

    public static $status = [
        '1' => 'draft',
        '2' => 'provisioned',
        '3' => 'paid'
    ];

    protected $appends = ['journal_status'];

    /**
     * ***********************************
     *************************************
     ************* ACCESSOR **************
     *************************************
     * ***********************************
     */
    public function getJournalStatusAttribute()
    {
        return self::$status[strval($this->status)];
    }

    /**
     * ***********************************
     *************************************
     *********** RELATIONSHIP ************
     *************************************
     * ***********************************
     */
    public function loan()
    {
        return $this->belongsTo(Loan::class);
    }

    /**
     * ***********************************
     *************************************
     *************** SCOPE ***************
     *************************************
     * ***********************************
     */
    public function scopeQuerterly($query) {
        return $query->where('cycle', 'quarterly');
    }

    public function scopeMonthly($query) {
        return $query->where('cycle', 'monthly');
    }

    public function scopeDraft($query) {
        return $query->where('status', self::STATUS_DRAFT);
    }

    public function scopeProvisioned($query) {
        return $query->where('status', self::STATUS_PROVISIONED);
    }

    public function scopePaid($query) {
        return $query->where('status', self::STATUS_PAID);
    }
}
