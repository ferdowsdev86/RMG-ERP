<?php

namespace App\Models\Merch;

use Illuminate\Database\Eloquent\Model;

class ProductionReceive extends Model{
	protected $table = 'os_production_receive';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
