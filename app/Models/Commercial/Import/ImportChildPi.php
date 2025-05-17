<?php

namespace App\Models\Commercial\Import;

use App\Models\Commercial\CmPiMaster;
use App\Models\Inventory\MrCatItem;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\MconTrading\Product as MConItem;

class ImportChildPi extends Model
{
	protected $table = 'mbmcomm.import_child_pi';
	protected $primaryKey = 'id';
    protected $guarded = [];

    public $timestamp = false;

    public function item()
    {
        return $this->belongsTo(MrCatItem::class,'mr_cat_item_id', 'id');
    }

    public function mcon_item()
    {
        return $this->belongsTo(MConItem::class,'mr_cat_item_id', 'id');
    }
}
