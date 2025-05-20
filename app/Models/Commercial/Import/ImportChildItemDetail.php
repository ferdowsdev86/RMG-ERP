<?php

namespace App\Models\Commercial\Import;

use Illuminate\Database\Eloquent\Model;
use App\Models\MconTrading\Product as MConItem;
class ImportChildItemDetail extends Model
{
	protected $table = 'mbmcomm.import_child_item_details';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function mcon_items(){
        return $this->hasOne(MConItem::class, 'id', 'mr_cat_item_id');
    }
}
