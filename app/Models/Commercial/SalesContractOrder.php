<?php

namespace App\Models\Commercial;

use Illuminate\Database\Eloquent\Model;

class SalesContractOrder extends Model
{
    protected $table= 'cm_sales_contract_order';
    public $timestamps= false;

    protected $fillable = ['cm_sales_contract_id','contract_fob','contract_value','mr_order_entry_order_id','cm_sales_contract_amend_id','destination','additional_cost'];

    
}
