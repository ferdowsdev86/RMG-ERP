<?php

namespace App\Models\StoreInventory;

use App\Models\Hr\Unit;
use Illuminate\Database\Eloquent\Model;

class TransferChallan extends Model
{
	protected $table = 'mbm_store_inventory.transfer_challans';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function from_unit()
    {
        return $this->belongsTo(Unit::class,'from_unit_id','id');
    }
    public function to_unit()
    {
        return $this->belongsTo(Unit::class,'to_unit_id','id');
    }

    public function rolls()
    {
        return $this->hasMany(TransferChallanRoll::class,'tc_id','id')->orderBy('id','asc');
    }
}
