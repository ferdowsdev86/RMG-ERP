<?php

namespace App\Models\StoreInventory;

use App\Models\Merch\MrSupplierShade;
use App\Models\Merch\TexCount;
use Illuminate\Database\Eloquent\Model;

class StStocks extends Model
{
	protected $table = 'mbm_store_inventory.st_stocks';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function shade()
    {
        return $this->belongsTo(MrSupplierShade::class, 'shade_id', 'id')->select(['shade_name', 'id']);
    }
    public function tex()
    {
        return $this->belongsTo(TexCount::class, 'tex_id', 'id')->select(['tex_name', 'id']);
    }
}
