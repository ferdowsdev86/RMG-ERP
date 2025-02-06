<?php

namespace App\Models\StoreInventory;

use Illuminate\Database\Eloquent\Model;

class StockBooking extends Model
{
	protected $table = 'mbm_store_inventory.stock_bookings';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function subject()
    {
        return $this->morphTo();
    }
}
