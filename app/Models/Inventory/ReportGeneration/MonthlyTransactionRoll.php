<?php

namespace App\Models\Inventory\ReportGeneration;

use Illuminate\Database\Eloquent\Model;

class MonthlyTransactionRoll extends Model
{
    protected $table = 'monthly_transaction_rolls';

    protected $fillable = [
        'mtf_id',
        'roll_no',
        'sup_roll_no',
        'cutable_width',
        'inv_width',
        'actual_width',
        'inv_yds',
        'shade',
        'shrinkage',
        'type',
    ];

    /**
     * Relationship: Belongs to MonthlyTransactionFabric.
     */
    public function fabric()
    {
        return $this->belongsTo(MonthlyTransactionFabric::class, 'mtf_id', 'id');
    }
}
