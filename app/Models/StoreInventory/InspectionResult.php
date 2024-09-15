<?php

namespace App\Models\StoreInventory;

use Illuminate\Database\Eloquent\Model;

class InspectionResult extends Model
{
	protected $table = 'mbm_store_inventory.inspection_results';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function rolls()
    {
        return $this->hasMany(FabricColorRoll::class,'inspection_result_id','id');
    }
}
