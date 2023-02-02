<?php

namespace App\Models\Merch;

use Illuminate\Database\Eloquent\Model;

class MrOrderSizeQty extends Model
{
	protected $table = 'mr_order_size_qty';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
