<?php

namespace App\Models\Store;

use Illuminate\Database\Eloquent\Model;

class ReceiveDetails extends Model
{
	protected $table = 'mbm_store.receive_details';
    protected $primaryKey = 'id';
    protected $fillable = ['item_id','uom_id','rack_id','invoice_id','qty','description','price','stock_qty'];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
