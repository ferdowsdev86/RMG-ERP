<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class UserUnit extends Model
{
	protected $table = 'user_units';
	protected $primaryKey = 'id';
    protected $guarded = [];
    protected $fillable = [
        'user_id',
        'hr_unit_id',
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
}
