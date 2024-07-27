<?php
namespace App\Models\Production;

use App\User;
use App\Models\Merch\MrPurchaseOrder;
use Awobaz\Compoships\Database\Eloquent\Model;

class WashBalance extends Model
{
    protected $table = 'mbm_production.wash_balances';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function wash_balance_childs()
    {
        return $this->belongsToMany(MrPurchaseOrder::class,'mbm_production.wash_balance_childs','wash_balance_id','po_id','id','po_id')
        ->withPivot('id','send_qty','rcvd_qty')
        ->withTimestamps();
    }

    public function wash_po()
    {
        return $this->hasMany(WashBalanceChild::class,'wash_balance_id','id');
    }


    public function creator()
    {
        return $this->belongsTo(User::class,'created_by','id');
    }
}
