<?php

namespace App\Models\Commercial\Setup;

use Illuminate\Database\Eloquent\Model;

class CnfAgent extends Model
{
	protected $table = 'mbmcomm.setup_cnf_agent_master';
	protected $primaryKey = 'id';
    protected $fillable = ['agent_type','agent_name'];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
