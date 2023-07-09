<?php

namespace App\Models\Commercial\Setup;

use App\Models\Hr\Unit;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use App\Models\GlobalSetting\Bank;

class CMFile extends Model
{
	protected $table = 'cm_file';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function unit()
    {
        return $this->belongsTo(Unit::class,'hr_unit','hr_unit_id');
    }
    public function bank()
    {
        return $this->belongsTo(Bank::class,'bank_id','id');
    }
}
