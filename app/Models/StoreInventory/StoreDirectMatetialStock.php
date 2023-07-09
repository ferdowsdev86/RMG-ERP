<?php

namespace App\Models\StoreInventory;

use Illuminate\Database\Eloquent\Model;

class StoreDirectMatetialStock extends Model
{
	protected $table = 'st_dir_material_stocks';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
