<?php

namespace App\Models\Store;

use Illuminate\Database\Eloquent\Model;

class RequisitionDetails extends Model
{
	protected $table = 'mbm_store.requisition_details';
    protected $primaryKey = 'id';
    protected $fillable = ['item_id','machine_id','uom_id','requisition_id','qty', 'receive_qty','description'];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
