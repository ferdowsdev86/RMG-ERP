<?php

namespace App\Models\Inventory\ReportGeneration;

use Illuminate\Database\Eloquent\Model;

class MonthlyTransactionFabric extends Model
{
    protected $table = 'monthly_transaction_fabrics';

    protected $fillable = [
        'mt_id',
        'order_id',
        'clr_id',
        'art_id',
        'item_id',
        'inprocess',
        'non_qc',
        'qc',
        'shade_approved',
        'stock',
        'liability',
        'leftover',
        'claim',
        'issue',
    ];

    /**
     * Relationship: Belongs to MonthlyTransaction.
     */
    public function monthlyTransaction()
    {
        return $this->belongsTo(MonthlyTransaction::class, 'mt_id', 'id');
    }

    /**
     * Relationship: One fabric record has many rolls.
     */
    public function rolls()
    {
        return $this->hasMany(MonthlyTransactionRoll::class, 'mtf_id', 'id');
    }
}
