<?php

namespace App\Models\Hr;

use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;

class IncrementApproval extends Model
{
    use LogsActivity;

	protected $table = 'hr_increment_approval';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected static $logAttributes = ['associate_id', 'initial_designation_id', 'level_1_approval', 'level_2_approval', 'level_3_approval', 'prepared_by'];
    protected static $logName = 'increment_approval';
    protected static $logOnlyDirty = true;

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
