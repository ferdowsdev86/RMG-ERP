<?php

namespace App\Models\Hr;

use App\Models\Hr\Shift;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class ShiftHistory extends Model
{
	protected $table = 'hr_shift_history';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $appends = ['hr_shift_name', 'hr_shift_out_time','has_default_value', 'hr_shift_night_flag', 'intime_range', 'hr_shift_unit_id'];

    protected $dates = [
        'created_at', 'updated_at'
    ];


    public function getHrShiftNameAttribute()
    {
        return $this->shift->hr_shift_name;
    }

    public function getHrShiftOutTimeAttribute()
    {
        return Carbon::parse($this->hr_shift_end_time)->addMinutes($this->hr_shift_break_time)->format('H:i:s');
    }

    public function getHasDefaultValueAttribute()
    {
        return true;
    }

    public function getHrShiftNightFlagAttribute()
    {
        return ($this->hr_shift_start_time > $this->hr_shift_end_time)?1:0;
    }

    public function getIntimeRangeAttribute()
    {
        return $this->shift->intime_range;
    }

    public function getHrShiftUnitIdAttribute()
    {
        return $this->shift->hr_shift_unit_id;
    }

    public function shift()
    {
        return $this->hasOne(Shift::class, 'hr_shift_id', 'hr_shift_id');
    }
}
