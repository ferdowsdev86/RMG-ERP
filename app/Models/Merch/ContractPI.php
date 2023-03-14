<?php

namespace App\Models\Merch;

use App\Models\Merch\OrderEntry;
use App\Models\Merch\ContractPIOrder;
use Illuminate\Database\Eloquent\Model;

class ContractPI extends Model
{
	protected $table = 'contract_pi';
	protected $primaryKey = 'id';
    protected $fillable = [
       'code','lc_code','lc_date','cm_sales_contract_id','cm_sales_contract_amend_id','contract_amend_value','lc_value','created_by','updated_by','status'
    ];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function orders()
    {
        return $this->belongsToMany(OrderEntry::class,'contract_pi_orders','contract_pi_id','order_id','id','order_id')
        ->withPivot('id', 'contract_pi_id','order_id','stl_id','order_code','order_qty','order_fob','contract_fob','contract_value','destination')
        ->withTimestamps();
    }

    public function has_orders()
    {
        return $this->hasMany(ContractPIOrder::class,'contract_pi_id','id')->orderBy('id','asc');
    }
}
