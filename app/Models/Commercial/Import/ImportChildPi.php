<?php

namespace App\Models\Commercial\Import;

use App\Models\Commercial\CmPiMaster;
use App\Models\Inventory\MrCatItem;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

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
}
