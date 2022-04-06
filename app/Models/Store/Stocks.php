<?php

namespace App\Models\Store;

use App\Models\Store\Stocks;
use Illuminate\Database\Eloquent\Model;

class Stocks extends Model
{
	protected $table = 'mbm_store.stocks';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public static function getItemIdWiseStocksList($itemIds)
    {
        return Stocks::select('item_id', 'rack_id', 'uom_id', 'total_qty', 'price')->whereIn('item_id', $itemIds)
            ->get()
            ->keyBy('item_id');
    }
}
