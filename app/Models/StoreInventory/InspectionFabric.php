<?php

namespace App\Models\StoreInventory;

use Illuminate\Database\Eloquent\Model;
use App\Models\StoreInventory\Setup\DefectPoint;

class InspectionFabric extends Model
{
	protected $table = 'mbm_store_inventory.st_inspection_fabric';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function defect_points()
    {
        return $this->belongsToMany(DefectPoint::class,'mbm_store_inventory.st_inspection_fabric_defect','ins_fab_id','defect_point_id','id','id')
        ->withPivot('id', 'inspection_id', 'first_point', 'second_point', 'third_point', 'fourth_point')
        ->withTimestamps(); 
    }
}
