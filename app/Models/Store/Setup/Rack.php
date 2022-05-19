<?php

namespace App\Models\Store\Setup;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use DB;
class Rack extends Model
{
    use SoftDeletes;
	protected $table = 'mbm_store.setup_racks';
	protected $primaryKey = 'id';
    protected $fillable = ['rack_name','rack_location','status'];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public static function checkUniqueRack($value)
    {
    	return DB::table('mbm_store.setup_racks')
    	->where('rack_name', $value['rack_name'])
    	->where('rack_location', $value['rack_location'])
    	->exists();
    }
}
