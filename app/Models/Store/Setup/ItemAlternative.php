<?php

namespace App\Models\Store\Setup;

use Illuminate\Database\Eloquent\Model;

class ItemAlternative extends Model
{
	protected $table = 'mbm_store.setup_item_alternative';
	protected $primaryKey = 'id';
    protected $fillable = ['item_id','generic_name'];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
