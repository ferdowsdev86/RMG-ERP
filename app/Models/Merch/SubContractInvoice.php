<?php

namespace App\Models\Merch;

use App\Models\Merch\SubContractOrder;
use Illuminate\Database\Eloquent\Model;
use App\Models\BillTracking\BillReceive;

class SubContractInvoice extends Model
{
	protected $table = 'sub_contract_invoices';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function sc_order(){
        return $this->belongsTo(SubContractOrder::class,'sc_order_id','id');
    }

    public function bill_receive(){
        return $this->belongsTo(BillReceive::class,'invoice_no','invoice_no');
    }
}
