<?php

namespace App\Models\PmsModels\Accounts;
use Illuminate\Database\Eloquent\Model;

class CashFlowItemProjection extends Model{
	protected $table = 'pms.cash_flow_working_report_items_projections';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
