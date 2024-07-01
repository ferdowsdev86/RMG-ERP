<?php

namespace App\Models\Merch;

use App\Models\Inventory\MrOrderEntry;
use Illuminate\Database\Eloquent\Model;

class SubContractOrder extends Model
{
	protected $table = 'sub_contract_orders';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function sub_contract()
    {
        return $this->belongsTo(SubContract::class,'sub_contract_id','id');
    }
    public function order()
    {
        return $this->belongsTo(MrOrderEntry::class,'order_id','order_id');
    }
}
