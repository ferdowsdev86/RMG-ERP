<?php

namespace App\Models\PmsModels\Accounts;
use Illuminate\Database\Eloquent\Model;

class CashFlowItem extends Model{
	protected $table = 'pms.cash_flow_working_report_items';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function coa(){
        return $this->belongsTo(ChartOfAccount::class,'coa_id','id');
    }
}
