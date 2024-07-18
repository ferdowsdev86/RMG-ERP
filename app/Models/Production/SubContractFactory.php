<?php
namespace App\Models\Production;

use App\User;
use App\Models\Production\SubContractWashPo;
use Awobaz\Compoships\Database\Eloquent\Model;

class SubContractFactory extends Model
{
    protected $table = 'mbm_production.sub_contract_factories';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
