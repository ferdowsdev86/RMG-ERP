<?php

namespace App\Models\StoreInventory;

use Illuminate\Database\Eloquent\Model;
use App\Models\StoreInventory\OnePointFiveInspection;

class InspectionMaster extends Model
{
	protected $table = 'mbm_store_inventory.st_inspection_master';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function check_points()
    {
        return $this->belongsToMany(OnePointFiveInspection::class,'mbm_store_inventory.acc_one_pt_five_ins_point','inspection_id','check_point_id','id','id')
        ->withPivot('id', 'critical', 'major', 'minor', 'description', 'created_by','updated_by')
        ->withTimestamps(); 
    }
}
