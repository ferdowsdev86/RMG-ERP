<?php

namespace App\Models\Merch;

use App\Models\Merch\OrderEntry;
use App\Models\Merch\OrderTNAction;
use Illuminate\Database\Eloquent\Model;

class OrderTNA extends Model
{
    protected $table= 'mr_order_tna';
    public $timestamps= false;

    public function tnaWithOrder(){
    	return $this->belongsTo(OrderEntry::class,'order_id','order_id');
    }

    public function tna_actions()
    {
        return $this->hasMany(OrderTNAction::class,'mr_order_entry_order_id','id');
    }
}
