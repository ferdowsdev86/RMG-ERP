<?php

namespace App\Models\Store\Setup;

use Illuminate\Database\Eloquent\Model;

class Rack extends Model
{
	protected $table = 'mbm_store.setup_racks';
	protected $primaryKey = 'id';
    protected $fillable = ['rack_name','status'];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
