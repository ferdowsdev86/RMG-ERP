<?php

namespace App\Models\Merch;

use App\Models\Inventory\MrOrderEntry;
use Illuminate\Database\Eloquent\Model;
use App\Models\Merch\SubContractInvoice;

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
    public function sc_invoices()
    {
        return $this->hasMany(SubContractInvoice::class,'sc_order_id','id');
    }
}
