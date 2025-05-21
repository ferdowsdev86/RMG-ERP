<?php

namespace App\Models\MconTrading;

use Illuminate\Database\Eloquent\Model;
use App\Models\UOM;
class ChallanItemsChild extends Model
{
	protected $table = 'mcontrading.challan_items_child';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function challan_info(){
        return $this->belongsTo(ChallanDetails::class, 'challan_items_id', 'id');
    }
}