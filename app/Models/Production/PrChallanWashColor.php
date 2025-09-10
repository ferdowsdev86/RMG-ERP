<?php
namespace App\Models\Production;


use Illuminate\Database\Eloquent\Model;

class PrChallanWashColor extends Model
{
	protected $table = 'mbm_production.pr_challan_wash_colors';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
