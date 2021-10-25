<?php

namespace App\Models;

use App\Models\ApprovalProcessDetails;
use DB;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Traits\LogsActivity;

class ApprovalProcess extends Model
{
    use SoftDeletes, LogsActivity;

    protected $table = 'approval_process';
    protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at', 'deleted_at'
    ];

    protected static $logAttributes = ['name', 'module'];

    protected static $logName = 'approval process';
    // protected static $logOnlyDirty = true;

    public function process_label()
    {
        return $this->hasMany(ApprovalProcessDetails::class, 'approval_id')->orderBy('serial', 'asc');
    }

    public function active_process() {
        return $this->process_label()->where('status', 1);
    }

    public static function getApprovalProcessByNameModule($value='')
    {
        return ApprovalProcess::
        where('name', $value['name'])
        ->where('module', $value['module'])
        ->first();
    }
}
