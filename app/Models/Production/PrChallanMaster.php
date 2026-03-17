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

    const TRANS_OTHER_UNIT = true;

    const SELLING_MARK_UNIT = 22;

    const STORE_RCV_STATUS_FLOATING = 1;
    const STORE_RCV_STATUS_RECEIVED = 2;
    const STORE_RCV_STATUS_REJECTED = 3;

    const CHALLAN_TYPE_EXPORT = 0;
    const CHALLAN_TYPE_GENERAL = 1;
    const CHALLAN_TYPE_WASH = 2;
    const CHALLAN_TYPE_STORE = 3;
    const CHALLAN_TYPE_REWASH = 4;
    const CHALLAN_TYPE_OUTSIDE_SEWING = 5;
    const CHALLAN_TYPE_OUTSIDE_WASH = 6;
}
