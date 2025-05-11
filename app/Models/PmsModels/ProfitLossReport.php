<?php

namespace App\Models\PmsModels;

use Illuminate\Database\Eloquent\Model;

class ProfitLossReport extends Model
{
	protected $table = 'pms.profit_loss_report';
	protected $primaryKey = 'id';

    protected $dates = [
        'created_at', 'updated_at'
    ];

    protected $fillable = ['month','year','unit_id','ledger_data','created_by']; // Make sure it's fillable

    protected $casts = [
        'ledger_data' => 'array', // Automatically encodes and decodes JSON
    ];
}
