<?php
namespace App\Models\Production;


use Illuminate\Database\Eloquent\Model;

class PrChallanChildGeneral extends Model
{
	protected $table = 'mbm_production.pr_challan_child_general';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
