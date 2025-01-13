<?php

namespace App\Models\StoreInventory;

use Illuminate\Database\Eloquent\Model;

class FabricWashShrinkage extends Model
{
	protected $table = 'mbm_store_inventory.fabric_wash_shrinkages';
	protected $primaryKey = 'id';
    protected $guarded = [];

    const MBM_SS_REPORT_PDF = 3;
    const MBM_SS_REPROT_EXCEL = 2;
    const CEIL_SS_REPORT_EXCEL = 1;
    const CEIL_SS_REPORT_EXCEL_MAIN = 4;

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
