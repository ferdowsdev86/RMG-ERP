<?php

namespace App\Models\Merch;

use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use DB;

class BuyerAgent extends Model
{
    use LogsActivity;
	protected $table = 'mr_agents';
    public $timestamps= true;
	// protected $primaryKey = 'id';
    // protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    protected static $logName = 'mr_agents';
    protected static $logOnlyDirty = true;
    protected static $logAttributes = ['agent_name','buyer_id','agent_address'];

    protected static function boot() {
        parent::boot();
        static::creating(function ($model) {
            $model->created_by = auth()->user()->id;
            $model->updated_by = NULL;
        });
        static::updating(function ($model) {
            $model->updated_by = auth()->user()->id;
        });
    }


    public static function checkExistAgent($data)
    {
    	return DB::table("mr_agents")
    	->where('agent_name', $data['march_agent_name'])
    	->first();
    }
}
