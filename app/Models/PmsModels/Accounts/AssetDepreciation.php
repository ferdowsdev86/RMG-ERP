<?php

namespace App\Models\PmsModels\Accounts;

use Illuminate\Database\Eloquent\Model;

class AssetDepreciation extends Model
{
	protected $table = 'pms.asset_depreciations';
	protected $primaryKey = 'id';
    protected $fillable = [
        'grisi_id',
        'product_id',
        'po_id',
        'grn_id',
        'project_id',
        'from_date',
        'to_date',
        'depreciation_rate',
        'amount',
        'close_status',
        'created_by',
        'updated_by',
        'cost_center_id',
        'sub_cost_center_id',
        'hr_unit_id',
        'cwip_coa_id',
        'asset_coa_id',
    ];


    protected $dates = [
        'created_at', 'updated_at'
    ];
}
