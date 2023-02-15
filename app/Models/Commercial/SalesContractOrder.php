<?php

namespace App\Models\Commercial;

use Illuminate\Database\Eloquent\Model;

class SalesContractOrder extends Model
{
    protected $table= 'cm_sales_contract_order';
    public $timestamps= false;

    protected $fillable = ['cm_sales_contract_id','contract_fob','contract_value','mr_order_entry_order_id','cm_sales_contract_amend_id','destination','additional_cost','order_no','fabric_supplier_id','fabric_supplier','fabric_article_id','fabric_art_name','stl_id','stl_no','stl_garment_description','order_qty','po_info','order_exfactory_date','order_fob','order_type'];

    
}
