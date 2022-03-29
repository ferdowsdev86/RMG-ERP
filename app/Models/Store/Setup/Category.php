<?php

namespace App\Models\Store\Setup;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
	protected $table = 'mbm_store.setup_categories';
	protected $primaryKey = 'id';
    protected $fillable = ['category_name','status'];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
