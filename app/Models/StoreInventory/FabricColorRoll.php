<?php

namespace App\Models\StoreInventory;

use Illuminate\Database\Eloquent\Model;
use App\Models\StoreInventory\Setup\DefectPoint;

class FabricColorRoll extends Model
{
    protected $table = 'mbm_store_inventory.fabric_color_rolls';
    protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at',
        'updated_at'
    ];

    const FABRIC_REGULAR = 1;
    const FABRIC_CLAIMED = 2;
    const FABRIC_REPLACE = 3;
    const FABRIC_DELETE = 4;

    const REPORT_TYPE_ALL = 1;
    const REPORT_TYPE_BULK = 2;
    const REPORT_TYPE_REPLENISHMENT = 3;
    const REPORT_TYPE_SAMPLE = 4;

    public function defect_points()
    {
        return $this->belongsToMany(DefectPoint::class, 'mbm_store_inventory.fabric_four_point_defects', 'fcr_id', 'defect_point_id', 'id', 'id')
            ->withPivot('id', 'gi_id', 'first_point', 'second_point', 'third_point', 'fourth_point')
            ->withTimestamps();
    }
}
