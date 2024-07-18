<?php
namespace App\Models\Production;

use App\User;
use App\Models\Production\SubContractWashPo;
use Awobaz\Compoships\Database\Eloquent\Model;

class SubContractWash extends Model
{
    protected $table = 'mbm_production.sub_contract_washes';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function po_list()
    {
        return $this->hasMany(SubContractWashPo::class,'sub_contract_wash_id','id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class,'created_by','id');
    }

}
