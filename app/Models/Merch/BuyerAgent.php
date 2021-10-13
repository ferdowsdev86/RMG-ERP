<?php

namespace App\Models\Merch;

use Illuminate\Database\Eloquent\Model;
use DB;

class BuyerAgent extends Model
{
	protected $table = 'mr_agents';
	// protected $primaryKey = 'id';
    // protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public static function checkExistAgent($data)
    {
    	return DB::table("mr_agents")
    	->where('agent_name', $data['march_agent_name'])
    	->first();
    }
}
