<?php

namespace App\Models\Store\Setup;

use Illuminate\Database\Eloquent\Model;

class ItemGenericName extends Model
{
	protected $table = 'mbm_store.setup_items_generic_names';
	protected $primaryKey = 'id';
    protected $fillable = ['item_id','generic_name'];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
