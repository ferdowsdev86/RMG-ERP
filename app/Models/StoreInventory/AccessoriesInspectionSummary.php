<?php

namespace App\Models\StoreInventory;

use Illuminate\Database\Eloquent\Model;
use App\Models\StoreInventory\Setup\AccessoriesCheckPoint;

class AccessoriesInspectionSummary extends Model
{
	protected $table = 'mbm_store_inventory.st_accessories_inspection_summary';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function check_points()
    {
        return $this->belongsToMany(AccessoriesCheckPoint::class,'mbm_store_inventory.st_acc_one_pt_five_points','ins_acc_id','check_point_id','id','id')
        ->withPivot('id','inspection_id', 'critical', 'major', 'minor', 'description', 'created_by','updated_by')
        ->withTimestamps(); 
    }

}
