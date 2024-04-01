<?php

namespace App\Models\StoreInventory;

use Illuminate\Database\Eloquent\Model;
use App\Models\StoreInventory\StoreInventoryRequisition;

class StoreInventoryReturn extends Model
{
	protected $table = 'mbm_store_inventory.st_return';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];
    public function details()
    {
        return $this->hasMany(StoreInventoryReturnDetails::class, 'issue_id', 'id');
    }
    public function requisition()
    {
        return $this->hasMany(StoreInventoryRequisition::class, 'id', 'requisition_id');
    }
}
