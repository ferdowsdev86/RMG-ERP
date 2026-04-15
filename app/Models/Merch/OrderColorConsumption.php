<?php

namespace App\Models\Merch;

use Illuminate\Database\Eloquent\Model;

class OrderColorConsumption extends Model
{
    protected $table= 'order_color_consumption';
    protected $primaryKey = 'id';
    protected $fillable = ['order_id', 'clr_id', 'bulk_consumption', 'item_id', 'created_by','updated_by','created_at','updated_at'];

}
