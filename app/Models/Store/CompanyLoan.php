<?php

namespace App\Models\Store;

use App\Models\Store\Setup\Company;
use App\Models\Store\Setup\Item;
use Illuminate\Database\Eloquent\Model;

class CompanyLoan extends Model
{
	protected $table = 'mbm_store.company_loan';
    protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function company(){
        return $this->belongsTo(Company::class,'company_id','id');
    }

    public function item(){
        return $this->belongsTo(Item::class,'item_id','id');
    }
}
