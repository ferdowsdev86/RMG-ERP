<?php

namespace App\Models\Merch;

use Illuminate\Database\Eloquent\Model;

class ContractPI extends Model
{
	protected $table = 'contract_pi';
	protected $primaryKey = 'id';
    protected $fillable = [
       'code','lc_code','lc_date','cm_sales_contract_id','cm_sales_contract_amend_id','contract_amend_value','lc_value','created_by','updated_by'
    ];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
