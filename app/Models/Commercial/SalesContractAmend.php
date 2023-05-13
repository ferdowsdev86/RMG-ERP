<?php

namespace App\Models\Commercial;

use App\Models\ApprovalProcess;
use App\Models\Merch\MrCommonApproval;
use Illuminate\Database\Eloquent\Model;

class SalesContractAmend extends Model
{
    protected $table= 'cm_sales_contract_amend';
    public $timestamps= false;
    protected $guarded = [];
    protected static $process = ['module'=>'Merchandising', 'name'=>'Sales Contract Amendment Approval'];
    // public function cm_sales_contract_amend()
    // {
    // 	return $this->hasOne('App\Models\Commercial\SalesContract', 'id', 'cm_sales_contract_id	');
    // }

    public static function getProcess()
    {
        $module = SalesContractAmend::$process;
        return ApprovalProcess::getApprovalProcessByNameModule($module);

    }

    public function process()
    {
        return $this->hasMany(MrCommonApproval::class, 'subject_id', 'id');
    }

    public function getContract()
    {
        return $this->hasOne(SalesContract::class, 'id', 'cm_sales_contract_id');
    }
}
