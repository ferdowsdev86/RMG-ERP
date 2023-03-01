<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class UserPriority extends Model
{
	protected $table = 'user_priorities';
	protected $primaryKey = 'id';
    protected $guarded = [];
    protected $fillable = [
        'user_id',
        'hr_unit_id',
        'hr_department_id',
        'hr_section_id'
    ];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function unit()
    {
        return $this->hasOne(\App\Models\Hr\Unit::class, 'hr_unit_id', 'hr_unit_id');
    }

    public function department()
    {
        return $this->hasOne(\App\Models\Hr\Department::class, 'hr_department_id', 'hr_department_id');
    }
}
