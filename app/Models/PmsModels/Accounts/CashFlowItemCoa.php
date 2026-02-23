<?php

namespace App\Models\PmsModels\Accounts;
use Illuminate\Database\Eloquent\Model;

class CashFlowItemCoa extends Model{
	protected $table = 'pms.cash_flow_working_report_items_coa';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function coa(){
        return $this->belongsTo(ChartOfAccount::class,'coa_id','id');
    }
}
