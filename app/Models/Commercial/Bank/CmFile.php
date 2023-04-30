<?php

namespace App\Models\Commercial\Bank;

use App\Models\Hr\Unit;
use Illuminate\Database\Eloquent\Model;

class CmFile extends Model
{
	protected $table = "cm_file";

    public $timestamps = false;

    public function hr_unit()
    {
    	return $this->hasOne(Unit::class, 'hr_unit', 'hr_unit_id');
    }
}
