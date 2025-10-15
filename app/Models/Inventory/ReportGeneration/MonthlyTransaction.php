<?php

namespace App\Models\Inventory\ReportGeneration;

use Illuminate\Database\Eloquent\Model;

class MonthlyTransaction extends Model
{
    protected $table = 'monthly_transactions';

    protected $fillable = [
        'unit_id',
        'type',
        'month_year',
    ];

    /**
     * Relationship: One MonthlyTransaction has many MonthlyTransactionFabrics.
     */
    public function fabrics()
    {
        return $this->hasMany(MonthlyTransactionFabric::class, 'mt_id', 'id');
    }
}
