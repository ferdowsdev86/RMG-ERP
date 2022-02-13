<?php

namespace App\Models\Hr;

use App\Models\ApprovalProcess;
use App\Models\Hr\EarnLeaveProcess;
use App\Models\Hr\ElProcessApproval;
use Illuminate\Database\Eloquent\Model;
use DB;

class EarnLeaveProcess extends Model
{
	protected $table = 'hr_el_process';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    protected static $process = ['module'=>'HR', 'name'=>'Earn Leave Process'];

    public static function getCheckElProcess($value)
    {
        return EarnLeaveProcess::where('year', $value['year'])
            ->where('unit_id', $value['unit_id'])
            ->first();
    }

    public function process()
    {
        return $this->hasMany(ElProcessApproval::class, 'el_process_id', 'id');
    }

    public static function getProcess()
    {
        $module = EarnLeaveProcess::$process;
        return ApprovalProcess::getApprovalProcessByNameModule($module);

    }

    public static function getStatusWiseElProcess($status = '')
    {
        $query = EarnLeaveProcess::with('process')->select('*', DB::raw("CONCAT(unit_id,'-',year) AS combine_year"))
            ->whereIn('unit_id', auth()->user()->unit_permissions());
        if($status != ''){
            $query->where('status', $status);
        }
        
        return $query->orderBy('year', 'desc')->get();
    }
}
