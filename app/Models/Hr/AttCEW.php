<?php

namespace App\Models\Hr;

use App\Models\Employee;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;


class AttCEW extends Model
{
    use LogsActivity;

	protected $table = 'hr_attendance_cew';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected static $logAttributes = ['as_id', 'in_date', 'in_time', 'out_time', 'late_status', 'ot_hour', 'hr_shift_code'];

    protected static $logName = 'attendance';
    
    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'as_id', 'as_id');
    }
}
