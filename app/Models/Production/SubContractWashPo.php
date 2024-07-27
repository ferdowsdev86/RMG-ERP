<?php
namespace App\Models\Production;

use App\Models\Production\SubContractWash;
use Awobaz\Compoships\Database\Eloquent\Model;

class SubContractWashPo extends Model
{
    protected $table = 'mbm_production.sub_contract_wash_po';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function sub_contract_wash()
    {
        return $this->belongsTo(SubContractWash::class,'sub_contract_wash_id','id');
    }
}
