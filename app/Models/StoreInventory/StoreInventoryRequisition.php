<?php

namespace App\Models\StoreInventory;

use App\Models\ApprovalProcess;
use Illuminate\Support\Facades\DB;
use App\Models\Merch\MrCommonApproval;
use Illuminate\Database\Eloquent\Model;
use App\Models\StoreInventory\StoreInventoryRequisition;

class StoreInventoryRequisition extends Model
{
	protected $table = 'mbm_store_inventory.st_requisition';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    protected static $process = ['module'=>'Store', 'name'=>'Requisition Approval'];

    public static function generateRequisitionNo($length) {

        $characters = '0123456789';
        $charactersLength = strlen($characters);
        $code = '';

        for ($i = 0; $i < $length; $i++) {
            $code .= $characters[rand(0, $charactersLength - 1)];
        }
        if(DB::table('mbm_store_inventory.st_requisition')->where('requisition_no',$code)->exists()){
            self::generateRequisitionNo();
        }else{
            return $code;
        }
    }

    public function details()
    {
        return $this->hasMany(StoreInventoryRequisitionDetails::class, 'requisition_id', 'id');
    }

    public static function getProcess()
    {
        $module = StoreInventoryRequisition::$process;
        return ApprovalProcess::getApprovalProcessByNameModule($module);

    }

    public function process()
    {
        return $this->hasMany(MrCommonApproval::class, 'subject_id', 'stl_id');
    }
}
