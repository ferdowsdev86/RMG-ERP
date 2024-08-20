<?php

namespace App\Models\StoreInventory;

use Illuminate\Database\Eloquent\Model;

class StIssueRoll extends Model
{
	protected $table = 'mbm_store_inventory.st_issue_roll';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

}
