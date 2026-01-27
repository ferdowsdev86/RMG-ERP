<?php

namespace App\Models\OS;
use Illuminate\Database\Eloquent\Model;
class Unit extends Model
{
    protected $table = 'mbm_os.os_units';
	protected $primaryKey = 'id';
    protected $guarded = [];
}