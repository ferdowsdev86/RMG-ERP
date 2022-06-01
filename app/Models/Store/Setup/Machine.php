<?php

namespace App\Models\Store\Setup;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use DB;

class Machine extends Model
{
	use SoftDeletes;
	protected $table = 'mbm_store.setup_machines';
	protected $primaryKey = 'id';
    protected $fillable = ['machine_no','machine_name'];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public static function checkUniqueMachine($value)
    {
    	return DB::table('mbm_store.setup_machines')
    	->where('machine_no', $value['machine_no'])
    	->where('machine_name', $value['machine_name'])
    	->exists();
    }
}
