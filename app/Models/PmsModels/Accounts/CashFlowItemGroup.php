<?php

namespace App\Models\PmsModels\Accounts;
use Illuminate\Database\Eloquent\Model;

class CashFlowItemGroup extends Model{
	protected $table = 'pms.cash_flow_working_report_items_group';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function group(){
        return $this->belongsTo(AccountGroup::class,'group_id','id');
    }
}
