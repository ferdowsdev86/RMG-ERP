<?php

namespace App\Models\Commercial\Setup;

use Illuminate\Support\Facades\DB;
use App\Models\Commercial\Setup\unit;
use Illuminate\Database\Eloquent\Model;

class CMFile extends Model
{
	protected $table = 'cm_file';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public static function checkUniqueFile($value)
    {
    	return DB::table('cm_file')
        ->where('file_no',$value['file_no'])
        ->where('hr_unit',$value['hr_unit'])
    	->exists();  
    }

 

    public function unit()
    {
        return $this->belongsTo(unit::class,'hr_unit','hr_unit_id');
    }
}
