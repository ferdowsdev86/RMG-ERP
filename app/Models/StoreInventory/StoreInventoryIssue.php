<?php

namespace App\Models\StoreInventory;

use Illuminate\Database\Eloquent\Model;

class StoreInventoryIssue extends Model
{
	protected $table = 'mbm_store_inventory.st_issue';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];
    public function details()
    {
        return $this->hasMany(StoreInventoryIssueDetails::class, 'issue_id', 'id');
    }
}
