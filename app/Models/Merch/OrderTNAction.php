<?php

namespace App\Models\Merch;

use App\Models\Merch\OrderTNA;
use Illuminate\Database\Eloquent\Model;

class OrderTNAction extends Model
{
    protected $table= 'mr_order_tna_action';
    public $timestamps= false;

    public function order_tna()
    {
        return $this->belongsTo(OrderTNA::class,'mr_order_entry_order_id','id');
    }
}
