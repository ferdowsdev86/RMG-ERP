<?php

namespace App\Models\Store\Setup;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use DB;

class Supplier extends Model
{
    use SoftDeletes;
	// protected $connection = 'mbmcomm';
	protected $table = 'mbm_store.setup_suppliers';
	protected $primaryKey = 'id';
    protected $fillable = ['sup_name','sup_address','sup_type','status'];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public static function checkSupplierUnique($value)
    {
    	return DB::table('mbm_store.setup_suppliers')
    	->where('sup_name', $value['name'])
    	->where('sup_address', $value['address'])
    	->where('sup_type', $value['sup_type'])
    	->exists();
    }
}
