<?php

namespace App\Models\Commercial\Setup;

use Illuminate\Database\Eloquent\Model;
use App\Models\Commercial\Setup\CnfAgent;

class CnfAgentContact extends Model
{
	protected $table = 'mbmcomm.setup_cnf_agent_child';
	protected $primaryKey = 'id';
    protected $fillable = ['agent_master_id','person_name','contact_no','address'];

    protected $dates = [
        'created_at', 'updated_at'
    ];
    public function agent()
    {
        return $this->belongsTo(CnfAgent::class, 'agent_master_id', 'id');
    }
}
