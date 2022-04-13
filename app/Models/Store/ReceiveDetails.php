<?php

namespace App\Models\Store;

use App\Models\Store\ReceiveDetails;
use Illuminate\Database\Eloquent\Model;

class ReceiveDetails extends Model
{
	protected $table = 'mbm_store.receive_details';
    protected $primaryKey = 'id';
    protected $fillable = ['item_id','uom_id','rack_id','invoice_id','qty','description','price','stock_qty', 'remaining_qty'];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public static function getItemWiseQtyPrice($itemIds)
    {
        return ReceiveDetails::select('id', 'item_id', 'remaining_qty', 'price')
            ->whereIn('item_id', $itemIds)
            ->where('remaining_qty', '>', 0)
            ->orderBy('id', 'asc')
            ->get()
            ->groupBy('item_id', true);
    }
}
