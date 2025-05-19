<?php

namespace App\Models\Commercial;

use Illuminate\Database\Eloquent\Model;
class ChemicalDutyInfo extends Model
{
	protected $table = 'mbmcomm.chemical_duties';
	protected $primaryKey = 'id';
    protected $guarded = [];
    public $timestamps = false;
}
