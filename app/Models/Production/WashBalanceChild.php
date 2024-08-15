<?php
namespace App\Models\Production;

use Awobaz\Compoships\Database\Eloquent\Model;

class WashBalanceChild extends Model
{
    protected $table = 'mbm_production.wash_balance_childs';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
