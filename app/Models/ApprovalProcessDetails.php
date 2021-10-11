<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Traits\LogsActivity;

class ApprovalProcessDetails extends Model
{
    use SoftDeletes, LogsActivity;

	protected $table = 'approval_process_details';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at', 'deleted_at'
    ];

    protected static $logAttributes = ['label_name', 'serial', 'status', 'emp_type', 'min_designation', 'max_designation'];

    protected static $logName = 'approval details';
    protected static $logOnlyDirty = true;
}
