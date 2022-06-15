<?php

namespace App\Models\Store\Setup;

use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
	protected $table = 'mbm_store.company';
    protected $primaryKey = 'id';
    protected $fillable = ['name','ref_id', 'logo', 'address', 'phone', 'created_by', 'updated_by'];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
