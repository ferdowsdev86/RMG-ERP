<?php

namespace App\Models;

use DB;
use App\Models\Merch\Style;
use App\Models\ApprovalProcessDetails;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Illuminate\Database\Eloquent\SoftDeletes;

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

    public function subject()
    {
        return $this->morphTo();
    }
}
