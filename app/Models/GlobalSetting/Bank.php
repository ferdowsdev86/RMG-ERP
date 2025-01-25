<?php

namespace App\Models\GlobalSetting;

use Illuminate\Support\Facades\DB;
use App\Models\GlobalSetting\Branch;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;



class Bank extends Model
{
    use SoftDeletes;
	protected $table = 'bank';
	protected $primaryKey = 'id';
    protected $guarded = [];
    protected $dates = [
        'created_at', 'updated_at'
    ];

    const BANK_PREMIER = 71;
    const BANK_MIDLAND = 72;

    public static function checkUniqueBank($value)
    {
    	return DB::table('bank')
        ->where('bank_name',$value['bank_name'])
        ->where('short_code',$value['short_code'])
    	->exists();
    }

    public function branch(){
        return $this->hasMany(Branch::class,'bank_id','id');
    }
}
