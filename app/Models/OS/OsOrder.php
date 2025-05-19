<?php

namespace App\Models\OS;

use App\Models\ApprovalProcess;
use App\Models\Merch\MrCommonApproval;
use App\Models\OS\OsOrder;
use Illuminate\Database\Eloquent\Model;

class OsOrder extends Model
{
	protected $table = 'mbm_os.os_orders';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    protected static $process = ['module'=>'OS', 'name'=>'Order'];

    protected static $logAttributes = ['name', 'module'];

    protected static $logName = 'approval process';

    public static function getApprovalProcess()
    {
        $module = OsOrder::$process;
        return ApprovalProcess::getApprovalProcessByNameModule($module);
    }

    public function process()
    {
        return $this->hasMany(MrCommonApproval::class, 'subject_id', 'id')->where('approval_name','os_orders');
    }
}
