<?php

namespace App\Models\StoreInventory;

use App\Models\Merch\MrSupplierShade;
use App\Models\Merch\TexCount;
use App\Models\Merch\OrderEntry;
use Illuminate\Database\Eloquent\Model;

class StStocks extends Model
{
	protected $table = 'mbm_store_inventory.st_stocks';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    const ITEM_TYPE_FABRIC = 1;
    const ITEM_TYPE_ACCESSORIES = 2;

    public function shade()
    {
        return $this->belongsTo(MrSupplierShade::class, 'shade_id', 'id')->select(['shade_name', 'id']);
    }
    public function tex()
    {
        return $this->belongsTo(TexCount::class, 'tex_id', 'id')->select(['tex_name', 'id']);
    }

    public function order()
    {
        return $this->belongsTo(OrderEntry::class, 'order_id', 'order_id');
    }
}
