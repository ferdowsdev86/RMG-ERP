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
}
