<?php

namespace App\Models\Hr;

use Illuminate\Database\Eloquent\Model;

class ProcessGrade extends Model
{
	protected $table = 'process_grades';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
