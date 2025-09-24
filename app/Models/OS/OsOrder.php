<?php

namespace App\Models\OS;

use App\Models\ApprovalProcess;
use App\Models\Merch\MrCommonApproval;
use App\Models\OS\OsOrder;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;

class OsOrder extends Model
{
    use LogsActivity;

	protected $table = 'mbm_os.os_orders';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected static $logName = 'os_order';
    protected static $logOnlyDirty = true;
    protected static $logAttributes = ['os_unit_id', 'cm', 'odd', 'type', 'order_qty', 'status', 'style', 'master_order_id', 'master_order_code', 'month_year', 'pcd'];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    protected static $process = ['module'=>'OS', 'name'=>'Order'];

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
