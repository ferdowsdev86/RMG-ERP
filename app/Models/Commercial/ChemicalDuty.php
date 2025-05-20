<?php

namespace App\Models\Commercial;

use Illuminate\Database\Eloquent\Model;
class ChemicalDuty extends Model
{
	protected $table = 'mbmcomm.chemical_duty_details';
	protected $primaryKey = 'id';
    protected $guarded = [];
    public $timestamps = false;

    public function chemical_duty_info(){
        return $this->hasOne(ChemicalDutyInfo::class, 'id','cd_id');
    }
}
