<?php

namespace App\Models\MachineInventory;

use Illuminate\Database\Eloquent\Model;

class DayEfficiencyDetail extends Model
{
	protected $table = 'mbm_ie.day_efficiency_details';

    public $timestamps = false;

	protected $primaryKey = 'id';
    protected $guarded = [];
    
    public function details()
    {
        return $this->belongsTo(DayEfficiencySnap::class, 'des_id', 'id');
    }
}
