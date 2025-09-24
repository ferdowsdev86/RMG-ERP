<?php
namespace App\Models\Production;


use Illuminate\Database\Eloquent\Model;

class PrChallanMaster extends Model
{
	protected $table = 'mbm_production.pr_challan_master';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    const STORE_RCV_STATUS_FLOATING = 1;
    const STORE_RCV_STATUS_RECEIVED = 2;
    const STORE_RCV_STATUS_REJECTED = 3;
}
